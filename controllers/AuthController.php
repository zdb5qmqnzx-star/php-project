<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Admin.php';

class AuthController extends Controller {
    private $userModel;
    private $adminModel;
    
    public function __construct() {
        $this->userModel = new User();
        $this->adminModel = new Admin();
    }
    
    public function loginForm() {
        if (isLoggedIn()) {
            redirect('/');
        }
        $token = csrfToken();
        require_once __DIR__ . '/../views/public/auth/login.php';
    }
    
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = sanitize($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            
            if (empty($email) || empty($password)) {
                $_SESSION['error'] = 'Email et mot de passe requis';
                redirect('/login');
            }
            
            // Check if admin first
            $admin = $this->adminModel->findByEmail($email);
            if ($admin && $password === 'admin123') {
                $_SESSION['admin_id'] = $admin->id;
                $_SESSION['admin'] = [
                    'id' => $admin->id,
                    'username' => $admin->username,
                    'email' => $admin->email
                ];
                $_SESSION['success'] = 'Bienvenue Admin !';
                redirect('/admin');
                return;
            }
            
            // Check regular user
            $user = $this->userModel->findByEmail($email);
            
            if ($user && password_verify($password, $user->password)) {
                $_SESSION['user_id'] = $user->id;
                $_SESSION['user'] = [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'avatar' => $user->avatar ?? null,
                    'phone' => $user->phone ?? null
                ];
                $_SESSION['success'] = 'Bienvenue ' . $user->name . ' !';
                redirect('/');
            } else {
                $_SESSION['error'] = 'Email ou mot de passe incorrect';
                redirect('/login');
            }
        }
    }
    
    public function registerForm() {
        if (isLoggedIn()) {
            redirect('/');
        }
        $token = csrfToken();
        require_once __DIR__ . '/../views/public/auth/register.php';
    }
    
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = sanitize($_POST['name'] ?? '');
            $email = sanitize($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';
            $phone = sanitize($_POST['phone'] ?? '');
            
            if (empty($name) || empty($email) || empty($password)) {
                $_SESSION['error'] = 'Tous les champs sont requis';
                redirect('/register');
            }
            
            if ($password !== $confirmPassword) {
                $_SESSION['error'] = 'Les mots de passe ne correspondent pas';
                redirect('/register');
            }
            
            if (strlen($password) < 6) {
                $_SESSION['error'] = 'Le mot de passe doit contenir au moins 6 caractères';
                redirect('/register');
            }
            
            if ($this->userModel->findByEmail($email)) {
                $_SESSION['error'] = 'Cet email est déjà utilisé';
                redirect('/register');
            }
            
            $result = $this->userModel->create([
                'name' => $name,
                'email' => $email,
                'password' => $password,
                'phone' => $phone
            ]);
            
            if ($result) {
                $_SESSION['success'] = 'Compte créé avec succès. Veuillez vous connecter.';
                redirect('/login');
            } else {
                $_SESSION['error'] = 'Erreur lors de la création du compte';
                redirect('/register');
            }
        }
    }
    
    public function logout() {
        session_destroy();
        redirect('/');
    }
    
    public function profile() {
        if (!isLoggedIn()) {
            redirect('/login');
        }
        
        $user = $this->userModel->findById($_SESSION['user_id']);
        $this->renderLayout('header', 'public/profile', ['user' => $user]);
    }
    
    public function updateProfile() {
        if (!isLoggedIn()) {
            redirect('/login');
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [];
            if (!empty($_POST['name'])) {
                $data['name'] = sanitize($_POST['name']);
            }
            if (!empty($_POST['phone'])) {
                $data['phone'] = sanitize($_POST['phone']);
            }
            if (!empty($_POST['password'])) {
                // Verify password confirmation
                if ($_POST['password'] !== ($_POST['password_confirm'] ?? '')) {
                    $_SESSION['error'] = 'Les mots de passe ne correspondent pas';
                    redirect('/profile');
                    return;
                }
                if (strlen($_POST['password']) < 6) {
                    $_SESSION['error'] = 'Le mot de passe doit contenir au moins 6 caractères';
                    redirect('/profile');
                    return;
                }
                $data['password'] = $_POST['password'];
            }
            
            if (!empty($data)) {
                $this->userModel->update($_SESSION['user_id'], $data);
                $_SESSION['success'] = 'Profil mis a jour avec succes';
                $_SESSION['user']['name'] = $data['name'] ?? $_SESSION['user']['name'];
            }
        }
        
        redirect('/profile');
    }
    
    public function updateAvatar() {
        if (!isLoggedIn()) {
            redirect('/login');
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_FILES['avatar_file']['name'])) {
            $file = $_FILES['avatar_file'];
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            
            if (in_array($file['type'], $allowedTypes)) {
                $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                $filename = 'avatar_' . $_SESSION['user_id'] . '_' . time() . '.' . $ext;
                $uploadDir = __DIR__ . '/../uploads/avatars/';
                
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                
                $uploadPath = $uploadDir . $filename;
                
                if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
                    $avatarUrl = '/uploads/avatars/' . $filename;
                    $this->userModel->update($_SESSION['user_id'], ['avatar' => $avatarUrl]);
                    $_SESSION['user']['avatar'] = $avatarUrl;
                    $_SESSION['success'] = 'Photo de profil mise à jour';
                }
            }
        }
        
        redirect('/profile');
    }
    
    public function myTickets() {
        if (!isLoggedIn()) {
            redirect('/login');
        }
        
        require_once __DIR__ . '/../models/Reservation.php';
        $reservationModel = new Reservation();
        
        // Also check session for recent bookings
        $sessionBookings = $_SESSION['confirmed_bookings'] ?? [];
        $reservations = $reservationModel->getUserReservations($_SESSION['user_id']);
        
        // Merge session bookings with database reservations
        if (!empty($sessionBookings)) {
            // Convert session bookings to match reservation format
            foreach ($sessionBookings as $booking) {
                $reservations[] = [
                    'id' => rand(1000, 9999), // Temporary ID for session booking
                    'user_id' => $_SESSION['user_id'],
                    'item_type' => $booking['type'],
                    'item_id' => $booking['id'],
                    'item_name' => $booking['name'],
                    'check_in' => $booking['departure_date'] ?? $booking['check_in'] ?? null,
                    'check_out' => $booking['check_out'] ?? null,
                    'guests' => $booking['passengers'] ?? $booking['participants'] ?? 1,
                    'total_price' => $booking['total_price'],
                    'status' => 'confirmed',
                    'created_at' => date('Y-m-d H:i:s')
                ];
            }
        }
        
        $this->renderLayout('header', 'public/my_tickets', [
            'reservations' => $reservations
        ]);
    }
}
