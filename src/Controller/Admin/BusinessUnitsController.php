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
//use PHPExcel;
//use PHPExcel_Writer_Excel2007;
//use PHPExcel_Worksheet_Drawing;
//use PHPExcel_Worksheet_PageSetup;
//use PHPExcel_Chart_DataSeries;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
/**
 * BusinessUnits Controller
 *
 * @property \App\Model\Table\BusinessUnitsTable $BusinessUnits
 *
 * @method \App\Model\Entity\BusinessUnit[] paginate($object = null, array $settings = [])
 */
class BusinessUnitsController extends AppController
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
        //$this->authorizeCheck(); // move to common trait
        if(!$this->request->is('ajax')){
            $this->authCheckManual('bu_manage_access');
        }
        
    }
    /**
     * Index method
     *
     * @return \Cake\Http\Response|void
     */
    public function index()
    {
        $organizations = $this->BusinessUnits->find()->contain(['sites'])->where(['BusinessUnits.status !=' => 2]);
        $this->paginate = [
            'maxLimit' => Configure::read('listing_rows'),
            'limit' => Configure::read('listing_rows'),
        ];
        $businessUnits = $this->paginate($organizations);
        $this->loadModel('BusinessUnitHistory');
        $history_data = $this->BusinessUnitHistory->find('list',['keyField' => 'id','valueField'=>'business_unit_id'])->select('business_unit_id')->hydrate(false)->toArray();
        $business_unit_history = array();
        if(!empty($history_data)){
            $valsCount = array_count_values($history_data);
            $business_unit_history = array_unique($history_data);
        }
        $this->set(compact('businessUnits','business_unit_history','valsCount'));
    }
    
    public function businessUnitExportNew(){
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);

        $user = $this->Auth->user();
        $user_role_id = $user['user_role_id'];
        $access = Configure::read('export_menu_access');
        $condition = array();
        if (in_array($user_role_id, $access)) {
            $condition['BusinessUnits.status !='] = 2;
            $alldata = $this->BusinessUnits->find()->contain(['Sites'])->where($condition)->order(['BusinessUnits.id'=> 'ASC'])->hydrate(false)->toArray();
            /* To export Excel */
            $excel2 = new Spreadsheet();

            $excel2->getActiveSheet()->getStyle("A1:Q1")->getFont()->setBold(true);

            foreach(range('B','Q') as $columnID) {
                $excel2->getActiveSheet()->getColumnDimension($columnID)
                    ->setAutoSize(true);
            }

            $worksheet = $excel2->setActiveSheetIndex(0);

            $header = ['ID','Name','Abbreviated Name','Site Name','Telephone Number','Fax Number','Physical Street Address','Physical Postal Code','Physical State','Physical City','Physical Town','Shipping Postal Code','Shipping State','Shipping City','Shipping Town','Shipping Street Address','Project Code'];

            $l = sizeof($header);
            $k = 0;
            for ($i = 1; $i <= $l; $i++) {
                $worksheet->setCellValueByColumnAndRow($i, 1, $header[$k]);
                $k++;
            }


            $i = 0;
            $j = 0;

            foreach ($alldata as $k => $v) { 
                
                $worksheet->setCellValueByColumnAndRow($j + 1, ($i + 2), $v['id']);
                $worksheet->setCellValueByColumnAndRow($j + 2, ($i + 2), $v['name']);
                $worksheet->setCellValueByColumnAndRow($j + 3, ($i + 2), $v['abbreviated_name']);
                $worksheet->setCellValueByColumnAndRow($j + 4, ($i + 2), $v['site']['site_name']);
                $worksheet->setCellValueByColumnAndRow($j + 5, ($i + 2), $v['telephone_number']);
                $worksheet->setCellValueByColumnAndRow($j + 6, ($i + 2), $v['fax_number']);
                $worksheet->setCellValueByColumnAndRow($j + 7, ($i + 2), $v['physical_street_address']);
                $worksheet->setCellValueByColumnAndRow($j + 8, ($i + 2), $v['physical_postal_code']);
                $worksheet->setCellValueByColumnAndRow($j + 9, ($i + 2), $v['physical_state']);
                $worksheet->setCellValueByColumnAndRow($j + 10, ($i + 2), $v['physical_city']);
                $worksheet->setCellValueByColumnAndRow($j + 11, ($i + 2), $v['physical_town']);
                $worksheet->setCellValueByColumnAndRow($j + 12, ($i + 2), $v['shipping_postal_code']);
                $worksheet->setCellValueByColumnAndRow($j + 13, ($i + 2), $v['shipping_state']);
                $worksheet->setCellValueByColumnAndRow($j + 14, ($i + 2), $v['shipping_city']);
                $worksheet->setCellValueByColumnAndRow($j + 15, ($i + 2), $v['shipping_town']);
                $worksheet->setCellValueByColumnAndRow($j + 16, ($i + 2), $v['shipping_street_address']);
                $project_code = ($v['project_code_required'] == 0) ? "Yes" :  "No";
                $worksheet->setCellValueByColumnAndRow($j + 17, ($i + 2), $project_code);
                $i++;
            }

            $objWriter = IOFactory::createWriter($excel2, 'Xlsx');

            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment;filename="OrganizationsExcel.xlsx"');
            header('Cache-Control: max-age=0');

            $objWriter->save('php://output');

            exit;
        }else{
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(['action' => 'index']);
        }
    //    $this->set(compact('alldata'));
        
    }
    public function businessUnitExport(){
        $user = $this->Auth->user();
        $user_role_id = $user['user_role_id'];
        $access = Configure::read('export_menu_access');
        $condition = array();
        if (in_array($user_role_id, $access)) {
            $condition['BusinessUnits.status !='] = 2;
            $alldata = $this->BusinessUnits->find()->contain(['Sites'])->where($condition)->order(['BusinessUnits.id'=> 'ASC'])->hydrate(false)->toArray();
//            pr($alldata);
//            die();
        }else{
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(['action' => 'index']);
        }
        $this->set(compact('alldata'));
        
    }
    
    /**
     * View method
     *
     * @param string|null $id Business Unit id.
     * @return \Cake\Http\Response|void
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $businessUnit = $this->BusinessUnits->get($id, [
            'contain' => ['Departments', 'Tools']
        ]);

        $this->set('businessUnit', $businessUnit);
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $current_user = $this->Auth->user();
        $this->loadModel('Sites');
        $sites = $this->Sites->find('list', ['keyField' => 'id', 'valueField' => 'site_name'])->where(['status' => 0])->hydrate(false)->toArray();
        $userid = $current_user['id'];
        $businessUnit = $this->BusinessUnits->newEntity();
        if ($this->request->is('post')) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
            }
            //pr($this->request->getData());
            $data = $this->request->getData();
            $businessUnit = $this->BusinessUnits->patchEntity($businessUnit, $this->request->getData());
            if(!isset($data['project_code_required'])){
                $businessUnit->project_code_required = 1;
            }

            // if(!isset($data['is_outside_japan'])){
            //     $businessUnit->is_outside_japan = 1;
            // }
            $businessUnit->created_by = $userid;
            if ($this->BusinessUnits->save($businessUnit)) {
                $this->Flash->success(__('The business unit has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The business unit could not be saved. Please, try again.'));
        }
        $this->set(compact('businessUnit','sites'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Business Unit id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $current_user = $this->Auth->user();
        $userid = $current_user['id'];
        $businessUnit = $this->BusinessUnits->get($id, [
            'contain' => []
        ]);
        $this->loadModel('Sites');
        $sites = $this->Sites->find('list', ['keyField' => 'id', 'valueField' => 'site_name'])->where(['status' => 0])->hydrate(false)->toArray();
        if ($this->request->is(['patch', 'post', 'put'])) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
            }
            $data = $this->request->getData();
              
            $businessUnit = $this->BusinessUnits->patchEntity($businessUnit, $this->request->getData());
            if(!isset($data['project_code_required'])){
                $businessUnit->project_code_required = 1;
            }
            // if(!isset($data['is_outside_japan'])){
            //     $businessUnit->is_outside_japan = 1;
            // }
             
            $businessUnit->modified_by = $userid;
            if ($this->BusinessUnits->save($businessUnit)) {
                $this->Flash->success(__('The business unit has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The business unit could not be saved. Please, try again.'));
        }
        $this->set(compact('businessUnit','sites'));
    }
    
    public function history($id = null,$historyid = null)
    {
        if(empty($id)){
            return $this->redirect(['controller' => 'BusinessUnits', 'action' => 'index']);
        }
        
        $businessUnit = $this->BusinessUnits->get($id, [
            'contain' => []
        ]);
        
        $this->loadModel('BusinessUnitHistory');
        $business_unit_history_list = $this->BusinessUnitHistory->find()->contain([])->where(['business_unit_id' => $id])->order(['id' => 'DESC'])->hydrate(false)->toArray();
        $nextHistory = $this->BusinessUnitHistory->find()->select(['Id'=>'id','Created'=>'created','Modified'=>'modified'])->where(['id !='=>$historyid, 'id >=' => $historyid,'business_unit_id' => $id])->limit(1)->order(['id' => 'ASC'])->hydrate(false)->toArray();
        
        $compare_result = array();
        if($historyid){
            if(!empty($nextHistory)){
                $historyIdNext = $nextHistory[0]['Id'];
                $current_data_compare = $this->BusinessUnitHistory->get($historyIdNext, ['contain' => []])->toArray();
                $history_data_compare = $this->BusinessUnitHistory->get($historyid, ['contain' => []])->toArray();
                $business_unit_history = $this->BusinessUnitHistory->get($historyid, ['contain' => []])->toArray();
                $compare_result = array_diff_assoc($history_data_compare,$current_data_compare);
                $businessUnit = $this->BusinessUnitHistory->get($historyIdNext, ['contain' => []]);
            }
        }
        
        $this->loadModel('Users');
        $allUsers = $this->Users->find('list', ['keyField' => 'id','valueField'=> function($row) { return $row['first_name'] . ' ' . $row['last_name'];}])->hydrate(false)->toArray();
            
        $this->set(compact('businessUnit','historyid','compare_result','business_unit_history','allUsers','business_unit_history_list'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Business Unit id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $current_user = $this->Auth->user();
        $userid = $current_user['id'];
        $this->request->allowMethod(['post', 'delete']);
        if($this->view_only == 2){
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
        }
        $businessUnit = $this->BusinessUnits->get($id);
        $data['status'] = 2;
        $data['name'] = $businessUnit->name."_deleted".$id;
        $data['abbreviated_name'] = $businessUnit->abbreviated_name."_deleted".$id;
        $businessUnit = $this->BusinessUnits->patchEntity($businessUnit, $data);
        $businessUnit->modified_by = $userid;
        if ($this->BusinessUnits->save($businessUnit)) {
            $this->Flash->success(__('The business unit has been deleted.'));
        } else {
            $this->Flash->error(__('The business unit could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
    public function checkNameExistOrNot($name) {
        $name = $this->request->getData('name');
        $id = $this->request->getData('id');
        $where = array();
        $where['status'] = 0;
        if($id)
        {
            $where['name'] = $name;
            $where['id !='] = $id;
        }
        else
        {
            $where['name'] = $name;
        }
            
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        if($this->BusinessUnits->find()->where([$where])->count() > 0)
        {
            echo  'exist';
        }
        else
        {
            echo  'notExist';
        }
        // exit;
    }
    public function authorizeCheck()
    {
        $user_access = Configure::read('bu_manage_access');
        $userdetails = $this->request->session()->read('Auth.User');
        if (!in_array($userdetails['user_role_id'], $user_access)) {
           //$this->redirect(['controller'=>'dashboard','action' => 'index']);
           $this->redirect(['controller'=>'NewsAnnouncements','action' => 'index']);
        }
    }

/** import Process */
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
		$import_folder = 'organization';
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
								 
								if($headCount!=17){
									throw new Exception("Invalid file template");
								}else{
									$this->loadModel('Sites');
									$all_sites = $this->Sites->find('all')->select(['id','site_name'=>'lower(site_name)'])->where(['status'=>0])->hydrate(false)->toArray(); 
									   
									$ProjectCodes = ['yes','y','no','n']; 
									$ProjectCodeValues = ['yes'=>0,'no'=>1,'y'=>0,'n'=>1]; 
									
									
									foreach($sheetData as $k=>$v){
										 
										if( 
											empty(trim($v[0])) && 
											empty(trim($v[1])) && 
											empty(trim($v[2])) && 
											empty(trim($v[3])) && 
											empty(trim($v[4])) && 
											empty(trim($v[5])) && 
											empty(trim($v[6])) && 
											empty(trim($v[7])) && 
											empty(trim($v[8])) && 
											empty(trim($v[9])) && 
											empty(trim($v[10])) && 
											empty(trim($v[11])) && 
											empty(trim($v[12])) && 
											empty(trim($v[13])) && 
											empty(trim($v[14])) && 
											empty(trim($v[15])) && 
											empty(trim($v[16])) 
										){
											unset($sheetData[$k]);
											continue;//skip the row if all columns are empty
										}

										$err = '';
										$id = (isset($v[0]) && trim($v[0])!='')?trim($v[0]):null;
										$name = (isset($v[1]) && trim($v[1])!='')?trim($v[1]):null;
										$abbr = (isset($v[2]) && trim($v[2])!='')?trim($v[2]):null;
                                        $site = (isset($v[3]) && trim($v[3])!='')?trim($v[3]):null;
                                        $tel_number = (isset($v[4]) && trim($v[4])!='')?trim($v[4]):'';
										$fax = (isset($v[5]) && trim($v[5])!='')?trim($v[5]):'';
										$street = (isset($v[6]) && trim($v[6])!='')?trim($v[6]):'';
										$zip = (isset($v[7]) && trim($v[7])!='')?trim($v[7]):'';
										$state = (isset($v[8]) && trim($v[8])!='')?trim($v[8]):'';
										$city = (isset($v[9]) && trim($v[9])!='')?trim($v[9]):'';
										$town = (isset($v[10]) && trim($v[10])!='')?trim($v[10]):'';
										$shipping_zip = (isset($v[11]) && trim($v[11])!='')?trim($v[11]):'';
										$shipping_state = (isset($v[12]) && trim($v[12])!='')?trim($v[12]):'';
										$shipping_city = (isset($v[13]) && trim($v[13])!='')?trim($v[13]):'';
										$shipping_town = (isset($v[14]) && trim($v[14])!='')?trim($v[14]):'';
										$shipping_street = (isset($v[15]) && trim($v[15])!='')?trim($v[15]):'';
										$project_code_required = (isset($v[16]) && trim($v[16])!='')?strtolower(trim($v[16])):'no';

																				 
										/** Validating Data */										
										$err .= (is_null($site))?'Site name is required, ':'';
										$err .= (is_null($name))?'Name is required, ':'';
										$err .= (is_null($abbr))?'Abbreviated name is required, ':'';
										$err .= (!in_array($project_code_required,$ProjectCodes))?'Invalid project code value (Only yes,no,y,n allowed), ':'';
                                        
                                        $err .= $this->str_len('Name',$name,255);
                                        $err .= $this->str_len('Abbreviated name',$abbr,255);
                                        $err .= $this->str_len('Physical street',$street,255);
                                        $err .= $this->str_len('Physical post code',$zip,255);
                                        $err .= $this->str_len('Physical state',$state,255);
                                        $err .= $this->str_len('Physical city',$city,255);
                                        $err .= $this->str_len('Physical town',$town,255);
                                        $err .= $this->str_len('Shipping street',$shipping_street,255);
                                        $err .= $this->str_len('Shipping post code',$shipping_zip,255);
                                        $err .= $this->str_len('Shipping state',$shipping_state,255);
                                        $err .= $this->str_len('Shipping city',$shipping_city,255);
                                        $err .= $this->str_len('Shipping town',$shipping_town,255);
                                        $err .= $this->str_len('Telephone no.',$tel_number,255);
                                        $err .= $this->str_len('Fax',$fax,255);


										if(!is_null($id)){
											$checkDuplicate = $this->searchArray($sheetData,[0=>$id]);
											$err .= (count($checkDuplicate)>1)?'Duplicate ID in sheet, ':''; 
										}

										$checkDuplicate = $this->searchArray($sheetData,[2=>$name]);
										$err .= (count($checkDuplicate)>1)?'Duplicate name in sheet, ':''; 

										$checkDuplicate = $this->searchArray($sheetData,[3=>$abbr]);
										$err .= (count($checkDuplicate)>1)?'Duplicate abbreviated name in sheet, ':''; 
                                        
                                         
                                        $checkSiteId = $this->searchArray($all_sites,['site_name'=>$site]);
                                         
                                        $err .= (count($checkSiteId)==0)?'Invalid site name, ':'';	
                                        
                                        $checkNameInDB = 1;
                                        if(!is_null($id)){
                                            $check_org_by_name = $this->BusinessUnits->find('all')->select(['id'])->where(['status in'=>[0,1],'id'=>$id])->hydrate(false)->toArray();  
                                            $err .= (empty($check_org_by_name))?'Invalid ID, ':'';
                                            $checkNameInDB = (empty($check_org_by_name))?0:1;
                                        }
                                        if($checkNameInDB==1){
                                            $check_org_by_name = $this->BusinessUnits->find('all')->select(['id'])->where(['status in'=>[0,1],'name'=>$name])->hydrate(false)->toArray();  
                                            if(!empty($check_org_by_name)){
                                                $err .= ($check_org_by_name[0]['id']!=(int)$id)?'Name already exist in DB, ':'';
                                            }
                                            
                                            $check_org_by_name = $this->BusinessUnits->find('all')->select(['id'])->where(['status in'=>[0,1],'abbreviated_name'=>$abbr])->hydrate(false)->toArray();  
                                            if(!empty($check_org_by_name)){
                                                $err .= ($check_org_by_name[0]['id']!=(int)$id)?'Abbreviated name already exist in DB, ':'';
                                            }
                                        }
                                        
                                        

										if(trim($err)!=''){ $error++; $err = rtrim($err,', ');}
										$sheetData[$k]['errors'] = $err;
										/** //Validating Data */

										$project_code_id = (isset($ProjectCodeValues[$project_code_required]))?$ProjectCodeValues[$project_code_required]:1;							 
										$site_id = (!empty($checkSiteId))?$checkSiteId[0]['id']:0;


										/** Setting data array  */ 
										if(is_null($id)){
											$Data_to_insert[] = [
												'site_id' => $site_id,
												'name' => $name,
												'abbreviated_name' => $abbr,
												'physical_street_address'=> $street,
												'physical_postal_code'=> $zip,
												'physical_state'=> $state,
												'physical_city'=> $city,
												'physical_town'=> $town,
												'shipping_street_address'=> $shipping_street,
												'shipping_postal_code'=> $shipping_zip,
												'shipping_state'=> $shipping_state,
												'shipping_city'=> $shipping_city,
												'shipping_town'=> $shipping_town,
												'telephone_number'=> $tel_number,
												'fax_number'=> $fax,
												'project_code_required'=> $project_code_id,
												'status'=> 0,
												'created_by'=> $current_user_id 
											];	
											 										
										}else{
											$Data_to_update[] = [
												'id' => $id,
												'site_id' => $site_id,
												'name' => $name,
												'abbreviated_name' => $abbr,
												'physical_street_address'=> $street,
												'physical_postal_code'=> $zip,
												'physical_state'=> $state,
												'physical_city'=> $city,
												'physical_town'=> $town,
												'shipping_street_address'=> $shipping_street,
												'shipping_postal_code'=> $shipping_zip,
												'shipping_state'=> $shipping_state,
												'shipping_city'=> $shipping_city,
												'shipping_town'=> $shipping_town,
												'telephone_number'=> $tel_number,
												'fax_number'=> $fax,
												'project_code_required'=> $project_code_id, 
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
												$entity =  $this->BusinessUnits->newEntities($Data_to_insert);												  
                                                $result = $this->BusinessUnits->saveMany($entity);                                                
											}
											/** //Adding new records */

											foreach($Data_to_update as $kk=>$vv){
                                                /** Check and insert if first entry not exist in history */ 
                                                $this->History->check_previous_history('BusinessUnits','id',$vv['id'],'BusinessUnitHistory','business_unit_id',$vv['id']);
                                                /** Check and insert if first entry not exist in history */

												/** Saving single product */
												$entity =  $this->BusinessUnits->find('all')->where(['id'=>$vv['id']])->first();
                                                $patched = $this->BusinessUnits->patchEntity($entity, $vv); 
                                                $result = $this->BusinessUnits->save($patched);                                                                                                 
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
    
    function importHistory(){
        
         
    }

    function viewImportHistory($ImportLogId){
        $current_user_id = $this->Auth->user('id'); 
        $this->loadModel('BusinessUnitHistory');
        $history_data = $this->BusinessUnitHistory->find('all')
                        ->select([
                            'BusinessUnitHistory.name',
                            'BusinessUnitHistory.abbreviated_name',
                            'BusinessUnitHistory.telephone_number',
                            'BusinessUnitHistory.fax_number',
                            'BusinessUnitHistory.id',
                            'BusinessUnitHistory.business_unit_id',
                            'BusinessUnitHistory.site_id',
                            'site_name'=>"(select site_history.site_name from site_history where site_history.sites_id = BusinessUnitHistory.site_id group by site_history.site_name limit 1)", 

                            'new_records'=>"(select count(id) from business_unit_history where business_unit_id = BusinessUnitHistory.business_unit_id and id > BusinessUnitHistory.id)"
                            ])                         
                        ->where(['BusinessUnitHistory.import_log_id'=>$ImportLogId]);//->hydrate(false)->toArray();
 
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
        $this->loadModel('BusinessUnitHistory');        
        $history_data = $this->BusinessUnitHistory->find('all')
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
        $current_user_id = $this->Auth->user('id');  
        $this->loadModel('BusinessUnitHistory');       
        $current_record = $this->BusinessUnitHistory->find('all')->where(['id'=>$h_id])->first(); 
        $last_record = $this->BusinessUnitHistory->find('all')->where(['id <'=>$h_id,'business_unit_id'=>$current_record->business_unit_id])->order(['id'=>'desc'])->first(); 
        if($last_record){
            $data = [                                
                'site_id' => $last_record->site_id,
                'name' => $last_record->name,
                'abbreviated_name' => $last_record->abbreviated_name,
                'physical_street_address'=> $last_record->physical_street_address,
                'physical_postal_code'=> $last_record->physical_postal_code,
                'physical_state'=> $last_record->physical_state,
                'physical_city'=> $last_record->physical_city,
                'physical_town'=> $last_record->physical_town,
                'shipping_street_address'=> $last_record->shipping_street_address,
                'shipping_postal_code'=> $last_record->shipping_postal_code,
                'shipping_state'=> $last_record->shipping_state,
                'shipping_city'=> $last_record->shipping_city,
                'shipping_town'=> $last_record->shipping_town,
                'telephone_number'=> $last_record->telephone_number,
                'fax_number'=> $last_record->fax_number,
                'project_code_required'=> $last_record->project_code_required,
                'status'=> $last_record->status,
                'modified_by'=> $current_user_id,
                'modified'=> date('Y-m-d H:i:s'),
                'import_log_id'=> null 
            ];
        }else{  
            $data = [
                'name'=>$current_record->name,
                'status'=>2,
                'modified_by'=>$current_user_id,
                'modified'=>date('Y-m-d H:i:s'),
                'import_log_id'=> null
            ] ;                          
        }
        
        $mainDBrecord = $this->BusinessUnits->find('all')->where(['id'=>$current_record->business_unit_id])->first();
            
        if($mainDBrecord){
            $patched = $this->BusinessUnits->patchEntity($mainDBrecord, $data);                             
            $result = $this->BusinessUnits->save($patched);
            if($result){                                 
                $recordUpdated++;
            }
        }
         
        return $recordUpdated;
    }

    function sampleFile(){
        $header_data = [
            'ID (If empty new record will be added)',
            'Name (Required)',
            'Abbreviated Name (Required)',
            'Site Name (Required)',
            'Telephone Number (Optional)',
            'Fax Number (Optional)',
            'Physical Street Address (Optional)',
            'Physical Postal Code (Optional)',
            'Physical State (Optional)',
            'Physical City (Optional)',
            'Physical Town (Optional)',
            'Shipping Postal Code (Optional)',
            'Shipping State (Optional)',
            'Shipping City (Optional)',
            'Shipping Town (Optional)',
            'Shipping Street Address (Optional)',
            'Project Code (Yes,No)'
        ];
        $this->export_sheet($header_data,'OrganizationSampleTemplate');
        exit;
    }
    /** //import Process */
}
