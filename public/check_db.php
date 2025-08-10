<?php
// Database configuration
$host = 'localhost';
$dbname = 'futbol_club';
$username = 'root';
$password = '';

// Create connection
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "✅ Successfully connected to the database '$dbname'.\n\n";
    
    // Check if the table exists
    $tables = $pdo->query("SHOW TABLES LIKE 'tbl_usuarios'")->rowCount();
    
    if ($tables > 0) {
        echo "✅ Table 'tbl_usuarios' exists.\n\n";
        
        // Get table structure
        $stmt = $pdo->query("DESCRIBE tbl_usuarios");
        $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo "Table structure for 'tbl_usuarios':\n";
        echo str_pad('Field', 20) . str_pad('Type', 20) . str_pad('Null', 10) . str_pad('Key', 10) . str_pad('Default', 15) . "Extra\n";
        echo str_repeat('-', 75) . "\n";
        
        foreach ($columns as $column) {
            echo str_pad($column['Field'], 20) . 
                 str_pad($column['Type'], 20) . 
                 str_pad($column['Null'], 10) . 
                 str_pad($column['Key'], 10) . 
                 str_pad($column['Default'] ?? 'NULL', 15) . 
                 $column['Extra'] . "\n";
        }
        
        // Check for required fields
        $requiredFields = ['usu_id', 'usu_nombre', 'usu_email', 'usu_password'];
        $existingFields = array_column($columns, 'Field');
        $missingFields = array_diff($requiredFields, $existingFields);
        
        if (count($missingFields) > 0) {
            echo "\n❌ Missing required fields: " . implode(', ', $missingFields) . "\n";
        } else {
            echo "\n✅ All required fields are present.\n";
        }
        
        // Check for test user
        $testEmail = 'test@example.com';
        $testPassword = 'Test123!';
        
        echo "\nTesting user authentication...\n";
        
        $stmt = $pdo->prepare("SELECT * FROM tbl_usuarios WHERE usu_email = ?");
        $stmt->execute([$testEmail]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user) {
            echo "Test user found. Verifying password...\n";
            if (password_verify($testPassword, $user['usu_password'])) {
                echo "✅ Password verification successful!\n";
            } else {
                echo "❌ Password verification failed.\n";
                echo "Stored hash: " . $user['usu_password'] . "\n";
                echo "Test password hash: " . password_hash($testPassword, PASSWORD_DEFAULT) . "\n";
            }
        } else {
            echo "Test user not found. Creating test user...\n";
            $hashedPassword = password_hash($testPassword, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO tbl_usuarios (usu_nombre, usu_email, usu_password, usu_rol, usu_estado, fecha_creacion) VALUES (?, ?, ?, 'usuario', 1, NOW())");
            
            if ($stmt->execute([
                'Test User',
                $testEmail,
                $hashedPassword
            ])) {
                echo "✅ Test user created successfully.\n";
                echo "Email: $testEmail\n";
                echo "Password: $testPassword\n";
            } else {
                echo "❌ Failed to create test user.\n";
                print_r($stmt->errorInfo());
            }
        }
    } else {
        echo "❌ Table 'tbl_usuarios' does not exist.\n";
    }
    
} catch (PDOException $e) {
    echo "❌ Database connection failed: " . $e->getMessage() . "\n";
    echo "Error Code: " . $e->getCode() . "\n";
    
    // Try to connect without selecting database to check if MySQL is running
    try {
        $pdo = new PDO("mysql:host=$host", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        echo "✅ MySQL server is running. Checking if database exists...\n";
        
        // Check if database exists
        $stmt = $pdo->query("SHOW DATABASES LIKE '$dbname'");
        if ($stmt->rowCount() > 0) {
            echo "✅ Database '$dbname' exists. There might be a permissions issue.\n";
        } else {
            echo "❌ Database '$dbname' does not exist. Please create it.\n";
            echo "You can create it with: CREATE DATABASE $dbname;\n";
        }
    } catch (PDOException $e2) {
        echo "❌ Could not connect to MySQL server. Make sure MySQL is running.\n";
        echo "Error: " . $e2->getMessage() . "\n";
    }
}

echo "\nTest completed.\n";
