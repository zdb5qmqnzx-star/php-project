<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Transport.php';

class TransportController extends Controller {
    private $transportModel;
    
    public function __construct() {
        $this->transportModel = new Transport();
    }
    
    public function index() {
        $filters = [];
        if (!empty($_GET['destination'])) {
            $filters['destination_id'] = (int)$_GET['destination'];
        }
        if (!empty($_GET['type'])) {
            $filters['type'] = sanitize($_GET['type']);
        }
        if (!empty($_GET['max_price'])) {
            $filters['max_price'] = (float)$_GET['max_price'];
        }
        
        $transports = $this->transportModel->getAll($filters);
        $this->renderLayout('header', 'public/transports', ['transports' => $transports, 'filters' => $filters]);
    }
    
    public function show($id = null) {
        if (!$id) {
            redirect('/transports');
        }
        
        $transport = $this->transportModel->getById($id);
        if (!$transport) {
            redirect('/transports');
        }
        
        $this->renderLayout('header', 'public/transport_detail', ['transport' => $transport]);
    }
}
