<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    function __construct()
    {
        parent::__construct();
        $this->load->helper('url'); 
        $this->load->database();
        $this->load->library('session');
    }

    public function index(){

    if ($this->session->userdata('is_logged_in') == true) {

        $this->load->view('inc/header');
        $this->load->view('v_index');
        $this->load->view('inc/footer');

    }else{

        redirect('login');
    }

    }
}
?>