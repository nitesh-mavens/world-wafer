<?php
namespace App\Traits;

use Cake\Log\Log;
use Cake\Mailer\Email;
use Cake\Utility\Text;
use Cake\Routing\Router;
use Cake\ORM\TableRegistry;
use Cake\Filesystem\Folder;
use Cake\Core\Exception\Exception; 


include ROOT.'/vendor/phpoffice/phpexcel/Classes/PHPExcel/IOFactory.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

trait ImportTrait { 

     
    /** **************************************************************************************************** */
    /** ***********************************Excel Import Process Functions*********************************** */
    /** **************************************************************************************************** */


        /**  Import data from uploaded file */
        function importFile($filename,$tempname, $folder, $sheet = 0){
            $data = [];
            if(!empty($filename)){
                $fileName = $filename;
                $path = WWW_ROOT.'import-temp/'.$folder.'/';
                $dir = new Folder($path, true, 0777);
                $uploadPath = $dir->path;
                $ext = pathinfo($fileName, PATHINFO_EXTENSION);
                $file = $folder.'-'.date('YmdHis').'-'.uniqid().'.'.$ext;
                $uploadFile = $uploadPath.$file;			
                if(move_uploaded_file($tempname,$uploadFile)){				
                    $sheetData = (strtolower($ext)=='csv')?$this->readDataCSV($uploadFile, $sheet):$this->readData($uploadFile, $sheet);
                    $data = array('sheetData'=>$sheetData,'filepath'=>$uploadFile,'filename'=>$file);				
                } 
            } 
            return $data;     
        }

        /**  Import data from uploaded file */
        function importFileImec($filename,$tempname, $folder, $sheet = 0){
            $data = [];
            if(!empty($filename)){
                $fileName = $filename;
                $path = WWW_ROOT.'import-temp/'.$folder.'/';
                $dir = new Folder($path, true, 0777);
                $uploadPath = $dir->path;
                $uploadFile = $uploadPath.$filename;
                $ext = pathinfo($filename, PATHINFO_EXTENSION);
			
                if(move_uploaded_file($tempname,$uploadFile)){				
                    $sheetData = (strtolower($ext)=='csv')?$this->readDataCSV($uploadFile, $sheet):$this->readData($uploadFile, $sheet);
                    $data = array('sheetData'=>$sheetData,'filepath'=>$uploadFile,'filename'=>$fileName);				
                } 
            } 
            return $data;     
        }
        function importLotHistory($filename,$uploadFile,$sheet = 0){
            $data = [];
            if(!empty($filename)){
                $fileName = $filename;
                $ext = pathinfo($filename, PATHINFO_EXTENSION);
			        $sheetData = (strtolower($ext)=='csv')?$this->readDataCSV($uploadFile, $sheet):$this->readData($uploadFile, $sheet,'lotsheet');
                    $data = array('sheetData'=>$sheetData,'filepath'=>$uploadFile,'filename'=>$fileName);				
                
            } 
            //print_r($data); exit;
            return $data;     
        }
        /**  //Import data from uploaded file */
        
        /**  Function for ReadData of Uploded file */
        private function readData($path, $type,$str=null){
            
            $loader = IOFactory::createReaderForFile($path);
            $loader->setReadDataOnly(true);
            // Load only the first sheet
            $worksheets = $loader->listWorkSheetNames($path);
            
            $loader->setLoadSheetsOnly($worksheets[0]);
            $reader = $loader->load($path);
            $sheet = $reader->getActiveSheet();
            $highestRow = $sheet->getHighestRow();
            
            $highestCol = ($str)?$sheet->getHighestColumn(2):$sheet->getHighestColumn(1);
            //echo $highestRow; exit; // get the max column value from the first row
            // check for white space on base of first row.
            if($str){
                $reader->getActiveSheet()->removeRow(1,1);
            }
            for ($row = 1; $row <= $highestRow; $row--){ 
                $rowData = $sheet->rangeToArray('A' . $row . ':' . $highestCol . $row,NULL,TRUE,FALSE);
                // echo "<pre>"; print_r($rowData);
                if(!empty($rowData)){
                    $col = $this->isEmptyRow($rowData);
                    
                    $highestCol = Coordinate::stringFromColumnIndex($col);
                }
                if($row == 1) break;                               
            }
            // check for white space on base of first row.
            return $sheet->rangeToArray("A1:$highestCol$highestRow", null, true, false, false);
            //echo "<pre>"; print_r($sheet->rangeToArray("A1:$highestCol$highestRow", null, true, false, false));  exit;
        }
        
        Private function isEmptyRow($rows) {
            if(!empty($rows)){
                foreach($rows as $row){
                   $row = array_filter($row, function($value) { return !is_null(trim($value)) && trim($value) !== ''; });
                   $row = count($row);
                }
            }            
            return $row;
        }
        private function readDataCSV($path, $type){ 		 
            $objReader = IOFactory::createReader('CSV');
            $reader = $objReader->load($path);
            $sheet = $reader->getActiveSheet();
            $highestRow = $sheet->getHighestRow();
            $highestCol = $sheet->getHighestColumn(1); // get the max column value from the first row
            for ($row = 1; $row <= $highestRow;){ 
                $rowData = $sheet->rangeToArray('A' . $row . ':' . $highestCol . $row,NULL,TRUE,FALSE);
                if(!empty($rowData)){
                    $col = $this->isEmptyRow($rowData);
                    $highestCol = Coordinate::stringFromColumnIndex($col);
                }
                if($row == 1) break;
                
                // do something usefull
            }
            return $sheet->rangeToArray("A1:$highestCol$highestRow", null, true, false, false);
        }
    /**  //Function for ReadData of Uploded file */
    

    /** **************************************************************************************************** */
    /** ***********************************Excel Import Process Functions*********************************** */
    /** **************************************************************************************************** */
     
    /** Export Sample File */
    function export_sheet_old($header_data,$file_name,$notes = []){
        $path = WWW_ROOT.'import-log-files/sample-files/sample.xlsx';
        $objPHPExcel = \PHPExcel_IOFactory::createReader('Excel2007');
        $objPHPExcel = $objPHPExcel->load($path);
        $objPHPExcel->setActiveSheetIndex(0);

        $new_file_name = $file_name.'.xlsx';                   

        $col ="A";
        for ($i=0; $i < count($header_data); $i++) {
            $objPHPExcel->getActiveSheet()->SetCellValue($col.'1', $header_data[$i]); 
            $objPHPExcel->getActiveSheet()->getStyle($col.'1')->getFont()->setBold( true );
            $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);                
            $col++;
        }
        $col++;
        if(!empty($notes)){
            $x=2;
            $styleArray = array(
            'font'  => array(
                'bold'  => true,
                'color' => array('rgb' => 'FF0000'),
                'size'  => 9
            ));

            foreach($notes as $note){
                $objPHPExcel->getActiveSheet()->SetCellValue($col.$x, $note); 
                $objPHPExcel->getActiveSheet()->getStyle($col.$x)->applyFromArray( $styleArray );
                $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
                $x++;
            }
        }

        $objWriter = \PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
                    

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="'.$new_file_name.'"');
        header('Cache-Control: max-age=0');
        // If you're serving to IE 9, then the following may be needed
        header('Cache-Control: max-age=1');

        // If you're serving to IE over SSL, then the following may be needed
        header ('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
        header ('Last-Modified: '.gmdate('D, d M Y H:i:s').' GMT'); // always modified
        header ('Cache-Control: cache, must-revalidate'); // HTTP/1.1
        header ('Pragma: public'); // HTTP/1.0
        $objWriter->save("php://output");
    }
    
    /** Export Sample File */
function export_sheet($header_data, $file_name, $notes = [])
{
    $path = WWW_ROOT . 'import-log-files/sample-files/sample.xlsx';
    //$objPHPExcel = \PHPExcel_IOFactory::createReader('Excel2007');
    $objPHPExcel = IOFactory::createReader('Xlsx');
    $objPHPExcel = $objPHPExcel->load($path);
    $objPHPExcel->setActiveSheetIndex(0);

    $new_file_name = $file_name . '.xlsx';

    $col = "A";
    for ($i = 0; $i < count($header_data); $i++) {
        $objPHPExcel->getActiveSheet()->SetCellValue($col . '1', $header_data[$i]);
        $objPHPExcel->getActiveSheet()->getStyle($col . '1')->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
        $col++;
    }
    $col++;
    if (!empty($notes)) {
        $x = 2;
        $styleArray = array(
            'font' => array(
                'bold' => true,
                'color' => array('rgb' => 'FF0000'),
                'size' => 9,
            ));

        foreach ($notes as $note) {
            $objPHPExcel->getActiveSheet()->SetCellValue($col . $x, $note);
            $objPHPExcel->getActiveSheet()->getStyle($col . $x)->applyFromArray($styleArray);
            $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
            $x++;
        }
    }

   // $objWriter = \PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
    
    $objWriter = IOFactory::createWriter($objPHPExcel, 'Xlsx');


    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="' . $new_file_name . '"');
    header('Cache-Control: max-age=0');
    // If you're serving to IE 9, then the following may be needed
    header('Cache-Control: max-age=1');

    // If you're serving to IE over SSL, then the following may be needed
    header('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
    header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT'); // always modified
    header('Cache-Control: cache, must-revalidate'); // HTTP/1.1
    header('Pragma: public'); // HTTP/1.0
    $objWriter->save("php://output");
}

    /** /Export Sample File */
    public function convertToDate($dt) {
        $dt = trim($dt);
        //echo $dt; exit;
        if(is_numeric($dt)) {
            $unixDate = ($dt - 25569) * 86400;
            return gmdate("Y-m-d", $unixDate);
        }
        else {
            if (strpos($dt,'/') !== false) {
                $dt = date('Y-m-d', strtotime($dt));
            }
            return (string)$dt;
        }
        
        
    } 
}