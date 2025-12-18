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
        'Custom'
    );

    public function initialize() {
        parent::initialize();
        $this->loadModel('UserRoles');
        $this->loadModel('Departments');
        $this->loadModel('BusinessUnits');
    }

    public function beforeFilter(Event $event) {
        parent::beforeFilter($event);
        $this->Auth->allow(['login', 'language', 'forgotPassword', 'forgotPasswordEmail', 'register', 'ajaxGetDepartments', 'confirmEmail', 'confirmLink', 'denyLink', 'modifyLink', 'ajaxGetModifyDepartments']);
        $user = $this->request->session()->read('Auth.User');
    }

    public function index() {
        $this->authorizeCheck();
        $get_role = $this->UserRoles->find()->select(['id', 'role'])->hydrate(false)->toArray();
        foreach ($get_role as $role) {
            $roleid[$role['id']] = $this->Custom->modify($role['role']);
        }
        $getstatus = array('0' => 'Active', '1' => 'Inactive');
        $users = $this->Auth->user();
        if (($users['user_role_id'] == 2) || ($users['user_role_id'] == 3) || ($users['user_role_id'] == 4)) {
            $condition = ['Users.status IN' => [0, 1], 'Users.business_unit' => $users['business_unit'], 'Users.created_by' => $users['id']];
        } else if ($users['user_role_id'] == 1) {
            $condition = ['Users.status IN' => [0, 1], 'Users.business_unit' => $users['business_unit'], 'Users.user_role_id NOT IN' => [1, 5]];
        } else if ($users['user_role_id'] == 5) {
            $condition = ['Users.status IN' => [0, 1]];
        }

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

        $users = $this->paginate($this->Users);
        $this->set(compact('users', 'roleid', 'search_firstname', 'search_lastname', 'search_phone', 'search_email', 'search_view_userid', 'searchstatus', 'searchrole', 'getstatus'));
        $this->set('_serialize', ['users']);
    }

    public function login() {
        $this->viewBuilder()->setLayout('login');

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
        if ($this->request->is('post')) {
            $password = $this->request->data['password'];
            $user = $this->Users->patchEntity($user, $this->request->getData());
            $buid = $this->request->data['business_unit'];
            $bu_name = $this->request->data['business_unit_name'];
            $department_name = $this->request->data['department_name'];
            $user->created_by = $userid;
            $add_user = $this->Users->save($user);
            /* $password = $user->password;
              $hasher = new DefaultPasswordHasher();
              $rpass = $hasher->hash($password); */

            if ($add_user) {
                if (!empty($add_user->id) && ($buid == 0)) {
                    $bu = $this->BusinessUnits->newEntity();
                    $bu_entry = $this->BusinessUnits->patchEntity($bu, $this->request->getData(), ['validate' => 'user']);
                    $bu_entry->name = $bu_name;
                    $bu_entry->created_by = $userid;
                    $bu_entry->status = 0;
                    $bu_save = $this->BusinessUnits->save($bu_entry);
                    if (!empty($bu_save->id) && ($department_name)) {
                        $busaveid = $bu_save->id;
                        $department = $this->Departments->newEntity();
                        $depart = $this->Departments->patchEntity($department, $this->request->getData(), ['validate' => 'user']);
                        $depart->name = $department_name;
                        $depart->business_unit_id = $bu_save->id;
                        $depart->created_by = $userid;
                        $depart->status = 0;
                        $depart_save = $this->Departments->save($depart);
                        $departid = $depart_save->id;
                    }
                    if ($departid) {
                        $users = $this->Users->get($add_user->id);
                        $users = $this->Users->patchEntity($users, $this->request->getData(), ['validate' => 'forgot']);
                        $users->business_unit = $busaveid;
                        $users->department = $departid;
                        $this->Users->save($users);
                    }
                }

                $login_url = Router::url(['controller' => 'users', 'action' => 'login'], TRUE);
                $username = $user->email;
                $template = 'account';
                $to = $user->email;
                $variables = array('login_url' => $login_url, 'username' => $username, 'password' => $password, 'site_url' => $site_url);
                $subject = Configure::read('admin.user_added_subject');
                $return = $this->Custom->sendEmail($template, $to, $variables, $subject);
                if($return == 1){
                $this->Flash->success(__(Configure::read('admin.user_added_success')));
                }
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__(Configure::read('admin.user_added_error')));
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
            $bu_abbr[0] = "Other";
            $approver_manager = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                            return $row['first_name'] . ' ' . $row['last_name'];
                        }])->where(['Users.status' => 0]);
        }
        if ($users['user_role_id'] == 1) {
            $bu_abbr = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['BusinessUnits.id' => $users['business_unit'], 'BusinessUnits.status' => 0]);
            $bu_abbr = $bu_abbr->toArray();
            $approver_manager = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                            return $row['first_name'] . ' ' . $row['last_name'];
                        }])->where(['Users.status' => 0, 'Users.business_unit' => $users['business_unit']]);
        }


        $department_array = array("" => "Please select");



        $this->set(compact('user', 'roles_Array', 'department_array', 'bu_abbr', 'approver_manager'));
        $this->set('_serialize', ['user']);
    }

    public function ajaxGetDepartments() {
        $id = ($_POST['id']) ? $_POST['id'] : null;
        $departments = $this->Departments->find('all')->where(['Departments.business_unit_id =' => 1]);
        $html = "";
        if ($id == 0) {
            $html .= '<input type="text" name="external_department" id="external_department"  class="form-control">';
        } else {
            $html = '<select name="department" class
             ="form-control department_id" id="department"><option value="">Please Select</option>';
            $departments = $this->Departments->find('all', ['conditions' => ['Departments.business_unit_id' => $id, 'Departments.status' => 0]]);
            foreach ($departments as $department) {
                $html .= '<option value="' . $department->id . '">' . $department->name . '</option>';
            }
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
        $userid = $this->Auth->user('id');
        if ($this->request->is(['patch', 'post', 'put'])) {
            $user = $this->Users->patchEntity($user, $this->request->getData(), ['validate' => 'forgot']);
            $user->modified_by = $userid;
            if ($this->Users->save($user)) {
                $this->Flash->success(__('The user profile has been updated.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The user profile could not be updated. Please, try again.'));
        }
        $this->set(compact('user'));
        $this->set('_serialize', ['user']);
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
            'contain' => ['UserRoles']
        ]);
        $userid = $this->Auth->user('id');
        if ($this->request->is(['patch', 'post', 'put'])) {
            $user = $this->Users->patchEntity($user, $this->request->getData(), ['validate' => 'update']);
            $user->modified_by = $userid;
            $buid = $this->request->data['business_unit'];
            if (!empty($user->id) && ($buid == 0)) {

                $bu_name = $this->request->data['business_unit_name'];
                $department_name = $this->request->data['department_name'];
                $bu = $this->BusinessUnits->newEntity();
                $bu_entry = $this->BusinessUnits->patchEntity($bu, $this->request->getData(), ['validate' => 'user']);
                $bu_entry->name = $bu_name;
                $bu_entry->created_by = $userid;
                $bu_entry->status = 0;
                $bu_save = $this->BusinessUnits->save($bu_entry);
                $busaveid = $bu_save->id;
                if (!empty($busaveid) && ($department_name)) {
                    $department = $this->Departments->newEntity();
                    $depart = $this->Departments->patchEntity($department, $this->request->getData(), ['validate' => 'user']);
                    $depart->name = $department_name;
                    $depart->business_unit_id = $bu_save->id;
                    $depart->created_by = $userid;
                    $depart->status = 0;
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


            if ($this->Users->save($user)) {
                $this->Flash->success(__(Configure::read('admin.user_edit_success')));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__(Configure::read('admin.user_edit_error')));
        }

        $users = $this->request->session()->read('Auth.User');
        $bu_abbr = array();

        if ($users['user_role_id'] == 5) {
            $bu_abbr = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['status' => 0]);
            $bu_abbr = $bu_abbr->toArray();
            $bu_abbr[0] = "Other";
        }
        if ($users['user_role_id'] == 1) {
            $bu_abbr = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['BusinessUnits.id' => $users['business_unit'], 'status' => 0]);
            $bu_abbr = $bu_abbr->toArray();
        }

        $departments = $this->Departments->find('all')->where(['Departments.business_unit_id' => $user['business_unit'], 'Departments.status =' => 0]);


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



        $approver_manager = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                        return $row['first_name'] . ' ' . $row['last_name'];
                    }])->where(['Users.status' => 0, 'Users.id !=' => $user->id, 'Users.business_unit' => $users['business_unit']]);

        $this->set(compact('user', 'userRoles', 'department_array', 'bu_abbr', 'approver_manager'));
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
        $this->request->allowMethod(['post', 'delete']);
        $user = $this->Users->get($id);
        $data['status'] = 2;
        $data['email'] = $user->email . "--" . $id;
        $users = $this->Users->patchEntity($user, $data, ['validate' => 'status']);
        if ($this->Users->save($users)) {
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
        if (!empty($token)) {
            $user = $this->Users->find('all')->where(['confirm_token' => $token])->hydrate(false)->toArray();
            if (!empty($user)) {
                if ($user[0]['status'] != 0) {
                    $userdata = $this->Users->get($user[0]['id']);

                    $select_bu = $this->BusinessUnits->find('all')->where(['id' => $user[0]['business_unit']])->first();
                    $select_depart = $this->Departments->find('all')->where(['id' => $user[0]['department']])->first();

                    if ($select_bu->status == 3 || $select_depart->status == 3) {
                        $select_bu->status = 0;
                        $select_depart->status = 0;
                        $bu = $this->BusinessUnits->patchEntity($select_bu, $this->request->data(), ['validate' => 'status']);
                        $dprt = $this->Departments->patchEntity($select_depart, $this->request->data(), ['validate' => 'status']);
                        $this->Departments->save($dprt);
                        $this->BusinessUnits->save($bu);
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
                } else {
                    $this->Flash->error(__('User already confirmed.'));
                    return $this->redirect(array('controller' => 'users', 'action' => 'login'));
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

    public function modifyLink($token = null) {
        $this->viewBuilder()->setLayout('confirm_email');
        $site_url = Configure::read('site_url');
        if (!empty($token)) {

            $user = $this->Users->find('all')->where(['confirm_token' => $token])->hydrate(false)->toArray();
            if (!empty($user)) {
                if ($user[0]['status'] != 0) {
                    $users = $this->Users->get($user[0]['id'], [
                        'contain' => ['UserRoles']
                    ]);
                    if ($this->request->is(['patch', 'post', 'put'])) {
                        $userdata = $this->Users->get($user[0]['id']);
                        $select_bu = $this->BusinessUnits->find('all')->where(['id' => $this->request->data['business_unit']])->first();
                        $select_depart = $this->Departments->find('all')->where(['id' => $this->request->data['department']])->first();
                        $buname = $select_bu->name;
                        $departname = $select_depart->name;
                        if ($select_bu->status == 3 || $select_depart->status == 3) {
                            $select_bu->status = 0;
                            $select_depart->status = 0;
                            $bu = $this->BusinessUnits->patchEntity($select_bu, $this->request->data(), ['validate' => 'status']);
                            $dprt = $this->Departments->patchEntity($select_depart, $this->request->data(), ['validate' => 'status']);
                            $this->Departments->save($dprt);
                            $this->BusinessUnits->save($bu);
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
                } else {
                    $this->Flash->error(__('User already confirmed.'));
                    return $this->redirect(array('controller' => 'users', 'action' => 'login'));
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

    public function denyLink($token = null) {
        $this->viewBuilder()->setLayout('confirm_email');
        $site_url = Configure::read('site_url');
        if (!empty($token)) {
            $user = $this->Users->find('all')->where(['confirm_token' => $token])->hydrate(false)->toArray();
            if (!empty($user)) {
                if ($user[0]['status'] != 0) {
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
                } else {
                    $this->Flash->error(__('User already confirmed.'));
                    return $this->redirect(array('controller' => 'users', 'action' => 'login'));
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
                if (!empty($this->request->getData())) {
                    $userdata = $this->Users->get($user[0]['id']);
                    $users = $this->Users->patchEntity($userdata, $this->request->data(), ['validate' => 'passgenerate']);
                    $users->register_token = NULL;
                    $randomString = $this->Custom->generateRandomString(50);
                    $users->confirm_token = $randomString;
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
                        $template = 'user_request';
                        $to = Configure::read('email.admin_email');
                        $variables = array('user_details' => $users, 'confirm_link' => $confirm_link, 'modify_link' => $modify_link, 'deny_link' => $deny_link, 'template_title' => $template_title, 'template_msg' => $template_message, 'site_url' => $site_url);
                        $subject = Configure::read('email.admin_confirmation_title');
                        if($users->status != 0){
                            $return = $this->Custom->sendEmail($template, $to, $variables, $subject);
                            if($return == 1){
                            $this->Flash->success(__(Configure::read('email.user_password_success')));
                            }
                        }
                        else
                        {
                            $this->Flash->success(__('Your account is approved by Administrator.'));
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

    public function register() {
        $this->viewBuilder()->setLayout('forgot_password');
        $site_url = Configure::read('site_url');
        $data = array();
        $busaveid = $departid = '';
        $randomString = $this->Custom->generateRandomString(50);
        $link = Router::url(['controller' => 'users', 'action' => 'confirmEmail'], TRUE) . '/' . $randomString;
        $user = $this->Users->newEntity();
        if ($this->request->is(['patch', 'post', 'put'])) {
            //pr($this->request->getData()); die;
            $addedemail = $this->request->getData('email');
            $record = $this->Users->find()->where(['email'=>$addedemail])->first();
            $buid = $this->request->data['business_unit'];
            $bu_name = $this->request->data['business_unit_name'];
            $department_name = $this->request->data['department_name'];
            if(!empty($record->id))
            {
                /**** Update Record For Same Email Existance ****/
                    
                    /*$user = $this->Users->get($record->id, [
                        'contain' => ['UserRoles']
                    ]);
                    $user = $this->Users->patchEntity($user, $this->request->getData(), ['validate' => 'update']);
                    if (!empty($user->id) && ($buid == 0)) {*/
                    if($buid == 0) {
                        $bu = $this->BusinessUnits->newEntity();
                        $bu_entry = $this->BusinessUnits->patchEntity($bu, $this->request->getData(), ['validate' => 'user']);
                        $bu_entry->name = $bu_name;
                        $bu_entry->status = 3;
                        $bu_save = $this->BusinessUnits->save($bu_entry);
                        $busaveid = $bu_save->id;
                        $this->request->data['business_unit'] = $busaveid;
                        if (!empty($busaveid) && ($department_name)) {
                            $department = $this->Departments->newEntity();
                            $depart = $this->Departments->patchEntity($department, $this->request->getData(), ['validate' => 'user']);
                            $depart->name = $department_name;
                            $depart->business_unit_id = $bu_save->id;
                            $depart->status = 3;
                            $depart_save = $this->Departments->save($depart);
                            $departid = $depart_save->id;
                            $this->request->data['department'] = $departid;
                        }
                    }
                    $arraydata = $this->request->data();
                    //$arraydata['user_role_id'] = 3;
                    $arraydata['register_token'] = $randomString;
                    $data['update_on_verified'] = json_encode($arraydata); 
                    $data['register_token'] = $randomString;
                    $usersold = $this->Users->get($record->id);
                    $user = $this->Users->patchEntity($usersold, $data, ['validate' => 'forgot']);
                    if ($this->Users->save($user)) {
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
                    /*
                    $usersold = $this->Users->get($user->id);
                    $user = $this->Users->patchEntity($usersold, $this->request->getData(), ['validate' => 'forgot']);
                    $user->status = 4;
                    $user->created_by = 0;
                    $user->user_role_id = 3;
                    $user->register_token = $randomString;
                    $users->business_unit = $busaveid;
                    $users->department = $departid;
                    pr($user); die;
                    if ($this->Users->save($user)) {  
                        $login_url = Router::url(['controller' => 'users', 'action' => 'login'], TRUE);
                        $username = $user->email;
                        $template = 'confirmation';
                        $to = $username;
                        $variables = array('confirm_url' => $link, 'site_url' => $site_url);
                        $subject = Configure::read('email.register_verification');
                        $return = $this->Custom->sendEmail($template, $to, $variables, $subject);
                        if($return == 1){
                        $this->Flash->success(__(Configure::read('email.register_success')));
                        }
                        return $this->redirect(['action' => 'index']);
                    }
                    $this->Flash->error(__(Configure::read('admin.user_edit_error')));
                    
                     */
                  /**** Update Record For Same Email Existance ****/
            }
            else
            {
                /**** New Record Added ****/
                $user = $this->Users->patchEntity($user, $this->request->getData());
                $user->status = 4;
                $user->created_by = 0;
                $user->user_role_id = 3;
                $user->register_token = $randomString;
                $add_user = $this->Users->save($user);
                if ($add_user) {
                    if (!empty($add_user->id) && ($buid == 0)) {
                        $bu = $this->BusinessUnits->newEntity();
                        $bu_entry = $this->BusinessUnits->patchEntity($bu, $this->request->getData(), ['validate' => 'user']);
                        $bu_entry->name = $bu_name;
                        $bu_entry->status = 3;
                        $bu_save = $this->BusinessUnits->save($bu_entry);
                        if (!empty($bu_save->id) && ($department_name)) {
                            $buids = $bu_save->id;
                            $department = $this->Departments->newEntity();
                            $depart = $this->Departments->patchEntity($department, $this->request->getData(), ['validate' => 'user']);
                            $depart->name = $department_name;
                            $depart->business_unit_id = $bu_save->id;
                            $depart->status = 3;
                            $depart_save = $this->Departments->save($depart);
                            $departid = $depart_save->id;

                            $users = $this->Users->get($add_user->id);
                            $users = $this->Users->patchEntity($users, $this->request->getData(), ['validate' => 'forgot']);
                            $users->business_unit = $buids;
                            $users->department = $departid;
                            $this->Users->save($users);
                        }
                    }

                    $login_url = Router::url(['controller' => 'users', 'action' => 'login'], TRUE);
                    $username = $user->email;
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
        
        
        $users = $this->request->session()->read('Auth.User');
        $bu_abbr = array();

        $bu_abbr = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['BusinessUnits.status' => 0]);

        $bu_abbr = $bu_abbr->toArray();
        $bu_abbr[0] = "Other";

        $department_array = array("" => "Please select");
        $approver_manager = $this->Users->find('list', ['keyField' => 'id', 'valueField' => 'first_name'])->where(['Users.status' => 0]);

        $this->set(compact('user', 'department_array', 'bu_abbr', 'approver_manager'));
        $this->set('_serialize', ['user']);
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
               $this->redirect(['controller'=>'dashboard','action' => 'index']);
               //$this->redirect(['controller'=>'home','action' => 'index']);
            }
        }

        }
        