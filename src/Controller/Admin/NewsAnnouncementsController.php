<?php
namespace App\Controller\Admin;

use App\Controller\AppController;

/**
 * NewsAnnouncements Controller
 *
 * @property \App\Model\Table\NewsAnnouncementsTable $NewsAnnouncements
 *
 * @method \App\Model\Entity\NewsAnnouncement[] paginate($object = null, array $settings = [])
 */
class NewsAnnouncementsController extends AppController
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

    /**
     * Index method
     *
     * @return \Cake\Http\Response|void
     */
    public function index()
    {
        $this->authCheckManual('add_news_announcement_access','',1);
        $newsAnnouncements = $this->paginate($this->NewsAnnouncements->find()->where(['status !='=>'2']));
        $user = $this->request->session()->read('Auth.User');
        $this->set(compact('newsAnnouncements','user'));
    }

    /**
     * View method
     *
     * @param string|null $id News Announcement id.
     * @return \Cake\Http\Response|void
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $newsAnnouncement = $this->NewsAnnouncements->get($id, [
            'contain' => []
        ]);

        $this->set('newsAnnouncement', $newsAnnouncement);
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $newsAnnouncement = $this->NewsAnnouncements->newEntity();
        if ($this->request->is('post')) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
                die;
            }
            $postdata = $this->request->getData();

            $user = $this->request->session()->read('Auth.User');

            $postdata['date'] = $this->Custom->dateViewToDb($postdata['date']);
            $postdata['type'] = 1;
            $postdata['created_at'] = date('Y-m-d H:i:s');
            $postdata['created_by'] = $user['id'];

            $newsAnnouncement = $this->NewsAnnouncements->patchEntity($newsAnnouncement, $postdata);
            if ($this->NewsAnnouncements->save($newsAnnouncement)) {
                $this->Flash->success(__('The news announcement has been saved.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The news announcement could not be saved. Please, try again.'));
        }
        $this->set(compact('newsAnnouncement'));
    }

    /**
     * Edit method
     *
     * @param string|null $id News Announcement id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $newsAnnouncement = $this->NewsAnnouncements->get($id, [
            'contain' => []
        ]);
        $user = $this->request->session()->read('Auth.User');
        if ($this->request->is(['patch', 'post', 'put'])) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
                die;
            }
            $postdata = $this->request->getData();
            $postdata['date'] = $this->Custom->dateViewToDb($postdata['date']);
            $postdata['modified_by'] = $user['id'];

            $newsAnnouncement = $this->NewsAnnouncements->patchEntity($newsAnnouncement, $postdata);
            if ($this->NewsAnnouncements->save($newsAnnouncement)) {
                $this->Flash->success(__('The news announcement has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The news announcement could not be saved. Please, try again.'));
        }
        $this->set(compact('newsAnnouncement','user'));
    }

    /**
     * Delete method
     *
     * @param string|null $id News Announcement id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $user = $this->request->session()->read('Auth.User');
        $this->request->allowMethod(['post', 'delete']);
        if($this->view_only == 2){
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
            die;
        }
        $newsAnnouncement = $this->NewsAnnouncements->get($id);

        $newsAnnouncement->modified_by = $user['id'];
        $data['status'] = 2;
        $news_Announcement = $this->NewsAnnouncements->patchEntity($newsAnnouncement, $data);
        if ($this->NewsAnnouncements->save($news_Announcement)) {
            $this->Flash->success(__('The news announcement has been deleted.'));
        } else {
            $this->Flash->error(__('The news announcement could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }


    public function allnews(){
        $news = $this->NewsAnnouncements->find()
            ->select([
                'date',
                'title',
                'description'
            ])->where([
                'status' => 0
            ])->order([
                'date' => 'desc'
            ]);
        $this->set(compact('news'));
    }
}
