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
 * Tags Controller
 *
 * @property \App\Model\Table\TagsTable $Tags
 *
 * @method \App\Model\Entity\Tag[] paginate($object = null, array $settings = [])
 */
class TagsController extends AppController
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
    
    public function initialize(){
        parent::initialize();
        $this->loadModel('Tags');
    }

    
    
    public function beforeFilter(Event $event) {
        parent::beforeFilter($event);
    
        $this->loadModel('Sites');
        $sites = $this->Sites->find('list', ['keyField' => 'id', 'valueField' => function($row) { return $row['site_name'];}])->where(['status' => 0])->order(['Sites.site_name' => 'asc'])->hydrate(false)->toArray();
        $this->set(compact('sites'));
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
        $condition = [];
        $condition['Tags.status'] = 0;
        
        if ($this->request->query('site_id')) {
            $searchedwafersiteid = $this->request->query('site_id');
            $condition['Tags.site_id IN'] = $searchedwafersiteid;
        } else {
            if (!isset($_GET['site_id'])) {
                $searchedwafersiteid = $this->logged_in_user_site_id();
                if ($searchedwafersiteid > 0) {
                    $condition['Tags.site_id IN'] = $searchedwafersiteid;
                }
            }
        }

        $this->paginate = [
            'maxLimit' => Configure::read('listing_rows'),
            'limit' => Configure::read('listing_rows'),
            'contain' => ['Sites'],
            'conditions' => $condition,
            'order' => ['Tags.id' => 'ASC'],
        ];
        

        $tags = $this->paginate($this->Tags);
        $this->loadModel('TagHistory');
        $history_data = $this->TagHistory->find('list', ['keyField' => 'id', 'valueField' => 'tag_id'])->select('tag_id')->hydrate(false)->toArray();

        $tag_history = array();
        if (!empty($history_data)) {
            $valsCount = array_count_values($history_data);
            $tag_history = array_unique($history_data);
        }
       
        $this->set(compact('tags', 'user', 'tag_history', 'valsCount','searchedwafersiteid'));
        $this->set('_serialize', ['tags']);


    }

    
    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $user = $this->request->session()->read('Auth.User');
        $userid = $this->Auth->user('id');

        $tag = $this->Tags->newEntity();

        $data = $this->request->getData();
        $data['created_by'] = $userid;
        $data['status'] = 0;

        
        if ($this->request->is('post')) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
                die;
            }

            $get_dup = $this->Tags->find()->where([
            'site_id' => $data['site_id'],
            'tag_name' => $data['tag_name'],
            'status' => 0
            ])->first();
               
           
            if(!empty($get_dup)){
                $this->Flash->error(__('The tag already added. Please, try with new.'));
                return $this->redirect(['action' => 'index']);

            }    

           
            $tag = $this->Tags->patchEntity($tag, $this->request->getData());
            $last_tag = $this->Tags->save($tag);
            if ($last_tag) {
                if ($last_tag->id) {
                    $this->Flash->success(__('The tag has been saved.'));

                    return $this->redirect(['action' => 'index']);
                }
            }
            $this->Flash->error(__('The tag could not be saved. Please, try again.'));
        }

        $sites = $this->Sites->find('list', ['limit' => 200]);
        
        $sites = $this->Sites->find()->where(['status' => 0])->hydrate(false)->toArray();

        $sites = array_column($sites,'site_name','id');


        $this->set(compact('tag', 'sites'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Tag id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {

        $this->authCheckManual('wafer_type_access');
        $user = $this->request->session()->read('Auth.User');
        $current_user_id = $this->Auth->user('id');

        $tag = $this->Tags->get($id, [
            'contain' => ['Sites']
        ]);

        $refer_url = [];
        $search_history = $this->request->session()->read('search_history');
        if (!empty($search_history)) {
            if (isset($search_history['tag_listing']) && !empty($search_history['tag_listing'])) {
                $refer_url = $search_history['tag_listing'];
            }
        }

        
        $data = $this->request->getData();
        $data['modified_by'] = $current_user_id;
        if ($this->request->is(['patch', 'post', 'put'])) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
                die;
            }
            $get_dup = $this->Tags->find()->where([
                'site_id' => $data['site_id'],
                'tag_name' => $data['tag_name'],
                'id !=' =>  $id,
                'status' => 0,
            ])->first();

            if (!empty($get_dup)) {
                $this->Flash->error(__('The tag already added. Please, try with new.'));
                return $this->redirect(['action' => 'index']);

}


            $tag = $this->Tags->patchEntity($tag, $data);
            if ($this->Tags->save($tag)) {
                $this->Flash->success(__('The tag has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The tag could not be saved. Please, try again.'));
        }
        $sites = $this->Sites->find('list', ['limit' => 200]);
        $sites = $this->Sites->find()->where(['status' => 0])->hydrate(false)->toArray();
        $sites = array_column($sites, 'site_name', 'id');

        $this->set(compact('tag', 'sites'));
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
        $Tags = $this->Tags->get($id);
        $data['status'] = 2;
        $Tags = $this->Tags->patchEntity($Tags, $data);
        $Tags->modified_by = $user['id'];
        $last_wafer = $this->Tags->save($Tags);
        if ($last_wafer->id) {
            //$this->History->waferTypeHistory($last_wafer->id);
            $this->Flash->success(__('The wafer type has been deleted.'));
        } else {
            $this->Flash->error(__('The wafer type could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }


    public function history($id = null,$historyid = null) {
        if(empty($id)){
            return $this->redirect(['controller' => 'Tags', 'action' => 'index']);
        }
        
        $user = $this->request->session()->read('Auth.User');
        $tag = $this->Tags->get($id, [
            'contain' => ['Sites']
        ]);
       
        $this->loadModel('TagHistory');

        $tag_history_list = $this->TagHistory->find()->contain([])->where(['tag_id' => $id])->order(['id' => 'DESC'])->hydrate(false)->toArray();
        $nextHistory = $this->TagHistory->find()->select(['Id'=>'id','Created_at'=>'created_at','Modified_at'=>'modfied_at'])->where(['id !='=>$historyid, 'id >=' => $historyid,'tag_id' => $id])->limit(1)->order(['id' => 'ASC'])->hydrate(false)->toArray();
        
        $compare_result = array();
        if($historyid){
            if(!empty($nextHistory)){
                $historyIdNext = $nextHistory[0]['Id'];
                $current_data_compare = $this->TagHistory->get($historyIdNext, ['contain' => []])->toArray();
                $history_data_compare = $this->TagHistory->get($historyid, ['contain' => []])->toArray();
                $tag_history = $this->TagHistory->get($historyid, ['contain' => []])->toArray();
                $compare_result = array_diff_assoc($history_data_compare,$current_data_compare);
                $tag = $this->TagHistory->get($historyIdNext, ['contain' => []]);
            }   
        }
        
        $this->loadModel('Users');
        $allUsers = $this->Users->find('list', ['keyField' => 'id','valueField'=> function($row) { return $row['first_name'] . ' ' . $row['last_name'];}])->hydrate(false)->toArray();
        
        $this->set(compact('tag','user','compare_result','bu_abbr','tag_history','tag_history_list','historyid','allUsers'));
        $this->set('_serialize', ['tag']);
    }

    function sampleFile()
{
    $header_data = [
        'Site Name (Required)',
        'Tag Name (Required)',
        'Description'
    ];
    $this->export_sheet($header_data, 'tags_sample_template');
    exit;
}


    public function tagExport(){
    
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        
        $user = $this->Auth->user();        
        $site_id = '';       
        
        $user_role_id = $user['user_role_id'];

        $site_id = $this->request->data('site_id');


        $condition['Tags.status !='] = 2;
        if ($site_id != "all") {
            $condition['Tags.site_id'] = $site_id;
        }


        $alltags = $this->Tags->find()->contain(['Sites'])->where($condition)->order(['Tags.id'=> 'ASC'])->hydrate(false)->toArray();

            /* To export Excel */
            $excel2 = new Spreadsheet();
            $excel2->getActiveSheet()->getStyle("A1:N1")->getFont()->setBold(true);

            foreach(range('A','D') as $columnID) {
                $excel2->getActiveSheet()->getColumnDimension($columnID)
                    ->setAutoSize(true);
            }

            $worksheet = $excel2->setActiveSheetIndex(0);


            $header = ['Site Name','Tag Name' ,'Description'];

            $l = sizeof($header);
            $k = 0;
            for ($i = 1; $i <= $l; $i++) {
                $worksheet->setCellValueByColumnAndRow($i, 1, $header[$k]);
                $k++;
            }


            $i = 0;
            $j = 0;

            foreach ($alltags as $k => $v) { 


                //$worksheet->setCellValueByColumnAndRow($j + 0, ($i + 2), $v['id']);
                $worksheet->setCellValueByColumnAndRow($j + 1, ($i + 2), $v['site']['site_name']);
                $worksheet->setCellValueByColumnAndRow($j + 2, ($i + 2), $v['tag_name']);
                $worksheet->setCellValueByColumnAndRow($j + 3, ($i + 2), $v['description']);
                $i++;
            }

            $objWriter = IOFactory::createWriter($excel2, 'Xlsx');


            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment;filename="TagsExcel.xlsx"');
            header('Cache-Control: max-age=0');

            $objWriter->save('php://output');

            exit;
    }


    /** //Import Process New */

     /** import Process */
    public function import(){	
        $user = $this->Auth->user();
        $user_role_id = $user['user_role_id'];
        // $access = Configure::read('import_menu_access');
        // if (!in_array($user_role_id, $access)) {
        //     $this->Flash->error(__(Configure::read('email.token_empty')));
        //     return $this->redirect(['action' => 'index']);
        // }
        $businessUnitId = $this->Auth->user('business_unit');
        $this->loadModel('BusinessUnits');
        $sites = $this->BusinessUnits->find()->select(['Sites.id'])->contain(['Sites'])->where(['BusinessUnits.id' => $businessUnitId])->hydrate(false)->first();
        $selectedSites = '';
        if(!empty($sites)){
            $selectedSites = $sites['site']['id'];
        }

         $current_user_id = $this->Auth->user('id');
         $import_folder = 'tags';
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

                     $selected_site = $posted_data['site_id'];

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
                                     


                                     /** get imported site */
                                    $imported_site = isset($sheetData[0][1])?$sheetData[0][1]:null;
                                    
                                    $imported_site_id = $this->searchArray($all_sites,['site_name'=>$imported_site]);
                                    $site_id = (!empty($imported_site_id))?$imported_site_id[0]['id']:0;
                            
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
                                                $site = (isset($v[0]) && trim($v[0])!='')?trim($v[0]):null;
                                         $tag_name = (isset($v[1]) && trim($v[1])!='')?trim($v[1]):null;
                                         $description = (isset($v[2]) && trim($v[2])!='')?trim($v[2]):null;
                                          
                                            /** site id */
                                         //   echo $site."<br>";
                                         $checkSiteID = $this->searchArray($all_sites,['site_name'=>$site]);
                                         $err .= (count($checkSiteID)==0)?'Invalid Site name, ':'';	
                                         // echo '<pre>'; print_r($checkSiteID); die;
                                        $site_id = (!empty($checkSiteID))?$checkSiteID[0]['id']:0;
                                        
                                        
                                        
                                        if($selected_site != "all") {
                                            $err .= ($selected_site != $site_id)?'Tags belongs to different site, ':'';
                                        }
                                        
                                        /** Validating Data */										
                                        $err .= (is_null($site))?'Site Name is required, ':'';
                                        $err .= (is_null($tag_name))?'Tag Name is required, ':'';
                                        
                                        
                                        

                                        
                                        
                                        
                                        
                                        
                                         if(trim($err)!=''){ $error++; $err = rtrim($err,', ');}
                                         $sheetData[$k]['errors'] = $err;
                                         /** //Validating Data */


                                         $check_record = $this->Tags->find('all')->select(['id'])->where(['status !=' => 2, 'site_id' => $site_id , 'tag_name' => $tag_name ])->first();
                                         
                                         
                                         /** Setting data array  */ 
                                         if(empty($check_record)){
                                             
                                             
                                             $Data_to_insert[] = [
                                                 'site_id'=> $site_id,
                                                'tag_name'=> $tag_name,
                                                'description'=> $description,
                                                'status'=> 0,
                                                'created_by'=> $current_user_id 
                                            ];	
                                            
                                        }else{
                                            $Data_to_update[] = [
                                                'id' => $check_record->id,
                                                'site_id'=> $site_id,
                                                'tag_name'=> $tag_name,
                                                'status'=> 0,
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
                                                    'UPDATE tags SET
                                                prev_status= status,
                                                modified_by = ' . $current_user_id . ',
                                                deleted_by_import_id = ' . $import_log_id . ',
                                                modfied_at = "' . date('Y-m-d H:i:s') . '",
                                                status = 2
                                                where status != 2'
                                                );




                                             /** Adding new records */
                                             if(!empty($Data_to_insert)){
                                                foreach($Data_to_insert as $key=>$val){
                                                   // print_r($val); die();
                                                    $entity =  $this->Tags->newEntity();
                                                    $patched = $this->Tags->patchEntity($entity, $val);
                                                    $result = $this->Tags->save($patched); 
                                                   
              
                                                }
                                                          
                                             }
                                             /** //Adding new records */
 
                                            foreach ($Data_to_update as $kk => $vv) {
                                                /** Check and insert if first entry not exist in history */
                                                $this->History->check_previous_history('Tags', 'id', $vv['id'], 'TagHistory', 'tag_id', $vv['id']);

                                                /** Saving single product */
                                                $entity = $this->Tags->find('all')->where(['id' => $vv['id']])->first();

                                                $patched = $this->Tags->patchEntity($entity, $vv);

                                                $result = $this->Tags->save($patched);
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
         $this->set(compact('sheetData','head_data','error','success','history','selectedSites','user_role_id'));
     }

    function importHistory(){}

function viewImportHistory($ImportLogId)
{
    $current_user_id = $this->Auth->user('id');
    $this->loadModel('TagHistory');
    $history_data = $this->TagHistory->find('all')
        ->select([
            'TagHistory.id',
            'TagHistory.site_id',
            'TagHistory.tag_name',
            'new_records' => "(select count(id) from tag_history where tag_id = TagHistory.tag_id and id > TagHistory.id)",
        ])
        ->where(['TagHistory.import_log_id' => $ImportLogId]);

    // if ($this->request->is('post')) {
    //     $connection = ConnectionManager::get('default');
    //     try {
    //         $posted_data = $this->request->data();
    //         $history_ids = $posted_data['idds'];

    //         if (!empty($history_ids)) {
    //             $recordUpdated = 0;
    //             for ($x = 0; $x < count($history_ids); $x++) {
    //                 $h_id = $history_ids[$x];
    //                 $recordUpdated = $this->rollBackSingleRecord($h_id, $recordUpdated);
    //             }
    //             if (count($history_ids) == $recordUpdated) {
    //                 $connection->commit();
    //                 $this->Flash->success(__('Success!!! Selected data has been rolled back to previous version'));
    //             } else {
    //                 throw new Exception("Unable to rollback data");
    //             }
    //         } else {
    //             throw new Exception("Please select atleast one record for data rollback");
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
    // }

    $this->set(compact('history_data'));
}


    
    /**
     * Add order tags method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function addOrders()
    {
        $user = $this->request->session()->read('Auth.User');
        $userid = $this->Auth->user('id');
        
        
        $data = $this->request->getData();
        $data['created_by'] = $userid;
        $data['status'] = 0;

        
        if ($this->request->is('post')) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
                die;
            }
            $this->loadmodel('orderTags');
            $order_id = $this->request->getData('order_id');
            $tag_id = $this->request->getData('tag_id');
            $site_id = $this->request->getData('site_id');
            
            if(empty($order_id)){
                $this->Flash->error(__('Request ID must be selected.'));
                return $this->redirect(['action' => 'addOrders']);
            }
            if(empty($tag_id)){
                $this->Flash->error(__('Tags must be selected.'));
                return $this->redirect(['action' => 'addOrders']);
            }


            $insert_arr = [];

            foreach($order_id as $key => $order_val){
                foreach($tag_id as $key => $tag_val){
                    
                    $checkExistin = $this->orderTags->find()
                    ->select(['id'])
                    ->where(['order_id' => $order_val,'tag_id' => $tag_val])
                    ->first();
                    if(empty($checkExistin)){
                        $insert_arr[] = [
                        'order_id' => $order_val,
                        'tag_id' => $tag_val,
                        ];
                    }
                }    

                
                
            }
            
            if(empty($insert_arr)){
                $this->Flash->success(__('The tags sucessfully assigned to orders.'));
                return $this->redirect(['action' => 'index']);
            }
            
            $ordertag = $this->orderTags->newEntities($insert_arr);
            $last_tag = $this->orderTags->saveMany($ordertag);
            if ($last_tag) {

                foreach($order_id as $key => $order_val){
                    $modelArray = array('OrderLotDetails', 'WaferDetails', 'OrderDetails', 'RequiredDocuments', 'OrderNotes', 'OrderTags');
                    $historyData = $this->History->fetchHistoryData('Orders', $order_val, 'id', $modelArray);
                    if ($historyData) {
                        $this->History->saveHistoryData($order_val, $historyData, 'OrderHistory', 'order_id', 'order_lot_details', 'wafer_details', 'order_details', 'OrderLotDetailHistory', 'WaferDetailHistory', 'OrderDetailHistory', 'order_lot_details_id', 'required_documents', 'RequiredDocumentHistory', 'order_notes', 'OrderNoteHistory', 'order_id', 'order_tags', 'OrderTagHistory');
                    }
                }

                $this->Flash->success(__('The tags sucessfully assigned to orders .'));
                return $this->redirect(['action' => 'index']);
          
          
                }
            $this->Flash->error(__('The order tag could not be saved. Please, try again.'));
        }

        $sites = $this->Sites->find()->where(['status' => 0])->hydrate(false)->toArray();
        $sites = array_column($sites,'site_name','id');


        $tags = $this->Tags->find()->where(['status' => 0])->hydrate(false)->toArray();
        $tags = array_column($tags, 'tag_name', 'id');

        $this->loadmodel('Orders');

        $orders = $this->Orders->find()->select(['id','request_id'])
        ->where([])->hydrate(false)->toArray();
        $orders = array_column($orders,'request_id','id');


        $this->set(compact('tag','tags', 'orders', 'sites'));
    }

    function getTagsBySite($site_id){

        $tags = $this->Tags->find()->select(['id', 'tag_name'])
        ->where(['site_id'=> $site_id, 'status' => 0])->hydrate(false)->toArray();
        $tags_arr = array_column($tags, 'tag_name', 'id');

        $html = '';
        foreach($tags_arr as $key  => $value){
            $html .= '<option value="'.$key.'" >'.$value.'</option>';
        }
        echo $html; die;
    }

    function getOrdersBySite($site_id){

        $this->loadmodel('Orders');
        $orders = $this->Orders->find()->select(['id', 'request_id'])
        ->where(['site_id'=> $site_id])->hydrate(false)->toArray();

        $orders_arr = array_column($orders, 'request_id', 'id');

         $html = '';
        foreach($orders_arr as $key  => $value){
            $html .= '<option value="'.$key.'" >'.$value.'</option>';
        }
        echo $html; die;
    }

}
