<?php

namespace App\Models;

use CodeIgniter\Model;

class FutbolistaModel extends Model
{
    protected $table = 'tbl_futbolistas';
    protected $primaryKey = 'fut_id';
    protected $allowedFields = ['fut_nombre', 'fut_dorsal', 'fut_demarcacion'];
    protected $useTimestamps = false;

    // Validación de campos
    protected $validationRules = [
        'fut_nombre' => 'required|min_length[3]|max_length[100]',
        'fut_dorsal' => 'required|integer|greater_than[0]',
        'fut_demarcacion' => 'required|max_length[50]'
    ];

    protected $validationMessages = [
        'fut_nombre' => [
            'required' => 'El nombre del futbolista es obligatorio',
            'min_length' => 'El nombre debe tener al menos 3 caracteres',
            'max_length' => 'El nombre no puede tener más de 100 caracteres'
        ],
        'fut_dorsal' => [
            'required' => 'El número de dorsal es obligatorio',
            'integer' => 'El dorsal debe ser un número entero',
            'greater_than' => 'El dorsal debe ser mayor que 0'
        ],
        'fut_demarcacion' => [
            'required' => 'La demarcación es obligatoria',
            'max_length' => 'La demarcación no puede tener más de 50 caracteres'
        ]
    ];
}
