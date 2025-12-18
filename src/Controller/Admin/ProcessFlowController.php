<?php
namespace App\Controller\Admin;

use Cake\Event\Event;
use Cake\Core\Configure;
use Cake\Filesystem\File;
use Cake\Filesystem\Folder;
use Cake\ORM\TableRegistry;
use App\Controller\AppController;
use Cake\Core\Exception\Exception;
use Cake\Datasource\ConnectionManager;

/**
 * ProcessFlow Controller
 *
 * @property \App\Model\Table\ProcessFlowTable $ProcessFlow
 *
 * @method \App\Model\Entity\ProcessFlow[] paginate($object = null, array $settings = [])
 */
class ProcessFlowController extends AppController
{
    protected $editable = true;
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
        $this->loadModel('ProcessFlows');
    }

    public function beforeFilter(Event $event) {
        parent::beforeFilter($event);
        if(!$this->request->is('ajax')){
            $this->authCheckManual('process_flow_access');
        }
        /* move to common traits
        $user = $this->request->session()->read('Auth.User');
        if (!in_array($user['user_role_id'], Configure::read('process_flow_access'))) {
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
        $this->loadModel('ProcessFlowHistory');
        $this->loadModel('Sites');
        $condition = [];
        $sites = $this->Sites->find('list', ['keyField' => 'id', 'valueField' => function($row) {
            return $row['site_name'];
        }])->where(['status' => 0])->order(['Sites.site_name' => 'asc'])->hydrate(false)->toArray();  
        $queryArray = $this->request->query();
        $session = $this->request->session();
        if(!empty($queryArray)){            
            $session->write('search_history.processflow_listing', $queryArray);
        }else{
            $session->delete('search_history.processflow_listing');
        }
        $history_data = $this->ProcessFlowHistory->find('list',['keyField' => 'id','valueField'=>'process_flows_id'])->select('process_flows_id')->hydrate(false)->toArray();
        $process_flow_history = array();
        if(!empty($history_data)){
            $valsCount = array_count_values($history_data);
            $process_flow_history = array_unique($history_data);
        }
        if (empty($this->request->query('clear'))) {
        if($this->request->query('site_id')){
            $searchordersiteid = $this->request->query('site_id');
            //$searchordersiteids  = implode(',', $searchordersiteid);
            $condition['ProcessFlows.site_id IN']  = $searchordersiteid;
        }
        else{
            if(!isset($_GET['site_id'])){ 
                $searchordersiteid  = $this->logged_in_user_site_id();
                if($searchordersiteid>0){                     
                    $condition['ProcessFlows.site_id IN']  = $searchordersiteid;
                }                
            }
        } 
    }
        $this->paginate = [
            'maxLimit' => Configure::read('listing_rows_custom'),
            'limit' => Configure::read('listing_rows_custom'),
            'conditions' => $condition,
        ];
        
        $processFlow = $this->paginate($this->ProcessFlows->find('all')->where(['status'=> 0])->order(['name'])); 
        
        $this->set(compact('processFlow','process_flow_history','valsCount','searchordersiteid','sites'));
    }

    /**
     * View method
     *
     * @param string|null $id Process Flow id.
     * @return \Cake\Http\Response|void
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    // public function view($id = null)
    // {
    //     $processFlow = $this->ProcessFlows->get($id, [
    //         'contain' => []
    //     ]);

    //     $this->set('processFlow', $processFlow);
    // }

    private function uploadDocument($path, $fieldName, $allowArr, $required = true){
        $size = 1024 * 1024 * 10;
        $file = "";
        /** Validate Params */
        if(!empty($path) && !empty($fieldName) && $required == true){
            /** Validate file */
            $fileName = $this->request->data[$fieldName]['name'];
            if(empty($fileName)){
                throw new Exception(ucwords($fieldName)." file cannot be blank.");
            }
            /** Validate File Extension */
            $ext = pathinfo($fileName, PATHINFO_EXTENSION);

            if(!in_array($ext, $allowArr)){
                throw new Exception(ucwords($fieldName)." file type not allow. only ".implode(' ,', $allowArr));
            }

            /** validate File Size */
            if($size <= $this->request->data[$fieldName]['size']){
                throw new Exception("File size is to large.");
            }

            /** File Temp path */
            $temp = $this->request->data[$fieldName]['tmp_name'];

            /** Create Directory If Not Exists */
            $dir = new Folder($path, true, 0755);
            $uploadPath = $dir->path;
            
            /** CreateUnique Filename */
            $file = uniqid().'.'.$ext;
            $uploadFile = $uploadPath.$file;
            
            if(!move_uploaded_file($temp,$uploadFile)){
                /** File Not Uploaded */
                $file = "";
            }
        }
        /**Return Response */
        return $file;
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add_old(){
        ini_set('max_upload_size', '10M');
        $user = $this->Auth->user();
        $userid = $this->Auth->user('id');
        $processFlow = $this->ProcessFlows->newEntity();
        if ($this->request->is(['post', 'put'])) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
                die;
            }
            // $this->autoRender = false ;
            $postArr = $this->request->getData();
            $connection = ConnectionManager::get('default');
            try{
                $connection->begin();
                $postArr['document'] = $postArr['document']['name'];
                $postArr['image'] = $postArr['image']['name'];
                $postArr['created_by'] = $userid;
                $processEntity = $this->ProcessFlows->patchEntity($processFlow, $postArr);
                
                if($result = $this->ProcessFlows->save($processEntity)){
                    $processFlowId = $result->id;
                    /** History data */
                   /* if (!empty($processFlowId))
                    {
                        $this->loadModel('ProcessFlowDetails');
                        $modelArray = array('ProcessFlowDetails');
                        $historyData = $this->History->fetchHistoryData('ProcessFlows',$processFlowId,'id',$modelArray);
                        if($historyData){
                        $this->History->saveHistoryDatas($processFlowId,$historyData,'ProcessFlowHistory','process_flows_id');
                        }
                    }*/
                    $DocsArr = array();
                    $path = WWW_ROOT.'img/uploads/processflow/'.$processFlowId.'/';
                    /** Upload Document */
                    $documentAllowded = ['pdf','doc','docx','txt','xls','xlsx','xlsx', 'ppt', 'pptx'];
                    
                    if($postArr['document']){
                        $DocsArr['document'] = $this->uploadDocument($path, 'document', $documentAllowded);
                    }
                    /** Upload Image */
                    $imgeAllowed = ['png', 'jpg', 'jpeg', 'gif','JPG'];
                    if($postArr['document']){
                        $DocsArr['image'] = $this->uploadDocument($path, 'image', $imgeAllowed);
                    }
                    
                    if(!empty($DocsArr)){
                        $process = $this->ProcessFlows->get($processFlowId);
                        $processEntity = $this->ProcessFlows->patchEntity($process, $DocsArr);
                    }
                    if(!$this->ProcessFlows->save($processEntity)){
                        throw new Exception('Unable to save the process flow document / Image.');
                    } else {
                        /**
                         * Save Process flow details
                         */
                        if(!empty($postArr['detail']['recipeid'])){
                            $detailsArr = array();
                            foreach ($postArr['detail']['recipeid'] as $key => $value) {
                                $detailsArr[$key]['process_flow_id'] = $processFlowId;
                                $detailsArr[$key]['recipe_id'] = $postArr['detail']['recipeid'][$key];
                                $detailsArr[$key]['tool_id'] = $postArr['detail']['toolid'][$key];
                                $detailsArr[$key]['tool_cost'] = $postArr['detail']['toolcost'][$key];
                                $detailsArr[$key]['created_by'] = $userid;
                            }
                            $this->loadModel('ProcessFlowDetails');
                            $entities = $this->ProcessFlowDetails->newEntities($detailsArr);
                            $result = $this->ProcessFlowDetails->saveMany($entities);
                            $modelArray = array('ProcessFlowDetails');
                            $historyData = $this->History->fetchHistoryData('ProcessFlows',$processFlowId,'id',$modelArray);
                          // pr($historyData);
                            if($historyData){
                                $this->History->saveHistoryDatas($processFlowId,$historyData,'ProcessFlowHistory','process_flows_id','process_flow_details','','','ProcessFlowDetailHistory');
                            }
                        }
                    }

                    $connection->commit();
                    $this->Flash->success(__('The process flow saved sucessfully.'));
                    return $this->redirect(['action' => 'index']);
                } else {                                        
                    throw new Exception('Unable to save the process flow.');
                }
                
            } catch(\Exception $e){
                $connection->rollback();
                $message = $e->getMessage();
                $this->Flash->error(__($message));
            } catch (\PDOException $e) {
                $connection->rollback();
                $message = $e->getMessage();
                $this->Flash->error(__('The process flow could not be saved. Please, try again.'));
            }
        }
        $this->set(compact('processFlow'));
    }

    public function add(){
        ini_set('max_upload_size', '10M');
        $user = $this->Auth->user();
        $userid = $this->Auth->user('id');
        $processFlow = $this->ProcessFlows->newEntity();
        if ($this->request->is(['post', 'put'])) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
                die;
            }
            // $this->autoRender = false ;
            $postArr = $this->request->getData();
          //  pr($postArr); die();
            $connection = ConnectionManager::get('default');
            try{
                $connection->begin();
                $postArr['document'] = $postArr['document']['name'];
                $postArr['image'] = $postArr['image']['name'];
                $postArr['created_by'] = $userid;
                $processEntity = $this->ProcessFlows->patchEntity($processFlow, $postArr);
                
                if($result = $this->ProcessFlows->save($processEntity)){
                    $processFlowId = $result->id;
                    /** History data */
                   /* if (!empty($processFlowId))
                    {
                        $this->loadModel('ProcessFlowDetails');
                        $modelArray = array('ProcessFlowDetails');
                        $historyData = $this->History->fetchHistoryData('ProcessFlows',$processFlowId,'id',$modelArray);
                        if($historyData){
                        $this->History->saveHistoryDatas($processFlowId,$historyData,'ProcessFlowHistory','process_flows_id');
                        }
                    }*/
                    $DocsArr = array();
                    $path = WWW_ROOT.'img/uploads/processflow/'.$processFlowId.'/';
                    /** Upload Document */
                    $documentAllowded = ['pdf','doc','docx','txt','xls','xlsx','xlsx', 'ppt', 'pptx'];
                    
                    if($postArr['document']){
                        $DocsArr['document'] = $this->uploadDocument($path, 'document', $documentAllowded);
                    }
                    /** Upload Image */
                    $imgeAllowed = ['png', 'jpg', 'jpeg', 'gif','JPG'];
                    if($postArr['document']){
                        $DocsArr['image'] = $this->uploadDocument($path, 'image', $imgeAllowed);
                    }
                    
                    if(!empty($DocsArr)){
                        $process = $this->ProcessFlows->get($processFlowId);
                        $processEntity = $this->ProcessFlows->patchEntity($process, $DocsArr);
                    }
                    if(!$this->ProcessFlows->save($processEntity)){
                        throw new Exception('Unable to save the standard process flow document / Image.');
                    } else {
                        /**
                         * Save Process flow details
                         */
                        if(!empty($postArr['detail']['recipeid'])){
                            $detailsArr = array();
                            foreach ($postArr['detail']['recipeid'] as $key => $value) {
                                $detailsArr[$key]['process_flow_id'] = $processFlowId;
                                $detailsArr[$key]['recipe_id'] = $postArr['detail']['recipeid'][$key];
                                $detailsArr[$key]['tool_id'] = $postArr['detail']['toolid'][$key];
                                $detailsArr[$key]['tool_cost'] = $postArr['detail']['toolcost'][$key];
                                $detailsArr[$key]['created_by'] = $userid;
                            }
                            $this->loadModel('ProcessFlowDetails');
                            $entities = $this->ProcessFlowDetails->newEntities($detailsArr);
                            $result = $this->ProcessFlowDetails->saveMany($entities);
                            $modelArray = array('ProcessFlowDetails');
                            $historyData = $this->History->fetchHistoryData('ProcessFlows',$processFlowId,'id',$modelArray);
                          // pr($historyData);
                            if($historyData){
                                $this->History->saveHistoryDatas($processFlowId,$historyData,'ProcessFlowHistory','process_flows_id','process_flow_details','','','ProcessFlowDetailHistory');
                            }
                        }
                    }

                    $connection->commit();
                    $this->Flash->success(__('The standard process flow saved sucessfully.'));
                    return $this->redirect(['action' => 'index']);
                } else {                                        
                    throw new Exception('Unable to save the process flow.');
                }
                
            } catch(\Exception $e){
                $connection->rollback();
                $message = $e->getMessage();
                $this->Flash->error(__($message));
            } catch (\PDOException $e) {
                $connection->rollback();
                $message = $e->getMessage();
                $this->Flash->error(__('The standard process flow could not be saved. Please, try again.'));
            }
        }

        $this->loadModel('ProcessType');
        $this->loadModel('RecipeParameters');
        $processTypes = $this->ProcessType->find('all')->contain(['ProcessParameters' => function($q) {
                return $q->order(['id' => 'asc']);
            }, 'ProcessParameters.ProcessParameterValues'  => function($q) {
                        return $q->contain([
                            'SynonymValues' => function($q){
                                return $q->select([
                                    'id',
                                    'synonym_id',
                                    'synonym_name',
                                    'parameter_values_id',
                                    'syn'=>'Synonyms.name'
                                ])->contain([
                                    'Synonyms'
                                ]);
                            }
                            ])->where(['ProcessParameterValues.status IN' => [0,3]]);
                    }])->where(['ProcessType.status' => 0])->order(['process_type'])->hydrate(false)->toArray();
                    
        // $processTypes = $this->ProcessType->find('all')->contain(['ProcessParameters' => function($q) {
        //                 return $q->order(['id' => 'asc']);
        //             }, 'ProcessParameters.ProcessParameterValues' => function($q) {
        //                 return $q->where(['ProcessParameterValues.status' => 0]);
        //             }])->where(['ProcessType.status' => 0])->order(['process_type'])->hydrate(false)->toArray();
        if (!empty($processTypes)) {
            foreach ($processTypes as $k => $processType) {
                $resulthexid = $this->RecipeParameters->find('list', ['keyField' => 'toolid', 'valueField' => 'hexid'])->select(['toolid' => 'Tools.id', 'hexid' => 'Tools.hex_id'])->where(['RecipeParameters.process_type_id' => $processType['id'], 'Recipes.status' => 0, 'Tools.status' => 0])->contain(['Recipes.Tools'])->group(['hexid'])->hydrate(false)->toArray();

                //$resulthexid = $this->Recipes->find('list', ['keyField' => 'toolid', 'valueField' => 'hexid'])->select(['toolid' => 'Tools.id','hexid' => 'Tools.hex_id'])->where(['Recipes.recipe_process_type' => $processType['id'], 'Recipes.status' => 0, 'Tools.status' => 0])->group(['hexid'])->contain(['Tools'])->hydrate(false)->toArray();
                $processTypes[$k]['resulthexid'] = $resulthexid;
            }
        }            

        $site_url = Configure::read('site_url');
        $japan_id = Configure::read('japan_id');
        $japanids = implode(',',$japan_id);

        $this->loadModel('BusinessUnits');
        $this->loadModel('Sites');
        $businessUnitId = $this->Auth->user('business_unit'); 
        $sites = $this->BusinessUnits->find()->select(['Sites.id', 'BusinessUnits.project_code_required'])->contain(['Sites'])->where(['BusinessUnits.id' => $businessUnitId])->hydrate(false)->first();         
        $selectedSitesUser = (!empty($sites))?$sites['site']['id']:0; 
        $ChangeAddBtnID = 1;   
               
        $sites = $this->Sites->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                        return $row['site_name'];
                    }])->where(['status' => 0])->order(['Sites.site_name' => 'asc'])->hydrate(false)->toArray();  
        $this->set(compact('processFlow','processTypes','japanids','selectedSitesUser','ChangeAddBtnID','sites'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Process Flow id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit_old($id = null){
        $user = $this->Auth->user();
        $userid = $this->Auth->user('id');

        $processFlowdetails = $this->ProcessFlows->find()
            ->contain([
                'ProcessFlowDetails' => function($q){
                    return $q->contain(['Tools', 'Recipes'])->where([
                        'ProcessFlowDetails.status' => 0
                    ]);
                }
            ])->where([
                'ProcessFlows.id' => $id,
                'ProcessFlows.status' => 0,
            ])->first();
            
        $processFlowDetailsArray = $processFlowdetails->process_flow_details;
        // pr($processFlowDetailsArray);
        $processFlow = $this->ProcessFlows->get($id, [
            'contain' => []
        ]);
        if (empty($processFlow)) { 
                  return $this->redirect(['controller'=>'process-flow','action' => 'index']);
        }
        if ($this->request->is(['post', 'put'])) {
            $connection = ConnectionManager::get('default');
            try{
                $connection->begin();
                $postArr = $this->request->getData();
                $document = $postArr['document'];
                $image = $postArr['image'];
                if(empty($postArr['document']['tmp_name'])){                      
                    $prev_doc = $this->request->data['prev_doc'];
                    $postArr['document'] = $prev_doc;
                }else{
                    $postArr['document'] = $postArr['document']['name'];                
                } 
                if(empty($postArr['image']['tmp_name'])){
                    $prev_img = $this->request->data['prev_img'];
                    $postArr['image'] = $prev_img;
                }else{
                    $postArr['image'] = $postArr['image']['name'];
                }  
                $processEntity = $this->ProcessFlows->patchEntity($processFlow, $postArr);
                if($result = $this->ProcessFlows->save($processEntity)){
                    $processFlowId = $result->id;
                    /* save history */
                    // pr ($processEntity);
                    /* if (!empty($processFlowId))
                    {
                        $this->loadModel('ProcessFlowDetails');
                        $modelArray = array('ProcessFlowDetails');
                        $historyData = $this->History->fetchHistoryData('ProcessFlows',$processFlowId,'id',$modelArray);
                        if($historyData){
                        $this->History->saveHistoryDatas($processFlowId,$historyData,'ProcessFlowHistory','process_flows_id');
                        }
                    } */
                    $DocsArr = array();
                    $path = WWW_ROOT.'img/uploads/processflow/'.$result->id.'/';
                    $prev_doc = $this->request->data['prev_doc'];
                    
                    /** Upload Document */
                    
                    if(!empty($document['tmp_name'])){
                        $documentAllowded = ['pdf','doc','docx','txt','xls','xlsx','xlsx', 'ppt', 'pptx'];
                        $DocsArr['document'] = $this->uploadDocument($path, 'document', $documentAllowded);
                    }
                    
                    /** Upload Image */
                    if(!empty($image['tmp_name'])){
                        $imgeAllowed = ['png', 'jpg', 'jpeg', 'gif','JPG'];
                        $DocsArr['image'] = $this->uploadDocument($path, 'image', $imgeAllowed);
                    }

                    if(!empty($DocsArr)){
                        $process = $this->ProcessFlows->get($result->id);
                        $processEntity = $this->ProcessFlows->patchEntity($process, $DocsArr);
                        
                        if(!$this->ProcessFlows->save($processEntity)){
                            throw new Exception('Unable to update the standard process flow document / Image.');
                        } 
                    }

                    if(isset($postArr['detail']['recipeid']) && !empty($postArr['detail']['recipeid'])){
                        $this->loadModel('ProcessFlowDetails');

                        $this->ProcessFlowDetails->find('all')
                            ->where([
                                'process_flow_id' => $id
                            ])->update()->set([
                                'status' => 2,
                                'modified_by' => $userid,
                            ])->execute();


                //             $this->UserEnrollments->find('all')->where([
                // 'id in'=> $data
                // ])->update()->set([
                //     'status' => DELETED_STATUS,
                //     'modified_by' => $this->getLoggedInUserid(),
                // ])->execute();

                        $detailsArr = array();
                        foreach ($postArr['detail']['recipeid'] as $key => $value) {
                            $detailsArr[$key]['process_flow_id'] = $id;
                            $detailsArr[$key]['recipe_id'] = $postArr['detail']['recipeid'][$key];
                            $detailsArr[$key]['tool_id'] = $postArr['detail']['toolid'][$key];
                            $detailsArr[$key]['tool_cost'] = $postArr['detail']['toolcost'][$key];
                            $detailsArr[$key]['created_by'] = $userid;
                        }

                        
                        $entities = $this->ProcessFlowDetails->newEntities($detailsArr);
                        $result = $this->ProcessFlowDetails->saveMany($entities);
                        $this->loadModel('ProcessFlowDetails');
                        $modelArray = array('ProcessFlowDetails');
                        $historyData = $this->History->fetchHistoryData('ProcessFlows',$processFlowId,'id',$modelArray);
                        if($historyData){
                            $this->History->saveHistoryDatas($processFlowId,$historyData,'ProcessFlowHistory','process_flows_id','process_flow_details','','','ProcessFlowDetailHistory');
                        }
                    }


                    $connection->commit();
                    $this->Flash->success(__('The standard process flow updated sucessfully.'));
                    return $this->redirect(['action' => 'index']);
                    
                } else {
                    throw new Exception('Unable to update the process flow.');
                }
                
            } catch(\Exception $e){
                $connection->rollback();
                $message = $e->getMessage();
                $this->Flash->error(__($message));
            } catch (\PDOException $e) {
                $connection->rollback();
                $message = $e->getMessage();
                $this->Flash->error(__('The standard process flow could not be updated. Please, try again.'));
            }
        }

        $this->loadModel('Recipes');
        $receipes = $this->Recipes->find('all')->select([
            'id',
            'recipeid',
            'tool_id',
        ])->where([
            'recipeid !=' => ''
        ]);

        $this->loadModel('Tools');
        $tools = $this->Tools->find()->select([
            'id',
            'tool_name',
            'hex_id',
        ]);

        $editable = $this->editable;

        $site_url = Configure::read('site_url');
        $this->set(compact('processFlow', 'site_url', 'processFlowDetailsArray', 'receipes', 'tools', 'editable'));
    }
    public function edit($id = null){
        $user = $this->Auth->user();
        $userid = $this->Auth->user('id');
        $refer_url = [];
        $search_history = $this->request->session()->read('search_history');
        if(!empty($search_history)){
            if(isset($search_history['processflow_listing']) && !empty($search_history['processflow_listing'])){
                $refer_url = $search_history['processflow_listing'];
            }
        }
        $processFlowdetails = $this->ProcessFlows->find()
            ->contain([
                'ProcessFlowDetails' => function($q){
                    return $q->contain(['Tools', 'Recipes'])->where([
                        'ProcessFlowDetails.status' => 0
                    ]);
                }
            ])->where([
                'ProcessFlows.id' => $id,
                'ProcessFlows.status' => 0,
            ])->first();
            
        $processFlowDetailsArray = $processFlowdetails->process_flow_details;
        //echo '<pre>'; print_r($processFlowDetailsArray); exit;
        $processFlow = $this->ProcessFlows->get($id, [
            'contain' => []
        ]);
       
        if (empty($processFlow)) { 
                  return $this->redirect(['controller'=>'process-flow','action' => 'index']);
        }
        $selectedSites =  $processFlow['site_id'];
        if ($this->request->is(['post', 'put'])) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
                die;
            }
            $connection = ConnectionManager::get('default');
            try{
                $connection->begin();
                $postArr = $this->request->getData();
                $document = $postArr['document'];
                $image = $postArr['image'];
                if(empty($postArr['document']['tmp_name'])){                      
                    $prev_doc = $this->request->data['prev_doc'];
                    $postArr['document'] = $prev_doc;
                }else{
                    $postArr['document'] = $postArr['document']['name'];                
                } 
                if(empty($postArr['image']['tmp_name'])){
                    $prev_img = $this->request->data['prev_img'];
                    $postArr['image'] = $prev_img;
                }else{
                    $postArr['image'] = $postArr['image']['name'];
                }  
                $processEntity = $this->ProcessFlows->patchEntity($processFlow, $postArr);
                if($result = $this->ProcessFlows->save($processEntity)){
                    $processFlowId = $result->id;
                    /* save history */
                    // pr ($processEntity);
                    /* if (!empty($processFlowId))
                    {
                        $this->loadModel('ProcessFlowDetails');
                        $modelArray = array('ProcessFlowDetails');
                        $historyData = $this->History->fetchHistoryData('ProcessFlows',$processFlowId,'id',$modelArray);
                        if($historyData){
                        $this->History->saveHistoryDatas($processFlowId,$historyData,'ProcessFlowHistory','process_flows_id');
                        }
                    } */
                    $DocsArr = array();
                    $path = WWW_ROOT.'img/uploads/processflow/'.$result->id.'/';
                    $prev_doc = $this->request->data['prev_doc'];
                    
                    /** Upload Document */
                    
                    if(!empty($document['tmp_name'])){
                        $documentAllowded = ['pdf','doc','docx','txt','xls','xlsx','xlsx', 'ppt', 'pptx'];
                        $DocsArr['document'] = $this->uploadDocument($path, 'document', $documentAllowded);
                    }
                    
                    /** Upload Image */
                    if(!empty($image['tmp_name'])){
                        $imgeAllowed = ['png', 'jpg', 'jpeg', 'gif','JPG'];
                        $DocsArr['image'] = $this->uploadDocument($path, 'image', $imgeAllowed);
                    }

                    if(!empty($DocsArr)){
                        $process = $this->ProcessFlows->get($result->id);
                        $processEntity = $this->ProcessFlows->patchEntity($process, $DocsArr);
                        
                        if(!$this->ProcessFlows->save($processEntity)){
                            throw new Exception('Unable to update the standard process flow document / Image.');
                        } 
                    }

                    if(isset($postArr['detail']['recipeid']) && !empty($postArr['detail']['recipeid'])){
                        $this->loadModel('ProcessFlowDetails');

                        $this->ProcessFlowDetails->find('all')
                            ->where([
                                'process_flow_id' => $id
                            ])->update()->set([
                                'status' => 2,
                                'modified_by' => $userid,
                            ])->execute();


                //             $this->UserEnrollments->find('all')->where([
                // 'id in'=> $data
                // ])->update()->set([
                //     'status' => DELETED_STATUS,
                //     'modified_by' => $this->getLoggedInUserid(),
                // ])->execute();

                        $detailsArr = array();
                        foreach ($postArr['detail']['recipeid'] as $key => $value) {
                            $detailsArr[$key]['process_flow_id'] = $id;
                            $detailsArr[$key]['recipe_id'] = $postArr['detail']['recipeid'][$key];
                            $detailsArr[$key]['tool_id'] = $postArr['detail']['toolid'][$key];
                            $detailsArr[$key]['tool_cost'] = $postArr['detail']['toolcost'][$key];
                            $detailsArr[$key]['created_by'] = $userid;
                        }

                        
                        $entities = $this->ProcessFlowDetails->newEntities($detailsArr);
                        $result = $this->ProcessFlowDetails->saveMany($entities);
                        $this->loadModel('ProcessFlowDetails');
                        $modelArray = array('ProcessFlowDetails');
                        $historyData = $this->History->fetchHistoryData('ProcessFlows',$processFlowId,'id',$modelArray);
                        if($historyData){
                            $this->History->saveHistoryDatas($processFlowId,$historyData,'ProcessFlowHistory','process_flows_id','process_flow_details','','','ProcessFlowDetailHistory');
                        }
                    }


                    $connection->commit();
                    $this->Flash->success(__('The standard process flow updated sucessfully.'));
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
                    
                } else {
                    throw new Exception('Unable to update the process flow.');
                }
                
            } catch(\Exception $e){
                $connection->rollback();
                $message = $e->getMessage();
                $this->Flash->error(__($message));
            } catch (\PDOException $e) {
                $connection->rollback();
                $message = $e->getMessage();
                $this->Flash->error(__('The standard process flow could not be updated. Please, try again.'));
            }
        }

        $this->loadModel('Recipes');
        $receipes = $this->Recipes->find('all')->select([
            'id',
            'recipeid',
            'tool_id',
        ])->contain(['tools'=>function($q){ return $q->select(['master_tool_cost'=>'cost']); }])->where([
            'recipeid !=' => ''
        ]);
            
        $this->loadModel('Tools');
        $tools = $this->Tools->find()->select([
            'id',
            'tool_name',
            'hex_id',
        ]);

        $editable = $this->editable;
             
        $this->loadModel('ProcessType');
        $this->loadModel('RecipeParameters');
        $processTypes = $this->ProcessType->find('all')->contain(['ProcessParameters' => function($q) {
                return $q->order(['id' => 'asc']);
            }, 'ProcessParameters.ProcessParameterValues'  => function($q) {
                        return $q->contain([
                            'SynonymValues' => function($q){
                                return $q->select([
                                    'id',
                                    'synonym_id',
                                    'synonym_name',
                                    'parameter_values_id',
                                    'syn'=>'Synonyms.name'
                                ])->contain([
                                    'Synonyms'
                                ]);
                            }
                            ])->where(['ProcessParameterValues.status IN' => [0,3]]);
                    }])->where(['ProcessType.status' => 0])->order(['process_type'])->hydrate(false)->toArray();
        // $processTypes = $this->ProcessType->find('all')->contain(['ProcessParameters' => function($q) {
        //                 return $q->order(['id' => 'asc']);
        //             }, 'ProcessParameters.ProcessParameterValues' => function($q) {
        //                 return $q->where(['ProcessParameterValues.status' => 0]);
        //             }])->where(['ProcessType.status' => 0])->order(['process_type'])->hydrate(false)->toArray();

        if (!empty($processTypes)) {
            foreach ($processTypes as $k => $processType) {
                $resulthexid = $this->RecipeParameters->find('list', ['keyField' => 'toolid', 'valueField' => 'hexid'])->select(['toolid' => 'Tools.id', 'hexid' => 'Tools.hex_id'])->where(['RecipeParameters.process_type_id' => $processType['id'], 'Recipes.status' => 0, 'Tools.status' => 0])->contain(['Recipes.Tools'])->group(['hexid'])->hydrate(false)->toArray();

                //$resulthexid = $this->Recipes->find('list', ['keyField' => 'toolid', 'valueField' => 'hexid'])->select(['toolid' => 'Tools.id','hexid' => 'Tools.hex_id'])->where(['Recipes.recipe_process_type' => $processType['id'], 'Recipes.status' => 0, 'Tools.status' => 0])->group(['hexid'])->contain(['Tools'])->hydrate(false)->toArray();
                $processTypes[$k]['resulthexid'] = $resulthexid;
            }
        }            

        $site_url = Configure::read('site_url');
        $japan_id = Configure::read('japan_id');
        $japanids = implode(',',$japan_id);

        $this->loadModel('BusinessUnits');
        $this->loadModel('Sites');
        $businessUnitId = $this->Auth->user('business_unit'); 
        $sites = $this->BusinessUnits->find()->select(['Sites.id', 'BusinessUnits.project_code_required'])->contain(['Sites'])->where(['BusinessUnits.id' => $businessUnitId])->hydrate(false)->first();         
        $selectedSitesUser = (!empty($sites))?$sites['site']['id']:0; 
        $ChangeAddBtnID = 1;    
        $sites = $this->Sites->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                        return $row['site_name'];
                    }])->where(['status' => 0])->order(['Sites.site_name' => 'asc'])->hydrate(false)->toArray();       
        $this->set(compact('processFlow', 'site_url', 'processFlowDetailsArray', 'receipes', 'tools', 'editable','processTypes','japanids','selectedSitesUser','ChangeAddBtnID','sites','selectedSites','refer_url'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Process Flow id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null){
        $this->request->allowMethod(['post', 'delete']);
        if($this->view_only == 2){
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
            die;
        }
        $connection = ConnectionManager::get('default');
        try{
            $connection->begin();
            $this->ProcessFlows->find('all')
                ->where([
                    'id' => $id
                ])->update()->set([
                    'status' => 2,
                    'modified_by' => $userid,
                ])->execute();

            $this->loadModel('ProcessFlowDetails');
            $this->ProcessFlowDetails->find('all')
                ->where([
                    'process_flow_id' => $id
                ])->update()->set([
                    'status' => 2,
                    'modified_by' => $userid,
                ])->execute();
            $connection->commit();
            $modelArray = array('ProcessFlowDetails');
            $historyData = $this->History->fetchHistoryData('ProcessFlows',$id,'id',$modelArray);
            if($historyData)
            {
                $this->History->saveHistoryDatas($id,$historyData,'ProcessFlowHistory','process_flows_id','process_flow_details','','','ProcessFlowDetailHistory');
            }
            $this->Flash->success(__('The standard process flow has been deleted.'));
        } catch(\Exception $e){
            $connection->rollback();
            $message = $e->getMessage();
            $this->Flash->error(__($message));
        } catch (\PDOException $e) {
            $connection->rollback();
            $message = $e->getMessage();
            $this->Flash->error(__('The standard process flow could not be deleted. Please, try again.'));
        }
        
         
        
        // $processFlow = $this->ProcessFlows->get($id);
        // if ($this->ProcessFlows->delete($processFlow)) {
        //     $this->Flash->success(__('The process flow has been deleted.'));
        // } else {
        //     $this->Flash->error(__('The process flow could not be deleted. Please, try again.'));
        // }

        return $this->redirect(['action' => 'index']);
    }

    public function download() {
        $id = $_GET['id'];
        $filename = $_GET['document'];
        $filename = WWW_ROOT . 'img/uploads/processflow/'.$id.'/'. $filename;
        if (!empty($filename)) {
            // Specify file path.
            $path = ''; // '/uplods/'
            $download_file = $path . $filename;

            // Check file is exists on given path.
            if (file_exists($download_file)) {
                // Getting file extension.
                $extension = explode('.', $filename);
                $extension = $extension[count($extension) - 1];
                // For Gecko browsers
                header('Content-Transfer-Encoding: binary');
                header('Last-Modified: ' . gmdate('D, d M Y H:i:s', filemtime($path)) . ' GMT');
                // Supports for download resume
                header('Accept-Ranges: bytes');
                // Calculate File size
                header('Content-Length: ' . filesize($download_file));
                header('Content-Encoding: none');
                // Change the mime type if the file is not PDF
                header('Content-Type: application/' . $extension);
                // Make the browser display the Save As dialog
                header('Content-Disposition: attachment; filename=' . $filename);
                readfile($download_file);
                exit;
            } else {
                $this->Flash->error(__('File does not exists on given path'));
                return $this->redirect(['action' => 'index']);
            }
        }
    }

    public function uploadRecipeCsv($type) {
        $xx = 0;
        $editable = $this->editable;
        ini_set('memory_limit', '5021M');
        $csv = $this->request->data();
        $k = 1;
        $res = [];
        $html = '';
        $status = "success";
        $checkvaluecount = 1;
        $checkvalue = array();
        $userid = $this->Auth->user('id');
        $site_url = Configure::read('site_url');
        $this->loadModel('Recipes');
        $receipes = $this->Recipes->find('all')->select([
            'id',
            'recipeid',
            'tool_id',
        ])->contain(['tools'=>function($q){ return $q->select(['master_tool_cost'=>'cost']); }])->where([
            'recipeid !=' => ''
        ]);

        $this->loadModel('Tools');
        $tools = $this->Tools->find()->select([
            'id',
            'tool_name',
            'hex_id',
        ]);

        if ( $type == 'html' ){


        $document_file = $this->request->data['file'];

        $docname = $document_file['name'];
        $docname = preg_replace('/[^a-zA-Z0-9-_\.]/','',$docname);
        $ext = strtolower(pathinfo($docname, PATHINFO_EXTENSION));
        if (!empty($docname)) {
            if ($document_file['error'] == 0) {
                $path = WWW_ROOT . 'img/uploads/temp/recipehtml/';
                $allowArr = ['html', 'htm'];
                $filename = $this->uploadDocument($path, 'file', $allowArr);

                $data = file_get_contents($path.$filename);

                $extract_th = "#<th.*>(.+)</th#Ui";
                $extract_tr = "/<tr>(.*)<\\/tr>/isU";
                $extract_td = "/<td.*>(.*)<\\/td>/Ui";

                $this->loadModel('Recipes');

                preg_match_all($extract_tr, $data, $match_tr, PREG_SET_ORDER);
                for ($i = 4; $i < count($match_tr); $i++) {
                    for ($td = 1; $td < count($match_tr[$i]); $td++) {
                        $str = preg_replace("/(\/[^>]*>)([^<]*)(<)/", "\\1\\3", $match_tr[$i][$td]);
                        $str = preg_replace("/[\r\n]*/", "", $match_tr[$i][$td]);
                        $str = str_replace(array("\r", "\n"), "", $match_tr[$i][$td]);
                        preg_match_all($extract_td, $str, $match_td);
                        if (count($match_td['1']) > 180){
                            if (isset($match_td['1']['11'])){
                                $logicalRecipeId = strip_tags($match_td['1']['11']);
                                $logicalRecipeId = trim($logicalRecipeId);
                                if ($logicalRecipeId != "") {
                                    $recipe = $this->Recipes->find()->select(['id' => 'Recipes.id', 'toolid' => 'Tools.id', 'recipe_name' => 'Recipes.recipe_name', 'recipid' => 'Recipes.recipeid', 'toolname' => 'Tools.tool_name', 'toolcost' => 'Tools.cost'])->contain(['Tools'])->where(['recipeid' => $logicalRecipeId])->first();
                                    if (!empty($recipe)) {
                                    $recipe = $recipe->toArray();
                                        //$html .='<tr><td class="addRecipes"><span class="drag-icon"></span></td>';
                                        if($editable == true){
                                            $html .='<tr><td class="text-center"><i class="addRecipeSac fa fa-search" style="cursor:pointer" data-id="recipeSelectBox'.$xx.'"></i>';
                                         //if (in_array($user['user_role_id'], Configure::read('add_suggest_recipe_access'))) {     
                                            $html .= '<img src='.$site_url.'icon-dolor.png width="" class="boxtext recipeiconn" title="Add Recipe Suggestion">';
                                        //}
                                            $html .= '</td>';
                                            /** Recipe Data */
                                            $html .= '<td><div class="showDependentClass"></div><div style="width:100%; height:40px; position:relative">
                                                        <div style="width:100%; height:40px; position:absolute; top:0; left:0; "><input type="hidden" name="note'.$xx.'" autocomplete="off" class="form-control note-input-box1" value=""/>
                                                        </div><select class="form-control recipes_changes" style="background-image:none!important;" id="recipeSelectBox'.$xx.'"  name="detail[recipeid][]"><option value="" data-tool=""></option>';
                                            foreach ($receipes as $key => $value) {
                                                $selected = "";
                                                if($value['recipeid'] == $recipe['recipid']){
                                                    $selected = "selected";
                                                }
                                                $html .= '<option value="'.$value['id'].'" '.$selected.' data-tool="'.$value['tool_id'].'"  data-cost="'.$value['master_tool_cost'].'">'.$value['recipeid'].'</option>';
                                            }
                                            $html .= '</select></div></td>';
                                            
                                            /** Tool Data */
                                            $html .= '<td><div class="showDependentClass"></div><select class="form-control tools_changes" disabled><option value=""></option>';
                                            foreach ($tools as $key => $value) {
                                                $selected = "";
                                                if($value['id'] == $recipe['toolid']){
                                                    $selected = "selected";
                                                }
                                                $html .= '<option value="'.$value['id'].'" '.$selected.'>'.$value['tool_name'].'</option>';
                                            }
                                            $html .= '</select><input type="hidden" name="detail[toolid][]" autocomplete="off" class="note-input-box" value=' . $recipe['toolid'] . '></td>';

                                            $html .= '<td class="cost-block"><input type="text" class="tool-cost" name="detail[toolcost][]" value=' . $recipe['toolcost'] . ' step="1" min="0"/></td>';
                                            $html .= '<td class="actions">';                                       
                                            $html .= '<a href="javascript:void(0)"><i class="fa fa-plus addprocessflowData" aria-hidden="true" data-id="recipeSelectBox'.$xx.'" title="Add"></i></a><a href="javascript:void(0)"><i class="fa fa-remove removeLotRow" aria-hidden="true" title="Remove"></i></a></td>';

                                            $html .= '</tr>';
                                            $xx++;
                                        } else {
                                            $html .='<tr>';
                                            /** Recipe Data */
                                            $html .= '<td><div class="showDependentClass"></div><div class="SuggestNote">' . $recipe['recipid'] .'</div><input type="hidden" name="detail[recipeid][]" autocomplete="off" class="note-input-box" value=' . $recipe['id'] . '></td>';
                                            /** Tool Data */
                                            $html .= '<td><div class="showDependentClass"></div><div class="SuggestNote">' . $recipe['toolname'] . '</div><input type="hidden" name="detail[toolid][]" autocomplete="off" class="note-input-box" value=' . $recipe['toolid'] . '></td>';
                                            $html .= '<td class="cost-block"><input type="text" class="tool-cost" name="detail[toolcost][]" value=' . $recipe['toolcost'] . ' step="1" min="0"/></td>';
                                            $html .= '<td class="actions">';                                       
                                            $html .= '<a href="javascript:void(0)"><i class="fa fa-remove removeLotRow" aria-hidden="true" title="Remove"></i></a></td>';

                                            $html .= '</tr>';
                                        }
                                    }
                                }
                            } else {
                                $status = "error";
                            }
                        }
                    }
                }
            } else {
                $status = "failed";
            }
        }
    } else {
        $file = fopen($csv['file']['tmp_name'], "r");
        
        while (false !== ( $data = fgetcsv($file) )) {
            $count_arr = count($data);
            if ($count_arr == '6'){
                    $data_index = 3;
                    $recipe_data = $data[5];
                    
                }
                else {
                    $data_index = 17;
                    $recipe_data = $data[11];
                    
                }
                if ($k >= $data_index){
                    if (isset($recipe_data)){
                        $logicalRecipeId = trim( $recipe_data);
                        if($logicalRecipeId != "") {
                     
                            $recipe = $this->Recipes->find()->select(['id' => 'Recipes.id','toolid' => 'Tools.id', 'recipe_name' => 'Recipes.recipe_name', 'recipid' => 'Recipes.recipeid', 'toolname' => 'Tools.tool_name', 'toolcost' => 'Tools.cost'])->contain(['Tools'])->where(['recipeid' => $logicalRecipeId])->limit(1)->hydrate(false)->toArray();
                            
                            if (!empty($recipe)) {
                            
                                        //$html .='<tr><td class="addRecipes"><span class="drag-icon"></span></td>';
                                        if($editable == true){
                                            $html .='<tr><td class="text-center"><i class="addRecipeSac fa fa-search" style="cursor:pointer" data-id="recipeSelectBox'.$xx.'"></i>';
                                            //if (in_array($user['user_role_id'], Configure::read('add_suggest_recipe_access'))) { 
                                            $html .= '<img src='.$site_url.'icon-dolor.png width="" class="boxtext recipeiconn" title="Add Recipe Suggestion">';
                                            //}
                                            $html .= '</td>';
                                            /** Recipe Data */
                                            $html .= '<td><div class="showDependentClass"></div><div style="width:100%; height:40px; position:relative">
                                                        <div style="width:100%; height:40px; position:absolute; top:0; left:0; ">
                                                        <input type="hidden" name="note'.$xx.'" autocomplete="off" class="form-control note-input-box1" value=""/></div><select class="form-control recipes_changes chosen-select" style="background-image:none!important;" id="recipeSelectBox'.$xx.'" name="detail[recipeid][]"><option value="" data-tool=""></option>';
                                            foreach ($receipes as $key => $value) {
                                                $selected = "";
                                                if($value['recipeid'] == $recipe[0]['recipid']){
                                                    $selected = "selected";
                                                }
                                                $html .= '<option value="'.$value['id'].'" '.$selected.' data-tool="'.$value['tool_id'].'"  data-cost="'.$value['master_tool_cost'].'">'.$value['recipeid'].'</option>';
                                            }
                                            $html .= '</select></div></td>';
                                            
                                            /** Tool Data */
                                            $html .= '<td><div class="showDependentClass"></div><select class="form-control tools_changes" disabled><option value=""></option>';
                                            foreach ($tools as $key => $value) {
                                                $selected = "";
                                                if($value['id'] == $recipe[0]['toolid']){
                                                    $selected = "selected";
                                                }
                                                $html .= '<option value="'.$value['id'].'" '.$selected.'>'.$value['tool_name'].'</option>';
                                            }
                                            $html .= '</select><input type="hidden" name="detail[toolid][]" autocomplete="off" class="note-input-box" value=' . $recipe[0]['toolid'] . '></td>';

                                            $html .= '<td class="cost-block"><input type="text" class="tool-cost" name="detail[toolcost][]" value=' . $recipe[0]['toolcost'] . ' step="1" min="0"/></td>';
                                            $html .= '<td class="actions">';                                       
                                            $html .= '<a href="javascript:void(0)"><i class="fa fa-plus addprocessflowData" data-id="recipeSelectBox'.$xx.'" aria-hidden="true" title="Add"></i></a><a href="javascript:void(0)"><i class="fa fa-remove removeLotRow" aria-hidden="true" title="Remove"></i></a></td>';

                                            $html .= '</tr>';
                                        } else {
                                            $html .='<tr><td class="text-center"><i class="addRecipeSac fa fa-search" style="cursor:pointer" data-id="recipeSelectBox<?=$key;?>"></i></td>';
                                            /** Recipe Data */
                                            $html .= '<td><div class="showDependentClass"></div><div class="SuggestNote">' . $recipe[0]['recipid'] .'</div><input type="hidden" name="detail[recipeid][]" autocomplete="off" class="note-input-box" value=' . $recipe[0]['id'] . '></td>';
                                            /** Tool Data */
                                            $html .= '<td><div class="showDependentClass"></div><div class="SuggestNote">' . $recipe[0]['toolname'] . '</div><input type="hidden" name="detail[toolid][]" autocomplete="off" class="note-input-box" value=' . $recipe[0]['toolid'] . '></td>';
                                            $html .= '<td class="cost-block"><input type="text" class="tool-cost" name="detail[toolcost][]" value=' . $recipe[0]['toolcost'] . ' step="1" min="0"/></td>';
                                            $html .= '<td class="actions">';                                       
                                            $html .= '<a href="javascript:void(0)"><i class="fa fa-remove removeLotRow" aria-hidden="true" title="Remove"></i></a></td>';
                                            $html .= '</tr>';
                                        }
                            }
                        }
                    }
                    else 
                    { 
                        $status = "error";
                    }
                }
                $k++;
                $xx++;
            
        }

    }

    
        
        $res['recipes'] = $html;
        $res['status'] = $status;
        echo json_encode($res);
        exit();
    }
    
    public function uploadRecipeCsv_old($type) {
        $editable = $this->editable;
        ini_set('memory_limit', '5021M');
        $csv = $this->request->data();
        $k = 1;
        $res = [];
        $html = '';
        $status = "success";
        $checkvaluecount = 1;
        $checkvalue = array();
        $userid = $this->Auth->user('id');
        $site_url = Configure::read('site_url');
        $this->loadModel('Recipes');
        $receipes = $this->Recipes->find('all')->select([
            'id',
            'recipeid',
            'tool_id',
        ])->where([
            'recipeid !=' => ''
        ]);

        $this->loadModel('Tools');
        $tools = $this->Tools->find()->select([
            'id',
            'tool_name',
            'hex_id',
        ]);

        if ( $type == 'html' ){


        $document_file = $this->request->data['file'];

        $docname = $document_file['name'];
        $docname = preg_replace('/[^a-zA-Z0-9-_\.]/','',$docname);
        $ext = strtolower(pathinfo($docname, PATHINFO_EXTENSION));
        if (!empty($docname)) {
            if ($document_file['error'] == 0) {
                $path = WWW_ROOT . 'img/uploads/temp/recipehtml/';
                $allowArr = ['html', 'htm'];
                $filename = $this->uploadDocument($path, 'file', $allowArr);

                $data = file_get_contents($path.$filename);

                $extract_th = "#<th.*>(.+)</th#Ui";
                $extract_tr = "/<tr>(.*)<\\/tr>/isU";
                $extract_td = "/<td.*>(.*)<\\/td>/Ui";

                $this->loadModel('Recipes');

                preg_match_all($extract_tr, $data, $match_tr, PREG_SET_ORDER);
                for ($i = 4; $i < count($match_tr); $i++) {
                    for ($td = 1; $td < count($match_tr[$i]); $td++) {
                        $str = preg_replace("/(\/[^>]*>)([^<]*)(<)/", "\\1\\3", $match_tr[$i][$td]);
                        $str = preg_replace("/[\r\n]*/", "", $match_tr[$i][$td]);
                        $str = str_replace(array("\r", "\n"), "", $match_tr[$i][$td]);
                        preg_match_all($extract_td, $str, $match_td);
                        if (count($match_td['1']) > 180){
                            if (isset($match_td['1']['11'])){
                                $logicalRecipeId = strip_tags($match_td['1']['11']);
                                $logicalRecipeId = trim($logicalRecipeId);
                                if ($logicalRecipeId != "") {
                                    $recipe = $this->Recipes->find()->select(['id' => 'Recipes.id', 'toolid' => 'Tools.id', 'recipe_name' => 'Recipes.recipe_name', 'recipid' => 'Recipes.recipeid', 'toolname' => 'Tools.tool_name', 'toolcost' => 'Tools.cost'])->contain(['Tools'])->where(['recipeid' => $logicalRecipeId])->first();
                                    if (!empty($recipe)) {
                                    $recipe = $recipe->toArray();
                                        //$html .='<tr><td class="addRecipes"><span class="drag-icon"></span></td>';
                                        if($editable == true){
                                            $html .='<tr>';
                                            /** Recipe Data */
                                            $html .= '<td><div class="showDependentClass"></div><select class="form-control recipes_changes" name="detail[recipeid][]"><option value="" data-tool=""></option>';
                                            foreach ($receipes as $key => $value) {
                                                $selected = "";
                                                if($value['recipeid'] == $recipe['recipid']){
                                                    $selected = "selected";
                                                }
                                                $html .= '<option value="'.$value['id'].'" '.$selected.' data-tool="'.$value['tool_id'].'">'.$value['recipeid'].'</option>';
                                            }
                                            $html .= '</select></td>';
                                            
                                            /** Tool Data */
                                            $html .= '<td><div class="showDependentClass"></div><select class="form-control tools_changes" disabled><option value=""></option>';
                                            foreach ($tools as $key => $value) {
                                                $selected = "";
                                                if($value['id'] == $recipe['toolid']){
                                                    $selected = "selected";
                                                }
                                                $html .= '<option value="'.$value['id'].'" '.$selected.'>'.$value['tool_name'].'</option>';
                                            }
                                            $html .= '</select><input type="hidden" name="detail[toolid][]" autocomplete="off" class="note-input-box" value=' . $recipe['toolid'] . '></td>';

                                            $html .= '<td class="cost-block"><input type="text" class="tool-cost" name="detail[toolcost][]" value=' . $recipe['toolcost'] . ' step="1" min="0"/></td>';
                                            $html .= '<td class="actions">';                                       
                                            $html .= '<a href="javascript:void(0)"><i class="fa fa-plus addprocessflowData" aria-hidden="true" title="Add"></i></a><a href="javascript:void(0)"><i class="fa fa-remove removeLotRow" aria-hidden="true" title="Remove"></i></a></td>';

                                            $html .= '</tr>';
                                        } else {
                                            $html .='<tr>';
                                            /** Recipe Data */
                                            $html .= '<td><div class="showDependentClass"></div><div class="SuggestNote">' . $recipe['recipid'] .'</div><input type="hidden" name="detail[recipeid][]" autocomplete="off" class="note-input-box" value=' . $recipe['id'] . '></td>';
                                            /** Tool Data */
                                            $html .= '<td><div class="showDependentClass"></div><div class="SuggestNote">' . $recipe['toolname'] . '</div><input type="hidden" name="detail[toolid][]" autocomplete="off" class="note-input-box" value=' . $recipe['toolid'] . '></td>';
                                            $html .= '<td class="cost-block"><input type="text" class="tool-cost" name="detail[toolcost][]" value=' . $recipe['toolcost'] . ' step="1" min="0"/></td>';
                                            $html .= '<td class="actions">';                                       
                                            $html .= '<a href="javascript:void(0)"><i class="fa fa-remove removeLotRow" aria-hidden="true" title="Remove"></i></a></td>';

                                            $html .= '</tr>';
                                        }
                                    }
                                }
                            } else {
                                $status = "error";
                            }
                        }
                    }
                }
            } else {
                $status = "failed";
            }
        }
    } else {
        $file = fopen($csv['file']['tmp_name'], "r");
        while (false !== ( $data = fgetcsv($file) )) {
            $count_arr = count($data);
            if ($count_arr == '6'){
                    $data_index = 3;
                    $recipe_data = $data[5];
                    
                }
                else {
                    $data_index = 17;
                    $recipe_data = $data[11];
                    
                }
                if ($k >= $data_index){
                    if (isset($recipe_data)){
                        $logicalRecipeId = trim( $recipe_data);
                        if($logicalRecipeId != "") {
                     
                            $recipe = $this->Recipes->find()->select(['id' => 'Recipes.id','toolid' => 'Tools.id', 'recipe_name' => 'Recipes.recipe_name', 'recipid' => 'Recipes.recipeid', 'toolname' => 'Tools.tool_name', 'toolcost' => 'Tools.cost'])->contain(['Tools'])->where(['recipeid' => $logicalRecipeId])->limit(1)->hydrate(false)->toArray();
                            
                            if (!empty($recipe)) {
                            
                                        //$html .='<tr><td class="addRecipes"><span class="drag-icon"></span></td>';
                                        if($editable == true){
                                            $html .='<tr>';
                                            /** Recipe Data */
                                            $html .= '<td><div class="showDependentClass"></div><select class="form-control recipes_changes" name="detail[recipeid][]"><option value="" data-tool=""></option>';
                                            foreach ($receipes as $key => $value) {
                                                $selected = "";
                                                if($value['recipeid'] == $recipe[0]['recipid']){
                                                    $selected = "selected";
                                                }
                                                $html .= '<option value="'.$value['id'].'" '.$selected.' data-tool="'.$value['tool_id'].'">'.$value['recipeid'].'</option>';
                                            }
                                            $html .= '</select></td>';
                                            
                                            /** Tool Data */
                                            $html .= '<td><div class="showDependentClass"></div><select class="form-control tools_changes" disabled><option value=""></option>';
                                            foreach ($tools as $key => $value) {
                                                $selected = "";
                                                if($value['id'] == $recipe[0]['toolid']){
                                                    $selected = "selected";
                                                }
                                                $html .= '<option value="'.$value['id'].'" '.$selected.'>'.$value['tool_name'].'</option>';
                                            }
                                            $html .= '</select><input type="hidden" name="detail[toolid][]" autocomplete="off" class="note-input-box" value=' . $recipe[0]['toolid'] . '></td>';

                                            $html .= '<td class="cost-block"><input type="text" class="tool-cost" name="detail[toolcost][]" value=' . $recipe[0]['toolcost'] . ' step="1" min="0"/></td>';
                                            $html .= '<td class="actions">';                                       
                                            $html .= '<a href="javascript:void(0)"><i class="fa fa-plus addprocessflowData" aria-hidden="true" title="Add"></i></a><a href="javascript:void(0)"><i class="fa fa-remove removeLotRow" aria-hidden="true" title="Remove"></i></a></td>';

                                            $html .= '</tr>';
                                        } else {
                                            $html .='<tr>';
                                            /** Recipe Data */
                                            $html .= '<td><div class="showDependentClass"></div><div class="SuggestNote">' . $recipe[0]['recipid'] .'</div><input type="hidden" name="detail[recipeid][]" autocomplete="off" class="note-input-box" value=' . $recipe[0]['id'] . '></td>';
                                            /** Tool Data */
                                            $html .= '<td><div class="showDependentClass"></div><div class="SuggestNote">' . $recipe[0]['toolname'] . '</div><input type="hidden" name="detail[toolid][]" autocomplete="off" class="note-input-box" value=' . $recipe[0]['toolid'] . '></td>';
                                            $html .= '<td class="cost-block"><input type="text" class="tool-cost" name="detail[toolcost][]" value=' . $recipe[0]['toolcost'] . ' step="1" min="0"/></td>';
                                            $html .= '<td class="actions">';                                       
                                            $html .= '<a href="javascript:void(0)"><i class="fa fa-remove removeLotRow" aria-hidden="true" title="Remove"></i></a></td>';
                                            $html .= '</tr>';
                                        }
                            }
                        }
                    }
                    else 
                    { 
                        $status = "error";
                    }
                }
                $k++;
            
        }

    }

    
        
        $res['recipes'] = $html;
        $res['status'] = $status;
        echo json_encode($res);
        exit();
    } 
    
    public function checkNameExistOrNot($name) {
        $name = $this->request->getData('name');
        $id = $this->request->getData('id');
        $where = array();
        if($id){
            $where['name'] = $name;
            $where['id !='] = $id;
        }else{
            $where['name'] = $name;
        }
        
        
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        if($this->ProcessFlows->find()->where([$where])->count() > 0)
        {
            echo  'exist';
        }
        else
        {
            echo  'notExist';
        }
        // exit;
    }

    public function history($id = null,$historyid = null)
    {
        
        if(empty($id)){
            return $this->redirect(['controller' => 'processFlow', 'action' => 'index']);
        }
    
        $processFlow = $this->ProcessFlows->get($id, [
            'contain' => []]);
        $this->loadModel('ProcessFlowHistory');
        $this->loadModel('ProcessFlowDetailHistory');
        $this->loadModel('Tools');
        $this->loadModel('Recipes');
        $tools = $this->Tools->find('list',['keyField' => 'id','valueField'=>'tool_name'])->hydrate(false)->toArray();
        $recipes = $this->Recipes->find('list',['keyField' => 'id','valueField'=>'recipeid'])->hydrate(false)->toArray();
        $processflows_history_list = $this->ProcessFlowHistory->find()->contain([])->where(['process_flows_id' => $id])->order(['id' => 'DESC'])->hydrate(false)->toArray();
        $nextHistory = $this->ProcessFlowHistory->find()->select(['Id'=>'id','Created'=>'created','Modified'=>'modified'])->where(['id !='=>$historyid, 'id >=' => $historyid,'process_flows_id' => $id])->limit(1)->order(['id' => 'ASC'])->hydrate(false)->toArray();
        
        $compare_result = array();
        if($historyid){
           
            if(!empty($nextHistory)){
                $historyIdNext = $nextHistory[0]['Id'];
            
                $current_processflows = $this->ProcessFlowDetailHistory->find()->contain([])->where(['process_flows_id' => $historyIdNext, 'status' => 0])->hydrate(false)->toArray();
                $history_processflows = $this->ProcessFlowDetailHistory->find()->contain([])->where(['process_flows_id' => $historyid, 'status' => 0])->hydrate(false)->toArray();
           
                $current_processflow_array = array();
                if(!empty($current_processflows)){
                    foreach($current_processflows as $k => $current_processflow){
           
                        $current_processflow_array[$k]['recipe_id'] = $current_processflow['recipe_id'];
                        $current_processflow_array[$k]['tool_id'] = $current_processflow['tool_id'];
                        $current_processflow_array[$k]['tool_cost'] = $current_processflow['tool_cost'];
                    }
                }
           
              $history_processflow_array = array();
                if(!empty($history_processflows)){
                    foreach($history_processflows as $k => $history_processflow){
                       
                        $history_processflow_array[$k]['recipe_id'] = $history_processflow['recipe_id'];
                        $history_processflow_array[$k]['tool_id'] = $history_processflow['tool_id'];
                        $history_processflow_array[$k]['tool_cost'] = $history_processflow['tool_cost'];
                    }
                }
                $current_data_compare = $this->ProcessFlowHistory->get($historyIdNext, ['contain' => []])->toArray();
                $history_data_compare = $this->ProcessFlowHistory->get($historyid, ['contain' => []])->toArray();
                $processflows_history = $this->ProcessFlowHistory->get($historyid, ['contain' => []])->toArray();
                $compare_result = array_diff_assoc($history_data_compare,$current_data_compare);
                $processFlow = $this->ProcessFlowHistory->get($historyIdNext, ['contain' => []]);
                
                
            }
        }
        $this->loadModel('Sites');
        $sites = $this->Sites->find('list', ['keyField' => 'id', 'valueField' => function($row) {
            return $row['site_name'];
        }])->where(['status' => 0])->order(['Sites.site_name' => 'asc'])->hydrate(false)->toArray(); 
        $this->loadModel('Users');
        $allUsers = $this->Users->find('list', ['keyField' => 'id','valueField'=> function($row) { return $row['first_name'] . ' ' . $row['last_name'];}])->hydrate(false)->toArray();
        $this->set(compact('processflows_history_list','compare_result','historyid','processflows_history','processFlow','current_processflow_array','history_processflow_array','allUsers','tools','recipes','sites'));
        $this->set('_serialize', ['processFlow']);
    }
    public function openDocInBrowser() {
       // $docName = $this->request->data('docName');
        $docName = $_GET['document'];
        $id = $_GET['id'];
        $path = '';
        $ext = strtolower(pathinfo($docName, PATHINFO_EXTENSION));
        $file = WWW_ROOT . 'img/uploads/processflow/'.$id.'/'. $docName;
        if (file_exists($file)) {
        if($ext == 'xls' || $ext == 'xlsx')
        {
            echo "<b>For Better user experience, please download the file.</b>"; 
            echo '<br><br><br><br>';
            $reader = IOFactory::createReader('Xlsx');
            $spreadsheet = $reader->load($file);
            //print_r( $spreadsheet); exit;
            $writer = IOFactory::createWriter($spreadsheet, 'Html');
            $message = $writer->save('php://output');
            die();
        }
        else if($ext == 'pdf')
        {
            header("Content-type: application/pdf");
            header("Content-Length: " . filesize($file));
            
            // Send the file to the browser.
            readfile($file);
        }
        else if($ext == 'jpeg' || $ext == 'jpg' || $ext == 'png') {
            header("Content-Type: image/".$ext);
            header("Content-Length: " . filesize($file));
            readfile($file);
        }
        else {
            
           header('Content-Transfer-Encoding: binary');
                header('Last-Modified: ' . gmdate('D, d M Y H:i:s', filemtime($path)) . ' GMT');
                // Supports for download resume
                header('Accept-Ranges: bytes');
                // Calculate File size
                header('Content-Length: ' . filesize($file));
                header('Content-Encoding: none');
                // Change the mime type if the file is not PDF
                header('Content-Type: application/' . $ext);
                // Make the browser display the Save As dialog
                //header('Content-Disposition: attachment; filename=' . $filename_exact.'.'.$extension);
                header('Content-Disposition: attachment; filename=' . $docName);
                readfile($file);
                exit;
        
        }
        
        }
        else {
            $message = 'File does not exist.';
        }
        echo $message;
        die();

    }
    
}
