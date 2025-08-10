<?php
// Habilitar la visualización de errores
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Cargar el framework CodeIgniter 4
require_once __DIR__ . '/../vendor/autoload.php';

// Obtener la instancia de la aplicación
$app = Config\Services::codeigniter();
$app->initialize();

// Verificar la conexión a la base de datos
try {
    $db = \Config\Database::connect();
    echo "<p style='color: green;'>Conexión a la base de datos exitosa.</p>";
    
    // Verificar si la tabla de usuarios existe
    $tables = $db->listTables();
    if (in_array('tbl_usuarios', $tables)) {
        echo "<p style='color: green;'>La tabla 'tbl_usuarios' existe.</p>";
        
        // Mostrar la estructura de la tabla
        $fields = $db->getFieldData('tbl_usuarios');
        echo "<h3>Estructura de la tabla tbl_usuarios:</h3>";
        echo "<table border='1'><tr><th>Nombre</th><th>Tipo</th><th>Nulo</th><th>Clave</th><th>Valor por defecto</th><th>Extra</th></tr>";
        foreach ($fields as $field) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($field->name) . "</td>";
            echo "<td>" . htmlspecialchars($field->type) . "</td>";
            echo "<td>" . ($field->nullable ? 'SÍ' : 'NO') . "</td>";
            echo "<td>" . ($field->primary_key ? 'PRIMARY' : '') . "</td>";
            echo "<td>" . htmlspecialchars($field->default ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($field->extra ?? '') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p style='color: red;'>La tabla 'tbl_usuarios' NO existe.</p>";
    }
    
    // Verificar si el procedimiento almacenado existe
    $query = $db->query("SHOW PROCEDURE STATUS WHERE Db = 'futbol_club' AND Name = 'SP_INSERT_USUARIO'");
    if ($query->getNumRows() > 0) {
        echo "<p style='color: green;'>El procedimiento almacenado 'SP_INSERT_USUARIO' existe.</p>";
        
        // Mostrar la estructura del procedimiento
        $proc = $db->query("SHOW CREATE PROCEDURE SP_INSERT_USUARIO")->getRowArray(2);
        echo "<h3>Estructura del procedimiento SP_INSERT_USUARIO:</h3>";
        echo "<pre>" . htmlspecialchars($proc['Create Procedure'] ?? 'No se pudo obtener la estructura') . "</pre>";
    } else {
        echo "<p style='color: red;'>El procedimiento almacenado 'SP_INSERT_USUARIO' NO existe.</p>";
    }
    
    // Probar la conexión con credenciales de prueba
    echo "<h3>Probando inserción de usuario de prueba:</h3>";
    try {
        $testEmail = 'test_' . time() . '@example.com';
        $testData = [
            'usu_nombre' => 'Usuario de Prueba',
            'usu_email' => $testEmail,
            'usu_password' => password_hash('Test123!', PASSWORD_DEFAULT),
            'usu_telefono' => '1234567890',
            'usu_rol' => 'usuario',
            'usu_estado' => 1,
            'fecha_creacion' => date('Y-m-d H:i:s')
        ];
        
        // Intentar insertar usando el modelo
        $usuarioModel = new \App\Models\UsuarioModel();
        $usuarioModel->insert($testData);
        $userId = $usuarioModel->getInsertID();
        
        if ($userId) {
            echo "<p style='color: green;'>Usuario de prueba insertado correctamente con ID: $userId</p>";
            
            // Limpiar el usuario de prueba
            $usuarioModel->delete($userId);
            echo "<p>Usuario de prueba eliminado.</p>";
        }
    } catch (\Exception $e) {
        echo "<p style='color: red;'>Error al insertar usuario de prueba: " . htmlspecialchars($e->getMessage()) . "</p>";
        echo "<pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
    }
    
} catch (\Exception $e) {
    echo "<p style='color: red;'>Error de conexión a la base de datos: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
}

// Mostrar la configuración de PHP
phpinfo();
?>
