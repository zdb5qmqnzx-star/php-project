<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Reservation.php';
require_once __DIR__ . '/../config/app.php';

class CartController extends Controller {
    private $reservationModel;
    
    public function __construct() {
        $this->reservationModel = new Reservation();
    }
    
    public function index() {
        $cart = $_SESSION['cart'] ?? [];
        $cartItems = [];
        $total = 0;
        
        foreach ($cart as $item) {
            $cartItems[] = $item;
            
            // For hotel reservations, use total_price, otherwise use price * quantity
            if (in_array($item['type'], ['hotel_reservation', 'transport_booking', 'activity_booking', 'restaurant_booking'])) {
                $total += (float)($item['total_price'] ?? 0);
            } else {
                $total += ($item['price'] ?? 0) * ($item['quantity'] ?? 1);
            }
        }
        
        $this->renderLayout('header', 'public/cart', [
            'cartItems' => $cartItems,
            'total' => $total
        ]);
    }
    
    public function add() {
        // Check if user is logged in
        if (!isLoggedIn()) {
            $_SESSION['error'] = 'Veuillez vous connecter pour effectuer une réservation.';
            redirect('/login');
            return;
        }
        
        $item = null;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $type = sanitize($_POST['type']);
            
            // Handle hotel reservation with full details
            if ($type === 'hotel_reservation') {
                $item = [
                    'id' => (int)$_POST['id'],
                    'type' => $type,
                    'name' => sanitize($_POST['name']),
                    'check_in' => sanitize($_POST['check_in']),
                    'check_out' => sanitize($_POST['check_out']),
                    'room_type' => sanitize($_POST['room_type']),
                    'adults' => (int)($_POST['adults'] ?? 1),
                    'children' => (int)($_POST['children'] ?? 0),
                    'nights' => (int)($_POST['nights'] ?? 1),
                    'price_per_night' => (float)($_POST['price_per_night'] ?? 0),
                    'total_price' => (float)($_POST['total_price'] ?? 0),
                    'quantity' => 1,
                    'image' => null
                ];
            }
            // Handle transport booking with passengers
            elseif ($type === 'transport_booking') {
                $passengers = (int)($_POST['passengers'] ?? 1);
                $item = [
                    'id' => (int)$_POST['id'],
                    'type' => $type,
                    'name' => sanitize($_POST['name']),
                    'departure_date' => sanitize($_POST['departure_date']),
                    'passengers' => $passengers,
                    'price_per_person' => (float)($_POST['price'] ?? 0),
                    'total_price' => (float)$_POST['price'] * $passengers,
                    'available_seats' => (int)($_POST['available_seats'] ?? 20),
                    'quantity' => 1,
                    'image' => null
                ];
            }
            // Handle activity booking with participants
            elseif ($type === 'activity_booking') {
                $participants = (int)($_POST['participants'] ?? 1);
                $item = [
                    'id' => (int)$_POST['id'],
                    'type' => $type,
                    'name' => sanitize($_POST['name']),
                    'activity_date' => sanitize($_POST['activity_date']),
                    'duration' => sanitize($_POST['duration'] ?? ''),
                    'participants' => $participants,
                    'price_per_person' => (float)($_POST['price'] ?? 0),
                    'total_price' => (float)$_POST['price'] * $participants,
                    'available_spots' => (int)($_POST['available_spots'] ?? 20),
                    'quantity' => 1,
                    'image' => null
                ];
            }
            // Handle restaurant table booking
            elseif ($type === 'restaurant_booking') {
                $guests = (int)($_POST['guests'] ?? 1);
                $item = [
                    'id' => (int)$_POST['id'],
                    'type' => $type,
                    'name' => sanitize($_POST['name']),
                    'booking_date' => sanitize($_POST['booking_date']),
                    'booking_time' => sanitize($_POST['booking_time']),
                    'guests' => $guests,
                    'price_per_person' => (float)($_POST['price_per_person'] ?? 0),
                    'total_price' => (float)($_POST['total_price'] ?? 0),
                    'quantity' => 1,
                    'image' => null
                ];
            }
            // Handle regular items (hotel, transport, activity, etc.)
            else {
                $item = [
                    'id' => (int)$_POST['id'],
                    'type' => $type,
                    'name' => sanitize($_POST['name']),
                    'price' => (float)$_POST['price'],
                    'quantity' => (int)($_POST['quantity'] ?? 1),
                    'image' => $_POST['image'] ?? null
                ];
            }
        }
        
        // Handle GET requests
        if ($item === null && $_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'], $_GET['type'], $_GET['name'], $_GET['price'])) {
            $item = [
                'id' => (int)$_GET['id'],
                'type' => sanitize($_GET['type']),
                'name' => sanitize($_GET['name']),
                'price' => (float)$_GET['price'],
                'quantity' => 1,
                'image' => null
            ];
        }
        
        if ($item) {
            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }
            
            $found = false;
            
            // For hotel reservations, we check if same hotel + same dates exist
            if ($item['type'] === 'hotel_reservation') {
                foreach ($_SESSION['cart'] as &$cartItem) {
                    if ($cartItem['id'] === $item['id'] && 
                        $cartItem['type'] === 'hotel_reservation' &&
                        $cartItem['check_in'] === $item['check_in']) {
                        // Update existing reservation
                        $cartItem = $item;
                        $found = true;
                        break;
                    }
                }
            } else {
                foreach ($_SESSION['cart'] as &$cartItem) {
                    if ($cartItem['id'] === $item['id'] && $cartItem['type'] === $item['type']) {
                        $cartItem['quantity'] += $item['quantity'];
                        $found = true;
                        break;
                    }
                }
            }
            
            if (!$found) {
                $_SESSION['cart'][] = $item;
            }
            
            $_SESSION['success'] = 'Élément ajouté au panier';
        }
        
        // Redirect to cart after adding
        redirect('/cart');
    }
    
    public function remove() {
        if (isset($_GET['id']) && isset($_GET['type'])) {
            $id = (int)$_GET['id'];
            $type = sanitize($_GET['type']);
            
            foreach ($_SESSION['cart'] as $key => $item) {
                if ($item['id'] === $id && $item['type'] === $type) {
                    unset($_SESSION['cart'][$key]);
                    break;
                }
            }
            
            $_SESSION['cart'] = array_values($_SESSION['cart'] ?? []);
        }
        
        redirect('/cart');
    }
    
    public function clear() {
        $_SESSION['cart'] = [];
        redirect('/cart');
    }
}
