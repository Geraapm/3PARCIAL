<?php
// Database configuration
$host = 'localhost';
$dbname = 'futbol_club';
$username = 'root';
$password = '';

try {
    // Connect to MySQL server
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "✅ Connected to database '$dbname'\n";
    
    // Add missing columns one by one with error handling
    $alterations = [
        "ADD COLUMN IF NOT EXISTS `usu_rol` VARCHAR(20) NOT NULL DEFAULT 'usuario' AFTER `usu_password`",
        "ADD COLUMN IF NOT EXISTS `usu_estado` TINYINT(1) NOT NULL DEFAULT 1 AFTER `usu_rol`",
        "ADD COLUMN IF NOT EXISTS `fecha_creacion` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP() AFTER `usu_estado`",
        "ADD COLUMN IF NOT EXISTS `fecha_actualizacion` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP() ON UPDATE CURRENT_TIMESTAMP() AFTER `fecha_creacion`"
    ];
    
    // Execute each ALTER TABLE statement
    foreach ($alterations as $alteration) {
        try {
            $sql = "ALTER TABLE `tbl_usuarios` $alteration";
            echo "Executing: $sql\n";
            $pdo->exec($sql);
            echo "✅ Success\n";
        } catch (PDOException $e) {
            echo "⚠️ Warning: " . $e->getMessage() . "\n";
        }
    }
    
    // Show the updated table structure
    echo "\n✅ Table structure for 'tbl_usuarios':\n";
    $stmt = $pdo->query("DESCRIBE `tbl_usuarios`");
    echo str_pad('Field', 25) . str_pad('Type', 25) . str_pad('Null', 10) . str_pad('Key', 10) . str_pad('Default', 15) . "Extra\n";
    echo str_repeat('-', 90) . "\n";
    
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo str_pad($row['Field'], 25) . 
             str_pad($row['Type'], 25) . 
             str_pad($row['Null'], 10) . 
             str_pad($row['Key'], 10) . 
             str_pad($row['Default'] ?? 'NULL', 15) . 
             $row['Extra'] . "\n";
    }
    
    // Create a test user if one doesn't exist
    $testEmail = 'test@example.com';
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM `tbl_usuarios` WHERE `usu_email` = ?");
    $stmt->execute([$testEmail]);
    $userExists = $stmt->fetch(PDO::FETCH_ASSOC)['count'] > 0;
    
    if (!$userExists) {
        $testPassword = password_hash('Test123!', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO `tbl_usuarios` (`usu_nombre`, `usu_email`, `usu_password`, `usu_rol`, `usu_estado`) VALUES (?, ?, ?, 'admin', 1)");
        $stmt->execute(['Test Admin', $testEmail, $testPassword]);
        echo "\n✅ Created test admin user:\n";
        echo "Email: $testEmail\n";
        echo "Password: Test123!\n";
    } else {
        echo "\nℹ️ Test user already exists with email: $testEmail\n";
    }
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    
    // Provide helpful troubleshooting information
    echo "\nTroubleshooting tips:\n";
    echo "1. Make sure MySQL server is running\n";
    echo "2. Verify the database '$dbname' exists\n";
    echo "3. Check the database credentials in the script\n";
    echo "4. Ensure the MySQL user has proper permissions\n";
    
    // Test connection without selecting database
    try {
        $pdo = new PDO("mysql:host=$host", $username, $password);
        echo "\n✅ Connected to MySQL server. Checking databases...\n";
        
        // List all databases
        $stmt = $pdo->query("SHOW DATABASES");
        echo "Available databases:\n";
        while ($db = $stmt->fetch(PDO::FETCH_COLUMN)) {
            echo "- $db" . ($db === $dbname ? " (current)" : "") . "\n";
        }
    } catch (PDOException $e2) {
        echo "\n❌ Could not connect to MySQL server: " . $e2->getMessage() . "\n";
    }
}
