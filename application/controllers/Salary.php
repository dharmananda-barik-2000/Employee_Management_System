<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Salary extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper('auth_helper');
        check_login();

        $this->load->model('Salary_model');
        $this->load->model('Employee_model');
    }

    // PAGE
    public function index() {
        $data['role'] = $this->session->userdata('role');
        $employee['empl_id'] = $this->Salary_model->get_employee_id();
        $this->load->view('layouts/header');
        $this->load->view('layouts/sidebar',$data);
        $this->load->view('salary/index',$employee);
        $this->load->view('layouts/footer');
    }

    // GENERATE SALARY
    public function generate() {

        $emp_id = $this->input->post('emp_id');
        $month = $this->input->post('month');

        $emp = $this->db->get_where('employees', ['id' => $emp_id])->row();

        $attendance = $this->Salary_model->get_employee_attendance($emp_id, $month);

        $present_days = count($attendance);
        $total_days = 30;

        $absent_days = $total_days - $present_days;

        $daily_salary = $emp->salary / 30;
        $deduction = $absent_days * $daily_salary;

        $net_salary = $emp->salary - $deduction;

        $data = [
            'emp_id' => $emp_id,
            'month' => $month,
            'total_days' => $total_days,
            'present_days' => $present_days,
            'absent_days' => $absent_days,
            'basic_salary' => $emp->salary,
            'deduction' => $deduction,
            'net_salary' => $net_salary
        ];

        $this->Salary_model->insert($data);

        echo json_encode(['status' => 'success']);
    }

    public function fetch() {
        echo json_encode($this->Salary_model->get_all());
    }
}