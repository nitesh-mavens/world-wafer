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
 * MeasurementType Controller
 *
 * @property \App\Model\Table\MeasurementTypeTable $MeasurementType
 *
 * @method \App\Model\Entity\MeasurementType[] paginate($object = null, array $settings = [])
 */
class MeasurementTypeController extends AppController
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
            $this->authCheckManual('measurement_type_access');   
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
            $condition = ['MeasurementType.status =' => 0];
        }
        else
        {
           $condition = ['MeasurementType.organization' => $user['business_unit'],'MeasurementType.status =' => 0];
        }
        $this->paginate = [
            'maxLimit' => Configure::read('listing_rows'),
            'limit' => Configure::read('listing_rows'),
            'contain' => ['BusinessUnits'],
            'conditions' => $condition,
            'order' => ['MeasurementType.measurement_type_name' => 'ASC']
        ];
        $measurementType = $this->paginate($this->MeasurementType);
        $this->loadModel('MeasurementTypeHistory');
        $history_data = $this->MeasurementTypeHistory->find('list',['keyField' => 'id','valueField'=>'measurement_type_id'])->select('measurement_type_id')->hydrate(false)->toArray();
        $measurement_type_history = array();
        if(!empty($history_data)){
            $valsCount = array_count_values($history_data);
            $measurement_type_history = array_unique($history_data);
        }
        
        $this->set(compact('measurementType','user','measurement_type_history', 'valsCount'));
    }
    
    public function measurementTypeExportNew(){
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);

        $user = $this->Auth->user();
        $user_role_id = $user['user_role_id'];
        $access = Configure::read('export_menu_access');
        $condition = array();
        if (in_array($user_role_id, $access)) {
            $condition['MeasurementType.status ='] = 0;
            $measurementTypes = $this->MeasurementType->find()->contain(['BusinessUnits'])->where($condition)->order(['MeasurementType.id'=> 'ASC'])->hydrate(false)->toArray();
//            pr($measurementTypes);
//            die();
            /* To export Excel */
            $excel2 = new Spreadsheet();
            $excel2->getActiveSheet()->getStyle("A1:k1")->getFont()->setBold(true);
        
            $excel2->getActiveSheet()->getColumnDimension('A')->setWidth(10);
            $excel2->getActiveSheet()->getColumnDimension('B')->setWidth(40);
            
            $worksheet = $excel2->setActiveSheetIndex(0);
            
            $header = ['ID','Measurement Types'];
            //$header = ['Measurement Types'];
            $k = 0;
            for ($i = 1, $l = sizeof($header); $i <= $l; $i++) {
                $worksheet->setCellValueByColumnAndRow($i, 1, $header[$k]);
                $k++;
            }
            
            $i = 0;
            $j = 0;
     
            foreach ($measurementTypes as $k => $v) { 
                
                $worksheet->setCellValueByColumnAndRow($j + 1, ($i + 2), $v['id']);
                $worksheet->setCellValueByColumnAndRow($j + 2, ($i + 2), $v['measurement_type_name']);
                $i++;
            }
       
            $objWriter = IOFactory::createWriter($excel2, 'Xlsx');
            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment;filename="MeasurementTypeExcel.xlsx"');
            header('Cache-Control: max-age=0');
            
            $objWriter->save('php://output');
    
            exit;
        }else{
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(['action' => 'index']);
        }
       // $this->set(compact('measurementTypes'));
        
    }
    public function measurementTypeExport(){
        $user = $this->Auth->user();
        $user_role_id = $user['user_role_id'];
        $access = Configure::read('export_menu_access');
        $condition = array();
        if (in_array($user_role_id, $access)) {
            $condition['MeasurementType.status ='] = 0;
            $measurementTypes = $this->MeasurementType->find()->contain(['BusinessUnits'])->where($condition)->order(['MeasurementType.id'=> 'ASC'])->hydrate(false)->toArray();
//            pr($measurementTypes);
//            die();
        }else{
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(['action' => 'index']);
        }
        $this->set(compact('measurementTypes'));
        
    }
    
    /**
     * View method
     *
     * @param string|null $id Measurement Type id.
     * @return \Cake\Http\Response|void
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $measurementType = $this->MeasurementType->get($id, [
            'contain' => ['MeasurementTypeValues']
        ]);

        $this->set('measurementType', $measurementType);
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {

        $user = $this->request->session()->read('Auth.User');
        $userid = $user['id'];
        $measurementType = $this->MeasurementType->newEntity();
        if ($this->request->is('post')) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
            }
            $user = $this->Auth->user();
            $measurementType = $this->MeasurementType->patchEntity($measurementType, $this->request->getData());
            $measurementType->created_by = $userid;
         /*   if($user['user_role_id'] != 5)
            {
                $measurementType->organization = ($user['business_unit']) ? $user['business_unit'] : "";
            }
            else
            {
                $measurementType->organization = $this->request->data['organization']; 
            } */
            $measurementType->organization = ($user['business_unit']) ? $user['business_unit'] : "";
            if ($this->MeasurementType->save($measurementType)) {
                $this->Flash->success(__('The measurement type has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The measurement type could not be saved. Please, try again.'));
        }
        $this->set(compact('measurementType','user'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Measurement Type id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
       $user = $this->request->session()->read('Auth.User');
       
        $measurementType = $this->MeasurementType->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
            }
            $current_user = $this->request->session()->read('Auth.User');
            $userid = $current_user['id'];
            $measurementType = $this->MeasurementType->patchEntity($measurementType, $this->request->getData());
            $measurementType->modified_by = $userid;
            if($user['user_role_id'] != 5)
            {
                $measurementType->organization = ($user['business_unit']) ? $user['business_unit'] : "";
            }
            else
            {
                $measurementType->organization = ($user['business_unit']) ? $user['business_unit'] : "";
                //$measurementType->organization = $this->request->data['organization']; 
            }
            if ($this->MeasurementType->save($measurementType)) {
                $this->Flash->success(__('The measurement type has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The measurement type could not be saved. Please, try again.'));
        }
        $this->set(compact('measurementType','user'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Measurement Type id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $user = $this->request->session()->read('Auth.User');
        $this->request->allowMethod(['post', 'delete']);
        if($this->view_only == 2){
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
        }
        $measurementType = $this->MeasurementType->get($id);
        $measurementType->modified_by = $user['id'];
        $data['status'] = 2;
        $measurement_type = $this->MeasurementType->patchEntity($measurementType, $data);
        if ($this->MeasurementType->save($measurement_type)) {
            $this->Flash->success(__('The measurement type has been deleted.'));
        } else {
            $this->Flash->error(__('The measurement type could not be deleted. Please, try again.'));
        }
        return $this->redirect(['action' => 'index']);
    }

    public function authorizeCheck()
    {
        $user_access = Configure::read('measurement_type_access');
        $userdetails = $this->request->session()->read('Auth.User');
        if (!in_array($userdetails['user_role_id'], $user_access)) {
        //$this->redirect(['controller'=>'dashboard','action' => 'index']);
        $this->redirect(['controller'=>'NewsAnnouncements','action' => 'index']);   
    }
    }
    public function history($id = null,$historyid = null)
    {
        if(empty($id)){
            return $this->redirect(['controller' => 'MeasurementType', 'action' => 'index']);
        }
        
        $measurement_type = $this->MeasurementType->get($id, [
            'contain' => []
        ]);
        
        $this->loadModel('MeasurementTypeHistory');
        $measurement_type_history_list = $this->MeasurementTypeHistory->find()->contain([])->where(['measurement_type_id' => $id])->order(['id' => 'DESC'])->hydrate(false)->toArray();
        $nextHistory = $this->MeasurementTypeHistory->find()->select(['Id'=>'id','Created'=>'created','Modified'=>'modified'])->where(['id !='=>$historyid, 'id >=' => $historyid,'measurement_type_id' => $id])->limit(1)->order(['id' => 'ASC'])->hydrate(false)->toArray();
        
        $compare_result = array();
        if($historyid){
            if(!empty($nextHistory)){
                $historyIdNext = $nextHistory[0]['Id'];
                $current_data_compare = $this->MeasurementTypeHistory->get($historyIdNext, ['contain' => []])->toArray();
                $history_data_compare = $this->MeasurementTypeHistory->get($historyid, ['contain' => []])->toArray();
                $measurement_type_history = $this->MeasurementTypeHistory->get($historyid, ['contain' => []])->toArray();
                $compare_result = array_diff_assoc($history_data_compare,$current_data_compare);
                $measurement_type = $this->MeasurementTypeHistory->get($historyIdNext, ['contain' => []]);
            }
        }
        
        $this->loadModel('Users');
        $allUsers = $this->Users->find('list', ['keyField' => 'id','valueField'=> function($row) { return $row['first_name'] . ' ' . $row['last_name'];}])->hydrate(false)->toArray();

        $bu_abbr = array();
        $this->loadModel('BusinessUnits');
        $bu_abbr = $this->BusinessUnits->find('list',['keyField' => 'id','valueField'=>'name'])->where(['BusinessUnits.status'=>0]);          
        $bu_abbr = $bu_abbr->toArray(); 
            
        $this->set(compact('measurement_type','historyid','compare_result','measurement_type_history','allUsers','measurement_type_history_list', 'bu_abbr'));
    }


    /** Import Process */
    // public function import_GURI()
    // {	
    //     $user = $this->Auth->user();
    //     $user_role_id = $user['user_role_id'];
    //     $access = Configure::read('import_menu_access');
    //     if (!in_array($user_role_id, $access)) {
    //         $this->Flash->error(__(Configure::read('email.token_empty')));
    //         return $this->redirect(['action' => 'index']);
    //     }
	// 	$current_user_id = $this->Auth->user('id');
    //     $user_business_unit = $this->Auth->user('business_unit');
    //     $org_id = ((int)$user_business_unit>0)?$user_business_unit:null;

	// 	$import_folder = 'measurement_type';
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
								 
	// 							if($headCount!=1){
	// 								throw new Exception("Invalid file template");
	// 							}else{								
	// 								foreach($sheetData as $k=>$v){
										 
	// 									if( 
	// 										empty(trim($v[0])) 
											 
	// 									){
	// 										unset($sheetData[$k]);
	// 										continue;//skip the row if all columns are empty
	// 									}

	// 									$err = '';
	// 									$id = null;
	// 									$measurement_type = (isset($v[0]) && trim($v[0])!='')?strtolower(trim($v[0])):null;
										
										 

																				 
	// 									/** Validating Data */										
	// 									$err .= (is_null($measurement_type))?'Measurement type is required, ':''; 
										
                                        
    //                                     $err .= $this->str_len('Measurement type',$measurement_type,256);
                                         
    //                                     if(!is_null($id)){
	// 										$checkDuplicate = $this->searchArray($sheetData,[0=>$id]);
	// 										$err .= (count($checkDuplicate)>1)?'Duplicate ID in sheet, ':''; 
	// 									}

	// 									$checkDuplicate = $this->searchArray($sheetData,[1=>$measurement_type]);
	// 									$err .= (count($checkDuplicate)>1)?'Duplicate measurement type in sheet, ':''; 

										                                        	
                                        
	// 									if(trim($err)!=''){ $error++; $err = rtrim($err,', ');}
	// 									$sheetData[$k]['errors'] = $err;
	// 									/** //Validating Data */

    //                                     $chk_records = $this->MeasurementType->find('all')->select(['id'])
    //                                     ->where(['status in' => [0, 1], 'measurement_type_name' => $measurement_type])
    //                                     ->first();

	// 									if(empty($chk_records)){
	// 										$Data_to_insert[] = [
	// 											'organization'=> $org_id,
	// 											'measurement_type_name'=> $measurement_type,
	// 											'status'=> 0,
	// 											'created_by'=> $current_user_id 
	// 										];
											 										
	// 									}else{
	// 										$Data_to_update[] = [
	// 											'id' => $chk_records->id,
	// 											'organization' => $org_id,
    //                                             'status' => 0,											
	// 											'measurement_type_name' => $measurement_type,												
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
											  
	// 										$import_log_id = $log_result->id;
	// 										$Data_to_insert = array_map(function($arr) use ($import_log_id){return $arr + ['import_log_id' => $import_log_id];}, $Data_to_insert);
	// 										$Data_to_update = array_map(function($arr) use ($import_log_id){return $arr + ['import_log_id' => $import_log_id];}, $Data_to_update);

    //                                         /** Soft Delete currently active records */
    //                                         $stmt = $connection->execute(
    //                                             'UPDATE measurement_type SET
    //                                             prev_status= status,
    //                                             modified_by = ' . $current_user_id . ',
    //                                             deleted_by_import_id = ' . $import_log_id . ',
    //                                             modified = "' . date('Y-m-d H:i:s') . '",
    //                                             status = 2
    //                                             where status != 2'
    //                                         );

    //                                         /** //Soft Delete currently active records */

                                             
	// 										/** Adding new records */
	// 										if(!empty($Data_to_insert)){
    //                                             $entity =  $this->MeasurementType->newEntities($Data_to_insert);                                            											  
                                                 
    //                                             $result = $this->MeasurementType->saveMany($entity);                                                   
	// 										}
	// 										/** //Adding new records */

                                             
	// 										foreach($Data_to_update as $kk=>$vv){
    //                                             /** Check and insert if first entry not exist in history */ 
    //                                             $this->History->check_previous_history('MeasurementType','id',$vv['id'],'MeasurementTypeHistory','measurement_type_id',$vv['id']);
    //                                             /** Check and insert if first entry not exist in history */


	// 											/** Saving single product */
	// 											$entity =  $this->MeasurementType->find('all')->where(['id'=>$vv['id']])->first();
    //                                             $patched = $this->MeasurementType->patchEntity($entity, $vv);                                                  
    //                                             $result = $this->MeasurementType->save($patched);                                                                                                 
	// 											/** //Saving single product */
    //                                         }
                                             
                                            
											 
											 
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
			  
    //     }
    //     $this->loadModel('ImportLogs');
    //     $history = $this->ImportLogs->find('all')->where(['import_module'=>$import_folder])->order(['created_at'=>'desc'])->hydrate(false)->toArray();
	// 	$this->set(compact('sheetData','head_data','error','success','history'));
 
	// 	  $this->set(compact('sheetData','head_data','error','success','history'));

    // }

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
        $user_business_unit = $this->Auth->user('business_unit');
        $org_id = ((int)$user_business_unit>0)?$user_business_unit:null;

		$import_folder = 'measurement_type';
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
								 
								if($headCount!=2){
									throw new Exception("Invalid file template");
								}else{								
									foreach($sheetData as $k=>$v){
										 
										if( 
											empty(trim($v[0])) && 
											empty(trim($v[1])) 
											 
										){
											unset($sheetData[$k]);
											continue;//skip the row if all columns are empty
										}

										$err = '';
										$id = (isset($v[0]) && trim($v[0])!='')?trim($v[0]):null;
										$measurement_type = (isset($v[1]) && trim($v[1])!='')?strtolower(trim($v[1])):null;
										
										 

																				 
										/** Validating Data */										
										$err .= (is_null($measurement_type))?'Measurement type is required, ':''; 
										
                                        
                                        $err .= $this->str_len('Measurement type',$measurement_type,256);
                                         
                                        if(!is_null($id)){
											$checkDuplicate = $this->searchArray($sheetData,[0=>$id]);
											$err .= (count($checkDuplicate)>1)?'Duplicate ID in sheet, ':''; 
										}

										$checkDuplicate = $this->searchArray($sheetData,[1=>$measurement_type]);
										$err .= (count($checkDuplicate)>1)?'Duplicate measurement type in sheet, ':''; 

										                                        	
                                        
                                        $checkNameInDB = 1;
                                        if(!is_null($id)){
                                            $chk_by_id = $this->MeasurementType->find('all')->select(['id'])->where(['status in'=>[0,1],'id'=>$id])->hydrate(false)->toArray();  
                                            $err .= (empty($chk_by_id))?'Invalid ID, ':'';
                                            $checkNameInDB = (empty($chk_by_id))?0:1;
                                        }
                                        if($checkNameInDB==1){
                                            $chk_by_title = $this->MeasurementType->find('all')->select(['id'])->where(['status in'=>[0,1],'measurement_type_name'=>$measurement_type])->hydrate(false)->toArray();  
                                            if(!empty($chk_by_title)){
                                                $err .= ($chk_by_title[0]['id']!=(int)$id)?'Name already exist in DB, ':'';
                                            }                                           
                                        }
                                        
                                        

										if(trim($err)!=''){ $error++; $err = rtrim($err,', ');}
										$sheetData[$k]['errors'] = $err;
										/** //Validating Data */

										 


										/** Setting data array  */ 
										if(is_null($id)){
											$Data_to_insert[] = [
												'organization'=> $org_id,
												'measurement_type_name'=> $measurement_type,
												'status'=> 0,
												'created_by'=> $current_user_id 
											];
											 										
										}else{
											$Data_to_update[] = [
												'id' => $id,
												'organization' => $org_id,												
												'measurement_type_name' => $measurement_type,												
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
                                              
                                             
											/** Adding new records */
											if(!empty($Data_to_insert)){
                                                $entity =  $this->MeasurementType->newEntities($Data_to_insert);                                            											  
                                                 
                                                $result = $this->MeasurementType->saveMany($entity);                                                   
											}
											/** //Adding new records */

                                             
											foreach($Data_to_update as $kk=>$vv){
                                                /** Check and insert if first entry not exist in history */ 
                                                $this->History->check_previous_history('MeasurementType','id',$vv['id'],'MeasurementTypeHistory','measurement_type_id',$vv['id']);
                                                /** Check and insert if first entry not exist in history */


												/** Saving single product */
												$entity =  $this->MeasurementType->find('all')->where(['id'=>$vv['id']])->first();
                                                $patched = $this->MeasurementType->patchEntity($entity, $vv);                                                  
                                                $result = $this->MeasurementType->save($patched);                                                                                                 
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
 
		  $this->set(compact('sheetData','head_data','error','success','history'));

    }
    

    function importHistory(){}

    function viewImportHistory($ImportLogId){
        $current_user_id = $this->Auth->user('id'); 
        $this->loadModel('MeasurementTypeHistory');
        $history_data = $this->MeasurementTypeHistory->find('all')
                        ->select([
                            'MeasurementTypeHistory.id',                            
                            'MeasurementTypeHistory.measurement_type_id',                            
                            'MeasurementTypeHistory.measurement_type_name',                            
                            'new_records'=>"(select count(id) from measurement_type_history where measurement_type_id = MeasurementTypeHistory.measurement_type_id and id > MeasurementTypeHistory.id)"
                            ])                         
                        ->where(['MeasurementTypeHistory.import_log_id'=>$ImportLogId]);//->hydrate(false)->toArray();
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


function rollBackSingleRecordNew($h_id, $recordUpdated, $ImportLogId, $type){
    if($this->view_only == 2){ //For Ajax
        $refer_url = $this->referer('/', true); 
        return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url)); 
    }
    $current_user_id = $this->Auth->user('id');
    $this->loadModel('MeasurementTypeHistory');
    $current_record = $this->MeasurementTypeHistory->find('all')->where(['id' => $h_id])->first();
    if ($type !== 'new_insert') {
        $data = [
            'measurement_type_name' => $current_record->measurement_type_name,
            'organization' => $current_record->organization,                              
            'status'=> $current_record->prev_status,
            'modified_by'=> $current_user_id,
            'modified'=> date('Y-m-d H:i:s'),
            'import_log_id'=> null 
        ];

    } else {
        $data = [
            'status' => 2,
            'modified_by' => $current_user_id,
            'modified' => date('Y-m-d H:i:s'),
            'import_log_id' => null,
        ];
    }
    $mainDBrecord = $this->MeasurementType->find('all')->where(['id' => $current_record->measurement_type_id])->first();
    if ($mainDBrecord) {
        $patched = $this->MeasurementType->patchEntity($mainDBrecord, $data);
        $result = $this->MeasurementType->save($patched);
        if ($result) {

            $recordUpdated++;
        }
    }
    return $recordUpdated;

}

// function rollBackSheet($ImportLogId)
// {
//     $current_user_id = $this->Auth->user('id');
//     $this->loadModel('MeasurementTypeHistory');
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
//     $order_data = $this->MeasurementType->find('all')
//         ->where(['import_log_id >' => $ImportLogId, 'status' => 0])->hydrate(false)->toArray();

//     if (!empty($order_data)) {
//         $ss = 'UPDATE measurement_type_history SET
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
//     $history_data = $this->MeasurementTypeHistory->find('all')
//         ->where(['import_log_id' => $ImportLogId, 'status' => 0])->hydrate(false)->toArray();

//     $history_data_deleted = $this->MeasurementTypeHistory->find('all')
//         ->select(['id'])
//         ->where(['deleted_by_import_id' => $ImportLogId, 'status' => 2])->hydrate(false)->toArray();
//     $aa = array_merge($history_data, $history_data_deleted);

//     if (!empty($aa)) {

//         try {
//             $recordUpdated = 0;
//             foreach ($aa as $k => $v) {
//                 $h_id = $v['id'];
//                 $type = (isset($v['measurement_type_id'])) ? 'new_insert' : 'existing';
//                 if (isset($v['measurement_type_id']) && in_array($v['measurement_type_id'], $newArray)) {
//                     continue;
//                 }
//                 $recordUpdated = $this->rollBackSingleRecordNew($h_id, $recordUpdated, $ImportLogId, $type);
//                 if (isset($v['measurement_type_id'])) {
//                     array_push($newArray, $v['measurement_type_id']);
//                 }

//             }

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
        $current_user_id = $this->Auth->user('id'); 
        $this->loadModel('MeasurementTypeHistory');
        if($this->view_only == 2){ //For Ajax
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url)); 
        }
        $history_data = $this->MeasurementTypeHistory->find('all')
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
        $this->loadModel('MeasurementTypeHistory');
        if($this->view_only == 2){ //For Ajax
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url)); 
        }
        $current_record = $this->MeasurementTypeHistory->find('all')->where(['id'=>$h_id])->first(); 
        $last_record = $this->MeasurementTypeHistory->find('all')->where(['id <'=>$h_id,'measurement_type_id'=>$current_record->measurement_type_id])->order(['id'=>'desc'])->first(); 
            
        if($last_record){
            $data = [                      
                'measurement_type_name' => $last_record->measurement_type_name,
                'organization' => $last_record->organization,                              
                'status'=> $last_record->status,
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
        $mainDBrecord = $this->MeasurementType->find('all')->where(['id'=>$current_record->measurement_type_id])->first();
        if($mainDBrecord){
            $patched = $this->MeasurementType->patchEntity($mainDBrecord, $data);                             
                
            $result = $this->MeasurementType->save($patched);
            if($result){
                    
                $recordUpdated++;
            }
        }
        return $recordUpdated;
    }
    function sampleFile(){
        $header_data = [
            'ID (Required)',
            'Measurement Types (Required)'
        ];
        $this->export_sheet($header_data,'MeasurementTypesTemplate');
        exit;
    }
    /** //Import Process */
}
