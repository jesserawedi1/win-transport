<?php

declare(strict_types=1);

final class TicketController extends Controller
{
    public function index(): void
    {
        $this->requireAuth(['admin', 'agent']);
        $ticketModel = new TicketModel();

        $this->render('tickets/index', [
            'stats' => $ticketModel->getStats(),
            'tickets' => $ticketModel->getAllWithLine(300),
        ]);
    }

    public function updateStatus(): void
    {
        $this->requireAuth(['admin', 'agent']);
        if (!$this->verifyCsrf()) {
            $this->setFlash('error', 'Jeton CSRF invalide.');
            $this->redirect('/tickets');
        }

        $ticketCode = trim((string) ($_POST['ticket_code'] ?? ''));
        $status = (string) ($_POST['status'] ?? 'V');

        if ($ticketCode === '' || !in_array($status, ['V', 'U', 'C'], true)) {
            $this->setFlash('error', 'Code billet ou statut invalide.');
            $this->redirect('/tickets');
        }

        if ((new TicketModel())->updateStatusByCode($ticketCode, $status)) {
            $this->setFlash('success', 'Statut du billet mis à jour.');
        } else {
            $this->setFlash('error', 'Billet introuvable.');
        }
        $this->redirect('/tickets');
    }
}