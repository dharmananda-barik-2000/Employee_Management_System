<?php
class Portfolio_model extends CI_Model {

    public function get_projects() {
        return $this->db->get('projects')->result();
    }

    public function save_contact($data) {
        return $this->db->insert('contacts', $data);
    }

    public function get_education(){
    	return $this->db->get('education')->result();
	}
}