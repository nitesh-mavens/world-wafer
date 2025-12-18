<?php
namespace App\Controller;
use Cake\Core\App;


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
use PHPExcel_Chart_DataSeries;
use Cake\I18n\Time;
use App\View\Helper\CustomHelper;


/**
 * Cron Controller
 *
 *
 * @method \App\Model\Entity\Cron[] paginate($object = null, array $settings = [])
 */
class CronController extends AppController
{

 
    public $components = array('Auth','Cookie','Custom');
    /**
     * Index method
     *
     * @return \Cake\Http\Response|void
     */
    public function initialize()
    {
           
        parent::initialize();
        $this->loadComponent('Auth');
        $this->Auth->allow(['index','monthlyReport','getDbUpdate']);
        
     }

    public function index()
    { 

        $this->autoRender = false;
        $this->viewBuilder()->layout(false);        
        echo  "Cool No Action Here. Please Try Another Time"; 
        exit;

    }

    // reminder to requestor if order status not changed since last one week, for draft-order and pending manager approval status
    
    public function reminderAboutOrder(){
        $this->loadModel('Orders');
        $this->loadModel('OrderHistory');
        $today_date = date('Y-m-d');
        $strtotime = strtotime($today_date);
        $prv_date = date('Y-m-d', strtotime('-7 days'));
        $prv_date_new = date('m/d/Y', strtotime('-7 days'));
        $status = Configure::read('reminder_email_status');
        $where = array('status IN' => $status);
        $orders = $this->Orders->find()->select(['id','status','created'])->contain(['OrderHistory' => function($q) use($prv_date){ return $q->select(['id','order_id','request_id','status','created'])->where(['created >' => $prv_date]);}])->where($where)->hydrate('false')->toArray();
        $sendMailOrders = array();
        if(!empty($orders)){
            foreach($orders as $order){
                $count = 0;
                $main_status = $order['status'];
                $time = new Time($order['created']);
                $order_created = $time->i18nFormat('MM/dd/yyyy');
                $order_created_timestamp = strtotime($order_created);
                $prv_date_timestamp = strtotime($prv_date_new);
                if($order_created_timestamp < $prv_date_timestamp){
                    if(!empty($order['order_history'])){
                        $includeInMail = 1;
                        foreach($order['order_history'] as $order_history){
                            if($order_history['status'] != $main_status){
                                $includeInMail = 0;
                            }
                            $count++;
                        }
                        if($includeInMail == 1){
                            if($count == 1) {
                                $orderhis = $this->OrderHistory->find()->select(['id','order_id','status','created'])->where(['order_id' => $order['order_history'][0]['order_id'],'id <'=>$order['order_history'][0]['id']])->order(['id'=>'DESC'])->hydrate('false')->first();
                                if($orderhis['status'] == $main_status) {
                                    $sendMailOrders[] = $order['id'];
                                }
                            }
                            else {
                                $sendMailOrders[] = $order['id'];
                            }
                        }

                    }else{
                        $sendMailOrders[] = $order['id'];
                    }
              }else{
                  //echo $order['id'];
              }
          }
        }
        
        $this->loadModel('ReminderEmails');
        if(!empty($sendMailOrders)){
            
            $reminderEmails = $this->ReminderEmails->find('all')->order(['id' => 'DESC'])->hydrate(false)->first();
            $createdDate =  $reminderEmails['created'];
            $time = new Time($createdDate);
            $createdDate = $time->i18nFormat('MM/dd/yyyy');
            $created_timestamp = strtotime($createdDate);
            $future_timestamp = strtotime("+7 day", $created_timestamp);   // add seven day for mail
            //echo date('d-m-y',$future_timestamp);
            
            foreach($sendMailOrders as $sendMailOrder){
                $orders = $this->Orders->find()->contain(['Users','Users.UsersLeft'])->where(['Orders.id' => $sendMailOrder])->hydrate(false)->first();
                
                $condition = array();
                $condition['created LIKE'] = '%' . $today_date . '%';
                $condition['order_id'] = $orders['id'];
                
                if(empty($reminderEmails) || ( $future_timestamp == $strtotime)){
                    $site_url = Configure::read('site_url');
                    $status = ucwords(str_replace("_", " ", $orders['status']));
                    //$template_title = 'Global Wafer Service Reminder Email-'.$status;
                    $template_title = 'Global Wafer Service Reminder Email';
                    $template_message = "";
                    $template = 'reminder_email';
                    if($orders['status'] == "pending_manager_approval"){
                        if(!empty($orders['user']['Managers'])){
                            $toarray = $orders['user']['Managers']['email'];
                        }else{
                            $toarray = $orders['user']['email'];
                        }
                    }else{
                        $toarray = $orders['user']['email'];
                    }
                    $confirm_url = Router::url(['controller' => 'admin/orders', 'action' => 'edit'], TRUE) . '/' . $orders['id'];
                    $orderdetail = $orders['request_id'];
                    $orderstatus = $status;
                    if (empty($toarray)) {
                        $toarray[] = Configure::read('email.admin_email');  
                    } 
                    $to = $toarray;
                    $variables = array('site_url' => $site_url, 'template_title' => $template_title, 'template_msg' => $template_message,'confirm_url' => $confirm_url,'orderdetail' => $orderdetail,'orderstatus' => $orderstatus);
                    //pr($variables);
                    $return = $this->Custom->sendEmail($template, $to, $variables, $template_title);
                    if($return){
                        $notifications = $this->ReminderEmails->newEntity();
                        $notifications_add = $this->ReminderEmails->patchEntity($notifications, $this->request->getData());
                        $notifications_add->order_id = $orders['id'];
                        $notifications_add->comment = "Reminder Email about status not changed";
                        $this->ReminderEmails->save($notifications_add);
                    }
                }
                //pr($reminderEmails);
            }
            //die();
        }
    }
    
    // reminder to requestor if order status not changed since last one week, for draft-order and pending manager approval status
    
    public function monthlyReport()
    { 
        //echo "+++"; die;
        
        /*if ($reg == 1) {
            unlink(WWW_ROOT . "img/uploads/shipping/shipping_" . $id . ".xls");
        }*/
        $this->autoRender = false;
        $this->loadModel('MonthlyReportManage'); 
        $transportOrders = array();
        $arrayData = array();
        $user = $this->request->session()->read('Auth.User');
        $user_main_role_id = $this->request->session()->read('user_main_role_id');
        //$this->reminderAboutOrder();  // reminder to requestor if order status not changed since last one week, for draft-order and pending manager approval status
        //die();
        $date_var =  date('m_d_Y');
        $day =  date('d');
        //$data = $this->MonthlyReportManage->find()->hydrate(false)->first();
        $datas = $this->MonthlyReportManage->find()->hydrate(false)->toArray();
        $this->loadModel('Sites');
        $sites = $this->Sites->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                return $row['site_name'];
            }])->order(['Sites.site_name' => 'asc'])->hydrate(false)->toArray();
        foreach ($datas as $data) {
            $orderType = $data['report_type'];
            $site = $data['site_id'];
            //$orderType = 0;
            $set_date =  $data['date'];
           if ($day == $set_date && $data['auto_send_email'] == 1){
                $type = ($orderType == 1) ? "NonBillback" : (($orderType == 2) ? "Site" : null) ;
                if($orderType == 0) {
                    $filePath = WWW_ROOT . 'img/uploads/shipping/MonthlyReportCron_'.$date_var.'.xlsx';
                }
                else {
                   if($orderType == 2) {
                    $filePath = WWW_ROOT . 'img/uploads/shipping/'.$sites[$site].'MonthlyReportCron_'.$date_var.'.xlsx';
                    }
                    else {
                        $filePath = WWW_ROOT . 'img/uploads/shipping/NonBillbackMonthlyReportCron_'.$date_var.'.xlsx'; 
                    }
                }
            $this->viewBuilder()->layout(false);
            $this->loadModel('BusinessUnits');
            $this->loadModel('Departments');
            $this->loadModel('Users');
            $this->loadModel('Orders');
            $tiaSite = Configure::read('tia_site_id');
            $wafer_cost_not_included_site_id = Configure::read('wafer_cost_not_included_site_id');
            $round_up_cost_included_site_id = Configure::read('round_up_cost_included_site_id');
            $markupSiteValue = Configure::read('markup_site_value');
            $discount_included_site_id = Configure::read('discount_included_site_id');
            $discountSiteValue = Configure::read('discount_site_value');
            $discount_included_site_value = Configure::read('discount_site_value');
            $discountWaferCount = Configure::read('discount_wafer_count');
            $wafer_count_discount_case = Configure::read('wafer_count_discount_case');
            $this->loadModel('Sites');
            $sites = $this->Sites->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                return $row['site_name'];
            }])->order(['Sites.site_name' => 'asc'])->hydrate(false)->toArray();
            /*$orderdata = $this->Orders->get($id);

            $wafer_type = ($orderdata->wafer_type) ? $orderdata->wafer_type : 0;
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
            if ($wafer_type != 0 && !empty($wafer_type)) {
                //$wafercostdetails = $this->calculateWaferCost($id, $wafertype);
                $cost = ($orderdata->wafer_cost) ? $orderdata->wafer_cost : 0;
                $wafer_type = $waferid = ($wafer_type) ? $wafer_type : 'null';
                $totalcost = $cost * $wafercount;
            } 

            $name = ($user->first_name) ? $user->first_name . " " . $user->last_name : "null";
            $dept = ($department->name) ? $department->name : "null";
            $organzn = ($organization->name) ? $organization->name : "null";
            $project = ($orderdata->project) ? $orderdata->project : "null";
            $date = ($orderdata->created) ? $orderdata->created : "null";

            */

            $condition = array();
            $tcondition = array();
            $gcondition = array();
            $arrayData1 = array();
            $arrayData = array();
            $start_date = date('Y-m-d', strtotime('first day of last month'));
            $end_date = date('Y-m-d', strtotime('last day of last month'));
            $prev_start_date = date('Y-m-d', strtotime ( '-1 month' , strtotime ($start_date) )) ;
            $prev_end_date = date("Y-m-t", strtotime($prev_start_date ));
            //$prev_start_date = '2020-06-01';
            //$start_date = '2020-07-01';
            //$end_date = '2021-08-09';
            //echo  $prev_start_date;
            //echo $end_date;
            $condition['Orders.for_reports >='] = $start_date." 00:00:00";  
            $gcondition['Orders.for_reports >='] = $prev_start_date." 00:00:00";   
            //$condition['Orders.modified >='] = $start_date." 00:00:00";   
            //$condition['Orders.shipped_date >='] = $start_date;   
            

            $condition['Orders.for_reports <='] = $end_date." 23:59:59";
            $gcondition['Orders.for_reports <='] = $end_date." 23:59:59";   
            //$condition['Orders.modified <='] = $end_date." 23:59:59";   
            //$condition['Orders.shipped_date <='] = $end_date;   
            if($type == null || $type == "NonBillback"){
                $condition['Orders.order_type'] = $orderType;
                $tcondition['Orders.order_type'] = $orderType;
                $gcondition['Orders.order_type'] = $orderType;
                $reportName = $type;
             }
             else {
                 $condition['Orders.site_id'] = $site;
                 $tcondition['Orders.order_type IN'] = array('0','1');
                 $gcondition['Orders.order_type IN'] = array('0','1');
                 $reportName = $sites[$site];
             }
            $pending_order = Configure::read('status_for_report');
            $markupSite = Configure::read('markup_site_id');
            $this->loadModel('OrderDetails');
            //$condition['RecipeGroups.status'] = 1;

            //$orders = $this->Orders->find()->contain(['Users','UsersLeft','WaferTypesLeft','OrderDetails' => function($q){ return $q->contain(['OrderLotDetails','Recipes']);}])->where(['Orders.status IN' => $pending_order, 'is_deleted' => 0])->where($condition)->order(['Orders.id'=> 'ASC'])->hydrate(false)->toArray();

//print_r($condition); exit;
             $orders = $this->Orders->find()
                ->select(['id','site_id','desired_date','request_id','shipped_date','dept_code','program','project_number','wafer_count','wafer_cost','wafer_processing_cost','shipping_cost','project','wafer_provided_by','lotid','itd_number','tia_markup_cost','status'])
                ->contain(['Bu' => function($q) { return $q->select(['name']); },
                    'Users' => function($q) { return $q->select(['first_name','last_name','BusinessUnits.name'])->contain(['BusinessUnits']); },
                    'OrderDetailsNew' => function($od){ return $od->select(['id','OrderDetailsNew.order_id'])->contain(['OrderLotDetails'])->where(['order_recipe_type' => 0,'lot_id' => 'Lot-1']);},
                    'OrderDetails' => function($q) { 
                          return $q->select(['order_id','recipe_id','tool_cost','total_slots_cost'=>'CONCAT(`s1`+`s2`+`s3`+`s4`+`s5`+`s6`+`s7`+`s8`+`s9`+`s10`+`s11`+`s12`+`s13`+`s14`+`s15`+`s16`+`s17`+`s18`+`s19`+`s20`+`s21`+`s22`+`s23`+`s24`+`s25`)*(`tool_cost`)','enabled_slots' => 'CONCAT(`s1`+`s2`+`s3`+`s4`+`s5`+`s6`+`s7`+`s8`+`s9`+`s10`+`s11`+`s12`+`s13`+`s14`+`s15`+`s16`+`s17`+`s18`+`s19`+`s20`+`s21`+`s22`+`s23`+`s24`+`s25`)'])
                           ->contain([
                                 'RecipesLeft.Sites'  => function($q){ return $q->select(['site_name' => 'site_name','site_id' => "Sites.id",'currency_symbol'=>'currency_symbol']);},
                                 'RecipesLeft.ToolsLeft' => function($q){ return $q->select(['hex_id' => 'hex_id']);}
                                ])->where(['RecipesLeft.status !=' => 3]);
                                
                      },
                    ])
                ->where(['Orders.status IN' => $pending_order, 'order_chargeable' => 1,'is_deleted' => 0,'is_transport_order' => 0])->where($condition)->order(['Orders.id'=> 'DESC'])->hydrate(false)->toArray();

                $ordersGraph = $this->Orders->find()
                ->select(['id','site_id','desired_date','request_id','shipped_date','dept_code','program','project_number','wafer_count','wafer_cost','wafer_processing_cost','shipping_cost','project','wafer_provided_by','lotid','itd_number','tia_markup_cost','status'])
                ->contain(['Bu' => function($q) { return $q->select(['name']); },
                    'Users' => function($q) { return $q->select(['first_name','last_name','BusinessUnits.name'])->contain(['BusinessUnits']); },
                    'OrderDetailsNew' => function($od){ return $od->select(['id','OrderDetailsNew.order_id'])->contain(['OrderLotDetails'])->where(['order_recipe_type' => 0,'lot_id' => 'Lot-1']);},
                    'OrderDetails' => function($q) { 
                          return $q->select(['order_id','recipe_id','tool_cost','total_slots_cost'=>'CONCAT(`s1`+`s2`+`s3`+`s4`+`s5`+`s6`+`s7`+`s8`+`s9`+`s10`+`s11`+`s12`+`s13`+`s14`+`s15`+`s16`+`s17`+`s18`+`s19`+`s20`+`s21`+`s22`+`s23`+`s24`+`s25`)*(`tool_cost`)','enabled_slots' => 'CONCAT(`s1`+`s2`+`s3`+`s4`+`s5`+`s6`+`s7`+`s8`+`s9`+`s10`+`s11`+`s12`+`s13`+`s14`+`s15`+`s16`+`s17`+`s18`+`s19`+`s20`+`s21`+`s22`+`s23`+`s24`+`s25`)'])
                           ->contain([
                                 'RecipesLeft.Sites'  => function($q){ return $q->select(['site_name' => 'site_name','site_id' => "Sites.id",'currency_symbol'=>'currency_symbol']);},
                                 'RecipesLeft.ToolsLeft' => function($q){ return $q->select(['hex_id' => 'hex_id']);}
                                ])->where(['RecipesLeft.status !=' => 3]);
                                
                      },
                    ])
                ->where(['Orders.status IN' => $pending_order, 'order_chargeable' => 1,'is_deleted' => 0,'is_transport_order' => 0])->where($gcondition)->order(['Orders.id'=> 'DESC'])->hydrate(false)->toArray();


            $transportOrders = $this->Orders->find()
            ->select(['id','site_id','desired_date','request_id','shipped_date','program','project_number','wafer_count','dept_code','wafer_cost','wafer_processing_cost','shipping_cost','project','wafer_provided_by','lotid','itd_number','current_site_id','transport_level','tia_markup_cost','status'])
            ->contain(['Sites',
            'OrderHistory' => function($q) use($start_date,$end_date) { return $q->select(['OrderHistory.order_id','OrderHistory.transport_level','OrderHistory.created'])->where(['created >=' => $start_date.' 00:00:00','created <=' => $end_date.' 23:59:59' ])->group(['OrderHistory.order_id','OrderHistory.transport_level']); },
            'Bu' => function($q) {return $q->select(['name']); },
                'Users' => function($q) { return $q->select(['first_name','last_name','BusinessUnits.name'])->contain(['BusinessUnits']); },
                'OrderDetailsNew' => function($od){ return $od->select(['id','OrderDetailsNew.order_id'])->contain(['OrderLotDetails'])->where(['order_recipe_type' => 0,'lot_id' => 'Lot-1']);},
                'OrderDetails' => function($q) { 
                      return $q->select(['OrderDetails.id','order_site_id','order_id','order_recipe_type','recipe_id','tool_cost','total_slots_cost'=>'CONCAT(`s1`+`s2`+`s3`+`s4`+`s5`+`s6`+`s7`+`s8`+`s9`+`s10`+`s11`+`s12`+`s13`+`s14`+`s15`+`s16`+`s17`+`s18`+`s19`+`s20`+`s21`+`s22`+`s23`+`s24`+`s25`)*(`tool_cost`)','enabled_slots' => 'CONCAT(`s1`+`s2`+`s3`+`s4`+`s5`+`s6`+`s7`+`s8`+`s9`+`s10`+`s11`+`s12`+`s13`+`s14`+`s15`+`s16`+`s17`+`s18`+`s19`+`s20`+`s21`+`s22`+`s23`+`s24`+`s25`)'])
                       ->contain([
                        'RecipesLeft.SitesLeft'  => function($q){ return $q->select(['site_name' => 'site_name','site_id' => "SitesLeft.id",'currency_symbol'=>'currency_symbol']);},
                        'RecipesLeft.ToolsLeft' => function($q){ return $q->select(['hex_id' => 'hex_id']);}
                        ])->order(['OrderDetails.id' => 'ASC']);
                        //->where(['RecipesLeft.status !=' => 3]); 
                  },
                ])
            ->where(['order_chargeable' => 1, 'is_deleted' => 0,'is_transport_order' => 1])->where($tcondition)
            ->order(['Orders.id'=> 'DESC'])->hydrate(false)->toArray();

            $transportOrdersGraph = $this->Orders->find()
            ->select(['id','site_id','desired_date','request_id','shipped_date','program','project_number','wafer_count','dept_code','wafer_cost','wafer_processing_cost','shipping_cost','project','wafer_provided_by','lotid','itd_number','current_site_id','transport_level','tia_markup_cost','status'])
            ->contain(['Sites',
            'OrderHistory' => function($q) use($prev_start_date,$end_date) { return $q->select(['OrderHistory.order_id','OrderHistory.transport_level','OrderHistory.created'])->where(['created >=' => $prev_start_date.' 00:00:00','created <=' => $end_date.' 23:59:59' ])->group(['OrderHistory.order_id','OrderHistory.transport_level']); },
            'Bu' => function($q) {return $q->select(['name']); },
                'Users' => function($q) { return $q->select(['first_name','last_name','BusinessUnits.name'])->contain(['BusinessUnits']); },
                'OrderDetailsNew' => function($od){ return $od->select(['id','OrderDetailsNew.order_id'])->contain(['OrderLotDetails'])->where(['order_recipe_type' => 0,'lot_id' => 'Lot-1']);},
                'OrderDetails' => function($q) { 
                      return $q->select(['OrderDetails.id','order_site_id','order_id','order_recipe_type','recipe_id','tool_cost','total_slots_cost'=>'CONCAT(`s1`+`s2`+`s3`+`s4`+`s5`+`s6`+`s7`+`s8`+`s9`+`s10`+`s11`+`s12`+`s13`+`s14`+`s15`+`s16`+`s17`+`s18`+`s19`+`s20`+`s21`+`s22`+`s23`+`s24`+`s25`)*(`tool_cost`)','enabled_slots' => 'CONCAT(`s1`+`s2`+`s3`+`s4`+`s5`+`s6`+`s7`+`s8`+`s9`+`s10`+`s11`+`s12`+`s13`+`s14`+`s15`+`s16`+`s17`+`s18`+`s19`+`s20`+`s21`+`s22`+`s23`+`s24`+`s25`)'])
                       ->contain([
                        'RecipesLeft.SitesLeft'  => function($q){ return $q->select(['site_name' => 'site_name','site_id' => "SitesLeft.id",'currency_symbol'=>'currency_symbol']);},
                        'RecipesLeft.ToolsLeft' => function($q){ return $q->select(['hex_id' => 'hex_id']);}
                        ])->order(['OrderDetails.id' => 'ASC']);
                        //->where(['RecipesLeft.status !=' => 3]); 
                  },
                ])
            ->where(['order_chargeable' => 1, 'is_deleted' => 0,'is_transport_order' => 1])->where($tcondition)
            ->order(['Orders.id'=> 'DESC'])->hydrate(false)->toArray();
            //$transportOrders = array(); // comment for live
            //echo count($orders);
            //echo "<pre>"; print_r($transportOrders);   

            //$excel2 = \PHPExcel_IOFactory::createReader('Excel2007');
            $excel2 =IOFactory::createReader('Xlsx');
            if($type == "Site"){
            $excel2 = $excel2->load('MonthlyReportSite.xlsx');
            }
            else {
                $excel2 = $excel2->load('MonthlyReport.xlsx');
            }
            $excel2->setActiveSheetIndex(0);
            $excel2->getActiveSheet()->getPageSetup()->setPrintArea('A1:J200');
            
            if($orderType == 0) {
                $excel2->getActiveSheet()
                    ->setCellValue('H1','Project Number-WBS'); 
            }
            else {
                if($orderType == 2) {
                    $excel2->getActiveSheet()
                    ->setCellValue('G1','Project Number-WBS');
                    $excel2->getActiveSheet()
                    ->setCellValue('H1','Department Code');  
                }
                else {
                    $excel2->getActiveSheet()
                    ->setCellValue('H1','Project #');  
                }
            }
            $col = 2;
            //$col = 3;
            if(count($transportOrders) > 0) {
                foreach ($transportOrders as $order){ 
                    $o = "site-". $order['site_id'];
                    $recipe_array = array();
                    $ship_array = array();
                    $rec = 1;
                    if(!empty($order['order_history'])) {
                        if($order['transport_level'] != 0) {
                            foreach($order['order_history'] as $kk=>$vv) {
                                $ship_array[] = date('m/d/Y', strtotime($vv['created']));
                            }
                            $order_details = $order['order_details'];
                            foreach($order_details as $k => $detail) {
                                if($rec <= $order['transport_level']) {
                                    if($detail['order_recipe_type'] == 0){
                                        $recipe_array[$o][] = $detail; 
                                    }
                                    else {
                                        $o = $rec."site-". $detail['order_site_id'];
                                        $rec++;
                                    }
                                }
                                else {
                                    if($order['status'] == "shipped" || $order['status'] == "order_received" ) {
                                        if($detail['order_recipe_type'] == 0){
                                        $recipe_array[$o][] = $detail; 
                                        }
                                        else {
                                            $o = $rec."site-". $detail['order_site_id'];
                                            $rec++;
                                        }
                                    }
                                }      
                            }
                            $recipe_array = array_reverse($recipe_array);
                            $ship_array = array_reverse($ship_array);
                            $t = 0;
                          foreach($recipe_array as $kk => $vv) {
                                $siteVal = explode('-',$kk);
                                $val = $siteVal[1];
                                 if($type == null || $type == "NonBillback" || (isset($site) && $val == $site)){
                                    //echo $site;
                                     //echo "<pre>"; print_r($recipe_array);
                                     if(isset($ship_array[$t])) {
                                        $this->Custom->exportReportData($excel2,$order,$type,$col,$vv,$val,$ship_array[$t]);
                                        $col++;
                                    }
                                }
                                $t++;
                            }
                        }
                    }
            } 
           
            //for($i = 1; $i <= $end_month_no; $i++){
                //$mon = $i;
               // echo "<pre>"; print_r($transportOrdersGraph); exit;
           
            } 
            //pr($orders); exit;
            if(count($orders) > 0) {
              
               // print_r($orders); exit;
                foreach ($orders as $order){ 
                    $this->Custom->exportReportData($excel2,$order,$type,$col);
                    $col++;
                }
                /*if (in_array($user_main_role_id, Configure::read('monthly_graph_access'))) {
                $month_no = explode('-',$end_date);
                    $end_month_no = ltrim($month_no[1], "0");
                    //for($i = 1; $i <= $end_month_no; $i++){
                        //$mon = $i;
                        $wafercount_B=$stepcount_B=$wafercount_OP=$stepcount_OP=$wafercount_EP=$stepcount_EP=$wafercount_P=$stepcount_P=0;
                    for($i = 0; $i <=1; $i++){
                        $mon = $end_month_no-$i;
                        $arrayData[$mon] = $this->Custom->graphData($orders,$mon,$wafercount_B,$stepcount_B,$wafercount_OP,$stepcount_OP,$wafercount_EP,$stepcount_EP,$wafercount_P,$stepcount_P);
                    }
                }*/
           }
         //  echo "jo";
         //    print_r($orders); exit;
            $month_no = explode('-',$end_date);
            $end_month_no = ltrim($month_no[1], "0");
            $wafercount_B=$stepcount_B=$wafercount_OP=$stepcount_OP=$wafercount_EP=$stepcount_EP=$wafercount_P=$stepcount_P=0;
            for($i = 0; $i <=1; $i++){
                //$end_date = $end_date;
                //$search_date = ($i == 0) ?  $end_date : date('Y-m-d', strtotime ( '-1 month' , strtotime ($end_date) ));
                if($i == 0){
                    $search_date = $end_date;
                }
                else{
                $day = explode('-',$search_date);
                $lastDay = date('t',strtotime($end_date));
                if($lastDay == $day[2] || ($day[1] == 03 && in_array($day[2],([29,30,31])))){
                    //$search_date = date('Y-m-t', mktime(0, 0, 0, date($day[1])-$i ));
                    $search_date = date('Y-m-t', mktime(0, 0, 0, $day[1]-1 ,1, $day[0]));
                    }
                    else{
                    $search_date = date('Y-m-d', strtotime ('-'.$i.' month' , strtotime ( $end_date )));
                    }
                }
                $search_date11 = explode('-',$search_date);
                $year = $search_date11[0];
                //$mon = $end_month_no-$i;
                 $arrayData1[$search_date11[1].'-'.$year] = $this->Custom->graphData($transportOrdersGraph,$search_date,$wafercount_B,$stepcount_B,$wafercount_OP,$stepcount_OP,$wafercount_EP,$stepcount_EP,$wafercount_P,$stepcount_P,'transport',$type,'cron',$site);
                if(count($ordersGraph) > 0) {
                 $arrayData[$search_date11[1].'-'.$year] = $this->Custom->graphData($ordersGraph,$search_date,$wafercount_B,$stepcount_B,$wafercount_OP,$stepcount_OP,$wafercount_EP,$stepcount_EP,$wafercount_P,$stepcount_P,null,null,'cron');
                }
              //  echo $search_date;
            }
          //  exit;
            $res = 0;
            foreach($arrayData1 as $kk=>$vv) {
                foreach($vv['no_of_wafer'] as $kk1=>$vv1) {
                    if($vv1 !== '') {
                        $res = 1;
                        }
                    }
                }
                if($res == 0) {
                $arrayData1 = $arrayData;
                } 
                else {
                    if(!empty($arrayData) && !empty($arrayData1)){
                        $sumArray = array();
                        foreach ($arrayData1 as $k=>$subArray) {
                            foreach ($subArray as $id=>$value) {
                                foreach($value as $keyy => $valuee) {
                                    $sumArray[$k][$id][$keyy] = $arrayData[$k][$id][$keyy] + $arrayData1[$k][$id][$keyy];
                                }
                            }
                        }
                        $arrayData1 = $sumArray;
                    }
                    else {
                        if(!empty($arrayData))
                        {
                            $arrayData1 = $arrayData;
                        }
                        else {
                            $arrayData1 = $arrayData1;
                        }
                    }
                }
        //print_r($arrayData); exit;
        $cal = array(1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'May', 6 => 'Jun', 7 => 'Jul', 8 => 'Aug', 9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Dec');
        $col = 0;
        $new_col = $col+5;
        $label_col = $col+5;
        if (in_array($user_main_role_id, Configure::read('monthly_graph_access'))) {
        $excel2->createSheet();
        // Add some data to the second sheet, resembling some different data types
        $excel2->setActiveSheetIndex(1);
        // Rename 2nd sheet
        $excel2->getActiveSheet()->setTitle('Graph');
         $styleG = array(
            'alignment' => array(
                'horizontal' => \PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
            ),
            'font'  => array(
                'bold'  => true
            ),
        );
        $styleGraph = array(
            'font'  => array(
                'bold'  => true,
                'size'  => 14,
            ),
            'alignment' => array(
                'horizontal' => \PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
            )
        );
        if($excel2->getActiveSheet()->getTitle() == 'Graph'){

            $excel2->getActiveSheet()->getStyle('A'.$new_col)->applyFromArray($styleG);
            $excel2->getActiveSheet()->getStyle('I'.$new_col)->applyFromArray($styleG);
            
            $excel2->getActiveSheet()->getStyle('B'.$new_col.':E'.$new_col)->applyFromArray($styleG);
            $excel2->getActiveSheet()->getStyle('J'.$new_col.':M'.$new_col)->applyFromArray($styleG);
            $excel2->getActiveSheet()->getStyle('A3')->applyFromArray($styleGraph);
            $excel2->getActiveSheet()->getStyle('I3')->applyFromArray($styleGraph);
            $excel2->getActiveSheet()->getRowDimension('3')->setRowHeight(40);
        }
        $excel2->getActiveSheet()
        ->setCellValue('A3','Wafer Count')
        ->setCellValue('I3','Complexity')
        ->setCellValue('A'.$new_col,"Month")
        ->setCellValue('B'.$new_col,"Blanket")
        ->setCellValue('C'.$new_col,"EP")
        ->setCellValue('D'.$new_col,"Patterned")
        ->setCellValue('E'.$new_col,"ONO Patterned")
        ->setCellValue('I'.$new_col,"Month")
        ->setCellValue('J'.$new_col,"Blanket")
        ->setCellValue('K'.$new_col,"EP")
        ->setCellValue('L'.$new_col,"Patterned")
        ->setCellValue('M'.$new_col,"ONO Patterned");
        $arrayData1 = array_reverse($arrayData1,true);
        $new_col++;
       // print_r($arrayData1); exit;

        foreach($arrayData1 as $month=>$val){
            $countData = $val['no_of_wafer'];
            $complexity = $val['complexity'];
            $com['B'] = $complexity['B']/$countData['B'];
            $com['EP'] = $complexity['EP']/$countData['EP'];
            $com['P'] = $complexity['P']/$countData['P'];
            $com['OP'] = $complexity['OP']/$countData['OP'];
            $month_no =  explode('-',$month);
            $mno = $month_no[0];
            $yno = $month_no[1];
            $month_no1 =  ltrim($mno, "0");
            $excel2->getActiveSheet()
                ->setCellValue('A'.$new_col,$cal[$month_no1].'-'.$yno)
                ->setCellValue('B'.$new_col, $countData['B'])
                ->setCellValue('C'.$new_col, $countData['EP'])
                ->setCellValue('D'.$new_col, $countData['P'])
                ->setCellValue('E'.$new_col, $countData['OP'])
                ->setCellValue('I'.$new_col,$cal[$month_no1].'-'.$yno)
                ->setCellValue('J'.$new_col, round($com['B'],1))
                ->setCellValue('K'.$new_col, round($com['EP'],1))
                ->setCellValue('L'.$new_col, round($com['P'],1))
                ->setCellValue('M'.$new_col, round($com['OP']),1);

                $new_col++;
        }
        }
        $count = count($arrayData1);
        $start = $col+6;
        $end = $col+6+ $count;
    
      //  ->setCellValue('C'.$col, $order['request_id']);
           // echo "<pre>"; print_r(array_reverse($arrayData,true)); exit;
       
        
        
         //  Set the Labels for each data series we want to plot
            //      Datatype
            //      Cell reference for data
            //      Format Code
            //      Number of datapoints in series
            //      Data values
            //      Data Marker
            //echo $label_col; exit;
            // my work
            $dataseriesLabels = array(
                new \PHPExcel_Chart_DataSeriesValues('String', 'Graph!$B$'.$label_col, NULL, 1),   
                new \PHPExcel_Chart_DataSeriesValues('String', 'Graph!$C$'.$label_col, NULL, 1), 
                new \PHPExcel_Chart_DataSeriesValues('String', 'Graph!$D$'.$label_col, NULL, 1),
                new \PHPExcel_Chart_DataSeriesValues('String', 'Graph!$E$'.$label_col, NULL, 1),   
            );
            $dataseriesLabels_com = array(
                new \PHPExcel_Chart_DataSeriesValues('String', 'Graph!$B$'.$label_col, NULL, 1),   
                new \PHPExcel_Chart_DataSeriesValues('String', 'Graph!$C$'.$label_col, NULL, 1), 
                new \PHPExcel_Chart_DataSeriesValues('String', 'Graph!$D$'.$label_col, NULL, 1),
                new \PHPExcel_Chart_DataSeriesValues('String', 'Graph!$E$'.$label_col, NULL, 1),   
            );
            //  Set the X-Axis Labels
            //      Datatype
            //      Cell reference for data
            //      Format Code
            //      Number of datapoints in series
            //      Data values
            //      Data Marker
            $xAxisTickValues = array(
                new \PHPExcel_Chart_DataSeriesValues('String', 'Graph!$A$'.$start.':$A$'.$end, NULL, 4),
                
            );
            $xAxisTickValues_com = array(
                new \PHPExcel_Chart_DataSeriesValues('String', 'Graph!$I$'.$start.':$I$'.$end, NULL, 4),
                
            );
            //  Set the Data values for each data series we want to plot
            //      Datatype
            //      Cell reference for data
            //      Format Code
            //      Number of datapoints in series
            //      Data values
            //      Data Marker
            $dataSeriesValues = array(
                new \PHPExcel_Chart_DataSeriesValues('Number', 'Graph!$B$'.$start.':$B$'.$end, NULL, 4),
                new \PHPExcel_Chart_DataSeriesValues('Number', 'Graph!$C$'.$start.':$C$'.$end, NULL, 4),
                new \PHPExcel_Chart_DataSeriesValues('Number', 'Graph!$D$'.$start.':$D$'.$end, NULL, 4),
                new \PHPExcel_Chart_DataSeriesValues('Number', 'Graph!$E$'.$start.':$E$'.$end, NULL, 4),
            );
            
            $dataSeriesValues_com = array(
                new \PHPExcel_Chart_DataSeriesValues('Number', 'Graph!$J$'.$start.':$J$'.$end, NULL, 4),
                new \PHPExcel_Chart_DataSeriesValues('Number', 'Graph!$K$'.$start.':$K$'.$end, NULL, 4),
                new \PHPExcel_Chart_DataSeriesValues('Number', 'Graph!$L$'.$start.':$L$'.$end, NULL, 4),
                new \PHPExcel_Chart_DataSeriesValues('Number', 'Graph!$M$'.$start.':$M$'.$end, NULL, 4),
            );
            //  Build the dataseries
            $series = new PHPExcel_Chart_DataSeries(
                PHPExcel_Chart_DataSeries::TYPE_BARCHART,       // plotType
                PHPExcel_Chart_DataSeries::GROUPING_STANDARD,   // plotGrouping
                range(0, count($dataSeriesValues)-1),           // plotOrder
                $dataseriesLabels,                              // plotLabel
                $xAxisTickValues,                               // plotCategory
                $dataSeriesValues                               // plotValues
            );
            $series_com = new PHPExcel_Chart_DataSeries(
                PHPExcel_Chart_DataSeries::TYPE_BARCHART,       // plotType
                PHPExcel_Chart_DataSeries::GROUPING_STANDARD,   // plotGrouping
                range(0, count($dataSeriesValues_com)-1),           // plotOrder
                $dataseriesLabels_com,                              // plotLabel
                $xAxisTickValues_com,                               // plotCategory
                $dataSeriesValues_com                               // plotValues
            );
            //  Set additional dataseries parameters
            //      Make it a vertical column rather than a horizontal bar graph
            $series->setPlotDirection(\PHPExcel_Chart_DataSeries::DIRECTION_VERTICAL);
            $series_com->setPlotDirection(\PHPExcel_Chart_DataSeries::DIRECTION_COL);
            //  Set the series in the plot area
           // $ds->setPlotDirection(PHPExcel_Chart_DataSeries::DIRECTION_VERTICAL);
      
            $layout = new \PHPExcel_Chart_Layout();
            $layout->setShowVal(true);
            //$plotarea = new \PHPExcel_Chart_PlotArea($layout, array($ds));
            $plotarea = new \PHPExcel_Chart_PlotArea($layout, array($series));
            $plotarea_com = new \PHPExcel_Chart_PlotArea($layout, array($series_com));
            //  Set the chart legend
            $legend = new \PHPExcel_Chart_Legend(\PHPExcel_Chart_Legend::POSITION_RIGHT, NULL, false);

            $title = new \PHPExcel_Chart_Title('Distribution of Wafer Service Output');
            $yAxisLabel = new \PHPExcel_Chart_Title('Number of wafers');
            $title_com = new \PHPExcel_Chart_Title('Complexity of Pattern Flows');
            $yAxisLabel_com = new \PHPExcel_Chart_Title('Complexity Average Steps/Flow');


            //  Create the chart
            $chart = new \PHPExcel_Chart(
                'chart1',       // name
                $title,         // title
                $legend,        // legend
                $plotarea,      // plotArea
                true,           // plotVisibleOnly
                0,              // displayBlanksAs
                NULL,           // xAxisLabel
                $yAxisLabel     // yAxisLabel
            );
            $chart_com = new \PHPExcel_Chart(
                'chart2',       // name
                $title_com,         // title
                $legend,        // legend
                $plotarea_com,      // plotArea
                true,           // plotVisibleOnly
                0,              // displayBlanksAs
                NULL,           // xAxisLabel
                $yAxisLabel_com     // yAxisLabel
            );
             //  Add the chart to the worksheet

                    $start_graph = $end+2;
                    $end_graph = $end+20;
                    $chart->setTopLeftPosition('A'.$start_graph);
                    $chart->setBottomRightPosition('J'.$end_graph);
                    $excel2->getActiveSheet()->addChart($chart);
                    $chart_com->setTopLeftPosition('L'.$start_graph);
                    $chart_com->setBottomRightPosition('S'.$end_graph);
                    $excel2->getActiveSheet()->addChart($chart_com); 
        
            $style = array(
                'alignment' => array(
                    'horizontal' => \PHPExcel_Style_Alignment::HORIZONTAL_RIGHT,
                )
            );
            if($excel2->getActiveSheet()->getTitle()=="Sheet1"){
            ($type == "Site") ? $excel2->getActiveSheet()->setAutoFilter('A1:Y1') : $excel2->getActiveSheet()->setAutoFilter('A1:Z1');
            }
            $excel2->getActiveSheet()->getStyle("J:Q")->applyFromArray($style);
           // $excel2->getActiveSheet()->setAutoFilter('A1:Y1');
            //$excel2->getActiveSheet()->setAutoFilter('F2:G2');
            
            $excel2->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_PORTRAIT);
            $excel2->getActiveSheet()->getPageSetup()->setFitToHeight(1);
            //$objWriter = \PHPExcel_IOFactory::createWriter($excel2, 'Excel2007');
            $objWriter = IOFactory::createWriter($excel2, 'Xlsx');
            if (in_array($user_main_role_id, Configure::read('monthly_graph_access'))) {
            $objWriter->setIncludeCharts(true);
            }
            $objWriter->save($filePath);

            echo "Total Data Write In file = ".$col; 

            //exit; 

            /*header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment;filename="01.xls"');
            header('Cache-Control: max-age=0');
            $objWriter->save('php://output');*/

            //---Email Code Start Here--->        
            if (file_exists($filePath)) {
                $attachement = $filePath;
            } else {
                $attachement = "";
            }
            //$toarray[] = Configure::read('email.admin_email');
            //$toarray[] = 'dnitesh@teqmavens.com';
            //$toarray[] = Configure::read('email.monthly_report_email');
            if($data['email']) {
                $toarray = explode(',' , $data['email']);
            }
            //print_r($toarray); die();
            $site_url = Configure::read('site_url');
            $template_title = 'Global Wafer Service Monthly Report';
            $template_message = 'Global wafer service monthly report for month '.date('M').". Please find the attachement";
            $template = 'monthly_report';
            if (empty($toarray)) {
                $toarray[] = Configure::read('email.admin_email');  
            } 
            $to = $toarray;
            $variables = array('site_url' => $site_url, 'template_title' => $template_title, 'template_msg' => $template_message);

            $return = $this->Custom->sendEmail($template, $to, $variables, $template_title, $attachement,"",$reportName."MonthlyReport_".$date_var.".xlsx");
       }
    }
    }

    
    public function getSiteCurrencySymbol($id){
       
        $returData = "";
        if($id){
            $this->loadModel('Sites');
            $data = $this->Sites->find()->select(['currency_symbol'])->where(['id' => $id])->hydrate(false)->first();
            if($data){
                $returData = $data['currency_symbol'];
            }
        }
        return $returData;
    }

    function updateDepartmentSso()
    {
        die();
        $this->autoRender = false;
        $this->loadModel('DepartmentMerge');
        $this->loadModel('Users');
        $getdepartments = $this->DepartmentMerge->find()->select(['id','merged_dept_id','new_dept_id','created_by'])->where(['DepartmentMerge.status' => 0])->hydrate(false)->toArray();
        
        if(!empty($getdepartments))
        {
            foreach($getdepartments as $getdepartment)
            {
                $flag_value = "yes";
                $status = ['yes'];   
                $errorStatus = []; 
                $did =  $getdepartment['id'];
                $dept_id = $getdepartment['merged_dept_id'];
                $created_by = $getdepartment['created_by'];
                $allUsers = $this->Users->find()->select(['id','email'])->where(['Users.department' => $dept_id])->hydrate(false)->toArray();
                if(!empty($allUsers))
                {
                    foreach($allUsers as $user)
                    {
                        $email = $user['email'];  
                        $user_id = $user['id'];
                        $url = "http://tehisgws2.us.tel.com/ActiveDirectory/userdetailbykey.ashx?filter=userPrincipalName&value=".$email;
                        $url = "http://localhost/world-wafer/admin/users/temp/".$user_id; 
                        $result = $this->getDataByCurl($url,$user_id);
                        if(!empty($result))
                        {
                           $data = $this->validateDeptData($result,$dept_id,$user_id,$created_by);   
                            if(!empty($data['error'])){
                                $errData = $data['error'];
                                //$this->saveError($errData,$adr_id);
                                array_push($errorStatus, array('common_status' => array('user_id' => "", 'error' => ''),'user_status' => array('user_id' => $user_id, 'error' => $errData)));
                            }
                            if($data['flag'])
                            {
                                array_push($status,$data['flag']);
                            }
                        }
                        else 
                        {
                            $japanurl = "http://tehisgws2.us.tel.com/ActiveDirectory/userdetailbykey-asia.ashx?filter=userPrincipalName&value=".$email;
                            $japanresult = $this->getDataByCurl($japanurl,$user_id);  
                            if(!empty($japanresult)) {
                                
                                $data = $this->validateDeptData($japanresult,$dept_id,$user_id,$created_by);
                                if(!empty($data['error'])){
                                    $errData = $data['error'];
                                    // $this->saveError($errData,$adr_id);
                                    array_push($errorStatus, array('common_status' => array('user_id' => "", 'error' => ''),'user_status' => array('user_id' => $user_id, 'error' => $errData)));
                                }
                                if($data['flag']){
                                    array_push($status,$data['flag']);
                                }
                            }
                            else {
                                //echo "hii"; die();
                                array_push($errorStatus, array('common_status' => array('user_id' => $user_id, 'error' => 'data not found'),'user_status' => array('user_id' => "", 'error' => "")));
                            //    echo "error";
                            //    $this->Flash->error(__('No user record found'));
                            }
                        }
                        
                    }
                }
                        if(!empty($errorStatus))
                        {
                            $errData = json_encode($errorStatus);
                            $this->loadModel('DepartmentMerge');
                            $resData = $this->DepartmentMerge->get($did);
                            $ssoData['errors'] = $errData;
                            $resData = $this->DepartmentMerge->patchEntity($resData, $ssoData);
                            $this->DepartmentMerge->save($resData);   
                        }
           
                     /*   if(!in_array('no',$status))
                        {
                            $id = $getdepartment['id'];
                            $newdata = $this->DepartmentMerge->get($id);
                            $arr['status'] = 1;  
                            $newdata = $this->DepartmentMerge->patchEntity($newdata, $arr);
                            $data = $this->DepartmentMerge->save($newdata); 
                        } */
            }
        } 
    }

        private function validateDeptData($result,$merged_dept_id,$user_id,$created_by = null)
        {
            $this->loadModel('BusinessUnits');
            $this->loadModel('Departments');
            $this->loadModel('Users');
            $userData = isset($result['ssousers1'][0]['Value'])?$result['ssousers1'][0]['Value']:[];
        //    print_r($merged_dept_id); print_r($user_id);
           // print_r($userData); die();
            $flag = "yes";
            $busaveid = "";
            $departid = "";
            $bu_name = "";
            $department_name = "";
            $error = '';
            $returnData = [];
            if (!empty($userData)) 
            {
                foreach($userData as $value)
                {
                     
                    if($value['Key'] == "company"){
                        if(!empty($value['Value']))
                        {
                            echo "Hi";
                        $bu_name = $value['Value'];
                        //    echo $bu_name;
                        }
                        else {
                            echo "bye";
                        $error .= "Company value doesn't exist<br>";
                        }
                    }
                    if($value['Key'] == "department"){
                        if(!empty($value['Value']))
                        {
                        $department_name = $value['Value'];
                        //    echo $bu_name;
                        }
                        else {
                        $error .= "Department value doesn't exist<br>";
                        }
                    }
                    
                } 
                /** Department Id By Department name */

                $deptData = $this->Departments->find()->select([
                'id'
                ])->where([
                'name LIKE' => '%'.$department_name.'%',
                'status IN' => [0, 3]
                ])->first();

                if(isset($deptData['id'])){
                    if($deptData['id'] == $merged_dept_id) {
                    $flag = "no";
                    }
                    else{
                    $departid = $deptData['id'];
                    }
                }
                else 
                {    
                    /** Business Unit Id By Company name */
                    $budata =  $this->BusinessUnits->find()->select(['id'])->where([
                        'name LIKE' => '%'.$bu_name.'%',
                        'status IN' => [0, 3]
                    ])->first();
                    if(isset($budata['id'])){
                        $busaveid = $budata['id'];
                    }
                    /** Add Business Unit By Company name If Not Found In Database */
                    if(empty($busaveid)){
                        $data = array("name" => $bu_name,"abbreviated_name" => $bu_name,"status" => 3);
                        $busaveid = $this->addOrganization($data,$created_by);
                    }   
                        $data = array("name" => $department_name,"abbreviated_name" => $department_name,"business_unit_id" => $busaveid,"successor_flag" => $bu_name."-".$department_name,"status" => 0);
                        $departid = $this->addDepartment($data,$created_by); 
                } 
                if(!empty($departid) && $departid != "") 
                {
                    $users = $this->Users->get($user_id);
                    $ssoData['department'] = $departid;
                    $users = $this->Users->patchEntity($users, $ssoData);
                    $data = $this->Users->save($users); 
                }
            }
            else {
                $error .= "User data not found<br>";
            }
            $returData['flag'] = $flag;
            $returData['error'] = $error;
            return $returData;
        }
        private function getDataByCurl($url,$userid)
        {
           $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, false);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); 
            $result = curl_exec($ch);
            curl_close($ch);
            
            $result = stripslashes($result);
            $result = str_replace(':"[{',':[{',$result);
            $result = str_replace('}]"','}]',$result);
           // $result = str_replace('""','',$result);
           // print_r($result); die();
          
            if($result)
            {
                $this->saveData($result,$userid);
            }
         //   print_r($result); die();
            $result = json_decode($result,true);
            return $result;
        }
        private function saveData($userResponse,$userId){
            
            $this->loadModel('ActiveDirectoryResponse');
            $ssoRes['ssousers1'] = $userResponse;
            $ADR = $this->ActiveDirectoryResponse->newEntity();
            $adrArray['user_id'] = $userId;
        //    $rr = json_encode($ssoRes);
        //    print_r($ssoRes); die();
            $adrArray['response'] = $userResponse;
            $adrArray['created_at'] = date('Y-m-d H:i:s');
            $patched = $this->ActiveDirectoryResponse->patchEntity($ADR, $adrArray);
            $saveData = $this->ActiveDirectoryResponse->save($patched); 
            return $saveData->id;  
        } 
        public function addOrganization($data = null,$created_by = null)
        {  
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
                        $bu_entry = $this->BusinessUnits->patchEntity($bu, $data);
                        
                        $bu_entry->created_by = $created_by;
                        $bu_save = $this->BusinessUnits->save($bu_entry);
                        return $bu_save->id;
                    }
                }
            }
            return 0;
        }
        
        public function addDepartment($data = null,$created_by = null)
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
                        $depart = $this->Departments->patchEntity($department, $data);
                        $depart->created_by = $created_by;
                        $depart->update_note = 'From Cron';
                        $depart->show_history = 1;
                        $depart->history_note = 'From Cron';
                        $depart_save = $this->Departments->save($depart);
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
        function saveError($errData,$adr_id) {
            $this->loadModel('DepartmentMerge');
            $resData = $this->DepartmentMerge->get($adr_id);
            $ssoData['errors'] = $errData;
            $resData = $this->DepartmentMerge->patchEntity($resData, $ssoData);
            $this->DepartmentMerge->save($resData);
        }

        // Gurpreet work, Run sshcontroller to update testserver db from master
    function getDbUpdate() { 

        $this->loadModel('DbUpdateDays');
        $days = $this->DbUpdateDays->find()->select(['id' , 'db_update_date', 'is_enabled'])->hydrate(false)->first();
        $current_date = date('Y-m-d');
        $crondate = date('Y-m-d', strtotime($days['db_update_date']));

        $site_url = Configure::read('site_url');
        if( $days['is_enabled'] == 1 ){ //if checkbox is checked
            if( $current_date == $crondate ){
              
                $url = $site_url.'crone-ssh/testServerDbBackup';
                $crl = curl_init();
                curl_setopt($crl, CURLOPT_URL, $url);
                curl_setopt($crl, CURLOPT_FRESH_CONNECT, true);
                curl_setopt($crl, CURLOPT_RETURNTRANSFER, true);
                
                $response = curl_exec($crl);
                if(!$response){
                  die('Error: "' . curl_error($crl) . '" - Code: ' . curl_errno($crl));
                }
                curl_close($crl);
                // echo $response; 
                // if($response == 'success'){
                    $url = $site_url.'crone-ssh/testServerDbUpdate';
                    $crl = curl_init();
                    curl_setopt($crl, CURLOPT_URL, $url);
                    curl_setopt($crl, CURLOPT_FRESH_CONNECT, true);
                    curl_setopt($crl, CURLOPT_RETURNTRANSFER, true);
                    
                    $response = curl_exec($crl);
                    if(!$response){
                    die('Error: "' . curl_error($crl) . '" - Code: ' . curl_errno($crl));
                    }
                    curl_close($crl);
                    echo $response; die;
              //  }

            }
        }
        echo 'not today';  die;
    }
}

    

