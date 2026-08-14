<?php
$connection = new mysqli("localhost", "root", "1234", "cato","3307");
include 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;

$qry = "SELECT * FROM products";
$result = $connection->query($qry);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sheet = new Spreadsheet();
    $sheet->setActiveSheetIndex(0);
    $sheet->getActiveSheet()->setCellValue('A1', 'SKU');
    $sheet->getActiveSheet()->setCellValue('B1', 'Product Price');
    $sheet->getActiveSheet()->setCellValue('C1', 'Product Quantity');
    $sheet->getActiveSheet()->setCellValue('D1', 'Total Value');

    
    $rownum=2;
    while ($row = $result->fetch_assoc()) {
        $sheet->getActiveSheet()->setCellValue('A' . ($rownum) , $row['sku']);
        $sheet->getActiveSheet()->setCellValue('B' . ($rownum) , $row['price']);
        $sheet->getActiveSheet()->setCellValue('C' . ($rownum), $row['quantity']);
        $sheet->getActiveSheet()->setCellValue('D' . ($rownum), $row['price'] * $row['quantity']);
        $rownum++;
    }
        $lastDataRow = $rownum - 1;
        $sheet->getActiveSheet()->setCellValue('B' . $rownum, '=SUM(B2:B' . $lastDataRow . ')');
        $sheet->getActiveSheet()->setCellValue('C' . $rownum, '=SUM(C2:C' . $lastDataRow . ')');


    $sheet->getActiveSheet()->setTitle('Products');
    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($sheet);
    if(!is_dir('exports')) {
        mkdir('exports', 0777, true);
    }
    $writer->save('exports/products.xlsx');
    

}
$qry = "SELECT * FROM products";
$result = $connection->query($qry);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>phpexcel write</title>
</head>
<body>
    <h1>php excel write functions Page</h1>
        <form method="POST">
        <button type="submit">Export to Excel</button>
    </form>
    <table>
        <thead>
            <tr>
                <th>SKU</th>
                <th>Product Price</th>
                <th>Product Quantity</th>
                <th>Total Value</th>
                <th>Total Quantity Value</th>   
            </tr>
        </thead>
        <tbody>
             <?php while($row = $result->fetch_assoc()) : ?>
                <tr>
                    <td><?php echo $row['sku']; ?></td>
                    <td><?php echo $row['price']; ?></td>
                    <td><?php echo $row['quantity']; ?></td>
                    <td><?php echo $row['price'] * $row['quantity']; ?></td>

                </tr>
                <?php endwhile; ?>
        </tbody>
    </table>

    
</body>
</html>