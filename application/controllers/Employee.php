<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Employee extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper('auth_helper');
        check_login();

        $this->load->model('Employee_model');
    }

    public function index() {
        $data['role'] = $this->session->userdata('role');

        $this->load->view('layouts/header');
        $this->load->view('layouts/sidebar',$data);
        $this->load->view('employee/list');
        $this->load->view('layouts/footer');
    }

    public function fetch() {
        $data = $this->Employee_model->get_all();
        echo json_encode($data);
    }

    public function insert() {
        $data = [
            'emp_code' => $this->input->post('emp_code'),
            'name' => $this->input->post('name'),
            'department' => $this->input->post('department'),
            'salary' => $this->input->post('salary'),
            'join_date' => $this->input->post('join_date')
        ];

        $this->Employee_model->insert($data);
        echo json_encode(['status' => 'success']);
    }

    public function update() {
        $id = $this->input->post('id');

        $data = [
            'emp_code' => $this->input->post('emp_code'),
            'name' => $this->input->post('name'),
            'department' => $this->input->post('department'),
            'salary' => $this->input->post('salary'),
            'join_date' => $this->input->post('join_date')
        ];

        $this->Employee_model->update($id, $data);
        echo json_encode(['status' => 'updated']);
    }

    public function delete() {
        $id = $this->input->post('id');
        $this->Employee_model->delete($id);
        echo json_encode(['status' => 'deleted']);
    }


    public function upload_doc() {

        $emp_id = $this->session->userdata('id');

        $config['upload_path'] = './uploads/';
        $config['allowed_types'] = 'jpg|png|pdf|docx';
        $config['max_size'] = 5000;

        $this->load->library('upload', $config);

        if($this->upload->do_upload('file')) {

        $file = $this->upload->data('file_name');

        $data = [
                'emp_id' => $emp_id,
                'file_name' => $file,
                'file_type' => $this->input->post('type')
                ];

        $this->db->insert('documents', $data);

            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error']);
        }
    }



//   <!-- public function upload_doc() {

//     $emp_id = $this->session->userdata('id');

//     $config['upload_path'] = './uploads/documents/';
//     $config['allowed_types'] = 'jpg|jpeg|png|pdf|docx';
//     $config['max_size'] = 5000;

//     $this->load->library('upload', $config);

//     if($this->upload->do_upload('file')) {

//         $fileData = $this->upload->data();

//         $data = [
//             'emp_id' => $emp_id,
//             'file_name' => $fileData['file_name'],
//             'file_type' => $this->input->post('type')
//         ];

//         $this->db->insert('documents', $data);

//         echo json_encode(['status' => 'success']);

//     } else {
//         echo json_encode(['status' => 'error']);
//     }
//   } -->
}