<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Test extends CI_Controller {

	public function index()
	{
		$this->load->view('testing_view');
	}

     public function show_users()
    {
        // just for testing
        echo "This is show_users method";
    }
}


?>