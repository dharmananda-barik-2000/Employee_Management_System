<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Attendance_model extends CI_Model {

    public function get_today($emp_id, $date) {
        return $this->db->get_where('attendance', [
            'emp_id' => $emp_id,
            'date' => $date
        ])->row();
    }

    public function punch_in($data) {
        return $this->db->insert('attendance', $data);
    }

    public function punch_out($id, $time) {
        return $this->db->where('id', $id)
                        ->update('attendance', ['check_out' => $time]);
    }

    public function get_all() {
        return $this->db->get('attendance')->result();
    }

    public function get_emp_name($emp_id){
        $this->db->select('name');
        $this->db->where('id',$emp_id);
        $data = $this->db->get('users');
        return $data->row_array();
    }
}