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
        'Custom'
    );

    public function beforeFilter(Event $event) {
        parent::beforeFilter($event);
        $bu = $this->selectOrganization();
        $wafer_type = $this->selectWafers();
        $this->set(compact('bu','wafer_type'));
        $this->Auth->allow(['getEmailsByStatus','sendEmailOrderConfirmation','orderDeny','orderApprove','generateMta','calculateWaferCost','prints','orderReceivedConfirmation']);

    }

    public function index() {
       // $this->orderslist();die;
        $pending_order = Configure::read('pending_order');
        $user = $this->request->session()->read('Auth.User');
        $condition = array();
        $options = array();
        $processing_order = Configure::read('processing_order');
        $completed_order = Configure::read('completed_order');
        $cancelled_order = Configure::read('cancelled_order');
        $status = Configure::read('status');
        $noncharge_status = Configure::read('noncharge_status');
        $current_user = $this->Auth->user();
        $this->loadModel('Users');
        $this->loadModel('BusinessUnits');
        $this->loadModel('Departments');
        $this->loadModel('WaferTypes');
        $getinternalpriority = array('0' => 'Normal', '1' => 'Medium', '2' => 'High');
        $getexternalpriority = array('0' => 'Normal', '1' => 'Medium', '2' => 'High');
        $getengineerincharge = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                        return $row['first_name'] . ' ' . $row['last_name'];
                    }])->where(['business_unit' => $current_user['business_unit'], 'id !=' => $current_user['id']])->hydrate(false)->toArray();



        if (!in_array($user['user_role_id'], array(5))) {
           if($user['user_role_id'] == 1)
           {
               $options['Users.business_unit'] = $user['business_unit'];
           }
           if (in_array($user['user_role_id'],array(2,4,6,7,8))) { // Internal Registrant
            $options['Orders.created_by'] = $user['id'];
            $options['Orders.department'] = $user['department'];
            if ($user['user_role_id'] == 2) { // Internal Registrant
            $options['Orders.engineer_in_charge'] = $user['id'];
            }
           }
           
           /*
            if ($user['business_unit'] == 1) {
                //'business_unit','department','public','TEL','user','tel_strictly_confidential','tel_confidential','individual'
                $options['Orders.confidential_level IN'] = array('TEL', 'public', 'tel_strictly_confidential', 'tel_confidential');
            } else {
                $options['Orders.confidential_level IN'] = array('public');
            }*/

            $organization = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['id' => $user['business_unit'], 'status !=' => 2])->hydrate(false)->toArray();
            $department = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['business_unit_id' => $user['business_unit'], 'status !=' => 2])->hydrate(false)->toArray();
            $requestor_array = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                            return $row['first_name'] . ' ' . $row['last_name'];
                        }])->where(['status' => 0, 'business_unit' => $current_user['business_unit']])->hydrate(false)->toArray();
        } else {
            $requestor_array = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                            return $row['first_name'] . ' ' . $row['last_name'];
                        }])->where(['status' => 0])->hydrate(false)->toArray();
            $organization = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['status !=' => 2])->hydrate(false)->toArray();
            $department = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['status !=' => 2])->hydrate(false)->toArray();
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
        } 
        /*else {
            $condition['Orders.created_by'] = ($user['id']) ? $user['id'] : "";
        }*/

        if ($this->request->query('owner')) {
            $owner = $this->request->query('owner');
            $condition['Orders.created_by'] = trim($owner);
        }

        if ($this->request->query('search_requestdate')) {
            $search_requestdate = $this->request->query('search_requestdate');
            $condition['Orders.created LIKE'] = '%' . $search_requestdate . '%';
        }

        if ($this->request->query('search_orderid')) {
            $search_orderid = $this->request->query('search_orderid');
            $condition['Orders.request_id'] = trim($search_orderid);
        }
        if ($this->request->query('orderstatus')) {
            $orderstatus = $this->request->query('orderstatus');
            $condition['Orders.status'] = trim($orderstatus);
        }

        if ($this->request->query('search_organization')) {
            $search_organization = $this->request->query('search_organization');
            $condition['Users.business_unit'] = trim($search_organization);
        } else if (array_key_exists("search_organization", $this->request->query())) {
            $search_organization = $this->request->query('search_organization');
        } 
        /*else if($user['user_role_id'] != 5) {
            $condition['Users.business_unit'] = ($user['business_unit']) ? $user['business_unit'] : "";
        }*/

        if ($this->request->query('search_department')) {
            $search_department = $this->request->query('search_department');
            $condition['Orders.department'] = trim($search_department);
        } else if (array_key_exists("search_department", $this->request->query())) {
            $search_department = $this->request->query('search_department');
        } else if(!in_array($user['user_role_id'], array(1,5,2,3))){
            $condition['Orders.department'] = ($user['department']) ? $user['department'] : "";
        }
        if ($user['user_role_id'] == 3) { // Internal Registrant
              $condition['Orders.created_by'] = $user['id'];
        }
        $pendingOrders = $this->Orders->find('all', [
                    'contain' => ['Users','UsersLeft']
                ])->where(['Orders.status IN' => $pending_order, 'is_deleted' => 0])->Where(array('AND' => $condition))->Where(array('OR' => $options))->order(['Orders.status', 'Orders.created' => 'desc'])->hydrate(false)->toArray();

        $processingOrders = $this->Orders->find('all', [
                    'contain' => ['Users','UsersLeft']
                ])->where(['Orders.status IN' => $processing_order, 'is_deleted' => 0])->Where(array('AND' => $condition))->Where(array('OR' => $options))->order(['Orders.status', 'Orders.created' => 'desc'])->hydrate(false)->toArray();

        $completedOrders = $this->Orders->find('all', ['limit' => 25,
                    'contain' => ['Users','UsersLeft']
                ])->where(['Orders.status IN' => $completed_order, 'is_deleted' => 0])->Where(array('AND' => $condition))->Where(array('OR' => $options))->order(['Orders.status', 'Orders.created' => 'desc'])->hydrate(false)->toArray();

        $cancelledOrders = $this->Orders->find('all', ['limit' => 25,
                    'contain' => ['Users','UsersLeft']
                ])->where(['Orders.status IN' => $cancelled_order, 'is_deleted' => 0])->Where(array('AND' => $condition))->Where(array('OR' => $options))->order(['Orders.status', 'Orders.created' => 'desc'])->hydrate(false)->toArray();
        $site_url = Configure::read('site_url');
        $this->set(compact('site_url','noncharge_status','orderstatus', 'owner', 'search_requestdate', 'search_orderid', 'search_organization', 'search_department', 'organization', 'department', 'search_program', 'search_project', 'requestor', 'requestor_array', 'orders', 'getengineerincharge', 'getinternalpriority', 'getexternalpriority', 'searchinternalpriority', 'searchexternalpriority', 'searchengineerincharge', 'pendingOrders', 'processingOrders', 'completedOrders', 'cancelledOrders', 'status'));

        $this->set('_serialize', ['orders']);
    }

    public function downloadExcel($id,$reg=null) {
        if($reg == 1)
        {
                unlink(WWW_ROOT . "img/uploads/shipping/shipping_" . $id . ".xls");
        }
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $this->loadModel('BusinessUnits');
        $this->loadModel('Departments');
        $this->loadModel('Users');
        $orderdata = $this->Orders->get($id);
        $wafertype = ($orderdata->wafer_type) ? $orderdata->wafer_type : 0;
        if (!empty($orderdata->created_by)) {
            $user = $this->Users->get($orderdata->created_by);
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
        if ($wafertype != 0 && !empty($wafertype)) {
            $wafercostdetails = $this->calculateWaferCost($id, $wafertype);
            $cost = ($wafercostdetails->cost) ? $wafercostdetails->cost : 0;
            $wafer_type = ($wafercostdetails->wafer_type) ? $wafercostdetails->wafer_type : 'null';
            $waferid = ($wafercostdetails->waferid) ? $wafercostdetails->waferid : 'null';
            $totalcost = $cost * $wafercount;
        }

        $excel2 = \PHPExcel_IOFactory::createReader('Excel2007');
        $excel2 = $excel2->load('SimpalSheet2013.xls');
        $excel2->setActiveSheetIndex(0);
        $name = ($user->first_name) ? $user->first_name . " " . $user->last_name : "null";
        $dept = ($department->name) ? $department->name : "null";
        $organzn = ($organization->name) ? $organization->name : "null";
        $project = ($orderdata->project) ? $orderdata->project : "null";
        $date = ($orderdata->created) ? $orderdata->created : "null";
        $excel2->getActiveSheet()->setCellValue('E5', $name)
                ->setCellValue('E6', $dept)->setCellValue('E7', $organzn)->setCellValue('E8', $project)->setCellValue('E9', $date)
                ->setCellValue('A28', $waferid)->setCellValue('B28', $wafer_type)->setCellValue('F28', $cost)->setCellValue('G28', $totalcost)->setCellValue('G37', $totalcost)->setCellValue('D28', $wafercount)->setCellValue('E28', $wafercount);
        $objWriter = \PHPExcel_IOFactory::createWriter($excel2, 'Excel2007');
        $objWriter->save(WWW_ROOT . 'img/uploads/shipping/shipping_'.$id.'.xls');
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="01.xls"');
        header('Cache-Control: max-age=0');
        $objWriter->save('php://output');
        exit;
    }
    
    public function downloadSheets()
    {
 
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        require_once(ROOT . DS . 'vendor' . DS .  'phpoffice' . DS . 'phpexcel' . DS . 'Classes' . DS . 'PHPExcel.php');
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
            $outFile = str_replace(array("-"," "), "_", $worksheet->getTitle()) .".csv";
            $objWriter->setSheetIndex($index);
           // $objWriter->save($outFile);
           $objWriter->save(WWW_ROOT . 'csv/'.$outFile);
     
            $index++;
        }
    }

    public function downloadClassification($id,$reg=null) {
        $classification = WWW_ROOT . 'img/uploads/classification/classification_'.$id.'.xls';
        if($reg == 1 && file_exists($classification))
        {
            
            unlink(WWW_ROOT . "img/uploads/classification/classification_" . $id . ".xls");
        }

        $dir = WWW_ROOT . 'img/uploads/orders/classified_image/';

        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $this->loadModel('Users');
        require_once(ROOT . DS . 'vendor' . DS .  'phpoffice' . DS . 'phpexcel' . DS . 'Classes' . DS . 'PHPExcel.php');
        $excel2 = new PHPExcel();
        $excel2 = \PHPExcel_IOFactory::createReader('Excel2007');
        $excel2 = $excel2->load('Classification.xls');

        $excel2->setActiveSheetIndex(0);
        $orderdata = $this->Orders->get($id);
        $requestid = ($orderdata->request_id) ? $orderdata->request_id : "NULL";
        if (!empty($orderdata->created_by)) {
            $user = $this->Users->get($orderdata->created_by);
        }
        $name = ($user->first_name) ? $user->first_name . " " . $user->last_name : "null";
        $date = ($orderdata->created) ? date('m/d/Y', strtotime($orderdata->created)) : "null";
        $waferid = $wafer_type = 'null';
        $currdate = "Rev. " . date("m/d/Y");
        $wafertype = ($orderdata->wafer_type) ? $orderdata->wafer_type : 0;
        if ($wafertype != 0 && !empty($wafertype)) {
            $wafercostdetails = $this->calculateWaferCost($id, $wafertype);
            $wafer_type = ($wafercostdetails->wafer_type) ? $wafercostdetails->wafer_type : 'null';
            $waferid = ($wafercostdetails->waferid) ? $wafercostdetails->waferid : 'null';
        }
        //$classified_image = WWW_ROOT . 'img/uploads/orders/classified_image/' . $id . "_" . $docname ;
        $filename = $orderdata->document;
        $classified_image = WWW_ROOT . 'img/uploads/orders/' . $filename;
        
        if(file_exists($classified_image) && !empty($filename)){ 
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
                $objDrawing->setCoordinates("B9");
                $objDrawing->setOffsetX(300);
                $objDrawing->setOffsetY(5);
            }
         }
// This is the "magic" formula
       

        $excel2->getActiveSheet()->setCellValue('B7', $currdate)->setCellValue('B14', $waferid)->setCellValue('B16', $wafer_type)->setCellValue('B12', $name)->setCellValue('B10', $date)->setCellValue('B22', $requestid);
        $objWriter = \PHPExcel_IOFactory::createWriter($excel2, 'Excel2007');
        $objWriter->save(WWW_ROOT . 'img/uploads/classification/classification_'.$id.'.xls');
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
    public function getEmailsByStatus($id,$status)
    {
            $order = $this->Orders->get($id);
            $current_user = $this->Auth->user();
            $this->loadModel('Users');
            $this->loadModel('Departments');
            $userid = $current_user['id'];
            
            $emails_arr = array();
            if($status != 'generating_quotation'){
                if (!empty($order->stakeholders)) {
                    $emails_arr = explode(",", $order->stakeholders);
                }
                if (!empty($order->stakeholder_users)) {

                    $userids = json_decode($order->stakeholder_users);
                    foreach ($userids as $ids) {
                        $user = $this->Users->get($ids);
                        $emails_arr[] = $user->email;
                    }
                }

                $select_buid = ($current_user['business_unit']) ? $current_user['business_unit'] : 1;
                $useremail = $this->Users->find()->select('email')->where(['id !='=>$current_user['id'],'status'=> 0,'business_unit' => $select_buid,'user_role_id IN' => [1,2]])->hydrate(false)->toArray();
                if(!empty($useremail))
                {
                    $useremail = array_column($useremail, 'email');
                    foreach($useremail as $email)
                    {
                        $emails_arr[] = $email;
                    }
                }
                
                if($status == 'pending_shipping' || $status == 'shipped')
                {
                    if (!empty($user->department)) {
                        $department = $this->Departments->get($user->department);
                        if(!empty($department->ship_person_email))
                        {
                            $emails_arr[] = $department->ship_person_email;
                        }
                    }
                }
            }
            else
            {
                $select_buid = ($current_user['business_unit']) ? $current_user['business_unit'] : 1;
                $useremail = $this->Users->find()->select('email')->where(['id !='=>$current_user['id'],'status'=> 0,'business_unit' => $select_buid,'user_role_id' => 4])->hydrate(false)->toArray();
                if(!empty($useremail))
                {
                    $useremail = array_column($useremail, 'email');
                    foreach($useremail as $email)
                    {
                        $emails_arr[] = $email;
                    }
                }      
                if (!empty($user->department)) {
                    $department = $this->Departments->get($user->department);
                    if(!empty($department->sales_person_email))
                    {
                        $emails_arr[] = $department->sales_person_email;
                    }
                    if(!empty($department->purchase_person_email))
                    {
                        $emails_arr[] = $department->purchase_person_email;
                    }
                }

            }
            return $emails_arr;
    }
    public function sendEmailOrdersRelated($id,$status)
    {
            $order = $this->Orders->get($id);
            $orderdetail = $order->request_id;
            $current_user = $this->Auth->user();
            $this->loadModel('Users');
            $this->loadModel('Departments');
            $userid = $current_user['id'];
            
            $filePath = WWW_ROOT . "img/uploads/print_order/order" . $id . ".pdf";
            if(file_exists($filePath)){
                $attachement = $filePath;
            }else{
                $attachement = "";
            }
            $emails_arr = $this->getEmailsByStatus($id,$status); // get all emails
            $site_url = Configure::read('site_url');
            $confirm_url = Router::url(['controller' => 'orders', 'action' => 'view'], TRUE) . '/' . $id;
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
            
            $subject = 'order_status_subject.'.$status;
            $requestid = ($order->request_id) ? $order->request_id : "";
            $filter_subject = Configure::read($subject);
            $filter_subject =  str_replace("XXX",$requestid,$filter_subject);
            $template = 'order_update';
            $to = $mails;
            $variables = array('orderdetail' => $orderdetail,'register_url' =>  $register_url,'confirm_url' => $confirm_url, 'order_status' => $status, 'site_url' => $site_url, 'orderid' => $id);

            if (!empty($mails)) {
                //$username = $user->email;
                if ($status == 'generating_quotation') {
                    $return = $this->Custom->sendEmail($template, $to, $variables, $filter_subject,$attachement,$id);
                }else
                {
                    $return = $this->Custom->sendEmail($template, $to, $variables, $filter_subject);  
                }
            }
            
            if (!empty($order->created_by)) {
                $user = $this->Users->get($order->created_by);
                if(!empty($user->email))
                {
                    $return = $this->Custom->sendEmail($template, $user->email, $variables, $filter_subject); 
                }
            }
            
            /*** Notification Added ** */
           $this->loadModel('Notifications');
           $notifications = $this->Notifications->newEntity();
           $notifications_add = $this->Notifications->patchEntity($notifications, $this->request->getData());
           $notifications_add->action = 'status_update';
           $notifications_add->comments = $status;
           $notifications_add->order_id = $id;
           $notifications_add->created_by = $userid;
           $this->Notifications->save($notifications_add);
           /*** Notification Added ***/
           //if ($status == 'generating_quotation') {
           $statusarr = Configure::read('docs_status');
           if (array_key_exists($status, $statusarr)){ 
                $this->loadModel('RequiredDocuments');
                $docsvalue = $statusarr[$status];
                foreach($docsvalue as $val)
                {
                    $requiredocs = $this->RequiredDocuments->find()->where(['order_id'=> $id,'name' => $val])->hydrate(false)->toArray();
                    if(empty($requiredocs))
                    {
                        $reqdoc = $this->RequiredDocuments->newEntity();
                        $saveData['order_id'] = $id;
                        $saveData['name'] = $val;
                        $saveData['created_by'] = $userid;
                        $docs = $this->RequiredDocuments->patchEntity($reqdoc, $saveData);
                        $this->RequiredDocuments->save($docs);
                    }
                }
           }
           if ($status == 'complete_processing') {
           $this->waitingTimeByStatus($id);
           }
           if ($status == 'shipped' && !empty($order->created_by)) {
           $this->sendEmailOrderConfirmation($order->created_by,$id);
           }

    }
    public function sendEmailOrderConfirmation($userid,$orderid)
    {
        $this->loadModel('Users');
        $order = $this->Orders->get($orderid);
        $orderdetail = $order->request_id;
        $site_url = Configure::read('site_url');
        $confirm_url = Router::url(['controller' => 'orders', 'action' => 'orderReceivedConfirmation'], TRUE) . '/' . $orderid . '/' . $userid;
        $register_url = Router::url(['controller' => 'users', 'action' => 'register'], TRUE);
        $user = $this->Users->get($userid);
        if(!empty($user->email) && (filter_var($user->email, FILTER_VALIDATE_EMAIL)))
        {
                $filter_subject = 'Global Wafer Service Order ' . $orderdetail . ' Confirmation';
                $template = 'order_confirmation';
                $to = $user->email;
                $variables = array('orderdetail' => $orderdetail,'register_url' =>  $register_url,'confirm_url' => $confirm_url, 'site_url' => $site_url);
                $return = $this->Custom->sendEmail($template, $to, $variables, $filter_subject);
        }
    }
    
    public function orderReceivedConfirmation($id,$userid) {
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $order = $this->Orders->get($id);
        $updatedData = array('status' => 'order_received');
        $orders = $this->Orders->patchEntity($order, $updatedData);
        if ($this->Orders->save($orders)) {
            //$this->sendEmailOrdersRelated($id,$status);
            $this->Flash->success(__('Order Receiving is Confirmed By You'));  
        } else {
            $this->Flash->error(__('Order Received Not Confirmed By You.'));
        }
       return $this->redirect(array('controller' => 'users', 'action' => 'login'));
    }
    
    
    public function sendEmailUploadRelated($id,$status,$upload=null)
    {
            $order = $this->Orders->get($id);
            $orderdetail = $order->request_id;
            $current_user = $this->Auth->user();
            $this->loadModel('Users');
            $this->loadModel('Departments');
            $userid = $current_user['id'];
            $filePath = WWW_ROOT . 'img/uploads/orders/' . $upload;
            if(file_exists($filePath)){
                $attachement = $filePath;
            }else{
                $attachement = "";
            }
            
            $emails_arr = array();
            $notification_status = 'document_update';
            if($status != 'document_update'){
                $emails_arr = $this->getEmailsByStatus($id,$status);   
                if (!empty($order->created_by)) {
                     $user = $this->Users->get($order->created_by);
                     if(!empty($user->email))
                     {
                         $emails_arr[] = $user->email;
                     }
                     if(!empty($user->approver_manager))
                     {
                        $approveremail =  $this->Users->get($user->approver_manager);
                        $emails_arr[] = $approveremail->email;
                     }
                }
                $site_url = Configure::read('site_url');
                $confirm_url = Router::url(['controller' => 'orders', 'action' => 'view'], TRUE) . '/' . $id;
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

                $subject = 'order_status_subject.'.$status.'_on_upload';
                $requestid = ($order->request_id) ? $order->request_id : "";
                $filter_subject = Configure::read($subject);
                $filter_subject =  str_replace("XXX",$requestid,$filter_subject);
                $template = 'order_update';
                $to = $mails;
                $variables = array('orderdetail' => $orderdetail,'register_url' =>  $register_url,'confirm_url' => $confirm_url, 'order_status' => $status, 'site_url' => $site_url, 'orderid' => $id);

                if (!empty($mails)) {
                    //$username = $user->email;
                    if (in_array($status,array('pending_po','pending_start','processing','shipped'))) {
                        $return = $this->Custom->sendEmail($template, $to, $variables, $filter_subject,$attachement,$id,$upload);
                    }
                }
                $notification_status = 'status_update';
            } 
            else
            {
                $notification_status = 'document_update';
            }
            
           if ($status == 'shipped' && !empty($order->created_by)) {
           $this->sendEmailOrderConfirmation($order->created_by,$id);
           }
   
           if ($status == 'pending_po' || ($status == 'shipped')){ 
                $this->loadModel('RequiredDocuments');
                $dcname = ($status == 'pending_po') ? 'Pending PO' : 'Invoice';
                $requiredocs = $this->RequiredDocuments->find()->where(['order_id'=> $id,'name' => $dcname])->hydrate(false)->toArray();
                if(empty($requiredocs))
                {
                    $reqdoc = $this->RequiredDocuments->newEntity();
                    $saveData['order_id'] = $id;
                    $saveData['name'] = $dcname;
                    $saveData['created_by'] = $userid;
                    $docs = $this->RequiredDocuments->patchEntity($reqdoc, $saveData);
                    $this->RequiredDocuments->save($docs);
                }
           } 
            /*** Notification Added ** */
           $this->loadModel('Notifications');
           $notifications = $this->Notifications->newEntity();
           $notifications_add = $this->Notifications->patchEntity($notifications, $this->request->getData());
           $notifications_add->action = $notification_status;
           $notifications_add->comments = $status;
           $notifications_add->order_id = $id;
           $notifications_add->created_by = $userid;
           $this->Notifications->save($notifications_add);
           /*** Notification Added ***/
    }
    public function changeorderstatus($id,$status = null) {
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $current_user = $this->Auth->user();
        $this->loadModel('Users');
        $userid = $current_user['id'];
        if($status == null)
        {
           $status = $this->request->data('status'); 
        }
        $order = $this->Orders->get($id);
        if ($this->request->is('post')) {
            $updatedData = array('status' => $status);
            $orders = $this->Orders->patchEntity($order, $updatedData);
            if ($this->Orders->save($orders)) {
                $this->sendEmailOrdersRelated($id,$status);
                echo 1;
            } else {
                echo 0;
            }
        }
    }
   
    public function uploaddocument() {

        $current_user = $this->Auth->user();
        $userid = $current_user['id'];
        $this->loadModel('RequiredDocuments');
        $reqdoc = $this->RequiredDocuments->newEntity();
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        //upload document
        if ($this->request->is('post')) {//echo 'pp'.$this->request->data['document'];
            $saveData['order_id'] = (int) $this->request->getData('orderidval');
            $saveData['name'] = $this->request->getData('doc_name');
            //$saveData['note'] = $this->request->getData('note');
            $saveData['created_by'] = $userid;
            $docs = $this->RequiredDocuments->patchEntity($reqdoc, $saveData);
            if ($documentupdated = $this->RequiredDocuments->save($docs)) {

                $this->loadModel('Notifications');


                /*                 * * Notification Added ** */
                $notifications = $this->Notifications->newEntity();
                $notifications_add = $this->Notifications->patchEntity($notifications, $this->request->getData());
                $notifications_add->action = "required_document";
                $notifications_add->order_id = $saveData['order_id'];
                $notifications_add->created_by = $userid;
                $this->Notifications->save($notifications_add);
                /*                 * * Notification Added ** */

                $latest_id = $documentupdated->id;
                $this->Flash->success(__('The Required Document has been added.'));
            } else {
                $this->Flash->error(__('The Required Document could not be added. Please, try again.'));
            }
            /* } */

            $this->redirect(['controller' => 'orders', 'action' => 'view', $saveData['order_id']]);
        }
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
          
            if(!empty($requiredoc->uploaded_document))
            {
               $prev_upload = 1;
            }
            $requiredoc = $this->RequiredDocuments->patchEntity($requiredoc, $this->request->getData());

            //upload document


            $fileUploaded = 0;
            $document_file = $this->request->data['file'];
            $docname = $document_file['name'];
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
                        $change_upload_status = Configure::read('status_change_on_upload');
                        if (in_array($requiredoc->name, $requiredocs)){ 
                            if(in_array($requiredoc->name,array('Packing List Summary','Commercial Invoice')))
                            {
                                $emptydocs = $this->RequiredDocuments->find()->where(['uploaded_document IS'=> null, 'order_id' => $orderid,'name IN' => array('Packing List Summary','Commercial Invoice')])->hydrate(false)->toArray();
                                if(empty($emptydocs) && ($prev_upload == 0))
                                {
                                    $order = $this->Orders->get($orderid);
                                    $status = ($change_upload_status[$requiredoc->name]) ? $change_upload_status[$requiredoc->name] : "";
                                    $updatedData = array('status' => $status);
                                    $orders = $this->Orders->patchEntity($order, $updatedData);
                                    $this->Orders->save($orders);
                                    $action = $status;
                                }
                                else
                                {
                                    $action = 'document_update';
                                }

                            }
                            else if (array_key_exists($requiredoc->name, $change_upload_status) && ($prev_upload == 0)){ 
                                $order = $this->Orders->get($orderid);
                                $status = ($change_upload_status[$requiredoc->name]) ? $change_upload_status[$requiredoc->name] : "";
                                $updatedData = array('status' => $status);
                                $orders = $this->Orders->patchEntity($order, $updatedData);
                                $this->Orders->save($orders);
                                $action = $status;
                            }
                            else
                            {
                                $action = 'document_update';
                            }
                            $this->sendEmailUploadRelated($orderid,$action,$requiredoc->uploaded_document); 
                        }
                        $this->Flash->success(__('The Required Document has been saved.'));
                    }
                } else {
                    $this->Flash->error(__('The Document Extension Is Not Valid. Please, try again.'));
                }
            } else {
                $this->Flash->error(__('The Document Is Not Valid. Please, try again.'));
            }
            return $this->redirect(['controller' => 'orders', 'action' => 'view', $orderid]);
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
                    $updatedData = array('status' => 'pending_start');
                    $orders = $this->Orders->patchEntity($order, $updatedData);
                    $this->Orders->save($orders);
                    $action = 'pending_start'; 
                    /**** Entry For Require Document ****/
                    $this->loadModel('RequiredDocuments');
                    $requiredocs = $this->RequiredDocuments->find()->where(['order_id'=> $orderid,'name' => 'Order Acknowledgement Document'])->hydrate(false)->toArray();
                    if(empty($requiredocs))
                    {
                        $reqdoc = $this->RequiredDocuments->newEntity();
                        $saveData['order_id'] = $orderid;
                        $saveData['name'] = 'Order Acknowledgement Document';
                        $saveData['created_by'] = $userid;
                        $docs = $this->RequiredDocuments->patchEntity($reqdoc, $saveData);
                        $this->RequiredDocuments->save($docs);
                    }
                    /**** Entry For Require Document ****/
                } else {
                    $action = 'document_update';
                }
                /*                 * * Notification Added ** */
                $this->loadModel('Notifications');
                $notifications = $this->Notifications->newEntity();
                $notifications_add = $this->Notifications->patchEntity($notifications, $this->request->getData());
                $notifications_add->action = 'status_update';
                $notifications_add->comments = $action;
                $notifications_add->order_id = $orderid;
                $notifications_add->created_by = $userid;
                $this->Notifications->save($notifications_add);
                /*                 * * Notification Added ** */
                $this->Flash->success(__('The Document Status has been changed.'));
            } else {
                $this->Flash->error(__('The Document Status has not been changed. Please, try again.'));
            }
            return $this->redirect(['controller' => 'orders', 'action' => 'view', $orderid]);
        }
    }

    public function changeorderstatusold($id) {
        //pr($this->request->data());die;
        $fileUploaded = 0;
        $document_file = $this->request->data['file'];
        $docname = $document_file['name'];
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

        /*         * ***** Upload File ******** */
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
    public function changeStatusPermission($id)
    {
        $this->loadModel('OrderDetails');
        $this->loadModel('Recipes');
        $order_detail = $this->OrderDetails->find()->where(['order_id' => $id])->hydrate(false)->toArray();
        $permission = 0; // 0 can change the status
        if(!empty($order_detail))
        {
            foreach($order_detail as $order)
            {
                if($order['recipe_id'] == 0)
                {
                    $permission = 1;
                }
                if($order['recipe_id'] != 0)
                {
                    $recipe_detail = $this->Recipes->get(['id' => $order['recipe_id']]);
                    if($recipe_detail->status == 3)
                    {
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
        $order = $this->Orders->get($id, [
            'contain' => ['OrderDetails', 'OrderLotDetails', 'WaferDetails', 'Users','WaferTypesLeft']
        ]);
        $current_user = $this->Auth->user();
        if (($current_user['user_role_id'] == 3) && ($order->created_by != $current_user['id'])) {
            $this->redirect(['controller' => 'dashboard', 'action' => 'index']);
        } 
 
        $checkpermission = $this->changeStatusPermission($id);

        $this->loadModel('OrderLotDetails');
        $order_lots = $this->OrderLotDetails->find()->where(['order_id' => $id])->order(['id'])->hydrate(false)->toArray();
        $lot_count = $order_lots;

        $this->loadModel('WaferDetails');
        $wafer_details = $this->WaferDetails->find()->where(['order_id' => $id])->order(['id'])->hydrate(false)->toArray();

        $this->loadModel('OrderDetails');
        $order_details = $this->OrderDetails->find('all', ['contain' => ['RecipesLeft','RecipesLeft.ToolsLeft']])->where(['order_id' => $id, 'dependent_id' => 0])->order(['OrderDetails.id'])->hydrate(false)->toArray();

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

        $sql_postpone = 'SELECT m.id,m.sender_id,m.receiver_id,m.message,m.is_read,m.status,m.created_on,Concat(sender.first_name," ",sender.last_name) as senderName FROM messages m INNER JOIN users sender ON m.sender_id=sender.id WHERE m.group_id = "' . $topgroup_id . '" AND m.order_id = "' . $id . '" ORDER BY m.id';


        $stmt = $conn->execute($sql_postpone);
        $Messages = $stmt->fetchAll('assoc');

        $endrecord = end($Messages);
        $lastmsgid = $endrecord['id'];
        $sender_id = $userid;
        $group_id = $topgroup_id;
         $site_url = Configure::read('site_url');
        $this->loadModel('RequiredDocuments');
        $documents = $this->RequiredDocuments->find()->where(['order_id' => $id])->order(['id' => 'desc'])->hydrate(false)->toArray();

        $splitByOrder = $this->getSplitOrderWise($id);
        $splitByLot = $this->getSplitLotWise($id);
        $recipe_list = $this->OrderDetails->find('list', ['keyField' => 'RecipesLeft.id', 'valueField' => 'RecipesLeft.recipe_name'])->select(['RecipesLeft.id', 'RecipesLeft.recipe_name'])->contain(['RecipesLeft'])->where(['order_id' => $id])->order(['OrderDetails.id'])->hydrate(false)->toArray();
        if (is_array($recipe_list)) {
            $recipe_list = array_unique($recipe_list);
        }
        $classification = WWW_ROOT . 'img/uploads/classification/classification_'.$id.'.xls';
        $shipping = WWW_ROOT . 'img/uploads/shipping/shipping_'.$id.'.xls';   
        $mta = WWW_ROOT . 'img/uploads/pdf/mta'.$id.'.pdf';
        $this->set('order', $order);

        $this->set(compact('site_url','checkpermission','noncharge_status','mta','classification','shipping','splitByOrder', 'splitByLot', 'recipe_list', 'documents', 'lot_count', 'wafer_details', 'order_details', 'status', 'orderclass', 'enginner_name', 'orderaccesslevel', 'externalpriority', 'internalpriority', 'stakeholders', 'waferprovidedval', 'wafertypeval', 'Users', 'Groups', 'topgroup_id', 'topgroupname', 'sender_id', 'group_id', 'Messages', 'lastmsgid'));
        $this->set('_serialize', ['order']);
    }

   public function prints($id = null) {

        $order = $this->Orders->get($id, [
            'contain' => ['OrderDetails', 'OrderLotDetails', 'WaferDetails', 'Users','WaferTypesLeft']
        ]);
     
        //pr($order);

        $this->loadModel('OrderLotDetails');
        $order_lots = $this->OrderLotDetails->find()->where(['order_id' => $id])->order(['id'])->hydrate(false)->toArray();
        $lot_count = $order_lots;

        $this->loadModel('WaferDetails');
        $wafer_details = $this->WaferDetails->find()->where(['order_id' => $id])->order(['id'])->hydrate(false)->toArray();

        $this->loadModel('OrderDetails');
        //$order_details = $this->OrderDetails->find('all', ['contain' => ['RecipesLeft']])->where(['order_id' => $id, 'dependent_id' => 0])->order(['OrderDetails.id'])->hydrate(false)->toArray();
        $order_details = $this->OrderDetails->find('all', ['contain' => ['RecipesLeft','RecipesLeft.ToolsLeft']])->where(['order_id' => $id, 'dependent_id' => 0])->order(['OrderDetails.id'])->hydrate(false)->toArray();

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
        $classification = WWW_ROOT . 'img/uploads/classification/classification_'.$id.'.xls';
        $shipping = WWW_ROOT . 'img/uploads/shipping/shipping_'.$id.'.xls';   
        $mta = WWW_ROOT . 'img/uploads/pdf/mta'.$id.'.pdf';
        $this->set('order', $order);
        $this->set(compact('noncharge_status','mta','classification','shipping','splitByOrder', 'splitByLot', 'recipe_list', 'documents', 'lot_count', 'wafer_details', 'order_details', 'status', 'orderclass', 'enginner_name', 'orderaccesslevel', 'externalpriority', 'internalpriority', 'stakeholders', 'waferprovidedval', 'wafertypeval', 'Users', 'Groups', 'topgroup_id', 'topgroupname', 'sender_id', 'group_id', 'Messages', 'lastmsgid'));
        $this->set('_serialize', ['order']);
       
        

    }

    public function printOrder($id = null){
        $site_url = Configure::read('site_url');

                $url = $site_url . 'admin/orders/prints/'. $id;
                // echo $url;die;
//                $id = time();
                $filePath = WWW_ROOT . "img/uploads/print_order/order" . $id . ".pdf";
                // header("Content-type:application/pdf");
                // header("Content-Disposition:attachment;filename=order" . $id . ".pdf"); 
               

                $out = \shell_exec(WWW_ROOT . "js/phantomjs/bin/phantomjs " . WWW_ROOT . "js/phantomjs/examples/rasterize.js " . $url . " " . $filePath. " 2>&1");
                \chmod($filePath, 0666);
               if($this->request->is("Ajax")){ 
              if($out){
                if(file_exists($filePath)){
                $result['status'] = "success";
                 }else{
                     $result['status'] = "error";
                 }
              }else{
                 $result['status'] = "error";
              }
              echo json_encode($result);
          }else{
            return true;
          }
                
                // readfile($filePath);
          // return $this->redirect("/admin/orders/view/".$id."");     

                 exit();
    }

    public function checkPrintOrder(){
        pr($this->request->data); die;
    }

    public function generateMta($mta_note = null, $orderidval = null) {

        $id = !empty($this->request->data['orderidval']) ? $this->request->data['orderidval'] : $orderidval;
        $regenrate = !empty($this->request->data['regenrate']) ? $this->request->data['regenrate'] : 0;
        $note = !empty($this->request->data['mta_note']) ? $this->request->data['mta_note'] : $mta_note;
        $i = !empty($this->request->data['orderidval']) ? 1 : 0;
        if (isset($id)) {
            if($regenrate == 1)
            {
                unlink(WWW_ROOT . "img/uploads/pdf/mta" . $id . ".pdf");
            }
            $this->viewBuilder()->setLayout('generate_mta');
            $orderdata = $this->Orders->get($id);
            $this->loadModel("Users");
            $this->loadModel("Departments");
            $user = ($orderdata->created_by) ? $orderdata->created_by : "";
            $created_date = ($orderdata->created) ? date('m/d/Y', strtotime($orderdata->created)) : "null";
            $wafercount = ($orderdata->wafer_count) ? $orderdata->wafer_count : 0;
            $emails = "";
            $site_url = Configure::read('site_url');
            $username = $employeeid = $depart = "null";
            $cost = $totalcost = $departid = 0;
            $waferid = $wafer_type = 'null';
            $wafertype = ($orderdata->wafer_type) ? $orderdata->wafer_type : 0;
            if ($wafertype != 0 && !empty($wafertype)) {
                $wafercostdetails = $this->calculateWaferCost($id, $wafertype);
                $cost = ($wafercostdetails->cost) ? $wafercostdetails->cost : 0;
                $wafer_type = ($wafercostdetails->wafer_type) ? $wafercostdetails->wafer_type : 'null';
                $waferid = ($wafercostdetails->waferid) ? $wafercostdetails->waferid : 'null';
                $totalcost = $cost * $wafercount;
            }

            if (!empty($user)) {
                $userdata = $this->Users->get($user);
                $username = ($userdata->first_name) ? $userdata->first_name . " " . $userdata->last_name : "null";
                $employeeid = ($userdata->employee_id) ? $userdata->employee_id : "NULL";
                $departid = $userdata->department;
            }
            if ($departid != 0 && !empty($departid)) {
                $department = $this->Departments->get($departid);
                $depart = $department->abbreviated_name;
            }
            $this->set(compact('note', 'site_url', 'depart', 'username', 'created_date', 'employeeid', 'cost', 'totalcost', 'waferid', 'wafer_type', 'wafercount'));



            if ($i == 1) {

                // echo "hello"; die;
                // $i=0;
                $url = Router::url($this->here, true);
                $url = $url . "/" . urlencode($note) . "/" . $id;
                // echo $url;die;
//                $id = time();
                $filePath = WWW_ROOT . "img/uploads/pdf/mta" . $id . ".pdf";
                header("Content-type:application/pdf");
                header("Content-Disposition:attachment;filename=mta" . $id . ".pdf"); 
               

                $out = \shell_exec(WWW_ROOT . "js/phantomjs/bin/phantomjs " . WWW_ROOT . "js/phantomjs/examples/rasterize.js " . $url . " " . $filePath. " 2>&1");
                \chmod($filePath, 0666);
//                pr($out);

                
                readfile($filePath);

                
    exit();
                $i = 0;

          //        return $this->redirect(['controller' => 'orders', 'action' => 'view', $id]);
          // exit();
            }

            
            
        }
    }


    public function checkMta(){
        if(!empty($this->request->data['id'])){
        $id =  $this->request->data['id'];    
        $mta = WWW_ROOT . 'img/uploads/pdf/mta'.$id.'.pdf';
        if (file_exists($mta)){
            $result['status'] = "success";
            $result['id'] = $id;
        }else{
            $result['status'] =  'error';
        }
        echo json_encode($result);
        

    }else{

       $result['status'] =  'error';
       echo json_encode($result);
       }
       exit();
    } 

     public function checkClassification(){
        if(!empty($this->request->data['id'])){
        $id =  $this->request->data['id'];    
        $classification =  WWW_ROOT . '/img/uploads/classification/classification_'.$id.'.xls';
        if (file_exists($classification)){
            $result['status'] = "success";
            $result['id'] = $id;
        }else{
            $result['status'] =  'error';
        }
        echo json_encode($result);
        

    }else{

       $result['status'] =  'error';
       echo json_encode($result);
       }
       exit();
    }


    public function checkShipping(){
        if(!empty($this->request->data['id'])){
        $id =  $this->request->data['id'];    
        $shipping =  WWW_ROOT . '/img/uploads/shipping/shipping_'.$id.'.xls';
        if (file_exists($shipping)){
            $result['status'] = "success";
            $result['id'] = $id;
        }else{
            $result['status'] =  'error';
        }
        echo json_encode($result);
        

    }else{

       $result['status'] =  'error';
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

            $this->redirect(['controller' => 'orders', 'action' => 'view', $saveData['order_id']]);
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
        $this->redirect(['controller' => 'orders', 'action' => 'view', $order_id]);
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
            
            $sql_postpone1 = 'SELECT m.id,m.sender_id,m.receiver_id,m.message,m.is_read,m.status,m.created_on,Concat(sender.first_name," ",sender.last_name) as senderName FROM messages m INNER JOIN users sender ON m.sender_id=sender.id WHERE m.id > "'.$getresponse['mid'].'" AND m.group_id = "' . $id . '" AND m.order_id = "' . $order_id . '" ORDER BY m.id';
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
        $this->set(compact('lastmsgid','Messages1'));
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

    public function send() {
        $this->loadModel('Messages');
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);

        $message = $this->Messages->newEntity();
        // pr($this->request->getData('order_id'));die;
        if ($this->request->is('post')) {
            $message = $this->Messages->patchEntity($message, $this->request->getData());
            $message->order_id = $this->request->getData('order_id');
            $message->group_id = $this->request->getData('group_id');
            if ($msg = $this->Messages->save($message)) {
                $latest_id = $msg->id;
                $msgDetail = $this->Messages->find('all', ['contain' => ['Users']])->where(['Messages.id' => $latest_id])->first();
                $result = $this->latestMessageAppend($msgDetail);
                echo json_encode(array('mid' => $latest_id, 'status' => 1, 'result' => $result));

                die;
            }
            $this->Flash->error(__('The message could not be saved. Please, try again.'));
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
        $messagehtml = ' <script src="'.$site_url.'js/jdenticon1.8.0.js"></script> <div class="chat-message left">';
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

    public function completedorders() {
        $completed_order = Configure::read('completed_order');
        $user = $this->request->session()->read('Auth.User');
        $status = Configure::read('status');
        $this->loadModel('Users');
        $this->loadModel('BusinessUnits');
        $this->loadModel('Departments');
        $condition = array();
        $options = array();

        if (!in_array($user['user_role_id'], array(5))) {
           if($user['user_role_id'] == 1)
           {
               $options['Users.business_unit'] = $user['business_unit'];
           }
           if (in_array($user['user_role_id'],array(2,4,6,7,8))) { // Internal Registrant
                $options['Orders.created_by'] = $user['id'];
                $options['Orders.department'] = $user['department'];
                if ($user['user_role_id'] == 2) { // Internal Registrant
                $options['Orders.engineer_in_charge'] = $user['id'];
                }
           }
            //if ($user['user_role_id'] == 3) { // Internal Registrant
            /*$options['Orders.created_by'] = $user['id'];
            $options['Users.business_unit'] = $user['business_unit'];
            $options['Users.department'] = $user['department'];
            $options['Orders.engineer_in_charge'] = $user['id'];
            if ($user['business_unit'] == 1) {
                //'business_unit','department','public','TEL','user','tel_strictly_confidential','tel_confidential','individual'
                $options['Orders.confidential_level IN'] = array('TEL', 'public', 'tel_strictly_confidential', 'tel_confidential');
            } else {
                $options['Orders.confidential_level IN'] = array('public');
            }*/
            $organization = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['id' => $user['business_unit'], 'status !=' => 2])->hydrate(false)->toArray();
            $department = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['business_unit_id' => $user['business_unit'], 'status !=' => 2])->hydrate(false)->toArray();
            $requestor_array = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                            return $row['first_name'] . ' ' . $row['last_name'];
                        }])->where(['status' => 0, 'business_unit' => $user['business_unit']])->hydrate(false)->toArray();
        } else {
            $requestor_array = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                            return $row['first_name'] . ' ' . $row['last_name'];
                        }])->where(['status' => 0])->hydrate(false)->toArray();
            $organization = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['status !=' => 2])->hydrate(false)->toArray();
            $department = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['status !=' => 2])->hydrate(false)->toArray();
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
        } 
        /*else {
            $condition['Orders.created_by'] = ($user['id']) ? $user['id'] : "";
        }*/

        if ($this->request->query('owner')) {
            $owner = $this->request->query('owner');
            $condition['Orders.created_by'] = trim($owner);
        }

        if ($this->request->query('search_requestdate')) {
            $search_requestdate = $this->request->query('search_requestdate');
            $condition['Orders.created LIKE'] = '%' . $search_requestdate . '%';
        }

        if ($this->request->query('search_orderid')) {
            $search_orderid = $this->request->query('search_orderid');
            $condition['Orders.request_id'] = trim($search_orderid);
        }

        if ($this->request->query('search_organization')) {
            $search_organization = $this->request->query('search_organization');
            $condition['Users.business_unit'] = trim($search_organization);
        } else if (array_key_exists("search_organization", $this->request->query())) {
            $search_organization = $this->request->query('search_organization');
        } 
        /*else {
            $condition['Users.business_unit'] = ($user['business_unit']) ? $user['business_unit'] : "";
        }*/

        if ($this->request->query('search_department')) {
            $search_department = $this->request->query('search_department');
            $condition['Orders.department'] = trim($search_department);
        } else if (array_key_exists("search_department", $this->request->query())) {
            $search_department = $this->request->query('search_department');
        } 
        /*else {
            $condition['Orders.department'] = ($user['department']) ? $user['department'] : "";
        }*/
        if ($user['user_role_id'] == 3) { // Internal Registrant
            $condition['Orders.created_by'] = $user['id'];
        }

        $condition['Orders.status IN'] = $completed_order;
        $condition['Orders.is_deleted'] = 0;
        $orders = $this->Orders->find('all', [
                    'contain' => ['Users']
                ])->where(['Orders.status IN' => $completed_order, 'is_deleted' => 0])->where(['OR' => $options])->order(['Orders.status', 'Orders.created' => 'desc']);

        $this->paginate = [
            'maxLimit' => Configure::read('listing_rows'),
            'limit' => Configure::read('listing_rows'),
            'contain' => ['Users','UsersLeft'],
            'conditions' => $condition,
            'order' => ['Orders.id' => 'desc']
        ];

        $completedOrders = $this->paginate($orders);

        $this->set(compact('owner', 'search_requestdate', 'search_orderid', 'search_organization', 'search_department', 'organization', 'department', 'search_program', 'search_project', 'requestor', 'requestor_array', 'completedOrders', 'status'));
        $this->set('_serialize', ['completedOrders']);
    }

    public function cancelledorders() {
        $cancelled_order = Configure::read('cancelled_order');
        $user = $this->request->session()->read('Auth.User');
        $status = Configure::read('status');
        $this->loadModel('Users');
        $this->loadModel('BusinessUnits');
        $this->loadModel('Departments');
        $condition = array();
        $options = array();
        if (!in_array($user['user_role_id'], array(5))) {
           if($user['user_role_id'] == 1)
           {
               $options['Users.business_unit'] = $user['business_unit'];
           }
           if (in_array($user['user_role_id'],array(2,4,6,7,8))) { // Internal Registrant
                $options['Orders.created_by'] = $user['id'];
                $options['Orders.department'] = $user['department'];
                if ($user['user_role_id'] == 2) { // Internal Registrant
                $options['Orders.engineer_in_charge'] = $user['id'];
                }
           }

            $organization = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['id' => $user['business_unit'], 'status !=' => 2])->hydrate(false)->toArray();
            $department = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['business_unit_id' => $user['business_unit'], 'status !=' => 2])->hydrate(false)->toArray();
            $requestor_array = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                            return $row['first_name'] . ' ' . $row['last_name'];
                        }])->where(['status' => 0, 'business_unit' => $user['business_unit']])->hydrate(false)->toArray();
        } else {
            $requestor_array = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                            return $row['first_name'] . ' ' . $row['last_name'];
                        }])->where(['status' => 0])->hydrate(false)->toArray();
            $organization = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['status !=' => 2])->hydrate(false)->toArray();
            $department = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['status !=' => 2])->hydrate(false)->toArray();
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
        } /*else {
            $condition['Orders.created_by'] = ($user['id']) ? $user['id'] : "";
        }*/

        if ($this->request->query('owner')) {
            $owner = $this->request->query('owner');
            $condition['Orders.created_by'] = trim($owner);
        }

        if ($this->request->query('search_requestdate')) {
            $search_requestdate = $this->request->query('search_requestdate');
            $condition['Orders.created LIKE'] = '%' . $search_requestdate . '%';
        }

        if ($this->request->query('search_orderid')) {
            $search_orderid = $this->request->query('search_orderid');
            $condition['Orders.request_id'] = trim($search_orderid);
        }

        if ($this->request->query('search_organization')) {
            $search_organization = $this->request->query('search_organization');
            $condition['Users.business_unit'] = trim($search_organization);
        } else if (array_key_exists("search_organization", $this->request->query())) {
            $search_organization = $this->request->query('search_organization');
        }

        if ($this->request->query('search_department')) {
            $search_department = $this->request->query('search_department');
            $condition['Orders.department'] = trim($search_department);
        } else if (array_key_exists("search_department", $this->request->query())) {
            $search_department = $this->request->query('search_department');
        }
        
        if ($user['user_role_id'] == 3) { // Internal Registrant
            $condition['Orders.created_by'] = $user['id'];
        }

        $condition['Orders.status IN'] = $cancelled_order;
        $condition['Orders.is_deleted'] = 0;
        $orders = $this->Orders->find('all', [
                    'contain' => ['Users']
                ])->where(['Orders.status IN' => $cancelled_order, 'is_deleted' => 0])->where(['OR' => $options])->order(['Orders.status', 'Orders.created' => 'desc']);
       // $orders = $orders->hydrate(false)->toArray();
         $this->paginate = [
            'maxLimit' => Configure::read('listing_rows'),
            'limit' => Configure::read('listing_rows'),
            'contain' => ['Users','UsersLeft'],
            'conditions' => $condition,
            'order' => ['Orders.id' => 'desc']
        ];
        $cancelledOrders = $this->paginate($orders);

        $this->set(compact('owner', 'search_requestdate', 'search_orderid', 'search_organization', 'search_department', 'organization', 'department', 'search_program', 'search_project', 'requestor', 'requestor_array', 'cancelledOrders', 'status'));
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
        $totalLot = $this->request->data('input_value') + 1;
        $this->set('totalLot', $totalLot);
        echo $this->render('/Element/add_lot_html');
        exit;
    }

    public function editLotHtml() {
        $totalLot = $this->request->data('input_value') + 1;
        $this->set('totalLot', $totalLot);
        echo $this->render('/Element/edit_lot_html');
        exit;
    }

    public function searchRecipe($recipeArray, $method = 0, $parameterId, $recipeType) {
        $this->loadModel('RecipeParameterValues');
        $this->loadModel('RecipeParameters');
        if (!empty(@array_filter($recipeArray))) {
            sort($recipeArray);
            //$recipeArray = '%' . implode(',', $recipeArray) . '%';
            $havingStringFindInSet = '';
            foreach ($recipeArray as $value) {
                $havingStringFindInSet .= "  FIND_IN_SET( " . $value . ", `GT` ) AND ";
            }
            $havingStringFindInSet = trim($havingStringFindInSet, 'AND ');

            if ($method == 2) {
                if ($recipeType) {
                    $result = $this->RecipeParameterValues->find()->select(['recipe_id', 'GT' => "GROUP_CONCAT(DISTINCT `process_parameter_value_id` ORDER BY `process_parameter_value_id` ASC SEPARATOR ',')"])->contain(['Recipes', 'ProcessParameterValues'])->where(['process_type_id' => $parameterId, 'recipe_type !=' => 0, 'Recipes.status' => 0])->group('recipe_id')->having([$havingStringFindInSet])->hydrate(false)->toArray();
                } else {
                    $result = $this->RecipeParameterValues->find()->select(['recipe_id', 'GT' => "GROUP_CONCAT(DISTINCT `process_parameter_value_id` ORDER BY `process_parameter_value_id` ASC SEPARATOR ',')"])->contain(['Recipes', 'ProcessParameterValues'])->where(['process_type_id' => $parameterId, 'Recipes.status' => 0])->group('recipe_id')->having([$havingStringFindInSet])->hydrate(false)->toArray();
                }
            } else {
                $result = $this->RecipeParameterValues->find()->select(['recipe_id', 'GT' => "GROUP_CONCAT(DISTINCT `process_parameter_value_id` ORDER BY `process_parameter_value_id` ASC SEPARATOR ',')"])->contain(['Recipes', 'ProcessParameterValues'])->where(['process_type_id' => $parameterId, 'recipe_type' => $method, 'Recipes.status' => 0])->group('recipe_id')->having([$havingStringFindInSet])->hydrate(false)->toArray();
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
                        $result = $this->RecipeParameters->find()->select(['recipe_id', 'Recipes.recipe_type', 'Recipes.status'])->contain(['Recipes'])->where(['process_type_id' => $parameterId, 'recipe_type !=' => 0, 'Recipes.status' => 0])->hydrate(false)->toArray();
                    } else {
                        $result = $this->RecipeParameters->find()->select(['recipe_id', 'Recipes.recipe_type', 'Recipes.status'])->contain(['Recipes'])->where(['process_type_id' => $parameterId, 'Recipes.status' => 0])->hydrate(false)->toArray();
                    }
                } else {
                    $result = $this->RecipeParameters->find()->select(['recipe_id', 'Recipes.recipe_type', 'Recipes.status'])->contain(['Recipes'])->where(['process_type_id' => $parameterId, 'recipe_type' => $method, 'Recipes.status' => 0])->hydrate(false)->toArray();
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
        $recipeArray = $this->searchRecipe($this->request->data('inputPramDropDownValues'), $this->request->data('method'), $this->request->data('parameterId'), $this->request->data('recipeType'));
        echo $this->getRecipeHtmlList($recipeArray);
        exit;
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

    public function ajaxSuggestRecipe() {
        // pr($this->Auth->user()); die;
        /* $process_types = $this->request->data['process_parameter'];
          $this->loadModel('Tools');
          $tooldata = $this->Tools->find()->where(['process_type_id' => $process_types, 'status' => '0'])->first();
          $toolid = ($tooldata->id) ? $tooldata->id : 0; */
        $users = $this->request->session()->read('Auth.User');
        
        if (!empty($this->request->data['pv'])) {
            $this->loadModel('ProcessParameterValues');
            $this->loadModel('RecipeParameterValues');
            $this->loadModel('ProcessParameters');
            $this->loadModel('Recipes');
            $this->loadModel('RecipeParameters');
            $arr = array_filter($this->request->data("pv"));
            $i = 0;
            foreach ($arr as $key => $value) {
                $parameterdatas = $this->ProcessParameters->get($key);
                if ($parameterdatas->include_in_recipe == 1) {
                    if (!empty($value)) {
                        if (!empty($this->request->data['measure_val'])) {
                            if (array_key_exists($key, $this->request->data['measure_val'])) {
                                $add_receipe[$i] = $value . $this->request->data['measure_val'][$key];
                            } else if (!array_key_exists($key, $this->request->data['measure_val'])) {
                                $add_receipe[$i] = $value;
                            }
                        } else {
                            $add_receipe[$i] = $value;
                        }
                    }
                    $i++;
                }
            }
            $loop = 1;
            // pr($add_receipe); die;     
            $receipe = implode(", ", $add_receipe);
            $Recipes = $this->Recipes->newEntity();
            $Recipes->recipe_name = $receipe . "-" . $this->request->data("process_type_name");
            $Recipes->business_unit_id = $this->Auth->user("business_unit");
            $Recipes->department_id = $this->Auth->user("department");
            $Recipes->status = 3;
            // $Recipes->tool_id = $toolid;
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
                            $ppval = $this->ProcessParameterValues->find()->where(['process_parameter_id' => trim($key),'parameter_value' => trim($data['value'][$measures]), 'measurement_unit' => trim($data['unit'][$measures]), 'status' => 0])->first();
                            $new_process_parameters_values->parameter_value = $data['value'][$measures];
                            $new_process_parameters_values->measurement_unit = $data['unit'][$measures];
                        } else {
                            if (!empty($this->request->data['measure_val']) && !empty($this->request->data['measure_val'][$key])) {
                                $ppval = $this->ProcessParameterValues->find()->where(['process_parameter_id' => trim($key),'parameter_value' => trim($value), 'measurement_unit' => trim($this->request->data['measure_val'][$key]), 'status' => 0])->first();
                                $new_process_parameters_values->measurement_unit = (!empty($this->request->data['measure_val']) ? $this->request->data['measure_val'][$key] : NULL);
                                $new_process_parameters_values->parameter_value = $value;
                            }
                            else
                            {
                                $ppval = $this->ProcessParameterValues->find()->where(['process_parameter_id' => trim($key),'parameter_value' => trim($value), 'status' => 0])->first();        
                                $new_process_parameters_values->parameter_value = $value;
                            }
                        }
                        if(empty($ppval))
                        {
                        $new_process_parameters_values->process_parameter_id = $key;
                        $new_process_parameters_values->created_by = $this->Auth->user("id");
                        $new_process_parameters_values->organization = $users['business_unit'];
                        $new_process_parameters_values->created = date("Y-m-d H:i:s");
                        $this->ProcessParameterValues->save($new_process_parameters_values);
                        $ProcessParameterValues_id[] = $new_process_parameters_values->id;
                        }
                        else
                        {
                          $ppvids = ($ppval->id) ? $ppval->id : 0;
                          $ProcessParameterValues_id[] = $ppvids;  
                        }
                    }

                    /*$new_process_parameters_values->parameter_value = $value;
                    $new_process_parameters_values->created_by = $this->Auth->user("id");
                    $new_process_parameters_values->created = date("Y-m-d H:i:s");
                    $this->ProcessParameterValues->save($new_process_parameters_values);
                    $ProcessParameterValues_id = $new_process_parameters_values->id;*/

                    $receipe_parameter = $this->RecipeParameters->newEntity();
                    $receipe_parameter->recipe_id = $receipe_id;
                    $receipe_parameter->process_type_id = $this->request->data['process_parameter'];
                    $receipe_parameter->process_parameter_id = $key;
                    $receipe_parameter->created_by = $this->Auth->user("id");
                    $receipe_parameter->created = date("Y-m-d H:i:s");
                    $this->RecipeParameters->save($receipe_parameter);
                    $receipe_parameter_id = $receipe_parameter->id;

                    for($k = 0; $k < count($ProcessParameterValues_id); $k++){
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

            $result['receipe_name'] = $receipe . "-" . $this->request->data("process_type_name");
            $result['id'] = $receipe_id;
            $result['userNote'] = $this->request->data("userNote");
            echo json_encode($result);
        }
        exit;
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
    
    public function getRecipeHtmlList($recipeArray) {
        $optionList = '';
        if (!empty($recipeArray)) {
            $this->loadModel('RecipeParameterValues');
            $this->loadModel('Recipes');
            $userdata = $this->Auth->user();
            if(($userdata['user_role_id']) == 3 && ($userdata['user_role_id']))
            {
                 $result = $this->Recipes->find()->contain(['RecipeParameterValues.ProcessParameterValues', 'Tools'])->where(["Recipes.id IN" => $recipeArray,"Recipes.is_completed"=> 0])->order(['recipe_name asc'])->hydrate(false)->toArray();
            }
            else {
                $result = $this->Recipes->find()->contain(['RecipeParameterValues.ProcessParameterValues', 'Tools'])->where(["Recipes.id IN" => $recipeArray])->order(['recipe_name asc'])->hydrate(false)->toArray();
            }
           //                                pr($result);exit;
            if (!empty($result)) {
                $optionList = '<div class="new-radio-button">';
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
                    if(!empty($value['recipe_parameter_values']))
                    {
                        $parameter_value_string = '';
                        foreach ($value['recipe_parameter_values'] as $recipe_parameter_values)
                        {
                            $parameter_value_string .= $recipe_parameter_values['process_parameter_value']['parameter_value'].' '.$recipe_parameter_values['process_parameter_value']['measurement_unit'].', ';
                        }
                        $parameter_value_string = trim($parameter_value_string,', ');
                        $recipe_parameter_values = '<span> - '.$parameter_value_string.'</span>';
                    }
                    $optionList .= '<input toolcost="' . $totalCost . '" data="' . $recipeType . '" name="recipeId" id="' . $value['id'] . '" value="' . $value['id'] . '" type="radio"><label for="' . $value['id'] . '">' . $recipeNameHtml . $recipe_parameter_values . '</label>';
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
    public function userOrderFor()
    {
        $this->loadModel('Users');
        $current_user = $this->Auth->user();     
        $orderfor = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
            return $row['first_name'] . ' ' . $row['last_name'];
        }])->where(['status' => 0,'business_unit' => $current_user['business_unit']])->hydrate(false)->toArray();
        return $orderfor;
    }
    public function add() {
        $order = $this->Orders->newEntity();
        $this->loadModel('Recipes');
        $this->loadModel('Tools');
        $this->loadModel('Users');
        $created_by = $this->Auth->user('id');
        $userid = $this->Auth->user('id');
        $current_user = $this->Auth->user();           
        if ($this->request->is('post')) {
            $created_for = (isset($this->request->data['user_session_id'])) ? $this->request->data['user_session_id'] : "";
            if(!empty($created_for) && ($created_for != $userid))
            {
                $userid = $created_for;
            }
            $fileUploaded = 0;
            $document_file = $this->request->data['file'];
            $docname = $document_file['name'];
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


            /*             * ***** Upload File ******** */


            $lot_counts = count($this->request->getData('wafer1'));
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
            $order = $this->Orders->patchEntity($order, $this->request->getData());
            $order->created_by = $userid;
            $order->wafer_count = $wafer_counts;
            if (!empty($this->request->getData('wafer_type'))) {
                $order->wafer_type = $this->request->getData('wafer_type');
            }
            $this->loadModel('Users');
            $this->loadModel('BusinessUnits');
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
            $order->department =  (isset($dp_id)) ? $dp_id : 0;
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
            $ordertotal = (isset($departmentDetail['last_order_count'])) ? $departmentDetail['last_order_count'] : 0;
            $last_count =  str_pad($ordertotal + 1, 3, '0', STR_PAD_LEFT);
            $requestId = $departmentDetail['successor_flag']. '-' . $last_count;
            
            if(isset($dp_id))
            {
                   $department = $this->Departments->get($dp_id, [
                        'contain' => []
                    ]);
                   $department = $this->Departments->patchEntity($department, $this->request->getData());
                   $department->last_order_count  = $last_count;
                   $this->Departments->save($department);
            }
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
                /*if(!empty($current_user['approver_manager']))
                {
                     $order->status = "pending_manager_approvel";
                }
                else
                {
                     $order->status = "pending_wafer_service_approvel";
                }*/
                $order->status = "pending_wafer_service_approval";
            }
            $order->user_session_id = $created_by;
            $last_order = $this->Orders->save($order);
            if (!empty($last_order->id)) {
                $this->loadModel('OrderLotDetails');
                $this->loadModel('WaferDetails');
                $this->loadModel('OrderDetails');
                $orderid = $last_order->id;
                $lot_count = count($this->request->getData('wafer1'));
                if ($lot_count > 0) {
                    for ($i = 1; $i <= $lot_count; $i++) {

                        $order_lot_detail = $this->OrderLotDetails->newEntity();
                        $order_lot_detail_add = $this->OrderLotDetails->patchEntity($order_lot_detail, $this->request->getData());
                        $order_lot_detail_add->order_id = $orderid;
                        $order_lot_detail_add->lot_id = "Lot-" . $i;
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
                                $order_detail_add->recipe_id = $recipe_id[$recipe_start];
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
                    $this->orderProcessingCompleteDate($last_order->id);
                    $this->updateWaferProcessingCost($last_order->id);
                }
                /**** GET EMAILS LIST FOR ORDER CONVERSATIONS ****/
                if ($last_order->status == 'pending_wafer_service_approval') {
                    $site_url = Configure::read('site_url');
                    $this->loadModel('Users');
                    $this->loadModel('Notifications');
                    $userdetails = $this->Users->get($userid);
                    $confirm_url = Router::url(['controller' => 'orders', 'action' => 'view'], TRUE) . '/' . $last_order->id;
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
                    $useremail = $this->Users->find()->select('email')->where(['id !='=> $current_user['id'],'status'=> 0,'business_unit' => $select_buid,'user_role_id IN' => [1,2]])->hydrate(false)->toArray();
                    if(!empty($useremail))
                    {
                        $useremail = array_column($useremail, 'email');
                    }         
                    $mails = array();
                    if (!empty($useremail)) {
                         foreach ($useremail as $arrs) {
                             if (filter_var($arrs, FILTER_VALIDATE_EMAIL)) {
                                 $mails[] = $arrs;
                             }
                         }
                        $this->printOrder($last_order->id);
                        $filePath = WWW_ROOT . "img/uploads/print_order/order" . $last_order->id . ".pdf";
                        if(file_exists($filePath)){
                            $attachement = $filePath;
                        }else{
                            $attachement = "";
                        }
                         $this->newOrderEmail($last_order->id, $mails,$attachement);
                    }
                  
                    /*                     * * Notification Added ** */
                    $notifications = $this->Notifications->newEntity();
                    $notifications_add = $this->Notifications->patchEntity($notifications, $this->request->getData());
                    $notifications_add->action = "new_order";
                    $notifications_add->order_id = $last_order->id;
                    $notifications_add->created_by = $userid;
                    $this->Notifications->save($notifications_add);
                    /*                     * * Notification Added ** */
                }
                /***** GET EMAILS LIST FOR ORDER CONVERSATIONS *****/
            $this->Flash->success(__('The order has been saved.'));
            return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The order could not be saved. Please, try again.'));
        }
        $this->loadModel('ProcessType');
        $this->loadModel('ProcessParameters');
        $this->loadModel('RecipeParameters');
        $processTypes = $this->ProcessType->find('all')->contain(['ProcessParameters', 'ProcessParameters.ProcessParameterValues'])->where(['status' => 0,'organization' => $current_user['business_unit']])->order(['process_type'])->hydrate(false)->toArray();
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
        $users = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                        return $row['first_name'] . ' ' . $row['last_name'];
                    }])->where(['business_unit' => $current_user['business_unit'], 'status' => 0,'user_role_id' => 2])->hydrate(false)->toArray();

        $stakeholders = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                        return $row['first_name'] . ' ' . $row['last_name'];
                    }])->where(['id !=' => $current_user['id'], 'status' => 0,'business_unit' => $current_user['business_unit']])->hydrate(false)->toArray();

        $orderfor = $this->userOrderFor();
        $confidential = Configure::read('confidential_level');
        $this->set(compact('confidential','orderfor','order', 'users', 'processTypes', 'recipeOptionList', 'stakeholders'));
        $this->set('_serialize', ['order']);
    }

    public function newOrderEmail($orderid, $appemail,$attachement) {
        $orderdata = $this->Orders->get($orderid);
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
        $site_url = Configure::read('site_url');
        $confirm_url = Router::url(['controller' => 'orders', 'action' => 'view'], TRUE) . '/' . $orderid;
        $approve_link = Router::url(['controller' => 'orders', 'action' => 'orderApprove'], TRUE) . '/' . $orderid;
        $deny_link = Router::url(['controller' => 'orders', 'action' => 'orderDeny'], TRUE) . '/' . $orderid;
        $template_title = 'Global Wafer Service Order ' . $requestid . ' Requesting Approval';
        $template_message = Configure::read('new_order.description');
        $template = 'new_order';
        $to = $appemail;
        $variables = array('approve_link' => $approve_link, 'deny_link' => $deny_link, 'buname' => $buname, 'departname' => $departname, 'orderdata' => $orderdata, 'userdata' => $user, 'confirm_url' => $confirm_url, 'site_url' => $site_url, 'template_title' => $template_title, 'template_msg' => $template_message);
        $return = $this->Custom->sendEmail($template, $to, $variables, $template_title,$attachement,$orderid);
    }
    
    public function orderApprove($id) {
        
        $this->loadModel('Users');
        $current_user = $this->Auth->user();
        if(!isset($current_user['id']))
        {
                $this->Flash->success(__(Configure::read('email.loggedin')));
                return $this->redirect(array('controller' => 'users', 'action' => 'login')); 
        }
        $orderdata = $this->Orders->get($id);
        $requestid = ($orderdata->request_id) ? $orderdata->request_id : "";
        $user = ($orderdata->created_by) ? $orderdata->created_by : "";
        if(!empty($user))
        {
            $userdata = $this->Users->get($user);
            if($orderdata->status != 'pending_wafer_service_approval')
            {
                $this->Flash->success(__(Configure::read('email.token_empty')));
                return $this->redirect(array('controller' => 'users', 'action' => 'login')); 
            }
        }
        $this->viewBuilder()->setLayout('confirm_email');
        $site_url = Configure::read('site_url');
        $login_link =  Router::url(['controller' => 'users', 'action' => 'login'], TRUE);   
        $current_user = $this->Auth->user();
        $userid = $current_user['id'];
            $emails = "";
            if (!empty($user)) {
                $userdata = $this->Users->get($user);
                $emails = $userdata->email;
            }
            $subject = 'Global Wafer Service Order ' . $orderdata->request_id . ' is Approved';
            $updatedData = array('status' => 'generating_quotation');
            $orders = $this->Orders->patchEntity($orderdata, $updatedData);
            if (!empty($emails)) {
                //$deny_note = $this->request->data['deny_note'];
                $template = 'confirm_order';
                $to = $emails;
                $variables = array('login_link' => $login_link , 'site_url' => $site_url,'request_id' => $requestid);
                $return = $this->Custom->sendEmail($template, $to, $variables, $subject);
                if ($this->Orders->save($orders)) {
                       $this->sendEmailOrdersRelated($id,'generating_quotation');
                }
                $this->Flash->success(__(Configure::read('email.approve_order_success_msg')));  
                return $this->redirect(array('controller' => 'users', 'action' => 'login'));
            }
    }

    public function orderDeny($id) {

        $orderdata = $this->Orders->get($id);
        $this->loadModel('Users');
        $user = ($orderdata->created_by) ? $orderdata->created_by : "";
        if(!empty($user))
        {
            $userdata = $this->Users->get($user);
            if($orderdata->status != 'pending_wafer_service_approval')
            {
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
            $orders = $this->Orders->patchEntity($orderdata, $this->request->data());
            $orders->status = 'draft_order';
            $orders->note = $this->request->data['deny_note'];
            if ($this->Orders->save($orders)) {
                if (!empty($emails)) {
                    $deny_note = $this->request->data['deny_note'];
                    $template = 'deny_order';
                    $to = $emails;
                    $variables = array('deny_note' => $deny_note, 'site_url' => $site_url);
                    $return = $this->Custom->sendEmail($template, $to, $variables, $subject);
                    if($return == 1){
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
    
    public function checkMaxCountDepart($id,$lastcount,$flag,$last_request)
    {
        $this->loadModel('Departments');
        $conn = ConnectionManager::get('default');
        $sql_postpone = "SELECT MAX( SUBSTRING( request_id , -3, 3 ) ) AS countvalue FROM  `orders` WHERE  `request_id` LIKE '%".$flag."%' AND `request_id` != '$last_request'";
        $stmt = $conn->execute($sql_postpone);
        $departmentcount = $stmt->fetchAll('assoc');
        $newcount = ($departmentcount[0]['countvalue']) ? $departmentcount[0]['countvalue'] : 0;
        if(!empty($id))
        {
               $department = $this->Departments->get($id, [
                    'contain' => []
                ]);
               $department = $this->Departments->patchEntity($department, $this->request->getData());
               $department->last_order_count  = $newcount;
               $department = $this->Departments->save($department);
        }
        return true;
    }
    
    public function getDepartment($id)
    {
        $this->loadModel('Departments');
        $departmentDetail = $this->Departments->find()->where(['id' => $id])->hydrate(false)->first();
        return $departmentDetail;
    }
                     
    /**
     * Edit method
     *
     * @param string|null $id Order id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null) {
        $order = $this->Orders->get($id, [
            'contain' => ['WaferTypesLeft']
        ]);
        $current_user = $this->Auth->user();
        if (($current_user['user_role_id'] == 3) && ($order->created_by != $current_user['id'])) {
            $this->redirect(['controller' => 'dashboard', 'action' => 'index']);
        }
        $actualorder = 0;
        $this->loadModel('Recipes');
        $this->loadModel('Tools');
        $this->loadModel('Users');
        $userid = $this->Auth->user('id');
        $prev_document = $order->document;
        $created_for_user = $order->created_by;
        $created_for_whom = $order->user_session_id;
        $last_request = $order->request_id;
        $olddept = '';
        if(!empty($order->department) && isset($order->department))
        {
             $olddept =  $this->getDepartment($order->department);
        }
        if ($this->request->is(['patch', 'post', 'put'])) {
            
            $order = $this->Orders->patchEntity($order, $this->request->getData());
            $created_for = (isset($this->request->data['user_session_id'])) ? $this->request->data['user_session_id'] : "";
            if(!empty($created_for) && ($created_for != $created_for_user))
            {
                $order->created_by = $created_for;
                $order->user_session_id = $userid;
                $request_status  = Configure::read('change_request_status');
                $userdata = $this->Users->get($created_for);
                if(!empty($userdata->department))
                {
                         $departmentDetail = $this->getDepartment($userdata->department);
                         if(!empty($departmentDetail['id']))
                         {
                              $order->department = $departmentDetail['id']; 
                              if(in_array($order->status,$request_status))
                              {
                                  $ordertotal = (isset($departmentDetail['last_order_count'])) ? $departmentDetail['last_order_count'] : 0;
                                  $last_count =  str_pad($ordertotal + 1, 3, '0', STR_PAD_LEFT);
                                  $requestId = $departmentDetail['successor_flag']. '-' . $last_count;
                                   $department = $this->Departments->get($departmentDetail['id'], [
                                        'contain' => []
                                    ]);
                                   $department = $this->Departments->patchEntity($department, $this->request->getData());
                                   $department->last_order_count  = $last_count;
                                   $department = $this->Departments->save($department);
                                  $order->request_id = $requestId;
                                  if(!empty($olddept) && !empty($olddept['successor_flag']))
                                  {   
                                      $count = $this->checkMaxCountDepart($olddept['id'],$olddept['last_order_count'],$olddept['successor_flag'],$last_request);
                                  }
                              }
                         }
                }
            }
            else
            {
                $order->created_by = $created_for_user;
                $order->user_session_id = $created_for_whom; 
            }
            //echo "fdfdfdfd"; die;
            /*             * **   Document Upload   *** */
            if($current_user['user_role_id'] != 3){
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
            /*             * **   Document Upload   *** */

            if (!empty($this->request->getData('stakeholder_users'))) {
                $stakeusers = json_encode($this->request->getData('stakeholder_users'));
                $order->stakeholder_users = $stakeusers;
            }
            $order->modified_by = $userid;

            $lot_counts = count($this->request->getData('wafer1'));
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
            if (!empty($this->request->getData('wafer_type'))) {
                $order->wafer_type = $this->request->getData('wafer_type');
            }
            if ($this->request->getData('wafer_provided_by') == 0) {
                $order->wafer_type = '';
            }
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


                    /*                     * * Notification Added ** */
                    $notifications = $this->Notifications->newEntity();
                    $notifications_add = $this->Notifications->patchEntity($notifications, $this->request->getData());
                    $notifications_add->action = "order_update";
                    $notifications_add->order_id = $id;
                    $notifications_add->created_by = $userid;
                    $this->Notifications->save($notifications_add);
                    /*                     * * Notification Added ** */

                    //pr($order_update); 
                    $orderid = $id;
                    $lot_count = count($order_update['wafer1']);

                    if ($lot_count > 0) {
                        for ($i = 1; $i <= $lot_count; $i++) {

                            $order_lot_detail = $this->OrderLotDetails->newEntity();
                            $order_lot_detail_add = $this->OrderLotDetails->patchEntity($order_lot_detail, $this->request->getData());
                            $order_lot_detail_add->order_id = $orderid;
                            $order_lot_detail_add->lot_id = "Lot-" . $i;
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
                                    $order_detail_add->recipe_id = $recipe_id[$recipe_start];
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
                        
                     /**** GET EMAILS LIST FOR ORDER CONVERSATIONS ****/
                if ($actualorder == 1) {
                    $site_url = Configure::read('site_url');
                    $this->loadModel('Users');
                    $this->loadModel('Notifications');
                    $userdetails = $this->Users->get($userid);
                    $confirm_url = Router::url(['controller' => 'orders', 'action' => 'view'], TRUE) . '/' . $id;

                $select_buid = ($current_user['business_unit']) ? $current_user['business_unit'] : 1;
                $useremail = $this->Users->find()->select('email')->where(['id !='=>$current_user['id'],'status'=>0,'business_unit' => $select_buid,'user_role_id IN' => [1,2]])->hydrate(false)->toArray();
                if(!empty($useremail))
                {
                    $useremail = array_column($useremail, 'email');
                }         
                $mails = array();
                if (!empty($useremail)) {
                     foreach ($useremail as $arrs) {
                         if (filter_var($arrs, FILTER_VALIDATE_EMAIL)) {
                             $mails[] = $arrs;
                         }
                     }
                     $this->printOrder($id);
                      $filePath = WWW_ROOT . "img/uploads/print_order/order" . $id . ".pdf";
                    if(file_exists($filePath)){
                        $attachement = $filePath;
                    }else{
                        $attachement = "";
                    }
                     $this->newOrderEmail($id, $mails,$attachement);
                }
                  
                    /*                     * * Notification Added ** */
                    $notifications = $this->Notifications->newEntity();
                    $notifications_add = $this->Notifications->patchEntity($notifications, $this->request->getData());
                    $notifications_add->action = "new_order";
                    $notifications_add->order_id = $id;
                    $notifications_add->created_by = $userid;
                    $this->Notifications->save($notifications_add);
                    /*                     * * Notification Added ** */
                }
                /***** GET EMAILS LIST FOR ORDER CONVERSATIONS *****/
                        $this->Flash->success(__('The order has been saved.'));
                        return $this->redirect(['action' => 'index']);
                    }
                }
            }
            $this->Flash->error(__('The order could not be saved. Please, try again.'));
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
        $order_details = $this->OrderDetails->find('all', ['contain' => ['RecipesLeft']])->where(['order_id' => $id, 'dependent_id' => 0])->order(['OrderDetails.id'])->hydrate(false)->toArray();

        $splitByOrder = $this->getSplitOrderWise($id);
        $splitByLot = $this->getSplitLotWise($id);
//        pr($splitByOrder);
//        pr($splitByLot); exit;
        $recipe_list = $this->OrderDetails->find('list', ['keyField' => 'RecipesLeft.id', 'valueField' => 'RecipesLeft.recipe_name'])->select(['RecipesLeft.id', 'RecipesLeft.recipe_name'])->contain(['RecipesLeft'])->where(['order_id' => $id])->order(['OrderDetails.id'])->hydrate(false)->toArray();
        if (is_array($recipe_list)) {
            $recipe_list = array_unique($recipe_list);
        }

        $this->loadModel('Users');
        $this->loadModel('ProcessType');
        $this->loadModel('ProcessParameters');
        $this->loadModel('RecipeParameters');


        $processTypes = $this->ProcessType->find('all')->contain(['ProcessParameters', 'ProcessParameters.ProcessParameterValues'])->where(['status' => 0,'organization' => $current_user['business_unit']])->order(['process_type'])->hydrate(false)->toArray();
        //pr($processTypes); die;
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
                    }])->where(['business_unit' => $current_user['business_unit'],'status' => 0,'user_role_id' => 2])->hydrate(false)->toArray();

        $stakeholders = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                        return $row['first_name'] . ' ' . $row['last_name'];
                    }])->where(['id !=' => $current_user['id'], 'status' => 0,'business_unit' => $current_user['business_unit']])->hydrate(false)->toArray();
       
        $orderfor = $this->userOrderFor();
        if (!empty($order->stakeholder_users)) {
            $stake_users = json_decode($order->stakeholder_users);
        } else {
            $stake_users = "";
        }
        $confidential = Configure::read('confidential_level');
        $site_url = Configure::read('site_url');
        $this->set(compact('confidential','orderfor','site_url','splitByOrder', 'splitByLot', 'recipe_list', 'order', 'stake_users', 'stakeholders', 'users', 'lot_count', 'wafer_details', 'order_details', 'processTypes', 'recipeOptionList'));
        $this->set('_serialize', ['order']);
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
                if ($recipe_list[0]['order']['wafer_type']) {
                    $order = $this->Orders->get($id, ['contain' => ['WaferTypes']]);
                    $waferCost = $order->wafer_count * $order->wafer_type->cost;
                }
                $order = $this->Orders->get($id);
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
                if(!empty($order->desired_date)) {
                    $desired_date = date_format($order->desired_date,"Y-m-d");
                    if(($completedDate > $desired_date) && !empty($desired_date) && !empty($completedDate))
                    {
                         $order->expidite_flag = 1; 
                    }
                    else
                    {
                        $order->expidite_flag = 0;  
                    }
                }
                $order->processing_complete_date = $completedDate;
                $this->Orders->save($order);
            }
        } catch (Exception $e) {
            
        }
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

    /**
     * Edit method
     *
     * @param string|null $id Order id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function reorder($id = null) {
        $order = $this->Orders->get($id, [
            'contain' => ['WaferTypesLeft']
        ]);
        $current_user = $this->Auth->user();
        if (($current_user['user_role_id'] == 3) && ($order->created_by != $current_user['id'])) {
            $this->redirect(['controller' => 'dashboard', 'action' => 'index']);
        }
        $this->loadModel('Recipes');
        $this->loadModel('Tools');
        $orders = $this->Orders->newEntity();
        $userid = $this->Auth->user('id');
        $created_by = $this->Auth->user('id');
        $prev_document = $order->document;
        /*         * **  RE-ORDER **** */
        if ($this->request->is(['post'])) {
            $created_for = (isset($this->request->data['user_session_id'])) ? $this->request->data['user_session_id'] : "";
            if(!empty($created_for) && ($created_for != $userid))
            {
                $userid = $created_for;
            }
            $fileUploaded = 0;
            $document_file = $this->request->data['file'];
            $docname = $document_file['name'];
            $allowed = array('png','jpg', 'jpeg');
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
            } else {
                $this->request->data['document'] = $prev_document;
            }


            /*             * ***** Upload File ******** */


            $order = $this->Orders->patchEntity($orders, $this->request->getData());
            $order->created_by = $userid;
  
            $this->loadModel('Users');
            $this->loadModel('BusinessUnits');
            $this->loadModel('Departments');
            $this->loadModel('ShippingCharges');
            $userDetail = $this->Users->find()->where(['id' => $userid])->hydrate(false)->first();
            $bu_id = $userDetail['business_unit'];
            $businessDetail = $this->BusinessUnits->find()->where(['id' => $bu_id])->hydrate(false)->first();
            $bu_abbr = $businessDetail['abbreviated_name'];
            $dp_id = $userDetail['department'];
            $departmentDetail = $this->Departments->find()->where(['id' => $dp_id])->hydrate(false)->first();
            $dp_abbr = $departmentDetail['abbreviated_name'];
            $order_total = $this->Orders->find()->hydrate(false)->toArray();
            
            $ordertotal = (isset($departmentDetail['last_order_count'])) ? $departmentDetail['last_order_count'] : 0;
            $last_count =  str_pad($ordertotal + 1, 3, '0', STR_PAD_LEFT);
            $requestId = $departmentDetail['successor_flag']. '-' . $last_count;
           
            if(isset($dp_id))
            {
                   $department = $this->Departments->get($dp_id, [
                        'contain' => []
                    ]);
                   $department = $this->Departments->patchEntity($department, $this->request->getData());
                   $department->last_order_count  = $last_count;
                   $this->Departments->save($department);
            }
            $order->department =  (isset($dp_id)) ? $dp_id : 0;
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
            $order->user_session_id = $created_by;
            $last_order = $this->Orders->save($order);
            if (!empty($last_order->id)) {
                $this->loadModel('OrderLotDetails');
                $this->loadModel('WaferDetails');
                $this->loadModel('OrderDetails');
                $orderid = $last_order->id;
                $lot_count = count($this->request->getData('wafer1'));
                if ($lot_count > 0) {
                    for ($i = 1; $i <= $lot_count; $i++) {

                        $order_lot_detail = $this->OrderLotDetails->newEntity();
                        $order_lot_detail_add = $this->OrderLotDetails->patchEntity($order_lot_detail, $this->request->getData());
                        $order_lot_detail_add->order_id = $orderid;
                        $order_lot_detail_add->lot_id = "Lot-" . $i;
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
                                $order_detail_add->recipe_id = $recipe_id[$recipe_start];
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
                    $this->orderProcessingCompleteDate($last_order->id);
                    $this->updateWaferProcessingCost($last_order->id);
                }
                 /**** GET EMAILS LIST FOR ORDER CONVERSATIONS ****/
                if ($last_order->status == 'pending_wafer_service_approval') {
                    $site_url = Configure::read('site_url');
                    $this->loadModel('Users');
                    $this->loadModel('Notifications');
                    $userdetails = $this->Users->get($userid);
                    $confirm_url = Router::url(['controller' => 'orders', 'action' => 'view'], TRUE) . '/' . $last_order->id;
                    $select_buid = ($current_user['business_unit']) ? $current_user['business_unit'] : 1;
                    $useremail = $this->Users->find()->select('email')->where(['id !='=> $current_user['id'],'status'=> 0,'business_unit' => $select_buid,'user_role_id IN' => [1,2]])->hydrate(false)->toArray();
                    if(!empty($useremail))
                    {
                        $useremail = array_column($useremail, 'email');
                    }         
                    $mails = array();
                    if (!empty($useremail)) {
                         foreach ($useremail as $arrs) {
                             if (filter_var($arrs, FILTER_VALIDATE_EMAIL)) {
                                 $mails[] = $arrs;
                             }
                         }
                        $this->printOrder($last_order->id);
                        $filePath = WWW_ROOT . "img/uploads/print_order/order" . $last_order->id . ".pdf";
                        if(file_exists($filePath)){
                            $attachement = $filePath;
                        }else{
                            $attachement = "";
                        }
                         $this->newOrderEmail($last_order->id, $mails,$attachement);
                    }
                  
                    /*                     * * Notification Added ** */
                    $notifications = $this->Notifications->newEntity();
                    $notifications_add = $this->Notifications->patchEntity($notifications, $this->request->getData());
                    $notifications_add->action = "new_order";
                    $notifications_add->order_id = $last_order->id;
                    $notifications_add->created_by = $userid;
                    $this->Notifications->save($notifications_add);
                    /*                     * * Notification Added ** */
                }
                /***** GET EMAILS LIST FOR ORDER CONVERSATIONS *****/
            $this->Flash->success(__('The order has been reordered.'));
            return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The order could not be reorder. Please, try again.'));
        }
        /*         * *  REORDER ** */
        $this->loadModel('Users');
        $users = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                        return $row['first_name'] . ' ' . $row['last_name'];
                    }])->where(['business_unit' => $current_user['business_unit'],'status' => 0])->hydrate(false)->toArray();

        $this->loadModel('OrderLotDetails');
        $order_lots = $this->OrderLotDetails->find()->where(['order_id' => $id])->hydrate(false)->toArray();
        $lot_count = $order_lots;

        $this->loadModel('WaferDetails');
        $wafer_details = $this->WaferDetails->find()->where(['order_id' => $id])->hydrate(false)->toArray();


        $this->loadModel('OrderDetails');
        $order_details = $this->OrderDetails->find('all', ['contain' => ['RecipesLeft']])->where(['order_id' => $id, 'dependent_id' => 0])->hydrate(false)->toArray();

//$order_details = $this->OrderDetails->find()->select(['recipe_id', 'recipe_name' => "CONCAT(Recipes.recipe_name, ' - ' ,GROUP_CONCAT(`parameter_value` SEPARATOR ','))"])->contain(['Recipes', 'ProcessParameterValues'])->where(['OrderDetails.order_id' => $id])->hydrate(false)->toArray();
        $this->loadModel('Users');
        $this->loadModel('ProcessType');
        $this->loadModel('ProcessParameters');
        $this->loadModel('RecipeParameters');


        $processTypes = $this->ProcessType->find('all')->contain(['ProcessParameters', 'ProcessParameters.ProcessParameterValues'])->where(['status' => 0,'organization' => $current_user['business_unit']])->order(['process_type'])->hydrate(false)->toArray();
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
                    }])->where(['business_unit' => $current_user['business_unit'],'status' => 0,'user_role_id' => 2])->hydrate(false)->toArray();

        $stakeholders = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                        return $row['first_name'] . ' ' . $row['last_name'];
                    }])->where(['id !=' => $current_user['id'], 'status' => 0,'business_unit' => $current_user['business_unit']])->hydrate(false)->toArray();
         $orderfor = $this->userOrderFor();
        if (!empty($order->stakeholder_users)) {
            $stake_users = json_decode($order->stakeholder_users);
        } else {
            $stake_users = "";
        }
        $confidential = Configure::read('confidential_level');
        $site_url = Configure::read('site_url');
        $this->set(compact('confidential','orderfor','site_url','order', 'orders', 'stake_users', 'stakeholders', 'users', 'lot_count', 'wafer_details', 'order_details', 'processTypes', 'recipeOptionList'));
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

    /*     * *** Download order related document based on userid **** */

    public function download() {
        $filename = $_GET['document'];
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

    public function recipeTypeFilterFeol($recipeArray) {
        if (!empty($recipeArray)) {
            $this->loadModel('Recipes');
            $result = $this->Recipes->find()->select(['id'])->where(["id IN" => $recipeArray, 'recipe_type' => 1])->hydrate(false)->toArray();
            if (!empty($result)) {
                return true;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    
    public function recipeTypeFilterBeol($recipeArray) {
        if (!empty($recipeArray)) {
            $this->loadModel('Recipes');
            $result = $this->Recipes->find()->select(['id'])->where(["id IN" => $recipeArray, 'recipe_type' => 0])->hydrate(false)->toArray();
            if (!empty($result)) {
                return true;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }

    public function ajaxRecipeTypeFilter() {
        $data = array('feol' => 0,'beol' => 0);
        if(!empty($this->request->data('recipeArray')))
        {
            $before = $this->recipeTypeFilterFeol($this->request->data('recipeArray'));
            if(!empty($before)) {  $data['feol'] = 1;  }
        }
        if(!empty($this->request->data('recipeArray1')))
        {
            $after = $this->recipeTypeFilterBeol($this->request->data('recipeArray1'));
            if(!empty($after)) {  $data['beol'] = 1;  }
        }
        echo json_encode($data);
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
        /*         ** Notification Read ** */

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
        /*** Notification Read ***/
    }

    public function notificationsCount() {
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $site_url = Configure::read('site_url');
        $user = $this->request->session()->read('Auth.User');
        $userlogin = $this->request->session()->read('Auth.User');
        $userid = $userlogin['id'];
        $userroleid = $userlogin['user_role_id'];
        $notification = TableRegistry::get('Notifications');
        $notification_read = TableRegistry::get('NotificationReadStatus');
        $notification_read = $notification_read->find()->select(['notification_id'])->where(['read_by ' => $userid]);
        // pr($notification_read); die;
        $options = array();
        $options['Notifications.created_by !='] = $userid;
        $options['Users.business_unit'] = $userlogin['business_unit'];
        $options['Notifications.id NOT IN'] = $notification_read;
        //$options['NotificationReadStatus.read_by !='] = $userid;

        if ($userroleid == 3) {
            $options['Orders.created_by'] = $userid;
        }
        $options['Notifications.id NOT IN'] = $notification_read;
        $notifications = $notification->find('all', ['limit' => 10])->contain(['Users', 'NotificationReadStatus', 'Orders'])->where(array('AND' => $options))->order(['Notifications.id' => 'desc'])->hydrate(false)->toArray();
        if (count($notifications) == 0) {
            $othroptions = array();
            $othroptions['Notifications.created_by !='] = $userid;
            $othroptions['Users.business_unit'] = $userlogin['business_unit'];
            $notifications = $notification->find('all', ['limit' => 10])->contain(['Users', 'Orders'])->where(array('AND' => $othroptions))->order(['Notifications.id' => 'desc'])->hydrate(false)->toArray();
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
                } else {
                    $msg = " " . $this->Custom->modify($notification['action']) . " By ";
                }
                $html .= '<li><div class="dropdown-messages-box"><div class="media-body">
            <small class="pull-right order_notification" data-order="' . $notification['order_id'] . '" data-notify="' . $notification['id'] .
                        '" data-user="' . $user['id'] . '"><a href="' . $site_url . '/admin/orders/view/' . $notification['order_id'] . '">View Order</a></small>
            <strong>#Order-' . $notification['order']['request_id'] . '</strong> ' . $msg . '<strong>' . $notification['user']['first_name'] . '</strong>.<br>
            <small class="text-muted">' . $notification['created_on'] . '</small></div></div></li><li class="divider"></li>';
            }
        }
        echo $html;
        die;
    }

    public function notificationsTotalCount() {
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $site_url = Configure::read('site_url');
        $user = $this->request->session()->read('Auth.User');
        $userlogin = $this->request->session()->read('Auth.User');
        $userid = $userlogin['id'];
        $userroleid = $userlogin['user_role_id'];
        $notification = TableRegistry::get('Notifications');
        $notification_read = TableRegistry::get('NotificationReadStatus');
        $notification_read = $notification_read->find()->select(['notification_id'])->where(['read_by ' => $userid]);
        // pr($notification_read); die;
        $options = array();
        $options['Notifications.created_by !='] = $userid;
        $options['Users.business_unit'] = $userlogin['business_unit'];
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
    
    public function waitingTimeByStatus($orderid)
    {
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
        $record_exist =  $this->WaitingTime->find()->where(['order_id' => $orderid])->count();
        if($record_exist > 0)
        {
            $this->WaitingTime->deleteAll(['order_id' => $orderid]);
        }
        foreach($average_status as $status)
        {
            $notification = $this->Notifications->find()->where(['comments' => $status, 'order_id' => $orderid])->first();
            if(!empty($notification->id))
            {
                $notificationid = $this->Notifications->find()->where(['id >'=>$notification->id, 'order_id' => $orderid])->first();
                if(!empty($notificationid->id))
                {
                    $to_time = strtotime($notification->created_on);
                    $from_time = strtotime($notificationid->created_on);
                    $spendtime = round(abs($to_time - $from_time) / 60,2);
                }
                else
                {
                    $spendtime = 0;
                }
            }
            else
            {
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
    public function totalWaitingTime()
    {
        $users = $this->request->session()->read('Auth.User');
        $this->loadModel('WaitingTime');
        $buid = ($users['business_unit']) ? $users['business_unit'] : 1;
        $options = array(
            'conditions' => array('WaitingTime.business_unit_id' => $buid),
            'group' => 'WaitingTime.status'
        );
        $totalTime = 0;
        $average_time = $this->WaitingTime->find('all', $options)->select(['status' => 'WaitingTime.status','average'=>'SUM(WaitingTime.time)/COUNT(WaitingTime.time)'])->toArray();
        if($average_time != "")
        {
            foreach($average_time as $time)
            {
                $totalTime += $time->average;
            }
            $totalTime = round($totalTime);
        }
        return $totalTime;
    }
    
    
    public function testUploadCsv() {
        $this->loadModel('Tools');
        $this->loadModel('Recipes');
        $this->loadModel('ProcessParameterValues');
//        $file_path = ROOT . "/csv/Non-DielectricFilms.csv"; $process_type_id = 16; 
//                $file_path = ROOT . "/csv/DielectricFilms.csv"; $process_type_id = 3; 
//              $file_path = ROOT . "/csv/Anneal.csv"; $process_type_id = 2; //Minutes 1
//              $file_path = ROOT . "/csv/Measurment.csv"; $process_type_id = 6;
//                $file_path = ROOT . "/csv/ReactiveIonEtch.csv"; $process_type_id = 11;
//              $file_path = ROOT . "/csv/Lithography.csv"; $process_type_id = 5;
//              $file_path = ROOT . "/csv/IonImplantation.csv"; $process_type_id = 4;
//              $file_path = ROOT . "/csv/WetChemicalProcessing.csv"; $process_type_id = 12;
//              $file_path = ROOT . "/csv/ChemicalMechanicalProcessing.csv"; $process_type_id = 1;
                $file_path = ROOT . "/csv/Metallization.csv"; $process_type_id = 13;
//        $file_path = ROOT . "/csv/MetallizationEdit.csv"; $process_type_id = 13;

        if (file_exists($file_path)) {
            $row = 1;
            $rowdata = 0;
            if (($handle = fopen($file_path, "r")) !== FALSE) {
                while (($row = fgetcsv($handle, 1000, ",")) !== FALSE) {

                    if ($rowdata == 0) {
                        $rowdata++;
                        continue;
                    }
//                            $num = count($data);
//                            echo "<p> $num fields in line $row: <br /></p>\n906";
                    $row++;

                    $dbFileds['pd_id'] = trim($row[0]);
                    $dbFileds['recipe_name'] = trim($row[1]);
                    $dbFileds['routeid'] = trim($row[2]) ? trim($row[2]) : 0;
                    $dbFileds['recipeid'] = trim($row[3]);
                    $dbFileds['description'] = trim($row[6]);
                    $dbFileds['business_unit_id'] = 1;
                    $dbFileds['department_id'] = 15;
                    $dbFileds['recipe_type'] = 0;
                    $dbFileds['recipe_depd_id'] = 0;
                    $dbFileds['created_by'] = 3;
                    $recipeExist = $this->Recipes->find()->where(['pd_id'=>$dbFileds['pd_id'],'routeid'=>$dbFileds['routeid']])->first();
                    if ($recipeExist) {
//                        if ($rowdata > 0) {
//                            $toolsdata = $this->Tools->find()->where(['hex_id' => $row[4]])->first();
//                            if (isset($toolsdata->id)) {
//                                $dbFileds['tool_id'] = $toolsdata->id; // get
//                            } else {
//                                $dbFileds['tool_id'] = 0;
//                            }
//                        }
//                        $Recipes = $this->Recipes->newEntity();
//                        $Recipes = $this->Recipes->patchEntity($Recipes, $dbFileds);
//                        $Recipes = $this->Recipes->save($Recipes);
                        $recipe_id = $recipeExist->id; //exit;
//                         pr($dbFileds);
                        if ($recipe_id) {
                            
                            if ($process_type_id == 13) {
                                if ($parameter_value = trim($row[7])) { 
                                    $this->updateSingleLevelParameterValue(39, $parameter_value, $recipe_id, $process_type_id);
                                }

                                if ($parameter_value = trim($row[8])) {
                                    $this->updateSingleLevelParameterValue(40, $parameter_value, $recipe_id, $process_type_id);
                                }

                                if ($parameter_value = trim($row[9])) {
                                   $this->updateThicknessParameterValue(41, $parameter_value, $recipe_id, $process_type_id);
                                }

                                if ($parameter_value = $row[10]) {
                                    $this->updateSingleLevelParameterValue(42, $parameter_value, $recipe_id, $process_type_id);
                                }
                                
                                if ($parameter_value = trim($row[11])) {
                                   $this->updateThicknessParameterValue(43, $parameter_value, $recipe_id, $process_type_id);
                                }
                                
                                if ($parameter_value = $row[12]) {
                                    $this->updateSingleLevelParameterValue(44, $parameter_value, $recipe_id, $process_type_id);
                                }
                                
                                if ($parameter_value = $row[13]) {
                                    $this->updateThicknessParameterValue(61, $parameter_value, $recipe_id, $process_type_id);
                                }
                                
                                if ($parameter_value = $row[14]) {
                                    $this->updateThicknessParameterValue(45, $parameter_value, $recipe_id, $process_type_id);
                                }
                                
                                $paramIDValue[39] = trim($row[7]);
                                $paramIDValue[40] = trim($row[8]);
                                $paramIDValue[41] = trim($row[9]) ? trim($row[7]) . 'Å' : '';
                                $paramIDValue[42] = trim($row[10]);
                                $paramIDValue[43] = trim($row[11]) ? trim($row[7]) . 'Å' : '';
                                $paramIDValue[44] = trim($row[12]);
                                $paramIDValue[61] = trim($row[13]) ? trim($row[13]) . 'Å' : '';
                                $paramIDValue[45] = trim($row[14]);
                            }
                            
                            if ($process_type_id == 16) {
                                //'Å','nm','µm'  DielectricFilms
                                if ($parameter_value = trim($row[7])) { // Thickness
                                    $this->updateThicknessParameterValue(55, $parameter_value, $recipe_id, $process_type_id);
                                }

                                if ($parameter_value = trim($row[8])) {
                                    $this->updateSingleLevelParameterValue(56, $parameter_value, $recipe_id, $process_type_id);
                                }

                                if ($parameter_value = trim($row[9])) {
                                    $this->updateUnitParameterValue(57, $parameter_value, $recipe_id, $process_type_id, '°C');
                                }

                                if ($parameter_value = $row[10]) {
                                    $this->updateSingleLevelParameterValue(58, $parameter_value, $recipe_id, $process_type_id);
                                }
                                $paramIDValue[55] = trim($row[7]) ? trim($row[7]) . 'Å' : '';
                                $paramIDValue[56] = trim($row[8]);
                                $paramIDValue[57] = trim($row[9]) ? trim($row[9]) . '°C' : '';
                                $paramIDValue[58] = trim($row[10]);
                            }
                            
                            if ($process_type_id == 3) {
                                //'Å','nm','µm'  DielectricFilms
                                if ($parameter_value = trim($row[7])) { // Thickness
                                    $this->updateThicknessParameterValue(8, $parameter_value, $recipe_id, $process_type_id);
                                }

                                if ($parameter_value = trim($row[8])) {
                                    $this->updateSingleLevelParameterValue(9, $parameter_value, $recipe_id, $process_type_id);
                                }

                                if ($parameter_value = trim($row[9])) {  // Temprature
                                    $this->updateUnitParameterValue(10, $parameter_value, $recipe_id, $process_type_id, '°C');
                                }

                                if ($parameter_value = $row[10]) {
                                    $this->updateSingleLevelParameterValue(11, $parameter_value, $recipe_id, $process_type_id);
                                }
                                $paramIDValue[8] = trim($row[7]) ? trim($row[7]) . 'Å' : '';
                                $paramIDValue[9] = trim($row[8]);
                                $paramIDValue[10] = trim($row[9]) ? trim($row[9]) . '°C' : '';
                                $paramIDValue[11] = trim($row[10]);
                            }

                            if ($process_type_id == 1) {
                                //ChemicalMechanicalProcessing
                                if ($parameter_value = trim($row[7])) {
                                    $this->updateSingleLevelParameterValue(1, $parameter_value, $recipe_id, $process_type_id);
                                }

                                if ($parameter_value = trim($row[8])) {
                                    $this->updateSingleLevelParameterValue(2, $parameter_value, $recipe_id, $process_type_id);
                                }


                                $paramIDValue[1] = trim($row[7]);
                                $paramIDValue[2] = trim($row[8]);
                            }

                            if ($process_type_id == 12) {
                                //WetChemicalProcessing
                                if ($parameter_value = trim($row[7])) {
                                    $this->updateSingleLevelParameterValue(59, $parameter_value, $recipe_id, $process_type_id);
                                }

                                if ($parameter_value = trim($row[8])) {
                                    $this->updateSingleLevelParameterValue(38, $parameter_value, $recipe_id, $process_type_id);
                                }
                                
                                if ($parameter_value = trim($row[9])) {
                                    $this->updateSingleLevelParameterValue(60, $parameter_value, $recipe_id, $process_type_id);
                                }
                                
                                $paramIDValue[59] = trim($row[7]);
                                $paramIDValue[38] = trim($row[8]);
                                $paramIDValue[60] = trim($row[9]);
                            }



                            if ($process_type_id == 4) {
                                // IonImplantation
                                if ($parameter_value = trim($row[7])) {
                                    $this->updateSingleLevelParameterValue(12, $parameter_value, $recipe_id, $process_type_id);
                                }

                                if ($parameter_value = trim($row[8])) {
                                    $this->updateSingleLevelParameterValue(13, $parameter_value, $recipe_id, $process_type_id);
                                }

                                if ($parameter_value = trim($row[9])) {
                                    $this->updateSingleLevelParameterValue(14, $parameter_value, $recipe_id, $process_type_id);
                                }

                                $paramIDValue[12] = trim($row[7]);
                                $paramIDValue[13] = trim($row[8]);
                                $paramIDValue[14] = trim($row[9]);
                            }



                            if ($process_type_id == 5) {

                                //Lithography
                                if ($parameter_value = trim($row[7])) {
                                    $this->updateSingleLevelParameterValue(53, $parameter_value, $recipe_id, $process_type_id);
                                }
                                if ($parameter_value = trim($row[8])) {
                                    $this->updateSingleLevelParameterValue(15, $parameter_value, $recipe_id, $process_type_id);
                                }
                                if ($parameter_value = trim($row[9])) {
                                $this->updateThicknessParameterValue(16, $parameter_value, $recipe_id, $process_type_id);
                                }
                                
                                
                                if ($parameter_value = trim($row[10])) {
                                    $this->updateSingleLevelParameterValue(19, $parameter_value, $recipe_id, $process_type_id);
                                }
                                if ($parameter_value = trim($row[11])) {
                                    $this->updateSingleLevelParameterValue(20, $parameter_value, $recipe_id, $process_type_id);
                                }
                                if ($parameter_value = trim($row[12])) {
                                    $this->updateSingleLevelParameterValue(21, $parameter_value, $recipe_id, $process_type_id);
                                }
                                if ($parameter_value = trim($row[13])) {
                                    $this->updateSingleLevelParameterValue(22, $parameter_value, $recipe_id, $process_type_id);
                                }
                                $paramIDValue[53] = trim($row[7]);
                                $paramIDValue[15] = trim($row[8]);
                                $paramIDValue[16] = trim($row[9]);
                                
                                $paramIDValue[19] = trim($row[10]);
                                $paramIDValue[20] = trim($row[11]);
                                $paramIDValue[21] = trim($row[12]);
                                $paramIDValue[22] = trim($row[13]);
                            }




                            if ($process_type_id == 11) {
                                // ReactiveIonEtch
                                if ($parameter_value = trim($row[7])) {
                                    $this->updateSingleLevelParameterValue(34, $parameter_value, $recipe_id, $process_type_id);
                                }

                                if ($parameter_value = trim($row[8])) {
                                    $this->updateSingleLevelParameterValue(35, $parameter_value, $recipe_id, $process_type_id);
                                }

                                if ($parameter_value = trim($row[9])) {
                                    $this->updateSingleLevelParameterValue(36, $parameter_value, $recipe_id, $process_type_id);
                                }

                                $paramIDValue[34] = trim($row[7]);
                                $paramIDValue[35] = trim($row[8]);
                                $paramIDValue[36] = trim($row[9]);
                            }

                            if ($process_type_id == 6) {

                                //Measurment

                                if ($parameter_value = trim($row[7])) {
                                    $this->updateSingleLevelParameterValue(23, $parameter_value, $recipe_id, $process_type_id);
                                }

                                $paramIDValue[23] = trim($row[7]);
                            }



                            if ($process_type_id == 2) {

                                //Anneal
                                if ($parameter_value = trim($row[7])) {
                                    $this->updateUnitParameterValue(5, $parameter_value, $recipe_id, $process_type_id, 'Minutes');
                                }

                                if ($parameter_value = trim($row[8])) {
                                    $this->updateUnitParameterValue(6, $parameter_value, $recipe_id, $process_type_id, '°C');
                                }

                                if ($parameter_value = trim($row[9])) {
                                    $this->updateSingleLevelParameterValue(7, $parameter_value, $recipe_id, $process_type_id);
                                }

                                $paramIDValue[5] = trim($row[7]) ? trim($row[7]) . 'Minutes' : '';
                                $paramIDValue[6] = trim($row[8]) ? trim($row[8]) . '°C' : '';
                                $paramIDValue[7] = trim($row[9]);
                            }
                         

                            $this->updateProcessParameter($recipe_id, $process_type_id, $paramIDValue);
                        } else {
                            pr($row);
                        }
                        $rowdata++;
                    }//End of if recipe already exist
                    else {
                        echo "recipe not exist </br>";
                        pr($dbFileds);
                    }
                }
                fclose($handle);
                echo "Count:-".$rowdata;
            }
            
            exit;
        }
    }

    public function updateThicknessParameterValue($process_parameter_id,$parameter_value,$recipe_id,$process_type_id)
            {
                $this->loadModel('ProcessParameterValues');  
                $unit = 'Å';
                if ($exist = $this->ProcessParameterValues->find()->where(['process_parameter_id' => $process_parameter_id, 'parameter_value' => $parameter_value, 'measurement_unit' => $unit])->first()) {
                                    
                                     $updateRecipeValues['recipe_id'] = $recipe_id;
                                        $updateRecipeValues['process_parameter_id'] = $process_parameter_id;
                                        $updateRecipeValues['process_parameter_value_id'] =  $exist->id;
                                        $this->updateRecipeValues($updateRecipeValues,$process_type_id,1);
                                } else {
                                    $measurement = $this->calculateMeasurements($parameter_value, $unit);
                                    foreach ($measurement['value'] as $key => $measurements) {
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
                                        $this->updateRecipeValues($updateRecipeValues,$process_type_id);
                                    }

                                    
                                }
            }
            
            public function updateUnitParameterValue($process_parameter_id,$parameter_value,$recipe_id,$process_type_id,$unit)
            {
                $this->loadModel('ProcessParameterValues'); 
                if ($exist = $this->ProcessParameterValues->find()->where(['process_parameter_id' => $process_parameter_id, 'parameter_value' => $parameter_value, 'measurement_unit' => $unit])->first()) {
                                    
                                     $updateRecipeValues['recipe_id'] = $recipe_id;
                                        $updateRecipeValues['process_parameter_id'] = $process_parameter_id;
                                        $updateRecipeValues['process_parameter_value_id'] =  $exist->id;
                                } else {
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
                                $this->updateRecipeValues($updateRecipeValues,$process_type_id); 
            }
            public function updateSingleLevelParameterValue($process_parameter_id,$parameter_value,$recipe_id,$process_type_id)
            {
                $this->loadModel('ProcessParameterValues');  
                if ($exist = $this->ProcessParameterValues->find()->where(['process_parameter_id' => $process_parameter_id, 'parameter_value' => $parameter_value])->first()) {
                                    
                                     $updateRecipeValues['recipe_id'] = $recipe_id;
                                        $updateRecipeValues['process_parameter_id'] = $process_parameter_id;
                                        $updateRecipeValues['process_parameter_value_id'] =  $exist->id;
                                        
                                        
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
                                $this->updateRecipeValues($updateRecipeValues,$process_type_id);
            }
            
            public function updateProcessParameter($recipe_id, $process_type_id, $paramIDValue) {
                $this->loadModel('RecipeParameters');
                $this->loadModel('Recipes');
                $paramIDValue = array_filter($paramIDValue);
                $recipeName = '';
                if (!empty($paramIDValue)) {
                    foreach ($paramIDValue as $key => $values) {
                        $RecipeParameters = $this->RecipeParameters->newEntity();
                        $updateRecipeValues['recipe_id'] = $recipe_id;
                        $updateRecipeValues['process_parameter_id'] = $key;
                        $RecipeParameters = $this->RecipeParameters->patchEntity($RecipeParameters, $updateRecipeValues);
                        $RecipeParameters->process_type_id = $process_type_id;
                        $RecipeParameters = $this->RecipeParameters->save($RecipeParameters);
                        $recipeName .= $values.', ';
                    }
                }
                $this->loadModel('ProcessType');
                $ProcessType= $this->ProcessType->get($process_type_id);
                $recipeName = trim($recipeName,', ').'-'.$ProcessType->process_type;
                $Recipes = $this->Recipes->get($recipe_id);
                $Recipes->recipe_name = $recipeName;
                $this->Recipes->save($Recipes);
                
            }

            public function updateRecipeValues($updateRecipeValues,$process_type_id,$repeat = null) {
                $this->loadModel('RecipeParameterValues');
                if($repeat)
                {
                    for($i=0;$i<3;$i++)
                    {
                        $updateRecipeValues['process_parameter_value_id'] = $updateRecipeValues['process_parameter_value_id'] + $i;
                        $RecipeParameterValues = $this->RecipeParameterValues->newEntity();
                        $RecipeParameterValues = $this->RecipeParameterValues->patchEntity($RecipeParameterValues, $updateRecipeValues);
                        $RecipeParameterValues->process_type_id = $process_type_id;
                        $RecipeParameterValues = $this->RecipeParameterValues->save($RecipeParameterValues);
                        $updateRecipeValues['process_parameter_value_id'] = $updateRecipeValues['process_parameter_value_id'] - $i;
                    }
                }
                else
                {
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
    
    public function updateLotDetails($csvId,$updateLotDetailArray)
    {
        $this->loadModel('OrderLotDetails');
        $this->loadModel('OrderDetails');
        $this->loadModel('WaferDetails');
        // [11]-wafer count
//        pr($updateLotDetailArray);exit;
        if(isset($updateLotDetailArray['order_id']))
        {
            if($orderData = $this->OrderLotDetails->find()->where(['order_id'=>$updateLotDetailArray['order_id']])->hydrate(false)->toArray())
            {
                $lotNumber = count($orderData) + 1;
            }
            else
            {
                $lotNumber = 1;                
            }
                $entity = $this->OrderLotDetails->newEntity();
                $dbFileds['order_id'] = $updateLotDetailArray['order_id'];  
                $dbFileds['lot_id'] = 'Lot-'.$lotNumber;   
                $entity = $this->OrderLotDetails->patchEntity($entity, $dbFileds);
                if($result = $this->OrderLotDetails->save($entity))
                {
                    $OrderLotDetailsId = $result->id;
                    foreach($updateLotDetailArray['data'] as $value)
                    {
                        $recipe_id = $value['recipe_id'];
                        $waferCount = is_numeric($value['order_detail'][11])?$value['order_detail'][11]:1;
                        $dbFileds = array();
                        $dbFileds['order_lot_details_id'] = $OrderLotDetailsId;
                        $dbFileds['order_id'] = $updateLotDetailArray['order_id'];
                        $dbFileds['recipe_id'] = $recipe_id;
                        for($i=1;$i<26;$i++)
                        {
                            if($i<=$waferCount)
                            {
                                $dbFileds['s'.$i] = 1;
                            }
                            else
                            {
                                $dbFileds['s'.$i] = 0;
                            }
                           
                        }
                        $entity = $this->OrderDetails->newEntity();
                        $entity = $this->OrderDetails->patchEntity($entity, $dbFileds);
                        
                        if($result = $this->OrderDetails->save($entity))
                        {
                            
                        }
                        
                        
                    }
                        $dbFileds = array();
                        $dbFileds['order_lot_details_id'] = $OrderLotDetailsId;
                        $dbFileds['order_id'] = $updateLotDetailArray['order_id'];                        
                        $entity = $this->WaferDetails->newEntity();
                        $entity = $this->WaferDetails->patchEntity($entity, $dbFileds);
                        
                        if($result = $this->WaferDetails->save($entity))
                        {
                            
                        }
                        
                    
                }
                $conn = ConnectionManager::get('default');
             $query = "UPDATE testing_table1 SET `status`='7' WHERE id = '".$csvId."'";
             $stmt = $conn->execute($query);
        }
        else
        {
            return false;
        }
        
    }
    
    public function uploadOrderData($csvId,$orderNumber,$findOrderId,$userId,$createdOn,$WaferShipedOn,$completedOn,$waferCount,$orderStatus,$departmentId)
    {
        if($findOrderId)
        {
            // if $orderNumber already exist add lot in order 
            $this->loadModel('Orders');
            $this->loadModel('Tools');
            $this->loadModel('Recipes');
            $orderId = 0;
            if($orderExist = $this->Orders->find()->where(['request_id'=>$orderNumber])->first())
            {
                $orderId =  $orderExist->id;
            }
            else
            {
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
                if($result = $this->Orders->save($entity))
                {
                    $orderId =  $result->id;                    
                }
                else
                {
                    echo "order error";
                    pr($entity);
                }
            }
            if($orderId)
            {
            $conn = ConnectionManager::get('default');
                    $query = "SELECT * FROM testing_table where `16` = '".$findOrderId."' order by id ASC";
                    $stmt = $conn->execute($query);
                    $results = $stmt ->fetchAll('assoc');
                    $updateLotDetailArray['order_id'] =  $orderId;
                    foreach($results as $value)
                    {
                        $toolNotExist = 0;
                        if (strpos($value[1], 'Lot') !== false)
                        {
                            
                        }
                        else
                        {
                            $recipeId = '';
                            
                            if($recipeExist = $this->Recipes->find()->where(['pd_id'=>$value[4],'routeid'=>$value[6]])->first())
                            {
                                echo "recipe ID:-".$recipeId = $recipeExist->id;
                            }
                            else
                            {
                                
                                if($tooldata = $this->Tools->find()->where(['hex_id'=>$value[8]])->first())
                                {
                                $dbFileds = array();
                                $entity = $this->Recipes->newEntity();
                                $dbFileds['recipe_name'] = $value[4];
                                $dbFileds['pd_id'] = $value[4];
                                $dbFileds['routeid'] = $value[6];
                                $dbFileds['business_unit_id'] = 1;
                                $dbFileds['department_id'] = $departmentId;
                                $dbFileds['is_completed'] = 1;
                                $dbFileds['tool_id'] = $tooldata->id;
                                if($tooldata->tool_type)
                                {
                                    $dbFileds['recipe_type'] = $tooldata->tool_type;                                
                                }
                                $dbFileds['created_by'] = 3;                
                                $entity = $this->Recipes->patchEntity($entity, $dbFileds);
                                if($result = $this->Recipes->save($entity))
                                {
                                    $recipeId = $result->id;
                                }
                                else
                                {
                                    pr($entity);
                                }
                                
                                
                                echo "recipeNotExist<br>";
                                 
                                    
                                }
                                else
                                {
                                   //Tool id not exist new tool 
                                    // 1- Tool id not exist
                                        $query = "UPDATE testing_table SET `status`='1' WHERE id = '".$value['id']."'";
                                        $stmt = $conn->execute($query);
                                        $toolNotExist = 1;
                                }
                                
                            }
                            
                            if($recipeId)
                            {
                                $updateLotDetailArray['data'][] = array('recipe_id'=>$recipeId,'order_detail'=>$value);
                            }
                            else
                            {
                                // 2- Recipe id not exist
                                if($toolNotExist)
                                {
                                        $query = "UPDATE testing_table SET `status`='2' WHERE id = '".$value['id']."'";
                                        $stmt = $conn->execute($query);
                                }
                            }
                            
                        }
                    }
                    if(isset($updateLotDetailArray['data']))
                    {
                        return $this->updateLotDetails($csvId,$updateLotDetailArray);
                        
                    }
                    else
                    {
                        return false;
                    }
                    
            }
            else
            {
                return false;
            }
        }
        else
        {
            //upload blank recipe
            echo "upload blank recipe uploadOrder-Data";
            return false;
        }
    }
    
    public function createGetUser($emailId,$name,$department)
    {
        if($emailId == 'Left TEL')
        {
            return array('userId'=>58,'departmentId'=>19);
        }
        else
        {
            $this->loadModel('Users');
            //Find id or create new user
            //split name and save as first and last name
            if($emailId)
        {
            if($data = $this->Users->find()->where(['email'=>$emailId])->first())
            {
                return array('userId'=>$data->id,'departmentId'=>$data->department);
            }
            else
            {
                $this->loadModel('Departments');
                if($data = $this->Departments->find()->where(['abbreviated_name'=>$department])->first())
                {
                    $departmentId = $data->id;
                }
                else
                {
                    echo "in deparment else <br>";
                    $entity = $this->Departments->newEntity();
                $dbFileds['name'] = $department;
                $dbFileds['abbreviated_name'] = $department;
                $dbFileds['business_unit_id'] = 1;
                $dbFileds['created_by'] = 3;                
                $entity = $this->Departments->patchEntity($entity, $dbFileds);
                $entity = $this->Departments->save($entity);
                $departmentId =  $entity->id;
                }
                
                
                $dbFileds = array();
                $entity = $this->Users->newEntity();
                $nameArray = @explode(' ', $name);
                if(count($nameArray)>1)
                {
                $dbFileds['first_name'] = $nameArray[0];
                $dbFileds['last_name'] = $nameArray[1];
                }
                else
                {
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
                if($userData = $this->Users->save($entity))
                {                
                return array('userId'=>$userData->id,'departmentId'=>$departmentId);
                }
                else
                {
                    pr($entity);
                    return "usererror";
                }
            }
        }
        return false;
            
        }
    }
    
    public function createGetWaferId($waferType)
    {
        // if $waferType exist return id otherwise add it.
        $this->loadModel('WaferTypes');
        if($waferType)
        {
            if($data = $this->WaferTypes->find()->where(['waferid'=>$waferType])->first())
            {
                return $data->id;
            }
            else
            {
                $entity = $this->WaferTypes->newEntity();
                $dbFileds['wafer_type'] = $waferType;
                $dbFileds['waferid'] = $waferType;
                $dbFileds['created_by'] = 3;                
                $entity = $this->WaferTypes->patchEntity($entity, $dbFileds);
                $entity = $this->WaferTypes->save($entity);
                return $entity->id;
            }
        }
        return false;
        
    }
    
    public function returnDBDateFormat($date)
    {
        if($date)
        {
            $dateArray = @explode('/', $date);
            if(!empty($dateArray) && count($dateArray) == 3 )
            {
                return $dateArray[2].'-'.$dateArray[1].'-'.$dateArray[0];
            }
            else
            {
                return false;
            }
        }
        else
        {
            return false;
        }
    }
    
    public function updateLotOnOrderCsv()
    {
        
        $conn = ConnectionManager::get('default');
        $query = "SELECT * FROM testing_table1 where status = 5 order by id ASC";
        $stmt = $conn->execute($query);
        $results = $stmt ->fetchAll('assoc');
        $v=0;
        foreach($results as $value)
        {
            $v++;
            if($v > 350)
            {
                echo "500done";
                exit;
            }
            $order = str_replace(array(',',"'",'"'), array('','',''), $value[4]);
            $orderNumberArray = @explode('-', $order);
            if(is_array($orderNumberArray)){
            if($orderNumber = end($orderNumberArray))
            {
                if(is_numeric($orderNumber))
                {
                    // echo $orderNumber .'=='. substr($orderNumber,-3).'=='.$value['id'].'<br>';
//                    pr($value);
                    if($value[1] == 'y' or $value[1] == 'Y')
                    {
                        $orderStatus = "shipped";
                    }
                    else if($value[1] == '')
                    {
                        $orderStatus = "pending_wafer_service_approval";
                    }
                    else
                    {
                        $orderStatus = "cancelled_order";
                    }
                    
                    $waferId  = 0;
                    if($value[12] != 'Provided' && $value[12] != 'provided' && $value[12] != '')
                    {
                        //add wafer type if not exist 
                        $waferId = $this->createGetWaferId($value[12]);
                    }
                    
                    $createdOn = $this->returnDBDateFormat($value[13]); //created on
                    $WaferShipedOn = $this->returnDBDateFormat($value[14]); //wafer ship date
                    //$value[15]; //Input
                    $completedOn = $this->returnDBDateFormat($value[16]); //Complete date
                    //$value[17]; //PO recieved date
                    $createGetUser = $this->createGetUser($value[6],$value[5],$value[2]);
                    if($createGetUser!='usererror' && !empty($createGetUser))
                    {
                        $userId = $createGetUser['userId'];
                        $departmentId = $createGetUser['departmentId'];
                        $uploadOrderData = $this->uploadOrderData($value['id'],$order, $value[10],$userId,$createdOn,$WaferShipedOn,$completedOn,$value[11],$orderStatus,$departmentId);
                    
                    }
                    else
                    {
//                        echo 'user creation error - 6';
                        //user creation error - 6
                        $query = "UPDATE testing_table1 SET `status`='6' WHERE id = '".$value['id']."'";
                        $stmt = $conn->execute($query);
                    }
                    
                    
                    
                }
                else
                {
                    echo "Not Number : ".$orderNumber .'=='. substr($orderNumber,-3).'=='.$value['id'].'<br>';
                }
            }
            else
            {
                //If you are missing an Order ID DO NOT UPLOAD and flag it to be corrected. This should not happen
                echo "Wrong :".$value[4].'=='.$value['id'].'<br>';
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

    public function enterLotId($id)
    {
        $data = $this->request->data();
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $current_user = $this->Auth->user();
        $lotid = $this->request->data('lotid');
        $order = $this->Orders->get($id);
        $lotid_arr = array();
        $return = 1;
        if(!empty($order->lotid))
        {
            $lotid_arr = explode(",",$order->lotid);
            $lotid_arr[] = $lotid;
        }
        else
        {
           $lotid_arr[] = $lotid; 
           $return = $this->changeorderstatus($id,'entered_fab');
        }
        $lotid = implode(",",$lotid_arr);
        if ($this->request->is('post')) {
            $updatedData = array('lotid' => $lotid);
            $orders = $this->Orders->patchEntity($order, $updatedData);
            if ($this->Orders->save($orders)) {
                echo $return;
            } else {
                echo 0;
            }
        }
    }

    public function removeLotId($id)
    {
        $data = $this->request->data();
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $order = $this->Orders->get($id);
        $lotid_arr = explode(",",$order->lotid);
        if ($this->request->is('post')) {
            $lotid = $this->request->data('lotid');
            $lotids = implode(",",$this->remove_array_item($lotid_arr,$lotid));
            $updatedData = array('lotid' => $lotids);
            $orders = $this->Orders->patchEntity($order, $updatedData);
           if ($this->Orders->save($orders)) {
                echo 1;
            } else {
                echo 0;
            }
        }
    }

    public function remove_array_item( $array, $item ) {
        $index = array_search($item, $array);
        if ( $index !== false ) {
                unset( $array[$index] );
        }

        return $array;
    }
    
    public function get_department_by_order()
    {
         $this->loadModel('Departments');
         $orderdata =  $this->Orders->find()->where(['Orders.department' => 0])->hydrate(false)->toArray();
         $printdata = '';
         foreach($orderdata as $data)
         {
             $departname = substr($data['request_id'], 0, -4);
             $deptdata = $this->Departments->find('all')->where(['Departments.abbreviated_name =' => trim($departname)])->first();
             if(!empty($deptdata->id))
             {
                $orders = $this->Orders->get($data['id'], [
                     'contain' => []
                 ]);
                $orders = $this->Orders->patchEntity($orders, $this->request->getData());
                $orders->department = $deptdata->id;
                $ordersave = $this->Orders->save($orders);
             }
             else
             {
                $printdata .=  $data['id']."--this order not found department";
                $printdata .= "<br>";
             }
         }
         
         pr($printdata); die;
    }
    
    public function add_department()
    {
         $this->loadModel('Departments');
         $orderdata =  $this->Orders->find()->where(['Orders.department' => 0])->hydrate(false)->toArray();
         $printdata = '';
         foreach($orderdata as $data)
         {
             $departname = substr($data['request_id'], 0, -4);
             $deptdata = $this->Departments->find('all')->where(['Departments.abbreviated_name =' => trim($departname)])->first();
             if(!empty($deptdata->id))
             {
                $orders = $this->Orders->get($data['id'], [
                     'contain' => []
                 ]);
                $orders = $this->Orders->patchEntity($orders, $this->request->getData());
                $orders->department = $deptdata->id;
                $ordersave = $this->Orders->save($orders);
             }
             else
             {
                $department = $this->Departments->newEntity();
                $department = $this->Departments->patchEntity($department, $this->request->getData());
                $department->abbreviated_name = trim($departname);
                $department->name = trim($departname);
                $department->business_unit_id = 1;
                $department->created_by = 3;
                $this->Departments->save($department);
                $printdata .=  $departname."--this order not found department";
                $printdata .= "<br>";
             }
         }
         pr($printdata); die;
    }
    
    public function last_count_add()
    {
        $this->loadModel('Departments');
        $conn = ConnectionManager::get('default');
        $sql_postpone = 'SELECT MAX(SUBSTRING(request_id,-3, 3)) AS countvalue,department FROM `orders` group by department';
        $stmt = $conn->execute($sql_postpone);
        $departmentcount = $stmt->fetchAll('assoc');
        foreach($departmentcount as $count)
        {
            if($count['department'] != 0)
            {
                $department = $this->Departments->get($count['department'], [
                     'contain' => []
                 ]);
                $department = $this->Departments->patchEntity($department, $this->request->getData());
                $department->last_order_count  = $count['countvalue'];
                $this->Departments->save($department);
            }
        }
    }
    public function add_request_format()
    {
         $this->loadModel('Departments');
         $departments =  $this->Departments->find('all', [
                    'contain' => ['BusinessUnits']
                ])->hydrate(false)->toArray();
        // pr($departments); die;
         foreach($departments as $department)
         {   
             $organization = $dept = $successor = '';
             /*if(!empty($department['business_unit']['abbreviated_name']))
             {
                 $organization = $department['business_unit']['abbreviated_name']."-";
             }*/
             $dpts = $this->Departments->get($department['id'], [
                                'contain' => []
                            ]);
              $dpts = $this->Departments->patchEntity($dpts, $this->request->getData());
             if (strpos($department['successor_flag'], "TTCA") !== false) {
                // $successor last_order_count $department['abbreviated_name'];
                 $dpts->last_order_count =  0;
             }
             else
             {
               if($department['successor_flag'] != "")
               {
                        $conn = ConnectionManager::get('default');
                        $sql_postpone = "SELECT MAX( SUBSTRING( request_id , -3, 3 ) ) AS countvalue FROM  `orders` WHERE  `request_id` LIKE '%".$department["successor_flag"]."%'";
                        $stmt = $conn->execute($sql_postpone);
                        $departmentcount = $stmt->fetchAll('assoc');
                        $dpts->last_order_count =  ($departmentcount[0]['countvalue']) ? $departmentcount[0]['countvalue'] : 0;
               }
               else
               {
                   $dpts->last_order_count =  0;
               }
             }
             $save = $this->Departments->save($dpts);
             
        
             
             /*if(!empty($department['abbreviated_name']))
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
             pr($deptdata); die;*/
         }
    }
    public function orderslist()
    {
        $this->loadModel('Departments');
        $orderdata =  $this->Orders->find()->hydrate(false)->toArray();
        $i = 0;
        foreach($orderdata as $data){
            $conn = ConnectionManager::get('default');
            $sql_postpone = "SELECT * FROM  `testing_table1` WHERE  `4` LIKE  '".$data['request_id']."' LIMIT 1";
            $stmt = $conn->execute($sql_postpone);
            $getdata = $stmt->fetchAll('assoc');
            if(isset($getdata[0][13]) && !empty($getdata[0][13]))
            {
                $return = $this->isDate($getdata[0][13]);
                if($return == 1)
                {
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
        echo $i; die;
    }
    
    
    public function isDate($string) {
    $matches = array();
    $pattern = '/^([0-9]{1,2})\\/([0-9]{1,2})\\/([0-9]{4})$/';
    if (!preg_match($pattern, $string, $matches)) return false;
    if (!checkdate($matches[2], $matches[1], $matches[3])) return false;
    return true;
    }
    
    public function selectOrganization()
    {
        $this->loadModel('BusinessUnits');
        $bu = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['id' => 1])->hydrate(false)->toArray();
        $bu[0] = "Customer";
        return $bu;
    }
    
    public function selectWafers(){
        $this->loadModel('WaferTypes');
        $wafer_type = $this->WaferTypes->find('list', ['keyField' => 'id', 'valueField' => 'wafer_type'])->where(['status' => 0,'organization' => 1])->hydrate(false)->toArray();
        return $wafer_type;
    }
           
}
