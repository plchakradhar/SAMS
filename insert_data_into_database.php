<?php
require 'importexceldata/vendor/autoload.php'; // Include the PHPSpreadsheet autoloader

use PhpOffice\PhpSpreadsheet\IOFactory;

// Database connection parameters
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "project_excel";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if(isset($_POST["submit"])) {
    // Check if file was uploaded without errors
    $table=$_POST["table"];
    if(isset($_FILES["excelFile"]) && $_FILES["excelFile"]["error"] == 0) {
        $excelFilePath = $_FILES["excelFile"]["tmp_name"];

        // Load the Excel file
        $spreadsheet = IOFactory::load($excelFilePath);

        // Select the first worksheet
        $worksheet = $spreadsheet->getActiveSheet();

        // Get the highest row number
        $highestRow = $worksheet->getHighestRow();
        

        $delete = "DELETE FROM $table";

             if ($conn->query($delete) === TRUE) {
                 echo "All old records deleted successfully<br>";
             } else {
                 echo "Error: " . $delete . "<br>" . $conn->error;
             }

        // Skip the first row and start from the second row
        for ($row = 2; $row <= $highestRow; $row++) {
            // Retrieve data from the current row
            $column1 = $worksheet->getCell('A' . $row)->getValue();
            $column2 = $worksheet->getCell('B' . $row)->getValue();
            $column3 = $worksheet->getCell('C' . $row)->getValue();
          
            // Prepare SQL statement to insert data into the database

             


            $sql = "INSERT INTO $table (pin, name, phone_number) VALUES ('$column1', '$column2', '$column3')";
              
            // Execute SQL statement
            if ($conn->query($sql) === TRUE) {
                
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
        }

        echo " and New record inserted successfully<br>";
    } else {
        echo "Error uploading file";
    }


    
}

// Close database connection
$conn->close();
?>
