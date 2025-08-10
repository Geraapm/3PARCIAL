<?php
// Archivo temporal para verificar el procedimiento almacenado
require_once '../app/Config/constants.php';
require_once '../vendor/autoload.php';

use CodeIgniter\Database\Config;

// Obtener la conexión a la base de datos
$db = Config::connect();

// Verificar si el procedimiento almacenado existe
$query = $db->query("SHOW PROCEDURE STATUS WHERE Db = 'futbol_club' AND Name = 'SP_INSERT_USUARIO'");
$spExists = $query->getNumRows() > 0;

echo "<h2>Verificación de Procedimiento Almacenado</h2>";

if ($spExists) {
    echo "<p style='color: green;'>El procedimiento almacenado SP_INSERT_USUARIO existe.</p>";
    
    // Mostrar la estructura del procedimiento
    $query = $db->query("SHOW CREATE PROCEDURE SP_INSERT_USUARIO");
    $row = $query->getRowArray(2); // El resultado está en la segunda fila
    
    echo "<h3>Estructura del procedimiento:</h3>";
    echo "<pre>" . htmlspecialchars($row['Create Procedure']) . "</pre>";
    
    // Verificar la estructura de la tabla
    echo "<h3>Estructura de la tabla tbl_usuarios:</h3>";
    $query = $db->query("DESCRIBE tbl_usuarios");
    echo "<table border='1'>";
    echo "<tr><th>Campo</th><th>Tipo</th><th>Nulo</th><th>Clave</th><th>Valor por defecto</th><th>Extra</th></tr>";
    foreach ($query->getResultArray() as $row) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['Field']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Type']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Null']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Key']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Default'] ?? 'NULL') . "</td>";
        echo "<td>" . htmlspecialchars($row['Extra']) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color: red;'>El procedimiento almacenado SP_INSERT_USUARIO NO existe.</p>";
    
    // Mostrar los procedimientos existentes para verificar el nombre
    echo "<h3>Procedimientos almacenados existentes:</h3>";
    $query = $db->query("SHOW PROCEDURE STATUS WHERE Db = 'futbol_club'");
    echo "<ul>";
    foreach ($query->getResultArray() as $row) {
        echo "<li>" . htmlspecialchars($row['Name']) . "</li>";
    }
    echo "</ul>";
}

// Mostrar la versión de MySQL
$query = $db->query("SELECT VERSION() as version");
$row = $query->getRow();
echo "<p>Versión de MySQL: " . $row->version . "</p>";

// Mostrar información de la conexión
echo "<h3>Información de conexión:</h3>";
echo "<pre>";
print_r([
    'hostname' => $db->hostname,
    'database' => $db->database,
    'username' => $db->username,
    'DBDriver' => $db->DBDriver,
    'port' => $db->port
]);
echo "</pre>";
?>
