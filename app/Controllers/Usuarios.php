<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\UsuarioModel;

class Usuarios extends BaseController
{
    protected $usuarioModel;

    public function __construct()
    {
        $this->usuarioModel = new UsuarioModel();
        helper(['form', 'url']);
    }

    /**
     * Listar todos los usuarios
     */
    public function index()
    {
        // Verificar si el usuario ha iniciado sesión
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/auth/login');
        }

        // Obtener todos los usuarios
        $data = [
            'usuarios' => $this->usuarioModel->findAll()
        ];

        return view('usuarios/index', $data);
    }

    /**
     * Eliminar un usuario
     */
    public function delete($id = null)
    {
        // Para depuración
        log_message('debug', 'Método delete llamado con ID: ' . $id);
        
        // Verificar si el usuario ha iniciado sesión
        if (!session()->get('isLoggedIn')) {
            log_message('debug', 'Usuario no autenticado');
            return redirect()->to('/auth/login');
        }

        // Verificar que se proporcionó un ID
        if (!$id) {
            log_message('debug', 'ID no proporcionado');
            return redirect()->back()->with('error', 'ID de usuario no proporcionado');
        }

        try {
            // Obtener la conexión a la base de datos
            $db = \Config\Database::connect();
            log_message('debug', 'Conectado a la base de datos');
            
            // Llamar al procedimiento almacenado para eliminar el usuario
            $sql = "CALL SP_DELETE_USUARIO(?)";
            log_message('debug', 'Ejecutando consulta: ' . $sql);
            
            $query = $db->query($sql, [$id]);
            $affectedRows = $db->affectedRows();
            
            log_message('debug', 'Filas afectadas: ' . $affectedRows);
            
            // Verificar si se eliminó correctamente
            if ($affectedRows > 0) {
                log_message('debug', 'Usuario eliminado correctamente');
                return redirect()->to('/usuarios')->with('success', 'Usuario eliminado correctamente');
            } else {
                log_message('debug', 'No se pudo eliminar el usuario o no existe');
                return redirect()->back()->with('error', 'No se pudo eliminar el usuario o no existe');
            }
        } catch (\Exception $e) {
            log_message('error', 'Error al eliminar usuario: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error al intentar eliminar el usuario: ' . $e->getMessage());
        }
    }
}
