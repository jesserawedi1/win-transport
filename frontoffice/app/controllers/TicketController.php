<?php

declare(strict_types=1);

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Ticket.php';

class TicketController extends Controller
{
    public function index(): void
    {
        $ticketModel = $this->model('Ticket');
        $lineModel = $this->model('Line');

        $tickets = $ticketModel->getAllWithLine();
        $lines = $lineModel->getAllWithWorks();
        $validCount = $ticketModel->countValid();

        $this->render('tickets/index', [
            'pageTitle' => 'Win Transport - My Tickets',
            'activeNav' => 'tickets',
            'tickets' => $tickets,
            'lines' => $lines,
            'validTicketCount' => $validCount,
        ]);
    }

    public function buy(int $lineId): void
    {
        $lineModel = $this->model('Line');
        $ticketModel = $this->model('Ticket');

        $line = $lineModel->findById($lineId);
        if ($line === null || $line['status'] === 'S') {
            $this->redirect('/lines');
        }

        $validCount = $ticketModel->countValid();

        $this->render('tickets/buy', [
            'pageTitle' => 'Buy Ticket - ' . $line['name'],
            'activeNav' => 'tickets',
            'line' => $line,
            'validTicketCount' => $validCount,
        ]);
    }

    public function confirm(): void
    {
        $lineId = (int) ($_POST['line_id'] ?? 0);
        $travelDate = trim((string) ($_POST['travel_date'] ?? ''));
        $quantity = (int) ($_POST['quantity'] ?? 1);
        $confirmed = isset($_POST['confirm_date']);

        $lineModel = $this->model('Line');
        $line = $lineModel->findById($lineId);

        if ($line === null || $line['status'] === 'S') {
            $this->redirect('/lines');
        }

        $today = date('Y-m-d');
        $errors = [];

        if (!Ticket::isValidDate($travelDate) || $travelDate < $today) {
            $errors[] = 'Choose today or a later date.';
        }
        if ($quantity < 1 || $quantity > 10) {
            $errors[] = 'You can buy between 1 and 10 tickets.';
        }
        if (!$confirmed) {
            $errors[] = 'Please confirm the travel date.';
        }

        if (!empty($errors)) {
            $this->render('tickets/buy', [
                'pageTitle' => 'Buy Ticket - ' . $line['name'],
                'activeNav' => 'tickets',
                'line' => $line,
                'errors' => $errors,
                'oldDate' => $travelDate ?: $today,
                'oldQty' => max(1, min(10, $quantity)),
                'validTicketCount' => $this->model('Ticket')->countValid(),
            ]);
            return;
        }

        $total = (float) $line['fare_tnd'] * $quantity;
        $userId = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;

        $ticketModel = $this->model('Ticket');
        $ticket = $ticketModel->createTicket($lineId, $travelDate, $quantity, $total, $userId);

        $this->render('tickets/confirm', [
            'pageTitle' => 'Ticket Ready',
            'activeNav' => 'tickets',
            'ticket' => $ticket,
            'validTicketCount' => $ticketModel->countValid(),
        ]);
    }

    public function show(string $code): void
    {
        $ticketModel = $this->model('Ticket');
        $ticket = $ticketModel->findByCode($code);

        if ($ticket === null) {
            $this->redirect('/tickets');
        }

        $validCount = $ticketModel->countValid();

        $this->render('tickets/show', [
            'pageTitle' => 'Ticket ' . $ticket['ticket_code'],
            'activeNav' => 'tickets',
            'ticket' => $ticket,
            'validTicketCount' => $validCount,
        ]);
    }

    public function cancel(): void
    {
        $code = trim((string) ($_POST['ticket_code'] ?? ''));
        $ticketModel = $this->model('Ticket');
        if ($code !== '') {
            $ticketModel->updateStatusByCode($code, 'C');
        }
        $this->redirect('/tickets');
    }

    public function scan(): void
    {
        $code = trim((string) ($_POST['ticket_code'] ?? ''));
        $ticketModel = $this->model('Ticket');
        if ($code !== '') {
            $ticketModel->updateStatusByCode($code, 'U');
        }
        $this->redirect('/tickets');
    }

    public function apiCreate(): void
    {
        $raw = file_get_contents('php://input') ?: '';
        $data = json_decode($raw, true);
        if (!is_array($data)) {
            $data = $_POST;
        }

        $lineId = (int) ($data['line_id'] ?? 0);
        $travelDate = trim((string) ($data['travel_date'] ?? ''));
        $quantity = (int) ($data['quantity'] ?? 1);
        $today = date('Y-m-d');

        $lineModel = $this->model('Line');
        $line = $lineModel->findById($lineId);

        if ($line === null || $line['status'] === 'S') {
            $this->json(['error' => 'Line unavailable'], 422);
        }
        if (!Ticket::isValidDate($travelDate) || $travelDate < $today) {
            $this->json(['error' => 'Invalid travel date'], 422);
        }
        if ($quantity < 1 || $quantity > 10) {
            $this->json(['error' => 'Quantity must be between 1 and 10'], 422);
        }

        $total = (float) $line['fare_tnd'] * $quantity;
        $userId = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;

        $ticketModel = $this->model('Ticket');
        $ticket = $ticketModel->createTicket($lineId, $travelDate, $quantity, $total, $userId);

        $this->json(['ticket' => $ticket], 201);
    }

    public function apiStatus(): void
    {
        $raw = file_get_contents('php://input') ?: '';
        $data = json_decode($raw, true);
        if (!is_array($data)) {
            $data = $_POST;
        }

        $code = trim((string) ($data['ticket_code'] ?? ''));
        $status = strtoupper(trim((string) ($data['status'] ?? '')));

        if ($code === '' || !in_array($status, ['U', 'C'], true)) {
            $this->json(['error' => 'Invalid request'], 422);
        }

        $ticketModel = $this->model('Ticket');
        $ok = $ticketModel->updateStatusByCode($code, $status);

        // 409 : le billet existe mais n'est plus valide (deja utilise / annule)
        $this->json(['updated' => $ok, 'status' => $status], $ok ? 200 : 409);
    }
}