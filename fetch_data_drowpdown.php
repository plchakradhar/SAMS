<?php
require 'connectdb.php';


$sql = "SELECT DISTINCT pin FROM firstrtyear";
$result = $conn->query($sql);

$options = array();

while ($row = $result->fetch_assoc()) {
    $options[] = $row['pin'];
}

$conn->close();

// Return data as JSON
header('Content-Type: application/json');
echo json_encode($options);
?>
