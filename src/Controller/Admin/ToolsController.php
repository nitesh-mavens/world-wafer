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
use Cake\ORM\TableRegistry;
use Cake\Routing\Router;
use Cake\View\Exception\MissingTemplateException;
// use PHPExcel;
// use PHPExcel_Writer_Excel2007;
// use PHPExcel_Worksheet_Drawing;
// use PHPExcel_Worksheet_PageSetup;
// use PHPExcel_Chart_DataSeries;


use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;

/**
 * Tools Controller
 *
 * @property \App\Model\Table\ToolsTable $Tools
 *
 * @method \App\Model\Entity\Tool[] paginate($object = null, array $settings = [])
 */
class ToolsController extends AppController {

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
        if(!$this->request->is('ajax')){
            $this->authCheckManual('tools_access');
        }  
        
        /* // move to common traits
        $user = $this->request->session()->read('Auth.User');
        if (!in_array($user_main_role_id, Configure::read('tools_access'))) {
            $this->redirect(['controller'=>'dashboard','action' => 'index']);
            //$this->redirect(['controller'=>'NewsAnnouncements','action' => 'index']);      
        }*/
        $this->loadModel('Sites');
        $sites = $this->Sites->find('list', ['keyField' => 'id', 'valueField' => function($row) { return $row['site_name'];}])->where(['status' => 0])->order(['Sites.site_name' => 'asc'])->hydrate(false)->toArray();
        //$sites = $this->Sites->find('list', ['keyField' => 'id', 'valueField' => 'site_name'])->where(['status' => 0])->hydrate(false)->toArray();
        $this->set(compact('sites'));
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|void
     */
    public function index() {
       
        $users = $this->Auth->user();
        $action = $this->request->session()->read('User.PermissionAction');
        $this->loadModel('ToolsArea');
        $user = $this->request->session()->read('Auth.User');
        $imec_id = Configure::read('imec_id');
        //$gettooltypes = array();
        
        $searchtoolsiteids = array();
        /** Sites Select Box Data */
        $this->loadModel('Sites');
        $sites = $this->Sites->find('list', ['keyField' => 'id', 'valueField' => function($row) {
            return $row['site_name'];
        }])->where(['status' => 0])->order(['Sites.site_name' => 'asc'])->hydrate(false)->toArray();
        $this->set(compact('sites'));
        /** */
        
        $queryArray = $this->request->query();
        $session = $this->request->session();
        if(!empty($queryArray)){            
            $session->write('search_history.tool_listing', $queryArray);
        }else{
            $session->delete('search_history.tool_listing');
        }
        if(isset($_GET['clear'])){
            $session->delete('search_history.tool_listing');
        }
        //$session = $this->request->session()->read('search_history');
        //pr($session);
        $businessUnits = array();
        $businessUnits = $this->Tools->BusinessUnits->find('list',['keyField' => 'id','valueField'=>'abbreviated_name'])->where(['status'=>0])->order(['BusinessUnits.abbreviated_name' => 'asc']); 
        /*if(in_array($user_main_role_id, Configure::read('super_admin_access'))) {
            $businessUnits = $this->Tools->BusinessUnits->find('list',['keyField' => 'id','valueField'=>'name'])->where(['status'=>0]); 
        }
        else{  
            $businessUnits = $this->Tools->BusinessUnits->find('list',['keyField' => 'id','valueField'=>'name'])->where(['id'=>$users['business_unit'],'status'=>0]); 
        }*/
        
        $businessUnits = $businessUnits->hydrate(false)->toArray();
        
        
        $gettooltypes = array( '1' => 'BEOL' , '2' => 'BOTH' , '0' => 'FEOL');
        $getstatus = array('0' => 'Active' , '1' => 'Inactive','3' => 'Decommissioned' , '4' => 'Unavailable');
        
        
       // pr($users); die;
       $condition = ['Tools.status !=' => 2, 'Tools.for_virtual' => 0]; 
        /*if(in_array($user_main_role_id, Configure::read('super_admin_access')))
        {
            $condition = ['Tools.status !=' => 2];    
        }
        else
        {
             $condition = ['Tools.status !=' => 2,'Tools.business_unit_id' => $users['business_unit']];
        }*/
        //pr($condition); die;
       //pr($this->request->query());
       //die();
        if($this->request->query('site_id') && !empty($this->request->query('site_id'))) {
            $searchtoolsiteid = $this->request->query('site_id');
            //$searchtoolsiteids  = implode(',', $searchtoolsiteid);
            $condition['Tools.site_id IN']  = $searchtoolsiteid;
        }
        else{
            if(!isset($_GET['site_id']) && (!isset($_GET['clear']))){ 
                $searchtoolsiteid  = $this->logged_in_user_site_id();
                if($searchtoolsiteid>0){
                    $condition['Tools.site_id IN']  = $searchtoolsiteid;
                }                
            }
        }

        $searchtoolname =  $searchtoolmanufacturer = $searchhexid= $searchtooltype=  $searchprocesstype = $searchstatus = $searchtoolarea = $searchbusinessunit= '';
        if($this->request->query('search_toolname')){
            $searchtoolname = $this->request->query('search_toolname');
            $condition['tool_name']  =  trim($searchtoolname);
        }
        
        if($this->request->query('search_toolmanufacturer')){
            $searchtoolmanufacturer= $this->request->query('search_toolmanufacturer');
            $condition['tool_manufacturer']  =  trim($searchtoolmanufacturer);
        }
        
        if($this->request->query('search_hexid') && !empty($this->request->query('search_hexid'))){
            $searchhexid= $this->request->query('search_hexid');
            $condition['hex_id']  =  trim($searchhexid);
        }
        
        if($this->request->query('tooltype') || ($this->request->query('tooltype') == '0')){
            $searchtooltype= $this->request->query('tooltype');
            $condition['tool_type']  =  $searchtooltype;
            
        }
        
        if($this->request->query('processtype') && !empty($this->request->query('processtype')) && ($this->request->query('processtype') != 'select')){
            $searchprocesstype= $this->request->query('processtype');
            $condition[] = 'FIND_IN_SET(\''. $searchprocesstype .'\',Tools.process_type_id)';
            
        }
        
        if($this->request->query('businessunit') || ($this->request->query('businessunit') == '0')){
            $searchbusinessunit= $this->request->query('businessunit');
            $condition['business_unit_id']  =  $searchbusinessunit;
            
        }
        
        if($this->request->query('toolarea')){
            $searchtoolarea= $this->request->query('toolarea');
            $condition['Tools.area']  =  $searchtoolarea;
            
        }
        
        if($this->request->query('status') || ($this->request->query('status') == '0')){
            $searchstatus = $this->request->query('status');
            $condition['Tools.status']  =  $searchstatus;
        }
        
        // echo '<pre>';
        // print_r($condition); die;

        $this->paginate = [
            'maxLimit' => Configure::read('listing_rows'),
            'limit' => Configure::read('listing_rows'),
            'contain' => ['ProcessType', 'BusinessUnits','ToolsArea','Sites'],
            'conditions' => $condition,
            'order' => ['Tools.tool_name' => 'ASC']
        ];
        
        if(!empty($searchtoolsiteid)){
            $ptypes = $this->Tools->ProcessType->find('all')->where(['ProcessType.status !=' => 2,'ProcessType.site_id IN' => $searchtoolsiteid])->order(['ProcessType.process_type' => 'asc']); // Get all roles realted to users.

        }else{
            $ptypes = $this->Tools->ProcessType->find('all')->where(['ProcessType.status !=' => 2])->order(['ProcessType.process_type' => 'asc']); // Get all roles realted to users.
            
        }
        if(!empty($searchtoolsiteid)){
            $gettoolarea = $this->ToolsArea->find()->select(['id', 'area'])->where(['status !=' => 2, 'site_id IN' => $searchtoolsiteid])->order(['ToolsArea.area' => 'asc'])->hydrate(false)->toArray();

        }else{
            $gettoolarea = $this->ToolsArea->find()->select(['id', 'area'])->where(['status !=' => 2])->order(['ToolsArea.area' => 'asc'])->hydrate(false)->toArray();
            
        }


        $processTypes = array();
        foreach ($ptypes as $key => $value) {
            $processTypes[$value['id']] = $value['process_type'];
        }

        foreach ($gettoolarea as $area){
            $gettoolArea[$area['id']]= $this->Custom->modify($area['area']); 
        }

        $this->loadModel('ToolHistory');
        $history_data = $this->ToolHistory->find('list',['keyField' => 'id','valueField'=>'tools_id'])->select('tools_id')->hydrate(false)->toArray();
        $tool_history = array();
        if(!empty($history_data)){
            $valsCount = array_count_values($history_data);
            $tool_history = array_unique($history_data);
        }
        $tools = $this->paginate($this->Tools);
        
        $this->set(compact('searchtoolsiteids', 'tools','searchtoolsiteid','valsCount','gettooltypes','tool_history','processTypes','businessUnits','gettoolArea' ,'getstatus','searchtoolname' ,'searchtoolmanufacturer','searchhexid','searchtooltype','searchprocesstype','searchbusinessunit','searchtoolarea','searchstatus','action','imec_id'));
        $this->set('_serialize', ['tools']);
    }

    public function toolExportNew(){
    
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        
        $user = $this->Auth->user();        
        $site_id = '';       
        $user_main_role_id = $this->request->session()->read('user_main_role_id');
        $user_role_id = $user_main_role_id;

        $site_id = $this->request->data('site_id');
        if($site_id == ''){
            $this->loadModel('BusinessUnits');
            $businessUnitId = $this->Auth->user('business_unit');
            $sites = $this->BusinessUnits->find()->select(['Sites.id','Sites.currency_symbol'])->contain(['Sites'])->where(['BusinessUnits.id' => $businessUnitId])->hydrate(false)->first();
            if(!empty($sites)){
                $site_id = $sites['site']['id'];
            }
        }
        $access = Configure::read('export_menu_access');
        $ptypes = $this->Tools->ProcessType->find('all')->where([])->order(['ProcessType.process_type' => 'asc'])->hydrate(false)->toArray();; // Get all roles realted to users.
        $processTypes = array();
        foreach ($ptypes as $key => $value) {
            $processTypes[$value['id']] = $value['process_type'];
        }
        if (in_array($user_role_id, $access)) {
            if(!empty($site_id)){
                if($site_id != "all") {
                    $condition['Tools.site_id'] = $site_id;
                }
            }
        $condition['Tools.status !='] = 2;
        $alltools = $this->Tools->find()->contain(['ProcessType','ToolEquivalentIds' => function($q){ return $q->contain(['Tools']);},'BusinessUnits','ToolsArea','Departments','Sites'])->where($condition)->order(['Tools.id'=> 'ASC'])->hydrate(false)->toArray();

        /* To export Excel */
        $excel2 =new Spreadsheet();

        $excel2->getActiveSheet()->getStyle("A1:N1")->getFont()->setBold(true);

        foreach(range('A','N') as $columnID) {
            $excel2->getActiveSheet()->getColumnDimension($columnID)
                ->setAutoSize(true);
        }

        $worksheet = $excel2->setActiveSheetIndex(0);

        if($site_id == '3'){
            $cost = 'Lot Turn';
        }else{
            $cost = 'Cost';
        }    

        $header = ['ID','Site Name','Process Area','Tool Owner','Tool Name','Tool Owner Email','Tool Manufacturer','Hex ID','Area','Tool Type','Application', $cost ,'Memo','Processes'];

        $l = sizeof($header);
        $k = 0;
        for ($i = 1; $i <= $l; $i++) {
            $worksheet->setCellValueByColumnAndRow($i, 1, $header[$k]);
            $k++;
        }


        $i = 0;
        $j = 0;

        foreach ($alltools as $k => $v) { 

            $process_type = (!empty($v['process_type_id'])) ? explode(",",$v['process_type_id']) : "";
            $ptype = array();
            foreach($process_type as $p_type){
                array_push($ptype,$processTypes[$p_type]);
            }
            $selected_ptypes =  implode(", ",$ptype);

            $worksheet->setCellValueByColumnAndRow($j + 1, ($i + 2), $v['id']);
            $worksheet->setCellValueByColumnAndRow($j + 2, ($i + 2), $v['site']['site_name']);
            $worksheet->setCellValueByColumnAndRow($j + 3, ($i + 2), $selected_ptypes);
            $worksheet->setCellValueByColumnAndRow($j + 4, ($i + 2), $v['tool_owner']);
            $worksheet->setCellValueByColumnAndRow($j + 5, ($i + 2), $v['tool_name']);
            $worksheet->setCellValueByColumnAndRow($j + 6, ($i + 2), $v['tool_owner_email']);
            $worksheet->setCellValueByColumnAndRow($j + 7, ($i + 2), $v['tool_manufacturer']);
            $worksheet->setCellValueByColumnAndRow($j + 8, ($i + 2), $v['hex_id']);
            $worksheet->setCellValueByColumnAndRow($j + 9, ($i + 2), $v['tools_area']['area']);
            $tool_type = (($v['tool_type'] == 0) ? "FEOL" : (($v['tool_type'] == 1) ? "BEOL" : "BOTH"));
            $worksheet->setCellValueByColumnAndRow($j + 10, ($i + 2), $tool_type);
            $worksheet->setCellValueByColumnAndRow($j + 11, ($i + 2), $v['application']);
            $worksheet->setCellValueByColumnAndRow($j + 12, ($i + 2), $v['cost']);
            $worksheet->setCellValueByColumnAndRow($j + 13, ($i + 2), $v['Memo']);
            $worksheet->setCellValueByColumnAndRow($j + 14, ($i + 2), $v['processes']);
            $i++;
        }

        $objWriter = IOFactory::createWriter($excel2, 'Xlsx');

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="ToolsExcel.xlsx"');
        header('Cache-Control: max-age=0');

        $objWriter->save('php://output');

        exit;
        }else{
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(['action' => 'index']);
        }
       // $this->set(compact('alltools','processTypes'));
        
    }
    public function toolExport(){
        $user = $this->Auth->user();
        $user_main_role_id = $this->request->session()->read('user_main_role_id');
        $user_role_id = $user_main_role_id;
        $access = Configure::read('export_menu_access');
        $this->loadModel('BusinessUnits');
        $businessUnitId = $this->Auth->user('business_unit');
        $sites = $this->BusinessUnits->find()->select(['Sites.id','Sites.currency_symbol'])->contain(['Sites'])->where(['BusinessUnits.id' => $businessUnitId])->hydrate(false)->first();
     
        $selectedSites = '';
        if(!empty($sites)){
            $selectedSites = $sites['site']['id'];
        }
        
        $ptypes = $this->Tools->ProcessType->find('all')->where(['ProcessType.status !=' => 2])->order(['ProcessType.process_type' => 'asc'])->hydrate(false)->toArray();; // Get all roles realted to users.
        $processTypes = array();
        foreach ($ptypes as $key => $value) {
            $processTypes[$value['id']] = $value['process_type'];
        }
        if (in_array($user_role_id, $access)) {
            // if($site != "all") {
            //     $condition['Tools.site_id'] = $site;
            // }
            $condition['Tools.status !='] = 2;
            $condition['Tools.site_id'] = $selectedSites;
            $alltools = $this->Tools->find()->contain(['ProcessType','ToolEquivalentIds' => function($q){ return $q->contain(['Tools']);},'BusinessUnits','ToolsArea','Departments','Sites'])->where($condition)->order(['Tools.id'=> 'ASC'])->hydrate(false)->toArray();
//            pr($alltools);
//            die();
        }else{
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(['action' => 'index']);
        }
        $this->set(compact('alltools','processTypes','selectedSites','user_role_id'));
        
    }
    public function toolExportData($action = null,$site = null){
        $user = $this->Auth->user();
        $user_main_role_id = $this->request->session()->read('user_main_role_id');
        $user_role_id = $user_main_role_id;
        $access = Configure::read('export_menu_access');
        $ptypes = $this->Tools->ProcessType->find('all')->where(['ProcessType.status !=' => 2])->order(['ProcessType.process_type' => 'asc'])->hydrate(false)->toArray();; // Get all roles realted to users.
        $processTypes = array();
        foreach ($ptypes as $key => $value) {
            $processTypes[$value['id']] = $value['process_type'];
        }
        if (in_array($user_role_id, $access)) {
            if($site != "all") {
                $condition['Tools.site_id'] = $site;
            }
            $condition['Tools.status !='] = 2;
            $alltools = $this->Tools->find()->contain(['ProcessType','ToolEquivalentIds' => function($q){ return $q->contain(['Tools']);},'BusinessUnits','ToolsArea','Departments','Sites'])->where($condition)->order(['Tools.id'=> 'ASC'])->hydrate(false)->toArray();
//            pr($alltools);
//            die();
            $columns = array();
            $count = '';
                
            foreach ($alltools as $rows){ 
                $process_type = (!empty($rows['process_type_id'])) ? explode(",",$rows['process_type_id']) : "";
                $ptype = array();
                foreach($process_type as $p_type){
                    array_push($ptype,$processTypes[$p_type]);
                }
                $selected_ptypes =  implode(", ",$ptype);
                $nestedData = array();
                if($action == "export_with_id") {
                $nestedData[] = $rows["id"];
                }
                $nestedData[] = $rows["site"]['site_name'];
                $nestedData[] = $selected_ptypes;
                $nestedData[] = $rows["tool_owner"];
                $nestedData[] = $rows["tool_name"];
                $nestedData[] = $rows["tool_owner_email"];
                $nestedData[] = $rows['tool_manufacturer'];
                $nestedData[] = $rows['hex_id'];
                $nestedData[] = $rows['tools_area']['area'];
                $nestedData[] = (($tool['tool_type'] == 0) ? "FEOL" : (($tool['tool_type'] == 1) ? "BEOL" : "BOTH"));
                $nestedData[] = $rows["application"];
                $nestedData[] = $rows["cost"];     
                $nestedData[] = $rows["Memo"];
                $nestedData[] = $rows["processes"];

                $columns[] = $nestedData;
            }
        //pr($columns);
            //die();
            //$totalFiltered = $count;   
            $json_data = array(
                "data"            => $columns   
            );
            
            
            $this->response->body(json_encode($json_data));

            return $this->response;
            die();
        
        }else{
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(['action' => 'index']);
        }
        //$this->set(compact('alltools','processTypes','selectedSites','user_role_id'));
        
    }
    
    /**
     * View method
     *
     * @param string|null $id Tool id.
     * @return \Cake\Http\Response|void
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null) {
        $tool = $this->Tools->get($id, [
            'contain' => ['ProcessType', 'BusinessUnits']
        ]);

        $this->set('tool', $tool);
        $this->set('_serialize', ['tool']);
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add() {
        $tool = $this->Tools->newEntity();
        $userid = $this->Auth->user('id');
        $user_main_role_id = $this->request->session()->read('user_main_role_id');
        $user_role_id = $user_main_role_id;
        $user = $this->request->session()->read('Auth.User');
        $users = $this->request->session()->read('Auth.User');
        $businessUnitId = $this->Auth->user('business_unit');
        $this->loadModel('BusinessUnits');
        $site_url = Configure::read('site_url');
        $register_url = Router::url(['controller' => 'users', 'action' => 'register'], TRUE);
        $userinfo = $users['first_name'].' '.$users['last_name'];
        $japan_id = Configure::read('japan_id');
        $imec_id = Configure::read('imec_id');
        $sites = $this->BusinessUnits->find()->select(['Sites.id','Sites.currency_symbol'])->contain(['Sites'])->where(['BusinessUnits.id' => $businessUnitId])->hydrate(false)->first();
        
        $show_fileds = true;
        $selectedSites = '';
        $currencySymbol = "";
        if(!empty($sites)){            
            $selectedSites = $sites['site']['id'];
            if(!in_array($selectedSites,$imec_id)){
                $currencySymbol = $sites['site']['currency_symbol'];
            }            
            if($japan_id){
                foreach($japan_id as $k => $japan){
                    if($japan == $selectedSites){
                        $show_fileds = false;
                    }
                }
            }
            // if($japan_id[0] == $selectedSites){
            //     $show_wafer_type = false;
            // }
        }
        $imec_ids = implode(',',$imec_id);
        $japanids = implode(',',$japan_id);
        if ($this->request->is('post')) {

            /*             * ***  Upload Tool Image     ***** */
            /*
            $fileUploaded = 0;
            $document_file = $this->request->data['file'];
            $filename = $this->request->data['file']['name'];
            $tool->tool_image =time()."_".$document_file['name'];
                if (!empty($filename)) {
                        if ($document_file['error'] == 0) {
                            if (move_uploaded_file($document_file['tmp_name'], WWW_ROOT . 'img/uploads/tools/'.time()."_".$document_file['name'])) {
                                $fileUploaded = 1;
                            }
                        }
                }*/
               /**********  Upload Tool Image   **************/
                $ptypeids = '';
                $selectedSites = $this->request->getData('site_id');
                if(!empty($this->request->getData('process_type_id')))
                {
                  $ptypeids = implode(",",$this->request->getData('process_type_id'));
                }
                $tool = $this->Tools->patchEntity($tool, $this->request->getData(), ['validate' => 'create']);
                // echo "<pre>";
                // print_r($tool);
                // echo "</pre>";
                //die();
                $tool_department = (isset($this->request->data['department'])) ? $this->request->data['department'] : "";
                if(!empty($tool_department))
                {
                   $tool->department_id = $tool_department;
                }
                $tool->created_by = $userid;
                $tool->process_type_id = $ptypeids;
                $inserted_tool = $this->Tools->save($tool);
                if (!empty($inserted_tool->id)) {
                    
                    $tagIds =  $this->request->data['tag_id'];
                    if(!empty($tagIds)){
                        $this->loadmodel('ToolTags');
                        $tagData = [];
                        foreach ($tagIds as $key => $value) {
                            $tagData[] = [
                                'tag_id' => $value,
                                'tool_id' => $inserted_tool->id,
                            ];
                        }
                        $saveTags =  $this->ToolTags->saveDataMultiple($tagData);
                    }

                $buid =  $this->request->data['business_unit_id'];
                if($buid == 0) {       
                        $bu_name =  $this->request->data['business_unit_name'];
                        $department_name =  $this->request->data['department_name'];
                        $this->loadModel('BusinessUnits');
                        $bu = $this->BusinessUnits->newEntity();
                        $bu_entry = $this->BusinessUnits->patchEntity($bu, $this->request->getData(), ['validate' => 'user']);
                        $bu_entry->name = $bu_name;
                        $bu_entry->created_by = $userid;
                        $bu_entry->status = 0;
                        $bu_save = $this->BusinessUnits->save($bu_entry);
                        if(!empty($bu_save->id) && ($department_name)) {
                            $busaveid = $bu_save->id;
                            //$this->History->businessUnitHistory($busaveid);
                            $this->loadModel('Departments');
                            $department = $this->Departments->newEntity();
                            $depart = $this->Departments->patchEntity($department, $this->request->getData(), ['validate' => 'user']);
                            $depart->name = $department_name;
                            $depart->business_unit_id = $bu_save->id;
                            $depart->created_by = $userid;
                            $depart->status = 0;
                            $depart->show_history = 1;
                            $depart->hstory_note = "Add Department from Tools";
                            $depart_save = $this->Departments->save($depart);
                            $departid = $depart_save->id;
                            // $modelArray = [];
                            // $historyData = $this->History->fetchHistoryData('Departments', $depart_save->id, 'id', $modelArray);
                            // if ($historyData) {
                            //     $this->History->saveHistoryDatas($depart_save->id, $historyData, 'DepartmentHistory', 'department_id');
                            // }
                            //$this->History->departmentHistory($departid);
                            $tools = $this->Tools->get($inserted_tool->id);
                            $tools = $this->Tools->patchEntity($tools, $this->request->getData(), ['validate' => 'status']);
                            $tools->business_unit_id = $busaveid;
                            $tools->department_id = $departid;    
                            $this->Tools->save($tools);
                        }
                        //$toolHistory = $this->History->toolHistory($inserted_tool->id);
                }else{
                    //$toolHistory = $this->History->toolHistory($inserted_tool->id);
                }
                
                $equi_tools = '';
                if(isset($this->request->data['equivalent_tools'])){
                    $equi_tools = $this->request->data['equivalent_tools'];
                }
                
                $this->loadModel('ToolEquivalentIds');
                //$equivalent_types = $this->ToolEquivalentIds->find('all');
                if(!empty($equi_tools)){
                    foreach($equi_tools as $tools) {
                        $tool_equ = $this->ToolEquivalentIds->newEntity();
                        $tool_equivalent_add = $this->ToolEquivalentIds->patchEntity($tool_equ, $this->request->getData());
                        $tool_equivalent_add->tools_id = $inserted_tool->id;
                        $tool_equivalent_add->tools_equivalent_id = $tools;
                        $tool_equivalent_add->created_by = $userid;
                        //debug($tool_equivalent_add); die;
                        $last_id = $this->ToolEquivalentIds->save($tool_equivalent_add);
                        if(isset($last_id->id)){
                            //$this->History->toolEquivalentIdHistory($last_id->id,$toolHistory);
                        }
                        
                    }
                }
                
                $modelArray = array('ToolEquivalentIds');
                $historyData = $this->History->fetchHistoryData('Tools',$inserted_tool->id,'id',$modelArray);
                if($historyData){
                    $this->History->saveHistoryDatas($inserted_tool->id,$historyData,'ToolHistory','tools_id','tool_equivalent_ids','','','ToolEquivalentIdHistory');
                }
                $confirm_url = Router::url(['controller' => 'tools', 'action' => 'edit'], TRUE) . '/' . $inserted_tool->id;
        
                $this->loadModel('Notifications');
                $this->loadModel('Users');
                $notifications = $this->Notifications->newEntity();
                $notifications_add = $this->Notifications->patchEntity($notifications, $this->request->getData());
                $notifications_add->action = 'tool_update';
                $notifications_add->comments = 'Add';
                $notifications_add->tool_id = $inserted_tool->id;
                $notifications_add->created_by = $users['id'];
                $enter = $this->Notifications->save($notifications_add);
                
                $template = 'tool_update';
            //    $admin_email = $this->Users->find()->where(['user_role_id' => 1,'status' => 0])->hydrate(false)->toArray();  //ucomment for live user role query
                //pr($admin_email);
                $this->loadModel('Roleusers');
                $admin_email = $this->Roleusers->find()->select(['email' => 'Users.email'])->contain(['Users'])->where(['Users.status'=>0,'role_id IN' => [1]])->hydrate(false)->toArray();  //user role query changes
                $email_array = array();
                if (!empty($admin_email)) {
                    foreach ($admin_email as $email) {
                        $email_array[] = $email['email'];
                    }
                } else {
                    $email_array[] = Configure::read('email.admin_email');
                }

                $to = $email_array;

                $variables = array('comment'=>'added','tooldetails' => $inserted_tool->tool_name,'register_url' =>  $register_url,'confirm_url' => $confirm_url, 'user_info' => $userinfo, 'site_url' => $site_url, 'toolid' => $inserted_tool->id);
                
                $subject = Configure::read('email.admin_tool_updation_title');
                $return = $this->Custom->sendEmail($template, $to, $variables, $subject);
                
                
                $this->Flash->success(__('The tool has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The tool could not be saved. Please, try again.'));
        }
        //$processTypes = $this->Tools->ProcessType->find('list', ['limit' => 200]);
        //$ptypes = $this->Tools->ProcessType->find('all')->where(['ProcessType.status' => 0,'ProcessType.organization' => $user['business_unit']])->order(['ProcessType.process_type' => 'asc']); // Get all roles realted to users.
        $ptypes = $this->Tools->ProcessType->find('all')->where(['ProcessType.status' => 0,'ProcessType.site_id' =>$selectedSites])->order(['ProcessType.process_type' => 'asc']); // Get all roles realted to users.
        $processTypes = array();
        foreach ($ptypes as $key => $value) {
            $processTypes[$value['id']] = $value['process_type'];
        }
        $tools = $this->Tools->find('all')->where(['status !=' => 2,'business_unit_id' => $users['business_unit']]); 
        $equi_tools = array();
        foreach ($tools as $key => $value) {
            $equi_tools[$value['id']] = $value['tool_name'];
        }
        //$businessUnits = $this->Tools->BusinessUnits->find('list');
        
        //$this->loadModel('BusinessUnits');
        
        $businessUnits = array();
        $this->loadModel('Departments');
        $user_main_role_id = $this->request->session()->read('user_main_role_id');
        if($user_main_role_id == 5) 
        {
            //$sites = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'site_name'])->select(['id' => 'Sites.id','site_name' => 'Sites.site_name'])->contain(['Sites'])->hydrate(false)->toArray();
            $businessUnits = $this->Tools->BusinessUnits->find('list',['keyField' => 'id','valueField'=>'name'])->where(['status'=>0]); 
            $department = $this->Departments->find('list',['keyField' => 'id','valueField'=>'name'])->where(['business_unit_id'=>1,'status'=>0])->order(['BusinessUnits.name' => 'asc']); 
            $businessUnits = $businessUnits->hydrate(false)->toArray();
            $businessUnits[0] = "Other";
        }else{
            //$sites = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'site_name'])->select(['id' => 'Sites.id','site_name' => 'Sites.site_name'])->contain(['Sites'])->where(['BusinessUnits.id' => $businessUnitId])->hydrate(false)->toArray();
            $businessUnits = $this->Tools->BusinessUnits->find('list',['keyField' => 'id','valueField'=>'name'])->where(['id'=>$users['business_unit'],'status'=>0]); 
            $department = $this->Departments->find('list',['keyField' => 'id','valueField'=>'name'])->where(['business_unit_id'=>$users['business_unit'],'status'=>0])->order(['BusinessUnits.name' => 'asc']); 
            $businessUnits = $businessUnits->hydrate(false)->toArray();
        }
       
         $this->loadModel('ToolsArea');
//        $tool_area = $this->ToolsArea->find('list',['keyField' => 'id','valueField'=>'area'])->where(['status'=>0])->order(['ToolsArea.area' => 'asc']);
        $tool_area = $this->ToolsArea->find('list',['keyField' => 'id','valueField'=>'area'])->where(['status'=>0,'site_id' => $selectedSites])->order(['ToolsArea.area' => 'asc']);

        $this->loadmodel('Tags');
        $tags = $this->Tags->find('list',['keyField' => 'id','valueField'=>'tag_name'])->where(['status'=>0,'site_id' => $selectedSites]);



        $this->set(compact('tags', 'tool','japanids','japan_id','currencySymbol','equi_tools','selectedSites','processTypes', 'businessUnits','tool_area','department','user_role_id','imec_ids','imec_id'));
        $this->set('_serialize', ['tool']);
    }
    
    
   
   

    /**
     * Edit method
     *
     * @param string|null $id Tool id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null) {
        
        $tool = $this->Tools->get($id, [
            'contain' => ['Sites','ToolTags']
        ]);
        
        $selcetd_tag_ids =  array_column($tool->tool_tags, 'tag_id');

        $users = $this->request->session()->read('Auth.User');
        //$refer_url = $this->referer('/', true);
        
        $refer_url = [];
        $search_history = $this->request->session()->read('search_history');
        if(!empty($search_history)){
            if(isset($search_history['tool_listing']) && !empty($search_history['tool_listing'])){
                $refer_url = $search_history['tool_listing'];
            }
        }
        $user_main_role_id = $this->request->session()->read('user_main_role_id');
        $userid = $this->Auth->user('id');
        $user_role_id = $user_main_role_id;
        $businessUnitId = $this->Auth->user('business_unit');
        $this->loadModel('ToolEquivalentIds');
        $equivalent_types = $this->ToolEquivalentIds->find('all')->where(['ToolEquivalentIds.tools_id =' => $tool->id]);
        $japan_id = Configure::read('japan_id');
        $imec_id = Configure::read('imec_id');
        $this->loadModel('BusinessUnits');
        $sites = $this->BusinessUnits->find()->select(['Sites.id','Sites.currency_symbol'])->contain(['Sites'])->where(['BusinessUnits.id' => $businessUnitId])->hydrate(false)->first();
        $show_fileds = true;
        $selectedSites = '';
        $currencySymbol = "";
        $selectedSites = $tool['site_id'];
        if(!in_array($selectedSites,$imec_id)){
            $currencySymbol = $tool['site']['currency_symbol'];
        }        
        if(!empty($sites)){
            $selectedSitesUser = $sites['site']['id'];
        }
        $japanids = implode(',',$japan_id);
        $imec_ids = implode(',',$imec_id);
        $related_tools = array();
        $toolEquivalentIds = array();
        foreach ($equivalent_types as $tools) {
            $related_tools[] =  $tools['tools_equivalent_id'];
            $toolEquivalentIds[] = $tools['id'];
        }
        
        $site_url = Configure::read('site_url');
        $confirm_url = Router::url(['controller' => 'tools', 'action' => 'edit'], TRUE) . '/' . $id;
        $register_url = Router::url(['controller' => 'users', 'action' => 'register'], TRUE);
        $userinfo = $users['first_name'].' '.$users['last_name'];
        if ($this->request->is(['patch', 'post', 'put'])) {
            $selectedSites = $this->request->getData('site_id');
            //$refer_url = $this->request->getData('refer_url');
            $ptypeids = '';
            if(!empty($this->request->getData('process_type_id')))
            {
              $ptypeids = implode(",",$this->request->getData('process_type_id'));
            }
            $postdata = $this->request->data();
            
            if(!empty($postdata['equivalent_tools']))
            {
                $array1 = $postdata['equivalent_tools'];
            }
            else
            {
                $array1 = array(); 
            }
            $array2 = $related_tools;
            
            if(count($array1) > count($array2))
            {
                 $result = array_diff($array1, $array2);  
            }
            else if(count($array1) < count($array2))
            {
                 $result = array_diff($array2, $array1);  
            }
            else
            {
                $result = array_diff($array1, $array2);  
            }

        

            if(!empty($postdata['file']['name']))
            {
                $validate = 'create';
                $tool = $this->Tools->patchEntity($tool, $this->request->getData(), ['validate' => $validate]);
                $tool->tool_image =time()."_".$postdata['file']['name'];
            }
            else
            {
                $validate = 'edit';
                $tool = $this->Tools->patchEntity($tool, $this->request->getData(), ['validate' => $validate]);

            }
            $tool->modified_by = $userid;
            $tool->process_type_id = $ptypeids;
            $inserted_tool = $this->Tools->save($tool);
            if (isset($inserted_tool->id)) {

            
                $this->loadmodel('ToolTags');
                $this->ToolTags->deleteAll(['tool_id' => $id]);
                $tagIds =  $this->request->data['tag_id'];
                if(!empty($tagIds)){
                    $tagData = [];
                    foreach ($tagIds as $key => $value) {
                        $tagData[] = [
                            'tag_id' => $value,
                            'tool_id' => $inserted_tool->id,
                        ];
                    }
                    $saveTags =  $this->ToolTags->saveDataMultiple($tagData);
                }



                $buid =  $this->request->data['business_unit_id'];
                if($buid == 0) {
                        //test
                        $bu_name =  $this->request->data['business_unit_name'];
                        $department_name =  $this->request->data['department_name'];
                        $this->loadModel('BusinessUnits');
                        $bu = $this->BusinessUnits->newEntity();
                        $bu_entry = $this->BusinessUnits->patchEntity($bu, $this->request->getData(), ['validate' => 'user']);
                        $bu_entry->name = $bu_name;
                        $bu_entry->created_by = $userid;
                        $bu_entry->status = 0;
                        $bu_save = $this->BusinessUnits->save($bu_entry);
                        if(!empty($bu_save->id) && ($department_name)) {
                                $busaveid = $bu_save->id;
                                //$this->History->businessUnitHistory($busaveid);
                                $this->loadModel('Departments');
                                $department = $this->Departments->newEntity();
                                $depart = $this->Departments->patchEntity($department, $this->request->getData(), ['validate' => 'user']);
                                $depart->name = $department_name;
                                $depart->business_unit_id = $bu_save->id;
                                $depart->created_by = $userid;
                                $depart->status = 0;
                                $depart->show_history = 1;
                                $depart->hstory_note = "Update Department from Tools";
                                $depart_save = $this->Departments->save($depart);
                                $departid = $depart_save->id;
                                // $modelArray = [];
                                // $historyData = $this->History->fetchHistoryData('Departments', $depart_save->id, 'id', $modelArray);
                                // if ($historyData) {
                                //     $this->History->saveHistoryDatas($depart_save->id, $historyData, 'DepartmentHistory', 'department_id');
                                // }
                                //$this->History->departmentHistory($departid);
                                $tools = $this->Tools->get($inserted_tool->id);
                                $tools = $this->Tools->patchEntity($tools, $this->request->getData(), ['validate' => 'status']);
                                $tools->business_unit_id = $busaveid;
                                $tools->department_id = $departid;    
                                $this->Tools->save($tools);
                                //$toolHistory = $this->History->toolHistory($inserted_tool->id);z
                         }   
                 }else{
                     //$toolHistory = $this->History->toolHistory($inserted_tool->id);
                 }
                if(!empty($result)){
 
                    $this->loadModel('ToolEquivalentIds');
                    $this->ToolEquivalentIds->deleteAll(['tools_id' => $tool->id]);
                    if(!empty($array1))
                    {
                        foreach ($array1 as $tools) {
                            $tool_equval = $this->ToolEquivalentIds->newEntity();
                            $tool_equivalent_adds = $this->ToolEquivalentIds->patchEntity($tool_equval, $this->request->getData());
                            $tool_equivalent_adds->tools_id = $tool->id;
                            $tool_equivalent_adds->tools_equivalent_id = $tools;
                            //debug($tool_equivalent_add); die;
                            $last_id = $this->ToolEquivalentIds->save($tool_equivalent_adds);
                            if(isset($last_id->id)){
                                //$this->History->toolEquivalentIdHistory($last_id->id,$toolHistory);
                            }
                        }
                    }

                }else{
                    if(!empty($toolEquivalentIds)){
                        foreach($toolEquivalentIds as $tools){
                            if(isset($tools->id)){
                               // $this->History->toolEquivalentIdHistory($tools->id,$toolHistory);
                            }
                        }
                    }
                }
                
           
                
                if (!empty($postdata['file']['name'])) {
                        $docname = preg_replace('/[^a-zA-Z0-9-_\.]/','',$postdata['file']['name']);
                        if ($postdata['file']['error'] == 0) {
                            if (move_uploaded_file($postdata['file']['tmp_name'], WWW_ROOT . 'img/uploads/tools/'.time()."_".$docname)) {
                                $fileUploaded = 1;
                            }
                        }
                }
                $modelArray = array('ToolEquivalentIds');
                $historyData = $this->History->fetchHistoryData('Tools',$id,'id',$modelArray);
                if($historyData){
                    $this->History->saveHistoryDatas($id,$historyData,'ToolHistory','tools_id','tool_equivalent_ids','','','ToolEquivalentIdHistory');
                }
                
                $this->loadModel('Notifications');
                $this->loadModel('Users');
                $notifications = $this->Notifications->newEntity();
                $notifications_add = $this->Notifications->patchEntity($notifications, $this->request->getData());
                $notifications_add->action = 'tool_update';
                $notifications_add->comments = '';
                $notifications_add->tool_id = $inserted_tool->id;
                $notifications_add->created_by = $users['id'];
                $enter = $this->Notifications->save($notifications_add);
                
                $template = 'tool_update';
               // $admin_email = $this->Users->find()->where(['user_role_id' => 1,'status' => 0])->hydrate(false)->toArray(); //ucomment for live user role query
                //pr($admin_email);
                $this->loadModel('Roleusers');
                $admin_email = $this->Roleusers->find()->select(['email' => 'Users.email'])->contain(['Users'])->where(['Users.status'=>0,'role_id IN' => [1]])->hydrate(false)->toArray();  //user role query changes
                $email_array = array();
                if (!empty($admin_email)) {
                    foreach ($admin_email as $email) {
                        $email_array[] = $email['email'];
                    }
                } else {
                    $email_array[] = Configure::read('email.admin_email');
                }

                $to = $email_array;
                
                $variables = array('comment' => 'updated','tooldetails' => $inserted_tool->tool_name,'register_url' =>  $register_url,'confirm_url' => $confirm_url, 'user_info' => $userinfo, 'site_url' => $site_url, 'toolid' => $id);
                
                $subject = Configure::read('email.admin_tool_updation_title');
                $return = $this->Custom->sendEmail($template, $to, $variables, $subject);
                if($refer_url){
                    $this->Flash->success(__('Tool updated successfully.'));
                    return $this->redirect(['action' => 'index','?' => $refer_url]);
//                    if($refer_url == '/'){
//                        return $this->redirect(['action' => 'index']);
//                    }else{
//                        return $this->redirect($refer_url);
//                    }
                }else{
                    $this->Flash->success(__('Tool updated successfully.'));
                    return $this->redirect(['action' => 'index']);
                }
            }
            $this->Flash->error(__('The tool could not be updated. Please, try again.'));
        }
        
        $select_ptypes = (!empty($tool->process_type_id)) ? explode(",",$tool->process_type_id) : "";
        $select_tags = (!empty($tool->process_type_id)) ? explode(",",$tool->process_type_id) : "";
        $tools = $this->Tools->find('all')->where(['Tools.id !=' => $tool->id,'Tools.status !=' => 2,'Tools.business_unit_id' => $users['business_unit']]);
        $equi_tools = array();
        foreach ($tools as $key => $value) {
            $equi_tools[$value['id']] = $value['tool_name'];
        }

        //$businessUnits = $this->Tools->BusinessUnits->find('list');
        
        $user_main_role_id = $this->request->session()->read('user_main_role_id');
        $businessUnits = array();
        $site_selected = $tool->site_id;
        if($user_main_role_id == 5) 
        {
            $businessUnits = $this->Tools->BusinessUnits->find('list',['keyField' => 'id','valueField'=>'name'])->where(['status'=>0])->order(['BusinessUnits.name' => 'asc']); 
            $businessUnits = $businessUnits->hydrate(false)->toArray();
            $businessUnits[0] = "Other";
        }
        else 
        {
            $businessUnits = $this->Tools->BusinessUnits->find('list',['keyField' => 'id','valueField'=>'name'])->where(['id'=>$users['business_unit'],'status'=>0])->order(['BusinessUnits.name' => 'asc']); 
            $businessUnits = $businessUnits->hydrate(false)->toArray();
        }
        
        //$processTypes = $this->Tools->ProcessType->find('list', ['limit' => 200]);
        //$ptypes = $this->Tools->ProcessType->find('all')->where(['ProcessType.status' => 0,'ProcessType.organization' => $users['business_unit']])->order(['ProcessType.process_type' => 'asc']); // Get all roles realted to users.
        $ptypes = $this->Tools->ProcessType->find('all')->where(['ProcessType.status' => 0,'ProcessType.site_id' => $site_selected])->order(['ProcessType.process_type' => 'asc']); // Get all roles realted to users.
        $processTypes = array();
        foreach ($ptypes as $key => $value) {
            $processTypes[$value['id']] = $value['process_type'];
        }
  
        $this->loadModel('Departments');

        $department = $this->Departments->find('list',['keyField' => 'id','valueField'=>'name'])->where(['business_unit_id'=>$tool->business_unit_id,'status'=>0]); 
        
        $this->loadModel('ToolsArea');
        //echo $selectedSites; 
//        $tool_area = $this->ToolsArea->find('list',['keyField' => 'id','valueField'=>'area'])->where(['status !='=>2])->order(['ToolsArea.area' => 'asc']);
            $this->loadmodel('Tags');
            $tags = $this->Tags->find('list',['keyField' => 'id','valueField'=>'tag_name'])->where(['status'=>0,'site_id' => $selectedSites]);



        $tool_area = $this->ToolsArea->find('list',['keyField' => 'id','valueField'=>'area'])->where(['status !='=>2,'site_id' => $selectedSites])->order(['ToolsArea.area' => 'asc']);
        $this->set(compact('selcetd_tag_ids', 'tags', 'currencySymbol','refer_url','selectedSites','japan_id','japanids','select_ptypes','site_selected','related_tools','tool','equi_tools', 'processTypes', 'businessUnits','tool_area','department','user_role_id','imec_ids','imec_id'));
        $this->set('_serialize', ['tool']);
    }
    
    
    public function history($id = null,$historyid = null) {
        if(empty($id)){
            return $this->redirect(['controller' => 'tools', 'action' => 'index']);
        }
        $tool = $this->Tools->get($id, [
            'contain' => []
        ]);
        $imec_id = Configure::read('imec_id');
        $users = $this->request->session()->read('Auth.User');
        $businessUnitId = $this->Auth->user('business_unit');
        $this->loadModel('BusinessUnits');
        $sites = $this->BusinessUnits->find()->select(['Sites.id','Sites.currency_symbol'])->contain(['Sites'])->where(['BusinessUnits.id' => $businessUnitId])->hydrate(false)->first();
        if(!empty($sites)){
            $selectedSitesUser = $sites['site']['id'];
        }
        $userid = $this->Auth->user('id');
        $this->loadModel('ToolEquivalentIds');
        $equivalent_types = $this->ToolEquivalentIds->find('all')->where(['ToolEquivalentIds.tools_id =' => $tool->id]);
        $related_tools = array();
        $toolEquivalentIds = array();
        foreach ($equivalent_types as $tools) {
            $related_tools[] =  $tools['tools_equivalent_id'];
            $toolEquivalentIds[] = $tools['id'];
        }
        
        //$processTypes = $this->Tools->ProcessType->find('list', ['limit' => 200]);
       // $ptypes = $this->Tools->ProcessType->find('all')->where(['ProcessType.status' => 0,'ProcessType.organization' => $users['business_unit']]); // Get all roles realted to users.
       $ptypes = $this->Tools->ProcessType->find('all')->where(['ProcessType.status' => 0])->order(['ProcessType.process_type' => 'asc']);
        $processTypes = array();
        foreach ($ptypes as $key => $value) {
            $processTypes[$value['id']] = $value['process_type'];
        }
        $select_ptypes = (!empty($tool->process_type_id)) ? explode(",",$tool->process_type_id) : "";
        $tools = $this->Tools->find('all')->where(['Tools.id !=' => $tool->id,'Tools.status !=' => 2,'Tools.business_unit_id' => $users['business_unit']]);
        $equi_tools = array();
        foreach ($tools as $key => $value) {
            $equi_tools[$value['id']] = $value['tool_name'];
        }
        
        //$businessUnits = $this->Tools->BusinessUnits->find('list');
        
        
        $businessUnits = array();
         $user_main_role_id = $this->request->session()->read('user_main_role_id');
        if($user_main_role_id == 5) 
        {
            $businessUnits = $this->Tools->BusinessUnits->find('list',['keyField' => 'id','valueField'=>'name'])->where(['status'=>0]); 
            $businessUnits = $businessUnits->hydrate(false)->toArray();
            $businessUnits[0] = "Other";
        }
        else 
        {
            $businessUnits = $this->Tools->BusinessUnits->find('list',['keyField' => 'id','valueField'=>'name'])->where(['id'=>$users['business_unit'],'status'=>0]); 
            $businessUnits = $businessUnits->hydrate(false)->toArray();
        }
        
  
        $this->loadModel('Departments');

        $department = $this->Departments->find('list',['keyField' => 'id','valueField'=>'name'])->where(['business_unit_id'=>$tool->business_unit_id,'status'=>0]); 
        $department = $department->hydrate(false)->toArray();
        $this->loadModel('ToolHistory');
        $tools_history_list = $this->ToolHistory->find()->contain([])->where(['tools_id' => $id])->order(['id' => 'DESC'])->hydrate(false)->toArray();
        $nextHistory = $this->ToolHistory->find()->select(['Id'=>'id','Created'=>'created','Modified'=>'modified'])->where(['id !='=>$historyid, 'id >=' => $historyid,'tools_id' => $id])->limit(1)->order(['id' => 'ASC'])->hydrate(false)->toArray();
        
        $compare_result = array();
        if($historyid){
            if(!empty($nextHistory)){
                
                $historyIdNext = $nextHistory[0]['Id'];
                
                $current_data_compare = $this->ToolHistory->get($historyIdNext, ['contain' => []])->toArray();
                //$current_data_compare = $this->Tools->get($id, ['contain' => []])->toArray();
                $history_data_compare = $this->ToolHistory->get($historyid, ['contain' => []])->toArray();
                $tools_history = $this->ToolHistory->get($historyid, ['contain' => []])->toArray();
                $compare_result = array_diff_assoc($history_data_compare,$current_data_compare);
                $tool = $this->ToolHistory->get($historyIdNext, ['contain' => []]);
                $this->loadModel('ToolEquivalentIdHistory');
                
                $equivalent_types = $this->ToolEquivalentIdHistory->find('all')->where(['ToolEquivalentIdHistory.tools_id =' => $historyIdNext]);
                $related_tools = array();
                $toolEquivalentIds = array();
                foreach ($equivalent_types as $tools) {
                    $related_tools[] =  $tools['tools_equivalent_id'];
                    $toolEquivalentIds[] = $tools['id'];
                }
                
                
                $equivalent_types = $this->ToolEquivalentIdHistory->find('all')->where(['ToolEquivalentIdHistory.tools_id =' => $historyid]);
                $related_tools_history = array();
                if(!empty($equivalent_types)){
                    foreach ($equivalent_types as $tools) {
                        $related_tools_history[] =  $tools['tools_equivalent_id'];
                    }
                }
                
                $relatedtoolshistory = [];
                if(!empty($relatedtoolshistory)){
                    $relatedtoolshistory[] = implode($related_tools_history,',');
                }
                
                $relatedtools = [];
                if(!empty($related_tools)){
                    $relatedtools[] = implode($related_tools,',');
                }
                
                $compare_result_equi_ids = array_diff_assoc($relatedtoolshistory,$relatedtools);
                
            }
        }
        
        $this->loadModel('Users');
        $allUsers = $this->Users->find('list', ['keyField' => 'id','valueField'=> function($row) { return $row['first_name'] . ' ' . $row['last_name'];}])->hydrate(false)->toArray();
                
        //pr($compare_result_equi_ids);
        $this->loadModel('ToolsArea');
     //   $tool_area = $this->ToolsArea->find('list',['keyField' => 'id','valueField'=>'area'])->where(['status !='=>2,'business_unit' => $users['business_unit']])->hydrate(false)->toArray();;
    // $tool_area = $this->ToolsArea->find('list',['keyField' => 'id','valueField'=>'area'])->where(['status !='=>2,'site_id' => $selectedSitesUser])->hydrate(false)->toArray();
    $tool_area = $this->ToolsArea->find('list',['keyField' => 'id','valueField'=>'area'])->where(['status !='=>2])->hydrate(false)->toArray();
        $this->set(compact('tools_history_list','compare_result','related_tools_history','compare_result_equi_ids','historyid','tools_history','allUsers','select_ptypes','related_tools','tool','equi_tools', 'processTypes', 'businessUnits','tool_area','department','imec_id'));
        $this->set('_serialize', ['tool']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Tool id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null) {
        $users = $this->request->session()->read('Auth.User');
        $userid = $this->Auth->user('id');
        $this->request->allowMethod(['post', 'delete']);
        $tool = $this->Tools->get($id);
        $data['status'] = 2;
        $data['hex_id'] = $tool->hex_id . "--" . $id;
        $tools = $this->Tools->patchEntity($tool, $data, ['validate' => 'status']);
        $tools->modified_by = $userid;
        if ($this->Tools->save($tools)) {
            $modelArray = array('ToolEquivalentIds');
            $historyData = $this->History->fetchHistoryData('Tools',$id,'id',$modelArray);
            if($historyData){
                $this->History->saveHistoryDatas($id,$historyData,'ToolHistory','tools_id','tool_equivalent_ids','','','ToolEquivalentIdHistory');
            }
            $this->Flash->success(__('The tool has been deleted.'));
        } else {
            $this->Flash->error(__('The tool could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
    
    
    // Get departments based on business Unit
      public function ajaxGetDepartments() {
        $id = ($_POST['id']) ? $_POST['id'] : null;
        $html = "";
         if($id == "2")
         {
             $html .= '<input type="text" name="external_department" id="external_department"  class="form-control">';
         }
         else
         {
            $this->loadModel('Departments');
             $html = '<select name="department_id" id="department_id"   class
             ="form-control department_id"><option>Please Select</option>';
             $departments = $this->Departments->find('all', ['conditions' => ['Departments.business_unit_id' => $id,'status'=>0]]);
             foreach($departments as $department)
             {
                 $html .= '<option value="'.$department->id.'">'.$department->name.'</option>';
             }
             $html .= '</select>';
         }
        echo $html;
        die;
    }
    
    public function ajaxGetTool() {
        $text = $_POST['id'];
        $html = "";
        if (!empty($text)) {
            if($text == "Multi"){
                $tools = $this->Tools->find('all', ['conditions' => ['Tools.status !=' => 2,'for_virtual' => 1]])->first();
                if (!empty($tools)) {
                    //echo $tools->process_type_id; die;
                    //$ptypes = $this->ProcessType->find('list', ['keyField' => 'id', 'valueField' => 'process_type'])->where(['ProcessType.id IN' => explode(",",$tools->process_type_id)])->order(['process_type' => 'ASC'])->hydrate(false)->toArray();
                    $html .= '<option value="">Please Select</option>';
                    $html .= '<option value="'.$tools['id'].'">'.$tools['tool_name'].'</option>';
                    echo $html;
                }
            }else{
                $tools = $this->Tools->find('list', ['keyField' => 'id', 'valueField' => 'tool_name'])->where(['Tools.status !=' => 2,'for_virtual !=' => 1])->hydrate(false)->toArray();
                //$tools = $this->Tools->find('all', ['conditions' => ['Tools.tool_name ' => $text]])->first();
                //pr($tools);
                if (!empty($tools)) {
                    $html .= '<option value="">Please Select</option>';
                    foreach($tools as $key => $value)
                    {
                        $html .= '<option value="'.$key.'">'.$value.'</option>';
                    }
                    //$html .= '<option value="'.$tools['id'].'">'.$tools['tool_name'].'</option>';
                    echo $html;
                }
            }
            
        }
         die;
    }

        /** Import Process New */
        public function exportData(){
        $this->toolExport();
        $template = '/Admin/Tools/tool_export';
        $this->render($template);         
        }
        public function importData()
        {
    	 $user_main_role_id = $this->request->session()->read('user_main_role_id');
        $user = $this->Auth->user();
        $user_role_id = $user_main_role_id;
        $access = Configure::read('import_menu_access');
        if (!in_array($user_role_id, $access)) {
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(['action' => 'index']);
        }
        $user = $this->request->session()->read('Auth.User');
        $this->loadModel('BusinessUnits');
        $businessUnitId = $this->Auth->user('business_unit');
        $user_role_id =$user_main_role_id;
        $sites = $this->BusinessUnits->find()->select(['Sites.id'])->contain(['Sites'])->where(['BusinessUnits.id' => $businessUnitId])->hydrate(false)->first();
        $current_user_id = $this->Auth->user('id');
		$import_folder = 'tools';
		$Data_to_insert = [];
		$Data_to_update = [];
		$sheetData = [];
		$head_data = [];
		$error = 0;
		$success = 0;
		if ($this->request->is('post')) {
			 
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
								 
								if($headCount!=13){
									throw new Exception("Invalid file template");
								}else{
                                   
                                   $this->loadModel('Sites');
                                    $this->loadModel('ProcessType');
                                    $this->loadModel('ToolsArea');
                                    $tooltypes = array( '1' => 'BEOL' , '2' => 'BOTH' , '0' => 'FEOL');
                                    
									$all_sites = $this->Sites->find('all')->select(['id','site_name'=>'lower(site_name)'])->where(['status'=>0])->hydrate(false)->toArray(); 
                                    
                                    $all_ptypes = $this->ProcessType->find('all')->select(['id','process_type'=>'lower(process_type)','site_id'])->where(['ProcessType.status in' => [0,2]])->hydrate(false)->toArray();

                                    $all_toolsArea = $this->ToolsArea->find('all')->select(['id','area'=>'lower(area)','site_id'])->where(['ToolsArea.status !=' => 2])->hydrate(false)->toArray();
                                    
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
                                             empty(trim($v[10])) && 
                                             empty(trim($v[11])) && 
                                             empty(trim($v[12]))
										){
											unset($sheetData[$k]);
											continue;//skip the row if all columns are empty
										}

										$err = '';
										$id = null; //(isset($v[0]) && trim($v[0])!='')?trim($v[0]):null;
										$site = (isset($v[0]) && trim($v[0])!='')?trim($v[0]):null;
                                         $ptype_name = (isset($v[1]) && trim($v[1])!='')?trim($v[1]):null;
                                         $toolOwner = (isset($v[2]) && trim($v[2])!='')?trim($v[2]):null;
                                         $toolName = (isset($v[3]) && trim($v[3])!='')?trim($v[3]):null;
                                         $toolOwnerEmail = (isset($v[4]) && trim($v[4])!='')?trim($v[4]):null;
                                         $toolManufacturer = (isset($v[5]) && trim($v[5])!='')?trim($v[5]):null;
                                         $hexId = (isset($v[6]) && trim($v[6])!='')?trim($v[6]):null;
                                         $toolArea = (isset($v[7]) && trim($v[7])!='')?trim($v[7]):null;
                                         $toolType = (isset($v[8]) && trim($v[8])!='')?trim($v[8]):null;
                                         $application = (isset($v[9]) && trim($v[9])!='')?trim($v[9]):'';
                                         $cost = (isset($v[10]) && trim($v[10])!='')?trim($v[10]):null;
                                         $memo = (isset($v[11]) && trim($v[11])!='')?trim($v[11]):'';
                                         $processes = (isset($v[12]) && trim($v[12])!='')?trim($v[12]):'';
                                        
                                             /** site id */
                                        $checkSiteID = $this->searchArray($all_sites,['site_name'=>$site]);
                                        $err .= (count($checkSiteID)==0)?'Invalid Site name, ':'';	
                                        $site_id = (!empty($checkSiteID))?$checkSiteID[0]['id']:0;
                                        if(is_null($id)){
                                            if(!in_array($user_main_role_id, Configure::read('tools_site_change_permission'))){
                                                $err .= ($sites['site']['id'] != $site_id)?'You cannot add any other site name except your own, ':'';
                                            }
                                        }

                                         /** Validating Data */										
                                         $err .= (is_null($site))?'Site Name is required, ':'';
                                         $err .= (is_null($ptype_name))?'Process Area is required, ':'';
                                         $err .= (is_null($toolOwner))?'Tool Owner is required, ':'';
                                         $err .= (is_null($toolName))?'Tool Name is required, ':'';
                                         $err .= (is_null($toolManufacturer))?'Tool Manufacturer is required, ':'';
                                         if($site_id == 1){
                                            $err .= (is_null($hexId))?'Hex Id is required, ':'';
                                         }
                                         
                                         $err .= (is_null($toolArea))?'Tool Area is required, ':'';
                                         $err .= (is_null($toolType))?'Tool Type is required, ':'';
                                         $err .= (is_null($cost))?'Cost is required, ':'';
                                         $err .= (is_numeric($cost))?'':'Cost should be numeric, ';
                                         $err .= ($cost>=0)?'':'Cost should be greater than 0, ';
                                         if(!(is_null($toolOwnerEmail))){
                                            if(is_null($id)){
                                            //$err .= (!preg_match("/^([a-z0-9?\+_\-]+)(\.[a-z0-9?\+_\-]+)*@([a-z0-9?\-]+\.)+[a-z]{2,6}$/ix", $toolOwnerEmail)) ? 'Email should be valid, ' : '';
                                            }
                                         }
										
                                        
                                        if(!is_null($id)){
                                             $checkDuplicate = $this->searchArray($sheetData,[0=>$id]);
                                             $err .= (count($checkDuplicate)>1)?'Duplicate ID in sheet, ':''; 
                                             
                                             
                                        }
                                        
                                        $typekey = array_search(strtoupper($toolType), $tooltypes);
                                        $err .= (!array_key_exists($typekey,$tooltypes))?'Invalid Tool Type, ':'';



                                        $ptypes = '';
                                        $ptype_arr = explode(",",$ptype_name);
                                        /** process type id */
                                        
                                        foreach($ptype_arr as $ptype_ar)
                                        {
                                            $checkPtypeID = $this->searchArray($all_ptypes,['process_type'=>$ptype_ar]);
                                            if(count($checkPtypeID)==0){
                                                $ptype_data = $this->insert_process_type($site_id,$ptype_ar,$user);
                                                unset($all_ptypes);
                                            $all_ptypes = $ptype_data['all_ptypes'];
                                            $ptype_id = $ptype_data['ptype_id'];                                             
                                            }else{
                                                $ptype_id = $checkPtypeID[0]['id'];
                                            }
                                            $ptypes .= $ptype_id . ',';
                                        }
                                        
                                        
                                        /** tools area id */
                                        $checkToolAreaID = $this->searchArray($all_toolsArea,['area'=>$toolArea,'site_id' => $site_id]);
                                        //$checkToolAreaID = $this->searchArray($all_toolsArea,['area'=>$toolArea]);
                                          if(count($checkToolAreaID)==0){
                                                $tool_data = $this->insert_tool_area($site_id,$toolArea,$user);
                                                unset($all_toolsArea);
                                            $all_toolsArea = $tool_data['all_ptypes'];
                                            $toolarea_id = $tool_data['ptype_id'];                                             
                                            }else{
                                                $toolarea_id = $checkToolAreaID[0]['id'];
                                            }
                                        $err .= ((int)$toolarea_id>0)?'':'Invalid Tool Area, ';

                                        
                                        

                                          $checkDuplicate = $this->searchArray($sheetData,[7=>$hexId]);
                                          $err .= (count($checkDuplicate)>1)?'Duplicate HEX ID in sheet, ':''; 
 
                                         $checkNameInDB = 1;
                                         if(!is_null($id)){
                                             $check_record = $this->Tools->find('all')->select(['id'])->where(['status in'=>[0,1,3],'id'=>$id])->hydrate(false)->toArray(); 
                                             if(!in_array($user_main_role_id, Configure::read('tools_site_change_permission'))){
                                                $check_site = $this->Tools->find('all')->select(['site_id'])->where(['id'=>$id])->hydrate(false)->first();
                                                //print_r($check_site['site_id']); die();
                                                $err .= ($site_id != $check_site['site_id'])?'You cannot update tool of any other site name except your own, ':'';
                                            } 
                                             $err .= (empty($check_record))?'Invalid ID, ':'';
                                             $checkNameInDB = (empty($check_record))?0:1;
                                         }
                                                                             
                                            //  $check_record = $this->Tools->find('all')->select(['id'])->where(['status in'=>[0],'hex_id'=>$hexId])->hydrate(false)->toArray();  
                                            //  if(!empty($check_record)){
                                            //      $err .= ($check_record[0]['id']!=(int)$id)?'Hex ID already exist in DB, ':'';
                                            //  }
                                         
                                         
                                        
 
                                         if(trim($err)!=''){ $error++; $err = rtrim($err,', ');}
                                         $sheetData[$k]['errors'] = $err;
                                         /** //Validating Data */
 
                                         
                                         $hexId = ($site_id == 1)?$hexId:'';
 
                                         /** Setting data array  */ 
                                         if(is_null($id)){
                                           
                                              
                                             $Data_to_insert[] = [
                                                 'process_type_id'=> trim($ptypes,","),
                                                 'site_id'=> $site_id,
                                                 'tool_manufacturer'=> $toolManufacturer,
                                                 'tool_name'=> $toolName,
                                                 'hex_id'=> $hexId,
                                                 'tool_owner'=> $toolOwner,
                                                 'tool_owner_email'=> $toolOwnerEmail,
                                                 'area'=> $toolarea_id,
                                                 'application'=> $application,
                                                 'tool_type'=> $typekey,
                                                 'processes'=> $processes,
                                                 'Memo'=> $memo,
                                                 'cost'=> $cost,
                                                 'status'=> 0,
                                                 'created_by'=> $current_user_id 
                                             ];	
                                                                                      
                                         }else{
                                             $Data_to_update[] = [
                                                 'id' => $id,
                                                 'process_type_id'=> trim($ptypes,","),
                                                 'site_id'=> $site_id,
                                                 'tool_manufacturer'=> $toolManufacturer,
                                                 'tool_name'=> $toolName,
                                                 'hex_id'=> $hexId,
                                                 'tool_owner'=> $toolOwner,
                                                 'tool_owner_email'=> $toolOwnerEmail,
                                                 'area'=> $toolarea_id,
                                                 'application'=> $application,
                                                 'tool_type'=> $typekey,
                                                 'processes'=> $processes,
                                                 'Memo'=> $memo,
                                                 'cost'=> $cost,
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
                                                /** Soft Delete currently active records */
                                                $current_records = $this->Tools->find('list',['keyField' => 'id','valueField'=>'status'])->where(['status !=' => 2])->hydrate(false)->toArray(); 
                                               // print_r($current_records); exit;
                                            if(count($current_records) > 0) {
                                                foreach($current_records as $k=>$v) {
                                                    $vv = array();
                                                    /** Saving single product */
                                                    $entity = $this->Tools->find('all')->where(['id'=>$k])->first();
                                                  $vv = [
                                                      'prev_status' => $v,
                                                        'modified_by' => $current_user_id,
                                                        'deleted_by_import_id' => $import_log_id,
                                                        'comments' => "deleted through import new sheet",
                                                        'modified' =>  date('Y-m-d H:i:s'),
                                                        'status' => 2

                                                
                                                  ];
                                                   
                                                    $patched = $this->Tools->patchEntity($entity, $vv); 
                                                    // print_r($patched->errors());
                                                    $result = $this->Tools->save($patched); 
                                                    //echo"<pre>"; print_r($result); exit;
                                                    // Saving history
                                                    
                                                    $modelArray = array('ToolEquivalentIds');
                                                    $historyData = $this->History->fetchHistoryData('Tools',$k,'id',$modelArray);
                                                    if($historyData){
                                                        $this->History->saveHistoryDatas($k,$historyData,'ToolHistory','tools_id','tool_equivalent_ids','','','ToolEquivalentIdHistory');
                                                    }
                                                    $this->loadModel('Notifications');
                                                    $this->loadModel('Users');
                                                    $notifications = $this->Notifications->newEntity();
                                                    $notifications_add = $this->Notifications->patchEntity($notifications, $this->request->getData());
                                                    $notifications_add->action = 'tool_update';
                                                    $notifications_add->comments = '';
                                                    $notifications_add->tool_id = $k;
                                                    $notifications_add->created_by = $current_user_id;
                                                    $enter = $this->Notifications->save($notifications_add);

                                                    /** //Saving single product */
                                                }
                                            }

                                            /** Soft Delete currently active records */
                                            //    $stmt = $connection->execute(
                                            //        'UPDATE tools SET 
                                            //        prev_status= status,
                                            //        modified_by = '.$current_user_id.', 
                                            //        deleted_by_import_id = '.$import_log_id.', 
                                            //        modified = "'.date('Y-m-d H:i:s').'", 
                                            //        status = 2 
                                            //        where status != 2'
                                            //     ); 
 
                                                /** //Soft Delete currently active records */
                                                foreach($Data_to_insert as $key=>$val){
                                                   // print_r($val); die();
                                                    $entity =  $this->Tools->newEntity();
                                                    $patched = $this->Tools->patchEntity($entity, $val);
                                                    $result = $this->Tools->save($patched); 
                                                   
                                                    if($result) {
                                                      // Saving history
                                                 
                                                        $modelArray = array('ToolEquivalentIds');
                                                        $historyData = $this->History->fetchHistoryData('Tools',$result->id,'id',$modelArray);
                                                        if($historyData){
                                                        $this->History->saveHistoryDatas($result->id,$historyData,'ToolHistory','tools_id','tool_equivalent_ids','','','ToolEquivalentIdHistory');
                                                        }   
                                                    }  
                                                    $this->loadModel('Notifications');
                                                    $this->loadModel('Users');
                                                    $notifications = $this->Notifications->newEntity();
                                                    $notifications_add = $this->Notifications->patchEntity($notifications, $this->request->getData());
                                                    $notifications_add->action = 'tool_update';
                                                    $notifications_add->comments = 'Add';
                                                    $notifications_add->tool_id = $result->id;
                                                    $notifications_add->created_by = $current_user_id;
                                                    $enter = $this->Notifications->save($notifications_add);   
                                                }
                                                // $entity =  $this->Tools->newEntities($Data_to_insert);												  
                                                // $result = $this->Tools->saveMany($entity);                                                
                                             }
                                             /** //Adding new records */
 
                                             foreach($Data_to_update as $kk=>$vv){
                                                 /** Check and insert if first entry not exist in history */
                                                 $modelArray = array('ToolEquivalentIds'); 
                                                $this->History->check_previous_history('Tools','id',$vv['id'],'ToolHistory','tools_id',$vv['id'],$modelArray,'tool_equivalent_ids','','','ToolEquivalentIdHistory');
                                                /** Check and insert if first entry not exist in history */

                                                /** Saving single product */
                                                
                                                 /** Saving single product */
                                                 $entity =  $this->Tools->find('all')->where(['id'=>$vv['id']])->first();
                                                    
                                                 $patched = $this->Tools->patchEntity($entity, $vv); 
                                                 $result = $this->Tools->save($patched); 
                                                 
                                                 // Saving history
                                                 
                                                 $modelArray = array('ToolEquivalentIds');
                                                 $historyData = $this->History->fetchHistoryData('Tools',$vv['id'],'id',$modelArray);
                                                 if($historyData){
                                                     $this->History->saveHistoryDatas($vv['id'],$historyData,'ToolHistory','tools_id','tool_equivalent_ids','','','ToolEquivalentIdHistory');
                                                 }
                                                 $this->loadModel('Notifications');
                                                 $this->loadModel('Users');
                                                 $notifications = $this->Notifications->newEntity();
                                                 $notifications_add = $this->Notifications->patchEntity($notifications, $this->request->getData());
                                                 $notifications_add->action = 'tool_update';
                                                 $notifications_add->comments = '';
                                                 $notifications_add->tool_id = $vv['id'];
                                                 $notifications_add->created_by = $current_user_id;
                                                 $enter = $this->Notifications->save($notifications_add);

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
         $template = '/Admin/Tools/Import/import_data';
        $this->render($template);
     }
     
    function importDataHistory(){
        $template = '/Admin/Tools/Import/import_data_history';
        $this->render($template);
    }
    function rollBackSheetData($ImportLogId){
        //echo $ImportLogId; exit;
        $current_user_id = $this->Auth->user('id'); 
        $this->loadModel('ImportLogs');
        $this->loadModel('Tools');
        $this->loadModel('ToolHistory');

        $result = $this->ImportLogs->find()->update()->set([
                    'is_rolled_back' => 1,
                    'rolled_back_by' => $current_user_id,
                    'rolled_back_at' => date('Y-m-d H:i:s'),
                ])->where([
                    'id' => $ImportLogId
                ])->execute();
        $connection = ConnectionManager::get('default');         
        
        
        // $stmt = $connection->execute(
        //     'UPDATE tools SET 
        //         prev_status= status,
        //         modified_by = '.$current_user_id.', 
        //         import_log_id = null, 
        //         deleted_by_import_id = null, 
        //         comments = "deleted through rollback", 
        //         modified = "'.date('Y-m-d H:i:s').'", 
        //         status = 2 
        //         where status != 2'
        //     );
            
            $current_records = $this->Tools->find('list',['keyField' => 'id','valueField'=>'status'])->where(['status !=' => 2])->hydrate(false)->toArray(); 
           // print_r($current_records); exit;
            if(count($current_records) > 0) {
                foreach($current_records as $k=>$v) {
                    /** Saving single product */
                    $entity =  $this->Tools->find('all')->where(['id'=>$k])->first();
                     $vv = [
                    'prev_status' => $v,
                    'modified_by' => $current_user_id,
                    'import_log_id' => null,
                    'deleted_by_import_id' => null,
                    'comments' => "deleted through rollback",
                    'modified' =>  date('Y-m-d H:i:s'),
                    'status' => 2
                ];
                     $patched = $this->Tools->patchEntity($entity, $vv); 
                    $result = $this->Tools->save($patched); 
                    
                    // Saving history
                    
                    $modelArray = array('ToolEquivalentIds');
                    $historyData = $this->History->fetchHistoryData('Tools',$k,'id',$modelArray);
                    if($historyData){
                        $this->History->saveHistoryDatas($k,$historyData,'ToolHistory','tools_id','tool_equivalent_ids','','','ToolEquivalentIdHistory');
                    }
                    $this->loadModel('Notifications');
                    $this->loadModel('Users');
                    $notifications = $this->Notifications->newEntity();
                    $notifications_add = $this->Notifications->patchEntity($notifications, $this->request->getData());
                    $notifications_add->action = 'tool_update';
                    $notifications_add->comments = '';
                    $notifications_add->tool_id = $k;
                    $notifications_add->created_by = $current_user_id;
                    $enter = $this->Notifications->save($notifications_add);

                    /** //Saving single product */
                }
            }

            $records = $this->ToolHistory->find('list', ['keyField' => 'tools_id', 'valueField' => 'prev_status'])->where(['deleted_by_import_id' => $ImportLogId])->hydrate(false)->toArray();
            //print_r($records); exit;   
            //$records = !empty($records)?implode(',',$records):'';
            
        if($records!=''){
            //print_r($records); exit;
            foreach($records as $record=>$status) {

                $Data_to_update[] = [
                    'id'=>$record,
                   'status' => $status,
                   'modified_by'=>$current_user_id,
                   'import_log_id'=> null,
                   'deleted_by_import_id'=> null,
                   'comments'=> "deleted through rollback",
                   'modified'=> date('Y-m-d H:i:s'),
                ];
            }
            //print_r($Data_to_update); exit;
                foreach($Data_to_update as $kk=>$vv){
                /** Check and insert if first entry not exist in history */
                $modelArray = array('ToolEquivalentIds'); 
            $this->History->check_previous_history('Tools','id',$vv['id'],'ToolHistory','tools_id',$vv['id'],$modelArray,'tool_equivalent_ids','','','ToolEquivalentIdHistory');
            /** Check and insert if first entry not exist in history */

            /** Saving single product */
            
                /** Saving single product */
                $entity =  $this->Tools->find('all')->where(['id'=>$vv['id']])->first();
                
                $patched = $this->Tools->patchEntity($entity, $vv); 
                $result = $this->Tools->save($patched); 
                
                // Saving history
                
                $modelArray = array('ToolEquivalentIds');
                $historyData = $this->History->fetchHistoryData('Tools',$vv['id'],'id',$modelArray);
                if($historyData){
                    $this->History->saveHistoryDatas($vv['id'],$historyData,'ToolHistory','tools_id','tool_equivalent_ids','','','ToolEquivalentIdHistory');
                }
                $this->loadModel('Notifications');
                $this->loadModel('Users');
                $notifications = $this->Notifications->newEntity();
                $notifications_add = $this->Notifications->patchEntity($notifications, $this->request->getData());
                $notifications_add->action = 'tool_update';
                $notifications_add->comments = '';
                $notifications_add->tool_id = $vv['id'];
                $notifications_add->created_by = $current_user_id;
                $enter = $this->Notifications->save($notifications_add);

                /** //Saving single product */
            }
         // $connection = ConnectionManager::get('default');         
        //    $stmt = $connection->execute(
        //     'UPDATE tools SET 
        //         status= prev_status,
        //         modified_by = '.$current_user_id.', 
        //         import_log_id = null, 
        //         deleted_by_import_id = null, 
        //         comments = "deleted through rollback", 
        //         modified = "'.date('Y-m-d H:i:s').'"
        //         where id in ('.$records.')'
        //     );   
        }          
        $this->Flash->success(__('Success!!! Selected sheet has been rolled back'));                
        return $this->redirect(['action' => 'importDataHistory']);                 
         
    }
    function viewDataImportHistory($ImportLogId){
        
        $this->loadModel('ToolHistory');
         
        $condition['ToolHistory.import_log_id'] = $ImportLogId;            
        $new_values = $this->ToolHistory->find()->contain(['ToolsArea',
                            'Sites'=>function($q){ return $q->select(['id','site_name']);}
                            ])->where($condition)->hydrate(false)->toArray(); 
            
        $condition = [];    
        $condition['ToolHistory.deleted_by_import_id'] = $ImportLogId;            
        $old_values = $this->ToolHistory->find()->contain(['ToolsArea',
                            'Sites'=>function($q){ return $q->select(['id','site_name']);}
                            ])->where($condition)->hydrate(false)->toArray();     
         $ptypes = $this->Tools->ProcessType->find('all')->where([])->order(['ProcessType.process_type' => 'asc'])->hydrate(false)->toArray();               
         $processTypes = array();
         foreach ($ptypes as $key => $value) {
             $processTypes[$value['id']] = $value['process_type'];
         }  
                        
        $this->set(compact('new_values','old_values','processTypes')); 
        $template = '/Admin/Tools/Import/view_data_import_history';
        $this->render($template);
    }
    
    function sampleDataFile(){
         $header_data = [             
            'Site Name (Required)',
             'Process Area (Required)',
             'Tool Owner (Required)',
             'Tool Name (Required)',
             'Tool Owner Email (Optional)',
             'Tool Manufacturer (Required)',
             'Hex Id (Required if Site is TTCA Albany)',
             'Tool Area (Required)',
             'Tool Type (Required)',
             'Application (Optional)',
             'Cost (Required)',
             'Memo (Optional)',
             'Processes (Optional)'
        ];
        $this->export_sheet($header_data,'tools_sample_template');
        exit;
    }
    /** //Import Process New */

     /** import Process */
    public function import(){	
         $user = $this->Auth->user();
        $user_main_role_id = $this->request->session()->read('user_main_role_id');
        $user_role_id = $user_main_role_id;
        $access = Configure::read('import_menu_access');
        if (!in_array($user_role_id, $access)) {
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(['action' => 'index']);
        }
        $this->loadModel('BusinessUnits');
        $businessUnitId = $this->Auth->user('business_unit');
        $user_role_id =$user_main_role_id;
        $sites = $this->BusinessUnits->find()->select(['Sites.id'])->contain(['Sites'])->where(['BusinessUnits.id' => $businessUnitId])->hydrate(false)->first();
        $selectedSites = '';
        if(!empty($sites)){
            $selectedSites = $sites['site']['id'];
        }
    //   print_r( $sites['site']['id']);
         $current_user_id = $this->Auth->user('id');
         $import_folder = 'tools';
         $Data_to_insert = [];
         $Data_to_update = [];
         $sheetData = [];
         $head_data = [];
         $error = 0;
         $success = 0;
         if ($this->request->is('post')) {
              
             $connection = ConnectionManager::get('default');
             try{
                 $posted_data = $this->request->data();
                 if(!empty($posted_data)){

                     $selected_site = $posted_data['site_id'];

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
                            
                             if (Configure::read('IMAC_START') == 0) {
                                 if ($selected_site == Configure::read('imec_id') ) {
                                    $head_data[11] = 'Lot Turn (Required)';
                                }
                            }                               
                                                        
                             if(!empty($sheetData)){ /** Checking if uploaded sheet empty */
                                  
                                if( Configure::read('IMAC_START') == 0){
                                }
                                if($headCount!=14){
                                     throw new Exception("Invalid file template");
                                 }else{
                                    
                                    $this->loadModel('Sites');
                                    $this->loadModel('ProcessType');
                                    $this->loadModel('ToolsArea');
                                    $tooltypes = array( '1' => 'BEOL' , '2' => 'BOTH' , '0' => 'FEOL');
                                    
									$all_sites = $this->Sites->find('all')->select(['id','site_name'=>'lower(site_name)'])->where(['status'=>0])->hydrate(false)->toArray(); 
                                     
                                    $all_ptypes = $this->ProcessType->find('all')->select(['id','process_type'=>'lower(process_type)','site_id'])->where(['ProcessType.status in' => [0,2]])->hydrate(false)->toArray();

                                    $all_toolsArea = $this->ToolsArea->find('all')->select(['id','area'=>'lower(area)','site_id'])->where(['ToolsArea.status !=' => 2])->hydrate(false)->toArray();

                                     /** get imported site */
                                    $imported_site = isset($sheetData[0][1])?$sheetData[0][1]:null;
                                    
                                    $imported_site_id = $this->searchArray($all_sites,['site_name'=>$imported_site]);
                                    $site_id = (!empty($imported_site_id))?$imported_site_id[0]['id']:0;
                            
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
                                             empty(trim($v[10])) && 
                                             empty(trim($v[11])) && 
                                             empty(trim($v[12])) && 
                                             empty(trim($v[13]))  
                                         ){
                                             unset($sheetData[$k]);
                                             continue;//skip the row if all columns are empty
                                         }
 
                                         $err = '';
                                         $id = (isset($v[0]) && trim($v[0])!='')?trim($v[0]):null;
                                         $site = (isset($v[1]) && trim($v[1])!='')?trim($v[1]):null;
                                         $ptype_name = (isset($v[2]) && trim($v[2])!='')?trim($v[2]):null;
                                         $toolOwner = (isset($v[3]) && trim($v[3])!='')?trim($v[3]):null;
                                         $toolName = (isset($v[4]) && trim($v[4])!='')?trim($v[4]):null;
                                         $toolOwnerEmail = (isset($v[5]) && trim($v[5])!='')?trim($v[5]):null;
                                         $toolManufacturer = (isset($v[6]) && trim($v[6])!='')?trim($v[6]):null;
                                         $hexId = (isset($v[7]) && trim($v[7])!='')?trim($v[7]):null;
                                         $toolArea = (isset($v[8]) && trim($v[8])!='')?trim($v[8]):null;
                                         $toolType = (isset($v[9]) && trim($v[9])!='')?trim($v[9]):null;
                                         $application = (isset($v[10]) && trim($v[10])!='')?trim($v[10]):'';
                                         $cost = (isset($v[11]) && trim($v[11])!='')?trim($v[11]):null;
                                         $memo = (isset($v[12]) && trim($v[12])!='')?trim($v[12]):'';
                                         $processes = (isset($v[13]) && trim($v[13])!='')?trim($v[13]):'';
                                          
                                            /** site id */
                                         //   echo $site."<br>";
                                        $checkSiteID = $this->searchArray($all_sites,['site_name'=>$site]);
                                        $err .= (count($checkSiteID)==0)?'Invalid Site name, ':'';	
                                       // echo '<pre>'; print_r($checkSiteID); die;
                                        $site_id = (!empty($checkSiteID))?$checkSiteID[0]['id']:0;
                                        
                                        if(is_null($id)){
                                            if(!in_array($user_main_role_id, Configure::read('tools_site_change_permission'))){
                                                $err .= ($sites['site']['id'] != $site_id)?'You cannot add any other site name except your own, ':'';
                                            }
                                        }

                                        if($selected_site != "all" && $selected_site != '') {
                                            $err .= ($selected_site != $site_id)?'Tool belongs to different site, ':'';
                                        }
                                        
                                         /** Validating Data */										
                                         $err .= (is_null($site))?'Site Name is required, ':'';
                                         $err .= (is_null($ptype_name))?'Process Area is required, ':'';
                                         if (Configure::read('IMAC_START') == 0) {
                                            if($selected_site !== Configure::read('imec_id')){
                                                $err .= (is_null($toolOwner))?'Tool Owner is required, ':'';
                                            }
                                         }


                                         $err .= (is_null($toolName))?'Tool Name is required, ':'';
                                         $err .= (is_null($toolManufacturer))?'Tool Manufacturer is required, ':'';
                                         if($site_id == 1){
                                            $err .= (is_null($hexId))?'Hex Id is required, ':'';
                                         }
                                         
                                         $err .= (is_null($toolArea))?'Tool Area is required, ':'';
                                        
                                         if (Configure::read('IMAC_START') == 0) {
                                            if ($selected_site !== Configure::read('imec_id')) {
                                                $err .= (is_null($toolType))?'Tool Type is required, ':'';
                                            }
                                        }

                                        

                                        if (Configure::read('IMAC_START') == 0) {
                                            if ($selected_site !== Configure::read('imec_id')) {
                                                $err .= (is_null($cost))?'Cost is required, ':'';
                                                $err .= (is_numeric($cost))?'':'Cost should be numeric, ';
                                                $err .= ($cost>=0)?'':'Cost should be greater than 0, ';
                                            }else{
                                                $err .= (is_null($cost))?'Lot Turn is required, ':'';
                                                $err .= (is_numeric($cost))?'':'Lot Turn should be numeric, ';
                                                $err .= ($cost>=0)?'':'Lot Turn should be greater than 0, ';
                                            }
                                        }

                                         
                                         
                                         if(!(is_null($toolOwnerEmail))){
                                            if(is_null($id)){
                                            $err .= (!preg_match("/^([a-z0-9\+_\-]+)(\.[a-z0-9\+_\-]+)*@([a-z0-9\-]+\.)+[a-z]{2,6}$/ix", $toolOwnerEmail)) ? 'Email should be valid, ' : '';
                                            }
                                         }
                                         
                                           
                                         
                                        //  $err .= $this->str_len('Name',$name,255);
                                        //  $err .= $this->str_len('Abbreviated name',$abbr,255);
                                        //  $err .= $this->str_len('sales_person_email',$sales_person_email,100);
                                        //  $err .= $this->str_len('ship_person_email',$ship_person_email,100);
                                        //  $err .= $this->str_len('purchase_person_email',$purchase_person_email,100); 
 
                                       
                                         if(!is_null($id)){
                                             $checkDuplicate = $this->searchArray($sheetData,[0=>$id]);
                                             $err .= (count($checkDuplicate)>1)?'Duplicate ID in sheet, ':''; 
                                             
                                             
                                        }
                                        
                                        $typekey = array_search(strtoupper($toolType), $tooltypes);
                                        
                                        if (Configure::read('IMAC_START') == 0) {
                                            if ($selected_site !== Configure::read('imec_id')) {
                                                $err .= (!array_key_exists($typekey,$tooltypes))?'Invalid Tool Type, ':'';
                                            }
                                        }
                                        
                                        $ptypes = '';
                                        $ptype_arr = explode(",",$ptype_name);
                                        /** process type id */
                                        
                                        foreach($ptype_arr as $ptype_ar)
                                        {

                                        //    print_r($ptype_ar); die();
                                            $checkPtypeID = $this->searchArray($all_ptypes,['process_type'=>$ptype_ar]);
                                            $err .= (count($checkPtypeID)==0)?'Invalid Process Area, ':'';
                                            $ptype_id = (!empty($checkPtypeID))?$checkPtypeID[0]['id']:0;
                                            $ptypes .= $ptype_id . ',';
                                        }
                                        
                                        
                                        /** tools area id */
                                        $checkToolAreaID = $this->searchArray($all_toolsArea,['area'=>$toolArea,'site_id' => $site_id]);
                                      //  $checkToolAreaID = $this->searchArray($all_toolsArea,['area'=>$toolArea]);
                                        $err .= (count($checkToolAreaID)==0)?'Invalid Tool Area, ':'';
                                        $toolarea_id = (!empty($checkToolAreaID))?$checkToolAreaID[0]['id']:0;
                                        if(!empty($checkToolAreaID)){$err .= $site_id==$checkToolAreaID[0]['site_id']?'':'Kindly select tools area of '.$site;}

                                         // $checkDuplicate = $this->searchArray($sheetData,[2=>$name]);
                                         // $err .= (count($checkDuplicate)>1)?'Duplicate name in sheet, ':''; 
 
                                         $checkNameInDB = 1;
                                         if(!is_null($id)){
                                             $check_record = $this->Tools->find('all')->select(['id'])->where(['status in'=>[0,1,3],'id'=>$id])->hydrate(false)->toArray(); 
                                             if(!in_array($user_main_role_id, Configure::read('tools_site_change_permission'))){
                                                $check_site = $this->Tools->find('all')->select(['site_id'])->where(['id'=>$id])->hydrate(false)->first();
                                                //print_r($check_site['site_id']); die();
                                                $err .= ($site_id != $check_site['site_id'])?'You cannot update tool of any other site name except your own, ':'';
                                            } 
                                             $err .= (empty($check_record))?'Invalid ID, ':'';
                                             $checkNameInDB = (empty($check_record))?0:1;
                                         }
                                                                             
                                             $check_record = $this->Tools->find('all')->select(['id'])->where(['status in'=>[0],'hex_id'=>$hexId])->hydrate(false)->toArray();  
                                             if(!empty($check_record)){
                                                 $err .= ($check_record[0]['id']!=(int)$id)?'Hex ID already exist in DB, ':'';
                                             }
                                         
                                         
                                        
 
                                         if(trim($err)!=''){ $error++; $err = rtrim($err,', ');}
                                         $sheetData[$k]['errors'] = $err;
                                         /** //Validating Data */
 
                                         
                                         $hexId = ($site_id == 1)?$hexId:'';
                                             
                                         /** Setting data array  */ 
                                         if(is_null($id)){
                                           
                                              
                                             $Data_to_insert[] = [
                                                 'process_type_id'=> trim($ptypes,","),
                                                 'site_id'=> $site_id,
                                                 'tool_manufacturer'=> $toolManufacturer,
                                                 'tool_name'=> $toolName,
                                                 'hex_id'=> $hexId,
                                                 'tool_owner'=> $toolOwner,
                                                 'tool_owner_email'=> $toolOwnerEmail,
                                                 'area'=> $toolarea_id,
                                                 'application'=> $application,
                                                 'tool_type'=> $typekey,
                                                 'processes'=> $processes,
                                                 'Memo'=> $memo,
                                                 'cost'=> $cost,
                                                 'status'=> 0,
                                                 'created_by'=> $current_user_id 
                                             ];	
                                                                                      
                                         }else{
                                             $Data_to_update[] = [
                                                 'id' => $id,
                                                 'process_type_id'=> trim($ptypes,","),
                                                 'site_id'=> $site_id,
                                                 'tool_manufacturer'=> $toolManufacturer,
                                                 'tool_name'=> $toolName,
                                                 'hex_id'=> $hexId,
                                                 'tool_owner'=> $toolOwner,
                                                 'tool_owner_email'=> $toolOwnerEmail,
                                                 'area'=> $toolarea_id,
                                                 'application'=> $application,
                                                 'tool_type'=> $typekey,
                                                 'processes'=> $processes,
                                                 'Memo'=> $memo,
                                                 'cost'=> $cost,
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
                                                    $entity =  $this->Tools->newEntity();
                                                    $patched = $this->Tools->patchEntity($entity, $val);
                                                    $result = $this->Tools->save($patched); 
                                                   
                                                    if($result) {
                                                      // Saving history
                                                 
                                                        $modelArray = array('ToolEquivalentIds');
                                                        $historyData = $this->History->fetchHistoryData('Tools',$result->id,'id',$modelArray);
                                                        if($historyData){
                                                        $this->History->saveHistoryDatas($result->id,$historyData,'ToolHistory','tools_id','tool_equivalent_ids','','','ToolEquivalentIdHistory');
                                                        }   
                                                    }  
                                                    $this->loadModel('Notifications');
                                                    $this->loadModel('Users');
                                                    $notifications = $this->Notifications->newEntity();
                                                    $notifications_add = $this->Notifications->patchEntity($notifications, $this->request->getData());
                                                    $notifications_add->action = 'tool_update';
                                                    $notifications_add->comments = 'Add';
                                                    $notifications_add->tool_id = $result->id;
                                                    $notifications_add->created_by = $current_user_id;
                                                    $enter = $this->Notifications->save($notifications_add);   
                                                }
                                                // $entity =  $this->Tools->newEntities($Data_to_insert);												  
                                                // $result = $this->Tools->saveMany($entity);                                                
                                             }
                                             /** //Adding new records */
 
                                             foreach($Data_to_update as $kk=>$vv){
                                                 /** Check and insert if first entry not exist in history */
                                                 $modelArray = array('ToolEquivalentIds'); 
                                                $this->History->check_previous_history('Tools','id',$vv['id'],'ToolHistory','tools_id',$vv['id'],$modelArray,'tool_equivalent_ids','','','ToolEquivalentIdHistory');
                                                /** Check and insert if first entry not exist in history */

                                                /** Saving single product */
                                                
                                                 /** Saving single product */
                                                 $entity =  $this->Tools->find('all')->where(['id'=>$vv['id']])->first();
                                                    
                                                 $patched = $this->Tools->patchEntity($entity, $vv); 
                                                 $result = $this->Tools->save($patched); 
                                                 
                                                 // Saving history
                                                 
                                                 $modelArray = array('ToolEquivalentIds');
                                                 $historyData = $this->History->fetchHistoryData('Tools',$vv['id'],'id',$modelArray);
                                                 if($historyData){
                                                     $this->History->saveHistoryDatas($vv['id'],$historyData,'ToolHistory','tools_id','tool_equivalent_ids','','','ToolEquivalentIdHistory');
                                                 }
                                                 $this->loadModel('Notifications');
                                                 $this->loadModel('Users');
                                                 $notifications = $this->Notifications->newEntity();
                                                 $notifications_add = $this->Notifications->patchEntity($notifications, $this->request->getData());
                                                 $notifications_add->action = 'tool_update';
                                                 $notifications_add->comments = '';
                                                 $notifications_add->tool_id = $vv['id'];
                                                 $notifications_add->created_by = $current_user_id;
                                                 $enter = $this->Notifications->save($notifications_add);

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
         $this->set(compact('sheetData','head_data','error','success','history','selectedSites','user_role_id'));
     }

     function importHistory(){}
 
     function viewImportHistory($ImportLogId){
         $current_user_id = $this->Auth->user('id'); 
         $this->loadModel('ToolHistory');
         $history_data = $this->ToolHistory->find('all')
                        ->select([
                            'ToolHistory.area',
                            'ToolHistory.site_id',                             
                            'ToolHistory.id',
                            'ToolHistory.tools_id',
                            'ToolHistory.tool_owner',
                            'ToolHistory.tool_name',
                            'ToolHistory.tool_owner_email',
                            'ToolHistory.hex_id',
                            'ToolHistory.tool_manufacturer',
                            'ToolHistory.tool_type',
                            'ToolHistory.application',
                            'ToolHistory.cost',
                            'ToolHistory.memo',
                            'ToolHistory.processes',
                            'ToolHistory.process_type_id',
                            
                            'new_records'=>"(select count(id) from tool_history where tools_id = ToolHistory.tools_id and id > ToolHistory.id)"
                            ])
                        ->where(['ToolHistory.import_log_id'=>$ImportLogId]);
        //                ->hydrate(false)->toArray();
        // echo "<pre>";   print_r($history_data); die();                           
         if ($this->request->is('post')) {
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
         $ptypes = $this->Tools->ProcessType->find('all')->where(['ProcessType.status !=' => 2])->order(['ProcessType.process_type' => 'asc'])->hydrate(false)->toArray();               
         $processTypes = array();
         foreach ($ptypes as $key => $value) {
             $processTypes[$value['id']] = $value['process_type'];
         }                
         $this->set(compact('history_data','processTypes')); 
     }
     
     function rollBackSheet($ImportLogId){
       
        $this->loadModel('ToolHistory');
        $history_data = $this->ToolHistory->find('all')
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
        $this->loadModel('ToolHistory');
        $current_record = $this->ToolHistory->find('all')->where(['id'=>$h_id])->first(); 
        $last_record = $this->ToolHistory->find('all')->where(['id <'=>$h_id,'tools_id'=>$current_record->tools_id])->order(['id'=>'desc'])->first(); 
        if($last_record){
            $data = [                        
                'site_id' => $last_record->site_id,
                'process_type_id' => $last_record->process_type_id,
                'tool_name'=> $last_record->tool_name,
                'tool_owner'=> $last_record->tool_owner,
                'hex_id'=> $last_record->hex_id,
                'tool_manufacturer'=> $last_record->tool_manufacturer,
                'tool_type' => $last_record->tool_type,
                'Memo' => $last_record->Memo,
                'processes' => $last_record->processes,
                'area'=> $last_record->area,
                'application'=> $last_record->application,
                'cost'=> $last_record->cost, 
                'tool_owner_email'=> $last_record->tool_owner_email,
                'cost'=> $last_record->cost,            
                'status'=> $last_record->status,
                'modified_by'=> $current_user_id,
                'modified'=> date('Y-m-d H:i:s'),
                'import_log_id'=> null 
            ];
        }else{  
            $data = [
                'site_id' => $current_record->site_id,
                'process_type_id' => $current_record->process_type_id,
                'tool_name'=> $current_record->tool_name,
                'tool_owner'=> $current_record->tool_owner,
                'hex_id'=> $current_record->hex_id,
                'tool_manufacturer'=> $current_record->tool_manufacturer,
                'area'=> $current_record->area,
                'cost'=> $current_record->cost,                     'tool_owner_email'=> $current_record->tool_owner_email,
                'cost'=> $current_record->cost,
                'status'=>2,
                'modified_by'=>$current_user_id,
                'modified'=>date('Y-m-d H:i:s'),
                'import_log_id'=> null
            ] ;                          
        }
    
        $mainDBrecord = $this->Tools->find('all')->where(['id'=>$current_record->tools_id])->first();
         if($mainDBrecord){
            $patched = $this->Tools->patchEntity($mainDBrecord, $data);                             
            $result = $this->Tools->save($patched);
            if($result){    
            $modelArray = array('ToolEquivalentIds');
            $historyData = $this->History->fetchHistoryData('Tools',$current_record->tools_id,'id',$modelArray);
            if($historyData){
                $this->History->saveHistoryDatas($current_record->tools_id,$historyData,'ToolHistory','tools_id','tool_equivalent_ids','','','ToolEquivalentIdHistory');
            }                            
                $recordUpdated++;
            }
        } 
        return $recordUpdated;
    }

     function sampleFile(){
         $header_data = [
             'ID (If empty new record will be added)',
             'Site Name (Required)',
             'Process Area (Required)',
             'Tool Owner (Required)',
             'Tool Name (Required)',
             'Tool Owner Email (Optional)',
             'Tool Manufacturer (Required)',
             'Hex Id (Required if Site is TTCA Albany)',
             'Tool Area (Required)',
             'Tool Type (Required)',
             'Application (Optional)',
             'Cost (Required)',
             'Memo (Optional)',
             'Processes (Optional)'
            
         ];
         $this->export_sheet($header_data,'tools_sample_template');
         exit;
     }
     /** //import Process */

     function insert_tool_area($site_id,$toolArea,$user){
        $this->loadModel('ToolsArea');
        $data = [
            'site_id'=>$site_id,
            'area'=>$toolArea,
            'created_by'=>$user['id'],
        ];
         $user_main_role_id = $this->request->session()->read('user_main_role_id');
        if($user_main_role_id != 5)
            {
                 $data['business_unit'] = $user['business_unit'];
            }
        $toolsArea = $this->ToolsArea->newEntity();    
        $toolsArea = $this->ToolsArea->patchEntity($toolsArea, $data);  
        $r = $this->ToolsArea->save($toolsArea);
        $all_ptypes = $this->ToolsArea->find('all')->select(['id','area'=>'lower(area)','site_id'])->where(['ToolsArea.status !=' => 2])->hydrate(false)->toArray();  
        return [
            'ptype_id'=>$r->id,
            'all_ptypes'=>$all_ptypes,
        ];
    }

    public function importImec(){
        
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $user = $this->Auth->user();               
        $this->loadModel('BusinessUnits');
        $this->loadModel('ToolsArea');
        $this->loadModel('ProcessType');
        $this->loadModel('Tools');
        $businessUnitId = $this->Auth->user('business_unit');
        $user_main_role_id = $this->request->session()->read('user_main_role_id');
        $user_role_id =$user_main_role_id;
        $current_user_id = $this->Auth->user('id');
        $import_folder = 'tools';
        $Data_to_insert = [];
        $Data_to_update = [];
        $sheetData = [];
        $head_data = [];
        $error = 0;
        $success = 0;
        $file_path = WWW_ROOT . "/csv/IMEC-Tool-Database.csv"; 
        
        if (file_exists($file_path)) {
            // echo "helllo";
            // die();
            $row = 1;
            $rowdata = 0;
            $recipesIds = '';
            $toolsArray = [];
            if (($handle = fopen($file_path, "r")) !== FALSE) {
                while (($row = fgetcsv($handle, 1000, ",")) !== FALSE) {
                    if ($rowdata == 0) {
                        $rowdata++;
                        continue;
                    }

                    $rowdata++;
                    $dbFileds = array();
                    echo "<pre>";
                    //print_r($row);
                    
                    $tA = trim($row['0']);
                    $pT = trim($row['2']);
                    $tNs = $row['1'];
                    $tNs = explode(",", $tNs);
                    
                    if($tA){
                        $toolArea = $this->ToolsArea->find()->where(['area' => $tA,'site_id' => 3,'status' => 0])->hydrate(false)->first();
                        //print_r($toolArea);
                        if(empty($toolArea)){
                            //echo "no one heress";
                            $toolsArea = $this->ToolsArea->newEntity();
                            $data['area'] = $tA;
                            $data['site_id'] = 3;  //IMEC
                            $data['business_unit'] = $businessUnitId;
                            $data['created_by'] = $current_user_id;
                            $toolsArea = $this->ToolsArea->patchEntity($toolsArea, $data);
                            //print_r($toolsArea);
                            //$result = $this->ToolsArea->save($toolsArea);
                            $tAID = $result->id;
                        }else{
                            $tAID = $toolArea['id'];
                        }
                    }
                    
                    if($pT){
                        $processArea = $this->ProcessType->find()->where(['process_type' => $pT,'site_id' => 3,'status' => 0])->hydrate(false)->first();
                        // print_r($processArea);
                        if(empty($processArea)){
                            //echo "no one heress";
                            $processArea = $this->ProcessType->newEntity();
                            $data['process_type'] = $pT;
                            $data['site_id'] = 3;  //IMEC
                            $data['organization'] = $businessUnitId;
                            $data['created_by'] = $current_user_id;
                            $processArea = $this->ProcessType->patchEntity($processArea, $data);
                            //print_r($processArea);
                            //$result = $this->ProcessType->save($processArea);
                            $pTID = $result->id;
                        }else{
                            $pTID = $processArea['id'];
                            
                        }
                    }


                    //echo $pTID. '--' . $tAID;
                    
                    if(!empty($tNs)){
                        //print_r($tNs);
                        foreach($tNs as $tN){
                            if($tN){
                                //echo $tN.'<br>';
                                $tools = $this->Tools->find()->where(['tool_name' => $tN,'site_id' => 3,'status' => 0,'area' => $tAID])->hydrate(false)->first();
                                //$tools = $this->Tools->find()->where(['tool_name' => 'Producer GT','site_id' => 1,'status' => 0])->hydrate(false)->first();
                                //print_r($tools);
                                //echo $tn;
                                //print_r($processArea);
                                if(empty($tools)){
                                    //echo "here";
                                   // die();
                                    $tools = $this->Tools->newEntity();
                                    $data['process_type_id'] = $pTID;
                                    $data['area'] = $tAID;                                    
                                    $data['site_id'] = 3;  //IMEC
                                    $data['tool_name'] = $tN;
                                    $data['cost'] = 0;
                                    $data['tool_type'] = 0;
                                    $data['organization'] = $businessUnitId;
                                    $data['created_by'] = $current_user_id;
                                    $tools = $this->Tools->patchEntity($tools, $data, ['validate' => 'create']);                                    
                                    //print_r($tools);
                                    //die();
                                    // $finaltool = $this->Tools->save($tools);
                                    // if ($finaltool) {
                                    //     echo 'New--'.$finaltool->id;
                                    // }else{
                                    //     echo 'new error';
                                    // }
                                }else{
                                    //echo "here".$tools['id'];
                                    //echo "<br>";
                                    
                                    $tool = $this->Tools->get($tools['id']);
                                    $process_type_id = $tool['process_type_id'];
                                    $process_type_id_array = explode(",", $process_type_id);
                                    //print_r($process_type_id_array);
                                    if(!in_array($pTID,$process_type_id_array)){
                                        //print_r($tools);
                                        array_push($process_type_id_array,$pTID);
                                        $process_type_id = implode(",", $process_type_id_array);
                                        //print_r($process_type_id_array);
                                        $data['process_type_id'] = $process_type_id;  
                                        $data['modified_by'] = $current_user_id;                                  
                                        $tools = $this->Tools->patchEntity($tool, $data, ['validate' => 'edit']);
                                        $tools->modified_by = $current_user_id;
                                        // if ($finaltool = $this->Tools->save($tools)) {
                                        //     echo 'update--'.$finaltool->id;
                                        // }else{
                                        //     echo 'update error';
                                        // }
                                        //echo "hereddd";
                                        //print_r($tools);
                                    }
                                    
                                    //die();
                                    
                                }
                                $toolsArray[$tools['id']] = $tools['id'];
                            }
                        }
                        //print_r($tNs);
                    }
                    
                    
                    echo "</pre>";
                }
                echo "<pre>";
                print_r($toolsArray);
                echo implode(",",$toolsArray);
                echo "</pre>";
                die();
            }
        }else{

        }
        echo"i am here";
     }


}