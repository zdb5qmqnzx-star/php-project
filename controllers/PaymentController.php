<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Reservation.php';

class PaymentController extends Controller {
    private $reservationModel;
    
    public function __construct() {
        $this->reservationModel = new Reservation();
    }
    
    public function index() {
        // Vérifier que l'utilisateur est connecté
        if (!isLoggedIn()) {
            redirect('/login');
        }
        
        // Récupérer le panier de la session
        $cartItems = $_SESSION['cart'] ?? [];
        $total = 0;
        
        foreach ($cartItems as $item) {
            // Use total_price for booking types, otherwise price * quantity
            if (in_array($item['type'] ?? '', ['hotel_reservation', 'transport_booking', 'activity_booking', 'restaurant_booking'])) {
                $total += $item['total_price'] ?? 0;
            } else {
                $total += ($item['price'] ?? 0) * ($item['quantity'] ?? 1);
            }
        }
        
        if (empty($cartItems)) {
            redirect('/cart');
        }
        
        $this->renderLayout('header', 'public/payment', [
            'cartItems' => $cartItems,
            'total' => $total
        ]);
    }
    
    public function process() {
        // Vérifier que l'utilisateur est connecté
        if (!isLoggedIn()) {
            http_response_code(401);
            echo json_encode(['error' => 'Non authentifié']);
            exit;
        }
        
        // Récupérer les données du formulaire
        $paymentMethod = $_POST['payment_method'] ?? 'card';
        $cartItems = $_SESSION['cart'] ?? [];
        
        if (empty($cartItems)) {
            redirect('/cart');
        }
        
        // Calculer le total
        $total = 0;
        foreach ($cartItems as $item) {
            $total += $item['price'] * ($item['quantity'] ?? 1);
        }
        
        // Simuler le traitement du paiement
        $paymentData = $this->simulatePayment([
            'payment_method' => $paymentMethod,
            'card_number' => sanitize($_POST['card_number'] ?? ''),
            'card_name' => sanitize($_POST['card_name'] ?? ''),
            'email' => sanitize($_POST['email'] ?? ''),
            'amount' => $total,
            'currency' => 'DH'
        ]);
        
        // Si le paiement est réussi
        if ($paymentData['success']) {
            // Créer une réservation pour chaque article
            foreach ($cartItems as $item) {
                $reservationData = [
                    'user_id' => $_SESSION['user_id'],
                    'item_id' => $item['id'],
                    'item_type' => $item['type'],
                    'item_name' => $item['name'],
                    'guests' => $item['passengers'] ?? $item['participants'] ?? $item['quantity'] ?? 1,
                    'total_price' => $item['total_price'] ?? ($item['price'] * ($item['quantity'] ?? 1)),
                    'status' => 'confirmed'
                ];
                
                // Add dates based on type
                if ($item['type'] === 'hotel_reservation') {
                    $reservationData['check_in'] = $item['check_in'] ?? null;
                    $reservationData['check_out'] = $item['check_out'] ?? null;
                } elseif ($item['type'] === 'transport_booking') {
                    $reservationData['check_in'] = $item['departure_date'] ?? null;
                } elseif ($item['type'] === 'activity_booking') {
                    $reservationData['check_in'] = $item['activity_date'] ?? null;
                } elseif ($item['type'] === 'restaurant_booking') {
                    $reservationData['check_in'] = $item['booking_date'] ?? null;
                    $reservationData['guests'] = $item['guests'] ?? 1;
                }
                
                $this->reservationModel->create($reservationData);
            }
            
            // Vider le panier
            $_SESSION['cart'] = [];
            
            // Stocker les réservations confirmées pour les billets
            $confirmedBookings = [];
            foreach ($cartItems as $item) {
                $confirmedBookings[] = [
                    'id' => $item['id'],
                    'type' => $item['type'],
                    'name' => $item['name'],
                    'total_price' => $item['total_price'] ?? ($item['price'] * ($item['quantity'] ?? 1))
                ];
                
                // Stocker les infos spécifiques pour le billet
                if ($item['type'] === 'transport_booking') {
                    $_SESSION['transport_booking_' . $item['id']] = $item;
                } elseif ($item['type'] === 'hotel_reservation') {
                    $_SESSION['hotel_booking_' . $item['id']] = $item;
                } elseif ($item['type'] === 'activity_booking') {
                    $_SESSION['activity_booking_' . $item['id']] = $item;
                } elseif ($item['type'] === 'restaurant_booking') {
                    $_SESSION['restaurant_booking_' . $item['id']] = $item;
                }
            }
            $_SESSION['confirmed_bookings'] = $confirmedBookings;
            
            // Stocker les données de confirmation dans la session
            $_SESSION['payment_confirmation'] = [
                'transaction_id' => $paymentData['transaction_id'],
                'amount' => $total,
                'payment_method' => $paymentMethod,
                'timestamp' => date('Y-m-d H:i:s'),
                'items_count' => count($cartItems),
                'bookings' => $confirmedBookings
            ];
            
            // Rediriger vers la page de confirmation
            redirect('/payment/confirmation');
        } else {
            // Rediriger avec erreur
            $_SESSION['error'] = 'Le paiement a échoué. Veuillez réessayer.';
            redirect('/payment');
        }
    }
    
public function confirmation() {
        // Vérifier que l'utilisateur est connecté
        if (!isLoggedIn()) {
            redirect('/login');
        }
        
        // Vérifier qu'il y a une confirmation de paiement
        if (empty($_SESSION['payment_confirmation'])) {
            redirect('/cart');
        }
        
        $confirmation = $_SESSION['payment_confirmation'];
        
        // Garder les réservations confirmées pour les billets
        $bookings = $_SESSION['confirmed_bookings'] ?? [];
        
        // Ne pas reafficher la confirmation après rechargement
        unset($_SESSION['payment_confirmation']);
        
        $this->renderLayout('header', 'public/payment-confirmation', [
            'confirmation' => $confirmation,
            'bookings' => $bookings
]);
    }
    
    /**
     * Simule le traitement du paiement
     */
    private function simulatePayment($data) {
        // Simuler un délai de traitement
        usleep(500000); // 0.5 secondes
        
        // Simulation: 95% de réussite, 5% d'échec
        $success = (rand(1, 100) <= 95);
        
        // Générer un ID de transaction
        $transactionId = 'TXN-' . strtoupper(substr(md5(microtime()), 0, 12));
        
        return [
            'success' => $success,
            'transaction_id' => $transactionId,
            'amount' => $data['amount'],
            'currency' => $data['currency'],
            'payment_method' => $data['payment_method'],
            'timestamp' => date('Y-m-d H:i:s'),
            'message' => $success ? 'Paiement traité avec succès' : 'Paiement refusé'
        ];
    }
    
    public function transportTicket() {
        if (!isLoggedIn()) {
            redirect('/login');
        }
        
        $transportId = (int)($_GET['id'] ?? 0);
        
        if (!$transportId) {
            redirect('/profile');
        }
        
        // Try to get booking from database
        require_once __DIR__ . '/../models/Reservation.php';
        require_once __DIR__ . '/../models/Transport.php';
        
        $reservationModel = new Reservation();
        $transportModel = new Transport();
        
        $transport = $transportModel->getById($transportId);
        
        // Find the user's reservation for this transport
        $reservations = $reservationModel->getUserReservations($_SESSION['user_id']);
        $transportItem = null;
        
        foreach ($reservations as $res) {
            $resData = is_array($res) ? $res : (array)$res;
            if ($resData['item_id'] == $transportId && strpos($resData['item_type'] ?? '', 'transport') !== false) {
                $transportItem = [
                    'id' => $transportId,
                    'type' => 'transport_booking',
                    'name' => $resData['item_name'] ?? 'Transport',
                    'departure_date' => $resData['check_in'] ?? date('Y-m-d'),
                    'passengers' => $resData['guests'] ?? 1,
                    'total_price' => $resData['total_price'] ?? 0
                ];
                break;
            }
        }
        
        if (!$transportItem || !$transport) {
            // Try session as fallback
            $transportItem = $_SESSION['transport_booking_' . $transportId] ?? null;
            if (!$transportItem) {
                $bookings = $_SESSION['confirmed_bookings'] ?? [];
                foreach ($bookings as $item) {
                    if (isset($item['type']) && strpos($item['type'], 'transport') !== false && $item['id'] == $transportId) {
                        $transportItem = $item;
                        break;
                    }
                }
            }
            if (!$transportItem) {
                redirect('/profile');
            }
        }
        
        // Render the ticket view
        $this->renderLayout('header', 'public/transport_ticket', [
            'transport' => $transport,
            'transportItem' => $transportItem,
            'bookingRef' => 'VP-' . strtoupper(substr(md5(uniqid()), 0, 8)),
            'bookingDate' => date('d/m/Y H:i'),
            'passengers' => $transportItem['passengers'] ?? 1
        ]);
    }
}
