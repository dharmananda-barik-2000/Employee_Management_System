<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Attendance extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper('auth_helper');
        check_login();

        $this->load->model('Attendance_model');
    }

    // Attendance Page
    public function index() {
        $data['role'] = $this->session->userdata('role');

        $this->load->view('layouts/header');
        $this->load->view('layouts/sidebar',$data);
        $this->load->view('attendance/index');
        $this->load->view('layouts/footer');
    }

    // PUNCH IN
    public function punch_in() {

        $emp_id = $this->session->userdata('id');
        $date = date('Y-m-d');

        $existing = $this->Attendance_model->get_today($emp_id, $date);

        if(!$existing){

            $data = [
                'emp_id' => $emp_id,
                'date' => $date,
                'check_in' => date('H:i:s'),
                'status' => 'PRESENT'
            ];

            $this->Attendance_model->punch_in($data);

            echo json_encode(['status' => 'in']);
        } else {
            echo json_encode(['status' => 'already']);
        }
    }

    // PUNCH OUT
    public function punch_out() {

        $emp_id = $this->session->userdata('id');
        $date = date('Y-m-d');

        $record = $this->Attendance_model->get_today($emp_id, $date);

        if($record){

            $this->Attendance_model->punch_out($record->id, date('H:i:s'));

            echo json_encode(['status' => 'out']);
        }
    }

    // ADMIN VIEW
    public function fetch_all() {
        echo json_encode($this->Attendance_model->get_all());
    }
}