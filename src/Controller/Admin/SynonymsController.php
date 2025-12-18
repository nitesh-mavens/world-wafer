<?php
namespace App\Controller\Admin;
use Cake\Event\Event;
use App\Controller\AppController;
use Cake\Core\Configure;
use Cake\Datasource\ConnectionManager;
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
 * Synonyms Controller
 *
 * @property \App\Model\Table\SynonymsTable $Synonyms
 *
 * @method \App\Model\Entity\Synonym[] paginate($object = null, array $settings = [])
 */
class SynonymsController extends AppController
{
    
    public $components = array('Auth','Cookie','Custom','History');

    public function beforeFilter(Event $event) {
        parent::beforeFilter($event);
        //$this->authorizeCheck();  // move to common traits
        if(!$this->request->is('ajax')){
            $this->authCheckManual('synonyms_access');
        }        
    }
    /**
     * Index method
     *
     * @return \Cake\Http\Response|void
     */
    public function index()
    {
        $this->loadModel('SynonymHistory');
        $this->loadModel('SynonymValues');
        $history_data = $this->SynonymHistory->find('list',['keyField' => 'id','valueField'=>'synonyms_id'])->where(['status' => 0])->select('synonyms_id')->hydrate(false)->toArray();
        // print_r($history_data); exit;
        $synonym_history = array();
       
        if(!empty($history_data)){
            $valsCount = array_count_values($history_data);
            $synonym_history = array_unique($history_data);
        }
        $this->paginate = [
              'maxLimit' => Configure::read('listing_rows'),
            'limit' => Configure::read('listing_rows')
            
        ];
        $this->loadModel('ProcessType');
        $ptypes = $this->ProcessType->find('all')->where(['ProcessType.status !=' => 2])->order(['ProcessType.process_type' => 'asc']);
        $processTypes = array();
        foreach ($ptypes as $key => $value) {
            $processTypes[$value['id']] = $value['process_type'];
        }
         $queryArray = $this->request->query();
        $session = $this->request->session();
        if(!empty($queryArray)){            
            $session->write('search_history.synonym_listing', $queryArray);
        }else{
            $session->delete('search_history.synonym_listing');
        }
        $condition = array();
        //$condition['Synonyms.status']  =  0;
        if ($this->request->query('processtype')) {
            $searchprocesstype = $this->request->query('processtype');
            $condition['SynonymValues.process_type_id'] = $searchprocesstype;
            $this->loadModel('ProcessParameterValues');
            $sortedparameters = $this->ProcessParameterValues->ProcessParameters->find('list', ['keyField' => 'id', 'valueField' => function($row) { return $row['parameter_name'];}])->contain(['ProcessType'])->where(['ProcessParameters.process_type_id' => $searchprocesstype,'ProcessParameters.status !=' => 2])->order(['ProcessParameters.parameter_name' => 'asc']);
        }
        if($this->request->query('processparameter')){
            $searchprocessparameter = $this->request->query('processparameter');
            $condition['SynonymValues.parameter_id']  =  $searchprocessparameter;
            //$sortedparametersValues = $this->ProcessParameterValues->find('list', ['keyField' => 'id', 'valueField' => function($row) { return $row['parameter_value'];}])->where(['process_parameter_id' => $searchprocessparameter,'status !=' => 2])->order(['parameter_value' => 'asc']);
            $processValuesIds = $this->SynonymValues->find('list',['keyField' => 'id', 'valueField' => 'parameter_values_id'])->contain(['Synonyms'])->where(['SynonymValues.process_type_id' => $searchprocesstype,'SynonymValues.parameter_id' => $searchprocessparameter,'Synonyms.status' => 0])->hydrate(false)->toArray();
            if(!empty($processValuesIds)){
                $sortedparametersValues = $this->ProcessParameterValues->find('list', ['keyField' => 'id', 'valueField' => function($row) { return $row['parameter_value'];}])->where(['id IN' => $processValuesIds,'status !=' => 2])->order(['parameter_value' => 'asc']);
            }
        }
        if($this->request->query('processparametervalue')){
            $searchprocessparametervalue= $this->request->query('processparametervalue');
            $condition['SynonymValues.parameter_values_id']  =  $searchprocessparametervalue;
        }
        
        //$synonyms = $this->paginate($this->Synonyms);
    //     $synonyms = $this->paginate($this->Synonyms->find()->contain(['ProcessType','ProcessParameters'])->matching('SynonymValues',function ($q) use ($condition) {
    //     return $q->contain(['ProcessParameterValues'])->where(array('AND' => $condition));
    // })->where(['Synonyms.status' => 0])->group('Synonyms.id')->order(['Synonyms.name' => 'asc']));
        $synonyms = $this->paginate($this->SynonymValues->find()->contain(['ProcessType','ProcessParameters','ProcessParameterValues','Synonyms'])->where(['Synonyms.status' => 0])->where($condition)->group('SynonymValues.parameter_values_id')->order(['ProcessParameterValues.parameter_value' => 'asc']));
        //echo "<pre>"; print_r($synonyms); exit;
        $this->set(compact('synonyms','valsCount','synonym_history','processTypes','searchprocesstype','searchprocessparameter','sortedparameters','searchprocessparametervalue','sortedparametersValues'));
    }

    /**
     * View method
     *
     * @param string|null $id Synonym id.
     * @return \Cake\Http\Response|void
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $synonym = $this->Synonyms->get($id, [
            'contain' => ['SynonymValues']
        ]);

        $this->set('synonym', $synonym);
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $user = $this->request->session()->read('Auth.User');
        $userid = $user['id'];
        $synonym = $this->Synonyms->newEntity();        
        if ($this->request->is('post')) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
                die;
            }
            //print_r($this->request->data());
            //die();
            $ptype = $this->request->data('ptype');
            $process_parameter_id = $this->request->data('process_parameter_id');
            $names = $this->request->data('names1');
            $process_parameter_values_id = $this->request->data('ppval_btn');

            //$names = implode(',',$names);
            //$names = rtrim($names,',');
//            if(empty($process_parameter_values_id)){
//                $this->Flash->error(__('Please choose process parameter values'));
//                //return $this->redirect(['action' => 'add']);
//            }            
            $synonym = $this->Synonyms->patchEntity($synonym, $this->request->getData());
            $synonym['process_type_id'] = $ptype;
            $synonym['parameter_id'] = $process_parameter_id;
            $synonym['name'] = "";
            $synonym->created_by = $userid;
              /** commented synonyms old work */
        //     $synonym_names = $this->request->data('names1'); 
        $synonym_names = $this->request->data('parameter_value');
            foreach($synonym_names as $name){
               $res = $this->checkUniqueSyno($name,$process_parameter_values_id);
                if($res == true) {
                    $this->Flash->error(__('The synonym already exits.'));
                    return $this->redirect(['action' => 'index']);
                }
            }
           
           $checkparamvalue = $this->checkParamValueExists($process_parameter_values_id);
          
           if($checkparamvalue==true){
            $synonym_names = $this->request->data('parameter_value');
               $this->updateSynonyms($ptype,$process_parameter_id,$process_parameter_values_id,$synonym_names);
           }
           else {
          //  echo "<pre>"; print_r($synonym); exit;
            if ($synoId = $this->Synonyms->save($synonym)) {
                $id = $synoId->id;
                $this->loadModel('SynonymValues');
               // $synonym_names = $this->request->data('names1'); 
               $synonym_names = $this->request->data('parameter_value');
               $string_version = implode(',', $synonym_names);

                $data_to_save = [];
                if(!empty($synonym_names)){
                    $i=0;
                    foreach($synonym_names as $name) {
                        //$ppdata = explode(',',$ppid);
                       
                        //$synonymVal = $this->SynonymValues->newEntity(); 
                        $data_to_save[$i]['synonym_id'] = $id;
                        $data_to_save[$i]['parameter_id'] = $process_parameter_id;
                        $data_to_save[$i]['process_type_id'] = $ptype;
                        $data_to_save[$i]['parameter_values_id'] = $process_parameter_values_id;
                        $data_to_save[$i]['parameter_values_ids'] = $name;
                        $data_to_save[$i]['synonym_name'] = $string_version;
                        
                        //$synonymVal = $this->SynonymValues->patchEntity($synonymVal,$synonymData);
                         //print_r($synonymVal->errors()); exit;
                        //$this->SynonymValues->save($synonymVal);
                        $i++;    

                    }
                    //echo "<pre>"; print_r( $data_to_save); exit;
                    
                }
                 

                $synonymVal = $this->SynonymValues->newEntities($data_to_save);
                 
                 
                 
                $this->SynonymValues->saveMany($synonymVal);
                $modelArray = array('SynonymValues');
                $historyData = $this->History->fetchHistoryData('Synonyms',$synoId->id,'id',$modelArray);
                if($historyData){
                //    print_r($historyData); exit;
                    $this->History->saveHistoryDatas($synoId->id,$historyData,'SynonymHistory','synonyms_id','synonym_values','','','SynonymValueHistory');
                }
                
                $this->Flash->success(__('The synonym has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
        
            $this->Flash->error(__('The synonym could not be saved. Please, try again.'));
    }
        }
        $this->loadModel('ProcessType');
        $this->loadModel('ProcessParameterValues');
        $ptype = $this->ProcessType->find('list',['keyField' => 'id','valueField' => 'process_type'])->where(['status ' => 0])->order(['ProcessType.process_type' => 'asc']);
        $processParameters = $this->ProcessParameterValues->ProcessParameters->find('list',['keyField' => 'id','valueField'=>function($row) {
                            return $row['parameter_name'];
                        }])->contain(['ProcessType'])->where(['ProcessParameters.status' => 0])->order(['ProcessParameters.parameter_name' => 'asc']);
        $this->set(compact('synonym','ptype'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Synonym id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $current_user = $this->Auth->user();
        $userid = $current_user['id'];
        $synonym = $this->Synonyms->get($id, [
            'contain' => []
        ]);
        $refer_url = [];
        $search_history = $this->request->session()->read('search_history');
        if(!empty($search_history)){
            if(isset($search_history['synonym_listing']) && !empty($search_history['synonym_listing'])){
                $refer_url = $search_history['synonym_listing'];
            }
        }
        if ($this->request->is(['patch', 'post', 'put'])) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
                die;
            }
            $ptype = $this->request->data('ptype');
            $process_parameter_id = $this->request->data('process_parameter_id');
            
            $synonym = $this->Synonyms->patchEntity($synonym, $this->request->getData());
            $names = $this->request->data('names1');
            //$names = implode(',',$names);
            //$names = rtrim($names,',');
            //$synonym['name'] =$names;
            $synonym['name'] ="";
            $synonym['process_type_id'] = $ptype;
            $synonym['parameter_id'] = $process_parameter_id;
            $synonym->modified_by = $userid;
        //    $synonym_names = $this->request->data('names1');
            $process_parameter_values_id = $this->request->data('ppval_btn');
            $synonym_names = $this->request->data('parameter_value');
            foreach($synonym_names as $name){
                $res = $this->checkUniqueSyno($name,$process_parameter_values_id,$id);
                 if($res == true) {
                     $this->Flash->error(__('The synonym already exits.'));
                     return $this->redirect(['action' => 'index']);
                 }
             }
            $checkparamvalue = $this->checkParamValueExists($process_parameter_values_id,$id);
           // echo $checkparamvalue; exit;
           if($checkparamvalue==true){
                $synonym_names = $this->request->data('parameter_value');
               $this->updateSynonyms($ptype,$process_parameter_id,$process_parameter_values_id,$synonym_names,$id);
           }
           else {
            if ($synoId = $this->Synonyms->save($synonym)) {
                $id = $synoId->id;
                $this->loadModel('SynonymValues');
                $this->SynonymValues->deleteAll(['synonym_id' => $id]);
                
                $synonym_names = $this->request->data('parameter_value'); 
                $string_version = implode(',', $synonym_names);
                $data_to_save = [];
                if(!empty($synonym_names)){
                    $i=0;
                    foreach($synonym_names as $name) {
                        //$ppdata = explode(',',$ppid);
                        
                        //$synonymVal = $this->SynonymValues->newEntity(); 
                        $data_to_save[$i]['synonym_id'] = $id;
                        $data_to_save[$i]['parameter_id'] = $process_parameter_id;
                        $data_to_save[$i]['process_type_id'] = $ptype;
                        $data_to_save[$i]['parameter_values_id'] = $process_parameter_values_id;
                        $data_to_save[$i]['parameter_values_ids'] = $name;
                        $data_to_save[$i]['synonym_name'] = $string_version ;
                        
                        //$synonymVal = $this->SynonymValues->patchEntity($synonymVal,$synonymData);
                         //print_r($synonymVal->errors()); exit;
                        //$this->SynonymValues->save($synonymVal);
                        $i++;    

                    }
                    
                }
                $synonymVal = $this->SynonymValues->newEntities($data_to_save);
                $this->SynonymValues->saveMany($synonymVal);
                
                $modelArray = array('SynonymValues');
                $historyData = $this->History->fetchHistoryData('Synonyms',$synoId->id,'id',$modelArray);
                if($historyData){
                    $this->History->saveHistoryDatas($synoId->id,$historyData,'SynonymHistory','synonyms_id','synonym_values','','','SynonymValueHistory');
                }
                $this->Flash->success(__('The synonym has been saved.'));

                if($refer_url){                    
                    return $this->redirect(['action' => 'index','?' => $refer_url]);
                }else{
                    return $this->redirect(['action' => 'index']);
                }
            }
            $this->Flash->error(__('The synonym could not be saved. Please, try again.'));
        }
        }
        $this->loadModel('ProcessType');
        $this->loadModel('ProcessParameterValues');
        $ptype = $this->ProcessType->find('list',['keyField' => 'id','valueField' => 'process_type'])->where(['status ' => 0])->order(['ProcessType.process_type' => 'asc']);
        $processParameters = $this->ProcessParameterValues->ProcessParameters->find('list',['keyField' => 'id','valueField'=>function($row) {
                            return $row['parameter_name'];
                        }])->contain(['ProcessType'])->where(['ProcessParameters.status' => 0,'ProcessType.id' => $synonym['process_type_id']])->order(['ProcessParameters.parameter_name' => 'asc']);
        $this->set(compact('synonym','ptype','processParameters','refer_url'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Synonym id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {

        $current_user = $this->Auth->user();
        $userid = $current_user['id'];

        $this->request->allowMethod(['post', 'delete']);
        if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
                die;
            }
        $synonym = $this->Synonyms->get($id);
       
        $data['status'] = 1;
        $data['modified_by'] = $userid;
        $data['name'] = $synonym->name."_deleted".$id;
        $synonym = $this->Synonyms->patchEntity($synonym, $data);
        //if ($this->Synonyms->delete($synonym)) {
        if ($this->Synonyms->save($synonym)) {
            $this->Flash->success(__('The synonym has been deleted.'));
            $modelArray = array('SynonymValues');
                $historyData = $this->History->fetchHistoryData('Synonyms',$synoId->id,'id',$modelArray);
                if($historyData){
                    $this->History->saveHistoryDatas($synoId->id,$historyData,'SynonymHistory','synonyms_id','synonym_values','','','SynonymValueHistory');
                }
        } else {
            $this->Flash->error(__('The synonym could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
    
        public function history($id = null,$historyid = null){
        
            $this->loadModel('ProcessParameterValues');
            $paramData = $this->ProcessParameterValues->find('list',['keyField' => 'id','valueField'=>'parameter_value'])->where(['status !=' => 2])->select('parameter_value')->hydrate(false)->toArray();
        if(empty($id)){
            return $this->redirect(['controller' => 'Synonyms', 'action' => 'index']);
        }
        
        $synonym = $this->Synonyms->get($id, [
            'contain' => []
        ]);
        
        $this->loadModel('SynonymHistory');
        $synonym_history_list = $this->SynonymHistory->find()->contain([])->where(['synonyms_id' => $id])->order(['id' => 'DESC'])->hydrate(false)->toArray();
        $nextHistory = $this->SynonymHistory->find()->select(['Id'=>'id','Created'=>'created','Modified'=>'modified'])->where(['id !='=>$historyid, 'id >=' => $historyid,'synonyms_id' => $id])->limit(1)->order(['id' => 'ASC'])->hydrate(false)->toArray();
        
        
        $compare_result = array();
        if($historyid){
            if(!empty($nextHistory)){
                $historyIdNext = $nextHistory[0]['Id'];
                $current_data_compare = $this->SynonymHistory->get($historyIdNext, ['contain' => []])->toArray();

            //  echo $curr_syn_id = $current_data_compare['id']; 
                //$current_param_data_compare = $this->SynonymHistory->get($historyIdNext, ['contain' => ['SynonymValueHistory']])->toArray();
               
                // if($current_param_data_compare['synonym_value_history']) {
                //     $current_param = array_column($current_param_data_compare['synonym_value_history'], 'parameter_values_id');
                //     foreach($current_param as $cp) {
                //     $cparam_name [] = $paramData[$cp];}
                // }
                // $currentParamName = implode(',',$cparam_name);
                //echo $currentParamName; exit;
                //$history_param_data_compare = $this->SynonymHistory->get($historyid, ['contain' => ['SynonymValueHistory']])->toArray();

                // if($history_param_data_compare['synonym_value_history']) {
                //     $history_param = array_column($history_param_data_compare['synonym_value_history'], 'parameter_values_id');
                //     foreach($history_param as $hp) {
                //     $hparam_name [] = $paramData[$hp];}
                // }
                // $historyParamName = implode(',',$hparam_name);
                // $param_diff = (!empty(array_diff($history_param,$current_param))) ? true : false ; 
                
                $history_data_compare = $this->SynonymHistory->get($historyid, ['contain' => []])->toArray();
                $synonym_history = $this->SynonymHistory->get($historyid, ['contain' => ['ProcessType','ProcessParameters','SynonymValueHistory' => function($q) {
                            return $q->contain(['ProcessParameterValues']);
                        }]])->toArray();
                $compare_result = array_diff_assoc($history_data_compare,$current_data_compare);
                $synonym = $this->SynonymHistory->get($historyIdNext, ['contain' => ['ProcessType','ProcessParameters','SynonymValueHistory' => function($q) {
                            return $q->contain(['ProcessParameterValues']);
                        }]]);
            }
        }
        //echo "<pre>"; print_r($synonym_history); exit;
        $this->loadModel('Users');
        $allUsers = $this->Users->find('list', ['keyField' => 'id','valueField'=> function($row) { return $row['first_name'] . ' ' . $row['last_name'];}])->hydrate(false)->toArray();
            
        $this->set(compact('synonym','historyid','compare_result','synonym_history','allUsers','synonym_history_list','param_diff','historyParamName','currentParamName'));
    }
    public function checkUniqueSyno($name,$pvalue_id,$id=null){
        $this->loadModel('SynonymValues');
        $where = array();
        if($id)
        {
            //$where['synonym_name'] = $name;
            $where['parameter_values_ids'] = $name;
            $where['parameter_values_id'] = $pvalue_id;
            $where['synonym_id !='] = $id;
        }
        else
        {
            //$where['synonym_name'] = $name;
            $where['parameter_values_ids'] = $name;
            $where['parameter_values_id'] = $pvalue_id;
        }
       // print_r($where);
       if($this->SynonymValues->find()->contain(['Synonyms'])->where(['Synonyms.status' => 0])->where($where)->count() > 0)
        //if($this->SynonymValues->find()->where($where)->count() > 0)
        {
            //die("ee");
            return true;
        }
        else
        {
           // die("jj");
            return false;
        }

    }
    public function getProcessParameterValues($synonym_id = null){
        $this->loadModel('ProcessParameters');
        $this->loadModel('ProcessParameterValues');
        $synonymData['pp_id'] = array();
        $synonymData['ppval_id'] = array();
        $synonymData['ppval_ids'] = array();
        $html1 = '';
        $flag = 0;
        $found_selected = 0;
       // $synonymData = array();

        if($synonym_id) {            
            $this->loadModel('SynonymValues');
            $synoData = $this->SynonymValues->find()->select(['parameter_values_id','parameter_id','parameter_values_ids'])->where(['synonym_id' => $synonym_id])->hydrate(false)->toArray();
            ;
            foreach($synoData as $data) {
                $synonymData['pp_id'][] = $data['parameter_id'];
                $synonymData['ppval_id'][] = $data['parameter_values_id'];
                $synonymData['ppval_ids'][] = $data['parameter_values_ids'];
            }
            $selected_param_value = $synoData[0]['parameter_values_id'];
            $paramValueData = $this->ProcessParameterValues->get($selected_param_value);
        }
        
      // print_r($synonymData['ppval_ids']);
       //  die();
        $condition = array();
        //$condition['ProcessParameters.status !='] = 2;
        //$condition['ProcessParameterValues.status !='] = 2;
        $search = $this->request->data(['serach']);
        $checkedvalue = $this->request->data(['checkedvalue']);
        $id = $this->request->data(['id']);
        if(!empty($checkedvalue)){
            foreach($checkedvalue as $checkedval){
                array_push($synonymData['ppval_id'], $checkedval);
            }
            
            array_unique($synonymData['ppval_id']);
        }
       
        if($search){
            $condition['ProcessParameterValues.parameter_value LIKE'] = '%' . trim($search) . '%';
        }
        //$allData = $this->ProcessParameters->find()->select(['ProcessParameters.id','parameter_name'])->contain(['ProcessType' => function($m){ return $m->select(['process_type' => 'ProcessType.process_type']);},'ProcessParameterValues' => function($q) use ($condition) { return $q->select(['ProcessParameterValues.process_parameter_id','ProcessParameterValues.id','parameter_value'])->where($condition);}])->where(['ProcessParameters.status !=' => 2,'ProcessParameterValues.status !=' > 2])->hydrate(false)->toArray();
        
        $query = $this->ProcessParameters
            ->find()
            ->select(['id','parameter_name','ProcessParameterValues.parameter_value','ProcessParameterValues.process_parameter_id','ProcessParameterValues.id'])
            ->contain(['ProcessType' => function($m){ return $m->select(['process_type' => 'ProcessType.process_type']);}])
            ->leftJoinWith('ProcessParameterValues')
            ->where(['ProcessParameters.status !=' => 2,'ProcessParameterValues.status !=' => 2,'ProcessParameters.id' => $id])
            ->where([
                'OR' => [
                    'ProcessParameterValues.parameter_value LIKE' => '%' . trim($search) . '%',
                    //'ProcessParameters.parameter_name LIKE' => '%' . trim($search) . '%',
                ]
            ])
            ->order(['ProcessParameters.parameter_name' => 'ASC','ProcessParameterValues.parameter_value' => 'ASC'])
            ->hydrate(false)->toArray();
        $main_array = array();
        if(!empty($query)){            
            foreach($query as $key => $queries){
                $main_array[$queries['id']]['id']  = $queries['id'];
                $main_array[$queries['id']]['parameter_name']  = $queries['parameter_name'];
                $main_array[$queries['id']]['process_type']  = $queries['process_type'];
                if(isset($queries['_matchingData']) && !empty($queries['_matchingData'])){
                    $main_array[$queries['id']]['process_parameter_values'][$queries['_matchingData']['ProcessParameterValues']['id']]['process_parameter_id']  = $queries['_matchingData']['ProcessParameterValues']['process_parameter_id'];
                    $main_array[$queries['id']]['process_parameter_values'][$queries['_matchingData']['ProcessParameterValues']['id']]['id']  = $queries['_matchingData']['ProcessParameterValues']['id'];
                    $main_array[$queries['id']]['process_parameter_values'][$queries['_matchingData']['ProcessParameterValues']['id']]['parameter_value']  = $queries['_matchingData']['ProcessParameterValues']['parameter_value'];
                }
            }
        }
        
        $allData  = $main_array;
        //echo "<pre>"; print_r($allData); exit;
        //die();
        $ids = array();
       
        if(!empty($allData)){
            $html = '<div class="form-check-input">';
            $result['status'] = "success";
            foreach($allData as $key => $data){
                $pp_checked = '';
               // echo "<pre>"; print_r($data); exit;
                //$pp_checked = (in_array($data['id'],$synonymData['pp_id'])) ? "checked" : "";
                $processparametevaluecount = count($data['process_parameter_values']);
               // echo "<pre>"; print_r($data['process_parameter_values']); exit;
                //$uniqueArray = $this->Custom->removeDuplicateValues($data['process_parameter_values']);
                if($synonym_id) { 
                $ppvaluesdata = $this->SynonymValues->find('all')->where(['parameter_id' => $data['id'],'synonym_id' => $synonym_id])->hydrate(false)->toArray();
                $countVal = count($ppvaluesdata);
                $pp_checked = ($processparametevaluecount == $countVal ) ? "checked" : "";
                }
                if($processparametevaluecount > 0){
                    //$html .= '<div class="main-parent"><label class="checkbox-inline"><input name="processparameter[]" type="checkbox" '.$pp_checked.' class="selectall" value="'.$data['id'].'">'.$data['parameter_name'].' ('.$data['process_type'].')<span></span></label>';
                    $html .= '<select class ="form-control chosen-select ppvalselect" name = "ppval_btn">';
                    if($this->Custom->search_value($data['process_parameter_values'],$paramValueData['parameter_value'])) {
                        $flag++;
                    }
                    // if(array_key_exists($paramValueData['parameter_value'],$data['process_parameter_values'])) {
                    //     $flag++;
                    // }
                    if(isset($synonym_id) && $flag == 0) {
                        //$html .= '<input id="ppval_btn'.$paramValueData['id'].'" class = "ppv_radio_btn ppval_child" checked value="'.$paramValueData['id'].'" name = "ppval_btn" type="radio" ><label for="ppval_btn'.$paramValueData['id'].'">'.$paramValueData['parameter_value'].'</label>';
                        $html .= '<option value="'.$paramValueData['id'].'" selected >'.$paramValueData['parameter_value'].'</option>';
                    } 
                    foreach($data['process_parameter_values'] as $ppvdata){
                        $pp_val_selected = (in_array($ppvdata['id'],$synonymData['ppval_ids'])) ? "selected" : "";
                        

                       $ppval_checked = (in_array($ppvdata['id'],$synonymData['ppval_id'])) ? "selected" : "";
                       
                        //$html .= '<label class="checkbox-inline"><input name="process_parameter_values_id[]" class = "ppval_child" type="checkbox" '.$ppval_checked.' value="'.$ppvdata['id'].','.$data['id'].'"><span></span>'.$ppvdata['parameter_value'].'</label>';  
                         
                        //$html .= '<input id="ppval_btn'.$ppvdata['id'].'" class = "ppv_radio_btn ppval_child" '.$ppval_checked.' value="'.$ppvdata['id'].'" name = "ppval_btn" type="radio" ><label for="ppval_btn'.$ppvdata['id'].'">'.$ppvdata['parameter_value'].'</label>';
                        $html .= '<option value="'.$ppvdata['id'].'" '.$ppval_checked.' >'.$ppvdata['parameter_value'].'</option>';


                        if($ppval_checked == "checked"){
                            $ids[] = $ppvdata['id'];
                        }
                    }
                    //$html .= '</div></div>';
                    
                    $html .= '</select>';
                }
                
            }
            if(!empty($ids)){
                $ids = implode(',',$ids);
            }
            $html .= '</div>';

            /** html for process parameter values dropdown */
            $html1= $this->getSynonymsHtml($synonym_id,$checkedvalue,$id);
           /** // html for process parameter values dropdown */
            $result['data'] = $html;
            $result['data1'] = $html1;
            $result['ids'] = $ids;
        }else{
            $result['status'] = "error";
            $result['data'] = '';
            $result['data1'] = '';
            $result['ids'] = $ids;
        }
        echo json_encode($result);
        exit();
    }

        public function getSynonymsHtml($synonym_id = null,$checkedvalue=null,$id) {
        $this->loadModel('ProcessParameters');
        $this->loadModel('ProcessParameterValues');
        $this->loadModel('SynonymValues');
        $synonymData['pp_id'] = array();
        $synonymData['ppval_id'] = array();
        $synonymData['ppval_ids'] = array();
        $synonymData1['ppval_ids'] = array();
        $html1 = '';
        $flag = 0;
        $found_selected = 0;
        $ids= array();
        //$checkedvalue = $this->request->data(['checkedvalue']);
        //$id = $this->request->data(['id']);
       // $synonymData = array();

        if($synonym_id) {            
           
            $synoData = $this->SynonymValues->find()->select(['parameter_values_id','parameter_id','parameter_values_ids'])->where(['synonym_id' => $synonym_id])->hydrate(false)->toArray();
            ;
            foreach($synoData as $data) {
                $synonymData['pp_id'][] = $data['parameter_id'];
                $synonymData['ppval_id'][] = $data['parameter_values_id'];
                $synonymData['ppval_ids'][] = $data['parameter_values_ids'];
            }
            $selected_param_value = $synoData[0]['parameter_values_id'];
            $paramValueData = $this->ProcessParameterValues->get($selected_param_value);
            $synoData1 = $this->SynonymValues->find()->select(['parameter_values_id','parameter_id','parameter_values_ids'])->where(['parameter_id' => $id,'synonym_id !=' => $synonym_id])->hydrate(false)->toArray();
            foreach($synoData1 as $data1) {
                $synonymData1['ppval_ids'][] = $data1['parameter_values_ids'];
            }
           // array_push($ids,$synonymData['ppval_id']);
            $ids=$synonymData1['ppval_ids'];
        }
        else {
            $synoData = $this->SynonymValues->find()->select(['parameter_values_id','parameter_id','parameter_values_ids'])->where(['parameter_id' => $id])->hydrate(false)->toArray();
            ;
            foreach($synoData as $data) {
                $synonymData['ppval_ids'][] = $data['parameter_values_ids'];
            }
           // array_push($ids,$synonymData['ppval_id']);
            $ids=$synonymData['ppval_ids'];
           
        }
      
       
        $condition = array();
        //$condition['ProcessParameters.status !='] = 2;
        //$condition['ProcessParameterValues.status !='] = 2;
        $search = "";
        
        if(!empty($checkedvalue)){
            foreach($checkedvalue as $checkedval){
                array_push($synonymData['ppval_id'], $checkedval);
            }
            
            array_unique($synonymData['ppval_id']);
        }
       
        if($search){
            $condition['ProcessParameterValues.parameter_value LIKE'] = '%' . trim($search) . '%';
        }
        //$allData = $this->ProcessParameters->find()->select(['ProcessParameters.id','parameter_name'])->contain(['ProcessType' => function($m){ return $m->select(['process_type' => 'ProcessType.process_type']);},'ProcessParameterValues' => function($q) use ($condition) { return $q->select(['ProcessParameterValues.process_parameter_id','ProcessParameterValues.id','parameter_value'])->where($condition);}])->where(['ProcessParameters.status !=' => 2,'ProcessParameterValues.status !=' > 2])->hydrate(false)->toArray();
       if(!empty($ids)){
        $names = $this->Custom->getParamValueNames($ids);
        $query = $this->ProcessParameters
            ->find()
            ->select(['id','parameter_name','ProcessParameterValues.parameter_value','ProcessParameterValues.process_parameter_id','ProcessParameterValues.id'])
            ->contain(['ProcessType' => function($m){ return $m->select(['process_type' => 'ProcessType.process_type']);}])
            ->leftJoinWith('ProcessParameterValues')
            ->where(['ProcessParameters.status !=' => 2,'ProcessParameterValues.status !=' => 2,'ProcessParameterValues.parameter_value NOT IN' => $names,'ProcessParameters.id' => $id])
            ->where([
                'OR' => [
                    'ProcessParameterValues.parameter_value LIKE' => '%' . trim($search) . '%',
                    //'ProcessParameters.parameter_name LIKE' => '%' . trim($search) . '%',
                ]
            ])
            ->order(['ProcessParameters.parameter_name' => 'ASC','ProcessParameterValues.parameter_value' => 'ASC'])
            ->hydrate(false)->toArray();
        }
        else {
            $query = $this->ProcessParameters
            ->find()
            ->select(['id','parameter_name','ProcessParameterValues.parameter_value','ProcessParameterValues.process_parameter_id','ProcessParameterValues.id'])
            ->contain(['ProcessType' => function($m){ return $m->select(['process_type' => 'ProcessType.process_type']);}])
            ->leftJoinWith('ProcessParameterValues')
            ->where(['ProcessParameters.status !=' => 2,'ProcessParameterValues.status !=' => 2,'ProcessParameters.id' => $id])
            ->where([
                'OR' => [
                    'ProcessParameterValues.parameter_value LIKE' => '%' . trim($search) . '%',
                    //'ProcessParameters.parameter_name LIKE' => '%' . trim($search) . '%',
                ]
            ])
            ->order(['ProcessParameters.parameter_name' => 'ASC','ProcessParameterValues.parameter_value' => 'ASC'])
            ->hydrate(false)->toArray();
        }
        $main_array = array();
        if(!empty($query)){            
            foreach($query as $key => $queries){
                $main_array[$queries['id']]['id']  = $queries['id'];
                $main_array[$queries['id']]['parameter_name']  = $queries['parameter_name'];
                $main_array[$queries['id']]['process_type']  = $queries['process_type'];
                if(isset($queries['_matchingData']) && !empty($queries['_matchingData'])){
                    $main_array[$queries['id']]['process_parameter_values'][$queries['_matchingData']['ProcessParameterValues']['id']]['process_parameter_id']  = $queries['_matchingData']['ProcessParameterValues']['process_parameter_id'];
                    $main_array[$queries['id']]['process_parameter_values'][$queries['_matchingData']['ProcessParameterValues']['id']]['id']  = $queries['_matchingData']['ProcessParameterValues']['id'];
                    $main_array[$queries['id']]['process_parameter_values'][$queries['_matchingData']['ProcessParameterValues']['id']]['parameter_value']  = $queries['_matchingData']['ProcessParameterValues']['parameter_value'];
                }
            }
        }
        
        $allData  = $main_array;
       // echo "<pre>"; print_r($allData); exit;
        //die();
       // $ids = array();
       
        if(!empty($allData)){
           
            $result['status'] = "success";
            foreach($allData as $key => $data){
                $pp_checked = '';
                //pr($data);
                //$pp_checked = (in_array($data['id'],$synonymData['pp_id'])) ? "checked" : "";
                $processparametevaluecount = count($data['process_parameter_values']);
               // echo "<pre>"; print_r($data['process_parameter_values']); exit;
                if($synonym_id) { 
                $ppvaluesdata = $this->SynonymValues->find('all')->where(['parameter_id' => $data['id'],'synonym_id' => $synonym_id])->hydrate(false)->toArray();
                $countVal = count($ppvaluesdata);
                $pp_checked = ($processparametevaluecount == $countVal ) ? "checked" : "";
                if(array_key_exists($selected_param_value,$data['process_parameter_values'])) {
                    $flag++;
                }
                }
                if($processparametevaluecount > 0){
                    //$html .= '<div class="main-parent"><label class="checkbox-inline"><input name="processparameter[]" type="checkbox" '.$pp_checked.' class="selectall" value="'.$data['id'].'">'.$data['parameter_name'].' ('.$data['process_type'].')<span></span></label>';
                   
                    $html1 = '<div class="chosen-select-main dropdown-chosen params_val-main recipe_select_params"><select name="parameter_value[]" multiple="multiple" class="chosen-select params_val select_pp_values">';

                   
                    if(isset($synonym_id)) {
                        foreach($synonymData['ppval_ids'] as $pp) {
                            if(!array_key_exists($pp,$data['process_parameter_values'])) {
                                $pValueData = $this->ProcessParameterValues->get($pp);
                                $html1 .= '<option value="'.$pValueData['id'].'" selected >'.$pValueData['parameter_value'].'</option>';
                            }
                        
                        }
                    }
                    if(isset($synonym_id) && $flag == 0) {
                        //$html .= '<input id="ppval_btn'.$paramValueData['id'].'" class = "ppv_radio_btn ppval_child" checked value="'.$paramValueData['id'].'" name = "ppval_btn" type="radio" ><label for="ppval_btn'.$paramValueData['id'].'">'.$paramValueData['parameter_value'].'</label>';
                       
                    } 
                    foreach($data['process_parameter_values'] as $ppvdata){
                        $pp_val_selected = (in_array($ppvdata['id'],$synonymData['ppval_ids'])) ? "selected" : "";
                        $html1 .= '<option value="'.$ppvdata['id'].'" '.$pp_val_selected.' >'.$ppvdata['parameter_value'].'</option>';

                       $ppval_checked = (in_array($ppvdata['id'],$synonymData['ppval_id'])) ? "selected" : "";
                       
                        //$html .= '<label class="checkbox-inline"><input name="process_parameter_values_id[]" class = "ppval_child" type="checkbox" '.$ppval_checked.' value="'.$ppvdata['id'].','.$data['id'].'"><span></span>'.$ppvdata['parameter_value'].'</label>';  
                         
                        //$html .= '<input id="ppval_btn'.$ppvdata['id'].'" class = "ppv_radio_btn ppval_child" '.$ppval_checked.' value="'.$ppvdata['id'].'" name = "ppval_btn" type="radio" ><label for="ppval_btn'.$ppvdata['id'].'">'.$ppvdata['parameter_value'].'</label>';
                        //$html .= '<option value="'.$ppvdata['id'].'" '.$ppval_checked.' >'.$ppvdata['parameter_value'].'</option>';


                        if($ppval_checked == "checked"){
                            $ids[] = $ppvdata['id'];
                        }
                    }
                    //$html .= '</div></div>';
                    $html1 .= '</select></div><script>$(".chosen-select").chosen({width: "100%"});</script>';
                   
                }
                
            }
            if(!empty($ids)){
                $ids = implode(',',$ids);
            }
           
        }
        //echo $html1; exit;
        return $html1;
    }
        public function checkNameExistOrNot() {
        $this->loadModel('SynonymValues');
        $name = $this->request->getData('name');
        $id = $this->request->getData('id');
        $ppvid = $this->request->getData('ppval');
        $where = array();
        $result = array();

        //$where['status'] = 0;
        if($id)
        {
            $where['synonym_name'] = $name;
            $where['parameter_values_id'] = $ppvid;
            $where['synonym_id !='] = $id;
        }
        else
        {
            $where['synonym_name'] = $name;
            $where['parameter_values_id'] = $ppvid;
        }
         //   print_r($where); exit;
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        if($this->SynonymValues->find()->contain(['Synonyms'])->where(['Synonyms.status' => 0])->where($where)->count() > 0)
        //if($this->SynonymValues->find()->where($where)->count() > 0)
        {
            $result['status'] = "exist";
        }
        else
        {
            $result['status'] =  'notExist';
        }
        echo json_encode($result);
        exit();
    }
        public function synonymsExportNew () {
        
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);

        $user = $this->Auth->user();
        $user_role_id = $user['user_role_id'];
        $access = Configure::read('export_menu_access');
        
        $condition = array();
       
        if (in_array($user_role_id, $access)) {
          
        $synonyms = $this->Synonyms->find()->contain(['ProcessType','ProcessParameters'])->matching('SynonymValues',function ($q) use ($condition) {
        return $q->contain(['ProcessParameterValues'])->where(array('AND' => $condition));
        })->where(['Synonyms.status' => 0])->group('Synonyms.id')->order(['Synonyms.name' => 'asc'])->hydrate(false)->toArray();
       // echo "<pre>"; print_r($synonyms); exit;
        /* To export Excel */
        $excel2 = new Spreadsheet();
        $excel2->getActiveSheet()->getStyle("A1:I1")->getFont()->setBold(true);

        foreach(range('A','D') as $columnID) {
            $excel2->getActiveSheet()->getColumnDimension($columnID)
                ->setAutoSize(true);
        }

        $worksheet = $excel2->setActiveSheetIndex(0);

        $header = ['Parameter Value','Synonym','Parameter Name','Process Area'];

        $l = sizeof($header);
        $k = 0;
        for ($i = 1; $i <= $l; $i++) {
            $worksheet->setCellValueByColumnAndRow($i, 1, $header[$k]);
            $k++;
        }


        $i = 0;
        $j = 0;

        foreach ($synonyms as $k => $v) { 
            $names = $v['synonym_values'][0]['synonym_name'];
            $paramvalues = array();
            if($names && !empty($names)){
                $synparams = explode(',',$names);
                foreach($synparams as $synparam){
                    $ppval = $this->Custom->getParamValueData($synparam);
                    array_push($paramvalues,$ppval['parameter_value']);
                    }
            }
            
            if(!empty($paramvalues)){
                $paramvalues = implode(', ',$paramvalues);
            }   
            $worksheet->setCellValueByColumnAndRow($j + 1, ($i + 2), $v['synonym_values'][0]['process_parameter_value']['parameter_value']);
            $worksheet->setCellValueByColumnAndRow($j + 2, ($i + 2), $paramvalues);
            $worksheet->setCellValueByColumnAndRow($j + 3, ($i + 2), $v['process_parameter']['parameter_name']);
            $worksheet->setCellValueByColumnAndRow($j + 4, ($i + 2), $v['process_type']['process_type']);
            $i++;
        }

        $objWriter = IOFactory::createWriter($excel2, 'Xlsx');

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="SynonymsExcel.xlsx"');
        header('Cache-Control: max-age=0');

        $objWriter->save('php://output');

        exit;

        }else{
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(['action' => 'index']);
        }
        
      //  $this->set(compact('synonyms'));
    }
    
    public function synonymsExport () {
        $user = $this->Auth->user();
        $user_role_id = $user['user_role_id'];
        $access = Configure::read('export_menu_access');
        
        $condition = array();
        $this->paginate = [
              'maxLimit' => Configure::read('listing_rows'),
            'limit' => Configure::read('listing_rows')
            
        ];
        if (in_array($user_role_id, $access)) {
          
        $synonyms = $this->paginate($this->Synonyms->find()->contain(['ProcessType','ProcessParameters'])->matching('SynonymValues',function ($q) use ($condition) {
        return $q->contain(['ProcessParameterValues'])->where(array('AND' => $condition));
        })->where(['Synonyms.status' => 0])->group('Synonyms.id')->order(['Synonyms.name' => 'asc']));
        }else{
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(['action' => 'index']);
        }
        
        $this->set(compact('synonyms'));
    }

    /** import process */

    /** Import Process */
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
		$import_folder = 'synonym';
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
								 
								if($headCount!=5){
									throw new Exception("Invalid file template");
								}else{
                                    $this->loadModel('Synonyms');
                                    $this->loadModel('ProcessType');
                                    $this->loadModel('ProcessParameterValues');
                                    $this->loadModel('ProcessParameters');
                                    $this->loadModel('SynonymValues');
                                   $all_ptypes = $this->ProcessType->find('all')->select(['id','process_type'=>'lower(process_type)','site_id'])->where(['ProcessType.status !=' => 2])->hydrate(false)->toArray();

                                    $all_process_param = $this->ProcessParameters->find('all')->select(['id','parameter_name'=>'lower(parameter_name)','process_type_id'])->where(['ProcessParameters.status !='=>2])->hydrate(false)->toArray();

                                    $all_process_param_value = $this->ProcessParameterValues->find('all')->select(['id','parameter_value'=>'lower(parameter_value)','process_parameter_id'])->where(['ProcessParameterValues.status !='=>2])->hydrate(false)->toArray();

                                    foreach($sheetData as $k=>$v){
										 
										if( 
											empty(trim($v[0])) && 
											empty(trim($v[1])) && 
											empty(trim($v[2])) && 
											empty(trim($v[3])) && 
											empty(trim($v[4]))
											 
										){
											unset($sheetData[$k]);
											continue;//skip the row if all columns are empty
										}

										$err = '';
                                        $id = (isset($v[0]) && trim($v[0])!='')?trim($v[0]):null;
                                         $param_value = (isset($v[1]) && trim($v[1])!='')?trim($v[1]):null;
                                         $synonym_name = (isset($v[2]) && trim($v[2])!='')?trim($v[2]):null;
                                         $param_name = (isset($v[3]) && trim($v[3])!='')?trim($v[3]):null;
                                         $process_area = (isset($v[4]) && trim($v[4])!='')?trim($v[4]):null;
										

											//echo $process_area; exit;									 
										/** Validating Data */										
										$err .= (is_null($param_value))?'Process Parameter Value is required, ':'';
										$err .= (is_null($synonym_name))?'Synonym name is required, ':'';
										$err .= (is_null($param_name))?'Process Parameter is required, ':'';
										$err .= (is_null($process_area))?'Process Area is required, ':'';
										
                                        if(!is_null($id)){
											$checkDuplicate = $this->searchArray($sheetData,[0=>$id]);
											$err .= (count($checkDuplicate)>1)?'Duplicate ID in sheet, ':''; 
										}

										$checkDuplicate = $this->searchArray($sheetData,[1=>$synonym_name,0=>$param_value]);
										$err .= (count($checkDuplicate)>1)?'Duplicate name in sheet, ':''; 
                                        
										 /** process type id */

                                        $checkProcesstypeID = $this->searchArray($all_ptypes,['process_type'=>$process_area]);  
                                    
                                        $err .= (count($checkProcesstypeID)==0)?'Invalid Process Area, ':'';	
                                        $ptype_id = (!empty($checkProcesstypeID))?$checkProcesstypeID[0]['id']:0;

                                        /** process parameter id */
                                        $checkParamID = $this->searchArray($all_process_param,['parameter_name'=>$param_name,'process_type_id' => $ptype_id]);
                                        $err .= (count($checkParamID)==0)?'Invalid Parameter Name, ':''; $param_id = (!empty($checkParamID))?$checkParamID[0]['id']:0;

                                        /** process parameter id */
                                        $checkParamValueID = $this->searchArray($all_process_param_value,['parameter_value'=>$param_value,'process_parameter_id' => $param_id]);
                                        $err .= (count($checkParamValueID)==0)?'Invalid Parameter Value, ':''; 
                                        $param_value_id = (!empty($checkParamValueID))?$checkParamValueID[0]['id']:0;

                                        $checkDuplicate11 = $this->searchArray($sheetData,[2=>$param_name,0=>$param_value,3=>$process_area,]);
										$err .= (count($checkDuplicate11)>1)?'Cannot add synonyms of same parameter value multiple times, ':''; 

                                        $checkNameInDB = 1;
                                        if(!is_null($id)){
                                            $check_record = $this->Synonyms->find('all')->select(['id'])->where(['status !='=>1,'id'=>$id])->hydrate(false)->toArray(); 
                                            $err .= (empty($check_record))?'Invalid ID, ':'';
                                            $check_name = $this->Synonyms->find('all')->select(['id'])->where(['status !='=>1,'id !='=>$id,'name' => $synonym_name])->hydrate(false)->toArray();
                                            $checkNameInDB = (empty($check_name))?0:1;
                                        } 
                                        // if( strpos($synonym_name, ',') !== false ) {
                                        //     $nameArr = explode(',',$synonym_name);
                                        // }
                                        $nameArr = (strpos($synonym_name, ',') !== false ) ? explode(',',$synonym_name) : array($synonym_name);
                                    if($checkNameInDB==1){
                                        foreach($nameArr as $skey => $svalue) {
                                            $check_syn_by_name = $this->SynonymValues->find('all')->select(['id'])->where(['synonym_name'=>$svalue, 'parameter_id'=>$param_id, 'process_type_id'=>$ptype_id, 'parameter_values_id'=>$param_value_id])->hydrate(false)->toArray(); 
                                            if(!empty($check_syn_by_name)){
                                                //exit;
                                                //$err .= ($check_syn_by_name[0]['id']!=(int)$id)?'Name already exist in DB, ':'';
                                                $err .= count($check_syn_by_name) > 0? $svalue.' Name already exist in DB, ':'';
                                            }   
                                        }
                                    }
                                   
                                    if(trim($err)!=''){ $error++; $err = rtrim($err,', ');}
										$sheetData[$k]['errors'] = $err;
										/** //Validating Data */

										 						 
										


										/** Setting data array  */ 
										if(is_null($id)){
											$Data_to_insert[] = [
												
                                                'name' => $synonym_name,						'process_type_id' => $ptype_id,	
                                                'parameter_id' => $param_id,
                                                'parameter_value_id' => $param_value_id,
												'status'=> 0,
												'created_by'=> $current_user_id 
											];
											 										
										}else{
											$Data_to_update[] = [
                                                'id' => $id,
                                                'name' => $synonym_name,	
												'process_type_id' => $ptype_id,	
                                                'parameter_id' => $param_id,
                                                'parameter_value_id' => $param_value_id,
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

                                                foreach($Data_to_insert as $kk=>$vv){ 
                                                    $entity =  $this->Synonyms->newEntity(); 
                                                    $patched = $this->Synonyms->patchEntity($entity, $vv);
                                                    $result = $this->Synonyms->save($entity);  
                                                    if($result){
                                                        $data_to_save = [];
                                                        // if( strpos($vv['name'], ',') !== false ) {
                                                        //     $nameArr = explode(',',$vv['name']);
                                                        // }
                                                        $nameArr = (strpos($vv['name'], ',') !== false ) ? explode(',',$vv['name']) : array($vv['name']);
                                                        //print_r($nameArr); exit;
                                                        if(!empty($nameArr)){
                                                            $i=0;
                                                            foreach($nameArr as $name) {
                                                                $data_to_save[$i]['synonym_id'] = $result->id;
                                                                $data_to_save[$i]['parameter_id'] = $vv['parameter_id'];
                                                                $data_to_save[$i]['process_type_id'] = $vv['process_type_id'];
                                                                $data_to_save[$i]['parameter_values_id'] = $vv['parameter_value_id'];
                                                                $data_to_save[$i]['synonym_name'] = $name;
                                                                $data_to_save[$i]['import_log_id'] = $import_log_id;
                                                                $i++;    

                                                            }
                                                        }
                                                        $synonymVal = $this->SynonymValues->newEntities($data_to_save);
                                                        $this->SynonymValues->saveMany($synonymVal);
                                                        
                                                    }

                                                    $modelArray = array('SynonymValues');
                                                    $historyData = $this->History->fetchHistoryData('Synonyms',$result->id,'id',$modelArray);
                                                    if($historyData){
                                                    //    print_r($historyData); exit;
                                                        $this->History->saveHistoryDatas($result->id,$historyData,'SynonymHistory','synonyms_id','synonym_values','','','SynonymValueHistory');
                                                    }

                                                }
                                            }
											/** //Adding new records */

											foreach($Data_to_update as $kk=>$vv){
                                                /** Check and insert if first entry not exist in history */ 
                                                //$this->History->check_previous_history_bu($vv['id']);
                                                /** Check and insert if first entry not exist in history */

												/** Saving single product */
												$entity =  $this->Synonyms->find('all')->where(['id'=>$vv['id']])->first();
                                                $patched = $this->Synonyms->patchEntity($entity, $vv); 
                                                $result = $this->Synonyms->save($patched);  
                                                
                                                if($result) {
                                                 $this->SynonymValues->deleteAll(['synonym_id' => $vv['id']]);
                                                 $data_to_save = [];
                                                //  if( strpos($vv['name'], ',') !== false ) {
                                                //     $nameArr = explode(',',$vv['name']);
                                                // }
                                                 $nameArr = (strpos($vv['name'], ',') !== false ) ? explode(',',$vv['name']) : array($vv['name']);
                                                        if(!empty($nameArr)){
                                                            $i=0;
                                                            foreach($nameArr as $name) {
                                                                $data_to_save[$i]['synonym_id'] = $vv['id'];
                                                                $data_to_save[$i]['parameter_id'] = $vv['parameter_id'];
                                                                $data_to_save[$i]['process_type_id'] = $vv['process_type_id'];
                                                                $data_to_save[$i]['parameter_values_id'] = $vv['parameter_value_id'];
                                                                $data_to_save[$i]['synonym_name'] = $name;
                                                                $data_to_save[$i]['import_log_id'] = $import_log_id;
                                                                $i++;    

                                                            }
                                                        }
                                                        $synonymVal = $this->SynonymValues->newEntities($data_to_save);
                                                        $this->SynonymValues->saveMany($synonymVal);
                                                        $modelArray = array('SynonymValues');
                                                        $historyData = $this->History->fetchHistoryData('Synonyms',$vv['id'],'id',$modelArray);
                                                        if($historyData){
                                                        //    print_r($historyData); exit;
                                                            $this->History->saveHistoryDatas($vv['id'],$historyData,'SynonymHistory','synonyms_id','synonym_values','','','SynonymValueHistory');
                                                    }


                                                }
												/** //Saving single product */
                                            }
                                            
                                            
											 
											 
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
        /** Import Process */

    public function exportData(){
        $this->synonymsExport();
        $template = '/Admin/Synonyms/synonyms_export';
        $this->render($template);         
    }

        /*** BOC- new import */
    public function importData()
    {	
        $user = $this->Auth->user();
        $user_role_id = $user['user_role_id'];
        $access = Configure::read('import_menu_access');
        if (!in_array($user_role_id, $access)) {
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(['action' => 'index']);
        }
		$current_user_id = $this->Auth->user('id');
		$import_folder = 'synonym';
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
								 
								if($headCount!=4){
									throw new Exception("Invalid file template");
								}else{
                                    $this->loadModel('Synonyms');
                                    $this->loadModel('ProcessType');
                                    $this->loadModel('ProcessParameterValues');
                                    $this->loadModel('ProcessParameters');
                                    $this->loadModel('SynonymValues');
                                    $all_ptypes = $this->ProcessType->find('all')->select(['id','process_type'=>'lower(process_type)','site_id'])->where(['ProcessType.status !=' => 2])->hydrate(false)->toArray();

                                    $all_process_param = $this->ProcessParameters->find('all')->select(['id','parameter_name'=>'lower(parameter_name)','process_type_id'])->where(['ProcessParameters.status !='=>2])->hydrate(false)->toArray();
                                    $all_process_param_value = $this->ProcessParameterValues->find('all')->select(['id','parameter_value'=>'lower(parameter_value)','process_parameter_id'])->where(['ProcessParameterValues.status !='=>2])->hydrate(false)->toArray();

                                    foreach($sheetData as $k=>$v){
										 
										if( 
											empty(trim($v[0])) && 
											empty(trim($v[1])) && 
											empty(trim($v[2])) && 
											empty(trim($v[3])) 
											 
										){
											unset($sheetData[$k]);
											continue;//skip the row if all columns are empty
										}

										$err = '';
                                        //$id = (isset($v[0]) && trim($v[0])!='')?trim($v[0]):null;
                                         $param_value = (isset($v[0]) && trim($v[0])!='')?trim($v[0]):null;
                                         $synonym_name = (isset($v[1]) && trim($v[1])!='')?trim($v[1]):null;
                                         $param_name = (isset($v[2]) && trim($v[2])!='')?trim($v[2]):null;
                                         $process_area = (isset($v[3]) && trim($v[3])!='')?trim($v[3]):null;
										

											//echo $process_area; exit;									 
										/** Validating Data */										
										$err .= (is_null($param_value))?'Process Parameter Value is required, ':'';
										$err .= (is_null($synonym_name))?'Synonym name is required, ':'';
										$err .= (is_null($param_name))?'Process Parameter is required, ':'';
										$err .= (is_null($process_area))?'Process Area is required, ':'';
										
                                        

										$checkDuplicate = $this->searchArray($sheetData,[1=>$synonym_name,0=>$param_value]);
										$err .= (count($checkDuplicate)>1)?'Duplicate name in sheet, ':''; 

                                        $checkDuplicate1 = $this->searchArray($sheetData,[1=>$synonym_name,2=>$param_name,3=>$process_area]);
										$err .= (count($checkDuplicate1)>1)?'Duplicate synonym name in sheet, ':'';
										 /** process type id */

                                        $checkProcesstypeID = $this->searchArray($all_ptypes,['process_type'=>$process_area]);  
                                    
                                        $err .= (count($checkProcesstypeID)==0)?'Invalid Process Area, ':'';	
                                        $ptype_id = (!empty($checkProcesstypeID))?$checkProcesstypeID[0]['id']:0;

                                        /** process parameter id */
                                        //echo $synonym_name.'-'.$param_name.'-'.$ptype_id.'<br>';
                                        $checkParamID = $this->searchArray($all_process_param,['parameter_name'=>$param_name,'process_type_id' => $ptype_id]);
                                        $err .= (count($checkParamID)==0)?'Invalid Parameter Name, ':''; 
                                        $param_id = (!empty($checkParamID))?$checkParamID[0]['id']:0;
//echo $param_id; exit;
                                       // print_r($all_process_param_value); exit;
                                        /** process parameter id */
                                        $checkParamValueID = $this->searchArray($all_process_param_value,['parameter_value'=>$param_value,'process_parameter_id' => $param_id]);

                                        
                                        $err .= (count($checkParamValueID)==0)?'Invalid Parameter Value, ':''; 
                                        $param_value_id = (!empty($checkParamValueID))?$checkParamValueID[0]['id']:0;
                                        
                                        /** create new parameter value if not found in db */
                                        /*if(count($checkParamValueID)==0){
                                            $process_param_value_data = $this->insert_process_param_value($param_id,$param_value,$user);                                           
                                            if($process_param_value_data) {
                                                unset($all_process_param_value);
                                                $all_process_param_value = $process_param_value_data['all_process_param_value'];
                                                $param_value_id = $process_param_value_data['param_value_id'];}
                                            else {
                                                $param_value_id = 0;
                                            }
                                        }else{
                                            $param_value_id = $checkParamValueID[0]['id'];
                                        }*/
                                        //$err .= ((int)$param_value_id>0)?'':'Invalid Process Parameter Value, ';

                                        $checkNameInDB = 1;
                                        
                                        // if( strpos($synonym_name, ',') !== false ) {
                                        //     $nameArr = explode(',',$synonym_name);
                                        // }
                                        $nameArr = (strpos($synonym_name, ',') !== false ) ? explode(',',$synonym_name) : array($synonym_name);
                                        foreach($nameArr as $skey => $svalue) { 
                                            $check_syn_by_name = $this->ProcessParameterValues->find('all')->select(['id'])->where(['parameter_value'=>trim($svalue), 'process_parameter_id'=>$param_id, 'status !='=>2])->hydrate(false)->toArray();
                                            if(empty($check_syn_by_name)){
                                                $err .= 'Invalid parameter value '.$svalue.' ';
                                            }
                                        }
                                    // if($checkNameInDB==1){
                                    //     foreach($nameArr as $skey => $svalue) {
                                    //         $check_syn_by_name = $this->SynonymValues->find('all')->select(['id'])->where(['synonym_name'=>$svalue, 'parameter_id'=>$param_id, 'process_type_id'=>$ptype_id, 'parameter_values_id'=>$param_value_id])->hydrate(false)->toArray(); 
                                    //         if(!empty($check_syn_by_name)){
                                    //             //exit;
                                    //             //$err .= ($check_syn_by_name[0]['id']!=(int)$id)?'Name already exist in DB, ':'';
                                    //             $err .= count($check_syn_by_name) > 0? $svalue.' Name already exist in DB, ':'';
                                    //         }   
                                    //     }
                                    // }
                                   
                                    if(trim($err)!=''){ $error++; $err = rtrim($err,', ');}
										$sheetData[$k]['errors'] = $err;
										/** //Validating Data */
                                        /** Setting data array  */ 
                                        $getData = $this->SynonymValues->find('all')->select(['id','synonym_id'])->where(['parameter_id'=>$param_id, 'process_type_id'=>$ptype_id, 'parameter_values_id'=>$param_value_id])->hydrate(false)->toArray(); 
										if(!empty($getData)) {
                                            $Data_to_update[] = [
                                                'id'=>$getData[0]['synonym_id'],
                                                //'synonym_id' => $getData[0]['synonym_id'],
												'synonym_name' => $synonym_name,				
                                                'process_type_id' => $ptype_id,	
                                                'parameter_id' => $param_id,
                                                'parameter_value_id' => $param_value_id,
												'status'=> 0,
												'created_by'=> $current_user_id 
											];
                                        }
                                        else {
                                            $Data_to_insert[] = [
												'synonym_name' => $synonym_name,				
                                                'process_type_id' => $ptype_id,	
                                                'parameter_id' => $param_id,
                                                'parameter_value_id' => $param_value_id,
												'status'=> 0,
												'created_by'=> $current_user_id 
											];
                                        }

											
                                        //echo "<pre>";
                                        //print_r($Data_to_insert);
                                        //die();
										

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
                                              

										
                                                /** Soft Delete currently active records */

                                            $current_records = $this->Synonyms->find('list',['keyField' => 'id','valueField'=>'status'])->where(['status !=' => '1'])->hydrate(false)->toArray(); 
                                             
                                            if(count($current_records) > 0) {
                                                foreach($current_records as $k=>$v) {
                                                    $vv = array();
                                                    /** Saving single product */
                                                    $entity = $this->Synonyms->find('all')->where(['id'=>$k])->first();
                                                    $vv = [
                                                      'prev_status' => $v,
                                                      'modified_by' => $current_user_id,
                                                      'deleted_by_import_id' => $import_log_id,
                                                      'comments' => "deleted through import new sheet",
                                                      'modified' =>  date('Y-m-d H:i:s'),
                                                      'status' => '3'
                                                    ];
                                                   
                                                    $patched = $this->Synonyms->patchEntity($entity, $vv); 
                                                    $result = $this->Synonyms->save($patched); 

                                                    $modelArray = array('SynonymValues');
                                                    $historyData = $this->History->fetchHistoryData('Synonyms',$k,'id',$modelArray);
                                                    if($historyData){
                                                    //    print_r($historyData); exit;
                                                        $this->History->saveHistoryDatas($k,$historyData,'SynonymHistory','synonyms_id','synonym_values','','','SynonymValueHistory');
                                                    }
                                                }
                                            }
                                         /** //Soft Delete currently active records */
                                         	/** Adding new records */
											if(!empty($Data_to_insert)){
                                                foreach($Data_to_insert as $kk=>$vv){ 
                                                    $entity =  $this->Synonyms->newEntity(); 
                                                    $patched = $this->Synonyms->patchEntity($entity, $vv);
                                                    // echo "<pre>";
                                                    //print_r($vv);
                                                    // die();
                                                    $result = $this->Synonyms->save($patched);  
                                                    if($result){
                                                        $data_to_save = [];
                                                        // if( strpos($vv['name'], ',') !== false ) {
                                                        //     $nameArr = explode(',',$vv['name']);
                                                        // }
                                                        $nameArr = (strpos($vv['synonym_name'], ',') !== false ) ? explode(',',$vv['synonym_name']) : array($vv['synonym_name']);
                                                        //print_r($nameArr); 
                                                        $names= array();
                                                        if(!empty($nameArr)){
                                                            foreach($nameArr as $vvv) {
                                                                //echo $param_id;
                                                                $getName1 = $this->ProcessParameterValues->find('all')->select(['id'])->where(['parameter_value'=>trim($vvv), 'process_parameter_id'=>$vv['parameter_id']])->hydrate(false)->first();
                                                                array_push($names,$getName1['id']);
                                                            }
                                                            //exit;
                                                            $names = implode(',',$names);
                                                            $i=0;
                                                            foreach($nameArr as $name) {

                                                                $getName = $this->ProcessParameterValues->find('all')->select(['id'])->where(['parameter_value'=>trim($name), 'process_parameter_id'=>$vv['parameter_id'],'status !='=>2])->hydrate(false)->first();


                                                                $data_to_save[$i]['synonym_id'] = $result->id;
                                                                $data_to_save[$i]['parameter_id'] = $vv['parameter_id'];
                                                                $data_to_save[$i]['process_type_id'] = $vv['process_type_id'];
                                                                $data_to_save[$i]['parameter_values_id'] = $vv['parameter_value_id'];
                                                                $data_to_save[$i]['parameter_values_ids'] = $getName['id'];
                                                                $data_to_save[$i]['synonym_name'] = $names;
                                                                $data_to_save[$i]['import_log_id'] = $import_log_id;
                                                                $i++;    

                                                            }
                                                        }
                                                        //print_R($data_to_save);
                                                        $synonymVal = $this->SynonymValues->newEntities($data_to_save);
                                                        //echo "<pre>";
                                                        //print_r($synonymVal);
                                                        //die();
                                                        $this->SynonymValues->saveMany($synonymVal);
                                                        
                                                    }

                                                    $modelArray = array('SynonymValues');
                                                    $historyData = $this->History->fetchHistoryData('Synonyms',$result->id,'id',$modelArray);
                                                    if($historyData){
                                                    //    print_r($historyData); exit;
                                                        $this->History->saveHistoryDatas($result->id,$historyData,'SynonymHistory','synonyms_id','synonym_values','','','SynonymValueHistory');
                                                    }

                                                }
                                            }
											/** //Adding new records */

                                            /** Updating records */
											if(!empty($Data_to_update)){ 
                                           
                                                foreach($Data_to_update as $kk=>$vv){ 
                                                    //$entity =  $this->Synonyms->newEntity(); 
                                                    $entity =  $this->Synonyms->find('all')->where(['id'=>$vv['id']])->first();
                                                    $patched = $this->Synonyms->patchEntity($entity, $vv);
                                                    $result = $this->Synonyms->save($patched);  
                                                    if($result){
                                                        $data_to_save = [];
                                                        // if( strpos($vv['name'], ',') !== false ) {
                                                        //     $nameArr = explode(',',$vv['name']);
                                                        // }
                                                        $nameArr = (strpos($vv['synonym_name'], ',') !== false ) ? explode(',',$vv['synonym_name']) : array($vv['synonym_name']);
                                                        //print_r($nameArr); exit;
                                                        $names= array();
                                                        if(!empty($nameArr)){
                                                            foreach($nameArr as $vvv) {
                                                                $getName1 = $this->ProcessParameterValues->find('all')->select(['id'])->where(['parameter_value'=>trim($vvv), 'process_parameter_id'=>$param_id,'status !='=>2])->hydrate(false)->first();
                                                                //print_r($getName1); exit;
                                                                array_push($names,$getName1['id']);

                                                            }
                                                            $namess = implode(',',$names);
                                                           
                                                            $i=0;
                                                            foreach($nameArr as $name) {

                                                                $getName = $this->ProcessParameterValues->find('all')->select(['id'])->where(['parameter_value'=>trim($name), 'process_parameter_id'=>$param_id,'status !='=>2])->hydrate(false)->first();


                                                                $data_to_save[$i]['synonym_id'] = $result->id;
                                                                $data_to_save[$i]['parameter_id'] = $vv['parameter_id'];
                                                                $data_to_save[$i]['process_type_id'] = $vv['process_type_id'];
                                                                $data_to_save[$i]['parameter_values_id'] = $vv['parameter_value_id'];
                                                                $data_to_save[$i]['parameter_values_ids'] = $getName['id'];
                                                                $data_to_save[$i]['synonym_name'] = $namess;
                                                                $data_to_save[$i]['import_log_id'] = $import_log_id;
                                                                $i++;    

                                                            }
                                                        }
                                                        $synonymVal = $this->SynonymValues->newEntities($data_to_save);
                                                        $this->SynonymValues->saveMany($synonymVal);
                                                        
                                                    }

                                                    $modelArray = array('SynonymValues');
                                                    $historyData = $this->History->fetchHistoryData('Synonyms',$result->id,'id',$modelArray);
                                                    if($historyData){
                                                    //    print_r($historyData); exit;
                                                        $this->History->saveHistoryDatas($result->id,$historyData,'SynonymHistory','synonyms_id','synonym_values','','','SynonymValueHistory');
                                                    }

                                                }
                                            }
                                            $stmt = $connection->execute(
                                                'UPDATE bu SET 
                                                prev_status= status,
                                                modified_by = '.$current_user_id.', 
                                                deleted_by_import_id = '.$import_log_id.', 
                                                modified = "'.date('Y-m-d H:i:s').'", 
                                                status = "2" 
                                                where status = 3'
                                            ); 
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
        $template = '/Admin/Synonyms/Import/import_data';
        $this->render($template);
    }
        function importDataHistory(){
            $template = '/Admin/Synonyms/Import/import_data_history';
            $this->render($template);
        }

        function rollBackSheetData($ImportLogId){
        $current_user_id = $this->Auth->user('id'); 
        $this->loadModel('ImportLogs');
        $this->loadModel('Synonyms');
        $this->loadModel('SynonymHistory');
        if($this->view_only == 2){
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
            die;
        }
        $result = $this->ImportLogs->find()->update()->set([
                    'is_rolled_back' => 1,
                    'rolled_back_by' => $current_user_id,
                    'rolled_back_at' => date('Y-m-d H:i:s'),
                ])->where([
                    'id' => $ImportLogId
                ])->execute();
        $connection = ConnectionManager::get('default');         
        $current_records = $this->Synonyms->find('list',['keyField' => 'id','valueField'=>'status'])->where(['import_log_id' => $ImportLogId])->hydrate(false)->toArray(); 
           if(count($current_records) > 0) {
                foreach($current_records as $k=>$v) {
                    /** Saving single product */
                    $entity =  $this->Synonyms->find('all')->where(['id'=>$k])->first();
                     $vv = [
                    'prev_status' => $v,
                    'modified_by' => $current_user_id,
                    'import_log_id' => null,
                    'deleted_by_import_id' => null,
                    'comments' => "deleted through rollback",
                    'modified' =>  date('Y-m-d H:i:s'),
                    'status' => "1"
                ];
                    $patched = $this->Synonyms->patchEntity($entity, $vv); 
                    $result = $this->Synonyms->save($patched); 
                    
                    // Saving history
                    $modelArray = array('SynonymValues');
                        $historyData = $this->History->fetchHistoryData('Synonyms',$k,'id',$modelArray);
                        if($historyData){
                        //    print_r($historyData); exit;
                            $this->History->saveHistoryDatas($k,$historyData,'SynonymHistory','synonyms_id','synonym_values','','','SynonymValueHistory');
                    }
                     /** //Saving single product */
                }
            }
       
            $records = $this->SynonymHistory->find('list', ['keyField' => 'synonyms_id', 'valueField' => 'prev_status'])->where(['deleted_by_import_id' => $ImportLogId])->hydrate(false)->toArray();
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
            
            foreach($Data_to_update as $kk=>$vv){
            /** Saving single product */
            $entity =  $this->Synonyms->find('all')->where(['id'=>$vv['id']])->first();
            $patched = $this->Synonyms->patchEntity($entity, $vv); 
            $result = $this->Synonyms->save($patched); 
                // Saving history
                $modelArray = array('SynonymValues');
                        $historyData = $this->History->fetchHistoryData('Synonyms',$vv['id'],'id',$modelArray);
                        if($historyData){
                        //    print_r($historyData); exit;
                            $this->History->saveHistoryDatas($vv['id'],$historyData,'SynonymHistory','synonyms_id','synonym_values','','','SynonymValueHistory');
                    }
                /** //Saving single product */
            }
        }
        $this->Flash->success(__('Success!!! Selected sheet has been rolled back'));                
        return $this->redirect(['action' => 'importDataHistory']);                 
         
    }
        function viewImportDataHistory($ImportLogId){
        
        $this->loadModel('SynonymHistory');
         
        $condition['SynonymHistory.import_log_id'] = $ImportLogId;            
        $new_values = $this->SynonymHistory->find()->contain(['ProcessType','ProcessParameters','SynonymValueHistory' => function($q) {
                            return $q->contain(['ProcessParameterValues']);
                        }])->where($condition)->hydrate(false)->toArray(); 
            
        $condition = [];    
        $condition['SynonymHistory.deleted_by_import_id'] = $ImportLogId;            
        $old_values = $this->SynonymHistory->find()->contain(['ProcessType','ProcessParameters','SynonymValueHistory' => function($q) {
                            return $q->contain(['ProcessParameterValues']);
        }])->where($condition)->hydrate(false)->toArray();     
                         
        $this->set(compact('new_values','old_values')); 
        $template = '/Admin/Synonyms/Import/view_import_data_history';
        $this->render($template);
    }

     function sampleDataFile(){
         $header_data = [
            'Parameter Value (Required)',
            'Synonym (separeted by comma(,))',
            'Parameter Name (Required)',
            'Process Area (Required)'
        ];
        $this->export_sheet($header_data,'SynonymSampleTemplate');
        exit;
    }

    /** EOC-new import */
    function importHistory(){}

    function viewImportHistory($ImportLogId){
        $current_user_id = $this->Auth->user('id'); 
        $this->loadModel('SynonymHistory');
        $history_data = $this->SynonymHistory->find('all')
                        ->select([
                            'SynonymHistory.name',                            
                            'SynonymHistory.id',
                            'SynonymHistory.synonyms_id',
                            'SynonymHistory.parameter_id',
                            'SynonymHistory.process_type_id',

                            'new_records'=>"(select count(id) from synonym_history where synonyms_id = SynonymHistory.synonyms_id and id > SynonymHistory.id)"
                            ])->contain(['ProcessType','ProcessParameters','SynonymValueHistory' => function($q) {
                            return $q->contain(['ProcessParameterValues']);
                        }])                         
                        ->where(['SynonymHistory.import_log_id'=>$ImportLogId])->hydrate(false)->toArray();
                       // echo '<pre>';print_r($history_data); exit;
 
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
                         
        $this->set(compact('history_data')); 
    }

     function rollBackSheet($ImportLogId){
        $this->loadModel('SynonymHistory');
        if($this->view_only == 2){
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
            die;
        }
        $history_data = $this->SynonymHistory->find('all')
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
        $this->loadModel('SynonymHistory');
        $this->loadModel('SynonymValues');
        if($this->view_only == 2){
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
            die;
        }
        $current_record = $this->SynonymHistory->find('all')->where(['id'=>$h_id])->first(); 
        $last_record = $this->SynonymHistory->find('all')->contain(['SynonymValueHistory'])->where(['id <'=>$h_id,'synonyms_id'=>$current_record->synonyms_id])->order(['id'=>'desc'])->first(); 
        $historyId = (!empty($last_record)) ? $last_record['id'] : 0; 
        if(!empty($last_record)) {
            $process_param_history = $this->SynonymHistory->get($historyId, ['contain' => ['SynonymValueHistory']])->toArray();
        }   
     
        if($last_record){
            $data = [                      
                'name' => $last_record->name,
                'status'=> $last_record->status,
                'modified_by'=> $current_user_id,
                'modified'=> date('Y-m-d H:i:s'),
                'import_log_id'=> null 
            ];
            $sid = $last_record->synonyms_id;
        }else{  
            $data = [
                'status'=>1,
                'modified_by'=>$current_user_id,
                'modified'=>date('Y-m-d H:i:s'),
                'import_log_id'=> null
            ] ;
            $sid = $current_record->synonyms_id;                          
        }
      

        $mainDBrecord = $this->Synonyms->find('all')->where(['id'=>$current_record->synonyms_id])->first();
        if($mainDBrecord){
            $patched = $this->Synonyms->patchEntity($mainDBrecord, $data);                             
                
            $result = $this->Synonyms->save($patched);
            if($result){
              
                if($last_record){
                 $this->SynonymValues->deleteAll(['synonym_id' => $current_record->synonyms_id]);
                    $data_to_save = [];
                    // if( strpos($last_record->name, ',') !== false ) {
                    // $nameArr = explode(',',$last_record->name);
                    // }
                    $nameArr = (strpos($last_record->name, ',') !== false ) ? explode(',',$last_record->name) : array($last_record->name);
                    
                        if(!empty($nameArr)){
                            $i=0;
                            foreach($nameArr as $name) {
                                $data_to_save[$i]['synonym_id'] = $current_record->synonyms_id;
                                $data_to_save[$i]['parameter_id'] = $last_record->parameter_id;
                                $data_to_save[$i]['process_type_id'] = $last_record->process_type_id;
                                $data_to_save[$i]['parameter_values_id'] = $last_record['synonym_value_history'][0]['parameter_values_id'];
                                $data_to_save[$i]['synonym_name'] = $name;
                                $data_to_save[$i]['import_log_id'] = null;
                                $i++;    

                            }
                        }
                   
                        $synonymVal = $this->SynonymValues->newEntities($data_to_save);
                        $this->SynonymValues->saveMany($synonymVal);
                    } 
                        $modelArray = array('SynonymValues');
                        $historyData = $this->History->fetchHistoryData('Synonyms',$sid,'id',$modelArray);
                        if($historyData){
                        //    print_r($historyData); exit;
                            $this->History->saveHistoryDatas($sid,$historyData,'SynonymHistory','synonyms_id','synonym_values','','','SynonymValueHistory');
                    }

                
                    
                $recordUpdated++;
            }
        }
        return $recordUpdated;
    }

    function sampleFile(){
        $header_data = [
            'ID (If empty new record will be added)',
            'Parameter Value (Required)',
            'Synonym (separeted by comma(,))',
            'Parameter Name (Required)',
            'Process Area (Required)'
        ];
        $this->export_sheet($header_data,'SynonymSampleTemplate');
        exit;
    }

        function insert_process_param_value($param_id,$param_value,$user){
        $this->loadModel('ProcessParameterValues');
        $data = [
            'process_parameter_id'=>$param_id,
            'parameter_value'=>$param_value,
            'created_by'=>$user['id'],
            'organization'=>$user['business_unit'],
        ];
         
        $ProcessParameterValues = $this->ProcessParameterValues->newEntity();    
        $ProcessParameterValues = $this->ProcessParameterValues->patchEntity($ProcessParameterValues, $data);  
        $r = $this->ProcessParameterValues->save($ProcessParameterValues);
        if($r) {
        $all_process_param_value = $this->ProcessParameterValues->find('all')->select(['id','parameter_value'=>'lower(parameter_value)','process_parameter_id'])->where(['status !='=>2])->hydrate(false)->toArray();
        return [
            'param_value_id'=>$r->id,
            'all_process_param_value'=>$all_process_param_value,
        ];
        }
        else {
            return false;
        }
    }
    function checkParamValueExists($param_value_id,$id = null){
        $this->loadModel('SynonymValues');
        $data = $this->SynonymValues->find()->select(['synonym_id'])->contain(['Synonyms'])->where(['Synonyms.status' => 0,'SynonymValues.parameter_values_id' => $param_value_id])->hydrate(false)->first();
       // print_r($data);
        if(!empty($data)) {
            if($id) {
                if(in_array($id,$data)) {
                    return false;
                }
                else{
                    return true;
                }
            }
            else{
                return true;
            }
            
            
        }
    }  
    function updateSynonyms($ptype_id,$parameter_id,$param_value_id,$syno_names,$id=null){
        //echo $id; exit;
        $user = $this->request->session()->read('Auth.User');
        $userid = $user['id'];
        $this->loadModel('SynonymValues');
        $data = $this->SynonymValues->find()->select(['synonym_id'])->contain(['Synonyms'])->where(['Synonyms.status' => 0,'SynonymValues.parameter_values_id' => $param_value_id])->hydrate(false)->first();
        $synonym_id = $data['synonym_id'];
        $data_to_save = [];
        //$names = implode(',',$syno_names);
        //$names = rtrim($names,',');
        $synonym = $this->Synonyms->get($synonym_id, [
            'contain' => []
        ]);
        
        $data['modified_by'] = $userid;
        //$data['name'] = $synonym->name.','.$names;
        $synonym = $this->Synonyms->patchEntity($synonym, $data);
        //if ($this->Synonyms->delete($synonym)) {
        if ($this->Synonyms->save($synonym)) {
        if(!empty($syno_names)){
            $i=0;
            foreach($syno_names as $name) {
                $data_to_save[$i]['synonym_id'] = $synonym_id;
                $data_to_save[$i]['parameter_id'] = $parameter_id;
                $data_to_save[$i]['process_type_id'] = $ptype_id;
                $data_to_save[$i]['parameter_values_id'] = $param_value_id;
                $data_to_save[$i]['parameter_values_ids'] = $name;
                
                $i++;    

            }
            $synonymVal = $this->SynonymValues->newEntities($data_to_save);
             $this->SynonymValues->saveMany($synonymVal);
                $modelArray = array('SynonymValues');
                $historyData = $this->History->fetchHistoryData('Synonyms',$synonym_id,'id',$modelArray);
                if($historyData){
                //    print_r($historyData); exit;
                    $this->History->saveHistoryDatas($synonym_id,$historyData,'SynonymHistory','synonyms_id','synonym_values','','','SynonymValueHistory');
                }
                
               

               
            //echo "<pre>"; print_r( $data_to_save); exit;
            }  
        }
        //echo $id; exit;
        if($id){
            $synonym1 = $this->Synonyms->get($id, [
                'contain' => []
            ]);
            $data1['comments'] = 'deleted as parameter value is changed into another';
            $data1['modified_by'] = $userid;
            $data1['status'] = 1;
            $synonym1 = $this->Synonyms->patchEntity($synonym1, $data1);
            if($this->Synonyms->save($synonym1)){
               // exit;
            }
            //if ($this->Synonyms->delete($synonym)) {
        
        }
        $this->Flash->success(__('The synonym has been saved.'));
        return $this->redirect(['action' => 'index']);
    } 
    public function checkParamValue($id=null){
        $sid = $this->request->data(['sid']);
        $ptype = $this->request->data(['ptype']);
        $param = $this->request->data(['param']);
        $pvalue = $this->request->data(['pvalue']);
        $condition = array();
        if($id) {
            $condition['synonym_id !='] = $id;
        }
        $condition['Synonyms.status'] =  0;
        $condition['SynonymValues.process_type_id'] = $ptype;
        $condition['SynonymValues.parameter_id']  =  $param;
        $condition['SynonymValues.parameter_ids']  =  $sid;
        $condition['SynonymValues.parameter_values_id']  =  $pvalue;
        $this->loadModel('SynonymValues');
        $data = $this->SynonymValues->find()->select(['synonym_id'])->contain(['Synonyms'])->where($condition)->hydrate(false)->first();
        if(!empty($data)) {
            echo "exist";
        }
        else {
            echo "not exist";
        }
    }

    function updateSyn() {
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $user = $this->request->session()->read('Auth.User');
        $this->loadModel('SynonymValues');
        $this->loadModel('ProcessParameterValues');
        $id_array = array(123,124,125,126,127,128,129,130,131,132,133,134,135);
        $data = $this->SynonymValues->find()->where(['SynonymValues.synonym_id IN' => $id_array])->hydrate(false)->toArray();
        foreach($data as $val) {
            $syn_name = $val['synonym_name'];
            $pval = $this->ProcessParameterValues->find('all')->select(['id'])->where(['parameter_value'=>trim($val['synonym_name']),'ProcessParameterValues.status !='=>2,'ProcessParameterValues.process_parameter_id' => $val['parameter_id']])->hydrate(false)->first();
            if(!empty($pval)) {
                $updata['parameter_values_ids'] = $pval['id'];
            }
            else {
                $dataa = [
                    'process_parameter_id'=>$val['parameter_id'],
                    'parameter_value'=>$val['synonym_name'],
                    'created_by'=>$user['id'],
                    'organization'=>$user['business_unit'],
                ];
                
                $ProcessParameterValues = $this->ProcessParameterValues->newEntity();    
                $ProcessParameterValues = $this->ProcessParameterValues->patchEntity($ProcessParameterValues, $dataa);  
                $r = $this->ProcessParameterValues->save($ProcessParameterValues);
                if($r) {
                    $updata['parameter_values_ids'] = $r->id;
                }
            }
                $synonym = $this->SynonymValues->get($val['id']);
               // $conn = ConnectionManager::get('default');
               // $sql = "SELECT GROUP_CONCAT(parameter_values_ids) FROM synonym_values WHERE synonym_id = $val['synonym_name'];";
                // $idss = $this->SynonymValues->find('all')->select(['ids'=>'GROUP_CONCAT(parameter_values_ids)'])->where(['synonym_id'=>$val['synonym_id']])->hydrate(false)->first();
                // $updata['synonym_name'] = $idss['ids'];
                // print_r($updata); exit;
                $synonymVal = $this->SynonymValues->patchEntity($synonym,$updata);
                $this->SynonymValues->save($synonymVal);
        }
            foreach($data as $val1) {
            $synonym1 = $this->SynonymValues->get($val1['id']);
                // $conn = ConnectionManager::get('default');
               // $sql = "SELECT GROUP_CONCAT(parameter_values_ids) FROM synonym_values WHERE synonym_id = $val['synonym_name'];";
                 $idss = $this->SynonymValues->find('all')->select(['ids'=>'GROUP_CONCAT(parameter_values_ids)'])->where(['synonym_id'=>$val1['synonym_id']])->hydrate(false)->first();
                 $updata1['synonym_name'] = $idss['ids'];
                // print_r($updata); exit;
                $synonymVal1 = $this->SynonymValues->patchEntity($synonym1,$updata1);
                $this->SynonymValues->save($synonymVal1);
            }

    }
}
