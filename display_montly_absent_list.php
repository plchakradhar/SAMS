<?php
// File: export_montly_absent_list.php



// Assuming you have a database connection established already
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
// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get values from the form
    $from = $_POST["from"];
    $to= $_POST["to"];
    $display_data_absenttable = $_POST['display_data_absent'];
    
    echo "<h2>Absent list of students between <span style='color:red'>$from</span> and <span style='color:red'>$to</span></h2>";


    // Store values in another file
    $file = fopen("form_values.txt", "w");
    fwrite($file, "From: $from\n");
    fwrite($file, "To: $to\n");
    fclose($file);
    
    // Fetch data from the database
    $query = "SELECT pin, name, COUNT(*) as count FROM $display_data_absenttable WHERE date BETWEEN '$from' AND '$to' GROUP BY name";
    $result = mysqli_query($conn, $query);
    
    // Display results
    if (mysqli_num_rows($result) > 0) {
        echo "<table border='1'><tr><th>Pin</th><th>Name</th><th>Count</th></tr>";
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr><td>".$row["pin"]."</td><td>".$row["name"]."</td><td>".$row["count"]."</td></tr>";
        }
        echo "</table>";
    } else {
        echo "No records found";
    }


    echo "<form action='export_montly_absent_list.php' method='post'>";
        echo "<input type='hidden' name='from' value='$from'>";
        echo "<input type='hidden' name='to' value='$to'>";
        echo "<input type='hidden' name='table' value='$display_data_absenttable'>";
        echo "<button type='submit' name='export_montly' class='export_button'>Export to Excel</button>";
        echo "</form>";

}


?>
