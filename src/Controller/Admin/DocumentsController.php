<?php

namespace App\Controller\Admin;
use Cake\Event\Event;
use App\Controller\AppController;
use Cake\Core\Configure;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
/**
 * Documents Controller
 *
 * @property \App\Model\Table\DocumentsTable $Documents
 *
 * @method \App\Model\Entity\Document[] paginate($object = null, array $settings = [])
 */
class DocumentsController extends AppController {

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
        'Custom'
    );
   


    
    public function beforeFilter(Event $event) {
        parent::beforeFilter($event);
        $user = $this->Auth->user();
        $doc_cateogry = $this->docsCategory();
        $bu_abbr = $this->organizations();
        $this->set(compact('user','doc_cateogry','bu_abbr'));
    }

    
    public function index() {
       $userid = $this->Auth->user('id');
       $users = $this->Auth->user();
       $condition = array();  $option = array();
       $user = $this->request->session()->read('Auth.User');
        if(in_array($user['user_role_id'], Configure::read('super_admin_access')))
        {
            $condition['Documents.status !='] = 2;   
        }
        else
        {
            $condition['Documents.status !='] = 2;
            $condition['Users.business_unit'] = $users['business_unit'];
            $option['Documents.access_level !='] = 0;
            $option['Documents.created_by'] =  $userid;
            $option['Documents.access_level'] = $users['business_unit'];
            if($users['business_unit'] == 1)
            {
                 $option['Documents.access_level IS'] = null;  
            }
        }
       
        
        //$option['Documents.created_by'] =  $userid;


        $this->paginate = [
            'maxLimit' => Configure::read('listing_rows'),
            'limit' => Configure::read('listing_rows'),
            'contain' => ['Users','DocumentsCategory'],
            'conditions' =>[$condition,['OR' => $option]],
            'order' => ['Documents.id' => 'desc']
        ];
        
    //$query = $this->Documents->find('all', ['limit' => 25,'contain' => ['Users','DocumentsCategory']])->where(['Documents.status !=' => 2])->Where(array('OR'=>['Documents.access_level IS NULL','Users.id' => $userid,'Users.business_unit' => $users['business_unit']]))->order(['Documents.id' => 'desc']);
    // $query = $this->Documents->find('all')->contain(['Users','DocumentsCategory'])->where(['Documents.status !=' => 2])->order(['Documents.id' => 'desc']);
    
    // $docuements = $this->set('documents', $this->paginate($query));
        $this->loadModel('DocumentHistory');
        $history_data = $this->DocumentHistory->find('list',['keyField' => 'id','valueField'=>'document_id'])->select('document_id')->hydrate(false)->toArray();
        $document_history = array();
        if(!empty($history_data)){
            $valsCount = array_count_values($history_data);
            $document_history = array_unique($history_data);
        }
        $documents = $this->paginate($this->Documents);
        
        //pr($query->toArray()); die;
        $this->set(compact('documents','document_history','valsCount'));
        $this->set('_serialize', ['documents']);
    }

    /**
     * View method
     *
     * @param string|null $id Document id.
     * @return \Cake\Http\Response|void
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null) {
        $document = $this->Documents->get($id, [
            'contain' => ['DocumentsCategory']
        ]);

        $this->set('document', $document);
        $this->set('_serialize', ['document']);
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add() {
        $this->authCheckManual('document_access','documents');
        /* //move to common trait
        if (!in_array($user['user_role_id'], Configure::read('document_access'))) { 
            return $this->redirect(['controller'=>'documents','action' => 'index']);
        }*/
        $user = $this->Auth->user();
        $document = $this->Documents->newEntity();
        $userid = $this->Auth->user('id');
        if ($this->request->is('post')) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
                die;
            }
            $fileUploaded = 0;
            $document_file = $this->request->data['file'];
            $docname =  $document_file['name'];
            $docname = preg_replace('/[^a-zA-Z0-9-_\.]/','',$docname);
            $allowed = array('png', 'pdf', 'jpg', 'jpeg', 'gif', 'doc', 'docx', 'txt','xls','xlsx','xlsx');
            $ext = strtolower(pathinfo($docname, PATHINFO_EXTENSION));
            $catid = $this->request->data['film_type'];
            $access_level = $this->request->data['access_level'];
            if(!empty($docname)) {
                if (in_array($ext, $allowed)) {
                    if ($document_file['error'] == 0) {
                        //$randomString = substr(str_shuffle("0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, 20);
                        if (!file_exists(WWW_ROOT.'img/uploads/documents/'.$catid)) {
                            mkdir('img/uploads/documents/'.$catid, 0755, true);
                        }
                       if (move_uploaded_file($document_file['tmp_name'], WWW_ROOT . 'img/uploads/documents/'.$catid.'/'.$userid."_" . time() . "_" . $docname)) {
                                                    $fileUploaded = 1;
                       }
                        $this->request->data['document'] = $userid."_".time() . '_' . $docname;
                    } else {
                        $this->request->data['document'] = '';
                    }
                }
                else {
                         $this->Flash->error(__('The Document Extension Is Not Valid.'));
                 }
            }
            $document = $this->Documents->patchEntity($document, $this->request->getData(), ['validate' => 'create']);
            $document->created_by = $userid;
            $document->access_level = $access_level;


            if ($fileUploaded == 1) {
                if ($this->Documents->save($document)) {

                    $this->Flash->success(__('The document has been saved.'));
                    return $this->redirect(['action' => 'index']);
                } else {
                    $this->Flash->error(__('The Document Extension Is Not Valid.'));
                }
            } else {
                $this->Flash->error(__('The document could not be saved. Please, try again.'));
            }
        }
        $this->set(compact('document'));
        $this->set('_serialize', ['document']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Document id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null) {
        $this->authCheckManual('document_access','documents');
        $user = $this->Auth->user();
        /* //move to common trait
        if (!in_array($user['user_role_id'], Configure::read('document_access'))) { 
                  return $this->redirect(['controller'=>'documents','action' => 'index']);
        }*/
        $document = $this->Documents->get($id, [
            'contain' => []
        ]);
        $userid = $this->Auth->user('id');
 
        if ($this->request->is(['patch', 'post', 'put'])) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
                die;
            }
            $document = $this->Documents->patchEntity($document, $this->request->getData(), ['validate' => 'update']);
     
            /* for uploading section    */
            $fileUploaded = 0;
            $document_file = $this->request->data['file'];
                    $catid = $this->request->data['film_type'];
        
            if ($document_file['name'] == '') {
                if($this->request->data['prev_category'] != $catid){
                    $prev_location = WWW_ROOT.'img/uploads/documents/'.$this->request->data['prev_category'].'/'.$this->request->data['prev_document'];
                    $new_location = WWW_ROOT.'img/uploads/documents/'.$catid.'/'.$this->request->data['prev_document'];
                    if (!file_exists(WWW_ROOT.'img/uploads/documents/'.$catid)) {
                        mkdir('img/uploads/documents/'.$catid, 0755, true);
                    }
                    if (copy($prev_location,$new_location)) {
                        unlink($prev_location); 
                    }
                }
                //$document->document = $this->request->data['prev_document'];
            } else {
                $allowed = array('png', 'pdf', 'jpg', 'jpeg', 'gif', 'doc', 'docx', 'txt','xls','xlsx');
                $filename = $this->request->data['file']['name'];
                $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                if (in_array($ext, $allowed)) {
                    //$randomString = substr(str_shuffle("0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, 20);
                    if (!file_exists(WWW_ROOT.'img/uploads/documents/'.$catid)) {
                            mkdir('img/uploads/documents/'.$catid, 0755, true);
                    }
                    $docname = preg_replace('/[^a-zA-Z0-9-_\.]/','',$document_file['name']);
                    if (move_uploaded_file($document_file['tmp_name'], WWW_ROOT . 'img/uploads/documents/'.$catid.'/'.$userid."_" . time() . '-' . $docname)) {
                        $fileUploaded = 1;
                    }
                    $document->document = $userid."_".time() . '-' . $document_file['name'];
                } else {
                    $this->Flash->error(__('Extension not allowed. please select valid extension'));
                    return $this->redirect(['action' => 'edit/' . $id]);
                }
            }
           $document->access_level =  $this->request->data['access_level'];
            $document->modified_by = $userid;
           if ($this->Documents->save($document)) {

                    $this->Flash->success(__('Document has been updated successfully.'));

                    return $this->redirect(['action' => 'index']);
                } else {
                    $this->Flash->error(__('Document could not be updated. Please, try again.'));
                }
        }        
        $this->set(compact('document'));
        $this->set('_serialize', ['document']);
    }
    
    public function history($id = null,$historyid = null) {
        $this->authCheckManual('document_access','documents');
        if(empty($id)){
            return $this->redirect(['controller' => 'documents', 'action' => 'index']);
        }
        $user = $this->Auth->user();
        /* // move to common traits
        if (!in_array($user['user_role_id'], Configure::read('document_access'))) { 
                  return $this->redirect(['controller'=>'documents','action' => 'index']);
        } */
        $document = $this->Documents->get($id, [
            'contain' => ['DocumentsCategory','BusinessUnits']
        ])->toArray();
        $userid = $this->Auth->user('id');
        $this->loadModel('DocumentHistory');
        
        $document_history_list = $this->DocumentHistory->find()->contain(['DocumentsCategory'])->where(['document_id' => $id])->order(['id' => 'DESC'])->hydrate(false)->toArray();;
        $nextHistory = $this->DocumentHistory->find()->select(['Id'=>'id','Created'=>'created','Modified'=>'modified'])->where(['id !='=>$historyid, 'id >=' => $historyid,'document_id' => $id])->limit(1)->order(['id' => 'ASC'])->hydrate(false)->toArray();
        
        $compare_result = array();
        if($historyid){
            if(!empty($nextHistory)){
                $historyIdNext = $nextHistory[0]['Id'];
                $document_compare = $this->DocumentHistory->get($historyIdNext, ['contain' => []])->toArray();
                $document_history_compare = $this->DocumentHistory->get($historyid, ['contain' => []])->toArray();
                $document_history = $this->DocumentHistory->get($historyid, ['contain' => ['DocumentsCategory','BusinessUnits']])->toArray();
                $compare_result = array_diff_assoc($document_history_compare,$document_compare);
                $document = $this->DocumentHistory->get($historyIdNext, ['contain' => ['DocumentsCategory','BusinessUnits']])->toArray();
            }
        }
        $this->loadModel('Users');
        $allUsers = $this->Users->find('list', ['keyField' => 'id','valueField'=> function($row) { return $row['first_name'] . ' ' . $row['last_name'];}])->hydrate(false)->toArray();
            
        $this->set(compact('document','document_history_list','allUsers','historyid','document_history','compare_result'));
        $this->set('_serialize', ['document']);
    }
    
    public function download() {
        $id = $_GET['film_type'];
        $filename = $_GET['document'];
        $filename = WWW_ROOT.'img/uploads/documents/'.$id."/".$filename;
        if(!empty($id)  && !empty($filename))
        {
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
    }

    /**
     * Delete method
     *
     * @param string|null $id Document id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null) {
        $userid = $this->Auth->user('id');
        $this->request->allowMethod(['post', 'delete']);
        if($this->view_only == 2){
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
            die;
        }
        $document = $this->Documents->get($id);
        $data['status'] = 2;
        $documents = $this->Documents->patchEntity($document, $data, ['validate' => 'status']);
        $documents->modified_by = $userid;
        if ($this->Documents->save($documents)) {
            $this->Flash->success(__('The document has been deleted.'));
        } else {
            $this->Flash->error(__('The document could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
    
    public function docsCategory()
    {
        $this->authCheckManual('document_access','documents',1);
        $user = $this->Auth->user();
        $this->loadModel('DocumentsCategory');
        $options = ($user['user_role_id'] == 5) ? array('status !='=> 2) : array('status !='=> 2,'organization' => $user['business_unit']);        
        $doc_cateogry = $this->DocumentsCategory->find('list',['keyField' => 'id','valueField'=>'category'])->where($options)->order(['DocumentsCategory.category' => 'asc']);          
        return $doc_cateogry;
    }
    
    public function organizations()
    {
        $this->authCheckManual('document_access','documents',1);
         $user = $this->Auth->user();
         $bu_abbr = array();
         $this->loadModel('BusinessUnits');
         $options = ($user['user_role_id'] == 5) ? array('status '=> 0) : array('status'=> 0,'id' => $user['business_unit']);        
         $bu_abbr = $this->BusinessUnits->find('list',['keyField' => 'id','valueField'=>'name'])->where($options)->order(['BusinessUnits.name' => 'asc']);
         $bu_abbr = $bu_abbr->hydrate(false)->toArray();
         $bu_abbr[0] = "Private";
         return $bu_abbr;
    }
        public function openDocInBrowser() {
       // $docName = $this->request->data('docName');
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $docName = $_GET['document'];
        $catid = $_GET['film_type'];
        $docName = preg_replace('/[^a-zA-Z0-9-_\.]/','',$docName);
        $ext = strtolower(pathinfo($docName, PATHINFO_EXTENSION));
        $file = WWW_ROOT . 'img/uploads/documents/'.$catid.'/'. $docName;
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
        
        }
        else {
            $message = 'File does not exist.';
        }
        echo $message;


    }
}
