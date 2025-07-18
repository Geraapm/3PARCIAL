<?php

namespace App\Controllers;

use App\Models\ModelSelect;
use App\Models\ModelInsert;
use App\Models\ModelDelete;

class Home extends BaseController
{
    public function index(): string
    {
        return view('welcome_message');
    }
    public function index1(): string
    {
        return view('Vistalogin/Formulario1');
    }
    public function index2(): string
    {
        return view('VistasFormularios/Formulario2');
    }
    public function index3(): void
    {
        echo view('catalogo/header');
        echo view('catalogo/body');
        echo view('catalogo/footer');
    }
    public function suma(): string
    {
        return view('VistasFormularios/Formulario2');
    }

    // ruta test bdd
    public function MetodoTestear()
    {
        $db = \Config\Database::connect();
        if ($db->connect()) {
            echo 'Conexion Correcta';
        } else {
            echo 'Conexion Faliida';
        }
    }

    public function ControladorSelectFuncion()
    {
        $objetoInstancia = new ModelSelect();
        $datosUsuario = $objetoInstancia->FuncionSelectUsuario();
        $datosProducto = $objetoInstancia->FuncionSelectProducto();
        
        return view('ViewSelect', [
            'DatosVista' => $datosUsuario,
            'DatosVista2' => $datosProducto
        ]);
    }

    // metodo de vista del insert
    public function indexInsert(): string
    {
        return view('ViewInsert');
    }
    public function insertUsuario()
    {
        $instancia = new ModelInsert();
        $data = [
            'usu_nombre' => $this->request->getPost('usu_nombre'),
            'usu_correo' => $this->request->getPost('usu_correo'),
            'usu_pass' => password_hash($this->request->getPost('usu_pass'), PASSWORD_DEFAULT),
            'usu_cedula' => $this->request->getPost('usu_cedula'),
            'usu_estado' => $this->request->getPost('usu_estado')
        ];
        if ($instancia->FuncionInsertUsuario($data)) {
            session()->setFlashdata('success', 'Usuario insertado correctamente :D');
        } else {
            session()->setFlashdata('error', 'Error al insertar el usuario :c');
        }
        return redirect()->to(base_url('/select'));
    }
    public function deleteUsuario($id)
    {
        $instancia = new ModelDelete();
        if ($instancia->FuncionDeleteUsuario($id)) {
            session()->setFlashdata('success', 'Usuario eliminado correctamente :D');
        } else {
            session()->setFlashdata('error', 'Error al eliminar el usuario :c');
        }
        return redirect()->to(base_url('/select'));
    }
}
