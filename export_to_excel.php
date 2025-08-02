<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['export'])) {
    // Include PhpSpreadsheet library
    require 'importexceldata/vendor/autoload.php';

    // Require the necessary PhpSpreadsheet classes
    require 'importexceldata/vendor/Spreadsheet.php';
    require 'importexceldata/vendor/Xlsx.php';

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

    // Get the date submitted from the form
    $date = $_POST['date'];
    $table = $_POST['table'];

    // Construct the SQL query to fetch data based on the date
    $sql = "SELECT * FROM  $table  WHERE date = '$date'";

    // Execute the query
    $result = $conn->query($sql);

    // Create a new PhpSpreadsheet object
    $spreadsheet = new PhpOffice\PhpSpreadsheet\Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Add data to the Excel sheet
    $rowCount = 1;
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $sheet->setCellValue('A'.$rowCount, $row["pin"]);
            $sheet->setCellValue('B'.$rowCount, $row["name"]);
            
            // Add other columns as needed
            $rowCount++;
        }
    }

    // Rename worksheet
    $sheet->setTitle('Data');

    // Save Excel file
    $filename = 'data_export_'. $table.'' . date('Y-m-d') . '.xlsx';
    $writer = new PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
    $writer->save($filename);

    // Download the Excel file
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="'.$filename.'"');
    header('Cache-Control: max-age=0');

    $writer->save('php://output');

    // Close the database connection
    $conn->close();
}
?>
