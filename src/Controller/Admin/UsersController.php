<?php

namespace App\Controller\Admin;

use App\Controller\AppController;
use Cake\Auth\DefaultPasswordHasher;
use Cake\Controller\Component\AuthComponent;
use Cake\Core\Configure;
use Cake\Event\Event;
use Cake\I18n\Time;
use Cake\Mailer\Email;
use Cake\ORM\TableRegistry;
use Cake\Routing\Router;
use Cake\Datasource\ConnectionManager;

// use PHPExcel;
// use PHPExcel_Writer_Excel2007;
// use PHPExcel_Worksheet_Drawing;
// use PHPExcel_Worksheet_PageSetup;
// use PHPExcel_Chart_DataSeries;

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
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
                //'controller' => 'dashboard', // uncomment for live
                'controller' => 'home', // for test server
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
        $browser =  $this->Custom->getUserBrowser();
        if($browser == "Internet Explorer"){
        //if($browser == "Internet Explorer" || $browser == "Chrome" || $browser == "Firefox"){ // for testing

            $this->redirect(['controller'=> "Home",'action' => 'alert']);
        }
        parent::beforeFilter($event);
        $this->Auth->allow(['validateUser', 'sos','newUserRecord','updateUserRecord','addDepartment','addOrganization','login', 'language', 'forgotPassword', 'forgotPasswordEmail', 'register', 'ajaxGetDepartments', 'confirmEmail', 'confirmLink', 'denyLink', 'modifyLink', 'ajaxGetModifyDepartments','testssodirect','temp','saveResponseData']);
        $user = $this->request->session()->read('Auth.User');
    }

    public function index() {
        //$this->authorizeCheck();  // move to common trait
        $this->authCheckManual('user_manage_access');
        $get_role = $this->UserRoles->find()->select(['id', 'role'])->order(['role' => 'asc'])->hydrate(false)->toArray();
        foreach ($get_role as $role) {
            $roleid[$role['id']] = $this->Custom->modify($role['role']);
        }
        asort($roleid);
        //$getstatus = array('0' => 'Active', '1' => 'Inactive','4' => 'Unconfirmed');
        $getstatus = array('0' => 'Active', '1' => 'Inactive');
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
            if($searchstatus == 1)
            {
                $condition['Users.status IN'] = [1,4];
            }
            else {
                $condition['Users.status'] = $searchstatus;
            }
        }
        if ($this->request->query('role')) {
            $searchrole = $this->request->query('role');
            //print_r($searchrole); die();
            //$condition['UserRoles.id'] = $searchrole;
            $historyTable = '(SELECT * FROM roleusers AS rolesss WHERE role_id = '.$searchrole.' )';
        }else{
            $historyTable = '(SELECT * FROM roleusers AS rolesss)';
        }
        
        $users = $this->Users->find('all')->contain(['UserRoles','Roleusers.UserRoles'])->join([
                    'rolesss' => [
                        'table' => $historyTable,
                        'type' => 'INNER',
                        'conditions' => 'rolesss.user_id = Users.id',                    
                    ]
                ])->where($condition)->order(['Users.first_name' => 'ASC'])->distinct('Users.id');

        $this->paginate = [
            'maxLimit' => Configure::read('listing_rows'),
            'limit' => Configure::read('listing_rows'),
        ];
        $this->loadModel('UserHistory');
        $history_data = $this->UserHistory->find('list',['keyField' => 'id','valueField'=>'user_id'])->select('user_id')->hydrate(false)->toArray();
        
        $user_history = array();
        if(!empty($history_data)){
            $valsCount = array_count_values($history_data);
            $user_history = array_unique($history_data);
        }
        
        $users = $this->paginate($users);

        $this->set(compact('user_history','valsCount','users', 'roleid', 'search_firstname', 'search_lastname', 'search_phone', 'search_email', 'search_view_userid', 'searchstatus', 'searchrole', 'getstatus'));
        $this->set('_serialize', ['users']);
    }

    public function userExportNew(){
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);

        $user = $this->Auth->user();
        $user_role_id = $user['user_role_id'];
        $access = Configure::read('export_menu_access');
        
        if (in_array($user_role_id, $access)) {
            $condition['Users.status IN'] = array(0,1,4);
            $allusers = $this->Users->find()->contain(['UsersLeft' => function($q) {
                            return $q->where(['UsersLeft.status' => 0]);},'UserRoles','BusinessUnits','Departments'])->where($condition)->order(['Users.id'=> 'ASC'])->hydrate(false)->toArray();
            //pr($allusers);
            //die();
            /* To export Excel */
        $excel2 = new Spreadsheet();
        $excel2->getActiveSheet()->getStyle("A1:L1")->getFont()->setBold(true);

        foreach(range('A','L') as $columnID) {
            $excel2->getActiveSheet()->getColumnDimension($columnID)
                ->setAutoSize(true);
        }

        $worksheet = $excel2->setActiveSheetIndex(0);

        $header = ['ID','First Name','Last Name','Extension Phone Number','Email','User Role','SI View UserId','status','Organization','Select Department','Employee ID','Approver Manager'];

        $l = sizeof($header);
        $k = 0;
        for ($i = 1; $i <= $l; $i++) {
            $worksheet->setCellValueByColumnAndRow($i, 1, $header[$k]);
            $k++;
        }


        $i = 0;
        $j = 0;

        foreach ($allusers as $k => $v) { 

            $worksheet->setCellValueByColumnAndRow($j + 1, ($i + 2), $v['id']);
            $worksheet->setCellValueByColumnAndRow($j + 2, ($i + 2), $v['first_name']);
            $worksheet->setCellValueByColumnAndRow($j + 3, ($i + 2), $v['last_name']);
            $worksheet->setCellValueByColumnAndRow($j + 4, ($i + 2), $v['phone']);
            $worksheet->setCellValueByColumnAndRow($j + 5, ($i + 2), $v['email']);
            $worksheet->setCellValueByColumnAndRow($j + 6, ($i + 2), str_replace("_", " ", $v['user_role']['role']));
            $worksheet->setCellValueByColumnAndRow($j + 7, ($i + 2), $v['siview_userid']);
            $userStatus = (($user['status'] == 0) ? "Active" : (($user['status'] == 1) ? "Inactive" : "Unconfirmed"));
            $worksheet->setCellValueByColumnAndRow($j + 8, ($i + 2), $userStatus);
            $worksheet->setCellValueByColumnAndRow($j + 9, ($i + 2), $v['Departments']['name']);
            $worksheet->setCellValueByColumnAndRow($j + 10, ($i + 2), $v['BusinessUnits']['name']);
            $worksheet->setCellValueByColumnAndRow($j + 11, ($i + 2), $v['employee_id']);
            $worksheet->setCellValueByColumnAndRow($j + 12, ($i + 2), $v['Managers']['first_name'].''.$v['Managers']['last_name']);
            $i++;
        }

        $objWriter = IOFactory::createWriter($excel2, 'Xlsx');

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="UsersExcel.xlsx"');
        header('Cache-Control: max-age=0');

        $objWriter->save('php://output');

        exit;
        }else{
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(['action' => 'index']);
        }
        $this->set(compact('allusers'));
        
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
    
    public function testssodirect(){
        
//        $opts = array(
//        'http'=>array(
//          'method'=>"GET",
//          'header'=>"Accept-language: en\r\n" .
//                    "Cookie: foo=bar\r\n"
//        )
//      );
//
//      $context = stream_context_create($opts);
//
//      /* Sends an http request to www.example.com
//         with additional headers shown above */
//      $fp = fopen('http://tehisgws2.us.tel.com/ActiveDirectory/userdetailbykey.ashx?filter=userPrincipalName&value=david.rosenthal@us.tel.com', 'r', false, $context);
//      $result = fpassthru($fp);
//      echo $result.'response';
//      if($result){
//          echo "result";
//          print_r($result);
//      }
//      fclose($fp);
//      exit;
        
        
//        $headers = [
//            "Access-Control-Allow-Origin: *",
//            "Access-Control-Allow-Methods: GET, POST, PATCH, PUT, DELETE, OPTIONS",
//            "Access-Control-Allow-Headers: Origin, Content-Type, X-Auth-Token",
//            //"Access-Control-Allow-Credentials: true",
//            "Content-Type: application/json; charset=utf-8",
//            "Cache-Control: public,max-age=3600"
//        ];
//        
//        $url = 'http://tehisgws2.us.tel.com/ActiveDirectory/userdetailbykey.ashx?filter=userPrincipalName&value=david.rosenthal@us.tel.com';
//        $chs = curl_init(); 
//        curl_setopt($chs,CURLOPT_URL, $url);
//        curl_setopt($chs, CURLOPT_SSL_VERIFYPEER, false);
//        curl_setopt($chs,CURLOPT_RETURNTRANSFER, true);
//        //curl_setopt($chs, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));
//        curl_setopt($chs, CURLOPT_HTTPHEADER, $headers);
//        
//        $output = curl_exec($chs);
//        $json = json_decode($output, true); 
//        curl_close($chs);
//        if($output){
//            echo "result";
//            echo $output;
//            echo $json;
//            //print_r($output);
//            //print_r($json);
//            exit;
//            //return $output;
//        }
//        echo "no result";
//        exit;
            $options = array(
                CURLOPT_RETURNTRANSFER => true,   // return web page
                CURLOPT_HEADER         => false,  // don't return headers
                CURLOPT_FOLLOWLOCATION => true,   // follow redirects
                CURLOPT_MAXREDIRS      => 10,     // stop after 10 redirects
                CURLOPT_ENCODING       => "",     // handle compressed
                CURLOPT_USERAGENT      => "test", // name of client
                CURLOPT_AUTOREFERER    => true,   // set referrer on redirect
                CURLOPT_CONNECTTIMEOUT => 120,    // time-out on connect
                CURLOPT_TIMEOUT        => 120,    // time-out on response
                CURLOPT_HTTPHEADER => array("Content-Type: application/json",'Authorization: Basic '. base64_encode("atul.x.vashistat@us.tel.com:1234@Atul")),
                CURLOPT_SSLVERSION => 6,
                CURLOPT_SSL_VERIFYHOST => false,
                CURLOPT_SSL_VERIFYPEER => false,
                //CURLOPT_USERPWD => "200475:1234@Atul",
            );
            //curl_setopt($ch, CURLOPT_USERPWD, "myusername:mypassword");

            $url = 'http://tehisgws2.us.tel.com/ActiveDirectory/userdetailbykey.ashx?filter=userPrincipalName&value=david.rosenthal@us.tel.com';
            $ch = curl_init($url);
            curl_setopt_array($ch, $options);

            $content  = curl_exec($ch);

            if (curl_error($ch)) {
                $statusCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                $err = curl_error($ch);
                print_r('Error: ' . $err . ' Status: ' . $statusCode);
                // Add error
                $this->error = $err;
            }
            if($content){
                $info = curl_getinfo($ch);
                $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                echo 'HTTP code: ' . $httpcode;
                echo 'Took ', $info['total_time'], ' seconds to send a request to ', $info['url'], "\n";
                //var_dump($content);
                echo "result";
                $resArr = json_decode($content);
                echo "<pre>"; print_r($resArr); echo "</pre>";
                exit;
            }
            curl_close($ch);
            
            echo "no result";
            exit;
        
    }
    
    function validateUser(){
        $url = $this->Auth->redirectUrl();
        $referelurl = $this->referer();
        /* Validate SSO Cookie */
        $flag = "yes";
//        $userId = $this->Cookie->read('sso_validate1');  
        $userId = "";        
        $this->loadModel('DepartmentMerge');
        if((isset($userId) && !empty($userId))) {
            $getdepartments = $this->DepartmentMerge->find()->where(['DepartmentMerge.user_id' => $userId,'DepartmentMerge.status' => '0'])->order(['created' => 'desc'])->hydrate(false)->first();
            if(empty($getdepartments))
            {
                $user = $this->Users->get($userId);
                if ($user->status != 0) {
                    $this->Flash->error(__(Configure::read('email.account_not_activate')) );
                    return $this->redirect(['prefix' => 'admin','controller'=>'users','action' => 'login']);
                    
                }
                else {
                    $this->Auth->setUser($user);
                    $user_permission = $this->Custom->get_user_permission();
                    $session = $this->request->session();
                    $session->write('user_permission', $user_permission);
                    $session->write('user_main_role_id', $user->user_role_id);
                    if($referelurl != '/'){
                        //$this->Flash->error(__('here1') );
                        return $this->redirect($referelurl);
                    }else{
                        //$this->Flash->error(__('here2') );
                        $url = $this->get_redirect_url($userId);
                        return $this->redirect($url);
                    }
                    
                    
                    $flag = "no";
                }
            }

        }
        /* Validate SSO Cookie */

        $this->validate = 1;

        $this->viewBuilder()->setLayout('validateuser');

        if ($this->request->is('post')) {
            $postData = $this->request->getData();
            $this->loadModel('Users');
            if(!isset($postData['phone']) || $postData['phone']==''){
                $postData['phone'] = 9999999999;
            }
            if(!isset($postData['manager-phone']) || $postData['manager-phone']==''){
                $postData['manager-phone'] = 9999999999;
            }
        //    $postData['phone'] = 9999999999;
        //    $postData['manager-phone'] = 9999999999;
            /* Validate Manager */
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
            

            
            
            /* Validate Manager */
            
            
            
            $redirecturl = '';
            if(isset($postData['redirect']) && !empty($postData['redirect'])){
                $redirecturl = $postData['redirect'];
            }            
            
            if(!empty($postData['email'])){
                $checkmethod = Configure::read('active_dir_check_empid');
                //code commented by gurpreet, as now user will check with empid not email.    
                if($checkmethod == 1){
                    $user = $this->Users->find()
                        ->where([
                            'email' => $postData['email']
                        ])->first();
                
                }else{
                    $user = $this->Users->find()
                        ->where([
                            'employee_id' => $postData['employee_id'],
                            'status' => 0
                    ])->order(['Users.id' => 'desc'])->first();
                    
                    if(empty($user)){
                        $user = $this->Users->find()
                        ->where([
                            'email' => $postData['email'],
                        ])->order(['Users.id' => 'desc'])->first();
                    }

                }       

                if ($user) {
                    if ($user['status'] != 0) {
                        $this->Flash->error(__(Configure::read('email.account_not_activate')) );
                        
                    }

                    //$user = $this->updateUserSso($postData, $user['id']);
                    $ad = Configure::read('CAN_CHANGE_ACTIVE_DIRECTORY');
                       if ($ad == 0) {
                            if($user['can_change_active_directory'] == 0){
                                $postData['approver_manager'] = $user['approver_manager'];   
                            }
                        }
                    
                    if(Configure::read('orgnization_active_directory') == 0) {
                        $prev_date = $user->org_changed_manually_date;
                        if ($user->org_changed_manually == 1 && !empty($prev_date)) {
                            $diff = (new Time($prev_date))->diff(new Time())->days;


                            if ($diff >= 30) {
                                // $user = $this->updateUserSso($postData, $user['id']);
                            } else {
                                $getbu_name = $this->BusinessUnits->get($user['business_unit']);
                                $getDep_name = $this->Departments->get($user['department']);
                                $postData['org'] = $getbu_name['name'];
                                $postData['department'] = $getDep_name['name'];
                            }
                        } else {
                            // $user = $this->updateUserSso($postData, $user['id']);
                        }
                    }

                   /* Super admin n Admin user update the approver_manager Code Start */

                   // Get the changed manually date from user table

                   
                    $prev_date = $user->changed_manually_date;

                    if($user->changed_manually == 1 && !empty($prev_date)){


                    // Calculate the number of days between the changed manually date and today's date
                    $diff = (new Time($prev_date))->diff(new Time())->days;

                    // Check if 30 days have passed since the changed manually date
                    if ($diff >= 30) {

                        // echo "30 days have passed since the changed manually date !";

                        // $user = $this->updateUserSso($postData, $user['id']);

                        
                    } else {

                        // echo "Less than 30 days have passed since the changed manually date date.";


                        // user is not authorised to update the approver_manager


                        unset($postData['approver_manager']);


                    //    $user = $this->updateUserSso($postData, $user['id']);


                    }


                    }else{

                        // $user = $this->updateUserSso($postData, $user['id']);

                    }



                    /* Super admin n Admin user update the approver_manager Code End */

                $user = $this->updateUserSso($postData, $user['id']);

                   
                } else {
                    $user = $this->createUserSso($postData);
                    
                }

                $this->saveSsodata($user->id, $postData['resp'], $postData['manager-resp']);

                $this->Cookie->configKey('sso_validate1', [
                    'expires' => time()+ (60*60*24*30)
                ]);
                if($flag == "yes")
                {
                    $this->DepartmentMerge->updateAll(
                        ['status' => 1],
                        ['user_id' => $user->id, 'status' => 0]
                    );
                    // $depts = $this->DepartmentMerge->find()->where()->hydrate(false)->toArray();
                    // if(!empty($depts))
                    // {
                    //     foreach($depts as $dep)
                    //     {
                    //     $department = $this->DepartmentMerge->get($dep['id']);
                    //     $dept['status'] = 1;
                    //     $departments = $this->DepartmentMerge->patchEntity($department, $dept);
                    //     $last_department = $this->DepartmentMerge->save($departments);  
                    //     }
                    // } 
                   
                }
                $this->Cookie->write('sso_validate1', $user['id']);
                $custom_logins = Configure::read('custom_logins');
                /* // comment for live
                if(in_array($user['email'],$custom_logins)){
                    //$this->loadModel('BusinessUnits');
                    $businessunitsget = $this->BusinessUnits->find()->where(['abbreviated_name' => 'imec'])->first();
                    $departmentsget = $this->Departments->find()->where(['abbreviated_name' => 'imecdepartment'])->first();
                    if($businessunitsget){
                        $departmentsget = $this->Departments->find()->where(['abbreviated_name' => 'imecdepartment'])->first();
                        if($departmentsget){
                            $users = $this->Users->get($user['id']);
                            $updateData['business_unit'] = $businessunitsget['id'];
                            $updateData['department'] = $departmentsget['id'];
                            $users = $this->Users->patchEntity($users, $updateData,['validate'=>'forgot']);
                            $this->Users->save($users);
                            $user = $this->Users->find()->where(['id' => $users->id])->first();
                        }
                    }
                } */
                $this->Auth->setUser($user);
                $user_permission = $this->Custom->get_user_permission();
                $session = $this->request->session();
                $session->write('user_permission', $user_permission);
                $session->write('user_main_role_id', $user->user_role_id);
                $session->write('redirect_url', $redirecturl);
                // $this->remeberMe($user['id']);
                if($redirecturl){
                    //$this->Session->delete('Flash');
                    //$this->Flash->error(__('here3') );
                    return $this->redirect($redirecturl); 
                }else{
                    //$this->Flash->error(__('here4') );
                    $url = $this->get_redirect_url($user['id'],$user->user_role_id);
                    return $this->redirect($url); 
                }
                
            }
            return $this->redirect(['prefix' => 'admin','controller'=>'users','action' => 'login']);
        }
    }
    
    function validateUserbk(){
        $url = $this->Auth->redirectUrl();
        /** Validate SSO Cookie */
        $flag = "yes";
        $userId = $this->Cookie->read('sso_validate1');        
        $this->loadModel('DepartmentMerge');
        if((isset($userId) && !empty($userId))) {
          $getdepartments = $this->DepartmentMerge->find()->where(['DepartmentMerge.user_id' => $userId,'DepartmentMerge.status' => '0'])->order(['created' => 'desc'])->hydrate(false)->first();
            if(empty($getdepartments))
            {
                $user = $this->Users->get($userId);
                if ($user->status != 0) {
                    $this->Flash->error(__(Configure::read('email.account_not_activate')) );
                    return $this->redirect(['prefix' => 'admin','controller'=>'users','action' => 'login']);
                    
                }
                else {
                    $this->Auth->setUser($user);
                    $user_permission = $this->Custom->get_user_permission();
                    $session = $this->request->session();
                    $session->write('user_permission', $user_permission);
                    $session->write('user_main_role_id', $user->user_role_id);
                    $url = $this->get_redirect_url($userId);
                    return $this->redirect($url);
                    $flag = "no";
                }
            }

        }
        /** Validate SSO Cookie */

        $this->validate = 1;

        $this->viewBuilder()->setLayout('validateuser');

        if ($this->request->is('post')) {
            $postData = $this->request->getData();
            $this->loadModel('Users');
            if(!isset($postData['phone']) || $postData['phone']==''){
                $postData['phone'] = 9999999999;
            }
            if(!isset($postData['manager-phone']) || $postData['manager-phone']==''){
                $postData['manager-phone'] = 9999999999;
            }
        //    $postData['phone'] = 9999999999;
        //    $postData['manager-phone'] = 9999999999;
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

                $this->Cookie->configKey('sso_validate1', [
                    'expires' => time()+ (60*60*24*30)
                ]);
                if($flag == "yes")
                {
                    $this->DepartmentMerge->updateAll(
                        ['status' => 1],
                        ['user_id' => $user->id, 'status' => 0]
                    );
                    // $depts = $this->DepartmentMerge->find()->where()->hydrate(false)->toArray();
                    // if(!empty($depts))
                    // {
                    //     foreach($depts as $dep)
                    //     {
                    //     $department = $this->DepartmentMerge->get($dep['id']);
                    //     $dept['status'] = 1;
                    //     $departments = $this->DepartmentMerge->patchEntity($department, $dept);
                    //     $last_department = $this->DepartmentMerge->save($departments);  
                    //     }
                    // } 
                   
                }
                $this->Cookie->write('sso_validate1', $user['id']);
                $this->Auth->setUser($user);
                $user_permission = $this->Custom->get_user_permission();
                $session = $this->request->session();
                $session->write('user_permission', $user_permission);
                $session->write('user_main_role_id', $user->user_role_id);
                // $this->remeberMe($user['id']);
                $url = $this->get_redirect_url($user['id']);
                return $this->redirect($url);
            }
            return $this->redirect(['prefix' => 'admin','controller'=>'users','action' => 'login']);
        }
    }

    function addUser($param = null){
        if ($this->request->is('post')) {
            $postData = $this->request->getData();
            $this->loadModel('Users');

            /** Validate Manager */
            $managerData = $postData['manager'];
            $managerEmpId = "";
            if($managerData){
                $managerDataArray = explode(',',$managerData);
                if(isset($managerDataArray) && !empty($managerDataArray)){
                    foreach($managerDataArray as $key=>$value){
                        if(strpos($value, 'CN=') !== false){
                            $managerEmpId = str_replace("CN=", '', $value);
                        }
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
                    $approvalManager = $this->savemanager($postData,$param);
                }
                
               
                $approvalManagerId = $approvalManager->id;
            }

            $postData['approver_manager'] = $approvalManagerId;
            
            /** Validate Manager */
            

            if(isset($postData['redirect']) && !empty($postData['redirect'])){
                $url = $postData['redirect'];
            }
           
            if(!empty($postData['email'])){
                $checkmethod = Configure::read('active_dir_check_empid');
                //code commented by gurpreet, as now user will check with empid not email.    
                if($checkmethod == 1){
                    $user = $this->Users->find()
                        ->where([
                            'email' => $postData['email']
                        ])->first();
                
                }else{
                    $user = $this->Users->find()
                        ->where([
                            'employee_id' => $postData['employee_id'],
                            'status' => 0
                    ])->order(['Users.id' => 'desc'])->first();
                }       
                if ($user) {
                    if ($user['status'] != 0) {
                        $this->Flash->error(__(Configure::read('email.account_not_activate')) );
                        
                    }
                    $user = $this->updateUserSso($postData, $user['id']);
                } else {
                    $user = $this->createUserSso($postData,$param);
                    
                }

                $this->saveSsodata($user->id, $postData['resp'], $postData['manager-resp']);

                echo json_encode(true);
                exit;
            }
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

    public function saveResponseData(){
       // echo $cc; die();
        $host_name = Router::url('',true); 
        $this->loadModel('ResponseData');
        $data = $_POST['data'];
        $site = $_POST['site'];
        $location = '';
        if(isset($_POST['location'])){
            $location = $_POST['location'];
        }
        //print_r($data); exit;
        $ADR = $this->ResponseData->newEntity();
        //$adrArray['user_id'] = $userId;
        // $adrArray['site'] = $site.'---'.$host_name;
        $adrArray['site'] = $site.'---'.$location;
        $adrArray['data'] = json_encode($data);
        $adrArray['created_at'] = date('Y-m-d H:i:s');

        $patched = $this->ResponseData->patchEntity($ADR, $adrArray);
        $this->ResponseData->save($patched);
        echo "success"; die();
    }
    
    private function createUserSso($ssoData,$param =null) {
        $busaveid = "";
        $departid = "";

        $bu_name = $ssoData['org'];
        $department_name = $ssoData['department'];
        //$siteid = $ssoData['siteid'];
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
                //$data = array("name" => $bu_name,"abbreviated_name" => $bu_name,"status" => 3,'site_id' => $siteid);
                $busaveid = $this->addOrganization($data);
            }
       
        /** Business Unit Id By Company name */

        $ssoData['business_unit'] = $busaveid;
        //$ssoData['phone'] = 9999999999; //DEFAULT NO.
        $ssoData['sso_user'] = 1; //AUTO CREATED BY SSO DATA
        $ssoData['status'] = 0; //ACTIVE
        $ssoData['created_by'] = 0; // NEW USER
        $ssoData['user_role_id'] = ($param !== null)?13:3; //internal_registrant
        $ssoData['register_token'] = $this->Custom->generateRandomString(50);
        $add_user = $this->newUserRecord($ssoData);
        if ($add_user) {
            $this->saveRoleUser($add_user,$param);
            /** Department Id By Department name */
            
            $deptData = $this->Departments->find()->select([
                'id','abbreviated_name'
            ])->where([
                // 'name LIKE' => '%'.$department_name.'%',
                'name' => $department_name,
                'business_unit_id' => $busaveid,
                'status IN' => [0, 3]
            ])->first();

            if(isset($deptData['id'])){
                $departid = $deptData['id'];
                $department_name = $deptData['abbreviated_name'];
            }

            if (empty($departid)) {
                $data = array("name" => $department_name,"abbreviated_name" => $department_name,"business_unit_id" => $busaveid,"successor_flag" => $bu_name."-".$department_name,"status" => 0);
                $departid = $this->addDepartment($data); // Add a Department as Suggestion
            }   
            
            /** Department Id By Department name */

            /** Update Users */
            $users = $this->Users->get($add_user->id);
            $updateData['department'] = $departid;
            $users = $this->Users->patchEntity($users, $updateData,['validate'=>'forgot']);
            $users = $this->Users->save($users);
            /** Update Users */
            
            $this->loadModel('Roleusers');
            $useremail = $this->Roleusers->find()->select(['email' => 'Users.email'])->contain(['Users'])->where(['role_id IN' => [1,5],'Users.status' => 0])->hydrate(false)->toArray();
            if (!empty($useremail)) {
                $useremail = array_column($useremail, 'email');
                foreach ($useremail as $email) {
                    $emails_arr[] = $email;
                }
            }

            $emails_arr = array_unique($emails_arr);
            $mails = array();
            if (!empty($emails_arr)) {
                foreach ($emails_arr as $arrs) {
                    if (filter_var($arrs, FILTER_VALIDATE_EMAIL)) {
                        $mails[] = $arrs;
                    }
                }
            }            
            /** //All Admin and Accountant */
            $site_url = Configure::read('site_url');
            $site_url = $site_url.'admin/users/edit/'.$users->id;
            $template = 'new_user';
            $to = $mails;
            $cc = [];
            $variables = array('user_name' => ucfirst($users->first_name . ' ' . $users->last_name) ,'user_email' => $users->email,'site_url' => $site_url,'dept' => $department_name, 'org' =>  $bu_name,'template_title' => "New User Registered");
            $subject = Configure::read('email.new_user');
            $result = $this->Custom->sendEmail($template, $to, $variables, $subject);

            $modelArray = array('Roleusers');
            $historyData = $this->History->fetchHistoryData('Users',$add_user->id,'id',$modelArray);
            if($historyData){
                $this->History->saveHistoryDatas($add_user->id,$historyData,'UserHistory','user_id','roleusers','','','RoleusersHistory');                 
            }

            $user = $this->Users->find()
                ->where([
                    'id' => $add_user->id
                ])->first();

            return $user;
        }
        $this->Flash->error(__(Configure::read('email.register_error')));
    }
    
    private function savemanager($ssoData,$param = null) {
        /** find manager by email */

        $user = $this->Users->find()
            ->where([
                'email' => $ssoData['manager-email']
            ])->first();

        if(isset($user->id) && !empty($user->id)){
            return $this->updateManagerSso($ssoData, $user->id);
        }        


        $busaveid = "";
        $departid = "";
        $bu_name = $ssoData['manager-org'];
        $department_name = $ssoData['manager-department'];
        //$siteid = $ssoData['siteid'];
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
            //$data = array("name" => $bu_name,"abbreviated_name" => $bu_name,"status" => 3,'site_id' => $siteid);
            $busaveid = $this->addOrganization($data);
        }
        
        /** Business Unit Id By Company name */        
        $ssoData1['first_name'] = $ssoData['manager-first-name'];
        $ssoData1['last_name'] = $ssoData['manager-last-name'];
        $ssoData1['email'] = $ssoData['manager-email'];
        $ssoData1['employee_id'] = $ssoData['manager-employee-id'];
        
        $ssoData1['business_unit'] = $busaveid;
        $ssoData1['phone'] = $ssoData['manager-phone']; // 9999999999; //DEFAULT NO.
        $ssoData1['dept_code'] = $ssoData['manager-dept_code'];  //comment for live
        $ssoData1['sso_user'] = 1; //AUTO CREATED BY SSO DATA
        $ssoData1['status'] = 0; //ACTIVE
        $ssoData1['created_by'] = 0; // NEW USER
        $ssoData1['user_role_id'] = ($param !== null)?13:3; //internal_registrant
        $ssoData1['approver_manager'] = 0; //
        $ssoData1['register_token'] = $this->Custom->generateRandomString(50);
        
        $add_user = $this->newUserRecord($ssoData1);
        
        if ($add_user) {
            $this->saveRoleUser($add_user,$param);
            /** Department Id By Department name */
            
            $deptData = $this->Departments->find()->select([
                'id','abbreviated_name'
            ])->where([
                // 'name LIKE' => '%'.$department_name.'%',
                'name' => $department_name,
                'business_unit_id' => $busaveid,
                'status IN' => [0, 3]
            ])->first();

            if(isset($deptData['id'])){
                $departid = $deptData['id'];
                $department_name = $deptData['abbreviated_name'];
            }

            if (empty($departid)) {
                $data = array("name" => $department_name,"abbreviated_name" => $department_name,"business_unit_id" => $busaveid,"successor_flag" => $bu_name."-".$department_name,"status" => 0);
                $departid = $this->addDepartment($data); // Add a Department as Suggestion
            }   
            /** Department Id By Department name */

            /** Update Users */
            $users = $this->Users->get($add_user->id);
            $updateData['department'] = $departid;
            $users = $this->Users->patchEntity($users, $updateData,['validate'=>'forgot']);
            $users = $this->Users->save($users);            

            $this->loadModel('Roleusers');
            $useremail = $this->Roleusers->find()->select(['email' => 'Users.email'])->contain(['Users'])->where(['role_id IN' => [1,5],'Users.status' => 0])->hydrate(false)->toArray();
            if (!empty($useremail)) {
                $useremail = array_column($useremail, 'email');
                foreach ($useremail as $email) {
                    $emails_arr[] = $email;
                }
            }

            $emails_arr = array_unique($emails_arr);
            $mails = array();
            if (!empty($emails_arr)) {
                foreach ($emails_arr as $arrs) {
                    if (filter_var($arrs, FILTER_VALIDATE_EMAIL)) {
                        $mails[] = $arrs;
                    }
                }
            }            
            /** //All Admin and Accountant */
            $site_url = Configure::read('site_url');
            $site_url = $site_url.'admin/users/edit/'.$users->id;
            $template = 'new_user';
            $to = $mails;
            $cc = [];
            $variables = array('user_name' => ucfirst($users->first_name . ' ' . $users->last_name) ,'user_email' => $users->email,'site_url' => $site_url,'dept' => $department_name, 'org' =>  $bu_name,'template_title' => "New User Registered");
            $subject = Configure::read('email.new_user');
            $result = $this->Custom->sendEmail($template, $to, $variables, $subject);

            /** Update Users */

            $modelArray = array('Roleusers');
            $historyData = $this->History->fetchHistoryData('Users',$add_user->id,'id',$modelArray);
            if($historyData){
                $this->History->saveHistoryDatas($add_user->id,$historyData,'UserHistory','user_id','roleusers','','','RoleusersHistory');                      
            }

            $user = $this->Users->find()
                ->where([
                    'id' => $add_user->id
                ])->first();
            return $user;
        }
        $this->Flash->error(__(Configure::read('email.register_error')));
    }

    private function updateManagerSso($ssoData, $userId){
        $busaveid = "";
        $departid = "";

        $bu_name = $ssoData['manager-org'];
        $department_name = $ssoData['manager-department'];
        //$siteid = $ssoData['siteid'];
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
                //$data = array("name" => $bu_name,"abbreviated_name" => $bu_name,"status" => 3,'site_id' => $siteid);
                $busaveid = $this->addOrganization($data);
            }
       
        /** Business Unit Id By Company name */

        /** Department Id By Department name */
        
        $deptData = $this->Departments->find()->select([
            'id'
        ])->where([
            // 'name LIKE' => '%'.$department_name.'%',
            'name' => $department_name,
            'business_unit_id' => $busaveid,
            'status IN' => [0, 3]
        ])->first();

        if(isset($deptData['id'])){
            $departid = $deptData['id'];
        }

        if (empty($departid)) {
            $data = array("name" => $department_name,"abbreviated_name" => $department_name,"business_unit_id" => $busaveid,"successor_flag" => $bu_name."-".$department_name,"status" => 0);
            $departid = $this->addDepartment($data); // Add a Department as Suggestion
        }                
        /** Department Id By Department name */

        /** Update Users */
        $users = $this->Users->get($userId);
        unset($ssoData['redirect']);

        $ssoData1['first_name'] = $ssoData['manager-first-name'];
        $ssoData1['last_name'] = $ssoData['manager-last-name'];
        $ssoData1['email'] = $ssoData['manager-email'];
        $ssoData1['employee_id'] = $ssoData['manager-employee-id'];
        $ssoData1['phone'] = $ssoData['manager-phone'];
        $ssoData1['dept_code'] = $ssoData['manager-dept_code'];   //comment for live
        
        $ssoData1['business_unit'] = $busaveid;
        $ssoData1['department'] = $departid;
        $ssoData1['register_token'] = $this->Custom->generateRandomString(50);

        $users = $this->Users->patchEntity($users, $ssoData1,['validate'=>'forgot']);
        $data = $this->Users->save($users);

        $modelArray = array('Roleusers');
        $historyData = $this->History->fetchHistoryData('Users',$userId,'id',$modelArray);

        if($historyData){
            $this->History->saveHistoryDatas($userId,$historyData,'UserHistory','user_id','roleusers','','','RoleusersHistory');                        
        }

        /** Update Users */

        $user = $this->Users->find()
            ->where([
                'id' => $userId
            ])->first();
        return $user;
    }

    private function updateUserSso($ssoData, $userId){
        $busaveid = "";
        $departid = "";

        $bu_name = $ssoData['org'];
        $department_name = $ssoData['department'];
        //$siteid = $ssoData['siteid'];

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
                //$data = array("name" => $bu_name,"abbreviated_name" => $bu_name,"status" => 3,'site_id' => $siteid);
                $busaveid = $this->addOrganization($data);
            }
       
        /** Business Unit Id By Company name */

        /** Department Id By Department name */
        
        $deptData = $this->Departments->find()->select([
            'id'
        ])->where([
            // 'name LIKE' => '%'.$department_name.'%',
            'name' => $department_name,
            'business_unit_id' => $busaveid,
            'status IN' => [0, 3]
        ])->first();

        if(isset($deptData['id'])){
            $departid = $deptData['id'];
        }

        if (empty($departid)) {
            $data = array("name" => $department_name,"abbreviated_name" => $department_name,"business_unit_id" => $busaveid,"successor_flag" => $bu_name."-".$department_name,"status" => 0);
            $departid = $this->addDepartment($data); // Add a Department as Suggestion
        }                
        /** Department Id By Department name */

        /** Update Users */
        $users = $this->Users->get($userId);
        $ssoData['employee_id'] = $ssoData['employee_id'];
        $ssoData['business_unit'] = $busaveid;
        $ssoData['department'] = $departid;
        unset($ssoData['redirect']);
        $users = $this->Users->patchEntity($users, $ssoData,['validate'=>'forgot']);
        $data = $this->Users->save($users);

        $modelArray = array('Roleusers');
        $historyData = $this->History->fetchHistoryData('Users',$userId,'id',$modelArray);

        if($historyData){
            $this->History->saveHistoryDatas($userId,$historyData,'UserHistory','user_id','roleusers','','','RoleusersHistory');                   
        }

        /** Update Users */

        $user = $this->Users->find()
            ->where([
                'id' => $userId
            ])->first();
        return $user;
    }
    
    public function login() {
        // $host_name = Router::url('',true); 
        $requestUri = explode('/',$_SERVER['REQUEST_URI']);
        $events = $this->getEventManager();
        $this->viewBuilder()->setLayout('login');

        $validate = false;
        $userId = '';
        // $userId = $this->Cookie->read('sso_validate1');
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
                        $user_permission = $this->Custom->get_user_permission();
                        $session = $this->request->session();
                        $session->write('user_permission', $user_permission);
                        $session->write('user_main_role_id', $user['user_role_id']);
                        $session->write('sw_role',0);
                        $session->write('gws_role',0);
                        $session->write('pro_role',0);
                        $requestData = $this->request->getData();
                        if ($requestData['remember_me'] == 1) {
                            $this->remeberMe($user['id']);
                        }
                        $roleType = $this->UserRoles->find()->select(['role_type'])->where(['id'=>$user['user_role_id']])->hydrate(false)->first();
                        $type = $roleType['role_type']; 
                        // if(!empty($requestUri) && in_array('admin',$requestUri) && in_array($type, Configure::read('plugin_redirect'))){
                        //  exit;
                        // }
                        $role_type_matrix = Configure::read('role_type_matrix');
                        $role_type_allowed_modules = $role_type_matrix[$roleType['role_type']];
                        $role_type_redirect = Configure::read('role_type_redirect');
                        $redirect_links = Configure::read('redirect_links');
                        $role_type_redirect_module = isset($role_type_redirect[$roleType['role_type']])?$role_type_redirect[$roleType['role_type']]: 0;
                        if(isset($redirect_links[$role_type_redirect_module])){
                            return $this->redirect($redirect_links[$role_type_redirect_module]);
                        }else{
                            // exit;
                      /*  $user_role_id = $user['user_role_id'];
                        $this->loadModel('Permissions');
                        $permission_action = $this->Permissions->find('list',['keyField' => 'access_name','valueField'=>'permission_action'])->select('permission_action')->where(['role_id' => $user_role_id])->hydrate(false)->toArray();
                       // print_r($permission_action);
                      //  die();
                           $session = $this->request->session();
                           $session->write('User.PermissionAction', $permission_action);*/
                        $redirect_url = $this->get_redirect_url($user['id']);
                        return $this->redirect($redirect_url);
                    }
                }
                } else {
                    $this->Flash->error(__(Configure::read('email.invalid_credientials')));
                }
            } else {
                if (!empty($this->Auth->user())) {
                    $userId = $this->request->session()->read('Auth.User.id');
                    $redirect_url = $this->get_redirect_url($userId);
                    return $this->redirect($redirect_url);
                }
            }
        }
    }

    private function get_redirect_url($id,$role_id=0){
        $customRedirectController = Configure::read('custom_login_redirect');
        if((isset($_COOKIE["custom_url"]) && !empty($_COOKIE["custom_url"]))) {
             $redirect_url = $_COOKIE["custom_url"];
            // Deleting a cookie
            unset($_COOKIE['custom_url']); 
            setcookie('custom_url', null, -1, '/'); 
        }
        else {
             
            if(isset($customRedirectController[$id]))
            {
                $redirect_url = ['controller'=>$customRedirectController[$id]];
            }else{
                // $this->Auth->redirectUrl();
                // SOC Redirect to page based on default user role
                if($role_id > 0){
                    $roleType = $this->UserRoles->find()->select(['role_type'])->where(['id'=>$role_id])->hydrate(false)->first();
                    $role_type_redirect = Configure::read('role_type_redirect');
                    $redirect_links = Configure::read('redirect_links');
                    $role_type_redirect_module = isset($role_type_redirect[$roleType['role_type']])?$role_type_redirect[$roleType['role_type']]: 0;
                    if(isset($redirect_links[$role_type_redirect_module])){
                        $redirect_url = $redirect_links[$role_type_redirect_module];
                    }else{
                        $redirect_url = $this->Auth->redirectUrl();
                    }
                }else{
                    $redirect_url = $this->Auth->redirectUrl();
                }
                
                // EOC Redirect to page based on default user role^M
            }
        }
       return $redirect_url;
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
                    $user_permission = $this->Custom->get_user_permission();
                    $session = $this->request->session();
                    $session->write('user_permission', $user_permission);
                    $session->write('user_main_role_id', $user->user_role_id);
                    $redirect_url = $this->get_redirect_url($user->id);
                    return $this->redirect($redirect_url);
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
        $session->delete('search_history');         
        $session->delete('user_permission');         
        $session->delete('user_main_role_id');         
        $this->unRemeber($this->request->session()->read('Auth.User.id'));
        
        $this->Flash->success(Configure::read('user.logoutmsg'));
        $this->Cookie->write('rememberMe', '', true, "-1 week");
        $this->Cookie->delete('sso_validate1');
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

    public function rolechange($roleid,$module=null) {
        // echo $roleid; exit;
            if (!empty($roleid)) {
            $users = $this->Auth->User();
            $users['user_role_id'] = $roleid;
            $this->Auth->setUser($users);
            $user_permission = $this->Custom->get_user_permission();
            $session = $this->request->session();
            $session->write('user_permission', $user_permission);
            $session->write('user_main_role_id', $roleid);
            $redirect_url = $session->read('redirect_url');
            
            sleep(2);
            if(!empty($redirect_url)){
                $this->request->session()->delete('redirect_url');
                return $this->redirect($redirect_url);
                
            }else if($module == null){
                    return $this->redirect(['controller'=>'orders','action' => 'index']);
                }
                else if($module == "tel"){
                    return $this->redirect(['controller'=>'home','action' => 'index']);
                }
                else {
                    $redirect_links = Configure::read('redirect_links');
                    return $this->redirect($redirect_links[$module]);
                }
           // exit;
            //return $this->redirect(['controller' =>'dashboard', 'action' => 'index']);
            // $roleType = $this->UserRoles->find()->select(['role_type'])->where(['id'=>$roleid])->hydrate(false)->first();
            //     $type = $roleType['role_type']; 
            //     $role_type_matrix = Configure::read('role_type_matrix');
            //     $role_type_allowed_modules = $role_type_matrix[$roleType['role_type']];
            //     $role_type_redirect = Configure::read('role_type_redirect');
            //     $redirect_links = Configure::read('redirect_links');
            //     $role_type_redirect_module = isset($role_type_redirect[$roleType['role_type']]) ? $role_type_redirect[$roleType['role_type']] : 0 ;
            //     if(isset($redirect_links[$role_type_redirect_module])){
            //         return $this->redirect($redirect_links[$role_type_redirect_module]);
            //     }else{
            //         if($type == 0 && $module != null) {
            //           //  echo "hello"; exit;
            //             return $this->redirect($redirect_links[$module]);
            //         }
            //         else {
            //            return $this->redirect(['controller'=>'orders','action' => 'index']);
            //         }
            //     }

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
        return $this->redirect(array('controller' => 'users', 'action' => 'index'));
        //$this->authorizeCheck();  // move to common traits
        $this->authCheckManual('user_manage_access');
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
            $default_role = $this->request->data['default_user_role_id'];
            
            
            $errors = '';
            
            $rolesId = $this->request->data['user_role_id'];
            if(empty($rolesId)){
                $errors = 1;
                $this->Flash->error(__('Please select user Role!'));
            } else {
                if(is_array($rolesId)){
                    $this->request->data['user_role_id'] = $rolesId[0];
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
            
            if(!isset($this->request->data['request_id_permission'])){
                $this->request->data['request_id_permission'] = 1;
            }
            
            $user = $this->Users->patchEntity($user, $this->request->getData());
            $user->alternate_email_check = (isset($this->request->data['alternate_email_check'])) ? $this->request->data['alternate_email_check'] : 0;
            $user->created_by = $userid;            
            $user->user_role_id = $default_role;            
            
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
                            $rolesArr['created_by'] = $userid;
                            $rolesArr['status'] = 0;
                            $rolesArr['created'] = date('Y-m-d h:i:s');
                            $Roleuser = $this->Roleusers->newEntity();
                            $roleUserEntity = $this->Roleusers->patchEntity($Roleuser, $rolesArr);
                            $result = $this->Roleusers->save($roleUserEntity);
                        endforeach;
                    else:
                        $rolesArr = array();
                        $rolesArr['user_id'] = $add_user->id;
                        $rolesArr['role_id'] = $user->user_role_id;
                        $rolesArr['created_by'] = $userid;
                        $rolesArr['status'] = 0;
                        $rolesArr['created'] = date('Y-m-d h:i:s');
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
                
                $modelArray = array('Roleusers');
                $historyData = $this->History->fetchHistoryData('Users',$add_user->id,'id',$modelArray);
                if($historyData){
                    $this->History->saveHistoryDatas($add_user->id,$historyData,'UserHistory','user_id','roleusers','','','RoleusersHistory');
                }
                
                if($return == 1){
                    $this->Flash->success(__(Configure::read('admin.user_added_success')));
                } else {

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
                $userRoles = $this->Users->UserRoles->find('all')->where(['UserRoles.id NOT IN' => array(1, 5)])->order(['UserRoles.role' => 'asc']);
            }
            if ($user_data['user_role_id'] == 5) {
                $userRoles = $this->Users->UserRoles->find('all')->order(['UserRoles.role' => 'asc']);
            }
            $roles_Array = array();
            foreach ($userRoles as $key => $role) {
                $roles_Array[$role['id']] = $this->Custom->modify($role['role']);
            }
        }
        asort($roles_Array);
        $users = $this->request->session()->read('Auth.User');
        $bu_abbr = array();
        $approver_manager = '';

        if ($users['user_role_id'] == 5) {
            $bu_abbr = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'abbreviated_name'])->where(['BusinessUnits.status' => 0])->order(['BusinessUnits.name' => 'asc']);
            $bu_abbr = $bu_abbr->toArray();
            $approver_manager = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                            return $row['first_name'] . ' ' . $row['last_name'];
                        }])->where(['Users.status' => 0])->order(['Users.first_name' => 'asc']);
        }
        if ($users['user_role_id'] == 1) {
            //$bu_abbr = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['BusinessUnits.id' => $users['business_unit'], 'BusinessUnits.status' => 0]);
            $bu_abbr = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'abbreviated_name'])->where(['BusinessUnits.status' => 0])->order(['BusinessUnits.name' => 'asc']);
            $bu_abbr = $bu_abbr->toArray();
            $approver_manager = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                            return $row['first_name'] . ' ' . $row['last_name'];
                        }])->where(['Users.status' => 0])->order(['Users.first_name' => 'asc']);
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
            $departments = $this->Departments->find('all', ['conditions' => ['Departments.business_unit_id' => $id, 'Departments.status' => 0]])->order(['Departments.name' => 'asc']);
            foreach ($departments as $department) {
                $selected = '';
                if($dept){
                    if($dept == $department->id){
                        $selected = 'selected';
                    }else{
                        $selected = '';
                    }
                }
                $html .= '<option value="' . $department->id . '" '.$selected.'>' . $department->abbreviated_name . '</option>';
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

    public function ajaxGetUserroles() {
        $selecteduserRolesArray = array();
        $rolesSelected = ($_POST['id']) ? $_POST['id'] : [];
        $current = ($_POST['def_val']) ? $_POST['def_val'] : [];
        if (!empty($rolesSelected)) {
            $selecteduserRoles = $this->Users->UserRoles->find('all')->where(['UserRoles.id IN' => $rolesSelected])->hydrate(false)->toArray();
            foreach ($selecteduserRoles as $key => $role) {
                $selecteduserRolesArray[$role['id']] = $this->Custom->modify($role['role']);
            }
        }
        $html = "";
        $html = '<select name="default_user_role_id" class
             ="form-control">';
        if (!empty($selecteduserRolesArray)) {
            foreach ($selecteduserRolesArray as $kk => $vv) {
                $selected = ($current == $kk)? "selected":"";
                $html .= '<option value="' . $kk . '" '.$selected.'>' . $vv . '</option>';
            }
        }
        else {
            $html .= '<option value="">Please Select User Role</option>';
        }
        $html .= '</select>';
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
            'contain' => ['UserRoles','Roleusers']
        ]);
        $defaultRole = $user['user_role_id'];
        $roleValues = array();
        if(!empty($user['roleusers'])){
            foreach($user['roleusers'] as $m => $roless){
                $roleValues[] = $roless->role_id;
            }
        }else{
            $roleValues[] = $user->user_role_id;
        }
//        if(!empty($user->Departments)){
//           
//        }
        
        $userid = $this->Auth->user('id');
        $buid = '';
        $department = '';
        if ($this->request->is(['patch', 'post', 'put'])) {
            if($this->view_only == 2){ //For Ajax
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url)); 
            }
            
//            $rolesId = $this->request->data['user_role_id'];
//            if(empty($rolesId)){
//                $errors = 1;
//                $this->Flash->error(__('Please select user Role!'));
//            } else {
//                if(is_array($rolesId)){
                    $this->request->data['user_role_id'] = $user->user_role_id;
//                } else {
//                    unset($rolesId);
//                }
//            }
            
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
            $user->alternate_email_check = (isset($this->request->data['alternate_email_check'])) ? 1 : 0;
            $user->modified_by = $userid;
            $default_role = $this->request->getData('default_user_role_id');
            $user->user_role_id = $default_role;
            if ($this->Users->save($user)) {
                $modelArray = array('Roleusers');
                $historyData = $this->History->fetchHistoryData('Users',$id,'id',$modelArray);
                if($historyData){
                    $this->History->saveHistoryDatas($id,$historyData,'UserHistory','user_id','roleusers','','','RoleusersHistory');
                }
                $this->Flash->success(__('The user profile has been updated.'));

                return $this->redirect(['action' => 'edit-profile']);
            }
            $this->Flash->error(__('The user profile could not be updated. Please, try again.'));
        }
        //pr($user);
        $departments = $this->Departments->find('all')->where(['Departments.business_unit_id' => $user->business_unit, 'Departments.status IN' => array(0,1,3)]);
        $department_array = array();
        if (!empty($departments)) {
            foreach ($departments as $key => $val) {
                $department_array[$val['id']] = $val['abbreviated_name'];
            }
        }
        $department_array[0] = "Other";
        $userRoles = array();
        $user_data = $this->request->session()->read('Auth.User');
        /*if (in_array($user_data['user_role_id'], array(1, 5))) {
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
        }*/
        $userRole = $this->Users->UserRoles->find('all');
        $roles_Array = array();
            foreach ($userRole as $key => $role) {
                $userRoles[$role['id']] = $this->Custom->modify($role['role']);
            }
        $bu_abbr = array();
        $bu_abbr = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'abbreviated_name'])->where(['status IN' => array(0,1,3)]);
        $bu_abbr = $bu_abbr->toArray();
        //$bu_abbr[0] = "Other";
        $approver_manager = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                        return $row['first_name'] . ' ' . $row['last_name'];
                    }])->where(['Users.status' => 0, 'Users.id !=' => $user->id])->order(['Users.first_name' => 'asc']);
        //pr($department_array);        
        $site_url = Configure::read('site_url');
        $rolesSelected = array();
        //$rolesSelected[$user['user_role_id']] = $user['user_role_id'];
        if(isset($user['roleusers']) && !empty($user['roleusers']) && is_array($user['roleusers'])):
            foreach($user['roleusers'] as $ru):
                $rolesSelected[$ru['role_id']] = $ru['role_id'];
            endforeach;
        endif;
        $selecteduserRolesArray = array();
        $selecteduserRoles = $this->Users->UserRoles->find('all')->where(['UserRoles.id IN' => $rolesSelected])->hydrate(false)->toArray();
        foreach ($selecteduserRoles as $key => $role) {
            if(array_key_exists($role['id'],$userRoles)){
                $selecteduserRolesArray[$role['id']] = $this->Custom->modify($role['role']);
            }
        }

        $this->set(compact('user','site_url','department_array','roleValues','userRoles','bu_abbr','approver_manager','defaultRole','selecteduserRolesArray'));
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
                        $dprt->count_change_note = null;
                        $dprt->dept_merge_unmerge_id =null ;
                        $dprt->show_history = 0;
                        $dprt->history_note = '';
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
        //$this->authorizeCheck(); // move to common traits
        $this->authCheckManual('user_manage_access');
        $user = $this->Users->get($id, [
            'contain' => ['UserRoles', 'Roleusers'=>function($query){
                return $query->where([
                    'Roleusers.status' => 0
                ]);
            },'Priority'=>function($query){
                return $query->select(['internal_priority' => 'MIN(internal_priority)','Priority.user_id'])->contain(['UserRoles'])->where(['role_type IN' => [1,0]]);
            }]
        ]);        
        //  $this->loadModel('Roleusers');
        //$user = $this->Roleusers->find()->select(['internal_priority' => 'MAX(internal_priority)'])->contain(['UserRoles'])->where(['user_id' => $id])->hydrate(false)->toArray();
        //echo "<pre>";
        //print_r($user);
        $this->loadModel('BusinessUnits');
        $userid = $this->Auth->user('id');
        $buid = '';
        $department = '';
        //$refer_url = $this->referer('/', true); 
        $userroleid = $this->Auth->user('user_role_id');
        $currentUserPriority = $this->UserRoles->find()->select(['internal_priority'])->where(['id' => $userroleid])->hydrate(false)->toArray();
        if(!empty($currentUserPriority)){
            $currentUserPriority = $currentUserPriority[0]['internal_priority'];
        }
        //echo $currentUserPriority.'<br>';
        $updateAllowed = '1';
        if(!empty($user['priority']) && isset($user['priority']['0']['internal_priority']) && $currentUserPriority){
            //echo "here";
            $priority = $user['priority']['0']['internal_priority'];
            if($priority){
                //echo $priority.'<br>';
                if($priority == 1 && $currentUserPriority == 1){
                    $updateAllowed = '1';
                } else if($priority > $currentUserPriority){
                    $updateAllowed = '1';
                }elseif($priority == $currentUserPriority && $userid == $id){
                    $updateAllowed = '1';
                }else{                    
                    $updateAllowed = '0';
                }
            }
        }
        
        //echo $updateAllowed;
        
        $refer_url = [];
        $search_history = $this->request->session()->read('search_history');
        if(!empty($search_history)){
            if(isset($search_history['user_listing']) && !empty($search_history['user_listing'])){
                $refer_url = $search_history['user_listing'];
            }
        }
        
        if ($this->request->is(['patch', 'post', 'put'])) {
            if($this->view_only == 2){ //For Ajax
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url)); 
            }
            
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
            $default_role = $this->request->getData('default_user_role_id');

            $approver_manager = $this->request->getData('approver_manager');  

            /* Super admin n Admin user update the approver_manager Code Start */


            // Set changed manually flag and  changed manually date if Super admin n Admin user update the approver_manager of any user record.

            
            if(Configure::read('approver_manager_thirtydays') == 1){

            if(isset($approver_manager) && !empty($approver_manager)){

                $user->changed_manually = 1;
                $user->changed_manually_date = $currentDate = Time::now()->format('Y-m-d');
                
            }

           }

            /* Super admin n Admin user update the approver_manager Code End */
            
            if (Configure::read('orgnization_active_directory') == 0) {
                if (isset($buid) && !empty($buid) && ($buid !== $user->business_unit)) {
                    
                    $getbuexistdata = $this->BusinessUnits->get($user->business_unit);
                    $exist_siteid = $getbuexistdata->site_id;
                 
                    $getbunewdata = $this->BusinessUnits->find('all')
                    ->where(['id' => $buid, 'site_id' => $exist_siteid])
                    ->hydrate(false)->first();
 
                    if(empty($getbunewdata)){
                        $user->org_changed_manually = 1;
                        $user->org_changed_manually_date = $currentDate = Time::now()->format('Y-m-d');
                    }

                }
            }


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
                if(!isset($this->request->data['request_id_permission'])){
                    $this->request->data['request_id_permission'] = 1;
                }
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
                        $depart->update_note = 'User edit';
                        $depart->show_history = 1;
                        $depart->hstory_note = "Add Department from User Edit";
                        $depart_save = $this->Departments->save($depart);
                        $departid = $depart_save->id;
                        // $modelArray = [];
                        // $historyData = $this->History->fetchHistoryData('Departments', $depart_save->id, 'id', $modelArray);
                        // if ($historyData) {
                        //     $this->History->saveHistoryDatas($depart_save->id, $historyData, 'DepartmentHistory', 'department_id');
                        // }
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
                            $depart->update_note = 'User edit';
                            $depart->show_history = 1;
                            $depart->hstory_note = "Add Department from User Edit";
                            $depart_save = $this->Departments->save($depart);
                            if(empty($depart_save) && !$depart_save){
                               $this->Flash->error(__('Please try a different department name!'));
                               return $this->redirect(['action' => 'edit',$id]);
                            }                           
                            $departid = $depart_save->id;
                            // $modelArray = [];
                            // $historyData = $this->History->fetchHistoryData('Departments', $depart_save->id, 'id', $modelArray);
                            // if ($historyData) {
                            //     $this->History->saveHistoryDatas($depart_save->id, $historyData, 'DepartmentHistory', 'department_id');
                            // }
                            $usersold = $this->Users->get($user->id);
                            $data['business_unit'] = $buid;
                            $data['department'] = $departid;
                            $user = $this->Users->patchEntity($usersold, $data, ['validate' => 'forgot']);
                             // $this->request->data['department'] = $departid;      
                  }
                $user->alternate_email_check = (isset($this->request->data['alternate_email_check'])) ? 1 : 0;
                $user->modified_by = $userid;
                $user->register_token = null;
                $user->confirm_token = null;
                $user->user_role_id = $default_role;
                if ($this->Users->save($user)) {
                    /** Save User Role */                    
                    $this->loadModel('Roleusers');
                    $this->Roleusers->find()->update()->set([
                        'status' => 2,
                        'modified_by' => $userid
                    ])->where([
                        'user_id' => $id,
                        'status' => 0
                    ])->execute();
                    $this->Roleusers->deleteAll(['user_id' => $id]);
                    if(isset($rolesId) && !empty($rolesId)):
                        foreach($rolesId as $roles):
                            $rolesArr = array();
                            $rolesArr['user_id'] = $id;
                            $rolesArr['role_id'] = $roles;
                            $rolesArr['created_by'] = $userid;
                            $rolesArr['status'] = 0;
                            $rolesArr['created'] = date('Y-m-d h:i:s');
                            $Roleuser = $this->Roleusers->newEntity();
                            $roleUserEntity = $this->Roleusers->patchEntity($Roleuser, $rolesArr);
                            $result = $this->Roleusers->save($roleUserEntity);
                        endforeach;
                    else:
                        $rolesArr = array();
                        $rolesArr['user_id'] = $id;
                        $rolesArr['role_id'] = $user->user_role_id;
                        $rolesArr['status'] = 0;
                        $rolesArr['created_by'] = $userid;
                        $rolesArr['created'] = date('Y-m-d h:i:s');
                        $Roleuser = $this->Roleusers->newEntity();
                        $roleUserEntity = $this->Roleusers->patchEntity($Roleuser, $rolesArr);
                        $result = $this->Roleusers->save($roleUserEntity);
                    endif;
                    /** Save User Role */
                    if($id === $userid){
                       if(!in_array($userroleid, $rolesId)){
                            $users = $this->Auth->User();
                            $users['user_role_id'] = $default_role;
                            $this->Auth->setUser($users);
                            $user_permission = $this->Custom->get_user_permission();
                            $session = $this->request->session();
                            $session->write('user_permission', $user_permission);
                            $session->write('user_main_role_id', $default_role);
                            sleep(2);
                        } 
                    }                    
                    
                    $modelArray = array('Roleusers');
                    $historyData = $this->History->fetchHistoryData('Users',$id,'id',$modelArray);
                    if($historyData){
                        $this->History->saveHistoryDatas($id,$historyData,'UserHistory','user_id','roleusers','','','RoleusersHistory');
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
            $bu_abbr = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'abbreviated_name'])->where(['status IN' => array(0,1,3)]);
            $bu_abbr = $bu_abbr->toArray();
           
        }
        if ($users['user_role_id'] == 1) {
            $bu_abbr = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'abbreviated_name'])->where(['status IN' => array(0,1,3)]);
            $bu_abbr = $bu_abbr->toArray();
        }
        $bu_abbr[0] = "Other";
        $departments = $this->Departments->find('all')->where(['Departments.business_unit_id' => $user['business_unit'], 'Departments.status IN' => array(0,1,3)]);


        $userRoles = array();
        $user_data = $this->request->session()->read('Auth.User');
      if (in_array($user_data['user_role_id'], array(1, 5))) {

            if ($user_data['user_role_id'] == 1) {
                if($user_data['user_role_id'] == 1 && $user_data['id']== $id){
                    $userRole = $this->Users->UserRoles->find('all')->where(['UserRoles.id NOT IN' => array(5)]);
                }
                else {
                    $priority = $user['priority']['0']['internal_priority'];
                        if($priority){
                            //echo $priority.'<br>';
                            if($priority > $currentUserPriority){
                                $userRole = $this->Users->UserRoles->find('all')->where(['UserRoles.id NOT IN' => array(5)]);
                            }else{                    
                                $userRole = $this->Users->UserRoles->find('all')->where(['UserRoles.id NOT IN' => array(1,5)]);
                            }
                        }
                        else {
                            $userRole = $this->Users->UserRoles->find('all')->where(['UserRoles.id NOT IN' => array(1,5)]);
                        }
                   
                }
               
            }
            if ($user_data['user_role_id'] == 5) {
                $userRole = $this->Users->UserRoles->find('all');
            }            
            $roles_Array = array();
            foreach ($userRole as $key => $role) {
                $userRoles[$role['id']] = $this->Custom->modify($role['role']);
            }
        }
        asort($userRoles);
        $rolesSelected = array();
        //$rolesSelected[$user['user_role_id']] = $user['user_role_id'];
        if(isset($user['roleusers']) && !empty($user['roleusers']) && is_array($user['roleusers'])):
            foreach($user['roleusers'] as $ru):
                $rolesSelected[$ru['role_id']] = $ru['role_id'];
            endforeach;
        endif;


        $department_array = array();
        if (!empty($departments)) {
            foreach ($departments as $key => $val) {
                $department_array[$val['id']] = $val['abbreviated_name'];
            }
        }
        $department_array[0] = "Other";
        $selecteduserRolesArray = array();
        $selecteduserRoles = $this->Users->UserRoles->find('all')->where(['UserRoles.id IN' => $rolesSelected])->hydrate(false)->toArray();
        foreach ($selecteduserRoles as $key => $role) {
            if(array_key_exists($role['id'],$userRoles)){
                $selecteduserRolesArray[$role['id']] = $this->Custom->modify($role['role']);
            }
        }
        //print_r($selecteduserRolesArray); exit;
        $defaultRole = $user['user_role_id'];
        $approver_manager = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                        return $row['first_name'] . ' ' . $row['last_name'];
                    }])->where(['Users.status' => 0, 'Users.id !=' => $user->id])->order(['Users.first_name' => 'asc']);

        $this->set(compact('user', 'userRoles','updateAllowed','department_array', 'bu_abbr', 'approver_manager','buid','department','refer_url', 'rolesSelected','selecteduserRolesArray','defaultRole'));
        $this->set('_serialize', ['user']);
    }

    public function history($id = null,$historyid = null) {
        if(empty($id)){
            return $this->redirect(['controller' => 'users', 'action' => 'index']);
        }
        //$this->authorizeCheck(); // move to common traits
        $this->authCheckManual('user_manage_access');
        $user = $this->Users->get($id, [
            'contain' => ['UserRoles']
        ]);
        $this->loadModel('Roleusers');
        $this->loadModel('RoleusersHistory');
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
            $bu_abbr = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'abbreviated_name'])->where(['status IN' => array(0,1,3)]);
            $bu_abbr = $bu_abbr->toArray();
           
        }
        if ($users['user_role_id'] == 1) {
            $bu_abbr = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'abbreviated_name'])->where(['status IN' => array(0,1,3)]);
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
                $department_array[$val['id']] = $val['abbreviated_name'];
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
        /** get history data for roleusers */
        $nextHistory1 = $this->UserHistory->find()->select(['Id'=>'id','Created'=>'created','Modified'=>'modified'])->where(['id !='=>$historyid, 'id >=' => $historyid,'user_id' => $id])->limit(1)->order(['id' => 'ASC'])->hydrate(false)->toArray();

        $userDataId =  $nextHistory1[0]['Id'];
        /**current version */
        $rolesData = $this->RoleusersHistory->find()->select(['RoleusersHistory.role_id'])->contain([
                'UserRoles1' => function($q){
                    return $q->select(['UserRoles1.id','UserRoles1.role']);
                }
                ])->where(['user_id' => $userDataId,'user_id >=' => 1584])->order(['RoleusersHistory.id' => 'DESC'])->hydrate(false)->toArray();
        /** history */
        $rolesDataHistory = $this->RoleusersHistory->find()->select(['RoleusersHistory.role_id'])->contain([
                    'UserRoles1' => function($q){
                        return $q->select(['UserRoles1.id','UserRoles1.role']);
                    }
                    ])->where(['user_id' => $historyid,'user_id >=' => 1584])->order(['id' => 'DESC'])->hydrate(false)->toArray();
        $roleDataArray = array_column(array_column($rolesData,'UserRoles'),'role');
        $rolesDataHistoryArray = array_column(array_column($rolesDataHistory,'UserRoles'),'role');
       
        $newRoles = "";
        if(!empty($rolesData)){
           foreach($rolesData as $rd){
                 $newRoles .= $rd['UserRoles']['role'].',';
            }
        }
        $oldRoles = "";
        if(!empty($rolesDataHistory)){
            
            foreach($rolesDataHistory as $rdh){
                 $oldRoles .= $rdh['UserRoles']['role'].',';
            }
        }

        $compare_roles = array();
        $compare_roles = array_merge(array_diff($roleDataArray, $rolesDataHistoryArray), array_diff($rolesDataHistoryArray, $roleDataArray));
        
        $this->loadModel('Users');
        $allUsers = $this->Users->find('list', ['keyField' => 'id','valueField'=> function($row) { return $row['first_name'] . ' ' . $row['last_name'];}])->hydrate(false)->toArray();
            

        $this->set(compact('compare_result','allUsers','user_history','user_history_list','historyid','user', 'userRoles', 'department_array', 'bu_abbr', 'approver_manager','buid','department','rolesData','rolesDataHistory','newRoles','oldRoles','compare_roles'));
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
        return $this->redirect(array('controller' => 'users', 'action' => 'index'));
        $userid = $this->Auth->user('id');
        $this->request->allowMethod(['post', 'delete']);
        $user = $this->Users->get($id);
        $data['status'] = 2;
        $data['email'] = $user->email . "--" . $id;
        $users = $this->Users->patchEntity($user, $data, ['validate' => 'status']);
        $users->modified_by = $userid;
        if ($this->Users->save($users)) {
            $modelArray = array('Roleusers');
            $historyData = $this->History->fetchHistoryData('Users',$id,'id',$modelArray);
            if($historyData){
                $this->History->saveHistoryDatas($id,$historyData,'UserHistory','user_id','roleusers','','','RoleusersHistory');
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
            if($this->view_only == 2){ //For Ajax
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url)); 
            }            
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
            if($this->view_only == 2){ //For Ajax
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url)); 
            }
            
                $data = $this->request->getData();
                if ($user) {
                    $user = $this->Users->patchEntity($user, $this->request->getData(), ['validate' => 'passgenerate']);
                    $user->modified_by = $userid;
                    $user->status = 0;
                    if ($this->Users->save($user)) {
                        $modelArray = array('Roleusers');
                        $historyData = $this->History->fetchHistoryData('Users',$id,'id',$modelArray);
                        if($historyData){
                            $this->History->saveHistoryDatas($id,$historyData,'UserHistory','user_id','roleusers','','','RoleusersHistory');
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
        // if($this->view_only == 2){ //For Ajax
        //     $refer_url = $this->referer('/', true); 
        //     return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url)); 
        // }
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
            // if($this->view_only == 2){ //For Ajax
            //     $refer_url = $this->referer('/', true); 
            //     return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url)); 
            // }
            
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
                        $dprt->count_change_note = null;
                        $dprt->dept_merge_unmerge_id =null ;
                        $dprt->show_history = 0;
                        $dprt->history_note = '';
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
                        if($this->view_only == 2){ //For Ajax
                            $refer_url = $this->referer('/', true); 
                            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url)); 
                        }                        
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
                            $dprt->count_change_note = null;
                            $dprt->dept_merge_unmerge_id =null ;
                            $dprt->show_history = 0;
                            $dprt->history_note = '';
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

                    $bu_abbr = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'abbreviated_name']);

                    $departments = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'abbreviated_name'])->where(['Departments.business_unit_id' => $users['business_unit']]);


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
                        if($this->view_only == 2){ //For Ajax
                            $refer_url = $this->referer('/', true); 
                            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url)); 
                        }
                        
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
        return $this->redirect(array('controller' => 'users', 'action' => 'login'));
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
                // $super_admin_email = $this->Users->find()->where(['business_unit' => $business_unit, 'user_role_id' => 5, 'status' => 0])->hydrate(false)->toArray();
                    $this->loadModel('Roleusers');
                    $super_admin_email = $this->Roleusers->find()->select(['email' => 'Users.email'])->contain(['Users'])->where(['Users.status'=>0,'Users.business_unit' => $business_unit,'role_id IN' => [5]])->hydrate(false)->toArray();  //user role query changes
                
                //  $admin_email = $this->Users->find()->where(['business_unit' => $business_unit, 'user_role_id' => 1, 'status' => 0])->hydrate(false)->toArray();  //ucomment for live user role query
                    
                    $admin_email = $this->Roleusers->find()->select(['email' => 'Users.email'])->contain(['Users'])->where(['Users.status'=>0,'Users.business_unit' => $business_unit,'role_id IN' => [1]])->hydrate(false)->toArray();  //user role query changes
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
                    $depart->update_note = 'From User';
                    $depart->show_history = 1;
                    $depart->hstory_note = "Add Department from Users";
                    $depart_save = $this->Departments->save($depart);

                    $this->loadModel('Roleusers');
                    $useremail = $this->Roleusers->find()->select(['email' => 'Users.email'])->contain(['Users'])->where(['role_id IN' => [1,5],'Users.status' => 0])->hydrate(false)->toArray();
                    if (!empty($useremail)) {
                        $useremail = array_column($useremail, 'email');
                        foreach ($useremail as $email) {
                            $emails_arr[] = $email;
                        }
                    }
                    $depart_save = $this->Departments->get($depart_save->id ,['contain' => ['BusinessUnits']]);
                    $emails_arr = array_unique($emails_arr);
                    $mails = array();
                    if (!empty($emails_arr)) {
                        foreach ($emails_arr as $arrs) {
                            if (filter_var($arrs, FILTER_VALIDATE_EMAIL)) {
                                $mails[] = $arrs;
                            }
                        }
                    }            
                    /** //All Admin and Accountant */
                    $site_url = Configure::read('site_url');
                    $site_url = $site_url.'admin/departments/edit/'.$depart_save->id;
                    $template = 'new_department';
                    $to = $mails;
                    $cc = [];
                    $variables = array('name' => $depart_save->name ,'abbreviated_name' => $depart_save->abbreviated_name,'site_url' => $site_url, 'org' =>  $depart_save->business_unit->name,'template_title' => "New Department Registered");
                    $subject = Configure::read('email.new_department');
                    $result = $this->Custom->sendEmail($template, $to, $variables, $subject);

                    // $modelArray = [];
                    // $historyData = $this->History->fetchHistoryData('Departments', $depart_save->id, 'id', $modelArray);
                    // if ($historyData) {
                    //     $this->History->saveHistoryDatas($depart_save->id, $historyData, 'DepartmentHistory', 'department_id');
                    // }
                    return $depart_save->id;
                }
            }
        }
        return 0;
    }
    
    public function updateUserRecord($id = null, $data = null)
    {
        if($this->view_only == 2){ 
            return false;
         }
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
            $user =  $this->Users->save($user);            
            return $user;
        }
    }
    
    public function register() {
        return $this->redirect(array('controller' => 'users', 'action' => 'login'));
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
                            $modelArray = array('Roleusers');
                            $historyData = $this->History->fetchHistoryData('Users',$record->id,'id',$modelArray);
                            if($historyData){
                                $this->History->saveHistoryDatas($record->id,$historyData,'UserHistory','user_id','roleusers','','','RoleusersHistory');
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
                        $this->saveRoleUser($add_user);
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
                        
                        $modelArray = array('Roleusers');
                        $historyData = $this->History->fetchHistoryData('Users',$add_user->id,'id',$modelArray);
                        if($historyData){
                            $this->History->saveHistoryDatas($add_user->id,$historyData,'UserHistory','user_id','roleusers','','','RoleusersHistory');                       
                        }
                        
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

        $bu_abbr = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'abbreviated_name'])->where(['BusinessUnits.status' => 0]);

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
                    $phone = $usersold['phone'];
                    $response['employeeId'] = $employeeId;
                    $response['phone'] = $phone;
                    $response['email'] = $usersold['email'];
                    $response['dept_code'] = $usersold['dept_code'];   //comment for live
                    $response['status'] = 'sucsess';
                    $response['searchby'] = '*'.$usersold['last_name'].', '.$usersold['first_name'];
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
        //$this->authorizeCheck(); // move to common traits
        $this->authCheckManual('smtp_access');
        if ($this->request->is("post")) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
            }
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
            $rows = file(WWW_ROOT. 'smtp.csv');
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
            function testServerEmails()
            {
                $this->authCheckManual('testserver_emails_access');
                $this->loadModel('TestServerEmails'); 
                $report = $this->TestServerEmails->find()->hydrate(false)->first();
                $report = $this->TestServerEmails->get($report['id']);
                
                if ($this->request->is(['patch', 'post', 'put'])) {
                    if($this->view_only == 2){ //For Ajax
                        $refer_url = $this->referer('/', true); 
                        return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url)); 
                    }
                    
                        $postdata = $this->request->getData();
                        $user = $this->request->session()->read('Auth.User'); 
                        $postdata['modified_by'] = $user['id'];
                        $id = $postdata['id'];
                        $report = $this->TestServerEmails->get($id);
                        $report = $this->TestServerEmails->patchEntity($report,$postdata);
                        
                    if (count($this->request->data['stakeholderss']) > 0 && !empty($this->request->data['stakeholderss'])) {
                        $report->email = implode(",", array_filter($this->request->data['stakeholderss']));
                    }
                     
                    
                    if($this->TestServerEmails->save($report)){
                        $this->Flash->success(__('Test server emails has been updated.'));
                        return $this->redirect(['action' => 'testServerEmails']);
                    }else{
                        $this->Flash->error(__('Test server emails could not be saved. Please, try again.'));
                        return $this->redirect(['action' => 'testServerEmails']);
                    }
                    
                }
                $this->set(compact('report'));
        
            }
            
    public function authorizeCheck()
    {
        $user_access = Configure::read('user_manage_access');
        $userdetails = $this->request->session()->read('Auth.User');
        if (!in_array($userdetails['user_role_id'], $user_access)) {
            $this->redirect(['controller'=>'NewsAnnouncements','action' => 'index']);
            //$this->redirect(['controller'=>'dashboard','action' => 'index']);
        }
    }
    private function saveRoleUser($add_user,$param = null)
    {
        /** Save User Role */
         $this->loadModel('Roleusers');
         $rolesArr = array();
         $rolesArr['user_id'] = $add_user->id;
         $rolesArr['role_id'] = ($param !== null)?13 :3;
         //$rolesArr['role_id'] = 3;
         $rolesArr['created_by'] = 0;
         $rolesArr['status'] = 0;
         $rolesArr['created'] = date('Y-m-d h:i:s');
         $Roleuser = $this->Roleusers->newEntity();
         $roleUserEntity = $this->Roleusers->patchEntity($Roleuser, $rolesArr);
         //print_r($roleUserEntity); exit;
         $result = $this->Roleusers->save($roleUserEntity);
        /** Save User Role */
    }


    public function temp($id){
        $this->loadModel('ActiveDirectoryResponse');
       $response = $this->ActiveDirectoryResponse->find('all')->where(['user_id' => $id])->order(['id' => 'desc'])->first();
     //  print_r($response['response']); die();
    //   print_r($response); die();
        $res = stripslashes($response['response']); 
   
    //   $res = str_replace(':"[{',':[{',$res);
    //   $res = str_replace('}]"','}]',$res);
    //   $res = str_replace('""','',$res); 
    //   $res = str_replace('"{"','{"',$res); 
    //    $res = str_replace(']}"',']}',$res); 

       header("Content-type: application/json");
       print_r($res);
       exit;
    }


    public function ImecSettings() {
        
        $current_user = $this->Auth->user();

        $this->loadmodel('ImecSettings');
        $imec_ids = Configure::read('imec_id');


        $imec_get = $this->ImecSettings->find()
        ->select()
        ->where(['site_id IN' => $imec_ids])->first();

        if ($this->request->is('post')) {
            if($this->view_only == 2){ //For Ajax
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url)); 
            }
            
            $site_id = $this->request->getData('site_id');
            
            $wafer_count_value = $this->request->getData('wafer_count_value');
            $cost_per_lot_turn = $this->request->getData('cost_per_lot_turn');

            if(empty($cost_per_lot_turn)){
                $this->Flash->error(__('Cost per lot turn is required'));
                return $this->redirect(['action' => 'ImecSettings']);
            }
            if(empty($wafer_count_value)){
                $this->Flash->error(__('Wafer count value is required.'));
                return $this->redirect(['action' => 'ImecSettings']);
            }
            
            $site_ids = explode(',', $site_id);

            foreach($site_ids as $site_key => $site_val){
                $imec_get = $this->ImecSettings->find()
                ->select()
                ->where(['site_id IN' => $site_val])->first();

                $data = [];
                $data['site_id'] = $site_val;
                $data['wafer_count_value'] =  $wafer_count_value;
                $data['cost_per_lot_turn'] =  $cost_per_lot_turn;
                $data['created_by'] =  $current_user['id'];
    
                if(!empty($imec_get)){
                    $imec_settings_entity = $this->ImecSettings->get($imec_get->id);
                }else{
                    $imec_settings_entity = $this->ImecSettings->newEntity();
                }
    
    
                $imec_settings_patch = $this->ImecSettings->patchEntity($imec_settings_entity, $data);
                $this->ImecSettings->save($imec_settings_patch);

            }
            $this->Flash->success(__('Imec setting saved successfully.'));
            $this->redirect(['controller' => 'users', 'action' => 'ImecSettings']);
        }
        $this->set(compact('imec_get'));

    }

    function deleteDuplidateUsers(){

      
        $conn = ConnectionManager::get('default');
        //$user_arr = [42,1300,302,227,1025,1020,673,768,329,1145,341,1085,496,560,401,330,915,343];
        $user_arr = [803,560,302,341,768,496,329,673,1020,401,1085,974,158,330,322,915,893,726];
        foreach ($user_arr as $key => $userid) {
            
            $sql =  "Update users SET email = CONCAT(email,'--',id), employee_id = CONCAT(employee_id,'--',id),  status = '2' WHERE id = ".$userid;
            // die();
            $stmt = $conn->execute($sql);

            // $this->Users->query()->update()
            // ->set(['email' => CONCAT(`Users.email`,'--',`Users.id`), 'status' => '2'])
            // ->where(['id' => $userid])
            // ->execute();

            $modelArray = array('Roleusers');
            $historyData = $this->History->fetchHistoryData('Users',$userid,'id',$modelArray);
            if($historyData){
                $this->History->saveHistoryDatas($userid,$historyData,'UserHistory','user_id','roleusers','','','RoleusersHistory');
            }
            
        }
        echo 'done';      
        die();  
    }

    function sessionlist(){
        echo "<pre>";
        print_r($_SESSION);
        die;
    }

    public function editMessage(){
        $data = $this->request->getData();
        $type = $data['type'];
        // dd();
        $comment = $data['special_comments'];
        $sites = $this->Sites->find()->select(['view_only','view_only_message'])->where(['id'=>1])->hydrate(false)->first();
        $query = $this->Sites->query();
        $current_user = $this->Auth->user();
        $userid = $current_user['id'];
        if ($this->request->is('post')) {
        
        if($type == 1){
        $query->update()
              ->set(['view_only_message' => $comment,'modified_by' => $userid])  
              ->where(['id' => 1])                     
              ->execute();
        }elseif($type == 2){
            $query->update()
              ->set(['view_only_msg_sws' => $comment,'modified_by' => $userid])  
              ->where(['id' => 1])                     
              ->execute();
        }
        $this->Flash->success(__('Message Edit successfully.'));
        $this->redirect(['controller' => 'users', 'action' => 'editProfile']);
        }
        $this->set(compact('sites'));


    }

   
    public function getMessage()
    {
        $this->request->allowMethod(['post']);
        $type = $this->request->getData('type');
    
        if ($type == 1) {
            $sites = $this->Sites->find()
                ->select(['view_only_message'])
                ->where(['id' => 1])
                ->first();
    
            $message = $sites->view_only_message ?? '';
        } else {
            $sites = $this->Sites->find()
                ->select(['view_only_msg_sws'])
                ->where(['id' => 1])
                ->first();
    
            $message = $sites->view_only_msg_sws ?? '';
        }
    
        return $this->response->withType('application/json')
            ->withStringBody(json_encode(['message' => $message]));
    }
    
    
}