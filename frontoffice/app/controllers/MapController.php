<?php

declare(strict_types=1);

require_once __DIR__ . '/../core/Controller.php';

class MapController extends Controller
{
    public function index(): void
    {
        $lineModel = $this->model('Line');
        $stopModel = $this->model('Stop');
        $vehicleModel = $this->model('Vehicle');
        $ticketModel = $this->model('Ticket');

        $lines = $lineModel->getAllWithWorks();
        $stops = $stopModel->findAll();
        $vehicles = $vehicleModel->getAllWithLineInfo();
        $validCount = $ticketModel->countValid();

        $this->render('map/index', [
            'pageTitle' => 'Win Transport - Live Map',
            'activeNav' => 'map',
            'lines' => $lines,
            'stops' => $stops,
            'vehicles' => $vehicles,
            'validTicketCount' => $validCount,
        ]);
    }

    public function positions(): void
    {
        $vehicleModel = $this->model('Vehicle');
        $stopModel = $this->model('Stop');

        $vehicles = $vehicleModel->tickPositions(0.5);
        $stops = $stopModel->findAll();

        $this->json([
            'updatedAt' => date('H:i:s'),
            'vehicles' => $vehicles,
            'stops' => $stops,
        ]);
    }
}