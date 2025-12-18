<?php

namespace App\Controller\Admin;
use App\Controller\AppController;
use Cake\Core\Configure;
use Cake\Core\Exception\Exception;
use Cake\ORM\TableRegistry;
use Cake\Datasource\ConnectionManager;



class UserLogsController extends AppController {
   
    public function index(){
       
        try {
            $userID = $requestDateFrom = $requestDateTo = '';
            $this->loadModel('Users');
            $this->loadModel('UserRoles');

            $allUsers = $this->Users->getAllUsers();  
            $allRoles = $this->UserRoles->allRoles();  

            if ($this->request->query('search_requestdate_from') && $this->request->query('search_requestdate_to')) {
                
                $userID = $this->request->getQuery('user_id');
                $portal = $this->request->getQuery('portal_id');
                $requestDateFrom = $this->request->getQuery('search_requestdate_from');    
                $requestDateTo = $this->request->getQuery('search_requestdate_to');
                
                $formattedFromDate = date('Y-m-d H:i:s', strtotime($requestDateFrom)); 
                $formattedToDate = date('Y-m-d H:i:s', strtotime($requestDateTo));
                
                $cond = [];
                $cond['portal'] = $this->request->getQuery('portal_id');
                $cond['created >='] = $formattedFromDate;
                $cond['created <='] = $formattedToDate;

                if (!empty($this->request->query('user_id'))) {
                    $cond['user_id'] = $this->request->getQuery('user_id');
                }

                $this->loadmodel('UserLogs'); 
                // $logs = $this->UserLogs->find()->where($cond)->order(['id' =>'desc'])->hydrate(false)->toArray();
                $logs = $this->UserLogs->find()->where($cond)->order(['id' =>'desc'])->hydrate(false);

                $this->paginate = [
                    'maxLimit' => Configure::read('listing_rows_custom_order_ajax'),
                    'limit' => Configure::read('listing_rows_custom_order_ajax'),
                ];
                $logs = $this->paginate($logs);
            }
            $this->set(compact('allUsers','logs','userID', 'portal', 'requestDateFrom','requestDateTo','allRoles'));
            // $this->set('_serialize', ['logs']);

        } catch (\PDOException $e) {
			$message = $e->getMessage();
			$this->Flash->error($message);
			return $this->redirect(['controller' => 'Users', 'action' => 'index']);
		} catch (\Exception $e) {
			$message = $e->getMessage();
			$this->Flash->error($message);
			return $this->redirect(['controller' => 'Users', 'action' => 'index']);
		}
   }

}

?>