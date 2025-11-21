<?php


defined('BASEPATH') or exit('No direct scripts access allowed');

class Admin_Dashboard extends MY_Controller{
      public function __construct()
    {
        parent::__construct();

        // only admin can access
        $this->require_role('admin');

        // load Dashboard ViewModel
        require_once APPPATH . 'viewmodels/DashboardViewModel.php';
    }

    public function index(){
        $stats = [
            'total_users' => $this->User_model->count_all_users(),
            'active_users' => $this->User_model->count_active_users(),

        ];
        $dashboard = new DashboardViewModel($stats);

        $data = [];
        $data['title'] = "Admin Dashboard";
        $data['view'] = 'dashboard/admin_dashboard';
        $data['viewData'] = [
            'user_name' => $this->current_user['first_name'].' ' . $this->current_user['last_name'],
            'role' => $this->current_user['role'],
            'dashboard'=>$dashboard,
        ];

        $this->load->view('layouts/main',$data);
    }
}