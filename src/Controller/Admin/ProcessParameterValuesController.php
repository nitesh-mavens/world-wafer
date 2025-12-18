<?php

namespace App\Controller\Admin;
use Cake\Event\Event;
use Cake\Core\Configure;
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
 * ProcessParameterValues Controller
 *
 * @property \App\Model\Table\ProcessParameterValuesTable $ProcessParameterValues
 *
 * @method \App\Model\Entity\ProcessParameterValue[] paginate($object = null, array $settings = [])
 */ 
class ProcessParameterValuesController extends AppController {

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
            $this->authCheckManual('process_values_manage_access');
        } 
        /* move to common traits
        $user = $this->request->session()->read('Auth.User');
        if (!in_array($user['user_role_id'], Configure::read('process_values_manage_access'))) {
            //$this->redirect(['controller'=>'dashboard','action' => 'index']);
            $this->redirect(['controller'=>'NewsAnnouncements','action' => 'index']); 
        }*/
    }

    
    public function index() {
        $this->loadModel('ProcessType');
        $users = $this->Auth->user();
        $getstatus = array('0' => 'Active' , '1' => 'Inactive');
        $user = $this->request->session()->read('Auth.User');
        $this->loadModel('Sites');
        $sites = $this->Sites->find('list', ['keyField' => 'id', 'valueField' => function($row) { return $row['site_name'];}])->where(['status' => 0])->order(['Sites.site_name' => 'asc'])->hydrate(false)->toArray();

      //  pr($processParameters->hydrate(false)->toArray()); die;
        
        $queryArray = $this->request->query();
        $session = $this->request->session();
        if(!empty($queryArray)){            
            $session->write('search_history.pro_par_val_listing', $queryArray);
        }else{
            $session->delete('search_history.pro_par_val_listing');
        }        
        $processTypes = array();
        foreach ($ptypes as $key => $value) {
            $processTypes[$value['id']] = $value['process_type'];
        }

        if ($this->request->query('processtype')) {
            $searchprocesstype = $this->request->query('processtype');
            $condition['ProcessParameters.process_type_id'] = $searchprocesstype;
            $sortedparameters = $this->ProcessParameterValues->ProcessParameters->find('list', ['keyField' => 'id', 'valueField' => function($row) { return $row['parameter_name'].' - '.$row['process_type']['process_type'];}])->contain(['ProcessType'])->where(['ProcessParameters.process_type_id' => $searchprocesstype,'ProcessParameters.status !=' => 2])->order(['ProcessParameters.parameter_name' => 'asc']);
        }
        if($this->request->query('processparameter')){
            $searchprocessparameter= $this->request->query('processparameter');
            $condition['ProcessParameterValues.process_parameter_id']  =  $searchprocessparameter;
            
        }
        
        if($this->request->query('status') || ($this->request->query('status') == '0')){
            $searchstatus = $this->request->query('status');
            $condition['ProcessParameterValues.status']  =  $searchstatus;
        }
        if($this->request->query('site_id')){
            $searchordersiteid = $this->request->query('site_id');
            // $searchordersiteids  = implode(',', $searchordersiteid);
            
            //$bu_id =  $this->BusinessUnits->find('list',['valueField'=>'id'])->where(['BusinessUnits.site_id IN' => $searchordersiteids])->select('id')->hydrate(false)->toArray();
            //if(!empty($bu_id)){
            $condition['ProcessType.site_id IN']  = $searchordersiteid;
            //}
            $ptypes = $this->ProcessType->find('all')->where(['ProcessType.status !=' => 2,'ProcessType.site_id IN'=>$searchordersiteid])->order(['ProcessType.process_type' => 'asc']);
            $processTypes = array();
            foreach ($ptypes as $key => $value) {
                $processTypes[$value['id']] = $value['process_type'];
            }
            
        } else{            
            if(!isset($_GET['site_id'])){ 
                $searchordersiteid  = $this->logged_in_user_site_id();
                if($searchordersiteid > 0){   
                    $condition['ProcessType.site_id IN']  = $searchordersiteid;
                }                
            }
        }
        if (in_array($user['user_role_id'], Configure::read('super_admin_access'))) {
            //$condition = ['ProcessParameterValues.status NOT IN' => [2,4]];
            $processParameters = $this->ProcessParameterValues->ProcessParameters->find('list', ['keyField' => 'id', 'valueField' => function ($row) {return $row['parameter_name'] . ' - ' . $row['process_type']['process_type'];}])->contain(['ProcessType'])->where(['ProcessParameters.status !=' => 2, 'site_id IN' => $searchordersiteid])->order(['ProcessParameters.parameter_name' => 'asc']);
            $ptypes = $this->ProcessType->find('all')->where(['ProcessType.status !=' => 2])->order(['ProcessType.process_type' => 'asc']);

        } else {
            /* $condition = ['ProcessParameterValues.status !=' => 2,'ProcessParameterValues.organization' => $users['business_unit']]; */
            //$condition = ['ProcessParameterValues.status NOT IN' => [2,4]];
            $processParameters = $this->ProcessParameterValues->ProcessParameters->find('list', ['keyField' => 'id', 'valueField' => function ($row) {return $row['parameter_name'] . ' - ' . $row['process_type']['process_type'];}])->contain(['ProcessType'])->where(['ProcessParameters.organization' => $user['business_unit'], 'ProcessParameters.status !=' => 2, 'site_id IN' => $searchordersiteid])->order(['ProcessParameters.parameter_name' => 'asc']);
            $ptypes = $this->ProcessType->find('all')->where(['ProcessType.status !=' => 2, 'ProcessType.organization' => $user['business_unit']])->order(['ProcessType.process_type' => 'asc']);

        }

        //pr($condition);
        //die();
        $this->paginate = [
            'contain' => ['ProcessParameters.ProcessType.Sites','Users','BusinessUnits'],     
            'maxLimit' => Configure::read('listing_rows'),
            'limit' => Configure::read('listing_rows'),
            'conditions' => $condition,
            'order' => ["IF( parameter_value REGEXP '^-?[0-9,.]+$' = 0,
9999999999 ,
CAST(parameter_value AS DECIMAL)
)",'parameter_value']
        ];
        $processParameterValues = $this->paginate($this->ProcessParameterValues);
        //pr($processParameterValues);
        //die();
        $this->loadModel('ProcessParameterValueHistory');
        $history_data = $this->ProcessParameterValueHistory->find('list',['keyField' => 'id','valueField'=>'process_parameter_value_id'])->select('process_parameter_value_id')->hydrate(false)->toArray();
        
        $process_parameter_value_history = array();
        if(!empty($history_data)){
            $valsCount = array_count_values($history_data);
            $process_parameter_value_history = array_unique($history_data);
        }
        $this->set(compact('user','processParameterValues' ,'valsCount','process_parameter_value_history','processParameters','getstatus' ,'searchprocessparameter' ,'searchstatus','sites','searchordersiteid','processTypes','searchprocesstype','sortedparameters'));
        $this->set('_serialize', ['processParameterValues']);
    }
    
    public function valueExport(){
        $this -> autoRender = false;  
        $requestData = $this->request->getData();
        $condition['ProcessParameterValues.status !='] = 2;
        //$condition['ProcessParameters.status'] = 0;
        //echo $requestData['length'];
        $totalFiltered = $this->ProcessParameterValues->find()->contain(['ProcessParameters' => function($q){ return $q->contain(['ProcessType'])->where(['ProcessParameters.status' => 0]);},'Users','BusinessUnits'])->where($condition)->order(['ProcessParameterValues.id'=> 'ASC'])->hydrate(false)->toArray();
        $totalFiltered = count($totalFiltered);
        $datas = $this->ProcessParameterValues->find()->contain(['ProcessParameters' => function($q){ return $q->contain(['ProcessType'])->where(['ProcessParameters.status' => 0]);},'Users','BusinessUnits'])->where($condition)->order(['ProcessParameterValues.id'=> 'ASC'])->offset($requestData['start'])->limit($requestData['length'])->hydrate(false)->toArray();
        $totalData = count($datas);
        $columns = array();
        
        foreach($datas as $row){
            $nestedData=array();
            $nestedData[] = $row["id"];
            $nestedData[] = $row['process_parameter']['process_type']['process_type'];
            $nestedData[] = $row['process_parameter']['parameter_name'];
            $nestedData[] = $row['parameter_value'];
            $nestedData[] = $row['measurement_unit'];
            $nestedData[] = $row['description'];
            $nestedData[] = ($row['status'] == 0) ? "Active" :  "Inactive" ;

            $columns[] = $nestedData;
        }
        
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
    
    
    public function processParameterValueExportNew(){
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);

        $user = $this->Auth->user();
        $user_role_id = $user['user_role_id'];
        $access = Configure::read('export_menu_access');
        
        if (in_array($user_role_id, $access)) {
            $condition['ProcessParameterValues.status NOT IN'] = [2,4];
            //$condition['ProcessParameterValues.status !='] = 2;
            //$condition['ProcessParameters.status'] = 0;
            $processParameterValues = $this->ProcessParameterValues->find()->contain(['ProcessParameters' => function($q){ return $q->contain(['ProcessType'])->where(['ProcessParameters.status' => 0]);},'Users','BusinessUnits','ProcessParameters.ProcessType.Sites'])->where($condition)->order(['ProcessParameterValues.id'=> 'ASC'])->hydrate(false)->toArray();
//          $processParameterValues = $this->ProcessParameterValues->find()->contain(['ProcessParametersLeft' => function($q){ return $q->contain(['ProcessTypeLeft'])->where(['ProcessParametersLeft.status' => 0]);},'Users','BusinessUnits'])->where($condition)->order(['ProcessParameterValues.id'=> 'ASC'])->hydrate(false)->toArray();
//          pr($processParameterValues);
//          die();
            /* To export Excel */
            $excel2 = new Spreadsheet();

            $excel2->getActiveSheet()->getStyle("A1:I1")->getFont()->setBold(true);

            foreach(range('A','E') as $columnID) {
                $excel2->getActiveSheet()->getColumnDimension($columnID)
                    ->setAutoSize(true);
            }

            $worksheet = $excel2->setActiveSheetIndex(0);

            $header = ['Parameter Name','Parameter Value','Site Name','Process Area','Description'];

            $l = sizeof($header);
            $k = 0;
            for ($i = 1; $i <= $l; $i++) {
                $worksheet->setCellValueByColumnAndRow($i, 1, $header[$k]);
                $k++;
            }


            $i = 0;
            $j = 0;

            foreach ($processParameterValues as $k => $v) { 
                
               // $worksheet->setCellValueByColumnAndRow($j + 0, ($i + 2), $v['process_parameter']['id']);
                $worksheet->setCellValueByColumnAndRow($j + 1, ($i + 2), $v['process_parameter']['parameter_name']);
                $worksheet->setCellValueByColumnAndRow($j + 2, ($i + 2), $v['parameter_value']);
                $worksheet->setCellValueByColumnAndRow($j + 3, ($i + 2), $v['process_parameter']['process_type']['site']['site_name']);
                $worksheet->setCellValueByColumnAndRow($j + 4, ($i + 2), $v['process_parameter']['process_type']['process_type']);
                $worksheet->setCellValueByColumnAndRow($j + 5, ($i + 2), $v['description']);
                $i++;
            }

            $objWriter = IOFactory::createWriter($excel2, 'Xlsx');

            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment;filename="ProcessParameterValueExcel.xlsx"');
            header('Cache-Control: max-age=0');

            $objWriter->save('php://output');

            exit;
        }else{
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(['action' => 'index']);
        }
       // $this->set(compact('processParameterValues'));
        
    }
    public function processParameterValueExport(){
        $user = $this->Auth->user();
        $user_role_id = $user['user_role_id'];
        $access = Configure::read('export_menu_access');
        
        if (in_array($user_role_id, $access)) {
            $condition['ProcessParameterValues.status IN'] = [0,3];
            //$condition['ProcessParameters.status'] = 0;
            $processParameterValues = $this->ProcessParameterValues->find()->contain(['ProcessParameters' => function($q){ return $q->contain(['ProcessType'])->where(['ProcessParameters.status' => 0]);},'Users','BusinessUnits','ProcessParameters.ProcessType.Sites'])->where($condition)->order(['ProcessParameterValues.id'=> 'ASC'])->hydrate(false)->toArray();
//          $processParameterValues = $this->ProcessParameterValues->find()->contain(['ProcessParametersLeft' => function($q){ return $q->contain(['ProcessTypeLeft'])->where(['ProcessParametersLeft.status' => 0]);},'Users','BusinessUnits'])->where($condition)->order(['ProcessParameterValues.id'=> 'ASC'])->hydrate(false)->toArray();
//          pr($processParameterValues);
//          die();
        }else{
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(['action' => 'index']);
        }
        $this->set(compact('processParameterValues'));
        
    }
    
    
    /**
     * View method
     *
     * @param string|null $id Process Parameter Value id.
     * @return \Cake\Http\Response|void
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null) {
        $processParameterValue = $this->ProcessParameterValues->get($id, [
            'contain' => ['ProcessParameters']
        ]);

        $this->set('processParameterValue', $processParameterValue);
        $this->set('_serialize', ['processParameterValue']);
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
            $measurement['value'][1] = (int)$value * (int)10;
            $measurement['unit'][1] = $a;
            $measurement['value'][2] = (int)$value / 1000;
            $measurement['unit'][2] = $um;
        }
        if($unit == 'Å')
        {
            $measurement['value'][0] = $value;
            $measurement['unit'][0] = $a;
            $measurement['value'][1] = (int)$value / (int)10;
            $measurement['unit'][1] = $nm;
            $measurement['value'][2] = (int)$value / (int)10000;
            $measurement['unit'][2] = $um;
        }
        if($unit == 'µm')
        {
            $measurement['value'][0] = $value;
            $measurement['unit'][0] = $um;
            $measurement['value'][1] = (int)$value * (int)10000;
            $measurement['unit'][1] = $a;
            $measurement['value'][2] = (int)$value * (int)1000;
            $measurement['unit'][2] = $nm;
        }
        return $measurement;
    }
    
    public function processParamsSave($value = null, $unit = null,$common_unit = 0)
    {
        $user = $this->request->session()->read('Auth.User');
        $userid = $this->Auth->user('id');
        $processParameterValue = $this->ProcessParameterValues->newEntity();
        $processParameterValue = $this->ProcessParameterValues->patchEntity($processParameterValue, $this->request->getData());
        $processParameterValue->created_by = $userid;
        $processParameterValue->parameter_value = $value;
        $processParameterValue->measurement_unit = $unit;
        $processParameterValue->common_measurement = $common_unit; 
        $processParameterValue->organization = $user['business_unit'];
       /* if($user['user_role_id'] != 5)
        {
             $processParameterValue->organization = $user['business_unit'];
        }
        else
        {
            $processParameterValue->organization = $this->request->data['organization']; 
        }*/
        $param_vals_save = $this->ProcessParameterValues->save($processParameterValue);
        return $param_vals_save;
    }
    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add() {
        $user = $this->request->session()->read('Auth.User');
        $userid = $this->Auth->user('id');
        $returndata = '';
        $this->loadModel('Sites');
        $sites = $this->Sites->find('list', ['keyField' => 'id', 'valueField' => function($row) { return $row['site_name'];}])->where(['status' => 0])->hydrate(false)->toArray();
        if ($this->request->is('post')) {
        /*********** Saved Multiple Params ************/
            //pr($this->request->data()); die;
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
            }
            if(!empty($this->request->data('measurement_unit')) && in_array($this->request->data('measurement_unit'),array('Å','nm','µm')))
            {
                    $data = $this->calculateMeasurements($this->request->data('parameter_value'),$this->request->data('measurement_unit'));
                    $lastids = $existcount = 0;
                    for($measures = 0; $measures < 3; $measures++)
                    {
                        if($data['unit'][$measures] == "nm"){
                            $ppval = $this->ProcessParameterValues->find()->where(['process_parameter_id' => trim($this->request->data('process_parameter_id')),'parameter_value' => trim($data['value'][$measures]), 'measurement_unit' => trim($data['unit'][$measures]), 'status' => 0])->first();
                            if(empty($ppval)){
                                $returndata = $this->processParamsSave($data['value'][$measures],$data['unit'][$measures],$lastids);
                                if(($returndata->id) && ($measures == 0))
                                {
                                    $lastids = $returndata->id;
                                }
                            }
                            else
                            {
                                $existcount++;
                            }
                        }                        
                    }
                    if($lastids != 0){
                    $this->ProcessParameterValues->updateAll(array("common_measurement"=>$lastids),array("id"=>$lastids));
                    }
                    if($existcount == 3)
                    {
                          $this->Flash->error(__('The process parameter value already exist.'));
                    }
                    else
                    {
                          $this->Flash->success(__('The process parameter value has been saved.'));
                    }
                    return $this->redirect(['action' => 'index']);
            }
            else 
            {
                $mu = (!empty($this->request->data('measurement_unit'))) ? $this->request->data('measurement_unit') : "";
                if($mu != "")
                {
                   $ppval = $this->ProcessParameterValues->find()->where(['process_parameter_id' => trim($this->request->data('process_parameter_id')),'parameter_value' => trim($this->request->data['parameter_value']), 'measurement_unit' => trim($this->request->data('measurement_unit')), 'status' => 0])->first();
                }
                else
                {
                   $ppval = $this->ProcessParameterValues->find()->where(['process_parameter_id' => trim($this->request->data('process_parameter_id')),'parameter_value' => trim($this->request->data['parameter_value']), 'status' => 0])->first();
                }
                if(!empty($ppval)){
                    $this->Flash->error(__('The process parameter value already exist.'));
                }
                else
                {
                    $this->processParamsSave($this->request->data('parameter_value'),$mu);
                    $this->Flash->success(__('The process parameter value has been saved.'));
                }
                return $this->redirect(['action' => 'index']);
            }
            
          //$this->Flash->error(__('The process parameter value could not be saved. Please, try again.'));
        }
        if (in_array($user['user_role_id'], Configure::read('organization_drop_access')))
        {
            $bu_abbr = $this->BusinessUnits->find('list',['keyField' => 'id','valueField'=>'name'])->where(['BusinessUnits.status'=>0]);          
            $bu_abbr = $bu_abbr->toArray(); 
        }
        $processParameters = $this->ProcessParameterValues->ProcessParameters->find('list',['keyField' => 'id','valueField'=>function($row) {
                            return $row['parameter_name'];
                        }])->contain(['ProcessType'])->where(['ProcessParameters.status' => 0,'ProcessParameters.organization' => $user['business_unit']])->order(['ProcessParameters.parameter_name' => 'asc']);
        
        $ptype = $this->getProcessType();
        $this->set(compact('ptype','processParameterValue', 'processParameters','user','bu_abbr','sites'));
        $this->set('_serialize', ['processParameterValue']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Process Parameter Value id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null) {
        $user = $this->request->session()->read('Auth.User');
        $processParameterValue = $this->ProcessParameterValues->get($id, [
            'contain' => ['ProcessParameters.ProcessType']
        ]);
        $processParameterValueSite =  $processParameterValue['process_parameter']['process_type']['site_id'];
        //$refer_url = $this->referer('/', true);  
        
        $refer_url = [];
        $search_history = $this->request->session()->read('search_history');
        if(!empty($search_history)){
            if(isset($search_history['pro_par_val_listing']) && !empty($search_history['pro_par_val_listing'])){
                $refer_url = $search_history['pro_par_val_listing'];
            }
        }
        
        $this->loadModel('Sites');
        $sites = $this->Sites->find('list', ['keyField' => 'id', 'valueField' => function($row) { return $row['site_name'];}])->where(['status' => 0])->order(['Sites.site_name' => 'asc'])->hydrate(false)->toArray();  
        if ($this->request->is(['patch', 'post', 'put'])) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
            }
            //$refer_url = $this->request->getData('refer_url');
            $processParameterValue = $this->ProcessParameterValues->patchEntity($processParameterValue, $this->request->getData());
            $processParameterValue->modified_by = $user['id'];
            $processParameterValue->organization = $user['business_unit'];
           /* if($user['user_role_id'] != 5)
            {
                 $processParameterValue->organization = $user['business_unit'];
            }
            else
            {
                $processParameterValue->organization = $user['business_unit'];
                //$processParameterValue->organization = $this->request->data['organization']; 
            }
            } */
            
            if ($this->ProcessParameterValues->save($processParameterValue)) {
                $this->Flash->success(__('The process parameter value has been saved.'));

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
            $this->Flash->error(__('The process parameter value could not be saved. Please, try again.'));
        }
        if (in_array($user['user_role_id'], Configure::read('organization_drop_access')))
        {
            $bu_abbr = $this->BusinessUnits->find('list',['keyField' => 'id','valueField'=>'name'])->where(['BusinessUnits.status'=>0]);          
            $bu_abbr = $bu_abbr->toArray(); 
            
        }
        
       /* if($user['user_role_id'] != 5){
        $processParameters = $this->ProcessParameterValues->ProcessParameters->find('list', ['keyField' => 'id', 'valueField' => 'parameter_name'])->where(['ProcessParameters.status' => 0,'ProcessParameters.organization' => $user['business_unit']]);
        }else{
        $processParameters = $this->ProcessParameterValues->ProcessParameters->find('list', ['keyField' => 'id', 'valueField' => 'parameter_name'])->where(['ProcessParameters.status' => 0,'ProcessParameters.organization' => $processParameterValue->organization]);
        }*/
        
        $measurement = $this->getMeasurementValuesByEdit($processParameterValue->process_parameter_id);
        $ptype = $this->getProcessType($processParameterValueSite);
        $process_type = $this->ProcessParameterValues->ProcessParameters->find('all')->where(['ProcessParameters.id' => $processParameterValue->process_parameter_id])->first();
        $ptypeselect = ($process_type->process_type_id) ? $process_type->process_type_id : "";
        $processParameters = $this->ProcessParameterValues->ProcessParameters->find('list', ['keyField' => 'id', 'valueField' => 'parameter_name'])->where(['ProcessParameters.process_type_id' => $ptypeselect])->order(['ProcessParameters.parameter_name' => 'asc']);
       // print_r($processParameters);
        $processTypes = $this->ProcessParameterValues->ProcessParameters->ProcessType->find('all')->where(['ProcessType.id' => $ptypeselect])->hydrate(false)->first();
      //  print_r($processTypes);
        $selectedSites = $processTypes['site_id'];
        $this->set(compact('processParameterValue', 'processParameters','bu_abbr','user','ptype','ptypeselect','measurement','refer_url','sites','selectedSites'));
        $this->set('_serialize', ['processParameterValue']);
    }
    
    
    public function history($id = null,$historyid = null) {
        
        if(empty($id)){
            return $this->redirect(['controller' => 'ProcessParameterValues', 'action' => 'index']);
        }
        
        $user = $this->request->session()->read('Auth.User');
        $processParameterValue = $this->ProcessParameterValues->get($id, [
            'contain' => []
        ]);
        
        if (in_array($user['user_role_id'], Configure::read('organization_drop_access')))
        {
            $bu_abbr = $this->BusinessUnits->find('list',['keyField' => 'id','valueField'=>'name'])->where(['BusinessUnits.status'=>0]);          
            $bu_abbr = $bu_abbr->toArray(); 
        }
        $this->loadModel('Sites');
        $sites = $this->Sites->find('list', ['keyField' => 'id', 'valueField' => function($row) { return $row['site_name'];}])->where(['status' => 0])->hydrate(false)->toArray();
        $this->loadModel('ProcessParameterValueHistory');
        $process_parameter_value_history_list = $this->ProcessParameterValueHistory->find()->contain([])->where(['process_parameter_value_id' => $id])->order(['id' => 'DESC'])->hydrate(false)->toArray();
        $nextHistory = $this->ProcessParameterValueHistory->find()->select(['Id'=>'id','Created'=>'created','Modified'=>'modified'])->where(['id !='=>$historyid, 'id >=' => $historyid,'process_parameter_value_id' => $id])->limit(1)->order(['id' => 'ASC'])->hydrate(false)->toArray();
        
        $compare_result = array();
        if($historyid){
            if(!empty($nextHistory)){
                $historyIdNext = $nextHistory[0]['Id'];
                $current_data_compare = $this->ProcessParameterValueHistory->get($historyIdNext, ['contain' => []])->toArray();
                $history_data_compare = $this->ProcessParameterValueHistory->get($historyid, ['contain' => []])->toArray();
                $process_parameter_value_history = $this->ProcessParameterValueHistory->get($historyid, ['contain' => []])->toArray();
                $compare_result = array_diff_assoc($history_data_compare,$current_data_compare);
                $process_type_history = $this->ProcessParameterValueHistory->ProcessParameters->find('all')->where(['ProcessParameters.id' => $process_parameter_value_history['process_parameter_id']])->first();
                $ptypeselect_history = ($process_type_history->process_type_id) ? $process_type_history->process_type_id : "";
                if($ptypeselect_history)
                {
                    $processtypes =  $this->ProcessParameterValueHistory->ProcessParameters->ProcessType->find('all')->where(['ProcessType.id' => $ptypeselect_history])->first();
                    $siteselect_history = $processtypes->site_id;   
                }
                $measurement_history = $this->getMeasurementValuesByEdit($process_parameter_value_history['process_parameter_id']);
                //pr ($measurement_history);
                $processParameterValue = $this->ProcessParameterValueHistory->get($historyIdNext, ['contain' => []]);
            }
        }
        
        if($user['user_role_id'] != 5){
            $processParameters = $this->ProcessParameterValues->ProcessParameters->find('list', ['keyField' => 'id', 'valueField' => 'parameter_name'])->where(['ProcessParameters.status' => 0,'ProcessParameters.organization' => $user['business_unit']])->hydrate(false)->toArray();
        }else{
            $processParameters = $this->ProcessParameterValues->ProcessParameters->find('list', ['keyField' => 'id', 'valueField' => 'parameter_name'])->where(['ProcessParameters.status' => 0,'ProcessParameters.organization' => $processParameterValue->organization])->hydrate(false)->toArray();
        }
        
        $this->loadModel('Users');
        $allUsers = $this->Users->find('list', ['keyField' => 'id','valueField'=> function($row) { return $row['first_name'] . ' ' . $row['last_name'];}])->hydrate(false)->toArray();
                
        
        //pr($process_type_history);
        //pr($processParameters);
        $measurement = $this->getMeasurementValuesByEdit($processParameterValue->process_parameter_id);
        $ptype = $this->getProcessType()->hydrate(false)->toArray();
        $process_type = $this->ProcessParameterValues->ProcessParameters->find('all')->where(['ProcessParameters.id' => $processParameterValue->process_parameter_id])->first();
        
        $ptypeselect = ($process_type->process_type_id) ? $process_type->process_type_id : "";
        if($ptypeselect)
        {
        $processtypes = $this->ProcessParameterValues->ProcessParameters->ProcessType->find('all')->where(['ProcessType.id' => $ptypeselect])->first();
         $siteselect = $processtypes->site_id;
        }
          $this->set(compact('processParameterValue','process_parameter_value_history_list','ptypeselect_history','historyid','process_parameter_value_history','compare_result','allUsers','processParameters','bu_abbr','user','ptype','ptypeselect','measurement','sites','siteselect','siteselect_history'));
        $this->set('_serialize', ['processParameterValue']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Process Parameter Value id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null) {

        $user = $this->request->session()->read('Auth.User');
        $this->request->allowMethod(['post', 'delete']);
        if($this->request->is(['post', 'delete']) && $this->view_only == 2 ){            
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
                die;
            }
        }
        $processParameterValue = $this->ProcessParameterValues->get($id);
        $processParameterValue->modified_by = $user['id'];
        $data['status'] = 2;
        $process_values = $this->ProcessParameterValues->patchEntity($processParameterValue, $data);
        if ($this->ProcessParameterValues->save($process_values)) {
            $this->Flash->success(__('The process parameter value has been deleted.'));
        } else {
            $this->Flash->error(__('The process parameter value could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
    
    public function ajaxGetProcessParams() {
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        if (!empty($_POST['id'])) {
            $this->loadModel('ProcessParameters');
            $params_value = $this->ProcessParameters->find('all', ['conditions' => ['ProcessParameters.organization' => $_POST['id'],'ProcessParameters.status =' => 0]])->order(['ProcessParameters.parameter_name' => 'asc']);
            $params = $params_value->hydrate(false)->toArray();
            $html = "";
            foreach($params as $param)
            {
                $html .= '<option value="'.$param['id'].'">'.$param['parameter_name'].'</option>';
            }
            echo $html;
            die;
        }
    }
    
    public function getProcessType($id = null)
    {
            $user = $this->request->session()->read('Auth.User');
            $this->loadModel('BusinessUnits');
            $businessUnit = $this->BusinessUnits->find()->where(['id' => $user['business_unit']])->hydrate(false)->first();
            
            $this->loadModel('ProcessType');
            if (in_array($user['user_role_id'], Configure::read('organization_drop_access'))){
                if($id){
                    $processTypes = $this->ProcessType->find('list',['keyField' => 'id','valueField' => 'process_type'])->where(['status ' => 0,'site_id' => $id])->order(['ProcessType.process_type' => 'asc']);
                    //$processTypes = $this->ProcessType->find('list',['keyField' => 'id','valueField' => 'process_type'])->where(['status ' => 0]);
                }else{
                    $processTypes = $this->ProcessType->find('list',['keyField' => 'id','valueField' => 'process_type'])->where(['status ' => 0,'site_id' => $businessUnit['site_id']])->order(['ProcessType.process_type' => 'asc']);
                    //$processTypes = $this->ProcessType->find('list',['keyField' => 'id','valueField' => 'process_type'])->where(['status ' => 0]);
                }
                
            }else{
                //$processTypes = $this->ProcessType->find('list',['keyField' => 'id','valueField' => 'process_type'])->where(['status ' => 0,'organization' => $user['business_unit']])->order(['ProcessType.process_type' => 'asc']);
                $processTypes = $this->ProcessType->find('list',['keyField' => 'id','valueField' => 'process_type'])->where(['status ' => 0,'site_id' => $businessUnit['site_id']])->order(['ProcessType.process_type' => 'asc']);
            }
            
            return $processTypes;
            die;
    }
    
    public function ajaxGetParamsByType() {
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $html = "";
        $html .= '<option value="">Please Select Process Parameter</option>';
        if (!empty($_POST['id'])) {
            $this->loadModel('ProcessParameters');
            $params_value = $this->ProcessParameters->find('all', ['conditions' => ['ProcessParameters.process_type_id' => $_POST['id'],'ProcessParameters.status =' => 0]]);
            $params = $params_value->hydrate(false)->toArray();
            foreach($params as $param)
            {
                $html .= '<option value="'.$param['id'].'">'.$param['parameter_name'].'</option>';
            }
        }
        echo $html;
        die;
    }    
    
    public function ajaxGetParamValueByType() {
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $this->loadModel('SynonymValues');
        $html = "";
        $html .= '<option value="">Please Select Process Parameter</option>';
        if (!empty($_POST['id'])) {
            //$this->loadModel('ProcessParameters');
          // $params_value = $this->ProcessParameterValues->find('all', ['conditions' => ['process_parameter_id' => $_POST['id'],'ProcessParameterValues.status !=' => 2]])->order(['parameter_value' => 'asc']);
          $processValuesIds = $this->SynonymValues->find('list',['keyField' => 'id', 'valueField' => 'parameter_values_id'])->contain(['Synonyms'])->where(['SynonymValues.process_type_id' => $_POST['processType'],'SynonymValues.parameter_id' => $_POST['id'],'Synonyms.status' => 0])->hydrate(false)->toArray();
        if(!empty($processValuesIds)){
            $params_value = $this->ProcessParameterValues->find('list', ['keyField' => 'id', 'valueField' => function($row) { return $row['parameter_value'];}])->where(['id IN' => $processValuesIds,'status !=' => 2])->order(['parameter_value' => 'asc']);
            $params = $params_value->hydrate(false)->toArray();
        }
          foreach($params as $k => $param)
            {
                $html .= '<option value="'.$k.'">'.$param.'</option>';
            }
        }
        echo $html;
        die;
    }
    
    public function getMeasurementValues()
    {
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        if (!empty($_POST['id'])) {
            $this->loadModel('ProcessParameters');
            $this->loadModel('MeasurementTypeValues');
            $params_value = $this->ProcessParameters->find('all', ['conditions' => ['ProcessParameters.id' => $_POST['id']]])->first();
            if(!empty($params_value->measurement_type_id))
            {
                $params_value = $this->MeasurementTypeValues->find('all', ['conditions' => ['MeasurementTypeValues.measurement_type_id' => $params_value->measurement_type_id],'status =' => 0]);
                $params = $params_value->hydrate(false)->toArray();
                $html = "";
                $html .= '<option value="">Please Select</option>';
                foreach($params as $param)
                {
                    $html .= '<option value="'.$param['measurement_unit'].'">'.$param['measurement_unit'].'</option>';
                }
                echo $html; 
            }
        }
        die;
    }
    
    public function getMeasurementValuesByEdit($id)
    {
        if (!empty($id)) {
            $this->loadModel('ProcessParameters');
            $this->loadModel('MeasurementTypeValues');
            $params_value = $this->ProcessParameters->find('all', ['conditions' => ['ProcessParameters.id' => $id]])->first();
            if(!empty($params_value->measurement_type_id))
            {
                $params_value = $this->MeasurementTypeValues->find('list',['keyField' => 'measurement_unit','valueField' => 'measurement_unit'])->where(['MeasurementTypeValues.measurement_type_id' => $params_value->measurement_type_id, 'status =' => 0]);
                $params = $params_value->hydrate(false)->toArray();
                return $params;
            }
        }
    }
    
    public function deleteUnwanted(){
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $process_type = $this->ProcessParameterValues->find('all')->contain(['RecipeParameterValues' => function($q){return $q->contain(['Recipes'])->where(['Recipes.status' => 0]);}])->where(['ProcessParameterValues.status' => 0])->hydrate(false)->toArray();
        echo count($process_type);
        pr($process_type);
    }


    function insert_process_type($site_id,$ptype_name,$user){
        $this->loadModel('ProcessType');
        $data = [
            'site_id'=>$site_id,
            'process_type'=>$ptype_name,
            'created_by'=>$user['id'],
        ];
        if($user['user_role_id'] != 5)
            {
                 $data['organization'] = $user['business_unit'];
            }
        $processType = $this->ProcessType->newEntity();    
        $processType = $this->ProcessType->patchEntity($processType, $data);  
        $r = $this->ProcessType->save($processType);
        $all_ptypes = $this->ProcessType->find('all')->select(['id','process_type'=>'lower(process_type)','site_id'])->where(['ProcessType.status !=' => 2])->hydrate(false)->toArray();  
        return [
            'ptype_id'=>$r->id,
            'all_ptypes'=>$all_ptypes,
        ];
    }

    function insert_process_param($site_id,$ptype_id,$param_name,$user){
        if($this->view_only == 2){ //For Ajax
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url)); 
        }
        $this->loadModel('ProcessParameters');
        $data = [
            'site_id'=>$site_id,
            'process_type_id'=>$ptype_id,
            'parameter_name'=>$param_name,
            'include_in_recipe'=>0,
            'created_by'=>$user['id'],
            'organization'=>$user['business_unit'],
            'description'=>'',
            'keywords'=>'',
        ];
         
        $ProcessParameters = $this->ProcessParameters->newEntity();    
        $ProcessParameters = $this->ProcessParameters->patchEntity($ProcessParameters, $data);  
        $r = $this->ProcessParameters->save($ProcessParameters);
        $all_process_param = $this->ProcessParameters->find('all')->select(['id','parameter_name'=>'lower(parameter_name)','process_type_id','measurement_type_id'])->where(['status !='=>2])->hydrate(false)->toArray();
        return [
            'param_id'=>$r->id,
            'all_process_param'=>$all_process_param,
        ];
    }

    public function import()
    {	
        $user = $this->Auth->user();
        $user_role_id = $user['user_role_id'];
        $access = Configure::read('import_menu_access');
        if (!in_array($user_role_id, $access)) {
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(['action' => 'index']);
        }
        $user = $this->request->session()->read('Auth.User');
         
        $current_user_id = $this->Auth->user('id');
		$import_folder = 'process_parameter_values';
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
								 
								if($headCount!=5){
									throw new Exception("Invalid file template");
								}else{
                                   
                                    $this->loadModel('Sites');
                                    $this->loadModel('ProcessType');
                                    $this->loadModel('ProcessParameters');
                                    $this->loadModel('MeasurementTypeValues');
                                    $all_sites = $this->Sites->find('all')->select(['id','site_name'=>'lower(site_name)'])->where(['status ='=>0])->hydrate(false)->toArray(); 
                                    
                                    
                                    $all_ptypes = $this->ProcessType->find('all')->select(['id','process_type'=>'lower(process_type)','site_id'])->where(['ProcessType.status !=' => 2])->hydrate(false)->toArray();
                                    $all_process_param = $this->ProcessParameters->find('all')->select(['id','parameter_name'=>'lower(parameter_name)','process_type_id','measurement_type_id'])->where(['status !='=>2])->hydrate(false)->toArray();
                                    
									foreach($sheetData as $k=>$v){
										 
										if(
											empty(trim($v[0])) && 
											empty(trim($v[1])) && 
											empty(trim($v[2])) && 
											empty(trim($v[3])) && 
											empty(trim($v[4])) && 
											empty(trim($v[5])) 
										){
											unset($sheetData[$k]);
											continue;//skip the row if all columns are empty
										}

										$err = '';
										$id = null; //(isset($v[0]) && trim($v[0])!='')?trim($v[0]):null;
										$processParam = (isset($v[0]) && trim($v[0])!='')?trim($v[0]):null;
										$processParamValue = (isset($v[1]) && trim($v[1])!='')?trim($v[1]):null;
										$site = (isset($v[2]) && trim($v[2])!='')?trim($v[2]):null;
										$ptype_name = (isset($v[3]) && trim($v[3])!='')?trim($v[3]):null;
										$description = (isset($v[4]) && trim($v[4])!='')?trim($v[4]):'';
										
										 

																				 
										/** Validating Data */										
										$err .= (is_null($site))?'Site Name is required, ':'';
										$err .= (is_null($ptype_name))?'Process Area is required, ':'';
                                        $err .= (is_null($processParam))?'Process Parameter is required, ':'';
                                        $err .= (is_null($processParamValue))?'Process Parameter Value is required, ':'';


										if(!is_null($id)){
											$checkDuplicate = $this->searchArray($sheetData,[0=>$id]);
											$err .= (count($checkDuplicate)>1)?'Duplicate ID in sheet, ':''; 
                                        }
                                     // echo"<pre>";  print_r($sheetData); exit;
                                        $checkDuplicate = $this->searchArray($sheetData,[0=>$processParam,1=>$processParamValue,3=>$ptype_name]);
										$err .= (count($checkDuplicate)>1)?'Duplicate name in sheet, ':''; 
                                        /** site id */
                                        $checkSiteID = $this->searchArray($all_sites,['site_name'=>$site]);
                                        $err .= (count($checkSiteID)==0)?'Invalid Site name, ':'';	
                                        $site_id = (!empty($checkSiteID))?$checkSiteID[0]['id']:0;
                                        
                                        /** process type id */
                                        $checkPtypeID = $this->searchArray($all_ptypes,['process_type'=>$ptype_name,'site_id' => $site_id]);
                                        if(count($checkPtypeID)==0){
                                            $ptype_data = $this->insert_process_type($site_id,$ptype_name,$user);
                                            unset($all_ptypes);
                                            $all_ptypes = $ptype_data['all_ptypes'];
                                            $ptype_id = $ptype_data['ptype_id'];                                             
                                        }else{
                                            $ptype_id = $checkPtypeID[0]['id'];
                                        }
                                        
                                        $err .= ((int)$ptype_id>0)?'':'Invalid Process Type, ';

                                        /** process parameter id */
                                        $checkParamID = $this->searchArray($all_process_param,['parameter_name'=>$processParam,'process_type_id' => $ptype_id]);
                                        if(count($checkParamID)==0){
                                            $process_param_data = $this->insert_process_param($site_id,$ptype_id,$processParam,$user);                                             
                                            unset($all_process_param);
                                            $all_process_param = $process_param_data['all_process_param'];
                                            $param_id = $process_param_data['param_id'];                                             
                                        }else{
                                            $param_id = $checkParamID[0]['id'];
                                        }
                                        $err .= ((int)$param_id>0)?'':'Invalid Process Parameter, ';
                                         
                                        $check_mu = $this->searchArray($all_process_param,['parameter_name'=>$processParam,'process_type_id' => $ptype_id]);
                                        //$check_mu = $this->ProcessParameters->find('all')->select(['measurement_type_id'])->where(['status ='=>0,'parameter_name'=>$processParam,'process_type_id'=>$ptype_id])->hydrate(false)->toArray(); 
                                        if(empty($check_mu[0]['measurement_type_id'])){
                                            $measurement = null;
                                            $common_measurement = 0;
                                        }
                                        else{
                                            $m_value = $this->MeasurementTypeValues->find('all', ['conditions' => ['MeasurementTypeValues.measurement_type_id' => $check_mu[0]['measurement_type_id']],'status =' => 0])->hydrate(false)->first();
                                            $measurement = (!empty($m_value['measurement_unit']))?$m_value['measurement_unit']:null;
                                            $common_measurement = 0;                                               
                                        }
                                        $checkNameInDB = 1;
                                        if(!is_null($id)){
                                            $check_record = $this->ProcessParameterValues->find('all')->select(['id'])->where(['status !='=>2,'id'=>$id])->hydrate(false)->toArray(); 
                                            $err .= (empty($check_record))?'Invalid ID, ':'';
                                            $checkNameInDB = (empty($check_record))?0:1;
                                        }
                                        if($checkNameInDB==1){                                     
                                            $check_record = $this->ProcessParameterValues->find('all')->select(['id'])->where(['parameter_value'=>$processParamValue,'process_parameter_id' => $param_id,'status IN'=>[0,3]])->hydrate(false)->toArray();  
                                            if(!empty($check_record)){
                                                $id = $check_record[0]['id'];

                                            }
                                        } 
                                        /*if($checkNameInDB==1){    
                                            if(empty($check_mu[0]['measurement_type_id'])){
                                            $check_record = $this->ProcessParameterValues->find('all')->select(['id'])->where(['status !='=>2,'parameter_value'=>$processParamValue,'process_parameter_id'=>$param_id])->hydrate(false)->toArray();  
                                             if(!empty($check_record)){
                                               
                                                //     $err .= ($check_record[0]['id']!=(int)$id)?'Process Parameter Value already exist in DB, ':'';
                                                }
                                            }                               
                                            
                                        }*/
                                       /* commenting this as we need to delete all previous records 
                                       if(is_null($id)) {
                                        $check_record = $this->ProcessParameterValues->find('all')->select(['id'])->where(['status'=>0,'parameter_value'=>$processParamValue,'process_parameter_id'=>$param_id])->hydrate(false)->toArray();  
                                        $err .= (!empty($check_record))?'Process Parameter Value already exist in DB, ':'';
                                        
                                       }
                                       */

										if(trim($err)!=''){ $error++; $err = rtrim($err,', ');}
										$sheetData[$k]['errors'] = $err;
										/** //Validating Data */

										


                                        /** Setting data array  */
										if(is_null($id)){
                                            $Data_to_insert[] = [
												'process_parameter_id'=> $param_id,
												'parameter_value'=> $processParamValue,
												'measurement_unit'=> $measurement,
												'common_measurement'=> $common_measurement,
												'description'=> $description,
												'status'=> 0,
												'created_by'=> $current_user_id 
											];	
											 										
										}else{
											$Data_to_update[] = [
												'id' => $id,
												'process_parameter_id'=> $param_id,
												'parameter_value'=> $processParamValue,
												'measurement_unit'=> $measurement,
                                                'status'=> 0,
												'common_measurement'=> $common_measurement,
												'description'=> $description,
												'modified_by'=> $current_user_id
											];
											 
										}

										/** //Setting data array  */


									}
                                    // die();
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

											 
                                            /** Soft Delete currently active records */
                                            $stmt = $connection->execute(
                                                'UPDATE process_parameter_values SET
                                                prev_status = status,
                                                modified_by = '.$current_user_id.',
                                                deleted_by_import_id = '.$import_log_id.', 
                                                modified = "'.date('Y-m-d H:i:s').'", 
                                                status = 2 
                                                where status != 2'
                                             ); 
                                            /** //Soft Delete currently active records */
											/** Adding new records */
                                            
											if(!empty($Data_to_insert)){
                                               $entity =  $this->ProcessParameterValues->newEntities($Data_to_insert);												  
                                                $result = $this->ProcessParameterValues->saveMany($entity);                                                
											}
											/** //Adding new records */
                                            //echo "<pre>"; print_r($Data_to_update); exit;
											foreach($Data_to_update as $kk=>$vv){
                                                /** Check and insert if first entry not exist in history */ 
                                                $this->History->check_previous_history('ProcessParameterValues','id',$vv['id'],'ProcessParameterValueHistory','process_parameter_value_id',$vv['id']);
                                                /** Check and insert if first entry not exist in history */
                                               
                                                /** Saving single product */
                                                $entity =  $this->ProcessParameterValues->find('all')->where(['id'=>$vv['id']])->first();
                                                    
                                                $patched = $this->ProcessParameterValues->patchEntity($entity, $vv); 
                                                $result = $this->ProcessParameterValues->save($patched);                                                                                                 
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
   
    function rollBackSheet($ImportLogId){
        if($this->view_only == 2){ //For Ajax
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url)); 
        }
        $current_user_id = $this->Auth->user('id'); 
        $this->loadModel('ImportLogs');
        $this->loadModel('ProcessParameterValues');
        $this->loadModel('ProcessParameterValueHistory');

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
                    'comments' => 'rollbacked because the previous import was rollbacked first'
                ])->where(['import_module' => 'process_parameter_values',
                    'id >' => $ImportLogId,'is_rolled_back IS NULL'
                ])->execute();
        $connection = ConnectionManager::get('default');         
        
        /** delete import data done after this import*/
        $value_data = $this->ProcessParameterValues->find('all')
            ->where(['import_log_id >'=>$ImportLogId,'status'=>0])->hydrate(false)->toArray();
        
        if(!empty($value_data)) {
            $ss = 'UPDATE process_parameter_values SET 
            modified_by = '.$current_user_id.', 
            comments = "deleted because previous import was rollbacked first",
            import_log_id = NULL,
            deleted_by_import_id = NULL,
            modified = "'.date('Y-m-d H:i:s').'", 
            status = 2 
            where import_log_id > '.$ImportLogId. '
            AND status = 0';
           $stmt = $connection->execute($ss);
        }
        /** // delete import data done after this import */ 
        $newArray = array();
        $history_data = $this->ProcessParameterValueHistory->find('all')
            ->select(['id','process_parameter_value_id']   )                         
            ->where(['import_log_id'=>$ImportLogId,'status'=>0])->hydrate(false)->toArray(); 
            //echo "<pre>"; print_r($history_data); exit;
        // foreach ( $history_data AS $key => $line ) { 
        //     if ( !in_array($line['process_parameter_value_id'], $usedVal) ) { 
        //         $usedVal[] = $line['process_parameter_value_id']; 
        //         $newArray[$key] = $line; 
        //     } 
        // } 
        //$history_data = $newArray;
        $history_data_deleted = $this->ProcessParameterValueHistory->find('all')->select(['id'])->where(['deleted_by_import_id'=>$ImportLogId,'status'=>2])->hydrate(false)->toArray();  
        $aa =  array_merge($history_data,$history_data_deleted);       
        //echo "<pre>"; print_r($aa); exit;         
        if (!empty($aa)) {
          $connection = ConnectionManager::get('default');
			try{ 
               

                $recordUpdated = 0;
                foreach($aa as $k=>$v){
                    $h_id = $v['id'];
                    $type = (isset($v['process_parameter_value_id'])) ? 'new_insert' : 'existing';
                    if(isset($v['process_parameter_value_id']) && in_array($v['process_parameter_value_id'],$newArray)){
                        continue;
                    }
                    $recordUpdated = $this->rollBackSingleRecordNew($h_id,$recordUpdated,$type);
                    if(isset($v['process_parameter_value_id'])) {
                        array_push($newArray,$v['process_parameter_value_id']);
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
        return $this->redirect(['action' => 'importHistory']); 

   }

    function viewImportHistory($ImportLogId){
        
        $this->loadModel('ProcessParameterValueHistory');
         
        $condition['ProcessParameterValueHistory.import_log_id'] = $ImportLogId;            
        $new_values = $this->ProcessParameterValueHistory->find()->contain([
            'ProcessParameters' => function($q){ 
                                        return $q->contain(['ProcessType'])->where(['ProcessParameters.status' => 0]);
                                    },
            'ProcessParameters.ProcessType.Sites'
            ])->where($condition)->hydrate(false)->toArray(); 
            
        $condition = [];    
        $condition['ProcessParameterValueHistory.deleted_by_import_id'] = $ImportLogId; 
        $condition['ProcessParameterValueHistory.status'] = 2;                
        $old_values = $this->ProcessParameterValueHistory->find()->contain([
            'ProcessParameters' => function($q){ 
                                        return $q->contain(['ProcessType'])->where(['ProcessParameters.status' => 0]);
                                    },
            'ProcessParameters.ProcessType.Sites'
            ])->where($condition)->hydrate(false)->toArray();     
                         
        $this->set(compact('new_values','old_values')); 
    }

    function rollBackSingleRecordNew($h_id,$recordUpdated,$type){
        if($this->view_only == 2){ //For Ajax
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url)); 
        }
        $current_user_id = $this->Auth->user('id');
        $this->loadModel('ProcessParameterValueHistory');
        $current_record = $this->ProcessParameterValueHistory->find('all')->where(['id'=>$h_id])->first(); 
        //$last_record = $this->ProcessParameterValueHistory->find('all')->where(['id <'=>$h_id,'process_parameter_value_id'=>$current_record->process_parameter_value_id])->order(['id'=>'desc'])->first(); 
       
        if($type !== 'new_insert'){
            $data = [                        
                'parameter_value' => $current_record->parameter_value,
                'process_parameter_id' => $current_record->process_parameter_id,
                'description'=> $current_record->description,
                'measurement_unit'=> $current_record->measurement_unit,
                'common_measurement'=> $current_record->common_measurement,
                'status'=> $current_record->prev_status,
                'modified_by'=> $current_user_id,
                'modified'=> date('Y-m-d H:i:s'),
                'import_log_id'=> null 
            ];
        }else{  
            $data = [
                'parameter_value'=>$current_record->parameter_value,
                'process_parameter_id' => $current_record->process_parameter_id,
                'description'=> $current_record->description,
                'measurement_unit'=> $current_record->measurement_unit,
                'common_measurement'=> $current_record->common_measurement,
                'status'=>2,
                'modified_by'=>$current_user_id,
                'modified'=>date('Y-m-d H:i:s'),
                'import_log_id'=> null
            ] ;                          
        }
       $mainDBrecord = $this->ProcessParameterValues->find('all')->where(['id'=>$current_record->process_parameter_value_id])->first();
         
        if($mainDBrecord){
            $patched = $this->ProcessParameterValues->patchEntity($mainDBrecord, $data);                             
            $result = $this->ProcessParameterValues->save($patched);
            if($result){                                 
                $recordUpdated++;
            }
        } 
        return $recordUpdated;
    }

    function sampleFile(){
        $header_data = [            
            'Parameter Name (Required)',
            'Parameter Name (Required)',
            'Parameter Value (Required)',
            'Site Name (Required)',
            'Process Area (Required)',
            'Description (Optional)'
        ];
        $this->export_sheet($header_data,'ProcessParameterValuesSampletemplate');
        exit;
    }



   
    function importHistory_old(){}
   
    function viewImportHistory_old($ImportLogId){
        if($this->view_only == 2){ //For Ajax
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url)); 
        }
        $this->loadModel('ProcessParameterValueHistory');
        $history_data = $this->ProcessParameterValueHistory->find('all')
                        ->select([
                            'ProcessParameterValueHistory.process_parameter_id',
                            'ProcessParameterValueHistory.parameter_value',                             
                            'ProcessParameterValueHistory.id',
                            'ProcessParameterValueHistory.process_parameter_value_id',
                            
                            'new_records'=>"(select count(id) from process_parameter_value_history where process_parameter_value_id = ProcessParameterValueHistory.process_parameter_value_id and id > ProcessParameterValueHistory.id)"
                            ])->contain(['ProcessParameters' => function($q){ return $q->contain(['ProcessType'])->where(['ProcessParameters.status' => 0]);},'ProcessParameters.ProcessType.Sites'])                         
                        ->where(['ProcessParameterValueHistory.import_log_id'=>$ImportLogId]);
                       // ->hydrate(false)->toArray();
                     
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

    function rollBackSingleRecord($h_id,$recordUpdated){
        if($this->view_only == 2){ //For Ajax
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url)); 
        }
        $current_user_id = $this->Auth->user('id');
        $this->loadModel('ProcessParameterValueHistory');
        $current_record = $this->ProcessParameterValueHistory->find('all')->where(['id'=>$h_id])->first(); 
        $last_record = $this->ProcessParameterValueHistory->find('all')->where(['id <'=>$h_id,'process_parameter_value_id'=>$current_record->process_parameter_value_id])->order(['id'=>'desc'])->first(); 
       
        if($last_record){
            $data = [                        
                'parameter_value' => $last_record->parameter_value,
                'process_parameter_id' => $last_record->process_parameter_id,
                'description'=> $last_record->description,
                'measurement_unit'=> $last_record->measurement_unit,
                'common_measurement'=> $last_record->common_measurement,
                'status'=> $last_record->status,
                'modified_by'=> $current_user_id,
                'modified'=> date('Y-m-d H:i:s'),
                'import_log_id'=> null 
            ];
        }else{  
            $data = [
                'parameter_value'=>$current_record->parameter_value,
                'process_parameter_id' => $current_record->process_parameter_id,
                'description'=> $current_record->description,
                'measurement_unit'=> $current_record->measurement_unit,
                'common_measurement'=> $current_record->common_measurement,
                'status'=>2,
                'modified_by'=>$current_user_id,
                'modified'=>date('Y-m-d H:i:s'),
                'import_log_id'=> null
            ] ;                          
        }
       
        $mainDBrecord = $this->ProcessParameterValues->find('all')->where(['id'=>$current_record->process_parameter_value_id])->first();
         
        if($mainDBrecord){
            $patched = $this->ProcessParameterValues->patchEntity($mainDBrecord, $data);                             
            $result = $this->ProcessParameterValues->save($patched);
            if($result){                                 
                $recordUpdated++;
            }
        } 
        return $recordUpdated;
    }

    function sampleFile_old(){
        $header_data = [
            'ID (If empty new record will be added)',
            'Parameter Name (Required)',
            'Parameter Value (Required)',
            'Site Name (Required)',
            'Process Area (Required)',
            'Description (Optional)'
        ];
        $this->export_sheet($header_data,'ProcessParameterValuesSampletemplate');
        exit;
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
}
