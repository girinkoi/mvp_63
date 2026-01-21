<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

    function __construct()
    {
        parent::__construct();
        $this->load->helper('url'); 
        $this->load->database();
        $this->load->library('session');
    }

    public function index(){

    if ($this->session->userdata('is_logged_in') == true) {
        redirect('dashboard');
    }else{
        $this->load->view('v_login');
    }
    }

   
    
    
    public function login()
{
    

    $username = $this->input->post('username');
    $password = $this->input->post('password');

    // cek login hardcode
    if ($username == 'admin' && $password == 'admin') {

        $this->session->set_userdata('is_logged_in', true);
        redirect('dashboard');

    } else {
        $this->session->set_flashdata('error', 'Invalid username or password.');
        redirect('login');
    }
}

    public function logout(){
        $this->session->unset_userdata('is_logged_in');
        redirect('login');
    }

    

    
}


 // public function login(){
    //     $username = $this->input->post('username');
    //     $password = $this->input->post('password');

    //     if($this->session->userdata('is_logged_in') == true){
    //         redirect('dashboard');
    //     }else{
    //         if($username === 'admin' && $password === 'admin'){
    //             $this->session->set_userdata('is_logged_in', true);
    //             redirect('dashboard');
    //         }else{
    //             $this->session->set_flashdata('error', 'Invalid username or password.');
    //             redirect('login');
    //         }
    //     }
        
       
    // }
?>