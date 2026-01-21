<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Form extends CI_Controller {

    function __construct()
    {
        parent::__construct();
        $this->load->helper('url'); 
        $this->load->database();
        $this->load->library('session');
        $this->load->library('form_validation');
        $this->load->model('M_form');
    }

    // Buka form pemesanan
    public function pesan($id = null)
    {
       if($this->session->userdata('is_logged_in') == true){
             if ($id === null) show_error('ID bus tidak ditemukan.');

        // Ambil data bus dan tujuan
            $data['pesan'] = $this->M_form->pesan($id);
            $data['routes'] = $this->M_form->get_tujuan(); // ambil semua tujuan

            if (!$data['pesan']['tiket']) show_error('Bus tidak ditemukan.');

            $this->load->view('inc/header');
            $this->load->view('form_pesan', $data);
            $this->load->view('inc/footer');
       }else{
              redirect('login');
        }
    }

    // Submit form pemesanan
    public function add()
    {
        $this->form_validation->set_rules('customer_name', 'Nama Pemesan', 'required');
        $this->form_validation->set_rules('phone_number', 'Nomor Telepon', 'required');
        $this->form_validation->set_rules('route_id', 'Tujuan', 'required');
        $this->form_validation->set_rules('seat_number', 'Nomor Kursi', 'required|integer|greater_than[0]|less_than_equal_to[30]');
        $this->form_validation->set_rules('payment_method', 'Payment Method', 'required');

        if($this->form_validation->run() == FALSE) {

            // reload form
            $id = $this->input->post('bus_type_id'); // ambil ID dari hidden input
            $data['pesan'] = $this->M_form->pesan($id);
            $data['routes'] = $this->M_form->get_tujuan();

            $this->load->view('inc/header');
            $this->load->view('form_pesan', $data);
            $this->load->view('inc/footer');

        } else {
            $bus_type_id = $this->input->post('bus_type_id');
            $route_id = $this->input->post('route_id');
            $seat_number = $this->input->post('seat_number');

            // Cek total tiket sudah 30 atau belum
            $total_tiket = $this->db
                ->where('bus_type_id', $bus_type_id)
                ->where('route_id', $route_id)
                ->count_all_results('tickets');

            if($total_tiket >= 30){
                $this->session->set_flashdata('error', 'Maaf, semua kursi sudah penuh.');
                redirect('form/pesan/' . $bus_type_id);
            }

            // Cek kursi sudah dipakai
            $kursi_exist = $this->db
                ->where('bus_type_id', $bus_type_id)
                ->where('route_id', $route_id)
                ->where('seat_number', $seat_number)
                ->get('tickets')
                ->num_rows();

            if($kursi_exist > 0){
                $this->session->set_flashdata('error', 'Nomor kursi ini sudah dipesan.');
                redirect('form/pesan/' . $bus_type_id);
            }

            // Ambil harga dari route_prices
            $price_row = $this->M_form->get_price($bus_type_id, $route_id);
            $price = $price_row ? $price_row->price : 0;

            // Insert tiket
            $data_insert = array(
                'customer_name' => $this->input->post('customer_name'),
                'phone_number' => $this->input->post('phone_number'),
                'bus_type_id' => $bus_type_id,
                'route_id' => $route_id,
                'seat_number' => $seat_number,
                'payment_method' => $this->input->post('payment_method'),
                'price' => $price
            );

            $insert = $this->M_form->insert_data($data_insert);

            if($insert){
                $this->session->set_flashdata('success', 'Tiket berhasil ditambahkan!');
                redirect('tiket');
            }else{
                $this->session->set_flashdata('error', 'Gagal menambahkan tiket.');
                redirect('form/pesan/' . $bus_type_id);
            }
        }
    }

}
?>
