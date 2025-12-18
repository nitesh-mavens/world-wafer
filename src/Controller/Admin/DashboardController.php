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
/**
 * Users Controller
 *
 * @property \App\Model\Table\UsersTable $Users
 *
 * @method \App\Model\Entity\User[] paginate($object = null, array $settings = [])
 */
class DashboardController extends AppController {

    /**
     * Index method
     *
     * @return \Cake\Http\Response|void
     */

    protected $multi = true;
    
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

    
    public function index() {

        // Configure::write('debug', 4);
        $conn = ConnectionManager::get('default');
        $conn_history = ConnectionManager::get('default_history');
        $current_user = $this->Auth->user();
        $this->loadModel('Orders');
        $options =  array();
        $min_date = '';
        $condition_history = array();
        $condition = array();
        $search_from = '';
        $search_to = '';
        $filterSite = '';

        $queryArray = $this->request->query();
        $session = $this->request->session();
        if(!empty($queryArray)){            
            $session->write('search_history.stats', $queryArray);
        }else{
            $session->delete('search_history.stats');
        }
        
        /** news/Announcement *

        
            $this->loadModel('NewsAnnouncements');
            $news = $this->NewsAnnouncements->find()
                ->select([
                    'date',
                    'title',
                    'description'
                ])->where([
                    'status' => 0
                ])->order([
                    'date' => 'desc'
                ])->hydrate(false)->toArray();
            $this->set(compact('news'));
        /** news/Announcement */
        
        if (empty($this->request->query('clear'))) {
            
            if ($this->request->query('sites_id')) {
                $filterSite = $this->request->query('sites_id');
            }else {
                if(!isset($_GET['sites_id'])){
                    $filterSite  = $this->logged_in_user_site_id();
                }                
            }

            if ($this->request->query('search_from')) {
                $search_from = $this->request->query('search_from');
                $condition_history['date(OrderHistory.created)'.' >='] = $search_from;
                $condition['date(Orders.created)'.' >='] = $search_from;
            }


            if ($this->request->query('search_to')) {
                $search_to = $this->request->query('search_to');                
                $condition_history['date(OrderHistory.created)'.' <='] = $search_to;
                
                $condition['date(Orders.created)'.' <='] = $search_to;
            }
        }else{
            $filterSite  = $this->logged_in_user_site_id();
        }
        //$filterSite = '';  //uncomment for live
        //echo $filterSite;
        $sitesArr = Array();
        $this->loadModel('Sites');
        $sitesArr = $this->Sites->find('list', [
            'keyField' => 'id',
            'valueField' => 'site_name',
        ])->where(['status' => 0])->toArray();
//        if (in_array($current_user['user_role_id'],array(2))) {
//            /** sites Array */
//            $this->loadModel('Sites');
//            $sitesArr = $this->Sites->find('list', [
//                'keyField' => 'id',
//                'valueField' => 'site_name',
//            ])->where(['status' => 0])->toArray();
//            /** sites Array */
//        }

        if (in_array($current_user['user_role_id'],array(3))) {
            //$options['Orders.department'] =  $current_user['department'];
            $options['Orders.created_by'] =  $current_user['id'];
        }

        $date = $this->Orders->find()->func()->date_format([
            'created' => 'literal',
            "'%m-%d-%y'" => 'literal'
        ]);
        
        $timestampdiff = $this->Orders->find()->func()->dateDiff([
            'created' => 'literal',
            'OrderHistory.created' => 'identifier'
        ]);
        //$datas = $this->Orders->find('list', ['keyField' => 'ids', 'valueField' => 'createdd'])->select(['ids' => 'id','createdd' => $date])->where(['status in' => ['order_received','shipped'],'is_deleted' => 0])->hydrate(false)->toArray();
        //$datas = $this->Orders->find()->select(['ids' => 'id','created','status'])->where(['status in' => ['order_received','shipped'],'is_deleted' => 0])->hydrate(false)->toArray();
        //        $datas = $this->Orders->find()->contain(['OrderHistory' => function($q){ return $q->select(['order_id','id','timestampdiff' => $q->contain(['OrdersLeft'])->func()->TIMESTAMPDIFF([
        //        'SECOND' => 'literal',
        //        'OrderHistory.created' => 'identifier',
        //        'order_id' => 'identifier'
        //    ])])->where(['status' => 'pending_manager_approval'])->order(['OrderHistory.id' => 'DESC']);}])->where(['Orders.is_deleted' => 0])->hydrate(false)->toArray();
        
        //$datas = $this->OrderHistory->find()->group()
        
        $this->loadModel('OrderHistory');
        if(!empty($filterSite)){
            $siteWhere = [
                'site_id' => $filterSite
            ];
            $siteWhereSql = " AND site_id = ".$filterSite;
        } else {
            $siteWhere = [
                'site_id IN' => array_keys($sitesArr)
            ];
            $siteWhereSql = " AND site_id IN ('".implode("', '",array_keys($sitesArr))."')";
        }


        $min_date = $this->OrderHistory->find()->select(['id','created'])->where($siteWhere)->first();
        $min_date = $min_date['created'];
        $query = $this->OrderHistory->find()->select(['id' => 'MAX(id)'])->where($siteWhere);
        $query1 = $this->OrderHistory->find()->select(['order_id'])->where($siteWhere);

        if(!empty($condition_history)){
            $query->Where(array('AND' => $condition_history));
            $query1->Where(array('AND' => $condition_history));
        }
        
        $query->Group(['site_id','status','order_id']);
        $query1->Group(['site_id']);
        $query1->where(['status'=>'shipped']);
        
        
    /*
        $orders = $this->OrderHistory->find()->contain(['OrdersLeft'])->Where(array('AND' => $condition_history))->where(['OrderHistory.id IN' => $query, 'OrderHistory.order_id IN' => $query1])->group(['OrderHistory.status','OrderHistory.order_id'])->order(['OrderHistory.order_id','OrderHistory.status'])->hydrate(false)->toArray();
        //pr($orders);
        //die();
        //pr($query);
        //die();
        //$stmt = $conn_history->execute('select * FROM order_history WHERE id IN (SELECT MAX(id) FROM order_history GROUP BY status,order_id) AND order_id IN (SELECT order_id from order_history where status = "shipped") GROUP BY status,order_id ORDER by order_id,status;');
        //$orders = $stmt ->fetchAll('assoc');
        $draft_order = [];
        $pending_manager_approval_time = array();
        $pending_wafer_service_approval_time = array();
        $generating_quotation_time = array();
        $pending_po_time = array();
        $pending_start_time = array();
        $entered_fab_time = array();
        $processing_time = array();
        $complete_processing_time = array();
        $pending_shipping_time = array();
        $shipped_time = array();
        
        $pending_manager_approval_time_sum= 0;
        $pending_wafer_service_approval_time_sum = 0;
        $generating_quotation_time_sum = 0;
        $pending_po_time_sum = 0;
        $pending_start_time_sum = 0;
        $entered_fab_time_sum = 0;
        $processing_time_sum = 0;
        $complete_processing_time_sum = 0;
        $pending_shipping_time_sum = 0;
        $shipped_time_sum = 0;
        
        $pending_manager_approval_count= 0;
        $pending_wafer_service_approval_count = 0;
        $generating_quotation_count = 0;
        $pending_po_count = 0;
        $pending_start_count = 0;
        $entered_fab_count = 0;
        $processing_count = 0;
        $complete_processing_count = 0;
        $pending_shipping_count = 0;
        $shipped_count = 0;
        
        //$max_date = '';
        
        $compareDate = array();
        if(!empty($orders)){
            //$max = count($orders);
            $maxid = array();
            foreach($orders as $k=>$order){
                //$min_date = $orders[0]['created'];
                if($order['status'] == 'draft_order'){
                    $draft_order[$order['order_id']]['created'] = $order['created']->i18nFormat();
                    $draft_order[$order['order_id']]['id'] = $order['id'];
                    $maxid[$order['order_id']] = $order['id'];
                    $compareDate[$order['order_id']] = $order['created']->i18nFormat();
                }
                if($order['status'] == 'pending_manager_approval'){
                    if(array_key_exists($order['order_id'], $maxid)){
                        if($order['id'] > $maxid[$order['order_id']]){
                            $pending_manager_approval_time[$order['order_id']]['created'] = $order['created']->i18nFormat();;
                            $pending_manager_approval_time[$order['order_id']]['comparedtime'] = (strtotime($order['created']->i18nFormat()) - strtotime($compareDate[$order['order_id']]))/ 60;
                            $pending_manager_approval_time[$order['order_id']]['id'] = $order['id'];
                            $maxid[$order['order_id']] = $order['id'];
                            $compareDate[$order['order_id']] = $order['created']->i18nFormat();
                            $pending_manager_approval_time_sum += (strtotime($order['created']->i18nFormat()) - strtotime($compareDate[$order['order_id']]))/ 60;
                            $pending_manager_approval_count++;
                        }
                    }else{
                        $pending_manager_approval_time[$order['order_id']]['created'] = $order['created']->i18nFormat();
                        $pending_manager_approval_time[$order['order_id']]['id'] = $order['id'];
                        $pending_manager_approval_time[$order['order_id']]['comparedtime'] = (strtotime($order['created']->i18nFormat()) - strtotime($order['orders']['created']))/ 60;
                        if($pending_manager_approval_time[$order['order_id']]['comparedtime'] != 0){
                            $pending_manager_approval_count++;
                        }
                        $pending_manager_approval_time_sum += (strtotime($order['created']->i18nFormat()) - strtotime($order['orders']['created']))/ 60;
                        $maxid[$order['order_id']] = $order['id'];
                        $compareDate[$order['order_id']] = $order['created']->i18nFormat();
                    }
                    
                }
                
                if($order['status'] == 'pending_wafer_service_approval'){
                    if(array_key_exists($order['order_id'], $maxid)){
                        if($order['id'] > $maxid[$order['order_id']]){
                            $pending_wafer_service_approval_time[$order['order_id']]['created'] = $order['created']->i18nFormat();
                            $pending_wafer_service_approval_time[$order['order_id']]['comparedtime'] = (strtotime($order['created']->i18nFormat()) - strtotime($compareDate[$order['order_id']]))/ 60;
                            $pending_wafer_service_approval_time[$order['order_id']]['id'] = $order['id'];
                            $pending_wafer_service_approval_time_sum += (strtotime($order['created']->i18nFormat()) - strtotime($compareDate[$order['order_id']]))/ 60;
                            $pending_wafer_service_approval_count++;
                            $maxid[$order['order_id']] = $order['id'];
                            $compareDate[$order['order_id']] = $order['created']->i18nFormat();
                        }
                    }else{
                        $pending_wafer_service_approval_time[$order['order_id']]['created'] = $order['created']->i18nFormat();
                        $pending_wafer_service_approval_time[$order['order_id']]['id'] = $order['id'];
                        $pending_wafer_service_approval_time[$order['order_id']]['comparedtime'] = (strtotime($order['created']->i18nFormat()) - strtotime($order['orders']['created']))/ 60;
                        if($pending_wafer_service_approval_time[$order['order_id']]['comparedtime'] != 0){
                            $pending_wafer_service_approval_count++;
                        }
                        
                        $pending_wafer_service_approval_time_sum += (strtotime($order['created']->i18nFormat()) - strtotime($order['orders']['created']))/ 60;
                        $maxid[$order['order_id']] = $order['id'];
                        $compareDate[$order['order_id']] = $order['created']->i18nFormat();
                    }

                }
                
                if($order['status'] == 'generating_quotation'){
                    if(array_key_exists($order['order_id'], $maxid)){
                        if($order['id'] > $maxid[$order['order_id']]){
                            $generating_quotation_time[$order['order_id']]['created'] = $order['created']->i18nFormat();
                            $generating_quotation_time[$order['order_id']]['comparedtime'] = (strtotime($order['created']->i18nFormat()) - strtotime($compareDate[$order['order_id']]))/ 60;
                            $generating_quotation_time_sum += (strtotime($order['created']->i18nFormat()) - strtotime($compareDate[$order['order_id']]))/ 60;
                            $generating_quotation_count++;
                            $generating_quotation_time[$order['order_id']]['id'] = $order['id'];
                            $maxid[$order['order_id']] = $order['id'];
                            $compareDate[$order['order_id']] = $order['created']->i18nFormat();
                        }
                    }else{
                        $generating_quotation_time[$order['order_id']]['created'] = $order['created']->i18nFormat();
                        $generating_quotation_time[$order['order_id']]['id'] = $order['id'];
                        $maxid[$order['order_id']] = $order['id'];
                        $compareDate[$order['order_id']] = $order['created']->i18nFormat();
                    }
                    
                }
                
                if($order['status'] == 'pending_po'){
                    if(array_key_exists($order['order_id'], $maxid)){
                        if($order['id'] > $maxid[$order['order_id']]){
                            $pending_po_time[$order['order_id']]['created'] = $order['created']->i18nFormat();
                            $pending_po_time[$order['order_id']]['comparedtime'] = (strtotime($order['created']->i18nFormat()) - strtotime($compareDate[$order['order_id']]))/ 60;
                            $pending_po_time_sum += (strtotime($order['created']->i18nFormat()) - strtotime($compareDate[$order['order_id']]))/ 60;
                            $pending_po_count++;
                            $pending_po_time[$order['order_id']]['id'] = $order['id'];
                            $maxid[$order['order_id']] = $order['id'];
                            $compareDate[$order['order_id']] = $order['created']->i18nFormat();
                        }
                    }else{
                        $pending_po_time[$order['order_id']]['created'] = $order['created']->i18nFormat();
                        $pending_po_time[$order['order_id']]['id'] = $order['id'];
                        $maxid[$order['order_id']] = $order['id'];
                        $compareDate[$order['order_id']] = $order['created']->i18nFormat();
                    }
                    
                    
                }
                
                if($order['status'] == 'pending_start'){
                    if(array_key_exists($order['order_id'], $maxid)){
                        if($order['id'] > $maxid[$order['order_id']]){
                            $pending_start_time[$order['order_id']]['created'] = $order['created']->i18nFormat();
                            $pending_start_time[$order['order_id']]['comparedtime'] = (strtotime($order['created']->i18nFormat()) - strtotime($compareDate[$order['order_id']]))/ 60;
                            $pending_start_time_sum += (strtotime($order['created']->i18nFormat()) - strtotime($compareDate[$order['order_id']]))/ 60;
                            $pending_start_count++;
                            $pending_start_time[$order['order_id']]['id'] = $order['id'];
                            $maxid[$order['order_id']] = $order['id'];
                            $compareDate[$order['order_id']] = $order['created']->i18nFormat();
                        }
                    }else{
                        $pending_start_time[$order['order_id']]['created'] = $order['created']->i18nFormat();
                        $pending_start_time[$order['order_id']]['id'] = $order['id'];
                        $maxid[$order['order_id']] = $order['id'];
                        $compareDate[$order['order_id']] = $order['created']->i18nFormat();
                    }
                    
                }
                
                if($order['status'] == 'entered_fab'){
                    if(array_key_exists($order['order_id'], $maxid)){
                        if($order['id'] > $maxid[$order['order_id']]){
                            $entered_fab_time[$order['order_id']]['created'] = $order['created']->i18nFormat();
                            $entered_fab_time[$order['order_id']]['comparedtime'] = (strtotime($order['created']->i18nFormat()) - strtotime($compareDate[$order['order_id']]))/ 60;
                            $entered_fab_time_sum += (strtotime($order['created']->i18nFormat()) - strtotime($compareDate[$order['order_id']]))/ 60;
                            $entered_fab_count++;
                            $entered_fab_time[$order['order_id']]['id'] = $order['id'];
                            $maxid[$order['order_id']] = $order['id'];
                            $compareDate[$order['order_id']] = $order['created']->i18nFormat();
                        }
                    }else{
                        $entered_fab_time[$order['order_id']]['created'] = $order['created']->i18nFormat();
                        $entered_fab_time[$order['order_id']]['id'] = $order['id'];
                        $maxid[$order['order_id']] = $order['id'];
                        $compareDate[$order['order_id']] = $order['created']->i18nFormat();
                    }
                    
                }
                
                if($order['status'] == 'processing'){
                    if(array_key_exists($order['order_id'], $maxid)){
                        if($order['id'] > $maxid[$order['order_id']]){
                            $processing_time[$order['order_id']]['created'] = $order['created']->i18nFormat();
                            $processing_time[$order['order_id']]['comparedtime'] = (strtotime($order['created']->i18nFormat()) - strtotime($compareDate[$order['order_id']]))/ 60;
                            $processing_time_sum += (strtotime($order['created']->i18nFormat()) - strtotime($compareDate[$order['order_id']]))/ 60;
                            $processing_count++;
                            $processing_time[$order['order_id']]['id'] = $order['id'];
                            $maxid[$order['order_id']] = $order['id'];
                            $compareDate[$order['order_id']] = $order['created']->i18nFormat();
                        }
                    }else{
                        $processing_time[$order['order_id']]['created'] = $order['created']->i18nFormat();
                        $processing_time[$order['order_id']]['id'] = $order['id'];
                        $maxid[$order['order_id']] = $order['id'];
                        $compareDate[$order['order_id']] = $order['created']->i18nFormat();
                    }
                    
                }
                
                if($order['status'] == 'complete_processing'){
                    if(array_key_exists($order['order_id'], $maxid)){
                        if($order['id'] > $maxid[$order['order_id']]){
                            $complete_processing_time[$order['order_id']]['created'] = $order['created']->i18nFormat();
                            $complete_processing_time[$order['order_id']]['comparedtime'] = (strtotime($order['created']->i18nFormat()) - strtotime($compareDate[$order['order_id']]))/ 60;
                            $complete_processing_time_sum += (strtotime($order['created']->i18nFormat()) - strtotime($compareDate[$order['order_id']]))/ 60;
                            $complete_processing_count++;
                            $complete_processing_time[$order['order_id']]['id'] = $order['id'];
                            $maxid[$order['order_id']] = $order['id'];
                            $compareDate[$order['order_id']] = $order['created']->i18nFormat();
                        }
                    }else{
                        $complete_processing_time[$order['order_id']]['created'] = $order['created']->i18nFormat();
                        //$generating_quotation_time[$order['order_id']]['comparedtime'] = (strtotime($order['created']->i18nFormat()) - strtotime($compareDate[$order['order_id']]))/ 60;
                            
                        $complete_processing_time[$order['order_id']]['id'] = $order['id'];
                        $maxid[$order['order_id']] = $order['id'];
                        $compareDate[$order['order_id']] = $order['created']->i18nFormat();
                    }
                    
                }
                //pr($maxid);
                if($order['status'] == 'pending_shipping'){
                    if(array_key_exists($order['order_id'], $maxid)){
                        if($order['id'] > $maxid[$order['order_id']]){
                            $pending_shipping_time[$order['order_id']]['created'] = $order['created']->i18nFormat();
                            $pending_shipping_time[$order['order_id']]['comparedtime'] = (strtotime($order['created']->i18nFormat()) - strtotime($compareDate[$order['order_id']]))/ 60;
                            $pending_shipping_time_sum += (strtotime($order['created']->i18nFormat()) - strtotime($compareDate[$order['order_id']]))/ 60;
                            $pending_shipping_count++;
                            $pending_shipping_time[$order['order_id']]['id'] = $order['id'];
                            $maxid[$order['order_id']] = $order['id'];
                            $compareDate[$order['order_id']] = $order['created']->i18nFormat();
                        }
                    }else{
                        $pending_shipping_time[$order['order_id']]['created'] = $order['created']->i18nFormat();
                        $pending_shipping_time[$order['order_id']]['id'] = $order['id'];
                        $maxid[$order['order_id']] = $order['id'];
                        $compareDate[$order['order_id']] = $order['created']->i18nFormat();
                    }
                    
                }
                
                if($order['status'] == 'shipped'){
                    if(array_key_exists($order['order_id'], $maxid)){
                        if($order['id'] > $maxid[$order['order_id']]){
                            $shipped_time[$order['order_id']]['created'] = $order['created']->i18nFormat();
                            $shipped_time[$order['order_id']]['comparedtime'] = (strtotime($order['created']->i18nFormat()) - strtotime($compareDate[$order['order_id']]))/ 60;
                            $shipped_time_sum += (strtotime($order['created']->i18nFormat()) - strtotime($compareDate[$order['order_id']]))/ 60;
                            $shipped_count++;
                            $shipped_time[$order['order_id']]['id'] = $order['id'];
                            $maxid[$order['order_id']] = $order['id'];
                            $compareDate[$order['order_id']] = $order['created']->i18nFormat();
                        }
                    }else{
                        $shipped_time[$order['order_id']]['created'] = $order['created']->i18nFormat();
                        $shipped_time[$order['order_id']]['id'] = $order['id'];
                        $maxid[$order['order_id']] = $order['id'];
                        $compareDate[$order['order_id']] = $order['created']->i18nFormat();
                    }
                    
                }
                
                
            }
        }
        
        // pr($draft_order);
        // pr($pending_manager_approval_time);
        // echo $pending_manager_approval_count;
        // pr($pending_wafer_service_approval_time);
        // echo $pending_wafer_service_approval_count;
        // pr($generating_quotation_time);
        // echo $generating_quotation_count;
        // pr($pending_po_time);
        // echo $pending_po_count;
        // pr($pending_start_time);
        // echo $pending_start_count;
        // pr($entered_fab_time);
        // echo $entered_fab_count;
        // pr($processing_time);
        // echo $processing_count;
        // pr($complete_processing_time);
        // echo $complete_processing_count;
        // pr($pending_shipping_time);
        // echo $pending_shipping_count;
        // pr($shipped_time);
        // echo $shipped_count;
        
        // echo count($orders);
        // pr($orders);
        
        $averageOrderCompleteTime = 0;
        $pending_manager_approval_time_average = '';
        if(!empty($pending_manager_approval_time) && $pending_manager_approval_time_sum != 0){
            //$unit = count($pending_manager_approval_time);
            $unit = ($pending_manager_approval_count != 0 ? $pending_manager_approval_count : 1);
            //echo "<br>";
            //echo 
            $pending_manager_approval_time_average = round($pending_manager_approval_time_sum/$unit);
            //echo "<br9--";echo "<br>";
            $averageOrderCompleteTime +=  $pending_manager_approval_time_average;
        }
        $pending_wafer_service_approval_time_average = '';
        if(!empty($pending_wafer_service_approval_time) && $pending_wafer_service_approval_time_sum != 0){
            //$unit = count($pending_wafer_service_approval_time);
            $unit = ($pending_wafer_service_approval_count != 0 ? $pending_wafer_service_approval_count : 1);
            //echo "<br>";
            //echo 
            $pending_wafer_service_approval_time_average = round($pending_wafer_service_approval_time_sum/$unit);
            //echo "<br>8--";echo "<br>";
            $averageOrderCompleteTime += $pending_wafer_service_approval_time_average;
        }
        $generating_quotation_time_average = '';
        if(!empty($generating_quotation_time) && $generating_quotation_time_sum != 0){
            //$unit = count($generating_quotation_time);
            $unit = $generating_quotation_count;
            //echo "<br>";echo 
            $generating_quotation_time_average = round($generating_quotation_time_sum/$unit);
            //echo "<br>7--";echo "<br>";
            $averageOrderCompleteTime += $generating_quotation_time_average;
        }
        $pending_po_time_average = '';
        if(!empty($pending_po_time) && $pending_po_time_sum != 0){
            //$unit = count($pending_po_time);
            $unit = $pending_po_count;
            //echo "<br>";echo 
            $pending_po_time_average = round($pending_po_time_sum/$unit);
            //echo "<br>6--";echo "<br>";
            $averageOrderCompleteTime += $pending_po_time_average;
        }
        $pending_start_time_average = '';
        if(!empty($pending_start_time) && $pending_start_time_sum != 0){
            //$unit = count($pending_start_time);
            $unit = $pending_start_count;
            //echo "<br>";echo 
            $pending_start_time_average = round($pending_start_time_sum/$unit);
            //echo "<br>5--";echo "<br>";
            $averageOrderCompleteTime += $pending_start_time_average;
        }
        $entered_fab_time_average = '';
        if(!empty($entered_fab_time) && $entered_fab_time_sum != 0){
            $unit = $entered_fab_count;
            $entered_fab_time_average = round($entered_fab_time_sum/$unit);
            $averageOrderCompleteTime += $entered_fab_time_average;
        }
        $processing_time_average = '';
        if(!empty($processing_time) && $processing_time_sum != 0){
            $unit = $processing_count;
            $processing_time_average = round($processing_time_sum/$unit);
            $averageOrderCompleteTime += $processing_time_average;
        }
        $complete_processing_time_average = '';
        if(!empty($complete_processing_time) && $complete_processing_time_sum != 0){
            $unit = $complete_processing_count;
            $complete_processing_time_average = round($complete_processing_time_sum/$unit);
            $averageOrderCompleteTime += $complete_processing_time_average;
        }
        $pending_shipping_time_average = '';
        if(!empty($pending_shipping_time) && $pending_shipping_time_sum != 0){
            $unit = $pending_shipping_count;
            $pending_shipping_time_average = round($pending_shipping_time_sum/$unit);
            $averageOrderCompleteTime += $pending_shipping_time_average;
        }
        $shipped_time_average = '';
        if(!empty($shipped_time) && $shipped_time_sum != 0){
            $unit = $shipped_count;
            $shipped_time_average = round($shipped_time_sum/$unit);
            $averageOrderCompleteTime += $shipped_time_average;
        }
    */
        $ordersAvgHistory = $this->OrderHistory->find()->select(['site_id','status','average' => $this->OrderHistory->find()->func()->avg('time_diff'),'count' => $this->OrderHistory->find()->func()->count('*'),'status_time' => $this->OrderHistory->find()->func()->sum('time_diff')])->Where(array('AND' => $condition_history))->where(['OrderHistory.avg_inc_flag' => 1])->where($siteWhere)->group(['site_id','status'])->hydrate(false)->toArray();

        $averageOrderCompleteTime = array();
        $draft_order_time_average = array();
        $pending_manager_approval_time_average = array();
        $pending_wafer_service_approval_time_average = array();
        $customer_hold_time_average = array();
        $generating_quotation_time_average = array();
        $pending_po_time_average = array();
        $pending_start_time_average = array();
        $processing_time_average = array();
        $send_wafer_time_average = array();
        $complete_processing_time_average = array();
        $pending_shipping_time_average = array();
        $shipped_time_average = array();
        
        if($ordersAvgHistory){
            foreach($ordersAvgHistory as $ordersAvg){
                
                if($ordersAvg['status'] == "draft_order"){
                    $draft_order_time_average[$ordersAvg['site_id']] = round($ordersAvg['average']);
                    
                }
                if($ordersAvg['status'] == "pending_manager_approval"){
                    //echo $pending_manager_approval_time_average.'<br>';
                    //$pending_manager_approval_time_average = round($pending_manager_approval_time_sum/$unit);
                    $pending_manager_approval_time_average[$ordersAvg['site_id']] = round($ordersAvg['average']);
                    if(!isset($averageOrderCompleteTime[$ordersAvg['site_id']])){
                        $averageOrderCompleteTime[$ordersAvg['site_id']] = 0;
                    }
                    $averageOrderCompleteTime[$ordersAvg['site_id']] += $pending_manager_approval_time_average[$ordersAvg['site_id']];
                    //echo $pending_manager_approval_time_average.'<br>';
                }

                
                if($ordersAvg['status'] == "customer_hold"){     
                               
                    $customer_hold_time_average[$ordersAvg['site_id']] = round($ordersAvg['average']);

                    if(!isset($averageOrderCompleteTime[$ordersAvg['site_id']])){
                        $averageOrderCompleteTime[$ordersAvg['site_id']] = 0;
                    }
                    $averageOrderCompleteTime[$ordersAvg['site_id']] +=  $customer_hold_time_average[$ordersAvg['site_id']];
                    
                }
                if($ordersAvg['status'] == "pending_wafer_service_approval"){
                    //echo $pending_wafer_service_approval_time_average.'<br>';
                    $pending_wafer_service_approval_time_average[$ordersAvg['site_id']] = round($ordersAvg['average']);

                    if(!isset($averageOrderCompleteTime[$ordersAvg['site_id']])){
                        $averageOrderCompleteTime[$ordersAvg['site_id']] = 0;
                    }
                    $averageOrderCompleteTime[$ordersAvg['site_id']] +=  $pending_wafer_service_approval_time_average[$ordersAvg['site_id']];
                    //echo $pending_wafer_service_approval_time_average.'<br>';;
                }
                if($ordersAvg['status'] == "generating_quotation"){
                    
                    $generating_quotation_time_average[$ordersAvg['site_id']] = round($ordersAvg['average']);
                    if(!isset($averageOrderCompleteTime[$ordersAvg['site_id']])){
                        $averageOrderCompleteTime[$ordersAvg['site_id']] = 0;
                    }
                    $averageOrderCompleteTime[$ordersAvg['site_id']] += $generating_quotation_time_average[$ordersAvg['site_id']];
                    
                }
                if($ordersAvg['status'] == "pending_po"){
                    
                    $pending_po_time_average[$ordersAvg['site_id']] = round($ordersAvg['average']);
                    if(!isset($averageOrderCompleteTime[$ordersAvg['site_id']])){
                        $averageOrderCompleteTime[$ordersAvg['site_id']] = 0;
                    }
                    $averageOrderCompleteTime[$ordersAvg['site_id']] += $pending_po_time_average[$ordersAvg['site_id']];
                    
                }
                if($ordersAvg['status'] == "pending_start"){
                    
                    $pending_start_time_average[$ordersAvg['site_id']] = round($ordersAvg['average']);
                    if(!isset($averageOrderCompleteTime[$ordersAvg['site_id']])){
                        $averageOrderCompleteTime[$ordersAvg['site_id']] = 0;
                    }
                    $averageOrderCompleteTime[$ordersAvg['site_id']] += $pending_start_time_average[$ordersAvg['site_id']];
                    
                }
                if($ordersAvg['status'] == "processing"){
                    //echo $processing_time_average.'<br>';
                    $processing_time_average[$ordersAvg['site_id']] = round($ordersAvg['average']);
                    if(!isset($averageOrderCompleteTime[$ordersAvg['site_id']])){
                        $averageOrderCompleteTime[$ordersAvg['site_id']] = 0;
                    }
                    $averageOrderCompleteTime[$ordersAvg['site_id']] += $processing_time_average[$ordersAvg['site_id']];
                    //echo $processing_time_average.'<br>';;
                }
                
                if($ordersAvg['status'] == "send_wafer"){
                    //echo $processing_time_average.'<br>';
                    $send_wafer_time_average[$ordersAvg['site_id']] = round($ordersAvg['average']);
                    if(!isset($averageOrderCompleteTime[$ordersAvg['site_id']])){
                        $averageOrderCompleteTime[$ordersAvg['site_id']] = 0;
                    }
                    $averageOrderCompleteTime[$ordersAvg['site_id']] += $send_wafer_time_average[$ordersAvg['site_id']];
                    //echo $processing_time_average.'<br>';;
                }
                if($ordersAvg['status'] == "complete_processing"){
                    //echo $complete_processing_time_average.'<br>';
                    $complete_processing_time_average[$ordersAvg['site_id']] = round($ordersAvg['average']);
                    if(!isset($averageOrderCompleteTime[$ordersAvg['site_id']])){
                        $averageOrderCompleteTime[$ordersAvg['site_id']] = 0;
                    }
                    $averageOrderCompleteTime[$ordersAvg['site_id']] += $complete_processing_time_average[$ordersAvg['site_id']];
                    //echo $complete_processing_time_average.'<br>';;
                }
                if($ordersAvg['status'] == "pending_shipping"){
                    //echo $pending_shipping_time_average.'<br>';
                    $pending_shipping_time_average[$ordersAvg['site_id']] = round($ordersAvg['average']);
                    if(!isset($averageOrderCompleteTime[$ordersAvg['site_id']])){
                        $averageOrderCompleteTime[$ordersAvg['site_id']] = 0;
                    }
                    $averageOrderCompleteTime[$ordersAvg['site_id']] += $pending_shipping_time_average[$ordersAvg['site_id']];
                    //echo $pending_shipping_time_average.'<br>';;
                }
                if($ordersAvg['status'] == "shipped"){
                    //echo $shipped_time_average.'<br>';
                    $shipped_time_average[$ordersAvg['site_id']] = round($ordersAvg['average']);
                    if(!isset($averageOrderCompleteTime[$ordersAvg['site_id']])){
                        $averageOrderCompleteTime[$ordersAvg['site_id']] = 0;    
                    }
                    $averageOrderCompleteTime[$ordersAvg['site_id']] += $shipped_time_average[$ordersAvg['site_id']];
                    //echo $shipped_time_average.'<br>';;
                }
            }
        }
        $combined_order_for_status = Configure::read('status_all');
        $pending_order_for_status = Configure::read('pending_order_for_status_sort');
        $processing_order_for_status = Configure::read('processing_order_for_status_sort');
        $completed_order_for_status = Configure::read('completed_order_for_status_sort');
        $cancelled_order_for_status = Configure::read('cancelled_order_for_status_sort');
        $combined_order_for_status = $pending_order_for_status.','.$processing_order_for_status.','.$completed_order_for_status.','.$cancelled_order_for_status.',"denied_order"';
        $total_orders = $this->Orders->find()->select(['site_id','status','count' => $this->Orders->find()->func()->count('*')])->where(['is_deleted' => 0,'status !=' => 'cancelled_order'])->Where(array('AND' => $condition))->Where(array('OR' => $options))->where($siteWhere)->group(['site_id','status'])->order(['FIELD(status,'.$combined_order_for_status.') ASC'])->hydrate(false)->toArray();
        //pr($total_orders);
        $data = array();
        foreach($total_orders as $totalorders){
            if(!isset($data[$totalorders['site_id']]['total_orders']))
                $data[$totalorders['site_id']]['total_orders'] = 0;

            $data[$totalorders['site_id']]['total_orders'] += (int) $totalorders['count'];
            $data[$totalorders['site_id']][$totalorders['status']] = $totalorders['count'];
        }
        
        

        
        $current_user_id=$current_user['id'];
        $current_username=$current_user['first_name']." ".$current_user['last_name'];
        
        // For where engineer in charge is null 
        // $stmt = $conn->execute('SELECT  messages.*, users.first_name,users.last_name, orders.request_id, groups.name as groupname  FROM messages left join users on(users.id=messages.sender_id) left join orders on(orders.id=messages.order_id) left join groups on(groups.id=messages.group_id) where messages.order_id IN (select id from orders where created_by="'.$current_user_id.'" or engineer_in_charge = "'.$current_user_id.'" or engineer_in_charge IS NULL )   group by messages.order_id, messages.group_id order by messages.id desc limit 5');
        
        $stmt = $conn->execute('SELECT  messages.*, users.first_name,users.last_name, orders.request_id, groups.name as groupname  FROM messages left join users on(users.id=messages.sender_id) left join orders on(orders.id=messages.order_id) left join `groups` on(groups.id=messages.group_id) where messages.order_id IN (select id from orders where created_by="'.$current_user_id.'" or engineer_in_charge = "'.$current_user_id.'" '.$siteWhereSql.')   group by messages.order_id, messages.group_id order by messages.id desc limit 5');
        $messages = $stmt ->fetchAll('assoc');
        //************* conditions for getting replies and checking for group member
        foreach ($messages as $key => $value) {
            if($value['group_id']>0){
                $selectreplies = $conn->execute("SELECT  messages.*, users.first_name,users.last_name, orders.request_id, groups.name as groupname  FROM messages left join users on(users.id=messages.sender_id) left join orders on(orders.id=messages.order_id) left join `groups` on(groups.id=messages.group_id) where messages.id > '".$value['id']."' and messages.group_id='".$value['group_id']."' order by messages.id asc");
                $replies = $selectreplies ->fetchAll('assoc'); 
                $messages[$key]['replies']=$replies;

                $groupsstmt = $conn->execute("select id from `groups` where id='".$value['group_id']."' and json_search(members, 'one', '".$current_user_id."') is not null");
                $groupsresults = $groupsstmt ->fetch('assoc');
                if($groupsresults==false){
                    unset($messages[$key]);
                }
            }else
            {
                $selectreplies = $conn->execute("SELECT  messages.*, users.first_name,users.last_name, orders.request_id, groups.name as groupname  FROM messages left join users on(users.id=messages.sender_id) left join orders on(orders.id=messages.order_id) left join `groups` on(groups.id=messages.group_id) where messages.id > '".$value['id']."' and messages.group_id='0' and messages.order_id='".$value['order_id']."' order by messages.id asc");
                $replies = $selectreplies ->fetchAll('assoc'); 
                $messages[$key]['replies']=$replies;
            }
              # code...
        }
        // echo "<pre>";print_r($pending_wafer_service_approval_time_average);die;
        $messages = array_values($messages); //reindexing
        $this->set('messages', $messages);
        $this->set('current_user_id', $current_user_id);
        $this->set('current_username', $current_username);
        $this->set(compact('data','averageOrderCompleteTime','search_from','search_to','min_date','send_wafer_time_average','averageOrderCompleteTime','pending_manager_approval_time_average','customer_hold_time_average','pending_wafer_service_approval_time_average','generating_quotation_time_average','pending_po_time_average','pending_start_time_average','entered_fab_time_average','processing_time_average','complete_processing_time_average','pending_shipping_time_average','shipped_time_average', 'sitesArr', 'filterSite', 'current_user'));
    }


    public function messagereply($stackholders = null) {
        //Configure::write('debug', 4);
        if($this->view_only == 2){
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
            die;
        }
        $Messages = TableRegistry::get('Messages');
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $this->loadModel('Users');
        $this->loadModel('Orders');
        $this->loadModel('Messages');
        $message = $this->Messages->newEntity();
        $message->is_read=0;
        $message->status=0;
        $message->sender_id= $this->request->data('sender_id');
        $message->order_id=$this->request->data('order_id');
        $message->group_id= $this->request->data('group_id');
        $message->message= $this->request->data('message');
        // echo "<pre>";print_r($message);die;
        if ($msg = $this->Messages->save($message)) {            
            $this->send($msg,$message->order_id,$stackholders); // Mail Function
            echo 1;
        } else {
            //$x = $message->errors();print_r($x);
            echo 0;
        }
    }
        
    public function send($msg,$order_id,$stackholders = null){
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $this->loadModel('Messages');
        $this->loadModel('Users');
        $this->loadModel('Orders');
        if($this->view_only == 2){
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
            die;
        }
        $latest_id = $msg->id;
        $msgDetail = $this->Messages->find('all', ['contain' => ['Users']])->where(['Messages.id' => $latest_id])->first();
        //$result = $this->latestMessageAppend($msgDetail);
        if($msg->group_id != 0){

            $this->loadModel('Groups');
            $msgDetail = $this->Groups->find('all')->where(['Groups.id' => $msg->group_id])->first();
            $membersid = json_decode($msgDetail->members);
            $senderid = $msg->sender_id;
            if (($key = array_search($senderid, $membersid)) !== false) {
                unset($membersid[$key]);
            }

            foreach($membersid as $emaildata)
            {
                $userdata = $this->Users->find('all')->where(['Users.id' => $emaildata])->first();   
                $email_arr[] = $userdata->email;
            }

            if($stackholders){
                $order_stakeholders = $this->Orders->find()->select(['stackholders' => 'Orders.stakeholders'])->where(['id' => $order_id])->hydrate(false)->first();                        
                if(!empty($order_stakeholders)){
                    $stack_email_arr = explode(',',$order_stakeholders['stackholders']);
                    foreach($stack_email_arr as $emaildata){
                        $email_arr[] = $emaildata;
                    }
                }                      
            }

            if(!empty($email_arr)){
                $this->sendEmailNotification($email_arr,$msg->message,$order_id,$msg->sender_id,$msg->group_id);
            }                

        }else{

            $email_arr[] = $this->emailBasedOnRole($order_id);

            if($stackholders){
                $order_stakeholders = $this->Orders->find()->select(['stackholders' => 'Orders.stakeholders'])->where(['id' => $order_id])->hydrate(false)->first();                        
                if(!empty($order_stakeholders['stackholders'])){
                    $stack_email_arr = explode(',',$order_stakeholders['stackholders']);
                    foreach($stack_email_arr as $emaildata){
                        $email_arr[] = $emaildata;
                    }                           
                }                      
            }

            if(!empty($email_arr)){
                $this->sendEmailNotification($email_arr,$msg->message,$order_id,$msg->sender_id);
            }                
        }            

    }
                
    public function emailBasedOnRole($orderid){
        $currentUser = $this->Auth->user();
        $this->loadModel('Users');
        $this->loadModel('Orders');
        $userrole = $currentUser['user_role_id'];
        $orderdata = $this->Orders->get($orderid);
        if($userrole != 3){
            $userid = $orderdata->created_by;
            $useremail = $this->Users->get($userid);
            return $useremail->email;
        }
        else
        {
            if(!empty($orderdata->engineer_in_charge))
            {
                $useremail = $this->Users->get($orderdata->engineer_in_charge);
                return $useremail->email;
            }
            else
            {
                return 'david.Rosenthal@us.tel.com';
                //return 'wesley.sherow@us.tel.com';
            }
        }

    }
        
        
    public function sendEmailNotification($email_arr,$msg,$orderid,$senderid,$groupId = null){
        $site_url = Configure::read('site_url');
        $login_link =  Router::url(['controller' => 'users', 'action' => 'login'], TRUE);      

        //pr($email_arr); pr($msg); pr($orderid); pr($senderid); die;

        $this->loadModel('Users');
        $this->loadModel('Orders');
        $this->loadModel('Messages');
        $group = '';
        if($groupId){
            $messages = $this->Messages->find()->where(['order_id' => $orderid,'group_id' => $groupId])->order(['id' => 'desc'])->limit(10)->hydrate(false)->toArray();
            $group = '(Group)';                
        }else{
            $messages = $this->Messages->find()->where(['order_id' => $orderid])->order(['id' => 'desc'])->limit(10)->hydrate(false)->toArray();
        }        


        $all_messages = [];
        foreach($messages as $k => $message){
            $date = date('y-m-d-h-i-s');
            $middle = strtotime($message['created_on']);             // returns bool(false)

            $new_date = date('d-M-Y', $middle);
            $time = date('h:ia', $middle);
            $userdata = $this->Users->find('all')->where(['Users.id' => $message['sender_id']])->first();
            $all_messages[$k]['message'] = $message['message'];
            $all_messages[$k]['senderName'] = $userdata->first_name." ".$userdata->last_name;
            $all_messages[$k]['date'] = $new_date;
            $all_messages[$k]['time'] = $time;
        }

        $orderdata = $this->Orders->get($orderid);
        $order_requestid = $orderdata->request_id;
        $userdata = $this->Users->find('all')->where(['Users.id' => $senderid])->first();   
        $userwithmsg = $userdata->first_name." ".$userdata->last_name.":".$msg;
        $filter_subject = 'Global Wafer Service Order Number: ' . $order_requestid . $group .' Messages';
        $template = 'message_tempate';

        //$new_array[] = '';
        //$new_array[] = '';

        foreach($email_arr as $email_ar){
            $order_link =  Router::url(['controller' => 'orders', 'action' => 'edit','?' => ['email' => $email_ar],$orderid,'chatarea'],TRUE);
            $variables = array('userwithmsg' => $all_messages,'login_link' => $login_link,'order_link' => $order_link, 'site_url' => $site_url);
            $to = $email_ar;        
            $return = $this->Custom->sendEmail($template, $to, $variables, $filter_subject);

        }
    }
    
    public function getlatestmessage(){ 
        ob_start();
        Configure::write('debug',0);
        //Configure::write('debug', 4);
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $id= $this->request->data('id');
        $conn = ConnectionManager::get('default');
        $current_user = $this->Auth->user();
        $this->loadModel('Users');
        $siteurl = Router::url('/', true);
          $site_url = Configure::read('site_url');

        $current_user_id = $current_user['id'];
        /*  $stmt = $conn->execute('SELECT messages.*, users.first_name,users.last_name, orders.request_id FROM messages left join users on(users.id=messages.sender_id) left join orders on(orders.id=messages.order_id) where messages.order_id IN (select id from orders where created_by="'.$current_user_id.'") and messages.id > "'.$id.'" and messages.id=(select MIN(a.id) from messages as a where messages.order_id=a.order_id)  group by messages.group_id  order by messages.id desc limit 5');*/
        $stmt = $conn->execute('SELECT  messages.*, users.first_name,users.last_name, orders.request_id, groups.name as groupname  FROM messages left join users on(users.id=messages.sender_id) left join orders on(orders.id=messages.order_id) left join `groups` on(groups.id=messages.group_id) where messages.order_id IN (select id from orders where created_by="'.$current_user_id.'" or engineer_in_charge = "'.$current_user_id.'")   group by messages.order_id, messages.group_id order by messages.id desc limit 5');
        $messages = $stmt ->fetchAll('assoc');



      //*********** conditions for getting replies and checking for group member
        foreach ($messages as $key => $value) {
            if($value['group_id']>0){ 
                $selectreplies = $conn->execute("SELECT  messages.*, users.first_name,users.last_name, orders.request_id, groups.name as groupname  FROM messages left join users on(users.id=messages.sender_id) left join orders on(orders.id=messages.order_id) left join `groups` on(groups.id=messages.group_id) where messages.id > '".$value['id']."' and  messages.group_id='".$value['group_id']."' order by messages.id asc");
                $replies = $selectreplies ->fetchAll('assoc'); 
                $messages[$key]['replies']=$replies;

                $groupsstmt = $conn->execute("select id from `groups` where id='".$value['group_id']."' and json_search(members, 'one', '".$current_user_id."') is not null");
                $groupsresults = $groupsstmt ->fetch('assoc');
                if($groupsresults==false){
                    unset($messages[$key]);
                }
            }else{
                $selectreplies = $conn->execute("SELECT  messages.*, users.first_name,users.last_name, orders.request_id, groups.name as groupname  FROM messages left join users on(users.id=messages.sender_id) left join orders on(orders.id=messages.order_id) left join`groups` on(groups.id=messages.group_id) where messages.id > '".$value['id']."' and messages.group_id='0' and messages.order_id='".$value['order_id']."' order by messages.id asc");
                $replies = $selectreplies ->fetchAll('assoc'); 
                $messages[$key]['replies']=$replies;
            }
          # code...
        }

        foreach ($messages as $key => $value) {  
            $date=explode(" ", $value['created_on']);  ?>
          <div id="<?php echo $value['id']; ?>" class="chat-div" <?php if($current_user_id==$value['sender_id']) echo 'style="background: #0077a2"'; else echo 'style="background: #00a9e0"'; ?>>
            <div class="chat-box-single-line">
              <abbr class="timestamp"><?php echo date('d F, Y', strtotime($date[0])); ?></abbr>
            </div>
            <!-- Message. Default to the left -->
            <div class="direct-chat-msg doted-border">
                <script src="<?php echo $site_url;?>js/jdenticon1.8.0.js"></script>
                <?php
                
                $sender_user = $this->Users->find()->where(['id' => $value['sender_id']])->hydrate(false)->toArray();
                 
               if (isset($sender_user[0]['profile_picture']) && !empty($sender_user[0]['profile_picture'])) {

                    $filename = $siteurl . 'img/uploads/profile/' . $sender_user[0]['profile_picture'];
                    
                    if(file_exists(WWW_ROOT . 'img/uploads/profile/' .$sender_user[0]['profile_picture'])){
                    echo '<img src="'.$filename.'" width="48">';
                    }
                    else {
                    ?>
                    <canvas width="48" height="48" data-jdenticon-value="<?= $sender_user[0]['first_name'] . " " . $sender_user[0]['last_name'] ?>"></canvas>
                    <?php                                                   
                    }
                }
                else
                {
            
                   ?>
            <canvas width="48" height="48" data-jdenticon-value="<?= $sender_user[0]['first_name'] . " " . $sender_user[0]['last_name'] ?>"></canvas>
            <?php       
                }
             ?>
                <!--img height="30px" width="30px" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAADIAAAAyCAYAAAAeP4ixAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAAJcEhZcwAADsMAAA7DAcdvqGQAAASuSURBVGhD7ZpZyFdFGIe/yooWCi1B224iKMMMEyIsBAlaoJWiRXKBjEJaIKKrumhRW4iCsqK6iCIioohWumghKgLLiIQuMrXCNtvLitbnOTUwHM//nJn5L1/K94MHnf85M+c9Z7b3fecbm9B2rANhIdwDL8En8C38Db/BN/A+PAHXw/GwG/wvNAUuhdWgwblsgYfhBNgBRq59YSX8AMGor+Fx8MXmwwGwByiNnAyHw5lwI7wJf0Co/y6cBSORBl0IX4EP/wuegdNgZ8jVfnA1rIfwQg7Lw2Bo2gc0OjzwaZgFg5AfYTFsAtv+BS6CgetQ2AA+5DM4FVK1O+z47387tRfcCfa0z7oPdoKBaA5sBht+BaZBLzn0ToK7YS38CNYTV7EH4Qjo0unwPVjvKdgF+tIM+BJs8FFoa1ADncDB8F64FF8BLhhtOhLsfev47OKecU58DDb0CLQ1ZK99B7HBXfwKy6Gt3UMgfMhb/CFXDpEwsV+Gtp5wLwlfroQHoE1Hg5PfeXOKP+RoKfiQz6FtTih36bpxuRwHbboEvM/ecT9KkmM3TO6U1elDiI0q4SHo0rPgvS4kSboJrOA+0SU3tNigUlzRunQwOMR+B+dOqxzvLpmOx5n+0KFjoMmwXP6EFM/APcb7u+bV2GXgjSm9oY6F2KB+2Bu6dBDYI/ZM6/1vg42mrg6DehGNmwQpCnPFBalRvq03ONFTHUCdu9igUj6CVJ0H1vGFGqXT5g2PVaU0+RXd2GKjSngRUuWq6pwyhGj84PeCjS6rSulaA3XDcrkBcvQeWG92VarpVfDivKqULr9mbFQJF0COdJms5zDbSp+CF/evSmnyXrs5NqqE1FUy6Dqw3jVVqaYQtuYkBI6C2KBS3oEchW3i1qpUkxfcCHM0FWKDSjGzkqMlYL1VVakm13Iv5uoNiI0qwTRSjgyDrXdXVaopxBOGmzkybg8xQwn2Rm7QdCVYd0VVqsnQ1ItGhbnyi8bGpeLH2xVydTtY//KqVJMrhxdzEgtB+j0hq5hD49BIUHBTTq5KNbkpeTF3cwoyPxUb2YVetkm8XBm9hqFsmnYrmbb04utVKV+6KzkT35WnRIYX1l9XlRq0J/wMpjGn+0OBUveVt6BU14JtmCzvKdMu3uSqUKLwtboofRGH1QdgG+aXe+pE8Cbd6tT4IFZqxKjTVyInt/W1rzV76RuHZXiRP2QqZDu6MAmuV5AjbQtz0Ix/p84Fb9aJdN6kyL3gKjAEjQ1uw0MfI8xUnQ/WM2mY5A/65q+Ble7whxaZ3L4NQvqoBA+JLoa2GNxgKmTqfaFkubt7mtSU3fOB+jqD8LFiwumVR3Lx+PfDhqznc/+Vs2SkaGXdCFcjX0DfJj6lGhYOu7NB+Ux/+wK6sp49dT/YiPMlBF6jxDjFf83gz4VimbwOfs144QZ9DvQtX+ZJaHrIsLEnBnpAarxwMzQ9bFg4J/oaTm06AzxqaHrwIHkeTJAPVa7pOmwhNB4kGyE3NdS3TJe6qrn+NxmVg2csRnvj+icdHkX4RwQvwE/QZGgTHnd7aKMXm3p8PTLpMZvGXAAmzwxlTcWKroxf3VA6Jwk4oW1QY2P/ANttdsxdJ2yfAAAAAElFTkSuQmCC"-->
             <div class="usermessages" style="margin-top: -28px">
               <div class="direct-chat-info clearfix">
                <span class="direct-chat-name pull-left"><?php 

                 if($current_user_id==$value['sender_id'])  
                   echo "You";
                 else 
                  echo $value['first_name']." ".$value['last_name']; 

                echo " (".$value['request_id'].")"; echo ($value['group_id']>0) ? '@Group' : '';
                ?></span>
              </div>

              <div class="direct-chat-text">
                <?php echo $value['message']; ?>

                <i title="reply" orderid="<?php echo $value['order_id']; ?>" senderid="<?php echo $current_user_id; ?>" groupid="<?php echo $value['group_id']; ?>" messageid="<?php echo $value['id']; ?>" style="cursor:pointer;" class="fa fa-reply fa-2x replybtn" ></i>
              </div>

              <?php foreach ($value['replies'] as $replieskey => $repliesvalue) {  $datereplies=explode(" ", $repliesvalue['created_on']);  ?>  
              <div id ="reply-<?php echo $repliesvalue['id']; ?>" class="direct-chat-text-replies">
                <?php  echo "<b>".$repliesvalue['first_name']." ".$repliesvalue['last_name']."</b> :- ";  echo $repliesvalue['message'];
                //echo "<br><small><i>".date('h:i A', strtotime($datereplies[1]))." ".date('d F, Y', strtotime($datereplies[0]))."</small></i>";
                ?>
              </div>   
              <?php } ?>
            </div>
            <div class="direct-chat-info clearfix">
              <span class="direct-chat-timestamp pull-right"><?php echo date('h:i A', strtotime($date[1])); ?></span>

            </div>
            <div class="direct-chat-info clearfix">
            </div>
            <!-- /.direct-chat-text -->
          </div>
          <!-- /.direct-chat-msg -->
        </div>
        <?php }
        if(count($messages)<1)
        {
          echo 0;
        }

      }
      
      public function testing()
      {
        $this->loadModel('Users');
        $articles = $orders = $this->paginate($this->Users);
        $this->set(compact('articles'));
      }

      public function emailTest()
      {
        $email = new Email('default');
        //$email->from(['wesley.sherow@us.tel.com' => 'World Wafer Web'])
        $email->from(['david.rosenthal@us.tel.com' => 'World Wafer Web'])    
        ->to('david.rosenthal@us.tel.com')
        //->to('wesley.sherow@us.tel.com')
        ->subject('Testing SMTP')
        ->send('This message for testing STMP configration, please reply to dnitesh@teqmavens.com if you got this message. Thanks.');
        if (!$this->Email->send()) {
          CakeLog::write('debug', $this->Email->smtpError);
        } else {
          echo "message sent";
        }
        exit;
      }

      public function test()
      {
        $a =array(0,22,23,57,123);
        pr(array_slice($a,1));
        exit;
      }
      /* Function for update avg time taken by order accoring to status within order_history database */
      public function updateHistoryAvgFlag(){
          die();
            $this->autoRender = false;
            $this->viewBuilder()->layout(false);
            $this->OrderHistory = TableRegistry::get('OrderHistory');
            $allData = $this->OrderHistory->find()->select(['id','order_id','status','created','time_for_avg'])->hydrate(false)->toArray();
            $orderArray = array();
            $status = Configure::read('status_index');
            //pr($status);
            foreach($allData as $k => $data){
                //pr($data);
                $statusIndex = array_search($data['status'], $status);
                $time_for_avg = $data['time_for_avg'];
                if(isset($orderArray[$data['order_id']]['index'])){
                    if($orderArray[$data['order_id']]['index'] > $statusIndex){
                        $orderData = $orderArray[$data['order_id']];
                        //echo $statusIndex;
                        //pr($orderData);
                        $i = 1;
                        
                        foreach($orderData as $m => $orders){
                            
                            //echo $m.'-------'.$statusIndex.'<br>';
                            if($m != "index" && ($m > $statusIndex || $m == $statusIndex)){                                
                                if($i == 1){
                                    //pr($orderData[$m]);
                                    $time_for_avg = $orderData[$m][2];
                                }
                                //pr($orders[0]);
                                //echo '----------';
                                //echo $m.'---inside----'.$statusIndex.'<br>';
                                unset($orderArray[$data['order_id']][$m]);
                                $i++;
                            }
                            
                        }
                        //echo "---------------";
                        //pr($orderData);
                    }
                }
                $orderArray[$data['order_id']]['index'] = $statusIndex;                    
                if(!isset($orderArray[$data['order_id']][$statusIndex])){
                    $orderArray[$data['order_id']][$statusIndex][] = $data['id'];
                    $orderArray[$data['order_id']][$statusIndex][] = $data['created'];
                    $orderArray[$data['order_id']][$statusIndex][] = $time_for_avg;
                }
                //$orderArray[$data['order_id']][$statusIndex][] = $data['id'];
                //$orderArray[$data['order_id']][$statusIndex][] = $data['created']->i18nFormat();
            }
            $avg_inc_flag = 1;
            $defaultTable = "OrderHistory";
            $connection = ConnectionManager::get('default_history');
            $this->$defaultTable = TableRegistry::get($defaultTable);
            $this->$defaultTable->setConnection($connection);
            //pr($orderArray);
            if($orderArray){
                foreach($orderArray as $j => $orders){
                    unset($orders['index']);
                    $count = count($orders);                    
                    $orders = array_values(array_filter($orders));
                    
                    //echo '------------------------------------'.$j.'------------------------------------------------------------------------';
                    //pr($orders);
                    $l = 0;
                    
                    foreach($orders as $n => $orderss){
                        $timeDiff = 0;
                        if($l < $count - 1){
                            $timeDiff = (strtotime($orders[$l+1][2]->i18nFormat()) - strtotime($orderss[2]->i18nFormat()))/60 ;
                        }
                        $defaultTableData = $this->$defaultTable->get($orderss[0]);
                        $defaultTableData->time_diff = $timeDiff;
                        $defaultTableData->avg_inc_flag = $avg_inc_flag;
                        $defaultTableData->time_for_avg = $orderss[2];
                        //pr($defaultTableData);
                        if($this->$defaultTable->save($defaultTableData)){
                            echo "Done".'<br>';
                        }else{
                            echo "Error".'<br>';
                        };
                        //echo $timeDiff.'<br>';
                        $l++;
                    }
                }
            }
            die();
      }
      
    }