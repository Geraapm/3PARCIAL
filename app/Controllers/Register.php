<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\UsuarioModel;

class Register extends Controller
{
    protected $usuarioModel;
    protected $session;
    protected $validation;

    public function __construct()
    {
        $this->usuarioModel = new UsuarioModel();
        $this->session = \Config\Services::session();
        $this->validation = \Config\Services::validation();
        helper(['form', 'url', 'security']);
    }

    public function index()
    {
        // If user is already logged in, redirect to dashboard
        if ($this->session->get('isLoggedIn')) {
            return redirect()->to(base_url('dashboard'));
        }

        $data = [
            'title' => 'Registro de Usuario - Club de Fútbol',
            'validation' => $this->validation
        ];

        return view('auth/register', $data);
    }

    public function store()
    {
        // Validate input (simplified to match tbl_usuarios structure)
        $rules = [
            'nombre' => [
                'rules' => 'required|min_length[3]|max_length[100]',
                'label' => 'Nombre',
                'errors' => [
                    'required' => 'El campo {field} es obligatorio',
                    'min_length' => 'El {field} debe tener al menos {param} caracteres',
                    'max_length' => 'El {field} no puede tener más de {param} caracteres'
                ]
            ],
            'email' => [
                'rules' => 'required|valid_email|is_unique[tbl_usuarios.usu_email]|max_length[100]',
                'label' => 'Correo Electrónico',
                'errors' => [
                    'required' => 'El campo {field} es obligatorio',
                    'valid_email' => 'Por favor ingrese un correo electrónico válido',
                    'is_unique' => 'Este correo electrónico ya está registrado',
                    'max_length' => 'El correo no puede tener más de 100 caracteres'
                ]
            ],
            'password' => [
                'rules' => 'required|min_length[3]',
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

        // Prepare user data (only the fields that exist in tbl_usuarios)
        $userData = [
            'usu_nombre' => $this->request->getPost('nombre'),
            'usu_email' => $this->request->getPost('email'),
            'usu_password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT)
        ];

        // Save user to database using stored procedure
        $db = \Config\Database::connect();
        
        try {
            // Call the stored procedure with the correct parameters
            $sql = "CALL SP_INSERT_USUARIO(
                :nombre:,
                :email:,
                :password:
            )";
            
            $params = [
                'nombre' => $userData['usu_nombre'],
                'email' => $userData['usu_email'],
                'password' => $userData['usu_password']
            ];
            
            // Execute the stored procedure
            $result = $db->query($sql, $params);
            
            // Get the ID of the newly created user
            $userId = $db->insertID();
            
            if ($userId) {
                // Set user session
                $sessionData = [
                    'usu_id' => $userId,
                    'usu_nombre' => $userData['usu_nombre'],
                    'usu_email' => $userData['usu_email'],
                    'isLoggedIn' => true
                ];
                $this->session->set($sessionData);
                
                // No mostrar mensaje de éxito, solo redirigir
                return redirect()->to(base_url('futbolistas'));
            } else {
                throw new \Exception('No se pudo obtener el ID del usuario recién registrado');
            }
        } catch (\Exception $e) {
            // Log error
            log_message('error', 'Error al registrar usuario: ' . $e->getMessage());
            
            // Set error message
            $this->session->setFlashdata('error', 'Ocurrió un error al registrar el usuario. Por favor, inténtelo de nuevo.');
            
            // Redirect back with input
            return redirect()->back()->withInput();
        }
    }
}
