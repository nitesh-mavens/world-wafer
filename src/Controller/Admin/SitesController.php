<?php

namespace App\Controller\Admin;
use Cake\Core\Configure;
use App\Controller\AppController;
use Cake\Event\Event;

/**
 * Sites Controller
 *
 * @property \App\Model\Table\SitesTable $Sites
 *
 * @method \App\Model\Entity\Site[] paginate($object = null, array $settings = [])
 */
class SitesController extends AppController
{

    
    public $components = array('Auth','Cookie','Custom');

    public function beforeFilter(Event $event) {
        parent::beforeFilter($event);
        //$this->authorizeCheck();  // move to common traits
        if(!$this->request->is('ajax')){
            $this->authCheckManual('sites_access');
        }        
    }
    /**
     * Index method
     *
     * @return \Cake\Http\Response|void
     */
    public function index()
    {
        $this->loadModel('SiteHistory');
        $history_data = $this->SiteHistory->find('list',['keyField' => 'id','valueField'=>'sites_id'])->where(['status !=' => 2])->select('sites_id')->hydrate(false)->toArray();
        $site_history = array();
        if(!empty($history_data)){
            $valsCount = array_count_values($history_data);
            $site_history = array_unique($history_data);
        }
        //$sites = $this->paginate($this->Sites);
        $sites = $this->paginate($this->Sites->find()->where(['status !=' => 2])->order(['Sites.site_name' => 'asc']));
        $this->set(compact('sites','site_history','valsCount'));
    }

    /**
     * View method
     *
     * @param string|null $id Site id.
     * @return \Cake\Http\Response|void
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $site = $this->Sites->get($id, [
            'contain' => [],
        ]);
        
        $this->set('site', $site);
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
       
        $current_user = $this->Auth->user();
        $userid = $current_user['id'];

        $site = $this->Sites->newEntity();
        if ($this->request->is('post')) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
                die;
            }
            $site = $this->Sites->patchEntity($site, $this->request->getData());

            list($flagimg,$country,$currency,$symbol) = explode("#",$this->request->getData('flag'));

             $site->flag = $flagimg;
             $site->currency = $currency;
             $site->currency_symbol = $symbol;
             $site->country = $country;
             $site->created_by = $userid;
             $site->is_outside_japan_shipping = isset($site->is_outside_japan_shipping)?$site->is_outside_japan_shipping:0;
             
            if ($this->Sites->save($site)) {
                $this->Flash->success(__('The site has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The site could not be saved. Please, try again.'));
        }
        $this->set(compact('site'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Site id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $current_user = $this->Auth->user();
        $userid = $current_user['id'];

        $site = $this->Sites->get($id, [
            'contain' => []
        ]);
        
        $japan_id = Configure::read('japan_id');               
        $show_is_outside_japan = in_array($id,$japan_id)?1:0;

        if ($this->request->is(['patch', 'post', 'put'])) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
                die;
            }
            $postedData = $this->request->getData();
            $postedData['is_outside_japan_shipping'] = isset($postedData['is_outside_japan_shipping'])?$postedData['is_outside_japan_shipping']:0;
            $site = $this->Sites->patchEntity($site, $postedData);

            if($show_is_outside_japan==1){
                $t = $this->Sites->find()->where(['id in'=>$japan_id,'is_outside_japan_shipping'=>1,'id !='=>$id])->hydrate(false)->toArray(); 
                if(count($t)<1 && $postedData['is_outside_japan_shipping']==0){
                    $this->Flash->error(__('The site could not be saved. One japan site must be able to ship outside japan'));
                    return $this->redirect(['action' => 'edit',$id]);
                } 
            } 
            
            list($flagimg,$country,$currency,$symbol) = explode("#",$this->request->getData('flag'));

             $site->flag = $flagimg;
             $site->currency = $currency;
             $site->currency_symbol = $symbol;
             $site->country = $country;
             $site->modified_by = $userid;

            if ($this->Sites->save($site)) {
                $this->Flash->success(__('The site has been saved.'));                 
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The site could not be saved. Please, try again.'));
        }

        
         
        $this->set(compact('site','show_is_outside_japan'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Site id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
         $current_user = $this->Auth->user();
        $userid = $current_user['id'];

        $this->request->allowMethod(['post', 'delete']);
        $site = $this->Sites->get($id);
        if($this->view_only == 2){
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
            die;
        }
        $data['status'] = 2;
        $data['modified_by'] = $userid;
        $data['site_name'] = $site->site_name."_deleted".$id;
        $site = $this->Sites->patchEntity($site, $data);
        //if ($this->Sites->delete($site)) {
        if ($this->Sites->save($site)) {
            $this->Flash->success(__('The site has been deleted.'));
        } else {
            $this->Flash->error(__('The site could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
    
    public function getSites($id){
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        if($this->view_only == 2){
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
            die;
        }
        $user = $this->Auth->user();
        $returData['symbol'] = "";
        $returData['status'] = 0;
        if($id){
            $data = $this->Sites->find()->select(['currency_symbol'])->where(['id' => $id])->hydrate(false)->first();
            if($data){
                $returData['symbol'] = $data['currency_symbol'];
                $returData['status'] = 1;
            }
        }
        
        echo  json_encode($returData);
    }
    
    /** Site History  */
    public function history($id = null,$historyid = null){
        
        if(empty($id)){
            return $this->redirect(['controller' => 'Sites', 'action' => 'index']);
        }
        
        $site = $this->Sites->get($id, [
            'contain' => []
        ]);
        
        $this->loadModel('SiteHistory');
        $site_history_list = $this->SiteHistory->find()->contain([])->where(['sites_id' => $id])->order(['id' => 'DESC'])->hydrate(false)->toArray();
        $nextHistory = $this->SiteHistory->find()->select(['Id'=>'id','Created'=>'created','Modified'=>'modified'])->where(['id !='=>$historyid, 'id >=' => $historyid,'sites_id' => $id])->limit(1)->order(['id' => 'ASC'])->hydrate(false)->toArray();
        
        $compare_result = array();
        if($historyid){
            if(!empty($nextHistory)){
                $historyIdNext = $nextHistory[0]['Id'];
                $current_data_compare = $this->SiteHistory->get($historyIdNext, ['contain' => []])->toArray();
                $history_data_compare = $this->SiteHistory->get($historyid, ['contain' => []])->toArray();
                $site_history = $this->SiteHistory->get($historyid, ['contain' => []])->toArray();
                $compare_result = array_diff_assoc($history_data_compare,$current_data_compare);
                $site = $this->SiteHistory->get($historyIdNext, ['contain' => []]);
            }
        }
        
        $this->loadModel('Users');
        $allUsers = $this->Users->find('list', ['keyField' => 'id','valueField'=> function($row) { return $row['first_name'] . ' ' . $row['last_name'];}])->hydrate(false)->toArray();
            
        $this->set(compact('site','historyid','compare_result','site_history','allUsers','site_history_list'));
    }
    public function authorizeCheck()
    {
        $user_access = Configure::read('sites_access');
        $userdetails = $this->request->session()->read('Auth.User');
        if (!in_array($userdetails['user_role_id'], $user_access)) {
            //$this->redirect(['controller'=>'dashboard','action' => 'index']);
            $this->redirect(['controller'=>'NewsAnnouncements','action' => 'index']);
        }
    }
    
    public function viewOnly($val=null){
        $query = $this->Sites->query();
        $current_user = $this->Auth->user();
        $userid = $current_user['id'];
        $query->update()
              ->set(['view_only' => $val,'modified_by' => $userid])  
              ->where(['id' => 1])                     
              ->execute();

        if ($query) {
            return $this->response->withStringBody(json_encode(['status' => 'success']));
        } else {
            return $this->response->withStringBody(json_encode(['status' => 'error']));
        }
        
    }
}
