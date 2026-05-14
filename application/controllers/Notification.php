<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Notification extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper('auth_helper');
        check_login();

        $this->load->model('Notification_model');
    }

    public function index() {
        $this->load->view('notifications/index');
    }

    public function fetch() {
        $emp_id = $this->session->userdata('id');
        echo json_encode($this->Notification_model->get_all($emp_id));
    }

    public function mark_read() {
        $id = $this->input->post('id');
        $this->Notification_model->mark_read($id);
        echo json_encode(['status' => 'read']);
    }
}