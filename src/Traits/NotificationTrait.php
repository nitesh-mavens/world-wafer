<?php
    namespace App\Traits;
    
    use Cake\Log\Log;
    use Cake\Mailer\Email;
    use Cake\Utility\Text;
    use Cake\Routing\Router;
    use Cake\ORM\TableRegistry;
    use Cake\Filesystem\Folder;
    use Cake\Core\Exception\Exception; 
    use Cake\Core\Configure;
    
    trait NotificationTrait {
        function set_notification($param){
            /* 
                $param = array(
                'plugin_name' => 'production', //options tel,production,sample_wafer
                'module_name' => 'value_specified_for_a _module_without_space', //varchar 100 like orders
                'record_id' => 'primary_key', //PK of the module table
                'notification_text' => 'varchar_255',
                'notification_link_text' => 'varchar_50', //like => view order, pass empty string if not required
                'notification_link_url' => 'varchar_255', //link where user will be redirected (format /prefix/controller/method/param1/param2) , pass empty string if not required
                'user_role_id' => 'integer', // role id if want to send all user of that particular role, pass 0 if want to send specific users
                'users' => array(), //array of user ids if want to send to specific users, pass empty array if user_role_id >0 (this field will be ignored if value of user_role_id column is greater than 0)
                );
                //all array indexs are required
            */
            $return_data = 'Invalid param array';
            
            if(
            isset($param['plugin_name']) &&
            isset($param['module_name']) &&
            isset($param['record_id']) &&
            isset($param['notification_text']) &&
            isset($param['notification_link_text']) &&
            isset($param['notification_link_url']) &&
            isset($param['user_role_id']) &&
            isset($param['users']) &&
            trim($param['plugin_name']) !='' &&
            trim($param['module_name']) !='' &&
            trim($param['record_id']) !='' && 
            trim($param['notification_text']) !='' 
            ){
                $return_data = 'Unable to add notification';
                $this->loadModel('PrNotifications');
                $this->loadModel('PrNotificationStatus');
                $current_user = $this->request->session()->read('Auth.User');
                $current_user_id = $current_user['id'];
                $current_date = date('Y-m-d H:i:s');
                $data['plugin_name'] = trim((string)$param['plugin_name']);
                $data['module_name'] = trim((string)$param['module_name']);
                $data['record_id'] = (int)$param['record_id'];
                $data['notification_text'] = trim((string)$param['notification_text']);
                $data['notification_link_text'] = trim((string)$param['notification_link_text']);
                $data['notification_link_url'] = trim((string)$param['notification_link_url']);
                $user_role_id = (int)$param['user_role_id']>0?(int)$param['user_role_id']:null;
                $data['status'] = 'active';
                $data['created_by'] = $current_user_id; 
                $data['created_at'] = $current_date; 
                if(!is_null($user_role_id )){
                    $data['user_role_id'] = $user_role_id;
                    $entity = $this->PrNotifications->newEntity();
                    $patched_entity = $this->PrNotifications->patchEntity($entity,$data);
                    $save = $this->PrNotifications->save($patched_entity);
                    
                    $return_data = 'Notification saved';
                    }else{
                    $user_ids = $param['users'];
                    if(is_array($user_ids) && !empty($user_ids)){                     
                        $entity = $this->PrNotifications->newEntity();
                        $patched_entity = $this->PrNotifications->patchEntity($entity,$data);
                        if($r = $this->PrNotifications->save($patched_entity)){
                            foreach($user_ids as $k=>$v){
                                $user_data['pr_notification_id'] = $r->id;
                                $user_data['user_id'] = $v;
                                $user_data['is_read'] = 0;
                                $user_data['created_by'] = $current_user_id;
                                $user_data['created_at'] = $current_date; 
                                $entity1 = $this->PrNotificationStatus->newEntity();
                                $patched_entity1 = $this->PrNotificationStatus->patchEntity($entity1,$user_data);
                                $this->PrNotificationStatus->save($patched_entity1);
                            }
                            $return_data = 'Notification saved';
                        }
                    }
                }
            } 
            
            return $return_data;
            
        }
        public function notificationCount($plugin_name = null) //data
        { 
            
            $userlogin = $this->request->session()->read('Auth.User');
            $userid = $userlogin['id'];
            
            $userroleid = $this->request->session()->read('user_main_role_id');
            $userEmail = $userlogin['email'];
            $approval_email_billback = Configure::read('email.approval_email_billback');
            $notification = TableRegistry::get('PrNotifications');
            $notification_read = TableRegistry::get('PrNotificationStatus');
            $notification_read = $notification_read->find()->select(['pr_notification_id'])->where(['user_id ' => $userid]);
            //  pr($notification_read); die;
            $options = array();
            $options['PrNotificationStatus.user_id'] = $userid;
            $options['PrNotifications.user_role_id'] = 0;
            $options['PrNotifications.plugin_name'] = $plugin_name;
            $options['PrNotificationStatus.is_read'] = 0;
            $optionsstatus = array();
            $optionsstatus['PrNotifications.plugin_name'] = $plugin_name;
            $optionsstatus['PrNotifications.created_by'] = $userid;
            $optionsstatus['PrNotifications.user_role_id'] = $userroleid;
            $optionsstatus['PrNotifications.id NOT IN'] = $notification_read;
            $notifications = $notification->find('all',['limit' => 10])->join([
            'PrNotificationStatus' => [
            'table' => 'pr_notification_status',
            'type' => 'LEFT',
            'conditions' => 'PrNotificationStatus.pr_notification_id = PrNotifications.id'
            ]
            ])->where(array('AND' => $options))->orwhere(array('AND' => $optionsstatus))->order(['PrNotifications.id' =>  'desc'])->hydrate(false)->toArray();
            //debug($notifications);
            return $notifications;
        }
        
        
        
        public function notificationsTotalCountPlugins($plugin_name = null) { //counting
            
            $this->autoRender = false;
            $this->viewBuilder()->layout(false);
            $site_url = Configure::read('site_url');
            $user = $this->request->session()->read('Auth.User');
            $userlogin = $this->request->session()->read('Auth.User');
            $userid = $userlogin['id'];
            $userroleid = $this->request->session()->read('user_main_role_id');
            $userEmail = $userlogin['email'];
            $approval_email_billback = Configure::read('email.approval_email_billback');
            $notification = TableRegistry::get('PrNotifications');
            $notification_read = TableRegistry::get('PrNotificationStatus');
            $notification_read = $notification_read->find()->select(['pr_notification_id'])->where(['user_id ' => $userid]);
            //  pr($notification_read); die;
            $options = array();
            $options['PrNotificationStatus.user_id'] = $userid;
            $options['PrNotifications.user_role_id'] = 0;
            $options['PrNotificationStatus.is_read'] = 0;
            $options['PrNotifications.plugin_name'] = $plugin_name;
            $optionsstatus = array();
            $optionsstatus['PrNotifications.created_by'] = $userid;
            $optionsstatus['PrNotifications.user_role_id'] = $userroleid;
            $optionsstatus['PrNotifications.plugin_name'] = $plugin_name;
            $optionsstatus['PrNotifications.id NOT IN'] = $notification_read;
            $notifications = $notification->find('all',['limit' => 10])->join([
            'PrNotificationStatus' => [
            'table' => 'pr_notification_status',
            'type' => 'LEFT',
            'conditions' => 'PrNotificationStatus.pr_notification_id = PrNotifications.id'
            ]
            ])->where(array('AND' => $options))->orwhere(array('AND' => $optionsstatus))->order(['PrNotifications.id' =>  'desc'])->hydrate(false)->toArray();
            if (count($notifications) > 0) {
                echo count($notifications);
                } else {
                echo "";
            }
            die;
        }
        public function notificationsCountPlugins($plugin_name = null) { //html
            $this->autoRender = false;
            $this->viewBuilder()->layout(false);
            $site_url = Configure::read('site_url');
            $approval_email_billback = Configure::read('email.approval_email_billback');
            $user = $this->request->session()->read('Auth.User');
            $userlogin = $this->request->session()->read('Auth.User');
            $userid = $userlogin['id'];
            $userroleid = $this->request->session()->read('user_main_role_id');
            $userEmail = $userlogin['email'];
            $approval_email_billback = Configure::read('email.approval_email_billback');
            $notification = TableRegistry::get('PrNotifications');
            $notification_read = TableRegistry::get('PrNotificationStatus');
            $notification_read = $notification_read->find()->select(['pr_notification_id'])->where(['user_id ' => $userid]);
            //  pr($notification_read); die;
            $options = array();
            $options['PrNotificationStatus.user_id'] = $userid;
            $options['PrNotifications.user_role_id'] = 0;
            $options['PrNotificationStatus.is_read'] = 0;
            $options['PrNotifications.plugin_name'] = $plugin_name;
            $optionsstatus = array();
            $optionsstatus['PrNotifications.created_by'] = $userid;
            $optionsstatus['PrNotifications.user_role_id'] = $userroleid;
            $optionsstatus['PrNotifications.id NOT IN'] = $notification_read;
            $optionsstatus['PrNotifications.plugin_name'] = $plugin_name;
            $notifications = $notification->find('all',['limit' => 10])->join([
            'PrNotificationStatus' => [
            'table' => 'pr_notification_status',
            'type' => 'LEFT',
            'conditions' => 'PrNotificationStatus.pr_notification_id = PrNotifications.id'
            ]
            ])->where(array('AND' => $options))->orwhere(array('AND' => $optionsstatus))->order(['PrNotifications.id' =>  'desc'])->hydrate(false)->toArray();
            
            $html = "";
            if (!empty($notifications)) {
                foreach ($notifications as $notification) {
                    
                    $html .= '<li><div class="dropdown-messages-box"><div class="media-body">
                    <small class="pull-right lotrequest_notification" data-link="' . $notification['notification_link_url'] . '" data-notify="' . $notification['id'] .
                    '" data-user="' . $user['id'] . '"><a href="' . $site_url .  $notification['notification_link_url'] . '">'. $notification['notification_link_text'].'</a></small>
                    </strong>  ' . $notification['notification_text'] . '.<br>
                    <small class="text-muted">' . $notification['created_at'] . '</small></div></div></li><li class="divider"></li>';
                    
                }
            }
           
            echo $html;
            die;
        }
        public function notifications() {
            $this->autoRender = false;
            $this->viewBuilder()->layout(false);
            $this->loadModel('PrNotificationStatus');
            $notifications_read = $this->PrNotificationStatus->newEntity();
            if ($this->request->is('post')) {
                $data = array();
                $nid = $this->request->getData('notification_id');
                $read_by = $this->request->getData('read_by');
                //var_dump($this->request->getData()); die;
                $data['pr_notification_id'] = (int) $nid;
                $data['user_id'] = (int) $read_by;
                $data['created_by'] = (int) $read_by;
                $data['is_read'] = 1;
                $data['created_at'] = date('Y-m-d H:i:s');
                $data['read_at'] = date('Y-m-d H:i:s');
                $checkexist = $this->PrNotificationStatus->find()->where(['pr_notification_id' => $data['pr_notification_id'], 'user_id' => $read_by])->first();
                //print_R($checkexist->id);
                if (empty($checkexist)){
                    $notifications_reads = $this->PrNotificationStatus->patchEntity($notifications_read, $data);
                    $this->PrNotificationStatus->save($notifications_reads);
                    }else{
                    $PrNotificationStatus = $this->PrNotificationStatus->get($checkexist->id);
                    $PrNotificationStatus->is_read = 1;
                    $PrNotificationStatus->read_at = date('Y-m-d H:i:s');
                    $this->PrNotificationStatus->save($PrNotificationStatus);
                }
                //$this->Flash->error(__('The notifications could not be readed. Please, try again.'));
            }
        }
        public function notificationReadCount($plugin_name = null) //data
        { 
            
            $userlogin = $this->request->session()->read('Auth.User');
            $userid = $userlogin['id'];
            
            $userroleid = $this->request->session()->read('user_main_role_id');
            $userEmail = $userlogin['email'];
            $approval_email_billback = Configure::read('email.approval_email_billback');
            $notification = TableRegistry::get('PrNotifications');
            $notification_read = TableRegistry::get('PrNotificationStatus');
            $notification_read = $notification_read->find()->select(['pr_notification_id'])->where(['user_id ' => $userid]);
            //  pr($notification_read); die;
            $options = array();
            $options['PrNotificationStatus.user_id'] = $userid;
            $options['PrNotifications.user_role_id'] = 0;
            $options['PrNotifications.plugin_name'] = $plugin_name;
            //$options['PrNotificationStatus.is_read'] = 0;
            $optionsstatus = array();
            $optionsstatus['PrNotifications.plugin_name'] = $plugin_name;
            $optionsstatus['PrNotifications.created_by'] = $userid;
            $optionsstatus['PrNotifications.user_role_id'] = $userroleid;
            //  $optionsstatus['PrNotifications.id NOT IN'] = $notification_read;
            $notifications = $notification->find('all',['limit' => 10])->join([
            'PrNotificationStatus' => [
            'table' => 'pr_notification_status',
            'type' => 'LEFT',
            'conditions' => 'PrNotificationStatus.pr_notification_id = PrNotifications.id'
            ]
            ])->where(array('AND' => $options))->orwhere(array('AND' => $optionsstatus))->order(['PrNotifications.id' =>  'desc'])->hydrate(false)->toArray();
            //debug($notifications);
            return $notifications;
        }
        
    }    