<?php
namespace App\Controller\Admin;


use Cake\Core\Configure;
use Cake\Event\Event;
use App\Controller\AppController;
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
 * Bu Controller
 *
 *
 * @method \App\Model\Entity\BU[] paginate($object = null, array $settings = [])
 */
class BuController extends AppController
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
        'History' );
    public function beforeFilter(Event $event) {
        parent::beforeFilter($event);
        $user = $this->request->session()->read('Auth.User');        
        if(!$this->request->is('ajax')){
            $this->authCheckManual('bu_access');
        }
        /*  move to common trait
        if (!in_array($user['user_role_id'], Configure::read('bu_access'))) {
           //$this->redirect(['controller' => 'dashboard', 'action' => 'index']);
           $this->redirect(['controller'=>'NewsAnnouncements','action' => 'index']);
        }*/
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
        
        $this->loadModel('BuHistory');
        $history_data = $this->BuHistory->find('list',['keyField' => 'id','valueField'=>'bu_id'])->where(['status !=' => 2])->select('bu_id')->hydrate(false)->toArray();
        
        $bu_history = array();
        if(!empty($history_data)){
            $valsCount = array_count_values($history_data);
            $bu_history = array_unique($history_data);
        }
        
        $queryArray = $this->request->query();
        $session = $this->request->session();
        if(!empty($queryArray)){            
            $session->write('search_history.bu_listing', $queryArray);
        }else{
            $session->delete('search_history.bu_listing');
        }
        $session = $this->request->session()->read('search_history');
        // pr($bu_history);
        $this->loadModel('BusinessUnits');
        $businessUnits = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'abbreviated_name'])->where(['BusinessUnits.status' => 0])->order(['BusinessUnits.abbreviated_name' => 'asc']);
        $businessUnits = $businessUnits->hydrate(false)->toArray();
        //echo"test";
        //die();
        // pr($businessUnits);
        $condition = ['Bu.status IN' => [0, 1,3]];
        if ($this->request->query('business_unit') || ($this->request->query('business_unit') == '0')) {
            $searchbusinessunit = $this->request->query('business_unit');
            $condition['Bu.business_unit_id'] = $searchbusinessunit;

        }
        $bu = $this->Bu->find('all')->contain(['BusinessUnits' => function($q){ return $q->select(['businessUnit_name' => 'BusinessUnits.abbreviated_name']);}])->where($condition)->order(['businessUnit_name' => 'ASC']);
        $this->paginate = [
            'maxLimit' => Configure::read('listing_rows'),
            'limit' => Configure::read('listing_rows'),
        ];
        $bU = $this->paginate($bu);


        $this->set(compact('bU','businessUnits','bu_history','valsCount','user','searchbusinessunit'));
    }

    /**
     * View method
     *
     * @param string|null $id BU id.
     * @return \Cake\Http\Response|void
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $bU = $this->BU->get($id, [
            'contain' => []
        ]);

        $this->set('bU', $bU);
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $userid = $this->Auth->user('id');
        $bU = $this->Bu->newEntity();
        if ($this->request->is('post')) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
            }            
            $bU = $this->Bu->patchEntity($bU, $this->request->getData());
            $bU->created_by = $userid;
            if ($this->Bu->save($bU)) {
                $this->Flash->success(__('The Business Unit has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The Business Unit could not be saved. Please, try again.'));
        }
        $bu_abbr = array();
        $this->loadModel('BusinessUnits');
        $bu_abbr = $this->BusinessUnits->find('list',['keyField' => 'id','valueField'=>'abbreviated_name'])->where(['BusinessUnits.status'=>0])->order(['BusinessUnits.name' => 'asc']);          
        $bu_abbr = $bu_abbr->toArray(); 
        $this->set(compact('bU','bu_abbr'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Bu id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $user = $this->request->session()->read('Auth.User');
        $bU = $this->Bu->get($id, [
            'contain' => []
        ]);
        //$refer_url = $this->referer('/', true); 
        $refer_url = [];
        $search_history = $this->request->session()->read('search_history');
        if(!empty($search_history)){
            if(isset($search_history['bu_listing']) && !empty($search_history['bu_listing'])){
                $refer_url = $search_history['bu_listing'];
            }
        }
        
        if ($this->request->is(['patch', 'post', 'put'])) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
            }
            //$refer_url = $this->request->getData('refer_url');
            $bU = $this->Bu->patchEntity($bU, $this->request->getData());
            $bU->modified_by = $user['id'];
            if ($this->Bu->save($bU)) {
                $this->Flash->success(__('The Business Unit has been saved.'));

                if($refer_url){
                    return $this->redirect(['action' => 'index','?' => $refer_url]);
//                    if($refer_url == '/'){
//                        return $this->redirect(['action' => 'index']);
//                    }else{
//                        return $this->redirect($refer_url);
//                    }
                }else{
                    return $this->redirect(['action' => 'index']);
                }
            }
            $this->Flash->error(__('The Business Unit could not be saved. Please, try again.'));
        }
        $bu_abbr = array();
        $this->loadModel('BusinessUnits');
        $bu_abbr = $this->BusinessUnits->find('list',['keyField' => 'id','valueField'=>'abbreviated_name'])->where(['BusinessUnits.status'=>0])->order(['BusinessUnits.name' => 'asc']);          
        $bu_abbr = $bu_abbr->toArray(); 
        $this->set(compact('bU','bu_abbr','refer_url'));
    }

    public function buExportNew(){ 

        $this->autoRender = false;
        $this->viewBuilder()->layout(false);

        $user = $this->Auth->user();
        $user_role_id = $user['user_role_id'];
        $access = Configure::read('export_menu_access');
        $condition = ['Bu.status !=' => 2];
        if (in_array($user_role_id, $access)) {
            $bu = $this->Bu->find()->contain(['BusinessUnits'])->where($condition)->order(['Bu.id'=> 'ASC'])->hydrate(false)->toArray();
           
            /* To export Excel */
            $excel2 = new Spreadsheet();
            $excel2->getActiveSheet()->getStyle("A1:D1")->getFont()->setBold(true);
        
            //$excel2->getActiveSheet()->getColumnDimension('A')->setWidth(20);
            $excel2->getActiveSheet()->getColumnDimension('A')->setWidth(40);
            $excel2->getActiveSheet()->getColumnDimension('B')->setWidth(40);
           
            
            $worksheet = $excel2->setActiveSheetIndex(0);
            
            //$header = ['Id','Organization', 'Business Unit'];
            $header = ['Organization', 'Business Unit'];
            $l = sizeof($header);
            $k=0;
            for ($i = 1;  $i <= $l; $i++) {
                $worksheet->setCellValueByColumnAndRow($i, 1, $header[$k]);
                $k++;
            }
    
            $i = 0;
            $j = 0;
     
            foreach ($bu as $k => $v) { 
                //$worksheet->setCellValueByColumnAndRow($j + 0, ($i + 2), $v['id']);
                $worksheet->setCellValueByColumnAndRow($j + 1, ($i + 2), $v['business_unit']['abbreviated_name']);
                $worksheet->setCellValueByColumnAndRow($j + 2, ($i + 2), $v['name']);
                $i++;
            }
       
            $objWriter = IOFactory::createWriter($excel2, 'Xlsx');
            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment;filename="BusinessUnitExcel.xlsx"');
            header('Cache-Control: max-age=0');
            
            $objWriter->save('php://output');
    
            exit;

        }else{
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(['action' => 'index']);
        }
       // $this->set(compact('bu'));
    }
    public function buExport()
    {
        $user = $this->Auth->user();
        $user_role_id = $user['user_role_id'];
        $access = Configure::read('export_menu_access');
        $condition = ['Bu.status !=' => 2];
        if (in_array($user_role_id, $access)) {
            $bu = $this->Bu->find()->contain(['BusinessUnits'])->where($condition)->order(['Bu.id'=> 'ASC'])->hydrate(false)->toArray();

        }else{
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(['action' => 'index']);
        }
        $this->set(compact('bu'));
    }

    /**
     * Delete method
     *
     * @param string|null $id BU id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        if($this->request->is(['post','delete'])){
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
            }            
        }
        $user = $this->request->session()->read('Auth.User');
         $bU = $this->Bu->get($id);
        $data['status'] = 2;
        //$data['name'] = $bU->name."_deleted".$id;
        
        $bus = $this->Bu->patchEntity($bU, $data);
        $bus->modified_by = $user['id'];
        $last_bu = $this->Bu->save($bus);
        if ($last_bu->id) {
            die();
            //$this->History->departmentHistory($last_department->id);
            $this->Flash->success(__('The Business Unit has been deleted.'));
        } else {
            $this->Flash->error(__('The Business Unit could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
        
    }
    public function checkNameExistOrNot($name) {
        $name = $this->request->getData('name');
        $bu_id = $this->request->getData('buid');
        $id = $this->request->getData('id');
        $where = array();
        if($id)
        {
            $where['name'] = $name;
            $where['business_unit_id'] = $bu_id;
            $where['id !='] = $id;
        }
        else
        {
            $where['name'] = $name;
            $where['business_unit_id'] = $bu_id;
        }
            
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        if($this->Bu->find()->where([$where])->count() > 0)
        {
            echo  'exist';
        }
        else
        {
            echo  'notExist';
        }
        // exit;
    }
      /** Bu History  */
      public function history($id = null,$historyid = null){
        
        if(empty($id)){
            return $this->redirect(['controller' => 'Bu', 'action' => 'index']);
        }
        
        $bu = $this->Bu->get($id, [
            'contain' => []
        ]);
        
        $this->loadModel('BuHistory');
        $bu_history_list = $this->BuHistory->find()->contain([])->where(['bu_id' => $id])->order(['id' => 'DESC'])->hydrate(false)->toArray();
        $nextHistory = $this->BuHistory->find()->select(['Id'=>'id','Created'=>'created','Modified'=>'modified'])->where(['id !='=>$historyid, 'id >=' => $historyid,'bu_id' => $id])->limit(1)->order(['id' => 'ASC'])->hydrate(false)->toArray();
       // pr($bu_history_list);
        $compare_result = array();
        if($historyid){
            if(!empty($nextHistory)){
                $historyIdNext = $nextHistory[0]['Id'];
                $current_data_compare = $this->BuHistory->get($historyIdNext, ['contain' => []])->toArray();
                $history_data_compare = $this->BuHistory->get($historyid, ['contain' => []])->toArray();
                $bu_history = $this->BuHistory->get($historyid, ['contain' => []])->toArray();
                $compare_result = array_diff_assoc($history_data_compare,$current_data_compare);
                $bu = $this->BuHistory->get($historyIdNext, ['contain' => []]);
            }
        }
        $bu_abbr = array();
        $this->loadModel('BusinessUnits');
        $bu_abbr = $this->BusinessUnits->find('list',['keyField' => 'id','valueField'=>'name'])->where(['BusinessUnits.status'=>0]);          
        $bu_abbr = $bu_abbr->toArray(); 
        $this->loadModel('Users');
        $allUsers = $this->Users->find('list', ['keyField' => 'id','valueField'=> function($row) { return $row['first_name'] . ' ' . $row['last_name'];}])->hydrate(false)->toArray();
            
        $this->set(compact('bu','historyid','compare_result','bu_history','allUsers','bu_history_list','bu_abbr'));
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
		$import_folder = 'business_unit';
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
									$this->loadModel('BusinessUnits');
									$all_org = $this->BusinessUnits->find('all')->select(['id','abbreviated_name'=>'lower(abbreviated_name)'])->where(['status'=>0])->hydrate(false)->toArray(); 
									   
									
									
									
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
                                        $org = (isset($v[1]) && trim($v[1])!='')?trim($v[1]):null;
										$bu = (isset($v[2]) && trim($v[2])!='')?trim($v[2]):null;
										
										 

																				 
										/** Validating Data */										
										$err .= (is_null($bu))?'Business unit is required, ':'';
										$err .= (is_null($org))?'Organization is required, ':'';
										
                                        
                                        $err .= $this->str_len('Business unit',$bu,50);
                                         
                                        if(!is_null($id)){
											$checkDuplicate = $this->searchArray($sheetData,[0=>$id]);
											$err .= (count($checkDuplicate)>1)?'Duplicate ID in sheet, ':''; 
										}

										$checkDuplicate = $this->searchArray($sheetData,[2=>$bu,1=>$org]);
										$err .= (count($checkDuplicate)>1)?'Duplicate name in sheet, ':''; 

										 
                                        
                                         
                                        $checkOrgID = $this->searchArray($all_org,['abbreviated_name'=>$org]);
                                        $err .= (count($checkOrgID)==0)?'Invalid organization abbreviated name, ':'';	
                                        $org_id = (!empty($checkOrgID))?$checkOrgID[0]['id']:0;

                                        $checkNameInDB = 1;
                                        if(!is_null($id)){
                                            $check_bu_by_name = $this->Bu->find('all')->select(['id'])->where(['status !='=>2,'id'=>$id])->hydrate(false)->toArray();  
                                            $err .= (empty($check_bu_by_name))?'Invalid ID, ':'';
                                            $checkNameInDB = (empty($check_bu_by_name))?0:1;
                                        }
                                        if($checkNameInDB==1){
                                            $check_bu_by_name = $this->Bu->find('all')->select(['id'])->where(['status !='=>2,'name'=>$bu, 'business_unit_id'=>$org_id])->hydrate(false)->toArray();  
                                            if(!empty($check_bu_by_name)){
                                                $err .= ($check_bu_by_name[0]['id']!=(int)$id)?'Name already exist in DB, ':'';
                                            }                                           
                                        }
                                        
                                        

										if(trim($err)!=''){ $error++; $err = rtrim($err,', ');}
										$sheetData[$k]['errors'] = $err;
										/** //Validating Data */

										 						 
										


										/** Setting data array  */ 
										if(is_null($id)){
											$Data_to_insert[] = [
												'business_unit_id' => $org_id,
												'name' => $bu,												
												'status'=> 0,
												'created_by'=> $current_user_id 
											];
											 										
										}else{
											$Data_to_update[] = [
												'id' => $id,
												'business_unit_id' => $org_id,
												'name' => $bu,												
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
												$entity =  $this->Bu->newEntities($Data_to_insert);												  
                                                $result = $this->Bu->saveMany($entity); 
                                                                                             
											}
											/** //Adding new records */

											foreach($Data_to_update as $kk=>$vv){
                                                /** Check and insert if first entry not exist in history */ 
                                                //$this->History->check_previous_history_bu($vv['id']);
                                                /** Check and insert if first entry not exist in history */

												/** Saving single product */
												$entity =  $this->Bu->find('all')->where(['id'=>$vv['id']])->first();
                                                $patched = $this->Bu->patchEntity($entity, $vv); 
                                                $result = $this->Bu->save($patched);                                                                                                 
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
        $this->loadModel('BuHistory');
        $history_data = $this->BuHistory->find('all')
                        ->select([
                            'BuHistory.name',                            
                            'BuHistory.id',
                            'BuHistory.bu_id',
                            'BuHistory.business_unit_id',
                            'organisation_name'=>"(select business_unit_history.name from business_unit_history where business_unit_history.business_unit_id = BuHistory.business_unit_id group by business_unit_history.name limit 1)", 

                            'new_records'=>"(select count(id) from bu_history where bu_id = BuHistory.bu_id and id > BuHistory.id)"
                            ])                         
                        ->where(['BuHistory.import_log_id'=>$ImportLogId]);//->hydrate(false)->toArray();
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
        $this->loadModel('BuHistory');
        $this->loadModel('ImportLogs');
        if($this->view_only == 2){
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
            die;
        }
        $current_user_id = $this->Auth->user('id'); 
        $result = $this->ImportLogs->find()->update()->set([
        'is_rolled_back' => 1,
        'rolled_back_by' => $current_user_id,
        'rolled_back_at' => date('Y-m-d H:i:s'),
        ])->where([
        'id' => $ImportLogId
        ])->execute();
        $result1 = $this->ImportLogs->find()->update()->set([
            'is_rolled_back' => 2,
            'rolled_back_by' => $current_user_id,
            'rolled_back_at' => date('Y-m-d H:i:s'),
            'comments' => 'rollbacked because the previous imports were rollbacked first'
        ])->where(['is_rolled_back IS NULL','import_module' => 'business_unit',
            'id >' => $ImportLogId
        ])->execute();
        $connection = ConnectionManager::get('default');
        /** delete import data done after this import*/
        $order_data = $this->Bu->find('all')
                     ->where(['import_log_id >'=>$ImportLogId,'status'=>0])->hydrate(false)->toArray();
        
        if(!empty($order_data)) {
            $ss = 'UPDATE bu SET 
            modified_by = '.$current_user_id.', 
            comments = "deleted because previous import was rollbacked first",
            import_log_id = NULL,
            deleted_by_import_id = NULL,
            modified = "'.date('Y-m-d H:i:s').'", 
            status = "2" 
            where import_log_id > '.$ImportLogId. '
            AND status = "0"';
           $stmt = $connection->execute($ss);
        }
        /** // delete import data done after this import */ 
        $newArray = array();
        $history_data = $this->BuHistory->find('all')
                        ->select([ 
                        'id','bu_id'])                         
                        ->where(['import_log_id'=>$ImportLogId,'status'=>0])->hydrate(false)->toArray();  
        // foreach ( $history_data AS $key => $line ) { 
        //     if ( !in_array($line['bu_id'], $usedVal) ) { 
        //         $usedVal[] = $line['bu_id']; 
        //         $newArray[$key] = $line; 
        //     } 
        // } 
        // $history_data = $newArray; 
        $history_data_deleted = $this->BuHistory->find('all')
                        ->select(['id']) 
                        ->where(['deleted_by_import_id'=>$ImportLogId,'status'=>2])->hydrate(false)->toArray();  
      $aa =  array_merge($history_data,$history_data_deleted);                        
        if (!empty($aa)) {
            
			try{             
                $recordUpdated = 0;
                foreach($aa as $k=>$v){
                    $h_id = $v['id'];
                    $type = (isset($v['bu_id'])) ? 'new_insert' : 'existing';
                    if(isset($v['bu_id']) && in_array($v['bu_id'],$newArray)){
                        continue;
                    }
                    $recordUpdated = $this->rollBackSingleRecord($h_id,$recordUpdated,$ImportLogId,$type);
                    if(isset($v['bu_id'])) {
                        array_push($newArray,$v['bu_id']);
                    }
                    
                }
                    
                if(count($aa)==$recordUpdated){                        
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
        return $this->redirect(['action' => 'importDataHistory']);                 
         
    }

    function rollBackSingleRecord($h_id,$recordUpdated,$ImportLogId,$type){
        $current_user_id = $this->Auth->user('id');        
        $this->loadModel('BuHistory');
        if($this->view_only == 2){
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
            die;
        }
        $current_record = $this->BuHistory->find('all')->where(['id'=>$h_id])->first(); 
        //$last_record = $this->BuHistory->find('all')->where(['id <'=>$h_id,'bu_id'=>$current_record->bu_id,'deleted_by_import_id'=>$ImportLogId])->order(['id'=>'desc'])->first(); 
            
        if($type !== 'new_insert'){
            $data = [                      
                'name' => $current_record->name,
                'business_unit_id' => $current_record->business_unit_id,                              
                'status'=> $current_record->prev_status,
                'modified_by'=> $current_user_id,
                'modified'=> date('Y-m-d H:i:s'),
                'import_log_id'=> null 
            ];
        }else{  
            $data = [
                'status'=>'2',
                'modified_by'=>$current_user_id,
                'modified'=>date('Y-m-d H:i:s'),
                'import_log_id'=> null
            ] ;                          
        }
        $mainDBrecord = $this->Bu->find('all')->where(['id'=>$current_record->bu_id])->first();
        if($mainDBrecord){
            $patched = $this->Bu->patchEntity($mainDBrecord, $data);                             
                
            $result = $this->Bu->save($patched);
            if($result){
                    
                $recordUpdated++;
            }
        }
        return $recordUpdated;
    }

    function sampleFile(){
        $header_data = [
            'ID (If empty new record will be added)',
            'Organization (Required)',
            'Business Unit (Required)'
        ];
        $this->export_sheet($header_data,'BusinessUnitSampleTemplate');
        exit;
    }
    /** //Import Process */

    /** import new process */
        public function exportData(){
            $this->buExport();
            $template = '/Admin/Bu/bu_export';
            $this->render($template);         
        }
        public function importData()
        {	
        $user = $this->Auth->user();
        $user_role_id = $user['user_role_id'];
        $access = Configure::read('import_menu_access');
        if (!in_array($user_role_id, $access)) {
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(['action' => 'index']);
        }
		$current_user_id = $this->Auth->user('id');
		$import_folder = 'business_unit';
		$Data_to_insert = [];
		$Data_to_update = [];
		$sheetData = [];
		$head_data = [];
		$error = 0;
		$success = 0;
		if ($this->request->is('post')) {
            if($this->view_only == 2){ //For Ajax
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url)); 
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
                            // echo '<pre>'; print_r($sheetData); die;
							 
							$head_data = (!empty($sheetData))?array_shift($sheetData):[];
							$headCount = (!empty($head_data))?count($head_data):0; 
							  						 
							if(!empty($sheetData)){ /** Checking if uploaded sheet empty */
								if($headCount!=2){
									throw new Exception("Invalid file template");
								}else{
									$this->loadModel('BusinessUnits');
									$all_org = $this->BusinessUnits->find('all')->select(['id','abbreviated_name'=>'lower(abbreviated_name)'])->where(['status'=>0])->hydrate(false)->toArray(); 
									   
									
									
									
									foreach($sheetData as $k=>$v){
										 
										if( 
											empty(trim($v[0])) && 
											empty(trim($v[1]))
											 
										){
											unset($sheetData[$k]);
											continue;//skip the row if all columns are empty
										}

										$err = '';
                                        //$id = (isset($v[0]) && trim($v[0])!='')?trim($v[0]):null;
                                        $id = null;
                                        $org = (isset($v[0]) && trim($v[0])!='')?trim($v[0]):null;
										$bu = (isset($v[1]) && trim($v[1])!='')?trim($v[1]):null;
										
										 

																				 
										/** Validating Data */										
										$err .= (is_null($bu))?'Business unit is required, ':'';
										$err .= (is_null($org))?'Organization is required, ':'';
										
                                        
                                        $err .= $this->str_len('Business unit',$bu,50);
                                         
                                        // if(!is_null($id)){
										// 	$checkDuplicate = $this->searchArray($sheetData,[0=>$id]);
										// 	$err .= (count($checkDuplicate)>1)?'Duplicate ID in sheet, ':''; 
										// }

										$checkDuplicate = $this->searchArray($sheetData,[1=>$bu,0=>$org]);
										$err .= (count($checkDuplicate)>1)?'Duplicate name in sheet, ':''; 

										 
                                        
                                         
                                        $checkOrgID = $this->searchArray($all_org,['abbreviated_name'=>$org]);
                                        $err .= (count($checkOrgID)==0)?'Invalid organization abbreviated name, ':'';	
                                        $org_id = (!empty($checkOrgID))?$checkOrgID[0]['id']:0;

                                        $checkNameInDB = 1;
                                        
                                        if($checkNameInDB==1){
                                            $check_bu_by_name = $this->Bu->find('all')->select(['id'])->where(['status !='=>2,'name'=>$bu, 'business_unit_id'=>$org_id])->hydrate(false)->toArray();  
                                            if(!empty($check_bu_by_name)){
                                                //$err .= ($check_bu_by_name[0]['id']!=(int)$id)?'Name already exist in DB, ':'';
                                                $Data_to_update[] = [
                                                    'id' => $check_bu_by_name[0]['id'],
                                                    'business_unit_id' => $org_id,
                                                    'name' => $bu,	
                                                    'status'=> '0',	
                                                   // 'flag'=> 0,										
                                                    'modified_by'=> $current_user_id
                                                ];
                                                
                                            }  
                                            else {
                                                $Data_to_insert[] = [
                                                    'business_unit_id' => $org_id,
                                                    'name' => $bu,												
                                                    'status'=> '0',
                                                    //'flag'=> 0,
                                                    'created_by'=> $current_user_id 
                                                ];
                                            }                                         
                                        }
                                        
                                        
										if(trim($err)!=''){ $error++; $err = rtrim($err,', ');}
										$sheetData[$k]['errors'] = $err;
										/** //Validating Data */
                                        // echo "<pre>";
                                        // print_r($Data_to_update);
                                        // echo "</pre>";
                                        // die();
										 						 
										


										/** Setting data array  */ 
										// if(is_null($id)){
										// 	$Data_to_insert[] = [
										// 		'business_unit_id' => $org_id,
										// 		'name' => $bu,												
										// 		'status'=> 0,
										// 		'created_by'=> $current_user_id 
										// 	];
											 										
										// }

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
                                              
                                            /** Soft Delete currently active records */
                                            $stmt = $connection->execute(
                                                'UPDATE bu SET 
                                                prev_status= status,
                                                modified_by = '.$current_user_id.', 
                                                deleted_by_import_id = '.$import_log_id.', 
                                                modified = "'.date('Y-m-d H:i:s').'", 
                                                status = "2"
                                                where status != "2"'
                                             ); 

                                             /** //Soft Delete currently active records */
											/** Adding new records */
											if(!empty($Data_to_insert)){
												$entity =  $this->Bu->newEntities($Data_to_insert);												  
                                                $result = $this->Bu->saveMany($entity); 
                                                                                             
											}
											/** //Adding new records */
                                          //  echo "<pre>"; print_r($Data_to_update);
											foreach($Data_to_update as $kk=>$vv){
                                               

                                                /** Check and insert if first entry not exist in history */ 
                                                //$this->History->check_previous_history_bu($vv['id']);
                                                /** Check and insert if first entry not exist in history */

												/** Saving single product */
												$entity =  $this->Bu->find('all')->where(['id'=>$vv['id']])->first();
                                                $patched = $this->Bu->patchEntity($entity, $vv); 
                                                $result = $this->Bu->save($patched);                                                            //print_r($result); exit;                          
												/** //Saving single product */
                                            }
                                            
                                             /** Soft Delete currently active records */
                                            //  $stmt = $connection->execute(
                                            //     'UPDATE bu SET 
                                            //     prev_status= status,
                                            //     modified_by = '.$current_user_id.', 
                                            //     deleted_by_import_id = '.$import_log_id.', 
                                            //     modified = "'.date('Y-m-d H:i:s').'", 
                                            //     status = "2" 
                                            //     where flag = 1'
                                            //  ); 

                                             /** //Soft Delete currently active records */
											 
											 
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
        $template = '/Admin/Bu/Import/import_data';
        $this->render($template);

    }
        public function importDataBkp()
        {	
        $user = $this->Auth->user();
        $user_role_id = $user['user_role_id'];
        $access = Configure::read('import_menu_access');
        if (!in_array($user_role_id, $access)) {
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(['action' => 'index']);
        }
		$current_user_id = $this->Auth->user('id');
		$import_folder = 'business_unit';
		$Data_to_insert = [];
		$Data_to_update = [];
		$sheetData = [];
		$head_data = [];
		$error = 0;
		$success = 0;
		if ($this->request->is('post')) {
			 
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
									$this->loadModel('BusinessUnits');
									$all_org = $this->BusinessUnits->find('all')->select(['id','abbreviated_name'=>'lower(abbreviated_name)'])->where(['status'=>0])->hydrate(false)->toArray(); 
									   
									
									
									
									foreach($sheetData as $k=>$v){
										 
										if( 
											empty(trim($v[0])) && 
											empty(trim($v[1]))
											 
										){
											unset($sheetData[$k]);
											continue;//skip the row if all columns are empty
										}

										$err = '';
                                        //$id = (isset($v[0]) && trim($v[0])!='')?trim($v[0]):null;
                                        $id = null;
                                        $org = (isset($v[0]) && trim($v[0])!='')?trim($v[0]):null;
										$bu = (isset($v[1]) && trim($v[1])!='')?trim($v[1]):null;
										
										 

																				 
										/** Validating Data */										
										$err .= (is_null($bu))?'Business unit is required, ':'';
										$err .= (is_null($org))?'Organization is required, ':'';
										
                                        
                                        $err .= $this->str_len('Business unit',$bu,50);
                                         
                                        // if(!is_null($id)){
										// 	$checkDuplicate = $this->searchArray($sheetData,[0=>$id]);
										// 	$err .= (count($checkDuplicate)>1)?'Duplicate ID in sheet, ':''; 
										// }

										$checkDuplicate = $this->searchArray($sheetData,[1=>$bu,0=>$org]);
										$err .= (count($checkDuplicate)>1)?'Duplicate name in sheet, ':''; 

										 
                                        
                                         
                                        $checkOrgID = $this->searchArray($all_org,['abbreviated_name'=>$org]);
                                        $err .= (count($checkOrgID)==0)?'Invalid organization abbreviated name, ':'';	
                                        $org_id = (!empty($checkOrgID))?$checkOrgID[0]['id']:0;

                                        $checkNameInDB = 1;
                                        
                                        if($checkNameInDB==1){
                                            $check_bu_by_name = $this->Bu->find('all')->select(['id'])->where(['status !='=>2,'name'=>$bu, 'business_unit_id'=>$org_id])->hydrate(false)->toArray();  
                                            if(!empty($check_bu_by_name)){
                                                //$err .= ($check_bu_by_name[0]['id']!=(int)$id)?'Name already exist in DB, ':'';
                                            }                                           
                                        }
                                        
                                        

										if(trim($err)!=''){ $error++; $err = rtrim($err,', ');}
										$sheetData[$k]['errors'] = $err;
										/** //Validating Data */

										 						 
										


										/** Setting data array  */ 
										if(is_null($id)){
											$Data_to_insert[] = [
												'business_unit_id' => $org_id,
												'name' => $bu,												
												'status'=> 0,
												'created_by'=> $current_user_id 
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
                                              
                                            /** Soft Delete currently active records */
                                            $stmt = $connection->execute(
                                                'UPDATE bu SET 
                                                prev_status= status,
                                                modified_by = '.$current_user_id.', 
                                                deleted_by_import_id = '.$import_log_id.', 
                                                modified = "'.date('Y-m-d H:i:s').'", 
                                                status = "2" 
                                                where status != 2'
                                             ); 

                                             /** //Soft Delete currently active records */
											/** Adding new records */
											if(!empty($Data_to_insert)){
												$entity =  $this->Bu->newEntities($Data_to_insert);												  
                                                $result = $this->Bu->saveMany($entity); 
                                                                                             
											}
											/** //Adding new records */

											foreach($Data_to_update as $kk=>$vv){
                                                /** Check and insert if first entry not exist in history */ 
                                                //$this->History->check_previous_history_bu($vv['id']);
                                                /** Check and insert if first entry not exist in history */

												/** Saving single product */
												$entity =  $this->Bu->find('all')->where(['id'=>$vv['id']])->first();
                                                $patched = $this->Bu->patchEntity($entity, $vv); 
                                                $result = $this->Bu->save($patched);                                                                                                 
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
        $template = '/Admin/Bu/Import/import_data';
        $this->render($template);

    }
    function sampleDataFile(){
         $header_data = [
            'Organization (Required)',
            'Business Unit (Required)'
        ];
        $this->export_sheet($header_data,'BusinessUnitSampleTemplate');
        exit;
        
    }
    function viewDataImportHistory($ImportLogId){
        
        $this->loadModel('BuHistory');
         
        $condition['BuHistory.import_log_id'] = $ImportLogId;            
        $new_values = $this->BuHistory->find()->contain([
                'BusinessUnits'=>function($q){ 
                    return $q->select(['id','abbreviated_name']);
                }])->where($condition)->hydrate(false)->toArray(); 
          // echo '<pre>'; print_r($new_values); die("here");  
        $condition = [];    
        $condition['BuHistory.deleted_by_import_id'] = $ImportLogId;            
        $old_values = $this->BuHistory->find()->contain([
                'BusinessUnits'=>function($q){ return $q->select(['id','abbreviated_name']);}])->where($condition)->hydrate(false)->toArray();     
                         
        $this->set(compact('new_values','old_values')); 
        $template = '/Admin/Bu/Import/view_data_import_history';
        $this->render($template);
    }
        function rollBackSheetData($ImportLogId){
            if($this->view_only == 2){ //For Ajax
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url)); 
            }
        $current_user_id = $this->Auth->user('id'); 
        $this->loadModel('ImportLogs');
        $this->loadModel('BuHistory');
        if($this->view_only == 2){
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
            die;
        }
        $result = $this->ImportLogs->find()->update()->set([
                    'is_rolled_back' => 1,
                    'rolled_back_by' => $current_user_id,
                    'rolled_back_at' => date('Y-m-d H:i:s'),
                ])->where([
                    'id' => $ImportLogId
                ])->execute();
        $connection = ConnectionManager::get('default');         
        
        
        $stmt = $connection->execute(
            'UPDATE bu SET 
                prev_status= status,
                modified_by = '.$current_user_id.', 
                import_log_id = null, 
                deleted_by_import_id = null, 
                comments = "deleted through rollback", 
                modified = "'.date('Y-m-d H:i:s').'", 
                status = "2" 
                where status != 2'
            );
            
            $records = $this->BuHistory->find('list', ['keyField' => 'bu_id', 'valueField' => 'bu_id'])->where(['deleted_by_import_id' => $ImportLogId])->hydrate(false)->toArray();   
            $records = !empty($records)?implode(',',$records):'';
        if($records!=''){
            $connection = ConnectionManager::get('default');         
           $stmt = $connection->execute(
            'UPDATE bu SET 
                status= prev_status,
                modified_by = '.$current_user_id.', 
                import_log_id = null, 
                deleted_by_import_id = null, 
                comments = "deleted through rollback", 
                modified = "'.date('Y-m-d H:i:s').'"
                where id in ('.$records.')'
            );   
        }          
        $this->Flash->success(__('Success!!! Selected sheet has been rolled back'));                
        return $this->redirect(['action' => 'importDataHistory']);                 
         
    }
     function importDataHistory(){
        $template = '/Admin/Bu/Import/import_data_history';
        $this->render($template);
    }
    /** // import new process */
    function checkRollback($id){
        $mod = $_POST['module'];
        $this->loadModel('ImportLogs');
        //echo $mod;
       // echo $id;
        $data = $this->ImportLogs->find('all')->where(['import_module'=>$mod,'id >' => $id,'is_rolled_back IS NULL'])->hydrate(false)->toArray();
       // print_r($data);
        if(count($data) > 0) {
            $data['msg'] = "exist";
        }
        else {
            $data['msg'] = "notexist";
        }
        echo json_encode($data); die();
    }
}
