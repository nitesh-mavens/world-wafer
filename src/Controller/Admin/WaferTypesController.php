<?php

namespace App\Controller\Admin;
use Cake\Core\Configure;
use Cake\Event\Event;
use App\Controller\AppController;
use Cake\Datasource\ConnectionManager;
use Cake\ORM\TableRegistry;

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
 * WaferTypes Controller
 *
 * @property \App\Model\Table\WaferTypesTable $WaferTypes
 *
 * @method \App\Model\Entity\WaferType[] paginate($object = null, array $settings = [])
 */
class WaferTypesController extends AppController {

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
        //$this->authCheckManual('wafer_type_access');
        /* //move to common traits
        $user = $this->request->session()->read('Auth.User');
        if (!(in_array($user['user_role_id'], Configure::read('wafer_type_access')) || in_array($user['user_role_id'], Configure::read('wafer_type_view_access')))) {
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
        $this->authCheckManual('wafer_type_view_access');
        $users = $this->Auth->user();
        $user = $this->request->session()->read('Auth.User');

        /** Sites */
        $japan_id = Configure::read('japan_id');

        $businessUnitId = $this->Auth->user('business_unit');
        $this->loadModel('BusinessUnits');
        $sites = $this->BusinessUnits->find()->select(['Sites.id','Sites.currency_symbol'])->contain(['Sites'])->where(['BusinessUnits.id' => $businessUnitId])->hydrate(false)->first();
        $show_fileds = true;
        $selectedSites = '';
        $currencySymbol = "";
        if(!empty($sites)){
            $selectedSites = $sites['site']['id'];
            $currencySymbol = $sites['site']['currency_symbol'];
            if($japan_id){
                foreach($japan_id as $k => $japan){
                    if($japan == $selectedSites){
                        $show_fileds = false;
                    }
                }
            }
        }
        
        $queryArray = $this->request->query();
        $session = $this->request->session();
        if(!empty($queryArray)){            
            $session->write('search_history.wafer_listing', $queryArray);
        }else{
            $session->delete('search_history.wafer_listing');
        }
        
        
        /** Sites */

        $user = $this->request->session()->read('Auth.User');
        $businessUnitId = $this->Auth->user('business_unit');
        $sites = $this->BusinessUnits->find()->select(['Sites.id'])->contain(['Sites'])->where(['BusinessUnits.id' => $businessUnitId])->hydrate(false)->first();
        $selectedSites = '';
         if(!empty($sites)){
            $selectedSites = $sites['site']['id'];
        }
        if (in_array($user['user_role_id'], Configure::read('super_admin_access'))){
            $condition = ['WaferTypes.status !=' => 2];
        }
        else
        {
           //$condition = ['WaferTypes.status !=' => 2, 'WaferTypes.organization' => $users['business_unit']]; 
           $condition = ['WaferTypes.status !=' => 2]; 
        }
        
        if($this->request->query('site_id')){
            $searchedwafersiteid = $this->request->query('site_id');
            $condition['WaferTypes.site_id IN']  = $searchedwafersiteid;
        }
        else{
            if(!isset($_GET['site_id'])){ 
                $searchedwafersiteid  = $this->logged_in_user_site_id();
                if($searchedwafersiteid>0){                     
                    $condition['WaferTypes.site_id IN']  = $searchedwafersiteid;
                }                
            }
        }
        
        // $condition['WaferTypes.site_id'] = $selectedSites;
        $this->paginate = [
           'maxLimit' => Configure::read('listing_rows'),
            'limit' => Configure::read('listing_rows'),
            'contain' => ['Users','BusinessUnits','Sites'],
            'conditions' => $condition,
            'order' => ['WaferTypes.wafer_type' => 'ASC']
        ];
        $waferTypes = $this->paginate($this->WaferTypes);
        $this->loadModel('WaferTypeHistory');
        $history_data = $this->WaferTypeHistory->find('list',['keyField' => 'id','valueField'=>'wafer_type_id'])->select('wafer_type_id')->hydrate(false)->toArray();
        $wafer_type_history = array();
        if(!empty($history_data)){
            $valsCount = array_count_values($history_data);
            $wafer_type_history = array_unique($history_data);
        }
        $this->set(compact('waferTypes','user','wafer_type_history','valsCount','selectedSites','currencySymbol','searchedwafersiteid'));
        $this->set('_serialize', ['waferTypes']);
    }
    
    public function waferTypeExportNew(){
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);

        $user = $this->Auth->user();
        $user_role_id = $user['user_role_id'];
        $access = Configure::read('export_menu_access');
        $condition = array();
        if (in_array($user_role_id, $access)) {
            $condition['WaferTypes.status !='] = 2;
            $waferTypes = $this->WaferTypes->find()->contain(['Sites'])->where($condition)->order(['WaferTypes.id'=> 'ASC'])->hydrate(false)->toArray();
            // pr($waferTypes);
            // die();
        /* To export Excel */
        $excel2 = new Spreadsheet();
        $excel2->getActiveSheet()->getStyle("A1:F1")->getFont()->setBold(true);

        foreach(range('A','F') as $columnID) {
            $excel2->getActiveSheet()->getColumnDimension($columnID)
                ->setAutoSize(true);
        }

        $worksheet = $excel2->setActiveSheetIndex(0);

        //$header = ['ID','Wafer Type','Wafer Part Number','Cost','Site Name','Description'];
        $header = ['Wafer Type','Wafer Part Number','Cost','Site Name','Description'];

        $l = sizeof($header);
        $k = 0;
        for ($i = 1; $i <= $l; $i++) {
            $worksheet->setCellValueByColumnAndRow($i, 1, $header[$k]);
            $k++;
        }


        $i = 0;
        $j = 0;

        foreach ($waferTypes as $k => $v) { 

           // $worksheet->setCellValueByColumnAndRow($j + 0, ($i + 2), $v['id']);
            $worksheet->setCellValueByColumnAndRow($j + 1, ($i + 2), $v['wafer_type']);
            $worksheet->setCellValueByColumnAndRow($j + 2, ($i + 2), $v['waferid']);
            $worksheet->setCellValueByColumnAndRow($j + 3, ($i + 2), $v['cost']);
            $worksheet->setCellValueByColumnAndRow($j + 4, ($i + 2), $v['site']['site_name']);
            $worksheet->setCellValueByColumnAndRow($j + 5, ($i + 2), $v['description']);
            
            $i++;
        }

        $objWriter = IOFactory::createWriter($excel2, 'Xlsx');

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="WaferTypeExcel.xlsx"');
        header('Cache-Control: max-age=0');

        $objWriter->save('php://output');

        exit;
        }else{
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(['action' => 'index']);
        }
        $this->set(compact('waferTypes'));
        
    }
    public function waferTypeExport(){
        $user = $this->Auth->user();
        $user_role_id = $user['user_role_id'];
        $access = Configure::read('export_menu_access');
        $condition = array();
        if (in_array($user_role_id, $access)) {
            $condition['WaferTypes.status !='] = 2;
            $waferTypes = $this->WaferTypes->find()->contain(['Sites'])->where($condition)->order(['WaferTypes.id'=> 'ASC'])->hydrate(false)->toArray();
            // pr($waferTypes);
            // die();
        }else{
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(['action' => 'index']);
        }
        $this->set(compact('waferTypes'));
        
    }
    
    /**
     * View method
     *
     * @param string|null $id Wafer Type id.
     * @return \Cake\Http\Response|void
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null) {
        $waferType = $this->WaferTypes->get($id, [
            'contain' => []
        ]);

        $this->set('waferType', $waferType);
        $this->set('_serialize', ['waferType']);
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add() {
        $this->authCheckManual('wafer_type_access');
        $user = $this->request->session()->read('Auth.User');
        /* // move to common traits
        if (!in_array($user['user_role_id'], Configure::read('wafer_type_access'))) {
            //$this->redirect(['controller' => 'dashboard', 'action' => 'index']);
            $this->redirect(['controller'=>'NewsAnnouncements','action' => 'index']);
        }*/
        /** Sites */
        $japan_id = Configure::read('japan_id');

        $businessUnitId = $this->Auth->user('business_unit');
        $this->loadModel('BusinessUnits');
        $sites = $this->BusinessUnits->find()->select(['Sites.id','Sites.currency_symbol'])->contain(['Sites'])->where(['BusinessUnits.id' => $businessUnitId])->hydrate(false)->first();
        $show_fileds = true;
        $selectedSites = '';
        $currencySymbol = "";
        if(!empty($sites)){
            $selectedSites = $sites['site']['id'];
            $currencySymbol = $sites['site']['currency_symbol'];
            if($japan_id){
                foreach($japan_id as $k => $japan){
                    if($japan == $selectedSites){
                        $show_fileds = false;
                    }
                }
            }
        }
        
        $japanids = implode(',',$japan_id);
        /** Sites */

        $userid = $this->Auth->user('id');
        $waferType = $this->WaferTypes->newEntity();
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
            $waferType = $this->WaferTypes->patchEntity($waferType, $this->request->getData());
            $waferType->created_by = $userid;
            if($user['user_role_id'] != 5)
            {
                 $waferType->organization = $user['business_unit'];
            }
           // pr($waferType);
           // die();
            $last_wafer = $this->WaferTypes->save($waferType);
           // pr($waferType);
           //  die();
            if($last_wafer)
            {
            if ($last_wafer->id) {
                //$this->History->waferTypeHistory($last_wafer->id);
                $this->Flash->success(__('The wafer type has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            }
            $this->Flash->error(__('The wafer type could not be saved. Please, try again.'));
        }
        $this->set(compact('waferType','user', 'selectedSites', 'japanids', 'currencySymbol'));
        $this->set('_serialize', ['waferType']);
    }
    
   

    /**
     * Edit method
     *
     * @param string|null $id Wafer Type id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null) {
        $this->authCheckManual('wafer_type_access');
        $user = $this->request->session()->read('Auth.User');
        $waferType = $this->WaferTypes->get($id, [
            'contain' => ['Sites']
        ]);
        
        $refer_url = [];
        $search_history = $this->request->session()->read('search_history');
        if(!empty($search_history)){
            if(isset($search_history['wafer_listing']) && !empty($search_history['wafer_listing'])){
                $refer_url = $search_history['wafer_listing'];
            }
        }
        
      //  print_r($waferType); die();
        $selectedSites = '';
        $selectedSites = $waferType['site_id'];

        /** Sites */
        $japan_id = Configure::read('japan_id');

        $businessUnitId = $this->Auth->user('business_unit');
        $this->loadModel('BusinessUnits');
        $sites = $this->BusinessUnits->find()->select(['Sites.id','Sites.currency_symbol'])->contain(['Sites'])->where(['BusinessUnits.id' => $businessUnitId])->hydrate(false)->first();
        $show_fileds = true;
        $UserSites = '';
        $currencySymbol = "";
        if(!empty($sites)){
            $UserSites = $sites['site']['id'];
            $currencySymbol = $waferType['site']['currency_symbol'];
            if($japan_id){
                foreach($japan_id as $k => $japan){
                    if($japan == $selectedSites){
                        $show_fileds = false;
                    }
                }
            }
        }
       
        $japanids = implode(',',$japan_id);
        /** Sites */

        if($waferType->organization != $user['business_unit']){
            //return $this->redirect(['action' => 'index']);
        }
         /** chahat */
    /*    if($waferType->site_id != $UserSites && !in_array($user['user_role_id'], Configure::read('organization_drop_access'))) {
            $this->redirect(['action' => 'index']);
            $this->Flash->error(__('You do not have permission to access this location. Please, try again.'));
        } */
        if ($this->request->is(['patch', 'post', 'put'])) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
                die;
            }
            $waferType = $this->WaferTypes->patchEntity($waferType, $this->request->getData());
            $waferType->modified_by = $user['id'];
            if($user['user_role_id'] != 5)
            {
                 $waferType->organization = $user['business_unit'];
            }
            
            $last_wafer = $this->WaferTypes->save($waferType);
            if ($last_wafer->id) {
                // $this->History->waferTypeHistory($last_wafer->id);
                $this->Flash->success(__('The wafer type has been saved.'));

                //return $this->redirect(['action' => 'index']);
                if($refer_url){                    
                    return $this->redirect(['action' => 'index','?' => $refer_url]);
                }else{
                    return $this->redirect(['action' => 'index']);
                }
            }
            $this->Flash->error(__('The wafer type could not be saved. Please, try again.'));
        }
        $this->set(compact('waferType','user','japanids', 'selectedSites', 'currencySymbol','UserSites','refer_url'));
        $this->set('_serialize', ['waferType']);
    }
    
    public function history($id = null,$historyid = null) {
        if(empty($id)){
            return $this->redirect(['controller' => 'WaferTypes', 'action' => 'index']);
        }
        
        $user = $this->request->session()->read('Auth.User');
        $waferType = $this->WaferTypes->get($id, [
            'contain' => []
        ]);
       
        if (in_array($user['user_role_id'], Configure::read('organization_drop_access')))
        {
            $bu_abbr = $this->BusinessUnits->find('list',['keyField' => 'id','valueField'=>'name'])->where(['BusinessUnits.status'=>0]);          
            $bu_abbr = $bu_abbr->toArray(); 
        }
        
        $this->loadModel('WaferTypeHistory');
        $wafer_type_history_list = $this->WaferTypeHistory->find()->contain([])->where(['wafer_type_id' => $id])->order(['id' => 'DESC'])->hydrate(false)->toArray();
        $nextHistory = $this->WaferTypeHistory->find()->select(['Id'=>'id','Created'=>'created','Modified'=>'modified'])->where(['id !='=>$historyid, 'id >=' => $historyid,'wafer_type_id' => $id])->limit(1)->order(['id' => 'ASC'])->hydrate(false)->toArray();
        
        $compare_result = array();
        if($historyid){
            if(!empty($nextHistory)){
                $historyIdNext = $nextHistory[0]['Id'];
                $current_data_compare = $this->WaferTypeHistory->get($historyIdNext, ['contain' => []])->toArray();
                $history_data_compare = $this->WaferTypeHistory->get($historyid, ['contain' => []])->toArray();
                $wafer_type_history = $this->WaferTypeHistory->get($historyid, ['contain' => []])->toArray();
                $compare_result = array_diff_assoc($history_data_compare,$current_data_compare);
                $waferType = $this->WaferTypeHistory->get($historyIdNext, ['contain' => []]);
            }   
        }
        
        $this->loadModel('Users');
        $allUsers = $this->Users->find('list', ['keyField' => 'id','valueField'=> function($row) { return $row['first_name'] . ' ' . $row['last_name'];}])->hydrate(false)->toArray();
        
        $this->set(compact('waferType','user','compare_result','bu_abbr','wafer_type_history','wafer_type_history_list','historyid','allUsers'));
        $this->set('_serialize', ['waferType']);
    }
    /**
     * Delete method
     *
     * @param string|null $id Wafer Type id.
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
        $waferType = $this->WaferTypes->get($id);
        $data['status'] = 2;
        $waferTypes = $this->WaferTypes->patchEntity($waferType, $data);
        $waferType->modified_by = $user['id'];
        $last_wafer = $this->WaferTypes->save($waferType);
        if ($last_wafer->id) {
            //$this->History->waferTypeHistory($last_wafer->id);
            $this->Flash->success(__('The wafer type has been deleted.'));
        } else {
            $this->Flash->error(__('The wafer type could not be deleted. Please, try again.'));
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
            $where['wafer_type'] = $name;
            $where['site_id'] = $site_id;
            $where['id !='] = $id;
        }
        else
        {
            $where['wafer_type'] = $name;
            $where['site_id'] = $site_id;
        }
            
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        if($this->WaferTypes->find()->where([$where])->count() > 0)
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

		$import_folder = 'wafer_types';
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
								 
								if($headCount!=5){
									throw new Exception("Invalid file template");
								}else{	
                                     
                                    $this->loadModel('Sites');
                                    $all_sites = $this->Sites->find('all')->select(['id','site_name'=>'lower(site_name)'])->where(['status'=>0])->hydrate(false)->toArray(); 
                                    							
									foreach($sheetData as $k=>$v){
										
										if( 
											empty(trim($v[0])) && 
											empty(trim($v[1])) && 
											empty(trim($v[2])) && 
											empty(trim($v[3])) && 
											empty(trim($v[4]))
											 
										){
											unset($sheetData[$k]);
											continue;//skip the row if all columns are empty
										}
                                        
										$err = '';
                                        $id = null;
                                        $wafer_type = (isset($v[0]) && trim($v[0]) != '') ? trim($v[0]) : null;
                                        $part_no = (isset($v[1]) && trim($v[1]) != '') ? trim($v[1]) : null;
                                        $cost = (isset($v[2]) && trim($v[2]) != '') ? trim($v[2]) : null;
                                        $site = (isset($v[3]) && trim($v[3]) != '') ? strtolower(trim($v[3])) : null;
                                        $description = (isset($v[4]) && trim($v[4]) != '') ? trim($v[4]) : '';

                                                                                

																				 
										/** Validating Data */										
										$err .= (is_null($site))?'Site name is required, ':''; 
										$err .= (is_null($wafer_type))?'Wafer type is required, ':'';										
										$err .= (is_null($part_no))?'Wafer part number is required, ':'';										
										$err .= (is_null($cost))?'Cost is required, ':'';										
                                        
                                        $err .= $this->str_len('Wafer type',$wafer_type,255);
                                        $err .= $this->str_len('Wafer part number',$part_no,255);
                                         
                                        if(!is_null($id)){
											$checkDuplicate = $this->searchArray($sheetData,[0=>$id]);
											$err .= (count($checkDuplicate)>1)?'Duplicate ID in sheet, ':''; 
										}
                                        

										$checkDuplicate = $this->searchArray($sheetData,[3=>$site,0=>$wafer_type]);
                                       


										$err .= (count($checkDuplicate)>1)?'Duplicate wafer type in sheet, ':''; 

                                        
                                        $checkSiteId = $this->searchArray($all_sites,['site_name'=>$site]);
                                        $err .= (count($checkSiteId)==0)?'Invalid site name, ':'';	
                                        $site_id = (!empty($checkSiteId))?$checkSiteId[0]['id']:0; 
                                        

										if(trim($err)!=''){ $error++; $err = rtrim($err,', ');}
										$sheetData[$k]['errors'] = $err;
										/** //Validating Data */

										 

                                        $chk_by_title = $this->WaferTypes->find('all')->select(['id'])->where(['status !=' => 2, 'site_id' => $site_id, 'wafer_type' => $wafer_type])->first();


										/** Setting data array  */ 
										if(empty($chk_by_title)){
											$Data_to_insert[] = [
                                                'organization' => $org_id,
                                                'site_id'=> $site_id,
												'wafer_type'=> $wafer_type,
												'description'=> $description,
												'cost'=> $cost,
												'waferid'=> $part_no,
												'status'=> 0,
												'created_by'=> $current_user_id 
											];
											 										
										}else{
											$Data_to_update[] = [
												'id' => $chk_by_title->id,
												'organization' => $org_id,
                                                'site_id'=> $site_id,
												'wafer_type'=> $wafer_type,
												'description'=> $description,
												'cost'=> $cost,
                                                'status'=> 0,
												'waferid'=> $part_no,												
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
                                                'UPDATE wafer_types SET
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

                                                $entity =  $this->WaferTypes->newEntities($Data_to_insert);                                      
                                                $result = $this->WaferTypes->saveMany($entity);                                                   
											}
											/** //Adding new records */

                                             
											foreach($Data_to_update as $kk=>$vv){
                                                /** Check and insert if first entry not exist in history */ 
                                                $this->History->check_previous_history('WaferTypes','id',$vv['id'],'WaferTypeHistory','wafer_type_id',$vv['id']);
                                                /** Check and insert if first entry not exist in history */

												/** Saving single product */
												$entity =  $this->WaferTypes->find('all')->where(['id'=>$vv['id']])->first();
                                                $patched = $this->WaferTypes->patchEntity($entity, $vv);    
                                                $result = $this->WaferTypes->save($patched);                                                                                                 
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
	// 	$current_user_id = $this->Auth->user('id');
    //     $user_business_unit = $this->Auth->user('business_unit');
    //     $org_id = ((int)$user_business_unit>0)?$user_business_unit:null;

	// 	$import_folder = 'wafer_types';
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
								 
	// 							if($headCount!=6){
	// 								throw new Exception("Invalid file template");
	// 							}else{	
                                     
    //                                 $this->loadModel('Sites');
    //                                 $all_sites = $this->Sites->find('all')->select(['id','site_name'=>'lower(site_name)'])->where(['status'=>0])->hydrate(false)->toArray(); 
                                    							
	// 								foreach($sheetData as $k=>$v){
										
	// 									if( 
	// 										empty(trim($v[0])) && 
	// 										empty(trim($v[1])) && 
	// 										empty(trim($v[2])) && 
	// 										empty(trim($v[3])) && 
	// 										empty(trim($v[4])) && 
	// 										empty(trim($v[5]))  
											 
	// 									){
	// 										unset($sheetData[$k]);
	// 										continue;//skip the row if all columns are empty
	// 									}
                                        
	// 									$err = '';
	// 									$id = (isset($v[0]) && trim($v[0])!='')?trim($v[0]):null;
	// 									$wafer_type = (isset($v[1]) && trim($v[1])!='')?trim($v[1]):null;
	// 									$part_no = (isset($v[2]) && trim($v[2])!='')?trim($v[2]):null;
	// 									$cost = (isset($v[3]) && trim($v[3])!='')?trim($v[3]):null;
	// 									$site = (isset($v[4]) && trim($v[4])!='')?strtolower(trim($v[4])):null;
	// 									$description = (isset($v[5]) && trim($v[5])!='')?trim($v[5]):'';
										
										 

																				 
	// 									/** Validating Data */										
	// 									$err .= (is_null($site))?'Site name is required, ':''; 
	// 									$err .= (is_null($wafer_type))?'Wafer type is required, ':'';										
	// 									$err .= (is_null($part_no))?'Wafer part number is required, ':'';										
	// 									$err .= (is_null($cost))?'Cost is required, ':'';										
                                        
    //                                     $err .= $this->str_len('Wafer type',$wafer_type,255);
    //                                     $err .= $this->str_len('Wafer part number',$part_no,255);
                                         
    //                                     if(!is_null($id)){
	// 										$checkDuplicate = $this->searchArray($sheetData,[0=>$id]);
	// 										$err .= (count($checkDuplicate)>1)?'Duplicate ID in sheet, ':''; 
	// 									}
                                        

	// 									$checkDuplicate = $this->searchArray($sheetData,[1=>$site,2=>$wafer_type]);
	// 									$err .= (count($checkDuplicate)>1)?'Duplicate wafer type in sheet, ':''; 

    //                                     $checkSiteId = $this->searchArray($all_sites,['site_name'=>$site]);
    //                                     $err .= (count($checkSiteId)==0)?'Invalid site name, ':'';	
    //                                     $site_id = (!empty($checkSiteId))?$checkSiteId[0]['id']:0; 
                                        
                                        
    //                                     $checkNameInDB = 1;
    //                                     if(!is_null($id)){
    //                                         $chk_by_id = $this->WaferTypes->find('all')->select(['id'])->where(['status !='=>2,'id'=>$id])->hydrate(false)->toArray();  
    //                                         $err .= (empty($chk_by_id))?'Invalid ID, ':'';
    //                                         $checkNameInDB = (empty($chk_by_id))?0:1;
    //                                     }
    //                                     if($checkNameInDB==1){
    //                                         $chk_by_title = $this->WaferTypes->find('all')->select(['id'])->where(['status !='=>2,'site_id'=>$site_id,'wafer_type'=>$wafer_type])->hydrate(false)->toArray();  
    //                                         if(!empty($chk_by_title)){
    //                                             $err .= ($chk_by_title[0]['id']!=(int)$id)?'Wafer type already exist in DB, ':'';
    //                                         }                                           
    //                                     }
                                        
                                        

	// 									if(trim($err)!=''){ $error++; $err = rtrim($err,', ');}
	// 									$sheetData[$k]['errors'] = $err;
	// 									/** //Validating Data */

										 


	// 									/** Setting data array  */ 
	// 									if(is_null($id)){
	// 										$Data_to_insert[] = [
    //                                             'organization' => $org_id,
    //                                             'site_id'=> $site_id,
	// 											'wafer_type'=> $wafer_type,
	// 											'description'=> $description,
	// 											'cost'=> $cost,
	// 											'waferid'=> $part_no,
	// 											'status'=> 0,
	// 											'created_by'=> $current_user_id 
	// 										];
											 										
	// 									}else{
	// 										$Data_to_update[] = [
	// 											'id' => $id,
	// 											'organization' => $org_id,
    //                                             'site_id'=> $site_id,
	// 											'wafer_type'=> $wafer_type,
	// 											'description'=> $description,
	// 											'cost'=> $cost,
	// 											'waferid'=> $part_no,												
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

    //                                             $entity =  $this->WaferTypes->newEntities($Data_to_insert);                                      
    //                                             $result = $this->WaferTypes->saveMany($entity);                                                   
	// 										}
	// 										/** //Adding new records */

                                             
	// 										foreach($Data_to_update as $kk=>$vv){
    //                                             /** Check and insert if first entry not exist in history */ 
    //                                             $this->History->check_previous_history('WaferTypes','id',$vv['id'],'WaferTypeHistory','wafer_type_id',$vv['id']);
    //                                             /** Check and insert if first entry not exist in history */

	// 											/** Saving single product */
	// 											$entity =  $this->WaferTypes->find('all')->where(['id'=>$vv['id']])->first();
    //                                             $patched = $this->WaferTypes->patchEntity($entity, $vv);                                                  
    //                                             $result = $this->WaferTypes->save($patched);                                                                                                 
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
        $this->loadModel('WaferTypeHistory');
        $history_data = $this->WaferTypeHistory->find('all')
                        ->select([
                            'WaferTypeHistory.id',                            
                            'WaferTypeHistory.wafer_type_id',                            
                            'WaferTypeHistory.site_id',                            
                            'WaferTypeHistory.wafer_type',                            
                            'WaferTypeHistory.description',                            
                            'WaferTypeHistory.cost',                            
                            'WaferTypeHistory.waferid',                            
                            'new_records'=>"(select count(id) from wafer_type_history where wafer_type_history.wafer_type_id = WaferTypeHistory.wafer_type_id and id > WaferTypeHistory.id)"
                            ])                         
                        ->contain([
                            'Sites'=>function($q){ return $q->select(['id','site_name']);}
                            ])->where(['WaferTypeHistory.import_log_id'=>$ImportLogId]);//->hydrate(false)->toArray();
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

function rollBackSingleRecordNew($h_id, $recordUpdated, $ImportLogId, $type)
{

    $current_user_id = $this->Auth->user('id');
    $this->loadModel('WaferTypeHistory');
    if($this->view_only == 2){
        $refer_url = $this->referer('/', true); 
        return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
        die;
    }
    $current_record = $this->WaferTypeHistory->find('all')->where(['id' => $h_id])->first();
    if ($type !== 'new_insert') {
        $data = [
                'site_id' => $current_record->site_id,
                'wafer_type' => $current_record->wafer_type,                              
                'description' => $current_record->description,                              
                'cost' => $current_record->cost,  
                'waferid' => $current_record->waferid,  
                'part_number' => $current_record->part_number,  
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
    $mainDBrecord = $this->WaferTypes->find('all')->where(['id' => $current_record->wafer_type_id])->first();
    if ($mainDBrecord) {
        $patched = $this->WaferTypes->patchEntity($mainDBrecord, $data);

        $result = $this->WaferTypes->save($patched);
        if ($result) {

            $recordUpdated++;
        }
    }
    return $recordUpdated;

}

function rollBackSheet($ImportLogId)
{
    $current_user_id = $this->Auth->user('id');
    $this->loadModel('WaferTypeHistory');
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
    $order_data = $this->WaferTypes->find('all')
        ->where(['import_log_id >' => $ImportLogId, 'status' => 0])->hydrate(false)->toArray();

    if (!empty($order_data)) {
        $ss = 'UPDATE wafer_type_history SET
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
    $history_data = $this->WaferTypeHistory->find('all')
        ->where(['import_log_id' => $ImportLogId, 'status' => 0])->hydrate(false)->toArray();

    $history_data_deleted = $this->WaferTypeHistory->find('all')
        ->select(['id'])
        ->where(['deleted_by_import_id' => $ImportLogId, 'status' => 2])->hydrate(false)->toArray();
    $aa = array_merge($history_data, $history_data_deleted);

    if (!empty($aa)) {

        try {
            $recordUpdated = 0;
            foreach ($aa as $k => $v) {
                $h_id = $v['id'];
                $type = (isset($v['wafer_type_id'])) ? 'new_insert' : 'existing';
                if (isset($v['wafer_type_id']) && in_array($v['wafer_type_id'], $newArray)) {
                    continue;
                }
                $recordUpdated = $this->rollBackSingleRecordNew($h_id, $recordUpdated, $ImportLogId, $type);
                if (isset($v['wafer_type_id'])) {
                    array_push($newArray, $v['wafer_type_id']);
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
    //     $this->loadModel('WaferTypeHistory');
    //     $history_data = $this->WaferTypeHistory->find('all')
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
        $this->loadModel('WaferTypeHistory');
        if($this->view_only == 2){
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
            die;
        }
        $current_record = $this->WaferTypeHistory->find('all')->where(['id'=>$h_id])->first(); 
        $last_record = $this->WaferTypeHistory->find('all')->where(['id <'=>$h_id,'wafer_type_id'=>$current_record->wafer_type_id])->order(['id'=>'desc'])->first(); 
            
        if($last_record){
            $data = [                      
                'site_id' => $last_record->site_id,
                'wafer_type' => $last_record->wafer_type,                              
                'description' => $last_record->description,                              
                'cost' => $last_record->cost,  
                'waferid' => $last_record->waferid,  
                'part_number' => $last_record->part_number,  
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
        $mainDBrecord = $this->WaferTypes->find('all')->where(['id'=>$current_record->wafer_type_id])->first();
        if($mainDBrecord){
            $patched = $this->WaferTypes->patchEntity($mainDBrecord, $data);                             
                
            $result = $this->WaferTypes->save($patched);
            if($result){
                    
                $recordUpdated++;
            }
        }
        return $recordUpdated;
    }

    function sampleFile(){
        $header_data = [
            // 'ID',
            'Wafer Type (Required)',
            'Wafer Part Number (Required)',
            'Cost (Required)',
            'Site Name (Required)',
            'Description (Optional)'
        ];
        $this->export_sheet($header_data,'wafer_types_sample_template');
        exit;
    }
    /** //Import Process */


    /** Import Process New */
    public function exportData(){
        $this->waferTypeExport();
        $template = '/Admin/WaferTypes/wafer_type_export';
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
        $user_business_unit = $this->Auth->user('business_unit');
        $org_id = ((int)$user_business_unit>0)?$user_business_unit:null;

		$import_folder = 'wafer_types';
		$Data_to_insert = [];		 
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
								 
								if($headCount!=5){
									throw new Exception("Invalid file template");
								}else{
                                    $this->loadModel('Sites');
                                    $all_sites = $this->Sites->find('all')->select(['id','site_name'=>'lower(site_name)'])->where(['status'=>0])->hydrate(false)->toArray(); 
                                    							
									foreach($sheetData as $k=>$v){
										
										if( 
											empty(trim($v[0])) && 
											empty(trim($v[1])) && 
											empty(trim($v[2])) && 
											empty(trim($v[3])) && 
											empty(trim($v[4]))   
											 
										){
											unset($sheetData[$k]);
											continue;//skip the row if all columns are empty
										}
                                        
										$err = '';
										$id = null;
										$wafer_type = (isset($v[0]) && trim($v[0])!='')?trim($v[0]):null;
										$part_no = (isset($v[1]) && trim($v[1])!='')?trim($v[1]):null;
										$cost = (isset($v[2]) && trim($v[2])!='')?trim($v[2]):null;
										$site = (isset($v[3]) && trim($v[3])!='')?strtolower(trim($v[3])):null;
										$description = (isset($v[4]) && trim($v[4])!='')?trim($v[4]):'';
										
										 

																				 
										/** Validating Data */										
										$err .= (is_null($site))?'Site name is required, ':''; 
										$err .= (is_null($wafer_type))?'Wafer type is required, ':'';										
										$err .= (is_null($part_no))?'Wafer part number is required, ':'';										
										$err .= (is_null($cost))?'Cost is required, ':'';										
                                        
                                        $err .= $this->str_len('Wafer type',$wafer_type,255);
                                        $err .= $this->str_len('Wafer part number',$part_no,255);
                                         
                                         
                                        

										$checkDuplicate = $this->searchArray($sheetData,[1=>$site,2=>$wafer_type]);
										$err .= (count($checkDuplicate)>1)?'Duplicate wafer type in sheet, ':''; 

                                        $checkSiteId = $this->searchArray($all_sites,['site_name'=>$site]);
                                        $err .= (count($checkSiteId)==0)?'Invalid site name, ':'';	
                                        $site_id = (!empty($checkSiteId))?$checkSiteId[0]['id']:0;                                      
                                         

										if(trim($err)!=''){ $error++; $err = rtrim($err,', ');}
										$sheetData[$k]['errors'] = $err;
										/** //Validating Data */

										 


										/** Setting data array  */ 
										 $Data_to_insert[] = [
                                                'organization' => $org_id,
                                                'site_id'=> $site_id,
												'wafer_type'=> $wafer_type,
												'description'=> $description,
												'cost'=> $cost,
												'waferid'=> $part_no,
												'status'=> 0,
												'created_by'=> $current_user_id 
											];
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
                                                'UPDATE wafer_types SET 
                                               prev_status= status,
                                               modified_by = '.$current_user_id.', 
                                               deleted_by_import_id = '.$import_log_id.', 
                                               modified = "'.date('Y-m-d H:i:s').'", 
                                               status = 2 
                                               where status != 2'
                                            ); 
                                            /** //Soft Delete currently active records */

                                            /** Adding new records */
											if(!empty($Data_to_insert)){
												$entity =  $this->WaferTypes->newEntities($Data_to_insert);												  
                                                $result = $this->WaferTypes->saveMany($entity);                                                
											}
											/** //Adding new records */
											 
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
        $template = '/Admin/WaferTypes/Import/import_data';
        $this->render($template);
    }
    function importDataHistory(){
        $template = '/Admin/WaferTypes/Import/import_data_history';
        $this->render($template);
    }
    function rollBackSheetData($ImportLogId){
        $current_user_id = $this->Auth->user('id'); 
        $this->loadModel('ImportLogs');
        $this->loadModel('WaferTypes');
        $this->loadModel('WaferTypeHistory');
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
            'UPDATE wafer_types SET 
                prev_status= status,
                modified_by = '.$current_user_id.', 
                import_log_id = null, 
                deleted_by_import_id = null, 
                modified = "'.date('Y-m-d H:i:s').'", 
                status = 2 
                where status != 2'
            );
            
            $records = $this->WaferTypeHistory->find('list', ['keyField' => 'wafer_type_id', 'valueField' => 'wafer_type_id'])->where(['deleted_by_import_id' => $ImportLogId])->hydrate(false)->toArray();   
            $records = !empty($records)?implode(',',$records):'';
        if($records!=''){
            $connection = ConnectionManager::get('default');         
           $stmt = $connection->execute(
            'UPDATE wafer_types SET 
                status= prev_status,
                modified_by = '.$current_user_id.', 
                import_log_id = null, 
                deleted_by_import_id = null, 
                modified = "'.date('Y-m-d H:i:s').'"
                where id in ('.$records.')'
            );   
        }          
        $this->Flash->success(__('Success!!! Selected sheet has been rolled back'));                
        return $this->redirect(['action' => 'importDataHistory']);                 
         
    }
    function viewDataImportHistory($ImportLogId){
        
        $this->loadModel('WaferTypeHistory');
         
        $condition['WaferTypeHistory.import_log_id'] = $ImportLogId;            
        $new_values = $this->WaferTypeHistory->find()->contain([
                            'Sites'=>function($q){ return $q->select(['id','site_name']);}
                            ])->where($condition)->hydrate(false)->toArray(); 
            
        $condition = [];    
        $condition['WaferTypeHistory.deleted_by_import_id'] = $ImportLogId;            
        $old_values = $this->WaferTypeHistory->find()->contain([
                            'Sites'=>function($q){ return $q->select(['id','site_name']);}
                            ])->where($condition)->hydrate(false)->toArray();     
                         
        $this->set(compact('new_values','old_values')); 
        $template = '/Admin/WaferTypes/Import/view_data_import_history';
        $this->render($template);
    }

    

    function sampleDataFile(){
         $header_data = [             
            // 'ID',
            'Wafer Type (Required)',
            'Wafer Part Number (Required)',
            'Cost (Required)',
            'Site Name (Required)',
            'Description (Optional)'
        ];
        $this->export_sheet($header_data,'wafer_types_sample_template');
        exit;
    }
    /** //Import Process New */

}
