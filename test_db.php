
<?php

require_once "config/database.php";

echo "<h1>LabCare Database Connection</h1>";

echo "<h3>Database connected successfully!</h3>";

$stmt = $pdo->query("SHOW TABLES");

echo "<h3>Available Tables:</h3>";

while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
    echo $row[0] . "<br>";
}

?>


