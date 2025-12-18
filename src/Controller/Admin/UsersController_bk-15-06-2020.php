<?php

namespace App\Controller\Admin;

use App\Controller\AppController;
use Cake\Event\Event;
use Cake\Controller\Component\AuthComponent;
use Cake\Auth\DefaultPasswordHasher;
use Cake\Mailer\Email;
use Cake\Routing\Router;
use Cake\Core\Configure;
use Cake\ORM\TableRegistry;

/**
 * Users Controller
 *
 * @property \App\Model\Table\UsersTable $Users
 *
 * @method \App\Model\Entity\User[] paginate($object = null, array $settings = [])
 */
class UsersController extends AppController {

    /**
     * Index method
     *
     * @return \Cake\Http\Response|void
     */
    public $validate = 0;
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

    public function initialize() {
        parent::initialize();
        $this->loadModel('UserRoles');
        $this->loadModel('Departments');
        $this->loadModel('BusinessUnits');
    }

    public function beforeFilter(Event $event) {
        parent::beforeFilter($event);
        $this->Auth->allow(['validateUser', 'sos','newUserRecord','updateUserRecord','addDepartment','addOrganization','login', 'language', 'forgotPassword', 'forgotPasswordEmail', 'register', 'ajaxGetDepartments', 'confirmEmail', 'confirmLink', 'denyLink', 'modifyLink', 'ajaxGetModifyDepartments']);
        $user = $this->request->session()->read('Auth.User');
    }

    public function index() {
        $this->authorizeCheck();
       
        $get_role = $this->UserRoles->find()->select(['id', 'role'])->hydrate(false)->toArray();
        foreach ($get_role as $role) {
            $roleid[$role['id']] = $this->Custom->modify($role['role']);
        }
        $getstatus = array('0' => 'Active', '1' => 'Inactive','4' => 'Unconfirmed');
        $users = $this->Auth->user();
        /*if (in_array($users['user_role_id'],array(2,3,4,6,7))) {
            $condition = ['Users.status IN' => [0,1,4], 'Users.business_unit' => $users['business_unit'], 'Users.created_by' => $users['id']];
        } else if ($users['user_role_id'] == 1) {
            $condition = ['Users.status IN' => [0,1,4], 'Users.business_unit' => $users['business_unit'], 'Users.user_role_id NOT IN' => [1, 5]];
        } else if ($users['user_role_id'] == 5) {
            $condition = ['Users.status IN' => [0,1,4]];
        }*/
        
        $queryArray = $this->request->query();
        $session = $this->request->session();
        if(!empty($queryArray)){            
            $session->write('search_history.user_listing', $queryArray);
        }else{
            $session->delete('search_history.user_listing');
        }
        
        $condition = ['Users.status IN' => [0,1,4]];
        if ($this->request->query('search_firstname')) {
            $search_firstname = $this->request->query('search_firstname');
            $condition['first_name'] = trim($search_firstname);
        }

        if ($this->request->query('search_lastname')) {
            $search_lastname = $this->request->query('search_lastname');
            $condition['last_name'] = trim($search_lastname);
        }

        if ($this->request->query('search_phone')) {
            $search_phone = $this->request->query('search_phone');
            $condition['phone'] = trim($search_phone);
        }

        if ($this->request->query('search_email')) {
            $search_email = $this->request->query('search_email');
            $condition['email'] = trim($search_email);
        }

        if ($this->request->query('search_view_userid')) {
            $search_view_userid = $this->request->query('search_view_userid');
            $condition['siview_userid'] = trim($search_view_userid);
        }

        if ($this->request->query('status') || ($this->request->query('status') == '0')) {
            $searchstatus = $this->request->query('status');
            $condition['Users.status'] = $searchstatus;
        }

        if ($this->request->query('role')) {
            $searchrole = $this->request->query('role');
            $condition['UserRoles.id'] = $searchrole;
        }
        $this->paginate = [
            'maxLimit' => Configure::read('listing_rows'),
            'limit' => Configure::read('listing_rows'),
            'contain' => ['UserRoles'],
            'conditions' => $condition,
            'order' => ['Users.id' => 'desc']
        ];
        $this->loadModel('UserHistory');
        $history_data = $this->UserHistory->find('list',['keyField' => 'id','valueField'=>'user_id'])->select('user_id')->hydrate(false)->toArray();
        
        $user_history = array();
        if(!empty($history_data)){
            $valsCount = array_count_values($history_data);
            $user_history = array_unique($history_data);
        }
        
        $users = $this->paginate($this->Users);
        $this->set(compact('user_history','valsCount','users', 'roleid', 'search_firstname', 'search_lastname', 'search_phone', 'search_email', 'search_view_userid', 'searchstatus', 'searchrole', 'getstatus'));
        $this->set('_serialize', ['users']);
    }

    public function userExport(){
        $user = $this->Auth->user();
        $user_role_id = $user['user_role_id'];
        $access = Configure::read('export_menu_access');
        
        if (in_array($user_role_id, $access)) {
            $condition['Users.status IN'] = array(0,1,4);
            $allusers = $this->Users->find()->contain(['UsersLeft' => function($q) {
                            return $q->where(['UsersLeft.status' => 0]);},'UserRoles','BusinessUnits','Departments'])->where($condition)->order(['Users.id'=> 'ASC'])->hydrate(false)->toArray();
            //pr($allusers);
            //die();
        }else{
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(['action' => 'index']);
        }
        $this->set(compact('allusers'));
        
    }

    function validateUser(){

        $this->validate = 1;

        $this->viewBuilder()->setLayout('validateuser');

        $url = $this->Auth->redirectUrl();
        if ($this->request->is('post')) {
            $postData = $this->request->getData();
            $this->loadModel('Users');

            /** Validate Manager */
            $managerData = $postData['manager'];
            $managerDataArray = explode(',',$managerData);
            $managerEmpId = "";
            if(isset($managerDataArray) && !empty($managerDataArray)){
                foreach($managerDataArray as $key=>$value){
                    if(strpos($value, 'CN=') !== false){
                        $managerEmpId = str_replace("CN=", '', $value);
                    }
                }
            }
            $approvalManagerId = "";
            if(!empty($managerEmpId)){
                $approvalManager = $this->Users->find()->select([
                    'id'
                ])->where([
                    'employee_id' => $managerEmpId,
                    'status' => 0
                ])->first();

                if(isset($approvalManager) && !empty($approvalManager)){
                    // UPDATE MANGERS DATA
                } else {
                    $approvalManager = $this->savemanager($postData);
                }


                $approvalManagerId = $approvalManager->id;
            }

            $postData['approver_manager'] = $approvalManagerId;
            
            /** Validate Manager */
            
            
            /** Validate SSO Cookie */
            // $userId = $this->Cookie->read('sso_validate1');

            if((isset($userId) && !empty($userId))) {
                $user = $this->Users->get($userId);
                $this->Auth->setUser($user);
                return $this->redirect($url);
            }
            /** Validate SSO Cookie */

            if(isset($postData['redirect']) && !empty($postData['redirect'])){
                $url = $postData['redirect'];
            }

            if(!empty($postData['email'])){
                
                $user = $this->Users->find()
                    ->where([
                        'email' => $postData['email']
                    ])->first();

                if ($user) {
                    if ($user['status'] != 0) {
                        $this->Flash->error(__(Configure::read('email.account_not_activate')) );
                        
                    }
                    $user = $this->updateUserSso($postData, $user['id']);
                } else {
                    $user = $this->createUserSso($postData);
                    
                }

                $this->saveSsodata($user->id, $postData['resp'], $postData['manager-resp']);

                // $this->Cookie->configKey('sso_validate1', [
                //     'expires' => time()+60*60*24,
                //     'httpOnly' => true
                // ]);
                // $this->Cookie->write('sso_validate1', $user['id']);
                $this->Auth->setUser($user);
                $this->remeberMe($user['id']);
                return $this->redirect($url);
            }
            return $this->redirect(['prefix' => 'admin','controller'=>'users','action' => 'login']);
        }
    }

    private function saveSsodata($userId, $userResponse, $managerResponse = []){
        $this->loadModel('ActiveDirectoryResponse');

        $ssoRes['ssousers1'] = $userResponse;
        $ssoRes['ssousers2'] = $managerResponse;

        $ADR = $this->ActiveDirectoryResponse->newEntity();
        $adrArray['user_id'] = $userId;
        $adrArray['response'] = json_encode($ssoRes);
        $adrArray['created_at'] = date('Y-m-d H:i:s');

        $patched = $this->ActiveDirectoryResponse->patchEntity($ADR, $adrArray);
        $this->ActiveDirectoryResponse->save($patched);
    }
    
    private function createUserSso($ssoData) {

        $busaveid = "";
        $departid = "";

        $bu_name = $ssoData['org'];
        $department_name = $ssoData['department'];

        /** Business Unit Id By Company name */
            $budata =  $this->BusinessUnits->find()
                ->select([
                    'id'
                ])
                ->where([
                    'name LIKE' => '%'.$bu_name.'%',
                    'status IN' => [0, 3]
                ])->first();
                
            if(isset($budata['id'])){
                $busaveid = $budata['id'];
            }
            
            /** Add Business Unit By Company name If Not Found In Database */
            if(empty($busaveid)){
                $data = array("name" => $bu_name,"abbreviated_name" => $bu_name,"status" => 3);
                $busaveid = $this->addOrganization($data);
            }
       
        /** Business Unit Id By Company name */

        $ssoData['business_unit'] = $busaveid;
        $ssoData['phone'] = 9999999999; //DEFAULT NO.
        $ssoData['sso_user'] = 1; //AUTO CREATED BY SSO DATA
        $ssoData['status'] = 0; //ACTIVE
        $ssoData['created_by'] = 0; // NEW USER
        $ssoData['user_role_id'] = 3; //internal_registrant
        $ssoData['register_token'] = $this->Custom->generateRandomString(50);
        $add_user = $this->newUserRecord($ssoData);
        if ($add_user) {
            /** Department Id By Department name */
            
            $deptData = $this->Departments->find()->select([
                'id'
            ])->where([
                'name LIKE' => '%'.$department_name.'%',
                'status IN' => [0, 3]
            ])->first();

            if(isset($deptData['id'])){
                $departid = $deptData['id'];
            }

            if (empty($departid)) {
                $data = array("name" => $department_name,"abbreviated_name" => $department_name,"business_unit_id" => $busaveid,"successor_flag" => $bu_name."-".$department_name,"status" => 3);
                $departid = $this->addDepartment($data); // Add a Department as Suggestion
            }   
            
            /** Department Id By Department name */

            /** Update Users */
            $users = $this->Users->get($add_user->id);
            $updateData['department'] = $departid;
            $users = $this->Users->patchEntity($users, $updateData,['validate'=>'forgot']);
            $this->Users->save($users);
            /** Update Users */

            $modelArray = array();
            $historyData = $this->History->fetchHistoryData('Users',$add_user->id,'id',$modelArray);
            if($historyData){
                $this->History->saveHistoryDatas($add_user->id,$historyData,'UserHistory','user_id');                        
            }

            $user = $this->Users->find()
                ->where([
                    'id' => $add_user->id
                ])->first();

            return $user;
        }
        $this->Flash->error(__(Configure::read('email.register_error')));
    }
    
    private function savemanager($ssoData) {

        $busaveid = "";
        $departid = "";

        $bu_name = $ssoData['manager-org'];
        $department_name = $ssoData['manager-department'];

        /** Business Unit Id By Company name */
            $budata =  $this->BusinessUnits->find()
                ->select([
                    'id'
                ])
                ->where([
                    'name LIKE' => '%'.$bu_name.'%',
                    'status IN' => [0, 3]
                ])->first();
                
            if(isset($budata['id'])){
                $busaveid = $budata['id'];
            }
            
            /** Add Business Unit By Company name If Not Found In Database */
            if(empty($busaveid)){
                $data = array("name" => $bu_name,"abbreviated_name" => $bu_name,"status" => 3);
                $busaveid = $this->addOrganization($data);
            }
       
        /** Business Unit Id By Company name */

        $ssoData1['first_name'] = $ssoData['manager-first-name'];
        $ssoData1['last_name'] = $ssoData['manager-last-name'];
        $ssoData1['email'] = $ssoData['manager-email'];
        $ssoData1['employee_id'] = $ssoData['manager-employee-id'];
        
        $ssoData1['business_unit'] = $busaveid;
        $ssoData1['phone'] = 9999999999; //DEFAULT NO.
        $ssoData1['sso_user'] = 1; //AUTO CREATED BY SSO DATA
        $ssoData1['status'] = 0; //ACTIVE
        $ssoData1['created_by'] = 0; // NEW USER
        $ssoData1['user_role_id'] = 2; //internal_registrant
        $ssoData1['approver_manager'] = 0; //
        $ssoData1['register_token'] = $this->Custom->generateRandomString(50);
        
        $add_user = $this->newUserRecord($ssoData1);
        
        if ($add_user) {
            /** Department Id By Department name */
            
            $deptData = $this->Departments->find()->select([
                'id'
            ])->where([
                'name LIKE' => '%'.$department_name.'%',
                'status IN' => [0, 3]
            ])->first();

            if(isset($deptData['id'])){
                $departid = $deptData['id'];
            }

            if (empty($departid)) {
                $data = array("name" => $department_name,"abbreviated_name" => $department_name,"business_unit_id" => $busaveid,"successor_flag" => $bu_name."-".$department_name,"status" => 3);
                $departid = $this->addDepartment($data); // Add a Department as Suggestion
            }   
            
            /** Department Id By Department name */

            /** Update Users */
            $users = $this->Users->get($add_user->id);
            $updateData['department'] = $departid;
            $users = $this->Users->patchEntity($users, $updateData,['validate'=>'forgot']);
            $this->Users->save($users);
            /** Update Users */

            $modelArray = array();
            $historyData = $this->History->fetchHistoryData('Users',$add_user->id,'id',$modelArray);
            if($historyData){
                $this->History->saveHistoryDatas($add_user->id,$historyData,'UserHistory','user_id');                        
            }

            $user = $this->Users->find()
                ->where([
                    'id' => $add_user->id
                ])->first();
            return $user;
        }
        $this->Flash->error(__(Configure::read('email.register_error')));
    }

    private function updateUserSso($ssoData, $userId){
        $busaveid = "";
        $departid = "";

        $bu_name = $ssoData['org'];
        $department_name = $ssoData['department'];

        /** Business Unit Id By Company name */
            $budata =  $this->BusinessUnits->find()
                ->select([
                    'id'
                ])
                ->where([
                    'name LIKE' => '%'.$bu_name.'%',
                    'status IN' => [0, 3]
                ])->first();
                
            if(isset($budata['id'])){
                $busaveid = $budata['id'];
            }
            
            /** Add Business Unit By Company name If Not Found In Database */
            if(empty($busaveid)){
                $data = array("name" => $bu_name,"abbreviated_name" => $bu_name,"status" => 3);
                $busaveid = $this->addOrganization($data);
            }
       
        /** Business Unit Id By Company name */

        /** Department Id By Department name */
        
        $deptData = $this->Departments->find()->select([
            'id'
        ])->where([
            'name LIKE' => '%'.$department_name.'%',
            'status IN' => [0, 3]
        ])->first();

        if(isset($deptData['id'])){
            $departid = $deptData['id'];
        }

        if (empty($departid)) {
            $data = array("name" => $department_name,"abbreviated_name" => $department_name,"business_unit_id" => $busaveid,"successor_flag" => $bu_name."-".$department_name,"status" => 3);
            $departid = $this->addDepartment($data); // Add a Department as Suggestion
        }                
        /** Department Id By Department name */

        /** Update Users */
        $users = $this->Users->get($userId);
        $ssoData['business_unit'] = $busaveid;
        $ssoData['department'] = $departid;
        unset($ssoData['redirect']);
        $users = $this->Users->patchEntity($users, $ssoData,['validate'=>'forgot']);
        $data = $this->Users->save($users);

        $modelArray = array();
        $historyData = $this->History->fetchHistoryData('Users',$userId,'id',$modelArray);

        if($historyData){
            $this->History->saveHistoryDatas($userId,$historyData,'UserHistory','user_id');                        
        }

        /** Update Users */

        $user = $this->Users->find()
            ->where([
                'id' => $userId
            ])->first();
        return $user;
    }
    
    public function login() {

        $events = $this->getEventManager();
        $this->viewBuilder()->setLayout('login');

        $validate = false;
        $userId = '';//$this->Cookie->read('sso_validate1');
        if($this->validate == 1){
            $validate = true;
        }
        $this->set(compact('validate', 'userId'));

        if (!$this->isRemeber()) {

            if ($this->request->is('post')) {

                $user = $this->Auth->identify();

                if ($user) {
                    if ($user['status'] != 0) {
                        $this->Flash->error(__(Configure::read('email.account_not_activate')));
                    } else {
                        $this->Auth->setUser($user);

                        $requestData = $this->request->getData();
                        if ($requestData['remember_me'] == 1) {
                            $this->remeberMe($user['id']);
                        }
                      /*  $user_role_id = $user['user_role_id'];
                        $this->loadModel('Permissions');
                        $permission_action = $this->Permissions->find('list',['keyField' => 'access_name','valueField'=>'permission_action'])->select('permission_action')->where(['role_id' => $user_role_id])->hydrate(false)->toArray();
                       // print_r($permission_action);
                      //  die();
                           $session = $this->request->session();
                           $session->write('User.PermissionAction', $permission_action);*/
                        return $this->redirect($this->Auth->redirectUrl());
                    }
                } else {
                    $this->Flash->error(__(Configure::read('email.invalid_credientials')));
                }
            } else {
                if (!empty($this->Auth->user())) {
                             return $this->redirect($this->Auth->redirectUrl());
                }
            }
        }
    }

    private function remeberMe($id) {

        $user = $this->Users->get($id);
        $rememberString = $this->Custom->generateRandomString(50);
        $data['remember_cookie'] = $rememberString;
        $data['remember_me'] = 1;
        $users = $this->Users->patchEntity($user, $data, ['validate' => 'remember']);
        if ($this->Users->save($users)) {
            $this->Cookie->write('rememberMe', $rememberString, true, "1 week");
            return true;
        } else {
            return false;
        }
    }

    private function unRemeber($id) {

        $user = $this->Users->get($id);
        $data['remember_me'] = 0;
        $data['remember_cookie'] = "";
        $users = $this->Users->patchEntity($user, $data, ['validate' => 'remember']);
        if ($this->Users->save($users)) {
            $this->Cookie->write('rememberMe', '', true, "-1 week");
            return true;
        } else {
            return false;
        }
    }

    private function isRemeber() {

        if ($cookie = $this->Cookie->read('rememberMe')) {

            if ($user = $this->Users->find()->where(['remember_cookie' => $cookie, 'status' => '0', 'remember_me' => 1])->first()) {
                if ($user->id) {
                    $this->request->session()->delete('Flash');
                    $this->Auth->setUser($user);
                    return $this->redirect($this->Auth->redirectUrl());
                } else {
                    return false;
                }
            } else {
                return false;
            }
        } else {
            return false;
        }
    }

    public function logout() {
        $session = $this->request->session();
        $session->delete('visited');
        $this->unRemeber($this->request->session()->read('Auth.User.id'));
        
        $this->Flash->success(Configure::read('user.logoutmsg'));
        $this->Cookie->write('rememberMe', '', true, "-1 week");
        return $this->redirect($this->Auth->logout());
    }

    public function language() {
        if (!empty($_POST['lang'])) {
            $this->Cookie->write('setLanguage', $_POST['lang'], true, "1 week");
            echo "true";
        } else {
            $this->Cookie->write('setLanguage', 'lang_eng', true, "1 week");
        }
    }

    public function rolechange() {
        if (!empty($_POST['role'])) {
            $users = $this->Auth->User();
            $users['user_role_id'] = $_POST['role'];
            $this->Auth->setUser($users);
            sleep(5);
            echo "true";
            exit;
        }
    }

    /**
     * View method
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|void
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null) {
        $user = $this->Users->get($id, [
            'contain' => ['UserRoles']
        ]);

        $this->set('user', $user);
        $this->set('_serialize', ['user']);
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add() {
        $this->authorizeCheck();
        $site_url = Configure::read('site_url');
        $user = $this->Users->newEntity();
        $userid = $this->Auth->user('id');
        $buid = '';
        $department = '';
        if ($this->request->is('post')) {
                  
            $buid = $this->request->data['business_unit'];
            $bu_name = $this->request->data['business_unit_name'];
            $department = $this->request->data['department'];            
            $department_name = $this->request->data['department_name'];
            $password = $this->request->data['password'];
            
            
            $errors = '';
            
            $rolesId = $this->request->data['user_role_id'];
            if(empty($rolesId)){
                $errors = 1;
                $this->Flash->error(__('Please select user Role!'));
            } else {
                if(is_array($rolesId)){
                    $this->request->data['user_role_id'] = $rolesId[0];
                } else {
                    unset($rolesId);
                }
            }
            
            
            if($buid == 0 && $buid != null){
                if(trim($bu_name) == ''){                    
                    $errors = 1;
                    $this->Flash->error(__('Please enter a organization name!'));                    
                }                
                else if(preg_match('#[^a-zA-Z\s]#', trim($bu_name))){
                    $errors = 1;
                    $this->Flash->error(__('Please enter a valid organization name !'));
                }
                else if(trim($department_name) == ''){
                    $errors = 1;
                    $this->Flash->error(__('Please enter a department name!'));
                }
                else if(preg_match('#[^a-zA-Z\s]#', trim($department_name))){
                    $errors = 1;
                    $this->Flash->error(__('Please enter a valid department name!'));
                }
                
            }else if($buid != false && $buid != null){                
                if($department != null && $department == false){                    
                    if(trim($department_name) == ''){
                        $errors = 1;
                        $this->Flash->error(__('Please enter a department name!'));
                    }
                    else if(preg_match('#[^a-zA-Z\s]#', trim($department_name))){
                        $errors = 1;
                        $this->Flash->error(__('Please enter a valid department name!'));
                    }
                }
                if($department == null){
                    $errors = 1;
                    $this->Flash->error(__('Please select a department!'));
                }   
            }            
            
            
            $user = $this->Users->patchEntity($user, $this->request->getData());

            $user->created_by = $userid;            
            
            if($errors == null){
                
            $add_user = $this->Users->save($user);
        
            /* $password = $user->password;
              $hasher = new DefaultPasswordHasher();
              $rpass = $hasher->hash($password); */
        
            if ($add_user) {
                /** Save User Role */
                    $this->loadModel('Roleusers');
                    if(isset($rolesId) && !empty($rolesId)):
                        foreach($rolesId as $roles):
                            $rolesArr = array();
                            $rolesArr['user_id'] = $add_user->id;
                            $rolesArr['role_id'] = $roles;
                            $rolesArr['created'] = $userid;
                            $rolesArr['status'] = 0;
                            $rolesArr['created_at'] = date('Y-m-d h:i:s');
                            $Roleuser = $this->Roleusers->newEntity();
                            $roleUserEntity = $this->Roleusers->patchEntity($Roleuser, $rolesArr);
                            $result = $this->Roleusers->save($roleUserEntity);
                        endforeach;
                    else:
                        $rolesArr = array();
                        $rolesArr['user_id'] = $add_user->id;
                        $rolesArr['role_id'] = $user->user_role_id;
                        $rolesArr['created'] = $userid;
                        $rolesArr['status'] = 0;
                        $rolesArr['created_at'] = date('Y-m-d h:i:s');
                        $Roleuser = $this->Roleusers->newEntity();
                        $roleUserEntity = $this->Roleusers->patchEntity($Roleuser, $rolesArr);
                        $result = $this->Roleusers->save($roleUserEntity);
                    endif;
                /** Save User Role */


                if (!empty($add_user->id) && ($buid == 0)) {
                    $departid = '';
                    $data = array("name" => $bu_name,"abbreviated_name" => $bu_name,"status" => 0,"created_by" => $userid);
                    $busaveid = $this->addOrganization($data); // Add a organization by admin
                    if (!empty($busaveid) && ($department_name)) {

                        $data = array("name" => $department_name,"abbreviated_name" => $department_name,"business_unit_id" => $busaveid,"successor_flag" => $bu_name."-".$department_name,"created_by" => $userid,"status" => 0);
                        $departid = $this->addDepartment($data); // Add a Department by admin
                    }
                    if ($departid) {
                        $users = $this->Users->get($add_user->id);
                        $users = $this->Users->patchEntity($users, $this->request->getData(), ['validate' => 'forgot']);
                        $users->business_unit = $busaveid;
                        $users->department = $departid;

                        $this->Users->save($users);
                    }
                }

                else if (($this->request->data['department'] == 0) && ($department_name) && !empty($buid)) {
                            $buname = '';
                            $budata =  $this->BusinessUnits->get($buid);
                            $buname = $budata->abbreviated_name;

                            $data = array("name" => $department_name,"abbreviated_name" => $department_name,"business_unit_id" => $buid,"successor_flag" => $buname."-".$department_name,"status" => 0);
                            $departid = $this->addDepartment($data); // Add a Department by admin

                            if($departid){
                                $users = $this->Users->get($add_user->id);
                                $users = $this->Users->patchEntity($users, $this->request->getData(), ['validate' => 'forgot']);
                                $users->department = $departid;
                                $this->Users->save($users);
                            }
                           // $this->request->data['department'] = $departid;      
                }
                $login_url = Router::url(['controller' => 'users', 'action' => 'login'], TRUE);
                $username = $user->email;
                $template = 'account';
                $to = $user->email;
                $variables = array('login_url' => $login_url, 'username' => $username, 'password' => $password, 'site_url' => $site_url);
                $subject = Configure::read('admin.user_added_subject');
                $return = $this->Custom->sendEmail($template, $to, $variables, $subject);
                
                $modelArray = array();
                $historyData = $this->History->fetchHistoryData('Users',$add_user->id,'id',$modelArray);
                if($historyData){
                    $this->History->saveHistoryDatas($add_user->id,$historyData,'UserHistory','user_id');
                }
                
                if($return == 1){
                $this->Flash->success(__(Configure::read('admin.user_added_success')));
                }
                return $this->redirect(['action' => 'index']);
            }

            
                $this->Flash->error(__(Configure::read('admin.user_added_error')));
            }
            
        }
        $roles_Array = array();
        $user_data = $this->request->session()->read('Auth.User');
        if (in_array($user_data['user_role_id'], array(1, 5))) {

            if ($user_data['user_role_id'] == 1) {
                $userRoles = $this->Users->UserRoles->find('all')->where(['UserRoles.id NOT IN' => array(1, 5)]);
            }
            if ($user_data['user_role_id'] == 5) {
                $userRoles = $this->Users->UserRoles->find('all')->where(['UserRoles.id NOT IN' => array(5)]);
            }
            $roles_Array = array();
            foreach ($userRoles as $key => $role) {
                $roles_Array[$role['id']] = $this->Custom->modify($role['role']);
            }
        }

        $users = $this->request->session()->read('Auth.User');
        $bu_abbr = array();
        $approver_manager = '';

        if ($users['user_role_id'] == 5) {
            $bu_abbr = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['BusinessUnits.status' => 0]);
            $bu_abbr = $bu_abbr->toArray();
            $approver_manager = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                            return $row['first_name'] . ' ' . $row['last_name'];
                        }])->where(['Users.status' => 0]);
        }
        if ($users['user_role_id'] == 1) {
            //$bu_abbr = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['BusinessUnits.id' => $users['business_unit'], 'BusinessUnits.status' => 0]);
            $bu_abbr = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['BusinessUnits.status' => 0]);
            $bu_abbr = $bu_abbr->toArray();
            $approver_manager = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                            return $row['first_name'] . ' ' . $row['last_name'];
                        }])->where(['Users.status' => 0]);
        }
        $bu_abbr[0] = "Other";

        $department_array = array("" => "Please select");



        $this->set(compact('user', 'roles_Array', 'department_array', 'bu_abbr', 'approver_manager','buid','department'));
        $this->set('_serialize', ['user']);
    }

    public function ajaxGetDepartments($dept = null) {
        $id = ($_POST['id']) ? $_POST['id'] : null;
        $departments = $this->Departments->find('all')->where(['Departments.business_unit_id =' => 1]);
        $html = "";
        if ($id == 0) {
            $html .= '<input type="text" name="external_department" id="external_department"  class="form-control">';
        } else {
            $selected = '';
            $html = '<select name="department" class
             ="form-control department_id" id="department"><option value="">Please Select</option>';
            $departments = $this->Departments->find('all', ['conditions' => ['Departments.business_unit_id' => $id, 'Departments.status' => 0]]);
            foreach ($departments as $department) {
                $selected = '';
                if($dept){
                    if($dept == $department->id){
                        $selected = 'selected';
                    }else{
                        $selected = '';
                    }
                }
                $html .= '<option value="' . $department->id . '" '.$selected.'>' . $department->name . '</option>';
            }
            if($dept == '0'){
                $selected = 'selected';
            }
            $html .= '<option value="0" '.$selected.'>Other</option>';
            $html .= '</select>';
        }
        echo $html;
        die;
    }

    public function ajaxGetModifyDepartments() {
        $id = ($_POST['id']) ? $_POST['id'] : null;
        $departments = $this->Departments->find('all')->where(['Departments.business_unit_id =' => 1]);
        $html = "";
        if ($id == 0) {
            $html .= '<input type="text" name="external_department" id="external_department"  class="form-control">';
        } else {
            $html = '<select name="department" class
             ="form-control department_id" id="department"><option value="">Please Select</option>';
            $departments = $this->Departments->find('all', ['conditions' => ['Departments.business_unit_id' => $id]]);
            foreach ($departments as $department) {
                $html .= '<option value="' . $department->id . '">' . $department->name . '</option>';
            }
            $html .= '</select>';
        }
        echo $html;
        die;
    }

    public function editProfile($id = null) {
        $id = $this->request->session()->read('Auth.User.id');
        $user = $this->Users->get($id, [
            'contain' => ['UserRoles']
        ]);
        
//        if(!empty($user->Departments)){
//           
//        }
        
        $userid = $this->Auth->user('id');
        $buid = '';
        $department = '';
        if ($this->request->is(['patch', 'post', 'put'])) {
            $buid = $this->request->getData('business_unit');
            unset($this->request->data['email']);
//            pr($this->request->getData());
//            die();
            
//            if($buid == null){
//                $errors = 1;
//                $this->Flash->error(__('Please select a Organisation!'));
//            }
            
            //die();
            if(!$this->request->getData('department') && trim($this->request->getData('department')) == ""){
                $this->Flash->error(__('Please select department.'));
                return $this->redirect(['action' => 'edit-profile',$id]);
            }
            $user = $this->Users->patchEntity($user, $this->request->getData(), ['validate' => 'forgot']);
            
            /********* Upload User Image *******/

            $fileUploaded = 0;
            $document_file = $this->request->data['file'];
            $docname = $document_file['name'];
            $docname = preg_replace('/[^a-zA-Z0-9-_\.]/','',$docname);
            $allowed = array('png', 'jpg', 'jpeg');
            $ext = strtolower(pathinfo($docname, PATHINFO_EXTENSION));

            if (!empty($docname)) {
                if (in_array($ext, $allowed)) {
                    if ($document_file['error'] == 0) {
                        if (!file_exists(WWW_ROOT . 'img/uploads/profile/')) {
                            mkdir('img/uploads/profile/', 0755, true);
                        }
                        if (move_uploaded_file($document_file['tmp_name'], WWW_ROOT . 'img/uploads/profile/' . $id . "_" . time() . "_" . $docname)) {
                            $fileUploaded = 1;
                        }
                        $user->profile_picture = $userid . "_" . time() . '_' . $docname;
                    } else {
                        $user->profile_picture  = '';
                    }
                } else {
                    $this->Flash->error(__('Document Format should be (JPG,PNG,JPEG). Please Try Again.'));
                    return $this->redirect(['action' => 'edit-profile']);
                }
            }
            //pr( $this->request->data); die;
             /********* Upload User Image *******/
//            pr($user);
//            die();
            $user->modified_by = $userid;
            if ($this->Users->save($user)) {
                $this->Flash->success(__('The user profile has been updated.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The user profile could not be updated. Please, try again.'));
        }
        //pr($user);
        $departments = $this->Departments->find('all')->where(['Departments.business_unit_id' => $user->business_unit, 'Departments.status IN' => array(0,1,3)]);
        $department_array = array();
        if (!empty($departments)) {
            foreach ($departments as $key => $val) {
                $department_array[$val['id']] = $val['name'];
            }
        }
        $department_array[0] = "Other";
        $userRoles = array();
        $user_data = $this->request->session()->read('Auth.User');
        if (in_array($user_data['user_role_id'], array(1, 5))) {
            if ($user_data['user_role_id'] == 1) {
                $userRole = $this->Users->UserRoles->find('all')->where(['UserRoles.id NOT IN' => array(5)]);
            }
            if ($user_data['user_role_id'] == 5) {
                $userRole = $this->Users->UserRoles->find('all');
            }
            $roles_Array = array();
            foreach ($userRole as $key => $role) {
                $userRoles[$role['id']] = $this->Custom->modify($role['role']);
            }
        }else{
            $userRole = $this->Users->UserRoles->find('all')->where(['UserRoles.id NOT IN' => array(1,5)]);
            $roles_Array = array();
            foreach ($userRole as $key => $role) {
                $userRoles[$role['id']] = $this->Custom->modify($role['role']);
            }
        }
        $bu_abbr = array();
        $bu_abbr = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['status IN' => array(0,1,3)]);
        $bu_abbr = $bu_abbr->toArray();
        //$bu_abbr[0] = "Other";
        $approver_manager = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                        return $row['first_name'] . ' ' . $row['last_name'];
                    }])->where(['Users.status' => 0, 'Users.id !=' => $user->id]);
        //pr($department_array);
        $site_url = Configure::read('site_url');
        $this->set(compact('user','site_url','department_array','userRoles','bu_abbr','approver_manager'));
        $this->set('_serialize', ['user']);
    }
    public function userApproval($id = null) {
        $site_url = Configure::read('site_url');
        if (!empty($id)) {
            $current_user = $this->Auth->user();
            $userid = $current_user['id'];
            $userdata = $this->Users->get($id);
            if (!empty($userdata)) {
                    $select_bu = $this->BusinessUnits->find('all')->where(['id' => $userdata->business_unit])->first();
                    $select_depart = $this->Departments->find('all')->where(['id' => $userdata->department])->first();
                    
                    if(!empty($select_bu->status) && ($select_bu->status == 3)) {
                        $select_bu->status = 0;
                        $bu = $this->BusinessUnits->patchEntity($select_bu, $this->request->data(), ['validate' => 'status']);
                        $bu->modified_by = $userid;
                        $this->BusinessUnits->save($bu);
                    }
                    
                    if(!empty($select_depart->status) && ($select_depart->status == 3))
                    {
                        $select_depart->status = 0;
                        $dprt = $this->Departments->patchEntity($select_depart, $this->request->data(), ['validate' => 'status']);
                        $dprt->modified_by = $userid;
                        $this->Departments->save($dprt);
                    }
            }
        }
    }
    /**
     * Edit method
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null) {
        $this->authorizeCheck();
        $user = $this->Users->get($id, [
            'contain' => ['UserRoles', 'Roleusers'=>function($query){
                return $query->where([
                    'Roleusers.status' => 0
                ]);
            }]
        ]);

        $this->loadModel('BusinessUnits');
        $userid = $this->Auth->user('id');
        $buid = '';
        $department = '';
        //$refer_url = $this->referer('/', true); 
        
        $refer_url = [];
        $search_history = $this->request->session()->read('search_history');
        if(!empty($search_history)){
            if(isset($search_history['user_listing']) && !empty($search_history['user_listing'])){
                $refer_url = $search_history['user_listing'];
            }
        }
        
        if ($this->request->is(['patch', 'post', 'put'])) {

            $rolesId = $this->request->data['user_role_id'];
            if(empty($rolesId)){
                $errors = 1;
                $this->Flash->error(__('Please select user Role!'));
            } else {
                if(is_array($rolesId)){
                    $this->request->data['user_role_id'] = $rolesId[0];
                } else {
                    unset($rolesId);
                }
            }

            //$refer_url = $this->request->getData('refer_url');
            $errors  = '';
            $first_name = $this->request->getData('first_name');
            $last_name = $this->request->getData('last_name');
            $phone = $this->request->getData('phone');
            $email = $this->request->getData('email');            
            $buid = $this->request->getData('business_unit');
            $department = $this->request->getData('department');
            $bu_name = $this->request->getData('business_unit_name');
            $department_name = $this->request->getData('department_name');
            
            if(empty(trim($first_name)) && trim($first_name) == null){
                $errors = 1;
                $this->Flash->error(__('Please enter first name.'));
            }
            else if(empty(trim($last_name)) && trim($last_name) == null){
                $errors = 1;
                $this->Flash->error(__('Please enter last name.'));
            }
            else if(empty(trim($phone)) && trim($phone) == null){
                $errors = 1;
                $this->Flash->error(__('Please enter phone.'));
            }
            else if(empty(trim($email)) && trim($email) == null){
                $errors = 1;
                $this->Flash->error(__('Please enter email.'));
            }
            else if($buid == null){
                $errors = 1;
                $this->Flash->error(__('Please select a Organisation!'));
            }
            else if($buid == 0 && $buid != null){
                
                if(trim($bu_name) == ''){                    
                    $errors = 1;
                    $this->Flash->error(__('Please enter a organization name!'));                    
                }                
                else if(preg_match('/[^a-zA-Z\s]/', trim($bu_name))){
                    $errors = 1;
                    $this->Flash->error(__('Please enter a valid organization name !'));
                }
                else if(trim($department_name) == ''){
                    $errors = 1;
                    $this->Flash->error(__('Please enter a department name!'));
                }
                else if(preg_match('#[^a-zA-Z\s]#', trim($department_name))){
                    $errors = 1;
                    $this->Flash->error(__('Please enter a valid department name!'));
                }
                
            }
            else if($buid != false && $buid != null){
                
                if($department != null && $department == false){                    
                    if(trim($department_name) == ''){
                        $errors = 1;
                        $this->Flash->error(__('Please enter a department name!'));
                    }
                    else if(preg_match('#[^a-zA-Z\s]#', trim($department_name))){
                        $errors = 1;
                        $this->Flash->error(__('Please enter a valid department name!'));
                    }
                }
                if($department == null){
                    $errors = 1;
                    $this->Flash->error(__('Please select a department!'));
                }   
            } 
            
            
            if($errors == null){
                $user = $this->Users->patchEntity($user, $this->request->getData(), ['validate' => 'update']);
                //$user->modified_by = $userid;

                $buid = $this->request->data['business_unit'];
                if (!empty($user->id) && ($buid == 0)) {

                    $bu_name = $this->request->data['business_unit_name'];
                    $department_name = $this->request->data['department_name'];
                    $bu = $this->BusinessUnits->newEntity();
                    $bu_entry = $this->BusinessUnits->patchEntity($bu, $this->request->getData(), ['validate' => 'user']);
                    $bu_entry->name = $bu_name;
                    $bu_entry->abbreviated_name = $bu_name;
                    $bu_entry->created_by = $userid;
                    $bu_entry->status = 0;
                    $bu_save = $this->BusinessUnits->save($bu_entry);
                    $busaveid = $bu_save->id;
                    if (!empty($busaveid) && ($department_name)) {
                        $department = $this->Departments->newEntity();
                        $depart = $this->Departments->patchEntity($department, $this->request->getData(), ['validate' => 'user']);
                        $depart->name = $department_name;
                        $depart->abbreviated_name = $department_name;
                        $depart->business_unit_id = $bu_save->id;
                        $depart->created_by = $userid;
                        $depart->status = 0;
                        $depart->successor_flag = $bu_name."-".$department_name;
                        $depart_save = $this->Departments->save($depart);
                        $departid = $depart_save->id;
                        $usersold = $this->Users->get($user->id);
                        $data['business_unit'] = $busaveid;
                        $data['department'] = $departid;
                        $user = $this->Users->patchEntity($usersold, $data, ['validate' => 'forgot']);
                        //pr($users);die;
                        //$this->Users->save($users);
                    }
                }

                else if (($this->request->data['department'] == 0) && ($this->request->data['department_name'])) {

                            $buname = '';
                            if(isset($buid) && !empty($buid))
                            {
                                    $budata =  $this->BusinessUnits->get($buid);
                                    $buname = $budata->abbreviated_name;
                            }
                            // $buids = $bu_save->id;
                            $department = $this->Departments->newEntity();
                            $depart = $this->Departments->patchEntity($department, $this->request->getData(), ['validate' => 'user']);
                            $depart->name = $this->request->data['department_name'];
                            $depart->abbreviated_name = $this->request->data['department_name'];
                            $depart->business_unit_id = ($this->request->data['business_unit']) ? $this->request->data['business_unit'] : 0;
                            $depart->status = 0;
                            $depart->created_by = $userid;
                            $depart->successor_flag = $buname."-".$this->request->data['department_name'];
                            $depart_save = $this->Departments->save($depart);
                            if(empty($depart_save) && !$depart_save){
                               $this->Flash->error(__('Please try a different department name!'));
                               return $this->redirect(['action' => 'edit',$id]);
                            }                           
                            $departid = $depart_save->id;
                            $usersold = $this->Users->get($user->id);
                            $data['business_unit'] = $buid;
                            $data['department'] = $departid;
                            $user = $this->Users->patchEntity($usersold, $data, ['validate' => 'forgot']);
                             // $this->request->data['department'] = $departid;      
                  }

                $user->modified_by = $userid;
                $user->register_token = null;
                $user->confirm_token = null;
                if ($this->Users->save($user)) {
                    /** Save User Role */
                    
                    $this->loadModel('Roleusers');
                    $this->Roleusers->find()->update()->set([
                        'status' => 2,
                        'modified' => $userid
                    ])->where([
                        'user_id' => $id,
                        'status' => 0
                    ])->execute();
                    if(isset($rolesId) && !empty($rolesId)):
                        foreach($rolesId as $roles):
                            $rolesArr = array();
                            $rolesArr['user_id'] = $id;
                            $rolesArr['role_id'] = $roles;
                            $rolesArr['created'] = $userid;
                            $rolesArr['status'] = 0;
                            $rolesArr['created_at'] = date('Y-m-d h:i:s');
                            $Roleuser = $this->Roleusers->newEntity();
                            $roleUserEntity = $this->Roleusers->patchEntity($Roleuser, $rolesArr);
                            $result = $this->Roleusers->save($roleUserEntity);
                        endforeach;
                    else:
                        $rolesArr = array();
                        $rolesArr['user_id'] = $id;
                        $rolesArr['role_id'] = $user->user_role_id;
                        $rolesArr['status'] = 0;
                        $rolesArr['created'] = $userid;
                        $rolesArr['created_at'] = date('Y-m-d h:i:s');
                        $Roleuser = $this->Roleusers->newEntity();
                        $roleUserEntity = $this->Roleusers->patchEntity($Roleuser, $rolesArr);
                        $result = $this->Roleusers->save($roleUserEntity);
                    endif;
                    /** Save User Role */

                    $modelArray = array();
                    $historyData = $this->History->fetchHistoryData('Users',$id,'id',$modelArray);
                    if($historyData){
                        $this->History->saveHistoryDatas($id,$historyData,'UserHistory','user_id');
                    }
                    $this->userApproval($id);
                    $this->Flash->success(__(Configure::read('admin.user_edit_success')));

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
                $this->Flash->error(__(Configure::read('admin.user_edit_error')));
            }
            
            
        }

        $users = $this->request->session()->read('Auth.User');
        $bu_abbr = array();

        if ($users['user_role_id'] == 5) {
            $bu_abbr = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['status IN' => array(0,1,3)]);
            $bu_abbr = $bu_abbr->toArray();
           
        }
        if ($users['user_role_id'] == 1) {
            $bu_abbr = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['status IN' => array(0,1,3)]);
            $bu_abbr = $bu_abbr->toArray();
        }
        $bu_abbr[0] = "Other";
        $departments = $this->Departments->find('all')->where(['Departments.business_unit_id' => $user['business_unit'], 'Departments.status IN' => array(0,1,3)]);


        $userRoles = array();
        $user_data = $this->request->session()->read('Auth.User');
        if (in_array($user_data['user_role_id'], array(1, 5))) {

            if ($user_data['user_role_id'] == 1) {
                $userRole = $this->Users->UserRoles->find('all')->where(['UserRoles.id NOT IN' => array(1, 5)]);
            }
            if ($user_data['user_role_id'] == 5) {
                $userRole = $this->Users->UserRoles->find('all')->where(['UserRoles.id NOT IN' => array(5)]);
            }
            $roles_Array = array();
            foreach ($userRole as $key => $role) {
                $userRoles[$role['id']] = $this->Custom->modify($role['role']);
            }
        }

        $rolesSelected = array();
        $rolesSelected[$user['user_role_id']] = $user['user_role_id'];
        if(isset($user['roleusers']) && !empty($user['roleusers']) && is_array($user['roleusers'])):
            foreach($user['roleusers'] as $ru):
                $rolesSelected[$ru['role_id']] = $ru['role_id'];
            endforeach;
        endif;


        $department_array = array();
        if (!empty($departments)) {
            foreach ($departments as $key => $val) {
                $department_array[$val['id']] = $val['name'];
            }
        }
        $department_array[0] = "Other";


        $approver_manager = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                        return $row['first_name'] . ' ' . $row['last_name'];
                    }])->where(['Users.status' => 0, 'Users.id !=' => $user->id]);

        $this->set(compact('user', 'userRoles', 'department_array', 'bu_abbr', 'approver_manager','buid','department','refer_url', 'rolesSelected'));
        $this->set('_serialize', ['user']);
    }

    public function history($id = null,$historyid = null) {
        if(empty($id)){
            return $this->redirect(['controller' => 'users', 'action' => 'index']);
        }
        $this->authorizeCheck();
        $user = $this->Users->get($id, [
            'contain' => ['UserRoles']
        ]);
        $this->loadModel('UserHistory');
        $user_history_list = $this->UserHistory->find()->contain([])->where(['user_id' => $id])->order(['id' => 'DESC'])->hydrate(false)->toArray();;
        //pr($user_history_list);
        $nextHistory = $this->UserHistory->find()->select(['Id'=>'id','Created'=>'created','Modified'=>'modified'])->where(['id !='=>$historyid, 'id >=' => $historyid,'user_id' => $id])->limit(1)->order(['id' => 'ASC'])->hydrate(false)->toArray();
        $this->loadModel('BusinessUnits');
        $userid = $this->Auth->user('id');
        $buid = '';
        $department = '';
        
        $users = $this->request->session()->read('Auth.User');
        $bu_abbr = array();

        if ($users['user_role_id'] == 5) {
            $bu_abbr = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['status IN' => array(0,1,3)]);
            $bu_abbr = $bu_abbr->toArray();
           
        }
        if ($users['user_role_id'] == 1) {
            $bu_abbr = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['status IN' => array(0,1,3)]);
            $bu_abbr = $bu_abbr->toArray();
        }
         $bu_abbr[0] = "Other";
        $departments = $this->Departments->find('all')->where(['Departments.business_unit_id' => $user['business_unit'], 'Departments.status IN' => array(0,1,3)]);


        $userRoles = array();
        $user_data = $this->request->session()->read('Auth.User');
        if (in_array($user_data['user_role_id'], array(1, 5))) {

            if ($user_data['user_role_id'] == 1) {
                $userRole = $this->Users->UserRoles->find('all')->where(['UserRoles.id NOT IN' => array(1, 5)]);
            }
            if ($user_data['user_role_id'] == 5) {
                $userRole = $this->Users->UserRoles->find('all')->where(['UserRoles.id NOT IN' => array(5)]);
            }
            $roles_Array = array();
            foreach ($userRole as $key => $role) {
                $userRoles[$role['id']] = $this->Custom->modify($role['role']);
            }
        }
        $department_array = array();
        if (!empty($departments)) {
            foreach ($departments as $key => $val) {
                $department_array[$val['id']] = $val['name'];
            }
        }
        $department_array[0] = "Other";
        $approver_manager = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                        return $row['first_name'] . ' ' . $row['last_name'];
                    }])->where(['Users.status' => 0, 'Users.id !=' => $user->id])->hydrate(false)->toArray();
        $compare_result = array();
        if($historyid){
            if(!empty($nextHistory)){
                $historyIdNext = $nextHistory[0]['Id'];
                $user_compare = $this->UserHistory->get($historyIdNext, ['contain' => []])->toArray();
                $user_history_compare = $this->UserHistory->get($historyid, ['contain' => []])->toArray();
                $user_history = $this->UserHistory->get($historyid, ['contain' => ['UserRoles']])->toArray();
                $user = $this->UserHistory->get($historyIdNext, ['contain' => ['UserRoles']]);
                $compare_result = array_diff_assoc($user_history_compare,$user_compare);
            }
        }
        
        $this->loadModel('Users');
        $allUsers = $this->Users->find('list', ['keyField' => 'id','valueField'=> function($row) { return $row['first_name'] . ' ' . $row['last_name'];}])->hydrate(false)->toArray();
            

        $this->set(compact('compare_result','allUsers','user_history','user_history_list','historyid','user', 'userRoles', 'department_array', 'bu_abbr', 'approver_manager','buid','department'));
        $this->set('_serialize', ['user']);
    }
    /**
     * Delete method
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null) {
        $userid = $this->Auth->user('id');
        $this->request->allowMethod(['post', 'delete']);
        $user = $this->Users->get($id);
        $data['status'] = 2;
        $data['email'] = $user->email . "--" . $id;
        $users = $this->Users->patchEntity($user, $data, ['validate' => 'status']);
        $users->modified_by = $userid;
        if ($this->Users->save($users)) {
            $modelArray = array();
            $historyData = $this->History->fetchHistoryData('Users',$id,'id',$modelArray);
            if($historyData){
                $this->History->saveHistoryDatas($id,$historyData,'UserHistory','user_id');
            }
            $this->Flash->success(__(Configure::read('admin.user_delete_success')));
        } else {
            $this->Flash->error(__(Configure::read('admin.user_delete_error')));
        }

        return $this->redirect(['action' => 'index']);
    }

    public function changePassword() {

        $user = $this->Users->newEntity();
        if ($this->request->is('post')) {
            $id = $this->request->session()->read('Auth.User.id');
            $data = $this->request->getData();
            if ($this->checkCurrentPassword($data['oldpassword'], $id)) {
                $user = $this->Users->get($id);
                if ($user) {
                    $user = $this->Users->patchEntity($user, $this->request->getData(), ['validate' => 'change']);
                    if ($this->Users->save($user)) {
                        $this->Flash->success(__(Configure::read('admin.change_pass_success')));
                    }
                }
            } else {
                $this->Flash->error(__(Configure::read('admin.change_pass_error')));
            }
        }
        $this->set(compact('user'));
    }

    public function checkCurrentPassword($password, $id) {
        $hasher = new DefaultPasswordHasher();
        //$currentPassword = $hasher->hash('123456');
        $user = $this->Users->get($id);
        if ($user) {
            if ($hasher->check($password, $user->password)) {
                return true;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }

    public function setPassword($id) {
       $currentUser = $this->Auth->user();
       $userid = $this->Auth->user('id');
       $user = $this->Users->get($id);
       $manageAccess = Configure::read('user_manage_access');
       if(!in_array($currentUser['user_role_id'],$manageAccess) || ($user->status != 4))
       {
           return $this->redirect(['action' => 'index']);
       }
           if ($this->request->is(['patch', 'post', 'put'])) {
                $data = $this->request->getData();
                if ($user) {
                    $user = $this->Users->patchEntity($user, $this->request->getData(), ['validate' => 'passgenerate']);
                    $user->modified_by = $userid;
                    $user->status = 0;
                    if ($this->Users->save($user)) {
                        $modelArray = array();
                        $historyData = $this->History->fetchHistoryData('Users',$id,'id',$modelArray);
                        if($historyData){
                            $this->History->saveHistoryDatas($id,$historyData,'UserHistory','user_id');
                        }
                        $password = $data['password'];
                        $site_url = Configure::read('site_url');
                        $login_url = Router::url(['controller' => 'users', 'action' => 'login'], TRUE);
                        $username = $user->email;
                        $template = 'account';
                        $to = $user->email;
                        $variables = array('login_url' => $login_url, 'username' => $username, 'password' => $password, 'site_url' => $site_url);
                        $subject = Configure::read('admin.user_added_subject');
                        $return = $this->Custom->sendEmail($template, $to, $variables, $subject);
                        $this->Flash->success(__(Configure::read('admin.change_pass_success')));
                    }
                    else
                    {
                        $this->Flash->error(__(Configure::read('email.user_password_error')));
                    }
                    
                }else {
                $this->Flash->error(__(Configure::read('admin.change_pass_error')));
            }
        }
        $this->set(compact('user'));
    } 
    
    
    public function forgotPassword($token = null) {
        $this->viewBuilder()->setLayout('forgot_password');
        if (!empty($token)) {
            $user = $this->Users->find('all')->where(['password_token' => $token])->hydrate(false)->toArray();
//          pr($user); die;
            if (!empty($user)) {
                if (!empty($this->request->getData())) {
                    $userdata = $this->Users->get($user[0]['id']);
                    $users = $this->Users->patchEntity($userdata, $this->request->data(), ['validate' => 'passgenerate']);
                    $users->password_token = NULL;
                    if ($this->Users->save($users)) {
                        $this->Flash->success(__(Configure::read('admin.forgot_pass_generate')));
                        return $this->redirect(array('controller' => 'users', 'action' => 'login'));
                    } else {
                        $this->Flash->error(__(Configure::read('admin.forgot_pass_not_generate')));
                    }
                }
            } else {
                $this->Flash->error(__(Configure::read('email.token_expiration')));
                return $this->redirect(array('controller' => 'users', 'action' => 'login'));
            }
        } else {
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(array('controller' => 'users', 'action' => 'login'));
        }
    }

    public function forgotPasswordEmail() {
        $this->viewBuilder()->setLayout('forgot_password');
        $site_url = Configure::read('site_url');
        /*         * * Send Email with link to generate a password ** */
        if ($this->request->is(['patch', 'post', 'put'])) {
            $emailid = $this->request->data['email'];
            $result = $this->Users->find('all')->where(['email' => $emailid])->first();
            if (!empty($result->id)) {
                $user = $this->Users->get($result->id);
                $randomString = $this->Custom->generateRandomString(50);
                $password_token = $randomString;
                $data['password_token'] = $password_token;
                $link = Router::url(['controller' => 'users', 'action' => 'forgotPassword'], TRUE) . '/' . $password_token;
                $users = $this->Users->patchEntity($user, $data, ['validate' => 'forgot']);
                if ($this->Users->save($users)) {
                    $password_generate_link = "<a href ='" . Router::url(['controller' => 'users', 'action' => 'forgotPassword'], TRUE) . '/' . $password_token . "'  style='font-size:20px'>Click Here</a>";
                    $template = 'forgot';
                    $to = $emailid;
                    $variables = array('pass_link' => $password_generate_link, 'forgot_url' => $link, 'site_url' => $site_url);
                    $subject = Configure::read('email.forgotpass_email_subject');
                    $return = $this->Custom->sendEmail($template, $to, $variables, $subject);
                    if($return == 1){
                    $this->Flash->success(__(Configure::read('email.forgotpass_email_success_msg')));
                    }
                    //return $this->redirect(['action' => 'index']);
                } else {
                    $this->Flash->error(__(Configure::read('email.forgotpass_email_error_msg')));
                }
            } else {
                $this->Flash->error(__(Configure::read('email.email_not_exist')));
            }
        }
    }

    public function confirmLink($token = null) {
        $this->viewBuilder()->setLayout('confirmations');
        $site_url = Configure::read('site_url');
        $current_user = $this->Auth->user();
        $userid = $current_user['id'];
        if (!empty($token)) {
            $user = $this->Users->find('all')->where(['confirm_token' => $token])->hydrate(false)->toArray();
            if (!empty($user)) {
                //if ($user[0]['status'] != 0) {
                    $userdata = $this->Users->get($user[0]['id']);

                    $select_bu = $this->BusinessUnits->find('all')->where(['id' => $user[0]['business_unit']])->first();
                    $select_depart = $this->Departments->find('all')->where(['id' => $user[0]['department']])->first();

                    if(!empty($select_bu->status) && ($select_bu->status == 3)) {
                        $select_bu->status = 0;
                        $bu = $this->BusinessUnits->patchEntity($select_bu, $this->request->data(), ['validate' => 'status']);
                        $bu->modified_by = $userid;
                        $this->BusinessUnits->save($bu);
                    }
                    
                    if(!empty($select_depart->status) && ($select_depart->status == 3))
                    {
                        $select_depart->status = 0;
                        $dprt = $this->Departments->patchEntity($select_depart, $this->request->data(), ['validate' => 'status']);
                        $dprt->modified_by = $userid;
                        $this->Departments->save($dprt);
                    }

                    $users = $this->Users->patchEntity($userdata, $this->request->data(), ['validate' => 'forgot']);
                    $users->status = 0;
                    $users->confirm_token = null;
                    if ($this->Users->save($users)) {
                        $this->Flash->success(__(Configure::read('email.confirmation_success_msg')));
                        $login_link = Router::url(['controller' => 'users', 'action' => 'login'], TRUE);
                        $template = 'confirm_user';
                        $to = $user[0]['email'];
                        $variables = array('login_link' => $login_link, 'site_url' => $site_url);
                        $subject = Configure::read('email.confirmation_subject');
                        $this->Custom->sendEmail($template, $to, $variables, $subject);
                        $this->Flash->success(__(Configure::read('email.forgotpass_email_success_msg')));
                    } else {
                        $this->Flash->error(__(Configure::read('email.confirmation_error_msg')));
                        return $this->redirect(array('controller' => 'users', 'action' => 'login'));
                    }
                /* } else {
                    $this->Flash->error(__('User already confirmed.'));
                    return $this->redirect(array('controller' => 'users', 'action' => 'login'));
                }*/
            } else {
                $this->Flash->error(__(Configure::read('email.token_expiration')));
                return $this->redirect(array('controller' => 'users', 'action' => 'login'));
            }
        } else {
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(array('controller' => 'users', 'action' => 'login'));
        }
    }

    public function modifyLink($token = null) {
        $this->viewBuilder()->setLayout('confirm_email');
        $site_url = Configure::read('site_url');
        $current_user = $this->Auth->user();
        $userid = $current_user['id'];
        if (!empty($token)) {

            $user = $this->Users->find('all')->where(['confirm_token' => $token])->hydrate(false)->toArray();
            if (!empty($user)) {
                //if ($user[0]['status'] != 0) {
                    $users = $this->Users->get($user[0]['id'], [
                        'contain' => ['UserRoles']
                    ]);
                    if ($this->request->is(['patch', 'post', 'put'])) {
                        $userdata = $this->Users->get($user[0]['id']);
                        $select_bu = $this->BusinessUnits->find('all')->where(['id' => $this->request->data['business_unit']])->first();
                        $select_depart = $this->Departments->find('all')->where(['id' => $this->request->data['department']])->first();
                        $buname = $select_bu->name;
                        $departname = $select_depart->name;
                        
                        if(!empty($select_bu->status) && ($select_bu->status == 3)) {
                            $select_bu->status = 0;
                            $bu = $this->BusinessUnits->patchEntity($select_bu, $this->request->data(), ['validate' => 'status']);
                            $bu->modified_by = $userid;
                            $this->BusinessUnits->save($bu);
                        }

                        if(!empty($select_depart->status) && ($select_depart->status == 3))
                        {
                            $select_depart->status = 0;
                            $dprt = $this->Departments->patchEntity($select_depart, $this->request->data(), ['validate' => 'status']);
                            $dprt->modified_by = $userid;
                            $this->Departments->save($dprt);
                        }
                        
                        $users = $this->Users->patchEntity($userdata, $this->request->data(), ['validate' => 'forgot']);
                        $users->status = 0;
                        $users->confirm_token = null;

                        $template_title = Configure::read('email.modify_template_title');
                        $template_message = Configure::read('email.modify_template_subject');
                        if ($this->Users->save($users)) {
                            $template = 'user_modify';
                            $to = $user[0]['email'];
                            $variables = array('users' => $users, 'buname' => $buname, 'department' => $departname, 'template_title' => $template_title, 'template_msg' => $template_message, 'site_url' => $site_url);
                            $subject = Configure::read('email.modify_subject');
                            $return = $this->Custom->sendEmail($template, $to, $variables, $subject);
                            if($return == 1){
                            $this->Flash->success(__(Configure::read('email.modify_success_msg')));
                            }
                            return $this->redirect(array('controller' => 'users', 'action' => 'login'));
                        } else {
                            $this->Flash->error(__(Configure::read('email.modify_error_msg')));
                            return $this->redirect(array('controller' => 'users', 'action' => 'login'));
                        }
                    }
                    $bu_abbr = array();

                    $bu_abbr = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name']);

                    $departments = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['Departments.business_unit_id' => $users['business_unit']]);


                    $this->set(compact('users', 'bu_abbr', 'departments'));
                    $this->set('_serialize', ['users']);
                /*} else {
                    $this->Flash->error(__('User already confirmed.'));
                    return $this->redirect(array('controller' => 'users', 'action' => 'login'));
                }*/
            } else {
                $this->Flash->error(__(Configure::read('email.token_expiration')));
                return $this->redirect(array('controller' => 'users', 'action' => 'login'));
            }
        } else {
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(array('controller' => 'users', 'action' => 'login'));
        }
    }

    public function denyLink($token = null) {
        $this->viewBuilder()->setLayout('confirm_email');
        $site_url = Configure::read('site_url');
        if (!empty($token)) {
            $user = $this->Users->find('all')->where(['confirm_token' => $token])->hydrate(false)->toArray();
            if (!empty($user)) {
               // if ($user[0]['status'] != 0) {
                    if ($this->request->is(['patch', 'post', 'put'])) {
                        $userdata = $this->Users->get($user[0]['id']);
                        $email = $userdata->email;
                        $users = $this->Users->patchEntity($userdata, $this->request->data(), ['validate' => 'forgot']);
                        $users->status = 3;
                        $users->confirm_token = null;
                        $users->email = $email . "-" . $userdata->id;
                        $users->denied_note = $this->request->data['deny_note'];
                        if ($this->Users->save($users)) {
                            $deny_note = $this->request->data['deny_note'];
                            $template = 'deny_user';
                            $to = $user[0]['email'];
                            $variables = array('deny_note' => $deny_note, 'site_url' => $site_url);
                            $subject = Configure::read('email.deny_subject');
                            $return = $this->Custom->sendEmail($template, $to, $variables, $subject);
                            if($return == 1){
                            $this->Flash->success(__(Configure::read('email.deny_success_msg')));
                            }
                            return $this->redirect(array('controller' => 'users', 'action' => 'login'));
                        } else {
                            $this->Flash->error(__(Configure::read('email.deny_error_msg')));
                            return $this->redirect(array('controller' => 'users', 'action' => 'login'));
                        }
                    }
              /*  } else {
                    $this->Flash->error(__('User already confirmed.'));
                    return $this->redirect(array('controller' => 'users', 'action' => 'login'));
                }*/
            } else {
                $this->Flash->error(__(Configure::read('email.token_expiration')));
                return $this->redirect(array('controller' => 'users', 'action' => 'login'));
            }
        } else {
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(array('controller' => 'users', 'action' => 'login'));
        }
    }
    
    public function checkOrganizationDepartmentExist($id = null)
    {
        $approved = 1; // approved
        if(!empty($id) && isset($id))
        {
           $userdata = $this->Users->get($id);
           if(isset($userdata->business_unit) && !empty($userdata->business_unit))
           {
               $this->loadModel('BusinessUnits');
               $organization = $this->BusinessUnits->get($userdata->business_unit);
               if(isset($organization->status) && ($organization->status != 0))
               {
                   $approved = 0; // Not approved
               }
           }
           if(isset($userdata->department) && !empty($userdata->department))
           {
               $this->loadModel('Departments');
               $department = $this->Departments->get($userdata->department);
               if(isset($department->status) && ($department->status != 0))
               {
                   $approved = 0; // Not approved
               }
           }
        }
        return $approved;
    }

    public function confirmEmail($token = null) {

        $this->viewBuilder()->setLayout('confirm_email');
        $site_url = Configure::read('site_url');
        if (!empty($token)) {
            $user = $this->Users->find('all')->where(['register_token' => $token])->hydrate(false)->toArray();
//          pr($user); die;
            if (!empty($user)) {
               
                if ($user[0]['is_verified'] == 0 || empty($user[0]['is_verified']) || ($user[0]['is_verified'] == 1 && !empty($user[0]['update_on_verified']))) {
                    $userdata = $this->Users->get($user[0]['id']);
                    $data = ($user[0]['update_on_verified']) ? json_decode($user[0]['update_on_verified'],true) : array();
                    $users = $this->Users->patchEntity($userdata, $data, ['validate' => 'forgot']);
                    $users->is_verified = 1;
                    $users->update_on_verified = '';
                    if ($this->Users->save($users)) {
                        $this->Flash->success(__(Configure::read('user.email_confirmed')));
                    } else {
                        $this->Flash->error(__(Configure::read('user.email_not_confirmed')));
                    }
                }
                if (!empty($this->request->getData()) && !empty($user[0]['id'])) {
                    $userdata = $this->Users->get($user[0]['id']);
                    $users = $this->Users->patchEntity($userdata, $this->request->data(), ['validate' => 'passgenerate']);
                    $users->register_token = NULL;
                    $randomString = $this->Custom->generateRandomString(50);
                    $resultExist = $this->checkOrganizationDepartmentExist($user[0]['id']);
                    if($resultExist == 0)
                    {
                         
                         $users->confirm_token = $randomString; 
                    }
                    else
                    {
                        $users->status = 0;
                    }

                    $template_title = Configure::read('email.request_confirm_template_title');
                    $template_message = Configure::read('email.request_confirm_template_subject');
                    $confirm_link = Router::url(['controller' => 'users', 'action' => 'confirmLink'], TRUE) . '/' . $randomString;
                    $modify_link = Router::url(['controller' => 'users', 'action' => 'modifyLink'], TRUE) . '/' . $randomString;
                    $deny_link = Router::url(['controller' => 'users', 'action' => 'denyLink'], TRUE) . '/' . $randomString;

                    /*                     * * Get emails based on user business unit ** */
                    $userdata = $this->Users->get($user[0]['id']);
                    $business_unit = $userdata->business_unit;
                    $super_admin_email = $this->Users->find()->where(['business_unit' => $business_unit, 'user_role_id' => 5, 'status' => 0])->hydrate(false)->toArray();
                    $admin_email = $this->Users->find()->where(['business_unit' => $business_unit, 'user_role_id' => 1, 'status' => 0])->hydrate(false)->toArray();
                    $email_array = array();
                    if (!empty($admin_email)) {
                        foreach ($admin_email as $email) {
                            $email_array[] = $email['email'];
                        }
                    } else if (!empty($super_admin_email)) {

                        foreach ($super_admin_email as $email) {
                            $email_array[] = $email['email'];
                        }
                    } else {
                        $email_array[] = Configure::read('email.admin_email');
                    }
                    // $admin_email = Configure::read('email.admin_email');
                    //pr($email_array); die;
                    /*                     * * Get emails based on user business unit ** */
                    if ($this->Users->save($users)) {
                        $this->loadModel('Notifications');
                        $notifications = $this->Notifications->newEntity();
                        $notifications_add = $this->Notifications->patchEntity($notifications, $this->request->getData());
                        $notifications_add->action = 'new_account';
                        $notifications_add->comments = '';
                        //$notifications_add->order_id = '0';
                        $notifications_add->created_by = $users['id'];
                        $enter = $this->Notifications->save($notifications_add);
                        $template = 'user_request';
                        $to = Configure::read('email.admin_email');
                        if($resultExist == 0){ // if organization or department not approved by administrator 
                            $variables = array('user_details' => $users, 'confirm_link' => $confirm_link, 'modify_link' => $modify_link, 'deny_link' => $deny_link, 'template_title' => $template_title, 'template_msg' => $template_message, 'site_url' => $site_url);
                            $subject = Configure::read('email.admin_confirmation_title');
                            $return = $this->Custom->sendEmail($template, $to, $variables, $subject);
                            if($return == 1){
                            $this->Flash->success(__(Configure::read('email.user_password_success')));
                            }
                        }
                        else
                        {
                            $variables = array('user_details' => $users, 'confirm_link' => '','modify_link' => '', 'deny_link' => '','template_title' => $template_title, 'template_msg' => $template_message, 'site_url' => $site_url);
                            $subject = Configure::read('email.admin_confirmation_info_title');
                            $return = $this->Custom->sendEmail($template, $to, $variables, $subject);
                            if($return == 1){
                                $this->Flash->success(__('Your account is approved by Administrator.'));
                            }
                        }
                        return $this->redirect(array('controller' => 'users', 'action' => 'login'));
                    } else {
                        $this->Flash->error(__(Configure::read('email.user_password_error')));
                    }
                }
            } else {
                $this->Flash->error(__(Configure::read('email.token_expiration')));
                return $this->redirect(array('controller' => 'users', 'action' => 'login'));
            }
        } else {
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(array('controller' => 'users', 'action' => 'login'));
        }
    }
    
    public function addOrganization($data = null)
    {   
        $current_user = $this->Auth->user();
        $userid = $current_user['id'];
        if(!empty($data))
        {
            $this->loadModel('BusinessUnits');
            if(!empty(trim($data['abbreviated_name'])))
            {
                $businessunits = $this->BusinessUnits->find()->where(['abbreviated_name' => $data['abbreviated_name']])->first();
                if(!empty($businessunits->id) && isset($businessunits->id)){
                    return $businessunits->id;
                }
                else
                {
                    $bu = $this->BusinessUnits->newEntity();
                    $bu_entry = $this->BusinessUnits->patchEntity($bu, $data, ['validate' => 'user']);
                    if(!$userid){
                        $userid = 0;
                    }
                    $bu_entry->created_by = $userid;
                    $bu_save = $this->BusinessUnits->save($bu_entry);
                    return $bu_save->id;
                }
            }
        }
        return 0;
    }
    
    public function addDepartment($data = null)
    {
        $userid = $this->Auth->user('id');
        if(!empty($data))
        {
            $this->loadModel('Departments');
            if(!empty($data['abbreviated_name']) && !empty($data['business_unit_id']))
            {
                $departmentdata = $this->Departments->find()->where(['abbreviated_name' => $data['name'],'business_unit_id' => $data['business_unit_id']])->first();
                if(!empty($departmentdata->id) && isset($departmentdata->id)){
                    return $departmentdata->id;
                }
                else
                {
                    $department = $this->Departments->newEntity();
                    $depart = $this->Departments->patchEntity($department, $data, ['validate' => 'user']);
                    if(!$userid){
                        $userid = 0;
                    }
                    $depart->created_by = $userid;
                    $depart_save = $this->Departments->save($depart);
                    return $depart_save->id;
                }
            }
        }
        return 0;
    }
    
    public function updateUserRecord($id = null, $data = null)
    {
        if(!empty($data) && !empty($id))
        {
            $usersold = $this->Users->get($id);
            $user = $this->Users->patchEntity($usersold, $data, ['validate' => 'forgot']);
            return $this->Users->save($user);
        }
    }
    
   public function newUserRecord($data = null)
    {
        if(!empty($data))
        {
            $user = $this->Users->newEntity();
            $user = $this->Users->patchEntity($user, $data);
            return $this->Users->save($user);
        }
    }

    public function register() {
        $this->viewBuilder()->setLayout('forgot_password');
        $site_url = Configure::read('site_url');
        $data = array();
        $busaveid = $departid = '';
        $randomString = $this->Custom->generateRandomString(50);
        $link = Router::url(['controller' => 'users', 'action' => 'confirmEmail'], TRUE) . '/' . $randomString;
        $user = $this->Users->newEntity();
        $this->loadModel('BusinessUnits');
        $this->loadModel('Departments');
        $buid = '';
        $department = '';
        if ($this->request->is(['patch', 'post', 'put'])) {           
            $errors  = '';
            $first_name = $this->request->getData('first_name');
            $last_name = $this->request->getData('last_name');
            $phone = $this->request->getData('phone');
            $email = $this->request->getData('email');            
            $buid = $this->request->getData('business_unit');
            $department = $this->request->getData('department');
            $bu_name = $this->request->getData('business_unit_name');
            $department_name = $this->request->getData('department_name');
            
            if(empty(trim($first_name)) && trim($first_name) == null){
                $errors = 1;
                $this->Flash->error(__('Please enter first name.'));
            }
            else if(preg_match('/[^a-zA-Z\s]/', trim($first_name))){
                $errors = 1;
                $this->Flash->error(__('Please enter a valid first name !'));
            }
            else if(empty(trim($last_name)) && trim($last_name) == null){
                $errors = 1;
                $this->Flash->error(__('Please enter last name.'));
            }
            else if(preg_match('/[^a-zA-Z\s]/', trim($last_name))){
                $errors = 1;
                $this->Flash->error(__('Please enter a valid last name !'));
            }
            else if(empty(trim($phone)) && trim($phone) == null){
                $errors = 1;
                $this->Flash->error(__('Please enter phone.'));
            }
            else if(empty(trim($email)) && trim($email) == null){
                $errors = 1;
                $this->Flash->error(__('Please enter email.'));
            }
            else if($buid == null){
                $errors = 1;
                $this->Flash->error(__('Please select a Organisation!'));
            }
            else if($buid == 0 && $buid != null){
                
                if(trim($bu_name) == ''){                    
                    $errors = 1;
                    $this->Flash->error(__('Please enter a organization name!'));                    
                }                
                else if(preg_match('/[^a-zA-Z\s]/', trim($bu_name))){
                    $errors = 1;
                    $this->Flash->error(__('Please enter a valid organization name !'));
                }
                else if(trim($department_name) == ''){
                    $errors = 1;
                    $this->Flash->error(__('Please enter a department name!'));
                }
                else if(preg_match('#[^a-zA-Z\s]#', trim($department_name))){
                    $errors = 1;
                    $this->Flash->error(__('Please enter a valid department name!'));
                }
                
            }
            else if($buid != false && $buid != null){
                
                if($department != null && $department == false){                    
                    if(trim($department_name) == ''){
                        $errors = 1;
                        $this->Flash->error(__('Please enter a department name!'));
                    }
                    else if(preg_match('#[^a-zA-Z\s]#', trim($department_name))){
                        $errors = 1;
                        $this->Flash->error(__('Please enter a valid department name!'));
                    }
                }
                if($department == null){
                    $errors = 1;
                    $this->Flash->error(__('Please select a department!'));
                }   
            }            
            if($errors == null){
                //pr($this->request->getData());
                $addedemail = $this->request->getData('email');
                $record = $this->Users->find()->where(['email'=>$addedemail])->first();
                //pr($record);
                $buid = $this->request->data['business_unit'];
                $bu_name = $this->request->data['business_unit_name'];
                $department_name = $this->request->data['department_name'];
                if(!empty($record->id))
                {
                    /**** Update Record For Same Email Existance ****/
                    if($buid == 0) {
                        $data = array("name" => $bu_name,"abbreviated_name" => $bu_name,"status" => 3);
                        $busaveid = $this->addOrganization($data); // Add a organization as suggestion
                        $this->request->data['business_unit'] = $busaveid;
                        if (!empty($busaveid) && ($department_name)) {
                            $data = array("name" => $department_name,"abbreviated_name" => $department_name,"business_unit_id" => $busaveid,"successor_flag" => $bu_name."-".$department_name,"status" => 3);
                            $departid = $this->addDepartment($data); // Add a Department as Suggestion
                            $this->request->data['department'] = $departid;
                        }
                    }
                    else if (($this->request->data['department'] == 0) && ($department_name) && !empty($buid)) {
                            $buname = '';
                            $budata =  $this->BusinessUnits->get($buid);
                            $buname = $budata->abbreviated_name;
                            $data = array("name" => $department_name,"abbreviated_name" => $department_name,"business_unit_id" => $buid,"successor_flag" => $buname."-".$department_name,"status" => 3);
                            $departid = $this->addDepartment($data); // Add a Department as Suggestion
                            $this->request->data['business_unit'] = $buid;
                            $this->request->data['department'] = $departid;

                    }
                    $arraydata = $this->request->data();
                    $arraydata['register_token'] = $randomString;
                    $user_data = $this->request->data();
                    $user_data['update_on_verified'] = json_encode($arraydata); 
                    $user_data['register_token'] = $randomString;
                    $updateuser = $this->updateUserRecord($record->id,$user_data);
                        
                    if($updateuser) {
                            $modelArray = array();
                            $historyData = $this->History->fetchHistoryData('Users',$record->id,'id',$modelArray);
                            if($historyData){
                                $this->History->saveHistoryDatas($record->id,$historyData,'UserHistory','user_id');
                            }
                            $login_url = Router::url(['controller' => 'users', 'action' => 'login'], TRUE);
                            $username = ($arraydata['email']) ? $arraydata['email'] : "";
                            $template = 'confirmation';
                            $to = $username;
                            $variables = array('confirm_url' => $link, 'site_url' => $site_url);
                            $subject = Configure::read('email.register_verification');
                            if(!empty($username))
                            {
                                $return = $this->Custom->sendEmail($template, $to, $variables, $subject);
                                if($return == 1){
                                $this->Flash->success(__(Configure::read('email.register_success')));
                                }
                            }
                    }
                    return $this->redirect(['action' => 'login']);
                  /**** Update Record For Same Email Existance ****/
                }
                else
                {
                    /**** New Record Added ****/
                    $data = $this->request->getData();
                    $data['status'] = 4;  $data['created_by'] = 0; $data['user_role_id'] = 3;  $data['register_token'] = $randomString;
                    $add_user = $this->newUserRecord($data);
                    if ($add_user) {
                        if (!empty($add_user->id) && ($buid == 0)) {
                            $data = array("name" => $bu_name,"abbreviated_name" => $bu_name,"status" => 3);
                            $busaveid = $this->addOrganization($data); // Add a organization as suggestion
                            if (!empty($busaveid) && ($department_name)) {
                                $data = array("name" => $department_name,"abbreviated_name" => $department_name,"business_unit_id" => $busaveid,"successor_flag" => $bu_name."-".$department_name,"status" => 3);
                                $departid = $this->addDepartment($data); // Add a Department as Suggestion
                                $user_data = $this->request->data();
                                $user_data['business_unit'] = $busaveid; 
                                $user_data['department'] = $departid;
                                $updateuser = $this->updateUserRecord($add_user->id,$user_data);
                            }
                        }
                        else if (!empty($add_user->id) && ($this->request->data['department'] == 0) && ($department_name) && !empty($buid)) {
                                $budata =  $this->BusinessUnits->get($buid);
                                $buname = ($budata->abbreviated_name) ? $budata->abbreviated_name : "";
                                $data = array("name" => $department_name,"abbreviated_name" => $department_name,"business_unit_id" => $buid,"successor_flag" => $buname."-".$department_name,"status" => 3);
                                $departid = $this->addDepartment($data); // Add a Department as Suggestion 
                                $user_data = $this->request->data();
                                $user_data['business_unit'] = $buid; 
                                $user_data['department'] = $departid;
                                $updateuser = $this->updateUserRecord($add_user->id,$user_data);
                        }
                        
                        $modelArray = array();
                        $historyData = $this->History->fetchHistoryData('Users',$add_user->id,'id',$modelArray);
                        if($historyData){
                            $this->History->saveHistoryDatas($add_user->id,$historyData,'UserHistory','user_id');                        }
                        
                        $login_url = Router::url(['controller' => 'users', 'action' => 'login'], TRUE);
                        $username = $add_user->email;
                        $template = 'confirmation';
                        $to = $username;
                        $variables = array('confirm_url' => $link, 'site_url' => $site_url);
                        $subject = Configure::read('email.register_verification');
                        $return = $this->Custom->sendEmail($template, $to, $variables, $subject);
                        if($return == 1){
                        $this->Flash->success(__(Configure::read('email.register_success')));
                        }
                        return $this->redirect(['action' => 'login']);
                    }
                    $this->Flash->error(__(Configure::read('email.register_error')));
                    /**** New Record Added ****/
                }
            }
            //pr($this->request->getData());            
        }       
        
        $users = $this->request->session()->read('Auth.User');
        $bu_abbr = array();

        $bu_abbr = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['BusinessUnits.status' => 0]);

        $bu_abbr = $bu_abbr->toArray();
        $bu_abbr[0] = "Other";

        $department_array = array("" => "Please select");
        $approver_manager = $this->Users->find('list', ['keyField' => 'id', 'valueField' => 'first_name'])->where(['Users.status' => 0]);

        $this->set(compact('user', 'department_array', 'bu_abbr', 'approver_manager','buid','department'));
        $this->set('_serialize', ['user']);
    }
    
    public function getUserInfo() {
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $data = $this->request->getData();
        $employeeId = '';
        $response = array();
        $response['employeeId'] = '';
        $response['status'] = 'failed';
        if(!empty($data)){
            if($data['userId']){
                $usersold = $this->Users->get($data['userId']);
                if($usersold){
                    $employeeId = $usersold['employee_id'];
                    $response['employeeId'] = $employeeId;
                    $response['status'] = 'sucsess';
                }
            }
        }
        echo json_encode(array('response' => $response));
    }
    
    public function searchlisting() {
        $conditions = [];
        if ($this->request->data['searchtxt'] != '0') {
            $searchword = $this->request->data['searchtxt'];
            //$conditions['OR']['last_name like']  =  '%'.$searchword.'%' ;
            $conditions['OR']['first_name'] = $searchword;
            $conditions['OR']['last_name'] = $searchword;
            $conditions['OR']['phone'] = $searchword;
            $conditions['OR']['email'] = $searchword;
            $conditions['OR']['UserRoles.role'] = $searchword;
            $conditions['OR']['siview_userid'] = $searchword;
            //echo 'yesss';die;
            $Users = $this->Users->find()->select(['id', 'first_name', 'last_name', 'phone', 'email', 'user_role_id', 'siview_userid', 'status'])->contain(['UserRoles' => function($q) {
                            return $q->select(['id', 'role']);
                        }])->where($conditions)->hydrate(false)->toArray();
                    //pr($Users);
                    //die;
                    $this->set('userlisting', $Users);
                }
            }

    public function smtpSetting() {
        if ($this->request->is("post")) {


            $data_array[] = array($this->request->data['username'], $this->request->data['password'], $this->request->data['host'], $this->request->data['port']);
            $csv = "Username,Password,Host,Port \n"; //Column headers  
            foreach ($data_array as $record) {
                $csv.= $record[0] . ',' . $record[1] . ',' . $record[2] . ',' . $record[3] . "\n"; //Append data to csv
            }

            $csv_handler = fopen('smtp.csv', 'w');
            fwrite($csv_handler, $csv);
            fclose($csv_handler);
            $this->Flash->success(__('The Smtp Setting has been saved.'));

            $this->redirect("/admin/users/smtp_setting");
        }
        $root = WWW_ROOT;
        if (file_exists(WWW_ROOT . 'smtp.csv')) {
            $rows = file('smtp.csv');
            $header = array_shift($rows); //get the header out
            $header = explode(",", $header);
            $final_array = array();
            foreach ($rows as $row) {
                $row = explode(",", $row);

                // $final_array[] = array($header[0] => $row[0], $header[1] => $row[1], $header[2] => $row[2]);
            }

            $this->set(compact("row"));
        }
            }
            
    public function authorizeCheck()
    {
        $user_access = Configure::read('user_manage_access');
        $userdetails = $this->request->session()->read('Auth.User');
        if (!in_array($userdetails['user_role_id'], $user_access)) {
         //   $this->redirect(['controller'=>'dashboard','action' => 'index']);
         $this->redirect(['controller'=>'NewsAnnouncements','action' => 'index']);
        }
    }

}