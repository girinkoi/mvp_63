<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_tiket extends CI_Model {

    public function get_all_tiket()
    {
        $query = $this->db->get('bus_types');
        return $query->result();
    }

    public function get_data_tiket()
    {
        $sql = "SELECT tickets.*,
        bus_types.name AS bus_type_name,
        routes.route AS route_name
        FROM tickets 
        JOIN bus_types ON tickets.bus_type_id = bus_types.id
        JOIN routes ON tickets.route_id = routes.id";

        $query = $this->db->query($sql);
        return $query->result();
    }

    public function delete_tiket($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('tickets');
    }

}   
?>  