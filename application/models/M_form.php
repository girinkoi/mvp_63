<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_form extends CI_Model {

     public function pesan($id)
    {
        $data['tiket'] = $this->db
            ->get_where('bus_types', ['id' => $id])
            ->row();
        return $data;
    }

    public function insert_data($data)
    {
         return $this->db->insert('tickets', $data);
    }

    public function get_tujuan()
    {
        return $this->db->get('routes')->result();
    }

    public function get_price($bus_type_id, $route_id)
{
    $this->db->where('bus_type_id', $bus_type_id);
    $this->db->where('route_id', $route_id);
    return $this->db->get('route_prices')->row();
}

}   
?>      