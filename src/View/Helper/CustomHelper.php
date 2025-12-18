<?php
/**
 * Custom Helper
 *
 * For custom theme specific methods.
 *
 * If your theme requires custom methods,
 * copy this file to /app/views/themed/your_theme_alias/helpers/custom.php and modify.
 *
 * You can then use this helper from your theme's views using $custom variable.
 *
 * @category Helper
 * @package  Croogo
 * @version  1.0
 * @author   Fahad Ibnay Heylaal <contact@fahad19.com>
 * @license  http://www.opensource.org/licenses/mit-license.php The MIT License
 * @link     http://www.croogo.org
 */
namespace App\View;

namespace App\View\Helper;
use Cake\Controller\Component;
use Cake\Network\Response;
use Cake\View\Helper;
use Cake\ORM\TableRegistry;
use Cake\Datasource\ConnectionManager;
use Cake\Core\Configure;
use Cake\Routing\Router;
 
class CustomHelper extends Helper {

/**
 * Other helpers used by this helper
 *
 * @var array
 * @access public
 */
    public $helpers = array('Cookie');
    public $components = array('Cookie');
    
    public function modify($str) {
        if($str == "pending_po") {
        return "Pending PO";
        } else {
            return ucwords(str_replace("_", " ", $str));
        }
    }
    
    public function processParams($recipe_ptype) {
        
        if (!empty($recipe_ptype)) {
            $model = TableRegistry::get('ProcessParameters');
            $ptype = $recipe_ptype;
            $processParameter = $model->find()->select(['parameter_name','id'])->where(['ProcessParameters.process_type_id =' => $ptype, 'ProcessParameters.status' => 0])->order(['ProcessParameters.parameter_name'=>'ASC']);
            return $processParameter->hydrate(false)->toArray();
            die;
            
        }
    }
    
    function searchUpdatedStatus($id,$current_site_id,$site_id,$transport_to_site_level,$total_transport_level,$last_transport_site,$status = null,$total_level = null){
        echo $id.'--'.$current_site_id.'--'.$site_id.'--'.$transport_to_site_level.'--'.$total_transport_level.'--'.$last_transport_site.'--'.$status;
        //$current_user = $this->Auth->user();
        //$userid = $current_user['id'];
        $userlogin = $this->request->session()->read('Auth.User');
        //pr($userlogin);
        $userid = $userlogin['id'];
        //$this->loadModel('Orders');
        $Orders = TableRegistry::get('Orders');
        $order = $Orders->get($id);
        $japan_id = Configure::read('japan_id');
        //$this->loadModel('OrderTransportStatus');
        $OrderTransportStatus = TableRegistry::get('OrderTransportStatus');
        $initialStatus = $OrderTransportStatus->getInitialStatus();
        if ($status == "transport_shipping" && $current_site_id != $site_id) {
            // when transport to another site
            if($transport_to_site_level == -1) {
                echo "here";
                $return = 'pending_shipping';
            } else {
                if($transport_to_site_level == $total_transport_level) {
                    if(!in_array($last_transport_site,$japan_id)) {
                        echo "here1";
                        $return = 'pending_shipping';
                    } else {
                        //if(in_array($requestorSite,$japan_id)) {
                        if($isOutsiteJapan == 1) { // check if the site of requestor is outside japan or not
                            echo "here2";
                            $return = 'pending_shipping';
                        } else {
                            if(in_array($requestorSite,$japan_id)) {
                                echo "here3";
                                $return = 'pending_shipping';
                            } else {
                                $initialStatus = $OrderTransportStatus->getInitialStatus();
                                // check if the transport order status is not pending start then sorting order is set to null
                                if($initialStatus['status'] != "pending_start") {
                                    echo "here4";
                                    $return =  $status;
                                } else {
                                    echo "here5";
                                    $return =  $status;                                
                                }
                            }

                        }
                    }
                } else {                
                    $initialStatus = $OrderTransportStatus->getInitialStatus();
                    // transported for the first time and engg is assigned
                    if($order['status_of_current_site_id'] == NULL && $order['engineer_in_charge'] != null) {
                        echo "here6";
                        $return =  $status;                    
                    }
                    else {
                        if($initialStatus['status'] == "pending_start") {
                            echo "here7";
                            $return =  $status;
                        }
                        else {                  
                            echo "here8";      
                            $return =  $status;
                        }
                    }
                }
            }
        }   else if ($status == "transport_shipping" && $current_site_id == $site_id) {
            // when transport to parent site
            if($transport_to_site_level == $total_transport_level) {
                echo "here9";
                $return = 'pending_shipping';
            }
            else {
                //echo $current_site_id; echo $last_transport_site; die();                
                $initialStatus = $OrderTransportStatus->getInitialStatus();
                if($order['status_of_current_site_id'] == NULL && $order['engineer_in_charge'] != null) {
                    echo "here10";
                    $return =  $status;                    
                }
                else {
                    if($initialStatus['status'] != "pending_start") {
                        echo "here11";
                        $return =  $status;
                    } else {
                        echo "here12";
                        $return =  $status;
                    }
                }
            }

        }   else if($transport_level > 0 || $transport_level  == -1){
            $sortCount = $this->getPriorityCount();
            // when     child site status changes
            echo "here13";
            $return =  $status;
        }   else{
            echo "hureee";
        }
        echo "i am here";
        echo $return;
        return $return;
    }

    public function getSites(){        
        $Sites = TableRegistry::get('Sites');
        $sites =  $Sites->find('list', ['keyField' => 'id', 'valueField' => function($row) { return $row['site_name'];}])->where(['status' => 0])->order(['Sites.site_name' => 'asc'])->hydrate(false)->toArray();
        return $sites;
    }
    public function getTotalWaferCount($pname,$major = null,$minor = null ){
        $swSampleRequest = TableRegistry::get('SampleWafer.SwSampleRequests');
        $condition = array();
        $conn = ConnectionManager::get('default');
        $condition['project_name'] =  $pname;
        if($minor !== null) {
            $sql_postpone = 'SELECT * FROM sw_sample_requests s LEFT JOIN sw_documents d ON d.sample_id=s.id WHERE s.project_name = '.$pname.'  AND s.group_no = '.$major.'  AND s.version_no = '.$minor.'   AND d.active_status = 0 AND s.shipped_wafer_count IS NOT NULL';
            $condition['group_no'] = $major;
            $condition['version_no'] = $minor;
        }
        else if($major !== null) {
            $sql_postpone = 'SELECT * FROM sw_sample_requests s LEFT JOIN sw_documents d ON d.sample_id=s.id WHERE s.group_no = '.$major.'  AND s.project_name = '.$pname.'  AND d.active_status = 0 AND s.shipped_wafer_count IS NOT NULL';
            $condition['group_no'] = $major;
        }
        // else {
        //     $sql_postpone = 'SELECT * FROM sw_sample_requests s LEFT JOIN sw_documents d ON d.sample_id=s.id WHERE s.project_name = "'.$pname.'"  AND d.active_status = 0  AND s.shipped_wafer_count IS NOT NULL';
        // }

        
        // echo $sql_postpone; exit;
        // $stmt = $conn->execute($sql_postpone);
        // $myArray = $stmt->fetchAll('assoc');

        $myArray = $swSampleRequest->find()->contain(['SwDocuments'=> function($q) {
            return $q->select(['sample_id','shipment_wafer_count'])->where(['SwDocuments.active_status' => 0]);
        }])->where($condition)->where([])->hydrate(false)->toArray();
       // $myArray = $swSampleRequest->find()->select(['shipped_wafer_count'])->where($condition)->where(['shipped_wafer_count IS NOT NULL'])->hydrate(false)->toArray();
        $sumArray = 0;
        if(!empty($myArray)) {
            foreach ($myArray as $k=>$subArray) {
                $shippedCount = 0;
                $cc = 0;
                if(!empty($subArray['sw_documents'])) {
                    $rr = array_column($subArray['sw_documents'],'shipment_wafer_count');
                    $cc =   array_sum($rr);
                   
                }

              $shippedCount =  isset($subArray['shipped_wafer_count']) ? $subArray['shipped_wafer_count'] + $cc : $cc;
                $sumArray += $shippedCount;
            }
        }
       
      //  $count = (isset($sumArray[0]['shipped_wafer_count'])) ? $sumArray['shipped_wafer_count'] :0;
       
       // $tcount = $cc + $count;
    // echo $sumArray; exit;
        return $sumArray;
        //echo "<pre>"; print_r($sumArray); exit;
    }

    function getRouteIdData($pname,$major = null){
        $condition['project_name'] =  $pname;
        $condition['group_no'] = $major;
        //$condition['status'] = 'released_to_gws';
        $condition['is_deleted'] = 0;
        $count =  0;
        $data = array();
        $swSampleRequest = TableRegistry::get('SampleWafer.SwSampleRequests');
        $myArray = $swSampleRequest->find()->select(['id','route_id'])->where($condition)->where(['route_id IS NOT NULL'])->hydrate(false)->toArray();
       
        if(!empty($myArray)) {
            $count =  count($myArray);
        }
        $data['count'] = $count;
        $data['route_id'] = '';
        if($count == 1) {
            $data['route_id'] = $myArray[0]['route_id'];
        }
        // print_r($data); 
            return $data;
        
    }
    function convertSeconds($seconds){
        //pr($seconds);
        $dt1 = new \DateTime("@0");
        $dt2 = new \DateTime('@' . $seconds * 60);
        //return $dt1->diff($dt2)->format('%a days, %h hours, %i minutes and %s seconds');
        $days = $dt1->diff($dt2)->format('%a');
        $hours = $dt1->diff($dt2)->format('%h');
        $minutes = $dt1->diff($dt2)->format('%i');
        $return = '';
        if($days != '0'){
            $return .= $days.'<span>Day</span> '; 
        }
        if($hours != '0'){
            $return .= $hours.'<span>Hour</span> '; 
        }
        if($minutes != '0'){
            $return .= $minutes.'<span>Minute</span> '; 
        }
        //return $dt1->diff($dt2)->format('%a Days, %h Hours, %i Minutes');
        return $return;
    }
    function convertSecondsGraph($seconds){
           
            $dt1 = new \DateTime("@0");
            $dt2 = new \DateTime('@' . $seconds * 60);
            //return $dt1->diff($dt2)->format('%a days, %h hours, %i minutes and %s seconds');
            $days = $dt1->diff($dt2)->format('%a');
            $hours = $dt1->diff($dt2)->format('%h');
            $minutes = $dt1->diff($dt2)->format('%i');
           // $return = '';
         //  echo $days;  echo "++"; echo "<br>";
            if($days != '0'){
                $return = $days; 
            }
            // if($hours != '0'){
            //     $return .= $hours.'<span>Hour</span> '; 
            // }
            // if($minutes != '0'){
            //     $return .= $minutes.'<span>Minute</span> '; 
            // }
            //return $dt1->diff($dt2)->format('%a Days, %h Hours, %i Minutes');
          //  echo $return; echo "--";
            return $return;
        }
    /*public function langSettings($str,$setlanguage) {
        $dayobj = TableRegistry::get('LanguageSettings');
        $lang_record = $dayobj->find()->where(['language_variable'=>$str])->hydrate(false)->first();
        return $lang_record[$setlanguage];
    }*/
    
    public function getLatestHistoryRecordId($id,$key,$model,$plugin=null,$con = null){
        $model = ($plugin) ? $plugin.'.'.$model : $model;
        $model = TableRegistry::get($model);
       // echo $con; exit;
        if($con) {
            $all_data = $model->find('list',['keyField' => ' ','valueField' => 'id'])->select(['id'])->where([$key => $id,$con => 1])->order(['id' => 'DESC'])->limit(2)->hydrate(false)->toArray();
        }
        else{
            $all_data = $model->find('list',['keyField' => ' ','valueField' => 'id'])->select(['id'])->where([$key => $id])->order(['id' => 'DESC'])->limit(2)->hydrate(false)->toArray();
        }
        
        if(!empty($all_data) && count($all_data) > 1){
            return $all_data[1];
        }else{
            return false;
        }
        
    } 
    
    public function checkProcessingCompleteDate($order){
        $processing_complete_date_by_status = '--';
        if(!empty($order['order_history_new'])){
            $processing_complete_date_by_status = $order['order_history_new'][0]['created'];
        } else if(!empty($order['order_history'])){
            //echo "hello".$completedatebyhistory1[0]['order_id'].'<br>';
            $processing_complete_date_by_status = $order['order_history'][0]['created'];
        }
        return $processing_complete_date_by_status;
    }
    
    public function messageCount()
    {
        $conn = ConnectionManager::get('default');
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
        
        $usergroups = $conn->execute("select id from `groups` where json_search(members, 'one', '".$userid."') is not null");

        $usergroups = $usergroups ->fetchAll('assoc');
        $allusergroups = ['0'];
        foreach($usergroups as $usergroup){
            //pr($usergroup);
            $allusergroups[] = $usergroup['id'];
        }
        
        $messages = $dayobj->find('all',['contain' => ['Orders','Groups'] ])->where(['Messages.id NOT IN' => $messageReadStatus,'or' =>(['Orders.created_by' => $userid,'Orders.engineer_in_charge' => $userid,'Orders.engineer_in_charge IS NULL','Groups.id IN' => $allusergroups]) , 'Messages.id >' => 401,'Messages.sender_id !=' => $userid])->order(['Messages.id' =>  'desc'])->hydrate(false)->toArray();
        //$messages = array();
        $msgCount = count($messages);
        return $msgCount;
        //return 1;
    }
    
    public function messageTotalCount()
    {
        $conn = ConnectionManager::get('default');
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
        $messageReadStatus = $messageReadStatus->find()->select(['message_id'])->where(['read_by ' => $userid])->hydrate(false)->toArray();
        
        $allmessageReadStatus = array();
        if(!empty($messageReadStatus)){
            foreach($messageReadStatus as $messageReadStatu){
                $allmessageReadStatus[] = $messageReadStatu['message_id'];
            }
        }
        //SELECT * FROM `messages` join `orders` on orders.id = messages.order_id where messages.is_read = 0 AND orders.created_by = 3
        
        $usergroups = $conn->execute("select id from `groups` where json_search(members, 'one', '".$userid."') is not null");

        $usergroups = $usergroups ->fetchAll('assoc');
        $allusergroups = ['0'];
        foreach($usergroups as $usergroup){
            //pr($usergroup);
            $allusergroups[] = $usergroup['id'];
        }
        //pr($allusergroups);
        //$allusergroups = implode(',', $allusergroups);
        
        $messages = $dayobj->find('all',['fields' =>['id' => 'Messages.id','order_id' => 'Messages.order_id','group_id' => 'Messages.group_id','request_id' => 'Orders.request_id','message' => 'Messages.message','sender_id' => 'Messages.sender_id','sender_name' => 'CONCAT(Users.first_name," ",Users.last_name)','created' => 'Messages.created_on'],'order' => ['id' => 'DESC'],'contain' => ['Orders','Users','Groups']])->where(['Messages.id >' => 401,'or' =>(['Orders.created_by' => $userid,'Orders.engineer_in_charge' => $userid,'Orders.engineer_in_charge IS NULL','Groups.id IN' => $allusergroups]) ,'Messages.sender_id !=' => $userid])->order(['Messages.id' =>  'desc'])->hydrate(false)->toArray();
        //$messages = array();
        //pr($messages);
        $msgCount = array();
        
        $msgCount = [$messages,$allmessageReadStatus];
        
        return $msgCount;
    }
    
    public function siteurl(){
        $requestUri = explode('/',$_SERVER['REQUEST_URI']);
        $folder = $requestUri[1];
        if(!empty($folder) && $folder == "admin" ){
            $siteurl = 'http://'.$_SERVER['HTTP_HOST'].'/';
        }else{
            $siteurl = 'http://'.$_SERVER['HTTP_HOST'].'/'.$folder.'/';
        }
        
        return $siteurl;
    }
    
    public function homeurl()
    {
        $requestUri = explode('/',$_SERVER['REQUEST_URI']);
        $folder = $requestUri[1];
        $siteurl = 'http://'.$_SERVER['HTTP_HOST'].'/';
        return $siteurl;
    }
    
    public function notificationsCount() //data
    { 
        $user_main_role_id = $this->request->session()->read('user_main_role_id');
        $userlogin = $this->request->session()->read('Auth.User');
        $userid = $userlogin['id'];
        $userroleid = $user_main_role_id;
        $userEmail = $userlogin['email'];
        $approval_email_billback = Configure::read('email.approval_email_billback');
        $notification = TableRegistry::get('Notifications');
        $notification_read = TableRegistry::get('NotificationReadStatus');
        $notification_read = $notification_read->find()->select(['notification_id'])->where(['read_by ' => $userid]);
        // pr($notification_read); die;
        $options = array();
        $options['Notifications.created_by !='] = $userid;
        if($userroleid != 1){
            if($userEmail == $approval_email_billback[0]){
                
            }else{
                $options['Users.business_unit'] = $userlogin['business_unit'];
            }
            //$options['Users.business_unit'] = $userlogin['business_unit'];
            $options['Notifications.action !='] = 'new_account';
            $options['Notifications.action !='] = 'tool_update';
        }
        //$options['NotificationReadStatus.read_by !='] = $userid;
        if($userroleid == 3)
        {
            $options['Orders.created_by'] = $userid;
        }
        
        $options['Notifications.id NOT IN'] = $notification_read;
        $notifications = $notification->find('all',['limit' => 10])->contain(['Users','NotificationReadStatus','Orders','Tools','Recipes'])->where(array('AND' => $options))->order(['Notifications.id' =>  'desc'])->hydrate(false)->toArray(); 
        if(count($notifications) == 0)
        {
         $othroptions = array();
         $othroptions['Notifications.created_by !='] = $userid;
         $othroptions['Users.business_unit'] = $userlogin['business_unit'];
         $notifications = $notification->find('all',['limit' => 10])->contain(['Users','Orders'])->where(array('AND' => $othroptions))->order(['Notifications.id' =>  'desc'])->hydrate(false)->toArray();  
        }
        
        return $notifications;
    }
        //notifications for sample request
    public function notificationsCountSw() {

        $userlogin = $this->request->session()->read('Auth.User');
        $notifications = [];
        $userid = $userlogin['id'];
        $userroleid = $this->request->session()->read('user_main_role_id');
        $notification = TableRegistry::get('Notifications');
        $notification_read = TableRegistry::get('NotificationReadStatus');
        $swSampleRequest = TableRegistry::get('SwSampleRequests');
        $notification_read = $notification_read->find()->select(['notification_id'])->where(['read_by ' => $userid]);

        //Get logged_in engineer_in_charge
        $swSampleRequests = $swSampleRequest->find()->select(['id'])->where(['engineer_in_charge' => $userid])->hydrate(false)->toArray();

        $sample_request_id = array();
        if(count($swSampleRequests) > 0 ){
            foreach($swSampleRequests as $swSampleRequest){
                $sample_request_id[] = $swSampleRequest['id'];
            }

            $notifications = $notification->find('all', ['limit' => 10])->contain(['Users', 'NotificationReadStatus'])->where(['Notifications.action' => 'add_sample_request','Notifications.sample_id IN' =>  $sample_request_id,'Notifications.id NOT IN' => $notification_read])->order(['Notifications.id' => 'desc'])->hydrate(false)->toArray();


        }
        return $notifications;
    }

    //notification counting - Sample request
    public function notificationsTotalCountSw()
    {
        $notifications = [];
        $userlogin = $this->request->session()->read('Auth.User');
        $userid = $userlogin['id'];
        $userroleid = $this->request->session()->read('user_main_role_id');
        $notification = TableRegistry::get('Notifications');
        $notification_read = TableRegistry::get('NotificationReadStatus');
        $swSampleRequest = TableRegistry::get('SwSampleRequests');
        $notification_read = $notification_read->find()->select(['notification_id'])->where(['read_by ' => $userid]);

        //Get logged-in engineer_in_charge user
        $swSampleRequests = $swSampleRequest->find()->select(['id'])->where(['engineer_in_charge' => $userid])->hydrate(false)->toArray();

        $sample_request_id = array();
        if(count($swSampleRequests) > 0 ){
            foreach($swSampleRequests as $swSampleRequest){
                $sample_request_id[] = $swSampleRequest['id'];
            }

            $notifications = $notification->find('all', ['limit' => 10])->contain(['Users', 'NotificationReadStatus'])->where(['Notifications.action' => 'add_sample_request','Notifications.sample_id IN' =>  $sample_request_id,'Notifications.id NOT IN' => $notification_read])->order(['Notifications.id' => 'desc'])->hydrate(false)->toArray();


        }
        return $notifications;

    }
    public function notificationsTotalCount() //counting
    {
        
        $userlogin = $this->request->session()->read('Auth.User');
        $userid = $userlogin['id'];
        $approval_email_billback = Configure::read('email.approval_email_billback');
        $userroleid = $this->request->session()->read('user_main_role_id');
        $userEmail = $userlogin['email'];
        $notification = TableRegistry::get('Notifications');
        $notification_read = TableRegistry::get('NotificationReadStatus');
        $notification_read = $notification_read->find()->select(['notification_id'])->where(['read_by ' => $userid]);
        // pr($notification_read->hydrate(false)->toArray()); die;
        $options = array();
        $options['Notifications.created_by !='] = $userid;
        $options['Notifications.id NOT IN'] = $notification_read;
        //$options['NotificationReadStatus.read_by !='] = $userid;
        if($userroleid != 1){
            if($userEmail == $approval_email_billback[0]){
                
            }else{
                $options['Users.business_unit'] = $userlogin['business_unit'];
            }
            //$options['Users.business_unit'] = $userlogin['business_unit'];
            $options['Notifications.action !='] = 'new_account';
            $options['Notifications.action !='] = 'tool_update';
        }
        //pr($options);
        //die();
        if($userroleid == 3)
        {
            $options['Orders.created_by'] = $userid;
        }
        //pr($options);
        //$notifications = $notification->find('all')->contain(['Users','NotificationReadStatus','Orders'])->where(array('AND' => $options))->order(['Notifications.id' =>  'desc'])->hydrate(false)->toArray();
        $notifications = $notification->find('all')->contain(['Users','NotificationReadStatus','Orders'])->where(array('AND' => $options))->order(['Notifications.id' =>  'desc'])->count();
        return $notifications;
        //return 1;
    }
    

    public function organizations()
    {
        $notification = TableRegistry::get('BusinessUnits');
        $bu_abbr = $notification->find('list',['keyField' => 'id','valueField'=>'name'])->where(['status'=>0])->order(['BusinessUnits.name' => 'asc']);          
        return $bu_abbr->toArray(); 
    }
    public function changeStatusPermission($id)
    {
        $orderdetails = TableRegistry::get('OrderDetails');
        $recipes = TableRegistry::get('Recipes');
        $order_detail = $orderdetails->find()->where(['order_id' => $id])->hydrate(false)->toArray();
        $permission = 0; // 0 can change the status
        if(!empty($order_detail))
        {
            foreach($order_detail as $order)
            {
                if($order['recipe_id'] == 0  && $order['order_recipe_type'] == 0)
                {
                    $permission = 1;
                }
                if($order['recipe_id'] != 0)
                {
                    $recipe_detail = $recipes->get(['id' => $order['recipe_id']]);
                    if($recipe_detail->status == 3)
                    {
                         $permission = 1;
                    }
                }
                
            }
        }
        return $permission;

    }
    
    public function uploadRecipeCsv(){
        
    }
    
    public function langtextSettings($strs , $settextlanguage){
        $input = fopen(ROOT.'/language_settings.csv', 'r');  //open for reading 
        //pr($strs); pr($settextlanguage); die;
        $help_eng = '';
        while( false !== ( $data = fgetcsv($input) ) )

        {  //read each line as an array
            if(isset($data[1])){
                if ($data[1] == $strs) 
                {

                    $help_eng = (!empty($data[4])) ? '<div class="help-tip"><p>'.$data[4].'</p></div>' : "";
                    $help_japp = (!empty($data[5]))  ? '<div class="help-tip"><p>'.$data[5].'</p></div>' : "";
               }
            }
        }
        //close both files
        fclose( $input );
        if($settextlanguage == 'lang_eng')
        {
             $langvals = $help_eng;
        }
        else
        {
            $langvals = $help_japp;
        }
        return $langvals;
    }

    public function getLangHelpTextSettings($strs , $settextlanguage){
        $input = fopen(ROOT.'/language_settings.csv', 'r');  //open for reading 
        //pr($strs); pr($settextlanguage); die;
        while( false !== ( $data = fgetcsv($input) ) )

        {  //read each line as an array
            if(isset($data[1])){
                if ($data[1] == $strs) 
                {

                    $help_eng = (!empty($data[4])) ? $data[4] : "";
                    $help_japp = (!empty($data[5])) ? $data[5] : "";
               }
            }
        }
        //close both files
        fclose( $input );
        if($settextlanguage == 'lang_eng')
        {
             $langvals = $help_eng;
        }
        else
        {
            $langvals = $help_japp;
        }
        return $langvals;
    }

    public function langSettings($str , $setlanguage){
        $engval = $japval = $str;
        $input = fopen(ROOT.'/language_settings.csv', 'r');  //open for reading        
        while( false !== ( $data = fgetcsv($input) ) ){  //read each line as an array
            //pr($data);    
            if(isset($data[1])){
               if ($data[1] == $str) {
                    $engval = $data[2];
                    $japval = $data[3];
               } 
            }
            
        }
        //close both files
        fclose( $input );
        if($setlanguage == 'lang_eng'){
            $langval = $engval;
        }else{
            $langval = $japval;
        }
        return $langval;
    }

    public function check_measurement($measurement_type_id){
        if(!empty($measurement_type_id)){
           $MeasurementTypeValues = TableRegistry::get('MeasurementTypeValues');
             $measure_vals = $MeasurementTypeValues->find('all', ['conditions' => ['MeasurementTypeValues.measurement_type_id' => $measurement_type_id]])->hydrate(false)->toArray();
             return $measure_vals;
        }
    }
    
    public function getParamValuesForSynonyms($ptype,$processPram) {
        $SynonymValues = TableRegistry::get('SynonymValues');
        $arr = array();
        $syno_vals = $SynonymValues->find()->contain(['Synonyms'])->group(['parameter_values_id'])->where(['SynonymValues.process_type_id' => $ptype,'SynonymValues.parameter_id' => $processPram,'Synonyms.status' => 0,'SynonymValues.parameter_values_ids IS NOT' => NULL])->hydrate(false)->toArray();
        if(!empty($syno_vals)) {
            foreach($syno_vals as $synVal) {
                $sarray = explode(',',$synVal['synonym_name']);
                array_push($sarray,$synVal['parameter_values_id']);
                foreach($sarray as $pvid) {
                    $paramValueData = $this->getParamValueData($pvid);
                    $arr[$paramValueData['id']] = trim($paramValueData['parameter_value']);
                }
            }
        }
            return $arr;
    }
    function querySort ($x, $y) {
        return strcasecmp($x['value'], $y['value']);
    }
    public function getParamValuesDropdown($processPramValuess,$synonymsArray) {
        $svalues = array();
        $value_array = array();
        foreach ($processPramValuess as $processPramValues) {
                //if(in_array($processPramValues['parameter_value'],$synonymsArray)) {
            if(!empty($synonymsArray)) {
                if(($key = array_search(trim($processPramValues['parameter_value']), $synonymsArray)) !== false) {
                    unset($synonymsArray[$key]);
                }
            }
            //}
            $svalues[$processPramValues['id']] = array('value' =>$processPramValues['parameter_value'], 'unit' => $processPramValues['measurement_unit']);
            // old functionality
            /*if(count($processPramValues['synonym_values'])> 0 ) {
                foreach($processPramValues['synonym_values'] as $synonym_value){
                    if(!in_array($synonym_value['synonym_id'],$sval)) {
                        array_push($sval,$synonym_value['synonym_id']);
                        $value_array[$synonym_value['synonym_name']][] = $processPramValues['id'].'_'.$synonym_value['id'];
                    }
                    else {
                        $value_array[$synonym_value['synonym_name']][] = $processPramValues['id'].'_'.$synonym_value['id'];
                    }
                }
                
            }*/
        // old functionality
        }
        if(!empty($synonymsArray)) {
            foreach($synonymsArray as $k => $sArr) {
                $paramValueData = $this->getParamValueData($k);
                $svalues[$paramValueData['id']] = array('value' =>$paramValueData['parameter_value'], 'unit' => $paramValueData['measurement_unit']);
            }
        }

        
        foreach($value_array as $key1=>$val1) {
            $res = implode(',',$val1);
            $svalues[$res] = array('value' => $key1);
        }
        // BOC sorting array by value
        foreach($svalues as $key=>$value){
            $svalues[$key]['key'] = $key;
        }
        usort($svalues, 'self::querySort');
        foreach($svalues as $unusedkey => $value){
            $key = $value['key'];
            $svalues[$key] = $value;
            unset($svalues[$unusedkey]);
        }
        // EOC - sorting array by value
        return $svalues;
    }

    public function compareASCII($a, $b) {
        die();
        $at = iconv('UTF-8', 'ASCII//TRANSLIT', $a);
        $bt = iconv('UTF-8', 'ASCII//TRANSLIT', $b);
        return strcmp($at, $bt);
    }
    public function getParamValueData($id) {
        $ParamValues = TableRegistry::get('ProcessParameterValues');
        $param_vals = $ParamValues->get($id);
        //print_r($syno_vals); exit;
            return $param_vals;
    }
    
  public function get_next($array, $key) {
       $currentKey = key($array);
       while ($currentKey !== null && $currentKey != $key) {
           next($array);
           $currentKey = key($array);
       }
       next($array);
       return key($array);
    }
    
    public function getCurrentUser($id = null)
    {
        if(!empty($id)){
        $user = TableRegistry::get('Users');
        $user = $user->get($id);          
        return $user->toArray();
        }
    }
    
    public function getProcessTypes($ids = null)
    {
        if($ids != ''){
        $ids = explode(",",$ids);
        $process_type = TableRegistry::get('ProcessType');
        $ptypes = $process_type->find('list', ['valueField' => 'process_type'])->where(['ProcessType.id IN' => $ids]);          
        $ptypes = $ptypes->hydrate(false)->toArray();
        $result = array();
        array_walk($ptypes, function (&$value,$key) use (&$result) {
            $splitted = explode("=",$value);
            $result[] = $splitted[0];
        });
        $result = implode(",",$result);
        return $result;
        }
        return false;
    }
    
    public function getSiteCurrencySymbol($id){
       
        $returData = "";
        if($id){
            $site = TableRegistry::get('Sites');
            $data = $site->find()->select(['currency_symbol'])->where(['id' => $id])->hydrate(false)->first();
            if($data){
                $returData = $data['currency_symbol'];
            }
        }
        return $returData;
    }

     public function get_user_permission() {
        $userlogin = $this->request->session()->read('Auth.User');
        $userid = $userlogin['id'];
        $userArray = array();
       // $this->loadModel('ChangePermission');
        $permission = TableRegistry::get('ChangePermission');
        $data = $permission->find()->where(['user_id'=>$userid])->first();
        if(!empty($data))
        {
            $userArray = $data;
        }
        return $userArray;

    } 


    function old_request_ids($data){
        $html = '';
        if(!is_null($data) && trim($data)!=''){
            $data_array = explode(',',trim($data));
            $data_array = array_reverse($data_array);
            $row_count = count($data_array);
            $div_height = 25+($row_count*21);
            $txt = '';
            foreach($data_array as $k=>$v){
                $txt .= '&bull; '.$v.'<br>';
            }
             
            $html .= '<a class="" style="margin-left:0px; float:none!important" data-toggle="popover" data-placement="auto" data-container="body" data-trigger="hover" data-title="Previous Request IDs" data-html="true" data-content="'.$txt.'">';
            $html .= '<i class="fa fa-usb  fa-rotate-270 text-info"></i>';            
            $html .= '</a>';
         } 
         return $html;
    }


     

    /** Import Log grid */
        function import_log_grid($module,$linkData,$header_text,$is_new_import = 0){
            $FullPath = WWW_ROOT.'import-log-files/'.$module.'/';
            $ImportLogs = TableRegistry::get('ImportLogs');
            $AllData = $ImportLogs->find('all')->contain(['RollBackUser'])->where(['import_module'=>$module,'ImportLogs.status' => 0])->order(['created_at'=>'desc']);
            //$AllData = $ImportLogs->find('all')->where(['import_module'=>$module])->order(['created_at'=>'desc']);
             
            $html = '<div class="table-responsive"><table class="footable table table-striped table-bordered table-hover m-t-md" data-page-size="15">';
            $html .= '<thead>';
            $html .= '<tr>';
            //$html .= '<th scope="col" data-sort-ignore="true">'.$header_text['sr_no'].'</th>';
            $html .= '<th scope="col" data-sort-ignore="true">'.$header_text['sheet_name'].'</th>';
            $html .= '<th scope="col" data-sort-ignore="true">'.$header_text['uploaded_at'].'</th>';
            $html .= '<th scope="col" data-sort-ignore="true">'.$header_text['actions'].'</th>';
            $html .= '</tr>';
            $html .= '</thead>';
            $html .= '<tbody>';

            $roll_back_btn ='';
            foreach($AllData as $k=>$v){
                $rollBackAction = $is_new_import==1?'rollBackSheetData':'rollBackSheet';
                $roll_back_link = Router::Url(['controller'=>$linkData['controller'],'action' => $rollBackAction,$v->id],true);
                $onclick_event = "proceed_rollback('".$roll_back_link."');";
                if($v->is_rolled_back==1){
                //if(0==1){
                    $roll_back_btn = '<a href="#" class="tp" title="Rollback by '.$v->Users->first_name.' '.$v->Users->last_name.' at '.date('d-M-Y',strtotime($v->rolled_back_at)).'">&nbsp;&nbsp;<i class="fa fa-info"></i>&nbsp;&nbsp;</a>';
                }
                else if ($v->is_rolled_back==2) {
                    $roll_back_btn = '<a href="#" class="tp" title="Automatically rollbacked as the previous import was rollbacked">&nbsp;&nbsp;<i class="fa fa-info"></i>&nbsp;&nbsp;</a>';
                }
                else{
                    if($module != 'order_documents' && $module != 'recipes' && $module != 'business_unit' && $module != 'synonym' && $module != 'process_parameter_values'){
                        $roll_back_btn = '<a href="javascript:void()" title="Rollback sheet" onclick="'.$onclick_event.'"><i class="fa fa-undo"></i></a>';
                    }
                    else {
                        $roll_back_btn = '<a href="#" class="rollbackbtn" title="Rollback sheet" data-mod = "'.$module.'" data-link = "'.$roll_back_link.'" data-id = "'.$v->id.'"><i class="fa fa-undo"></i></a>';
                    }
                }
                $imageFullPath =  $FullPath.$v->file_name;
                if(file_exists($imageFullPath)){ 
                    $anchorLink = 'href="'.Router::Url('/',true).'import-log-files/'.$module.'/'.$v->file_name.'" title="Download import file" download="'.$v->sheet_name.'"';
                }else{
                    $anchorLink = 'href="javascript:void(0)" title="File not available" style="color:red;" onclick="alert(&quot;File not available&quot;)"';
                }
                $ViewLink = Router::Url(['controller'=>$linkData['controller'],'action' => $linkData['action'],$v->id]);
                $html .= '<tr>';
                //$html .= '<td>'.($k+1).'</td>';
                $html .= '<td>'.$v->sheet_name.'</td>';
                $html .= '<td>'.$v->created_at.'</td>';
                $html .= '<td data-id = "'.$v->id.'" data-link = "'.$roll_back_link.'">
                            <a '.$anchorLink.'><i class="fa fa-download"></i></a>
                            <a href="'.$ViewLink.'" title="View import data"><i class="fa fa-eye"></i></a>
                            '.$roll_back_btn.'
                          </td>';
                $html .= '</tr>';
            }
            
            $html .= '</tbody>';
            $html .= '<tfoot>
                        <tr>
                            <td colspan="12">
                                <ul class="pagination pull-right"></ul>
                            </td>
                        </tr>
                        </tfoot>';
            $html .= '</table></div>';
            $html .= '<script>
                    $(document).ready(function () {
                        $(".footable").footable();
                    });
                    function proceed_rollback(link){
                        
                        swal({
                                    text: "Are you sure to rollback the sheet?",
                                    icon: "info",
                                    buttons: true,
                                })
                                .then(function(willChange){
                                    if (willChange) {
                                        window.location.href = link; 
                                    } 
                                });
                    }
                    </script>';

            return $html;

        }

    /** //Import Log grid */
    // SOC multi site
    function multiSiteStatuses($opt,$sitename,$transport_to="",$has_process_qual){
        //echo "<pre>"; print_r($opt);
        $userlogin = $this->request->session()->read('Auth.User');
        $userroleid = $this->request->session()->read('user_main_role_id');
        if(in_array($userroleid, Configure::read('cancelled_order_access_multisite'))){
            $multisite_initial_statuses =  ($has_process_qual == 0) ? Configure::read('multisite_initial_statuses_sa') : Configure::read('multisite_initial_statuses_wse_sa') ;
             $transport_shipping_after =  Configure::read('transport_shipping_after_sa');
        }
        else {
            $multisite_initial_statuses =  ($has_process_qual == 0) ? Configure::read('multisite_initial_statuses') : Configure::read('multisite_initial_statuses_wse') ;
             $transport_shipping_after =  Configure::read('transport_shipping_after');
        }
       
        $transport_shipping =  Configure::read('transport_shipping');
        foreach($opt as $key=>$value){
            //$multiSiteStatuses[$key] = $value;
            if(in_array($key,$multisite_initial_statuses)){
                $sitename1 = ($key == 'cancelled_order') ? '' : ($sitename!=''?" ( ".$sitename." )":'');
                $multiSiteStatuses[$key] = $value. $sitename1;
            }
            if($key==$transport_shipping_after){
                $multiSiteStatuses['transport_shipping'] = $transport_shipping." ( ".$transport_to." )";
            }
            
        }
        if(in_array($userroleid, Configure::read('cancelled_order_access_multisite'))){
            $v = $multiSiteStatuses['cancelled_order'];
            unset($multiSiteStatuses['cancelled_order']);
            $multiSiteStatuses['cancelled_order'] = $v;
        }
        return $multiSiteStatuses;
    }
    function multiSiteChildStatuses($sitename,$transport_to="",$orderStatus, $statusList,$has_recipe = null,$current_site_status = null,$transport_level = null ){
        $opt = [];
        $ini_status = [];
      //  echo $orderStatus; exit;
        $orderTransportStatus = TableRegistry::get('OrderTransportStatus');
        $statuses = $orderTransportStatus->find()->where(['status_for_site'=>0])->order(['sequence' => 'ASC'])->hydrate(false)->toArray();
        foreach($statuses as $key=>$status){
            $opt[$status['status']] = $status['status_name'];
            array_push($ini_status,$status['status']);
        }
        //print_r($ini_status);
        $userlogin = $this->request->session()->read('Auth.User');
        $userroleid = $this->request->session()->read('user_main_role_id');
        if(!in_array($userroleid, Configure::read('cancelled_order_access_multisite'))){
            if (($key = array_search('cancelled_order', $ini_status)) !== false) {
                unset($ini_status[$key]);
            }
            unset($opt['cancelled_order']);
            
           // unset($ini_status['cancelled_order']);
        }
        // echo "<br>";
        // print_r($opt);
        $multisite_initial_statuses =  Configure::read('multisite_initial_statuses');
        $transport_shipping_after =  Configure::read('transport_shipping_after');
        $transport_shipping =  Configure::read('transport_shipping');
        $multisite_end_statuses = Configure::read('multisite_end_statuses');
        $multisite_end_statuses_jpn = Configure::read('multisite_end_statuses_jpn');
        $exclude_status_for_no_recipe = Configure::read('exclude_status_for_no_recipe');
        $status_all = Configure::read('status_all');
        foreach($opt as $key=>$value){
            $sitename1 = ($key == 'cancelled_order') ? '' : ($sitename!=''?" ( ".$sitename." )":'');
            $multiSiteStatuses[$key] = $value.$sitename1;
            /** if status is at intermedite transport site */
            if($transport_to != "transport_complete") {
                if($key=='transport_shipping'){
                    $multiSiteStatuses['transport_shipping'] = $transport_shipping." ( ".$transport_to." )";
                }
            }
        }
        /** if order status is reached to last transport site */
        if($transport_to == "transport_complete") {
            /** if last transported is not default site and status is one of the (multisite end statuses) then show normal status list*/
            /*if($orderStatus != 'transport_shipping') {
                $multiSiteStatuses = $statusList;
            }
            else {
                $multiSiteStatuses = $statusList;
                // unset($multiSiteStatuses['transport_shipping']);
                //  foreach($multisite_end_statuses as $vv){
                //     $status_name = $status_all[$vv];
                //     $multiSiteStatuses[$vv] = $status_name;
                //   }
            }*/
           // echo $orderStatus; exit;
          // if(in_array($orderStatus,$multisite_end_statuses)) {
          //      foreach($multisite_end_statuses as $vv){
            $multiSiteStatuses = [];
            $status = ($orderStatus == "transport_shipping") ? $current_site_status : $orderStatus;
           // echo $orderStatus;
           $level = ($transport_level == -1) ? $multisite_end_statuses_jpn : $multisite_end_statuses;
            if(in_array($status,$level)) {
                foreach($level as $vv){
                $status_name = $status_all[$vv];
                //$multiSiteStatus[$vv] = $status_name;
                $multiSiteStatus[$vv] = ($vv == 'cancelled_order') ? $status_name : ((in_array($vv,$ini_status)) ? $status_name." ( ".$sitename." )":$status_name);
                $multiSiteStatuses = $multiSiteStatus;
                }
            }
        }
        // if($has_recipe == 0) {
        //     foreach($exclude_status_for_no_recipe as $val) {
        //         if(isset($multiSiteStatuses[$val])) {
        //             unset($multiSiteStatuses[$val]);
        //         }
        //     }
            
        // }
        //echo $has_recipe;
        //print_r($multiSiteStatuses); exit;
        return $multiSiteStatuses;
    }

    function getTransportSite($orderDetailArray,$currentSiteId){
            $keys = array_column($orderDetailArray, 'id');
            $transportSites = array();
            array_multisort($keys, SORT_ASC, $orderDetailArray);
            foreach($orderDetailArray as $kk => $vv) {
                if($vv['order_recipe_type'] == 1) {
                    $transportSites[] =  $vv['order_site_id'];
                }
            }
            $lastTransportSite = end($transportSites);
            return $lastTransportSite;
        }
        
    function getRequestorSite($requestorId) {
        $users = TableRegistry::get('Users');
        $businessUnits = TableRegistry::get('BusinessUnits');

        $user_detail = $users->get(['id' => $requestorId]);
        $businessUnitId = $user_detail->business_unit;
        $sites = $businessUnits->find()->select(['Sites.id'])->contain(['Sites'])->where(['BusinessUnits.id' => $businessUnitId])->hydrate(false)->first();
        return $sites['site']['id']; 
    }
    function checkIsOutsiteJapan($id) {
        //$businessUnits = TableRegistry::get('BusinessUnits');
        //$userlogin = $this->request->session()->read('Auth.User');
        //$businessUnitId = $userlogin['business_unit'];
        //$check = $businessUnits->find()->select(['is_outside_japan'])->where(['BusinessUnits.id' => $businessUnitId])->hydrate(false)->first();
        $sites = TableRegistry::get('Sites');
        if($id > 0){
        $check = $sites->find()->select(['is_outside_japan_shipping'])->where(['Sites.id' => $id])->hydrate(false)->first();
         if($check['is_outside_japan_shipping'] == 1) {
            return 1;
        }
        else {
           return 0; 
        }
        }else{
           return 0;
        }
    }
    function getTransportSiteData($order_history, $default_order_site,$order_details, $order_current_site_id,$status_of_current_site_id,$order_status,$is_transport_order,$opt,$sites,$order_transport_level,$requestorId,$outsite_japan_allowed_site,$has_process_qual) {
            $statusList = $opt;
            $transport_to = "";
            $transport_to_id = 0;
            $transport_to_site_level = 0;
            $order_history_site_id = [];
            $tiaSite = Configure::read('tia_site_id');
            $japan_id = Configure::read('japan_id');
            $japan_site = Configure::read('japan_site');
            $businessUnits = TableRegistry::get('BusinessUnits');
            $userlogin = $this->request->session()->read('Auth.User');
            $businessUnitId = $userlogin['business_unit'];
           // $sites1 = $businessUnits->find()->select(['Sites.id'])->contain(['Sites'])->where(['BusinessUnits.id' => $businessUnitId])->hydrate(false)->first();
            //$selectedSitesUser =  $sites1['Sites']['id']; 


            foreach($order_history as $order_history_data){
                $order_history_site_id[] = $order_history_data['current_site_id'];
            }
            $transport_levels = [];
            $transport_levels[0]['site_id'] = $default_order_site;
            $transport_levels[0]['site_level'] = 0;
            //$transport_levels[] = $default_order_site;
            $keys = array_column($order_details, 'id');
            array_multisort($keys, SORT_ASC, $order_details);
              $o=0;
              $has_recipe = 0;
            $lastTransportSite = $this->getTransportSite($order_details,$order_current_site_id);
            $requestorSite = $this->getRequestorSite($requestorId);
            $lastTransportSite = ($lastTransportSite) ? $lastTransportSite : 0;
            $isOutsiteJapan = $this->checkIsOutsiteJapan($lastTransportSite);
            $key = (in_array($requestorSite, $japan_id)) ? array_search($requestorSite, $japan_id) : array_search($lastTransportSite, $japan_id);
            foreach($order_details as $k=>$order_detail){
                 
                if(!empty($order_detail['order_site_id'])){
                $o++;
                $next_index = $k+1;
                $has_receipe = 0;
                if(isset($order_details[$next_index]['order_recipe_type']) && $order_details[$next_index]['order_recipe_type'] ==0) {
                    $has_receipe = 1;
                }

                $transport_levels[] = ['site_id'=>$order_detail['order_site_id'],'site_level'=>$o,'has_receipe'=>$has_receipe];
                }
                $last_row = end($order_details); 


                // if(!empty($order_detail['order_site_id'])){
                //     $transport_levels[] = $order_detail['order_site_id'];
                //     if(!in_array($order_detail['order_site_id'],$order_history_site_id)){
                //         $transport_to = $order_detail['site']['site_name'];
                //         $transport_to_id = $order_detail['site']['id'];
                //         break;
                //     }else{
                //         if($lastTransportSite != $order_current_site_id) {
                //         $transport_to = $order_detail['site']['site_name'];
                //         $transport_to_id = $order_detail['site']['id'];
                //         }
                //         else {
                //             $transport_to = $sites[$default_order_site];
                //             $transport_to_id = $default_order_site;
                //         }
                //     }
                // }
            }

            foreach ($transport_levels as $kk => $vv) {
            if($order_transport_level == $vv['site_level']) {
                if($kk < count($transport_levels)-1) {
                    $transport_to_id = $transport_levels[$kk+1]['site_id'];
                    $transport_to_site_level = $transport_levels[$kk+1]['site_level'];
                    $transport_to = $sites[$transport_to_id];
                    $has_recipe =  isset($transport_levels[$kk]['has_receipe'])?$transport_levels[$kk]['has_receipe']:0;
                    
                }
                }
            }
            
            $status_name = $order_status;
            $order_status = $order_status;
            $orderStatus = $order_status;
            
            if($is_transport_order==1 ){
                $status_name = $order_status." ( ".$sites[$default_order_site]." )";
                $sitename = $sites[$default_order_site];
                $opt = $this->multiSiteStatuses($opt,$sitename,$transport_to,$has_process_qual);
                $jkey  = array_keys($japan_site);
                if(!empty($order_current_site_id)){
                    if($order_transport_level == (count($transport_levels)-1)) {
                         if(!in_array($lastTransportSite,$japan_id)) { 
                            $transport_to = "transport_complete";
                            $transport_to_id = 0;
                        }
                        else {
                            //if(in_array($requestorSite,$japan_id)) {
                            if($isOutsiteJapan == 1) { // check if the site of requestor is outside japan or not
                            $transport_to = "transport_complete";
                            $transport_to_id = 0;
                            }
                            else {
                                if(in_array($requestorSite,$japan_id)) { 
                                $transport_to = "transport_complete";
                                $transport_to_id = 0;
                                }
                                else {
                                if(empty($last_row['order_site_id'])){ 
                                    $has_recipe = 1;
                                }
                                $transport_to = $outsite_japan_allowed_site['site_name'];
                                $transport_to_id = $outsite_japan_allowed_site['id'];
                                $transport_to_site_level = -1; // when last site is tia and need to move to CRD
                                }
                                
                            }
                        }
                    }
                    if($order_transport_level < 0) {
                        $transport_to = "transport_complete";
                        $transport_to_id = 0;
                        $lastTransportSite = $outsite_japan_allowed_site['id'];
                    }
                    $current_site_id = $order_current_site_id;
                    //$status_name = $status_of_current_site_id." ( ".$sites[$current_site_id]." )";
                    //$order_status = $status_of_current_site_id;
                    $status_name = ($status_of_current_site_id !== NULL)?$status_of_current_site_id." ( ".$sites[$current_site_id]." )": (($current_site_id !== 0) ? $order_status." ( ".$sites[$current_site_id]." )":$order_status);
                    $order_status = ($status_of_current_site_id !== NULL)?$status_of_current_site_id: $order_status;
                    $sitename = $sites[$current_site_id];
                    $opt = $this->multiSiteChildStatuses($sitename,$transport_to,$orderStatus,$statusList,$has_recipe,$status_of_current_site_id,$order_transport_level);
                }   
                
            }
            $data = ['transport_to' => $transport_to,
                    'opt' => $opt,
                    'transport_to_id' => $transport_to_id,
                    'lastTransportSite' => $lastTransportSite,
                    'transport_levels' => $transport_levels,
                    'order_status' => $order_status,
                    'status_name' => $status_name,
                    'order_history_site_id' => $order_history_site_id,
                    'transport_levels' => $transport_levels,
                    'transport_to_site_level' => $transport_to_site_level];
            return $data;
        }

        
    // EOC multi site

    function searchArrayInView($array, $search_list) { 
  
        // Create the result array 
        $result = array(); 
    
        // Iterate over each array element 
        foreach ($array as $key => $value) { 
    
            // Iterate over each search condition 
            foreach ($search_list as $k => $v) { 
        
                // If the array element does not meet 
                // the search condition then continue 
                // to the next element 
                if (!isset($value[$k]) || strtolower(trim($value[$k])) != strtolower(trim($v))) 
                { 
                    // Skip two loops 
                    continue 2; 
                } 
            } 
            // Append array element's key to the 
            //result array 
            $result[] = $value; 
        } 
    
        // Return result  
        return $result; 
    }


    function get_all_sites_with_status_of_order($order_id){
        $status = Configure::read('status');
        $status_wse = Configure::read('status_wse');
        $status_japan = Configure::read('status_japan');        
        $status_japan_wse = Configure::read('status_japan_wse');        
        $noncharge_status = Configure::read('noncharge_status');
        $noncharge_status_wse = Configure::read('noncharge_status_wse');
        $billback_order_type = Configure::read('billback_order_type');        

        $japan_id = Configure::read('japan_id');
        
        /** Get Sites Data */
        $Sites = TableRegistry::get('Sites');
        $sites_data = $Sites->find('list', ['keyField' => 'id', 'valueField' => 'site_name'])->where(['status'=>0])->hydrate(false)->toArray();
        $outside_allowed_array = $Sites->find('all')->where(['status'=>0,'is_outside_japan_shipping'=>1, 'id in'=>$japan_id])->hydrate(false)->limit(1)->toArray();
        $outside_not_allowed_array = $Sites->find('all')->where(['status'=>0,'is_outside_japan_shipping'=>0, 'id in'=>$japan_id])->hydrate(false)->limit(1)->toArray();
        $site_can_ship_outside_jpn = !empty($outside_allowed_array)?$outside_allowed_array[0]['id']:0;
        $site_cannot_ship_outside_jpn = !empty($outside_not_allowed_array)?$outside_not_allowed_array[0]['id']:0;
        /** //Get Sites Data */
        
        /** Get Order's data */
        $Orders = TableRegistry::get('Orders');
        $order_data = $Orders->find('all')->contain([
            'OrderDetails'=> function($q){
                return $q->select([
                    'OrderDetails.id',
                    'order_detail_id'=>'OrderDetails.id',
                    'order_site_id'=>'OrderDetails.order_site_id',
                    'order_id'=>'OrderDetails.order_id',
                    'transport_level' => 0,
                    'has_recipe' => 0,
                    'order_recipe_type',
                    'recipe_id',
                    'tool_cost',
                    'total_slots_cost'=>'CONCAT(`s1`+`s2`+`s3`+`s4`+`s5`+`s6`+`s7`+`s8`+`s9`+`s10`+`s11`+`s12`+`s13`+`s14`+`s15`+`s16`+`s17`+`s18`+`s19`+`s20`+`s21`+`s22`+`s23`+`s24`+`s25`)*(`tool_cost`)','enabled_slots' => 'CONCAT(`s1`+`s2`+`s3`+`s4`+`s5`+`s6`+`s7`+`s8`+`s9`+`s10`+`s11`+`s12`+`s13`+`s14`+`s15`+`s16`+`s17`+`s18`+`s19`+`s20`+`s21`+`s22`+`s23`+`s24`+`s25`)', 
                    ])->contain([
                        'RecipesLeft.SitesLeft'  => function($q){ return $q->select(['site_name' => 'site_name','site_id' => "SitesLeft.id",'currency_symbol'=>'currency_symbol']);},'OrderLotDetails'
                        ])->order(['OrderDetails.id' => 'ASC'])
                        ->where(['lot_id' => 'Lot-1']); // removed to get all data and check if site has receipe
            }
        ])->where(['Orders.id'=>$order_id])->hydrate(false)->toArray();
         
        $order_cost = []; 
        $order_cost_data = []; 
        if(!empty($order_data)){
            $order_details = [];
            $od = $order_data[0]['order_details'];
             
            $rec = 0;
            $o = $rec."site-". $order_data[0]['site_id'];
            foreach($od as $k=>$v){
                if($v['order_recipe_type']==1){
                    $next_index = $k+1;
                    if(isset($od[$next_index]['order_recipe_type']) && $od[$next_index]['order_recipe_type']==0){
                        $v['has_recipe'] = 1;
                    }
                    $order_details[] = $v;
                }

                /** Site wise cost calculation recipe array */
                if($v['order_recipe_type'] == 0){
                    $order_cost[$o][] = $v; 
                }
                else {
                    $rec++;
                    $o = $rec."site-". $v['order_site_id'];
                }
                /** //Site wise cost calculation recipe array */
            }
            $order_data[0]['order_details'] = $order_details;
        }
         
        $wafer_cost = '';
        $wafer_currency = '';

        foreach($order_cost as $kk=>$vv){
             
            $order_cost_data[$kk] = $this->multisite_cost($order_data[0],$vv, $sites_data);
            $wafer_cost = $order_cost_data[$kk]['wafer_cost'];
            $wafer_currency = $order_cost_data[$kk]['wafer_currency'];
            unset($order_cost_data[$kk]['wafer_cost']);
            unset($order_cost_data[$kk]['wafer_currency']);
        }

        // echo '<pre>';
        // print_r($order_cost_data);
        // exit;

        /** //Get Order's data */      
        
        $sites_array = [];
        if(!empty($order_data)){

            /** Adding default site in sites array */
            $default_site_array[0] = [
                'order_detail_id' => '',
                'order_site_id' => $order_data[0]['site_id'],
                'order_id' => $order_id,
                'transport_level' => 0,
                'wafer_cost' => $wafer_cost,
                'wafer_currency' => $wafer_currency,
                'has_recipe' => 1 //Set default to one as need to show all status of first box
            ];
            $sites_array = array_merge($sites_array, $default_site_array);
            /** //Adding default site in sites array */

            /** Adding sites from order details in site array */
            if(isset($order_data[0]['order_details']) && !empty($order_data[0]['order_details'])){
                $sites_array = array_merge($sites_array, $order_data[0]['order_details']);
            }
            /** //Adding sites from order details in site array */

            /** Adding CRD if last site is TIA */
            $requestorSite = $this->getRequestorSite($order_data[0]['created_by']);            
            $last_index = count($sites_array)-1;
            $last_site = !empty($sites_array)?$sites_array[$last_index]['order_site_id']:0;            
            if($last_site==$site_cannot_ship_outside_jpn && !in_array($requestorSite,$japan_id) && $site_can_ship_outside_jpn>0){
                $last_site_array[0] = [
                    'order_detail_id' => '',
                    'order_site_id' => $site_can_ship_outside_jpn,
                    'order_id' => $order_id,
                    'transport_level' => -1,
                    'has_recipe' => 0
                ];
                $sites_array = array_merge($sites_array, $last_site_array);
            }
            /** //Adding CRD if last site is TIA */

            if(in_array($order_data[0]['order_type'], $billback_order_type)) {
                $status_list =  ($order_data[0]['process_qual_check'] ==1 ) ?  $status_japan_wse : $status_japan;
            }
            else {
                $status_list = ($order_data[0]['process_qual_check'] ==1 ) ? $status_wse : $status;
            }
        
            if($order_data[0]['order_chargeable'] == 1) {
                $status_list = $status_list;
            }
            else {
                $status_list = ($order_data[0]['process_qual_check'] ==1 ) ? $noncharge_status_wse:$noncharge_status; 
            }
                
            $completed_status = $this->get_order_completed_status_from_history($order_id);
            //echo '<pre>';
            //print_r($sites_array); exit;
            $counter = 0; 
            $total_sites = count($sites_array);
            $last_site_index = $total_sites-1; 

            /** Setting has_recipe value to 1 for last site as need to show last site status always */
            if(isset($sites_array[$last_site_index])){
                $sites_array[$last_site_index]['has_recipe'] = 1;
            }
            /** //Setting has_recipe value to 1 for last site as need to show last site status always */
            
            foreach($sites_array as $k=>$v){
                $current_site_name = $this->get_site_name_by_id($sites_data,$v['order_site_id']);
                $next_site_index = $k+1;                 
                $next_site_name = isset($sites_array[$next_site_index]['order_site_id'])? $this->get_site_name_by_id($sites_data,$sites_array[$next_site_index]['order_site_id']):'';
                if($counter==0){
                    $sites_array[$k]['status_list'] = $this->multiSiteStatuses($status_list,'',$next_site_name,$order_data[0]['process_qual_check']);
                }else if($counter==$last_site_index){
                    $sites_array[$k]['status_list'] = $status_list;
                }else{
                     $sites_array[$k]['status_list'] = $this->multiSiteChildStatuses('',$next_site_name,'', $status_list,$v['has_recipe']);
                }

                $current_site_for_search = $counter==0?0:$v['order_site_id'];
                

                if($sites_array[$k]['transport_level']!=-1){
                    $sites_array[$k]['transport_level'] = $counter;
                    $counter++;
                }
 

                $sites_array[$k]['site_name'] = $current_site_name;
                $sites_array[$k]['current_site_id'] = $v['order_site_id'];
                $sites_array[$k]['completed_status'] = $this->search_completed_array($completed_status, $sites_array[$k]['transport_level'],$current_site_for_search,$total_sites);
                $sites_array[$k]['order_cost_data'] = $order_cost_data;
                
                
               
            }
        }                    
        return $sites_array;
    }

    public function multisite_cost($order,$order_details, $Sites) {
        //echo $col; exit;
        $markupSite = Configure::read('markup_site_id');
        $discountSiteValue = Configure::read('discount_site_value');
        $wafer_cost_not_included_site_id = Configure::read('wafer_cost_not_included_site_id');
        $markupSiteValue = Configure::read('markup_site_value');
        $discount_included_site_id = Configure::read('discount_included_site_id');
        $wafer_count_discount_case = Configure::read('wafer_count_discount_case');
        $discountWaferCount = Configure::read('discount_wafer_count');
        $round_up_cost_included_site_id = Configure::read('round_up_cost_included_site_id');
        $round_down_cost_included_site_id = Configure::read('round_down_cost_included_site_id');
        $tiaSite = Configure::read('tia_site_id');
        $counter = 0;
        //echo '<pre>'; print_r($order_details); exit;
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
        $wafer_site_id = $order['wafer_provided_by'];
        $order_wafer_cost[$wafer_site_id] = $total_wafer_cost;
                
                $final = array(); $pre_cost = 0;

                foreach($order_details as $orderdetail){

                    $pre_cost =  $final[$orderdetail['site_id']]['totalProcesCost']??0;
                    if(in_array($orderdetail['site_id'],$wafer_cost_not_included_site_id)){
                        $pre_markup = $final[$orderdetail['site_id']]['mark_up']??0;
                    }else{
                        if($orderdetail['site_id'] == $wafer_site_id) {
                            $pre_markup = $final[$orderdetail['site_id']]['mark_up']??$markup_wafer_cost;
                        }
                        else {
                            $pre_markup = $final[$orderdetail['site_id']]['mark_up']??0; 
                        }
                       
                    }
                    /** commented as all tia recipes will get discount */
                    //if($orderdetail['enabled_slots'] >= $discountWaferCount && in_array($order['site_id'],$discount_included_site_id) && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                    if($orderdetail['enabled_slots'] >= $discountWaferCount && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                        $final[$orderdetail['site_id']]['totalProcesCost'] = ($pre_cost+($wafer_count_discount_case[$orderdetail['site_id']] * $orderdetail['tool_cost']));            
                        $final[$orderdetail['site_id']]['totalProcesCost'] = $pre_cost+(($wafer_count_discount_case[$orderdetail['site_id']] * $orderdetail['tool_cost']) * $discountSiteValue[$orderdetail['site_id']]/100);
                    } 
                    else{
                         $final[$orderdetail['site_id']]['totalProcesCost'] = ($pre_cost+$orderdetail['total_slots_cost']);
                    }
                    $final[$orderdetail['site_id']]['currency_symbol'] = $orderdetail['currency_symbol'];

                    if (in_array($orderdetail['site_id'], $markupSite)) {
                        if(in_array($orderdetail['site_id'],$wafer_cost_not_included_site_id)){
                            /** commented as all tia recipes will get discount */
                            //if($orderdetail['enabled_slots'] >= $discountWaferCount && in_array($order['site_id'],$discount_included_site_id) && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                            if($orderdetail['enabled_slots'] >= $discountWaferCount && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                                $final[$orderdetail['site_id']]['mark_up'] = $pre_markup+(((($wafer_count_discount_case[$orderdetail['site_id']] * $orderdetail['tool_cost']) * $discountSiteValue[$orderdetail['site_id']]/100) * $markupSiteValue[$orderdetail['site_id']])/100);
                            }else{
                                $final[$orderdetail['site_id']]['mark_up'] = $pre_markup+(($orderdetail['total_slots_cost'] * $markupSiteValue[$orderdetail['site_id']])/100);
                            }
                            //$final[$orderdetail['site_id']]['mark_up'] = (intval($pre_markup+(($orderdetail['total_slots_cost'] * 5)/100)));
                            
                        }else{
                            /** commented as all tia recipes will get discount */
                            //if($orderdetail['enabled_slots'] >= $discountWaferCount && in_array($order['site_id'],$discount_included_site_id) && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                            if($orderdetail['enabled_slots'] >= $discountWaferCount && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                                $result = ($pre_markup+(((($wafer_count_discount_case[$orderdetail['site_id']] * $orderdetail['tool_cost']) * $discountSiteValue[$orderdetail['site_id']]/100) * $markupSiteValue[$orderdetail['site_id']])/100));
                            }else{
                                $result = ($pre_markup+(($orderdetail['total_slots_cost'] * $markupSiteValue[$orderdetail['site_id']])/100));
                            }                            
                            //$result = number_format($result,2);
                            //if(is_float($result)){
                            //$result = number_format($result,2);
                            //}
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
                         
                    if($value['mark_up'] > 0){
                        if($i != 1){
                            //$total_markup .=  ", "; 
                        }
                        if(!in_array($k,$wafer_cost_not_included_site_id)){
                            $total_markup[$k] = (in_array($k,$round_up_cost_included_site_id)) ? round($value['mark_up']) : (in_array($k,$round_down_cost_included_site_id)?(int)$value['mark_up']:$value['mark_up']);
                            //$total_process_cost[$k] = $value['currency_symbol'].number_format($value['totalProcesCost'],2);
                        }else{
                            $total_markup[$k] = (in_array($k,$round_up_cost_included_site_id)) ? round($value['mark_up']) : (in_array($k,$round_down_cost_included_site_id)?(int)$value['mark_up']:$value['mark_up']);
                          //$total_markup[$k] = round($value['mark_up']);
                        }
                        //$total_markup[$k] = $value['currency_symbol'].$value['mark_up'];
                        if(isset($total_cost[$k])){
                            $total_cost[$k] = (in_array($k,$round_up_cost_included_site_id))? $total_cost[$k] + round($value['mark_up']) : (in_array($k,$round_down_cost_included_site_id)?  $total_cost[$k] + (int)$value['mark_up']:  $total_cost[$k] + $value['mark_up']);
                        }else{
                            $total_cost[$k] = $total_markup[$k];
                        }
                    }
                    if(!in_array($k,$wafer_cost_not_included_site_id)){
                        if($k == $wafer_site_id) {
                        $total_cost[$k] += $total_wafer_cost;
                        }
                        //$total_process_cost[$k] = $value['totalProcesCost'];
                        $total_process_cost[$k] = (in_array($k,$round_up_cost_included_site_id)) ? $value['totalProcesCost'] : (int)$value['totalProcesCost'];
                    }else{
                        $total_process_cost[$k] = (in_array($k,$round_up_cost_included_site_id)) ? $value['totalProcesCost'] : (int)$value['totalProcesCost'];
                        //$total_process_cost[$k] = $value['totalProcesCost'];
                    }
                    $i++;
                }
                //echo "-------------<br>";
                //pr($final);
                //pr($total_process_cost);
                //echo $total_wafer_cost.'<br>';
                //echo "-------------<br>";   
                //die();
                //if(isset($total_process_cost[1])){
                ////$total_process_cost
                //}
                //echo $total_markup;
                //print_r($order_wafer_cost); exit;
                $totalcost = ($order['wafer_cost'] * $order['wafer_count']);
                
                $rData = [];
                 
                //$rData['wafer_cost'] = number_format($total_wafer_cost,2,".","");
                $rData['wafer_cost'] = $total_wafer_cost;
                $rData['wafer_currency'] = $this->getSiteCurrencySymbol($wafer_site_id);
                $rData['wafer_site_id'] = $wafer_site_id;
                       // echo "<pre>"; print_r($Sites); exit;
                foreach($Sites as $kkk=>$vvv){
                    $markup_label_prefix = in_array($kkk,$tiaSite)?' Management Cost ':' Mark Up ';
                    $rData[$kkk]['process_cost'] = (isset($total_process_cost[$kkk]) ? $this->getSiteCurrencySymbol($kkk).$total_process_cost[$kkk] : '');
                    $rData[$kkk]['markup'] = (isset($total_markup[$kkk]) ? $this->getSiteCurrencySymbol($kkk).$total_markup[$kkk] : '');                     
                    $rData[$kkk]['site_name'] = $vvv;
                    $rData[$kkk]['markup_label'] = isset($markupSiteValue[$kkk])?$markup_label_prefix.$markupSiteValue[$kkk].'%':'';
                }

                return $rData;
                 
                         
    }

    function search_completed_array($completed_status, $transport_level,$current_site_id,$total_sites){
            //echo $transport_level.'###########';
            $search = $this->searchArrayInView($completed_status,[
                'transport_level' => $transport_level,
                'current_site_id' => $current_site_id,
                
            ]);
            $check_if_lat_is_tia = $this->searchArrayInView($completed_status,[
                    'transport_level' => $transport_level+1                    
                ]);
               
            if(!empty($check_if_lat_is_tia)){
                $stat = $total_sites-2 == $transport_level ?'pending_shipping':'transport_shippingpending_start';
                $search1 = $this->searchArrayInView($completed_status,[
                        'transport_level' => $transport_level+1,
                        'join_status' => $stat,                        
                ]);
            }else{
                $stat = 'transport_shippingpending_start';
                $search1 = $this->searchArrayInView($completed_status,[
                        'transport_level' => -1,
                        'join_status' => $stat,                        
                ]);
            }
                 
            foreach($search1 as $k=>$v){$search1[$k]['new_status']='transport_shipping';}
             
            $s = array_merge($search,$search1);
             
            return $s;
             
    }

    function get_order_completed_status_from_history($order_id){
        $OrderHistory = TableRegistry::get('OrderHistory');
        $where2 = ['TRIM(Concat(IF(status is null, "", status),IF(status_of_current_site_id is null, "", status_of_current_site_id))) !='=>'pending_startpending_start']; 
           
        $order_history = $OrderHistory->find('all', ['contain' => ['UsersLeft']])->select([
            'OrderHistory.status',
            'OrderHistory.status_of_current_site_id',
            'OrderHistory.current_site_id',
            'OrderHistory.transport_level',
            'OrderHistory.created',
            'OrderHistory.created_by',             
            'OrderHistory.modified',             
            'OrderHistory.modified_by',             
            'new_status'=>'TRIM(Concat(IF(status = "transport_shipping", (IF(status_of_current_site_id = "",status,status_of_current_site_id)), status)))',             
            'join_status'=>'TRIM(Concat(IF(status is null, "", status),IF(status_of_current_site_id is null, "", status_of_current_site_id)))',             
                         
        ])->where(['order_id'=>$order_id,'is_transport_order'=>1,'process_view_show' =>0])->where($where2)->hydrate(false)->toArray();
        
        //echo '<pre>';
        //print_r($order_history); exit;
        return $order_history;
        
    }
    function get_site_name_by_id($sites_data,$site_id){
        $site_name = isset($sites_data[$site_id])?$sites_data[$site_id]:'';
        return $site_name;
    }


    function site_single_box($data,$current_row, $row_count, $current_index,$total_count,$img_url,$prev_transport_to_site_by,$first_site,$last_site,$reorder,$has_process_qual){
        $html = '';         
        $site_name = $data['site_name'];
        $completed_status = $data['completed_status'];     
         
        $lot_count = $this->getLotCount($data['order_id']);
        /* if($current_index==0){
            $html .= $total_count == 2 ?'<div class="col-md-2"></div>':''; 
            $html .= $total_count == 1 ?'<div class="col-md-3"></div>':'';
        }*/

         
        $main_box_class = ($total_count==3 && $current_index==0)?'main-box-1':'main-box-2';

        /**  ADD TRANSPORT DETAIL ARROW */ 
         
        $search_transport = !empty($completed_status)?$this->searchArrayInView($completed_status,['status' => 'transport_shipping', 'status_of_current_site_id'=>'pending_start']):[];
        $transport_details = ''; 
        if(empty($search_transport)){ 
        $search_transport = !empty($completed_status)?$this->searchArrayInView($completed_status,['status' => 'pending_shipping','status' => 'pending_start']):[];};  
        //$search_transport = !empty($completed_status)?$this->searchArrayInView($completed_status,['status' => 'pending_shipping']):[];
        if(!empty($search_transport)){
                $fullname = trim($search_transport[0]['user']['first_name'].' '.$search_transport[0]['user']['last_name']);
                $datetime = date('M d,Y',strtotime($search_transport[0]['created']));                 
                $transport_details = $fullname.'~~'.$datetime;                 
        }        
        $tooltip_html = $this->site_tool_tip_box($site_name,$img_url,0,$transport_details);         
        $html .= $current_row==1 && $current_index==0?'':$tooltip_html;
        /**  ADD TRANSPORT DETAIL ARROW */

        $status_list_html = '';
        $transport_to_site_by = '';
        $order_delivered = 0; 
        foreach($data['status_list'] as $k=>$v){
             
            $search = !empty($completed_status)?$this->searchArrayInView($completed_status,[
                'new_status' => $k,                
            ]):[];  
                    
            $done_class = '';
            $fullname = '';
            $datetime = '';
            
            if($this->searchArrayInView($completed_status,['new_status' => 'transport_shipping'])){
                if($k == "complete_processing") {
                    $done_class = $this->searchArrayInView($completed_status,['new_status' => 'complete_processing']) ? 'is-done' :'is-done-pro';
                }
             }
            if(!empty($search)){
                $fullname = trim($search[0]['user']['first_name'].' '.$search[0]['user']['last_name']);
                $datetime = date('M d,Y',strtotime($search[0]['created']));
                $done_class = 'is-done';
                //$transport_to_site_by = $search[0]['new_status'] == 'transport_shipping' && trim($fullname)!='' && trim($datetime)!=''?$fullname.'~~'.$datetime:'';
                 $order_delivered = $k=='order_received'?1:$order_delivered;
            } 
             

            
            $li_status = trim($fullname)!='' && trim($datetime)!=''?$fullname.' - '.$datetime:'';

            $add_li_to_show = 1;
            /* if($first_site==$last_site){ */
                if($current_row==1 && $current_index==0){
                    /* show cancelled order in process view */
                    /*$userlogin = $this->request->session()->read('Auth.User');
                    $userroleid = $this->request->session()->read('user_main_role_id');
                    if(in_array($userroleid, Configure::read('cancelled_order_access_multisite'))){
                        $comparison_array =  ($has_process_qual == 0) ? Configure::read('multisite_initial_statuses_sa') : Configure::read('multisite_initial_statuses_wse_sa') ;
                    }
                    else{
                        $comparison_array =  ($has_process_qual == 0) ? Configure::read('multisite_initial_statuses') : Configure::read('multisite_initial_statuses_wse') ;
                    }*/
                    $comparison_array =  ($has_process_qual == 0) ? Configure::read('multisite_initial_statuses') : Configure::read('multisite_initial_statuses_wse') ;
                    array_push($comparison_array,'transport_shipping');
                    $add_li_to_show = in_array($k,$comparison_array)?1:0;
                }else if($current_row==$row_count && $current_index==($total_count-1)){
                    //$comparison_array =  Configure::read('multisite_end_statuses');
                    $comparison_array =  ($data['transport_level'] == -1) ? Configure::read('multisite_end_statuses_jpn') : Configure::read('multisite_end_statuses');
                    array_push($comparison_array,'transport_shipping');
                    $add_li_to_show = in_array($k,$comparison_array)?1:0;
                }
                
            /*}*/

            /** Removing transport shipping status from view html */
            $add_li_to_show = $k=='transport_shipping'?0:$add_li_to_show;
            /** //Removing transport shipping status from view html */


            /** Removing cancelled_order status if order delivered */           
            $add_li_to_show = $k=='cancelled_order' && $order_delivered==1?0:$add_li_to_show;
            /** //Removing cancelled_order status if order delivered */

            /** Removing Pending Start status if Send wafer in array */             
            //$add_li_to_show = in_array('Send Wafer',$data['status_list']) && $k=='pending_start'?0:$add_li_to_show;
            /** //Removing Pending Start status if Send wafer in array */

            /** Remove all status if no recipe except first and last box */
            $add_li_to_show = $reorder>0 && $k=='draft_order'?0:$add_li_to_show;    
            /** //Remove all status if no recipe except first and last box */

            /** Remove all status if no recipe except first and last box */
            //$add_li_to_show = $data['has_recipe']==0?0:$add_li_to_show;    
            /** //Remove all status if no recipe except first and last box */

            //$status_list_html .= $add_li_to_show==1?'<li title="'.$li_status.' " class="StepProgress-item '.$done_class.'">'.$v.'</li>':'';
                                    
            /** modifying the site name*/
            if($main_box_class == 'main-box-2') {
               // exit;
                $orderTransportStatus = TableRegistry::get('OrderTransportStatus');
                $statuses = $orderTransportStatus->find()->select(['status_name'])->where(['status_for_site'=>0])->order(['sequence' => 'ASC'])->hydrate(false)->toArray();
               // echo "<pre>"; print_r($statuses); exit;
                $statuses = array_column($statuses,'status_name');
                if (($key = array_search('Cancelled Order', $statuses)) !== false) {
                        unset($statuses[$key]);
                }
                $userlogin = $this->request->session()->read('Auth.User');
                $userroleid = $this->request->session()->read('user_main_role_id');
                // echo "<pre>"; print_r($statuses); exit;
                /** show cancelled order in site process view */
                /*if(!in_array($userroleid, Configure::read('cancelled_order_access_multisite'))){
                    if (($key = array_search('Cancelled Order', $statuses)) !== false) {
                        unset($statuses[$key]);
                    }
                   
                    
                 unset($ini_status['cancelled_order']);
                }*/
                //echo "<pre>"; print_r($statuses); 
                if(in_array($v,$statuses)) {
                    $site_name1 =  $v." (".$site_name.")";
                }
                else {
                    $site_name1 = $v;
                }
            }
            else {
                $site_name1 = $v;
            }
           $status_list_html .= $add_li_to_show==1?'<li title="'.$li_status.' " class="StepProgress-item '.$done_class.'">'.$site_name1.'</li>':'';
        }
       // echo $status_list_html; exit;
        $wafer_cost = isset($data['wafer_cost'])?$data['wafer_cost']:'';
        $wafer_currency = isset($data['wafer_currency'])?$data['wafer_currency']:'';
        $multisite_cost_html = (int)$data['has_recipe']>0?$this->multisite_cost_html($data['cost_data'],$wafer_cost,$wafer_currency,$lot_count):'';
        $html .= '<div class="col-md-3 '.$main_box_class.'">
          <div class="box-heading-strip">'.$site_name.'</div>
          <div class="box1">
            <div class="step-bar-vertical">
              <ul class="StepProgress">     
                    '.$status_list_html.'
              </ul>
              '.$multisite_cost_html.'
              <br>
            </div>
          </div>
        </div>';
        /* if($current_index==2 && $current_row!=$row_count){
            $html .= $this->site_tool_tip_box('',$img_url,1);
        } */
        return compact('html','transport_to_site_by');
    }

    function multisite_cost_html($cost_data,$wafer_cost,$wafer_currency,$lot_count){
      
        $markupSiteValue = Configure::read('markup_site_value');
        $round_up_cost_included_site_id = Configure::read('round_up_cost_included_site_id');
        $round_down_cost_included_site_id = Configure::read('round_down_cost_included_site_id');
        $html = '';
        $html .= '<div style="padding:10px 25px;">';
       
        if($wafer_cost!='' && $wafer_currency!=''){             
            $html .= '<b>Wafer Cost</b> : '.$wafer_currency.$wafer_cost.'<br>';
        }
        $wafer_site_id = isset($cost_data['wafer_site_id']) ? $cost_data['wafer_site_id'] : 0;
        foreach($cost_data as $k=>$v){    
            $wafer_cost = (int)$wafer_cost;   
            $siteDetail = $this->getSiteData($v['site_name']);            
            if($v['process_cost']!=''){   
                $process_cost = preg_replace( '/[^.\d]/', '', $v['process_cost']);
                $cc = $process_cost*$lot_count;    
                $cc = (int)$cc;  
                $html .= '<b>'.$v['site_name'].' Processing Cost</b> : '.$siteDetail['currency_symbol'].$cc.'<br>';
            }
            if($v['markup']!=''){  
             $percentage_value = (int)$markupSiteValue[$siteDetail['id']];
             if($wafer_site_id == (int)$siteDetail['id']){
                
                    $markup = ($cc+$wafer_cost)*($percentage_value/100); 
                }
                else{
                    $markup = ($cc)*($percentage_value/100);
                }
               
                if(in_array($siteDetail['id'],$round_up_cost_included_site_id)){
                    $new_mark_up = round($markup);
                }
                else if(in_array($siteDetail['id'],$round_down_cost_included_site_id)){
                    $new_mark_up = (int)$markup;
                }
                else {
                    $new_mark_up = $markup;
                }
               // $new_mark_up = (in_array($siteDetail['id'],$round_up_cost_included_site_id)) ? round($markup) : (in_array($siteDetail['id'],$round_down_cost_included_site_id)) ? (int)$markup : $markup;
                
                $html .= '<b>'.$v['site_name'].$v['markup_label'].'</b> : '.$siteDetail['currency_symbol'].$new_mark_up.'<br>';
            }
            if($v['process_cost']!='' ||  $v['markup']!=''){
                $html .= '<hr>';
            }
        }
        
        
        $html .= '</div>';
        return $html;
    }

     

    function site_tool_tip_box($text,$img_url,$is_last_tooltip=0,$transport_to_site_by=''){
        $processed_by = '<i class="fa fa-info processed_by_info" style="background:#f4f5f7; color:#f4f5f7"></i>
            <div class="clearfix"></div>';

            $arrow_up = 'arrow-up.png';
        if(trim($transport_to_site_by)!=''){
            $transport_to_site_by = explode('~~',$transport_to_site_by);
            $name = $transport_to_site_by[0];
            $date = isset($transport_to_site_by[1]) && $transport_to_site_by[1]!=''?date('m-d-Y',strtotime($transport_to_site_by[1])):'';
            $processed_by = '<i class="fa fa-info processed_by_info" data-toggle="popover" data-trigger="hover" data-placement="top" data-html="true" data-content="Processed by - <br><b>'.$name.'</b><br>'.$date.'"></i>
            <div class="clearfix"></div>';
            $arrow_up = 'arrow-up-active.png';
        }
        $text = trim($text)==''?'&nbsp;':'Transport / Shipping<br>to '.$text;
        $main_class = $is_last_tooltip==1?'tool-tip-box-3':'tool-tip-box';        
        $image_name = $is_last_tooltip==1?'arrow-down.png':$arrow_up; 
        if($image_name==''){
            $html = '';

        }else{

        
        $html = '<div class="col-md-1 text-center '.$main_class.'">
            
          <p style="margin-top:85px">
            '.$processed_by.'
             
            '.$text.'</p>
          <img src="'.$img_url.$image_name.'" alt="">
          <div class="clearfix"></div>
        </div>';
        }
        return $html;
    }

    function getReportData($order,$type= null,$orderdata = null, $site = null,$date_array=null,$graph=null) {
        //echo $date_array;
        // echo '<pre>';
        // print_r($order); 
       if(!is_null($date_array)){
        $parts = explode('/',$date_array);
        $newDate = $parts[0] . '-' . $parts[1] . '-' . $parts[2];
       }
        $markupSite = Configure::read('markup_site_id');
        $excludeWaferCost = Configure::read('exclude_wafer_cost_from_total_cost');
        $discountSiteValue = Configure::read('discount_site_value');
        $wafer_cost_not_included_site_id = Configure::read('wafer_cost_not_included_site_id');
        $markupSiteValue = Configure::read('markup_site_value');
        $discount_included_site_id = Configure::read('discount_included_site_id');
        $wafer_count_discount_case = Configure::read('wafer_count_discount_case');
        $discountWaferCount = Configure::read('discount_wafer_count');
        $round_up_cost_included_site_id = Configure::read('round_up_cost_included_site_id');
        $round_down_cost_included_site_id = Configure::read('round_down_cost_included_site_id');
        $tiaSite = Configure::read('tia_site_id');
        $imec_ids = Configure::read('imec_id');
        $order_reports_tem = Configure::read('order_reports_tem');
        $tem_recipe_arr  = Configure::read('TEM_recipe');
        $tem = $temlt = 0;
        $counter = 0;
        $enab_slots = 0;
        $imec_euv_time_row = 0;
        $imec_euv_time_lt = 0;
        $total_imec = 0;
        $imec_wafer_cost_lot_turn = 0;

        if($order['site_id'] == 3){
            $lot_turn_count = 1;
            $imecpreocesscost = 1;
        }else{
            $lot_turn_count = 0;
            $imecpreocesscost = 0;
        }

        $Sites = TableRegistry::get('Sites');
        $Recipes = TableRegistry::get('Recipes');
        $waferTypes = TableRegistry::get('WaferTypes');
        $imec_settings = TableRegistry::get('ImecSettings');

        $RecipeParameters = TableRegistry::get('RecipeParameters');
        $RecipeParameterValues = TableRegistry::get('RecipeParameterValues');
        $sites = $Sites->find('list', ['keyField' => 'id', 'valueField' => 'site_name'])->where(['status'=>0])->hydrate(false)->toArray();
        $waferTypesArr = $waferTypes->find('list', ['keyField' => 'id', 'valueField' => 'wafer_type'])->select('id')->hydrate(false)->toArray();
        
        $imec_settings = $imec_settings->find()->where(['site_id IN' => $imec_ids])->first();

        //echo "<pre>"; print_r($orderdata); exit;
                //if()
                //pr($order);
                //$discount = (in_array($order['site_id'], $discount_included_site_id) &&  $order['wafer_count'] >= 17 ) ? "yes":"no";
                    //echo $slotCount; die();
//        echo "<pre>";
//        print_r($orderdetail);
//        echo "<----->";
//        print_r($order['order_details']);
//        die();
                    $order_details = ($orderdata) ? $orderdata :  $order['order_details'];
                   
                    $site_id = ($site) ? $site : $order['site_id'];
                    $recipeCount = 0;
                    //$recipeCount =  ($orderdata) ? count($orderdata) : (empty($order['recipecount']) ?  0 :  count($order['recipecount']));
                    //echo $recipeCount; die();
                    unset($order_wafer_cost);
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
                    $total_wafer_cost = 0;
                    $markup_wafer_cost = 0;

                }else{
                    $wafer_cost =  $order['wafer_cost'];
                    $total_wafer_cost = $order['wafer_cost']*$order['wafer_count'];
                    $markup_wafer_cost = ($total_wafer_cost * $markupSiteValue[$order['site_id']])/100;
                    $markup_wafer_cost = number_format($markup_wafer_cost,2,".","");
        //                                           if(is_float($markup_wafer_cost)){
        //                                               $markup_wafer_cost = number_format($markup_wafer_cost,2);
        //                                           }
                }
                $wafer_site_id = $order['wafer_provided_by'];
                $order_wafer_cost[$wafer_site_id] = $total_wafer_cost;
                    $final = array(); $pre_cost = 0;$hex_id = array();
                    //echo "<pre>"; print_r($order_details); //die;
                    foreach($order_details as $orderdetail){
//                        echo "<pre>";
//                    print_r($orderdetail);
//                    //echo "<pre>"; print_r($orderdetail); exit;
//                        echo "here";
                    $hex_id[] = ($orderdetail['hex_id']) ? $orderdetail['hex_id'] : ''; //Get hex_id for Lot Type
                    $pre_cost =  $final[$orderdetail['site_id']]['totalProcesCost']??0;
                    if(in_array($orderdetail['site_id'],$wafer_cost_not_included_site_id)){
                        $pre_markup = $final[$orderdetail['site_id']]['mark_up']??0;
                    }else{
                        if($orderdetail['site_id'] == $wafer_site_id) {
                        $pre_markup = $final[$orderdetail['site_id']]['mark_up']??$markup_wafer_cost;
                        }
                        else {
                            $pre_markup = $final[$orderdetail['site_id']]['mark_up']??0; 
                        }
                    }
                    $recipeid = $orderdetail['recipe_id'];
                  //  echo $order['id']; echo "<br>"; echo $recipeid; echo "<br>";
                    if(!empty($recipeid)){
                        $recipe = $Recipes->get($recipeid);
                        if($recipe->is_multilayer == 1) {
                            $recipeCount += $recipe->recipe_count;
                        }
                        else {
                            $recipeCount++;
                        }
                        
                       
                    }
                    if ($order['site_id'] == 3) {
                        if ($orderdetail['tool_cost'] != 0) {
                            $lot_turn_count += $orderdetail['tool_cost'];
                        }
                    }
                    if (in_array($orderdetail['recipe_name'], $tem_recipe_arr)) {
                        $temlt += (float)$orderdetail['imec_tem'];
                        $tem += (float) $orderdetail['imec_tem'] * $order['imec_lot_turn_tem'] + $orderdetail['tool_cost'] * $order['lot_turn_value'];
                    } else {
                        if (!empty($orderdetail['imec_euv_time'])) {
                            $imec_euv_time_row += (float) $orderdetail['imec_euv_time'] * $order['euv_time'] + $orderdetail['tool_cost'] * $order['lot_turn_value'];
                        }
                    }

                    if (!empty($orderdetail['imec_euv_time'])) {

                        if ($enab_slots < $orderdetail['enabled_slots']) {
                            $enab_slots = $orderdetail['enabled_slots'];
                        }

                        if (empty($order['wafer_count_value'])) {
                            $imec_wafer_cost_lt = $imec_settings->wafer_count_value * $enab_slots;
                        } else {
                            $imec_wafer_cost_lt = $order['wafer_count_value'] * $enab_slots;
                        }
                    }


                    //$pre_markup = $final[$orderdetail['site_id']]['mark_up']??$markup_wafer_cost;
                    /** commented as all tia recipes will get discount */
                    //if($orderdetail['enabled_slots'] >= $discountWaferCount && in_array($order['site_id'],$discount_included_site_id) && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                    if($orderdetail['enabled_slots'] >= $discountWaferCount && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                        $final[$orderdetail['site_id']]['totalProcesCost'] = $pre_cost+(($wafer_count_discount_case[$orderdetail['site_id']] * $orderdetail['tool_cost']) * $discountSiteValue[$orderdetail['site_id']]/100);
                        $final[$orderdetail['site_id']]['discount'] = 'yes';
                        
                    } 
                    else{
                            $final[$orderdetail['site_id']]['totalProcesCost'] = ($pre_cost+$orderdetail['total_slots_cost']);
                            $final[$orderdetail['site_id']]['discount'] = 'no';
                    }
                    $final[$orderdetail['site_id']]['currency_symbol'] = $orderdetail['currency_symbol'];
                    $markupValue = $markupSiteValue[$orderdetail['site_id']];
                    
                    
                    if (in_array($orderdetail['site_id'], $markupSite)) {
                        if(in_array($orderdetail['site_id'],$wafer_cost_not_included_site_id)){
                            /** commented as all tia recipes will get discount */
                            //if($orderdetail['enabled_slots'] >= $discountWaferCount && in_array($order['site_id'],$discount_included_site_id) && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                            if($orderdetail['enabled_slots'] >= $discountWaferCount && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                                $final[$orderdetail['site_id']]['mark_up'] = $pre_markup+(((($wafer_count_discount_case[$orderdetail['site_id']] * $orderdetail['tool_cost']) * $discountSiteValue[$orderdetail['site_id']]/100) * $markupValue)/100);
                            }else{
                                $final[$orderdetail['site_id']]['mark_up'] = $pre_markup+(($orderdetail['total_slots_cost'] * $markupValue)/100);
                            }
                            //$final[$orderdetail['site_id']]['mark_up'] = (intval($pre_markup+(($orderdetail['total_slots_cost'] * 5)/100)));                                                    
                        }else{
                            /** commented as all tia recipes will get discount */
                            //if($orderdetail['enabled_slots'] >= $discountWaferCount && in_array($order['site_id'],$discount_included_site_id) && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                            if($orderdetail['enabled_slots'] >= $discountWaferCount && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                                $result = ($pre_markup+(((($wafer_count_discount_case[$orderdetail['site_id']] * $orderdetail['tool_cost']) * $discountSiteValue[$orderdetail['site_id']]/100) * $markupValue)/100));
                            }else{
                                $result = ($pre_markup+(($orderdetail['total_slots_cost'] * $markupValue)/100));
                            }
                            //$result = number_format($result,2);
        //                                                    if(is_float($result)){
        //                                                        $result = number_format($result,2);
        //                                                    }
                            $final[$orderdetail['site_id']]['mark_up'] = $result;
                        }
                        //$final[$orderdetail['site_id']]['mark_up'] = ($pre_markup+(($orderdetail['total_slots_cost'] * 5)/100));
                    }else{
                        $final[$orderdetail['site_id']]['mark_up'] = 0;
                    }
                    $final[$orderdetail['site_id']]['tool_cost'] = $orderdetail['tool_cost'];   
                    }
                    $i = 1; $total_process_cost = array(); $total_markup = array(); $total_cost = array();
                    // echo "<pre>"; print_r($hex_id); 
                    foreach ($final as  $k => $value) {
                        if($i != 1){ 
                            //$total_process_cost .=  ", ";  
                        } 
                        //$total_process_cost[$k] = $value['currency_symbol'].$value['totalProcesCost'];
                        
                        $total_cost[$k] = $value['totalProcesCost'];
                        //if(in_array($k,$discount_included_site_id) && $value['discount'] == "yes"){
                        //$total_cost[$k] = (($total_cost[$k] * $discountSiteValue[$k] )/100);
                        //$value['totalProcesCost'] =  $total_cost[$k];
                        //$value['mark_up'] = (($total_cost[$k] * $markupSiteValue[$k]) /100);
                        //}
                        if($value['mark_up'] > 0){
                            if($i != 1){
                                //$total_markup .=  ", "; 
                            }
                            if(!in_array($k,$wafer_cost_not_included_site_id)){
                                $total_markup[$k] = (in_array($k,$round_up_cost_included_site_id)) ? $value['currency_symbol'].round($value['mark_up']) : (in_array($k,$round_down_cost_included_site_id) ? $value['currency_symbol'].(int)$value['mark_up']:$value['currency_symbol'].number_format($value['mark_up'],2,".",""));
                                //$total_process_cost[$k] = $value['currency_symbol'].number_format($value['totalProcesCost'],2);
                            }else{
                                $total_markup[$k] = (in_array($k,$round_up_cost_included_site_id)) ? $value['currency_symbol'].round($value['mark_up']) : $value['currency_symbol'].(int)$value['mark_up'];
                                //$total_markup[$k] = $value['currency_symbol'].round($value['mark_up']);
                            }
                            //$total_markup[$k] = $value['currency_symbol'].$value['mark_up'];
                            if(isset($total_cost[$k])){
                                if(in_array($k,$tiaSite) && $order['tia_markup_cost'] != 0) {
                                    $total_cost[$k] =  $total_cost[$k] + $order['tia_markup_cost'];
                                }
                                else {
                                    $total_cost[$k] = (in_array($k,$round_up_cost_included_site_id))? $total_cost[$k] + round($value['mark_up']) : (in_array($k,$round_down_cost_included_site_id)?  $total_cost[$k] + (int)$value['mark_up'] : $total_cost[$k] + $value['mark_up']);
                                }
                            }else{
                                $total_cost[$k] = $total_markup[$k];
                            }
                        }
                        if(!in_array($k,$wafer_cost_not_included_site_id)){
                        if($k == $wafer_site_id) {
                                if(!in_array($k,$excludeWaferCost)){ 
                                    $total_cost[$k] += $total_wafer_cost;
                                }
                            }
                            $total_process_cost[$k] = (in_array($k,$round_up_cost_included_site_id)) ? $value['currency_symbol'].round($value['totalProcesCost']) : (in_array($k,$round_down_cost_included_site_id)? $value['currency_symbol'].(int)$value['totalProcesCost'] : $value['currency_symbol'].number_format($value['totalProcesCost'],2,".",""));
                        }else{
                            //$total_process_cost[$k] = $value['currency_symbol'].$value['totalProcesCost'];
                            $total_process_cost[$k] = (in_array($k,$round_up_cost_included_site_id)) ? $value['currency_symbol'].$value['totalProcesCost'] : $value['currency_symbol'].(int)$value['totalProcesCost'];
                        }

                        $i++;
                    }
                    //Display Lot Type according to condition
                    if(!empty($hex_id)){
//                        //echo "heyyyyy";
//                        echo $order_details[0]['order_id'];
//                        echo "<pre>";
//                        print_R($hex_id);
//                        echo "</pre>";
//                        //die();
                    };
                    
                    $lot_type = "";
                    if(in_array("MTF501",$hex_id) || in_array("MTF501a",$hex_id)){
                        $lot_type = "OP";
                    }
                    else if(in_array("CGX01",$hex_id) || in_array("PNX01",$hex_id) || in_array("PXX01",$hex_id)){
                        $lot_type = "P";
                    }
                    else if(in_array("CTX11",$hex_id)){
                        $lot_type = "EP";
                    }
                    else{
                        $lot_type = "B";
                    }
                    if($order['site_id'] == 3){
                        if (empty($order['lot_turn_value'])) {
                            $imecpreocesscost = $lot_turn_count * $imec_settings->cost_per_lot_turn;
                        } else {
                            $imecpreocesscost = $lot_turn_count * $order['lot_turn_value'];
                        }
    
                        if (empty($order['euv_time']) ) {
                            $imec_wafer_cost_lot_turn = $imec_wafer_cost_lt / $imec_settings->cost_per_lot_turn;
                            $imec_wafer_cost_lot_turn = number_format((float) $imec_wafer_cost_lot_turn, 2, '.', '');
                            
                        } else {
                            $imec_wafer_cost_lot_turn = $imec_wafer_cost_lt / $order['lot_turn_value'];
                            $imec_wafer_cost_lot_turn = number_format((float) $imec_wafer_cost_lot_turn, 2, '.', '');
                        }
                        $total_imec = $imec_euv_time_row + $imec_wafer_cost_lt + $tem + $imecpreocesscost; 
                        if(($order['euv_time'] != 0) && ($imec_euv_time_row != 0)){
                            $imec_euv_time_lt = (float)$imec_euv_time_row / $order['euv_time'];
                        }
                    }

                    //echo $lot_type;
                    // if(isset($total_cost[1])){
                    //     $albany_cost = $this->getSiteCurrencySymbol(1).number_format($total_cost[1],2,".","");
                    // }else{
                    //     if($total_wafer_cost){
                    //         $albany_cost = $this->getSiteCurrencySymbol(1).number_format($total_wafer_cost,2,".","");
                    //     }else{
                    //         $albany_cost = $this->getSiteCurrencySymbol(1).'0.00';
                    //     }
                        
                    // }
                       // echo '<pre>'; print_r($order); 
                ?>
                    <tr>
                    <?php // if(($type != "Site")){ ?>
                        <td nowrap=""><?php echo $order['id'];?></td>
                        <?php // } ?>
                        <td nowrap=""><?php echo ($date_array == null) ? $order['shipped_date']:$newDate; 
                        ?></td>
                        <td nowrap=""><?php echo $order['request_id'];?></td>
                        <td nowrap=""><?php echo $order['user']['first_name'] . ' ' . $order['user']['last_name']; ?></td>
                        <td nowrap=""><?php echo $order['program'];?></td>
                        <td nowrap=""><?php echo $order['user']['BusinessUnits']['name'];?></td>
                        <td nowrap=""><?php echo $bu;?></td>
                        <td nowrap=""><?php echo $order['project_number'];?></td>

                        <td nowrap=""><?php echo $order['dept_code'];?></td>
                        <?php if($graph == null){ ?>
                            <td nowrap=""><?php echo $order['itd_number'];?></td>
                        <?php } ?>                        
                        <td nowrap=""><?php echo $order['lotid'];?></td>
                        <td nowrap=""><?php echo $sites[$site_id];?></td> 
                        <td nowrap=""><?php echo $lot_type;?></td> 
                        <td nowrap=""><?php echo $recipeCount;?></td> 
                        <td nowrap=""><?php echo $order['wafer_count'];?></td>
                        <td nowrap=""><?php echo ($recipeCount*$order['wafer_count']);?></td>
                        <td nowrap=""><?php echo $waferTypesArr[$order['wafer_type']];?> </td>
                        <?php
                            $ordertags_str = '';
                            if (isset($order['order_tags']) && !empty($order['order_tags'])) {
                                $ordertags = [];
                                foreach ($order['order_tags'] as $ordertagkey => $ordertagValue) {
                                    $ordertags[] = $ordertagValue['tag']['tag_name'];
                                }
                                $ordertags_str = implode(', ', array_filter($ordertags));
                            }
                        ?>
                        <td nowrap=""><?php echo $ordertags_str; ?></td>
                        <td nowrap=""><?= (isset($order_wafer_cost[1])) ? $this->getSiteCurrencySymbol(1).$order_wafer_cost[1] : $this->getSiteCurrencySymbol(1).'0.00' ?></td>
                        <td nowrap=""><?= (isset($total_process_cost[1]) ? $total_process_cost[1] : $this->getSiteCurrencySymbol(1).'0.00')?></td>
                        <td nowrap=""><?= (isset($total_markup[1]) ? $total_markup[1] : $this->getSiteCurrencySymbol(1).'0.00')?></td>
                        <td nowrap=""><?= (isset($total_cost[1]) ? $this->getSiteCurrencySymbol(1).$total_cost[1] : (isset($order_wafer_cost[1]) ? $this->getSiteCurrencySymbol(1). $order_wafer_cost[1] : $this->getSiteCurrencySymbol(1).'0' )) ?></td>
                        <?php if($graph == null){ ?>
                        <td nowrap=""><?= (isset($order_wafer_cost[2])) ? $this->getSiteCurrencySymbol(2).$order_wafer_cost[2]: $this->getSiteCurrencySymbol(2).'0'?></td>
                        <td nowrap=""><?= (isset($total_process_cost[2]) ? $total_process_cost[2] : $this->getSiteCurrencySymbol(2).'0')?></td>
                        <td nowrap=""><?= (isset($total_markup[2]) ? $total_markup[2] : $this->getSiteCurrencySymbol(2).'0')?></td>
                        <td nowrap=""><?= (isset($total_cost[2]) ? $this->getSiteCurrencySymbol(2).round($total_cost[2]) : (isset($order_wafer_cost[2]) ? $this->getSiteCurrencySymbol(2).$order_wafer_cost[2] : $this->getSiteCurrencySymbol(2).'0' ))?></td>
                        <!-- TIA Site Work-->
                        <td nowrap=""><?= (isset($order_wafer_cost[4])) ? $this->getSiteCurrencySymbol(4).$order_wafer_cost[4]:  $this->getSiteCurrencySymbol(4).'0'?></td>
                        <td nowrap=""><?= (isset($total_process_cost[4]) ? $total_process_cost[4] : $this->getSiteCurrencySymbol(4).'0')?></td>
                        <td nowrap=""><?= (($order['tia_markup_cost'] != 0)? $order['tia_markup_cost'] : (isset($total_markup[4]) ? $total_markup[4] : $this->getSiteCurrencySymbol(4).'0'))?></td>
                        <td nowrap=""><?= (isset($total_cost[4]) ? $this->getSiteCurrencySymbol(4).(int)$total_cost[4] : (isset($order_wafer_cost[4]) ? $this->getSiteCurrencySymbol(4).$order_wafer_cost[4] : $this->getSiteCurrencySymbol(4).'0' ))?></td>
                      
                        <td nowrap=""><?php  $imec_wafer_cost_lot_turn ?><?= (isset($imec_wafer_cost_lot_turn) ? $imec_wafer_cost_lot_turn : (isset($imec_wafer_cost_lot_turn) ? $imec_wafer_cost_lot_turn : '0' ))?></td>
                        
                        <td nowrap=""><?= (isset($imec_wafer_cost_lt) ? $this->getSiteCurrencySymbol(3).(int)$imec_wafer_cost_lt : (isset($imec_wafer_cost_lt) ? $this->getSiteCurrencySymbol(3).$imec_wafer_cost_lt : $this->getSiteCurrencySymbol(3).'0' ))?></td>
                     
                        <td nowrap=""><?= (isset($lot_turn_count) ? (int)$lot_turn_count : (isset($lot_turn_count) ? $lot_turn_count : '0' ))?></td>

              
                        <td nowrap=""><?= (isset($imecpreocesscost) ? $this->getSiteCurrencySymbol(3).(int)$imecpreocesscost : (isset($imecpreocesscost) ? $this->getSiteCurrencySymbol(3).$imecpreocesscost : $this->getSiteCurrencySymbol(3).'0' ))?></td>
                  
                        <td nowrap=""><?= (isset($imec_euv_time_lt) ? $this->getSiteCurrencySymbol(3).$imec_euv_time_lt : (isset($imec_euv_time_lt) ? $this->getSiteCurrencySymbol(3).$imec_euv_time_lt : $this->getSiteCurrencySymbol(3).'0' ))?></td>
                        
                        <td nowrap=""><?= (isset($imec_euv_time_row) ? $this->getSiteCurrencySymbol(3).$imec_euv_time_row : (isset($imec_euv_time_row) ? $this->getSiteCurrencySymbol(3).$imec_euv_time_row : $this->getSiteCurrencySymbol(3).'0' ))?></td>
                        
                        <?php if ($order_reports_tem == 0) { ?>
                        <td nowrap=""><?= (isset($temlt) ?(float)$temlt : (isset($temlt) ? $tem : '0' ))?></td>

                        <td nowrap=""><?= (isset($tem) ? $this->getSiteCurrencySymbol(3).(int)$tem : (isset($tem) ? $this->getSiteCurrencySymbol(3).$tem : $this->getSiteCurrencySymbol(3).'0' ))?></td>

                        <?php } ?>

                        <td nowrap=""><?= (isset($total_imec) ? $this->getSiteCurrencySymbol(3).(int)$total_imec : (isset($total_imec) ? $this->getSiteCurrencySymbol(3).$total_imec : $this->getSiteCurrencySymbol(3).'0' ))?></td>

                        <?php } ?>
                        <?php /*<td><?php echo $order['program'];?></td>
                        <td><?php echo $order['engineer']['first_name'] . ' ' . $order['engineer']['last_name']; ?></td>
                        <td><?= ($order['expidite_flag'] == 0 ) ? "No" : "YES";?></td>
                        <td><?php echo $order['confidential_level'];?></td>
                        <td><?= ($order['internal_priority'] == 0) ? "Normal" : ($order['internal_priority'] == 1 ? "Medium" : "High"); ?></td>
                        <td><?= $order['shipping_to']; ?></td>
                        <td><?= ($order['wafer_provided_by'] == 0) ? "Customer" : "TTCA Albany"; ?></td>
                        <td><?= $order['coming_from']; ?></td>
                        <td><?= $order['coat_check']; ?></td>
                        <td><?= $order['WaferTypes']['wafer_type']; ?></td>
                        <td><?= ($order['order_chargeable'] == 0) ? "No" : "Yes"; ?></td>*/ ?>
                                                                        
                    </tr>
                <?php 
            
    }

//Messsage - sample request
    public function messageTotalCountSw()
    {
        $conn = ConnectionManager::get('default');

        $userlogin = $this->request->session()->read('Auth.User');
        //pr($userlogin);
        $userid = $userlogin['id'];
        //echo $userid;die;
        $dayobj = TableRegistry::get('SampleWafer.SwMessages');
        $messageReadStatus = TableRegistry::get('SampleWafer.SwMessageReadStatus');
        $messageReadStatus = $messageReadStatus->find()->select(['message_id'])->where(['read_by ' => $userid])->hydrate(false)->toArray();

        $allmessageReadStatus = array();
        if(!empty($messageReadStatus)){
            foreach($messageReadStatus as $messageReadStatu){
                $allmessageReadStatus[] = $messageReadStatu['message_id'];
            }
        }

        $messages = $dayobj->find('all',['fields' =>['id' => 'SwMessages.id','sample_id' => 'SwMessages.sample_id','request_id' => 'SwSampleRequests.sample_requestid','message' => 'SwMessages.message','sender_id' => 'SwMessages.sender_id','sender_name' => 'CONCAT(Users.first_name," ",Users.last_name)','created' => 'SwMessages.created_on'],'order' => ['id' => 'DESC'],'contain' => ['SwSampleRequests','Users']])->where(['or' =>(['SwSampleRequests.created_by' => $userid,'SwSampleRequests.engineer_in_charge' => $userid,'SwSampleRequests.engineer_in_charge IS NULL']) ,'SwMessages.sender_id !=' => $userid])->order(['SwMessages.id' =>  'desc'])->hydrate(false)->toArray();
        //pr($messages);
        $msgCount = array();

        $msgCount = [$messages,$allmessageReadStatus];

        return $msgCount;
    }

    //Messages count- Sample request
    public function messageCountSw()
    {
        $conn = ConnectionManager::get('default');
        $userlogin = $this->request->session()->read('Auth.User');

        $userid = $userlogin['id'];

        $dayobj = TableRegistry::get('SampleWafer.SwMessages');
        $messageReadStatus = TableRegistry::get('SampleWafer.SwMessageReadStatus');
        $messageReadStatus = $messageReadStatus->find()->select(['message_id'])->where(['read_by ' => $userid]);


        $messages = $dayobj->find('all',['contain' => ['SwSampleRequests'] ])->where(['SwMessages.id NOT IN' => $messageReadStatus,'or' =>(['SwSampleRequests.created_by' => $userid,'SwSampleRequests.engineer_in_charge' => $userid,'SwSampleRequests.engineer_in_charge IS NULL']) , 'SwMessages.sender_id !=' => $userid])->order(['SwMessages.id' =>  'desc'])->hydrate(false)->toArray();

        $msgCount = count($messages);
        return $msgCount;
    }

    //Get version & group count of request
    public function getGroupVersionCount($project_name){

     $swSampleRequests = TableRegistry::get('SampleWafer.SwSampleRequests');
     $sampleRequest_count = $swSampleRequests->find('all')->where(['project_name' => $project_name])->hydrate(false)->toArray();
    
     return count($sampleRequest_count);
    } 
    //Get latest status and engineer_in_charge against version major
    public function getLatestMinorData($group_no,$project_name,$type){
        
        $swSampleRequests = TableRegistry::get('SampleWafer.SwSampleRequests');
      
        $status = array('released_to_gws');
        //$status = array();
        if($type == 'estimate_date') { 
            $sampleRequest = $swSampleRequests->find()->select(['group' => 'MAX(estimated_delivery_date)'])->where(['group_no' => $group_no,'project_name' => $project_name])->order(['id' =>  'desc'])->hydrate(false)->first();
            //print_r( $sampleRequest ); exit;
            return $sampleRequest['group'];
        }
        else if($type == 'estimate_date_new') {
            $sampleRequest = $swSampleRequests->find()->select(['group' => 'MAX(estimated_delivery_date_new)'])->where(['group_no' => $group_no,'project_name' => $project_name])->order(['id' =>  'desc'])->hydrate(false)->first();
            //print_r( $sampleRequest ); exit;
            return $sampleRequest['group'];
        }
        else {
            //$sampleRequest = $swSampleRequests->find('all')->where(['group_no' => $group_no,'project_name' => $project_name,'status NOT IN' => $status ])->order(['id' =>  'desc'])->hydrate(false)->toArray();
            $sampleRequest = $swSampleRequests->find('all')->where(['group_no' => $group_no,'project_name' => $project_name])->order(['id' =>  'desc'])->hydrate(false)->toArray();
            if($type == 'status'){
                return $sampleRequest[0]['status'];
              }
            
             else if($type == 'engineercharge'){
                    $UserDetails = TableRegistry::get('Users');
                    if($sampleRequest[0]['engineer_in_charge']){
                        $UserDetail = $UserDetails->get($sampleRequest[0]['engineer_in_charge']);
                        $name = $UserDetail['first_name'] . ' ' . $UserDetail['last_name'];
                    }
                    else{
                        $name = ''; 
                    }
                    return $name;
                }
                else if($type == 'sampleFor'){
                    $UserDetails = TableRegistry::get('Users');
                    if($sampleRequest[0]['sample_for']){
                        $UserDetail = $UserDetails->get($sampleRequest[0]['sample_for']);
                        $name = $UserDetail['first_name'] . ' ' . $UserDetail['last_name'];
                    }
                    else{
                        $name = ''; 
                    }
                    return $name;
                }
                else{
                    return false;
                }  
        }
       
    } 
     //Get history data for request-listing
     public function getRequestListingHistoryRecordId($id,$key,$model,$plugin=null){
        $model = ($plugin) ? $plugin.'.'.$model : $model;
        $model = TableRegistry::get($model);
        $all_data = $model->find('list',['keyField' => ' ','valueField' => 'id'])->select(['id'])->where([$key => $id,'flag' => 1])->order(['id' => 'DESC'])->limit(3)->hydrate(false)->toArray();
        if(!empty($all_data) && count($all_data) >= 1){ 
            return $all_data[0];
        }else{
            return false;
        }
    }
    //Get lot count
    public function getLotCount($order_id){

        $OrderLotDetails =   TableRegistry::get('OrderLotDetails');
        $order_lots = $OrderLotDetails->find('all')->where(['order_id' =>  $order_id])->hydrate(false)->toArray();

      return  $lot_count = (!empty($order_lots)) ? count($order_lots) : 1;
    }

    public function getSiteData($site_name){
       
        $data = "";
        if($site_name){
            $site = TableRegistry::get('Sites');
            $data = $site->find()->select(['currency_symbol','id'])->where(['site_name' => $site_name])->hydrate(false)->first();
            if($data){
                return $data;
            }
        }
    }


    //Get User Roles
    public function getUserRoles($roleIds)
    {
        $Users = TableRegistry::get('Users');
        $roles = explode(',',$roleIds);
        $Roles = '';
        
        $roles = $Users->UserRoles->find('list',['keyField' => ' ','valueField' => 'role'])->select(['role'])->where(['UserRoles.id IN' => $roles])->hydrate(false)->toArray();
        
        $count = count($roles);
        foreach($roles as $k => $role){
            $Roles.= $this->modify($role);  
            if($count > $k+1){
                $Roles .= ',';
            }
        }

       return $Roles;
    }
    public function checkRequestViewPermission($name){
        $flag = 0;
        $swSampleRequest = TableRegistry::get('SwSampleRequests');
        $userEmail = $this->request->session()->read('Auth.User.email');
        $userId = $this->request->session()->read('Auth.User.id');
        if($userEmail != "") {
            $swSampleRequests = $swSampleRequest->find()->select(['stakeholders','created_by','sample_for','engineer_in_charge'])->where(['project_name' => $name])->hydrate(false)->toArray();
            foreach($swSampleRequests as $request) {
                if($request['stakeholders'] !== "") {
                    $stakes = explode(',',$request['stakeholders']);
                    if(in_array($userEmail,$stakes)) {
                        $flag = 1;
                    }
                }
                if($request['created_by'] == $userId || $request['sample_for'] == $userId || $request['engineer_in_charge'] == $userId) {
                    $flag = 1;
                }
            }
        }
       return $flag;
    }
    // public function newLangSettings($setlanguage){
    //     $input = fopen(ROOT.'/language_settings.csv', 'r');  //open for reading
    //     $languagearray=array();
    //     while( false !== ( $data = fgetcsv($input) ) ){  //read each line as an array
            
    //         if(isset($data[1])){
                
    //             $engval = $data[2];
    //             $japval = $data[3];
    //             if($setlanguage == 'lang_eng'){
    //                 $langval = $engval;
    //                 }else{
    //                 $langval = $japval;
    //             }
    //             $languagearray[$data[1]]=$langval;
    //         }
    //     }
    //     fclose( $input );
    //     return $languagearray;
    // }

    // fetech language text or help text using an array key
    public function getLangSettings($key, $languagearray){
        if(isset($languagearray[$key])){
            return $languagearray[$key];
        }else{
            return $key;
        }
    }  

    // Fetch language help text with html in a array
    // No longer in use
    public function newLangtextSettings($settextlanguage){
        $textlanguagearray=array();
        $input = fopen(ROOT.'/language_settings.csv', 'r');  //open for reading 
        while( false !== ( $data = fgetcsv($input) ) )
        
        {  //read each line as an array
            if(isset($data[1])){
                if($settextlanguage == 'lang_eng')
                {
                    $help_txt = (!empty($data[4])) ? '<div class="help-tip"><p>'.$data[4].'</p></div>' : "";
                    }else{
                    $help_txt = (!empty($data[5]))  ? '<div class="help-tip"><p>'.$data[5].'</p></div>' : "";
                }
                $textlanguagearray[$data[1]]=$help_txt;
            }
        }
        //close both files
        fclose( $input );
        
        return $textlanguagearray;
    }
    
    public function newGetLangHelpTextSettings($settextlanguage){
        $helptextlanguagearray=array();
        $input = fopen(ROOT.'/language_settings.csv', 'r');  //open for reading 
        while( false !== ( $data = fgetcsv($input) ) )
        
        {  //read each line as an array
            if(isset($data[1])){
                if($settextlanguage == 'lang_eng')
                {
                    $help_lan = (!empty($data[4])) ? $data[4] : "";
                    }else{
                    $help_lan = (!empty($data[5])) ? $data[5] : "";
                }
                $helptextlanguagearray[$data[1]]=$help_lan;
            }
        }
        //close both files
        fclose( $input );
       
        return $helptextlanguagearray;
    }
    
    public function checkRecipe($id, $recipe_id)
    {
        $Recipes = TableRegistry::get('Recipes');
        
        $recipe = $Recipes->find()->where(['status' => 0, 'recipeid' => $recipe_id, 'id !=' => $id])->first();
        if(empty($recipe)){
           return false;
           }else{
           
           return true;
           }
    }
    function getSampleFlow($id){
       
        $userlogin = $this->request->session()->read('Auth.User');
        //pr($userlogin);
        $userid = $userlogin['id'];
        $Recipes = TableRegistry::get('Recipes');
        $swSampleRequest = TableRegistry::get('SwSampleRoutes');
        $file = $swSampleRequest->find()->select(['document'])->where(['id' => $id])->hydrate(false)->first();
        $doc =  $file['document'];
        $j = 1;
      //  echo $doc; exit;
        if($doc !== NULL) {
        if (file_exists(WWW_ROOT . 'img/uploads/sw_documents/'.$doc)) { 
           $costCalcEnableCheckboxCountVal = 25;
            $k = 1;
            $checkvalue = array();
            $lotCount = 1;
            $allRecipes = [];
            $res = [];
            $html = '';
            $site_url = Configure::read('site_url');
            $setlanguage = 'lang_eng';
            ini_set('memory_limit', '5021M');
            $toolCostHeading = '<th>'.$this->getLangSettings('ORDER_CREATE_TOOL_COST', $langarray).'</th>';
            $toolHexIdHeading = '<th>'.$this->getLangSettings('RECIPE_FIELD_TOOL_HEX_ID', $langarray).'</th>';
            $toolNameHeading = '<th>'.$this->getLangSettings('TOOL_FIELD_TOOL_NAME', $langarray).'</th>';
            $emptyTableHeading = '<th></th>';
            $toolCostInputBox = '<td class="cost-block"><input type="text" class="tool-cost" name="tool_cost' . $lotCount . '[]" size="1"/></td>';
            $toolHexIdBox = '<td class="tool_hex_id"></td>';
            $toolNameBox = '<td class="tool_name"></td>';
            $html .='<div class="lotTableContainer"><div class="tableActionBar text-right"><div class="lotLabelDiv"><div class="lotNumberContainer">'.$this->getLangSettings('ORDER_LOT_TEXT', $langarray).' <span class="lotNumber">'.  $lotCount . '.</span></div></div><div class="tableAction"><button type="button" class="btn btn-info btn-xs uploadcsv" >Upload Flow</button>&nbsp;<button type="button" class="btn btn-info btn-xs copyLotbtn" >'.$this->getLangSettings('ORDER_COPY_LOT_TEXT', $langarray) .'</button>&nbsp';
            $html .='</div></div>';
            $html .='<div class = "sa_scroll_table"><table class="table table-striped table-bordered table-hover dataTables-example lotTable">';
            $html .='<thead><tr>';
            $html .='<th>'.$this->getLangSettings('RECIPE_ACTIONS', $langarray).'</th>';
            $html .='<th>'.$this->getLangSettings('ORDER_RECIPE_SLOT_TEXT', $langarray).'</th>';
                 $enableDisableRow = '';
                        for ($i = 1; $i <= 25; $i++) {
                            $html .= '<th>' . $i . '</th>';
                            $enableDisableRow .= '<th><label class="custom-check"><input class="slotEnableDisable" name="enabledslots' . $i . '[' . $lotCount . ']" type="checkbox" id="slotEnableDisable_' . $i . '" checked="1"/><span></span></label></th>';
                        }
                        $enableDisableRow .= $emptyTableHeading;
                       $html .= '<th>'.$this->getLangSettings('ORDER_CREATE_TOOL_COST', $langarray).'</th>';
                       $html .= '<th>'.$this->getLangSettings('RECIPE_FIELD_TOOL_HEX_ID', $langarray).'</th>';
                       $html .= '<th>'.$this->getLangSettings('TOOL_FIELD_TOOL_NAME', $langarray).'</th>';
                      // echo $toolCostHeading;
                      //  echo $toolHexIdHeading;
                      //  echo $toolNameHeading;
            $html .='<th>'.$this->getLangSettings('RECIPE_STEP', $langarray).'</th></tr>';

            $html .='<tr class="uncheckAll">';
            $html .='<th></th>';
            $html .='<th>'.$this->getLangSettings('ORDER_ENABLE_DISABLE_TEXT', $langarray).'</th>'.$enableDisableRow;
            $html .='<th></th>';
            $html .='<th></th>';
            $html .='<th><div class="allactions"><a href="javascript:void(0)"><i class="fa fa-check checkUncheckWaferRow" aria-hidden="true" title="Enable Disable All"></i></a></div></th>';
            $html .='</tr>';
            $html .='<tr>';
            $html .='<th></th>';
            $html .='<th>'.$this->getLangSettings('ORDER_WAFER_ID_TEXT', $langarray).'</th>';
                for ($i = 1; $i <= 25; $i++) {
                    $html .= '<td><input type="text" class="waferInputBox" name="wafer' . $i . '[]" size="1"/></td>';
                    }
                    //echo $emptyTableHeading;
            $html .='<th></th>';
            $html .='<th></th>';
            $html .='<th></th>';                   
            $html .='<th></th>';                        
            $html .='</tr>';
            $html .='</thead>';
            $html .='<tbody class="sortable">';
            //exit;
            $ext = strtolower(pathinfo($doc, PATHINFO_EXTENSION));
            if($ext == 'csv') {
               
            $file = fopen(WWW_ROOT . 'img/uploads/sw_documents/'.$doc, 'r');  //open for reading 

            while (false !== ( $data = fgetcsv($file) )) {
                
                $count_arr = count($data);
                if($count_arr !== 1) // if file is not empty(blank)
                {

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
                                $recipe = $Recipes->find()->select(['id' => 'Recipes.id', 'recipe_type' => 'Recipes.recipe_type','site_id' => 'Recipes.site_id', 'hex_id' => 'Tools.hex_id', 'tool_name' => 'Tools.tool_name','toolid' => 'Tools.id', 'recipe_name' => 'Recipes.recipe_name', 'recipid' => 'Recipes.recipeid', 'toolname' => 'Tools.tool_name', 'cost' => 'Tools.cost'])->contain(['Tools'])->where(['recipeid' => $logicalRecipeId,'Recipes.status' => 0])->limit(1)->hydrate(false)->toArray();
                                if (empty($recipe)) {
                                   
                                    $html .='<tr><td class="addRecipes"><span class="drag-icon"></span><i class="fa fa-search addRecipe" aria-hidden="true" title="Add Recipe" ></i>';
                                    // if (in_array($user['user_role_id'], Configure::read('add_suggest_recipe_access'))) {
                                    $html .='<img src="' . $site_url . 'icon-dolor.png" width="" class="boxtext recipeiconn" title="Add Recipe Suggestion">';
                                    // }
                                    
                                    //$html .= '';
                                    $html .= '<input type="hidden" name="recipe' . $lotCount . '[]" class="recipe-input-box" value=""/>';
                                    $html .= '<input type="hidden" name="site' . $lotCount . '[]" class="site-input-box" value="0"/>';
                                    $html .= '</td>';
                                    $html .= '<td><div class="showDependentClass"></div><div class="SuggestNote">' . $logicalRecipeId . '</div><input type="hidden" name="note' . $lotCount . '[]" autocomplete="off" class="note-input-box" value=' . $logicalRecipeId . '></td>';
                                    for ($i = 1; $i <= $costCalcEnableCheckboxCountVal; $i++) {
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
                                        
                                        
                                        $html .='<tr><td class="addRecipes"><span class="drag-icon"></span><i class="fa fa-search addRecipe" aria-hidden="true" title="Add Recipe" ></i>';
                                        //if (in_array($user['user_role_id'], Configure::read('add_suggest_recipe_access'))) {
                                        $html .='<img src="' . $site_url . 'icon-dolor.png" width="" class="boxtext recipeiconn" title="Add Recipe Suggestion">';
                                        // }
                                        //$html .='<span id="textbox" class="boxtext" title="Add Recipe Suggestion">'. $linkH->langSettings('ORDER_CREATE_ADD_RECIPE', $setlanguage).'</span>';
                                        //$html .= '<div class="showDependentClass">'. $recipe[0]['recipe_name'] .'</div>';
                                        $html .= '<div class="SuggestNote"></div>';
                                        $html .= '<input type="hidden" name="recipe' . $lotCount . '[]" class="recipe-input-box" value=' . $recipe[0]["id"] . '/>';
                                        $html .= '<input type="hidden" name="site' . $lotCount . '[]" class="site-input-box" value="site'.$recipe[0]["site_id"].'"/>';
                                        $html .= '</td>';
                                        $html .= '<td>' . $recipe_type_html . '<div class="showDependentClass">' . $recipe[0]['recipe_name'] . '</div><input type="hidden" name="note' . $lotCount . '[]" autocomplete="off" class="note-input-box" value="0"/></td>';
                                        for ($i = 1; $i <= $costCalcEnableCheckboxCountVal; $i++) {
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
            }
            else {
                $file_path = WWW_ROOT . 'img/uploads/sw_documents/'.$doc;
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
                                            $recipe = $Recipes->find()->select(['id' => 'Recipes.id', 'recipe_type' => 'Recipes.recipe_type', 'hex_id' => 'Tools.hex_id','tool_name' => 'Tools.tool_name','site_id' => 'Recipes.site_id', 'toolid' => 'Tools.id', 'recipe_name' => 'Recipes.recipe_name', 'recipid' => 'Recipes.recipeid', 'toolname' => 'Tools.tool_name', 'cost' => 'Tools.cost'])->contain(['Tools'])->where(['recipeid' => $logicalRecipeId,'Recipes.status' => 0])->limit(1)->hydrate(false)->toArray();
                                            if (empty($recipe)) {

                                                $html .='<tr><td class="addRecipes"><span class="drag-icon"></span><i class="fa fa-search addRecipe" aria-hidden="true" title="Add Recipe" ></i>';
                                               // if (in_array($user['user_role_id'], Configure::read('add_suggest_recipe_access'))) {
                                                $html .='<img src="' . $site_url . 'icon-dolor.png" width="" class="boxtext recipeiconn" title="Add Recipe Suggestion">';
                                              //  }
                                                $html .= '<input type="hidden" name="recipe' . $lotCount . '[]" class="recipe-input-box" value=""/>';
                                                $html .= '<input type="hidden" name="site' . $lotCount . '[]" class="site-input-box" value="0"/>';
                                                $html .= '</td>';
                                                $html .= '<td><div class="showDependentClass"></div><div class="SuggestNote">' . $logicalRecipeId . '</div><input type="hidden" name="note' . $lotCount . '[]" autocomplete="off" class="note-input-box" value=' . $logicalRecipeId . '></td>';
                                                for ($ic = 1; $ic <= $costCalcEnableCheckboxCountVal; $ic++) {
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
                                                  //  if (in_array($user['user_role_id'], Configure::read('add_suggest_recipe_access'))) {
                                                    $html .='<img src="' . $site_url . 'icon-dolor.png" width="" class="boxtext recipeiconn" title="Add Recipe Suggestion">';
                                                   // }
                                                    $html .= '<div class="SuggestNote"></div>';
                                                    $html .= '<input type="hidden" name="recipe' . $lotCount . '[]" class="recipe-input-box" value=' . $recipe[0]["id"] . '/>';
                                                    $html .= '<input type="hidden" name="site' . $lotCount . '[]" class="site-input-box" value="site'.$recipe[0]["site_id"].'"/>';
                                                    $html .= '</td>';
                                                    $html .= '<td>' . $recipe_type_html . '<div class="showDependentClass">' . $recipe[0]['recipe_name'] . '</div><input type="hidden" name="note' . $lotCount . '[]" autocomplete="off" class="note-input-box" value="0"/></td>';

                                                    for ($ic = 1; $ic <= $costCalcEnableCheckboxCountVal; $ic++) {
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
           $html .= '</tbody></table></div></div>';

        }
        else {
            $html = 'empty';
        }
    }
        else {
            $html = 'empty';
        }
        
       return $html;
    }
    public function getuserrolebyid($role_id){
        
          $userrole = TableRegistry::get('UserRoles');
           $userrole = $userrole->get($role_id, [
            'contain' => []
            ]);
           
            $rquester_role ='';
            if(isset($userrole->role)){
                $rolearr = explode('_', $userrole->role);
                if(isset($rolearr[0])){
                   $rquester_role.=ucFirst($rolearr[0]);
                }
                if(isset($rolearr[1])){
                   $rquester_role.=' '.ucFirst($rolearr[1]);
                } 
                if(isset($rolearr[2])){
                   $rquester_role.=' '.ucFirst($rolearr[2]);
                }
            }
           return $rquester_role;
        
        }
        public function getBuDetail($id = null) {
            if($id) {
                $bu = TableRegistry::get('Bu');
                $budata = $bu->find()->where(['id' => $id, 'business_unit_id' => 1])->order(['id' => 'DESC'])->limit(1)->hydrate(false)->toArray();
                if(!empty($budata)) {
                    return "ttca";
                }
                else {
                    return "no";
                }
            }

        }
        public function getOrderInfo($id) {
            $orders = TableRegistry::get('Orders');
            $data = $orders->find()->select(['request_id','wafer_count','program'])->where(['id' => $id])->order(['id' => 'DESC'])->hydrate(false)->first();
            return $data;
        }
        public function getCustomerHoldOptions($id){
            $OrderHistory = TableRegistry::get('OrderHistory');
            $prevStatus = $OrderHistory->find()->select(['status'])->where(['order_id' => $id, 'status !=' => 'customer_hold'])->order(['id' => 'DESC'])->limit(1)->hydrate(false)->toArray();
            $prevS = $prevStatus[0]['status'];
            $customer_hold_status = array('customer_hold' => 'Customer Hold',$prevS => $this->modify($prevS));
            return $customer_hold_status;
        }
}