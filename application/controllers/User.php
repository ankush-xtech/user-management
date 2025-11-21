<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');

        // load ViewModel manually
        require_once APPPATH . 'viewmodels/UserViewModel.php';
    }

   

    public function index()
    {
        $users = $this->User_model->get_all_users();

        $userViewModels = array();
        foreach ($users as $user) {
            $userViewModels[] = new UserViewModel($user);
        }

        $data['users'] = $userViewModels;

        $this->load->view('users_list', $data);
    }


    public function profile($id)    
    {
        $user = $this->User_model->get_user_by_id($id);

        if (!$user) {
            show_404();
        }

        $userVM = new UserViewModel($user);

        $data['user'] = $userVM;

        $this->load->view('user_profile', $data);
    }

    public function create()
{
    // Set validation rules
    $this->form_validation->set_rules('first_name', 'First Name', 'required|trim');
    $this->form_validation->set_rules('last_name', 'Last Name', 'required|trim');
    $this->form_validation->set_rules('email', 'Email', 'required|valid_email|trim');
    $this->form_validation->set_rules('dob', 'Date of Birth', 'required');

    if ($this->form_validation->run() == FALSE) {
        // Show the form again with validation errors
        $this->load->view('user_form');
    } else {
        // Gather data from form
        $data = array(
            'first_name' => $this->input->post('first_name', TRUE),
            'last_name'  => $this->input->post('last_name', TRUE),
            'email'      => $this->input->post('email', TRUE),
            'dob'        => $this->input->post('dob', TRUE),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        );

        $this->User_model->create_user($data);

        $this->session->set_flashdata('success', 'User created successfully.');
        redirect('user');
    }
}


public function edit($id)
{
    $user = $this->User_model->get_user_by_id($id);

    if (!$user) {
        show_404();
    }

  
    $this->form_validation->set_rules('first_name', 'First Name', 'required|trim');
    $this->form_validation->set_rules('last_name', 'Last Name', 'required|trim');
    $this->form_validation->set_rules('email', 'Email', 'required|valid_email|trim');
    $this->form_validation->set_rules('dob', 'Date of Birth', 'required');

    if ($this->form_validation->run() == FALSE) {

        // Pass existing user data to form so it can pre-fill
        $data['user'] = $user;
        $this->load->view('user_form', $data);

    } else {

        $updateData = array(
            'first_name' => $this->input->post('first_name', TRUE),
            'last_name'  => $this->input->post('last_name', TRUE),
            'email'      => $this->input->post('email', TRUE),
            'dob'        => $this->input->post('dob', TRUE),
            'updated_at' => date('Y-m-d H:i:s'),

        );

        $this->User_model->update_user($id, $updateData);

        $this->session->set_flashdata('success', 'User updated successfully.');
        redirect('user');
    }
}

public function delete($id)
{
    $user = $this->User_model->get_user_by_id($id);

    if (!$user) {
        show_404();
    }

    $this->User_model->delete_user($id);

    $this->session->set_flashdata('success', 'User deleted successfully.');
    redirect('user');
}

public function api($id = null)
{
    if ($id === null) {
        // Return all users
        $users = $this->User_model->get_all_users();
        $result = [];

        foreach ($users as $user) {
            $vm = new UserViewModel($user);
            $result[] = $vm->toArray();
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($result));

    } else {
        // Return single user
        $user = $this->User_model->get_user_by_id($id);

        if (!$user) {
            $this->output
                ->set_status_header(404)
                ->set_content_type('application/json')
                ->set_output(json_encode(['error' => 'User not found']));
            return;
        }

        $vm = new UserViewModel($user);

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($vm->toArray()));
    }
}



}