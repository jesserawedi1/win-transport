<?php

declare(strict_types=1);

final class VehicleController extends Controller
{
    public function index(): void
    {
        $this->requireAuth(['admin', 'agent']);
        $this->render('vehicles/index', [
            'lines' => (new LineModel())->getSummaryList(),
            'vehicles' => (new VehicleModel())->getAllWithLine(),
        ]);
    }

    public function store(): void
    {
        $this->requireAuth(['admin']);
        if (!$this->verifyCsrf()) {
            $this->setFlash('error', 'Jeton CSRF invalide.');
            $this->redirect('/vehicles');
        }

        $lineId = (int) ($_POST['line_id'] ?? 0);
        $label = trim((string) ($_POST['label'] ?? ''));
        $routeKey = trim((string) ($_POST['route_key'] ?? 'default'));
        $nextStop = trim((string) ($_POST['next_stop'] ?? ''));
        $speed = max(0.0, (float) ($_POST['speed_kmh'] ?? 0));
        $distance = max(0.1, (float) ($_POST['distance_km'] ?? 10.0));
        $progress = min(1.0, max(0.0, (float) ($_POST['progress_t'] ?? 0.0)));
        $direction = ((int) ($_POST['direction'] ?? 1)) === -1 ? -1 : 1;

        if ($lineId <= 0 || $label === '' || $nextStop === '') {
            $this->setFlash('error', 'Veuillez remplir les champs obligatoires du véhicule.');
            $this->redirect('/vehicles');
        }

        if ((new LineModel())->findById($lineId) === null) {
            $this->setFlash('error', 'Ligne introuvable.');
            $this->redirect('/vehicles');
        }

        try {
            (new VehicleModel())->create([
                'line_id' => $lineId,
                'label' => $label,
                'route_key' => $routeKey !== '' ? $routeKey : 'default',
                'next_stop' => $nextStop,
                'speed_kmh' => number_format(min($speed, 300.0), 1, '.', ''),
                'distance_km' => number_format(min($distance, 9999.0), 2, '.', ''),
                'progress_t' => number_format($progress, 4, '.', ''),
                'direction' => $direction,
            ]);
            $this->setFlash('success', 'Véhicule ajouté.');
        } catch (PDOException $e) {
            $this->setFlash('error', 'Impossible d’ajouter le véhicule (matricule déjà utilisé ?).');
        }
        $this->redirect('/vehicles');
    }

    public function delete(): void
    {
        $this->requireAuth(['admin']);
        if (!$this->verifyCsrf()) {
            $this->setFlash('error', 'Jeton CSRF invalide.');
            $this->redirect('/vehicles');
        }

        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            (new VehicleModel())->delete($id);
            $this->setFlash('success', 'Véhicule supprimé.');
        }

        $this->redirect('/vehicles');
    }
}