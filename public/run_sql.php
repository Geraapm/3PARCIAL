<?php
// Database configuration
$host = 'localhost';
$dbname = 'futbol_club';
$username = 'root';
$password = '';

// Read the SQL file
$sql = file_get_contents(__DIR__ . '/../database/update_usuarios_table.sql');

if ($sql === false) {
    die("Error: Could not read SQL file.\n");
}

// Connect to MySQL server
$pdo = new PDO("mysql:host=$host", $username, $password);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Select the database
$pdo->exec("USE `$dbname`");

// Split the SQL file into individual queries
$queries = array_filter(
    array_map('trim', 
        preg_split(
            "/;\s*(?=ALTER|UPDATE|INSERT|DELETE|CREATE|DROP|DESCRIBE)/i", 
            $sql
        )
    )
);

// Execute each query
try {
    $pdo->beginTransaction();
    
    foreach ($queries as $query) {
        if (!empty($query)) {
            echo "Executing: " . substr($query, 0, 50) . "...\n";
            $pdo->exec($query);
        }
    }
    
    $pdo->commit();
    echo "✅ Database schema updated successfully.\n";
    
    // Show the updated table structure
    $stmt = $pdo->query("DESCRIBE tbl_usuarios");
    echo "\nUpdated table structure for 'tbl_usuarios':\n";
    echo str_pad('Field', 20) . str_pad('Type', 20) . str_pad('Null', 10) . str_pad('Key', 10) . str_pad('Default', 15) . "Extra\n";
    echo str_repeat('-', 75) . "\n";
    
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo str_pad($row['Field'], 20) . 
             str_pad($row['Type'], 20) . 
             str_pad($row['Null'], 10) . 
             str_pad($row['Key'], 10) . 
             str_pad($row['Default'] ?? 'NULL', 15) . 
             $row['Extra'] . "\n";
    }
    
} catch (PDOException $e) {
    $pdo->rollBack();
    echo "❌ Error updating database: " . $e->getMessage() . "\n";
    echo "Error Code: " . $e->getCode() . "\n";
    
    // Show the current table structure for debugging
    try {
        $stmt = $pdo->query("SHOW CREATE TABLE tbl_usuarios");
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "\nCurrent table structure:\n" . $row['Create Table'] . "\n";
    } catch (PDOException $e2) {
        echo "Could not retrieve table structure: " . $e2->getMessage() . "\n";
    }
}
