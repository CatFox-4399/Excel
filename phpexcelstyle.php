<?php
require 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Spreadsheet;

$sheet=new Spreadsheet();
for($i=1;$i<=12;$i++){
    $sheet->createSheet();
    $sheet->getActiveSheet()->mergeCells('D2:M3');
    $sheet->getActiveSheet()->setCellValue('D2','SYNERGY COLLEGE');
    $sheet->getActiveSheet()->getStyle('D2')->applyFromArray([
        'font' => [
            'bold' => true,
            'size' => 20,
        ],
        'alignment' => [
            'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
            'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
        ],
    ]);


    $sheet->getActiveSheet()->setTitle('Sheet'.$i);
}

$writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($sheet);
if(!is_dir('exports')){
    mkdir('exports',0777,true);
}
$writer->save('exports/attendance("'.date('Y-m-d').').xlsx');


?>