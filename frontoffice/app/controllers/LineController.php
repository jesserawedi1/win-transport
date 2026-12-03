<?php

declare(strict_types=1);

require_once __DIR__ . '/../core/Controller.php';

class LineController extends Controller
{
    public function index(): void
    {
        $lineModel = $this->model('Line');
        $ticketModel = $this->model('Ticket');

        $lines = $lineModel->getAllWithWorks();
        $governorates = $lineModel->getGovernorates();
        $validCount = $ticketModel->countValid();

        $this->render('lines/index', [
            'pageTitle' => 'Win Transport - Lines',
            'activeNav' => 'lines',
            'lines' => $lines,
            'governorates' => $governorates,
            'validTicketCount' => $validCount,
        ]);
    }
}