<?php

namespace App\Models;

use CodeIgniter\Model;

class UsuarioModel extends Model
{
    protected $table = 'tbl_usuarios';
    protected $primaryKey = 'usu_id';
    protected $allowedFields = ['usu_nombre', 'usu_email', 'usu_password'];
    protected $useTimestamps = false;

    // Validación de campos
    protected $validationRules = [
        'usu_nombre' => 'required|min_length[3]|max_length[100]',
        'usu_email' => 'required|valid_email|max_length[100]|is_unique[tbl_usuarios.usu_email,usu_id,{usu_id}]',
        'usu_password' => 'required|min_length[5]',
        'confirm_password' => 'matches[usu_password]'
    ];

    protected $validationMessages = [
        'usu_nombre' => [
            'required' => 'El nombre de usuario es obligatorio',
            'min_length' => 'El nombre debe tener al menos 3 caracteres',
            'max_length' => 'El nombre no puede tener más de 100 caracteres'
        ],
        'usu_email' => [
            'required' => 'El correo electrónico es obligatorio',
            'valid_email' => 'Por favor ingresa un correo electrónico válido',
            'max_length' => 'El correo no puede tener más de 100 caracteres',
            'is_unique' => 'Este correo electrónico ya está registrado'
        ],
        'usu_password' => [
            'required' => 'La contraseña es obligatoria',
            'min_length' => 'La contraseña debe tener al menos 5 caracteres'
        ],
        'confirm_password' => [
            'matches' => 'Las contraseñas no coinciden'
        ]
    ];

    // Encriptar la contraseña antes de insertar o actualizar
    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];

    protected function hashPassword(array $data)
    {
        if (isset($data['data']['usu_password'])) {
            $data['data']['usu_password'] = password_hash($data['data']['usu_password'], PASSWORD_DEFAULT);
        }
        return $data;
    }

    // Verificar credenciales de inicio de sesión
    public function verificarCredenciales($email, $password)
    {
        $usuario = $this->where('usu_email', $email)->first();
        
        if ($usuario && password_verify($password, $usuario['usu_password'])) {
            unset($usuario['usu_password']); // No devolver la contraseña
            return $usuario;
        }
        
        return false;
    }
}
