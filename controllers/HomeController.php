<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Destination.php';
require_once __DIR__ . '/../models/Hotel.php';
require_once __DIR__ . '/../models/Activity.php';

class HomeController extends Controller {
    private $destinationModel;
    private $hotelModel;
    private $activityModel;
    
    public function __construct() {
        $this->destinationModel = new Destination();
        $this->hotelModel = new Hotel();
        $this->activityModel = new Activity();
    }
    
    public function index() {
        $featuredDestinations = $this->destinationModel->getFeatured(6);
        $featuredHotels = $this->hotelModel->getAll(['max_price' => 1000]);
        $popularActivities = $this->activityModel->getAll(['max_price' => 500]);
        
        $this->renderLayout('header', 'public/home', [
            'destinations' => $featuredDestinations,
            'hotels' => $featuredHotels,
            'activities' => $popularActivities
        ]);
    }
}
