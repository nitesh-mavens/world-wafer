<?php
namespace App\Controller\Admin;
use Cake\Event\Event;
use App\Controller\AppController;
use Cake\Core\Configure;
use Cake\ORM\TableRegistry;

use Cake\Datasource\ConnectionManager;
use Cake\Network\Exception\NotFoundException;
use Cake\View\Exception\MissingTemplateException;
use Cake\Core\Exception\Exception;
use Cake\ORM\Entity;
use Cake\Filesystem\File;
use Cake\Filesystem\Folder; 
// use PHPExcel;
// use PHPExcel_Writer_Excel2007;
// use PHPExcel_Worksheet_Drawing;
// use PHPExcel_Worksheet_PageSetup;
// use PHPExcel_Chart_DataSeries;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
/**
 * LanguageSettings Controller
 *
 * @property \App\Model\Table\LanguageSettingsTable $LanguageSettings
 *
 * @method \App\Model\Entity\LanguageSetting[] paginate($object = null, array $settings = [])
 */
class LanguageSettingsController extends AppController
{
    public $components = array('Auth','Cookie','Custom','History');
    
    public function beforeFilter(Event $event) {
        parent::beforeFilter($event);
        //$this->authorizeCheck();  // move to common traits
        if(!$this->request->is('ajax')){
            $this->authCheckManual('language_access');
        }        
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|void
     */
    
    public function index()
    {
        $languageSetting = $this->LanguageSettings->find()->where(['LanguageSettings.status ' => 0]);
        $this->paginate = [
            'maxLimit' => Configure::read('listing_rows'),
            'limit' => Configure::read('listing_rows'),
            'order' => ['id' => 'desc']
        ];
        $languageSettings = $this->paginate($languageSetting);
        $this->loadModel('LanguageSettingHistory');
        $history_data = $this->LanguageSettingHistory->find('list',['keyField' => 'id','valueField'=>'language_setting_id'])->select('language_setting_id')->hydrate(false)->toArray();
        $language_setting_history = array();
        if(!empty($history_data)){
            $valsCount = array_count_values($history_data);
            $language_setting_history = array_unique($history_data);
        }
        $this->set(compact('languageSettings','language_setting_history','valsCount'));
        $this->set('_serialize', ['languageSettings']);
    }

    /**
     * View method
     *
     * @param string|null $id Language Setting id.
     * @return \Cake\Http\Response|void
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $languageSetting = $this->LanguageSettings->get($id, [
            'contain' => []
        ]);

        $this->set('languageSetting', $languageSetting);
        $this->set('_serialize', ['languageSetting']);
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $languageSetting = $this->LanguageSettings->newEntity();
        if ($this->request->is('post')) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
            }
            $languageSetting = $this->LanguageSettings->patchEntity($languageSetting, $this->request->getData());
            if ($lang = $this->LanguageSettings->save($languageSetting)) {
                $langid = $lang->id;
                $langvariable = $this->request->getData('language_variable');
                $langenglish = $this->request->getData('lang_eng');
                $langjapanese = $this->request->getData('lang_jap');
                  $helpenglish = $this->request->getData('help_eng');
                $helpjapanese = $this->request->getData('help_japp');
                
                $langarray = array($langid ,$langvariable,$langenglish,$langjapanese,$helpenglish,$helpjapanese);
                $this->inserdatacsv($langarray);
                $this->Flash->success(__('The language setting has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The language setting could not be saved. Please, try again.'));
        }
        $this->set(compact('languageSetting'));
        $this->set('_serialize', ['languageSetting']);
    }
    
    public function inserdatacsv($langarray=array()){
        $handle = fopen(ROOT."/language_settings.csv", "a");
        fputcsv($handle, $langarray);
        fclose($handle);
    }

    /**
     * Edit method
     *
     * @param string|null $id Language Setting id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $user = $this->request->session()->read('Auth.User');
        $languageSetting = $this->LanguageSettings->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
            }
            $languageSetting = $this->LanguageSettings->patchEntity($languageSetting, $this->request->getData());
            $languageSetting->modified_by = $user['id'];
            if ($this->LanguageSettings->save($languageSetting)) {
                $this->Flash->success(__('The language setting has been saved.'));
                //update data into csv
                $langenglish = $this->request->getData('lang_eng');
                $langjapanese = $this->request->getData('lang_jap');
                $helpenglish = $this->request->getData('help_eng');
                $helpjapanese = $this->request->getData('help_japp');
               
                
                $this->updatedatacsv($id ,$langenglish ,$langjapanese ,$helpenglish ,$helpjapanese);
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The language setting could not be saved. Please, try again.'));
        }
        $this->set(compact('languageSetting'));
        $this->set('_serialize', ['languageSetting']);
    }
     public function languageSettingExportNew()
     {
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);

        $user = $this->Auth->user();
        $user_role_id = $user['user_role_id'];
        $access = Configure::read('export_menu_access');
        $condition = array();
        if (in_array($user_role_id, $access)) {
            $condition['LanguageSettings.status'] = 0;
            $languageSettings = $this->LanguageSettings->find()->where($condition)->order(['LanguageSettings.id'=> 'ASC'])->hydrate(false)->toArray();
            
             /* To export Excel */
             $excel2 = new Spreadsheet();
             $excel2->getActiveSheet()->getStyle("A1:I1")->getFont()->setBold(true);
         
             foreach(range('B','F') as $columnID) {
                $excel2->getActiveSheet()->getColumnDimension($columnID)
                    ->setAutoSize(true);
            }
             
             $worksheet = $excel2->setActiveSheetIndex(0);
             
            $header = ['Id', 'Language Variable','English Title','Japanese Title','English HelpText','Japanese HelpText'];

            $l = sizeof($header);
            $k = 0;
            for ($i = 1; $i <= $l; $i++) {
                $worksheet->setCellValueByColumnAndRow($i, 1, $header[$k]);
                $k++;
            }

             $i = 0;
             $j = 0;
      
             foreach ($languageSettings as $k => $v) { 
                 
                 $worksheet->setCellValueByColumnAndRow($j + 1, ($i + 2), $v['id']);
                 $worksheet->setCellValueByColumnAndRow($j + 2, ($i + 2), $v['language_variable']);
                 $worksheet->setCellValueByColumnAndRow($j + 3, ($i + 2), $v['lang_eng']);
                 $worksheet->setCellValueByColumnAndRow($j + 4, ($i + 2), $v['lang_jap']);
                 $worksheet->setCellValueByColumnAndRow($j + 5, ($i + 2), $v['help_eng']);
                 $worksheet->setCellValueByColumnAndRow($j + 6, ($i + 2), $v['help_japp']);
                 $i++;
             }
        
             $objWriter = IOFactory::createWriter($excel2, 'Xlsx');

             header('Content-Type: application/vnd.ms-excel');
             header('Content-Disposition: attachment;filename="LanguageSettingsExcel.xlsx"');
             header('Cache-Control: max-age=0');
             
             $objWriter->save('php://output');
     
             exit;

        }else{
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(['action' => 'index']);
        }
       // $this->set(compact('languageSettings'));
     }
     public function languageSettingExport()
     {
        $user = $this->Auth->user();
        $user_role_id = $user['user_role_id'];
        $access = Configure::read('export_menu_access');
        $condition = array();
        if (in_array($user_role_id, $access)) {
            $condition['LanguageSettings.status'] = 0;
            $languageSettings = $this->LanguageSettings->find()->where($condition)->order(['LanguageSettings.id'=> 'ASC'])->hydrate(false)->toArray();

        }else{
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(['action' => 'index']);
        }
        $this->set(compact('languageSettings'));
     }
    public function history($id = null,$historyid = null)
    {
        
        if(empty($id)){
            return $this->redirect(['controller' => 'LanguageSettings', 'action' => 'index']);
        }
        
        $user = $this->request->session()->read('Auth.User');
        $languageSetting = $this->LanguageSettings->get($id, [
            'contain' => []
        ]);
        $this->loadModel('LanguageSettingHistory');
        $language_setting_history_list = $this->LanguageSettingHistory->find()->contain([])->where(['language_setting_id' => $id])->order(['id' => 'DESC'])->limit(10)->hydrate(false)->toArray();
        $nextHistory = $this->LanguageSettingHistory->find()->select(['Id'=>'id','Created'=>'created','Modified'=>'modified'])->where(['id !='=>$historyid, 'id >=' => $historyid,'language_setting_id' => $id])->limit(1)->order(['id' => 'ASC'])->hydrate(false)->toArray();
       
        $compare_result = array();
        if($historyid){
            if(!empty($nextHistory)){
                $historyIdNext = $nextHistory[0]['Id'];
                $current_data_compare = $this->LanguageSettingHistory->get($historyIdNext, ['contain' => []])->toArray();
                $history_data_compare = $this->LanguageSettingHistory->get($historyid, ['contain' => []])->toArray();
                $language_setting_history = $this->LanguageSettingHistory->get($historyid, ['contain' => []])->toArray();
                $compare_result = array_diff_assoc($history_data_compare,$current_data_compare);
                $languageSetting = $this->LanguageSettingHistory->get($historyIdNext, ['contain' => []]);
            }
            // $current_data_compare = $this->LanguageSettings->get($id, ['contain' => []])->toArray();
            // $history_data_compare = $this->LanguageSettingHistory->get($historyid, ['contain' => []])->toArray();
            // $language_setting_history = $this->LanguageSettingHistory->get($historyid, ['contain' => []])->toArray();
            // $compare_result = array_diff_assoc($history_data_compare,$current_data_compare);
            $this->loadModel('Users');
            $allUsers = $this->Users->find('list', ['keyField' => 'id','valueField'=> function($row) { return $row['first_name'] . ' ' . $row['last_name'];}])->hydrate(false)->toArray();
        }
        $this->set(compact('languageSetting','historyid','language_setting_history_list','compare_result','language_setting_history','allUsers'));
        $this->set('_serialize', ['languageSetting']);
    }

     public function updateLanguage(){
        //update data into csv file - direct from url hit      
        $data = $this->LanguageSettings->find()->where(['status !=' => 1])->hydrate(false)->toArray();
        
        $handle = fopen(ROOT."/language_settings_temp.csv", "a");
        
        if(!empty($data)){
            foreach($data as $allLan){
            
                $langid = $allLan['id'];
                $langvariable = $allLan['language_variable'];
                $langenglish = $allLan['lang_eng'];
                $langjapanese = $allLan['lang_jap'];
                $helpenglish = $allLan['help_eng'];
                $helpjapanese = $allLan['help_japp'];

                $langarray = array($langid ,$langvariable,$langenglish,$langjapanese,$helpenglish,$helpjapanese);
                fputcsv($handle, $langarray);
            }
            fclose($handle);       

            //clean up
            unlink(ROOT.'/language_settings.csv');// Delete obsolete BD
            rename(ROOT.'/language_settings_temp.csv', ROOT.'/language_settings.csv'); //Rename temporary to new
        }
        $this->Flash->success(__('The language csv file update successfully.'));
        //return $this->redirect(['controller' => 'dashboard','action' => 'index']);
        $this->redirect(['controller'=>'NewsAnnouncements','action' => 'index']);
    }

    
    public function updatedatacsv($id ,$langenglish ,$langjapanese,$helpenglish,$helpjapanese){
        //update data into csv file
        $input = fopen(ROOT.'/language_settings.csv', 'r');  //open for reading
        $output = fopen(ROOT.'/temporary.csv', 'w'); //open for writing
        
        while( false !== ( $data = fgetcsv($input) ) ){  //read each line as an array

           //modify data here
           if ($data[0] == $id) {
              //Replace line here
              $data[2] = $langenglish;
                  $data[3] = $langjapanese;
                   $data[4] = $helpenglish;
                    $data[5] = $helpjapanese;
              //echo("SUCCESS|Password changed!");
           }

           //write modified data to new file
           fputcsv( $output, $data);
        }

        //close both files
        fclose( $input );
        fclose( $output );

        //clean up
        unlink(ROOT.'/language_settings.csv');// Delete obsolete BD
        rename(ROOT.'/temporary.csv', ROOT.'/language_settings.csv'); //Rename temporary to new
    }

    public function deletedatacsv($id){
        //update data into csv file
        $input = fopen(ROOT.'/language_settings.csv', 'r');  //open for reading
        $output = fopen(ROOT.'/temporary.csv', 'w'); //open for writing
        
        while( false !== ( $data = fgetcsv($input) ) ){  //read each line as an array

           //modify data here
           if ($data[0] == $id) {
               
           }else{
             fputcsv( $output, $data);
           } 
           
        }

        //close both files
        fclose( $input );
        fclose( $output );

        //clean up
        unlink(ROOT.'/language_settings.csv');// Delete obsolete BD
        rename(ROOT.'/temporary.csv', ROOT.'/language_settings.csv'); //Rename temporary to new
    }

    /**
     * Delete method
     *
     * @param string|null $id Language Setting id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $languageSetting = $this->LanguageSettings->get($id);
        if ($this->LanguageSettings->delete($languageSetting)) {
            $this->Flash->success(__('The language setting has been deleted.'));
        } else {
            $this->Flash->error(__('The language setting could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    public function updateText(){
        $file_path = ROOT."/Japanese.csv";
        if(file_exists($file_path)){
            $rows = file($file_path);
 $header = array_shift($rows); //get the header out
 $header = explode(",", $header);
 $final_array = array();

 
 foreach ($rows as $row) {
   // pr($get_language[$i]);
  $row = explode(",", $row);
  if($row[4]!=""){


   $get_language = $this->LanguageSettings->find()->hydrate(false)->order("language_variable")->toArray();
   foreach ($get_language as $key => $value) {
    if($value['language_variable'] == $row[1]){
       $language_table  = TableRegistry::get("language_settings");
       $update_lang_code = $language_table->query();
       $update_lang = $update_lang_code->update()
       ->set(['lang_jap' => $row[4]])->where(['language_variable' => $row[1]])->execute();

   }
}
}
      // $final_array[] = array($header[0] => $row[0], $header[1] => $row[1], $header[2] => $row[2]);
}
die;
}else{
    echo "bye";
}
die;
}

public function authorizeCheck()
    {
        $user_access = Configure::read('language_access');
        $userdetails = $this->request->session()->read('Auth.User');
        if (!in_array($userdetails['user_role_id'], $user_access)) {
            //$this->redirect(['controller'=>'dashboard','action' => 'index']);
            $this->redirect(['controller'=>'NewsAnnouncements','action' => 'index']);
        }
    }



    /** Import Process */
    public function import()
    {	
        $user = $this->Auth->user();
        $user_role_id = $user['user_role_id'];
        $access = Configure::read('import_menu_access');
        if (!in_array($user_role_id, $access)) {
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(['action' => 'index']);
        }
		$current_user_id = $this->Auth->user('id');
		$import_folder = 'language_settings';
		$Data_to_insert = [];
		$Data_to_update = [];
		$sheetData = [];
		$head_data = [];
		$error = 0;
		$success = 0;
		if ($this->request->is('post')) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
            }
			$connection = ConnectionManager::get('default');
			try{
				$posted_data = $this->request->data();
				if(!empty($posted_data)){
                     
					if(!in_array($posted_data['file_name']['type'],array('text/csv','application/vnd.ms-excel','application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'))){ /** Checking for valid file extention */
                    	throw new Exception("Please upload valid csv,xlsx,xls file to proceed"); 
                	}else{
						$filename = $posted_data['file_name']['name'];
						if($filename == ''){ 
							throw new Exception("Please choose file.");
						}
						$tempname = $posted_data['file_name']['tmp_name'];
                        $file_data = $this->importFile($filename,$tempname,$import_folder);
                        
						  
						if(!empty($file_data)){ /** checking if file data and file path exist */
							$sheetData = (isset($file_data['sheetData']))?$file_data['sheetData']:[];
							 
							$head_data = (!empty($sheetData))?array_shift($sheetData):[];
							$headCount = (!empty($head_data))?count($head_data):0; 
							  						 
							if(!empty($sheetData)){ /** Checking if uploaded sheet empty */
								 
								if($headCount!=6){
									throw new Exception("Invalid file template");
								}else{
									$this->loadModel('BusinessUnits');
									$all_org = $this->BusinessUnits->find('all')->select(['id','abbreviated_name'=>'lower(abbreviated_name)'])->where(['status'=>0])->hydrate(false)->toArray(); 
									   
									$stat_array = ['active'=>0,'inactive'=>1];
									
									
									foreach($sheetData as $k=>$v){
										 
										if( 
											empty(trim($v[0])) && 
											empty(trim($v[1])) && 
											empty(trim($v[2])) && 
											empty(trim($v[3])) && 
											empty(trim($v[4])) && 
											empty(trim($v[5]))  
											 
										){
											unset($sheetData[$k]);
											continue;//skip the row if all columns are empty
										}

										$err = '';
										$id = (isset($v[0]) && trim($v[0])!='')?trim($v[0]):null;
										$lang_var = (isset($v[1]) && trim($v[1])!='')?trim($v[1]):null;
										$eng_title = (isset($v[2]) && trim($v[2])!='')?trim($v[2]):null;
										$jap_title = (isset($v[3]) && trim($v[3])!='')?trim($v[3]):null;
										$eng_help = (isset($v[4]) && trim($v[4])!='')?trim($v[4]):'';
										$jap_help = (isset($v[5]) && trim($v[5])!='')?trim($v[5]):'';
										 
										 

																				 
										/** Validating Data */										
										$err .= (is_null($lang_var))?'Language variable is required, ':'';
										$err .= (is_null($eng_title))?'English title is required, ':'';
										$err .= (is_null($jap_title))?'Japanese title is required, ':'';				
										 
                                        
                                        $err .= $this->str_len('Language variable',$lang_var,255);
                                        
										
                                         
                                        if(!is_null($id)){
											$checkDuplicate = $this->searchArray($sheetData,[0=>$id]);
											$err .= (count($checkDuplicate)>1)?'Duplicate ID in sheet, ':''; 
										}

										$checkDuplicate = $this->searchArray($sheetData,[1=>$lang_var]);
										$err .= (count($checkDuplicate)>1)?'Duplicate language variable in sheet, ':''; 

										  

                                        
                                        if(!is_null($id)){
                                            $check_by_id = $this->LanguageSettings->find('all')->select(['id'])->where(['status !='=>2,'id'=>$id,'language_variable'=>$lang_var])->hydrate(false)->toArray();  
                                            $err .= (empty($check_by_id))?'Invalid ID or language variable, ':'';                                            
                                        }
                                        
                                        if(!is_null($lang_var)){
                                            $check_by_name = $this->LanguageSettings->find('all')->select(['id'])->where(['status !='=>2,'language_variable'=>$lang_var])->hydrate(false)->toArray();  
                                            if(!empty($check_by_name)){
                                                $err .= ($check_by_name[0]['id']!=(int)$id)?'Language variable already exist in DB, ':'';
                                            }  
                                        }                                         
                                       
                                        
                                        

										if(trim($err)!=''){ $error++; $err = rtrim($err,', ');}
										$sheetData[$k]['errors'] = $err;
										/** //Validating Data */

										 						 
										


										/** Setting data array  */ 
										if(is_null($id)){
											$Data_to_insert[] = [
												'language_variable' => $lang_var,
												'lang_eng'=> $eng_title,
												'lang_jap'=> $jap_title,
												'help_eng'=> $eng_help,
												'help_japp'=> $jap_help,
												'status' => 0,												
												'created_by'=> $current_user_id 
											];
											 										
										}else{
											$Data_to_update[] = [
												'id' => $id,												 
												'lang_eng'=> $eng_title,
												'lang_jap'=> $jap_title,
												'help_eng'=> $eng_help,
												'help_japp'=> $jap_help,												
												'modified_by'=> $current_user_id
											];
											 
										}

										/** //Setting data array  */


									}
									 
									if($error==0){
										 
										$connection->begin();			
										
										/** Adding Import Log  */
										$logData = [
											'sheet_name'=>$filename,
											'file_name'=>$file_data['filename'],
											'import_module'=>$import_folder,
											'created_by'=>$current_user_id,
											'created_at'=>date('Y-m-d H:i:s')
										];
										$this->loadModel('ImportLogs');
										$log_entity =  $this->ImportLogs->newEntity();
                                        $log_patched = $this->ImportLogs->patchEntity($log_entity, $logData);                                         										 
                                        $log_result = $this->ImportLogs->save($log_patched);                                       
										/** //Adding Import Log  */

										if($log_result){
											  
											$import_log_id = $log_result->id;
											$Data_to_insert = array_map(function($arr) use ($import_log_id){return $arr + ['import_log_id' => $import_log_id];}, $Data_to_insert);
											$Data_to_update = array_map(function($arr) use ($import_log_id){return $arr + ['import_log_id' => $import_log_id];}, $Data_to_update);
                                              

											/** Adding new records */
											if(!empty($Data_to_insert)){

                                                foreach($Data_to_insert as $kk=>$vv){
                                                    $entity =  $this->LanguageSettings->newEntity($vv);							  
                                                    $result = $this->LanguageSettings->save($entity);
                                                    if($result){
                                                        $langid = $result->id;
                                                        $langarray = array($langid ,$vv['language_variable'],$vv['lang_eng'],$vv['lang_jap'],$vv['help_eng'],$vv['help_japp']);
                                                        $this->inserdatacsv($langarray);                                             
                                                    }
                                                } 
                                                                                             
											}
											/** //Adding new records */

											foreach($Data_to_update as $kk=>$vv){
                                                 /** Check and insert if first entry not exist in history */ 
                                                $this->History->check_previous_history('LanguageSettings','id',$vv['id'],'LanguageSettingHistory','language_setting_id',$vv['id']);
                                                /** Check and insert if first entry not exist in history */

												/** Saving single product */
												$entity =  $this->LanguageSettings->find('all')->where(['id'=>$vv['id']])->first();
                                                $patched = $this->LanguageSettings->patchEntity($entity, $vv); 
                                                $result = $this->LanguageSettings->save($patched);                                    $this->updatedatacsv($vv['id'], $vv['lang_eng'],$vv['lang_jap'],$vv['help_eng'],$vv['help_japp']);                                                           
												/** //Saving single product */
                                            }
                                            
                                            
											 
											 
											/** Moving file to folder */
											$path = WWW_ROOT.'import-log-files/'.$import_folder.'/';
											$dir = new Folder($path, true, 0777);
											$uploadPath = $dir->path;
											$uploadFile = $uploadPath.$file_data['filename'];
											rename($file_data['filepath'],$uploadFile);
                                            /** //Moving file to folder */
                                            
											$connection->commit();
											$success = 1;
											$msg =  'Data Imported Successfully';
											$this->Flash->success(__($msg));
											 
										}else{
											$msg =  'Unable to insert data! please contact administrator';
											$this->Flash->error(__($msg));
										}
										 						
										 
									}else{
										$msg =  'Error!!! Kindly re-verify the sheet data. There is error in '.$error.' row(s) of the imported sheet';
										$this->Flash->error(__($msg));
									}
									  
								}
							}else{
								throw new Exception("Uploaded file is empty"); 
							}
							 

						}else{
						  throw new Exception("Uploaded file is empty");	
						}
						 
					}
				}else{
					throw new Exception("Please upload a file to proceed"); 
				} 
				
			}catch(\Exception $e){
				$connection->rollback();
				$message = $e->getMessage();
				$this->Flash->error(__($message));
			}catch (\PDOException $e) {
				$connection->rollback();
				$message = $e->getMessage();
				$this->Flash->error(__($message));
			}
			  
        }
        $this->loadModel('ImportLogs');
        $history = $this->ImportLogs->find('all')->where(['import_module'=>$import_folder])->order(['created_at'=>'desc'])->hydrate(false)->toArray();
 
		  $this->set(compact('sheetData','head_data','error','success','history'));

    }
    
    function importHistory(){}

    function viewImportHistory($ImportLogId){
        $current_user_id = $this->Auth->user('id'); 
        $this->loadModel('LanguageSettingHistory');
        $history_data = $this->LanguageSettingHistory->find('all')
                        ->select([
                            'LanguageSettingHistory.id',                            
                            'LanguageSettingHistory.language_setting_id',
                            'LanguageSettingHistory.language_variable',
                            'LanguageSettingHistory.lang_eng',
                            'LanguageSettingHistory.lang_jap',
                            'LanguageSettingHistory.help_eng',
                            'LanguageSettingHistory.help_japp',
                            'new_records'=>"(select count(id) from language_setting_history where language_setting_id = LanguageSettingHistory.language_setting_id and id > LanguageSettingHistory.id)"
                            ])                         
                        ->where(['LanguageSettingHistory.import_log_id'=>$ImportLogId]);//->hydrate(false)->toArray();
                        //echo '<pre>';print_r($history_data); exit;
 
        if ($this->request->is('post')) {
            if($this->view_only == 2){ //For Ajax
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url)); 
            }
            $connection = ConnectionManager::get('default');
			try{
                $posted_data = $this->request->data();
                $history_ids = $posted_data['idds'];
                

                if(!empty($history_ids)){
                     $recordUpdated = 0;
                    for($x=0; $x<count($history_ids); $x++){
                        $h_id = $history_ids[$x];
                        $recordUpdated = $this->rollBackSingleRecord($h_id,$recordUpdated);
                    }
                    if(count($history_ids)==$recordUpdated){                        
                        $connection->commit();
                        $this->Flash->success(__('Success!!! Selected data has been rolled back to previous version'));
                    }else{
                        throw new Exception("Unable to rollback data");  
                    }
                }else{
                   throw new Exception("Please select atleast one record for data rollback");  
                }
                 
            }catch(\Exception $e){
				$connection->rollback();
				$message = $e->getMessage();
				$this->Flash->error(__($message));
			}catch (\PDOException $e) {
				$connection->rollback();
				$message = $e->getMessage();
				$this->Flash->error(__($message));
			}
        }                
                         
        $this->set(compact('history_data')); 
    }

     function rollBackSheet($ImportLogId){
        if($this->view_only == 2){ //For Ajax
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url)); 
        }
        $current_user_id = $this->Auth->user('id'); 
        $this->loadModel('LanguageSettingHistory');
        $history_data = $this->LanguageSettingHistory->find('all')
                        ->select([ 
                            'id'                  
                            ])                         
                        ->where(['import_log_id'=>$ImportLogId])->hydrate(false)->toArray();                        
        if (!empty($history_data)) {
            $connection = ConnectionManager::get('default');
			try{             
                $recordUpdated = 0;
                foreach($history_data as $k=>$v){
                    $h_id = $v['id'];
                    $recordUpdated = $this->rollBackSingleRecord($h_id,$recordUpdated);
                }
                    
                if(count($history_data)==$recordUpdated){                        
                    $connection->commit();
                    $this->Flash->success(__('Success!!! Selected data has been rolled back to previous version'));
                }else{
                    $this->Flash->error("Unable to rollback data");  
                }
                 
                 
            }catch(\Exception $e){
				$connection->rollback();
				$message = $e->getMessage();
				$this->Flash->error(__($message));
			}catch (\PDOException $e) {
				$connection->rollback();
				$message = $e->getMessage();
				$this->Flash->error(__($message));
			}
        }else{
           $this->Flash->error(__('No record found for imported sheet')); 
        }                
        return $this->redirect(['action' => 'importHistory']);                 
         
    }

    function rollBackSingleRecord($h_id,$recordUpdated){
        if($this->view_only == 2){ //For Ajax
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url)); 
        }
        $this->loadModel('LanguageSettingHistory');
        $current_record = $this->LanguageSettingHistory->find('all')->where(['id'=>$h_id])->first(); 
        $last_record = $this->LanguageSettingHistory->find('all')->where(['id <'=>$h_id,'language_setting_id'=>$current_record->language_setting_id])->order(['id'=>'desc'])->first(); 
            
        if($last_record){
            $data = [                      
                'language_variable' => $last_record->language_variable,
                'status' => $last_record->status,                              
                'lang_eng'=> $last_record->lang_eng,
                'lang_jap'=> $last_record->lang_jap,
                'help_eng'=> $last_record->help_eng,
                'help_japp'=> $last_record->help_japp,
                'modified_by'=> $current_user_id,
                'modified'=> date('Y-m-d H:i:s'),
                'import_log_id'=> null 
            ];
        }else{  
            $data = [
                'status'=>2,
                'modified_by'=>$current_user_id,
                'modified'=>date('Y-m-d H:i:s'),
                'import_log_id'=> null
            ] ;                          
        }
        $mainDBrecord = $this->LanguageSettings->find('all')->where(['id'=>$current_record->language_setting_id])->first();
        if($mainDBrecord){
            if(isset($data['language_variable'])){
                $this->updatedatacsv($current_record->language_setting_id, $data['lang_eng'],$data['lang_jap'],$data['help_eng'],$data['help_japp']);
            }else{
                $this->deletedatacsv($current_record->language_setting_id);
            }
            $patched = $this->LanguageSettings->patchEntity($mainDBrecord, $data);                             
                
            $result = $this->LanguageSettings->save($patched);
            if($result){
                    
                $recordUpdated++;
            }
        }
        return $recordUpdated;
    }

    function sampleFile(){
        $header_data = [
            'ID (If empty new record will be added)',
            'Language Variable (Required)',
            'English Title (Required)',
            'Japanese Title (Required)',
            'English HelpText (Optional)',
            'Japanese HelpText (Optional)'
        ];
        $this->export_sheet($header_data,'language-settings-sample-template');
        exit;
    }
    /** //Import Process */




}
