<?php
namespace App\Controller\Admin;

use App\Controller\AppController;

/**
 * RequiredDocuments Controller
 *
 * @property \App\Model\Table\RequiredDocumentsTable $RequiredDocuments
 *
 * @method \App\Model\Entity\RequiredDocument[] paginate($object = null, array $settings = [])
 */
class RequiredDocumentsController extends AppController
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
    public function index()
    {
        $this->paginate = [
            'contain' => ['Orders']
        ];
        $requiredDocuments = $this->paginate($this->RequiredDocuments);

        $this->set(compact('requiredDocuments'));
        $this->set('_serialize', ['requiredDocuments']);
    }

    /**
     * View method
     *
     * @param string|null $id Required Document id.
     * @return \Cake\Http\Response|void
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $requiredDocument = $this->RequiredDocuments->get($id, [
            'contain' => ['Orders']
        ]);

        $this->set('requiredDocument', $requiredDocument);
        $this->set('_serialize', ['requiredDocument']);
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $requiredDocument = $this->RequiredDocuments->newEntity();
        if ($this->request->is('post')) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
                die;
            }
            $requiredDocument = $this->RequiredDocuments->patchEntity($requiredDocument, $this->request->getData());
            if ($this->RequiredDocuments->save($requiredDocument)) {
                $this->Flash->success(__('The required document has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The required document could not be saved. Please, try again.'));
        }
        $orders = $this->RequiredDocuments->Orders->find('list', ['limit' => 200]);
        $this->set(compact('requiredDocument', 'orders'));
        $this->set('_serialize', ['requiredDocument']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Required Document id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $requiredDocument = $this->RequiredDocuments->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
                die;
            }
            $requiredDocument = $this->RequiredDocuments->patchEntity($requiredDocument, $this->request->getData());
            if ($this->RequiredDocuments->save($requiredDocument)) {
                $this->Flash->success(__('The required document has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The required document could not be saved. Please, try again.'));
        }
        $orders = $this->RequiredDocuments->Orders->find('list', ['limit' => 200]);
        $this->set(compact('requiredDocument', 'orders'));
        $this->set('_serialize', ['requiredDocument']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Required Document id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        if($this->view_only == 2){
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
            die;
        }
        $requiredDocument = $this->RequiredDocuments->get($id);
        if ($this->RequiredDocuments->delete($requiredDocument)) {
            $this->Flash->success(__('The required document has been deleted.'));
        } else {
            $this->Flash->error(__('The required document could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
