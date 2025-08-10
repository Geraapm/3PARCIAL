<?php

namespace App\Controllers;

use App\Models\FutbolistaModel;
use CodeIgniter\API\ResponseTrait;

class FutbolistaController extends BaseController
{
    use ResponseTrait;

    protected $futbolistaModel;

    public function __construct()
    {
        $this->futbolistaModel = new FutbolistaModel();
        helper(['form', 'url']);
    }

    // Mostrar lista de futbolistas
    public function index()
    {
        $data = [
            'futbolistas' => $this->futbolistaModel->findAll(),
            'titulo' => 'Gestión de Futbolistas'
        ];
        
        return view('futbolistas/index', $data);
    }

    // Mostrar formulario para crear nuevo futbolista
    public function nuevo()
    {
        $data = [
            'titulo' => 'Agregar Nuevo Futbolista',
            'validation' => \Config\Services::validation()
        ];
        
        return view('futbolistas/nuevo', $data);
    }

    // Guardar nuevo futbolista
    public function guardar()
    {
        // Validar datos
        $rules = [
            'fut_nombre' => 'required|min_length[3]|max_length[100]',
            'fut_dorsal' => 'required|integer|greater_than[0]|is_unique[tbl_futbolistas.fut_dorsal]',
            'fut_demarcacion' => 'required|max_length[50]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Guardar en la base de datos
        $this->futbolistaModel->save([
            'fut_nombre' => $this->request->getPost('fut_nombre'),
            'fut_dorsal' => $this->request->getPost('fut_dorsal'),
            'fut_demarcacion' => $this->request->getPost('fut_demarcacion')
        ]);

        return redirect()->to('/futbolistas')->with('mensaje', 'Futbolista agregado correctamente');
    }

    // Eliminar futbolista usando el procedimiento almacenado SP_DELETE_FUTBOLISTA
    public function eliminar($id)
    {
        $futbolista = $this->futbolistaModel->find($id);
        
        if (empty($futbolista)) {
            return redirect()->to('/futbolistas')->with('error', 'Futbolista no encontrado');
        }

        // Llamar al procedimiento almacenado SP_DELETE_FUTBOLISTA
        $db = \Config\Database::connect();
        $query = "CALL SP_DELETE_FUTBOLISTA(?)";
        $db->query($query, [$id]);
        
        // Verificar si hubo algún error en la ejecución del procedimiento
        if ($db->affectedRows() > 0) {
            return redirect()->to('/futbolistas')->with('mensaje', 'Futbolista eliminado correctamente');
        } else {
            return redirect()->to('/futbolistas')->with('error', 'No se pudo eliminar el futbolista');
        }
    }

    // API: Obtener todos los futbolistas
    public function apiIndex()
    {
        $futbolistas = $this->futbolistaModel->findAll();
        return $this->respond($futbolistas);
    }

    // API: Obtener un futbolista por ID
    public function apiShow($id)
    {
        $futbolista = $this->futbolistaModel->find($id);
        
        if (empty($futbolista)) {
            return $this->failNotFound('Futbolista no encontrado');
        }
        
        return $this->respond($futbolista);
    }
}
