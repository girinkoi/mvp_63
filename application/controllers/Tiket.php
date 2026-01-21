<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tiket extends CI_Controller {

    function __construct()
    {
        parent::__construct();
        $this->load->helper('url'); 
        $this->load->database();
        $this->load->library('session');
        $this->load->model('M_tiket');
    }

    public function index(){



        if($this->session->userdata('is_logged_in') == true){

            $get = $this->M_tiket->get_all_tiket();

            $data = array(
                'list_tiket' => $get
            );
            $this->load->view('inc/header');
            $this->load->view('v_tiket', $data);
            $this->load->view('inc/footer');
        }else{
            redirect('login');
        }


    }
}
?>