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

use Cake\Controller\Controller;
use Cake\Core\Configure;
use Cake\Event\Event;
use App\Traits\CommonTrait;
use App\Traits\ImportTrait;
use App\Traits\NotificationTrait;

use Cake\Datasource\ConnectionManager;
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
    
    public $components = ['Cookie'];
    
    public function initialize()
    {
        parent::initialize();


       
        $this->loadComponent('RequestHandler');
        $this->loadComponent('Flash');
        $this->loadModel('LanguageSettings');    
        $lang_record =  $this->LanguageSettings->find()->hydrate(false)->toArray();
        $this->set('lang_record', $lang_record);


        
       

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

        
        
    }
    
   public function beforeFilter(Event $event) {

        parent::beforeFilter($event);
        $setlanguage = $this->Cookie->read('setLanguage');
        $setlanguage = (!empty($setlanguage)) ? $setlanguage : "lang_eng";
        $this->set(compact('setlanguage'));


        $user = $this->request->getSession()->read('Auth');
        //echo $user['id'];
        //pr($user['User']['id']);
        if(isset($user) && !empty($user)){
            $userId = $user['User']['id'];
            $selectedRole = $user['User']['user_role_id'];
            //$user = $this->Auth;   //comment because of conflict in prodouctin control work         
            $sql = "SELECT ur.id, ur.role FROM roleusers ru 
            JOIN user_roles ur ON ru.role_id = ur.id AND ur.status = 'ACTIVE' AND ru.status = 0
            WHERE ru.user_id = ".$userId;
            //WHERE ru.user_id = ".$user->user('id');

            $conn = ConnectionManager::get('default');
            $userRolesAssign = $conn->execute($sql)->fetchAll('assoc');
            //pr($userRolesAssign);
            //$selectedRole = $user->user('user_role_id');
            $user_main_role_id = $this->request->session()->read('user_main_role_id');
            $user_permissions = $this->request->session()->read('user_permission');
            $this->set(compact('userRolesAssign', 'selectedRole','user_main_role_id','user_permissions'));
        }

    }
}
