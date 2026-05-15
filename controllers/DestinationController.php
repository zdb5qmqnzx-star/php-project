<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Destination.php';
require_once __DIR__ . '/../models/Hotel.php';
require_once __DIR__ . '/../models/Restaurant.php';
require_once __DIR__ . '/../models/Transport.php';
require_once __DIR__ . '/../models/Activity.php';

class DestinationController extends Controller {
    private $destinationModel;
    private $hotelModel;
    private $restaurantModel;
    private $transportModel;
    private $activityModel;
    
    public function __construct() {
        $this->destinationModel = new Destination();
        $this->hotelModel = new Hotel();
        $this->restaurantModel = new Restaurant();
        $this->transportModel = new Transport();
        $this->activityModel = new Activity();
    }
    
    public function index() {
        $filters = [];
        if (!empty($_GET['search'])) {
            $filters['search'] = sanitize($_GET['search']);
        }
        if (!empty($_GET['country'])) {
            $filters['country'] = sanitize($_GET['country']);
        }
        if (!empty($_GET['max_price'])) {
            $filters['max_price'] = (float)$_GET['max_price'];
        }
        
        $destinations = $this->destinationModel->getAll($filters);
        $this->renderLayout('header', 'public/destinations', ['destinations' => $destinations, 'filters' => $filters]);
    }
    
    public function show($id = null) {
        if (!$id) {
            redirect('/destinations');
        }
        
        $destination = $this->destinationModel->getById($id);
        if (!$destination) {
            redirect('/destinations');
        }
        
        $hotels = $this->hotelModel->getByDestination($id);
        $restaurants = $this->restaurantModel->getByDestination($id);
        $transports = $this->transportModel->getByDestination($id);
        $activities = $this->activityModel->getByDestination($id);
        
        $stats = $this->destinationModel->getStats($id);
        
        $this->renderLayout('header', 'public/destination_detail', [
            'destination' => $destination,
            'hotels' => $hotels,
            'restaurants' => $restaurants,
            'transports' => $transports,
            'activities' => $activities,
            'stats' => $stats
        ]);
    }
}
