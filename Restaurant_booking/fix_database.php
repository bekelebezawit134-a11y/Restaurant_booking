<?php
require_once "connection.php";

echo "<h2>🧹 Database Cleanup - Remove Matrix System</h2>";

try {
    
    echo "<h3>Step 1: Removing Matrix Columns</h3>";
    
    $stmt = $conn->query("SHOW COLUMNS FROM restaurant_tables LIKE 'matrix_row'");
    if ($stmt->rowCount() > 0) {
        $conn->exec("ALTER TABLE restaurant_tables DROP COLUMN matrix_row");
        echo "✅ Removed matrix_row column<br>";
    } else {
        echo "✅ matrix_row column already removed<br>";
    }
    
    $stmt = $conn->query("SHOW COLUMNS FROM restaurant_tables LIKE 'matrix_col'");
    if ($stmt->rowCount() > 0) {
        $conn->exec("ALTER TABLE restaurant_tables DROP COLUMN matrix_col");
        echo "✅ Removed matrix_col column<br>";
    } else {
        echo "✅ matrix_col column already removed<br>";
    }
    
    
    echo "<h3>Step 2: Standardizing Location Values</h3>";
    
    
    $locations = $conn->query("SELECT DISTINCT location FROM restaurant_tables")->fetchAll(PDO::FETCH_COLUMN);
    echo "Current locations: " . implode(', ', $locations) . "<br>";
    
    
    $updates = [
        "UPDATE restaurant_tables SET location = 'Main Hall' WHERE location IN ('Main Hall', 'main hall', 'Main', 'Hall')",
        "UPDATE restaurant_tables SET location = 'VIP' WHERE location IN ('VIP', 'vip', 'Private Room', 'private')",
        "UPDATE restaurant_tables SET location = 'Patio' WHERE location IN ('Patio', 'patio', 'Outdoor', 'outdoor')",
        "UPDATE restaurant_tables SET location = 'Group' WHERE location IN ('Group', 'group', 'Large', 'large')"
    ];
    
    foreach ($updates as $update) {
        $conn->exec($update);
    }
    echo "✅ Location values standardized<br>";
    
    
    echo "<h3>Step 3: Current Table Structure (Simplified)</h3>";
    $columns = $conn->query("DESCRIBE restaurant_tables")->fetchAll();
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Default</th></tr>";
    foreach ($columns as $col) {
        echo "<tr><td>{$col['Field']}</td><td>{$col['Type']}</td><td>{$col['Null']}</td><td>{$col['Default']}</td></tr>";
    }
    echo "</table>";
    
    
    echo "<h3>Step 4: Existing Tables (Simplified)</h3>";
    $tables = $conn->query("SELECT id, table_label, capacity, location, status FROM restaurant_tables ORDER BY location, table_label")->fetchAll();
    
    if (empty($tables)) {
        echo "<p>No tables found. Ready to add new tables!</p>";
    } else {
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr><th>ID</th><th>Label</th><th>Capacity</th><th>Location</th><th>Status</th></tr>";
        foreach ($tables as $table) {
            echo "<tr>";
            echo "<td>{$table['id']}</td>";
            echo "<td>{$table['table_label']}</td>";
            echo "<td>{$table['capacity']}</td>";
            echo "<td>{$table['location']}</td>";
            echo "<td>{$table['status']}</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    
    echo "<h3>Step 5: Tables Organized by Location</h3>";
    $locations = ['Main Hall', 'VIP', 'Patio', 'Group'];
    foreach ($locations as $location) {
        $location_tables = $conn->prepare("SELECT COUNT(*) as count FROM restaurant_tables WHERE location = ?");
        $location_tables->execute([$location]);
        $count = $location_tables->fetch()['count'];
        echo "<strong>{$location}:</strong> {$count} tables<br>";
    }
    
    echo "<h3>✅ Matrix System Removal Complete!</h3>";
    echo "<p><strong>System is now simplified with four location categories only:</strong></p>";
    echo "<ul>";
    echo "<li><strong>Main Hall</strong> - Regular dining area</li>";
    echo "<li><strong>VIP</strong> - Premium seating</li>";
    echo "<li><strong>Patio</strong> - Outdoor seating</li>";
    echo "<li><strong>Group</strong> - Large group tables</li>";
    echo "</ul>";
    echo "<p><strong>Next Steps:</strong></p>";
    echo "<ul>";
    echo "<li><a href='admin/manage_tables.php'>Go to Manage Tables</a> - Add/edit tables with simplified system</li>";
    echo "<li><a href='user/View_Tables.php'>View Tables (User)</a> - See the clean layout</li>";
    echo "</ul>";
    
} catch (Exception $e) {
    echo "<h3>❌ Error:</h3>";
    echo "<p style='color: red;'>" . $e->getMessage() . "</p>";
    echo "<p>Please check your database connection.</p>";
}
?>