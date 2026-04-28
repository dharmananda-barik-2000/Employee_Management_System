<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Portfolio extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Portfolio_model');
    }

    public function index() {
        $data['projects'] = $this->Portfolio_model->get_projects();
        $data['education'] = $this->Portfolio_model->get_education();
        $this->load->view('layout/header');
        $this->load->view('portfolio', $data);
        $this->load->view('layout/footer');
    }

    public function contact_submit() {
        $data = [
            'name' => $this->input->post('name'),
            'email' => $this->input->post('email'),
            'message' => $this->input->post('message')
        ];

        $this->Portfolio_model->save_contact($data);
        echo json_encode(['status' => 'success']);
    }
}