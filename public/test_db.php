<?php

// Load the framework
require __DIR__ . '/../vendor/autoload.php';

// Load environment settings
$app = new CodeIgniter\Config\Paths();
$env = new CodeIgniter\Config\DotEnv($app->systemDirectory . '../');
$env->load();

// Initialize database configuration
$dbConfig = new Config\Database();
$db = \Config\Database::connect($dbConfig->default);

// Test database connection
try {
    $db->initialize();
    echo "✅ Successfully connected to the database.\n";
    
    // Check if the table exists
    $tables = $db->listTables();
    if (in_array('tbl_usuarios', $tables)) {
        echo "✅ Table 'tbl_usuarios' exists.\n";
        
        // Get table structure
        $fields = $db->getFieldData('tbl_usuarios');
        echo "\nTable structure for 'tbl_usuarios':\n";
        echo str_pad('Field', 20) . str_pad('Type', 20) . str_pad('Null', 10) . str_pad('Key', 10) . str_pad('Default', 15) . "Extra\n";
        echo str_repeat('-', 75) . "\n";
        
        foreach ($fields as $field) {
            echo str_pad($field->name, 20) . 
                 str_pad($field->type, 20) . 
                 str_pad($field->nullable ? 'YES' : 'NO', 10) . 
                 str_pad($field->primary_key ? 'PRI' : (isset($field->key) ? $field->key : ''), 10) . 
                 str_pad(isset($field->default) ? $field->default : 'NULL', 15) . 
                 (isset($field->extra) ? $field->extra : '') . "\n";
        }
        
        // Check for required fields
        $requiredFields = ['usu_id', 'usu_nombre', 'usu_email', 'usu_password'];
        $fieldNames = array_map(function($field) { return $field->name; }, $fields);
        $missingFields = array_diff($requiredFields, $fieldNames);
        
        if (count($missingFields) > 0) {
            echo "\n❌ Missing required fields: " . implode(', ', $missingFields) . "\n";
        } else {
            echo "\n✅ All required fields are present.\n";
        }
        
        // Test user authentication
        echo "\nTesting user authentication...\n";
        
        // Test with a test user
        $testEmail = 'test@example.com';
        $testPassword = 'Test123!';
        
        // Check if test user exists
        $user = $db->table('tbl_usuarios')
                  ->where('usu_email', $testEmail)
                  ->get()
                  ->getRowArray();
        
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
            $userData = [
                'usu_nombre' => 'Test User',
                'usu_email' => $testEmail,
                'usu_password' => password_hash($testPassword, PASSWORD_DEFAULT),
                'usu_rol' => 'usuario',
                'usu_estado' => 1,
                'fecha_creacion' => date('Y-m-d H:i:s')
            ];
            
            if ($db->table('tbl_usuarios')->insert($userData)) {
                echo "✅ Test user created successfully.\n";
                echo "Email: $testEmail\n";
                echo "Password: $testPassword\n";
            } else {
                echo "❌ Failed to create test user.\n";
                print_r($db->error());
            }
        }
        
    } else {
        echo "❌ Table 'tbl_usuarios' does not exist.\n";
    }
    
} catch (\Exception $e) {
    echo "❌ Database connection failed: " . $e->getMessage() . "\n";
    echo "Connection details used:\n";
    echo "Hostname: " . $db->hostname . "\n";
    echo "Database: " . $db->database . "\n";
    echo "Username: " . $db->username . "\n";
    echo "Error Code: " . $e->getCode() . "\n";
}

echo "\nTest completed.\n";
