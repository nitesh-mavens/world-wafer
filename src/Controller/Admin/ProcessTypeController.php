<?php

namespace App\Controller\Admin;
use Cake\Event\Event;
use Cake\Core\Configure;
use App\Controller\AppController;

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
//use Cake\I18n\I18n;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;

/**
 * ProcessType Controller
 *
 * @property \App\Model\Table\ProcessTypeTable $ProcessType
 *
 * @method \App\Model\Entity\ProcessType[] paginate($object = null, array $settings = [])
 */
class ProcessTypeController extends AppController {

    /**
     * Index method
     *
     * @return \Cake\Http\Response|void
     */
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
    public function initialize(){
        parent::initialize();
        $this->loadModel('BusinessUnits');
    }
    
    public function beforeFilter(Event $event) {
        parent::beforeFilter($event); 
        if(!$this->request->is('ajax')){
            $this->authCheckManual('process_type_manage_access');
        }
        
        //I18n::setLocale('es');
        /* move to common traits
        $user = $this->request->session()->read('Auth.User');
        if (!in_array($user['user_role_id'], Configure::read('process_type_manage_access'))) {
             //$this->redirect(['controller'=>'dashboard','action' => 'index']);
             $this->redirect(['controller'=>'NewsAnnouncements','action' => 'index']); 
        }*/
        $this->loadModel('Sites');
        $sites = $this->Sites->find('list', ['keyField' => 'id', 'valueField' => function($row) { return $row['site_name'];}])->where(['status' => 0])->order(['Sites.site_name' => 'asc'])->hydrate(false)->toArray();
        $this->set(compact('sites'));
    }

    public function index() {
        $users = $this->Auth->user();
        $user = $this->request->session()->read('Auth.User');
        $businessUnitId = $this->Auth->user('business_unit');
        $sites = $this->BusinessUnits->find()->select(['Sites.id'])->contain(['Sites'])->where(['BusinessUnits.id' => $businessUnitId])->hydrate(false)->first();
        $selectedSites = '';
         if(!empty($sites)){
            $selectedSites = $sites['site']['id'];
        }
        $queryArray = $this->request->query();
        $session = $this->request->session();
        if(!empty($queryArray)){            
            $session->write('search_history.processtype_listing', $queryArray);
        }else{
            $session->delete('search_history.processtype_listing');
        }
        $session = $this->request->session()->read('search_history');
        if (in_array($user['user_role_id'], Configure::read('super_admin_access')))
        {
            $condition = ['ProcessType.status !=' => 2];    
        }
        else
        {
            $condition = ['ProcessType.status !=' => 2];   
        }
        $searchptypesiteid = '';
        if($this->request->query('site_id')){
            $searchptypesiteid = $this->request->query('site_id');
            $condition['ProcessType.site_id IN']  = $searchptypesiteid;
        }
        else{
            if(!isset($_GET['site_id'])){ 
                $searchptypesiteid  = $this->logged_in_user_site_id();
                if($searchptypesiteid>0){                     
                    $condition['ProcessType.site_id IN']  = $searchptypesiteid;
                }                
            }
        }
        $this->paginate = [
            'maxLimit' => Configure::read('listing_rows'),
            'limit' => Configure::read('listing_rows'),
            'contain' => ['BusinessUnits'],
            'conditions' =>$condition,
            'order' => ['ProcessType.process_type' => 'ASC']
        ];
        //pr( $this->paginate);
        $processType = $this->paginate($this->ProcessType);
        $this->loadModel('ProcessTypeHistory');
        $history_data = $this->ProcessTypeHistory->find('list',['keyField' => 'id','valueField'=>'process_type_id'])->select('process_type_id')->hydrate(false)->toArray();
        $process_type_history = array();
        if(!empty($history_data)){
            $valsCount = array_count_values($history_data);
            $process_type_history = array_unique($history_data);
        }
        $this->set(compact('processType','user','process_type_history','valsCount','selectedSites','searchptypesiteid'));
        $this->set('_serialize', ['processType']);
    }
    
    public function processTypeExportNew(){
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);

        $user = $this->Auth->user();
        $user_role_id = $user['user_role_id'];
        $access = Configure::read('export_menu_access');
        
        if (in_array($user_role_id, $access)) {
            $condition['ProcessType.status !='] = 2;
            $processTypes = $this->ProcessType->find()->contain(['Sites'])->where($condition)->order(['ProcessType.id'=> 'ASC'])->hydrate(false)->toArray();

        /* To export Excel */
        $excel2 = new Spreadsheet();
        $excel2->getActiveSheet()->getStyle("A1:I1")->getFont()->setBold(true);

       
        foreach(range('B','D') as $columnID) {
            $excel2->getActiveSheet()->getColumnDimension($columnID)
                ->setAutoSize(true);
        }
        

        $worksheet = $excel2->setActiveSheetIndex(0);

        $header = ['Process Area','Description','Site Name'];

            $l = sizeof($header);
            $k = 0;
            for ($i = 1; $i <= $l; $i++) {
                $worksheet->setCellValueByColumnAndRow($i, 1, $header[$k]);
                $k++;
            }


        $i = 0;
        $j = 0;

        foreach ($processTypes as $k => $v) { 
            
            //$worksheet->setCellValueByColumnAndRow($j + 0, ($i + 2), $v['id']);
            $worksheet->setCellValueByColumnAndRow($j + 1, ($i + 2), $v['process_type']);
            $worksheet->setCellValueByColumnAndRow($j + 2, ($i + 2), $v['description']);
            $worksheet->setCellValueByColumnAndRow($j + 3, ($i + 2), $v['site']['site_name']);
            $i++;
        }

        $objWriter = IOFactory::createWriter($excel2, 'Xlsx');
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="ProcessAreaExcel.xlsx"');
        header('Cache-Control: max-age=0');

        $objWriter->save('php://output');

       exit;
      
        }else{
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(['action' => 'index']);
        }
       // $this->set(compact('processTypes'));
        
    }
    public function processTypeExport(){
        $user = $this->Auth->user();
        $user_role_id = $user['user_role_id'];
        $access = Configure::read('export_menu_access');
        
        if (in_array($user_role_id, $access)) {
            $condition['status !='] = 2;
            $processTypes = $this->ProcessType->find()->where($condition)->order(['id'=> 'ASC'])->hydrate(false)->toArray();
//            pr($processTypes);
//            die();
        }else{
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(['action' => 'index']);
        }
        $this->set(compact('processTypes'));
        
    }
    
    /**
     * View method
     *
     * @param string|null $id Process Type id.
     * @return \Cake\Http\Response|void
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null) {
        $processType = $this->ProcessType->get($id, [
            'contain' => ['ProcessParameters']
        ]);

        $this->set('processType', $processType);
        $this->set('_serialize', ['processType']);
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add() {
       //I18n::setLocale('es');
       $user = $this->request->session()->read('Auth.User');
        $userid = $this->Auth->user('id');
        $processType = $this->ProcessType->newEntity();
        $businessUnitId = $this->Auth->user('business_unit');
        $sites = $this->BusinessUnits->find()->select(['Sites.id'])->contain(['Sites'])->where(['BusinessUnits.id' => $businessUnitId])->hydrate(false)->first();
        $selectedSites = '';
         if(!empty($sites)){
            $selectedSites = $sites['site']['id'];
        }
        //$processType->_locale = 'es';
        if ($this->request->is('post')) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
            }
            $processType = $this->ProcessType->patchEntity($processType, $this->request->getData());
            
            $processType->created_by = $userid;
            if($user['user_role_id'] != 5)
            {
                 $processType->organization = $user['business_unit'];
            }
            if ($this->ProcessType->save($processType)) {
                $this->Flash->success(__('The process type has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The process type could not be saved. Please, try again.'));
        }
        
        $bu_abbr = $this->BusinessUnits->find('list',['keyField' => 'id','valueField'=>'name'])->where(['BusinessUnits.status'=>0]);          
        $bu_abbr = $bu_abbr->toArray(); 
  
        $this->set(compact('processType','bu_abbr','user','selectedSites'));
        $this->set('_serialize', ['processType']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Process Type id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null) {
        $user = $this->request->session()->read('Auth.User');
        $processType = $this->ProcessType->get($id, [
            'contain' => []
        ]);
        $businessUnitId = $this->Auth->user('business_unit');
        $sites = $this->BusinessUnits->find()->select(['Sites.id'])->contain(['Sites'])->where(['BusinessUnits.id' => $businessUnitId])->hydrate(false)->first();
        $UserSites = '';
         if(!empty($sites)){
            $UserSites = $sites['site']['id'];
        }
        /** chahat */
        if($processType->site_id != $UserSites && !in_array($user['user_role_id'], Configure::read('organization_drop_access'))) {
            //$this->redirect(['controller'=>'dashboard','action' => 'index']);  
            $this->redirect(['controller'=>'home','action' => 'index']);  
        } 
        $refer_url = [];
        $search_history = $this->request->session()->read('search_history');
        if(!empty($search_history)){
            if(isset($search_history['processtype_listing']) && !empty($search_history['processtype_listing'])){
                $refer_url = $search_history['processtype_listing'];
            }
        }
        $selectedSites = '';
        $selectedSites = $processType['site_id'];
        if ($this->request->is(['patch', 'post', 'put'])) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
            }
            $processType = $this->ProcessType->patchEntity($processType, $this->request->getData());
            $processType->modified_by = $user['id'];
            if($user['user_role_id'] != 5)
            {
                 $processType->organization = $user['business_unit'];
            }
            if ($this->ProcessType->save($processType)) {
                $this->Flash->success(__('The process type has been saved.'));

                if($refer_url){
                    return $this->redirect(['action' => 'index','?' => $refer_url]);
                }else{
                    return $this->redirect(['action' => 'index']);
                }
            }
            $this->Flash->error(__('The process type could not be saved. Please, try again.'));
        }

       $bu_abbr = $this->BusinessUnits->find('list',['keyField' => 'id','valueField'=>'name'])->where(['BusinessUnits.status'=>0]);          
       $bu_abbr = $bu_abbr->toArray(); 
        
        $this->set(compact('processType','user','bu_abbr','selectedSites','UserSites','refer_url'));
        $this->set('_serialize', ['processType']);
    }
    
    public function history($id = null,$historyid = null) {
        if(empty($id)){
            return $this->redirect(['controller' => 'ProcessType', 'action' => 'index']);
        }
        
        $user = $this->request->session()->read('Auth.User');
        $processType = $this->ProcessType->get($id, [
            'contain' => []
        ]);
        $this->loadModel('ProcessTypeHistory');
        
        $processtype_history_list = $this->ProcessTypeHistory->find()->contain([])->where(['process_type_id' => $id])->order(['id' => 'DESC'])->hydrate(false)->toArray();;
        $nextHistory = $this->ProcessTypeHistory->find()->select(['Id'=>'id','Created'=>'created','Modified'=>'modified'])->where(['id !='=>$historyid, 'id >=' => $historyid,'process_type_id' => $id])->limit(1)->order(['id' => 'ASC'])->hydrate(false)->toArray();
        
        $compare_result = array();
        if($historyid){
            if(!empty($nextHistory)){
                $historyIdNext = $nextHistory[0]['Id'];
                $current_data_compare = $this->ProcessTypeHistory->get($historyIdNext, ['contain' => []])->toArray();
                $history_data_compare = $this->ProcessTypeHistory->get($historyid, ['contain' => []])->toArray();
                $process_type_history = $this->ProcessTypeHistory->get($historyid, ['contain' => []])->toArray();
                $compare_result = array_diff_assoc($history_data_compare,$current_data_compare);
                $processType = $this->ProcessTypeHistory->get($historyIdNext, ['contain' => []]);
            }   
        }
        
        $this->loadModel('Users');
        $allUsers = $this->Users->find('list', ['keyField' => 'id','valueField'=> function($row) { return $row['first_name'] . ' ' . $row['last_name'];}])->hydrate(false)->toArray();
            
        
        $bu_abbr = $this->BusinessUnits->find('list',['keyField' => 'id','valueField'=>'name'])->where(['BusinessUnits.status'=>0]);          
        $bu_abbr = $bu_abbr->toArray(); 
        
        $this->set(compact('processType','allUsers','user','bu_abbr','historyid','processtype_history_list','compare_result','process_type_history'));
        $this->set('_serialize', ['processType']);
    }
    /**
     * Delete method
     *
     * @param string|null $id Process Type id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null) {
        $user = $this->request->session()->read('Auth.User');
        $this->request->allowMethod(['post', 'delete']);
        if($this->view_only == 2){
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
        }
        $processType = $this->ProcessType->get($id);
        $processType->modified_by = $user['id'];
        $data['status'] = 2;
        $process_type = $this->ProcessType->patchEntity($processType, $data);
        if ($this->ProcessType->save($process_type)) {
            $this->Flash->success(__('The process type has been deleted.'));
        } else {
            $this->Flash->error(__('The process type could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
    public function checkNameExistOrNot($name) {
        $name = $this->request->getData('name');
        $site_id = $this->request->getData('site_id');
        $id = $this->request->getData('id');
        $where = array();
        if($id)
        {
            $where['process_type'] = $name;
            $where['site_id'] = $site_id;
            $where['id !='] = $id;
        }
        else
        {
            $where['process_type'] = $name;
            $where['site_id'] = $site_id;
        }
            
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        if($this->ProcessType->find()->where([$where])->count() > 0)
        {
            echo  'exist';
        }
        else
        {
            echo  'notExist';
        }
        // exit;
    }

        /** Import Process New */
        public function exportData(){
        $this->processTypeExport();
        $template = '/Admin/ProcessType/process_type_export';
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
        $user = $this->request->session()->read('Auth.User');
         
        $current_user_id = $this->Auth->user('id');
		$import_folder = 'process_type';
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
                                   
                                    $this->loadModel('Sites');
                                    $all_sites = $this->Sites->find('all')->select(['id','site_name'=>'lower(site_name)'])->where(['status ='=>0])->hydrate(false)->toArray(); 
                                    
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
										$id = null; //(isset($v[0]) && trim($v[0])!='')?trim($v[0]):null;
										$site = (isset($v[2]) && trim($v[2])!='')?strtolower(trim($v[2])):null;
										$ptype_name = (isset($v[0]) && trim($v[0])!='')?trim($v[0]):null;
										$description = (isset($v[1]) && trim($v[1])!='')?trim($v[1]):'';
										
                                        /** Validating Data */										
										$err .= (is_null($site))?'Site name is required, ':'';
										$err .= (is_null($ptype_name))?'Process Area is required, ':'';
										
                                        
                                        $ptype_name .= $this->str_len('Process Area',$ptype_name,255);


										if(!is_null($id)){
											$checkDuplicate = $this->searchArray($sheetData,[0=>$id]);
											$err .= (count($checkDuplicate)>1)?'Duplicate ID in sheet, ':''; 
                                        }

                                        /** site id */
                                        $checkSiteID = $this->searchArray($all_sites,['site_name'=>$site]);
                                        $err .= (count($checkSiteID)==0)?'Invalid Site name, ':'';	
                                        $site_id = (!empty($checkSiteID))?$checkSiteID[0]['id']:0;
                                        
                                        $checkNameInDB = 1;
                                        if(!is_null($id)){
                                            $check_ptype_by_id = $this->ProcessType->find('all')->select(['id'])->where(['id'=>$id])->hydrate(false)->toArray();  
                                            $err .= (empty($check_ptype_by_id))?'Invalid ID, ':'';
                                            $checkNameInDB = (empty($check_ptype_by_id))?0:1;
                                        }
                                        /*if($checkNameInDB==1){
                                            $check_org_by_name = $this->ProcessType->find('all')->select(['id'])->where(['site_id'=> $site_id ,'process_type'=>$ptype_name])->hydrate(false)->toArray();  
                                            if(!empty($check_org_by_name)){
                                                $err .= ($check_org_by_name[0]['id']!=(int)$id)?'Process Area already exist in DB, ':'';
                                            }
                                            
                                          
                                        }*/
                                        
                                        if(trim($err)!=''){ $error++; $err = rtrim($err,', ');}
										$sheetData[$k]['errors'] = $err;
										/** //Validating Data */

										//$site_id = (!empty($checkSiteId))?$checkSiteId[0]['id']:0;

                                        //echo $site_id; exit;
											/** Setting data array  */ 
										if(is_null($id)){
											$Data_to_insert[] = [
												'site_id' => $site_id,
												'process_type' => $ptype_name,
												'description' => $description,
												'status'=> 0,
                                                'created_by'=> $current_user_id,
                                                'modified_by'=> null
											];	
											 										
										}else{
											$Data_to_update[] = [
												'id' => $id,
												'site_id' => $site_id,
												'process_type' => $ptype_name,
												'description' => $description,
												'status'=> 0,
												'modified_by'=> $current_user_id
											];
											 
										}

										/** //Setting data array  */


									}
									// die();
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
                                                /** Soft Delete currently active records */
                                               $stmt = $connection->execute(
                                                   'UPDATE process_type SET 
                                                   prev_status= status,
                                                   modified_by = '.$current_user_id.', 
                                                   deleted_by_import_id = '.$import_log_id.', 
                                                   modified = "'.date('Y-m-d H:i:s').'", 
                                                   status = 2 
                                                   where status != 2'
                                                ); 
 
                                                /** //Soft Delete currently active records */
												$entity =  $this->ProcessType->newEntities($Data_to_insert);												  
                                                $result = $this->ProcessType->saveMany($entity);                                                
											}
											/** //Adding new records */


                                            foreach($Data_to_update as $kk=>$vv){
                                                /** Check and insert if first entry not exist in history */ 
                                                $this->History->check_previous_history('ProcessType','id',$vv['id'],'ProcessTypeHistory','process_type_id',$vv['id']);
                                                /** Check and insert if first entry not exist in history */

												/** Saving single product */
												$entity =  $this->ProcessType->find('all')->where(['id'=>$vv['id']])->first();
                                                $patched = $this->ProcessType->patchEntity($entity, $vv); 
                                                //print_r($patched);
                                                $result = $this->ProcessType->save($patched);                                                                                                 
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
        $template = '/Admin/ProcessType/Import/import_data';
        $this->render($template);

    }
    function importDataHistory(){
        $template = '/Admin/ProcessType/Import/import_data_history';
        $this->render($template);
    }
    function rollBackSheetData($ImportLogId){
        if($this->view_only == 2){ //For Ajax
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url)); 
        }
        $current_user_id = $this->Auth->user('id'); 
        $this->loadModel('ImportLogs');
        $this->loadModel('ProcessType');
        $this->loadModel('ProcessTypeHistory');

        $result = $this->ImportLogs->find()->update()->set([
                    'is_rolled_back' => 1,
                    'rolled_back_by' => $current_user_id,
                    'rolled_back_at' => date('Y-m-d H:i:s'),
                ])->where([
                    'id' => $ImportLogId
                ])->execute();
        $connection = ConnectionManager::get('default');         
        
        
        $stmt = $connection->execute(
            'UPDATE process_type SET 
                prev_status= status,
                modified_by = '.$current_user_id.', 
                import_log_id = null, 
                deleted_by_import_id = null, 
                comments = "deleted through rollback", 
                modified = "'.date('Y-m-d H:i:s').'", 
                status = 2 
                where status != 2'
            );
            
            $records = $this->ProcessTypeHistory->find('list', ['keyField' => 'process_type_id', 'valueField' => 'process_type_id'])->where(['deleted_by_import_id' => $ImportLogId])->hydrate(false)->toArray();   
            $records = !empty($records)?implode(',',$records):'';
        if($records!=''){
            $connection = ConnectionManager::get('default');         
           $stmt = $connection->execute(
            'UPDATE process_type SET 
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
    function viewDataImportHistory($ImportLogId){
        
        $this->loadModel('ProcessTypeHistory');
         
        $condition['ProcessTypeHistory.import_log_id'] = $ImportLogId;            
        $new_values = $this->ProcessTypeHistory->find()->contain([
                            'Sites'=>function($q){ return $q->select(['id','site_name']);}
                            ])->where($condition)->hydrate(false)->toArray(); 
            
        $condition = [];    
        $condition['ProcessTypeHistory.deleted_by_import_id'] = $ImportLogId;            
        $old_values = $this->ProcessTypeHistory->find()->contain([
                            'Sites'=>function($q){ return $q->select(['id','site_name']);}
                            ])->where($condition)->hydrate(false)->toArray();     
                         
        $this->set(compact('new_values','old_values')); 
        $template = '/Admin/ProcessType/Import/view_data_import_history';
        $this->render($template);
    }
    
    function sampleDataFile(){
         $header_data = [             
            // 'ID (Required)',
            'Process Area (Required)',
            'Description (Optional)',
            'Site Name (Required)'
        ];
        $this->export_sheet($header_data,'ProcessTypeSampleTemplate');
        exit;
    }
    /** //Import Process New */
    public function import(){
   	
        $user = $this->Auth->user();
        $user_role_id = $user['user_role_id'];
        $access = Configure::read('import_menu_access');
        if (!in_array($user_role_id, $access)) {
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(['action' => 'index']);
        }
		$current_user_id = $this->Auth->user('id');
		$import_folder = 'process_type';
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
									$this->loadModel('Sites');
                                    $all_sites = $this->Sites->find('all')->select(['id', 'site_name' => 'lower(site_name)'])->where(['status' => 0])->hydrate(false)->toArray();
									   
									foreach($sheetData as $k=>$v){
										if( 
											empty(trim($v[0])) && 
											empty(trim($v[1]))
											 
										){
											unset($sheetData[$k]);
											continue;//skip the row if all columns are empty
										}

										$err = '';
                                        $id = null;
                                        $site = (isset($v[2]) && trim($v[2])!='')?strtolower(trim($v[2])):null;
										$ptype_name = (isset($v[0]) && trim($v[0])!='')?trim($v[0]):null;
										$description = (isset($v[1]) && trim($v[1])!='')?trim($v[1]):'';

										 

                                        /** Validating Data */
                                        $err .= (is_null($site)) ? 'Site name is required, ' : '';
                                        $err .= (is_null($ptype_name)) ? 'Process Area is required, ' : '';

                                        $ptype_name .= $this->str_len('Process Area', $ptype_name, 255);

                                        
                                        $checkDuplicate = $this->searchArray($sheetData, [0 => $ptype_name, 2 => $site]);
                                        $err .= (count($checkDuplicate) > 1) ? 'Duplicate name in sheet, ' : '';

                                        $checkSiteId = $this->searchArray($all_sites, ['site_name' => $site]);

                                        $err .= (count($checkSiteId) == 0) ? 'Invalid site name, ' : '';

                                        $site_id = (!empty($checkSiteId)) ? $checkSiteId[0]['id'] : 0;


                                        $checkNameInDB = 1;
                                        $already_exist = [];
                                        if($checkNameInDB==1){
                                            $check_org_by_name = $this->ProcessType->find('all')->select(['id'])->where(['site_id' => $site_id, 'status !='=>2,'process_type' => $ptype_name])->hydrate(false)->toArray();
                                            if (!empty($check_org_by_name)) {
                                                //$err .= ($check_bu_by_name[0]['id']!=(int)$id)?'Name already exist in DB, ':'';
                                                $Data_to_update[] = [
                                                    'id' => $check_org_by_name[0]['id'],
                                                    'site_id' => $site_id,
                                                    'process_type' => $ptype_name,
                                                    'description' => $description,
                                                    'status' => 0,
                                                    'modified_by' => $current_user_id
                                                ];
                                                
                                            }  
                                            else {
                                                $Data_to_insert[] = [
                                                    'site_id' => $site_id,
                                                    'process_type' => $ptype_name,
                                                    'description' => $description,
                                                    'status' => 0,
                                                    'created_by' => $current_user_id,
                                                    'modified_by' => null,
                                                ];
                                            }                                         
                                        }
                                       
                                       if (trim($err) != '') { $error++;
                                            $err = rtrim($err, ', '); }
                                            $sheetData[$k]['errors'] = $err;
                                            /** //Validating Data */
                                        if (trim($err) != '') { continue; }

                                        $site_id = (!empty($checkSiteId)) ? $checkSiteId[0]['id'] : 0;

                                        if(trim($err)!=''){ $error++; $err = rtrim($err,', ');}
										$sheetData[$k]['errors'] = $err;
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
                                                'UPDATE process_type SET
                                                prev_status= status,
                                                modified_by = ' . $current_user_id . ',
                                                deleted_by_import_id = ' . $import_log_id . ',
                                                modified = "' . date('Y-m-d H:i:s') . '",
                                                status = 2
                                                where status != 2'
                                                );


                                            /** //Soft Delete currently active records */
                                            
											/** Adding new records */
											if(!empty($Data_to_insert)){
												$entity =  $this->ProcessType->newEntities($Data_to_insert);	
                                                $result = $this->ProcessType->saveMany($entity); 
                                                                                             
											}
											/** //Adding new records */
                         					foreach($Data_to_update as $kk=>$vv){
                         						/** Saving single product */
												$entity =  $this->ProcessType->find('all')->where(['id'=>$vv['id']])->first();
                                                $patched = $this->ProcessType->patchEntity($entity, $vv); 
                                                $result = $this->ProcessType->save($patched);                                                            //print_r($result); exit;                          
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
        $history = $this->ImportLogs->find('all')->where(['import_module' => $import_folder])->order(['created_at' => 'desc'])->hydrate(false)->toArray();
        $this->set(compact('sheetData', 'head_data', 'error', 'success', 'history'));

    }

    /** //Import Process New */
    // public function import()
    // {	
    //     $user = $this->Auth->user();
    //     $user_role_id = $user['user_role_id'];
    //     $access = Configure::read('import_menu_access');
    //     if (!in_array($user_role_id, $access)) {
    //         $this->Flash->error(__(Configure::read('email.token_empty')));
    //         return $this->redirect(['action' => 'index']);
    //     }
    //     $current_user_id = $this->Auth->user('id');
	// 	$import_folder = 'process_type';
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
								 
	// 							if($headCount!=4){
	// 								throw new Exception("Invalid file template");
	// 							}else{
	// 								$this->loadModel('Sites');
	// 								$all_sites = $this->Sites->find('all')->select(['id','site_name'=>'lower(site_name)'])->where(['status'=>0])->hydrate(false)->toArray(); 
									   
	// 								foreach($sheetData as $k=>$v){
										 
	// 									if( 
	// 										empty(trim($v[0])) && 
	// 										empty(trim($v[1])) && 
	// 										empty(trim($v[2])) && 
	// 										empty(trim($v[3])) 
	// 									){
	// 										unset($sheetData[$k]);
	// 										continue;//skip the row if all columns are empty
	// 									}

	// 									$err = '';
	// 									$id = (isset($v[0]) && trim($v[0])!='')?trim($v[0]):null;
	// 									$site = (isset($v[3]) && trim($v[3])!='')?strtolower(trim($v[3])):null;
	// 									$ptype_name = (isset($v[1]) && trim($v[1])!='')?trim($v[1]):null;
	// 									$description = (isset($v[2]) && trim($v[2])!='')?trim($v[2]):'';
										
    //                                     /** Validating Data */										
	// 									$err .= (is_null($site))?'Site name is required, ':'';
	// 									$err .= (is_null($ptype_name))?'Process Area is required, ':'';
										
                                        
    //                                     $ptype_name .= $this->str_len('Process Area',$ptype_name,255);
                                        


	// 									if(!is_null($id)){
	// 										$checkDuplicate = $this->searchArray($sheetData,[0=>$id]);
	// 										$err .= (count($checkDuplicate)>1)?'Duplicate ID in sheet, ':''; 
	// 									}

	// 									$checkDuplicate = $this->searchArray($sheetData,[1=>$ptype_name,3=>$site]);
	// 									$err .= (count($checkDuplicate)>1)?'Duplicate name in sheet, ':''; 

	// 									$checkSiteId = $this->searchArray($all_sites,['site_name'=>$site]);
                                         
    //                                     $err .= (count($checkSiteId)==0)?'Invalid site name, ':'';	
                                        
    //                                     $site_id = (!empty($checkSiteId))?$checkSiteId[0]['id']:0; 

    //                                     $checkNameInDB = 1;
    //                                     if(!is_null($id)){
    //                                         $check_ptype_by_id = $this->ProcessType->find('all')->select(['id'])->where(['id'=>$id,'status'=>0])->hydrate(false)->toArray();  
    //                                         $err .= (empty($check_ptype_by_id))?'Invalid ID, ':'';
    //                                         $checkNameInDB = (empty($check_ptype_by_id))?0:1;
    //                                     }
    //                                     if($checkNameInDB==1){
    //                                         $check_org_by_name = $this->ProcessType->find('all')->select(['id'])->where(['site_id'=> $site_id ,'status'=>0,'process_type'=>$ptype_name])->hydrate(false)->toArray();  
    //                                         if(!empty($check_org_by_name)){
    //                                             $err .= ($check_org_by_name[0]['id']!=(int)$id)?'Process Area already exist in DB, ':'';
    //                                         }
                                            
                                          
    //                                     }
                                        
                                        

	// 									if(trim($err)!=''){ $error++; $err = rtrim($err,', ');}
	// 									$sheetData[$k]['errors'] = $err;
	// 									/** //Validating Data */

																	 
	// 									$site_id = (!empty($checkSiteId))?$checkSiteId[0]['id']:0;


	// 									/** Setting data array  */ 
	// 									if(is_null($id)){
	// 										$Data_to_insert[] = [
	// 											'site_id' => $site_id,
	// 											'process_type' => $ptype_name,
	// 											'description' => $description,
	// 											'status'=> 0,
    //                                             'created_by'=> $current_user_id,
    //                                             'modified_by'=> null
	// 										];	
											 										
	// 									}else{
	// 										$Data_to_update[] = [
	// 											'id' => $id,
	// 											'site_id' => $site_id,
	// 											'process_type' => $ptype_name,
	// 											'description' => $description,
	// 											'status'=> 0,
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
	// 										 //echo '<pre>';
	// 										/** Adding new records */
	// 										if(!empty($Data_to_insert)){
    //                                             $entity =  $this->ProcessType->newEntities($Data_to_insert);
    //                                             //print_r($entity);												  
    //                                             $result = $this->ProcessType->saveMany($entity);                                                
	// 										}
	// 										/** //Adding new records */

	// 										foreach($Data_to_update as $kk=>$vv){
    //                                             /** Check and insert if first entry not exist in history */ 
    //                                             $this->History->check_previous_history('ProcessType','id',$vv['id'],'ProcessTypeHistory','process_type_id',$vv['id']);
    //                                             /** Check and insert if first entry not exist in history */

	// 											/** Saving single product */
	// 											$entity =  $this->ProcessType->find('all')->where(['id'=>$vv['id']])->first();
    //                                             $patched = $this->ProcessType->patchEntity($entity, $vv); 
    //                                             //print_r($patched);
    //                                             $result = $this->ProcessType->save($patched);                                                                                                 
	// 											/** //Saving single product */
    //                                         }
    //                                         //exit;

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
   function rollBackSheet($ImportLogId){
    
        $current_user_id = $this->Auth->user('id'); 
        $this->loadModel('ProcessTypeHistory');
        $this->loadModel('ImportLogs');
        if($this->view_only == 2){ //For Ajax
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url)); 
        }
        
        $current_user_id = $this->Auth->user('id');

        $result = $this->ImportLogs->find()->update()->set([
            'is_rolled_back' => 1,
            'rolled_back_by' => $current_user_id,
            'rolled_back_at' => date('Y-m-d H:i:s'),
        ])->where([
            'id' => $ImportLogId,
        ])->execute();
        $result1 = $this->ImportLogs->find()->update()->set([
            'is_rolled_back' => 2,
            'rolled_back_by' => $current_user_id,
            'rolled_back_at' => date('Y-m-d H:i:s'),
            'comments' => 'rollbacked because the previous imports were rollbacked first',
        ])->where(['is_rolled_back IS NULL', 'import_module' => 'process_type',
            'id >' => $ImportLogId,
        ])->execute();

        $connection = ConnectionManager::get('default');
        /** delete import data done after this import*/
        $order_data = $this->ProcessType->find('all')
            ->where(['import_log_id >' => $ImportLogId, 'status' => 0])->hydrate(false)->toArray();

        if (!empty($order_data)) {
            $ss = 'UPDATE process_type_history SET
                    modified_by = ' . $current_user_id . ',
                    comments = "deleted because previous import was rollbacked first",
                    import_log_id = NULL,
                    deleted_by_import_id = NULL,
                    modified = "' . date('Y-m-d H:i:s') . '",
                    status = 2
                    where import_log_id > ' . $ImportLogId . '
                    AND status = 0';
            $stmt = $connection->execute($ss);
        }
        /** // delete import data done after this import */
        $newArray = array();
        $history_data = $this->ProcessTypeHistory->find('all')
            ->where(['import_log_id' => $ImportLogId, 'status' => 0])->hydrate(false)->toArray();

        $history_data_deleted = $this->ProcessTypeHistory->find('all')
            ->select(['id'])
            ->where(['deleted_by_import_id' => $ImportLogId, 'status' => 2])->hydrate(false)->toArray();
        $aa = array_merge($history_data, $history_data_deleted);

        // echo '<pre>';    
        // print_r($aa); die;


        if (!empty($aa)) {

            try {
                $recordUpdated = 0;
                foreach ($aa as $k => $v) {
                    $h_id = $v['id'];
                    $type = (isset($v['process_type_id'])) ? 'new_insert' : 'existing';
                    if (isset($v['process_type_id']) && in_array($v['process_type_id'], $newArray)) {
                        continue;
                    }
                    $recordUpdated = $this->rollBackSingleRecordNew($h_id, $recordUpdated, $ImportLogId, $type);
                    if (isset($v['process_type_id'])) {
                        array_push($newArray, $v['process_type_id']);
                    }

                }
               
                if (count($aa) == $recordUpdated) {
                    $connection->commit();
                    $this->Flash->success(__('Success!!! Selected data has been rolled back to previous version'));
                } else {
                    $this->Flash->error("Unable to rollback data");
                }

            } catch (\Exception $e) {
                $connection->rollback();
                $message = $e->getMessage();
                $this->Flash->error(__($message));
            } catch (\PDOException $e) {
                $connection->rollback();
                $message = $e->getMessage();
                $this->Flash->error(__($message));
            }
        } else {
            $this->Flash->error(__('No record found for imported sheet'));
        }

         return $this->redirect(['action' => 'importHistory']);                 
         
    }

    // function rollBackSheet($ImportLogId){
    // $current_user_id = $this->Auth->user('id');
    // $this->loadModel('ProcessTypeHistory');
    // $history_data = $this->ProcessTypeHistory->find('all')
    //     ->select([
    //         'id',
    //     ])
    //     ->where(['import_log_id' => $ImportLogId])->hydrate(false)->toArray();
    // if (!empty($history_data)) {
    //     $connection = ConnectionManager::get('default');
    //     try {
    //         $recordUpdated = 0;
    //         foreach ($history_data as $k => $v) {
    //             $h_id = $v['id'];
    //             $recordUpdated = $this->rollBackSingleRecord($h_id, $recordUpdated);
    //         }

    //         if (count($history_data) == $recordUpdated) {
    //             $connection->commit();
    //             $this->Flash->success(__('Success!!! Selected data has been rolled back to previous version'));
    //         } else {
    //             $this->Flash->error("Unable to rollback data");
    //         }

    //     } catch (\Exception $e) {
    //         $connection->rollback();
    //         $message = $e->getMessage();
    //         $this->Flash->error(__($message));
    //     } catch (\PDOException $e) {
    //         $connection->rollback();
    //         $message = $e->getMessage();
    //         $this->Flash->error(__($message));
    //     }
    // } else {
    //     $this->Flash->error(__('No record found for imported sheet'));
    // }
    // return $this->redirect(['action' => 'importHistory']);

    // }


    function importHistory(){}

    function viewImportHistory($ImportLogId){
        $current_user_id = $this->Auth->user('id'); 
        $this->loadModel('ProcessTypeHistory');
        $history_data = $this->ProcessTypeHistory->find('all')
                        ->select([
                            'ProcessTypeHistory.process_type',
                            'ProcessTypeHistory.description',
                            'ProcessTypeHistory.id',
                            'ProcessTypeHistory.process_type_id',
                            'ProcessTypeHistory.site_id',                            

                            'new_records'=>"(select count(id) from process_type_history where process_type_id = ProcessTypeHistory.process_type_id and id > ProcessTypeHistory.id)"
                            ])->contain(['Sites'])                         
                        ->where(['ProcessTypeHistory.import_log_id'=>$ImportLogId]);//->hydrate(false)->toArray();
        //echo '<pre>';
        //print_r($history_data); exit;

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

    function rollBackSingleRecordNew($h_id,$recordUpdated,$ImportLogId,$type){

        $current_user_id = $this->Auth->user('id');
        $this->loadModel('ProcessTypeHistory');
        if($this->view_only == 2){ //For Ajax
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url)); 
        }
        $current_record = $this->ProcessTypeHistory->find('all')->where(['id' => $h_id])->first();
        if ($type !== 'new_insert') {
            $data = [
                'site_id' => $current_record->site_id,
                'process_type' => $current_record->process_type,
                'description' => $current_record->description,
                'status'=> $current_record->prev_status,
                'modified_by'=> $current_user_id,
                'modified'=> date('Y-m-d H:i:s'),
                'import_log_id'=> null
            ];


        } else {
            $data = [
                'status' => '2',
                'modified_by' => $current_user_id,
                'modified' => date('Y-m-d H:i:s'),
                'import_log_id' => null,
            ];
        }
        $mainDBrecord = $this->ProcessType->find('all')->where(['id' => $current_record->process_type_id ])->first();
        if ($mainDBrecord) {
            $patched = $this->ProcessType->patchEntity($mainDBrecord, $data);
            $result = $this->ProcessType->save($patched);
            if ($result) {

                $recordUpdated++;
            }
        }
        return $recordUpdated;

    }

    function rollBackSingleRecord($h_id,$recordUpdated){



        $current_user_id = $this->Auth->user('id');    
        $this->loadModel('ProcessTypeHistory');
        if($this->view_only == 2){ //For Ajax
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url)); 
        }
        $current_record = $this->ProcessTypeHistory->find('all')->where(['id'=>$h_id])->first(); 
        $last_record = $this->ProcessTypeHistory->find('all')->where(['id <'=>$h_id,'process_type_id'=>$current_record->process_type_id])->order(['id'=>'desc'])->first(); 
        if($last_record){
            $data = [                                
                'site_id' => $last_record->site_id,
                'process_type' => $last_record->process_type,
                'description' => $last_record->description,
                'status'=> $last_record->status,
                'modified_by'=> $current_user_id,
                'modified'=> date('Y-m-d H:i:s'),
                'import_log_id'=> null 
            ];
        }else{  
            $data = [
                'process_type'=>$current_record->process_type,
                'status'=>2,
                'modified_by'=>$current_user_id,
                'modified'=>date('Y-m-d H:i:s'),
                'import_log_id'=> null
            ] ;                          
        }
     
        $mainDBrecord = $this->ProcessType->find('all')->where(['id'=>$current_record->process_type_id])->first();
         
        if($mainDBrecord){
            $patched = $this->ProcessType->patchEntity($mainDBrecord, $data);                             
            $result = $this->ProcessType->save($patched);
            if($result){                                 
                $recordUpdated++;
            }
        } 
        return $recordUpdated;
    } 


    function sampleFile(){
        $header_data = [
            'Process Area (Required)',
            'Description (Optional)',
            'Site Name (Required)'
        ];
        $this->export_sheet($header_data,'ProcessTypeSampleTemplate');
        exit;
    }



}
