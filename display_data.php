<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="firstyear.css">
</head>
<body>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
   
 // Database connection settings
$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'project_excel';

// Create database connection
$conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Get the date submitted from the form
    $date = $_POST['date'];
    $display_data_absenttable = $_POST['display_data_absent'];

    // Construct the SQL query to fetch data based on the date
    $sql = "SELECT * FROM $display_data_absenttable WHERE date = '$date'";

    // Execute the query
    $result = $conn->query($sql);

    // Display the fetched data
    if ($result->num_rows > 0) {
        echo "<table border='1'><tr><th>PIN</th><th>Name</th></tr>";
        while($row = $result->fetch_assoc()) {
            echo "<tr class='display_data_columns'><td>".$row["pin"]."</td><td>".$row["name"]."</td></tr>";
        }
        echo "</table>";

        // Offer option to export data to Excel
        echo "<form action='export_to_excel.php' method='post'>";
        echo "<input type='hidden' name='date' value='$date'>";
        echo "<input type='hidden' name='table' value='$display_data_absenttable'>";
        echo "<button type='submit' name='export' class='export_button'>Export to Excel</button>";
        echo "</form>";
    } else {
        echo "0 results";
    }

    // Close the database connection
    $conn->close();
}
}
?>

</body>
</html>

