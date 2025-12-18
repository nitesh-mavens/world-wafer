<?php
/*$worksheet = $this->PhpExcel->setActiveSheetIndex(0);
$worksheet->setCellValueByColumnAndRow(0,1, 'A1');
$worksheet->setCellValueByColumnAndRow(0,2, 'A2');
$worksheet->setCellValueByColumnAndRow(1,1, 'B1');
$worksheet->setCellValueByColumnAndRow(1,2, 'B2');*/


/*$excel2 = PHPExcel_IOFactory::createReader('Excel2007');
$excel2 = $excel2->load('/var/www/html/wafer1/src/Template/Admin/Dashboard/admin-dashboard-testing.xlsx'); // Empty Sheet
$excel2->setActiveSheetIndex(0);
$excel2->getActiveSheet()->setCellValue('C6', '4')
    ->setCellValue('C7', '5')
    ->setCellValue('C8', '6')       
    ->setCellValue('C9', '7');
$objWriter = PHPExcel_IOFactory::createWriter($excel2, 'Excel2007');
$objWriter->save('Nimit New.xlsx');*/


/*$excel2 = PHPExcel_IOFactory::createReader('Excel2007');
$objPHPexcel = $excel2->load('/var/www/html/wafer1/src/Template/Admin/Dashboard/admin-dashboard-testing.xlsx'); // Empty Sheet
$objWorksheet = $objPHPexcel->setActiveSheetIndex(0);
$objWorksheet->getCell('A1')->setValue('John');
$objWorksheet->getCell('A2')->setValue('Smith');
$objWriter = PHPExcel_IOFactory::createWriter($objWorksheet, 'Excel2007');
//$objWriter->setActiveSheetIndex(0);
//$worksheet->setCellValueByColumnAndRow(0,1, 'A1');

$objPHPexcel = PHPExcel_IOFactory::load('/var/www/html/wafer1/src/Template/Admin/Dashboard/admin-dashboard-testing.xlsx');

$objWorksheet = $objPHPexcel->getActiveSheet();
$objWorksheet->getCell('A1')->setValue('John');
$objWorksheet->getCell('A2')->setValue('Smith');
*/


//\PHPExcel_Settings::setZipClass(PHPExcel_Settings::ZIPARCHIVE);
//\PHPExcel_Settings::setZipClass(\PHPExcel_Settings::PCLZIP);


$excel2 = PHPExcel_IOFactory::createReader('Excel2007');
//$excel2 = $excel2->setZipClass(PHPExcel_Settings::ZIPARCHIVE);
$excel2 = $excel2->load('SimpalSheet2013.xls'); // Empty Sheet

//$excel2 = $excel2->load('ShippingRequestFormTemplate.xls'); // Empty Sheet

$excel2->setActiveSheetIndex(0);

$excel2->getActiveSheet()->setCellValue('E5', 'PANKAJ BANSAL')
    ->setCellValue('E6', 'TTCA');

/*$excel2->setActiveSheetIndex(1);
$excel2->getActiveSheet()->setCellValue('A7', '4')
    ->setCellValue('C7', '5');
*/
// Redirect output to a client’s web browser (Excel5)

//header('Content-Type: application/vnd.ms-excel');
//header('Content-Disposition: attachment;filename="01simple.xlsx"');
//header('Cache-Control: max-age=0');

header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment;filename="01.xls"');
header('Cache-Control: max-age=0');


$objWriter = PHPExcel_IOFactory::createWriter($excel2, 'Excel2007');
$objWriter->save('php://output');
exit;