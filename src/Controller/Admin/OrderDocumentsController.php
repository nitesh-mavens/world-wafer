<?php
namespace App\Controller\Admin;
use Cake\Core\Configure;
use App\Controller\AppController;
use Cake\Event\Event;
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
 * OrderDocuments Controller
 *
 * @property \App\Model\Table\OrderDocumentsTable $OrderDocuments
 *
 * @method \App\Model\Entity\OrderDocument[] paginate($object = null, array $settings = [])
 */
class OrderDocumentsController extends AppController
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
        //$this->authorizeCheck();  // move to common traits
        if(!$this->request->is('ajax')){
            $this->authCheckManual('sites_access');
        }        
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|void
     */
    public function index()
    {
        $orderDocuments = $this->paginate($this->OrderDocuments->find()->where(['status !=' => 2])->order(['OrderDocuments.document_name' => 'asc']));
      
        $this->set(compact('orderDocuments'));
    }

    /**
     * View method
     *
     * @param string|null $id Order Document id.
     * @return \Cake\Http\Response|void
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $orderDocument = $this->OrderDocuments->get($id, [
            'contain' => []
        ]);

        $this->set('orderDocument', $orderDocument);
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $this->loadModel('Users');
        $userAccess = Configure::read('doc_name_add_user_roles');
        $status_all = Configure::read('status_all');
        $orderDocument = $this->OrderDocuments->newEntity();
        // print_r($userAccess); exit;
        if ($this->request->is(['patch', 'post', 'put'])) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
            }
            $orderDocument = $this->OrderDocuments->patchEntity($orderDocument, $this->request->getData());
            $roles = $this->request->getData('user_role'); 
            $rolesarray = implode(',',$roles);
            $orderDocument->user_role = $rolesarray;
            $orderDocument->status = 0;
            $orderstatus = $this->request->getData('order_status'); 
            if( $orderstatus) {
            $orderstatusarray = implode(',',$orderstatus);
            $orderDocument->order_status = $orderstatusarray;
            }
            if ($this->OrderDocuments->save($orderDocument)) {
                $this->Flash->success(__('The order document has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The order document could not be saved. Please, try again.'));
        }
        $userRoles = array();
        $rolesSelected = array('5');
        $userRole = $this->Users->UserRoles->find('all')->where(['UserRoles.id IN' => $userAccess]);
            foreach ($userRole as $key => $role) {
                $userRoles[$role['id']] = $this->Custom->modify($role['role']);
            }
        asort($userRoles);
        $roles = explode(',',$orderDocument->user_role);
      //  print_r($roles); exit;
        if(!empty($roles)):
            foreach($roles as $ru):
                $rolesSelected[$ru] = $ru;
            endforeach;
        endif;
        $this->set(compact('orderDocument','userRoles','rolesSelected','status_all'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Order Document id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $this->loadModel('Users');
        $this->loadModel('RequiredDocuments');
        $userAccess = Configure::read('doc_name_add_user_roles');
        $status_all = Configure::read('status_all');
        $orderDocument = $this->OrderDocuments->get($id, [
            'contain' => []
        ]);
        $docName = $orderDocument->document_name;
       if($orderDocument->status == 2) {
           return $this->redirect(['action' => 'index']); 
        }
      // echo "<pre>"; print_r($orderDocument); exit;
        if ($this->request->is(['patch', 'post', 'put'])) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
            }
            $orderDocument = $this->OrderDocuments->patchEntity($orderDocument, $this->request->getData());
            $roles = $this->request->getData('user_role'); 
            $name = $this->request->getData('document_name'); 
            $rolesarray = implode(',',$roles);
            $orderDocument->user_role = $rolesarray;
            $orderstatus = $this->request->getData('order_status'); 
            if($docName !== $name) {
                $this->RequiredDocuments->updateAll(array('name' => $name), array('RequiredDocuments.name' => $docName));
            }
            if($orderstatus){
            $orderstatusarray = implode(',',$orderstatus);
            $orderDocument->order_status = $orderstatusarray;
            }
            if ($this->OrderDocuments->save($orderDocument)) {
                $this->Flash->success(__('The order document has been updated.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The order document could not be updated. Please, try again.'));
        }
        $userRoles = array();
        $rolesSelected = array();
        $orderstatusSelected = array();
        $userRole = $this->Users->UserRoles->find('all')->where(['UserRoles.id IN' => $userAccess]);
            foreach ($userRole as $key => $role) {
                $userRoles[$role['id']] = $this->Custom->modify($role['role']);
            }
        asort($userRoles);
        $roles = explode(',',$orderDocument->user_role);
      //  print_r($roles); exit;
        if(!empty($roles)):
            foreach($roles as $ru):
                $rolesSelected[$ru] = $ru;
            endforeach;
        endif;
        $orderStatus = explode(',',$orderDocument->order_status);
        if(!empty($orderStatus)):
            foreach($orderStatus as $ordersStatus):
                $orderstatusSelected[$ordersStatus] = $ordersStatus;
            endforeach;
        endif;
        
        $this->set(compact('orderDocument','userRoles','rolesSelected','status_all','orderstatusSelected'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Order Document id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        if($this->view_only == 2){ //For Ajax
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url)); 
        }
        $user = $this->request->session()->read('Auth.User');
        $this->request->allowMethod(['post', 'delete']);
        $orderDocuments = $this->OrderDocuments->get($id);
        $data['status'] = 2;
        $orderDocument = $this->OrderDocuments->patchEntity($orderDocuments, $data);
        $orderDocument->modified_by = $user['id'];
        $last_doc = $this->OrderDocuments->save($orderDocument);
        if ($last_doc->id) {
            $this->Flash->success(__('The document has been deleted.'));
        } else {
            $this->Flash->error(__('The document could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
    public function export(){

        $user = $this->request->session()->read('Auth.User');
        $user_role_id = $user['user_role_id'];
        $access = Configure::read('export_menu_access');

        if(in_array($user_role_id, $access)){
            $orderDocuments = $this->paginate($this->OrderDocuments->find()->where(['status !=' => 2])->order(['OrderDocuments.document_name' => 'asc']));
        }
        else{
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(['action' => 'index']);
        }

        $this->set(compact('orderDocuments'));
    }
    //Direct file Export 
    public function OrderDocumentsExportNew(){

        $this->autoRender = false;
        $this->viewBuilder()->layout(false);

        $user = $this->Auth->user();
        $user_role_id = $user['user_role_id'];
        $access = Configure::read('export_menu_access');
        $condition = ['OrderDocuments.status !=' => 2];
        if (in_array($user_role_id, $access)) {
            $OrderDocuments = $this->OrderDocuments->find()->where($condition)->order(['OrderDocuments.document_name'=> 'asc'])->hydrate(false)->toArray();
           
            /* To export Excel */
            $excel2 = new Spreadsheet();
            $excel2->getActiveSheet()->getStyle("A1:C1")->getFont()->setBold(true);
        
            $excel2->getActiveSheet()->getColumnDimension('A')->setWidth(40);
            $excel2->getActiveSheet()->getColumnDimension('B')->setWidth(40);
           
            
            $worksheet = $excel2->setActiveSheetIndex(0);
            
            $header = ['Document Name','User Role','Status'];
            $l = sizeof($header);
            $k = 0;
            for ($i = 1; $i <= $l; $i++) {
                $worksheet->setCellValueByColumnAndRow($i, 1, $header[$k]);
                $k++;
            }

    
            $i = 0;
            $j = 0;
     
            foreach ($OrderDocuments as $k => $v) {
                
                $worksheet->setCellValueByColumnAndRow($j + 1, ($i + 2), $v['document_name']);
                $worksheet->setCellValueByColumnAndRow($j + 2, ($i + 2), $this->Custom->getUserRoles($v['user_role']));
                $worksheet->setCellValueByColumnAndRow($j + 3, ($i + 2), $this->Custom->modify($v['order_status']));
                $i++;
            }
       
            $objWriter = IOFactory::createWriter($excel2, 'Xlsx');

            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment;filename="DocumentNameExcel.xlsx"');
            header('Cache-Control: max-age=0');
            
            $objWriter->save('php://output');
    
            exit;

        }else{
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(['action' => 'index']);
        }
    }

    function sampleDataFile(){
        $header_data = [
           'Document Name (Required)',
           'User Role (Required)',
           'Status (Required)'
       ];
       $this->export_sheet($header_data,'DocumentNameSampleTemplate');
       exit;
       
   }
    //Import 
    public function importData(){
        $user = $this->Auth->user();
        $user_role_id = $user['user_role_id']; 
        $access = Configure::read('import_menu_access');
        if (!in_array($user_role_id, $access)) {
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(['action' => 'index']);
        }
		$current_user_id = $this->Auth->user('id');
		$import_folder = 'order_documents';
		$Data_to_insert = [];
		$Data_to_update = [];
		$sheetData = [];
		$head_data = [];
        $orders_status = array();
        $users_role = array();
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
									$this->loadModel('Users');
                                    //$userAccess = Configure::read('doc_name_add_user_roles');
                                    $status_all = Configure::read('status_all');
                                    $userAccess = array('2','1','4','5');
                                    $userRole = $this->Users->UserRoles->find('list',['keyField' => 'id','valueField' => 'role'])->select(['id','role'])->where(['UserRoles.id IN' => $userAccess])->hydrate(false)->toArray();
                                      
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
                                        //$id = (isset($v[0]) && trim($v[0])!='')?trim($v[0]):null;
                                        $id = null;
                                        $doc_name = (isset($v[0]) && trim($v[0])!='')?trim($v[0]):null;
										$user_role = (isset($v[1]) && trim($v[1])!='')?trim($v[1]):null;
                                        $status = (isset($v[2]) && trim($v[2])!='')?trim($v[2]):null;
																				 
										/** Validating Data */										
										$err .= (is_null($doc_name))?'Document Name is required, ':'';
										$err .= (is_null($user_role))?'User Role is required, ':'';
										$err .= (is_null($status))?'Order Status is required, ':'';
                                    
										$checkDuplicate = $this->searchArray($sheetData,[0=>$doc_name]);
										$err .= (count($checkDuplicate)>1)?'Duplicate document name in sheet, ':''; 
                               
                                        $roles = explode(',',$user_role);
                                       // print_r($userRole); exit;
                                        foreach($roles as $key => $role){
                                            $role = trim($role," ");
                                            $str = strtolower(str_replace(" ", "_", $role));
                                           
                                            $checkUserRole = (in_array($str,$userRole)) ? 1: 0;
                                            if($checkUserRole == 1){
                                                $users_role[] = array_search($str,$userRole);
                                            }
                                            $err .= (($checkUserRole)==0)? $role.' Invalid User Role, ':'';  

                                        }
                                        
                                        $order_status = explode(',',$status);
                                       
                                        foreach($order_status as $key => $status){
                                            $status = trim($status," ");
                                            if($status == 'pending Po'){
                                                $status = 'Pending PO';
                                              }
                                            $checkOrderStatus = (in_array(ucwords( $status),$status_all)) ? 1: 0;
                                     
                                            if($checkOrderStatus == 1){
                                                $orders_status[] = array_search(ucwords( $status),$status_all);
                                            }
                                            $err .= (($checkOrderStatus)==0)? $status.' Invalid Order Status, ':'';  
                                        }
                                       
                                 
                                        $checkNameInDB = 1;
                                        
                                        if($checkNameInDB==1){
                                            $check_document_by_name = $this->OrderDocuments->find('all')->select(['id'])->where(['status !='=>2,'document_name'=>$doc_name])->hydrate(false)->toArray();  
                                            if(!empty($check_document_by_name)){
                                                
                                                $Data_to_update[] = [
                                                    'id' => $check_document_by_name[0]['id'],
                                                   
                                                    'document_name' => $doc_name,	
                                                    'status'=> '0',	
                                                    'comments'=>'updated through import',
                                                    'deleted_by_import_id' => null,
                                                   'user_role' => implode(',',$users_role),'order_status' => implode(',',$orders_status),				
                                                    'modified_by'=> $current_user_id
                                                ];
                                                
                                            }  
                                            else {
                                                $Data_to_insert[] = [
                                                    'document_name' => $doc_name,
                                                    'status'=> '0',
                                                    'user_role' => implode(',',$users_role),
                                                    'order_status' => implode(',',$orders_status),	
                                                    'created_by'=> $current_user_id 
                                                ];
                                            }    
                                            unset($users_role);
                                            unset($orders_status);                                     
                                        }
                                        
                                        
										if(trim($err)!=''){ $error++; $err = rtrim($err,', ');}
										$sheetData[$k]['errors'] = $err;
										/** //Validating Data */

										 						 
										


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
                                                'UPDATE order_documents SET 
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
												$entity =  $this->OrderDocuments->newEntities($Data_to_insert);												  
                                                $result = $this->OrderDocuments->saveMany($entity); 
                                                                                        
											}
											/** //Adding new records */
                                          //  echo "<pre>"; print_r($Data_to_update);
											foreach($Data_to_update as $kk=>$vv){
                                               
                                                /** Check and insert if first entry not exist in history */ 
                                                $this->History->check_previous_history('OrderDocuments','id',$vv['id'],'OrderDocumentHistory','order_document_id',$vv['id']);
                                                /** Check and insert if first entry not exist in history */
                                                
                                                /** Saving single product */
												$entity =  $this->OrderDocuments->find('all')->where(['id'=>$vv['id']])->first();
                                                $patched = $this->OrderDocuments->patchEntity($entity, $vv); 
                                                $result = $this->OrderDocuments->save($patched);                                                            //print_r($result); exit;                          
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
        $template = '/Admin/OrderDocuments/Import/import_data';
        $this->render($template);
    }
    function importDataHistory(){
        $template = '/Admin/OrderDocuments/Import/import_data_history';
        $this->render($template);
    }
    function viewDataImportHistory($ImportLogId){

        $this->loadModel('OrderDocumentHistory');
         
        $condition['OrderDocumentHistory.import_log_id'] = $ImportLogId;            
        $new_values = $this->OrderDocumentHistory->find()->where($condition)->hydrate(false)->toArray(); 
           
        $condition = [];    
        $condition['OrderDocumentHistory.deleted_by_import_id'] = $ImportLogId;            
        $old_values = $this->OrderDocumentHistory->find()->where($condition)->hydrate(false)->toArray();   
               
        $this->set(compact('new_values','old_values')); 
        $template = '/Admin/OrderDocuments/Import/view_data_import_history';
        $this->render($template);
    }

    function rollBackSheetData($ImportLogId){

        $current_user_id = $this->Auth->user('id'); 
        $this->loadModel('ImportLogs');
        $this->loadModel('OrderDocumentHistory');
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
            'UPDATE order_documents SET 
                prev_status= status,
                modified_by = '.$current_user_id.', 
                import_log_id = null, 
                deleted_by_import_id = null, 
                comments = "deleted through rollback", 
                modified = "'.date('Y-m-d H:i:s').'", 
                status = 2 
                where status != 2'
            );
            
            $records = $this->OrderDocumentHistory->find('list', ['keyField' => 'order_document_id', 'valueField' => 'order_document_id'])->where(['deleted_by_import_id' => $ImportLogId])->hydrate(false)->toArray();   
            $records = !empty($records)?implode(',',$records):'';
        if($records!=''){
            $connection = ConnectionManager::get('default');         
           $stmt = $connection->execute(
            'UPDATE order_documents SET 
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

    function rollBackSheet($ImportLogId){
        $this->loadModel('OrderDocumentHistory');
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
        ])->where(['is_rolled_back IS NULL','import_module' => 'order_documents',
            'id >' => $ImportLogId
        ])->execute();
        
        $connection = ConnectionManager::get('default');   
        /** delete import data done after this import*/
        $order_data = $this->OrderDocuments->find('all')
                     ->where(['import_log_id >'=>$ImportLogId,'status'=>0])->hydrate(false)->toArray();
        
        if(!empty($order_data)) {
            $ss = 'UPDATE order_documents SET 
            modified_by = '.$current_user_id.', 
            comments = "deleted because previous import was rollbacked first",
            modified = "'.date('Y-m-d H:i:s').'", 
            import_log_id = NULL,
            deleted_by_import_id = NULL,
            status = 2 
            where import_log_id > '.$ImportLogId. '
            AND status = 0';
           $stmt = $connection->execute($ss);
        }
        /** // delete import data done after this import */ 
        $newArray = array();
        $history_data = $this->OrderDocumentHistory->find('all')
                        ->select([ 
                            'id','order_document_id'])                         
                        ->where(['import_log_id'=>$ImportLogId,'status'=>0])->hydrate(false)->toArray(); 
        // foreach ( $history_data AS $key => $line ) { 
        //     if ( !in_array($line['order_document_id'], $usedVal) ) { 
        //         $usedVal[] = $line['order_document_id']; 
        //         $newArray[$key] = $line; 
        //     } 
        // } 
        // $history_data = $newArray;
        $history_data_deleted = $this->OrderDocumentHistory->find('all')
                        ->select([ 
                            'id'                  
                            ])                         
                        ->where(['deleted_by_import_id'=>$ImportLogId,'status'=>2])->hydrate(false)->toArray();  
       $aa =  array_merge($history_data,$history_data_deleted);       
      // echo "<pre>"; print_r($aa); exit;         
        if (!empty($aa)) {
          $connection = ConnectionManager::get('default');
			try{ 
               

                $recordUpdated = 0;
                foreach($aa as $k=>$v){
                    $h_id = $v['id'];
                  //  array_push();
                    $type = (isset($v['order_document_id'])) ? 'new_insert' : 'existing';
                  if(isset($v['order_document_id']) && in_array($v['order_document_id'],$newArray)){
                    continue;
                    }
                    $recordUpdated = $this->rollBackSingleRecord($h_id,$recordUpdated,$ImportLogId,$type);
                    if(isset($v['order_document_id'])) {
                        array_push($newArray,$v['order_document_id']);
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
        $this->loadModel('OrderDocumentHistory');
        $current_record = $this->OrderDocumentHistory->find('all')->where(['id'=>$h_id])->first(); 
        //$last_record = $this->OrderDocumentHistory->find('all')->where(['id <'=>$h_id,'order_document_id'=>$current_record->order_document_id,'deleted_by_import_id !='=>$ImportLogId])->order(['id'=>'desc'])->first(); 
        if($type !== 'new_insert'){
            $data = [                      
                'document_name' => $current_record->document_name,
                'user_role' => $current_record->user_role,                              
                'status'=> $current_record->prev_status, 
                'order_status'=> $current_record->order_status,
                'modified_by'=> $current_user_id,
                'modified'=> date('Y-m-d H:i:s'),
                'import_log_id'=> null, 
            ];
        }else{  
            $data = [
                'document_name' => $current_record->document_name,
                'user_role' => $current_record->user_role, 
                'status'=>2,
                'order_status'=> $current_record->order_status,
                'modified_by'=>$current_user_id,
                'modified'=>date('Y-m-d H:i:s'),
                'import_log_id'=> null
            ] ;                          
        }
        $connection = ConnectionManager::get('default');         
        $mainDBrecord = $this->OrderDocuments->find('all')->where(['id'=>$current_record['order_document_id']])->first();
        if($mainDBrecord){
            $id = $mainDBrecord['id'];
            $name = $data['document_name'];
            $order_status =  $data['order_status'];
            $status = $data['status'];
            $user_role = $data['user_role'];
            $stmt = $connection->execute(
                'UPDATE order_documents SET 
                document_name = "'.$name.'",
                user_role = "'.$user_role.'", 
                modified_by = '.$current_user_id.', 
                import_log_id = null, 
                order_status = "'.$order_status.'",
                comments = "activated through rollback", 
                modified = "'.date('Y-m-d H:i:s').'", 
                status = '.$status.'
                where id = '.$id
                );
            $recordUpdated++;
        }
        return $recordUpdated;
    }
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
