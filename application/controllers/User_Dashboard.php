<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_Dashboard extends MY_Controller {

    public function __construct()
    {
        parent::__construct();

        // only normal users allowed here
        $this->require_role('user');

        // if you need some dashboard stats for user too, you can also use DashboardViewModel
        require_once APPPATH . 'viewmodels/DashboardViewModel.php';
    }

    public function index()
    {
        // Example: maybe user sees only basic stats or their own info
        $stats = [
            'total_users'   => $this->User_model->count_all_users(),
            'active_users'  => $this->User_model->count_active_users(),
        ];

        $dashboard = new DashboardViewModel($stats);

        $data = [];
        $data['title'] = 'User Dashboard';
        $data['view'] = 'dashboard/user_dashboard';
        $data['viewData'] = [
            'user_name' => $this->current_user['first_name'].' '.$this->current_user['last_name'],
            'role'      => $this->current_user['role'],
            'dashboard' => $dashboard,
        ];

        $this->load->view('layouts/main', $data);
    }
}
