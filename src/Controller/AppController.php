<?php
/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link      https://cakephp.org CakePHP(tm) Project
 * @since     0.2.9
 * @license   https://opensource.org/licenses/mit-license.php MIT License
 */
namespace App\Controller;

use App\Traits\CommonTrait;
use App\Traits\ImportTrait;
use App\Traits\NotificationTrait;
use Cake\Controller\Controller;
use Cake\Core\Configure;
use Cake\Datasource\ConnectionManager;
use Cake\Event\Event;

use Cake\Routing\Router;
/**
 * Application Controller
 *
 * Add your application-wide methods in the class below, your controllers
 * will inherit them.
 *
 * @link https://book.cakephp.org/3.0/en/controllers.html#the-app-controller
 */
class AppController extends Controller
{

    use CommonTrait;
    use ImportTrait;
    use NotificationTrait;
    /**
     * Initialization hook method.
     *
     * Use this method to add common initialization code like loading components.
     *
     * e.g. `$this->loadComponent('Security');`
     *
     * @return void
     */

     // Revert all changes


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
    // public $components = ['Cookie'];
    
    public function initialize()
    {
        parent::initialize();

        // echo Configure::version();
        $this->loadComponent('RequestHandler');
        $this->loadComponent('Flash');
        $this->loadModel('LanguageSettings');    
        $lang_record =  $this->LanguageSettings->find()->hydrate(false)->toArray();
        //$lang_record =  [];
        $this->loadModel('Sites');
        $sites = $this->Sites->find()->select(['view_only'])->where(['id'=>1])->hydrate(false)->first();
        $view_only = 2;
        $this->view_only = 2;
        if($sites){
            $view_only = $sites['view_only'];
            $this->view_only = $sites['view_only'];
        }
        $this->view_only_message = Configure::read('view_only_message');
        $this->set('lang_record', $lang_record);
        $this->set(compact('view_only','view_only_message'));
      

        /*
         * Enable the following components for recommended CakePHP security settings.
         * see https://book.cakephp.org/3.0/en/controllers/components/security.html
         */
        //$this->loadComponent('Security');
        //$this->loadComponent('Csrf');
    }

    /**
     * Before render callback.
     *
     * @param \Cake\Event\Event $event The beforeRender event.
     * @return \Cake\Http\Response|null|void
     */
    public function beforeRender(Event $event)
    {
        // Note: These defaults are just to get started quickly with development
        // and should not be used in production. You should instead set "_serialize"
        // in each action as required.
        if (!array_key_exists('_serialize', $this->viewVars) &&
            in_array($this->response->type(), ['application/json', 'application/xml'])
        ) {
            $this->set('_serialize', true);
        }

        if (file_exists(WWW_ROOT . 'img/uploads/db_updating.txt')) {
            $fread = file_get_contents(WWW_ROOT.'img/uploads/db_updating.txt','w');
            if($fread == 'db_updating_in_process'){
                $controller =  $this->request->params['controller'];
                $user = $this->request->getSession()->read('Auth');
                if(isset($user) && !empty($user)){
                    if($controller != 'Home'){
                        return $this->redirect(['controller' => 'Home', 'action' => 'index']);
                    }
                }
            }
        }
    }
    
   public function beforeFilter(Event $event) {

        parent::beforeFilter($event);
        $setlanguage = $this->Cookie->read('setLanguage');                 

        /** These variables are used to change language text though out the ctp files of the project. **/
        $setlanguage = (!empty($setlanguage)) ? $setlanguage : "lang_eng";
        $langarray = $this->Custom->newLangSettings($setlanguage);    // Fetch language text in a array
        $textlangarray = $this->Custom->newLangtextSettings($setlanguage); // Fetch language help text with html in a array
        $helptextlangarray = $this->Custom->newGetLangHelpTextSettings($setlanguage); // Fetch language help text in a array        
        
        // if($this->request->getParam('prefix')=='admin'){
        //     $this->setCurrentRole("gws_role");
        // }
        
        $user = $this->request->getSession()->read('Auth');
        //echo $user['id'];
        //pr($user['User']['id']);
        if(isset($user) && !empty($user)){
            $requestUri = explode('/',$_SERVER['REQUEST_URI']);
           // print_r($requestUri); exit;
           
            //$this->loadModel('Roleusers');
            $userId = $user['User']['id'];
            $selectedRole = $user['User']['user_role_id'];
            //$user = $this->Auth;   //comment because of conflict in prodouctin control work         
            $userRolesAssign  = $this->get_user_roles('gws_role');
            //pr($userRolesAssign); exit;
            //$selectedRole = $user->user('user_role_id');
            $user_main_role_id = $this->request->session()->read('user_main_role_id');
            if(!in_array('rolechange',$requestUri)) {

                if($this->request->getParam('prefix')=='admin'){
                    //($requestUri); exit;
                    $vv = "gws_role";
                    $module = "tel";
                }
                else {
                    //  print_r($requestUri[2]); exit;
                    
                    //if($requestUri[2]=='sample-wafer'){
                        if(in_array('sample-wafer',$requestUri)) {
                            $vv = "sw_role";
                            $module = "sample-wafer";
                        }
                        if(in_array('production',$requestUri)) {
                            $vv = "pro_role";
                            $module = "production";
                        }
                    }
                $this->UserLogs($module);
                 $this->loadModel('UserRoles');
                //  echo $this->request->getParam('prefix'); exit;
                $roleType = $this->UserRoles->find()->select(['role_type'])->where(['id'=>$user_main_role_id])->hydrate(false)->first();
                $type = $roleType['role_type'];
                if(in_array($type, Configure::read($vv))) {
                    $session = $this->request->session();
                    $session->write($vv,$user_main_role_id);
                }
                else{
              
                    $role = $this->request->session()->read($vv);
                    if($role > 0) {
                        $users = $this->Auth->User();
                        $users['user_role_id'] = $role;
                        //$this->Auth->setUser($users);
                        $user_permission = $this->Custom->get_user_permission();
                        $session = $this->request->session();
                        $session->write('user_permission', $user_permission);
                        $session->write('user_main_role_id', $role);
                        
                    }
                    else {
                        $val = implode(',',Configure::read($vv)); 
                        $roles = [];
                        if($userId){
                            $sql = "SELECT ur.id FROM roleusers ru 
                            JOIN user_roles ur ON ru.role_id = ur.id AND ur.status = 'ACTIVE' AND ru.status = 0 AND ur.role_type IN($val) WHERE ru.user_id = ".$userId." LIMIT 1";
                            //echo $sql; exit;
                            $conn = ConnectionManager::get('default');
                            $roles = $conn->execute($sql)->fetchAll('assoc');
                        }
                        if(count($roles) > 0) {
                            $role_id = $roles[0]['id'];
                            $users = $this->Auth->User();
                            $users['user_role_id'] = $role_id;
                            //$this->Auth->setUser($users);
                            $user_permission = $this->Custom->get_user_permission();
                            $session = $this->request->session();
                            $session->write('user_permission', $user_permission);
                            $session->write('user_main_role_id', $role_id);
                            $session->write($vv,$role_id);


                        }
                        else {
                        // exit;
                        //  $role_id = 3;
                        //  $url = Router::Url('/admin/users/rolechange/'.$role_id.'/'.$module,true);
                        //  return $this->redirect($url);
                        }
                    }
                }

            }

            $user_main_role_id = $this->request->session()->read('user_main_role_id');
            $user_permissions = $this->request->session()->read('user_permission');
            $selectedRole = $user_main_role_id;
            //echo $user_main_role_id; exit;
            //$this->reset_auth_role($user_main_role_id);
            $this->set(compact('userRolesAssign', 'selectedRole','user_main_role_id','user_permissions','langarray','textlangarray','helptextlangarray'));
        }
        $this->set(compact('setlanguage','langarray','textlangarray','helptextlangarray'));
    }



    public function UserLogs($module){

        if($module){

            if($module == 'tel'){
                $module = 1;
            }elseif($module == 'sample-wafer'){
                $module = 2;
            }elseif($module == 'production'){
                $module = 3;
            }

                
            $user = $this->request->getSession()->read();  
            $userRoleId = $user['user_main_role_id']; 
            $userId = $user['Auth']['User']['id']; 
            $createdDate = date('Y-m-d h:i:s');
            $queryStrings = $this->request->getQueryParams();
            $queryString = '';
            $querystringUpdated = array();
            if(!empty($queryStrings)){
                foreach($queryStrings as $key => $value) {
                    if(!empty($value)){
                        $querystringUpdated[$key] = $value;
                    }
                }
                $queryString =  json_encode($querystringUpdated);
            }
            
            if($userId != ''){
                $controller =  $this->request->params['controller'];
                $action =  $this->request->params['action'];
                $parameters = $this->request->getAttribute('params');

                if(isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on'){
                    $url = "https://";   
                }else{
                    $url = "http://";   
                }  
                $url.= $_SERVER['HTTP_HOST'];
                $url.= $_SERVER['REQUEST_URI'];
                
                $paramTwo = $paramOne = $paramThree= '';    
                if($parameters['pass']){
                    if(isset($parameters['pass'][0])){
                        $paramOne = $parameters['pass'][0];
                    }
                    if(isset($parameters['pass'][1])){
                        $paramTwo =  $parameters['pass'][1];
                    }
                    if(isset($parameters['pass'][2])){
                        $paramThree =  $parameters['pass'][2];
                    }
                }
                
                $type = 'post';
                if($this->request->is('get')){
                    $type = 'get';
                } 
                $restricted = ['getLithoAjaxSavedViewData','ajaxGetChangedata','ajaxGetLotid','ajaxGetRoutes','ajaxGetProducts','completeListingAjax','klistingAjax','legacyExportDownload','cancelRequest','ajaxUnmergeDepartments',  'ajaxMergeDepartments', 'ajaxGetDepartments',  'ajaxGetParamValueByType', 'ajaxGetParamsByType', 'ajaxGetToolsArea', 'getSites', 'getTagsBySite', 'getOrdersBySite', 'messagelisting', 'validateUser', 'saveResponseData', 'notificationsCount', 'checkNameExistOrNot', 'ajaxGetWaferCost', 'ajaxGetProcessType', 'ajaxGetTools', 'ajaxGetWaferProvidedBySite', 'notificationsTotalCountPlugins','ajaxGetUserBussinessUnit', 'getToolHexId','ajaxGetRecipeNote', 'ajaxSearchRecipe',  'ajaxGetSiteBasedTool', 'ajaxRecipeTypeFilter', 'getlatestmessage', 'getRecipeProcess', 'messageCount','listingAjaxComplete', 'UserLogs','login','listingAjax','notificationsTotalCount','listingAjaxPro'];

                if(!in_array($controller,$restricted)) {
                    
                    if(!in_array($action,$restricted)) {
                    
                        $this->loadmodel('UserLogs'); 

                        $logEntity = $this->UserLogs->newEntity();

                        $data['user_id'] = $userId; 
                        $data['portal'] = $module; 
                        $data['user_role_id'] = $userRoleId;
                        $data['refer_url'] = $url;
                        $data['method'] = $type;
                        $data['controller'] = $controller;
                        $data['action'] = $action;
                        $data['parameter_one'] = $paramOne;
                        $data['parameter_two'] = $paramTwo;
                        $data['parameter_three'] = $paramThree;
                        $data['query_string'] = $queryString;
                        $data['created_at'] = $createdDate;
                        
                        $logPatch = $this->UserLogs->patchEntity($logEntity, $data);
                        $this->UserLogs->save($logPatch);
             
                    }
                }
            }
        }
    }
}
