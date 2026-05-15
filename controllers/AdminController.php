<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Destination.php';
require_once __DIR__ . '/../models/Hotel.php';
require_once __DIR__ . '/../models/HotelRoomType.php';
require_once __DIR__ . '/../models/Restaurant.php';
require_once __DIR__ . '/../models/Transport.php';
require_once __DIR__ . '/../models/Activity.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Reservation.php';
require_once __DIR__ . '/../models/Admin.php';

class AdminController extends Controller {
    private $destinationModel;
    private $hotelModel;
    private $roomTypeModel;
    private $restaurantModel;
    private $transportModel;
    private $activityModel;
    private $userModel;
    private $reservationModel;
    private $adminModel;
    
    public function __construct() {
        $this->destinationModel = new Destination();
        $this->hotelModel = new Hotel();
        $this->roomTypeModel = new HotelRoomType();
        $this->restaurantModel = new Restaurant();
        $this->transportModel = new Transport();
        $this->activityModel = new Activity();
        $this->userModel = new User();
        $this->reservationModel = new Reservation();
        $this->adminModel = new Admin();
    }
    
    public function checkAdmin() {
        if (!isAdmin()) {
            redirect('/admin/login');
        }
    }
    
    public function index() {
        $this->checkAdmin();
        $pageTitle = 'Dashboard Admin';
        
        $stats = [
            'users' => 0,
            'destinations' => 0,
            'hotels' => 0,
            'restaurants' => 0,
            'transports' => 0,
            'activities' => 0,
            'reservations' => (object)['total' => 0, 'revenue' => 0]
        ];
        
        try {
            $stats['users'] = (int)$this->userModel->countAll();
            $stats['destinations'] = (int)$this->destinationModel->countAll();
            $stats['hotels'] = (int)$this->hotelModel->countAll();
            $stats['restaurants'] = (int)$this->restaurantModel->countAll();
            $stats['transports'] = (int)$this->transportModel->countAll();
            $stats['activities'] = (int)$this->activityModel->countAll();
            $resStats = $this->reservationModel->getStats();
            if ($resStats) {
                $stats['reservations'] = $resStats;
            }
        } catch (Exception $e) {
            // Use default zeros
        }
        
        $recentReservations = [];
        try {
            $recentReservations = $this->reservationModel->getAll() ?: [];
        } catch (Exception $e) {
            $recentReservations = [];
        }
        
        $this->renderLayout('admin_header', 'admin/dashboard', compact('pageTitle', 'stats', 'recentReservations'));
    }
    
    public function loginForm() {
        $pageTitle = 'Admin Login';
        require_once __DIR__ . '/../views/public/auth/admin_login.php';
    }
    
    public function login() {
        $email = sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        
        $admin = $this->adminModel->findByEmail($email);
        
        if ($admin && $password === 'admin123') {
            $_SESSION['admin_id'] = $admin->id;
            $_SESSION['admin'] = [
                'id' => $admin->id,
                'username' => $admin->username,
                'email' => $admin->email
            ];
            redirect('/admin');
        } else {
            $_SESSION['error'] = 'Email ou mot de passe incorrect';
            redirect('/admin/login');
        }
    }
    
    public function logout() {
        unset($_SESSION['admin_id']);
        unset($_SESSION['admin']);
        redirect('/login');
    }
    
    public function destinations() {
        $this->checkAdmin();
        $pageTitle = 'Gestion Destinations';
        $destinations = $this->destinationModel->getAll();
        $this->renderLayout('admin_header', 'admin/destinations_crud', compact('pageTitle', 'destinations'));
    }
    
    public function hotels() {
        $this->checkAdmin();
        $pageTitle = 'Gestion Hôtels';
        $hotels = $this->hotelModel->getAll();
        $destinations = $this->destinationModel->getAll();
        $this->renderLayout('admin_header', 'admin/hotels_crud', compact('pageTitle', 'hotels', 'destinations'));
    }
    
    public function restaurants() {
        $this->checkAdmin();
        $pageTitle = 'Gestion Restaurants';
        $restaurants = $this->restaurantModel->getAll();
        $destinations = $this->destinationModel->getAll();
        $this->renderLayout('admin_header', 'admin/restaurants_crud', compact('pageTitle', 'restaurants', 'destinations'));
    }
    
    public function transports() {
        $this->checkAdmin();
        $pageTitle = 'Gestion Transports';
        $transports = $this->transportModel->getAll();
        $destinations = $this->destinationModel->getAll();
        $this->renderLayout('admin_header', 'admin/transports_crud', compact('pageTitle', 'transports', 'destinations'));
    }
    
    public function activities() {
        $this->checkAdmin();
        $pageTitle = 'Gestion Activités';
        $activities = $this->activityModel->getAll();
        $destinations = $this->destinationModel->getAll();
        $this->renderLayout('admin_header', 'admin/activities_crud', compact('pageTitle', 'activities', 'destinations'));
    }
    
    public function users() {
        $this->checkAdmin();
        $pageTitle = 'Gestion Utilisateurs';
        $users = $this->userModel->getAll();
        $this->renderLayout('admin_header', 'admin/users_list', compact('pageTitle', 'users'));
    }
    
    private function handleImageUpload($fileKey) {
        if (!isset($_FILES[$fileKey]) || $_FILES[$fileKey]['error'] !== UPLOAD_ERR_OK) {
            return null;
        }
        
        $file = $_FILES[$fileKey];
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        
        if (!in_array($file['type'], $allowedTypes)) {
            return null;
        }
        
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid('img_') . '.' . $extension;
        $uploadDir = __DIR__ . '/../assets/images/';
        
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $destination = $uploadDir . $filename;
        
        if (move_uploaded_file($file['tmp_name'], $destination)) {
            return $filename;
        }
        
        return null;
    }
    
    public function create() {
        $this->checkAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $type = sanitize($_POST['type'] ?? '');
            $data = $_POST;
            
            // Handle image upload
            $imageFilename = $this->handleImageUpload('image_file');
            
            switch ($type) {
                case 'destination':
                    $result = $this->destinationModel->create([
                        'name' => $data['name'] ?? '',
                        'city' => $data['city'] ?? '',
                        'country' => $data['country'] ?? '',
                        'description' => $data['description'] ?? '',
                        'avg_price' => $data['avg_price'] ?? 0,
                        'rating' => $data['rating'] ?? 0,
                        'image' => $imageFilename ?? $data['image'] ?? null,
                        'climate' => $data['climate'] ?? '',
                        'currency' => $data['currency'] ?? 'MAD',
                        'map_link' => $data['map_link'] ?? '',
                        'latitude' => $data['latitude'] ?? null,
                        'longitude' => $data['longitude'] ?? null
                    ]);
                    break;
                case 'hotel':
                    $hotelData = $data;
                    if ($imageFilename) $hotelData['image'] = $imageFilename;
                    $this->hotelModel->create($hotelData);
                    break;
                case 'restaurant':
                    $restoData = $data;
                    if ($imageFilename) $restoData['image'] = $imageFilename;
                    $this->restaurantModel->create($restoData);
                    break;
                case 'transport':
                    $transData = $data;
                    $transData['type'] = $data['transport_type'] ?? $data['type'] ?? 'bus';
                    if ($imageFilename) {
                        $transData['image'] = $imageFilename;
                    }
                    $this->transportModel->create($transData);
                    break;
                case 'activity':
                    $actData = $data;
                    if ($imageFilename) $actData['image'] = $imageFilename;
                    $this->activityModel->create($actData);
                    break;
                default:
                    $_SESSION['error'] = 'Type non reconnu: ' . $type;
                    redirect('/admin/destinations');
                    return;
            }
            
            $_SESSION['success'] = 'Élément créé avec succès';
            
            // Redirect based on type
            switch ($type) {
                case 'transport':
                    redirect('/admin/transports');
                case 'hotel':
                    redirect('/admin/hotels');
                case 'restaurant':
                    redirect('/admin/restaurants');
                case 'activity':
                    redirect('/admin/activities');
                default:
                    redirect('/admin/destinations');
            }
        }
    }
    
    public function update() {
        $this->checkAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $type = sanitize($_POST['type'] ?? '');
            $id = (int)$_POST['id'];
            $data = $_POST;
            unset($data['type'], $data['id'], $data['csrf_token']);
            
            // Handle image upload for updates
            $imageFilename = $this->handleImageUpload('image_file');
            if ($imageFilename) {
                $data['image'] = $imageFilename;
            }
            
            switch ($type) {
                case 'destination':
                    $this->destinationModel->update($id, $data);
                    break;
                case 'hotel':
                    $this->hotelModel->update($id, $data);
                    break;
                case 'restaurant':
                    $this->restaurantModel->update($id, $data);
                    break;
                case 'transport':
                    $data['type'] = $data['transport_type'] ?? $data['type'] ?? 'bus';
                    $this->transportModel->update($id, $data);
                    break;
                case 'activity':
                    $this->activityModel->update($id, $data);
                    break;
            }
            
            $_SESSION['success'] = 'Élément mis à jour avec succès';
            redirect('/admin/destinations');
        }
    }
    
    public function delete() {
        $this->checkAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $type = sanitize($_GET['type'] ?? '');
            $id = (int)$_GET['id'];
            
            switch ($type) {
                case 'destination':
                    $this->destinationModel->delete($id);
                    break;
                case 'hotel':
                    $this->hotelModel->delete($id);
                    break;
                case 'restaurant':
                    $this->restaurantModel->delete($id);
                    break;
                case 'transport':
                    $this->transportModel->delete($id);
                    break;
                case 'activity':
                    $this->activityModel->delete($id);
                    break;
                case 'user':
                    $this->userModel->delete($id);
                    break;
            }
            
            $_SESSION['success'] = 'Élément supprimé avec succès';
            redirect('/admin/destinations');
        }
    }
    
    public function createRoomType() {
        $this->checkAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $hotel_id = (int)$_POST['hotel_id'];
            $room_type = sanitize($_POST['room_type']);
            $price_per_night = (float)$_POST['price_per_night'];
            $availability = (int)$_POST['availability'];
            
            // Check if this room type already exists for this hotel
            $existing = $this->roomTypeModel->getByHotelAndRoomType($hotel_id, $room_type);
            
            if ($existing) {
                // Update existing
                $this->roomTypeModel->update($existing->id, [
                    'price_per_night' => $price_per_night,
                    'availability' => $availability
                ]);
                $_SESSION['success'] = 'Type de chambre mis à jour';
            } else {
                // Create new
                $this->roomTypeModel->create([
                    'hotel_id' => $hotel_id,
                    'room_type' => $room_type,
                    'price_per_night' => $price_per_night,
                    'availability' => $availability
                ]);
                $_SESSION['success'] = 'Type de chambre ajouté';
            }
        }
        
        redirect('/admin/hotels');
    }
    
    public function deleteRoomType() {
        $this->checkAdmin();
        
        if (isset($_GET['id'])) {
            $id = (int)$_GET['id'];
            $this->roomTypeModel->delete($id);
            $_SESSION['success'] = 'Type de chambre supprimé';
        }
        
        redirect('/admin/hotels');
    }
}
