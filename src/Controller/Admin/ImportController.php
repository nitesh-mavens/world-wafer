<?php
namespace App\Controller\Admin;

use App\Controller\AppController;

/**
 * Import Controller
 *
 *
 * @method \App\Model\Entity\Import[] paginate($object = null, array $settings = [])
 */
require_once(ROOT . DS  .'vendor' . DS . 'phpoffice' . DS . 'phpspreadsheet' . DS . 'src' . DS . 'PhpSpreadsheet' . DS . 'IOFactory.php');
class ImportController extends AppController{

    public function readData(){
        $path = WWW_ROOT."csv/languageFile.xlsx";
        
        /**  Read Your Sheet */
        try {
            $inputFileType = \PhpOffice\PhpSpreadsheet\IOFactory::identify($path);
            $objReader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader($inputFileType);
            
            $objPHPExcel = $objReader->load($path);
        } catch(Exception $e) {
            die('Error loading file "'.pathinfo($path,PATHINFO_BASENAME).'": '.$e->getMessage());
        }

        /** Get worksheet dimensions */
        $sheet = $objPHPExcel->getSheet(0); 
        $RowhighestColumn = $sheet->getHighestRowAndColumn();

        $highestRow = $RowhighestColumn['row']; 
        $highestColumn = $RowhighestColumn['column'];

        /**  Loop through each row of the worksheet in turn */
        $rowData = array();
        for ($row = 1; $row <= $highestRow; $row++){ 
            /**  Read a row of data into an array */
            $data = $sheet->rangeToArray('A' . $row . ':' . $highestColumn . $row, NULL, TRUE, FALSE);

            /** Get array First element */
            $rowData[] = array_shift($data);
        }
        
        $this->loadModel('LanguageSettings');
        /* Remove Headers */
        array_shift($rowData);
        if(isset($rowData) && !empty($rowData)){
            foreach ($rowData as $key => $value) {
                
                $langData = $this->LanguageSettings->find()
                    ->where([
                        'id' => $value[0],
                        'language_variable' => $value[1]
                    ])->first();
                if(isset($langData) && !empty($langData)){
                    $data['lang_eng']    = $value[2]; 
                    $data['lang_jap']    = $value[3]; 
                    $data['help_eng']    = $value[5]; 
                    $data['help_japp']   = $value[6];     
                    $langEntity = $this->LanguageSettings->patchEntity($langData, $data);
                    $result = $this->LanguageSettings->save($langEntity);                    
                } else {
                    echo "EMPTY RECORDS FOUND";
                }
            }
        }
        
        die('Updated Successfully');
    }
}
