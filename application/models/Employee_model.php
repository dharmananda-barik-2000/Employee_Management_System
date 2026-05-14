<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Employee_model extends CI_Model {

    public function get_all() {
        return $this->db->get('employees')->result();
    }

    public function insert($data) {
        return $this->db->insert('employees', $data);
    }

    public function update($id, $data) {
        return $this->db->where('id', $id)->update('employees', $data);
    }

    public function delete($id) {
        return $this->db->where('id', $id)->delete('employees');
    }

    public function fetch_docs() {

        $emp_id = $this->session->userdata('id');

        $data = $this->db->get_where('documents', [
            'emp_id' => $emp_id
        ])->result();

        echo json_encode($data);
    }
}