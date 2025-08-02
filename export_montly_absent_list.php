<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['export_montly'])) {
    // Include PhpSpreadsheet library
    require 'importexceldata/vendor/autoload.php';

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
    $from = $_POST['from'];
    $to = $_POST['to'];
    $display_data_absenttable = $_POST['table'];

// Construct the SQL query to fetch data based on the date
$query = "SELECT pin, name, COUNT(*) as count 
          FROM `$display_data_absenttable` 
          WHERE `date` BETWEEN ? AND ?
          GROUP BY name";

// Prepare the statement
$stmt = $mysqli->prepare($query);

// Bind parameters
$stmt->bind_param("ss", $from, $to);

// Execute the statement
$stmt->execute();

// Get result
$result = $stmt->get_result();

// Fetch data from the result set
while ($row = $result->fetch_assoc()) {
    // Process each row
    // Example: echo $row['pin'], $row['name'], $row['count'];
}

// Close statement
$stmt->close();


    // Create a new PhpSpreadsheet object
    $spreadsheet = new PhpOffice\PhpSpreadsheet\Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Add data to the Excel sheet
    $rowCount = 1;
    if (mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_assoc($result)) {
            $sheet->setCellValue('A'.$rowCount, $row["pin"]);
            $sheet->setCellValue('B'.$rowCount, $row["name"]);
            $sheet->setCellValue('C'.$rowCount, $row["count"]);
            // Add other columns as needed
            $rowCount++;
        }
    }

    // Rename worksheet
    $sheet->setTitle('Data');

    // Save Excel file
    $filename = 'monthly_absent_data_export_' . $display_data_absenttable . '_' . date('Y-m-d') . '.xlsx';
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
