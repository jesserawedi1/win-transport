<?php

declare(strict_types=1);

final class WorksController extends Controller
{
    public function index(): void
    {
        $this->requireAuth(['admin']);

        $this->render('works/index', [
            'works' => (new WorkModel())->getAllWithLine(),
            'lines' => (new LineModel())->getSummaryList(),
        ]);
    }

    public function store(): void
    {
        $this->requireAuth(['admin']);
        if (!$this->verifyCsrf()) {
            $this->setFlash('error', 'Jeton CSRF invalide.');
            $this->redirect('/works');
        }

        $lineId = (int) ($_POST['line_id'] ?? 0);
        $title = trim((string) ($_POST['title'] ?? ''));
        $progress = max(0, min(100, (int) ($_POST['progress_pct'] ?? 0)));
        $plannedEnd = trim((string) ($_POST['planned_end'] ?? ''));

        $errors = [];
        if ($lineId <= 0 || (new LineModel())->findById($lineId) === null) {
            $errors[] = 'Veuillez sélectionner une ligne valide.';
        }
        if (mb_strlen($title) < 3 || mb_strlen($title) > 180) {
            $errors[] = 'L’intitulé du chantier doit contenir entre 3 et 180 caractères.';
        }
        $date = DateTime::createFromFormat('Y-m-d', $plannedEnd);
        if (!$date || $date->format('Y-m-d') !== $plannedEnd) {
            $errors[] = 'La date de fin prévue est invalide (format AAAA-MM-JJ).';
        }

        if ($errors !== []) {
            $this->setFlash('error', implode(' ', $errors));
            $this->redirect('/works');
        }

        (new WorkModel())->create([
            'line_id' => $lineId,
            'title' => $title,
            'progress_pct' => $progress,
            'planned_end' => $plannedEnd,
        ]);

        $this->setFlash('success', 'Chantier ajouté avec succès.');
        $this->redirect('/works');
    }

    public function updateProgress(): void
    {
        $this->requireAuth(['admin']);
        if (!$this->verifyCsrf()) {
            $this->setFlash('error', 'Jeton CSRF invalide.');
            $this->redirect('/works');
        }

        $id = (int) ($_POST['id'] ?? 0);
        $progress = max(0, min(100, (int) ($_POST['progress_pct'] ?? 0)));

        $model = new WorkModel();
        if ($id <= 0 || $model->findById($id) === null) {
            $this->setFlash('error', 'Chantier introuvable.');
            $this->redirect('/works');
        }

        $model->updateProgress($id, $progress);
        $this->setFlash('success', 'Avancement du chantier mis à jour.');
        $this->redirect('/works');
    }

    public function delete(): void
    {
        $this->requireAuth(['admin']);
        if (!$this->verifyCsrf()) {
            $this->setFlash('error', 'Jeton CSRF invalide.');
            $this->redirect('/works');
        }

        $id = (int) ($_POST['id'] ?? 0);
        $model = new WorkModel();
        if ($id <= 0 || $model->findById($id) === null) {
            $this->setFlash('error', 'Chantier introuvable.');
            $this->redirect('/works');
        }

        $model->delete($id);
        $this->setFlash('success', 'Chantier supprimé.');
        $this->redirect('/works');
    }
}
