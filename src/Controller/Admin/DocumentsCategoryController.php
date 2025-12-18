<?php

namespace App\Controller\Admin;
use Cake\Core\Configure;
use Cake\Event\Event;
use App\Controller\AppController;
use PHPExcel;
use Cake\Routing\Router;
use Cake\ORM\Query;

// use PHPExcel_Writer_Excel2007;
// use PHPExcel_Worksheet_Drawing;
// use PHPExcel_Worksheet_PageSetup;
// use PHPExcel_Chart_DataSeries;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;

/**
 * DocumentsCategory Controller
 *
 * @property \App\Model\Table\DocumentsCategoryTable $DocumentsCategory
 *
 * @method \App\Model\Entity\DocumentsCategory[] paginate($object = null, array $settings = [])
 */
class DocumentsCategoryController extends AppController {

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
            $this->authCheckManual('docs_category_access');
        } 
        /* move to common trait
        $user = $this->request->session()->read('Auth.User');
        if (!in_array($user['user_role_id'], Configure::read('docs_category_access'))) {
            //$this->redirect(['controller' => 'dashboard', 'action' => 'index']);
            $this->redirect(['controller'=>'NewsAnnouncements','action' => 'index']);
        }*/
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|void
     */
    public function index() {
        $users = $this->Auth->user();
        $user = $this->request->session()->read('Auth.User');
        if (in_array($user['user_role_id'], Configure::read('super_admin_access'))){
             $condition = ['DocumentsCategory.status !=' => 2];
        }
        else
        {
           $condition = ['DocumentsCategory.status !=' => 2, 'DocumentsCategory.organization' => $users['business_unit']];
        }
        $this->paginate = [
            'maxLimit' => Configure::read('listing_rows'),
            'limit' => Configure::read('listing_rows'),
            'contain' => ['Users','BusinessUnits','DocumentCategoryFiles'=> function (Query $query) {
                return $query->where(['DocumentCategoryFiles.status' => STATUS_ACTIVE])->order(['DocumentCategoryFiles.id'=>'DESC']);}],
            'conditions' => $condition,
            'order' => ['DocumentsCategory.id' => 'desc']
        ];
        $documentsCategory = $this->paginate($this->DocumentsCategory);
        $this->loadModel('DocumentsCategoryHistory');
        $history_data = $this->DocumentsCategoryHistory->find('list',['keyField' => 'id','valueField'=>'documents_category_id'])->select('documents_category_id')->hydrate(false)->toArray();
        $document_category_history = array();
        if(!empty($history_data)){
            $valsCount = array_count_values($history_data);
            $document_category_history = array_unique($history_data);
        }
        $url= Router::url('/',true);
        $this->set(compact('documentsCategory','user','document_category_history','valsCount','url'));
        $this->set('_serialize', ['documentsCategory']);
    }
    
    public function documentCategoryExportNew(){

        $this->autoRender = false;
        $this->viewBuilder()->layout(false);

        $user = $this->Auth->user();
        $user_role_id = $user['user_role_id'];
        $access = Configure::read('export_menu_access');
        $condition = array();
        if (in_array($user_role_id, $access)) {
            $condition['DocumentsCategory.status !='] = 2;
            $allData = $this->DocumentsCategory->find()->contain(['Users','BusinessUnits'])->where($condition)->order(['DocumentsCategory.id'=> 'ASC'])->hydrate(false)->toList();
            /* To export Excel */   
            $excel2 = new Spreadsheet();
            $excel2->getActiveSheet()->getStyle("A1:I1")->getFont()->setBold(true);
            $worksheet = $excel2->setActiveSheetIndex(0);

            foreach(range('A','C') as $columnID) {
                $excel2->getActiveSheet()->getColumnDimension($columnID)
                    ->setAutoSize(true);
            }
            
             $header = ['Id', 'Category','Description'];
            $l = sizeof($header);
            $k = 0;
            for ($i = 1; $i <= $l; $i++) {
                $worksheet->setCellValueByColumnAndRow($i, 1, $header[$k]);
                $k++;
            }

    
            $i = 0;
            $j = 0;
     
            foreach ($allData as $k => $v) { 
                
                $worksheet->setCellValueByColumnAndRow($j + 1, ($i + 2), $v['id']);
                $worksheet->setCellValueByColumnAndRow($j + 2, ($i + 2), $v['category']);
                $worksheet->setCellValueByColumnAndRow($j + 3, ($i + 2), $v['description']);
                $i++;
            }
       
            $objWriter = IOFactory::createWriter($excel2, 'Xlsx');
            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment;filename="DocumentCategoryExcel.xlsx"');
            header('Cache-Control: max-age=0');
            
            $objWriter->save('php://output');
    
            exit;

        }else{
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(['action' => 'index']);
        }
        exit;
       // $this->set(compact('allData'));
        
    }

    public function documentCategoryExport(){
        $user = $this->Auth->user();
        $user_role_id = $user['user_role_id'];
        $access = Configure::read('export_menu_access');
        $condition = array();
        if (in_array($user_role_id, $access)) {
            $condition['DocumentsCategory.status !='] = 2;
            $allData = $this->DocumentsCategory->find()->contain(['Users','BusinessUnits'])->where($condition)->order(['DocumentsCategory.id'=> 'ASC'])->hydrate(false)->toArray();
//            pr($allData);
//            die();
        }else{
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(['action' => 'index']);
        }
        $this->set(compact('allData'));
        
    }
    
    /**
     * View method
     *
     * @param string|null $id Documents Category id.
     * @return \Cake\Http\Response|void
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null) {
        $documentsCategory = $this->DocumentsCategory->get($id, [
            'contain' => []
        ]);

        $this->set('documentsCategory', $documentsCategory);
        $this->set('_serialize', ['documentsCategory']);
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add() {
        $user = $this->request->session()->read('Auth.User');
        $userid = $this->Auth->user('id');
        $documentsCategory = $this->DocumentsCategory->newEntity();
        if ($this->request->is('post')) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
            }
            $documentsCategory = $this->DocumentsCategory->patchEntity($documentsCategory, $this->request->getData());
            $documentsCategory->created_by = $userid;
            if($user['user_role_id'] != 5)
            {
                 $documentsCategory->organization = $user['business_unit'];
            }
            else
            {
                $documentsCategory->organization = $this->request->data['organization']; 
            }
            $document_file = $this->request->data['file'];
            $docname =  $document_file['name'];
            $docname = preg_replace('/[^a-zA-Z0-9-_\.]/','',$docname);
            $allowed = array('png', 'pdf', 'jpg', 'jpeg', 'gif', 'doc', 'docx', 'txt','xls','xlsx','xlsx','ppt','pptx');
            $ext = strtolower(pathinfo($docname, PATHINFO_EXTENSION));
            if(!empty($docname)) {
                if (in_array($ext, $allowed)) {
                    if ($document_file['error'] == 0) {
                        if (!file_exists(WWW_ROOT . 'img/uploads/documentcategory/')) {
                            mkdir('img/uploads/documentcategory/', 0755, true);
                        }
                        if (move_uploaded_file($document_file['tmp_name'], WWW_ROOT . 'img/uploads/documentcategory/' . $userid . "_" . time() . "_" . $docname)) {
                        }
                        $documentsCategory->document = $userid . "_" . time() . '_' . $docname;
                    } else {
                        $documentsCategory->document = '';
                    }
                } else {
                    $this->Flash->error(__('The Document Extension Is Not Valid.'));
                    return $this->redirect(['action' => 'index']);
                }
            }
            if ($this->DocumentsCategory->save($documentsCategory)) {
                $this->Flash->success(__('The documents category has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The documents category could not be saved. Please, try again.'));
        }
        $this->set(compact('documentsCategory','user'));
        $this->set('_serialize', ['documentsCategory']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Documents Category id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null) {

        $user = $this->request->session()->read('Auth.User');
        $userid = $this->Auth->user('id');
        $documentsCategory = $this->DocumentsCategory->get($id, [
            'contain' => ['DocumentCategoryFiles'=> function (Query $query) {
                return $query->where(['DocumentCategoryFiles.status' => STATUS_ACTIVE])->order(['DocumentCategoryFiles.id'=>'DESC']);}]
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
            }
            $documentsCategory = $this->DocumentsCategory->patchEntity($documentsCategory, $this->request->getData());
            if(!empty($this->request->data('deleted_documents'))){
                $deleted_documents=explode(",",$this->request->data('deleted_documents'));
                foreach($deleted_documents as $del){
                    $this->loadmodel('DocumentCategoryFiles');
                    $documentsCategoryFiles = $this->DocumentCategoryFiles->get($del);
                        $documentsCategoryFiles->modified_by = $user['id'];
                        $data['status'] = STATUS_DELETED;
                        $documentsCategoryFiles = $this->DocumentCategoryFiles->patchEntity($documentsCategoryFiles, $data);
                        if (!($this->DocumentCategoryFiles->save($documentsCategoryFiles))) {
                            $this->Flash->error(__('The Document could not be deleted.'));
                            return $this->redirect(['action' => 'index']);
                        }
                }
            }
            // echo"<pre>";
            // print_r($deleted_documents);
            // die;
            
            $documentsCategory->modified_by = $user['id'];
            if($user['user_role_id'] != 5)
            {
                 $documentsCategory->organization = $user['business_unit'];
            }
            else
            {
                $documentsCategory->organization = $this->request->data['organization']; 
            }
            $document_file = $this->request->data['file'];
            $docname =  $document_file['name'];
            $docname = preg_replace('/[^a-zA-Z0-9-_\.]/','',$docname);
            $allowed = array('png', 'pdf', 'jpg', 'jpeg', 'gif', 'doc', 'docx', 'txt','xls','xlsx','xlsx','ppt','pptx');
            $ext = strtolower(pathinfo($docname, PATHINFO_EXTENSION));
            if(!empty($docname)) {
                if (in_array($ext, $allowed)) {
                    if ($document_file['error'] == 0) {
                        if (!file_exists(WWW_ROOT . 'img/uploads/documentcategory/')) {
                            mkdir('img/uploads/documentcategory/', 0755, true);
                        }
                        if (move_uploaded_file($document_file['tmp_name'], WWW_ROOT . 'img/uploads/documentcategory/' . $userid . "_" . time() . "_" . $docname)) {
                        }
                        $documentsCategory->document = $userid . "_" . time() . '_' . $docname;
                    } else {
                        $documentsCategory->document = '';
                    }
                } else {
                    $this->Flash->error(__('The Document Extension Is Not Valid.'));
                    return $this->redirect(['action' => 'index']);
                }
            }
            if ($this->DocumentsCategory->save($documentsCategory)) {
                $modelArray = array('DocumentCategoryFiles');
                $historyData = $this->History->fetchHistoryData('DocumentsCategory', $id, 'id', $modelArray);
                if ($historyData) {
                    $this->History->saveHistoryDatas($id, $historyData, 'DocumentsCategoryHistory', 'documents_category_id', 'document_category_files',null, null, 'DocumentCategoryFilesHistory');
                    }
                $this->Flash->success(__('The documents category has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The documents category could not be saved. Please, try again.'));
        }
        $url= Router::url('/',true);
        
        $this->set(compact('documentsCategory','user','url'));
        $this->set('_serialize', ['documentsCategory']);
    }
    
    
    public function history($id = null,$historyid = null) {
        
        if(empty($id)){
            return $this->redirect(['controller' => 'DocumentsCategory', 'action' => 'index']);
        }
        
        $user = $this->request->session()->read('Auth.User');
        $documentsCategory = $this->DocumentsCategory->get($id, [
            'contain' => []
        ]);
        
        if (in_array($user['user_role_id'], Configure::read('organization_drop_access')))
        {
            $this->loadModel('BusinessUnits');
            $bu_abbr = $this->BusinessUnits->find('list',['keyField' => 'id','valueField'=>'name'])->where(['BusinessUnits.status'=>0]);          
            $bu_abbr = $bu_abbr->toArray(); 
        }
       
        $this->loadModel('DocumentsCategoryHistory');
        $this->loadModel('DocumentCategoryFiles');
        
        $document_category_history_list = $this->DocumentsCategoryHistory->find()->contain([])->where(['documents_category_id' => $id])->order(['id' => 'DESC'])->hydrate(false)->toArray();
        $nextHistory = $this->DocumentsCategoryHistory->find()->select(['Id'=>'id','Created'=>'created','Modified'=>'modified'])->where(['id !='=>$historyid, 'id >=' => $historyid,'documents_category_id' => $id])->limit(1)->order(['id' => 'ASC'])->hydrate(false)->toArray();
        
        $compare_result = array();
        
        if($historyid){
            if(!empty($nextHistory)){
                $historyIdNext = $nextHistory[0]['Id'];
                $current_data_compare = $this->DocumentsCategoryHistory->get($historyIdNext, ['contain' => []])->toArray();
                $history_data_compare = $this->DocumentsCategoryHistory->get($historyid, ['contain' => []])->toArray();
                $document_category_history = $this->DocumentsCategoryHistory->get($historyid, ['contain' => ['DocumentCategoryFilesHistory'=> function (Query $query) {
                    return $query->where(['DocumentCategoryFilesHistory.status' => STATUS_ACTIVE])
                    ->order(['DocumentCategoryFilesHistory.id'=>'DESC']);
                }]])->toArray();
                $compare_result = array_diff_assoc($history_data_compare,$current_data_compare);
                $documentsCategory = $this->DocumentsCategoryHistory->get($historyIdNext, ['contain' => ['DocumentCategoryFilesHistory'=> function (Query $query) {
                    return $query->where(['DocumentCategoryFilesHistory.status' => STATUS_ACTIVE])
                    ->order(['DocumentCategoryFilesHistory.id'=>'DESC']);
                }
                ]
                ]
              );
            }
        }
        $this->loadModel('Users');
        $allUsers = $this->Users->find('list', ['keyField' => 'id','valueField'=> function($row) { return $row['first_name'] . ' ' . $row['last_name'];}])->hydrate(false)->toArray();
            
        $this->set(compact('documentsCategory','user','document_category_history','document_category_history_list','compare_result','allUsers','historyid','bu_abbr'));
        $this->set('_serialize', ['documentsCategory']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Documents Category id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null) {
        if($this->view_only == 2){ //For Ajax
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url)); 
        }
        $user = $this->request->session()->read('Auth.User');
        $this->request->allowMethod(['post', 'delete']);
        $documentsCategory = $this->DocumentsCategory->get($id);
        $documentsCategory->modified_by = $user['id'];
        $data['status'] = 2;
        $documentsCategories = $this->DocumentsCategory->patchEntity($documentsCategory, $data);
        if ($this->DocumentsCategory->save($documentsCategories)) {
            $this->Flash->success(__('The documents category has been deleted.'));
        } else {
            $this->Flash->error(__('The documents category could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    public function download() {
       $filename = $_GET['document'];
       $name = $_GET['document'];
        $filename = WWW_ROOT.'img/uploads/documentcategory/'.$filename;
        if (!empty($filename)) {
              // Specify file path.
              $path = ''; // '/uplods/'
               $download_file = $path . $filename;
                //echo $filename; exit;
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
                  header('Content-Disposition: attachment; filename=' . $name);
                  readfile($download_file);
                  exit;
              } else {
                  $this->Flash->error(__('File does not exists on given path'));
                  return $this->redirect(['action' => 'index']);
              }
           
        }
    }
    public function documentCategoryUpload(){
        $users = $this->Auth->user();
        $user = $this->request->session()->read('Auth.User');
             $condition = ['DocumentsCategory.status =' => 0,'order'=>'FIELD(DocumentsCategory.status) DESC'];
        $documentsCategory = $this->DocumentsCategory->find('all')
        ->where(['DocumentsCategory.status =' => STATUS_ACTIVE])
        ->order(['id' => 'DESC'])
        ->toArray();
    
        $dropdownCategory=[];
        $i=0;
        foreach($documentsCategory as $data){
            $category_id=$data['id'];
            $dropdownCategory[$category_id]=$data['category'];
        }
        if($this->request->is(['POST','PUT','PATCH'])){
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
            }
           $data= $this->request->data['document_name'];
           if($data[0]['error']!=0){
            $this->Flash->error(__('Please Select the file'));
                return $this->redirect(['action' => 'document-category-upload']);
            die('document uploaded');
            }
           $count=0;
            foreach($data as $doc){
           $this->loadmodel('DocumentCategoryFiles');
            $documentsCategoryFiles = $this->DocumentCategoryFiles->newEntity();
            $userid = $this->Auth->user('id');
            $document_file = $doc;
            $docname =  $document_file['name'];
            $docname = preg_replace('/[^a-zA-Z0-9-_\.]/','',$docname);
            $allowed = array('png', 'pdf', 'jpg', 'jpeg', 'gif', 'doc', 'docx', 'txt','xls','xlsx','xlsx','ppt','pptx');
            $ext = strtolower(pathinfo($docname, PATHINFO_EXTENSION));
            $documents_category_id = $post_data['document_categories_id']=$this->request->data('category');
            $documentsCategoryFiles = $this->DocumentCategoryFiles->patchEntity($documentsCategoryFiles, $post_data);
            if(!empty($docname)) {
                if (in_array($ext, $allowed)) {
                    if ($document_file['error'] == 0) {
                        if (!file_exists(WWW_ROOT . 'img/uploads/documentcategory/')) {
                            mkdir('img/uploads/documentcategory/', 0755, true);
                        }
                        if (move_uploaded_file($document_file['tmp_name'], WWW_ROOT . 'img/uploads/documentcategory/' . $userid . "_" . time() . "_" . $docname)) {
                        }
                        $documentsCategoryFiles->document_name = $userid . "_" . time() . '_' . $docname;
                    } else {
                        $documentsCategoryFiles->document = '';
                    }
                } else {
                    $this->Flash->error(__('The Document Extension Is Not Valid.'));
                    return $this->redirect(['action' => 'index']);
                }
            }
            $documentsCategoryFiles->created_by=$user['id'];
            if ($this->DocumentCategoryFiles->save($documentsCategoryFiles)){
                $count++;
            }}
             if($count==count($data)){
                $modelArray = array('DocumentCategoryFiles');
                $historyData = $this->History->fetchHistoryData('DocumentsCategory', $documents_category_id, 'id', $modelArray);
                if ($historyData) {
                    $this->History->saveHistoryDatas($documents_category_id, $historyData, 'DocumentsCategoryHistory', 'documents_category_id', 'document_category_files',null, null, 'DocumentCategoryFilesHistory');
                    }
                $this->Flash->success(__('The documents category file has been saved.'));
                return $this->redirect(['action' => 'index']);
            }else{
               return $this->Flash->error(__('The documents category could not be saved. Please, try again.'));
            }
        
    }
        $this->set(compact(['documentsCategory','dropdownCategory']));
    }
   
}
