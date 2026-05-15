<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Hotel.php';
require_once __DIR__ . '/../models/HotelRoomType.php';

class HotelController extends Controller {
    private $hotelModel;
    private $roomTypeModel;
    
    public function __construct() {
        $this->hotelModel = new Hotel();
        $this->roomTypeModel = new HotelRoomType();
    }
    
    public function index() {
        $filters = [];
        if (!empty($_GET['destination'])) {
            $filters['destination_id'] = (int)$_GET['destination'];
        }
        if (!empty($_GET['max_price'])) {
            $filters['max_price'] = (float)$_GET['max_price'];
        }
        if (!empty($_GET['min_stars'])) {
            $filters['min_stars'] = (int)$_GET['min_stars'];
        }
        if (!empty($_GET['search'])) {
            $filters['search'] = sanitize($_GET['search']);
        }
        
        $hotels = $this->hotelModel->getAll($filters);
        $this->renderLayout('header', 'public/hotels', ['hotels' => $hotels, 'filters' => $filters]);
    }
    
    public function show($id = null) {
        if (!$id) {
            redirect('/hotels');
        }
        $hotel = $this->hotelModel->getById($id);
        if (!$hotel) {
            redirect('/hotels');
        }
        
        $roomTypes = $this->roomTypeModel->getByHotelId($id);
        
        $this->renderLayout('header', 'public/hotels_detail', [
            'hotel' => $hotel,
            'room_types' => $roomTypes
        ]);
    }
}
