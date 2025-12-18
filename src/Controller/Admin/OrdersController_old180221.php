<?php

namespace App\Controller\Admin;

use Cake\Mailer\Email;
use Cake\ORM\TableRegistry;
use Cake\Routing\Router;
use Cake\Core\Configure;
use App\Controller\AppController;
use Cake\Datasource\ConnectionManager;
use Cake\Event\Event;
use Cake\Controller\Component\AuthComponent;
use PHPExcel;
use PHPExcel_Writer_Excel2007;
use PHPExcel_Worksheet_Drawing;
use PHPExcel_Worksheet_PageSetup;
use Cake\I18n\Time;
use App\View\Helper\CustomHelper;

/**
 * Orders Controller
 *
 * @property \App\Model\Table\OrdersTable $Orders
 *
 * @method \App\Model\Entity\Order[] paginate($object = null, array $settings = [])
 */
class OrdersController extends AppController {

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

    public function beforeFilter(Event $event) {
        if(!$this->request->is('ajax')){
            $this->authCheckManual('order_manage_access');        
        }
        $email = $this->request->query('email');
        $current_user = $this->Auth->user();
        if ($email && empty($current_user)) {
            $this->loadModel('Users');
            $users = $this->Users->find()->where(['email' => $email])->hydrate(false)->toArray();
            if (empty($users)) {
                $this->redirect(['controller' => 'users', 'action' => 'register']);
            }
        }
        parent::beforeFilter($event);
        $bu = $this->selectOrganization();
        $wafer_type = $this->selectWafers();
        $this->loadModel('Sites');
        $status_all = Configure::read('status_all');
        $sites = $this->Sites->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                        return $row['site_name'];
                    }])->where(['status' => 0])->order(['Sites.site_name' => 'asc'])->hydrate(false)->toArray();
        $this->set(compact('bu', 'wafer_type','sites','status_all'));
        $this->Auth->allow(['emailBasedOnRole', 'sendEmailNotification', 'getEmailsByStatus', 'sendEmailOrderConfirmation', 'orderDeny', 'orderApprove', 'generateMta', 'calculateWaferCost', 'prints', 'orderReceivedConfirmation']);
    }
    
    public function sortByOption($a, $b) {
        return strcmp($a['sortable'], $b['sortable']);
    }
    
    public function index() 
    {
        $pending_order = Configure::read('pending_order');
        $pending_wafer_status = Configure::read('pending_wafer_status');
        $japan_id = Configure::read('japan_id');
        $billback_order_type = Configure::read('billback_order_type');
        $user = $this->request->session()->read('Auth.User');
        //pr($user);
        $condition = array();
        $options = array();
        $options_for_normal_query = array();
        $processing_order = Configure::read('processing_order');
        $completed_order = Configure::read('completed_order');
        $completed_order_for_status = Configure::read('completed_order_for_status_sort');
        $cancelled_order = Configure::read('cancelled_order');
        $cancelled_order_for_status = Configure::read('cancelled_order_for_status_sort');
        $status = Configure::read('status');
        $status_japan = Configure::read('status_japan');
        $accountant_status = Configure::read('accountant_status');
        $pending_order_for_status = Configure::read('pending_order_for_status_sort');
        $processing_order_for_status = Configure::read('processing_order_for_status_sort');
        $noncharge_status = Configure::read('noncharge_status');
        $internal_registrant_status = Configure::read('internal_registrant_status');
        $current_user = $this->Auth->user();
        $getstatus = array('0' => 'Active', '1' => 'Inactive', "3" => "Suggested",'2' => 'Select All');  // for department
        $this->loadModel('Users');
        $this->loadModel('Roleusers');
        $this->loadModel('BusinessUnits');
        $this->loadModel('Departments');
        $this->loadModel('WaferTypes');
        $getinternalpriority = array('0' => 'Normal', '1' => 'Medium', '2' => 'High');
        $getexternalpriority = array('0' => 'Normal', '1' => 'Medium', '2' => 'High');
        $getengineerincharge = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                        return $row['first_name'] . ' ' . $row['last_name'];
                    }])->where(['business_unit' => $current_user['business_unit'], 'id !=' => $current_user['id']])->hydrate(false)->toArray();
        if (!in_array($user['user_role_id'], array(5))) {
            /* if($user['user_role_id'] == 1)
              {
              $options['Users.business_unit'] = $user['business_unit'];
              } */
            if (in_array($user['user_role_id'], array(3))) { // Internal Registrant
                
                /** Get All orders of the requester's organisation : 20200630 */
                
                $options['Orders.created_by'] = $user['id'];
                $options_for_normal_query[] = 'Orders.created_by = '."'".$user['id']."'";

                
                //Uncomment this code for new functionality
                $user_organisation_id = $user['business_unit'];
                //    $DepartmentIDs = $this->Departments->find('all')->select(['ids'=>'GROUP_CONCAT(id)'])->where(['business_unit_id'=>$user_organisation_id, 'status'=>0])->hydrate(false)->toArray();
                $DepartmentIDs = $this->Departments->find('all')->select(['ids'=>'GROUP_CONCAT(id)'])->hydrate(false)->toArray();
                $DepartmentIDs = (!empty($DepartmentIDs) && isset($DepartmentIDs[0]['ids']))?$DepartmentIDs[0]['ids']:'';                 
                $options['Orders.department in'] = explode(',',$DepartmentIDs);
                $options_for_normal_query[] = "Orders.department in (".$DepartmentIDs.")"; 
                //Uncomment this code for new functionality    
                /** Get All orders of the requester's organisation : 20200630 */

                if (empty($this->request->query('clear'))) {
                    if (empty($this->request->query)) {
                        //$options['Orders.department'] = $user['department'];
                        //$options['Orders.created_by'] = $user['id'];
                    }
                }


                if ($user['user_role_id'] == 2) { // Internal Registrant
                    if (empty($this->request->query('clear'))) {
                        if (empty($this->request->query)) {
                            //$options['Orders.engineer_in_charge'] =  $user['id'];
                        }
                    }
                }
            }

            /*
              if ($user['business_unit'] == 1) {
              //'business_unit','department','public','TEL','user','tel_strictly_confidential','tel_confidential','individual'
              $options['Orders.confidential_level IN'] = array('TEL', 'public', 'tel_strictly_confidential', 'tel_confidential');
              } else {
              $options['Orders.confidential_level IN'] = array('public');
              } */

            //$organization = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['id' => $user['business_unit'], 'status !=' => 2])->hydrate(false)->toArray();
            //$department = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['business_unit_id' => $user['business_unit'], 'status !=' => 2])->hydrate(false)->toArray();
            /* $requestor_array = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
              return $row['first_name'] . ' ' . $row['last_name'];
              }])->where(['status' => 0, 'business_unit' => $current_user['business_unit']])->hydrate(false)->toArray(); */
        } else {
            /* $requestor_array = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
              return $row['first_name'] . ' ' . $row['last_name'];
              }])->where(['status' => 0])->hydrate(false)->toArray(); */
            //$organization = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['status !=' => 2])->hydrate(false)->toArray();
            // $department = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['status !=' => 2])->hydrate(false)->toArray();
        }
        //$organization = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['status !=' => 2])->order(['BusinessUnits.name' => 'name'])->hydrate(false)->toArray();
        $organization = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'abbreviated_name'])->where(['status !=' => 2])->order(['BusinessUnits.abbreviated_name' => 'asc'])->hydrate(false)->toArray();
        
        //$querystring = $this->request->getUri()->getQuery();
        $queryArray = $this->request->query();
        $session = $this->request->session();
        if(!empty($queryArray)){            
            $session->write('search_history.order_listing', $queryArray);
        }else{
            $session->delete('search_history.order_listing');
        }
        $session = $this->request->session()->read('search_history');
        //pr($session);
        $requestor_array = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                        return $row['first_name'] . ' ' . $row['last_name'];
                    }])->where(['status' => 0])->order(['Users.first_name' => 'asc'])->hydrate(false)->toArray();
//        $owner_array = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
//                        return $row['first_name'] . ' ' . $row['last_name'];
//                    }])->where(['status' => 0, 'user_role_id' => 2])->order(['Users.first_name' => 'asc'])->hydrate(false)->toArray();  //ucomment for live user role query
                    
        $owner_array = $this->Roleusers->find('list', ['keyField' => 'user_id', 'valueField' => function($row) {
                return $row['user']['first_name'] . ' ' . $row['user']['last_name'];
            }])->where(['Users.status' => 0, 'role_id' => 2])->contain(['Users'])->order(['Users.first_name' => 'asc'])->hydrate(false)->toArray(); //user role query changes        
//        pr($owner_array);
//        die();
        $search_organization = '';
        $condition_for_normal_query = [];
        if (empty($this->request->query('clear'))) {
            if($this->request->query('site_id')){
                $searchordersiteid = $this->request->query('site_id');                                
//                pr($searchordersiteid);
                $searchordersiteids  = implode(',', $searchordersiteid);
//                echo $searchordersiteids;
                $condition_for_normal_query[] = 'Orders.site_id IN ('.$searchordersiteids.')';
                $condition['Orders.site_id IN']  = $searchordersiteid;
            }
           else{
            if(!isset($_GET['site_id'])){ 
            /** Fixed site id as per logged in user */                
            $searchordersiteid  = $this->logged_in_user_site_id();
            if($searchordersiteid>0){
            $condition_for_normal_query[] = 'Orders.site_id IN ('.$searchordersiteid.')';
            $condition['Orders.site_id IN']  = $searchordersiteid;
            }
            /** Fixed site id as per logged in user */
            }
        } 
            if ($this->request->query('search_program')) {
                $search_program = $this->request->query('search_program');
                $condition_for_normal_query[] = 'Orders.program LIKE '."'".$search_program."'";
                $condition['Orders.program LIKE'] = '%' . trim($search_program) . '%';
            }


            if ($this->request->query('search_project')) {
                $search_project = $this->request->query('search_project');
                $condition_for_normal_query[] = 'Orders.project LIKE '."'".$search_project."'";
                $condition['Orders.project LIKE'] = '%' . trim($search_project) . '%';
            }

            if (!empty($this->request->query('requestor'))) {
                $requestor = $this->request->query('requestor');
                $condition_for_normal_query[] = 'Orders.created_by = '."'".$requestor."'";
                $condition['Orders.created_by'] = trim($requestor);
            } else if (array_key_exists("requestor", $this->request->query())) {
                $requestor = $this->request->query('requestor');
            }

            if ($this->request->query('owner')) {
                $owner = $this->request->query('owner');
                $condition_for_normal_query[] = 'Orders.engineer_in_charge = '."'".$owner."'";
                $condition['Orders.engineer_in_charge'] = trim($owner);
            }

            if ($this->request->query('search_requestdate')) {
                $search_requestdate = $this->request->query('search_requestdate');
                $condition_for_normal_query[] = 'Orders.created LIKE '."'".$search_requestdate."'";
                $condition['Orders.created LIKE'] = '%' . $search_requestdate . '%';
            }

            if ($this->request->query('search_orderid')) {
                $search_orderid = $this->request->query('search_orderid');
                $condition_for_normal_query[] = 'Orders.request_id LIKE '."'".$search_orderid."'";
                $condition['OR'] = ['Orders.request_id LIKE' =>'%' . trim($search_orderid) . '%', 'Orders.prev_req_id LIKE' =>  '%' . trim($search_orderid) . '%'];
                //$condition['Orders.request_id LIKE'] = '%' . trim($search_orderid) . '%';
                //$condition['Orders.prev_req_id LIKE'] = '%' . trim($search_orderid) . '%';
            }
            if ($this->request->query('orderstatus')) {
                $orderstatus = $this->request->query('orderstatus');
                $condition_for_normal_query[] = 'Orders.status = '."'".$orderstatus."'";
                $condition['Orders.status'] = trim($orderstatus);
            }
            $search_organization = $search_department = '';
            $searchstatus = 0; //default
            if ($this->request->query('status') || ($this->request->query('status') == '0')) {
                $searchstatus = $this->request->query('status');
                if($searchstatus == 2){
                    $departmentCondition['Departments.status !='] = $searchstatus;
                }else{
                    $departmentCondition['Departments.status'] = $searchstatus;
                }
            }
            if ($this->request->query('search_organization')) {
                $search_organization = $this->request->query('search_organization');
                $condition_for_normal_query[] = 'Users.business_unit = '."'".$search_organization."'";
                $departmentCondition['Departments.business_unit_id'] = $search_organization;
                $condition['Users.business_unit'] = trim($search_organization);
                $sortedDepartments = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'abbreviated_name'])->where($departmentCondition)->hydrate(false)->toArray();
//                $sortedDepartments = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'abbreviated_name'])->where(['Departments.business_unit_id' => $search_organization,'Departments.status != ' => 2])->hydrate(false)->toArray();
            } else if (array_key_exists("search_organization", $this->request->query())) {
                $search_organization = $this->request->query('search_organization');
                $departmentCondition['Departments.business_unit_id'] = $search_organization;
                $sortedDepartments = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'abbreviated_name'])->where($departmentCondition)->hydrate(false)->toArray();
//                $sortedDepartments = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'abbreviated_name'])->where(['Departments.business_unit_id' => $search_organization,'Departments.status !=' => 2])->hydrate(false)->toArray();
            }

            if ($this->request->query('search_department') && $this->request->query('search_organization')) {
                $search_department = $this->request->query('search_department');
                $condition['Orders.department'] = trim($search_department);
                $condition_for_normal_query[] = 'Orders.department = '."'".$search_department."'";
            } else if (array_key_exists("search_department", $this->request->query())) {
                $search_department = $this->request->query('search_department');
            }
            /* else if(!in_array($user['user_role_id'], array(1,5,2,3))){
              $condition['Orders.department'] = ($user['department']) ? $user['department'] : "";
              } */
        }
        //$department = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['status !=' => 2,'business_unit_id' => $search_organization])->hydrate(false)->toArray();
        $department = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'abbreviated_name'])->where(['status !=' => 2])->hydrate(false)->toArray();
        if ($user['user_role_id'] == 4) {
            $condition['Orders.status IN'] = Configure::read('accountant_status_array');
            $accountant_status_array = Configure::read('accountant_status_array');
            $accountant_status_arrays  = implode(',', $accountant_status_array);
            $condition_for_normal_query[] = 'Orders.status IN ('.$accountant_status_arrays.')';
        }
        //pr($condition); pr($options); die;
//        $pendingOrders = $this->Orders->find('all', [
//                    'contain' => ['Users','UsersLeft']
//                ])->where(['Orders.status IN' => $pending_order, 'is_deleted' => 0])->Where(array('AND' => $condition))->Where(array('OR' => $options))->order(['Orders.status', 'Orders.created' => 'desc'])->hydrate(false)->toArray();
        //pr($pendingOrders);                                                                                                                       //'FIELD(Orders.engineer_in_charge, "draft_order", "pending_wafer_service_approval") DESC'
                                                                                                                                    //$this->Login->find('all', array('order'=>array('FIELD(Login.profile_type, "basic", "premium") DESC'))); //->order(['(Orders.engineer_in_charge IS NULL)' => 'desc', 'Orders.status', 'Orders.modified' => 'asc'])
        $pendingOrders_old = $this->Orders->find('all', [
                    'contain' => ['Users', 'UsersLeft', 'RequiredDocuments','Sites'=> function($q) { return $q->select(['id','site_name','flag']); }]
                ])->where(['Orders.status IN' => $pending_order, 'is_deleted' => 0])->Where(array('AND' => $condition))->Where(array('OR' => $options))->order(
                ['FIELD(Orders.status,"denied_order") ASC',
                '(Orders.engineer_in_charge IS NULL)' => 'desc',
                'FIELD(Orders.status,'.$pending_order_for_status.') ASC', 
                'FIELD(Orders.status,"pending_start") DESC', '(CASE WHEN Orders.status="pending_start" THEN Orders.committed_delivery_date END) ASC'])->hydrate(false)->toArray();

        //pr($pendingOrders_old);
        $this->loadModel('OrderHistory');

        //$time_for_avg = $this->OrderHistory->find()->select('time_for_avg')->where(['order_id' => 1355, 'status'=>'draft_order', 'avg_inc_flag' => 1])->hydrate(false)->toArray();
        //$curr_status_time =$this->dateDifference(date('Y-m-d H:i:s',strtotime($time_for_avg[0]['time_for_avg'])),date('Y-m-d H:i:s'));

        $pendingOrders = array();
        if (!empty($pendingOrders_old)) {
            foreach ($pendingOrders_old as $pendingOrder) {
                $revision = $this->OrderHistory->find()->where(['order_id' => $pendingOrder['id'], 'revision' => 1])->hydrate(false)->toArray();
                $totalversion = $this->OrderHistory->find()->where(['order_id' => $pendingOrder['id']])->order(['OrderHistory.id' => 'desc'])->hydrate(false)->toArray();
                if(count($totalversion) > 0){
                    foreach($totalversion as $singleversion){
                        $curr_status_time = "--";
                        if($singleversion['status'] == $pendingOrder['status']  && $singleversion['avg_inc_flag'] == 1){
                            $curr_status_time =$this->Custom->dateDifference(date('Y-m-d H:i:s',strtotime($singleversion['time_for_avg'])),date('Y-m-d H:i:s'));
                            break;
                        }
                     }
                 }else{
                    $curr_status_time = "--";
                 }
                 
                 
                //$pendings = $this->OrderHistory->find()->contain(['UsersLeft' => function($q){ return $q->where(['user_role_id' => '2']);}])->where(['order_id' => $pendingOrder['id']])->hydrate(false)->toArray();
                //pr($pendings);
                /* $i = '';
                if(!empty($pendings)){
                    foreach($pendings as $pending){
                       //pr($pending);
                       if(isset($pending['user']) && !empty($pending['user'])){
                            $i++;
                        }
                    }

                }
                $pendingOrder['version'] = $i;*/

                $pendingOrder['version'] = count($revision);
                $pendingOrder['total_version'] = count($totalversion);
                $pendingOrder['curr_status_time'] = $curr_status_time;

                $pendingOrders[] = $pendingOrder;
            }
        }
        //pr($pendingOrders);
        $processingOrders_old = $this->Orders->find('all', [
                    'contain' => ['Users', 'UsersLeft', 'RecipeGroups', 'OrderDetails', 'RequiredDocuments','Sites'=> function($q) { return $q->select(['id','site_name','flag']); }]
                ])->where(['Orders.status IN' => $processing_order, 'is_deleted' => 0])->Where(array('AND' => $condition))->Where(array('OR' => $options))->order(['(Orders.engineer_in_charge IS NULL)' => 'desc','FIELD(Orders.status,'.$processing_order_for_status.') ASC'])->hydrate(false)->toArray();
        $processingOrders = array();
        if (!empty($processingOrders_old)) {
            foreach ($processingOrders_old as $processingOrder) {
                $revision = $this->OrderHistory->find()->where(['order_id' => $processingOrder['id'], 'revision' => 1])->hydrate(false)->toArray();
                $totalversion = $this->OrderHistory->find()->where(['order_id' => $processingOrder['id']])->order(['OrderHistory.id' => 'desc'])->hydrate(false)->toArray();
                
                if(count($totalversion) > 0){
                  foreach($totalversion as $singleversion){
                    $curr_status_time = "--";
                    if($singleversion['status'] == $processingOrder['status']  && $singleversion['avg_inc_flag'] == 1){
                        $curr_status_time =$this->Custom->dateDifference(date('Y-m-d H:i:s',strtotime($singleversion['time_for_avg'])),date('Y-m-d H:i:s'));
                        break;
                    }
                  }     
                 }else{
                    $curr_status_time = "--";
                 }
                
                $processingOrder['version'] = count($revision);
                $processingOrder['total_version'] = count($totalversion);
                $processingOrder['curr_status_time'] = $curr_status_time;
                $processingOrders[] = $processingOrder;
            }
        }
        
        $historyTable = "(SELECT * FROM ( SELECT id his_id, order_id, request_id, created created_his, status status_his FROM worldwaferdb_history.order_history WHERE status IN ('complete_processing','pending_shipping') ORDER BY FIELD(status, 'complete_processing') DESC LIMIT 18446744073709551615 ) AS ord_his GROUP BY order_id )";

        $completedOrders_old = $this->Orders->find('all')
        ->contain([
            'Users',
            'UsersLeft',
            'Sites'=> function($q) { 
                return $q->select(['id','site_name','flag']); 
            }
        ])
        ->join([
            'ord_his' => [
                'table' => $historyTable,
                'type' => 'left',
                'conditions' => 'ord_his.order_id = Orders.id',                    
            ]
        ])
        ->where([
            'Orders.status IN' => $completed_order, 
            'is_deleted' => 0
        ])
        ->Where(array('AND' => $condition))
        ->Where(array('OR' => $options))
        ->order([
            'FIELD(Orders.status,"pending_shipping", "shipped", "order_received")',
            'Orders.shipped_date' => 'desc',
            'ord_his.created_his' => 'desc',
            '(Orders.engineer_in_charge IS NULL)' => 'desc'
        ])->limit(25)->hydrate(false)->toArray();
        
        /* raw query
        $completed_order_for_normal_query = join("', '", $completed_order);
        $conn = ConnectionManager::get('default');
        //$sql_postpone = "SELECT * FROM  `testing_table1` WHERE  `4` LIKE  '" . $data['request_id'] . "' LIMIT 1";
        $sql_postpone = "SELECT Orders.id id,Orders.request_id, Orders.status,order_type,expidite_flag,order_chargeable,desired_date,po_recived,program,shipped_date,wafer_count,Orders.created,Orders.created_by,Orders.document,UsersLeft.first_name,UsersLeft.last_name,Users.first_name users_first_name,Users.last_name users_last_name,s.flag flag,s.site_name,Users.approver_manager FROM orders Orders LEFT JOIN 
            (SELECT * FROM ( SELECT id his_id, order_id, request_id, created created_his, status status_his FROM worldwaferdb_history.order_history 
            WHERE status IN ('complete_processing','pending_shipping') ORDER BY FIELD(status, 'complete_processing') DESC LIMIT 18446744073709551615 )
            AS ord_his GROUP BY order_id ) ord_his ON ord_his.order_id = Orders.id INNER JOIN users Users ON Users.id = Orders.created_by INNER JOIN sites 
            s ON s.id = Orders.site_id LEFT JOIN users UsersLeft ON UsersLeft.id = Orders.engineer_in_charge WHERE Orders.status IN 
            ('".$completed_order_for_normal_query."') AND Orders.is_deleted = 0 ";

        if(!empty($condition_for_normal_query)){                      
            $sql_postpone .="AND (". implode(' AND ', $condition_for_normal_query).")"; 
        }
        if(!empty($options_for_normal_query)){
            $options_for_normal_query = join("', '", $options);
            $sql_postpone .="OR ('".implode(' AND ', $options_for_normal_query)."')"; 
        }

        $sql_postpone .= "ORDER BY FIELD(Orders.status, 'pending_shipping', 'shipped', 'order_received') , 
            Orders.shipped_date DESC , ord_his.created_his DESC, Orders.engineer_in_charge IS NULL DESC LIMIT 25";
        $stmt = $conn->execute($sql_postpone);
        $completedOrders_old = $stmt->fetchAll('assoc');
//        pr($getdata); */
        
        /* main query 
//        $completedOrders_old = $this->Orders->find('all', ['limit' => 25,
//                    'contain' => ['Users','UsersLeft','Sites'=> function($q) { return $q->select(['id','site_name','flag']); }]
//                ])->where(['Orders.status IN' => $completed_order, 'is_deleted' => 0])->Where(array('AND' => $condition))->Where(array('OR' => $options))->order(['FIELD(Orders.status,"pending_shipping") desc','(Orders.processing_complete_date)' => 'desc','(Orders.shipped_date)' => 'desc','(Orders.engineer_in_charge IS NULL)' => 'desc'])->hydrate(false)->toArray();
                //])->where(['Orders.status IN' => $completed_order, 'is_deleted' => 0])->Where(array('AND' => $condition))->Where(array('OR' => $options))->order(['(Orders.shipped_date)' => 'desc','(Orders.engineer_in_charge IS NULL)' => 'desc','FIELD(Orders.status,'.$completed_order_for_status.') ASC'])->hydrate(false)->toArray();
        //pr($completedOrders_old); */
        $completedOrders = array();
        if (!empty($completedOrders_old)) {
            foreach ($completedOrders_old as $completedOrder) {
                $revision = $this->OrderHistory->find()->where(['order_id' => $completedOrder['id'], 'revision' => 1])->hydrate(false)->toArray();
                $totalversion = $this->OrderHistory->find()->where(['order_id' => $completedOrder['id']])->order(['OrderHistory.id' => 'desc'])->hydrate(false)->toArray();
                
                if(count($totalversion) > 0){
                  foreach($totalversion as $singleversion){
                    $curr_status_time = "--";
                    if($singleversion['status'] == $completedOrder['status']  && $singleversion['avg_inc_flag'] == 1){
                        $curr_status_time =$this->Custom->dateDifference(date('Y-m-d H:i:s',strtotime($singleversion['time_for_avg'])),date('Y-m-d H:i:s'));
                        break;
                    }
                  }
                 }else{
                    $curr_status_time = "--";
                 }
                               
                $processing_complete_date_by_status = '';
                $completedatebyhistory = $this->OrderHistory->find()->where(['order_id' => $completedOrder['id'], 'status' => 'complete_processing'])->limit(1)->hydrate(false)->toArray();
                $completedatebyhistory1 = $this->OrderHistory->find()->where(['order_id' => $completedOrder['id'], 'status' => 'pending_shipping'])->limit(1)->hydrate(false)->toArray();
                if (!empty($completedatebyhistory)) {
                    //echo $completedatebyhistory[0]['id'].'--';
                    //echo "hey".$completedatebyhistory[0]['order_id'].'<br>';
                    $processing_complete_date_by_status = $completedatebyhistory[0]['created'];
                } else if (!empty($completedatebyhistory1)) {
                    //echo $completedatebyhistory1[0]['id'].'--';
                    //echo "hello".$completedatebyhistory1[0]['order_id'].'<br>';
                    $processing_complete_date_by_status = $completedatebyhistory1[0]['created'];
                }
                $completedOrder['processing_complete_date_by_status'] = $processing_complete_date_by_status;
                $completedOrder['version'] = count($revision);
                $completedOrder['total_version'] = count($totalversion);
                $completedOrder['curr_status_time'] = $curr_status_time;
                $completedOrders[] = $completedOrder;
            }
        }
        
        $cancelledOrders_old = $this->Orders->find('all', ['limit' => 25,
                    'contain' => ['Users', 'UsersLeft', 'RequiredDocuments','Sites'=> function($q) { return $q->select(['id','site_name','flag']); }]
                ])->where(['Orders.status IN' => $cancelled_order, 'is_deleted' => 0])->Where(array('AND' => $condition))->Where(array('OR' => $options))->order(['(Orders.engineer_in_charge IS NULL)' => 'desc','FIELD(Orders.status,'.$cancelled_order_for_status.') ASC'])->hydrate(false)->toArray();
        $cancelledOrders = array();
        if (!empty($cancelledOrders_old)) {
            foreach ($cancelledOrders_old as $cancelledOrder) {
                $revision = $this->OrderHistory->find()->where(['order_id' => $cancelledOrder['id'], 'revision' => 1])->hydrate(false)->toArray();
                $totalversion = $this->OrderHistory->find()->where(['order_id' => $cancelledOrder['id']])->order(['OrderHistory.id' => 'desc'])->hydrate(false)->toArray();
                
                if(count($totalversion) > 0){
                   foreach($totalversion as $singleversion){
                    $curr_status_time = "--";
                    if($singleversion['status'] == $cancelledOrder['status']  && $singleversion['avg_inc_flag'] == 1){
                        $curr_status_time =$this->Custom->dateDifference(date('Y-m-d H:i:s',strtotime($singleversion['time_for_avg'])),date('Y-m-d H:i:s'));
                        break;
                    }
                   } 
                 }else{
                    $curr_status_time = "--";
                 }
                                

                $cancelledOrder['version'] = count($revision);
                $cancelledOrder['total_version'] = count($totalversion);
                $cancelledOrder['curr_status_time'] = $curr_status_time;
                $cancelledOrders[] = $cancelledOrder;
            }
        }
        //pr($cancelledOrders);
        $site_url = Configure::read('site_url');
        $this->set(compact('searchordersiteid','billback_order_type','internal_registrant_status','status_japan','japan_id','condition','pending_wafer_status', 'accountant_status', 'site_url', 'noncharge_status', 'orderstatus', 'owner', 'owner_array', 'search_requestdate', 'search_orderid', 'search_organization', 'search_department', 'organization', 'department', 'search_program', 'search_project', 'requestor', 'requestor_array', 'orders', 'getengineerincharge', 'getinternalpriority', 'getexternalpriority', 'searchinternalpriority', 'searchexternalpriority', 'searchengineerincharge', 'pendingOrders', 'processingOrders', 'completedOrders', 'cancelledOrders', 'status','sortedDepartments','getstatus','searchstatus'));

        $this->set('_serialize', ['orders']);
    }

    public function ordersExport() {
        $user = $this->Auth->user();
        $user_role_id = $user['user_role_id'];
        //$pending_order = Configure::read('pending_order');
        $access = Configure::read('export_menu_access');
        $condition = array();
        $this->loadModel('Users');
        $this->loadModel('Roleusers');
        $this->loadModel('Departments');
        $requestor_array = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
            return $row['first_name'] . ' ' . $row['last_name'];
        }])->where(['status' => 0])->order(['Users.first_name' => 'asc'])->hydrate(false)->toArray(); 
        $organization = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'abbreviated_name'])->where(['status !=' => 2])->hydrate(false)->toArray();

        $owner_array = $this->Roleusers->find('list', ['keyField' => 'user_id', 'valueField' => function($row) {
            return $row['user']['first_name'] . ' ' . $row['user']['last_name'];
            }])->where(['Users.status' => 0, 'role_id' => 2])->contain(['Users'])->order(['Users.first_name' => 'asc'])->hydrate(false)->toArray();
            $queryArray = $this->request->query();
            $session = $this->request->session();
            if(!empty($queryArray)){            
                $session->write('search_history.export_order_listing', $queryArray);
            }else{
                $session->delete('search_history.export_order_listing');
            }
        $session = $this->request->session()->read('search_history');
        $search_requestdate_from = '';
        $search_requestdate_to = '';
            if (empty($this->request->query('clear'))) {
                if($this->request->query('site_id')){
                    $searchordersiteid = $this->request->query('site_id');                                
    //                pr($searchordersiteid);
                    $searchordersiteids  = implode(',', $searchordersiteid);
    //                echo $searchordersiteids;
                    $condition_for_normal_query[] = 'Orders.site_id IN ('.$searchordersiteids.')';
                    $condition['Orders.site_id IN']  = $searchordersiteid;
                }
               else{
                if(!isset($_GET['site_id'])){ 
                /** Fixed site id as per logged in user */                
                $searchordersiteid  = $this->logged_in_user_site_id();
                if($searchordersiteid>0){
                $condition_for_normal_query[] = 'Orders.site_id IN ('.$searchordersiteid.')';
                $condition['Orders.site_id IN']  = $searchordersiteid;
                }
                /** Fixed site id as per logged in user */
                }
            } 
                if ($this->request->query('search_program')) {
                    $search_program = $this->request->query('search_program');
                    $condition_for_normal_query[] = 'Orders.program LIKE '."'".$search_program."'";
                    $condition['Orders.program LIKE'] = '%' . trim($search_program) . '%';
                }
    
    
                if ($this->request->query('search_project')) {
                    $search_project = $this->request->query('search_project');
                    $condition_for_normal_query[] = 'Orders.project LIKE '."'".$search_project."'";
                    $condition['Orders.project LIKE'] = '%' . trim($search_project) . '%';
                }
    
                if (!empty($this->request->query('requestor'))) {
                    $requestor = $this->request->query('requestor');
                    $condition_for_normal_query[] = 'Orders.created_by = '."'".$requestor."'";
                    $condition['Orders.created_by'] = trim($requestor);
                } else if (array_key_exists("requestor", $this->request->query())) {
                    $requestor = $this->request->query('requestor');
                }
    
                if ($this->request->query('owner')) {
                    $owner = $this->request->query('owner');
                    $condition_for_normal_query[] = 'Orders.engineer_in_charge = '."'".$owner."'";
                    $condition['Orders.engineer_in_charge'] = trim($owner);
                }
    
                if ($this->request->query('search_requestdate')) {
                    $search_requestdate = $this->request->query('search_requestdate');
                    $condition_for_normal_query[] = 'Orders.created LIKE '."'".$search_requestdate."'";
                    $condition['Orders.created LIKE'] = '%' . $search_requestdate . '%';
                }
    
                if ($this->request->query('search_orderid')) {
                    $search_orderid = $this->request->query('search_orderid');
                    $condition_for_normal_query[] = 'Orders.request_id LIKE '."'".$search_orderid."'";
                    $condition['OR'] = ['Orders.request_id LIKE' =>'%' . trim($search_orderid) . '%', 'Orders.prev_req_id LIKE' =>  '%' . trim($search_orderid) . '%'];
                    //$condition['Orders.request_id LIKE'] = '%' . trim($search_orderid) . '%';
                    //$condition['Orders.prev_req_id LIKE'] = '%' . trim($search_orderid) . '%';
                }
                if ($this->request->query('orderstatus')) {
                    $orderstatus = $this->request->query('orderstatus');
                    $condition_for_normal_query[] = 'Orders.status = '."'".$orderstatus."'";
                    $condition['Orders.status'] = trim($orderstatus);
                }
                $search_requestdate_from = $this->request->query['search_requestdate_from'] ?? ""; 
                $search_requestdate_to = $this->request->query['search_requestdate_to'] ?? ""; 

                if ($search_requestdate_from != "" ||  $search_requestdate_to != "") {
                    if(!empty($search_requestdate_from))
                    {
                    $parts = explode('-',$search_requestdate_from);
                    $search_requestdate_from_changed = $parts[2] . '-' . $parts[0] . '-' . $parts[1];
                    if($search_requestdate_from_changed != ""){
                        $condition['Orders.created >='] = $search_requestdate_from_changed." 00:00:00";   
                      }
                    }
                    if(!empty($search_requestdate_to))
                    {
                    $parts = explode('-',$search_requestdate_to);
                    $search_requestdate_to_changed = $parts[2] . '-' . $parts[0] . '-' . $parts[1];
                    if($search_requestdate_to_changed != ""){
                        $condition['Orders.created <='] = $search_requestdate_to_changed." 23:59:59";   
                    }
                    }
                    
                   
                    
                }
                $search_organization = $search_department = '';
                if ($this->request->query('search_organization')) {
                    $search_organization = $this->request->query('search_organization');
                    $condition_for_normal_query[] = 'Users.business_unit = '."'".$search_organization."'";
                    $condition['Users.business_unit'] = trim($search_organization);
                    $sortedDepartments = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'abbreviated_name'])->where(['Departments.business_unit_id' => $search_organization,'Departments.status !=' => 2])->hydrate(false)->toArray();
                } else if (array_key_exists("search_organization", $this->request->query())) {
                    $search_organization = $this->request->query('search_organization');
                    $sortedDepartments = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'abbreviated_name'])->where(['Departments.business_unit_id' => $search_organization,'Departments.status !=' => 2])->hydrate(false)->toArray();
                }
    
                if ($this->request->query('search_department')) {
                    $search_department = $this->request->query('search_department');
                    $condition['Orders.department'] = trim($search_department);
                    $condition_for_normal_query[] = 'Orders.department = '."'".$search_department."'";
                } else if (array_key_exists("search_department", $this->request->query())) {
                    $search_department = $this->request->query('search_department');
                }
                /* else if(!in_array($user['user_role_id'], array(1,5,2,3))){
                  $condition['Orders.department'] = ($user['department']) ? $user['department'] : "";
                  } */
            }
            //$department = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['status !=' => 2,'business_unit_id' => $search_organization])->hydrate(false)->toArray();
            $department = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['status !=' => 2])->hydrate(false)->toArray();
            if ($user['user_role_id'] == 4) {
                $condition['Orders.status IN'] = Configure::read('accountant_status_array');
                $accountant_status_array = Configure::read('accountant_status_array');
                $accountant_status_arrays  = implode(',', $accountant_status_array);
                $condition_for_normal_query[] = 'Orders.status IN ('.$accountant_status_arrays.')';
            }

        
        
        
            if (in_array($user_role_id, $access)) {
            //$this->loadModel('OrderDetails');
            //$condition['RecipeGroups.status'] = 1;OrderLotDetails
            //$orders = $this->Orders->find()->contain(['Users','UsersLeft','WaferTypesLeft','OrderDetails' => function($q){ return $q->contain(['OrderLotDetails','Recipes']);}])->where(['Orders.status IN' => $pending_order, 'is_deleted' => 0])->where($condition)->order(['Orders.id'=> 'ASC'])->hydrate(false)->toArray();
            //$orders = $this->OrderDetails->find()->contain(['OrderLotDetails','Recipes','Orders' => function($q){ return $q->contain(['WaferTypesLeft','UsersLeft','Users']);}])->where(['Orders.status IN' => $pending_order, 'is_deleted' => 0])->where($condition)->order(['Orders.id'=> 'ASC'])->hydrate(false)->toArray();
            //echo count($orders);
            //pr($orders);
            //die();
            $orders = '';
        } else {
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(['action' => 'index']);
        }
        $template = ($this->request->query('select_template')) ?$this->request->query('template') : 0;
        
        $this->set(compact('orders','requestor_array','organization','condition','searchordersiteid','requestor','orderstatus', 'owner', 'owner_array', 'search_requestdate', 'search_orderid', 'search_organization', 'search_department', 'organization', 'department', 'search_program', 'search_project','search_requestdate_from','search_requestdate_to','sortedDepartments','template'));
    }

    function orderIdExport($orderId){
        $japan_id = Configure::read('japan_id');

        $this->loadModel('OrderDetails');

        // $orderId = 1210;

        $condition = array(
            'Orders.id' => $orderId
        );
        $data = $this->OrderDetails->find()
            ->contain([
                'OrderLotDetails',
                'RecipesLeft'=>function($q){
                    return $q->contain(['ToolsLeft','Sites']);
                },
                'Orders' => function($q) {
                    return $q->contain(['WaferTypesLeft', 'UsersLeft', 'Users','Users.BusinessUnits', 'BusinessUnitsLeft', 'DepartmentsLeft']);
                }
            ])
            ->where(['is_deleted' => 0])
            ->where($condition)
            ->hydrate(false)->toArray();

        // pr($data); exit;
//        pr($data);
//        die();
        $request_id = "";
        $columns = array();
        if(!empty($data)):
        foreach ($data as $rows) {
            $request_id = $rows['order']['request_id'];
            $nestedData = array();
            /** New data */
            $nestedData[] = $rows['order']['id'];
            $nestedData[] = $rows['order']['program'];
            $nestedData[] = date("m/d/Y", strtotime($rows['order']['created']));
            $nestedData[] = $rows['order']['request_id'];
            $nestedData[] = $rows['order']['user']['BusinessUnits']['name'] ?: null;
            $nestedData[] = $rows['order']['Departments']['name'];
            $nestedData[] = trim(preg_replace('/\s\s+/', ' ', $rows['order']['project']));
            $nestedData[] = $rows['order']['user']['employee_id'];
            $nestedData[] = $rows['order']['user']['email'];
            $nestedData[] = $rows['order']['user']['first_name'] . ' ' . $rows['order']['user']['last_name'];
            $nestedData[] = $rows['order']['engineer']['first_name'] . ' ' . $rows['order']['engineer']['last_name'];
            $nestedData[] = ($rows['order']['expidite_flag'] == 0 ) ? "No" : "YES";
            $nestedData[] = $rows['order']['confidential_level'];
            $nestedData[] = ($rows['order']['desired_date']) ? date("m/d/Y", strtotime($rows['order']['desired_date'])) : "";
            $nestedData[] = ($rows['order']['committed_delivery_date']) ? date("m/d/Y", strtotime($rows['order']['committed_delivery_date'])) : "";
            $nestedData[] = ($rows['order']['internal_priority'] == 0) ? "Normal" : ($rows['order']['internal_priority'] == 1 ? "Medium" : "High");
            $nestedData[] = trim(preg_replace('/\s\s+/', ' ', $rows['order']['shipping_to']));;
            $nestedData[] = ($rows['order']['wafer_provided_by'] == 0) ? "Customer" : "TTCA Albany";
            $nestedData[] = $rows['order']['WaferTypes']['wafer_type'] ?: null;
            $nestedData[] = $rows['order']['stakeholders'];
            $nestedData[] = $rows['order']['coming_from'];
            $nestedData[] = $rows['Recipes']['process_step'];
            $nestedData[] = $rows['Recipes']['recipe_name'];
            $nestedData[] = $rows['Recipes']['work_order'];
            $nestedData[] = $rows['Recipes']['recipeid'];
            $waferCount = 0;
            for($i=1; $i <= 25; $i++){
                if(isset($rows['s'.$i])){
                    $nestedData[] = $rows['s'.$i];
                    $waferCount += ($rows['s'.$i] == 1) ? 1 : 0;
                } 
            }
            $nestedData[] = $waferCount;
            $nestedData[] = $rows['order_lot_detail']['lot_id'];
            $nestedData[] = $rows['tool_cost'];
            if(in_array($rows['Recipes']['site']['id'], $japan_id)){
                $nestedData[] = $rows['Recipes']['Tools']['tool_name'];
                $nestedData[] = $rows['Recipes']['Tools']['hex_id'];
            }else{
                $nestedData[] = $rows['Recipes']['Tools']['tool_name'];
                $nestedData[] = $rows['Recipes']['Tools']['hex_id'];
            }
            
            //$nestedData[] = (in_array($rows['Recipes']['site']['id'], $japan_id)) ? $rows['Recipes']['Tools']['tool_name'] : $rows['Recipes']['Tools']['hex_id'];
            $nestedData[] = ($waferCount * $rows['tool_cost']);
            $nestedData[] = $rows['Recipes']['site']['currency_symbol'];
            $nestedData[] = $url = Router::url([
                'controller' => 'Orders',
                'action' => 'edit',
                $orderId,
            ], true);

            $columns[] = $nestedData;
        }
        else:

            $data = $this->Orders->find()
            ->contain([
                'OrderDetails' => function($q){
                    return $q->contain([
                        'OrderLotDetails',
                        'RecipesLeft'=>function($q){
                            return $q->contain(['ToolsLeft','Sites']);
                        }
                    ]);
                },
                'WaferTypesLeft',
                'UsersLeft',
                'Users',
                'Users.BusinessUnits',
                'BusinessUnitsLeft',
                'DepartmentsLeft'
            ])
            ->where(['is_deleted' => 0])
            ->where($condition)
            ->hydrate(false)->toArray();
//        pr($data);
//        die();
        
        // exit;
        $columns = array();
        if(!empty($data)):
        foreach ($data as $rows) {
            $request_id = $rows['request_id'];
            $nestedData = array();
            /** New data */
            $nestedData[] = $rows['id'];
            $nestedData[] = $rows['program'];
            $nestedData[] = date("m/d/Y", strtotime($rows['created']));
            $nestedData[] = $rows['request_id'];
            $nestedData[] = $rows['user']['BusinessUnits']['name'] ?: null;
            $nestedData[] = $rows['Departments']['name'];
            $nestedData[] = trim(preg_replace('/\s\s+/', ' ', $rows['project']));
            $nestedData[] = $rows['user']['employee_id'];
            $nestedData[] = $rows['user']['email'];
            $nestedData[] = $rows['user']['first_name'] . ' ' . $rows['user']['last_name'];
            $nestedData[] = $rows['engineer']['first_name'] . ' ' . $rows['engineer']['last_name'];
            $nestedData[] = ($rows['expidite_flag'] == 0 ) ? "No" : "YES";
            $nestedData[] = $rows['confidential_level'];
            $nestedData[] = ($rows['desired_date']) ? date("m/d/Y", strtotime($rows['desired_date'])) : "";
            $nestedData[] = ($rows['committed_delivery_date']) ? date("m/d/Y", strtotime($rows['committed_delivery_date'])) : "";
            $nestedData[] = ($rows['internal_priority'] == 0) ? "Normal" : ($rows['internal_priority'] == 1 ? "Medium" : "High");
            $nestedData[] = trim(preg_replace('/\s\s+/', ' ', $rows['shipping_to']));;
            $nestedData[] = ($rows['wafer_provided_by'] == 0) ? "Customer" : "TTCA Albany";
            $nestedData[] = $rows['WaferTypes']['wafer_type'] ?: null;
            $nestedData[] = $rows['stakeholders'];
            $nestedData[] = $rows['coming_from'];
            if(!empty($rows['order_details']['Recipes'])){
                $nestedData[] = $rows['Recipes']['process_step'];
                $nestedData[] = $rows['Recipes']['recipe_name'];
                $nestedData[] = $rows['Recipes']['work_order'];
                $nestedData[] = $rows['Recipes']['recipeid'];
            } else {
                $nestedData[] = '';
                $nestedData[] = '';     
                $nestedData[] = '';
                $nestedData[] = '';
            }
            
            $waferCount = 0;
            for($i=1; $i <= 25; $i++){
                if(isset($rows['order_details']['s'.$i])){
                    $nestedData[] = $rows['order_details']['s'.$i];
                    $waferCount += ($rows['order_details']['s'.$i] == 1) ? 1 : 0;
                } else {
                    $nestedData[] = '';
                    $waferCount += 0;
                }
            }
            $nestedData[] = $waferCount;
            $nestedData[] = (isset($rows['order_details']['order_lot_detail'])) ? $rows['order_details']['order_lot_detail']['lot_id'] : '';
            $nestedData[] = (isset($rows['order_details']['tool_cost'])) ? $rows['order_details']['tool_cost'] : '';
            
            if(isset($rows['order_details']['Recipes'])){
                if(in_array($rows['order_details']['Recipes']['site']['id'], $japan_id)){
                    $nestedData[] = $rows['Recipes']['Tools']['tool_name'];
                    $nestedData[] = $rows['Recipes']['Tools']['hex_id'];
                }else{
                    $nestedData[] = $rows['Recipes']['Tools']['tool_name'];
                    $nestedData[] = $rows['Recipes']['Tools']['hex_id'];
                }
            }else{
                $nestedData[] = '';
                $nestedData[] = '';  
            }
            //die();
            //$nestedData[] = (isset($rows['order_details']['Recipes'])) ? (in_array($rows['order_details']['Recipes']['site']['id'], $japan_id)) ? $rows['Recipes']['Tools']['tool_name'] : $rows['Recipes']['Tools']['hex_id'] : '';
            
            $nestedData[] = (isset($rows['order_details']['tool_cost'])) ? ($waferCount * $rows['order_details']['tool_cost']) : '';
            $nestedData[] = (isset($rows['order_details']['Recipes'])) ? $rows['order_details']['Recipes']['site']['currency_symbol'] : '';
            $nestedData[] = $url = Router::url([
                'controller' => 'Orders',
                'action' => 'edit',
                $orderId,
            ], true);

            $columns[] = $nestedData;
        }
        endif;
        endif;

//        pr($columns); exit;
//        die();
        /** Generate Sample Sheet */
//        echo $request_id;
//        die();
            if($request_id){
                $fileName = $request_id;
            }else{
                $fileName = "order-export-".$orderId;
            }
            //$fileName = "order-export-".$orderId;
            $fileName = $fileName.'.xlsx';
            $path = WWW_ROOT.'csv/'.$fileName;

            if(file_exists($path)){
                /** Delete Old File */
                unlink($path);
            }

            /*$spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();*/
            /*$sheet = $spreadsheet->getActiveSheet();*/

            $spreadsheet = new PHPExcel(); 
            $spreadsheet->setActiveSheetIndex(0);

            $headersArr = [
                "ID",
                "Order Title",
                "Request Date",
                "Request ID",
                "Organization",
                "Department",
                "Description/Purpose/Background",
                "Requestor Employee ID",
                "Requestor Email",
                "Order For (Requestor)",
                "Engineer In Charge",
                "Expedite Flag",
                "Confidential Level",
                "Delivery Date",
                "Committed Delivery Date",
                "Internal Priority",
                "Shipping To (Requestor's Address)",
                "Wafer Provided By",
                "Wafer Type",
                "Stakeholder User Emails",
                "Coming From (Address)",
                "Process Step",
                "Recipe",
                "Work Order",
                "Logical recipe",
                "1",
                "2",
                "3",
                "4",
                "5",
                "6",
                "7",
                "8",
                "9",
                "10",
                "11",
                "12",
                "13",
                "14",
                "15",
                "16",
                "17",
                "18",
                "19",
                "20",
                "21",
                "22",
                "23",
                "24",
                "25",
                "Total wafer count",
                "Lot",                
                "Tool cost",
                "Tool name",
                "Tool HEX ID",
                "Cost",
                "Currency",
                "Web address"
            ];

            /** Header Write */
            $col ="A";
            for ($i=0; $i < count($headersArr); $i++) { 

                // $sheet->setCellValue($col.'1', $headersArr[$i]);
                $spreadsheet->getActiveSheet()->setCellValue($col.'1', $headersArr[$i]);
                $col++;
            }

            /** Data Write */
            $r = 2;
            for($j=0; $j < count($columns); $j++){
                $col ="A";
                for ($i=0; $i < count($columns[$j]); $i++) { 
                    // $sheet->setCellValue($col.$r, $columns[$j][$i]);
                    $spreadsheet->getActiveSheet()->setCellValue($col.$r, $columns[$j][$i]);
                    $col++;
                }
                $r++;
            }
            
            // $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            
            $writer = new PHPExcel_Writer_Excel2007($spreadsheet);
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment; filename="'.$fileName.'"');
            $writer->save("php://output");
            exit;
            // $writer->save($path); 
            // $filepath = file_get_contents($path);
            // return $this->response->withFile(
            //     $path,
            //     ['download' => true, 'name' => $fileName]
            // );
        /**Sample Sheet End */
    }

    public function dataExport_live($type) {

        $this->autoRender = false;
        $user = $this->Auth->user();
        $user_role_id = $user['user_role_id'];
        $data = $this->request->data('conditionArray');
    //    print_r($data); die();
        if($data == "" || empty($data)) 
        {
            $conditionArray = array();
        }
        else {
            $conditionArray = json_decode($data, true);
        }
        //$conditionArray = array();
        $condition = array();
        $pending_order = Configure::read('pending_order');
        $processing_order = Configure::read('processing_order');
        $completed_order = Configure::read('completed_order');
        $cancelled_order = Configure::read('cancelled_order');

        $access = Configure::read('export_menu_access');
        $condition = array();
   // print_r($condition); die();
        $this->loadModel('Users');
        $this->loadModel('OrderDetails');
        $requestData = $this->request->getData();
        if ($type == "pending") {
            $totalFiltered = $this->OrderDetails->find()->contain(['OrderLotDetails', 'RecipesLeft', 'Orders' => function($q) {
                            return $q->contain(['WaferTypesLeft', 'UsersLeft', 'Users','Sites','Bu']);
                        }])->where(['Orders.status IN' => $pending_order, 'is_deleted' => 0])->Where(array('AND' => $conditionArray))->order(['Orders.id' => 'ASC'])->hydrate(false)->toArray();
            $totalFiltered = count($totalFiltered);
                    //$datas = $this->Orders->find()->contain(['Users','UsersLeft','WaferTypesLeft','OrderDetails' => function($q){ return $q->contain(['OrderLotDetails','Recipes']);}])->where(['Orders.status IN' => $pending_order, 'is_deleted' => 0])->where($condition)->order(['Orders.id'=> 'ASC'])->offset($requestData['start'])->limit($requestData['length'])->hydrate(false)->toArray();
            $datas = $this->OrderDetails->find()->contain(['OrderLotDetails', 'RecipesLeft', 'Orders' => function($q) {
                                    return $q->contain(['WaferTypesLeft', 'UsersLeft', 'Users','Sites','Bu']);
                                }])->where(['Orders.status IN' => $pending_order, 'is_deleted' => 0])->Where(array('AND' => $conditionArray))->order(['Orders.id' => 'ASC'])->offset($requestData['start'])->limit($requestData['length'])->hydrate(false)->toArray();
            $totalData = count($datas);
        }
// print_r($datas); die();
        if ($type == "processing") {
            $totalFiltered = $this->OrderDetails->find()->contain(['OrderLotDetails', 'RecipesLeft', 'Orders' => function($q) {
                            return $q->contain(['WaferTypesLeft', 'UsersLeft', 'Users','Sites','Bu']);
                        }])->where(['Orders.status IN' => $processing_order, 'is_deleted' => 0])->Where(array('AND' => $conditionArray))->order(['Orders.id' => 'ASC'])->hydrate(false)->toArray();
            $totalFiltered = count($totalFiltered);
                    //$datas = $this->Orders->find()->contain(['Users','UsersLeft','WaferTypesLeft','OrderDetails' => function($q){ return $q->contain(['OrderLotDetails','Recipes']);}])->where(['Orders.status IN' => $pending_order, 'is_deleted' => 0])->where($condition)->order(['Orders.id'=> 'ASC'])->offset($requestData['start'])->limit($requestData['length'])->hydrate(false)->toArray();
            $datas = $this->OrderDetails->find()->contain(['OrderLotDetails', 'RecipesLeft', 'Orders' => function($q) {
                                    return $q->contain(['WaferTypesLeft', 'UsersLeft', 'Users','Sites','Bu']);
                                }])->where(['Orders.status IN' => $processing_order, 'is_deleted' => 0])->Where(array('AND' => $conditionArray))->order(['Orders.id' => 'ASC'])->offset($requestData['start'])->limit($requestData['length'])->hydrate(false)->toArray();
            $totalData = count($datas);
        }

                                        if ($type == "complete") {
    $totalFiltered = $this->OrderDetails->find()->contain(['OrderLotDetails', 'RecipesLeft', 'Orders' => function($q) {
                    return $q->contain(['WaferTypesLeft', 'UsersLeft', 'Users','Sites','Bu']);
                }])->where(['Orders.status IN' => $completed_order, 'is_deleted' => 0])->Where(array('AND' => $conditionArray))->order(['Orders.id' => 'ASC'])->hydrate(false)->toArray();
            $totalFiltered = count($totalFiltered);
            //$datas = $this->Orders->find()->contain(['Users','UsersLeft','WaferTypesLeft','OrderDetails' => function($q){ return $q->contain(['OrderLotDetails','Recipes']);}])->where(['Orders.status IN' => $pending_order, 'is_deleted' => 0])->where($condition)->order(['Orders.id'=> 'ASC'])->offset($requestData['start'])->limit($requestData['length'])->hydrate(false)->toArray();
            $datas = $this->OrderDetails->find()->contain(['OrderLotDetails', 'RecipesLeft', 'Orders' => function($q) {
                            return $q->contain(['WaferTypesLeft', 'UsersLeft', 'Users','Sites','Bu']);
                        }])->where(['Orders.status IN' => $completed_order, 'is_deleted' => 0])->Where(array('AND' => $conditionArray))->order(['Orders.id' => 'ASC'])->offset($requestData['start'])->limit($requestData['length'])->hydrate(false)->toArray();
                    $totalData = count($datas);
                }

        if ($type == "cancel") {
            $totalFiltered = $this->OrderDetails->find()->contain(['OrderLotDetails', 'RecipesLeft', 'Orders' => function($q) {
                            return $q->contain(['WaferTypesLeft', 'UsersLeft', 'Users','Sites','Bu']);
                        }])->where(['Orders.status IN' => $cancelled_order, 'is_deleted' => 0])->Where(array('AND' => $conditionArray))->order(['Orders.id' => 'ASC'])->hydrate(false)->toArray();
            $totalFiltered = count($totalFiltered);
            //$datas = $this->Orders->find()->contain(['Users','UsersLeft','WaferTypesLeft','OrderDetails' => function($q){ return $q->contain(['OrderLotDetails','Recipes']);}])->where(['Orders.status IN' => $pending_order, 'is_deleted' => 0])->where($condition)->order(['Orders.id'=> 'ASC'])->offset($requestData['start'])->limit($requestData['length'])->hydrate(false)->toArray();
            $datas = $this->OrderDetails->find()->contain(['OrderLotDetails', 'RecipesLeft', 'Orders' => function($q) {
                                    return $q->contain(['WaferTypesLeft', 'UsersLeft', 'Users','Sites','Bu']);
                                }])->where(['Orders.status IN' => $cancelled_order, 'is_deleted' => 0])->Where(array('AND' => $conditionArray))->order(['Orders.id' => 'ASC'])->offset($requestData['start'])->limit($requestData['length'])->hydrate(false)->toArray();
                            $totalData = count($datas);
        }
        $columns = array();
        $count = '';

        foreach ($datas as $rows) {
            $recipe = '';
            if(!empty($rows['Recipes'])){
                $recipe = $rows['Recipes']['recipe_name'].' / '.$rows['Recipes']['recipeid'];
            }
            $approver_manager = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                return $row['first_name'] . ' ' . $row['last_name'];
            }])->where(['id =' => $rows['order']['user']['approver_manager']])->hydrate(false)->toArray();
           // echo "<pre>"; print_r($rows); echo "</pre>";  die();
            $nestedData = array();
            $nestedData[] = $rows['order']["id"];
            $nestedData[] = $rows['order']["site"]["site_name"];
            $nestedData[] = $rows['order']['program'];
            $nestedData[] = $rows['order']['request_id'];
            $nestedData[] = $rows['order']['project_number'];
            $nestedData[] = $rows['order']['dept_code'];
            $nestedData[] = $rows['order']['project'];
            $nestedData[] = ($rows['order']['bu_id'] == 0) ? "None" : $rows['order']['Bu']['name'];
            $nestedData[] = $rows['order']['user']['first_name'] . ' ' . $rows['order']['user']['last_name'];
            $nestedData[] = $rows['order']['engineer']['first_name'] . ' ' . $rows['order']['engineer']['last_name'];
            $nestedData[] = !empty($approver_manager) ? $approver_manager[$rows['order']['user']['approver_manager']] : "";
            $nestedData[] = $rows['order']['user']['phone'];
            $nestedData[] = ($rows['order']['expidite_flag'] == 0 ) ? "No" : "YES";
            $nestedData[] = $rows['order']['confidential_level'];
            $nestedData[] = $rows['order']['desired_date'];
            $nestedData[] = $rows['order']['committed_delivery_date'];
            $nestedData[] = ($rows['order']['internal_priority'] == 0) ? "Normal" : ($rows['order']['internal_priority'] == 1 ? "Medium" : "High");
            $nestedData[] = $rows['order']['shipping_to'];
            $nestedData[] = ($rows['order']['wafer_provided_by'] == 0) ? "Customer" : "TTCA Albany";
            $nestedData[] = $rows['order']['coming_from'];
            $nestedData[] = $rows['order']['coat_check'];
            $nestedData[] = $rows['order']['WaferTypes']['wafer_type'];
            $nestedData[] = ($rows['order']['order_chargeable'] == 0) ? "No" : "Yes";
            $nestedData[] = $rows['order']['lotid'];
            $nestedData[] = $recipe;
            $nestedData[] = $rows['order_lot_detail']['lot_id'];
            $nestedData[] = ucwords(str_replace("_", " ", $rows['order']['status']));
            $columns[] = $nestedData;
        }

        //$totalFiltered = $count;
        $json_data = array(
            "draw" => intval($requestData['draw']),
            "recordsTotal" => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $columns
        );


        $this->response->body(json_encode($json_data));

        return $this->response;
        die();
    }

    public function dataExport($type) {

        $this->autoRender = false;
        $user = $this->Auth->user();
        $user_role_id = $user['user_role_id'];
        $data = $this->request->data('conditionArray');
        $template = $this->request->data('template');
        $this->loadModel('OrderHistory');
    //    print_r($data); die();
        if($data == "" || empty($data)) 
        {
            $conditionArray = array();
        }
        else {
            $conditionArray = json_decode($data, true);
        }
        //$conditionArray = array();
        $condition = array();
        $pending_order = Configure::read('pending_order');
        $processing_order = Configure::read('processing_order');
        $completed_order = Configure::read('completed_order');
        $cancelled_order = Configure::read('cancelled_order');
        $discount_included_site_id = Configure::read('discount_included_site_id');
        $tiaSite = Configure::read('tia_site_id');
        $markupSite = Configure::read('markup_site_id');
        $markupSiteValue = Configure::read('markup_site_value');
        $discount_included_site_value = Configure::read('discount_site_value');
        $discountWaferCount = Configure::read('discount_wafer_count');
        $access = Configure::read('export_menu_access');
        $wafer_cost_not_included_site_id = Configure::read('wafer_cost_not_included_site_id');
        $round_up_cost_included_site_id = Configure::read('round_up_cost_included_site_id');
        $wafer_count_discount_case = Configure::read('wafer_count_discount_case');
        $condition = array();
   // print_r($condition); die();
        $this->loadModel('Users');
        $this->loadModel('OrderDetails');
        $this->loadModel('BusinessUnits');
        $requestData = $this->request->getData();
        if ($type == "pending") {
            /*$totalFiltered = $this->OrderDetails->find()->contain(['OrderLotDetails', 'Orders' => function($q) {
                            return $q->contain(['WaferTypesLeft', 'UsersLeft', 'Users','Sites','Bu']);
                        }])->where(['Orders.status IN' => $pending_order, 'is_deleted' => 0])->Where(array('AND' => $conditionArray))->order(['Orders.id' => 'ASC'])->hydrate(false)->toArray();*/
            $totalFiltered = $this->Orders->find()->contain(['Users','UsersLeft','WaferTypesLeft','OrderDetails','Sites','Bu'])->where(['Orders.status IN' => $pending_order, 'is_deleted' => 0])->Where(array('AND' => $conditionArray))->order(['Orders.id' => 'ASC'])->hydrate(false)->toArray();
            $totalFiltered = count($totalFiltered);
                    //$datas = $this->Orders->find()->contain(['Users','UsersLeft','WaferTypesLeft','OrderDetails' => function($q){ return $q->contain(['OrderLotDetails','Recipes']);}])->where(['Orders.status IN' => $pending_order, 'is_deleted' => 0])->where($condition)->order(['Orders.id'=> 'ASC'])->offset($requestData['start'])->limit($requestData['length'])->hydrate(false)->toArray();
            // $datas = $this->OrderDetails->find()->contain(['OrderLotDetails','Orders' => function($q) {
            //                         return $q->contain(['WaferTypesLeft', 'UsersLeft', 'Users','Sites','Bu']);
            //                     }])->where(['Orders.status IN' => $pending_order, 'is_deleted' => 0])->Where(array('AND' => $conditionArray))->order(['Orders.id' => 'ASC'])->offset($requestData['start'])->limit($requestData['length'])->hydrate(false)->toArray();
            $datas = $this->Orders->find()->contain(['Users','UsersLeft','WaferTypesLeft','OrderDetails' => function($q) { 
                return $q->select(['order_id','recipe_id','tool_cost','total_slots_cost'=>'Concat(s1 + s2 + s3 + s4 + s5 + s6 + s7 + s8 + s9 + s10 + s11 + s12 + s13 + s14 + s15 + s16 + s17 + s18 + s19 + s20 + s21 + s22 + s23 + s24 + s25)*tool_cost'])
                        ->contain([
                           'RecipesLeft.Sites'  => function($q){ return $q->select(['site_name' => 'site_name','site_id' => "Sites.id",'currency_symbol'=>'currency_symbol']);}
                          ])->where(['RecipesLeft.status !=' => 3]); 
            },'Sites','Bu'])->where(['Orders.status IN' => $pending_order, 'is_deleted' => 0])->Where(array('AND' => $conditionArray))->order(['Orders.id'=> 'ASC'])->offset($requestData['start'])->limit($requestData['length'])->hydrate(false)->toArray();
            $totalData = count($datas);
        }
// print_r($datas); die();
        if ($type == "processing") {
            /*$totalFiltered = $this->OrderDetails->find()->contain(['OrderLotDetails', 'RecipesLeft', 'Orders' => function($q) {
                            return $q->contain(['WaferTypesLeft', 'UsersLeft', 'Users','Sites','Bu']);
                        }])->where(['Orders.status IN' => $processing_order, 'is_deleted' => 0])->Where(array('AND' => $conditionArray))->order(['Orders.id' => 'ASC'])->hydrate(false)->toArray();*/
            $totalFiltered = $this->Orders->find()->contain(['Users','UsersLeft','WaferTypesLeft','OrderDetails','Sites','Bu'])->where(['Orders.status IN' => $processing_order, 'is_deleted' => 0])->Where(array('AND' => $conditionArray))->order(['Orders.id' => 'ASC'])->hydrate(false)->toArray();
            $totalFiltered = count($totalFiltered);
                    //$datas = $this->Orders->find()->contain(['Users','UsersLeft','WaferTypesLeft','OrderDetails' => function($q){ return $q->contain(['OrderLotDetails','Recipes']);}])->where(['Orders.status IN' => $pending_order, 'is_deleted' => 0])->where($condition)->order(['Orders.id'=> 'ASC'])->offset($requestData['start'])->limit($requestData['length'])->hydrate(false)->toArray();
            /*$datas = $this->OrderDetails->find()->contain(['OrderLotDetails', 'RecipesLeft', 'Orders' => function($q) {
                                    return $q->contain(['WaferTypesLeft', 'UsersLeft', 'Users','Sites','Bu']);
                                }])->where(['Orders.status IN' => $processing_order, 'is_deleted' => 0])->Where(array('AND' => $conditionArray))->order(['Orders.id' => 'ASC'])->offset($requestData['start'])->limit($requestData['length'])->hydrate(false)->toArray();*/
                $datas =   $this->Orders->find()->contain(['Users','UsersLeft','WaferTypesLeft','OrderDetails' => function($q) { 
                    return $q->select(['order_id','recipe_id','tool_cost','total_slots_cost'=>'Concat(s1 + s2 + s3 + s4 + s5 + s6 + s7 + s8 + s9 + s10 + s11 + s12 + s13 + s14 + s15 + s16 + s17 + s18 + s19 + s20 + s21 + s22 + s23 + s24 + s25)*tool_cost'])
                            ->contain([
                               'RecipesLeft.Sites'  => function($q){ return $q->select(['site_name' => 'site_name','site_id' => "Sites.id",'currency_symbol'=>'currency_symbol']);}
                              ])->where(['RecipesLeft.status !=' => 3]); 
                },'Sites','Bu'])->where(['Orders.status IN' => $processing_order, 'is_deleted' => 0])->Where(array('AND' => $conditionArray))->order(['Orders.id' => 'ASC'])->offset($requestData['start'])->limit($requestData['length'])->hydrate(false)->toArray();
            $totalData = count($datas);
        }

        if ($type == "complete") {
    /*$totalFiltered = $this->OrderDetails->find()->contain(['OrderLotDetails', 'RecipesLeft', 'Orders' => function($q) {
                    return $q->contain(['WaferTypesLeft', 'UsersLeft', 'Users','Sites','Bu']);
                }])->where(['Orders.status IN' => $completed_order, 'is_deleted' => 0])->Where(array('AND' => $conditionArray))->order(['Orders.id' => 'ASC'])->hydrate(false)->toArray();*/
                $totalFiltered = $this->Orders->find()->contain(['Users','UsersLeft','WaferTypesLeft','OrderDetails','Sites','Bu'])->where(['Orders.status IN' => $completed_order, 'is_deleted' => 0])->Where(array('AND' => $conditionArray))->order(['Orders.id' => 'ASC'])->hydrate(false)->toArray();
            $totalFiltered = count($totalFiltered);
            //$datas = $this->Orders->find()->contain(['Users','UsersLeft','WaferTypesLeft','OrderDetails' => function($q){ return $q->contain(['OrderLotDetails','Recipes']);}])->where(['Orders.status IN' => $pending_order, 'is_deleted' => 0])->where($condition)->order(['Orders.id'=> 'ASC'])->offset($requestData['start'])->limit($requestData['length'])->hydrate(false)->toArray();
            /*$datas = $this->OrderDetails->find()->contain(['OrderLotDetails', 'RecipesLeft', 'Orders' => function($q) {
                            return $q->contain(['WaferTypesLeft', 'UsersLeft', 'Users','Sites','Bu']);
                        }])->where(['Orders.status IN' => $completed_order, 'is_deleted' => 0])->Where(array('AND' => $conditionArray))->order(['Orders.id' => 'ASC'])->offset($requestData['start'])->limit($requestData['length'])->hydrate(false)->toArray();*/
            $datas = $this->Orders->find()->contain(['Users','UsersLeft','WaferTypesLeft','OrderDetails' => function($q) { 
                return $q->select(['order_id','recipe_id','tool_cost','total_slots_cost'=>'Concat(s1 + s2 + s3 + s4 + s5 + s6 + s7 + s8 + s9 + s10 + s11 + s12 + s13 + s14 + s15 + s16 + s17 + s18 + s19 + s20 + s21 + s22 + s23 + s24 + s25)*tool_cost'])
                        ->contain([
                           'RecipesLeft.Sites'  => function($q){ return $q->select(['site_name' => 'site_name','site_id' => "Sites.id",'currency_symbol'=>'currency_symbol']);}
                          ])->where(['RecipesLeft.status !=' => 3]); 
            },'Sites','Bu'])->where(['Orders.status IN' => $completed_order, 'is_deleted' => 0])->Where(array('AND' => $conditionArray))->order(['Orders.id' => 'ASC'])->offset($requestData['start'])->limit($requestData['length'])->hydrate(false)->toArray();
                    $totalData = count($datas);
                }

        if ($type == "cancel") {
           /* $totalFiltered = $this->OrderDetails->find()->contain(['OrderLotDetails', 'RecipesLeft', 'Orders' => function($q) {
                            return $q->contain(['WaferTypesLeft', 'UsersLeft', 'Users','Sites','Bu']);
                        }])->where(['Orders.status IN' => $cancelled_order, 'is_deleted' => 0])->Where(array('AND' => $conditionArray))->order(['Orders.id' => 'ASC'])->hydrate(false)->toArray();*/
            $totalFiltered = $this->Orders->find()->contain(['Users','UsersLeft','WaferTypesLeft','OrderDetails','Sites','Bu'])->where(['Orders.status IN' => $cancelled_order, 'is_deleted' => 0])->Where(array('AND' => $conditionArray))->order(['Orders.id' => 'ASC'])->hydrate(false)->toArray();
            $totalFiltered = count($totalFiltered);
            //$datas = $this->Orders->find()->contain(['Users','UsersLeft','WaferTypesLeft','OrderDetails' => function($q){ return $q->contain(['OrderLotDetails','Recipes']);}])->where(['Orders.status IN' => $pending_order, 'is_deleted' => 0])->where($condition)->order(['Orders.id'=> 'ASC'])->offset($requestData['start'])->limit($requestData['length'])->hydrate(false)->toArray();
            /*$datas = $this->OrderDetails->find()->contain(['OrderLotDetails', 'RecipesLeft', 'Orders' => function($q) {
                                    return $q->contain(['WaferTypesLeft', 'UsersLeft', 'Users','Sites','Bu']);
                                }])->where(['Orders.status IN' => $cancelled_order, 'is_deleted' => 0])->Where(array('AND' => $conditionArray))->order(['Orders.id' => 'ASC'])->offset($requestData['start'])->limit($requestData['length'])->hydrate(false)->toArray();*/
            $datas = $this->Orders->find()->contain(['Users','UsersLeft','WaferTypesLeft','OrderDetails' => function($q) { 
                return $q->select(['order_id','recipe_id','tool_cost','total_slots_cost'=>'Concat(s1 + s2 + s3 + s4 + s5 + s6 + s7 + s8 + s9 + s10 + s11 + s12 + s13 + s14 + s15 + s16 + s17 + s18 + s19 + s20 + s21 + s22 + s23 + s24 + s25)*tool_cost'])
                        ->contain([
                           'RecipesLeft.Sites'  => function($q){ return $q->select(['site_name' => 'site_name','site_id' => "Sites.id",'currency_symbol'=>'currency_symbol']);}
                          ])->where(['RecipesLeft.status !=' => 3]); 
            },'Sites','Bu'])->where(['Orders.status IN' => $cancelled_order, 'is_deleted' => 0])->Where(array('AND' => $conditionArray))->order(['Orders.id' => 'ASC'])->offset($requestData['start'])->limit($requestData['length'])->hydrate(false)->toArray();
                            $totalData = count($datas);
        }
        $allcompanies =  $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'abbreviated_name'])->where(['status !=' => 2])->hydrate(false)->toArray();
        $columns = array();
        $count = '';
        if($template == 1) {
        foreach ($datas as $rows) {
          //  print_r($rows); exit;
          $this->loadModel('OrderLotDetails');
            $order_lots = $this->OrderLotDetails->find()->where(['order_id' =>  $rows['id']])->order(['id'])->hydrate(false)->toArray();
            $lot_count = (!empty($order_lots)) ? count($order_lots) : 0;
            $revision = $this->OrderHistory->find()->where(['order_id' => $rows['id'], 'revision' => 1])->hydrate(false)->toArray();
                $totalversion = $this->OrderHistory->find()->where(['order_id' => $rows['id']])->order(['OrderHistory.id' => 'desc'])->hydrate(false)->toArray();
                if(count($totalversion) > 0){
                    foreach($totalversion as $singleversion){
                        $curr_status_time = "--";
                        if($singleversion['status'] == $rows['status']  && $singleversion['avg_inc_flag'] == 1){
                            $curr_status_time =$this->Custom->dateDifference(date('Y-m-d H:i:s',strtotime($singleversion['time_for_avg'])),date('Y-m-d H:i:s'));
                            break;
                        }
                     }
                 }else{
                    $curr_status_time = "--";
                 }
                 $processing_complete_date_by_status = '';
                $completedatebyhistory = $this->OrderHistory->find()->where(['order_id' => $rows['id'], 'status' => 'complete_processing'])->limit(1)->hydrate(false)->toArray();
                $completedatebyhistory1 = $this->OrderHistory->find()->where(['order_id' => $rows['id'], 'status' => 'pending_shipping'])->limit(1)->hydrate(false)->toArray();
                if (!empty($completedatebyhistory)) {
                    //echo $completedatebyhistory[0]['id'].'--';
                    //echo "hey".$completedatebyhistory[0]['order_id'].'<br>';
                    $processing_complete_date_by_status = $completedatebyhistory[0]['created'];
                } else if (!empty($completedatebyhistory1)) {
                    //echo $completedatebyhistory1[0]['id'].'--';
                    //echo "hello".$completedatebyhistory1[0]['order_id'].'<br>';
                    $processing_complete_date_by_status = $completedatebyhistory1[0]['created'];
                }
            $recipe = '';
            if(!empty($rows['Recipes'])){
                $recipe = $rows['Recipes']['recipe_name'].' / '.$rows['Recipes']['recipeid'];
            }
            $approver_manager = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                return $row['first_name'] . ' ' . $row['last_name'];
            }])->where(['id =' => $rows['user']['approver_manager']])->hydrate(false)->toArray();
           // echo "<pre>"; print_r($rows); echo "</pre>";  die();
            $nestedData = array();
            $nestedData[] = $rows["id"];
            $nestedData[] = $rows["site"]["site_name"];
            $nestedData[] = $rows['request_id'];
            $nestedData[] = $rows['program'];
            $nestedData[] = $rows['user']['first_name'] . ' ' . $rows['user']['last_name'];
            $nestedData[] = $rows['engineer']['first_name'] . ' ' . $rows['engineer']['last_name'];
            $nestedData[] = ($rows['created'] == NULL ) ? "--" :  date('m/d/Y', strtotime($rows['created']));
            $nestedData[] = ($processing_complete_date_by_status == NULL ) ? "--" :  date('m/d/Y', strtotime($processing_complete_date_by_status));
            $nestedData[] = ($rows['shipped_date']) ? date('m/d/Y', strtotime($rows['shipped_date'])) : "N/A";
            $nestedData[] = $rows['wafer_count'];
            $nestedData[] = ucwords(str_replace("_", " ", $rows['status']));
           // $nestedData[] = $curr_status_time;
            $nestedData[] = $rows['project_number'];
            $nestedData[] = $rows['dept_code'];
            $nestedData[] = $rows['project'];
            $nestedData[] = ($rows['bu_id'] == 0) ? "None" : $rows['Bu']['name'];
            
            $nestedData[] = !empty($approver_manager) ? $approver_manager[$rows['user']['approver_manager']] : "";
            $nestedData[] = $rows['user']['phone'];
            $nestedData[] = ($rows['expidite_flag'] == 0 ) ? "No" : "YES";
            $nestedData[] = $rows['confidential_level'];
            $nestedData[] = $rows['desired_date'];
            $nestedData[] = $rows['committed_delivery_date'];
            $nestedData[] = ($rows['internal_priority'] == 0) ? "Normal" : ($rows['internal_priority'] == 1 ? "Medium" : "High");
            $nestedData[] = $rows['shipping_to'];
            $nestedData[] = ($rows['wafer_provided_by'] == 0) ? "Customer" : "TTCA Albany";
            $nestedData[] = $rows['coming_from'];
            $nestedData[] = $rows['coat_check'];
            $nestedData[] = $rows['WaferTypes']['wafer_type'];
            $nestedData[] = ($rows['order_chargeable'] == 0) ? "No" : "Yes";
            $nestedData[] = $rows['lotid'];
            // $nestedData[] = $recipe;
            // $nestedData[] = $rows['order_lot_detail']['lot_id'];
            
            $columns[] = $nestedData;
        }
    }
        else {
            foreach ($datas as $rows) {
               
                /** BOC cost work */
                $discount = (in_array( $rows['site_id'], $discount_included_site_id) &&   $rows['wafer_count'] >= $discountWaferCount ) ? "yes":"no";

                if( $rows['wafer_provided_by'] == 0){
                    $wafer_cost = "";
                    $total_wafer_cost = 0;
                    $markup_wafer_cost = 0;
                }else{
                   $wafer_cost =   $rows['wafer_cost'];
                   $total_wafer_cost =  $rows['wafer_cost']* $rows['wafer_count'];
                   $markup_wafer_cost = ($total_wafer_cost * $markupSiteValue[ $rows['site_id']])/100;
                   $markup_wafer_cost = number_format($markup_wafer_cost,2,".","");
                }
                $final = array(); $pre_cost = 0;

                foreach( $rows['order_details'] as $orderdetail){

                    $pre_cost =  $final[$orderdetail['site_id']]['totalProcesCost']??0;
                    if(in_array($orderdetail['site_id'],$wafer_cost_not_included_site_id)){
                        $pre_markup = $final[$orderdetail['site_id']]['mark_up']??0;
                    }else{
                        $pre_markup = $final[$orderdetail['site_id']]['mark_up']??$markup_wafer_cost;
                    }
                    if( $rows['wafer_count'] >= $discountWaferCount && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                        $final[$orderdetail['site_id']]['totalProcesCost'] = ($pre_cost+($wafer_count_discount_case[$orderdetail['site_id']] * $orderdetail['tool_cost']));            
                    } 
                    else{
                         $final[$orderdetail['site_id']]['totalProcesCost'] = ($pre_cost+$orderdetail['total_slots_cost']);
                    }
                   // $final[$orderdetail['site_id']]['currency_symbol'] = $orderdetail['currency_symbol'];

                    if (in_array($orderdetail['site_id'], $markupSite)) {
                        if(in_array($orderdetail['site_id'],$wafer_cost_not_included_site_id)){
                            //$final[$orderdetail['site_id']]['mark_up'] = (intval($pre_markup+(($orderdetail['total_slots_cost'] * 5)/100)));
                            $final[$orderdetail['site_id']]['mark_up'] = $pre_markup+(($orderdetail['total_slots_cost'] * $markupSiteValue[$orderdetail['site_id']])/100);
                        }else{
                            $result = ($pre_markup+(($orderdetail['total_slots_cost'] * $markupSiteValue[$orderdetail['site_id']])/100));
                            //$result = number_format($result,2);
//                                                    if(is_float($result)){
//                                                        $result = number_format($result,2);
//                                                    }
                            $final[$orderdetail['site_id']]['mark_up'] = $result;
                        }
                    }else{
                        $final[$orderdetail['site_id']]['mark_up'] = 0;
                    }
                   
                    $final[$orderdetail['site_id']]['tool_cost'] = $orderdetail['tool_cost'];
                    $final[$orderdetail['site_id']]['currency_symbol'] = $orderdetail['currency_symbol'];
                }

                $i = 1; $total_process_cost = array(); $total_markup = array(); $total_cost = array();
                foreach ($final as  $k => $value) {
                   // print_r($value); exit;
                    if($i != 1){ 
                        //$total_process_cost .=  ", ";  
                    } 
                        $currency_symbol[$k] = $value['currency_symbol'];
                        $total_process_cost[$k] = $value['totalProcesCost'];
                        $total_cost[$k] = $value['totalProcesCost'];
                    if(in_array($k,$discount_included_site_id) && $discount == "yes"){
                        $total_cost[$k] = (($total_cost[$k] * $discount_included_site_value[$k] )/100);
                        $value['totalProcesCost'] =  $total_cost[$k];
                        $value['mark_up'] = (($total_cost[$k] * $markupSiteValue[$k]) /100);
                    }
                    if($value['mark_up'] > 0){
                        if($i != 1){
                            //$total_markup .=  ", "; 
                        }
                        if(!in_array($k,$wafer_cost_not_included_site_id)){
                            $total_markup[$k] = $value['mark_up'];
                            //$total_process_cost[$k] = $value['currency_symbol'].number_format($value['totalProcesCost'],2);
                        }else{
                            $total_markup[$k] = (in_array($k,$round_up_cost_included_site_id)) ? round($value['mark_up']) : (int)$value['mark_up'];
                          //$total_markup[$k] = round($value['mark_up']);
                        }
                        //$total_markup[$k] = $value['currency_symbol'].$value['mark_up'];
                        if(isset($total_cost[$k])){
                            $total_cost[$k] = in_array($k,$tiaSite) ? ((int)$total_cost[$k] + (int)$value['mark_up']) : ($total_cost[$k] + $value['mark_up']); 
                           // $total_cost[$k] = $total_cost[$k] + $value['mark_up'];
                        }else{
                            $total_cost[$k] = $total_markup[$k];
                        }
                    }
                    if(!in_array($k,$wafer_cost_not_included_site_id)){
                        $total_cost[$k] += $total_wafer_cost;
                        $total_process_cost[$k] = $value['totalProcesCost'];
                    }else{
                        $total_process_cost[$k] = (in_array($k,$round_up_cost_included_site_id)) ? $value['totalProcesCost'] : (int)$value['totalProcesCost'];
                        //$total_process_cost[$k] = $value['totalProcesCost'];
                    }
                    $i++;
                }
//                echo "-------------<br>";
//                pr($final);
//                pr($total_process_cost);
//                echo $total_wafer_cost.'<br>';
//                echo "-------------<br>";   
                //die();
//                    if(isset($total_process_cost[1])){
//                        //$total_process_cost
//                    }
                //echo $total_markup;

                $totalcost = ( $rows['wafer_cost'] *  $rows['wafer_count']);

                /** EOC cost work */
                $revision = $this->OrderHistory->find()->where(['order_id' => $rows['id'], 'revision' => 1])->hydrate(false)->toArray();
                    $totalversion = $this->OrderHistory->find()->where(['order_id' => $rows['id']])->order(['OrderHistory.id' => 'desc'])->hydrate(false)->toArray();
                    if(count($totalversion) > 0){
                        foreach($totalversion as $singleversion){
                            $curr_status_time = "--";
                            if($singleversion['status'] == $rows['status']  && $singleversion['avg_inc_flag'] == 1){
                                $curr_status_time =$this->Custom->dateDifference(date('Y-m-d H:i:s',strtotime($singleversion['time_for_avg'])),date('Y-m-d H:i:s'));
                                break;
                            }
                         }
                     }else{
                        $curr_status_time = "--";
                     }
                     $processing_complete_date_by_status = '';
                    $completedatebyhistory = $this->OrderHistory->find()->where(['order_id' => $rows['id'], 'status' => 'complete_processing'])->limit(1)->hydrate(false)->toArray();
                    $completedatebyhistory1 = $this->OrderHistory->find()->where(['order_id' => $rows['id'], 'status' => 'pending_shipping'])->limit(1)->hydrate(false)->toArray();
                    if (!empty($completedatebyhistory)) {
                        //echo $completedatebyhistory[0]['id'].'--';
                        //echo "hey".$completedatebyhistory[0]['order_id'].'<br>';
                        $processing_complete_date_by_status = $completedatebyhistory[0]['created'];
                    } else if (!empty($completedatebyhistory1)) {
                        //echo $completedatebyhistory1[0]['id'].'--';
                        //echo "hello".$completedatebyhistory1[0]['order_id'].'<br>';
                        $processing_complete_date_by_status = $completedatebyhistory1[0]['created'];
                    }
                $recipe = '';
                if(!empty($rows['Recipes'])){
                    $recipe = $rows['Recipes']['recipe_name'].' / '.$rows['Recipes']['recipeid'];
                }
                $approver_manager = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                    return $row['first_name'] . ' ' . $row['last_name'];
                }])->where(['id =' => $rows['user']['approver_manager']])->hydrate(false)->toArray();
               // echo "<pre>"; print_r($rows); echo "</pre>";  die();
                $nestedData = array();
                $nestedData[] = $rows ["id"];
                $nestedData[] = $rows ["site"]["site_name"];
                $nestedData[] = $rows ['program'];
                $nestedData[] = $rows ['request_id'];
                $nestedData[] = $rows ['project_number'];
                $nestedData[] = $rows ['dept_code'];
                $nestedData[] = $rows ['project'];
                $nestedData[] = $allcompanies[$rows['user']['business_unit']];
                $nestedData[] = ($rows ['bu_id'] == 0) ? "None" : $rows ['Bu']['name'];
                $nestedData[] = $rows ['user']['first_name'] . ' ' . $rows ['user']['last_name'];
                $nestedData[] = $rows ['engineer']['first_name'] . ' ' . $rows ['engineer']['last_name'];
                $nestedData[] = !empty($approver_manager) ? $approver_manager[$rows ['user']['approver_manager']] : "";
                $nestedData[] = $rows ['user']['phone'];
                $nestedData[] = ($rows ['expidite_flag'] == 0 ) ? "No" : "YES";
                $nestedData[] = $rows ['confidential_level'];
                $nestedData[] = $rows ['desired_date'];
                $nestedData[] = $rows ['committed_delivery_date'];
                $nestedData[] = ($rows['shipped_date']) ? date('m/d/Y', strtotime($rows['shipped_date'])) : "N/A";
                $nestedData[] = ($rows ['internal_priority'] == 0) ? "Normal" : ($rows ['internal_priority'] == 1 ? "Medium" : "High");
                $nestedData[] = $rows ['shipping_to'];
                $nestedData[] = ($rows ['wafer_provided_by'] == 0) ? "Customer" : "TTCA Albany";
                $nestedData[] = $rows ['coming_from'];
                $nestedData[] = $rows ['coat_check'];
                $nestedData[] = $rows ['WaferTypes']['wafer_type'];
                $nestedData[] = ($rows ['order_chargeable'] == 0) ? "No" : "Yes";
                $nestedData[] = $rows['lotid'];
                $nestedData[] = $rows['itd_number'];
                $nestedData[] = $lot_count;
                $nestedData[] = $rows['wafer_count'];
                $nestedData[] = ucwords(str_replace("_", " ", $rows['status']));
                $nestedData[] = ($total_wafer_cost) ?  $this->getSiteCurrencySymbol(1).$total_wafer_cost :  $this->getSiteCurrencySymbol(1).'0.00';
                $nestedData[] = (isset($total_process_cost[1]) ?  $this->getSiteCurrencySymbol(1).$total_process_cost[1] :  $this->getSiteCurrencySymbol(1).'0');
                $nestedData[] = (isset($total_markup[1]) ?  $this->getSiteCurrencySymbol(1).$total_markup[1] :  $this->getSiteCurrencySymbol(1).'0');
                $nestedData[] = (isset($total_cost[1]) ?  $this->getSiteCurrencySymbol(1).$total_cost[1] :  $this->getSiteCurrencySymbol(1).'0');
                $nestedData[] = $this->getSiteCurrencySymbol(2).'0';
                $nestedData[] = (isset($total_process_cost[2]) ?  $this->getSiteCurrencySymbol(2).$total_process_cost[2] :  $this->getSiteCurrencySymbol(2).'0');
                $nestedData[] = (isset($total_markup[2]) ?  $this->getSiteCurrencySymbol(2).$total_markup[2] :  $this->getSiteCurrencySymbol(2).'0');
                $nestedData[] = (isset($total_cost[2]) ?  $this->getSiteCurrencySymbol(2).$total_cost[2] :  $this->getSiteCurrencySymbol(2).'0');
                $nestedData[] = $this->getSiteCurrencySymbol(2).'0';
                $nestedData[] = (isset($total_process_cost[4]) ?  $this->getSiteCurrencySymbol(4).$total_process_cost[4] :  $this->getSiteCurrencySymbol(4).'0');
                $nestedData[] = (isset($total_markup[4]) ? $this->getSiteCurrencySymbol(4).$total_markup[4] : $this->getSiteCurrencySymbol(4).'0');
                $nestedData[] = (isset($total_cost[4]) ?  $this->getSiteCurrencySymbol(4).$total_cost[4] :  $this->getSiteCurrencySymbol(4).'0');
                
                $columns[] = $nestedData;
            }

        }
        //$totalFiltered = $count;
        $json_data = array(
            "draw" => intval($requestData['draw']),
            "recordsTotal" => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $columns
        );


        $this->response->body(json_encode($json_data));

        return $this->response;
        die();
    }
    
    public function downloadExcelOld($id, $reg = null) {
        
        if ($reg == 1) {
            unlink(WWW_ROOT . "img/uploads/shipping/shipping_" . $id . ".xls");
        }
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $this->loadModel('BusinessUnits');
        $this->loadModel('Departments');
        $this->loadModel('Users');
        $this->loadModel('WaferTypes');
        $orderdata = $this->Orders->get($id);
        $wafer_type = ($orderdata->wafer_type) ? $orderdata->wafer_type : 0;
        $part_number = 'null';
        if($wafer_type){
            $waferType = $this->WaferTypes->get($wafer_type);
            $part_number = $waferType->part_number;
        }
        if (!empty($orderdata->created_by)) {
            $user = $this->Users->get($orderdata->created_by);
        }
        if (!empty($orderdata->engineer_in_charge)) {
            $owner = $this->Users->get($orderdata->engineer_in_charge);
        }
        if (!empty($user->business_unit)) {
            $organization = $this->BusinessUnits->get($user->business_unit);
        }
        if (!empty($user->department)) {
            $department = $this->Departments->get($user->department);
        }
        $wafercount = ($orderdata->wafer_count) ? $orderdata->wafer_count : 0;
        $waferid = $wafer_type = 'null';
        $cost = 0;
        $totalcost = 0;
        if ($wafer_type != 0 && !empty($wafer_type)) {
            //$wafercostdetails = $this->calculateWaferCost($id, $wafertype);
            $cost = ($orderdata->wafer_cost) ? $orderdata->wafer_cost : 0;
            $wafer_type = $waferid = ($wafer_type) ? $wafer_type : 'null';
            $totalcost = $cost * $wafercount;
        }
        $excel2 = \PHPExcel_IOFactory::createReader('Excel2007');
        $excel2 = $excel2->load('SimpalSheet2013.xls');
        //$excel2 = $excel2->load('test_1.xlsx');
        //$sheetCount = $excel2->getSheetCount();
        //pr($sheetCount);
        //die();
        $excel2->setActiveSheetIndex(0);
        
        $excel2->getActiveSheet()->getPageSetup()->setPrintArea('A1:H50');
        $name = ($user->first_name) ? $user->first_name . " " . $user->last_name : "null";
        $ownername = ($owner->first_name) ? $owner->first_name . " " . $owner->last_name : "null";
        $dept = ($department->name) ? $department->name : "null";
        $organzn = ($organization->name) ? $organization->name : "null";
        $project = ($orderdata->project) ? $orderdata->project : "null";
        $shipping_to = ($orderdata->shipping_to) ? $orderdata->shipping_to : "null";
        $request_id = ($orderdata->request_id) ? $orderdata->request_id : "null";
        $date = ($orderdata->created) ? $orderdata->created : "null";
        $currentdate = date('y-m-d-h-i-s');
//        $excel2->getActiveSheet()->setCellValue('B8', $name)
//                ->setCellValue('E5', $ownername)
//                ->setCellValue('E6', $dept)
//                ->setCellValue('B5', $organzn)
//                ->setCellValue('B7', $shipping_to)
//                ->setCellValue('E8', $project)
//                ->setCellValue('E9', $currentdate)
//                ->setCellValue('E9', $currentdate)                
//                ->setCellValue('A28', $part_number)                
//                ->setCellValue('B28', $request_id)                
//                ->setCellValue('F28', $cost)
//                ->setCellValue('E28', $wafercount)                
//                ->setCellValue('G28', $totalcost)                
//                ->setCellValue('G37', $totalcost);
                
                //->setCellValue('E28', $wafercount);
        $excel2->getActiveSheet()->setCellValue('E5', $name)
                ->setCellValue('E6', $dept)->setCellValue('E7', $organzn)->setCellValue('E8', $project)->setCellValue('E9', $date)
                ->setCellValue('A28', $waferid)->setCellValue('B28', $wafer_type)->setCellValue('F28', $cost)->setCellValue('G28', $totalcost)->setCellValue('G37', $totalcost)->setCellValue('D28', $wafercount)->setCellValue('E28', $wafercount);
        $excel2->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_PORTRAIT);
        $excel2->getActiveSheet()->getPageSetup()->setFitToHeight(1);
        $objWriter = \PHPExcel_IOFactory::createWriter($excel2, 'Excel2007');
        $objWriter->save(WWW_ROOT . 'img/uploads/shipping/shipping_' . $id . '.xls');
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="01.xls"');
        header('Cache-Control: max-age=0');
        $objWriter->save('php://output');
        exit;
    }
    
    
    public function downloadExcel($id, $reg = null) {
        
        
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $this->loadModel('BusinessUnits');
        $this->loadModel('Departments');
        $this->loadModel('Users');
        $this->loadModel('WaferTypes');
        $orderdata = $this->Orders->get($id);
        if ($reg == 1) {
            unlink(WWW_ROOT . "img/uploads/shipping/" . $orderdata->request_id . " shipping_form.xlsx");
        }
        $wafer_type = ($orderdata->wafer_type) ? $orderdata->wafer_type : 0;
     
        $part_number = '';
        $wafer_name = '';
        if($wafer_type){
            $waferType = $this->WaferTypes->get($wafer_type);
            $part_number = $waferType->part_number;
            $wafer_name = $waferType->wafer_type;
        }
        if (!empty($orderdata->created_by)) {
            $user = $this->Users->get($orderdata->created_by);
        }
        if (!empty($orderdata->engineer_in_charge)) {
            $owner = $this->Users->get($orderdata->engineer_in_charge);
        }
        if (!empty($user->business_unit)) {
            $organization = $this->BusinessUnits->get($user->business_unit);
        }
        if (!empty($user->department)) {
            $department = $this->Departments->get($user->department);
        }
        $phone = ($orderdata->order_type==0)?$user->phone:'';
        $wafercount = ($orderdata->wafer_count) ? $orderdata->wafer_count : 0;
        $waferid =  'null';
        $wafer_cost = 0;
        $wafer_processing_cost = 0;
        /** calculate cost */
        $this->loadModel('OrderDetails');
            $slotArray = array();
            for ($i = 1; $i <= 25; $i++) {
                $slotArray[] = 's' . $i;
            }
            $slotString = implode('+', $slotArray);
            $japan_id = Configure::read('japan_id');
            $recipe_list = $this->OrderDetails->find()->select(['Recipes.id', 'tool_cost', 'slot_sum' => "sum($slotString)", 'recipe_count' => "count('Recipes.id')", 'Tools.id', 'Tools.processing_time', 'Tools.wait_time', 'Tools.cost', 'Orders.created', 'Orders.modified', 'Orders.wafer_type'])->contain(['Recipes', 'Recipes.Tools', 'Orders'])->where(['order_id' => $id,'Recipes.site_id NOT IN' => $japan_id])->group(['Recipes.id'])->order(['OrderDetails.id'])->hydrate(false)->toArray();
            $costCalulationArray = array();
            if (!empty($recipe_list)) {
                foreach ($recipe_list as $value) {
                    $costCalulationArray[] = $value['slot_sum'] * $value['tool_cost'];
                }
            }
            $costCalulation = 0;
            if (!empty($costCalulationArray)) {
                $costCalulation = @array_sum($costCalulationArray);

                $wafer_cost = 0;
                $order = $this->Orders->get($id);
                if (!empty($order->wafer_type) && !empty($order->wafer_cost)) {
                    $wafer_cost = $order->wafer_count * $order->wafer_cost;
                }

                $wafer_processing_cost = $costCalulation + $order->shipping_cost;
                //$order->wafer_processing_cost = $waferCost + $costCalulation + $order->shipping_cost;
                
            }
        
        $totalcost = 0;
        $cost = 0;
        $cost_percent = 0;
        $grand_total = 0;
        if ($wafer_type != 0 && !empty($wafer_type)) {
            //$wafercostdetails = $this->calculateWaferCost($id, $wafertype);
            //$wafer_cost = ($orderdata->wafer_cost) ? $orderdata->wafer_cost : 0;
            $cost = ($wafer_processing_cost + $wafer_cost) / $wafercount;
            //$cost = $wafer_cost + ($wafer_processing_cost / $wafercount);
            $wafer_type = $waferid = ($wafer_type) ? $wafer_type : 'null';
            $totalcost = $cost * $wafercount;
            $cost_percent = 0.05 * $totalcost;
            $grand_total = $totalcost + $cost_percent;
            $gt_per_unit = $grand_total / $wafercount;        
            //$cost = $grand_total / $wafercount;
            //$cost = number_format($cost,2);
            $cost_percent=   number_format($cost_percent,2);
            $grand_total =   number_format($grand_total,2);
            $totalcost =   number_format($totalcost,2);   
            $gt_per_unit =   number_format($gt_per_unit,2);
             
        }else{
            $cost = ($wafer_processing_cost + $wafer_cost) / $wafercount;
            $totalcost = $cost * $wafercount;
            $cost_percent = 0.05 * $totalcost;
            $grand_total = $totalcost + $cost_percent;
            //$cost = $grand_total / $wafercount;
            //$cost = number_format($cost,2);
            $gt_per_unit = $grand_total / $wafercount; 
            $cost_percent=   number_format($cost_percent,2);
            $grand_total=   number_format($grand_total,2);
            $totalcost=   number_format($totalcost,2);
            $gt_per_unit =   number_format($gt_per_unit,2);
            
        } 
    /*    if ($wafer_type != 0 && !empty($wafer_type)) {
            //$wafercostdetails = $this->calculateWaferCost($id, $wafertype);
            //$wafer_cost = ($orderdata->wafer_cost) ? $orderdata->wafer_cost : 0;
           // $cost = ($wafer_processing_cost + $wafer_cost) / $wafercount; // old
           $cost = $wafer_processing_cost / $wafercount; // new
            //$cost = $wafer_cost + ($wafer_processing_cost / $wafercount);
            $wafer_type = $waferid = ($wafer_type) ? $wafer_type : 'null';
            $totalcost = $cost * $wafercount;
            $totalcost_and_wafer_cost = $totalcost + $wafer_cost;
            $cost_percent = 0.05 * $totalcost_and_wafer_cost;
            $cost_percent=   number_format($cost_percent,2);
            $grand_total = $totalcost_and_wafer_cost + $cost_percent;
           
            //$cost = $grand_total / $wafercount;
            //$cost = number_format($cost,2);
            $grand_total=   number_format($grand_total,2);
            $totalcost=   number_format($totalcost,2);
            $totalcost_and_wafer_cost = number_format($totalcost_and_wafer_cost,2);      
        }else{
          //  $cost = ($wafer_processing_cost + $wafer_cost) / $wafercount; // old
            $cost = $wafer_processing_cost / $wafercount; // new
            $totalcost = $cost * $wafercount;
            $totalcost_and_wafer_cost = $totalcost + $wafer_cost;
            $cost_percent = 0.05 * $totalcost_and_wafer_cost;
            $cost_percent=   number_format($cost_percent,2);
            $grand_total = $totalcost_and_wafer_cost + $cost_percent;
            
            //$cost = $grand_total / $wafercount;
            //$cost = number_format($cost,2);
            $grand_total=   number_format($grand_total,2);
            $totalcost=   number_format($totalcost,2);
            $totalcost_and_wafer_cost = number_format($totalcost_and_wafer_cost,2);   
            
        } */
        $excel2 = \PHPExcel_IOFactory::createReader('Excel2007');
      
        $excel2 = $excel2->load('newshippingform2020-billback.xlsx');
        //$excel2 = $excel2->load('newshippingform2020-billbackV2.xlsx');
        //$excel2 = $excel2->load('test_1.xlsx');
        
        $excel2->setActiveSheetIndex(0);
        $style = array(
            'alignment' => array(
                'horizontal' => \PHPExcel_Style_Alignment::HORIZONTAL_RIGHT,
            )
        );
       // $excel2->getActiveSheet()->getStyle('C28:D28')->applyFromArray($style);
     //   $excel2->getActiveSheet()->getStyle('C28:D28')->setWrapText(true); 
        $excel2->getActiveSheet()->getPageSetup()->setPrintArea('A1:H50');
        $name = ($user->first_name) ? $user->first_name . " " . $user->last_name : "null";
        $ownername = ($owner->first_name) ? $owner->first_name . " " . $owner->last_name : "null";
    //    $dept = ($department->name) ? $department->name : "null";
        $organzn = ($organization->name) ? $organization->name : "null";
        $project = ($orderdata->project) ? $orderdata->project : "null";
        $shipping_to = ($orderdata->shipping_to) ? $orderdata->shipping_to : "null";
        $request_id = ($orderdata->request_id) ? $orderdata->request_id : "null";
        $date = ($orderdata->created) ? $orderdata->created : "null";
       /** chahat code */
        $order_charge = $orderdata->order_chargeable;
        $order_type = $orderdata->order_type;
        $project_code_required = ($organization->project_code_required) ? $organization->project_code_required : "null";
        if ($order_type == 0  && $order_charge == 1 ){
            //Y--Y--newshippingform2020-billback.xlsx
            $checked1 = "X";
            $checked2 = "";
            $wafer_data = "REQ# ". $request_id;
            $request_id_text_or_wafer_name = 'Wafer';
            $project_code = "N/A";
            // $request_id_text_or_wafer_name = $wafer_name;
        }else if($order_type == 1 && $order_charge == 0){
            //N--N--newshippingform2020-noCharge.xlsx
            if ( $project_code_required == 1){
                $project_code = "WSLA01";
            }else {
                $project_code = "WSLA02";
            }
            $checked1 = "";
            $checked2 = "X";
            $wafer_data = $part_number;
            $request_id_text_or_wafer_name = "        Redo or Trial of REQ# ". $request_id;
        }else{
            $checked1 = "";
            $checked2 = "X";
            $wafer_data = $part_number;
            $request_id_text_or_wafer_name = "        Redo or Trial of REQ# ". $request_id;
            $project_code = "N/A";
        }
        $currentdate = date('Y-m-d');
        $excel2->getActiveSheet()->setCellValue('C8', $name)
                ->setCellValue('C9', ' '.$phone.' ')
                ->setCellValue('G5', $ownername)
            //    ->setCellValue('G6', $dept)
                ->setCellValue('C5', $organzn)
                ->setCellValue('F23', '        Recepient responsible for freight, duties and taxes  Account#: '.$organzn)
                ->setCellValue('C7', $shipping_to)
                ->setCellValue('G8', $project_code)
                //->setCellValue('G8', $project)
                ->setCellValue('G9', $currentdate)
                ->setCellValue('E22', $checked2)
                ->setCellValue('E23', $checked1)
                ->setCellValue('A28', $wafer_data)                
                //->setCellValue('C28', $request_id_text)   
                ->setCellValue('C28', $request_id_text_or_wafer_name)             
                //->setCellValue('I28', '$'.$cost)
                ->setCellValue('H28', $wafercount)                
                //->setCellValue('J28', '$'.$totalcost)                
               ->setCellValue('J37', '$'.$totalcost)         // old
               ->setCellValue('J38', '$'.$cost_percent)      // old
               ->setCellValue('J39', '$'.$grand_total)      // old 
               ->setCellValue('J40', '$'.$gt_per_unit);  

            //    ->setCellValue('J37', $wafer_cost)          // new
            //    ->setCellValue('J38', $totalcost_and_wafer_cost)           // new
            //    ->setCellValue('J39', $cost_percent)        // new
            //    ->setCellValue('J40', $grand_total);        // new
                
      
        $excel2->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_PORTRAIT);
        $excel2->getActiveSheet()->getPageSetup()->setFitToHeight(1);
        $objWriter = \PHPExcel_IOFactory::createWriter($excel2, 'Excel2007');
        //$objWriter->save(WWW_ROOT . 'img/uploads/shipping/shipping_' . $request_id . '.xlsx');
        $objWriter->save(WWW_ROOT . 'img/uploads/shipping/'.$request_id.' shipping_form.xlsx');
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="'.$request_id.' shipping_form.xlsx"');
        header('Cache-Control: max-age=0');
        $objWriter->save('php://output');
        exit;
    }

    public function getWaferCountByLot($orderid = null, $orderlotdetailid = null) {
        $this->loadModel('OrderDetails');
        $wafer_count_arr = array();
        if (!empty($orderid) && !empty($orderlotdetailid)) {
            $order_details = $this->OrderDetails->find('all')->where(['order_id' => $orderid, 'order_lot_details_id' => $orderlotdetailid])->hydrate(false)->toArray();
            foreach ($order_details as $details) {
                $wafer_counts = 0;
                for ($sl = 1; $sl <= 25; $sl++) {
                    $slots = "s" . $sl;
                    $checkslot = $details[$slots];
                    if (isset($checkslot) && !empty($checkslot) && ($checkslot == 1)) {
                        $wafer_counts++;
                    }
                }
                $wafer_count_arr[] = $wafer_counts;
            }
            if (!empty($wafer_count_arr)) {
                return max($wafer_count_arr);
            } else {
                return 0;
            }
        }
    }

    public function getWaferCountByLotNew($orderid = null) {
        $this->loadModel('OrderLotDetails');
        $wafer_count_arr = array();
        if (!empty($orderid)) {
            $order_details = $this->OrderLotDetails->find('all')->where(['order_id' => $orderid])->hydrate(false)->toArray();
            $wafer_count_new = array();
            $wafer_count = 0;
            foreach ($order_details as $k => $details) {
                for ($sl = 1; $sl <= 25; $sl++) {
                    $slots = "es" . $sl;
                    $checkslot = $details[$slots];
                    if (isset($checkslot) && !empty($checkslot) && ($checkslot == 1)) {
                        $wafer_count_new[$k][$slots] = $slots;
                        $wafer_count++;
                    }
                }
                //$wafer_count_arr[] = $wafer_counts;
            }
            echo $wafer_count;
            pr($wafer_count_new);
            die();
            if (!empty($wafer_count_arr)) {
                return max($wafer_count_arr);
            } else {
                return 0;
            }
        }
    }

    public function getWaferCountByLots($orderid = null, $orderlotdetailid = null) {
        $this->loadModel('OrderDetails');
        $wafer_count_arr = array();
        if (!empty($orderid) && !empty($orderlotdetailid)) {
            $order_details = $this->OrderDetails->find('all')->where(['order_id' => $orderid, 'order_lot_details_id' => $orderlotdetailid])->hydrate(false)->toArray();
            $wafer_count_new = array();
            foreach ($order_details as $details) {
                for ($sl = 1; $sl <= 25; $sl++) {
                    $slots = "s" . $sl;
                    $checkslot = $details[$slots];
                    if (isset($checkslot) && !empty($checkslot) && ($checkslot == 1)) {
                        $wafer_count_new[$slots] = $slots;
                    }
                }
            }

            if (!empty($wafer_count_new)) {
                return $wafer_count = count($wafer_count_new);
            } else {
                return 0;
            }
        }
    }

    public function backgroundColor($code = null) {
        if (!empty($code)) {
            $styleArray = array(
                'borders' => array(
                    'outline' => array(
                        'style' => \PHPExcel_Style_Border::BORDER_THIN,
                        'color' => array('argb' => '00000000'),
                    ),
                ),
                'fill' => array(
                    'type' => \PHPExcel_Style_Fill::FILL_SOLID,
                    'color' => array('rgb' => $code)
                )
            );
            return $styleArray;
        }
    }

    public function downloadSample($id = null) {
        $excel2 = \PHPExcel_IOFactory::createReader('Excel2007');
        $excel2 = $excel2->load('SampleRequestPrint.xlsx');
        //$excel2->getActiveSheet()->getPageSetup()->setPrintArea('A1:K40');
        //pr($excel2); die;
        $excel2->setActiveSheetIndex(0);
        $styleArray = array(
            'borders' => array(
                'outline' => array(
                    'style' => \PHPExcel_Style_Border::BORDER_THIN,
                    'color' => array('argb' => '00000000'),
                ),
            ),
            'font'  => array(
                'size'  => 15,
            ),
            
        );
        $japan_id = Configure::read('japan_id');
        $markupSiteValue = Configure::read('markup_site_value');
        $discount_included_site_id = Configure::read('discount_included_site_id');
        $wafer_count_discount_case = Configure::read('wafer_count_discount_case');
        $round_up_cost_included_site_id = Configure::read('round_up_cost_included_site_id');
        $lightgrey = $this->backgroundColor('C0C0C0');
        $darkgrey = $this->backgroundColor('808080');
        $discount_included_site_value = Configure::read('discount_site_value');
        $discountWaferCount = Configure::read('discount_wafer_count');
        /*                                                                         * ***** */
        $order = $this->Orders->get($id, [
            'contain' => ['OrderDetails', 'OrderLotDetails', 'WaferDetails', 'Users', 'WaferTypesLeft']
        ]);
        $discount = (in_array($order->site_id,$discount_included_site_id) && $order->wafer_count >= $discountWaferCount)?"yes":"no";
        /*                                                                         * *** GET ORDER INFORMATION **** */
        $department = ($order->department) ? $order->department : "";
        if ($department != "") {
            $this->loadModel('Departments');
            $department_details = $this->Departments->get($department);
            $department_name = ($department_details->name) ? $department_details->name : "";
            if ($department_details->status == 2) {
                $department_name = trim(str_replace('_deleted'.$department_details->id,'',$department_name));
            }
        } else {
            $department_name = "";
        }
        $requestid = ($order->request_id) ? $order->request_id : "";
        $wafercount = ($order->wafer_count) ? $order->wafer_count : "";
        $confidential_level = ($order->confidential_level) ? $order->confidential_level : "";

        $status = $this->Custom->modify($order->status);

        if (isset($order->user) && !empty($order->user)) {
            $phone = $order->user->phone;
            $requester = $order->user->first_name . " " . $order->user->last_name;
        } else {
            $requester = $phone = '';
        }

        $orderenggval = ($order->engineer_in_charge) ? $order->engineer_in_charge : "";
        if ($orderenggval != '') {
            $enginner_name = $this->userDetailVal($orderenggval);
        } else {
            $enginner_name = '';
        }

        $wafer_type = (isset($order->WaferTypes->wafer_type)) ? $order->WaferTypes->wafer_type : "";

        $originalDate = ($order->created) ? $order->created : "";
        if ($originalDate != "") {
            $request_date = date('m/d/Y', strtotime($originalDate));
        } else {
            $request_date = "";
        }

        $originalDate2 = ($order->desired_date) ? $order->desired_date : "";
        if ($originalDate2 != "") {
            $desired_date = date('m/d/Y', strtotime($originalDate2));
        } else {
            $desired_date = "";
        }
        $originalDate1 = ($order->processing_complete_date) ? $order->processing_complete_date : "";
        if ($originalDate1 != "") {
            $delivery_date = date('m/d/Y', strtotime($originalDate1));
        } else {
            $delivery_date = "";
        }

        $current_date = date("m/d/Y");


        if (!empty($order->lotid)) {
            $lotid = $order->lotid;
        } else {
            $lotid = '';
        }

        $wafer_provided_by = ($order->wafer_provided_by) ? $order->wafer_provided_by : "";
        if ($wafer_provided_by != 0) {
            $this->loadModel('BusinessUnits');
            $BusinessUnitsDetail = $this->BusinessUnits->get($wafer_provided_by);
            $waferprovidedval = $BusinessUnitsDetail->name;
            $address_from = "";
            $address_to = ($order->shipping_to) ? $order->shipping_to : "";
        } else {
            $address_from = ($order->coming_from) ? $order->coming_from : "";
            $address_to = ($order->shipping_to) ? $order->shipping_to : "";
            $waferprovidedval = 'Customer';
        }
        if(strlen($address_to)<50){
            $rowHeight = 50;
        }else{ 
            $rowHeight = strlen($address_to);
        }
        $excel2->getActiveSheet()->setCellValue('B6', $requestid);
        $excel2->getActiveSheet()->setCellValue('C6', $current_date);
        $excel2->getActiveSheet()->setCellValue('D6', $department_name);
        $excel2->getActiveSheet()->setCellValue('E6', $requester);
        $excel2->getActiveSheet()->setCellValue('F6', $phone);
        $excel2->getActiveSheet()->setCellValue('G6', $enginner_name);
        $excel2->getActiveSheet()->setCellValue('H6', $confidential_level);
        $excel2->getActiveSheet()->setCellValue('B8', $request_date);
        $excel2->getActiveSheet()->setCellValue('C8', $wafercount);
        $excel2->getActiveSheet()->setCellValue('D8', $wafer_type);
        $excel2->getActiveSheet()->setCellValue('E8', $waferprovidedval);
        $excel2->getActiveSheet()->setCellValue('F8', "Not Shipped");
        $excel2->getActiveSheet()->setCellValue('G8', $desired_date);
        $excel2->getActiveSheet()->setCellValue('H8', $delivery_date);
        $excel2->getActiveSheet()->setCellValue('B10', $address_from);
        $excel2->getActiveSheet()->setCellValue('E10', $address_to);
        $excel2->getActiveSheet()->setCellValue('H10', $status);
        $excel2->getActiveSheet()->getRowDimension(10)->setRowHeight($rowHeight);
        /*                                                                         * *** GET ORDER INFORMATION **** */


        $this->loadModel('OrderLotDetails');
        $order_lots = $this->OrderLotDetails->find()->where(['order_id' => $id])->order(['id'])->hydrate(false)->toArray();
        $lot_count = $order_lots;

        $this->loadModel('WaferDetails');
        $wafer_details = $this->WaferDetails->find()->where(['order_id' => $id])->order(['id'])->hydrate(false)->toArray();

        $this->loadModel('OrderDetails');
        $order_details = $this->OrderDetails->find('all', ['contain' => ['RecipesLeft', 'RecipesLeft.ToolsLeft','RecipesLeft.Sites'  => function($q){ return $q->select(['site_name' => 'site_name','site_id' => "Sites.id",'currency_symbol'=>'currency_symbol']);}]])->where(['order_id' => $id, 'dependent_id' => 0])->order(['OrderDetails.id'])->hydrate(false)->toArray();
        $starting_row_lot = 12;
        for ($i = 0; $i < count($lot_count); $i++) {

            $row_alphabatic = array('B','C','D', 'E', 'F', 'G', 'H', 'I', 'J', 'K');
            $wafer_heading = array('B' => 'Wafer', 'C-D' => 'Wafer Type', 'E-F' => 'Wafer ID', 'G-H' => 'Wafer Description', 'I' => 'Cost/Unit', 'J' => 'Units', 'K' => 'Total Cost');
            $wafer_serial = 1;
            $wafer_cost = $unit_price = 0;
            $wafer_type = $wafer_id = $wafer_description = '';
            $process_information = array('B' => 'Flow', 'C-D' => 'Logical Recipe', 'E-F' => 'Process', 'G' => 'Notes', 'H' => 'Tool', 'I' => 'Cost/Unit', 'J' => 'Units', 'K' => 'Total Cost');
            $lotcurrent = $i + 1;
            $excel2->getActiveSheet()->setCellValue('B' . $starting_row_lot, 'Lot#' . $lotcurrent)->getStyle('B'. $starting_row_lot)->applyFromArray($styleArray);;
            $starting_row_lot++;
            $bcol = 'B' . $starting_row_lot;
            $hcol = 'H' . $starting_row_lot;
            $icol = 'I' . $starting_row_lot;
            $lot_border_start = $starting_row_lot;
            foreach ($wafer_heading as $letter => $value) {
                if (count(explode("-", $letter)) > 1) {
                    $letter_data = explode("-", $letter);
                    $a = $letter_data[0] . $starting_row_lot;
                    $b = $letter_data[1] . $starting_row_lot;
                    $excel2->getActiveSheet()->mergeCells("$a:$b");
                    $excel2->getActiveSheet()->setCellValue($letter_data[0] . $starting_row_lot, $value)->getStyle($letter_data[0] . $starting_row_lot)->applyFromArray($styleArray);
                } else {
                    $excel2->getActiveSheet()->setCellValue($letter . $starting_row_lot, $value)->getStyle($letter . $starting_row_lot)->applyFromArray($styleArray);
                }
            }

            $sc = 'B' . $starting_row_lot;
            $se = 'K' . $starting_row_lot;
            $excel2->getActiveSheet()->getStyle("$sc:$se")->applyFromArray($lightgrey);
            $waferCost = 0;
            if (!empty($order->wafer_type)) {
                $this->loadModel('WaferTypes');
                $wafertype = $this->WaferTypes->get($order->wafer_type);
                $wafer_type = ($wafertype->wafer_type) ? $wafertype->wafer_type : "";
                $wafer_id = ($wafertype->waferid) ? $wafertype->waferid : "";
                $wafer_description = ($wafertype->description) ? $wafertype->description : "";
                $wafer_cost = ($wafertype->cost) ? $wafertype->cost : 0;
                $waferCost = $order->wafer_count * $order->wafer_cost;
            }
            $unit_price = $this->getWaferCountByLot($id, $lot_count[$i]['id']);
            $unit_prices = $this->getWaferCountByLots($id, $lot_count[$i]['id']);
            if(strlen($wafer_description)<30){
                $rowHeight = 30;
            }else{ 
                $rowHeight = strlen($wafer_description);
            }
            $starting_row_lot++;
            $excel2->getActiveSheet()->setCellValue('B' . $starting_row_lot, $wafer_serial);
            $c = 'C' . $starting_row_lot;
            $e = 'E' . $starting_row_lot;
            $g = 'G' . $starting_row_lot;
            $d = 'D' . $starting_row_lot;
            $f = 'F' . $starting_row_lot;
            $h = 'H' . $starting_row_lot;
            $excel2->getActiveSheet()->mergeCells("$c:$d");
            $excel2->getActiveSheet()->mergeCells("$e:$f");
            $excel2->getActiveSheet()->mergeCells("$g:$h");
            $excel2->getActiveSheet()->setCellValue('C' . $starting_row_lot, $wafer_type)->getStyle('C' . $starting_row_lot)->applyFromArray($styleArray);
            $excel2->getActiveSheet()->setCellValue('E' . $starting_row_lot, $wafer_id)->getStyle('E' . $starting_row_lot)->applyFromArray($styleArray);
            $excel2->getActiveSheet()->setCellValue('G' . $starting_row_lot, $wafer_description)->getStyle('G' . $starting_row_lot)->applyFromArray($styleArray);
            $excel2->getActiveSheet()->getRowDimension($starting_row_lot)->setRowHeight($rowHeight);
            $excel2->getActiveSheet()->setCellValue('I' . $starting_row_lot, "$ " . $wafer_cost)->getStyle('I' . $starting_row_lot)->applyFromArray($styleArray);
            $excel2->getActiveSheet()->setCellValue('J' . $starting_row_lot, $unit_prices)->getStyle('J' . $starting_row_lot)->applyFromArray($styleArray);
            $excel2->getActiveSheet()->setCellValue('K' . $starting_row_lot, "$ " . ($wafer_cost * $unit_prices))->getStyle('K' . $starting_row_lot)->applyFromArray($styleArray);
            $starting_row_lot++;


            $i1 = 'I' . $starting_row_lot;
            $j1 = 'J' . $starting_row_lot;
            $excel2->getActiveSheet()->mergeCells("$i1:$j1");
            $excel2->getActiveSheet()->setCellValue('I' . $starting_row_lot, 'Sub Total');
            $excel2->getActiveSheet()->setCellValue('K' . $starting_row_lot, "$ " . ($wafer_cost * $unit_prices));


            $sc = 'B' . $starting_row_lot;
            $se = 'K' . $starting_row_lot;
            $excel2->getActiveSheet()->getStyle("$sc:$se")->applyFromArray($darkgrey);
            $starting_row_lot++;
            foreach ($process_information as $letter => $value) {
                if (count(explode("-", $letter)) > 1) {
                    $letter_data = explode("-", $letter);
                    $a = $letter_data[0] . $starting_row_lot;
                    $b = $letter_data[1] . $starting_row_lot;
                    $excel2->getActiveSheet()->mergeCells("$a:$b");
                    $excel2->getActiveSheet()->setCellValue($letter_data[0] . $starting_row_lot, $value)->getStyle($letter_data[0] . $starting_row_lot)->applyFromArray($lightgrey);
                } else {
                    $excel2->getActiveSheet()->setCellValue($letter . $starting_row_lot, $value)->getStyle($letter . $starting_row_lot)->applyFromArray($lightgrey);
                }
            }
            $lcount = 0;
            $totalcost = 0;
            $lots_array = array();
            foreach ($order_details as $orders) {
                if ($orders['order_lot_details_id'] == $lot_count[$i]['id']) {
                    $starting_row_lot++;
                    $lcount++;
                    $totalcheckedrow = 0;
                    for ($j = 1; $j <= 25; $j++) {
                        $checked = ($orders['s' . $j] == 1) ? "checked" : "";
                        if ($checked == "checked") {
                            $totalcheckedrow++;
                        }
                    }
                    $lots_array[$lot_count[$i]['id']] = $totalcheckedrow;
                    $recipeid = ($orders['Recipes']['recipeid']) ? $orders['Recipes']['recipeid'] : "";
                    $recipe_name = ($orders['Recipes']['recipe_name']) ? $orders['Recipes']['recipe_name'] : "";
                    if(in_array($orders['site_id'], $japan_id)){
                        $toolName = isset($orders['Recipes']['Tools']['tool_name']) ? $orders['Recipes']['Tools']['tool_name'] : "";
                    }else{
                        $toolName = isset($orders['Recipes']['Tools']['hex_id']) ? $orders['Recipes']['Tools']['hex_id'] : "";
                    }
                    
                    $cost = ($orders['tool_cost']) ? $orders['tool_cost'] : 0;
                    if($order->wafer_count >= $discountWaferCount && array_key_exists($orders['Recipes']['site_id'], $wafer_count_discount_case)){
                        $perlotcost =  $wafer_count_discount_case[$orders['Recipes']['site_id']] * $orders['tool_cost'];
                    }else{
                        $perlotcost =  $totalcheckedrow * $cost;
                    }
                    $excel2->getActiveSheet()->getStyle('B' . $starting_row_lot)->applyFromArray($styleArray);
                    $excel2->getActiveSheet()->setCellValue('B' . $starting_row_lot, $lcount);
                    $c = 'C' . $starting_row_lot;
                    $e = 'E' . $starting_row_lot;
                    $d = 'D' . $starting_row_lot;
                    $f = 'F' . $starting_row_lot;
                    $excel2->getActiveSheet()->mergeCells("$c:$d");
                    $excel2->getActiveSheet()->mergeCells("$e:$f");
                    $excel2->getActiveSheet()->setCellValue('C' . $starting_row_lot, $recipeid)->getStyle('C' . $starting_row_lot)->applyFromArray($styleArray);
                    $excel2->getActiveSheet()->getStyle('D' . $starting_row_lot)->applyFromArray($styleArray);
                    if(strlen($recipe_name)<30){
                        $rowHeight = 30;
                    }else{ 
                        $rowHeight = strlen($recipe_name);
                    }
                    $excel2->getActiveSheet()->getRowDimension($starting_row_lot)->setRowHeight($rowHeight);
                    $excel2->getActiveSheet()->setCellValue('E' . $starting_row_lot, $recipe_name)->getStyle('E' . $starting_row_lot)->applyFromArray($styleArray);
                    $excel2->getActiveSheet()->getStyle('F' . $starting_row_lot)->applyFromArray($styleArray);
                    $excel2->getActiveSheet()->getStyle('G' . $starting_row_lot)->applyFromArray($styleArray);
                    $excel2->getActiveSheet()->setCellValue('H' . $starting_row_lot, $toolName)->getStyle('H' . $starting_row_lot)->applyFromArray($styleArray);
                    $excel2->getActiveSheet()->setCellValue('I' . $starting_row_lot, $orders['currency_symbol'] . $cost)->getStyle('I' . $starting_row_lot)->applyFromArray($styleArray);
                    $excel2->getActiveSheet()->setCellValue('J' . $starting_row_lot, $totalcheckedrow)->getStyle('J' . $starting_row_lot)->applyFromArray($styleArray);
                    $excel2->getActiveSheet()->setCellValue('K' . $starting_row_lot, $orders['currency_symbol'] . ($perlotcost))->getStyle('K' . $starting_row_lot)->applyFromArray($styleArray);
                    $totalcost += $cost * $totalcheckedrow;
                }
            }
            
            $starting_row_lot++;
            $b = 'B' . $starting_row_lot;
            $tiaSite = Configure::read('tia_site_id');
            $markupSite = Configure::read('markup_site_id');
            $wafer_cost_not_included_site_id = Configure::read('wafer_cost_not_included_site_id');
            $wafer_cost_not_included_site_id_string = implode(",",$wafer_cost_not_included_site_id);
            $site_processingcost = $this->OrderDetails->find()->select(['OrderDetails.id','OrderDetails.order_lot_details_id','processingcost' => 'sum(Concat(s1+s2+s3+s4+s5+s6+s7+s8+s9+s10+s11+s12+s13+s14+s15+s16+s17+s18+s19+s20+s21+s22+s23+s24+s25) * tool_cost)','tool_price' => 'sum(tool_cost)','recipecount' => 'count(OrderDetails.id)'])->contain(['RecipesLeft','RecipesLeft.Sites'  => function($q){ return $q->select(['site_name' => 'site_name','site_id' => "Sites.id",'currency_symbol'=>'currency_symbol']);}])->where(['order_id' => $id,'order_lot_details_id' => $lot_count[$i]['id']])->group(['RecipesLeft.site_id'])->order(['OrderDetails.id'])->hydrate(false)->toArray();
            //pr($site_processingcost);
            
            //$order_recipe_site = $this->OrderDetails->find()->select(['OrderDetails.id'])->contain(['RecipesLeft','RecipesLeft.Sites' => function($q){ return $q->select(['site_name' => 'site_name']);}])->where(['order_id' => $id])->group(['RecipesLeft.site_id'])->order(['OrderDetails.id'])->hydrate(false)->toArray();
            $allSites = $this->Sites->find()->select(['site_id' => 'id','site_name','currency_symbol'])->where(['status' => 0])->hydrate(false)->toArray();
            $allSiteWithCost = array();
            foreach($allSites as $allSite){
                if(!empty($site_processingcost)){
                    foreach($site_processingcost as $site_processing){
                        if($site_processing['site_id'] == $allSite['site_id']){
                            $allSiteWithCost[$site_processing['site_id']] = $site_processing;
                        }else{
                            if(!isset($allSiteWithCost[$allSite['site_id']])){
                                $allSiteWithCost[$allSite['site_id']] = $allSite;
                            }
                        }
                    }
                }else{
                    $allSiteWithCost[$allSite['site_id']] = $allSite;
                }
                
            }
            $site_processingcost = $allSiteWithCost;
            $countable_mark_up_cost = 0;
            //pr($site_processingcost);
            
            if(!empty($site_processingcost)){
//                pr($site_processingcost);
                //die();
                foreach($site_processingcost as $cost){
                    if(isset($cost['processingcost'])){
//                        if(in_array($cost['site_id'],$markupSite)){
//                            $countable_mark_up_cost += $cost['processingcost'];
//                        }
                       
                        if(in_array($cost['site_id'],$markupSite)){
                            //$countable_mark_up_cost += $cost['processingcost']; 
                            //$new_mark_up = $cost['processingcost'] + $waferCost;
                            //pr($lots_array);
                            if(in_array($cost['site_id'],$wafer_cost_not_included_site_id)){
                                $subTotalCost = $cost['processingcost'];
                            }else{
                                $subTotalCost = $cost['processingcost'] + ($wafer_cost * $unit_prices);
                            }
                            if($order->wafer_count >= $discountWaferCount && in_array($cost['site_id'],$tiaSite)){
                                $cost['processingcost'] =  $wafer_count_discount_case[$cost['site_id']] * $cost['tool_price'];
                            }  
                            if(in_array($cost['site_id'],$discount_included_site_id) && $discount == "yes"){
                                $subTotalCost = (($cost['processingcost'] *  $discount_included_site_value[$cost['site_id']]) / 100);
                                $cost['processingcost'] = $subTotalCost;
                            }
                          //  echo $discount; die();
                            $markupValue = $markupSiteValue[$cost['site_id']];
                            $new_mark_up = ($subTotalCost * $markupValue)/100; 
                            $markupLabel = in_array($cost['site_id'],$tiaSite) ? "Management Cost ":"Mark Up ";       
                            //$new_mark_up = (in_array($cost['site_id'],$wafer_cost_not_included_site_id)) ? round($new_mark_up):number_format($new_mark_up,2);   
                            if(in_array($cost['site_id'],$wafer_cost_not_included_site_id)){
                                $new_mark_up = (in_array($cost['site_id'],$round_up_cost_included_site_id)) ? round($new_mark_up) : (int)$new_mark_up;
                                // $new_mark_up = round($new_mark_up);
                                $totalCost = $cost['processingcost'] + $new_mark_up;
                                $totalCost = (in_array($cost['site_id'],$round_up_cost_included_site_id)) ? $totalCost : (int)$totalCost ;                           
                            }else{                                
                                $totalCost = $cost['processingcost'] + ($wafer_cost * $unit_prices) + $new_mark_up;
                                $new_mark_up = number_format($new_mark_up,2,".","");
                                //$totalCost = number_format($totalCost,2);                                
                            }    
                            if(in_array($cost['site_id'],$tiaSite)) {
                                if(is_numeric($cost['processingcost'] ) && floor( $cost['processingcost'] ) != $cost['processingcost'])
                                {
                                    $cost['processingcost'] =  (int)$cost['processingcost'];
                                }
                                if(is_numeric($subTotalCost ) && floor( $subTotalCost) != $subTotalCost)
                                {
                                    $subTotalCost =  (int)$subTotalCost;
                                }
                            }   
                            $b2 = 'B' . $starting_row_lot;     
                            $h2 = 'H' . $starting_row_lot;
                            $i2 = 'I' . $starting_row_lot;
                            $j2 = 'J' . $starting_row_lot;
                            $excel2->getActiveSheet()->mergeCells("$b2:$j2")->getStyle("$b2:$j2")->applyFromArray($styleArray);
                            $excel2->getActiveSheet()->setCellValue('B' .$starting_row_lot,$cost['site_name'].' Processing Cost'.": ");
                            $excel2->getActiveSheet()->getStyle('B' .$starting_row_lot)->getFont()->setBold( true );
                            $excel2->getActiveSheet()->setCellValue('K' . $starting_row_lot,$cost['currency_symbol'].$cost['processingcost'])->getStyle('K' . $starting_row_lot)->applyFromArray($styleArray);
                            $excel2->getActiveSheet()->getStyle('K' .$starting_row_lot)->getFont()->setBold( true );
                            $starting_row_lot++;
                            if(!in_array($cost['site_id'],$wafer_cost_not_included_site_id)){
                            $b2 = 'B' . $starting_row_lot; 
                            $h2 = 'H' . $starting_row_lot;
                            $i2 = 'I' . $starting_row_lot;
                            $j2 = 'J' . $starting_row_lot;
                            $excel2->getActiveSheet()->mergeCells("$b2:$j2")->getStyle("$b2:$j2")->applyFromArray($styleArray);
                            $excel2->getActiveSheet()->setCellValue('B' . $starting_row_lot, "Wafer Cost: ");
                            $excel2->getActiveSheet()->getStyle('B' .$starting_row_lot)->getFont()->setBold( true );
                            $excel2->getActiveSheet()->setCellValue('K' . $starting_row_lot,$cost['currency_symbol'].($wafer_cost * $unit_prices))->getStyle('K' . $starting_row_lot)->applyFromArray($styleArray);
                            $excel2->getActiveSheet()->getStyle('K' .$starting_row_lot)->getFont()->setBold( true );

                            $starting_row_lot++;
                        }
                            $b2 = 'B' . $starting_row_lot; 
                            $h2 = 'H' . $starting_row_lot;
                            $i2 = 'I' . $starting_row_lot;
                            $j2 = 'J' . $starting_row_lot;
                            $excel2->getActiveSheet()->mergeCells("$b2:$j2")->getStyle("$b2:$j2")->applyFromArray($styleArray);
                            $excel2->getActiveSheet()->setCellValue('B' . $starting_row_lot, "Sub-Total: ");
                            $excel2->getActiveSheet()->getStyle('B' .$starting_row_lot)->getFont()->setBold( true );
                            $excel2->getActiveSheet()->setCellValue('K' . $starting_row_lot,$cost['currency_symbol'].$subTotalCost)->getStyle('K' . $starting_row_lot)->applyFromArray($styleArray);
                            $excel2->getActiveSheet()->getStyle('K' .$starting_row_lot)->getFont()->setBold( true );

                            $starting_row_lot++;
                            $b2 = 'B' . $starting_row_lot; 
                            $h2 = 'H' . $starting_row_lot;
                            $i2 = 'I' . $starting_row_lot;
                            $j2 = 'J' . $starting_row_lot;
                            $excel2->getActiveSheet()->mergeCells("$b2:$j2")->getStyle("$b2:$j2")->applyFromArray($styleArray);
                            $excel2->getActiveSheet()->setCellValue('B' . $starting_row_lot, $markupLabel. $markupValue."%: ");
                            $excel2->getActiveSheet()->getStyle('B' .$starting_row_lot)->getFont()->setBold( true );
                            $excel2->getActiveSheet()->setCellValue('K' . $starting_row_lot,$cost['currency_symbol'].$new_mark_up)->getStyle('K' . $starting_row_lot)->applyFromArray($styleArray);
                            $excel2->getActiveSheet()->getStyle('K' .$starting_row_lot)->getFont()->setBold( true );

                            $starting_row_lot++; 
                            $b2 = 'B' . $starting_row_lot; 
                            $h2 = 'H' . $starting_row_lot;
                            $i2 = 'I' . $starting_row_lot;
                            $j2 = 'J' . $starting_row_lot;
                            $excel2->getActiveSheet()->mergeCells("$b2:$j2")->getStyle("$b2:$j2")->applyFromArray($styleArray);
                            $excel2->getActiveSheet()->setCellValue('B' . $starting_row_lot, $cost['site_name'].' Total: ');
                            $excel2->getActiveSheet()->getStyle('B' .$starting_row_lot)->getFont()->setBold( true );
                            $excel2->getActiveSheet()->setCellValue('K' . $starting_row_lot,$cost['currency_symbol'].$totalCost)->getStyle('K' . $starting_row_lot)->applyFromArray($styleArray);
                            $excel2->getActiveSheet()->getStyle('K' .$starting_row_lot)->getFont()->setBold( true );

                            $starting_row_lot++;
                            $starting_row_lot++;
                        }
                    }
                }
            }
            $lot_border_end = $starting_row_lot;
            $lb_start = 'B' . $lot_border_start;
            $lb_end = 'K' . $lot_border_end;
            $excel2->getActiveSheet()->getStyle("$lb_start:$lb_end")->applyFromArray($styleArray);
            $k = 'K' . $starting_row_lot;
            $jcol = 'J' . $starting_row_lot;
            $excel2->getActiveSheet()->getStyle("$b:$k")->applyFromArray($darkgrey);
            $excel2->getActiveSheet()->getStyle("$bcol:$jcol")->applyFromArray($styleArray);
            $starting_row_lot++;
            $starting_row_lot++;
        }
        //die();
        /*                                                                         * ***** */

        $image_sec_start = 'B' . $starting_row_lot;
        $image_sec_end = 'K' . $starting_row_lot;
        $excel2->getActiveSheet()->mergeCells("$image_sec_start:$image_sec_end");
        $excel2->getActiveSheet()->setCellValue($image_sec_start, 'TEG Description, X-section Figure');
        $excel2->getActiveSheet()->getStyle("$image_sec_start:$image_sec_end")->applyFromArray($styleArray);
        $excel2->getActiveSheet()->getStyle("$image_sec_start:$image_sec_end")->applyFromArray($lightgrey);
        $starting_row_lot++;
        $order_img_start = 'B' . $starting_row_lot;
        $filename = $order->document;
        $classified_image = WWW_ROOT . 'img/uploads/orders/' . $filename;

        if (file_exists($classified_image) && !empty($filename)) {
            $allowed = array('png', 'jpg', 'jpeg');
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            if (in_array($ext, $allowed)) {
                chmod($classified_image, 0777);
                $maxWidth = 100;
                $maxHeight = 100;
                $objDrawing = new PHPExcel_Worksheet_Drawing();
                $objDrawing->setName('Logo');
                $objDrawing->setDescription('Logo');
                $objDrawing->setPath($classified_image);
                $objDrawing->setHeight($maxHeight);
                $objDrawing->setWorksheet($excel2->setActiveSheetIndex(0));
                $objDrawing->setCoordinates($order_img_start);
                $objDrawing->setOffsetX(300);
                $objDrawing->setOffsetY(5);
            }
        }
        $starting_row_lot = $starting_row_lot + 7;
        $order_img_end = 'K' . $starting_row_lot;
        $excel2->getActiveSheet()->mergeCells("$order_img_start:$order_img_end");
        $excel2->getActiveSheet()->getStyle("$order_img_start:$order_img_end")->applyFromArray($styleArray);

        $starting_row_lot++;
        $start_special_text = 'B' . $starting_row_lot;
        $end_special_text = 'K' . $starting_row_lot;
        $excel2->getActiveSheet()->mergeCells("$start_special_text:$end_special_text");
        $excel2->getActiveSheet()->setCellValue('B' . $starting_row_lot, 'Special Attention to TTCA');
        $excel2->getActiveSheet()->getStyle("$start_special_text:$end_special_text")->applyFromArray($styleArray);

        $starting_row_lot++;
        $start_empty_row = 'B' . $starting_row_lot;
        $end_empty_row = 'K' . $starting_row_lot;
        $excel2->getActiveSheet()->mergeCells("$start_empty_row:$end_empty_row");
        $excel2->getActiveSheet()->getStyle("$start_empty_row:$end_empty_row")->applyFromArray($styleArray);

        $starting_row_lot++;
        $start_info = 'B' . $starting_row_lot;
        $end_info = 'C' . $starting_row_lot;
        $excel2->getActiveSheet()->mergeCells("$start_info:$end_info");
        $excel2->getActiveSheet()->setCellValue($start_info, 'TTCA Lot ID. Routing ID');
        $excel2->getActiveSheet()->getStyle("$start_info:$end_info")->applyFromArray($lightgrey);
        $excel2->getActiveSheet()->getStyle("$start_info:$end_info")->applyFromArray($styleArray);
        $start_info = 'D' . $starting_row_lot;
        $end_info = 'F' . $starting_row_lot;
        $excel2->getActiveSheet()->mergeCells("$start_info:$end_info");
        $excel2->getActiveSheet()->setCellValue($start_info, 'Order Title');
        $excel2->getActiveSheet()->getStyle("$start_info:$end_info")->applyFromArray($lightgrey);
        $excel2->getActiveSheet()->getStyle("$start_info:$end_info")->applyFromArray($styleArray);
        $start_info = 'G' . $starting_row_lot;
        $end_info = 'K' . $starting_row_lot;
        $excel2->getActiveSheet()->mergeCells("$start_info:$end_info");
        $excel2->getActiveSheet()->setCellValue($start_info, 'Order Description');
        $excel2->getActiveSheet()->getStyle("$start_info:$end_info")->applyFromArray($lightgrey);
        $excel2->getActiveSheet()->getStyle("$start_info:$end_info")->applyFromArray($styleArray);

        $starting_row_lot++;
        $start_info = 'B' . $starting_row_lot;
        $end_info = 'C' . $starting_row_lot;
        if(strlen($order->project)<30){
            $rowHeight = 30;
        }else{ 
            $rowHeight = strlen($order->project);
        }
        $excel2->getActiveSheet()->mergeCells("$start_info:$end_info");
        $excel2->getActiveSheet()->setCellValue($start_info, $lotid);
        $excel2->getActiveSheet()->getStyle("$start_info:$end_info")->applyFromArray($styleArray);
        $start_info = 'D' . $starting_row_lot;
        $end_info = 'F' . $starting_row_lot;
        $excel2->getActiveSheet()->mergeCells("$start_info:$end_info");
        $excel2->getActiveSheet()->setCellValue($start_info, $order->program);
        $excel2->getActiveSheet()->getStyle("$start_info:$end_info")->applyFromArray($styleArray);
        $start_info = 'G' . $starting_row_lot;
        $end_info = 'K' . $starting_row_lot;
        $excel2->getActiveSheet()->mergeCells("$start_info:$end_info");
        $excel2->getActiveSheet()->setCellValue($start_info, $order->project);
        $excel2->getActiveSheet()->getStyle("$start_info:$end_info")->applyFromArray($styleArray);
        $excel2->getActiveSheet()->getRowDimension($starting_row_lot)->setRowHeight($rowHeight);
        $starting_row_lot++;
        $excel2->getActiveSheet()->setCellValue('B' . $starting_row_lot, 'Form No. FFM-0721-001 A');
        $excel2->getActiveSheet()->getStyle('B' . $starting_row_lot)->applyFromArray($styleArray);
        $excel2->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_PORTRAIT);
        $excel2->getActiveSheet()->getPageSetup()->setFitToHeight(10);
        $excel2->getActiveSheet()->getPageSetup()->setPrintArea('A1:K' . $starting_row_lot);
        $request_num = ($requestid) ? $requestid : "PrintView";
        $objWriter = \PHPExcel_IOFactory::createWriter($excel2, 'Excel2007');
        foreach(range('B','K') as $columnID) {
            $excel2->getActiveSheet()->getColumnDimension($columnID)
                ->setAutoSize(true);
        }
        $excel2->getActiveSheet()->getDefaultRowDimension()->setRowHeight(-1);
        $excel2->getActiveSheet()->getStyle('B1:K999')->getAlignment()->setWrapText(true);
        
        //$path = WWW_ROOT . 'img/uploads/shipping/shipping_'.$id.'.xls';
        //$objWriter->save(str_replace("\r\n\r\n", "\r\n", $path));
        $objWriter->save(WWW_ROOT . 'img/uploads/shipping/shipping_' . $id . '.xlsx');
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $request_num . '.xlsx"');
        header('Cache-Control: max-age=0');
        $objWriter->save('php://output');
        exit;
    }

    public function downloadSheets() {

        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        require_once(ROOT . DS . 'vendor' . DS . 'phpoffice' . DS . 'phpexcel' . DS . 'Classes' . DS . 'PHPExcel.php');
        $excel2 = new PHPExcel();
        $excel2 = \PHPExcel_IOFactory::createReader('Excel2007');
        //echo "gfg"; die;
        $objPHPExcel = $excel2->load('SimpalSheet2018.xlsx');
        //echo "dfd"; die;
        //  pr($objPHPExcel); die;
        $objWriter = \PHPExcel_IOFactory::createWriter($objPHPExcel, 'CSV');
        $index = 0;
        foreach ($objPHPExcel->getWorksheetIterator() as $worksheet) {
            //   echo "Fdfdg"; die;
            $objPHPExcel->setActiveSheetIndex($index);
            // write out each worksheet to it's name with CSV extension
            $outFile = str_replace(array("-", " "), "_", $worksheet->getTitle()) . ".csv";
            $objWriter->setSheetIndex($index);
            // $objWriter->save($outFile);
            $objWriter->save(WWW_ROOT . 'csv/' . $outFile);

            $index++;
        }
    }

    public function downloadClassification($id, $reg = null) {


        $classification = WWW_ROOT . 'img/uploads/classification/classification_' . $id . '.xls';
        if ($reg == 1 && file_exists($classification)) {

            unlink(WWW_ROOT . "img/uploads/classification/classification_" . $id . ".xls");
        }
        $enginner_name = '';
        $orderdata = $this->Orders->get($id);
        $orderenggval = $orderdata->engineer_in_charge;
        if ($orderenggval != '') {
            $enginner_name = $this->userDetailVal($orderenggval);
        }
        $waferid = $wafer_type = 'null';
        $currdate = "Rev. " . date("m/d/Y");
        $wafer_type = ($orderdata->wafer_type) ? $orderdata->wafer_type : 0;
        $this->loadModel('WaferTypes');
        $dir = WWW_ROOT . 'img/uploads/orders/classified_image/';

        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $this->loadModel('Users');
        require_once(ROOT . DS . 'vendor' . DS . 'phpoffice' . DS . 'phpexcel' . DS . 'Classes' . DS . 'PHPExcel.php');
        $excel2 = new PHPExcel();
        $excel2 = \PHPExcel_IOFactory::createReader('Excel2007');
        $excel2 = $excel2->load('Classification.xls');

        $excel2->setActiveSheetIndex(0);
        $excel2->getActiveSheet()->getPageSetup()->setPrintArea('A1:D123');
        $requestid = ($orderdata->request_id) ? $orderdata->request_id : "NULL";
        if (!empty($orderdata->created_by)) {
            $user = $this->Users->get($orderdata->created_by);
        }
        $name = ($user->first_name) ? $user->first_name . " " . $user->last_name : "null";
        $date = ($orderdata->created) ? date('m/d/Y', strtotime($orderdata->created)) : "null";

        if ($wafer_type != 0 && !empty($wafer_type)) {
            //$wafercostdetails = $this->calculateWaferCost($id, $wafertype);
            $wafertypes = $this->WaferTypes->get($wafer_type);
            $wafer_type = ($wafertypes->wafer_type) ? $wafertypes->wafer_type : null;
            $waferid = ($wafertypes->waferid) ? $wafertypes->waferid : null;
            //$wafer_type = $waferid = ($wafer_type) ? $wafer_type : 'null';
        }
        //$classified_image = WWW_ROOT . 'img/uploads/orders/classified_image/' . $id . "_" . $docname ;
        $filename = $orderdata->document;
        $classified_image = WWW_ROOT . 'img/uploads/orders/' . $filename;
        $recipes_name = array();
        $data = $this->request->getData();
        $datarecipies = 'ALD-TiN, PVD Metal deposition, Litho-DUV, Gate Etching, Wet clean, Forming gas anneal';
        $made_of = 'N';
        $sensors = 'N';
        $coated = 'N';
        $etching = 'N';
        $lithography = 'N';
        $this->loadModel('OrderDetails');
        $this->loadModel('Recipes');

        if ($data) {
            if (isset($data['made_of']) && !empty($data['made_of'])) {
                $made_of = 'Y';
            } else {
                $made_of = 'N';
            }
            if (isset($data['coated']) && !empty($data['coated'])) {
                $coated = 'Y';
            } else {
                $coated = 'N';
            }
            if (isset($data['sensors']) && !empty($data['sensors'])) {
                $sensors = 'Y';
            } else {
                $sensors = 'N';
            }
        }

        $recipies = $this->OrderDetails->find()->select(['recipe_id'])->where(['order_id' => $id])->hydrate(false)->toArray();

        if (!empty($recipies)) {

            foreach ($recipies as $k => $recipie) {
                $process_id = $this->Recipes->find()->select(['id', 'recipe_process_type', 'recipe_name'])->where(['id' => $recipie['recipe_id']])->hydrate(false)->first();
                $process_ids[$process_id['recipe_process_type']] = $process_id['recipe_process_type'];
                $recipes_name[] = $process_id['recipe_name'];
            }
            if (array_key_exists('11', $process_ids)) {
                $etching = 'Y';
            } else {
                $etching = 'N';
            };

            if (array_key_exists('5', $process_ids)) {
                $lithography = 'Y';
            } else {
                $lithography = 'N';
            };
        }



        if (file_exists($classified_image) && !empty($filename)) {
            $allowed = array('png', 'jpg', 'jpeg');
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            if (in_array($ext, $allowed)) {
                chmod($classified_image, 0777);
                $maxWidth = 100;
                $maxHeight = 100;
                $objDrawing = new PHPExcel_Worksheet_Drawing();
                $objDrawing->setName('Logo');
                $objDrawing->setDescription('Logo');
                $objDrawing->setPath($classified_image);
                $objDrawing->setHeight($maxHeight);
                $objDrawing->setWorksheet($excel2->setActiveSheetIndex(1));
                $objDrawing->setCoordinates("C19");
                $objDrawing->setOffsetX(150);
                $objDrawing->setOffsetY(5);

                $objDrawing = new PHPExcel_Worksheet_Drawing();
                $objDrawing->setName('Logo');
                $objDrawing->setDescription('Logo');
                $objDrawing->setPath($classified_image);
                $objDrawing->setHeight($maxHeight);
                $objDrawing->setWorksheet($excel2->setActiveSheetIndex(1));
                $objDrawing->setCoordinates("C74");
                $objDrawing->setOffsetX(300);
                $objDrawing->setOffsetY(5);
            }
        }
        // This is the "magic" formula
        $excel2->setActiveSheetIndex(0);

        $excel2->getActiveSheet()->setCellValue('B7', $currdate)->setCellValue('B14', $waferid)->setCellValue('B16', $wafer_type)->setCellValue('B12', $name)->setCellValue('B10', $date)->setCellValue('B22', $requestid);
        $excel2->getActiveSheet()->setCellValue('C50', 'Y'); //   Has the function of these wafers (finished or unfinished) been determined?
        $excel2->getActiveSheet()->setCellValue('C55', 'Y'); //What will the completed device become?
        $excel2->getActiveSheet()->setCellValue('C60', 'Y'); // Is this a test or "dummy wafer"?
        $excel2->getActiveSheet()->setCellValue('C65', $made_of); //
        $excel2->getActiveSheet()->setCellValue('C91', $coated);
        $excel2->getActiveSheet()->setCellValue('C113', $sensors);
        $excel2->getActiveSheet()->setCellValue('C86', 'Y'); //Has the wafer’s functionality been permanently disabled without any alteration?
        $excel2->getActiveSheet()->setCellValue('C107', 'N'); // Are the wafers coated with positive resists designed for semiconductor lithography
        $excel2->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_PORTRAIT);
        $excel2->getActiveSheet()->getPageSetup()->setFitToHeight(1);

        $excel2->setActiveSheetIndex(1);
        $excel2->getActiveSheet()->getPageSetup()->setPrintArea('A1:E106');

        $excel2->getActiveSheet()->setCellValue('B12', $enginner_name)->setCellValue('B7', $currdate)->setCellValue('B10', $date);
        $excel2->getActiveSheet()->setCellValue('B14', $waferid);
        $excel2->getActiveSheet()->setCellValue('B16', $wafer_type);
        if ($recipes_name && !empty($recipes_name)) {

            $result = array_chunk($recipes_name, 10);
            $columns = array('D', 'F', 'H', 'J', 'L', 'N', 'P', 'R', 'T', 'V', 'X', 'Z');

            $j = 69;
            foreach ($result as $m => $resul) {
                $i = 69;
                foreach ($resul as $k => $res) {

                    //$newdata[] = "'".$columns[$k].$i."','".$res."'";
                    $column = $columns[$m] . $i;
                    $columneValue = $res;
                    $excel2->getActiveSheet()->setCellValue($column, $columneValue);
                    $i++;
                };
                $j++;
            }
        }
        //$excel2->getActiveSheet()->setCellValue('D69', $datarecipies);
        $excel2->getActiveSheet()->setCellValue('D81', $etching);
        $excel2->getActiveSheet()->setCellValue('D84', $lithography);
        $excel2->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_PORTRAIT);
        $excel2->getActiveSheet()->getPageSetup()->setFitToHeight(1);
        $objWriter = \PHPExcel_IOFactory::createWriter($excel2, 'Excel2007');
        $objWriter->save(WWW_ROOT . 'img/uploads/classification/classification_' . $id . '.xls');
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="classification01.xls"');
        header('Cache-Control: max-age=0');
        $objWriter->save('php://output');
        exit;
        //$this->redirect(['controller' => 'orders', 'action' => 'view', $id]);
    }

    public function calculateWaferCost($id, $wafertype) {
        $waferdata = 'null';
        if (!empty($wafertype) && ($wafertype != 0)) {
            $this->loadModel('WaferTypes');
            $waferdata = $this->WaferTypes->get($wafertype);
        }
        return $waferdata;
    }

    
    public function getEmailsByStatus($id, $status,$for_pending_manager_approval = null) {
        $order = $this->Orders->get($id);
        $current_user = $this->Auth->user();
        $this->loadModel('Users');
        $this->loadModel('Roleusers');
        $this->loadModel('Departments');
        $userid = $current_user['id'];
        $billback_order_type = Configure::read('billback_order_type');
        $emails_arr = array();
        if (($status != 'generating_quotation') && ($status != 'pending_shipping') && ($status != 'cancelled_order') && ($status != 'denied_order')) {
            $emails_arr = array();            
            //if (!empty($order->created_by) && $order->created_by != $current_user['id']) {
            if (!empty($order->created_by)) {
                $user = $this->Users->get($order->created_by);
                if (!empty($user->email)) {
                    $emails_arr[] = $user->email;   // Requester
                    //pr($emails_arr);
                }
            }
            //echo "-------------------Requester-------------------";
            if (!empty($order->stakeholders)) {
                $emails_arr_stack = explode(",", $order->stakeholders);
                foreach($emails_arr_stack as $emails_arr_sta){
                    array_push($emails_arr,$emails_arr_sta);   //stakeholders
                }
                
            }
            //pr($emails_arr);
            //echo "-------------------Requester+stakeholders-------------------";
            //if ($order->engineer_in_charge && $order->engineer_in_charge != $current_user['id']) {
            if ($order->engineer_in_charge) {
                $engg_email = $this->Users->find()->select('email')->where(['id' => $order->engineer_in_charge,'status' => 0])->hydrate(false)->toArray();
                if(!empty($engg_email)){
                    $emails_arr[] = $engg_email[0]['email'];  // Owner(engineer)
                }
            }
            //pr($emails_arr);
            //echo "-------------------Requester+stakeholders+engineer-------------------";
            if($status == "pending_wafer_service_approval"){
                //$useremail = $this->Users->find()->select('email')->where(['id !='=>$current_user['id'],'status'=>0,'user_role_id IN' => [2]])->hydrate(false)->toArray();  //ucomment for live user role query
                //$useremail = $this->Roleusers->find()->select(['email' => 'Users.email'])->contain(['Users'])->where(['Users.id !='=>$current_user['id'],'Users.status'=>0,'role_id IN' => [2]])->hydrate(false)->toArray();  //user role query changes
                $useremail = $this->Roleusers->find()->select(['email' => 'Users.email'])->contain(['Users'])->where(['Users.status'=>0,'role_id IN' => [2]])->hydrate(false)->toArray();  //user role query changes
                if (!empty($useremail)) {
                    $useremail = array_column($useremail, 'email');
                    foreach ($useremail as $email) {
                        $emails_arr[] = $email;   // All admin
                    }
                }
                
            }
            
            //pr($emails_arr);
            //echo "-------------------Requester+stakeholders+engineer+restofengineer-------------------";
            //$useremail = $this->Users->find()->select('email')->where(['id !=' => $current_user['id'], 'status' => 0,'user_role_id IN' => [1]])->hydrate(false)->toArray(); //ucomment for live user role query
            //$useremail = $this->Roleusers->find()->select(['email' => 'Users.email'])->contain(['Users'])->where(['Users.id !='=>$current_user['id'],'Users.status'=> 0,'role_id IN' => [1]])->hydrate(false)->toArray();  //user role query changes
            $useremail = $this->Roleusers->find()->select(['email' => 'Users.email'])->contain(['Users'])->where(['Users.status'=> 0,'role_id IN' => [1]])->hydrate(false)->toArray();  //user role query changes
            if (!empty($useremail)) {
                $useremail = array_column($useremail, 'email');
                foreach ($useremail as $email) {
                    $emails_arr[] = $email;   // All admin
                }
            }
            //pr($emails_arr);
            //echo "-------------------Requester+stakeholders+engineer+admin-------------------";
            if ($status == 'pending_shipping' || $status == 'shipped') {
                if (!empty($order->department)) {
                    $department = $this->Departments->get($order->department);
                    if (!empty($department->ship_person_email)) {
                        //$emails_arr[] = $department->ship_person_email;
                    }
                }

                if ($status == 'pending_shipping') {
                    //$useremail = $this->Users->find()->select('email')->where(['id !=' => $current_user['id'], 'status' => 0, 'business_unit' => $select_buid, 'user_role_id' => 4])->hydrate(false)->toArray(); //ucomment for live user role query
                    $useremail = $this->Roleusers->find()->select(['email' => 'Users.email'])->contain(['Users'])->where(['Users.business_unit' => $select_buid,'Users.status'=> 0,'role_id IN' => [4]])->hydrate(false)->toArray();  //user role query changes
                    if (!empty($useremail)) {
                        $useremail = array_column($useremail, 'email');
                        foreach ($useremail as $email) {
                            $emails_arr[] = $email;   //Accountant 
                        }
                        //pr($emails_arr);
                        //echo "-------------------Requester+stakeholders+engineer+admin+Accountant-------------------";
                    }
                }
                
            }
            if ($status == 'pending_manager_approval' && in_array($order->order_type,$billback_order_type) && $for_pending_manager_approval) {   //requesting manager approval
                $emails_arr = array();
                if (!empty($order->created_by)) {
                    $user = $this->Users->get($order->created_by);
//                    if (!empty($user->email)) {
//                        $emails_arr[] = $user->email;  //requester
//                    }
                    if (!empty($user->approver_manager)) {
                        $approveremail = $this->Users->get($user->approver_manager);
                        $emails_arr[] = $approveremail->email;  //approval manager
                    }
                    //pr($emails_arr);
                    //echo "-------------------approval manager-------------------";
                }
                
                if ($order->engineer_in_charge) {
                    $engg_email = $this->Users->find()->select('email')->where(['id' => $order->engineer_in_charge,'status' => 0])->hydrate(false)->toArray();
                    if(!empty($engg_email)){
                        $emails_arr[] = $engg_email[0]['email'];  // Owner(engineer)
                    }
                }

                $approvalEmailBillbacks = Configure::read('email.approval_email_billback');
                if(!empty($approvalEmailBillbacks)){
                    foreach($approvalEmailBillbacks as $approvalEmailBillback){
                        $emails_arr[] = $approvalEmailBillback;   //Manually Defined Emails
                    }
                }
                //pr($emails_arr);
                //echo "-------------------approval manager+Manually-------------------";
                //$useremail = $this->Users->find()->select('email')->where(['id !=' => $current_user['id'], 'status' => 0,'user_role_id IN' => [1]])->hydrate(false)->toArray(); //ucomment for live user role query
                $useremail = $this->Roleusers->find()->select(['email' => 'Users.email'])->contain(['Users'])->where(['Users.status'=> 0,'role_id IN' => [1]])->hydrate(false)->toArray();  //user role query changes
                if (!empty($useremail)) {
                    $useremail = array_column($useremail, 'email');
                    foreach ($useremail as $email) {
                        $emails_arr[] = $email; // all admin
                    }
                }
                //pr($emails_arr);
                //echo "-------------------approval manager+Manually+admin-------------------";
            }else{
                if (!empty($order->created_by)) {
                    $user = $this->Users->get($order->created_by);
                    if (!empty($user->email)) {
                        //$emails_arr[] = $user->email; //Requester 
                    }
                }
            }
        } else if ($status == 'cancelled_order') {
            $emails_arr = array();
            //$engineermails = $this->Users->find()->select('email')->where(['id !=' => $current_user['id'], 'status' => 0, 'user_role_id IN' => [2]])->hydrate(false)->toArray(); //ucomment for live user role query
            $engineermails = $this->Roleusers->find()->select(['email' => 'Users.email'])->contain(['Users'])->where(['Users.status'=>0,'role_id IN' => [2]])->hydrate(false)->toArray();  //user role query changes
            if (!empty($engineermails)) {
                $useremail = array_column($engineermails, 'email');
            }
            if (!empty($useremail)) {
                foreach ($useremail as $arrs) {
                    if (filter_var($arrs, FILTER_VALIDATE_EMAIL)) {
                        $emails_arr[] = $arrs;  // All engineers
                    }
                }
            }
            
            if (!empty($order->stakeholders)) {
                $emails_arr_stack = explode(",", $order->stakeholders);
                foreach($emails_arr_stack as $emails_arr_sta){
                    array_push($emails_arr,$emails_arr_sta);  //stakeholders
                }                
            }
            
//            if (!empty($order->stakeholders)) {
//                $emails_arr = explode(",", $order->stakeholders);
//            }
            if (!empty($order->stakeholder_users)) {

                $userids = json_decode($order->stakeholder_users);
                foreach ($userids as $ids) {
                    $user = $this->Users->get($ids);
                    $emails_arr[] = $user->email;  //stakeholder_users
                }
            }

            $select_buid = ($current_user['business_unit']) ? $current_user['business_unit'] : 1;

            if ($order->engineer_in_charge) {
                //$useremail = $this->Users->find()->select('email')->where(['id'=> $order->engineer_in_charge])->hydrate(false)->toArray();
                $engg_email = $this->Users->find()->select('email')->where(['id' => $order->engineer_in_charge,'status' => 0])->hydrate(false)->toArray();
                if(!empty($engg_email)){
                    $emails_arr[] = $engg_email[0]['email'];  //owner(engineer)
                }                
                //$useremail = $this->Users->find()->select('email')->where(['id !=' => $current_user['id'], 'status' => 0, 'business_unit' => $select_buid, 'user_role_id IN' => [1, 4]])->hydrate(false)->toArray(); //ucomment for live user role query
                $useremail = $this->Roleusers->find()->select(['email' => 'Users.email'])->contain(['Users'])->where(['Users.status'=>0,'Users.business_unit' => $select_buid, 'role_id IN' => [1,4]])->hydrate(false)->toArray();  //user role query changes
                
            } else {
                //$useremail[]['email'] = Configure::read('email.from_email');
                //$emails_arr[] = Configure::read('email.from_email');
                //$useremail = $this->Users->find()->select('email')->where(['id !=' => $current_user['id'], 'status' => 0, 'business_unit' => $select_buid, 'user_role_id IN' => [1, 4]])->hydrate(false)->toArray(); //ucomment for live user role query
                $useremail = $this->Roleusers->find()->select(['email' => 'Users.email'])->contain(['Users'])->where(['Users.status'=>0,'Users.business_unit' => $select_buid, 'role_id IN' => [1,4]])->hydrate(false)->toArray();  //user role query changes
            }

            //$useremail = $this->Users->find()->select('email')->where(['id !='=>$current_user['id'],'status'=> 0,'business_unit' => $select_buid,'user_role_id IN' => [1,2,4]])->hydrate(false)->toArray();
            if (!empty($useremail)) {
                $useremail = array_column($useremail, 'email');
                foreach ($useremail as $email) {
                    $emails_arr[] = $email;  // all acountant & all admin
                }
            }
        }else if($status == 'denied_order'){
            $user = $this->Users->get($order->created_by);
            if (!empty($user->email)) {
                $emails_arr[] = $user->email; //requester
            }
        }else {
            $emails_arr = array();
            $user = $this->Users->get($order->created_by);
            if (!empty($user->email)) {
                $emails_arr[] = $user->email; //requester
            }
            //pr($emails_arr);
            //echo "---------------------requester---------------------";
            if (!empty($order->stakeholders)) {
                $emails_arr_stack = explode(",", $order->stakeholders);
                foreach($emails_arr_stack as $emails_arr_sta){
                    array_push($emails_arr,$emails_arr_sta);   //stakeholders
                }
                
            }
            //pr($emails_arr);
            //echo "---------------------requester,stakeholders---------------------";
            if ($order->engineer_in_charge) {
                $engg_email = $this->Users->find()->select('email')->where(['id' => $order->engineer_in_charge,'status' => 0])->hydrate(false)->toArray();
                if(!empty($engg_email)){
                    $emails_arr[] = $engg_email[0]['email'];  // Owner(engineer)
                }
            }
            //pr($emails_arr);
            //echo "---------------------requester,stakeholders,engineer---------------------";
            //$useremail = $this->Users->find()->select('email')->where(['id !=' => $current_user['id'], 'status' => 0,'user_role_id IN' => [1]])->hydrate(false)->toArray();  //ucomment for live user role query
            $useremail = $this->Roleusers->find()->select(['email' => 'Users.email'])->contain(['Users'])->where(['Users.status'=>0,'role_id IN' => [1]])->hydrate(false)->toArray();  //user role query changes
            if (!empty($useremail)) {
                $useremail = array_column($useremail, 'email');
                foreach ($useremail as $email) {
                    $emails_arr[] = $email;   // All admin
                }
            }
            //pr($emails_arr);
            //echo "---------------------requester,stakeholders,engineer,admin---------------------";
            $select_buid = ($current_user['business_unit']) ? $current_user['business_unit'] : 1;
            //$useremail = $this->Users->find()->select('email')->where(['id !=' => $current_user['id'], 'status' => 0, 'business_unit' => $select_buid, 'user_role_id' => 4])->hydrate(false)->toArray();  //ucomment for live user role query
            $useremail = $this->Roleusers->find()->select(['email' => 'Users.email'])->contain(['Users'])->where(['Users.status'=>0,'Users.business_unit' => $select_buid,'role_id IN' => [4]])->hydrate(false)->toArray();  //user role query changes
            
            if (!empty($useremail)) {
                $useremail = array_column($useremail, 'email');
                foreach ($useremail as $email) {
                    $emails_arr[] = $email;  //all accountants
                }
            } 
            //pr($emails_arr);
            //echo "---------------------requester,stakeholders,engineer,admin,accountants---------------------";
            /*
            $engineermails = $this->Users->find()->select('email')->where(['id !=' => $current_user['id'], 'status' => 0, 'user_role_id IN' => [2]])->hydrate(false)->toArray();
            
            if (!empty($engineermails)) {
                $useremail = array_column($engineermails, 'email');
            }
            if (!empty($useremail)) {
                foreach ($useremail as $arrs) {
                    if (filter_var($arrs, FILTER_VALIDATE_EMAIL)) {
                        $emails_arr[] = $arrs; //all engineers
                    }
                }
            }
            
            if (!empty($order->department)) {
                $department = $this->Departments->get($order->department);
                if (!empty($department->sales_person_email)) {
                    $emails_arr[] = $department->sales_person_email;  // department sales person email
                }
                if (!empty($department->purchase_person_email)) {
                    $emails_arr[] = $department->purchase_person_email;  // department purchase person email
                }
            } */            
                       
        }
        return $emails_arr;
    }
    
    
    public function getEmailsByStatus_old($id, $status,$for_pending_manager_approval = null) {
        $order = $this->Orders->get($id);
        $current_user = $this->Auth->user();
        $this->loadModel('Users');
        $this->loadModel('Roleusers');
        $this->loadModel('Departments');
        $userid = $current_user['id'];
        $billback_order_type = Configure::read('billback_order_type');
        $emails_arr = array();
        if (($status != 'generating_quotation') && ($status != 'cancelled_order') && ($status != 'denied_order')) {
            $emails_arr = array();
            //$engineermails = $this->Users->find()->select('email')->where(['id !=' => $current_user['id'], 'status' => 0, 'user_role_id IN' => [2]])->hydrate(false)->toArray(); //ucomment for live user role query
            $engineermails = $this->Roleusers->find()->select(['email' => 'Users.email'])->contain(['Users'])->where(['Users.id !='=>$current_user['id'],'Users.status'=>0,'role_id IN' => [2]])->hydrate(false)->toArray();  //user role query changes
            if (!empty($engineermails)) {
                $useremail = array_column($engineermails, 'email');
            }
            if (!empty($useremail)) {
                foreach ($useremail as $arrs) {
                    if (filter_var($arrs, FILTER_VALIDATE_EMAIL)) {
                        $emails_arr[] = $arrs;
                    }
                }
            }
            
            if (!empty($order->stakeholders)) {
                $emails_arr_stack = explode(",", $order->stakeholders);
                foreach($emails_arr_stack as $emails_arr_sta){
                    array_push($emails_arr,$emails_arr_sta);
                }
                
            }
            
            if (!empty($order->stakeholder_users)) {
                $userids = json_decode($order->stakeholder_users);
                foreach ($userids as $ids) {
                    $user = $this->Users->get($ids);
                    $emails_arr[] = $user->email;
                }
            }

            $select_buid = ($current_user['business_unit']) ? $current_user['business_unit'] : 1;
            if ($order->engineer_in_charge && $order->engineer_in_charge != $current_user['id']) {
                //$useremail = $this->Users->find()->select('email')->where(['id'=> $order->engineer_in_charge])->hydrate(false)->toArray();
                $engg_email = $this->Users->find()->select('email')->where(['id' => $order->engineer_in_charge,'status' => 0])->hydrate(false)->toArray();
                if(!empty($engg_email)){
                    $emails_arr[] = $engg_email[0]['email'];
                }
                
                //$useremail = $this->Users->find()->select('email')->where(['id !=' => $current_user['id'], 'status' => 0, 'business_unit' => $select_buid, 'user_role_id IN' => [1]])->hydrate(false)->toArray();  //ucomment for live user role query
                $useremail = $this->Roleusers->find()->select(['email' => 'Users.email'])->contain(['Users'])->where(['Users.id !='=>$current_user['id'],'Users.status'=>0,'Users.business_unit' => $select_buid, 'role_id IN' => [1]])->hydrate(false)->toArray();  //user role query changes

            } else {
                //$useremail[]['email'] = Configure::read('email.from_email');
                //$emails_arr[] = Configure::read('email.from_email');
                $useremail = $this->Users->find()->select('email')->where(['id !=' => $current_user['id'], 'status' => 0, 'business_unit' => $select_buid, 'user_role_id IN' => [1]])->hydrate(false)->toArray(); //ucomment for live user role query
                $useremail = $this->Roleusers->find()->select(['email' => 'Users.email'])->contain(['Users'])->where(['Users.id !='=>$current_user['id'],'Users.status'=>0,'Users.business_unit' => $select_buid, 'role_id IN' => [1]])->hydrate(false)->toArray();  //user role query changes
            }

            //$useremail = $this->Users->find()->select('email')->where(['id !='=>$current_user['id'],'status'=> 0,'business_unit' => $select_buid,'user_role_id IN' => [1]])->hydrate(false)->toArray();
            if (!empty($useremail)) {
                $useremail = array_column($useremail, 'email');
                foreach ($useremail as $email) {
                    $emails_arr[] = $email;
                }
            }
            if ($status == 'pending_shipping' || $status == 'shipped') {
                if (!empty($order->department)) {
                    $department = $this->Departments->get($order->department);
                    if (!empty($department->ship_person_email)) {
                        $emails_arr[] = $department->ship_person_email;
                    }
                }

                if ($status == 'pending_shipping') {
                    //$useremail = $this->Users->find()->select('email')->where(['id !=' => $current_user['id'], 'status' => 0, 'business_unit' => $select_buid, 'user_role_id' => 4])->hydrate(false)->toArray(); //ucomment for live user role query
                    $useremail = $this->Roleusers->find()->select(['email' => 'Users.email'])->contain(['Users'])->where(['Users.id !='=>$current_user['id'],'Users.status'=>0,'Users.business_unit' => $select_buid,'role_id IN' => [4]])->hydrate(false)->toArray();  //user role query changes
                    if (!empty($useremail)) {
                        $useremail = array_column($useremail, 'email');
                        foreach ($useremail as $email) {
                            $emails_arr[] = $email;
                        }
                    }
                }
            }
            if ($status == 'pending_manager_approval' && in_array($order->order_type,$billback_order_type) && $for_pending_manager_approval) {
                $emails_arr = array();
                if (!empty($order->created_by)) {
                    $user = $this->Users->get($order->created_by);
//                    if (!empty($user->email)) {
//                        $emails_arr[] = $user->email;
//                    }
                    if (!empty($user->approver_manager)) {
                        $approveremail = $this->Users->get($user->approver_manager);
                        $emails_arr[] = $approveremail->email;
                    }
                }
                $approvalEmailBillbacks = Configure::read('email.approval_email_billback');
                if(!empty($approvalEmailBillbacks)){
                    foreach($approvalEmailBillbacks as $approvalEmailBillback){
                        $emails_arr[] = $approvalEmailBillback;
                    }
                }
            }else{
                if (!empty($order->created_by)) {
                    $user = $this->Users->get($order->created_by);
                    if (!empty($user->email)) {
                        $emails_arr[] = $user->email;
                    }
                }
            }
        } else if ($status == 'cancelled_order') {
            $emails_arr = array();
            //$engineermails = $this->Users->find()->select('email')->where(['id !=' => $current_user['id'], 'status' => 0, 'user_role_id IN' => [2]])->hydrate(false)->toArray();  //ucomment for live user role query
            $engineermails = $this->Roleusers->find()->select(['email' => 'Users.email'])->contain(['Users'])->where(['Users.id !='=>$current_user['id'],'Users.status'=>0,'role_id IN' => [2]])->hydrate(false)->toArray();  //user role query changes
            if (!empty($engineermails)) {
                $useremail = array_column($engineermails, 'email');
            }
            if (!empty($useremail)) {
                foreach ($useremail as $arrs) {
                    if (filter_var($arrs, FILTER_VALIDATE_EMAIL)) {
                        $emails_arr[] = $arrs;
                    }
                }
            }
            
            if (!empty($order->stakeholders)) {
                $emails_arr_stack = explode(",", $order->stakeholders);
                foreach($emails_arr_stack as $emails_arr_sta){
                    array_push($emails_arr,$emails_arr_sta);
                }                
            }
            
//            if (!empty($order->stakeholders)) {
//                $emails_arr = explode(",", $order->stakeholders);
//            }
            if (!empty($order->stakeholder_users)) {

                $userids = json_decode($order->stakeholder_users);
                foreach ($userids as $ids) {
                    $user = $this->Users->get($ids);
                    $emails_arr[] = $user->email;
                }
            }

            $select_buid = ($current_user['business_unit']) ? $current_user['business_unit'] : 1;

            if ($order->engineer_in_charge && $order->engineer_in_charge != $current_user['id']) {
                //$useremail = $this->Users->find()->select('email')->where(['id'=> $order->engineer_in_charge])->hydrate(false)->toArray();
                $engg_email = $this->Users->find()->select('email')->where(['id' => $order->engineer_in_charge,'status' => 0])->hydrate(false)->toArray();
                if(!empty($engg_email)){
                    $emails_arr[] = $engg_email[0]['email'];
                }                
                //$useremail = $this->Users->find()->select('email')->where(['id !=' => $current_user['id'], 'status' => 0, 'business_unit' => $select_buid, 'user_role_id IN' => [1, 4]])->hydrate(false)->toArray(); //ucomment for live user role query
                $useremail = $this->Roleusers->find()->select(['email' => 'Users.email'])->contain(['Users'])->where(['Users.id !='=>$current_user['id'],'Users.status'=>0,'Users.business_unit' => $select_buid,'role_id IN' => [1,4]])->hydrate(false)->toArray();  //user role query changes
            } else {
                //$useremail[]['email'] = Configure::read('email.from_email');
                //$emails_arr[] = Configure::read('email.from_email');
                //$useremail = $this->Users->find()->select('email')->where(['id !=' => $current_user['id'], 'status' => 0, 'business_unit' => $select_buid, 'user_role_id IN' => [1, 4]])->hydrate(false)->toArray();
                $useremail = $this->Roleusers->find()->select(['email' => 'Users.email'])->contain(['Users'])->where(['Users.id !='=>$current_user['id'],'Users.status'=>0,'Users.business_unit' => $select_buid,'role_id IN' => [1,4]])->hydrate(false)->toArray();  //user role query changes
            }

            //$useremail = $this->Users->find()->select('email')->where(['id !='=>$current_user['id'],'status'=> 0,'business_unit' => $select_buid,'user_role_id IN' => [1,2,4]])->hydrate(false)->toArray();
            if (!empty($useremail)) {
                $useremail = array_column($useremail, 'email');
                foreach ($useremail as $email) {
                    $emails_arr[] = $email;
                }
            }
        }else if($status == 'denied_order'){
            $user = $this->Users->get($order->created_by);
            if (!empty($user->email)) {
                $emails_arr[] = $user->email;
            }
        }else {
            $emails_arr = array();
            //$engineermails = $this->Users->find()->select('email')->where(['id !=' => $current_user['id'], 'status' => 0, 'user_role_id IN' => [2]])->hydrate(false)->toArray();  //ucomment for live user role query
            $engineermails = $this->Roleusers->find()->select(['email' => 'Users.email'])->contain(['Users'])->where(['Users.id !='=>$current_user['id'],'Users.status'=>0,'role_id IN' => [2]])->hydrate(false)->toArray();  //user role query changes
            if (!empty($engineermails)) {
                $useremail = array_column($engineermails, 'email');
            }
            if (!empty($useremail)) {
                foreach ($useremail as $arrs) {
                    if (filter_var($arrs, FILTER_VALIDATE_EMAIL)) {
                        $emails_arr[] = $arrs;
                    }
                }
            }
            
            $select_buid = ($current_user['business_unit']) ? $current_user['business_unit'] : 1;
            //$useremail = $this->Users->find()->select('email')->where(['id !=' => $current_user['id'], 'status' => 0, 'business_unit' => $select_buid, 'user_role_id' => 4])->hydrate(false)->toArray();  //ucomment for live user role query
            $useremail = $this->Roleusers->find()->select(['email' => 'Users.email'])->contain(['Users'])->where(['Users.id !='=>$current_user['id'],'Users.status'=>0,'Users.business_unit' => $select_buid,'role_id IN' => [4]])->hydrate(false)->toArray();  //user role query changes
            if (!empty($useremail)) {
                $useremail = array_column($useremail, 'email');
                foreach ($useremail as $email) {
                    $emails_arr[] = $email;
                }
            }
            if (!empty($order->department)) {
                $department = $this->Departments->get($order->department);
                if (!empty($department->sales_person_email)) {
                    $emails_arr[] = $department->sales_person_email;
                }
                if (!empty($department->purchase_person_email)) {
                    $emails_arr[] = $department->purchase_person_email;
                }
            }
        }
        return $emails_arr;
    }

    public function sendEmailOrdersRelated($id, $status, $sub = null) {
        $order = $this->Orders->get($id, [
            'contain' => ['Sites']
        ]); 
        $order_site_name = $order->site->site_name;
        $orderdetail = $order->request_id;
        $current_user = $this->Auth->user();
        $this->loadModel('Users');
        $this->loadModel('Departments');
        $this->loadModel('BusinessUnits');
        if (!empty($order->created_by)) {
            $user = $this->Users->get($order->created_by);
        }
        if (!empty($user->business_unit)) {
            $organization = $this->BusinessUnits->get($user->business_unit);
            $buname = ($organization->name) ? $organization->name : "";
        }
        if (!empty($user->department)) {
            $department = $this->Departments->get($user->department);
            $departname = ($department->name) ? $department->name : "";
        }
        $orderProcessingCost = $this->getOrderCost($id);
        $userid = $current_user['id'];
        $billback_order_type = Configure::read('billback_order_type');
        $filePath = WWW_ROOT . "img/uploads/print_order/order" . $id . ".pdf";
        if (file_exists($filePath)) {
            $attachement = $filePath;
        } else {
            $attachement = "";
        }
        $for_pending_manager_approval = "yes";
        if($sub && $status == "pending_manager_approval"){
            $for_pending_manager_approval = "";
        }
        $emails_arr = $this->getEmailsByStatus($id, $status,$for_pending_manager_approval); // get all emails
        
        $site_url = Configure::read('site_url');
        $confidential_level = Configure::read('confidential_level');
        $billBack = '';
        if($status == 'pending_manager_approval' && in_array($order->order_type,$billback_order_type) && $for_pending_manager_approval){
            $billBack = 'yes';
            $confirm_url = Router::url(['controller' => 'orders', 'action' => 'edit'], TRUE) . '/' . $id. '/' . $order->arrover_string;
        }else{
            $confirm_url = Router::url(['controller' => 'orders', 'action' => 'edit'], TRUE) . '/' . $id;
        }
        
        $register_url = Router::url(['controller' => 'users', 'action' => 'register'], TRUE);
        $emails_arr = array_unique($emails_arr);

        $mails = array();
        if (!empty($emails_arr)) {
            foreach ($emails_arr as $arrs) {
                if (filter_var($arrs, FILTER_VALIDATE_EMAIL)) {
                    $mails[] = $arrs;
                }
            }
        }
        
        if ($sub) {
            $status_new = ucwords(str_replace("_", " ", $status));  // comment for live
            $filter_subject = $status_new .", ".$order->request_id; // comment for live
            //$filter_subject = Configure::read('order_status_subject.common');   // uncomment for live
            
        } else {
            $subject = 'order_status_subject.' . $status;
            if($status == 'pending_manager_approval')
            {
                $filter_subject = Configure::read($subject) .", ".$order->request_id;
            }
            else {
                $filter_subject = Configure::read($subject);
            }
        }
        $requestid = ($order->request_id) ? $order->request_id : "";
        $cc = array();
        $forcc = '';
        if (!empty($order->created_by)) {
            $user = $this->Users->get($order->created_by);
            if (!empty($user->email)) {
                $to[] = $user->email;
                $forcc = $user->email; // for requesting manager approval
                //$return = $this->Custom->sendEmail($template, $user->email, $variables, $filter_subject);
            }
        }
        
        $filter_subject = str_replace("XXX", $requestid, $filter_subject);
        
        if($status == 'pending_manager_approval' && in_array($order->order_type,$billback_order_type) && $for_pending_manager_approval){
            $template = 'new_order_bill_back';
            $cc[] = $forcc;
        }else{
            $template = 'order_update';
        }
        $filter_subject = $filter_subject .", Site: ".$order_site_name;  //uncomment for test server
        
        $to = $mails;
        //$to = 'dnitesh@teqmavens.com';
//        pr($to);
//        die();
        $template_message = Configure::read('new_order.description');
        $variables = array('orderdetail' => $orderdetail, 'register_url' => $register_url, 'confirm_url' => $confirm_url, 'order_status' => $status, 'site_url' => $site_url, 'orderid' => $id,'billBack' => $billBack,'template_msg' => $template_message, 'buname' => $buname, 'departname' => $departname, 'orderdata' => $order, 'userdata' => $user,'orderProcessingCost' => $orderProcessingCost,'confidential_level' => $confidential_level);
        if (!empty($mails)) {
            //$username = $user->email;
            if ($status == 'generating_quotation') {
                $return = $this->Custom->sendEmail($template, $to, $variables, $filter_subject, $attachement, $id);
            } else {
                $return = $this->Custom->sendEmail($template, $to, $variables, $filter_subject,"","","",$cc);
            }
        }

        

        /*                                                                         * * Notification Added ** */
        $this->loadModel('Notifications');
        $notifications = $this->Notifications->newEntity();
        $notifications_add = $this->Notifications->patchEntity($notifications, $this->request->getData());
        $notifications_add->action = 'status_update';
        $notifications_add->comments = $status;
        $notifications_add->order_id = $id;
        $notifications_add->created_by = $userid;
        $this->Notifications->save($notifications_add);
        /*                                                                         * * Notification Added ** */
        //if ($status == 'generating_quotation') {
        $statusarr = Configure::read('docs_status');
        if (array_key_exists($status, $statusarr)) {
            $modelArray = array('OrderLotDetails', 'WaferDetails', 'OrderDetails', 'RequiredDocuments', 'OrderNotes');
            $historyData = $this->History->fetchHistoryData('Orders', $id, 'id', $modelArray);
            $this->loadModel('RequiredDocuments');
            $docsvalue = $statusarr[$status];
            $insert = false;
            foreach ($docsvalue as $val) {
                $requiredocs = $this->RequiredDocuments->find()->where(['order_id' => $id, 'name' => $val])->hydrate(false)->toArray();
                if (empty($requiredocs)) {
                    $insert = True;
                    $reqdoc = $this->RequiredDocuments->newEntity();
                    $saveData['order_id'] = $id;
                    $saveData['name'] = $val;
                    $saveData['created_by'] = $userid;
                    $saveData['modified_by'] = $userid;
                    $docs = $this->RequiredDocuments->patchEntity($reqdoc, $saveData);
                    $this->RequiredDocuments->save($docs);
                }
            }
            if ($insert && $historyData) {
                //$this->History->saveHistoryData($id,$historyData,'OrderHistory','order_id','order_lot_details','wafer_details','order_details','OrderLotDetailHistory','WaferDetailHistory','OrderDetailHistory','order_lot_details_id','required_documents','RequiredDocumentHistory','order_notes','OrderNoteHistory');
            }
        }
        if ($status == 'complete_processing') {
            $this->waitingTimeByStatus($id);
        }
        if ($status == 'shipped' && !empty($order->created_by)) {
            $this->sendEmailOrderConfirmation($order->created_by, $id);
        }
    }

    public function sendEmailOrderConfirmation($userid, $orderid) {
        $this->loadModel('Users');
        $this->loadModel('Roleusers');
        $order = $this->Orders->get($orderid, [
            'contain' => ['Sites']
        ]);
        $order_site_name = $order->site->site_name;
        $current_user = $this->Auth->user();
        $orderdetail = $order->request_id;
        $site_url = Configure::read('site_url');
        $confirm_url = Router::url(['controller' => 'orders', 'action' => 'orderReceivedConfirmation'], TRUE) . '/' . $orderid . '/' . $userid;
        $register_url = Router::url(['controller' => 'users', 'action' => 'register'], TRUE);
        $user = $this->Users->get($userid);
        if (!empty($user->email) && (filter_var($user->email, FILTER_VALIDATE_EMAIL))) {
            $filter_subject = 'Global Wafer Service Order ' . $orderdetail . ' Confirmation';
            $filter_subject = $filter_subject .", Site: ".$order_site_name;
            $template = 'order_confirmation';
            $to = $user->email;/*
            // Comment For live
            $emails_arr = [];
            $emails_arr[] = $user->email;
            if ($order->engineer_in_charge && $order->engineer_in_charge != $current_user['id']) {
                $engg_email = $this->Users->find()->select('email')->where(['id' => $order->engineer_in_charge,'status' => 0])->hydrate(false)->toArray();
                if(!empty($engg_email)){
                    $emails_arr[] = $engg_email[0]['email'];  // Owner(engineer)
                }
            }
            
            //$useremail = $this->Users->find()->select('email')->where(['id !=' => $current_user['id'], 'status' => 0,'user_role_id IN' => [1]])->hydrate(false)->toArray(); //ucomment for live user role query
            $useremail = $this->Roleusers->find()->select(['email' => 'Users.email'])->contain(['Users'])->where(['Users.id !='=>$current_user['id'],'Users.status'=>0,'role_id IN' => [1]])->hydrate(false)->toArray();  //user role query changes
            if (!empty($useremail)) {
                $useremail = array_column($useremail, 'email');
                foreach ($useremail as $email) {
                    $emails_arr[] = $email;   // All admin
                }
            }
            $emails_arr = array_unique($emails_arr);
            $to = $emails_arr;*/
            // Comment For live
            
            $variables = array('orderdetail' => $orderdetail, 'register_url' => $register_url, 'confirm_url' => $confirm_url, 'site_url' => $site_url);
            $return = $this->Custom->sendEmail($template, $to, $variables, $filter_subject);
        }
    }

    public function orderReceivedConfirmation($id, $userid) {
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $order = $this->Orders->get($id);
        $prevStatus = $order->status;
        $updatedData = array('status' => 'order_received','modified_by' => $userid);
        if($order->status != 'order_received' && $order->for_reports == null){
            $updatedData['for_reports'] = date('Y-m-d H:i:s'); 
        }        
        $orders = $this->Orders->patchEntity($order, $updatedData);
        if ($this->Orders->save($orders)) {
            if($prevStatus != 'order_received'){
               $modelArray = array('OrderLotDetails', 'WaferDetails', 'OrderDetails', 'RequiredDocuments', 'OrderNotes');
                $historyData = $this->History->fetchHistoryData('Orders', $id, 'id', $modelArray);
                if ($historyData) {
                    $this->History->saveHistoryData($id, $historyData, 'OrderHistory', 'order_id', 'order_lot_details', 'wafer_details', 'order_details', 'OrderLotDetailHistory', 'WaferDetailHistory', 'OrderDetailHistory', 'order_lot_details_id', 'required_documents', 'RequiredDocumentHistory', 'order_notes', 'OrderNoteHistory',$userid);
                }
            }            
            //$this->sendEmailOrdersRelated($id,$status);
            $this->Flash->success(__('Order Receiving is Confirmed By You'));
        } else {
            $this->Flash->error(__('Order Received Not Confirmed By You.'));
        }
        return $this->redirect(array('controller' => 'users', 'action' => 'login'));
    }

    public function sendEmailUploadRelated($id, $status, $upload = null) {
        $order = $this->Orders->get($id, [
            'contain' => ['Sites']
        ]);
        $order_site_name = $order->site->site_name;
        $orderdetail = $order->request_id;
        $current_user = $this->Auth->user();
        $this->loadModel('Users');
        $this->loadModel('Departments');
        $userid = $current_user['id'];
        $filePath = WWW_ROOT . 'img/uploads/orders/' . $upload;
        if (file_exists($filePath)) {
            $attachement = $filePath;
        } else {
            $attachement = "";
        }

        $emails_arr = array();
        $notification_status = 'document_update';
        if ($status != 'document_update') {
            $emails_arr = $this->getEmailsByStatus($id, $status);
            if (!empty($order->created_by)) {
                $user = $this->Users->get($order->created_by);
                if (!empty($user->email)) {
                    $emails_arr[] = $user->email;
                }
                if (!empty($user->approver_manager)) {
                    $approveremail = $this->Users->get($user->approver_manager);
                    $emails_arr[] = $approveremail->email;
                }
            }
            $site_url = Configure::read('site_url');
            $confirm_url = Router::url(['controller' => 'orders', 'action' => 'edit'], TRUE) . '/' . $id;
            $register_url = Router::url(['controller' => 'users', 'action' => 'register'], TRUE);
            $emails_arr = array_unique($emails_arr);

            $mails = array();
            if (!empty($emails_arr)) {
                foreach ($emails_arr as $arrs) {
                    if (filter_var($arrs, FILTER_VALIDATE_EMAIL)) {
                        $mails[] = $arrs;
                    }
                }
            }

            $subject = 'order_status_subject.' . $status . '_on_upload';
            $requestid = ($order->request_id) ? $order->request_id : "";
            $filter_subject = Configure::read($subject);
            $filter_subject = str_replace("XXX", $requestid, $filter_subject);
            $filter_subject = $filter_subject .", Site: ".$order_site_name; //uncomment for test server
            $template = 'order_update';
            $to = $mails;
            $variables = array('orderdetail' => $orderdetail, 'register_url' => $register_url, 'confirm_url' => $confirm_url, 'order_status' => $status, 'site_url' => $site_url, 'orderid' => $id,'billBack' => null);

            if (!empty($mails)) {
                //$username = $user->email;
                if (in_array($status, array('pending_po', 'pending_start', 'processing', 'shipped'))) {
                    $return = $this->Custom->sendEmail($template, $to, $variables, $filter_subject, $attachement, $id, $upload);
                }
            }
            $notification_status = 'status_update';
        } else {
            $notification_status = 'document_update';
        }

        if ($status == 'shipped' && !empty($order->created_by)) {
            $this->sendEmailOrderConfirmation($order->created_by, $id);
        }

        if ($status == 'pending_po' || ($status == 'shipped')) {
            $modelArray = array('OrderLotDetails', 'WaferDetails', 'OrderDetails', 'RequiredDocuments', 'OrderNotes');
            $historyData = $this->History->fetchHistoryData('Orders', $id, 'id', $modelArray);
            $this->loadModel('RequiredDocuments');
            $dcname = ($status == 'pending_po') ? 'Pending PO' : 'Invoice';
            $requiredocs = $this->RequiredDocuments->find()->where(['order_id' => $id, 'name' => $dcname])->hydrate(false)->toArray();
            $insert = false;
            if (empty($requiredocs)) {
                $insert = True;
                $reqdoc = $this->RequiredDocuments->newEntity();
                $saveData['order_id'] = $id;
                $saveData['name'] = $dcname;
                $saveData['created_by'] = $userid;
                $saveData['modified_by'] = $userid;
                $docs = $this->RequiredDocuments->patchEntity($reqdoc, $saveData);
                $this->RequiredDocuments->save($docs);
            }
            if ($insert && $historyData) {
                //$this->History->saveHistoryData($id,$historyData,'OrderHistory','order_id','order_lot_details','wafer_details','order_details','OrderLotDetailHistory','WaferDetailHistory','OrderDetailHistory','order_lot_details_id','required_documents','RequiredDocumentHistory','order_notes','OrderNoteHistory');
            }
        }
        /*                                                                         * * Notification Added ** */
        $this->loadModel('Notifications');
        $notifications = $this->Notifications->newEntity();
        $notifications_add = $this->Notifications->patchEntity($notifications, $this->request->getData());
        $notifications_add->action = $notification_status;
        $notifications_add->comments = $status;
        $notifications_add->order_id = $id;
        $notifications_add->created_by = $userid;
        $this->Notifications->save($notifications_add);
        /*                                                                         * * Notification Added ** */
    }

    public function changeorderstatus($id, $status = null) {
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $current_user = $this->Auth->user();
        $this->loadModel('Users');
        $this->loadModel('Roleusers');
        $userid = $current_user['id'];
        if ($status == null) {
            $status = $this->request->data('status');
        }
        $order = $this->Orders->get($id);
        $billback_order_type = Configure::read('billback_order_type');
        $department_code_access = Configure::read('department_code_access');
        $all_cancellation_status = Configure::read('all_cancellation_status');
        $order_status_change_with_suggest = Configure::read('order_status_change_with_suggest');
        $japan_id = Configure::read('japan_id');
        $order_status_change_permission = Configure::read('order_status_change_permission');
        if(in_array($order->order_type,$billback_order_type)){
            $statuss = Configure::read('status_japan');
        }else{
            $statuss = Configure::read('status');
        }
        
        $status_index = array_keys($statuss); 
        $statusIndexCurrent = array_search($status, $status_index);
        if ($this->request->is('post')) {

            if ($order->bu_id == 0 || $order->bu_id == NULL) {
                $Users = $this->Users->find('all',[
                    'contain' => ['BusinessUnits']
                ,'conditions' => ['Users.id' => $order->created_by]])->first();
                if (!empty($Users->business_unit)) {
                    $this->loadModel('Bu');        
                    $bu_unit = $this->Bu->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['business_unit_id' => $Users->business_unit, 'status'=>0])->hydrate(false)->toArray();
                }
                if(!empty($bu_unit))
                {
                    $data['msg'] = 'Please select Business Unit!';
                    $data['status'] = 'error';
                    echo json_encode($data);
                    die(); 
                }
            }
            if((in_array($order['order_type'], $billback_order_type) || in_array($order['site_id'], $japan_id)) && $status != "draft_order" && !in_array($current_user['user_role_id'],$department_code_access)) { 
                if(!$order['dept_code'] || $order['dept_code'] == null || trim($order['dept_code']) == ''){
                    $data['msg'] = 'Please provide department code!';
                    $data['status'] = 'error';
                    echo json_encode($data);
                    die();
                }
            }
           
            if(in_array($order['site_id'], $japan_id) && $status == 'pending_manager_approval'){
                $this->updateOrderSequence($id);
            } 
            $this->loadModel('OrderHistory');
            $order_history = $this->OrderHistory->find()->where(['order_id' => $id,'status !=' => 'draft_order'])->order(['id' => 'DESC'])->hydrate(false)->toArray();
            if(empty($order_history) && $status == "pending_wafer_service_approval"){
                $site_url = Configure::read('site_url');
                $this->loadModel('Notifications');
                $userdetails = $this->Users->get($userid);
                $confirm_url = Router::url(['controller' => 'orders', 'action' => 'edit'], TRUE) . '/' . $id;

                $select_buid = ($current_user['business_unit']) ? $current_user['business_unit'] : 1;
                $mails = array();

                //comment for test server
                if ($order->engineer_in_charge) {
                    //if ($order->engineer_in_charge != $current_user['id']) {
                        $engg_email = $this->Users->find()->select('email')->where(['id' => $order->engineer_in_charge, 'status' => 0])->hydrate(false)->toArray();
                        if(!empty($engg_email))
                        {
                            $mails[] = $engg_email[0]['email'];
                        }

                    //}
                    //$useremail = $this->Users->find()->select('email')->where(['id !=' => $current_user['id'], 'status' => 0, 'business_unit' => $select_buid, 'user_role_id IN' => [1]])->hydrate(false)->toArray();//ucomment for live user role query
                    $useremail = $this->Roleusers->find()->select(['email' => 'Users.email'])->contain(['Users'])->where(['Users.status'=>0, 'Users.business_unit' => $select_buid,'role_id IN' => [1]])->hydrate(false)->toArray();  //user role query changes
                } else {
                    //$useremail = $this->Users->find()->select('email')->where(['id !=' => $current_user['id'], 'status' => 0, 'business_unit' => $select_buid, 'user_role_id IN' => [1]])->hydrate(false)->toArray();//ucomment for live user role query
                    $useremail = $this->Roleusers->find()->select(['email' => 'Users.email'])->contain(['Users'])->where(['Users.status'=>0, 'Users.business_unit' => $select_buid,'role_id IN' => [1]])->hydrate(false)->toArray();  //user role query changes
                }
                //$engineermails = $this->Users->find()->select('email')->where(['id !=' => $current_user['id'], 'status' => 0,'user_role_id IN' => [2]])->hydrate(false)->toArray(); //ucomment for live user role query
                $engineermails = $this->Roleusers->find()->select(['email' => 'Users.email'])->contain(['Users'])->where(['Users.status'=>0,'role_id IN' => [2]])->hydrate(false)->toArray();  //user role query changes
                if($engineermails){
                    if($engineermails){
                        foreach($engineermails as $engineermail){
                            array_push($useremail,$engineermail);
                        }
                    }
                }                                                                 

                /*
                // comment for live server start 
                $useremail = $this->Users->find()->select('email')->where(['id !='=>$current_user['id'],'status'=>0,'user_role_id IN' => [1,2]])->hydrate(false)->toArray(); //all engineer and amin
                if($requesterEmail){
                    $mails[] = $requesterEmail; //requester
                    //pr($mails); 
                }                                
                //echo '---------requester------------';
                if (!empty($order_update->stakeholders)) {
                    $emails_arr_stack = explode(",", $order_update->stakeholders);
                    foreach($emails_arr_stack as $emails_arr_sta){
                        array_push($mails,$emails_arr_sta);  //stakeholders
                    }                
                }
                //pr($mails);
                //echo '---------requester + stakeholders------------';
                //pr($mails);
                //echo '---------requester + stakeholders + engineer + admin------------';
                //die();  */
                // comment for live server end
                if (!empty($useremail)) {
                    $useremail = array_column($useremail, 'email');
                }

                if (!empty($useremail)) {
                    foreach ($useremail as $arrs) {
                        if (filter_var($arrs, FILTER_VALIDATE_EMAIL)) {
                            $mails[] = $arrs;
                        }
                    }
                }
                
                
                if (!empty($mails)) {
                    $mails = array_unique($mails);
                    //$this->printOrder($id);
                    $filePath = WWW_ROOT . "img/uploads/print_order/order" . $id . ".pdf";
                    if (file_exists($filePath)) {
                        $attachement = $filePath;
                    } else {
                        $attachement = "";
                    }
                    $this->newOrderEmail($id, $mails, $attachement);
                } 
                /*                                                                                                                         * * Notification Added ** */
                $notifications = $this->Notifications->newEntity();
                $notifications_add = $this->Notifications->patchEntity($notifications, $this->request->getData());
                $notifications_add->action = "new_order";
                $notifications_add->order_id = $id;
                $notifications_add->created_by = $userid;
                $this->Notifications->save($notifications_add);
                /*                                                                                                                        * * Notification Added ** */
            };
            
            $checkpermission = $this->changeStatusPermission($id);
            if($checkpermission == 1 && !in_array($status,$all_cancellation_status) && !in_array($current_user['user_role_id'],$order_status_change_with_suggest)){
                $data['msg'] = 'There may be some suggest or empty recipe in this order. Please review and make it correct to move forward.';
                $data['status'] = 'error';
                echo json_encode($data);
                die();
            }
            
            if ($statusIndexCurrent >= 2 && !in_array($status,$all_cancellation_status) && !in_array($current_user['user_role_id'],$order_status_change_permission)){ 
                if(!$order['engineer_in_charge'] || $order['engineer_in_charge'] == null){
                    $data['msg'] = 'Please assgin engineer first. Unable to change order status!';
                    $data['status'] = 'error';
                    echo json_encode($data);
                    die();
                }
            }            
            
            if (!in_array($current_user['user_role_id'],$order_status_change_permission) && in_array($current_user['user_role_id'], Configure::read('committed_date_access')) && $statusIndexCurrent >= 2 && !in_array($status,$all_cancellation_status)){ 
                if(!$order['committed_delivery_date'] || $order['committed_delivery_date'] == null){
                    $data['msg'] = 'Committed Delivery Date Required. Unable to change order status!';
                    $data['status'] = 'error';
                    echo json_encode($data);
                    die();
                }
            }
            if ($status == "shipped") {
                if($order['order_chargeable'] == 1 && $order['order_type'] != 0){
                    if ($order['po_recived'] == 1) {
                    $updatedData = array('status' => $status, 'shipped_date' => date('Y-m-d'), 'modified_by' => $userid);
                    } else {
                        if(!in_array($current_user['user_role_id'],$order_status_change_permission)){
                            $data['msg'] = 'PO not recieved. Unable to change order status!';
                            $data['status'] = 'error';
                            echo json_encode($data);
                            die();
                        }else{
                            $updatedData = array('status' => $status, 'shipped_date' => date('Y-m-d'), 'modified_by' => $userid);
                            
                        }
                        
                    }
                }else{
                    $updatedData = array('status' => $status, 'shipped_date' => date('Y-m-d'), 'modified_by' => $userid);
                }
                
            } else {
                if($status == "order_received"){
                    $updatedData = array('status' => $status, 'modified_by' => $userid);
                }else{
                    $updatedData = array('status' => $status, 'shipped_date' => '', 'modified_by' => $userid);
                }                
            }
            $status_for_report = Configure::read('status_for_report');
           
            if(in_array($status,$status_for_report) && $order->for_reports == null){
                $updatedData['for_reports'] = date('Y-m-d H:i:s'); 
            }
            
            if(!in_array($status,$status_for_report)){
                $updatedData['for_reports'] = null; 
            }

            // SOC multi site
            if(in_array($status,$status_for_report))
            {
                $this->loadModel('OrderDetails');
                $order_site_status_error = false;
                $orderDetails = $this->OrderDetails->find()->select(['order_site_status','order_site_id'])->where(['order_id' => $id,'order_recipe_type'=>1])->hydrate(false)->toArray();
                if(count($orderDetails)>0){
                    if($order['order_site_status'] == 0){
                        $order_site_status_error = true;
                    }
                    foreach($orderDetails as $orderDetail){
                        if(empty($orderDetail['order_site_status'])){
                            $order_site_status_error = true;
                        }
                    }
                    if($order_site_status_error){
                        $data['msg'] = 'Please mark all sites completed in Lot Process Status before moving to Shipped or Order Received. ';
                        $data['status'] = 'error';
                        echo json_encode($data);
                        die();
                    }
                     
                }
                
            }
            // EOC multi site

            if($status == "order_received" && $order['status'] != "shipped")
            {
                $data['msg'] = 'Please move the request to Shipped before moving to Order Received.';
                $data['status'] = 'error';
                echo json_encode($data);
                die(); 
            }
            $orders = $this->Orders->patchEntity($order, $updatedData);
            if(in_array($order['order_type'], $billback_order_type) && $status == 'pending_manager_approval'){
                $rememberString = $this->Custom->generateRandomString(20);
                $orders->arrover_string = $rememberString;
            }
            if ($this->Orders->save($orders)) {

                $modelArray = array('OrderLotDetails', 'WaferDetails', 'OrderDetails', 'RequiredDocuments', 'OrderNotes');
                $historyData = $this->History->fetchHistoryData('Orders', $id, 'id', $modelArray);

                if ($historyData) {
                    $this->History->saveHistoryData($id, $historyData, 'OrderHistory', 'order_id', 'order_lot_details', 'wafer_details', 'order_details', 'OrderLotDetailHistory', 'WaferDetailHistory', 'OrderDetailHistory', 'order_lot_details_id', 'required_documents', 'RequiredDocumentHistory', 'order_notes', 'OrderNoteHistory');
                }
                if($status == "pending_manager_approval"){
                    $sub = '';
                    $this->sendEmailOrdersRelated($id, $status, $sub);
                }
                
                $sub = 1;
                
                $this->sendEmailOrdersRelated($id, $status, $sub);
                $data['msg'] = 'Order status changed successfully!';
                $data['status'] = 'success';
            } else {
                $data['msg'] = 'Unable to change order status!';
                $data['status'] = 'error';
            }
            echo json_encode($data);
            die();
        }
    }

    public function changependingpo($id) {
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $current_user = $this->Auth->user();
        $this->loadModel('Users');
        $userid = $current_user['id'];
        $status = $this->request->data('checkval');
        
        $order = $this->Orders->get($id);
        
        $billback_order_type = Configure::read('billback_order_type');
        if(in_array($order->order_type,$billback_order_type)){
            $statuss = Configure::read('status_japan');
        }else{
            $statuss = Configure::read('status');
        }
        
        $status_index = array_keys($statuss); 
        $statusIndexCurrent = array_search($order['status'], $status_index);
        
        if ($this->request->is('post')) {
            
           
            if(!$order['engineer_in_charge'] || $order['engineer_in_charge'] == null){
                $data['msg'] = 'Please assgin engineer first. Unable to change order status!';
                $data['status'] = 'error';
                echo json_encode($data);
                die();
            }
            
            if (in_array($current_user['user_role_id'], Configure::read('committed_date_access'))){ 
                if(!$order['committed_delivery_date'] || $order['committed_delivery_date'] == null){
                    $data['msg'] = 'Committed Delivery Date Required. Unable to change order status!';
                    $data['status'] = 'error';
                    echo json_encode($data);
                    die();
                }
            }
            
            if ($status == "1") {
                $updatedData = array('status' => 'pending_start', 'po_recived' => $status);
                $statusnew = 'pending_start';
            } else {
                $updatedData = array('status' => 'generating_quotation', 'po_recived' => $status);
                $statusnew = 'generating_quotation';
            }
            
            $updatedData['for_reports'] = null; 
            
            
            $orders = $this->Orders->patchEntity($order, $updatedData);
            if ($this->Orders->save($orders)) {

                $modelArray = array('OrderLotDetails', 'WaferDetails', 'OrderDetails', 'RequiredDocuments', 'OrderNotes');
                $historyData = $this->History->fetchHistoryData('Orders', $id, 'id', $modelArray);

                if ($historyData) {
                    $this->History->saveHistoryData($id, $historyData, 'OrderHistory', 'order_id', 'order_lot_details', 'wafer_details', 'order_details', 'OrderLotDetailHistory', 'WaferDetailHistory', 'OrderDetailHistory', 'order_lot_details_id', 'required_documents', 'RequiredDocumentHistory', 'order_notes', 'OrderNoteHistory');
                }
                $sub = 1;
                $this->sendEmailStatusRelated($id, $statusnew, $sub);
                $data['msg'] = 'Po Recieved Updated Successfully!';
               $data['status'] = 'success';
                echo json_encode($data);
                die();
            } else {
                $data['msg'] = 'Unable to update PO.';
                $data['status'] = 'error';
                echo json_encode($data);
                die();
            }
        }
    }

    public function sendEmailStatusRelated($id, $status, $sub) {
        $order = $this->Orders->get($id, [
            'contain' => ['Sites']
        ]); 
        $order_site_name = $order->site->site_name;
        $orderdetail = $order->request_id;
        $current_user = $this->Auth->user();
        $this->loadModel('Users');
        $this->loadModel('Departments');
        $userid = $current_user['id'];
        $emails_arr = array();

        $emails_arr = $this->getEmailsByStatus($id, $status);
        if (!empty($order->created_by)) {
            $user = $this->Users->get($order->created_by);
            if (!empty($user->email)) {
                $emails_arr[] = $user->email;
            }
            if ($status == 'pending_start') {
                if (!empty($user->approver_manager)) {
                    $approveremail = $this->Users->get($user->approver_manager);
                    $emails_arr[] = $approveremail->email;
                }
            }
        }
        $site_url = Configure::read('site_url');
        $confirm_url = Router::url(['controller' => 'orders', 'action' => 'edit'], TRUE) . '/' . $id;
        $register_url = Router::url(['controller' => 'users', 'action' => 'register'], TRUE);
        $emails_arr = array_unique($emails_arr);

        $mails = array();
        if (!empty($emails_arr)) {
            foreach ($emails_arr as $arrs) {
                if (filter_var($arrs, FILTER_VALIDATE_EMAIL)) {
                    $mails[] = $arrs;
                }
            }
        }

        if ($sub) {
            //$filter_subject = Configure::read('order_status_subject.common');  //   comment of test
            $status_new = ucwords(str_replace("_", " ", $status));  // comment for live
            $filter_subject = $status_new .", ".$order->request_id; // comment for live
        } else {
            $subject = 'order_status_subject.' . $status;
            $filter_subject = Configure::read($subject);
        }
        $requestid = ($order->request_id) ? $order->request_id : "";
        //$filter_subject =  str_replace("XXX",$requestid,$filter_subject);
        $filter_subject = str_replace("XXX", $requestid, $filter_subject);
        $filter_subject = $filter_subject .", Site: ".$order_site_name; //uncomment for test server
        $template = 'order_update';
        $to = $mails;
        $variables = array('orderdetail' => $orderdetail, 'register_url' => $register_url, 'confirm_url' => $confirm_url, 'order_status' => $status, 'site_url' => $site_url, 'orderid' => $id,'billBack' => "");
        if (!empty($mails)) {
            $return = $this->Custom->sendEmail($template, $to, $variables, $filter_subject);
        }

        $this->loadModel('Notifications');
        $notifications = $this->Notifications->newEntity();
        $notifications_add = $this->Notifications->patchEntity($notifications, $this->request->getData());
        $notifications_add->action = 'status_update';
        $notifications_add->comments = $status;
        $notifications_add->order_id = $id;
        $notifications_add->created_by = $userid;
        $this->Notifications->save($notifications_add);
    }

    public function changeorderstatusNew($id, $status = null) { //without History
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $current_user = $this->Auth->user();
        $this->loadModel('Users');
        $userid = $current_user['id'];
        if ($status == null) {
            $status = $this->request->data('status');
        }
        $order = $this->Orders->get($id);
        $billback_order_type = Configure::read('billback_order_type');
        if(in_array($order->order_type,$billback_order_type)){
            $statuss = Configure::read('status_japan');
        }else{
            $statuss = Configure::read('status');
        }
        
        $status_index = array_keys($statuss); 
        $statusIndexCurrent = array_search($status, $status_index);
        if ($this->request->is('post')) {
            //echo $statusIndexCurrent;
             
            if(!$order['engineer_in_charge'] || $order['engineer_in_charge'] == null){
                $data['msg'] = 'Please assgin engineer first. Unable to change order status!';
                $data['status'] = 'error';
                return $data;
                die();
            }
                        
            
            if (in_array($current_user['user_role_id'], Configure::read('committed_date_access')) && $statusIndexCurrent >= 2){ 
                if(!$order['committed_delivery_date'] || $order['committed_delivery_date'] == null){
                    $data['msg'] = 'Committed Delivery Date Required. Unable to change order status!';
                    $data['status'] = 'error';
                    return $data;
                    die();
                }
            }
            
            if ($status == "shipped") {
                $updatedData = array('status' => $status, 'shipped_date' => date('Y-m-d'), 'modified_by' => $userid);
            } else {
                $updatedData = array('status' => $status, 'shipped_date' => '', 'modified_by' => $userid);
            }
            
            $status_for_report = Configure::read('status_for_report');
           
            if(in_array($status,$status_for_report)){
                $updatedData['for_reports'] = date('Y-m-d H:i:s'); 
            }else{
                $updatedData['for_reports'] = null; 
            }
            
            $orders = $this->Orders->patchEntity($order, $updatedData);
            if ($this->Orders->save($orders)) {

                $modelArray = array('OrderLotDetails', 'WaferDetails', 'OrderDetails', 'RequiredDocuments');
                $sub = 1;
                $this->sendEmailOrdersRelated($id, $status, $sub);
                $data['msg'] = 'LotId Assigned successfully!';
                $data['status'] = 'success';
                return $data;
                die();
                //echo 1;
            } else {
                $data['msg'] = "LotId did't assigned, Please try again";
                $data['status'] = 'error';
                return $data;
                die();
                //echo 0;
            }
        }
    }

    public function uploaddocument() {
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $current_user = $this->Auth->user();
        $userid = $current_user['id'];
        $this->loadModel('RequiredDocuments');
        $reqdoc = $this->RequiredDocuments->newEntity();
        //upload document
        if ($this->request->is('post')) {//echo 'pp'.$this->request->data['document'];
            $doc_name = $this->request->data['doc_name'];
            $other_doc_name = $this->request->data['other_doc_name'];
            $saveData['order_id'] = (int) $this->request->getData('orderidval');
            $order_id = (int) $this->request->getData('orderidval');  
            if($doc_name == "Other"){
                if($other_doc_name){
                    $saveData['name'] = $other_doc_name;
                }else{
                    $this->Flash->error(__('The Required Document could not be added. Please, try again.'));
                    $this->redirect(['controller' => 'orders', 'action' => 'edit', $saveData['order_id']]);
                }
            }else{
                $saveData['name'] = $doc_name;
            }         
            //$saveData['note'] = $this->request->getData('note');
            $saveData['created_by'] = $userid;
            $saveData['modified_by'] = $userid;
            $docs = $this->RequiredDocuments->patchEntity($reqdoc, $saveData);
            if ($documentupdated = $this->RequiredDocuments->save($docs)) {
                $this->Orders->updateAll(array('modified_by' => $userid), array('Orders.id' => $order_id));
                $modelArray = array('OrderLotDetails', 'WaferDetails', 'OrderDetails', 'RequiredDocuments', 'OrderNotes');
                $historyData = $this->History->fetchHistoryData('Orders', $saveData['order_id'], 'id', $modelArray);
                if ($historyData) {
                    $this->History->saveHistoryData($saveData['order_id'], $historyData, 'OrderHistory', 'order_id', 'order_lot_details', 'wafer_details', 'order_details', 'OrderLotDetailHistory', 'WaferDetailHistory', 'OrderDetailHistory', 'order_lot_details_id', 'required_documents', 'RequiredDocumentHistory', 'order_notes', 'OrderNoteHistory');
                }
                $this->loadModel('Notifications');


                /*                                                                                 * * Notification Added ** */
                $notifications = $this->Notifications->newEntity();
                $notifications_add = $this->Notifications->patchEntity($notifications, $this->request->getData());
                $notifications_add->action = "required_document";
                $notifications_add->order_id = $saveData['order_id'];
                $notifications_add->created_by = $userid;
                $this->Notifications->save($notifications_add);
                /*                                                                                 * * Notification Added ** */

                $latest_id = $documentupdated->id;
                $this->Flash->success(__('The Required Document has been added.'));
            } else {
                $this->Flash->error(__('The Required Document could not be added. Please, try again.'));
            }
            /* } */

            //$this->redirect(['controller' => 'orders', 'action' => 'view', $saveData['order_id']]);
            $this->redirect(['controller' => 'orders', 'action' => 'edit', $saveData['order_id']]);
        }
    }

    public function orderNote() {
        $current_user = $this->Auth->user();
        $userrole = $current_user['user_role_id'];
        $userid = $current_user['id'];
        $this->loadModel('OrderNotes');
        $orderNotes = $this->OrderNotes->newEntity();
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        if ($this->request->is('post')) {
            $order_id = (int) $this->request->getData('order_id');
            if (! in_array($userrole, Configure::read('order_note_access'))) {
                $this->Flash->error(__('You do not have permission to access this location. Please, try again.'));
                return $this->redirect(['action' => 'edit', $order_id]);
            }
            $note = $this->OrderNotes->patchEntity($orderNotes, $this->request->getData());
            if ($orderNote = $this->OrderNotes->save($note)) {
                $this->Orders->updateAll(array('modified_by' => $userid), array('Orders.id' => $order_id));
                $modelArray = array('OrderLotDetails', 'WaferDetails', 'OrderDetails', 'RequiredDocuments', 'OrderNotes');
                $historyData = $this->History->fetchHistoryData('Orders', $order_id, 'id', $modelArray);
                if ($historyData) {
                    $this->History->saveHistoryData($order_id, $historyData, 'OrderHistory', 'order_id', 'order_lot_details', 'wafer_details', 'order_details', 'OrderLotDetailHistory', 'WaferDetailHistory', 'OrderDetailHistory', 'order_lot_details_id', 'required_documents', 'RequiredDocumentHistory', 'order_notes', 'OrderNoteHistory');
                }
                $this->Flash->success(__('Order Note added successfully.'));
            } else {
                $this->Flash->error(__('Order Note could not be added. Please, try again.'));
            }
            $this->redirect(['controller' => 'orders', 'action' => 'edit', $order_id]);
        }
    }

    public function orderNoteUpdate() {
        $current_user = $this->Auth->user();
        $userrole = $current_user['user_role_id'];
        $userid = $current_user['id'];
        $this->loadModel('OrderNotes');
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        if ($this->request->is('post')) {
            $order_id = (int) $this->request->getData('order_id');
            if (! in_array($userrole, Configure::read('order_note_access'))) {
                $this->Flash->error(__('You do not have permission to access this location. Please, try again.'));
                return $this->redirect(['action' => 'edit', $order_id]);
            }
            $id = (int) $this->request->getData('order_note_id');
            $orderNotes = $this->OrderNotes->get($id);
            $note = $this->OrderNotes->patchEntity($orderNotes, $this->request->getData());
            if ($orderNote = $this->OrderNotes->save($note)) {
                $this->Orders->updateAll(array('modified_by' => $userid), array('Orders.id' => $order_id));
                $modelArray = array('OrderLotDetails', 'WaferDetails', 'OrderDetails', 'RequiredDocuments', 'OrderNotes');
                $historyData = $this->History->fetchHistoryData('Orders', $order_id, 'id', $modelArray);
                if ($historyData) {
                    $this->History->saveHistoryData($order_id, $historyData, 'OrderHistory', 'order_id', 'order_lot_details', 'wafer_details', 'order_details', 'OrderLotDetailHistory', 'WaferDetailHistory', 'OrderDetailHistory', 'order_lot_details_id', 'required_documents', 'RequiredDocumentHistory', 'order_notes', 'OrderNoteHistory');
                }
                $this->Flash->success(__('Order Note updated successfully.'));
            } else {
                $this->Flash->error(__('Order Note could not be added. Please, try again.'));
            }
            $this->redirect(['controller' => 'orders', 'action' => 'edit', $order_id]);
        }
    }

    public function orderChargableUpdate($id, $chargable) {
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $order = $this->Orders->get($id);
        $site_url = Configure::read('site_url');
        $current_user = $this->Auth->user();
        $userrole = $current_user['user_role_id'];
        $userid = $current_user['id'];
        if ($this->request->is('post')) {
            $order_id = $id;
            if ($userrole != 2) {
                $data['msg'] = 'You do not have permission. Please, try again.';
                $data['status'] = 'failed';
            } else {
                $order = $this->Orders->patchEntity($order, $this->request->getData());
                $order->order_chargeable = $chargable;
                $order->modified_by = $userid;
                if ($orderNote = $this->Orders->save($order)) {
                    $modelArray = array('OrderLotDetails', 'WaferDetails', 'OrderDetails', 'RequiredDocuments', 'OrderNotes');
                    $historyData = $this->History->fetchHistoryData('Orders', $order_id, 'id', $modelArray);
                    if ($historyData) {
                        $this->History->saveHistoryData($order_id, $historyData, 'OrderHistory', 'order_id', 'order_lot_details', 'wafer_details', 'order_details', 'OrderLotDetailHistory', 'WaferDetailHistory', 'OrderDetailHistory', 'order_lot_details_id', 'required_documents', 'RequiredDocumentHistory', 'order_notes', 'OrderNoteHistory');
                    }
                    $data['msg'] = 'Order updated successfully.';
                    $data['status'] = 'success';
                } else {
                    $data['msg'] = 'Order could not be updated. Please, try again.';
                    $data['status'] = 'failed';
                }
            }
            echo json_encode($data);
        } else {
            $data['msg'] = 'Order could not be updated. Please, try again.';
            $data['status'] = 'failed';
            echo json_encode($data);
        }
    }

    public function deleteNote($id = null) {
        $current_user = $this->Auth->user();
        $userrole = $current_user['user_role_id'];
        $userid = $current_user['id'];
        $this->loadModel('OrderNotes');
        //$this->request->allowMethod(['post', 'delete']);
        $order = $this->OrderNotes->get($id);
        $order_id = $order['order_id'];
        if (! in_array($userrole, Configure::read('order_note_access'))) {
            $this->Flash->error(__('You do not have permission to access this location. Please, try again.'));
            return $this->redirect(['action' => 'edit', $order_id]);
        }
        $data['status'] = 1;
        $orders = $this->OrderNotes->patchEntity($order, $data);
        if ($this->OrderNotes->save($orders)) {
            $this->Orders->updateAll(array('modified_by' => $userid), array('Orders.id' => $order_id));
            $modelArray = array('OrderLotDetails', 'WaferDetails', 'OrderDetails', 'RequiredDocuments', 'OrderNotes');
            $historyData = $this->History->fetchHistoryData('Orders', $order_id, 'id', $modelArray);
            if ($historyData) {
                $this->History->saveHistoryData($order_id, $historyData, 'OrderHistory', 'order_id', 'order_lot_details', 'wafer_details', 'order_details', 'OrderLotDetailHistory', 'WaferDetailHistory', 'OrderDetailHistory', 'order_lot_details_id', 'required_documents', 'RequiredDocumentHistory', 'order_notes', 'OrderNoteHistory');
            }
            $this->Flash->success(__('Order note deleted successfully.'));
        } else {
            $this->Flash->error(__('Order Note could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'edit', $order_id]);
    }

    public function docsupdate() {

        $current_user = $this->Auth->user();
        $userid = $current_user['id'];
        $this->loadModel('RequiredDocuments');
        $prev_upload = 0;
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $docid = $this->request->getData('requiredocid');
            $orderid = $this->request->getData('orderidval');
            $requiredoc = $this->RequiredDocuments->get($docid, [
                'contain' => []
            ]);

            if (!empty($requiredoc->uploaded_document)) {
                $prev_upload = 1;
            }
            $requiredoc = $this->RequiredDocuments->patchEntity($requiredoc, $this->request->getData());

            //upload document


            $fileUploaded = 0;
            $document_file = $this->request->data['file'];
            $docname = $document_file['name'];
            $docname = preg_replace('/[^a-zA-Z0-9-_\.]/','',$docname);
            $allowed = array('png', 'pdf', 'jpg', 'jpeg', 'gif', 'doc', 'docx', 'txt', 'xls', 'xlsx', 'xlsx');
            $ext = strtolower(pathinfo($docname, PATHINFO_EXTENSION));
            if (!empty($docname)) {
                if (in_array($ext, $allowed)) {
                    if ($document_file['error'] == 0) {
                        if (!file_exists(WWW_ROOT . 'img/uploads/orders/')) {
                            mkdir('img/uploads/orders/', 0755, true);
                        }
                        if (move_uploaded_file($document_file['tmp_name'], WWW_ROOT . 'img/uploads/orders/' . $userid . "_" . time() . "_" . $docname)) {
                            $fileUploaded = 1;
                        }
                        $requiredoc->uploaded_document = $userid . "_" . time() . '_' . $docname;
                    } else {
                        $requiredoc->uploaded_document = '';
                    }//echo $this->request->data['document'];die;
                    if ($requiredoc->name != 'Pending PO') {
                        $requiredoc->status = 'approved';
                    } else {
                        $requiredoc->status = 'received';
                    }

                    $requiredoc->modified_by = $userid;
                    //$requiredoc->modified_by = $user['id'];
                    if ($this->RequiredDocuments->save($requiredoc)) {
                        $action = '';
                        $requiredocs = Configure::read('required_document');
                        $order_type = $this->Orders->find()->select(['order_type' => 'Orders.order_type'])->where(['id' => $orderid])->hydrate(false)->first();
                        if($order_type['order_type'] == 1){
                            $change_upload_status = Configure::read('status_change_on_upload');
                        }else{
                            $change_upload_status = Configure::read('status_change_on_upload_billback');
                        }
                        $status_for_report = Configure::read('status_for_report');
                        if (in_array($requiredoc->name, $requiredocs)) {
                            if (in_array($requiredoc->name, array('Packing List Summary', 'Commercial Invoice'))) {
                                $emptydocs = $this->RequiredDocuments->find()->where(['uploaded_document IS' => null, 'order_id' => $orderid, 'name IN' => array('Packing List Summary', 'Commercial Invoice')])->hydrate(false)->toArray();
                                if (empty($emptydocs) && ($prev_upload == 0)) {
                                    $order = $this->Orders->get($orderid);
                                    $status = ($change_upload_status[$requiredoc->name]) ? $change_upload_status[$requiredoc->name] : "";
                                    $updatedData = array('status' => $status);
                                    if(in_array($status,$status_for_report) && $order->for_reports == null){
                                        $updatedData['for_reports'] = date('Y-m-d H:i:s'); 
                                    }
                                    if(!in_array($status,$status_for_report)){
                                        $updatedData['for_reports'] = null; 
                                    }
                                    $orders = $this->Orders->patchEntity($order, $updatedData);
                                    $this->Orders->save($orders);
                                    $action = $status;
                                } else {
                                    $action = 'document_update';
                                }
                            } else if (array_key_exists($requiredoc->name, $change_upload_status) && ($prev_upload == 0)) {
                                $order = $this->Orders->get($orderid);
                                $status = ($change_upload_status[$requiredoc->name]) ? $change_upload_status[$requiredoc->name] : "";
                                if ($requiredoc->name != "Pending PO") {
                                    $updatedData = array('status' => $status);
                                    $action = $status;
                                } else {
                                    $updatedData = array('status' => $order->status);
                                    $action = 'document_update';
                                }
                                
                                if(!in_array($status,$status_for_report)){
                                    $updatedData['for_reports'] = null; 
                                }
                                
                                $orders = $this->Orders->patchEntity($order, $updatedData);
                                $orders->modified_by = $userid;
                                $this->Orders->save($orders);
                                //$action = $status;
                            } else {
                                $action = 'document_update';
                            }
                            $this->sendEmailUploadRelated($orderid, $action, $requiredoc->uploaded_document);
                        } else {
                            $this->Orders->updateAll(array('modified_by' => $userid), array('Orders.id' => $orderid));
                        }

                        $modelArray = array('OrderLotDetails', 'WaferDetails', 'OrderDetails', 'RequiredDocuments', 'OrderNotes');
                        $historyData = $this->History->fetchHistoryData('Orders', $orderid, 'id', $modelArray);

                        if ($historyData) {
                            $this->History->saveHistoryData($orderid, $historyData, 'OrderHistory', 'order_id', 'order_lot_details', 'wafer_details', 'order_details', 'OrderLotDetailHistory', 'WaferDetailHistory', 'OrderDetailHistory', 'order_lot_details_id', 'required_documents', 'RequiredDocumentHistory', 'order_notes', 'OrderNoteHistory');
                        }
                        $this->Flash->success(__('The Required Document has been saved.'));
                    }
                } else {
                    $this->Flash->error(__('The Document Extension Is Not Valid. Please, try again.'));
                }
            } else {
                $this->Flash->error(__('The Document Is Not Valid. Please, try again.'));
            }
            //return $this->redirect(['controller' => 'orders', 'action' => 'view', $orderid]);
            return $this->redirect(['controller' => 'orders', 'action' => 'edit', $orderid]);
        }
    }

    public function docstatusupdate() {
        $current_user = $this->Auth->user();
        $userid = $current_user['id'];
        $this->loadModel('RequiredDocuments');
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $docid = $this->request->getData('approvedocid');
            $orderid = $this->request->getData('orderidval');
            $requiredoc = $this->RequiredDocuments->get($docid, [
                'contain' => []
            ]);
            $requiredoc = $this->RequiredDocuments->patchEntity($requiredoc, $this->request->getData());
            $requiredoc->modified_by = $userid;

            //$requiredoc->modified_by = $user['id'];
            if ($this->RequiredDocuments->save($requiredoc)) {
                $action = '';
                if (($requiredoc->name == "Pending PO") && ($requiredoc->status == "approved")) {
                    $order = $this->Orders->get($orderid);
                    $updatedData = array('status' => 'pending_start','for_reports' => null);
                    $orders = $this->Orders->patchEntity($order, $updatedData);
                    $this->Orders->save($orders);
                    $action = 'pending_start';
                    /*                                                                                     * ** Entry For Require Document *** */
                    $this->loadModel('RequiredDocuments');
                    $requiredocs = $this->RequiredDocuments->find()->where(['order_id' => $orderid, 'name' => 'Order Acknowledgement Document'])->hydrate(false)->toArray();
                    if (empty($requiredocs)) {
                        $reqdoc = $this->RequiredDocuments->newEntity();
                        $saveData['order_id'] = $orderid;
                        $saveData['name'] = 'Order Acknowledgement Document';
                        $saveData['created_by'] = $userid;
                        $docs = $this->RequiredDocuments->patchEntity($reqdoc, $saveData);
                        $this->RequiredDocuments->save($docs);
                    }
                    /*                                                                                     * ** Entry For Require Document *** */
                } else {
                    $action = 'document_update';
                }
                /*                                                                                 * * Notification Added ** */
                $this->loadModel('Notifications');
                $notifications = $this->Notifications->newEntity();
                $notifications_add = $this->Notifications->patchEntity($notifications, $this->request->getData());
                $notifications_add->action = 'status_update';
                $notifications_add->comments = $action;
                $notifications_add->order_id = $orderid;
                $notifications_add->created_by = $userid;
                $this->Notifications->save($notifications_add);
                /*                                                                                 * * Notification Added ** */
                $this->Flash->success(__('The Document Status has been changed.'));
            } else {
                $this->Flash->error(__('The Document Status has not been changed. Please, try again.'));
            }
            //return $this->redirect(['controller' => 'orders', 'action' => 'view', $orderid]);
            return $this->redirect(['controller' => 'orders', 'action' => 'edit', $orderid]);
        }
    }

    public function changeorderstatusold($id) {
        //pr($this->request->data());die;
        $fileUploaded = 0;
        $document_file = $this->request->data['file'];
        $docname = $document_file['name'];
        $docname = preg_replace('/[^a-zA-Z0-9-_\.]/','',$docname);
        $allowed = array('png', 'pdf', 'jpg', 'jpeg', 'gif', 'doc', 'docx', 'txt', 'xls', 'xlsx', 'xlsx');
        $ext = strtolower(pathinfo($docname, PATHINFO_EXTENSION));
        if (!empty($docname)) {
            if (in_array($ext, $allowed)) {
                if ($document_file['error'] == 0) {
                    if (!file_exists(WWW_ROOT . 'img/uploads/orders/')) {
                        mkdir('img/uploads/orders/', 0755, true);
                    }
                    if (move_uploaded_file($document_file['tmp_name'], WWW_ROOT . 'img/uploads/orders/' . $userid . "_" . time() . "_" . $docname)) {
                        $fileUploaded = 1;
                    }
                    $this->request->data['document'] = $userid . "_" . time() . '_' . $docname;
                } else {
                    $this->request->data['document'] = '';
                }
            } else {
                $this->Flash->error(__('The Document Extension Is Not Valid.'));
            }
        }

        /*                                                                         * ***** Upload File ******** */
        $order = $this->Orders->get($id);
        $status = $this->request->data('status');
        $updatedData = array('status' => $status);
        $orders = $this->Orders->patchEntity($order, $updatedData);
        if ($this->Orders->save($orders)) {
            $this->Flash->success(__('file uploaded successfully'));
            $this->redirect(['controller' => 'orders', 'action' => 'index']);
        } else {
            $this->Flash->error(__('file not uploaded'));
            $this->redirect(['controller' => 'orders', 'action' => 'index']);
        }
    }

    public function changeStatusPermission($id) {
        $this->loadModel('OrderDetails');
        $this->loadModel('Recipes');
        $order_detail = $this->OrderDetails->find()->where(['order_id' => $id])->hydrate(false)->toArray();
        $permission = 0; // 0 can change the status
        if (!empty($order_detail)) {
            foreach ($order_detail as $order) {
                if ($order['recipe_id'] == 0 && $order['order_recipe_type'] == 0) {
                    $permission = 1;
                }
                if ($order['recipe_id'] != 0) {
                    $recipe_detail = $this->Recipes->get(['id' => $order['recipe_id']]);
                    if ($recipe_detail->status == 3) {
                        $permission = 1;
                    }
                }
            }
        }
        return $permission;
    }

    /**
     * View method
     *
     * @param string|null $id Order id.
     * @return \Cake\Http\Response|void
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null) {
        return $this->redirect(['action' => 'index']);
        $visited = $this->request->session()->read('visited');
        $current_user = $this->Auth->user();
        if (empty($visited)) {
            $connection = ConnectionManager::get('default_history');
            $this->OrderViews = TableRegistry::get('order_views');
            $this->OrderViews->setConnection($connection);
            $data = ['user_id' => $current_user['id'], 'order_id' => $id];
            $orderViews = $this->OrderViews->newEntity();
            $orderViews = $this->OrderViews->patchEntity($orderViews, $data);

            $saved = $this->OrderViews->save($orderViews);
            if ($saved->id) {
                $session = $this->request->session();
                $session->write('visited.' . $id . '', $id);
            }
        } else {
            if (array_key_exists($id, $visited) == false) {
                $connection = ConnectionManager::get('default_history');
                $this->OrderViews = TableRegistry::get('order_views');
                $this->OrderViews->setConnection($connection);
                $data = ['user_id' => $current_user['id'], 'order_id' => $id];
                $orderViews = $this->OrderViews->newEntity();
                $orderViews = $this->OrderViews->patchEntity($orderViews, $data);

                $saved = $this->OrderViews->save($orderViews);
                if ($saved->id) {
                    $session = $this->request->session();
                    $session->write('visited.' . $id . '', $id);
                }
            }
        }


//        $connection = ConnectionManager::get('default_history');
//        $this->OrderViews = TableRegistry::get('order_views');
//        $this->OrderViews->setConnection($connection);
//        $data = ['user_id' => $current_user['id'],'order_id' => $id];
//        $orderViews = $this->OrderViews->newEntity();
//        $orderViews = $this->OrderViews->patchEntity($orderViews, $data);
//        $this->OrderViews->save($orderViews);

        $order = $this->Orders->get($id, [
            'contain' => ['OrderDetails', 'OrderLotDetails', 'WaferDetails', 'Users', 'WaferTypesLeft']
        ]);
        $this->loadModel('OrderHistory');

        $order_history = $this->OrderHistory->find()->where(['order_id' => $id, 'engineer_check !=' => 1])->order(['id' => 'DESC'])->hydrate(false)->toArray();
        $order_history_revision = $this->OrderHistory->find()->where(['order_id' => $id, 'revision' => 1])->hydrate(false)->toArray();
        $order_history_revision = count($order_history_revision);
        $internal_registrant_status = Configure::read('internal_registrant_status');
        $cancellation_status1[$order->status] = $order->status;
        $cancellation_status = Configure::read('cancellation_status');
        $cancellation_status = array_merge($cancellation_status1, $cancellation_status);
        /*
          if (($current_user['user_role_id'] == 3) && ($order->created_by != $current_user['id'])) {
          $this->redirect(['controller' => 'dashboard', 'action' => 'index']);
          } */

        $checkpermission = $this->changeStatusPermission($id);

        $this->loadModel('OrderLotDetails');
        $order_lots = $this->OrderLotDetails->find()->where(['order_id' => $id])->order(['id'])->hydrate(false)->toArray();
        $lot_count = $order_lots;

        $this->loadModel('WaferDetails');
        $wafer_details = $this->WaferDetails->find()->where(['order_id' => $id])->order(['id'])->hydrate(false)->toArray();

        $this->loadModel('OrderDetails');
        $order_details = $this->OrderDetails->find('all', ['contain' => ['RecipesLeft', 'RecipesLeft.ToolsLeft']])->where(['order_id' => $id, 'dependent_id' => 0])->order(['OrderDetails.id'])->hydrate(false)->toArray();

        $status = Configure::read('status');
        $noncharge_status = Configure::read('noncharge_status');
        $orderstatusval = $order->status;
        $orderclass = $this->statusClass($orderstatusval);

        $orderpriorityval = $order->priority_class;
        $orderaccesslevel = $this->orderaccesslevel($orderpriorityval);

        $externalpriorityval = $order->external_priority;
        $externalpriority = $this->getpriority($externalpriorityval);

        $internalpriorityval = $order->internal_priority;
        $internalpriority = $this->getpriority($internalpriorityval);

        $orderenggval = $order->engineer_in_charge;
        if ($orderenggval != '') {
            $enginner_name = $this->userDetailVal($orderenggval);
            $enginner_id = $this->userIdVal($orderenggval);
        } else {
            $enginner_name = '';
            $enginner_id = "";
        }

        $confirmation = 0;
        if ($order->status) {
            $cofimation_status_array = Configure::read('cofimation_status_array');
            if (in_array($order->status, $cofimation_status_array)) {
                $confirmation = 1;
            } else {
                $confirmation = 0;
            }
        }

        $wafer_type_id = $order->wafer_type;
        if ($wafer_type_id != '') {
            $this->loadModel('WaferTypes');
            $waferTypeDetail = $this->WaferTypes->get($wafer_type_id);
            $wafertypeval = $waferTypeDetail->wafer_type;
        } else {
            $wafertypeval = '';
        }

        $wafer_provided_by = $order->wafer_provided_by;
        if ($wafer_provided_by != 0) {
            $this->loadModel('BusinessUnits');
            $BusinessUnitsDetail = $this->BusinessUnits->get($wafer_provided_by);
            $waferprovidedval = $BusinessUnitsDetail->name;
        } else {
            $waferprovidedval = 'Customer';
        }

        $stakeholderusersval = json_decode($order->stakeholder_users);
        //pr($stakeholderusersval);
        if (!empty($stakeholderusersval)) {
            foreach ($stakeholderusersval as $holder) {
                $name[] = $this->userDetailVal($holder);
            }
            $stakeholders = implode($name, ',');
        } else {
            $stakeholders = '';
        }

        $this->loadModel('Users');
        $userid = $this->Auth->user('id');
        $this->set('userid', $userid);

        $Users = $this->Users->find('all')->where(['status' => 0])->order(['Users.id' => 'desc'])->hydrate(false)->toArray();

        $this->loadModel('Groups');

        $GroupArray = $this->Groups->find('all')->where(['Groups.order_id =' => $id])->order(['Groups.id' => 'desc'])->hydrate(false)->toArray();

        $defaultgp[] = array('id' => 0, 'name' => $order['request_id']);
        $Groups = array_merge($defaultgp, $GroupArray);


        $topgroup_id = $defaultgp[0]['id'];
        $topgroupname = $defaultgp[0]['name'];


        $conn = ConnectionManager::get('default');

        /* $sql_postpone = 'SELECT m.*,concat(sender.first_name," ",sender.last_name) senderName ,concat(receiver.first_name," ",receiver.last_name) receiverName FROM (SELECT DISTINCT * FROM messages WHERE (messages.sender_id="'.$userid.'" OR messages.receiver_id="'.$userid.'") ORDER BY id DESC) as m  INNER join users sender ON m.sender_id=sender.id INNER join users receiver ON m.receiver_id=receiver.id
          GROUP BY m.sender_id'; */

        $sql_postpone = 'SELECT m.id,m.sender_id,m.receiver_id,m.message,m.is_read,m.status,m.created_on,Concat(sender.first_name," ",sender.last_name) as senderName FROM messages m INNER JOIN users sender ON m.sender_id=sender.id WHERE m.group_id = "' . $topgroup_id . '" AND m.order_id = "' . $id . '" ORDER BY m.id';


        $stmt = $conn->execute($sql_postpone);
        $Messages = $stmt->fetchAll('assoc');

        $endrecord = end($Messages);
        $lastmsgid = $endrecord['id'];
        $sender_id = $userid;
        $group_id = $topgroup_id;
        $site_url = Router::url('/', true);
        ;
        $this->loadModel('RequiredDocuments');
        $documents = $this->RequiredDocuments->find()->where(['order_id' => $id])->order(['id' => 'desc'])->hydrate(false)->toArray();

        $splitByOrder = $this->getSplitOrderWise($id);
        $splitByLot = $this->getSplitLotWise($id);
        $recipe_list = $this->OrderDetails->find('list', ['keyField' => 'RecipesLeft.id', 'valueField' => 'RecipesLeft.recipe_name'])->select(['RecipesLeft.id', 'RecipesLeft.recipe_name'])->contain(['RecipesLeft'])->where(['order_id' => $id])->order(['OrderDetails.id'])->hydrate(false)->toArray();
        if (is_array($recipe_list)) {
            $recipe_list = array_unique($recipe_list);
        }
        $classification = WWW_ROOT . 'img/uploads/classification/classification_' . $id . '.xls';
        $shipping = WWW_ROOT . 'img/uploads/shipping/shipping_' . $id . '.xls';
        $mta = WWW_ROOT . 'img/uploads/pdf/mta' . $id . '.pdf';
        $this->set('order', $order);


        $engineer_in_charge = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                        return $row['first_name'] . ' ' . $row['last_name'];
                    }])->where(['business_unit' => $current_user['business_unit'], 'status' => 0, 'user_role_id' => 2])->hydrate(false)->toArray();
                    
        $this->loadModel('OrderViews');
        $order_views = $this->OrderViews->find()->contain(['Users'])->where(['order_id' => $id])->order(['id' => 'DESC'])->hydrate(false)->toArray();
        $allUsers = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                        return $row['first_name'] . ' ' . $row['last_name'];
                    }])->hydrate(false)->toArray();

        $this->set('engineer_in_charge', $engineer_in_charge);

        $this->set(compact('site_url', 'allUsers', 'order_history_revision', 'internal_registrant_status', 'cancellation_status', 'confirmation', 'order_views', 'order_history', 'checkpermission', 'noncharge_status', 'mta', 'classification', 'shipping', 'splitByOrder', 'splitByLot', 'recipe_list', 'documents', 'lot_count', 'wafer_details', 'order_details', 'status', 'orderclass', 'enginner_name', 'orderaccesslevel', 'externalpriority', 'internalpriority', 'stakeholders', 'waferprovidedval', 'wafertypeval', 'Users', 'Groups', 'topgroup_id', 'topgroupname', 'sender_id', 'group_id', 'Messages', 'lastmsgid', 'enginner_id'));
        $this->set('_serialize', ['order']);
    }

    public function views($id = null) {

        $current_user = $this->Auth->user();


        $order = $this->Orders->get($id, [
            'contain' => ['OrderDetails', 'OrderLotDetails', 'WaferDetails', 'Users', 'WaferTypesLeft']
        ]);

        $this->loadModel('OrderViews');
        $order_views = $this->OrderViews->find()->contain(['Users'])->where(['order_id' => $id])->order(['id' => 'DESC'])->hydrate(false)->toArray();
        //pr($order_views);
        $this->set(compact('order_views'));
        $this->set('_serialize', ['order']);
    }

    public function orderView($id) {
        $current_user = $this->Auth->user();
        $current_user = $this->Auth->user();
        $connection = ConnectionManager::get('default_history');
        $this->OrderViews = TableRegistry::get('order_views');
        $this->OrderViews->setConnection($connection);
        $data = ['user_id' => $current_user['id'], 'order_id' => $id];
        $orderViews = $this->OrderViews->newEntity();
        $orderViews = $this->OrderViews->patchEntity($orderViews, $data);

        $this->OrderViews->save($orderViews);
    }

    public function changengineerincharge($id, $engineer_in_charge = null) {
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $current_user = $this->Auth->user();
        $this->loadModel('Users');
        $userid = $current_user['id'];
        if ($engineer_in_charge == null) {
            $engineer_in_charge = $this->request->data('engineer_in_charge');
        }
        $order = $this->Orders->get($id);
        if ($this->request->is('post')) {
            $updatedData = array('engineer_in_charge' => $engineer_in_charge);
            $orders = $this->Orders->patchEntity($order, $updatedData);
            $orders->modified_by = $userid;
            if ($this->Orders->save($orders)) {
                $modelArray = array('OrderLotDetails', 'WaferDetails', 'OrderDetails', 'RequiredDocuments', 'OrderNotes');
                $historyData = $this->History->fetchHistoryData('Orders', $id, 'id', $modelArray);
                if ($historyData) {
                    $this->History->saveHistoryData($id, $historyData, 'OrderHistory', 'order_id', 'order_lot_details', 'wafer_details', 'order_details', 'OrderLotDetailHistory', 'WaferDetailHistory', 'OrderDetailHistory', 'order_lot_details_id', 'required_documents', 'RequiredDocumentHistory', 'order_notes', 'OrderNoteHistory');
                }
                echo 1;
            } else {
                echo 0;
            }
        }
    }

    public function changelotidstatus($id) {
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $current_user = $this->Auth->user();
        $this->loadModel('Users');
        $userid = $current_user['id'];

        $statposs = $this->request->data('statposs');
        $status = $this->request->data('status');

        $order = $this->Orders->get($id);
        if ($this->request->is('post')) {
            $lotid_arr = array();
            $lotid_stat_arr = array();
            $lotid_arr_count = 0;
            $lotid_stat_arr_count = 0;
            $lotid = $order->lotid;
            $lotid_stat = $order->lotid_stat;
            if (!empty($lotid)) {
                $lotid_arr = explode(',', $lotid);
                $lotid_arr_count = count($lotid_arr);
            }
            if (!empty($lotid_stat)) {
                $lotid_stat_arr = explode(',', $lotid_stat);
                $lotid_stat_arr_count = count($lotid_stat_arr);
            }
            if ($lotid_arr_count == $lotid_stat_arr_count) {
                foreach ($lotid_stat_arr as $k => $lotid_stat_array) {
                    if ($k == $statposs) {
                        $lotid_stat_arr[$statposs] = $status;
                    }
                    if ($lotid_stat_arr[$k] == "") {
                        $lotid_stat_arr[$k] = '1';
                    }
                }
            } else {
                foreach ($lotid_arr as $k => $lotid_array) {
                    if (isset($lotid_stat_arr[$k])) {
                        if ($k == $statposs) {
                            $lotid_stat_arr[$statposs] = $status;
                        } elseif ($lotid_stat_arr[$k] == "") {
                            $lotid_stat_arr[$k] = '1';
                        }
                    } else {
                        if ($k == $statposs) {
                            $lotid_stat_arr[$statposs] = $status;
                        } else {
                            $lotid_stat_arr[$k] = '1';
                        }
                    }
                }
            }
            $lotid_status = implode(',', $lotid_stat_arr);
            $updatedData = array('lotid_stat' => $lotid_status);
            $orders = $this->Orders->patchEntity($order, $updatedData);
            if ($this->Orders->save($orders)) {
                $modelArray = array('OrderLotDetails', 'WaferDetails', 'OrderDetails', 'RequiredDocuments', 'OrderNotes');
                $historyData = $this->History->fetchHistoryData('Orders', $id, 'id', $modelArray);
                if ($historyData) {
                    $this->History->saveHistoryData($id, $historyData, 'OrderHistory', 'order_id', 'order_lot_details', 'wafer_details', 'order_details', 'OrderLotDetailHistory', 'WaferDetailHistory', 'OrderDetailHistory', 'order_lot_details_id', 'required_documents', 'RequiredDocumentHistory', 'order_notes', 'OrderNoteHistory');
                }
                echo 1;
            } else {
                echo 0;
            }
        }
    }

    public function userIdVal($orderenggval) {
        $this->loadModel('Users');
        $UserDetail = $this->Users->get($orderenggval);
        $id = $UserDetail->id;
        return $id;
    }

    public function prints($id = null) {

        $order = $this->Orders->get($id, [
            'contain' => ['OrderDetails', 'OrderLotDetails', 'WaferDetails', 'Users', 'WaferTypesLeft']
        ]);

        //pr($order);

        $this->loadModel('OrderLotDetails');
        $order_lots = $this->OrderLotDetails->find()->where(['order_id' => $id])->order(['id'])->hydrate(false)->toArray();
        $lot_count = $order_lots;

        $this->loadModel('WaferDetails');
        $wafer_details = $this->WaferDetails->find()->where(['order_id' => $id])->order(['id'])->hydrate(false)->toArray();

        $this->loadModel('OrderDetails');
        //$order_details = $this->OrderDetails->find('all', ['contain' => ['RecipesLeft']])->where(['order_id' => $id, 'dependent_id' => 0])->order(['OrderDetails.id'])->hydrate(false)->toArray();
        $order_details = $this->OrderDetails->find('all', ['contain' => ['RecipesLeft', 'RecipesLeft.ToolsLeft']])->where(['order_id' => $id, 'dependent_id' => 0])->order(['OrderDetails.id'])->hydrate(false)->toArray();

        $status = Configure::read('status');
        $noncharge_status = Configure::read('noncharge_status');
        $orderstatusval = $order->status;
        $orderclass = $this->statusClass($orderstatusval);

        $orderpriorityval = $order->priority_class;
        $orderaccesslevel = $this->orderaccesslevel($orderpriorityval);

        $externalpriorityval = $order->external_priority;
        $externalpriority = $this->getpriority($externalpriorityval);

        $internalpriorityval = $order->internal_priority;
        $internalpriority = $this->getpriority($internalpriorityval);

        $orderenggval = $order->engineer_in_charge;
        if ($orderenggval != '') {
            $enginner_name = $this->userDetailVal($orderenggval);
        } else {
            $enginner_name = '';
        }

        $wafer_type_id = $order->wafer_type;
        if ($wafer_type_id != '') {
            $this->loadModel('WaferTypes');
            $waferTypeDetail = $this->WaferTypes->get($wafer_type_id);
            $wafertypeval = $waferTypeDetail->wafer_type;
        } else {
            $wafertypeval = '';
        }

        $wafer_provided_by = $order->wafer_provided_by;
        if ($wafer_provided_by != 0) {
            $this->loadModel('BusinessUnits');
            $BusinessUnitsDetail = $this->BusinessUnits->get($wafer_provided_by);
            $waferprovidedval = $BusinessUnitsDetail->name;
        } else {
            $waferprovidedval = 'Customer';
        }

        $stakeholderusersval = json_decode($order->stakeholder_users);
        //pr($stakeholderusersval);
        if (!empty($stakeholderusersval)) {
            foreach ($stakeholderusersval as $holder) {
                $name[] = $this->userDetailVal($holder);
            }
            $stakeholders = implode($name, ',');
        } else {
            $stakeholders = '';
        }


        $this->loadModel('Users');
        $userid = $this->Auth->user('id');
        $this->set('userid', $userid);

        $Users = $this->Users->find('all')->where(['status' => 0])->order(['Users.id' => 'desc'])->hydrate(false)->toArray();

        $this->loadModel('Groups');

        $GroupArray = $this->Groups->find('all')->where(['Groups.order_id =' => $id])->order(['Groups.id' => 'desc'])->hydrate(false)->toArray();

        $defaultgp[] = array('id' => 0, 'name' => $order['request_id']);
        $Groups = array_merge($defaultgp, $GroupArray);


        $topgroup_id = $defaultgp[0]['id'];
        $topgroupname = $defaultgp[0]['name'];


        $conn = ConnectionManager::get('default');

        /* $sql_postpone = 'SELECT m.*,concat(sender.first_name," ",sender.last_name) senderName ,concat(receiver.first_name," ",receiver.last_name) receiverName FROM (SELECT DISTINCT * FROM messages WHERE (messages.sender_id="'.$userid.'" OR messages.receiver_id="'.$userid.'") ORDER BY id DESC) as m  INNER join users sender ON m.sender_id=sender.id INNER join users receiver ON m.receiver_id=receiver.id
          GROUP BY m.sender_id'; */

        $sql_postpone = 'SELECT m.id,m.sender_id,m.receiver_id,m.message,m.is_read,m.status,m.created_on,Concat(sender.first_name," ",sender.last_name) as senderName FROM messages m INNER JOIN users sender ON m.sender_id=sender.id WHERE m.group_id = "' . $topgroup_id . '" AND m.order_id = "' . $id . '"';


        $stmt = $conn->execute($sql_postpone);
        $Messages = $stmt->fetchAll('assoc');

        $endrecord = end($Messages);
        $lastmsgid = $endrecord['id'];
        $sender_id = $userid;
        $group_id = $topgroup_id;

        $this->loadModel('RequiredDocuments');
        $documents = $this->RequiredDocuments->find()->where(['order_id' => $id])->order(['id' => 'desc'])->hydrate(false)->toArray();

        $splitByOrder = $this->getSplitOrderWise($id);
        $splitByLot = $this->getSplitLotWise($id);
        $recipe_list = $this->OrderDetails->find('list', ['keyField' => 'RecipesLeft.id', 'valueField' => 'RecipesLeft.recipe_name'])->select(['RecipesLeft.id', 'RecipesLeft.recipe_name'])->contain(['RecipesLeft'])->where(['order_id' => $id])->order(['OrderDetails.id'])->hydrate(false)->toArray();
        if (is_array($recipe_list)) {
            $recipe_list = array_unique($recipe_list);
        }
        $classification = WWW_ROOT . 'img/uploads/classification/classification_' . $id . '.xls';
        $shipping = WWW_ROOT . 'img/uploads/shipping/shipping_' . $id . '.xls';
        $mta = WWW_ROOT . 'img/uploads/pdf/mta' . $id . '.pdf';
        $this->set('order', $order);
        $this->set(compact('noncharge_status', 'mta', 'classification', 'shipping', 'splitByOrder', 'splitByLot', 'recipe_list', 'documents', 'lot_count', 'wafer_details', 'order_details', 'status', 'orderclass', 'enginner_name', 'orderaccesslevel', 'externalpriority', 'internalpriority', 'stakeholders', 'waferprovidedval', 'wafertypeval', 'Users', 'Groups', 'topgroup_id', 'topgroupname', 'sender_id', 'group_id', 'Messages', 'lastmsgid'));
        $this->set('_serialize', ['order']);
    }

    public function printOrder($id = null) {
        $site_url = Router::url('/', true);
        $url = $site_url . 'admin/orders/prints/' . $id;
        // echo $url;die;
//                $id = time();
        $filePath = WWW_ROOT . "img/uploads/print_order/order" . $id . ".pdf";
        // header("Content-type:application/pdf");
        // header("Content-Disposition:attachment;filename=order" . $id . ".pdf");

        \putenv('PATH=' . WWW_ROOT . '/js/phantomjs2/bin/');
        //echo '"'.WWW_ROOT . "js/phantomjs2/bin/phantomjs " . WWW_ROOT . "js/phantomjs2/examples/rasterize.js " . $url . " " . $filePath ." 2>&1".'"';exit;
        $out = \exec('/usr/bin/sudo ' . WWW_ROOT . "js/phantomjs2/bin/phantomjs " . WWW_ROOT . "js/phantomjs2/examples/rasterize.js " . $url . " " . $filePath . " 2>&1");

//                \chmod($filePath, 0666);
        \exec('chmod 0666 ' . $filePath);
        if ($this->request->is("Ajax")) {
            if (file_exists($filePath)) {
                $result['status'] = "success";
            } else {
                $result['status'] = $out . "==" . $url . ":error:" . $filePath;
            }
            echo json_encode($result);
        } else {
            return true;
        }

        // readfile($filePath);
        // return $this->redirect("/admin/orders/view/".$id."");

        exit();
    }

    public function checkPrintOrder() {
        pr($this->request->data);
        die;
    }

    public function generateMta($mta_note = null, $orderidval = null) {

        $id = !empty($this->request->data['orderidval']) ? $this->request->data['orderidval'] : $orderidval;
        $regenrate = !empty($this->request->data['regenrate']) ? $this->request->data['regenrate'] : 0;
        $note = !empty($this->request->data['mta_note']) ? $this->request->data['mta_note'] : $mta_note;
        $i = !empty($this->request->data['orderidval']) ? 1 : 0;

        if (isset($id)) {

            if ($regenrate == 1) {
                unlink(WWW_ROOT . "img/uploads/pdf/mta" . $id . ".pdf");
            }
            $this->viewBuilder()->setLayout('generate_mta');



            $orderdata = $this->Orders->get($id);
            $this->loadModel("Users");
            $this->loadModel("Departments");
            $this->loadModel("WaferTypes");
            $user = ($orderdata->created_by) ? $orderdata->created_by : "";
            $engg_in_charge = ($orderdata->engineer_in_charge) ? $orderdata->engineer_in_charge : "";
            $created_date = ($orderdata->created) ? date('m/d/Y', strtotime($orderdata->created)) : "null";
            $todaydate = date('m/d/Y');
            $wafercount = ($orderdata->wafer_count) ? $orderdata->wafer_count : 0;
            $emails = "";
            $site_url = Configure::read('site_url');
            $username = $depart = "null";
            $employeeid = "Blank";
            $cost = $totalcost = $departid = 0;
            $waferid = $wafer_type = $wafer_name = 'null';
            $wafer_type = ($orderdata->wafer_type) ? $orderdata->wafer_type : 0;

            if ($wafer_type != 0 && !empty($wafer_type)) {
                $wafer_details = $this->WaferTypes->get($wafer_type);
                $wafer_name = ($wafer_details->wafer_type) ? $wafer_details->wafer_type : 'null';
               
                //----update wafer cost from wafer type for generate MTA----> 
                if($wafer_details->cost !== $orderdata->wafer_cost){
                	$this->Orders->updateAll(array('wafer_cost' => $wafer_details->cost), array('Orders.id' => $id));
                	$cost =  $wafer_details->cost ?? 0;
                }else{
                	$cost =  $orderdata->wafer_cost ?? 0;
                } 

                $cost = number_format((float) $cost, 2, '.', '');
                //$wafer_type = ($wafer_type) ? $wafer_type : 'null';
                //$waferid = ($wafer_type) ? $wafer_type : 'null';
                $waferid = ($wafer_details->waferid) ? $wafer_details->waferid : 'null';
                $totalcost = $cost * $wafercount;
                $totalcost = number_format((float) $totalcost, 2, '.', '');
            }

            if (!empty($engg_in_charge)) {
                $userdata = $this->Users->get($engg_in_charge);
                $username = ($userdata->first_name) ? $userdata->first_name . " " . $userdata->last_name : "null";
                $employeeid = ($userdata->employee_id) ? $userdata->employee_id : "Blank";
            }
            if (!empty($user)) {
                $userdata = $this->Users->get($user);
                //$username = ($userdata->first_name) ? $userdata->first_name . " " . $userdata->last_name : "null";
                //$employeeid = ($userdata->employee_id) ? $userdata->employee_id : "NULL";
                $departid = $userdata->department;
            }
            if ($departid != 0 && !empty($departid)) {
                $department = $this->Departments->get($departid);
                $depart = $department->abbreviated_name;
            }
            $this->set(compact('note', 'site_url', 'todaydate', 'depart', 'wafer_name', 'username', 'created_date', 'employeeid', 'cost', 'totalcost', 'waferid', 'wafer_type', 'wafercount'));



            if ($i == 1) {

                // echo "hello"; die;
                // $i=0;
                $url = Router::url($this->here, true);
                $url = $url . "/" . urlencode($note) . "/" . $id;
                // echo $url;die;
				//$id = time();
                $filePath = WWW_ROOT . "img/uploads/pdf/mta" . $id . ".pdf";
                header("Content-type:application/pdf");
                header("Content-Disposition:attachment;filename=mta" . $id . ".pdf");

                $out = \shell_exec(WWW_ROOT . "js/phantomjs/bin/phantomjs " . WWW_ROOT . "js/phantomjs/examples/rasterize.js " . $url . " " . $filePath . " 2>&1");
                \chmod($filePath, 0666);
				//pr($out);


                readfile($filePath);


                exit();
                $i = 0;

                //return $this->redirect(['controller' => 'orders', 'action' => 'view', $id]);
                // exit();
            }
        }
    }

    public function checkMta() {
        if (!empty($this->request->data['id'])) {
            $id = $this->request->data['id'];
            $mta = WWW_ROOT . 'img/uploads/pdf/mta' . $id . '.pdf';
            if (file_exists($mta)) {
                $result['status'] = "success";
                $result['id'] = $id;
            } else {
                $result['status'] = 'error';
            }
            echo json_encode($result);
        } else {

            $result['status'] = 'error';
            echo json_encode($result);
        }
        exit();
    }

    public function checkClassification() {
        if (!empty($this->request->data['id'])) {
            $id = $this->request->data['id'];
            $classification = WWW_ROOT . '/img/uploads/classification/classification_' . $id . '.xls';
            if (file_exists($classification)) {
                $result['status'] = "success";
                $result['id'] = $id;
            } else {
                $result['status'] = 'error';
            }
            echo json_encode($result);
        } else {

            $result['status'] = 'error';
            echo json_encode($result);
        }
        exit();
    }

    public function checkShipping() {
        if (!empty($this->request->data['id'])) {
            $id = $this->request->data['id'];
            $shipping = WWW_ROOT . '/img/uploads/shipping/shipping_' . $id . '.xls';
            if (file_exists($shipping)) {
                $result['status'] = "success";
                $result['id'] = $id;
            } else {
                $result['status'] = 'error';
            }
            echo json_encode($result);
        } else {

            $result['status'] = 'error';
            echo json_encode($result);
        }
        exit();
    }

    public function addgroup() {
        $this->loadModel('Groups');
        $this->loadModel('Users');
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $group = $this->Groups->newEntity();
        //pr($this->request->getData());die;
        if ($this->request->is('post')) {
            $saveData['order_id'] = $this->request->getData('grouporderid');
            //$grpname = $this->request->getData('groupname');
            $orderdata = $this->Orders->get($saveData['order_id']);
            $reqid = ($orderdata->request_id) ? $orderdata->request_id : "";
            $members = $this->request->getData('User');
            if (!empty($members)) {
                //$saveData['name'] = $grpname;
                $users_first = array();
                foreach ($members as $member) {
                    $username = $this->Users->get($member);
                    $users_first[] = $username->first_name;
                }
                $saveData['name'] = implode(", ", $users_first);
                $saveData['members'] = json_encode($members);
                $saveData['created_by'] = $this->request->getData('created_by');
                $groups = $this->Groups->patchEntity($group, $saveData);
                if ($grp = $this->Groups->save($groups)) {
                    $latest_id = $grp->id;
                    $this->Flash->success(__('The group has been saved.'));
                } else {
                    $this->Flash->error(__('The group could not be saved. Please, try again.'));
                }
            }

            //$this->redirect(['controller' => 'orders', 'action' => 'view', $saveData['order_id']]);
            $this->redirect(['controller' => 'orders', 'action' => 'edit', $saveData['order_id']]);
        }
    }

    public function editGroup($id = null) {
        $this->loadModel('Groups');
        $this->loadModel('Users');
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        //$group = $this->Groups->newEntity();
        //pr($this->request->getData());die;

        $Users = $this->Users->find('all')->where(['status' => 0])->order(['Users.id' => 'desc'])->hydrate(false)->toArray();

        $groupDetails = $this->Groups->find()->where(['id' => $id])->hydrate(false)->first();
        $grpexistname = $groupDetails['name'];
        $grpexistmember = $groupDetails['members'];
        $grpexistmember = json_decode($grpexistmember);
        $this->set(compact('grpexistname', 'grpexistmember', 'Users'));
        $this->set('groupDetails', $groupDetails);
        $this->viewBuilder()->layout(false);
        $this->autoRender = false;
        $this->render('/Element/Admin/Orders/editgroup');
    }

    public function groupedit() {
        $this->loadModel('Groups');
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $updatedData = array();
        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $id = $this->request->getData('group_id');
            $order_id = $this->request->getData('order_id');
            $group = $this->Groups->get($id);

            $members = $this->request->getData('User');

            $updatedData['members'] = json_encode($members);
            $updatedData['name'] = $this->request->getData('groupname');

            $groups = $this->Groups->patchEntity($group, $updatedData);
            if ($this->Groups->save($groups)) {
                $this->Flash->success(__('The group has been saved.'));
            } else {
                $this->Flash->error(__('The group could not be saved. Please, try again.'));
            }
            //pr($data);die;
        }
        $this->redirect(['controller' => 'orders', 'action' => 'edit', $order_id]);
    }

    public function messagelisting($id = null) {
        //echo $id;
        $order_id = $this->request->getData('order_id');
        //echo $order_id;die;
        $this->loadModel('Messages');
        $this->loadModel('Users');

        $userid = $this->Auth->user('id');
        //echo $userid.'and'.$id;die;
        $this->loadModel('Users');
        $conn = ConnectionManager::get('default');

        if ($this->request->getData()) {
            $getresponse = $this->request->getData();
            /* $Messages = $this->Messages->find('m.*,Concat(sender.first_name," ",sender.last_name) as senderName', ['contain' => ['Users'] ])->where(['AND' => ['Messages.group_id' => $id,'Messages.order_id' => $order_id]])->order(['Messages.id' =>  'asc'])->hydrate(false)->toArray(); */
            $sql_postpone = 'SELECT m.id,m.sender_id,m.receiver_id,m.message,m.is_read,m.status,m.created_on,Concat(sender.first_name," ",sender.last_name) as senderName FROM messages m INNER JOIN users sender ON m.sender_id=sender.id WHERE m.group_id = "' . $id . '" AND m.order_id = "' . $order_id . '" ORDER BY m.id';
            // die;
            //echo ($sql_postpone);
            $stmt = $conn->execute($sql_postpone);
            $Messages = $stmt->fetchAll('assoc');
            $endrecord = end($Messages);
            $lastmsgid = $endrecord['id'];

            if ($getresponse['mid'] != '') {
                $msgid = $getresponse['mid'];
                $repeat = $getresponse['repeat'];
                $msgDetail = $this->Messages->find('all')->where(['Messages.id' => $msgid])->first();
                $receivergroupmsgid = $msgDetail['group_id'];

                $sendermsgid = $msgDetail['sender_id'];
                //echo 'id'.$id;
                //echo 'receivermsgid'.$receivermsgid;
                //echo 'sendermsgid'.$sendermsgid;
                //echo 'userid'.$userid;

                if ($repeat == 'repeat' && ($id == $receivergroupmsgid)) {

                    $this->Messages->updateAll(array('is_read' => 1), array('id' => $msgid));
                } elseif ($repeat == 'norepeat' && ($sendermsgid != $userid)) {
                    //$this->Messages->updateAll(array('is_read' => 1), array('id' => $msgid));
                    //echo 'receivermsgid'.$receivermsgid;
                    //echo 'sendermsgid'.$sendermsgid;
                    $this->Messages->updateAll(array('is_read' => 1), array('group_id' => $receivergroupmsgid, 'order_id' => $order_id, 'sender_id' => $sendermsgid, 'is_read' => 0));
                }
            }
        }
        $this->set(compact('lastmsgid'));
        $this->set('Messages', $Messages);
        $this->viewBuilder()->layout(false);
        $this->autoRender = false;
        $this->render('/Element/Admin/Orders/messsagelisting');
    }

    public function sortmessagelisting($id = null) {
        //echo $id;
        $order_id = $this->request->getData('order_id');
        $fromdate = $this->request->getData('fromdate');
        $todate = $this->request->getData('todate');

        //echo $order_id;die;
        $this->loadModel('Messages');
        $this->loadModel('Users');

        $userid = $this->Auth->user('id');
        //echo $userid.'and'.$id;die;
        $this->loadModel('Users');
        $conn = ConnectionManager::get('default');

        if ($this->request->getData()) {
            $getresponse = $this->request->getData();
            /* $Messages = $this->Messages->find('m.*,Concat(sender.first_name," ",sender.last_name) as senderName', ['contain' => ['Users'] ])->where(['AND' => ['Messages.group_id' => $id,'Messages.order_id' => $order_id]])->order(['Messages.id' =>  'asc'])->hydrate(false)->toArray(); */
            $sql_postpone = 'SELECT m.id,m.sender_id,m.receiver_id,m.message,m.is_read,m.status,m.created_on,Concat(sender.first_name," ",sender.last_name) as senderName FROM messages m INNER JOIN users sender ON m.sender_id=sender.id WHERE m.created_on >= "' . $fromdate . '" AND m.created_on <="' . $todate . '" AND m.group_id = "' . $id . '" AND m.order_id = "' . $order_id . '" ORDER BY m.id';
            // die;
            //echo ($sql_postpone);
            $stmt = $conn->execute($sql_postpone);
            $Messages = $stmt->fetchAll('assoc');
            //pr($Messages);
            //return true;
            $endrecord = end($Messages);
            $lastmsgid = $endrecord['id'];

            if ($getresponse['mid'] != '') {
                $msgid = $getresponse['mid'];
                $repeat = $getresponse['repeat'];
                $msgDetail = $this->Messages->find('all')->where(['Messages.id' => $msgid])->first();
                $receivergroupmsgid = $msgDetail['group_id'];

                $sendermsgid = $msgDetail['sender_id'];
                //echo 'id'.$id;
                //echo 'receivermsgid'.$receivermsgid;
                //echo 'sendermsgid'.$sendermsgid;
                //echo 'userid'.$userid;

                if ($repeat == 'repeat' && ($id == $receivergroupmsgid)) {

                    $this->Messages->updateAll(array('is_read' => 1), array('id' => $msgid));
                } elseif ($repeat == 'norepeat' && ($sendermsgid != $userid)) {
                    //$this->Messages->updateAll(array('is_read' => 1), array('id' => $msgid));
                    //echo 'receivermsgid'.$receivermsgid;
                    //echo 'sendermsgid'.$sendermsgid;
                    $this->Messages->updateAll(array('is_read' => 1), array('group_id' => $receivergroupmsgid, 'order_id' => $order_id, 'sender_id' => $sendermsgid, 'is_read' => 0));
                }
            }
        }
        $this->set(compact('lastmsgid'));
        $this->set('Messages', $Messages);
        $this->viewBuilder()->layout(false);
        $this->autoRender = false;
        $this->render('/Element/Admin/Orders/messsagelisting');
    }

    public function messagelisting1($id = null) {
        //echo $id;
        $order_id = $this->request->getData('order_id');
        //echo $order_id;die;
        $this->loadModel('Messages');
        $this->loadModel('Users');

        $userid = $this->Auth->user('id');
        //echo $userid.'and'.$id;die;
        $this->loadModel('Users');
        $conn = ConnectionManager::get('default');

        if ($this->request->getData()) {
            $getresponse = $this->request->getData();
            /* $Messages = $this->Messages->find('m.*,Concat(sender.first_name," ",sender.last_name) as senderName', ['contain' => ['Users'] ])->where(['AND' => ['Messages.group_id' => $id,'Messages.order_id' => $order_id]])->order(['Messages.id' =>  'asc'])->hydrate(false)->toArray(); */
            $sql_postpone = 'SELECT m.id,m.sender_id,m.receiver_id,m.message,m.is_read,m.status,m.created_on,Concat(sender.first_name," ",sender.last_name) as senderName FROM messages m INNER JOIN users sender ON m.sender_id=sender.id WHERE m.group_id = "' . $id . '" AND m.order_id = "' . $order_id . '" ORDER BY m.id';
            // die;
            //echo ($sql_postpone);
            $stmt = $conn->execute($sql_postpone);
            $Messages = $stmt->fetchAll('assoc');

            $sql_postpone1 = 'SELECT m.id,m.sender_id,m.receiver_id,m.message,m.is_read,m.status,m.created_on,Concat(sender.first_name," ",sender.last_name) as senderName FROM messages m INNER JOIN users sender ON m.sender_id=sender.id WHERE m.id > "' . $getresponse['mid'] . '" AND m.group_id = "' . $id . '" AND m.order_id = "' . $order_id . '" ORDER BY m.id';
            // die;
            //echo ($sql_postpone);
            $stmt1 = $conn->execute($sql_postpone1);
            $Messages1 = $stmt1->fetchAll('assoc');

            $endrecord = end($Messages);
            $lastmsgid = $endrecord['id'];

            if ($getresponse['mid'] != '') {
                $msgid = $getresponse['mid'];
                $repeat = $getresponse['repeat'];
                $msgDetail = $this->Messages->find('all')->where(['Messages.id' => $msgid])->first();
                $receivergroupmsgid = $msgDetail['group_id'];

                $sendermsgid = $msgDetail['sender_id'];
                //echo 'id'.$id;
                //echo 'receivermsgid'.$receivermsgid;
                //echo 'sendermsgid'.$sendermsgid;
                //echo 'userid'.$userid;

                if ($repeat == 'repeat' && ($id == $receivergroupmsgid)) {

                    $this->Messages->updateAll(array('is_read' => 1), array('id' => $msgid));
                } elseif ($repeat == 'norepeat' && ($sendermsgid != $userid)) {
                    //$this->Messages->updateAll(array('is_read' => 1), array('id' => $msgid));
                    //echo 'receivermsgid'.$receivermsgid;
                    //echo 'sendermsgid'.$sendermsgid;
                    $this->Messages->updateAll(array('is_read' => 1), array('group_id' => $receivergroupmsgid, 'order_id' => $order_id, 'sender_id' => $sendermsgid, 'is_read' => 0));
                }
            }
        }
        $this->set(compact('lastmsgid', 'Messages1'));
        $this->set('Messages', $Messages);
        $this->viewBuilder()->layout(false);
        $this->autoRender = false;
        $this->render('/Element/Admin/Orders/messsagelisting1');
    }

    public function groupmembers($id = null) {
        $this->loadModel('Groups');
        $this->loadModel('Users');
        $grpDetail = $this->Groups->find('all')->where(['id' => $id])->first();
        $grpMembers = json_decode($grpDetail['members']);
        $Members = array();
        if ($grpMembers) {
            foreach ($grpMembers as $member) {
                $UserDeatil = $this->Users->find('all')->where(['id' => $member])->first();
                $Members[] = $UserDeatil['first_name'] . ' ' . $UserDeatil['last_name'];
            }
        }
        $this->set('Members', $Members);
        $this->viewBuilder()->layout(false);
        $this->autoRender = false;
        $this->render('/Element/Admin/Orders/memberslisting');

        //pr($Members);die;
        //echo json_encode(array('member' => $Members));
        //die;
    }

    public function send($stackholders = null) {

        $this->loadModel('Messages');
        $this->loadModel('Users');
        $this->loadModel('Orders');
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $message = $this->Messages->newEntity();
        // pr($this->request->getData('order_id'));die;
        if ($this->request->is('post')) {
            $message = $this->Messages->patchEntity($message, $this->request->getData());
            $message->order_id = $this->request->getData('order_id');
            $message->group_id = $this->request->getData('group_id');
            $email_arr = array();
            if ($msg = $this->Messages->save($message)) {
                $latest_id = $msg->id;
                $msgDetail = $this->Messages->find('all', ['contain' => ['Users']])->where(['Messages.id' => $latest_id])->first();


                $result = $this->latestMessageAppend($msgDetail);


                if ($msg->group_id != 0) {

                    $this->loadModel('Groups');
                    $msgDetail = $this->Groups->find('all')->where(['Groups.id' => $msg->group_id])->first();
                    $membersid = json_decode($msgDetail->members);
                    $senderid = $msg->sender_id;
                    if (($key = array_search($senderid, $membersid)) !== false) {
                        unset($membersid[$key]);
                    }

                    foreach ($membersid as $emaildata) {
                        $userdata = $this->Users->find('all')->where(['Users.id' => $emaildata])->first();
                        $email_arr[] = $userdata->email;
                    }

                    if ($stackholders) {
                        $order_stakeholders = $this->Orders->find()->select(['stackholders' => 'Orders.stakeholders'])->where(['id' => $message->order_id])->hydrate(false)->first();
                        if (!empty($order_stakeholders)) {
                            $stack_email_arr = explode(',', $order_stakeholders['stackholders']);
                            foreach ($stack_email_arr as $emaildata) {
                                $email_arr[] = $emaildata;
                            }
                        }
                    }

                    if (!empty($email_arr)) {
                        $this->sendEmailNotification($email_arr, $msg->message, $message->order_id, $msg->sender_id, $msg->group_id);
                    }
                } else {

                    $email_arr[] = $this->emailBasedOnRole($message->order_id);

                    if ($stackholders) {
                        $order_stakeholders = $this->Orders->find()->select(['stackholders' => 'Orders.stakeholders'])->where(['id' => $message->order_id])->hydrate(false)->first();
                        if (!empty($order_stakeholders['stackholders'])) {
                            $stack_email_arr = explode(',', $order_stakeholders['stackholders']);
                            foreach ($stack_email_arr as $emaildata) {
                                $email_arr[] = $emaildata;
                            }
                        }
                    }

                    if (!empty($email_arr)) {
                        $this->sendEmailNotification($email_arr, $msg->message, $message->order_id, $msg->sender_id);
                    }
                }
                echo json_encode(array('mid' => $latest_id, 'status' => 1, 'result' => $result));
                die;
            }
            $this->Flash->error(__('The message could not be saved. Please, try again.'));
        }
    }

    public function emailBasedOnRole($orderid) {
        $currentUser = $this->Auth->user();
        $this->loadModel('Users');
        $userrole = $currentUser['user_role_id'];
        $orderdata = $this->Orders->get($orderid);
        if ($userrole != 3) {
            $userid = $orderdata->created_by;
            $useremail = $this->Users->get($userid);
            return $useremail->email;
        } else {
            if (!empty($orderdata->engineer_in_charge)) {
                $useremail = $this->Users->get($orderdata->engineer_in_charge);
                return $useremail->email;
            } else {

                return 'david.Rosenthal@us.tel.com';
                //return 'wesley.sherow@us.tel.com';
            }
        }
    }

    public function sendEmailNotification($email_arr, $msg, $orderid, $senderid, $groupId = null) {

        $site_url = Configure::read('site_url');
        $login_link = Router::url(['controller' => 'users', 'action' => 'login'], TRUE);

        //pr($email_arr); pr($msg); pr($orderid); pr($senderid); die;

        $this->loadModel('Users');
        $this->loadModel('Orders');
        $this->loadModel('Messages');
        $group = '';
        if ($groupId) {
            $messages = $this->Messages->find()->where(['order_id' => $orderid, 'group_id' => $groupId])->order(['id' => 'desc'])->limit(10)->hydrate(false)->toArray();
            $group = '(Group)';
        } else {
            $messages = $this->Messages->find()->where(['order_id' => $orderid])->order(['id' => 'desc'])->limit(10)->hydrate(false)->toArray();
        }


        $all_messages = [];
        foreach ($messages as $k => $message) {

            $date = date('y-m-d-h-i-s');
            $middle = strtotime($message['created_on']);

            $new_date = date('d-M-Y', $middle);
            $time = date('h:ia', $middle);
            $userdata = $this->Users->find('all')->where(['Users.id' => $message['sender_id']])->first();
            $all_messages[$k]['message'] = $message['message'];
            $all_messages[$k]['senderName'] = $userdata->first_name . " " . $userdata->last_name;
            $all_messages[$k]['date'] = $new_date;
            $all_messages[$k]['time'] = $time;
        }

        $orderdata = $this->Orders->get($orderid);
        $order_requestid = $orderdata->request_id;
        $userdata = $this->Users->find('all')->where(['Users.id' => $senderid])->first();
        $userwithmsg = $userdata->first_name . " " . $userdata->last_name . ":" . $msg;
        $filter_subject = 'Global Wafer Service Order Number: ' . $order_requestid . $group . ' Messages';
        $template = 'message_tempate';

        //$new_array[] = 'tqminternal@gmail.com';
        //$new_array[] = 'dnitesh@teqmavens.com';

        foreach ($email_arr as $email_ar) {
            $order_link = Router::url(['controller' => 'orders', 'action' => 'edit', '?' => ['email' => $email_ar], $orderid, 'chatarea'], TRUE);
            $variables = array('userwithmsg' => $all_messages, 'login_link' => $login_link, 'order_link' => $order_link, 'site_url' => $site_url);
            $to = $email_ar;
            $return = $this->Custom->sendEmail($template, $to, $variables, $filter_subject);
        }
    }

    public function decodeImage() {
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $data = $this->request->getData();
        if ($data) {
            if ($data['file']['name']) {
                if (!$data['file']['error']) {
                    $name = md5(rand(100, 200));
                    $ext = explode('.', $data['file']['name']);
                    $filename = $name . '.' . $ext[1];

                    $destination = WWW_ROOT . "img/uploads/msg/" . $filename; //change this directory
                    $location = $data["file"]["tmp_name"];
                    move_uploaded_file($location, $destination);

                    echo Router::url('/webroot/img/uploads/msg/' . $filename, true); //change this URL
                } else {
                    echo $message = 'Ooops!  Your upload triggered the following error:  ' . $_FILES['file']['error'];
                }
            }
        }
    }

    public function latestMessageAppend($msgDetail) {
        $LoginUser = $this->Auth->User();
        // print_r($msgDetail); die;
        $sendername = $LoginUser['first_name'] . ' ' . $LoginUser['last_name'];
        // $created_on = date("D M d Y H:i:s", strtotime($msgDetail['created_on']));
        $created_on = date("d m Y", strtotime($msgDetail['created_on']));
        $created_on = str_replace(" ", "/", $created_on);
        $message = $msgDetail['message'];
        $site_url = Configure::read('site_url');
        $messagehtml = ' <script src="' . $site_url . 'js/jdenticon1.8.0.js"></script> <div class="chat-message left">';
        //$messagehtml .=  '<img class="message-avatar" src="img/a1.jpg" alt="" >';
        $messagehtml.='<div class="message"><canvas width="80" height="80" data-jdenticon-value="' . $sendername . '"></canvas>';
        $messagehtml .= '<a class="message-author" href="#">' . $sendername . '</a>
<span class="message-date">' . $created_on . '</span></div>';
        $messagehtml .= '<div class="message-content-right"><span class="message-content">' . $message . '</span>';
        $messagehtml .= '</div>';
        $messagehtml .='</div>';
        return $messagehtml;

        //pr($messagehtml);die;
    }

    public function searchGroup() {
        $this->loadModel('Groups');
        $search = $this->request->getData();
        $searchtext = $search['searchtext'];
        $order_id = $search['order_id'];


        $searchDetailArray = $this->Groups->find('all')->where(['order_id' => $order_id, 'name like' => '%' . $searchtext . '%'])->order(['Groups.id' => 'desc'])->hydrate(false)->toArray();

        $defaultOrderArray = $this->Orders->find('all')->where(['id' => $order_id])->hydrate(false)->first();

        $defaultgp[] = array('id' => 0, 'name' => $defaultOrderArray['request_id']);
        $searchDetail = array_merge($defaultgp, $searchDetailArray);


        $searchuserhtml = '';
        //pr($searchDetail);die;
        foreach ($searchDetail as $Detail) {
            $groupId = $Detail['id'];
            $groupname = $Detail['name'];
            $searchuserhtml .= '<div class="chat-user chatstatus">';
            //$searchuserhtml .= '<span class="chat-user-img"> <img class="chat-avatar" src="img/a1.jpg" alt="" ><span class="badge badge-primary user-online"></span> </span>';

            $searchuserhtml .= '<div class="chat-user-name">
<a href="javascript:void(0);" class = "chatlist" data-name="' . $groupname . '" data-attr=' . $groupId . '>' . $groupname . '</a>
</div>';

            $searchuserhtml .= '</div>';
        }
        echo $searchuserhtml;
        die;
    }

    public function userDetailVal($orderenggval) {
        $this->loadModel('Users');
        $UserDetail = $this->Users->get($orderenggval);
        $name = $UserDetail->first_name . ' ' . $UserDetail->last_name;
        return $name;
    }

    public function statusClass($status) {
        $class = '';
        $pendingStatus = Configure::read('pending_order');
        $processingStatus = Configure::read('processing_order');
        $completedStatus = Configure::read('completed_order');
        $cancelledStatus = Configure::read('cancelled_order');
        if (in_array($status, $pendingStatus)) {
            $class = 'label-pending';
        } elseif (in_array($status, $processingStatus)) {
            $class = 'label-processing';
        } elseif (in_array($status, $completedStatus)) {
            $class = 'label-processing';
        } elseif (in_array($status, $processingStatus)) {
            $class = 'label-primary';
        } elseif (in_array($status, $cancelledStatus)) {
            $class = 'label-cancelled';
        }
        return $class;
    }

    public function orderaccesslevel($val) {
        $accessLevel = '';
        if ($val == '1') {
            $accessLevel = 'Individual Level';
        } elseif ($val == '2') {
            $accessLevel = 'Department Level';
        } elseif ($val == '3') {
            $accessLevel = 'Business Unit Level';
        } elseif ($val == '4') {
            $accessLevel = 'TEL Level';
        } elseif ($val == '5') {
            $accessLevel = 'External Level';
        }

        return $accessLevel;
    }

    public function getpriority($val) {
        $priority = "";
        if ($val == '0') {
            $priority = 'Normal';
        } elseif ($val == '1') {
            $priority = 'Medium';
        } elseif ($val == '2') {
            $priority = 'High';
        }
        return $priority;
    }

    public function completedorders() 
    {
        $completed_order = Configure::read('completed_order');
        $completed_order_for_status = Configure::read('completed_order_for_status_sort');
        $user = $this->request->session()->read('Auth.User');
        $status = Configure::read('shipping_status');
        $accountant_status = Configure::read('shipping_status');
        $billback_order_type = Configure::read('billback_order_type');
        $this->loadModel('Users');
        $this->loadModel('Roleusers');
        $this->loadModel('BusinessUnits');
        $this->loadModel('Departments');
        $condition = array();
        $getstatus = array('0' => 'Active', '1' => 'Inactive', "3" => "Suggested",'2' => 'Select All');  // for department
        $condition_for_normal_query = [];
        $options = array();
        $options_for_normal_query = array();
        if (!in_array($user['user_role_id'], array(5))) {
            /* if($user['user_role_id'] == 1)
              {
              $options['Users.business_unit'] = $user['business_unit'];
              }
              if (in_array($user['user_role_id'],array(2,3,4,6,7,8))) { // Internal Registrant
              if(empty($this->request->query('clear')))
              {

              $options['Orders.department'] = (!empty($this->request->query('search_department'))) ? $this->request->query('search_department') :  $user['department'];
              $options['Orders.created_by'] = (!empty($this->request->query('requestor'))) ? $this->request->query('requestor') :  $user['id'];
              }


              if ($user['user_role_id'] == 2) { // Internal Registrant
              if(empty($this->request->query('clear')))
              {
              $options['Orders.engineer_in_charge'] = (!empty($this->request->query('owner'))) ? $this->request->query('owner') :  $user['id'];
              }
              }
              }

              if($user['user_role_id'] == 1)
              {
              $options['Users.business_unit'] = $user['business_unit'];
              } */
            if (in_array($user['user_role_id'], array(3))) { // Internal Registrant
                
                /** Get All orders of the requester's organisation : 20200630 */
                //$options['Orders.created_by'] = $user['id'];
                
                
                //Uncomment this code for new functionality
                
                $user_organisation_id = $user['business_unit'];
               // $DepartmentIDs = $this->Departments->find('all')->select(['ids'=>'GROUP_CONCAT(id)'])->where(['business_unit_id'=>$user_organisation_id, 'status'=>0])->hydrate(false)->toArray();
               $DepartmentIDs = $this->Departments->find('all')->select(['ids'=>'GROUP_CONCAT(id)'])->hydrate(false)->toArray();
                $DepartmentIDs = (!empty($DepartmentIDs) && isset($DepartmentIDs[0]['ids']))?$DepartmentIDs[0]['ids']:'';                 
                $options['Orders.department in'] = explode(',',$DepartmentIDs);
                $options_for_normal_query[] = "Orders.department in (".$DepartmentIDs.")";
                
                //Uncomment this code for new functionality 
                
                if (empty($this->request->query('clear'))) {
                    if (empty($this->request->query)) {
                        //$options['Orders.department'] = $user['department'];
                        //$options['Orders.created_by'] = $user['id'];
                        $options_for_normal_query[] = 'Orders.created_by = '."'".$user['id']."'";
                    }
                }


                if ($user['user_role_id'] == 2) { // Internal Registrant
                    if (empty($this->request->query('clear'))) {
                        if (empty($this->request->query)) {
                            //  $options['Orders.engineer_in_charge'] =  $user['id'];
                        }
                    }
                }
            }




            //if ($user['user_role_id'] == 3) { // Internal Registrant
            /* $options['Orders.created_by'] = $user['id'];
              $options['Users.business_unit'] = $user['business_unit'];
              $options['Users.department'] = $user['department'];
              $options['Orders.engineer_in_charge'] = $user['id'];
              if ($user['business_unit'] == 1) {
              //'business_unit','department','public','TEL','user','tel_strictly_confidential','tel_confidential','individual'
              $options['Orders.confidential_level IN'] = array('TEL', 'public', 'tel_strictly_confidential', 'tel_confidential');
              } else {
              $options['Orders.confidential_level IN'] = array('public');
              } */
            /* $organization = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['id' => $user['business_unit'], 'status !=' => 2])->hydrate(false)->toArray();
              $department = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['business_unit_id' => $user['business_unit'], 'status !=' => 2])->hydrate(false)->toArray();
              $requestor_array = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
              return $row['first_name'] . ' ' . $row['last_name'];
              }])->where(['status' => 0, 'business_unit' => $user['business_unit']])->hydrate(false)->toArray(); */
        } else {
            /* $requestor_array = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
              return $row['first_name'] . ' ' . $row['last_name'];
              }])->where(['status' => 0])->hydrate(false)->toArray();
              $organization = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['status !=' => 2])->hydrate(false)->toArray();
              $department = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['status !=' => 2])->hydrate(false)->toArray(); */
        }

        
        $requestor_array = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                        return $row['first_name'] . ' ' . $row['last_name'];
                    }])->where(['status' => 0])->hydrate(false)->toArray();
        $organization = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'abbreviated_name'])->where(['status !=' => 2])->hydrate(false)->toArray();
        
//        $owner_array = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
//                        return $row['first_name'] . ' ' . $row['last_name'];
//                    }])->where(['status' => 0, 'user_role_id' => 2])->hydrate(false)->toArray(); //ucomment for live user role query
        $owner_array = $this->Roleusers->find('list', ['keyField' => 'user_id', 'valueField' => function($row) {
            return $row['user']['first_name'] . ' ' . $row['user']['last_name'];
            }])->where(['Users.status' => 0, 'role_id' => 2])->contain(['Users'])->order(['Users.first_name' => 'asc'])->hydrate(false)->toArray(); //user role query changes
        $search_organization = '';
        if (empty($this->request->query('clear'))) {
            if($this->request->query('site_id')){
                $searchordersiteid = $this->request->query('site_id');
                $searchordersiteids  = implode(',', $searchordersiteid);
                $condition_for_normal_query[] = 'Orders.site_id IN ('.$searchordersiteids.')';
                $condition['Orders.site_id IN']  = $searchordersiteid;
            }
            else{
                if(!isset($_GET['site_id'])){
                    $searchordersiteid  = $this->logged_in_user_site_id();
                    if($searchordersiteid>0){
                        $condition_for_normal_query[] = 'Orders.site_id IN ('.$searchordersiteid.')';
                        $condition['Orders.site_id IN']  = $searchordersiteid;
                    }                
                }
            }
            if ($this->request->query('search_program')) {
                $search_program = $this->request->query('search_program');
                $condition_for_normal_query[] = 'Orders.program LIKE '."'".trim($search_program)."'";
                $condition['Orders.program LIKE'] = '%' . trim($search_program) . '%';
            }

            if ($this->request->query('search_project')) {
                $search_project = $this->request->query('search_project');
                $condition_for_normal_query[] = 'Orders.project LIKE '."'".trim($search_project)."'";
                $condition['Orders.project LIKE'] = '%' . trim($search_project) . '%';
            }
            if ($this->request->query('orderstatus')) {
                $orderstatus = $this->request->query('orderstatus');
                $condition_for_normal_query[] = 'Orders.status = '."'".trim($orderstatus)."'";
                $condition['Orders.status'] = trim($orderstatus);
            }
            if (!empty($this->request->query('requestor'))) {
                $requestor = $this->request->query('requestor');
                $condition_for_normal_query[] = 'Orders.created_by = '."'".trim($requestor)."'";
                $condition['Orders.created_by'] = trim($requestor);
            } else if (array_key_exists("requestor", $this->request->query())) {
                $requestor = $this->request->query('requestor');
            }
            /* else {
              $condition['Orders.created_by'] = ($user['id']) ? $user['id'] : "";
              } */

            if ($this->request->query('owner')) {
                $owner = $this->request->query('owner');
                $condition_for_normal_query[] = 'Orders.engineer_in_charge = '."'".trim($owner)."'";
                $condition['Orders.engineer_in_charge'] = trim($owner);
            }

            if ($this->request->query('search_requestdate')) {
                $search_requestdate = $this->request->query('search_requestdate');
                $condition_for_normal_query[] = 'Orders.created LIKE '."'".$search_requestdate."'";
                $condition['Orders.created LIKE'] = '%' . $search_requestdate . '%';
            }

            if ($this->request->query('search_orderid')) {
                $search_orderid = $this->request->query('search_orderid');
                $condition_for_normal_query[] = 'Orders.request_id LIKE '."'".trim($search_orderid)."'";
                //$condition['Orders.request_id LIKE'] = '%' . trim($search_orderid) . '%';
                $condition['OR'] = ['Orders.request_id LIKE' =>'%' . trim($search_orderid) . '%', 'Orders.prev_req_id LIKE' =>  '%' . trim($search_orderid) . '%'];
                //$condition['Orders.request_id'] = trim($search_orderid);
            }
            $search_organization = $search_department = '';
            $searchstatus = 0; //default
            if ($this->request->query('status') || ($this->request->query('status') == '0')) {
                $searchstatus = $this->request->query('status');
                if($searchstatus == 2){
                    $departmentCondition['Departments.status !='] = $searchstatus;
                }else{
                    $departmentCondition['Departments.status'] = $searchstatus;
                }
            }
            if ($this->request->query('search_organization')) {
                $search_organization = $this->request->query('search_organization');
                $departmentCondition['Departments.business_unit_id'] = $search_organization;
                $condition_for_normal_query[] = 'Users.business_unit = '."'".trim($search_organization)."'";
                $condition['Users.business_unit'] = trim($search_organization);
                $sortedDepartments = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'abbreviated_name'])->where($departmentCondition)->hydrate(false)->toArray();
                //$sortedDepartments = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'abbreviated_name'])->where(['Departments.business_unit_id' => $search_organization,'Departments.status' => $searchstatus])->hydrate(false)->toArray();
//                $sortedDepartments = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'abbreviated_name'])->where(['Departments.business_unit_id' => $search_organization,'Departments.status !=' => 2])->hydrate(false)->toArray();
            } else if (array_key_exists("search_organization", $this->request->query())) {
                $search_organization = $this->request->query('search_organization');
                $departmentCondition['Departments.business_unit_id'] = $search_organization;
                $sortedDepartments = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'abbreviated_name'])->where($departmentCondition)->hydrate(false)->toArray();
                //$sortedDepartments = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'abbreviated_name'])->where(['Departments.business_unit_id' => $search_organization,'Departments.status' => $searchstatus])->hydrate(false)->toArray();
//                $sortedDepartments = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'abbreviated_name'])->where(['Departments.business_unit_id' => $search_organization,'Departments.status !=' => 2])->hydrate(false)->toArray();

            }
            /* else {
              $condition['Users.business_unit'] = ($user['business_unit']) ? $user['business_unit'] : "";
              } */

            if ($this->request->query('search_department') && $this->request->query('search_organization')) {
                $search_department = $this->request->query('search_department');
                $condition['Orders.department'] = trim($search_department);
                $condition_for_normal_query[] = 'Orders.department = '."'".trim($search_department)."'";
            } else if (array_key_exists("search_department", $this->request->query())) {
                $search_department = $this->request->query('search_department');
            }
            /* else {
              $condition['Orders.department'] = ($user['department']) ? $user['department'] : "";
              }
              if ($user['user_role_id'] == 3) { // Internal Registrant
              $condition['Orders.created_by'] = $user['id'];
              } */
        }
        //$department = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['status !=' => 2,'business_unit_id' => $search_organization])->hydrate(false)->toArray();
        $department = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'abbreviated_name'])->where(['status !=' => 2])->hydrate(false)->toArray();
        $condition['Orders.status IN'] = $completed_order;
        $condition['Orders.is_deleted'] = 0;
        
        
        
        $historyTable = "(SELECT * FROM ( SELECT id his_id, order_id, request_id, created created_his, status status_his FROM worldwaferdb_history.order_history WHERE status IN ('complete_processing','pending_shipping') ORDER BY FIELD(status, 'complete_processing') DESC LIMIT 18446744073709551615 ) AS ord_his GROUP BY order_id )";

            $completedOrders_old = $this->Orders->find('all')
                ->contain([
                    'Users',
                    'UsersLeft',
                    'OrderHistoryToVerCount' => function($q) {
                            return $q->select(['OrderHistoryToVerCount.order_id', 'total' => $q->func()->count('order_id')])->group(['order_id']);
                        },
                    'OrderHistoryVerCount' => function($q) {
                            return $q->select(['OrderHistoryVerCount.order_id', 'total' => $q->func()->count('order_id')])->group(['order_id'])->where(['revision' => 1]);
                        }, 'OrderHistory' => function($q) {
                            return $q->where(['OrderHistory.status' => 'pending_shipping']);
                        }, 'OrderHistoryNew' => function($q) {
                            return $q->where(['OrderHistoryNew.status' => 'complete_processing']);
                        }, 'Sites'=> function($q) { 
                            return $q->select(['id','site_name','flag']); 
                        }
                ])
                ->join([
                    'ord_his' => [
                        'table' => $historyTable,
                        'type' => 'left',
                        'conditions' => 'ord_his.order_id = Orders.id',                    
                    ]
                ])
                ->where([
                    'Orders.status IN' => $completed_order, 
                    'is_deleted' => 0
                ])
                ->Where(array('AND' => $condition))
                ->Where(array('OR' => $options))
                ->order([
                    'FIELD(Orders.status,"pending_shipping", "shipped", "order_received")',
                    'Orders.shipped_date' => 'desc',
                    'ord_his.created_his' => 'desc',
                    '(Orders.engineer_in_charge IS NULL)' => 'desc'
                ])->hydrate(false);
        
        //pr($completedOrders_old);
        
        
        /* raw query for sorting
        $completed_order_for_normal_query = join("', '", $completed_order);
        $conn = ConnectionManager::get('default');
            //$sql_postpone = "SELECT * FROM  `testing_table1` WHERE  `4` LIKE  '" . $data['request_id'] . "' LIMIT 1";
        $sql_postpone = "SELECT Orders.id id,Orders.request_id, Orders.status,order_type,expidite_flag,order_chargeable,desired_date,po_recived,program,shipped_date,wafer_count,Orders.created,Orders.created_by,Orders.document,UsersLeft.first_name,UsersLeft.last_name,Users.first_name users_first_name,Users.last_name users_last_name,s.flag flag,s.site_name,Users.approver_manager FROM orders Orders LEFT JOIN 
            (SELECT * FROM ( SELECT id his_id, order_id, request_id, created created_his, status status_his FROM worldwaferdb_history.order_history 
            WHERE status IN ('complete_processing','pending_shipping') ORDER BY FIELD(status, 'complete_processing') DESC LIMIT 18446744073709551615 )
            AS ord_his GROUP BY order_id ) ord_his ON ord_his.order_id = Orders.id INNER JOIN users Users ON Users.id = Orders.created_by INNER JOIN sites 
            s ON s.id = Orders.site_id LEFT JOIN users UsersLeft ON UsersLeft.id = Orders.engineer_in_charge WHERE Orders.status IN 
            ('".$completed_order_for_normal_query."') AND Orders.is_deleted = 0 ";

        if(!empty($condition_for_normal_query)){                      
            $sql_postpone .="AND (". implode(' AND ', $condition_for_normal_query).")"; 
        }
        if(!empty($options_for_normal_query)){
            $options_for_normal_query = join("', '", $options);
            $sql_postpone .="OR ('".implode(' AND ', $options_for_normal_query)."')"; 
        }

        $sql_postpone .= "ORDER BY FIELD(Orders.status, 'pending_shipping', 'shipped', 'order_received') , 
            Orders.shipped_date DESC , ord_his.created_his DESC, Orders.engineer_in_charge IS NULL DESC LIMIT 25";
        //$orders = $conn->execute($sql_postpone);
        //$completedOrders_old = $stmt->fetchAll('assoc');
        //pr($completedOrders_old);
        
        */
        /* main query 
        $orders = $this->Orders->find('all', [
                    'contain' => ['Users','OrderHistoryToVerCount' => function($q) {
                            return $q->select(['OrderHistoryToVerCount.order_id', 'total' => $q->func()->count('order_id')])->group(['order_id']);
                        }, 'OrderHistoryVerCount' => function($q) {
                            return $q->select(['OrderHistoryVerCount.order_id', 'total' => $q->func()->count('order_id')])->group(['order_id'])->where(['revision' => 1]);
                        }, 'OrderHistory' => function($q) {
                            return $q->where(['OrderHistory.status' => 'pending_shipping']);
                        }, 'OrderHistoryNew' => function($q) {
                            return $q->where(['OrderHistoryNew.status' => 'complete_processing']);
                        }, 'Sites'=> function($q) { 
                            return $q->select(['id','site_name','flag']); 
                        }]
                        ])->where(['Orders.status IN' => $completed_order, 'is_deleted' => 0])->where(['OR' => $options])->order(['FIELD(Orders.status,"pending_shipping") desc','(Orders.processing_complete_date)' => 'desc','(Orders.shipped_date)' => 'desc','(Orders.engineer_in_charge IS NULL)' => 'desc']);
                        //])->where(['Orders.status IN' => $completed_order, 'is_deleted' => 0])->where(['OR' => $options])->order(['(Orders.shipped_date)' => 'desc','(Orders.engineer_in_charge IS NULL)' => 'desc','FIELD(Orders.status,'.$completed_order_for_status.') ASC']);
                        //])->where(['Orders.status IN' => $completed_order, 'is_deleted' => 0])->where(['OR' => $options])->order(['Orders.status', 'Orders.modified' => 'desc']);
        */
//        $this->loadModel('OrderHistory');
//        $orders_new = '';
//          if(!empty($orders)){
//             foreach($orders as $order){
//                pr($completedOrder);
//                die();
//                $revision = $this->OrderHistory->find()->where(['order_id' => $completedOrder['id'],'revision' => 1])->hydrate(false)->toArray();
//                $totalversion = $this->OrderHistory->find()->where(['order_id' => $completedOrder['id']])->hydrate(false)->toArray();
//                $processing_complete_date_by_status = '';
//                $completedatebyhistory = $this->OrderHistory->find()->where(['order_id' => $completedOrder['id'],'status' => 'complete_processing'])->limit(1)->hydrate(false)->toArray();
//                $completedatebyhistory1 = $this->OrderHistory->find()->where(['order_id' => $completedOrder['id'],'status' => 'pending_shipping'])->limit(1)->hydrate(false)->toArray();
//                if(!empty($completedatebyhistory)){
//                    //echo "hey".$completedatebyhistory[0]['order_id'].'<br>';
//                    $processing_complete_date_by_status = $completedatebyhistory[0]['created'];
//                } else if(!empty($completedatebyhistory1)){
//                    //echo "hello".$completedatebyhistory1[0]['order_id'].'<br>';
//                    $processing_complete_date_by_status = $completedatebyhistory1[0]['created'];
//                }
//                $orders_old->processing_complete_date_by_status = $processing_complete_date_by_status;
//                $orders->version = count($revision);
//                $orders->total_version =  count($totalversion);
              
                //$orders[] = $order;
//                pr($orders);
//                die();
//
//            }
//          }
//        $order = $orders_old->patchEntity($orders_old, $orders);
//       //pr($orders_old);
//       pr($orders_old);
//       die();

            $this->paginate = [
                'maxLimit' => Configure::read('listing_rows'),
                'limit' => Configure::read('listing_rows'),
                'contain' => ['Users', 'UsersLeft'],
                //'conditions' => $condition,
                //'order' => ['Orders.id' => 'desc']
            ];

            $completedOrders = $this->paginate($completedOrders_old);
            $this->set(compact('searchordersiteid','owner','owner_array','billback_order_type','orderstatus','search_requestdate', 'search_orderid', 'search_organization', 'search_department', 'organization', 'department', 'search_program', 'search_project', 'requestor', 'requestor_array', 'completedOrders', 'status','sortedDepartments','getstatus','searchstatus'));
            $this->set('_serialize', ['completedOrders']);
    }

    public function cancelledorders() {
        $cancelled_order = Configure::read('cancelled_order');
        $cancelled_order_for_status = Configure::read('cancelled_order_for_status_sort');
        $user = $this->request->session()->read('Auth.User');
        $japan_id = Configure::read('japan_id');
        $status = Configure::read('status');
        $status_japan = Configure::read('status_japan');
        $accountant_status = Configure::read('accountant_status');
        $billback_order_type = Configure::read('billback_order_type');
        $this->loadModel('Users');
        $this->loadModel('BusinessUnits');
        $this->loadModel('Departments');
        $getstatus = array('0' => 'Active', '1' => 'Inactive', "3" => "Suggested",'2' => 'Select All');  // for department
        $condition = array();
        $options = array();
        if (!in_array($user['user_role_id'], array(5))) {


            /* if($user['user_role_id'] == 1)
              {
              $options['Users.business_unit'] = $user['business_unit'];
              } */
            if (in_array($user['user_role_id'], array(3))) { // Internal Registrant
                
                /** Get All orders of the requester's organisation : 20200630 */
                
                //$options['Orders.created_by'] = $user['id'];
                
                //Uncomment this code for new functionality
                
                $user_organisation_id = $user['business_unit'];
            //    $DepartmentIDs = $this->Departments->find('all')->select(['ids'=>'GROUP_CONCAT(id)'])->where(['business_unit_id'=>$user_organisation_id, 'status'=>0])->hydrate(false)->toArray();
                $DepartmentIDs = $this->Departments->find('all')->select(['ids'=>'GROUP_CONCAT(id)'])->hydrate(false)->toArray();
                $DepartmentIDs = (!empty($DepartmentIDs) && isset($DepartmentIDs[0]['ids']))?$DepartmentIDs[0]['ids']:'';                 
                $options['Orders.department in'] = explode(',',$DepartmentIDs);
                $options_for_normal_query[] = "Orders.department in (".$DepartmentIDs.")";
                
                //Uncomment this code for new functionality 
                /** Get All orders of the requester's organisation : 20200630 */
                
                if (empty($this->request->query('clear'))) {
                    if (empty($this->request->query)) {
                        //$options['Orders.department'] = $user['department'];
                        $options['Orders.created_by'] = $user['id'];
                    }
                }


                if ($user['user_role_id'] == 2) { // Internal Registrant
                    if (empty($this->request->query('clear'))) {
                        if (empty($this->request->query)) {
                            // $options['Orders.engineer_in_charge'] =  $user['id'];
                        }
                    }
                }
            }



            /*  $organization = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['id' => $user['business_unit'], 'status !=' => 2])->hydrate(false)->toArray();
              $department = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['business_unit_id' => $user['business_unit'], 'status !=' => 2])->hydrate(false)->toArray();
              $requestor_array = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
              return $row['first_name'] . ' ' . $row['last_name'];
              }])->where(['status' => 0, 'business_unit' => $user['business_unit']])->hydrate(false)->toArray(); */
        } else {
            /* $requestor_array = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
              return $row['first_name'] . ' ' . $row['last_name'];
              }])->where(['status' => 0])->hydrate(false)->toArray();
              $organization = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['status !=' => 2])->hydrate(false)->toArray();
              $department = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['status !=' => 2])->hydrate(false)->toArray();

             */
        }
        $requestor_array = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                        return $row['first_name'] . ' ' . $row['last_name'];
                    }])->where(['status' => 0])->hydrate(false)->toArray();
        $organization = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'abbreviated_name'])->where(['status !=' => 2])->hydrate(false)->toArray();
        
        $search_organization = '';
        if (empty($this->request->query('clear'))) {
            if($this->request->query('site_id')){
                $searchordersiteid = $this->request->query('site_id');
                //$searchordersiteids  = implode(',', $searchordersiteid);
                $condition['Orders.site_id IN']  = $searchordersiteid;
            }
            else{
                if(!isset($_GET['site_id'])){ 
                    $searchordersiteid  = $this->logged_in_user_site_id();
                    if($searchordersiteid>0){                     
                        $condition['Orders.site_id IN']  = $searchordersiteid;
                    }                
                }
            }
            if ($this->request->query('search_program')) {
                $search_program = $this->request->query('search_program');
                $condition['Orders.program LIKE'] = '%' . trim($search_program) . '%';
            }

            if ($this->request->query('search_project')) {
                $search_project = $this->request->query('search_project');
                $condition['Orders.project LIKE'] = '%' . trim($search_project) . '%';
            }

            if (!empty($this->request->query('requestor'))) {
                $requestor = $this->request->query('requestor');
                $condition['Orders.created_by'] = trim($requestor);
            } else if (array_key_exists("requestor", $this->request->query())) {
                $requestor = $this->request->query('requestor');
            } /* else {
              $condition['Orders.created_by'] = ($user['id']) ? $user['id'] : "";
              } */

            if ($this->request->query('owner')) {
                $owner = $this->request->query('owner');
                $condition['Orders.engineer_in_charge'] = trim($owner);
            }

            if ($this->request->query('search_requestdate')) {
                $search_requestdate = $this->request->query('search_requestdate');
                $condition['Orders.created LIKE'] = '%' . $search_requestdate . '%';
            }

            if ($this->request->query('search_orderid')) {
                $search_orderid = $this->request->query('search_orderid');
                //$condition['Orders.request_id'] = trim($search_orderid);
                $condition['OR'] = ['Orders.request_id LIKE' =>'%' . trim($search_orderid) . '%', 'Orders.prev_req_id LIKE' =>  '%' . trim($search_orderid) . '%'];
            }
            $search_organization = $search_department = '';
            $searchstatus = 0; //default
            if ($this->request->query('status') || ($this->request->query('status') == '0')) {
                $searchstatus = $this->request->query('status');
                if($searchstatus == 2){
                    $departmentCondition['Departments.status !='] = $searchstatus;
                }else{
                    $departmentCondition['Departments.status'] = $searchstatus;
                }
            }
            if ($this->request->query('search_organization')) {
                $search_organization = $this->request->query('search_organization');
                $departmentCondition['Departments.business_unit_id'] = $search_organization;
                $condition['Users.business_unit'] = trim($search_organization);
                $sortedDepartments = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'abbreviated_name'])->where($departmentCondition)->hydrate(false)->toArray();
                //$sortedDepartments = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'abbreviated_name'])->where(['Departments.business_unit_id' => $search_organization,'Departments.status' => $searchstatus])->hydrate(false)->toArray();
//                $sortedDepartments = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'abbreviated_name'])->where(['Departments.business_unit_id' => $search_organization,'Departments.status !=' => 2])->hydrate(false)->toArray();
            } else if (array_key_exists("search_organization", $this->request->query())) {
                $search_organization = $this->request->query('search_organization');
                $departmentCondition['Departments.business_unit_id'] = $search_organization;
                $sortedDepartments = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'abbreviated_name'])->where($departmentCondition)->hydrate(false)->toArray();
                //$sortedDepartments = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'abbreviated_name'])->where(['Departments.business_unit_id' => $search_organization,'Departments.status' => $searchstatus])->hydrate(false)->toArray();
//                $sortedDepartments = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'abbreviated_name'])->where(['Departments.business_unit_id' => $search_organization,'Departments.status !=' => 2])->hydrate(false)->toArray();
            }

            if ($this->request->query('search_department') && $this->request->query('search_organization')) {
                $search_department = $this->request->query('search_department');
                $condition['Orders.department'] = trim($search_department);
            } else if (array_key_exists("search_department", $this->request->query())) {
                $search_department = $this->request->query('search_department');
            }
        }
        //$department = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['status !=' => 2,'business_unit_id' => $search_organization])->hydrate(false)->toArray();
        $department = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'abbreviated_name'])->where(['status !=' => 2])->hydrate(false)->toArray();
        $condition['Orders.status IN'] = $cancelled_order;
        $condition['Orders.is_deleted'] = 0;
        $orders = $this->Orders->find('all', [
                    'contain' => ['Users','Sites'=> function($q) { return $q->select(['id','site_name','flag']); }]
                ])->where(['Orders.status IN' => $cancelled_order, 'is_deleted' => 0])->where(['OR' => $options])->order(['(Orders.engineer_in_charge IS NULL)' => 'desc','FIELD(Orders.status,'.$cancelled_order_for_status.') ASC']);
                //])->where(['Orders.status IN' => $cancelled_order, 'is_deleted' => 0])->where(['OR' => $options])->order(['Orders.status', 'Orders.modified' => 'desc']);
        // $orders = $orders->hydrate(false)->toArray();
        $this->paginate = [
            'maxLimit' => Configure::read('listing_rows'),
            'limit' => Configure::read('listing_rows'),
            'contain' => ['Users', 'UsersLeft'],
            'conditions' => $condition,
            'order' => ['Orders.id' => 'desc']
        ];
        $cancelledOrders = $this->paginate($orders);

        $this->set(compact('searchordersiteid','owner','japan_id','billback_order_type','search_requestdate', 'search_orderid', 'search_organization', 'search_department', 'organization', 'department', 'search_program', 'search_project', 'requestor', 'requestor_array', 'cancelledOrders', 'status','status_japan','sortedDepartments','getstatus','searchstatus'));
        $this->set('_serialize', ['cancelledOrders']);
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function addRecipe() {
        echo $this->request->data('recipe_id');
    }

    public function addLotHtml() {
        $site_url = Configure::read('site_url');
        $totalLot = $this->request->data('input_value') + 1;
        $orderidmergeview = $this->request->data('order_id');
        $page = $this->request->data('page');
        $this->set(compact('totalLot', 'orderidmergeview', 'page', 'site_url'));
        echo $this->render('/Element/add_lot_html');
        exit;
    }

    public function editLotHtml() {
        $totalLot = $this->request->data('input_value') + 1;
        $this->set('totalLot', $totalLot);
        echo $this->render('/Element/edit_lot_html');
        exit;
    }

    public function searchRecipe($recipeArray, $method = 0, $parameterId, $recipeType, $inputhexid,$site,$recipe_type,$recipeid) {
        $this->loadModel('RecipeParameterValues');
        $this->loadModel('RecipeParameters');
        $this->loadModel('ProcessParameters');
        $this->loadModel('ProcessParameterValues');
        $this->loadModel('Recipes');
        $condition = array();
        //$condition['process_type_id'] = $parameterId;
        $condition['recipe_process_type'] = $parameterId;
        $condition['Recipes.status'] = 0;
        if ($inputhexid) {
            $condition['Recipes.tool_id'] = $inputhexid;
        }
        if ($recipeid) {
            $condition['Recipes.id'] = $recipeid;
        }
        if($recipe_type){
            $condition['Recipes.virtual_recipe'] = $recipe_type;
            unset($condition['Recipes.tool_id']);
            unset($condition['Recipes.recipeid']);
            $recipeArray = array();
        }
        
        if ($site) {
            $condition['Recipes.site_id'] = $site;
            $japan_id = Configure::read('japan_id');
            
            if($japan_id){
                foreach($japan_id as $k => $japan){
                    if($japan == $site){
                        //unset($condition['Recipes.tool_id']);
                    }
                }
            }
        }
        
        if (!empty(@array_filter($recipeArray))) {
            foreach ($recipeArray as $key=>$value) {
               $parameterValdatas = $this->ProcessParameterValues->get($value);
               if(!empty($parameterValdatas)) {
                $parameterdatas = $this->ProcessParameters->get($parameterValdatas->process_parameter_id);
                    if(!empty($parameterdatas)) {
                        if($parameterdatas->parameter_name == "Thickness" && $parameterValdatas->measurement_unit != "nm"){
                            $data = $this->calculateMeasurements($parameterValdatas->parameter_value, $parameterValdatas->measurement_unit);
                            for($measures = 0; $measures < 3; $measures++){
                                if($data['unit'][$measures] == "nm"){
                                    $ppval = $this->ProcessParameterValues->find()->where(['process_parameter_id' => trim($parameterValdatas->process_parameter_id),'parameter_value' => trim($data['value'][$measures]), 'measurement_unit' => trim($data['unit'][$measures]), 'status' => 0])->first();
                                    unset($recipeArray[$key]);
                                    array_push($recipeArray,$ppval->id);
                                }
                            }
                        }
                    }
                }
            } 
            sort($recipeArray);
            //$recipeArray = '%' . implode(',', $recipeArray) . '%';
            $havingStringFindInSet = '';
            foreach ($recipeArray as $value) {
                $havingStringFindInSet .= "  FIND_IN_SET( " . $value . ", `GT` ) AND ";
            }
            $havingStringFindInSet = trim($havingStringFindInSet, 'AND ');
            
            if ($method == 2) {
                if ($recipeType) {
                    $condition['recipe_type !='] = 0;
                    $result = $this->RecipeParameterValues->find()->select(['recipe_id', 'GT' => "GROUP_CONCAT(DISTINCT `process_parameter_value_id` ORDER BY `process_parameter_value_id` ASC SEPARATOR ',')"])->contain(['Recipes', 'ProcessParameterValues'])->where($condition)->group('recipe_id')->having([$havingStringFindInSet])->hydrate(false)->toArray();
                } else {
                    $result = $this->RecipeParameterValues->find()->select(['recipe_id', 'GT' => "GROUP_CONCAT(DISTINCT `process_parameter_value_id` ORDER BY `process_parameter_value_id` ASC SEPARATOR ',')"])->contain(['Recipes', 'ProcessParameterValues'])->where($condition)->group('recipe_id')->having([$havingStringFindInSet])->hydrate(false)->toArray();
                }
            } else {
                $condition['recipe_type'] = $method;
                $result = $this->RecipeParameterValues->find()->select(['recipe_id', 'GT' => "GROUP_CONCAT(DISTINCT `process_parameter_value_id` ORDER BY `process_parameter_value_id` ASC SEPARATOR ',')"])->contain(['Recipes', 'ProcessParameterValues'])->where($condition)->group('recipe_id')->having([$havingStringFindInSet])->hydrate(false)->toArray();
            }

            if (!empty($result)) {
                $arrayReturn = array();
                foreach ($result as $value) {
                    $arrayReturn[] = $value['recipe_id'];
                }
                return $arrayReturn;
            } else {
                return false;
            }
            //return $this->RecipeParameterValues->find()->select(['Recipes.id','RecipeName'=>"CONCAT(`parameter_value`, '')"])->contain(['Recipes','ProcessParameterValues'])->where(["process_parameter_value_id IN" => $recipeArray,'recipe_type'=>$method])->hydrate(false)->toArray();
            //$this->RecipeParameterValues->find()->select('recipe_id')->where(["process_parameter_value_id IN" => $recipeArray])->hydrate(false)->toArray();
        } else {
            //return $this->RecipeParameterValues->find()->select(['recipe_id','recipe_name'=>"CONCAT(Recipes.recipe_name, '-' ,GROUP_CONCAT(`parameter_value` SEPARATOR ','))"])->contain(['Recipes','ProcessParameterValues'])->group('recipe_id')->hydrate(false)->toArray();
            $arrayReturn = array();
            try {
                if ($method == 2) {
                    if ($recipeType) {
                        $condition['recipe_type !='] = 0;
                        //$result = $this->RecipeParameters->find()->select(['recipe_id', 'Recipes.recipe_type', 'Recipes.status'])->contain(['Recipes'])->where($condition)->hydrate(false)->toArray();
                        $result = $this->Recipes->find()->select(['recipe_id' => 'id', 'recipe_type', 'status'])->where($condition)->hydrate(false)->toArray();
                    } else {
                        //$result = $this->RecipeParameters->find()->select(['recipe_id', 'Recipes.recipe_type', 'Recipes.status'])->contain(['Recipes'])->where($condition)->hydrate(false)->toArray();
                        $result = $this->Recipes->find()->select(['recipe_id' => 'id', 'recipe_type', 'status'])->where($condition)->hydrate(false)->toArray();                        
                    }
                } else {
                    $condition['recipe_type'] = $method;
                    //$result = $this->RecipeParameters->find()->select(['recipe_id', 'Recipes.recipe_type', 'Recipes.status'])->contain(['Recipes'])->where($condition)->hydrate(false)->toArray();
                    $result = $this->Recipes->find()->select(['recipe_id' => 'id', 'recipe_type', 'status'])->where($condition)->hydrate(false)->toArray();
                }
                $arrayReturn = array();
                foreach ($result as $value) {
                    $arrayReturn[] = $value['recipe_id'];
                }
                return $arrayReturn;
            } catch (\PDOException $e) {
                return $arrayReturn;
            }
        }
    }

    public function ajaxSearchRecipe() {
        if($this->request->data('parameterId')==0){

            $this->loadModel('Sites');
            $defaultsiteid = $this->request->data('defaultsiteid');
            $siteIDs = $this->request->data('siteIDs') ?? [];
            array_push($siteIDs,$defaultsiteid);
            $sites = $this->Sites->find()->where(['status !=' => 2, 'id not in' => $siteIDs])->toArray();
            $this->autoRender = false;
            $this->set(compact('sites'));
            $this->render('/Admin/Sites/sitelist');
        }else{
           // print_r($this->request->data('inputPramDropDownValues')); die();
            $recipeArray = $this->searchRecipe($this->request->data('inputPramDropDownValues'), $this->request->data('method'), $this->request->data('parameterId'), $this->request->data('recipeType'), $this->request->data('inputhexid'), $this->request->data('site'),$this->request->data('recipe_type'),$this->request->data('recipeid'));
            echo $this->getRecipeHtmlList($recipeArray);
            exit;
        }
        
        
    }

    public function ajaxSearchSimilarRecipe() {
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $selected_params = $this->request->data('inputPramDropDownValues');
        $selected_params = (!empty($selected_params)) ? array_reverse($selected_params) : "";
        $recipeArray = '';
        if (!empty($selected_params)) {
            foreach ($selected_params as $key => $value) {
                unset($selected_params[$key]);
                $recipeArray = $this->searchRecipe($selected_params, $this->request->data('method'), $this->request->data('parameterId'), $this->request->data('recipeType'), $this->request->data('inputhexid'));
                if (!empty($recipeArray)) {
                    echo $this->getRecipeHtmlListSimilar($recipeArray);
                    exit;
                }
            }
        }
    }

    public function ajaxGetRecipeNote() {
        echo $this->getRecipeNote($this->request->data('recipeId'));
        exit;
    }

    public function calculateMeasurements($value, $unit) {
        $nm = 'nm';
        $a = 'Å';
        $um = 'µm';

        if ($unit == 'nm') {
            $measurement['value'][0] = $value;
            $measurement['unit'][0] = $nm;
            $measurement['value'][1] = $value * 10;
            $measurement['unit'][1] = $a;
            $measurement['value'][2] = $value / 1000;
            $measurement['unit'][2] = $um;
        }
        if ($unit == 'Å') {
            $measurement['value'][0] = $value;
            $measurement['unit'][0] = $a;
            $measurement['value'][1] = $value / 10;
            $measurement['unit'][1] = $nm;
            $measurement['value'][2] = $value / 10000;
            $measurement['unit'][2] = $um;
        }
        if ($unit == 'µm') {
            $measurement['value'][0] = $value;
            $measurement['unit'][0] = $um;
            $measurement['value'][1] = $value * 10000;
            $measurement['unit'][1] = $a;
            $measurement['value'][2] = $value * 1000;
            $measurement['unit'][2] = $nm;
        }
        return $measurement;
    }

    public function getOrdersAllRecipe($current, $history, $lot, $totalprice, $totalprice_history, $id, $type) {
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $allRecipes = array();
        if (count($current) > count($history)) {
            foreach ($current as $k => $current_lot) {
                if (!empty($history) && isset($history[$k])) {
                    $allRecipes[$k]['old'] = $history[$k];
                    $allRecipes[$k]['new'] = $current_lot;
                } else {
                    $allRecipes[$k]['new'] = $current_lot;
                }
            }
        } else if (count($current) < count($history)) {
            foreach ($history as $k => $history_lot) {
                if (!empty($current) && isset($current[$k])) {
                    $allRecipes[$k]['old'] = $history_lot;
                    $allRecipes[$k]['new'] = $current[$k];
                } else {
                    $allRecipes[$k]['old'] = $history_lot;
                }
            }
        } else {
            foreach ($history as $k => $history_lot) {
                if (!empty($current) && isset($current[$k])) {
                    $allRecipes[$k]['old'] = $history_lot;
                    $allRecipes[$k]['new'] = $current[$k];
                } else {

                }
            }
        }
        //pr($allRecipes);
        return $recipes = $this->fetechRecipes($allRecipes, $lot, $totalprice, $totalprice_history, $id, $type);
    }

    public function fetechRecipes($recipes, $lot, $totalprice, $totalprice_history, $id, $type) {
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $this->loadModel('OrderDetails');
        $this->loadModel('OrderDetailHistory');
        $recipeHtml = '';
        if (!empty($recipes)) {
            $recipe_number = 1;
            foreach ($recipes as $recipe) {
                if (!empty($recipe)) {
                    if (count($recipe) == 2) {
                        if ($type == 'history') {
                            $orderDetails = $this->OrderDetailHistory->get($recipe['new'], ['contain' => ['RecipesLeft', 'RecipesLeft.ToolsLeft','Sites']]);
                        } else {
                            $orderDetails = $this->OrderDetails->get($recipe['new'], ['contain' => ['RecipesLeft', 'RecipesLeft.ToolsLeft','Sites']]);
                        }
                        $orderDetails_history = $this->OrderDetailHistory->get($recipe['old'], ['contain' => ['RecipesLeft', 'RecipesLeft.ToolsLeft','Sites']]);
                        $recipe_type = '';
                        $flag = '';
                        //pr($orderDetails);
                        if($orderDetails['recipe_id'] == $orderDetails_history['recipe_id'] && $orderDetails['order_site_id'] == $orderDetails_history['order_site_id']) {
                            $orderNote = '';
                         
                            if ($orderDetails_history['note']) {
                                $orderNoteString = '<ul><li>' . $orderDetails_history['note'] . '</li></ul>';
                                $orderNote = '<a data-html="true" type="button" class="recipeNoteClass" data-toggle="popover" data-placement="auto top" data-content="' . $orderNoteString . '">
Check Note
</a>';
                            }

                            if (isset($orderDetails_history['Recipes']['status']) && $orderDetails_history['Recipes']['status'] == 3) {
                                $routeId = $toolName = '';

                                if (!$orderDetails_history['Recipes']['recipe_name']) {
                                    //$recipe_name = $this->Html->link(__($orderDetails_history['note']), ['controller' => 'Recipes', 'action' => 'suggest-note', $orderDetails_history['Recipes']['id'],$orderDetails['order_id']], array('class' => 'suggestedRecipe'));
                                    $recipe_name = '<a href =' . Router::url(['controller' => 'Recipes', 'action' => 'suggest-note'], TRUE) . '/' . $orderDetails_history['Recipes']['id'] . '/' . $orderDetails['order_id'] . ' class="suggestedRecipe">' . $orderDetails_history['note'] . '</a>';
                                } else {
                                    $recipe_name = '<a href =' . Router::url(['controller' => 'Recipes', 'action' => 'suggest'], TRUE) . '/' . $orderDetails_history['Recipes']['id'] . '/' . $orderDetails['order_id'] . ' class="suggestedRecipe">' . $orderDetails_history['Recipes']['recipe_name'] . '</a>';

                                    //$recipe_name = $this->Html->link(__($orderDetails_history['Recipes']['recipe_name']), ['controller' => 'Recipes', 'action' => 'suggest', $orderDetails_history['Recipes']['id'],$orderDetails['order_id']], array('class' => 'suggestedRecipe'));
                                }
                            } else {
                                $routeId = $toolName = '';
                                if (isset($orderDetails_history['Recipes']['recipeid'])) {
                                    $routeId = $orderDetails_history['Recipes']['recipeid'];
                                    $toolName = isset($orderDetails_history['Recipes']['Tools']['hex_id']) ? $orderDetails_history['Recipes']['Tools']['hex_id'] : "";
                                }
                                $recipe_name = htmlentities($orderDetails_history['Recipes']['recipe_name'], null, 'utf-8');
                                $recipe_name = str_replace("&nbsp;", "", $recipe_name);
                            }

                            $recipeNameHtml = '<div class="showDependentClass">' . $recipe_name . '</div>';
                            if(empty($orderDetails_history['order_site_id']))
                            {
                                if (!empty($orderDetails_history['Recipes']['id'])) {
                                    $recipeNameHtmlNew = $recipeNameHtml;
                                } else {
                                    $recipeNameHtmlNew = "Add Recipe";
                                }
                            }
                            else {
                                $recipeNameHtmlNew = $orderDetails_history['site']['site_name'];  
                            }
                         //   print_r($orderDetails_history);
                            $recipeHtml .= '<tr><td width="15%" class="addRecipes "><input type="hidden" name="recipe' . $lot . '[]" class="recipe-input-box" value=' . $orderDetails_history['recipe_id'] . '/>' . $recipeNameHtmlNew . '<input type="hidden" name="note' . $lot . '[]" autocomplete="off" class="note-input-box" value=' . $orderDetails_history['note'] . '/></td>';
                            $totalcheckedrow = 0;
                            $totalcheckedrow_history = 0;
                            for ($i = 1; $i <= 25; $i++) {
                                $checked_history = ($orderDetails_history['s' . $i] == 1) ? "checked" : "";
                                $checked = ($orderDetails['s' . $i] == 1) ? "checked" : "";
                                if ($checked == "checked") {
                                    $totalcheckedrow++;
                                }
                                if ($checked_history == "checked") {
                                    $totalcheckedrow_history++;
                                }
                                if ($checked_history == $checked) {
                                    $recipeHtml .= '<td><label class="custom-check"><input onclick="return false;" class="slotCheckbox" ' . $checked . ' type="checkbox" name="slot' . $i . '[' . $lot . '][' . $recipe_number . ']"/><span></span></label></td>';
                                } else {
                                    $recipeHtml .= '<td class="deletedrow"><label class="custom-check"><input onclick="return false;" class="slotCheckbox" ' . $checked . ' type="checkbox" name="slot' . $i . '[' . $lot . '][' . $recipe_number . ']"/><span></span></label></td>';
                                }
                            }
                            $totalprice += $totalcheckedrow * $orderDetails['tool_cost'];
                            $totalprice_history += $totalcheckedrow_history * $orderDetails_history['tool_cost'];
                            $perlotcost = $totalcheckedrow * $orderDetails['tool_cost'];
                            $perlotcost_history = $totalcheckedrow_history * $orderDetails_history['tool_cost'];

                            $recipeHtml .='<td>' . $toolName . '</td><td>' . $routeId . '</td>';
                            if(empty($orderDetails_history['order_site_id'])) {
                                if ($perlotcost != $perlotcost_history) {
                                    $perLotCost_html = '';
                                    $perLotCost_html .= '<div class="recipe-help-tip"><span>C</span><p>' . $perlotcost_history . '</p></div>';

                                    $recipeHtml .='<td class="deletedrow">' . $perLotCost_html . '<input type="text" class="tool-cost" value="' . $perlotcost . '" readonly size="1"/></td></tr>';
                                } else {
                                    $recipeHtml .='<td><input type="text" class="tool-cost" value="' . $perlotcost . '" readonly size="1"/></td></tr>';
                                }
                            }
                            else {
                                $recipeHtml .='<td></td></tr>';
                            }
                            $recipe_number++; 
                        } else {
                            $orderNote = '';
                            //pr($order_details); die;
                            if ($orderDetails_history['note']) {
                                $orderNoteString = '<ul><li>' . $orderDetails_history['note'] . '</li></ul>';
                                $orderNote = '<a data-html="true" type="button" class="recipeNoteClass" data-toggle="popover" data-placement="auto top" data-content="' . $orderNoteString . '">
Check Note
</a>';
                            }

                            if (isset($orderDetails_history['Recipes']['status']) && $orderDetails_history['Recipes']['status'] == 3) {
                                $routeId = $toolName = '';

                                if (!$orderDetails_history['Recipes']['recipe_name']) {
                                    //$recipe_name = $this->Html->link(__($orderDetails_history['note']), ['controller' => 'Recipes', 'action' => 'suggest-note', $orderDetails_history['Recipes']['id'],$orderDetails['order_id']], array('class' => 'suggestedRecipe'));
                                    $recipe_name = '<a href =' . Router::url(['controller' => 'Recipes', 'action' => 'suggest-note'], TRUE) . '/' . $orderDetails_history['Recipes']['id'] . '/' . $orderDetails['order_id'] . ' class="suggestedRecipe">' . $orderDetails_history['note'] . '</a>';
                                } else {
                                    $recipe_name = '<a href =' . Router::url(['controller' => 'Recipes', 'action' => 'suggest'], TRUE) . '/' . $orderDetails_history['Recipes']['id'] . '/' . $orderDetails['order_id'] . ' class="suggestedRecipe">' . $orderDetails_history['Recipes']['recipe_name'] . '</a>';

                                    //$recipe_name = $this->Html->link(__($orderDetails_history['Recipes']['recipe_name']), ['controller' => 'Recipes', 'action' => 'suggest', $orderDetails_history['Recipes']['id'],$orderDetails['order_id']], array('class' => 'suggestedRecipe'));
                                }
                            } else {
                                $routeId = $toolName = '';
//                                if(isset($orderDetails_history['Recipes']['recipeid']))
//                                {
//                                    $routeId = $orderDetails_history['Recipes']['recipeid'];
//                                    $toolName = isset($orderDetails_history['Recipes']['Tools']['hex_id']) ? $orderDetails_history['Recipes']['Tools']['hex_id'] : "";
//                                }

                                if (isset($orderDetails['Recipes']['recipeid'])) {
                                    $routeId = $orderDetails['Recipes']['recipeid'];
                                    $toolName = isset($orderDetails['Recipes']['Tools']['hex_id']) ? $orderDetails['Recipes']['Tools']['hex_id'] : "";
                                }

                                $recipe_name = htmlentities($orderDetails_history['Recipes']['recipe_name'], null, 'utf-8');
                                $recipe_name = str_replace("&nbsp;", "", $recipe_name);
                            }

                            if (isset($orderDetails['Recipes']['status']) && $orderDetails['Recipes']['status'] == 3) {
                                $routeId_current = $toolName_current = '';

                                if (!$orderDetails['Recipes']['recipe_name']) {
                                    $recipe_name_current = '<a href =' . Router::url(['controller' => 'Recipes', 'action' => 'suggest-note'], TRUE) . '/' . $orderDetails['Recipes']['id'] . '/' . $orderDetails['order_id'] . ' class="suggestedRecipe">' . $orderDetails['note'] . '</a>';
                                    //$recipe_name_current = $this->Html->link(__($orderDetails['note']), ['controller' => 'Recipes', 'action' => 'suggest-note', $orderDetails_history['Recipes']['id'],$orderDetails['order_id']], array('class' => 'suggestedRecipe'));
                                    //$recipe_name_current = 'Under Process';
                                } else {
                                    $recipe_name_current = '<a href =' . Router::url(['controller' => 'Recipes', 'action' => 'suggest'], TRUE) . '/' . $orderDetails['Recipes']['id'] . '/' . $orderDetails['order_id'] . ' class="suggestedRecipe">' . $orderDetails['Recipes']['recipe_name'] . '</a>';
                                    //$recipe_name_current = $this->Html->link(__($orderDetails['Recipes']['recipe_name']), ['controller' => 'Recipes', 'action' => 'suggest', $orderDetails_history['Recipes']['id'],$orderDetails['order_id']], array('class' => 'suggestedRecipe'));
                                    //$recipe_name_current = 'Under Process';
                                }
                            } else {
                                $routeId_current = $toolName_current = '';
                                if (isset($orderDetails['Recipes']['recipeid'])) {
                                    $routeId_current = $orderDetails['Recipes']['recipeid'];
                                    $toolName_current = isset($orderDetails['Recipes']['Tools']['hex_id']) ? $orderDetails['Recipes']['Tools']['hex_id'] : "";
                                }
                                $recipe_name_current = htmlentities($orderDetails['Recipes']['recipe_name'], null, 'utf-8');
                                $recipe_name_current = str_replace("&nbsp;", "", $recipe_name_current);
                            }

                            $recipeNameHtml = '<div class="showDependentClass">' . $recipe_name_current . '</div>';
                            if(empty($orderDetails['order_site_id']))
                            {
                            if (!empty($orderDetails['Recipes']['id'])) {
                                $recipeNameHtmlNew = $recipeNameHtml;
                            } else {
                                $recipeNameHtmlNew = "Add Recipe";
                            }
                        }
                        else {
                            $recipeNameHtmlNew =  $orderDetails['site']['site_name'];  
                        }
                        if(empty($orderDetails_history['order_site_id']))
                            {
                            if (!empty($orderDetails_history['Recipes']['id'])) {
                                $recipe_name = $recipe_name;
                            } else {
                                $recipe_name = "Add Recipe";
                            }
                        } else {
                            $recipe_name =  $orderDetails_history['site']['site_name'];  
                        }
                            $recipe_change_html = '';
                            $recipe_change_html .= '<div class="recipe-help-tip"><span>R</span><p>' . $recipe_name . '</p></div>';

                            $recipeHtml .= '<tr class="rowreplaced"><td width="15%" class="addRecipes">' . $recipe_change_html . '<input type="hidden" name="recipe' . $lot . '[]" class="recipe-input-box" value=' . $orderDetails['recipe_id'] . '/>' . $recipeNameHtmlNew . '<input type="hidden" name="note' . $lot . '[]" autocomplete="off" class="note-input-box" value=' . $orderDetails['note'] . '/></td>';
                            $totalcheckedrow = 0;
                            $totalcheckedrow_history = 0;
                            for ($i = 1; $i <= 25; $i++) {
                                $checked_history = ($orderDetails_history['s' . $i] == 1) ? "checked" : "";
                                $checked = ($orderDetails['s' . $i] == 1) ? "checked" : "";
                                if ($checked == "checked") {
                                    $totalcheckedrow++;
                                }
                                if ($checked_history == "checked") {
                                    $totalcheckedrow_history++;
                                }
                                if ($checked_history == $checked) {
                                    $recipeHtml .= '<td><label class="custom-check"><input onclick="return false;" class="slotCheckbox" ' . $checked . ' type="checkbox" name="slot' . $i . '[' . $lot . '][' . $recipe_number . ']"/><span></span></label></td>';
                                } else {
                                    $recipeHtml .= '<td class="deletedrow"><label class="custom-check"><input onclick="return false;" class="slotCheckbox" ' . $checked . ' type="checkbox" name="slot' . $i . '[' . $lot . '][' . $recipe_number . ']"/><span></span></label></td>';
                                }
                                //$recipeHtml .= '<td><label class="custom-check"><input onclick="return false;" class="slotCheckbox" '.$checked_history.' type="checkbox" name="slot' . $i . '['.$lot.']['.$recipe_number.']"/><span></span></label></td>';
                            }
                            $totalprice += $totalcheckedrow * $orderDetails['tool_cost'];
                            $totalprice_history += $totalcheckedrow_history * $orderDetails_history['tool_cost'];
                            $perlotcost = $totalcheckedrow * $orderDetails['tool_cost'];
                            $perlotcost_history = $totalcheckedrow_history * $orderDetails_history['tool_cost'];
                            $recipeHtml .='<td>' . $toolName . '</td><td>' . $routeId . '</td>';

                            if ($perlotcost != $perlotcost_history) {
                                $perLotCost_html = '';
                                $perLotCost_html .= '<div class="recipe-help-tip"><span>C</span><p>' . $perlotcost_history . '</p></div>';

                                $recipeHtml .='<td class="deletedrow">' . $perLotCost_html . '<input type="text" class="tool-cost" value="' . $perlotcost . '" readonly size="1"/></td></tr>';
                            } else {
                                $recipeHtml .='<td><input type="text" class="tool-cost" value="' . $perlotcost_history . '" readonly size="1"/></td></tr>';
                            }


                            //$recipeHtml .='<td><input type="text" class="tool-cost" value="'.$perlotcost.'" readonly size="1"/></td></tr>';
                            $recipe_number++;
                        }
                    } elseif (isset($recipe['new'])) {
                        if ($type == 'history') {
                            $orderDetails = $this->OrderDetailHistory->get($recipe['new'], ['contain' => ['RecipesLeft', 'RecipesLeft.ToolsLeft','Sites']]);
                        } else {
                            $orderDetails = $this->OrderDetails->get($recipe['new'], ['contain' => ['RecipesLeft', 'RecipesLeft.ToolsLeft','Sites']]);
                        }
                        $orderNote = '';
                        //pr($order_details); die;
                        if ($orderDetails['note']) {
                            $orderNoteString = '<ul><li>' . $orderDetails['note'] . '</li></ul>';
                            $orderNote = '<a data-html="true" type="button" class="recipeNoteClass" data-toggle="popover" data-placement="auto top" data-content="' . $orderNoteString . '">
Check Note
</a>';
                        }

                        if (isset($orderDetails['Recipes']['status']) && $orderDetails['Recipes']['status'] == 3) {
                            $routeId = $toolName = '';

                            if (!$orderDetails['Recipes']['recipe_name']) {
                                $recipe_name = '<a href =' . Router::url(['controller' => 'Recipes', 'action' => 'suggest-note'], TRUE) . '/' . $orderDetails['Recipes']['id'] . '/' . $orderDetails['order_id'] . ' class="suggestedRecipe">' . $orderDetails['note'] . '</a>';
                                //$recipe_name = $this->Html->link(__($orderDetails['note']), ['controller' => 'Recipes', 'action' => 'suggest-note', $orderDetails['Recipes']['id'],$orderDetails['order_id']], array('class' => 'suggestedRecipe'));
                            } else {
                                $recipe_name = '<a href =' . Router::url(['controller' => 'Recipes', 'action' => 'suggest'], TRUE) . '/' . $orderDetails['Recipes']['id'] . '/' . $orderDetails['order_id'] . ' class="suggestedRecipe">' . $orderDetails['Recipes']['recipe_name'] . '</a>';
                                //$recipe_name = $this->Html->link(__($orderDetails['Recipes']['recipe_name']), ['controller' => 'Recipes', 'action' => 'suggest', $orderDetails['Recipes']['id'],$orderDetails['order_id']], array('class' => 'suggestedRecipe'));
                            }
                        } else {
                            $routeId = $toolName = '';
                            if (isset($orderDetails['Recipes']['recipeid'])) {
                                $routeId = $orderDetails['Recipes']['recipeid'];
                                $toolName = isset($orderDetails['Recipes']['Tools']['hex_id']) ? $orderDetails['Recipes']['Tools']['hex_id'] : "";
                            }
                            $recipe_name = htmlentities($orderDetails['Recipes']['recipe_name'], null, 'utf-8');
                            $recipe_name = str_replace("&nbsp;", "", $recipe_name);
                        }
                        $recipeNameHtml = '<div class="showDependentClass">' . $recipe_name . '</div>';
                        if(empty($orderDetails['order_site_id']))
                        {
                        if (!empty($orderDetails['Recipes']['id'])) {
                            $recipeNameHtmlNew = $recipeNameHtml;
                        } else {
                            $recipeNameHtmlNew = "Add Recipe";
                        }
                    }
                    else {
                        $recipeNameHtmlNew = $orderDetails['site']['site_name'];  
                    }
                        $recipeHtml .= '<tr class="newrowadd"><td width="15%" class="addRecipes"><input type="hidden" name="recipe' . $lot . '[]" class="recipe-input-box" value=' . $orderDetails['recipe_id'] . '/>' . $recipeNameHtmlNew . '<input type="hidden" name="note' . $lot . '[]" autocomplete="off" class="note-input-box" value=' . $orderDetails['note'] . '/></td>';
                        $totalcheckedrow = 0;
                        $totalcheckedrow_history = 0;
                        for ($i = 1; $i <= 25; $i++) {
                            //$checked_history = ($orderDetails_history['s'.$i] == 1) ? "checked" : "";
                            $checked = ($orderDetails['s' . $i] == 1) ? "checked" : "";
                            if ($checked == "checked") {
                                $totalcheckedrow++;
                            }
//                                if($checked_history == $checked){
//                                    $recipeHtml .= '<td><label class="custom-check"><input onclick="return false;" class="slotCheckbox" '.$checked_history.' type="checkbox" name="slot' . $i . '['.$lot.']['.$recipe_number.']"/><span></span></label></td>';
//                                }else{
//                                    $recipeHtml .= '<td class="deletedrow"><label class="custom-check"><input onclick="return false;" class="slotCheckbox" '.$checked_history.' type="checkbox" name="slot' . $i . '['.$lot.']['.$recipe_number.']"/><span></span></label></td>';
//                                }
                            $recipeHtml .= '<td><label class="custom-check"><input onclick="return false;" class="slotCheckbox" ' . $checked . ' type="checkbox" name="slot' . $i . '[' . $lot . '][' . $recipe_number . ']"/><span></span></label></td>';
                        }
                        $totalprice += $totalcheckedrow * $orderDetails['tool_cost'];
                        //$totalprice_history +=  $totalcheckedrow_history * $orderDetails_history['tool_cost'];
                        $perlotcost = $totalcheckedrow * $orderDetails['tool_cost'];
                        //$perlotcost_history =  $totalcheckedrow_history * $orderDetails_history['tool_cost'];
                        $recipeHtml .='<td>' . $toolName . '</td><td>' . $routeId . '</td>';
                        $recipeHtml .='<td><input type="text" class="tool-cost" value="' . $perlotcost . '" readonly size="1"/></td></tr>';
                        $recipe_number++;
                    } else {
                        $orderDetails_history = $this->OrderDetailHistory->get($recipe['old'], ['contain' => ['RecipesLeft', 'RecipesLeft.ToolsLeft','Sites']]);
                        $orderNote = '';
                        //pr($order_details); die;
                        if ($orderDetails_history['note']) {
                            $orderNoteString = '<ul><li>' . $orderDetails_history['note'] . '</li></ul>';
                            $orderNote = '<a data-html="true" type="button" class="recipeNoteClass" data-toggle="popover" data-placement="auto top" data-content="' . $orderNoteString . '">
Check Note
</a>';
                        }

                        if (isset($orderDetails_history['Recipes']['status']) && $orderDetails_history['Recipes']['status'] == 3) {
                            $routeId = $toolName = '';

                            if (!$orderDetails_history['Recipes']['recipe_name']) {
                                //$recipe_name = $this->Html->link(__($orderDetails_history['note']), ['controller' => 'Recipes', 'action' => 'suggest-note', $orderDetails_history['Recipes']['id'],$orderDetails['order_id']], array('class' => 'suggestedRecipe'));
                                $recipe_name = '<a href =' . Router::url(['controller' => 'Recipes', 'action' => 'suggest-note'], TRUE) . '/' . $orderDetails_history['Recipes']['id'] . '/' . $id . ' class="suggestedRecipe">' . $orderDetails_history['note'] . '</a>';
                            } else {
                                //$recipe_name = $this->Html->link(__($orderDetails_history['Recipes']['recipe_name']), ['controller' => 'Recipes', 'action' => 'suggest', $orderDetails_history['Recipes']['id'],$orderDetails['order_id']], array('class' => 'suggestedRecipe'));
                                $recipe_name = '<a href =' . Router::url(['controller' => 'Recipes', 'action' => 'suggest'], TRUE) . '/' . $orderDetails_history['Recipes']['id'] . '/' . $id . ' class="suggestedRecipe">' . $orderDetails_history['Recipes']['recipe_name'] . '</a>';
                            }
                        } else {
                            $routeId = $toolName = '';
                            if (isset($orderDetails_history['Recipes']['recipeid'])) {
                                $routeId = $orderDetails_history['Recipes']['recipeid'];
                                $toolName = isset($orderDetails_history['Recipes']['Tools']['hex_id']) ? $orderDetails_history['Recipes']['Tools']['hex_id'] : "";
                            }
                            $recipe_name = htmlentities($orderDetails_history['Recipes']['recipe_name'], null, 'utf-8');
                            $recipe_name = str_replace("&nbsp;", "", $recipe_name);
                        }
                        $recipeNameHtml = '<div class="showDependentClass">' . $recipe_name . '</div>';
                        if(empty($orderDetails_history['order_site_id']))
                        {
                        if (!empty($orderDetails_history['Recipes']['id'])) {
                            $recipeNameHtmlNew = $recipeNameHtml;
                        } else {
                            $recipeNameHtmlNew = "Add Recipe";
                        }
                        } else {
                            $recipeNameHtmlNew = $orderDetails_history['site']['site_name'];
                        }
                        $recipeHtml .= '<tr class="deletedrow"><td width="15%" class="addRecipes"><input type="hidden" name="recipe' . $lot . '[]" class="recipe-input-box" value=' . $orderDetails_history['recipe_id'] . '/>' . $recipeNameHtmlNew . '<input type="hidden" name="note' . $lot . '[]" autocomplete="off" class="note-input-box" value=' . $orderDetails_history['note'] . '/></td>';
                        $totalcheckedrow = 0;
                        $totalcheckedrow_history = 0;
                        for ($i = 1; $i <= 25; $i++) {
                            $checked_history = ($orderDetails_history['s' . $i] == 1) ? "checked" : "";

                            if ($checked_history == "checked") {
                                $totalcheckedrow_history++;
                            }

                            $recipeHtml .= '<td><label class="custom-check"><input onclick="return false;" class="slotCheckbox" ' . $checked_history . ' type="checkbox" name="slot' . $i . '[' . $lot . '][' . $recipe_number . ']"/><span></span></label></td>';
                        }
                        $totalprice_history += $totalcheckedrow_history * $orderDetails_history['tool_cost'];
                        $perlotcost_history = $totalcheckedrow_history * $orderDetails_history['tool_cost'];
                        $recipeHtml .='<td>' . $toolName . '</td><td>' . $routeId . '</td>';
                        $recipeHtml .='<td><input type="text" class="tool-cost" value="' . $perlotcost_history . '" readonly size="1"/></td></tr>';
                        $recipe_number++;
                    }
                }
            } // die();
            return array($recipeHtml, $totalprice, $totalprice_history);
        }


        //return $recipes;
    }

    public function history($id = null, $history_id = null) {

        $current_user = $this->Auth->user();
        $orderId = $id;

        if (empty($id) || empty($history_id)) {
            return $this->redirect(['controller' => 'orders', 'action' => 'index']);
        }

        $this->loadModel('OrderLotDetails');
        $this->loadModel('WaferDetails');
        $this->loadModel('OrderDetails');
        $this->loadModel('RequiredDocuments');
        $this->loadModel('OrderLotDetailHistory');
        $this->loadModel('WaferDetailHistory');
        $this->loadModel('OrderDetailHistory');
        $this->loadModel('RequiredDocumentHistory');
        $this->loadModel('OrderNotes');
        $this->loadModel('OrderNoteHistory');
        /** chahat code added */
        $this->loadModel('BusinessUnits');
        $this->loadModel('Bu');

        $businessUnitId = $this->Auth->user('business_unit');
        $bu_unit = $this->Bu->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['status'=>0])->hydrate(false)->toArray();
        if(empty($bu_unit)) {
            $bu_unit[0] = 'None';
        }
        /** code end */
        $order = $this->Orders->get($id, [
            'contain' => ['OrderDetails', 'OrderLotDetails', 'WaferDetails', 'Users', 'WaferTypesLeft']
        ]);
        //pr($order);

        $this->loadModel('OrderHistory');

        $order_history_list = $this->OrderHistory->find()->where(['order_id' => $id, 'engineer_check !=' => 1])->order(['id' => 'DESC'])->hydrate(false)->toArray();
        $order_history = $this->OrderHistory->get($history_id, [
            'contain' => ['OrderDetailHistory', 'OrderLotDetailHistory', 'WaferDetailHistory', 'Users', 'WaferTypesLeft']
        ]);

        //pr($order_history);
        //pr($order_history['created']);
        // $order_history['created']['time'];
//        $time = new Time($order_history['created']);
//        echo $time->i18nFormat('yyyy-MM-dd HH:mm:ss');
//        echo "<br>";
//        echo $time->i18nFormat(null, null, null);
//        echo "<br>";
//        echo $time->i18nFormat(\IntlDateFormatter::FULL, null, null);
        //pr($order['modified']);
        $nextOrderHistory = $this->OrderHistory->find()->select(['Id' => 'id', 'Created' => 'created', 'Modified' => 'modified'])->where(['id !=' => $history_id, 'id >=' => $history_id, 'order_id' => $id, 'engineer_check !=' => 1])->limit(1)->order(['id' => 'ASC'])->hydrate(false)->toArray();
        $firstOrderHistory = $this->OrderHistory->find()->select(['Id' => 'id', 'Created' => 'created', 'Modified' => 'modified'])->where(['order_id' => $id])->limit(1)->order(['id' => 'ASC'])->hydrate(false)->toArray();

        $firstOrderHistoryId = $firstOrderHistory[0]['Id'];
        //pr($nextOrderHistory[0]['Created']);
        $this->loadModel('Groups');
        $conn = ConnectionManager::get('default');
        $to = '';
        $from = '';
        $type = '';
        if (empty($nextOrderHistory)) {
            $times = Time::now();
            $to = $times->i18nFormat('yyyy-MM-dd HH:mm:ss');
            $GroupArray = $this->Groups->find('all')->where(['Groups.order_id =' => $id, 'Groups.created_on <=' => $to])->order(['Groups.id' => 'desc'])->hydrate(false)->toArray();
            //pr($order_history->created);
            $time = new Time($order_history['created']);
            $order_history_created = $time->i18nFormat('yyyy-MM-dd HH:mm:ss');
            //$timestamp = strtotime($order_history['created']);
            //$order_history_created =  date("Y-m-d H:i", $timestamp);
            $defaultgp[] = array('id' => 0, 'name' => $order['request_id']);
            $Groups = array_merge($defaultgp, $GroupArray);

            $topgroup_id = $defaultgp[0]['id'];
            $topgroupname = $defaultgp[0]['name'];

            /* $sql_postpone = 'SELECT m.*,concat(sender.first_name," ",sender.last_name) senderName ,concat(receiver.first_name," ",receiver.last_name) receiverName FROM (SELECT DISTINCT * FROM messages WHERE (messages.sender_id="'.$userid.'" OR messages.receiver_id="'.$userid.'") ORDER BY id DESC) as m  INNER join users sender ON m.sender_id=sender.id INNER join users receiver ON m.receiver_id=receiver.id
              GROUP BY m.sender_id'; */

            $sql_postpone = 'SELECT m.id,m.sender_id,m.receiver_id,m.message,m.is_read,m.status,m.created_on,Concat(sender.first_name," ",sender.last_name) as senderName FROM messages m INNER JOIN users sender ON m.sender_id=sender.id WHERE m.created_on >= "' . $order_history_created . '" AND m.group_id = "' . $topgroup_id . '" AND m.order_id = "' . $id . '" ORDER BY m.id';

            $from = $order_history_created;
            $stmt = $conn->execute($sql_postpone);
            $Messages = $stmt->fetchAll('assoc');


            $order_lots = $this->OrderLotDetails->find()->where(['order_id' => $id])->order(['id'])->hydrate(false)->toArray();
            $lot_count = $order_lots;

            $wafer_details = $this->WaferDetails->find()->where(['order_id' => $id])->order(['id'])->hydrate(false)->toArray();

            $order_details = $this->OrderDetails->find('all', ['contain' => ['RecipesLeft', 'RecipesLeft.ToolsLeft','Sites']])->where(['order_id' => $id, 'dependent_id' => 0])->order(['OrderDetails.id'])->hydrate(false)->toArray();

            $documents = $this->RequiredDocuments->find()->where(['order_id' => $id])->order(['id' => 'desc'])->hydrate(false)->toArray();

            $order_notes = $this->OrderNotes->find()->where(['order_id' => $id, 'status' => 0])->order(['id' => 'desc'])->hydrate(false)->toArray();

            $type = 'current';
        } else {
            //pr($nextOrderHistory[0]);
            $historyIdNext = $nextOrderHistory[0]['Id'];
            $order = $this->OrderHistory->get($historyIdNext, [
                'contain' => ['OrderDetailHistory', 'OrderLotDetailHistory', 'WaferDetailHistory', 'Users', 'WaferTypesLeft']
            ]);
            //pr($order);
            //'Authors' => ['Addresses'], 'Comments' => ['Authors']
            $GroupArray = $this->Groups->find('all')->where(['Groups.order_id =' => $id, 'Groups.created_on <=' => $order_history['created']])->order(['Groups.id' => 'desc'])->hydrate(false)->toArray();
            //pr($order_history->created);
            $time = new Time($order_history['created']);
            $order_history_created = $time->i18nFormat('yyyy-MM-dd HH:mm:ss');
            //$timestamp = strtotime($order_history['created']);
            //$order_history_created =  date("Y-m-d H:i", $timestamp);
            $time = new Time($nextOrderHistory[0]['Created']);
            $order_history_createds = $time->i18nFormat('yyyy-MM-dd HH:mm:ss');
            //$timestamp = strtotime($nextOrderHistory[0]['Created']);
            //$order_history_createds =  date("Y-m-d H:i", $timestamp);

            $defaultgp[] = array('id' => 0, 'name' => $order['request_id']);
            $Groups = array_merge($defaultgp, $GroupArray);

            $topgroup_id = $defaultgp[0]['id'];
            $topgroupname = $defaultgp[0]['name'];

            /* $sql_postpone = 'SELECT m.*,concat(sender.first_name," ",sender.last_name) senderName ,concat(receiver.first_name," ",receiver.last_name) receiverName FROM (SELECT DISTINCT * FROM messages WHERE (messages.sender_id="'.$userid.'" OR messages.receiver_id="'.$userid.'") ORDER BY id DESC) as m  INNER join users sender ON m.sender_id=sender.id INNER join users receiver ON m.receiver_id=receiver.id
              GROUP BY m.sender_id'; */

            $sql_postpone = 'SELECT m.id,m.sender_id,m.receiver_id,m.message,m.is_read,m.status,m.created_on,Concat(sender.first_name," ",sender.last_name) as senderName FROM messages m INNER JOIN users sender ON m.sender_id=sender.id WHERE m.created_on >= "' . $order_history_created . '" AND m.created_on <= "' . $order_history_createds . '" AND m.group_id = "' . $topgroup_id . '" AND m.order_id = "' . $id . '" ORDER BY m.id';
            $to = $order_history_createds;
            $from = $order_history_created;
            $stmt = $conn->execute($sql_postpone);
            $Messages = $stmt->fetchAll('assoc');

            $order_lots = $this->OrderLotDetailHistory->find()->where(['order_id' => $historyIdNext])->order(['id'])->hydrate(false)->toArray();
            $lot_count = $order_lots;

            $wafer_details = $this->WaferDetailHistory->find()->where(['order_id' => $historyIdNext])->order(['id'])->hydrate(false)->toArray();

            $order_details = $this->OrderDetailHistory->find('all', ['contain' => ['RecipesLeft', 'RecipesLeft.ToolsLeft','Sites']])->where(['order_id' => $historyIdNext, 'dependent_id' => 0])->order(['OrderDetailHistory.id'])->hydrate(false)->toArray();

            $documents = $this->RequiredDocumentHistory->find()->where(['order_id' => $historyIdNext])->order(['id' => 'desc'])->hydrate(false)->toArray();

            $order_notes = $this->OrderNoteHistory->find()->where(['order_id' => $historyIdNext, 'status' => 0])->order(['id' => 'desc'])->hydrate(false)->toArray();

            $type = 'history';
        }
        //pr($lot_count);
//        if($order_history['modified'] != $order_history['created']){
//            //echo "hey";
//            $GroupArray = $this->Groups->find('all')->where(['Groups.order_id =' => $id,'Groups.created_on <=' => $order_history['created']])->order(['Groups.id' => 'desc'])->hydrate(false)->toArray();
//            //pr($order_history->created);
//            $time = new Time($order_history['created']);
//            $order_history_created = $time->i18nFormat('yyyy-MM-dd HH:mm:ss');
//            //$timestamp = strtotime($order_history['created']);
//            //$order_history_created =  date("Y-m-d H:i", $timestamp);
//            $time = new Time($order_history['modified']);
//            $order_history_modified = $time->i18nFormat('yyyy-MM-dd HH:mm:ss');
//            //$timestamp = strtotime($order_history['modified']);
//            //$order_history_modified =  date("Y-m-d H:i", $timestamp);
//            $defaultgp[] = array('id' => 0, 'name' => $order['request_id']);
//            $Groups = array_merge($defaultgp, $GroupArray);
//
//            $topgroup_id = $defaultgp[0]['id'];
//            $topgroupname = $defaultgp[0]['name'];
//
//            /* $sql_postpone = 'SELECT m.*,concat(sender.first_name," ",sender.last_name) senderName ,concat(receiver.first_name," ",receiver.last_name) receiverName FROM (SELECT DISTINCT * FROM messages WHERE (messages.sender_id="'.$userid.'" OR messages.receiver_id="'.$userid.'") ORDER BY id DESC) as m  INNER join users sender ON m.sender_id=sender.id INNER join users receiver ON m.receiver_id=receiver.id
//              GROUP BY m.sender_id'; */
//
//            $sql_postpone = 'SELECT m.id,m.sender_id,m.receiver_id,m.message,m.is_read,m.status,m.created_on,Concat(sender.first_name," ",sender.last_name) as senderName FROM messages m INNER JOIN users sender ON m.sender_id=sender.id WHERE m.created_on <= "'.$order_history_created.'" AND m.created_on >= "'.$order_history_modified.'" AND m.group_id = "' . $topgroup_id . '" AND m.order_id = "' . $id . '" ORDER BY m.id';
//            $from = $order_history_modified;
//            $to = $order_history_created;
//            $stmt = $conn->execute($sql_postpone);
//            $Messages = $stmt->fetchAll('assoc');
//        }else{
//
//            $GroupArray = $this->Groups->find('all')->where(['Groups.order_id =' => $id,'Groups.created_on <=' => $order_history['created']])->order(['Groups.id' => 'desc'])->hydrate(false)->toArray();
//            //pr($order_history->created);
//            $time = new Time($order_history['created']);
//            $order_history_created = $time->i18nFormat('yyyy-MM-dd HH:mm:ss');
//            //$timestamp = strtotime($order_history['created']);
//            //$order_history_created =  date("Y-m-d H:i", $timestamp);
//            $defaultgp[] = array('id' => 0, 'name' => $order['request_id']);
//            $Groups = array_merge($defaultgp, $GroupArray);
//
//            $topgroup_id = $defaultgp[0]['id'];
//            $topgroupname = $defaultgp[0]['name'];
//
//            /* $sql_postpone = 'SELECT m.*,concat(sender.first_name," ",sender.last_name) senderName ,concat(receiver.first_name," ",receiver.last_name) receiverName FROM (SELECT DISTINCT * FROM messages WHERE (messages.sender_id="'.$userid.'" OR messages.receiver_id="'.$userid.'") ORDER BY id DESC) as m  INNER join users sender ON m.sender_id=sender.id INNER join users receiver ON m.receiver_id=receiver.id
//              GROUP BY m.sender_id'; */
//
//            $sql_postpone = 'SELECT m.id,m.sender_id,m.receiver_id,m.message,m.is_read,m.status,m.created_on,Concat(sender.first_name," ",sender.last_name) as senderName FROM messages m INNER JOIN users sender ON m.sender_id=sender.id WHERE m.created_on <= "'.$order_history_created.'" AND m.group_id = "' . $topgroup_id . '" AND m.order_id = "' . $id . '" ORDER BY m.id';
//            $to = $order_history_created;
//            $stmt = $conn->execute($sql_postpone);
//            $Messages = $stmt->fetchAll('assoc');
//        }
//
        //pr($Messages);
        //pr($GroupArray);
        $checkpermission = $this->changeStatusPermission($id);


        $order_lots_history = $this->OrderLotDetailHistory->find()->where(['order_id' => $history_id])->order(['id'])->hydrate(false)->toArray();
        $lot_count_history = $order_lots_history;

        $wafer_details_history = $this->WaferDetailHistory->find()->where(['order_id' => $history_id])->order(['id'])->hydrate(false)->toArray();

        $order_details_history = $this->OrderDetailHistory->find('all', ['contain' => ['RecipesLeft', 'RecipesLeft.ToolsLeft','Sites']])->where(['order_id' => $history_id, 'dependent_id' => 0])->order(['OrderDetailHistory.id'])->hydrate(false)->toArray();
        //pr($order_details_history);
        $status = Configure::read('status');
        $noncharge_status = Configure::read('noncharge_status');

        $orderstatusval = $order->status;
        $orderstatusval_history = $order_history->status;

        $orderclass = $this->statusClass($orderstatusval);

        $orderclass_history = $this->statusClass($orderstatusval_history);

        $orderpriorityval = $order->priority_class;
        $orderpriorityval_history = $order_history->priority_class;

        $orderaccesslevel = $this->orderaccesslevel($orderpriorityval);
        $orderaccesslevel_history = $this->orderaccesslevel($orderpriorityval_history);

        $externalpriorityval = $order->external_priority;
        $externalpriorityval_history = $order_history->external_priority;

        $externalpriority = $this->getpriority($externalpriorityval);
        $externalpriority_history = $this->getpriority($externalpriorityval_history);

        $internalpriorityval = $order->internal_priority;
        $internalpriority = $this->getpriority($internalpriorityval);

        $internalpriorityval_history = $order_history->internal_priority;
        $internalpriority_history = $this->getpriority($internalpriorityval_history);

        $orderenggval = $order->engineer_in_charge;
        if ($orderenggval != '') {
            $enginner_name = $this->userDetailVal($orderenggval);
            $enginner_id = $this->userIdVal($orderenggval);
        } else {
            $enginner_name = '';
            $enginner_id = "";
        }

        $orderenggval_history = $order_history->engineer_in_charge;
        if ($orderenggval_history != '') {
            $enginner_name_history = $this->userDetailVal($orderenggval_history);
            $enginner_id_history = $this->userIdVal($orderenggval_history);
        } else {
            $enginner_name_history = '';
            $enginner_id_history = "";
        }


        $wafer_type_id = $order->wafer_type;
        if ($wafer_type_id != '') {
            $this->loadModel('WaferTypes');
            $waferTypeDetail = $this->WaferTypes->get($wafer_type_id);
            $wafertypeval = $waferTypeDetail->wafer_type;
        } else {
            $wafertypeval = '';
        }

        $wafer_type_id_history = $order_history->wafer_type;
        if ($wafer_type_id_history != '') {
            $this->loadModel('WaferTypes');
            $waferTypeDetail_history = $this->WaferTypes->get($wafer_type_id_history);
            $wafertypeval_history = $waferTypeDetail_history->wafer_type;
        } else {
            $wafertypeval_history = '';
        }

        $wafer_provided_by = $order->wafer_provided_by;
        if ($wafer_provided_by != 0) {
            $this->loadModel('BusinessUnits');
            $BusinessUnitsDetail = $this->BusinessUnits->get($wafer_provided_by);
            $waferprovidedval = $BusinessUnitsDetail->name;
        } else {
            $waferprovidedval = 'Customer';
        }

        $wafer_provided_by_history = $order_history->wafer_provided_by;
        if ($wafer_provided_by_history != 0) {
            $this->loadModel('BusinessUnits');
            $BusinessUnitsDetail_history = $this->BusinessUnits->get($wafer_provided_by_history);
            $waferprovidedval_history = $BusinessUnitsDetail_history->name;
        } else {
            $waferprovidedval_history = 'Customer';
        }

        $stakeholderusersval = json_decode($order->stakeholder_users);
        //pr($stakeholderusersval);
        if (!empty($stakeholderusersval)) {
            foreach ($stakeholderusersval as $holder) {
                $name[] = $this->userDetailVal($holder);
            }
            $stakeholders = implode($name, ',');
        } else {
            $stakeholders = '';
        }

        $stakeholderusersval_history = json_decode($order_history->stakeholder_users);
        //pr($stakeholderusersval);
        if (!empty($stakeholderusersval_history)) {
            foreach ($stakeholderusersval_history as $holder) {
                $name_history[] = $this->userDetailVal($holder);
            }
            $stakeholders_history = implode($name_history, ',');
        } else {
            $stakeholders_history = '';
        }

        $this->loadModel('Users');
        $this->loadModel('Roleusers');
        $userid = $this->Auth->user('id');
        $this->set('userid', $userid);

        $Users = $this->Users->find('all')->where(['status' => 0])->order(['Users.id' => 'desc'])->hydrate(false)->toArray();



        $endrecord = end($Messages);
        $lastmsgid = $endrecord['id'];
        $sender_id = $userid;
        $group_id = $topgroup_id;
        $site_url = Router::url('/', true);
        ;


        $documents_history = $this->RequiredDocumentHistory->find()->where(['order_id' => $history_id])->order(['id' => 'desc'])->hydrate(false)->toArray();

        $order_notes_history = $this->OrderNoteHistory->find()->where(['order_id' => $history_id, 'status' => 0])->order(['id' => 'desc'])->hydrate(false)->toArray();

        //working here
        $splitByOrder = $this->getSplitOrderWise($id);
        $splitByOrder_history = $this->getHistorySplitOrderWise($history_id);
        $splitByLot = $this->getSplitLotWise($id);
        $splitByLot_history = $this->getHistorySplitLotWise($history_id);

        $recipe_list = $this->OrderDetails->find('list', ['keyField' => 'RecipesLeft.id', 'valueField' => 'RecipesLeft.recipe_name'])->select(['RecipesLeft.id', 'RecipesLeft.recipe_name'])->contain(['RecipesLeft'])->where(['order_id' => $id])->order(['OrderDetails.id'])->hydrate(false)->toArray();
        if (is_array($recipe_list)) {
            $recipe_list = array_unique($recipe_list);
        }
        //pr($recipe_list);
        $recipe_list_hist = $this->OrderDetailHistory->find()->contain(['RecipesLeft'])->where(['OrderDetailHistory.order_id' => $history_id])->order(['OrderDetailHistory.id'])->hydrate(false)->toArray();
        $recipe_list_history = array();
        if (!empty($recipe_list_hist)) {
            foreach ($recipe_list_hist as $recipe_lists) {
                $recipe_list_history[$recipe_lists['Recipes']['id']] = $recipe_lists['Recipes']['recipe_name'];
            }
        }
        if (is_array($recipe_list_history)) {
            $recipe_list_history = array_unique($recipe_list_history);
        }

        $classification = WWW_ROOT . 'img/uploads/classification/classification_' . $id . '.xls';
        $shipping = WWW_ROOT . 'img/uploads/shipping/shipping_' . $id . '.xls';
        $mta = WWW_ROOT . 'img/uploads/pdf/mta' . $id . '.pdf';
        $this->set('order', $order);


//        $engineer_in_charge = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
//                        return $row['first_name'] . ' ' . $row['last_name'];
//                    }])->where(['status' => 0, 'user_role_id' => 2])->hydrate(false)->toArray(); //ucomment for live user role query
                    //}])->where(['business_unit' => $current_user['business_unit'], 'status' => 0, 'user_role_id' => 2])->hydrate(false)->toArray();
        $engineer_in_charge = $this->Roleusers->find('list', ['keyField' => 'user_id', 'valueField' => function($row) {
                return $row['user']['first_name'] . ' ' . $row['user']['last_name'];
            }])->where(['Users.status' => 0, 'role_id' => 2])->contain(['Users'])->order(['Users.first_name' => 'asc'])->hydrate(false)->toArray(); //user role query changes
                    
        $this->set('engineer_in_charge', $engineer_in_charge);
        $allUsers = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                        return $row['first_name'] . ' ' . $row['last_name'];
                    }])->hydrate(false)->toArray();
        $japan_id = Configure::read('japan_id');
        $this->set(compact('orderId', 'type', 'site_url', 'history_id', 'order_history_list', 'checkpermission', 'noncharge_status', 'mta', 'classification', 'shipping', 'splitByOrder', 'splitByLot', 'recipe_list', 'documents', 'lot_count', 'wafer_details', 'order_details', 'status', 'orderclass', 'enginner_name', 'orderaccesslevel', 'externalpriority', 'internalpriority', 'stakeholders', 'waferprovidedval', 'wafertypeval', 'Users', 'Groups', 'topgroup_id', 'topgroupname', 'sender_id', 'group_id', 'Messages', 'lastmsgid', 'enginner_id','bu_unit','japan_id'));
        $this->set(compact('order_history', 'order_notes_history', 'order_notes', 'firstOrderHistoryId', 'to', 'from', 'allUsers', 'splitByOrder_history', 'splitByLot_history', 'documents_history', 'lot_count_history', 'wafer_details_history', 'order_details_history', 'orderclass_history', 'enginner_name_history', 'orderaccesslevel_history', 'externalpriority_history', 'internalpriority_history', 'stakeholders_history', 'waferprovidedval_history', 'wafertypeval_history', 'enginner_id_history'));
        $this->set('_serialize', ['order']);
    }
    
    
    public function recipeNameOrder($rec_name = null,$processtype = null,$toolName = null){
//        if(!empty($rec_name) && !empty($processtype)){
//            $recipe_name_order = Configure::read('recipe_name_order_'.$processtype);
//            if($recipe_name_order){
//                $properOrderedArray = array_replace(array_flip($recipe_name_order), $rec_name);
//                foreach($properOrderedArray as $key => $value){
//                    if($value == "NOT"){
//                        unset($properOrderedArray[$key]);
//                    }
//                }
////                if (($key = array_search('NOT', $properOrderedArray,false)) !== false) {
////                    unset($properOrderedArray[$key]);
////                }
//                $rec_name = $properOrderedArray;
//            }
//        }
        
        if(!empty($rec_name) && !empty($processtype)){
            //pr($rec_name);
            $recipe_name_order = Configure::read('recipe_name_order_'.$processtype);
            if($recipe_name_order){
                //pr($rec_name);
                $properOrderedArray = array_replace(array_flip($recipe_name_order), $rec_name);
                //pr($properOrderedArray);
                $newArray = [];
                $newArrays = [];
                
                foreach($properOrderedArray as $key => $value){
//                    if($value == "NOT"){
//                        unset($properOrderedArray[$key]);
//                    }
                    if(!is_array($value)){
                        unset($properOrderedArray[$key]);
                    }else if($key == "Material"){
                        foreach($value as $k=>$val){
                            if(isset($properOrderedArray['Thickness'])){
                                if(isset($properOrderedArray['Thickness'][$k])){
                                    $newArrays[$k] =  $val.','.$properOrderedArray['Thickness'][$k];
                                }else{
                                    $newArrays[$k] =  $val;
                                }                                
                            }else{
                                $newArrays[$k] =  $val;
                            }
                            
                        }
                        if(!empty($newArrays)){
                           $newArrays =  implode(',',$newArrays);
                           $newArray[$key] = $newArrays; 
                        }
                    }else{
                        if($key == "Thickness"){
                            if(!isset($newArray['Material'])){
                                $newArray[$key] =  $value[0];
                            }
                        }else{
                            $new =  implode(',',$value);
                            $newArray[$key] =  $new;
                        }
                        
                    }
                    
//                    if(!in_array($key, $recipe_name_order)){
//                        unset($newArray[$key]);
//                    }
                }
                 //pr($properOrderedArray);
                //pr($newArray);
//                if (($key = array_search('NOT', $properOrderedArray,false)) !== false) {
//                    unset($properOrderedArray[$key]);
//                }
                $rec_name = $newArray;
            }
        }
        
        if(!empty($processtype) && in_array($processtype,array(5))){
            if(isset($rec_name['Alignment']) && trim($rec_name['Alignment']) == "NONE"){
                $rec_name['Alignment'] = "Flopdown";
            }else if(isset($rec_name['Alignment'])){
                unset($rec_name['Alignment']);
            }
            
        }
        
        if(!empty($processtype) && in_array($processtype,array(2))){
            $rec_name['fixed_text'] = "Anneal";
        }
        
        if( $toolName && !empty($processtype) && in_array($processtype,array(3,16,6,1,13))){
            $rec_name['tool_name'] = $toolName;
        }
        if(!empty($processtype) && in_array($processtype,array(13))){
            $rec_name['fixed_text'] = "Metal";
        }
        
        if(!empty($processtype) && in_array($processtype,array(1))){
            $rec_name['fixed_text'] = "CMP";
        }
        if(!empty($processtype) && in_array($processtype,array(11))){
            $rec_name['fixed_text'] = "Etch";
        }
        return $rec_name;
    }
    
    public function ajaxSuggestRecipe($type = null) {

        // pr($this->Auth->user()); die;
        /* $process_types = $this->request->data['process_parameter'];
          $this->loadModel('Tools');
          $tooldata = $this->Tools->find()->where(['process_type_id' => $process_types, 'status' => '0'])->first();
          $toolid = ($tooldata->id) ? $tooldata->id : 0; */
        $users = $this->request->session()->read('Auth.User');

        $this->loadModel('ProcessParameterValues');
        $this->loadModel('RecipeParameterValues');
        $this->loadModel('ProcessParameters');
        $this->loadModel('Recipes');
        $this->loadModel('RecipeParameters');
        
        if ($type == 'complete' && !empty($type)) {
            if (!empty($this->request->data['pv'])) {
                $recipe_process_type = ($this->request->data['process_parameter']) ? $this->request->data['process_parameter'] : 0;
                $result = $this->request->getData();
                $arr = $this->request->data("pv");
                //$arr = array_filter($this->request->data("pv"));
                $i = 0;
                foreach ($arr as $key => $value) {
                    $parameterdatas = $this->ProcessParameters->get($key);
                    if ($parameterdatas->include_in_recipe == 1) {
                        if (!empty($value)) {
                            if (!empty($this->request->data['measure_val'])) {
                                if (array_key_exists($key, $this->request->data['measure_val'])) {
                                    if($parameterdatas->parameter_name == "Thickness" && $this->request->data['measure_val'][$key] == "nm"){
                                        $add_receipe[$parameterdatas->parameter_name][] = $value . $this->request->data['measure_val'][$key];
                                    }else if($parameterdatas->parameter_name != "Thickness"){
                                        $add_receipe[$parameterdatas->parameter_name][] = $value . $this->request->data['measure_val'][$key];
                                    }else{
                                        $recipe_name_order = Configure::read('recipe_name_order_'.$recipe_process_type);
                                        if($recipe_name_order){
                                            //$add_receipe[$parameterdatas->parameter_name] = "NOT";
                                        }
                                    }
                                    
                                } else if (!array_key_exists($key, $this->request->data['measure_val'])) {
                                    $add_receipe[$parameterdatas->parameter_name][] = $value;
                                }
                            } else {
                                $add_receipe[$parameterdatas->parameter_name][] = $value;
                            }
                        }else{
                            $recipe_name_order = Configure::read('recipe_name_order_'.$recipe_process_type);
                            if($recipe_name_order){
                                //$add_receipe[$parameterdatas->parameter_name] = "NOT";
                            }
                        }
                        $i++;
                    }
                }
                
                $process_type_include_in_naming_convention = Configure::read('process_type_include_in_naming_convention');
            
                if(in_array($recipe_process_type, $process_type_include_in_naming_convention)){
                    if(!empty($add_receipe)){
                        $add_receipe = $this->recipeNameOrder($add_receipe,$recipe_process_type);
                    }   
                    if($add_receipe){
                        $receipe = implode(", ",$add_receipe);
                    }
                    if(empty($receipe)){
                        $receipe = $this->request->data("process_type_name");
                    }
                }else{
                    $newRecipeArray = array();
                    if($add_receipe > 0){
                        foreach($add_receipe as $key => $recName){
                            $newRecipeArray[$key] = implode(", ",$recName);
                            //$newRecipeArray
                        }
                        $receipe = implode(", ",$newRecipeArray);
                        //$filter_arr = (in_array($recipe_process_type,array(3,16))) ? array_reverse(array_filter($rec_name)) : array_filter($rec_name);
                        //$recpsname = implode(", ",$rec_name);
                    }
                    //$receipe = implode(", ", $add_receipe);
                    if(!empty($this->request->data("process_type_name")) && !empty($receipe)){
                        $receipe = $receipe."-".$this->request->data("process_type_name");
                    }
                    if(empty($receipe)){
                        $receipe = $this->request->data("process_type_name");
                    }
                }
                
                $loop = 1;
                // pr($add_receipe); die;
                $recipe_site_id = ($this->request->data['site_id']) ? $this->request->data['site_id'] : 1;
                $Recipes = $this->Recipes->newEntity();
                $Recipes->recipe_name = $receipe;
                $Recipes->business_unit_id = $this->Auth->user("business_unit");
                $Recipes->department_id = $this->Auth->user("department");
                $Recipes->status = 3;
                $Recipes->site_id = $recipe_site_id;
                $Recipes->recipe_type = 2;
                //$Recipes->recipe_note = $this->request->data("userNote");
                $Recipes->recipe_process_type = ($this->request->data['process_parameter']) ? $this->request->data['process_parameter'] : 0;
                $Recipes->created_by = $this->Auth->user("id");
                $Recipes->created = date("Y-m-d H:i:s");
                $this->Recipes->save($Recipes);
                $receipe_id = $Recipes->id;
                $i = 0;
                foreach ($arr as $key => $value) {
                    // echo $key; die;
                    if (!empty($value)) {

                        //$ppval = $this->ProcessParameterValues->find()->where(['process_parameter_id' => trim($key),'parameter_value' => trim($value), 'measurement_unit' => trim($data['unit'][$measures]), 'status' => 0])->first();
                        //      if(empty($ppval))
                        $ProcessParameterValues_id = array();
                        $loop = 1;

                        if (!empty($this->request->data['measure_val'])) {
                            if (array_key_exists($key, $this->request->data['measure_val'])) {
                                if (in_array(trim($this->request->data['measure_val'][$key]), array('Å', 'nm', 'µm'))) {
                                    $data = $this->calculateMeasurements($value, $this->request->data['measure_val'][$key]);
                                    $loop = 3;
                                }
                            }
                        }

                        for ($measures = 0; $measures < $loop; $measures++) {
                            $new_process_parameters_values = $this->ProcessParameterValues->newEntity();
                            if ($loop == 3) {
                                if($data['unit'][$measures] == "nm"){
                                    $ppval = $this->ProcessParameterValues->find()->where(['process_parameter_id' => trim($key), 'parameter_value' => trim($data['value'][$measures]), 'measurement_unit' => trim($data['unit'][$measures]), 'status' => 0])->first();
                                    $new_process_parameters_values->parameter_value = $data['value'][$measures];
                                    $new_process_parameters_values->measurement_unit = $data['unit'][$measures];
                                }else{
                                     $ppval = "NotRequired";
                                }
                                
                            } else {
                                if (!empty($this->request->data['measure_val']) && !empty($this->request->data['measure_val'][$key])) {
                                    $ppval = $this->ProcessParameterValues->find()->where(['process_parameter_id' => trim($key), 'parameter_value' => trim($value), 'measurement_unit' => trim($this->request->data['measure_val'][$key]), 'status' => 0])->first();
                                    $new_process_parameters_values->measurement_unit = (!empty($this->request->data['measure_val']) ? $this->request->data['measure_val'][$key] : NULL);
                                    $new_process_parameters_values->parameter_value = $value;
                                } else {
                                    $ppval = $this->ProcessParameterValues->find()->where(['process_parameter_id' => trim($key), 'parameter_value' => trim($value), 'status' => 0])->first();
                                    $new_process_parameters_values->parameter_value = $value;
                                }
                            }
                            if (empty($ppval)) {
                                $new_process_parameters_values->process_parameter_id = $key;
                                $new_process_parameters_values->created_by = $this->Auth->user("id");
                                $new_process_parameters_values->organization = $users['business_unit'];
                                $new_process_parameters_values->created = date("Y-m-d H:i:s");
                                $new_process_parameters_values->status = 3;
                                $this->ProcessParameterValues->save($new_process_parameters_values);
                                $ProcessParameterValues_id[] = $new_process_parameters_values->id;
                            } else if($ppval =="NotRequired"){
                                
                            }else {
                                $ppvids = ($ppval->id) ? $ppval->id : 0;
                                $ProcessParameterValues_id[] = $ppvids;
                            }
                        }

                        /* $new_process_parameters_values->parameter_value = $value;
                          $new_process_parameters_values->created_by = $this->Auth->user("id");
                          $new_process_parameters_values->created = date("Y-m-d H:i:s");
                          $this->ProcessParameterValues->save($new_process_parameters_values);
                          $ProcessParameterValues_id = $new_process_parameters_values->id; */

                        $receipe_parameter = $this->RecipeParameters->newEntity();
                        $receipe_parameter->recipe_id = $receipe_id;
                        $receipe_parameter->process_type_id = $this->request->data['process_parameter'];
                        $receipe_parameter->process_parameter_id = $key;
                        $receipe_parameter->created_by = $this->Auth->user("id");
                        $receipe_parameter->created = date("Y-m-d H:i:s");
                        $this->RecipeParameters->save($receipe_parameter);
                        $receipe_parameter_id = $receipe_parameter->id;

                        for ($k = 0; $k < count($ProcessParameterValues_id); $k++) {
                            $receipe_parameter_value = $this->RecipeParameterValues->newEntity();
                            $receipe_parameter_value->recipe_id = $receipe_id;
                            $receipe_parameter_value->process_type_id = $this->request->data['process_parameter'];
                            $receipe_parameter_value->process_parameter_id = $key;
                            $receipe_parameter_value->process_parameter_value_id = ($ProcessParameterValues_id[$k]) ? $ProcessParameterValues_id[$k] : 0;
                            $receipe_parameter_value->organization = $this->Auth->user("business_unit");
                            $receipe_parameter_value->created_by = $this->Auth->user("id");
                            $receipe_parameter_value->created = date("Y-m-d H:i:s");
                            $this->RecipeParameterValues->save($receipe_parameter_value);
                            $receipe_parameter_value_id = $receipe_parameter_value->id;
                        }
                        $i++;
                    }
                }
                $modelArray = array('RecipeParameters', 'RecipeParameterValues', 'RecipeDependentIds');
                $historyData = $this->History->fetchHistoryData('Recipes', $receipe_id, 'id', $modelArray);
                if ($historyData) {
                    $this->History->saveHistoryDatas($receipe_id, $historyData, 'RecipeHistory', 'recipe_id', 'recipe_parameters', 'recipe_parameter_values', 'recipe_dependent_ids', 'RecipeParameterHistory', 'RecipeParameterValueHistory', 'RecipeDependentIdHistory');
                }

                $result['receipe_name'] = $receipe . "-" . $this->request->data("process_type_name");
                $result['id'] = $receipe_id;
                $result['recipe_type'] = $Recipes->recipe_type;
                $result['userNote'] = $this->request->data("userNote");
                echo json_encode($result);
            }
            exit;
        } elseif ($type == 'note') {
            if (!empty($this->request->data['userNote'])) {



                //$receipenote = $this->request->data['userNote'];
                $Recipes = $this->Recipes->newEntity();
                $Recipes->recipe_name = '';
                $Recipes->business_unit_id = $this->Auth->user("business_unit");
                $Recipes->department_id = $this->Auth->user("department");
                $Recipes->status = 3;
                $Recipes->recipe_type = 2;
                //$Recipes->recipe_note = $this->request->data("userNote");
                $Recipes->recipe_process_type = ($this->request->data['process_parameter']) ? $this->request->data['process_parameter'] : 0;
                $Recipes->created_by = $this->Auth->user("id");
                $Recipes->created = date("Y-m-d H:i:s");
                $this->Recipes->save($Recipes);
                $receipe_id = $Recipes->id;

//                $receipe_parameter = $this->RecipeParameters->newEntity();
//                //$receipe_parameter->recipe_id = $receipe_id;
//                $receipe_parameter->recipe_id = 1;
//                $receipe_parameter->process_type_id = $this->request->data['process_parameter'];
//                $receipe_parameter->process_parameter_id = '';
//                $receipe_parameter->created_by = $this->Auth->user("id");
//                $receipe_parameter->created = date("Y-m-d H:i:s");
//                //$this->RecipeParameters->save($receipe_parameter);
//                if($this->RecipeParameters->save($receipe_parameter)){
//                    echo $receipe_parameter_id = $receipe_parameter->id;
//                }else{
//                    pr($receipe_parameter);
//                    echo "error";
//                }
//
//
//                die();
                $modelArray = array('RecipeParameters', 'RecipeParameterValues', 'RecipeDependentIds');
                $historyData = $this->History->fetchHistoryData('Recipes', $receipe_id, 'id', $modelArray);
                if ($historyData) {
                    $this->History->saveHistoryDatas($receipe_id, $historyData, 'RecipeHistory', 'recipe_id', 'recipe_parameters', 'recipe_parameter_values', 'recipe_dependent_ids', 'RecipeParameterHistory', 'RecipeParameterValueHistory', 'RecipeDependentIdHistory');
                }
                if ($receipe_id) {
                    $result['receipe_name'] = '';
                    $result['id'] = $receipe_id;
                    $result['userNote'] = $this->request->data("userNote");
                    echo json_encode($result);
                }
            }

            exit;
        }
    }

    public function getRecipeNote($id) {
        $this->loadModel('Recipes');
        $result = $this->Recipes->get($id);
        if ($result) {
            return $result['recipe_note'];
        } else {
            return false;
        }
    }

    public function getRecipeHtmlListSimilar($recipeArray) {
        $optionList = '';
        if (!empty($recipeArray)) {
            $this->loadModel('RecipeParameterValues');
            $this->loadModel('Recipes');
            $userdata = $this->Auth->user();
            if (($userdata['user_role_id']) == 3 && ($userdata['user_role_id'])) {
                $result = $this->Recipes->find()->contain(['RecipeParameterValues.ProcessParameterValues', 'Tools'])->where(["Recipes.id IN" => $recipeArray, "Recipes.is_completed" => 0, "Recipes.business_unit_id" => $userdata["business_unit"]])->order(['recipe_name asc'])->hydrate(false)->toArray();
            } else {
                $result = $this->Recipes->find()->contain(['RecipeParameterValues.ProcessParameterValues', 'Tools'])->where(["Recipes.id IN" => $recipeArray, "Recipes.business_unit_id" => $userdata["business_unit"]])->order(['recipe_name asc'])->hydrate(false)->toArray();
            }

            //                                pr($result);exit;
            if (!empty($result)) {
                $optionList .= '<div class="addRecipeDiv_btn"><button type="button" id="clear_suggest" class="btn btn-info btn-md">Clear Suggest</button>   <button type="button" id="suggest_tab" class="btn btn-info btn-md">Suggest Recipes</button></div>';
                $optionList .= '<br><br><div class="new-radio-button">';
                foreach ($result as $value) {
                    if ($value['recipe_type'] == 0) {
                        $recipeType = "FeolRecipe";
                    } elseif ($value['recipe_type'] == 1) {
                        $recipeType = "BeolRecipe";
                    } elseif ($value['recipe_type'] == 2) {
                        $recipeType = "BothRecipe";
                    }
                    $totalCost = $this->getRecipeCostWithDependent($value['id']);
                    $dependentRecipeNames = $this->getRecipeDependentRecipeNames($value['id']);
                    $dependentBeforeString = '';
                    $dependentAfterString = '';
                    if (isset($dependentRecipeNames[0]) && !empty($dependentRecipeNames[0])) {
                        $dependentBeforeString = '<ul>';
                        foreach ($dependentRecipeNames[0] as $dependentBefore) {
                            $dependentBeforeString .= '<li>' . $dependentBefore . '</li>';
                        }
                        $dependentBeforeString .= '</ul>';
                        $dependentBeforeString = '<a data-html="true" type="button" class="dependentRecipeClass" data-toggle="popover" data-placement="auto top" data-content="' . $dependentBeforeString . '">
    Dependent Before
    </a>';
                    }

                    if (isset($dependentRecipeNames[1]) && !empty($dependentRecipeNames[1])) {
                        $dependentAfterString = '<ul>';
                        foreach ($dependentRecipeNames[1] as $dependentAfter) {
                            $dependentAfterString .= '<li>' . $dependentAfter . '</li>';
                        }
                        $dependentAfterString .= '</ul>';
                        $dependentAfterString = '<a data-html="true" type="button" class="dependentRecipeClass" data-toggle="popover" data-placement="auto top" data-content="' . $dependentAfterString . '">
    Dependent After
    </a>';
                    }

                    $recipeNameHtml = $dependentBeforeString . $value['recipe_name'] . $dependentAfterString;

    //                    $optionList .= '<input toolcost="' . $value['recipe']['tool']['cost'] . '" data="' . $recipeType . '" name="recipeId" id="' . $value['recipe_id'] . '" value="' . $value['recipe_id'] . '" type="radio"><label for="' . $value['recipe_id'] . '">' . $value['recipe_name'] . '</label>';

                    $recipe_parameter_values = '<span></span>';
                    if (!empty($value['recipe_parameter_values'])) {
                        $parameter_value_string = '';
                        foreach ($value['recipe_parameter_values'] as $recipe_parameter_values) {
                            $parameter_value_string .= $recipe_parameter_values['process_parameter_value']['parameter_value'] . ' ' . $recipe_parameter_values['process_parameter_value']['measurement_unit'] . ', ';
                        }
                        $parameter_value_string = trim($parameter_value_string, ', ');
                        $recipe_parameter_values = '<span> - ' . $parameter_value_string . '</span>';
                    }
                    $optionList .= '<input toolcost="' . $totalCost . '" data="' . $recipeType . '" name="recipeId" id="' . $value['id'] . '" value="' . $value['id'] . '" type="radio"><label for="' . $value['id'] . '">' . $recipeNameHtml . $recipe_parameter_values . '</label>';
                }
                $optionList .= '</div>';
            }
        }
        return $optionList;
    }

    public function getRecipeHtmlList($recipeArray) {

        
        $optionList = '';
        $users = $this->Auth->user();
        $enableHexId = 'No';
        if(in_array($users['user_role_id'], Configure::read('recipe_name_with_hex_id_access'))) {
            $enableHexId = "Yes";
        } 
        //echo $enableHexId;
        $enableSiteId = 'No';
        if(in_array($users['user_role_id'], Configure::read('recipe_name_with_site_id_access'))) {
            $enableSiteId = "Yes";
        } 
        //echo $enableSiteId;
        if (!empty($recipeArray)) {
            $this->loadModel('RecipeParameterValues');
            $this->loadModel('Recipes');
            $userdata = $this->Auth->user();
            if (($userdata['user_role_id']) == 3 && ($userdata['user_role_id'])) {
                //$result = $this->Recipes->find()->contain(['RecipeParameterValues.ProcessParameterValues', 'Tools'])->where(["Recipes.id IN" => $recipeArray,"Recipes.is_completed"=> 0,"Recipes.business_unit_id" => $userdata["business_unit"]])->order(['recipe_name asc'])->hydrate(false)->toArray();
                $result = $this->Recipes->find()->contain(['RecipeParameterValues.ProcessParameterValues', 'Tools','Sites'])->where(["Recipes.id IN" => $recipeArray, "Recipes.is_completed" => 0])->order(['recipe_name asc'])->hydrate(false)->toArray();
            } else {
                //$result = $this->Recipes->find()->contain(['RecipeParameterValues.ProcessParameterValues', 'Tools'])->where(["Recipes.id IN" => $recipeArray,"Recipes.business_unit_id" => $userdata["business_unit"]])->order(['recipe_name asc'])->hydrate(false)->toArray();
                $result = $this->Recipes->find()->contain(['RecipeParameterValues.ProcessParameterValues', 'Tools','Sites'])->where(["Recipes.id IN" => $recipeArray])->order(['recipe_name asc'])->hydrate(false)->toArray();
            }

            if (empty($result)) {
                if (($userdata['user_role_id']) == 3 && ($userdata['user_role_id'])) {
                    $result = $this->Recipes->find()->contain(['RecipeParameterValues.ProcessParameterValues', 'Tools','Sites'])->where(["Recipes.id IN" => $recipeArray, "Recipes.is_completed" => 0])->order(['recipe_name asc'])->hydrate(false)->toArray();
                } else {
                    $result = $this->Recipes->find()->contain(['RecipeParameterValues.ProcessParameterValues', 'Tools','Sites'])->where(["Recipes.id IN" => $recipeArray])->order(['recipe_name asc'])->hydrate(false)->toArray();
                }

                if (!empty($result)) {
                    $optionList .= "<p><b>Listed recipes are may include extra shipping charges and to avoid shipping charges please go through available similar recipes</b></p>";
                    if ($userdata['business_unit'] == 1) {
                        $optionList .= '<div class="addRecipeDiv_btn text-right"><button type="button" id="similar_recipe_show" class="btn btn-info btn-md">Similar Recipes</button></div>';
                    }
                }
            }
            // pr($result);exit;
            if (!empty($result)) {
                $optionList .= '<div class="new-radio-button">';
                foreach ($result as $value) {
                    //pr($value);
                    // echo $value['business_unit_id'];
                    if ($value['recipe_type'] == 0) {
                        $recipeType = "FeolRecipe";
                    } elseif ($value['recipe_type'] == 1) {
                        $recipeType = "BeolRecipe";
                    } elseif ($value['recipe_type'] == 2) {
                        $recipeType = "BothRecipe";
                    }
                    $totalCost = ($value['virtual_recipe'] == 1) ? $value['virtual_cost'] : $this->getRecipeCostWithDependent($value['id']);
                    $dependentRecipeNames = $this->getRecipeDependentRecipeNames($value['id']);
                    $dependentBeforeString = '';
                    $dependentAfterString = '';
                    if (isset($dependentRecipeNames[0]) && !empty($dependentRecipeNames[0])) {
                        $dependentBeforeString = '<ul>';
                        foreach ($dependentRecipeNames[0] as $dependentBefore) {
                            $dependentBeforeString .= '<li>' . $dependentBefore . '</li>';
                        }
                        $dependentBeforeString .= '</ul>';
                        $dependentBeforeString = '<a data-html="true" type="button" class="dependentRecipeClass" data-toggle="popover" data-placement="auto top" data-content="' . $dependentBeforeString . '">
    Dependent Before
    </a>';
                    }

                    if (isset($dependentRecipeNames[1]) && !empty($dependentRecipeNames[1])) {
                        $dependentAfterString = '<ul>';
                        foreach ($dependentRecipeNames[1] as $dependentAfter) {
                            $dependentAfterString .= '<li>' . $dependentAfter . '</li>';
                        }
                        $dependentAfterString .= '</ul>';
                        $dependentAfterString = '<a data-html="true" type="button" class="dependentRecipeClass" data-toggle="popover" data-placement="auto top" data-content="' . $dependentAfterString . '">
    Dependent After
    </a>';
                    }
                    $hexid = "";
                    if($enableHexId == "Yes"){
                        if(!empty($value['tool'])){
                            $hexid = " - ".$value['tool']['hex_id'];
                        }
                    }
                    $siteid = '';
                    if($enableSiteId == "Yes"){
                        if(!empty($value['site'])){
                            $siteid = " - ".$value['site']['site_name'];
                        }
                    }
                    
                    if($value['virtual_recipe'] == 1){
                        $vtype = " - Virtual";
                    }else{
                        $vtype = " - Non-Virtual";
                    }
                    
                    $recipeNameHtml = $dependentBeforeString . $value['recipe_name'] . $dependentAfterString.$hexid.$siteid;

    //                    $optionList .= '<input toolcost="' . $value['recipe']['tool']['cost'] . '" data="' . $recipeType . '" name="recipeId" id="' . $value['recipe_id'] . '" value="' . $value['recipe_id'] . '" type="radio"><label for="' . $value['recipe_id'] . '">' . $value['recipe_name'] . '</label>';

                    $recipe_parameter_values = '<span></span>';
                    $japan_id = Configure::read('japan_id');
                    if(!in_array($value['site_id'], $japan_id)){
                        $hexid = $value['tool']['hex_id'];
                    }else{
                        $hexid = $value['tool']['tool_name'];
                    }
                    
                    if (!empty($value['recipe_parameter_values'])) {
                        $parameter_value_string = '';
                        foreach ($value['recipe_parameter_values'] as $recipe_parameter_values) {
                            $parameter_value_string .= $recipe_parameter_values['process_parameter_value']['parameter_value'] . ' ' . $recipe_parameter_values['process_parameter_value']['measurement_unit'] . ', ';
                        }
                        $parameter_value_string = trim($parameter_value_string, ', ');
                        $recipe_parameter_values = '<span> - ' . $parameter_value_string . ', ' . $hexid . $vtype .'</span>';
                    } else {
                        $recipe_parameter_values = '<span> - ' . $hexid . $vtype .'</span>';
                    }
                    //recipe_type = "'.$value['virtual_recipe'].'" recipe_cost = "'.$value['virtual_cost'].'" 

                    if(!in_array($value['site_id'], $japan_id)){
                        $optionList .= '<input site_id = "'.$value['site_id'].'" toolcost="' . $totalCost . '" data="' . $recipeType . '" name="recipeId" id="' . $value['id'] . '" value="' . $value['id'] . '" type="radio" recipeid="' . $value['recipeid'] . '"><label for="' . $value['id'] . '">' . $recipeNameHtml . $recipe_parameter_values . '</label>';
                    }else{
                        $optionList .= '<input site_id = "'.$value['site_id'].'" toolcost="' . $totalCost . '" data="' . $recipeType . '" name="recipeId" id="' . $value['id'] . '" value="' . $value['id'] . '" type="radio" recipeid="' . $value['recipeid'] . '"><label for="' . $value['id'] . '">' . $value['process_step'] .", ".$value['recipe_name'] .", ". $value['tool']['tool_name'].", ".$value['work_order'] . $siteid .$recipe_parameter_values . '</label>';
                    }
                   
                }
                $optionList .= '</div>';
            }
        }
        return $optionList;
    }

    public function getRecipeHtmlList_escapeRecipeDontHaveParamValues($recipeArray) {
        $optionList = '';
        if (!empty($recipeArray)) {
            $this->loadModel('RecipeParameterValues');
            $result = $this->RecipeParameterValues->find()->select(['recipe_id', 'recipe_name' => "CONCAT(Recipes.recipe_name, ' - ' ,GROUP_CONCAT(`parameter_value` SEPARATOR ','))", 'Recipes.recipe_type', 'Tools.cost'])->contain(['Recipes', 'ProcessParameterValues', 'Recipes.Tools'])->where(["recipe_id IN" => $recipeArray])->group('recipe_id')->order(['recipe_name asc'])->hydrate(false)->toArray();
            $optionList = '';
            if (!empty($result)) {
                $optionList = '<div class="new-radio-button">';
                foreach ($result as $value) {
                    if ($value['recipe']['recipe_type'] == 0) {
                        $recipeType = "FeolRecipe";
                    } elseif ($value['recipe']['recipe_type'] == 1) {
                        $recipeType = "BeolRecipe";
                    } elseif ($value['recipe']['recipe_type'] == 2) {
                        $recipeType = "BothRecipe";
                    }
                    $totalCost = $this->getRecipeCostWithDependent($value['recipe_id']);
                    $dependentRecipeNames = $this->getRecipeDependentRecipeNames($value['recipe_id']);
                    $dependentBeforeString = '';
                    $dependentAfterString = '';
                    if (isset($dependentRecipeNames[0]) && !empty($dependentRecipeNames[0])) {
                        $dependentBeforeString = '<ul>';
                        foreach ($dependentRecipeNames[0] as $dependentBefore) {
                            $dependentBeforeString .= '<li>' . $dependentBefore . '</li>';
                        }
                        $dependentBeforeString .= '</ul>';
                        $dependentBeforeString = '<a data-html="true" type="button" class="dependentRecipeClass" data-toggle="popover" data-placement="auto top" data-content="' . $dependentBeforeString . '">
    Dependent Before
    </a>';
                    }

                    if (isset($dependentRecipeNames[1]) && !empty($dependentRecipeNames[1])) {
                        $dependentAfterString = '<ul>';
                        foreach ($dependentRecipeNames[1] as $dependentAfter) {
                            $dependentAfterString .= '<li>' . $dependentAfter . '</li>';
                        }
                        $dependentAfterString .= '</ul>';
                        $dependentAfterString = '<a data-html="true" type="button" class="dependentRecipeClass" data-toggle="popover" data-placement="auto top" data-content="' . $dependentAfterString . '">
    Dependent After
    </a>';
                    }

                    $recipeNameHtml = $dependentBeforeString . $value['recipe_name'] . $dependentAfterString;

    //                    $optionList .= '<input toolcost="' . $value['recipe']['tool']['cost'] . '" data="' . $recipeType . '" name="recipeId" id="' . $value['recipe_id'] . '" value="' . $value['recipe_id'] . '" type="radio"><label for="' . $value['recipe_id'] . '">' . $value['recipe_name'] . '</label>';

                    $optionList .= '<input toolcost="' . $totalCost . '" data="' . $recipeType . '" name="recipeId" id="' . $value['recipe_id'] . '" value="' . $value['recipe_id'] . '" type="radio"><label for="' . $value['recipe_id'] . '">' . $recipeNameHtml . '</label>';
                }
                $optionList .= '</div>';
            }
        }
        return $optionList;
    }

    public function getRecipeDependentRecipeNames($id) {
        $this->loadModel('RecipeDependentIds');
        $before_related_recipe = $this->RecipeDependentIds->find('list', ['keyField' => 'dependentKeys', 'valueField' => 'recipeName'])->contain(['RecipesInner'])->select(['RecipeDependentIds.id', 'dependentKeys' => 'CONCAT(dependent_id,".",RecipeDependentIds.id)', 'recipeName' => 'RecipesInner.recipe_name'])->where(['RecipeDependentIds.recipe_id' => $id, 'RecipeDependentIds.position' => 1, 'RecipesInner.status !=' => 2])->toArray();
        $after_related_recipe = $this->RecipeDependentIds->find('list', ['keyField' => 'dependentKeys', 'valueField' => 'recipeName'])->contain(['RecipesInner'])->select(['RecipeDependentIds.id', 'dependentKeys' => 'CONCAT(dependent_id,".",RecipeDependentIds.id)', 'recipeName' => 'RecipesInner.recipe_name'])->where(['RecipeDependentIds.recipe_id' => $id, 'RecipeDependentIds.position' => 2, 'RecipesInner.status !=' => 2])->toArray();
        return array($before_related_recipe, $after_related_recipe);
    }

    public function getOrdersDependentRecipeNames($id) {
        $this->loadModel('OrderDetails');
        $before_related_recipe = $this->OrderDetails->find('list', ['keyField' => 'id', 'valueField' => 'recipe_name'])->select(['id' => 'OrderDetails.id', 'recipe_name' => 'Recipes.recipe_name'])->contain(['Recipes'])->where(['OrderDetails.dependent_id' => $id, 'OrderDetails.dependent_before_after' => 1])->toArray();
        $after_related_recipe = $this->OrderDetails->find('list', ['keyField' => 'id', 'valueField' => 'recipe_name'])->select(['id' => 'OrderDetails.id', 'recipe_name' => 'Recipes.recipe_name'])->contain(['Recipes'])->where(['OrderDetails.dependent_id' => $id, 'OrderDetails.dependent_before_after' => 2])->toArray();
        return array($before_related_recipe, $after_related_recipe);
    }

    public function getOrdersDependentRecipeNameHistory($id) {
        $this->loadModel('OrderDetailHistory');
        //$before_related_recipe = $this->OrderDetails->find('list', ['keyField' => 'id', 'valueField' => 'recipe_name'])->select(['id' => 'OrderDetails.id', 'recipe_name' => 'Recipes.recipe_name'])->contain(['Recipes'])->where(['OrderDetails.dependent_id' => $id, 'OrderDetails.dependent_before_after' => 1])->toArray();
        $before_related_recipes = $this->OrderDetailHistory->find()->contain(['Recipes'])->where(['OrderDetailHistory.dependent_id' => $id, 'OrderDetailHistory.dependent_before_after' => 1])->toArray();
        $before_related_recipe = array();
        if (!empty($before_related_recipes)) {
            foreach ($before_related_recipes as $recipes) {
                $before_related_recipe[$recipes['id']] = $recipes['recipe']['recipe_name'];
            }
        }
        //$after_related_recipe = $this->OrderDetails->find('list', ['keyField' => 'id', 'valueField' => 'recipe_name'])->select(['id' => 'OrderDetails.id', 'recipe_name' => 'Recipes.recipe_name'])->contain(['Recipes'])->where(['OrderDetails.dependent_id' => $id, 'OrderDetails.dependent_before_after' => 2])->toArray();
        $after_related_recipes = $this->OrderDetailHistory->find()->contain(['Recipes'])->where(['OrderDetailHistory.dependent_id' => $id, 'OrderDetailHistory.dependent_before_after' => 2])->toArray();
        $after_related_recipe = array();
        if (!empty($after_related_recipes)) {
            foreach ($after_related_recipes as $recipes) {
                $after_related_recipe[$recipes['id']] = $recipes['recipe']['recipe_name'];
            }
        }
        return array($before_related_recipe, $after_related_recipe);
    }

    public function addRecipeSuggestion($data = null) {
    //        $this->loadModel('ProcessType');
    //        $processTypes = $this->ProcessType->find('all')->contain(['ProcessParameters', 'ProcessParameters.MeasurementType', 'ProcessParameters.ProcessParameterValues'])->where(['status' => 0])->hydrate(false)->toArray();
    //        pr($processTypes);
        if (!empty($data)) {
            foreach ($data as $key => $value) {
                echo $key . '--' . $value;
            }
        } else {
            return false;
        }
    }

    public function userOrderFor() {
        $this->loadModel('Users');
        $current_user = $this->Auth->user();
        $orderfor = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                        return $row['first_name'] . ' ' . $row['last_name'];
                    }])->where(['status' => 0])->order(['Users.first_name' => 'asc'])->hydrate(false)->toArray();
        return $orderfor;
    }

    public function getWaferCost($id) {
        $this->loadModel('WaferTypes');
        $waferDetails = $this->WaferTypes->find()->where(['id' => $id])->first();
        if (isset($waferDetails->cost)) {
            return $waferDetails->cost;
        } else {
            return 0;
        }
    }

    public function add($id = null, $module = null) {
        $order = $this->Orders->newEntity();
        $this->loadModel('Recipes');
        $this->loadModel('Tools');
        $this->loadModel('Users');
        $this->loadModel('Departments');
        $created_by = $this->Auth->user('id');
        $userid = $this->Auth->user('id');
        $userEmployeeId = $this->Auth->user('employee_id');
        $current_user = $this->Auth->user();
        $approver_manager_id = $current_user['approver_manager'];
        $approver_manager = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
            return $row['first_name'] . ' ' . $row['last_name'];
        }])->where(['id =' => $approver_manager_id])->hydrate(false)->toArray();
        $userdept_code = $this->Users->find()->select(['dept_code'])->where(['id =' => $userid])->first()->toArray();
        $billback_order_type = Configure::read('billback_order_type');
        $address = '';
        $department_id = ($current_user['department']) ? $current_user['department'] : "";
        if (!empty($department_id)) {
            $departdata = $this->Departments->get($department_id);
            $address = $departdata->ship_to_address;
        }
        
        $this->loadModel('Roleusers');
        $this->loadModel('BusinessUnits');
        $businessUnitId = $this->Auth->user('business_unit');
        
        $japan_id = Configure::read('japan_id');
        $sites = $this->BusinessUnits->find()->select(['Sites.id', 'BusinessUnits.project_code_required'])->contain(['Sites'])->where(['BusinessUnits.id' => $businessUnitId])->hydrate(false)->first();

        $show_wafer_type = true;
        $selectedSites = '';
        $projectCode = false;
        $bu_unit = false;
        $project_code_required = $sites['project_code_required'];
        if(!empty($sites)){
            if($sites['project_code_required'] == "0"){
                $projectCode = true;
            } 
//            if(!in_array($sites['site']['id'], $japan_id)){
//                $projectCode = false;
//            }else{
//                if($sites['project_code_required'] == "0"){
//                    $projectCode = true;
//                } 
//            }
            
            $selectedSitesUser = $sites['site']['id'];
            $selectedSites = $sites['site']['id'];
            if($japan_id){
                foreach($japan_id as $k => $japan){
                    if($japan == $selectedSites){
                        $show_wafer_type = false;
                    }
                }
            }
            // if($japan_id[0] == $selectedSites){
            //     $show_wafer_type = false;
            // }

            /** load Business Units */
            $this->loadModel('Bu');
            $bu_unit = $this->Bu->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['business_unit_id' => $businessUnitId, 'status'=>0])->order(['Bu.name' => 'asc'])->hydrate(false)->toArray();
            //$bu = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['id' => 1])->hydrate(false)->toArray();
            //$bu[0] = "Customer";
            //if($projectCode == false){
                if(empty($bu_unit)) {
                    $bu_unit[0] = 'None';
                }
            //}
            
            
        }
        

        $japanids = implode(',',$japan_id);
        if ($this->request->is('post')) {
            // pr($this->request->data());
            //  print_r($this->request->data());
            //   die();
            $lot_counts = $this->getCountFieldCount($this->request->data, 'note');
            if(!$lot_counts){
                $this->Flash->error(__('The order could not be saved. Please, try again.'));
                return $this->redirect(['action' => 'add']);
            }
            $data = $this->request->getdata();
            //    pr($data);
            //    die;
            $created_for = (isset($this->request->data['user_session_id'])) ? $this->request->data['user_session_id'] : "";
            if (!empty($created_for) && ($created_for != $userid)) {
                $userid = $created_for;
            }
            $fileUploaded = 0;
            $document_file = $this->request->data['file'];
            
            if (!empty($id) && empty($document_file['tmp_name']))
            {
                $img = $this->request->data['processflow_img'];
                $this->request->data['document'] = $userid . "_" . time() . '_' . $img;
                $this->request->data['file'] = $img;
                $prev_location = WWW_ROOT.'img/uploads/processflow/'.$id.'/'.$img;
                $new_location = WWW_ROOT.'img/uploads/orders/'. $userid . "_" . time() . "_" . $img;
                if (file_exists(WWW_ROOT.'img/uploads/processflow/'.$id.'/'.$img)) {
                    copy($prev_location,$new_location);
                }
            }else{
                $docname = $document_file['name'];
                $docname = preg_replace('/[^a-zA-Z0-9-_\.]/','',$docname);
                if (!$docname) {
                    //$this->Flash->error(__('Please upload structure image.'));
                    //return $this->redirect(['action' => 'add',$id]);
                }
                $allowed = array('png', 'jpg', 'jpeg');
                $ext = strtolower(pathinfo($docname, PATHINFO_EXTENSION));

                if (!empty($docname)) {
                    if (in_array($ext, $allowed)) {
                        if ($document_file['error'] == 0) {
                            if (!file_exists(WWW_ROOT . 'img/uploads/orders/')) {
                                mkdir('img/uploads/orders/', 0755, true);
                            }
                            if (move_uploaded_file($document_file['tmp_name'], WWW_ROOT . 'img/uploads/orders/' . $userid . "_" . time() . "_" . $docname)) {
                                $fileUploaded = 1;
                            }
                            $this->request->data['document'] = $userid . "_" . time() . '_' . $docname;
                        } else {
                            $this->request->data['document'] = '';
                        }
                    } else {
                        $this->Flash->error(__('Document Format should be (JPG,PNG,JPEG). Please Try Again.'));
                        return $this->redirect(['action' => 'index']);
                    }
                }
            }
            /*                                                                                     * ***** Upload File ******** */


            //$lot_counts = count($this->request->getData('wafer1'));
            $wafer_counts = 0;
            // for ($sl = 1; $sl <= 25; $sl++) {
            //     $slots = "slot" . $sl;
            //     $checkslot = $this->request->getData($slots);
            //     if (isset($checkslot) && !empty($checkslot)) {
            //         for ($lc = 1; $lc <= $lot_counts; $lc++) {
            //             if (!empty($checkslot[$lc]) && isset($checkslot[$lc])) {
            //                 $wafer_counts++;
            //             }
            //         }
            //     }
            // }

            for ($sl = 1; $sl <= 25; $sl++) {
                $slots = "enabledslots" . $sl;
//                $slots = "slot" . $sl;
                $checkslot = $this->request->getData($slots);
                if (isset($checkslot) && !empty($checkslot)) {
                    for ($lc = 1; $lc <= $lot_counts; $lc++) {
                        if (!empty($checkslot[$lc]) && isset($checkslot[$lc])) {
                            $wafer_counts++;
                        }
                    }
                }
            }

            $checkrecipe = $this->request->getData();
            $is_wafer_required = 0;
            for ($rs = 1; $rs <= $lot_counts; $rs++) {
                if (!empty($checkrecipe["recipe" . $rs])) {
                    $total_rec = count($checkrecipe["recipe" . $rs]);
                    if ($total_rec > 0) {
                        for ($rcs = 0; $rcs < $total_rec; $rcs++) {
                            if ($checkrecipe["recipe" . $rs][$rcs] != 0) {
                                $recipe = $this->Recipes->find()->where(['id' => $checkrecipe["recipe" . $rs][$rcs]])->hydrate(false)->first();
                                if (!empty($recipe['is_wafer']) && $recipe['is_wafer'] == 1) {
                                    $is_wafer_required = 1;
                                }
                            }
                        }
                    }
                }
            }
            if ($is_wafer_required == 1) {
                $wafer_counts++;
            }
            //$this->request->data['site_id'] = $selectedSites;
            $order = $this->Orders->patchEntity($order, $this->request->getData(), ['validate' => 'create']);
            //$order->site_id = $selectedSites;
            $order->created_by = $userid;
            $order->wafer_count = $wafer_counts;
            
            if (!empty($this->request->getData('wafer_type')) && !in_array($this->request->getData('site_id'), $japan_id)) {
                $order->wafer_type = $this->request->getData('wafer_type');
                $order->wafer_cost = $this->getWaferCost($this->request->getData('wafer_type'));
            }
            
            if(in_array($this->request->getData('site_id'), $japan_id)){
                $order->wafer_provided_by = 0;
            }
            
            $this->loadModel('Users');
            //$this->loadModel('BusinessUnits');
            $this->loadModel('Departments');
            $this->loadModel('ShippingCharges');
            $userDetail = $this->Users->find()->where(['id' => $userid])->hydrate(false)->first();
            $bu_id = $userDetail['business_unit'];
            $businessDetail = $this->BusinessUnits->find()->where(['id' => $bu_id])->hydrate(false)->first();
            $bu_abbr = $businessDetail['abbreviated_name'];
            $dp_id = $userDetail['department'];
            $departmentDetail = $this->Departments->find()->where(['id' => $dp_id])->hydrate(false)->first();
            $dp_abbr = $departmentDetail['abbreviated_name'];
            $charges = $this->ShippingCharges->find()->where(['organization' => $bu_id])->first();
            $order->department = (isset($dp_id)) ? $dp_id : 0;
            if (!empty($charges->charge)) {
                $order->shipping_cost = $charges->charge;
            }
            //$userRelatedBU = $this->Users->find()->where(['business_unit' => $bu_id,'department' => $dp_id])->hydrate(false)->toArray();

            $userRelatedBU = $this->Users->find('list')->select('id')->where(['business_unit' => $bu_id, 'department' => $dp_id])->hydrate(false)->toArray();
            $order_total = array();
            if (!empty($userRelatedBU)) {
                $order_total = $this->Orders->find()->where(['created_by IN' => $userRelatedBU])->hydrate(false)->toArray();
            }

            //$order_total = $this->Orders->find()->hydrate(false)->toArray();
            //$last_count = str_pad(count($order_total) + 1, 3, '0', STR_PAD_LEFT);
            $requestId = $this->request->getData('request_id');
            if(isset($requestId) && !empty($requestId) && $this->Auth->user('user_role_id') == 1){
                // Admin Can Insert Manually RequestId
            } else {
                $ordertotal = (isset($departmentDetail['last_order_count'])) ? $departmentDetail['last_order_count'] : 0;
                $last_count = str_pad($ordertotal + 1, 3, '0', STR_PAD_LEFT);
                $requestId = $departmentDetail['successor_flag'] . '-' . $last_count;

            }

            /** Check For Duplicate Request  */
            if($requestId && !empty($departmentDetail)){
                $requestId = $this->checkRequestId($departmentDetail, $requestId);
            }
            


            // if (isset($dp_id)) {
            //     $department = $this->Departments->get($dp_id, [
            //         'contain' => []
            //     ]);
            //     $department = $this->Departments->patchEntity($department, $this->request->getData());
            //     $department->last_order_count = $last_count;
            //     $department->modified_by = $userid;
            //     $last_deartment = $this->Departments->save($department);
            //     if (!empty($last_deartment->id)) {
            //         //$this->department_history($last_deartment->id);
            //     }
            // }

            $order->request_id = $requestId;
            if (!empty($this->request->getData('stakeholder_users'))) {
                $stakeusers = json_encode($this->request->getData('stakeholder_users'));
                $order->stakeholder_users = $stakeusers;
            }
            if (count($this->request->data['stakeholderss']) > 0 && !empty($this->request->data['stakeholderss'])) {
                $order->stakeholders = implode(",", array_filter($this->request->data['stakeholderss']));
            }

            if (!empty($this->request->data['save_progress'])) {
                $order->status = "draft_order";
            } else {
                /* if(!empty($current_user['approver_manager']))
                  {
                  $order->status = "pending_manager_approvel";
                  }
                  else
                  {
                  $order->status = "pending_wafer_service_approvel";
                  } */
                $order->status = "pending_wafer_service_approval";
            }
            /** chahat - commented for live start */
        /*    if(in_array($this->request->getData('site_id'), $japan_id)){
            $order_created_date = date("Y-m-d");
        //    print_r($current_order); die();
        $current_order = $this->Orders->find('all')->where(['Orders.site_id IN' => $japan_id,  'Orders.created LIKE' => '%'.trim($order_created_date).'%'])->order(['created' => 'desc'])->hydrate(false)->first();
    //    print_r($current_order); die();
            if(empty($current_order))
            {
                $timestamp = strtotime($order_created_date);
                $new_date = date("d/m/Y", $timestamp);
                $order->current_orders = $new_date . "-1";
            }
            else
            {
                $sequence = explode('-',$current_order['current_orders']);
                $last_count = $sequence[1] +1 ;
                $timestamp = strtotime($order_created_date);
                $new_date = date("d/m/Y", $timestamp);
                $order->current_orders = $new_date . "-" .$last_count;
               // print_r($order->current_orders);
              //  die();
            }
        } */
        /** commented for live end */
        //    print_r($current_order); die();
            $order->user_session_id = $created_by;
            $last_order = $this->Orders->save($order);

            if (!empty($last_order->id)) {
                $this->loadModel('OrderLotDetails');
                $this->loadModel('WaferDetails');
                $this->loadModel('OrderDetails');
                $orderid = $last_order->id;
                //$lot_count = count($this->request->getData('wafer1'));
                $lot_count = $lot_counts;
                if ($lot_count > 0) {
                    for ($i = 1; $i <= $lot_count; $i++) {

                        $order_lot_detail = $this->OrderLotDetails->newEntity();
                        $order_lot_detail_add = $this->OrderLotDetails->patchEntity($order_lot_detail, $this->request->getData());
                        $order_lot_detail_add->order_id = $orderid;
                        $order_lot_detail_add->lot_id = "Lot-" . $i;
                        $order_lot_detail_add->updated = 1;
                        for ($j = 1; $j <= 25; $j++) {
                            if (isset($this->request->data['enabledslots' . $j])) {
                                $slotenabled = $this->request->data['enabledslots' . $j];
                                $slotenabled_value = isset($slotenabled[$i]) ? 1 : 0;
                                $column = "es" . $j;
                                $order_lot_detail_add->$column = $slotenabled_value;
                            }
                        }
                        $order_detail = $this->OrderLotDetails->save($order_lot_detail_add);

                        $order_detail_id = $order_detail->id;
                        if (!empty($order_detail_id)) {
                            $wafer_detail = $this->WaferDetails->newEntity();
                            $wafer_detail_add = $this->WaferDetails->patchEntity($wafer_detail, $this->request->getData());
                            $wafer_detail_add->order_id = $orderid;
                            $wafer_detail_add->order_lot_details_id = $order_detail_id;
                            for ($j = 1; $j <= 25; $j++) {
                                $data = $this->request->getData('wafer' . $j);

                                $wafer_value = isset($data[$i - 1]) ? $data[$i - 1] : "";
                                $col = "w" . $j;
                                $wafer_detail_add->$col = $wafer_value;
                            }
                            $wafer_details = $this->WaferDetails->save($wafer_detail_add);
                        }

                        $lot_recipe_count = count($this->request->getData('recipe' . $i));
                        if ($lot_recipe_count > 0) {
                            $recipe_start = 0;

                            for ($k = 1; $k <= $lot_recipe_count; $k++) {
                                $recipe_id = $this->request->getData('recipe' . $i);
                                $recipe_site_id = $this->request->getData('site' . $i);
                                $toolcost = $this->request->getData('tool_cost' . $i);

                                $note_id = $this->request->getData('note' . $i);
                                $order_detail = $this->OrderDetails->newEntity();
                                $order_detail_add = $this->OrderDetails->patchEntity($order_detail, $this->request->getData());
                                $order_detail_add->order_lot_details_id = $order_detail_id;
                                $order_detail_add->order_id = $orderid;
                                if (!empty($toolcost[$recipe_start])) {
                                    $order_detail_add->tool_cost = $toolcost[$recipe_start];
                                } else {
                                    $order_detail_add->tool_cost = 0;
                                    /*
                                     * This code for condition if tool cost  accidentally updated 0
                                      if (($recipe_id[$recipe_start] != 0) && !empty($recipe_id[$recipe_start])) {
                                      $recipe = $this->Recipes->get($recipe_id[$recipe_start]);
                                      if (!empty($recipe->tool_id)) {
                                      //$tool = $this->Tools->get($recipe->tool_id);
                                      $order_detail_add->tool_cost = $this->getRecipeCostWithDependent($recipe->id); //$tool->cost;
                                      } else {
                                      $order_detail_add->tool_cost = 0;
                                      }
                                      } else {
                                      $order_detail_add->tool_cost = 0;
                                      }
                                     *
                                     */
                                }
                                // Add
                                //Work Here Nitesh
                                if (empty($recipe_id[$recipe_start]) && !empty($note_id[$recipe_start])) {

                                    $Recipes = $this->Recipes->newEntity();
                                    $Recipes->recipe_name = '';
                                    $Recipes->business_unit_id = $this->Auth->user("business_unit");
                                    $Recipes->department_id = $this->Auth->user("department");
                                    $Recipes->status = 3;
                                    if($show_wafer_type){
                                        $Recipes->recipe_type = 2;
                                    }else{
                                        $Recipes->recipe_type = 0;
                                    }
                                    $Recipes->site_id = $selectedSites;
                                    //$Recipes->recipe_note = $this->request->data("userNote");
                                    $Recipes->recipe_process_type = (isset($this->request->data['process_parameter'])) ? $this->request->data['process_parameter'] : 0;
                                    $Recipes->created_by = $this->Auth->user("id");
                                    $Recipes->created = date("Y-m-d H:i:s");
                                    $this->Recipes->save($Recipes);
                                    $receipe_id = $Recipes->id;
                                    $recipeSiteid = $Recipes->site_id;
                                    $modelArray = array('RecipeParameters', 'RecipeParameterValues', 'RecipeDependentIds');
                                    $historyData = $this->History->fetchHistoryData('Recipes', $receipe_id, 'id', $modelArray);
                                    if ($historyData) {
                                        $this->History->saveHistoryDatas($receipe_id, $historyData, 'RecipeHistory', 'recipe_id', 'recipe_parameters', 'recipe_parameter_values', 'recipe_dependent_ids', 'RecipeParameterHistory', 'RecipeParameterValueHistory', 'RecipeDependentIdHistory');
                                    }
                                    // if($receipe_id){
                                    //     $result['receipe_name'] = '';
                                    //     $result['id'] = $receipe_id;
                                    //     $result['userNote'] = $this->request->data("userNote");
                                    //     echo json_encode($result);
                                    // }
                                } else {
                                    $receipe_id = $recipe_id[$recipe_start];
                                    $recipeSiteid = $recipe_site_id[$recipe_start];
                                }

                                //BOC multi site 
                                $order_detail_add->order_site_id = null;
                                $order_detail_add->order_site_status = null;
                                if(strpos($receipe_id, 'transport_site') !== false){
                                    $transport_site_id = explode("_",$receipe_id);
                                    $receipe_id = 0;
                                    $order_detail_add->order_recipe_type = 1;
                                    $transport_order_site_status = isset($this->request->data['transport_order_site_status']) ? $this->request->getData('transport_order_site_status')  : array() ;
                                    
                                    if(array_key_exists($transport_site_id[2],$transport_order_site_status)){
                                        
                                        $order_detail_add->order_site_status = 1;

                                    }
                                    $order_detail_add->order_site_id = $transport_site_id[2];
                                }
                                //EOC multi site 

                                $order_detail_add->recipe_id = $receipe_id;
                                
                                //$order_detail_add->recipe_site_id = $recipeSiteid;
                                $order_detail_add->note = $note_id[$recipe_start];
                                for ($s = 1; $s <= 25; $s++) {
                                    $slot = "slot" . $s;
                                    $slot_value = "s" . $s;
                                    $slot_array = $this->request->getData($slot);

                                    if (!empty($slot_array) && !empty($slot_array[$i]) && !empty($slot_array[$i][$k])) {
                                        $order_detail_add->$slot_value = 1;
                                    } else {
                                        $order_detail_add->$slot_value = 0;
                                    }
                                }
                                $order_detail_save = $this->OrderDetails->save($order_detail_add);
                                $this->saveDependentRecipes($order_detail_save->id);
                                $recipe_start++;
                            }
                        }
                    }
//                    $this->orderProcessingCompleteDate($last_order->id);
                    $this->updateWaferProcessingCost($last_order->id);
                    $modelArray = array('OrderLotDetails', 'WaferDetails', 'OrderDetails', 'RequiredDocuments', 'OrderNotes');
                    $historyData = $this->History->fetchHistoryData('Orders', $last_order->id, 'id', $modelArray);
                    if ($historyData) {
                        $this->History->saveHistoryData($last_order->id, $historyData, 'OrderHistory', 'order_id', 'order_lot_details', 'wafer_details', 'order_details', 'OrderLotDetailHistory', 'WaferDetailHistory', 'OrderDetailHistory', 'order_lot_details_id', 'required_documents', 'RequiredDocumentHistory', 'order_notes', 'OrderNoteHistory');
                    }
                }
                /*                                                                                         * ** GET EMAILS LIST FOR ORDER CONVERSATIONS *** */
                if ($last_order->status == 'pending_wafer_service_approval') {
                    $site_url = Configure::read('site_url');
                    $this->loadModel('Users');
                    $this->loadModel('Notifications');
                    $userdetails = $this->Users->get($userid);
                    $confirm_url = Router::url(['controller' => 'orders', 'action' => 'edit'], TRUE) . '/' . $last_order->id;
                    /*
                      if (!empty($userdetails->approver_manager)) {
                      $approver_email = $this->Users->get($userdetails->approver_manager);
                      if (filter_var($approver_email->email, FILTER_VALIDATE_EMAIL) && !empty($approver_email->email)) {
                      $this->printOrder($last_order->id);
                      $filePath = WWW_ROOT . "img/uploads/print_order/order" . $last_order->id . ".pdf";
                      if(file_exists($filePath)){
                      $attachement = $filePath;
                      }else{
                      $attachement = "";
                      }
                      $this->newOrderEmail($last_order->id, $approver_email->email,$attachement);
                      }
                      }
                      else
                      {

                      }
                     */
                    $select_buid = ($current_user['business_unit']) ? $current_user['business_unit'] : 1;
                    $mails = array();
                    if ($last_order->engineer_in_charge) {
                        //if ($last_order->engineer_in_charge != $current_user['id']) {
                            $engg_email = $this->Users->find()->select('email')->where(['id' => $last_order->engineer_in_charge, 'status' => 0])->hydrate(false)->toArray();
                            if(!empty($engg_email))
                            {
                                $mails[] = $engg_email[0]['email'];
                            }
                        //}
                        //$useremail = $this->Users->find()->select('email')->where(['id !=' => $current_user['id'], 'status' => 0, 'business_unit' => $select_buid, 'user_role_id IN' => [1]])->hydrate(false)->toArray(); //ucomment for live user role query
                        $useremail = $this->Roleusers->find()->select(['email' => 'Users.email'])->contain(['Users'])->where(['Users.status'=>0,'Users.business_unit' => $select_buid,'role_id IN' => [1]])->hydrate(false)->toArray();  //user role query changes

                    } else {
                        //$useremail[]['email'] = Configure::read('email.from_email');
                        //$mails[] = Configure::read('email.from_email');
                        //$useremail = $this->Users->find()->select('email')->where(['id !=' => $current_user['id'], 'status' => 0, 'business_unit' => $select_buid, 'user_role_id IN' => [1]])->hydrate(false)->toArray(); //ucomment for live user role query
                        $useremail = $this->Roleusers->find()->select(['email' => 'Users.email'])->contain(['Users'])->where(['Users.status'=>0,'Users.business_unit' => $select_buid,'role_id IN' => [1]])->hydrate(false)->toArray();  //user role query changes
                    }
                    
                    if($last_order->department){
                        //$engineermails = $this->Users->find()->select('email')->where(['id !=' => $current_user['id'], 'status' => 0, 'department' => $last_order->department, 'user_role_id IN' => [2]])->hydrate(false)->toArray(); //ucomment for live user role query
                        $engineermails = $this->Roleusers->find()->select(['email' => 'Users.email'])->contain(['Users'])->where(['Users.status'=>0,'Users.department' => $last_order->department,'role_id IN' => [2]])->hydrate(false)->toArray();  //user role query changes
                        if($engineermails){
                            if($engineermails){
                                foreach($engineermails as $engineermail){
                                    array_push($useremail,$engineermail);
                                }
                            }
                        }
                        
                    }
                    
                    //$useremail = $this->Users->find()->select('email')->where(['id !='=> $current_user['id'],'status'=> 0,'business_unit' => $select_buid,'user_role_id IN' => [1,2]])->hydrate(false)->toArray();
                    if (!empty($useremail)) {
                        $useremail = array_column($useremail, 'email');
                    }
                    if (!empty($useremail)) {
                        foreach ($useremail as $arrs) {
                            if (filter_var($arrs, FILTER_VALIDATE_EMAIL)) {
                                $mails[] = $arrs;
                            }
                        }
                    }
                    if (!empty($mails)) {
                        $mails = array_unique($mails);
                        $this->printOrder($last_order->id);
                        $filePath = WWW_ROOT . "img/uploads/print_order/order" . $last_order->id . ".pdf";
                        if (file_exists($filePath)) {
                            $attachement = $filePath;
                        } else {
                            $attachement = "";
                        }
                        $this->newOrderEmail($last_order->id, $mails, $attachement);
                    }
                    
                    $emails_arr = array();
                    
                    if(in_array($last_order->order_type, $billback_order_type)){
                        if (!empty($last_order->created_by)) {
                            $user = $this->Users->get($last_order->created_by);
                            if (!empty($user->approver_manager)) {
                                $approveremail = $this->Users->get($user->approver_manager);
                                $emails_arr[] = $approveremail->email;
                            }
                        }
                        $approvalEmailBillbacks = Configure::read('email.approval_email_billback');
                        if(!empty($approvalEmailBillbacks)){
                            foreach($approvalEmailBillbacks as $approvalEmailBillback){
                                $emails_arr[] = $approvalEmailBillback;
                            }
                        }
                        //$emails_arr[] = Configure::read('email.approval_email_billback');
                    }

                    $billbackmails = [];
                    if(!empty($emails_arr)){
                        foreach ($emails_arr as $arrs) {
                            if (filter_var($arrs, FILTER_VALIDATE_EMAIL)) {
                                $billbackmails[] = $arrs;
                            }
                        }
                        $billbackmails = array_unique($billbackmails);
                        //$this->printOrder($last_order->id);
                        //$filePath = WWW_ROOT . "img/uploads/print_order/order" . $last_order->id . ".pdf";
//                        if (file_exists($filePath)) {
//                            $attachement = $filePath;
//                        } else {
//                            $attachement = "";
//                        }
                        $attachement = "";
                        $billback = "yes";
                        //$this->newOrderEmail($last_order->id, $billbackmails, $attachement,$billback);
                    }
                    
                    /*                                                                                             * * Notification Added ** */
                    $notifications = $this->Notifications->newEntity();
                    $notifications_add = $this->Notifications->patchEntity($notifications, $this->request->getData());
                    $notifications_add->action = "new_order";
                    $notifications_add->order_id = $last_order->id;
                    $notifications_add->created_by = $userid;
                    $this->Notifications->save($notifications_add);
                    /*                                                                                             * * Notification Added ** */
                }
                /*                                                                                         * *** GET EMAILS LIST FOR ORDER CONVERSATIONS **** */
                $this->Flash->success(__('The order has been saved.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The order could not be saved. Please, try again.'));
        }
        $this->loadModel('ProcessType');
        $this->loadModel('ProcessParameters');
        $this->loadModel('RecipeParameters');
        // $processTypes = $this->ProcessType->find('all')->contain(['ProcessParameters', 'ProcessParameters.ProcessParameterValues'])->where(['status' => 0,'organization' => $current_user['business_unit']])->order(['process_type'])->hydrate(false)->toArray();
        // $processTypes = $this->ProcessType->find('all')->contain(['ProcessParameters', 'ProcessParameters.ProcessParameterValues'])->where(['status' => 0])->order(['process_type'])->hydrate(false)->toArray();
        $processTypes = $this->ProcessType->find('all')->contain(['ProcessParameters' => function($q) {
                        return $q->order(['id' => 'asc']);
                    }, 'ProcessParameters.ProcessParameterValues' => function($q) {
                        return $q->where(['ProcessParameterValues.status IN' => [0,3]]);
                    }])->where(['ProcessType.status' => 0])->order(['process_type'])->hydrate(false)->toArray();
                $recipeOptionList = '';
                if (!empty($processTypes)) {
                    foreach ($processTypes as $k => $processType) {
                    //    $resulthexid = $this->RecipeParameters->find('list', ['keyField' => 'toolid', 'valueField' => 'hexid'])->select(['toolid' => 'Tools.id', 'hexid' => 'Tools.hex_id'])->where(['RecipeParameters.process_type_id' => $processType['id'], 'Recipes.status' => 0, 'Tools.status' => 0])->contain(['Recipes.Tools'])->group(['hexid'])->hydrate(false)->toArray();

                        //$resulthexid = $this->Recipes->find('list', ['keyField' => 'toolid', 'valueField' => 'hexid'])->select(['toolid' => 'Tools.id', 'hexid' => 'Tools.hex_id'])->where(['Recipes.recipe_process_type' => $processType['id'], 'Recipes.status' => 0, 'Tools.status' => 0,'Recipes.site_id NOT IN' => $japanids])->contain(['Tools'])->group(['toolid'])->order(['hexid'])->hydrate(false)->toArray();
                        $resulthexid = $this->Recipes->find('list', ['keyField' => 'toolid', 'valueField' => 'hexid'])->select(['toolid' => 'Tools.id', 'hexid' => 'Tools.hex_id'])->where(['Recipes.recipe_process_type' => $processType['id'], 'Recipes.status' => 0, 'Tools.status' => 0])->contain(['Tools'])->group(['toolid'])->order(['hexid'])->hydrate(false)->toArray();
                    //    $resulttoolname = $this->RecipeParameters->find('list', ['keyField' => 'toolid', 'valueField' => 'tool_name'])->select(['toolid' => 'Tools.id', 'tool_name' => 'Tools.tool_name'])->where(['RecipeParameters.process_type_id' => $processType['id'], 'Recipes.status' => 0, 'Tools.status' => 0])->contain(['Recipes.Tools'])->group(['tool_name'])->hydrate(false)->toArray();
                        $resulttoolname = $this->Recipes->find('list', ['keyField' => 'toolid', 'valueField' => 'tool_name'])->select(['toolid' => 'Tools.id', 'tool_name' => 'Tools.tool_name'])->where(['Recipes.recipe_process_type' => $processType['id'], 'Recipes.status' => 0, 'Tools.status' => 0,'Recipes.site_id IN' => $japanids])->contain(['Tools'])->group(['toolid'])->order(['tool_name'])->hydrate(false)->toArray();
                        $recipesLogicalRecipes = $this->Recipes->find('list', ['keyField' => 'id', 'valueField' => 'recipeid'])->select(['recipeid' => 'id', 'recipeid' => 'recipeid'])->where(['recipe_process_type' => $processType['id'], 'Recipes.status' => 0,'Recipes.site_id IN' => $japanids])->hydrate(false)->toArray();
                    //    print_r($resulttoolname); die();
                        //pr($result);
                        //$resulthexid = $this->Recipes->find('list', ['keyField' => 'toolid', 'valueField' => 'hexid'])->select(['toolid' => 'Tools.id','hexid' => 'Tools.hex_id'])->where(['Recipes.recipe_process_type' => $processType['id'], 'Recipes.status' => 0, 'Tools.status' => 0])->group(['hexid'])->contain(['Tools'])->hydrate(false)->toArray();
                        //pr($resulthexid);
                        $processTypes[$k]['resulthexid'] = $resulthexid;
                        $processTypes[$k]['resulttoolname'] = $resulttoolname;
                        $processTypes[$k]['recipesLogicalRecipes'] = $recipesLogicalRecipes;
                    }


                    //$result = $this->RecipeParameters->find()->select(['RecipeParameters.recipe_id'])->where(['RecipeParameters.process_type_id' => $processTypes[0]['id'], 'Recipes.status' => 0])->contain(['Recipes'])->hydrate(false)->toArray();
                    $result = $this->Recipes->find()->select(['recipe_id' => 'id'])->where(['recipe_process_type' => $processTypes[0]['id'], 'status' => 0])->hydrate(false)->toArray();
                    //pr($this->RecipeParameters->find()->where(['RecipeParameters.process_type_id' => $processTypes[0]['id'],'recipe_type' => 0, 'Recipes.status' => 0])->contain(['Recipes'])->hydrate(false)->toArray());
                    //pr($result);
                    if (!empty($result)) {
                        foreach ($result as $value) {
                            $recipeArray[] = $value['recipe_id'];
                        }
                        $recipeOptionList = $this->getRecipeHtmlList($recipeArray);
                    }
                }
//                $users = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
//                                return $row['first_name'] . ' ' . $row['last_name'];
//                            }])->where(['status' => 0, 'user_role_id' => 2])->order(['Users.first_name' => 'asc'])->hydrate(false)->toArray(); //ucomment for live user role query
                            //}])->where(['business_unit' => $current_user['business_unit'], 'status' => 0, 'user_role_id' => 2])->hydrate(false)->toArray();
                $users = $this->Roleusers->find('list', ['keyField' => 'user_id', 'valueField' => function($row) {
                        return $row['user']['first_name'] . ' ' . $row['user']['last_name'];
                    }])->where(['Users.status' => 0, 'role_id' => 2])->contain(['Users'])->order(['Users.first_name' => 'asc'])->hydrate(false)->toArray(); //user role query changes
                /* $stakeholders = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                  return $row['first_name'] . ' ' . $row['last_name'];
                  }])->where(['id !=' => $current_user['id'], 'status' => 0,'business_unit' => $current_user['business_unit']])->hydrate(false)->toArray(); */
                $stakeholders = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                                return $row['first_name'] . ' ' . $row['last_name'];
                            }])->where(['id !=' => $current_user['id'], 'status' => 0])->hydrate(false)->toArray();

                $this->loadModel('RecipeGroups');
                $this->loadModel('ProcessFlows');
                //$recipeGroups = $this->paginate($this->RecipeGroups);
                $RecipeGroup = array();
                $wafer_type_id = '';
                if ($id) {
                    if ($module == "processflow"){
                           
                        $this->loadModel('ProcessFlowDetails');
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
                        $img = $processFlowdetails->image;
                        $processFlowDetailsArray = $processFlowdetails->process_flow_details;
                        foreach ($processFlowDetailsArray as $k => $processFlowDetailArray) {
                            //pr($processFlowDetailArray);
                            //  exit();
                            $RecipeGroup[$k]['id'] = $processFlowDetailArray['id'];
                            $RecipeGroup[$k]['recipe_id'] = $processFlowDetailArray['recipe_id'];
                            $RecipeGroup[$k]['recipe_type'] = $processFlowDetailArray['recipe']['recipe_type'];
                            $RecipeGroup[$k]['tool_id'] = $processFlowDetailArray['tool_id'];
                            $RecipeGroup[$k]['name'] = $processFlowDetailArray['recipe']['recipe_name'];
                            $RecipeGroup[$k]['hex_id'] = $processFlowDetailArray['tool']['hex_id'];
                            $RecipeGroup[$k]['tool_name'] = $processFlowDetailArray['tool']['tool_name'];
                            //$tools = $this->Recipes->find()->select(['toolId' => 'DISTINCT Tools.id','toolCost' => 'Tools.cost'])->contain(['tools'])->where(['Recipes.tool_id' => $allRecipeGroup['tool_id'],'Recipes.id' => $allRecipeGroup['recipe_id']])->hydrate(false)->toArray();
                            $RecipeGroup[$k]['tool_cost'] = $processFlowDetailArray['tool_cost'];
                        }
                       // pr($RecipeGroup);
                      //  exit();                            
                    }else{
                        $this->loadModel('RecipeGroupRelations');
                        $allRecipeGroups = $this->RecipeGroupRelations->find()->select(['id' => 'RecipeGroupRelations.id', 'recipe_id' => 'Recipes.id', 'tool_id' => 'Recipes.tool_id', 'name' => 'Recipes.recipe_name', 'cost' => 'RecipeGroupRelations.cost', 'recipe_type' => 'Recipes.recipe_type'])->contain(['recipes' => function($q) {
                                        return $q->select(['hex_id' => 'Tools.hex_id'])->contain(['Tools']);
                                    }, 'recipeGroups'])->where(['RecipeGroupRelations.recipe_group_id' => $id])->order(['id' => 'ASC'])->hydrate(false)->toArray();

                        //pr($allRecipeGroups);
                        $wafer_type_id = $this->RecipeGroups->find()->select(['wafer_type_id' => 'RecipeGroups.wafer_type_id'])->where(['id' => $id])->hydrate(false)->first();

                        $wafer_type_id = $wafer_type_id['wafer_type_id'];

                        foreach ($allRecipeGroups as $k => $allRecipeGroup) {
                            $RecipeGroup[$k]['id'] = $allRecipeGroup['id'];
                            $RecipeGroup[$k]['recipe_id'] = $allRecipeGroup['recipe_id'];
                            $RecipeGroup[$k]['recipe_type'] = $allRecipeGroup['recipe_type'];
                            $RecipeGroup[$k]['tool_id'] = $allRecipeGroup['tool_id'];
                            $RecipeGroup[$k]['name'] = $allRecipeGroup['name'];
                            $RecipeGroup[$k]['hex_id'] = $allRecipeGroup['hex_id'];
                            //$tools = $this->Recipes->find()->select(['toolId' => 'DISTINCT Tools.id','toolCost' => 'Tools.cost'])->contain(['tools'])->where(['Recipes.tool_id' => $allRecipeGroup['tool_id'],'Recipes.id' => $allRecipeGroup['recipe_id']])->hydrate(false)->toArray();
                            $RecipeGroup[$k]['tool_cost'] = $allRecipeGroup['cost'];
                        }
                    }
                    
                    //pr($RecipeGroup);
                } else {
                    //$allRecipeGroups = $this->RecipeGroups->find('all')->contain(['RecipeGroupRelations'])->hydrate(false)->toArray();
                }
            $allSites = $this->Sites->find()->select(['site_id' => 'id','site_name','currency_symbol'])->where(['status' => 0])->hydrate(false)->toArray();
            $site_url = Configure::read('site_url');
            $orderidmergeview = '';
            $orderfor = $this->userOrderFor();
            $confidential = Configure::read('confidential_level');
            $condition['status !='] = 'cancelled_order';
            if ($current_user['user_role_id'] == 3) { 
                $condition['created_by'] = $current_user['id'];
            }
            //$allOrder = $this->Orders->find('all')->select(['request_id'=>'request_id'])->hydrate(false)->toArray();
            $allOrder = $this->Orders->find('list', ['valueField' => 'request_id'])->where($condition)->order(['Orders.request_id' => 'asc'])->toArray();
            //pr($allOrder);
            //$allOrder = $this->Orders->find('list',['valueField' => 'request_id','conditions' => ['id !=' => '10']])->toArray();
            if (empty($allOrder)) {
                $allOrder = '';
            }
            //$this->set(compact('project_code_required','japan_id','selectedSitesUser','japanids','allSites','userEmployeeId','selectedSites','show_wafer_type','address', 'id', 'site_url', 'resulthexid', 'orderidmergeview', 'RecipeGroup', 'confidential', 'orderfor', 'order', 'users', 'processTypes', 'recipeOptionList', 'stakeholders', 'wafer_type_id', "projectCode", "bu_unit"));
            $loggedInUserPhone = $this->Auth->user('phone');
            $this->set(compact('project_code_required','japan_id','selectedSitesUser','japanids','allSites','userEmployeeId','selectedSites','show_wafer_type','address', 'id', 'site_url', 'resulthexid', 'orderidmergeview', 'RecipeGroup', 'confidential', 'orderfor', 'order', 'users', 'processTypes', 'recipeOptionList', 'stakeholders', 'wafer_type_id', "projectCode", "bu_unit",'img','approver_manager','loggedInUserPhone','userdept_code','allOrder'));

            $this->set('_serialize', ['order']);
    }

    public function uploadRecipeCsv($lotCount = null, $page = null, $checked = null, $type, $existingrecipes = null) {
        $current_user = $this->Auth->user();
        $userid = $current_user['id'];
        $this->loadModel('Recipes');
        $csv = $this->request->data();
        $k = 1;
        $allRecipes = [];
        $res = [];
        $html = '';
        if ($existingrecipes) {
            $j = $existingrecipes;
        } else {
            $j = 1;
        }

        $checkvalue = array();
        $checkvaluecount = 0;
        if ($checked != "empty") {
            $checkvalue = explode(",", $checked);
            //$checkvalue = array_values($checkvalue);
            $checkvaluecount = count($checkvalue);
        }
        $status = "success";
        $site_url = Configure::read('site_url');
        ini_set('memory_limit', '5021M');
        if ($type == 'html') {
            $document_file = $this->request->data['file'];
            $docname = $document_file['name'];
            $docname = preg_replace('/[^a-zA-Z0-9-_\.]/','',$docname);
            $ext = strtolower(pathinfo($docname, PATHINFO_EXTENSION));
            if (!empty($docname)) {
                if ($document_file['error'] == 0) {
                    if (!file_exists(WWW_ROOT . 'img/uploads/orders/recipehtml')) {
                        mkdir(WWW_ROOT . 'img/uploads/orders/recipehtml', 0755, true);
                    }
                    if (move_uploaded_file($document_file['tmp_name'], WWW_ROOT . 'img/uploads/orders/recipehtml/' . $userid . "_" . time() . "_" . $docname)) {
                        $file_path = WWW_ROOT . 'img/uploads/orders/recipehtml/' . $userid . "_" . time() . "_" . $docname;
                        $data = file_get_contents($file_path);

                        $extract_th = "#<th.*>(.+)</th#Ui";
                        $extract_tr = "/<tr>(.*)<\\/tr>/isU";
                        $extract_td = "/<td.*>(.*)<\\/td>/Ui";

                        preg_match_all($extract_tr, $data, $match_tr, PREG_SET_ORDER);
                        for ($i = 4; $i < count($match_tr); $i++) {

                            for ($td = 1; $td < count($match_tr[$i]); $td++) {
                                //pr($match_tr[$i][$td]);
                                $str = preg_replace("/(\/[^>]*>)([^<]*)(<)/", "\\1\\3", $match_tr[$i][$td]);
                                $str = preg_replace("/[\r\n]*/", "", $match_tr[$i][$td]);
                                $str = str_replace(array("\r", "\n"), "", $match_tr[$i][$td]);
                                preg_match_all($extract_td, $str, $match_td);
                                if (count($match_td['1']) > 180) {
                                    if (isset($match_td['1']['11'])) {
                                        $logicalRecipeId = strip_tags($match_td['1']['11']);
                                        $logicalRecipeId = trim($logicalRecipeId);
                                        if ($logicalRecipeId != "") {
                                            $recipe = $this->Recipes->find()->select(['id' => 'Recipes.id', 'recipe_type' => 'Recipes.recipe_type', 'hex_id' => 'Tools.hex_id','tool_name' => 'Tools.tool_name','site_id' => 'Recipes.site_id', 'toolid' => 'Tools.id', 'recipe_name' => 'Recipes.recipe_name', 'recipid' => 'Recipes.recipeid', 'toolname' => 'Tools.tool_name', 'cost' => 'Tools.cost'])->contain(['Tools'])->where(['recipeid' => $logicalRecipeId])->limit(1)->hydrate(false)->toArray();
                                            if (empty($recipe)) {

                                                $html .='<tr><td class="addRecipes"><span class="drag-icon"></span><i class="fa fa-search addRecipe" aria-hidden="true" title="Add Recipe" ></i>';
                                                $html .='<img src="' . $site_url . 'icon-dolor.png" width="" class="boxtext recipeiconn" title="Add Recipe Suggestion">';

                                                $html .= '<input type="hidden" name="recipe' . $lotCount . '[]" class="recipe-input-box" value=""/>';
                                                $html .= '<input type="hidden" name="site' . $lotCount . '[]" class="site-input-box" value="0"/>';
                                                $html .= '</td>';
                                                $html .= '<td><div class="showDependentClass"></div><div class="SuggestNote">' . $logicalRecipeId . '</div><input type="hidden" name="note' . $lotCount . '[]" autocomplete="off" class="note-input-box" value=' . $logicalRecipeId . '></td>';
                                                for ($ic = 1; $ic <= 25; $ic++) {
                                                    if (!empty($checkvalue)) {
                                                        if (in_array($ic, $checkvalue)) {
                                                            $checked = "disabled";
                                                        } else {
                                                            $checked = "checked";
                                                        }
                                                    } else {
                                                        $checked = "checked";
                                                    }
                                                    $html .= '<td><label class="custom-check"><input class="slotCheckbox" type="checkbox" name="slot' . $ic . '[' . $lotCount . '][' . $j . ']" ' . $checked . '/><span></span></label></td>';
                                                }
                                                $recipe_cost = "0";

                                                $html .= '<td class="cost-block"><input type="text" class="tool-cost" name="tool_cost' . $lotCount . '[]" value=' . $recipe_cost . ' size="1"/></td>';

                                                $html .= '<td class="tool_hex_id"></td>';
                                                $html .= '<td class="tool_name"></td>';
                                                if ($page == 'edit') {
                                                    $html .= '<td id="tool-cost-total" class="tool-cost-total">0</td>';
                                                    $html .= '<td class="logicalRecipe"></td>';
                                                }
                                                $html .= '<td class="actions">';
                                                $html .= '<a href="javascript:void(0)"><i class="fa fa-check checkUncheckRow" aria-hidden="true" title="Check Uncheck All"></i></a>&nbsp';
                                                $html .= '<a href="javascript:void(0)"><i class="fa fa-plus addLotRow" aria-hidden="true" title="Add"></i></a>&nbsp';
                                                $html .= '<a href="javascript:void(0)"><i class="fa fa-copy copyLotRow" aria-hidden="true" title="Copy"></i></a>&nbsp';
                                                $html .= '<a href="javascript:void(0)"><i class="fa fa-remove removeLotRow" aria-hidden="true" title="Remove"></i></a></td>';

                                                $html .= '</tr>';

                                                $j++;
                                            } else {

                                                if ($logicalRecipeId != "DISPOSOL.1") {
                                                    $recipe_type = '';
                                                    $flag = '';
                                                    if ($recipe[0]['recipe_type'] != '') {
                                                        if ($recipe[0]['recipe_type'] == 0) {
                                                            $recipe_type = "Feol Recipe";
                                                            $flag = "F";
                                                        } elseif ($recipe[0]['recipe_type'] == 1) {
                                                            $recipe_type = "Beol Recipe";
                                                            $flag = "B";
                                                        } elseif ($recipe[0]['recipe_type'] == 2) {
                                                            $recipe_type = "Feol & Beol Recipe";
                                                            $flag = "F/B";
                                                        }
                                                    }

                                                    $recipe_type_html = '';
                                                    if ($recipe_type != '' && $flag != '') {
                                                        $recipe_type_html .= '<div class="recipe-help-tip ' . $k . '"><span>' . $flag . '</span><p>' . $recipe_type . '</p></div>';
                                                    }

                                                    $html .='<tr><td class="addRecipes"><span class="drag-icon"></span><i class="fa fa-search addRecipe" aria-hidden="true" title="Add Recipe" ></i>';
                                                    $html .='<img src="' . $site_url . 'icon-dolor.png" width="" class="boxtext recipeiconn" title="Add Recipe Suggestion">';

                                                    $html .= '<div class="SuggestNote"></div>';
                                                    $html .= '<input type="hidden" name="recipe' . $lotCount . '[]" class="recipe-input-box" value=' . $recipe[0]["id"] . '/>';
                                                    $html .= '<input type="hidden" name="site' . $lotCount . '[]" class="site-input-box" value="site'.$recipe[0]["site_id"].'"/>';
                                                    $html .= '</td>';
                                                    $html .= '<td>' . $recipe_type_html . '<div class="showDependentClass">' . $recipe[0]['recipe_name'] . '</div><input type="hidden" name="note' . $lotCount . '[]" autocomplete="off" class="note-input-box" value="0"/></td>';

                                                    for ($ic = 1; $ic <= 25; $ic++) {
                                                        if (!empty($checkvalue)) {
                                                            if (in_array($ic, $checkvalue)) {
                                                                $checked = "disabled";
                                                            } else {
                                                                $checked = "checked";
                                                            }
                                                        } else {
                                                            $checked = "checked";
                                                        }
                                                        $html .= '<td><label class="custom-check"><input class="slotCheckbox" type="checkbox" name="slot' . $ic . '[' . $lotCount . '][' . $j . ']" ' . $checked . '/><span></span></label></td>';
                                                    }

                                                    $recipe_cost = $recipe[0]['cost'];


                                                    $html .= '<td class="cost-block"><input type="text" class="tool-cost" name="tool_cost' . $lotCount . '[]" value=' . $recipe_cost . ' size="1"/></td>';
                                                    if ($recipe[0]['hex_id']) {
                                                        $html .= '<td class="tool_hex_id">' . $recipe[0]['hex_id'] . '</td>';
                                                    } else {
                                                        $html .= '<td class="tool_hex_id"></td>';
                                                    }
                                                    if ($recipe[0]['tool_name']) {
                                                        $html .= '<td class="tool_name">' . $recipe[0]['tool_name'] . '</td>';
                                                    } else {
                                                        $html .= '<td class="tool_name"></td>';
                                                    }
                                                    if ($page == 'edit') {

                                                        $html .= '<td id="tool-cost-total" class="tool-cost-total">' . ($recipe_cost * (25 - $checkvaluecount)) . '</td>';
                                                        $html .= '<td class="logicalRecipe">' . $recipe[0]['recipid'] . '</td>';
                                                    }

                                                    $html .= '<td class="actions">';
                                                    $html .= '<a href="javascript:void(0)"><i class="fa fa-check checkUncheckRow" aria-hidden="true" title="Check Uncheck All"></i></a>&nbsp';
                                                    $html .= '<a href="javascript:void(0)"><i class="fa fa-plus addLotRow" aria-hidden="true" title="Add"></i></a>&nbsp';
                                                    $html .= '<a href="javascript:void(0)"><i class="fa fa-copy copyLotRow" aria-hidden="true" title="Copy"></i></a>&nbsp';
                                                    $html .= '<a href="javascript:void(0)"><i class="fa fa-remove removeLotRow" aria-hidden="true" title="Remove"></i></a></td>';

                                                    $html .= '</tr>';
                                                    $j++;
                                                }
                                            }
                                        }
                                        $k++;
                                    } else {
                                        $status = "error";
                                    }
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

                if ($k >= $data_index) {
                    if (isset($recipe_data)) {
                        $logicalRecipeId = trim($recipe_data);
                        if ($logicalRecipeId != "") {
                            $recipe = $this->Recipes->find()->select(['id' => 'Recipes.id', 'recipe_type' => 'Recipes.recipe_type','site_id' => 'Recipes.site_id', 'hex_id' => 'Tools.hex_id', 'tool_name' => 'Tools.tool_name','toolid' => 'Tools.id', 'recipe_name' => 'Recipes.recipe_name', 'recipid' => 'Recipes.recipeid', 'toolname' => 'Tools.tool_name', 'cost' => 'Tools.cost'])->contain(['Tools'])->where(['recipeid' => $logicalRecipeId])->limit(1)->hydrate(false)->toArray();
                            //                    pr($recipe);
                            //                    die;
                            if (empty($recipe)) {
                                //$res['line'] = $k;
                                //$res['status'] = 'error';
                                //echo json_encode($res);
                                //exit();
                                $setlanguage = $this->Cookie->read('setLanguage');
                                $setlanguage = (!empty($setlanguage)) ? $setlanguage : "lang_eng";
                                $linkH = new CustomHelper(new \Cake\View\View());
                                $html .='<tr><td class="addRecipes"><span class="drag-icon"></span><i class="fa fa-search addRecipe" aria-hidden="true" title="Add Recipe" ></i>';
                                $html .='<img src="' . $site_url . 'icon-dolor.png" width="" class="boxtext recipeiconn" title="Add Recipe Suggestion">';
                                //$html .='<span id="textbox" class="boxtext" title="Add Recipe Suggestion">'. $linkH->langSettings('ORDER_CREATE_ADD_RECIPE', $setlanguage).'</span>';
                                //$html .= '';
                                $html .= '<input type="hidden" name="recipe' . $lotCount . '[]" class="recipe-input-box" value=""/>';
                                $html .= '<input type="hidden" name="site' . $lotCount . '[]" class="site-input-box" value="0"/>';
                                $html .= '</td>';
                                $html .= '<td><div class="showDependentClass"></div><div class="SuggestNote">' . $logicalRecipeId . '</div><input type="hidden" name="note' . $lotCount . '[]" autocomplete="off" class="note-input-box" value=' . $logicalRecipeId . '></td>';
                                for ($i = 1; $i <= 25; $i++) {
                                    if (!empty($checkvalue)) {
                                        if (in_array($i, $checkvalue)) {
                                            $checked = "disabled";
                                        } else {
                                            $checked = "checked";
                                        }
                                    } else {
                                        $checked = "checked";
                                    }
                                    $html .= '<td><label class="custom-check"><input class="slotCheckbox" type="checkbox" name="slot' . $i . '[' . $lotCount . '][' . $j . ']" ' . $checked . '/><span></span></label></td>';
                                }
                                $recipe_cost = "0";
                                //$recipe_cost = $recipe[0]['cost'];
                                //                        if($data[1] || $data[1] == '0' ){
                                //                            $recipe_cost = $data[1];
                                //                        }else{
                                //                            $recipe_cost = $recipe[0]['cost'];
                                //                        }

                                $html .= '<td class="cost-block"><input type="text" class="tool-cost" name="tool_cost' . $lotCount . '[]" value=' . $recipe_cost . ' size="1"/></td>';

                                $html .= '<td class="tool_hex_id"></td>';
                                $html .= '<td class="tool_name"></td>';
                                if ($page == 'edit') {
                                    $html .= '<td id="tool-cost-total" class="tool-cost-total">0</td>';
                                    $html .= '<td class="logicalRecipe"></td>';
                                }
                                $html .= '<td class="actions">';
                                $html .= '<a href="javascript:void(0)"><i class="fa fa-check checkUncheckRow" aria-hidden="true" title="Check Uncheck All"></i></a>&nbsp';
                                $html .= '<a href="javascript:void(0)"><i class="fa fa-plus addLotRow" aria-hidden="true" title="Add"></i></a>&nbsp';
                                $html .= '<a href="javascript:void(0)"><i class="fa fa-copy copyLotRow" aria-hidden="true" title="Copy"></i></a>&nbsp';
                                $html .= '<a href="javascript:void(0)"><i class="fa fa-remove removeLotRow" aria-hidden="true" title="Remove"></i></a></td>';

                                $html .= '</tr>';
                                $j++;
                            } else {
                                //pr($recipe);
                                //die;
                                //echo $logicalRecipeId.'---'.$k;
                                //$allRecipes[$i]['recipename'] = $recipe[0]['recipe_name'];
                                //$allRecipes[$i]['recipid'] = $recipe[0]['recipid'];
                                //$allRecipes[$i]['toolname'] = $recipe[0]['toolname'];
                                //$allRecipes[$i]['id'] = $recipe[0]['id'];
                                //$allRecipes[$i]['toolid'] = $recipe[0]['toolid'];
                                //$allRecipes[$i]['hex_id'] = $recipe[0]['hex_id'];
                                //$allRecipes[$i]['recipe_type'] = $recipe[0]['recipe_type'];
                                //if($data[1] || $data[1] == '0' ){
                                //     $allRecipes[$i]['cost'] = $data[1];
                                //}else{
                                //    $allRecipes[$i]['cost'] = $recipe[0]['cost'];
                                //}
                                if ($logicalRecipeId != "DISPOSOL.1") {
                                    $recipe_type = '';
                                    $flag = '';
                                    if ($recipe[0]['recipe_type'] != '') {
                                        if ($recipe[0]['recipe_type'] == 0) {
                                            $recipe_type = "Feol Recipe";
                                            $flag = "F";
                                        } elseif ($recipe[0]['recipe_type'] == 1) {
                                            $recipe_type = "Beol Recipe";
                                            $flag = "B";
                                        } elseif ($recipe[0]['recipe_type'] == 2) {
                                            $recipe_type = "Feol & Beol Recipe";
                                            $flag = "F/B";
                                        }
                                    }

                                    $recipe_type_html = '';
                                    if ($recipe_type != '' && $flag != '') {
                                        $recipe_type_html .= '<div class="recipe-help-tip ' . $k . '"><span>' . $flag . '</span><p>' . $recipe_type . '</p></div>';
                                    }
                                    $setlanguage = $this->Cookie->read('setLanguage');
                                    $setlanguage = (!empty($setlanguage)) ? $setlanguage : "lang_eng";
                                    $linkH = new CustomHelper(new \Cake\View\View());
                                    $html .='<tr><td class="addRecipes"><span class="drag-icon"></span><i class="fa fa-search addRecipe" aria-hidden="true" title="Add Recipe" ></i>';
                                    $html .='<img src="' . $site_url . 'icon-dolor.png" width="" class="boxtext recipeiconn" title="Add Recipe Suggestion">';
                                    //$html .='<span id="textbox" class="boxtext" title="Add Recipe Suggestion">'. $linkH->langSettings('ORDER_CREATE_ADD_RECIPE', $setlanguage).'</span>';
                                    //$html .= '<div class="showDependentClass">'. $recipe[0]['recipe_name'] .'</div>';
                                    $html .= '<div class="SuggestNote"></div>';
                                    $html .= '<input type="hidden" name="recipe' . $lotCount . '[]" class="recipe-input-box" value=' . $recipe[0]["id"] . '/>';
                                    $html .= '<input type="hidden" name="site' . $lotCount . '[]" class="site-input-box" value="site'.$recipe[0]["site_id"].'"/>';
                                    $html .= '</td>';
                                    $html .= '<td>' . $recipe_type_html . '<div class="showDependentClass">' . $recipe[0]['recipe_name'] . '</div><input type="hidden" name="note' . $lotCount . '[]" autocomplete="off" class="note-input-box" value="0"/></td>';
                                    for ($i = 1; $i <= 25; $i++) {
                                        if (!empty($checkvalue)) {
                                            if (in_array($i, $checkvalue)) {
                                                $checked = "disabled";
                                            } else {
                                                $checked = "checked";
                                            }
                                        } else {
                                            $checked = "checked";
                                        }
                                        $html .= '<td><label class="custom-check"><input class="slotCheckbox" type="checkbox" name="slot' . $i . '[' . $lotCount . '][' . $j . ']" ' . $checked . '/><span></span></label></td>';
                                    }
                                    //$recipe_cost = "0";
                                    $recipe_cost = $recipe[0]['cost'];
                                    //                        if($data[1] || $data[1] == '0' ){
                                    //                            $recipe_cost = $data[1];
                                    //                        }else{
                                    //                            $recipe_cost = $recipe[0]['cost'];
                                    //                        }

                                    $html .= '<td class="cost-block"><input type="text" class="tool-cost" name="tool_cost' . $lotCount . '[]" value=' . $recipe_cost . ' size="1"/></td>';
                                    if ($recipe[0]['hex_id']) {
                                        $html .= '<td class="tool_hex_id">' . $recipe[0]['hex_id'] . '</td>';
                                    } else {
                                        $html .= '<td class="tool_hex_id"></td>';
                                    }
                                    
                                    if ($recipe[0]['tool_name']) {
                                        $html .= '<td class="tool_name">' . $recipe[0]['tool_name'] . '</td>';
                                    } else {
                                        $html .= '<td class="tool_name"></td>';
                                    }
                                    
                                    if ($page == 'edit') {

                                        $html .= '<td id="tool-cost-total" class="tool-cost-total">' . ($recipe_cost * (25 - $checkvaluecount)) . '</td>';
                                        $html .= '<td class="logicalRecipe">' . $recipe[0]['recipid'] . '</td>';
                                    }

                                    $html .= '<td class="actions">';
                                    $html .= '<a href="javascript:void(0)"><i class="fa fa-check checkUncheckRow" aria-hidden="true" title="Check Uncheck All"></i></a>&nbsp';
                                    $html .= '<a href="javascript:void(0)"><i class="fa fa-plus addLotRow" aria-hidden="true" title="Add"></i></a>&nbsp';
                                    $html .= '<a href="javascript:void(0)"><i class="fa fa-copy copyLotRow" aria-hidden="true" title="Copy"></i></a>&nbsp';
                                    $html .= '<a href="javascript:void(0)"><i class="fa fa-remove removeLotRow" aria-hidden="true" title="Remove"></i></a></td>';

                                    $html .= '</tr>';
                                    $j++;
                                }
                            }
                        }
                    } else {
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

    public function addExisting() {
        $created_by = $this->Auth->user('id');
        $userid = $this->Auth->user('id');
        $current_user = $this->Auth->user();

        $userRole = $current_user['user_role_id'];
        $search = $this->request->getQuery('search');

        $this->paginate = [
            'maxLimit' => Configure::read('listing_rows'),
            'limit' => Configure::read('listing_rows'),
            'contain' => ['RecipeGroupRelations'],
            'order' => ['Recipes.id' => 'desc']
        ];
        $this->loadModel('RecipeGroups');

        $recipeGroups = $this->paginate($this->RecipeGroups);

        if ($search) {
            //where(function (QueryExpression $exp, Query $q) { return $exp->like('RecipeGroups.group_description', '%$search%');});
            $allRecipeGroups = $this->RecipeGroups->find('all')->where(['RecipeGroups.groupname like' => "%$search%", 'RecipeGroups.status' => 1])->contain(['WaferTypes'])->orWhere(['RecipeGroups.group_description like' => "%$search%"])->contain(['RecipeGroupRelations'])->hydrate(false)->toArray();
        } else {
            $allRecipeGroups = $this->RecipeGroups->find('all')->contain(['RecipeGroupRelations'])->where(['RecipeGroups.status' => 1])->contain(['WaferTypes'])->order(['RecipeGroups.id' => 'desc'])->hydrate(false)->toArray();
        }




        $this->set(compact('allRecipeGroups', 'search', 'userRole'));
        //$this->set('_serialize', ['order']);
    }
    
    
    public function newOrderEmail($orderid, $appemail, $attachement,$billback = null) {
        $orderdata = $this->Orders->get($orderid, [
            'contain' => ['Sites']
        ]);
        $order_site_name = $orderdata->site->site_name;
        $requestid = ($orderdata->request_id) ? $orderdata->request_id : "";
        $buname = $departname = "";
        $this->loadModel('BusinessUnits');
        $this->loadModel('Departments');
        $this->loadModel('Users');
        if (!empty($orderdata->created_by)) {
            $user = $this->Users->get($orderdata->created_by);
        }
        if (!empty($user->business_unit)) {
            $organization = $this->BusinessUnits->get($user->business_unit);
            $buname = ($organization->name) ? $organization->name : "";
        }
        if (!empty($user->department)) {
            $department = $this->Departments->get($user->department);
            $departname = ($department->name) ? $department->name : "";
        }
        $orderProcessingCost = $this->getOrderCost($orderid);
        $confidential_level = Configure::read('confidential_level');
        $site_url = Configure::read('site_url');        
        $approve_link = Router::url(['controller' => 'orders', 'action' => 'orderApprove'], TRUE) . '/' . $orderid;        
        $deny_link = Router::url(['controller' => 'orders', 'action' => 'orderDeny'], TRUE) . '/' . $orderid;
        if($billback){
            $confirm_url = Router::url(['controller' => 'orders', 'action' => 'edit'], TRUE) . '/' . $orderid . '/' . $orderdata->arrover_string;
            $template_title = 'Requesting Manager Approval';
            $subject = 'Global Wafer Service Order ' . $requestid . ' Requesting Manager Approval';
            $template = 'new_order_bill_back';
        }else{
            $confirm_url = Router::url(['controller' => 'orders', 'action' => 'edit'], TRUE) . '/' . $orderid;
            $subject = 'Requesting wafer service approval '.$requestid;
            $template_title = 'Global Wafer Service Order ' . $requestid . ' Requesting Approval';
            $template = 'new_order';
        }
        $subject = $subject .", Site: ".$order_site_name; //uncomment for test server
        $template_message = Configure::read('new_order.description');
        
        $to = $appemail;
        //$to = 'dnitesh@teqmavens.com';
        $variables = array('approve_link' => $approve_link, 'deny_link' => $deny_link, 'buname' => $buname, 'departname' => $departname, 'orderdata' => $orderdata, 'userdata' => $user, 'confirm_url' => $confirm_url, 'site_url' => $site_url, 'template_title' => $template_title, 'template_msg' => $template_message,'orderProcessingCost' => $orderProcessingCost,'confidential_level' => $confidential_level);
        $return = $this->Custom->sendEmail($template, $to, $variables, $subject, $attachement, $orderid);
    }

    public function orderApprove($id) {

        $this->loadModel('Users');
        $current_user = $this->Auth->user();
        if (!isset($current_user['id'])) {
            $this->Flash->success(__(Configure::read('email.loggedin')));
            return $this->redirect(array('controller' => 'users', 'action' => 'login'));
        }
        $orderdata = $this->Orders->get($id, [
            'contain' => ['Sites']
        ]);
        $order_site_name = $orderdata->site->site_name;
        $requestid = ($orderdata->request_id) ? $orderdata->request_id : "";
        $user = ($orderdata->created_by) ? $orderdata->created_by : "";
        if (!empty($user)) {
            $userdata = $this->Users->get($user);
            if ($orderdata->status != 'pending_wafer_service_approval') {
                $this->Flash->success(__(Configure::read('email.token_empty')));
                return $this->redirect(array('controller' => 'users', 'action' => 'login'));
            }
        }
        $this->viewBuilder()->setLayout('confirm_email');
        $site_url = Configure::read('site_url');
        $login_link = Router::url(['controller' => 'users', 'action' => 'login'], TRUE);
        $current_user = $this->Auth->user();
        $userid = $current_user['id'];
        $emails = "";
        if (!empty($user)) {
            $userdata = $this->Users->get($user);
            $emails = $userdata->email;
        }
        $subject = 'Global Wafer Service Order ' . $orderdata->request_id . ' is Approved';
        $subject = $subject .", Site: ".$order_site_name; //uncomment for test server
        $updatedData = array('status' => 'generating_quotation', 'modified_by' => $userid,'for_reports' => null);
        $orders = $this->Orders->patchEntity($orderdata, $updatedData);
        $orders->modified_by = $userid;
        if (!empty($emails)) {
            //$deny_note = $this->request->data['deny_note'];
            $template = 'confirm_order';
            $to = $emails;
            $variables = array('login_link' => $login_link, 'site_url' => $site_url, 'request_id' => $requestid);
            $return = $this->Custom->sendEmail($template, $to, $variables, $subject);
            if ($this->Orders->save($orders)) {
                $modelArray = array('OrderLotDetails', 'WaferDetails', 'OrderDetails', 'RequiredDocuments', 'OrderNotes');
                $historyData = $this->History->fetchHistoryData('Orders', $id, 'id', $modelArray);
                if ($historyData) {
                    $this->History->saveHistoryData($id, $historyData, 'OrderHistory', 'order_id', 'order_lot_details', 'wafer_details', 'order_details', 'OrderLotDetailHistory', 'WaferDetailHistory', 'OrderDetailHistory', 'order_lot_details_id', 'required_documents', 'RequiredDocumentHistory', 'order_notes', 'OrderNoteHistory');
                }
                $this->sendEmailOrdersRelated($id, 'generating_quotation');
            }
            $this->Flash->success(__(Configure::read('email.approve_order_success_msg')));
            return $this->redirect(array('controller' => 'users', 'action' => 'login'));
        }
    }

    public function orderDeny($id) {
        $current_user = $this->Auth->user();
        $userid = $current_user['id'];
        $orderdata = $this->Orders->get($id, [
            'contain' => ['Sites']
        ]);
        $order_site_name = $orderdata->site->site_name;
        $this->loadModel('Users');
        $user = ($orderdata->created_by) ? $orderdata->created_by : "";
        if (!empty($user)) {
            $userdata = $this->Users->get($user);
            if ($orderdata->status != 'pending_wafer_service_approval') {
                $this->Flash->success(__(Configure::read('email.token_empty')));
                return $this->redirect(array('controller' => 'users', 'action' => 'login'));
            }
        }
        $this->viewBuilder()->setLayout('confirm_email');
        $site_url = Configure::read('site_url');
        if ($this->request->is(['patch', 'post', 'put'])) {
            $emails = "";
            if (!empty($user)) {
                $emails = $userdata->email;
            }
            $subject = 'Global Wafer Service Order ' . $orderdata->request_id . ' is denied';
            $subject = $subject .", Site: ".$order_site_name; //uncomment for test server
            $orders = $this->Orders->patchEntity($orderdata, $this->request->data());
            $orders->status = 'draft_order';
            $orders->modified_by = $userid;
            $orders->for_reports = null;
            $orders->note = $this->request->data['deny_note'];
            if ($this->Orders->save($orders)) {
                $modelArray = array('OrderLotDetails', 'WaferDetails', 'OrderDetails', 'RequiredDocuments', 'OrderNotes');
                $historyData = $this->History->fetchHistoryData('Orders', $id, 'id', $modelArray);
                if ($historyData) {
                    $this->History->saveHistoryData($id, $historyData, 'OrderHistory', 'order_id', 'order_lot_details', 'wafer_details', 'order_details', 'OrderLotDetailHistory', 'WaferDetailHistory', 'OrderDetailHistory', 'order_lot_details_id', 'required_documents', 'RequiredDocumentHistory', 'order_notes', 'OrderNoteHistory');
                }
                if (!empty($emails)) {
                    $deny_note = $this->request->data['deny_note'];
                    $template = 'deny_order';
                    $to = $emails;
                    $variables = array('deny_note' => $deny_note, 'site_url' => $site_url);
                    $return = $this->Custom->sendEmail($template, $to, $variables, $subject);
                    if ($return == 1) {
                        $this->Flash->success(__(Configure::read('email.deny_order_success_msg')));
                    }
                    return $this->redirect(array('controller' => 'users', 'action' => 'login'));
                }
            }
        }
    }

    public function saveDependentRecipes($id) {
        $this->loadModel('OrderDetails');
        $this->loadModel('RecipeDependentIds');
        $existingRecipe = $this->OrderDetails->get($id)->toArray();
        $dependentRecipes = $this->RecipeDependentIds->find()->where(['recipe_id' => $existingRecipe['recipe_id']])->hydrate(false)->toArray();
        if (!empty($dependentRecipes)) {
            $recipeToSave = array();
            $removeValues = array('recipe_id', 'dependent_before_after', 'dependent_id', 'tool_cost', 'note');
            foreach ($existingRecipe as $key => $value) {
                if (!in_array($key, $removeValues)) {
                    if ($key == 'id') {
                        $key = 'dependent_id';
                    }
                    $recipeToSave[$key] = $value;
                }
            }
            foreach ($dependentRecipes as $dependentRecipe) {
                $recipeToSave['recipe_id'] = $dependentRecipe['dependent_id'];
                $recipeToSave['dependent_before_after'] = $dependentRecipe['position'];
                $recipeToSave['tool_cost'] = 0; //$this->getRecipeCost($dependentRecipe['dependent_id']);
                $orderDetails = $this->OrderDetails->newEntity();
                $orderDetails = $this->OrderDetails->patchEntity($orderDetails, $recipeToSave);
                $this->OrderDetails->save($orderDetails);
            }
        }
    }

    public function getRecipeCost($id) {
        $this->loadModel('Recipes');
        if ($result = $this->Recipes->get($id, ['contain' => ['Tools']])) {
            return $result->tool['cost'];
        } else {
            return 0;
        }
    }

    public function getRecipeCostWithDependent($id) {
        $this->loadModel('RecipeDependentIds');
        $result = $this->RecipeDependentIds->find()->where(['recipe_id' => $id])->hydrate(false)->toArray();
        if (!empty($result)) {
            $totalCostArray[] = $this->getRecipeCost($id);
            foreach ($result as $values) {
                $totalCostArray[] = $this->getRecipeCost($values['dependent_id']);
            }
            return @array_sum($totalCostArray);
        } else {
            return $this->getRecipeCost($id);
        }
    }

    public function checkMaxCountDepart($id, $lastcount, $flag, $last_request) {
        $userid = $this->Auth->user('id');
        $this->loadModel('Departments');
        $conn = ConnectionManager::get('default');
        $sql_postpone = "SELECT MAX( SUBSTRING( request_id , -3, 3 ) ) AS countvalue FROM  `orders` WHERE  `request_id` LIKE '%" . $flag . "%' AND `request_id` != '$last_request'";
        $stmt = $conn->execute($sql_postpone);
        $departmentcount = $stmt->fetchAll('assoc');
        $newcount = ($departmentcount[0]['countvalue']) ? $departmentcount[0]['countvalue'] : 0;
        if (!empty($id)) {
            $department = $this->Departments->get($id, [
                'contain' => []
            ]);
            $department = $this->Departments->patchEntity($department, $this->request->getData());
            $department->last_order_count = $newcount;
            $department->modified_by = $userid;
            $department = $this->Departments->save($department);
        }
        return true;
    }

    public function getDepartment($id) {
        $this->loadModel('Departments');
        $departmentDetail = $this->Departments->find()->where(['id' => $id])->hydrate(false)->first();
        return $departmentDetail;
    }

    public function getCountFieldCount($postArray, $fieldName) {
        $counts = 0;
        foreach ($postArray as $key => $value) {
            if (strpos($key, $fieldName) === 0) {
                ++$counts;
            }
        }
        return $counts;
    }

    /**
     * Update method for enable disable wafer according to recipe wafers
     */
    public function updateOrderEnableDisableWafers($id, $order_lots, $order_details) {
        $this->loadModel('OrderLotDetails');
        $returndata = '';
        $wafer_count = array();
        $orderupdate = 0;
        foreach ($order_lots as $lots) {
            if ($lots['updated'] == 0) {
                $data = array();
                $order_lot_detail = $this->OrderLotDetails->get($lots['id']);
                //pr($lots);
                for ($i = 1; $i <= 25; $i++) {
                    $checked_status = '';
                    foreach ($order_details as $details) {
                        //pr($details);
                        if ($lots['id'] == $details['order_lot_details_id']) {
                            //$data[$lots['id']] = $lots['id'];
                            if ($details['s' . $i] == 1) {
                                $data['es' . $i] = 1;
                                $wafer_count[$lots['id'] . 'es' . $i] = 1;
                            }
                        }
                    }
                }
                $order_lot_detail_add = $this->OrderLotDetails->patchEntity($order_lot_detail, $data);
                $order_lot_detail_add->updated = 1;
                $order_detail = $this->OrderLotDetails->save($order_lot_detail_add);
                if (!empty($order_detail->id)) {
                    $returndata = 1;
                }
                $orderupdate++;
            } else {
                $returndata = '';
            }
        }

    //        if($orderupdate != 0){
    //            $wafer_count =  count($wafer_count);
    //            $orderData['wafer_count'] = $wafer_count;
    //            $order = $this->Orders->get($id);
    //            $order_update = $this->Orders->patchEntity($order, $orderData);
    //            $this->Orders->save($order_update);
    //        }


        return $returndata;
    }

    /**
     * Edit method
     *
     * @param string|null $id Order id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null,$approverString = null) {        
        
        //        $modelArray = array('OrderLotDetails','WaferDetails','OrderDetails','RequiredDocuments','OrderNotes','OrderNotes');
        //        $historyData = $this->History->fetchHistoryData('Orders',$id,'id',$modelArray);
        //        if($historyData){
        //            $this->History->saveHistoryData($id,$historyData,'OrderHistory','order_id','order_lot_details','wafer_details','order_details','OrderLotDetailHistory','WaferDetailHistory','OrderDetailHistory','order_lot_details_id','required_documents','RequiredDocumentHistory','order_notes','OrderNoteHistory');
        //            //$this->History->saveHistoryData($id,$historyData,'OrderHistory','order_id');
        //
        //        }
        //
        //        pr($historyData);
        
        //echo Router::url( $this->here, true  ); 
        /*
        $querystring = $this->request->getUri()->getQuery();
        $refer_url = $this->referer('/', true);
        if($querystring){
            if (strpos($querystring, 'refferer') !== false) {
                $refer_url = str_replace('refferer', '', $querystring);
                
            }
        }
        */
        $refer_url = [];
        $search_history = $this->request->session()->read('search_history');
        if(!empty($search_history)){
            if(isset($search_history['order_listing']) && !empty($search_history['order_listing'])){
                $refer_url = $search_history['order_listing'];
            }
        }
        //pr($querystring);
        //echo $_SERVER[ 'REQUEST_URI' ];
        
        $this->loadModel('BusinessUnits');
        $this->loadModel('Roleusers');
        $businessUnitId = $this->Auth->user('business_unit');
        
        
        $japan_id = Configure::read('japan_id');
        $sites = $this->BusinessUnits->find()->select(['Sites.id', 'BusinessUnits.project_code_required'])->contain(['Sites'])->where(['BusinessUnits.id' => $businessUnitId])->hydrate(false)->first();
        $show_wafer_type = true;
        $selectedSites = '';
            
        
        $projectCode = false;
        $bu_unit = false;
        if(!empty($sites)){
            $selectedSitesUser = $sites['site']['id'];

            //if($sites['project_code_required'] == "0"){
                //$projectCode = true;
            //}

            /** load Business Units */
            

            // if($japan_id){
            //     foreach($japan_id as $k => $japan){
            //         if($japan == $selectedSites){
            //             $show_wafer_type = false;
            //         }
            //     }
            // }

            //if($japan_id[0] == $selectedSites){
            //    $show_wafer_type = false;
            //}
        }
        
        $order = $this->Orders->get($id, [
            'contain' => ['WaferTypesLeft','DepartmentsLeft' => function($s){ return $s->select(['DepartmentsLeft.id'])->contain(['BusinessUnitsLeft' => function($m){ return $m->select(['project_code_required_as_per_busunit'=>'BusinessUnitsLeft.project_code_required','organisation_id_as_per_busunit'=>'BusinessUnitsLeft.id']);}]);},'Users'=>function($q) {
                            return $q->select(['id','employee_id','approver_manager','email','phone'])->contain(['BusinessUnits' => function($m){ return $m->select(['project_code_required'=>'BusinessUnits.project_code_required','organisation_id'=>'BusinessUnits.id']);}]);
                        }]
        ]);        
        $previoussite = $order['site_id'];
        $current_user = $this->Auth->user();
        $approver_manager = '';
        
        if(isset($order['user']['approver_manager'])){
            $approver_manager = $order['user']['approver_manager'];
        }
        if($approverString){
            if($approverString == $order['arrover_string']){
                $approver_manager = $current_user['id'];
            }
        }
        $userPhone = '';
        
        if(isset($order['user']['phone'])){
            $userPhone = $order['user']['phone'];
        }
        $show_wafer_type = true;
        $project_code_required = $order['project_code_required'];
        if(!empty($sites)){
            if($order['order_type'] == "0"){
                $projectCode = true;
            }
            //            if(!in_array($order['site_id'], $japan_id)){
            //                $projectCode = false;
            //            }else{
            //                if($order['project_code_required'] == "0"){
            //                    $projectCode = true;
            //                } 
            //            }
            //            if($order['bu_id'] == '0'){
            //                $bu_unit['0'] = 'None';
            //                if($order->created_by == $current_user['id']){
            //                    $this->loadModel('Bu');
            //                    $bu_unit = $this->Bu->find('list')->where(['business_unit_id' => $order['organisation_id'], 'status'=>0]);
            //                    if(empty($bu_unit)){
            //                        $bu_unit['0'] = 'None';
            //                    }
            //                }
            //            }else{
                            $this->loadModel('Bu');
                            $bu_unit = $this->Bu->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['business_unit_id' => $order['organisation_id'], 'status'=>0])->order(['Bu.name' => 'asc'])->hydrate(false)->toArray();
            //                $bu_unit = $this->Bu->find('list')->where(['business_unit_id' => $order['organisation_id'], 'status'=>0]);
            //                pr($bu_unit);
                            //if(empty($bu_unit)){
                            //if($projectCode == false){
                                if(empty($bu_unit)) {
                                    $bu_unit[0] = 'None';
                                }
                            //}
                                
                            //}
                        //}
                        
        }
            //        if(in_array($order['site_id'], $japan_id)){
            //            $projectCode = true;
            //        }
        $selectedSites = $order['site_id'];
        $orderSiteStatus = $order['order_site_status'];
        if($japan_id){
            foreach($japan_id as $k => $japan){
                if($japan == $selectedSites){
                    $show_wafer_type = false;
                }
            }
        }
        
        $japanids = implode(',',$japan_id);
        

         
        $requireDocumentArray = Configure::read('user_role_'.$current_user['user_role_id']);
        
        if(!$order['arrover_string']){
            $order['arrover_string'] = "empty";
        }
        
        if (($current_user['user_role_id'] == 3) && ($order->created_by != $current_user['id']) && ($approverString != $order['arrover_string'])) {
            //$this->redirect(['controller' => 'dashboard', 'action' => 'index']);
            $this->redirect(['controller'=>'home','action' => 'index']);
        }
        $actualorder = 0;
        $this->loadModel('Recipes');
        $this->loadModel('Tools');
        $this->loadModel('Users');
        $userid = $this->Auth->user('id');
        //$session = $this->request->session();
        //$session->write('Auth.User.user_role_id',"3");
        $userRole = $current_user['user_role_id'];
        $prev_document = $order->document;
        $created_for_user = $order->created_by;
        $created_for_whom = $order->user_session_id;
        $last_request = $order->request_id;
        $wafer_type = $order->wafer_type;
        $olddept = '';
        if (!empty($order->department) && isset($order->department)) {
            $olddept = $this->getDepartment($order->department);
        }
        $confirmation = 0;
        if ($order->status) {
            $cofimation_status_array = Configure::read('cofimation_status_array');
            if (in_array($order->status, $cofimation_status_array)) {
                $confirmation = 1;
            } else {
                $confirmation = 0;
            }
        }
        $wafer_provided_by = $order->wafer_provided_by;
        if ($wafer_provided_by != 0) {
            $this->loadModel('BusinessUnits');
            $BusinessUnitsDetail = $this->BusinessUnits->get($wafer_provided_by);
            $waferprovidedval = $BusinessUnitsDetail->name;
        } else {
            $waferprovidedval = 'Customer';
        }

        $orderenggval = $order->engineer_in_charge;
        if ($orderenggval != '') {
            $enginner_name = $this->userDetailVal($orderenggval);
            $enginner_id = $this->userIdVal($orderenggval);
        } else {
            $enginner_name = '';
            $enginner_id = "";
        }
//        $engineer_in_charge = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
//                        return $row['first_name'] . ' ' . $row['last_name'];
//                    }])->where(['status' => 0, 'user_role_id' => 2])->hydrate(false)->toArray();  //ucomment for live user role query
                    //}])->where(['business_unit' => $current_user['business_unit'], 'status' => 0, 'user_role_id' => 2])->hydrate(false)->toArray();
        $engineer_in_charge = $this->Roleusers->find('list', ['keyField' => 'user_id', 'valueField' => function($row) {
                return $row['user']['first_name'] . ' ' . $row['user']['last_name'];
            }])->where(['Users.status' => 0, 'role_id' => 2])->contain(['Users'])->order(['Users.first_name' => 'asc'])->hydrate(false)->toArray(); //user role query changes
        $cancellation_status = Configure::read('cancellation_status');
        $status_for_requestor = Configure::read('status_for_requestor_internal');
        if(array_key_exists($order->status,$status_for_requestor)){
            $cancellation_status = array_merge($status_for_requestor,$cancellation_status);
        }else{
            $cancellation_status1[$order->status] = $order->status;            
            $cancellation_status = array_merge($cancellation_status1, $cancellation_status);
        }            
                    
        
        $this->loadModel('OrderHistory');
        $order_history = $this->OrderHistory->find()->where(['order_id' => $id, 'engineer_check !=' => 1])->order(['id' => 'DESC'])->hydrate(false)->toArray();

        $order_history_revision = $this->OrderHistory->find()->where(['order_id' => $id, 'revision' => 1])->hydrate(false)->toArray();
        $order_history_revision = count($order_history_revision);
        $internal_registrant_status = Configure::read('internal_registrant_status');
        $noncharge_status = Configure::read('noncharge_status');
        $pending_wafer_status = Configure::read('pending_wafer_status');
        $billback_order_type = Configure::read('billback_order_type');
        $orderstatusval = $order->status;
        $orderclass = $this->statusClass($orderstatusval);
        $checkpermission = $this->changeStatusPermission($id);
        if(in_array($order->order_type,$billback_order_type)){
            $status = Configure::read('status_japan');
        }else{
            $status = Configure::read('status');
        }
        $status_index = array_keys($status);
        $statusIndexCurrent = array_search($order['status'], $status_index);
        
        if ($this->request->is(['patch', 'post', 'put'])) {
            //pr($this->request->getData());
            //print_r($this->request->getData());
            //die();
         
            if(in_array($userRole,array(1,5))){
                $requestId = $this->request->getData('request_id');
                if(empty($requestId)){
                    $this->Flash->error(__('The order request ID cannot be blank'));
                    return $this->redirect(['action' => 'edit',$id]);
                }
                
                $requestIdResponse = $this->requestunique($id, $requestId);
                if($requestIdResponse == false){
                    $this->Flash->error(__('The order request Id already taken. Please, try again.'));
                    return $this->redirect(['action' => 'edit',$id]);
                } 
            }
            

            //$refer_url = $this->request->getData('refer_url');
            $selectedSites = $this->request->getData('site_id');
            $lot_counts = $this->getCountFieldCount($this->request->data, 'note');
            if(!$lot_counts){
                $this->Flash->error(__('The order could not be saved. Please, try again.'));
                return $this->redirect(['action' => 'edit',$id]);
            }
            $order = $this->Orders->patchEntity($order, $this->request->getData(), ['validate' => 'update']);
            //pr($order);
            //die();
            if (empty($order->errors())) {
                if($this->request->getData('order_type') == 1){
                    $order->project_number = "";
                }
                $statusIndexCurrent = array_search($order['status'], $status_index);
                if($statusIndexCurrent > 1 && $order['site_id'] != $previoussite && in_array($order['site_id'], $japan_id) ){
                   $order->current_orders = $order['order_sequence'];
                  } 
//                if(empty($this->request->getData('project_number')))
//                {
//                    $order->order_type = 1;
//                }
//                else
//                {
//                    $order_for = $this->request->getData('user_session_id');
//                    $result = $this->getProjectCodeVal($order_for);
//                    if ($result == 1)
//                    {
//                        $order->order_type = 1;
//                        $order->project_number = "";
//                    }
//                    else
//                    {
//                        $order->order_type = 0;  
//                    }
//                }
                $created_for = (isset($this->request->data['user_session_id'])) ? $this->request->data['user_session_id'] : "";
                //pr($created_for); die;
                $departmentDetail = $this->getDepartment($order->department);
                $userdata = '';
                if (!empty($created_for) && ($created_for != $created_for_user)) {
                    $order->created_by = $created_for;
                    $order->user_session_id = $userid;
                    $request_status = Configure::read('change_request_status');
                    $userdata = $this->Users->get($created_for);
                    if (!empty($userdata->department)) {
                        $departmentDetail = $this->getDepartment($userdata->department);
                        if (!empty($departmentDetail['id'])) {
                            $order->department = $departmentDetail['id'];
                            if (in_array($order->status, $request_status)) {
                                if(isset($requestId) && !empty($requestId) && $this->Auth->user('user_role_id') == 1){
                                    // Admin Can Insert Manually RequestId
                                } else {
                                    $ordertotal = (isset($departmentDetail['last_order_count'])) ? $departmentDetail['last_order_count'] : 0;
                                    $last_count = str_pad($ordertotal + 1, 3, '0', STR_PAD_LEFT);
                                    $requestId = $departmentDetail['successor_flag'] . '-' . $last_count;
                                    $department = $this->Departments->get($departmentDetail['id'], [
                                        'contain' => []
                                    ]);
                                    $department = $this->Departments->patchEntity($department, $this->request->getData());
                                    $department->last_order_count = $last_count;
                                    $department->modified_by = $current_user['id'];
                                    $department = $this->Departments->save($department);
                                }
                                
                                $order->request_id = $requestId;
                                
                                if (!empty($olddept) && !empty($olddept['successor_flag'])) {
                                    $count = $this->checkMaxCountDepart($olddept['id'], $olddept['last_order_count'], $olddept['successor_flag'], $last_request);
                                }
                            }
                        }
                    }

                } else {
                    $order->created_by = $created_for_user;
                    $order->user_session_id = $created_for_whom;
                }
                if($userdata && ($current_user['id'] != $userdata->id)){
                    $requesterEmail = $userdata->email;
                }else{
                    if($current_user['id'] != $order->user->id){
                        $requesterEmail = $order->user->email;
                    }else{
                        $requesterEmail = '';
                    }
                    
                }
                
                
                /** Check For Duplicate Request  */
                if(isset($requestId) && !empty($requestId) && !empty($departmentDetail)){
                    $requestId = $this->checkRequestId($departmentDetail, $requestId, $id);
                    $order->request_id = $requestId;
                }

                //echo "fdfdfdfd"; die;
                /*   * **   Document Upload   *** */
                if ($current_user['user_role_id'] != 3) {
                    if (!empty($this->request->getData('order_chargeable')) && $this->request->getData('order_chargeable') == 'on') {
                        $order->order_chargeable = 1;
                        $order->financial_asset_flag = 1;
                        $order->profit_asset_flag = 1;
                    } else {
                        $order->order_chargeable = 0;
                        $order->financial_asset_flag = 0;
                        $order->profit_asset_flag = 0;
                    }
                }
                $document_file = $this->request->data['file'];
                $docname = $document_file['name'];
                $docname = preg_replace('/[^a-zA-Z0-9-_\.]/','',$docname);

                if (!$docname && !$prev_document) {
                    $this->Flash->error(__('Please upload structure image.'));
                    return $this->redirect(['action' => 'edit', $id]);
                }
                //echo "<pre>";
                //print_r($document_file);
                //echo $document_file['error'].'=---test';
                $fileUploaded = 0;
                $allowed = array('png', 'jpg', 'jpeg');
                $ext = strtolower(pathinfo($docname, PATHINFO_EXTENSION));
                if (!empty($docname)) {
                    if (in_array($ext, $allowed)) {
                        if ($document_file['error'] == 0) {
                            if (!file_exists(WWW_ROOT . 'img/uploads/orders/')) {
                                mkdir('img/uploads/orders/', 0755, true);
                            }
                            if (move_uploaded_file($document_file['tmp_name'], WWW_ROOT . 'img/uploads/orders/' . $userid . "_" . time() . "_" . $docname)) {
                                $fileUploaded = 1;
                            }
                            $order->document = $userid . "_" . time() . '_' . $docname;
                        } else {
                            $order->document = '';
                        }
                    } else {
                        $this->Flash->error(__('Document Format should be (JPG,PNG,JPEG). Please Try Again.'));
                        return $this->redirect(['action' => 'index']);
                    }
                } else {
                    $order->document = $prev_document;
                }
                /*                                                                                                         * **   Document Upload   *** */
                /*print_r($order);
                echo $fileUploaded.'--';
                die();*/
                if (!empty($this->request->getData('stakeholder_users'))) {
                    $stakeusers = json_encode($this->request->getData('stakeholder_users'));
                    $order->stakeholder_users = $stakeusers;
                }
                $order->modified_by = $userid;

                //$lot_counts = count($this->request->getData('wafer1'));
                $wafer_counts = 0;
    //                for ($sl = 1; $sl <= 25; $sl++) {
    //                    $slots = "slot" . $sl;
    //                    $checkslot = $this->request->getData($slots);
    //                    if (isset($checkslot) && !empty($checkslot)) {
    //                        for ($lc = 1; $lc <= $lot_counts; $lc++) {
    //                            if (!empty($checkslot[$lc]) && isset($checkslot[$lc])) {
    //                                $wafer_counts++;
    //                            }
    //                        }
    //                    }
    //                }

                for ($sl = 1; $sl <= 25; $sl++) {
                    $slots = "enabledslots" . $sl;
//                    $slots = "slot" . $sl;
                    $checkslot = $this->request->getData($slots);
                    if (isset($checkslot) && !empty($checkslot)) {
                        for ($lc = 1; $lc <= $lot_counts; $lc++) {
                            if (!empty($checkslot[$lc]) && isset($checkslot[$lc])) {
                                $wafer_counts++;
                            }
                        }
                    }
                }
                //echo $wafer_counts;
                //die();
                $checkrecipe = $this->request->getData();
                $is_wafer_required = 0;
                for ($rs = 1; $rs <= $lot_counts; $rs++) {
                    if (!empty($checkrecipe["recipe" . $rs])) {
                        $total_rec = count($checkrecipe["recipe" . $rs]);
                        if ($total_rec > 0) {
                            for ($rcs = 0; $rcs < $total_rec; $rcs++) {
                                if ($checkrecipe["recipe" . $rs][$rcs] != 0) {
                                    $recipe = $this->Recipes->find()->where(['id' => $checkrecipe["recipe" . $rs][$rcs]])->hydrate(false)->first();
                                    if (!empty($recipe['is_wafer']) && $recipe['is_wafer'] == 1) {
                                        $is_wafer_required = 1;
                                    }
                                }
                            }
                        }
                    }
                }
                if ($is_wafer_required == 1) {
                    $wafer_counts++;
                }


                $order->wafer_count = $wafer_counts;

                //            echo $wafer_type ."!=". $this->request->getData('wafer_type');
                $order->wafer_type = $this->request->getData('wafer_type');
                if ($wafer_type != $this->request->getData('wafer_type') && !in_array($this->request->getData('site_id'),$japan_id)) {
                    $order->wafer_cost = $this->getWaferCost($this->request->getData('wafer_type'));
                }
                
                if (!empty($this->request->getData('wafer_type')) && !in_array($this->request->getData('site_id'),$japan_id)) {
                    $order->wafer_type = $this->request->getData('wafer_type');
                    $order->wafer_cost = $this->getWaferCost($this->request->getData('wafer_type'));
                }
                if(in_array($this->request->getData('site_id'),$japan_id)){
                    $order->wafer_provided_by = 0;
                    $order->wafer_cost = "";
                    $order->wafer_type = "";
                }
                
                if ($this->request->getData('wafer_provided_by') == 0) {
                    $order->wafer_type = '';
                }
                //            print_r($order);exit;
                if (count($this->request->data['stakeholderss']) > 0 && !empty($this->request->data['stakeholderss'])) {
                    $order->stakeholders = implode(",", array_filter($this->request->data['stakeholderss']));
                }

                if (!empty($this->request->data['save_progress'])) {
                    $order->status = "draft_order";
                }
                if (!empty($this->request->data['send_order'])) {
                    if ($order->status == 'draft_order') {                        
                        /*if(in_array($order->order_type, $billback_order_type)){
                            $rememberString = $this->Custom->generateRandomString(20);
                            $order->arrover_string = $rememberString;
                        }*/
                        //umcomment for live
                        //$actualorder = 1;
                        //$order->status = "pending_wafer_service_approval";
                    }
                }
                /** status change functionality if order is changed from billback to non billback */
                if(!in_array($order->order_type, $billback_order_type)){
                    $status_billback = Configure::read('status_japan');
                    $status_nonbillback = Configure::read('status');
                    if(in_array($order->status,Configure::read('diff_status_array'))) {
                       $index_key = array_search($order->status, array_keys($status_billback));
                        $key = array_keys($status_nonbillback)[$index_key];
                        $order->status = $key;
                        //echo $key; die();
                    }
                    
                }
                $order_update = $this->Orders->save($order);                
                if ($order_update) {

                    if (!empty($id)) {
                        $this->loadModel('OrderLotDetails');
                        $this->loadModel('WaferDetails');
                        $this->loadModel('OrderDetails');
                        $this->loadModel('Notifications');
                        $this->OrderLotDetails->deleteAll(['order_id' => $id]);
                        $this->WaferDetails->deleteAll(['order_id' => $id]);
                        $this->OrderDetails->deleteAll(['order_id' => $id]);


                        /*                                                                                                                 * * Notification Added ** */
                        $notifications = $this->Notifications->newEntity();
                        $notifications_add = $this->Notifications->patchEntity($notifications, $this->request->getData());
                        $notifications_add->action = "order_update";
                        $notifications_add->order_id = $id;
                        $notifications_add->created_by = $userid;
                        //$this->Notifications->save($notifications_add);
                        /*                                                                                                                 * * Notification Added ** */

                        //pr($order_update);
                        $orderid = $id;
                        //$lot_count = count($order_update['wafer1']);
                        $lot_count = $lot_counts;
                        if ($lot_count > 0) {
                            for ($i = 1; $i <= $lot_count; $i++) {

                                $order_lot_detail = $this->OrderLotDetails->newEntity();
                                $order_lot_detail_add = $this->OrderLotDetails->patchEntity($order_lot_detail, $this->request->getData());
                                $order_lot_detail_add->order_id = $orderid;
                                $order_lot_detail_add->lot_id = "Lot-" . $i;
                                $order_lot_detail_add->updated = 1;
                                for ($j = 1; $j <= 25; $j++) {
                                    if (isset($this->request->data['enabledslots' . $j])) {
                                        $slotenabled = $this->request->data['enabledslots' . $j];
                                        $slotenabled_value = isset($slotenabled[$i]) ? 1 : 0;
                                        $column = "es" . $j;
                                        $order_lot_detail_add->$column = $slotenabled_value;
                                    }
                                }
                                // pr($order_lot_detail_add);
                                // die();
                                $order_detail = $this->OrderLotDetails->save($order_lot_detail_add);

                                $order_detail_id = $order_detail->id;
                                if (!empty($order_detail_id)) {
                                    $wafer_detail = $this->WaferDetails->newEntity();
                                    $wafer_detail_add = $this->WaferDetails->patchEntity($wafer_detail, $this->request->getData());
                                    $wafer_detail_add->order_id = $orderid;
                                    $wafer_detail_add->order_lot_details_id = $order_detail_id;
                                    for ($j = 1; $j <= 25; $j++) {

                                        $data = $order_update['wafer' . $j];

                                        $wafer_value = isset($data[$i - 1]) ? $data[$i - 1] : "";
                                        //echo $wafer_value; die;
                                        $col = "w" . $j;
                                        $wafer_detail_add->$col = $wafer_value;
                                    }
                                    $wafer_details = $this->WaferDetails->save($wafer_detail_add);
                                }


                                $lot_recipe_count = count($order_update['recipe' . $i]);
                                if ($lot_recipe_count > 0) {
                                    $recipe_start = 0;

                                    for ($k = 1; $k <= $lot_recipe_count; $k++) {

                                        $recipe_id = $order_update['recipe' . $i];
                                        $note_id = $order_update['note' . $i];
                                        $toolcost = $this->request->getData('tool_cost' . $i);
                                        $order_detail = $this->OrderDetails->newEntity();
                                        $order_detail_add = $this->OrderDetails->patchEntity($order_detail, $this->request->getData());
                                        $order_detail_add->order_lot_details_id = $order_detail_id;
                                        $order_detail_add->order_id = $orderid;
                                        if (!empty($toolcost[$recipe_start])) {
                                            $order_detail_add->tool_cost = $toolcost[$recipe_start];
                                        } else {
                                            $order_detail_add->tool_cost = 0;
                                            /*
                                             * This code for condition if tool cost  accidentally updated 0

                                              if (($recipe_id[$recipe_start] != 0) && !empty($recipe_id[$recipe_start])) {
                                              $recipe = $this->Recipes->get($recipe_id[$recipe_start]);
                                              if (!empty($recipe->tool_id)) {
                                              //$tool = $this->Tools->get($recipe->tool_id);
                                              $order_detail_add->tool_cost = $this->getRecipeCostWithDependent($recipe->id); //$tool->cost;
                                              } else {
                                              $order_detail_add->tool_cost = 0;
                                              }
                                              } else {
                                              $order_detail_add->tool_cost = 0;
                                              }
                                             *
                                             */
                                        }
                                        // edit
                                        //Work Here Nitesh
                                        if (empty($recipe_id[$recipe_start]) && !empty($note_id[$recipe_start])) {


                                            $Recipes = $this->Recipes->newEntity();
                                            $Recipes->recipe_name = '';
                                            $Recipes->business_unit_id = $this->Auth->user("business_unit");
                                            $Recipes->department_id = $this->Auth->user("department");
                                            $Recipes->status = 3;
                                            $Recipes->recipe_type = 2;
                                            $Recipes->site_id = $sites['site']['id'];
                                            //$Recipes->recipe_note = $this->request->data("userNote");
                                            $Recipes->recipe_process_type = (isset($this->request->data['process_parameter'])) ? $this->request->data['process_parameter'] : 0;
                                            $Recipes->created_by = $this->Auth->user("id");
                                            $Recipes->created = date("Y-m-d H:i:s");
                                            $this->Recipes->save($Recipes);
                                            $receipe_id = $Recipes->id;
                                            $modelArray = array('RecipeParameters', 'RecipeParameterValues', 'RecipeDependentIds');
                                            $historyData = $this->History->fetchHistoryData('Recipes', $receipe_id, 'id', $modelArray);
                                            if ($historyData) {
                                                $this->History->saveHistoryDatas($receipe_id, $historyData, 'RecipeHistory', 'recipe_id', 'recipe_parameters', 'recipe_parameter_values', 'recipe_dependent_ids', 'RecipeParameterHistory', 'RecipeParameterValueHistory', 'RecipeDependentIdHistory');
                                            }
                                            // if($receipe_id){
                                            // $result['receipe_name'] = '';
                                            // $result['id'] = $receipe_id;
                                            //  $result['userNote'] = $this->request->data("userNote");
                                            //   echo json_encode($result);
                                            // }
                                        } else {
                                            $receipe_id = $recipe_id[$recipe_start];
                                        }

                                        //BOC multi site 
                                        $order_detail_add->order_site_id = null;
                                        $order_detail_add->order_site_status = null;
                                        if(strpos($receipe_id, 'transport_site') !== false){
                                            $transport_site_id = explode("_",$receipe_id);
                                            $receipe_id = 0;
                                            $order_detail_add->order_recipe_type = 1;
                                            $transport_order_site_status = isset($this->request->data['transport_order_site_status']) ? $this->request->getData('transport_order_site_status')  : array() ;
                                            if(array_key_exists($transport_site_id[2],$transport_order_site_status)){   
                                                $order_detail_add->order_site_status = 1;
                                            }
                                            $order_detail_add->order_site_id = $transport_site_id[2];
                                        }
                                        //EOD multi site

                                        $order_detail_add->recipe_id = $receipe_id;
                                        $order_detail_add->note = $note_id[$recipe_start];
                                        for ($s = 1; $s <= 25; $s++) {
                                            $slot = "slot" . $s;
                                            $slot_value = "s" . $s;

                                            $slot_array = $order_update[$slot];

                                            if (!empty($slot_array) && !empty($slot_array[$i]) && !empty($slot_array[$i][$k])) {
                                                $order_detail_add->$slot_value = 1;
                                            } else {
                                                $order_detail_add->$slot_value = 0;
                                            }
                                        }
                                        $order_detail_save = $this->OrderDetails->save($order_detail_add);
                                        $this->saveDependentRecipes($order_detail_save->id);
                                        $recipe_start++;
                                    }
                                }
                            }
//                            $this->orderProcessingCompleteDate($id, 'modified');
                            $this->updateWaferProcessingCost($id);

                            /*                                                                                                                     * ** GET EMAILS LIST FOR ORDER CONVERSATIONS *** */
                            // $actualorder = 1;
                            if ($actualorder == 1) {
                                $site_url = Configure::read('site_url');
                                $this->loadModel('Users');
                                $this->loadModel('Notifications');
                                $userdetails = $this->Users->get($userid);
                                $confirm_url = Router::url(['controller' => 'orders', 'action' => 'edit'], TRUE) . '/' . $id;

                                $select_buid = ($current_user['business_unit']) ? $current_user['business_unit'] : 1;
                                $mails = array();
                                
                                //comment for test server
                                if ($order_update->engineer_in_charge) {
                                    //$useremail = $this->Users->find()->select('email')->where(['id'=> $order_update->engineer_in_charge])->hydrate(false)->toArray();
                                    //if ($order_update->engineer_in_charge != $current_user['id']) {
                                        $engg_email = $this->Users->find()->select('email')->where(['id' => $order_update->engineer_in_charge, 'status' => 0])->hydrate(false)->toArray();
                                        if(!empty($engg_email))
                                        {
                                            $mails[] = $engg_email[0]['email'];
                                        }
                                       
                                    //}
                                    //$useremail = $this->Users->find()->select('email')->where(['id !=' => $current_user['id'], 'status' => 0, 'business_unit' => $select_buid, 'user_role_id IN' => [1]])->hydrate(false)->toArray(); //ucomment for live user role query
                                    $useremail = $this->Roleusers->find()->select(['email' => 'Users.email'])->contain(['Users'])->where(['Users.status'=>0,'Users.business_unit' => $select_buid,'role_id IN' => [1]])->hydrate(false)->toArray();  //user role query changes
                                } else {
                                    //$useremail[]['email'] = Configure::read('email.from_email');
                                    //$mails[] = Configure::read('email.from_email');
                                    //$useremail = $this->Users->find()->select('email')->where(['id !=' => $current_user['id'], 'status' => 0, 'business_unit' => $select_buid, 'user_role_id IN' => [1]])->hydrate(false)->toArray(); //ucomment for live user role query
                                    $useremail = $this->Roleusers->find()->select(['email' => 'Users.email'])->contain(['Users'])->where(['Users.status'=>0,'Users.business_unit' => $select_buid,'role_id IN' => [1]])->hydrate(false)->toArray();  //user role query changes                                   
                                }
                                
                                //if($order_update->department){
                                    //$engineermails = $this->Users->find()->select('email')->where(['id !=' => $current_user['id'], 'status' => 0,'user_role_id IN' => [2]])->hydrate(false)->toArray(); //ucomment for live user role query
                                    $engineermails = $this->Roleusers->find()->select(['email' => 'Users.email'])->contain(['Users'])->where(['Users.status'=>0,'role_id IN' => [2]])->hydrate(false)->toArray();  //user role query changes
                                    if($engineermails){
                                        if($engineermails){
                                            foreach($engineermails as $engineermail){
                                                array_push($useremail,$engineermail);
                                            }
                                        }
                                    }

                                //}                                   
                                
                                /*
                                // comment for live server start 
                                $useremail = $this->Users->find()->select('email')->where(['id !='=>$current_user['id'],'status'=>0,'user_role_id IN' => [1,2]])->hydrate(false)->toArray(); //all engineer and amin
                                if($requesterEmail){
                                    $mails[] = $requesterEmail; //requester
                                    //pr($mails); 
                                }                                
                                //echo '---------requester------------';
                                if (!empty($order_update->stakeholders)) {
                                    $emails_arr_stack = explode(",", $order_update->stakeholders);
                                    foreach($emails_arr_stack as $emails_arr_sta){
                                        array_push($mails,$emails_arr_sta);  //stakeholders
                                    }                
                                }
                                //pr($mails);
                                //echo '---------requester + stakeholders------------';
                                // comment for live server end */
                                if (!empty($useremail)) {
                                    $useremail = array_column($useremail, 'email');
                                }
                                
                                if (!empty($useremail)) {
                                    foreach ($useremail as $arrs) {
                                        if (filter_var($arrs, FILTER_VALIDATE_EMAIL)) {
                                            $mails[] = $arrs;
                                        }
                                    }
                                }
                                //pr($mails);
                                //echo '---------requester + stakeholders + engineer + admin------------';
                                //die();  
                                
                                
                                //$mails[] = Configure::read('email.from_email');
                                // $mails[] = 'dnitesh@teqmavens.com';
                                // $mails[] = 'niteshdhiman5@outlook.com';
                                // $mails[] = 'npravesh@teqmavens.com';
                                // $mails[] = 'isunnynegi@hotmail.com';
                                if (!empty($mails)) {
                                    $mails = array_unique($mails);
                                    //$this->printOrder($id);
                                    $filePath = WWW_ROOT . "img/uploads/print_order/order" . $id . ".pdf";
                                    if (file_exists($filePath)) {
                                        $attachement = $filePath;
                                    } else {
                                        $attachement = "";
                                    }
                                    $this->newOrderEmail($id, $mails, $attachement);
                                }
                                // die('email sent');
                                
                                $emails_arr = array();
                    
                                if(in_array($order_update->order_type, $billback_order_type)){
                                    if (!empty($order_update->created_by)) {
                                        $user = $this->Users->get($order_update->created_by);
                                        if (!empty($user->approver_manager)) {
                                            $approveremail = $this->Users->get($user->approver_manager);
                                            $emails_arr[] = $approveremail->email;
                                        }
                                    }
                                    $approvalEmailBillbacks = Configure::read('email.approval_email_billback');
                                    if(!empty($approvalEmailBillbacks)){
                                        foreach($approvalEmailBillbacks as $approvalEmailBillback){
                                            $emails_arr[] = $approvalEmailBillback;
                                        }
                                    }
                                    //$emails_arr[] = Configure::read('email.approval_email_billback');
                                }

                                $billbackmails = [];
                                if(!empty($emails_arr)){
                                    foreach ($emails_arr as $arrs) {
                                        if (filter_var($arrs, FILTER_VALIDATE_EMAIL)) {
                                            $billbackmails[] = $arrs;
                                        }
                                    }
                                    $billbackmails = array_unique($billbackmails);
                                    //$this->printOrder($last_order->id);
                                    //$filePath = WWW_ROOT . "img/uploads/print_order/order" . $last_order->id . ".pdf";
            //                        if (file_exists($filePath)) {
            //                            $attachement = $filePath;
            //                        } else {
            //                            $attachement = "";
            //                        }
                                    $attachement = "";
                                    $billback = "yes";
                                    //$this->newOrderEmail($id, $billbackmails, $attachement,$billback);
                                }
                                /*                                                                                                                         * * Notification Added ** */
                                $notifications = $this->Notifications->newEntity();
                                $notifications_add = $this->Notifications->patchEntity($notifications, $this->request->getData());
                                $notifications_add->action = "new_order";
                                $notifications_add->order_id = $id;
                                $notifications_add->created_by = $userid;
                                $this->Notifications->save($notifications_add);
                                /*                                                                                                                         * * Notification Added ** */
                            }
                            /*                                                                                                                     * *** GET EMAILS LIST FOR ORDER CONVERSATIONS **** */
                            $modelArray = array('OrderLotDetails', 'WaferDetails', 'OrderDetails', 'RequiredDocuments', 'OrderNotes');
                            $historyData = $this->History->fetchHistoryData('Orders', $id, 'id', $modelArray);


                            if ($historyData) {
                                $this->History->saveHistoryData($id, $historyData, 'OrderHistory', 'order_id', 'order_lot_details', 'wafer_details', 'order_details', 'OrderLotDetailHistory', 'WaferDetailHistory', 'OrderDetailHistory', 'order_lot_details_id', 'required_documents', 'RequiredDocumentHistory', 'order_notes', 'OrderNoteHistory');
                                //$this->History->saveHistoryData($id,$historyData,'OrderHistory','order_id');
                            }

                            $this->Flash->success(__('The order has been saved.'));
                            if($refer_url){
                                return $this->redirect(['action' => 'index','?' => $refer_url]);
//                                if($refer_url == '/'){
//                                    return $this->redirect(['action' => 'index']);
//                                }else{
//                                    return $this->redirect($refer_url);
//                                }
                            }else{
                                return $this->redirect(['action' => 'index']);
                            }
                        }
                    }
                }
                $this->Flash->error(__('The order could not be saved. Please, try again.'));
            } else {
                $this->Flash->error(__('The order could not be saved. Please, try again.'));
            }
        }
        $this->loadModel('Users');
        //$user =array();
        //$user = $this->Users->find('list',['keyField' => 'id','valueField'=>function($row){return $row['first_name'].' '.$row['last_name'];}])->where(['business_unit' => $current_user['business_unit'],'id !=' => $current_user['id']])->hydrate(false)->toArray();


        $users = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                        return $row['first_name'] . ' ' . $row['last_name'];
                    }])->where(['business_unit' => $current_user['business_unit'], 'id !=' => $current_user['id']])->hydrate(false)->toArray();
        
        $this->loadModel('RequiredDocuments');
        $documents = $this->RequiredDocuments->find()->where(['order_id' => $id])->order(['id' => 'desc'])->hydrate(false)->toArray();
        $this->loadModel('OrderNotes');
        $order_notes = $this->OrderNotes->find()->where(['order_id' => $id, 'status' => '0'])->order(['id' => 'desc'])->hydrate(false)->toArray();
        $this->loadModel('OrderLotDetails');
        $order_lots = $this->OrderLotDetails->find()->where(['order_id' => $id])->order(['id'])->hydrate(false)->toArray();
        //pr($order_lots);
        $lot_count = $order_lots;

        $this->loadModel('WaferDetails');
        $wafer_details = $this->WaferDetails->find()->where(['order_id' => $id])->order(['id'])->hydrate(false)->toArray();


        $this->loadModel('OrderDetails');
        //$order_details = $this->OrderDetails->find('all', ['contain' => ['RecipesLeft' => function($q){ return $q->contain(['Tools']);}]])->where(['order_id' => $id, 'dependent_id' => 0])->order(['OrderDetails.id'])->hydrate(false)->toArray();

        $order_details = $this->OrderDetails->find('all', ['contain' => ['RecipesLeft', 'RecipesLeft.ToolsLeft','Sites']])->where(['order_id' => $id, 'dependent_id' => 0])->order(['OrderDetails.id'])->hydrate(false)->toArray();
        $return_data = '';
        $return_data = $this->updateOrderEnableDisableWafers($id, $order_lots, $order_details);

        if ($return_data) {
            $order_lots = $this->OrderLotDetails->find()->where(['order_id' => $id])->order(['id'])->hydrate(false)->toArray();
            $lot_count = $order_lots;
            $order_details = $this->OrderDetails->find('all', ['contain' => ['RecipesLeft', 'RecipesLeft.ToolsLeft','Sites']])->where(['order_id' => $id, 'dependent_id' => 0])->order(['OrderDetails.id'])->hydrate(false)->toArray();
        }
        $site_processingcost = $this->OrderDetails->find()->select(['OrderDetails.id','processingcost' => 'sum(Concat(s1+s2+s3+s4+s5+s6+s7+s8+s9+s10+s11+s12+s13+s14+s15+s16+s17+s18+s19+s20+s21+s22+s23+s24+s25) * tool_cost)'])->contain(['RecipesLeft','RecipesLeft.Sites'  => function($q){ return $q->select(['site_name' => 'site_name','site_id' => "Sites.id",'currency_symbol'=>'currency_symbol']);}])->where(['order_id' => $id])->group(['RecipesLeft.site_id'])->order(['OrderDetails.id'])->hydrate(false)->toArray();
        //$order_recipe_site = $this->OrderDetails->find()->select(['OrderDetails.id'])->contain(['RecipesLeft','RecipesLeft.Sites' => function($q){ return $q->select(['site_name' => 'site_name']);}])->where(['order_id' => $id])->group(['RecipesLeft.site_id'])->order(['OrderDetails.id'])->hydrate(false)->toArray();
        $allSites = $this->Sites->find()->select(['site_id' => 'id','site_name','currency_symbol'])->where(['status' => 0])->hydrate(false)->toArray();
        $allSiteWithCost = array();
        foreach($allSites as $allSite){
            if(!empty($site_processingcost)){
                foreach($site_processingcost as $site_processing){
                    if($site_processing['site_id'] == $allSite['site_id']){
                        $allSiteWithCost[$site_processing['site_id']] = $site_processing;
                    }else{
                        if(!isset($allSiteWithCost[$allSite['site_id']])){
                            $allSiteWithCost[$allSite['site_id']] = $allSite;
                        }
                    }
                }
            }else{
                $allSiteWithCost[$allSite['site_id']] = $allSite;
            }
            
        }
        $site_processingcost = $allSiteWithCost;
        $splitByOrder = $this->getSplitOrderWise($id);
        $splitByLot = $this->getSplitLotWise($id);
        //pr($splitByOrder);
        //pr($splitByLot); exit;
        $recipe_list = $this->OrderDetails->find('list', ['keyField' => 'RecipesLeft.id', 'valueField' => 'RecipesLeft.recipe_name'])->select(['RecipesLeft.id', 'RecipesLeft.recipe_name'])->contain(['RecipesLeft'])->where(['order_id' => $id])->order(['OrderDetails.id'])->hydrate(false)->toArray();
        if (is_array($recipe_list)) {
            $recipe_list = array_unique($recipe_list);
        }

        $this->loadModel('Users');
        $this->loadModel('ProcessType');
        $this->loadModel('ProcessParameters');
        $this->loadModel('RecipeParameters');

        //$processTypes = $this->ProcessType->find('all')->contain(['ProcessParameters', 'ProcessParameters.ProcessParameterValues'])->where(['status' => 0,'organization' => $current_user['business_unit']])->order(['process_type'])->hydrate(false)->toArray();
        $processTypes = $this->ProcessType->find('all')->contain(['ProcessParameters' => function($q) {
                        return $q->order(['id' => 'asc']);
                    }, 'ProcessParameters.ProcessParameterValues' => function($q) {
                        return $q->where(['ProcessParameterValues.status IN' => [0,3]]);
                    }])->where(['ProcessType.status' => 0])->order(['process_type'])->hydrate(false)->toArray();

        $recipeOptionList = '';
        if (!empty($processTypes)) {
            foreach ($processTypes as $k => $processType) {
            //    $resulthexid = $this->RecipeParameters->find('list', ['keyField' => 'toolid', 'valueField' => 'hexid'])->select(['toolid' => 'Tools.id', 'hexid' => 'Tools.hex_id'])->where(['RecipeParameters.process_type_id' => $processType['id'], 'Recipes.status' => 0, 'Tools.status' => 0])->contain(['Recipes.Tools'])->group(['hexid'])->hydrate(false)->toArray();
                $resulthexid = $this->Recipes->find('list', ['keyField' => 'toolid', 'valueField' => 'hexid'])->select(['toolid' => 'Tools.id', 'hexid' => 'Tools.hex_id'])->where(['Recipes.recipe_process_type' => $processType['id'], 'Recipes.status' => 0, 'Tools.status' => 0,'Recipes.site_id NOT IN' => $japanids])->contain(['Tools'])->group(['toolid'])->order(['hexid'])->hydrate(false)->toArray();
            //    $resulttoolname = $this->RecipeParameters->find('list', ['keyField' => 'toolid', 'valueField' => 'tool_name'])->select(['toolid' => 'Tools.id', 'tool_name' => 'Tools.tool_name'])->where(['RecipeParameters.process_type_id' => $processType['id'], 'Recipes.status' => 0, 'Tools.status' => 0])->contain(['Recipes.Tools'])->group(['tool_name'])->hydrate(false)->toArray();
                $resulttoolname = $this->Recipes->find('list', ['keyField' => 'toolid', 'valueField' => 'tool_name'])->select(['toolid' => 'Tools.id', 'tool_name' => 'Tools.tool_name'])->where(['Recipes.recipe_process_type' => $processType['id'], 'Recipes.status' => 0, 'Tools.status' => 0,'Recipes.site_id IN' => $japanids])->contain(['Tools'])->group(['toolid'])->order(['tool_name'])->hydrate(false)->toArray();
                $recipesLogicalRecipes = $this->Recipes->find('list', ['keyField' => 'id', 'valueField' => 'recipeid'])->select(['recipeid' => 'id', 'recipeid' => 'recipeid'])->where(['recipe_process_type' => $processType['id'], 'Recipes.status' => 0,'Recipes.site_id IN' => $japanids])->hydrate(false)->toArray();
                //$resulthexid = $this->Recipes->find('list', ['keyField' => 'toolid', 'valueField' => 'hexid'])->select(['toolid' => 'Tools.id','hexid' => 'Tools.hex_id'])->where(['Recipes.recipe_process_type' => $processType['id'], 'Recipes.status' => 0, 'Tools.status' => 0])->group(['hexid'])->contain(['Tools'])->hydrate(false)->toArray();
                $processTypes[$k]['resulthexid'] = $resulthexid;
                $processTypes[$k]['resulttoolname'] = $resulttoolname;
                $processTypes[$k]['recipesLogicalRecipes'] = $recipesLogicalRecipes;
            }


            //$result = $this->RecipeParameters->find()->select(['RecipeParameters.recipe_id'])->where(['RecipeParameters.process_type_id' => $processTypes[0]['id'], 'Recipes.status' => 0])->contain(['Recipes'])->hydrate(false)->toArray();
            $result = $this->Recipes->find()->select(['recipe_id' => 'id'])->where(['recipe_process_type' => $processTypes[0]['id'], 'status' => 0])->hydrate(false)->toArray();
            //pr($this->RecipeParameters->find()->where(['RecipeParameters.process_type_id' => $processTypes[0]['id'],'recipe_type' => 0, 'Recipes.status' => 0])->contain(['Recipes'])->hydrate(false)->toArray());
            if (!empty($result)) {
                foreach ($result as $value) {
                    $recipeArray[] = $value['recipe_id'];
                }
                $recipeOptionList = $this->getRecipeHtmlList($recipeArray);
            }
        }

        //$user =array();
        //$user = $this->Users->find('list',['keyField' => 'id','valueField'=>function($row){return $row['first_name'].' '.$row['last_name'];}])->where(['business_unit' => $current_user['business_unit'],'id !=' => $current_user['id']])->hydrate(false)->toArray();


        $users = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                        return $row['first_name'] . ' ' . $row['last_name'];
                    }])->where(['business_unit' => $current_user['business_unit'], 'status' => 0, 'user_role_id' => 2])->hydrate(false)->toArray();

        $stakeholders = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                        return $row['first_name'] . ' ' . $row['last_name'];
                    }])->where(['id !=' => $current_user['id'], 'status' => 0])->hydrate(false)->toArray();

        $orderfor = $this->userOrderFor();
        if (!empty($order->stakeholder_users)) {
            $stake_users = json_decode($order->stakeholder_users);
        } else {
            $stake_users = "";
        }

        $condition['status !='] = 'cancelled_order';
        if ($current_user['user_role_id'] == 3) { // Internal Registrant
            //$options['Orders.department'] =  $current_user['department'];
            $condition['created_by'] = $current_user['id'];
        }
        //$allOrder = $this->Orders->find('all')->select(['request_id'=>'request_id'])->hydrate(false)->toArray();
        $allOrder = $this->Orders->find('list', ['valueField' => 'request_id'])->where($condition)->order(['Orders.request_id' => 'asc'])->toArray();
        //pr($allOrder);
        //$allOrder = $this->Orders->find('list',['valueField' => 'request_id','conditions' => ['id !=' => '10']])->toArray();
        if (empty($allOrder)) {
            $allOrder = '';
        }
//        if(in_array($selectedSites,$japan_id)){
//            $status = Configure::read('status_japan');
//        }else{
//            $status = Configure::read('status');
//        }
        
        $Users = $this->Users->find('all')->where(['status' => 0])->order(['Users.id' => 'desc'])->hydrate(false)->toArray();
        $this->loadModel('Groups');

        $GroupArray = $this->Groups->find('all')->where(['Groups.order_id =' => $id])->order(['Groups.id' => 'desc'])->hydrate(false)->toArray();

        $defaultgp[] = array('id' => 0, 'name' => $order['request_id']);
        $Groups = array_merge($defaultgp, $GroupArray);


        $topgroup_id = $defaultgp[0]['id'];
        $topgroupname = $defaultgp[0]['name'];
        $conn = ConnectionManager::get('default');
        $mta = WWW_ROOT . 'img/uploads/pdf/mta' . $id . '.pdf';
        $classification = WWW_ROOT . 'img/uploads/classification/classification_' . $id . '.xls';
        //$shipping = WWW_ROOT . 'img/uploads/shipping/shipping_' . $order->request_id . '.xlsx';
        $shipping = WWW_ROOT . 'img/uploads/shipping/' . $order->request_id . ' shipping_form.xlsx';
        /* $sql_postpone = 'SELECT m.*,concat(sender.first_name," ",sender.last_name) senderName ,concat(receiver.first_name," ",receiver.last_name) receiverName FROM (SELECT DISTINCT * FROM messages WHERE (messages.sender_id="'.$userid.'" OR messages.receiver_id="'.$userid.'") ORDER BY id DESC) as m  INNER join users sender ON m.sender_id=sender.id INNER join users receiver ON m.receiver_id=receiver.id
          GROUP BY m.sender_id'; */
        $this->loadModel('OrderViews');
        $order_views = $this->OrderViews->find()->contain(['Users'])->where(['order_id' => $id])->order(['id' => 'DESC'])->hydrate(false)->toArray();

        $sql_postpone = 'SELECT m.id,m.sender_id,m.receiver_id,m.message,m.is_read,m.status,m.created_on,Concat(sender.first_name," ",sender.last_name) as senderName FROM messages m INNER JOIN users sender ON m.sender_id=sender.id WHERE m.group_id = "' . $topgroup_id . '" AND m.order_id = "' . $id . '" ORDER BY m.id';


        $stmt = $conn->execute($sql_postpone);
        $Messages = $stmt->fetchAll('assoc');

        $endrecord = end($Messages);
        $lastmsgid = $endrecord['id'];
        $sender_id = $userid;
        $group_id = $topgroup_id;
        $allUsers = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                        return $row['first_name'] . ' ' . $row['last_name'];
                    }])->hydrate(false)->toArray();
        
        //echo count($allOrder);

         
        $order_sequence = $order->current_orders;     // commented for live
        $approver_manager_name = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
            return $row['first_name'] . ' ' . $row['last_name'];
        }])->where(['id =' => $approver_manager])->hydrate(false)->toArray();
        $page = "edit";
        $confidential = Configure::read('confidential_level');
        $site_url = Configure::read('site_url');
        $orderForEmail = '';
        if(isset($order->created_by)){
            $order_4_user = $this->Users->get($order->created_by);
             
            $orderForEmail = ($order_4_user && isset($order_4_user->email))?$order_4_user->email:'';
        }
        
        $this->set(compact('current_user','requireDocumentArray','approver_manager','statusIndexCurrent','status_index','selectedSites','orderSiteStatus','project_code_required','selectedSitesUser','site_processingcost','japan_id','japanids','show_wafer_type','userRole', 'shipping', 'pending_wafer_status', 'order_notes', 'documents', 'allUsers', 'order_history', 'order_views', 'waferprovidedval', 'allOrder', 'mta', 'classification', 'engineer_in_charge', 'enginner_name', 'enginner_id', 'internal_registrant_status', 'cancellation_status', 'order_history_revision', 'noncharge_status', 'checkpermission', 'orderclass', 'status', 'Groups', 'userid', 'topgroupname', 'Users', 'lastmsgid', 'group_id', 'sender_id', 'Messages', 'confirmation', 'page', 'confidential', 'orderfor', 'site_url', 'splitByOrder', 'splitByLot', 'recipe_list', 'order', 'stake_users', 'stakeholders', 'users', 'lot_count', 'wafer_details', 'order_details', 'processTypes', 'recipeOptionList', 'projectCode', 'bu_unit','refer_url','approver_manager_name','order_sequence','userPhone','orderForEmail'));
        $this->set('_serialize', ['order']);
    }

    public function editView($id = null) {

        $order = $this->Orders->get($id, [
            'contain' => ['WaferTypesLeft']
        ]);

        $current_user = $this->Auth->user();
        if (($current_user['user_role_id'] == 3) && ($order->created_by != $current_user['id'])) {
           //$this->redirect(['controller' => 'dashboard', 'action' => 'index']);
           $this->redirect(['controller'=>'NewsAnnouncements','action' => 'index']);
        }
        $actualorder = 0;
        $this->loadModel('Recipes');
        $this->loadModel('Tools');
        $this->loadModel('Users');
        $userid = $this->Auth->user('id');
        $userRole = $current_user['user_role_id'];
        $prev_document = $order->document;
        $created_for_user = $order->created_by;
        $created_for_whom = $order->user_session_id;
        $last_request = $order->request_id;
        $wafer_type = $order->wafer_type;
        $olddept = '';
        if (!empty($order->department) && isset($order->department)) {
            $olddept = $this->getDepartment($order->department);
        }
        $confirmation = 0;
        if ($order->status) {
            $cofimation_status_array = Configure::read('cofimation_status_array');
            if (in_array($order->status, $cofimation_status_array)) {
                $confirmation = 1;
            } else {
                $confirmation = 0;
            }
        }
        if ($this->request->is(['patch', 'post', 'put'])) {
            $lot_counts = $this->getCountFieldCount($this->request->data, 'note');
            $order = $this->Orders->patchEntity($order, $this->request->getData(), ['validate' => 'update']);
            if (empty($order->errors())) {

                $created_for = (isset($this->request->data['user_session_id'])) ? $this->request->data['user_session_id'] : "";
                //pr($created_for); die;
                if (!empty($created_for) && ($created_for != $created_for_user)) {
                    $order->created_by = $created_for;
                    $order->user_session_id = $userid;
                    $request_status = Configure::read('change_request_status');
                    $userdata = $this->Users->get($created_for);
                    if (!empty($userdata->department)) {
                        $departmentDetail = $this->getDepartment($userdata->department);
                        if (!empty($departmentDetail['id'])) {
                            $order->department = $departmentDetail['id'];
                            if (in_array($order->status, $request_status)) {
                                $ordertotal = (isset($departmentDetail['last_order_count'])) ? $departmentDetail['last_order_count'] : 0;
                                $last_count = str_pad($ordertotal + 1, 3, '0', STR_PAD_LEFT);
                                $requestId = $departmentDetail['successor_flag'] . '-' . $last_count;
                                $department = $this->Departments->get($departmentDetail['id'], [
                                    'contain' => []
                                ]);
                                $department = $this->Departments->patchEntity($department, $this->request->getData());
                                $department->last_order_count = $last_count;
                                $department->modified_by = $current_user['id'];
                                $department = $this->Departments->save($department);
                                $order->request_id = $requestId;
                                if (!empty($olddept) && !empty($olddept['successor_flag'])) {
                                    $count = $this->checkMaxCountDepart($olddept['id'], $olddept['last_order_count'], $olddept['successor_flag'], $last_request);
                                }
                            }
                        }
                    }
                } else {
                    $order->created_by = $created_for_user;
                    $order->user_session_id = $created_for_whom;
                }
                //echo "fdfdfdfd"; die;
                /*                                                                                                                 * **   Document Upload   *** */
                if ($current_user['user_role_id'] != 3) {
                    if (!empty($this->request->getData('order_chargeable')) && $this->request->getData('order_chargeable') == 'on') {
                        $order->order_chargeable = 1;
                        $order->financial_asset_flag = 1;
                        $order->profit_asset_flag = 1;
                    } else {
                        $order->order_chargeable = 0;
                        $order->financial_asset_flag = 0;
                        $order->profit_asset_flag = 0;
                    }
                }
                $document_file = $this->request->data['file'];
                $docname = $document_file['name'];
                $docname = preg_replace('/[^a-zA-Z0-9-_\.]/','',$docname);
                if (!$docname && !$prev_document) {
                    $this->Flash->error(__('Please upload structure image.'));
                    return $this->redirect(['action' => 'edit', $id]);
                }

                $fileUploaded = 0;
                $allowed = array('png', 'jpg', 'jpeg');
                $ext = strtolower(pathinfo($docname, PATHINFO_EXTENSION));
                if (!empty($docname)) {
                    if (in_array($ext, $allowed)) {
                        if ($document_file['error'] == 0) {
                            if (!file_exists(WWW_ROOT . 'img/uploads/orders/')) {
                                mkdir('img/uploads/orders/', 0755, true);
                            }
                            if (move_uploaded_file($document_file['tmp_name'], WWW_ROOT . 'img/uploads/orders/' . $userid . "_" . time() . "_" . $docname)) {
                                $fileUploaded = 1;
                            }
                            $order->document = $userid . "_" . time() . '_' . $docname;
                        } else {
                            $order->document = '';
                        }
                    } else {
                        $this->Flash->error(__('Document Format should be (JPG,PNG,JPEG). Please Try Again.'));
                        return $this->redirect(['action' => 'index']);
                    }
                } else {
                    $order->document = $prev_document;
                }
                /*                                                                                                                 * **   Document Upload   *** */

                if (!empty($this->request->getData('stakeholder_users'))) {
                    $stakeusers = json_encode($this->request->getData('stakeholder_users'));
                    $order->stakeholder_users = $stakeusers;
                }
                $order->modified_by = $userid;

                //$lot_counts = count($this->request->getData('wafer1'));
                $wafer_counts = 0;
                for ($sl = 1; $sl <= 25; $sl++) {
                    $slots = "slot" . $sl;
                    $checkslot = $this->request->getData($slots);
                    if (isset($checkslot) && !empty($checkslot)) {
                        for ($lc = 1; $lc <= $lot_counts; $lc++) {
                            if (!empty($checkslot[$lc]) && isset($checkslot[$lc])) {
                                $wafer_counts++;
                            }
                        }
                    }
                }

                $checkrecipe = $this->request->getData();
                $is_wafer_required = 0;
                for ($rs = 1; $rs <= $lot_counts; $rs++) {
                    if (!empty($checkrecipe["recipe" . $rs])) {
                        $total_rec = count($checkrecipe["recipe" . $rs]);
                        if ($total_rec > 0) {
                            for ($rcs = 0; $rcs < $total_rec; $rcs++) {
                                if ($checkrecipe["recipe" . $rs][$rcs] != 0) {
                                    $recipe = $this->Recipes->find()->where(['id' => $checkrecipe["recipe" . $rs][$rcs]])->hydrate(false)->first();
                                    if (!empty($recipe['is_wafer']) && $recipe['is_wafer'] == 1) {
                                        $is_wafer_required = 1;
                                    }
                                }
                            }
                        }
                    }
                }
                if ($is_wafer_required == 1) {
                    $wafer_counts++;
                }


                $order->wafer_count = $wafer_counts;

                //            echo $wafer_type ."!=". $this->request->getData('wafer_type');
                $order->wafer_type = $this->request->getData('wafer_type');
                if ($wafer_type != $this->request->getData('wafer_type')) {
                    $order->wafer_cost = $this->getWaferCost($this->request->getData('wafer_type'));
                }
                if ($this->request->getData('wafer_provided_by') == 0) {
                    $order->wafer_type = '';
                }
                //            print_r($order);exit;
                if (count($this->request->data['stakeholderss']) > 0 && !empty($this->request->data['stakeholderss'])) {
                    $order->stakeholders = implode(",", array_filter($this->request->data['stakeholderss']));
                }

                if (!empty($this->request->data['save_progress'])) {
                    $order->status = "draft_order";
                }
                if (!empty($this->request->data['send_order'])) {
                    if ($order->status == 'draft_order') {
                        $actualorder = 1;
                        $order->status = "pending_wafer_service_approval";
                    }
                }
                $order_update = $this->Orders->save($order);

                if ($order_update) {

                    if (!empty($id)) {
                        $this->loadModel('OrderLotDetails');
                        $this->loadModel('WaferDetails');
                        $this->loadModel('OrderDetails');
                        $this->loadModel('Notifications');
                        $this->OrderLotDetails->deleteAll(['order_id' => $id]);
                        $this->WaferDetails->deleteAll(['order_id' => $id]);
                        $this->OrderDetails->deleteAll(['order_id' => $id]);


                        /*                                                                                                                         * * Notification Added ** */
                        $notifications = $this->Notifications->newEntity();
                        $notifications_add = $this->Notifications->patchEntity($notifications, $this->request->getData());
                        $notifications_add->action = "order_update";
                        $notifications_add->order_id = $id;
                        $notifications_add->created_by = $userid;
                        $this->Notifications->save($notifications_add);
                        /*                                                                                                                         * * Notification Added ** */

                        //pr($order_update);
                        $orderid = $id;
                        //$lot_count = count($order_update['wafer1']);
                        $lot_count = $lot_counts;
                        if ($lot_count > 0) {
                            for ($i = 1; $i <= $lot_count; $i++) {

                                $order_lot_detail = $this->OrderLotDetails->newEntity();
                                $order_lot_detail_add = $this->OrderLotDetails->patchEntity($order_lot_detail, $this->request->getData());
                                $order_lot_detail_add->order_id = $orderid;
                                $order_lot_detail_add->lot_id = "Lot-" . $i;
                                $order_lot_detail_add->updated = 1;
                                for ($j = 1; $j <= 25; $j++) {
                                    if (isset($this->request->data['enabledslots' . $j])) {
                                        $slotenabled = $this->request->data['enabledslots' . $j];
                                        $slotenabled_value = isset($slotenabled[$i]) ? 1 : 0;
                                        $column = "es" . $j;
                                        $order_lot_detail_add->$column = $slotenabled_value;
                                    }
                                }
                                $order_detail = $this->OrderLotDetails->save($order_lot_detail_add);

                                $order_detail_id = $order_detail->id;
                                if (!empty($order_detail_id)) {
                                    $wafer_detail = $this->WaferDetails->newEntity();
                                    $wafer_detail_add = $this->WaferDetails->patchEntity($wafer_detail, $this->request->getData());
                                    $wafer_detail_add->order_id = $orderid;
                                    $wafer_detail_add->order_lot_details_id = $order_detail_id;
                                    for ($j = 1; $j <= 25; $j++) {

                                        $data = $order_update['wafer' . $j];

                                        $wafer_value = isset($data[$i - 1]) ? $data[$i - 1] : "";
                                        //echo $wafer_value; die;
                                        $col = "w" . $j;
                                        $wafer_detail_add->$col = $wafer_value;
                                    }
                                    $wafer_details = $this->WaferDetails->save($wafer_detail_add);
                                }


                                $lot_recipe_count = count($order_update['recipe' . $i]);
                                if ($lot_recipe_count > 0) {
                                    $recipe_start = 0;

                                    for ($k = 1; $k <= $lot_recipe_count; $k++) {

                                        $recipe_id = $order_update['recipe' . $i];
                                        $note_id = $order_update['note' . $i];
                                        $toolcost = $this->request->getData('tool_cost' . $i);
                                        $order_detail = $this->OrderDetails->newEntity();
                                        $order_detail_add = $this->OrderDetails->patchEntity($order_detail, $this->request->getData());
                                        $order_detail_add->order_lot_details_id = $order_detail_id;
                                        $order_detail_add->order_id = $orderid;
                                        if (!empty($toolcost[$recipe_start])) {
                                            $order_detail_add->tool_cost = $toolcost[$recipe_start];
                                        } else {
                                            $order_detail_add->tool_cost = 0;
                                            /*
                                             * This code for condition if tool cost  accidentally updated 0

                                              if (($recipe_id[$recipe_start] != 0) && !empty($recipe_id[$recipe_start])) {
                                              $recipe = $this->Recipes->get($recipe_id[$recipe_start]);
                                              if (!empty($recipe->tool_id)) {
                                              //$tool = $this->Tools->get($recipe->tool_id);
                                              $order_detail_add->tool_cost = $this->getRecipeCostWithDependent($recipe->id); //$tool->cost;
                                              } else {
                                              $order_detail_add->tool_cost = 0;
                                              }
                                              } else {
                                              $order_detail_add->tool_cost = 0;
                                              }
                                             *
                                             */
                                        }
                                        // edit
                                        //Work Here Nitesh
                                        if (empty($recipe_id[$recipe_start]) && !empty($note_id[$recipe_start])) {

                                            $Recipes = $this->Recipes->newEntity();
                                            $Recipes->recipe_name = '';
                                            $Recipes->business_unit_id = $this->Auth->user("business_unit");
                                            $Recipes->department_id = $this->Auth->user("department");
                                            $Recipes->status = 3;
                                            $Recipes->recipe_type = 2;
                                            //$Recipes->recipe_note = $this->request->data("userNote");
                                            $Recipes->recipe_process_type = (isset($this->request->data['process_parameter'])) ? $this->request->data['process_parameter'] : 0;
                                            $Recipes->created_by = $this->Auth->user("id");
                                            $Recipes->created = date("Y-m-d H:i:s");
                                            $this->Recipes->save($Recipes);
                                            $receipe_id = $Recipes->id;

                                            $modelArray = array('RecipeParameters', 'RecipeParameterValues', 'RecipeDependentIds');
                                            $historyData = $this->History->fetchHistoryData('Recipes', $receipe_id, 'id', $modelArray);
                                            if ($historyData) {
                                                $this->History->saveHistoryDatas($receipe_id, $historyData, 'RecipeHistory', 'recipe_id', 'recipe_parameters', 'recipe_parameter_values', 'recipe_dependent_ids', 'RecipeParameterHistory', 'RecipeParameterValueHistory', 'RecipeDependentIdHistory');
                                            }

                                            //                                    if($receipe_id){
                                            //                                        $result['receipe_name'] = '';
                                            //                                        $result['id'] = $receipe_id;
                                            //                                        $result['userNote'] = $this->request->data("userNote");
                                            //                                        echo json_encode($result);
                                            //                                    }
                                        } else {
                                            $receipe_id = $recipe_id[$recipe_start];
                                        }

                                        $order_detail_add->recipe_id = $receipe_id;
                                        $order_detail_add->note = $note_id[$recipe_start];
                                        for ($s = 1; $s <= 25; $s++) {
                                            $slot = "slot" . $s;
                                            $slot_value = "s" . $s;

                                            $slot_array = $order_update[$slot];

                                            if (!empty($slot_array) && !empty($slot_array[$i]) && !empty($slot_array[$i][$k])) {
                                                $order_detail_add->$slot_value = 1;
                                            } else {
                                                $order_detail_add->$slot_value = 0;
                                            }
                                        }
                                        $order_detail_save = $this->OrderDetails->save($order_detail_add);
                                        $this->saveDependentRecipes($order_detail_save->id);
                                        $recipe_start++;
                                    }
                                }
                            }
                            $this->orderProcessingCompleteDate($id, 'modified');
                            $this->updateWaferProcessingCost($id);

                            /*                                                                                                                             * ** GET EMAILS LIST FOR ORDER CONVERSATIONS *** */

                            if ($actualorder == 1) {
                                $site_url = Configure::read('site_url');
                                $this->loadModel('Users');
                                $this->loadModel('Notifications');
                                $userdetails = $this->Users->get($userid);
                                $confirm_url = Router::url(['controller' => 'orders', 'action' => 'edit'], TRUE) . '/' . $id;

                                $select_buid = ($current_user['business_unit']) ? $current_user['business_unit'] : 1;
                                $mails = array();
                                if ($order_update->engineer_in_charge) {
                                    //$useremail = $this->Users->find()->select('email')->where(['id'=> $order_update->engineer_in_charge])->hydrate(false)->toArray();
                                    if ($order_update->engineer_in_charge != $current_user['id']) {
                                        $engg_email = $this->Users->find()->select('email')->where(['id' => $order_update->engineer_in_charge, 'status' => 0])->hydrate(false)->toArray();
                                        if(!empty($engg_email))
                                        {
                                            $mails[] = $engg_email[0]['email'];
                                        }
                                    }
                                    $useremail = $this->Users->find()->select('email')->where(['id !=' => $current_user['id'], 'status' => 0, 'business_unit' => $select_buid, 'user_role_id IN' => [1]])->hydrate(false)->toArray();
                                } else {
                                    //$useremail[]['email'] = Configure::read('email.from_email');
                                    //$mails[] = Configure::read('email.from_email');
                                    $useremail = $this->Users->find()->select('email')->where(['id !=' => $current_user['id'], 'status' => 0, 'business_unit' => $select_buid, 'user_role_id IN' => [1]])->hydrate(false)->toArray();
                                }
                                //$useremail = $this->Users->find()->select('email')->where(['id !='=>$current_user['id'],'status'=>0,'business_unit' => $select_buid,'user_role_id IN' => [1,2]])->hydrate(false)->toArray();
                                if (!empty($useremail)) {
                                    $useremail = array_column($useremail, 'email');
                                }
                                if (!empty($useremail)) {
                                    foreach ($useremail as $arrs) {
                                        if (filter_var($arrs, FILTER_VALIDATE_EMAIL)) {
                                            $mails[] = $arrs;
                                        }
                                    }

                                    $this->printOrder($id);
                                    $filePath = WWW_ROOT . "img/uploads/print_order/order" . $id . ".pdf";
                                    if (file_exists($filePath)) {
                                        $attachement = $filePath;
                                    } else {
                                        $attachement = "";
                                    }
                                    $this->newOrderEmail($id, $mails, $attachement);
                                }

                                /*                                                                                                                                 * * Notification Added ** */
                                $notifications = $this->Notifications->newEntity();
                                $notifications_add = $this->Notifications->patchEntity($notifications, $this->request->getData());
                                $notifications_add->action = "new_order";
                                $notifications_add->order_id = $id;
                                $notifications_add->created_by = $userid;
                                $this->Notifications->save($notifications_add);
                                /*                                                                                                                                 * * Notification Added ** */
                            }
                            /*                                                                                                                             * *** GET EMAILS LIST FOR ORDER CONVERSATIONS **** */

                            $modelArray = array('OrderLotDetails', 'WaferDetails', 'OrderDetails', 'RequiredDocuments', 'OrderNotes');
                            $historyData = $this->History->fetchHistoryData('Orders', $id, 'id', $modelArray);


                            if ($historyData) {
                                $this->History->saveHistoryData($id, $historyData, 'OrderHistory', 'order_id', 'order_lot_details', 'wafer_details', 'order_details', 'OrderLotDetailHistory', 'WaferDetailHistory', 'OrderDetailHistory', 'order_lot_details_id', 'required_documents', 'RequiredDocumentHistory', 'order_notes', 'OrderNoteHistory');
                                //$this->History->saveHistoryData($id,$historyData,'OrderHistory','order_id');
                            }

                            $this->Flash->success(__('The order has been saved.'));
                            return $this->redirect(['action' => 'index']);
                        }
                    }
                }
                $this->Flash->error(__('The order could not be saved. Please, try again.'));
                return $this->redirect(['action' => 'edit', $id]);
            } else {
                $this->Flash->error(__('The order could not be saved. Please, try again.'));
                return $this->redirect(['action' => 'edit', $id]);
            }
        }
        $this->loadModel('Users');
        //$user =array();
        //$user = $this->Users->find('list',['keyField' => 'id','valueField'=>function($row){return $row['first_name'].' '.$row['last_name'];}])->where(['business_unit' => $current_user['business_unit'],'id !=' => $current_user['id']])->hydrate(false)->toArray();


        $users = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                        return $row['first_name'] . ' ' . $row['last_name'];
                    }])->where(['business_unit' => $current_user['business_unit'], 'id !=' => $current_user['id']])->hydrate(false)->toArray();

        $this->loadModel('OrderLotDetails');
        $order_lots = $this->OrderLotDetails->find()->where(['order_id' => $id])->order(['id'])->hydrate(false)->toArray();
        $lot_count = $order_lots;

        $this->loadModel('WaferDetails');
        $wafer_details = $this->WaferDetails->find()->where(['order_id' => $id])->order(['id'])->hydrate(false)->toArray();


        $this->loadModel('OrderDetails');
        $order_details = $this->OrderDetails->find('all', ['contain' => ['RecipesLeft' => function($q) {
                            return $q->contain(['Tools']);
                        }]])->where(['order_id' => $id, 'dependent_id' => 0])->order(['OrderDetails.id'])->hydrate(false)->toArray();

        $splitByOrder = $this->getSplitOrderWise($id);
        $splitByLot = $this->getSplitLotWise($id);
        //pr($splitByOrder);
        //pr($splitByLot); exit;
        $recipe_list = $this->OrderDetails->find('list', ['keyField' => 'RecipesLeft.id', 'valueField' => 'RecipesLeft.recipe_name'])->select(['RecipesLeft.id', 'RecipesLeft.recipe_name'])->contain(['RecipesLeft'])->where(['order_id' => $id])->order(['OrderDetails.id'])->hydrate(false)->toArray();
        if (is_array($recipe_list)) {
            $recipe_list = array_unique($recipe_list);
        }

        $this->loadModel('Users');
        $this->loadModel('ProcessType');
        $this->loadModel('ProcessParameters');
        $this->loadModel('RecipeParameters');

        //$processTypes = $this->ProcessType->find('all')->contain(['ProcessParameters', 'ProcessParameters.ProcessParameterValues'])->where(['status' => 0,'organization' => $current_user['business_unit']])->order(['process_type'])->hydrate(false)->toArray();
        $processTypes = $this->ProcessType->find('all')->contain(['ProcessParameters' => function($q) {
                        return $q->order(['id' => 'asc']);
                    }, 'ProcessParameters.ProcessParameterValues' => function($q) {
                        return $q->where(['ProcessParameterValues.status' => 0]);
                    }])->where(['ProcessType.status' => 0])->order(['process_type'])->hydrate(false)->toArray();

        $recipeOptionList = '';
        if (!empty($processTypes)) {
            $result = $this->RecipeParameters->find()->select(['RecipeParameters.recipe_id'])->where(['RecipeParameters.process_type_id' => $processTypes[0]['id'], 'Recipes.status' => 0])->contain(['Recipes'])->hydrate(false)->toArray();
            //pr($this->RecipeParameters->find()->where(['RecipeParameters.process_type_id' => $processTypes[0]['id'],'recipe_type' => 0, 'Recipes.status' => 0])->contain(['Recipes'])->hydrate(false)->toArray());
            if (!empty($result)) {
                foreach ($result as $value) {
                    $recipeArray[] = $value['recipe_id'];
                }
                $recipeOptionList = $this->getRecipeHtmlList($recipeArray);
            }
        }

        //$user =array();
        //$user = $this->Users->find('list',['keyField' => 'id','valueField'=>function($row){return $row['first_name'].' '.$row['last_name'];}])->where(['business_unit' => $current_user['business_unit'],'id !=' => $current_user['id']])->hydrate(false)->toArray();


        $users = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                        return $row['first_name'] . ' ' . $row['last_name'];
                    }])->where(['business_unit' => $current_user['business_unit'], 'status' => 0, 'user_role_id' => 2])->hydrate(false)->toArray();

        $stakeholders = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                        return $row['first_name'] . ' ' . $row['last_name'];
                    }])->where(['id !=' => $current_user['id'], 'status' => 0])->hydrate(false)->toArray();

        $orderfor = $this->userOrderFor();
        if (!empty($order->stakeholder_users)) {
            $stake_users = json_decode($order->stakeholder_users);
        } else {
            $stake_users = "";
        }
        //$allOrder = $this->Orders->find('all')->select(['request_id'=>'request_id'])->hydrate(false)->toArray();
        $allOrder = $this->Orders->find('list', ['valueField' => 'request_id'])->where(['status !=' => 'cancelled_order'])->toArray();
        //$allOrder = $this->Orders->find('list',['valueField' => 'request_id','conditions' => ['id !=' => '10']])->toArray();
        if (empty($allOrder)) {
            $allOrder = '';
        }

        //echo count($allOrder);
        $page = "edit";
        $confidential = Configure::read('confidential_level');
        $site_url = Configure::read('site_url');
        $this->set(compact('userRole', 'allOrder', 'confirmation', 'page', 'confidential', 'orderfor', 'site_url', 'splitByOrder', 'splitByLot', 'recipe_list', 'order', 'stake_users', 'stakeholders', 'users', 'lot_count', 'wafer_details', 'order_details', 'processTypes', 'recipeOptionList'));
        $this->set('_serialize', ['order']);
        $this->render('/Admin/Orders/edit_view');
    }

    public function existingFlow($id, $id_old = null) {
         
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $order = $this->Orders->get($id, [
            'contain' => ['WaferTypesLeft']
        ]);
        $site_url = Configure::read('site_url');
        $order->wafer_type = '';
        $this->loadModel('OrderLotDetails');
        $order_lots = $this->OrderLotDetails->find()->where(['order_id' => $id])->order(['id'])->hydrate(false)->toArray();
        $lot_count = $order_lots;

        $this->loadModel('WaferDetails');
        $wafer_details = $this->WaferDetails->find()->where(['order_id' => $id])->order(['id'])->hydrate(false)->toArray();
        $current_user = $this->Auth->user();
        $userRole = $current_user['user_role_id'];
        $this->loadModel('OrderDetails');
        //$order_details = $this->OrderDetails->find('all', ['contain' => ['RecipesLeft']])->where(['order_id' => $id, 'dependent_id' => 0])->order(['OrderDetails.id'])->hydrate(false)->toArray();
        $order_details = $this->OrderDetails->find('all', ['contain' => ['RecipesLeft', 'RecipesLeft.ToolsLeft']])->contain([
            'OrderLotDetails' => function($q){
                return $q->select(['lot_id'=>'OrderLotDetails.lot_id']);
            }
        ])->where(['OrderDetails.order_id' => $id, 'OrderDetails.dependent_id' => 0])->order(['OrderDetails.id'])->hydrate(false)->toArray();
        
        $return_data = '';
        $return_data = $this->updateOrderEnableDisableWafers($id, $order_lots, $order_details);
        if ($return_data) {             
            $order_lots = $this->OrderLotDetails->find()->where(['order_id' => $id])->order(['id'])->hydrate(false)->toArray();
            $lot_count = $order_lots;
            $order_details = $this->OrderDetails->find('all', ['contain' => ['RecipesLeft', 'RecipesLeft.ToolsLeft']])->where(['order_id' => $id, 'dependent_id' => 0])->order(['OrderDetails.id'])->hydrate(false)->toArray();
        }

        /** NEW CODE  */
        $order_lots_new = $this->OrderLotDetails->find()->contain([
            'OrderDetails' => function($q) use($id){
                return $q->contain(['RecipesLeft', 'RecipesLeft.ToolsLeft'])->where(['order_id' => $id,'OrderDetails.dependent_id'=>0]);
            }
            ])->where(['order_id' => $id])->order(['id'])->hydrate(false)->toArray();

        $order_lots_old = $this->OrderLotDetails->find()->contain([
            'OrderDetails' => function($q) use($id_old){
                return $q->contain(['RecipesLeft', 'RecipesLeft.ToolsLeft'])->where(['order_id' => $id_old,'OrderDetails.dependent_id'=>0]);
            }
            ])->where(['order_id' => $id_old])->order(['id'])->hydrate(false)->toArray();
        $old_order_array = [];
        $old_lot_array = [];        
        
        foreach($order_lots_old as $val){ 
            for($s=1; $s<=25; $s++){
                $old_lot_array[$val['lot_id']]['es'.$s] = $val['es'.$s];
            }            
            foreach($val['order_details'] as $v){
                $old_order_array[$val['lot_id']][] = $v;
            }
        }
        
        $max_lots_required = count($order_lots_old);
        $order_details = [];
        $x = 0;
        $lot_added_new = 0;
        foreach($order_lots_new as $vv){
            if($lot_added_new<$max_lots_required){
                foreach($vv['order_details'] as $k=>$v){
                     $order_details[$x] = $v;
                     /* if(isset($old_order_array[$vv['lot_id']][$k])){ */
                     if(isset($old_order_array[$vv['lot_id']])){
                        for($s=1; $s<=25; $s++){
                            //$order_details[$x]['s'.$s] = $old_order_array[$vv['lot_id']][$k]['s'.$s];
                            $order_details[$x]['s'.$s] = $old_lot_array[$vv['lot_id']]['es'.$s];
                        }              
                     }else{
                        // for($s=1; $s<=25; $s++){ 
                        //     if(isset($old_lot_array[$vv['lot_id']]['es'.$s])){
                        //         $old_lot_array[$vv['lot_id']]['es'.$s] = ($old_lot_array[$vv['lot_id']]['es'.$s]==0)?$v['s'.$s]:$old_lot_array[$vv['lot_id']]['es'.$s];
                        //     }else{
                        //         $old_lot_array[$vv['lot_id']]['es'.$s] = $v['s'.$s];
                        //     }                         
                        // }
                     }   
                     $x++;
                }
                $lot_added_new++;
            }
        }      
        
        if($lot_added_new<$max_lots_required){
            $new_starting_index =  $lot_added_new;
            foreach($order_lots_old as $kkkk=>$vv){
                
                if($kkkk>=$new_starting_index && $lot_added_new<=$max_lots_required){
                    foreach($vv['order_details'] as $k=>$v){
                         
                        $order_details[$x] = $v;
                        $x++;
                    }
                    $lot_added_new++;
                }
            }
        }
        
        $NewOrderLots = $lot_count;
        $lot_count = [];
        $x=0;
        $lot_added_new = 0;
         
        foreach($NewOrderLots as $k=>$v){ 
            if($lot_added_new<$max_lots_required){            
                $lot_count[$x] = $v;
                if(isset($old_lot_array[trim($v['lot_id'])])){
                    for($s=1; $s<=25; $s++){
                        $lot_count[$x]['es'.$s] = $old_lot_array[$v['lot_id']]['es'.$s];
                    }                 
                }
                $x++;
                $lot_added_new++;
            }
             
        } 
        if($lot_added_new<$max_lots_required){
            $new_starting_index =  $lot_added_new;
            foreach($order_lots_old as $kkkk=>$v){                
                if($kkkk>=$new_starting_index && $lot_added_new<=$max_lots_required){
                    $lot_count[$x] = $v;
                    if(isset($old_lot_array[trim($v['lot_id'])])){
                        for($s=1; $s<=25; $s++){
                            $lot_count[$x]['es'.$s] = $old_lot_array[$v['lot_id']]['es'.$s];
                        }                 
                    }
                    if(isset($lot_count[$x]['order_details'])){ unset($lot_count[$x]['order_details']);}
                    $x++;
                    $lot_added_new++;
                }
            }
        } 
         
        //echo '<pre>';
        //print_r($lot_count); exit;
        /** //NEW CODE  */
         

        $this->set(compact('order', 'site_url', 'lot_count', 'wafer_details', 'order_details', 'userRole'));

        $this->render('/Element/edit_lot_html');
    }
    
    public function existingFlowNewBackup($id, $id_old = null) {
         
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $order = $this->Orders->get($id, [
            'contain' => ['WaferTypesLeft']
        ]);
        $site_url = Configure::read('site_url');
        $order->wafer_type = '';
        $this->loadModel('OrderLotDetails');
        $order_lots = $this->OrderLotDetails->find()->where(['order_id' => $id])->order(['id'])->hydrate(false)->toArray();
        $lot_count = $order_lots;

        $this->loadModel('WaferDetails');
        $wafer_details = $this->WaferDetails->find()->where(['order_id' => $id])->order(['id'])->hydrate(false)->toArray();
        $current_user = $this->Auth->user();
        $userRole = $current_user['user_role_id'];
        $this->loadModel('OrderDetails');
        //$order_details = $this->OrderDetails->find('all', ['contain' => ['RecipesLeft']])->where(['order_id' => $id, 'dependent_id' => 0])->order(['OrderDetails.id'])->hydrate(false)->toArray();
        $order_details = $this->OrderDetails->find('all', ['contain' => ['RecipesLeft', 'RecipesLeft.ToolsLeft']])->contain([
            'OrderLotDetails' => function($q){
                return $q->select(['lot_id'=>'OrderLotDetails.lot_id']);
            }
        ])->where(['OrderDetails.order_id' => $id, 'OrderDetails.dependent_id' => 0])->order(['OrderDetails.id'])->hydrate(false)->toArray();
        
        $return_data = '';
        $return_data = $this->updateOrderEnableDisableWafers($id, $order_lots, $order_details);
        if ($return_data) {             
            $order_lots = $this->OrderLotDetails->find()->where(['order_id' => $id])->order(['id'])->hydrate(false)->toArray();
            $lot_count = $order_lots;
            $order_details = $this->OrderDetails->find('all', ['contain' => ['RecipesLeft', 'RecipesLeft.ToolsLeft']])->where(['order_id' => $id, 'dependent_id' => 0])->order(['OrderDetails.id'])->hydrate(false)->toArray();
        }

        /** NEW CODE  */
        $order_lots_new = $this->OrderLotDetails->find()->contain([
            'OrderDetails' => function($q) use($id){
                return $q->contain(['RecipesLeft', 'RecipesLeft.ToolsLeft'])->where(['order_id' => $id,'OrderDetails.dependent_id'=>0]);
            }
            ])->where(['order_id' => $id])->order(['id'])->hydrate(false)->toArray();

        $order_lots_old = $this->OrderLotDetails->find()->contain([
            'OrderDetails' => function($q) use($id_old){
                return $q->contain(['RecipesLeft', 'RecipesLeft.ToolsLeft'])->where(['order_id' => $id_old,'OrderDetails.dependent_id'=>0]);
            }
            ])->where(['order_id' => $id_old])->order(['id'])->hydrate(false)->toArray();
        $old_order_array = [];
        $old_lot_array = [];
         
        foreach($order_lots_old as $val){ 
            for($s=1; $s<=25; $s++){
                $old_lot_array[$val['lot_id']]['es'.$s] = $val['es'.$s];
            }            
            foreach($val['order_details'] as $v){
                $old_order_array[$val['lot_id']][] = $v;
            }
        }
        
        $max_lots_required = count($order_lots_old);
        $order_details = [];
        $x = 0;
        $lot_added_new = 0;
        foreach($order_lots_new as $vv){
            if($lot_added_new<$max_lots_required){
                foreach($vv['order_details'] as $k=>$v){
                     $order_details[$x] = $v;
                     /* if(isset($old_order_array[$vv['lot_id']][$k])){ */
                     if(isset($old_order_array[$vv['lot_id']])){
                        for($s=1; $s<=25; $s++){
                            //$order_details[$x]['s'.$s] = $old_order_array[$vv['lot_id']][$k]['s'.$s];
                            $order_details[$x]['s'.$s] = $old_lot_array[$vv['lot_id']]['es'.$s];
                        }              
                     }else{
                        // for($s=1; $s<=25; $s++){ 
                        //     if(isset($old_lot_array[$vv['lot_id']]['es'.$s])){
                        //         $old_lot_array[$vv['lot_id']]['es'.$s] = ($old_lot_array[$vv['lot_id']]['es'.$s]==0)?$v['s'.$s]:$old_lot_array[$vv['lot_id']]['es'.$s];
                        //     }else{
                        //         $old_lot_array[$vv['lot_id']]['es'.$s] = $v['s'.$s];
                        //     }                         
                        // }
                     }   
                     $x++;
                }
                $lot_added_new++;
            }
        }      
        
        if($lot_added_new<$max_lots_required){
            $new_starting_index =  $lot_added_new;
            foreach($order_lots_old as $kkkk=>$vv){
                
                if($kkkk>=$new_starting_index && $lot_added_new<=$max_lots_required){
                    foreach($vv['order_details'] as $k=>$v){
                         
                        $order_details[$x] = $v;
                        $x++;
                    }
                    $lot_added_new++;
                }
            }
        }
        
        $NewOrderLots = $lot_count;
        $lot_count = [];
        $x=0;
        $lot_added_new = 0;
         
        foreach($NewOrderLots as $k=>$v){ 
            if($lot_added_new<$max_lots_required){            
                $lot_count[$x] = $v;
                if(isset($old_lot_array[trim($v['lot_id'])])){
                    for($s=1; $s<=25; $s++){
                        $lot_count[$x]['es'.$s] = $old_lot_array[$v['lot_id']]['es'.$s];
                    }                 
                }
                $x++;
                $lot_added_new++;
            }
             
        } 
        if($lot_added_new<$max_lots_required){
            $new_starting_index =  $lot_added_new;
            foreach($order_lots_old as $kkkk=>$v){                
                if($kkkk>=$new_starting_index && $lot_added_new<=$max_lots_required){
                    $lot_count[$x] = $v;
                    if(isset($old_lot_array[trim($v['lot_id'])])){
                        for($s=1; $s<=25; $s++){
                            $lot_count[$x]['es'.$s] = $old_lot_array[$v['lot_id']]['es'.$s];
                        }                 
                    }
                    if(isset($lot_count[$x]['order_details'])){ unset($lot_count[$x]['order_details']);}
                    $x++;
                    $lot_added_new++;
                }
            }
        } 
         
        //echo '<pre>';
        //print_r($lot_count); exit;
        /** //NEW CODE  */
         

        $this->set(compact('order', 'site_url', 'lot_count', 'wafer_details', 'order_details', 'userRole'));

        $this->render('/Element/edit_lot_html');
    }
    public function existingFlowAddOrder($id) {
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $order = $this->Orders->get($id, [
            'contain' => ['WaferTypesLeft']
        ]);
        $site_url = Configure::read('site_url');
        $order->wafer_type = '';
        $this->loadModel('OrderLotDetails');
        $order_lots = $this->OrderLotDetails->find()->where(['order_id' => $id])->order(['id'])->hydrate(false)->toArray();
        $lot_count = $order_lots;

        $this->loadModel('WaferDetails');
        $wafer_details = $this->WaferDetails->find()->where(['order_id' => $id])->order(['id'])->hydrate(false)->toArray();
        $current_user = $this->Auth->user();
        $userRole = $current_user['user_role_id'];
        $this->loadModel('OrderDetails');
        //$order_details = $this->OrderDetails->find('all', ['contain' => ['RecipesLeft']])->where(['order_id' => $id, 'dependent_id' => 0])->order(['OrderDetails.id'])->hydrate(false)->toArray();
        $order_details = $this->OrderDetails->find('all', ['contain' => ['RecipesLeft', 'RecipesLeft.ToolsLeft']])->where(['order_id' => $id, 'dependent_id' => 0])->order(['OrderDetails.id'])->hydrate(false)->toArray();
        
        $return_data = '';
        $return_data = $this->updateOrderEnableDisableWafers($id, $order_lots, $order_details);
        if ($return_data) {
            $order_lots = $this->OrderLotDetails->find()->where(['order_id' => $id])->order(['id'])->hydrate(false)->toArray();
            $lot_count = $order_lots;
            $order_details = $this->OrderDetails->find('all', ['contain' => ['RecipesLeft', 'RecipesLeft.ToolsLeft']])->where(['order_id' => $id, 'dependent_id' => 0])->order(['OrderDetails.id'])->hydrate(false)->toArray();
        }
         

        $this->set(compact('order', 'site_url', 'lot_count', 'wafer_details', 'order_details', 'userRole'));

        $this->render('/Element/edit_lot_html');
    }
    public function existingFlow_old($id) {
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $order = $this->Orders->get($id, [
            'contain' => ['WaferTypesLeft']
        ]);
        $site_url = Configure::read('site_url');
        $order->wafer_type = '';
        $this->loadModel('OrderLotDetails');
        $order_lots = $this->OrderLotDetails->find()->where(['order_id' => $id])->order(['id'])->hydrate(false)->toArray();
        $lot_count = $order_lots;

        $this->loadModel('WaferDetails');
        $wafer_details = $this->WaferDetails->find()->where(['order_id' => $id])->order(['id'])->hydrate(false)->toArray();
        $current_user = $this->Auth->user();
        $userRole = $current_user['user_role_id'];
        $this->loadModel('OrderDetails');
        //$order_details = $this->OrderDetails->find('all', ['contain' => ['RecipesLeft']])->where(['order_id' => $id, 'dependent_id' => 0])->order(['OrderDetails.id'])->hydrate(false)->toArray();
        $order_details = $this->OrderDetails->find('all', ['contain' => ['RecipesLeft', 'RecipesLeft.ToolsLeft']])->where(['order_id' => $id, 'dependent_id' => 0])->order(['OrderDetails.id'])->hydrate(false)->toArray();
        
        $return_data = '';
        $return_data = $this->updateOrderEnableDisableWafers($id, $order_lots, $order_details);
        if ($return_data) {
            $order_lots = $this->OrderLotDetails->find()->where(['order_id' => $id])->order(['id'])->hydrate(false)->toArray();
            $lot_count = $order_lots;
            $order_details = $this->OrderDetails->find('all', ['contain' => ['RecipesLeft', 'RecipesLeft.ToolsLeft']])->where(['order_id' => $id, 'dependent_id' => 0])->order(['OrderDetails.id'])->hydrate(false)->toArray();
        }
         

        $this->set(compact('order', 'site_url', 'lot_count', 'wafer_details', 'order_details', 'userRole'));

        $this->render('/Element/edit_lot_html');
    }

    public function updateWaferProcessingCost($id) {
        try {
            $this->loadModel('OrderDetails');
            $slotArray = array();
            for ($i = 1; $i <= 25; $i++) {
                $slotArray[] = 's' . $i;
            }
            $slotString = implode('+', $slotArray);

            $recipe_list = $this->OrderDetails->find()->select(['Recipes.id', 'tool_cost', 'slot_sum' => "sum($slotString)", 'recipe_count' => "count('Recipes.id')", 'Tools.id', 'Tools.processing_time', 'Tools.wait_time', 'Tools.cost', 'Orders.created', 'Orders.modified', 'Orders.wafer_type'])->contain(['Recipes', 'Recipes.Tools', 'Orders'])->where(['order_id' => $id])->group(['Recipes.id'])->order(['OrderDetails.id'])->hydrate(false)->toArray();
            $costCalulationArray = array();
            if (!empty($recipe_list)) {
                foreach ($recipe_list as $value) {
                    $costCalulationArray[] = $value['slot_sum'] * $value['tool_cost'];
                }
            }
            $costCalulation = 0;
            if (!empty($costCalulationArray)) {
                $costCalulation = @array_sum($costCalulationArray);

//        echo $costCalulation;
//        pr($recipe_list);
//        pr($costCalulationArray);exit;

                $waferCost = 0;
                $order = $this->Orders->get($id);
                if (!empty($order->wafer_type) && !empty($order->wafer_cost)) {
                    $waferCost = $order->wafer_count * $order->wafer_cost;
                }

                $order->wafer_processing_cost = $costCalulation + $order->shipping_cost;
                //$order->wafer_processing_cost = $waferCost + $costCalulation + $order->shipping_cost;
                $this->Orders->save($order);
            }
        } catch (Exception $e) {

        }
    }

    public function orderProcessingCompleteDate($id, $byCreatedModified = 'created') {
        try {
            $this->loadModel('OrderDetails');
            $slotArray = array();
            for ($i = 1; $i <= 25; $i++) {
                $slotArray[] = 's' . $i;
            }
            $slotString = implode('+', $slotArray);

            $recipe_list = $this->OrderDetails->find()->select(['Recipes.id', 'slot_sum' => "sum($slotString)", 'recipe_count' => "count('Recipes.id')", 'Tools.id', 'Tools.processing_time', 'Tools.wait_time', 'Orders.created', 'Orders.modified'])->contain(['Recipes', 'Recipes.Tools', 'Orders'])->where(['order_id' => $id])->group(['Recipes.id'])->order(['OrderDetails.id'])->hydrate(false)->toArray();
            $timeCalulationArray = array();
            if (!empty($recipe_list)) {
                foreach ($recipe_list as $value) {
                    $timeCalulationArray[] = ($value['slot_sum'] * $value['recipe']['tool']['processing_time']) + ($value['recipe_count'] * $value['recipe']['tool']['wait_time']);
                }
            }
            if (!empty($timeCalulationArray)) {
                $timeInMinutes = @array_sum($timeCalulationArray) + $this->totalWaitingTime();
                if ($byCreatedModified == 'created') {
                    $completedDate = @$recipe_list[0]['order']['created']->modify('+' . $timeInMinutes . ' minutes')->format('Y-m-d');
                } else {
                    $completedDate = @$recipe_list[0]['order']['modified']->modify('+' . $timeInMinutes . ' minutes')->format('Y-m-d');
                }
//        echo $completedDate;
//        pr($recipe_list);exit;
//        $timeInDays = round(($timeInMinutes) ? ($timeInMinutes / 60) / 24 : 0, 0);
                //echo $completedDate; die; 2018-02-23
                $order = $this->Orders->get($id);
                if (!empty($order->desired_date)) {
                    $desired_date = date_format($order->desired_date, "Y-m-d");
                    if (($completedDate > $desired_date) && !empty($desired_date) && !empty($completedDate)) {
                        $order->expidite_flag = 1;
                    } else {
                        $order->expidite_flag = 0;
                    }
                }
                $order->processing_complete_date = $completedDate;
                $this->Orders->save($order);
            }
        } catch (Exception $e) {

        }
    }

    public function getToolHexId() {
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $this->loadModel('Recipes');
        $japan_id = Configure::read('japan_id');
        $recipeid = $this->request->data('recipeid');
        $rouwnumber = $this->request->data('rouwnumber');
        //$recipedata = $this->Recipes->find('list', ['keyField' => 'id', 'valueField' => 'hexid'])->select(['hexid' => 'Tools.hex_id', 'id' => 'Recipes.id'])->contain('Tools')->where(['Recipes.id' => $recipeid])->hydrate(false)->toArray();
        $recipedata = $this->Recipes->find()->select(['hexid' => 'Tools.hex_id','tool_name' => 'Tools.tool_name','id' => 'Recipes.id','site_id' => 'Recipes.site_id'])->contain('Tools')->where(['Recipes.id' => $recipeid])->hydrate(false)->toArray();
//        pr($recipedata);
//        die();
        $hexid = '';
        $toolname = '';
        foreach ($recipedata as $recipedatas) {
            $hexid = $recipedatas['hexid'];
            $toolname = $recipedatas['tool_name'];
//            $site_id = $recipedatas['site_id'];
//            if($japan_id){
//                foreach($japan_id as $k => $japan){
//                    if($japan == $site_id){
//                        $hexid = "";
//                    }
//                }
//            }
        };
        if (!empty($recipedata)) {
            $status['status'] = $hexid;
            $status['tool_name'] = $toolname;
            $status['rownumber'] = $rouwnumber;
            $recipedata = json_encode($status);
            $this->response->body($recipedata);
        } else {
            $status['status'] = "error";
            $status['tool_name'] = "error";
            $status['rownumber'] = $rouwnumber;
            $recipedata = json_encode($status);
            $this->response->body($recipedata);
        }
        return $this->response;
    }

    public function getSplitOrderWise($id) {
        $this->loadModel('OrderDetails');
        $finalSplits = $splitByOrder = $groupSlots = array();
        for ($i = 1; $i <= 25; $i++) {
            $groupSlots[] = "s" . $i;
        }
        $groupSlotsString = implode(',', $groupSlots);
        for ($i = 1; $i <= 25; $i++) {
            $selectArray = array('order_recipe_ids' => "GROUP_CONCAT(OrderDetails.recipe_id SEPARATOR '.')", 'order_detail_ids' => "GROUP_CONCAT(OrderDetails.id SEPARATOR '.')", 'recipe_name' => "CONCAT(" . $groupSlotsString . ")", 'minimum_id' => 'MIN(OrderDetails.id)');
            $finalSplits[] = $this->OrderDetails->find()->select($selectArray)->contain(['RecipesLeft'])->where(['OrderDetails.order_id' => $id, 's' . $i => 1])->group('s' . $i)->order(['minimum_id'])->hydrate(false)->toArray();
        }
        //$finalSplits = array_reduce($finalSplits, 'array_merge', array());
        //$finalSplits = array_unique($finalSplits,SORT_REGULAR);
        $count = 1;
        foreach ($finalSplits as $values) {
            if (!empty($values[0])) {
                //$splitByOrder[$values[0]['order_detail_ids']][] = $count;
                $splitByOrder[$values[0]['order_recipe_ids']][] = $count;
            }
            $count++;
        }
        return $splitByOrder;
    }

    public function getHistorySplitOrderWise($id) {
        $this->loadModel('OrderDetailHistory');
        $finalSplits = $splitByOrder = $groupSlots = array();
        for ($i = 1; $i <= 25; $i++) {
            $groupSlots[] = "s" . $i;
        }
        $groupSlotsString = implode(',', $groupSlots);
        for ($i = 1; $i <= 25; $i++) {
            $selectArray = array('order_recipe_ids' => "GROUP_CONCAT(OrderDetailHistory.recipe_id SEPARATOR '.')", 'order_detail_ids' => "GROUP_CONCAT(OrderDetailHistory.id SEPARATOR '.')", 'recipe_name' => "CONCAT(" . $groupSlotsString . ")", 'minimum_id' => 'MIN(OrderDetailHistory.id)');
            $finalSplits[] = $this->OrderDetailHistory->find()->select($selectArray)->contain(['RecipesLeft'])->where(['OrderDetailHistory.order_id' => $id, 's' . $i => 1])->group('s' . $i)->order(['minimum_id'])->hydrate(false)->toArray();
        }
        //$finalSplits = array_reduce($finalSplits, 'array_merge', array());
        //$finalSplits = array_unique($finalSplits,SORT_REGULAR);
        $count = 1;
        foreach ($finalSplits as $values) {
            if (!empty($values[0])) {
                //$splitByOrder[$values[0]['order_detail_ids']][] = $count;
                $splitByOrder[$values[0]['order_recipe_ids']][] = $count;
            }
            $count++;
        }
        return $splitByOrder;
    }

    public function getSplitLotWise($id) {
        $this->loadModel('OrderDetails');
        $finalSplits = $splitByOrder = $groupSlots = array();
        for ($i = 1; $i <= 25; $i++) {
            $groupSlots[] = "s" . $i;
        }
        $groupSlotsString = implode(',', $groupSlots);
        for ($i = 1; $i <= 25; $i++) {
            $selectArray = array('order_recipe_ids' => "GROUP_CONCAT(OrderDetails.recipe_id SEPARATOR '.')", 'order_detail_ids' => "GROUP_CONCAT(OrderDetails.id SEPARATOR '.')", 'recipe_name' => "CONCAT(" . $groupSlotsString . ")", 'minimum_id' => 'MIN(OrderDetails.id)', 'lot_id' => 'OrderDetails.order_lot_details_id');
            $finalSplits[] = $this->OrderDetails->find()->select($selectArray)->contain(['RecipesLeft'])->where(['OrderDetails.order_id' => $id, 's' . $i => 1])->group(['s' . $i, 'order_lot_details_id'])->order(['minimum_id'])->hydrate(false)->toArray();
        }
        //$finalSplits = array_reduce($finalSplits, 'array_merge', array());
        //$finalSplits = array_unique($finalSplits,SORT_REGULAR);
//        pr($finalSplits);
        $count = 1;
        foreach ($finalSplits as $values) {
            foreach ($values as $value) {
                if (!empty($value)) {
                    //$splitByOrder[$value['lot_id']][$value['order_detail_ids']][] = $count;
                    $splitByOrder[$value['lot_id']][$value['order_recipe_ids']][] = $count;
                }
            }
            $count++;
        }
        return $splitByOrder;
    }

    public function getHistorySplitLotWise($id) {
        $this->loadModel('OrderDetailHistory');
        $finalSplits = $splitByOrder = $groupSlots = array();
        for ($i = 1; $i <= 25; $i++) {
            $groupSlots[] = "s" . $i;
        }
        $groupSlotsString = implode(',', $groupSlots);
        for ($i = 1; $i <= 25; $i++) {
            $selectArray = array('order_recipe_ids' => "GROUP_CONCAT(OrderDetailHistory.recipe_id SEPARATOR '.')", 'order_detail_ids' => "GROUP_CONCAT(OrderDetailHistory.id SEPARATOR '.')", 'recipe_name' => "CONCAT(" . $groupSlotsString . ")", 'minimum_id' => 'MIN(OrderDetailHistory.id)', 'lot_id' => 'OrderDetailHistory.order_lot_details_id');
            $finalSplits[] = $this->OrderDetailHistory->find()->select($selectArray)->contain(['RecipesLeft'])->where(['OrderDetailHistory.order_id' => $id, 's' . $i => 1])->group(['s' . $i, 'order_lot_details_id'])->order(['minimum_id'])->hydrate(false)->toArray();
        }
        //$finalSplits = array_reduce($finalSplits, 'array_merge', array());
        //$finalSplits = array_unique($finalSplits,SORT_REGULAR);
//        pr($finalSplits);
        $count = 1;
        foreach ($finalSplits as $values) {
            foreach ($values as $value) {
                if (!empty($value)) {
                    //$splitByOrder[$value['lot_id']][$value['order_detail_ids']][] = $count;
                    $splitByOrder[$value['lot_id']][$value['order_recipe_ids']][] = $count;
                }
            }
            $count++;
        }
        return $splitByOrder;
    }

    /**
     * Edit method
     *
     * @param string|null $id Order id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function reorder($id = null) 
    {
        $order = $this->Orders->get($id, [
            'contain' => ['WaferTypesLeft','Users']
        ]);
        
        $current_user = $this->Auth->user();
        if (($current_user['user_role_id'] == 3) && ($order->created_by != $current_user['id'])) {
            //$this->redirect(['controller' => 'dashboard', 'action' => 'index']);
            //$this->redirect(['controller'=>'NewsAnnouncements','action' => 'index']); 
        }
        $this->loadModel('Recipes');
        $this->loadModel('Tools');
        $orders = $this->Orders->newEntity();
        $userid = $this->Auth->user('id');
        $created_by = $this->Auth->user('id');
        $prev_document = $order->document;
        $this->loadModel('Users');
        $this->loadModel('BusinessUnits');
        $this->loadModel('Roleusers');
        $businessUnitId = $this->Auth->user('business_unit');
        $billback_order_type = Configure::read('billback_order_type');
        $japan_id = Configure::read('japan_id');
        if($current_user['user_role_id'] == 3){
            $sites = $this->BusinessUnits->find()->select(['Sites.id','BusinessUnits.project_code_required'])->contain(['Sites'])->where(['BusinessUnits.id' => $businessUnitId])->hydrate(false)->first();
            $userdept_code = $this->Users->find()->select(['dept_code'])->where(['id =' => $userid])->first()->toArray();
        }else{
            $userdept_code = $order['user']['dept_code'];
            $sites = $this->BusinessUnits->find()->select(['Sites.id','BusinessUnits.project_code_required'])->contain(['Sites'])->where(['BusinessUnits.id' => $order->user->business_unit])->hydrate(false)->first();
        }
        $authusersites = $this->BusinessUnits->find()->select(['Sites.id','BusinessUnits.project_code_required'])->contain(['Sites'])->where(['BusinessUnits.id' => $businessUnitId])->hydrate(false)->first();
        $show_wafer_type = true;
        $selectedSites = '';
        $projectCode = false;
        $bu_unit = false;
        $project_code_required = $sites['project_code_required'];
        //$project_code_required = $order->order_type;
        $order = $this->Orders->get($id, [
            'contain' => ['WaferTypesLeft','Users'=>function($q) {
                return $q->select(['id','employee_id','business_unit']);
            }]
        ]);
//        $selectedSites = $order['site_id'];
//        if($japan_id[0] == $selectedSites){
//            $show_wafer_type = false;
//        }
        /*                                                                                                                         * **  RE-ORDER **** */

        if(!empty($sites)){
            $selectedSitesUser = $authusersites['site']['id'];
            if($sites['project_code_required'] == "0"){
                // $projectCode = true;
                //if($order['order_type'] == "0"){
                    $projectCode = true;
                //}
            }
//            if(!in_array($sites['site']['id'], $japan_id)){
//                $projectCode = false;
//            }else{
//                if($sites['project_code_required'] == "0"){
//                    $projectCode = true;
//                } 
//            }
            //$selectedSites = $sites['site']['id'];
            $selectedSites = $order->site_id;
            if($japan_id){
                foreach($japan_id as $k => $japan){
                    if($japan == $selectedSites){
                        $show_wafer_type = false;
                    }
                }
            }
            $this->loadModel('Bu');
            $bu_unit = $this->Bu->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['business_unit_id' => $order->user->business_unit , 'status'=>0])->hydrate(false)->toArray();
            //if($projectCode == false){
                if(empty($bu_unit)) {
                    $bu_unit[0] = 'None';
                }
            //}
        }
        $japanids = implode(',',$japan_id);
        /* * **  RE-ORDER **** */
        if ($this->request->is(['post'])) {
            //pr($this->request->data());
            $orderType = $this->request->data['order_type'];
            $lot_counts = $this->getCountFieldCount($this->request->data, 'note');
            if(!$lot_counts){
                $this->Flash->error(__('The order could not be saved. Please, try again.'));
                return $this->redirect(['action' => 'reorder',$id]);
            }
            $created_for = (isset($this->request->data['user_session_id'])) ? $this->request->data['user_session_id'] : "";
            if (!empty($created_for) && ($created_for != $userid)) {
                $userid = $created_for;
            }
            
            $fileUploaded = 0;
            $document_file = $this->request->data['file'];
            $docname = $document_file['name'];
            $docname = preg_replace('/[^a-zA-Z0-9-_\.]/','',$docname);
            $allowed = array('png', 'jpg', 'jpeg');
            $ext = strtolower(pathinfo($docname, PATHINFO_EXTENSION));

            if (!$docname && !$prev_document) {
                $this->Flash->error(__('Please upload structure image.'));
                return $this->redirect(['action' => 'reorder', $id]);
            }

            if (!empty($docname)) {
                if (in_array($ext, $allowed)) {
                    if ($document_file['error'] == 0) {
                        if (!file_exists(WWW_ROOT . 'img/uploads/orders/')) {
                            mkdir('img/uploads/orders/', 0755, true);
                        }
                        if (move_uploaded_file($document_file['tmp_name'], WWW_ROOT . 'img/uploads/orders/' . $userid . "_" . time() . "_" . $docname)) {
                            $fileUploaded = 1;
                        }
                        $this->request->data['document'] = $userid . "_" . time() . '_' . $docname;
                    } else {
                        $this->request->data['document'] = '';
                    }
                } else {
                    $this->Flash->error(__('Document Format should be (JPG,PNG,JPEG). Please Try Again.'));
                    return $this->redirect(['action' => 'index']);
                }
            } else {
                $this->request->data['document'] = $prev_document;
            }


            /*                                                                                                                             * ***** Upload File ******** */


            $order = $this->Orders->patchEntity($orders, $this->request->getData(), ['validate' => 'reorder']);
//            if(empty($this->request->getData('project_number')))
//            {
//                $order->order_type = 1;
//            }
//            else
//            {
//                $order_for = $this->request->getData('user_session_id');
//                $result = $this->getProjectCodeVal($order_for);
//                if ($result == 1)
//                {
//                    $order->order_type = 1;
//                    $order->project_number = "";
//                }
//                else
//                {
//                    $order->order_type = 0;  
//                }
//            }
            $order->created_by = $userid;

            $this->loadModel('Users');
            //$this->loadModel('BusinessUnits');
            $this->loadModel('Departments');
            $this->loadModel('ShippingCharges');
            $userDetail = $this->Users->find()->where(['id' => $userid])->hydrate(false)->first();
            $requesterEmail = '';
            if($current_user['id'] != $userDetail['id']){
                $requesterEmail = $userDetail['email'];
            }            
            $bu_id = $userDetail['business_unit'];
            $businessDetail = $this->BusinessUnits->find()->where(['id' => $bu_id])->hydrate(false)->first();
            $bu_abbr = $businessDetail['abbreviated_name'];
            $dp_id = $userDetail['department'];
            $departmentDetail = $this->Departments->find()->where(['id' => $dp_id])->hydrate(false)->first();
            $dp_abbr = $departmentDetail['abbreviated_name'];
            $order_total = $this->Orders->find()->hydrate(false)->toArray();

            $ordertotal = (isset($departmentDetail['last_order_count'])) ? $departmentDetail['last_order_count'] : 0;
            $last_count = str_pad($ordertotal + 1, 3, '0', STR_PAD_LEFT);
            $requestId = $departmentDetail['successor_flag'] . '-' . $last_count;

            $current_user = $this->Auth->user();
            $userRole = $current_user['user_role_id'];

            /** check and update request id and last order count */
            if($requestId && !empty($departmentDetail)){
                $requestId = $this->checkRequestId($departmentDetail, $requestId);
            }            
            /** check and update request id and last order count */
            
            $order->department = (isset($dp_id)) ? $dp_id : 0;
            $order->request_id = $requestId;
            if (!empty($this->request->getData('stakeholder_users'))) {
                $stakeusers = json_encode($this->request->getData('stakeholder_users'));
                $order->stakeholder_users = $stakeusers;
            }
            if (count($this->request->data['stakeholderss']) > 0 && !empty($this->request->data['stakeholderss'])) {
                $order->stakeholders = implode(",", array_filter($this->request->data['stakeholderss']));
            }
            $charges = $this->ShippingCharges->find()->where(['organization' => $bu_id])->first();
            if (!empty($charges->charge)) {
                $order->shipping_cost = $charges->charge;
            }
            $order->status = "pending_wafer_service_approval";
            /*if(in_array($orderType, $billback_order_type)){
                $rememberString = $this->Custom->generateRandomString(20);
                $order->arrover_string = $rememberString;
            }*/
            $order->user_session_id = $created_by;

            /*                                                                                                                             * * Wafer Count *** */

            //$lot_counts = count($this->request->getData('wafer1'));
            $wafer_counts = 0;
            for ($sl = 1; $sl <= 25; $sl++) {
                $slots = "slot" . $sl;
                $checkslot = $this->request->getData($slots);
                if (isset($checkslot) && !empty($checkslot)) {
                    for ($lc = 1; $lc <= $lot_counts; $lc++) {
                        if (!empty($checkslot[$lc]) && isset($checkslot[$lc])) {
                            $wafer_counts++;
                        }
                    }
                }
            }
            $checkrecipe = $this->request->getData();
            $is_wafer_required = 0;
            for ($rs = 1; $rs <= $lot_counts; $rs++) {
                if (!empty($checkrecipe["recipe" . $rs])) {
                    $total_rec = count($checkrecipe["recipe" . $rs]);
                    if ($total_rec > 0) {
                        for ($rcs = 0; $rcs < $total_rec; $rcs++) {
                            if ($checkrecipe["recipe" . $rs][$rcs] != 0) {
                                $recipe = $this->Recipes->find()->where(['id' => $checkrecipe["recipe" . $rs][$rcs]])->hydrate(false)->first();
                                if (!empty($recipe['is_wafer']) && $recipe['is_wafer'] == 1) {
                                    $is_wafer_required = 1;
                                }
                            }
                        }
                    }
                }
            }
            if ($is_wafer_required == 1) {
                $wafer_counts++;
            }
            $order->wafer_count = $wafer_counts;
            /** Wafer Count ** */
//            if (!empty($this->request->getData('wafer_type'))) {
//                $order->wafer_type = $this->request->getData('wafer_type');
//                $order->wafer_cost = $this->getWaferCost($this->request->getData('wafer_type'));
//            }
            if (!empty($this->request->getData('wafer_type')) &&  !in_array($this->request->getData('site_id'),$japan_id)) {
                $order->wafer_type = $this->request->getData('wafer_type');
                $order->wafer_cost = $this->getWaferCost($this->request->getData('wafer_type'));
            }
            if(in_array($this->request->getData('site_id'),$japan_id)){
                $order->wafer_provided_by = 0;
            }
            /** chahat- commented for live start*/
        /*    if(in_array($this->request->getData('site_id'), $japan_id)){
                $order_created_date = date("Y-m-d");
            //    print_r($current_order); die();
            $current_order = $this->Orders->find('all')->where(['Orders.site_id IN' => $japan_id,  'Orders.created LIKE' => '%'.trim($order_created_date).'%'])->order(['created' => 'desc'])->hydrate(false)->first();
        //    print_r($current_order); die();
                if(empty($current_order))
                {
                    $timestamp = strtotime($order_created_date);
                    $new_date = date("d/m/Y", $timestamp);
                    $order->current_orders = $new_date . "-1";
                }
                else
                {
                    $sequence = explode('-',$current_order['current_orders']);
                    $last_count = $sequence[1] +1 ;
                    $timestamp = strtotime($order_created_date);
                    $new_date = date("d/m/Y", $timestamp);
                    $order->current_orders = $new_date . "-" .$last_count;
                   // print_r($order->current_orders);
                  //  die();
                }
            } */
            /** commented for live end */
            $last_order = $this->Orders->save($order);
            if (!empty($last_order->id)) {
                $this->loadModel('OrderLotDetails');
                $this->loadModel('WaferDetails');
                $this->loadModel('OrderDetails');
                $orderid = $last_order->id;
                //$lot_count = count($this->request->getData('wafer1'));
                //pr($this->request->getData()); die;
                // echo $lot_count; die;
                $lot_count = $lot_counts;
                if ($lot_count > 0) {
                    for ($i = 1; $i <= $lot_count; $i++) {

                        $order_lot_detail = $this->OrderLotDetails->newEntity();
                        $order_lot_detail_add = $this->OrderLotDetails->patchEntity($order_lot_detail, $this->request->getData());
                        $order_lot_detail_add->order_id = $orderid;
                        $order_lot_detail_add->lot_id = "Lot-" . $i;
                        $order_lot_detail_add->updated = 1;
                        for ($j = 1; $j <= 25; $j++) {
                            if (isset($this->request->data['enabledslots' . $j])) {
                                $slotenabled = $this->request->data['enabledslots' . $j];
                                $slotenabled_value = isset($slotenabled[$i]) ? 1 : 0;
                                $column = "es" . $j;
                                $order_lot_detail_add->$column = $slotenabled_value;
                            }
                        }
                        $order_detail = $this->OrderLotDetails->save($order_lot_detail_add);

                        $order_detail_id = $order_detail->id;
                        if (!empty($order_detail_id)) {
                            $wafer_detail = $this->WaferDetails->newEntity();
                            $wafer_detail_add = $this->WaferDetails->patchEntity($wafer_detail, $this->request->getData());
                            $wafer_detail_add->order_id = $orderid;
                            $wafer_detail_add->order_lot_details_id = $order_detail_id;
                            for ($j = 1; $j <= 25; $j++) {
                                $data = $this->request->getData('wafer' . $j);

                                $wafer_value = isset($data[$i - 1]) ? $data[$i - 1] : "";
                                $col = "w" . $j;
                                $wafer_detail_add->$col = $wafer_value;
                            }
                            $wafer_details = $this->WaferDetails->save($wafer_detail_add);
                        }

                        $lot_recipe_count = count($this->request->getData('recipe' . $i));
                        if ($lot_recipe_count > 0) {
                            $recipe_start = 0;

                            for ($k = 1; $k <= $lot_recipe_count; $k++) {
                                $recipe_id = $this->request->getData('recipe' . $i);
                                $toolcost = $this->request->getData('tool_cost' . $i);
                                $note_id = $this->request->getData('note' . $i);
                                $order_detail = $this->OrderDetails->newEntity();
                                $order_detail_add = $this->OrderDetails->patchEntity($order_detail, $this->request->getData());
                                $order_detail_add->order_lot_details_id = $order_detail_id;
                                $order_detail_add->order_id = $orderid;
                                if (!empty($toolcost[$recipe_start])) {
                                    $order_detail_add->tool_cost = $toolcost[$recipe_start];
                                } else {
                                    if (($recipe_id[$recipe_start] != 0) && !empty($recipe_id[$recipe_start])) {
                                        $recipe = $this->Recipes->get($recipe_id[$recipe_start]);
                                        if (!empty($recipe->tool_id)) {
                                            //$tool = $this->Tools->get($recipe->tool_id);
                                            $order_detail_add->tool_cost = $this->getRecipeCostWithDependent($recipe->id); //$tool->cost;
                                        } else {
                                            $order_detail_add->tool_cost = 0;
                                        }
                                    } else {
                                        $order_detail_add->tool_cost = 0;
                                    }
                                }
                                //Reorder
                                //Work Here Nitesh
                                if (empty($recipe_id[$recipe_start]) && !empty($note_id[$recipe_start])) {

                                    $Recipes = $this->Recipes->newEntity();
                                    $Recipes->recipe_name = '';
                                    $Recipes->business_unit_id = $this->Auth->user("business_unit");
                                    $Recipes->department_id = $this->Auth->user("department");
                                    $Recipes->status = 3;
                                    $Recipes->recipe_type = 2;
                                    //$Recipes->site_id = $sites['site']['id'];
                                    $Recipes->site_id = $authusersites['site']['id'];
                                    //$Recipes->recipe_note = $this->request->data("userNote");
                                    $Recipes->recipe_process_type = (isset($this->request->data['process_parameter'])) ? $this->request->data['process_parameter'] : 0;
                                    $Recipes->created_by = $this->Auth->user("id");
                                    $Recipes->created = date("Y-m-d H:i:s");
                                    $this->Recipes->save($Recipes);
                                    $receipe_id = $Recipes->id;

                                    $modelArray = array('RecipeParameters', 'RecipeParameterValues', 'RecipeDependentIds');
                                    $historyData = $this->History->fetchHistoryData('Recipes', $receipe_id, 'id', $modelArray);
                                    if ($historyData) {
                                        $this->History->saveHistoryDatas($receipe_id, $historyData, 'RecipeHistory', 'recipe_id', 'recipe_parameters', 'recipe_parameter_values', 'recipe_dependent_ids', 'RecipeParameterHistory', 'RecipeParameterValueHistory', 'RecipeDependentIdHistory');
                                    }

//                                    if($receipe_id){
//                                        $result['receipe_name'] = '';
//                                        $result['id'] = $receipe_id;
//                                        $result['userNote'] = $this->request->data("userNote");
//                                        echo json_encode($result);
//                                    }
                                } else {
                                    $receipe_id = $recipe_id[$recipe_start];
                                }

                                //BOC multi site 
                                $order_detail_add->order_site_id = null;
                                if(strpos($receipe_id, 'transport_site') !== false){
                                    $transport_site_id = explode("_",$receipe_id);
                                    $receipe_id = 0;
                                    $order_detail_add->order_recipe_type = 1;
                                    $order_detail_add->order_site_id = $transport_site_id[2];
                                }
                                //EOC multi site 

                                $order_detail_add->recipe_id = $receipe_id;
                                $order_detail_add->note = $note_id[$recipe_start];
                                for ($s = 1; $s <= 25; $s++) {
                                    $slot = "slot" . $s;
                                    $slot_value = "s" . $s;
                                    $slot_array = $this->request->getData($slot);

                                    if (!empty($slot_array) && !empty($slot_array[$i]) && !empty($slot_array[$i][$k])) {
                                        $order_detail_add->$slot_value = 1;
                                    } else {
                                        $order_detail_add->$slot_value = 0;
                                    }
                                }
                                $order_detail_save = $this->OrderDetails->save($order_detail_add);
                                $this->saveDependentRecipes($order_detail_save->id);
                                $recipe_start++;
                            }
                        }
                    }
//                    $this->orderProcessingCompleteDate($last_order->id);
                    $this->updateWaferProcessingCost($last_order->id);
                }
                
                $modelArray = array('OrderLotDetails', 'WaferDetails', 'OrderDetails', 'RequiredDocuments', 'OrderNotes');
                $historyData = $this->History->fetchHistoryData('Orders', $last_order->id, 'id', $modelArray);
                if ($historyData) {
                    $this->History->saveHistoryData($last_order->id, $historyData, 'OrderHistory', 'order_id', 'order_lot_details', 'wafer_details', 'order_details', 'OrderLotDetailHistory', 'WaferDetailHistory', 'OrderDetailHistory', 'order_lot_details_id', 'required_documents', 'RequiredDocumentHistory', 'order_notes', 'OrderNoteHistory');
                }
                
                /*                                                                                                                                 * ** GET EMAILS LIST FOR ORDER CONVERSATIONS *** */
                if ($last_order->status == 'pending_wafer_service_approval') {
                    $site_url = Configure::read('site_url');
                    $this->loadModel('Users');
                    $this->loadModel('Notifications');
                    $userdetails = $this->Users->get($userid);
                    $confirm_url = Router::url(['controller' => 'orders', 'action' => 'edit'], TRUE) . '/' . $last_order->id;
                    $select_buid = ($current_user['business_unit']) ? $current_user['business_unit'] : 1;
                    $mails = array();
                    //comment for test server
                   
                    if ($last_order->engineer_in_charge) {
                        //if ($last_order->engineer_in_charge != $current_user['id']) {
                            $engg_email = $this->Users->find()->select('email')->where(['id' => $last_order->engineer_in_charge, 'status' => 0])->hydrate(false)->toArray();
                            if(!empty($engg_email))
                            {
                                $mails[] = $engg_email[0]['email'];
                            }
                       // }
                        //$useremail = $this->Users->find()->select('email')->where(['id !=' => $current_user['id'], 'status' => 0, 'business_unit' => $select_buid, 'user_role_id IN' => [1]])->hydrate(false)->toArray(); //ucomment for live user role query
                        $useremail = $this->Roleusers->find()->select(['email' => 'Users.email'])->contain(['Users'])->where(['Users.status'=>0,'Users.business_unit' => $select_buid,'role_id IN' => [1]])->hydrate(false)->toArray();  //user role query changes
                    } else {
                        //$useremail[]['email'] = Configure::read('email.from_email');
                        //$mails[] = Configure::read('email.from_email');
                        //$useremail = $this->Users->find()->select('email')->where(['id !=' => $current_user['id'], 'status' => 0, 'business_unit' => $select_buid, 'user_role_id IN' => [1]])->hydrate(false)->toArray(); //ucomment for live user role query
                        $useremail = $this->Roleusers->find()->select(['email' => 'Users.email'])->contain(['Users'])->where(['Users.status'=>0,'Users.business_unit' => $select_buid,'role_id IN' => [1]])->hydrate(false)->toArray();  //user role query changes
                    }
                    //$useremail = $this->Users->find()->select('email')->where(['id !='=> $current_user['id'],'status'=> 0,'business_unit' => $select_buid,'user_role_id IN' => [1,2]])->hydrate(false)->toArray();
                    
                    //if($last_order->department){
                        //$engineermails = $this->Users->find()->select('email')->where(['id !=' => $current_user['id'], 'status' => 0, 'user_role_id IN' => [2]])->hydrate(false)->toArray();  //ucomment for live user role query
                        $engineermails = $this->Roleusers->find()->select(['email' => 'Users.email'])->contain(['Users'])->where(['Users.status'=>0,'role_id IN' => [2]])->hydrate(false)->toArray();  //user role query changes
                        if($engineermails){
                            if($engineermails){
                                foreach($engineermails as $engineermail){
                                    array_push($useremail,$engineermail);
                                }
                            }
                        }

                    //}
                    
                    if (!empty($useremail)) {
                        $useremail = array_column($useremail, 'email');
                    }
                    if (!empty($useremail)) {
                        foreach ($useremail as $arrs) {
                            if (filter_var($arrs, FILTER_VALIDATE_EMAIL)) {
                                $mails[] = $arrs;
                            }
                        }
                    } 
                    /*
                    // comment for live server start
                    $useremail = $this->Users->find()->select('email')->where(['id !='=>$current_user['id'],'status'=>0,'user_role_id IN' => [1,2]])->hydrate(false)->toArray(); //all engineer and amin
                    if($requesterEmail){
                        $mails[] = $requesterEmail; //requester
                        //pr($mails);
                    }
                    //echo "------------------requester-----------------------";
                    if (!empty($last_order->stakeholders)) {
                        $emails_arr_stack = explode(",", $last_order->stakeholders);
                        foreach($emails_arr_stack as $emails_arr_sta){
                            array_push($mails,$emails_arr_sta);  //stakeholders
                        }                
                    }
                    //pr($mails);
                    //echo "------------------requester + stakeholders-----------------------";
                    if (!empty($useremail)) {
                        $useremail = array_column($useremail, 'email');
                    }

                    if (!empty($useremail)) {
                        foreach ($useremail as $arrs) {
                            if (filter_var($arrs, FILTER_VALIDATE_EMAIL)) {
                                $mails[] = $arrs;
                            }
                        }
                    }
                    //pr($mails);
                    //echo "------------------requester + stakeholders + admin + enginerr -----------------------";
                    //pr($mails);
                    // die();
                    // comment for live server end
                    */
                    if (!empty($mails)) {
                        $mails = array_unique($mails);
                        $this->printOrder($last_order->id);
                        $filePath = WWW_ROOT . "img/uploads/print_order/order" . $last_order->id . ".pdf";
                        if (file_exists($filePath)) {
                            $attachement = $filePath;
                        } else {
                            $attachement = "";
                        }
                        $this->newOrderEmail($last_order->id, $mails, $attachement);
                    }
                    
                    $emails_arr = array();
                    
                    if(in_array($last_order->order_type, $billback_order_type)){
                        if (!empty($last_order->created_by)) {
                            $user = $this->Users->get($last_order->created_by);
                            if (!empty($user->approver_manager)) {
                                $approveremail = $this->Users->get($user->approver_manager);
                                $emails_arr[] = $approveremail->email;
                            }
                        }
                        $approvalEmailBillbacks = Configure::read('email.approval_email_billback');
                        if(!empty($approvalEmailBillbacks)){
                            foreach($approvalEmailBillbacks as $approvalEmailBillback){
                                $emails_arr[] = $approvalEmailBillback;
                            }
                        }
                        //$emails_arr[] = Configure::read('email.approval_email_billback');
                    }

                    $billbackmails = [];
                    if(!empty($emails_arr)){
                        foreach ($emails_arr as $arrs) {
                            if (filter_var($arrs, FILTER_VALIDATE_EMAIL)) {
                                $billbackmails[] = $arrs;
                            }
                        }
                        $billbackmails = array_unique($billbackmails);
                        //$this->printOrder($last_order->id);
                        //$filePath = WWW_ROOT . "img/uploads/print_order/order" . $last_order->id . ".pdf";
                //                        if (file_exists($filePath)) {
                //                            $attachement = $filePath;
                //                        } else {
                //                            $attachement = "";
                //                        }
                        $attachement = "";
                        $billback = "yes";
                        //$this->newOrderEmail($last_order->id, $billbackmails, $attachement,$billback);
                    }
                    
                    /*                                                                                                                                     * * Notification Added ** */
                    $notifications = $this->Notifications->newEntity();
                    $notifications_add = $this->Notifications->patchEntity($notifications, $this->request->getData());
                    $notifications_add->action = "new_order";
                    $notifications_add->order_id = $last_order->id;
                    $notifications_add->created_by = $userid;
                    $this->Notifications->save($notifications_add);
                    /*                                                                                                                                     * * Notification Added ** */
                }
                /*                                                                                                                                 * *** GET EMAILS LIST FOR ORDER CONVERSATIONS **** */
                $this->Flash->success(__('The order has been reordered.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The order could not be reorder. Please, try again.'));
        }
        /*                                                                                                                         * *  REORDER ** */
        $users = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                        return $row['first_name'] . ' ' . $row['last_name'];
                    }])->where(['business_unit' => $current_user['business_unit'], 'status' => 0])->hydrate(false)->toArray();
        $this->loadModel('OrderLotDetails');
        $order_lots = $this->OrderLotDetails->find()->where(['order_id' => $id])->hydrate(false)->toArray();
        $lot_count = $order_lots;

        $this->loadModel('WaferDetails');
        $wafer_details = $this->WaferDetails->find()->where(['order_id' => $id])->hydrate(false)->toArray();


        $this->loadModel('OrderDetails');
        $order_details = $this->OrderDetails->find('all', ['contain' => ['RecipesLeft', 'RecipesLeft.ToolsLeft','Sites']])->where(['order_id' => $id, 'dependent_id' => 0])->hydrate(false)->toArray();

        //$order_details = $this->OrderDetails->find()->select(['recipe_id', 'recipe_name' => "CONCAT(Recipes.recipe_name, ' - ' ,GROUP_CONCAT(`parameter_value` SEPARATOR ','))"])->contain(['Recipes', 'ProcessParameterValues'])->where(['OrderDetails.order_id' => $id])->hydrate(false)->toArray();
        $return_data = '';
        $return_data = $this->updateOrderEnableDisableWafers($id, $order_lots, $order_details);
        if ($return_data) {
            $order_lots = $this->OrderLotDetails->find()->where(['order_id' => $id])->order(['id'])->hydrate(false)->toArray();
            $lot_count = $order_lots;
            $order_details = $this->OrderDetails->find('all', ['contain' => ['RecipesLeft', 'RecipesLeft.ToolsLeft','Sites']])->where(['order_id' => $id, 'dependent_id' => 0])->order(['OrderDetails.id'])->hydrate(false)->toArray();
        }
        $this->loadModel('Users');
        $this->loadModel('ProcessType');
        $this->loadModel('ProcessParameters');
        $this->loadModel('RecipeParameters');


        // $processTypes = $this->ProcessType->find('all')->contain(['ProcessParameters', 'ProcessParameters.ProcessParameterValues'])->where(['status' => 0,'organization' => $current_user['business_unit']])->order(['process_type'])->hydrate(false)->toArray();
        //$processTypes = $this->ProcessType->find('all')->contain(['ProcessParameters', 'ProcessParameters.ProcessParameterValues'])->where(['status' => 0])->order(['process_type'])->hydrate(false)->toArray();
        $processTypes = $this->ProcessType->find('all')->contain(['ProcessParameters' => function($q) {
                return $q->order(['id' => 'asc']);
            }, 'ProcessParameters.ProcessParameterValues' => function($q) {
                return $q->where(['ProcessParameterValues.status IN' => [0,3]]);
            }])->where(['ProcessType.status' => 0])->order(['process_type'])->hydrate(false)->toArray();
        $recipeOptionList = '';
        if (!empty($processTypes)) {
            foreach ($processTypes as $k => $processType) {
            //    $resulthexid = $this->RecipeParameters->find('list', ['keyField' => 'toolid', 'valueField' => 'hexid'])->select(['toolid' => 'Tools.id', 'hexid' => 'Tools.hex_id'])->where(['RecipeParameters.process_type_id' => $processType['id'], 'Recipes.status' => 0, 'Tools.status' => 0])->contain(['Recipes.Tools'])->group(['hexid'])->hydrate(false)->toArray();
                $resulthexid = $this->Recipes->find('list', ['keyField' => 'toolid', 'valueField' => 'hexid'])->select(['toolid' => 'Tools.id', 'hexid' => 'Tools.hex_id'])->where(['Recipes.recipe_process_type' => $processType['id'], 'Recipes.status' => 0, 'Tools.status' => 0,'Recipes.site_id NOT IN' => $japanids])->contain(['Tools'])->group(['toolid'])->order(['hexid'])->hydrate(false)->toArray();
               // $resulttoolname = $this->RecipeParameters->find('list', ['keyField' => 'toolid', 'valueField' => 'tool_name'])->select(['toolid' => 'Tools.id', 'tool_name' => 'Tools.tool_name'])->where(['RecipeParameters.process_type_id' => $processType['id'], 'Recipes.status' => 0, 'Tools.status' => 0])->contain(['Recipes.Tools'])->group(['tool_name'])->hydrate(false)->toArray();
               $resulttoolname = $this->Recipes->find('list', ['keyField' => 'toolid', 'valueField' => 'tool_name'])->select(['toolid' => 'Tools.id', 'tool_name' => 'Tools.tool_name'])->where(['Recipes.recipe_process_type' => $processType['id'], 'Recipes.status' => 0, 'Tools.status' => 0,'Recipes.site_id IN' => $japanids])->contain(['Tools'])->group(['toolid'])->order(['tool_name'])->hydrate(false)->toArray();
                $recipesLogicalRecipes = $this->Recipes->find('list', ['keyField' => 'id', 'valueField' => 'recipeid'])->select(['recipeid' => 'id', 'recipeid' => 'recipeid'])->where(['recipe_process_type' => $processType['id'], 'Recipes.status' => 0,'Recipes.site_id IN' => $japanids])->hydrate(false)->toArray();
                //$resulthexid = $this->Recipes->find('list', ['keyField' => 'toolid', 'valueField' => 'hexid'])->select(['toolid' => 'Tools.id','hexid' => 'Tools.hex_id'])->where(['Recipes.recipe_process_type' => $processType['id'], 'Recipes.status' => 0, 'Tools.status' => 0])->group(['hexid'])->contain(['Tools'])->hydrate(false)->toArray();
                $processTypes[$k]['resulthexid'] = $resulthexid;
                $processTypes[$k]['resulttoolname'] = $resulttoolname;
                $processTypes[$k]['recipesLogicalRecipes'] = $recipesLogicalRecipes;
            }
            
            //$result = $this->RecipeParameters->find()->select(['RecipeParameters.recipe_id'])->where(['RecipeParameters.process_type_id' => $processTypes[0]['id'], 'Recipes.status' => 0])->contain(['Recipes'])->hydrate(false)->toArray();
            $result = $this->Recipes->find()->select(['recipe_id' => 'id'])->where(['recipe_process_type' => $processTypes[0]['id'], 'status' => 0])->hydrate(false)->toArray();
            //pr($this->RecipeParameters->find()->where(['RecipeParameters.process_type_id' => $processTypes[0]['id'],'recipe_type' => 0, 'Recipes.status' => 0])->contain(['Recipes'])->hydrate(false)->toArray());
            if (!empty($result)) {
                foreach ($result as $value) {
                    $recipeArray[] = $value['recipe_id'];
                }
                $recipeOptionList = $this->getRecipeHtmlList($recipeArray);
            }
        }
        //$user =array();
        //$user = $this->Users->find('list',['keyField' => 'id','valueField'=>function($row){return $row['first_name'].' '.$row['last_name'];}])->where(['business_unit' => $current_user['business_unit'],'id !=' => $current_user['id']])->hydrate(false)->toArray();
        $site_processingcost = $this->OrderDetails->find()->select(['OrderDetails.id','processingcost' => 'sum(Concat(s1+s2+s3+s4+s5+s6+s7+s8+s9+s10+s11+s12+s13+s14+s15+s16+s17+s18+s19+s20+s21+s22+s23+s24+s25) * tool_cost)'])->contain(['RecipesLeft','RecipesLeft.Sites'  => function($q){ return $q->select(['site_name' => 'site_name','site_id' => "Sites.id",'currency_symbol'=>'currency_symbol']);}])->where(['order_id' => $id])->group(['RecipesLeft.site_id'])->order(['OrderDetails.id'])->hydrate(false)->toArray();
        //$order_recipe_site = $this->OrderDetails->find()->select(['OrderDetails.id'])->contain(['RecipesLeft','RecipesLeft.Sites' => function($q){ return $q->select(['site_name' => 'site_name']);}])->where(['order_id' => $id])->group(['RecipesLeft.site_id'])->order(['OrderDetails.id'])->hydrate(false)->toArray();
        $allSites = $this->Sites->find()->select(['site_id' => 'id','site_name','currency_symbol'])->where(['status' => 0])->hydrate(false)->toArray();
        $allSiteWithCost = array();
        foreach($allSites as $allSite){
            if(!empty($site_processingcost)){
                foreach($site_processingcost as $site_processing){
                    if($site_processing['site_id'] == $allSite['site_id']){
                        $allSiteWithCost[$site_processing['site_id']] = $site_processing;
                    }else{
                        if(!isset($allSiteWithCost[$allSite['site_id']])){
                            $allSiteWithCost[$allSite['site_id']] = $allSite;
                        }
                    }
                }
            }else{
                $allSiteWithCost[$allSite['site_id']] = $allSite;
            }
            
        }
        $site_processingcost = $allSiteWithCost;

//        $users = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
//                        return $row['first_name'] . ' ' . $row['last_name'];
//                    }])->where(['status' => 0, 'user_role_id' => 2])->hydrate(false)->toArray();  //ucomment for live user role query
                    //}])->where(['business_unit' => $current_user['business_unit'], 'status' => 0, 'user_role_id' => 2])->hydrate(false)->toArray();
                    
        $users = $this->Roleusers->find('list', ['keyField' => 'user_id', 'valueField' => function($row) {
                return $row['user']['first_name'] . ' ' . $row['user']['last_name'];
            }])->where(['Users.status' => 0, 'role_id' => 2])->contain(['Users'])->order(['Users.first_name' => 'asc'])->hydrate(false)->toArray(); //user role query changes
        $stakeholders = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                        return $row['first_name'] . ' ' . $row['last_name'];
                    }])->where(['id !=' => $current_user['id'], 'status' => 0])->hydrate(false)->toArray();
        $orderfor = $this->userOrderFor();
        if (!empty($order->stakeholder_users)) {
            $stake_users = json_decode($order->stakeholder_users);
        } else {
            $stake_users = "";
        }
        $user_data = $this->Users->find('all', ['conditions' => ['Users.id' => $order->created_by]])->first();
        $approver_manager_id = $user_data->approver_manager;
        $userPhone =  $user_data->phone;
        $approver_manager = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
            return $row['first_name'] . ' ' . $row['last_name'];
        }])->where(['id =' => $approver_manager_id])->hydrate(false)->toArray();
        $page = "reorder";
        $confidential = Configure::read('confidential_level');
        $site_url = Configure::read('site_url');

        $this->set(compact('page','projectCode','bu_unit','selectedSitesUser','project_code_required','site_processingcost','confidential','japan_id','japanids','selectedSites','show_wafer_type','orderfor', 'site_url', 'order', 'orders', 'stake_users', 'stakeholders', 'users', 'lot_count', 'wafer_details', 'order_details', 'processTypes', 'recipeOptionList','approver_manager','userPhone','userdept_code'));

        $this->set('_serialize', ['order', 'orders']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Order id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null) {
        $this->request->allowMethod(['post', 'delete']);
        $order = $this->Orders->get($id);
        $data['is_deleted'] = 1;
        $orders = $this->Orders->patchEntity($order, $data);
        if ($this->Orders->save($orders)) {
            $this->Flash->success(__(Configure::read('admin.order_delete_success')));
        } else {
            $this->Flash->error(__(Configure::read('admin.order_delete_error')));
        }

        return $this->redirect(['action' => 'index']);
    }

    /*                                                                                                                                     * *** Download order related document based on userid **** */

    public function download() {
        $filename = $_GET['document'];
        $request_id = '';
        if(isset($_GET['id'])){
            $id = $_GET['id'];
            $order = $this->Orders->get($id);
            if(!empty($order)){
                $request_id = $order->request_id;
            }
        }
        
        $filename = WWW_ROOT . 'img/uploads/orders/' . $filename;
        if (!empty($filename)) {
            // Specify file path.
            $path = ''; // '/uplods/'
            $download_file = $path . $filename;

            // Check file is exists on given path.
            if (file_exists($download_file)) {
                // Getting file extension.
                $extension = explode('.', $filename);
                $extension = $extension[count($extension) - 1];
                if($request_id){
                    $filename = $request_id;
                }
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
                header('Content-Disposition: attachment; filename=' . $filename.'.'.$extension);
                readfile($download_file);
                exit;
            } else {
                $this->Flash->error(__('File does not exists on given path'));
                return $this->redirect(['action' => 'index']);
            }
        }
    }

    public function recipeTypeFilter($recipeArray, $rowIndex) {
        $block = '';
        if (!empty($recipeArray)) {
//            echo $rowIndex;
//            pr(array_slice($recipeArray, 0, $rowIndex));
            $this->loadModel('Recipes');
            $recipeArrayBefore = array_slice($recipeArray, 0, $rowIndex);
            //pr($recipeArrayBefore);
            $recipeArrayAfter = array_slice($recipeArray, $rowIndex + 1);
            //pr($recipeArrayAfter);
            if (!empty($recipeArrayBefore)) {
                $result = $this->Recipes->find()->select(['id'])->where(["id IN" => $recipeArrayBefore, 'recipe_type' => 1])->hydrate(false)->toArray();
                if (!empty($result)) {
                    $block = 'FEOL'; // comment for no restriction while choosing recipes
                }
            }
            if (!empty($recipeArrayAfter)) {
                $resultFEOLbelow = $this->Recipes->find()->select(['id'])->where(["id IN" => $recipeArrayAfter, 'recipe_type' => 0])->hydrate(false)->toArray();
                if (!empty($resultFEOLbelow)) {
                    $block = 'BEOL'; // comment for no restriction while choosing recipe
                }
            }
        }
        return $block;
    }

    public function ajaxRecipeTypeFilter() {
        echo $this->recipeTypeFilter($this->request->data('recipeArray'), $this->request->data('rowIndex'));
        exit;
    }

    public function ajaxGetRecipeOptions() {
        echo $this->recipeMultiselectRendomOptions($this->request->data('recipeArray'));
        exit;
    }

    public function recipeMultiselectRendomOptions($recipeArray) {
        $string = '';
        if ($recipeArray) {
            $this->loadModel('Recipes');
            $recipeArray = explode(',', $recipeArray);
            $result = $this->Recipes->find()->select(['id', 'recipe_name'])->where(["id IN" => $recipeArray])->hydrate(false)->toArray();
            foreach ($result as $values) {
                $string .= '<option value="' . $values['id'] . '.' . rand(1000, 9999) . '">' . $values['recipe_name'] . '</option>';
            }
        }
        return $string;
    }

    public function notifications() {
        /*                                                                                                                                         * * Notification Read ** */

        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $this->loadModel('NotificationReadStatus');
        $notifications_read = $this->NotificationReadStatus->newEntity();
        if ($this->request->is('post')) {
            $data = array();
            $nid = $this->request->getData('notification_id');
            $read_by = $this->request->getData('read_by');
            //var_dump($this->request->getData()); die;
            $data['notification_id'] = (int) $nid;
            $data['read_by'] = (int) $read_by;
            $checkexist = $this->NotificationReadStatus->find()->where(['notification_id' => $data['notification_id'], 'read_by' => $data['read_by']])->hydrate(false)->toArray();
            if (count($checkexist) == 0) {
                $notifications_reads = $this->NotificationReadStatus->patchEntity($notifications_read, $data);
                $this->NotificationReadStatus->save($notifications_reads);
            }
            //$this->Flash->error(__('The notifications could not be readed. Please, try again.'));
        }
        /*                                                                                                                                         * * Notification Read ** */
    }

    public function notificationsCount() { //html
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $site_url = Configure::read('site_url');
        $approval_email_billback = Configure::read('email.approval_email_billback');
        $user = $this->request->session()->read('Auth.User');
        $userlogin = $this->request->session()->read('Auth.User');
        $userid = $userlogin['id'];
        $userroleid = $userlogin['user_role_id'];
        $userEmail = $userlogin['email'];
        $notification = TableRegistry::get('Notifications');
        $notification_read = TableRegistry::get('NotificationReadStatus');
        $notification_read = $notification_read->find()->select(['notification_id'])->where(['read_by ' => $userid]);
        // pr($notification_read); die;
        $options = array();
        $options['Notifications.created_by !='] = $userid;
        if ($userroleid != 1) {
            if($userEmail == $approval_email_billback[0]){
                
            }else{
                $options['Users.business_unit'] = $userlogin['business_unit'];
            }
            $options['Notifications.action !='] = 'new_account';
            $options['Notifications.action !='] = 'tool_update';
        }
        //pr($options);
        $options['Notifications.id NOT IN'] = $notification_read;
        //$options['NotificationReadStatus.read_by !='] = $userid;

        if ($userroleid == 3) {
            $options['Orders.created_by'] = $userid;
        }
        $options['Notifications.id NOT IN'] = $notification_read;
        $notifications = $notification->find('all', ['limit' => 10])->contain(['Users', 'NotificationReadStatus', 'Orders', 'Tools', 'Recipes'])->where(array('AND' => $options))->order(['Notifications.id' => 'desc'])->hydrate(false)->toArray();
        if (count($notifications) == 0) {
            $othroptions = array();
            $othroptions['Notifications.created_by !='] = $userid;
            $othroptions['Users.business_unit'] = $userlogin['business_unit'];
            $notifications = $notification->find('all', ['limit' => 10])->contain(['Users', 'Orders', 'Tools', 'Recipes'])->where(array('AND' => $othroptions))->order(['Notifications.id' => 'desc'])->hydrate(false)->toArray();
        }

        //$notifications = $notification->find('all', ['limit' => 10])->contain(['Users', 'NotificationReadStatus', 'Orders'])->where(array('AND' => $options))->order(['Notifications.id' => 'desc'])->hydrate(false)->toArray();
        $html = "";
        if (!empty($notifications)) {
            foreach ($notifications as $notification) {
                $msg = "";
                if ($notification['action'] == 'order_update') {
                    $msg = " Modified By ";
                } else if ($notification['action'] == 'status_update') {
                    if (!empty($notification['comments'])) {
                        $msg = " " . $this->Custom->modify($notification['comments']) . " By ";
                    } else {
                        $msg = " Status Update By ";
                    }
                } else if ($notification['action'] == 'required_document') {
                    $msg = " Required Document Add By ";
                } else if ($notification['action'] == 'document_update') {
                    $msg = " Document Updated By ";
                } else if ($notification['action'] == 'new_order') {
                    $msg = " New Order Created By ";
                } else if ($notification['action'] == 'new_account') {
                    $msg = " New Account By ";
                } else if ($notification['action'] == 'tool_update') {
                    if ($notification['comments'] == 'Add') {
                        $msg = " Added By ";
                    } else {
                        $msg = " Updated By ";
                    }
                } else if ($notification['action'] == 'recipe_update') {
                    $msg = " Updated By ";
                } else {
                    $msg = " " . $this->Custom->modify($notification['action']) . " By ";
                }

                if ($notification['action'] == 'recipe_update') {
                    $html .= '<li><div class="dropdown-messages-box"><div class="media-body">
<small class="pull-right tool_notification" data-order="' . $notification['recipe_id'] . '" data-notify="' . $notification['id'] .
                            '" data-user="' . $user['id'] . '"><a href="' . $site_url . '/admin/recipes/' . $notification['recipe_id'] . '">View Recipe</a></small>
<strong>#Recipe-' . $notification['recipe']['recipeid'] . '</strong> ' . $msg . '<strong>' . $notification['user']['first_name'] . '</strong>.<br>
<small class="text-muted">' . $notification['created_on'] . '</small></div></div></li><li class="divider"></li>';
                } else if ($notification['action'] == 'tool_update') {
                    $html .= '<li><div class="dropdown-messages-box"><div class="media-body">
<small class="pull-right tool_notification" data-order="' . $notification['tool_id'] . '" data-notify="' . $notification['id'] .
                            '" data-user="' . $user['id'] . '"><a href="' . $site_url . '/admin/tools/' . $notification['tool_id'] . '">View Tool</a></small>
<strong>#Tool-' . $notification['tool']['tool_name'] . '</strong> ' . $msg . '<strong>' . $notification['user']['first_name'] . '</strong>.<br>
<small class="text-muted">' . $notification['created_on'] . '</small></div></div></li><li class="divider"></li>';
                } else if ($notification['action'] == 'new_account') {
                    $html .= '<li><div class="dropdown-messages-box"><div class="media-body">
<small class="pull-right account_notification" data-order="' . $notification['user']['id'] . '" data-notify="' . $notification['id'] .
                            '" data-user="' . $user['id'] . '"><a href="' . $site_url . '/admin/users/' . $notification['order_id'] . '">View User</a></small>
<strong>#Email-' . $notification['user']['email'] . '</strong> ' . $msg . '<strong>' . $notification['user']['first_name'] . '</strong>.<br>
<small class="text-muted">' . $notification['created_on'] . '</small></div></div></li><li class="divider"></li>';
                } else {
                    $html .= '<li><div class="dropdown-messages-box"><div class="media-body">
<small class="pull-right order_notification" data-order="' . $notification['order_id'] . '" data-notify="' . $notification['id'] .
                            '" data-user="' . $user['id'] . '"><a href="' . $site_url . '/admin/orders/view/' . $notification['order_id'] . '">View Order</a></small>
<strong>#Order-' . $notification['order']['request_id'] . '</strong> ' . $msg . '<strong>' . $notification['user']['first_name'] . '</strong>.<br>
<small class="text-muted">' . $notification['created_on'] . '</small></div></div></li><li class="divider"></li>';
                }
            }
        }
        echo $html;
        die;
    }

    public function messageTotalCount() {
        $conn = ConnectionManager::get('default');
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        //messages count
        //$this->loadComponent('Auth');
        //$this->loadModel('Messages');
        //$userid = $this->Auth->user('id');
        $userlogin = $this->request->session()->read('Auth.User');
        //pr($userlogin);
        $site_url = Configure::read('site_url');
        $userid = $userlogin['id'];
        //echo $userid;die;
        $dayobj = TableRegistry::get('Messages');
        $messageReadStatus = TableRegistry::get('MessageReadStatus');
        $messageReadStatus = $messageReadStatus->find()->select(['message_id'])->where(['read_by ' => $userid])->hydrate(false)->toArray();
        $allmessageReadStatus = array();
        if (!empty($messageReadStatus)) {
            foreach ($messageReadStatus as $messageReadStatu) {
                $allmessageReadStatus[] = $messageReadStatu['message_id'];
            }
        }

        //SELECT * FROM `messages` join `orders` on orders.id = messages.order_id where messages.is_read = 0 AND orders.created_by = 3

        $usergroups = $conn->execute("select id from `groups` where json_search(members, 'one', '" . $userid . "') is not null");

        $usergroups = $usergroups->fetchAll('assoc');
        $allusergroups = ['0'];
        foreach ($usergroups as $usergroup) {
            //pr($usergroup);
            $allusergroups[] = $usergroup['id'];
        }
        //pr($allusergroups);
        //$allusergroups = implode(',', $allusergroups);

        $msgcounts = $dayobj->find('all', ['fields' => ['id' => 'Messages.id', 'group_id' => 'Messages.group_id', 'order_id' => 'Messages.order_id', 'request_id' => 'Orders.request_id', 'message' => 'Messages.message', 'sender_id' => 'Messages.sender_id', 'sender_name' => 'CONCAT(Users.first_name," ",Users.last_name)', 'created' => 'Messages.created_on'], 'order' => ['id' => 'DESC'], 'contain' => ['Orders', 'Users', 'Groups']])->where(['Messages.id >' => 401, 'or' => (['Orders.created_by' => $userid, 'Orders.engineer_in_charge' => $userid, 'Orders.engineer_in_charge IS NULL', 'Groups.id IN' => $allusergroups]), 'Messages.sender_id !=' => $userid])->order(['Messages.id' => 'desc'])->hydrate(false)->toArray();

        $html = '';
        if (!empty($msgcounts)) {
            foreach ($msgcounts as $msgcou) {
                //pr($msgcou);
                if ($msgcou['group_id'] && $msgcou['group_id'] != 0) {
                    $request_id = $msgcou['request_id'] . ' @ Group';
                } else {
                    $request_id = $msgcou['request_id'];
                }
                if (in_array($msgcou['id'], $allmessageReadStatus)) {
                    //echo $request_id;
                    $html .= '<li><div class="dropdown-messages-box"><div class="media-body"><small class="pull-right message_notification" data-order=' . $msgcou['id'] . ' data-notify= ' . $msgcou['id'] . ' data-user=' . $userid . '> <a class="view_mesg" href="' . $site_url . 'admin/messages/">View Message</a></small><strong>You have new message from-' . $request_id . '</strong><strong> By ' . $msgcou['sender_name'] . '</strong>. <br>
<small class="text-muted">' . $msgcou['created'] . '</small><input type="hidden" name="order_id" value =' . $msgcou['order_id'] . '><input type="hidden" name="group_id" value =' . $msgcou['group_id'] . '><input type="hidden" name="request_id" value ="' . $request_id . '"></div></div></li><li class="divider"></li>';
                } else {
                    //echo $request_id;
                    $html .= '<li class="background"><div class="dropdown-messages-box"><div class="media-body"><small class="pull-right message_notification" data-order=' . $msgcou['id'] . ' data-notify= ' . $msgcou['id'] . ' data-user=' . $userid . '> <a class="view_mesg" href="' . $site_url . 'admin/messages/">View Message</a></small><strong>You have new message from-' . $request_id . '</strong><strong> By ' . $msgcou['sender_name'] . '</strong>. <br>
<small class="text-muted">' . $msgcou['created'] . '</small><input type="hidden" name="order_id" value =' . $msgcou['order_id'] . '><input type="hidden" name="group_id" value =' . $msgcou['group_id'] . '><input type="hidden" name="request_id" value ="' . $request_id . '"></div></div></li><li class="divider"></li>';
                }
            }
        } else {
            $html = "";
        }
        echo $html;
        die;
    }

    public function notificationsTotalCount() { //counting
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $site_url = Configure::read('site_url');
        $user = $this->request->session()->read('Auth.User');
        $userlogin = $this->request->session()->read('Auth.User');
        $userid = $userlogin['id'];
        $userEmail = $userlogin['email'];
        $approval_email_billback = Configure::read('email.approval_email_billback');
        $userroleid = $userlogin['user_role_id'];
        $notification = TableRegistry::get('Notifications');
        $notification_read = TableRegistry::get('NotificationReadStatus');
        $notification_read = $notification_read->find()->select(['notification_id'])->where(['read_by ' => $userid]);
        // pr($notification_read); die;
        $options = array();
        $options['Notifications.created_by !='] = $userid;
        if ($userroleid != 1) {
            if($userEmail == $approval_email_billback[0]){
                
            }else{
                $options['Users.business_unit'] = $userlogin['business_unit'];
            }
            //$options['Users.business_unit'] = $userlogin['business_unit'];
            $options['Notifications.action !='] = 'new_account';
            $options['Notifications.action !='] = 'tool_update';
        }
        $options['Notifications.id NOT IN'] = $notification_read;
        //$options['NotificationReadStatus.read_by !='] = $userid;
        if ($userroleid == 3) {
            $options['Orders.created_by'] = $userid;
        }
        $notifications = $notification->find('all')->contain(['Users', 'NotificationReadStatus', 'Orders'])->where(array('AND' => $options))->order(['Notifications.id' => 'desc'])->hydrate(false)->toArray();
        if (count($notifications) > 0) {
            echo count($notifications);
        } else {
            echo "";
        }
        die;
    }

    public function messageCount() {
        $conn = ConnectionManager::get('default');
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        //messages count
        //$this->loadComponent('Auth');
        //$this->loadModel('Messages');
        //$userid = $this->Auth->user('id');
        $userlogin = $this->request->session()->read('Auth.User');
        //pr($userlogin);
        $userid = $userlogin['id'];
        //echo $userid;die;
        $dayobj = TableRegistry::get('Messages');
        $messageReadStatus = TableRegistry::get('MessageReadStatus');
        $messageReadStatus = $messageReadStatus->find()->select(['message_id'])->where(['read_by ' => $userid]);
        //SELECT * FROM `messages` join `orders` on orders.id = messages.order_id where messages.is_read = 0 AND orders.created_by = 3

        $usergroups = $conn->execute("select id from `groups` where json_search(members, 'one', '" . $userid . "') is not null");

        $usergroups = $usergroups->fetchAll('assoc');
        $allusergroups = ['0'];
        foreach ($usergroups as $usergroup) {
            //pr($usergroup);
            $allusergroups[] = $usergroup['id'];
        }
        //pr($allusergroups);
        //$allusergroups = implode(',', $allusergroups);

        $messages = $dayobj->find('all', ['contain' => ['Orders', 'Groups']])->where(['Messages.id NOT IN' => $messageReadStatus, 'or' => (['Orders.created_by' => $userid, 'Orders.engineer_in_charge' => $userid, 'Orders.engineer_in_charge IS NULL', 'Groups.id IN' => $allusergroups]), 'Messages.id >' => 401, 'Messages.sender_id !=' => $userid])->order(['Messages.id' => 'desc'])->hydrate(false)->toArray();
        if (count($messages) > 0) {
            echo count($messages);
        } else {
            echo "";
        }
        die;
    }

    public function assignlot($id) {
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $this->loadModel('OrderLotDetails');
        if ($this->request->is('post')) {
            $order = $this->OrderLotDetails->get($id);
            $assignid = $this->request->data('assignid');
            $updatedData = array('assigned_lotid' => $assignid);
            $orders = $this->OrderLotDetails->patchEntity($order, $updatedData);
            $this->OrderLotDetails->save($orders);
        }
    }

    public function waitingTimeByStatus($orderid) {
        /* Insert Waiting Time Per Status */
        $this->loadModel('Notifications');
        $this->loadModel('Users');
        $this->loadModel('WaitingTime');
        $orderid = $orderid;
        $spendtime = 0;
        $orderdata = $this->Orders->get($orderid);
        $user = $this->Users->get($orderdata->created_by);
        $organization = ($user->business_unit) ? $user->business_unit : 0;
        $average_status = Configure::read('average_status');
        $record_exist = $this->WaitingTime->find()->where(['order_id' => $orderid])->count();
        if ($record_exist > 0) {
            $this->WaitingTime->deleteAll(['order_id' => $orderid]);
        }
        foreach ($average_status as $status) {
            $notification = $this->Notifications->find()->where(['comments' => $status, 'order_id' => $orderid])->first();
            if (!empty($notification->id)) {
                $notificationid = $this->Notifications->find()->where(['id >' => $notification->id, 'order_id' => $orderid])->first();
                if (!empty($notificationid->id)) {
                    $to_time = strtotime($notification->created_on);
                    $from_time = strtotime($notificationid->created_on);
                    $spendtime = round(abs($to_time - $from_time) / 60, 2);
                } else {
                    $spendtime = 0;
                }
            } else {
                $spendtime = 0;
            }

            $waiting_time = $this->WaitingTime->newEntity();
            $waiting_time_add = $this->WaitingTime->patchEntity($waiting_time, $this->request->getData());
            $waiting_time_add->business_unit_id = $organization;
            $waiting_time_add->order_id = $orderid;
            $waiting_time_add->status = $status;
            $waiting_time_add->time = $spendtime;
            $this->WaitingTime->save($waiting_time_add);
        }
        /* Insert Waiting Time Per Status */
    }

    public function totalWaitingTime() {
        $users = $this->request->session()->read('Auth.User');
        $this->loadModel('WaitingTime');
        $buid = ($users['business_unit']) ? $users['business_unit'] : 1;
        $options = array(
            'conditions' => array('WaitingTime.business_unit_id' => $buid),
            'group' => 'WaitingTime.status'
        );
        $totalTime = 0;
        $average_time = $this->WaitingTime->find('all', $options)->select(['status' => 'WaitingTime.status', 'average' => 'SUM(WaitingTime.time)/COUNT(WaitingTime.time)'])->toArray();
        if ($average_time != "") {
            foreach ($average_time as $time) {
                $totalTime += $time->average;
            }
            $totalTime = round($totalTime);
        }
        return $totalTime;
    }

    public function testUploadCsvFinal() {
        die();
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $this->loadModel('Tools');
        $this->loadModel('Recipes');
        $this->loadModel('ProcessParameterValues');
        //$file_path = ROOT . "/csv/new/Non-Dielectric.csv"; //change files here
        $file_path = ROOT . "/csv/new/Anneal.csv"; //change files here
        //$file_path = ROOT . "/csv/new/Chemical-Mechanical-Processing.csv"; //change files here
        //$file_path = ROOT . "/csv/new/Dielectric-Films.csv"; //change files here
        //$file_path = ROOT . "/csv/new/Ion-Implantation.csv"; //change files here
        //$file_path = ROOT . "/csv/new/Lithography.csv"; //change files here
        //$file_path = ROOT . "/csv/new/Measurement.csv"; //change files here
        //$file_path = ROOT . "/csv/new/Metallization.csv"; //change files here
        //$file_path = ROOT . "/csv/new/Reactive-Ion-Etch.csv"; //change files here
        $file_path = ROOT . "/csv/new/Wet-Chemical-Processing.csv"; //change files here
        if (file_exists($file_path)) {

            $row = 1;
            $rowdata = 0;
            $recipeIDs = '';
            if (($handle = fopen($file_path, "r")) !== FALSE) {

                $n = 0;
                while (($row = fgetcsv($handle, 1000, ",")) !== FALSE) {
                    $dbFiled = [];
                    if ($rowdata == 0) {
                        $rowdata++;
                        continue;
                    }
                    $dbFileds['id'] = trim($row[0]);
                    $recipeIDs .= trim($row[0]).',';
                    $recipeExist = $this->Recipes->find()->select(['Recipes.id', 'Recipes.tool_id', 'Recipes.equipment_recipe_name', 'Recipes.recipeid', 'Recipes.pd_id', 'Recipes.routeid', 'Recipes.recipe_name', 'Recipes.recipe_type', 'Tools.tool_name', 'Tools.hex_id', 'BusinessUnits.name', 'Departments.name', 'ProcessType.process_type'])->where(['Recipes.id' => $dbFileds['id']])->contain(['Tools', 'BusinessUnits', 'Departments', 'ProcessType'])->first();
                    $recipeExistss = '';
                    if ($recipeExistss) {
                        // pr($recipeExist);
                        //die();
                        if ($rowdata > 0) {
                            //echo $row[7];
                            $toolsdata = $this->Tools->find()->where(['hex_id' => $row[8]])->first();
                            //echo "hello";
                            //pr($toolsdata);
                            if (isset($toolsdata->id)) {
                                $dbFileds['tool_id'] = $toolsdata->id; // get
                            } else {
                                $dbFileds['tool_id'] = 0;
                            }
                            //echo $dbFileds['tool_id'].'<br>';
                        }
//                      $Recipes = $this->Recipes->newEntity();
//                      $Recipes = $this->Recipes->patchEntity($Recipes, $dbFileds);
//                      $Recipes = $this->Recipes->save($Recipes);
                        $recipe_id = $recipeExist->id;
                        $recipe_name = $recipeExist->recipe_name;
                        $recipeid = $recipeExist->recipeid;
                        $routeid = $recipeExist->routeid;
                        $pd_id = $recipeExist->pd_id;
                        $equipment_recipe_name = $recipeExist->equipment_recipe_name;
                        $recipe_type = $recipeExist->recipe_type;
                        $process_type = $recipeExist->process_type['process_type'];
                        $department = $recipeExist->department['name'];
                        $business_unit = $recipeExist->business_unit['name'];
                        $tool_name = $recipeExist->tool['tool_name'];
                        $tool_id = $recipeExist->tool_id;
                        $hex_id = $recipeExist->tool['hex_id'];
                        //exit;
                        //pr($dbFileds);
                        if ($recipe_id) {
                            if (trim($recipe_name) != trim($row[1])) {
                                //$dbFiled['recipe_name'] = trim($row[1]);
                                //$this->updateRecipeByCsv($recipe_id,$dbFiled);
                            }

                            if (trim($recipeid) != trim($row[2])) {
                                //echo $recipe_id;
                                //echo trim($recipeid). '<------------>' . trim($row[2]).'<br>';
//                                echo "hello".$dbFileds['id'].'<br>';
//                                $n++;
                                $dbFiled['recipeid'] = trim($row[2]);
                                //$this->updateRecipeByCsv($recipe_id,$dbFiled);
                            }
                            if (trim($routeid) != trim($row[4])) {
                                echo trim($routeid) . '<------------>' . trim($row[4]) . '<br>';
//                                echo "hello".$dbFileds['id'].'<br>';
//                                $n++;
                                $dbFiled['routeid'] = trim($row[4]);
//                                if($dbFiled['routeid'] = ""){
//                                    $dbFiled['routeid'] = null;
//                                }
                                //$this->updateRecipeByCsv($recipe_id,$dbFiled);
                            }
                            if (trim($pd_id) != trim($row[3])) {
                                //echo $recipe_id;
                                //echo trim($pd_id). '<------------>' . trim($row[3]).'<br>';
//                                echo "hello".$dbFileds['id'].'<br>';
//                                $n++;
//                                $dbFiled['pd_id'] = trim($row[3]);
//                                $this->updateRecipeByCsv($recipe_id,$dbFiled);
                            }

                            if (trim($equipment_recipe_name) != trim($row[5])) {
                                //echo trim($equipment_recipe_name). '<------------>' . trim($row[5]).'<br>';
//                                echo "hello".$dbFileds['id'].'<br>';
//                                $n++;
                                $dbFiled['equipment_recipe_name'] = trim($row[5]);
                                if ($dbFiled['equipment_recipe_name'] != 'NA') {
                                    //$this->updateRecipeByCsv($recipe_id,$dbFiled);
                                }
                            }
                            //echo $tool_id.'-------'.$dbFileds['tool_id']."</br>";
                            if (trim($tool_id) != trim($dbFileds['tool_id'])) {
                                //echo trim($tool_id). '<------------>' . trim($dbFileds['tool_id']).'<br>';
//                                echo "hello".$dbFileds['id'].'<br>';
//                                $n++;
                                if ($dbFileds['tool_id'] != 0) {
                                    $dbFiled['tool_id'] = $dbFileds['tool_id'];
                                    //$this->updateRecipeByCsv($recipe_id,$dbFiled);
                                }
                            }
                        } else {
                            //pr($row);
                        }
                        $rowdata++;
                        //echo $dbFileds['id'];
                        //echo "recipe exist </br>";
                    }//End of if recipe already exist
                    else {
                        echo $dbFileds['id'];
                        //echo $rowdata++;
                        echo "recipe not exist </br>";
                    }
                }
                echo "<br>";
                echo $recipeIDs;
                fclose($handle);
                echo "Count:-" . $rowdata;
                echo '<br>' . $n;
            }
            echo $row;
            exit;
        } else {
            echo "No file here";
        }
        echo "huree";
    }

    public function testUploadCsvNew() {
        //die();
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $this->loadModel('Tools');
        $this->loadModel('Recipes');
        $this->loadModel('ProcessParameterValues');
        //$file_path = ROOT . "/csv/Recipecorrected.csv";
        //$file_path = ROOT . "/Recipecorrected.csv";
        $file_path = ROOT . "/csv/TestServer_DuplicateRecipes9-13.csv"; //delete duplicate recipes
        //$file_path = ROOT . "/csv/forlive/inactiverecipes.csv";
        //$file_pathh = ROOT . "/csv/recipes.csv";
        //$process_type_id = 13;

        if (file_exists($file_path)) {
            $recipeids = array();
            $row = 1;
            $rowdata = 0;
            $recipeIDs = '';
            if (($handle = fopen($file_path, "r")) !== FALSE) {

                $n = 0;
                while (($row = fgetcsv($handle, 1000, ",")) !== FALSE) {
                    //pr($row);
                    //die();
                    $dbFiled = [];
                    if ($rowdata == 0) {
                        $rowdata++;
                        continue;
                    }
                    $dbFileds['id'] = trim($row[0]);
                    //$recipeIDs .= trim($row[0]).',';
                    $tobedelete = trim($row[1]);
                    $dbFiled['status'] = 4;
                    //$this->updateRecipeByCsv($dbFileds['id'],$dbFiled);
                    if($tobedelete == 1){
                        $recipeIDs .= trim($row[0]).',';
                        //echo "yes".'------'.$tobedelete;
                        $dbFiled['status'] = 4;
                        $n++;
                        //$this->updateRecipeByCsv($dbFileds['id'],$dbFiled);
                    }else{
                        //echo "No".'------'.$tobedelete;
                    }
//                    echo "<br>";
                    //$recipeExist = $this->Recipes->find()->select(['Recipes.id', 'Recipes.tool_id', 'Recipes.recipeid', 'Recipes.pd_id', 'Recipes.routeid', 'Recipes.recipe_name', 'Recipes.recipe_type', 'Tools.tool_name', 'Tools.hex_id', 'BusinessUnits.name', 'Departments.name', 'ProcessType.process_type'])->where(['Recipes.id' => $dbFileds['id']])->contain(['Tools', 'BusinessUnits', 'Departments', 'ProcessType'])->first();
                    //echo $recipeExist->status;
                    //echo "<br>";
                    //$recipeids[] = $recipeExist->id;

                    $recipeExists = false;
                    if ($recipeExists) {
                        echo "hey";
                        die();
                        if ($rowdata > 0) {
                            $toolsdata = $this->Tools->find()->where(['hex_id' => $row[7]])->first();
                            if (isset($toolsdata->id)) {
                                $dbFileds['tool_id'] = $toolsdata->id; // get
                            } else {
                                $dbFileds['tool_id'] = 0;
                            }
                        }

//                        $Recipes = $this->Recipes->newEntity();
//                        $Recipes = $this->Recipes->patchEntity($Recipes, $dbFileds);
//                        $Recipes = $this->Recipes->save($Recipes);
                        $recipe_id = $recipeExist->id;
                        $recipe_name = $recipeExist->recipe_name;
                        $recipeid = $recipeExist->recipeid;
                        $routeid = $recipeExist->routeid;
                        $pd_id = $recipeExist->pd_id;
                        $recipe_type = $recipeExist->recipe_type;
                        $process_type = $recipeExist->process_type['process_type'];
                        $department = $recipeExist->department['name'];
                        $business_unit = $recipeExist->business_unit['name'];
                        $tool_name = $recipeExist->tool['tool_name'];
                        $hex_id = $recipeExist->tool['hex_id'];
                        $tool_id = $recipeExist->tool_id;
                        //exit;
                        //pr($dbFileds);
                        if ($recipe_id) {
                            if ($recipe_type == '2') {
                                $recipe_type = 'BOTH';
                            } else if ($recipe_type == '1') {
                                $recipe_type = 'BEOL';
                            } else if ($recipe_type == '0') {
                                $recipe_type = 'FEOL';
                            } else {
                                $recipe_type = '';
                            }


                            if (trim($recipe_name) != trim($row[1])) {
                                //echo $recipe_id;
                                //$dbFiled['recipe_name'] = trim($row[1]);
                                //$this->updateRecipeByCsv($recipe_id,$dbFiled);
                            }

                            if (trim($recipeid) != trim($row[2])) {
                                //echo $recipe_id;
                                //$dbFiled['recipeid'] = trim($row[2]);
                                //$this->updateRecipeByCsv($recipe_id,$dbFiled);
                            }
                            if (trim($routeid) != trim($row[4])) {
                                //echo $recipe_id."-".$routeid."----------".$row[4];
                                //echo "<br>";
                                //$dbFiled['routeid'] = trim($row[4]);
                                //$this->updateRecipeByCsv($recipe_id,$dbFiled);
                                $n++;
                            }

                            if (trim($pd_id) != trim($row[3])) {
                                //echo $recipe_id."-".$pd_id."----------".$row[3];
                                //echo "<br>";
                                //$dbFiled['pd_id'] = trim($row[3]);
                                //$this->updateRecipeByCsv($recipe_id,$dbFiled);
                            }

                            if (trim($business_unit) != trim($row[5])) {

                            }

                            if (trim($department) != trim($row[6])) {

                            }

                            if (trim($tool_id) != trim($dbFileds['tool_id'])) {
                                //echo trim($tool_id). '<------------>' . trim($dbFileds['tool_id']).'<br>';
//                                echo "hello".$dbFileds['id'].'<br>';
//                                $n++;
//                                if($dbFileds['tool_id'] != 0){
//                                    $dbFiled['tool_id'] =  $dbFileds['tool_id'];
//                                    $this->updateRecipeByCsv($recipe_id,$dbFiled);
//                                }
                            }

                            if (trim($hex_id) != trim($row[7])) {

                            }

                            if (trim($tool_name) != trim($row[8])) {

                            }
//                            echo $n;
//                            if($dbFileds['id'] == 14){
//                                die();
//                            }

                            if (trim($recipe_type) != trim($row[9])) {
                                //echo trim($recipe_type). '<------------>' . trim($row[9]).'<br>';
                                if (trim($row[9]) != '') {
                                    if (trim($row[9]) == 'BEOL') {
                                        $recipe_type = '1';
                                    } else if (trim($row[9]) == 'FEOL') {
                                        $recipe_type = '0';
                                    } else {
                                        $recipe_type = '2';
                                    }
                                    $dbFiled['recipe_type'] = $recipe_type;
                                    //$this->updateRecipeByCsv($recipe_id,$dbFiled);
                                }
                            }

                            if (trim($process_type) != trim($row[10])) {

                            }

                            //$dbFiled['status'] = 4;
                            //$this->updateRecipeByCsv($recipe_id,$dbFiled);
                            //echo $recipe_id .' ----- '. trim($row[0]).'<br>';
                            //echo $recipe_name .' ----- '. trim($row[1]).'<br>';
                            //echo $business_unit .' ----- '. trim($row[5]).'<br>';
                            //echo $department .' ----- '. trim($row[6]).'<br>';
                            //echo $hex_id .' ----- '. trim($row[7]).'<br>';
                            //echo $tool_name .' ----- '. trim($row[8]).'<br>';
                            //echo $recipe_type .' ----- '. trim($row[9]).'<br>'; // changed
                            //echo $process_type .' ----- '. trim($row[10]).'<br>';
                        } else {
                            //pr($row);
                        }
                        $rowdata++;
                    }//End of if recipe already exist
                    else {
                        //echo $rowdata++;
                        //echo "recipe not exist </br>";
                    }
                }
                //pr($recipeids);
                //$recipeExist = $this->Recipes->find()->select(['Recipes.id'])->where(['Recipes.id NOT IN' => $recipeids ,'Recipes.id <=' => 1644])->contain(['RecipeParameters','RecipeParameterValues'])->hydrate(false)->toArray();
                //pr($recipeExist);
//                $ids = array();
//                $ids = "";
//                foreach($recipeExist as $recipeExis){
//                    $ids .= ','.$recipeExis['id'];
//                    $dbFiled['status'] = 4;
//                    //$this->updateRecipeByCsv($recipeExis['id'],$dbFiled);
//                    //$this->deleteRecpieWithAss($recipeExis['id']); for delete recipe with associated table recoreds.
//                }
                //echo $ids;
                echo "<br>";
                echo $recipeIDs;
                fclose($handle);
                //echo "Count:-" . $rowdata;
                //echo '<br>' . $n;
            }
            echo $row;
            exit;
        } else {
            echo "No file here";
        }
        echo "huree";
    }

    public function deleteRecpieWithAss($id) {
        //echo $id.',';
        $Recipes = $this->Recipes->get($id);
        $result = $this->Recipes->delete($Recipes);
        echo $result . ',';
    }

    public function updateRecipeByCsv($recipe_id, $dbFileds) {
        //$this->loadModel('Recipes');
        //pr($dbFileds);
        $Recipes = $this->Recipes->get($recipe_id);
        $Recipes = $this->Recipes->patchEntity($Recipes, $dbFileds, ['validate' => 'Update']);
        //pr($Recipes);
        //die();
        if ($this->Recipes->save($Recipes)) {
            echo "success,";
        } else {
            echo "failed";
        };
    }

    public function testUploadCsv() {
        die();
        $this->loadModel('Tools');
        $this->loadModel('Recipes');
        $this->loadModel('ProcessParameterValues');
        //$file_path = ROOT . "/csv/Non-Dielectric.csv"; $process_type_id = 16;
        //$file_path = ROOT . "/csv/Dielectric-Films.csv"; $process_type_id = 3;
        //$file_path = ROOT . "/csv/Anneal.csv"; $process_type_id = 2; //Minutes 1
        //$file_path = ROOT . "/csv/Measurment.csv"; $process_type_id = 6;
        //$file_path = ROOT . "/csv/Reactive-Ion-Etch.csv"; $process_type_id = 11;
        //$file_path = ROOT . "/csv/Lithography.csv"; $process_type_id = 5;
        //$file_path = ROOT . "/csv/Ion-Implantation.csv"; $process_type_id = 4;
        //$file_path = ROOT . "/csv/Wet-Chemical-Processing.csv"; $process_type_id = 12;
        //$file_path = ROOT . "/csv/Chemical-Mechanical-Processing.csv"; $process_type_id = 1;
        //$file_path = ROOT . "/csv/metallization.csv"; $process_type_id = 13;
        
        //$file_path = ROOT . "/csv/new/Non-Dielectric.csv"; $process_type_id = 16;//change files here
        //$file_path = ROOT . "/csv/new/Anneal.csv"; $process_type_id = 2; //Minutes 1 //change files here
        //$file_path = ROOT . "/csv/new/Chemical-Mechanical-Processing.csv"; $process_type_id = 1; //change files here
        //$file_path = ROOT . "/csv/new/Dielectric-Films.csv"; $process_type_id = 3;//change files here
        //$file_path = ROOT . "/csv/new/Ion-Implantation.csv"; $process_type_id = 4;//change files here
        //$file_path = ROOT . "/csv/new/Lithography.csv"; $process_type_id = 5;//change files here
        //$file_path = ROOT . "/csv/new/Measurement.csv"; $process_type_id = 6;//change files here
        //$file_path = ROOT . "/csv/new/Metallization.csv"; $process_type_id = 13;//change files here
        //$file_path = ROOT . "/csv/new/Reactive-Ion-Etch.csv"; $process_type_id = 11;//change files here
        //$file_path = ROOT . "/csv/new/Wet-Chemical-Processing.csv"; $process_type_id = 12;//change files here
        
        //$file_path = ROOT . "/csv/MetallizationEdit.csv"; $process_type_id = 13;

        //$file_path = ROOT . "/csv/3102019/ChemicalMechanicalProcessingRecipes.csv"; $process_type_id = 222; //Minutes 1 //change files here
        
        //$file_path = ROOT . "/csv/23102019/Metalization.csv"; $process_type_id = 13;
        //$file_path = ROOT . "/csv/23102019/Dielectric(new).csv"; $process_type_id = 3;
        //$file_path = ROOT . "/csv/23102019/Non-Dielectric(new).csv"; $process_type_id = 13;
        
        
        //$file_path = ROOT . "/csv/30102019test/Non-DielectricFilmsRecipesExcel.csv"; $process_type_id = 16;//change files here
        //$file_path = ROOT . "/csv/30102019test/AnnealRecipesExcel.csv"; $process_type_id = 2; //Minutes 1 //change files here
        //$file_path = ROOT . "/csv/30102019test/ChemicalMechanicalProcessingRecipesExcel.csv"; $process_type_id = 1; //change files here
        //$file_path = ROOT . "/csv/30102019test/DielectricFilmsRecipesExcel.csv"; $process_type_id = 3;//change files here
        //$file_path = ROOT . "/csv/30102019test/IonImplantationRecipesExcel.csv"; $process_type_id = 4;//change files here
        //$file_path = ROOT . "/csv/30102019test/LithographyRecipesExcel.csv"; $process_type_id = 5;//change files here
        //$file_path = ROOT . "/csv/30102019test/MeasurmentRecipesExcel.csv"; $process_type_id = 6;//change files here
        //$file_path = ROOT . "/csv/30102019test/MetallizationRecipesExcel.csv"; $process_type_id = 13;//change files here
        //$file_path = ROOT . "/csv/30102019test/ReactiveIonEtchingRecipesExcel.csv"; $process_type_id = 11;//change files here
        //$file_path = ROOT . "/csv/30102019test/WetChemicalProcessingRecipesExcel.csv"; $process_type_id = 12;//change files here
        
        //$file_path = ROOT . "/csv/05112019/Non-DielectricFilmsRecipes.csv"; $process_type_id = 16;//change files here
        //$file_path = ROOT . "/csv/05112019/AnnealRecipes.csv"; $process_type_id = 2; //Minutes 1 //change files here
        //$file_path = ROOT . "/csv/05112019/ChemicalMechanicalProcessingRecipes.csv"; $process_type_id = 1; //change files here
        //$file_path = ROOT . "/csv/05112019/DielectricFilmsRecipes.csv"; $process_type_id = 3;//change files here
        //$file_path = ROOT . "/csv/05112019/IonImplantationRecipes.csv"; $process_type_id = 4;//change files here
        //$file_path = ROOT . "/csv/05112019/LithographyRecipes.csv"; $process_type_id = 5;//change files here
        //$file_path = ROOT . "/csv/05112019/MeasurmentRecipes.csv"; $process_type_id = 6;//change files here
        //$file_path = ROOT . "/csv/05112019/MetallizationRecipes.csv"; $process_type_id = 13;//change files here
        //$file_path = ROOT . "/csv/05112019/ReactiveIonEtchingRecipes.csv"; $process_type_id = 11;//change files here
        //$file_path = ROOT . "/csv/05112019/WetChemicalProcessingRecipes.csv"; $process_type_id = 12;//change files here
        
        //$file_path = ROOT . "/csv/forlive/AnnealRecipesExcel.csv"; $process_type_id = 2; //Minutes 1 //change files here
        //$file_path = ROOT . "/csv/forlive/ChemicalMechanicalProcessingRecipesExcel.csv"; $process_type_id = 1; //change files here
        //$file_path = ROOT . "/csv/forlive/DielectricFilmsRecipesExcel.csv"; $process_type_id = 3;//change files here
        //$file_path = ROOT . "/csv/forlive/IonImplantationRecipesExcel.csv"; $process_type_id = 4;//change files here
        //$file_path = ROOT . "/csv/forlive/LithographyRecipesExcel.csv"; $process_type_id = 5;//change files here
        //$file_path = ROOT . "/csv/forlive/MeasurmentRecipesExcel.csv"; $process_type_id = 6;//change files here
        //$file_path = ROOT . "/csv/forlive/MetallizationRecipesExcel.csv"; $process_type_id = 13;//change files here
        $file_path = ROOT . "/csv/forlive/Non-DielectricFilmsRecipesExcel.csv"; $process_type_id = 16;//change files here
        //$file_path = ROOT . "/csv/forlive/ReactiveIonEtchingRecipesExcel.csv"; $process_type_id = 11;//change files here
        //$file_path = ROOT . "/csv/forlive/WetChemicalProcessingRecipesExcel.csv"; $process_type_id = 12;//change files here
        
        if (file_exists($file_path)) {

            $row = 1;
            $rowdata = 0;
            $recipesIds = '';
            
            if (($handle = fopen($file_path, "r")) !== FALSE) {
                while (($row = fgetcsv($handle, 1000, ",")) !== FALSE) {

                    if ($rowdata == 0) {
                        $rowdata++;
                        continue;
                    }
                    //$row = utf8_encode($row);
                    //$row = array_map("utf8_encode", $row); //a
                    //$num = count($data);
                    //echo "<p> $num fields in line $row: <br /></p>\n906";
                    $row++;
                    $dbFileds = array();
                    //$dbFileds['pd_id'] = trim($row[0]);
                    //$dbFileds['recipe_name'] = trim($row[1]);
                    //$dbFileds['recipeid'] = trim($row[2]) ? trim($row[2]) : 0;
                    //$dbFileds['routeid'] = trim($row[3]);
                    //$dbFileds['description'] = trim($row[6]);
                    //$dbFileds['business_unit_id'] = 1;
                    //$dbFileds['department_id'] = 15;
                    //$dbFileds['recipe_type'] = 0;
                    //$dbFileds['recipe_depd_id'] = 0;
                    //$dbFileds['created_by'] = 3;
                    
                    $dbFileds['id'] = trim($row[0]);
                    $dbFileds['pd_id'] = trim($row[3]);
                    $dbFileds['recipe_name'] = utf8_encode(trim($row[1]));
                    $dbFileds['recipeid'] = trim($row[2]) ? trim($row[2]) : 0;
                    $dbFileds['routeid'] = trim($row[4]);
                    //$dbFileds['description'] = trim($row[6]);
                    //$dbFileds['business_unit_id'] = 1;
                    //$dbFileds['department_id'] = 15;
                    //$dbFileds['recipe_type'] = 0;
                    //$dbFileds['recipe_depd_id'] = 0;
                    //$dbFileds['created_by'] = 3;
                    //pr($dbFileds);
                    $recipeExist = $this->Recipes->find()->where(['id' => $dbFileds['id']])->first();
                    //echo $process_type_id;
                    //pr($recipeExist);
                    //echo "hureedde";
                    //die();

                    if ($recipeExist ) {
                            $toolId = 0;
                            if ($rowdata > 0) {
                                $toolsdata = $this->Tools->find()->where(['hex_id' => $row[7]])->first();
                                if (isset($toolsdata->id)) {
                                    $toolId = $toolsdata->id; // get
                                } else {
                                    $toolId = 0;
                                }
                            }
                            //echo $recipeExist->recipe_name.'----------------------'.$dbFileds['recipe_name'].'<br>';
                            if($recipeExist->recipe_name != $dbFileds['recipe_name']){
                                //echo "recipe name not match";
                            };
                            //echo $recipeExist->tool_id.'-----------'.$toolId.'<br>';
                            
                            if(!empty($toolsdata)){
                                $processTypeIdss = $toolsdata->process_type_id;
                                $processTypeIds = explode(",",$processTypeIdss);
                                //pr($processTypeIds);
                                if(!in_array($process_type_id,$processTypeIds)){
                                    $daaaattt  = $this->Tools->get($toolsdata->id);
                                    $processTypeIdss = $processTypeIdss.','.$process_type_id;
                                    $daaaattt->process_type_id = $processTypeIdss;
//                                    $save = $this->Tools->save($daaaattt);
//                                    if($save){
//                                        echo "heee";
//                                        //die();
//                                    }
                                    //die();
                                    //pr($daaaattt);
                                    echo $dbFileds['id'].'-Process-<br>';
                                }
                                //echo $dbFileds['id'].'----'.$processTypeIds.'<br>';
                            }
                            
                            if($recipeExist->tool_id != $toolId){
                                //echo $dbFileds['id'];
                                echo $dbFileds['id'].'---'.$recipeExist->tool_id.'-----------'.$toolId.'<br>';
    //                            echo $recipeExist->id;
    //                            echo "<br>";
    //                            echo $recipeExist->tool_id.'--'.  $toolId ;
    //                            echo "<br>";
                                echo "tool id not match<br>";
    //                            echo "<br>";
                                $dbFileds['tool_id'] = $toolId;

                            };

                            //pr($recipeExist);
                            //pr($dbFileds);
                            if ($recipeExist->routeid != trim($row[4])) {
                                //echo '<br>'.trim($row[0]).' --- '.'Not Match routeid'.$recipeExist->routeid . '---' . trim($row[4]) . '<br>';
                            }

                            if ($recipeExist->pd_id != trim($row[3])) {
                                echo '<br>'.trim($row[0]).' --- '.'Not Match pd_id, '. $recipeExist->pd_id . '---' . trim($row[3]) . '<br>';
                            }
                            //pr($dbFileds);
                            //$this->updateRecipeByCsv($recipeExist->id,$dbFileds);
                            //die();
                            //pr($recipeExist);

    //                        $Recipes = $this->Recipes->newEntity();
    //                        $Recipes = $this->Recipes->patchEntity($Recipes, $dbFileds);
    //                        $Recipes = $this->Recipes->save($Recipes);
                            $recipe_id = $recipeExist->id;
                            $recipesIds .= $recipeExist->id.',';
                            $recipe_process_type = $recipeExist->recipe_process_type;
                            ////exit;
                            // echo $recipe_id.'--'.$recipeExist->recipeid."<br>";
    //                         pr($dbFileds);
                            if ($recipe_id) {

                                if ($process_type_id == 13) { //check
                                    //Metallization
                                    //echo $recipe_id . '<br>';
                                    if ($recipe_process_type != $process_type_id) {
                                        echo $recipe_id . '---' . $recipe_process_type . '<br>';
                                        $dbFiled = [];
                                        $dbFiled['recipe_process_type'] = $process_type_id;
                                        // pr($dbFiled);
                                        //$this->loadModel('RecipeParameters');
                                        //$this->RecipeParameters->deleteAll(['recipe_id' => $recipe_id]);
                                        //$this->loadModel('RecipeParameterValues');
                                        //$this->RecipeParameterValues->deleteAll(['recipe_id' => $recipe_id]);
                                        //$this->updateRecipeByCsv($recipe_id,$dbFiled);
                                    }
                                    if ($parameter_value = trim($row[11])) { // use 13 in case of final recipe file
                                        //Material
                                        //$this->updateSingleLevelParameterValue(76, $parameter_value, $recipe_id, $process_type_id);
                                    }

    //                                if ($parameter_value = trim($row[8])) {
    //                                    $this->updateSingleLevelParameterValue(40, $parameter_value, $recipe_id, $process_type_id);
    //                                }

                                    if ($parameter_value = utf8_encode(trim($row[12]))) { // use 14 in case of final recipe file
                                        //Thickness
                                        $parameter_value = str_replace('Å', '', $parameter_value);
                                        //$this->updateThicknessParameterValue(77, $parameter_value, $recipe_id, $process_type_id);
                                    }else{
                                        $this->loadModel('RecipeParameterValues');
                                        //$this->RecipeParameterValues->deleteAll(['recipe_id' => $recipe_id,'process_parameter_id'=>16]);
                                    }

                                    if ($parameter_value = $row[13]) { // use 15 in case of final recipe file
                                        //Process Type
                                        //$this->updateSingleLevelParameterValue(78, $parameter_value, $recipe_id, $process_type_id);
                                    }

    //                                if ($parameter_value = trim($row[11])) {
    //                                   $this->updateThicknessParameterValue(43, $parameter_value, $recipe_id, $process_type_id);
    //                                }

                                    if ($parameter_value = $row[14]) { // use 16 in case of final recipe file
                                        //Application
                                        //$this->updateSingleLevelParameterValue(79, $parameter_value, $recipe_id, $process_type_id);
                                    }
    //
    //                                if ($parameter_value = $row[16]) {
    //                                    $this->updateThicknessParameterValue(61, $parameter_value, $recipe_id, $process_type_id);
    //                                }
    //
    //                                if ($parameter_value = $row[14]) {
    //                                    $this->updateThicknessParameterValue(45, $parameter_value, $recipe_id, $process_type_id);
    //                                }
    //
                                    //$paramIDValue[76] = trim($row[11]);
    //                                $paramIDValue[40] = trim($row[8]);
                                    $paramIDValue[77] = trim($row[12]) ? trim($row[12]) . 'Å' : '';
                                    //$paramIDValue[78] = trim($row[13]);
    //                                $paramIDValue[43] = trim($row[11]) ? trim($row[7]) . 'Å' : '';
                                    //$paramIDValue[79] = trim($row[14]);
                                    //pr($paramIDValue);
    //                                $paramIDValue[61] = trim($row[13]) ? trim($row[13]) . 'Å' : '';
    //                                $paramIDValue[45] = trim($row[14]);
                                }

                                if ($process_type_id == 16) { //check
                                    //'Å','nm','µm'  Non DielectricFilms
                                    echo $recipe_id.'<br>';
                                    if ($recipe_process_type != $process_type_id) {
                                        echo $recipe_id . '---' . $recipe_process_type . '<br>';
                                        $dbFiled = [];
                                        //$this->loadModel('RecipeParameters');
                                        //$this->RecipeParameters->deleteAll(['recipe_id' => $recipe_id]);
                                        //$this->loadModel('RecipeParameterValues');
                                        //$this->RecipeParameterValues->deleteAll(['recipe_id' => $recipe_id]);
                                        $dbFiled['recipe_process_type'] = $process_type_id;
                                        // pr($dbFiled);
                                        //$this->updateRecipeByCsv($recipe_id,$dbFiled);
                                    }
                                    //$this->loadModel('RecipeParameterValues');
                                    //$this->RecipeParameterValues->deleteAll(['recipe_id' => $recipe_id]);
                                    if ($parameter_value = utf8_encode(trim($row[11]))) { // Thickness // use 12 in case of final recipe file
                                        $parameter_value = str_replace('Å', '', $parameter_value);
                                        //$this->updateThicknessParameterValue(55, $parameter_value, $recipe_id, $process_type_id);
                                    }else{
                                        $this->loadModel('RecipeParameterValues');
                                        //$this->RecipeParameterValues->deleteAll(['recipe_id' => $recipe_id,'process_parameter_id'=>16]);
                                    }

                                    if ($parameter_value = trim($row[12])) { //Material // use 13 in case of final recipe file
                                        //echo $parameter_value;
                                        //$this->updateSingleLevelParameterValue(56, $parameter_value, $recipe_id, $process_type_id);
                                    }

                                    if ($parameter_value = utf8_encode(trim($row[13]))) { // Temprature // use 14 in case of final recipe file
                                        //echo $parameter_value;
                                        $parameter_value = str_replace('°C', '', $parameter_value);
                                        //$this->updateUnitParameterValue(57, $parameter_value, $recipe_id, $process_type_id, '°C');
                                    }

                                    if ($parameter_value = $row[14]) { // use 15 in case of final recipe file
//                                        echo $parameter_value;
//                                        die();
                                        //$this->updateSingleLevelParameterValue(58, $parameter_value, $recipe_id, $process_type_id); 
                                    }
                                    $paramIDValue[55] = trim($row[11]) ? trim($row[11]) . 'Å' : '';
                                    //$paramIDValue[56] = trim($row[12]);
                                    //$paramIDValue[57] = trim($row[13]) ? trim($row[13]) . '°C' : '';
                                    //$paramIDValue[58] = trim($row[14]);
                                }
    //
                                if ($process_type_id == 3) { //check
                                    //'Å','nm','µm'  DielectricFilms
                                    echo $recipe_id . '<br>';
                                    if ($recipe_process_type != $process_type_id) {
                                        echo $recipe_id . '---' . $recipe_process_type . '<br>';
                                        $dbFiled = [];
                                        $dbFiled['recipe_process_type'] = $process_type_id;
    //                                    $this->loadModel('RecipeParameters');
    //                                    $this->RecipeParameters->deleteAll(['recipe_id' => $recipe_id]);
    //                                    $this->loadModel('RecipeParameterValues');
    //                                    $this->RecipeParameterValues->deleteAll(['recipe_id' => $recipe_id]);
                                        //pr($dbFiled);
                                        //$this->updateRecipeByCsv($recipe_id,$dbFiled);
                                    }
                                    if ($parameter_value = utf8_encode(trim($row[11]))) { // Thickness // use 12 in case of final recipe file
                                        $parameter_value = str_replace('Å', '', $parameter_value);
                                        //echo "hello";
                                        //die();
                                        //$this->RecipeParameterValues->deleteAll(['recipe_id' => $recipe_id,'process_parameter_id'=>8]);
                                        //Thickness
                                        //$this->updateThicknessParameterValue(8, $parameter_value, $recipe_id, $process_type_id);
                                    }else{
                                        $this->loadModel('RecipeParameterValues');
                                        //$this->RecipeParameterValues->deleteAll(['recipe_id' => $recipe_id,'process_parameter_id'=>8]);
                                    }

                                    if ($parameter_value = trim($row[12])) { //Material // use 13 in case of final recipe file
                                        //echo $parameter_value;
                                        //$this->updateSingleLevelParameterValue(9, $parameter_value, $recipe_id, $process_type_id);
                                    }

                                    if ($parameter_value = utf8_encode(trim($row[13]))) {  // Temprature // use 14 in case of final recipe file
                                        //echo $parameter_value;
                                        $parameter_value = str_replace('°C', '', $parameter_value);
                                        //$this->updateUnitParameterValue(10, $parameter_value, $recipe_id, $process_type_id, '°C');
                                    }

                                    if ($parameter_value = $row[14]) { // Process Type // use 15 in case of final recipe file
                                        //echo $parameter_value;
                                        //$this->updateSingleLevelParameterValue(11, $parameter_value, $recipe_id, $process_type_id);
                                    }
                                    $paramIDValue[8] = trim($row[11]) ? trim($row[11]) . 'Å' : '';
                                    //$paramIDValue[9] = trim($row[12]);
                                    //$paramIDValue[10] = trim($row[13]) ? trim($row[13]) . '°C' : '';
                                    //$paramIDValue[11] = trim($row[14]);
                                }
    //
                                if ($process_type_id == 1) { //check
                                    //ChemicalMechanicalProcessing
                                    echo $recipe_id . '<br>';
                                    if ($recipe_process_type != $process_type_id) {
                                        echo $recipe_id . '---' . $recipe_process_type . '<br>';
                                        $dbFiled = [];
                                        $dbFiled['recipe_process_type'] = $process_type_id;
                                        // pr($dbFiled);
                                        //$this->updateRecipeByCsv($recipe_id,$dbFiled);
                                    }
                                    if ($parameter_value = trim($row[11])) {  // use 13 in case of final recipe file
                                        //$this->updateSingleLevelParameterValue(80, $parameter_value, $recipe_id, $process_type_id);
                                    }

                                    if ($parameter_value = trim($row[12])) { // use 14 in case of final recipe file
                                        //$this->updateSingleLevelParameterValue(81, $parameter_value, $recipe_id, $process_type_id);
                                    }

                                    $paramIDValue[80] = trim($row[11]);
                                    $paramIDValue[81] = trim($row[12]);
                                }
    //
                                if ($process_type_id == 12) { //check
                                    //WetChemicalProcessing
                                    echo $recipe_id . '<br>';
                                    if ($recipe_process_type != $process_type_id) {
                                        echo $recipe_id . '---' . $recipe_process_type . '<br>';
                                        $dbFiled = [];
                                        $dbFiled['recipe_process_type'] = $process_type_id;
                                        // pr($dbFiled);
                                        //$this->updateRecipeByCsv($recipe_id,$dbFiled);
                                    }
    //                              if ($parameter_value = trim($row[5])) {
    //                                  //$this->updateSingleLevelParameterValue(59, $parameter_value, $recipe_id, $process_type_id);
    //                              }

                                    if ($parameter_value = trim($row[11])) { // use 12 in case of final recipe file
                                        //$this->updateSingleLevelParameterValue(82, $parameter_value, $recipe_id, $process_type_id);
                                    }

                                    if ($parameter_value = trim($row[7])) { // use 13 in case of final recipe file
                                        //$this->updateSingleLevelParameterValue(83, $parameter_value, $recipe_id, $process_type_id);
                                    }

                                    //$paramIDValue[59] = trim($row[5]);
                                    $paramIDValue[82] = trim($row[11]);
                                    $paramIDValue[83] = trim($row[7]);
                                }
    //
    //
    //
                                if ($process_type_id == 4) { //check
                                    // IonImplantation
                                    echo $recipe_id.'<br>';
                                    if ($recipe_process_type != $process_type_id) {
                                        echo $recipe_id . '---' . $recipe_process_type . '<br>';
                                        $dbFiled = [];
                                        $dbFiled['recipe_process_type'] = $process_type_id;
                                        // pr($dbFiled);
                                        //$this->updateRecipeByCsv($recipe_id,$dbFiled);
                                    } 
                                    if ($parameter_value = trim($row[11])) { // use 13 in case of final recipe file
                                        //$this->updateSingleLevelParameterValue(12, $parameter_value, $recipe_id, $process_type_id);
                                    }

                                    if ($parameter_value = trim($row[12])) { // use 14 in case of final recipe file
                                        //echo $parameter_value.'<br>';
                                        //$this->updateSingleLevelParameterValue(13, $parameter_value, $recipe_id, $process_type_id);
                                    }

                                    if ($parameter_value = trim($row[13])) { // use 15 in case of final recipe file
                                        //$this->updateSingleLevelParameterValue(14, $parameter_value, $recipe_id, $process_type_id);
                                    }

                                    $paramIDValue[12] = trim($row[11]);
                                    $paramIDValue[13] = trim($row[12]);
                                    $paramIDValue[14] = trim($row[13]);
                                }
    //
    //
    //
                                if ($process_type_id == 5) { //check
                                    //Lithography
                                    echo $recipe_id . '<br>';
                                    if ($recipe_process_type != $process_type_id) {
                                        echo $recipe_id . '---' . $recipe_process_type . '<br>';
                                        $dbFiled = [];
                                        $dbFiled['recipe_process_type'] = $process_type_id;
                                        // pr($dbFiled);
                                        //$this->updateRecipeByCsv($recipe_id,$dbFiled);
                                    }
                                    if ($parameter_value = trim($row[17])) { // use 18 in case of final recipe file
                                        //echo $parameter_value;
                                        //Coat/Develop Only
                                        //$this->updateSingleLevelParameterValue(53, $parameter_value, $recipe_id, $process_type_id);
                                    }
                                    if ($parameter_value = trim($row[11])) { // use 12 in case of final recipe file
                                        //echo $parameter_value.'<br>';
                                        //Material
                                        $parameter_value = explode(",",$parameter_value);
                                        //pr($parameter_value);
                                        //$this->updateSingleLevelParameterValue(15, $parameter_value, $recipe_id, $process_type_id);
                                        if(!empty($parameter_value)){
//                                            foreach($parameter_value as $parameter_val){
//                                                $parameter_val =  trim($parameter_val);
//                                                $this->updateSingleLevelParameterValue(15, $parameter_val, $recipe_id, $process_type_id);
//                                            }
                                        }
                                        
                                    }
                                    if ($parameter_value = trim($row[12])) { // use 13 in case of final recipe file
                                        //echo $parameter_value;
                                        //Thickness
                                        //$this->updateThicknessParameterValue(16, $parameter_value, $recipe_id, $process_type_id);
                                    }else{
                                        $this->loadModel('RecipeParameterValues');
                                        //$this->RecipeParameterValues->deleteAll(['recipe_id' => $recipe_id,'process_parameter_id'=>16]);
                                    }


                                    if ($parameter_value = trim($row[13])) { // use 14 in case of final recipe file
                                        //echo $parameter_value;
                                        //Pattern Type
                                        //$this->updateSingleLevelParameterValue(19, $parameter_value, $recipe_id, $process_type_id);
                                    }
                                    if ($parameter_value = trim($row[14])) { // use 15 in case of final recipe file
                                        //echo $parameter_value;
                                        //Reticle
                                        //$this->updateSingleLevelParameterValue(20, $parameter_value, $recipe_id, $process_type_id);
                                    }
                                    if ($parameter_value = trim($row[15])) { // use 16 in case of final recipe file
                                        //echo $parameter_value;
                                        //Level
                                        //$this->updateSingleLevelParameterValue(21, $parameter_value, $recipe_id, $process_type_id);
                                    }
                                    if ($parameter_value = trim($row[16])) { // use 17 in case of final recipe file
                                        //echo $parameter_value;
                                        //Alignment
                                        //$this->updateSingleLevelParameterValue(22, $parameter_value, $recipe_id, $process_type_id);
                                    }
                                    //$paramIDValue[53] = trim($row[17]);
                                    //$paramIDValue[15] = trim($row[11]);
                                    $paramIDValue[16] = trim($row[12]);

                                    //$paramIDValue[19] = trim($row[13]);
                                    //$paramIDValue[20] = trim($row[14]);
                                    //$paramIDValue[21] = trim($row[15]);
                                    //$paramIDValue[22] = trim($row[16]);
                                }
                                //die();
    //
    //
    //
                                if ($process_type_id == 11) { //check
                                    // ReactiveIonEtch
                                    //echo $recipe_id . '<br>';
                                    //echo $recipe_id.'<br>';
                                    if ($recipe_process_type != $process_type_id) {
                                        echo $recipe_id . '---' . $recipe_process_type . '<br>';
                                        $dbFiled = [];
                                        $dbFiled['recipe_process_type'] = $process_type_id;
                                        // pr($dbFiled);
                                        //$this->updateRecipeByCsv($recipe_id,$dbFiled);
                                    }
                                    if ($parameter_value = trim($row[11])) { // use 12 in case of final recipe file
                                        //$this->updateSingleLevelParameterValue(84, $parameter_value, $recipe_id, $process_type_id);
                                    }

                                    if ($parameter_value = trim($row[12])) { // use 13 in case of final recipe file
                                        //$this->updateSingleLevelParameterValue(85, $parameter_value, $recipe_id, $process_type_id);
                                    }

                                    if ($parameter_value = trim($row[13])) { // use 14 in case of final recipe file
                                        //$this->updateSingleLevelParameterValue(86, $parameter_value, $recipe_id, $process_type_id);
                                    }

                                    $paramIDValue[84] = trim($row[11]);
                                    //$paramIDValue[85] = trim($row[12]);
                                    //$paramIDValue[86] = trim($row[13]);
                                }
    //
                                if ($process_type_id == 6) { //check
                                    //Measurment
                                    echo $recipe_id.'<br>';
                                    if ($recipe_process_type != $process_type_id) {
                                        echo $recipe_id . '---' . $recipe_process_type . '<br>';
                                        $dbFiled = [];
                                        $dbFiled['recipe_process_type'] = $process_type_id;
                                        // pr($dbFiled);
                                        //$this->updateRecipeByCsv($recipe_id,$dbFiled);
                                    }
                                    if ($parameter_value = trim($row[11])) { // use 13 in case of final recipe file
                                        //echo $recipe_id.'<br>';
                                        //$this->updateSingleLevelParameterValue(23, $parameter_value, $recipe_id, $process_type_id);
                                    }

                                    $paramIDValue[23] = trim($row[5]);
                                }



                                if ($process_type_id == 2) { //check
                                    //Anneal
                                    //echo "annral";
                                    //echo $recipe_id . '<br>';
                                    if ($recipe_process_type != $process_type_id) {
                                        echo 'Processtype change'.'--'.$recipe_id . '---' . $recipe_process_type . '<br>';
                                        $dbFiled = [];
                                        $dbFiled['recipe_process_type'] = $process_type_id;
                                        // pr($dbFiled);
                                        //$this->updateRecipeByCsv($recipe_id,$dbFiled);
                                    }
                                    if ($parameter_value = trim($row[11])) { // use 11 in case of final recipe file
                                        //echo"anneal";
                                        //$this->updateUnitParameterValue(5, $parameter_value, $recipe_id, $process_type_id, 'Minutes');
                                    }
                                    if ($parameter_value = trim($row[12])) { // use 12 in case of final recipe file
                                        //$this->updateUnitParameterValue(6, $parameter_value, $recipe_id, $process_type_id, '°C');
                                    }

                                    if ($parameter_value = trim($row[13])) { // use 13 in case of final recipe file
                                        //$this->updateSingleLevelParameterValue(7, $parameter_value, $recipe_id, $process_type_id);
                                    }

                                    $paramIDValue[5] = trim($row[11]) ? trim($row[11]) . 'Minutes' : ''; //change row columne here too
                                    $paramIDValue[6] = trim($row[12]) ? trim($row[12]) . '°C' : ''; //change row columne here too
                                    $paramIDValue[7] = trim($row[13]); //change row columne here too
                                }
                                pr($paramIDValue);
                                //$this->updateProcessParameter($recipe_id, $process_type_id, $paramIDValue,$dbFileds['recipe_name']);

                            } else {
                                //pr($row);
                            }
                            $rowdata++;
                        
                    }//End of if recipe already exist
                    else {

                        echo "recipe not exist-----" . $dbFileds['recipeid'] . " </br>";
                        //pr($dbFileds);
                    }
                }
                //echo $recipesIds;
                fclose($handle);
                //echo "Count:-" . $rowdata;
            }

            exit;
        }
    }

    public function updateThicknessParameterValue($process_parameter_id, $parameter_value, $recipe_id, $process_type_id) {
        $this->loadModel('ProcessParameterValues');
        //$unit = 'Å';
        $unit = 'nm';
        if ($exist = $this->ProcessParameterValues->find()->where(['process_parameter_id' => $process_parameter_id, 'parameter_value' => $parameter_value, 'measurement_unit' => $unit])->first()) {

            $updateRecipeValues['recipe_id'] = $recipe_id;
            $updateRecipeValues['process_parameter_id'] = $process_parameter_id;
            $updateRecipeValues['process_parameter_value_id'] = $exist->id;
            $this->updateRecipeValues($updateRecipeValues, $process_type_id);
        } else {
            $measurement = $this->calculateMeasurements($parameter_value, $unit);
            foreach ($measurement['value'] as $key => $measurements) {
                if($measurement['unit'][$key] == "nm"){
                    $ProcessParameterValues = $this->ProcessParameterValues->newEntity();
                    $ProcessParameterValueFields['process_parameter_id'] = $process_parameter_id;
                    $ProcessParameterValueFields['parameter_value'] = $measurements;

    //                                pr($ProcessParameterValueFields);
                    $ProcessParameterValues = $this->ProcessParameterValues->patchEntity($ProcessParameterValues, $ProcessParameterValueFields);
                    $ProcessParameterValues->measurement_unit = $measurement['unit'][$key];
                    $ProcessParameterValues = $this->ProcessParameterValues->save($ProcessParameterValues);
                    $updateRecipeValues['recipe_id'] = $recipe_id;
                    $updateRecipeValues['process_parameter_id'] = $process_parameter_id;
                    $updateRecipeValues['process_parameter_value_id'] = $ProcessParameterValues->id;
                    $this->updateRecipeValues($updateRecipeValues, $process_type_id);
                }                
            }
        }
    }

    public function updateUnitParameterValue($process_parameter_id, $parameter_value, $recipe_id, $process_type_id, $unit) {
        //echo 'recipe'.$recipe_id.'<br>';
        $this->loadModel('ProcessParameterValues');
        
        if ($exist = $this->ProcessParameterValues->find()->where(['process_parameter_id' => $process_parameter_id, 'parameter_value' => $parameter_value, 'measurement_unit' => $unit])->first()) {
            //echo '$exist'.'<br>';
            $updateRecipeValues['recipe_id'] = $recipe_id;
            $updateRecipeValues['process_parameter_id'] = $process_parameter_id;
            $updateRecipeValues['process_parameter_value_id'] = $exist->id;
        } else {
            //echo '$Notexist';
            $ProcessParameterValues = $this->ProcessParameterValues->newEntity();
            $ProcessParameterValueFields['process_parameter_id'] = $process_parameter_id;
            $ProcessParameterValueFields['parameter_value'] = $parameter_value;

//                                pr($ProcessParameterValueFields);
            $ProcessParameterValues = $this->ProcessParameterValues->patchEntity($ProcessParameterValues, $ProcessParameterValueFields);
            $ProcessParameterValues->measurement_unit = $unit;
            $ProcessParameterValues = $this->ProcessParameterValues->save($ProcessParameterValues);
            $updateRecipeValues['recipe_id'] = $recipe_id;
            $updateRecipeValues['process_parameter_id'] = $process_parameter_id;
            $updateRecipeValues['process_parameter_value_id'] = $ProcessParameterValues->id;
        }
        $this->updateRecipeValues($updateRecipeValues, $process_type_id);
    }

    public function updateSingleLevelParameterValue($process_parameter_id, $parameter_value, $recipe_id, $process_type_id) {
        $this->loadModel('ProcessParameterValues');
        
        if(is_array($parameter_value)){
            $nodelete = "yes";
            $this->loadModel('RecipeParameterValues');
            $this->RecipeParameterValues->deleteAll(['recipe_id' => $recipe_id, 'process_parameter_id' => $process_parameter_id]);
            foreach($parameter_value as $parameter_val){
                if ($exist = $this->ProcessParameterValues->find()->where(['process_parameter_id' => $process_parameter_id, 'parameter_value' => $parameter_val])->first()) {

                    $updateRecipeValues['recipe_id'] = $recipe_id;
                    $updateRecipeValues['process_parameter_id'] = $process_parameter_id;
                    $updateRecipeValues['process_parameter_value_id'] = $exist->id;
                } else {
                    $ProcessParameterValues = $this->ProcessParameterValues->newEntity();
                    $ProcessParameterValueFields['process_parameter_id'] = $process_parameter_id;
                    $ProcessParameterValueFields['parameter_value'] = $parameter_val;
        //                                pr($ProcessParameterValueFields);
                    $ProcessParameterValues = $this->ProcessParameterValues->patchEntity($ProcessParameterValues, $ProcessParameterValueFields);
                    $ProcessParameterValues = $this->ProcessParameterValues->save($ProcessParameterValues);
                    $updateRecipeValues['recipe_id'] = $recipe_id;
                    $updateRecipeValues['process_parameter_id'] = $process_parameter_id;
                    $updateRecipeValues['process_parameter_value_id'] = $ProcessParameterValues->id;
                }
                $this->updateRecipeValues($updateRecipeValues, $process_type_id,$repeat = null,$nodelete);
            }
        }else{            
            if ($exist = $this->ProcessParameterValues->find()->where(['process_parameter_id' => $process_parameter_id, 'parameter_value' => $parameter_value])->first()) {

                $updateRecipeValues['recipe_id'] = $recipe_id;
                $updateRecipeValues['process_parameter_id'] = $process_parameter_id;
                $updateRecipeValues['process_parameter_value_id'] = $exist->id;
            } else {
                $ProcessParameterValues = $this->ProcessParameterValues->newEntity();
                $ProcessParameterValueFields['process_parameter_id'] = $process_parameter_id;
                $ProcessParameterValueFields['parameter_value'] = $parameter_value;
    //                                pr($ProcessParameterValueFields);
                $ProcessParameterValues = $this->ProcessParameterValues->patchEntity($ProcessParameterValues, $ProcessParameterValueFields);
                $ProcessParameterValues = $this->ProcessParameterValues->save($ProcessParameterValues);
                $updateRecipeValues['recipe_id'] = $recipe_id;
                $updateRecipeValues['process_parameter_id'] = $process_parameter_id;
                $updateRecipeValues['process_parameter_value_id'] = $ProcessParameterValues->id;
            }
            $this->updateRecipeValues($updateRecipeValues, $process_type_id);
        }
    }

    public function updateProcessParameter($recipe_id, $process_type_id, $paramIDValue, $recipeNameBycsv) {
        //echo $recipe_id;
        $this->loadModel('RecipeParameters');
        $this->loadModel('Recipes');
        //$this->RecipeParameterValues->deleteAll(['recipe_id' => $recipe->id, 'status' => 3]);
        $paramIDValue = array_filter($paramIDValue);
        $recipeName = '';
        if (!empty($paramIDValue)) {
            //$this->RecipeParameters->deleteAll(['recipe_id' => $recipe_id]);
            foreach ($paramIDValue as $key => $values) {
                $this->RecipeParameters->deleteAll(['recipe_id' => $recipe_id,'process_parameter_id' => $key]); //to delete single recipe parameters against process parameters
                $RecipeParameters = $this->RecipeParameters->newEntity();
                $updateRecipeValues['recipe_id'] = $recipe_id;
                $updateRecipeValues['process_parameter_id'] = $key;
                $RecipeParameters = $this->RecipeParameters->patchEntity($RecipeParameters, $updateRecipeValues);
                $RecipeParameters->process_type_id = $process_type_id;
                $RecipeParameters = $this->RecipeParameters->save($RecipeParameters);
                $recipeName .= $values . ', ';
            }
        }
        $this->loadModel('ProcessType');
        //$ProcessType= $this->ProcessType->get($process_type_id);
        //$recipeName = trim($recipeName,', ').'-'.$ProcessType->process_type;
        $Recipes = $this->Recipes->get($recipe_id);
        //$Recipes->recipe_name = $recipeName;
        $Recipes->recipe_name = $recipeNameBycsv;
        //$this->Recipes->save($Recipes);
    }

    public function updateRecipeName($id = null, $recipename = null, $i = null) {
        $this->loadModel('RecipeParameterValues');
        $this->loadModel('Recipes');
        //echo $recipename; die;
        if (!empty($recipename) && !empty($id)) {
            $recipe = $this->Recipes->get($id, [
                'contain' => []
            ]);
            $recipe = $this->Recipes->patchEntity($recipe, array());


            $kk = $this->RecipeParameterValues->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                            return $row['process_type']['process_type'];
                        }])->contain('ProcessType')->where(['RecipeParameterValues.recipe_id' => $id])->hydrate(false)->toArray();
            //pr($kk); die;
            $recipe->recipe_name = $recipename . "-" . implode(",", array_unique(array_values($kk)));

            //die;
            // pr($recipe); die;
            $recipe_save = $this->Recipes->save($recipe);
            //return $recipe_save;
        }
    }

    public function updateProcessParameterDieletric() {

        $this->loadModel('RecipeParameters');
        $this->loadModel('RecipeParameterValues');
        $this->loadModel('Recipes');
        $this->loadModel('ProcessParameterValues');
        $this->loadModel('Tools');
        $i = 0;
        $type = '';
        $recipedata = $this->Recipes->find()->hydrate(false)->toArray();
        foreach ($recipedata as $data) {

            if ($data['recipe_process_type'] != 0) {
                if (in_array($data['recipe_process_type'], array(3, 16))) {
                    if ($data['recipe_process_type'] == 3) {
                        $type = "Dielectric Films";
                    } else {
                        $type = "Non-Dielectric Films";
                    }
                    /* $data1 = $this->RecipeParameterValues->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                      return $row['process_parameter_value']['parameter_value']."".$row['process_parameter_value']['measurement_unit'];
                      }])->contain(['ProcessParameterValues'])->where(['RecipeParameterValues.recipe_id' => $data['id'],'RecipeParameterValues.process_parameter_id' => 9])->hydrate(false)->toArray();
                      //$data = $this->RecipeParameterValues->find()->where(['recipe_id' => 868]);
                      $data2 = $this->RecipeParameterValues->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                      return $row['process_parameter_value']['parameter_value']."".$row['process_parameter_value']['measurement_unit'];
                      }])->contain(['ProcessParameterValues'])->where(['RecipeParameterValues.recipe_id' => $data['id'],'RecipeParameterValues.process_parameter_id' => 8])->hydrate(false)->toArray();

                      $newarr = array();
                      $newarr[] = ($data1) ? implode(",",array_values($data1)) : "";
                      $newarr[] = ($data2) ? implode(",",array_values($data2)) : "";
                      echo implode(",",array_filter($newarr))."--".$data['id']."</br>";
                      }
                      else
                      {
                      $data1 = $this->RecipeParameterValues->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                      return $row['process_parameter_value']['parameter_value']."".$row['process_parameter_value']['measurement_unit'];
                      }])->contain(['ProcessParameterValues'])->where(['RecipeParameterValues.recipe_id' => $data['id'],'RecipeParameterValues.process_parameter_id' => 56])->hydrate(false)->toArray();
                      //$data = $this->RecipeParameterValues->find()->where(['recipe_id' => 868]);
                      $data2 = $this->RecipeParameterValues->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                      return $row['process_parameter_value']['parameter_value']."".$row['process_parameter_value']['measurement_unit'];
                      }])->contain(['ProcessParameterValues'])->where(['RecipeParameterValues.recipe_id' => $data['id'],'RecipeParameterValues.process_parameter_id' => 55])->hydrate(false)->toArray();

                      $newarr = array();
                      $newarr[] = ($data1) ? implode(",",array_values($data1)) : "";
                      $newarr[] = ($data2) ? implode(",",array_values($data2)) : "";
                      echo implode(",",array_filter($newarr))."--".$data['id']."</br>";
                      } */
                    $data1 = $this->RecipeParameterValues->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                                    return $row['process_parameter_value']['parameter_value'] . "" . $row['process_parameter_value']['measurement_unit'];
                                }])->contain(['ProcessParameterValues'])->where(['RecipeParameterValues.recipe_id' => $data['id'], 'RecipeParameterValues.process_parameter_id IN' => array(9, 56)])->hydrate(false)->toArray();
                    //$data = $this->RecipeParameterValues->find()->where(['recipe_id' => 868]);
                    $data2 = $this->RecipeParameterValues->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                                    return $row['process_parameter_value']['parameter_value'] . "" . $row['process_parameter_value']['measurement_unit'];
                                }])->contain(['ProcessParameterValues'])->where(['RecipeParameterValues.recipe_id' => $data['id'], 'RecipeParameterValues.process_parameter_id IN' => array(8, 55)])->hydrate(false)->toArray();

                    $newarr = array();
                    $newarr[] = ($data1) ? implode(", ", array_values($data1)) : "";
                    $newarr[] = ($data2) ? implode(", ", array_values($data2)) : "";
                    if (!empty(implode(",", array_filter($newarr)))) {
                        $i++;
                        $this->updateRecipeName($data['id'], implode(", ", array_filter($newarr)), $i);
                    }
                }
            } else {
                if (!empty($data['tool_id'])) {

                    $tools = $this->Tools->get($data['tool_id']);
                    if (!empty($tools->process_type_id)) {
                        $datas = explode(",", $tools->process_type_id);
                        if (!empty($datas[0]) && in_array($datas[0], array(3, 16))) {
                            if ($datas[0] == 3) {
                                $type = "Dielectric Films";
                            } else {
                                $type = "Non-Dielectric Films";
                            }


                            $data1 = $this->RecipeParameterValues->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                                            return $row['process_parameter_value']['parameter_value'] . "" . $row['process_parameter_value']['measurement_unit'];
                                        }])->contain(['ProcessParameterValues'])->where(['RecipeParameterValues.recipe_id' => $data['id'], 'RecipeParameterValues.process_parameter_id IN' => array(9, 56)])->hydrate(false)->toArray();
                            //$data = $this->RecipeParameterValues->find()->where(['recipe_id' => 868]);
                            $data2 = $this->RecipeParameterValues->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                                            return $row['process_parameter_value']['parameter_value'] . "" . $row['process_parameter_value']['measurement_unit'];
                                        }])->contain(['ProcessParameterValues'])->where(['RecipeParameterValues.recipe_id' => $data['id'], 'RecipeParameterValues.process_parameter_id IN' => array(8, 55)])->hydrate(false)->toArray();

                            $newarr = array();
                            $newarr[] = ($data1) ? implode(", ", array_values($data1)) : "";
                            $newarr[] = ($data2) ? implode(", ", array_values($data2)) : "";
                            if (!empty(implode(",", array_filter($newarr)))) {
                                $i++;
                                $this->updateRecipeName($data['id'], implode(", ", array_filter($newarr)), $i);
                            }
                            /* }
                              else
                              {
                              // $rp = TableRegistry::get('RecipeParameterValues');
                              $data1 = $this->RecipeParameterValues->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                              return $row['process_parameter_value']['parameter_value']."".$row['process_parameter_value']['measurement_unit'];
                              }])->contain(['ProcessParameterValues'])->where(['RecipeParameterValues.recipe_id' => $data['id'],'RecipeParameterValues.process_parameter_id' => 56])->hydrate(false)->toArray();
                              //$data = $this->RecipeParameterValues->find()->where(['recipe_id' => 868]);
                              $data2 = $this->RecipeParameterValues->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                              return $row['process_parameter_value']['parameter_value']."".$row['process_parameter_value']['measurement_unit'];
                              }])->contain(['ProcessParameterValues'])->where(['RecipeParameterValues.recipe_id' => $data['id'],'RecipeParameterValues.process_parameter_id' => 55])->hydrate(false)->toArray();

                              $newarr = array();
                              $newarr[] = ($data1) ? implode(",",array_values($data1)) : "";
                              $newarr[] = ($data2) ? implode(",",array_values($data2)) : "";
                              echo implode(",",array_filter($newarr))."--".$data['id']."</br>";
                              } */
                        }
                    }
                }
            }
        }
        die;
    }

    public function updateRecipeValues($updateRecipeValues, $process_type_id, $repeat = null,$nodelete = null) {
        //pr($updateRecipeValues);
        $recipe_id = $updateRecipeValues['recipe_id'];
        $process_parameter_id = $updateRecipeValues['process_parameter_id'];
        $process_parameter_value_id = $updateRecipeValues['process_parameter_value_id'];
        if($nodelete != "yes"){
            $this->loadModel('RecipeParameterValues');
            $this->RecipeParameterValues->deleteAll(['recipe_id' => $recipe_id, 'process_parameter_id' => $process_parameter_id]);
        }
        
        if ($repeat) {
            for ($i = 0; $i < 3; $i++) {
                $updateRecipeValues['process_parameter_value_id'] = $updateRecipeValues['process_parameter_value_id'] + $i;
                $RecipeParameterValues = $this->RecipeParameterValues->newEntity();
                $RecipeParameterValues = $this->RecipeParameterValues->patchEntity($RecipeParameterValues, $updateRecipeValues);
                $RecipeParameterValues->process_type_id = $process_type_id;
                $RecipeParameterValues = $this->RecipeParameterValues->save($RecipeParameterValues);
                $updateRecipeValues['process_parameter_value_id'] = $updateRecipeValues['process_parameter_value_id'] - $i;
            }
        } else {
            //echo "hey";
            $RecipeParameterValues = $this->RecipeParameterValues->newEntity();
            $RecipeParameterValues = $this->RecipeParameterValues->patchEntity($RecipeParameterValues, $updateRecipeValues);
            $RecipeParameterValues->process_type_id = $process_type_id;
            $RecipeParameterValues = $this->RecipeParameterValues->save($RecipeParameterValues);
        }
    }

    public function loadLocalFiles() {
        if ($handle = opendir(ROOT . '/csv/alldata')) {

            while (false !== ($entry = readdir($handle))) {

                if ($entry != "." && $entry != "..") {
                    echo $query = "LOAD DATA LOCAL INFILE '" . ROOT . '/csv/alldata/' . $entry . "' INTO TABLE testing_table FIELDS TERMINATED BY ',' ENCLOSED BY '" . '"' . "' LINES TERMINATED BY '\\r\\n' (`1`,`2`,`3`,`4`,`5`,`6`,`7`,`8`,`9`,`10`,`11`,`12`,`13`,`14`,`15`);<br>";
//                    $conn = ConnectionManager::get('default');
//                    $stmt = $conn->execute($query);
//                    exit;
                }
            }
            closedir($handle);
        }

        exit;
    }

    public function updateLotDetails($csvId, $updateLotDetailArray) {
        $this->loadModel('OrderLotDetails');
        $this->loadModel('OrderDetails');
        $this->loadModel('WaferDetails');
        // [11]-wafer count
//        pr($updateLotDetailArray);exit;
        if (isset($updateLotDetailArray['order_id'])) {
            if ($orderData = $this->OrderLotDetails->find()->where(['order_id' => $updateLotDetailArray['order_id']])->hydrate(false)->toArray()) {
                $lotNumber = count($orderData) + 1;
            } else {
                $lotNumber = 1;
            }
            $entity = $this->OrderLotDetails->newEntity();
            $dbFileds['order_id'] = $updateLotDetailArray['order_id'];
            $dbFileds['lot_id'] = 'Lot-' . $lotNumber;
            $entity = $this->OrderLotDetails->patchEntity($entity, $dbFileds);
            if ($result = $this->OrderLotDetails->save($entity)) {
                $OrderLotDetailsId = $result->id;
                foreach ($updateLotDetailArray['data'] as $value) {
                    $recipe_id = $value['recipe_id'];
                    $waferCount = is_numeric($value['order_detail'][11]) ? $value['order_detail'][11] : 1;
                    $dbFileds = array();
                    $dbFileds['order_lot_details_id'] = $OrderLotDetailsId;
                    $dbFileds['order_id'] = $updateLotDetailArray['order_id'];
                    $dbFileds['recipe_id'] = $recipe_id;
                    for ($i = 1; $i < 26; $i++) {
                        if ($i <= $waferCount) {
                            $dbFileds['s' . $i] = 1;
                        } else {
                            $dbFileds['s' . $i] = 0;
                        }
                    }
                    $entity = $this->OrderDetails->newEntity();
                    $entity = $this->OrderDetails->patchEntity($entity, $dbFileds);

                    if ($result = $this->OrderDetails->save($entity)) {

                    }
                }
                $dbFileds = array();
                $dbFileds['order_lot_details_id'] = $OrderLotDetailsId;
                $dbFileds['order_id'] = $updateLotDetailArray['order_id'];
                $entity = $this->WaferDetails->newEntity();
                $entity = $this->WaferDetails->patchEntity($entity, $dbFileds);

                if ($result = $this->WaferDetails->save($entity)) {

                }
            }
            $conn = ConnectionManager::get('default');
            $query = "UPDATE testing_table1 SET `status`='7' WHERE id = '" . $csvId . "'";
            $stmt = $conn->execute($query);
        } else {
            return false;
        }
    }

    public function uploadOrderData($csvId, $orderNumber, $findOrderId, $userId, $createdOn, $WaferShipedOn, $completedOn, $waferCount, $orderStatus, $departmentId) {
        if ($findOrderId) {
            // if $orderNumber already exist add lot in order
            $this->loadModel('Orders');
            $this->loadModel('Tools');
            $this->loadModel('Recipes');
            $orderId = 0;
            if ($orderExist = $this->Orders->find()->where(['request_id' => $orderNumber])->first()) {
                $orderId = $orderExist->id;
            } else {
                $updateLotDetailArray = array();
                $entity = $this->Orders->newEntity();
                $dbFileds['status'] = $orderStatus;
                $dbFileds['wafer_count'] = $waferCount;
                $dbFileds['request_id'] = $orderNumber;
                $dbFileds['created_by'] = $userId;
                $dbFileds['created'] = $createdOn;
                $dbFileds['wafer_ship_date'] = $WaferShipedOn;
                $dbFileds['processing_complete_date'] = $completedOn;
                $dbFileds['program'] = $orderNumber;
                $entity = $this->Orders->patchEntity($entity, $dbFileds);
                if ($result = $this->Orders->save($entity)) {
                    $orderId = $result->id;
                } else {
                    echo "order error";
                    pr($entity);
                }
            }
            if ($orderId) {
                $conn = ConnectionManager::get('default');
                $query = "SELECT * FROM testing_table where `16` = '" . $findOrderId . "' order by id ASC";
                $stmt = $conn->execute($query);
                $results = $stmt->fetchAll('assoc');
                $updateLotDetailArray['order_id'] = $orderId;
                foreach ($results as $value) {
                    $toolNotExist = 0;
                    if (strpos($value[1], 'Lot') !== false) {

                    } else {
                        $recipeId = '';

                        if ($recipeExist = $this->Recipes->find()->where(['pd_id' => $value[4], 'routeid' => $value[6]])->first()) {
                            echo "recipe ID:-" . $recipeId = $recipeExist->id;
                        } else {

                            if ($tooldata = $this->Tools->find()->where(['hex_id' => $value[8]])->first()) {
                                $dbFileds = array();
                                $entity = $this->Recipes->newEntity();
                                $dbFileds['recipe_name'] = $value[4];
                                $dbFileds['pd_id'] = $value[4];
                                $dbFileds['routeid'] = $value[6];
                                $dbFileds['business_unit_id'] = 1;
                                $dbFileds['department_id'] = $departmentId;
                                $dbFileds['is_completed'] = 1;
                                $dbFileds['tool_id'] = $tooldata->id;
                                if ($tooldata->tool_type) {
                                    $dbFileds['recipe_type'] = $tooldata->tool_type;
                                }
                                $dbFileds['created_by'] = 3;
                                $entity = $this->Recipes->patchEntity($entity, $dbFileds);
                                if ($result = $this->Recipes->save($entity)) {
                                    $recipeId = $result->id;
                                } else {
                                    pr($entity);
                                }


                                echo "recipeNotExist<br>";
                            } else {
                                //Tool id not exist new tool
                                // 1- Tool id not exist
                                $query = "UPDATE testing_table SET `status`='1' WHERE id = '" . $value['id'] . "'";
                                $stmt = $conn->execute($query);
                                $toolNotExist = 1;
                            }
                        }

                        if ($recipeId) {
                            $updateLotDetailArray['data'][] = array('recipe_id' => $recipeId, 'order_detail' => $value);
                        } else {
                            // 2- Recipe id not exist
                            if ($toolNotExist) {
                                $query = "UPDATE testing_table SET `status`='2' WHERE id = '" . $value['id'] . "'";
                                $stmt = $conn->execute($query);
                            }
                        }
                    }
                }
                if (isset($updateLotDetailArray['data'])) {
                    return $this->updateLotDetails($csvId, $updateLotDetailArray);
                } else {
                    return false;
                }
            } else {
                return false;
            }
        } else {
            //upload blank recipe
            echo "upload blank recipe uploadOrder-Data";
            return false;
        }
    }

    public function createGetUser($emailId, $name, $department) {
        if ($emailId == 'Left TEL') {
            return array('userId' => 58, 'departmentId' => 19);
        } else {
            $this->loadModel('Users');
            //Find id or create new user
            //split name and save as first and last name
            if ($emailId) {
                if ($data = $this->Users->find()->where(['email' => $emailId])->first()) {
                    return array('userId' => $data->id, 'departmentId' => $data->department);
                } else {
                    $this->loadModel('Departments');
                    if ($data = $this->Departments->find()->where(['abbreviated_name' => $department])->first()) {
                        $departmentId = $data->id;
                    } else {
                        echo "in deparment else <br>";
                        $entity = $this->Departments->newEntity();
                        $dbFileds['name'] = $department;
                        $dbFileds['abbreviated_name'] = $department;
                        $dbFileds['business_unit_id'] = 1;
                        $dbFileds['created_by'] = 3;
                        $entity = $this->Departments->patchEntity($entity, $dbFileds);
                        $entity = $this->Departments->save($entity);
                        $departmentId = $entity->id;
                    }


                    $dbFileds = array();
                    $entity = $this->Users->newEntity();
                    $nameArray = @explode(' ', $name);
                    if (count($nameArray) > 1) {
                        $dbFileds['first_name'] = $nameArray[0];
                        $dbFileds['last_name'] = $nameArray[1];
                    } else {
                        $dbFileds['first_name'] = $name;
                        $dbFileds['last_name'] = $name;
                    }

                    $dbFileds['user_role_id'] = 3;
                    $dbFileds['business_unit'] = 1;
                    $dbFileds['department'] = $departmentId;
                    $dbFileds['created_by'] = 3;
                    $dbFileds['password'] = "user@1234";
                    $dbFileds['email'] = $emailId;
                    $dbFileds['phone'] = '00-000-000';


                    $entity = $this->Users->patchEntity($entity, $dbFileds);
                    if ($userData = $this->Users->save($entity)) {
                        return array('userId' => $userData->id, 'departmentId' => $departmentId);
                    } else {
                        pr($entity);
                        return "usererror";
                    }
                }
            }
            return false;
        }
    }

    public function createGetWaferId($waferType) {
        // if $waferType exist return id otherwise add it.
        $this->loadModel('WaferTypes');
        if ($waferType) {
            if ($data = $this->WaferTypes->find()->where(['waferid' => $waferType])->first()) {
                return $data->id;
            } else {
                $entity = $this->WaferTypes->newEntity();
                $dbFileds['wafer_type'] = $waferType;
                $dbFileds['waferid'] = $waferType;
                $dbFileds['created_by'] = 3;
                $entity = $this->WaferTypes->patchEntity($entity, $dbFileds);
                $entity = $this->WaferTypes->save($entity);
                //$waferhistory = new WaferTypesController;
                //$waferhistory->History->waferTypeHistory($entity->id);
                return $entity->id;
            }
        }
        return false;
    }

    public function returnDBDateFormat($date) {
        if ($date) {
            $dateArray = @explode('/', $date);
            if (!empty($dateArray) && count($dateArray) == 3) {
                return $dateArray[2] . '-' . $dateArray[1] . '-' . $dateArray[0];
            } else {
                return false;
            }
        } else {
            return false;
        }
    }

    public function updateLotOnOrderCsv() {

        $conn = ConnectionManager::get('default');
        $query = "SELECT * FROM testing_table1 where status = 5 order by id ASC";
        $stmt = $conn->execute($query);
        $results = $stmt->fetchAll('assoc');
        $v = 0;
        foreach ($results as $value) {
            $v++;
            if ($v > 350) {
                echo "500done";
                exit;
            }
            $order = str_replace(array(',', "'", '"'), array('', '', ''), $value[4]);
            $orderNumberArray = @explode('-', $order);
            if (is_array($orderNumberArray)) {
                if ($orderNumber = end($orderNumberArray)) {
                    if (is_numeric($orderNumber)) {
                        // echo $orderNumber .'=='. substr($orderNumber,-3).'=='.$value['id'].'<br>';
//                    pr($value);
                        if ($value[1] == 'y' or $value[1] == 'Y') {
                            $orderStatus = "shipped";
                        } else if ($value[1] == '') {
                            $orderStatus = "pending_wafer_service_approval";
                        } else {
                            $orderStatus = "cancelled_order";
                        }

                        $waferId = 0;
                        if ($value[12] != 'Provided' && $value[12] != 'provided' && $value[12] != '') {
                            //add wafer type if not exist
                            $waferId = $this->createGetWaferId($value[12]);
                        }

                        $createdOn = $this->returnDBDateFormat($value[13]); //created on
                        $WaferShipedOn = $this->returnDBDateFormat($value[14]); //wafer ship date
                        //$value[15]; //Input
                        $completedOn = $this->returnDBDateFormat($value[16]); //Complete date
                        //$value[17]; //PO recieved date
                        $createGetUser = $this->createGetUser($value[6], $value[5], $value[2]);
                        if ($createGetUser != 'usererror' && !empty($createGetUser)) {
                            $userId = $createGetUser['userId'];
                            $departmentId = $createGetUser['departmentId'];
                            $uploadOrderData = $this->uploadOrderData($value['id'], $order, $value[10], $userId, $createdOn, $WaferShipedOn, $completedOn, $value[11], $orderStatus, $departmentId);
                        } else {
//                        echo 'user creation error - 6';
                            //user creation error - 6
                            $query = "UPDATE testing_table1 SET `status`='6' WHERE id = '" . $value['id'] . "'";
                            $stmt = $conn->execute($query);
                        }
                    } else {
                        echo "Not Number : " . $orderNumber . '==' . substr($orderNumber, -3) . '==' . $value['id'] . '<br>';
                    }
                } else {
                    //If you are missing an Order ID DO NOT UPLOAD and flag it to be corrected. This should not happen
                    echo "Wrong :" . $value[4] . '==' . $value['id'] . '<br>';
                }
            }
        }

        /*
          $query = "SELECT * FROM testing_table1 where status != 1 order by id ASC";
          $stmt = $conn->execute($query);
          $results = $stmt ->fetchAll('assoc');
          $recCount = 0;
          foreach($results as $value)
          {

          if($str = substr(trim($value[10]),0,1))
          {
          //1-Good(1083), 2-Array(76),3-Not int(63),4-Blank(27), 5-have record, 6- user not created, 7- Uploaded
          if(is_numeric($str))
          {
          $explodeArray = array('space'=>' ','colon'=>":",'terminator'=>";",'backslash'=>'/','forwardslash'=>"\\",'comma'=>',','nopo'=>'nopo','breacket'=>'(');
          $explode = '';
          foreach($explodeArray as $key =>$terminator)
          {
          $explode = explode($terminator, $value[10]);
          if(count($explode)>1)
          {
          //                        $recCount ++;
          //                        echo $key." :- ".$value[10].'<br>';
          //                        $query = "UPDATE testing_table1 SET `status`='2' WHERE id = '".$value['id']."'";
          //                        $stmt = $conn->execute($query);
          break;
          }
          $explode = '';
          }
          if($explode == '')
          {
          //                        $recCount ++;
          //                        echo "Good :- ".$value[10].'<br>';
          //                        $query = "UPDATE testing_table1 SET `status`='1' WHERE id = '".$value['id']."'";
          //                        $stmt = $conn->execute($query);

          }
          }
          else
          {
          //                    $recCount ++;
          //                    echo "Not int :- ".$value[10].'<br>';
          //                    $query = "UPDATE testing_table1 SET `status`='3' WHERE id = '".$value['id']."'";
          //                    $stmt = $conn->execute($query);

          }
          }
          else
          {
          //                $recCount ++;
          //                echo "Not set :- ".$value[10].'<br>';
          //                $query = "UPDATE testing_table1 SET `status`='4' WHERE id = '".$value['id']."'";
          //                $stmt = $conn->execute($query);
          }
          }
          echo "count:-".$recCount;

         */


        /*
          //updateLotOnOrderCsv
          $query = "SELECT * FROM testing_table order by id ASC";
          $stmt = $conn->execute($query);
          $results = $stmt ->fetchAll('assoc');
          foreach($results as $value)
          {
          if (strpos($value[1], 'Lot') !== false)
          {
          $updateLot = trim(str_replace("Lot History for ", '', $value[1]),":");
          $query = "UPDATE `worldwaferdb`.`testing_table` SET `16` = '".$updateLot."' WHERE `testing_table`.`id` = '".$value['id']."'";
          $stmt = $conn->execute($query);
          }
          else
          {
          if($updateLot)
          {
          $query = "UPDATE testing_table SET `16`='".$updateLot."' WHERE id = '".$value['id']."'";
          $stmt = $conn->execute($query);
          }
          }

          }
         *
         */
        exit;
    }

    public function enterLotId($id) {
        $userlogin = $this->request->session()->read('Auth.User');

        $userid = $userlogin['id'];
        $data = $this->request->data();
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $current_user = $this->Auth->user();
        $lotid = $this->request->data('lotid');
        $order = $this->Orders->get($id);
        $lotid_arr = array();
        $lotid_stat_arr = array();
        $return = array();
        $insert = false;
        if (!empty($order->lotid)) {
            $lotid_arr = explode(",", $order->lotid);
            if (!empty($order->lotid_stat)) {
                $lotid_stat_arr = explode(",", $order->lotid_stat);
            }
            $lotid_arr_count = count($lotid_arr);
            $lotid_stat_arr_count = count($lotid_stat_arr);
            if ($lotid_arr_count == $lotid_stat_arr_count) {
                $lotid_stat_arr[] = '1';
            } else {
                foreach ($lotid_arr as $k => $lotid_array) {
                    if (isset($lotid_stat_arr[$k])) {
                        if (empty($lotid_stat_arr[$k])) {
                            $lotid_stat_arr[$k] = '1';
                        }
                    } else {
                        $lotid_stat_arr[$k] = '1';
                    }
                }
                $lotid_stat_arr[] = '1';
            }
            $lotid_arr[] = $lotid;
            $insert = true;
        } else {
            $lotid_arr[] = $lotid;
            $lotid_stat_arr[] = '1';
            //$return = $this->changeorderstatus($id,'entered_fab');
            $return = $this->changeorderstatusNew($id, 'processing');
            
        }
        $lotid = implode(",", $lotid_arr);
        $lotid_stat = implode(",", $lotid_stat_arr);
        if ($this->request->is('post')) {
            
            if(!empty($return)){
                if($return['status'] == "error"){
                    $data['msg'] = $return['msg'];
                    $data['status'] = $return['status'];
                    echo json_encode($data);
                    die();
                }
            }            
            $updatedData = array('lotid' => $lotid, 'lotid_stat' => $lotid_stat);
            $orders = $this->Orders->patchEntity($order, $updatedData);
            $orders->modified_by = $userid;
            if ($this->Orders->save($orders)) {
                $modelArray = array('OrderLotDetails', 'WaferDetails', 'OrderDetails', 'RequiredDocuments', 'OrderNotes');
                $historyData = $this->History->fetchHistoryData('Orders', $id, 'id', $modelArray);
                if ($historyData) {
                    $this->History->saveHistoryData($id, $historyData, 'OrderHistory', 'order_id', 'order_lot_details', 'wafer_details', 'order_details', 'OrderLotDetailHistory', 'WaferDetailHistory', 'OrderDetailHistory', 'order_lot_details_id', 'required_documents', 'RequiredDocumentHistory', 'order_notes', 'OrderNoteHistory');
                }
                
                $data['msg'] = 'LotId Assigned successfully!';
                $data['status'] = 'success';
                echo json_encode($data);
                die();
                //echo $return;
            } else {
                $data['msg'] = "LotId did't assigned, Please try again";
                $data['status'] = 'error';
                echo json_encode($data);
                die();
                //echo 0;
            }
        }
    }

    public function removeLotId($id) {
        $userlogin = $this->request->session()->read('Auth.User');
        //pr($userlogin);
        $userid = $userlogin['id'];
        $data = $this->request->data();
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $order = $this->Orders->get($id);
        $lotid_arr = explode(",", $order->lotid);
        $lotid_stat_arr = explode(",", $order->lotid_stat);
        if ($this->request->is('post')) {
            $lotid = $this->request->data('lotid');
            foreach ($lotid_arr as $k => $lotid_array) {
                if ($lotid_arr[$k] == $lotid) {
                    unset($lotid_arr[$k]);
                    unset($lotid_stat_arr[$k]);
                };
            }
            //$lotids = implode(",",$this->remove_array_item($lotid_arr,$lotid));
            $lotids = implode(",", $lotid_arr);
            $lotid_stats = implode(",", $lotid_stat_arr);
            $updatedData = array('lotid' => $lotids, 'lotid_stat' => $lotid_stats);
            $orders = $this->Orders->patchEntity($order, $updatedData);
            $orders->modified_by = $userid;
            if ($this->Orders->save($orders)) {
                $modelArray = array('OrderLotDetails', 'WaferDetails', 'OrderDetails', 'RequiredDocuments', 'OrderNotes');
                $historyData = $this->History->fetchHistoryData('Orders', $id, 'id', $modelArray);
                if ($historyData) {
                    $this->History->saveHistoryData($id, $historyData, 'OrderHistory', 'order_id', 'order_lot_details', 'wafer_details', 'order_details', 'OrderLotDetailHistory', 'WaferDetailHistory', 'OrderDetailHistory', 'order_lot_details_id', 'required_documents', 'RequiredDocumentHistory', 'order_notes', 'OrderNoteHistory');
                }
                echo 1;
            } else {
                echo 0;
            }
        }
    }

    public function remove_array_item($array, $item) {
        $index = array_search($item, $array);
        if ($index !== false) {
            unset($array[$index]);
        }

        return $array;
    }

    public function get_department_by_order() {
        $this->loadModel('Departments');
        $orderdata = $this->Orders->find()->where(['Orders.department' => 0])->hydrate(false)->toArray();
        $printdata = '';
        foreach ($orderdata as $data) {
            $departname = substr($data['request_id'], 0, -4);
            $deptdata = $this->Departments->find('all')->where(['Departments.abbreviated_name =' => trim($departname)])->first();
            if (!empty($deptdata->id)) {
                $orders = $this->Orders->get($data['id'], [
                    'contain' => []
                ]);
                $orders = $this->Orders->patchEntity($orders, $this->request->getData());
                $orders->department = $deptdata->id;
                $ordersave = $this->Orders->save($orders);
            } else {
                $printdata .= $data['id'] . "--this order not found department";
                $printdata .= "<br>";
            }
        }

        pr($printdata);
        die;
    }

    public function add_department() {
        $this->loadModel('Departments');
        $orderdata = $this->Orders->find()->where(['Orders.department' => 0])->hydrate(false)->toArray();
        $printdata = '';
        foreach ($orderdata as $data) {
            $departname = substr($data['request_id'], 0, -4);
            $deptdata = $this->Departments->find('all')->where(['Departments.abbreviated_name =' => trim($departname)])->first();
            if (!empty($deptdata->id)) {
                $orders = $this->Orders->get($data['id'], [
                    'contain' => []
                ]);
                $orders = $this->Orders->patchEntity($orders, $this->request->getData());
                $orders->department = $deptdata->id;
                $ordersave = $this->Orders->save($orders);
            } else {
                $department = $this->Departments->newEntity();
                $department = $this->Departments->patchEntity($department, $this->request->getData());
                $department->abbreviated_name = trim($departname);
                $department->name = trim($departname);
                $department->business_unit_id = 1;
                $department->created_by = 3;
                $this->Departments->save($department);
                $printdata .= $departname . "--this order not found department";
                $printdata .= "<br>";
            }
        }
        pr($printdata);
        die;
    }

    public function last_count_add() {
        $userid = $this->Auth->user('id');
        $this->loadModel('Departments');
        $conn = ConnectionManager::get('default');
        $sql_postpone = 'SELECT MAX(SUBSTRING(request_id,-3, 3)) AS countvalue,department FROM `orders` group by department';
        $stmt = $conn->execute($sql_postpone);
        $departmentcount = $stmt->fetchAll('assoc');
        foreach ($departmentcount as $count) {
            if ($count['department'] != 0) {
                $department = $this->Departments->get($count['department'], [
                    'contain' => []
                ]);
                $department = $this->Departments->patchEntity($department, $this->request->getData());
                $department->last_order_count = $count['countvalue'];
                $department->modified_by = $userid;
                $this->Departments->save($department);
            }
        }
    }

    public function add_request_format() {
        $userid = $this->Auth->user('id');
        $this->loadModel('Departments');
        $departments = $this->Departments->find('all', [
                    'contain' => ['BusinessUnits']
                ])->hydrate(false)->toArray();
        // pr($departments); die;
        foreach ($departments as $department) {
            $organization = $dept = $successor = '';
            /* if(!empty($department['business_unit']['abbreviated_name']))
              {
              $organization = $department['business_unit']['abbreviated_name']."-";
              } */
            $dpts = $this->Departments->get($department['id'], [
                'contain' => []
            ]);
            $dpts = $this->Departments->patchEntity($dpts, $this->request->getData());
            if (strpos($department['successor_flag'], "TTCA") !== false) {
                // $successor last_order_count $department['abbreviated_name'];
                $dpts->last_order_count = 0;
            } else {
                if ($department['successor_flag'] != "") {
                    $conn = ConnectionManager::get('default');
                    $sql_postpone = "SELECT MAX( SUBSTRING( request_id , -3, 3 ) ) AS countvalue FROM  `orders` WHERE  `request_id` LIKE '%" . $department["successor_flag"] . "%'";
                    $stmt = $conn->execute($sql_postpone);
                    $departmentcount = $stmt->fetchAll('assoc');
                    $dpts->last_order_count = ($departmentcount[0]['countvalue']) ? $departmentcount[0]['countvalue'] : 0;
                } else {
                    $dpts->last_order_count = 0;
                }
            }
            $dpts->modified_by = $userid;
            $save = $this->Departments->save($dpts);



            /* if(!empty($department['abbreviated_name']))
              {
              $dept = $department['abbreviated_name']."-";
              }

              if (strpos($dept, $organization) !== false) {
              $request_name = $dept;
              }
              else
              {
              $request_name = $organization.$dept;
              }
              echo $request_name;
              $deptdata = $this->Orders->find('all')->where(['Orders.request_id LIKE' => '%'.trim($request_name).'%'])->hydrate(false)->toArray();
              pr($deptdata); die; */
        }
    }

    public function orderslist() {
        $this->loadModel('Departments');
        $orderdata = $this->Orders->find()->hydrate(false)->toArray();
        $i = 0;
        foreach ($orderdata as $data) {
            $conn = ConnectionManager::get('default');
            $sql_postpone = "SELECT * FROM  `testing_table1` WHERE  `4` LIKE  '" . $data['request_id'] . "' LIMIT 1";
            $stmt = $conn->execute($sql_postpone);
            $getdata = $stmt->fetchAll('assoc');
            if (isset($getdata[0][13]) && !empty($getdata[0][13])) {
                $return = $this->isDate($getdata[0][13]);
                if ($return == 1) {
                    $newdate = $this->returnDBDateFormat($getdata[0][13]);
                    $orders = $this->Orders->get($data['id'], [
                        'contain' => []
                    ]);
                    $orders = $this->Orders->patchEntity($orders, $this->request->getData());
                    $orders->created = $newdate;
                    $orders->modified = $newdate;
                    $i++;
                    $ordersave = $this->Orders->save($orders);
                }
            }
        }
        echo $i;
        die;
    }

    public function isDate($string) {
        $matches = array();
        $pattern = '/^([0-9]{1,2})\\/([0-9]{1,2})\\/([0-9]{4})$/';
        if (!preg_match($pattern, $string, $matches))
            return false;
        if (!checkdate($matches[2], $matches[1], $matches[3]))
            return false;
        return true;
    }

    public function selectOrganization() {
        $this->loadModel('BusinessUnits');
        $bu = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['id' => 1])->hydrate(false)->toArray();
        $bu[0] = "Customer";
        sort($bu);
        return $bu;
    }

    public function selectWafers() {
        $this->loadModel('WaferTypes');
        $wafer_type = $this->WaferTypes->find('list', ['keyField' => 'id', 'valueField' => function ($row) {
                        return $row['wafer_type'] . ' / ' . $row['waferid'];
                    }])->where(['status' => 0, 'organization' => 1])->order(['WaferTypes.wafer_type' => 'asc'])->hydrate(false)->toArray();
        return $wafer_type;
    }

    public function updateWaferId() {
        $userlogin = $this->request->session()->read('Auth.User');
        //pr($userlogin);
        $userid = $userlogin['id'];
        $this->loadModel('WaferDetails');
        $postarr = $this->request->data();
        if (!empty($postarr['wafernum']) && !empty($postarr['val']) && !empty($postarr['wafernum']) && !empty($postarr['val'])) {
            $saved = $this->WaferDetails->updateAll(array('w' . $postarr['wafernum'] => $postarr['val']), array('order_lot_details_id' => $postarr['orderlotid'], 'order_id' => $postarr['orderid']));
            $this->Orders->updateAll(array('modified_by' => $userid), array('Orders.id' => $postarr['orderid']));
            $modelArray = array('OrderLotDetails', 'WaferDetails', 'OrderDetails', 'RequiredDocuments', 'OrderNotes');
            $historyData = $this->History->fetchHistoryData('Orders', $postarr['orderid'], 'id', $modelArray);
            if ($historyData) {
                $this->History->saveHistoryData($postarr['orderid'], $historyData, 'OrderHistory', 'order_id', 'order_lot_details', 'wafer_details', 'order_details', 'OrderLotDetailHistory', 'WaferDetailHistory', 'OrderDetailHistory', 'order_lot_details_id', 'required_documents', 'RequiredDocumentHistory', 'order_notes', 'OrderNoteHistory');
            }
        }
        die;
    }

    public function orderRecipeView($id = null) {

        $this->loadModel('RecipeGroupRelations');
        $this->loadModel('RecipeGroups');
        $groupRecipes = $this->RecipeGroupRelations->find()->select(['id' => 'RecipeGroupRelations.id', 'recipe_id' => 'Recipes.id', 'name' => 'Recipes.recipe_name', 'waferId' => 'RecipeGroups.wafer_type_id'])->contain(['recipes', 'recipeGroups'])->where(['RecipeGroupRelations.recipe_group_id' => $id])->hydrate(false)->toArray();

        $recipeGroup = $this->RecipeGroups->get($id, [
                    'contain' => ['waferTypes'],
                    'hydrate' => false,
                ])->toArray();

        if ($groupRecipes && $recipeGroup) {
            $status['waferType'] = $recipeGroup['WaferTypes']['wafer_type'];
            $status['recipeGroup'] = $recipeGroup;
            $status['groupRecipes'] = $groupRecipes;
            $this->response->body(json_encode($status));
        } else {
            $status['recipeGroup'] = 'error';
            $this->response->body(json_encode($status));
        }

        return $this->response;
    }

    public function getDepartmentByOrg($id,$sta = 0){
        $this->autoRender = false;
        $user = $this->Auth->user();
        $status = 'error';
        $condtion = array('status' => $sta,'business_unit_id' => $id);
        if($sta == 2){
            $condtion = array('status !=' => $sta,'business_unit_id' => $id);
        }
//        $condtion = array('status !=' => 2,'business_unit_id' => $id); // ucomment for live server
        $data = '';
        $html = '<option value="">Select Department</option>';
        if($id){
            $this->loadModel('Departments');            
            $departmentList = $this->Departments->find('list',['keyField' => 'id', 'valueField' => 'abbreviated_name'])->where($condtion)->hydrate(false)->toArray();
            if(!empty($departmentList)){
                //$html .= '<option value="">Select Department</option>';
                foreach($departmentList as $key => $departments)
                {
                    $html .= '<option value="'.$key.'">'.$departments.'</option>';
                }
                $status = 'success';
            }
        }
        $json_data = array(
            "status" => $status,
            "data" => $html
        );
        $this->response->body(json_encode($json_data));
        return $this->response;
        die();
    }
    public function department_history($id) {

    }

    
    public function ordersReport() {
        //move to common trait
        $user = $this->request->session()->read('Auth.User');
        if (!in_array($user['user_role_id'], Configure::read('monthly_report_access'))) {
            //$this->redirect(['controller' => 'dashboard', 'action' => 'index']);
            $this->redirect(['controller'=>'Orders','action' => 'index']);
        }
        $search_requestdate_from = $this->request->query['search_requestdate_from'] ?? ""; 
        $search_requestdate_to = $this->request->query['search_requestdate_to'] ?? ""; 
        $orders = array();
        $date_var =  date('m_d_Y');
        $filePath = WWW_ROOT . 'img/uploads/shipping/MonthlyReport_'.$date_var.'.xls';
        $fileName = "MonthlyReport_".$date_var.'.xlsx';
    	if ($search_requestdate_from != "" ||  $search_requestdate_to != "") {
            $parts = explode('-',$search_requestdate_from);
            $search_requestdate_from_changed = $parts[2] . '-' . $parts[0] . '-' . $parts[1];
            //$search_requestdate_from_changed = date("Y-m-d", strtotime($search_requestdate_from));
            $parts = explode('-',$search_requestdate_to);
            $search_requestdate_to_changed = $parts[2] . '-' . $parts[0] . '-' . $parts[1];
            //$search_requestdate_to_changed = date("Y-m-d", strtotime($search_requestdate_to));
            
            $condition = array();
            $pending_order = Configure::read('status_for_report');
            $markupSite = Configure::read('markup_site_id');
            $wafer_cost_not_included_site_id = Configure::read('wafer_cost_not_included_site_id');
            $this->loadModel('OrderDetails');
            //$condition['RecipeGroups.status'] = 1;
            $queryArray = $this->request->query();
            $session = $this->request->session();
            if(!empty($queryArray)){            
                $session->write('search_history.monthly_report_order_listing', $queryArray);
            }else{
                $session->delete('search_history.monthly_report_order_listing');
            }
            if($search_requestdate_from_changed != ""){
              $condition['Orders.for_reports >='] = $search_requestdate_from_changed." 00:00:00";   
              //$condition['Orders.modified >='] = $search_requestdate_from_changed." 00:00:00";   
              //$condition['Orders.shipped_date >='] = $search_requestdate_from_changed;   
            }
            if($search_requestdate_to_changed != ""){
              $condition['Orders.for_reports <='] = $search_requestdate_to_changed." 23:59:59";   
              //$condition['Orders.modified <='] = $search_requestdate_to_changed." 23:59:59";   
              //$condition['Orders.shipped_date <='] = $search_requestdate_to_changed;   
            }
            //pr($condition);
             //$condition['Orders.id'] = 1322;
                        
            $orders = $this->Orders->find()
            ->select(['id','site_id','desired_date','request_id','shipped_date','program','project_number','wafer_count','dept_code','wafer_cost','wafer_processing_cost','shipping_cost','project','wafer_provided_by','lotid','itd_number'])
            ->contain(['Bu' => function($q) { return $q->select(['name']); },
                'Users' => function($q) { return $q->select(['first_name','last_name','BusinessUnits.name'])->contain(['BusinessUnits']); },
                'OrderDetails' => function($q) { 
                      return $q->select(['order_id','recipe_id','tool_cost','total_slots_cost'=>'Concat(s1 + s2 + s3 + s4 + s5 + s6 + s7 + s8 + s9 + s10 + s11 + s12 + s13 + s14 + s15 + s16 + s17 + s18 + s19 + s20 + s21 + s22 + s23 + s24 + s25)*tool_cost'])
                              ->contain([
                                 'RecipesLeft.Sites'  => function($q){ return $q->select(['site_name' => 'site_name','site_id' => "Sites.id",'currency_symbol'=>'currency_symbol']);}
                                ])->where(['RecipesLeft.status !=' => 3]); 
                  },
                ])
            ->where(['Orders.status IN' => $pending_order, 'order_type' => 0, 'order_chargeable' => 1, 'is_deleted' => 0])->where($condition)->order(['Orders.id'=> 'DESC'])->hydrate(false)->toArray();
                //  print_r($orders);
                //  die();
            //pr($orders);
            //echo count($orders);
            //$orders = $this->Orders->find()->contain(['Users','UsersLeft','WaferTypesLeft','OrderDetails' => function($q){ return $q->contain(['OrderLotDetails','Recipes']);}])->where(['Orders.status IN' => $pending_order, 'is_deleted' => 0])->where($condition)->order(['Orders.id'=> 'DESC'])->hydrate(false)->toArray();


            //$orders = $this->OrderDetails->find()->contain(['OrderLotDetails','Recipes','Orders' => function($q){ return $q->contain(['WaferTypesLeft','UsersLeft','Users']);}])->where(['Orders.status IN' => $pending_order, 'is_deleted' => 0])->where($condition)->order(['Orders.id'=> 'ASC'])->hydrate(false)->toArray();

            //echo count($orders);
            //pr($orders);
            //die();
            
        }
        
    	$this->set(compact("search_requestdate_from","orders","search_requestdate_to"));

    
    }
    
    public function ordersReportNonBillback() {
        //move to common trait
        $user = $this->request->session()->read('Auth.User');
        if (!in_array($user['user_role_id'], Configure::read('monthly_report_access'))) {
            //$this->redirect(['controller' => 'dashboard', 'action' => 'index']);
            $this->redirect(['controller'=>'Orders','action' => 'index']);
        }
        $search_requestdate_from = $this->request->query['search_requestdate_from'] ?? ""; 
        $search_requestdate_to = $this->request->query['search_requestdate_to'] ?? ""; 
        $orders = array();
        $date_var =  date('m_d_Y');
        $filePath = WWW_ROOT . 'img/uploads/shipping/MonthlyReport_'.$date_var.'.xls';
        $fileName = "MonthlyReport_".$date_var.'.xlsx';
    	if ($search_requestdate_from != "" ||  $search_requestdate_to != "") {
            $parts = explode('-',$search_requestdate_from);
            $search_requestdate_from_changed = $parts[2] . '-' . $parts[0] . '-' . $parts[1];
            //$search_requestdate_from_changed = date("Y-m-d", strtotime($search_requestdate_from));
            $parts = explode('-',$search_requestdate_to);
            $search_requestdate_to_changed = $parts[2] . '-' . $parts[0] . '-' . $parts[1];
            //$search_requestdate_to_changed = date("Y-m-d", strtotime($search_requestdate_to));
            
            $condition = array();
            $pending_order = Configure::read('status_for_report');
            $markupSite = Configure::read('markup_site_id');
            $wafer_cost_not_included_site_id = Configure::read('wafer_cost_not_included_site_id');
            $this->loadModel('OrderDetails');
            //$condition['RecipeGroups.status'] = 1;
            $queryArray = $this->request->query();
            $session = $this->request->session();
            if(!empty($queryArray)){            
                $session->write('search_history.monthly_nonbillback_report_order_listing', $queryArray);
            }else{
                $session->delete('search_history.monthly_nonbillback_report_order_listing');
            }
            if($search_requestdate_from_changed != ""){
              $condition['Orders.for_reports >='] = $search_requestdate_from_changed." 00:00:00";   
              //$condition['Orders.modified >='] = $search_requestdate_from_changed." 00:00:00";   
              //$condition['Orders.shipped_date >='] = $search_requestdate_from_changed;   
            }
            if($search_requestdate_to_changed != ""){
              $condition['Orders.for_reports <='] = $search_requestdate_to_changed." 23:59:59";   
              //$condition['Orders.modified <='] = $search_requestdate_to_changed." 23:59:59";   
              //$condition['Orders.shipped_date <='] = $search_requestdate_to_changed;   
            }
            //pr($condition);
             //$condition['Orders.id'] = 1322;
                        

            $orders = $this->Orders->find()
            ->select(['id','site_id','desired_date','request_id','shipped_date','program','project_number','wafer_count','dept_code','wafer_cost','wafer_processing_cost','shipping_cost','project','wafer_provided_by','lotid','itd_number'])
            ->contain(['Bu' => function($q) { return $q->select(['name']); },
                'Users' => function($q) { return $q->select(['first_name','last_name','BusinessUnits.name'])->contain(['BusinessUnits']); },
                'OrderDetails' => function($q) { 
                      return $q->select(['order_id','recipe_id','tool_cost','total_slots_cost'=>'Concat(s1 + s2 + s3 + s4 + s5 + s6 + s7 + s8 + s9 + s10 + s11 + s12 + s13 + s14 + s15 + s16 + s17 + s18 + s19 + s20 + s21 + s22 + s23 + s24 + s25)*tool_cost'])
                              ->contain([
                                 'RecipesLeft.Sites'  => function($q){ return $q->select(['site_name' => 'site_name','site_id' => "Sites.id",'currency_symbol'=>'currency_symbol']);}
                                ])->where(['RecipesLeft.status !=' => 3]); 
                  },
                ])
            ->where(['Orders.status IN' => $pending_order, 'order_type' => 1, 'order_chargeable' => 1, 'is_deleted' => 0])->where($condition)->order(['Orders.id'=> 'DESC'])->hydrate(false)->toArray();
                //  print_r($orders);
                //  die();
            //pr($orders);
            //echo count($orders);
            //$orders = $this->Orders->find()->contain(['Users','UsersLeft','WaferTypesLeft','OrderDetails' => function($q){ return $q->contain(['OrderLotDetails','Recipes']);}])->where(['Orders.status IN' => $pending_order, 'is_deleted' => 0])->where($condition)->order(['Orders.id'=> 'DESC'])->hydrate(false)->toArray();


            //$orders = $this->OrderDetails->find()->contain(['OrderLotDetails','Recipes','Orders' => function($q){ return $q->contain(['WaferTypesLeft','UsersLeft','Users']);}])->where(['Orders.status IN' => $pending_order, 'is_deleted' => 0])->where($condition)->order(['Orders.id'=> 'ASC'])->hydrate(false)->toArray();

            //echo count($orders);
            //pr($orders);
            //die();
            
        }
        
    	$this->set(compact("search_requestdate_from","orders","search_requestdate_to"));

    
    }

    public function getOrderCost($id){
        $wafer_cost_not_included_site_id = Configure::read('wafer_cost_not_included_site_id');
        $round_up_cost_included_site_id = Configure::read('round_up_cost_included_site_id');
        $markupSite = Configure::read('markup_site_id');
        $total_process_cost = array();
        if($id){
            $orders = $this->Orders->find()
            ->select(['id','desired_date','request_id','shipped_date','program','project_number','wafer_count','wafer_cost','wafer_processing_cost','shipping_cost','project','wafer_provided_by'])
            ->contain(['Bu' => function($q) { return $q->select(['name']); },
                'Users' => function($q) { return $q->select(['first_name','last_name','BusinessUnits.name'])->contain(['BusinessUnits']); },
                'OrderDetails' => function($q) { 
                      return $q->select(['order_id','recipe_id','tool_cost','total_slots_cost'=>'Concat(s1 + s2 + s3 + s4 + s5 + s6 + s7 + s8 + s9 + s10 + s11 + s12 + s13 + s14 + s15 + s16 + s17 + s18 + s19 + s20 + s21 + s22 + s23 + s24 + s25)*tool_cost'])
                              ->contain([
                                 'RecipesLeft.Sites'  => function($q){ return $q->select(['site_name' => 'site_name','site_id' => "Sites.id",'currency_symbol'=>'currency_symbol']);}
                                ])->where(['RecipesLeft.status !=' => 3]); 
                  },
                ])
            ->where(['Orders.id' => $id])->order(['Orders.id'=> 'DESC'])->hydrate(false)->toArray();
            //pr($orders);
            //$orders = $this->Orders->get($id, ['contain' => []]);
            if(count($orders) > 0) {
                foreach ($orders as $order){ 
                    if($order['wafer_provided_by'] == 0){
                        $wafer_cost = "";
                        $total_wafer_cost = "";
                        $markup_wafer_cost = 0;
                    }else{
                       $wafer_cost =  $order['wafer_cost'];
                       $total_wafer_cost = $order['wafer_cost']*$order['wafer_count'];
                       $markup_wafer_cost = ($total_wafer_cost * 5)/100;
                       $markup_wafer_cost = number_format($markup_wafer_cost,2);
                    }

                    $final = array(); $pre_cost = 0;

                    foreach($order['order_details'] as $orderdetail){

                        $pre_cost =  $final[$orderdetail['site_id']]['totalProcesCost']??0;
                        if(in_array($orderdetail['site_id'],$wafer_cost_not_included_site_id)){
                            $pre_markup = $final[$orderdetail['site_id']]['mark_up']??0;
                        }else{
                            $pre_markup = $final[$orderdetail['site_id']]['mark_up']??$markup_wafer_cost;
                        }


                        $final[$orderdetail['site_id']]['totalProcesCost'] = ($pre_cost+$orderdetail['total_slots_cost']);
                        $final[$orderdetail['site_id']]['currency_symbol'] = $orderdetail['currency_symbol'];
                        $final[$orderdetail['site_id']]['site_name'] = $orderdetail['site_name'];

                        if (in_array($orderdetail['site_id'], $markupSite)) {
                            if(in_array($orderdetail['site_id'],$wafer_cost_not_included_site_id)){
                                //$final[$orderdetail['site_id']]['mark_up'] = (intval($pre_markup+(($orderdetail['total_slots_cost'] * 5)/100)));
                                $final[$orderdetail['site_id']]['mark_up']  = (in_array($orderdetail['site_id'],$round_up_cost_included_site_id)) ? round($pre_markup+(($orderdetail['total_slots_cost'] * 5)/100)) : ($pre_markup+(($orderdetail['total_slots_cost'] * 5)/100));
                               // $final[$orderdetail['site_id']]['mark_up'] = round($pre_markup+(($orderdetail['total_slots_cost'] * 5)/100));
                            }else{
                                $result = ($pre_markup+(($orderdetail['total_slots_cost'] * 5)/100));
                                //$result = number_format($result,2);
                                $final[$orderdetail['site_id']]['mark_up'] = $result;
                                //$final[$orderdetail['site_id']]['mark_up'] = ($pre_markup+(($orderdetail['total_slots_cost'] * 5)/100));
                            }
                        }else{
                            $final[$orderdetail['site_id']]['mark_up'] = 0;
                        }
                    }


                    $i = 1; $total_process_cost = array(); $total_markup = array(); $total_cost = array();
                    foreach ($final as  $k => $value) {
                        /*
                        if($i != 1){ 
                            //$total_process_cost .=  ", ";  
                        }                        
                        $total_process_cost[$k] = $value['totalProcesCost'];
                        $total_cost[$k] = $value['totalProcesCost'];
                        if($value['mark_up'] > 0){
                            if($i != 1){
                                //$total_markup .=  ", "; 
                            }
                            if(!in_array($k,$wafer_cost_not_included_site_id)){
                                $total_markup[$k] = $value['mark_up'];
                                //$total_process_cost[$k] = $value['currency_symbol'].number_format($value['totalProcesCost'],2);
                            }else{
                                $total_markup[$k] = $value['mark_up'];
                            }
                            //$total_markup[$k] = $value['currency_symbol'].$value['mark_up'];
                            if(isset($total_cost[$k])){
                                $total_cost[$k] = $total_cost[$k] + $value['mark_up'];
                            }else{
                                $total_cost[$k] = $total_markup[$k];
                            }
                        }*/
                        if(!in_array($k,$wafer_cost_not_included_site_id)){
                            //$total_cost[$k] += $total_wafer_cost;
                            $total_process_cost[$value['site_name']] = $value['currency_symbol'].$value['totalProcesCost'].'.00';
                        }else{
                            $total_process_cost[$value['site_name']] = $value['currency_symbol'].$value['totalProcesCost'];
                        }

                        $i++;
                    }
                    //pr($total_process_cost);
                }
            }
        }
        //die();
        return $total_process_cost;
        
    }
    
    public function orderReportExport($search_requestdate_from,$search_requestdate_to,$type = null){
//        echo "hello";
//        die();
        //$search_requestdate_from = $this->request->query['search_requestdate_from'] ?? ""; 
        //$search_requestdate_to = $this->request->query['search_requestdate_to'] ?? "";
        $orderType = ($type) ? 1 : 0; 
        $markupSiteValue = Configure::read('markup_site_value');
        $discount_included_site_id = Configure::read('discount_included_site_id');
        $discount_included_site_value = Configure::read('discount_site_value');
        $discountWaferCount = Configure::read('discount_wafer_count');
        $wafer_count_discount_case = Configure::read('wafer_count_discount_case');
        $round_up_cost_included_site_id = Configure::read('round_up_cost_included_site_id');
        $tiaSite = Configure::read('tia_site_id');
        $orders = array();
        $date_var =  date('m_d_Y');
        $filePath = WWW_ROOT . 'img/uploads/shipping/MonthlyReport'.$type.'_'.$date_var.'.xlsx';
        $fileName = 'MonthlyReport'.$type.'_'.$date_var.'.xlsx';
    	if ($search_requestdate_from != "" ||  $search_requestdate_to != "") {
            $parts = explode('-',$search_requestdate_from);
            $search_requestdate_from = $parts[2] . '-' . $parts[0] . '-' . $parts[1];
            //$search_requestdate_from_changed = date("Y-m-d", strtotime($search_requestdate_from));
            $parts = explode('-',$search_requestdate_to);
            $search_requestdate_to = $parts[2] . '-' . $parts[0] . '-' . $parts[1];

            $condition = array();
            $pending_order = Configure::read('status_for_report');
            $markupSite = Configure::read('markup_site_id');
            $wafer_cost_not_included_site_id = Configure::read('wafer_cost_not_included_site_id');
            $this->loadModel('OrderDetails');
            //$condition['RecipeGroups.status'] = 1;
            $sites = $this->Sites->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                return $row['site_name'];
            }])->order(['Sites.site_name' => 'asc'])->hydrate(false)->toArray();
            if($search_requestdate_from != ""){
              $condition['Orders.for_reports >='] = $search_requestdate_from." 00:00:00";   
              //$condition['Orders.modified >='] = $search_requestdate_from." 00:00:00";   
              //$condition['Orders.shipped_date >='] = $search_requestdate_from;   
            }
            if($search_requestdate_to != ""){
              $condition['Orders.for_reports <='] = $search_requestdate_to." 23:59:59";   
              //$condition['Orders.modified <='] = $search_requestdate_to." 23:59:59";   
              //$condition['Orders.shipped_date <='] = $search_requestdate_to;   
            }

             //$condition['Orders.id'] = 1322;
                        
            
            $orders = $this->Orders->find()
            ->select(['id','site_id','desired_date','request_id','shipped_date','program','dept_code','project_number','wafer_count','wafer_cost','wafer_processing_cost','shipping_cost','project','wafer_provided_by','lotid','itd_number'])
            ->contain(['Bu' => function($q) { return $q->select(['name']); },
                'Users' => function($q) { return $q->select(['first_name','last_name','BusinessUnits.name'])->contain(['BusinessUnits']); },
                'OrderDetails' => function($q) { 
                      return $q->select(['order_id','recipe_id','tool_cost','total_slots_cost'=>'Concat(s1 + s2 + s3 + s4 + s5 + s6 + s7 + s8 + s9 + s10 + s11 + s12 + s13 + s14 + s15 + s16 + s17 + s18 + s19 + s20 + s21 + s22 + s23 + s24 + s25)*tool_cost'])
                              ->contain([
                                 'RecipesLeft.Sites'  => function($q){ return $q->select(['site_name' => 'site_name','site_id' => "Sites.id",'currency_symbol'=>'currency_symbol']);}
                                ])->where(['RecipesLeft.status !=' => 3]); 
                  },
                ])
            ->where(['Orders.status IN' => $pending_order, 'order_type' => $orderType, 'order_chargeable' => 1, 'is_deleted' => 0])->where($condition)->order(['Orders.id'=> 'DESC'])->hydrate(false)->toArray();
          
        $excel2 = \PHPExcel_IOFactory::createReader('Excel2007');
        $excel2 = $excel2->load('MonthlyReport.xlsx');
        $excel2->setActiveSheetIndex(0);
        $excel2->getActiveSheet()->getPageSetup()->setPrintArea('A1:J200');
        $col = 2;
        //$col = 3;
        if(count($orders) > 0) {
            //pr($orders);
            foreach ($orders as $order){ 
                $discount = (in_array($order['site_id'], $discount_included_site_id) &&  $order['wafer_count'] >= $discountWaferCount ) ? "yes":"no";
                if($order['shipped_date']){
                    $parts = explode('-',$order['shipped_date']->i18nFormat('MM-dd-yyyy'));
                    $order['shipped_date'] = $parts[0] . '-' . $parts[1] . '-' . $parts[2];
               }
                $bu = 'None';

                if($order['Bu'] && !empty($order['Bu'])){
                    $bu = $order['Bu']['name'];
                }
                if($order['wafer_provided_by'] == 0){
                    $wafer_cost = "";
                    $total_wafer_cost = "";
                    $markup_wafer_cost = 0;
                }else{
                   $wafer_cost =  $order['wafer_cost'];
                   $total_wafer_cost = $order['wafer_cost']*$order['wafer_count'];
                   $markup_wafer_cost = ($total_wafer_cost * $markupSiteValue[$order['site_id']])/100;
                   $markup_wafer_cost = number_format($markup_wafer_cost,2,".","");
                }
                //echo "<br>";
                //echo $wafer_cost.'<br>';
                //echo $total_wafer_cost.'<br>';
                //echo $markup_wafer_cost.'<br>';
                $final = array(); $pre_cost = 0;

                foreach($order['order_details'] as $orderdetail){

                    $pre_cost =  $final[$orderdetail['site_id']]['totalProcesCost']??0;
                    if(in_array($orderdetail['site_id'],$wafer_cost_not_included_site_id)){
                        $pre_markup = $final[$orderdetail['site_id']]['mark_up']??0;
                    }else{
                        $pre_markup = $final[$orderdetail['site_id']]['mark_up']??$markup_wafer_cost;
                    }
                    if($order['wafer_count'] >= $discountWaferCount && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                        $final[$orderdetail['site_id']]['totalProcesCost'] = ($pre_cost+($wafer_count_discount_case[$orderdetail['site_id']] * $orderdetail['tool_cost']));            
                    } 
                    else{
                         $final[$orderdetail['site_id']]['totalProcesCost'] = ($pre_cost+$orderdetail['total_slots_cost']);
                    }
                    $final[$orderdetail['site_id']]['currency_symbol'] = $orderdetail['currency_symbol'];

                    if (in_array($orderdetail['site_id'], $markupSite)) {
                        if(in_array($orderdetail['site_id'],$wafer_cost_not_included_site_id)){
                            //$final[$orderdetail['site_id']]['mark_up'] = (intval($pre_markup+(($orderdetail['total_slots_cost'] * 5)/100)));
                            $final[$orderdetail['site_id']]['mark_up'] = $pre_markup+(($orderdetail['total_slots_cost'] * $markupSiteValue[$orderdetail['site_id']])/100);
                        }else{
                            $result = ($pre_markup+(($orderdetail['total_slots_cost'] * $markupSiteValue[$orderdetail['site_id']])/100));
                            //$result = number_format($result,2);
//                                                    if(is_float($result)){
//                                                        $result = number_format($result,2);
//                                                    }
                            $final[$orderdetail['site_id']]['mark_up'] = $result;
                        }
                    }else{
                        $final[$orderdetail['site_id']]['mark_up'] = 0;
                    }
                    $final[$orderdetail['site_id']]['tool_cost'] = $orderdetail['tool_cost'];
                }

                $i = 1; $total_process_cost = array(); $total_markup = array(); $total_cost = array();
                foreach ($final as  $k => $value) {
                    
                    if($i != 1){ 
                        //$total_process_cost .=  ", ";  
                    } 
                        $total_process_cost[$k] = $value['totalProcesCost'];
                        $total_cost[$k] = $value['totalProcesCost'];
                    if(in_array($k,$discount_included_site_id) && $discount == "yes"){
                        $total_cost[$k] = (($total_cost[$k] * $discount_included_site_value[$k] )/100);
                        $value['totalProcesCost'] =  $total_cost[$k];
                        $value['mark_up'] = (($total_cost[$k] * $markupSiteValue[$k]) /100);
                    }
                    if($value['mark_up'] > 0){
                        if($i != 1){
                            //$total_markup .=  ", "; 
                        }
                        if(!in_array($k,$wafer_cost_not_included_site_id)){
                            $total_markup[$k] = $value['mark_up'];
                            //$total_process_cost[$k] = $value['currency_symbol'].number_format($value['totalProcesCost'],2);
                        }else{
                            $total_markup[$k] = (in_array($k,$round_up_cost_included_site_id)) ? round($value['mark_up']) : (int)$value['mark_up'];
                          //$total_markup[$k] = round($value['mark_up']);
                        }
                        //$total_markup[$k] = $value['currency_symbol'].$value['mark_up'];
                        if(isset($total_cost[$k])){
                            $total_cost[$k] = in_array($k,$tiaSite) ? ((int)$total_cost[$k] + (int)$value['mark_up']) : ($total_cost[$k] + $value['mark_up']); 
                           // $total_cost[$k] = $total_cost[$k] + $value['mark_up'];
                        }else{
                            $total_cost[$k] = $total_markup[$k];
                        }
                    }
                    if(!in_array($k,$wafer_cost_not_included_site_id)){
                        $total_cost[$k] += $total_wafer_cost;
                        $total_process_cost[$k] = $value['totalProcesCost'];
                    }else{
                        $total_process_cost[$k] = (in_array($k,$round_up_cost_included_site_id)) ? $value['totalProcesCost'] : (int)$value['totalProcesCost'];
                        //$total_process_cost[$k] = $value['totalProcesCost'];
                    }
                    $i++;
                }
//                echo "-------------<br>";
//                pr($final);
//                pr($total_process_cost);
//                echo $total_wafer_cost.'<br>';
//                echo "-------------<br>";   
                //die();
//                    if(isset($total_process_cost[1])){
//                        //$total_process_cost
//                    }
                //echo $total_markup;

                $totalcost = ($order['wafer_cost'] * $order['wafer_count']);
                $excel2->getActiveSheet()
                    ->setCellValue('A'.$col, $order['id'])
                    ->setCellValue('B'.$col, $order['shipped_date'])
                    ->setCellValue('C'.$col, $order['request_id'])
                    ->setCellValue('D'.$col, $order['user']['first_name'] . ' ' . $order['user']['last_name'])
                    ->setCellValue('E'.$col, $order['program'])
                    ->setCellValue('F'.$col, $order['user']['BusinessUnits']['name'])
                    ->setCellValue('G'.$col, $bu)
                    ->setCellValue('H'.$col, $order['project_number'])
                    /*->setCellValue('I'.$col, $order['wafer_count'])
                    ->setCellValue('J'.$col, ($total_wafer_cost) ? $total_wafer_cost : '0.00')
                    ->setCellValue('K'.$col, (isset($total_process_cost[1]) ? $total_process_cost[1] : '0.00'))
                    ->setCellValue('L'.$col, (isset($total_markup[1]) ? $total_markup[1] : '0.00'))
                    ->setCellValue('M'.$col, (isset($total_cost[1]) ? $total_cost[1] : $total_wafer_cost+0.00))
                    ->setCellValue('N'.$col, '0')
                    ->setCellValue('O'.$col, (isset($total_process_cost[2]) ? $total_process_cost[2] : '0'))
                    ->setCellValue('P'.$col, (isset($total_markup[2]) ? $total_markup[2] : '0'))
                    ->setCellValue('Q'.$col, (isset($total_cost[2]) ? round($total_cost[2]) : '0'));*/

                    
                        /** active for live - start */
                        /*->setCellValue('I'.$col, $order['dept_code'])
                        ->setCellValue('J'.$col, $sites[$order['site_id']])
                        ->setCellValue('K'.$col, $order['wafer_count'])
                        ->setCellValue('L'.$col, ($total_wafer_cost) ? $total_wafer_cost : '0.00')
                        ->setCellValue('M'.$col, (isset($total_process_cost[1]) ? $total_process_cost[1] : '0.00'))
                        ->setCellValue('N'.$col, (isset($total_markup[1]) ? $total_markup[1] : '0.00'))
                        ->setCellValue('O'.$col, (isset($total_cost[1]) ? $total_cost[1] : $total_wafer_cost+0.00))
                        ->setCellValue('P'.$col, '0')
                        ->setCellValue('Q'.$col, (isset($total_process_cost[2]) ? round($total_process_cost[2]) : '0'))
                        ->setCellValue('R'.$col, (isset($total_markup[2]) ? round($total_markup[2]) : '0'))
                        ->setCellValue('S'.$col, (isset($total_cost[2]) ? round($total_cost[2]) : '0'));*/ 
                        /** active for live end */


                        ->setCellValue('I'.$col, $order['dept_code'])
                        ->setCellValue('J'.$col, $order['itd_number'])
                        ->setCellValue('K'.$col, $order['lotid'])
                        ->setCellValue('L'.$col, $sites[$order['site_id']])
                        ->setCellValue('M'.$col, $order['wafer_count'])
                        ->setCellValue('N'.$col, ($total_wafer_cost) ? $total_wafer_cost : '0.00')
                        ->setCellValue('O'.$col, (isset($total_process_cost[1]) ? $total_process_cost[1] : '0.00'))
                        ->setCellValue('P'.$col, (isset($total_markup[1]) ? $total_markup[1] : '0.00'))
                        ->setCellValue('Q'.$col, (isset($total_cost[1]) ? $total_cost[1] : $total_wafer_cost+0.00))
                        ->setCellValue('R'.$col, '0')
                        ->setCellValue('S'.$col, (isset($total_process_cost[2]) ? round($total_process_cost[2]) : '0'))
                        ->setCellValue('T'.$col, (isset($total_markup[2]) ? round($total_markup[2]) : '0'))
                        ->setCellValue('U'.$col, (isset($total_cost[2]) ? round($total_cost[2]) : '0'))
                        // TIA Site Work 
                        ->setCellValue('V'.$col, '0')
                        ->setCellValue('W'.$col, (isset($total_process_cost[4]) ? $total_process_cost[4] : '0'))
                        ->setCellValue('X'.$col, (isset($total_markup[4]) ? $total_markup[4] : '0'))
                        ->setCellValue('Y'.$col, (isset($total_cost[4]) ? $total_cost[4] : '0'));

                $col++;

            }
        }
        //die();
        $style = array(
            'alignment' => array(
                'horizontal' => \PHPExcel_Style_Alignment::HORIZONTAL_RIGHT,
            )
        );
        $excel2->getActiveSheet()->getStyle("J:Q")->applyFromArray($style);
        $excel2->getActiveSheet()->setAutoFilter('A1:Y1');
        //$excel2->getActiveSheet()->setAutoFilter('F2:G2');
        $excel2->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_PORTRAIT);
        $excel2->getActiveSheet()->getPageSetup()->setFitToHeight(1);
        $objWriter = \PHPExcel_IOFactory::createWriter($excel2, 'Excel2007');
        $objWriter->save($filePath);
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="'.$fileName.'"');
        header('Cache-Control: max-age=0');
        $objWriter->save('php://output');
        exit;
        }
    }
    
    public function getSiteCurrencySymbol($id){
       
        $returData = "";
        if($id){
            $data = $this->Sites->find()->select(['currency_symbol'])->where(['id' => $id])->hydrate(false)->first();
            if($data){
                $returData = $data['currency_symbol'];
            }
        }
        return $returData;
    }

    public function addExistingProcessFlow(){
        $condition = [];
        $this->loadModel('ProcessFlows');
        $queryArray = $this->request->query();
        $session = $this->request->session();
        if(!empty($queryArray)){            
            $session->write('search_history.order_processflow_listing', $queryArray);
        }else{
            $session->delete('search_history.order_processflow_listing');
        }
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
        $this->paginate = [
            'maxLimit' => Configure::read('listing_rows_custom'),
           'limit' => Configure::read('listing_rows_custom'),
           'conditions' => $condition,
        ];
        
        $processFlow = $this->paginate($this->ProcessFlows->find('all')->where(['status'=> 0])->order(['name'])); 
    //    $processFlow = $this->paginate($this->ProcessFlows->find('all')->where(['status'=>0])); 

        $this->set(compact('processFlow','searchordersiteid'));
    }
    
    public function ajaxGetUserBussinessUnit() {
        $this->loadModel('Users');
        $id = $_POST['id'];
        $html = "";
        if (!empty($id)) {
            $Users = $this->Users->find('all',[
                    'contain' => ['BusinessUnits']
                ,'conditions' => ['Users.id' => $id]])->first();
            $projectCode = $Users->BusinessUnits->project_code_required;
            $data['project_code'] = $projectCode;
            $data['approver_manager'] = '';
            
            $data['employeeId'] = $Users->employee_id;
            $data['phone'] = $Users->phone;
            $data['dept_code'] = $Users->dept_code;   //comment for live
            $data['searchby'] = '*'.$Users->last_name.', '.$Users->first_name;
            
            
            $approver_manager_id = $Users->approver_manager;
            if (!empty($approver_manager_id))
            {
                $approver_manager = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                    return $row['first_name'] . ' ' . $row['last_name'];
                }])->where(['id =' => $approver_manager_id])->hydrate(false)->toArray();
                $data['approver_manager'] = $approver_manager[$approver_manager_id];
            }
            if (!empty($Users->business_unit)) {
                $this->loadModel('Bu');        
                $bu_unit = $this->Bu->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['business_unit_id' => $Users->business_unit, 'status'=>0])->hydrate(false)->toArray();
                //if($projectCode == 1){
                    if(empty($bu_unit)) {
                        $bu_unit[0] = 'None';
                    }
                //}
                
                $html .= '<option value="">Please Select</option>';
                foreach($bu_unit as $key => $value)
                {
                    $html .= '<option value="'.$key.'">'.$value.'</option>';
                }
                $data['html'] = $html;
                echo json_encode($data);
            }
        }
        die;
    }

    function requestunique($orderId, $requestId=false){
        $this->loadModel('Orders');
        if(!$requestId){
            $RequestId = $_POST['request_id'];
        } else {
            $RequestId = $requestId;
        }
        $data = $this->Orders->find()
            ->where([
                'request_id' => $RequestId,
                'id !=' => $orderId
            ])->first();
        if($requestId){
            if(isset($data) && !empty($data)){
                return false;
            } else {
                return true;
            }
        } else {
            if(isset($data) && !empty($data)){
                echo 'Already';
            } else {
                echo 'New';
            }
            exit;
        }

    }

    function checkRequestId($departmentData, $requestId, $orderId=false){
        $where['request_id'] = $requestId;

        $requestIdArr = explode('-', $requestId);
        $last_count = $requestIdArr[count($requestIdArr) - 1];

        if($orderId){
            $where['id !='] = $orderId;
        }

        $this->loadModel('Orders');
        $isExist = $this->Orders->find()->where($where)->count();
        
        if($isExist == 0){

            $userid = $this->Auth->user('id');

            $department = $this->Departments->get($departmentData['id'], [
                'contain' => []
            ]);
            $department = $this->Departments->patchEntity($department, $this->request->getData());
            $department->last_order_count = $last_count;
            $department->modified_by = $userid;
            $last_deartment = $this->Departments->save($department);
            if (!empty($last_deartment->id)) {
                //$this->department_history($last_deartment->id);
            }

            return $requestId;
        } else {
            $new_count = str_pad($last_count + 1, 3, '0', STR_PAD_LEFT);

            $requestId = str_replace($last_count, $new_count, $requestId);
            return $this->checkRequestId($departmentData, $requestId, $orderId);

        }

    }

    function monthlyReportManage()
    {
        $user = $this->request->session()->read('Auth.User');
        if (!in_array($user['user_role_id'], Configure::read('monthly_report_manage_access'))) {
            //$this->redirect(['controller' => 'dashboard', 'action' => 'index']);
            $this->redirect(['controller'=>'Orders','action' => 'index']);
        }
        $this->loadModel('MonthlyReportManage'); 
        $report = $this->MonthlyReportManage->find()->where(['report_type'=>0])->hydrate(false)->first();
        //$report = $this->MonthlyReportManage->find()->hydrate(false)->first();
        $report = $this->MonthlyReportManage->get($report['id']);
        $report1 = $this->MonthlyReportManage->find()->where(['report_type'=>1])->hydrate(false)->first();
        $report1 = $this->MonthlyReportManage->get($report1['id']);
      //  print_r($report1); die();
        if ($this->request->is(['patch', 'post', 'put'])) {
                $postdata = $this->request->getData();
                $user = $this->request->session()->read('Auth.User');
                //$postdata['date'] = $this->Custom->dateViewToDb($postdata['date']);
                $postdata['modified_by'] = $user['id'];
                $id = $postdata['id'];
                $report_type = $postdata['report_type'];
                $report = $this->MonthlyReportManage->get($id);
                $report = $this->MonthlyReportManage->patchEntity($report,$postdata);
                if (array_key_exists('auto_send',$postdata)) {
                    $report->auto_send_email = 1;
                }
                else {
                $report->auto_send_email  = 0;
                }
            if (count($this->request->data['stakeholderss']) > 0 && !empty($this->request->data['stakeholderss'])) {
                $report->email = implode(",", array_filter($this->request->data['stakeholderss']));
            }
        //    print_r($report);
         //   //pr($postdata);
        //    die();
            
            if($this->MonthlyReportManage->save($report)){
                $this->Flash->success(__('Monthly Reports settings has been updated.'));
                return $this->redirect(['action' => 'monthlyReportManage']);
            }else{
                $this->Flash->error(__('Monthly Reports settings could not be saved. Please, try again.'));
                return $this->redirect(['action' => 'monthlyReportManage']);
            }
            
        }
        $this->set(compact('report','report1'));

    }



    function ajaxGetUserOrg()
    {
        $data = array();
        $this->loadModel('Users');
        $id = $_POST['id'];
        $project_Code = 1;
        if (!empty($id)) {
            $Users = $this->Users->find('all', ['conditions' => ['Users.id' => $id]])->first();
            $data['user_email'] = $Users->email; 
            if (!empty($Users->business_unit)) {
                $this->loadModel('BusinessUnits');        
                $org = $this->BusinessUnits->find('all')->where(['id' => $Users->business_unit])->hydrate(false)->first();
                if(!empty($org)){
                    $project_Code = $org['project_code_required'];
                    $data['project_code'] = $project_Code;
                }                
            }
            $approver_manager_id = $Users->approver_manager;
            if (!empty($approver_manager_id))
            {
                $approver_manager = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                    return $row['first_name'] . ' ' . $row['last_name'];
                }])->where(['id =' => $approver_manager_id])->hydrate(false)->toArray();
                $data['approver_manager'] = $approver_manager[$approver_manager_id];
            }
            
        }
       echo json_encode(array('response' => $data));
       die;   
    }
    function getProjectCodeVal($id)
    {
        $this->loadModel('Users');
       
        if (!empty($id)) {
            $Users = $this->Users->find('all', ['conditions' => ['Users.id' => $id]])->first();
            if (!empty($Users->business_unit)) {
                $this->loadModel('BusinessUnits');        
                $org = $this->BusinessUnits->find('all')->where(['id' => $Users->business_unit, 'status'=>0])->hydrate(false)->first();
                
                return $org['project_code_required'];
            }
        }
         
    }
    function updateOrderSequence($id)
    {
        $billback_order_type = Configure::read('billback_order_type');
        $japan_id = Configure::read('japan_id');
        // print_r("hello"); die();
        $str = '';
        if(isset($_POST['str'])){
          $str =  $_POST['str'];  
        }        
        $order = $this->Orders->get($id);
        if($order['current_orders'] == null && in_array($order['order_type'],$billback_order_type)){
            $order_created_date = date("Y-m-d");
            $timestamp = strtotime($order_created_date);
            $new_date = date("d/m/Y", $timestamp); 
            $current_order = $this->Orders->find('all')->where(['Orders.current_orders LIKE' => '%'.trim($new_date).'%'])->order(['current_orders' => 'desc'])->hydrate(false)->first();
            //    print_r($current_order); die();
            if(empty($current_order))
            {
             $order->current_orders = $new_date . "-1";
            }
            else
            {
                $sequence = explode('-',$current_order['current_orders']);
                $last_count = $sequence[1] +1 ;
                $order->current_orders = $new_date . "-" .$last_count;
            } 
            if($str == "get_order_sequence")
            {
                echo $order->current_orders; die();
            }
            else {
            $updatedData = array('current_orders' => $order->current_orders);
            $orders = $this->Orders->patchEntity($order, $updatedData);
            $this->Orders->save($orders);
            }
        }   else {
            if($str == "get_order_sequence"){
            echo $order->current_orders; die();
            }  
        }
    }
        
    public function ajaxGetSiteBasedTool() {
        $japan_id = Configure::read('japan_id');
        $siteId = $this->request->data('siteId');
        $processtype = $this->request->data('processType');
        $this->loadModel('Recipes');
        if(in_array($siteId, $japan_id)){
            $resulttoolname = $this->Recipes->find('list', ['keyField' => 'toolid', 'valueField' => 'tool_name'])->select(['toolid' => 'Tools.id', 'tool_name' => 'Tools.tool_name'])->where(['Tools.status' => 0,'Recipes.status' => 0,'Tools.site_id' => $siteId,'Recipes.recipe_process_type' => $processtype,'Tools.for_virtual !=' => 1])->contain(['Tools'])->group(['toolid'])->order(['tool_name'])->hydrate(false)->toArray();
            //$recipesLogicalRecipes = $this->Recipes->find('list', ['keyField' => 'id', 'valueField' => 'recipeid'])->select(['recipeid' => 'id', 'recipeid' => 'recipeid'])->where(['Tools.status' => 0, 'Recipes.status' => 0,'Tools.site_id' => $siteId])->hydrate(false)->toArray();
        }
        else {
            $resulttoolname = $this->Recipes->find('list', ['keyField' => 'toolid', 'valueField' => 'hex_id'])->select(['toolid' => 'Tools.id', 'hex_id' => 'Tools.hex_id'])->where(['Tools.status' => 0,'Recipes.status' => 0,'Tools.site_id' => $siteId,'Recipes.recipe_process_type' => $processtype,'Tools.for_virtual !=' => 1])->contain(['Tools'])->group(['toolid'])->order(['hex_id'])->hydrate(false)->toArray();
        }

        $str = '';
        $str .= '<option value="0">Select Some</option>';
        if (!empty($resulttoolname)) {
            foreach ($resulttoolname as $k => $resulttool) {
            $str .= '<option value="' . $k . '">' . $resulttool . '</option>';
            }
        }
        echo $str;
        exit;
    }
        
  
}
