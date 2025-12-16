<?php
/**
 * Database Connection Test Script
 * Run this file to verify your database setup is correct
 * Access: http://localhost/HealthCareCRM/public/test-db-connection.php
 * Or: php test-db-connection.php (from project root)
 */

$dbConfig = require __DIR__ . '/config/database.php';

echo "=== Healthcare CRM Database Connection Test ===\n\n";

// Test 1: Check configuration
echo "1. Checking configuration...\n";
echo "   Host: {$dbConfig['host']}\n";
echo "   Port: {$dbConfig['port']}\n";
echo "   Database: {$dbConfig['database']}\n";
echo "   Username: {$dbConfig['username']}\n";
echo "   Password: " . (empty($dbConfig['password']) ? '(empty)' : '***') . "\n\n";

// Test 2: Try connection
echo "2. Testing database connection...\n";
try {
    $dsn = sprintf(
        '%s:host=%s;port=%s;dbname=%s;charset=%s',
        $dbConfig['driver'],
        $dbConfig['host'],
        $dbConfig['port'],
        $dbConfig['database'],
        $dbConfig['charset']
    );
    
    $pdo = new PDO($dsn, $dbConfig['username'], $dbConfig['password'], $dbConfig['options']);
    echo "   ✓ Connection successful!\n\n";
} catch (PDOException $e) {
    echo "   ✗ Connection failed!\n";
    echo "   Error: " . $e->getMessage() . "\n\n";
    echo "   Troubleshooting:\n";
    echo "   - Make sure MySQL is running in XAMPP\n";
    echo "   - Verify database '{$dbConfig['database']}' exists\n";
    echo "   - Check username and password in config/database.php\n";
    exit(1);
}

// Test 3: Check tables
echo "3. Checking required tables...\n";
$requiredTables = ['users', 'patients', 'appointments'];
$existingTables = [];

try {
    $stmt = $pdo->query("SHOW TABLES");
    while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
        $existingTables[] = $row[0];
    }
    
    foreach ($requiredTables as $table) {
        if (in_array($table, $existingTables)) {
            echo "   ✓ Table '{$table}' exists\n";
        } else {
            echo "   ✗ Table '{$table}' is missing!\n";
            echo "      Run: mysql -h127.0.0.1 -uroot -p healthcare_crm < database/schema.sql\n";
        }
    }
    echo "\n";
} catch (PDOException $e) {
    echo "   ✗ Error checking tables: " . $e->getMessage() . "\n\n";
}

// Test 4: Check demo data
echo "4. Checking demo data...\n";
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
    $userCount = $stmt->fetch()['count'];
    echo "   Users in database: {$userCount}\n";
    
    if ($userCount > 0) {
        $stmt = $pdo->query("SELECT email, role FROM users LIMIT 1");
        $user = $stmt->fetch();
        echo "   Demo admin: {$user['email']} (Role: {$user['role']})\n";
        echo "   Password: password\n";
    } else {
        echo "   ⚠ No users found. Run the schema.sql file to create demo admin.\n";
    }
    
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM patients");
    $patientCount = $stmt->fetch()['count'];
    echo "   Patients in database: {$patientCount}\n";
    
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM appointments");
    $appointmentCount = $stmt->fetch()['count'];
    echo "   Appointments in database: {$appointmentCount}\n";
    echo "\n";
} catch (PDOException $e) {
    echo "   ✗ Error checking data: " . $e->getMessage() . "\n\n";
}

echo "=== Test Complete ===\n";
echo "If all tests passed, your database is ready!\n";
echo "You can now run the application.\n";

