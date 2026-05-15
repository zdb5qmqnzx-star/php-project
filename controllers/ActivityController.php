<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Activity.php';

class ActivityController extends Controller {
    private $activityModel;
    
    public function __construct() {
        $this->activityModel = new Activity();
    }
    
    public function index() {
        $filters = [];
        if (!empty($_GET['destination'])) {
            $filters['destination_id'] = (int)$_GET['destination'];
        }
        if (!empty($_GET['category'])) {
            $filters['category'] = sanitize($_GET['category']);
        }
        if (!empty($_GET['max_price'])) {
            $filters['max_price'] = (float)$_GET['max_price'];
        }
        
        $activities = $this->activityModel->getAll($filters);
        $categories = $this->activityModel->getCategories();
        $this->renderLayout('header', 'public/activities', ['activities' => $activities, 'filters' => $filters, 'categories' => $categories]);
    }
    
    public function show($id = null) {
        if (!$id) {
            redirect('/activities');
        }
        
        $activity = $this->activityModel->getById($id);
        if (!$activity) {
            redirect('/activities');
        }
        
        $this->renderLayout('header', 'public/activity_detail', ['activity' => $activity]);
    }
}
