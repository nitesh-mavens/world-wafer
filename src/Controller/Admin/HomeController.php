<?php
namespace App\Controller\Admin;

use App\Controller\AppController;

use Cake\Auth\DefaultPasswordHasher;
use Cake\Controller\Component\AuthComponent;
use Cake\Core\Configure;
use Cake\Datasource\ConnectionManager;
use Cake\Event\Event;
use Cake\Mailer\Email;
use Cake\ORM\TableRegistry;
use Cake\Routing\Router;

/**
 * Home Controller
 *
 *
 * @method \App\Model\Entity\Home[] paginate($object = null, array $settings = [])
 */
class HomeController extends AppController
{
    // public $components = array(
    //     'Auth' => array(
    //       'loginRedirect' => array(
    //         'controller' => 'dashboard',
    //         'action' => 'index'
    //         ),
    //       'logoutRedirect' => array(
    //         'controller' => 'users',
    //         'action' => 'login'
    //         ),
    //       'loginAction' => array(
    //         'controller' => 'users',
    //         'action' => 'login'
    //         ),
    //       'authenticate' => array(
    //         'Form' => array(
    //                   //'passwordHasher' => 'Blowfish',
    //           'fields' => array('username' => 'email',
    //             'password' => 'password'),
    //           'userModel' => 'Users'
    //           )
    //         ),
    //       'storage' => 'Session'
    //       ),
    //     'Cookie',
    //     'Custom'
    //   );

    /**
     * Index method
     *
     * @return \Cake\Http\Response|void
     */
    public function beforeFilter(Event $event) {
        parent::beforeFilter($event);
        $site_url = Configure::read('site_url');
        $this->Auth->allow(['alert']);
        $user = $this->request->session()->read('Auth.User');
        $this->set(compact('site_url'));
    }
    
    public function index()
    {
       $this->loadModel('UserRoles');
       $this->loadModel('Users');
       $site_url = Configure::read('site_url');
      $userd = $this->request->session()->read('Auth.User');
       $user_main_role_id = $this->request->session()->read('user_main_role_id');

      $selectedRole = $user_main_role_id;
      $language = $this->Cookie->read('setLanguage');
      //print_r($user['id']); exit;
      
      $home = array();
      $userRolesAssign = array();

  //       $user = $this->Users->get($userd['id'], [
  //         'contain' => ['UserRoles', 'Roleusers'=>function($query){
  //             return $query->where([
  //                 'Roleusers.status' => 0
  //             ]);
  //         },'Priority'=>function($query){
  //             return $query->select(['internal_priority' => 'MIN(internal_priority)','Priority.user_id'])->contain(['UserRoles'])->where(['role_type IN' => [1,0]]);
  //         }]
  //     ]);  
  //     $userRolesAssign = array();   
  //     $userroleid = $this->Auth->user('user_role_id');
  //       $currentUserPriority = $this->UserRoles->find()->select(['internal_priority'])->where(['id' => $userroleid])->hydrate(false)->toArray();
  //       if(!empty($currentUserPriority)){
  //           $currentUserPriority = $currentUserPriority[0]['internal_priority'];
  //       }   
  //     $priority = $user['priority']['0']['internal_priority'];
  //     if($currentUserPriority){
  //       if($priority){
  //       $userRole = $this->UserRoles->find('all')->where(['UserRoles.internal_priority >=' => $currentUserPriority,'UserRoles.status' => 'active'])->hydrate(false)->toArray();
  //       }
  //    // echo $currentUserPriority; 
  //      //echo "<pre>"; print_r($userRole); exit;
             
    
  //   foreach ($userRole as $key => $role) {
  //       $userRolesAssign[$role['id']] = $this->Custom->modify($role['role']);
  //   }

  // }
        $userId = $userd['id'];
        
        //$user = $this->Auth;   //comment because of conflict in prodouctin control work         
        // $sql = "SELECT ur.id, ur.role FROM roleusers ru 
        // JOIN user_roles ur ON ru.role_id = ur.id AND ur.status = 'ACTIVE' AND ru.status = 0
        // WHERE ru.user_id = ".$userId;
        //WHERE ru.user_id = ".$user->user('id');

       // $conn = ConnectionManager::get('default');
        //$userRolesAssign = $conn->execute($sql)->fetchAll('assoc');

     //  print_r($userRolesAssign); exit;
    
      // $roleType = $this->UserRoles->find()->select(['id','role_type','role'])->where(['id'=>$userd['user_role_id']])->hydrate(false)->first();
        // $user_main_role_id = $this->request->session()->read('user_main_role_id');

        $roleType = $this->UserRoles->find()
          ->select(['id', 'role_type', 'role'])
          ->where(['id' => $selectedRole])
          ->enableHydration(false)
          ->first();

          $type = $roleType['role_type']; 
          $userRole = $roleType['role'];
          $userRoleID = $roleType['id'];
       // $home = $this->paginate($this->Home);
     //  $this->autoRender = false;
      $home_links =$this->Home->find('all')->where(['type' => 'list','is_inculded' => 0])->order(['sort_order'=>'ASC'])->hydrate(false)->toArray();
      $heading=$this->Home->find('all')->where(['type' => 'heading'])->hydrate(false)->first();
      $this->viewBuilder()->layout(false);

      if (file_exists(WWW_ROOT . 'img/uploads/db_updating.txt')) {
        $fread = file_get_contents(WWW_ROOT.'img/uploads/db_updating.txt','w');
        if($fread == 'db_updating_in_process'){
          $this->viewBuilder()->setLayout('underprocess');
        }
      }
       $this->set(compact('home','type','home_links','heading','site_url','userRolesAssign','selectedRole','userRole','userRoleID','language'));
      }
    
    public function manageHome($id = null)
    {
    //$home_links_list = Configure::read('home_links');
    //$home_links_list = $this->Home->find('list',['keyField' => 'heading_text','valueField'=>'links'])->where(['type' => 'list'])->hydrate(false)->toArray();
    
    $home_links_list = $this->Home->find('list', [
          'keyField' => 'heading_text',
          'valueField' => 'links'
      ])
      ->where(['type' => 'list'])
      ->disableHydration()
      ->toArray();

     $this->loadModel('Home');
     $dataArr = [];
      $userid = $this->Auth->user('id');
      $home_links =$this->Home->find('all')->where(['type' => 'list'])->order(['sort_order'=>'ASC'])->hydrate(false)->toArray();
      $heading=$this->Home->find('all')->where(['type' => 'heading'])->hydrate(false)->first();
      $id = $heading['id'];
          if ($this->request->is('post')) {
            $home = $this->Home->get($id, [
              'contain' => []
          ]);
          $data = $this->request->getData(); 
         
          /** save logo and heading text */
            if($data['heading_text']) {
              $dataArr['heading_text'] = $data['heading_text'];
            }
            if($data['file']) {
              $name = $data['file']['name'];
             // $dataArr['home_logo'] = $name;
              $new_name = 'globe_logo.png';
              $dataArr['logo_image'] = $new_name;
              move_uploaded_file($data['file']['tmp_name'], WWW_ROOT . 'img/'.$new_name);
            }
            $dataArr['modified_by'] = $userid;
            $home = $this->Home->patchEntity($home,$dataArr);
            $saveHome = $this->Home->save($home);
            /** //save logo and heading text */
          if($saveHome)
          {
           // $this->Home->deleteAll(['type' => 'list']);
          $i = 1;
           $home_links_list1 = $data['linklist'];
            foreach($home_links_list1 as $vv=>$kk) {
              $dd = $this->Home->find('all')->where(['heading_text' => $vv])->hydrate(false)->first();
              $is_included = (array_key_exists($vv,$data)) ? '0' :'1';
              //$is_included = ($kk == 'yes') ? '0' :'1';
                //$homeData = $this->Home->newEntity();
                $homeData = $this->Home->get($dd['id'], [
                  'contain' => []
                ]);
                $dataHome['is_inculded'] =  $is_included;
                $dataHome['sort_order'] =  $i;
                //$dataHome['heading_text'] =  $vv;
               // $dataHome['type'] =  'list';
               // $dataHome['links'] =  $kk;
                $home_entry = $this->Home->patchEntity($homeData, $dataHome);
                $home_entry->created_by = $userid;
                $home_entry->modified_by = $userid;
               // $home_entry->logo_image = "";
                
                $home_save = $this->Home->save($home_entry);
                $i++;
             }
           // $this->Flash->success(__('Saved successfully.'));
            return $this->redirect(['action' => 'manage-home']);
          //  exit;
          }
            
            // if ($this->Home->save($bU)) {
            //     $this->Flash->success(__('Saved successfully.'));
            //     return $this->redirect(['action' => 'index']);
            // }
            // $this->Flash->error(__('Could not be saved. Please, try again.'));
        }
       
        $this->set(compact('home_links','bU','heading'));
    }
    
    public function alert() {
        $users = $this->Auth->user();
//        $browser =  $this->Custom->getUserBrowser();
//        if($browser == "Internet Explorer" || $browser == "Chrome"){
//            $this->redirect(['controller'=> "Users",'action' => 'login']);
//        }
        if($users){
            //return $this->redirect(['controller'=>'NewsAnnouncements','action' => 'index']);
        }
        $this->viewBuilder()->setLayout('alert');        
        //$this->set(compact('validate', 'userId'));
        
    }
    function homeListing() {
      $this->loadModel('Home');
      $id = $_POST['arrayID'];
      $updatedData = [];
      //$order_id = $_POST['order_id'];
     // $old_data =  $this->Home->find()->where(['id IN' => $id])->hydrate(false)->first();
      //$order_id = $old_data['order_id'];
      //$this->RequiredDocuments->deleteAll(['id' => $order_id]);
      $insertedIds = array();
      if(!empty($id)){
          $id =  array_reverse($id);

        //   echo "<pre>"; print_r($id); exit;
          foreach ($id as $val) {
             // echo $val; exit;
            $insertedIds[] = $val;
            // $list = $this->Home->find()->where(['id' => $val])->hydrate(false)->toArray();

            //   if (!empty($list)) {
            //       $reqdoc = $this->Home->newEntity();
            //       $updatedData['type'] = $list[0]['type'];
            //       $updatedData['heading_text'] = $list[0]['heading_text'];
            //       $updatedData['heading_text_japan'] = $list[0]['heading_text_japan'];
            //       $updatedData['logo_image'] = $list[0]['logo_image'];
            //       $updatedData['links'] = $list[0]['links'];
            //       $updatedData['is_inculded'] = $list[0]['is_inculded'];
            //       $updatedData['created_by'] = $list[0]['created_by'];
            //       $updatedData['modified_by'] = $list[0]['modified_by'];
                 
            //       $docs = $this->Home->patchEntity($reqdoc, $updatedData);
            //      // print_r($docs); exit;
            //       $oo = $this->Home->save($docs);
            //       if($oo) {
            //       // echo "ji"; 
            //           $insertedIds[] = $oo->id;
            //         //  echo $val; exit;
            //       }
            //   }
          }
        // print_r($insertedIds ); exit;
         // $condition = array('id in' => $id);
         // $this->Home->deleteAll($condition,false);
          //$insertedIds =  array_reverse($insertedIds);
          //print_r($insertedIds ); exit;
      }

      echo json_encode($insertedIds);
      die();
//        return $insertedIds;
//        exit;


  }
  /**Method to download GWS file */
  public function download($language,$userRoleId)
  {
    //echo $userRoleId; exit;
    $this->viewBuilder()->layout(false);
    $this->autoRender = false;
  //  $user = $this->request->session()->read('Auth.User');
    // $language = $this->request->getData('Language');
    // $userRoleId = $this->request->getData('userrole');
    
    //if(!empty($language)){
    
      //$filename = ($language == 'lang_eng') ? $userRoleId.'_GWSManual.pdf': $userRoleId.'_GWSJapanese.pdf';
     // $filename = ($language == 'lang_eng') ? 'GWSEnglish.pdf': 'GWSJapanese.pdf';

      if($userRoleId == 5){
        $filename = 'TEL User Manual - Super Admin.pdf';
      }
      else if($userRoleId == 1){
        $filename = 'TEL User Manual - Admin.pdf';
      }
      else if($userRoleId == 2){
        $filename = 'TEL User Manual - WSE.pdf';
      }
      else if($userRoleId == 4){
        $filename = 'TEL User Manual - Accountant.pdf';
      }
      else {
        $filename = 'TEL User Manual - Internal Registrant.pdf';
      }
      // else if($userRoleId == 1){
      //   $path = 'GWSAdmin';
      // }
      // else if($userRoleId == 2)
      // {
      //   $path = 'GWSWSE';
      // }
      // else if($userRoleId == 11)
      // {
      //   $path = 'GWSSampleAdmin';
      // }
      // else if($userRoleId == 12)
      // {
      //   $path = 'GWSSampleEngineer';
      // }
      // else if($userRoleId == 13)
      // {
      //   $path = 'GWSSampleInternalRegistrant';
      // }
      // else{
      //   $path = 'GWSFiles';
      // }
      
     $download_file = WWW_ROOT.$filename;
    // $download_file = WWW_ROOT. $path."\\".$filename;
     //echo $download_file; exit;
      if(file_exists($download_file)){
      //  die("here");
      // For Gecko browsers
      header('Content-Transfer-Encoding: binary');
      header('Last-Modified: ' . gmdate('D, d M Y H:i:s', filemtime($path)) . ' GMT');
      // Supports for download resume
      header('Accept-Ranges: bytes');
      // Calculate File size
      header('Content-Length: ' . filesize($download_file));
      header('Content-Encoding: none');
      // Change the mime type if the file is not PDF
    //  header('Content-Type: application/' . $extension);
      // Make the browser display the Save As dialog
      //header('Content-Disposition: attachment; filename=GWSManual.pdf');
     header('Content-Disposition: attachment; filename=' . $filename);
      readfile($download_file);
      exit;
      
     } else {
       $this->Flash->error(__('File does not exists on given path'));
       return $this->redirect(['action' => 'index']);
    }
  // }
  // else{
  //       //$this->Flash->error(__('Please select language.'));
  //       return $this->redirect(['action' => 'index']);
  // }
  }
 
}