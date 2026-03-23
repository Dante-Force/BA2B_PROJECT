<?php
// run_schema.php - One-time migration script
// DELETE after running!
require_once '../PAGES/config/db.php';

$sql_file = file_get_contents('schema_updates.sql');
if ($sql_file === false) {
    die('SQL file not found');
}

$queries = explode(';', $sql_file);
$success_count = 0;
$error_count = 0;

foreach ($queries as $query) {
    $query = trim($query);
    if (empty($query) || strpos($query, '--') === 0) continue;
    
    try {
        $conn->exec($query);
        $success_count++;
    } catch (PDOException $e) {
        echo "Error in query: $query<br>Error: " . $e->getMessage() . "<br><br>";
        $error_count++;
    }
}

echo "<h2>Migration complete!</h2>";
echo "Success: $success_count | Errors: $error_count<br>";
echo "<a href='../../PAGES/homepage.php'>Test homepage</a> | ";
echo "<a href='../TODOBACK.md'>TODO</a>";
?>

