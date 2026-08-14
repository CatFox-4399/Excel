<?php
require_once 'vendor/autoload.php'; 
use PhpOffice\PhpSpreadsheet\IOFactory;

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['compare'])){
    
    $file1 = $_FILES['excel_file1']['tmp_name'];
    $file2 = $_FILES['excel_file2']['tmp_name'];
    
    if($file1 && $file2){
        $sheet1= IOFactory::load($file1)->getActiveSheet();
        $sheet2= IOFactory::load($file2)->getActiveSheet();
        // x6
        $array_defference=[];
        foreach($sheet1->getRowIterator() as $row) {
            $rowIndex = $row->getRowIndex();
            $cellIterator = $row->getCellIterator();
            $cellIterator->setIterateOnlyExistingCells(false);
            //x4
            foreach ($cellIterator as $cell) {
                $columnIndex = $cell->getColumn();
                $value1 = $sheet1->getCell($columnIndex . $rowIndex)->getValue();
                $value2 = $sheet2->getCell($columnIndex . $rowIndex)->getValue();
                
                if ($value1 !== $value2) {
                    $array_defference[] = ['cell' => $columnIndex . $rowIndex, 'value1' => $value1, 'value2' => $value2];
                }
            }
        }
        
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
<style>
    .container {
        margin-top: 50px;
    }
    .upload-section{
        display: flex;
        justify-content: center;
        align-items: center;
    }
    
</style>
<body>
    <div class="container">
        <h1>Excel file1</h1>
        <div class="row">
            <form method="POST" enctype="multipart/form-data">
                <div class="upload-section">
                    <div class="col-md-6">
                        <label for="excel_file1">Upload Excel File 1:</label>
                        <input type="file" name="excel_file1" accept=".xlsx, .xls">
                    </div>
                    <div class="col-md-6">
                        <label for="excel_file2">Upload Excel File 2:</label>
                        <input type="file" name="excel_file2" accept=".xlsx, .xls">
                    </div>
                </div>
                <div class="col-md-12">
                    <button type="submit" name="compare">Compare</button>
                </div>
            </form>
        </div>
        <table border="1">
            <thead>
                <tr>
                    <th>Cell</th>
                    <th>Value in File 1</th>
                    <th>Value in File 2</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($array_defference)) : ?>
                    <?php foreach ($array_defference as $difference) : ?>
                        <tr>
                            <td><?php echo htmlspecialchars($difference['cell']); ?></td>
                            <td><?php echo htmlspecialchars($difference['value1']); ?></td>
                            <td><?php echo htmlspecialchars($difference['value2']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="3">No differences found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>

</html>