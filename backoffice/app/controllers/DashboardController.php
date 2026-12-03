<?php

declare(strict_types=1);

final class DashboardController extends Controller
{
    public function index(): void
    {
        $this->requireAuth(['admin', 'agent']);

        $ticketModel = new TicketModel();
        $ticketStats = $ticketModel->getStats();

        $kpis = [
            'lines_count' => (new LineModel())->countAll(),
            'stops_count' => (new StopModel())->countAll(),
            'vehicles_count' => (new VehicleModel())->countAll(),
            'tickets_count' => (int) ($ticketStats['total_tickets'] ?? 0),
            'users_count' => (new UserModel())->countAll(),
        ];

        $this->render('dashboard/index', [
            'kpis' => $kpis,
            'recentTickets' => $ticketModel->getRecent(10),
        ]);
    }
}