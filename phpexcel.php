<?php 
require_once 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['excelFile'])) {
    
    $fileTmpPath = $_FILES['excelFile']['tmp_name'];
    $fileName = $_FILES['excelFile']['name'];
    $fileSize = $_FILES['excelFile']['size'];
    $fileType = $_FILES['excelFile']['type'];
    
    $fileNameCmps = explode(".", $fileName);
    //Order.all.20260701_20260704.xlsx
    $fileExtension = strtolower(end($fileNameCmps));
    
    // Check if the uploaded file is an Excel file
    if ($fileExtension === 'xlsx' || $fileExtension === 'xls') {
        // Load the Excel file
        $spreadsheet = IOFactory::load($fileTmpPath);
        $sheetData = $spreadsheet->getActiveSheet()->toArray();

        // Display the data in a table
        echo '<table border="1">';
        foreach ($sheetData as $row) {
            echo '<tr>';
            $gender="";
            foreach ($row as $cell) {
                $gender = $row[2]; // Assuming gender is in the 3rd column
                if ($gender === 'Male') {
                echo '<td>' . htmlspecialchars($cell) . '</td>';
            }
            }
            echo '</tr>';
        }
        echo '</table>';
    } else {
        echo 'Please upload a valid Excel file.';
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>php excel functions Page</h1>
    <form method="POST" action="" enctype="multipart/form-data">
        <input type="file" id="fileInput" name="excelFile"  accept=".xlsx, .xls">
        <input type="text" name="fileName" placeholder="Enter file name">
        <button id="uploadButton" name="uploadButton">Upload</button>
    </form>
</body>
</html>