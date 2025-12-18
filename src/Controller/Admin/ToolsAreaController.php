<?php

namespace App\Controller\Admin;
use Cake\Core\Configure;
use Cake\Event\Event;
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


use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;

/**
 * ToolsArea Controller
 *
 * @property \App\Model\Table\ToolsAreaTable $ToolsArea
 *
 * @method \App\Model\Entity\ToolsArea[] paginate($object = null, array $settings = [])
 */
class ToolsAreaController extends AppController {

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
            $this->authCheckManual('tool_area_access');
        }         
        /* // move to common traits
        $user = $this->request->session()->read('Auth.User');
        if (!in_array($user['user_role_id'], Configure::read('tool_area_access'))) {
            //$this->redirect(['controller' => 'dashboard', 'action' => 'index']);
            $this->redirect(['controller'=>'NewsAnnouncements','action' => 'index']);
        }*/
        $this->loadModel('Sites');
        $sites = $this->Sites->find('list', ['keyField' => 'id', 'valueField' => function($row) { return $row['site_name'];}])->where(['status' => 0])->order(['Sites.site_name' => 'asc'])->hydrate(false)->toArray();
        $this->set(compact('sites'));
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|void
     */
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
            $session->write('search_history.toolsarea_listing', $queryArray);
        }else{
            $session->delete('search_history.toolsarea_listing');
        }
        $session = $this->request->session()->read('search_history');
       
        if (in_array($user['user_role_id'], Configure::read('super_admin_access')))
        {
            $condition = ['ToolsArea.status !=' => 2];
        }
        else
        {
            //$condition = ['ToolsArea.status !=' => 2, 'ToolsArea.business_unit' => $users['business_unit']];
            $condition = ['ToolsArea.status !=' => 2];
        }
        
        
        $searchtoolsiteid = '';
        if($this->request->query('site_id')){
            $searchtoolsiteid = $this->request->query('site_id');
            //$searchtoolsiteids  = implode(',', $searchtoolsiteid);
            $condition['ToolsArea.site_id IN']  = $searchtoolsiteid;
        }
        else{
            if(!isset($_GET['site_id'])){ 
                $searchtoolsiteid  = $this->logged_in_user_site_id();
                if($searchtoolsiteid>0){                     
                    $condition['ToolsArea.site_id IN']  = $searchtoolsiteid;
                }                
            }
        }
        if($this->request->query('toolarea')){
            $searchtoolarea= $this->request->query('toolarea');
            $condition['ToolsArea.id']  =  $searchtoolarea;
            
        }
        $gettoolarea = $this->ToolsArea->find()->select(['id','area'])->where(['status !='=>2,'site_id IN' => $searchtoolsiteid])->order(['ToolsArea.area' => 'asc'])->hydrate(false)->toArray();
//        $this->UserRoles->find('list',['keyField' => 'id','valueField'=>'role']);
        $gettoolArea = array();
        foreach ($gettoolarea as $area){
//            pr($role);
            $gettoolArea[$area['id']]= $this->Custom->modify($area['area']); 
        }
        
        $this->paginate = [
             'maxLimit' => Configure::read('listing_rows'),
            'limit' => Configure::read('listing_rows'),
            'contain' => ['Users','BusinessUnits'],
            'conditions' => $condition,
            'order' => ['ToolsArea.area' => 'ASC']
        ];
        $toolsArea = $this->paginate($this->ToolsArea);
        $this->loadModel('ToolsAreaHistory');
        $history_data = $this->ToolsAreaHistory->find('list',['keyField' => 'id','valueField'=>'tools_area_id'])->select('tools_area_id')->hydrate(false)->toArray();
        $tools_area_history = array();
        if(!empty($history_data)){
            $valsCount = array_count_values($history_data);
            $tools_area_history = array_unique($history_data);
        }
        $this->set(compact('toolsArea','user','tools_area_history','valsCount','selectedSites','searchtoolsiteid','gettoolArea','searchtoolarea'));
        $this->set('_serialize', ['toolsArea']);
    }
    
    public function toolAreaExportNew(){
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);

        $user = $this->Auth->user();
        $user_role_id = $user['user_role_id'];
        $access = Configure::read('export_menu_access');
        $condition = array();
        if (in_array($user_role_id, $access)) {
            $condition['ToolsArea.status !='] = 2;
            $toolsAreas = $this->ToolsArea->find()->contain(['Sites'])->where($condition)->order(['ToolsArea.id'=> 'ASC'])->hydrate(false)->toArray();
//            pr($toolsAreas);
//            die();
        /* To export Excel */
        $excel2 = new Spreadsheet();

        $excel2->getActiveSheet()->getStyle("A1:I1")->getFont()->setBold(true);

        foreach(range('A','D') as $columnID) {
            $excel2->getActiveSheet()->getColumnDimension($columnID)
                ->setAutoSize(true);
        }

        $worksheet = $excel2->setActiveSheetIndex(0);

        $header = ['Tool Area','Description','Site Name'];
        $l = sizeof($header);
        $k = 0;
        for ($i = 1; $i <= $l; $i++) {
            $worksheet->setCellValueByColumnAndRow($i, 1, $header[$k]);
            $k++;
        }


        $i = 0;
        $j = 0;

        foreach ($toolsAreas as $k => $v) { 
            
           // $worksheet->setCellValueByColumnAndRow($j + 0, ($i + 2), $v['id']);
            $worksheet->setCellValueByColumnAndRow($j + 1, ($i + 2), $v['area']);
            $worksheet->setCellValueByColumnAndRow($j + 2, ($i + 2), $v['description']);
            $worksheet->setCellValueByColumnAndRow($j + 3, ($i + 2), $v['site']['site_name']);
            $i++;
        }

        $objWriter = IOFactory::createWriter($excel2, 'Xlsx');

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="ToolsAreaExcel.xlsx"');
        header('Cache-Control: max-age=0');

        $objWriter->save('php://output');

        exit;

        }else{
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(['action' => 'index']);
        }
     //   $this->set(compact('toolsAreas'));
        
    }
    public function toolAreaExport(){
        $user = $this->Auth->user();
        $user_role_id = $user['user_role_id'];
        $access = Configure::read('export_menu_access');
        $condition = array();
        if (in_array($user_role_id, $access)) {
            $condition['ToolsArea.status !='] = 2;
            $toolsAreas = $this->ToolsArea->find()->contain(['Sites'])->where($condition)->order(['ToolsArea.id'=> 'ASC'])->hydrate(false)->toArray();
//            pr($toolsAreas);
//            die();
        }else{
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(['action' => 'index']);
        }
        $this->set(compact('toolsAreas'));
        
    }
    
    public function ajaxGetToolsArea() {
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        if (!empty($_POST['id'])) {
            /*  $params_value = $this->ProcessType->find('all', ['conditions' => ['ProcessType.organization' => $_POST['id'],'ProcessType.status =' => 0]]); */
            $site_array = explode(",",$_POST['id']);
            $toolsarea_value = $this->ToolsArea->find('all', ['conditions' => ['site_id IN' => $site_array,'status' => 0]]); 
//            $toolsarea_value = $this->ToolsArea->find('all', ['conditions' => ['status' => 0]]); 
            $toolsArea = $toolsarea_value->hydrate(false)->toArray();
            $html = "";
            if(empty($toolsArea)){
                $html = '<option value="">Please Select</option>';
            }
            else {
                $html .= '<option value="">Please Select</option>';
                foreach($toolsArea as $toolsAre)
                {
                    $html .= '<option value="'.$toolsAre['id'].'">'.$this->Custom->modify($toolsAre['area']).'</option>';
                }
            }
            echo $html;
            die;
        }
    }
    
    /**
     * View method
     *
     * @param string|null $id Tools Area id.
     * @return \Cake\Http\Response|void
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null) {
        $toolsArea = $this->ToolsArea->get($id, [
            'contain' => []
        ]);

        $this->set('toolsArea', $toolsArea);
        $this->set('_serialize', ['toolsArea']);
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add() {
        $user = $this->request->session()->read('Auth.User');
        $userid = $this->Auth->user('id');
        $toolsArea = $this->ToolsArea->newEntity();
        $businessUnitId = $this->Auth->user('business_unit');
        $sites = $this->BusinessUnits->find()->select(['Sites.id'])->contain(['Sites'])->where(['BusinessUnits.id' => $businessUnitId])->hydrate(false)->first();
        $selectedSites = '';
         if(!empty($sites)){
            $selectedSites = $sites['site']['id'];
        }
        if ($this->request->is('post')) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
                die;
            }
            $toolsArea = $this->ToolsArea->patchEntity($toolsArea, $this->request->getData());
            $toolsArea->created_by = $userid;
            if($user['user_role_id'] != 5)
            {
                 $toolsArea->business_unit = $user['business_unit'];
            }
            if ($this->ToolsArea->save($toolsArea)) {
                $this->Flash->success(__('The tools area has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The tools area could not be saved. Please, try again.'));
        }
        
        $bu_abbr = array();
        $this->loadModel('BusinessUnits');
        $bu_abbr = $this->BusinessUnits->find('list',['keyField' => 'id','valueField'=>'name'])->where(['BusinessUnits.status'=>0])->order(['BusinessUnits.name' => 'asc']);          
        $bu_abbr = $bu_abbr->toArray(); 
        $this->set(compact('toolsArea','bu_abbr','user','selectedSites','businessUnitId'));
        $this->set('_serialize', ['toolsArea']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Tools Area id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null) {
        $user = $this->request->session()->read('Auth.User');
        $toolsArea = $this->ToolsArea->get($id, [
            'contain' => []
        ]);
        $businessUnitId = $this->Auth->user('business_unit');
        $sites = $this->BusinessUnits->find()->select(['Sites.id'])->contain(['Sites'])->where(['BusinessUnits.id' => $businessUnitId])->hydrate(false)->first();
        $UserSites = '';
         if(!empty($sites)){
            $UserSites = $sites['site']['id'];
        }
        /** chahat */
       /* if($toolsArea->site_id != $UserSites && !in_array($user['user_role_id'], Configure::read('organization_drop_access'))) {
        $this->redirect(['controller'=>'dashboard','action' => 'index']);  
        } */
        $refer_url = [];
        $search_history = $this->request->session()->read('search_history');
        if(!empty($search_history)){
            if(isset($search_history['toolsarea_listing']) && !empty($search_history['toolsarea_listing'])){
                $refer_url = $search_history['toolsarea_listing'];
            }
        }
        $selectedSites = '';
        $selectedSites = $toolsArea['site_id'];
        if ($this->request->is(['patch', 'post', 'put'])) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
                die;
            }
            $toolsArea = $this->ToolsArea->patchEntity($toolsArea, $this->request->getData());
            $toolsArea->modified_by = $user['id'];
            if($user['user_role_id'] != 5)
            {
                 $toolsArea->business_unit = $user['business_unit'];
            }
            if ($this->ToolsArea->save($toolsArea)) {
                $this->Flash->success(__('The tools area has been saved.'));

                if($refer_url){
                    return $this->redirect(['action' => 'index','?' => $refer_url]);
//                        if($refer_url == '/'){
//                            return $this->redirect(['action' => 'index']);
//                        }else{f
//                            return $this->redirect($refer_url);
//                        }
                }else{
                    return $this->redirect(['action' => 'index']);
                }
            }
            $this->Flash->error(__('The tools area could not be saved. Please, try again.'));
        }
        $bu_abbr = array();
        $this->loadModel('BusinessUnits');
        $bu_abbr = $this->BusinessUnits->find('list',['keyField' => 'id','valueField'=>'name'])->where(['BusinessUnits.status'=>0])->order(['BusinessUnits.name' => 'asc']);          
        $bu_abbr = $bu_abbr->toArray(); 
        $this->set(compact('toolsArea','bu_abbr','user','selectedSites','UserSites','refer_url'));
        $this->set('_serialize', ['toolsArea']);
    }
    
    public function history($id = null,$historyid = null) {
        
        if(empty($id)){
            return $this->redirect(['controller' => 'ToolsArea', 'action' => 'index']);
        }
        
        $user = $this->request->session()->read('Auth.User');
        $toolsArea = $this->ToolsArea->get($id, [
            'contain' => []
        ]);
        
        $this->loadModel('ToolsAreaHistory');
        $tools_area_history_list = $this->ToolsAreaHistory->find()->contain([])->where(['tools_area_id' => $id])->order(['id' => 'DESC'])->hydrate(false)->toArray();
        $nextHistory = $this->ToolsAreaHistory->find()->select(['Id'=>'id','Created'=>'created','Modified'=>'modified'])->where(['id !='=>$historyid, 'id >=' => $historyid,'tools_area_id' => $id])->limit(1)->order(['id' => 'ASC'])->hydrate(false)->toArray();
        
        $compare_result = array();
        if($historyid){
            if(!empty($nextHistory)){
                $historyIdNext = $nextHistory[0]['Id'];
                $current_data_compare = $this->ToolsAreaHistory->get($historyIdNext, ['contain' => []])->toArray();
                $history_data_compare = $this->ToolsAreaHistory->get($historyid, ['contain' => []])->toArray();
                $tools_area_history = $this->ToolsAreaHistory->get($historyid, ['contain' => []])->toArray();
                $compare_result = array_diff_assoc($history_data_compare,$current_data_compare);
                $toolsArea = $this->ToolsAreaHistory->get($historyIdNext, ['contain' => []]);
            }
        }
        
        $this->loadModel('Users');
        $allUsers = $this->Users->find('list', ['keyField' => 'id','valueField'=> function($row) { return $row['first_name'] . ' ' . $row['last_name'];}])->hydrate(false)->toArray();
            
        
        $bu_abbr = array();
        $this->loadModel('BusinessUnits');
        $bu_abbr = $this->BusinessUnits->find('list',['keyField' => 'id','valueField'=>'name'])->where(['BusinessUnits.status'=>0]);          
        $bu_abbr = $bu_abbr->toArray(); 
        $this->set(compact('toolsArea','bu_abbr','user','allUsers','tools_area_history_list','tools_area_history','compare_result','historyid'));
        $this->set('_serialize', ['toolsArea']);
    }
    /**
     * Delete method
     *
     * @param string|null $id Tools Area id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null) {
        $user = $this->request->session()->read('Auth.User');
        $this->request->allowMethod(['post', 'delete']);
        if($this->view_only == 2){
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
            die;
        }
        $toolsArea = $this->ToolsArea->get($id);
        $toolsArea->modified_by = $user['id'];
        $data['status'] = 2;
        $toolArea = $this->ToolsArea->patchEntity($toolsArea, $data);
        if ($this->ToolsArea->save($toolArea)) {
            $this->Flash->success(__('The tools area has been deleted.'));
        } else {
            $this->Flash->error(__('The tools area could not be deleted. Please, try again.'));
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
            $where['area'] = $name;
            $where['site_id'] = $site_id;
            $where['id !='] = $id;
        }
        else
        {
            $where['area'] = $name;
            $where['site_id'] = $site_id;
        }
            
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        if($this->ToolsArea->find()->where([$where])->count() > 0)
        {
            echo  'exist';
        }
        else
        {
            echo  'notExist';
        }
        // exit;
    }

    /** Import Process */
    public function import(){	
        $user = $this->Auth->user();
        $user_role_id = $user['user_role_id'];
        $access = Configure::read('import_menu_access');
        if (!in_array($user_role_id, $access)) {
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(['action' => 'index']);
        }
        $user_role_id =$this->Auth->user('user_role_id'); 
		$current_user_id = $this->Auth->user('id');
        $user_business_unit = $this->Auth->user('business_unit');
        $org_id = ((int)$user_business_unit>0)?$user_business_unit:null;

        /** User's Site ID */
        $this->loadModel('BusinessUnits');
        $logged_in_user_site = $this->BusinessUnits->find()->select(['Sites.id'])->contain(['Sites'])->where(['BusinessUnits.id' => $org_id])->limit(1)->hydrate(false)->toArray();
        $current_user_site_id = (!empty($logged_in_user_site) && isset($logged_in_user_site[0]['site']['id']))?$logged_in_user_site[0]['site']['id']:null;
        /** //User's Site ID */

		$import_folder = 'tools_area';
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
                die;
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
                                    $all_sites = $this->Sites->find('all')->select(['id','site_name'=>'lower(site_name)'])->where(['status'=>0])->hydrate(false)->toArray(); 
                                    							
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
										$id = null;
										$tools_area = (isset($v[0]) && trim($v[0])!='')?trim($v[0]):null;
										$description = (isset($v[1]) && trim($v[1])!='')?trim($v[1]):'';
										$site = (isset($v[2]) && trim($v[2])!='')?trim($v[2]):null;
										
										 

																				 
										/** Validating Data */										
										$err .= (is_null($site))?'Site name is required, ':''; 
										$err .= (is_null($tools_area))?'Tools area is required, ':'';										
                                        
                                        $err .= $this->str_len('Tools area',$tools_area,255);
                                 
                                        

										$checkDuplicate = $this->searchArray($sheetData,[0=>$tools_area, 2=>$site]);
										$err .= (count($checkDuplicate)>1)?'Duplicate tools area in sheet, ':''; 

                                        $checkSiteId = $this->searchArray($all_sites,['site_name'=>$site]);
                                        $err .= (count($checkSiteId)==0)?'Invalid site name, ':'';	
                                        $site_id = (!empty($checkSiteId))?$checkSiteId[0]['id']:0; 
                                        

										if(trim($err)!=''){ $error++; $err = rtrim($err,', ');}
										$sheetData[$k]['errors'] = $err;
										/** //Validating Data */

                                        $chk_rec = $this->ToolsArea->find('all')->select(['id'])->where(['status !=' => 2, 'site_id' => $site_id, 'area' => $tools_area])->first();

										/** Setting data array  */ 
										if(empty($chk_rec)){
											$Data_to_insert[] = [
												'business_unit'=> $org_id,
												'site_id'=> $site_id,
												'area'=> $tools_area,
												'description'=> $description,
												'status'=> 0,
												'created_by'=> $current_user_id 
											];
                                            
										}else{
                                            $Data_to_update[] = [
                                                'id' => $chk_rec->id,
												'business_unit' => $org_id,												
												'site_id' => $site_id,												
												'area' => $tools_area,												
                                                'status'=> 0,
												'description' => $description,												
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

                                            /** Soft Delete currently active records */
                                            $stmt = $connection->execute(
                                                'UPDATE tools_area SET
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
                                                $entity =  $this->ToolsArea->newEntities($Data_to_insert);                                            											  
                                                 
                                                $result = $this->ToolsArea->saveMany($entity);                                                   
											}
											/** //Adding new records */

                                             
											foreach($Data_to_update as $kk=>$vv){
                                                /** Check and insert if first entry not exist in history */ 
                                                $this->History->check_previous_history('ToolsArea','id',$vv['id'],'ToolsAreaHistory','tools_area_id',$vv['id']);
                                                /** Check and insert if first entry not exist in history */
                                                
												/** Saving single product */
												$entity =  $this->ToolsArea->find('all')->where(['id'=>$vv['id']])->first();
                                                $patched = $this->ToolsArea->patchEntity($entity, $vv);       
                                                  
                                                $result = $this->ToolsArea->save($patched);                                                                                                 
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
    

    
    /** Import Process */
    // public function import()
    // {	
    //     $user = $this->Auth->user();
    //     $user_role_id = $user['user_role_id'];
    //     $access = Configure::read('import_menu_access');
    //     if (!in_array($user_role_id, $access)) {
    //         $this->Flash->error(__(Configure::read('email.token_empty')));
    //         return $this->redirect(['action' => 'index']);
    //     }
    //     $user_role_id =$this->Auth->user('user_role_id'); 
	// 	$current_user_id = $this->Auth->user('id');
    //     $user_business_unit = $this->Auth->user('business_unit');
    //     $org_id = ((int)$user_business_unit>0)?$user_business_unit:null;

    //     /** User's Site ID */
    //     $this->loadModel('BusinessUnits');
    //     $logged_in_user_site = $this->BusinessUnits->find()->select(['Sites.id'])->contain(['Sites'])->where(['BusinessUnits.id' => $org_id])->limit(1)->hydrate(false)->toArray();
    //     $current_user_site_id = (!empty($logged_in_user_site) && isset($logged_in_user_site[0]['site']['id']))?$logged_in_user_site[0]['site']['id']:null;
    //     /** //User's Site ID */

	// 	$import_folder = 'tools_area';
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
                                     
    //                                 $this->loadModel('Sites');
    //                                 $all_sites = $this->Sites->find('all')->select(['id','site_name'=>'lower(site_name)'])->where(['status'=>0])->hydrate(false)->toArray(); 
                                    							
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
	// 									$tools_area = (isset($v[1]) && trim($v[1])!='')?trim($v[1]):null;
	// 									$description = (isset($v[2]) && trim($v[2])!='')?trim($v[2]):'';
	// 									$site = (isset($v[3]) && trim($v[3])!='')?trim($v[3]):null;
										
										 

																				 
	// 									/** Validating Data */										
	// 									$err .= (is_null($site))?'Site name is required, ':''; 
	// 									$err .= (is_null($tools_area))?'Tools area is required, ':'';										
                                        
    //                                     $err .= $this->str_len('Tools area',$tools_area,255);
                                         
    //                                     if(!is_null($id)){
	// 										$checkDuplicate = $this->searchArray($sheetData,[0=>$id]);
	// 										$err .= (count($checkDuplicate)>1)?'Duplicate ID in sheet, ':''; 
	// 									}
                                        

	// 									$checkDuplicate = $this->searchArray($sheetData,[1=>$tools_area, 3=>$site]);
	// 									$err .= (count($checkDuplicate)>1)?'Duplicate tools area in sheet, ':''; 

    //                                     $checkSiteId = $this->searchArray($all_sites,['site_name'=>$site]);
    //                                     $err .= (count($checkSiteId)==0)?'Invalid site name, ':'';	
    //                                     $site_id = (!empty($checkSiteId))?$checkSiteId[0]['id']:0; 
                                        
                                        
    //                                     $checkNameInDB = 1;
    //                                     if(!is_null($id)){
    //                                         $chk_by_id = $this->ToolsArea->find('all')->select(['id','site_id'])->where(['status !='=>2,'id'=>$id])->hydrate(false)->toArray();  
    //                                         $err .= (empty($chk_by_id))?'Invalid ID, ':'';
    //                                         $checkNameInDB = (empty($chk_by_id))?0:1;
    //                                         if($user_role_id!=5){
    //                                             $err .= (!empty($chk_by_id) && $chk_by_id[0]['site_id']!=$site_id)?'You are not allowed to change site, ':'';
    //                                         }

    //                                     }else{
    //                                         if($user_role_id!=5){
    //                                             $err .= ($current_user_site_id!=$site_id)?'You are not allowed to add tools area for '.$site.', ':'';
    //                                         }
    //                                     }
    //                                     if($checkNameInDB==1){
    //                                         $chk_by_title = $this->ToolsArea->find('all')->select(['id'])->where(['status !='=>2,'site_id'=>$site_id,'area'=>$tools_area])->hydrate(false)->toArray();  
    //                                         if(!empty($chk_by_title)){
    //                                             $err .= ($chk_by_title[0]['id']!=(int)$id)?'Tools area already exist in DB, ':'';
    //                                         }                                           
    //                                     }
                                        
                                        

	// 									if(trim($err)!=''){ $error++; $err = rtrim($err,', ');}
	// 									$sheetData[$k]['errors'] = $err;
	// 									/** //Validating Data */

										 


	// 									/** Setting data array  */ 
	// 									if(is_null($id)){
	// 										$Data_to_insert[] = [
	// 											'business_unit'=> $org_id,
	// 											'site_id'=> $site_id,
	// 											'area'=> $tools_area,
	// 											'description'=> $description,
	// 											'status'=> 0,
	// 											'created_by'=> $current_user_id 
	// 										];
											 										
	// 									}else{
	// 										$Data_to_update[] = [
	// 											'id' => $id,
	// 											'business_unit' => $org_id,												
	// 											'site_id' => $site_id,												
	// 											'area' => $tools_area,												
	// 											'description' => $description,												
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
                                              
                                             
	// 										/** Adding new records */
	// 										if(!empty($Data_to_insert)){
    //                                             $entity =  $this->ToolsArea->newEntities($Data_to_insert);                                            											  
                                                 
    //                                             $result = $this->ToolsArea->saveMany($entity);                                                   
	// 										}
	// 										/** //Adding new records */

                                             
	// 										foreach($Data_to_update as $kk=>$vv){
    //                                             /** Check and insert if first entry not exist in history */ 
    //                                             $this->History->check_previous_history('ToolsArea','id',$vv['id'],'ToolsAreaHistory','tools_area_id',$vv['id']);
    //                                             /** Check and insert if first entry not exist in history */
                                                
	// 											/** Saving single product */
	// 											$entity =  $this->ToolsArea->find('all')->where(['id'=>$vv['id']])->first();
    //                                             $patched = $this->ToolsArea->patchEntity($entity, $vv);                                                  
    //                                             $result = $this->ToolsArea->save($patched);                                                                                                 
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
			  
	// 	}
    //     $this->loadModel('ImportLogs');
    //     $history = $this->ImportLogs->find('all')->where(['import_module'=>$import_folder])->order(['created_at'=>'desc'])->hydrate(false)->toArray();
	// 	  $this->set(compact('sheetData','head_data','error','success','history'));

    // }
    
    function importHistory(){}

    function viewImportHistory($ImportLogId){
        $current_user_id = $this->Auth->user('id'); 
        $this->loadModel('ToolsAreaHistory');
        
        $history_data = $this->ToolsAreaHistory->find('all')
                        ->select([
                            'ToolsAreaHistory.id',                            
                            'ToolsAreaHistory.tools_area_id',                            
                            'ToolsAreaHistory.description',                            
                            'ToolsAreaHistory.area',                            
                            'ToolsAreaHistory.site_id',                            
                            'new_records'=>"(select count(id) from tools_area_history where tools_area_id = ToolsAreaHistory.tools_area_id and id > ToolsAreaHistory.id)"
                            ])                         
                        ->contain([
                            'Sites'=>function($q){ return $q->select(['id','site_name']);}
                            ])->where(['ToolsAreaHistory.import_log_id'=>$ImportLogId]);//->hydrate(false)->toArray();
                        //echo '<pre>';print_r($history_data); exit;
 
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

function rollBackSingleRecordNew($h_id, $recordUpdated, $ImportLogId, $type){

    $current_user_id = $this->Auth->user('id');
    $this->loadModel('ToolsAreaHistory');
    if($this->view_only == 2){
        $refer_url = $this->referer('/', true); 
        return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
        die;
    }
    $current_record = $this->ToolsAreaHistory->find('all')->where(['id' => $h_id])->first();
    
    if ($type !== 'new_insert') {
        $data = [
            'site_id' => $current_record->site_id,
            'area' => $current_record->area,
            'description' => $current_record->description,
            'business_unit' => $current_record->business_unit,
            'status' => $current_record->prev_status,
            'modified_by' => $current_user_id,
            'modified' => date('Y-m-d H:i:s'),
            'import_log_id' => null,
        ];
    } else {
        $data = [
            'status' => 2,
            'modified_by' => $current_user_id,
            'modified' => date('Y-m-d H:i:s'),
            'import_log_id' => null,
        ];
    }
    $mainDBrecord = $this->ToolsArea->find('all')->where(['id' => $current_record->tools_area_id])->first();
    if ($mainDBrecord) {
        $patched = $this->ToolsArea->patchEntity($mainDBrecord, $data);
        $result = $this->ToolsArea->save($patched);
        if ($result) {

            $recordUpdated++;
        }
    }
    return $recordUpdated;

}

    function rollBackSheet($ImportLogId){

        $current_user_id = $this->Auth->user('id');
        $this->loadModel('ToolsAreaHistory');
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
        $order_data = $this->ToolsArea->find('all')
            ->where(['import_log_id >' => $ImportLogId, 'status' => 0])->hydrate(false)->toArray();

        if (!empty($order_data)) {
            $ss = 'UPDATE tool_area_history SET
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
        $history_data = $this->ToolsAreaHistory->find('all')
            ->where(['import_log_id' => $ImportLogId, 'status' => 0])->hydrate(false)->toArray();

        $history_data_deleted = $this->ToolsAreaHistory->find('all')
            ->select(['id'])
            ->where(['deleted_by_import_id' => $ImportLogId, 'status' => 2])->hydrate(false)->toArray();
        $aa = array_merge($history_data, $history_data_deleted);

        if (!empty($aa)) {

            try {
                $recordUpdated = 0;
                foreach ($aa as $k => $v) {
                    $h_id = $v['id'];
                    $type = (isset($v['tools_area_id'])) ? 'new_insert' : 'existing';
                    if (isset($v['tools_area_id']) && in_array($v['tools_area_id'], $newArray)) {
                        continue;
                    }
                    $recordUpdated = $this->rollBackSingleRecordNew($h_id, $recordUpdated, $ImportLogId, $type);
                    if (isset($v['tools_area_id'])) {
                        array_push($newArray, $v['tools_area_id']);
                    }

                }
                // echo count($aa);
                // echo ' ss ';
                // echo $recordUpdated; die;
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
    //     $current_user_id = $this->Auth->user('id'); 
    //     $this->loadModel('ToolsAreaHistory');
    //     $history_data = $this->ToolsAreaHistory->find('all')
    //                     ->select([ 
    //                         'id'                  
    //                         ])                         
    //                     ->where(['import_log_id'=>$ImportLogId])->hydrate(false)->toArray();                        
    //     if (!empty($history_data)) {
    //         $connection = ConnectionManager::get('default');
	// 		try{             
    //             $recordUpdated = 0;
    //             foreach($history_data as $k=>$v){
    //                 $h_id = $v['id'];
    //                 $recordUpdated = $this->rollBackSingleRecord($h_id,$recordUpdated);
    //             }
                    
    //             if(count($history_data)==$recordUpdated){                        
    //                 $connection->commit();
    //                 $this->Flash->success(__('Success!!! Selected data has been rolled back to previous version'));
    //             }else{
    //                 $this->Flash->error("Unable to rollback data");  
    //             }
                 
                 
    //         }catch(\Exception $e){
	// 			$connection->rollback();
	// 			$message = $e->getMessage();
	// 			$this->Flash->error(__($message));
	// 		}catch (\PDOException $e) {
	// 			$connection->rollback();
	// 			$message = $e->getMessage();
	// 			$this->Flash->error(__($message));
	// 		}
    //     }else{
    //        $this->Flash->error(__('No record found for imported sheet')); 
    //     }                
    //     return $this->redirect(['action' => 'importHistory']);                 
         
    // }

    function rollBackSingleRecord($h_id,$recordUpdated){
        $current_user_id = $this->Auth->user('id');
        $this->loadModel('ToolsAreaHistory');
        if($this->view_only == 2){
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
            die;
        }
        $current_record = $this->ToolsAreaHistory->find('all')->where(['id'=>$h_id])->first(); 
        $last_record = $this->ToolsAreaHistory->find('all')->where(['id <'=>$h_id,'tools_area_id'=>$current_record->tools_area_id])->order(['id'=>'desc'])->first(); 
            
        if($last_record){
            $data = [                      
                'site_id' => $last_record->site_id,
                'area' => $last_record->area,                              
                'description' => $last_record->description,                              
                'business_unit' => $last_record->business_unit,                              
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
        $mainDBrecord = $this->ToolsArea->find('all')->where(['id'=>$current_record->tools_area_id])->first();
        if($mainDBrecord){
            $patched = $this->ToolsArea->patchEntity($mainDBrecord, $data);                             
                
            $result = $this->ToolsArea->save($patched);
            if($result){                    
                $recordUpdated++;
            }
        } 
        return $recordUpdated;
    }

    function sampleFile(){
        $header_data = [
            // 'ID (If empty new record will be added)',
            'Tool Area (Required)',
            'Description (Optional)',
            'Site Name (Required)'
        ];
        $this->export_sheet($header_data,'tools_area_template');
        exit;
    }
    /** //Import Process */

}
