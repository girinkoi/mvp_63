<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kelola extends CI_Controller {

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

            $get = $this->M_tiket->get_data_tiket();

            $data = array(
                'list_tiket' => $get
            );
            $this->load->view('inc/header');
            $this->load->view('v_kelola', $data);
            $this->load->view('inc/footer');
        }else{
            redirect('login');
        }


    }

    public function delete($id)
    {
        if ($this->M_tiket->delete_tiket($id)) {
            $this->session->set_flashdata('success', 'Tiket berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus tiket.');
        }
        redirect('kelola');
    }
}
?>