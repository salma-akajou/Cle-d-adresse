<?php

require_once __DIR__ . '/../../modeles/Logement.php';
require_once __DIR__ . '/../../modeles/Photo.php';

/*
 * Contrôleur du formulaire d'ajout et de modification d'un logement.
 * Les deux pages partagent le même formulaire (maquette "ajouter-logement").
 */
class LogementFormControleur
{
    private const FORMATS_AUTORISES = ['image/jpeg', 'image/png', 'image/webp'];
    private const TAILLE_MAX_PHOTO = 5 * 1024 * 1024;
    private const DOSSIER_PHOTOS = __DIR__ . '/../../assets/images/';

    public function afficher()
    {
        $id = (int) ($_GET['id'] ?? 0);
        $logement = $id > 0 ? Logement::trouverParId($id) : null;

        if ($id > 0 && $logement === null) {
            header('Location: logements.php');
            exit;
        }

        $erreurs = [];
        $valeurs = $logement ?? [
            'titre' => '', 'description' => '', 'type' => '', 'commune' => '', 'adresse' => '',
            'surface' => '', 'nb_pieces' => '', 'loyer_hors_charges' => '', 'charges_mensuelles' => '0',
            'statut' => 'DISPONIBLE',
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $valeurs = [
                'titre' => trim($_POST['titre'] ?? ''),
                'description' => trim($_POST['description'] ?? ''),
                'type' => $_POST['type'] ?? '',
                'commune' => $_POST['commune'] ?? '',
                'adresse' => trim($_POST['adresse'] ?? ''),
                'surface' => $_POST['surface'] ?? '',
                'nb_pieces' => $_POST['nb_pieces'] ?? '',
                'loyer_hors_charges' => $_POST['loyer_hors_charges'] ?? '',
                'charges_mensuelles' => $_POST['charges_mensuelles'] ?? '',
                'statut' => $_POST['statut'] ?? 'DISPONIBLE',
            ];

            $erreurs = $this->valider($valeurs);

            $photosExistantes = $logement !== null ? Photo::listerParLogement($id) : [];
            $idsASupprimer = array_map('intval', $_POST['photos_supprimer'] ?? []);

            $nombrePhotosRestantes = count($photosExistantes) - count($idsASupprimer);
            $nouveauxFichiers = $this->fichiersValides($_FILES['photos'] ?? null);

            if ($logement === null && empty($_FILES['photo_principale']['name'])) {
                $erreurs['photo_principale'] = 'La photo principale est obligatoire.';
            }

            if ($nombrePhotosRestantes + count($nouveauxFichiers) < 1 && empty($_FILES['photo_principale']['name'])) {
                $erreurs['photos'] = 'Un logement doit posséder au moins une photo.';
            }

            if (!empty($_FILES['photo_principale']['name']) && !$this->fichierValide($_FILES['photo_principale'])) {
                $erreurs['photo_principale'] = 'Choisissez une image JPG, PNG ou WebP de moins de 5 Mo.';
            }

            if (isset($_FILES['photos']) && $this->contientFichierInvalide($_FILES['photos'])) {
                $erreurs['photos'] = 'Les photos supplémentaires doivent être des images JPG, PNG ou WebP de moins de 5 Mo.';
            }

            if (empty($erreurs)) {
                if ($logement === null) {
                    $id = Logement::ajouter($valeurs);

                    $chemin = $this->enregistrerPhoto($_FILES['photo_principale']);
                    Photo::ajouter($id, $chemin, true);

                    foreach ($nouveauxFichiers as $fichier) {
                        Photo::ajouter($id, $this->enregistrerPhoto($fichier), false);
                    }
                } else {
                    Logement::modifier($id, $valeurs);

                    foreach ($idsASupprimer as $idPhoto) {
                        Photo::supprimer($idPhoto);
                    }

                    foreach ($nouveauxFichiers as $fichier) {
                        Photo::ajouter($id, $this->enregistrerPhoto($fichier), false);
                    }

                    if (!empty($_FILES['photo_principale']['name'])) {
                        $chemin = $this->enregistrerPhoto($_FILES['photo_principale']);
                        $nouvelleId = Photo::ajouter($id, $chemin, false);
                        Photo::definirPrincipale($id, $nouvelleId);
                    }

                    // Sécurité : si la photo principale n'existe plus (ex. requête modifiée à la main),
                    // la première photo restante devient la photo principale.
                    $photosRestantes = Photo::listerParLogement($id);

                    if (!empty($photosRestantes) && !$photosRestantes[0]['est_principale']) {
                        Photo::definirPrincipale($id, (int) $photosRestantes[0]['id']);
                    }
                }

                header('Location: logements.php?' . ($logement === null ? 'ajoute=1' : 'modifie=1'));
                exit;
            }
        }

        return [
            'logement' => $logement,
            'photos' => $logement !== null ? Photo::listerParLogement($id) : [],
            'valeurs' => $valeurs,
            'erreurs' => $erreurs,
        ];
    }

    private function valider(array $valeurs)
    {
        $erreurs = [];

        if ($valeurs['titre'] === '') {
            $erreurs['titre'] = 'Le titre de l’annonce est obligatoire.';
        }

        if (!in_array($valeurs['type'], ['APPARTEMENT', 'MAISON', 'STUDIO'], true)) {
            $erreurs['type'] = 'Choisissez un type de logement.';
        }

        if (!in_array($valeurs['commune'], Logement::COMMUNES, true)) {
            $erreurs['commune'] = 'Choisissez une commune.';
        }

        if ($valeurs['adresse'] === '') {
            $erreurs['adresse'] = 'L’adresse est obligatoire.';
        }

        if ($valeurs['description'] === '') {
            $erreurs['description'] = 'La description est obligatoire.';
        }

        if (!is_numeric($valeurs['surface']) || (float) $valeurs['surface'] <= 0) {
            $erreurs['surface'] = 'La surface doit être un nombre strictement positif.';
        }

        if (!ctype_digit((string) $valeurs['nb_pieces']) || (int) $valeurs['nb_pieces'] <= 0) {
            $erreurs['nb_pieces'] = 'Le nombre de pièces doit être un entier strictement positif.';
        }

        if (!is_numeric($valeurs['loyer_hors_charges']) || (float) $valeurs['loyer_hors_charges'] <= 0) {
            $erreurs['loyer_hors_charges'] = 'Le loyer hors charges doit être strictement positif.';
        }

        if (!is_numeric($valeurs['charges_mensuelles']) || (float) $valeurs['charges_mensuelles'] < 0) {
            $erreurs['charges_mensuelles'] = 'Les charges doivent être positives ou nulles.';
        }

        if (!in_array($valeurs['statut'], ['DISPONIBLE', 'LOUE', 'RETIRE'], true)) {
            $erreurs['statut'] = 'Choisissez un statut.';
        }

        return $erreurs;
    }

    private function fichierValide(array $fichier)
    {
        if ($fichier['error'] !== UPLOAD_ERR_OK) {
            return false;
        }

        if ($fichier['size'] > self::TAILLE_MAX_PHOTO) {
            return false;
        }

        $type = mime_content_type($fichier['tmp_name']);

        return in_array($type, self::FORMATS_AUTORISES, true);
    }

    // Les champs de fichiers multiples arrivent sous forme de tableaux parallèles.
    private function fichiersValides($fichiers)
    {
        if ($fichiers === null) {
            return [];
        }

        $valides = [];

        foreach ($fichiers['name'] as $index => $nom) {
            if ($nom === '') {
                continue;
            }

            $valides[] = [
                'name' => $nom,
                'type' => $fichiers['type'][$index],
                'tmp_name' => $fichiers['tmp_name'][$index],
                'error' => $fichiers['error'][$index],
                'size' => $fichiers['size'][$index],
            ];
        }

        return $valides;
    }

    private function contientFichierInvalide($fichiers)
    {
        foreach ($this->fichiersValides($fichiers) as $fichier) {
            if (!$this->fichierValide($fichier)) {
                return true;
            }
        }

        return false;
    }

    private function enregistrerPhoto(array $fichier)
    {
        $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $extension = $extensions[mime_content_type($fichier['tmp_name'])] ?? 'jpg';

        $nomFichier = uniqid('logement_', true) . '.' . $extension;

        move_uploaded_file($fichier['tmp_name'], self::DOSSIER_PHOTOS . $nomFichier);

        return $nomFichier;
    }
}
