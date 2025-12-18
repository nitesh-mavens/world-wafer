<?php

namespace App\Controller\Admin;

use Cake\Core\Configure;
use App\Controller\AppController;
use Cake\Datasource\ConnectionManager;
use Cake\Routing\Router;

/**
 * Messages Controller
 *
 * @property \App\Model\Table\MessagesTable $Messages
 *
 * @method \App\Model\Entity\Message[] paginate($object = null, array $settings = [])
 */
class MessagesController extends AppController {
    
    
    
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

    /**
     * Index method
     *
     * @return \Cake\Http\Response|void
     */
    public function index() {
        $conn = ConnectionManager::get('default');
        $this->loadModel('Users');
        $this->loadModel('Groups');
        $userid = $this->Auth->user('id');
        $userroleid = $this->Auth->user('user_role_id');
        $user_orgn = $this->Auth->user('business_unit');
        $Users = $this->Users->find('all')->where(['id !=' => $userid , 'status' => 0])->order(['Users.id' =>  'desc'])->hydrate(false)->toArray();
        
        $topuser_detail = $this->Users->find('all')->where(['id !=' => $userid  , 'status' => 0])->order(['Users.id' =>  'desc'])->hydrate(false)->first();
        $topuser_id = $topuser_detail['id'];
        $topusername = $topuser_detail['first_name'].' '.$topuser_detail['last_name'];        
        $this->loadModel('Orders');
        if($userroleid == 3){
            //$Orders = $this->Orders->find('all',['contain' => ['Users'] ])->where(['Orders.is_deleted' => 0 ,'Orders.created_by' => $userid,'Users.business_unit' => $user_orgn])->order(['Orders.id' => 'desc'])->hydrate(false)->toArray();
            //$Orders = $this->Orders->find('all',['contain' => ['Users'] ])->where(['Orders.is_deleted' => 0 ,'Orders.created_by' => $userid])->order(['Orders.id' => 'desc'])->hydrate(false)->toArray();
            $All_orders = $this->Orders->find('all',['fields' =>['order_id' => 'Orders.id','request_id' => 'Orders.request_id']])->where(['Orders.is_deleted' => 0,'Orders.created_by' => $userid])->order(['Orders.id' => 'desc'])->hydrate(false)->toArray();
            $Orders = $this->Messages->find('all',['fields' => ['id' => 'MAX(Messages.id)','order_id' => 'Orders.id','request_id' => 'Orders.request_id','group_id'=>'Groups.id','g_name' => 'Groups.name'],'group' => ['Messages.order_id','Messages.group_id'],'order' => ['id' => 'DESC'],'contain' => ['Groups','Orders'=> function($q){ $userid = $this->Auth->user('id'); return $q->where(['Orders.is_deleted' => 0 ,'Orders.created_by' => $userid]);}] ])->hydrate(false)->toArray();
            
            $order_exist = array();
            if(!empty($Orders)){              
                foreach($Orders as $k => $Order){
                    $group_id = $Order['group_id'];
                    if(!empty($group_id)){
                        $group_infos = $this->Groups->find('all')->select(['group_members' => 'Groups.Members'])->where(['Groups.id' => $group_id])->hydrate(false)->toArray();
                        foreach($group_infos as $group_info){
                            $group_members = json_decode($group_info['group_members']);
                            if(!in_array($userid,$group_members)){
                                unset($Orders[$k]);
                            }
                        }
                    }else{
                        $order_exist[$Order['order_id']] = $Order['order_id'];
                    }
                    
                } 
            }
            
            if(!empty($All_orders)){
                $i = 0;
                foreach($All_orders as $All_order){                        
                    if(!in_array($All_order['order_id'], $order_exist)){
                        array_push($Orders,$All_order);
                        $i++;
                    }
                }
            }
            
            // $querys = $this->Messages->find()->select(['Order_id' => 'DISTINCT Messages.order_id'])->contain(['Orders'])->where(['Messages.group_id' => 0,'Orders.is_deleted' => 0,'Orders.created_by' => $userid])->order(['Messages.id' => 'desc'])->hydrate(false)->toArray();
            //$topmessage_detail = $this->Messages->find('all',['contain' => ['Users','Orders'] ])->where(['Orders.is_deleted' => 0,'or' => ['Orders.created_by' => $userid]])->order(['Messages.id' =>  'desc'])->hydrate(false)->first();
            $topmessage_detail = $this->Messages->find('all',['contain' => ['Users','Orders','Groups'] ])->where(['Orders.is_deleted' => 0,'Orders.created_by' => $userid])->order(['Messages.id' =>  'desc'])->hydrate(false)->first();
            
            
            if(!empty($topmessage_detail)){
//                $toporder_detail = $this->Orders->find('all',['contain' => ['Users'] ])->where(['Orders.is_deleted' => 0,'Orders.id' => $topmessage_detail['order_id']])->order(['Orders.id' =>  'desc'])->hydrate(false)->first();
//                $toporder_id = $toporder_detail['id'];
//                $topordername = $toporder_detail['request_id'];
                if(isset($topmessage_detail['group_id']) && !empty($topmessage_detail['group'])){
                    if($topmessage_detail['group']['name']){
                        $group_name = $topmessage_detail['group']['name'];
                    }else{
                        $group_name = 'Group';
                    }
                    $gid = $topmessage_detail['group_id'];
                    $toporder_id = $topmessage_detail['order']['id'];
                    $topordername = $group_name.' @ '.$topmessage_detail['order']['request_id'];
                }else{
                    $gid = '';
                    $toporder_id = $topmessage_detail['order']['id'];
                    $topordername = $topmessage_detail['order']['request_id'];
                }
                
            }else{                
                $toporder_detail = $this->Orders->find('all',['contain' => ['Users'] ])->where(['Orders.is_deleted' => 0,'Orders.created_by' => $userid])->order(['Orders.id' =>  'desc'])->hydrate(false)->first();            
                $gid = '';
                $toporder_id = $toporder_detail['id'];
                $topordername = $toporder_detail['request_id'];
            }
            
            
        }else{
            //echo "hello";
            //$Orders = $this->Orders->find('all',['contain' => ['Users'] ])->where(['Orders.is_deleted' => 0,'Users.business_unit' => $user_orgn])->order(['Orders.id' => 'desc'])->hydrate(false)->toArray();
            //$Orders = $this->Orders->find('all',['contain' => ['Users'] ])->where(['Orders.is_deleted' => 0,'or' => ['Orders.created_by' => $userid,'Orders.engineer_in_charge' => $userid]])->order(['Orders.id' => 'desc'])->hydrate(false)->toArray();
            $All_orders = $this->Orders->find('all',['fields' =>['order_id' => 'Orders.id','request_id' => 'Orders.request_id']])->where(['Orders.is_deleted' => 0,'or' => ['Orders.created_by' => $userid,'Orders.engineer_in_charge' => $userid]])->order(['Orders.id' => 'desc'])->hydrate(false)->toArray();
            $Orders = $this->Messages->find('all',['fields' => ['id' => 'MAX(Messages.id)','order_id' => 'Orders.id','request_id' => 'Orders.request_id','group_id'=>'Groups.id','g_name' => 'Groups.name'],'group' => ['Messages.order_id','Messages.group_id'],'order' => ['id' => 'DESC'],'contain' => ['Groups' ,'Orders'=> function($q){ $userid = $this->Auth->user('id'); return $q->where(['Orders.is_deleted' => 0 ,'or'=> ['Orders.created_by' => $userid,'Orders.engineer_in_charge' => $userid]]);}] ])->hydrate(false)->toArray();
            
//            $usergroups = $conn->execute("select id from `groups` where json_search(members, 'one', '".$userid."') is not null");
//            
//            $usergroups = $usergroups ->fetchAll('assoc');
//            $allusergroups = [];
//            foreach($usergroups as $usergroup){
//              //pr($usergroup);
//              $allusergroups[] = $usergroup['id'];
//            }
//            $allusergroups = implode(',', $allusergroups);
//            
//            $stmt = $conn->execute('SELECT MAX(Messages.id) AS `id`, Messages.order_id AS `order_id`, Orders.request_id AS `request_id`, Messages.group_id AS `group_id`, Groups.name AS `g_name` FROM messages Messages INNER JOIN orders Orders ON Orders.id = Messages.order_id LEFT JOIN groups Groups ON Groups.id = Messages.group_id WHERE Orders.is_deleted = 0 AND( Orders.engineer_in_charge = '.$userid.' or Orders.created_by = '.$userid.' or Groups.id IN ('.$allusergroups.') ) GROUP BY Messages.order_id, Messages.group_id ORDER BY id DESC');
//            $Orders = $stmt ->fetchAll('assoc');
            $order_exist = array();
            if(!empty($Orders)){              
                foreach($Orders as $k => $Order){
                    $group_id = $Order['group_id'];
                    if(!empty($group_id)){
                        $group_infos = $this->Groups->find('all')->select(['group_members' => 'Groups.Members'])->where(['Groups.id' => $group_id])->hydrate(false)->toArray();
                        foreach($group_infos as $group_info){
                            $group_members = json_decode($group_info['group_members']);
                            if(!in_array($userid,$group_members)){
                                unset($Orders[$k]);
                            }
                        }
                    }else{
                        $order_exist[$Order['order_id']] = $Order['order_id'];
                    }
                    
                } 
            }
            
            if(!empty($All_orders)){
                $i = 0;
                foreach($All_orders as $All_order){                        
                    if(!in_array($All_order['order_id'], $order_exist)){
                        array_push($Orders,$All_order);
                        $i++;
                    }
                }
            }
            //pr($Orders);
            //$querys = $this->Messages->find()->select(['Order_id' => 'DISTINCT Messages.order_id'])->contain(['Orders'])->where(['Messages.group_id' => 0,'Orders.is_deleted' => 0,'or' => ['Orders.created_by' => $userid,'Orders.engineer_in_charge' => $userid]])->order(['Messages.id' => 'desc'])->hydrate(false)->toArray();
            $topmessage_detail = $this->Messages->find('all',['contain' => ['Users','Orders','Groups'] ])->where(['Orders.is_deleted' => 0,'or' => ['Orders.created_by' => $userid,'Orders.engineer_in_charge' => $userid]])->order(['Messages.id' =>  'desc'])->hydrate(false)->first();
            //pr($topmessage_detail);
            
            if(!empty($topmessage_detail)){
                //$toporder_detail = $this->Orders->find('all',['contain' => ['Users'] ])->where(['Orders.is_deleted' => 0,'Orders.id' => $topmessage_detail['order_id']])->order(['Orders.id' =>  'desc'])->hydrate(false)->first();
                if(isset($topmessage_detail['group_id']) && !empty($topmessage_detail['group'])){
                    if($topmessage_detail['group']['name']){
                        $group_name = $topmessage_detail['group']['name'];
                    }else{
                        $group_name = 'Group';
                    }
                    $gid = $topmessage_detail['group_id'];
                    $toporder_id = $topmessage_detail['order']['id'];
                    $topordername = $group_name.' @ '.$topmessage_detail['order']['request_id'];
                }else{
                    $gid = '';
                    $toporder_id = $topmessage_detail['order']['id'];
                    $topordername = $topmessage_detail['order']['request_id'];
                }
                
            }else{
                $toporder_detail = $this->Orders->find('all',['contain' => ['Users'] ])->where(['Orders.is_deleted' => 0,'or' => ['Orders.created_by' => $userid,'Orders.engineer_in_charge' => $userid]])->order(['Orders.id' =>  'desc'])->hydrate(false)->first();
                //$toporder_detail = $this->Orders->find('all',['contain' => ['Users'] ])->where(['Orders.is_deleted' => 0,'Orders.id' => $topmessage_detail['order_id']])->order(['Orders.id' =>  'desc'])->hydrate(false)->first();            
                //echo "hey";
                //pr($toporder_detail);
                $gid = '';
                $toporder_id = $toporder_detail['id'];
                $topordername = $toporder_detail['request_id'];
            }
            
        }
        //echo $topordername;
//        echo count($Orders);
//        pr($Orders);
        //pr($toporder_detailss);
//        $all_orders = array();
//        if(!empty($Orders)){
//            foreach($Orders as $Orderss){            
//                $all_orders[$Orderss['id']] = $Orderss;
//            }
//        }
//        
//        $mess_order_id = array();
//        
//        if(!empty($querys)){
//            foreach($querys as $k=>$query){            
//                $mess_order_id[$query['Order_id']] = $query['Order_id'];
//            }
//            $Orders = array_replace($mess_order_id, $all_orders);            
//        }
        $group_id = 0;
        if($gid && $gid != null){
            $group_id = $gid;
        }
        
        $conn = ConnectionManager::get('default');
        $Messages = [];
        $endrecord = '';
        $lastmsgid = '';
        if($toporder_id != 0 || $toporder_id != ''){
            $sql_postpone = 'SELECT m.id,m.sender_id,m.receiver_id,m.message,m.is_read,m.status,m.created_on,Concat(sender.first_name," ",sender.last_name) as senderName FROM messages m INNER JOIN users sender ON m.sender_id=sender.id WHERE m.group_id = "'.$group_id.'" AND m.order_id = "'.$toporder_id.'" ';
            $stmt = $conn->execute($sql_postpone);
            $Messages = $stmt->fetchAll('assoc');
            $endrecord = end($Messages);
            $lastmsgid = $endrecord['id'];
        }
        
        $sender_id = $userid;
        $receiver_id = $topuser_id;
        
        $this->set(compact('group_id','Messages' ,'Users' ,'sender_id','receiver_id','topusername','lastmsgid','Orders' ,'toporder_id' ,'topordername'));
        $this->set('_serialize', ['messages']);
    }

    /**
     * View method
     *
     * @param string|null $id Message id.
     * @return \Cake\Http\Response|void
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null) {
        $message = $this->Messages->get($id, [
            'contain' => ['Users']
        ]);

        $this->set('message', $message);
        $this->set('_serialize', ['message']);
    }
    
    public function send($stackholders = null)
    {  // pr($this->request->getData());die;
        $this->loadModel('Users');
        $this->loadModel('Orders');
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $message = $this->Messages->newEntity();
        if ($this->request->is('post')) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
                die;
            }
            $message = $this->Messages->patchEntity($message, $this->request->getData());
            $message->order_id =  $this->request->getData('order_id');
            $message->group_id = $this->request->getData('group_id');
            if ($msg = $this->Messages->save($message)) {
                $latest_id = $msg->id;
                $msgDetail = $this->Messages->find('all',['contain' => ['Users'] ])->where(['Messages.id' => $latest_id])->first(); 
                
                $result = $this->latestMessageAppend($msgDetail);
                
                if($msg->group_id != 0){
                    
                    $this->loadModel('Groups');
                    $msgDetail = $this->Groups->find('all')->where(['Groups.id' => $msg->group_id])->first();
                    $membersid = json_decode($msgDetail->members);
                    $senderid = $msg->sender_id;
                    if (($key = array_search($senderid, $membersid)) !== false) {
                        unset($membersid[$key]);
                    }
                   
                    foreach($membersid as $emaildata)
                    {
                        $userdata = $this->Users->find('all')->where(['Users.id' => $emaildata])->first();   
                        $email_arr[] = $userdata->email;
                    }
                    
                    if($stackholders){
                        $order_stakeholders = $this->Orders->find()->select(['stackholders' => 'Orders.stakeholders'])->where(['id' => $message->order_id])->hydrate(false)->first();                        
                        if(!empty($order_stakeholders)){
                            $stack_email_arr = explode(',',$order_stakeholders['stackholders']);
                            foreach($stack_email_arr as $emaildata){
                                $email_arr[] = $emaildata;
                            }                           
                        }                      
                    }
                    
                    if(!empty($email_arr)){
                        $this->sendEmailNotification($email_arr,$msg->message,$message->order_id,$msg->sender_id,$msg->group_id);
                    }                                      
                }else{
                    
                    $email_arr[] = $this->emailBasedOnRole($message->order_id);
                    
                    if($stackholders){
                        $order_stakeholders = $this->Orders->find()->select(['stackholders' => 'Orders.stakeholders'])->where(['id' => $message->order_id])->hydrate(false)->first();                        
                        
                        if(!empty($order_stakeholders['stackholders'])){
                            
                            $stack_email_arr = explode(',',$order_stakeholders['stackholders']);
                            foreach($stack_email_arr as $emaildata){
                                $email_arr[] = $emaildata;
                            }                           
                        }                      
                    }
                    
                    if(!empty($email_arr)){
                        $this->sendEmailNotification($email_arr,$msg->message,$message->order_id,$msg->sender_id);
                    }
                }
                
                echo json_encode(array('mid'=>$latest_id,'status'=>1,'result'=>$result));
                
                die;
            }
            $this->Flash->error(__('The message could not be saved. Please, try again.'));
        }
        
    }
    
    public function decodeImage(){
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);   
        if($this->view_only == 2){
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
            die;
        }     
        $data = $this->request->getData();
        if($data){
            if ($data['file']['name']) {
                if (!$data['file']['error']) {
                    $name = md5(rand(100, 200));
                    $ext = explode('.', $data['file']['name']);
                    $filename = $name . '.' . $ext[1];
                    
                    $destination = WWW_ROOT . "img/uploads/msg/" . $filename; //change this directory
                    $location = $data["file"]["tmp_name"];
                    move_uploaded_file($location, $destination);
                    
                    echo Router::url('/webroot/img/uploads/msg/'.$filename , true);//change this URL
                }
                else
                {
                  echo  $message = 'Ooops!  Your upload triggered the following error:  '.$_FILES['file']['error'];
                }
            }
        }
        
    }
    
    public function emailBasedOnRole($orderid)
    {
        $currentUser = $this->Auth->user();
        $this->loadModel('Users');
        $this->loadModel('Orders');
        $userrole = $currentUser['user_role_id'];
        $orderdata = $this->Orders->get($orderid);
        if($userrole != 3){
            $userid = $orderdata->created_by;
            $useremail = $this->Users->get($userid);
            return $useremail->email;
        }
        else
        {
            if(!empty($orderdata->engineer_in_charge))
            {
                $useremail = $this->Users->get($orderdata->engineer_in_charge);
                return $useremail->email;
            }
            else
            {
                return 'david.Rosenthal@us.tel.com';
                //return 'wesley.sherow@us.tel.com';
            }
        }
        
    }
    
    public function sendEmailNotification($email_arr,$msg,$orderid,$senderid,$groupId = null)
    {
        
        $site_url = Configure::read('site_url');
        $login_link =  Router::url(['controller' => 'users', 'action' => 'login'], TRUE);      
        // if($this->view_only == 2){
        //     $refer_url = $this->referer('/', true); 
        //     return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
        //     die;
        // }
        //pr($email_arr); pr($msg); pr($orderid); pr($senderid); die;
        
        $this->loadModel('Users');
        $this->loadModel('Orders');
        $this->loadModel('Messages');
        $group = '';
        if($groupId){
            $messages = $this->Messages->find()->where(['order_id' => $orderid,'group_id' => $groupId])->order(['id' => 'desc'])->limit(10)->hydrate(false)->toArray();
            $group = '(Group)';            
        }else{
            $messages = $this->Messages->find()->where(['order_id' => $orderid])->order(['id' => 'desc'])->limit(10)->hydrate(false)->toArray();
        }
        
        $all_messages = [];
        foreach($messages as $k => $message){
            $date = date('y-m-d-h-i-s');
            $middle = strtotime($message['created_on']);             

            $new_date = date('d-M-Y', $middle);
            $time = date('h:ia', $middle);           
            $userdata = $this->Users->find('all')->where(['Users.id' => $message['sender_id']])->first();
            $all_messages[$k]['message'] = $message['message'];
            $all_messages[$k]['senderName'] = $userdata->first_name." ".$userdata->last_name;
            $all_messages[$k]['date'] = $new_date;
            $all_messages[$k]['time'] = $time;
        }
        
        $orderdata = $this->Orders->get($orderid);
        $order_requestid = $orderdata->request_id;
        $userdata = $this->Users->find('all')->where(['Users.id' => $senderid])->first();   
        $userwithmsg = $userdata->first_name." ".$userdata->last_name.":".$msg;
        $filter_subject = 'Global Wafer Service Order Number: ' . $order_requestid . $group .' Messages';
        $template = 'message_tempate';
        
        //$new_array[] = 'tqminternal@gmail.com';
       // $new_array[] = '';
        
        foreach($email_arr as $email_ar){
            $order_link =  Router::url(['controller' => 'orders', 'action' => 'edit','?' => ['email' => $email_ar],$orderid,'chatarea'],TRUE);
            $variables = array('userwithmsg' => $all_messages,'login_link' => $login_link,'order_link' => $order_link, 'site_url' => $site_url);
            $to = $email_ar;        
            $return = $this->Custom->sendEmail($template, $to, $variables, $filter_subject);
            
        }
       
    }
    
   public function latestMessageAppend($msgDetail)
    {
        $LoginUser = $this->Auth->User();
        $sendername = $LoginUser['first_name'].' '.$LoginUser['last_name'];
        $created_on = date("D M d Y H:i:s" , strtotime($msgDetail['created_on']));
        $message = $msgDetail['message'];
        $messagehtml = '<div class="chat-message left">';
        //$messagehtml .=  '<img class="message-avatar" src="img/a1.jpg" alt="" >';
        $messagehtml.='<div class="message">';
        $messagehtml .= '<a class="message-author" href="#">'.$sendername.'</a>
                        <span class="message-date">'.$created_on.'</span></div>';
        $messagehtml .=    '<div class="message-content-right"><span class="message-content">'.$message.'</span>';
        $messagehtml .=    '</div>';
        $messagehtml .='</div>';
        return $messagehtml;
        
        //pr($messagehtml);die;
    }
    
    public function messagelisting($id= null,$gid= null)
    {
        //echo $gid;
        $group_id = 0;
        if($gid && $gid != null){
            $group_id = $gid;
        }
        $userid = $this->Auth->user('id');
        //echo $userid.'and'.$id;die;
        $this->loadModel('Users');
        $conn = ConnectionManager::get('default');
        /*$Messages = $this->Messages->find('all', ['contain' => ['Users'] ])->where(['AND' => ['Messages.receiver_id IN' => array($id,$userid),'Messages.sender_id IN' => array($id,$userid)]])->order(['Messages.id' =>  'asc'])->hydrate(false)->toArray();*/
        $sql_postpone = 'SELECT m.id,m.group_id,m.sender_id,m.receiver_id,m.message,m.is_read,m.status,m.created_on,Concat(sender.first_name," ",sender.last_name) as senderName FROM messages m INNER JOIN users sender ON m.sender_id=sender.id WHERE m.group_id = "'.$group_id.'" AND m.order_id = "'.$id.'"';
          // die; 
      
        //echo ($sql_postpone);
        $stmt = $conn->execute($sql_postpone);
        $Messages = $stmt->fetchAll('assoc');
        
        $endrecord = end($Messages);
        $lastmsgid = $endrecord['id'];
        
        if($this->request->getData()){
            if($this->view_only == 2){ //For Ajax
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url)); 
            }
            $getresponse = $this->request->getData();
            if($getresponse['mid'] != '')
            {
                $msgid = $getresponse['mid'];
                $repeat = $getresponse['repeat'];
                $msgDetail = $this->Messages->find('all')->where(['Messages.id' => $msgid])->first(); 
                $receiverordermsgid = $msgDetail['order_id'];
                $sendermsgid = $msgDetail['sender_id'];
                //echo 'id'.$id;
                //echo 'receivermsgid'.$receivermsgid;
                //echo 'sendermsgid'.$sendermsgid;
                //echo 'userid'.$userid;
                if($repeat == 'repeat' && ($id == $receiverordermsgid))
                {
                    $this->Messages->updateAll(array('is_read' => 1), array('id' => $msgid));
                }elseif($repeat == 'norepeat' && ($sendermsgid != $userid) ){
                    //$this->Messages->updateAll(array('is_read' => 1), array('id' => $msgid));
                    //echo 'receivermsgid'.$receivermsgid;
                //echo 'sendermsgid'.$sendermsgid;
                    $this->Messages->updateAll(array('is_read' => 1), array('group_id' => 0,'order_id' => $receiverordermsgid , 'sender_id' => $sendermsgid ,'is_read'=> 0));
                    
                }
            }
        }
        $this->set(compact('lastmsgid'));
        $this->set('Messages', $Messages);
        $this->viewBuilder()->layout(false);
        $this->autoRender = false;
        $this->render('/Element/Admin/Messages/messsagelisting');
    }
    
    public function messagelisting1($id= null,$gid= null)
    {
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $this->loadModel('MessageReadStatus');
        $group_id = 0;
        if($gid && $gid != null){
            $group_id = $gid;
        }
        $site_url = Configure::read('site_url');
        $userid = $this->Auth->user('id');
        $this->loadModel('Users');
        $conn = ConnectionManager::get('default');
        /*$Messages = $this->Messages->find('all', ['contain' => ['Users'] ])->where(['AND' => ['Messages.receiver_id IN' => array($id,$userid),'Messages.sender_id IN' => array($id,$userid)]])->order(['Messages.id' =>  'asc'])->hydrate(false)->toArray();*/
        $sql_postpone = 'SELECT m.id,m.group_id,m.sender_id,m.receiver_id,m.message,m.is_read,m.status,m.created_on,Concat(sender.first_name," ",sender.last_name) as senderName FROM messages m INNER JOIN users sender ON m.sender_id=sender.id WHERE m.group_id = "'.$group_id.'" AND m.order_id = "'.$id.'"';
          
        $stmt = $conn->execute($sql_postpone);
        $Messages = $stmt->fetchAll('assoc');
        
        if($this->request->getData()){
            $getresponse = $this->request->getData();
            if($getresponse['mid'] != '')
            {
                $msgid = $getresponse['mid'];
                $repeat = $getresponse['repeat'];
                $msgDetail = $this->Messages->find('all')->where(['Messages.id' => $msgid])->first(); 
                $receiverordermsgid = $msgDetail['order_id'];
                $sendermsgid = $msgDetail['sender_id'];
                //echo 'id'.$id;
                //echo 'receivermsgid'.$receivermsgid;
                //echo 'sendermsgid'.$sendermsgid;
                //echo 'userid'.$userid;
                if($repeat == 'repeat' && ($id == $receiverordermsgid))
                {
                    $messageReadStatus = $this->MessageReadStatus->newEntity();
                    $messageId = $this->request->getData('mid');
                    
                    if ($messageId != '') {
                        $data = array();
                        $data['message_id'] = (int) $messageId;
                        $data['read_by'] = (int) $userid;
                        $checkexist = $this->MessageReadStatus->find()->where(['message_id' => $messageId, 'read_by' => $userid])->hydrate(false)->toArray();
                        if (count($checkexist) == 0) {
                            $messageReadStatus = $this->MessageReadStatus->patchEntity($messageReadStatus, $data);
                            $this->MessageReadStatus->save($messageReadStatus);
                        }
                    }
                    //$this->Messages->updateAll(array('is_read' => 1), array('id' => $msgid));
                }elseif($repeat == 'norepeat' && ($sendermsgid != $userid) ){
                    //$this->Messages->updateAll(array('is_read' => 1), array('id' => $msgid));
                    //echo 'receivermsgid'.$receivermsgid;
                //echo 'sendermsgid'.$sendermsgid;
                    $this->Messages->updateAll(array('is_read' => 1), array('group_id' => 0,'order_id' => $receiverordermsgid , 'sender_id' => $sendermsgid ,'is_read'=> 0));
                    
                }
            }
        }
        $html = '';
        //pr($Messages);
        if(!empty($Messages)){
            
            $html .= '<div class="direct-chat-msg doted-border"><div class="usermessages" style="margin-top: -28px">';
            foreach($Messages as $messages){
                $sender_user = $this->Users->find()->where(['id' => $messages['sender_id']])->hydrate(false)->toArray();
                 
               if (isset($sender_user[0]['profile_picture']) && !empty($sender_user[0]['profile_picture'])) {

                    $filename = $siteurl . 'img/uploads/profile/' . $sender_user[0]['profile_picture'];
                    
                    if(file_exists(WWW_ROOT . 'img/uploads/profile/' .$sender_user[0]['profile_picture'])){
                     $Img_html = '<img src="'.$filename.'" width="48">';
                    }
                    else {
                   
                    $Img_html =  '<canvas width="48" height="48" data-jdenticon-value='.$sender_user[0]["first_name"] . ' ' . $sender_user[0]["last_name"].'></canvas>';
                                                                       
                    }
                }
                else
                {
                    $Img_html =  '<canvas width="48" height="48" data-jdenticon-value="'.$sender_user[0]["first_name"] . ' ' . $sender_user[0]["last_name"].'"></canvas>';
                   
                }
                
                $created_on = date("H:i A" , strtotime($messages['created_on']));
                
                if($messages['sender_id'] == $userid){
                    $html .='<div class="user-chat"><span class="client-txt-chat">'.$sender_user[0]["first_name"] . ' ' . $sender_user[0]["last_name"].' </span><div id ="reply" class="direct-chat-text-replies">'.$messages['message'].'<span class="italic-date">'.$created_on.'</span></div></div>';
                }else{
                    $html .='<div class="client-chat"><script src="'.$site_url.'js/jdenticon1.8.0.js"></script>'.$Img_html.'<div class="direct-chat-text"><span class="title-chat">'.$sender_user[0]["first_name"] . ' ' . $sender_user[0]["last_name"].'  </span> <p>'.$messages['message'].'</p><span class="italic-date">'.$created_on.'</span></div></div>';
                }
            
            }
            $html .='</div><div class="direct-chat-info clearfix"><span class="direct-chat-timestamp pull-right"></span>
    </div><div class="direct-chat-info clearfix"></div></div>';
        }
        echo $html;
        die;
        //$this->set(compact('lastmsgid'));
        //$this->set('Messages', $Messages);
        //$this->viewBuilder()->layout(false);
        //$this->autoRender = false;
        //$this->render('/Element/Admin/Messages/messsagelisting');
    }
    
    public function searchGroup()
    {
        $this->loadModel('Orders');
        $this->loadModel('Groups');
        $search = $this->request->getData();
        $userid = $this->Auth->user('id');
        $searchtext = $search['searchtext'];
        $user_orgn = $this->Auth->user('business_unit');
        $userroleid = $this->Auth->user('user_role_id');
        if($userroleid == 3){
            $All_orders = $this->Orders->find('all',['fields' =>['order_id' => 'Orders.id','request_id' => 'Orders.request_id']])->where(['Orders.is_deleted' => 0,'Orders.created_by' => $userid,'request_id like' => '%'.$searchtext.'%'])->order(['Orders.id' => 'desc'])->hydrate(false)->toArray();
            $searchDetailArray = $this->Messages->find('all',['fields' => ['id' => 'MAX(Messages.id)','order_id' => 'Orders.id','request_id' => 'Orders.request_id','group_id'=>'Groups.id','g_name' => 'Groups.name'],'group' => ['Messages.order_id','Messages.group_id'],'order' => ['id' => 'DESC'],'contain' => ['Groups','Orders'=> function($q){ $userid = $this->Auth->user('id'); $search = $this->request->getData(); $searchtext = $search['searchtext'];return $q->where(['Orders.is_deleted' => 0 ,'Orders.created_by' => $userid,'request_id like' => '%'.$searchtext.'%']);}] ])->hydrate(false)->toArray();
            //pr($Orders);
            $order_exist = array();
            if(!empty($searchDetailArray)){              
                foreach($searchDetailArray as $k => $Order){
                    $group_id = $Order['group_id'];
                    if(!empty($group_id)){
                        $group_infos = $this->Groups->find('all')->select(['group_members' => 'Groups.Members'])->where(['Groups.id' => $group_id])->hydrate(false)->toArray();
                        foreach($group_infos as $group_info){
                            $group_members = json_decode($group_info['group_members']);
                            if(!in_array($userid,$group_members)){
                                unset($searchDetailArray[$k]);
                            }
                        }
                    }else{
                        $order_exist[$Order['order_id']] = $Order['order_id'];
                    }
                    
                } 
            }
            
            if(!empty($All_orders)){
                $i = 0;
                foreach($All_orders as $All_order){                        
                    if(!in_array($All_order['order_id'], $order_exist)){
                        array_push($searchDetailArray,$All_order);
                        $i++;
                    }
                }
            }
            //pr($searchDetailArray);
            //$searchDetailArray = $this->Orders->find('all',['contain' => ['Users'] ])->where(['Orders.is_deleted' => 0 ,'Orders.created_by' => $userid, 'request_id like' => '%'.$searchtext.'%'])->order(['Orders.id' => 'desc'])->hydrate(false)->toArray();
            $searchOrderIds = $this->Orders->find('list',['contain' => ['Users'] ])->where(['Orders.is_deleted' => 0,'Orders.created_by' => $userid,'request_id like' => '%'.$searchtext.'%'])->order(['Orders.id' => 'desc'])->hydrate(false)->toArray();
            if(!empty($searchOrderIds)){
                //$querys = $this->Messages->find()->select(['Order_id' => 'DISTINCT Messages.order_id'])->contain(['Orders'])->where(['Messages.group_id' => 0,'Orders.id IN' => $searchOrderIds,'Orders.is_deleted' => 0,'Orders.created_by' => $userid])->order(['Messages.id' => 'desc'])->hydrate(false)->toArray();        
            }
        }else{
            
            $All_orders = $this->Orders->find('all',['fields' =>['order_id' => 'Orders.id','request_id' => 'Orders.request_id']])->where(['Orders.is_deleted' => 0,'or'=> ['Orders.created_by' => $userid,'Orders.engineer_in_charge' => $userid],'request_id like' => '%'.$searchtext.'%'])->order(['Orders.id' => 'desc'])->hydrate(false)->toArray();
            $searchDetailArray = $this->Messages->find('all',['fields' => ['id' => 'MAX(Messages.id)','order_id' => 'Orders.id','request_id' => 'Orders.request_id','group_id'=>'Groups.id','g_name' => 'Groups.name'],'group' => ['Messages.order_id','Messages.group_id'],'order' => ['id' => 'DESC'],'contain' => ['Groups','Orders'=> function($q){ $userid = $this->Auth->user('id'); $search = $this->request->getData(); $searchtext = $search['searchtext'];return $q->where(['Orders.is_deleted' => 0 ,'or'=> ['Orders.created_by' => $userid,'Orders.engineer_in_charge' => $userid],'request_id like' => '%'.$searchtext.'%']);}] ])->hydrate(false)->toArray();
            //pr($Orders);
            $order_exist = array();
            if(!empty($searchDetailArray)){              
                foreach($searchDetailArray as $k => $Order){
                    $group_id = $Order['group_id'];
                    if(!empty($group_id)){
                        $group_infos = $this->Groups->find('all')->select(['group_members' => 'Groups.Members'])->where(['Groups.id' => $group_id])->hydrate(false)->toArray();
                        foreach($group_infos as $group_info){
                            $group_members = json_decode($group_info['group_members']);
                            if(!in_array($userid,$group_members)){
                                unset($searchDetailArray[$k]);
                            }
                        }
                    }else{
                        $order_exist[$Order['order_id']] = $Order['order_id'];
                    }
                    
                } 
            }
            
            if(!empty($All_orders)){
                $i = 0;
                foreach($All_orders as $All_order){                        
                    if(!in_array($All_order['order_id'], $order_exist)){
                        array_push($searchDetailArray,$All_order);
                        $i++;
                    }
                }
            }
            
            //$searchDetailArray = $this->Orders->find('all',['contain' => ['Users'] ])->where(['Orders.is_deleted' => 0,'or' => ['Orders.created_by' => $userid,'Orders.engineer_in_charge' => $userid],'request_id like' => '%'.$searchtext.'%'])->order(['Orders.id' => 'desc'])->hydrate(false)->toArray();       
            $searchOrderIds = $this->Orders->find('list',['contain' => ['Users'] ])->where(['Orders.is_deleted' => 0,'or' => ['Orders.created_by' => $userid,'Orders.engineer_in_charge' => $userid],'request_id like' => '%'.$searchtext.'%'])->order(['Orders.id' => 'desc'])->hydrate(false)->toArray();
            if(!empty($searchOrderIds)){
               // $querys = $this->Messages->find()->select(['Order_id' => 'DISTINCT Messages.order_id'])->contain(['Orders'])->where(['Messages.group_id' => 0,'Orders.id IN' => $searchOrderIds,'Orders.is_deleted' => 0,'or' => ['Orders.created_by' => $userid,'Orders.engineer_in_charge' => $userid]])->order(['Messages.id' => 'desc'])->hydrate(false)->toArray();        
            }
        }
        //pr($searchDetailArray);
//        pr($querys);
        //echo count($searchDetailArray);
        //$searchDetailArray = $this->Orders->find('all',['contain' => ['Users'] ])->where(['Orders.is_deleted' => 0,'Users.business_unit' => $user_orgn, 'request_id like' => '%'.$searchtext.'%'])->order(['Orders.id' => 'desc'])->hydrate(false)->toArray();
        //$searchDetailArray = $this->Orders->find('all')->where(['created_by' => $userid ,'is_deleted' => 0, 'request_id like' => '%'.$searchtext.'%'])->order(['Orders.id' =>  'desc'])->hydrate(false)->toArray();
        //pr($toporder_detailss);
        
       
//        $all_orders = array();
//        if(!empty($searchDetailArray)){
//            foreach($searchDetailArray as $Orderss){            
//                $all_orders[$Orderss['id']] = $Orderss;
//            }
//        }
//
//
//        $mess_order_id = array();
//        if(!empty($querys)){
//            foreach($querys as $k=>$query){            
//                $mess_order_id[$query['Order_id']] = $query['Order_id'];
//            }
//            $searchDetailArray = array_replace($mess_order_id, $all_orders);            
//        }
        //echo count($searchDetailArray);
        //pr($searchDetailArray);
        $searchuserhtml = '';
        //pr($searchDetail);die;
        foreach($searchDetailArray as $Detail){
          //pr($Detail);
          if(isset($Detail['group_id']) && !empty($Detail['group_id'])){
              $ordername = $Detail['g_name'].' @ '. $Detail['request_id'];
              $group_id = $Detail['group_id'];
          }else{
              $group_id = '';
              $ordername = $Detail['request_id'];
          }
          $orderId = $Detail['order_id'];
          $searchuserhtml .=  '<div class="chat-user chatstatus">';
          //$searchuserhtml .= '<span class="chat-user-img"> <img class="chat-avatar" src="img/a1.jpg" alt="" ><span class="badge badge-primary user-online"></span> </span>';
									
          $searchuserhtml .= '<div class="chat-user-name">
                 <a href="javascript:void(0);" class = "chatlist" data-name="'.$ordername.'" group-attr="'.$group_id.'" data-attr='.$orderId.'>'.$ordername.'</a>
             </div>'; 
             
          $searchuserhtml .= '</div>';
        }
        echo $searchuserhtml;die;
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add() {
        $message = $this->Messages->newEntity();
        if ($this->request->is('post')) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
                die;
            }
            $message = $this->Messages->patchEntity($message, $this->request->getData());
            if ($this->Messages->save($message)) {
                $this->Flash->success(__('The message has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The message could not be saved. Please, try again.'));
        }
        $senders = $receivers = $this->Messages->Users->find('list', ['limit' => 200]);
        $this->set(compact('message', 'senders', 'receivers'));
        $this->set('_serialize', ['message']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Message id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null) {
        $message = $this->Messages->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
                die;
            }
            $message = $this->Messages->patchEntity($message, $this->request->getData());
            if ($this->Messages->save($message)) {
                $this->Flash->success(__('The message has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The message could not be saved. Please, try again.'));
        }
        $senders = $receivers = $this->Messages->Users->find('list', ['limit' => 200]);
        $this->set(compact('message', 'senders', 'receivers'));
        $this->set('_serialize', ['message']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Message id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null) {
        $this->request->allowMethod(['post', 'delete']);
        if($this->view_only == 2){
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
            die;
        }
        $message = $this->Messages->get($id);
        if ($this->Messages->delete($message)) {
            $this->Flash->success(__('The message has been deleted.'));
        } else {
            $this->Flash->error(__('The message could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

}
