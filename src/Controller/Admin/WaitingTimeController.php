<?php
namespace App\Controller\Admin;

use App\Controller\AppController;

/**
 * WaitingTime Controller
 *
 * @property \App\Model\Table\WaitingTimeTable $WaitingTime
 *
 * @method \App\Model\Entity\WaitingTime[] paginate($object = null, array $settings = [])
 */
class WaitingTimeController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Http\Response|void
     */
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
    
    public function index()
    {
        $this->paginate = [
            'contain' => ['Orders']
        ];
        $waitingTime = $this->paginate($this->WaitingTime);
        $users = $this->request->session()->read('Auth.User');
        $buid = ($users['business_unit']) ? $users['business_unit'] : 1;
        $options = array(
           // 'conditions' => array('WaitingTime.business_unit_id' => $buid),
            'group' => 'WaitingTime.status'
        );
        $average_time = $this->WaitingTime->find('all', $options)->select(['status' => 'WaitingTime.status','average'=>'SUM(WaitingTime.time)/COUNT(WaitingTime.time)'])->toArray();
        $this->set(compact('waitingTime','average_time'));
    }

    /**
     * View method
     *
     * @param string|null $id Waiting Time id.
     * @return \Cake\Http\Response|void
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $waitingTime = $this->WaitingTime->get($id, [
            'contain' => ['Orders']
        ]);

        $this->set('waitingTime', $waitingTime);
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $waitingTime = $this->WaitingTime->newEntity();
        if ($this->request->is('post')) {
            $waitingTime = $this->WaitingTime->patchEntity($waitingTime, $this->request->getData());
            if ($this->WaitingTime->save($waitingTime)) {
                $this->Flash->success(__('The waiting time has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The waiting time could not be saved. Please, try again.'));
        }
        $orders = $this->WaitingTime->Orders->find('list', ['limit' => 200]);
        $this->set(compact('waitingTime', 'orders'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Waiting Time id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $waitingTime = $this->WaitingTime->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $waitingTime = $this->WaitingTime->patchEntity($waitingTime, $this->request->getData());
            if ($this->WaitingTime->save($waitingTime)) {
                $this->Flash->success(__('The waiting time has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The waiting time could not be saved. Please, try again.'));
        }
        $orders = $this->WaitingTime->Orders->find('list', ['limit' => 200]);
        $this->set(compact('waitingTime', 'orders'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Waiting Time id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $waitingTime = $this->WaitingTime->get($id);
        if ($this->WaitingTime->delete($waitingTime)) {
            $this->Flash->success(__('The waiting time has been deleted.'));
        } else {
            $this->Flash->error(__('The waiting time could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
