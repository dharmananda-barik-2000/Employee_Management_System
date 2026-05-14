<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Auth_model');
    }

    // LOGIN PAGE
    public function index() {
        $this->load->view('auth/login');
    }

    public function login() {
        $email = $this->input->post('email');
        $password = $this->input->post('password');

        $user = $this->Auth_model->login($email);
    
        if ($user) {
            if (password_verify($password, $user->password)) {

                $session = [
                    'id' => $user->id,
                    'name' => $user->name,
                    'role' => $user->role,
                    'logged_in' => true
                ];

                $this->session->set_userdata($session);

                echo json_encode([
                    'status' => 'success',
                    'role' => $user->role
                ]);

            } else {
                echo json_encode(['status' => 'error', 'msg' => 'Wrong Password']);
            }
        } else {
            redirect('Auth');
        }
    }

    // REGISTER PAGE
    public function register() {
        $this->load->view('auth/register');
    }

    public function save_register() {

        $data = [
            'name' => $this->input->post('name'),
            'email' => $this->input->post('email'),
            'password' => password_hash($this->input->post('password'), PASSWORD_BCRYPT),
            'role' => $this->input->post('role')
        ];

        $this->Auth_model->register($data);

        echo json_encode(['status' => 'success']);
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('login');
    }
}