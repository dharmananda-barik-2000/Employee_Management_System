<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Salary_model extends CI_Model {

    public function insert($data) {
        return $this->db->insert('salary', $data);
    }

    public function get_all() {
        return $this->db->get('salary')->result();
    }

    public function get_employee_attendance($emp_id, $month) {

        $this->db->select("*");
        $this->db->from("attendance");
        $this->db->where("emp_id", $emp_id);
        $this->db->like("date", $month); // YYYY-MM
        return $this->db->get()->result();
    }

    public function get_employee_id(){
        return $this->db->get('employees')->result();
    }
}