<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\UsuarioModel;

class Auth extends Controller
{
    protected $session;
    protected $usuarioModel;

    public function __construct()
    {
        $this->session = \Config\Services::session();
        $this->usuarioModel = new UsuarioModel();
        helper(['form', 'url', 'security']);
    }

    public function index()
    {
        // If user is already logged in, redirect to futbolistas
        if ($this->session->get('isLoggedIn')) {
            return redirect()->to(route_to('futbolistas'));
        }
        
        $data = [
            'title' => 'Iniciar Sesión - Club de Fútbol',
            'validation' => \Config\Services::validation()
        ];
        
        return view('auth/login', $data);
    }

    public function login()
    {
        // Validate input
        $rules = [
            'email' => [
                'rules' => 'required|valid_email',
                'label' => 'Correo Electrónico',
                'errors' => [
                    'required' => 'El campo {field} es obligatorio',
                    'valid_email' => 'Por favor ingrese un correo electrónico válido'
                ]
            ],
            'password' => [
                'rules' => 'required|min_length[5]',
                'label' => 'Contraseña',
                'errors' => [
                    'required' => 'El campo {field} es obligatorio',
                    'min_length' => 'La {field} debe tener al menos {param} caracteres'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        // Find user by email
        $user = $this->usuarioModel->where('usu_email', $email)->first();

        // Verify user exists and password is correct
        if ($user && password_verify($password, $user['usu_password'])) {
            // Set user session data
            $sessionData = [
                'usu_id' => $user['usu_id'],
                'usu_nombre' => $user['usu_nombre'],
                'usu_email' => $user['usu_email'],
                'isLoggedIn' => true
            ];

            $this->session->set($sessionData);
            
            // Set a success message
            $this->session->setFlashdata('success', '¡Bienvenido de nuevo, ' . $user['usu_nombre'] . '!');
            
            // Redirect to intended URL or futbolistas page by default
            $redirect = $this->session->get('redirect_after_login') ?? route_to('futbolistas');
            $this->session->remove('redirect_after_login');
            
            return redirect()->to($redirect);
        }

        // Log failed login attempt
        log_message('warning', 'Failed login attempt for email: ' . $email);
        
        return redirect()->back()
            ->withInput()
            ->with('error', 'Correo electrónico o contraseña incorrectos');
    }
    
    /**
     * Logout the user
     *
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function logout()
    {
        // Get user info before destroying the session
        $userName = $this->session->get('usu_nombre');
        
        // Destroy the session
        $this->session->destroy();
        
        // Set a success message
        $this->session->setFlashdata('success', 'Has cerrado sesión correctamente. ¡Hasta pronto' . ($userName ? ', ' . $userName : '') . '!');
        
        // Redirect to login page using named route
        return redirect()->to(route_to('login'));
    }
}
