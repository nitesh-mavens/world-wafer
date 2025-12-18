<?php

namespace App\Controller\Admin;
use Cake\Core\Configure;
use Cake\Event\Event;
use App\Controller\AppController;

use Cake\Network\Exception\NotFoundException;
use Cake\View\Exception\MissingTemplateException;
use Cake\Core\Exception\Exception;
use Cake\ORM\Entity;
use Cake\Filesystem\File;
use Cake\Filesystem\Folder;
use Cake\Datasource\ConnectionManager;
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
 * ProcessParameters Controller
 *
 * @property \App\Model\Table\ProcessParametersTable $ProcessParameters
 *
 * @method \App\Model\Entity\ProcessParameter[] paginate($object = null, array $settings = [])
 */
class ProcessParametersController extends AppController {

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
    
    public function initialize(){
        parent::initialize();
        $this->loadModel('BusinessUnits');
    }
    
    public function beforeFilter(Event $event) {
        parent::beforeFilter($event);
        if(!$this->request->is('ajax')){
            $this->authCheckManual('process_params_manage_access');
        }        
        /* move to common traits
        $user = $this->request->session()->read('Auth.User');
        if (!in_array($user['user_role_id'], Configure::read('process_params_manage_access'))) {
            //$this->redirect(['controller' => 'dashboard', 'action' => 'index']);
            $this->redirect(['controller'=>'NewsAnnouncements','action' => 'index']);    
        }*/
        $this->loadModel('Sites');
        $sites = $this->Sites->find('list', ['keyField' => 'id', 'valueField' => function($row) { return $row['site_name'];}])->where(['status' => 0])->order(['Sites.site_name' => 'asc'])->hydrate(false)->toArray();
        $this->set(compact('sites'));
    }

    public function index() {
        
        $this->loadModel('ProcessType');
        $users = $this->Auth->user();
        $user = $this->request->session()->read('Auth.User');
        $getstatus = array('0' => 'Active', '1' => 'Inactive');
      
        $queryArray = $this->request->query();
        $session = $this->request->session();
        if(!empty($queryArray)){            
            $session->write('search_history.proc_param_listing', $queryArray);
        }else{
            $session->delete('search_history.proc_param_listing');
        }


        $condition_new = [];
        if($this->request->query('site_id')){
            $searchtoolsiteid = $this->request->query('site_id');
            //$searchtoolsiteids  = implode(',', $searchtoolsiteid);
            $condition['ProcessType.site_id IN']  = $searchtoolsiteid;
            $condition_new['site_id IN']  = $searchtoolsiteid;
            
        }
        else{
            if(!isset($_GET['site_id'])){ 
                $searchtoolsiteid  = $this->logged_in_user_site_id();
                if($searchtoolsiteid>0){                     
                    $condition_new['site_id IN']  = $searchtoolsiteid;
                    $condition['ProcessType.site_id IN']  = $searchtoolsiteid;
                }                
            }
        }
        if ($this->request->query('processtype')) {
            $searchprocesstype = $this->request->query('processtype');
            $condition['ProcessParameters.process_type_id'] = $searchprocesstype;
        }

        if ($this->request->query('status') || ($this->request->query('status') == '0')) {
            $searchstatus = $this->request->query('status');
            $condition['ProcessParameters.status'] = $searchstatus;
        }

        if (in_array($user['user_role_id'], Configure::read('super_admin_access'))) {
            $ptypes = $this->ProcessType->find('all')->where(['ProcessType.status !=' => 2, $condition_new])->order(['ProcessType.process_type' => 'asc']);
        } else {
            // $condition = ['ProcessParameters.status !=' => 2, 'ProcessParameters.organization' => $users['business_unit']];
            // $ptypes = $this->ProcessType->find('all')->where(['ProcessType.status !=' => 2,'ProcessType.organization'=>$user['business_unit']])->order(['ProcessType.process_type' => 'asc']);
            $ptypes = $this->ProcessType->find('all')->where(['ProcessType.status !=' => 2, $condition_new])->order(['ProcessType.process_type' => 'asc']);
        }

        $processTypes = array();
        foreach ($ptypes as $key => $value) {
            $processTypes[$value['id']] = $value['process_type'];
        }
        $this->paginate = [
             'maxLimit' => Configure::read('listing_rows'),
            'limit' => Configure::read('listing_rows'),
            'contain' => ['ProcessType.Sites', 'Users'],
            'conditions' => $condition,
            'order' => ['ProcessParameters.parameter_name' => 'ASC']
        ];
        $processParameters = $this->paginate($this->ProcessParameters);        
        $this->loadModel('ProcessParameterHistory');
        $history_data = $this->ProcessParameterHistory->find('list',['keyField' => 'id','valueField'=>'process_parameter_id'])->select('process_parameter_id')->hydrate(false)->toArray();
        $process_parameter_history = array();
        if(!empty($history_data)){
            $valsCount = array_count_values($history_data);
            $process_parameter_history = array_unique($history_data);
        }


        $this->set(compact('user','processParameters','valsCount','processTypes', 'getstatus', 'searchprocesstype', 'searchstatus','process_parameter_history','searchtoolsiteid'));
        $this->set('_serialize', ['processParameters']);
    }
    
    public function processParameterExportNew(){
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);

        $user = $this->Auth->user();
        $user_role_id = $user['user_role_id'];
        $access = Configure::read('export_menu_access');
        
        if (in_array($user_role_id, $access)) {
            $condition['ProcessParameters.status !='] = 2;
            $processParameters = $this->ProcessParameters->find()->contain(['ProcessType', 'Users','BusinessUnits','MeasurementType','ProcessType.Sites'])->where($condition)->order(['ProcessParameters.id'=> 'ASC'])->hydrate(false)->toArray();
//            pr($processParameters);
//            die();
            /* To export Excel */
            $excel2 = new Spreadsheet();
            $excel2->getActiveSheet()->getStyle("A1:I1")->getFont()->setBold(true);

            foreach(range('B','H') as $columnID) {
                $excel2->getActiveSheet()->getColumnDimension($columnID)
                    ->setAutoSize(true);
            }

            $worksheet = $excel2->setActiveSheetIndex(0);

            $header = ['ID','Process Area','Parameter Name','Keywords','Site Name','Measurement Types','Description','Include In Recipe Name'];

            $l = sizeof($header);
            $k = 0;
            for ($i = 1; $i <= $l; $i++) {
                $worksheet->setCellValueByColumnAndRow($i, 1, $header[$k]);
                $k++;
            }


            $i = 0;
            $j = 0;

            foreach ($processParameters as $k => $v) { 
                
                $worksheet->setCellValueByColumnAndRow($j + 1, ($i + 2), $v['id']);
                $worksheet->setCellValueByColumnAndRow($j + 2, ($i + 2), $v['process_type']['process_type']);
                $worksheet->setCellValueByColumnAndRow($j + 3, ($i + 2), $v['parameter_name']);
                $worksheet->setCellValueByColumnAndRow($j + 4, ($i + 2), $v['keywords']);
                $worksheet->setCellValueByColumnAndRow($j + 5, ($i + 2), $v['process_type']['site']['site_name']);
                $worksheet->setCellValueByColumnAndRow($j + 6, ($i + 2), $v['measurement_type']['measurement_type_name']);
                $worksheet->setCellValueByColumnAndRow($j + 7, ($i + 2), $v['description']);
                $include_in_recipe = ($v['include_in_recipe'] == 0) ? "No" :  "Yes";
                $worksheet->setCellValueByColumnAndRow($j + 8, ($i + 2), $include_in_recipe);
                $i++;
            }

            $objWriter = IOFactory::createWriter($excel2, 'Xlsx');
            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment;filename="ProcessParameterExcel.xlsx"');
            header('Cache-Control: max-age=0');

            $objWriter->save('php://output');

        exit;
        }else{
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(['action' => 'index']);
        }
        $this->set(compact('processParameters'));
        
    }
    public function processParameterExport(){
        $user = $this->Auth->user();
        $user_role_id = $user['user_role_id'];
        $access = Configure::read('export_menu_access');
        
        if (in_array($user_role_id, $access)) {
            $condition['ProcessParameters.status !='] = 2;
            $processParameters = $this->ProcessParameters->find()->contain(['ProcessType', 'Users','BusinessUnits','MeasurementType','ProcessType.Sites'])->where($condition)->order(['ProcessParameters.id'=> 'ASC'])->hydrate(false)->toArray();
//            pr($processParameters);
//            die();
        }else{
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(['action' => 'index']);
        }
        $this->set(compact('processParameters'));
        
    }
    
    /**
     * View method
     *
     * @param string|null $id Process Parameter id.
     * @return \Cake\Http\Response|void
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null) {
        $processParameter = $this->ProcessParameters->get($id, [
            'contain' => ['ProcessType', 'ProcessParameterValues']
        ]);

        $this->set('processParameter', $processParameter);
        $this->set('_serialize', ['processParameter']);
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add() {
        $user = $this->request->session()->read('Auth.User');
        $userid = $this->Auth->user('id');
        $processParameter = $this->ProcessParameters->newEntity();
        if ($this->request->is('post')) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
                die;
            }
            $processParameter = $this->ProcessParameters->patchEntity($processParameter, $this->request->getData());
            $processParameter->created_by = $userid;
            if(!empty($this->request->getData('include_in_recipe')) && $this->request->getData('include_in_recipe') == 'on')
            {
                $processParameter->include_in_recipe = 1;
            }
            else
            {
                $processParameter->include_in_recipe = 0;
            }
          /*  if($user['user_role_id'] != 5)
            {
                 $processParameter->organization = $user['business_unit'];
            }
            else
            {
                 $processParameter->organization = $this->request->data['organization'];
            }*/
            $processParameter->organization = $user['business_unit'];
            if(!empty($this->request->getData('finite_options')) && $this->request->getData('finite_options') == 'on')
            {
                $processParameter->finite_options = 1;
            }
            
            if ($this->ProcessParameters->save($processParameter)) {
                $this->Flash->success(__('The process parameter has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The process parameter could not be saved. Please, try again.'));
        }
        $sites = $this->BusinessUnits->find()->select(['Sites.id'])->contain(['Sites'])->where(['BusinessUnits.id' => $user['business_unit']])->hydrate(false)->first();

        if (in_array($user['user_role_id'], Configure::read('organization_drop_access'))) {
            $processTypes = $this->ProcessParameters->ProcessType->find('all')->where(['ProcessType.status =' => 0,'ProcessType.site_id' => $sites['site']['id']])->order(['ProcessType.process_type' => 'asc']); 
            //$processTypes = $this->ProcessParameters->ProcessType->find('all')->where(['ProcessType.status =' => 0]); 
        }
        else {
            $processTypes = $this->ProcessParameters->ProcessType->find('all')->where(['ProcessType.status =' => 0,'ProcessType.site_id' => $sites['site']['id']])->order(['ProcessType.process_type' => 'asc']); 
            //$processTypes = $this->ProcessParameters->ProcessType->find('all')->where(['ProcessType.status =' => 0,'ProcessType.organization' => $user['business_unit']])->order(['ProcessType.process_type' => 'asc']);
        }
        $selectedSites = $sites['site']['id'];
        $prcstype = array();
        foreach ($processTypes as $key => $value) {
            $prcstype[$value['id']] = $value['process_type'];
        }
        $this->loadModel('MeasurementType');
        $measurementTypes = $this->MeasurementType->find('list', ['keyField' => 'id','valueField'=>'measurement_type_name'])->where(['MeasurementType.status =' => 0 ])->order(['MeasurementType.measurement_type_name' => 'asc']);
        if (in_array($user['user_role_id'], Configure::read('organization_drop_access')))
        {
          /*  $bu_abbr = $this->BusinessUnits->find('list',['keyField' => 'id','valueField'=>'name'])->where(['BusinessUnits.status'=>0]);          
            $bu_abbr = $bu_abbr->toArray(); */
            
        }
        $this->set(compact('measurementTypes','processParameter', 'prcstype','user','bu_abbr','selectedSites'));
        $this->set('_serialize', ['processParameter']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Process Parameter id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null) {
        $user = $this->request->session()->read('Auth.User');
        $processParameter = $this->ProcessParameters->get($id, [
            'contain' => ['ProcessType']
        ]);
        
        $selectedSites = $processParameter['process_type']['site_id'];
        
        //$refer_url = $this->referer('/', true); 
        
        $refer_url = [];
        $search_history = $this->request->session()->read('search_history');
        if(!empty($search_history)){
            if(isset($search_history['proc_param_listing']) && !empty($search_history['proc_param_listing'])){
                $refer_url = $search_history['proc_param_listing'];
            }
        }
        
        if ($this->request->is(['patch', 'post', 'put'])) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
                die;
            }
            //$refer_url = $this->request->getData('refer_url');
            $processParameter = $this->ProcessParameters->patchEntity($processParameter, $this->request->getData());    
            if(!empty($this->request->getData('include_in_recipe')) && $this->request->getData('include_in_recipe') == 'on')
            {
                $processParameter->include_in_recipe = 1;
            }
            else
            {
                $processParameter->include_in_recipe = 0;
            }
            
           $processParameter->modified_by = $user['id'];
         /* if($user['user_role_id'] != 5)
            {
                 $processParameter->organization = $user['business_unit'];
            }
           else
            {
                 $processParameter->organization = $this->request->data['organization'];
            } */
            $processParameter->organization = $user['business_unit'];
            if(!empty($this->request->getData('finite_options')) && $this->request->getData('finite_options') == 'on')
            {
                $processParameter->finite_options = 1;
            }
            else
            {
                 $processParameter->finite_options = 0;
            }
            if ($this->ProcessParameters->save($processParameter)) {
                $this->Flash->success(__('The process parameter has been saved.'));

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
            $this->Flash->error(__('The process parameter could not be saved. Please, try again.'));
        }
    /*    if($user['user_role_id'] != 5){
        $processTypes = $this->ProcessParameters->ProcessType->find('all')->where(['ProcessType.status =' => 0,'ProcessType.organization' => $user['business_unit']]);
        }
        else {
        $processTypes = $this->ProcessParameters->ProcessType->find('all')->where(['ProcessType.status =' => 0,'ProcessType.organization' => $processParameter->organization]);
        }*/
      //  $processTypes = $this->ProcessParameters->ProcessType->find('all')->where(['ProcessType.status =' => 0,'ProcessType.organization' => $user['business_unit']]);
        //$sites = $this->BusinessUnits->find()->select(['Sites.id'])->contain(['Sites'])->where(['BusinessUnits.id' => $user['business_unit']])->hydrate(false)->first();

        if (in_array($user['user_role_id'], Configure::read('organization_drop_access'))) {
            $processTypes = $this->ProcessParameters->ProcessType->find('all')->where(['ProcessType.status =' => 0,'ProcessType.site_id' => $selectedSites])->order(['ProcessType.process_type' => 'asc']); // For test
            //$processTypes = $this->ProcessParameters->ProcessType->find('all')->where(['ProcessType.status =' => 0]); // for live
        }else {
            $processTypes = $this->ProcessParameters->ProcessType->find('all')->where(['ProcessType.status =' => 0,'ProcessType.site_id' => $selectedSites])->order(['ProcessType.process_type' => 'asc']); // For test

            //$processTypes = $this->ProcessParameters->ProcessType->find('all')->where(['ProcessType.status =' => 0,'ProcessType.organization' => $user['business_unit']])->order(['ProcessType.process_type' => 'asc']);
        }
        $prcstype = array();
        foreach ($processTypes as $key => $value) {
            $prcstype[$value['id']] = $value['process_type'];
        }
        if (in_array($user['user_role_id'], Configure::read('organization_drop_access')))
        {
            $bu_abbr = $this->BusinessUnits->find('list',['keyField' => 'id','valueField'=>'name'])->where(['BusinessUnits.status'=>0]);          
            $bu_abbr = $bu_abbr->toArray(); 
        }
        //$processTypes = $this->ProcessParameters->ProcessType->find('all')->where(['ProcessType.id' => $processParameter->process_type_id])->hydrate(false)->first();
      //  print_r($processTypes);
        //$selectedSites = $processTypes['site_id'];
       // print_r($selectedSites) ;
       // die();
        $this->loadModel('MeasurementType');
        $measurementTypes = $this->MeasurementType->find('list', ['keyField' => 'id','valueField'=>'measurement_type_name'])->where(['MeasurementType.status =' => 0 ])->order(['MeasurementType.measurement_type_name' => 'asc']);
        $this->set(compact('measurementTypes','processParameter', 'prcstype','bu_abbr','user','refer_url','selectedSites'));
        $this->set('_serialize', ['processParameter']);
    }
    
    public function history($id = null,$historyid = null) {
        if(empty($id)){
            return $this->redirect(['controller' => 'ProcessParameters', 'action' => 'index']);
        }
        
        $user = $this->request->session()->read('Auth.User');
        $processParameter = $this->ProcessParameters->get($id, [
            'contain' => []
        ]);
        
        if($user['user_role_id'] != 5){
        $processTypes = $this->ProcessParameters->ProcessType->find('all')->where(['ProcessType.status =' => 0,'ProcessType.organization' => $user['business_unit']]);
        }
        else {
        $processTypes = $this->ProcessParameters->ProcessType->find('all')->where(['ProcessType.status =' => 0,'ProcessType.organization' => $processParameter->organization]);
        }
        $prcstype = array();
        foreach ($processTypes as $key => $value) {
            $prcstype[$value['id']] = $value['process_type'];
        }
        if (in_array($user['user_role_id'], Configure::read('organization_drop_access')))
        {
            $bu_abbr = $this->BusinessUnits->find('list',['keyField' => 'id','valueField'=>'name'])->where(['BusinessUnits.status'=>0]);          
            $bu_abbr = $bu_abbr->toArray(); 
        }
        $this->loadModel('ProcessParameterHistory');
        $process_parameter_history_list = $this->ProcessParameterHistory->find()->contain([])->where(['process_parameter_id' => $id])->order(['id' => 'DESC'])->hydrate(false)->toArray();;
        $nextHistory = $this->ProcessParameterHistory->find()->select(['Id'=>'id','Created'=>'created','Modified'=>'modified'])->where(['id !='=>$historyid, 'id >=' => $historyid,'process_parameter_id' => $id])->limit(1)->order(['id' => 'ASC'])->hydrate(false)->toArray();
        
        $compare_result = array();
        if($historyid){
            if(!empty($nextHistory)){
                $historyIdNext = $nextHistory[0]['Id'];
                $current_data_compare = $this->ProcessParameterHistory->get($historyIdNext, ['contain' => []])->toArray();
                $history_data_compare = $this->ProcessParameterHistory->get($historyid, ['contain' => []])->toArray();
                $process_parameter_history = $this->ProcessParameterHistory->get($historyid, ['contain' => []])->toArray();
                $compare_result = array_diff_assoc($history_data_compare,$current_data_compare);
                $processParameter = $this->ProcessParameterHistory->get($historyIdNext, ['contain' => []]);
                $processtypes = $this->ProcessParameterHistory->ProcessType->find('all')->where(['ProcessType.id' => $processParameter->process_type_id])->first();
                $siteselect_history = $processtypes->site_id;
            }   
        }
        $this->loadModel('Users');
        $allUsers = $this->Users->find('list', ['keyField' => 'id','valueField'=> function($row) { return $row['first_name'] . ' ' . $row['last_name'];}])->hydrate(false)->toArray();
        $this->loadModel('ProcessType');
        $processtypes = $this->ProcessParameters->ProcessType->find('all')->where(['ProcessType.id' => $processParameter->process_type_id])->first();
         $siteselect = $processtypes->site_id; 
        // echo $siteselect;
      //   die();
        //pr($compare_result);
        $this->loadModel('MeasurementType');
        $measurementTypes = $this->MeasurementType->find('list', ['keyField' => 'id','valueField'=>'measurement_type_name'])->where(['MeasurementType.status =' => 0 ])->hydrate(false)->toArray();
        
        $this->set(compact('measurementTypes','processParameter','allUsers','compare_result','process_parameter_history', 'compare_resul','prcstype','bu_abbr','user','process_parameter_history_list','historyid','siteselect','siteselect_history'));
        $this->set('_serialize', ['processParameter']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Process Parameter id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null) {
        $user = $this->request->session()->read('Auth.User');
        $this->request->allowMethod(['post', 'delete']);
        if($this->request->allowMethod(['post', 'delete']) && $this->view_only == 2 ){            
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
                die;
            }
        }
        $processParameter = $this->ProcessParameters->get($id);
        $processParameter->modified_by = $user['id'];
        $data['status'] = 2;
        $process_params = $this->ProcessParameters->patchEntity($processParameter, $data);
        if ($this->ProcessParameters->save($process_params)) {
            $this->Flash->success(__('The process parameter has been deleted.'));
        } else {
            $this->Flash->error(__('The process parameter could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    public function ajaxGetProcessParams() {
        $parameters = $this->processParams();
        $html = "";
         $this->loadModel('MeasurementTypeValues');
        if(!empty($_POST['id']))
        {
        $this->loadModel('Tools');
        $tooldata = $this->Tools->get($_POST['id']);
            if(($tooldata->tool_type) == 2 && !empty($tooldata->tool_type))
            {
                $html .= '<input type="hidden" value="2" class="tool_type">';
            }
            if(($tooldata->tool_type) == 1 && !empty($tooldata->tool_type))
            {
               
                $html .= '<input type="hidden" value="1" class="tool_type">';
            }
            if(($tooldata->tool_type) == 0 || empty($tooldata->tool_type))
            {
                $html .= '<input type="hidden" value="0" class="tool_type">';
            }
         $html .= '<input type="hidden" class="tool_not_both" name="recipe_type" style="display:none;">';
        $html .= '<input type="hidden" name="department_id" value="'.$tooldata->department_id.'">';
        }
        foreach ($parameters as $value) {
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
            $params_value = $this->processParamsValues($value['id']);
            
            
   
            //if (count($params_value) > 0) {
              $html .= '<div class="row"><div class="col-sm-12 dropdown-mrn-top"><label for="'.$value['id'].'" class="custom-check">
                <input type="checkbox" class="select_parameter" name="parameter[]" id="'.$value['id'].'" value="' . $value['id'] . '">
                <span></span>' . $value['parameter_name'] . '</label>
              </div><div class="col-sm-12 custom_ptype">';
                $html .= '<div class="chosen-select-main dropdown-chosen params_val-main recipe_select_params">
   <select name="parameter_value[]" multiple="multiple" class="chosen-select params_val select_pp_values">';

                foreach ($params_value as $val) {
                    $html .= '<option value=' . $value['id'] . ',' . $val['id'] . '>' . $val['parameter_value'] .' ' .$val['measurement_unit']. '</option>';
                }
                $html .= '</select><div class="paramsnewadd" style="display:none"><i class="fa fa-plus extraparams" data-attr="'.$value['id'].'" data-measure="'.$measurement.'" aria-hidden="true" title="Add New Parameters"></i></div><div class="appendtext"></div></div>';

                $html .= '</div></div><script>$(".chosen-select").chosen({width: "100%"});</script>';
            
             
            //}
        }
        echo $html;
        die;
    }
    
    public function ajaxGetMeasurements()
    {
       $html = '';
        if(!empty($_POST['id'])){
            $this->loadModel('ProcessParameters');
            $this->loadModel('MeasurementTypeValues');
            $prcsdata = $this->ProcessParameters->get($_POST['id']);
            //$html .= '<div class="appendparam measureunit"><input type="number" class="measure_items"   name="process_params_vals['.$_POST['id'].'][]"><i class="fa fa-plus extraparams1" data-measure="yes" data-attr="'.$_POST['id'].'" aria-hidden="true" title="Add New Parameters"></i><i class="fa fa-minus minusrow" data-attr="'.$_POST['id'].'" aria-hidden="true" title="Add New Parameters"></i>';
            $html .= '<div class="appendparam measureunit"><input type="number" class="measure_items"   name="process_params_vals['.$_POST['id'].'][]"><i class="fa fa-minus minusrow" data-attr="'.$_POST['id'].'" aria-hidden="true" title="Add New Parameters"></i>';
            $html .= '<select class="measure_items" name="measure_type['.$_POST['id'].'][]">';
             if(!empty($prcsdata->measurement_type_id))
            {
                 $measure_vals = $this->MeasurementTypeValues->find('all', ['conditions' => ['MeasurementTypeValues.measurement_type_id' => $prcsdata->measurement_type_id, 'status =' => 0]])->hydrate(false)->toArray();
            
                if(!empty($measure_vals)){
                 
                    foreach($measure_vals as $measure_val){
                        $html .= '<option value="'.$measure_val['id'].'">'.$measure_val['measurement_unit'].'</option>';
                    }
                }
            }
            $html .= '</select></div>';
          
        }
       echo $html; die;
    }

    /**
     * Return process parameters based on process type
     *
     * @param string|null $id Process Parameter id.
     * @return \Cake\Http\Response|void
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function processParams($id = null,$ptype=null) {
        $id = ($_POST['id']) ? $_POST['id'] : null;
        $ptype = ($_POST['ptype']) ? $_POST['ptype'] : null;
        
        //$id = 1;
        if (!empty($id)) {
            $this->loadModel('Tools');
            $tools = $this->Tools->find('all', ['conditions' => ['Tools.id' => $id]])->first();
            if (!empty($tools->process_type_id)) {
                $processParameter = $this->ProcessParameters->find('all')->where(['ProcessParameters.process_type_id =' => $ptype, 'ProcessParameters.status' => 0])->order(['ProcessParameters.parameter_name' => 'ASC']);
                return $processParameter->hydrate(false)->toArray();
                die;
            }
        }
    }

    public function processParamsValues($id = null) {
        //$id = ($_POST['id']) ? $_POST['id'] : null;
        if (!empty($id)) {
            $this->loadModel('ProcessParameterValues');
            $params_value = $this->ProcessParameterValues->find('all', ['conditions' => ['ProcessParameterValues.process_parameter_id' => $id,'ProcessParameterValues.status !=' => 2]]);
            return $params_value->order(['ProcessParameterValues.parameter_value'=>'asc'])->hydrate(false)->toArray();
            die;
        }
    }

    
    public function ajaxGetProcessType() {
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        if (!empty($_POST['id'])) {
            $this->loadModel('ProcessType');
          /*  $params_value = $this->ProcessType->find('all', ['conditions' => ['ProcessType.organization' => $_POST['id'],'ProcessType.status =' => 0]]); */
            $site_array = explode(",",$_POST['id']);
            $params_value = $this->ProcessType->find('all', ['conditions' => ['ProcessType.site_id IN' => $site_array,'ProcessType.status =' => 0]]); 
            $params = $params_value->hydrate(false)->toArray();
            $html = "";
            foreach($params as $param)
            {
                $html .= '<option value="'.$param['id'].'">'.$param['process_type'].'</option>';
            }
            echo $html;
            die;
        }
    }
    
    public function ajaxGetProcessParamsEdit() {
        $parameters = $this->processParamsEdit();
        $reci_params = $this->getRecipesParameters($_POST['recipeid']);
        $html = "";
        if(!empty($_POST['id']))
        {
        $this->loadModel('Tools');
        $tooldata = $this->Tools->get($_POST['id']);
        $html .= '<input type="hidden" name="department_id" value="'.$tooldata->department_id.'">';
        }

        $i = 0;
        foreach ($parameters as $value) {
            $selected = (in_array($value['id'], $reci_params)) ? "checked" : null;
            $display = "";
            $params_value = $this->processParamsValuesEdit($value['id']);
            $html .= '<div class="row"><div class="col-sm-12 dropdown-mrn-top "><label for="'.$value['id'].'" class="custom-check">
                <input type="checkbox" class="select_parameter" name="parameter[]" id="'.$value['id'].'" ' . $selected . '  value="' . $value['id'] . '" >
               <span></span>' . $value['parameter_name'] . '</label>
              </div><div class="col-sm-12">';
            //if (count($params_value) > 0) {
                if($selected == "checked")  {  $display = "block"; } else { $display = "none"; }
                $html .= '<div class="chosen-select-main dropdown-chosen params_val-main recipe_select_params" style="display:'.$display.'">
   <select name="parameter_value[]" multiple="multiple" class="chosen-select params_val select_pp_values">';

                foreach ($params_value as $val) {
                    $valueid = $this->getRecipesParametersValues($_POST['recipeid'], $value['id']);

                    if ($valueid[0] != "") {
                        $selected_value = (in_array($val['id'], $valueid)) ? "selected" : null;
                    } else {
                        $selected_value = '';
                    }

                    $html .= '<option ' . $selected_value . ' value=' . $value['id'] . ',' . $val['id'] . '>' . $val['parameter_value'] .' ' .$val['measurement_unit'].'</option>';
                }
                $html .= '</select><div class="paramsnewadd"><i class="fa fa-plus extraparams" data-attr="'.$value['id'].'" aria-hidden="true" title="Add New Parameters"></i></div><div class="appendtext"></div></div>';
           // }
            $html .= '</div></div><script>$(".chosen-select").chosen({width: "100%"});</script>';
            $i++;
        }
        echo $html;
        die;
    }
    /**
     * Return process parameters based on process type
     *
     * @param string|null $id Process Parameter id.
     * @return \Cake\Http\Response|void
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function processParamsEdit($id = null) {
        $id = ($_POST['id']) ? $_POST['id'] : null;
        $ptype = ($_POST['ptype']) ? $_POST['ptype'] : null;
        //$id = 1;
        if (!empty($id)) {
            $this->loadModel('Tools');
            $tools = $this->Tools->find('all', ['conditions' => ['Tools.id' => $id]])->first();
            if (!empty($tools->process_type_id)) {
                $processParameter = $this->ProcessParameters->find('all')->where(['ProcessParameters.process_type_id' => $ptype,'ProcessParameters.status' => 0])->order(['ProcessParameters.parameter_name' => 'ASC']);
                return $processParameter->hydrate(false)->toArray();
                die;
            }
        }
    }

    public function processParamsValuesEdit($id = null) {
        //$id = ($_POST['id']) ? $_POST['id'] : null;
        if (!empty($id)) {
            $this->loadModel('ProcessParameterValues');
            $params_value = $this->ProcessParameterValues->find('all', ['conditions' => ['ProcessParameterValues.process_parameter_id' => $id]]);
            return $params_value->order(['ProcessParameterValues.parameter_value'=>'asc'])->hydrate(false)->toArray();
            die;
        }
    }

    public function getRecipesParameters($id = null) {
        $this->loadModel('RecipeParameters');
        $rec_params = $this->RecipeParameters->find('all', ['conditions' => ['RecipeParameters.recipe_id' => $id]]);
        $parameters = array();
        foreach ($rec_params as $value) {
            $parameters[] = $value->process_parameter_id;
        }
        return $parameters;
    }

    public function getRecipesParametersValues($recipeid, $parameterid) {
        $this->loadModel('RecipeParameterValues');
        $rec_params_val = $this->RecipeParameterValues->find('all', ['conditions' =>
            ['RecipeParameterValues.process_parameter_id' => $parameterid, 'RecipeParameterValues.recipe_id' => $recipeid]]);
        $params_value = $rec_params_val->hydrate(false)->toArray();
        $parameter_vals = array();
        if (!empty($params_value)) {
            foreach ($params_value as $value) {
                $parameter_vals[] = $value['process_parameter_value_id'];
            }
        }

        return (!empty($parameter_vals)) ? $parameter_vals : null;
    }

    /** import Process */
    // public function import()
    // {	
    //     $user = $this->Auth->user();
    //     $user_role_id = $user['user_role_id'];
    //     $access = Configure::read('import_menu_access');
    //     if (!in_array($user_role_id, $access)) {
    //         $this->Flash->error(__(Configure::read('email.token_empty')));
    //         return $this->redirect(['action' => 'index']);
    //     }
    //     $current_user_id = $this->Auth->user('id');
	// 	$import_folder = 'process_parameters';
	// 	$Data_to_insert = [];
	// 	$Data_to_update = [];
	// 	$sheetData = [];
	// 	$head_data = [];
	// 	$error = 0;
	// 	$success = 0;
	// 	if ($this->request->is('post')) {
			 
	// 		$connection = ConnectionManager::get('default');
	// 		try{
	// 			$posted_data = $this->request->data();
	// 			if(!empty($posted_data)){
                     
	// 				if(!in_array($posted_data['file_name']['type'],array('text/csv','application/vnd.ms-excel','application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'))){ /** Checking for valid file extention */
    //                 	throw new Exception("Please upload valid csv,xlsx,xls file to proceed"); 
    //             	}else{
	// 					$filename = $posted_data['file_name']['name'];
	// 					if($filename == ''){ 
	// 						throw new Exception("Please choose file.");
	// 					}
	// 					$tempname = $posted_data['file_name']['tmp_name'];
    //                     $file_data = $this->importFile($filename,$tempname,$import_folder);
                        
						  
	// 					if(!empty($file_data)){ /** checking if file data and file path exist */
	// 						$sheetData = (isset($file_data['sheetData']))?$file_data['sheetData']:[];
							 
	// 						$head_data = (!empty($sheetData))?array_shift($sheetData):[];
	// 						$headCount = (!empty($head_data))?count($head_data):0; 
							  						 
	// 						if(!empty($sheetData)){ /** Checking if uploaded sheet empty */
								 
	// 							if($headCount!=){
	// 								throw new Exception("Invalid file template");
	// 							}else{
	// 								$this->loadModel('Sites');
	// 								$this->loadModel('ProcessType');
	// 								$this->loadModel('MeasurementType');
	// 								$all_sites = $this->Sites->find('all')->select(['id','site_name'=>'lower(site_name)'])->where(['status'=>0])->hydrate(false)->toArray(); 

                                    
    //                                 $all_process_type = $this->ProcessType->find('all')->select(['id','process_type'=>'lower(process_type)','site_id'])->where(['status'=>0])->hydrate(false)->toArray(); 

    //                                 $all_measurement_type = $this->MeasurementType->find('all')->select(['id','measurement_type_name'=>'lower(measurement_type_name)'])->where(['status'=>0])->hydrate(false)->toArray();

                                     
									  
	// 								$include_in_recipe_values = ['yes'=>1,'no'=>0,'y'=>1,'n'=>0]; 
									
									
	// 								foreach($sheetData as $k=>$v){
										 
	// 									if( 
	// 										empty(trim($v[0])) && 
	// 										empty(trim($v[1])) && 
	// 										empty(trim($v[2])) && 
	// 										empty(trim($v[3])) && 
	// 										empty(trim($v[4])) && 
	// 										empty(trim($v[5])) && 
	// 										empty(trim($v[6])) && 
	// 										empty(trim($v[7]))  
	// 									){
	// 										unset($sheetData[$k]);
	// 										continue;//skip the row if all columns are empty
	// 									}

	// 									$err = '';
	// 									$id = null;
	// 									$process_area = (isset($v[0]) && trim($v[0])!='')?trim($v[0]):null;
	// 									$parameter_name = (isset($v[1]) && trim($v[1])!='')?trim($v[1]):null;
	// 									$keywords = (isset($v[2]) && trim($v[2])!='')?trim($v[2]):'';
	// 									$site_name = (isset($v[3]) && trim($v[3])!='')?trim($v[3]):null;
	// 									$measurement_types = (isset($v[4]) && trim($v[4])!='')?trim($v[4]):null;
	// 									$description = (isset($v[5]) && trim($v[5])!='')?trim($v[5]):'';										 
	// 									$include_in_recipe = (isset($v[6]) && trim($v[6])!='')?strtolower(trim($v[6])):'no';
                                         
																				 
	// 									/** Validating Data */										
	// 									$err .= (is_null($site_name))?'Site name is required, ':'';
	// 									$err .= (is_null($process_area))?'Process area is required, ':'';
	// 									$err .= (is_null($parameter_name))?'Parameter name is required, ':'';
	// 									$err .= (!array_key_exists($include_in_recipe,$include_in_recipe_values))?'Invalid include in recipe value (Only yes,no,y,n allowed), ':'';
                                        
    //                                     $err .= $this->str_len('Parameter name',$parameter_name,255);
    //                                     $err .= $this->str_len('Keywords',$keywords,255);
                                         


	// 									if(!is_null($id)){
	// 										$checkDuplicate = $this->searchArray($sheetData,[0=>$id]);
    //                                         $err .= (count($checkDuplicate)>1)?'Duplicate ID in sheet, ':''; 
                                            
    //                                         $checkDuplicate = $this->searchArray($sheetData,[0=>$id,1=>$process_area,2=>$parameter_name,4=>$site_name]);
	// 									    $err .= (count($checkDuplicate)>1)?'Duplicate parameter name in sheet, ':'';

	// 									}else{
    //                                         $checkDuplicate = $this->searchArray($sheetData,[1=>$process_area,2=>$parameter_name,4=>$site_name]);
    //                                         $err .= (count($checkDuplicate)>1)?'Duplicate parameter name in sheet, ':''; 

    //                                     }										  
                                        
                                         
    //                                     $checkSiteId = $this->searchArray($all_sites,['site_name'=>$site_name]);
    //                                     $site_id = (!empty($checkSiteId))?$checkSiteId[0]['id']:0;                  
    //                                     $err .= (count($checkSiteId)==0)?'Invalid site name, ':'';	

    //                                     $checkProcessType = $this->searchArray($all_process_type,['process_type'=>$process_area,'site_id'=>$site_id]);
                                        
                                        
    //                                     $process_type_id = (!empty($checkProcessType))?$checkProcessType[0]['id']:0;
    //                                     $err .= (count($checkProcessType)==0)?'Invalid process type, ':'';   
                                        
    //                                     $measurement_type_id = null;
    //                                     if(!is_null($measurement_types)){
    //                                         $check_measurement_type = $this->searchArray($all_measurement_type,['measurement_type_name'=>$measurement_types]);
    //                                         $measurement_type_id = (!empty($check_measurement_type))?$check_measurement_type[0]['id']:0;
    //                                         $err .= (count($check_measurement_type)==0)?'Invalid measurement type, ':'';
    //                                     }
                                        
                                         
    //                                     if(!is_null($id)){
    //                                         $check_by_id = $this->ProcessParameters->find('all')->select(['id'])->where(['status in'=>[0,1],'id'=>$id])->hydrate(false)->toArray();  
    //                                         $err .= (empty($check_by_id))?'Invalid ID, ':'';                                            
    //                                     }
                                         
                                        
                                        

	// 									if(trim($err)!=''){ $error++;
    //                                         $err = rtrim($err,', ');}
	// 									    $sheetData[$k]['errors'] = $err;
	// 									/** //Validating Data */

	// 									$include_in_recipe_id = (isset($include_in_recipe_values[$include_in_recipe]))?$include_in_recipe_values[$include_in_recipe]:1;							 
										


	// 									/** Setting data array  */ 
    
	// 									$check_entires = $this->ProcessParameters->find('all')->select(['id'])->where(['parameter_name' => $parameter_name, 'status !=' => 2, 'process_type_id' => $process_type_id])->first();

                                       
    //                                     if(empty($check_entires)){

	// 										$Data_to_insert[] = [
	// 											'process_type_id' => $process_type_id,
	// 											'measurement_type_id' => $measurement_type_id,
	// 											'parameter_name' => $parameter_name,
	// 											'include_in_recipe'=> $include_in_recipe_id,
	// 											'description'=> $description,
	// 											'keywords'=> $keywords,
	// 											'status'=> 0,
	// 											'created_by'=> $current_user_id 
	// 										];	
											 										
	// 									}else{
	// 										$Data_to_update[] = [
	// 											'id' => $check_entires->id,
	// 											'process_type_id' => $process_type_id,
	// 											'measurement_type_id' => $measurement_type_id,
	// 											'parameter_name' => $parameter_name,
	// 											'include_in_recipe'=> $include_in_recipe_id,
	// 											'description'=> $description,
	// 											'status'=> 0,
	// 											'keywords'=> $keywords,
	// 											'modified_by'=> $current_user_id
	// 										];
											 
	// 									}

	// 									/** //Setting data array  */


    //                                 }
                                     
                                   
	// 								if($error==0){
										 
	// 									$connection->begin();			
										
	// 									/** Adding Import Log  */
	// 									$logData = [
	// 										'sheet_name'=>$filename,
	// 										'file_name'=>$file_data['filename'],
	// 										'import_module'=>$import_folder,
	// 										'created_by'=>$current_user_id,
	// 										'created_at'=>date('Y-m-d H:i:s'),
	// 									];
	// 									$this->loadModel('ImportLogs');
	// 									$log_entity =  $this->ImportLogs->newEntity();
    //                                     $log_patched = $this->ImportLogs->patchEntity($log_entity, $logData);                                         										 
    //                                     $log_result = $this->ImportLogs->save($log_patched);                                       
	// 									/** //Adding Import Log  */

	// 									if($log_result){
											  
	// 										$import_log_id = $log_result->id;
	// 										$Data_to_insert = array_map(function($arr) use ($import_log_id){return $arr + ['import_log_id' => $import_log_id];}, $Data_to_insert);
	// 										$Data_to_update = array_map(function($arr) use ($import_log_id){return $arr + ['import_log_id' => $import_log_id];}, $Data_to_update);
											 
    //                                         /** Soft Delete currently active records */
    //                                         $stmt = $connection->execute(
    //                                             'UPDATE process_parameters SET
    //                                             prev_status= status,
    //                                             modified_by = ' . $current_user_id . ',
    //                                             deleted_by_import_id = ' . $import_log_id . ',
    //                                             modified = "' . date('Y-m-d H:i:s') . '",
    //                                             status = 2
    //                                             where status != 2'
    //                                         );

    //                                         /** //Soft Delete currently active records */


	// 										/** Adding new records */
	// 										if(!empty($Data_to_insert)){
	// 											$entity =  $this->ProcessParameters->newEntities($Data_to_insert);												  
    //                                             $result = $this->ProcessParameters->saveMany($entity);                                                
	// 										}
	// 										/** //Adding new records */

                                            
	// 										foreach($Data_to_update as $kk=>$vv){
    //                                             /** Check and insert if first entry not exist in history */ 
    //                                             $this->History->check_previous_history('ProcessParameters','id',$vv['id'],'ProcessParameterHistory','process_parameter_id',$vv['id']);
    //                                             /** Check and insert if first entry not exist in history */
                                                
                                                
	// 											/** Saving single product */
	// 											$entity =  $this->ProcessParameters->find('all')->where(['id'=>$vv['id']])->first();
                                                
    //                                             $patched = $this->ProcessParameters->patchEntity($entity, $vv); 
    //                                             $result = $this->ProcessParameters->save($patched);                                                                                                 
	// 											/** //Saving single product */
    //                                         }
                                            
    //                                         //exit;
											 
											 
	// 										/** Moving file to folder */
	// 										$path = WWW_ROOT.'import-log-files/'.$import_folder.'/';
	// 										$dir = new Folder($path, true, 0777);
	// 										$uploadPath = $dir->path;
	// 										$uploadFile = $uploadPath.$file_data['filename'];
	// 										rename($file_data['filepath'],$uploadFile);
    //                                         /** //Moving file to folder */
                                            
	// 										$connection->commit();
	// 										$success = 1;
	// 										$msg =  'Data Imported Successfully';
	// 										$this->Flash->success(__($msg));
											 
	// 									}else{
	// 										$msg =  'Unable to insert data! please contact administrator';
	// 										$this->Flash->error(__($msg));
	// 									}
										 						
										 
	// 								}else{
	// 									$msg =  'Error!!! Kindly re-verify the sheet data. There is error in '.$error.' row(s) of the imported sheet';
	// 									$this->Flash->error(__($msg));
	// 								}
									  
	// 							}
	// 						}else{
	// 							throw new Exception("Uploaded file is empty"); 
	// 						}
							 

	// 					}else{
	// 					  throw new Exception("Uploaded file is empty");	
	// 					}
						 
	// 				}
	// 			}else{
	// 				throw new Exception("Please upload a file to proceed"); 
	// 			} 
				
	// 		}catch(\Exception $e){
	// 			$connection->rollback();
	// 			$message = $e->getMessage();
	// 			$this->Flash->error(__($message));
	// 		}catch (\PDOException $e) {
	// 			$connection->rollback();
	// 			$message = $e->getMessage();
	// 			$this->Flash->error(__($message));
	// 		}
			  
	// 	}
    //     $this->loadModel('ImportLogs');
    //     $history = $this->ImportLogs->find('all')->where(['import_module'=>$import_folder])->order(['created_at'=>'desc'])->hydrate(false)->toArray();
	// 	$this->set(compact('sheetData','head_data','error','success','history'));

    // }
    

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
		$import_folder = 'process_parameters';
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
                die;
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
								 
								if($headCount!=8){
									throw new Exception("Invalid file template");
								}else{
									$this->loadModel('Sites');
									$this->loadModel('ProcessType');
									$this->loadModel('MeasurementType');
									$all_sites = $this->Sites->find('all')->select(['id','site_name'=>'lower(site_name)'])->where(['status'=>0])->hydrate(false)->toArray(); 

                                    
                                    $all_process_type = $this->ProcessType->find('all')->select(['id','process_type'=>'process_type','site_id'])->where(['status'=>0])->hydrate(false)->toArray(); 

                                   
                                    $all_measurement_type = $this->MeasurementType->find('all')->select(['id','measurement_type_name'=>'lower(measurement_type_name)'])->where(['status'=>0])->hydrate(false)->toArray();

                                     
									  
									$include_in_recipe_values = ['yes'=>1,'no'=>0,'y'=>1,'n'=>0]; 
									
									
									foreach($sheetData as $k=>$v){
										 
										if( 
											empty(trim($v[0])) && 
											empty(trim($v[1])) && 
											empty(trim($v[2])) && 
											empty(trim($v[3])) && 
											empty(trim($v[4])) && 
											empty(trim($v[5])) && 
											empty(trim($v[6])) && 
											empty(trim($v[7]))  
										){
											unset($sheetData[$k]);
											continue;//skip the row if all columns are empty
										}

										$err = '';
										$id = (isset($v[0]) && trim($v[0])!='')?trim($v[0]):null;
										$process_area = (isset($v[1]) && trim($v[1])!='')?trim($v[1]):null;
										$parameter_name = (isset($v[2]) && trim($v[2])!='')?trim($v[2]):null;
										$keywords = (isset($v[3]) && trim($v[3])!='')?trim($v[3]):'';
										$site_name = (isset($v[4]) && trim($v[4])!='')?trim($v[4]):null;
										$measurement_types = (isset($v[5]) && trim($v[5])!='')?trim($v[5]):null;
										$description = (isset($v[6]) && trim($v[6])!='')?trim($v[6]):'';										 
										$include_in_recipe = (isset($v[7]) && trim($v[7])!='')?strtolower(trim($v[7])):'no';
                                         
																				 
										/** Validating Data */										
										$err .= (is_null($site_name))?'Site name is required, ':'';
										$err .= (is_null($process_area))?'Process area is required, ':'';
										$err .= (is_null($parameter_name))?'Parameter name is required, ':'';
										$err .= (!array_key_exists($include_in_recipe,$include_in_recipe_values))?'Invalid include in recipe value (Only yes,no,y,n allowed), ':'';
                                        
                                        $err .= $this->str_len('Parameter name',$parameter_name,255);
                                        $err .= $this->str_len('Keywords',$keywords,255);
                                         


										if(!is_null($id)){
											$checkDuplicate = $this->searchArray($sheetData,[0=>$id]);
                                            $err .= (count($checkDuplicate)>1)?'Duplicate ID in sheet, ':''; 
                                            
                                            $checkDuplicate = $this->searchArray($sheetData,[0=>$id,1=>$process_area,2=>$parameter_name,4=>$site_name]);
										    $err .= (count($checkDuplicate)>1)?'Duplicate parameter name in sheet, ':'';

										}else{
                                            $checkDuplicate = $this->searchArray($sheetData,[1=>$process_area,2=>$parameter_name,4=>$site_name]);
                                            $err .= (count($checkDuplicate)>1)?'Duplicate parameter name in sheet, ':''; 

                                        }										  
                                        
                                         
                                        $checkSiteId = $this->searchArray($all_sites,['site_name'=>$site_name]);
                                        $site_id = (!empty($checkSiteId))?$checkSiteId[0]['id']:0;                  
                                        $err .= (count($checkSiteId)==0)?'Invalid site name, ':'';	

                                        $checkProcessType = $this->searchArray($all_process_type,['process_type'=>$process_area,'site_id'=>$site_id]);
                                        $process_type_id = (!empty($checkProcessType))?$checkProcessType[0]['id']:0;
                                        $err .= (count($checkProcessType)==0)?'Invalid process type, ':'';   
                               


                                        $measurement_type_id = null;
                                        if(!is_null($measurement_types)){
                                            $check_measurement_type = $this->searchArray($all_measurement_type,['measurement_type_name'=>$measurement_types]);
                                            $measurement_type_id = (!empty($check_measurement_type))?$check_measurement_type[0]['id']:0;
                                            $err .= (count($check_measurement_type)==0)?'Invalid measurement type, ':'';
                                        }
                                        
                                         
                                        if(!is_null($id)){
                                            $check_by_id = $this->ProcessParameters->find('all')->select(['id'])->where(['status in'=>[0,1],'id'=>$id])->hydrate(false)->toArray();  
                                            $err .= (empty($check_by_id))?'Invalid ID, ':'';                                            
                                        }
                                         
                                        
                                        

										if(trim($err)!=''){ $error++; $err = rtrim($err,', ');}
										$sheetData[$k]['errors'] = $err;
										/** //Validating Data */

										$include_in_recipe_id = (isset($include_in_recipe_values[$include_in_recipe]))?$include_in_recipe_values[$include_in_recipe]:1;							 
										


										/** Setting data array  */ 
										if(is_null($id)){
											$Data_to_insert[] = [
												'process_type_id' => $process_type_id,
												'measurement_type_id' => $measurement_type_id,
												'parameter_name' => $parameter_name,
												'include_in_recipe'=> $include_in_recipe_id,
												'description'=> $description,
												'keywords'=> $keywords,
												'organization'=> $site_id,												 
												'status'=> 0,
												'created_by'=> $current_user_id 
											];	
											 										
										}else{
											$Data_to_update[] = [
												'id' => $id,
												'process_type_id' => $process_type_id,
												'measurement_type_id' => $measurement_type_id,
												'parameter_name' => $parameter_name,
												'include_in_recipe'=> $include_in_recipe_id,
												'description'=> $description,
												'keywords'=> $keywords,
												'organization'=> $site_id, 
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
												$entity =  $this->ProcessParameters->newEntities($Data_to_insert);												  
                                                $result = $this->ProcessParameters->saveMany($entity);                                                
											}
											/** //Adding new records */

											foreach($Data_to_update as $kk=>$vv){
                                                /** Check and insert if first entry not exist in history */ 
                                                $this->History->check_previous_history('ProcessParameters','id',$vv['id'],'ProcessParameterHistory','process_parameter_id',$vv['id']);
                                                /** Check and insert if first entry not exist in history */


												/** Saving single product */
												$entity =  $this->ProcessParameters->find('all')->where(['id'=>$vv['id']])->first();
                                                $patched = $this->ProcessParameters->patchEntity($entity, $vv); 
                                                $result = $this->ProcessParameters->save($patched);                                                                                                 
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
        $current_user_id = $this->Auth->user('id'); 
        $this->loadModel('ProcessParameterHistory');
        $history_data = $this->ProcessParameterHistory->find('all')
                        ->select([
                            'ProcessParameterHistory.process_parameter_id',
                            'ProcessParameterHistory.process_type_id',
                            'ProcessParameterHistory.measurement_type_id',
                            'ProcessParameterHistory.parameter_name',
                            'ProcessParameterHistory.keywords',
                            'ProcessParameterHistory.id',
                            'ProcessParameterHistory.organization',
                            'new_records'=>"(select count(id) from process_parameter_history where process_parameter_id = ProcessParameterHistory.process_parameter_id and id > ProcessParameterHistory.id)"
                            ])                         
                        ->contain([
                            'ProcessType1'=>function($q){
                                return $q->select(['id','process_type']);
                            },
                            'Sites'=>function($q){
                                return $q->select(['id','site_name']);
                            },
                            'MeasurementType'=>function($q){
                                return $q->select(['id','measurement_type_name']);
                            }

                            ])->where(['ProcessParameterHistory.import_log_id'=>$ImportLogId]);//->hydrate(false)->toArray();
                        
        if ($this->request->is('post')) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
                die;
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
                         
        $this->set(compact('history_data')); 
    }

    function rollBackSingleRecordNew($h_id, $recordUpdated, $ImportLogId, $type){
        if($this->view_only == 2){ //For Ajax
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url)); 
        }
    $current_user_id = $this->Auth->user('id');
    $this->loadModel('ProcessParameterHistory');
    $current_record = $this->ProcessParameterHistory->find('all')->where(['id' => $h_id])->first();
    if ($type !== 'new_insert') {
        $data = [
            'process_type_id' => $current_record->process_type_id,
            'measurement_type_id' => $current_record->measurement_type_id,
            'parameter_name' => $current_record->parameter_name,
            'include_in_recipe' => $current_record->include_in_recipe,
            'finite_options' => $current_record->finite_options,
            'description' => $current_record->description,
            'keywords' => $current_record->keywords,
            'organization' => $current_record->organization,
            'status' => $current_record->prev_status,
            'modified_by' => $current_user_id,
            'modified' => date('Y-m-d H:i:s'),
            'import_log_id' => null,
        ];
    } else {
        $data = [
            'status'=>2,
            'modified_by'=>$current_user_id,
            'modified'=>date('Y-m-d H:i:s'),
            'import_log_id'=> null
        ];
    }

    

    $mainDBrecord = $this->ProcessParameters->find('all')->where(['id' => $current_record->process_parameter_id])->first();
    if ($mainDBrecord) {
        $patched = $this->ProcessParameters->patchEntity($mainDBrecord, $data);
        $result = $this->ProcessParameters->save($patched);
        if ($result) {

            $recordUpdated++;
        }
    }
    return $recordUpdated;

}


    function rollBackSheet($ImportLogId){

        if($this->view_only == 2){ //For Ajax
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url)); 
        }
        $current_user_id = $this->Auth->user('id');
        $this->loadModel('ProcessParameterHistory');
        $this->loadModel('ImportLogs');

        $current_user_id = $this->Auth->user('id');

        $result = $this->ImportLogs->find()->update()->set([
            'is_rolled_back' => 1,
            'rolled_back_by' => $current_user_id,
            'rolled_back_at' => date('Y-m-d H:i:s'),
        ])->where([
            'id' => $ImportLogId,
        ])->execute();

        $result1 = $this->ImportLogs->find()->update()->set([
            'is_rolled_back' => 2,
            'rolled_back_by' => $current_user_id,
            'rolled_back_at' => date('Y-m-d H:i:s'),
            'comments' => 'rollbacked because the previous imports were rollbacked first',
        ])->where(['is_rolled_back IS NULL', 'import_module' => 'process_type',
            'id >' => $ImportLogId,
        ])->execute();

        $connection = ConnectionManager::get('default');
        /** delete import data done after this import*/
        $order_data = $this->ProcessParameters->find('all')
            ->where(['import_log_id >' => $ImportLogId, 'status' => 0])->hydrate(false)->toArray();

        if (!empty($order_data)) {
            $ss = 'UPDATE process_type_history SET
                            modified_by = ' . $current_user_id . ',
                            comments = "deleted because previous import was rollbacked first",
                            import_log_id = NULL,
                            deleted_by_import_id = NULL,
                            modified = "' . date('Y-m-d H:i:s') . '",
                            status = 2
                            where import_log_id > ' . $ImportLogId . '
                            AND status = 0';
            $stmt = $connection->execute($ss);
        }
        /** // delete import data done after this import */
        $newArray = array();
        $history_data = $this->ProcessParameterHistory->find('all')
            ->where(['import_log_id' => $ImportLogId, 'status' => 0])->hydrate(false)->toArray();

        $history_data_deleted = $this->ProcessParameterHistory->find('all')
            ->select(['id'])
            ->where(['deleted_by_import_id' => $ImportLogId, 'status' => 2])->hydrate(false)->toArray();
        $aa = array_merge($history_data, $history_data_deleted);
        // echo '<pre>';
        // print_r($aa); die;
       
        if (!empty($aa)) {

            try {
                $recordUpdated = 0;
                foreach ($aa as $k => $v) {
                    $h_id = $v['id'];
                    $type = (isset($v['process_parameter_id'])) ? 'new_insert' : 'existing';
                    if (isset($v['process_parameter_id']) && in_array($v['process_parameter_id'], $newArray)) {
                        continue;
                    }
                    $recordUpdated = $this->rollBackSingleRecordNew($h_id, $recordUpdated, $ImportLogId, $type);
                    if (isset($v['process_parameter_id'])) {
                        array_push($newArray, $v['process_parameter_id']);
                    }

                }

                if (count($aa) == $recordUpdated) {
                    $connection->commit();
                    $this->Flash->success(__('Success!!! Selected data has been rolled back to previous version'));
                } else {
                    $this->Flash->error("Unable to rollback data");
                }

            } catch (\Exception $e) {
                $connection->rollback();
                $message = $e->getMessage();
                $this->Flash->error(__($message));
            } catch (\PDOException $e) {
                $connection->rollback();
                $message = $e->getMessage();
                $this->Flash->error(__($message));
            }
        } else {
            $this->Flash->error(__('No record found for imported sheet'));
        }
    
        return $this->redirect(['action' => 'importHistory']);                 
         
    }



    function rollBackSingleRecord($h_id,$recordUpdated){
        $this->loadModel('ProcessParameterHistory');
        if($this->view_only == 2){ //For Ajax
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url)); 
        }
        $current_record = $this->ProcessParameterHistory->find('all')->where(['id'=>$h_id])->first(); 
        $last_record = $this->ProcessParameterHistory->find('all')->where(['id <'=>$h_id,'process_parameter_id'=>$current_record->process_parameter_id])->order(['id'=>'desc'])->first(); 
        if($last_record){
            $data = [                                
                'process_type_id'=> $last_record->process_type_id,
                'measurement_type_id'=> $last_record->measurement_type_id,
                'parameter_name'=> $last_record->parameter_name,
                'include_in_recipe'=> $last_record->include_in_recipe,
                'finite_options'=> $last_record->finite_options,
                'description'=> $last_record->description,
                'keywords'=> $last_record->keywords,
                'organization'=> $last_record->organization,
                'status'=> $last_record->status,                                 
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
        
        $mainDBrecord = $this->ProcessParameters->find('all')->where(['id'=>$current_record->process_parameter_id])->first();
            
        if($mainDBrecord){
            $patched = $this->ProcessParameters->patchEntity($mainDBrecord, $data);                             
            $result = $this->ProcessParameters->save($patched);
            if($result){                                 
                $recordUpdated++;
            }
        }
        return $recordUpdated;
    }

    function sampleFile(){
        $header_data = [
            'ID (Required)',
            'Process Area (Required)',
            'Parameter Name (Required)',
            'Keywords (Optional)',
            'Site Name (Required)',
            'Measurement Types (Optional)',
            'Description (Optional)',
            'Include In Recipe Name (Yes,No)'
        ];
        $this->export_sheet($header_data,'process_parameters_template');
        exit;
    }
    /** //import Process */

}
