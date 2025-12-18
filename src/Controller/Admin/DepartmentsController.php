<?php

namespace App\Controller\Admin;
use Cake\Core\Configure;
use Cake\Event\Event;
use App\Controller\AppController;
use Cake\Datasource\ConnectionManager;
use Cake\ORM\TableRegistry;


use Cake\Network\Exception\NotFoundException;
use Cake\View\Exception\MissingTemplateException;
use Cake\Core\Exception\Exception;
use Cake\ORM\Entity;
use Cake\Filesystem\File;
use Cake\Filesystem\Folder;
// use PHPExcel;
// use PHPExcel_Writer_Excel2007;
// use PHPExcel_Worksheet_Drawing;
// use PHPExcel_Worksheet_PageSetup;
// use PHPExcel_Chart_DataSeries;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;

/**
 * Departments Controller
 *
 * @property \App\Model\Table\DepartmentsTable $Departments
 *
 * @method \App\Model\Entity\Department[] paginate($object = null, array $settings = [])
 */
class DepartmentsController extends AppController {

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
        'Custom',
        'History'
    );

    public function beforeFilter(Event $event) {
//        $queryArray = $this->request->query();
//        //pr($queryArray);
//        if($this->request->params['action'] == "index" && empty($queryArray)){
//            if($this->request->query){
//               $search_history = $this->request->session()->read('search_history');
//                $department_refer_url = '';
//                if(!empty($search_history)){
//                    if(isset($search_history['department_listing']) && !empty($search_history['department_listing'])){
//                        $department_refer_url = $search_history['department_listing'];
//                        //$this->redirect(['controller'=>'Departments','action' => 'index','?' => $department_refer_url]);
//                    }
//                } 
//            }            
//        };
        
        parent::beforeFilter($event);
        if(!$this->request->is('ajax')){
            $this->authCheckManual('departments_access');
        } 
        /* // move to common trait
        $user = $this->request->session()->read('Auth.User');
        if (!in_array($user['user_role_id'], Configure::read('departments_access'))) {
            //$this->redirect(['controller' => 'dashboard', 'action' => 'index']);
            $this->redirect(['controller'=>'NewsAnnouncements','action' => 'index']);
        }*/
    }

    public function index() {
        
        $this->loadModel('BusinessUnits');
        $users = $this->Auth->user();
        $getstatus = array('0' => 'Active', '1' => 'Inactive', "3" => "Suggested",'2' => 'Select All');
        $searchdepartments = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'abbreviated_name'])->where(['Departments.status' => 0]);
        $searchdepartments = $searchdepartments->hydrate(false)->toArray();
        $businessUnits = array();
        /*if ($users['user_role_id'] == 5) {
            $businessUnits = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['status' => 0]);
        }else{
            $businessUnits = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['id' => $users['business_unit'], 'status' => 0]);
        }*/
        $businessUnits = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'abbreviated_name'])->where(['BusinessUnits.status' => 0])->order(['BusinessUnits.abbreviated_name' => 'asc']);
        $businessUnits = $businessUnits->hydrate(false)->toArray();
        
        $queryArray = $this->request->query();
        $session = $this->request->session();
        if(!empty($queryArray)){            
            $session->write('search_history.department_listing', $queryArray);
        }else{
            $session->delete('search_history.department_listing');
        }
        
        /*if($users['user_role_id'] == 5) {
            $condition = ['Departments.status IN' => [0, 1,3]];
        }else{
           $condition = ['Departments.status IN' => [0, 1], 'Departments.business_unit_id' => $users['business_unit']]; 
        }*/
        
        $condition = ['Departments.status IN' => [0, 1,3]];
        //pr($this->request->query);
        $searchstatus = 0; //default
        if ($this->request->query('status') || ($this->request->query('status') == '0')) {
            $searchstatus = $this->request->query('status');
            if($searchstatus == 2){
                $departmentCondition['Departments.status !='] = $searchstatus;
            }else{
                $departmentCondition['Departments.status'] = $searchstatus;
            }
        }
         
        if ($this->request->query('business_unit') || ($this->request->query('business_unit') == '0')) {
            $searchbusinessunit = $this->request->query('business_unit');
            $departmentCondition['Departments.business_unit_id'] = $searchbusinessunit;
            $condition['Departments.business_unit_id'] = $searchbusinessunit;
            $sortedDepartments = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'abbreviated_name'])->where($departmentCondition);
//            $sortedDepartments = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'abbreviated_name'])->where(['Departments.business_unit_id' => $searchbusinessunit,'Departments.status !=' => 2]);
            $sortedDepartments = $sortedDepartments->hydrate(false)->toArray();
        }
        
        if (($this->request->query('status') || ($this->request->query('status') == '0')) && $this->request->query('business_unit')) {
            $searchstatus = $this->request->query('status');            
            if($searchstatus == 2){
                $condition['Departments.status !='] = $searchstatus;
            }else{
                $condition['Departments.status'] = $searchstatus;
            }
            //$condition['Departments.status'] = $searchstatus;
        }
        /** department search filter chahat */
        if (($this->request->query('department') || ($this->request->query('department') == '0')) && $this->request->query('business_unit')) {
            $searchdepartment = $this->request->query('department');
            $condition['Departments.id'] = $searchdepartment;
        }
        //print_r($condition); exit;
        $allDepartments = $this->Departments->find('all')
        ->select([
            'Departments.id',
            'Departments.name',
            'Departments.abbreviated_name',
            'Departments.status',
            'BusinessUnits.abbreviated_name',
            'has_merge' => '(select count(dm.id) from department_merge dm Left join order_request_ids ori on ori.merge_token = dm.identify_token  where dm.merged_dept_id = Departments.id AND dm.status != "2")',
            'new_dept_id' => '(select new_dept_id from department_merge dm join departments ON dm.new_dept_id = departments.id where dm.merged_dept_id = Departments.id AND dm.status != "2" ORDER BY dm.id DESC LIMIT 1 )',
            'new_dept_name' => '(select departments.abbreviated_name from department_merge dm join departments ON dm.new_dept_id = departments.id where dm.merged_dept_id = Departments.id AND dm.status != "2" ORDER BY dm.id DESC LIMIT 1 )'
        ])->contain(['BusinessUnits'])->where($condition)->order(['BusinessUnits.name' => 'ASC']);
        
        $this->paginate = [
            'maxLimit' => Configure::read('listing_rows'),
            'limit' => Configure::read('listing_rows'),
        ];
        $departments = $this->paginate($allDepartments);
        
        $this->loadModel('DepartmentHistory');
        $history_data = $this->DepartmentHistory->find('list',['keyField' => 'id','valueField'=>'department_id'])->select('department_id')->hydrate(false)->toArray();
        $department_history = array();
        if(!empty($history_data)){
            $valsCount = array_count_values($history_data);
            $department_history = array_unique($history_data);
        }
        $this->set(compact('departments', 'getstatus', 'businessUnits', 'searchbusinessunit', 'searchstatus','department_history','valsCount','searchdepartments','searchdepartment','sortedDepartments'));
        $this->set('_serialize', ['departments']);
    }
    
    public function departmentsExportNew(){
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);

        $user = $this->Auth->user();
        $user_role_id = $user['user_role_id'];
        $getstatus = array('0' => 'Active', '1' => 'Inactive', "3" => "Suggested");
        $access = Configure::read('export_menu_access');
        $condition = array();
        if (in_array($user_role_id, $access)) {
            $condition['Departments.status IN'] = [0,1,3];
            $allData = $this->Departments->find()->contain(['BusinessUnits'])->where($condition)->order(['Departments.id'=> 'ASC'])->hydrate(false)->toArray();
//            pr($allData);
//            die();

            /* To export Excel */
            $excel2 = new Spreadsheet();
            $excel2->getActiveSheet()->getStyle("A1:k1")->getFont()->setBold(true);
        
            foreach(range('B','K') as $columnID) {
                $excel2->getActiveSheet()->getColumnDimension($columnID)
                    ->setAutoSize(true);
            }
            
            $worksheet = $excel2->setActiveSheetIndex(0);
            
            $header = ['ID','Organization','Department','Abbreviated Name','Status', 'Sales Person Email','Ship Person Email','Purchase Person Email','Set Order Sequence Number','Ship From Address','Ship To Address'];
            $k = 0;
            for ($i = 1, $l = sizeof($header); $i <= $l; $i++) {
                $worksheet->setCellValueByColumnAndRow($i, 1, $header[$k]);
                $k++;
            }
    
            $i = 0;
            $j = 0;
     
            foreach ($allData as $k => $v) { 
                
                $worksheet->setCellValueByColumnAndRow($j + 1, ($i + 2), $v['id']);
                $worksheet->setCellValueByColumnAndRow($j + 2, ($i + 2), $v['business_unit']['name']);
                $worksheet->setCellValueByColumnAndRow($j + 3, ($i + 2), $v['name']);
                $worksheet->setCellValueByColumnAndRow($j + 4, ($i + 2), $v['abbreviated_name']);
                $worksheet->setCellValueByColumnAndRow($j + 5, ($i + 2), $getstatus[$v['status']]);
                $worksheet->setCellValueByColumnAndRow($j + 6, ($i + 2), $v['sales_person_email']);
                $worksheet->setCellValueByColumnAndRow($j + 7, ($i + 2), $v['ship_person_email']);
                $worksheet->setCellValueByColumnAndRow($j + 8, ($i + 2), $v['purchase_person_email']);
                $worksheet->setCellValueByColumnAndRow($j + 9, ($i + 2), $v['last_order_count']);
                $worksheet->setCellValueByColumnAndRow($j + 10, ($i + 2), $v['ship_from_address']);
                $worksheet->setCellValueByColumnAndRow($j + 11, ($i + 2), $v['ship_to_address']);
                $i++;
            }
       
            //$objWriter = \PHPExcel_IOFactory::createWriter($excel2, 'Excel2007');
            $objWriter = IOFactory::createWriter($excel2, 'Xlsx');
            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment;filename="DepartmentsExcel.xlsx"');
            header('Cache-Control: max-age=0');
            
            $objWriter->save('php://output');
    
            exit;

        }else{
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(['action' => 'index']);
        }
      //  $this->set(compact('allData','getstatus'));
        
    }
    public function departmentsExport(){
        $user = $this->Auth->user();
        $user_role_id = $user['user_role_id'];
        $getstatus = array('0' => 'Active', '1' => 'Inactive', "3" => "Suggested");
        $access = Configure::read('export_menu_access');
        $condition = array();
        if (in_array($user_role_id, $access)) {
            $condition['Departments.status IN'] = [0,1,3];
            $allData = $this->Departments->find()->contain(['BusinessUnits'])->where($condition)->order(['Departments.id'=> 'ASC'])->hydrate(false)->toArray();
//            pr($allData);
//            die();
        }else{
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(['action' => 'index']);
        }
        $this->set(compact('allData','getstatus'));
        
    }
    
    /**
     * View method
     *
     * @param string|null $id Department id.
     * @return \Cake\Http\Response|void
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null) {
        $department = $this->Departments->get($id, [
            'contain' => ['BusinessUnits']
        ]);

        $this->set('department', $department);
        $this->set('_serialize', ['department']);
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add() {
        $userid = $this->Auth->user('id');
        $organization = $this->loadModel('BusinessUnits');
        $department = $this->Departments->newEntity();
        $user = $this->request->session()->read('Auth.User');
        if ($this->request->is('post')) {
                if($this->view_only == 2){
                    $refer_url = $this->referer('/', true); 
                    return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
                }            
            $department = $this->Departments->patchEntity($department, $this->request->getData());
            $department->created_by = $userid;
            /*if ($user['user_role_id'] != 5) {
                $department->business_unit_id = $user['business_unit'];
            }*/
            $budetails = $this->BusinessUnits->get($department->business_unit_id);
            if(!empty($budetails->abbreviated_name))
            {
                $successor =  $budetails->abbreviated_name."-".$department->abbreviated_name;
            }
            else
            {
                $successor =  $department->abbreviated_name;
            }
            $department->successor_flag = $successor;
            $department->show_history = 1;
            $department->history_note = 'Add Department';
            $last_department = $this->Departments->save($department);
            if($last_department){                
                if ($last_department->id) {
                    // $modelArray = [];
                    // $historyData = $this->History->fetchHistoryData('Departments', $last_department->id, 'id', $modelArray);
                    // if ($historyData) {
                    //     $this->History->saveHistoryDatas($last_department->id, $historyData, 'DepartmentHistory', 'department_id');
                    // }
                    $this->Flash->success(__('The department has been saved.'));

                    return $this->redirect(['action' => 'index']);
                }
            }
            $this->Flash->error(__('The department could not be saved. Please, try again.'));
        }
        $businessUnits = array();
        /*if ($user['user_role_id'] == 5) {
            $businessUnits = $this->Departments->BusinessUnits->find('list')->where(['BusinessUnits.status' => 0]);
        }
        else{
            $businessUnits = $this->Departments->BusinessUnits->find('list')->where(['BusinessUnits.status' => 0]);
        }*/
        
        $businessUnits = $this->Departments->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'abbreviated_name'])->where(['BusinessUnits.status' => 0])->order(['BusinessUnits.abbreviated_name' => 'asc']);

        $this->set(compact('department', 'businessUnits','user'));
        $this->set('_serialize', ['department']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Department id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null) {
        $department = $this->Departments->get($id, [
            'contain' => ['BusinessUnits']
        ]);
        
        //$refer_url = $this->referer('/', true);    
        
        $refer_url = [];
        $search_history = $this->request->session()->read('search_history');
        if(!empty($search_history)){
            if(isset($search_history['department_listing']) && !empty($search_history['department_listing'])){
                $refer_url = $search_history['department_listing'];
            }
        }
        
        $oldabbr = $department->abbreviated_name;
        $user = $this->request->session()->read('Auth.User');
        $organization = $this->loadModel('BusinessUnits');
        $budetails = $this->BusinessUnits->get($department->business_unit_id);
        $oldsuccessor_flag = $department->successor_flag;

        if ($this->request->is(['patch', 'post', 'put'])) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
            }  
            //$refer_url = $this->request->getData('refer_url');
            $department = $this->Departments->patchEntity($department, $this->request->getData());
            $postdata = $this->request->getData();
            // print_r($postdata); die();
            $action = $postdata['action'];
            $department->modified_by = $user['id'];
            if($department->abbreviated_name != $oldabbr){
                if(!empty($budetails->abbreviated_name))
                {
                     if (strpos($department->abbreviated_name, "-") !== false) {
                         $department->successor_flag =  $department->abbreviated_name;
                     }
                     else
                     {
                         $department->successor_flag =  $budetails->abbreviated_name."-".$department->abbreviated_name;
                     }
                }
                else
                {
                    $department->successor_flag =  $department->abbreviated_name;
                }
                //    $count = $this->checkMaxRequestId($department->successor_flag);
                //    print_r($count); die();
                //    $department->last_order_count = ($count) ? $count : 0;
            }
            $department->count_change_note = null;
            $department->dept_merge_unmerge_id =null ;
            $department->show_history = 1;
            $department->history_note = 'Update Department';
            $last_department = $this->Departments->save($department);
            
            if ($last_department->id) {
                // $modelArray = [];
                // $historyData = $this->History->fetchHistoryData('Departments', $last_department->id, 'id', $modelArray);
                // if ($historyData) {
                //     $this->History->saveHistoryDatas($last_department->id, $historyData, 'DepartmentHistory', 'department_id');
                // }
                /** chahat- department work */
               if (($action == '1' || $action == '2') && $department->abbreviated_name != $oldabbr ){ 
                 $this->loadModel('Orders');
                if (!empty($id)) {
                    $orderdata = $this->Orders->find()->where(['Orders.department' => $id])->order(['Orders.created' => 'asc'])->hydrate(false)->toArray();
                    if(!empty($orderdata))
                    {
                        $i = 0;
                        foreach($orderdata as $odata)
                        {
                            $request_id = explode('-',$odata['request_id']);
                            $nameCount =  count($request_id);
                        /*    if($nameCount == 2){
                                $request_id[0] = $department->abbreviated_name; 
                                if($action == '1'){
                                    $last_count = str_pad($i + 1, 3, '0', STR_PAD_LEFT);
                                    $request_id[1] = $last_count; 
                                }
                            }else{
                                $request_id[1] = $department->abbreviated_name;
                                if($action == '1'){
                                    $last_count = str_pad($i + 1, 3, '0', STR_PAD_LEFT);
                                    $request_id[2] = $last_count; 
                                }
                            } */
                            // department name new work start 
                              if($nameCount == 2){
                                $request_id[0] = $department->abbreviated_name; 
                                if($action == '1'){
                                    $last_count = str_pad($i + 1, 3, '0', STR_PAD_LEFT);
                                    $request_id[1] = $last_count; 
                                }
                            }else{
                                if ((strpos($department->abbreviated_name, "-") !== false) && $nameCount == 3 ) {
                                $count_data = $request_id[2];
                                $request_id = array();
                                $request_id[0] = $department->abbreviated_name;
                                if($action == '1'){
                                    $last_count = str_pad($i + 1, 3, '0', STR_PAD_LEFT);
                                    $request_id[1] = $last_count; 

                                }
                                else
                                {
                                    $request_id[1] = $count_data; 
                                }
                            }
                            
                        
                            else {
                                $request_id[0] = $budetails->abbreviated_name;
                                $request_id[1] = $department->abbreviated_name;
                                if($action == '1'){
                                    $last_count = str_pad($i + 1, 3, '0', STR_PAD_LEFT);
                                    $request_id[2] = $last_count; 
                                }
                            }
                            }  // department name new work end
                            $data = implode('-',$request_id);
                            $data = rtrim($data,'-');
                        //    print_r($data); die();
                            $order = $this->Orders->get($odata['id']);
                            $updatedData = array('request_id' => $data);
                            $orders = $this->Orders->patchEntity($order, $updatedData);
                            $result = $this->Orders->save($orders);
                            if ($result)
                            {
                                // $modelArray = array('OrderLotDetails', 'WaferDetails', 'OrderDetails', 'RequiredDocuments', 'OrderNotes');
                                // $historyData = $this->History->fetchHistoryData('Orders',$order->id,'id',$modelArray);
                                // if($historyData){
                                // $this->History->saveHistoryData($order->id,$historyData,'OrderHistory','order_id');
                                // }
                            }
                            $i++;
                           }
                          
                    }
                    
                }
            }  
                //$this->History->departmentHistory($last_department->id);
                $this->Flash->success(__('The department has been saved.'));
                if($department->successor_flag !== $oldsuccessor_flag){
              //$this->updateRequest($oldsuccessor_flag, $department->successor_flag);
                }

                if($refer_url){                    
                    return $this->redirect(['action' => 'index','?' => $refer_url]);
                    //                    if($refer_url == '/'){
                    //                        return $this->redirect(['action' => 'index']);
                    //                    }else{
                    //                        return $this->redirect($refer_url);
                    //                    }
                }else{
                    return $this->redirect(['action' => 'index']);
                }
    
            }
            $this->Flash->error(__('The department could not be saved. Please, try again.'));
   
        }

        $businessUnits = array();
        /*if ($user['user_role_id'] == 5) {
            $businessUnits = $this->Departments->BusinessUnits->find('list')->where(['BusinessUnits.status' => 0]);
        }
        else{
            $businessUnits = $this->Departments->BusinessUnits->find('list')->where(['BusinessUnits.id' => $user['business_unit'],'BusinessUnits.status' => 0]);
        }*/
        
        $businessUnits = $this->Departments->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'abbreviated_name'])->where(['BusinessUnits.status' => 0])->order(['BusinessUnits.abbreviated_name' => 'asc']);

        $this->set(compact('department', 'businessUnits','user','refer_url','oldabbr'));
        $this->set('_serialize', ['department']);
    }

    public function updateRequest($oldFlag, $newFlag){
        $this->loadModel('Orders');
        if($this->view_only == 2){ //For Ajax
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url)); 
        }
        $orderList = $this->Orders->find()->select([
            'id',
            'request_id',
        ])->where([
            'request_id LIKE' => $oldFlag.'-%'
        ])->all()->toArray();
        if(!empty($orderList)){
            foreach($orderList as $orders){
                $newRequestId = str_replace($oldFlag, $newFlag, $orders['request_id']);
                
                $result = $this->Orders->find()->update()->set([
                    'request_id' => $newRequestId
                ])->where([
                    'id' => $orders['id']
                ])->execute();
            }
        } else {
            return true;
        }

    }
    
    public function history($id = null,$historyid = null) {
        if(empty($id)){
            return $this->redirect(['controller' => 'departments', 'action' => 'index']);
        }
        
        $department = $this->Departments->get($id, [
            'contain' => []
        ]);
        $allDepartmets =  $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'abbreviated_name'])->hydrate(false)->toArray();
        $oldabbr = $department->abbreviated_name;
        $user = $this->request->session()->read('Auth.User');
        $organization = $this->loadModel('BusinessUnits');
        $budetails = $this->BusinessUnits->get($department->business_unit_id);
         
        $this->loadModel('DepartmentHistory');
        $department_history_list = $this->DepartmentHistory->find()->contain([])->where(['department_id' => $id,'show_history' => 1])->order(['id' => 'DESC'])->hydrate(false)->toArray();
        $nextHistory = $this->DepartmentHistory->find()->select(['Id'=>'id','Created'=>'created','Modified'=>'modified'])->where(['id !='=>$historyid, 'id >=' => $historyid,'department_id' => $id,'show_history' => 1])->limit(1)->order(['id' => 'ASC'])->hydrate(false)->toArray();
        
        $compare_result = array();
        if($historyid){
            if(!empty($nextHistory)){
                $historyIdNext = $nextHistory[0]['Id'];
                $current_data_compare = $this->DepartmentHistory->get($historyIdNext, ['contain' => []])->toArray();
                $history_data_compare = $this->DepartmentHistory->get($historyid, ['contain' => []])->toArray();
                $department_history = $this->DepartmentHistory->get($historyid, ['contain' => []])->toArray();
                $compare_result = array_diff_assoc($history_data_compare,$current_data_compare);
                $department = $this->DepartmentHistory->get($historyIdNext, ['contain' => []]);
            }
        }
        $this->loadModel('Users');
        $allUsers = $this->Users->find('list', ['keyField' => 'id','valueField'=> function($row) { return $row['first_name'] . ' ' . $row['last_name'];}])->hydrate(false)->toArray();
            
        
        $businessUnits = $this->Departments->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'abbreviated_name'])->where(['BusinessUnits.status' => 0])->hydrate(false)->toArray();

        $this->set(compact('department', 'businessUnits','user','department_history_list','compare_result','department_history','allUsers','historyid','allDepartmets'));
        $this->set('_serialize', ['department']);
    }
    /**
     * Delete method
     *
     * @param string|null $id Department id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null) {
        $this->request->allowMethod(['post', 'delete']);
        if($this->view_only == 2){
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
        }            
        $user = $this->request->session()->read('Auth.User');
        $department = $this->Departments->get($id);
        $data['status'] = 2;
        $data['name'] = $department->name."_deleted".$id;
        $data['abbreviated_name'] = $department->abbreviated_name."_deleted".$id;
        $departments = $this->Departments->patchEntity($department, $data);
        $departments->modified_by = $user['id'];
        $departments->count_change_note = null;
        $departments->dept_merge_unmerge_id =null ;
        $departments->show_history = 1;
        $departments->history_note = 'Delete Department';
        $last_department = $this->Departments->save($departments);
        if ($last_department->id) {
            // $modelArray = [];
            // $historyData = $this->History->fetchHistoryData('Departments', $last_department->id, 'id', $modelArray);
            // if ($historyData) {
            //     $this->History->saveHistoryDatas($last_department->id, $historyData, 'DepartmentHistory', 'department_id');
            // }
            $this->Flash->success(__('The department has been deleted.'));
        } else {
            $this->Flash->error(__('The department could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
    
    
    // Get departments based on business Unit
    public function ajaxGetDepartments() {
        $dept_id = $_POST['deptid'];
        if (!empty($dept_id)) {
                $buid=  $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'business_unit_id'])->where(['Departments.id' =>  $dept_id])->hydrate(false)->toArray();
                $id = $buid[$dept_id];
                $condition = ['Departments.business_unit_id' => $id, 'status !=' => 2,'Departments.id !=' => $dept_id];
        }
        else {
        $id = ($_POST['id']) ? $_POST['id'] : null;
            $condition = ['Departments.business_unit_id' => $id, 'status' => 0];
       }
        $html = "";
        if (!empty($id)) {
            $html = '<label class="col-lg-12 control-label">';
            $setlanguage = $this->Cookie->read('setLanguage');
            $setlanguage = (!empty($setlanguage)) ? $setlanguage : "lang_eng";
            $languageSetting = $this->viewVars['lang_record'];

            foreach($languageSetting as $var) {
            $html .= ($var['language_variable'] == 'RECIPE_FIELD_DEPARTMENT') ? $var[$setlanguage] : "";
            }

            $html .='</label><div class="col-lg-12"><select name="department_id" class
             ="form-control department_id" id ="departmentid"><option value="">Please Select</option>';

        //    $departments = $this->Departments->find('all', ['conditions' => ['Departments.business_unit_id' => $id, 'status' => 0]]);
         $departments = $this->Departments->find('all', ['conditions' => $condition]);
            foreach ($departments as $department) {
                $html .= '<option value="' . $department->id . '">' . $department->abbreviated_name . '</option>';
            }
            $html .= '</select></div>';
        }
        echo $html;
        die;
    }

    public function ajaxEditRecipeDepartments() {
        $id = ($_POST['id']) ? $_POST['id'] : null;
        $html = "";
        if (!empty($id)) {
            $html = '<label class="col-lg-12 control-label">Department</label><div class="col-lg-12"><select name="department_id" class
             ="form-control department_id"><option>Please Select</option>';
            $departments = $this->Departments->find('all', ['conditions' => ['Departments.business_unit_id' => $id]]);
            foreach ($departments as $department) {
                $html .= '<option value="' . $department->id . '">' . $department->name . '</option>';
            }
            $html .= '</select></div>';
        }
        echo $html;
        die;
    }

    public function ajaxGetEditDepartments(){
        $id = ($_POST['id']) ? $_POST['id'] : null;
        $toolid = ($_POST['toolid']) ? $_POST['toolid'] : null;
        $this->loadModel('Tools');
        $tools = $this->Tools->find('all', ['conditions' => ['Tools.id' => $toolid]])->first();
        $html = "";
        $selected = "";
        if (!empty($id)) {
            $html = '<label class="col-lg-12 control-label">Department</label><div class="col-lg-12"><select name="department_id" class
             ="form-control department_id"><option>Please Select</option>';
            $departments = $this->Departments->find('all', ['conditions' => ['Departments.business_unit_id' => $id]]);
            foreach ($departments as $department) {
                if ($tools->department_id == $department->id) {
                    $selected = "selected";
                }
                $html .= '<option ' . $selected . ' value="' . $department->id . '">' . $department->name . '</option>';
            }
            $html .= '</select></div>';
        }
        echo $html;
        die;
    }
    
    public function checkMaxRequestId($abbr)
    {
        $conn = ConnectionManager::get('default');
        $sql_postpone = "SELECT MAX( SUBSTRING( request_id , -3, 3 ) ) AS countvalue FROM  `orders` WHERE  `request_id` LIKE '%".$abbr."%'";
        $stmt = $conn->execute($sql_postpone);
        $departmentcount = $stmt->fetchAll('assoc');
        return $departmentcount[0]['countvalue'];
    }

    function ajaxChangeOrderRequestId()
    {
        if($this->view_only == 2){ //For Ajax
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url)); 
        }
        $abbr_name = $_POST['abbr_name'];
        $id = $_POST['deptid'];
        $action = $_POST['action'];
        $i = 0;
        $this->loadModel('Orders');
        if (!empty($id)) {
            $orderdata = $this->Orders->find()->where(['Orders.department' => $id])->order(['Orders.created' => 'asc'])->hydrate(false)->toArray();
            if(!empty($orderdata))
            {
                foreach($orderdata as $odata)
                {
                    $request_id = explode('-',$odata['request_id']);
                    $request_id[1] = $abbr_name; 
                    if($action)
                    {
                        $last_count = str_pad($i + 1, 3, '0', STR_PAD_LEFT);
                        $request_id[2] = $last_count; 
                    }
                    $data = implode('-',$request_id);
                    $order = $this->Orders->get($odata['id']);
                    $updatedData = array('request_id' => $data);
                    $orders = $this->Orders->patchEntity($order, $updatedData);
                    $this->Orders->save($orders);
                    $i++;
                   }
                  
            }
            $num = count($orderdata);
            echo $num;
           die();
        }
    }
    public function ajaxMergeDepartments()
    {
        if($this->view_only == 2){ //For Ajax
            $data['msg'] = $this->view_only_message;
            $data['status'] = 'error';
            
            echo json_encode($data);
            die();
        }
        $this->loadModel('Orders');
        $this->loadModel('DepartmentMerge');
        $this->loadModel('OrderRequestIds');
        $selected_dept = $_POST['selected_dept'];
        $prev_dept = $_POST['prev_dept'];
        $output = array();
        $userid = $this->Auth->user('id'); 
        $user = $this->request->session()->read('Auth.User');
        if (!empty($selected_dept) && !empty($prev_dept)) 
        {
            $department = $this->Departments->get($prev_dept);
            $pre_dept['status'] = 1;
            $pre_dept['last_order_count'] = 0;
            $department['count_change_note'] = "dept merge";
            $department['dept_merge_unmerge_id'] = $selected_dept;
            $department['show_history'] = 1;
            $department['hstory_note'] = "Merge Departments";
            $departments = $this->Departments->patchEntity($department, $pre_dept);
            // $departments->modified_by = $user['id'];
            $last_department = $this->Departments->save($departments);
            if($last_department){
                if($last_department->id){
                    // $modelArray = [];
                    // $historyData = $this->History->fetchHistoryData('Departments', $last_department->id, 'id', $modelArray);
                    // if ($historyData) {
                    //     $this->History->saveHistoryDatas($last_department->id, $historyData, 'DepartmentHistory', 'department_id');
                    // }
                }
            }
            
            $res_dept = $this->Departments->get($selected_dept);
            //    $res = $this->Orders->find()->where(['Orders.department' => $selected_dept])->order(['Orders.created' => 'desc'])->hydrate(false)->first();
            //    $requestid = explode('-',$res['request_id']);
            //    $countdata = count( $requestid);
            //    $org = $requestid[0];
                //print_r( $requestid); 
            $flag = $res_dept->successor_flag;
            $lastcount = $res_dept->last_order_count;
            //    if (!empty($prev_dept)) {
            $orderdata = $this->Orders->find()->where(['Orders.department' => $prev_dept])->order(['Orders.id' => 'asc'])->hydrate(false)->toArray();
            $random_string = $this->Custom->generateRandomString(20);
            if(!empty($orderdata))
            {
                foreach($orderdata as $odata)
                {
                    $current_request_id = $odata['request_id'];
                    $prev_req_id = (!is_null($odata['prev_req_id']) && trim($odata['prev_req_id'])!='')?$odata['prev_req_id'].','.$current_request_id:$current_request_id;
                //    $req_id = explode('-',$odata['request_id']);
                    $data[0] = $flag; 
                //    $data[1] = $new_abbr_name; 
                    $last_count = str_pad($lastcount + 1, 3, '0', STR_PAD_LEFT);
                    $data[1] = $last_count; 
                    $finaldata = implode('-',$data);
                    //$updated_id = $finaldata .' ('.$prev_req_id.')';
                    $updated_id = $finaldata;
                    $order = $this->Orders->get($odata['id']);
                    $departmentDetail = $this->getDepartment($selected_dept);
                    $updated_id = $this->checkOrderRequestId($departmentDetail, $updated_id);
                    //$updated_id = $this->checkRequestId($departmentDetail, $updated_id);
                    $updatedData = array('request_id' => $updated_id,'department' => $selected_dept);
                    $orders = $this->Orders->patchEntity($order, $updatedData);
                    $orders->prev_req_id = $prev_req_id;
                    $result = $this->Orders->save($orders);
                    /** Entry in Order Request IDs Table */ 
                    $ori_entity = $this->OrderRequestIds->newEntity();
                    $arr = ['order_id' =>$odata['id'], 'request_id' => $current_request_id, 'created_by' =>  $user['id'],'merge_token' => $random_string,'updated_request_id' => $updated_id ];
                    $ori_entity_patched = $this->OrderRequestIds->patchEntity($ori_entity, $arr);                     
                    $this->OrderRequestIds->save($ori_entity_patched);
                    /** //Entry in Order Request IDs Table */
                    if ($result){
                        // $modelArray = array('OrderLotDetails', 'WaferDetails', 'OrderDetails', 'RequiredDocuments', 'OrderNotes');
                        // $historyData = $this->History->fetchHistoryData('Orders',$order->id,'id',$modelArray);
                        // if($historyData){
                        //     $this->History->saveHistoryData($order->id,$historyData,'OrderHistory','order_id');
                        // }
                    }
                    $lastcount++;
                    $departmentdata = $this->DepartmentMerge->newEntity();
                    $dept['merged_dept_id'] = $prev_dept;
                    $dept['new_dept_id'] = $selected_dept;
                    $dept['created_by'] = $user['id'];
                    $dept['modified_by'] = $user['id'];
                    $dept['user_id'] = $odata['created_by'];
                    $dept['identify_token'] = $random_string;
                    $dept['status'] = '0';
                    $departmentdatas = $this->DepartmentMerge->patchEntity($departmentdata,$dept);
                    // print_r($departmentdatas->errors()); die();
                    $mergedept = $this->DepartmentMerge->save($departmentdatas); 
                    if($mergedept){
                        $output['msg'] = 'Department Merged Successfully';
                        $output['status'] = 'success';
                    }else{
                        $output['msg'] = 'Department Merged Failed. Please try again later';
                        $output['status'] = 'failed'; 
                    }
                }
                $requestIdArr = explode('-', $updated_id);
                $last_count = $requestIdArr[count($requestIdArr) - 1];
                $department = $this->Departments->get($selected_dept, [
                'contain' => []
                ]);
                $department = $this->Departments->patchEntity($department, $this->request->getData());
                $department->last_order_count = $last_count;
                $department->count_change_note = "dept merge second";
                $department['dept_merge_unmerge_id'] = $prev_dept;
                $department['modified_by'] = $userid;
                $department['show_history'] = 1;
                $department['hstory_note'] = "Merge Departments";
                $lastt_department = $this->Departments->save($department);
                if($lastt_department){
                    if($lastt_department->id){
                        // $modelArray = [];
                        // $historyData = $this->History->fetchHistoryData('Departments', $lastt_department->id, 'id', $modelArray);
                        // if ($historyData) {
                        //     $this->History->saveHistoryDatas($lastt_department->id, $historyData, 'DepartmentHistory', 'department_id');
                        // }
                    }
                }
                //$updated_id = $this->checkRequestId($departmentDetail, $updated_id);
                // $dep['last_order_count'] = $lastcount;
                // $res_data = $this->Departments->patchEntity($res_dept, $dep);
                // $this->Departments->save($res_data); 
                    
                /*    $department = $this->Departments->get($prev_dept);
                        $dept['status'] = 2;
                        $dept['name'] = $department->name."_deleted".$prev_dept;
                        $dept['abbreviated_name'] = $department->abbreviated_name."_deleted".$prev_dept;
                        $departments = $this->Departments->patchEntity($department, $dept);
                        $departments->modified_by = $user['id'];
                        $last_department = $this->Departments->save($departments); */
            }
            else{
                $departmentdata = $this->DepartmentMerge->newEntity();
                $dept['merged_dept_id'] = $prev_dept;
                $dept['new_dept_id'] = $selected_dept;
                $dept['created_by'] = $user['id'];
                $dept['modified_by'] = $user['id'];
                $dept['identify_token'] = $random_string;
                $dept['status'] = '0';
                $departmentdatas = $this->DepartmentMerge->patchEntity($departmentdata,$dept);
                $mergedept = $this->DepartmentMerge->save($departmentdatas); 
                $output['msg'] = 'Department Merged Successfully.';
                $output['status'] = 'success';
            }
        }else{
            $output['msg'] = 'Department Merged Failed. Please try again later';
            $output['status'] = 'failed';
        }
        
        echo json_encode($output);          
        die();
        
    }
    
    public function ajaxUnmergeDepartments(){
        $this->loadModel('Orders');
        $this->loadModel('DepartmentMerge');
        $this->loadModel('OrderRequestIds');
        if($this->view_only == 2){ //For Ajax
            $data['msg'] = $this->view_only_message;
            $data['status'] = 'error';
            
            echo json_encode($data);
            die();
        }
        $selected_dept = $_POST['selected_dept']; // new department
        $prev_dept = $_POST['prev_dept']; // merged department
        $output = array();
        $userid = $this->Auth->user('id');
        $user = $this->request->session()->read('Auth.User');
        $output['msg'] = 'Department UnMerge Failed. Please try again later';
        $output['status'] = 'failed'; 
        if (!empty($selected_dept) && !empty($prev_dept)) 
        {
            $department = $this->Departments->get($prev_dept);
            $pre_dept['status'] = 0;
            //$pre_dept['last_order_count'] = 0;
            //$departments = $this->Departments->patchEntity($department, $pre_dept);
            // $departments->modified_by = $user['id'];
            //$this->Departments->save($departments);

            $mergeData = $this->DepartmentMerge->find()->where(['merged_dept_id' => $prev_dept,'new_dept_id','status' != 2])->order(['id' => 'desc'])->hydrate(false)->first();
            if(!empty($mergeData)){
                $token = $mergeData['identify_token'];
           
                $orderData =  $this->OrderRequestIds->find()->where(['merge_token' => $token])->order(['request_id' => 'asc'])->hydrate(false)->toArray();
                if(!empty($orderData)) {
                foreach($orderData as $data) {
                    $order = $this->Orders->get($data['order_id']);
                    // echo "<pre>"; print_r($order); exit;
                    //$prev_req_id =  $order->request_id;
                    $current_request_id = $data['updated_request_id'];
                    $prev_req_id = (!is_null($order['prev_req_id']) && trim($order['prev_req_id'])!='')?$order['prev_req_id'].','.$current_request_id:$current_request_id;
                    if($order->request_id == $current_request_id) {
                    $departmentDetail = $this->getDepartment($prev_dept);
                    $updated_id = $this->checkOrderRequestId($departmentDetail,$data['request_id']);
                    $updatedData = array('request_id' => $updated_id,'department' => $prev_dept);
                    $orders = $this->Orders->patchEntity($order, $updatedData);
                    $orders->prev_req_id = $prev_req_id;
                    $orders->change_requestid_note = "department unmerge";
                    $result = $this->Orders->save($orders);
                     if ($result){
                            // $modelArray = array('OrderLotDetails', 'WaferDetails', 'OrderDetails', 'RequiredDocuments', 'OrderNotes');
                            // $historyData = $this->History->fetchHistoryData('Orders',$order->id,'id',$modelArray);
                            // if($historyData){
                            //     $this->History->saveHistoryData($order->id,$historyData,'OrderHistory','order_id');
                            // }
                        }
                    }
                 }

                $requestIdArr = explode('-', $updated_id);
                $last_count = $requestIdArr[count($requestIdArr) - 1];
                $department = $this->Departments->get($prev_dept, [
                'contain' => []
                ]);
                $department = $this->Departments->patchEntity($department, $this->request->getData());
                $department->last_order_count = $last_count;
                $department->status = 0;
                $department->count_change_note = "dept unmerge";
                $department->dept_merge_unmerge_id = $selected_dept;
                $department->modified_by = $userid;
                $department->show_history = 1;
                $department->hstory_note = "UnMerge Departments";
                $last_deartment = $this->Departments->save($department);
                if($last_deartment){
                    if($last_deartment->id){
                        // $modelArray = [];
                        // $historyData = $this->History->fetchHistoryData('Departments', $last_deartment->id, 'id', $modelArray);
                        // if ($historyData) {
                        //     $this->History->saveHistoryDatas($last_deartment->id, $historyData, 'DepartmentHistory', 'department_id');
                        // }
                    }
                }

                $req_id = $this->Orders->find()->where(['Orders.department' => $selected_dept])->order(['Orders.request_id' => 'desc'])->hydrate(false)->first();
                if($req_id) {
                    $reqIdArr = explode('-', $req_id['request_id']);
                    $last_count1 = $reqIdArr[count($reqIdArr) - 1];
                    $department = $this->Departments->get($selected_dept, [
                    'contain' => []
                    ]);
                    $department = $this->Departments->patchEntity($department, $this->request->getData());
                    $department->last_order_count = $last_count1;
                    $department->count_change_note = "dept unmerge second";
                    $department->dept_merge_unmerge_id = $prev_dept;
                    $department->modified_by = $userid;
                    $department->show_history = 1;
                    $department->hstory_note = "UnMerge Departments";
                    $last_deartment = $this->Departments->save($department);
                    if($last_deartment){
                        if($last_deartment->id){
                            // $modelArray = [];
                            // $historyData = $this->History->fetchHistoryData('Departments', $last_deartment->id, 'id', $modelArray);
                            // if ($historyData) {
                            //     $this->History->saveHistoryDatas($last_deartment->id, $historyData, 'DepartmentHistory', 'department_id');
                            // }
                        }
                    }
                }
                $mergedept = $this->DepartmentMerge->updateAll(
                    ['status' => 2],
                    ['identify_token' => $token]
                );

                if($mergedept){
                    $output['msg'] = 'Department UnMerged Successfully';
                    $output['status'] = 'success';
                }else{
                    $output['msg'] = 'Department UnMerge Failed. Please try again later';
                    $output['status'] = 'failed'; 
                }
            }
            else {
                    $department = $this->Departments->get($prev_dept, [
                    'contain' => []
                    ]);
                    $department = $this->Departments->patchEntity($department, $this->request->getData());
                    $department->status = 0;
                    $department->count_change_note = "dept unmerge";
                    $department->dept_merge_unmerge_id = $selected_dept;
                    $department->modified_by = $userid;
                    $department->show_history = 1;
                    $department->hstory_note = "UnMerge Departments";
                    $last_deartment = $this->Departments->save($department);
                $mergedept = $this->DepartmentMerge->updateAll(
                    ['status' => 2],
                    ['identify_token' => $token]
                );
                if($mergedept){
                    $output['msg'] = 'Department UnMerged Successfully';
                    $output['status'] = 'success';
                }else{
                    $output['msg'] = 'Department UnMerge Failed. Please try again later';
                    $output['status'] = 'failed'; 
                }
            }
            }else{
                $output['msg'] = 'Department UnMerge Failed. Please try again later';
                $output['status'] = 'failed'; 
            }
        }
        
        
        echo json_encode($output);          
        die();
        
    }

   /** import Process */
    public function import()
    {	
        $user = $this->Auth->user();
        $user_role_id = $user['user_role_id'];
        $access = Configure::read('import_menu_access');
        if (!in_array($user_role_id, $access)) {
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(['action' => 'index']);
        }
        $current_user_id = $this->Auth->user('id');
		$import_folder = 'departments';
		$Data_to_insert = [];
		$Data_to_update = [];
		$sheetData = [];
		$head_data = [];
		$error = 0;
		$success = 0;
		if ($this->request->is('post')) {	
           
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
            }            
         		$connection = ConnectionManager::get('default');
			try{
                $posted_data = $this->request->data();
				if(!empty($posted_data)){
                    
                    
					if(!in_array($posted_data['file_name']['type'],array('text/csv','application/vnd.ms-excel','application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'))){ /** Checking for valid file extention */
                    	throw new Exception("Please upload valid csv,xlsx,xls file to proceed"); 
                	}else{
						$filename = $posted_data['file_name']['name'];
						if($filename == ''){ 
							throw new Exception("Please choose file.");
						}
                        $tempname = $posted_data['file_name']['tmp_name'];
                         
                        $file_data = $this->importFile($filename,$tempname,$import_folder);
                        
						  
						if(!empty($file_data)){ /** checking if file data and file path exist */
                             
                            $sheetData = (isset($file_data['sheetData']))?$file_data['sheetData']:[];
							 
							$head_data = (!empty($sheetData))?array_shift($sheetData):[];
							$headCount = (!empty($head_data))?count($head_data):0; 
							  						 
							if(!empty($sheetData)){ /** Checking if uploaded sheet empty */
								 
								if($headCount!=11){
									throw new Exception("Invalid file template");
								}else{
                                   
									$this->loadModel('BusinessUnits');
									$all_org = $this->BusinessUnits->find('all')->select(['id','name'=>'lower(name)'])->where(['status'=>0])->hydrate(false)->toArray(); 
									$status_array = array('active'=>0, 'inactive'=>1, 'suggested' => 3);
									
									foreach($sheetData as $k=>$v){
										 
										if( 
											empty(trim($v[0])) && 
											empty(trim($v[1])) && 
											empty(trim($v[2])) && 
											empty(trim($v[3])) && 
											empty(trim($v[4])) && 
											empty(trim($v[5])) && 
											empty(trim($v[6])) && 
											empty(trim($v[7])) && 
											empty(trim($v[8])) && 
											empty(trim($v[9])) && 
											empty(trim($v[10]))  
										){
											unset($sheetData[$k]);
											continue;//skip the row if all columns are empty
										}

										$err = '';
										$id = (isset($v[0]) && trim($v[0])!='')?trim($v[0]):null;
										$org = (isset($v[1]) && trim($v[1])!='')?trim($v[1]):null;
										$name = (isset($v[2]) && trim($v[2])!='')?trim($v[2]):null;
                                        $abbr = (isset($v[3]) && trim($v[3])!='')?trim($v[3]):null;
                                        $stat = (isset($v[4]) && trim($v[4])!='')?strtolower(trim($v[4])):null;
                                        
										$sales_person_email = (isset($v[5]) && trim($v[5])!='')?trim($v[5]):'';
										$ship_person_email = (isset($v[6]) && trim($v[6])!='')?trim($v[6]):'';
										$purchase_person_email = (isset($v[7]) && trim($v[7])!='')?trim($v[7]):'';
										$sequence = (isset($v[8]) && trim($v[8])!='')?trim($v[8]):0;
										$ship_from_address = (isset($v[9]) && trim($v[9])!='')?trim($v[9]):'';
										$ship_to_address = (isset($v[10]) && trim($v[10])!='')?trim($v[10]):'';
										 

																				 
										/** Validating Data */										
										$err .= (is_null($org))?'Organization is required, ':'';
										$err .= (is_null($name))?'Name is required, ':'';
                                        $err .= (is_null($abbr))?'Abbreviated name is required, ':'';
                                        $err .= (is_null($stat))?'Status is required, ':'';

                                        if(!is_null($stat)){
                                            $err .= array_key_exists($stat,$status_array)?'':'Invalid status value,';
                                        }
                                        
                                        $err .= (is_numeric($sequence))?'':'Order sequence number should be numeric, ';
                                        $err .= ($sequence>=0)?'':'Order sequence number should be greater than 0, ';
                                        
										 
                                        
                                        $err .= $this->str_len('Name',$name,255);
                                        $err .= $this->str_len('Abbreviated name',$abbr,255);
                                        $err .= $this->str_len('sales_person_email',$sales_person_email,100);
                                        $err .= $this->str_len('ship_person_email',$ship_person_email,100);
                                        $err .= $this->str_len('purchase_person_email',$purchase_person_email,100); 


										if(!is_null($id)){
											$checkDuplicate = $this->searchArray($sheetData,[0=>$id]);
											$err .= (count($checkDuplicate)>1)?'Duplicate ID in sheet, ':''; 
										}

										// $checkDuplicate = $this->searchArray($sheetData,[2=>$name]);
										// $err .= (count($checkDuplicate)>1)?'Duplicate name in sheet, ':''; 

										$checkDuplicate = $this->searchArray($sheetData,[3=>$abbr,1=>$org]);
										$err .= (count($checkDuplicate)>1)?'Duplicate abbreviated name in sheet, ':''; 
                                         
                                         
                                        $checkOrgID = $this->searchArray($all_org,['name'=>$org]);
                                        $err .= (count($checkOrgID)==0)?'Invalid organization name, ':'';	
                                        $org_id = (!empty($checkOrgID))?$checkOrgID[0]['id']:0;
                                        $checkNameInDB = 1;
                                        if(!is_null($id)){
                                            $check_record = $this->Departments->find('all')->select(['id'])->where(['status in'=>[0,1,3],'id'=>$id])->hydrate(false)->toArray();  
                                            $err .= (empty($check_record))?'Invalid ID, ':'';
                                            $checkNameInDB = (empty($check_record))?0:1;
                                        }
                                        if($checkNameInDB==1){                                     
                                            $check_record = $this->Departments->find('all')->select(['id'])->where(['status in'=>[0,1,2,3],'abbreviated_name'=>$abbr,'business_unit_id'=>$org_id])->hydrate(false)->toArray();  
                                            if(!empty($check_record)){
                                                $err .= ($check_record[0]['id']!=(int)$id)?'Abbreviated name already exist in DB, ':'';
                                            }
                                        }
                                        
                                       

										if(trim($err)!=''){ $error++; $err = rtrim($err,', ');}
										$sheetData[$k]['errors'] = $err;
										/** //Validating Data */

										


										/** Setting data array  */ 
										if(is_null($id)){
                                            $budetails = $this->BusinessUnits->get($org_id);
                                            if(!empty($budetails->abbreviated_name))
                                            {
                                                if (strpos($abbr, "-") !== false) {
                                                    $successor =  $abbr;
                                                }else{

                                                    $successor =  $budetails->abbreviated_name."-".$abbr;
                                                }
                                            }
                                            else
                                            {
                                                $successor =  $abbr;
                                            }
                                             
											$Data_to_insert[] = [
												'business_unit_id'=> $org_id,
												'name'=> $name,
												'abbreviated_name'=> $abbr,
												'sales_person_email'=> $sales_person_email,
												'ship_person_email'=> $ship_person_email,
												'purchase_person_email'=> $purchase_person_email,
												'last_order_count'=> $sequence,
												'ship_from_address'=> $ship_from_address,
												'ship_to_address'=> $ship_to_address,
												'successor_flag'=> $successor,
												'status'=> $status_array[$stat],
												'created_by'=> $current_user_id 
											];	
											 										
										}else{
											$Data_to_update[] = [
												'id' => $id,
												'business_unit_id' => $org_id,
												'name' => $name,
												'abbreviated_name' => $abbr,
												'sales_person_email'=> $sales_person_email,
												'ship_person_email'=> $ship_person_email,
												'purchase_person_email'=> $purchase_person_email,
												'last_order_count'=> $sequence,
												'ship_from_address'=> $ship_from_address,
                                                'ship_to_address'=> $ship_to_address, 
                                                'status'=> $status_array[$stat],
												'modified_by'=> $current_user_id
											];
											 
										}

										/** //Setting data array  */


									}
									 
									if($error==0){
										 
										$connection->begin();			
										
										/** Adding Import Log  */
										$logData = [
											'sheet_name'=>$filename,
											'file_name'=>$file_data['filename'],
											'import_module'=>$import_folder,
											'created_by'=>$current_user_id,
											'created_at'=>date('Y-m-d H:i:s'),
										];
										$this->loadModel('ImportLogs');
										$log_entity =  $this->ImportLogs->newEntity();
                                        $log_patched = $this->ImportLogs->patchEntity($log_entity, $logData);                                         										 
                                        $log_result = $this->ImportLogs->save($log_patched);                                       
										/** //Adding Import Log  */

										if($log_result){
											  
											$import_log_id = $log_result->id;
											$Data_to_insert = array_map(function($arr) use ($import_log_id){return $arr + ['import_log_id' => $import_log_id];}, $Data_to_insert);
											$Data_to_update = array_map(function($arr) use ($import_log_id){return $arr + ['import_log_id' => $import_log_id];}, $Data_to_update);
											 
											/** Adding new records */
											if(!empty($Data_to_insert)){
                                                foreach($Data_to_insert as $key=>$val){
                                                   // print_r($val); die();
                                                    $entity =  $this->Departments->newEntity();
                                                    $patched = $this->Departments->patchEntity($entity, $val);
                                                    $patched->show_history = 1;
                                                    $patched->hstory_note = "Add Department from Import";
                                                    $result = $this->Departments->save($patched); 
                                                   
                                                    if($result) {
                                                      // Saving history
                                                        // $modelArray = [];
                                                        // $historyData = $this->History->fetchHistoryData('Departments', $result->id, 'id', $modelArray);
                                                        // if ($historyData) {
                                                        //     $this->History->saveHistoryDatas($result->id, $historyData, 'DepartmentHistory', 'department_id');
                                                        // }
                                                    }    
                                                }                                                
											}
											/** //Adding new records */

											foreach($Data_to_update as $kk=>$vv){
                                                /** Check and insert if first entry not exist in history */ 
                                                $this->History->check_previous_history('Departments','id',$vv['id'],'DepartmentHistory','department_id',$vv['id']);
                                                /** Check and insert if first entry not exist in history */

												/** Saving single product */
                                                $entity =  $this->Departments->find('all')->where(['id'=>$vv['id']])->first();
                                                    /** Setting Successor Flag */
                                                    if($vv['abbreviated_name'] != $entity->abbreviated_name)
                                                    {
                                                        $budetails = $this->BusinessUnits->get($vv['business_unit_id']);
                                                        if(!empty($budetails->abbreviated_name))
                                                        {
                                                            if (strpos($vv['abbreviated_name'], "-") !== false) {
                                                                $vv['successor_flag'] =  $vv['abbreviated_name'];
                                                            }
                                                            else
                                                            {
                                                                $vv['successor_flag'] =  $budetails->abbreviated_name."-".$vv['abbreviated_name'];
                                                            }
                                                        }
                                                        else
                                                        {
                                                            $vv['successor_flag'] =  $vv['abbreviated_name'];
                                                        }
                                                    
                                                    }
                                                    $vv['count_change_note'] = null;
                                                    $vv['dept_merge_unmerge_id'] =null ;
                                                    $vv['show_history'] = 1;
                                                    $vv['hstory_note'] = "Update Department from Import";
                                                    /** Setting Successor Flag */
                                                $patched = $this->Departments->patchEntity($entity, $vv); 
                                                $result = $this->Departments->save($patched);  
                                                if($result) {
                                                    // Saving history
                                                    // $modelArray = [];
                                                    // $historyData = $this->History->fetchHistoryData('Departments', $result->id, 'id', $modelArray);
                                                    // if ($historyData) {
                                                    //     $this->History->saveHistoryDatas($result->id, $historyData, 'DepartmentHistory', 'department_id');
                                                    // }
                                                }                                                                                               
												/** //Saving single product */
                                            }
                                            
                                            //exit;
											 
											 
											/** Moving file to folder */
											$path = WWW_ROOT.'import-log-files/'.$import_folder.'/';
											$dir = new Folder($path, true, 0777);
											$uploadPath = $dir->path;
											$uploadFile = $uploadPath.$file_data['filename'];
											rename($file_data['filepath'],$uploadFile);
                                            /** //Moving file to folder */
                                            
											$connection->commit();
											$success = 1;
											$msg =  'Data Imported Successfully';
											$this->Flash->success(__($msg));
											 
										}else{
											$msg =  'Unable to insert data! please contact administrator';
											$this->Flash->error(__($msg));
										}
										 						
										 
									}else{
										$msg =  'Error!!! Kindly re-verify the sheet data. There is error in '.$error.' row(s) of the imported sheet';
										$this->Flash->error(__($msg));
									}
									  
								}
							}else{
								throw new Exception("Uploaded file is empty"); 
							}
							 

						}else{
						  throw new Exception("Uploaded file is empty");	
						}
						 
					}
				}else{
					throw new Exception("Please upload a file to proceed"); 
				} 
				
			}catch(\Exception $e){
				$connection->rollback();
				$message = $e->getMessage();
				$this->Flash->error(__($message));
			}catch (\PDOException $e) {
				$connection->rollback();
				$message = $e->getMessage();
				$this->Flash->error(__($message));
			}
			  
        }
        $this->loadModel('ImportLogs');
        $history = $this->ImportLogs->find('all')->where(['import_module'=>$import_folder])->order(['created_at'=>'desc'])->hydrate(false)->toArray();
		$this->set(compact('sheetData','head_data','error','success','history'));
    }
    
    
    function importHistory(){}

    function viewImportHistory($ImportLogId){
        $getstatus = array('0' => 'Active', '1' => 'Inactive', "3" => "Suggested",'2' => 'Select All');
        $current_user_id = $this->Auth->user('id'); 
        $this->loadModel('DepartmentHistory');
        $history_data = $this->DepartmentHistory->find('all')
                        ->select([
                            'DepartmentHistory.name',
                            'DepartmentHistory.abbreviated_name',                             
                            'DepartmentHistory.id',
                            'DepartmentHistory.business_unit_id',
                            'DepartmentHistory.department_id',
                            'DepartmentHistory.status',
                            'new_records'=>"(select count(id) from department_history where department_history.department_id = DepartmentHistory.department_id and department_history.id > DepartmentHistory.id)"
                            ])->contain(['BusinessUnits'])                         
                        ->where(['DepartmentHistory.import_log_id'=>$ImportLogId]);//->hydrate(false)->toArray();
                                      
        if ($this->request->is('post')) {
            if($this->view_only == 2){ //For Ajax
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url)); 
            }
            $connection = ConnectionManager::get('default');
			try{
                $posted_data = $this->request->data();
                $history_ids = $posted_data['idds']; 

                if(!empty($history_ids)){
                     $recordUpdated = 0;
                    for($x=0; $x<count($history_ids); $x++){
                        $h_id = $history_ids[$x];
                        $recordUpdated = $this->rollBackSingleRecord($h_id,$recordUpdated);
                         
                    }
                    if(count($history_ids)==$recordUpdated){                        
                        $connection->commit();
                        $this->Flash->success(__('Success!!! Selected data has been rolled back to previous version'));
                    }else{
                        throw new Exception("Unable to rollback data");  
                    }
                }else{
                   throw new Exception("Please select atleast one record for data rollback");  
                }
                 
            }catch(\Exception $e){
				$connection->rollback();
				$message = $e->getMessage();
				$this->Flash->error(__($message));
			}catch (\PDOException $e) {
				$connection->rollback();
				$message = $e->getMessage();
				$this->Flash->error(__($message));
			}
        }                
                         
        $this->set(compact('history_data','getstatus')); 
    }

     function rollBackSheet($ImportLogId){
        $this->loadModel('DepartmentHistory');
        if($this->view_only == 2){
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
            die;
        }
        $history_data = $this->DepartmentHistory->find('all')
                        ->select([ 
                            'id'                  
                            ])                         
                        ->where(['import_log_id'=>$ImportLogId])->hydrate(false)->toArray();                        
        if (!empty($history_data)) {
            $connection = ConnectionManager::get('default');
			try{             
                $recordUpdated = 0;
                foreach($history_data as $k=>$v){
                    $h_id = $v['id'];
                    $recordUpdated = $this->rollBackSingleRecord($h_id,$recordUpdated);
                }
                    
                if(count($history_data)==$recordUpdated){                        
                    $connection->commit();
                    $this->Flash->success(__('Success!!! Selected data has been rolled back to previous version'));
                }else{
                    $this->Flash->error("Unable to rollback data");  
                }
                 
                 
            }catch(\Exception $e){
				$connection->rollback();
				$message = $e->getMessage();
				$this->Flash->error(__($message));
			}catch (\PDOException $e) {
				$connection->rollback();
				$message = $e->getMessage();
				$this->Flash->error(__($message));
			}
        }else{
           $this->Flash->error(__('No record found for imported sheet')); 
        }                
        return $this->redirect(['action' => 'importHistory']);                 
         
    }

    function rollBackSingleRecord($h_id,$recordUpdated){
        $current_user_id = $this->Auth->user('id');
        $this->loadModel('DepartmentHistory');
        if($this->view_only == 2){
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
            die;
        }
        $current_record = $this->DepartmentHistory->find('all')->where(['id'=>$h_id])->first(); 
        $last_record = $this->DepartmentHistory->find('all')->where(['id <'=>$h_id,'department_id'=>$current_record->department_id])->order(['id'=>'desc'])->first(); 
        if($last_record){
            $data = [                        
                'name' => $last_record->name,
                'abbreviated_name' => $last_record->abbreviated_name,
                'sales_person_email'=> $last_record->sales_person_email,
                'ship_person_email'=> $last_record->ship_person_email,
                'purchase_person_email'=> $last_record->purchase_person_email,
                'last_order_count'=> $last_record->last_order_count,
                'business_unit_id' =>  $last_record->business_unit_id,
                'ship_from_address'=> $last_record->ship_from_address,
                'ship_to_address'=> $last_record->ship_to_address,                                 
                'status'=> $last_record->status,
                'modified_by'=> $current_user_id,
                'modified'=> date('Y-m-d H:i:s'),
                'import_log_id'=> null 
            ];
        }else{  
            $data = [
                'name'=>$current_record->name,
                'status'=>2,
                'modified_by'=>$current_user_id,
                'modified'=>date('Y-m-d H:i:s'),
                'import_log_id'=> null
            ] ;                          
        }
        
        $mainDBrecord = $this->Departments->find('all')->where(['id'=>$current_record->department_id])->first();
            
        if($mainDBrecord){
            $patched = $this->Departments->patchEntity($mainDBrecord, $data);                             
            $result = $this->Departments->save($patched);
            if($result){                                 
                $recordUpdated++;
            }
        }
        return $recordUpdated;
    }


// function rollBackSingleRecordNew($h_id, $recordUpdated, $ImportLogId, $type)
// {

//     $current_user_id = $this->Auth->user('id');
//     $this->loadModel('DepartmentHistory');
//     $current_record = $this->DepartmentHistory->find('all')->where(['id' => $h_id])->first();
//     if ($type !== 'new_insert') {
//         $data = [
//                 'name' => $current_record->name,
//                 'abbreviated_name' => $current_record->abbreviated_name,
//                 'sales_person_email'=> $current_record->sales_person_email,
//                 'ship_person_email'=> $current_record->ship_person_email,
//                 'purchase_person_email'=> $current_record->purchase_person_email,
//                 'last_order_count'=> $current_record->last_order_count,
//                 'business_unit_id' =>  $current_record->business_unit_id,
//                 'ship_from_address'=> $current_record->ship_from_address,
//                 'ship_to_address'=> $current_record->ship_to_address,                                 
//                 'status'=> $current_record->prev_status,
//                 'modified_by'=> $current_user_id,
//                 'modified'=> date('Y-m-d H:i:s'),
//                 'import_log_id'=> null 
//         ];
//     } else {
//         $data = [
//             'status' => 2,
//             'modified_by' => $current_user_id,
//             'modified' => date('Y-m-d H:i:s'),
//             'import_log_id' => null,
//         ];
//     }

//     $mainDBrecord = $this->Departments->find('all')->where(['id' => $current_record->department_id])->first();
//     if ($mainDBrecord) {
//         $patched = $this->Departments->patchEntity($mainDBrecord, $data);
//         echo '<pre>';
//         print_r($patched);

//         $result = $this->Departments->save($patched);
//         if ($result) {

//             $recordUpdated++;
//         }
//     }
//     return $recordUpdated;

// }

    
// function rollBackSheet($ImportLogId)
// {

//     $current_user_id = $this->Auth->user('id');
//     $this->loadModel('DepartmentHistory');
//     $this->loadModel('ImportLogs');

//     $current_user_id = $this->Auth->user('id');

//     $result = $this->ImportLogs->find()->update()->set([
//         'is_rolled_back' => 1,
//         'rolled_back_by' => $current_user_id,
//         'rolled_back_at' => date('Y-m-d H:i:s'),
//     ])->where([
//         'id' => $ImportLogId,
//     ])->execute();

//     $result1 = $this->ImportLogs->find()->update()->set([
//         'is_rolled_back' => 2,
//         'rolled_back_by' => $current_user_id,
//         'rolled_back_at' => date('Y-m-d H:i:s'),
//         'comments' => 'rollbacked because the previous imports were rollbacked first',
//     ])->where(['is_rolled_back IS NULL', 'import_module' => 'process_type',
//         'id >' => $ImportLogId,
//     ])->execute();

//     $connection = ConnectionManager::get('default');
//     /** delete import data done after this import*/
//     $order_data = $this->Departments->find('all')
//         ->where(['import_log_id >' => $ImportLogId, 'status' => 0])->hydrate(false)->toArray();

//     if (!empty($order_data)) {
//         $ss = 'UPDATE department_history SET
//                             modified_by = ' . $current_user_id . ',
//                             comments = "deleted because previous import was rollbacked first",
//                             import_log_id = NULL,
//                             deleted_by_import_id = NULL,
//                             modified = "' . date('Y-m-d H:i:s') . '",
//                             status = 2
//                             where import_log_id > ' . $ImportLogId . '
//                             AND status = 0';
//         $stmt = $connection->execute($ss);
//     }
//     /** // delete import data done after this import */
//     $newArray = array();
//     $history_data = $this->DepartmentHistory->find('all')
//         ->where(['import_log_id' => $ImportLogId, 'status' => 0])->hydrate(false)->toArray();

//     $history_data_deleted = $this->DepartmentHistory->find('all')
//         ->select(['id'])
//         ->where(['deleted_by_import_id' => $ImportLogId, 'status' => 2])->hydrate(false)->toArray();
//     $aa = array_merge($history_data, $history_data_deleted);
//     echo '<pre>';
//     print_r($aa); 

//     if (!empty($aa)) {

//         try {
//             $recordUpdated = 0;
//             foreach ($aa as $k => $v) {
//                 $h_id = $v['id'];
//                 $type = (isset($v['department_id'])) ? 'new_insert' : 'existing';
//                 if (isset($v['department_id']) && in_array($v['department_id'], $newArray)) {
//                     continue;
//                 }
//                 $recordUpdated = $this->rollBackSingleRecordNew($h_id, $recordUpdated, $ImportLogId, $type);
//                 if (isset($v['department_id'])) {
//                     array_push($newArray, $v['department_id']);
//                 }

//             }

//             echo count($aa); 
//             echo ' sdfdsf ';
//             echo $recordUpdated;     
//             die;
//             if (count($aa) == $recordUpdated) {
//                 $connection->commit();
//                 $this->Flash->success(__('Success!!! Selected data has been rolled back to previous version'));
//             } else {
//                 $this->Flash->error("Unable to rollback data");
//             }

//         } catch (\Exception $e) {
//             $connection->rollback();
//             $message = $e->getMessage();
//             $this->Flash->error(__($message));
//         } catch (\PDOException $e) {
//             $connection->rollback();
//             $message = $e->getMessage();
//             $this->Flash->error(__($message));
//         }
//     } else {
//         $this->Flash->error(__('No record found for imported sheet'));
//     }

//     return $this->redirect(['action' => 'importHistory']);

// }


    function sampleFile(){
        $header_data = [
            'ID (If empty new record will be added)',
            'Organization (Required)',
            'Department (Required)',
            'Abbreviated Name (Required)',
            'Status (Required)',
            'Sales Person Email (Optional)',
            'Ship Person Email (Optional)',
            'Purchase Person Email (Optional)',
            'Set Order Sequence Number (Optional,numeric)',
            'Ship From Address (Optional)',
            'Ship To Address (Optional)'
        ];
        $this->export_sheet($header_data,'department_sample_template');
        exit;
    }
    /** //import Process */
    
    public function checkMaxCountForDepart() {
        $changedDept = array();
        $unchangedDept = array();
        $userid = $this->Auth->user('id');
        $condition = ['Departments.status IN' => [0, 1,3]];
        $alldepartments = $this->Departments->find('all')->contain(['BusinessUnits'])->where($condition)->hydrate(false)->toArray();
        
        if($alldepartments){
           
            
            $conn = ConnectionManager::get('default');
            foreach($alldepartments as $departments){
                $department  = trim($departments['abbreviated_name']);
                $businessUnit  = trim($departments['business_unit']['abbreviated_name']);
                $flag = $businessUnit."-".$department;                
                $departmentid = $departments['id'];
                //$sql_postpone = "SELECT MAX( SUBSTRING( request_id , -3, 3 ) ) AS countvalue,department FROM  `orders` WHERE  `request_id` LIKE '%" . $flag . "%' AND `department` = '$departmentid'";
                $sql_postpone = "SELECT MAX( SUBSTRING( request_id , -3, 3 ) ) AS countvalue,department,request_id FROM  `orders` WHERE  `request_id` LIKE '%" . $flag . "%'";
                $stmt = $conn->execute($sql_postpone);
                $departmentcount = $stmt->fetchAll('assoc'); 
                $newcount = ($departmentcount[0]['countvalue']) ? $departmentcount[0]['countvalue'] : 0;
                if($newcount){
                    if(is_numeric($newcount)){
                        $otherdetails = array('realid' => $departmentid);
                        array_push($departmentcount,$otherdetails );
                        array_push($changedDept,$departmentcount );

                        $department = $this->Departments->get($departmentid, [
                            'contain' => []
                        ]);
                        $department = $this->Departments->patchEntity($department, $this->request->getData());
                        $department->last_order_count = $newcount;
                        $department->update_note = "manually set last order count by function hit";
                        $department->modified_by = $userid;
                        //$department = $this->Departments->save($department);
                    }
                    
                }else{
                    $sql_postpone = "SELECT MAX( SUBSTRING( request_id , -3, 3 ) ) AS countvalue,department FROM  `orders` WHERE  `request_id` LIKE '%" . $flag . "%' AND `department` != '$departmentid'";
                    $stmt = $conn->execute($sql_postpone);
                    $departmentcount = $stmt->fetchAll('assoc'); 
                    $newcount = ($departmentcount[0]['countvalue']) ? $departmentcount[0]['countvalue'] : 0;
                    if($newcount){
                         array_push($unchangedDept,$departmentcount );
                        //echo $flag.'----'.$departmentid;
                     }
                }
               
                 
            }
            echo "<pre>";
            print_r($changedDept);
            print_r($unchangedDept);
            echo "</pre>";
            //     echo "<br>";
            // exit; 
        }
        //pr($alldepartments);
        die();
        
        
        
        
        
        return true;
    }

        function checkOrderRequestId($departmentData, $requestId, $orderId=false){
        $where['request_id'] = trim($requestId);

        $requestIdArr = explode('-', $requestId);
        $last_count = $requestIdArr[count($requestIdArr) - 1];

        if($orderId){
            $where['id !='] = $orderId;
        }

        $this->loadModel('Orders');
        $isExist = $this->Orders->find()->where($where)->count();
        
        if($isExist == 0){

            $userid = $this->Auth->user('id');

            $department = $this->Departments->get($departmentData['id'], [
                'contain' => []
            ]);
            $department = $this->Departments->patchEntity($department, $this->request->getData());
            $department->last_order_count = $last_count;
            $department->modified_by = $userid;
            // $last_deartment = $this->Departments->save($department);
            // if (!empty($last_deartment->id)) {
            //     //$this->department_history($last_deartment->id);
            // }

            return $requestId;
        } else {
            $new_count = str_pad($last_count + 1, 3, '0', STR_PAD_LEFT);

            $requestId = str_replace($last_count, $new_count, $requestId);
            return $this->checkOrderRequestId($departmentData, $requestId, $orderId);

        }

    }
    
}
