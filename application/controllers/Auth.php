<?php 

defined('BASEPATH') or exit('No Direct script access allowed');

class Auth extends CI_Controller{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
    }

    
    public function register()
    {
        $this->form_validation->set_rules('first_name', 'First Name' , 'required|trim');
        $this->form_validation->set_rules('last_name' , 'Last Name' , 'required|trim');
        $this->form_validation->set_rules('email' , 'Email', 'required|valid_email|is_unique[users.email]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        $this->form_validation->set_rules('confirm_password', 'Confirm Password', 'required|matches[password]');



        if($this->form_validation->run()===FALSE){
            $this->load->view('auth/register');
        }else{
            $data = [
                'first_name' => $this->input->post('first_name' , TRUE),
                'last_name' => $this->input->post('last_name', TRUE),
                'email' => $this->input->post('email', TRUE),
                'password'   => password_hash($this->input->post('password'), PASSWORD_BCRYPT),
                'dob'        => $this->input->post('dob', TRUE),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            $this->User_model->create_user($data);
            $this->session->set_flashdata('success', 'Registration Successfull. Please Login');
            redirect('auth/login');
        }
    }


    public function login(){
     $this->form_validation->set_rules('email', "Email",'required|valid_email');
     $this->form_validation->set_rules('password','Password'. 'required|');
        if($this->form_validation->run()==FALSE){
            $this->load->view('auth/login');
        }else{
       
            $email = $this->input->post('email', TRUE);
            $password = $this->input->post('password');

            $user = $this->User_model->get_user_by_email($email);

            if($user && password_verify($password,$user['password'])){
                $this->session->set_userdata([
                    'user_id'=>$user['id'],
                    'user_name' =>$user['first_name'] . ' ' . $user['last_name'],
                    'user_email' => $user['email'],
                    'role'       => $user['role'], 
                    'logged_in' =>TRUE
                ]);
                
            if ($user['role'] === 'admin') {
                redirect('admin_dashboard');
            } else {
                     
                redirect('user_dashboard');
            }  
         }
            else{
                $this->session->set_flashdata('error', 'Invalid email or password ');
                redirect('auth/login');
            }

        }

    }


    public function dashboard(){
        // echo "this is a user dashboard";
        $this->load->view('dashboard/user_dashboard');
    }

    public function logout(){
        $this->session->sess_destroy();
        redirect('auth/login');
    }
}



   


?>