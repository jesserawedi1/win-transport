<?php

declare(strict_types=1);

final class LineController extends Controller
{
    public function index(): void
    {
        $this->requireAuth(['admin', 'agent']);
        $this->render('lines/index', [
            'lines' => (new LineModel())->getAll(),
        ]);
    }

    public function createForm(): void
    {
        $this->requireAuth(['admin']);
        $this->render('lines/form', ['line' => null]);
    }

    public function store(): void
    {
        $this->requireAuth(['admin']);
        if (!$this->verifyCsrf()) {
            $this->setFlash('error', 'Jeton CSRF invalide.');
            $this->redirect('/lines');
        }

        $payload = $this->sanitizePayload($_POST);
        if ($payload === null) {
            $this->setFlash('error', 'Veuillez remplir tous les champs obligatoires.');
            $this->redirect('/lines/create');
        }

        try {
            (new LineModel())->create($payload);
            $this->setFlash('success', 'Ligne créée avec succès.');
        } catch (PDOException $e) {
            $this->setFlash('error', 'Erreur lors de la création (code déjà existant ?).');
        }

        $this->redirect('/lines');
    }

    public function editForm(string $id): void
    {
        $this->requireAuth(['admin']);
        $line = (new LineModel())->findById((int) $id);
        if (!$line) {
            $this->setFlash('error', 'Ligne introuvable.');
            $this->redirect('/lines');
        }

        $this->render('lines/form', ['line' => $line]);
    }

    public function update(string $id): void
    {
        $this->requireAuth(['admin']);
        if (!$this->verifyCsrf()) {
            $this->setFlash('error', 'Jeton CSRF invalide.');
            $this->redirect('/lines');
        }

        $lineId = (int) $id;
        $payload = $this->sanitizePayload($_POST);
        if ($payload === null) {
            $this->setFlash('error', 'Données invalides.');
            $this->redirect('/lines/' . $lineId . '/edit');
        }

        try {
            (new LineModel())->update($lineId, $payload);
            $this->setFlash('success', 'Ligne mise à jour.');
        } catch (PDOException $e) {
            $this->setFlash('error', 'Erreur lors de la mise à jour (code déjà existant ?).');
        }

        $this->redirect('/lines');
    }

    public function status(): void
    {
        $this->requireAuth(['admin', 'agent']);
        if (!$this->verifyCsrf()) {
            $this->setFlash('error', 'Jeton CSRF invalide.');
            $this->redirect('/lines');
        }

        $id = (int) ($_POST['id'] ?? 0);
        $status = (string) ($_POST['status'] ?? 'A');
        if ($id <= 0 || !in_array($status, ['A', 'D', 'S'], true)) {
            $this->setFlash('error', 'Statut ou ligne invalide.');
            $this->redirect('/lines');
        }

        (new LineModel())->updateStatus($id, $status);
        $this->setFlash('success', 'Statut de la ligne mis à jour.');
        $this->redirect('/lines');
    }

    public function delete(): void
    {
        $this->requireAuth(['admin']);
        if (!$this->verifyCsrf()) {
            $this->setFlash('error', 'Jeton CSRF invalide.');
            $this->redirect('/lines');
        }

        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            try {
                (new LineModel())->delete($id);
                $this->setFlash('success', 'Ligne supprimée.');
            } catch (PDOException $e) {
                $this->setFlash('error', 'Impossible de supprimer cette ligne : des billets y sont rattachés. Suspendez-la plutôt (statut S).');
            }
        }

        $this->redirect('/lines');
    }

    private function sanitizePayload(array $input): ?array
    {
        $code = strtoupper(trim((string) ($input['code'] ?? '')));
        $name = trim((string) ($input['name'] ?? ''));
        $type = strtolower(trim((string) ($input['transport_type'] ?? 'bus')));
        $governorate = trim((string) ($input['governorate'] ?? 'Tunis'));
        $origin = trim((string) ($input['origin_stop'] ?? ''));
        $destination = trim((string) ($input['destination_stop'] ?? ''));
        $fare = max(0.0, (float) ($input['fare_tnd'] ?? 0));
        $frequency = max(0, (int) ($input['frequency_min'] ?? 15));
        $status = (string) ($input['status'] ?? 'A');

        if ($code === '' || $name === '' || $origin === '' || $destination === '') {
            return null;
        }
        if (!in_array($type, ['bus', 'metro', 'train', 'louage'], true)) {
            $type = 'bus';
        }
        if (!in_array($status, ['A', 'D', 'S'], true)) {
            $status = 'A';
        }

        return [
            'code' => $code,
            'name' => $name,
            'transport_type' => $type,
            'governorate' => $governorate !== '' ? $governorate : 'Tunis',
            'origin_stop' => $origin,
            'destination_stop' => $destination,
            'fare_tnd' => number_format($fare, 3, '.', ''),
            'frequency_min' => $frequency,
            'status' => $status,
            'per_seat' => isset($input['per_seat']) ? 1 : 0,
            'is_favorite' => isset($input['is_favorite']) ? 1 : 0,
        ];
    }
}