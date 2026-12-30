<?php

require_once __DIR__ . '/../../modeles/DemandeVisite.php';

/*
 * Contrôleur du détail et du traitement d'une demande de visite
 * (espace administrateur) : confirmation, refus, passage à effectuée,
 * suppression.
 */
class DetailVisiteControleur
{
    public function afficher()
    {
        $id = (int) ($_GET['id'] ?? 0);
        $demande = DemandeVisite::trouverDetailAdmin($id);

        if ($demande === null) {
            header('Location: visites.php');
            exit;
        }

        $erreursConfirmation = [];
        $erreursRefus = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';

            if ($action === 'confirmer' && $demande['statut'] === 'EN_ATTENTE') {
                $dateVisite = $_POST['date_visite'] ?? '';
                $heureVisite = $_POST['heure_visite'] ?? '';

                if ($demande['logement_statut'] !== 'DISPONIBLE') {
                    $erreursConfirmation['general'] = 'Ce logement n’est plus disponible : refusez la demande au lieu de la confirmer.';
                } elseif ($dateVisite === '' || $heureVisite === '') {
                    $erreursConfirmation['general'] = 'La date et l’heure de la visite sont obligatoires.';
                } elseif (strtotime($dateVisite . ' ' . $heureVisite) <= time()) {
                    $erreursConfirmation['general'] = 'Choisissez une date et une heure à venir.';
                } elseif (DemandeVisite::aUnConflitDeCreneau((int) $demande['logement_id'], (int) $demande['utilisateur_id'], $dateVisite, $heureVisite, $id)) {
                    $erreursConfirmation['general'] = 'Ce logement ou ce membre a déjà une visite confirmée à cet horaire.';
                } else {
                    DemandeVisite::confirmer($id, $dateVisite, $heureVisite);

                    header('Location: detail-visite.php?id=' . $id . '&confirme=1');
                    exit;
                }
            }

            if ($action === 'refuser' && $demande['statut'] === 'EN_ATTENTE') {
                $motif = trim($_POST['motif_refus'] ?? '');

                if ($motif === '') {
                    $erreursRefus['motif_refus'] = 'Le motif du refus est obligatoire.';
                } else {
                    DemandeVisite::refuser($id, $motif);

                    header('Location: detail-visite.php?id=' . $id . '&refuse=1');
                    exit;
                }
            }

            if ($action === 'marquer_effectuee' && $demande['statut'] === 'CONFIRMEE') {
                DemandeVisite::marquerEffectuee($id);

                header('Location: detail-visite.php?id=' . $id . '&effectue=1');
                exit;
            }

            if ($action === 'supprimer' && DemandeVisite::supprimerParAdmin($id)) {
                header('Location: visites.php?supprime=1');
                exit;
            }
        }

        return [
            'demande' => $demande,
            'erreursConfirmation' => $erreursConfirmation,
            'erreursRefus' => $erreursRefus,
        ];
    }
}
