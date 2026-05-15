<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Restaurant.php';

class RestaurantController extends Controller {
    private $restaurantModel;
    
    public function __construct() {
        $this->restaurantModel = new Restaurant();
    }
    
    public function index() {
        $filters = [];
        if (!empty($_GET['destination'])) {
            $filters['destination_id'] = (int)$_GET['destination'];
        }
        if (!empty($_GET['max_price'])) {
            $filters['max_price'] = (float)$_GET['max_price'];
        }
        if (!empty($_GET['specialty'])) {
            $filters['specialty'] = sanitize($_GET['specialty']);
        }
        
        $restaurants = $this->restaurantModel->getAll($filters);
        $this->renderLayout('header', 'public/restaurants', ['restaurants' => $restaurants, 'filters' => $filters]);
    }
    
    public function show($id = null) {
        if (!$id) {
            redirect('/restaurants');
        }
        
        $restaurant = $this->restaurantModel->getById($id);
        if (!$restaurant) {
            redirect('/restaurants');
        }
        
        $this->renderLayout('header', 'public/restaurant_detail', ['restaurant' => $restaurant]);
    }
}
