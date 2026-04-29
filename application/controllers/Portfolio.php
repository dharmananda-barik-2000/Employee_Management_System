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

            // Load email library
            $this->load->library('email');

            // SMTP configuration
            $config = [
                'protocol'  => 'smtp',
                'smtp_host' => 'smtp.gmail.com',
                'smtp_port' => 587,
                'smtp_user' => 'dharmanandabarik.barik@gmail.com',     
                'smtp_pass' => 'mhbo eogb vyhf ctps',        
                'smtp_crypto' => 'tls',
                'mailtype'  => 'html',
                'charset'   => 'utf-8',
                'newline'   => "\r\n"
            ];

            $this->email->initialize($config);

        
            $this->email->from('dharmanandabarik.barik@gmail.com', 'Portfolio Contact');
            $this->email->reply_to($data['email'], $data['name']);

            $this->email->to('dharmanandabarik.barik@gmail.com');

            $this->email->subject('New Contact Message');

            $this->email->message("
                <h3>New Contact Form Message</h3>
                <p><b>Name:</b> {$data['name']}</p>
                <p><b>Email:</b> {$data['email']}</p>
                <p><b>Message:</b><br>{$data['message']}</p>
            ");

            if ($this->email->send()) {
                    $this->Portfolio_model->save_contact($data);
                    echo json_encode(['status' => 'success']);
                } else {
                    echo json_encode([
                        'status' => 'error',
                        'message' => $this->email->print_debugger()
                    ]);
                }
    }
}