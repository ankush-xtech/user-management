<?php 

defined('BASEPATH') or exit('No direcct scripts allowed');

class MY_Controller extends CI_Controller{
    protected $current_user = null;

    public function __construct(){
        parent::__construct();

        $this->load->model('User_model');

        if($this->session->userdata('user_id')){
            $this->current_user = $this->User_model->get_user_by_id($this->session->userdata('user_id'));
        }
    }

     // Require user to be logged in
    protected function require_login(){
        if(!$this->session->userdata('logged_in')){
            $this->session->set_flashdata('error', 'Please Login First');
            redirect('auth/login');
            exit;
        }
    }

    // Require a specific role or one of multiple roles
    protected function require_role($roles){
        $this->require_login();
        if(!$this->current_user){
            $this->session->set_flashdata('error','user not found');
            redirect('auth/login');
            exit;
        }

        //block inactive users too (status=0)
        if(isset($this->current_user['status']) && $this->current_user['status']!=1){
            $this->session->set_flashdata('error', 'Your account is inactive');
            redirect('auth/login');
            exit;
        }

        $userRole = $this->current_user['role'];
        if(is_array($roles)){
            if(!in_array($userRole,$roles)){
                $this->access_denied();
            }else{
                if($userRole !==$roles){
                    $this->access_denied();
                }
            }
        }
    }
    
    protected function access_denied(){
        // you can show a 403 page instead 
        $this->session->set_flashdata('error' , 'you are not allowed to access this page');
        redirect('auth/login');
        exit;
    }
}


?>