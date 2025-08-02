<?php
$conn = mysqli_connect('localhost', 'root', '', 'stdinfo',4306);

if (!$conn) {
    die('Connection failed: ' . mysqli_connect_error());
}

echo 'Connected successfully';
mysqli_close($conn);
?>
