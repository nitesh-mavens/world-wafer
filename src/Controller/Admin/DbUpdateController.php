<?php
namespace App\Controller\Admin;

use App\Controller\AppController;

use Cake\Event\Event;
use Cake\Controller\Component\AuthComponent;
use Cake\Auth\DefaultPasswordHasher;
use Cake\Mailer\Email;
use Cake\Routing\Router;
use Cake\Core\Configure;
use Cake\ORM\TableRegistry;
use Cake\Datasource\ConnectionManager;

use phpseclib3\Crypt\RSA;
use phpseclib3\Net\SSH2;
use phpseclib3\Net\SFTP;
use phpseclib3\Crypt\PublicKeyLoader;


/**
 * Home Controller
 *
 *
 * @method \App\Model\Entity\Home[] paginate($object = null, array $settings = [])
 */
class DbUpdateController extends AppController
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
        'Custom'
      );

    /**
     * Index method
     *
     * @return \Cake\Http\Response|void
     */

     public function initialize(){
       parent::initialize();
       $this->loadModel('DbUpdateDays');
       
       $userrole_id = $this->request->session()->read('user_main_role_id');
       if (!in_array($userrole_id, Configure::read('super_admin_access'))){ 
          $this->Flash->error(__(Configure::read('email.token_empty')));
          return $this->redirect(['controller' => 'Home', 'action' => 'index']);
       }  

    }


    public function index(){
        $days = $this->DbUpdateDays->find()->select(['id' , 'db_update_date', 'is_enabled'])->hydrate(false)->first();

        $this->loadModel('DbUpdateDayHistory');
        $current_user = $this->Auth->user();
        $history_data = $this->DbUpdateDayHistory->find()
        ->select(['id'])->order(['id'=>'desc'])->hydrate(false)->toArray();
        
        $days_history = '';
        $valsCount = 0;
        if (!empty($history_data)) {
            $valsCount = count($history_data);
            if(isset($history_data[1]['id'])){
                $days_history = $history_data[1]['id'];
            }
        }



        $this->set(compact('days','valsCount','days_history','current_user'));
    }


    public function update(){
      if ($this->request->is('post')) {
        $get_dup = $this->DbUpdateDays->find()->first();
            if(!empty($get_dup)){
              if($this->request->getData('is_enabled') == 'on'){
                $enable = 1;
              }else{
                $enable = 0;
              }
                $tablename = TableRegistry::get("DbUpdateDays");
                $query = $tablename->query();
                $dateee = date('Y-m-d', strtotime($this->request->getData('db_update_date')));
                $result = $query->update()
                    ->set([
                      'db_update_date' => $dateee,
                      'is_enabled' => $enable
                      ])
                    ->where(['id' => $this->request->getData('id')])
                    ->execute();
                    $this->Flash->success(__('The days has been updated.'));
                    return $this->redirect(['action' => 'index']);
                  }else{
                    $days = $this->DbUpdateDays->newEntity();
                    $data = [];
                    $data['db_update_date'] = date('Y-m-d', strtotime($this->request->getData('db_update_date')));
                    $data['modified_by'] = $this->request->getData('modified_by');
                    $data['is_enabled'] = $enable;

                    $days = $this->DbUpdateDays->patchEntity($days, $data);
                    $last_days = $this->DbUpdateDays->save($days);

                    if ($last_days) {
                      if ($last_days->id) {
                        $this->Flash->success(__('The DB Update date has been saved.'));
                        return $this->redirect(['action' => 'index']);
                    }
                }
                $this->Flash->error(__('The DB Update date could not be saved. Please, try again.'));
            }    
        }
      }
      
      
    public function dbUpdateHistory($id = null,$historyid = null){
    
      if(empty($id)){
        return $this->redirect(['controller' => 'Users', 'action' => 'imec-settings']);
      }
      $this->loadModel('DbUpdateDayHistory');
      $this->loadModel('DbUpdateDays');
      $this->loadModel('TestserverDbHistory');

      $db_update = $this->DbUpdateDays->get($id);

      
      $db_update_history_list = $this->DbUpdateDayHistory->find()->contain([])
      ->where(['db_update_days_id' => $id])
      ->order(['id' => 'DESC'])->hydrate(false)->toArray();

      $nextHistory = $this->DbUpdateDayHistory->find()
      ->select(['Id'=>'id','Created'=>'created','Modified'=>'modified'])
      ->where(['id !='=>$historyid, 'id >=' => $historyid,'db_update_days_id' => $id])
      ->limit(1)->order(['id' => 'ASC'])->hydrate(false)->toArray();


      $update_db_history_cron = $this->TestserverDbHistory->find()
      ->order(['id' => 'DESC'])->hydrate(false)->toArray();
      
      $compare_result = array();
      if($historyid){
          if(!empty($nextHistory)){
              $historyIdNext = $nextHistory[0]['Id'];
              $current_data_compare = $this->DbUpdateDayHistory->get($historyIdNext)->toArray();
              $history_data_compare = $this->DbUpdateDayHistory->get($historyid)->toArray();
              $db_update_history = $this->DbUpdateDayHistory->get($historyid)->toArray();
              $nexthistoryget = $historyid + 1; 
              $next_history = $this->DbUpdateDayHistory->get($nexthistoryget)->toArray();
              $compare_result = array_diff_assoc($history_data_compare,$current_data_compare);
              $db_update = $this->DbUpdateDayHistory->get($historyIdNext);
          }
      }
      
      $this->loadModel('Users');
      $allUsers = $this->Users->find('list', ['keyField' => 'id','valueField'=> function($row) { return $row['first_name'] . ' ' . $row['last_name'];}])->hydrate(false)->toArray();
          
      $this->set(compact('update_db_history_cron', 'next_history','db_update','historyid','compare_result','db_update_history','allUsers','db_update_history_list'));

    }



}