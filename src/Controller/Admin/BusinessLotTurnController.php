<?php
namespace App\Controller\Admin;
use App\Controller\AppController;
use Cake\Core\Configure;
use Cake\Core\Exception\Exception;

use Cake\Datasource\ConnectionManager;
use Cake\Event\Event;
use Cake\Filesystem\File;
use Cake\Filesystem\Folder;
use Cake\Network\Exception\NotFoundException;
use Cake\ORM\Entity;
use Cake\View\Exception\MissingTemplateException;
//use PHPExcel;
//use PHPExcel_Writer_Excel2007;
//use PHPExcel_Worksheet_Drawing;
//use PHPExcel_Worksheet_PageSetup;
//use PHPExcel_Chart_DataSeries;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
/**
 * BusinessUnits Controller
 *
 * @property \App\Model\Table\BusinessUnitsTable $BusinessUnits
 *
 * @method \App\Model\Entity\BusinessUnit[] paginate($object = null, array $settings = [])
 */
class BusinessLotTurnController extends AppController
{

    
    
    // public $components = array(
    //     'Auth' => array(
    //         'loginRedirect' => array(
    //             'controller' => 'dashboard',
    //             'action' => 'index'
    //         ),
    //         'logoutRedirect' => array(
    //             'controller' => 'users',
    //             'action' => 'login'
    //         ),
    //         'loginAction' => array(
    //             'controller' => 'users',
    //             'action' => 'login'
    //         ),
    //         'authenticate' => array(
    //             'Form' => array(
    //                 //'passwordHasher' => 'Blowfish',
    //                 'fields' => array('username' => 'email',
    //                     'password' => 'password'),
    //                 'userModel' => 'Users'
    //             )
    //         ),
    //         'storage' => 'Session'
    //     ),
    //     'Cookie',
    //     'Custom',
    //     'History'
    // );

    public function beforeFilter(Event $event) {
        
        parent::beforeFilter($event);
    }
    /**
     * Index method
     *
     * @return \Cake\Http\Response|void
     */
    public function index()
    {

        $lotturns = $this->BusinessLotTurn->find()->contain(['Bu'])
        ->where(['BusinessLotTurn.status' => 0])
        ->order(['BusinessLotTurn.id' => 'desc']);
        $this->paginate = [
            'maxLimit' => Configure::read('listing_rows'),
            'limit' => Configure::read('listing_rows'),
        ];
        $lotturns = $this->paginate($lotturns);

     
        $this->loadModel('BusinessLotTurnHistory');
        $history_data = $this->BusinessLotTurnHistory
        ->find('list',['keyField' => 'id','valueField'=>'business_lot_turn_id'])
        ->select('business_lot_turn_id')->hydrate(false)->toArray();

        $valsCount = [];
        $business_unit_history = array();
        if(!empty($history_data)){
            $valsCount = array_count_values($history_data);
            $business_lotturn_history = array_unique($history_data);
        }
        $this->set(compact('lotturns','business_lotturn_history','valsCount'));
    }
    

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $current_user = $this->Auth->user();

        $this->loadModel('Bu');
        $bu = $this->Bu->find('all')->select(['Bu.id','Bu.name'])->contain([
            'BusinessUnits' ])
            ->where(['BusinessUnits.site_id' => '3'])->hydrate(false)->toArray();;
        if(!empty($bu)){
            $bu = array_column($bu, 'name','id');
        }    
       
        $highestlotturns = $this->BusinessLotTurn->find()
        ->select(['date_to'])
        ->where(['BusinessLotTurn.status' => 0])
        ->order(['date_to' => 'desc'])->first();

        $enabledatefrom = $highestlotturns->date_to;

        $userid = $current_user['id'];
        $businessLotTurn = $this->BusinessLotTurn->newEntity();
        if ($this->request->is('post')) {
            $data = $this->request->getData();
           
            $businessLotTurn = $this->BusinessLotTurn->patchEntity($businessLotTurn, $this->request->getData());
            $businessLotTurn->created_by = $userid;
            if ($this->BusinessLotTurn->save($businessLotTurn)) {
                $this->Flash->success(__('The Business Lot Turn has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The business Lot turn could not be saved. Please, try again.'));
        }
        $this->set(compact('enabledatefrom', 'bu','businessLotTurn'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Business Unit id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $current_user = $this->Auth->user();
        $userid = $current_user['id'];
        $businessUnit = $this->BusinessLotTurn->get($id, [
            'contain' => []
        ]);
    
        $this->loadModel('Bu');

        $bu = $this->Bu->find('all')->select(['Bu.id', 'Bu.name'])->contain([
        'BusinessUnits'])
        ->where(['BusinessUnits.site_id' => '3'])->hydrate(false)->toArray();
        if (!empty($bu)) {
            $bu = array_column($bu, 'name', 'id');
        }


        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
              
            $businessUnit = $this->BusinessLotTurn->patchEntity($businessUnit, $this->request->getData());


            $businessUnit->modified_by = $userid;
            if ($this->BusinessLotTurn->save($businessUnit)) {
                $this->Flash->success(__('The Business Lot Turn has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The Business Lot Turn could not be saved. Please, try again.'));
        }
        $this->set(compact('businessUnit','bu'));
    }
    
    public function history($id = null,$historyid = null)
    {
        if(empty($id)){
            return $this->redirect(['controller' => 'BusinessLotTurn', 'action' => 'index']);
        }
        
        $lotturn = $this->BusinessLotTurn->get($id, [
            'contain' => []
        ]);
        
        $this->loadModel('BusinessLotTurnHistory');
        $lotturn_history_list = $this->BusinessLotTurnHistory->find()->contain([])->where(['business_lot_turn_id' => $id])->order(['id' => 'DESC'])->hydrate(false)->toArray();
        $nextHistory = $this->BusinessLotTurnHistory->find()->select(['Id'=>'id','Created'=>'created','Modified'=>'modified'])->where(['id !='=>$historyid, 'id >=' => $historyid,'business_lot_turn_id' => $id])->limit(1)->order(['id' => 'ASC'])->hydrate(false)->toArray();
        
        $compare_result = array();
        if($historyid){
            if(!empty($nextHistory)){
                $historyIdNext = $nextHistory[0]['Id'];
                $current_data_compare = $this->BusinessLotTurnHistory->get($historyIdNext, ['contain' => ['Bu']])->toArray();
                $history_data_compare = $this->BusinessLotTurnHistory->get($historyid, ['contain' => ['Bu']])->toArray();
                $lotturn_history = $this->BusinessLotTurnHistory->get($historyid, ['contain' => ['Bu']])->toArray();
                $compare_result = array_diff_assoc($history_data_compare,$current_data_compare);
                $lotturn = $this->BusinessLotTurnHistory->get($historyIdNext, ['contain' => ['Bu']]);
            }
        }
        
        $this->loadModel('Users');
        $allUsers = $this->Users->find('list', ['keyField' => 'id','valueField'=> function($row) { return $row['first_name'] . ' ' . $row['last_name'];}])->hydrate(false)->toArray();
            
        $this->set(compact('lotturn','historyid','compare_result','lotturn_history','allUsers','lotturn_history_list'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Business Unit id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function checkNewDates($id = null){
    
        $highestlotturns = $this->BusinessLotTurn->find()
        ->select(['date_to'])
        ->where([
            'BusinessLotTurn.status' => 0,
            'BusinessLotTurn.bu_id' => $id
        ])
        ->order(['date_to' => 'desc'])->first();

         $enabledatefrom = $highestlotturns->date_to;
        echo date('m-d-Y', strtotime($enabledatefrom));
            die;
    }
    
    
    
    public function checkDates($id = null)
    {
        $lotturns = $this->BusinessLotTurn->find()
        ->where([
            'BusinessLotTurn.status' => 0,
            'BusinessLotTurn.id !=' => $id,
            'BusinessLotTurn.bu_id' => $_POST['buid']
            ])->hydrate(false)->toArray();;
        $startDate = strtotime($_POST['datefrom']);
        $endDate = strtotime($_POST['dateto']);

        foreach ($lotturns as $key => $value) {


        $from = strtotime($value['date_from']);
        $to = strtotime($value['date_to']);
        $msg = '';
        if (($startDate > $from) && ($startDate < $to)) {
            $msg = $value['id'];
        }

        if (($endDate > $from) && ($endDate < $to)) {
            $msg = $value['id'];
        }
        if ($msg != '') {echo $msg;die;}
                
        }
        die;
    }

    public function delete($id = null){
        $current_user = $this->Auth->user();
        $userid = $current_user['id'];
        $this->request->allowMethod(['post', 'delete']);
        $businessUnit = $this->BusinessLotTurn->get($id);
        $data['status'] = 2;
        $businessUnit = $this->BusinessLotTurn->patchEntity($businessUnit, $data);
        $businessUnit->modified_by = $userid;
        if ($this->BusinessLotTurn->save($businessUnit)) {
            $this->Flash->success(__('The Business Lot Turn has been deleted.'));
        } else {
            $this->Flash->error(__('The Business Lot Turn could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
  
   

}
