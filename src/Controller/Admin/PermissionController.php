<?php
namespace App\Controller\Admin;

use App\Controller\AppController;
use Cake\Core\Configure;
use App\View\Helper\CustomHelper;
use Cake\Event\Event;
/**
 * Permission Controller
 *
 *
 * @method \App\Model\Entity\Permissions[] paginate($object = null, array $settings = [])
 */
class PermissionController extends AppController
{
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
        parent::beforeFilter($event);
        //$this->authorizeCheck(); // move to common traits
        if(!$this->request->is('ajax')){
            $this->authCheckManual('manage_permission_access');     
        }        
    }
    /**
     * Index method
     *
     * @return \Cake\Http\Response|void
     */
    public function index(){
        $user = $this->request->session()->read('Auth.User');
        /** Check Permission */
        /* // move to common traits
        if(!in_array($user['user_role_id'], Configure::read('manage_permission_access'))):
            $this->Flash->error(__('Permission Denied'));
            // Redirect to Dashboard 
           //return $this->redirect(['controller'=>'Dashboard', 'action' => 'index']);
           $this->redirect(['controller'=>'NewsAnnouncements','action' => 'index']);
        endif;*/


        /** Change permission */
        if($this->request->is(['POST', 'PUT'])){
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
                die;
            }
            $oldArray = array();
            $newArray = array();
            foreach(PERMISSION_ARRAY as $key=>$value):
                $oldArray[$value] = array();
                foreach(ROLE_ARRAY as $rkey=>$rvalue):
                    $oldArray[$value] = Configure::read($key);
                endforeach;                    
            endforeach;

            $filePath = ROOT."/config/permission.php";
            /** Delete Old File */
            unlink($filePath);

            /** Delay execution */
            sleep(10);
            /** Wake After 10 Sec */

            /** Open File */
            $handle = fopen($filePath, "w");

            $fileData = "<?php
            use Cake\Core\Configure;
            Configure::write(array(";

            $postArray = $this->request->getData();

            foreach(PERMISSION_ARRAY as $key=>$value){
                $newArray[$value] = array();
                if(isset($postArray[$key]) && !empty($postArray[$key])){
                    $newArray[$value] = array_values($postArray[$key]);
                    $fileData .= "
                    '".$key."' => array('".implode("', '", $postArray[$key])."'),";
                } else {
                    $fileData .= "
                    '".$key."' => array(),";
                }
            }

            $fileData .= "
            ));";

            /** Write Data File */
            fwrite($handle,$fileData);
            /** Close File */
            fclose($handle);


            /** Save History */
            $userid = $user['id'];

            $this->loadModel('PermissionHistory');
            $historyEntity = $this->PermissionHistory->newEntity();
            $historyArray = array();
            $historyArray['created_by'] = $userid;
            $historyArray['old_data'] = json_encode($oldArray);
            $historyArray['new_data'] = json_encode($newArray);
            $historyEntity = $this->PermissionHistory->patchEntity($historyEntity,$historyArray);
            $this->PermissionHistory->save($historyEntity);

            /** Save History */

            $this->Flash->success(__('Permission Changed Successfully.'));
            /** Redirect to Dashboard */
            return $this->redirect(['controller'=>'Permission', 'action' => 'index']);
        }

        $this->loadModel('PermissionHistory');
        $history = $this->PermissionHistory->find()->select(['id'])->order(['created'=>'DESC'])->first();
        $this->set(compact('history'));

    }

    function history($historyid){
        $this->loadModel('PermissionHistory');
        $history = $this->PermissionHistory->find('all')->order(['created'=>'DESC'])->hydrate(false)->toArray();
        
        $historyData = $this->PermissionHistory->get($historyid);

        $newData = json_decode($historyData->new_data, true);
        $oldData = json_decode($historyData->old_data, true);

        $compareResult = array();
        foreach ($oldData as $key => &$value) {
            if($newData[$key]){
                $diff = $this->identical_values($oldData[$key], $newData[$key]);
                if($diff == false){

                    $compareResult[] = $key;
                }
            } else {
                $compareResult[] = $key;
            }
        }

        $this->loadModel('Users');
        $allUsers = $this->Users->find('list', ['keyField' => 'id','valueField'=> function($row) { return $row['first_name'] . ' ' . $row['last_name'];}])->hydrate(false)->toArray();

        $this->set(compact('history', 'newData', 'oldData', 'compareResult', 'allUsers', 'historyid'));
    }


/**history based on permission actions */
public function historyNew($role_id = null,$historyid = null){
        
    if(empty($role_id)){
        return $this->redirect(['controller' => 'Permission', 'action' => 'index']);
    }
    $this->loadModel('Permissions');
    
    $this->loadModel('PermissionHistoryNew');
    $permission_history_list = $this->PermissionHistoryNew->find()->select(['Id'=>'id','Created'=>'created','Modified'=>'modified','Created_by' => 'created_by'])->where(['role_id' => $role_id])->group('identify_token')->order(['id' => 'DESC'])->hydrate(false)->toArray();
   
    if($historyid){
        $token = $this->PermissionHistoryNew->find()->select(['identify_token'])->where(['id' => $historyid])->hydrate(false)->toArray();
        $token_value= $token[0]['identify_token'];
       $data = $this->PermissionHistoryNew->find()->where(['identify_token' => $token_value])->hydrate(false)->toArray();
       $permission_data = $this->Permissions->find('all')->where(['role_id' => $role_id,'only_view' => 0])->hydrate(false)->toArray();
       $permission_view_data = $this->Permissions->find('all')->where(['role_id' => $role_id,'only_view' => 1])->hydrate(false)->toArray();
    
       if (!empty($data))
       {
            foreach ($permission_data as &$pdata) {
            $id = $pdata['id'];
            foreach ($data as $value) {
                if($value['permission_id'] == $id)
                   {
                    $pdata['permission_action'] = $value['permission_action'];
                   }
               }
            }
            foreach ($permission_view_data as &$pviewdata) {
                $id = $pviewdata['id'];
                foreach ($data as $value) {
                    if($value['permission_id'] == $id)
                       {
                        $pviewdata['permission_action'] = $value['permission_action'];
                       }
                   }
                }
        }
    }
    $this->loadModel('Users');
    $allUsers = $this->Users->find('list', ['keyField' => 'id','valueField'=> function($row) { return $row['first_name'] . ' ' . $row['last_name'];}])->hydrate(false)->toArray();
    $this->set(compact('permission_data','allUsers','permission_history_list','role_id','historyid','data','permission_view_history_list','permission_view_data'));
}
    function identical_values( $arrayA , $arrayB ) {
        if(empty($arrayA)){
            return false;
        }
        if(empty($arrayB)){
            return false;
        }
        sort( $arrayA );
        sort( $arrayB );

        return $arrayA == $arrayB;
    } 
    function roles()
    {
        $this->loadModel('Roles');
        $role = $this->Roles->find('all')->hydrate(false)->toArray();
        //print_r($role);
        $this->set(compact('role'));
    }
function indexActions($id = null)
{
    $user = $this->request->session()->read('Auth.User');
    $userid = $user['id'];
    /** Check Permission */
    /* // move to common traits
    if(!in_array($user['user_role_id'], Configure::read('manage_permission_access'))):
        $this->Flash->error(__('Permission Denied'));
        //Redirect to Dashboard
        //return $this->redirect(['controller'=>'Dashboard', 'action' => 'index']);
        $this->redirect(['controller'=>'NewsAnnouncements','action' => 'index']);
    endif; */
   
   $this->loadModel('Permissions');
   $permission_data = $this->Permissions->find('all')->where(['role_id' => $id,'only_view' => 0])->hydrate(false)->toArray();
   $permission_data_view = $this->Permissions->find('all')->where(['role_id' => $id,'only_view' => 1])->hydrate(false)->toArray();
            if($this->request->is(['POST', 'PUT'])){
                if($this->view_only == 2){
                    $refer_url = $this->referer('/', true); 
                    return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
                    die;
                }
                $postArray = $this->request->getData();
                if(isset($postArray) && !empty($postArray)){
                   
                    $rememberString = $this->Custom->generateRandomString(20);
                    foreach($permission_data as $data):
                     $pid = $data['id'];
                     $permission = $this->Permissions->get($pid, [
                    'contain' => []
                    ]);
                $permission = $this->Permissions->patchEntity($permission, $this->request->getData());
                   if(!empty($postArray[$data['access_name']])) {
                        $value = $postArray[$data['access_name']];
                   }
                    if($value) {
                        $actions = implode(',' ,$value);
                        $existing_action = $permission->permission_action; 
                        if( $existing_action != $actions ){
                            $permission->identify_token = $rememberString;
                            $permission->permission_action = $actions;
                            $permission->created_by = $userid;
                            $this->Permissions->save($permission);
                        }
                 }
                    endforeach;
                    foreach($permission_data_view as $data_view):
                        $pid = $data_view['id'];
                        $permissions = $this->Permissions->get($pid, [
                       'contain' => []
                       ]);
                   $permissions = $this->Permissions->patchEntity($permissions, $this->request->getData());
                      if(!empty($postArray[$data_view['access_name']])) {
                           $value = $postArray[$data_view['access_name']];
                     }
                      
                      if($value) {
                        $actions = implode(',' ,$value);
                        $existing_action = $permissions->permission_action; 
                        if( $existing_action != $actions ) {
                            $permissions->identify_token = $rememberString;
                            $permissions->permission_action = $actions;
                            $permissions->created_by = $userid;
                            $this->Permissions->save($permissions);
                       }
                   }
                       endforeach;
                       $this->redirect($this->referer());
        }
        }
        $this->loadModel('PermissionHistoryNew');
        $history_data = $this->PermissionHistoryNew->find()->select(['Id'=>'id','Created'=>'created','Modified'=>'modified','Created_by' => 'created_by'])->where(['role_id' => $id])->group('identify_token')->order(['id' => 'DESC'])->hydrate(false)->first();
        $this->set(compact('permission_data','history_data','id','permission_data_view'));
}

        function userPermission()
        {
            $user = $this->request->session()->read('Auth.User');
            $userid = $user['id'];
            $this->loadModel('Users');
            $this->loadModel('ChangePermission');
            $this->loadModel('Roleusers');
          /*  if($this->request->is(['POST', 'PUT'])){
                
            
            } */
        
            $data = $this->ChangePermission->find()->hydrate(false)->toArray();
        // print_r($data); die();
        $users = $this->Roleusers->find('list', ['keyField' => 'user_id', 'valueField' => function($row) {
            return $row['user']['first_name'] . ' ' . $row['user']['last_name'];
        }])->where(['Users.status' => 0, 'role_id !=' => 5])->contain(['Users'])->order(['Users.first_name' => 'asc'])->hydrate(false)->toArray(); 
            
            $this->set(compact('users'));

        }

        function getPermission($id)
        {
            $this->loadModel('ChangePermission');
            $data = $this->ChangePermission->find()->where(['user_id' => $id])->hydrate(false)->first();
            $html = "";
            $i = 1;
            $j = 1;
        /*   $html = " <thead>
            <tr><th>All Permissions</th><th><input type='checkbox' value='' class = 'selectall'/>
            </th> </tr>
            </thead>
            <tbody>";*/
            if(empty($data))
            {
                $html .= '<div class="wrapper center-block">
                    <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">';
                    foreach(USER_PERMISSION_ARRAY as $dkey => $dvalue)
                    {
                        $html .= '<div class="panel panel-default"> ';
                        $count = is_array($dvalue) ? count($dvalue) : 1;
                            // print_r($count); die();
                            if($count == 1)
                            {
                                $html .= '<div class="panel-heading" role="tab" id="heading'.$j.'">
                                <h4 class="panel-title"><a>'. $dkey .'</a></h4> <input type="hidden" name="'.$dvalue.'" value="0">';
                                $html .= '<div class="input checkbox permisssion_chk"><label class="custom-check">  <input type="checkbox" value = "1"  class = "access" name="'.$dvalue. '"><span></span>Allow access as super admin </label></div>
                                </div>';
                            }
                            else 
                            {
                            $html .= '<div class="panel-heading" role="tab" id="heading'.$j.'">
                            <h4 class="panel-title nested">
                            <a class ="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapse'.$j.'" aria-expanded="false" aria-controls="collapse'.$j.'">'. $dkey . ' </a></h4>
                            </div>
                            <div id="collapse'.$j.'" class="panel-collapse collapse " role="tabpanel" aria-labelledby="heading'.$j.'">';
                            $html .= '<div class="panel-body">';
                            foreach($dvalue as $key=>$value) 
                            { 

                                $html .= '<div class="panel panel-default"> ';
                                $html .= '<div class="panel-heading" role="tab" id="heading">
                                <h4 class="panel-title">
                                <a>'. $value .'</a></h4>';
                                $html .= '<input type="hidden" name="'.$key.'" value="0">';
                                $html .= '<div class="input checkbox permisssion_chk"><label class="custom-check">  <input type="checkbox" value = "1"  class = "access" name="'.$key. '"><span></span>Allow access as super admin </label></div>
                                </div>';
                                $html .= '</div>';
                            }
                            $html .= '</div>
                            </div>';
                        }  
                        $html .= '
                        </div>
                        ';
                        $j++;
                    }
                        $html .= '</div>
                        </div> ';
            }
            else 
            {
                    $html .= '<div class="wrapper center-block">
                    <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">';
                    foreach(USER_PERMISSION_ARRAY as $dkey => $dvalue)
                    {
                        $html .= '<div class="panel panel-default"> ';
                        $count = count($dvalue);
                        if($count == 1)
                        {
                            $html .= '<div class="panel-heading" role="tab" id="heading'.$j.'">
                                <h4 class="panel-title"><a>'. $dkey .'</a></h4>';
                             if($data[$dvalue] == "1")
                             {
                                 $html .= '<input type="hidden" name="'.$dvalue.'" value="0">';
                                 $html .= '<div class="input checkbox permisssion_chk"><label class="custom-check"> <input type="checkbox" value ="1"  id = "'.$dvalue.'" class = "access" checked ="checked" name="'.$dvalue.'"/><span></span>Allow access as super admin </label></div>';
                             }
                             else {
                                 $html .= '<input type="hidden" name="'.$dvalue.'" value="0">';
                                 $html .= '<div class="input checkbox permisssion_chk"><label class="custom-check"><input type="checkbox" value ="1"  class = "access" id = "'.$dvalue.'" name="'.$dvalue.'"/><span></span>Allow access as super admin </label></div>';
                             } 
                            $html .= '</div>'; 
                        }
                        else
                        { 
                        $html .= '<div class="panel-heading" role="tab" id="heading'.$j.'">
                        <h4 class="panel-title nested">
                        <a class ="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapse'.$j.'" aria-expanded="false" aria-controls="collapse'.$j.'">'. $dkey . ' </a></h4>
                        </div>
                        <div id="collapse'.$j.'" class="panel-collapse collapse " role="tabpanel" aria-labelledby="heading'.$j.'">
                        <div class="panel-body">';
                       
                        foreach($dvalue as $key=>$value) 
                        { 
                            $html .= '<div class="panel panel-default"> ';
                            $html .= '<div class="panel-heading" role="tab" id="heading"><h4 class="panel-title">
                            <a>'. $value .'</a></h4>';
                                if($data[$key] == "1")
                                {
                                    $html .= '<input type="hidden" name="'.$key.'" value="0">';
                                    $html .= '<div class="input checkbox permisssion_chk"><label class="custom-check"><input type="checkbox" value ="1"  class = "access" checked ="checked" name="'.$key.'"/><span></span>Allow access as super admin </label></div>';
                                }
                                else {
                                    $html .= '<input type="hidden" name="'.$key.'" value="0">';
                                    $html .= '<div class="input checkbox permisssion_chk"><label class="custom-check"><input type="checkbox" value ="1"  class = "access" name="'.$key.'"/><span></span>Allow access as super admin </label></div>';
                                }
                             $html .= '</div>';
                             $html .= '</div>';
                        }       
                            $html .= '</div>
                            </div> ';
                        }
                        
                        $html .= '
                        </div>';
                        $j++;
                    }
                $html .= '</div>
                </div> ';
            }
                echo $html;
                 die();
        }

        function savePermission() {
      
            $this->loadModel('ChangePermission');
            if($this->view_only == 2){
                $data['msg'] = $this->view_only_message;
                $data['status'] = 'error';
                
                echo json_encode($data);
                die();
            }
            $userid = $this->request->session()->read('Auth.User.id');
            $postArray = $this->request->getData();
            $result = array();
            if(isset($postArray) && !empty($postArray)){
            //    print_r(); die();
                $user_id = $postArray['user_id'];
                if (!empty($user_id)) {
                $data = $this->ChangePermission->find()->where(['user_id' => $user_id])->hydrate(false)->first();
           
                if(empty($data))
                {
                  
                    $dataEntity = $this->ChangePermission->newEntity();
                    $postArray['created'] = $userid;
                    $postArray['modified'] = $userid;
                    $dataEntity = $this->ChangePermission->patchEntity($dataEntity,$postArray);
                 //   print_r($dataEntity->errors()); die();
                    $res = $this->ChangePermission->save($dataEntity);
                    if ($res){
                        $result['status'] = "success";
                        $result['msg'] = "Permissions saved successfully";
                    }
                    else {
                        $result['status'] = "error";
                        $result['msg'] = "Some error occured while saving";
                    }
                    
                   
                }
                else{
                  //  print_r($data); die();
                    $id = $data['id'];
                    
                    $permission = $this->ChangePermission->get($id, [
                        'contain' => []
                        ]);
                      
                        $permission['modified'] = $userid;
                        $permission = $this->ChangePermission->patchEntity($permission, $postArray);
                        $res = $this->ChangePermission->save($permission);
                        if($res) {
                            $result['status'] = "success";
                            $result['msg'] = "Permissions updated successfully";
                        }
                        else {
                            $result['status'] = "error";
                            $result['msg'] = "Some error occured while updating";
                        }
                     
                }
               
            }
            else {
                $result['status'] = "error";
                $result['msg'] = "User Not Found";
            }
        }

            echo json_encode($result);
            die();
        }
    
}
