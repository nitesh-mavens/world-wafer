<?php

namespace App\Controller\Admin;

use App\Controller\AppController;
use App\Controller\ProcessParameters;
use Cake\Core\Configure;
use Cake\Core\Exception\Exception;
use Cake\Datasource\ConnectionManager;
use Cake\Event\Event;
use Cake\Filesystem\File;

// use PHPExcel;
// use PHPExcel_Writer_Excel2007;
// use PHPExcel_Worksheet_Drawing;
// use PHPExcel_Worksheet_PageSetup;


use Cake\Filesystem\Folder;
use Cake\I18n\Time;
use Cake\Network\Exception\NotFoundException;
use Cake\ORM\Entity;

use Cake\ORM\TableRegistry;

use Cake\Routing\Router;
use Cake\View\Exception\MissingTemplateException;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
/**
 * Recipes Controller
 *
 * @property \App\Model\Table\RecipesTable $Recipes
 *
 * @method \App\Model\Entity\Recipe[] paginate($object = null, array $settings = [])
 */
class RecipesController extends AppController {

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
            $this->authCheckManual('recipes_access');
        }
        /* // move to common traits
        $user = $this->request->session()->read('Auth.User');
        if (!in_array($user_main_role_id, Configure::read('recipes_access'))) {
            //$this->redirect(['controller' => 'dashboard', 'action' => 'index']);
            $this->redirect(['controller'=>'NewsAnnouncements','action' => 'index']);
        }*/
        $this->loadModel('Sites');
        //$sites = $this->Sites->find('list', ['keyField' => 'id', 'valueField' => 'site_name'])->where(['status' => 0])->hydrate(false)->toArray();
        $sites = $this->Sites->find('list', ['keyField' => 'id', 'valueField' => function($row) { return $row['site_name'];}])->where(['status' => 0])->order(['Sites.site_name' => 'asc'])->hydrate(false)->toArray();
        $this->set(compact('sites'));
    }





    
    /**
     * Index method
     *
     * @return \Cake\Http\Response|void
     */
public function ajaxchangeProcessarea(){
    $this->loadModel('ProcessType');

    if($this->request->is('ajax')){ 
        // echo"hello";
        $site_ids = $this->request->data('site_id');
        if(empty($site_ids)){
            $processType = $this->ProcessType->find('all')->where(['ProcessType.status =' => 0])->order(['ProcessType.process_type' => 'asc'])->toArray(); 
        }else{
            $processType = $this->ProcessType->find('all')->where(['ProcessType.status =' => 0,'ProcessType.site_id IN'=>$site_ids])->order(['ProcessType.process_type' => 'asc'])->toArray(); 
        }
        $processtype = array_column($processType, 'process_type','id');
        $html = "<option value = ''>Process Area</option>";
        foreach ($processtype as $key => $val) {

            $html .= "<option value ='".$key."'>".$val."</option>";
        }
        echo $html;
        // print_r($processtype);
        die;
    }
}

    public function index() {
        //$this->getRelatedMeasurement();die;
        $getrecipetypes = array('1' => 'BEOL', '2' => 'BOTH','0' => 'FEOL');
        $getstatus = array('0' => 'Active', '1' => 'Inactive');
        $getcompletedstatus = array('0' => 'Completed', '1' => 'Not Completed');
        $recipeDepd = $this->Recipes->find('all')->where(['Recipes.status =' => 0]);

        $this->loadModel('ProcessType');

        $processTypeDropDown = array();
        $searchprocesstype = $completedstatus = $searchrecipename = $searchrecipeid = $searchexid= $searchrouteid = $searchtool = $searchrecipetype = $searchword = $searchrecipetype = $searchrecipedependent = '';
        foreach ($processType as $key => $val) {
            $processTypeDropDown[$val['id']] = $val['process_type'];
        }
        $recipeDepds = array();
        foreach ($recipeDepd as $key => $val) {
            $recipeDepds[$val['id']] = $val['recipe_name'];
        }
        
        $queryArray = $this->request->query();
        $session = $this->request->session();
        if(!empty($queryArray)){            
            $session->write('search_history.recipes_listing', $queryArray);
        }else{
            $session->delete('search_history.recipes_listing');
        }
        
        $this->loadModel('BusinessUnits');
        $users = $this->Auth->user();
        $userid = $this->Auth->user('id');
        $user = $this->request->session()->read('Auth.User');
        $businessUnitId = $this->Auth->user('business_unit');
        $sites = $this->BusinessUnits->find()->select(['Sites.id'])->contain(['sites'])->where(['BusinessUnits.id' => $businessUnitId])->hydrate(false)->first();
        $selectedSites = '';
        //print_R($sites);
         if(!empty($sites)){
            $selectedSites = $sites['Sites']['id'];
        }
        /*if (($user_main_role_id == 2) || ($user_main_role_id == 3) || ($user_main_role_id == 4)) {
            $condition = ['Recipes.status !=' => 2, 'Tools.business_unit_id' => $users['business_unit'], 'Recipes.created_by' => $users['id']];
        } else if ($user_main_role_id == 1) {
            $condition = ['Recipes.status !=' => 2, 'Tools.business_unit_id' => $users['business_unit']];
        } else if ($user_main_role_id == 5) {
            $condition = ['Recipes.status !=' => 2];
        }*/
        //echo $users['business_unit'];
        //echo $user_main_role_id;
        $user_main_role_id = $this->request->session()->read('user_main_role_id');
        $userRoleId = $user_main_role_id;
         if(in_array($user_main_role_id, Configure::read('super_admin_access'))) {
            // $condition = ['Recipes.status NOT IN' => [2,4]];
            $condition = ['Recipes.status NOT IN' => Configure::read('recipes_status')];
        } else{
            //$condition = ['Recipes.status !=' => 2,'or' =>['Recipes.business_unit_id' => $users['business_unit'],'Recipes.created_by' => $userid,'Recipes.modified_by' => $userid]];
            // $condition = ['Recipes.status NOT IN' => [2,4]];
            $condition = ['Recipes.status NOT IN' => Configure::read('recipes_status')];
        }

        $sitess = [];
        if($this->request->query('site_id')){
            $searchordersiteid = $this->request->query('site_id');
            $sitess = $searchordersiteid;
            //$searchordersiteids  = implode(',', $searchordersiteid);
            $condition['Recipes.site_id IN']  = $searchordersiteid;
        }
        else{
            if(!isset($_GET['site_id'])){ 
                $searchordersiteid  = $this->logged_in_user_site_id();
                $sitess = $searchordersiteid;
                if($searchordersiteid>0){                     
                    $condition['Recipes.site_id IN']  = $searchordersiteid;
                }                
            }
        }
        // print_r($sitess);
        // die;
        if ($this->request->query('search_recipename')) {
            $searchrecipename = $this->request->query('search_recipename');
            $condition['Recipes.recipe_name LIKE'] = '%'.trim($searchrecipename).'%';
        }

        if ($this->request->query('search_recipeid')) {
           $searchrecipeid = $this->request->query('search_recipeid');
            $condition['Recipes.recipeid LIKE'] = '%'.trim($searchrecipeid).'%';
        }
        if ($this->request->query('search_routeid')) {
            $searchrouteid = $this->request->query('search_routeid');
            $condition['Recipes.routeid LIKE'] = '%'.trim($searchrouteid).'%';
        }
       if ($this->request->query('search_hexid')) {
           $searchexid = $this->request->query('search_hexid');
           $condition['ToolsLeft.hex_id'] = trim($searchexid);
       }
        if ($this->request->query('search_tool')) {
            $searchtool = $this->request->query('search_tool');
            $condition['ToolsLeft.tool_name'] = trim($searchtool);
        }
        if ($this->request->query('recipetype') || ($this->request->query('recipetype') == '0')) {
            //echo "fgfg"; die;
            $searchrecipetype = $this->request->query('recipetype');
            $condition['Recipes.recipe_type'] = $searchrecipetype;
        }
        if ($this->request->query('processtype') || ($this->request->query('processtype') == '0')) {
            //echo "fgfg"; die;
            $searchprocesstype = $this->request->query('processtype');
            $condition['ProcessType.id'] = $searchprocesstype;
        }
        if ($this->request->query('recipedependent')) {
            $searchrecipedependent = $this->request->query('recipedependent');
            $condition['SelfJoinRecipe.id'] = $searchrecipedependent;
        }
        if ($this->request->query('status') || ($this->request->query('status') == '0')) {
            $searchstatus = $this->request->query('status');
            $condition['Recipes.status'] = $searchstatus;
        }
        if ($this->request->query('is_completed') || ($this->request->query('is_completed') == '0')) {
            $completedstatus = $this->request->query('is_completed');
            $condition['Recipes.is_completed'] = $completedstatus;
        }    
        
        
        if(empty($sitess)){
            $processType = $this->ProcessType->find('all')->where(['ProcessType.status =' => 0])->order(['ProcessType.process_type' => 'asc']); 
        }else{
            $processType = $this->ProcessType->find('all')->where(['ProcessType.status =' => 0,'ProcessType.site_id IN'=> $sitess])->order(['ProcessType.process_type' => 'asc']); 
        }
        $processTypeDropDown = array();
        foreach ($processType as $key => $val) {
            $processTypeDropDown[$val['id']] = $val['process_type'];
        }

        // $this->paginate = [
        //     'maxLimit' => Configure::read('listing_rows'),
        //     'limit' => Configure::read('listing_rows'),
        //     'contain' => ['Tools'],
        //     'conditions' => $condition,
        //     'order' => ['Recipes.id' => 'desc']
        // ];
        
        // echo "<pre>";
        // print_r($condition);
        // echo "</pre>";
        // die();

        $this->paginate = [
            'maxLimit' => Configure::read('listing_rows_custom'),
            'limit' => Configure::read('listing_rows_custom'),
            'contain' => ['ToolsLeft', 'ProcessType','Sites'],
            'conditions' => $condition,
            'order' => ['Recipes.id' => 'desc']
        ];
        
        $this->loadModel('RecipeHistory');
        $history_data = $this->RecipeHistory->find('list',['keyField' => 'id','valueField'=>'recipe_id'])->select('recipe_id')->hydrate(false)->toArray();
        $recipe_history = array();
        if(!empty($history_data)){
            $valsCount = array_count_values($history_data);
            $recipe_history = array_unique($history_data);
        }
       
        $recipes = $this->paginate($this->Recipes);
        
        // echo '<pre>';
        // print_r($recipes); die;

        $this->set(compact('searchordersiteid','userRoleId','recipe_history','processTypeDropDown','searchprocesstype','valsCount','completedstatus','getcompletedstatus','recipes', 'searchrecipename', 'searchrecipeid', 'searchexid', 'searchrouteid', 'searchtool', 'searchrecipetype', 'getrecipetypes', 'recipeDepds', 'getstatus', 'searchword', 'searchrecipetype', 'searchrecipedependent','selectedSites'));
        
        $this->set(compact('recipes'));

        $this->set('_serialize', ['recipes']);
    }
    
    public function recipesExport(){
        $user = $this->Auth->user();
         $user_main_role_id = $this->request->session()->read('user_main_role_id');
        $user_role_id = $user_main_role_id;
        $access = Configure::read('export_menu_access');
        $condition = array();
        $this->loadModel('BusinessUnits');
        $businessUnitId = $this->Auth->user('business_unit');
        $sites = $this->BusinessUnits->find()->select(['Sites.id','Sites.currency_symbol'])->contain(['Sites'])->where(['BusinessUnits.id' => $businessUnitId])->hydrate(false)->first();
        $selectedSites = '';
        if(!empty($sites)){
            $selectedSites = $sites['site']['id'];
        }
        if (in_array($user_role_id, $access)) {
            
            $orders = '';
        }else{
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(['action' => 'index']);
        }
        $this->set(compact('recipes','user_role_id','selectedSites'));
    }
    
    public function dataExportAll($action = null,$site = null){
        //echo $process_type;
        $this -> autoRender = false;  
        $user = $this->Auth->user();
         $user_main_role_id = $this->request->session()->read('user_main_role_id');
        $user_role_id = $user_main_role_id;
        
        $condition = array();
        $condition['Recipes.status'] = '0';
        //$condition['Recipes.status !='] = '4';
        //$condition['Recipes.id <='] = '1644';
        if($site !== "all") {
            $condition['Recipes.site_id'] = $site;
        }
        $condition['Recipes.recipe_process_type IN'] = [1,2,3,4,5,6,11,12,13,16];
        $requestData = $this->request->getData();
        $conn = ConnectionManager::get('default');
        //echo $requestData['start'].'----'.$requestData['length'];
        /* for Duplicate recipes 
        
        $stmt = $conn->execute('SELECT count,a.* FROM recipes a JOIN (SELECT id,recipeid,recipe_name, COUNT(*) as count FROM recipes where status IN (0,1) GROUP BY recipeid HAVING count(*) > 1 ) b ON a.recipeid = b.recipeid where a.status IN (0,1) ORDER BY a.recipeid');
        $totalFiltered = count($stmt);
        
        $stmt = $conn->execute('SELECT count,a.*,t.hex_id,t.tool_name,bu.name as bname,p.process_type,d.name as dname FROM recipes a JOIN (SELECT id,recipeid,recipe_name, COUNT(*) as count FROM recipes where status IN (0,1) GROUP BY recipeid HAVING count(*) > 1 ) b ON a.recipeid = b.recipeid JOIN tools t ON a.tool_id = t.id LEFT JOIN business_units bu ON a.business_unit_id = bu.id LEFT JOIN departments d ON a.department_id = d.id LEFT JOIN process_type p ON a.recipe_process_type = p.id where a.status IN (0,1) ORDER BY a.recipeid');
        $datas = $stmt ->fetchAll('assoc');
        $totalData = count($datas);
        /* for Duplicate recipes end */
        
        /* for all recipes end */
        $totalFiltered = $this->Recipes->find()->contain(['Tools','BusinessUnits','Departments','ProcessType','Sites'])->where($condition)->order(['Recipes.id'=> 'ASC'])->hydrate(false)->toArray();
        $totalFiltered = count($totalFiltered);        
        
        $datas = $this->Recipes->find()->contain(['Tools','BusinessUnits','Departments','ProcessType','Sites'])->where($condition)->order(['Recipes.id'=> 'ASC'])->offset($requestData['start'])->limit($requestData['length'])->hydrate(false)->toArray();
        $totalData = count($datas);
        /* for all recipes end */
        //pr($datas);
        //die();
        
        $columns = array();
        $count = '';

        foreach ($datas as $rows){ 
            //pr($rows);
            $recipe_type = $rows['recipe_type'];
            if($recipe_type == '2'){
                $recipe_type = 'BOTH';
            }else if($recipe_type == '1'){
                $recipe_type = 'BEOL';
            }else if($recipe_type == '0'){
                $recipe_type = 'FEOL';
            }else{
                $recipe_type = '';
            }
            //$parameters = $this->ajaxGetProcessParamsCsv($rows['id'], $rows['tool_id'],$rows['recipe_process_type']);

            $nestedData = array();
            if($action == "export_with_id") {
            $nestedData[] = $rows["id"];
            }
            $nestedData[] = $rows["site"]['site_name'];
            $nestedData[] = $rows["recipe_name"];
            $nestedData[] = $rows["recipeid"];
            $nestedData[] = $rows["routeid"];
            $nestedData[] = $rows['tool']['hex_id'];
            $nestedData[] = $rows['tool']['tool_name'];
            $nestedData[] = $recipe_type;
            $nestedData[] =  ($rows["virtual_recipe"] == 0) ? "No" : "Yes";
            $nestedData[] = $rows["pd_id"];
        //    $nestedData[] = $rows["business_unit"]['name'];
        //    $nestedData[] = $rows['department']['name'];
            
            $nestedData[] = $rows["process_step"];
            $nestedData[] = $rows["work_order"];

            $is_multilayer1 = Configure::read('IS_MULTILAYER_1');
            if ($is_multilayer1 == 0) {
                $nestedData[] = ($rows['is_multilayer'] == 1) ? $rows["recipe_count"] : '1';
            } else {
                $nestedData[] = ($rows['is_multilayer'] == 1) ? $rows["recipe_count"] : '';
            }

            $nestedData[] = $rows["virtual_cost"];
            $nestedData[] = $rows['process_type']['process_type'];
//            foreach($parameters as $param){
//              if(!empty($param)){
//                    $nestedData[] = implode(", ",$param);
//                }else{
//                    $nestedData[] = $param;
//                }
//            }
            //$nestedData[] = $parameters;
            //pr($nestedData);
            //die();
            $columns[] = $nestedData;
        }
       //pr($columns);
        //die();
        //$totalFiltered = $count;   
        $json_data = array(
            "draw"            => intval( $requestData['draw'] ),   
            "recordsTotal"    => intval( $totalData ),  
            "recordsFiltered" => intval( $totalFiltered ), 
            "data"            => $columns   
        );
        
        
        $this->response->body(json_encode($json_data));

        return $this->response;
        die();
    }
    
    public function dataExport($process_type,$action=null,$site = null){
        //echo $process_type;
        $this -> autoRender = false;  
        $user = $this->Auth->user();
         $user_main_role_id = $this->request->session()->read('user_main_role_id');
        $user_role_id = $user_main_role_id;
        
        $condition = array();
        $condition['Recipes.status'] = '0';
        //$condition['Recipes.status !='] = '4';
        //$condition['Recipes.id <='] = '1644';
        if($site !== "all") {
            $condition['Recipes.site_id'] = $site;
        }
        $condition['Recipes.recipe_process_type'] = $process_type;
        $requestData = $this->request->getData();
        
        $totalFiltered = $this->Recipes->find()->contain(['Tools','BusinessUnits','Departments','ProcessType','Sites'])->where($condition)->order(['Recipes.id'=> 'ASC'])->hydrate(false)->toArray();
        $totalFiltered = count($totalFiltered);        
        
        $datas = $this->Recipes->find()->contain(['Tools','BusinessUnits','Departments','ProcessType','Sites'])->where($condition)->order(['Recipes.id'=> 'ASC'])->offset($requestData['start'])->limit($requestData['length'])->hydrate(false)->toArray();
        $totalData = count($datas);
        
        $columns = array();
        $count = '';

        foreach ($datas as $rows){ 
            $recipe_type = $rows['recipe_type'];
            if($recipe_type == '2'){
                $recipe_type = 'BOTH';
            }else if($recipe_type == '1'){
                $recipe_type = 'BEOL';
            }else if($recipe_type == '0'){
                $recipe_type = 'FEOL';
            }else{
                $recipe_type = '';
            }
            $parameters = $this->ajaxGetProcessParamsCsv($rows['id'], $rows['tool_id'],$rows['recipe_process_type']);

            $nestedData = array();
            if($action == "export_with_id") {
            $nestedData[] = $rows["id"];
            }
            $nestedData[] = $rows["site"]['site_name'];
            $nestedData[] = $rows["recipe_name"];
            $nestedData[] = $rows["recipeid"];
            $nestedData[] = $rows["routeid"];
            $nestedData[] = $rows['tool']['hex_id'];
            $nestedData[] = $rows['tool']['tool_name'];
            $nestedData[] = $recipe_type;
            $nestedData[] =  ($rows["virtual_recipe"] == 0) ? "No" : "Yes";
            $nestedData[] = $rows["pd_id"];
        //    $nestedData[] = $rows["business_unit"]['name'];
        //    $nestedData[] = $rows['department']['name'];
            
            $nestedData[] = $rows["process_step"];
            $nestedData[] = $rows["work_order"];

            $is_multilayer1 = Configure::read('IS_MULTILAYER_1');
            if ($is_multilayer1 == 0) {
                $nestedData[] = ($rows['is_multilayer'] == 1) ? $rows["recipe_count"] : '1';
            } else {
                $nestedData[] = ($rows['is_multilayer'] == 1) ? $rows["recipe_count"] : '';
            }


            $nestedData[] = $rows["virtual_cost"];
            $nestedData[] = $rows['process_type']['process_type'];
            foreach($parameters as $param){
              if(!empty($param)){
                    $nestedData[] = implode(", ",$param);
                }else{
                    $nestedData[] = $param;
                }
            }
            //$nestedData[] = $parameters;
            $columns[] = $nestedData;
        }
//        pr($columns);
//        die();
        //$totalFiltered = $count;   
        $json_data = array(
            "draw"            => intval( $requestData['draw'] ),   
            "recordsTotal"    => intval( $totalData ),  
            "recordsFiltered" => intval( $totalFiltered ), 
            "data"            => $columns   
        );
        
        
        $this->response->body(json_encode($json_data));

        return $this->response;
        die();
    }
    
    public function dataExportNew($process_type,$action=null,$site = null){
        //echo $process_type;
        $this -> autoRender = false;  
        $user = $this->Auth->user();
         $user_main_role_id = $this->request->session()->read('user_main_role_id');
        $user_role_id = $user_main_role_id;
        
        $condition = array();
        $condition['Recipes.status'] = '0';
        //$condition['Recipes.status !='] = '4';
        //$condition['Recipes.id <='] = '1644';
        if($site !== "all") {
            $condition['Recipes.site_id'] = $site;
        }
        $condition['Recipes.recipe_process_type'] = $process_type;
        $requestData = $this->request->getData();
        
        $totalFiltered = $this->Recipes->find()->contain(['Tools','BusinessUnits','Departments','ProcessType','Sites'])->where($condition)->order(['Recipes.id'=> 'ASC'])->hydrate(false)->toArray();
        $totalFiltered = count($totalFiltered);        
        
        $datas = $this->Recipes->find()->contain(['Tools','BusinessUnits','Departments','ProcessType','Sites'])->where($condition)->order(['Recipes.id'=> 'ASC'])->offset($requestData['start'])->limit($requestData['length'])->hydrate(false)->toArray();
        $totalData = count($datas);
        
        $columns = array();
        $count = '';

        foreach ($datas as $rows){ 
            $recipe_type = $rows['recipe_type'];
            if($recipe_type == '2'){
                $recipe_type = 'BOTH';
            }else if($recipe_type == '1'){
                $recipe_type = 'BEOL';
            }else if($recipe_type == '0'){
                $recipe_type = 'FEOL';
            }else{
                $recipe_type = '';
            }
            $parameters = $this->ajaxGetProcessParamsCsv($rows['id'], $rows['tool_id'],$rows['recipe_process_type']);
            //pr($parameters);
            $nestedData = array();
            if($action == "export_with_id") {
            $nestedData[] = $rows["id"];
            }
            $nestedData[] = $rows["site"]['site_name'];
            $nestedData[] = $rows["recipe_name"];
            $nestedData[] = $rows["recipeid"];
            $nestedData[] = $rows["routeid"];
            $nestedData[] = $rows['tool']['hex_id'];
            $nestedData[] = $rows['tool']['tool_name'];
            $nestedData[] = $recipe_type;
            $nestedData[] =  ($rows["virtual_recipe"] == 0) ? "No" : "Yes";
            $nestedData[] = $rows["pd_id"];
        //    $nestedData[] = $rows["business_unit"]['name'];
        //    $nestedData[] = $rows['department']['name'];
            
            $nestedData[] = $rows["process_step"];
            $nestedData[] = $rows["work_order"];
            
            $is_multilayer1 = Configure::read('IS_MULTILAYER_1');
            if ($is_multilayer1 == 0) {
                $nestedData[] = ($rows['is_multilayer'] == 1) ? $rows["recipe_count"] : '1';
            } else {
                $nestedData[] = ($rows['is_multilayer'] == 1) ? $rows["recipe_count"] : '';
            }


            $nestedData[] = $rows["virtual_cost"];
            $nestedData[] = $rows['process_type']['process_type'];
            foreach($parameters as $param){
              if(!empty($param)){
                    $nestedData[] = implode(", ",$param);
                }else{
                    $nestedData[] = $param;
                }
            }
            //$nestedData[] = $parameters;
            $columns[] = $nestedData;
        }
//        pr($columns);
//        die();
        //$totalFiltered = $count;   
        $json_data = array(
            "draw"            => intval( $requestData['draw'] ),   
            "recordsTotal"    => intval( $totalData ),  
            "recordsFiltered" => intval( $totalFiltered ), 
            "data"            => $columns   
        );
        
        
        $this->response->body(json_encode($json_data));

        return $this->response;
        die();
    }
    
    public function dataExportOne($process_type,$action=null,$site = null){
        //echo $process_type;
        $this -> autoRender = false;  
        $user = $this->Auth->user();
         $user_main_role_id = $this->request->session()->read('user_main_role_id');
        $user_role_id = $user_main_role_id;
        
        $condition = array();
        $condition['Recipes.status'] = '0';
        //$condition['Recipes.status !='] = '4';
        //$condition['Recipes.id <='] = '1644';
        if($site !== "all") {
            $condition['Recipes.site_id'] = $site;
        }
        $condition['Recipes.recipe_process_type'] = $process_type;
        $requestData = $this->request->getData();
        
        $totalFiltered = $this->Recipes->find()->contain(['Tools','BusinessUnits','Departments','ProcessType','Sites'])->where($condition)->order(['Recipes.id'=> 'ASC'])->hydrate(false)->toArray();
        $totalFiltered = count($totalFiltered);        
        
        $datas = $this->Recipes->find()->contain(['Tools','BusinessUnits','Departments','ProcessType','Sites'])->where($condition)->order(['Recipes.id'=> 'ASC'])->offset($requestData['start'])->limit($requestData['length'])->hydrate(false)->toArray();
        $totalData = count($datas);
      //  print_r($datas); die();
        $columns = array();
        $count = '';

        foreach ($datas as $rows){ 
            $recipe_type = $rows['recipe_type'];
            if($recipe_type == '2'){
                $recipe_type = 'BOTH';
            }else if($recipe_type == '1'){
                $recipe_type = 'BEOL';
            }else if($recipe_type == '0'){
                $recipe_type = 'FEOL';
            }else{
                $recipe_type = '';
            }
            $parameters = $this->ajaxGetProcessParamsCsv($rows['id'], $rows['tool_id'],$rows['recipe_process_type']);

            $nestedData = array();
            if($action == "export_with_id") {
            $nestedData[] = $rows["id"];
            }
            $nestedData[] = $rows["site"]['site_name'];
            $nestedData[] = $rows["recipe_name"];
            $nestedData[] = $rows["recipeid"];
            $nestedData[] = $rows["routeid"];
            $nestedData[] = $rows['tool']['hex_id'];
            $nestedData[] = $rows['tool']['tool_name'];
            $nestedData[] = $recipe_type;
            $nestedData[] =  ($rows["virtual_recipe"] == 0) ? "No" : "Yes";
            $nestedData[] = $rows["pd_id"];
        //    $nestedData[] = $rows["business_unit"]['name'];
        //    $nestedData[] = $rows['department']['name'];
            
            $nestedData[] = $rows["process_step"];
            $nestedData[] = $rows["work_order"];

            $is_multilayer1 = Configure::read('IS_MULTILAYER_1');
            if ($is_multilayer1 == 0) {
                $nestedData[] = ($rows['is_multilayer'] == 1) ? $rows["recipe_count"] : '1';
            } else {
                $nestedData[] = ($rows['is_multilayer'] == 1) ? $rows["recipe_count"] : '';
            }

            $nestedData[] = $rows["virtual_cost"];
            $nestedData[] = $rows['process_type']['process_type'];
            foreach($parameters as $param){
              if(!empty($param)){
                    $nestedData[] = implode(", ",$param);
                }else{
                    $nestedData[] = $param;
                }
            }
            //$nestedData[] = $parameters;
            $columns[] = $nestedData;
        }
//        pr($columns);
//        die();
        //$totalFiltered = $count;   
        $json_data = array(
            "draw"            => intval( $requestData['draw'] ),   
            "recordsTotal"    => intval( $totalData ),  
            "recordsFiltered" => intval( $totalFiltered ), 
            "data"            => $columns   
        );
        
        
        $this->response->body(json_encode($json_data));

        return $this->response;
        die();
    }
    
    public function dataExportTwo($process_type,$action=null,$site = null){
        //echo $process_type;
        $this -> autoRender = false;  
        $user = $this->Auth->user();
         $user_main_role_id = $this->request->session()->read('user_main_role_id');
        $user_role_id = $user_main_role_id;
        
        $condition = array();
        $condition['Recipes.status'] = '0';
        //$condition['Recipes.status !='] = '4';
        //$condition['Recipes.id <='] = '1644';
        $condition['Recipes.recipe_process_type'] = $process_type;
        if($site !== "all") {
            $condition['Recipes.site_id'] = $site;
        }
        $requestData = $this->request->getData();
        
        $totalFiltered = $this->Recipes->find()->contain(['Tools','BusinessUnits','Departments','ProcessType','Sites'])->where($condition)->order(['Recipes.id'=> 'ASC'])->hydrate(false)->toArray();
        $totalFiltered = count($totalFiltered);        
        
        $datas = $this->Recipes->find()->contain(['Tools','BusinessUnits','Departments','ProcessType','Sites'])->where($condition)->order(['Recipes.id'=> 'ASC'])->offset($requestData['start'])->limit($requestData['length'])->hydrate(false)->toArray();
        $totalData = count($datas);
        
        $columns = array();
        $count = '';

        foreach ($datas as $rows){ 
            $recipe_type = $rows['recipe_type'];
            if($recipe_type == '2'){
                $recipe_type = 'BOTH';
            }else if($recipe_type == '1'){
                $recipe_type = 'BEOL';
            }else if($recipe_type == '0'){
                $recipe_type = 'FEOL';
            }else{
                $recipe_type = '';
            }
            $parameters = $this->ajaxGetProcessParamsCsv($rows['id'], $rows['tool_id'],$rows['recipe_process_type']);

            $nestedData = array();
            if($action == "export_with_id") {
            $nestedData[] = $rows["id"];
            }
            $nestedData[] = $rows["site"]['site_name'];
            $nestedData[] = $rows["recipe_name"];
            $nestedData[] = $rows["recipeid"];
            $nestedData[] = $rows["routeid"];
            $nestedData[] = $rows['tool']['hex_id'];
            $nestedData[] = $rows['tool']['tool_name'];
            $nestedData[] = $recipe_type;
            $nestedData[] =  ($rows["virtual_recipe"] == 0) ? "No" : "Yes";
            $nestedData[] = $rows["pd_id"];
        //    $nestedData[] = $rows["business_unit"]['name'];
        //    $nestedData[] = $rows['department']['name'];
                                    


            $nestedData[] = $rows["process_step"];
            $nestedData[] = $rows["work_order"];
            
            $is_multilayer1 = Configure::read('IS_MULTILAYER_1');
            if($is_multilayer1 == 0){
                $nestedData[] = ($rows['is_multilayer'] == 1) ? $rows["recipe_count"] : '1';
            }else{
                $nestedData[] = ($rows['is_multilayer'] == 1) ? $rows["recipe_count"] : '';
            }
            $nestedData[] = $rows["virtual_cost"];
            $nestedData[] = $rows['process_type']['process_type'];
            foreach($parameters as $param){
              if(!empty($param)){
                    $nestedData[] = implode(", ",$param);
                }else{
                    $nestedData[] = $param;
                }
            }
            //$nestedData[] = $parameters;
            $columns[] = $nestedData;
        }
//        pr($columns);
//        die();
        //$totalFiltered = $count;   
        $json_data = array(
            "draw"            => intval( $requestData['draw'] ),   
            "recordsTotal"    => intval( $totalData ),  
            "recordsFiltered" => intval( $totalFiltered ), 
            "data"            => $columns   
        );
        
        
        $this->response->body(json_encode($json_data));

        return $this->response;
        die();
    }
    
    public function recipecsv() {
        //die();
       
        $users = $this->Auth->user();
        $userid = $this->Auth->user('id');
        
     
        $condition['Recipes.status'] = '0';
        $condition['Recipes.recipe_process_type'] = '1';
        
        $allrecipe = $this->Recipes->find()->contain(['Tools','BusinessUnits','Departments','ProcessType'])->where($condition)->hydrate(false)->toArray();
        //pr($allrecipe);
        //die();
        $csvdata = array();
        foreach($allrecipe as $k => $vaues){
            $recipe_type = $vaues['recipe_type'];
            if($recipe_type == '2'){
                $recipe_type = 'BOTH';
            }else if($recipe_type == '1'){
                $recipe_type = 'BEOL';
            }else if($recipe_type == '0'){
                $recipe_type = 'FEOL';
            }else{
                $recipe_type = '';
            }
            //echo $k;
            $csvdata[$k][] = $vaues['id'];
            $csvdata[$k][] = $vaues['recipe_name'];
            $csvdata[$k][] = $vaues['recipeid'];
            $csvdata[$k][] = $vaues['pd_id'];
            $csvdata[$k][] = $vaues['routeid'];
            $csvdata[$k][] = $vaues['business_unit']['name'];
            $csvdata[$k][] = $vaues['department']['name'];
            $csvdata[$k][] = $vaues['tool']['hex_id'];
            $csvdata[$k][] = $vaues['tool']['tool_name'];
            $csvdata[$k][] = $recipe_type;
            $csvdata[$k][] = $vaues['process_type']['process_type'];
            $parameters = '';
            $parameters = $this->ajaxGetProcessParamsCsv($vaues['id'], $vaues['tool_id'],$vaues['recipe_process_type']);
               
            $csvdata[$k][] = $parameters;
        }
        //pr($csvdata);
        //die;
        
        $this->set(compact('csvdata'));
        
    }
    
    /**
     * View method
     *
     * @param string|null $id Recipe id.
     * @return \Cake\Http\Response|void
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null) {
        $recipe = $this->Recipes->get($id, [
            'contain' => ['Tools', 'RecipeParameterValues', 'RecipeParameters']
        ]);

        $this->set('recipe', $recipe);
        $this->set('_serialize', ['recipe']);
    }

    
    public function getRelatedMeasurement($paramsid = null,$paramsval = null,$measureunit = null,$resultdata = array())
    {
        $this->loadModel('ProcessParameterValues');
        //echo $paramsid; die;
        //$resultdata = array();
        $users = $this->request->session()->read('Auth.User');
        $userid = $this->Auth->user('id');
        if(!empty($measureunit)){
                if(in_array($measureunit,array('Å','nm','µm')))
                {
                    $data = $this->calculateMeasurements(trim($paramsval),trim($measureunit));
                    for($measures = 0; $measures < 3; $measures++){
                        if($data['unit'][$measures] == "nm"){
                            $ppval = $this->ProcessParameterValues->find()->where(['process_parameter_id' => trim($paramsid),'parameter_value' => trim($data['value'][$measures]), 'measurement_unit' => trim($data['unit'][$measures]), 'status' => 0])->first();
                            if(empty($ppval)){
                                $processParameterValue = $this->ProcessParameterValues->newEntity();
                                $processParameterValue = $this->ProcessParameterValues->patchEntity($processParameterValue, $this->request->getData());
                                $processParameterValue->created_by = $userid;
                                $processParameterValue->process_parameter_id = trim($paramsid);
                                $processParameterValue->parameter_value = $data['value'][$measures];
                                $processParameterValue->measurement_unit = $data['unit'][$measures];
                                $processParameterValue->organization = $users['business_unit'];
                                $param_vals_save = $this->ProcessParameterValues->save($processParameterValue);
                                $valsaveid = $param_vals_save->id;
                                $resultdata[] = trim($paramsid).",".$valsaveid;                
                            }
                            else
                            {
                               $resultdata[] = $ppval->process_parameter_id.",".$ppval->id;
                            }
                        }                        
                    }
                }
                else
                {
                    $ppval = $this->ProcessParameterValues->find()->where(['process_parameter_id' => trim($paramsid),'parameter_value' => trim($paramsval), 'measurement_unit' => trim($measureunit), 'status' => 0])->first();
                    if(empty($ppval)){
                            $processParameterValue = $this->ProcessParameterValues->newEntity();
                            $processParameterValue = $this->ProcessParameterValues->patchEntity($processParameterValue, $this->request->getData());
                            $processParameterValue->created_by = $userid;
                            $processParameterValue->process_parameter_id = trim($paramsid);
                            $processParameterValue->parameter_value = trim($paramsval);
                            $processParameterValue->measurement_unit = trim($measureunit);
                            $processParameterValue->organization = $users['business_unit'];
                            $param_vals_save = $this->ProcessParameterValues->save($processParameterValue);
                            $valsaveid = $param_vals_save->id;
                            $resultdata[] = trim($paramsid).",".$valsaveid;  
                    }
                    else
                    {
                        $resultdata[] = $ppval->process_parameter_id.",".$ppval->id;
                    }
                }
        }
        else
        {
           $ppval = $this->ProcessParameterValues->find()->where(['process_parameter_id' => trim($paramsid),'parameter_value' => trim($paramsval), 'status' => 0])->first();
            if(empty($ppval)){
                            $processParameterValue = $this->ProcessParameterValues->newEntity();
                            $processParameterValue = $this->ProcessParameterValues->patchEntity($processParameterValue, $this->request->getData());
                            $processParameterValue->created_by = $userid;
                            $processParameterValue->process_parameter_id = trim($paramsid);
                            $processParameterValue->parameter_value = trim($paramsval);
                            $processParameterValue->organization = $users['business_unit'];
                            $param_vals_save = $this->ProcessParameterValues->save($processParameterValue);
                            $valsaveid = $param_vals_save->id;
                            $resultdata[] = trim($paramsid).",".$valsaveid;  
            }
            else
            {
                $resultdata[] = $ppval->process_parameter_id.",".$ppval->id;
            }
           
        }
        return $resultdata; 
        die;
    }
    public function processParamsGets($id) {
        if (!empty($id)) {
            $this->loadModel('ProcessParameters');
                $processParameter = $this->ProcessParameters->find('list', ['valueField' => 'id'])->where(['ProcessParameters.process_type_id =' => $id, 'ProcessParameters.status' => 0]);
                return $processParameter->hydrate(false)->toArray();
                die;
        }
    }
    
    public function getRecipesParametersValuesData($recipeid) {
        $this->loadModel('RecipeParameterValues');
        $rec_params_val = $this->RecipeParameterValues->find('list', ['valueField' => function($row) {
                            return $row['process_parameter_id'] . ',' . $row['process_parameter_value_id'];
                        }])->where(['RecipeParameterValues.recipe_id' => $recipeid, 'RecipeParameterValues.status' => 0]);
        $params_value = $rec_params_val->hydrate(false)->toArray();
        return $params_value; die;
    } 
    public function updateRecipeName($recipeid = null,$processtype = null)
    {
          /***/
        if(!empty($recipeid) && !empty($processtype)){
           $paramsadd = $this->processParamsGets($processtype);
           $prvals = $this->getRecipesParametersValuesData($recipeid);
            $this->loadModel('ProcessParameterValues');
            $this->loadModel('ProcessParameters');
            $this->loadModel('ProcessType');
            $ptype = $this->ProcessType->get($processtype);
            $this->loadModel('MeasurementTypeValues');
            $this->loadModel('Tools');
              $prvals1 = array();
            $rec_name = array();
            $recpsname = '';
            $recipe_process_type = 0;
            if(!empty($paramsadd) && isset($paramsadd)){
            foreach($paramsadd as $params1)
            {
                $parameterdatas = $this->ProcessParameters->get($params1);
                if($parameterdatas->include_in_recipe == 1)
                {
                   if(!empty($prvals) && isset($prvals)){
 
                        foreach($prvals as $vals1)
                        {
                               $first_elemt = explode(",",$vals1);
                               if($first_elemt[0] == $params1)
                               {
                                   $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                   if(!empty($resval1->common_measurement) && ($resval1->common_measurement != 0))
                                   {
                                        $resultformeasure = $this->ProcessParameterValues->find()->where(['common_measurement' => $resval1->common_measurement]);
                                        $result = $resultformeasure->hydrate(false)->toArray(); 
                                        if(!empty($result) && (count($result) > 0))
                                        {
                                            foreach($result as $data)
                                            {
                                                $rec_name[] = $data['parameter_value']."".$data['measurement_unit'];
                                                $prvals1[] = $data['process_parameter_id'].",".$data['id'];
                                            }
                                        }
                                   }
                                   else
                                   {
                                                 
                                        $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                        if(!empty($resval1->parameter_value))
                                        {
                                            if(!empty($resval1->measurement_unit))
                                            {
                                                $rec_name[] =  $resval1->parameter_value."".$resval1->measurement_unit;
                                                //echo $first_elemt[0].",".$first_elemt[1].",".$resval1->measurement_unit;
                                                $prvals1 = $this->getRelatedMeasurement($first_elemt[0],$resval1->parameter_value,$resval1->measurement_unit,$prvals1);
                                                //$prvals1[] = $returndata;
                                            }
                                            else
                                            {
                                                $rec_name[] =  $resval1->parameter_value;
                                                $prvals1[] = $resval1->process_parameter_id.",".$resval1->id;
                                            }  
                                        }
                                   }
                
                               }
                        }
                   }
                  /*if(!empty($newparamsval) && isset($newparamsval)){
                       foreach($newparamsval as $key => $value)
                       {
                           if($key == $params1 && !empty($key))
                           {
                               foreach($value as $ky=>$parval)
                               {
                                   
                                   if(!empty($measurement) && !empty($measurement[$key]) && !empty($parval))
                                   {
                                       if(!empty($measurement[$key][$ky])){
                                       $measuretypeval =  $this->MeasurementTypeValues->get($measurement[$key][$ky]); 
                                            if(!empty($measuretypeval->measurement_unit)){
                                                $parval = $parval."".$measuretypeval->measurement_unit;                                       
                                            }
                                       }
                                   }
                                   $rec_name[] = $parval;
                               }
                           }
                       }              
                   }*/
                }
                   
            }
            }
        
            if($rec_name > 0)
            {
                $filter_arr = (in_array($recipe_process_type,array(3,16))) ? array_reverse(array_filter($rec_name)) : array_filter($rec_name);
                $recpsname = implode(", ",$filter_arr);
            }
           
            if(!empty($ptype->process_type) && !empty($recpsname))
            {
                 $recpsname = $recpsname."-".$ptype->process_type;
            }
            else
            {
                 $recpsname = '';
            }
            return $recpsname;
        }
        else
        {
            return "";
        }
    }
    
    public function changeRecipeName($process_type = null)
    {
        $userid = $this->Auth->user('id');
        $count = 0;
        if(!empty($process_type))
        {
            $recipelist = $this->Recipes->find()->contain('Tools')->where(['recipe_process_type' => $process_type])->hydrate(false)->toArray();
            //pr($recipelist); die;
            foreach($recipelist as $data)
            { 

                $recipe_name = $this->updateRecipeName($data['id'],$process_type);
                if(!empty($recipe_name)){
                    $recipe = $this->Recipes->get($data['id'], [
                        'contain' => []
                    ]);
                    $recipe = $this->Recipes->patchEntity($recipe, $this->request->getData());
                    $recipe->recipe_name = $recipe_name;
                    $recipe->modified_by = $userid;
                    $recipe_save = $this->Recipes->save($recipe);
                    $modelArray = array('RecipeParameters','RecipeParameterValues','RecipeDependentIds');
                    $historyData = $this->History->fetchHistoryData('Recipes',$data['id'],'id',$modelArray);
                    if($historyData){
                        $this->History->saveHistoryDatas($data['id'],$historyData,'RecipeHistory','recipe_id','recipe_parameters','recipe_parameter_values','recipe_dependent_ids','RecipeParameterHistory','RecipeParameterValueHistory','RecipeDependentIdHistory');
                    }
                    $count++;
                }
            }
        }
        echo $count;
        die;
    }
    public function updateRecipeProcess()
    {
        $recipelist = $this->Recipes->find()->contain('Tools')->where(['recipe_process_type' => 0])->hydrate(false)->toArray();
        //pr($recipelist); die;
        foreach($recipelist as $data)
        {
            $recipe = $this->Recipes->get($data['id'], [
                'contain' => []
            ]);
            $recipe = $this->Recipes->patchEntity($recipe, $this->request->getData());
            $recipe->recipe_process_type = $data['tool']['process_type_id'];
            $recipe_save = $this->Recipes->save($recipe);
        }
        echo "Recipe Process Type Added"; die;
    }
    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add() {
        $users = $this->request->session()->read('Auth.User');
        $userid = $this->Auth->user('id');
        $recipe = $this->Recipes->newEntity();
        $this->loadModel('MeasurementTypeValues');
        $this->loadModel('Tools');
        $this->loadModel('ProcessType');
        $recipe_process_type = 0;
        $this->loadModel('BusinessUnits');
        $businessUnitId = $this->Auth->user('business_unit');
         $user_main_role_id = $this->request->session()->read('user_main_role_id');
        $user_role_id = $user_main_role_id;
        
        $japan_id = Configure::read('japan_id');
        $imec_id = Configure::read('imec_id');
        $sites = $this->BusinessUnits->find()->select(['Sites.id','Sites.currency_symbol'])->contain(['Sites'])->where(['BusinessUnits.id' => $businessUnitId])->hydrate(false)->first();
        $show_fileds = true;
        $selectedSites = '';
        $currencySymbol = "";
        if(!empty($sites)){
            $selectedSites = $sites['site']['id'];
            $currencySymbol = $sites['site']['currency_symbol'];
            if($japan_id){
                foreach($japan_id as $k => $japan){
                    if($japan == $selectedSites){
                        $show_fileds = false;
                    }
                }
            }
//            if($japan_id[0] == $selectedSites){
//                $show_wafer_type = false;
//            }
        }
        $japanids = implode(',',$japan_id);
        $imec_ids = implode(',',$imec_id);
        if ($this->request->is('post')) {
            // echo "<pre>";
            // print_r($this->request->getData());
            // die();
            $data = $this->request->data();
            
            //pr($data);
            //die();
            
            $this->request->data['business_unit_id'] = $businessUnitId;
            
            $selectedSites = $this->request->getData('site_id');
            //$this->request->data['site_id'] = 1;
            //$this->request->data['recipeid'] = '';
            $recipe = $this->Recipes->patchEntity($recipe, $this->request->getData());
            
            
            $errors = $recipe->errors();
            //pr($errors);
            $errorsCount =  count($errors);
            if(empty($errors) && $errorsCount <= 1){
                $recipe_process_type = ($this->request->getData('process_types')) ? $this->request->getData('process_types') : 0;
                $ptypeid = '';
                $toolsids = $this->request->getData('tool_id'); 
                // if($toolsids){
                //     $toolsdatas =  $this->Tools->get($toolsids);
                //     if(!empty($toolsdatas->process_type_id))
                //     {
                //     $ptypedatas =  $this->ProcessType->get($toolsdatas->process_type_id);
                //     $ptypeid = $ptypedatas->id;
                //     }
                // }
                
                /*             * *** Add New Parameters Values **** */

                $this->loadModel('ProcessParameterValues');
                $this->loadModel('ProcessParameters');
                $this->loadModel('MeasurementTypeValues');
                $this->loadModel('Tools');
                $toolid = $this->request->getData('tool_id'); // hex id
                $newparamsval = $this->request->getData('process_params_vals');
                $paramsadd = $this->request->getData('parameter');
                $prvals = $this->request->getData('parameter_value');
                //pr($prvals);  pr($paramsadd); 
                
                $prvals1 = array();
                $measurement = $this->request->getData('measure_type');
                // pr($toolid);
                // pr($newparamsval);
                // // pr($paramsadd);
             // pr($prvals); die;
                //pr($measurement); 
                // die;
                //pr($this->request->getData());
                /***/
                $rec_name = array();
                $recpsname = '';
                
                if(!empty($paramsadd) && isset($paramsadd)){
                // echo '<pre>';
                // print_r($recipe);
                // die();
                foreach($paramsadd as $params1)
                {
                    $parameterdatas = $this->ProcessParameters->get($params1);
                    if($parameterdatas->include_in_recipe == 1)
                    {
                       if(!empty($prvals) && isset($prvals)){

                            foreach($prvals as $vals1)
                            {
                                $first_elemt = explode(",",$vals1);
                                if($first_elemt[0] == $params1){
                                    $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                    if($parameterdatas->parameter_name == "Thickness" && $resval1->measurement_unit == "nm"){

                                        if(!empty($resval1->common_measurement) && ($resval1->common_measurement != 0)){
                                            $resultformeasure = $this->ProcessParameterValues->find()->where(['common_measurement' => $resval1->common_measurement,'measurement_unit'=> 'nm']);
                                            $result = $resultformeasure->hydrate(false)->toArray(); 
                                            if(!empty($result) && (count($result) > 0)){
                                                foreach($result as $data){
                                                    $rec_name[$parameterdatas->parameter_name][] = $data['parameter_value']."".$data['measurement_unit'];
                                                    $prvals1[] = $data['process_parameter_id'].",".$data['id'];
                                                }
                                            }
                                        } else {

                                            $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                            if(!empty($resval1->parameter_value))
                                            {
                                                if(!empty($resval1->measurement_unit))
                                                {
                                                    $rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value."".$resval1->measurement_unit;
                                                    //echo $first_elemt[0].",".$first_elemt[1].",".$resval1->measurement_unit;
                                                    $prvals1 = $this->getRelatedMeasurement($first_elemt[0],$resval1->parameter_value,$resval1->measurement_unit,$prvals1);
                                                    //$prvals1[] = $returndata;
                                                }
                                                else
                                                {
                                                    $rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value;
                                                    $prvals1[] = $resval1->process_parameter_id.",".$resval1->id;
                                                }  
                                            }
                                        }
                                    }
                                    
                                    if($parameterdatas->parameter_name != "Thickness"){
                                        if(!empty($resval1->common_measurement) && ($resval1->common_measurement != 0)){
                                            $resultformeasure = $this->ProcessParameterValues->find()->where(['common_measurement' => $resval1->common_measurement]);
                                            $result = $resultformeasure->hydrate(false)->toArray(); 
                                            if(!empty($result) && (count($result) > 0)){
                                                foreach($result as $data){
                                                    $rec_name[$parameterdatas->parameter_name][] = $data['parameter_value']."".$data['measurement_unit'];
                                                    $prvals1[] = $data['process_parameter_id'].",".$data['id'];
                                                }
                                            }
                                        } else {

                                            $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                            if(!empty($resval1->parameter_value))
                                            {
                                                if(!empty($resval1->measurement_unit))
                                                {
                                                    $rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value."".$resval1->measurement_unit;
                                                    //echo $first_elemt[0].",".$first_elemt[1].",".$resval1->measurement_unit;
                                                    $prvals1 = $this->getRelatedMeasurement($first_elemt[0],$resval1->parameter_value,$resval1->measurement_unit,$prvals1);
                                                    //$prvals1[] = $returndata;
                                                }
                                                else
                                                {
                                                    $rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value;
                                                    $prvals1[] = $resval1->process_parameter_id.",".$resval1->id;
                                                }  
                                            }
                                        }
                                    }
                                }else{
                                    if(!isset($rec_name[$parameterdatas->parameter_name])){
                                        $recipe_name_order = Configure::read('recipe_name_order_'.$recipe_process_type);
                                        if($recipe_name_order){
                                            //$rec_name[$parameterdatas->parameter_name] = "NOT";
                                        }
                                    }
                                }
                            }
                       }
                       if(!empty($newparamsval) && isset($newparamsval)){
                           foreach($newparamsval as $key => $value)
                           {
                               if($key == $params1 && !empty($key))
                               {
                                   foreach($value as $ky=>$parval)
                                   {

                                       if(!empty($measurement) && !empty($measurement[$key]) && !empty($parval))
                                       {
                                           if(!empty($measurement[$key][$ky])){
                                           $measuretypeval =  $this->MeasurementTypeValues->get($measurement[$key][$ky]); 
                                                //pr($measuretypeval);
                                                if(!empty($measuretypeval->measurement_unit)){
                                                    if($parameterdatas->parameter_name == "Thickness" && $measuretypeval->measurement_unit == "nm"){
                                                        $parval = $parval."".$measuretypeval->measurement_unit;
                                                    }else if($parameterdatas->parameter_name == "Thickness" && $measuretypeval->measurement_unit != "nm"){
                                                        $parval = '';
                                                    }
                                                    if($parameterdatas->parameter_name != "Thickness"){
                                                        if($parval){
                                                            $parval = $parval."".$measuretypeval->measurement_unit;
                                                        }else{
                                                            $parval = "";
                                                        } 
                                                    }                                   
                                                }
                                           }
                                       }
                                       if(empty($parval)){
                                            if(!isset($rec_name[$parameterdatas->parameter_name])){
                                                $recipe_name_order = Configure::read('recipe_name_order_'.$recipe_process_type);
                                                if($recipe_name_order){
                                                    //$parval = "NOT";
                                                }
                                            }                                           
                                       }else{
                                            $rec_name[$parameterdatas->parameter_name][] = $parval;
                                       }
                                   }
                               }
                           }              
                       }
                    }else{
                        if(!empty($prvals) && isset($prvals)){

                            foreach($prvals as $vals1)
                            {
                                $first_elemt = explode(",",$vals1);
                                if($first_elemt[0] == $params1){
                                    $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                    if($parameterdatas->parameter_name == "Thickness" && $resval1->measurement_unit == "nm"){

                                        if(!empty($resval1->common_measurement) && ($resval1->common_measurement != 0)){
                                            $resultformeasure = $this->ProcessParameterValues->find()->where(['common_measurement' => $resval1->common_measurement,'measurement_unit'=> 'nm']);
                                            $result = $resultformeasure->hydrate(false)->toArray(); 
                                            if(!empty($result) && (count($result) > 0)){
                                                foreach($result as $data){
                                                    //$rec_name[$parameterdatas->parameter_name][] = $data['parameter_value']."".$data['measurement_unit'];
                                                    $prvals1[] = $data['process_parameter_id'].",".$data['id'];
                                                }
                                            }
                                        } else {

                                            $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                            if(!empty($resval1->parameter_value))
                                            {
                                                if(!empty($resval1->measurement_unit))
                                                {
                                                    //$rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value."".$resval1->measurement_unit;
                                                    //echo $first_elemt[0].",".$first_elemt[1].",".$resval1->measurement_unit;
                                                    $prvals1 = $this->getRelatedMeasurement($first_elemt[0],$resval1->parameter_value,$resval1->measurement_unit,$prvals1);
                                                    //$prvals1[] = $returndata;
                                                }
                                                else
                                                {
                                                    //$rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value;
                                                    $prvals1[] = $resval1->process_parameter_id.",".$resval1->id;
                                                }  
                                            }
                                        }
                                    }
                                    
                                    if($parameterdatas->parameter_name != "Thickness"){
                                        if(!empty($resval1->common_measurement) && ($resval1->common_measurement != 0)){
                                            $resultformeasure = $this->ProcessParameterValues->find()->where(['common_measurement' => $resval1->common_measurement]);
                                            $result = $resultformeasure->hydrate(false)->toArray(); 
                                            if(!empty($result) && (count($result) > 0)){
                                                foreach($result as $data){
                                                    //$rec_name[$parameterdatas->parameter_name][] = $data['parameter_value']."".$data['measurement_unit'];
                                                    $prvals1[] = $data['process_parameter_id'].",".$data['id'];
                                                }
                                            }
                                        } else {

                                            $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                            if(!empty($resval1->parameter_value))
                                            {
                                                if(!empty($resval1->measurement_unit))
                                                {
                                                    //$rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value."".$resval1->measurement_unit;
                                                    //echo $first_elemt[0].",".$first_elemt[1].",".$resval1->measurement_unit;
                                                    $prvals1 = $this->getRelatedMeasurement($first_elemt[0],$resval1->parameter_value,$resval1->measurement_unit,$prvals1);
                                                    //$prvals1[] = $returndata;
                                                }
                                                else
                                                {
                                                    //$rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value;
                                                    $prvals1[] = $resval1->process_parameter_id.",".$resval1->id;
                                                }  
                                            }
                                        }
                                    }
                                }else{
                                    if(!isset($rec_name[$parameterdatas->parameter_name])){
                                        $recipe_name_order = Configure::read('recipe_name_order_'.$recipe_process_type);
                                        if($recipe_name_order){
                                            //$rec_name[$parameterdatas->parameter_name] = "NOT";
                                        }
                                    }
                                }
                            }
                       }
                    }

                }
                }
//                pr($rec_name);
//                echo "hey";
//                die();
//                if($rec_name > 0)
//                {
//                    $filter_arr = (in_array($recipe_process_type,array(3,16))) ? array_reverse(array_filter($rec_name)) : array_filter($rec_name);
//                    $recpsname = implode(", ",$filter_arr);
//                }        
                
                
                
                
                $process_type_include_in_naming_convention = Configure::read('process_type_include_in_naming_convention');            
                if(!empty($toolid))
                {
                    $toolsdata1 =  $this->Tools->get($toolid);
                    $processtypeid = '';
                    if(!empty($toolsdata1->process_type_id))
                    {
                        $process_type_ids = explode(",",$toolsdata1->process_type_id);                   
                        foreach($process_type_ids as $process_type_id){
                            if($process_type_id == $recipe_process_type){
                                $processtypeid = $process_type_id;
                            }
                        }
                        if(empty($processtypeid)){
                            $processtypeid = $process_type_ids[0];
                        }                  
                        $ptypedata =  $this->ProcessType->get($processtypeid);
                       
                        if(!in_array($processtypeid, $process_type_include_in_naming_convention)){
                            $newRecipeArray = array();
                            if($rec_name > 0){
                                foreach($rec_name as $key => $recName){
                                    $newRecipeArray[$key] = implode(", ",$recName);
                                    //$newRecipeArray
                                }
                                $recpsname = implode(", ",$newRecipeArray);
                            }
                            
//                            if($rec_name > 0){
//                                //$filter_arr = (in_array($recipe_process_type,array(3,16))) ? array_reverse(array_filter($rec_name)) : array_filter($rec_name);
//                                $recpsname = implode(", ",$rec_name);
//                            }
                            if(!empty($ptypedata->process_type) && !empty($recpsname)){
                                $recpsname = $recpsname."-".$ptypedata->process_type;
                            }
                            else{
                                $recpsname = $ptypedata->process_type;
                            }
                        }else{
                            if($rec_name > 0){
                                $rec_name = $this->recipeNameOrder($rec_name,$processtypeid,$toolsdata1->tool_name);
                            }   
                            if($rec_name){
                                $recpsname = implode(", ",$rec_name);
                            }
                            if(empty($recpsname)){
                                $recpsname = $ptypedata->process_type;
                            }
                        }
                       
//                       if(!empty($recpsname))
//                       {
//                            $recpsname = $recpsname."-".$ptypedata->process_type;
//                       }
//                       else
//                       {
//                            $recpsname = $ptypedata->process_type;
//                       }
                    }
                }else{
                    if($recipe_process_type){
                        $ptypedata =  $this->ProcessType->get($recipe_process_type);
                        if(!in_array($recipe_process_type, $process_type_include_in_naming_convention)){
                            $newRecipeArray = array();
                            if($rec_name > 0){
                                foreach($rec_name as $key => $recName){
                                    $newRecipeArray[$key] = implode(", ",$recName);
                                    //$newRecipeArray
                                }
                                $recpsname = implode(", ",$newRecipeArray);
                                //$filter_arr = (in_array($recipe_process_type,array(3,16))) ? array_reverse(array_filter($rec_name)) : array_filter($rec_name);
                                //$recpsname = implode(", ",$rec_name);
                            }
                            if(!empty($ptypedata->process_type) && !empty($recpsname)){
                                $recpsname = $recpsname."-".$ptypedata->process_type;
                            }
                            else{
                                $recpsname = $ptypedata->process_type;
                            }
                        }else{
                            if($rec_name > 0){
                                $rec_name = $this->recipeNameOrder($rec_name,$recipe_process_type);
                            }   
                            if($rec_name){
                                $recpsname = implode(", ",$rec_name);
                            }
                            if(empty($recpsname)){
                                $recpsname = $ptypedata->process_type;
                            }
                        }
                        
                    }
                }
                //echo $recpsname;
                //die();
                /***/
                // pr($rec_name); pr($newparamsval);  die;
                $total_prms = (!empty($paramsadd)) ? count($paramsadd) : 0;
                $newpushval = array();
                $ppvalids = array();
                $prms = "";
                if (($newparamsval) && isset($newparamsval)) {
                    for ($prms = 0; $prms < $total_prms; $prms++) {
                        $params = $paramsadd[$prms];
                        $measure = 0;
                        if (!empty($newparamsval[$params])) {
                            foreach ($newparamsval[$params] as $vals) {
                                // pr($newparamsval[$params]); echo $vals; echo $params;
                                if (!empty($vals) && isset($vals)) {
                                    if(!empty($measurement[$params])){
                                        $measval = $this->MeasurementTypeValues->get($measurement[$params][$measure]);
                                        if(in_array($measval->measurement_unit,array('Å','nm','µm')))
                                        {
                                                $data = $this->calculateMeasurements($vals,$measval->measurement_unit);
                                                $lastids = 0;
                                                for($measures = 0; $measures < 3; $measures++)
                                                {
                                                    if($data['unit'][$measures] == "nm"){
                                                        $ppval = $this->ProcessParameterValues->find()->where(['process_parameter_id' => trim($paramsadd[$prms]),'parameter_value' => trim($data['value'][$measures]), 'measurement_unit' => trim($data['unit'][$measures]), 'status' => 0])->first();
                                                        if(empty($ppval)){
                                                        $processParameterValue = $this->ProcessParameterValues->newEntity();
                                                        $processParameterValue = $this->ProcessParameterValues->patchEntity($processParameterValue, $this->request->getData());
                                                        $processParameterValue->created_by = $userid;
                                                        $processParameterValue->process_parameter_id = $paramsadd[$prms];
                                                        $processParameterValue->parameter_value = $data['value'][$measures];
                                                        $processParameterValue->measurement_unit = $data['unit'][$measures];
                                                        $processParameterValue->organization = $users['business_unit'];
                                                        if($lastids != 0){
                                                          $processParameterValue->common_measurement = $lastids;
                                                        }
                                                        $param_vals_save = $this->ProcessParameterValues->save($processParameterValue);
                                                        $valsaveid = $param_vals_save->id;
                                                        if(($valsaveid) && ($measures == 0))
                                                        {
                                                            $lastids = $valsaveid;
                                                        }
                                                        $newpushval[] = $paramsadd[$prms] . "," . $valsaveid;
                                                        }
                                                        else
                                                        {
                                                            $ppids = ($ppval->process_parameter_id) ? $ppval->process_parameter_id : 0;
                                                            $ppvids = ($ppval->id) ? $ppval->id : 0;
                                                            $newpushval[] = $ppids . "," . $ppvids;
                                                        }
                                                    }                                                    
                                                }
                                                if($lastids != 0){
                                                $this->ProcessParameterValues->updateAll(array("common_measurement"=>$lastids),array("id"=>$lastids));
                                                }
                                        }
                                        else
                                        {
                                                    $ppval = $this->ProcessParameterValues->find()->where(['process_parameter_id' => trim($paramsadd[$prms]),'parameter_value' => trim($vals), 'measurement_unit' => trim($measval->measurement_unit), 'status' => 0])->first();

                                                    if(empty($ppval)){
                                                    $processParameterValue = $this->ProcessParameterValues->newEntity();
                                                    $processParameterValue = $this->ProcessParameterValues->patchEntity($processParameterValue, $this->request->getData());
                                                    $processParameterValue->created_by = $userid;
                                                    $processParameterValue->process_parameter_id = $paramsadd[$prms];
                                                    $processParameterValue->parameter_value = $vals;
                                                    $processParameterValue->measurement_unit = $measval->measurement_unit;
                                                    $processParameterValue->organization = $users['business_unit'];
                                                    $param_vals_save = $this->ProcessParameterValues->save($processParameterValue);
                                                    $valsaveid = $param_vals_save->id;
                                                    $newpushval[] = $paramsadd[$prms] . "," . $valsaveid;
                                                    }
                                                    else
                                                    {
                                                        $ppids = ($ppval->process_parameter_id) ? $ppval->process_parameter_id : 0;
                                                        $ppvids = ($ppval->id) ? $ppval->id : 0;
                                                        $newpushval[] = $ppids . "," . $ppvids;
                                                    }
                                        }
                                        $measure++;
                                    }
                                    else
                                    {
                                            $ppval = $this->ProcessParameterValues->find()->where(['process_parameter_id' => trim($paramsadd[$prms]),'parameter_value' => trim($vals), 'status' => 0])->first();
                                            if(empty($ppval))
                                            {
                                                $processParameterValue = $this->ProcessParameterValues->newEntity();
                                                $processParameterValue = $this->ProcessParameterValues->patchEntity($processParameterValue, $this->request->getData());
                                                $processParameterValue->created_by = $userid;
                                                $processParameterValue->process_parameter_id = $paramsadd[$prms];
                                                $processParameterValue->parameter_value = $vals;
                                                $processParameterValue->organization = $users['business_unit'];
                                                //$processParameterValue->measurement_unit = $measurement[$params][$measure];
                                                $param_vals_save = $this->ProcessParameterValues->save($processParameterValue);
                                                $valsaveid = $param_vals_save->id;
                                                $newpushval[] = $paramsadd[$prms] . "," . $valsaveid;
                                            }
                                            else
                                            {
                                                $ppids = ($ppval->process_parameter_id) ? $ppval->process_parameter_id : 0;
                                                $ppvids = ($ppval->id) ? $ppval->id : 0;
                                                $newpushval[] = $ppids . "," . $ppvids;
                                            }

                                    }

                                }
                            }
                        }
                        //echo $total_prms; die;
                    }
                }    

                if(empty($prvals))
                {
                    $prvals = array();
                    $this->request->data['parameter_value'] = array();
                }
//                pr($newpushval);
//                pr($prvals);
//                pr($prvals1);
                
                if(empty($prvals1))
                {
                    $prvals1 = array();
                    $this->request->data['parameter_value'] = array();
                }
               // $prvals1 = (count($prvals1) > 0) ? $prvals1 : $prvals;

                if (count($newpushval) > 0 && isset($newpushval)) {
                    $this->request->data['parameter_value'] = array_merge($prvals1, $newpushval);
                }
                else
                {
                    $this->request->data['parameter_value'] = $prvals1;
                }
                //pr($this->request->data['parameter_value']);
                //die();
                $this->request->data['parameter_value'] = array_unique($this->request->data['parameter_value']); 
                 // pr($prvals1);
             //pr($this->request->data['parameter_value']);
                 //die;
               // die;
                /*** Remove Duplicate name ***/
                $comparedata = $this->request->data['parameter_value'];

                /*
                array_walk($comparedata, function (&$v, $k) { $v = explode(",",$v); $v = $v[1]; }); 
                if(!empty($ptypeid))
                {
                    $this->loadModel('RecipeParameterValues');
                    $options = array(
                        'conditions' => array('RecipeParameterValues.process_type_id' => $ptypeid),
                        'group' => 'RecipeParameterValues.recipe_id'
                    );

                    $data = $this->RecipeParameterValues->find('all', $options)->select(['gc'=>'GROUP_CONCAT(RecipeParameterValues.process_parameter_value_id SEPARATOR ",")'])->toArray();
                    if(!empty($data)){
                        foreach($data as $gendata)
                        {
                            $gcdata = explode(",",$gendata->gc);
                            if(count($gcdata) == count($comparedata))
                            {
                                $result=array_diff($gcdata,$comparedata);
                                if(empty($result))
                                {
                                     $this->Flash->error(__('Recipe with same parameters values is already exist.'));
                                     return $this->redirect(['action' => 'index']);
                                }
                            }
                        }
                    }
                }
                */
                /*** Remove Duplicate name ***/

                /***** Add New Parameters Values *****/

                
                $recipe->created_by = $userid;
                if(isset($data['virtual_recipe'])){
                    $data['virtual_recipe'] = 1;
                    $recipe->virtual_recipe = 1;
                }else{
                    if(!in_array($selectedSites, $japan_id)){
                        $recipe->recipe_name = $recpsname;  // auto created
                    }else{
                        if(trim($this->request->getData('recipe_name')) == ""){
                            $recipe->recipe_name = $recpsname;  // auto created
                        } 
                    }                     
                }
                if(!isset($data['is_multilayer'])) {
                    $recipe->is_multilayer = null;
                    $recipe->recipe_count = null;
                }             
                $recipe->status = 0;
                $recipe->recipe_process_type = $recipe_process_type;
                $recipe_save = $this->Recipes->save($recipe);
                
                if($recipe_save){
                    $toolid = $recipe_save->tool_id;
                    $tool_data = $this->Tools->find()->where(['id' => $toolid]);
                    $process_type_data = $tool_data->hydrate(false)->toArray();
                    if($recipe_process_type != 0 && !empty($recipe_process_type)){
                        $process_type = $recipe_process_type;
                    }
                    else if(empty($process_type_data[0]['process_type_id'])) {
                        $process_type = 0;
                    } else {
                        $process_type = $process_type_data[0]['process_type_id'];
                    }
                }
                else
                {
                    $recipeerr= $recipe->getErrors();
                }
                //pr($recipeerr);
                //die();
                if (!empty($recipe_save->id)) {


                    if (!empty($this->request->data['recipe_before_dependent']) && count($this->request->data['recipe_before_dependent']) > 0) {
                        $recipe_before_dependent = $this->request->data['recipe_before_dependent'];
                        $this->loadModel('RecipeDependentIds');
                        foreach ($recipe_before_dependent as $dependent) {
                            if (!empty($dependent)) {
                                $recp_dependent = $this->RecipeDependentIds->newEntity();
                                $recp_dependents = $this->RecipeDependentIds->patchEntity($recp_dependent, $this->request->getData());
                                $recp_dependents->recipe_id = $recipe_save->id;
                                $recp_dependents->dependent_id = $dependent;
                                $recp_dependents->position = 1;
                                $recp_dependents->created_by = $userid;
                                $this->RecipeDependentIds->save($recp_dependents);
                            }
                        }
                    }
                    if (!empty($this->request->data['recipe_after_dependent']) && count($this->request->data['recipe_after_dependent']) > 0) {
                        $recipe_after_dependent = $this->request->data['recipe_after_dependent'];
                        $this->loadModel('RecipeDependentIds');
                        foreach ($recipe_after_dependent as $after_dependent) {
                            if (!empty($after_dependent)) {
                                $recp_after_dependent = $this->RecipeDependentIds->newEntity();
                                $recp_after_dependents = $this->RecipeDependentIds->patchEntity($recp_after_dependent, $this->request->getData());
                                $recp_after_dependents->recipe_id = $recipe_save->id;
                                $recp_after_dependents->dependent_id = $after_dependent;
                                $recp_after_dependents->position = 2;
                                $recp_after_dependents->created_by = $userid;
                                $this->RecipeDependentIds->save($recp_after_dependents);
                            }
                        }
                    }
                    if (!empty($this->request->data['parameter']) && count($this->request->data['parameter']) > 0 && !empty($this->request->data['parameter_value'])) {
                        $parameters = $this->request->data['parameter'];
                        $this->loadModel('RecipeParameters');
                        foreach ($parameters as $parameter) {
                            if (!empty($parameter)) {
                                $paramtr_vals = $this->request->data['parameter_value'];
                                if (!empty($paramtr_vals)) {
                                    $paramid_arr = array();
                                    foreach ($paramtr_vals as $vals) {
                                        $paramsid = explode(",", $vals);
                                        $paramid_arr[] = $paramsid[0];
                                    }
                                    if (in_array($parameter, $paramid_arr)) {
                                        $recp_param = $this->RecipeParameters->newEntity();
                                        $recipe_parameter = $this->RecipeParameters->patchEntity($recp_param, $this->request->getData());
                                        $recipe_parameter->recipe_id = $recipe_save->id;
                                        $recipe_parameter->process_parameter_id = $parameter;
                                        $recipe_parameter->created_by = $userid;
                                        $recipe_parameter->process_type_id = $process_type;
                                        //debug($tool_equivalent_add); die;
                                        $this->RecipeParameters->save($recipe_parameter);
                                    }
                                }
                            }
                        }
                    }

                    if (!empty($this->request->data['parameter_value']) && count($this->request->data['parameter_value']) > 0) {
                        $parameter_value = $this->request->data['parameter_value'];
                        $this->loadModel('RecipeParameterValues');
                        foreach ($parameter_value as $parameter_val) {
                            if (!empty($parameter_val) && !empty($recipe->parameter)) {
                                $vals = explode(",", $parameter_val);
                                if (in_array($vals[0], $recipe->parameter)) {
                                    $recp_param_value = $this->RecipeParameterValues->newEntity();
                                    $recipe_parameter_val = $this->RecipeParameterValues->patchEntity($recp_param_value, $this->request->getData());
                                    $recipe_parameter_val->recipe_id = $recipe_save->id;
                                    $recipe_parameter_val->process_type_id = $process_type;
                                    $recipe_parameter_val->process_parameter_id = $vals[0];
                                    $recipe_parameter_val->process_parameter_value_id = $vals[1];

                                    $recipe_parameter_val->created_by = $userid;
                                    //debug($tool_equivalent_add); die;
                                    $this->RecipeParameterValues->save($recipe_parameter_val);
                                }
                            }
                        }
                    }
                    
                    $modelArray = array('RecipeParameters','RecipeParameterValues','RecipeDependentIds');
                    $historyData = $this->History->fetchHistoryData('Recipes',$recipe_save->id,'id',$modelArray);
                    //echo "<pre>"; print_r($historyData); exit;
                    if($historyData){
                        $this->History->saveHistoryDatas($recipe_save->id,$historyData,'RecipeHistory','recipe_id','recipe_parameters','recipe_parameter_values','recipe_dependent_ids','RecipeParameterHistory','RecipeParameterValueHistory','RecipeDependentIdHistory');
                    }
                    
                    $this->Flash->success(__('The recipe has been saved.'));
                    return $this->redirect(['action' => 'index']);
                }
                if(isset($recipeerr['recipe_name']['_isUnique']))
                    {
                            $this->Flash->error(__($recipeerr['recipe_name']['_isUnique']));
                    }
                else
                {
                    $this->Flash->error(__('The recipe could not be saved. Please, try again.'));

                }
            
            }else{
                $this->Flash->error(__('The recipe could not be saved. Please, try again.'));
            }           
            
        }
        //$tool = $this->Recipes->Tools->find('all')->where(['Tools.status !=' => 2,'for_virtual' => 0]);
        $tools = array();
        if(in_array($selectedSites,$japan_id)){
            $name = 'tool_name';
            $tool = $this->Recipes->Tools->find('all')->where(['Tools.site_id IN' => $japan_id,'Tools.status !=' => 2,'for_virtual' => 0])->order(['Tools.tool_name' => 'asc']);
        }
        else if(in_array($selectedSites,$imec_id)){
            $name = 'tool_name';
            $tool = $this->Recipes->Tools->find('all')->where(['Tools.site_id IN' => $imec_id,'Tools.status !=' => 2,'for_virtual' => 0])->order(['Tools.tool_name' => 'asc']);
        }
        else{
            
            $tool = $this->Recipes->Tools->find('all')->where(['Tools.site_id' => $selectedSites,'Tools.status !=' => 2,'for_virtual' => 0])->order(['Tools.hex_id' => 'asc']);
            $name = 'hex_id';
        }
        foreach ($tool as $key => $val) {
            $tools[$val['id']] = $val[$name];
        }

        $recipeDepd = $this->Recipes->find('all')->where(['Recipes.status =' => 0,'business_unit_id' => $users['business_unit']]);

        $recipeDepds = array();
        foreach ($recipeDepd as $key => $val) {
            $recipeDepds[$val['id']] = $val['recipe_name'];
        }

      
        $businessUnits = array();
        //$this->loadModel('BusinessUnits');
        $user_main_role_id = $this->request->session()->read('user_main_role_id');
        if ($user_main_role_id == 5) {
            $businessUnits = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['status' => 0]);
        }else{
            $businessUnits = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['id' => $users['business_unit'], 'status' => 0]);
        }

        $businessUnits = $businessUnits->hydrate(false)->toArray();
        //pr($businessUnits->hydrate(false)->toArray()); die;
        $this->set(compact('japanids','japan_id','currencySymbol','selectedSites','recipe', 'tools', 'recipeDepds', 'businessUnits','businessUnitId','user_role_id','imec_id','imec_ids'));
        $this->set('_serialize', ['recipe']);
    
    }
    public function calculateMeasurements($value,$unit)
    {
        $nm = 'nm';
        $a = 'Å';
        $um = 'µm';  
         
        if($unit == 'nm')
        {
            $measurement['value'][0] = $value;
            $measurement['unit'][0] = $nm;
            $measurement['value'][1] = $value * 10;
            $measurement['unit'][1] = $a;
            $measurement['value'][2] = $value / 1000;
            $measurement['unit'][2] = $um;
        }
        if($unit == 'Å')
        {
            $measurement['value'][0] = $value;
            $measurement['unit'][0] = $a;
            $measurement['value'][1] = $value / 10;
            $measurement['unit'][1] = $nm;
            $measurement['value'][2] = $value / 10000;
            $measurement['unit'][2] = $um;
        }
        if($unit == 'µm')
        {
            $measurement['value'][0] = $value;
            $measurement['unit'][0] = $um;
            $measurement['value'][1] = $value * 10000;
            $measurement['unit'][1] = $a;
            $measurement['value'][2] = $value * 1000;
            $measurement['unit'][2] = $nm;
        }
        /*if($unit == 'nm')
        {
            if($value > 100)
            {
                $measurement['value'][0] = $value / 1000;
                $measurement['unit'][0] = $um;
            }
            else if($value < 1){
                $measurement['value'][0] = $value * 10;
                $measurement['unit'][0] = $a;
            }
            else
            {
                $measurement['value'][0] = $value;
                $measurement['unit'][0] = $nm;
            }
        }
        if($unit == 'Å')
        {
            if($value >= 10)
            {
                $measurement['value'][0] = $value / 10;
                $measurement['unit'][0] = $nm;
            }
            else if($value >= 1000){
                $measurement['value'][0] = $value / 10000;
                $measurement['unit'][0] = $um;
            }
            else
            {
                $measurement['value'][0] = $value;
                $measurement['unit'][0] = $a;
            }
        }
        if($unit == 'µm')
        {
            if($value >= 0.001 && $value < 0.1)
            {
                $measurement['value'][0] = $value * 1000;
                $measurement['unit'][0] = $nm;
            }
            else if($value < 0.001){
                $measurement['value'][0] = $value * 10000;
                $measurement['unit'][0] = $a;
            }
            else
            {
                $measurement['value'][0] = $value;
                $measurement['unit'][0] = $um;
            }
        }*/
        
        return $measurement;
    }

    /**
     * Edit method
     *
     * @param string|null $id Recipe id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function checkOnUpdateRecipeExistOrNot($id,$recipeid)
    {
        //return true;
        $logical_recipe_id =  Configure::read('logical_recipe_id');
        $recipe = $this->Recipes->get($id);
//        echo "<pre>";
//        print_r($recipe);
//        die();
        $logical_recipe = trim($recipe->recipeid);
        $where = array();
        if($recipeid){
            if ($recipeid !=  $logical_recipe) {
                $where['recipeid'] = $recipeid;
                $where['status'] = $recipe->status;
                $where['id !='] = $id;
                if ($id < $logical_recipe_id) {
                 $where['id >'] = $logical_recipe_id;
                }

               if($this->Recipes->find()->where([$where])->toArray())
                {
                    return true;
                }
                else
                {
                    return false;
                }
            }
            else {
                return false; 
            }
        }else{
           return false;
        }
       
    }
    
    public function checkRecipeExistOrNot($recipeid)
    {
        $logical_recipe_id =  Configure::read('logical_recipe_id');
        $recipeid = $this->request->getData('recipeid');
        $id = $this->request->getData('id');
        $where = array();
        if($id){
            $where['recipeid'] = $recipeid;
            $where['status'] = 0;
            $where['id !='] = $id;
            if ($id < $logical_recipe_id) {
             $where['id >'] = $logical_recipe_id;
            }
        }else{
            $where['recipeid'] = $recipeid;
            $where['status'] = 0;
        }
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        if($this->Recipes->find()->where([$where])->toArray())
        {
            echo  'exist';
        }
        else
        {
            echo  'notExist';
        }
    }
    
    public function edit($id = null) {

        $users = $this->request->session()->read('Auth.User');
        $userid = $this->Auth->user('id');
        $businessUnitId = $this->Auth->user('business_unit');
         $user_main_role_id = $this->request->session()->read('user_main_role_id');
        $user_role_id = $user_main_role_id;
        $recipe = $this->Recipes->get($id, [
            'contain' => ['Sites']
        ]);
        $site_url = Configure::read('site_url');
        $recipe_name_change_permission = Configure::read('recipe_name_change_permission');
        $confirm_url = Router::url(['controller' => 'recipes', 'action' => 'edit'], TRUE) . '/' . $id;
        $register_url = Router::url(['controller' => 'users', 'action' => 'register'], TRUE);
        $userinfo = $users['first_name'].' '.$users['last_name'];
        //$refer_url = $this->referer('/', true);        
        $refer_url = [];
        $search_history = $this->request->session()->read('search_history');
        if(!empty($search_history)){
            if(isset($search_history['recipes_listing']) && !empty($search_history['recipes_listing'])){
                $refer_url = $search_history['recipes_listing'];
            }
        }
        $checkrecipe = TableRegistry::get('Recipes');
        $this->loadModel('RecipeParameters');
        $this->loadModel('RecipeParameterValues');
        $this->loadModel('RecipeDependentIds');
        $this->loadModel('MeasurementTypeValues');
        $this->loadModel('Tools');
        $this->loadModel('ProcessType');
        
        $japan_id = Configure::read('japan_id');
        $imec_id = Configure::read('imec_id');
        
        $this->loadModel('BusinessUnits');
        $sites = $this->BusinessUnits->find()->select(['Sites.id','Sites.currency_symbol'])->contain(['Sites'])->where(['BusinessUnits.id' => $businessUnitId])->hydrate(false)->first();
        $show_fileds = true;
        $selectedSites = '';
        $currencySymbol = "";
        $selectedSites = $recipe['site_id'];
        $currencySymbol = $recipe['site']['currency_symbol'];
        if(!empty($sites)){
            $selectedSitesUser = $sites['site']['id'];
        }
        /** chahat code*/
      /*  if($recipe->site_id != $selectedSitesUser && !in_array($user_role_id, Configure::read('organization_drop_access'))) {
            if($refer_url){
                if($refer_url == '/'){
                    return $this->redirect(['action' => 'index']);
                }else{
                    return $this->redirect($refer_url);
                }
            }else{
                return $this->redirect(['action' => 'index']);
            }

        
        } */
        $japanids = implode(',',$japan_id);
        $imec_ids = implode(',',$imec_id);
        $params = $this->RecipeParameters->find('list', ['keyField' => 'id', 'valueField' => 'process_parameter_id'])->where(['RecipeParameters.recipe_id' => $recipe->id]);
        
        $ptypeid = '';
        if(!empty($recipe->tool_id)){
        $tools = $this->Tools->find('all', ['conditions' => ['Tools.id' => $recipe->tool_id]])->first();
        $ptypeid = $tools->process_type_id;
        }

        
        if($recipe->recipe_process_type != 0)
        {
            $selected_ptype = $recipe->recipe_process_type;
        }
        else if ((strpos($ptypeid, ',') !== false) && !empty($ptypeid)) {
                        $tptype = explode(",",$ptypeid);
                        $selected_ptype = $tptype[0];
        }
        else
        {
           $selected_ptype = (!empty($ptypeid)) ? $ptypeid : 0;
        }
        
        $param_values = $this->RecipeParameterValues->find('list', [
                    'keyField' => 'id',
                    'valueField' => function ($value) {
                        return $value->process_parameter_id . "," . $value->process_parameter_value_id;
                    }
                ])->where(['RecipeParameterValues.recipe_id' => $recipe->id]);
        $virtualFields = "CONCAT(RecipeDependentIds.dependent_id, '.', RecipeDependentIds.id)";
        $related_recipe = $this->RecipeDependentIds->find('list', ['keyField' => 'dependentKeys', 'valueField' => 'recipeName'])->contain(['RecipesInner'])->select(['RecipeDependentIds.id','dependentKeys'=>$virtualFields,'recipeName'=>'RecipesInner.recipe_name'])->where(['RecipeDependentIds.recipe_id' => $id, 'RecipeDependentIds.position' => 1,'RecipesInner.status !=' => 2])->toArray();
        $after_related_recipe = $this->RecipeDependentIds->find('list', ['keyField' => 'dependentKeys', 'valueField' => 'recipeName'])->contain(['RecipesInner'])->select(['RecipeDependentIds.id','dependentKeys'=>$virtualFields,'recipeName'=>'RecipesInner.recipe_name'])->where(['RecipeDependentIds.recipe_id' => $id, 'RecipeDependentIds.position' => 2,'RecipesInner.status !=' => 2])->toArray();
        
        $ptypes = '';
        $recipe_process = ($recipe->recipe_process_type != 0) ? $recipe->recipe_process_type : 0;
        //echo $recipe_process;
        if(!empty($recipe->tool_id)){
            $tools = $this->Tools->find('all', ['conditions' => ['Tools.id' => $recipe->tool_id]])->first();
            if (!empty($tools->process_type_id)) {
                    if (strpos($tools->process_type_id, ',') !== false) {
                        $tptype = explode(",",$tools->process_type_id);
                        $tptype = $tptype[0];
                    }
                    else
                    {
                       $tptype = $tools->process_type_id;
                    }
                    //$recipe_process = ($recipe_process != 0) ? $recipe_process : $tptype;
                    $ptypes = $this->ProcessType->find('list', ['keyField' => 'id', 'valueField' => 'process_type'])->where(['ProcessType.id IN' => explode(",",$tools->process_type_id)])->hydrate(false)->toArray();
            }
        }
        //echo $recipe_process;
        if ($this->request->is(['patch', 'post', 'put'])) {
            $selectedSites = $this->request->getData('site_id');
            //$refer_url = $this->request->getData('refer_url');
           
            //$this->request->data['site_id'] = 1;      
            if(!$this->checkOnUpdateRecipeExistOrNot($id,$this->request->data('recipeid')))
            {   
                if($this->request->getData('recipe_name') != ""){
                    /*             * *** Add New Parameters Values **** */
                    $this->loadModel('ProcessParameterValues');
                    $this->loadModel('ProcessParameters');
                    $recipe_process_type = 0;
                    $recipe_process_type = ($this->request->getData('process_types')) ? $this->request->getData('process_types') : 0;
                    $newparamsval = $this->request->getData('process_params_vals');
                    $toolid = $this->request->getData('tool_id'); // hex id
                    $recipe_count = $this->request->getData('recipe_count'); // recipe_count
                    $paramsadd = $this->request->getData('parameter');
                    //pr($paramsadd);
                    $prvals = $this->request->getData('parameter_value');
                    $measurement = $this->request->getData('measure_type');
                    $total_prms = (!empty($paramsadd)) ? count($paramsadd) : 0;
                    $newpushval = array();
                    $prms = "";

                    if (Configure::read('number_process_recipies') == 0){
                        if(!empty($toolid)){
                            if($toolid == '154' || $toolid ==  '156'){
                                if ($recipe_count % 2 == 1) {
                                   $this->Flash->error(__('# of process cannot be Odd number, if Tool Hex Id is MTF501 or MTF501a.'));
                                   return $this->redirect(['action' => 'edit',$id]);
    
    
                                }
    
                            }
                        }
                    }

                    



                    //die();
                    /* for recipe name auto generation  */
                    $rec_name = array();
                    $recpsname = '';
                    if(!empty($paramsadd) && isset($paramsadd)){
                        foreach($paramsadd as $params1){
                            $parameterdatas = $this->ProcessParameters->get($params1);
                            if($parameterdatas->include_in_recipe == 1)
                            {
                               if(!empty($prvals) && isset($prvals)){

                                    foreach($prvals as $vals1)
                                    {
                                        $first_elemt = explode(",",$vals1);
                                        if($first_elemt[0] == $params1){
                                            $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                            if($parameterdatas->parameter_name == "Thickness" && $resval1->measurement_unit == "nm"){

                                                if(!empty($resval1->common_measurement) && ($resval1->common_measurement != 0)){
                                                    $resultformeasure = $this->ProcessParameterValues->find()->where(['common_measurement' => $resval1->common_measurement,'measurement_unit'=> 'nm']);
                                                    $result = $resultformeasure->hydrate(false)->toArray(); 
                                                    if(!empty($result) && (count($result) > 0)){
                                                        foreach($result as $data){
                                                            $rec_name[$parameterdatas->parameter_name][] = $data['parameter_value']."".$data['measurement_unit'];
                                                            //$prvals1[] = $data['process_parameter_id'].",".$data['id'];
                                                        }
                                                    }
                                                } else {

                                                    $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                                    if(!empty($resval1->parameter_value))
                                                    {
                                                        if(!empty($resval1->measurement_unit))
                                                        {
                                                            $rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value."".$resval1->measurement_unit;
                                                            //echo $first_elemt[0].",".$first_elemt[1].",".$resval1->measurement_unit;
                                                            //$prvals1 = $this->getRelatedMeasurement($first_elemt[0],$resval1->parameter_value,$resval1->measurement_unit,$prvals1);
                                                            //$prvals1[] = $returndata;
                                                        }
                                                        else
                                                        {
                                                            $rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value;
                                                            //$prvals1[] = $resval1->process_parameter_id.",".$resval1->id;
                                                        }  
                                                    }
                                                }
                                            }

                                            if($parameterdatas->parameter_name != "Thickness"){
                                                if(!empty($resval1->common_measurement) && ($resval1->common_measurement != 0)){
                                                    $resultformeasure = $this->ProcessParameterValues->find()->where(['common_measurement' => $resval1->common_measurement]);
                                                    $result = $resultformeasure->hydrate(false)->toArray(); 
                                                    if(!empty($result) && (count($result) > 0)){
                                                        foreach($result as $data){
                                                            $rec_name[$parameterdatas->parameter_name][] = $data['parameter_value']."".$data['measurement_unit'];
                                                            //$prvals1[] = $data['process_parameter_id'].",".$data['id'];
                                                        }
                                                    }
                                                } else {

                                                    $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                                    if(!empty($resval1->parameter_value))
                                                    {
                                                        if(!empty($resval1->measurement_unit))
                                                        {
                                                            $rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value."".$resval1->measurement_unit;
                                                            //echo $first_elemt[0].",".$first_elemt[1].",".$resval1->measurement_unit;
                                                            //$prvals1 = $this->getRelatedMeasurement($first_elemt[0],$resval1->parameter_value,$resval1->measurement_unit,$prvals1);
                                                            //$prvals1[] = $returndata;
                                                        }
                                                        else
                                                        {
                                                            $rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value;
                                                            //$prvals1[] = $resval1->process_parameter_id.",".$resval1->id;
                                                        }  
                                                    }
                                                }
                                            }
                                        }else{
                                            if(!isset($rec_name[$parameterdatas->parameter_name])){
                                                $recipe_name_order = Configure::read('recipe_name_order_'.$recipe_process_type);
                                                if($recipe_name_order){
                                                    //$rec_name[$parameterdatas->parameter_name] = "NOT";
                                                }
                                            }
                                        }
                                    }
                               }
                               if(!empty($newparamsval) && isset($newparamsval)){
                                   foreach($newparamsval as $key => $value)
                                   {
                                       if($key == $params1 && !empty($key))
                                       {
                                           foreach($value as $ky=>$parval)
                                           {

                                               if(!empty($measurement) && !empty($measurement[$key]) && !empty($parval))
                                               {
                                                   if(!empty($measurement[$key][$ky])){
                                                   $measuretypeval =  $this->MeasurementTypeValues->get($measurement[$key][$ky]); 
                                                        //pr($measuretypeval);
                                                        if(!empty($measuretypeval->measurement_unit)){
                                                            if($parameterdatas->parameter_name == "Thickness" && $measuretypeval->measurement_unit == "nm"){
                                                                $parval = $parval."".$measuretypeval->measurement_unit;
                                                            }else if($parameterdatas->parameter_name == "Thickness" && $measuretypeval->measurement_unit != "nm"){
                                                                $parval = '';
                                                            }
                                                            if($parameterdatas->parameter_name != "Thickness"){
                                                                if($parval){
                                                                    $parval = $parval."".$measuretypeval->measurement_unit;
                                                                }else{
                                                                    $parval = "";
                                                                } 
                                                            }                                   
                                                        }
                                                   }
                                               }
                                               if(empty($parval)){
                                                    if(!isset($rec_name[$parameterdatas->parameter_name])){
                                                        $recipe_name_order = Configure::read('recipe_name_order_'.$recipe_process_type);
                                                        if($recipe_name_order){
                                                            //$parval = "NOT";
                                                        }
                                                    }                                           
                                               }else{
                                                    $rec_name[$parameterdatas->parameter_name][] = $parval;
                                               }
                                           }
                                       }
                                   }              
                               }
                            }else{
                                /*
                                if(!empty($prvals) && isset($prvals)){

                                    foreach($prvals as $vals1)
                                    {
                                        $first_elemt = explode(",",$vals1);
                                        if($first_elemt[0] == $params1){
                                            $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                            if($parameterdatas->parameter_name == "Thickness" && $resval1->measurement_unit == "nm"){

                                                if(!empty($resval1->common_measurement) && ($resval1->common_measurement != 0)){
                                                    $resultformeasure = $this->ProcessParameterValues->find()->where(['common_measurement' => $resval1->common_measurement,'measurement_unit'=> 'nm']);
                                                    $result = $resultformeasure->hydrate(false)->toArray(); 
                                                    if(!empty($result) && (count($result) > 0)){
                                                        foreach($result as $data){
                                                            //$rec_name[$parameterdatas->parameter_name][] = $data['parameter_value']."".$data['measurement_unit'];
                                                            $prvals1[] = $data['process_parameter_id'].",".$data['id'];
                                                        }
                                                    }
                                                } else {

                                                    $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                                    if(!empty($resval1->parameter_value))
                                                    {
                                                        if(!empty($resval1->measurement_unit))
                                                        {
                                                            //$rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value."".$resval1->measurement_unit;
                                                            //echo $first_elemt[0].",".$first_elemt[1].",".$resval1->measurement_unit;
                                                            $prvals1 = $this->getRelatedMeasurement($first_elemt[0],$resval1->parameter_value,$resval1->measurement_unit,$prvals1);
                                                            //$prvals1[] = $returndata;
                                                        }
                                                        else
                                                        {
                                                            //$rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value;
                                                            $prvals1[] = $resval1->process_parameter_id.",".$resval1->id;
                                                        }  
                                                    }
                                                }
                                            }

                                            if($parameterdatas->parameter_name != "Thickness"){
                                                if(!empty($resval1->common_measurement) && ($resval1->common_measurement != 0)){
                                                    $resultformeasure = $this->ProcessParameterValues->find()->where(['common_measurement' => $resval1->common_measurement]);
                                                    $result = $resultformeasure->hydrate(false)->toArray(); 
                                                    if(!empty($result) && (count($result) > 0)){
                                                        foreach($result as $data){
                                                            //$rec_name[$parameterdatas->parameter_name][] = $data['parameter_value']."".$data['measurement_unit'];
                                                            $prvals1[] = $data['process_parameter_id'].",".$data['id'];
                                                        }
                                                    }
                                                } else {

                                                    $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                                    if(!empty($resval1->parameter_value))
                                                    {
                                                        if(!empty($resval1->measurement_unit))
                                                        {
                                                            //$rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value."".$resval1->measurement_unit;
                                                            //echo $first_elemt[0].",".$first_elemt[1].",".$resval1->measurement_unit;
                                                            $prvals1 = $this->getRelatedMeasurement($first_elemt[0],$resval1->parameter_value,$resval1->measurement_unit,$prvals1);
                                                            //$prvals1[] = $returndata;
                                                        }
                                                        else
                                                        {
                                                            //$rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value;
                                                            $prvals1[] = $resval1->process_parameter_id.",".$resval1->id;
                                                        }  
                                                    }
                                                }
                                            }
                                        }else{
                                            if(!isset($rec_name[$parameterdatas->parameter_name])){
                                                $recipe_name_order = Configure::read('recipe_name_order_'.$recipe_process_type);
                                                if($recipe_name_order){
                                                    //$rec_name[$parameterdatas->parameter_name] = "NOT";
                                                }
                                            }
                                        }
                                    }
                               } */
                            }

                        }
                    }
                    
                    
                    $process_type_include_in_naming_convention = Configure::read('process_type_include_in_naming_convention');            
                    if(!empty($toolid))
                    {
                        $toolsdata1 =  $this->Tools->get($toolid);
                        $processtypeid = '';
                        if(!empty($toolsdata1->process_type_id))
                        {
                            $process_type_ids = explode(",",$toolsdata1->process_type_id);                   
                            foreach($process_type_ids as $process_type_id){
                                if($process_type_id == $recipe_process_type){
                                    $processtypeid = $process_type_id;
                                }
                            }
                            if(empty($processtypeid)){
                                $processtypeid = $process_type_ids[0];
                            }                  
                            $ptypedata =  $this->ProcessType->get($processtypeid);

                            if(!in_array($processtypeid, $process_type_include_in_naming_convention)){
                                $newRecipeArray = array();
                                if($rec_name > 0){
                                    foreach($rec_name as $key => $recName){
                                        $newRecipeArray[$key] = implode(", ",$recName);
                                        //$newRecipeArray
                                    }
                                    $recpsname = implode(", ",$newRecipeArray);
                                }

                                // if($rec_name > 0){
                                // //$filter_arr = (in_array($recipe_process_type,array(3,16))) ? array_reverse(array_filter($rec_name)) : array_filter($rec_name);
                                // $recpsname = implode(", ",$rec_name);
                                // }
                                if(!empty($ptypedata->process_type) && !empty($recpsname)){
                                    $recpsname = $recpsname."-".$ptypedata->process_type;
                                }
                                else{
                                    $recpsname = $ptypedata->process_type;
                                }
                            }else{
                                if($rec_name > 0){
                                    $rec_name = $this->recipeNameOrder($rec_name,$processtypeid,$toolsdata1->tool_name);
                                }   
                                if($rec_name){
                                    $recpsname = implode(", ",$rec_name);
                                }
                                if(empty($recpsname)){
                                    $recpsname = $ptypedata->process_type;
                                }
                            }

                        // if(!empty($recpsname))
                        // {
                        // $recpsname = $recpsname."-".$ptypedata->process_type;
                        // }
                        // else
                        // {
                        // $recpsname = $ptypedata->process_type;
                        // }
                        }
                    }else{
                        if($recipe_process_type != 0){
                            $ptypedata =  $this->ProcessType->get($recipe_process_type);
                            if(!in_array($recipe_process_type, $process_type_include_in_naming_convention)){
                                $newRecipeArray = array();
                                if($rec_name > 0){
                                    foreach($rec_name as $key => $recName){
                                        $newRecipeArray[$key] = implode(", ",$recName);
                                        //$newRecipeArray
                                    }
                                    $recpsname = implode(", ",$newRecipeArray);
                                    //$filter_arr = (in_array($recipe_process_type,array(3,16))) ? array_reverse(array_filter($rec_name)) : array_filter($rec_name);
                                    //$recpsname = implode(", ",$rec_name);
                                }
                                if(!empty($ptypedata->process_type) && !empty($recpsname)){
                                    $recpsname = $recpsname."-".$ptypedata->process_type;
                                }
                                else{
                                    $recpsname = $ptypedata->process_type;
                                }
                            }else{
                                if($rec_name > 0){
                                    $rec_name = $this->recipeNameOrder($rec_name,$recipe_process_type);
                                }   
                                if($rec_name){
                                    $recpsname = implode(", ",$rec_name);
                                }
                                if(empty($recpsname)){
                                    $recpsname = $ptypedata->process_type;
                                }
                            }

                        }
                    }                 
                    
                    
                    /* end for recipe name auto generation */
                    
                    
                    
                    if (($newparamsval) && isset($newparamsval)) {
                        for ($prms = 0; $prms < $total_prms; $prms++) {
                            $paramss = $paramsadd[$prms];
                            $measure = 0;
                            if (!empty($newparamsval[$paramss])) {
                                foreach ($newparamsval[$paramss] as $vals) {
                                    /*if (!empty($vals) && isset($vals)) {
                                        $processParameterValue = $this->ProcessParameterValues->newEntity();
                                        $processParameterValue = $this->ProcessParameterValues->patchEntity($processParameterValue, $this->request->getData());
                                        $processParameterValue->created_by = $userid;
                                        $processParameterValue->process_parameter_id = $paramsadd[$prms];
                                        $processParameterValue->parameter_value = $vals;
                                        $param_vals_save = $this->ProcessParameterValues->save($processParameterValue);
                                        $valsaveid = $param_vals_save->id;
                                        $newpushval[] = $paramsadd[$prms] . "," . $valsaveid;
                                    }*/

                                    if (!empty($vals) && isset($vals)) {
                                        if(!empty($measurement[$paramss])){
                                            $measval = $this->MeasurementTypeValues->get($measurement[$paramss][$measure]);
                                            if(in_array($measval->measurement_unit,array('Å','nm','µm')))
                                            {
                                                   $lastids = 0;
                                                    $data = $this->calculateMeasurements($vals,$measval->measurement_unit);
                                                    for($measures = 0; $measures < 3; $measures++)
                                                    {
                                                        if($data['unit'][$measures] == "nm"){
                                                            $ppval = $this->ProcessParameterValues->find()->where(['process_parameter_id' => trim($paramsadd[$prms]),'parameter_value' => trim($data['value'][$measures]), 'measurement_unit' => trim($data['unit'][$measures]), 'status' => 0])->first();
                                                            if(empty($ppval)){
                                                            $processParameterValue = $this->ProcessParameterValues->newEntity();
                                                            $processParameterValue = $this->ProcessParameterValues->patchEntity($processParameterValue, $this->request->getData());
                                                            $processParameterValue->created_by = $userid;
                                                            $processParameterValue->process_parameter_id = $paramsadd[$prms];
                                                            $processParameterValue->parameter_value = $data['value'][$measures];
                                                            $processParameterValue->measurement_unit = $data['unit'][$measures];
                                                            $processParameterValue->common_measurement = $lastids;
                                                            $processParameterValue->organization = $users['business_unit'];
                                                            $param_vals_save = $this->ProcessParameterValues->save($processParameterValue);
                                                            $valsaveid = $param_vals_save->id;
                                                            if(($valsaveid) && ($measures == 0))
                                                            {
                                                                $lastids = $valsaveid;
                                                                $this->ProcessParameterValues->updateAll(array("common_measurement"=>$lastids),array("id"=>$lastids));
                                                            }
                                                            $newpushval[] = $paramsadd[$prms] . "," . $valsaveid;
                                                            }
                                                            else
                                                            {
                                                                $ppids = ($ppval->process_parameter_id) ? $ppval->process_parameter_id : 0;
                                                                $ppvids = ($ppval->id) ? $ppval->id : 0;
                                                                $newpushval[] = $ppids . "," . $ppvids;
                                                            }
                                                        }                                                        

                                                    }
                                            }
                                            else
                                            {
                                                        $ppval = $this->ProcessParameterValues->find()->where(['process_parameter_id' => trim($paramsadd[$prms]),'parameter_value' => trim($vals), 'measurement_unit' => trim($measval->measurement_unit), 'status' => 0])->first();                         
                                                        if(empty($ppval)){ 
                                                        $processParameterValue = $this->ProcessParameterValues->newEntity();
                                                        $processParameterValue = $this->ProcessParameterValues->patchEntity($processParameterValue, $this->request->getData());
                                                        $processParameterValue->created_by = $userid;
                                                        $processParameterValue->process_parameter_id = $paramsadd[$prms];
                                                        $processParameterValue->parameter_value = $vals;
                                                         $processParameterValue->organization = $users['business_unit'];
                                                        $processParameterValue->measurement_unit = $measval->measurement_unit;
                                                        $param_vals_save = $this->ProcessParameterValues->save($processParameterValue);
                                                        $valsaveid = $param_vals_save->id;
                                                        $newpushval[] = $paramsadd[$prms] . "," . $valsaveid;
                                                        }
                                                        else
                                                        {
                                                            $ppids = ($ppval->process_parameter_id) ? $ppval->process_parameter_id : 0;
                                                            $ppvids = ($ppval->id) ? $ppval->id : 0;
                                                            $newpushval[] = $ppids . "," . $ppvids;
                                                        }
                                            }
                                            $measure++;
                                        }
                                        else
                                        {
                                                $ppval = $this->ProcessParameterValues->find()->where(['process_parameter_id' => trim($paramsadd[$prms]),'parameter_value' => trim($vals), 'status' => 0])->first();
                                                if(empty($ppval))
                                                {

                                                $processParameterValue = $this->ProcessParameterValues->newEntity();
                                                $processParameterValue = $this->ProcessParameterValues->patchEntity($processParameterValue, $this->request->getData());
                                                $processParameterValue->created_by = $userid;
                                                $processParameterValue->process_parameter_id = $paramsadd[$prms];
                                                $processParameterValue->parameter_value = $vals;
                                                 $processParameterValue->organization = $users['business_unit'];
                                                //$processParameterValue->measurement_unit = $measurement[$params][$measure];
                                                $param_vals_save = $this->ProcessParameterValues->save($processParameterValue);
                                                $valsaveid = $param_vals_save->id;
                                                $newpushval[] = $paramsadd[$prms] . "," . $valsaveid;
                                                }
                                                else
                                                {
                                                    $ppids = ($ppval->process_parameter_id) ? $ppval->process_parameter_id : 0;
                                                    $ppvids = ($ppval->id) ? $ppval->id : 0;
                                                    $newpushval[] = $ppids . "," . $ppvids;
                                                }

                                        }

                                    }




                                }
                            }
                            //echo $total_prms; die;
                        }
                    }
                    if(empty($prvals)){
                        $prvals = array();
                        $this->request->data['parameter_value'] = array();
                    }
                    if (count($newpushval) > 0 && isset($newpushval)) {

                        $this->request->data['parameter_value'] = array_merge($prvals, $newpushval);
                    }
                      $this->request->data['parameter_value'] = array_unique($this->request->data['parameter_value']); 
                    /*             * *** Add New Parameters Values **** */
                    $for_virtual_recipe = $this->request->getData();
                    
                    if(!in_array($selectedSites, $japan_id)){
                        //$this->request->data['recipe_name'] = $recipe->recipe_name; 
                        if(isset($for_virtual_recipe['virtual_recipe'])){
                            $this->request->data['recipe_name'] = $recipe->recipe_name;
                        }else{
                            if(!in_array($user_role_id,$recipe_name_change_permission)){
                                $this->request->data['recipe_name'] = $recpsname;
                            }
                        }
                        
                    }else{
                        if(trim($this->request->getData('recipe_name')) == ""){
                            //$this->request->data['recipe_name'] = $recipe->recipe_name;
                            $this->request->data['recipe_name'] = $recpsname;
                        }else{
                            if(isset($for_virtual_recipe['virtual_recipe'])){
                                $this->request->data['recipe_name'] = $recipe->recipe_name;
                            }
                        }
                    } 

                    //if(trim($this->request->getData('recipe_name')) == ""){
                    //    $this->request->data['recipe_name'] = $recipe->recipe_name;
                    //}

                    $recipe = $this->Recipes->patchEntity($recipe, $this->request->getData());

                    $errors = $recipe->errors();
                    $errorsCount =  count($errors);


                    if(!empty($errors) && $errorsCount >= 1){

                        $this->Flash->error(__('Recipe is cannot be saved '));
                        return $this->redirect(['action' => 'index', '?' => $refer_url]);

                    }

                    if(isset($for_virtual_recipe['virtual_recipe'])){
                        $recipe->virtual_recipe = 1;
                    }else{
                        $recipe->virtual_recipe = 0;
                    }
                    if(!isset($for_virtual_recipe['is_multilayer'])) {
                        $recipe->is_multilayer = null;
                        $recipe->recipe_count = null;
                    }

                    $new_toolid = $recipe->tool_id;
                    $prev_toolid = $this->request->data['prev_toolid'];
                    $recipe->modified_by = $userid;

                    $recipe_save = $this->Recipes->save($recipe);
                    
                    $process_type_data[0]['process_type_id'] = '';
                    if(isset($recipe_save->tool_id) && !empty($recipe_save->tool_id)){
                        $toolid = $recipe_save->tool_id;
                        $tool_data = $this->Tools->find()->where(['id' => $toolid]);
                        $process_type_data = $tool_data->hydrate(false)->toArray();

                    }

                    if($recipe->recipe_process_type != 0)
                    {
                        $process_type = $recipe->recipe_process_type;
                    }
                    else if (empty($process_type_data[0]['process_type_id'])) {
                        $process_type = 0;
                    } else {
                        //error multiple value here
                        $process_type = ($process_type_data[0]['process_type_id']) ? $process_type_data[0]['process_type_id'] : 0;
                    }

                    if (empty($recipe->parameter)) {
                        $recipe_params = array();
                        $recipe_params[] = $recipe->parameter;
                    } else {
                        $recipe_params = $recipe->parameter;
                    }

                    if (empty($recipe->parameter_value)) {
                        $recipe_params_value = array();
                        //$recipe_params_value[] = $recipe->parameter_value;
                    } else {
                        $recipe_params_value = $recipe->parameter_value;
                    }


                    if (count($params->toArray()) == count($recipe_params)) {
                        $result = array_diff($params->toArray(), $recipe_params);
                    } else if (count($params->toArray()) > count($recipe_params)) {
                        $result = array_diff($params->toArray(), $recipe_params);
                    } else {
                        $result = array_diff($recipe_params, $params->toArray());
                    }


             //  pr($recipe);
                      //  pr($recipe_params_value); pr($param_values->toArray());
                     //   die;

                    if (count($param_values->toArray()) == count($recipe_params_value)) {
                        $result1 = array_diff($recipe_params_value, $param_values->toArray());
                    } else if (count($param_values->toArray()) > count($recipe_params_value)) {
                        $result1 = array_diff($param_values->toArray(), $recipe_params_value);
                    } else {
                        $result1 = array_diff($recipe_params_value, $param_values->toArray());
                    }

                    /** Get Related Parameters**/

                    /** Get Related Parameters**/
                    $valsarr = array();
                    foreach($this->request->data['parameter_value'] as $data)
                    {
                        $first_elemt = explode(",",$data);
                        $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);

                        if(!empty($resval1->common_measurement) && ($resval1->common_measurement != 0))
                        {
                             $resultformeasure = $this->ProcessParameterValues->find()->where(['common_measurement' => $resval1->common_measurement]);
                             $resultdata = $resultformeasure->hydrate(false)->toArray(); 
                             if(!empty($resultdata) && (count($resultdata) > 0))
                             {
                                 foreach($resultdata as $data1)
                                 {
                                     $valsarr[] = $data1['process_parameter_id'].",".$data1['id'];
                                 }
                             }
                        }
                        else if(($resval1->common_measurement == 0 || $resval1->common_measurement = '') && (in_array($resval1->measurement_unit,array('Å','nm','µm'))))
                        {
                               $valsarr = $this->getRelatedMeasurement($first_elemt[0],$resval1->parameter_value,$resval1->measurement_unit,$valsarr);
                        }
                        else
                        {
                            $valsarr[] = $data;
                        }
                    }
                    $this->request->data['parameter_value'] = array_unique($valsarr);
               //  pr($this->request->data['parameter_value']); die;
                  //echo "fgf"; pr($result1);pr($result); die;
                    if ((count($result) != 0) || (count($result1) != 0) || ($prev_toolid != $new_toolid)) {
                        if (!empty($recipe_save->id)) {

                            $this->RecipeParameters->updateAll(array('status' => 3), array('recipe_id' => $recipe->id));
                            $this->RecipeParameterValues->updateAll(array('status' => 3), array('recipe_id' => $recipe->id));
                            $update_recipe = "";
                            $update_recipe_values = "";


                            if (!empty($this->request->data['parameter']) && count($this->request->data['parameter']) > 0 && !empty($this->request->data['parameter_value'])) {
                                $parameters = $this->request->data['parameter'];
                                $this->loadModel('RecipeParameters');
                                foreach ($parameters as $parameter) {
                                    if (!empty($parameter)) {
                                        $paramtr_vals = (isset($this->request->data['parameter_value'])) ? $this->request->data['parameter_value'] : "";
                                        if (!empty($paramtr_vals)) {
                                            $paramid_arr = array();
                                            foreach ($paramtr_vals as $vals) {
                                                $paramsid = explode(",", $vals);
                                                $paramid_arr[] = $paramsid[0];
                                            }
                                            if (in_array($parameter, $paramid_arr)) {
                                                $recp_param = $this->RecipeParameters->newEntity();
                                                $recipe_parameter = $this->RecipeParameters->patchEntity($recp_param, $this->request->getData());
                                                $recipe_parameter->recipe_id = $recipe_save->id;
                                                $recipe_parameter->process_parameter_id = $parameter;
                                                $recipe_parameter->created_by = $userid;
                                                $recipe_parameter->process_type_id = $process_type;
                                                //debug($tool_equivalent_add); die;
                                                $update_recipe = $this->RecipeParameters->save($recipe_parameter);
                                            }
                                        }
                                    }
                                }
                            }
                            if (!empty($this->request->data['parameter_value']) && count($this->request->data['parameter_value']) > 0) {
                                $parameter_value = $this->request->data['parameter_value'];
                                $this->loadModel('RecipeParameterValues');
                                foreach ($parameter_value as $parameter_val) {
                                    if (!empty($parameter_val) && !empty($recipe->parameter)) {
                                        $vals = explode(",", $parameter_val);
                                        if (in_array($vals[0], $recipe->parameter)) {
                                            $recp_param_value = $this->RecipeParameterValues->newEntity();
                                            $recipe_parameter_val = $this->RecipeParameterValues->patchEntity($recp_param_value, $this->request->getData());
                                            $recipe_parameter_val->recipe_id = $recipe_save->id;
                                            $recipe_parameter_val->process_type_id = $process_type;
                                            $recipe_parameter_val->process_parameter_id = $vals[0];
                                            $recipe_parameter_val->process_parameter_value_id = $vals[1];
                                            $recipe_parameter_val->created_by = $userid;
                                            //debug($tool_equivalent_add); die;
                                            $update_recipe_values = $this->RecipeParameterValues->save($recipe_parameter_val);

                                        }
                                    }
                                }
                            }
                            if (isset($update_recipe_values) || isset($update_recipe)) {
                                $prs = $this->RecipeParameters->deleteAll(['recipe_id' => $recipe->id, 'status' => 3]);
                                $this->RecipeParameterValues->deleteAll(['recipe_id' => $recipe->id, 'status' => 3]);
                            }
                        }
                    }
                    if ((!empty($this->request->data['recipe_dependent'])) && ($this->request->data['recipe_dependent'] != "")) {
                        $recipe_depend_data = $this->request->data['recipe_dependent'];
                    } else {
                        $recipe_depend_data = array();
                    }


                    if (count($recipe_depend_data) == count($related_recipe)) {
                        $result = array_diff($recipe_depend_data, $related_recipe);
                    } else if (count($recipe_depend_data) > count($related_recipe)) {
                        $result = array_diff($recipe_depend_data, $related_recipe);
                    } else {
                        $result = array_diff($related_recipe, $recipe_depend_data);
                    }
                    if (!empty($result)) {
                        $recipe_dependent = $this->request->data['recipe_dependent'];
                        $this->loadModel('RecipeDependentIds');
                        $this->RecipeDependentIds->deleteAll(['recipe_id' => $recipe->id, 'position' => 1]);
                        if (!empty($recipe_dependent)) {
                            foreach ($recipe_dependent as $dependent) {
                                if (!empty($dependent)) {
                                    $recp_dependent = $this->RecipeDependentIds->newEntity();
                                    $recp_dependents = $this->RecipeDependentIds->patchEntity($recp_dependent, $this->request->getData());
                                    $recp_dependents->recipe_id = $recipe_save->id;
                                    $recp_dependents->dependent_id = $dependent;
                                    $recp_dependents->position = 1;
                                    $recp_dependents->created_by = $userid;
                                    $this->RecipeDependentIds->save($recp_dependents);
                                }
                            }
                        }
                    }

                    if ((!empty($this->request->data['recipe_after_dependent'])) && ($this->request->data['recipe_after_dependent'] != "")) {
                        $recipe_after_depend_data = $this->request->data['recipe_after_dependent'];
                    } else {
                        $recipe_after_depend_data = array();
                    }


                    if (count($recipe_after_depend_data) == count($after_related_recipe)) {
                        $result1 = array_diff($recipe_after_depend_data, $after_related_recipe);
                    } else if (count($recipe_after_depend_data) > count($after_related_recipe)) {
                        $result1 = array_diff($recipe_after_depend_data, $after_related_recipe);
                    } else {
                        $result1 = array_diff($after_related_recipe, $recipe_after_depend_data);
                    }
                    if (!empty($result1)) {
                        $recipe_after_dependent = $this->request->data['recipe_after_dependent'];
                        $this->loadModel('RecipeDependentIds');
                        $this->RecipeDependentIds->deleteAll(['recipe_id' => $recipe->id, 'position' => 2]);
                        if (!empty($recipe_after_dependent)) {
                            foreach ($recipe_after_dependent as $after_dependent) {
                                if (!empty($after_dependent)) {
                                    $recp_after_dependent = $this->RecipeDependentIds->newEntity();
                                    $recp_after_dependents = $this->RecipeDependentIds->patchEntity($recp_after_dependent, $this->request->getData());
                                    $recp_after_dependents->recipe_id = $recipe_save->id;
                                    $recp_after_dependents->dependent_id = $after_dependent;
                                    $recp_after_dependents->position = 2;
                                    $recp_after_dependents->created_by = $userid;
                                    $this->RecipeDependentIds->save($recp_after_dependents);
                                }
                            }
                        }
                    }

                    $this->loadModel('Notifications');
                    $this->loadModel('Users');
                    $notifications = $this->Notifications->newEntity();
                    $notifications_add = $this->Notifications->patchEntity($notifications, $this->request->getData());
                    $notifications_add->action = 'recipe_update';
                    $notifications_add->comments = '';
                    $notifications_add->recipe_id = $recipe_save->id;
                    $notifications_add->created_by = $users['id'];
                    $enter = $this->Notifications->save($notifications_add);

                    $template = 'recipe_update';
                    //  $admin_email = $this->Users->find()->where(['user_role_id' => 1,'status' => 0])->hydrate(false)->toArray(); //ucomment for live user role query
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
                    $variables = array('recipedetails' => $recipe_save->recipeid,'recipeName' => $recipe_save->recipe_name,'register_url' =>  $register_url,'confirm_url' => $confirm_url, 'user_info' => $userinfo, 'site_url' => $site_url, 'recipeid' => $id);

                    $subject = Configure::read('email.admin_recipe_updation_title');
                    if($recipe_save->recipeid){
                        $subject = $subject.', '.$recipe_save->recipeid;
                    }else{
                        $subject = $subject.', '.$recipe_save->recipe_name;
                    }                    
                    $return = $this->Custom->sendEmail($template, $to, $variables, $subject);


                    $modelArray = array('RecipeParameters','RecipeParameterValues','RecipeDependentIds');
                    $historyData = $this->History->fetchHistoryData('Recipes',$id,'id',$modelArray);

                    if($historyData){
                        $this->History->saveHistoryDatas($id,$historyData,'RecipeHistory','recipe_id','recipe_parameters','recipe_parameter_values','recipe_dependent_ids','RecipeParameterHistory','RecipeParameterValueHistory','RecipeDependentIdHistory');
                    }


                    $this->Flash->success(__('The recipe has been saved.'));
                    if($refer_url){
                        return $this->redirect(['action' => 'index','?' => $refer_url]);
//                        if($refer_url == '/'){
//                            return $this->redirect(['action' => 'index']);
//                        }else{
//                            return $this->redirect($refer_url);
//                        }
                    }else{
                        return $this->redirect(['action' => 'index']);
                    }
                    
                    
                }else{
                    $this->Flash->error(__('Please entere recipe name.'));
                }
            /*             * ******* */
            // $this->Flash->error(__('The recipe could not be saved. Please, try again.'));
        }
            else{
                $this->Flash->error(__('Logical recipe is already exists.'));
            }
        }
        //$tools = $this->Recipes->Tools->find('list');
        $recipeDepd = $this->Recipes->find('all')->where(['Recipes.status =' => 0, 'Recipes.id !=' => $recipe->id]);

        $recipeDepds = array();
        foreach ($recipeDepd as $key => $val) {
            $recipeDepds[$val['id']] = $val['recipe_name'];
        }
        //$tool = $this->Recipes->Tools->find('all')->where(['Tools.status !=' => 2, 'Tools.business_unit_id' => $recipe->business_unit_id, 'Tools.department_id' => $recipe->department_id]);
//$tool = $this->Recipes->Tools->find('all')->where(['Tools.status !=' => 2, 'Tools.business_unit_id' => $recipe->business_unit_id]);
        if($recipe->virtual_recipe == 0){
            if(in_array($selectedSites,$japan_id)){
                //$tool = $this->Recipes->Tools->find('all', ['conditions' => ['Tools.site_id IN' => $japan_id,'Tools.status !=' => 2,'Tools.for_virtual' => 0],'order' => ['Tools.hex_id' => 'asc']]);
                $tool = $this->Recipes->Tools->find('all', ['conditions' => ['Tools.site_id IN' => $selectedSites,'Tools.status !=' => 2,'Tools.for_virtual' => 0],'order' => ['Tools.hex_id' => 'asc']]);
            }else{
                //$tool = $this->Recipes->Tools->find('all', ['conditions' => ['Tools.site_id NOT IN' => $japan_id,'Tools.status !=' => 2,'Tools.for_virtual' => 0],'order' => ['Tools.hex_id' => 'asc']]);
                $tool = $this->Recipes->Tools->find('all', ['conditions' => ['Tools.site_id IN' => $selectedSites,'Tools.status !=' => 2,'Tools.for_virtual' => 0],'order' => ['Tools.hex_id' => 'asc']]);
            }
        }else{
            $tool = $this->Recipes->Tools->find('all', ['conditions' => ['Tools.business_unit_id' => 1,'Tools.status !=' => 2,'Tools.for_virtual' => 1],'order' => ['Tools.hex_id' => 'asc']]);
        }
        
        $tools = array();
        if(in_array($selectedSites,$japan_id) || in_array($selectedSites,$imec_id)){
            $name = 'tool_name';
        }else{
            $name = 'hex_id';
        }
        foreach ($tool as $key => $val) {
            $tools[$val['id']] = $val[$name];
        }
        $this->loadModel('ProcessParameters');
        $select_params = $recipe;
        //$this->loadModel('BusinessUnits');
        $this->loadModel('Departments');
        
        
        $businessUnits = array();
        //$this->loadModel('BusinessUnits');
         $user_main_role_id = $this->request->session()->read('user_main_role_id');
        if ($user_main_role_id == 5) {
            $businessUnits = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name']);
        }
        else{
            //$businessUnits = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['id' => $users['business_unit'], 'status' => 0]);
            $businessUnits = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name']);
        }
        //$site_selected = $recipe->site_id;
        $recipe_type = "hide";
        if(!empty($recipe->tool_id)){
        $this->loadModel('Tools');
        $tooldata = $this->Tools->get($recipe->tool_id);
            if($tooldata->tool_type == 2)
            {
                $recipe_type = "show";
            }
        }
        else
        {
            $recipe_type = "hide";
        }
        $businessUnits = $businessUnits->hydrate(false)->toArray();
        $departments = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['Departments.status =' => 0, 'Departments.business_unit_id =' => $recipe->business_unit_id]);
        $parameters = $this->ajaxGetProcessParamsEdit($recipe->id, $recipe->tool_id,$recipe->recipe_process_type);
        $this->set(compact('currencySymbol','refer_url','selectedSites','japan_id','japanids','site_selected','selected_ptype','recipe_process','ptypes','recipe_type','select_params', 'recipe', 'tools', 'recipeDepds', 'businessUnits', 'departments', 'parameters', 'related_recipe', 'after_related_recipe','user_role_id','selectedSitesUser','imec_id','imec_ids'));
        $this->set('_serialize', ['recipe']);
    }
    
    public function history($id = null,$historyid = null) {
        
        if(empty($id)){
            return $this->redirect(['controller' => 'recipes', 'action' => 'index']);
        }
        
        $users = $this->request->session()->read('Auth.User');
        $userid = $this->Auth->user('id');
        $recipe = $this->Recipes->get($id, [
            'contain' => []
        ]);
        $checkrecipe = TableRegistry::get('Recipes');
        $this->loadModel('RecipeParameters');
        $this->loadModel('RecipeParameterValues');
        $this->loadModel('RecipeDependentIds');
        $this->loadModel('MeasurementTypeValues');
        $this->loadModel('Tools');
        $this->loadModel('ProcessType');
        $processParameterValue = $recipeDepds= $ptypes =  $selected_ptype = $recipe_process= $parameters = ''; 
        //$params = $this->RecipeParameters->find('list', ['keyField' => 'id', 'valueField' => 'process_parameter_id'])->where(['RecipeParameters.recipe_id' => $recipe->id]);
        
//        $ptypeid = '';
//        if(!empty($recipe->tool_id)){
//        $tools = $this->Tools->find('all', ['conditions' => ['Tools.id' => $recipe->tool_id]])->first();
//        $ptypeid = $tools->process_type_id;
//        }

        
//        if($recipe->recipe_process_type != 0)
//        {
//            $selected_ptype = $recipe->recipe_process_type;
//        }
//        else if ((strpos($ptypeid, ',') !== false) && !empty($ptypeid)) {
//                        $tptype = explode(",",$ptypeid);
//                        $selected_ptype = $tptype[0];
//        }
//        else
//        {
//           $selected_ptype = (!empty($ptypeid)) ? $ptypeid : 0;
//        }
        
//        $param_values = $this->RecipeParameterValues->find('list', [
//                    'keyField' => 'id',
//                    'valueField' => function ($value) {
//                        return $value->process_parameter_id . "," . $value->process_parameter_value_id;
//                    }
//                ])->where(['RecipeParameterValues.recipe_id' => $recipe->id]);

        $related_recipe = $this->RecipeDependentIds->find('list', ['valueField' => 'recipeName'])->contain(['RecipesInner'])->select(['recipeName'=>'RecipesInner.recipe_name'])->where(['RecipeDependentIds.recipe_id' => $id, 'RecipeDependentIds.position' => 1,'RecipesInner.status !=' => 2])->toArray();
        $after_related_recipe = $this->RecipeDependentIds->find('list', ['valueField' => 'recipeName'])->contain(['RecipesInner'])->select(['recipeName'=>'RecipesInner.recipe_name'])->where(['RecipeDependentIds.recipe_id' => $id, 'RecipeDependentIds.position' => 2,'RecipesInner.status !=' => 2])->toArray();
        //pr($after_related_recipe);
        //pr($related_recipe);
//        $ptypes = '';
//        $recipe_process = ($recipe->recipe_process_type != 0) ? $recipe->recipe_process_type : 0;
//        if(!empty($recipe->tool_id)){
//            $tools = $this->Tools->find('all', ['conditions' => ['Tools.id' => $recipe->tool_id]])->first();
//            if (!empty($tools->process_type_id)) {
//                    if (strpos($tools->process_type_id, ',') !== false) {
//                        $tptype = explode(",",$tools->process_type_id);
//                        $tptype = $tptype[0];
//                    }
//                    else
//                    {
//                       $tptype = $tools->process_type_id;
//                    }
//                    $recipe_process = ($recipe_process != 0) ? $recipe_process : $tptype;
//                    $ptypes = $this->ProcessType->find('list', ['keyField' => 'id', 'valueField' => 'process_type'])->where(['ProcessType.id IN' => explode(",",$tools->process_type_id)])->hydrate(false)->toArray();
//            }
//        }
        //pr($ptypes);
        //$tools = $this->Recipes->Tools->find('list');
//        $recipeDepd = $this->Recipes->find('all')->where(['Recipes.status =' => 0, 'Recipes.id !=' => $recipe->id]);
//
//        $recipeDepds = array();
//        foreach ($recipeDepd as $key => $val) {
//            $recipeDepds[$val['id']] = $val['recipe_name'];
//        }
        //$tool = $this->Recipes->Tools->find('all')->where(['Tools.status !=' => 2, 'Tools.business_unit_id' => $recipe->business_unit_id, 'Tools.department_id' => $recipe->department_id]);
        //$tool = $this->Recipes->Tools->find('all')->where(['Tools.status !=' => 2, 'Tools.business_unit_id' => $recipe->business_unit_id]);
        $tool = $this->Recipes->Tools->find('all', ['conditions' => ['Tools.business_unit_id' => $recipe->business_unit_id,'Tools.status !=' => 2],'order' => ['Tools.hex_id' => 'asc']]);
        $tools = array();
        foreach ($tool as $key => $val) {
            $tools[$val['id']] = $val['hex_id'];
        }
        $this->loadModel('ProcessParameters');
        $select_params = $recipe;
        $this->loadModel('BusinessUnits');
        $this->loadModel('Departments');
        
        
        $businessUnits = array();
        //$this->loadModel('BusinessUnits');
        $user_main_role_id = $this->request->session()->read('user_main_role_id');
        if ($user_main_role_id == 5) {
            $businessUnits = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['status' => 0]);
        }
        else{
            $businessUnits = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['id' => $users['business_unit'], 'status' => 0]);
        }
        $recipe_type = "hide";
        if(!empty($recipe->tool_id)){
        $this->loadModel('Tools');
        $tooldata = $this->Tools->get($recipe->tool_id);
            if($tooldata->tool_type == 2)
            {
                $recipe_type = "show";
            }
        }
        else
        {
            $recipe_type = "hide";
        }
        
        $this->loadModel('RecipeHistory');
        $recipe_history_list = $this->RecipeHistory->find()->contain([])->where(['recipe_id' => $id])->order(['id' => 'DESC'])->hydrate(false)->toArray();
        $nextHistory = $this->RecipeHistory->find()->select(['Id'=>'id','Created'=>'created','Modified'=>'modified'])->where(['id !='=>$historyid, 'id >=' => $historyid,'recipe_id' => $id])->limit(1)->order(['id' => 'ASC'])->hydrate(false)->toArray();
        
        $compare_result = array();
        if($historyid){
            if(!empty($nextHistory)){
                $historyIdNext = $nextHistory[0]['Id'];
                $current_data_compare = $this->RecipeHistory->get($historyIdNext, ['contain' => []])->toArray();
                $history_data_compare = $this->RecipeHistory->get($historyid, ['contain' => []])->toArray();
                $recipe_history = $this->RecipeHistory->get($historyid, ['contain' => []])->toArray();
                $recipe = $this->RecipeHistory->get($historyIdNext, ['contain' => []]);
                $compare_result = array_diff_assoc($history_data_compare,$current_data_compare);
                $process_param_current = $this->RecipeHistory->get($historyIdNext, ['contain' => ['RecipeParameterHistory' => function($q){ return $q->order(['RecipeParameterHistory.process_parameter_id' => 'ASC']);},'RecipeParameterHistory.RecipeParameterValueHistoryLeft.ProcessParameterValues','RecipeParameterHistory.ProcessParameters']])->toArray();
                //pr($process_param_current);
                //$data = $this->Recipes->find()->contain(['RecipeParameters.RecipeParameterValuesLeft.ProcessParameterValues','RecipeParameters.ProcessParameters'])->hydrate(false)->toArray();
                $process_param_history = $this->RecipeHistory->get($historyid, ['contain' => ['RecipeParameterHistory' => function($q){ return $q->order(['RecipeParameterHistory.process_parameter_id' => 'ASC']);},'RecipeParameterHistory.RecipeParameterValueHistoryLeft.ProcessParameterValues','RecipeParameterHistory.ProcessParameters']])->toArray();
                
                //pr($process_param_current);
                $process_param_current_array = array();
                $process_param_current_lis_array = array();
                if(!empty($process_param_current['recipe_parameter_history'])){

                    foreach($process_param_current['recipe_parameter_history'] as $k => $data){
                        if(!empty($data['process_parameter'])){
                            if(!empty($data['RecipeParameterValueHistory'])){
                                $recipeParameterValueArray = array();
                                $recipeParameterNameArray = array();
                                $recipeParameterValues = $data['RecipeParameterValueHistory'];
                                foreach($recipeParameterValues as $recipeParameterValue){
                                    //pr($recipeParameterValue);
                                    $recipeParameterValueArray[] = $recipeParameterValue['process_parameter_value']['id'];
                                    $recipeParameterNameArray[] = $recipeParameterValue['process_parameter_value']['parameter_value'].' '. $recipeParameterValue['process_parameter_value']['measurement_unit'];

                                }
                                $recipeParameterName ='';
                                
                                if(is_array($recipeParameterValueArray)){
                                $recipeParameterValues = implode(',', $recipeParameterValueArray);
                                }
                               
                                if(is_array($recipeParameterNameArray)){
                                $recipeParameterName = implode('|', $recipeParameterNameArray);
                                }
                                $process_param_current_array[$data['process_parameter']['id']] = $recipeParameterValues;
                                $process_param_current_lis_array[$k]['name'] =  $data['process_parameter']['parameter_name'];
                                $process_param_current_lis_array[$k]['param'] =  $recipeParameterName;
                            }
                        }
                    }
                }
                //pr($process_param_current_array);
                //pr($process_param_current_lis_array);
                $process_param_history_array = array();
                $process_param_history_lis_array = array();
                if(!empty($process_param_history['recipe_parameter_history'])){

                    foreach($process_param_history['recipe_parameter_history'] as $k => $data){
                        if(!empty($data['process_parameter'])){
                            if(!empty($data['RecipeParameterValueHistory'])){
                                $recipeParameterValueArray = array();
                                $recipeParameterNameArray = array();
                                $recipeParameterValues = $data['RecipeParameterValueHistory'];
                                foreach($recipeParameterValues as $recipeParameterValue){
                                    //pr($recipeParameterValue);
                                    $recipeParameterValueArray[] = $recipeParameterValue['process_parameter_value']['id'];
                                    $recipeParameterNameArray[] = $recipeParameterValue['process_parameter_value']['parameter_value'].' '. $recipeParameterValue['process_parameter_value']['measurement_unit'];

                                }
                                $recipeParameterValues = implode($recipeParameterValueArray,',');
                                $recipeParameterName = implode($recipeParameterNameArray,'|');
                                $process_param_history_array[$data['process_parameter']['id']] = $recipeParameterValues;
                                $process_param_history_lis_array[$k]['name'] =  $data['process_parameter']['parameter_name'];
                                $process_param_history_lis_array[$k]['param'] =  $recipeParameterName;
                            }
                        }
                    }
                }
                //pr($process_param_history_lis_array);
                $param_compare_result = array_diff_assoc($process_param_current_array,$process_param_history_array);
                $this->loadModel('RecipeDependentIdHistory');
                $related_recipe_history_data = $this->RecipeDependentIdHistory->find()->contain(['RecipesInner'])->where(['RecipeDependentIdHistory.recipe_id' => $historyid, 'RecipeDependentIdHistory.position' => 1])->toArray();
                $after_related_history_data = $this->RecipeDependentIdHistory->find()->contain(['RecipesInner'])->where(['RecipeDependentIdHistory.recipe_id' => $historyid, 'RecipeDependentIdHistory.position' => 2])->toArray();
                
                $related_recipe_data = $this->RecipeDependentIdHistory->find()->contain(['RecipesInner'])->where(['RecipeDependentIdHistory.recipe_id' => $historyIdNext, 'RecipeDependentIdHistory.position' => 1])->toArray();
                $after_related_recipe_data = $this->RecipeDependentIdHistory->find()->contain(['RecipesInner'])->where(['RecipeDependentIdHistory.recipe_id' => $historyIdNext, 'RecipeDependentIdHistory.position' => 2])->toArray();
                //pr($related_recipe_data);
                //pr($after_related_history_data);
                $related_recipe_history = array();
                $after_related_history = array();
                if(!empty($related_recipe_history_data)){

                    foreach($related_recipe_history_data as $related_recipe_hist){
                        $related_recipe_history[] = $related_recipe_hist['Recipes']['recipe_name'];
                    }
                }

                if(!empty($after_related_history_data)){

                    foreach($after_related_history_data as $related_recipe_hist){
                        $after_related_history[] = $related_recipe_hist['Recipes']['recipe_name'];
                    }
                }
                
                
                $related_recipe = array();
                $after_related_recipe = array();
                if(!empty($related_recipe_data)){

                    foreach($related_recipe_data as $related_recipe_hist){
                        $related_recipe[] = $related_recipe_hist['Recipes']['recipe_name'];
                    }
                }

                if(!empty($after_related_recipe_data)){

                    foreach($after_related_recipe_data as $related_recipe_hist){
                        $after_related_recipe[] = $related_recipe_hist['Recipes']['recipe_name'];
                    }
                }
                
                $related_recipe_compare = false;
                if(count($related_recipe_history) > count($related_recipe)){
                    $related_recipe_compare = true;
                }elseif(count($related_recipe_history) < count($related_recipe)){
                    $related_recipe_compare = true;
                }else{
                    foreach($related_recipe_history as $k=> $relatedrecipehistory){
                        if($related_recipe_history[$k] == $related_recipe[$k]){

                        }else{
                            $related_recipe_compare = true;
                        };
                    }
                }
                
                $after_related_recipe_compare = false;
                if(count($after_related_history) > count($after_related_recipe)){
                    $after_related_recipe_compare = true;
                }elseif(count($after_related_history) < count($after_related_recipe)){
                    $after_related_recipe_compare = true;
                }else{
                    foreach($after_related_history as $k=> $relatedrecipehistory){
                        if($after_related_history[$k] == $after_related_recipe[$k]){

                        }else{
                            $after_related_recipe_compare = true;
                        };
                    }
                }
                //pr($related_recipe_history);
            }
        }
        $this->loadModel('Users');
        $allUsers = $this->Users->find('list', ['keyField' => 'id','valueField'=> function($row) { return $row['first_name'] . ' ' . $row['last_name'];}])->hydrate(false)->toArray();
                
        
        $businessUnits = $businessUnits->hydrate(false)->toArray();
        $departments = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['Departments.status =' => 0, 'Departments.business_unit_id =' => $recipe->business_unit_id]);
        $departments = $departments->hydrate(false)->toArray();
        $allProcessTypess = $this->ProcessType->find('list', ['keyField' => 'id', 'valueField' => 'process_type']);
        $allProcessTypess = $allProcessTypess->hydrate(false)->toArray();
        //pr($allProcessTypess);
        //$parameters = $this->ajaxGetProcessParamsEdit($recipe->id, $recipe->tool_id,$recipe->recipe_process_type);
        //pr($parameters);
        $recipe_process_type = $recipe->recipe_process_type;
        $japan_id = Configure::read('japan_id'); // chahat- added japan id
        $this->set(compact('selected_ptype','process_param_history_lis_array','after_related_history','after_related_recipe_compare','related_recipe_compare','related_recipe_history','process_param_current_lis_array','compare_result','param_compare_result','allProcessTypess','recipe_history_list','allUsers','recipe_history','historyid','recipe_process','ptypes','recipe_type','select_params', 'recipe', 'tools', 'recipeDepds', 'businessUnits', 'departments', 'parameters', 'related_recipe', 'after_related_recipe','japan_id','recipe_process_type'));
        $this->set('_serialize', ['recipe']);
    }
    
    public function getRecipes(){
        ob_start();
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        
        $term = $_GET[ "term" ];
        $searchedRecipes = $this->Recipes->find()->select(['id' => 'Recipes.id','recipeid'=>'Recipes.recipeid', 'recipe_name' => 'Recipes.recipe_name','recipe_type'=>'Recipes.recipe_type','tool_id' => 'tool_id','hex_id' => 'Tools.hex_id','tool_cost' => 'Tools.cost'])->contain(['Tools'])->where(['recipeid like' => $term.'%','is_completed' => 0,'Recipes.status' => 0])->order(['id' => 'DESC'])->hydrate(false)->toArray();
        $results = [];
        $flag = '';
        $recipe_type = '';
        foreach($searchedRecipes as $k=>$searchedRecipe){
            if($searchedRecipe['recipe_type'] != ""){
                if($searchedRecipe['recipe_type'] == "2"){
                    $flag = "F/B";
                    $recipe_type = 'Feol & Beol Recipe';
                }else if($searchedRecipe['recipe_type'] ==  "0"){
                    $flag = "F";
                    $recipe_type = 'Feol Recipe';
                }else{
                    $flag = "B";
                    $recipe_type = 'Beol Recipe';
                }
            }
            $results[$k]['id'] = $searchedRecipe['id'];
            $results[$k]['label'] = $searchedRecipe['recipeid'];
            $results[$k]['value'] = $searchedRecipe['recipeid'];
            $results[$k]['recipename'] = $searchedRecipe['recipe_name'];
            $results[$k]['recipe_type'] = $recipe_type;
            $results[$k]['tool_id'] = $searchedRecipe['tool_id'];
            $results[$k]['flag'] = $flag;
            if(isset($searchedRecipe['hex_id']) && !empty($searchedRecipe['hex_id'])){
                $results[$k]['hex_id'] = $searchedRecipe['hex_id'];
            }else{
                $results[$k]['hex_id'] = '';
            }
            if(isset($searchedRecipe['tool_cost']) && !empty($searchedRecipe['tool_cost'])){
                $results[$k]['tool_cost'] = $searchedRecipe['tool_cost'];
            }else{
                $results[$k]['tool_cost'] = '00';
            }
            
        }
//        pr($results);
//        $companies = array(
//            array( "label" => "JAVA", "value" => "1" ),
//            array( "label" => "DATA IMAGE PROCESSING", "value" => "2" ),
//            array( "label" => "JAVASCRIPT", "value" => "3" ),
//            array( "label" => "DATA MANAGEMENT SYSTEM", "value" => "4" ),
//            array( "label" => "COMPUTER PROGRAMMING", "value" => "5" ),
//            array( "label" => "SOFTWARE DEVELOPMENT LIFE CYCLE", "value" => "6" ),
//            array( "label" => "LEARN COMPUTER FUNDAMENTALS", "value" => "7" ),
//            array( "label" => "IMAGE PROCESSING USING JAVA", "value" => "8" ),
//            array( "label" => "CLOUD COMPUTING", "value" => "9" ),
//            array( "label" => "DATA MINING", "value" => "10" ),
//            array( "label" => "DATA WAREHOUSE", "value" => "11" ),
//            array( "label" => "E-COMMERCE", "value" => "12" ),
//            array( "label" => "DBMS", "value" => "13" ),
//            array( "label" => "HTTP", "value" => "14" )
//
//        );
//        pr($companies);
////
//        $result = array();
//        foreach ($companies as $company) {
//            $companyLabel = $company[ "label" ];
//            if ( strpos( strtoupper($companyLabel), strtoupper($term) )!== false ) {
//                array_push( $result, $company );
//            }
//        }
//        
//        pr($result);
        ob_clean();
        echo json_encode( $results );
        
    }
    
    public function similarrecipe()
    {
        $userlogin = $this->request->session()->read('Auth.User');
        
        $userid = $userlogin['id'];
       $this->viewBuilder()->layout(false);
       $post = $this->request->getData();       
       $orderid = $post['orderid'];
       $recipeid = $post['recipeid'];
       $newrecipeid = $post['similar_recipe'];
       $controller = $post['controller'];
     
        $type = $post['pagetype'];
        $rowNum = $post['rowNum'];
        $action = $post['action'];
        if(empty($newrecipeid) && $newrecipeid == ''){
                $this->Flash->error(__('Please Select Similar Recipe.'));
                return $this->redirect(['controller' => $controller, 'action' => $action,  $recipeid, $orderid]);
        }
      
        $recipedata = $this->Recipes->get($newrecipeid, [
            'contain' => ['Tools']
        ]);
        if(isset($recipedata->tool->cost)){
           $toolcost = $recipedata->tool->cost;
        } else {
          $toolcost = 0;
        }
       $this->loadModel('OrderDetails');
       $this->loadModel('Recipes');
       $this->loadModel('OrderLotDetails');
       $this->loadModel('CostCalculatorDetails');
       if(!empty($orderid) && !empty($recipeid) && !empty($newrecipeid)){
           if($type == 'costCalc') {
            $this->CostCalculatorDetails->updateAll(array('recipe_id'=>$newrecipeid,'tool_cost' => $toolcost), array('CostCalculatorDetails.cost_calculator_id'=>$orderid,'CostCalculatorDetails.recipe_id' => $recipeid));
            $this->loadModel('CostCalculator');
            $this->CostCalculator->updateAll(array('modified_by'=> $userid), array('CostCalculator.id'=> $orderid));
            $modelArray = array('CostCalculatorLotDetails', 'CostCalculatorDetails');
            $historyData = $this->History->fetchHistoryData('CostCalculator', $orderid, 'id', $modelArray);
                if ($historyData) {
                    $this->History->saveHistoryDatas($orderid, $historyData,'CostCalculatorHistory','cost_calculator_id','cost_calculator_lot_details','cost_calculator_details',
                    '','CostCalculatorLotDetailHistory','CostCalculatorDetailHistory','','cost_calculator_lot_details_id');
            }
            
           }
           else {
            $recipeDetail = $this->Recipes->get($recipeid);
            $lotData = $this->OrderLotDetails->find()->select(['id','lot_id'])->where(['order_id'=> $orderid])->hydrate(false)->toArray();
            if(count($lotData) > 1 && $recipeDetail['status'] == 3) {
                foreach($lotData as $dd) {
                    if($dd['lot_id'] != 'Lot-1') {
                    $detail = $this->OrderDetails->find()->contain(['Recipes'])->where(['order_lot_details_id'=> $dd['id'],'order_id'=>$orderid])->hydrate(false)->toArray();
                    // echo "<pre>";
                    // print_r($detail);
                    
                    $data = $detail[$rowNum];
                    //print_r($data);
                    
                    if(isset($data['recipe']) && $data['recipe']['status'] == 3){
                        //echo "here";
                        //die();
                        $this->OrderDetails->updateAll(array('recipe_id'=>$newrecipeid,'tool_cost' => $toolcost), array('OrderDetails.order_id'=>$orderid,'OrderDetails.recipe_id' => $data['recipe_id']));
                    }
                    //echo "</pre>";
                    //die();
                    
                    }
                }
            } 
            //die();
            $this->OrderDetails->updateAll(array('recipe_id'=>$newrecipeid,'tool_cost' => $toolcost), array('OrderDetails.order_id'=>$orderid,'OrderDetails.recipe_id' => $recipeid));
            $this->loadModel('Orders');
            $this->Orders->updateAll(array('modified_by'=> $userid), array('Orders.id'=> $orderid));
            $modelArray = array('OrderLotDetails', 'WaferDetails', 'OrderDetails', 'RequiredDocuments', 'OrderNotes', 'OrderTags');
            $historyData = $this->History->fetchHistoryData('Orders',$orderid,'id',$modelArray); 
            if($historyData){
                $this->History->saveHistoryData($orderid,$historyData,'OrderHistory','order_id','order_lot_details','wafer_details','order_details','OrderLotDetailHistory','WaferDetailHistory','OrderDetailHistory','order_lot_details_id','required_documents','RequiredDocumentHistory','order_notes','OrderNoteHistory','order_id','order_tags','OrderTagHistory');
            }
        }
       }
       //die();
       //$this->redirect(['controller' => 'orders', 'action' => 'view',$orderid]);
       if($type == 'costCalc') {
        $this->redirect(['controller' => 'cost-calculator', 'action' => 'edit',$orderid]);
       }
       else {
        $this->redirect(['controller' => 'orders', 'action' => 'edit',$orderid]);
       }
      
    }
    
    public function getSimilarMeasurement($params_value = null)
    {
            $valsarr = array();
            if(!empty($params_value)){
                $this->loadModel('ProcessParameterValues');
                foreach($params_value as $data)
                {
                    $first_elemt = explode(",",$data);
                    $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);

                    if(!empty($resval1->common_measurement) && ($resval1->common_measurement != 0))
                    {
                         $resultformeasure = $this->ProcessParameterValues->find()->where(['common_measurement' => $resval1->common_measurement]);
                         $resultdata = $resultformeasure->hydrate(false)->toArray(); 
                         if(!empty($resultdata) && (count($resultdata) > 0))
                         {
                             foreach($resultdata as $data1)
                             {
                                 $valsarr[] = $data1['process_parameter_id'].",".$data1['id'];
                             }
                         }
                    }
                    else if(($resval1->common_measurement == 0 || $resval1->common_measurement = '') && (in_array($resval1->measurement_unit,array('Å','nm','µm'))))
                    {
                           $valsarr = $this->getRelatedMeasurement($first_elemt[0],$resval1->parameter_value,$resval1->measurement_unit,$valsarr);
                    }
                    else
                    {
                        $valsarr[] = $data;
                    }
                }
                return array_unique($valsarr);
            }
            return $valsarr;
    }
    public function suggestAjax($id = null,$orderid = null,$type = null) {
        $users = $this->request->session()->read('Auth.User');
        $userid = $this->Auth->user('id');
        $user_main_role_id = $this->request->session()->read('user_main_role_id');
        $user_role_id = $user_main_role_id;
        $recipe = $this->Recipes->get($id, [
            'contain' => []
        ]);
        $rowNum = ($type == "costCalc") ? 0 : $type;
        $controller = ($type == "costCalc") ? 'cost-calculator' : 'orders';
        $this->loadModel('RecipeParameters');
        $this->loadModel('RecipeParameterValues');
        $this->loadModel('RecipeDependentIds');
        $this->loadModel('MeasurementTypeValues');
        $this->loadModel('Tools');
        $this->loadModel('OrderDetails');
        $this->loadModel('CostCalculatorDetails');
        $this->loadModel('ProcessType');

        $params = $this->RecipeParameters->find('list', ['keyField' => 'id', 'valueField' => 'process_parameter_id'])->where(['RecipeParameters.recipe_id' => $recipe->id]);
        $param_values = $this->RecipeParameterValues->find('list', [
                    'keyField' => 'id',
                    'valueField' => function ($value) {
                        return $value->process_parameter_id . "," . $value->process_parameter_value_id;
                    }
                ])->where(['RecipeParameterValues.recipe_id' => $recipe->id]);
        $virtualFields = "CONCAT(RecipeDependentIds.dependent_id, '.', RecipeDependentIds.id)";
        $related_recipe = $this->RecipeDependentIds->find('list', ['keyField' => 'dependentKeys', 'valueField' => 'recipeName'])->contain(['RecipesInner'])->select(['RecipeDependentIds.id','dependentKeys'=>$virtualFields,'recipeName'=>'RecipesInner.recipe_name'])->where(['RecipeDependentIds.recipe_id' => $id, 'RecipeDependentIds.position' => 1,'RecipesInner.status !=' => 2])->toArray();
        $after_related_recipe = $this->RecipeDependentIds->find('list', ['keyField' => 'dependentKeys', 'valueField' => 'recipeName'])->contain(['RecipesInner'])->select(['RecipeDependentIds.id','dependentKeys'=>$virtualFields,'recipeName'=>'RecipesInner.recipe_name'])->where(['RecipeDependentIds.recipe_id' => $id, 'RecipeDependentIds.position' => 2,'RecipesInner.status !=' => 2])->toArray();
        $this->loadModel('BusinessUnits');
        $businessUnitId = $this->Auth->user('business_unit');
        $suggest_recipe_site_change_permission = Configure::read('suggest_recipe_site_change_permission');
        $japan_id = Configure::read('japan_id');
        $sites = $this->BusinessUnits->find()->select(['Sites.id','Sites.currency_symbol'])->contain(['Sites'])->where(['BusinessUnits.id' => $businessUnitId])->hydrate(false)->first();
        $show_field = true;
        $selectedSites = '';
        $currencySymbol = "";
        $selectedSites = $recipe['site_id'];
        $currencySymbol = $recipe['site']['currency_symbol'];
        if(!empty($sites)){
            $selectedSitesUser = $sites['site']['id'];
        }
        $japanids = implode(',',$japan_id);
//        if(!empty($sites)){
//            $selectedSites = $sites['site']['id'];
//            if($japan_id){
//                foreach($japan_id as $k => $japan){
//                    if($japan == $selectedSites){
//                        $show_field = false;
//                    }
//                }
//            }
//            if($japan_id[0] == $selectedSites){
//                $show_field = false;
//            }
//        }

        if ($this->request->is(['patch', 'post', 'put'])) {
            if(!$this->checkOnUpdateRecipeExistOrNot($id,$this->request->data('recipeid')))
            {
                $selectedSites = $this->request->getData('site_id');
                /*             * *** Add New Parameters Values **** */
                $this->loadModel('ProcessParameterValues');
                $this->loadModel('ProcessParameters');
                $this->loadModel('ProcessType');
                $recipe_process_type = ($this->request->getData('process_types')) ? $this->request->getData('process_types') : 0;
                $toolid = (int)$this->request->getData('tool_id'); // hex id
                $newparamsval = $this->request->getData('process_params_vals');
                $paramsadd = $this->request->getData('parameter');
                $prvals = $this->request->getData('parameter_value');
                $measurement = $this->request->getData('measure_type');
                
                /* for recipe name auto generation  */
                $rec_name = array();
                $recpsname = '';
                if(!empty($paramsadd) && isset($paramsadd)){
                    foreach($paramsadd as $params1){
                        $parameterdatas = $this->ProcessParameters->get($params1);
                        if($parameterdatas->include_in_recipe == 1)
                        {
                           if(!empty($prvals) && isset($prvals)){

                                foreach($prvals as $vals1)
                                {
                                    $first_elemt = explode(",",$vals1);
                                    if($first_elemt[0] == $params1){
                                        $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                        if($parameterdatas->parameter_name == "Thickness" && $resval1->measurement_unit == "nm"){

                                            if(!empty($resval1->common_measurement) && ($resval1->common_measurement != 0)){
                                                $resultformeasure = $this->ProcessParameterValues->find()->where(['common_measurement' => $resval1->common_measurement,'measurement_unit'=> 'nm']);
                                                $result = $resultformeasure->hydrate(false)->toArray(); 
                                                if(!empty($result) && (count($result) > 0)){
                                                    foreach($result as $data){
                                                        $rec_name[$parameterdatas->parameter_name][] = $data['parameter_value']."".$data['measurement_unit'];
                                                        //$prvals1[] = $data['process_parameter_id'].",".$data['id'];
                                                    }
                                                }
                                            } else {

                                                $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                                if(!empty($resval1->parameter_value))
                                                {
                                                    if(!empty($resval1->measurement_unit))
                                                    {
                                                        $rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value."".$resval1->measurement_unit;
                                                        //echo $first_elemt[0].",".$first_elemt[1].",".$resval1->measurement_unit;
                                                        //$prvals1 = $this->getRelatedMeasurement($first_elemt[0],$resval1->parameter_value,$resval1->measurement_unit,$prvals1);
                                                        //$prvals1[] = $returndata;
                                                    }
                                                    else
                                                    {
                                                        $rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value;
                                                        //$prvals1[] = $resval1->process_parameter_id.",".$resval1->id;
                                                    }  
                                                }
                                            }
                                        }

                                        if($parameterdatas->parameter_name != "Thickness"){
                                            if(!empty($resval1->common_measurement) && ($resval1->common_measurement != 0)){
                                                $resultformeasure = $this->ProcessParameterValues->find()->where(['common_measurement' => $resval1->common_measurement]);
                                                $result = $resultformeasure->hydrate(false)->toArray(); 
                                                if(!empty($result) && (count($result) > 0)){
                                                    foreach($result as $data){
                                                        $rec_name[$parameterdatas->parameter_name][] = $data['parameter_value']."".$data['measurement_unit'];
                                                        //$prvals1[] = $data['process_parameter_id'].",".$data['id'];
                                                    }
                                                }
                                            } else {

                                                $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                                if(!empty($resval1->parameter_value))
                                                {
                                                    if(!empty($resval1->measurement_unit))
                                                    {
                                                        $rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value."".$resval1->measurement_unit;
                                                        //echo $first_elemt[0].",".$first_elemt[1].",".$resval1->measurement_unit;
                                                        //$prvals1 = $this->getRelatedMeasurement($first_elemt[0],$resval1->parameter_value,$resval1->measurement_unit,$prvals1);
                                                        //$prvals1[] = $returndata;
                                                    }
                                                    else
                                                    {
                                                        $rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value;
                                                        //$prvals1[] = $resval1->process_parameter_id.",".$resval1->id;
                                                    }  
                                                }
                                            }
                                        }
                                    }else{
                                        if(!isset($rec_name[$parameterdatas->parameter_name])){
                                            $recipe_name_order = Configure::read('recipe_name_order_'.$recipe_process_type);
                                            if($recipe_name_order){
                                                //$rec_name[$parameterdatas->parameter_name] = "NOT";
                                            }
                                        }
                                    }
                                }
                           }
                           if(!empty($newparamsval) && isset($newparamsval)){
                               foreach($newparamsval as $key => $value)
                               {
                                   if($key == $params1 && !empty($key))
                                   {
                                       foreach($value as $ky=>$parval)
                                       {

                                           if(!empty($measurement) && !empty($measurement[$key]) && !empty($parval))
                                           {
                                               if(!empty($measurement[$key][$ky])){
                                               $measuretypeval =  $this->MeasurementTypeValues->get($measurement[$key][$ky]); 
                                                    //pr($measuretypeval);
                                                    if(!empty($measuretypeval->measurement_unit)){
                                                        if($parameterdatas->parameter_name == "Thickness" && $measuretypeval->measurement_unit == "nm"){
                                                            $parval = $parval."".$measuretypeval->measurement_unit;
                                                        }else if($parameterdatas->parameter_name == "Thickness" && $measuretypeval->measurement_unit != "nm"){
                                                            $parval = '';
                                                        }
                                                        if($parameterdatas->parameter_name != "Thickness"){
                                                            if($parval){
                                                                $parval = $parval."".$measuretypeval->measurement_unit;
                                                            }else{
                                                                $parval = "";
                                                            } 
                                                        }                                   
                                                    }
                                               }
                                           }
                                           if(empty($parval)){
                                                if(!isset($rec_name[$parameterdatas->parameter_name])){
                                                    $recipe_name_order = Configure::read('recipe_name_order_'.$recipe_process_type);
                                                    if($recipe_name_order){
                                                        //$parval = "NOT";
                                                    }
                                                }                                           
                                           }else{
                                                $rec_name[$parameterdatas->parameter_name][] = $parval;
                                           }
                                       }
                                   }
                               }              
                           }
                        }else{
                            /*
                            if(!empty($prvals) && isset($prvals)){

                                foreach($prvals as $vals1)
                                {
                                    $first_elemt = explode(",",$vals1);
                                    if($first_elemt[0] == $params1){
                                        $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                        if($parameterdatas->parameter_name == "Thickness" && $resval1->measurement_unit == "nm"){

                                            if(!empty($resval1->common_measurement) && ($resval1->common_measurement != 0)){
                                                $resultformeasure = $this->ProcessParameterValues->find()->where(['common_measurement' => $resval1->common_measurement,'measurement_unit'=> 'nm']);
                                                $result = $resultformeasure->hydrate(false)->toArray(); 
                                                if(!empty($result) && (count($result) > 0)){
                                                    foreach($result as $data){
                                                        //$rec_name[$parameterdatas->parameter_name][] = $data['parameter_value']."".$data['measurement_unit'];
                                                        $prvals1[] = $data['process_parameter_id'].",".$data['id'];
                                                    }
                                                }
                                            } else {

                                                $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                                if(!empty($resval1->parameter_value))
                                                {
                                                    if(!empty($resval1->measurement_unit))
                                                    {
                                                        //$rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value."".$resval1->measurement_unit;
                                                        //echo $first_elemt[0].",".$first_elemt[1].",".$resval1->measurement_unit;
                                                        $prvals1 = $this->getRelatedMeasurement($first_elemt[0],$resval1->parameter_value,$resval1->measurement_unit,$prvals1);
                                                        //$prvals1[] = $returndata;
                                                    }
                                                    else
                                                    {
                                                        //$rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value;
                                                        $prvals1[] = $resval1->process_parameter_id.",".$resval1->id;
                                                    }  
                                                }
                                            }
                                        }

                                        if($parameterdatas->parameter_name != "Thickness"){
                                            if(!empty($resval1->common_measurement) && ($resval1->common_measurement != 0)){
                                                $resultformeasure = $this->ProcessParameterValues->find()->where(['common_measurement' => $resval1->common_measurement]);
                                                $result = $resultformeasure->hydrate(false)->toArray(); 
                                                if(!empty($result) && (count($result) > 0)){
                                                    foreach($result as $data){
                                                        //$rec_name[$parameterdatas->parameter_name][] = $data['parameter_value']."".$data['measurement_unit'];
                                                        $prvals1[] = $data['process_parameter_id'].",".$data['id'];
                                                    }
                                                }
                                            } else {

                                                $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                                if(!empty($resval1->parameter_value))
                                                {
                                                    if(!empty($resval1->measurement_unit))
                                                    {
                                                        //$rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value."".$resval1->measurement_unit;
                                                        //echo $first_elemt[0].",".$first_elemt[1].",".$resval1->measurement_unit;
                                                        $prvals1 = $this->getRelatedMeasurement($first_elemt[0],$resval1->parameter_value,$resval1->measurement_unit,$prvals1);
                                                        //$prvals1[] = $returndata;
                                                    }
                                                    else
                                                    {
                                                        //$rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value;
                                                        $prvals1[] = $resval1->process_parameter_id.",".$resval1->id;
                                                    }  
                                                }
                                            }
                                        }
                                    }else{
                                        if(!isset($rec_name[$parameterdatas->parameter_name])){
                                            $recipe_name_order = Configure::read('recipe_name_order_'.$recipe_process_type);
                                            if($recipe_name_order){
                                                //$rec_name[$parameterdatas->parameter_name] = "NOT";
                                            }
                                        }
                                    }
                                }
                           } */
                        }

                    }
                }


                $process_type_include_in_naming_convention = Configure::read('process_type_include_in_naming_convention');  
               //var_dump($toolid); die;         
                if(!empty($toolid))
                {
                    $toolsdata1 =  $this->Tools->get($toolid);
                    $processtypeid = '';
                    if(!empty($toolsdata1->process_type_id))
                    {
                        $process_type_ids = explode(",",$toolsdata1->process_type_id);                   
                        foreach($process_type_ids as $process_type_id){
                            if($process_type_id == $recipe_process_type){
                                $processtypeid = $process_type_id;
                            }
                        }
                        if(empty($processtypeid)){
                            $processtypeid = $process_type_ids[0];
                        }                  
                        $ptypedata =  $this->ProcessType->get($processtypeid);

                        if(!in_array($processtypeid, $process_type_include_in_naming_convention)){
                            $newRecipeArray = array();
                            if($rec_name > 0){
                                foreach($rec_name as $key => $recName){
                                    $newRecipeArray[$key] = implode(", ",$recName);
                                    //$newRecipeArray
                                }
                                $recpsname = implode(", ",$newRecipeArray);
                            }

//                            if($rec_name > 0){
//                                //$filter_arr = (in_array($recipe_process_type,array(3,16))) ? array_reverse(array_filter($rec_name)) : array_filter($rec_name);
//                                $recpsname = implode(", ",$rec_name);
//                            }
                            if(!empty($ptypedata->process_type) && !empty($recpsname)){
                                $recpsname = $recpsname."-".$ptypedata->process_type;
                            }
                            else{
                                $recpsname = $ptypedata->process_type;
                            }
                        }else{
                            if($rec_name > 0){
                                $rec_name = $this->recipeNameOrder($rec_name,$processtypeid,$toolsdata1->tool_name);
                            }   
                            if($rec_name){
                                $recpsname = implode(", ",$rec_name);
                            }
                            if(empty($recpsname)){
                                $recpsname = $ptypedata->process_type;
                            }
                        }

//                       if(!empty($recpsname))
//                       {
//                            $recpsname = $recpsname."-".$ptypedata->process_type;
//                       }
//                       else
//                       {
//                            $recpsname = $ptypedata->process_type;
//                       }
                    }
                }else{
                    if($recipe_process_type){
                        $ptypedata =  $this->ProcessType->get($recipe_process_type);
                        if(!in_array($recipe_process_type, $process_type_include_in_naming_convention)){
                            $newRecipeArray = array();
                            if($rec_name > 0){
                                foreach($rec_name as $key => $recName){
                                    $newRecipeArray[$key] = implode(", ",$recName);
                                    //$newRecipeArray
                                }
                                $recpsname = implode(", ",$newRecipeArray);
                                //$filter_arr = (in_array($recipe_process_type,array(3,16))) ? array_reverse(array_filter($rec_name)) : array_filter($rec_name);
                                //$recpsname = implode(", ",$rec_name);
                            }
                            if(!empty($ptypedata->process_type) && !empty($recpsname)){
                                $recpsname = $recpsname."-".$ptypedata->process_type;
                            }
                            else{
                                $recpsname = $ptypedata->process_type;
                            }
                        }else{
                            if($rec_name > 0){
                                $rec_name = $this->recipeNameOrder($rec_name,$recipe_process_type);
                            }   
                            if($rec_name){
                                $recpsname = implode(", ",$rec_name);
                            }
                            if(empty($recpsname)){
                                $recpsname = $ptypedata->process_type;
                            }
                        }

                    }
                }                 


                /* end for recipe name auto generation */
                
                $total_prms = count($paramsadd);
                $newpushval = array();
                $prms = "";
                if (($newparamsval) && isset($newparamsval)) {
                    for ($prms = 0; $prms < $total_prms; $prms++) {
                        $paramss = $paramsadd[$prms];
                        $measure = 0;
                        if (!empty($newparamsval[$paramss])) {
                            foreach ($newparamsval[$paramss] as $vals) {
                                /*if (!empty($vals) && isset($vals)) {
                                    $processParameterValue = $this->ProcessParameterValues->newEntity();
                                    $processParameterValue = $this->ProcessParameterValues->patchEntity($processParameterValue, $this->request->getData());
                                    $processParameterValue->created_by = $userid;
                                    $processParameterValue->process_parameter_id = $paramsadd[$prms];
                                    $processParameterValue->parameter_value = $vals;
                                    $param_vals_save = $this->ProcessParameterValues->save($processParameterValue);
                                    $valsaveid = $param_vals_save->id;
                                    $newpushval[] = $paramsadd[$prms] . "," . $valsaveid;
                                }*/

                                if (!empty($vals) && isset($vals)) {
                                    if(!empty($measurement[$paramss])){
                                        $measval = $this->MeasurementTypeValues->get($measurement[$paramss][$measure]);
                                        if(in_array($measval->measurement_unit,array('Å','nm','µm')))
                                        {
                                                $data = $this->calculateMeasurements($vals,$measval->measurement_unit);
                                                for($measures = 0; $measures < 3; $measures++)
                                                {
                                                    if($data['unit'][$measures] == "nm"){
                                                        $ppval = $this->ProcessParameterValues->find()->where(['process_parameter_id' => trim($paramsadd[$prms]),'parameter_value' => trim($data['value'][$measures]), 'measurement_unit' => trim($data['unit'][$measures]), 'status' => 0])->first();
                                                        if(empty($ppval)){
                                                        $processParameterValue = $this->ProcessParameterValues->newEntity();
                                                        $processParameterValue = $this->ProcessParameterValues->patchEntity($processParameterValue, $this->request->getData());
                                                        $processParameterValue->created_by = $userid;
                                                        $processParameterValue->process_parameter_id = $paramsadd[$prms];
                                                        $processParameterValue->parameter_value = $data['value'][$measures];
                                                        $processParameterValue->measurement_unit = $data['unit'][$measures];
                                                         $processParameterValue->organization = $users['business_unit'];
                                                        $param_vals_save = $this->ProcessParameterValues->save($processParameterValue);
                                                        $valsaveid = $param_vals_save->id;
                                                        $newpushval[] = $paramsadd[$prms] . "," . $valsaveid;
                                                        }
                                                        else
                                                        {
                                                            $ppids = ($ppval->process_parameter_id) ? $ppval->process_parameter_id : 0;
                                                            $ppvids = ($ppval->id) ? $ppval->id : 0;
                                                            $newpushval[] = $ppids . "," . $ppvids;
                                                        }
                                                    }                                                    
                                                }
                                        }
                                        else
                                        {
                                                    $ppval = $this->ProcessParameterValues->find()->where(['process_parameter_id' => trim($paramsadd[$prms]),'parameter_value' => trim($vals), 'measurement_unit' => trim($measval->measurement_unit), 'status' => 0])->first();
                                                    if(empty($ppval)){
                                                    $processParameterValue = $this->ProcessParameterValues->newEntity();
                                                    $processParameterValue = $this->ProcessParameterValues->patchEntity($processParameterValue, $this->request->getData());
                                                    $processParameterValue->created_by = $userid;
                                                    $processParameterValue->process_parameter_id = $paramsadd[$prms];
                                                    $processParameterValue->parameter_value = $vals;
                                                     $processParameterValue->organization = $users['business_unit'];
                                                    $processParameterValue->measurement_unit = $measval->measurement_unit;
                                                    $param_vals_save = $this->ProcessParameterValues->save($processParameterValue);
                                                    $valsaveid = $param_vals_save->id;
                                                    $newpushval[] = $paramsadd[$prms] . "," . $valsaveid;
                                                    }
                                                    else
                                                    {
                                                        $ppids = ($ppval->process_parameter_id) ? $ppval->process_parameter_id : 0;
                                                        $ppvids = ($ppval->id) ? $ppval->id : 0;
                                                        $newpushval[] = $ppids . "," . $ppvids;
                                                    }
                                        }
                                        $measure++;
                                    }
                                    else
                                    {
                                            $ppval = $this->ProcessParameterValues->find()->where(['process_parameter_id' => trim($paramsadd[$prms]),'parameter_value' => trim($vals), 'status' => 0])->first();
                                            if(empty($ppval))
                                            {
                                            $processParameterValue = $this->ProcessParameterValues->newEntity();
                                            $processParameterValue = $this->ProcessParameterValues->patchEntity($processParameterValue, $this->request->getData());
                                            $processParameterValue->created_by = $userid;
                                            $processParameterValue->process_parameter_id = $paramsadd[$prms];
                                            $processParameterValue->parameter_value = $vals;
                                             $processParameterValue->organization = $users['business_unit'];
                                            //$processParameterValue->measurement_unit = $measurement[$params][$measure];
                                            $param_vals_save = $this->ProcessParameterValues->save($processParameterValue);
                                            $valsaveid = $param_vals_save->id;
                                            $newpushval[] = $paramsadd[$prms] . "," . $valsaveid;
                                            }
                                            else
                                            {
                                                $ppids = ($ppval->process_parameter_id) ? $ppval->process_parameter_id : 0;
                                                $ppvids = ($ppval->id) ? $ppval->id : 0;
                                                $newpushval[] = $ppids . "," . $ppvids;
                                            }

                                    }

                                }




                            }
                        }
                        //echo $total_prms; die;
                    }
                }
                if(empty($prvals))
                {
                    $prvals = array();
                    $this->request->data['parameter_value'] = array();
                }
                if (count($newpushval) > 0 && isset($newpushval)) {

                    $this->request->data['parameter_value'] = array_merge($prvals, $newpushval);
                }
                $this->request->data['parameter_value'] = array_unique($this->request->data['parameter_value']); 
                /*             * *** Add New Parameters Values **** */
                
                if(!in_array($selectedSites, $japan_id)){
                    $this->request->data['recipe_name'] = $recpsname;
                }else{
                    if(trim($this->request->getData('recipe_name')) == ""){
                        //$this->request->data['recipe_name'] = $recipe->recipe_name;
                        $this->request->data['recipe_name'] = $recpsname;
                    }
                }
                
                
                $recipe = $this->Recipes->patchEntity($recipe, $this->request->getData());
                $new_toolid = $recipe->tool_id;
                $prev_toolid = $this->request->data['prev_toolid'];
                $recipe->modified_by = $userid;
                $recipe->status = 0;
                if(in_array($selectedSites,$japan_id))
                {
                    $recipe->recipe_type = 0;
                }
                $recipe_save = $this->Recipes->save($recipe);

                $toolid = $recipe_save->tool_id;
                $tool_data = $this->Tools->find()->where(['id' => $toolid]);
                $process_type_data = $tool_data->hydrate(false)->toArray();
                if(!empty($recipe->recipe_process_type) && ($recipe->recipe_process_type != 0))
                {
                    $process_type = $recipe->recipe_process_type;
                }else if (empty($process_type_data[0]['process_type_id'])) {
                    $process_type = 0;
                } else {
                    $process_type = $process_type_data[0]['process_type_id'];
                }

                /**** Update Tool Cost For suggested Recipes ****/
                if (empty($process_type_data[0]['cost'])) {
                    $toolcostdata = 0;
                } else {
                    $toolcostdata = $process_type_data[0]['cost'];
                }
                if(!empty($id) && !empty($orderid))
                {
                    if($type  == "costCalc") {
                        $this->CostCalculatorDetails->updateAll(array('tool_cost' => $toolcostdata), array('recipe_id' => $id,'cost_calculator_id' => $orderid));
                        $this->loadModel('CostCalculator');
                        $this->CostCalculator->updateAll(array('modified_by'=> $userid), array('Orders.id'=> $orderid));
                        $modelArray = array('CostCalculatorLotDetails', 'CostCalculatorDetails');
                            $historyData = $this->History->fetchHistoryData('CostCalculator', $orderid, 'id', $modelArray);
                            if ($historyData) {
                                $this->History->saveHistoryDatas($orderid, $historyData,'CostCalculatorHistory','cost_calculator_id','cost_calculator_lot_details','cost_calculator_details',
                                '','CostCalculatorLotDetailHistory','CostCalculatorDetailHistory','','cost_calculator_lot_details_id');
                        }
                    }
                    else {

                        $this->loadModel('OrderLotDetails');
                        $lotData = $this->OrderLotDetails->find()->select(['id','lot_id'])->where(['order_id'=> $orderid])->hydrate(false)->toArray();
                        
                        if(count($lotData) > 1) {
                            foreach($lotData as $dd) {
                                if($dd['lot_id'] != 'Lot-1') {
                                    $detail = $this->OrderDetails->find()->contain(['Recipes'])->where(['order_lot_details_id'=> $dd['id'],'order_id'=>$orderid])->hydrate(false)->toArray();
                                    $data = $detail[$rowNum];
                                    if(isset($data['recipe']) && $data['recipe']['status'] == 3){
                                        $this->OrderDetails->updateAll(array('recipe_id'=>$id,'tool_cost' => $toolcostdata), array('OrderDetails.order_id'=>$orderid,'OrderDetails.recipe_id' => $data['recipe_id']));
                                    }
                                }
                            }
                        } // exit;
                        $this->OrderDetails->updateAll(array('tool_cost' => $toolcostdata), array('recipe_id' => $id,'order_id' => $orderid));
                        $this->loadModel('Orders');
                        $this->Orders->updateAll(array('modified_by'=> $userid), array('Orders.id'=> $orderid));
                        $modelArray = array('OrderLotDetails', 'WaferDetails', 'OrderDetails', 'RequiredDocuments', 'OrderNotes', 'OrderTags');
                        $historyData = $this->History->fetchHistoryData('Orders',$orderid,'id',$modelArray);
                        if($historyData){
                            $this->History->saveHistoryData($orderid,$historyData,'OrderHistory','order_id','order_lot_details','wafer_details','order_details','OrderLotDetailHistory','WaferDetailHistory','OrderDetailHistory','order_lot_details_id','required_documents','RequiredDocumentHistory','order_notes','OrderNoteHistory','order_id','order_tags','OrderTagHistory');
                        }
                    }
                }
                /**** Update Tool Cost For suggested Recipes ****/

                if (empty($recipe->parameter)) {
                    $recipe_params = array();
                    $recipe_params[] = $recipe->parameter;
                } else {
                    $recipe_params = $recipe->parameter;
                }

                if (empty($recipe->parameter_value)) {
                    $recipe_params_value = array();
                    //$recipe_params_value[] = $recipe->parameter_value;
                } else {
                    $recipe_params_value = $recipe->parameter_value;
                }


                if (count($params->toArray()) == count($recipe_params)) {
                    $result = array_diff($params->toArray(), $recipe_params);
                } else if (count($params->toArray()) > count($recipe_params)) {
                    $result = array_diff($params->toArray(), $recipe_params);
                } else {
                    $result = array_diff($recipe_params, $params->toArray());
                }


         //  pr($recipe);
                  //  pr($recipe_params_value); pr($param_values->toArray());
                 //   die;

                if (count($param_values->toArray()) == count($recipe_params_value)) {
                    $result1 = array_diff($recipe_params_value, $param_values->toArray());
                } else if (count($param_values->toArray()) > count($recipe_params_value)) {
                    $result1 = array_diff($param_values->toArray(), $recipe_params_value);
                } else {
                    $result1 = array_diff($recipe_params_value, $param_values->toArray());
                }
                 $this->request->data['parameter_value'] = $this->getSimilarMeasurement($this->request->data['parameter_value']);
               //pr($this->request->data['parameter_value']); die;

                if ((count($result) != 0) || (count($result1) != 0) || ($prev_toolid != $new_toolid)) {
                    if (!empty($recipe_save->id)) {

                        $this->RecipeParameters->updateAll(array('status' => 3), array('recipe_id' => $recipe->id));
                        $this->RecipeParameterValues->updateAll(array('status' => 3), array('recipe_id' => $recipe->id));
                        $update_recipe = "";
                        $update_recipe_values = "";


                        if (!empty($this->request->data['parameter']) && count($this->request->data['parameter']) > 0 && !empty($this->request->data['parameter_value'])) {
                            $parameters = $this->request->data['parameter'];
                            $this->loadModel('RecipeParameters');
                            foreach ($parameters as $parameter) {
                                if (!empty($parameter)) {
                                    $paramtr_vals = (isset($this->request->data['parameter_value'])) ? $this->request->data['parameter_value'] : "";
                                    if (!empty($paramtr_vals)) {
                                        $paramid_arr = array();
                                        foreach ($paramtr_vals as $vals) {
                                            $paramsid = explode(",", $vals);
                                            $paramid_arr[] = $paramsid[0];
                                        }
                                        if (in_array($parameter, $paramid_arr)) {
                                            $recp_param = $this->RecipeParameters->newEntity();
                                            $recipe_parameter = $this->RecipeParameters->patchEntity($recp_param, $this->request->getData());
                                            $recipe_parameter->recipe_id = $recipe_save->id;
                                            $recipe_parameter->process_parameter_id = $parameter;
                                            $recipe_parameter->created_by = $userid;
                                            $recipe_parameter->process_type_id = $process_type;
                                            //debug($tool_equivalent_add); die;
                                            $update_recipe = $this->RecipeParameters->save($recipe_parameter);
                                        }
                                    }
                                }
                            }
                        }
                        if (!empty($this->request->data['parameter_value']) && count($this->request->data['parameter_value']) > 0) {
                            $parameter_value = $this->request->data['parameter_value'];
                            $this->loadModel('RecipeParameterValues');
                            foreach ($parameter_value as $parameter_val) {
                                if (!empty($parameter_val) && !empty($recipe->parameter)) {
                                    $vals = explode(",", $parameter_val);
                                    if (in_array($vals[0], $recipe->parameter)) {
                                        $recp_param_value = $this->RecipeParameterValues->newEntity();
                                        $recipe_parameter_val = $this->RecipeParameterValues->patchEntity($recp_param_value, $this->request->getData());
                                        $recipe_parameter_val->recipe_id = $recipe_save->id;
                                        $recipe_parameter_val->process_type_id = $process_type;
                                        $recipe_parameter_val->process_parameter_id = $vals[0];
                                        $recipe_parameter_val->process_parameter_value_id = $vals[1];
                                        $recipe_parameter_val->created_by = $userid;
                                        //debug($tool_equivalent_add); die;
                                        $update_recipe_values = $this->RecipeParameterValues->save($recipe_parameter_val);

                                    }
                                }
                            }
                        }
                        if (isset($update_recipe_values) || isset($update_recipe)) {
                            $prs = $this->RecipeParameters->deleteAll(['recipe_id' => $recipe->id, 'status' => 3]);
                            $this->RecipeParameterValues->deleteAll(['recipe_id' => $recipe->id, 'status' => 3]);
                        }
                    }
                }
                if ((!empty($this->request->data['recipe_dependent'])) && ($this->request->data['recipe_dependent'] != "")) {
                    $recipe_depend_data = $this->request->data['recipe_dependent'];
                } else {
                    $recipe_depend_data = array();
                }


                if (count($recipe_depend_data) == count($related_recipe)) {
                    $result = array_diff($recipe_depend_data, $related_recipe);
                } else if (count($recipe_depend_data) > count($related_recipe)) {
                    $result = array_diff($recipe_depend_data, $related_recipe);
                } else {
                    $result = array_diff($related_recipe, $recipe_depend_data);
                }
                if (!empty($result)) {
                    $recipe_dependent = $this->request->data['recipe_dependent'];
                    $this->loadModel('RecipeDependentIds');
                    $this->RecipeDependentIds->deleteAll(['recipe_id' => $recipe->id, 'position' => 1]);
                    if (!empty($recipe_dependent)) {
                        foreach ($recipe_dependent as $dependent) {
                            if (!empty($dependent)) {
                                $recp_dependent = $this->RecipeDependentIds->newEntity();
                                $recp_dependents = $this->RecipeDependentIds->patchEntity($recp_dependent, $this->request->getData());
                                $recp_dependents->recipe_id = $recipe_save->id;
                                $recp_dependents->dependent_id = $dependent;
                                $recp_dependents->position = 1;
                                $recp_dependents->created_by = $userid;
                                $this->RecipeDependentIds->save($recp_dependents);
                            }
                        }
                    }
                }

                if ((!empty($this->request->data['recipe_after_dependent'])) && ($this->request->data['recipe_after_dependent'] != "")) {
                    $recipe_after_depend_data = $this->request->data['recipe_after_dependent'];
                } else {
                    $recipe_after_depend_data = array();
                }


                if (count($recipe_after_depend_data) == count($after_related_recipe)) {
                    $result1 = array_diff($recipe_after_depend_data, $after_related_recipe);
                } else if (count($recipe_after_depend_data) > count($after_related_recipe)) {
                    $result1 = array_diff($recipe_after_depend_data, $after_related_recipe);
                } else {
                    $result1 = array_diff($after_related_recipe, $recipe_after_depend_data);
                }
                if (!empty($result1)) {
                    $recipe_after_dependent = $this->request->data['recipe_after_dependent'];
                    $this->loadModel('RecipeDependentIds');
                    $this->RecipeDependentIds->deleteAll(['recipe_id' => $recipe->id, 'position' => 2]);
                    if (!empty($recipe_after_dependent)) {
                        foreach ($recipe_after_dependent as $after_dependent) {
                            if (!empty($after_dependent)) {
                                $recp_after_dependent = $this->RecipeDependentIds->newEntity();
                                $recp_after_dependents = $this->RecipeDependentIds->patchEntity($recp_after_dependent, $this->request->getData());
                                $recp_after_dependents->recipe_id = $recipe_save->id;
                                $recp_after_dependents->dependent_id = $after_dependent;
                                $recp_after_dependents->position = 2;
                                $recp_after_dependents->created_by = $userid;
                                $this->RecipeDependentIds->save($recp_after_dependents);
                            }
                        }
                    }
                }

                /***** Recipes Updated Suggested Status *****/
                $recipevaluesdata = $this->RecipeParameterValues->find('list', ['keyField' => 'id', 'valueField' => 'process_parameter_value_id'])->where(['recipe_id' => $id])->hydrate(false)->toArray();
                if(!empty($recipevaluesdata))
                {
                    foreach($recipevaluesdata as $key=>$value)
                    {
                        $procsval = $this->ProcessParameterValues->get($value);
                        if($procsval->status != 0){
                        $this->ProcessParameterValues->updateAll(array("status"=>0,'modified_by'=>$userid),array("id"=>$procsval->id));
                        }
                    }
                }
                /***** Recipes Updated Suggested Status *****/
                $modelArray1 = array('RecipeParameters','RecipeParameterValues','RecipeDependentIds');
                $historyData1 = $this->History->fetchHistoryData('Recipes',$id,'id',$modelArray1);
                
                if($historyData1){
                    $this->History->saveHistoryDatas($id,$historyData1,'RecipeHistory','recipe_id','recipe_parameters','recipe_parameter_values','recipe_dependent_ids','RecipeParameterHistory','RecipeParameterValueHistory','RecipeDependentIdHistory');
                }

                $this->Flash->success(__('The recipe has been saved.'));

                return  $this->redirect(['controller' =>  $controller, 'action' => 'edit', $orderid]);

                /*             * ******* */
                // $this->Flash->error(__('The recipe could not be saved. Please, try again.'));
            }else{
                $this->Flash->error(__('Logical recipe is already exists.'));
                return  $this->redirect(['controller' =>  $controller, 'action' => 'edit', $orderid]);
            }
            
        }
        
        //$tools = $this->Recipes->Tools->find('list');
        $recipeDepd = $this->Recipes->find('all')->where(['Recipes.status =' => 0, 'Recipes.id !=' => $recipe->id,'site_id' => $selectedSites]);

        $recipeDepds = array();
        foreach ($recipeDepd as $key => $val) {
            $recipeDepds[$val['id']] = $val['recipe_name'].' / '.$val['recipeid'];
        }
        
        $this->loadModel('RecipeParameters');
        $recparams = $this->RecipeParameters->find()->where(['recipe_id' => $recipe->id])->first(); 
        //pr($recparams); echo "fdfdf"; die;
        //$tool = $this->Recipes->Tools->find('all')->where(['Tools.status !=' => 2, 'Tools.business_unit_id' => $recipe->business_unit_id, 'Tools.department_id' => $recipe->department_id]);
        
        $tools = array();
        $tools = array();
        if(in_array($selectedSites,$japan_id)){
            $name = 'tool_name';
        }else{
            $name = 'hex_id';
        }
        
        if(isset($recparams->process_type_id)){
            if(in_array($selectedSites,$japan_id)){
                $tool = $this->Recipes->Tools->find('all')->where(['Tools.site_id IN' => $japan_id,'FIND_IN_SET(\''. $recparams->process_type_id .'\',Tools.process_type_id)','Tools.status !=' => 2,'for_virtual' => 0])->order(['tool_name' => "ASC"]);
            }else{
                $tool = $this->Recipes->Tools->find('all')->where(['Tools.site_id NOT IN' => $japan_id,'FIND_IN_SET(\''. $recparams->process_type_id .'\',Tools.process_type_id)','Tools.status !=' => 2,'for_virtual' => 0])->order(['hex_id' => "ASC"]);
            }     
            //$tool = $this->Recipes->Tools->find('all')->where(['FIND_IN_SET(\''. $recparams->process_type_id .'\',Tools.process_type_id)','Tools.status !=' => 2])->order(['hex_id' => "ASC"]);
            //pr($tool->hydrate(false)->toArray()); die;
            foreach ($tool as $key => $val) {
                $tools[$val['id']] = $val[$name];
            }
        }
        $this->loadModel('ProcessParameters');
        $select_params = $recipe;
        //$this->loadModel('BusinessUnits');
        $this->loadModel('Departments');
        
        
        $businessUnits = array();
        //$this->loadModel('BusinessUnits');
        $user_main_role_id = $this->request->session()->read('user_main_role_id');
        if (in_array($user_main_role_id,$suggest_recipe_site_change_permission)) {
            $businessUnits = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['status' => 0]);
        }
        else{
            $businessUnits = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['id' => $users['business_unit'], 'status' => 0]);
        }
        $recipe_type = "hide";
        if(!empty($recipe->tool_id)){
        $this->loadModel('Tools');
        $tooldata = $this->Tools->get($recipe->tool_id);
            if($tooldata->tool_type == 2)
            {
                $recipe_type = "show";
            }
        }
        else
        {
            $recipe_type = "hide";
        }

        $businessUnits = $businessUnits->hydrate(false)->toArray();
        $departments = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['Departments.status =' => 0, 'Departments.business_unit_id =' => $recipe->business_unit_id]);
        $parameters = '';
        if(!empty($recparams->process_type_id) && isset($recparams->process_type_id) && isset($recipe->id)){
            $parameters = $this->ajaxGetProcessParamsSuggest($recipe->id, $recparams->process_type_id);
        }else{
            //$parameters = $this->ajaxGetProcessParamsSuggest($recipe->id, $recipe->recipe_process_type);
        }
        $ptypes = $this->ProcessType->find('list', ['keyField' => 'id', 'valueField' => 'process_type'])->where(['ProcessType.status' => 0])->order(['process_type' => 'ASC'])->hydrate(false)->toArray();
        $recipeid = $id;
        $this->set(compact('orderid','selectedSites','japanids','japan_id','show_field','recipeid','recipe_type','select_params', 'recipe', 'tools', 'recipeDepds', 'businessUnits', 'departments', 'parameters', 'related_recipe', 'after_related_recipe','user_role_id','ptypes','type','rowNum'));
        $this->set('_serialize', ['recipe']);
    }
        
    public function suggest($id = null,$orderid = null,$type = null) {

        $users = $this->request->session()->read('Auth.User');
        $userid = $this->Auth->user('id');
        $recipe = $this->Recipes->get($id, [
            'contain' => []
        ]);
        $controller = ($type) ? 'cost-calculator' : 'orders';
        $this->loadModel('RecipeParameters');
        $this->loadModel('RecipeParameterValues');
        $this->loadModel('RecipeDependentIds');
        $this->loadModel('MeasurementTypeValues');
        $this->loadModel('Tools');
        $this->loadModel('OrderDetails');
        $this->loadModel('CostCalculatorDetails');
        $params = $this->RecipeParameters->find('list', ['keyField' => 'id', 'valueField' => 'process_parameter_id'])->where(['RecipeParameters.recipe_id' => $recipe->id]);
        $param_values = $this->RecipeParameterValues->find('list', [
                    'keyField' => 'id',
                    'valueField' => function ($value) {
                        return $value->process_parameter_id . "," . $value->process_parameter_value_id;
                    }
                ])->where(['RecipeParameterValues.recipe_id' => $recipe->id]);
        $virtualFields = "CONCAT(RecipeDependentIds.dependent_id, '.', RecipeDependentIds.id)";
        $related_recipe = $this->RecipeDependentIds->find('list', ['keyField' => 'dependentKeys', 'valueField' => 'recipeName'])->contain(['RecipesInner'])->select(['RecipeDependentIds.id','dependentKeys'=>$virtualFields,'recipeName'=>'RecipesInner.recipe_name'])->where(['RecipeDependentIds.recipe_id' => $id, 'RecipeDependentIds.position' => 1,'RecipesInner.status !=' => 2])->toArray();
        $after_related_recipe = $this->RecipeDependentIds->find('list', ['keyField' => 'dependentKeys', 'valueField' => 'recipeName'])->contain(['RecipesInner'])->select(['RecipeDependentIds.id','dependentKeys'=>$virtualFields,'recipeName'=>'RecipesInner.recipe_name'])->where(['RecipeDependentIds.recipe_id' => $id, 'RecipeDependentIds.position' => 2,'RecipesInner.status !=' => 2])->toArray();
        

        if ($this->request->is(['patch', 'post', 'put'])) {
            if(!$this->checkOnUpdateRecipeExistOrNot($id,$this->request->data('recipeid')))
            {
                
                /*             * *** Add New Parameters Values **** */
                $this->loadModel('ProcessParameterValues');
                $newparamsval = $this->request->getData('process_params_vals');
                $paramsadd = $this->request->getData('parameter');
                $prvals = $this->request->getData('parameter_value');
                $measurement = $this->request->getData('measure_type');
                $total_prms = count($paramsadd);
                $newpushval = array();
                $prms = "";
                if (($newparamsval) && isset($newparamsval)) {
                    for ($prms = 0; $prms < $total_prms; $prms++) {
                        $paramss = $paramsadd[$prms];
                        $measure = 0;
                        if (!empty($newparamsval[$paramss])) {
                            foreach ($newparamsval[$paramss] as $vals) {
                                /*if (!empty($vals) && isset($vals)) {
                                    $processParameterValue = $this->ProcessParameterValues->newEntity();
                                    $processParameterValue = $this->ProcessParameterValues->patchEntity($processParameterValue, $this->request->getData());
                                    $processParameterValue->created_by = $userid;
                                    $processParameterValue->process_parameter_id = $paramsadd[$prms];
                                    $processParameterValue->parameter_value = $vals;
                                    $param_vals_save = $this->ProcessParameterValues->save($processParameterValue);
                                    $valsaveid = $param_vals_save->id;
                                    $newpushval[] = $paramsadd[$prms] . "," . $valsaveid;
                                }*/

                                if (!empty($vals) && isset($vals)) {
                                    if(!empty($measurement[$paramss])){
                                        $measval = $this->MeasurementTypeValues->get($measurement[$paramss][$measure]);
                                        if(in_array($measval->measurement_unit,array('Å','nm','µm')))
                                        {
                                                $data = $this->calculateMeasurements($vals,$measval->measurement_unit);
                                                for($measures = 0; $measures < 3; $measures++)
                                                {
                                                    if($data['unit'][$measures] == "nm"){
                                                        $ppval = $this->ProcessParameterValues->find()->where(['process_parameter_id' => trim($paramsadd[$prms]),'parameter_value' => trim($data['value'][$measures]), 'measurement_unit' => trim($data['unit'][$measures]), 'status' => 0])->first();
                                                        if(empty($ppval)){
                                                        $processParameterValue = $this->ProcessParameterValues->newEntity();
                                                        $processParameterValue = $this->ProcessParameterValues->patchEntity($processParameterValue, $this->request->getData());
                                                        $processParameterValue->created_by = $userid;
                                                        $processParameterValue->process_parameter_id = $paramsadd[$prms];
                                                        $processParameterValue->parameter_value = $data['value'][$measures];
                                                        $processParameterValue->measurement_unit = $data['unit'][$measures];
                                                         $processParameterValue->organization = $users['business_unit'];
                                                        $param_vals_save = $this->ProcessParameterValues->save($processParameterValue);
                                                        $valsaveid = $param_vals_save->id;
                                                        $newpushval[] = $paramsadd[$prms] . "," . $valsaveid;
                                                        }
                                                        else
                                                        {
                                                            $ppids = ($ppval->process_parameter_id) ? $ppval->process_parameter_id : 0;
                                                            $ppvids = ($ppval->id) ? $ppval->id : 0;
                                                            $newpushval[] = $ppids . "," . $ppvids;
                                                        }
                                                    }
                                                    
                                                }
                                        }
                                        else
                                        {
                                                    $ppval = $this->ProcessParameterValues->find()->where(['process_parameter_id' => trim($paramsadd[$prms]),'parameter_value' => trim($vals), 'measurement_unit' => trim($measval->measurement_unit), 'status' => 0])->first();
                                                    if(empty($ppval)){
                                                    $processParameterValue = $this->ProcessParameterValues->newEntity();
                                                    $processParameterValue = $this->ProcessParameterValues->patchEntity($processParameterValue, $this->request->getData());
                                                    $processParameterValue->created_by = $userid;
                                                    $processParameterValue->process_parameter_id = $paramsadd[$prms];
                                                    $processParameterValue->parameter_value = $vals;
                                                     $processParameterValue->organization = $users['business_unit'];
                                                    $processParameterValue->measurement_unit = $measval->measurement_unit;
                                                    $param_vals_save = $this->ProcessParameterValues->save($processParameterValue);
                                                    $valsaveid = $param_vals_save->id;
                                                    $newpushval[] = $paramsadd[$prms] . "," . $valsaveid;
                                                    }
                                                    else
                                                    {
                                                        $ppids = ($ppval->process_parameter_id) ? $ppval->process_parameter_id : 0;
                                                        $ppvids = ($ppval->id) ? $ppval->id : 0;
                                                        $newpushval[] = $ppids . "," . $ppvids;
                                                    }
                                        }
                                        $measure++;
                                    }
                                    else
                                    {
                                            $ppval = $this->ProcessParameterValues->find()->where(['process_parameter_id' => trim($paramsadd[$prms]),'parameter_value' => trim($vals), 'status' => 0])->first();
                                            if(empty($ppval))
                                            {
                                            $processParameterValue = $this->ProcessParameterValues->newEntity();
                                            $processParameterValue = $this->ProcessParameterValues->patchEntity($processParameterValue, $this->request->getData());
                                            $processParameterValue->created_by = $userid;
                                            $processParameterValue->process_parameter_id = $paramsadd[$prms];
                                            $processParameterValue->parameter_value = $vals;
                                             $processParameterValue->organization = $users['business_unit'];
                                            //$processParameterValue->measurement_unit = $measurement[$params][$measure];
                                            $param_vals_save = $this->ProcessParameterValues->save($processParameterValue);
                                            $valsaveid = $param_vals_save->id;
                                            $newpushval[] = $paramsadd[$prms] . "," . $valsaveid;
                                            }
                                            else
                                            {
                                                $ppids = ($ppval->process_parameter_id) ? $ppval->process_parameter_id : 0;
                                                $ppvids = ($ppval->id) ? $ppval->id : 0;
                                                $newpushval[] = $ppids . "," . $ppvids;
                                            }

                                    }

                                }




                            }
                        }
                        //echo $total_prms; die;
                    }
                }
                if(empty($prvals))
                {
                    $prvals = array();
                    $this->request->data['parameter_value'] = array();
                }
                if (count($newpushval) > 0 && isset($newpushval)) {

                    $this->request->data['parameter_value'] = array_merge($prvals, $newpushval);
                }
                $this->request->data['parameter_value'] = array_unique($this->request->data['parameter_value']); 
                /*             * *** Add New Parameters Values **** */

                $recipe = $this->Recipes->patchEntity($recipe, $this->request->getData());
                $new_toolid = $recipe->tool_id;
                $prev_toolid = $this->request->data['prev_toolid'];
                $recipe->modified_by = $userid;
                $recipe->status = 0;
                $recipe_save = $this->Recipes->save($recipe);

                $toolid = $recipe_save->tool_id;
                $tool_data = $this->Tools->find()->where(['id' => $toolid]);
                $process_type_data = $tool_data->hydrate(false)->toArray();
                if(!empty($recipe->recipe_process_type) && ($recipe->recipe_process_type != 0))
                {
                    $process_type = $recipe->recipe_process_type;
                }else if (empty($process_type_data[0]['process_type_id'])) {
                    $process_type = 0;
                } else {
                    $process_type = $process_type_data[0]['process_type_id'];
                }

                /**** Update Tool Cost For suggested Recipes ****/
                if (empty($process_type_data[0]['cost'])) {
                    $toolcostdata = 0;
                } else {
                    $toolcostdata = $process_type_data[0]['cost'];
                }
                if(!empty($id) && !empty($orderid))
                {
                    if($type) {
                        $this->CostCalculatorDetails->updateAll(array('tool_cost' => $toolcostdata), array('recipe_id' => $id,'cost_calculator_id' => $orderid));
                        $this->loadModel('CostCalculator');
                        $this->CostCalculator->updateAll(array('modified_by'=> $userid), array('Orders.id'=> $orderid));
                        $modelArray = array('CostCalculatorLotDetails', 'CostCalculatorDetails');
                            $historyData = $this->History->fetchHistoryData('CostCalculator', $orderid, 'id', $modelArray);
                            if ($historyData) {
                                $this->History->saveHistoryDatas($orderid, $historyData,'CostCalculatorHistory','cost_calculator_id','cost_calculator_lot_details','cost_calculator_details',
                                '','CostCalculatorLotDetailHistory','CostCalculatorDetailHistory','','cost_calculator_lot_details_id');
                        }
                    }
                    else {
                        $this->OrderDetails->updateAll(array('tool_cost' => $toolcostdata), array('recipe_id' => $id,'order_id' => $orderid));
                        $this->loadModel('Orders');
                        $this->Orders->updateAll(array('modified_by'=> $userid), array('Orders.id'=> $orderid));
                        $modelArray = array('OrderLotDetails', 'WaferDetails', 'OrderDetails', 'RequiredDocuments', 'OrderNotes', 'OrderTags');
                        $historyData = $this->History->fetchHistoryData('Orders',$orderid,'id',$modelArray);
                        if($historyData){
                            $this->History->saveHistoryData($orderid,$historyData,'OrderHistory','order_id','order_lot_details','wafer_details','order_details','OrderLotDetailHistory','WaferDetailHistory','OrderDetailHistory','order_lot_details_id','required_documents','RequiredDocumentHistory','order_notes','OrderNoteHistory','order_id','order_tags','OrderTagHistory');
                        }
                    }
                    
                }
                /**** Update Tool Cost For suggested Recipes ****/

                if (empty($recipe->parameter)) {
                    $recipe_params = array();
                    $recipe_params[] = $recipe->parameter;
                } else {
                    $recipe_params = $recipe->parameter;
                }

                if (empty($recipe->parameter_value)) {
                    $recipe_params_value = array();
                    //$recipe_params_value[] = $recipe->parameter_value;
                } else {
                    $recipe_params_value = $recipe->parameter_value;
                }


                if (count($params->toArray()) == count($recipe_params)) {
                    $result = array_diff($params->toArray(), $recipe_params);
                } else if (count($params->toArray()) > count($recipe_params)) {
                    $result = array_diff($params->toArray(), $recipe_params);
                } else {
                    $result = array_diff($recipe_params, $params->toArray());
                }


         //  pr($recipe);
                  //  pr($recipe_params_value); pr($param_values->toArray());
                 //   die;

                if (count($param_values->toArray()) == count($recipe_params_value)) {
                    $result1 = array_diff($recipe_params_value, $param_values->toArray());
                } else if (count($param_values->toArray()) > count($recipe_params_value)) {
                    $result1 = array_diff($param_values->toArray(), $recipe_params_value);
                } else {
                    $result1 = array_diff($recipe_params_value, $param_values->toArray());
                }
                 $this->request->data['parameter_value'] = $this->getSimilarMeasurement($this->request->data['parameter_value']);
               //pr($this->request->data['parameter_value']); die;

                if ((count($result) != 0) || (count($result1) != 0) || ($prev_toolid != $new_toolid)) {
                    if (!empty($recipe_save->id)) {

                        $this->RecipeParameters->updateAll(array('status' => 3), array('recipe_id' => $recipe->id));
                        $this->RecipeParameterValues->updateAll(array('status' => 3), array('recipe_id' => $recipe->id));
                        $update_recipe = "";
                        $update_recipe_values = "";


                        if (!empty($this->request->data['parameter']) && count($this->request->data['parameter']) > 0 && !empty($this->request->data['parameter_value'])) {
                            $parameters = $this->request->data['parameter'];
                            $this->loadModel('RecipeParameters');
                            foreach ($parameters as $parameter) {
                                if (!empty($parameter)) {
                                    $paramtr_vals = (isset($this->request->data['parameter_value'])) ? $this->request->data['parameter_value'] : "";
                                    if (!empty($paramtr_vals)) {
                                        $paramid_arr = array();
                                        foreach ($paramtr_vals as $vals) {
                                            $paramsid = explode(",", $vals);
                                            $paramid_arr[] = $paramsid[0];
                                        }
                                        if (in_array($parameter, $paramid_arr)) {
                                            $recp_param = $this->RecipeParameters->newEntity();
                                            $recipe_parameter = $this->RecipeParameters->patchEntity($recp_param, $this->request->getData());
                                            $recipe_parameter->recipe_id = $recipe_save->id;
                                            $recipe_parameter->process_parameter_id = $parameter;
                                            $recipe_parameter->created_by = $userid;
                                            $recipe_parameter->process_type_id = $process_type;
                                            //debug($tool_equivalent_add); die;
                                            $update_recipe = $this->RecipeParameters->save($recipe_parameter);
                                        }
                                    }
                                }
                            }
                        }
                        if (!empty($this->request->data['parameter_value']) && count($this->request->data['parameter_value']) > 0) {
                            $parameter_value = $this->request->data['parameter_value'];
                            $this->loadModel('RecipeParameterValues');
                            foreach ($parameter_value as $parameter_val) {
                                if (!empty($parameter_val) && !empty($recipe->parameter)) {
                                    $vals = explode(",", $parameter_val);
                                    if (in_array($vals[0], $recipe->parameter)) {
                                        $recp_param_value = $this->RecipeParameterValues->newEntity();
                                        $recipe_parameter_val = $this->RecipeParameterValues->patchEntity($recp_param_value, $this->request->getData());
                                        $recipe_parameter_val->recipe_id = $recipe_save->id;
                                        $recipe_parameter_val->process_type_id = $process_type;
                                        $recipe_parameter_val->process_parameter_id = $vals[0];
                                        $recipe_parameter_val->process_parameter_value_id = $vals[1];
                                        $recipe_parameter_val->created_by = $userid;
                                        //debug($tool_equivalent_add); die;
                                        $update_recipe_values = $this->RecipeParameterValues->save($recipe_parameter_val);

                                    }
                                }
                            }
                        }
                        if (isset($update_recipe_values) || isset($update_recipe)) {
                            $prs = $this->RecipeParameters->deleteAll(['recipe_id' => $recipe->id, 'status' => 3]);
                            $this->RecipeParameterValues->deleteAll(['recipe_id' => $recipe->id, 'status' => 3]);
                        }
                    }
                }
                if ((!empty($this->request->data['recipe_dependent'])) && ($this->request->data['recipe_dependent'] != "")) {
                    $recipe_depend_data = $this->request->data['recipe_dependent'];
                } else {
                    $recipe_depend_data = array();
                }


                if (count($recipe_depend_data) == count($related_recipe)) {
                    $result = array_diff($recipe_depend_data, $related_recipe);
                } else if (count($recipe_depend_data) > count($related_recipe)) {
                    $result = array_diff($recipe_depend_data, $related_recipe);
                } else {
                    $result = array_diff($related_recipe, $recipe_depend_data);
                }
                if (!empty($result)) {
                    $recipe_dependent = $this->request->data['recipe_dependent'];
                    $this->loadModel('RecipeDependentIds');
                    $this->RecipeDependentIds->deleteAll(['recipe_id' => $recipe->id, 'position' => 1]);
                    if (!empty($recipe_dependent)) {
                        foreach ($recipe_dependent as $dependent) {
                            if (!empty($dependent)) {
                                $recp_dependent = $this->RecipeDependentIds->newEntity();
                                $recp_dependents = $this->RecipeDependentIds->patchEntity($recp_dependent, $this->request->getData());
                                $recp_dependents->recipe_id = $recipe_save->id;
                                $recp_dependents->dependent_id = $dependent;
                                $recp_dependents->position = 1;
                                $recp_dependents->created_by = $userid;
                                $this->RecipeDependentIds->save($recp_dependents);
                            }
                        }
                    }
                }

                if ((!empty($this->request->data['recipe_after_dependent'])) && ($this->request->data['recipe_after_dependent'] != "")) {
                    $recipe_after_depend_data = $this->request->data['recipe_after_dependent'];
                } else {
                    $recipe_after_depend_data = array();
                }


                if (count($recipe_after_depend_data) == count($after_related_recipe)) {
                    $result1 = array_diff($recipe_after_depend_data, $after_related_recipe);
                } else if (count($recipe_after_depend_data) > count($after_related_recipe)) {
                    $result1 = array_diff($recipe_after_depend_data, $after_related_recipe);
                } else {
                    $result1 = array_diff($after_related_recipe, $recipe_after_depend_data);
                }
                if (!empty($result1)) {
                    $recipe_after_dependent = $this->request->data['recipe_after_dependent'];
                    $this->loadModel('RecipeDependentIds');
                    $this->RecipeDependentIds->deleteAll(['recipe_id' => $recipe->id, 'position' => 2]);
                    if (!empty($recipe_after_dependent)) {
                        foreach ($recipe_after_dependent as $after_dependent) {
                            if (!empty($after_dependent)) {
                                $recp_after_dependent = $this->RecipeDependentIds->newEntity();
                                $recp_after_dependents = $this->RecipeDependentIds->patchEntity($recp_after_dependent, $this->request->getData());
                                $recp_after_dependents->recipe_id = $recipe_save->id;
                                $recp_after_dependents->dependent_id = $after_dependent;
                                $recp_after_dependents->position = 2;
                                $recp_after_dependents->created_by = $userid;
                                $this->RecipeDependentIds->save($recp_after_dependents);
                            }
                        }
                    }
                }

                /***** Recipes Updated Suggested Status *****/
                $recipevaluesdata = $this->RecipeParameterValues->find('list', ['keyField' => 'id', 'valueField' => 'process_parameter_value_id'])->where(['recipe_id' => $id])->hydrate(false)->toArray();
                if(!empty($recipevaluesdata))
                {
                    foreach($recipevaluesdata as $key=>$value)
                    {
                        $procsval = $this->ProcessParameterValues->get($value);
                        if($procsval->status != 0){
                        $this->ProcessParameterValues->updateAll(array("status"=>0,'modified_by'=>$userid),array("id"=>$procsval->id));
                        }
                    }
                }
                /***** Recipes Updated Suggested Status *****/
                $modelArray1 = array('RecipeParameters','RecipeParameterValues','RecipeDependentIds');
                $historyData1 = $this->History->fetchHistoryData('Recipes',$id,'id',$modelArray1);
                
                if($historyData1){
                    $this->History->saveHistoryDatas($id,$historyData1,'RecipeHistory','recipe_id','recipe_parameters','recipe_parameter_values','recipe_dependent_ids','RecipeParameterHistory','RecipeParameterValueHistory','RecipeDependentIdHistory');
                }

                $this->Flash->success(__('The recipe has been saved.'));

                return  $this->redirect(['controller' => 'orders', 'action' => 'view', $orderid]);

                /*             * ******* */
                // $this->Flash->error(__('The recipe could not be saved. Please, try again.'));
            }else{
                $this->Flash->error(__('Logical recipe is already exists.'));
            }
            
        }
        
        //$tools = $this->Recipes->Tools->find('list');
        $recipeDepd = $this->Recipes->find('all')->where(['Recipes.status =' => 0, 'Recipes.id !=' => $recipe->id]);

        $recipeDepds = array();
        foreach ($recipeDepd as $key => $val) {
            $recipeDepds[$val['id']] = $val['recipe_name'];
        }
        
        $this->loadModel('RecipeParameters');
        $recparams = $this->RecipeParameters->find()->where(['recipe_id' => $recipe->id])->first(); 
        //pr($recparams); echo "fdfdf"; die;
        //$tool = $this->Recipes->Tools->find('all')->where(['Tools.status !=' => 2, 'Tools.business_unit_id' => $recipe->business_unit_id, 'Tools.department_id' => $recipe->department_id]);
        
        $tools = array();
        if(isset($recparams->process_type_id)){
            $tool = $this->Recipes->Tools->find('all')->where(['FIND_IN_SET(\''. $recparams->process_type_id .'\',Tools.process_type_id)','Tools.status !=' => 2]);
            //pr($tool->hydrate(false)->toArray()); die;
            foreach ($tool as $key => $val) {
                $tools[$val['id']] = $val['hex_id'];
            }
        }
        $this->loadModel('ProcessParameters');
        $select_params = $recipe;
        $this->loadModel('BusinessUnits');
        $this->loadModel('Departments');
        
        
        $businessUnits = array();
        $this->loadModel('BusinessUnits');

        if ($user_main_role_id == 5) {
            $businessUnits = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['status' => 0]);
        }
        else{
            $businessUnits = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['id' => $users['business_unit'], 'status' => 0]);
        }
        $recipe_type = "hide";
        if(!empty($recipe->tool_id)){
        $this->loadModel('Tools');
        $tooldata = $this->Tools->get($recipe->tool_id);
            if($tooldata->tool_type == 2)
            {
                $recipe_type = "show";
            }
        }
        else
        {
            $recipe_type = "hide";
        }

        $businessUnits = $businessUnits->hydrate(false)->toArray();
        $departments = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['Departments.status =' => 0, 'Departments.business_unit_id =' => $recipe->business_unit_id]);
        $parameters = '';
        if(!empty($recparams->process_type_id) && isset($recparams->process_type_id) && isset($recipe->id)){
            $parameters = $this->ajaxGetProcessParamsSuggest($recipe->id, $recparams->process_type_id);
        }else{
            //$parameters = $this->ajaxGetProcessParamsSuggest($recipe->id, $recipe->recipe_process_type);
        }
        
        $recipeid = $id;
        $this->set(compact('orderid','recipeid','recipe_type','select_params', 'recipe', 'tools', 'recipeDepds', 'businessUnits', 'departments', 'parameters', 'related_recipe', 'after_related_recipe','type'));
        $this->set('_serialize', ['recipe']);
    }


    public function suggestNote($id = null,$orderid = null,$type = null) {
        $users = $this->request->session()->read('Auth.User');
        $userid = $this->Auth->user('id');
        $recipe = $this->Recipes->get($id, [
            'contain' => []
        ]);
        $controller = ($type) ? 'cost-calculator' : 'orders';
        if(isset($recipe['status']) && $recipe['status'] == 0){
            //$this->Flash->success(__('The recipe has been saved.'));
        if($type){
            return  $this->redirect(['controller' => $controller, 'action' => 'index']);
        }
        else {
            return  $this->redirect(['controller' => 'orders', 'action' => 'view', $orderid]);
        }
           
        }
        
        $this->loadModel('RecipeParameters');
        $this->loadModel('RecipeParameterValues');
        $this->loadModel('RecipeDependentIds');
        $this->loadModel('MeasurementTypeValues');
        $this->loadModel('Tools');
        $this->loadModel('OrderDetails');
        $this->loadModel('CostCalculatorDetails');
        $this->loadModel('ProcessType');        
        
        $recipe_process_type = 0;
        if ($this->request->is(['patch', 'post', 'put'])) {
            
            if(!$this->checkOnUpdateRecipeExistOrNot($id,$this->request->data('recipeid')))
            {
                
            $recipe_process_type = ($this->request->getData('process_types')) ? $this->request->getData('process_types') : 0;
            $ptypeid = '';
            // $toolsids = $this->request->getData('tool_id'); 
            // $toolsdatas =  $this->Tools->get($toolsids);
            // if(!empty($toolsdatas->process_type_id))
            // {
            //    $ptypedatas =  $this->ProcessType->get($toolsdatas->process_type_id);
            //    $ptypeid = $ptypedatas->id;
            // }
            
            /*             * *** Add New Parameters Values **** */
            
            $this->loadModel('ProcessParameterValues');
            $this->loadModel('ProcessParameters');          
            
            $toolid = $this->request->getData('tool_id'); // hex id
            $newparamsval = $this->request->getData('process_params_vals');
            $paramsadd = $this->request->getData('parameter');
            $prvals = $this->request->getData('parameter_value');
            //pr($prvals);  pr($paramsadd); 
            $prvals1 = array();
            $measurement = $this->request->getData('measure_type');
            // pr($toolid);
            // pr($newparamsval);
            // // pr($paramsadd);
         // pr($prvals); die;
            // // pr($measurement); 
            // die;
            
            
            /***/
            $rec_name = array();
            $recpsname = '';
            if(!empty($paramsadd) && isset($paramsadd)){
            foreach($paramsadd as $params1)
            {
                $parameterdatas = $this->ProcessParameters->get($params1);
                if($parameterdatas->include_in_recipe == 1)
                {
                   if(!empty($prvals) && isset($prvals)){
 
                        foreach($prvals as $vals1)
                        {
                               $first_elemt = explode(",",$vals1);
                               if($first_elemt[0] == $params1)
                               {
                                   $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                   if(!empty($resval1->common_measurement) && ($resval1->common_measurement != 0))
                                   {
                                        $resultformeasure = $this->ProcessParameterValues->find()->where(['common_measurement' => $resval1->common_measurement]);
                                        $result = $resultformeasure->hydrate(false)->toArray(); 
                                        if(!empty($result) && (count($result) > 0))
                                        {
                                            foreach($result as $data)
                                            {
                                                $rec_name[] = $data['parameter_value']."".$data['measurement_unit'];
                                                $prvals1[] = $data['process_parameter_id'].",".$data['id'];
                                            }
                                        }
                                   }
                                   else
                                   {
                                                 
                                        $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                        if(!empty($resval1->parameter_value))
                                        {
                                            if(!empty($resval1->measurement_unit))
                                            {
                                                $rec_name[] =  $resval1->parameter_value."".$resval1->measurement_unit;
                                                //echo $first_elemt[0].",".$first_elemt[1].",".$resval1->measurement_unit;
                                                $prvals1 = $this->getRelatedMeasurement($first_elemt[0],$resval1->parameter_value,$resval1->measurement_unit,$prvals1);
                                                //$prvals1[] = $returndata;
                                            }
                                            else
                                            {
                                                $rec_name[] =  $resval1->parameter_value;
                                                $prvals1[] = $resval1->process_parameter_id.",".$resval1->id;
                                            }  
                                        }
                                   }
                
                               }
                        }
                   }
                   if(!empty($newparamsval) && isset($newparamsval)){
                       foreach($newparamsval as $key => $value)
                       {
                           if($key == $params1 && !empty($key))
                           {
                               foreach($value as $ky=>$parval)
                               {
                                   
                                   if(!empty($measurement) && !empty($measurement[$key]) && !empty($parval))
                                   {
                                       if(!empty($measurement[$key][$ky])){
                                       $measuretypeval =  $this->MeasurementTypeValues->get($measurement[$key][$ky]); 
                                            if(!empty($measuretypeval->measurement_unit)){
                                                $parval = $parval."".$measuretypeval->measurement_unit;                                       
                                            }
                                       }
                                   }
                                   $rec_name[] = $parval;
                               }
                           }
                       }              
                   }
                }
                   
            }
            }
        
            if($rec_name > 0)
            {
                $filter_arr = (in_array($recipe_process_type,array(3,16))) ? array_reverse(array_filter($rec_name)) : array_filter($rec_name);
                $recpsname = implode(", ",$filter_arr);
            }
            
            if(!empty($toolid))
            {
                $toolsdata1 =  $this->Tools->get($toolid);
                $processtypeid = '';
                if(!empty($toolsdata1->process_type_id))
                {
                   $process_type_ids = explode(",",$toolsdata1->process_type_id);
                   foreach($process_type_ids as $process_type_id){
                       if($process_type_id == $recipe_process_type){
                           $processtypeid = $process_type_id;
                       }
                   }
                   if(empty($processtypeid)){
                       $processtypeid = $process_type_ids[0];
                   } 
                   $ptypedata =  $this->ProcessType->get($processtypeid);
                   if(!empty($recpsname))
                   {
                        $recpsname = $recpsname."-".$ptypedata->process_type;
                   }
                   else
                   {
                        $recpsname = $ptypedata->process_type;
                   }
                }
            }
                                
            /***/
            // pr($rec_name); pr($newparamsval);  die;
            $total_prms = count($paramsadd);
            $newpushval = array();
            $ppvalids = array();
            $prms = "";
            if (($newparamsval) && isset($newparamsval)) {
                for ($prms = 0; $prms < $total_prms; $prms++) {
                    $params = $paramsadd[$prms];
                    $measure = 0;
                    if (!empty($newparamsval[$params])) {
                        foreach ($newparamsval[$params] as $vals) {
                            // pr($newparamsval[$params]); echo $vals; echo $params;
                            if (!empty($vals) && isset($vals)) {
                                if(!empty($measurement[$params])){
                                    $measval = $this->MeasurementTypeValues->get($measurement[$params][$measure]);
                                    if(in_array($measval->measurement_unit,array('Å','nm','µm')))
                                    {
                                            $data = $this->calculateMeasurements($vals,$measval->measurement_unit);
                                            $lastids = 0;
                                            for($measures = 0; $measures < 3; $measures++)
                                            {
                                                if($data['unit'][$measures] == "nm"){
                                                    $ppval = $this->ProcessParameterValues->find()->where(['process_parameter_id' => trim($paramsadd[$prms]),'parameter_value' => trim($data['value'][$measures]), 'measurement_unit' => trim($data['unit'][$measures]), 'status' => 0])->first();
                                                    if(empty($ppval)){
                                                    $processParameterValue = $this->ProcessParameterValues->newEntity();
                                                    $processParameterValue = $this->ProcessParameterValues->patchEntity($processParameterValue, $this->request->getData());
                                                    $processParameterValue->created_by = $userid;
                                                    $processParameterValue->process_parameter_id = $paramsadd[$prms];
                                                    $processParameterValue->parameter_value = $data['value'][$measures];
                                                    $processParameterValue->measurement_unit = $data['unit'][$measures];
                                                    $processParameterValue->organization = $users['business_unit'];
                                                    if($lastids != 0){
                                                      $processParameterValue->common_measurement = $lastids;
                                                    }
                                                    $param_vals_save = $this->ProcessParameterValues->save($processParameterValue);
                                                    $valsaveid = $param_vals_save->id;
                                                    if(($valsaveid) && ($measures == 0))
                                                    {
                                                        $lastids = $valsaveid;
                                                    }
                                                    $newpushval[] = $paramsadd[$prms] . "," . $valsaveid;
                                                    }
                                                    else
                                                    {
                                                        $ppids = ($ppval->process_parameter_id) ? $ppval->process_parameter_id : 0;
                                                        $ppvids = ($ppval->id) ? $ppval->id : 0;
                                                        $newpushval[] = $ppids . "," . $ppvids;
                                                    }
                                                }
                                                
                                            }
                                            if($lastids != 0){
                                            $this->ProcessParameterValues->updateAll(array("common_measurement"=>$lastids),array("id"=>$lastids));
                                            }
                                    }
                                    else
                                    {
                                                $ppval = $this->ProcessParameterValues->find()->where(['process_parameter_id' => trim($paramsadd[$prms]),'parameter_value' => trim($vals), 'measurement_unit' => trim($measval->measurement_unit), 'status' => 0])->first();
         
                                                if(empty($ppval)){
                                                $processParameterValue = $this->ProcessParameterValues->newEntity();
                                                $processParameterValue = $this->ProcessParameterValues->patchEntity($processParameterValue, $this->request->getData());
                                                $processParameterValue->created_by = $userid;
                                                $processParameterValue->process_parameter_id = $paramsadd[$prms];
                                                $processParameterValue->parameter_value = $vals;
                                                $processParameterValue->measurement_unit = $measval->measurement_unit;
                                                $processParameterValue->organization = $users['business_unit'];
                                                $param_vals_save = $this->ProcessParameterValues->save($processParameterValue);
                                                $valsaveid = $param_vals_save->id;
                                                $newpushval[] = $paramsadd[$prms] . "," . $valsaveid;
                                                }
                                                else
                                                {
                                                    $ppids = ($ppval->process_parameter_id) ? $ppval->process_parameter_id : 0;
                                                    $ppvids = ($ppval->id) ? $ppval->id : 0;
                                                    $newpushval[] = $ppids . "," . $ppvids;
                                                }
                                    }
                                    $measure++;
                                }
                                else
                                {
                                        $ppval = $this->ProcessParameterValues->find()->where(['process_parameter_id' => trim($paramsadd[$prms]),'parameter_value' => trim($vals), 'status' => 0])->first();
                                        if(empty($ppval))
                                        {
                                            $processParameterValue = $this->ProcessParameterValues->newEntity();
                                            $processParameterValue = $this->ProcessParameterValues->patchEntity($processParameterValue, $this->request->getData());
                                            $processParameterValue->created_by = $userid;
                                            $processParameterValue->process_parameter_id = $paramsadd[$prms];
                                            $processParameterValue->parameter_value = $vals;
                                            $processParameterValue->organization = $users['business_unit'];
                                            //$processParameterValue->measurement_unit = $measurement[$params][$measure];
                                            $param_vals_save = $this->ProcessParameterValues->save($processParameterValue);
                                            $valsaveid = $param_vals_save->id;
                                            $newpushval[] = $paramsadd[$prms] . "," . $valsaveid;
                                        }
                                        else
                                        {
                                            $ppids = ($ppval->process_parameter_id) ? $ppval->process_parameter_id : 0;
                                            $ppvids = ($ppval->id) ? $ppval->id : 0;
                                            $newpushval[] = $ppids . "," . $ppvids;
                                        }
                                    
                                }
                              
                            }
                        }
                    }
                    //echo $total_prms; die;
                }
            }    
            
            if(empty($prvals))
            {
                $prvals = array();
                $this->request->data['parameter_value'] = array();
            }
            if(empty($prvals1))
            {
                $prvals1 = array();
                $this->request->data['parameter_value'] = array();
            }
           // $prvals1 = (count($prvals1) > 0) ? $prvals1 : $prvals;
  
            if (count($newpushval) > 0 && isset($newpushval)) {
                $this->request->data['parameter_value'] = array_merge($prvals1, $newpushval);
            }
            else
            {
                $this->request->data['parameter_value'] = $prvals1;
            }
            $this->request->data['parameter_value'] = array_unique($this->request->data['parameter_value']); 
             // pr($prvals1);
         //pr($this->request->data['parameter_value']);
             //die;
           // die;
            /*** Remove Duplicate name ***/
            $comparedata = $this->request->data['parameter_value'];
            
            /*
            array_walk($comparedata, function (&$v, $k) { $v = explode(",",$v); $v = $v[1]; }); 
            if(!empty($ptypeid))
            {
                $this->loadModel('RecipeParameterValues');
                $options = array(
                    'conditions' => array('RecipeParameterValues.process_type_id' => $ptypeid),
                    'group' => 'RecipeParameterValues.recipe_id'
                );

                $data = $this->RecipeParameterValues->find('all', $options)->select(['gc'=>'GROUP_CONCAT(RecipeParameterValues.process_parameter_value_id SEPARATOR ",")'])->toArray();
                if(!empty($data)){
                    foreach($data as $gendata)
                    {
                        $gcdata = explode(",",$gendata->gc);
                        if(count($gcdata) == count($comparedata))
                        {
                            $result=array_diff($gcdata,$comparedata);
                            if(empty($result))
                            {
                                 $this->Flash->error(__('Recipe with same parameters values is already exist.'));
                                 return $this->redirect(['action' => 'index']);
                            }
                        }
                    }
                }
            }
            */
            /*** Remove Duplicate name ***/
            
            /***** Add New Parameters Values *****/
            $recipe = $this->Recipes->patchEntity($recipe, $this->request->getData());
            //$recipe->created_by = $userid;
            $recipe->modified_by = $userid;
            $recipe->recipe_name = $recpsname;
            $recipe->status = 0;
            $recipe->recipe_process_type = $recipe_process_type;
            //pr($recipe); die;
            $recipe_save = $this->Recipes->save($recipe);
            
            if($recipe_save){
                $toolid = $recipe_save->tool_id;
                $tool_data = $this->Tools->find()->where(['id' => $toolid]);
                $process_type_data = $tool_data->hydrate(false)->toArray();
                if($recipe_process_type != 0 && !empty($recipe_process_type)){
                    $process_type = $recipe_process_type;
                }
                else if(empty($process_type_data[0]['process_type_id'])) {
                    $process_type = 0;
                } else {
                    $process_type = $process_type_data[0]['process_type_id'];
                }
            }
            else
            {
                $recipeerr= $recipe->getErrors();
            }

            /**** Update Tool Cost For suggested Recipes ****/
            if (empty($process_type_data[0]['cost'])) {
                $toolcostdata = 0;
            } else {
                $toolcostdata = $process_type_data[0]['cost'];
            }
            if(!empty($id) && !empty($orderid)) { 
                if($type) {
                    $this->CostCalculatorDetails->updateAll(array('tool_cost' => $toolcostdata), array('recipe_id' => $id,'cost_calculator_id' => $orderid));
                    $this->loadModel('CostCalculator');
                    $this->CostCalculator->updateAll(array('modified_by'=> $userid), array('Orders.id'=> $orderid));
                    $modelArray = array('CostCalculatorLotDetails', 'CostCalculatorDetails');
                        $historyData = $this->History->fetchHistoryData('CostCalculator', $orderid, 'id', $modelArray);
                        if ($historyData) {
                            $this->History->saveHistoryDatas($orderid, $historyData,'CostCalculatorHistory','cost_calculator_id','cost_calculator_lot_details','cost_calculator_details',
                            '','CostCalculatorLotDetailHistory','CostCalculatorDetailHistory','','cost_calculator_lot_details_id');
                    }
                }
                else {
                    $this->OrderDetails->updateAll(array('tool_cost' => $toolcostdata), array('recipe_id' => $id,'order_id' => $orderid));
                    $this->loadModel('Orders');
                    $this->Orders->updateAll(array('modified_by'=> $userid), array('Orders.id'=> $orderid));
                    $modelArray = array('OrderLotDetails', 'WaferDetails', 'OrderDetails', 'RequiredDocuments', 'OrderNotes', 'OrderTags');
                    $historyData = $this->History->fetchHistoryData('Orders',$orderid,'id',$modelArray);
                    if($historyData){
                        $this->History->saveHistoryData($orderid,$historyData,'OrderHistory','order_id','order_lot_details','wafer_details','order_details','OrderLotDetailHistory','WaferDetailHistory','OrderDetailHistory','order_lot_details_id','required_documents','RequiredDocumentHistory','order_notes','OrderNoteHistory','order_id','order_tags','OrderTagHistory');
                    }
                }
            }
            /**** Update Tool Cost For suggested Recipes ****/

            if (!empty($recipe_save->id)) {


                if (!empty($this->request->data['recipe_before_dependent']) && count($this->request->data['recipe_before_dependent']) > 0) {
                    $recipe_before_dependent = $this->request->data['recipe_before_dependent'];
                    $this->loadModel('RecipeDependentIds');
                    foreach ($recipe_before_dependent as $dependent) {
                        if (!empty($dependent)) {
                            $recp_dependent = $this->RecipeDependentIds->newEntity();
                            $recp_dependents = $this->RecipeDependentIds->patchEntity($recp_dependent, $this->request->getData());
                            $recp_dependents->recipe_id = $recipe_save->id;
                            $recp_dependents->dependent_id = $dependent;
                            $recp_dependents->position = 1;
                            $recp_dependents->created_by = $userid;
                            $this->RecipeDependentIds->save($recp_dependents);
                        }
                    }
                }
                if (!empty($this->request->data['recipe_after_dependent']) && count($this->request->data['recipe_after_dependent']) > 0) {
                    $recipe_after_dependent = $this->request->data['recipe_after_dependent'];
                    $this->loadModel('RecipeDependentIds');
                    foreach ($recipe_after_dependent as $after_dependent) {
                        if (!empty($after_dependent)) {
                            $recp_after_dependent = $this->RecipeDependentIds->newEntity();
                            $recp_after_dependents = $this->RecipeDependentIds->patchEntity($recp_after_dependent, $this->request->getData());
                            $recp_after_dependents->recipe_id = $recipe_save->id;
                            $recp_after_dependents->dependent_id = $after_dependent;
                            $recp_after_dependents->position = 2;
                            $recp_after_dependents->created_by = $userid;
                            $this->RecipeDependentIds->save($recp_after_dependents);
                        }
                    }
                }
                if (!empty($this->request->data['parameter']) && count($this->request->data['parameter']) > 0 && !empty($this->request->data['parameter_value'])) {
                    $parameters = $this->request->data['parameter'];
                    $this->loadModel('RecipeParameters');
                    foreach ($parameters as $parameter) {
                        if (!empty($parameter)) {
                            $paramtr_vals = $this->request->data['parameter_value'];
                            if (!empty($paramtr_vals)) {
                                $paramid_arr = array();
                                foreach ($paramtr_vals as $vals) {
                                    $paramsid = explode(",", $vals);
                                    $paramid_arr[] = $paramsid[0];
                                }
                                if (in_array($parameter, $paramid_arr)) {
                                    $recp_param = $this->RecipeParameters->newEntity();
                                    $recipe_parameter = $this->RecipeParameters->patchEntity($recp_param, $this->request->getData());
                                    $recipe_parameter->recipe_id = $recipe_save->id;
                                    $recipe_parameter->process_parameter_id = $parameter;
                                    $recipe_parameter->created_by = $userid;
                                    $recipe_parameter->process_type_id = $process_type;
                                    //debug($tool_equivalent_add); die;
                                    $this->RecipeParameters->save($recipe_parameter);
                                }
                            }
                        }
                    }
                }

                if (!empty($this->request->data['parameter_value']) && count($this->request->data['parameter_value']) > 0) {
                    $parameter_value = $this->request->data['parameter_value'];
                    $this->loadModel('RecipeParameterValues');
                    foreach ($parameter_value as $parameter_val) {
                        if (!empty($parameter_val) && !empty($recipe->parameter)) {
                            $vals = explode(",", $parameter_val);
                            if (in_array($vals[0], $recipe->parameter)) {
                                $recp_param_value = $this->RecipeParameterValues->newEntity();
                                $recipe_parameter_val = $this->RecipeParameterValues->patchEntity($recp_param_value, $this->request->getData());
                                $recipe_parameter_val->recipe_id = $recipe_save->id;
                                $recipe_parameter_val->process_type_id = $process_type;
                                $recipe_parameter_val->process_parameter_id = $vals[0];
                                $recipe_parameter_val->process_parameter_value_id = $vals[1];

                                $recipe_parameter_val->created_by = $userid;
                                //debug($tool_equivalent_add); die;
                                $this->RecipeParameterValues->save($recipe_parameter_val);
                            }
                        }
                    }
                }
                $modelArray1 = array('RecipeParameters','RecipeParameterValues','RecipeDependentIds');
                $historyData1 = $this->History->fetchHistoryData('Recipes',$id,'id',$modelArray1);
                
                if($historyData1){
                    $this->History->saveHistoryDatas($id,$historyData1,'RecipeHistory','recipe_id','recipe_parameters','recipe_parameter_values','recipe_dependent_ids','RecipeParameterHistory','RecipeParameterValueHistory','RecipeDependentIdHistory');
                }
                $this->Flash->success(__('The recipe has been saved.'));
                return  $this->redirect(['controller' => $controller, 'action' => 'view', $orderid]);
            }
            if(isset($recipeerr['recipe_name']['_isUnique']))
            {
                $this->Flash->error(__($recipeerr['recipe_name']['_isUnique']));
            }
            else
            {
                $this->Flash->error(__('The recipe could not be saved. Please, try again.'));
                
            }
            }else{
                $this->Flash->error(__('Logical recipe is already exists.'));
            }

            
            //$this->Flash->error(__('The recipe could not be saved. Please, try again.'));

            /***** Recipes Updated Suggested Status *****/



            //$this->Flash->success(__('The recipe has been saved.'));

            //return  $this->redirect(['controller' => 'orders', 'action' => 'view', $orderid]);

            /*             * ******* */
            // $this->Flash->error(__('The recipe could not be saved. Please, try again.'));
        }
        
        $tools = $this->Recipes->Tools->find('list');
        $recipeDepd = $this->Recipes->find('all')->where(['Recipes.status =' => 0, 'Recipes.id !=' => $recipe->id]);

        $recipeDepds = array();
        foreach ($recipeDepd as $key => $val) {
            $recipeDepds[$val['id']] = $val['recipe_name'];
        }
        
        $this->loadModel('RecipeParameters');
        $recparams = $this->RecipeParameters->find()->where(['recipe_id' => $recipe->id])->first(); 
        //pr($recparams); echo "fdfdf"; die;
        //$tool = $this->Recipes->Tools->find('all')->where(['Tools.status !=' => 2, 'Tools.business_unit_id' => $recipe->business_unit_id, 'Tools.department_id' => $recipe->department_id]);
        
        $tools = array();
        if(isset($recparams->process_type_id)){
            $tool = $this->Recipes->Tools->find('all')->where(['FIND_IN_SET(\''. $recparams->process_type_id .'\',Tools.process_type_id)','Tools.status !=' => 2]);
            //pr($tool->hydrate(false)->toArray()); die;
            foreach ($tool as $key => $val) {
                $tools[$val['id']] = $val['hex_id'];
            }
        }
        $this->loadModel('ProcessParameters');
        $select_params = $recipe;
        $this->loadModel('BusinessUnits');
        $this->loadModel('Departments');
        
        
        $businessUnits = array();
        $this->loadModel('BusinessUnits');

        if ($user_main_role_id == 5) {
            $businessUnits = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['status' => 0]);
        }
        else{
            $businessUnits = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['id' => $users['business_unit'], 'status' => 0]);
        }
        $recipe_type = "hide";
        if(!empty($recipe->tool_id)){
        $this->loadModel('Tools');
        $tooldata = $this->Tools->get($recipe->tool_id);
            if($tooldata->tool_type == 2)
            {
                $recipe_type = "show";
            }
        }
        else
        {
            $recipe_type = "hide";
        }

        $businessUnits = $businessUnits->hydrate(false)->toArray();
        $departments = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['Departments.status =' => 0, 'Departments.business_unit_id =' => $recipe->business_unit_id]);
        $parameters = '';
        if(!empty($recparams->process_type_id) && isset($recparams->process_type_id) && isset($recipe->id)){
            $parameters = $this->ajaxGetProcessParamsSuggest($recipe->id, $recparams->process_type_id);
        }else{
            //$parameters = $this->ajaxGetProcessParamsSuggest($recipe->id, $recipe->recipe_process_type);
        }
        $recipe->business_unit_id = 0;
        $recipeid = $id;
        $this->set(compact('orderid','recipeid', 'recipe', 'tools', 'recipeDepds', 'businessUnits','type'));
        $this->set('_serialize', ['recipe']);
    }
   
    
    public function suggestNoteAjax($id = null,$orderid = null, $type = null) {
        $controller = ($type == "costCalc") ? 'cost-calculator' : 'orders';
        $users = $this->request->session()->read('Auth.User');
        $userid = $this->Auth->user('id');
        $user_role_id = $user_main_role_id;
        $rowNum = ($type == "costCalc") ? 0 : $type;
        $recipe = $this->Recipes->get($id, [
            'contain' => ['Users','Users.BusinessUnits']
        ]);
        $recipeCreatorBusinessUnit = $recipe['user']['BusinessUnits']->id;
        if(isset($recipe['status']) && $recipe['status'] == 0){
            //$this->Flash->success(__('The recipe has been saved.'));
            if($type == "costCalc")
            {
                return  $this->redirect(['controller' => 'cost-calculator', 'action' => 'index']);
            }
            else {
                return  $this->redirect(['controller' => 'orders', 'action' => 'view', $orderid]);
            }
            
        }
        
        $this->loadModel('RecipeParameters');
        $this->loadModel('RecipeParameterValues');
        $this->loadModel('RecipeDependentIds');
        $this->loadModel('MeasurementTypeValues');
        $this->loadModel('Tools');
        $this->loadModel('OrderDetails');
        $this->loadModel('CostCalculatorDetails');
        $this->loadModel('ProcessType');        
        $this->loadModel('BusinessUnits');
        $businessUnitId = $this->Auth->user('business_unit');
        $suggest_recipe_site_change_permission = Configure::read('suggest_recipe_site_change_permission');
        $japan_id = Configure::read('japan_id');
        $sites = $this->BusinessUnits->find()->select(['Sites.id','Sites.currency_symbol'])->contain(['Sites'])->where(['BusinessUnits.id' => $businessUnitId])->hydrate(false)->first();
        $show_field = true;
        $selectedSites = '';
        $currencySymbol = "";
        $selectedSites = $recipe['site_id'];
        $currencySymbol = $recipe['site']['currency_symbol'];
        if(!empty($sites)){
            $selectedSitesUser = $sites['site']['id'];
        }
        $japanids = implode(',',$japan_id);
        
//        if($japan_id[0] == $selectedSites){
//            $show_field = false;
//        }
//        if(!empty($sites)){
//            $selectedSites = $sites['site']['id'];
//            if($japan_id[0] == $selectedSites){
//                $show_field = false;
//            }
//        }
        $recipe_process_type = 0;
        if ($this->request->is(['patch', 'post', 'put'])) {
            //if(!$this->checkOnUpdateRecipeExistOrNot($id,$this->request->data('recipeid')))
            //{
            //    print_r($this->request->getData()); die();
            $selectedSites = $this->request->getData('site_id');
            $rowNum = $this->request->getData('rowNum');
            $recipe_process_type = ($this->request->getData('process_types')) ? $this->request->getData('process_types') : 0;
            $ptypeid = '';
            $toolsids = (int)$this->request->getData('tool_id'); 
            // if(!empty($toolsids)){
            //     $toolsdatas =  $this->Tools->get($toolsids);
            
            //     if(!empty($toolsdatas->process_type_id))
            //     {
            //     $ptypedatas =  $this->ProcessType->get($toolsdatas->process_type_id);
            //     $ptypeid = $ptypedatas->id;
            //     }
            // }
            
            /*             * *** Add New Parameters Values **** */
            
            $this->loadModel('ProcessParameterValues');
            $this->loadModel('ProcessParameters');          
            
            $toolid = $this->request->getData('tool_id'); // hex id
            $newparamsval = $this->request->getData('process_params_vals');
            $paramsadd = $this->request->getData('parameter');
            $prvals = $this->request->getData('parameter_value');
            //pr($prvals);  pr($paramsadd); 
            $prvals1 = array();
            $measurement = $this->request->getData('measure_type');
            // pr($toolid);
            // pr($newparamsval);
            // // pr($paramsadd);
         // pr($prvals); die;
            // // pr($measurement); 
            // die;
            
            
            /***/
            $rec_name = array();
            $recpsname = '';
            if(!empty($paramsadd) && isset($paramsadd)){
            foreach($paramsadd as $params1)
            {
                $parameterdatas = $this->ProcessParameters->get($params1);
                if($parameterdatas->include_in_recipe == 1)
                {
                   if(!empty($prvals) && isset($prvals)){
 
                        foreach($prvals as $vals1)
                        {
                               $first_elemt = explode(",",$vals1);
                               if($first_elemt[0] == $params1)
                               {
                                   $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                   if($parameterdatas->parameter_name == "Thickness" && $resval1->measurement_unit == "nm"){
                                       if(!empty($resval1->common_measurement) && ($resval1->common_measurement != 0))
                                        {
                                             $resultformeasure = $this->ProcessParameterValues->find()->where(['common_measurement' => $resval1->common_measurement,'measurement_unit'=> 'nm']);
                                             $result = $resultformeasure->hydrate(false)->toArray(); 
                                             if(!empty($result) && (count($result) > 0))
                                             {
                                                 foreach($result as $data)
                                                 {
                                                     $rec_name[$parameterdatas->parameter_name][] = $data['parameter_value']."".$data['measurement_unit'];
                                                     $prvals1[] = $data['process_parameter_id'].",".$data['id'];
                                                 }
                                             }
                                        }
                                        else
                                        {

                                             $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                             if(!empty($resval1->parameter_value))
                                             {
                                                 if(!empty($resval1->measurement_unit))
                                                 {
                                                     $rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value."".$resval1->measurement_unit;
                                                     //echo $first_elemt[0].",".$first_elemt[1].",".$resval1->measurement_unit;
                                                     $prvals1 = $this->getRelatedMeasurement($first_elemt[0],$resval1->parameter_value,$resval1->measurement_unit,$prvals1);
                                                     //$prvals1[] = $returndata;
                                                 }
                                                 else
                                                 {
                                                     $rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value;
                                                     $prvals1[] = $resval1->process_parameter_id.",".$resval1->id;
                                                 }  
                                             }
                                        }
                                   }
                                   
                                   if($parameterdatas->parameter_name != "Thickness" ){
                                       if(!empty($resval1->common_measurement) && ($resval1->common_measurement != 0))
                                        {
                                             $resultformeasure = $this->ProcessParameterValues->find()->where(['common_measurement' => $resval1->common_measurement]);
                                             $result = $resultformeasure->hydrate(false)->toArray(); 
                                             if(!empty($result) && (count($result) > 0))
                                             {
                                                 foreach($result as $data)
                                                 {
                                                     $rec_name[$parameterdatas->parameter_name][] = $data['parameter_value']."".$data['measurement_unit'];
                                                     $prvals1[] = $data['process_parameter_id'].",".$data['id'];
                                                 }
                                             }
                                        }
                                        else
                                        {

                                             $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                             if(!empty($resval1->parameter_value))
                                             {
                                                 if(!empty($resval1->measurement_unit))
                                                 {
                                                     $rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value."".$resval1->measurement_unit;
                                                     //echo $first_elemt[0].",".$first_elemt[1].",".$resval1->measurement_unit;
                                                     $prvals1 = $this->getRelatedMeasurement($first_elemt[0],$resval1->parameter_value,$resval1->measurement_unit,$prvals1);
                                                     //$prvals1[] = $returndata;
                                                 }
                                                 else
                                                 {
                                                     $rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value;
                                                     $prvals1[] = $resval1->process_parameter_id.",".$resval1->id;
                                                 }  
                                             }
                                        }
                                   }
                
                               }else{
                                    if(!isset($rec_name[$parameterdatas->parameter_name])){
                                        $recipe_name_order = Configure::read('recipe_name_order_'.$recipe_process_type);
                                        if($recipe_name_order){
                                            //$rec_name[$parameterdatas->parameter_name] = "NOT";
                                        }
                                    }
                                }
                               
                        }
                   }
//                   if(!empty($newparamsval) && isset($newparamsval)){
//                       foreach($newparamsval as $key => $value)
//                       {
//                           if($key == $params1 && !empty($key))
//                           {
//                               foreach($value as $ky=>$parval)
//                               {
//                                   
//                                   if(!empty($measurement) && !empty($measurement[$key]) && !empty($parval))
//                                   {
//                                       if(!empty($measurement[$key][$ky])){
//                                       $measuretypeval =  $this->MeasurementTypeValues->get($measurement[$key][$ky]); 
//                                            if(!empty($measuretypeval->measurement_unit)){
//                                                $parval = $parval."".$measuretypeval->measurement_unit;                                       
//                                            }
//                                       }
//                                   }
//                                   $rec_name[] = $parval;
//                               }
//                           }
//                       }              
//                   }
                   
                   if(!empty($newparamsval) && isset($newparamsval)){
                    foreach($newparamsval as $key => $value)
                    {
                        if($key == $params1 && !empty($key))
                        {
                            foreach($value as $ky=>$parval)
                            {

                                if(!empty($measurement) && !empty($measurement[$key]) && !empty($parval))
                                {
                                    if(!empty($measurement[$key][$ky])){
                                    $measuretypeval =  $this->MeasurementTypeValues->get($measurement[$key][$ky]); 
                                         //pr($measuretypeval);
                                         if(!empty($measuretypeval->measurement_unit)){
                                             if($parameterdatas->parameter_name == "Thickness" && $measuretypeval->measurement_unit == "nm"){
                                                 $parval = $parval."".$measuretypeval->measurement_unit;
                                             }else if($parameterdatas->parameter_name == "Thickness" && $measuretypeval->measurement_unit != "nm"){
                                                 $parval = '';
                                             }
                                             if($parameterdatas->parameter_name != "Thickness"){
                                                 if($parval){
                                                     $parval = $parval."".$measuretypeval->measurement_unit;
                                                 }else{
                                                     $parval = "";
                                                 } 
                                             }                                   
                                         }
                                    }
                                }
                                if(empty($parval)){
                                     if(!isset($rec_name[$parameterdatas->parameter_name])){
                                         $recipe_name_order = Configure::read('recipe_name_order_'.$recipe_process_type);
                                         if($recipe_name_order){
                                            //$parval = "NOT";
                                         }
                                     }                                           
                                }else{
                                     $rec_name[$parameterdatas->parameter_name][] = $parval;
                                }
                            }
                        }
                    }  
                }
                }else{
                    if(!empty($prvals) && isset($prvals)){
 
                        foreach($prvals as $vals1)
                        {
                               $first_elemt = explode(",",$vals1);
                               if($first_elemt[0] == $params1)
                               {
                                   $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                   if($parameterdatas->parameter_name == "Thickness" && $resval1->measurement_unit == "nm"){
                                       if(!empty($resval1->common_measurement) && ($resval1->common_measurement != 0))
                                        {
                                             $resultformeasure = $this->ProcessParameterValues->find()->where(['common_measurement' => $resval1->common_measurement,'measurement_unit'=> 'nm']);
                                             $result = $resultformeasure->hydrate(false)->toArray(); 
                                             if(!empty($result) && (count($result) > 0))
                                             {
                                                 foreach($result as $data)
                                                 {
                                                     //$rec_name[$parameterdatas->parameter_name][] = $data['parameter_value']."".$data['measurement_unit'];
                                                     $prvals1[] = $data['process_parameter_id'].",".$data['id'];
                                                 }
                                             }
                                        }
                                        else
                                        {

                                             $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                             if(!empty($resval1->parameter_value))
                                             {
                                                 if(!empty($resval1->measurement_unit))
                                                 {
                                                    //$rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value."".$resval1->measurement_unit;
                                                     //echo $first_elemt[0].",".$first_elemt[1].",".$resval1->measurement_unit;
                                                    $prvals1 = $this->getRelatedMeasurement($first_elemt[0],$resval1->parameter_value,$resval1->measurement_unit,$prvals1);
                                                     //$prvals1[] = $returndata;
                                                 }
                                                 else
                                                 {
                                                     //$rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value;
                                                     $prvals1[] = $resval1->process_parameter_id.",".$resval1->id;
                                                 }  
                                             }
                                        }
                                   }
                                   
                                   if($parameterdatas->parameter_name != "Thickness" ){
                                       if(!empty($resval1->common_measurement) && ($resval1->common_measurement != 0))
                                        {
                                             $resultformeasure = $this->ProcessParameterValues->find()->where(['common_measurement' => $resval1->common_measurement]);
                                             $result = $resultformeasure->hydrate(false)->toArray(); 
                                             if(!empty($result) && (count($result) > 0))
                                             {
                                                 foreach($result as $data)
                                                 {
                                                     //$rec_name[$parameterdatas->parameter_name][] = $data['parameter_value']."".$data['measurement_unit'];
                                                     $prvals1[] = $data['process_parameter_id'].",".$data['id'];
                                                 }
                                             }
                                        }
                                        else
                                        {

                                             $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                             if(!empty($resval1->parameter_value))
                                             {
                                                 if(!empty($resval1->measurement_unit))
                                                 {
                                                     //$rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value."".$resval1->measurement_unit;
                                                     //echo $first_elemt[0].",".$first_elemt[1].",".$resval1->measurement_unit;
                                                     $prvals1 = $this->getRelatedMeasurement($first_elemt[0],$resval1->parameter_value,$resval1->measurement_unit,$prvals1);
                                                     //$prvals1[] = $returndata;
                                                 }
                                                 else
                                                 {
                                                     //$rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value;
                                                     $prvals1[] = $resval1->process_parameter_id.",".$resval1->id;
                                                 }  
                                             }
                                        }
                                   }
                
                               }else{
                                    if(!isset($rec_name[$parameterdatas->parameter_name])){
                                        $recipe_name_order = Configure::read('recipe_name_order_'.$recipe_process_type);
                                        if($recipe_name_order){
                                            //$rec_name[$parameterdatas->parameter_name] = "NOT";
                                        }
                                    }
                                }
                               
                        }
                   }
                }  
            }
            }
        
//            if($rec_name > 0)
//            {
//                $filter_arr = (in_array($recipe_process_type,array(3,16))) ? array_reverse(array_filter($rec_name)) : array_filter($rec_name);
//                $recpsname = implode(", ",$filter_arr);
//            }
            
//            if(!empty($toolid))
//            {
//                $toolsdata1 =  $this->Tools->get($toolid);
//                $processtypeid = '';
//                if(!empty($toolsdata1->process_type_id))
//                {
//                   $process_type_ids = explode(",",$toolsdata1->process_type_id);
//                   foreach($process_type_ids as $process_type_id){
//                       if($process_type_id == $recipe_process_type){
//                           $processtypeid = $process_type_id;
//                       }
//                   }
//                   if(empty($processtypeid)){
//                       $processtypeid = $process_type_ids[0];
//                   } 
//                   $ptypedata =  $this->ProcessType->get($processtypeid);
//                   if(!empty($recpsname))
//                   {
//                        $recpsname = $recpsname."-".$ptypedata->process_type;
//                   }
//                   else
//                   {
//                        $recpsname = $ptypedata->process_type;
//                   }
//                }
//            }
            
            
            
            $process_type_include_in_naming_convention = Configure::read('process_type_include_in_naming_convention');            
                if(!empty($toolid))
                {
                    $toolsdata1 =  $this->Tools->get($toolid);
                    $processtypeid = '';
                    if(!empty($toolsdata1->process_type_id))
                    {
                        $process_type_ids = explode(",",$toolsdata1->process_type_id);                   
                        foreach($process_type_ids as $process_type_id){
                            if($process_type_id == $recipe_process_type){
                                $processtypeid = $process_type_id;
                            }
                        }
                        if(empty($processtypeid)){
                            $processtypeid = $process_type_ids[0];
                        }                  
                        $ptypedata =  $this->ProcessType->get($processtypeid);
                       
                        if(!in_array($processtypeid, $process_type_include_in_naming_convention)){
                            $newRecipeArray = array();
                            if($rec_name > 0){
                                foreach($rec_name as $key => $recName){
                                    $newRecipeArray[$key] = implode(", ",$recName);
                                    //$newRecipeArray
                                }
                                $recpsname = implode(", ",$newRecipeArray);
                                //$filter_arr = (in_array($recipe_process_type,array(3,16))) ? array_reverse(array_filter($rec_name)) : array_filter($rec_name);
                                //$recpsname = implode(", ",$rec_name);
                            }
                            if(!empty($ptypedata->process_type) && !empty($recpsname)){
                                $recpsname = $recpsname."-".$ptypedata->process_type;
                            }
                            else{
                                $recpsname = $ptypedata->process_type;
                            }
                        }else{
                            if($rec_name > 0){
                                $rec_name = $this->recipeNameOrder($rec_name,$processtypeid,$toolsdata1->tool_name);
                            }   
                            if($rec_name){
                                $recpsname = implode(", ",$rec_name);
                            }
                            if(empty($recpsname)){
                                $recpsname = $ptypedata->process_type;
                            }
                        }
                       
//                       if(!empty($recpsname))
//                       {
//                            $recpsname = $recpsname."-".$ptypedata->process_type;
//                       }
//                       else
//                       {
//                            $recpsname = $ptypedata->process_type;
//                       }
                    }
                }else{
                    if($recipe_process_type){
                        $ptypedata =  $this->ProcessType->get($recipe_process_type);
                        if(!in_array($recipe_process_type, $process_type_include_in_naming_convention)){
                            $newRecipeArray = array();
                            if($rec_name > 0){
                                foreach($rec_name as $key => $recName){
                                    $newRecipeArray[$key] = implode(", ",$recName);
                                    //$newRecipeArray
                                }
                                $recpsname = implode(", ",$newRecipeArray);
                                //$filter_arr = (in_array($recipe_process_type,array(3,16))) ? array_reverse(array_filter($rec_name)) : array_filter($rec_name);
                                //$recpsname = implode(", ",$rec_name);
                            }
                            if(!empty($ptypedata->process_type) && !empty($recpsname)){
                                $recpsname = $recpsname."-".$ptypedata->process_type;
                            }
                            else{
                                $recpsname = $ptypedata->process_type;
                            }
                        }else{
                            if($rec_name > 0){
                                $rec_name = $this->recipeNameOrder($rec_name,$recipe_process_type);
                            }   
                            if($rec_name){
                                $recpsname = implode(", ",$rec_name);
                            }
                            if(empty($recpsname)){
                                $recpsname = $ptypedata->process_type;
                            }
                        }

                    }
                }
            
            
            
            
                                
            /***/
            // pr($rec_name); pr($newparamsval);  die;
            $total_prms = (!empty($paramsadd)) ? count($paramsadd) : 0;
            $newpushval = array();
            $ppvalids = array();
            $prms = "";
            if (($newparamsval) && isset($newparamsval)) {
                for ($prms = 0; $prms < $total_prms; $prms++) {
                    $params = $paramsadd[$prms];
                    $measure = 0;
                    if (!empty($newparamsval[$params])) {
                        foreach ($newparamsval[$params] as $vals) {
                            // pr($newparamsval[$params]); echo $vals; echo $params;
                            if (!empty($vals) && isset($vals)) {
                                if(!empty($measurement[$params])){
                                    $measval = $this->MeasurementTypeValues->get($measurement[$params][$measure]);
                                    if(in_array($measval->measurement_unit,array('Å','nm','µm')))
                                    {
                                            $data = $this->calculateMeasurements($vals,$measval->measurement_unit);
                                            $lastids = 0;
                                            for($measures = 0; $measures < 3; $measures++)
                                            {
                                                if($data['unit'][$measures] == "nm"){
                                                    $ppval = $this->ProcessParameterValues->find()->where(['process_parameter_id' => trim($paramsadd[$prms]),'parameter_value' => trim($data['value'][$measures]), 'measurement_unit' => trim($data['unit'][$measures]), 'status' => 0])->first();
                                                    if(empty($ppval)){
                                                    $processParameterValue = $this->ProcessParameterValues->newEntity();
                                                    $processParameterValue = $this->ProcessParameterValues->patchEntity($processParameterValue, $this->request->getData());
                                                    $processParameterValue->created_by = $userid;
                                                    $processParameterValue->process_parameter_id = $paramsadd[$prms];
                                                    $processParameterValue->parameter_value = $data['value'][$measures];
                                                    $processParameterValue->measurement_unit = $data['unit'][$measures];
                                                    $processParameterValue->organization = $users['business_unit'];
                                                    if($lastids != 0){
                                                      $processParameterValue->common_measurement = $lastids;
                                                    }
                                                    $param_vals_save = $this->ProcessParameterValues->save($processParameterValue);
                                                    $valsaveid = $param_vals_save->id;
                                                    if(($valsaveid) && ($measures == 0))
                                                    {
                                                        $lastids = $valsaveid;
                                                    }
                                                    $newpushval[] = $paramsadd[$prms] . "," . $valsaveid;
                                                    }
                                                    else
                                                    {
                                                        $ppids = ($ppval->process_parameter_id) ? $ppval->process_parameter_id : 0;
                                                        $ppvids = ($ppval->id) ? $ppval->id : 0;
                                                        $newpushval[] = $ppids . "," . $ppvids;
                                                    }
                                                }                                                
                                            }
                                            if($lastids != 0){
                                            $this->ProcessParameterValues->updateAll(array("common_measurement"=>$lastids),array("id"=>$lastids));
                                            }
                                    }
                                    else
                                    {
                                                $ppval = $this->ProcessParameterValues->find()->where(['process_parameter_id' => trim($paramsadd[$prms]),'parameter_value' => trim($vals), 'measurement_unit' => trim($measval->measurement_unit), 'status' => 0])->first();
         
                                                if(empty($ppval)){
                                                $processParameterValue = $this->ProcessParameterValues->newEntity();
                                                $processParameterValue = $this->ProcessParameterValues->patchEntity($processParameterValue, $this->request->getData());
                                                $processParameterValue->created_by = $userid;
                                                $processParameterValue->process_parameter_id = $paramsadd[$prms];
                                                $processParameterValue->parameter_value = $vals;
                                                $processParameterValue->measurement_unit = $measval->measurement_unit;
                                                $processParameterValue->organization = $users['business_unit'];
                                                $param_vals_save = $this->ProcessParameterValues->save($processParameterValue);
                                                $valsaveid = $param_vals_save->id;
                                                $newpushval[] = $paramsadd[$prms] . "," . $valsaveid;
                                                }
                                                else
                                                {
                                                    $ppids = ($ppval->process_parameter_id) ? $ppval->process_parameter_id : 0;
                                                    $ppvids = ($ppval->id) ? $ppval->id : 0;
                                                    $newpushval[] = $ppids . "," . $ppvids;
                                                }
                                    }
                                    $measure++;
                                }
                                else
                                {
                                        $ppval = $this->ProcessParameterValues->find()->where(['process_parameter_id' => trim($paramsadd[$prms]),'parameter_value' => trim($vals), 'status' => 0])->first();
                                        if(empty($ppval))
                                        {
                                            $processParameterValue = $this->ProcessParameterValues->newEntity();
                                            $processParameterValue = $this->ProcessParameterValues->patchEntity($processParameterValue, $this->request->getData());
                                            $processParameterValue->created_by = $userid;
                                            $processParameterValue->process_parameter_id = $paramsadd[$prms];
                                            $processParameterValue->parameter_value = $vals;
                                            $processParameterValue->organization = $users['business_unit'];
                                            //$processParameterValue->measurement_unit = $measurement[$params][$measure];
                                            $param_vals_save = $this->ProcessParameterValues->save($processParameterValue);
                                            $valsaveid = $param_vals_save->id;
                                            $newpushval[] = $paramsadd[$prms] . "," . $valsaveid;
                                        }
                                        else
                                        {
                                            $ppids = ($ppval->process_parameter_id) ? $ppval->process_parameter_id : 0;
                                            $ppvids = ($ppval->id) ? $ppval->id : 0;
                                            $newpushval[] = $ppids . "," . $ppvids;
                                        }
                                    
                                }
                              
                            }
                        }
                    }
                    //echo $total_prms; die;
                }
            }    
            
            if(empty($prvals))
            {
                $prvals = array();
                $this->request->data['parameter_value'] = array();
            }
            if(empty($prvals1))
            {
                $prvals1 = array();
                $this->request->data['parameter_value'] = array();
            }
           // $prvals1 = (count($prvals1) > 0) ? $prvals1 : $prvals;
  
            if (count($newpushval) > 0 && isset($newpushval)) {
                $this->request->data['parameter_value'] = array_merge($prvals1, $newpushval);
            }
            else
            {
                $this->request->data['parameter_value'] = $prvals1;
            }
            $this->request->data['parameter_value'] = array_unique($this->request->data['parameter_value']); 
             // pr($prvals1);
         //pr($this->request->data['parameter_value']);
             //die;
           // die;
            /*** Remove Duplicate name ***/
            $comparedata = $this->request->data['parameter_value'];
            
            /*
            array_walk($comparedata, function (&$v, $k) { $v = explode(",",$v); $v = $v[1]; }); 
            if(!empty($ptypeid))
            {
                $this->loadModel('RecipeParameterValues');
                $options = array(
                    'conditions' => array('RecipeParameterValues.process_type_id' => $ptypeid),
                    'group' => 'RecipeParameterValues.recipe_id'
                );

                $data = $this->RecipeParameterValues->find('all', $options)->select(['gc'=>'GROUP_CONCAT(RecipeParameterValues.process_parameter_value_id SEPARATOR ",")'])->toArray();
                if(!empty($data)){
                    foreach($data as $gendata)
                    {
                        $gcdata = explode(",",$gendata->gc);
                        if(count($gcdata) == count($comparedata))
                        {
                            $result=array_diff($gcdata,$comparedata);
                            if(empty($result))
                            {
                                 $this->Flash->error(__('Recipe with same parameters values is already exist.'));
                                 return $this->redirect(['action' => 'index']);
                            }
                        }
                    }
                }
            }
            */
            /*** Remove Duplicate name ***/
            
            /***** Add New Parameters Values *****/
            
            $recipe = $this->Recipes->patchEntity($recipe, $this->request->getData());
            //$recipe->created_by = $userid;
            $recipe->modified_by = $userid;
            if(!in_array($selectedSites, $japan_id)){
                $recipe->recipe_name = $recpsname;  // auto created
            }else{
                if(trim($this->request->getData('recipe_name')) == ""){
                   $recipe->recipe_name = $recpsname;  // auto created
                } 
            } 
          /*    if(trim($this->request->getData('recipe_name')) == ""){
                $recipe->recipe_name = $recpsname;
            } */
         //   print_r($recipe); die();
           // print_r($recipe->recipe_name); die();
            $recipe->status = 0;
            $recipe->recipe_process_type = $recipe_process_type;
           // print_r($recipe); die;
           if(in_array($selectedSites,$japan_id))
           {
               $recipe->recipe_type = 0;
           }
            $recipe_save = $this->Recipes->save($recipe);
            
            if($recipe_save){
                $toolid = $recipe_save->tool_id;
                $tool_data = $this->Tools->find()->where(['id' => $toolid]);
                $process_type_data = $tool_data->hydrate(false)->toArray();
                if($recipe_process_type != 0 && !empty($recipe_process_type)){
                    $process_type = $recipe_process_type;
                }
                else if(empty($process_type_data[0]['process_type_id'])) {
                    $process_type = 0;
                } else {
                    $process_type = $process_type_data[0]['process_type_id'];
                }
            }
            else
            {
                $recipeerr= $recipe->getErrors();
            }

            /**** Update Tool Cost For suggested Recipes ****/
            if (empty($process_type_data[0]['cost'])) {
                $toolcostdata = 0;
            } else {
                $toolcostdata = $process_type_data[0]['cost'];
            }
            if(!empty($id) && !empty($orderid))
            {   
                if($type == "costCalc") {
                    $this->CostCalculatorDetails->updateAll(array('tool_cost' => $toolcostdata), array('recipe_id' => $id,'cost_calculator_id' => $orderid));
                    $this->loadModel('CostCalculator');
                    $this->CostCalculator->updateAll(array('modified_by'=> $userid), array('Orders.id'=> $orderid));
                    $modelArray = array('CostCalculatorLotDetails', 'CostCalculatorDetails');
                    $historyData = $this->History->fetchHistoryData('CostCalculator', $orderid, 'id', $modelArray);
                    if ($historyData) {
                        $this->History->saveHistoryDatas($orderid, $historyData,'CostCalculatorHistory','cost_calculator_id','cost_calculator_lot_details','cost_calculator_details',
                        '','CostCalculatorLotDetailHistory','CostCalculatorDetailHistory','','cost_calculator_lot_details_id');
                    }
                } else {
                   
                    $this->loadModel('OrderLotDetails');
                    $lotData = $this->OrderLotDetails->find()->select(['id','lot_id'])->where(['order_id'=> $orderid])->hydrate(false)->toArray();
            
                    if(count($lotData) > 1) {
                        foreach($lotData as $dd) {
                            if($dd['lot_id'] != 'Lot-1') {
                                $detail = $this->OrderDetails->find()->contain(['Recipes'])->where(['order_lot_details_id'=> $dd['id'],'order_id'=>$orderid])->hydrate(false)->toArray();
                                $data = $detail[$rowNum];
                                if(isset($data['recipe']) && $data['recipe']['status'] == 3){
                                    $this->OrderDetails->updateAll(array('recipe_id'=>$id,'tool_cost' => $toolcostdata), array('OrderDetails.order_id'=>$orderid,'OrderDetails.recipe_id' => $data['recipe_id']));
                                }
                            }
                        }
                    } // exit;
                    $this->OrderDetails->updateAll(array('tool_cost' => $toolcostdata), array('recipe_id' => $id,'order_id' => $orderid));
                    $this->loadModel('Orders');
                    $this->Orders->updateAll(array('modified_by'=> $userid), array('Orders.id'=> $orderid));
                    $modelArray = array('OrderLotDetails', 'WaferDetails', 'OrderDetails', 'RequiredDocuments', 'OrderNotes', 'OrderTags');
                    $historyData = $this->History->fetchHistoryData('Orders',$orderid,'id',$modelArray);
                    if($historyData){
                        $this->History->saveHistoryData($orderid,$historyData,'OrderHistory','order_id','order_lot_details','wafer_details','order_details','OrderLotDetailHistory','WaferDetailHistory','OrderDetailHistory','order_lot_details_id','required_documents','RequiredDocumentHistory','order_notes','OrderNoteHistory','order_id','order_tags','OrderTagHistory');
                    }
                }
            }
            /**** Update Tool Cost For suggested Recipes ****/

            if (!empty($recipe_save->id)) {


                if (!empty($this->request->data['recipe_before_dependent']) && count($this->request->data['recipe_before_dependent']) > 0) {
                    $recipe_before_dependent = $this->request->data['recipe_before_dependent'];
                    $this->loadModel('RecipeDependentIds');
                    foreach ($recipe_before_dependent as $dependent) {
                        if (!empty($dependent)) {
                            $recp_dependent = $this->RecipeDependentIds->newEntity();
                            $recp_dependents = $this->RecipeDependentIds->patchEntity($recp_dependent, $this->request->getData());
                            $recp_dependents->recipe_id = $recipe_save->id;
                            $recp_dependents->dependent_id = $dependent;
                            $recp_dependents->position = 1;
                            $recp_dependents->created_by = $userid;
                            $this->RecipeDependentIds->save($recp_dependents);
                        }
                    }
                }
                if (!empty($this->request->data['recipe_after_dependent']) && count($this->request->data['recipe_after_dependent']) > 0) {
                    $recipe_after_dependent = $this->request->data['recipe_after_dependent'];
                    $this->loadModel('RecipeDependentIds');
                    foreach ($recipe_after_dependent as $after_dependent) {
                        if (!empty($after_dependent)) {
                            $recp_after_dependent = $this->RecipeDependentIds->newEntity();
                            $recp_after_dependents = $this->RecipeDependentIds->patchEntity($recp_after_dependent, $this->request->getData());
                            $recp_after_dependents->recipe_id = $recipe_save->id;
                            $recp_after_dependents->dependent_id = $after_dependent;
                            $recp_after_dependents->position = 2;
                            $recp_after_dependents->created_by = $userid;
                            $this->RecipeDependentIds->save($recp_after_dependents);
                        }
                    }
                }
                if (!empty($this->request->data['parameter']) && count($this->request->data['parameter']) > 0 && !empty($this->request->data['parameter_value'])) {
                    $parameters = $this->request->data['parameter'];
                    $this->loadModel('RecipeParameters');
                    foreach ($parameters as $parameter) {
                        if (!empty($parameter)) {
                            $paramtr_vals = $this->request->data['parameter_value'];
                            if (!empty($paramtr_vals)) {
                                $paramid_arr = array();
                                foreach ($paramtr_vals as $vals) {
                                    $paramsid = explode(",", $vals);
                                    $paramid_arr[] = $paramsid[0];
                                }
                                if (in_array($parameter, $paramid_arr)) {
                                    $recp_param = $this->RecipeParameters->newEntity();
                                    $recipe_parameter = $this->RecipeParameters->patchEntity($recp_param, $this->request->getData());
                                    $recipe_parameter->recipe_id = $recipe_save->id;
                                    $recipe_parameter->process_parameter_id = $parameter;
                                    $recipe_parameter->created_by = $userid;
                                    $recipe_parameter->process_type_id = $process_type;
                                    //debug($tool_equivalent_add); die;
                                    $this->RecipeParameters->save($recipe_parameter);
                                }
                            }
                        }
                    }
                }

                if (!empty($this->request->data['parameter_value']) && count($this->request->data['parameter_value']) > 0) {
                    $parameter_value = $this->request->data['parameter_value'];
                    $this->loadModel('RecipeParameterValues');
                    foreach ($parameter_value as $parameter_val) {
                        if (!empty($parameter_val) && !empty($recipe->parameter)) {
                            $vals = explode(",", $parameter_val);
                            if (in_array($vals[0], $recipe->parameter)) {
                                $recp_param_value = $this->RecipeParameterValues->newEntity();
                                $recipe_parameter_val = $this->RecipeParameterValues->patchEntity($recp_param_value, $this->request->getData());
                                $recipe_parameter_val->recipe_id = $recipe_save->id;
                                $recipe_parameter_val->process_type_id = $process_type;
                                $recipe_parameter_val->process_parameter_id = $vals[0];
                                $recipe_parameter_val->process_parameter_value_id = $vals[1];

                                $recipe_parameter_val->created_by = $userid;
                                //debug($tool_equivalent_add); die;
                                $this->RecipeParameterValues->save($recipe_parameter_val);
                            }
                        }
                    }
                }
                $modelArray1 = array('RecipeParameters','RecipeParameterValues','RecipeDependentIds');
                $historyData1 = $this->History->fetchHistoryData('Recipes',$id,'id',$modelArray1);
                
                if($historyData1){
                    $this->History->saveHistoryDatas($id,$historyData1,'RecipeHistory','recipe_id','recipe_parameters','recipe_parameter_values','recipe_dependent_ids','RecipeParameterHistory','RecipeParameterValueHistory','RecipeDependentIdHistory');
                }
                $this->Flash->success(__('The recipe has been saved.'));

                return  $this->redirect(['controller' =>  $controller, 'action' => 'edit', $orderid]);
            }
           // print_r($recipeerr); die();
            if(isset($recipeerr['recipe_name']['_isUnique']))
            {
                $this->Flash->error(__($recipeerr['recipe_name']['_isUnique']));
                return  $this->redirect(['controller' =>  $controller, 'action' => 'edit', $orderid]);
            }
            else
            {
                $this->Flash->error(__('The recipe could not be saved. Please, try again.'));
                return  $this->redirect(['controller' =>  $controller, 'action' => 'edit', $orderid]);
                
            }
//            }else{
//                $this->Flash->error(__('Logical recipe is already exists.'));
//                return  $this->redirect(['controller' => 'orders', 'action' => 'edit', $orderid]);
//            }

            
            //$this->Flash->error(__('The recipe could not be saved. Please, try again.'));

            /***** Recipes Updated Suggested Status *****/



            //$this->Flash->success(__('The recipe has been saved.'));

            //return  $this->redirect(['controller' => 'orders', 'action' => 'view', $orderid]);

            /*             * ******* */
            // $this->Flash->error(__('The recipe could not be saved. Please, try again.'));
        }
        
        //$tools = $this->Recipes->Tools->find('list');
        $recipeDepd = $this->Recipes->find('all')->where(['Recipes.status =' => 0, 'Recipes.id !=' => $recipe->id,'site_id' => $selectedSites]);

        $recipeDepds = array();
        foreach ($recipeDepd as $key => $val) {
            $recipeDepds[$val['id']] = $val['recipe_name'].' / '.$val['recipeid'];
        }
        
        $this->loadModel('RecipeParameters');
        $recparams = $this->RecipeParameters->find()->where(['recipe_id' => $recipe->id])->first(); 
        //pr($recparams); echo "fdfdf"; die;
        //$tool = $this->Recipes->Tools->find('all')->where(['Tools.status !=' => 2, 'Tools.business_unit_id' => $recipe->business_unit_id, 'Tools.department_id' => $recipe->department_id]);
        
        $tools = array();
        if(in_array($selectedSites,$japan_id)){
            $name = 'tool_name';
        }else{
            $name = 'hex_id';
        }
        if(isset($recparams->process_type_id)){
            if(in_array($selectedSites,$japan_id)){
                $tool = $this->Recipes->Tools->find('all')->where(['Tools.site_id IN' => $japan_id,'FIND_IN_SET(\''. $recparams->process_type_id .'\',Tools.process_type_id)','Tools.status !=' => 2,'for_virtual' => 0]);
            }else{
                $tool = $this->Recipes->Tools->find('all')->where(['Tools.site_id NOT IN' => $japan_id,'FIND_IN_SET(\''. $recparams->process_type_id .'\',Tools.process_type_id)','Tools.status !=' => 2,'for_virtual' => 0]);
            }            
            //pr($tool->hydrate(false)->toArray()); die;
            foreach ($tool as $key => $val) {
                $tools[$val['id']] = $val[$name];
            }
        }else{
            if(in_array($selectedSites,$japan_id)){
                //$tool = $this->Recipes->Tools->find('all', ['conditions' => ['Tools.site_id IN' => $japan_id,'Tools.business_unit_id' => $recipe->business_unit_id,'Tools.status !=' => 2,'for_virtual' => 0],'order' => ['Tools.hex_id' => 'asc']]);
                $tool = $this->Recipes->Tools->find('all', ['conditions' => ['Tools.site_id IN' => $japan_id,'Tools.status !=' => 2,'for_virtual' => 0],'order' => ['Tools.hex_id' => 'asc']]);
            }else{
                //$tool = $this->Recipes->Tools->find('all', ['conditions' => ['Tools.site_id NOT IN' => $japan_id,'Tools.business_unit_id' => $recipe->business_unit_id,'Tools.status !=' => 2,'for_virtual' => 0],'order' => ['Tools.hex_id' => 'asc']]);
                $tool = $this->Recipes->Tools->find('all', ['conditions' => ['Tools.site_id NOT IN' => $japan_id,'Tools.status !=' => 2,'for_virtual' => 0],'order' => ['Tools.hex_id' => 'asc']]);
            }            
            foreach ($tool as $key => $val) {
                $tools[$val['id']] = $val[$name];
            }
            
        }
        $this->loadModel('ProcessParameters');
        $select_params = $recipe;
        //$this->loadModel('BusinessUnits');
        $this->loadModel('Departments');
        
        
        $businessUnits = array();
        //$this->loadModel('BusinessUnits');
        if (in_array($user_main_role_id,$suggest_recipe_site_change_permission)) {
            //$businessUnits = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['site_id' => $selectedSites, 'status' => 0]);
            $businessUnits = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['status' => 0]);
        }
        else{
            $businessUnits = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['id' => $users['business_unit'], 'status' => 0]);
            //$businessUnits = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['site_id' => $selectedSites, 'status' => 0]);
        }
        $recipe_type = "hide";
        if(!empty($recipe->tool_id)){
        $this->loadModel('Tools');
        $tooldata = $this->Tools->get($recipe->tool_id);
            if($tooldata->tool_type == 2)
            {
                $recipe_type = "show";
            }
        }
        else
        {
            $recipe_type = "hide";
        }

        $businessUnits = $businessUnits->hydrate(false)->toArray();
        $departments = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['Departments.status =' => 0, 'Departments.business_unit_id =' => $recipe->business_unit_id]);
        $parameters = '';
        if(!empty($recparams->process_type_id) && isset($recparams->process_type_id) && isset($recipe->id)){
            $parameters = $this->ajaxGetProcessParamsSuggest($recipe->id, $recparams->process_type_id);
        }else{
            //$parameters = $this->ajaxGetProcessParamsSuggest($recipe->id, $recipe->recipe_process_type);
        }
        //$recipe->business_unit_id = 0;
        $recipeid = $id;
        $this->set(compact('orderid','selectedSites','japanids','japan_id','recipeCreatorBusinessUnit','show_field','recipeid', 'recipe', 'tools', 'recipeDepds', 'businessUnits','user_role_id','type','rowNum'));
        $this->set('_serialize', ['recipe']);
    }
    /**
     * Delete method
     *
     * @param string|null $id Recipe id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null) {
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $this->request->allowMethod(['post', 'delete']);
        $recipe = $this->Recipes->get($id);
        $data['status'] = 2;
        $recipes = $this->Recipes->patchEntity($recipe, $data, ['validate' => 'status']);
        if ($this->Recipes->save($recipes)) {
            $modelArray = array('RecipeParameters','RecipeParameterValues','RecipeDependentIds');
            $historyData = $this->History->fetchHistoryData('Recipes',$id,'id',$modelArray);
            if($historyData){
                $this->History->saveHistoryDatas($id,$historyData,'RecipeHistory','recipe_id','recipe_parameters','recipe_parameter_values','recipe_dependent_ids','RecipeParameterHistory','RecipeParameterValueHistory','RecipeDependentIdHistory');
            }
            echo 1;
            //$this->Flash->success(__('The recipe has been deleted.'));
        } else {
           echo 0;
           //$this->Flash->error(__('The recipe could not be deleted. Please, try again.'));
        }

        //return $this->redirect(['action' => 'index']);
    }
    
    public function ajaxGetSimilarRecipes() {
        $recipe_id = $_POST['recipe_id'];
        $selectedSites = $_POST['id'];
        $recipeDepd = $this->Recipes->find('all')->where(['Recipes.status =' => 0, 'Recipes.id !=' => $recipe_id,'site_id' => $selectedSites]);
        $html = "";
        $recipeDepds = array();
        $html .= '<option value="">Select Similar Recipe</option>';
        foreach ($recipeDepd as $key => $val) {
            //$html .= '<li class="search-choice"><a class="search-choice-close" data-option-array-index="'.$key.'"></a></li>';
            //$html .= '<li class="active-result result-selected" data-option-array-index="'.$key.'" style="">' . $val['recipe_name'].' / '.$val['recipeid'] . '</li>';
            $html .= '<option value="' . $val['id'] . '">' . $val['recipe_name'].' / '.$val['recipeid'] . '</option>';
        }
        echo $html;
        die;
    }

    public function ajaxGetTools() {
        $this->loadModel('Tools');
        //$department = $_POST['depart_id'];
        //$bu = $_POST['bu_id'];
        $bu = $_POST['id'];
        $html = "";
        $setlanguage = $this->Cookie->read('setLanguage');
        $setlanguage = (!empty($setlanguage)) ? $setlanguage : "lang_eng";
        $helptext = (!empty($setlanguage) && ($setlanguage == "lang_eng")) ? "help_eng" : "help_japp";
        $languageSetting = $this->viewVars['lang_record'];
        //$tools = $this->Tools->find('all', ['conditions' => ['Tools.business_unit_id' => $bu, 'Tools.department_id' => $department, 'Tools.status !=' => 2]]);
        $recipeType = '';
        if(isset($_POST['type'])){
            $recipeType = $_POST['type'];
        }
        $japan_id = Configure::read('japan_id');
        $imec_id = Configure::read('imec_id');
        $siteactualval = '';
        if(isset($_POST['siteactualval'])){
            $siteactualval = $_POST['siteactualval'];
        }
        $processtypeid = '';
        if(isset($_POST['processtypeid'])){
            $processtypeid = $_POST['processtypeid'];
        }
        //$tool = $this->Recipes->Tools->find('all')->where(['Tools.site_id NOT IN' => $japan_id,'FIND_IN_SET(\''. $recparams->process_type_id .'\',Tools.process_type_id)','Tools.status !=' => 2,'for_virtual' => 0]);
        if($recipeType){
            if($recipeType == "Multi"){
                $tools = $this->Tools->find('all', ['conditions' => ['Tools.status !=' => 2,'for_virtual' => 1],'order' => ['Tools.hex_id' => 'asc']]);
            }else{
                if($processtypeid){
                    if(in_array($siteactualval, $japan_id)){
                        $tools = $this->Tools->find('all', ['conditions' => ['Tools.site_id IN' => $siteactualval,'FIND_IN_SET(\''. $processtypeid .'\',Tools.process_type_id)','Tools.status !=' => 2,'for_virtual !=' => 1],'order' => ['Tools.tool_name' => 'asc']]);
                    }else{
                        //$tools = $this->Tools->find('all', ['conditions' => ['Tools.site_id NOT IN' => $japan_id,'FIND_IN_SET(\''. $processtypeid .'\',Tools.process_type_id)','Tools.status !=' => 2,'for_virtual !=' => 1],'order' => ['Tools.hex_id' => 'asc']]);
                        $tools = $this->Tools->find('all', ['conditions' => ['Tools.site_id IN' => $siteactualval,'FIND_IN_SET(\''. $processtypeid .'\',Tools.process_type_id)','Tools.status !=' => 2,'for_virtual !=' => 1],'order' => ['Tools.hex_id' => 'asc']]);
                    }
                }else{
                    if(in_array($siteactualval, $japan_id)){
                        $tools = $this->Tools->find('all', ['conditions' => ['Tools.site_id IN' => $siteactualval,'Tools.status !=' => 2,'for_virtual !=' => 1],'order' => ['Tools.tool_name' => 'asc']]);
                    }else{
                        //$tools = $this->Tools->find('all', ['conditions' => ['Tools.site_id NOT IN' => $japan_id,'Tools.status !=' => 2,'for_virtual !=' => 1],'order' => ['Tools.hex_id' => 'asc']]);
                        $tools = $this->Tools->find('all', ['conditions' => ['Tools.site_id IN' => $siteactualval,'Tools.status !=' => 2,'for_virtual !=' => 1],'order' => ['Tools.hex_id' => 'asc']]);
                    }
                }
            }            
        }else{
            if($processtypeid){
                if(in_array($siteactualval, $japan_id)){
                    $tools = $this->Tools->find('all', ['conditions' => ['Tools.site_id IN' => $siteactualval,'FIND_IN_SET(\''. $processtypeid .'\',Tools.process_type_id)','Tools.status !=' => 2,'for_virtual !=' => 1],'order' => ['Tools.tool_name' => 'asc']]);
                }else{
                    //$tools = $this->Tools->find('all', ['conditions' => ['Tools.site_id NOT IN' => $japan_id,'FIND_IN_SET(\''. $processtypeid .'\',Tools.process_type_id)','Tools.status !=' => 2,'for_virtual !=' => 1],'order' => ['Tools.hex_id' => 'asc']]);
                    $tools = $this->Tools->find('all', ['conditions' => ['Tools.site_id IN' => $siteactualval,'FIND_IN_SET(\''. $processtypeid .'\',Tools.process_type_id)','Tools.status !=' => 2,'for_virtual !=' => 1],'order' => ['Tools.hex_id' => 'asc']]);
                }
            }else{
                if(in_array($siteactualval, $japan_id)){
                    $tools = $this->Tools->find('all', ['conditions' => ['Tools.site_id IN' => $siteactualval,'Tools.status !=' => 2,'for_virtual !=' => 1],'order' => ['Tools.tool_name' => 'asc']]);
                }else{
                    //$tools = $this->Tools->find('all', ['conditions' => ['Tools.site_id NOT IN' => $japan_id,'Tools.status !=' => 2,'for_virtual !=' => 1],'order' => ['Tools.hex_id' => 'asc']]);
                    $tools = $this->Tools->find('all', ['conditions' => ['Tools.site_id IN' => $siteactualval,'Tools.status !=' => 2,'for_virtual !=' => 1],'order' => ['Tools.hex_id' => 'asc']]);
                }
            }            
        }
        
        //pr($tools->hydrate(false)->toArray()); die;
        $html .= ' <label class="col-lg-12 control-label">';
        // echo  $this->Custom->langtextSettings('RECIPE_FIELD_TOOL_HEX_ID', $setlanguage); 
        
        
        foreach ($languageSetting as $var) {
            if($siteactualval){
                if(in_array($siteactualval, $japan_id) || in_array($siteactualval, $imec_id)){
                    $html .= ($var['language_variable'] == 'TOOL_FIELD_TOOL_NAME') ? $var[$setlanguage] : "";
                    if(!empty($var[$helptext])){
                        $html .= ($var['language_variable'] == 'TOOL_FIELD_TOOL_NAME') ? '<div class="help-tip"><p>'.$var[$helptext].'</p></div>' : "";
                    }
                }else{
                    $html .= ($var['language_variable'] == 'RECIPE_FIELD_TOOL_HEX_ID') ? $var[$setlanguage] : "";
                    if(!empty($var[$helptext])){
                        $html .= ($var['language_variable'] == 'RECIPE_FIELD_TOOL_HEX_ID') ? '<div class="help-tip"><p>'.$var[$helptext].'</p></div>' : "";
                    }
                }
            }else{
                $html .= ($var['language_variable'] == 'RECIPE_FIELD_TOOL_HEX_ID') ? $var[$setlanguage] : "";
                if(!empty($var[$helptext])){
                    $html .= ($var['language_variable'] == 'RECIPE_FIELD_TOOL_HEX_ID') ? '<div class="help-tip"><p>'.$var[$helptext].'</p></div>' : "";
                }
            }
            
        }
        $star = '';
        if(!in_array($siteactualval,$imec_id)){
            $star = '*';
        }
        $html .= '<span class="star">'.$star.'</span></label><div class="col-lg-12"><select name="tool_id" id="tool-id" class="form-control"><option value="">Please Select</option>';
        
        foreach ($tools as $tool) {
            if($siteactualval){
                if(in_array($siteactualval, $japan_id)){
                    $toolhex = $tool->tool_name;
                }else{
                    $toolhex = $tool->hex_id;
                    if($toolhex == ''){   // custome work for IMEC
                        $toolhex = $tool->tool_name;
                    }
                }
            }else{
                $toolhex = $tool->hex_id;
            }
            $toolstatus = $this->toolDetails($tool->id);
            if ($toolstatus == 1) {
                $html .= '<option value="' . $tool->id . '">' . $toolhex . '</option>';
            }
        }
        $html .= '</select></div>';
        echo $html;
        die;
    }
    
    public function ajaxGetToolProcessTypes() {
        $this->loadModel('Tools');
        $this->loadModel('ProcessType');
        $id = $_POST['id'];
        $html = "";
        if (!empty($id)) {
        $tools = $this->Tools->find('all', ['conditions' => ['Tools.id' => $id]])->first();
            if (!empty($tools->process_type_id)) {
                    //echo $tools->process_type_id; die;
                    $ptypes = $this->ProcessType->find('list', ['keyField' => 'id', 'valueField' => 'process_type'])->where(['ProcessType.id IN' => explode(",",$tools->process_type_id)])->order(['process_type' => 'ASC'])->hydrate(false)->toArray();
                    $html .= '<option value="">Please Select</option>';
                    foreach($ptypes as $key => $value)
                    {
                        $html .= '<option value="'.$key.'">'.$value.'</option>';
                    }
                    echo $html;
            }
        }
         die;
    }

    public function ajaxGetProcessParamsEdit($id = null, $tool = null,$recipe_ptype = null) {
        $parameters = $this->processParamsEdit($tool,$recipe_ptype);
        //pr($parameters);
        $reci_params = $this->getRecipesParameters($id);
        //pr($reci_params);
        $this->loadModel('MeasurementTypeValues');

        $html = "";
        $i = 0;
        if(!empty($parameters)){
        foreach ($parameters as $value) {
            //echo $value['id'];
            $selected = (in_array($value['id'], $reci_params)) ? "checked" : null;
            $params_value = $this->processParamsValuesEdit($value['id']);
            //pr($params_value);
            $measurement  = '';
            if(!empty($value['measurement_type_id']) && isset($value['measurement_type_id'])){
               $measure_vals = $this->MeasurementTypeValues->find('all', ['conditions' => ['MeasurementTypeValues.measurement_type_id' => $value['measurement_type_id'], 'status =' => 0]])->hydrate(false)->toArray();
               if($measure_vals > 0 && !empty($measure_vals)){
                $measurement = 'yes';
               }
               else
               {
                  $measurement = 'no'; 
               }
            }
            else
            {
               $measurement = 'no'; 
            }
            //if (count($params_value) > 0) {
                $html .= '<div class="row"><div class="col-sm-12 dropdown-mrn-top ">
                <label for="'.$value['id'].'" class="custom-check">
                <input type="checkbox" class="select_parameter" id="'.$value['id'].'" name="parameter[]" ' . $selected . '  value="' . $value['id'] . '" >
                <span></span>' . $value['parameter_name'] . '</label>
              </div><div class="col-sm-12 custom_ptype">';

                $html .= '<div class="chosen-select-main dropdown-chosen params_val-main recipe_select_params">
   <select name="parameter_value[]" multiple="multiple" class="chosen-select params_val select_pp_values" style="display: none;">';
    $found_selected = 0;
    $valueid = $this->getRecipesParametersValues($id, $value['id']);
   foreach ($params_value as $val) {
       
       
       if ($valueid[0] != "") {
                        $selected_value = (in_array($val['id'], $valueid)) ? "selected" : null;
                        if(!is_null($selected_value)){
                            $found_selected++;
                        }
                    } else {
                        $selected_value = '';
                    }

                    $html .= '<option ' . $selected_value . ' value=' . $value['id'] . ',' . $val['id'] . '>' . $val['parameter_value'] .' ' .$val['measurement_unit'].'</option>';
                }
                if($found_selected==0){
                    if(!empty($valueid)){
                       foreach($valueid as $vid) {
                            $data = $this->ProcessParameterValues->get($vid);
                            $selected_value = "selected";
                            $html .= '<option ' . $selected_value . ' value=' . $value['id'] . ',' . $val['id'] . '>' . $data->parameter_value .' ' .$val['measurement_unit'].'</option>';
                        } 
                    }
                    
                }
                $html .= '</select><div class="paramsnewadd"><i class="fa fa-plus extraparams" data-measure="'.$measurement.'" data-attr="' . $value['id'] . '" aria-hidden="true" title="Add New Parameters"></i></div><div class="appendtext"></div></div>';

                $html .= '</div></div><script>$(".chosen-select").chosen({width: "100%"});</script>';
            //}
            $i++;
        }
        }
        return $html;
    }
    
    
    public function ajaxGetProcessParamsCsv($id = null, $tool = null,$recipe_ptype = null) {
        $parameters = $this->processParamsEdit($tool,$recipe_ptype);
        $reci_params = $this->getRecipesParameters($id);
        $data = array(); 
        $html = "";
        $i = 0;
        if(!empty($parameters)){
        foreach ($parameters as $value) {
            //echo $value['id'];
            $selected = (in_array($value['id'], $reci_params)) ? "checked" : null;
            $params_value = $this->processParamsValuesEdit($value['id']);
            $valueid = $this->getRecipesParametersValues($id, $value['id']);
            foreach ($params_value as $val) {
                //pr($valueid);
                if (isset($valueid[0]) && ($valueid[0] != "")) {
                    if(in_array($val['id'], $valueid)){
                        $data[$i][] = $val['parameter_value'];
                    }
                    $selected_value = (in_array($val['id'], $valueid)) ? "selected" : null;
                } else {
                    $data[$i] = '';
                }
            }
            if(!isset($data[$i])){
                $data[$i] = "";
            } 
            $i++;
        }
        }
        //pr($data);
        return $data;
    }
    
   public function ajaxGetProcessParamsSuggest($id = null, $tool = null) {
        $parameters = $this->processParamsSuggest($tool);
        //pr($parameters); die;
        $reci_params = $this->getRecipesParameters($id);
        //pr($reci_params);
        $this->loadModel('MeasurementTypeValues');

        $html = "";
        $i = 0;
        foreach ($parameters as $value) {
            $selected = (in_array($value['id'], $reci_params)) ? "checked" : null;
            $params_value = $this->processParamsValuesEdit($value['id']);
            $measurement  = '';
            if(!empty($value['measurement_type_id']) && isset($value['measurement_type_id'])){
               $measure_vals = $this->MeasurementTypeValues->find('all', ['conditions' => ['MeasurementTypeValues.measurement_type_id' => $value['measurement_type_id'],'status =' => 0]])->hydrate(false)->toArray();
               if($measure_vals > 0 && !empty($measure_vals)){
                $measurement = 'yes';
               }
               else
               {
                  $measurement = 'no'; 
               }
            }
            else
            {
               $measurement = 'no'; 
            }
            //if (count($params_value) > 0) {
            
             $html .= '<div class="row"><div class="col-sm-12 dropdown-mrn-top ">
                <label for="'.$value['id'].'" class="custom-check">
                <input type="checkbox" class="select_parameter" id="'.$value['id'].'" name="parameter[]" ' . $selected . '  value="' . $value['id'] . '" >
                <span></span>' . $value['parameter_name'] . '</label>
              </div><div class="col-sm-12 custom_ptype">';

                $html .= '<div class="chosen-select-main dropdown-chosen params_val-main recipe_select_params">
   <select name="parameter_value[]" multiple="multiple" class="chosen-select params_val select_pp_values" style="display: none;">';

                foreach ($params_value as $val) {
                    $valueid = $this->getRecipesParametersValues($id, $value['id']);

                    if ($valueid[0] != "") {
                        $selected_value = (in_array($val['id'], $valueid)) ? "selected" : null;
                    } else {
                        $selected_value = '';
                    }

                    $html .= '<option ' . $selected_value . ' value=' . $value['id'] . ',' . $val['id'] . '>' . $val['parameter_value'] .' ' .$val['measurement_unit'].'</option>';
                }
                $html .= '</select><div class="paramsnewadd"><i class="fa fa-plus extraparams" data-measure="'.$measurement.'" data-attr="' . $value['id'] . '" aria-hidden="true" title="Add New Parameters"></i></div><div class="appendtext"></div></div>';

                $html .= '</div></div><script>$(".chosen-select").chosen({width: "100%"});</script>';
            //}
            $i++;
        }
        return $html;
    }

    /**
     * Return process parameters based on process type
     *
     * @param string|null $id Process Parameter id.
     * @return \Cake\Http\Response|void
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function processParamsSuggest($id) {
        if (!empty($id)) {
            $this->loadModel('ProcessParameters');
                $processParameter = $this->ProcessParameters->find('all')->where(['ProcessParameters.process_type_id =' => $id, 'ProcessParameters.status' => 0])->order(['ProcessParameters.parameter_name'=>'ASC']);
                return $processParameter->hydrate(false)->toArray();
                die;
        }
    }
    public function processParamsEdit($id,$recipe_ptype) {
        
        if (!empty($id)) {
            $this->loadModel('Tools');
            $this->loadModel('ProcessParameters');
            $tools = $this->Tools->find('all', ['conditions' => ['Tools.id' => $id]])->first();
            if (!empty($tools->process_type_id)) {
                $ptype = ($recipe_ptype != 0 && !empty($recipe_ptype)) ? $recipe_ptype : $tools->process_type_id;
                $processParameter = $this->ProcessParameters->find('all')->where(['ProcessParameters.process_type_id =' => $ptype, 'ProcessParameters.status' => 0])->order(['ProcessParameters.parameter_name'=>'ASC']);
                return $processParameter->hydrate(false)->toArray();
                die;
            }
        }
    }

    public function processParamsValuesEdit($id = null) {
        //$id = ($_POST['id']) ? $_POST['id'] : null;
        if (!empty($id)) {
            $this->loadModel('ProcessParameterValues');
            //$params_value = $this->ProcessParameterValues->find('all', ['conditions' => ['ProcessParameterValues.process_parameter_id' => $id,'ProcessParameterValues.status !=' => 2 ]]);
             $params_value = $this->ProcessParameterValues->find('all', ['conditions' => ['ProcessParameterValues.process_parameter_id' => $id,'ProcessParameterValues.status =' => 0]]);
            return $params_value->order(['ProcessParameterValues.parameter_value'=>'asc'])->hydrate(false)->toArray();
            die;
        }
    }

    public function getRecipesParameters($id = null) {
        $this->loadModel('RecipeParameters');
        $rec_params = $this->RecipeParameters->find('all', ['conditions' => ['RecipeParameters.recipe_id' => $id, 'RecipeParameters.status' => 0]]);
        $parameters = array();
        foreach ($rec_params as $value) {
            $parameters[] = $value->process_parameter_id;
        }
        return $parameters;
    }

    public function getRecipesParametersValues($recipeid, $parameterid) {
        $this->loadModel('RecipeParameterValues');
        $rec_params_val = $this->RecipeParameterValues->find('all', ['conditions' =>
            ['RecipeParameterValues.process_parameter_id' => $parameterid, 'RecipeParameterValues.recipe_id' => $recipeid, 'RecipeParameterValues.status' => 0]]);
        $params_value = $rec_params_val->hydrate(false)->toArray();
        $parameter_vals = array();
        if (!empty($params_value)) {
            foreach ($params_value as $value) {
                $parameter_vals[] = $value['process_parameter_value_id'];
            }
        }

        return (!empty($parameter_vals)) ? $parameter_vals : null;
    }

    public function changerecipestatus($recipeid) {
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $current_user = $this->Auth->user();
        $this->loadModel('Users');
        $userid = $current_user['id'];
        
        $site_url = Configure::read('site_url');
        $confirm_url = Router::url(['controller' => 'recipes', 'action' => 'edit'], TRUE) . '/' . $recipeid;
        $register_url = Router::url(['controller' => 'users', 'action' => 'register'], TRUE);
        $userinfo = $current_user['first_name'].' '.$current_user['last_name'];
        
        if(!empty($recipeid)){
            
            $recipe_data =  $this->Recipes->get($recipeid, ['contain' => []]);
            
            if(!empty($recipe_data))
            {
                $recipe = $this->Recipes->patchEntity($recipe_data, $this->request->getData());
                $recipe->modified_by = $userid;
                $recipe_save = $this->Recipes->save($recipe);
                if($recipe_save){
                    
                    $this->loadModel('Notifications');
                    $this->loadModel('Users');
                    $notifications = $this->Notifications->newEntity();
                    $notifications_add = $this->Notifications->patchEntity($notifications, $this->request->getData());
                    $notifications_add->action = 'recipe_update';
                    $notifications_add->comments = '';
                    $notifications_add->recipe_id = $recipe_save->id;
                    $notifications_add->created_by = $current_user['id'];
                    $enter = $this->Notifications->save($notifications_add);

                    $template = 'recipe_update';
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

                    $variables = array('recipedetails' => $recipe_save->recipeid,'register_url' =>  $register_url,'confirm_url' => $confirm_url, 'user_info' => $userinfo, 'site_url' => $site_url, 'recipeid' => $recipeid);

                    $subject = Configure::read('email.admin_recipe_updation_title');
                    $return = $this->Custom->sendEmail($template, $to, $variables, $subject);
                    
                    $modelArray = array('RecipeParameters','RecipeParameterValues','RecipeDependentIds');
                    $historyData = $this->History->fetchHistoryData('Recipes',$recipeid,'id',$modelArray);
                    
                    if($historyData){
                        $this->History->saveHistoryDatas($recipeid,$historyData,'RecipeHistory','recipe_id','recipe_parameters','recipe_parameter_values','recipe_dependent_ids','RecipeParameterHistory','RecipeParameterValueHistory','RecipeDependentIdHistory');
                    }
                    echo 1;
                }else{
                    echo 0;
                };
            }
        }
        
    }
    
    public function toolDetails($id) {
        if (!empty($id)) {
            $this->loadModel('Tools');
            $this->loadModel('ProcessParameters');
            $this->loadModel('ProcessParameterValues');
            $tools = $this->Tools->find('all', ['conditions' => ['Tools.id' => $id]])->first();
            $tool_status = 0;
            if (!empty($tools->process_type_id)) {
                $ptypeArr = explode(',',$tools->process_type_id);
                $processParameter = $this->ProcessParameters->find('all')->where(['ProcessParameters.process_type_id IN' => $ptypeArr, 'ProcessParameters.status' => 0]);
                $process_params = $processParameter->hydrate(false)->toArray();
                if(count($process_params) > 0)
                {
					$tool_status = 1;
                }
                /*foreach ($process_params as $params) {
                    $params_value = $this->ProcessParameterValues->find('all', ['conditions' => ['ProcessParameterValues.process_parameter_id' => $params['id'], 'ProcessParameterValues.status' => 0]]);
                    $params_arr = $params_value->hydrate(false)->toArray();
                    if (!empty($params_arr)) {
                        if (count($params_arr) > 0) {
                            $tool_status = 1;
                        }
                    }
                }*/
            }
            return $tool_status;
        }
    }
    
    public function setVisibility($pdid,$recipeid)
    {
        if(!empty($pdid) && !empty($recipeid)){
            $recipe_data =  $this->Recipes->find()->where(['pd_id' => $pdid,'recipeid' => $recipeid])->hydrate(false)->toArray();
            if(!empty($recipe_data))
            {
                foreach($recipe_data as $data)
                {
                    $recipe = $this->Recipes->get($data['id'], [
                       'contain' => []
                    ]);
                    $recipe = $this->Recipes->patchEntity($recipe, $this->request->getData());
                    $recipe->status = 1;
                    $recipe_save = $this->Recipes->save($recipe);
                    return $recipe_save;
                }
            }
        }
    }
    
    public function setToolType()
    {
       $this->loadModel('Tools');
       $this->loadModel('ProcessParameters');
       $this->loadModel('ProcessType');
       $this->loadModel('RecipeParameterValues');
       $p = array();
       $recipe_data =  $this->Recipes->find()->hydrate(false)->toArray();
       //return $recipe_data;
       foreach($recipe_data as $data)
       {
           if(!empty($data['id']) && $data['id'] < 313 && $data['id'] > 92)
           {
                $saved_data = array();
                $tooldata  = $this->Tools->get($data['tool_id']);
                $recipe = $this->Recipes->get($data['id'], [
                     'contain' => []
                 ]);
                $recipe = $this->Recipes->patchEntity($recipe, $this->request->getData());
                //$recipe->recipe_type = $tooldata->tool_type;
                $processParameter = $this->ProcessParameters->find('list', array(
                 'fields' => array('ProcessParameters.id')))->where(['ProcessParameters.process_type_id' => $tooldata->process_type_id,'ProcessParameters.status' => 0]);
               
                $rpval = $this->RecipeParameterValues->find('all')->where(['RecipeParameterValues.recipe_id =' => $data['id']])->hydrate(false)->toArray();
                foreach($rpval as $val)
                {
                    $saved_data[] = $val['process_parameter_id'];
                }
                if(isset($p[$tooldata->process_type_id]))
                {
                    if($data['is_completed'] == 0)
                    {
                        $p[$tooldata->process_type_id]['completed'][] = $data['id'];
                    }
                    $p[$tooldata->process_type_id]['total'][] = $data['id'];
                    
                }
                else
                {
                    $p[] = ($p[$tooldata->process_type_id]) ? $p[$tooldata->process_type_id] : "";
                    if($data['is_completed'] == 0)
                    {
                        $p[$tooldata->process_type_id]['completed'][] = $data['id'];
                    }
                    $p[$tooldata->process_type_id]['total'][] = $data['id'];
                }
                //echo $tooldata->process_type_id."---------".$data['recipe_name'];
               // echo "<br>";
                //pr($saved_data);
                //$alldata = $processParameter->hydrate(false)->toArray();
                $alldata = array(8,9,10,11);
                $result=array_diff($alldata,$saved_data);
                if(!empty($result)){  
                    $recipe->is_completed = 1;
                }
                else
                {
                    $recipe->is_completed = 0;
                }
                $recipe_save = $this->Recipes->save($recipe);
           }
       }
      /* $new = array();
       $i = 0;
       foreach($p as $key=>$val)
       {
           if(!empty($val)){
               $data= $this->ProcessType->get($key);
               $new[$i]['process_type'] = $data->process_type;
               $new[$i]['total'] = count($val['total']);
               $new[$i]['completed'] = count($val['completed']);
               $new[$i]['non-completed'] = count($val['total']) - count($val['completed']);
           }
           $i++;
           
       }
       pr($new); */die;
    }
    
    public function itdCsvRecipeUpload(){ /* ITD Recipe Import with process type and tools*/
        die();
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $current_user = $this->Auth->user();
        $userid = $this->Auth->user('id');
        $this->loadModel('Tools');
        $this->loadModel('ProcessType');
        $file_path = ROOT . "/csv/itd/LR Naming suggestion for ITD_r8.csv";
        if (file_exists($file_path)) {
            $row = 1;
            $rowdata = 0;
            $recipeIDs = '';
            if (($handle = fopen($file_path, "r")) !== FALSE) {
                $n = 0;
                while (($row = fgetcsv($handle, 1000, ",")) !== FALSE) {
                    if ($rowdata == 0) {
                        $rowdata++;
                        $n++;
                        continue;
                    }
                    $processArea = trim($row[0]);                    	
                    $processAreaExist = $this->ProcessType->find()->where(['process_type' => $processArea])->first();
                    $processTypeId = '';
                    if(empty($processAreaExist)){
                        //echo "notExist ".$n.' '.$processArea.'<br>';
                        $processType = $this->ProcessType->newEntity();
                        $processAreaDb['process_type'] = $processArea;
                        $processType = $this->ProcessType->patchEntity($processType, $processAreaDb);
                        $processType->created_by = $userid;
                        if($user_main_role_id != 5)
                        {
                            $processType->organization = $current_user['business_unit'];
                        }
                        //$processTypeId = 'w';
                        $processType = $this->ProcessType->save($processType);
                        if($processType){
                            echo "success-( Process Type Insert )<br>";
                            $processTypeId = $processType->id;
                        }else{
                            echo "Error while saving process area. Row - ".$rowdata;
                        }
                    }else{
                       //echo "Exist".$n.'<br>';;
                       $processTypeId = $processAreaExist->id;
                       //$processType = $processAreaExist->process_type;
                    }
                    $toolId = '';
                    if($processTypeId){
                        $toolName = trim($row[2]);
                        $toolNameExist = $this->Tools->find()->where(['tool_name' => $toolName])->first();
                        if(empty($toolNameExist)){
                            //echo "notExist ".$n.' '.$toolName.'<br>';
                            $tool = $this->Tools->newEntity();
                            $toolNameDb['site_id'] = 2;
                            $toolNameDb['tool_name'] = $toolName;
                            $toolNameDb['tool_manufacturer'] = 'ITD Japan';
                            $toolNameDb['area'] = 6;
                            $toolNameDb['tool_type'] = 0;
                            $toolNameDb['business_unit_id'] = 1;
                            $toolNameDb['cost'] = 0;
                            $toolNameDb['tool_owner'] = 'ITD Japan';
                            $tool = $this->Tools->patchEntity($tool, $toolNameDb, ['validate' => 'create']);
                            $tool->created_by = $userid;
                            $tool->process_type_id = $processTypeId;
                            
                            //$toolId = $toolName;
                            $inserted_tool = $this->Tools->save($tool);
                            if($inserted_tool){
                                $toolId = $inserted_tool->id;
                                echo "success-( Tool Insert )<br>";
                            }else{
                                echo "Error while saving tool. Row - ".$rowdata;
                            }
                        }else{
                            //echo "Exist".$n.'<br>';;
                            $toolId = $toolNameExist->id;
                            $process_type_ids = $toolNameExist->process_type_id;
                            $process_type_id_array = explode(',', $process_type_ids);
                            if(!in_array($processTypeId,$process_type_id_array)){
                                $tool = $this->Tools->get($toolId);
                                array_push($process_type_id_array,$processTypeId);
                                $process_type_ids = implode(",",$process_type_id_array);                                
                                $toolNameDb['process_type_id'] = $process_type_ids;
                                $tool = $this->Tools->patchEntity($tool, $toolNameDb);
                                $tool->modified_by = $userid;
                                $inserted_tool = $this->Tools->save($tool);
                                if($inserted_tool){
                                    $toolId = $inserted_tool->id;
                                    echo "success-( Tool Update )<br>";
                                }else{
                                    echo "Error while saving tool with process type. Row - ".$rowdata;
                                }
                            }
                        }
                    }
                    
                    if($toolId){
                        //echo "hey".$toolId.'<br>';
                        $recipeid = trim($row[5]);
                        $recipe = $this->Recipes->newEntity();
                        $recipeDb['virtual_recipe'] = 0;
                        $recipeDb['recipe_name'] = trim($row[3]);
                        $recipeDb['recipeid'] = $recipeid;
                        $recipeDb['routeid'] = '';
                        $recipeDb['site_id'] = 2;
                        $recipeDb['business_unit_id'] = 1;
                        $recipeDb['department_id'] = 0;
                        $recipeDb['tool_id'] = $toolId;
                        $recipeDb['recipe_type'] = 0;
                        $recipeDb['recipe_depd_id'] = 0;
                        $recipeDb['recipe_process_type'] = $processTypeId;
                        $recipeDb['is_wafer'] = 0;
                        $recipeDb['status'] = 0;
                        $recipeDb['is_completed'] = 0;
                        $recipeDb['process_step'] = trim($row[1]);
                        $recipeDb['work_order'] = trim($row[4]);
                        $recipe = $this->Recipes->patchEntity($recipe, $recipeDb);
                        $recipe->created_by = $userid;
                        $inserted_recipe = $this->Recipes->save($recipe);
                        if($inserted_recipe){
                            $recipeId = $inserted_recipe->id;
                            echo "success-( Recipe Insert )<br>";
                        }else{
                            echo "Error while saving tool with process type. Row - ".$rowdata;
                        }
                    }
                    //echo $toolId.'<br>';
                    //echo $processTypeId;
                    $n++;
                    $rowdata++;
                }
                
            }
        }else{
            echo "File not Exist";
        }
    }
    
    public function testUploadCsvFinal() {
        die();
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $this->loadModel('Tools');
        $this->loadModel('Recipes');
        $this->loadModel('ProcessParameterValues');
        //$file_path = ROOT . "/csv/new/TestServer_DuplicateRecipes9-13.csv"; //change files here
        $file_path = ROOT . "/csv/new/Merged from web10-8-19.csv"; //change files here
        if (file_exists($file_path)) {

            $row = 1;
            $rowdata = 0;
            $recipeIDs = '';
            if (($handle = fopen($file_path, "r")) !== FALSE) {

                $n = 0;
                while (($row = fgetcsv($handle, 1000, ",")) !== FALSE) {
                    $dbFiled = [];
                    if ($rowdata == 0) {
                        $rowdata++;
                        continue;
                    }
                    $dbFileds['id'] = trim($row[0]);
                    $recipeIDs .= trim($row[0]).',';
                    $recipeExist = $this->Recipes->find()->select(['Recipes.id', 'Recipes.tool_id', 'Recipes.equipment_recipe_name', 'Recipes.recipeid', 'Recipes.pd_id', 'Recipes.routeid', 'Recipes.recipe_name', 'Recipes.recipe_type', 'Tools.tool_name', 'Tools.hex_id', 'BusinessUnits.name', 'Departments.name', 'ProcessType.process_type'])->where(['Recipes.id' => $dbFileds['id']])->contain(['Tools', 'BusinessUnits', 'Departments', 'ProcessType'])->first();
                    
                    $recipeExistss = '';
                    if ($recipeExist) {
                        if ($rowdata > 0) {
                            $toolsdata = $this->Tools->find()->where(['hex_id' => $row[7]])->first();
                            if (isset($toolsdata->id)) {
                                $toolId = $toolsdata->id; // get
                            } else {
                                $toolId = 0;
                            }
                        }
                            
                        if($recipeExist->tool_id != $toolId){
//                            echo $recipeExist->id;
//                            echo "<br>";
//                            echo $recipeExist->tool_id.'--'.  $toolId ;
//                            echo "<br>";
                            //echo "tool id not match".$dbFileds['id'].'<br>';
//                            echo "<br>";
                            //$dbFileds['tool_id'] = $toolId;
                            
                        };
                            
//                      $Recipes = $this->Recipes->newEntity();
//                      $Recipes = $this->Recipes->patchEntity($Recipes, $dbFileds);
//                      $Recipes = $this->Recipes->save($Recipes);
                        $recipe_id = $recipeExist->id;
                        $recipe_name = $recipeExist->recipe_name;
                        $recipeid = $recipeExist->recipeid;
                        $routeid = $recipeExist->routeid;
                        $pd_id = $recipeExist->pd_id;
                        $equipment_recipe_name = $recipeExist->equipment_recipe_name;
                        $recipe_type = $recipeExist->recipe_type;
                        $process_type = $recipeExist->process_type['process_type'];
                        $department = $recipeExist->department['name'];
                        $business_unit = $recipeExist->business_unit['name'];
                        $tool_name = $recipeExist->tool['tool_name'];
                        $tool_id = $recipeExist->tool_id;
                        $hex_id = $recipeExist->tool['hex_id'];
                        //exit;
                        //pr($dbFileds);
                        if ($recipe_id) {
                            $processType = $recipeExist['process_type']->process_type;
                            if (trim($processType) != trim($row[10])) {
                                $n++;
                                echo "Process Type Not Mactched----".$dbFileds['id'].'-----'.$processType.'-----'.trim($row[10]).'<br>';
                                //$dbFiled['recipe_name'] = trim($row[1]);
                                //$this->updateRecipeByCsv($recipe_id,$dbFiled);
                            }
                            
                            if (trim($recipe_name) != trim($row[1])) {
                                //$dbFiled['recipe_name'] = trim($row[1]);
                                //$this->updateRecipeByCsv($recipe_id,$dbFiled);
                            }

                            if (trim($recipeid) != trim($row[2])) {
                                //echo "Logical Recipe not matched".$dbFileds['id'].'<br>';
                                //echo $recipe_id;
                                //echo trim($recipeid). '<------------>' . trim($row[2]).'<br>';
//                                echo "hello".$dbFileds['id'].'<br>';
//                                $n++;
                                //$dbFiled['recipeid'] = trim($row[2]);
                                //$this->updateRecipeByCsv($recipe_id,$dbFiled);
                            }
                            if (trim($routeid) != trim($row[4])) {
                                //echo "Main PDID not matched".$dbFileds['id'].'<br>';
                                //echo trim($routeid) . '<------------>' . trim($row[4]) . '<br>';
//                                echo "hello".$dbFileds['id'].'<br>';
//                                $n++;
                                $dbFiled['routeid'] = trim($row[4]);
//                                if($dbFiled['routeid'] = ""){
//                                    $dbFiled['routeid'] = null;
//                                }
                                //$this->updateRecipeByCsv($recipe_id,$dbFiled);
                            }
                            if (trim($pd_id) != trim($row[3])) {
                                //echo "PDID not matched".$dbFileds['id'].'<br>';
                                //echo $recipe_id;
                                //echo trim($pd_id). '<------------>' . trim($row[3]).'<br>';
//                                echo "hello".$dbFileds['id'].'<br>';
//                                $n++;
//                                $dbFiled['pd_id'] = trim($row[3]);
//                                $this->updateRecipeByCsv($recipe_id,$dbFiled);
                            }

                            if (trim($equipment_recipe_name) != trim($row[5])) {
                                //echo trim($equipment_recipe_name). '<------------>' . trim($row[5]).'<br>';
//                                echo "hello".$dbFileds['id'].'<br>';
//                                $n++;
                                $dbFiled['equipment_recipe_name'] = trim($row[5]);
                                if ($dbFiled['equipment_recipe_name'] != 'NA') {
                                    //$this->updateRecipeByCsv($recipe_id,$dbFiled);
                                }
                            }
                            //echo $tool_id.'-------'.$dbFileds['tool_id']."</br>";
//                            if (trim($tool_id) != trim($dbFileds['tool_id'])) {
//                                //echo trim($tool_id). '<------------>' . trim($dbFileds['tool_id']).'<br>';
////                                echo "hello".$dbFileds['id'].'<br>';
////                                $n++;
//                                if ($dbFileds['tool_id'] != 0) {
//                                    $dbFiled['tool_id'] = $dbFileds['tool_id'];
//                                    //$this->updateRecipeByCsv($recipe_id,$dbFiled);
//                                }
//                            }
                        } else {
                            //pr($row);
                        }
                        $rowdata++;
                        //echo $dbFileds['id'];
                        //echo "recipe exist </br>";
                    }//End of if recipe already exist
                    else {
                        echo $dbFileds['id'];
                        //echo $rowdata++;
                        echo "recipe not exist </br>";
                    }
                }
                echo "<br>";
                echo $recipeIDs;
                fclose($handle);
                echo "Count:-" . $rowdata;
                echo '<br>' . $n;
            }
            echo $row;
            exit;
        } else {
            echo "No file here";
        }
        echo "huree";
    }
    
    
    public function testUploadCsv() {
        die();
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $this->loadModel('Tools');
        $this->loadModel('Recipes');
        $this->loadModel('Departments');
        $this->loadModel('ProcessParameterValues');
     
        //$file_path = ROOT . "/csv/05112019/Non-DielectricFilmsRecipes.csv"; $process_type_id = 16;//change files here
        //$file_path = ROOT . "/csv/05112019/AnnealRecipes.csv"; $process_type_id = 2; //Minutes 1 //change files here
        //$file_path = ROOT . "/csv/05112019/ChemicalMechanicalProcessingRecipes.csv"; $process_type_id = 1; //change files here
        //$file_path = ROOT . "/csv/05112019/DielectricFilmsRecipes.csv"; $process_type_id = 3;//change files here
        //$file_path = ROOT . "/csv/05112019/IonImplantationRecipes.csv"; $process_type_id = 4;//change files here
        //$file_path = ROOT . "/csv/05112019/LithographyRecipes.csv"; $process_type_id = 5;//change files here
        //$file_path = ROOT . "/csv/05112019/MeasurmentRecipes.csv"; $process_type_id = 6;//change files here
        //$file_path = ROOT . "/csv/05112019/MetallizationRecipes.csv"; $process_type_id = 13;//change files here
        //$file_path = ROOT . "/csv/05112019/ReactiveIonEtchingRecipes.csv"; $process_type_id = 11;//change files here
        //$file_path = ROOT . "/csv/05112019/WetChemicalProcessingRecipes.csv"; $process_type_id = 12;//change files here
        
        
        //$file_path = ROOT . "/csv/forlive/AnnealRecipesExcel.csv"; $process_type_id = 2; //Minutes 1 //change files here
        //$file_path = ROOT . "/csv/forlive/ChemicalMechanicalProcessingRecipesExcel.csv"; $process_type_id = 1; //change files here
        //$file_path = ROOT . "/csv/forlive/DielectricFilmsRecipesExcel.csv"; $process_type_id = 3;//change files here
        //$file_path = ROOT . "/csv/forlive/IonImplantationRecipesExcel.csv"; $process_type_id = 4;//change files here
        //$file_path = ROOT . "/csv/forlive/LithographyRecipesExcel.csv"; $process_type_id = 5;//change files here
        //$file_path = ROOT . "/csv/forlive/MeasurmentRecipesExcel.csv"; $process_type_id = 6;//change files here
        //$file_path = ROOT . "/csv/forlive/MetallizationRecipesExcel.csv"; $process_type_id = 13;//change files here
        //$file_path = ROOT . "/csv/forlive/Non-DielectricFilmsRecipesExcel.csv"; $process_type_id = 16;//change files here
        //$file_path = ROOT . "/csv/forlive/ReactiveIonEtchingRecipesExcel.csv"; $process_type_id = 11;//change files here
        $file_path = ROOT . "/csv/forlive/WetChemicalProcessingRecipesExcel.csv"; $process_type_id = 12;//change files here
        
        if (file_exists($file_path)) {
            //echo "helllo";
            //die();
            $row = 1;
            $rowdata = 0;
            $recipesIds = '';
            
            if (($handle = fopen($file_path, "r")) !== FALSE) {
                while (($row = fgetcsv($handle, 1000, ",")) !== FALSE) {

                    if ($rowdata == 0) {
                        $rowdata++;
                        continue;
                    }
                    
                    $row++;
                    $dbFileds = array();
                    
                    $id = trim($row[0]);
                    
                    $recipeExist = $this->Recipes->find()->contain(['Departments'])->where(['Recipes.id' => $id])->first();
                    
                    if ($recipeExist ) {
                        $recipe_type = $recipeExist->recipe_type;
                        if ($recipe_type == '2') {
                            $recipe_type = 'BOTH';
                        } else if ($recipe_type == '1') {
                            $recipe_type = 'BEOL';
                        } else if ($recipe_type == '0') {
                            $recipe_type = 'FEOL';
                        } else {
                            $recipe_type = '';
                        }
                        
                        
                        if(trim($recipeExist->recipe_name) != utf8_encode(trim($row[1]))){
                            $dbFileds['recipe_name'] = utf8_encode(trim($row[1]));
                            $dbFileds['id'] = $id;
                        }
                        if(trim($recipeExist->pd_id) != trim($row[3])){
                            //$dbFileds['pd_id'] = trim($row[3]);
                            //$dbFileds['id'] = $id;
                        }
                        if(trim($recipeExist->recipeid) != trim($row[2])){
                            //$dbFileds['id'] = $id;
                            //$dbFileds['recipeid'] = trim($row[2]) ? trim($row[2]) : 0;
                        }
                        if(trim($recipeExist->routeid) != trim($row[4])){
                            //$dbFileds['id'] = $id;
                            //$dbFileds['routeid'] = trim($row[4]);
                        }
                        
                        
                        
                        $department_name = $recipeExist['department']['name'];
                        if($department_name != trim($row[6])){
                            $Departments = $this->Departments->find()->where(['name' => trim($row[6])])->first();
                            if($Departments){
                                //$dbFileds['id'] = $id;
                                //$dbFileds['department_id'] = $Departments->id;
                            }else{
                                echo "Department not found "   ;
                            }
                            
                            echo "Department Not Matched ". $id. '---' .$department_name.'---------'.trim($row[6]).'<br>';
                            
                        }
                        
                        $toolId = 0;
                        
                        if ($rowdata > 0) {
                            $toolsdata = $this->Tools->find()->where(['hex_id' => trim($row[7])])->first();
                            if (isset($toolsdata->id)) {
                                $toolId = $toolsdata->id; // get
                                if($toolsdata->tool_name != trim($row[8])){
                                    echo $id.'--'.$toolsdata->tool_name.'-------------'.trim($row[8]).'<br>';
                                    echo "Tool Name Not Matched<br>";
                                    
                                }
                            } else {
                                $toolId = 0;
                            }
                        }
                        
                        if (trim($recipe_type) != trim($row[9])) {
                            //echo trim($recipe_type). '<------------>' . trim($row[9]).'<br>';
                            if (trim($row[9]) != '') {
                                if (trim($row[9]) == 'BEOL') {
                                    $recipe_type = '1';
                                } else if (trim($row[9]) == 'FEOL') {
                                    $recipe_type = '0';
                                } else {
                                    $recipe_type = '2';
                                }
                                //$dbFiled['recipe_type'] = $recipe_type;
                                //$this->updateRecipeByCsv($recipe_id,$dbFiled);
                            }
                        }
                        
                        //echo $recipeExist->recipe_name.'----------------------'.$dbFileds['recipe_name'].'<br>';
                        if(trim($recipeExist->recipe_name) != utf8_encode(trim($row[1]))){
                            //echo "recipe name not match";
                        };
                        //echo $recipeExist->tool_id.'-----------'.$toolId.'<br>';
                            
                        if(!empty($toolsdata)){
                            $processTypeIdss = $toolsdata->process_type_id;
                            $processTypeIds = explode(",",$processTypeIdss);
                            //pr($processTypeIds);
                            if(!in_array($process_type_id,$processTypeIds)){
                                echo "hello";
                                $daaaattt  = $this->Tools->get($toolsdata->id);
                                $processTypeIdss = $processTypeIdss.','.$process_type_id;
                                $daaaattt->process_type_id = $processTypeIdss;
//                                    $save = $this->Tools->save($daaaattt);
//                                    if($save){
//                                        echo "heee";
//                                        //die();
//                                    }
                                //die();
                                //pr($daaaattt);
                                echo $id.'-Process-<br>';
                            }
                            //echo $id.'----'.$processTypeIds.'<br>';
                        }
                            
                        if($recipeExist->tool_id != $toolId){
                            //echo $id;
                            echo $id.'---'.$recipeExist->tool_id.'-----------'.$toolId.'<br>';
//                            echo $recipeExist->id;
//                            echo "<br>";
//                            echo $recipeExist->tool_id.'--'.  $toolId ;
//                            echo "<br>";
                            echo "tool id not match<br>";
//                            echo "<br>";
                            //$dbFileds['id'] = $id;
                            if($toolId != 0){
                                //$dbFileds['tool_id'] = $toolId;
                            }
                            

                        };

                        //pr($recipeExist);
                        //pr($dbFileds);
                        if (trim($recipeExist->routeid) != trim($row[4])) {
                            echo '<br>'.trim($row[0]).' --- '.'Not Match routeid'.$recipeExist->routeid . '---' . trim($row[4]) . '<br>';
                        }

                        if (trim($recipeExist->pd_id) != trim($row[3])) {
                            echo '<br>'.trim($row[0]).' --- '.'Not Match pd_id, '. $recipeExist->pd_id . '---' . trim($row[3]) . '<br>';
                        }
                        $recipe_process_type = $recipeExist->recipe_process_type.'<br>';
                        if ($recipe_process_type != $process_type_id) {
                            //pr($recipeExist);
                            echo $id . '---' . $recipe_process_type . '<br>';
                            //$dbFileds['recipe_process_type'] = $process_type_id;
                            
                        }
                        if($dbFileds){
                            pr($dbFileds);
                            //$this->updateRecipeByCsv($recipeExist->id,$dbFileds);
                        }
                        
                        
                        //die();
                        //pr($recipeExist);

//                        $Recipes = $this->Recipes->newEntity();
//                        $Recipes = $this->Recipes->patchEntity($Recipes, $dbFileds);
//                        $Recipes = $this->Recipes->save($Recipes);
                        $recipe_id = $recipeExist->id;
                        $recipesIds .= $recipeExist->id.',';
                        
                        ////exit;
                        // echo $recipe_id.'--'.$recipeExist->recipeid."<br>";
//                         pr($dbFileds);
                        /*
                            if ($recipe_id) {

                                if ($process_type_id == 13) { //check
                                    //Metallization
                                    //echo $recipe_id . '<br>';
                                    if ($recipe_process_type != $process_type_id) {
                                        echo $recipe_id . '---' . $recipe_process_type . '<br>';
                                        $dbFiled = [];
                                        $dbFiled['recipe_process_type'] = $process_type_id;
                                        // pr($dbFiled);
                                        //$this->loadModel('RecipeParameters');
                                        //$this->RecipeParameters->deleteAll(['recipe_id' => $recipe_id]);
                                        //$this->loadModel('RecipeParameterValues');
                                        //$this->RecipeParameterValues->deleteAll(['recipe_id' => $recipe_id]);
                                        //$this->updateRecipeByCsv($recipe_id,$dbFiled);
                                    }
                                    if ($parameter_value = trim($row[12])) { // use 13 in case of final recipe file
                                        //Material
                                        //$this->updateSingleLevelParameterValue(76, $parameter_value, $recipe_id, $process_type_id);
                                    }

    //                                if ($parameter_value = trim($row[8])) {
    //                                    $this->updateSingleLevelParameterValue(40, $parameter_value, $recipe_id, $process_type_id);
    //                                }

                                    if ($parameter_value = utf8_encode(trim($row[11]))) { // use 14 in case of final recipe file
                                        //Thickness
                                        $parameter_value = str_replace('Å', '', $parameter_value);
                                        //$this->updateThicknessParameterValue(77, $parameter_value, $recipe_id, $process_type_id);
                                    }

                                    if ($parameter_value = $row[14]) { // use 15 in case of final recipe file
                                        //Process Type
                                        //$this->updateSingleLevelParameterValue(78, $parameter_value, $recipe_id, $process_type_id);
                                    }

    //                                if ($parameter_value = trim($row[11])) {
    //                                   $this->updateThicknessParameterValue(43, $parameter_value, $recipe_id, $process_type_id);
    //                                }

                                    if ($parameter_value = $row[14]) { // use 16 in case of final recipe file
                                        //Application
                                        //$this->updateSingleLevelParameterValue(79, $parameter_value, $recipe_id, $process_type_id);
                                    }
    //
    //                                if ($parameter_value = $row[16]) {
    //                                    $this->updateThicknessParameterValue(61, $parameter_value, $recipe_id, $process_type_id);
    //                                }
    //
    //                                if ($parameter_value = $row[14]) {
    //                                    $this->updateThicknessParameterValue(45, $parameter_value, $recipe_id, $process_type_id);
    //                                }
    //
                                    $paramIDValue[76] = trim($row[12]);
    //                                $paramIDValue[40] = trim($row[8]);
                                    $paramIDValue[77] = trim($row[11]) ? trim($row[11]) . 'Å' : '';
                                    $paramIDValue[78] = trim($row[14]);
    //                                $paramIDValue[43] = trim($row[11]) ? trim($row[7]) . 'Å' : '';
                                    //$paramIDValue[79] = trim($row[14]);
                                    //pr($paramIDValue);
    //                                $paramIDValue[61] = trim($row[13]) ? trim($row[13]) . 'Å' : '';
    //                                $paramIDValue[45] = trim($row[14]);
                                }

                                if ($process_type_id == 16) { //check
                                    //'Å','nm','µm'  Non DielectricFilms
                                    //echo $recipe_id.'<br>';
                                    if ($recipe_process_type != $process_type_id) {
                                        echo $recipe_id . '---' . $recipe_process_type . '<br>';
                                        $dbFiled = [];
                                        //$this->loadModel('RecipeParameters');
                                        //$this->RecipeParameters->deleteAll(['recipe_id' => $recipe_id]);
                                        //$this->loadModel('RecipeParameterValues');
                                        //$this->RecipeParameterValues->deleteAll(['recipe_id' => $recipe_id]);
                                        $dbFiled['recipe_process_type'] = $process_type_id;
                                        // pr($dbFiled);
                                        //$this->updateRecipeByCsv($recipe_id,$dbFiled);
                                    }
                                    if ($parameter_value = utf8_encode(trim($row[11]))) { // Thickness // use 12 in case of final recipe file
                                        $parameter_value = str_replace('Å', '', $parameter_value);
                                        //$this->updateThicknessParameterValue(55, $parameter_value, $recipe_id, $process_type_id);
                                    }

                                    if ($parameter_value = trim($row[12])) { //Material // use 13 in case of final recipe file
                                        //echo $parameter_value;
                                        //$this->updateSingleLevelParameterValue(56, $parameter_value, $recipe_id, $process_type_id);
                                    }

                                    if ($parameter_value = utf8_encode(trim($row[13]))) { // Temprature // use 14 in case of final recipe file
                                        //echo $parameter_value;
                                        $parameter_value = str_replace('°C', '', $parameter_value);
                                        //$this->updateUnitParameterValue(57, $parameter_value, $recipe_id, $process_type_id, '°C');
                                    }

                                    if ($parameter_value = $row[14]) { // use 15 in case of final recipe file
                                        //echo $parameter_value;
                                        //$this->updateSingleLevelParameterValue(58, $parameter_value, $recipe_id, $process_type_id); 
                                    }
                                    $paramIDValue[55] = trim($row[11]) ? trim($row[11]) . 'Å' : '';
                                    $paramIDValue[56] = trim($row[12]);
                                    $paramIDValue[57] = trim($row[13]) ? trim($row[13]) . '°C' : '';
                                    $paramIDValue[58] = trim($row[14]);
                                }
    //
                                if ($process_type_id == 3) { //check
                                    //'Å','nm','µm'  DielectricFilms
                                    //echo $recipe_id . '<br>';
                                    if ($recipe_process_type != $process_type_id) {
                                        echo $recipe_id . '---' . $recipe_process_type . '<br>';
                                        $dbFiled = [];
                                        $dbFiled['recipe_process_type'] = $process_type_id;
    //                                    $this->loadModel('RecipeParameters');
    //                                    $this->RecipeParameters->deleteAll(['recipe_id' => $recipe_id]);
    //                                    $this->loadModel('RecipeParameterValues');
    //                                    $this->RecipeParameterValues->deleteAll(['recipe_id' => $recipe_id]);
                                        //pr($dbFiled);
                                        //$this->updateRecipeByCsv($recipe_id,$dbFiled);
                                    }
                                    if ($parameter_value = utf8_encode(trim($row[11]))) { // Thickness // use 12 in case of final recipe file
                                        $parameter_value = str_replace('Å', '', $parameter_value);
                                        //Thickness
                                        //$this->updateThicknessParameterValue(8, $parameter_value, $recipe_id, $process_type_id);
                                    }

                                    if ($parameter_value = trim($row[12])) { //Material // use 13 in case of final recipe file
                                        //echo $parameter_value;
                                        //$this->updateSingleLevelParameterValue(9, $parameter_value, $recipe_id, $process_type_id);
                                    }

                                    if ($parameter_value = utf8_encode(trim($row[13]))) {  // Temprature // use 14 in case of final recipe file
                                        //echo $parameter_value;
                                        $parameter_value = str_replace('°C', '', $parameter_value);
                                        //$this->updateUnitParameterValue(10, $parameter_value, $recipe_id, $process_type_id, '°C');
                                    }

                                    if ($parameter_value = $row[14]) { // Process Type // use 15 in case of final recipe file
                                        //echo $parameter_value;
                                        //$this->updateSingleLevelParameterValue(11, $parameter_value, $recipe_id, $process_type_id);
                                    }
                                    $paramIDValue[8] = trim($row[6]) ? trim($row[6]) . 'Å' : '';
                                    $paramIDValue[9] = trim($row[7]);
                                    $paramIDValue[10] = trim($row[8]) ? trim($row[8]) . '°C' : '';
                                    $paramIDValue[11] = trim($row[9]);
                                }
    //
                                if ($process_type_id == 1) { //check
                                    //ChemicalMechanicalProcessing
                                    //echo $recipe_id . '<br>';
                                    if ($recipe_process_type != $process_type_id) {
                                        echo $recipe_id . '---' . $recipe_process_type . '<br>';
                                        $dbFiled = [];
                                        $dbFiled['recipe_process_type'] = $process_type_id;
                                        // pr($dbFiled);
                                        //$this->updateRecipeByCsv($recipe_id,$dbFiled);
                                    }
                                    if ($parameter_value = trim($row[5])) {  // use 13 in case of final recipe file
                                        //$this->updateSingleLevelParameterValue(80, $parameter_value, $recipe_id, $process_type_id);
                                    }

                                    if ($parameter_value = trim($row[7])) { // use 14 in case of final recipe file
                                        //$this->updateSingleLevelParameterValue(81, $parameter_value, $recipe_id, $process_type_id);
                                    }

                                    $paramIDValue[80] = trim($row[5]);
                                    $paramIDValue[81] = trim($row[7]);
                                }
    //
                                if ($process_type_id == 12) { //check
                                    //WetChemicalProcessing
                                   // echo $recipe_id . '<br>';
                                    if ($recipe_process_type != $process_type_id) {
                                        echo $recipe_id . '---' . $recipe_process_type . '<br>';
                                        $dbFiled = [];
                                        $dbFiled['recipe_process_type'] = $process_type_id;
                                        // pr($dbFiled);
                                        //$this->updateRecipeByCsv($recipe_id,$dbFiled);
                                    }
    //                              if ($parameter_value = trim($row[5])) {
    //                                  //$this->updateSingleLevelParameterValue(59, $parameter_value, $recipe_id, $process_type_id);
    //                              }

                                    if ($parameter_value = trim($row[6])) { // use 12 in case of final recipe file
                                        //$this->updateSingleLevelParameterValue(82, $parameter_value, $recipe_id, $process_type_id);
                                    }

                                    if ($parameter_value = trim($row[7])) { // use 13 in case of final recipe file
                                        //$this->updateSingleLevelParameterValue(83, $parameter_value, $recipe_id, $process_type_id);
                                    }

                                    //$paramIDValue[59] = trim($row[5]);
                                    $paramIDValue[82] = trim($row[6]);
                                    $paramIDValue[83] = trim($row[7]);
                                }
    //
    //
    //
                                if ($process_type_id == 4) { //check
                                    // IonImplantation
                                    //echo $recipe_id.'<br>';
                                    if ($recipe_process_type != $process_type_id) {
                                        echo $recipe_id . '---' . $recipe_process_type . '<br>';
                                        $dbFiled = [];
                                        $dbFiled['recipe_process_type'] = $process_type_id;
                                        // pr($dbFiled);
                                        //$this->updateRecipeByCsv($recipe_id,$dbFiled);
                                    } 
                                    if ($parameter_value = trim($row[5])) { // use 13 in case of final recipe file
                                        //$this->updateSingleLevelParameterValue(12, $parameter_value, $recipe_id, $process_type_id);
                                    }

                                    if ($parameter_value = trim($row[6])) { // use 14 in case of final recipe file
                                        //echo $parameter_value.'<br>';
                                        //$this->updateSingleLevelParameterValue(13, $parameter_value, $recipe_id, $process_type_id);
                                    }

                                    if ($parameter_value = trim($row[7])) { // use 15 in case of final recipe file
                                        //$this->updateSingleLevelParameterValue(14, $parameter_value, $recipe_id, $process_type_id);
                                    }

                                    $paramIDValue[12] = trim($row[5]);
                                    $paramIDValue[13] = trim($row[6]);
                                    $paramIDValue[14] = trim($row[7]);
                                }
    //
    //
    //
                                if ($process_type_id == 5) { //check
                                    //Lithography
                                    //echo $recipe_id . '<br>';
                                    if ($recipe_process_type != $process_type_id) {
                                        echo $recipe_id . '---' . $recipe_process_type . '<br>';
                                        $dbFiled = [];
                                        $dbFiled['recipe_process_type'] = $process_type_id;
                                        // pr($dbFiled);
                                        //$this->updateRecipeByCsv($recipe_id,$dbFiled);
                                    }
                                    if ($parameter_value = trim($row[17])) { // use 18 in case of final recipe file
                                        //Coat/Develop Only
                                        //echo $parameter_value;
                                        //$this->updateSingleLevelParameterValue(53, $parameter_value, $recipe_id, $process_type_id);
                                    }
                                    if ($parameter_value = trim($row[11])) { // use 12 in case of final recipe file
                                        echo $parameter_value.'<br>';
                                        //Material
                                        //$this->updateSingleLevelParameterValue(15, $parameter_value, $recipe_id, $process_type_id);
                                    }
                                    if ($parameter_value = trim($row[12])) { // use 13 in case of final recipe file
                                        //echo $parameter_value;
                                        //Thickness
                                        //$this->updateThicknessParameterValue(16, $parameter_value, $recipe_id, $process_type_id);
                                    }


                                    if ($parameter_value = trim($row[13])) { // use 14 in case of final recipe file
                                        //echo $parameter_value;
                                        //Pattern Type
                                        //$this->updateSingleLevelParameterValue(19, $parameter_value, $recipe_id, $process_type_id);
                                    }
                                    if ($parameter_value = trim($row[14])) { // use 15 in case of final recipe file
                                        //echo $parameter_value;
                                        //Reticle
                                        //$this->updateSingleLevelParameterValue(20, $parameter_value, $recipe_id, $process_type_id);
                                    }
                                    if ($parameter_value = trim($row[15])) { // use 16 in case of final recipe file
                                        //echo $parameter_value;
                                        //Level
                                        //$this->updateSingleLevelParameterValue(21, $parameter_value, $recipe_id, $process_type_id);
                                    }
                                    if ($parameter_value = trim($row[16])) { // use 17 in case of final recipe file
                                        //Alignment
                                        //echo $parameter_value;
                                        //$this->updateSingleLevelParameterValue(22, $parameter_value, $recipe_id, $process_type_id);
                                    }
                                    $paramIDValue[53] = trim($row[17]);
                                    $paramIDValue[15] = trim($row[11]);
                                    $paramIDValue[16] = trim($row[12]);

                                    $paramIDValue[19] = trim($row[13]);
                                    $paramIDValue[20] = trim($row[14]);
                                    $paramIDValue[21] = trim($row[15]);
                                    $paramIDValue[22] = trim($row[16]);
                                }
                                //die();
    //
    //
    //
                                if ($process_type_id == 11) { //check
                                    // ReactiveIonEtch
                                    //echo $recipe_id . '<br>';
                                    //echo $recipe_id.'<br>';
                                    if ($recipe_process_type != $process_type_id) {
                                        echo $recipe_id . '---' . $recipe_process_type . '<br>';
                                        $dbFiled = [];
                                        $dbFiled['recipe_process_type'] = $process_type_id;
                                        // pr($dbFiled);
                                        //$this->updateRecipeByCsv($recipe_id,$dbFiled);
                                    }
                                    if ($parameter_value = trim($row[7])) { // use 12 in case of final recipe file
                                        //$this->updateSingleLevelParameterValue(84, $parameter_value, $recipe_id, $process_type_id);
                                    }

                                    if ($parameter_value = trim($row[8])) { // use 13 in case of final recipe file
                                        //$this->updateSingleLevelParameterValue(85, $parameter_value, $recipe_id, $process_type_id);
                                    }

                                    if ($parameter_value = trim($row[9])) { // use 14 in case of final recipe file
                                        //$this->updateSingleLevelParameterValue(86, $parameter_value, $recipe_id, $process_type_id);
                                    }

                                    $paramIDValue[84] = trim($row[7]);
                                    $paramIDValue[85] = trim($row[8]);
                                    $paramIDValue[86] = trim($row[9]);
                                }
    //
                                if ($process_type_id == 6) { //check
                                    //Measurment
                                    //echo $recipe_id.'<br>';
                                    if ($recipe_process_type != $process_type_id) {
                                        echo $recipe_id . '---' . $recipe_process_type . '<br>';
                                        $dbFiled = [];
                                        $dbFiled['recipe_process_type'] = $process_type_id;
                                        // pr($dbFiled);
                                        //$this->updateRecipeByCsv($recipe_id,$dbFiled);
                                    }
                                    if ($parameter_value = trim($row[5])) { // use 13 in case of final recipe file
                                        //echo $recipe_id.'<br>';
                                        //$this->updateSingleLevelParameterValue(23, $parameter_value, $recipe_id, $process_type_id);
                                    }

                                    $paramIDValue[23] = trim($row[5]);
                                }



                                if ($process_type_id == 2) { //check
                                    //Anneal
                                    //echo "annral";
                                    //echo $recipe_id . '<br>';
                                    if ($recipe_process_type != $process_type_id) {
                                        //echo 'Processtype change'.'--'.$recipe_id . '---' . $recipe_process_type . '<br>';
                                        $dbFiled = [];
                                        $dbFiled['recipe_process_type'] = $process_type_id;
                                        // pr($dbFiled);
                                        //$this->updateRecipeByCsv($recipe_id,$dbFiled);
                                    }
                                    if ($parameter_value = trim($row[6])) { // use 11 in case of final recipe file
                                        //echo"anneal";
                                        //$this->updateUnitParameterValue(5, $parameter_value, $recipe_id, $process_type_id, 'Minutes');
                                    }
                                    if ($parameter_value = trim($row[7])) { // use 12 in case of final recipe file
                                        // $this->updateUnitParameterValue(6, $parameter_value, $recipe_id, $process_type_id, '°C');
                                    }

                                    if ($parameter_value = trim($row[8])) { // use 13 in case of final recipe file
                                        //$this->updateSingleLevelParameterValue(7, $parameter_value, $recipe_id, $process_type_id);
                                    }

                                    $paramIDValue[5] = trim($row[6]) ? trim($row[6]) . 'Minutes' : ''; //change row columne here too
                                    $paramIDValue[6] = trim($row[7]) ? trim($row[7]) . '°C' : ''; //change row columne here too
                                    $paramIDValue[7] = trim($row[8]); //change row columne here too
                                }
                                //pr($paramIDValue);
                                //$this->updateProcessParameter($recipe_id, $process_type_id, $paramIDValue,$dbFileds['recipe_name']);
                            } else {
                                //pr($row);
                            }
                            */
                            $rowdata++;
                       
                    }//End of if recipe already exist
                    else {

                        echo "recipe not exist-----" . $dbFileds['recipeid'] . " </br>";
                        //pr($dbFileds);
                    }
                }
                //echo $recipesIds;
                fclose($handle);
                //echo "Count:-" . $rowdata;
            }

            exit;
        }
    }
    
    public function updateRecipeByCsv($recipe_id, $dbFileds) {
        //die();
        //$this->loadModel('Recipes');
        //pr($dbFileds);
        $Recipes = $this->Recipes->get($recipe_id);
        $Recipes = $this->Recipes->patchEntity($Recipes, $dbFileds, ['validate' => 'Update']);
        //pr($Recipes);
        //die();
        if ($this->Recipes->save($Recipes)) {
            echo "success,";
        } else {
            echo "failed";
        };
    }
    public function updateRecipeParams($recipeid=594)
    {
        $arrayval = array(
            12=>array(515,536),
            13=>array(516,529),
            14=>array(533)
        );
        $this->loadModel('RecipeParameters');
        $this->loadModel('RecipeParameterValues');
        $this->RecipeParameters->deleteAll(['recipe_id' => $recipeid]);
        $this->RecipeParameterValues->deleteAll(['recipe_id' => $recipeid]);
        foreach($arrayval as $key=>$val)
        {
            if(!empty($val) && !empty($key))
            {
                
                $recp_param = $this->RecipeParameters->newEntity();
                $recipe_parameter = $this->RecipeParameters->patchEntity($recp_param, $this->request->getData());
                $recipe_parameter->recipe_id = $recipeid;
                $recipe_parameter->process_parameter_id = $key;
                $recipe_parameter->created_by = 3;
                $recipe_parameter->process_type_id = 4;
                //debug($tool_equivalent_add); die;
                $update_recipe = $this->RecipeParameters->save($recipe_parameter);
                   
                for($i=0;$i<count($val);$i++){
                         $recp_param_value = $this->RecipeParameterValues->newEntity();
                         $recipe_parameter_val = $this->RecipeParameterValues->patchEntity($recp_param_value, $this->request->getData());
                         $recipe_parameter_val->recipe_id = $recipeid;
                         $recipe_parameter_val->process_type_id = 4;
                         $recipe_parameter_val->process_parameter_id = $key;
                         $recipe_parameter_val->process_parameter_value_id = $val[$i];
                         $recipe_parameter_val->created_by = 3;
                         $update_recipe_values = $this->RecipeParameterValues->save($recipe_parameter_val);
                 }
            }
        }
    }
    
    public function changeRecipeNameNew($process_type = null)
    {
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $userid = $this->Auth->user('id');
        $count = 0;
        if(!empty($process_type))
        {
            $recipelist = $this->Recipes->find()->contain('Tools')->where(['Recipes.status' => 0,'recipe_process_type' => $process_type])->hydrate(false)->toArray();
            //echo count($recipelist);
            //pr($recipelist); 
            foreach($recipelist as $data)
            { 
             
                $toolName = "";
                if(isset($data['tool']['tool_name'])){
                    $toolName = $data['tool']['tool_name'];
                }
                //echo $toolName;
                $recipe_name = $this->updateRecipeNameNew($data['id'],$process_type,$toolName);
                if(!empty($recipe_name)){
                    $recipe = $this->Recipes->get($data['id'], [
                        'contain' => []
                    ]);
                    $recipe = $this->Recipes->patchEntity($recipe, $this->request->getData());
                    $recipe->recipe_name = $recipe_name;
                    //$recipe->modified_by = $userid;
                    $recipe_save = $this->Recipes->save($recipe);
//                    if($recipe_save){
//                        echo "Done<br>";
//                    }
//                  $modelArray = array('RecipeParameters','RecipeParameterValues','RecipeDependentIds');
//                  $historyData = $this->History->fetchHistoryData('Recipes',$data['id'],'id',$modelArray);
//                  if($historyData){
//                      $this->History->saveHistoryDatas($data['id'],$historyData,'RecipeHistory','recipe_id','recipe_parameters','recipe_parameter_values','recipe_dependent_ids','RecipeParameterHistory','RecipeParameterValueHistory','RecipeDependentIdHistory');
//                  }
                    $count++;
                }
            }
        }
        echo $count;
        die;
    }
    
    public function updateRecipeNameNew($recipeid = null,$processtype = null,$toolName = null)
    {
          /***/
        //$recipeid = 1513;
        if(!empty($recipeid) && !empty($processtype)){
            $paramsadd = $this->processParamsGets($processtype);
            //pr($paramsadd);
            $prvals = $this->getRecipesParametersValuesData($recipeid);
            //pr($prvals);
            $this->loadModel('ProcessParameterValues');
            $this->loadModel('ProcessParameters');
            $this->loadModel('ProcessType');
            $ptype = $this->ProcessType->get($processtype);
            $this->loadModel('MeasurementTypeValues');
            $this->loadModel('Tools');
            $prvals1 = array();
            $rec_name = array();
            $recpsname = '';
            $recipe_process_type = 0;
            if(!empty($paramsadd) && isset($paramsadd)){
                foreach($paramsadd as $params1)
                {
                    $parameterdatas = $this->ProcessParameters->get($params1);
                    //pr($parameterdatas);
                    //die();
                    if($parameterdatas->include_in_recipe == 1)
                    {
                       if(!empty($prvals) && isset($prvals)){

                            foreach($prvals as $vals1)
                            {
                                $first_elemt = explode(",",$vals1);
                                //pr($first_elemt);
                                if($first_elemt[0] == $params1)
                                {
                                    $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                    if($parameterdatas->parameter_name == "Thickness" && $resval1->measurement_unit == "nm"){
                                        
                                        //pr($resval1);
                                       if(!empty($resval1->common_measurement) && ($resval1->common_measurement != 0))
                                       {
                                            $resultformeasure = $this->ProcessParameterValues->find()->where(['common_measurement' => $resval1->common_measurement,'measurement_unit'=> 'nm']);
                                            $result = $resultformeasure->hydrate(false)->toArray(); 
                                            if(!empty($result) && (count($result) > 0))
                                            {
                                                foreach($result as $data)
                                                {
                                                    $rec_name[$parameterdatas->parameter_name][] = $data['parameter_value']."".$data['measurement_unit'];
                                                    $prvals1[] = $data['process_parameter_id'].",".$data['id'];
                                                }
                                            }
                                       }
                                       else
                                       {

                                            $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                            if(!empty($resval1->parameter_value))
                                            {
                                                if(!empty($resval1->measurement_unit))
                                                {
                                                    $rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value."".$resval1->measurement_unit;
                                                    //echo $first_elemt[0].",".$first_elemt[1].",".$resval1->measurement_unit;
                                                    //$prvals1 = $this->getRelatedMeasurement($first_elemt[0],$resval1->parameter_value,$resval1->measurement_unit,$prvals1);
                                                    //$prvals1[] = $returndata;
                                                }
                                                else
                                                {
                                                    $rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value;
                                                    $prvals1[] = $resval1->process_parameter_id.",".$resval1->id;
                                                }  
                                            }
                                       }
                                        
                                        
                                    }

                                    if($parameterdatas->parameter_name != "Thickness" ){
                                        
                                       //pr($resval1);
                                       if(!empty($resval1->common_measurement) && ($resval1->common_measurement != 0))
                                       {
                                           $resultformeasure = $this->ProcessParameterValues->find()->where(['common_measurement' => $resval1->common_measurement]);
                                            $result = $resultformeasure->hydrate(false)->toArray(); 
                                            if(!empty($result) && (count($result) > 0))
                                            {
                                                foreach($result as $data)
                                                {
                                                    $rec_name[$parameterdatas->parameter_name][] = $data['parameter_value']."".$data['measurement_unit'];
                                                    $prvals1[] = $data['process_parameter_id'].",".$data['id'];
                                                }
                                            }
                                       }
                                       else
                                       {

                                            $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                            if(!empty($resval1->parameter_value))
                                            {
                                                if(!empty($resval1->measurement_unit))
                                                {
                                                    $rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value."".$resval1->measurement_unit;
                                                    //echo $first_elemt[0].",".$first_elemt[1].",".$resval1->measurement_unit;
                                                    //$prvals1 = $this->getRelatedMeasurement($first_elemt[0],$resval1->parameter_value,$resval1->measurement_unit,$prvals1);
                                                    //$prvals1[] = $returndata;
                                                }
                                                else
                                                {
                                                    $rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value;
                                                    $prvals1[] = $resval1->process_parameter_id.",".$resval1->id;
                                                }  
                                            }
                                       }
                                        
                                    }
                                }else{
                                    if(!isset($rec_name[$parameterdatas->parameter_name])){
                                        $recipe_name_order = Configure::read('recipe_name_order_'.$processtype);
                                        if($recipe_name_order){
                                            //$rec_name[$parameterdatas->parameter_name][] = "NOT";
                                        }
                                    }
                                }
                            }
                       }
                      /*if(!empty($newparamsval) && isset($newparamsval)){
                           foreach($newparamsval as $key => $value)
                           {
                               if($key == $params1 && !empty($key))
                               {
                                   foreach($value as $ky=>$parval)
                                   {

                                       if(!empty($measurement) && !empty($measurement[$key]) && !empty($parval))
                                       {
                                           if(!empty($measurement[$key][$ky])){
                                           $measuretypeval =  $this->MeasurementTypeValues->get($measurement[$key][$ky]); 
                                                if(!empty($measuretypeval->measurement_unit)){
                                                    $parval = $parval."".$measuretypeval->measurement_unit;                                       
                                                }
                                           }
                                       }
                                       $rec_name[] = $parval;
                                   }
                               }
                           }              
                       }*/
                    }

                }
            }
            //pr($rec_name);
            
            $process_type_include_in_naming_convention = Configure::read('process_type_include_in_naming_convention');            
            
            if(!in_array($processtype, $process_type_include_in_naming_convention)){
                $newRecipeArray = array();
                if($rec_name > 0){
                    foreach($rec_name as $key => $recName){
                        $newRecipeArray[$key] = implode(", ",$recName);
                        //$newRecipeArray
                    }
                    $recpsname = implode(", ",$newRecipeArray);
                    //$filter_arr = (in_array($recipe_process_type,array(3,16))) ? array_reverse(array_filter($rec_name)) : array_filter($rec_name);
                    //$recpsname = implode(", ",$rec_name);
                }
                if(!empty($ptype->process_type) && !empty($recpsname)){
                    $recpsname = $recpsname."-".$ptype->process_type;
                }
                else{
                    $recpsname = $ptype->process_type;
                }
            }else{
                if($rec_name > 0){
                    $rec_name = $this->recipeNameOrder($rec_name,$processtype,$toolName);
                }                
                if($rec_name){
                    $recpsname = implode(", ",$rec_name);
                }
                if(empty($recpsname)){
                    $recpsname = $ptype->process_type;
                }
            }
            //pr($rec_name);
            //die();
            //echo $recipeid.'<------->'.$recpsname."<br>";
            return $recpsname;
        }
        else
        {
            return "";
        }
    }
    
    public function recipeNameOrder($rec_name = null,$processtype = null,$toolName = null){
        if(!empty($rec_name) && !empty($processtype)){
            //pr($rec_name);
            $recipe_name_order = Configure::read('recipe_name_order_'.$processtype);
            if($recipe_name_order){
                //pr($rec_name);
                $properOrderedArray = array_replace(array_flip($recipe_name_order), $rec_name);
                //pr($properOrderedArray);
                $newArray = [];
                $newArrays = [];
                
                foreach($properOrderedArray as $key => $value){
//                    if($value == "NOT"){
//                        unset($properOrderedArray[$key]);
//                    }
                    if(!is_array($value)){
                        unset($properOrderedArray[$key]);
                    }else if($key == "Material"){
                        foreach($value as $k=>$val){
                            if(isset($properOrderedArray['Thickness'])){
                                if(isset($properOrderedArray['Thickness'][$k])){
                                    $newArrays[$k] =  $val.','.$properOrderedArray['Thickness'][$k];
                                }else{
                                    $newArrays[$k] =  $val;
                                }                                
                            }else{
                                $newArrays[$k] =  $val;
                            }
                            
                        }
                        if(!empty($newArrays)){
                           $newArrays =  implode(',',$newArrays);
                           $newArray[$key] = $newArrays; 
                        }
                    }else{
                        if($key == "Thickness"){
                            if(!isset($newArray['Material'])){
                                $newArray[$key] =  $value[0];
                            }
                        }else{
                            $new =  implode(',',$value);
                            $newArray[$key] =  $new;
                        }
                        
                    }
                    
//                    if(!in_array($key, $recipe_name_order)){
//                       unset($newArray[$key]);
//                    }
                }
                 //pr($properOrderedArray);
                //pr($newArray);
//                if (($key = array_search('NOT', $properOrderedArray,false)) !== false) {
//                    unset($properOrderedArray[$key]);
//                }
                $rec_name = $newArray;
            }
        }
        
        if(!empty($processtype) && in_array($processtype,array(5))){
            if(isset($rec_name['Alignment']) && trim($rec_name['Alignment']) == "NONE"){
                $rec_name['Alignment'] = "Flopdown";
            }else if(isset($rec_name['Alignment'])){
                unset($rec_name['Alignment']);
            }
            
        }
        
        if(!empty($processtype) && in_array($processtype,array(2))){
            $rec_name['fixed_text'] = "Anneal";
        }
        
        if( $toolName && !empty($processtype) && in_array($processtype,array(3,16,6,1,13))){
            $rec_name['tool_name'] = $toolName;
        }
        if(!empty($processtype) && in_array($processtype,array(13))){
            $rec_name['fixed_text'] = "Metal";
        }
        
        if(!empty($processtype) && in_array($processtype,array(1))){
            $rec_name['fixed_text'] = "CMP";
        }
        if(!empty($processtype) && in_array($processtype,array(11))){
            $rec_name['fixed_text'] = "Etch";
        }
        
        return $rec_name;
    }
    
    public function importData(){	
        $user = $this->Auth->user();
        $user_main_role_id = $this->request->session()->read('user_main_role_id');
        $user_role_id = $user_main_role_id;
        $access = Configure::read('import_menu_access');
        if (!in_array($user_role_id, $access)) {
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(['action' => 'index']);
        }
        $current_user_id = $this->Auth->user('id');
        $import_folder = 'recipes';
        $Data_to_insert = [];
        $Data_to_update = [];
        $sheetData = [];
        $head_data = [];
        $error = 0;
        $headError = 0;
        $err1 = "";
        $success = 0;
        $headingCount = 14;
        $japan_id = Configure::read('japan_id');
        $logical_recipe_id =  Configure::read('logical_recipe_id');
        $this->loadModel('ProcessType');
        $this->loadModel('Departments');
        $this->loadModel('Tools');
        $businessUnitId = $this->Auth->user('business_unit');
        $processType = $this->ProcessType->find('list',['keyField' => 'id','valueField'=>'process_type'])->where(['ProcessType.status =' => 0])->order(['ProcessType.process_type' => 'asc']);
        $processTypes = $this->ProcessType->find('all')->select(['id','site_id','process_type'=>'lower(process_type)'])->where(['ProcessType.status =' => 0])->order(['ProcessType.process_type' => 'asc'])->hydrate(false)->toArray(); 
        $this->loadModel('BusinessUnits');
        $sites = $this->BusinessUnits->find()->select(['Sites.id','Sites.currency_symbol'])->contain(['Sites'])->where(['BusinessUnits.id' => $businessUnitId])->hydrate(false)->first();
        $selectedSites = '';
        if(!empty($sites)){
            $selectedSites = $sites['site']['id'];
        }
        if ($this->request->is('post')) {
          
            $connection = ConnectionManager::get('default');
            try{
                $posted_data = $this->request->data();
                
                if(!empty($posted_data)){     
                    
                    $selected_process_type = $posted_data['select_process_type'];
                    $selected_site = $posted_data['site_id'];
                    //$selected_site = 'all';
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

                            $headings =  $sheetData[0]; 
    
                                $head_data = (!empty($sheetData))?array_shift($sheetData):[];
    
                                if(!empty($head_data)){
                                    $head_data = array_filter($head_data, function($value) { return !is_null(trim($value)) && trim($value) !== ''; });
                                }

                            //$head_data = (!empty($sheetData))?array_shift($sheetData):[];
                            $headCount = (!empty($head_data))?count($head_data):0; 
                                                    
                            if(!empty($sheetData)){ /** Checking if uploaded sheet empty */
                                $all_sites = $this->Sites->find('all')->select(['id','site_name'=>'lower(site_name)'])->where(['status'=>0])->hydrate(false)->toArray(); 
                                $imported_process_area = isset($sheetData[0][13])?$sheetData[0][13]:null; 

                                /** get imported site */
                                $imported_site = isset($sheetData[0][0])?$sheetData[0][0]:null;
                                $imported_site_id = $this->searchArray($all_sites,['site_name'=>$imported_site]);
                                $site_id = (!empty($imported_site_id))?$imported_site_id[0]['id']:0;

                                /** get the process area id of particular site */
                                //$imported_process_area_id = $this->searchArray($processTypes,['site_id'=>$site_id,'process_type'=>$imported_process_area]);

                                $imported_process_area_id = $this->searchArray($processTypes,['process_type'=>$imported_process_area]);
                                $process_area_id = (!empty($imported_process_area_id))?$imported_process_area_id[0]['id']:0;
                                $prev_toolid = 0;
                                /** getting the process parameters from process area id */
                                if($process_area_id) { 
                                    $process_parameter = $this->getProcessParam($process_area_id);
                                    $param_count = count($process_parameter);
                                    if($param_count > 0) {
                                       $headingCount = $headingCount + $param_count; 
                                    }
                                }
                                // echo $selected_process_type;
                                // echo "<pre>";
                                // echo $process_area_id;
                                if($selected_process_type != $process_area_id) {
                                    throw new Exception("Selected Process Area does not match with the Process Area in the File");                                                                
                                }
                                else {
                                    $headCount1 = $headCount;
                                    if($headCount!= $headingCount){
                                        for($i = $headCount ; $i > $headingCount - 1; $i--) {
                                            if(empty(trim($head_data[$i]))){
                                            unset($head_data[$i]);
                                            continue;
                                            }
                                        } 
                                        $headCount1 = (!empty($head_data))?count($head_data):0; 
                                    }                                    
                                    
                                    if($headCount1!= $headingCount){
                                        throw new Exception("Invalid file template");                                        
                                    } else{
                                             
                                            for($i = 14; $i < $headingCount; $i++) {
                                                $param_name = trim($headings[$i]);
                                                $param_name = str_replace("(Optional)","",$headings[$i]);
                                                    /** getting process parameter id */
                                                $checkParamId = $this->searchArray($process_parameter,['parameter_name'=>$param_name]);
                                                $process_param_id = (!empty($checkParamId))?$checkParamId[0]['id']:0;
                                                $err1 .= ($process_param_id == 0) ? 'Invalid Process Parameter "'.$headings[$i].'", ': "";
                                                
                                            }
                                            if(trim($err1) != "") {
                                                $headError++;
                                               // $this->Flash->error(__($err1));
                                            }
                                            
                                            $this->loadModel('ProcessParameterValues');
                                            
                                        foreach($sheetData as $k=>$v){
                                           //  print_r(); exit;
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
                                            $parameter = array();
                                            $parameter_value = array();
                                            $process_params_vals = array();
                                            // with id
                                            /*$id = (isset($v[0]) && trim($v[0])!='')?trim($v[0]):null;
                                            $site_name = (isset($v[1]) && trim($v[1])!='')?trim($v[1]):null;
                                            $recipe_name = (isset($v[2]) && trim($v[2])!='')?trim($v[2]):null;
                                            $logical_recipe = (isset($v[3]) && trim($v[3])!='')?trim($v[3]):null;
                                            $pd_id = (isset($v[4]) && trim($v[4])!='')?strtolower(trim($v[4])):null;

                                            $tool_hex_id = (isset($v[5]) && trim($v[5])!='')?trim($v[5]):null;
                                            $tool_name = (isset($v[6]) && trim($v[6])!='')?trim($v[6]):null;
                                            $recipe_type = (isset($v[7]) && trim($v[7])!='')?trim($v[7]):null;
                                            $virtual_recipe = (isset($v[8]) && trim($v[8])!='')?strtolower(trim($v[8])):null;
                                            $main_pdid = (isset($v[9]) && trim($v[9])!='')?trim($v[9]):'';
                                            $process_step = (isset($v[10]) && trim($v[10])!='')?trim($v[10]):'';
                                            $work_order = (isset($v[11]) && trim($v[11])!='')?trim($v[11]):'';
                                            $cost = (isset($v[12]) && trim($v[12])!='')?trim($v[12]):null;
                                            $processArea = (isset($v[13]) && trim($v[13])!='')?trim($v[13]):null;
                                            */
                                            // without id
                                             $id = null;
                                            $site_name = (isset($v[0]) && trim($v[0])!='')?trim($v[0]):null;
                                            $recipe_name = (isset($v[1]) && trim($v[1])!='')?trim($v[1]):null;
                                            $logical_recipe = (isset($v[2]) && trim($v[2])!='')?trim($v[2]):null;
                                            $pd_id = (isset($v[3]) && trim($v[3])!='')?trim($v[3]):null;
                                            $tool_hex_id = (isset($v[4]) && trim($v[4])!='')?strtolower(trim($v[4])):null;

                                            $tool_name = (isset($v[5]) && trim($v[5])!='')?trim($v[5]):null;
                                            $recipe_type = (isset($v[6]) && trim($v[6])!='')?trim($v[6]):null;
                                            $virtual_recipe = (isset($v[7]) && trim($v[7])!='')?trim($v[7]):null;
                                            $main_pdid = (isset($v[8]) && trim($v[8])!='')?trim($v[8]):null;
                                            $process_step = (isset($v[9]) && trim($v[9])!='')?trim($v[9]):'';
                                            $work_order = (isset($v[10]) && trim($v[10])!='')?trim($v[10]):'';
                                            $processcount = (isset($v[11]) && trim($v[11])!='')?trim($v[11]):'';  // # Of Process
                                            $cost = (isset($v[12]) && trim($v[12])!='')?trim($v[12]):'';
                                            $processArea = (isset($v[13]) && trim($v[13])!='')?trim($v[13]):null;
                                            //$processArea = (isset($v[13]) && trim($v[13])!='')?trim($v[13]):null;
                                            
                                            //echo $v[11];
                                            $err .= ($processArea != $imported_process_area)?'Invalid Process Area, ':'';

                                            /** Validating Data */										
                                            $err .= (is_null($site_name))?'Site is required, ':'';

                                            $err .= (is_null($processArea))?'Process Area is required, ':'';
                                            // $err .= (is_null($virtual_recipe))?'Virtual Recipe is required, ':'';
                                            if(is_null($virtual_recipe)) {
                                                $virtual_recipe = 'no';
                                            }
                                            $virtual_value = (!is_null($virtual_recipe) && $virtual_recipe == 'yes') ? 1:0;
                                            $multiLayer = 0;
                                            //$processcount = '';
                                            if($processcount != ''){
                                                $processcount = $processcount;
                                                $multiLayer = 1;
                                                if (Configure::read('number_process_recipies') == 0){
                                                    if(!empty($tool_hex_id)){
                                                        if($tool_hex_id == 'MTF501' || $tool_hex_id ==  'MTF501a'){
                                                            $err .= ($processcount % 2 == 1)?'# of process cannot be Odd number, if Tool Hex Id is MTF501 or MTF501a., ':'';
                                                        }
                                                    }
                                                }
                                            }
                                            
                                            /** validations Site wise */
                                            $checkSiteId = $this->searchArray($all_sites,['site_name'=>$site_name]);

                                            $err .= (count($checkSiteId)==0)?'Invalid site name, ':'';	
                                            $site_id = (!empty($checkSiteId))?$checkSiteId[0]['id']:0; 

                                            if($selected_site != "all" && $selected_site !== '') {
                                                $err .= ($selected_site != $site_id)?'Recipe belong to different site, ':'';
                                            }
                                            if(in_array($site_id, $japan_id)){
                                                $err .= (is_null($recipe_name))?'Recipe name is required, ':'';
                                                $err .= (is_null($tool_name))?'Tool name is required, ':'';
                                                if(strtolower($virtual_recipe) == 'no'){
                                                /** validating tool name acc. to site  */
                                                //$tool = $this->Recipes->Tools->find('all')->select(['id','tool_name'])->where(['Tools.site_id IN' => $japan_id,'FIND_IN_SET(\''. $process_area_id .'\',Tools.process_type_id)','Tools.status !=' => 2,'for_virtual' => 0])->order(['Tools.tool_name' => 'asc'])->hydrate(false)->toArray(); 
                                                $tool = $this->Recipes->Tools->find('all')->select(['id','tool_name'])->where(['Tools.site_id' => $site_id,'FIND_IN_SET(\''. $process_area_id .'\',Tools.process_type_id)','Tools.status !=' => 2,'for_virtual' => 0])->order(['Tools.tool_name' => 'asc'])->hydrate(false)->toArray();
                                                }
                                                else {
                                                    $tool = $this->Tools->find('all', ['conditions' => ['Tools.status !=' => 2,'for_virtual' => 1],'order' => ['Tools.hex_id' => 'asc']]);
                                                }
                                                if(!is_null($tool_name)){
                                                    if(strtolower($virtual_recipe) == 'yes'){
                                                        $err .= ($tool_name != 'Multi') ? 'Invalid Tool Name For Virtual Recipe':'';  
                                                      }	

                                                    $checkToolName = $this->searchArray($tool,['tool_name'=>$tool_name]);
                                                    $err .= (count($checkToolName)==0)?'Invalid Tool Name, ':'';
                                                    $tool_id  = (!empty($checkToolName))?$checkToolName[0]['id']:0; 


                                                }
                                            } 
                                            else {
                                                $err .= (is_null($tool_hex_id))?'Tool Hex Id is required, ':'';
                                                if(strtolower($virtual_recipe) == 'no'){
                                                    $err .= (is_null($pd_id))?'PD Id is required, ':'';
                                                    if(is_null($id)) {
                                                        //$err .= (!is_null($recipe_name))?'Recipe name cannot be added for this Site, ':'';
                                                    }
                                                }
                                                else{
                                                    $err .= (is_null($recipe_name))?'Recipe name is required, ':'';
                                                }
                                                // if(is_null($id)) {
                                                //     $err .= (!is_null($recipe_name))?'Recipe name cannot be added for this Site, ':'';
                                                // }
                                                // else {
                                                //   //  $err .= (is_null($recipe_name))?'Please enter existing recipe name, ':'';
                                                // }

                                                /** validating tool hex id acc. to site  */
                                                if(strtolower($virtual_recipe) == 'no'){
                                                    //$tool = $this->Recipes->Tools->find('all')->select(['id','hex_id'])->where(['Tools.site_id NOT IN' => $japan_id,'FIND_IN_SET(\''. $process_area_id .'\',Tools.process_type_id)','for_virtual' => 0])->order(['hex_id' => "ASC"])->hydrate(false)->toArray();
                                                    $tool = $this->Recipes->Tools->find('all')->select(['id','hex_id'])->where(['Tools.site_id' => $site_id,'Tools.status !=' => 2,'FIND_IN_SET(\''. $process_area_id .'\',Tools.process_type_id)','for_virtual' => 0])->order(['hex_id' => "ASC"])->hydrate(false)->toArray();
                                                }
                                                else {
                                                    $tool = $this->Tools->find('all', ['conditions' => ['Tools.status !=' => 2,'for_virtual' => 1],'order' => ['Tools.hex_id' => 'asc']]);
                                                }
                                                //  print_r($tool_hex_id); 
                                                if(!is_null($tool_hex_id)){
                                                    if($virtual_recipe == 'yes'){
                                                        $err .= ($tool_hex_id != 'Multi') ? 'Invalid hex id for Virtual Recipe, ':'';  
                                                    }
                                                    $checkToolHexId = $this->searchArray($tool,['hex_id'=>$tool_hex_id]);
                                                    //print_r($checkToolHexId);
                                                    $err .= (count($checkToolHexId)==0)?'Invalid Tool HexId, ':'';
                                                    $tool_id  = (!empty($checkToolHexId))?$checkToolHexId[0]['id']:0; 

                                                }
                                            }
                                            
                                            $tools = $this->Tools->find('all')->select(['tool_type','department_id'])->where(['id' => $tool_id])->hydrate(false)->first();
                                            $deptId = $tools['department_id'];
                                            $tool_type = $tools['tool_type'];
                                            $tool_type_name = ($tool_type == 0) ? "FEOL" : ($tool_type == 1 ?  "BEOL" : "BOTH");
                                            if(is_null($id)){
                                                if($tool_type != 2) {
                                                    //$err .= ($recipe_type != null) ? 'Cannot add recipe type':''; 
                                                    $recipe_type_value = 2;
                                                }
                                            }
                                            $recipe_type_value = ($recipe_type == "FEOL") ? 0 : ($recipe_type == "BEOL" ?  1 : 2);
                                            if($virtual_recipe == 'yes'){

                                                $err .= (is_null($recipe_name))?'Recipe name is required, ':'';
                                                $err .= (is_null($cost))?'Cost  is required, ':'';	
                                                $err .= (!is_numeric($cost))?'Only numeric value allowed in cost, ':'';
                                                    $err .= ($cost < 0)?'Only positive numbers are allowed in cost, ':'';
                                            } 
                                            else {
                                                if (is_null($id) || $id >  $logical_recipe_id) {
                                                    $err .= (is_null($logical_recipe))?'Logical Recipe is required, ':'';
                                                    $checkDuplicate = $this->searchArray($sheetData,[2=>$logical_recipe]);
                                                    $err .= (count($checkDuplicate)>1)?'Duplicate logical recipe in sheet, ':'';
                                                }
                                                $cost =  0;

                                            }
                                            
                                           
//                                           if(!is_null($id)){
//                                                $checkDuplicate = $this->searchArray($sheetData,[0=>$id]);
//                                                $err .= (count($checkDuplicate)>1)?'Duplicate ID in sheet, ':''; 
//
//                                                /** find existing tool id */
//                                                $check_prev_tool = $this->Recipes->find('all')->select(['id','tool_id','recipe_type'])->where(['id'=>$id])->hydrate(false)->toArray();
//                                                $prev_toolid = (!empty($check_prev_tool))?$check_prev_tool[0]['tool_id']:0;
//                                               // $recipe_type = $check_prev_tool[0]['recipe_type'];
//                                                $recipe_type_name = ($check_prev_tool[0]['recipe_type'] == 0) ? "FEOL" : ($check_prev_tool[0]['recipe_type'] == 1 ?  "BEOL" : "BOTH");
//                                                //echo   $recipe_type_name; 
//                                                // echo $tool_type_name; exit;
//                                                if ($recipe_type_name != $recipe_type) {
//                                                    if($virtual_recipe == 'no'){
//                                                       if($tool_type != 2) {
//                                                           $err .= ($recipe_type_name !=  $tool_type_name) ? 'Cannot change  recipe type':''; 
//                                                       }	
//                                                    }
//                                                }
//                                            }

                                            $checkNameInDB = 1;
//                                            if(!is_null($id)){
//                                                $check_record = $this->Recipes->find('all')->select(['id'])->where(['status'=>0,'id'=>$id])->hydrate(false)->toArray();  
//                                                $err .= (empty($check_record))?'Invalid ID, ':'';
//                                                $checkNameInDB = (empty($check_record))?0:1;
//                                            }
                                            if($checkNameInDB==1){                                     
                                                $check_record = $this->Recipes->find('all')->select(['id'])->where(['recipeid'=>$logical_recipe,'recipe_process_type' => $process_area_id,'status'=>0,'id >' =>  $logical_recipe_id])->hydrate(false)->toArray();  
                                                if(!empty($check_record)){
                                                    $id = $check_record[0]['id'];
//                                                    if (strtolower($virtual_recipe) == 'no'){
//                                                       $err .= ($check_record[0]['id']!=(int)$id)?'Logical Recipe already exist in DB, ':'';
//                                                    }
//                                                    else {
//                                                        $logical_recipe = "";
//                                                    }
                                                }
                                            } 
                                            if(trim($err)!=''){
                                                $error++; 
                                                $err = rtrim($err,', ');                                                
                                            }
                                            $sheetData[$k]['errors'] = $err;

                                            /** process parameters import work */
                                            if($headCount > 14){
                                              // print_r($process_parameter); exit;
                                                for($i = 14; $i < $headCount; $i++) {
                                                    
                                                    $process_param_val = (isset($v[$i]) && trim($v[$i])!='')?trim($v[$i]):null;
                                                    if(!(is_null($process_param_val))) {    

                                                            /** getting process parameter id */
                                                        $checkParamId = $this->searchArray($process_parameter,['parameter_name'=>$head_data[$i]]);
                                                        $process_param_id = (!empty($checkParamId))?$checkParamId[0]['id']:0;
                                                        array_push($parameter,$process_param_id);

                                                        /** getting process parameter values id */
                                                        $this->loadModel('ProcessParameterValues');
                                                        $params_value = $this->ProcessParameterValues->find('all')->select(['id','process_parameter_id','parameter_value'])->where(['process_parameter_id' => $process_param_id])->order(['ProcessParameterValues.parameter_value'=>'asc'])->hydrate(false)->toArray();

                                                        $importedParamValues = explode(',', $process_param_val);
                                                        
                                                        foreach($importedParamValues as $importedParamValue){
                                                                 $checkParamVal = $this->searchArray($params_value,['parameter_value'=>$importedParamValue]);
                                                                 if(!empty($checkParamVal)) {
                                                                     $checkParamValId = $checkParamVal[0]['id'];
                                                                     $param_and_value = $process_param_id.','. $checkParamValId;
                                                                     array_push($parameter_value, $param_and_value);
                                                                 }
                                                                 else {
                                                                     $process_params_vals[$process_param_id][] = $importedParamValue;

                                                                 }
                                                             }
                                                    }
                                                } 
                                            }  
                                          // echo"<pre>"; print_r($process_params_vals); exit; 
                                            /** //Validating Data */


                                           // print_r($deptId); exit;

                                            /** Setting data array  */ 
                                            
                                             //print_r($parameter);
                                             //echo "<br>";
                                             //print_r($parameter_value);
                                             //echo "<br>";
                                             //print_r($process_params_vals);
                                             //echo "<br>";
                                            //echo "here";
                                            //print_r($err);
                                            //echo "<br>";
                                            //echo $id.'<br>';
                                            if(is_null($id)){
                                                $Data_to_insert[] = [
                                                    'site_id'=> $site_id,
                                                    'recipeid'=> $logical_recipe,
                                                    'recipe_name' => $recipe_name,
                                                    'recipe_type' => $recipe_type_value,
                                                    'pd_id' => $main_pdid,
                                                    'routeid'=> $pd_id,
                                                    'process_step'=> $process_step,
                                                    'work_order'=> $work_order,
                                                    'tool_id'=> $tool_id,
                                                    'process_types'=> $process_area_id,
                                                    'parameter' => $parameter,
                                                    'parameter_value' =>$parameter_value,
                                                    'process_params_vals' => $process_params_vals,
                                                    'virtual_recipe'=>$virtual_value,
                                                    'is_multilayer' => $multiLayer,
                                                    'recipe_count' => $processcount,
                                                    'status' => 0,
                                                    'department_id' => $deptId,
                                                   'recipe_process_type' => $process_area_id,
                                                   'virtual_cost' => $cost

                                                ];	

                                            }else{
                                                $Data_to_update[] = [
                                                    'id' => $id,
                                                    'recipe_name' => $recipe_name,
                                                    'site_id'=> $site_id,
                                                    'recipeid'=> $logical_recipe,
                                                    'routeid'=> $pd_id,
                                                    'pd_id' => $main_pdid,
                                                    'recipe_type' => $recipe_type_value,
                                                    'process_step'=> $process_step,
                                                    'work_order'=> $work_order,
                                                    'tool_id'=> $tool_id,
                                                    'process_types'=> $process_area_id,
                                                    'parameter' => $parameter,
                                                    'parameter_value' =>$parameter_value,
                                                    'process_params_vals' => $process_params_vals,
                                                    'department_id' => $deptId,
                                                    'virtual_recipe'=>$virtual_value,
                                                    'is_multilayer' => $multiLayer,
                                                    'recipe_count' => $processcount,
                                                    'prev_toolid' => $prev_toolid,
                                                    'recipe_process_type' => $process_area_id,
                                                    'virtual_cost' => $cost
                                                ];

                                            }

                                            /** //Setting data array  */


                                        } 
                                            
//                                          print_r($err);
//                                        echo"<pre>"; 
//                                        print_r($Data_to_insert);// exit;
//                                        echo"<pre>"; print_r($Data_to_update); 
//                                        die();
                                        
                                        
                                                    
                                        
                                        if($error==0 && $headError ==0){
    //     exit;
                                            /*  $connection->begin();			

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
//echo "<pre>";
//print_r($log_patched);
//die();
                                            $log_result = $this->ImportLogs->save($log_patched);                                       
                                            /** //Adding Import Log  */


//die();



                                            if($log_result){
                                                $import_log_id = $log_result->id;

                            
                                                $selected_process_type = $posted_data['select_process_type'];
                                                $selected_site = $posted_data['site_id'];
                                                $logPairData = [
                                                    'site_id'=> $selected_site,
                                                    'select_process_type'=> $selected_process_type,
                                                ];
                                                $pair = json_encode($logPairData);
                                             
                                                $logData = [
                                                    'import_log_id'=> $import_log_id,
                                                    'pairs'=> $pair,
                                                    'created_by'=>$current_user_id,
                                                    'created_at'=>date('Y-m-d H:i:s'),
                                                ];
                                                $this->loadModel('ImportLogPairs');
                                                $log_entity =  $this->ImportLogPairs->newEntity();
                                                $log_patched = $this->ImportLogPairs->patchEntity($log_entity, $logData);      
                                                // pr($log_patched); die;
                                                $this->ImportLogPairs->save($log_patched);  

                                                if($selected_site != "all") {
                                                    $current_records = $this->Recipes->find('list',['keyField' => 'id','valueField'=>'status'])->where(['status !=' => 2,'recipe_process_type' => $process_area_id,'site_id' => $selected_site])->hydrate(false)->toArray(); 
                                                }
                                                else {
                                                    $current_records = $this->Recipes->find('list',['keyField' => 'id','valueField'=>'status'])->where(['status !=' => 2,'recipe_process_type' => $process_area_id])->hydrate(false)->toArray(); 
                                                }


                                                //$current_records = $this->Recipes->find('list',['keyField' => 'id','valueField'=>'status'])->where(['status !=' => 2,'recipe_process_type' => $process_area_id,'site_id' => $site_id])->hydrate(false)->toArray(); 
                                                if(count($current_records) > 0) {
                                                    foreach($current_records as $k=>$v) {
                                                        $vv = array();
                                                        /** Saving single product */
                                                        $entity = $this->Recipes->find('all')->where(['id'=>$k])->first();
                                                        $vv = [
                                                          'prev_status' => $v,
                                                          'modified_by' => $current_user_id,
                                                          'deleted_by_import_id' => $import_log_id,
                                                          'comments' => "deleted through import new sheet",
                                                          'modified' =>  date('Y-m-d H:i:s'),
                                                          'status' => 2
                                                        ];

                                                        $patched = $this->Recipes->patchEntity($entity, $vv); 
                                                        $result = $this->Recipes->save($patched); 
                                                        $modelArray = array('RecipeParameters','RecipeParameterValues','RecipeDependentIds');
                                                        $historyData = $this->History->fetchHistoryData('Recipes',$k,'id',$modelArray);

                                                        if($historyData){
                                                            $this->History->saveHistoryDatas($k,$historyData,'RecipeHistory','recipe_id','recipe_parameters','recipe_parameter_values','recipe_dependent_ids','RecipeParameterHistory','RecipeParameterValueHistory','RecipeDependentIdHistory');
                                                        }
                                                    }

                                                }
                                                
                                                
                                                
                                                
                                                
                                                $Data_to_insert = array_map(function($arr) use ($import_log_id){return $arr + ['import_log_id' => $import_log_id];}, $Data_to_insert);
                                                $Data_to_update = array_map(function($arr) use ($import_log_id){return $arr + ['import_log_id' => $import_log_id];}, $Data_to_update);

                                                /** Adding new records */
                                                if(!empty($Data_to_insert)){
                                                   foreach($Data_to_insert as $kk=>$vv){
                                                     $res = $this->importRecipeSave($vv); 
                                                     if($res) {
                                                      // print ($res); exit;  
                                                     } 
                                                   }
                                               }
                                                /** //Adding new records */
                                                if(!empty($Data_to_update)){
                                                    
                                                   foreach($Data_to_update as $kk=>$vv){
                                                       //echo "<pre>";
                                                       //print_r($vv);
                                                       //die();
                                                        /** Check and insert if first entry not exist in history */ 
                                                        $modelArray = array('RecipeParameters','RecipeParameterValues','RecipeDependentIds');  
                                                        $this->History->check_previous_history('Recipes','id',$vv['id'],'RecipeHistory','recipe_id',$vv['id'],$modelArray,'recipe_parameters','recipe_parameter_values','recipe_dependent_ids','RecipeParameterHistory','RecipeParameterValueHistory','RecipeDependentIdHistory');
                                                        /** Check and insert if first entry not exist in history */
                                                        $res = $this->importRecipeUpdate($vv);
                                                        //die();
                                                        // print_r($res); exit;
                                                   }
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


                                        } else{
                                            if($headError != 0) {
                                                $this->Flash->error(__($err1)); 
                                            }
                                            if($error != 0) {
                                            $msg =  'Kindly re-verify the sheet data. There is error in '.$error.' row(s) of the imported sheet';
                                            $this->Flash->error(__($msg));
                                            }
                                        }
                                   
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
        $this->set(compact('sheetData','head_data','error','success','history','processType','err1','user_role_id','selectedSites'));
        $template = '/Admin/Recipes/Import/import_data';
        $this->render($template);
    }
    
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
        $current_user_id = $this->Auth->user('id');
        $import_folder = 'recipes';
        $Data_to_insert = [];
        $Data_to_update = [];
        $sheetData = [];
        $head_data = [];
        $error = 0;
        $success = 0;
        $headingCount = 14;
        $japan_id = Configure::read('japan_id');
        $logical_recipe_id =  Configure::read('logical_recipe_id');
        $this->loadModel('ProcessType');
        $this->loadModel('Departments');
        $this->loadModel('Tools');
        $businessUnitId = $this->Auth->user('business_unit');
        //$departments = $this->Departments->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['Departments.status =' => 0, 'Departments.business_unit_id =' => $businessUnitId]);
           //$departments = $departments->hydrate(false)->toArray();
        $processType = $this->ProcessType->find('list',['keyField' => 'id','valueField'=>'process_type'])->where(['ProcessType.status =' => 0])->order(['ProcessType.process_type' => 'asc']);
        $processTypes = $this->ProcessType->find('all')->select(['id','site_id','process_type'=>'lower(process_type)'])->where(['ProcessType.status =' => 0])->order(['ProcessType.process_type' => 'asc'])->hydrate(false)->toArray(); 
        /*$processTypeDropDown = array();
        foreach ($processType as $key => $val) {
            $processTypeDropDown[$val['id']] = $val['process_type'];
        }*/

        if ($this->request->is('post')) {
          
            $connection = ConnectionManager::get('default');
            try{
                $posted_data = $this->request->data();
                if(!empty($posted_data)){                 
                    $selected_process_type = $posted_data['select_process_type'];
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
                                $all_sites = $this->Sites->find('all')->select(['id','site_name'=>'lower(site_name)'])->where(['status'=>0])->hydrate(false)->toArray(); 
                                $imported_process_area = isset($sheetData[0][13])?$sheetData[0][13]:null; 

                                /** get imported site */
                                $imported_site = isset($sheetData[0][1])?$sheetData[0][1]:null;
                                $imported_site_id = $this->searchArray($all_sites,['site_name'=>$imported_site]);
                                $site_id = (!empty($imported_site_id))?$imported_site_id[0]['id']:0;

                                /** get the process area id of particular site */
                                //$imported_process_area_id = $this->searchArray($processTypes,['site_id'=>$site_id,'process_type'=>$imported_process_area]);

                                $imported_process_area_id = $this->searchArray($processTypes,['process_type'=>$imported_process_area]);
                                $process_area_id = (!empty($imported_process_area_id))?$imported_process_area_id[0]['id']:0;
                                $prev_toolid = 0;
                                /** getting the process parameters from process area id */
                                if($process_area_id) { 
                                    $process_parameter = $this->getProcessParam($process_area_id);
                                    $param_count = count($process_parameter);
                                    if($param_count > 0) {
                                       $headingCount = $headingCount + $param_count; 
                                    }
                                }
                                if($selected_process_type != $process_area_id) {
                                    throw new Exception("Selected Process Area does not match with the Process Area in the File");
                                }
                                else {
                                    $headCount1 = $headCount;
                                    if($headCount!= $headingCount){
                                        for($i = $headCount ; $i > $headingCount - 1; $i--) {
                                            if(empty(trim($head_data[$i]))){
                                            unset($head_data[$i]);
                                            continue;
                                            }
                                        } 
                                        $headCount1 = (!empty($head_data))?count($head_data):0; 
                                    }
                                    //  echo $headCount1;  exit;
                                    if($headCount1!= $headingCount){
                                        throw new Exception("Invalid file template");
                                    }else{
                                        foreach($sheetData as $k=>$v){
                                           //  print_r(); exit;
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
                                            $parameter = array();
                                            $parameter_value = array();
                                            $process_params_vals = array();
                                            $id = (isset($v[0]) && trim($v[0])!='')?trim($v[0]):null;
                                            $site_name = (isset($v[1]) && trim($v[1])!='')?trim($v[1]):null;
                                            $recipe_name = (isset($v[2]) && trim($v[2])!='')?trim($v[2]):null;
                                            $logical_recipe = (isset($v[3]) && trim($v[3])!='')?trim($v[3]):null;
                                            $pd_id = (isset($v[4]) && trim($v[4])!='')?strtolower(trim($v[4])):null;

                                            $tool_hex_id = (isset($v[5]) && trim($v[5])!='')?trim($v[5]):null;
                                            $tool_name = (isset($v[6]) && trim($v[6])!='')?trim($v[6]):null;
                                            $recipe_type = (isset($v[7]) && trim($v[7])!='')?trim($v[7]):null;
                                            $virtual_recipe = (isset($v[8]) && trim($v[8])!='')?strtolower(trim($v[8])):null;
                                            $main_pdid = (isset($v[9]) && trim($v[9])!='')?trim($v[9]):'';
                                            $process_step = (isset($v[10]) && trim($v[10])!='')?trim($v[10]):'';
                                            $work_order = (isset($v[11]) && trim($v[11])!='')?trim($v[11]):'';
                                            $cost = (isset($v[12]) && trim($v[12])!='')?trim($v[12]):null;
                                            $processArea = (isset($v[13]) && trim($v[13])!='')?trim($v[13]):null;



                                            $err .= ($processArea != $imported_process_area)?'Invalid Process Area, ':'';

                                            /** Validating Data */										
                                            $err .= (is_null($site_name))?'Site is required, ':'';

                                            $err .= (is_null($processArea))?'Process Area is required, ':'';
                                            // $err .= (is_null($virtual_recipe))?'Virtual Recipe is required, ':'';
                                            if(is_null($virtual_recipe)) {
                                                $virtual_recipe = 'no';
                                            }
                                            $virtual_value = (!is_null($virtual_recipe) && $virtual_recipe == 'yes') ? 1:0;

                                            /** validations Site wise */
                                            $checkSiteId = $this->searchArray($all_sites,['site_name'=>$site_name]);

                                            $err .= (count($checkSiteId)==0)?'Invalid site name, ':'';	
                                            $site_id = (!empty($checkSiteId))?$checkSiteId[0]['id']:0; 



                                            if(in_array($site_id, $japan_id)){
                                                $err .= (is_null($recipe_name))?'Recipe name is required, ':'';
                                                $err .= (is_null($tool_name))?'Tool name is required, ':'';
                                                if($virtual_recipe == 'no'){
                                                /** validating tool name acc. to site  */
                                                //$tool = $this->Recipes->Tools->find('all')->select(['id','tool_name'])->where(['Tools.site_id IN' => $japan_id,'FIND_IN_SET(\''. $process_area_id .'\',Tools.process_type_id)','Tools.status !=' => 2,'for_virtual' => 0])->order(['Tools.tool_name' => 'asc'])->hydrate(false)->toArray(); 
                                                $tool = $this->Recipes->Tools->find('all')->select(['id','tool_name'])->where(['Tools.site_id' => $site_id,'FIND_IN_SET(\''. $process_area_id .'\',Tools.process_type_id)','Tools.status !=' => 2,'for_virtual' => 0])->order(['Tools.tool_name' => 'asc'])->hydrate(false)->toArray();
                                                }
                                                else {
                                                    $tool = $this->Tools->find('all', ['conditions' => ['Tools.status !=' => 2,'for_virtual' => 1],'order' => ['Tools.hex_id' => 'asc']]);
                                                }
                                                if(!is_null($tool_name)){
                                                    if($virtual_recipe == 'yes'){
                                                        $err .= ($tool_name != 'Multi') ? 'Invalid Tool Name For Virtual Recipe':'';  
                                                      }	

                                                    $checkToolName = $this->searchArray($tool,['tool_name'=>$tool_name]);
                                                    $err .= (count($checkToolName)==0)?'Invalid Tool Name, ':'';
                                                    $tool_id  = (!empty($checkToolName))?$checkToolName[0]['id']:0; 


                                                }
                                            } 
                                            else {
                                                $err .= (is_null($tool_hex_id))?'Tool Hex Id is required, ':'';
                                                if($virtual_recipe == 'no'){
                                                    $err .= (is_null($pd_id))?'PD Id is required, ':'';
                                                    if(is_null($id)) {
                                                        $err .= (!is_null($recipe_name))?'Recipe name cannot be added for this Site, ':'';
                                                    }
                                                }
                                                else{
                                                    $err .= (is_null($recipe_name))?'Recipe name is required, ':'';
                                                }
                                                // if(is_null($id)) {
                                                //     $err .= (!is_null($recipe_name))?'Recipe name cannot be added for this Site, ':'';
                                                // }
                                                // else {
                                                //   //  $err .= (is_null($recipe_name))?'Please enter existing recipe name, ':'';
                                                // }

                                                /** validating tool hex id acc. to site  */
                                                if($virtual_recipe == 'no'){
                                                    //$tool = $this->Recipes->Tools->find('all')->select(['id','hex_id'])->where(['Tools.site_id NOT IN' => $japan_id,'FIND_IN_SET(\''. $process_area_id .'\',Tools.process_type_id)','for_virtual' => 0])->order(['hex_id' => "ASC"])->hydrate(false)->toArray();
                                                    $tool = $this->Recipes->Tools->find('all')->select(['id','hex_id'])->where(['Tools.site_id' => $site_id,'FIND_IN_SET(\''. $process_area_id .'\',Tools.process_type_id)','for_virtual' => 0])->order(['hex_id' => "ASC"])->hydrate(false)->toArray();
                                                }
                                                else {
                                                    $tool = $this->Tools->find('all', ['conditions' => ['Tools.status !=' => 2,'for_virtual' => 1],'order' => ['Tools.hex_id' => 'asc']]);
                                                }
                                                //  print_r($tool_hex_id); 
                                                if(!is_null($tool_hex_id)){
                                                    if($virtual_recipe == 'yes'){
                                                        $err .= ($tool_hex_id != 'Multi') ? 'Invalid hex id for Virtual Recipe, ':'';  
                                                    }
                                                    $checkToolHexId = $this->searchArray($tool,['hex_id'=>$tool_hex_id]);
                                                    $err .= (count($checkToolHexId)==0)?'Invalid Tool HexId, ':'';
                                                    $tool_id  = (!empty($checkToolHexId))?$checkToolHexId[0]['id']:0; 

                                                }
                                            }
                                            
                                            $tools = $this->Tools->find('all')->select(['tool_type','department_id'])->where(['id' => $tool_id])->hydrate(false)->first();
                                            $deptId = $tools['department_id'];
                                            $tool_type = $tools['tool_type'];
                                            $tool_type_name = ($tool_type == 0) ? "FEOL" : ($tool_type == 1 ?  "BEOL" : "BOTH");
                                            if(is_null($id)){
                                                if($tool_type != 2) {
                                                    $err .= ($recipe_type != null) ? 'Cannot add recipe type':''; 
                                                }
                                            }
                                            
                                            $recipe_type_value = ($recipe_type == "FEOL") ? 0 : ($recipe_type == "BEOL" ?  1 : 2);
                                            if($virtual_recipe == 'yes'){

                                                $err .= (is_null($recipe_name))?'Recipe name is required, ':'';
                                                $err .= (is_null($cost))?'Cost  is required, ':'';	
                                            } 
                                            else {
                                                if (is_null($id) || $id >  $logical_recipe_id) {
                                                    $err .= (is_null($logical_recipe))?'Logical Recipe is required, ':'';
                                                    $checkDuplicate = $this->searchArray($sheetData,[3=>$logical_recipe]);
                                                    $err .= (count($checkDuplicate)>1)?'Duplicate logical recipe in sheet, ':'';
                                                }
                                                $cost =  0;

                                            }

                                           if(!is_null($id)){
                                                $checkDuplicate = $this->searchArray($sheetData,[0=>$id]);
                                                $err .= (count($checkDuplicate)>1)?'Duplicate ID in sheet, ':''; 

                                                /** find existing tool id */
                                                $check_prev_tool = $this->Recipes->find('all')->select(['id','tool_id','recipe_type'])->where(['id'=>$id])->hydrate(false)->toArray();
                                                $prev_toolid = (!empty($check_prev_tool))?$check_prev_tool[0]['tool_id']:0;
                                               // $recipe_type = $check_prev_tool[0]['recipe_type'];
                                                $recipe_type_name = ($check_prev_tool[0]['recipe_type'] == 0) ? "FEOL" : ($check_prev_tool[0]['recipe_type'] == 1 ?  "BEOL" : "BOTH");
                                                //echo   $recipe_type_name; 
                                                // echo $tool_type_name; exit;
                                                if ($recipe_type_name != $recipe_type) {
                                                    if($virtual_recipe == 'no'){
                                                       if($tool_type != 2) {
                                                           $err .= ($recipe_type_name !=  $tool_type_name) ? 'Cannot change  recipe type':''; 
                                                       }	
                                                    }
                                                }
                                            }

                                            $checkNameInDB = 1;
                                            if(!is_null($id)){
                                                $check_record = $this->Recipes->find('all')->select(['id'])->where(['status'=>0,'id'=>$id])->hydrate(false)->toArray();  
                                                $err .= (empty($check_record))?'Invalid ID, ':'';
                                                $checkNameInDB = (empty($check_record))?0:1;
                                            }
                                            if($checkNameInDB==1){                                     
                                                $check_record = $this->Recipes->find('all')->select(['id'])->where(['recipeid'=>$logical_recipe,'status'=>0,'id >' =>  $logical_recipe_id])->hydrate(false)->toArray();  
                                                if(!empty($check_record)){
                                                    if ($virtual_recipe == 'no'){
                                                       $err .= ($check_record[0]['id']!=(int)$id)?'Logical Recipe already exist in DB, ':'';
                                                    }
                                                    else {
                                                        $logical_recipe = "";
                                                    }
                                                }
                                            } 

                                            if(trim($err)!=''){
                                                $error++; 
                                                $err = rtrim($err,', ');                                                
                                            }
                                            
                                            $sheetData[$k]['errors'] = $err;

                                            /** process parameters import work */
                                            if($headCount > 14){
                                              // print_r($process_parameter); exit;
                                                for($i = 14; $i < $headCount; $i++) {
                                                    
                                                    $process_param_val = (isset($v[$i]) && trim($v[$i])!='')?trim($v[$i]):null;
                                                    if(!(is_null($process_param_val))) {    

                                                            /** getting process parameter id */
                                                        $checkParamId = $this->searchArray($process_parameter,['parameter_name'=>$head_data[$i]]);
                                                        $process_param_id = (!empty($checkParamId))?$checkParamId[0]['id']:0;
                                                        array_push($parameter,$process_param_id);

                                                        /** getting process parameter values id */
                                                        $this->loadModel('ProcessParameterValues');
                                                        $params_value = $this->ProcessParameterValues->find('all')->select(['id','process_parameter_id','parameter_value'])->where(['process_parameter_id' => $process_param_id])->order(['ProcessParameterValues.parameter_value'=>'asc'])->hydrate(false)->toArray();

                                                        $importedParamValues = explode(',', $process_param_val);
                                                        
                                                        foreach($importedParamValues as $importedParamValue){
                                                                 $checkParamVal = $this->searchArray($params_value,['parameter_value'=>$importedParamValue]);
                                                                 if(!empty($checkParamVal)) {
                                                                     $checkParamValId = $checkParamVal[0]['id'];
                                                                     $param_and_value = $process_param_id.','. $checkParamValId;
                                                                     array_push($parameter_value, $param_and_value);
                                                                 }
                                                                 else {
                                                                     $process_params_vals[$process_param_id][] = $importedParamValue;

                                                                 }
                                                             }
                                                    }
                                                } 
                                            }  
                                          // echo"<pre>"; print_r($process_params_vals); exit; 
                                            /** //Validating Data */


                                           // print_r($deptId); exit;

                                            /** Setting data array  */ 
                                            if(is_null($id)){
                                                $Data_to_insert[] = [
                                                    'site_id'=> $site_id,
                                                    'recipeid'=> $logical_recipe,
                                                    'recipe_name' => $recipe_name,
                                                    'recipe_type' => $recipe_type_value,
                                                    'pd_id' => $main_pdid,
                                                    'routeid'=> $pd_id,
                                                    'process_step'=> $process_step,
                                                    'work_order'=> $work_order,
                                                    'tool_id'=> $tool_id,
                                                    'process_types'=> $process_area_id,
                                                    'parameter' => $parameter,
                                                    'parameter_value' =>$parameter_value,
                                                    'process_params_vals' => $process_params_vals,
                                                    'virtual_recipe'=>$virtual_value,
                                                    'status' => 0,
                                                    'department_id' => $deptId,
                                                   'recipe_process_type' => $process_area_id,
                                                   'virtual_cost' => $cost

                                                ];	

                                            }else{
                                                $Data_to_update[] = [
                                                    'id' => $id,
                                                    'recipe_name' => $recipe_name,
                                                    'site_id'=> $site_id,
                                                    'recipeid'=> $logical_recipe,
                                                    'routeid'=> $pd_id,
                                                    'pd_id' => $main_pdid,
                                                    'recipe_type' => $recipe_type_value,
                                                    'process_step'=> $process_step,
                                                    'work_order'=> $work_order,
                                                    'tool_id'=> $tool_id,
                                                    'process_types'=> $process_area_id,
                                                    'parameter' => $parameter,
                                                    'parameter_value' =>$parameter_value,
                                                    'process_params_vals' => $process_params_vals,
                                                    'department_id' => $deptId,
                                                    'virtual_recipe'=>$virtual_value,
                                                    'prev_toolid' => $prev_toolid,
                                                    'recipe_process_type' => $process_area_id,
                                                    'virtual_cost' => $cost
                                                ];

                                            }

                                            /** //Setting data array  */


                                        } 
                                        //echo"<pre>"; print_r($Data_to_update); exit;
                                        if($error==0){
                                            //     exit;
                                            /*  $connection->begin();			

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
                                                   foreach($Data_to_insert as $kk=>$vv){
                                                     //$res = $this->importRecipeSave($vv); 
                                                     if($res) {
                                                      // print ($res); exit;  
                                                     } 
                                                   }
                                               }
                                                /** //Adding new records */
                                                if(!empty($Data_to_update)){
                                                   foreach($Data_to_update as $kk=>$vv){
                                                        /** Check and insert if first entry not exist in history */ 
                                                        $modelArray = array('RecipeParameters','RecipeParameterValues','RecipeDependentIds');  
                                                        $this->History->check_previous_history('Recipes','id',$vv['id'],'RecipeHistory','recipe_id',$vv['id'],$modelArray,'recipe_parameters','recipe_parameter_values','recipe_dependent_ids','RecipeParameterHistory','RecipeParameterValueHistory','RecipeDependentIdHistory');
                                                        /** Check and insert if first entry not exist in history */
                                                        $res = $this->importRecipeUpdate($vv);
                                                        // print_r($res); exit;
                                                   }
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


                                        } else{
                                            $msg =  'Error!!! Kindly re-verify the sheet data. There is error in '.$error.' row(s) of the imported sheet';
                                            $this->Flash->error(__($msg));
                                        }
                                   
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
     $this->set(compact('sheetData','head_data','error','success','history','processType'));
 }
  public function exportData(){
        $this->recipesExport();
        $template = '/Admin/Recipes/recipes_export';
        $this->render($template);         
    }
public function importData_old(){	
    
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
    $sites = $this->BusinessUnits->find()->select(['Sites.id','Sites.currency_symbol'])->contain(['Sites'])->where(['BusinessUnits.id' => $businessUnitId])->hydrate(false)->first();
    $selectedSites = '';
    if(!empty($sites)){
        $selectedSites = $sites['site']['id'];
    }
    $current_user_id = $this->Auth->user('id');
    $import_folder = 'recipes';
    $Data_to_insert = [];
    $Data_to_update = [];
    $sheetData = [];
    $head_data = [];
    $error = 0;
    $headError = 0;
    $err1 = "";
    $success = 0;
    $headingCount = 13;
    $japan_id = Configure::read('japan_id');
    $logical_recipe_id =  Configure::read('logical_recipe_id');
    $this->loadModel('ProcessType');
    $this->loadModel('Departments');
    $this->loadModel('Tools');
    $businessUnitId = $this->Auth->user('business_unit');
    $processType = $this->ProcessType->find('list',['keyField' => 'id','valueField'=>'process_type'])->where(['ProcessType.status =' => 0])->order(['ProcessType.process_type' => 'asc']);
    $processTypes = $this->ProcessType->find('all')->select(['id','site_id','process_type'=>'lower(process_type)'])->where(['ProcessType.status =' => 0])->order(['ProcessType.process_type' => 'asc'])->hydrate(false)->toArray(); 
    
    
    if ($this->request->is('post')) {
          
        $connection = ConnectionManager::get('default');
        
        try{
            $posted_data = $this->request->data();
            if(!empty($posted_data)){
                 
                $selected_process_type = $posted_data['select_process_type'];
                $selected_site = $posted_data['site_id'];
                //echo $selected_site; exit;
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
                        //  pr($sheetData); exit;
                        $headings =  $sheetData[0]; 
                        
                        //   if (strpos(strtolower(trim($headings[0])), 'site name') === false) {
                        //      throw new Exception("Position of Column " . $headings[0] . " does not match with the sample template");
                        //     }
                        //     if (strpos(strtolower(trim($headings[1])), 'recipe name') === false) {
                        //         throw new Exception("Position of Column " . $headings[1] . " does not match with the sample template");
                        //     }
                        //     else if (strpos(strtolower(trim($headings[2])), 'logical recipe') === false) {
                        //        throw new Exception("Position of Column " . $headings[2] . " does not match with the sample template");
                        //     }
                        //     else if (strpos(strtolower(trim($headings[3])), 'pd id') === false) {
                        //       throw new Exception("Position of Column " . $headings[3] . " does not match with the sample template");
                        //     }
                        //     else if (strpos(strtolower(trim($headings[4])), 'tool hex id') === false) {
                        //         throw new Exception("Position of Column " . $headings[4] . " does not match with the sample template");
                        //     }
                        //     else if (strpos(strtolower(trim($headings[5])), 'tool name') === false) {
                        //         throw new Exception("Position of Column " . $headings[5] . " does not match with the sample template");
                        //     }
                        //     else if (strpos(strtolower(trim($headings[6])), 'recipe type') === false) {
                        //         throw new Exception("Position of Column " . $headings[6] . " does not match with the sample template");
                        //     }
                        //     else if (strpos(strtolower(trim($headings[7])), 'virtual recipe') === false) {
                        //        throw new Exception("Position of Column " . $headings[7] . " does not match with the sample template");
                        //     }
                        //     else if (strpos(strtolower(trim($headings[8])), 'main pdid') === false) {
                        //        throw new Exception("Position of Column " . $headings[8] . " does not match with the sample template");
                        //     }
                        //     else if (strpos(strtolower(trim($headings[9])), 'process step') === false) {
                        //        throw new Exception("Position of Column " . $headings[9] . " does not match with the sample template");
                        //     }
                        //     else if (strpos(strtolower(trim($headings[10])), 'work order') === false) {
                        //        throw new Exception("Position of Column " . $headings[10] . " does not match with the sample template");
                        //     }
                        //     else if (strpos(strtolower(trim($headings[11])), 'cost') === false) {
                        //        throw new Exception("Position of Column " . $headings[11] . " does not match with the sample template");
                        //     }
                        //     else if (strpos(strtolower(trim($headings[12])), 'process area') === false) {
                        //         throw new Exception("Position of Column " . $headings[12] . " does not match with the sample template");
                        //     }
                        $head_data = (!empty($sheetData))?array_shift($sheetData):[];
                        
                        if(!empty($head_data)){
                            $head_data = array_filter($head_data, function($value) { return !is_null(trim($value)) && trim($value) !== ''; });
                        }
                        
                        $headCount = (!empty($head_data))?count($head_data):0; 
                                                    
                        if(!empty($sheetData)){ /** Checking if uploaded sheet empty */
                            $all_sites = $this->Sites->find('all')->select(['id','site_name'=>'lower(site_name)'])->where(['status'=>0])->hydrate(false)->toArray();
                            
                            $imported_process_area = isset($sheetData[0][12])?strtolower(trim($sheetData[0][12])):null; 
                            
                            /** get imported site */
                            $imported_site = isset($sheetData[0][0])?$sheetData[0][0]:null;
                            
                            $imported_site_id = $this->searchArray($all_sites,['site_name'=>$imported_site]);
                            $site_id = (!empty($imported_site_id))?$imported_site_id[0]['id']:0;

                            /** get the process area id of particular site */
                            //$imported_process_area_id = $this->searchArray($processTypes,['site_id'=>$site_id,'process_type'=>$imported_process_area]);
                            //print_r($processTypes); exit;
                            $imported_process_area_id = $this->searchArray($processTypes,['process_type'=>$imported_process_area]);
                            $process_area_id = (!empty($imported_process_area_id))?$imported_process_area_id[0]['id']:0;
                            $prev_toolid = 0;
                            /** getting the process parameters from process area id */
                            if($process_area_id) { 
                                $process_parameter = $this->getProcessParam($process_area_id);
                                $param_count = count($process_parameter);
                                if($param_count > 0) {
                                   $headingCount = $headingCount + $param_count; 
                                }
                            }
                           // print_r($sheetData);
                           // exit;
                           /** check if the imported sheet is same as selected process area  */
                            if($selected_process_type != $process_area_id) {
                                throw new Exception("Selected Process Area does not match with the Process Area in the File");
                            }
                            else {
                                $headCount1 = $headCount;
                                if($headCount!= $headingCount){
                                    for($i = $headCount-1 ; $i > $headingCount - 1; $i--) {
                                        if(empty(trim($head_data[$i]))){
                                        unset($head_data[$i]);
                                        continue;
                                        }
                                    } 
                                    $headCount1 = (!empty($head_data))?count($head_data):0; 
                                }

                            //  echo $headCount1;  exit;
                            if($headCount1!= $headingCount){ 
                                 throw new Exception("Invalid file template");
                            }else{
                                for($i = 13; $i < $headingCount; $i++) {
                                    $param_name = trim($headings[$i]);
                                    $param_name = str_replace("(Optional)","",$headings[$i]);
                                        /** getting process parameter id */
                                    $checkParamId = $this->searchArray($process_parameter,['parameter_name'=>$param_name]);
                                    $process_param_id = (!empty($checkParamId))?$checkParamId[0]['id']:0;
                                    $err1 .= ($process_param_id == 0) ? 'Invalid Process Parameter "'.$headings[$i].'", ': "";
                                    
                                }
                                if(trim($err1) != "") {
                                    $headError++;
                                   // $this->Flash->error(__($err1));
                                }
                                
                                $this->loadModel('ProcessParameterValues');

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
                                    $parameter = array();
                                    $parameter_name_val = array();
                                    $parameter_value = array();
                                    $process_params_vals = array();
                                    $id = null;
                                    $site_name = (isset($v[0]) && trim($v[0])!='')?trim($v[0]):null;
                                    $recipe_name = (isset($v[1]) && trim($v[1])!='')?trim($v[1]):null;
                                    $logical_recipe = (isset($v[2]) && trim($v[2])!='')?trim($v[2]):null;
                                    $pd_id = (isset($v[3]) && trim($v[3])!='')?strtolower(trim($v[3])):null;
                                    $tool_hex_id = (isset($v[4]) && trim($v[4])!='')?trim($v[4]):null;

                                    $tool_name = (isset($v[5]) && trim($v[5])!='')?trim($v[5]):null;
                                    $recipe_type = (isset($v[6]) && trim($v[6])!='')?strtoupper(trim($v[6])):null;
                                    $virtual_recipe = (isset($v[7]) && trim($v[7])!='')?strtolower(trim($v[7])):null;
                                    $main_pdid = (isset($v[8]) && trim($v[8])!='')?trim($v[8]):null;
                                    $process_step = (isset($v[9]) && trim($v[9])!='')?trim($v[9]):'';
                                    $work_order = (isset($v[10]) && trim($v[10])!='')?trim($v[10]):'';
                                    $cost = (isset($v[11]) && trim($v[11])!='')?trim($v[11]):'';
                                    $processArea = (isset($v[12]) && trim($v[12])!='')?strtolower(trim($v[12])):null;
                                    
                                    $err .= ($processArea != $imported_process_area)?'Invalid Process Area, ':'';
                                    
                                    /** Validating Data */										
                                    $err .= (is_null($site_name))?'Site is required, ':'';

                                    $err .= (is_null($processArea))?'Process Area is required, ':'';
                                    // $err .= (is_null($virtual_recipe))?'Virtual Recipe is required, ':'';

                                    /** getting the value of virtual recipe */

                                    if(is_null($virtual_recipe)) {
                                        $virtual_recipe = 'no';
                                    }
                                    
                                    $virtual_value = (!is_null($virtual_recipe) && $virtual_recipe == 'yes') ? 1:0;

                                     /** validations Site wise */
                                    $checkSiteId = $this->searchArray($all_sites,['site_name'=>$site_name]);
                                    
                                         
                                    $err .= (count($checkSiteId)==0)?'Invalid site name, ':'';	
                                    
                                    $site_id = (!empty($checkSiteId))?$checkSiteId[0]['id']:0; 

                                    $tool_id  = '';
                                    if($selected_site != "all") {
                                        $err .= ($selected_site != $site_id)?'Recipe belong to different site, ':'';
                                    }
                                    /** recipe name and tool validation according to site */
                                    /** japan site */
                                    if(in_array($site_id, $japan_id)){
                                        $err .= (is_null($recipe_name))?'Recipe name is required, ':'';
                                        $err .= (is_null($tool_name))?'Tool name is required, ':'';
                                        if($virtual_recipe == 'no'){
                                            /** validating tool name acc. to site  */
                                            //$tool = $this->Recipes->Tools->find('all')->select(['id','tool_name'])->where(['Tools.site_id IN' => $japan_id,'FIND_IN_SET(\''. $process_area_id .'\',Tools.process_type_id)','Tools.status !=' => 2,'for_virtual' => 0])->order(['Tools.tool_name' => 'asc'])->hydrate(false)->toArray(); 
                                            $tool = $this->Recipes->Tools->find('all')->select(['id','tool_name'])->where(['Tools.site_id' => $site_id,'FIND_IN_SET(\''. $process_area_id .'\',Tools.process_type_id)','Tools.status !=' => 2,'for_virtual' => 0])->order(['Tools.tool_name' => 'asc'])->hydrate(false)->toArray();
                                        }
                                        else {
                                            $tool = $this->Tools->find('all', ['conditions' => ['Tools.status !=' => 2,'for_virtual' => 1],'order' => ['Tools.hex_id' => 'asc']]);
                                        }
                                        //echo $virtual_recipe;
                                        //die();
                                        /** check for multi tool */
                                        if(!is_null($tool_name)){
                                            if($virtual_recipe == 'yes'){
                                                $err .= ($tool_name != 'Multi') ? 'Invalid Tool Name For Virtual Recipe. Should be "Multi". ':'';  
                                            }	

                                            $checkToolName = $this->searchArray($tool,['tool_name'=>$tool_name]);
                                            $err .= (count($checkToolName)==0)?'Invalid Tool Name, ':'';
                                            $tool_id  = (!empty($checkToolName))?$checkToolName[0]['id']:0; 


                                        }
                                    } 

                                        else {
                                            $err .= (is_null($tool_hex_id))?'Tool Hex Id is required, ':'';
                                            if($virtual_recipe == 'no'){
                                            $err .= (is_null($pd_id))?'PD Id is required, ':'';
                                                if(is_null($id)) {
                                                    //$err .= (!is_null($recipe_name))?'Recipe name cannot be added for this Site, ':'';
                                                }
                                            }
                                            else{
                                                $err .= (is_null($recipe_name))?'Recipe name is required, ':'';
                                            }
                                            
                                           
                                            /** validating tool hex id acc. to site  */
                                            if($virtual_recipe == 'no'){
                                                
                                                $tool = $this->Recipes->Tools->find('all')->select(['id','hex_id'])->where(['Tools.site_id' => $site_id,'FIND_IN_SET(\''. $process_area_id .'\',Tools.process_type_id)','for_virtual' => 0])->order(['hex_id' => "ASC"])->hydrate(false)->toArray();
                                            }
                                            else {
                                                $tool = $this->Tools->find('all', ['conditions' => ['Tools.status !=' => 2,'for_virtual' => 1],'order' => ['Tools.hex_id' => 'asc']]);
                                            }
                                          
                                            if(!is_null($tool_hex_id)){
                                                if($virtual_recipe == 'yes'){
                                                    $err .= ($tool_hex_id != 'Multi') ? 'Invalid hex id for Virtual Recipe, ':'';  
                                                  }
                                                  
                                                    $checkToolHexId = $this->searchArray($tool,['hex_id'=>$tool_hex_id]);
                                                    $err .= (count($checkToolHexId)==0)?'Invalid Tool HexId, ':'';
                                                   $tool_id  = (!empty($checkToolHexId))?$checkToolHexId[0]['id']:0; 
                                                
                                            }
                                        }

                                        //echo $pd_id; exit;;
                                        $deptId = '';
                                        $tool_type = '';

                                        /** checking recipe type based on tool */
                                        if($tool_id){
                                            $tools = $this->Tools->find('all')->select(['tool_type','department_id'])->where(['id' => $tool_id])->hydrate(false)->first();
                                            $deptId = $tools['department_id'];
                                            $tool_type = $tools['tool_type'];
                                            $tool_type_name = ($tool_type == 0) ? "FEOL" : ($tool_type == 1 ?  "BEOL" : "BOTH");
                                            if(is_null($id)){
                                                if($tool_type != 2) {
                                                    //$err .= ($recipe_type != null) ? 'Cannot add recipe type':''; 
                                                    $recipe_type_value = 2;
                                                }
                                            }
                                        }
                                        
                                        $recipe_type_value = ($recipe_type == "FEOL") ? 0 : ($recipe_type == "BEOL" ?  1 : 2);
                                        
                                        if($virtual_recipe == 'yes'){                                          
                                            $err .= (is_null($recipe_name))?'Recipe name is required, ':'';
                                            $err .= (is_null($cost))?'Cost  is required, ':'';	
                                            $err .= (!is_numeric($cost))?'Only numeric value allowed in cost, ':'';
                                            $err .= ($cost < 0)?'Only positive numbers are allowed in cost, ':'';
                                        } 
                                        else { // logical recipe duplicacy check in sheet

                                            if (is_null($id)) {

                                                $err .= (is_null($logical_recipe))?'Logical Recipe is required, ':'';
                                                $checkDuplicate = $this->searchArray($sheetData,[2=>$logical_recipe]);
                                                $err .= (count($checkDuplicate)>1)?'Duplicate logical recipe in sheet, ':'';
                                            }
                                            $cost =  0;
                                         
                                        }                                       

                                    $checkNameInDB = 1;
                                    if(!is_null($id)){
                                        $check_record = $this->Recipes->find('all')->select(['id'])->where(['status'=>0,'id'=>$id])->hydrate(false)->toArray();  
                                        $err .= (empty($check_record))?'Invalid ID, ':'';
                                        $checkNameInDB = (empty($check_record))?0:1;
                                    }
                                     /*if($checkNameInDB==1){                                     
                                         $check_record = $this->Recipes->find('all')->select(['id'])->where(['recipeid'=>$logical_recipe,'status'=>0,'id >' =>  $logical_recipe_id])->hydrate(false)->toArray();  
                                         if(!empty($check_record)){
                                            if ($virtual_recipe == 'no')
                                            {
                                                $err .= ($check_record[0]['id']!=(int)$id)?'Logical Recipe already exist in DB, ':'';
                                            }
                                            else {
                                                $logical_recipe = "";
                                            }
                                          }
                                     }*/ 

                                     if(trim($err)!=''){ $error++; $err = rtrim($err,', ');}
                                     $sheetData[$k]['errors'] = $err;


                                     /** process parameters import work */
                                     if($headCount > 13){ 
                                       for($i = 13; $i < $headCount; $i++) {

                                            $process_param_val = (isset($v[$i]) && trim($v[$i])!='')?trim($v[$i]):null;
                                            if(!(is_null($process_param_val))) {
                                                /** getting process parameter id */
                                                //echo $process_param_val;
                                                $param_name = trim($head_data[$i]);
                                                $param_name = str_replace("(Optional)","",$head_data[$i]);
                                                $checkParamId = $this->searchArray($process_parameter,['parameter_name'=>$param_name]);
                                                
                                                $process_param_id = (!empty($checkParamId))?$checkParamId[0]['id']:0;
                                                array_push($parameter,$process_param_id);
                                                array_push($parameter_name_val,$head_data[$i]);
                                                
                                                /** getting process parameter values id */
                                                
                                                $params_value = $this->ProcessParameterValues->find('all')->select(['id','process_parameter_id','parameter_value'])->where(['process_parameter_id' => $process_param_id])->order(['ProcessParameterValues.parameter_value'=>'asc'])->hydrate(false)->toArray();

                                                /** setting the data in array if parameter values are added */
                                                $importedParamValues = explode(',', $process_param_val);
                                                foreach($importedParamValues as $importedParamValue){
                                                    $checkParamVal = $this->searchArray($params_value,['parameter_value'=>$importedParamValue]);
                                                    if(!empty($checkParamVal)) {
                                                        $checkParamValId = $checkParamVal[0]['id'];
                                                        $param_and_value = $process_param_id.','. $checkParamValId;
                                                        array_push($parameter_value, $param_and_value);
                                                    }
                                                    else {
                                                        $process_params_vals[$process_param_id][] = $importedParamValue;

                                                    }
                                                }
                                            }
                                        } 
                                    }
//                                    pr($parameter);
//                                    pr($parameter_name_val);
//                                    pr($parameter_value);
                                   
                                     /** //Validating Data */

                                     
                                     

                                     /** Setting data array  */ 
                                     if(is_null($id)){
                                         $Data_to_insert_array[] = [
                                             'site_id'=> $site_id,
                                             'recipeid'=> $logical_recipe,
                                             'recipe_name' => $recipe_name,
                                             'recipe_type' => $recipe_type_value,
                                             'routeid' => $pd_id,
                                             'pd_id'=> $main_pdid,
                                             'process_step'=> $process_step,
                                             'work_order'=> $work_order,
                                             'tool_id'=> $tool_id,
                                             'process_types'=> $process_area_id,
                                             'parameter' => $parameter,
                                             'parameter_value' =>$parameter_value,
                                             'process_params_vals' => $process_params_vals,
                                             'virtual_recipe'=>$virtual_value,
                                             'status' => 0,
                                             'department_id' => $deptId,
                                            'recipe_process_type' => $process_area_id,
                                            'virtual_cost' => $cost
                                             
                                         ];	

                                     }

                                     /** //Setting data array  */


                                 } 
                               // }
                                  //echo"<pre>"; print_r($Data_to_insert); exit;
                                //  print_r($Data_to_insert); exit;
                                 if($error==0 && $headError ==0){
                                //     exit;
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
                                         
                                         $Data_to_insert_array = array_map(function($arr) use ($import_log_id){return $arr + ['import_log_id' => $import_log_id];}, $Data_to_insert_array);
                                         //$Data_to_update = array_map(function($arr) use ($import_log_id){return $arr + ['import_log_id' => $import_log_id];}, $Data_to_update);
                                          
                                         /** Adding new records */
                                      
                                         if(!empty($Data_to_insert_array)){
                                              /** Soft Delete currently active records */
                                            if($selected_site != "all") {
                                                $current_records = $this->Recipes->find('list',['keyField' => 'id','valueField'=>'status'])->where(['status !=' => 2,'recipe_process_type' => $process_area_id,'site_id' => $selected_site])->hydrate(false)->toArray(); 
                                            }
                                            else {
                                                $current_records = $this->Recipes->find('list',['keyField' => 'id','valueField'=>'status'])->where(['status !=' => 2,'recipe_process_type' => $process_area_id])->hydrate(false)->toArray(); 
                                            }
                                            
                                             
                                            if(count($current_records) > 0) {
                                                foreach($current_records as $k=>$v) {
                                                    $vv = array();
                                                    /** Saving single product */
                                                    $entity = $this->Recipes->find('all')->where(['id'=>$k])->first();
                                                    $vv = [
                                                      'prev_status' => $v,
                                                      'modified_by' => $current_user_id,
                                                      'deleted_by_import_id' => $import_log_id,
                                                      'comments' => "deleted through import new sheet",
                                                      'modified' =>  date('Y-m-d H:i:s'),
                                                      'status' => 2
                                                    ];
                                                   
                                                    $patched = $this->Recipes->patchEntity($entity, $vv); 
                                                    $result = $this->Recipes->save($patched); 
                                                    $modelArray = array('RecipeParameters','RecipeParameterValues','RecipeDependentIds');
                                                    $historyData = $this->History->fetchHistoryData('Recipes',$k,'id',$modelArray);

                                                    if($historyData){
                                                        $this->History->saveHistoryDatas($k,$historyData,'RecipeHistory','recipe_id','recipe_parameters','recipe_parameter_values','recipe_dependent_ids','RecipeParameterHistory','RecipeParameterValueHistory','RecipeDependentIdHistory');
                                                    }

                                                    /** //Saving single product */
                                                }
                                            }

                                            /** // Soft Delete currently active records */

                                            /** saving new records */
                                            //$connection->begin();
                                            $this->loadModel('MeasurementTypeValues');
                                            $this->loadModel('BusinessUnits');
                                            $this->loadModel('ProcessParameters');
                                            $this->loadModel('RecipeParameters');
                                                    $this->loadModel('RecipeParameterValues');
                                            foreach($Data_to_insert_array as $kk=>$data_to_insert){
                                              //$res = $this->importRecipeSave($vv); 
                                                $users = $this->request->session()->read('Auth.User');
                                                $userid = $this->Auth->user('id');
                                                $recipe = $this->Recipes->newEntity();                                                
                                                //$this->loadModel('Tools');
                                                //$this->loadModel('ProcessType');
                                                $recipe_process_type = 0;
                                                
                                                $businessUnitId = $this->Auth->user('business_unit');
                                                $user_main_role_id = $this->request->session()->read('user_main_role_id');
                                                $user_role_id = $user_main_role_id;
                                                $recipe_name_change_permission = Configure::read('recipe_name_change_permission');
                                                $japan_id = Configure::read('japan_id');
                                                $sites = $this->BusinessUnits->find()->select(['Sites.id','Sites.currency_symbol'])->contain(['Sites'])->where(['BusinessUnits.id' => $businessUnitId])->hydrate(false)->first();
                                                $show_fileds = true;
                                                $selectedSites = '';
                                                $currencySymbol = "";
                                                $errorData = "";
                                                if(!empty($sites)){
                                                    $selectedSites = $sites['site']['id'];
                                                    $currencySymbol = $sites['site']['currency_symbol'];
                                                    if($japan_id){
                                                        foreach($japan_id as $k => $japan){
                                                            if($japan == $selectedSites){
                                                                $show_fileds = false;
                                                            }
                                                        }
                                                    }
                                                }
                                                $japanids = implode(',',$japan_id);
                                                //$this->loadModel('ProcessParameterValues');
                                                
                                                //$this->loadModel('MeasurementTypeValues');
                                                //$this->loadModel('Tools');
                
            
                                                $recipe_process_type = ($data_to_insert['process_types']) ? $data_to_insert['process_types'] : 0;
                                                $ptypeid = '';
                                                $toolsids = $data_to_insert['tool_id']; 
                                                
                                                $toolsdatas =  $this->Tools->get($toolsids);
                                                
                                                if(!empty($toolsdatas->process_type_id)){
                                                    $ptypedatas =  $this->ProcessType->get($toolsdatas->process_type_id);
                                                    $ptypeid = $ptypedatas->id;
                                                }

                                                /** *** Add New Parameters Values **** */

                                            
                                                $toolid = $data_to_insert['tool_id']; // hex id
                                                $newparamsval = $data_to_insert['process_params_vals'];
                                                $paramsadd = $data_to_insert['parameter'];
                                                $prvals = $data_to_insert['parameter_value'];
                                                
                                                $prvals1 = array();
                                            
               
                                                $rec_name = array();
                                                $recpsname = '';
                                                $connection = ConnectionManager::get('default');
                                                if(!empty($paramsadd) && isset($paramsadd)){
                                                 //   print_r($paramsadd); exit;
                                                foreach($paramsadd as $k=>$params1)
                                                {   
                                                    if($params1 != 0) {
                                                    $parameterdatas = $this->ProcessParameters->get($params1);
                                                    if($parameterdatas->include_in_recipe == 1)
                                                    {
                                                    if(!empty($prvals) && isset($prvals)){
                                                        foreach($prvals as $vals1) {
                                                                
                                                            $first_elemt = explode(",",$vals1);
                                                            if($first_elemt[0] == $params1){
                                                                $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                                                if($parameterdatas->parameter_name == "Thickness" && $resval1->measurement_unit == "nm"){

                                                                    if(!empty($resval1->common_measurement) && ($resval1->common_measurement != 0)){
                                                                        $resultformeasure = $this->ProcessParameterValues->find()->where(['common_measurement' => $resval1->common_measurement,'measurement_unit'=> 'nm']);
                                                                        $result = $resultformeasure->hydrate(false)->toArray(); 
                                                                        if(!empty($result) && (count($result) > 0)){
                                                                            foreach($result as $data){
                                                                                $rec_name[$parameterdatas->parameter_name][] = $data['parameter_value']."".$data['measurement_unit'];
                                                                                $prvals1[] = $data['process_parameter_id'].",".$data['id'];
                                                                            }
                                                                        }
                                                                    } else {

                                                                        $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                                                        if(!empty($resval1->parameter_value))
                                                                        {
                                                                            if(!empty($resval1->measurement_unit))
                                                                            {
                                                                                $rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value."".$resval1->measurement_unit;
                                                                                
                                                                                $prvals1 = $this->getRelatedMeasurement($first_elemt[0],$resval1->parameter_value,$resval1->measurement_unit,$prvals1);
                                                                                
                                                                            }
                                                                            else
                                                                            {
                                                                                $rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value;
                                                                                $prvals1[] = $resval1->process_parameter_id.",".$resval1->id;
                                                                            }  
                                                                        }
                                                                    }
                                                                }
                                                                
                                                                if($parameterdatas->parameter_name != "Thickness"){
                                                                    if(!empty($resval1->common_measurement) && ($resval1->common_measurement != 0)){
                                                                        $resultformeasure = $this->ProcessParameterValues->find()->where(['common_measurement' => $resval1->common_measurement]);
                                                                        $result = $resultformeasure->hydrate(false)->toArray(); 
                                                                        if(!empty($result) && (count($result) > 0)){
                                                                            foreach($result as $data){
                                                                                $rec_name[$parameterdatas->parameter_name][] = $data['parameter_value']."".$data['measurement_unit'];
                                                                                $prvals1[] = $data['process_parameter_id'].",".$data['id'];
                                                                            }
                                                                        }
                                                                    } else {

                                                                        $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                                                        if(!empty($resval1->parameter_value))
                                                                        {
                                                                            if(!empty($resval1->measurement_unit))
                                                                            {
                                                                                $rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value."".$resval1->measurement_unit;
                                                                                
                                                                                $prvals1 = $this->getRelatedMeasurement($first_elemt[0],$resval1->parameter_value,$resval1->measurement_unit,$prvals1);
                                                                                
                                                                            }
                                                                            else
                                                                            {
                                                                                $rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value;
                                                                                $prvals1[] = $resval1->process_parameter_id.",".$resval1->id;
                                                                            }  
                                                                        }
                                                                    }
                                                                }
                                                            }else{
                                                                if(!isset($rec_name[$parameterdatas->parameter_name])){
                                                                    $recipe_name_order = Configure::read('recipe_name_order_'.$recipe_process_type);
                                                                    if($recipe_name_order){
                                                                        
                                                                    }
                                                                }
                                                            }
                                                        }
                                                }
                                                if(!empty($newparamsval) && isset($newparamsval)){
                                                    foreach($newparamsval as $key => $value)
                                                    {
                                                        if($key == $params1 && !empty($key))
                                                        {
                                                            foreach($value as $ky=>$parval)
                                                            {

                                                                if(!empty($measurement) && !empty($measurement[$key]) && !empty($parval))
                                                                {
                                                                    if(!empty($measurement[$key][$ky])){
                                                                    $measuretypeval =  $this->MeasurementTypeValues->get($measurement[$key][$ky]); 
                                                                            
                                                                            if(!empty($measuretypeval->measurement_unit)){
                                                                                if($parameterdatas->parameter_name == "Thickness" && $measuretypeval->measurement_unit == "nm"){
                                                                                    $parval = $parval."".$measuretypeval->measurement_unit;
                                                                                }else if($parameterdatas->parameter_name == "Thickness" && $measuretypeval->measurement_unit != "nm"){
                                                                                    $parval = '';
                                                                                }
                                                                                if($parameterdatas->parameter_name != "Thickness"){
                                                                                    if($parval){
                                                                                        $parval = $parval."".$measuretypeval->measurement_unit;
                                                                                    }else{
                                                                                        $parval = "";
                                                                                    } 
                                                                                }                                   
                                                                            }
                                                                    }
                                                                }
                                                                if(empty($parval)){
                                                                        if(!isset($rec_name[$parameterdatas->parameter_name])){
                                                                            $recipe_name_order = Configure::read('recipe_name_order_'.$recipe_process_type);
                                                                            if($recipe_name_order){
                                                                                
                                                                            }
                                                                        }                                           
                                                                }else{
                                                                        $rec_name[$parameterdatas->parameter_name][] = $parval;
                                                                }
                                                            }
                                                        }
                                                    }              
                                                }
                                                }else{
                                                    if(!empty($prvals) && isset($prvals)){

                                                        foreach($prvals as $vals1)
                                                        {
                                                            $first_elemt = explode(",",$vals1);
                                                            if($first_elemt[0] == $params1){
                                                                $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                                                if($parameterdatas->parameter_name == "Thickness" && $resval1->measurement_unit == "nm"){

                                                                    if(!empty($resval1->common_measurement) && ($resval1->common_measurement != 0)){
                                                                        $resultformeasure = $this->ProcessParameterValues->find()->where(['common_measurement' => $resval1->common_measurement,'measurement_unit'=> 'nm']);
                                                                        $result = $resultformeasure->hydrate(false)->toArray(); 
                                                                        if(!empty($result) && (count($result) > 0)){
                                                                            foreach($result as $data){
                                                                                
                                                                                $prvals1[] = $data['process_parameter_id'].",".$data['id'];
                                                                            }
                                                                        }
                                                                    } else {

                                                                        $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                                                        if(!empty($resval1->parameter_value))
                                                                        {
                                                                            if(!empty($resval1->measurement_unit))
                                                                            {
                                                                            
                                                                                $prvals1 = $this->getRelatedMeasurement($first_elemt[0],$resval1->parameter_value,$resval1->measurement_unit,$prvals1);
                                                                            
                                                                            }
                                                                            else
                                                                            {
                                                                                
                                                                                $prvals1[] = $resval1->process_parameter_id.",".$resval1->id;
                                                                            }  
                                                                        }
                                                                    }
                                                                }
                                                                
                                                                if($parameterdatas->parameter_name != "Thickness"){
                                                                    if(!empty($resval1->common_measurement) && ($resval1->common_measurement != 0)){
                                                                        $resultformeasure = $this->ProcessParameterValues->find()->where(['common_measurement' => $resval1->common_measurement]);
                                                                        $result = $resultformeasure->hydrate(false)->toArray(); 
                                                                        if(!empty($result) && (count($result) > 0)){
                                                                            foreach($result as $data){
                                                                                
                                                                                $prvals1[] = $data['process_parameter_id'].",".$data['id'];
                                                                            }
                                                                        }
                                                                    } else {

                                                                        $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                                                        if(!empty($resval1->parameter_value))
                                                                        {
                                                                            if(!empty($resval1->measurement_unit))
                                                                            {
                                                                            
                                                                                $prvals1 = $this->getRelatedMeasurement($first_elemt[0],$resval1->parameter_value,$resval1->measurement_unit,$prvals1);
                                                                            
                                                                            }
                                                                            else
                                                                            {
                                                                            
                                                                                $prvals1[] = $resval1->process_parameter_id.",".$resval1->id;
                                                                            }  
                                                                        }
                                                                    }
                                                                }
                                                            }else{
                                                                if(!isset($rec_name[$parameterdatas->parameter_name])){
                                                                    $recipe_name_order = Configure::read('recipe_name_order_'.$recipe_process_type);
                                                                    if($recipe_name_order){
                                                                    
                                                                    }
                                                                }
                                                            }
                                                        }
                                                }
                                                }

                                            }
                                            else {
                                                throw new Exception("Invalid Process Parameter - ".$parameter_name_val[$k]); 
                                            
                                            }
                                        }
                                    }
                                    $process_type_include_in_naming_convention = Configure::read('process_type_include_in_naming_convention');            
                                            if(!empty($toolid))
                                            {
                                                $toolsdata1 =  $this->Tools->get($toolid);
                                                $processtypeid = '';
                                                if(!empty($toolsdata1->process_type_id))
                                                {
                                                    $process_type_ids = explode(",",$toolsdata1->process_type_id);                   
                                                    foreach($process_type_ids as $process_type_id){
                                                        if($process_type_id == $recipe_process_type){
                                                            $processtypeid = $process_type_id;
                                                        }
                                                    }
                                                    if(empty($processtypeid)){
                                                        $processtypeid = $process_type_ids[0];
                                                    }                  
                                                    $ptypedata =  $this->ProcessType->get($processtypeid);
                                                
                                                    if(!in_array($processtypeid, $process_type_include_in_naming_convention)){
                                                        $newRecipeArray = array();
                                                        if($rec_name > 0){
                                                            foreach($rec_name as $key => $recName){
                                                                $newRecipeArray[$key] = implode(", ",$recName);
                                                                //$newRecipeArray
                                                            }
                                                            $recpsname = implode(", ",$newRecipeArray);
                                                        }
                                                        

                                                        if(!empty($ptypedata->process_type) && !empty($recpsname)){
                                                            $recpsname = $recpsname."-".$ptypedata->process_type;
                                                        }
                                                        else{
                                                            $recpsname = $ptypedata->process_type;
                                                        }
                                                    }else{
                                                        if($rec_name > 0){
                                                            $rec_name = $this->recipeNameOrder($rec_name,$processtypeid,$toolsdata1->tool_name);
                                                        }   
                                                        if($rec_name){
                                                            $recpsname = implode(", ",$rec_name);
                                                        }
                                                        if(empty($recpsname)){
                                                            $recpsname = $ptypedata->process_type;
                                                        }
                                                    }
                                                

                                                }
                                            }else{
                                                if($recipe_process_type){
                                                    $ptypedata =  $this->ProcessType->get($recipe_process_type);
                                                    if(!in_array($recipe_process_type, $process_type_include_in_naming_convention)){
                                                        $newRecipeArray = array();
                                                        if($rec_name > 0){
                                                            foreach($rec_name as $key => $recName){
                                                                $newRecipeArray[$key] = implode(", ",$recName);
                                                                
                                                            }
                                                            $recpsname = implode(", ",$newRecipeArray);
                                                            
                                                        }
                                                        if(!empty($ptypedata->process_type) && !empty($recpsname)){
                                                            $recpsname = $recpsname."-".$ptypedata->process_type;
                                                        }
                                                        else{
                                                            $recpsname = $ptypedata->process_type;
                                                        }
                                                    }else{
                                                        if($rec_name > 0){
                                                            $rec_name = $this->recipeNameOrder($rec_name,$recipe_process_type);
                                                        }   
                                                        if($rec_name){
                                                            $recpsname = implode(", ",$rec_name);
                                                        }
                                                        if(empty($recpsname)){
                                                            $recpsname = $ptypedata->process_type;
                                                        }
                                                    }
                                                    
                                                }
                                            }
                                    
                                            $total_prms = count($paramsadd);
                                            $newpushval = array();
                                            $ppvalids = array();
                                            $prms = "";
                                            if (($newparamsval) && isset($newparamsval)) {
                                                
                                                for ($prms = 0; $prms < $total_prms; $prms++) {
                                                    $params = $paramsadd[$prms];
                                                    $measure = 0;
                                                    if ($params != 0) {
                                                    if (!empty($newparamsval[$params])) {
                                                        foreach ($newparamsval[$params] as $vals) {
                                                        
                                                            if (!empty($vals) && isset($vals)) {
                                                                if(!empty($measurement[$params])){
                                                                    $measval = $this->MeasurementTypeValues->get($measurement[$params][$measure]);
                                                                    if(in_array($measval->measurement_unit,array('Å','nm','µm')))
                                                                    {
                                                                            $data = $this->calculateMeasurements($vals,$measval->measurement_unit);
                                                                            $lastids = 0;
                                                                            for($measures = 0; $measures < 3; $measures++)
                                                                            {
                                                                                if($data['unit'][$measures] == "nm"){
                                                                                    $ppval = $this->ProcessParameterValues->find()->where(['process_parameter_id' => trim($paramsadd[$prms]),'parameter_value' => trim($data['value'][$measures]), 'measurement_unit' => trim($data['unit'][$measures]), 'status' => 0])->first();
                                                                                    if(empty($ppval)){
                                                                                    $processParameterValue = $this->ProcessParameterValues->newEntity();
                                                                                    $processParameterValue = $this->ProcessParameterValues->patchEntity($processParameterValue, $this->request->getData());
                                                                                    $processParameterValue->created_by = $userid;
                                                                                    $processParameterValue->process_parameter_id = $paramsadd[$prms];
                                                                                    $processParameterValue->parameter_value = $data['value'][$measures];
                                                                                    $processParameterValue->measurement_unit = $data['unit'][$measures];
                                                                                    $processParameterValue->organization = $users['business_unit'];
                                                                                    $processParameterValue->import_log_id = $data_to_insert['import_log_id'];
                                                                                    if($lastids != 0){
                                                                                    $processParameterValue->common_measurement = $lastids;
                                                                                    }
                                                                                    $param_vals_save = $this->ProcessParameterValues->save($processParameterValue);
                                                                                    $valsaveid = $param_vals_save->id;
                                                                                    if(($valsaveid) && ($measures == 0))
                                                                                    {
                                                                                        $lastids = $valsaveid;
                                                                                    }
                                                                                    $newpushval[] = $paramsadd[$prms] . "," . $valsaveid;
                                                                                    }
                                                                                    else
                                                                                    {
                                                                                        $ppids = ($ppval->process_parameter_id) ? $ppval->process_parameter_id : 0;
                                                                                        $ppvids = ($ppval->id) ? $ppval->id : 0;
                                                                                        $newpushval[] = $ppids . "," . $ppvids;
                                                                                    }
                                                                                }                                                    
                                                                            }
                                                                            if($lastids != 0){
                                                                            $this->ProcessParameterValues->updateAll(array("common_measurement"=>$lastids),array("id"=>$lastids));
                                                                            }
                                                                    }
                                                                    else
                                                                    {
                                                                                $ppval = $this->ProcessParameterValues->find()->where(['process_parameter_id' => trim($paramsadd[$prms]),'parameter_value' => trim($vals), 'measurement_unit' => trim($measval->measurement_unit), 'status' => 0])->first();

                                                                                if(empty($ppval)){
                                                                                $processParameterValue = $this->ProcessParameterValues->newEntity();
                                                                                $processParameterValue = $this->ProcessParameterValues->patchEntity($processParameterValue, $this->request->getData());
                                                                                $processParameterValue->created_by = $userid;
                                                                                $processParameterValue->process_parameter_id = $paramsadd[$prms];
                                                                                $processParameterValue->parameter_value = $vals;
                                                                                $processParameterValue->measurement_unit = $measval->measurement_unit;
                                                                                $processParameterValue->organization = $users['business_unit'];
                                                                                $processParameterValue->import_log_id = $data_to_insert['import_log_id'];
                                                                                $param_vals_save = $this->ProcessParameterValues->save($processParameterValue);
                                                                                $valsaveid = $param_vals_save->id;
                                                                                $newpushval[] = $paramsadd[$prms] . "," . $valsaveid;
                                                                                }
                                                                                else
                                                                                {
                                                                                    $ppids = ($ppval->process_parameter_id) ? $ppval->process_parameter_id : 0;
                                                                                    $ppvids = ($ppval->id) ? $ppval->id : 0;
                                                                                    $newpushval[] = $ppids . "," . $ppvids;
                                                                                }
                                                                    }
                                                                    $measure++;
                                                                }
                                                                else
                                                                {
                                                                        $ppval = $this->ProcessParameterValues->find()->where(['process_parameter_id' => trim($paramsadd[$prms]),'parameter_value' => trim($vals), 'status' => 0])->first();
                                                                        if(empty($ppval))
                                                                        {
                                                                            $processParameterValue = $this->ProcessParameterValues->newEntity();
                                                                            $processParameterValue = $this->ProcessParameterValues->patchEntity($processParameterValue, $this->request->getData());
                                                                            $processParameterValue->created_by = $userid;
                                                                            $processParameterValue->process_parameter_id = $paramsadd[$prms];
                                                                            $processParameterValue->parameter_value = $vals;
                                                                            $processParameterValue->organization = $users['business_unit'];
                                                                            $processParameterValue->import_log_id = $data_to_insert['import_log_id'];
                                                                        
                                                                            $param_vals_save = $this->ProcessParameterValues->save($processParameterValue);
                                                                            $valsaveid = $param_vals_save->id;
                                                                            $newpushval[] = $paramsadd[$prms] . "," . $valsaveid;
                                                                        }
                                                                        else
                                                                        {
                                                                            $ppids = ($ppval->process_parameter_id) ? $ppval->process_parameter_id : 0;
                                                                            $ppvids = ($ppval->id) ? $ppval->id : 0;
                                                                            $newpushval[] = $ppids . "," . $ppvids;
                                                                        }

                                                                }

                                                            }
                                                        }
                                                    }
                                                }
                                                
                                                }
                                            }    

                                            if(empty($prvals))
                                            {
                                                $prvals = array();
                                                $data_to_insert['parameter_value'] = array();
                                            }

                                            
                                            if(empty($prvals1))
                                            {
                                                $prvals1 = array();
                                                $data_to_insert['parameter_value'] = array();
                                            }
                                    

                                            if (count($newpushval) > 0 && isset($newpushval)) {
                                                $data_to_insert['parameter_value'] = array_merge($prvals1, $newpushval);
                                            }
                                            else
                                            {
                                                $data_to_insert['parameter_value'] = $prvals1;
                                            }
                                        
                                            $data_to_insert['parameter_value'] = array_unique($data_to_insert['parameter_value']); 
                                            
                                            /*** Remove Duplicate name ***/
                                            $comparedata = $data_to_insert['parameter_value'];

                                            /*
                                            array_walk($comparedata, function (&$v, $k) { $v = explode(",",$v); $v = $v[1]; }); 
                                            if(!empty($ptypeid))
                                            {
                                                $this->loadModel('RecipeParameterValues');
                                                $options = array(
                                                    'conditions' => array('RecipeParameterValues.process_type_id' => $ptypeid),
                                                    'group' => 'RecipeParameterValues.recipe_id'
                                                );

                                                $data = $this->RecipeParameterValues->find('all', $options)->select(['gc'=>'GROUP_CONCAT(RecipeParameterValues.process_parameter_value_id SEPARATOR ",")'])->toArray();
                                                if(!empty($data)){
                                                    foreach($data as $gendata)
                                                    {
                                                        $gcdata = explode(",",$gendata->gc);
                                                        if(count($gcdata) == count($comparedata))
                                                        {
                                                            $result=array_diff($gcdata,$comparedata);
                                                            if(empty($result))
                                                            {
                                                                $this->Flash->error(__('Recipe with same parameters values is already exist.'));
                                                                return $this->redirect(['action' => 'index']);
                                                            }
                                                        }
                                                    }
                                                }
                                            }
                                            */
                                            /*** Remove Duplicate name ***/

                                            /***** Add New Parameters Values *****/
                                            $selectedSites = $data_to_insert['site_id'];
                                            $recipe->created_by = $userid;
                                            if(isset($data_to_insert['virtual_recipe']) && $data_to_insert['virtual_recipe'] == 1){
                                                $recipe->virtual_recipe = $data_to_insert['virtual_recipe'];
                                                $recipe->recipe_name = $data_to_insert['recipe_name'];
                                            }else{
                                                if(!in_array($selectedSites, $japan_id)){
                                                    $recipe->recipe_name = $recpsname;  // auto created
                                                }else{
                                                    if(trim($data_to_insert['recipe_name']) == "" || $data_to_insert['recipe_name'] == NULL){
                                                        $recipe->recipe_name = $recpsname;  // auto created
                                                    } 
                                                    else {
                                                        $recipe->recipe_name = $data_to_insert['recipe_name'];
                                                    }
                                                }                     
                                            }
                                            $businessUnitId = $this->Auth->user('business_unit');
                                            $recipe->business_unit_id = $businessUnitId;
                                            $recipe->status = 0;
                                            $recipe->recipe_process_type = $recipe_process_type;
                                            $recipe->site_id=$data_to_insert['site_id'];
                                            $recipe->recipeid=($data_to_insert['recipeid']) ? $data_to_insert['recipeid'] : " ";
                                            $recipe->routeid=($data_to_insert['routeid']) ? $data_to_insert['routeid'] : " ";
                                            $recipe->process_step=$data_to_insert['process_step'];
                                            $recipe->work_order=$data_to_insert['work_order'];
                                            $recipe->tool_id=$data_to_insert['tool_id'];
                                            $recipe->pd_id=$data_to_insert['pd_id'];
                                            $recipe->process_types=$data_to_insert['process_types'];
                                            $recipe->department_id=$data_to_insert['department_id'];
                                            $recipe->virtual_cost =$data_to_insert['virtual_cost'];
                                            $recipe->virtual_recipe =$data_to_insert['virtual_recipe'];
                                            $recipe->import_log_id =$data_to_insert['import_log_id'];
                                    
                                            $recipe_save = $this->Recipes->save($recipe);
                                        
                                            
                                            if($recipe_save){
                                            
                                                $toolid = $recipe_save->tool_id;
                                                $tool_data = $this->Tools->find()->where(['id' => $toolid]);
                                                $process_type_data = $tool_data->hydrate(false)->toArray();
                                                if($recipe_process_type != 0 && !empty($recipe_process_type)){
                                                    $process_type = $recipe_process_type;
                                                }
                                                else if(empty($process_type_data[0]['process_type_id'])) {
                                                    $process_type = 0;
                                                } else {
                                                    $process_type = $process_type_data[0]['process_type_id'];
                                                }
                                            }
                                            else
                                            {
                                                $recipeerr= $recipe->getErrors();
                                            }
                                        
                                            if (!empty($recipe_save->id)) {

                                                if (!empty($data_to_insert['parameter']) && count($data_to_insert['parameter']) > 0 && !empty($data_to_insert['parameter_value'])) {
                                                    $parameters = $data_to_insert['parameter'];
                                                    
                                                    foreach ($parameters as $parameter) {
                                                        if (!empty($parameter)) {
                                                            $paramtr_vals = $data_to_insert['parameter_value'];
                                                            if (!empty($paramtr_vals)) {
                                                                $paramid_arr = array();
                                                                foreach ($paramtr_vals as $vals) {
                                                                    $paramsid = explode(",", $vals);
                                                                    $paramid_arr[] = $paramsid[0];
                                                                }
                                                                if (in_array($parameter, $paramid_arr)) {
                                                                    $recp_param = $this->RecipeParameters->newEntity();
                                                                    $recipe_parameter = $this->RecipeParameters->patchEntity($recp_param, $this->request->getData());
                                                                    $recipe_parameter->recipe_id = $recipe_save->id;
                                                                    $recipe_parameter->process_parameter_id = $parameter;
                                                                    $recipe_parameter->created_by = $userid;
                                                                    $recipe_parameter->process_type_id = $process_type;
                                                                    $recipe_parameter->import_log_id = $data_to_insert['import_log_id'];
                                                                
                                                                    $this->RecipeParameters->save($recipe_parameter);
                                                                }
                                                            }
                                                        }
                                                    }
                                                }

                                                if (!empty($data_to_insert['parameter_value']) && count($data_to_insert['parameter_value']) > 0) {
                                                    $parameter_value = $data_to_insert['parameter_value'];
                                                    
                                                    foreach ($parameter_value as $parameter_val) {
                                                    
                                                        if (!empty($parameter_val) && !empty($data_to_insert['parameter'])) {
                                                            $vals = explode(",", $parameter_val);
                                                            if (in_array($vals[0], $data_to_insert['parameter'])) {
                                                                $recp_param_value = $this->RecipeParameterValues->newEntity();
                                                                $recipe_parameter_val = $this->RecipeParameterValues->patchEntity($recp_param_value, $this->request->getData());
                                                                $recipe_parameter_val->recipe_id = $recipe_save->id;
                                                                $recipe_parameter_val->process_type_id = $process_type;
                                                                $recipe_parameter_val->process_parameter_id = $vals[0];
                                                                $recipe_parameter_val->process_parameter_value_id = $vals[1];
                                                                $recipe_parameter_val->import_log_id = $data_to_insert['import_log_id'];
                                                                $recipe_parameter_val->created_by = $userid;
                                                            
                                                                $this->RecipeParameterValues->save($recipe_parameter_val);
                                                            }
                                                        }
                                                    }
                                                }
                                                
                                                $modelArray = array('RecipeParameters','RecipeParameterValues','RecipeDependentIds');
                                                $historyData = $this->History->fetchHistoryData('Recipes',$recipe_save->id,'id',$modelArray);
                                            
                                                if($historyData){
                                                    $this->History->saveHistoryDatas($recipe_save->id,$historyData,'RecipeHistory','recipe_id','recipe_parameters','recipe_parameter_values','recipe_dependent_ids','RecipeParameterHistory','RecipeParameterValueHistory','RecipeDependentIdHistory');
                                                }
                                                
                                            // $this->Flash->success(__('The recipe has been saved.'));
                                            // return $this->redirect(['action' => 'index']);
                                            }
                                            if(isset($recipeerr)){
                                            if(isset($recipeerr['recipe_name']['_isUnique']))
                                                {
                                                        $this->Flash->error(__($recipeerr['recipe_name']['_isUnique']));
                                                    
                                                }
                                            else
                                            {
                                            // $this->Flash->error(__('The recipe could not be saved. Please, try again.'));
                                            
                            
                                            }
                                        }
                                        }
                                    }
                                         /** //Adding new records */
                                      
                                        
                                          
                                          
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
                                                         
                                      
                                 } else{
                                     if($headError != 0) {
                                        $this->Flash->error(__($err1)); 
                                     }
                                     if($error != 0) {
                                     $msg =  'Kindly re-verify the sheet data. There is error in '.$error.' row(s) of the imported sheet';
                                     $this->Flash->error(__($msg));
                                     }
                                 }
                                   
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
     $this->set(compact('sheetData','head_data','error','success','history','processType','err1','user_role_id','selectedSites'));
     $template = '/Admin/Recipes/Import/import_data';
        $this->render($template);
 }
    function importDataHistory(){
        $template = '/Admin/Recipes/Import/import_data_history';
        $this->render($template);
    }
    function rollBackSheetData($ImportLogId){
        $current_user_id = $this->Auth->user('id'); 
        $this->loadModel('ImportLogs');
        $this->loadModel('RecipeHistory');
        $this->loadModel('Recipes');

        $result = $this->ImportLogs->find()->update()->set([
                    'is_rolled_back' => 1,
                    'rolled_back_by' => $current_user_id,
                    'rolled_back_at' => date('Y-m-d H:i:s'),
                ])->where([
                    'id' => $ImportLogId
                ])->execute();
        $connection = ConnectionManager::get('default');         
         $current_records = $this->Recipes->find('list',['keyField' => 'id','valueField'=>'status'])->where(['import_log_id' => $ImportLogId])->hydrate(false)->toArray(); 
           //echo "<pre>"; print_r($current_records); exit;
            if(count($current_records) > 0) {
                foreach($current_records as $k=>$v) {
                    /** Saving single product */
                    $entity =  $this->Recipes->find('all')->where(['id'=>$k])->first();
                     $vv = [
                    'prev_status' => $v,
                    'modified_by' => $current_user_id,
                    'import_log_id' => null,
                    'deleted_by_import_id' => null,
                    'comments' => "deleted through rollback",
                    'modified' =>  date('Y-m-d H:i:s'),
                    'status' => 2
                ];
                     $patched = $this->Recipes->patchEntity($entity, $vv); 
                    $result = $this->Recipes->save($patched); 
                    
                    // Saving history
                    
                    $modelArray = array('RecipeParameters','RecipeParameterValues','RecipeDependentIds');
                    $historyData = $this->History->fetchHistoryData('Recipes',$k,'id',$modelArray);
                if($historyData){
                    $this->History->saveHistoryDatas($k,$historyData,'RecipeHistory','recipe_id','recipe_parameters','recipe_parameter_values','recipe_dependent_ids','RecipeParameterHistory','RecipeParameterValueHistory','RecipeDependentIdHistory');
                } 

                    /** //Saving single product */
                }
            }
        
        // $stmt = $connection->execute(
        //     'UPDATE wafer_types SET 
        //         prev_status= status,
        //         modified_by = '.$current_user_id.', 
        //         import_log_id = null, 
        //         deleted_by_import_id = null, 
        //         modified = "'.date('Y-m-d H:i:s').'", 
        //         status = 2 
        //         where status != 2'
        //     );
            
              $records = $this->RecipeHistory->find('list', ['keyField' => 'recipe_id', 'valueField' => 'prev_status'])->where(['deleted_by_import_id' => $ImportLogId])->hydrate(false)->toArray();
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
                   'comments'=> "activated through rollback",
                   'modified'=> date('Y-m-d H:i:s'),
                ];
            }
            //print_r($Data_to_update); exit;
                foreach($Data_to_update as $kk=>$vv){
            
            /** Saving single product */
            
                /** Saving single product */
                $entity =  $this->Recipes->find('all')->where(['id'=>$vv['id']])->first();
                
                $patched = $this->Recipes->patchEntity($entity, $vv); 
                $result = $this->Recipes->save($patched); 
                
                // Saving history
                
                $modelArray = array('RecipeParameters','RecipeParameterValues','RecipeDependentIds');
                $historyData = $this->History->fetchHistoryData('Recipes',$vv['id'],'id',$modelArray);
                if($historyData){
                    $this->History->saveHistoryDatas($vv['id'],$historyData,'RecipeHistory','recipe_id','recipe_parameters','recipe_parameter_values','recipe_dependent_ids','RecipeParameterHistory','RecipeParameterValueHistory','RecipeDependentIdHistory');
                }  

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
 function importHistory(){}

 function viewImportHistory($ImportLogId){
  // print_r($ImportLogId);
     $current_user_id = $this->Auth->user('id'); 
     $this->loadModel('RecipeHistory');
     $this->loadModel('RecipeParameterHistory');
     $this->loadModel('RecipeParameterValueHistory');
     $this->loadModel('ProcessParameterValueHistory'); 
     $history_data = $this->RecipeHistory->find('all')
     ->select([
         'RecipeHistory.recipe_id',
         'RecipeHistory.virtual_recipe',
         'RecipeHistory.recipe_name',
         'RecipeHistory.site_id',
         'RecipeHistory.id',
         'RecipeHistory.recipeid',
         'RecipeHistory.routeid',
         'RecipeHistory.virtual_cost',
         'RecipeHistory.recipe_type',
         'RecipeHistory.tool_id',
         'RecipeHistory.pd_id',
         'RecipeHistory.process_step',
         'RecipeHistory.work_order',
         'RecipeHistory.recipe_process_type',
         'RecipeHistory.virtual_cost',
         'new_records'=>"(select count(id) from recipe_history where recipe_id = RecipeHistory.recipe_id and id > RecipeHistory.id)"
         ])                         
      ->contain([
          'RecipeParameterHistory'=>function($q){
              return $q->select(['recipe_id','process_parameter_id','process_type_id'])->contain([
                  'ProcessParameters','ProcessType1'
              ]);
          },
        //  'RecipeParameterValues'=>function($q){
        //      return $q->select(['id','process_parameter_id','process_type_id','process_parameter_value_id']);
        //  },
         'RecipeParameterValueHistory'=>function($q){
             return $q->select(['recipe_id','process_parameter_id','process_type_id','process_parameter_value_id']);
         },
         'ProcessType1'=>function($q){
            return $q->select(['id','process_type']);
        },
        'ProcessParameters'=>function($q){
            return $q->select(['id','parameter_name']);
        },
         'Sites'=>function($q){
             return $q->select(['id','site_name']);
         },
         'Tools'=>function($q){
             return $q->select(['id','tool_name','hex_id']);
         }
         ])
         ->where(['RecipeHistory.import_log_id'=>$ImportLogId]);
          $parameters = array();
        // $parameters[$history->id][] = $importedParamValue;
         foreach ($history_data as $history) {
            $parameters[$history->id][] = $this->ajaxGetProcessParamsCsv($history->recipe_id, $history->tool_id,$history->recipe_process_type);
        }
      //  echo "<pre>";    print_r($parameters); exit;      
         $pType = $this->RecipeHistory->find('all')
         ->select(['RecipeHistory.recipe_process_type']) 
             ->where(['RecipeHistory.import_log_id'=>$ImportLogId])->first();
     //    echo "<pre>";    print_r($history_data); exit;                      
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
                      
     $this->set(compact('history_data','pType','parameters')); 
 }
function viewDataImportHistory($ImportLogId){
        
        $this->loadModel('RecipeHistory');
         
        $condition['RecipeHistory.import_log_id'] = $ImportLogId;            
        $condition['RecipeHistory.deleted_by_import_id IS'] = null;            
        $new_values = $this->RecipeHistory->find()->contain([
                'Sites'=>function($q){ return $q->select(['id','site_name']);
                },
                'RecipeParameterHistory'=>function($q){ return $q->select(['recipe_id','process_parameter_id','process_type_id'])->contain([
                'ProcessParameters','ProcessType1']);
                },
                //  'RecipeParameterValues'=>function($q){
                //      return $q->select(['id','process_parameter_id','process_type_id','process_parameter_value_id']);
                //  },
                'RecipeParameterValueHistory'=>function($q){
                    return $q->select(['recipe_id','process_parameter_id','process_type_id','process_parameter_value_id']);
                },
                'ProcessType1'=>function($q){
                    return $q->select(['id','process_type']);
                },
                'ProcessParameters'=>function($q){
                    return $q->select(['id','parameter_name']);
                },
                'Sites'=>function($q){
                    return $q->select(['id','site_name']);
                },
                'Tools'=>function($q){
                    return $q->select(['id','tool_name','hex_id']);
                }
                ])->where($condition)->hydrate(false)->toArray(); 
            
        $condition = [];    
        $condition['RecipeHistory.deleted_by_import_id'] = $ImportLogId;            
        $old_values = $this->RecipeHistory->find()->contain([
                'Sites'=>function($q){ return $q->select(['id','site_name']);
                },
                'RecipeParameterHistory'=>function($q){ return $q->select(['recipe_id','process_parameter_id','process_type_id'])->contain([
                'ProcessParameters','ProcessType1']);
                },
                //  'RecipeParameterValues'=>function($q){
                //      return $q->select(['id','process_parameter_id','process_type_id','process_parameter_value_id']);
                //  },
                'RecipeParameterValueHistory'=>function($q){
                    return $q->select(['recipe_id','process_parameter_id','process_type_id','process_parameter_value_id']);
                },
                'ProcessType1'=>function($q){
                    return $q->select(['id','process_type']);
                },
                'ProcessParameters'=>function($q){
                    return $q->select(['id','parameter_name']);
                },
                'Sites'=>function($q){
                    return $q->select(['id','site_name']);
                },
                'Tools'=>function($q){
                    return $q->select(['id','tool_name','hex_id']);
                }
                ])->where($condition)->hydrate(false)->toArray();     

                $parameters = array();
                $parameters_del = array();
        // $parameters[$history->id][] = $importedParamValue;
         foreach ($old_values as $history) {
            $parameters_del[$history['id']][] = $this->ajaxGetProcessParamsCsv($history['recipe_id'], $history['tool_id'],$history['recipe_process_type']);
        }
        foreach ($new_values as $history1) {
            $parameters[$history1['id']][] = $this->ajaxGetProcessParamsCsv($history1['recipe_id'], $history1['tool_id'],$history1['recipe_process_type']);
        }
       // print_r($parameters); exit;
         $pType = $this->RecipeHistory->find('all')
         ->select(['RecipeHistory.recipe_process_type']) 
             ->where(['RecipeHistory.import_log_id'=>$ImportLogId])->first();                 
        $this->set(compact('new_values','old_values','pType','parameters_del','parameters')); 
        $template = '/Admin/Recipes/Import/view_data_import_history';
        $this->render($template);
    }



    //rollback recepie with category josn search 
   function rollBackSheet($ImportLogId){

     $this->loadModel('RecipeHistory');
     $this->loadModel('RecipeParameterHistory');
     $this->loadModel('ProcessParameterValueHistory');
     $this->loadModel('RecipeParameterValueHistory');
     $this->loadModel('ImportLogs');
     $this->loadModel('ImportLogPairs');


        $current_user_id = $this->Auth->user('id'); 


       $getPrevoius = $this->ImportLogs->find()->where([
            'import_module' => 'recipes',
            'ImportLogs.id' => $ImportLogId
        ])
       ->contain(['ImportLogPairs'])
       ->first();

        if(isset($getPrevoius->import_log_pair) && (!empty($getPrevoius->import_log_pair))){


           $getPrevoiusPairs = $this->ImportLogPairs->find()->where([
                'pairs' => $getPrevoius->import_log_pair->pairs,
                'import_log_id >' => $ImportLogId
            ])
           ->hydrate(false)
           ->toArray();
            
        if(!empty($getPrevoius->import_log_pair)) {


             $import_log_idss = array_column($getPrevoiusPairs, 'import_log_id');  

            $result1 = $this->ImportLogs->find()->update()->set([
                'is_rolled_back' => 2,
                'rolled_back_by' => $current_user_id,
                'rolled_back_at' => date('Y-m-d H:i:s'),
                'comments' => 'rollbacked because the previous imports were rollbacked first'
            ])->where(['is_rolled_back IS NULL','import_module' => 'recipes',
                'id IN' => $import_log_idss
            ])->execute(); 

            /** delete import data done after this import*/
                $recipe_data = $this->Recipes->find('all')
                ->where(['import_log_id IN'=>$import_log_idss,'status'=>0])->hydrate(false)->toArray();

                if(!empty($recipe_data)) {
                foreach($recipe_data as $data) {
                $this->deletePreviousData($data['id']);
                }
                }
            /** // delete import data done after this import */
             }

        }

        $result = $this->ImportLogs->find()->update()->set([
            'is_rolled_back' => 1,
            'rolled_back_by' => $current_user_id,
            'rolled_back_at' => date('Y-m-d H:i:s'),
        ])->where([
            'id' => $ImportLogId
        ])->execute();


    $newArray = array();
     $history_data = $this->RecipeHistory->find('all')
                     ->select([ 
                         'id','recipe_id'                  
                         ])                         
                    ->where(['import_log_id'=>$ImportLogId,'status'=>0])->hydrate(false)->toArray(); 
    // foreach ( $history_data AS $key => $line ) { 
    //     if ( !in_array($line['recipe_id'], $usedVal) ) { 
    //         $usedVal[] = $line['recipe_id']; 
    //         $newArray[$key] = $line; 
    //     } 
    // } 
    // $history_data = $newArray;    
    $history_data_deleted = $this->RecipeHistory->find('all')
                    ->select(['id']) 
                    ->where(['deleted_by_import_id'=>$ImportLogId,'status'=>2])->hydrate(false)->toArray();  
    $aa =  array_merge($history_data,$history_data_deleted);        
     if (!empty($history_data)) {
         $connection = ConnectionManager::get('default');
         try{   
            $recordUpdated = 0;
            
            // Recipe Rollback
            foreach($aa as $k=>$v){
                $h_id = $v['id'];
                $type = (isset($v['recipe_id'])) ? 'new_insert' : 'existing';
              
                if(isset($v['recipe_id'])){
                    if(in_array($v['recipe_id'],$newArray)){
                        continue;
                    }
                } 
               // echo "<pre>"; print_r($v); exit;
                $recordUpdated = $this->rollBackSingleRecord($h_id,$recordUpdated,$ImportLogId,$type);
                if(isset($v['recipe_id'])) {
                    array_push($newArray,$v['recipe_id']);
                }
            }
            if(count($aa)==$recordUpdated){                        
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
     return $this->redirect(['action' => 'importDataHistory']);  

   }




  function rollBackSheetOLD($ImportLogId){
     $this->loadModel('RecipeHistory');
     $this->loadModel('RecipeParameterHistory');
     $this->loadModel('ProcessParameterValueHistory');
     $this->loadModel('RecipeParameterValueHistory');
     $this->loadModel('ImportLogs');
        $current_user_id = $this->Auth->user('id'); 
        $result = $this->ImportLogs->find()->update()->set([
            'is_rolled_back' => 1,
            'rolled_back_by' => $current_user_id,
            'rolled_back_at' => date('Y-m-d H:i:s'),
        ])->where([
            'id' => $ImportLogId
        ])->execute();
        $result1 = $this->ImportLogs->find()->update()->set([
            'is_rolled_back' => 2,
            'rolled_back_by' => $current_user_id,
            'rolled_back_at' => date('Y-m-d H:i:s'),
            'comments' => 'rollbacked because the previous imports were rollbacked first'
        ])->where(['import_module' => 'recipes',
            'id >' => $ImportLogId
        ])->execute(); 
        /** delete import data done after this import*/
        $recipe_data = $this->Recipes->find('all')
                     ->where(['import_log_id >'=>$ImportLogId,'status'=>0])->hydrate(false)->toArray();
        
        if(!empty($recipe_data)) {
            foreach($recipe_data as $data) {
                $this->deletePreviousData($data['id']);
            }
        }
        /** // delete import data done after this import */
     $history_data = $this->RecipeHistory->find('all')
                     ->select([ 
                         'id','recipe_id'                  
                         ])                         
                    ->where(['import_log_id'=>$ImportLogId,'status'=>0])->hydrate(false)->toArray();     
    $history_data_deleted = $this->RecipeHistory->find('all')
                    ->select(['id']) 
                    ->where(['deleted_by_import_id'=>$ImportLogId,'status'=>2])->hydrate(false)->toArray();  
    $aa =  array_merge($history_data,$history_data_deleted);        
     if (!empty($history_data)) {
         $connection = ConnectionManager::get('default');
         try{   
            $recordUpdated = 0;
            
            // Recipe Rollback
            foreach($aa as $k=>$v){
                $h_id = $v['id'];
                $type = (isset($v['recipe_id'])) ? 'new_insert' : 'existing';
                $recordUpdated = $this->rollBackSingleRecord($h_id,$recordUpdated,$ImportLogId,$type);
            }
            if(count($aa)==$recordUpdated){                        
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
     return $this->redirect(['action' => 'importDataHistory']);                 
      
 }

    function rollBackSingleRecord($h_id,$recordUpdated,$ImportLogId,$type){
        $current_user_id = $this->Auth->user('id');
        $this->loadModel('RecipeHistory');
        $this->loadModel('RecipeParameters');
        $this->loadModel('RecipeParameterValues');
        $current_record = $this->RecipeHistory->find('all')->where(['id'=>$h_id])->first(); 
        //$last_record = $this->RecipeHistory->find('all')->where(['id <'=>$h_id,'recipe_id'=>$current_record->recipe_id,'deleted_by_import_id'=>$ImportLogId])->order(['id'=>'desc'])->first();
        $historyId = (!empty($current_record)) ? $current_record['id'] : 0;
        if(!empty($current_record)) {
            $process_param_history = $this->RecipeHistory->get($historyId, ['contain' => ['RecipeParameterHistory' => function($q){ return $q->order(['RecipeParameterHistory.process_parameter_id' => 'ASC']);},'RecipeParameterHistory.RecipeParameterValueHistoryLeft.ProcessParameterValues','RecipeParameterHistory.ProcessParameters']])->toArray();
        }
         /** Recipes Table */
         if($type !== 'new_insert'){
            $data = [                        
                'virtual_recipe' => $current_record->virtual_recipe,
                'recipe_name' => $current_record->recipe_name,
                'recipeid'=> $current_record->recipeid,
                'routeid'=> $current_record->routeid,
                'recipe_type'=> $current_record->recipe_type,
                'pd_id'=> $current_record->pd_id,
                'site_id'=> $current_record->site_id,
                'business_unit_id' =>  $current_record->business_unit_id,
                'department_id' =>  $current_record->department_id,
                'cost'=> $current_record->cost,
                'recipe_process_type'=> $current_record->recipe_process_type,   
                'description'=> $current_record->description,   
                'process_step'=> $current_record->process_step,   
                'work_order'=> $current_record->work_order,   
                'tool_id'=> $current_record->tool_id,                         
                'comments'=> "activated through rollback",       
                'status'=> $current_record->prev_status,
                'modified_by'=> $current_user_id,
                'modified'=> date('Y-m-d H:i:s'),
                'import_log_id'=> null 
            ];
        }else{
            $data = [
                'status'=>2,
                'modified_by'=>$current_user_id,
                'modified'=>date('Y-m-d H:i:s'),
                'import_log_id'=> null
            ] ;                          
        }
        
        /** Recipe Parameters */
        if(!empty($process_param_history['recipe_parameter_history']))
        {
        
            $this->RecipeParameters->deleteAll(['recipe_id'=>$current_record->recipe_id]);
            $this->RecipeParameterValues->deleteAll(['recipe_id'=>$current_record->recipe_id]);
            $recipeParamArray = $process_param_history['recipe_parameter_history'];
            foreach ($recipeParamArray as $recipeParamArr ) {
            
                /** Recipe Parameter value */
                if(!empty($recipeParamArr['RecipeParameterValueHistory'])) {
                    
                    $recipeParamValArray = $recipeParamArr['RecipeParameterValueHistory'];
                    foreach ($recipeParamValArray as $recipeParamValArr ) { 
                        $recp_param_val = $this->RecipeParameterValues->newEntity();
                        $dataArr5 = [
                        'recipe_id' => $current_record->recipe_id,
                        'process_type_id' => $recipeParamValArr['process_type_id'],
                        'process_parameter_id'=> $recipeParamValArr['process_parameter_id'], 
                        'process_parameter_value_id'=> $recipeParamValArr['process_parameter_value_id'],
                        'status'=> $recipeParamValArr['status'],
                        'created_by'=> $current_user_id,
                        'modified_by'=> $current_user_id,
                        'modified'=> date('Y-m-d H:i:s'),
                        'import_log_id'=> null 
                        ];

                        $recipe_parameter_val = $this->RecipeParameterValues->patchEntity($recp_param_val, $dataArr5);
                        $rrr = $this->RecipeParameterValues->save($recipe_parameter_val);
                        
                    } 
                } 
                /** // Recipe Parameter value */
                $recp_param = $this->RecipeParameters->newEntity();
                $dataArr = [
                    'recipe_id' => $current_record->recipe_id,
                    'process_type_id' => $recipeParamArr['process_type_id'],
                    'process_parameter_id'=> $recipeParamArr['process_parameter_id'], 
                    'status'=> $recipeParamArr['status'],
                    'created_by'=> $current_user_id,
                // 'modified_by'=> $current_user_id,
                // 'modified'=> date('Y-m-d H:i:s'),
                    'import_log_id'=> null 
                    ];
                    
                $recipe_parameter = $this->RecipeParameters->patchEntity($recp_param, $dataArr);
                $this->RecipeParameters->save($recipe_parameter);
            }  
        }
        /** // Recipe Parameters */


        $mainDBrecord = $this->Recipes->find('all')->where(['id'=>$current_record->recipe_id])->first();
            
        if($mainDBrecord){
            $patched = $this->Recipes->patchEntity($mainDBrecord, $data);                             
            $result = $this->Recipes->save($patched);
            if($result){                
                $modelArray = array('RecipeParameters','RecipeParameterValues','RecipeDependentIds');
                $historyData = $this->History->fetchHistoryData('Recipes',$result->id,'id',$modelArray);
                if($historyData){
                    $this->History->saveHistoryDatas($result->id,$historyData,'RecipeHistory','recipe_id','recipe_parameters','recipe_parameter_values','recipe_dependent_ids','RecipeParameterHistory','RecipeParameterValueHistory','RecipeDependentIdHistory');
                }                 
                $recordUpdated++;
            }
        }
        return $recordUpdated;
    }

 function sampleFile($type = null){
    $pname = '';
     if($type) {
        $this->loadModel('ProcessType');
        $datas = $this->getProcessParam($type); 
        $name  = $this->ProcessType->find('all')->select(['process_type'])->where(['ProcessType.id =' => $type])->hydrate(false)->first();
        $pname = $name['process_type'];
    }
    $header_data = [
         'ID (If empty new record will be added)',
         'Site Name (Required)',
         'Recipe Name (Required)',
         'Logical Recipe (Required)',
         'PD ID (Optional)',
         'Tool Hex ID (Required)',
         'Tool Name (Required)',
         'Recipe Type (Optional)',
         'Virtual Recipe (Optional(Yes/No))',
         'Main PD ID(Required)',
         'Process Step (Optional)',
         'Work Order (Optional)',
         'Cost (Optional)',
         'Process Area (Required)'
         
     ];
    if(!empty($datas)){
        foreach($datas as $data){
        array_push($header_data,$data['parameter_name'].' (Optional)');
        }
    }
    $this->export_sheet($header_data,$pname.'Recipe_sample_template');
     exit;
 }
 function sampleDataFile($type = null){
         $pname = '';
     if($type) {
        $this->loadModel('ProcessType');
        $datas = $this->getProcessParam($type); 
        $name  = $this->ProcessType->find('all')->select(['process_type'])->where(['ProcessType.id =' => $type])->hydrate(false)->first();
        $pname = $name['process_type'];
    }
    $header_data = [
         'Site Name (Required)',
         'Recipe Name (Required)',
         'Logical Recipe (Required)',
         'PD ID (Required)',
         'Tool Hex ID (Required)',
         'Tool Name (Required)',
         'Recipe Type (Optional)',
         'Virtual Recipe (Optional(Yes/No))',
         'Main PD ID(Optional)',
         'Process Step (Optional)',
         'Work Order (Optional)',
         '# Of Process (Optional)',
         'Cost (Optional)',
         'Process Area (Required)'
         
     ];
    if(!empty($datas)){
        foreach($datas as $data){
        array_push($header_data,$data['parameter_name'].' (Optional)');
        }
    }
    $this->export_sheet($header_data,$pname.'Recipe_sample_template');
     exit;
 }
    private function getProcessParam($recipe_ptype) {
        if (!empty($recipe_ptype)) {
            $this->loadModel('ProcessParameters');
            $ptype = $recipe_ptype;
            $processParameter = $this->ProcessParameters->find('all')->select(['id','parameter_name'])->where(['ProcessParameters.process_type_id =' => $ptype, 'ProcessParameters.status' => 0])->order(['ProcessParameters.parameter_name'=>'ASC']);
            return $processParameter->hydrate(false)->toArray();
        }
    }
 /** //import Process */



    private function importRecipeSave($data_to_insert)
{
    $users = $this->request->session()->read('Auth.User');
        $userid = $this->Auth->user('id');
        $recipe = $this->Recipes->newEntity();
        $this->loadModel('MeasurementTypeValues');
        $this->loadModel('Tools');
        $this->loadModel('ProcessType');
        $recipe_process_type = 0;
        $this->loadModel('BusinessUnits');
        $businessUnitId = $this->Auth->user('business_unit');
        $user_main_role_id = $this->request->session()->read('user_main_role_id');
        $user_role_id = $user_main_role_id;
        $recipe_name_change_permission = Configure::read('recipe_name_change_permission');
        $japan_id = Configure::read('japan_id');
        $sites = $this->BusinessUnits->find()->select(['Sites.id','Sites.currency_symbol'])->contain(['Sites'])->where(['BusinessUnits.id' => $businessUnitId])->hydrate(false)->first();
        $show_fileds = true;
        $selectedSites = '';
        $currencySymbol = "";
        if(!empty($sites)){
            $selectedSites = $sites['site']['id'];
            $currencySymbol = $sites['site']['currency_symbol'];
            if($japan_id){
                foreach($japan_id as $k => $japan){ 
                    if($japan == $selectedSites){
                        $show_fileds = false;
                    }
                }
            }
//            if($japan_id[0] == $selectedSites){
//                $show_wafer_type = false;
//            }
        }
        $japanids = implode(',',$japan_id);
                $this->loadModel('ProcessParameterValues');
                $this->loadModel('ProcessParameters');
                $this->loadModel('MeasurementTypeValues');
                $this->loadModel('Tools');
              //  $errorsCount =  count($errors);
          //  if(empty($errors) && $errorsCount <= 1){
                $recipe_process_type = ($data_to_insert['process_types']) ? $data_to_insert['process_types'] : 0;
                $ptypeid = '';
                $toolsids = $data_to_insert['tool_id']; 
                // $toolsdatas =  $this->Tools->get($toolsids);
                // if(!empty($toolsdatas->process_type_id))
                // {
                //    $ptypedatas =  $this->ProcessType->get($toolsdatas->process_type_id);
                //    $ptypeid = $ptypedatas->id;
                // }

                /** *** Add New Parameters Values **** */

              // print_r( $toolsids); exit;
                $toolid = $data_to_insert['tool_id']; // hex id
                $newparamsval = $data_to_insert['process_params_vals'];
                $paramsadd = $data_to_insert['parameter'];
                $prvals = $data_to_insert['parameter_value'];
           
                $prvals1 = array();
              //  $measurement = $this->request->getData('measure_type');
               
                $rec_name = array();
                $recpsname = '';
                $connection = ConnectionManager::get('default');
                if(!empty($paramsadd) && isset($paramsadd)){
                 // echo "----";  print_r($paramsadd); exit;
                foreach($paramsadd as $params1)
                { // exit;
                    if($params1 != 0) {
                    $parameterdatas = $this->ProcessParameters->get($params1);
                    if($parameterdatas->include_in_recipe == 1)
                    {
                       if(!empty($prvals) && isset($prvals)){

                            foreach($prvals as $vals1)
                            {
                               // print_r($prvals);
                                $first_elemt = explode(",",$vals1);
                                if($first_elemt[0] == $params1){
                                    $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                    if($parameterdatas->parameter_name == "Thickness" && $resval1->measurement_unit == "nm"){

                                        if(!empty($resval1->common_measurement) && ($resval1->common_measurement != 0)){
                                            $resultformeasure = $this->ProcessParameterValues->find()->where(['common_measurement' => $resval1->common_measurement,'measurement_unit'=> 'nm']);
                                            $result = $resultformeasure->hydrate(false)->toArray(); 
                                            if(!empty($result) && (count($result) > 0)){
                                                foreach($result as $data){
                                                    $rec_name[$parameterdatas->parameter_name][] = $data['parameter_value']."".$data['measurement_unit'];
                                                    $prvals1[] = $data['process_parameter_id'].",".$data['id'];
                                                }
                                            }
                                        } else {

                                            $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                            if(!empty($resval1->parameter_value))
                                            {
                                                if(!empty($resval1->measurement_unit))
                                                {
                                                    $rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value."".$resval1->measurement_unit;
                                                    //echo $first_elemt[0].",".$first_elemt[1].",".$resval1->measurement_unit;
                                                    $prvals1 = $this->getRelatedMeasurement($first_elemt[0],$resval1->parameter_value,$resval1->measurement_unit,$prvals1);
                                                    //$prvals1[] = $returndata;
                                                }
                                                else
                                                {
                                                    $rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value;
                                                    $prvals1[] = $resval1->process_parameter_id.",".$resval1->id;
                                                }  
                                            }
                                        }
                                    }
                                    
                                    if($parameterdatas->parameter_name != "Thickness"){
                                        if(!empty($resval1->common_measurement) && ($resval1->common_measurement != 0)){
                                            $resultformeasure = $this->ProcessParameterValues->find()->where(['common_measurement' => $resval1->common_measurement]);
                                            $result = $resultformeasure->hydrate(false)->toArray(); 
                                            if(!empty($result) && (count($result) > 0)){
                                                foreach($result as $data){
                                                    $rec_name[$parameterdatas->parameter_name][] = $data['parameter_value']."".$data['measurement_unit'];
                                                    $prvals1[] = $data['process_parameter_id'].",".$data['id'];
                                                }
                                            }
                                        } else {

                                            $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                            if(!empty($resval1->parameter_value))
                                            {
                                                if(!empty($resval1->measurement_unit))
                                                {
                                                    $rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value."".$resval1->measurement_unit;
                                                    //echo $first_elemt[0].",".$first_elemt[1].",".$resval1->measurement_unit;
                                                    $prvals1 = $this->getRelatedMeasurement($first_elemt[0],$resval1->parameter_value,$resval1->measurement_unit,$prvals1);
                                                    //$prvals1[] = $returndata;
                                                }
                                                else
                                                {
                                                    $rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value;
                                                    $prvals1[] = $resval1->process_parameter_id.",".$resval1->id;
                                                }  
                                            }
                                        }
                                    }
                                }else{
                                    if(!isset($rec_name[$parameterdatas->parameter_name])){
                                        $recipe_name_order = Configure::read('recipe_name_order_'.$recipe_process_type);
                                        if($recipe_name_order){
                                            //$rec_name[$parameterdatas->parameter_name] = "NOT";
                                        }
                                    }
                                }
                            }
                       }
                       if(!empty($newparamsval) && isset($newparamsval)){
                           foreach($newparamsval as $key => $value)
                           {
                               if($key == $params1 && !empty($key))
                               {
                                   foreach($value as $ky=>$parval)
                                   {

                                       if(!empty($measurement) && !empty($measurement[$key]) && !empty($parval))
                                       {
                                           if(!empty($measurement[$key][$ky])){
                                           $measuretypeval =  $this->MeasurementTypeValues->get($measurement[$key][$ky]); 
                                                //pr($measuretypeval);
                                                if(!empty($measuretypeval->measurement_unit)){
                                                    if($parameterdatas->parameter_name == "Thickness" && $measuretypeval->measurement_unit == "nm"){
                                                        $parval = $parval."".$measuretypeval->measurement_unit;
                                                    }else if($parameterdatas->parameter_name == "Thickness" && $measuretypeval->measurement_unit != "nm"){
                                                        $parval = '';
                                                    }
                                                    if($parameterdatas->parameter_name != "Thickness"){
                                                        if($parval){
                                                            $parval = $parval."".$measuretypeval->measurement_unit;
                                                        }else{
                                                            $parval = "";
                                                        } 
                                                    }                                   
                                                }
                                           }
                                       }
                                       if(empty($parval)){
                                            if(!isset($rec_name[$parameterdatas->parameter_name])){
                                                $recipe_name_order = Configure::read('recipe_name_order_'.$recipe_process_type);
                                                if($recipe_name_order){
                                                    //$parval = "NOT";
                                                }
                                            }                                           
                                       }else{
                                            $rec_name[$parameterdatas->parameter_name][] = $parval;
                                       }
                                   }
                               }
                           }              
                       }
                    }else{
                        if(!empty($prvals) && isset($prvals)){

                            foreach($prvals as $vals1)
                            {
                                $first_elemt = explode(",",$vals1);
                                if($first_elemt[0] == $params1){
                                    $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                    if($parameterdatas->parameter_name == "Thickness" && $resval1->measurement_unit == "nm"){

                                        if(!empty($resval1->common_measurement) && ($resval1->common_measurement != 0)){
                                            $resultformeasure = $this->ProcessParameterValues->find()->where(['common_measurement' => $resval1->common_measurement,'measurement_unit'=> 'nm']);
                                            $result = $resultformeasure->hydrate(false)->toArray(); 
                                            if(!empty($result) && (count($result) > 0)){
                                                foreach($result as $data){
                                                    //$rec_name[$parameterdatas->parameter_name][] = $data['parameter_value']."".$data['measurement_unit'];
                                                    $prvals1[] = $data['process_parameter_id'].",".$data['id'];
                                                }
                                            }
                                        } else {

                                            $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                            if(!empty($resval1->parameter_value))
                                            {
                                                if(!empty($resval1->measurement_unit))
                                                {
                                                    //$rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value."".$resval1->measurement_unit;
                                                    //echo $first_elemt[0].",".$first_elemt[1].",".$resval1->measurement_unit;
                                                    $prvals1 = $this->getRelatedMeasurement($first_elemt[0],$resval1->parameter_value,$resval1->measurement_unit,$prvals1);
                                                    //$prvals1[] = $returndata;
                                                }
                                                else
                                                {
                                                    //$rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value;
                                                    $prvals1[] = $resval1->process_parameter_id.",".$resval1->id;
                                                }  
                                            }
                                        }
                                    }
                                    
                                    if($parameterdatas->parameter_name != "Thickness"){
                                        if(!empty($resval1->common_measurement) && ($resval1->common_measurement != 0)){
                                            $resultformeasure = $this->ProcessParameterValues->find()->where(['common_measurement' => $resval1->common_measurement]);
                                            $result = $resultformeasure->hydrate(false)->toArray(); 
                                            if(!empty($result) && (count($result) > 0)){
                                                foreach($result as $data){
                                                    //$rec_name[$parameterdatas->parameter_name][] = $data['parameter_value']."".$data['measurement_unit'];
                                                    $prvals1[] = $data['process_parameter_id'].",".$data['id'];
                                                }
                                            }
                                        } else {

                                            $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                            if(!empty($resval1->parameter_value))
                                            {
                                                if(!empty($resval1->measurement_unit))
                                                {
                                                    //$rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value."".$resval1->measurement_unit;
                                                    //echo $first_elemt[0].",".$first_elemt[1].",".$resval1->measurement_unit;
                                                    $prvals1 = $this->getRelatedMeasurement($first_elemt[0],$resval1->parameter_value,$resval1->measurement_unit,$prvals1);
                                                    //$prvals1[] = $returndata;
                                                }
                                                else
                                                {
                                                    //$rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value;
                                                    $prvals1[] = $resval1->process_parameter_id.",".$resval1->id;
                                                }  
                                            }
                                        }
                                    }
                                }else{
                                    if(!isset($rec_name[$parameterdatas->parameter_name])){
                                        $recipe_name_order = Configure::read('recipe_name_order_'.$recipe_process_type);
                                        if($recipe_name_order){
                                            //$rec_name[$parameterdatas->parameter_name] = "NOT";
                                        }
                                    }
                                }
                            }
                       }
                    }

                }
                else {
                     throw new Exception("Invalid Process Parameter"); 
                }
            }
        }
                    $process_type_include_in_naming_convention = Configure::read('process_type_include_in_naming_convention');            
                    if(!empty($toolid))
                    {
                    $toolsdata1 =  $this->Tools->get($toolid);
                    $processtypeid = '';
                    if(!empty($toolsdata1->process_type_id))
                    {
                        $process_type_ids = explode(",",$toolsdata1->process_type_id);                   
                        foreach($process_type_ids as $process_type_id){
                            if($process_type_id == $recipe_process_type){
                                $processtypeid = $process_type_id;
                            }
                        }
                        if(empty($processtypeid)){
                            $processtypeid = $process_type_ids[0];
                        }                  
                        $ptypedata =  $this->ProcessType->get($processtypeid);
                       
                        if(!in_array($processtypeid, $process_type_include_in_naming_convention)){
                            $newRecipeArray = array();
                            if($rec_name > 0){
                                foreach($rec_name as $key => $recName){
                                    $newRecipeArray[$key] = implode(", ",$recName);
                                    //$newRecipeArray
                                }
                                $recpsname = implode(", ",$newRecipeArray);
                            }
                            
//                            if($rec_name > 0){
//                                //$filter_arr = (in_array($recipe_process_type,array(3,16))) ? array_reverse(array_filter($rec_name)) : array_filter($rec_name);
//                                $recpsname = implode(", ",$rec_name);
//                            }
                            if(!empty($ptypedata->process_type) && !empty($recpsname)){
                                $recpsname = $recpsname."-".$ptypedata->process_type;
                            }
                            else{
                                $recpsname = $ptypedata->process_type;
                            }
                        }else{
                            if($rec_name > 0){
                                $rec_name = $this->recipeNameOrder($rec_name,$processtypeid,$toolsdata1->tool_name);
                            }   
                            if($rec_name){
                                $recpsname = implode(", ",$rec_name);
                            }
                            if(empty($recpsname)){
                                $recpsname = $ptypedata->process_type;
                            }
                        }
                       
//                       if(!empty($recpsname))
//                       {
//                            $recpsname = $recpsname."-".$ptypedata->process_type;
//                       }
//                       else
//                       {
//                            $recpsname = $ptypedata->process_type;
//                       }
                    }
                }else{
                    if($recipe_process_type){
                        $ptypedata =  $this->ProcessType->get($recipe_process_type);
                        if(!in_array($recipe_process_type, $process_type_include_in_naming_convention)){
                            $newRecipeArray = array();
                            if($rec_name > 0){
                                foreach($rec_name as $key => $recName){
                                    $newRecipeArray[$key] = implode(", ",$recName);
                                    //$newRecipeArray
                                }
                                $recpsname = implode(", ",$newRecipeArray);
                                //$filter_arr = (in_array($recipe_process_type,array(3,16))) ? array_reverse(array_filter($rec_name)) : array_filter($rec_name);
                                //$recpsname = implode(", ",$rec_name);
                            }
                            if(!empty($ptypedata->process_type) && !empty($recpsname)){
                                $recpsname = $recpsname."-".$ptypedata->process_type;
                            }
                            else{
                                $recpsname = $ptypedata->process_type;
                            }
                        }else{
                            if($rec_name > 0){
                                $rec_name = $this->recipeNameOrder($rec_name,$recipe_process_type);
                            }   
                            if($rec_name){
                                $recpsname = implode(", ",$rec_name);
                            }
                            if(empty($recpsname)){
                                $recpsname = $ptypedata->process_type;
                            }
                        }
                        
                    }
                }
                
                $total_prms = count($paramsadd);
                $newpushval = array();
                $ppvalids = array();
                $prms = "";
                if (($newparamsval) && isset($newparamsval)) {
                    for ($prms = 0; $prms < $total_prms; $prms++) {
                        $params = $paramsadd[$prms];
                        $measure = 0;
                        if ($params != 0) {
                        if (!empty($newparamsval[$params])) {
                            foreach ($newparamsval[$params] as $vals) {
                               
                                if (!empty($vals) && isset($vals)) {
                                    if(!empty($measurement[$params])){
                                        $measval = $this->MeasurementTypeValues->get($measurement[$params][$measure]);
                                        if(in_array($measval->measurement_unit,array('Å','nm','µm')))
                                        {
                                                $data = $this->calculateMeasurements($vals,$measval->measurement_unit);
                                                $lastids = 0;
                                                for($measures = 0; $measures < 3; $measures++)
                                                {
                                                    if($data['unit'][$measures] == "nm"){
                                                        $ppval = $this->ProcessParameterValues->find()->where(['process_parameter_id' => trim($paramsadd[$prms]),'parameter_value' => trim($data['value'][$measures]), 'measurement_unit' => trim($data['unit'][$measures]), 'status' => 0])->first();
                                                        if(empty($ppval)){
                                                        $processParameterValue = $this->ProcessParameterValues->newEntity();
                                                        $processParameterValue = $this->ProcessParameterValues->patchEntity($processParameterValue, $this->request->getData());
                                                        $processParameterValue->created_by = $userid;
                                                        $processParameterValue->process_parameter_id = $paramsadd[$prms];
                                                        $processParameterValue->parameter_value = $data['value'][$measures];
                                                        $processParameterValue->measurement_unit = $data['unit'][$measures];
                                                        $processParameterValue->organization = $users['business_unit'];
                                                        $processParameterValue->import_log_id = $data_to_insert['import_log_id'];
                                                        if($lastids != 0){
                                                          $processParameterValue->common_measurement = $lastids;
                                                        }
                                                        $param_vals_save = $this->ProcessParameterValues->save($processParameterValue);
                                                        $valsaveid = $param_vals_save->id;
                                                        if(($valsaveid) && ($measures == 0))
                                                        {
                                                            $lastids = $valsaveid;
                                                        }
                                                        $newpushval[] = $paramsadd[$prms] . "," . $valsaveid;
                                                        }
                                                        else
                                                        {
                                                            $ppids = ($ppval->process_parameter_id) ? $ppval->process_parameter_id : 0;
                                                            $ppvids = ($ppval->id) ? $ppval->id : 0;
                                                            $newpushval[] = $ppids . "," . $ppvids;
                                                        }
                                                    }                                                    
                                                }
                                                if($lastids != 0){
                                                $this->ProcessParameterValues->updateAll(array("common_measurement"=>$lastids),array("id"=>$lastids));
                                                }
                                        }
                                        else
                                        {
                                                    $ppval = $this->ProcessParameterValues->find()->where(['process_parameter_id' => trim($paramsadd[$prms]),'parameter_value' => trim($vals), 'measurement_unit' => trim($measval->measurement_unit), 'status' => 0])->first();

                                                    if(empty($ppval)){
                                                    $processParameterValue = $this->ProcessParameterValues->newEntity();
                                                    $processParameterValue = $this->ProcessParameterValues->patchEntity($processParameterValue, $this->request->getData());
                                                    $processParameterValue->created_by = $userid;
                                                    $processParameterValue->process_parameter_id = $paramsadd[$prms];
                                                    $processParameterValue->parameter_value = $vals;
                                                    $processParameterValue->measurement_unit = $measval->measurement_unit;
                                                    $processParameterValue->organization = $users['business_unit'];
                                                    $processParameterValue->import_log_id = $data_to_insert['import_log_id'];
                                                    $param_vals_save = $this->ProcessParameterValues->save($processParameterValue);
                                                    $valsaveid = $param_vals_save->id;
                                                    $newpushval[] = $paramsadd[$prms] . "," . $valsaveid;
                                                    }
                                                    else
                                                    {
                                                        $ppids = ($ppval->process_parameter_id) ? $ppval->process_parameter_id : 0;
                                                        $ppvids = ($ppval->id) ? $ppval->id : 0;
                                                        $newpushval[] = $ppids . "," . $ppvids;
                                                    }
                                        }
                                        $measure++;
                                    }
                                    else
                                    {
                                            $ppval = $this->ProcessParameterValues->find()->where(['process_parameter_id' => trim($paramsadd[$prms]),'parameter_value' => trim($vals), 'status' => 0])->first();
                                            if(empty($ppval))
                                            {
                                                $processParameterValue = $this->ProcessParameterValues->newEntity();
                                                $processParameterValue = $this->ProcessParameterValues->patchEntity($processParameterValue, $this->request->getData());
                                                $processParameterValue->created_by = $userid;
                                                $processParameterValue->process_parameter_id = $paramsadd[$prms];
                                                $processParameterValue->parameter_value = $vals;
                                                $processParameterValue->organization = $users['business_unit'];
                                                $processParameterValue->import_log_id = $data_to_insert['import_log_id'];
                                                //$processParameterValue->measurement_unit = $measurement[$params][$measure];
                                                $param_vals_save = $this->ProcessParameterValues->save($processParameterValue);
                                                $valsaveid = $param_vals_save->id;
                                                $newpushval[] = $paramsadd[$prms] . "," . $valsaveid;
                                            }
                                            else
                                            {
                                                $ppids = ($ppval->process_parameter_id) ? $ppval->process_parameter_id : 0;
                                                $ppvids = ($ppval->id) ? $ppval->id : 0;
                                                $newpushval[] = $ppids . "," . $ppvids;
                                            }

                                    }

                                }
                            }
                        }
                    }
                       
                    }
                }    

                if(empty($prvals))
                {
                    $prvals = array();
                    $data_to_insert['parameter_value'] = array();
                }

                
                if(empty($prvals1))
                {
                    $prvals1 = array();
                    $data_to_insert['parameter_value'] = array();
                }
               // $prvals1 = (count($prvals1) > 0) ? $prvals1 : $prvals;

                if (count($newpushval) > 0 && isset($newpushval)) {
                    $data_to_insert['parameter_value'] = array_merge($prvals1, $newpushval);
                }
                else
                {
                    $data_to_insert['parameter_value'] = $prvals1;
                }
               
                $data_to_insert['parameter_value'] = array_unique($data_to_insert['parameter_value']); 
                
                /*** Remove Duplicate name ***/
                $comparedata = $data_to_insert['parameter_value'];

                /*
                array_walk($comparedata, function (&$v, $k) { $v = explode(",",$v); $v = $v[1]; }); 
                if(!empty($ptypeid))
                {
                    $this->loadModel('RecipeParameterValues');
                    $options = array(
                        'conditions' => array('RecipeParameterValues.process_type_id' => $ptypeid),
                        'group' => 'RecipeParameterValues.recipe_id'
                    );

                    $data = $this->RecipeParameterValues->find('all', $options)->select(['gc'=>'GROUP_CONCAT(RecipeParameterValues.process_parameter_value_id SEPARATOR ",")'])->toArray();
                    if(!empty($data)){
                        foreach($data as $gendata)
                        {
                            $gcdata = explode(",",$gendata->gc);
                            if(count($gcdata) == count($comparedata))
                            {
                                $result=array_diff($gcdata,$comparedata);
                                if(empty($result))
                                {
                                     $this->Flash->error(__('Recipe with same parameters values is already exist.'));
                                     return $this->redirect(['action' => 'index']);
                                }
                            }
                        }
                    }
                }
                */
                /*** Remove Duplicate name ***/

                /***** Add New Parameters Values *****/
                $selectedSites = $data_to_insert['site_id'];
                $recipe->created_by = $userid;
                if(isset($data_to_insert['virtual_recipe']) && $data_to_insert['virtual_recipe'] == 1){
                    $recipe->virtual_recipe = $data_to_insert['virtual_recipe'];
                    $recipe->recipe_name = $data_to_insert['recipe_name'];
                }else{
                    if(!in_array($selectedSites, $japan_id)){
                        $recipe->recipe_name = $recpsname;  // auto created
                    }else{
                        if(trim($data_to_insert['recipe_name']) == "" || $data_to_insert['recipe_name'] == NULL){
                            $recipe->recipe_name = $recpsname;  // auto created
                        } 
                        else {
                            $recipe->recipe_name = $data_to_insert['recipe_name'];
                        }
                    }                     
                }
                $recipe->recipe_name = $data_to_insert['recipe_name']; // for manual update record using file, need to comment
                $businessUnitId = $this->Auth->user('business_unit');
                $recipe->business_unit_id = $businessUnitId;
                $recipe->status = 0;
                $recipe->recipe_type = $data_to_insert['recipe_type'];
                $recipe->recipe_process_type = $recipe_process_type;
                $recipe->site_id=$data_to_insert['site_id'];
                $recipe->recipeid=($data_to_insert['recipeid']) ? $data_to_insert['recipeid'] : " ";
                $recipe->routeid=($data_to_insert['routeid']) ? $data_to_insert['routeid'] : " ";
                $recipe->process_step=$data_to_insert['process_step'];
                $recipe->work_order=$data_to_insert['work_order'];
                $recipe->tool_id=$data_to_insert['tool_id'];
                $recipe->pd_id=$data_to_insert['pd_id'];
                $recipe->process_types=$data_to_insert['process_types'];
                $recipe->department_id=$data_to_insert['department_id'];
                $recipe->virtual_cost =$data_to_insert['virtual_cost'];
                $recipe->virtual_recipe =$data_to_insert['virtual_recipe'];
                $recipe->import_log_id =$data_to_insert['import_log_id'];                
             //   print_r($recipe);
                $recipe_save = $this->Recipes->save($recipe);
                //print_r($recipe_save); exit; 
                
                if($recipe_save){
                 //   echo"<pre>"; print_r($recipe); exit;
                    $toolid = $recipe_save->tool_id;
                    $tool_data = $this->Tools->find()->where(['id' => $toolid]);
                    $process_type_data = $tool_data->hydrate(false)->toArray();
                    if($recipe_process_type != 0 && !empty($recipe_process_type)){
                        $process_type = $recipe_process_type;
                    }
                    else if(empty($process_type_data[0]['process_type_id'])) {
                        $process_type = 0;
                    } else {
                        $process_type = $process_type_data[0]['process_type_id'];
                    }
                }
                else
                {
                    $recipeerr= $recipe->getErrors();
                }
                //print_r($recipeerr);
                //die();
                if (!empty($recipe_save->id)) {

                    if (!empty($data_to_insert['parameter']) && count($data_to_insert['parameter']) > 0 && !empty($data_to_insert['parameter_value'])) {
                        $parameters = $data_to_insert['parameter'];
                        $this->loadModel('RecipeParameters');
                        foreach ($parameters as $parameter) {
                            if (!empty($parameter)) {
                                $paramtr_vals = $data_to_insert['parameter_value'];
                                if (!empty($paramtr_vals)) {
                                    $paramid_arr = array();
                                    foreach ($paramtr_vals as $vals) {
                                        $paramsid = explode(",", $vals);
                                        $paramid_arr[] = $paramsid[0];
                                    }
                                    if (in_array($parameter, $paramid_arr)) {
                                        $recp_param = $this->RecipeParameters->newEntity();
                                        $recipe_parameter = $this->RecipeParameters->patchEntity($recp_param, $this->request->getData());
                                        $recipe_parameter->recipe_id = $recipe_save->id;
                                        $recipe_parameter->process_parameter_id = $parameter;
                                        $recipe_parameter->created_by = $userid;
                                        $recipe_parameter->process_type_id = $process_type;
                                        $recipe_parameter->import_log_id = $data_to_insert['import_log_id'];
                                        //debug($tool_equivalent_add); die;
                                        $this->RecipeParameters->save($recipe_parameter);
                                    }
                                }
                            }
                        }
                    }

                    if (!empty($data_to_insert['parameter_value']) && count($data_to_insert['parameter_value']) > 0) {
                        $parameter_value = $data_to_insert['parameter_value'];
                        $this->loadModel('RecipeParameterValues');
                        foreach ($parameter_value as $parameter_val) {
                          //  print_r($parameter_val); exit;
                            if (!empty($parameter_val) && !empty($data_to_insert['parameter'])) {
                                $vals = explode(",", $parameter_val);
                                if (in_array($vals[0], $data_to_insert['parameter'])) {
                                    $recp_param_value = $this->RecipeParameterValues->newEntity();
                                    $recipe_parameter_val = $this->RecipeParameterValues->patchEntity($recp_param_value, $this->request->getData());
                                    $recipe_parameter_val->recipe_id = $recipe_save->id;
                                    $recipe_parameter_val->process_type_id = $process_type;
                                    $recipe_parameter_val->process_parameter_id = $vals[0];
                                    $recipe_parameter_val->process_parameter_value_id = $vals[1];
                                    $recipe_parameter_val->import_log_id = $data_to_insert['import_log_id'];
                                    $recipe_parameter_val->created_by = $userid;
                                    //debug($tool_equivalent_add); die;
                                    $this->RecipeParameterValues->save($recipe_parameter_val);
                                }
                            }
                        }
                    }
                    
                    $modelArray = array('RecipeParameters','RecipeParameterValues','RecipeDependentIds');
                    $historyData = $this->History->fetchHistoryData('Recipes',$recipe_save->id,'id',$modelArray);
                    //echo "<pre>"; print_r($historyData);
                    if($historyData){
                        $this->History->saveHistoryDatas($recipe_save->id,$historyData,'RecipeHistory','recipe_id','recipe_parameters','recipe_parameter_values','recipe_dependent_ids','RecipeParameterHistory','RecipeParameterValueHistory','RecipeDependentIdHistory');
                    }
                    
                   // $this->Flash->success(__('The recipe has been saved.'));
                   // return $this->redirect(['action' => 'index']);
                }
                if(isset($recipeerr)){
                if(isset($recipeerr['recipe_name']['_isUnique']))
                    {
                            $this->Flash->error(__($recipeerr['recipe_name']['_isUnique']));
                            echo $recipeerr;
                    }
                else
                {
                   // $this->Flash->error(__('The recipe could not be saved. Please, try again.'));
                   echo $recipeerr;
 
                }
            }
            
       //     }
    }
    private function importRecipeUpdate($data_to_update) {
       // echo"<pre>"; print_r($data_to_update); exit;
        $users = $this->request->session()->read('Auth.User');
        $userid = $this->Auth->user('id');
        $businessUnitId = $this->Auth->user('business_unit');
        $user_main_role_id = $this->request->session()->read('user_main_role_id');
        $user_role_id = $user_main_role_id;
        $recipe = $this->Recipes->get($data_to_update['id'], [
            'contain' => ['Sites']
        ]);
        $recipe_name_change_permission = Configure::read('recipe_name_change_permission');
        $selectedSites = $data_to_update['site_id'];

       // $checkrecipe = TableRegistry::get('Recipes');
        $this->loadModel('RecipeParameters');
        $this->loadModel('RecipeParameterValues');
        $this->loadModel('RecipeDependentIds');
        $this->loadModel('MeasurementTypeValues');
        $this->loadModel('Tools');
        $this->loadModel('ProcessType');    
        $japan_id = Configure::read('japan_id');
        $this->loadModel('BusinessUnits');
        $sites = $this->BusinessUnits->find()->select(['Sites.id','Sites.currency_symbol'])->contain(['Sites'])->where(['BusinessUnits.id' => $businessUnitId])->hydrate(false)->first();
        $show_fileds = true;
        $selectedSites = '';
        $currencySymbol = "";
        $selectedSites = $recipe['site_id'];
        $currencySymbol = $recipe['site']['currency_symbol'];
        if(!empty($sites)){
            $selectedSitesUser = $sites['site']['id'];
        }  
        $japanids = implode(',',$japan_id);
        $params = $this->RecipeParameters->find('list', ['keyField' => 'id', 'valueField' => 'process_parameter_id'])->where(['RecipeParameters.recipe_id' => $recipe->id]);
        
        $ptypeid = '';
        if(!empty($recipe->tool_id)){
            $tools = $this->Tools->find('all', ['conditions' => ['Tools.id' => $recipe->tool_id]])->first();
            $ptypeid = $tools->process_type_id;
        }

        
        if($recipe->recipe_process_type != 0){
            $selected_ptype = $recipe->recipe_process_type;
        }
        else if ((strpos($ptypeid, ',') !== false) && !empty($ptypeid)) {
            $tptype = explode(",",$ptypeid);
            $selected_ptype = $tptype[0];
        }
        else
        {
           $selected_ptype = (!empty($ptypeid)) ? $ptypeid : 0;
        }
        
        $param_values = $this->RecipeParameterValues->find('list', [
                    'keyField' => 'id',
                    'valueField' => function ($value) {
                        return $value->process_parameter_id . "," . $value->process_parameter_value_id;
                    }
                ])->where(['RecipeParameterValues.recipe_id' => $recipe->id]); 

        $ptypes = '';
        $recipe_process = ($recipe->recipe_process_type != 0) ? $recipe->recipe_process_type : 0;
        if(!empty($recipe->tool_id)){
            $tools = $this->Tools->find('all', ['conditions' => ['Tools.id' => $recipe->tool_id]])->first();
            if (!empty($tools->process_type_id)) {
                    if (strpos($tools->process_type_id, ',') !== false) {
                        $tptype = explode(",",$tools->process_type_id);
                        $tptype = $tptype[0];
                    }
                    else
                    {
                        $tptype = $tools->process_type_id;
                    }
                    $recipe_process = ($recipe_process != 0) ? $recipe_process : $tptype;
                    $ptypes = $this->ProcessType->find('list', ['keyField' => 'id', 'valueField' => 'process_type'])->where(['ProcessType.id IN' => explode(",",$tools->process_type_id)])->hydrate(false)->toArray();
            }
        } 
        
        if(!$this->checkOnUpdateRecipeExistOrNot($data_to_update['id'],$data_to_update['recipeid'])){  
            if($data_to_update['recipe_name'] != ""){
                /*             * *** Add New Parameters Values **** */
                $this->loadModel('ProcessParameterValues');
                $this->loadModel('ProcessParameters');
                $recipe_process_type = ($data_to_update['process_types']) ? $data_to_update['process_types'] : 0;
                $newparamsval = $data_to_update['process_params_vals'];
                $toolid = $data_to_update['tool_id']; // hex id
                $paramsadd = $data_to_update['parameter'];
                //pr($paramsadd);
                $prvals = $data_to_update['parameter_value'];
               // $measurement = $this->request->getData('measure_type');
                $total_prms = count($paramsadd);
                $newpushval = array();
                $prms = "";
                //die();
                /* for recipe name auto generation  */
                $rec_name = array();
                $recpsname = '';
                if(!empty($paramsadd) && isset($paramsadd)){
                    foreach($paramsadd as $params1){
                        $parameterdatas = $this->ProcessParameters->get($params1);
                        if($parameterdatas->include_in_recipe == 1)
                        {
                           if(!empty($prvals) && isset($prvals)){

                                foreach($prvals as $vals1)
                                {
                                    $first_elemt = explode(",",$vals1);
                                    if($first_elemt[0] == $params1){
                                        $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                        if($parameterdatas->parameter_name == "Thickness" && $resval1->measurement_unit == "nm"){

                                            if(!empty($resval1->common_measurement) && ($resval1->common_measurement != 0)){
                                                $resultformeasure = $this->ProcessParameterValues->find()->where(['common_measurement' => $resval1->common_measurement,'measurement_unit'=> 'nm']);
                                                $result = $resultformeasure->hydrate(false)->toArray(); 
                                                if(!empty($result) && (count($result) > 0)){
                                                    foreach($result as $data){
                                                        $rec_name[$parameterdatas->parameter_name][] = $data['parameter_value']."".$data['measurement_unit'];
                                                        //$prvals1[] = $data['process_parameter_id'].",".$data['id'];
                                                    }
                                                }
                                            } else {

                                                $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                                if(!empty($resval1->parameter_value))
                                                {
                                                    if(!empty($resval1->measurement_unit))
                                                    {
                                                        $rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value."".$resval1->measurement_unit;
                                                        //echo $first_elemt[0].",".$first_elemt[1].",".$resval1->measurement_unit;
                                                        //$prvals1 = $this->getRelatedMeasurement($first_elemt[0],$resval1->parameter_value,$resval1->measurement_unit,$prvals1);
                                                        //$prvals1[] = $returndata;
                                                    }
                                                    else
                                                    {
                                                        $rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value;
                                                        //$prvals1[] = $resval1->process_parameter_id.",".$resval1->id;
                                                    }  
                                                }
                                            }
                                        }

                                        if($parameterdatas->parameter_name != "Thickness"){
                                            if(!empty($resval1->common_measurement) && ($resval1->common_measurement != 0)){
                                                $resultformeasure = $this->ProcessParameterValues->find()->where(['common_measurement' => $resval1->common_measurement]);
                                                $result = $resultformeasure->hydrate(false)->toArray(); 
                                                if(!empty($result) && (count($result) > 0)){
                                                    foreach($result as $data){
                                                        $rec_name[$parameterdatas->parameter_name][] = $data['parameter_value']."".$data['measurement_unit'];
                                                        //$prvals1[] = $data['process_parameter_id'].",".$data['id'];
                                                    }
                                                }
                                            } else {

                                                $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                                if(!empty($resval1->parameter_value))
                                                {
                                                    if(!empty($resval1->measurement_unit))
                                                    {
                                                        $rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value."".$resval1->measurement_unit;
                                                        //echo $first_elemt[0].",".$first_elemt[1].",".$resval1->measurement_unit;
                                                        //$prvals1 = $this->getRelatedMeasurement($first_elemt[0],$resval1->parameter_value,$resval1->measurement_unit,$prvals1);
                                                        //$prvals1[] = $returndata;
                                                    }
                                                    else
                                                    {
                                                        $rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value;
                                                        //$prvals1[] = $resval1->process_parameter_id.",".$resval1->id;
                                                    }  
                                                }
                                            }
                                        }
                                    }else{
                                        if(!isset($rec_name[$parameterdatas->parameter_name])){
                                            $recipe_name_order = Configure::read('recipe_name_order_'.$recipe_process_type);
                                            if($recipe_name_order){
                                                //$rec_name[$parameterdatas->parameter_name] = "NOT";
                                            }
                                        }
                                    }
                                }
                           } 
                           if(!empty($newparamsval) && isset($newparamsval)){
                               foreach($newparamsval as $key => $value)
                               {
                                   if($key == $params1 && !empty($key))
                                   {
                                       foreach($value as $ky=>$parval)
                                       {

                                           if(!empty($measurement) && !empty($measurement[$key]) && !empty($parval))
                                           {
                                               if(!empty($measurement[$key][$ky])){
                                               $measuretypeval =  $this->MeasurementTypeValues->get($measurement[$key][$ky]); 
                                                    //pr($measuretypeval);
                                                    if(!empty($measuretypeval->measurement_unit)){
                                                        if($parameterdatas->parameter_name == "Thickness" && $measuretypeval->measurement_unit == "nm"){
                                                            $parval = $parval."".$measuretypeval->measurement_unit;
                                                        }else if($parameterdatas->parameter_name == "Thickness" && $measuretypeval->measurement_unit != "nm"){
                                                            $parval = '';
                                                        }
                                                        if($parameterdatas->parameter_name != "Thickness"){
                                                            if($parval){
                                                                $parval = $parval."".$measuretypeval->measurement_unit;
                                                            }else{
                                                                $parval = "";
                                                            } 
                                                        }                                   
                                                    }
                                               }
                                           }
                                           if(empty($parval)){
                                                if(!isset($rec_name[$parameterdatas->parameter_name])){
                                                    $recipe_name_order = Configure::read('recipe_name_order_'.$recipe_process_type);
                                                    if($recipe_name_order){
                                                        //$parval = "NOT";
                                                    }
                                                }                                           
                                           }else{
                                                $rec_name[$parameterdatas->parameter_name][] = $parval;
                                           }
                                       }
                                   }
                               }              
                           }
                        }else{
                            /*
                            if(!empty($prvals) && isset($prvals)){

                                foreach($prvals as $vals1)
                                {
                                    $first_elemt = explode(",",$vals1);
                                    if($first_elemt[0] == $params1){
                                        $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                        if($parameterdatas->parameter_name == "Thickness" && $resval1->measurement_unit == "nm"){

                                            if(!empty($resval1->common_measurement) && ($resval1->common_measurement != 0)){
                                                $resultformeasure = $this->ProcessParameterValues->find()->where(['common_measurement' => $resval1->common_measurement,'measurement_unit'=> 'nm']);
                                                $result = $resultformeasure->hydrate(false)->toArray(); 
                                                if(!empty($result) && (count($result) > 0)){
                                                    foreach($result as $data){
                                                        //$rec_name[$parameterdatas->parameter_name][] = $data['parameter_value']."".$data['measurement_unit'];
                                                        $prvals1[] = $data['process_parameter_id'].",".$data['id'];
                                                    }
                                                }
                                            } else {

                                                $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                                if(!empty($resval1->parameter_value))
                                                {
                                                    if(!empty($resval1->measurement_unit))
                                                    {
                                                        //$rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value."".$resval1->measurement_unit;
                                                        //echo $first_elemt[0].",".$first_elemt[1].",".$resval1->measurement_unit;
                                                        $prvals1 = $this->getRelatedMeasurement($first_elemt[0],$resval1->parameter_value,$resval1->measurement_unit,$prvals1);
                                                        //$prvals1[] = $returndata;
                                                    }
                                                    else
                                                    {
                                                        //$rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value;
                                                        $prvals1[] = $resval1->process_parameter_id.",".$resval1->id;
                                                    }  
                                                }
                                            }
                                        }

                                        if($parameterdatas->parameter_name != "Thickness"){
                                            if(!empty($resval1->common_measurement) && ($resval1->common_measurement != 0)){
                                                $resultformeasure = $this->ProcessParameterValues->find()->where(['common_measurement' => $resval1->common_measurement]);
                                                $result = $resultformeasure->hydrate(false)->toArray(); 
                                                if(!empty($result) && (count($result) > 0)){
                                                    foreach($result as $data){
                                                        //$rec_name[$parameterdatas->parameter_name][] = $data['parameter_value']."".$data['measurement_unit'];
                                                        $prvals1[] = $data['process_parameter_id'].",".$data['id'];
                                                    }
                                                }
                                            } else {

                                                $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);
                                                if(!empty($resval1->parameter_value))
                                                {
                                                    if(!empty($resval1->measurement_unit))
                                                    {
                                                        //$rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value."".$resval1->measurement_unit;
                                                        //echo $first_elemt[0].",".$first_elemt[1].",".$resval1->measurement_unit;
                                                        $prvals1 = $this->getRelatedMeasurement($first_elemt[0],$resval1->parameter_value,$resval1->measurement_unit,$prvals1);
                                                        //$prvals1[] = $returndata;
                                                    }
                                                    else
                                                    {
                                                        //$rec_name[$parameterdatas->parameter_name][] =  $resval1->parameter_value;
                                                        $prvals1[] = $resval1->process_parameter_id.",".$resval1->id;
                                                    }  
                                                }
                                            }
                                        }
                                    }else{
                                        if(!isset($rec_name[$parameterdatas->parameter_name])){
                                            $recipe_name_order = Configure::read('recipe_name_order_'.$recipe_process_type);
                                            if($recipe_name_order){
                                                //$rec_name[$parameterdatas->parameter_name] = "NOT";
                                            }
                                        }
                                    }
                                }
                           } */
                        }

                    }
                }


                $process_type_include_in_naming_convention = Configure::read('process_type_include_in_naming_convention');            
                if(!empty($toolid))
                {
                    $toolsdata1 =  $this->Tools->get($toolid);
                    $processtypeid = '';
                    if(!empty($toolsdata1->process_type_id))
                    {
                        $process_type_ids = explode(",",$toolsdata1->process_type_id);                   
                        foreach($process_type_ids as $process_type_id){
                            if($process_type_id == $recipe_process_type){
                                $processtypeid = $process_type_id;
                            }
                        }
                        if(empty($processtypeid)){
                            $processtypeid = $process_type_ids[0];
                        }                  
                        $ptypedata =  $this->ProcessType->get($processtypeid);

                        if(!in_array($processtypeid, $process_type_include_in_naming_convention)){
                            $newRecipeArray = array();
                            if($rec_name > 0){
                                foreach($rec_name as $key => $recName){
                                    $newRecipeArray[$key] = implode(", ",$recName);
                                    //$newRecipeArray
                                }
                                $recpsname = implode(", ",$newRecipeArray);
                            }

//                            if($rec_name > 0){
//                                //$filter_arr = (in_array($recipe_process_type,array(3,16))) ? array_reverse(array_filter($rec_name)) : array_filter($rec_name);
//                                $recpsname = implode(", ",$rec_name);
//                            }
                            if(!empty($ptypedata->process_type) && !empty($recpsname)){
                                $recpsname = $recpsname."-".$ptypedata->process_type;
                            }
                            else{
                                $recpsname = $ptypedata->process_type;
                            }
                        }else{
                            if($rec_name > 0){
                                $rec_name = $this->recipeNameOrder($rec_name,$processtypeid,$toolsdata1->tool_name);
                            }   
                            if($rec_name){
                                $recpsname = implode(", ",$rec_name);
                            }
                            if(empty($recpsname)){
                                $recpsname = $ptypedata->process_type;
                            }
                        }

//                       if(!empty($recpsname))
//                       {
//                            $recpsname = $recpsname."-".$ptypedata->process_type;
//                       }
//                       else
//                       {
//                            $recpsname = $ptypedata->process_type;
//                       }
                    }
                }else{
                    if($recipe_process_type){
                        $ptypedata =  $this->ProcessType->get($recipe_process_type);
                        if(!in_array($recipe_process_type, $process_type_include_in_naming_convention)){
                            $newRecipeArray = array();
                            if($rec_name > 0){
                                foreach($rec_name as $key => $recName){
                                    $newRecipeArray[$key] = implode(", ",$recName);
                                    //$newRecipeArray
                                }
                                $recpsname = implode(", ",$newRecipeArray);
                                //$filter_arr = (in_array($recipe_process_type,array(3,16))) ? array_reverse(array_filter($rec_name)) : array_filter($rec_name);
                                //$recpsname = implode(", ",$rec_name);
                            }
                            if(!empty($ptypedata->process_type) && !empty($recpsname)){
                                $recpsname = $recpsname."-".$ptypedata->process_type;
                            }
                            else{
                                $recpsname = $ptypedata->process_type;
                            }
                        }else{
                            if($rec_name > 0){
                                $rec_name = $this->recipeNameOrder($rec_name,$recipe_process_type);
                            }   
                            if($rec_name){
                                $recpsname = implode(", ",$rec_name);
                            }
                            if(empty($recpsname)){
                                $recpsname = $ptypedata->process_type;
                            }
                        }

                    }
                }                 


                /* end for recipe name auto generation */



                if (($newparamsval) && isset($newparamsval)) {
                    for ($prms = 0; $prms < $total_prms; $prms++) {
                        $paramss = $paramsadd[$prms];
                        $measure = 0;
                        if (!empty($newparamsval[$paramss])) {
                            foreach ($newparamsval[$paramss] as $vals) {
                                /*if (!empty($vals) && isset($vals)) {
                                    $processParameterValue = $this->ProcessParameterValues->newEntity();
                                    $processParameterValue = $this->ProcessParameterValues->patchEntity($processParameterValue, $this->request->getData());
                                    $processParameterValue->created_by = $userid;
                                    $processParameterValue->process_parameter_id = $paramsadd[$prms];
                                    $processParameterValue->parameter_value = $vals;
                                    $param_vals_save = $this->ProcessParameterValues->save($processParameterValue);
                                    $valsaveid = $param_vals_save->id;
                                    $newpushval[] = $paramsadd[$prms] . "," . $valsaveid;
                                }*/

                                if (!empty($vals) && isset($vals)) {
                                    if(!empty($measurement[$paramss])){
                                        $measval = $this->MeasurementTypeValues->get($measurement[$paramss][$measure]);
                                        if(in_array($measval->measurement_unit,array('Å','nm','µm')))
                                        {
                                               $lastids = 0;
                                                $data = $this->calculateMeasurements($vals,$measval->measurement_unit);
                                                for($measures = 0; $measures < 3; $measures++)
                                                {
                                                    if($data['unit'][$measures] == "nm"){
                                                        $ppval = $this->ProcessParameterValues->find()->where(['process_parameter_id' => trim($paramsadd[$prms]),'parameter_value' => trim($data['value'][$measures]), 'measurement_unit' => trim($data['unit'][$measures]), 'status' => 0])->first();
                                                        if(empty($ppval)){
                                                        $processParameterValue = $this->ProcessParameterValues->newEntity();
                                                        $processParameterValue = $this->ProcessParameterValues->patchEntity($processParameterValue, $data_to_update);
                                                        $processParameterValue->created_by = $userid;
                                                        $processParameterValue->process_parameter_id = $paramsadd[$prms];
                                                        $processParameterValue->parameter_value = $data['value'][$measures];
                                                        $processParameterValue->measurement_unit = $data['unit'][$measures];
                                                        $processParameterValue->common_measurement = $lastids;
                                                        $processParameterValue->organization = $users['business_unit'];
                                                        $processParameterValue->import_log_id = $data_to_update['import_log_id'];
                                                        $param_vals_save = $this->ProcessParameterValues->save($processParameterValue);
                                                        $valsaveid = $param_vals_save->id;
                                                        if(($valsaveid) && ($measures == 0))
                                                        {
                                                            $lastids = $valsaveid;
                                                            $this->ProcessParameterValues->updateAll(array("common_measurement"=>$lastids),array("id"=>$lastids));
                                                        }
                                                        $newpushval[] = $paramsadd[$prms] . "," . $valsaveid;
                                                        }
                                                        else
                                                        {
                                                            $ppids = ($ppval->process_parameter_id) ? $ppval->process_parameter_id : 0;
                                                            $ppvids = ($ppval->id) ? $ppval->id : 0;
                                                            $newpushval[] = $ppids . "," . $ppvids;
                                                        }
                                                    }                                                        

                                                }
                                        }
                                        else
                                        {
                                                    $ppval = $this->ProcessParameterValues->find()->where(['process_parameter_id' => trim($paramsadd[$prms]),'parameter_value' => trim($vals), 'measurement_unit' => trim($measval->measurement_unit), 'status' => 0])->first();                         
                                                    if(empty($ppval)){ 
                                                    $processParameterValue = $this->ProcessParameterValues->newEntity();
                                                    $processParameterValue = $this->ProcessParameterValues->patchEntity($processParameterValue, $data_to_update);
                                                    $processParameterValue->created_by = $userid;
                                                    $processParameterValue->process_parameter_id = $paramsadd[$prms];
                                                    $processParameterValue->parameter_value = $vals;
                                                     $processParameterValue->organization = $users['business_unit'];
                                                    $processParameterValue->measurement_unit = $measval->measurement_unit;
                                                    $processParameterValue->import_log_id = $data_to_update['import_log_id'];
                                                    $param_vals_save = $this->ProcessParameterValues->save($processParameterValue);
                                                    $valsaveid = $param_vals_save->id;
                                                    $newpushval[] = $paramsadd[$prms] . "," . $valsaveid;
                                                    }
                                                    else
                                                    {
                                                        $ppids = ($ppval->process_parameter_id) ? $ppval->process_parameter_id : 0;
                                                        $ppvids = ($ppval->id) ? $ppval->id : 0;
                                                        $newpushval[] = $ppids . "," . $ppvids;
                                                    }
                                        }
                                        $measure++;
                                    }
                                    else
                                    {
                                            $ppval = $this->ProcessParameterValues->find()->where(['process_parameter_id' => trim($paramsadd[$prms]),'parameter_value' => trim($vals), 'status' => 0])->first();
                                            if(empty($ppval))
                                            {

                                            $processParameterValue = $this->ProcessParameterValues->newEntity();
                                            $processParameterValue = $this->ProcessParameterValues->patchEntity($processParameterValue, $data_to_update);
                                            $processParameterValue->created_by = $userid;
                                            $processParameterValue->process_parameter_id = $paramsadd[$prms];
                                            $processParameterValue->parameter_value = $vals;
                                             $processParameterValue->organization = $users['business_unit'];
                                             $processParameterValue->import_log_id = $data_to_update['import_log_id'];
                                            //$processParameterValue->measurement_unit = $measurement[$params][$measure];
                                            $param_vals_save = $this->ProcessParameterValues->save($processParameterValue);
                                            $valsaveid = $param_vals_save->id;
                                            $newpushval[] = $paramsadd[$prms] . "," . $valsaveid;
                                            }
                                            else
                                            {
                                                $ppids = ($ppval->process_parameter_id) ? $ppval->process_parameter_id : 0;
                                                $ppvids = ($ppval->id) ? $ppval->id : 0;
                                                $newpushval[] = $ppids . "," . $ppvids;
                                            }

                                    }

                                }




                            }
                        }
                        //echo $total_prms; die;
                    }
                }
                if(empty($prvals))
                {
                    $prvals = array();
                    $data_to_update['parameter_value'] = array();
                }
                if (count($newpushval) > 0 && isset($newpushval)) {

                    $data_to_update['parameter_value'] = array_merge($prvals, $newpushval);
                }
                  $data_to_update['parameter_value'] = array_unique($data_to_update['parameter_value']); 
                /*             * *** Add New Parameters Values **** */
                $for_virtual_recipe = $data_to_update;

                if(!in_array($selectedSites, $japan_id)){
                    //$this->request->data['recipe_name'] = $recipe->recipe_name; 
                    if(isset($for_virtual_recipe['virtual_recipe']) && $for_virtual_recipe['virtual_recipe'] == 1){
                        $recipe->recipe_name = $data_to_update['recipe_name'];
                    }else{
                        if(!in_array($user_role_id,$recipe_name_change_permission)){
                            $data_to_update['recipe_name'] = $recpsname;
                        }
                    }

                }else{
                    if(trim($data_to_update['recipe_name']) == "" || $data_to_update['recipe_name'] == NULL ){
                        //$this->request->data['recipe_name'] = $recipe->recipe_name;
                        $data_to_update['recipe_name'] = $recpsname;
                    }else{
                        if(isset($for_virtual_recipe['virtual_recipe'])  && $for_virtual_recipe['virtual_recipe'] == 1){
                            $recipe->recipe_name = $data_to_update['recipe_name'];
                        }
                    }
                } 
                $recipe->recipe_name = $data_to_update['recipe_name']; // for manual update record using file, need to comment

                //if(trim($this->request->getData('recipe_name')) == ""){
                //    $this->request->data['recipe_name'] = $recipe->recipe_name;
                //}

                $recipe = $this->Recipes->patchEntity($recipe, $data_to_update);
                // if(isset($for_virtual_recipe['virtual_recipe'])){
                //     $recipe->virtual_recipe = 1;
                // }else{
                //     $recipe->virtual_recipe = 0;
                // }
                $recipe->virtual_recipe = $data_to_update['virtual_recipe'];
                $recipe->virtual_cost = $data_to_update['virtual_cost'];
                $new_toolid = $recipe->tool_id;
                $prev_toolid = $data_to_update['prev_toolid'];
                $recipe->modified_by = $userid;
                $recipe->status = 0;
                $recipe->deleted_by_import_id = null;
                $recipe->import_log_id = $data_to_update['import_log_id'];
        //       echo "<pre>"; print_r($recipe);
                $recipe_save = $this->Recipes->save($recipe);

                $toolid = $recipe_save->tool_id;
                $tool_data = $this->Tools->find()->where(['id' => $toolid]);
                $process_type_data = $tool_data->hydrate(false)->toArray();
                if($recipe->recipe_process_type != 0)
                {
                    $process_type = $recipe->recipe_process_type;
                }
                else if (empty($process_type_data[0]['process_type_id'])) {
                    $process_type = 0;
                } else {
                    //error multiple value here
                    $process_type = ($process_type_data[0]['process_type_id']) ? $process_type_data[0]['process_type_id'] : 0;
                }

                if (empty($recipe->parameter)) {
                    $recipe_params = array();
                    $recipe_params[] = $recipe->parameter;
                } else {
                    $recipe_params = $recipe->parameter;
                }

                if (empty($recipe->parameter_value)) {
                    $recipe_params_value = array();
                    //$recipe_params_value[] = $recipe->parameter_value;
                } else {
                    $recipe_params_value = $recipe->parameter_value;
                }


                if (count($params->toArray()) == count($recipe_params)) {
                    $result = array_diff($params->toArray(), $recipe_params);
                } else if (count($params->toArray()) > count($recipe_params)) {
                    $result = array_diff($params->toArray(), $recipe_params);
                } else {
                    $result = array_diff($recipe_params, $params->toArray());
                }




                if (count($param_values->toArray()) == count($recipe_params_value)) {
                    $result1 = array_diff($recipe_params_value, $param_values->toArray());
                } else if (count($param_values->toArray()) > count($recipe_params_value)) {
                    $result1 = array_diff($param_values->toArray(), $recipe_params_value);
                } else {
                    $result1 = array_diff($recipe_params_value, $param_values->toArray());
                }

                /** Get Related Parameters**/

                /** Get Related Parameters**/
                $valsarr = array();
                foreach($data_to_update['parameter_value'] as $data)
                {
                    $first_elemt = explode(",",$data);
                    $resval1 = $this->ProcessParameterValues->get($first_elemt[1]);

                    if(!empty($resval1->common_measurement) && ($resval1->common_measurement != 0))
                    {
                         $resultformeasure = $this->ProcessParameterValues->find()->where(['common_measurement' => $resval1->common_measurement]);
                         $resultdata = $resultformeasure->hydrate(false)->toArray(); 
                         if(!empty($resultdata) && (count($resultdata) > 0))
                         {
                             foreach($resultdata as $data1)
                             {
                                 $valsarr[] = $data1['process_parameter_id'].",".$data1['id'];
                             }
                         }
                    }
                    else if(($resval1->common_measurement == 0 || $resval1->common_measurement = '') && (in_array($resval1->measurement_unit,array('Å','nm','µm'))))
                    {
                           $valsarr = $this->getRelatedMeasurement($first_elemt[0],$resval1->parameter_value,$resval1->measurement_unit,$valsarr);
                    }
                    else
                    {
                        $valsarr[] = $data;
                    }
                }
                $data_to_update['parameter_value'] = array_unique($valsarr);
           //  pr($this->request->data['parameter_value']); die;
              //echo "fgf"; pr($result1);pr($result); die;
                if ((count($result) != 0) || (count($result1) != 0) || ($prev_toolid != $new_toolid)) {
                    if (!empty($recipe_save->id)) {

                        $this->RecipeParameters->updateAll(array('status' => 3), array('recipe_id' => $recipe->id));
                        $this->RecipeParameterValues->updateAll(array('status' => 3), array('recipe_id' => $recipe->id));
                        $update_recipe = "";
                        $update_recipe_values = "";


                        if (!empty($data_to_update['parameter']) && count($data_to_update['parameter']) > 0 && !empty($data_to_update['parameter_value'])) {
                            $parameters = $data_to_update['parameter'];
                            $this->loadModel('RecipeParameters');
                            foreach ($parameters as $parameter) {
                                if (!empty($parameter)) {
                                    $paramtr_vals = (isset($data_to_update['parameter_value'])) ? $data_to_update['parameter_value'] : "";
                                    if (!empty($paramtr_vals)) {
                                        $paramid_arr = array();
                                        foreach ($paramtr_vals as $vals) {
                                            $paramsid = explode(",", $vals);
                                            $paramid_arr[] = $paramsid[0];
                                        }
                                        if (in_array($parameter, $paramid_arr)) {
                                            $recp_param = $this->RecipeParameters->newEntity();
                                            $recipe_parameter = $this->RecipeParameters->patchEntity($recp_param, $data_to_update);
                                            $recipe_parameter->recipe_id = $recipe_save->id;
                                            $recipe_parameter->process_parameter_id = $parameter;
                                            $recipe_parameter->created_by = $userid;
                                            $recipe_parameter->process_type_id = $process_type;
                                            $recipe_parameter->import_log_id = $data_to_update['import_log_id'];
                                            //debug($tool_equivalent_add); die;
                                            $update_recipe = $this->RecipeParameters->save($recipe_parameter);
                                        }
                                    }
                                }
                            }
                        }
                        if (!empty($data_to_update['parameter_value']) && count($data_to_update['parameter_value']) > 0) {
                            $parameter_value = $data_to_update['parameter_value'];
                            $this->loadModel('RecipeParameterValues');
                            foreach ($parameter_value as $parameter_val) {
                                if (!empty($parameter_val) && !empty($recipe->parameter)) {
                                    $vals = explode(",", $parameter_val);
                                    if (in_array($vals[0], $recipe->parameter)) {
                                        $recp_param_value = $this->RecipeParameterValues->newEntity();
                                        $recipe_parameter_val = $this->RecipeParameterValues->patchEntity($recp_param_value, $data_to_update);
                                        $recipe_parameter_val->recipe_id = $recipe_save->id;
                                        $recipe_parameter_val->process_type_id = $process_type;
                                        $recipe_parameter_val->process_parameter_id = $vals[0];
                                        $recipe_parameter_val->process_parameter_value_id = $vals[1];
                                        $recipe_parameter_val->created_by = $userid;
                                        $recipe_parameter_val->import_log_id = $data_to_update['import_log_id'];
                                        //debug($tool_equivalent_add); die;
                                        $update_recipe_values = $this->RecipeParameterValues->save($recipe_parameter_val);

                                    }
                                }
                            }
                        }
                        if (isset($update_recipe_values) || isset($update_recipe)) {
                            $prs = $this->RecipeParameters->deleteAll(['recipe_id' => $recipe->id, 'status' => 3]);
                            $this->RecipeParameterValues->deleteAll(['recipe_id' => $recipe->id, 'status' => 3]);
                        }
                    }
                }






                /** send email functionality */
                // $this->loadModel('Notifications');
                // $this->loadModel('Users');
                // $notifications = $this->Notifications->newEntity();
                // $notifications_add = $this->Notifications->patchEntity($notifications, $this->request->getData());
                // $notifications_add->action = 'recipe_update';
                // $notifications_add->comments = '';
                // $notifications_add->recipe_id = $recipe_save->id;
                // $notifications_add->created_by = $users['id'];
                // $enter = $this->Notifications->save($notifications_add);

                // $template = 'recipe_update';
                // //  $admin_email = $this->Users->find()->where(['user_role_id' => 1,'status' => 0])->hydrate(false)->toArray(); //ucomment for live user role query
                // $this->loadModel('Roleusers');
                //  $admin_email = $this->Roleusers->find()->select(['email' => 'Users.email'])->contain(['Users'])->where(['Users.status'=>0,'role_id IN' => [1]])->hydrate(false)->toArray();  //user role query changes
                // $email_array = array();
                // if (!empty($admin_email)) {
                //     foreach ($admin_email as $email) {
                //         $email_array[] = $email['email'];
                //     }
                // } else {
                //     $email_array[] = Configure::read('email.admin_email');
                // }

                // $to = $email_array;
                // $variables = array('recipedetails' => $recipe_save->recipeid,'recipeName' => $recipe_save->recipe_name,'register_url' =>  $register_url,'confirm_url' => $confirm_url, 'user_info' => $userinfo, 'site_url' => $site_url, 'recipeid' => $id);

                // $subject = Configure::read('email.admin_recipe_updation_title');
                // if($recipe_save->recipeid){
                //     $subject = $subject.', '.$recipe_save->recipeid;
                // }else{
                //     $subject = $subject.', '.$recipe_save->recipe_name;
                // }                    
                // $return = $this->Custom->sendEmail($template, $to, $variables, $subject); 
                /** //send email functionality */

                $modelArray = array('RecipeParameters','RecipeParameterValues','RecipeDependentIds');
                $historyData = $this->History->fetchHistoryData('Recipes',$data_to_update['id'],'id',$modelArray);

                if($historyData){
                    $this->History->saveHistoryDatas($data_to_update['id'],$historyData,'RecipeHistory','recipe_id','recipe_parameters','recipe_parameter_values','recipe_dependent_ids','RecipeParameterHistory','RecipeParameterValueHistory','RecipeDependentIdHistory');
                }


              //  $this->Flash->success(__('The recipe has been saved.'));
            }else{
                $this->Flash->error(__('Please entere recipe name.'));
                return false;
            }
            /*             * ******* */
            // $this->Flash->error(__('The recipe could not be saved. Please, try again.'));
        }
            else{
            //  $this->Flash->error(__('Logical recipe is already exists.'));
                return false;
            }
        }

        /** recipes export in cost calculator module */
        public function recipesExportCsv() {
            $this->autoRender = false;
            //$this->viewBuilder()->layout(false);
            if ($this->request->is('post')) {
            $id = $this->request->data('recipeids');
            if($id != "") {
            $ids = explode(',',$id);
            if(!empty($ids)) {
                $excel2 = new Spreadsheet();
                $excel2 = IOFactory::createWriter($excel2, 'CSV');
                $excel2 = $excel2->load('recipes.csv');

                $excel2->setActiveSheetIndex(0);
                $excel2->getActiveSheet()->getPageSetup()->setPrintArea('A1:F999');
                $objWriter =IOFactory::createWriter($excel2, 'CSV');

                $row = 1;
                $excel2->getActiveSheet()->setCellValue('A'.$row, 'Process Area')
                                ->setCellValue('B'.$row, 'Process Step')
                                ->setCellValue('C'.$row, 'Tool Name')
                                ->setCellValue('D'.$row, 'Recipe Name')
                                ->setCellValue('E'.$row, 'Work Order')
                                ->setCellValue('F'.$row, 'Logical Recipe');
                $row++;
                $row = 3; // defined as in upload recipe csv function data starts importing from 3rd row
                foreach($ids as $rid) {
                    if($rid != 0) {
                    $recipe = $this->Recipes->find()->select(['id' => 'Recipes.id', 'recipe_type' => 'Recipes.recipe_process_type','work_order','process_step', 'tool_name' => 'Tools.tool_name', 'recipe_name' => 'Recipes.recipe_name', 'recipid' => 'Recipes.recipeid','process_area' => 'ProcessType.process_type'])->contain(['Tools','ProcessType'])->where(['Recipes.id' => $rid])->hydrate(false)->toArray();

                    $excel2->getActiveSheet()->setCellValue('A'.$row,$recipe[0]['process_area'])
                                    ->setCellValue('B'.$row, $recipe[0]['process_step'])
                                    ->setCellValue('C'.$row, $recipe[0]['tool_name'])
                                    ->setCellValue('D'.$row, $recipe[0]['recipe_name'])
                                    ->setCellValue('E'.$row, $recipe[0]['work_order'])
                                    ->setCellValue('F'.$row, $recipe[0]['recipid']);
                    $row++;
                    }
                }
                $excel2->getActiveSheet()->getPageSetup()->setOrientation(PageSetup::ORIENTATION_PORTRAIT);


                // $excel2->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_PORTRAIT);
                
                $excel2->getActiveSheet()->getPageSetup()->setFitToHeight(1);
                header('Content-Type: application/vnd.ms-excel');
                header('Content-Disposition: attachment;filename="recipes.csv"');
                header('Cache-Control: max-age=0');
                $objWriter->save('php://output');
                exit;
            }
        }
        }
    }

    function checkRollback($id){
        $mod = $_POST['module'];
        $this->loadModel('ImportLogs');
        //echo $mod;
       // echo $id;
        $data = $this->ImportLogs->find('all')->where(['import_module'=>$mod,'id >' => $id,'is_rolled_back IS NULL'])->hydrate(false)->toArray();
       // print_r($data);
        if(count($data) > 0) {
            $data['msg'] = "exist";
        }
        else {
            $data['msg'] = "notexist";
        }
        echo json_encode($data); die();
    }

    function deletePreviousData($id){
        $current_user_id = $this->Auth->user('id');
        $mainDBrecord = $this->Recipes->find('all')->where(['id'=>$id])->first();
        $data = [
            'status'=>2,
            'modified_by'=>$current_user_id,
            'import_log_id' => NULL,
            'deleted_by_import_id' => NULL,
            'modified'=>date('Y-m-d H:i:s'),
            'comments' => 'deleted because previous import was rollbacked first'
        ] ;
       
        if($mainDBrecord){
            $patched = $this->Recipes->patchEntity($mainDBrecord, $data);                             
            $result = $this->Recipes->save($patched);
          //  echo "<pre>"; print_r($data); 
           // echo "<pre>"; print_r($result); exit;
            if($result){                
                $modelArray = array('RecipeParameters','RecipeParameterValues','RecipeDependentIds');
                $historyData = $this->History->fetchHistoryData('Recipes',$result->id,'id',$modelArray);
                if($historyData){
                    $this->History->saveHistoryDatas($result->id,$historyData,'RecipeHistory','recipe_id','recipe_parameters','recipe_parameter_values','recipe_dependent_ids','RecipeParameterHistory','RecipeParameterValueHistory','RecipeDependentIdHistory');
                }                 
               
            }
        }
    }
    
    function updateRecipeProcessAreaDb() {
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $recipeDetail = $this->Recipes->find()->select(['id','recipe_process_type','site_id'])->where(['site_id !=' => 1,'status !=' =>2])->hydrate(false)->toArray();
        $recipeArray=[];
        $updated_params = array();
        $updated_params_value = array();
        //echo "here";
        // echo "<pre>";
        //pr($recipeDetail);
        //die();
        
        if(!empty($recipeDetail)) {
            //echo "<pre>"; print_r($recipeDetail); 
            $this->loadModel('ProcessType');
            $this->loadModel('ProcessParameters');
            $this->loadModel('ProcessParameterValues');
            $this->loadModel('RecipeParameters');
            $this->loadModel('RecipeParameterValues');
            foreach($recipeDetail as $detail) {
                $processParaArr=[];
                $processParaValArr=[];
                $processAreaDetail = $this->ProcessType->find()->select(['id','site_id','process_type','cost','description','status','organization'])->where(['id'=>$detail['recipe_process_type'],'status !=' => 2])->hydrate(false)->first();
                //echo "<pre>"; print_r($processAreaDetail); 
                if(!empty($processAreaDetail)) {
                    if($processAreaDetail['site_id'] != $detail['site_id']) {
                        $processSiteDetail = $this->ProcessType->find()->select(['id'])->where(['site_id'=>$detail['site_id'],'status' => 0,'process_type' => $processAreaDetail['process_type']])->hydrate(false)->first();
                        //echo "<pre>"; print_r($processSiteDetail); exit;
                        if(!empty($processSiteDetail)) {
                            
                            $this->Recipes->updateAll(array('recipe_process_type' => $processSiteDetail['id']), array('id' => $detail['id']));
                            $this->RecipeParameters->updateAll(array('process_type_id' => $processSiteDetail['id']), array('recipe_id' => $detail['id']));
                            $this->RecipeParameterValues->updateAll(array('process_type_id' => $processSiteDetail['id']), array('recipe_id' => $detail['id']));


                            $recipe_params_up = $this->RecipeParameters->find()->select(['process_parameter_id'])->where(['RecipeParameters.process_type_id' => $processSiteDetail['id']])->hydrate(false)->toArray();
                           //  print_r($recipe_params_up); exit;
                            foreach($recipe_params_up as $rpu) {
                               // print_r($updated_params);
                               // print_r($updated_params_value);
                                $searchVal = $rpu['process_parameter_id'];
                                //if(isset($updated_params[$rpu['process_parameter_id']])) {
                                $key = array_search($searchVal,$updated_params);
                                //echo $searchVal;
                               // echo $key;
                               // exit;
                               if($key !== false) {
                                $this->RecipeParameters->updateAll(array('process_parameter_id' => $key), array('process_parameter_id' => $rpu['process_parameter_id'],'recipe_id' => $detail['id']));

                                $this->RecipeParameterValues->updateAll(array('process_parameter_id' => $key), array('process_parameter_id' => $rpu['process_parameter_id'],'recipe_id' => $detail['id']));
                                
                                $recipe_params_value_up = $this->RecipeParameterValues->find()->select(['process_parameter_value_id'])->where(['RecipeParameterValues.process_type_id' => $processSiteDetail['id'],'RecipeParameterValues.process_parameter_id'=>$key])->hydrate(false)->toArray();
                                
                                if(!empty($recipe_params_value_up)) {
                                   // print_r($recipe_params_value_up);
                                foreach($recipe_params_value_up as $rpvu) { 
                                   // $searchVal1 = $rpvu['process_parameter_value_id'];
                                  //  $key1 = array_search($searchVal1, $updated_params_value);
                                   // echo $searchVal1;
                                  //  echo $key1;
                                        
                                    if($key1 !== false) {
                                        $this->RecipeParameterValues->updateAll(array('process_parameter_value_id' => $key1), array('process_parameter_value_id' => $rpvu['process_parameter_value_id'],'recipe_id' => $detail['id']));
                                    }
                                    }
                                }
                            //}
                            } 

                            }
                           // exit;
                            /*foreach($process_params_up as $ppu) {

                                $pparams = $this->ProcessParameters->find()->select(['id'])->where([])

                                $this->RecipeParameters->updateAll(array('process_parameter_id' => $ppu['id']), array('recipe_id' => $detail['id'],'process_type_id' => $process_area_id,'process_parameter_id'=>$pparams['id']));

                                $this->RecipeParameterValues->updateAll(array('process_parameter_id' => $ppu['id']), array('recipe_id' => $detail['id'],'process_type_id' => $process_area_id,'process_parameter_id'=>$pparams['id']));

                            }*/
                            //array_push($recipeArray,array($detail['id'] => array('process_area'=>$processSiteDetail['id'])));
                        }
                        else {
                            /** saving new process area */
                            $process_area_data = [];
                            $process_area_data['site_id'] = $detail['site_id'];
                            $process_area_data['process_type'] = $processAreaDetail['process_type'];
                            $process_area_data['description'] = $processAreaDetail['description'];
                            $process_area_data['cost'] = $processAreaDetail['cost'];
                            $process_area_data['status'] = $processAreaDetail['status'];
                            $process_area_data['organization'] = $processAreaDetail['organization'];
                            $process_area_data['created_by'] = $this->Auth->user('id');
                            $process_area_entity = $this->ProcessType->newEntity();
                            $process_area_add = $this->ProcessType->patchEntity($process_area_entity, $process_area_data);
                            $process_area_save = $this->ProcessType->save($process_area_add);
                            $process_area_id = $process_area_save->id;
                            if($process_area_id) {

                                

                                /** updating process area in recipes, recipe parameters and recipe parameter values */
                                $this->Recipes->updateAll(array('recipe_process_type' => $process_area_id), array('id' => $detail['id']));

                                $this->RecipeParameters->updateAll(array('process_type_id' => $process_area_id), array('recipe_id' => $detail['id']));

                                $this->RecipeParameterValues->updateAll(array('process_type_id' => $process_area_id), array('recipe_id' => $detail['id']));
                                //echo $detail['id']; exit;
                                /** creating process parameters for new process area */
                                $process_params = $this->ProcessParameters->find('all')->where(['ProcessParameters.process_type_id' => $processAreaDetail['id'], 'ProcessParameters.status' => 0])->hydrate(false)->toArray();
                                //array_push($recipeArray,array($detail['id'] => array('process_area'=>$processSiteDetail['id'])));
                                if(!empty($process_params)) {
                                    foreach($process_params as $pparams) {
                                        //$processParaValArr=[];
                                        $process_parameter_data = [];
                                        $process_parameter_data['process_type_id'] = $process_area_id;
                                        $process_parameter_data['parameter_name'] = $pparams['parameter_name'];
                                        $process_parameter_data['measurement_type_id'] = $pparams['measurement_type_id'];
                                        $process_parameter_data['include_in_recipe'] = $pparams['include_in_recipe'];
                                        $process_parameter_data['description'] = $pparams['description'];
                                        $process_parameter_data['keywords'] = $pparams['keywords'];
                                        $process_parameter_data['organization'] = $pparams['organization'];
                                        $process_parameter_data['status'] = $pparams['status'];
                                        $process_parameter_data['created_by'] = $this->Auth->user('id');
                                        $process_parameter_entity = $this->ProcessParameters->newEntity();
                                        $process_parameter_add = $this->ProcessParameters->patchEntity($process_parameter_entity, $process_parameter_data);
                                        $process_parameter_save = $this->ProcessParameters->save($process_parameter_add);
                                        $process_parameter = $process_parameter_save->id;
                                        array_push($processParaArr,$process_parameter);
                                        $this->RecipeParameters->updateAll(array('process_parameter_id' => $process_parameter), array('recipe_id' => $detail['id'],'process_type_id' => $process_area_id,'process_parameter_id'=>$pparams['id']));
                                        $this->RecipeParameterValues->updateAll(array('process_parameter_id' => $process_parameter), array('recipe_id' => $detail['id'],'process_type_id' => $process_area_id,'process_parameter_id'=>$pparams['id']));
                                        //$this->RecipeParameters->updateAll(array('process_parameter_id' => $process_parameter), array('process_type_id' => $process_area_id,'process_parameter_id'=>$pparams['id']));
                                        //$this->RecipeParameterValues->updateAll(array('process_parameter_id' => $process_parameter), array('process_type_id' => $process_area_id,'process_parameter_id'=>$pparams['id']));
                                        //array_push($updated_params[]);
                                        $updated_params[$process_parameter] = $pparams['id'];
                                        /**  creating process parameter values for new process parameter */ 
                                        $process_param_values = $this->ProcessParameterValues->find('all')->where(['ProcessParameterValues.process_parameter_id' => $pparams['id'], 'ProcessParameterValues.status' => 0])->hydrate(false)->toArray();
                                        
                                        foreach($process_param_values as $ppvalues) {
                                            //print_r($ppvalues); echo "<br>";
                                            $process_parameter_value_data = [];
                                            $process_parameter_value_data['process_parameter_id'] = $process_parameter;
                                            $process_parameter_value_data['created_by'] = $this->Auth->user('id');
                                            $process_parameter_value_data['organization'] = $ppvalues['organization'];
                                            $process_parameter_value_data['status'] = $ppvalues['status'];
                                            $process_parameter_value_data['parameter_value'] = $ppvalues['parameter_value'];
                                            $process_parameter_value_data['measurement_unit'] = $ppvalues['measurement_unit'];
                                            $process_parameter_value_data['description'] = $ppvalues['description'];
                                            $process_parameter_value_data['common_measurement'] = $ppvalues['common_measurement'];
                                            
                                            $process_parameter_value_entity = $this->ProcessParameterValues->newEntity();
                                            $process_parameter_value_add = $this->ProcessParameterValues->patchEntity($process_parameter_value_entity, $process_parameter_value_data);
                                            $process_parameter_value_save = $this->ProcessParameterValues->save($process_parameter_value_add);
                                           
                                            $process_parameter_value = $process_parameter_value_save->id;

                                            $updated_params_value[$process_parameter_value] = $ppvalues['id'];

                                            array_push($processParaValArr,$process_parameter_value);
                                            // echo $process_parameter_value; echo "<br>";
                                            // echo $detail['id']; echo "<br>";
                                            // echo $process_parameter; echo "<br>";
                                            // echo $ppvalues['id']; echo "<br>";
                                            // echo $process_area_id['id']; echo "<br>"; 
                                            $this->RecipeParameterValues->updateAll(array('process_parameter_value_id' => $process_parameter_value), array('recipe_id' => $detail['id'],'process_parameter_id'=>$process_parameter,'process_parameter_value_id' => $ppvalues['id'],'process_type_id' => $process_area_id));

                                        } //exit;
                                    }
                                }
                            }
                        }
                    }
                    array_push($recipeArray,array($detail['id'] => array('process_area'=>$process_area_id,'process_parameter' => $processParaArr,'process_parameter_value' => $processParaValArr)));
                }
               // print_r($updated_params);
               // print_r($updated_params_value); exit;
            }
        }
        //print_r($updated_params);
        //print_r($updated_params_value); exit;
        $excel2 = new Spreadsheet();
        $excel2->getActiveSheet()->getStyle("A1:D1")->getFont()->setBold(true);
    
        $excel2->getActiveSheet()->getColumnDimension('A')->setWidth(40);
        $excel2->getActiveSheet()->getColumnDimension('B')->setWidth(40);
        
        
        $worksheet = $excel2->setActiveSheetIndex(0);
        
        // //$header = ['Id','Organization', 'Business Unit'];
        $header = ['Recipe Id', 'Process Area', 'Process Parameter','Process Parameter Value'];
        $l = sizeof($header);
        $k=0;
        for ($i = 1;  $i <= $l; $i++) {
            $worksheet->setCellValueByColumnAndRow($i, 1, $header[$k]);
            $k++;
        }

        $i = 0;
        $j = 0;
        
        foreach ($recipeArray as $k => $v) {
            //$worksheet->setCellValueByColumnAndRow($j + 0, ($i + 2), $v['id']);
            $rid = array_keys($v);
            $recipeid = $rid[0];
            $processarea = $v[$recipeid]['process_area'];
            $processparameter = implode(",",$v[$recipeid]['process_parameter']);
            $processparametervalue = implode(",",$v[$recipeid]['process_parameter_value']);
            $worksheet->setCellValueByColumnAndRow($j + 1, ($i + 2), $recipeid);
            $worksheet->setCellValueByColumnAndRow($j + 2, ($i + 2), $processarea);
            $worksheet->setCellValueByColumnAndRow($j + 3, ($i + 2), $processparameter);
            $worksheet->setCellValueByColumnAndRow($j + 4, ($i + 2), $processparametervalue);
            $i++;
        }
    
        $objWriter = IOFactory::createWriter($excel2, 'Xlsx');
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="RecipeDatabaseDetail.xlsx"');
        header('Cache-Control: max-age=0');
        
        $objWriter->save('php://output');

        exit;
        //echo "<pre>"; print_r($recipeArray); exit;
    }
    function updateToolProcessAreaDb() {
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $this->loadModel('Tools');
        $toolDetail = $this->Tools->find()->select(['id','process_type_id','site_id'])->where(['site_id !=' => 1,'status !=' => 2])->hydrate(false)->toArray();
        $toolArray=[];
       
        if(!empty($toolDetail)) {
           
            $this->loadModel('ProcessType');
            $this->loadModel('ProcessParameters');
            $this->loadModel('ProcessParameterValues');
            foreach($toolDetail as $detail) {
                 $pTypeIds=[];
                //  echo "<pre>"; print_r($detail); 
                $pids = explode(',',$detail['process_type_id']);
                $processAreaDetail = $this->ProcessType->find()->select(['id','site_id','process_type','cost','description','organization','status'])->where(['id IN'=>$pids,'status !=' => 2])->hydrate(false)->toArray();
               // echo "<pre>"; print_r($processAreaDetail); 
                if(!empty($processAreaDetail)) {
                    array_push($toolArray,$detail['id']);
                    foreach($processAreaDetail as $details){
                      //  echo "<pre>"; print_r($details); 
                        if($details['site_id'] != $detail['site_id']) {
                            $processSiteDetail = $this->ProcessType->find()->select(['id'])->where(['site_id'=>$detail['site_id'],'status' => 0,'process_type' => $details['process_type']])->hydrate(false)->first();
                           // echo "<pre>"; print_r($processSiteDetail); exit;
                            if(!empty($processSiteDetail)) {
                                //$this->Recipes->updateAll(array('process_type_id' => $processSiteDetail['id']), array('id' => $detail['id']));
                                array_push($pTypeIds,$processSiteDetail['id']);
                            }
                            else {
                                $process_area_data = [];
                                $process_area_data['site_id'] = $detail['site_id'];
                                $process_area_data['process_type'] = $details['process_type'];
                                $process_area_data['created_by'] = $this->Auth->user('id');
                                $process_area_data['description'] = $processAreaDetail['description'];
                                $process_area_data['cost'] = $processAreaDetail['cost'];
                                $process_area_data['status'] = $processAreaDetail['status'];
                                $process_area_data['organization'] = $processAreaDetail['organization'];
                                $process_area_entity = $this->ProcessType->newEntity();
                                $process_area_add = $this->ProcessType->patchEntity($process_area_entity, $process_area_data);
                                $process_area_save = $this->ProcessType->save($process_area_add);
                                $process_area_id = $process_area_save->id;
                                if($process_area_id) {
                                    //$this->Recipes->updateAll(array('recipe_process_type' => $process_area_id), array('id' => $detail['id']));
                                    array_push($pTypeIds,$process_area_id);
                                    $process_params = $this->ProcessParameters->find('all')->where(['ProcessParameters.process_type_id' => $details['id'], 'ProcessParameters.status' => 0])->hydrate(false)->toArray();
                                    if(!empty($process_params)) {
                                    foreach($process_params as $pparams) {
                                        //$processParaValArr=[];
                                        $process_parameter_data = [];
                                        $process_parameter_data['process_type_id'] = $process_area_id;
                                        $process_parameter_data['parameter_name'] = $pparams['parameter_name'];
                                        $process_parameter_data['measurement_type_id'] = $pparams['measurement_type_id'];
                                        $process_parameter_data['include_in_recipe'] = $pparams['include_in_recipe'];
                                        $process_parameter_data['description'] = $pparams['description'];
                                        $process_parameter_data['keywords'] = $pparams['keywords'];
                                        $process_parameter_data['organization'] = $pparams['organization'];
                                        $process_parameter_data['status'] = $pparams['status'];
                                        $process_parameter_data['created_by'] = $this->Auth->user('id');
                                        $process_parameter_entity = $this->ProcessParameters->newEntity();
                                        $process_parameter_add = $this->ProcessParameters->patchEntity($process_parameter_entity, $process_parameter_data);
                                        $process_parameter_save = $this->ProcessParameters->save($process_parameter_add);
                                        $process_parameter = $process_parameter_save->id;
                                        
                                        /**  creating process parameter values for new process parameter */ 
                                        $process_param_values = $this->ProcessParameterValues->find('all')->where(['ProcessParameterValues.process_parameter_id' => $pparams['id'], 'ProcessParameterValues.status' => 0])->hydrate(false)->toArray();
                                        
                                        foreach($process_param_values as $ppvalues) {
                                            //print_r($ppvalues); echo "<br>";
                                            $process_parameter_value_data = [];
                                            $process_parameter_value_data['process_parameter_id'] = $process_parameter;
                                            $process_parameter_value_data['created_by'] = $this->Auth->user('id');
                                            $process_parameter_value_data['organization'] = $ppvalues['organization'];
                                            $process_parameter_value_data['status'] = $ppvalues['status'];
                                            $process_parameter_value_data['parameter_value'] = $ppvalues['parameter_value'];
                                            $process_parameter_value_data['measurement_unit'] = $ppvalues['measurement_unit'];
                                            $process_parameter_value_data['description'] = $ppvalues['description'];
                                            $process_parameter_value_data['common_measurement'] = $ppvalues['common_measurement'];
                                            
                                            $process_parameter_value_entity = $this->ProcessParameterValues->newEntity();
                                            $process_parameter_value_add = $this->ProcessParameterValues->patchEntity($process_parameter_value_entity, $process_parameter_value_data);
                                            $process_parameter_value_save = $this->ProcessParameterValues->save($process_parameter_value_add);
                                           
                                            $process_parameter_value = $process_parameter_value_save->id;

                                            

                                        } //exit;
                                    }
                                }
                                }
                            }
                        }
                        else {
                            array_push($pTypeIds,$details['id']);
                        }
                    }
                    if(!empty($pTypeIds)) {
                        array_unique($pTypeIds);
                        $ids = implode(",",$pTypeIds);
                        rtrim($ids,',');
                        $this->Tools->updateAll(array('process_type_id' => $ids), array('id' => $detail['id']));
                    }
                }
            }
        } 
        $excel2 = new Spreadsheet();
        $excel2->getActiveSheet()->getStyle("A1:D1")->getFont()->setBold(true);
    
        $excel2->getActiveSheet()->getColumnDimension('A')->setWidth(40);
        $excel2->getActiveSheet()->getColumnDimension('B')->setWidth(40);
        
        
        $worksheet = $excel2->setActiveSheetIndex(0);
        
        // //$header = ['Id','Organization', 'Business Unit'];
        $header = ['Tool Id',];
        $l = sizeof($header);
        $k=0;
        for ($i = 1;  $i <= $l; $i++) {
            $worksheet->setCellValueByColumnAndRow($i, 1, $header[$k]);
            $k++;
        }

        $i = 0;
        $j = 0;
        
        foreach ($toolArray as $k => $v) {
            //$worksheet->setCellValueByColumnAndRow($j + 0, ($i + 2), $v['id']);
           
            $worksheet->setCellValueByColumnAndRow($j + 1, ($i + 2), $v);
            
            $i++;
        }
    
        $objWriter = IOFactory::createWriter($excel2, 'Xlsx');
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="ToolDatabaseDetail.xlsx"');
        header('Cache-Control: max-age=0');
        
        $objWriter->save('php://output');

        exit;
    }
    public function findRecipes() {
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $recipeids = [];
        $toolids = [];
         $this->loadModel('Tools');
        $this->loadModel('OrderDetails');

       // $recipesData = $this->Recipes->find()->select(['id','tool_id','import_log_id','recipeid'])->contain(['Tools'])->where(['Recipes.import_log_id IS NOT NULL', 'Recipes.status' => 0,'Tools.status' => 2])->hydrate(false)->toArray();
         $recipesData = $this->Recipes->find()->contain(['ToolsLeft'])->where(['Recipes.status IN' => [0,3],'ToolsLeft.status' => 2])->hydrate(false)->toArray();
        // $tool = $this->Recipes->Tools->find('all')->where(['Tools.status =' => 2])->hydrate(false)->toArray();
       
        foreach($recipesData as $data) {
            array_push($recipeids,$data['id']);
            array_push($toolids,$data['tool_id']);
        }
        $ordersData = $this->OrderDetails->find()->select(['Orders.request_id','recipe_id','Orders.status','tool_cost','order_id'])->contain(['Orders'])->where(['Orders.is_deleted' => 0,'recipe_id IN' => $recipeids,'Orders.status !=' => 'cancelled_order'])->hydrate(false)->toArray();
        $toolsData = $this->Tools->find()->select(['hex_id','cost','id'])->where(['id IN' => $toolids])->hydrate(false)->toArray();
        
       // echo "<pre>"; print_r($toolsData); 
       // echo "<hr>";
       // echo "<pre>"; print_r($recipesData); exit;
      
        foreach($toolsData as $dd) {
         
            $hexid = explode('--',$dd['hex_id']);

            $tdata = $this->Tools->find()->where(['status' => 0,'hex_id' => $hexid[0]])->hydrate(false)->first();
            
            if(!empty($tdata)) {
                $result = $this->Recipes->find()->update()->set([
                    'tool_id' => $tdata['id'],
                    'tool_update_flag' => 1,
                ])->where([
                    'tool_id' => $dd['id'],
                    'status !=' => 2
                ])->execute();
            }
            else {
                 $result = $this->Tools->find()->update()->set([
                    'hex_id' => $hexid[0],
                    'status' => 0,
                    'tool_update_flag' => 1,
                    'comments' => 'status updated manually as tool exist in recipe'
                ])->where([
                    'id' => $dd['id']
                ])->execute();
            }
            $array[$dd['id']]['new'] = ($tdata) ? $tdata['cost'] : NULL;
            $array[$dd['id']]['old'] = $dd['cost'];
            $array[$dd['id']]['hex_id'] =  $hexid[0];
            // echo "<pre>"; print_r($tdata); exit;
            // if($dd['id'] == 47) {
            //     //echo "h";
            //     $tdata = $this->Tools->find()->where(['id' => 149])->hydrate(false)->first();
            //     $result = $this->Recipes->find()->update()->set([
            //         'tool_id' => 149,
            //         'tool_update_flag' => 1,
            //     ])->where([
            //         'tool_id' => 47
            //     ])->execute();
          
            //      $array[47]['new'] = $tdata['cost'];
            //     $array[47]['old'] = $dd['cost'];
            // }
            // else {
            //     $tdata = $this->Tools->find()->where(['id' => 56])->hydrate(false)->first();
            //      $result = $this->Recipes->find()->update()->set([
            //         'tool_id' => 56,
            //         'tool_update_flag' => 1,

            //     ])->where([
            //         'tool_id' => 90
            //     ])->execute();
            //    $array[90]['new'] = $tdata['cost'];
            //    $array[90]['old'] = $dd['cost'];
              
          //  }
           
        }
        // echo "<pre>"; print_r($array); exit;
        $excel2 = new Spreadsheet();
        $excel2->getActiveSheet()->getStyle("A1:D1")->getFont()->setBold(true);
    
        $excel2->getActiveSheet()->getColumnDimension('A')->setWidth(40);
        $excel2->getActiveSheet()->getColumnDimension('B')->setWidth(40);
        
        
        $worksheet = $excel2->setActiveSheetIndex(0);
        
        // //$header = ['Id','Organization', 'Business Unit'];
        $header = ['Recipe Id','Recipe Name', 'Logical Recipe', 'Tool ID', 'Hex ID', 'Old Tool cost','Updated Tool cost'];
        $l = sizeof($header);
        $k=0;
        for ($i = 1;  $i <= $l; $i++) {
            $worksheet->setCellValueByColumnAndRow($i, 1, $header[$k]);
            $k++;
        }

        $i = 0;
        $j = 0;
        
        foreach ($recipesData as $k => $v) {
            //$worksheet->setCellValueByColumnAndRow($j + 0, ($i + 2), $v['id']);
            $id = $v['id'];
            $recipeid = $v['recipeid'];
            $old = $array[$v['tool_id']]['old'];
            $new = $array[$v['tool_id']]['new'];
            $hex_id = $array[$v['tool_id']]['hex_id'];
            $worksheet->setCellValueByColumnAndRow($j + 1, ($i + 2), $id);
            $worksheet->setCellValueByColumnAndRow($j + 2, ($i + 2), $v['recipe_name']);
            $worksheet->setCellValueByColumnAndRow($j + 3, ($i + 2), $recipeid);
            $worksheet->setCellValueByColumnAndRow($j + 4, ($i + 2), $v['tool_id']);
            $worksheet->setCellValueByColumnAndRow($j + 5, ($i + 2), $hex_id);
            $worksheet->setCellValueByColumnAndRow($j + 6, ($i + 2), $old);
            $worksheet->setCellValueByColumnAndRow($j + 7, ($i + 2), $new);
            $i++;
        }
        //  foreach ($ordersData as $kk => $vv) {
        //     $worksheet->setCellValueByColumnAndRow($j + 1, ($i + 2), $vv['order']['request_id']);
        //     $worksheet->setCellValueByColumnAndRow($j + 2, ($i + 2), $vv['order']['status']);
           
        //     $i++;
        //  }
        $objWriter = IOFactory::createWriter($excel2, 'Xlsx');
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="RecipeDatabaseDetail.xlsx"');
        header('Cache-Control: max-age=0');
        
        $objWriter->save('php://output');

        exit;
    }
    
}