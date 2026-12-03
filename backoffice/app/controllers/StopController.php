<?php

declare(strict_types=1);

final class StopController extends Controller
{
    public function index(): void
    {
        $this->requireAuth(['admin', 'agent']);
        $this->render('stops/index', [
            'lines' => (new LineModel())->getSummaryList(),
            'stops' => (new StopModel())->getAllWithLine(),
        ]);
    }

    public function store(): void
    {
        $this->requireAuth(['admin']);
        if (!$this->verifyCsrf()) {
            $this->setFlash('error', 'Jeton CSRF invalide.');
            $this->redirect('/stops');
        }

        $lineId = (int) ($_POST['line_id'] ?? 0);
        $name = trim((string) ($_POST['name'] ?? ''));
        $order = max(1, (int) ($_POST['stop_order'] ?? 1));
        $posX = min(1.0, max(0.0, (float) ($_POST['pos_x'] ?? 0.5)));
        $posY = min(1.0, max(0.0, (float) ($_POST['pos_y'] ?? 0.5)));

        if ($lineId <= 0 || $name === '') {
            $this->setFlash('error', 'Veuillez choisir une ligne et saisir un nom d’arrêt.');
            $this->redirect('/stops');
        }

        if ((new LineModel())->findById($lineId) === null) {
            $this->setFlash('error', 'Ligne introuvable.');
            $this->redirect('/stops');
        }

        (new StopModel())->create([
            'line_id' => $lineId,
            'name' => $name,
            'stop_order' => $order,
            'pos_x' => number_format($posX, 3, '.', ''),
            'pos_y' => number_format($posY, 3, '.', ''),
        ]);

        $this->setFlash('success', 'Arrêt ajouté.');
        $this->redirect('/stops');
    }

    public function delete(): void
    {
        $this->requireAuth(['admin']);
        if (!$this->verifyCsrf()) {
            $this->setFlash('error', 'Jeton CSRF invalide.');
            $this->redirect('/stops');
        }

        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            (new StopModel())->delete($id);
            $this->setFlash('success', 'Arrêt supprimé.');
        }

        $this->redirect('/stops');
    }
}