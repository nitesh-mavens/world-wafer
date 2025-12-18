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
 * ShippingCharges Controller
 *
 * @property \App\Model\Table\ShippingChargesTable $ShippingCharges
 *
 * @method \App\Model\Entity\ShippingCharge[] paginate($object = null, array $settings = [])
 */
class ShippingChargesController extends AppController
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
        if(!$this->request->is('ajax')){
            $this->authCheckManual('shipping_menu_access');
        }        
        /* move to common traits
        $user = $this->request->session()->read('Auth.User');
         if (!in_array($user['user_role_id'], Configure::read('shipping_menu_access'))) {
            //$this->redirect(['controller' => 'dashboard', 'action' => 'index']);
            $this->redirect(['controller'=>'NewsAnnouncements','action' => 'index']);
        } */
    }
    /**
     * Index method
     *
     * @return \Cake\Http\Response|void
     */
    public function index()
    {
        $user = $this->request->session()->read('Auth.User');
        if (in_array($user['user_role_id'], Configure::read('super_admin_access')))
        {
            $condition = ['ShippingCharges.status !=' => 2];
        }
        else
        {
             $condition = ['ShippingCharges.status !=' => 2, 'ShippingCharges.organization' => $user['business_unit']];
        }
    $this->paginate = [
             'maxLimit' => Configure::read('listing_rows'),
            'limit' => Configure::read('listing_rows'),
            'contain' => ['BusinessUnits'],
            'conditions' => $condition,
            'order' => ['ShippingCharges.id' => 'desc']
        ];
        $shippingCharges = $this->paginate($this->ShippingCharges);
        $this->loadModel('ShippingChargeHistory');
        $history_data = $this->ShippingChargeHistory->find('list',['keyField' => 'id','valueField'=>'shipping_charge_id'])->select('shipping_charge_id')->hydrate(false)->toArray();
        $shipping_charge_history = array();
        if(!empty($history_data)){
            $valsCount = array_count_values($history_data);
            $shipping_charge_history = array_unique($history_data);
        }
        $this->set(compact('shippingCharges','user','shipping_charge_history','valsCount'));
    }

    /**
     * View method
     *
     * @param string|null $id Shipping Charge id.
     * @return \Cake\Http\Response|void
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $shippingCharge = $this->ShippingCharges->get($id, [
            'contain' => []
        ]);

        $this->set('shippingCharge', $shippingCharge);
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $user = $this->request->session()->read('Auth.User');
    /*    if (!in_array($user['user_role_id'], Configure::read('add_shipping_charge_access'))) {
            //$this->redirect(['controller' => 'dashboard', 'action' => 'index']);
            $this->redirect(['controller'=>'NewsAnnouncements','action' => 'index']);
        } */
        $userid = $this->Auth->user('id');
        $shippingCharge = $this->ShippingCharges->newEntity();
        if ($this->request->is('post')) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
                die;
            }
            $shippingCharge = $this->ShippingCharges->patchEntity($shippingCharge, $this->request->getData());
            if(!empty($this->request->getData('organization')))
            {
                $shippingCharge->organization = $this->request->getData('organization');
                
            }
            $shippingCharge->created_by = $userid;
            if ($this->ShippingCharges->save($shippingCharge)) {
                $this->Flash->success(__('The shipping charge has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The shipping charge could not be saved. Please, try again.'));
        }
        $bu_abbr = array();
        $this->loadModel('BusinessUnits');
        $bu_abbr = $this->BusinessUnits->find('list',['keyField' => 'id','valueField'=>'abbreviated_name'])->where(['BusinessUnits.status'=>0])->order(['BusinessUnits.name' => 'asc']);          
        $bu_abbr = $bu_abbr->toArray(); 
        $this->set(compact('shippingCharge','user','bu_abbr'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Shipping Charge id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $user = $this->request->session()->read('Auth.User');
         $userid = $this->Auth->user('id');
        $shippingCharge = $this->ShippingCharges->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
                die;
            }
            $shippingCharge = $this->ShippingCharges->patchEntity($shippingCharge, $this->request->getData());
            if(!empty($this->request->getData('organization')))
            {
                $shippingCharge->organization = $this->request->getData('organization');
                
            }
            $shippingCharge->created_by = $userid;
            if ($this->ShippingCharges->save($shippingCharge)) {
                $this->Flash->success(__('The shipping charge has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The shipping charge could not be saved. Please, try again.'));
        }
        $bu_abbr = array();
        $this->loadModel('BusinessUnits');
        $bu_abbr = $this->BusinessUnits->find('list',['keyField' => 'id','valueField'=>'abbreviated_name'])->where(['BusinessUnits.status'=>0])->order(['BusinessUnits.name' => 'asc']);          
        $bu_abbr = $bu_abbr->toArray(); 
        $this->set(compact('shippingCharge','user','bu_abbr'));
    }
    
    public function history($id = null,$historyid = null){
        
        if(empty($id)){
            return $this->redirect(['controller' => 'ShippingCharges', 'action' => 'index']);
        }
        
        $user = $this->request->session()->read('Auth.User');
         $userid = $this->Auth->user('id');
        $shippingCharge = $this->ShippingCharges->get($id, [
            'contain' => []
        ]);
        
        $this->loadModel('ShippingChargeHistory');
        $shipping_charge_history_list = $this->ShippingChargeHistory->find()->contain([])->where(['shipping_charge_id' => $id])->order(['id' => 'DESC'])->hydrate(false)->toArray();
        $nextHistory = $this->ShippingChargeHistory->find()->select(['Id'=>'id','Created'=>'created','Modified'=>'modified'])->where(['id !='=>$historyid, 'id >=' => $historyid,'shipping_charge_id' => $id])->limit(1)->order(['id' => 'ASC'])->hydrate(false)->toArray();
        
        $compare_result = array();
        if($historyid){
            if(!empty($nextHistory)){
                $historyIdNext = $nextHistory[0]['Id'];
                $current_data_compare = $this->ShippingChargeHistory->get($historyIdNext, ['contain' => []])->toArray();
                $history_data_compare = $this->ShippingChargeHistory->get($historyid, ['contain' => []])->toArray();
                $shipping_charge_history = $this->ShippingChargeHistory->get($historyid, ['contain' => []])->toArray();
                $compare_result = array_diff_assoc($history_data_compare,$current_data_compare);
                $shippingCharge = $this->ShippingChargeHistory->get($historyIdNext, ['contain' => []]);
            }
        }
        
        $this->loadModel('Users');
        $allUsers = $this->Users->find('list', ['keyField' => 'id','valueField'=> function($row) { return $row['first_name'] . ' ' . $row['last_name'];}])->hydrate(false)->toArray();
        
        $bu_abbr = array();
        $this->loadModel('BusinessUnits');
        $bu_abbr = $this->BusinessUnits->find('list',['keyField' => 'id','valueField'=>'name'])->where(['BusinessUnits.status'=>0]);          
        $bu_abbr = $bu_abbr->toArray(); 
        $this->set(compact('shippingCharge','user','bu_abbr','compare_result','shipping_charge_history_list','shipping_charge_history','allUsers','historyid'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Shipping Charge id.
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
            die;
        }
        $shippingCharge = $this->ShippingCharges->get($id);
        $data['status'] = 2;
        $shippingCharges = $this->ShippingCharges->patchEntity($shippingCharge, $data);
        if ($this->ShippingCharges->save($shippingCharges)) { 
            
            $this->Flash->success(__('The shipping charge has been deleted.'));
        } else {
            $this->Flash->error(__('The shipping charge could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }



    public function shippingChargesExportNew()
    {
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);

        $user = $this->request->session()->read('Auth.User');
        if (in_array($user['user_role_id'], Configure::read('super_admin_access')))
        {
            $condition = ['ShippingCharges.status !=' => 2];
        }
        else
        {
             $condition = ['ShippingCharges.status !=' => 2, 'ShippingCharges.organization' => $user['business_unit']];
        }
   
        $shippingCharges = $this->ShippingCharges->find()->contain(['BusinessUnits'])->where($condition)->order(['ShippingCharges.id' => 'desc']);

        /* To export Excel */
        $excel2 = new Spreadsheet();
        $excel2->getActiveSheet()->getStyle("A1:I1")->getFont()->setBold(true);

        foreach(range('A','C') as $columnID) {
            $excel2->getActiveSheet()->getColumnDimension($columnID)
                ->setAutoSize(true);
        }

        $worksheet = $excel2->setActiveSheetIndex(0);

        $header = ['ID','Shipping Charges','Organization'];

        $l = sizeof($header);
        $k = 0;
        for ($i = 1; $i <= $l; $i++) {
            $worksheet->setCellValueByColumnAndRow($i, 1, $header[$k]);
            $k++;
        }


        $i = 0;
        $j = 0;

        foreach ($shippingCharges as $k => $v) { 
            
            $worksheet->setCellValueByColumnAndRow($j + 1, ($i + 2), $v['id']);
            $worksheet->setCellValueByColumnAndRow($j + 2, ($i + 2), $v['charge']);
            $worksheet->setCellValueByColumnAndRow($j + 3, ($i + 2), $v['organization']['abbreviated_name']);
            $i++;
        }

        $objWriter = IOFactory::createWriter($excel2, 'Xlsx');
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="ShippingChargesExcel.xlsx"');
        header('Cache-Control: max-age=0');

        $objWriter->save('php://output');

        exit;
         
       // $this->set(compact('shippingCharges','user'));
    }
    public function shippingChargesExport()
    {
        $user = $this->request->session()->read('Auth.User');
        if (in_array($user['user_role_id'], Configure::read('super_admin_access')))
        {
            $condition = ['ShippingCharges.status !=' => 2];
        }
        else
        {
             $condition = ['ShippingCharges.status !=' => 2, 'ShippingCharges.organization' => $user['business_unit']];
        }
   
        $shippingCharges = $this->ShippingCharges->find()->contain(['BusinessUnits'])->where($condition)->order(['ShippingCharges.id' => 'desc']);
         
        $this->set(compact('shippingCharges','user'));
    }


    /** Import Process */
    public function import()
    {	

        $user_role_id =$this->Auth->user('user_role_id'); 
		$current_user_id = $this->Auth->user('id');
        $user_business_unit = $this->Auth->user('business_unit');
        $org_id = ((int)$user_business_unit>0)?$user_business_unit:null;

         

		$import_folder = 'shipping_charges';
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
                                     
                                    $this->loadModel('BusinessUnits');
                                    $all_sites = $this->BusinessUnits->find('all')->select(['id','business_unit_name'=>'lower(abbreviated_name)'])->where(['status'=>0])->hydrate(false)->toArray(); 
                                           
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
										$charges = (isset($v[1]) && trim($v[1])!='')?trim($v[1]):null;
										$business_unit = (isset($v[2]) && trim($v[2])!='')?trim($v[2]):null; 
										
										 

																				 
										/** Validating Data */										
										$err .= (is_null($business_unit))?'Organisation is required, ':''; 
										$err .= (is_null($charges))?'Shipping charge is required, ':''; 
										$err .= (!is_numeric($charges))?'Only numeric value allowed in shipping charges, ':''; 
                                         
                                        if(!is_null($id)){
											$checkDuplicate = $this->searchArray($sheetData,[0=>$id]);
											$err .= (count($checkDuplicate)>1)?'Duplicate ID in sheet, ':''; 
                                        }
                                        
                                        
                                        

										$checkDuplicate = $this->searchArray($sheetData,[2=>$business_unit]);
										$err .= (count($checkDuplicate)>1)?'Only one entry is allowed per organization, ':''; 

                                        $checkSiteId = $this->searchArray($all_sites,['business_unit_name'=>$business_unit]);                             
                                        $err .= (count($checkSiteId)==0)?'Invalid organization, ':'';	
                                        $submitted_org_id = (!empty($checkSiteId))?$checkSiteId[0]['id']:0; 

                                         
                                        if(!is_null($id)){
                                            $check_name = $this->ShippingCharges->find('all')->select(['id'])->where(['status !='=>2,'id'=>$id])->hydrate(false)->toArray();  
                                            $err .= (empty($check_name))?'Invalid ID, ':'';
                                            $checkNameInDB = (empty($check_name))?0:1;
                                        }

                                         
                                        $chk_by_title = $this->ShippingCharges->find('all')->select(['id'])->where(['status !='=>2,'organization'=>$submitted_org_id])->hydrate(false)->toArray();  
                                        if(!empty($chk_by_title)){
                                            $err .= ($chk_by_title[0]['id']!=(int)$id)?'Already exist in DB, ':'';
                                        }                                     

                                         
                                        
                                         
                                         
                                        
                                        

										if(trim($err)!=''){ $error++; $err = rtrim($err,', ');}
										$sheetData[$k]['errors'] = $err;
										/** //Validating Data */

										 


										/** Setting data array  */ 
										if(is_null($id)){
											$Data_to_insert[] = [
												'charge'=> $charges,
												'organization'=> $submitted_org_id,												
												'status'=> 0,
												'created_by'=> $current_user_id 
											];
											 										
										}else{
											$Data_to_update[] = [
												'id' => $id,
												'charge'=> $charges,
												'organization'=> $submitted_org_id,											
												'modified_by'=> $current_user_id,
												'modified'=> date('Y-m-d H:i:s')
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
											foreach($Data_to_insert as $kk=>$vv){
                                                $entity =  $this->ShippingCharges->newEntity($vv);  
                                                $entity->organization = $vv['organization']; 
                                                $entity->import_log_id = $log_result->id; 
                                                                  
                                                $result = $this->ShippingCharges->save($entity);                                                   
											}
											/** //Adding new records */
                                           
                                             
											foreach($Data_to_update as $kk=>$vv){
                                                 
                                                /** Check and insert if first entry not exist in history */ 
                                                $this->History->check_previous_history('ShippingCharges','id',$vv['id'],'ShippingChargeHistory','shipping_charge_id',$vv['id']);
                                                /** Check and insert if first entry not exist in history */
                                                
												/** Saving single product */
                                                $entity =  $this->ShippingCharges->find('all')->where(['id'=>$vv['id']])->first();
                                                $patched = $this->ShippingCharges->patchEntity($entity, $vv);
                                                $patched->organization = $vv['organization'];  
                                                $patched->import_log_id = $log_result->id; 
                                                
                                                $result = $this->ShippingCharges->save($patched);                                                                                                  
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
        $this->loadModel('BusinessUnits');
        $business_units = $this->BusinessUnits->find('all')->select(['id','business_unit_name'=>'abbreviated_name'])->where(['status'=>0])->hydrate(false)->toArray(); 
        $this->loadModel('ShippingChargeHistory');
        $history_data = $this->ShippingChargeHistory->find('all')
                        ->select([
                            'ShippingChargeHistory.id',                            
                            'ShippingChargeHistory.shipping_charge_id',                            
                            'ShippingChargeHistory.charge',                            
                            'ShippingChargeHistory.organization',                            
                            'ShippingChargeHistory.status',                            
                            'new_records'=>"(select count(id) from shipping_charge_history where shipping_charge_id = ShippingChargeHistory.shipping_charge_id and id > ShippingChargeHistory.id)"
                            ])->where(['ShippingChargeHistory.import_log_id'=>$ImportLogId]);//->hydrate(false)->toArray();
                         
 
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
                         
        $this->set(compact('history_data','business_units')); 
    }

    function rollBackSheet($ImportLogId){
        $current_user_id = $this->Auth->user('id'); 
        $this->loadModel('ShippingChargeHistory');
        if($this->view_only == 2){
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
            die;
        }
        $history_data = $this->ShippingChargeHistory->find('all')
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
        $this->loadModel('ShippingChargeHistory');
        if($this->view_only == 2){
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
            die;
        }
        $current_record = $this->ShippingChargeHistory->find('all')->where(['id'=>$h_id])->first(); 
        $last_record = $this->ShippingChargeHistory->find('all')->where(['id <'=>$h_id,'shipping_charge_id'=>$current_record->shipping_charge_id])->order(['id'=>'desc'])->first(); 
            
        if($last_record){
            $data = [                      
                'charge' => $last_record->charge,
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
                'organization' => $current_record->organization,
                'modified'=>date('Y-m-d H:i:s'),
                'import_log_id'=> null
            ] ;                          
        }
        $mainDBrecord = $this->ShippingCharges->find('all')->where(['id'=>$current_record->shipping_charge_id])->first();
        if($mainDBrecord){
            $patched = $this->ShippingCharges->patchEntity($mainDBrecord, $data);                             
            $patched->organization = $data['organization'];
             
            $result = $this->ShippingCharges->save($patched);
            if($result){                    
                $recordUpdated++;
            }
        } 
        return $recordUpdated;
    }

    function sampleFile(){
        $header_data = [
            'ID (If empty new record will be added)',
            'Shipping Charge (Required)',
            'Organization (Required)'
        ];
        $this->export_sheet($header_data,'shipping_charges_template');
        exit;
    }
    /** //Import Process */
}
