<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Notification_model extends CI_Model {

    public function insert($data) {
        return $this->db->insert('notifications', $data);
    }

    public function get_all($emp_id) {
        return $this->db->get_where('notifications', ['emp_id' => $emp_id])->result();
    }

    public function mark_read($id) {
        return $this->db->where('id', $id)
                        ->update('notifications', ['is_read' => 1]);
    }
}