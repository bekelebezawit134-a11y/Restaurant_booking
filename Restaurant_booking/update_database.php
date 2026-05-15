<?php
// Database Update Script - Restaurant System
require_once "connection.php";

echo "<h2>Database Update Script</h2>";
echo "<p>Updating restaurant database structure...</p>";

try {
    // Ensure location column uses correct ENUM values
    echo "<br>Updating location column...<br>";
    try {
        // First, update any existing data that might not match the ENUM
        $conn->exec("UPDATE restaurant_tables SET location = 'Main Hall' WHERE location LIKE '%main%' OR location LIKE '%hall%'");
        $conn->exec("UPDATE restaurant_tables SET location = 'VIP' WHERE location LIKE '%vip%'");
        $conn->exec("UPDATE restaurant_tables SET location = 'Patio' WHERE location LIKE '%patio%'");
        $conn->exec("UPDATE restaurant_tables SET location = 'Group' WHERE location LIKE '%group%'");
        
        // Then modify the column to ENUM
        $conn->exec("ALTER TABLE restaurant_tables MODIFY COLUMN location ENUM('Main Hall', 'VIP', 'Patio', 'Group') NOT NULL DEFAULT 'Main Hall'");
        echo "✅ Location column updated to ENUM<br>";
    } catch (Exception $e) {
        echo "ℹ️ Location column update: " . $e->getMessage() . "<br>";
        echo "This is normal if the column is already configured<br>";
    }
    
    // Show existing tables
    echo "<br><h3>Existing Tables:</h3>";
    $tables = $conn->query("SELECT id, table_label, capacity, location FROM restaurant_tables ORDER BY location, id")->fetchAll();
    
    if (empty($tables)) {
        echo "<p>No tables found. You can add tables using the admin panel.</p>";
    } else {
        echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
        echo "<tr><th>ID</th><th>Label</th><th>Capacity</th><th>Location</th></tr>";
        foreach ($tables as $table) {
            echo "<tr>";
            echo "<td>" . $table['id'] . "</td>";
            echo "<td>" . $table['table_label'] . "</td>";
            echo "<td>" . $table['capacity'] . "</td>";
            echo "<td>" . $table['location'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    echo "<br><h3>✅ Database Update Completed Successfully!</h3>";
    echo "<p>You can now:</p>";
    echo "<ul>";
    echo "<li><a href='admin/manage_tables.php'>Manage Tables (Admin)</a> - Add/edit tables</li>";
    echo "<li><a href='user/View_Tables.php'>View Tables (User)</a> - See the table layout</li>";
    echo "<li><a href='admin/dashboard.php'>Admin Dashboard</a> - Access admin features</li>";
    echo "</ul>";
    
} catch (Exception $e) {
    echo "<h3>❌ Error updating database:</h3>";
    echo "<p style='color: red;'>" . $e->getMessage() . "</p>";
    echo "<p>Please check your database connection and try again.</p>";
}
?>