<?php
$connect = mysqli_connect("localhost", "root", "", "project_excel");

require 'vendor/vendor/autoload.php';  // Adjust the path based on your project structure

use PhpOffice\PhpSpreadsheet\IOFactory;

$objPHPExcel = IOFactory::load("projectexcel.xlsx");

foreach ($objPHPExcel->getWorksheetIterator() as $worksheet) {
    $highestRow = $worksheet->getHighestRow();

    for ($row = 2; $row <= $highestRow; $row++) {
        $sno = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow(0, $row)->getValue());
        $name = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow(1, $row)->getValue());
        $phno = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow(2, $row)->getValue());
        $email = mysqli_real_escape_string($connect, $worksheet->getCellByColumnAndRow(3, $row)->getValue());

        $sql = "INSERT INTO fyear(sno, name, phno, email) VALUES ('" . $sno . "','" . $name . "','" . $phno . "','" . $email . "')";

        $result = mysqli_query($connect, $sql);

        if (!$result) {
            die('Error: ' . mysqli_error($connect));
        }
    }
}

mysqli_close($connect);
?>
