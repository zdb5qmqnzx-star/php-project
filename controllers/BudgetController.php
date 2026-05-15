<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Destination.php';
require_once __DIR__ . '/../models/Hotel.php';
require_once __DIR__ . '/../models/Restaurant.php';
require_once __DIR__ . '/../models/Transport.php';
require_once __DIR__ . '/../models/Activity.php';
require_once __DIR__ . '/../models/TripPlanner.php';

class BudgetController extends Controller {
    private $destinationModel;
    private $hotelModel;
    private $restaurantModel;
    private $transportModel;
    private $activityModel;
    private $tripPlannerModel;
    
    public function __construct() {
        $this->destinationModel = new Destination();
        $this->hotelModel = new Hotel();
        $this->restaurantModel = new Restaurant();
        $this->transportModel = new Transport();
        $this->activityModel = new Activity();
        $this->tripPlannerModel = new TripPlanner();
    }
    
    public function index() {
        $destinations = $this->destinationModel->getAll();
        $this->renderLayout('header', 'public/budget_planner', ['destinations' => $destinations]);
    }
    
    public function generate() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $destinationId = (int)$_POST['destination_id'];
            $budget = (float)$_POST['budget'];
            $duration = (int)$_POST['duration'];
            $people = (int)$_POST['people'] ?? 1;
            
            $destination = $this->destinationModel->getById($destinationId);
            $hotels = $this->hotelModel->getByDestination($destinationId);
            $restaurants = $this->restaurantModel->getByDestination($destinationId);
            $transports = $this->transportModel->getByDestination($destinationId);
            $activities = $this->activityModel->getByDestination($destinationId);
            
            $allocation = [
                'hotel' => $budget * 0.45,
                'transport' => $budget * 0.30,
                'activities' => $budget * 0.15,
                'restaurants' => $budget * 0.10
            ];
            
            $selectedHotel = null;
            foreach ($hotels as $hotel) {
                $totalHotelPrice = $hotel->price_per_night * $duration;
                if ($totalHotelPrice <= $allocation['hotel']) {
                    if (!$selectedHotel || $hotel->stars > $selectedHotel->stars) {
                        $selectedHotel = $hotel;
                    }
                }
            }
            
            $selectedTransports = [];
            foreach ($transports as $transport) {
                if ($transport->price <= $allocation['transport'] / 2) {
                    $selectedTransports[] = $transport;
                    if (count($selectedTransports) >= 2) break;
                }
            }
            
            $selectedActivities = [];
            $activitiesBudget = $allocation['activities'] / 3;
            foreach ($activities as $activity) {
                if ($activity->price <= $activitiesBudget && count($selectedActivities) < 3) {
                    $selectedActivities[] = $activity;
                }
            }
            
            $selectedRestaurants = [];
            $restaurantsBudget = $allocation['restaurants'] / ($duration * 2);
            foreach ($restaurants as $restaurant) {
                if ($restaurant->avg_price <= $restaurantsBudget && count($selectedRestaurants) < 4) {
                    $selectedRestaurants[] = $restaurant;
                }
            }
            
            $totalHotel = $selectedHotel ? $selectedHotel->price_per_night * $duration : 0;
            $totalTransport = array_sum(array_column($selectedTransports, 'price'));
            $totalActivities = array_sum(array_column($selectedActivities, 'price'));
            $totalRestaurants = array_sum(array_column($selectedRestaurants, 'avg_price')) * 2;
            $totalSpent = $totalHotel + $totalTransport + $totalActivities + $totalRestaurants;
            
            $plan = [
                'hotel' => $selectedHotel,
                'hotel_total' => $totalHotel,
                'transports' => $selectedTransports,
                'transport_total' => $totalTransport,
                'activities' => $selectedActivities,
                'activities_total' => $totalActivities,
                'restaurants' => $selectedRestaurants,
                'restaurants_total' => $totalRestaurants,
                'total' => $totalSpent,
                'budget_remaining' => $budget - $totalSpent,
                'percentage_used' => round(($totalSpent / $budget) * 100, 1)
            ];
            
            if (isLoggedIn()) {
                $this->tripPlannerModel->create([
                    'user_id' => $_SESSION['user_id'],
                    'destination_id' => $destinationId,
                    'title' => 'Voyage à ' . $destination->city,
                    'budget' => $budget,
                    'duration' => $duration,
                    'people' => $people,
                    'generated_plan' => $plan,
                    'total_spent' => $totalSpent,
                    'status' => 'generated'
                ]);
            }
            
            $this->renderLayout('header', 'public/budget_planner', [
                'destinations' => $this->destinationModel->getAll(),
                'plan' => $plan,
                'destination' => $destination,
                'budget' => $budget,
                'duration' => $duration,
                'people' => $people
            ]);
        } else {
            redirect('/budget-planner');
        }
    }
}
