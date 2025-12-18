<?php
namespace App\Controller\Admin;
use Cake\Core\Configure;
use App\Controller\AppController;
use Cake\Event\Event;

use Cake\Network\Exception\NotFoundException;
use Cake\View\Exception\MissingTemplateException;
use Cake\Core\Exception\Exception;
use Cake\ORM\Entity;
use Cake\Filesystem\File;
use Cake\Filesystem\Folder;
use Cake\Datasource\ConnectionManager;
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
 * MeasurementTypeValues Controller
 *
 * @property \App\Model\Table\MeasurementTypeValuesTable $MeasurementTypeValues
 *
 * @method \App\Model\Entity\MeasurementTypeValue[] paginate($object = null, array $settings = [])
 */
class MeasurementTypeValuesController extends AppController
{

    public $components = array(
        'Auth' => array(
            'loginRedirect' => array(
                'controller' => 'dashboard',
                'action' => 'index'
            ),
            'logoutRedirect' => array(
                'controller' => 'users',
                'action' => 'login'
            ),
            'loginAction' => array(
                'controller' => 'users',
                'action' => 'login'
            ),
            'authenticate' => array(
                'Form' => array(
                    //'passwordHasher' => 'Blowfish',
                    'fields' => array('username' => 'email',
                        'password' => 'password'),
                    'userModel' => 'Users'
                )
            ),
            'storage' => 'Session'
        ),
        'Cookie',
        'Custom',
        'History'
    );

    public function beforeFilter(Event $event) {
        parent::beforeFilter($event);
        //$this->authorizeCheck(); // move to common traits
        if(!$this->request->is('ajax')){
            $this->authCheckManual('measurement_type_values_access');    
        }
        
    }
    /**
     * Index method
     *
     * @return \Cake\Http\Response|void
     */
    public function index()
    {

        $users = $this->Auth->user();  
        $user = $this->request->session()->read('Auth.User');
        if (in_array($user['user_role_id'], Configure::read('super_admin_access'))){
             $condition = ['MeasurementTypeValues.status =' => 0];
        }
        else
        {
          $condition = ['MeasurementTypeValues.organization' => $users['business_unit'],'MeasurementTypeValues.status =' => 0];
        }
        $this->paginate = [
            'maxLimit' => Configure::read('listing_rows'),
            'limit' => Configure::read('listing_rows'),
            'contain' => ['MeasurementType','BusinessUnits'],
            'conditions' => $condition,
            'order' => ['MeasurementTypeValues.measurement_unit' => 'ASC']
        ];
        $measurementTypeValues = $this->paginate($this->MeasurementTypeValues);


        $this->loadModel('MeasurementTypeValuesHistory');
        $history_data = $this->MeasurementTypeValuesHistory->find('list',['keyField' => 'id','valueField'=>'measurement_type_value_id'])->select('measurement_type_value_id')->hydrate(false)->toArray();
        $measurement_type_value_history = array();
        if(!empty($history_data)){
            $valsCount = array_count_values($history_data);
            $measurement_type_value_history = array_unique($history_data);
        }

        $this->set(compact('measurementTypeValues','user', 'measurement_type_value_history', 'valsCount'));
    }
    
    public function measurementTypeValueExportNew(){
        
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);

        $user = $this->Auth->user();
        $user_role_id = $user['user_role_id'];
        $access = Configure::read('export_menu_access');
        $condition = array();
        if (in_array($user_role_id, $access)) {
            $condition['MeasurementTypeValues.status ='] = 0;
            $measurementTypeValues = $this->MeasurementTypeValues->find()->contain(['MeasurementType','BusinessUnits'])->where($condition)->order(['MeasurementTypeValues.id'=> 'ASC'])->hydrate(false)->toArray();
//            pr($measurementTypeValues);
//            die();
            /* To export Excel */
            $excel2 = new Spreadsheet();
            $excel2->getActiveSheet()->getStyle("A1:k1")->getFont()->setBold(true);
        
            $excel2->getActiveSheet()->getColumnDimension('A')->setWidth(10);
            $excel2->getActiveSheet()->getColumnDimension('B')->setWidth(40);
            
            $worksheet = $excel2->setActiveSheetIndex(0);
            
            $header = ['ID','Measurement Types','Measurement Type Unit'];
            $l = sizeof($header);
            $k = 0;
            for ($i = 1; $i <= $l; $i++) {
                $worksheet->setCellValueByColumnAndRow($i, 1, $header[$k]);
                $k++;
            }

    
            $i = 0;
            $j = 0;
     
            foreach ($measurementTypeValues as $k => $v) { 
                
                $worksheet->setCellValueByColumnAndRow($j + 1, ($i + 2), $v['id']);
                $worksheet->setCellValueByColumnAndRow($j + 2, ($i + 2), $v['measurement_type']['measurement_type_name']);
                $worksheet->setCellValueByColumnAndRow($j + 3, ($i + 2), $v['measurement_unit']);
                $i++;
            }
       
            $objWriter = IOFactory::createWriter($excel2, 'Xlsx');

            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment;filename="MeasurementTypeUnitExcel.xlsx"');
            header('Cache-Control: max-age=0');
            
            $objWriter->save('php://output');
    
            exit;
        }else{
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(['action' => 'index']);
        }
     //   $this->set(compact('measurementTypeValues'));
        
    }
    public function measurementTypeValueExport(){
        $user = $this->Auth->user();
        $user_role_id = $user['user_role_id'];
        $access = Configure::read('export_menu_access');
        $condition = array();
        if (in_array($user_role_id, $access)) {
            $condition['MeasurementTypeValues.status ='] = 0;
            $measurementTypeValues = $this->MeasurementTypeValues->find()->contain(['MeasurementType','BusinessUnits'])->where($condition)->order(['MeasurementTypeValues.id'=> 'ASC'])->hydrate(false)->toArray();
//            pr($measurementTypeValues);
//            die();
        }else{
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(['action' => 'index']);
        }
        $this->set(compact('measurementTypeValues'));
        
    }

    /**
     * View method
     *
     * @param string|null $id Measurement Type Value id.
     * @return \Cake\Http\Response|void
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $measurementTypeValue = $this->MeasurementTypeValues->get($id, [
            'contain' => ['MeasurementType']
        ]);

        $this->set('measurementTypeValue', $measurementTypeValue);
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $user = $this->request->session()->read('Auth.User');
        $measurementTypeValue = $this->MeasurementTypeValues->newEntity();
        if ($this->request->is('post')) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
            }
            $measurementTypeValue = $this->MeasurementTypeValues->patchEntity($measurementTypeValue, $this->request->getData());
            $measurementTypeValue->created_by = $user['id'];
            $measurementTypeValue->organization = ($user['business_unit']) ? $user['business_unit'] : "";
          /*  if($user['user_role_id'] != 5)
            {
                $measurementTypeValue->organization = ($user['business_unit']) ? $user['business_unit'] : "";
            }
            else
            {
                $measurementTypeValue->organization = $this->request->data['organization']; 
            } */
            if ($this->MeasurementTypeValues->save($measurementTypeValue)) {
                $this->Flash->success(__('The measurement type unit has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The measurement type unit could not be saved. Please, try again.'));
        }
        $measurementTypes = $this->MeasurementTypeValues->MeasurementType->find('list',['keyField' => 'id','valueField'=>'measurement_type_name'])->where(['organization' => $user['business_unit']])->where(['status =' => 0 ])->order(['MeasurementType.measurement_type_name' => 'asc']);
        $this->set(compact('measurementTypeValue', 'measurementTypes','user'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Measurement Type Value id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $user = $this->request->session()->read('Auth.User');
        $measurementTypeValue = $this->MeasurementTypeValues->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
            }
            $measurementTypeValue = $this->MeasurementTypeValues->patchEntity($measurementTypeValue, $this->request->getData());
            $measurementTypeValue->modified_by = $user['id'];
            $organization  = ($user['business_unit']) ? $user['business_unit'] : "";
           /* if($user['user_role_id'] != 5)
            {
                $organization  = ($user['business_unit']) ? $user['business_unit'] : "";
            }
            else
            {
                $organization  = $this->request->data['organization']; 
            } */
            $measurementTypeValue->organization  = $organization;
            if ($this->MeasurementTypeValues->save($measurementTypeValue)) {
                $this->Flash->success(__('The measurement type unit has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The measurement type unit could not be saved. Please, try again.'));
        }
        $measurementTypes = $this->MeasurementTypeValues->MeasurementType->find('list',['keyField' => 'id','valueField'=>'measurement_type_name'])->where(['organization' => $measurementTypeValue->organization, 'status =' => 0])->order(['MeasurementType.measurement_type_name' => 'asc']);
        $this->set(compact('measurementTypeValue', 'measurementTypes','user'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Measurement Type Value id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        if($this->view_only == 2){
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
        }
        $user = $this->request->session()->read('Auth.User');
        $measurementTypeValue = $this->MeasurementTypeValues->get($id);
        $measurementTypeValue->modified_by = $user['id'];
        $data['status'] = 2;
        $data['measurement_unit'] = $measurementTypeValue->measurement_unit;
        $measurement_type_value = $this->MeasurementTypeValues->patchEntity($measurementTypeValue, $data);
        
        if ($this->MeasurementTypeValues->save($measurement_type_value)) {
            $this->Flash->success(__('The measurement type unit has been deleted.'));
        } else {
            $this->Flash->error(__('The measurement type unit could not be deleted. Please, try again.'));
        }
        return $this->redirect(['action' => 'index']);
    }
    
    public function ajaxGetType() {
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        if (!empty($_POST['id'])) {
            $this->loadModel('MeasurementType');
            $measurement_type = $this->MeasurementType->find('all', ['conditions' => ['MeasurementType.organization' => $_POST['id'], 'MeasurementType.status =' => 0]]);
            $measurement_types = $measurement_type->hydrate(false)->toArray();
            $html = "";
            foreach($measurement_types as $vals)
            {
                $html .= '<option value="'.$vals['id'].'">'.$vals['measurement_type_name'].'</option>';
            }
            echo $html;
            die;
        }
    }
    public function authorizeCheck()
    {
        $user_access = Configure::read('measurement_type_values_access');
        $userdetails = $this->request->session()->read('Auth.User');
        if (!in_array($userdetails['user_role_id'], $user_access)) {
            //$this->redirect(['controller'=>'dashboard','action' => 'index']);
            $this->redirect(['controller'=>'NewsAnnouncements','action' => 'index']);
        }
    }
    public function history($id = null,$historyid = null)
    {
        if(empty($id)){
            return $this->redirect(['controller' => 'MeasurementTypeValues', 'action' => 'index']);
        }
        
        $measurement_type_values = $this->MeasurementTypeValues->get($id, [
            'contain' => []
        ]);
        
        $this->loadModel('MeasurementTypeValuesHistory');
        $measurement_type_values_history_list = $this->MeasurementTypeValuesHistory->find()->contain([])->where(['measurement_type_value_id' => $id])->order(['id' => 'DESC'])->hydrate(false)->toArray();
        $nextHistory = $this->MeasurementTypeValuesHistory->find()->select(['Id'=>'id','Created'=>'created','Modified'=>'modified'])->where(['id !='=>$historyid, 'id >=' => $historyid,'measurement_type_value_id' => $id])->limit(1)->order(['id' => 'ASC'])->hydrate(false)->toArray();
        
        $compare_result = array();
        if($historyid){
            if(!empty($nextHistory)){
                $historyIdNext = $nextHistory[0]['Id'];
                $current_data_compare = $this->MeasurementTypeValuesHistory->get($historyIdNext, ['contain' => []])->toArray();
                $history_data_compare = $this->MeasurementTypeValuesHistory->get($historyid, ['contain' => []])->toArray();
                $measurement_type_values_history = $this->MeasurementTypeValuesHistory->get($historyid, ['contain' => []])->toArray();
                $compare_result = array_diff_assoc($history_data_compare,$current_data_compare);
                $measurement_type = $this->MeasurementTypeValuesHistory->get($historyIdNext, ['contain' => []]);
            }
        }

        $this->loadModel('Users');
        $allUsers = $this->Users->find('list', ['keyField' => 'id','valueField'=> function($row) { return $row['first_name'] . ' ' . $row['last_name'];}])->hydrate(false)->toArray();

        $bu_abbr = array();
        $this->loadModel('BusinessUnits');
        $bu_abbr = $this->BusinessUnits->find('list',['keyField' => 'id','valueField'=>'name'])->where(['BusinessUnits.status'=>0]);          
        $bu_abbr = $bu_abbr->toArray(); 
            
        $this->set(compact('measurement_type_values','historyid','compare_result','measurement_type_values_history','allUsers','measurement_type_values_history_list', 'bu_abbr'));
    }

    // public function import_new()
    // {	
    //     $user = $this->Auth->user();
    //     $user_role_id = $user['user_role_id'];
    //     $access = Configure::read('import_menu_access');
    //     if (!in_array($user_role_id, $access)) {
    //         $this->Flash->error(__(Configure::read('email.token_empty')));
    //         return $this->redirect(['action' => 'index']);
    //     }
    //     $current_user_id = $this->Auth->user('id');
    //   //  print_r($business_unit_id); die();
    //     $business_unit_id = $this->Auth->user("business_unit");
    //   //  print_r($business_unit_id); die();
	// 	$import_folder = 'measurement_type_value';
	// 	$Data_to_insert = [];
	// 	$Data_to_update = [];
	// 	$sheetData = [];
	// 	$head_data = [];
	// 	$error = 0;
	// 	$success = 0;
	// 	if ($this->request->is('post')) {
			 
	// 		$connection = ConnectionManager::get('default');
	// 		try{
	// 			$posted_data = $this->request->data();
	// 			if(!empty($posted_data)){
                     
	// 				if(!in_array($posted_data['file_name']['type'],array('text/csv','application/vnd.ms-excel','application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'))){ /** Checking for valid file extention */
    //                 	throw new Exception("Please upload valid csv,xlsx,xls file to proceed"); 
    //             	}else{
	// 					$filename = $posted_data['file_name']['name'];
	// 					if($filename == ''){ 
	// 						throw new Exception("Please choose file.");
	// 					}
	// 					$tempname = $posted_data['file_name']['tmp_name'];
    //                     $file_data = $this->importFile($filename,$tempname,$import_folder);
                        
						  
	// 					if(!empty($file_data)){ /** checking if file data and file path exist */
	// 						$sheetData = (isset($file_data['sheetData']))?$file_data['sheetData']:[];
							 
	// 						$head_data = (!empty($sheetData))?array_shift($sheetData):[];
	// 						$headCount = (!empty($head_data))?count($head_data):0; 
							  						 
	// 						if(!empty($sheetData)){ /** Checking if uploaded sheet empty */
								 
    //                            // echo $headCount; die;
	// 							if($headCount!=2){
	// 								throw new Exception("Invalid file template");
	// 							}else{
									 
    //                                 $this->loadModel('MeasurementType');
    //                                 $measurement_type = $this->MeasurementType->find('all')->select(['id','measurement_type_name'=>'lower(measurement_type_name)'])->where(['MeasurementType.organization' => $business_unit_id, 'MeasurementType.status' => 0])->hydrate(false)->toArray();  
									
									
									
	// 								foreach($sheetData as $k=>$v){
										 
	// 									if( 
	// 										empty(trim($v[0])) && 
	// 										empty(trim($v[1])) 
										 
	// 									){
	// 										unset($sheetData[$k]);
	// 										continue;//skip the row if all columns are empty
	// 									}

	// 									$err = '';
	// 									$id = null;
	// 									$mtype_name = (isset($v[0]) && trim($v[0])!='')?strtolower(trim($v[0])):null;
	// 									$mtype_value = (isset($v[1]) && trim($v[1])!='')?trim($v[1]):null;
										

																				 
	// 									/** Validating Data */										
										
	// 									$err .= (is_null($mtype_name))?'Measurement Type is required, ':'';
	// 									$err .= (is_null($mtype_value))?'Measurement Type Unit is required, ':'';
										
                                        
    //                                     $err .= $this->str_len('Measurement Type',$mtype_name,255);
    //                                     $err .= $this->str_len('Measurement Type Unit',$mtype_value,255);
                                        


	// 									if(!is_null($id)){
	// 										$checkDuplicate = $this->searchArray($sheetData,[0=>$id]);
	// 										$err .= (count($checkDuplicate)>1)?'Duplicate ID in sheet, ':''; 
    //                                     }
    //                                     if(is_null($id))
    //                                     {
    //                                     $checkDuplicateData = $this->searchArray($sheetData,[1=>$mtype_name,2=>$mtype_value]);
    //                                     $err .= (count($checkDuplicateData)>1)?'Duplicate Row Data in sheet, ':''; 
	// 									}
                                         
    //                                     $checkMeasurementType = $this->searchArray($measurement_type,['measurement_type_name'=>$mtype_name]);
                                         
    //                                     $err .= (count($checkMeasurementType)==0)?'Invalid Measurement Type, ':'';	
                                        
                                       
	// 									if(trim($err)!=''){ $error++; $err = rtrim($err,', ');}
	// 									$sheetData[$k]['errors'] = $err;
	// 									/** //Validating Data */

																 
	// 									$measurement_type_id = (!empty($checkMeasurementType))?$checkMeasurementType[0]['id']:0;


    //                                     $check_rec = $this->MeasurementTypeValues->find('all')
    //                                     ->where(['measurement_unit' => $mtype_value,
    //                                     'measurement_type_id' => $measurement_type_id])->first();

	// 									/** Setting data array  */ 
	// 									if(empty($check_rec)){
	// 										$Data_to_insert[] = [
	// 											'measurement_type_id' => $measurement_type_id,
	// 											'measurement_unit' => $mtype_value,
	// 											'organization' => $business_unit_id,
	// 											'created_by'=> $current_user_id,
    //                                             'status' => 0, 
	// 										];	
											 										
	// 									}else{
	// 										$Data_to_update[] = [
	// 											'id' => $check_rec->id,
	// 											'measurement_type_id' => $measurement_type_id,
	// 											'measurement_unit' => $mtype_value,
	// 											'status' => 0,
    //                                             'organization' => $business_unit_id,
	// 											'modified_by'=> $current_user_id
	// 										];
											 
	// 									}

	// 									/** //Setting data array  */


	// 								}
	// 								if($error==0){
										 
	// 									$connection->begin();			
										
	// 									/** Adding Import Log  */
	// 									$logData = [
	// 										'sheet_name'=>$filename,
	// 										'file_name'=>$file_data['filename'],
	// 										'import_module'=>$import_folder,
	// 										'created_by'=>$current_user_id,
	// 										'created_at'=>date('Y-m-d H:i:s'),
	// 									];
	// 									$this->loadModel('ImportLogs');
	// 									$log_entity =  $this->ImportLogs->newEntity();
    //                                     $log_patched = $this->ImportLogs->patchEntity($log_entity, $logData);                                         										 
    //                                     $log_result = $this->ImportLogs->save($log_patched);                                       
	// 									/** //Adding Import Log  */
                                        
	// 									if($log_result){
                                            
    //                                         $import_log_id = $log_result->id;
	// 										$Data_to_insert = array_map(function($arr) use ($import_log_id){return $arr + ['import_log_id' => $import_log_id];}, $Data_to_insert);
	// 										$Data_to_update = array_map(function($arr) use ($import_log_id){return $arr + ['import_log_id' => $import_log_id];}, $Data_to_update);
	// 										// print_r($Data_to_insert); die();
    //                                         /** Soft Delete currently active records */
    //                                         $stmt = $connection->execute(
    //                                             'UPDATE measurement_type_values SET
    //                                                 prev_status= status,
    //                                                 modified_by = ' . $current_user_id . ',
    //                                                 deleted_by_import_id = ' . $import_log_id . ',
    //                                                 modified = "' . date('Y-m-d H:i:s') . '",
    //                                                 status = 2
    //                                                 where status != 2'
    //                                         );
	// 										/** Adding new records */
	// 										if(!empty($Data_to_insert)){
	// 											$entity =  $this->MeasurementTypeValues->newEntities($Data_to_insert);												  
    //                                             $result = $this->MeasurementTypeValues->saveMany($entity);                                                
	// 										}
	// 										/** //Adding new records */


    //                                         /** //Soft Delete currently active records */


	// 										foreach($Data_to_update as $kk=>$vv){
    //                                             /** Check and insert if first entry not exist in history */ 
    //                                             $this->History->check_previous_history('MeasurementTypeValues','id',$vv['id'],'MeasurementTypeValuesHistory','measurement_type_value_id',$vv['id']);
    //                                             /** Check and insert if first entry not exist in history */

	// 											/** Saving single product */
	// 											$entity =  $this->MeasurementTypeValues->find('all')->where(['id'=>$vv['id']])->first();
    //                                             $patched = $this->MeasurementTypeValues->patchEntity($entity, $vv); 
    //                                             $result = $this->MeasurementTypeValues->save($patched);                                                                                                 
	// 											/** //Saving single product */
    //                                         }
                                            
    //                                         //exit;
											 
											 
	// 										/** Moving file to folder */
	// 										$path = WWW_ROOT.'import-log-files/'.$import_folder.'/';
	// 										$dir = new Folder($path, true, 0777);
	// 										$uploadPath = $dir->path;
	// 										$uploadFile = $uploadPath.$file_data['filename'];
	// 										rename($file_data['filepath'],$uploadFile);
    //                                         /** //Moving file to folder */
                                            
	// 										$connection->commit();
	// 										$success = 1;
	// 										$msg =  'Data Imported Successfully';
	// 										$this->Flash->success(__($msg));
											 
	// 									}else{
	// 										$msg =  'Unable to insert data! please contact administrator';
	// 										$this->Flash->error(__($msg));
	// 									}
										 						
										 
	// 								}else{
	// 									$msg =  'Error!!! Kindly re-verify the sheet data. There is error in '.$error.' row(s) of the imported sheet';
	// 									$this->Flash->error(__($msg));
	// 								}
									  
	// 							}
	// 						}else{
	// 							throw new Exception("Uploaded file is empty"); 
	// 						}
							 

	// 					}else{
	// 					  throw new Exception("Uploaded file is empty");	
	// 					}
						 
	// 				}
	// 			}else{
	// 				throw new Exception("Please upload a file to proceed"); 
	// 			} 
				
	// 		}catch(\Exception $e){
	// 			$connection->rollback();
	// 			$message = $e->getMessage();
	// 			$this->Flash->error(__($message));
	// 		}catch (\PDOException $e) {
	// 			$connection->rollback();
	// 			$message = $e->getMessage();
	// 			$this->Flash->error(__($message));
	// 		}
			  
	// 	}
    //     $this->loadModel('ImportLogs');
    //     $history = $this->ImportLogs->find('all')->where(['import_module'=>$import_folder])->order(['created_at'=>'desc'])->hydrate(false)->toArray();
	// 	$this->set(compact('sheetData','head_data','error','success','history'));

    // }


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
      //  print_r($business_unit_id); die();
        $business_unit_id = $this->Auth->user("business_unit");
      //  print_r($business_unit_id); die();
		$import_folder = 'measurement_type_value';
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
								 
								if($headCount!=3){
									throw new Exception("Invalid file template");
								}else{
									 
                                    $this->loadModel('MeasurementType');
                                    $measurement_type = $this->MeasurementType->find('all')->select(['id','measurement_type_name'=>'lower(measurement_type_name)'])->where(['MeasurementType.organization' => $business_unit_id, 'MeasurementType.status' => 0])->hydrate(false)->toArray();  
									
									
									
									foreach($sheetData as $k=>$v){
										 
										if( 
											empty(trim($v[0])) && 
											empty(trim($v[1])) && 
											empty(trim($v[2])) 
										 
										){
											unset($sheetData[$k]);
											continue;//skip the row if all columns are empty
										}

										$err = '';
										$id = (isset($v[0]) && trim($v[0])!='')?trim($v[0]):null;
										$mtype_name = (isset($v[1]) && trim($v[1])!='')?strtolower(trim($v[1])):null;
										$mtype_value = (isset($v[2]) && trim($v[2])!='')?trim($v[2]):null;
										

																				 
										/** Validating Data */										
										
										$err .= (is_null($mtype_name))?'Measurement Type is required, ':'';
										$err .= (is_null($mtype_value))?'Measurement Type Unit is required, ':'';
										
                                        
                                        $err .= $this->str_len('Measurement Type',$mtype_name,255);
                                        $err .= $this->str_len('Measurement Type Unit',$mtype_value,255);
                                        


										if(!is_null($id)){
											$checkDuplicate = $this->searchArray($sheetData,[0=>$id]);
											$err .= (count($checkDuplicate)>1)?'Duplicate ID in sheet, ':''; 
                                        }
                                        if(is_null($id))
                                        {
                                        $checkDuplicateData = $this->searchArray($sheetData,[1=>$mtype_name,2=>$mtype_value]);
                                        $err .= (count($checkDuplicateData)>1)?'Duplicate Row Data in sheet, ':''; 
										}
                                         
                                        $checkMeasurementType = $this->searchArray($measurement_type,['measurement_type_name'=>$mtype_name]);
                                         
                                        $err .= (count($checkMeasurementType)==0)?'Invalid Measurement Type, ':'';	
                                        
                                       
                                        if(!is_null($id)){
                                            $check_measurementvalue_by_id = $this->MeasurementTypeValues->find('all')->select(['id'])->where(['id'=>$id])->hydrate(false)->toArray();  
                                            $err .= (empty($check_measurementvalue_by_id))?'Invalid ID, ':'';
                                           
                                        }
                                        
                                        
                                        

										if(trim($err)!=''){ $error++; $err = rtrim($err,', ');}
										$sheetData[$k]['errors'] = $err;
										/** //Validating Data */

																 
										$measurement_type_id = (!empty($checkMeasurementType))?$checkMeasurementType[0]['id']:0;


										/** Setting data array  */ 
										if(is_null($id)){
											$Data_to_insert[] = [
												'measurement_type_id' => $measurement_type_id,
												'measurement_unit' => $mtype_value,
												'organization' => $business_unit_id,
												'created_by'=> $current_user_id 
											];	
											 										
										}else{
											$Data_to_update[] = [
												'id' => $id,
												'measurement_type_id' => $measurement_type_id,
												'measurement_unit' => $mtype_value,
												'organization' => $business_unit_id,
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
											'created_at'=>date('Y-m-d H:i:s'),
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
											// print_r($Data_to_insert); die();
											/** Adding new records */
											if(!empty($Data_to_insert)){
												$entity =  $this->MeasurementTypeValues->newEntities($Data_to_insert);												  
                                                $result = $this->MeasurementTypeValues->saveMany($entity);                                                
											}
											/** //Adding new records */

											foreach($Data_to_update as $kk=>$vv){
                                                /** Check and insert if first entry not exist in history */ 
                                                $this->History->check_previous_history('MeasurementTypeValues','id',$vv['id'],'MeasurementTypeValuesHistory','measurement_type_value_id',$vv['id']);
                                                /** Check and insert if first entry not exist in history */

												/** Saving single product */
												$entity =  $this->MeasurementTypeValues->find('all')->where(['id'=>$vv['id']])->first();
                                                $patched = $this->MeasurementTypeValues->patchEntity($entity, $vv); 
                                                $result = $this->MeasurementTypeValues->save($patched);                                                                                                 
												/** //Saving single product */
                                            }
                                            
                                            //exit;
											 
											 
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

    
function rollBackSingleRecordNew($h_id, $recordUpdated, $ImportLogId, $type)
{
    if($this->view_only == 2){ //For Ajax
        $refer_url = $this->referer('/', true); 
        return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url)); 
    }

    $current_user_id = $this->Auth->user('id');
    $this->loadModel('MeasurementTypeValuesHistory');
    $current_record = $this->MeasurementTypeValuesHistory->find('all')->where(['id' => $h_id])->first();
    // echo '<pre>';
    // print_r($current_record);
    if ($type !== 'new_insert') {
        $data = [
            'measurement_type_id' => $current_record->measurement_type_id,
            'measurement_unit' => $current_record->measurement_unit,
            'organization' => $current_record->organization,
            'status' => $current_record->prev_status,
            'modified_by'=> $current_user_id,
            'modified'=> date('Y-m-d H:i:s'),
            'import_log_id'=> null 
        ];

    } else {
        $data = [
            'status' => 2,
            'measurement_unit' => $current_record->measurement_unit,
            'modified_by' => $current_user_id,
            'modified' => date('Y-m-d H:i:s'),
            'import_log_id' => null,
        ];
    }

    //print_r($data);
    $mainDBrecord = $this->MeasurementTypeValues->find('all')->where(['id' => $current_record->measurement_type_value_id])->first();
    if ($mainDBrecord) {
        $patched = $this->MeasurementTypeValues->patchEntity($mainDBrecord, $data);
        // print_r($patched);
        $result = $this->MeasurementTypeValues->save($patched);
        if ($result) {

            $recordUpdated++;
        }
    }
    return $recordUpdated;

}

// function rollBackSheet($ImportLogId)
// {
//     $current_user_id = $this->Auth->user('id');
//     $this->loadModel('MeasurementTypeValuesHistory');
//     $this->loadModel('ImportLogs');

//     $current_user_id = $this->Auth->user('id');

//     $result = $this->ImportLogs->find()->update()->set([
//         'is_rolled_back' => 1,
//         'rolled_back_by' => $current_user_id,
//         'rolled_back_at' => date('Y-m-d H:i:s'),
//     ])->where([
//         'id' => $ImportLogId,
//     ])->execute();
//     $result1 = $this->ImportLogs->find()->update()->set([
//         'is_rolled_back' => 2,
//         'rolled_back_by' => $current_user_id,
//         'rolled_back_at' => date('Y-m-d H:i:s'),
//         'comments' => 'rollbacked because the previous imports were rollbacked first',
//     ])->where(['is_rolled_back IS NULL', 'import_module' => 'process_type',
//         'id >' => $ImportLogId,
//     ])->execute();

//     $connection = ConnectionManager::get('default');
//     /** delete import data done after this import*/
//     $order_data = $this->MeasurementTypeValues->find('all')
//         ->where(['import_log_id >' => $ImportLogId, 'status' => 0])->hydrate(false)->toArray();

//     if (!empty($order_data)) {
//         $ss = 'UPDATE measurement_type_values_history SET
//                     modified_by = ' . $current_user_id . ',
//                     comments = "deleted because previous import was rollbacked first",
//                     import_log_id = NULL,
//                     deleted_by_import_id = NULL,
//                     modified = "' . date('Y-m-d H:i:s') . '",
//                     status = 2
//                     where import_log_id > ' . $ImportLogId . '
//                     AND status = 0';
//         $stmt = $connection->execute($ss);
//     }
//     /** // delete import data done after this import */
//     $newArray = array();
//     $history_data = $this->MeasurementTypeValuesHistory->find('all')
//         ->where(['import_log_id' => $ImportLogId, 'status' => 0])->hydrate(false)->toArray();

//     $history_data_deleted = $this->MeasurementTypeValuesHistory->find('all')
//         ->select(['id'])
//         ->where(['deleted_by_import_id' => $ImportLogId, 'status' => 2])->hydrate(false)->toArray();
//     $aa = array_merge($history_data, $history_data_deleted);


//     if (!empty($aa)) {

//         try {
//             $recordUpdated = 0;
//             foreach ($aa as $k => $v) {
//                 $h_id = $v['id'];
//                 $type = (isset($v['measurement_type_value_id'])) ? 'new_insert' : 'existing';
//                 if (isset($v['measurement_type_value_id']) && in_array($v['measurement_type_value_id'], $newArray)) {
//                     continue;
//                 }
//                 $recordUpdated = $this->rollBackSingleRecordNew($h_id, $recordUpdated, $ImportLogId, $type);
//                 if (isset($v['measurement_type_value_id'])) {
//                     array_push($newArray, $v['measurement_type_value_id']);
//                 }

//             }   
//             //die;
//             if (count($aa) == $recordUpdated) {
//                 $connection->commit();
//                 $this->Flash->success(__('Success!!! Selected data has been rolled back to previous version'));
//             } else {
//                 $this->Flash->error("Unable to rollback data");
//             }

//         } catch (\Exception $e) {
//             $connection->rollback();
//             $message = $e->getMessage();
//             $this->Flash->error(__($message));
//         } catch (\PDOException $e) {
//             $connection->rollback();
//             $message = $e->getMessage();
//             $this->Flash->error(__($message));
//         }
//     } else {
//         $this->Flash->error(__('No record found for imported sheet'));
//     }

//     return $this->redirect(['action' => 'importHistory']);

// }

    function rollBackSheet($ImportLogId){
        if($this->view_only == 2){ //For Ajax
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url)); 
        }
        $current_user_id = $this->Auth->user('id'); 
        $this->loadModel('MeasurementTypeValuesHistory');
        $history_data = $this->MeasurementTypeValuesHistory->find('all')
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

    function importHistory(){}

    function viewImportHistory($ImportLogId){
         
        $this->loadModel('MeasurementTypeValuesHistory');
     $history_data = $this->MeasurementTypeValuesHistory->find('all')
                        ->select([
                            'MeasurementTypeValuesHistory.measurement_unit',
                            'MeasurementTypeValuesHistory.id',
                            'MeasurementTypeValuesHistory.organization',
                            'MeasurementTypeValuesHistory.measurement_type_value_id',

                            'measurement_type_name'=>"(select measurement_type_history.measurement_type_name from measurement_type_history where measurement_type_history.measurement_type_id = MeasurementTypeValuesHistory.measurement_type_id group by measurement_type_history.measurement_type_name limit 1)", 

                            'new_records'=>"(select count(id) from measurement_type_values_history where measurement_type_value_id = MeasurementTypeValuesHistory.measurement_type_value_id and id > MeasurementTypeValuesHistory.id)"
                            ])                         
                        ->where(['MeasurementTypeValuesHistory.import_log_id'=>$ImportLogId]);//->hydrate(false)->toArray();
                    //    print_r($history_data); exit();
 
        if ($this->request->is('post')) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
                die;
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

    function rollBackSingleRecord($h_id,$recordUpdated){
        $current_user_id = $this->Auth->user('id');
        $this->loadModel('MeasurementTypeValuesHistory');
        if($this->view_only == 2){ //For Ajax
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url)); 
        }
        $current_record = $this->MeasurementTypeValuesHistory->find('all')->where(['id'=>$h_id])->first(); 
                        $last_record = $this->MeasurementTypeValuesHistory->find('all')->where(['id <'=>$h_id,'measurement_type_value_id'=>$current_record->measurement_type_value_id])->order(['id'=>'desc'])->first(); 
                        if($last_record){
                            $data = [                                
                                'measurement_type_id' => $last_record->measurement_type_id,
                                'measurement_unit' => $last_record->measurement_unit,
                                'organization' => $last_record->organization,
                                'status' => $last_record->status,
                                'modified_by'=> $current_user_id,
                                'modified'=> date('Y-m-d H:i:s'),
                                'import_log_id'=> null 
                            ];
                        }else{  
                            $data = [
                                'measurement_unit'=>$current_record->measurement_unit,
                                'status' => 2,
                                'modified_by'=>$current_user_id,
                                'modified'=>date('Y-m-d H:i:s'),
                                'import_log_id'=> null
                            ] ;                          
                        }
                     
                        $mainDBrecord = $this->MeasurementTypeValues->find('all')->where(['id'=>$current_record->measurement_type_value_id])->first();
                         
                        if($mainDBrecord){
                            $patched = $this->MeasurementTypeValues->patchEntity($mainDBrecord, $data);                             
                            $result = $this->MeasurementTypeValues->save($patched);
                            if($result){                                 
                                $recordUpdated++;
                            }
                        }
                        return $recordUpdated; 
    } 

    function sampleFile(){
        $header_data = [
            'ID (Required)',
            'Measurement Types (Required)',
            'Measurement Type Unit (Required)'
        ];
        $this->export_sheet($header_data,'MeasurementTypeValueSampleTemplate');
        exit;
    }
}
