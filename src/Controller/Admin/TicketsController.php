<?php
namespace App\Controller\Admin;
use Cake\Event\Event;
use Cake\ORM\TableRegistry;
use Cake\Core\Configure;
use App\Controller\AppController;

/**
 * Tickets Controller
 *
 * @property \App\Model\Table\TicketsTable $Tickets
 *
 * @method \App\Model\Entity\Ticket[] paginate($object = null, array $settings = [])
 */
class TicketsController extends AppController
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
        
        $this->loadModel('Orders');
        $this->loadModel('Users');
        $userid = $this->Auth->user('id');
        $user_main_role_id = $this->request->session()->read('user_main_role_id');
        $userroleid = $user_main_role_id;
        $user_orgn = $this->Auth->user('business_unit');
        $Users = $this->Users->find('all')->where(['id !=' => $userid , 'status' => 0])->order(['Users.id' =>  'desc'])->hydrate(false)->toArray();
        
        $this->paginate = [
            'contain' => ['Orders', 'Users']
        ];
        
        $tickets = $this->paginate($this->Tickets);
        if($userroleid == 3){
            $orders = $this->Orders->find()->select(['id' => 'id','requestid' => 'request_id'])->where(['Orders.is_deleted' => 0 ,'Orders.created_by' => $userid])->order(['Orders.id' => 'desc'])->hydrate(false)->toArray();
        }else{
            $orders = $this->Orders->find()->select(['id' => 'id','requestid' => 'request_id'])->where(['Orders.is_deleted' => 0 ])->order(['Orders.id' => 'desc'])->hydrate(false)->toArray();
        }
        
        $allOrders = array();
        if(!empty($orders)){
            foreach($orders as $order){
                $allOrders[$order['id']] = $order['requestid']; 
            }
        }
        
        $priority = array('0'=>'Yellow','1'=>'Green','2'=>'Red');
        $ticket = $this->Tickets->newEntity();
        $display = '';
        if ($this->request->is('post')){
            
            $display = 1;
            $ticket = $this->Tickets->patchEntity($ticket, $this->request->getData());
            //pr($ticket);
            if (empty($ticket->errors())){
                $order_id = $this->request->getData('order_id');
                $ticketExist = $this->checkForTicket($order_id,$userid);                
                if(!$ticketExist){
                    //$ticket = $this->Tickets->patchEntity($ticket, $this->request->getData());            
                    $ticket->user_id = $userid;
                    $ticket->status = 0;
                    //$ticket->priority = $this->request->getData('priority');            
                    $inserted_ticket = $this->Tickets->save($ticket);
                    if (!empty($inserted_ticket->id)){
                        $this->Flash->success(__('The Ticket has been saved.'));

                        return $this->redirect(['action' => 'index']);
                    }
                    $this->Flash->error(__('The ticket could not be saved. Please, try again.'));
                }else{
                     $this->Flash->error(__('Ticket is already exist.'));
                }           
               
            }else{
                $this->Flash->error(__('The ticket could not be saved. Please, try again.'));
            }            
        }
        
        //$data = $this->Tickets->find(['' => ,'' => ])->where([''])->hydrate(false)->toArray();
        
        $this->set(compact('ticket','allOrders','priority','display'));
    }
    
    public function checkForTicket($orderId,$userId){
        $data = $this->Tickets->find()->where(['order_id' => $orderId , 'user_id' => $userId ,'status' => 0])->hydrate(false)->toArray();
        if(empty($data)){
            return false;
        }else{
            return true;
        }       
    }
    /**
     * View method
     *
     * @param string|null $id Ticket id.
     * @return \Cake\Http\Response|void
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $ticket = $this->Tickets->get($id, [
            'contain' => ['Orders', 'Users', 'TicketMessages']
        ]);

        $this->set('ticket', $ticket);
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $ticket = $this->Tickets->newEntity();
        if ($this->request->is('post')) {
            $ticket = $this->Tickets->patchEntity($ticket, $this->request->getData());
            if ($this->Tickets->save($ticket)) {
                $this->Flash->success(__('The ticket has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The ticket could not be saved. Please, try again.'));
        }
        $orders = $this->Tickets->Orders->find('list', ['limit' => 200]);
        $users = $this->Tickets->Users->find('list', ['limit' => 200]);
        $this->set(compact('ticket', 'orders', 'users'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Ticket id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $ticket = $this->Tickets->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $ticket = $this->Tickets->patchEntity($ticket, $this->request->getData());
            if ($this->Tickets->save($ticket)) {
                $this->Flash->success(__('The ticket has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The ticket could not be saved. Please, try again.'));
        }
        $orders = $this->Tickets->Orders->find('list', ['limit' => 200]);
        $users = $this->Tickets->Users->find('list', ['limit' => 200]);
        $this->set(compact('ticket', 'orders', 'users'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Ticket id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $ticket = $this->Tickets->get($id);
        if ($this->Tickets->delete($ticket)) {
            $this->Flash->success(__('The ticket has been deleted.'));
        } else {
            $this->Flash->error(__('The ticket could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
