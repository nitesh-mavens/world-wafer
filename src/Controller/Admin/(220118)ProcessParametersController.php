<?php

namespace App\Controller\Admin;
use Cake\Core\Configure;
use Cake\Event\Event;
use App\Controller\AppController;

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
        'Custom'
    );
    
    public function initialize(){
        parent::initialize();
        $this->loadModel('BusinessUnits');
    }
    
    public function beforeFilter(Event $event) {
        parent::beforeFilter($event);
        $user = $this->request->session()->read('Auth.User');
        if (!in_array($user['user_role_id'], Configure::read('process_params_manage_access'))) {
            $this->redirect(['controller' => 'dashboard', 'action' => 'index']);
        }
    }

    public function index() {
        $this->loadModel('ProcessType');
        $users = $this->Auth->user();
        $user = $this->request->session()->read('Auth.User');
        $getstatus = array('0' => 'Active', '1' => 'Inactive');
      


        if(in_array($user['user_role_id'], Configure::read('super_admin_access'))){
            $condition = ['ProcessParameters.status !=' => 2];
            $ptypes = $this->ProcessType->find('all')->where(['ProcessType.status !=' => 2]);
        }else{
          $condition = ['ProcessParameters.status !=' => 2, 'ProcessParameters.organization' => $users['business_unit']]; 
          $ptypes = $this->ProcessType->find('all')->where(['ProcessType.status !=' => 2,'ProcessType.organization'=>$user['business_unit']]);
        }
        
        $processTypes = array();
        foreach ($ptypes as $key => $value) {
            $processTypes[$value['id']] = $value['process_type'];
        }

        if ($this->request->query('processtype')) {
            $searchprocesstype = $this->request->query('processtype');
            $condition['ProcessParameters.process_type_id'] = $searchprocesstype;
        }

        if ($this->request->query('status') || ($this->request->query('status') == '0')) {
            $searchstatus = $this->request->query('status');
            $condition['ProcessParameters.status'] = $searchstatus;
        }

        $this->paginate = [
            'limit' => 10,
            'contain' => ['ProcessType', 'Users','BusinessUnits'],
            'conditions' => $condition,
            'order' => ['ProcessParameters.id' => 'desc']
        ];


        $processParameters = $this->paginate($this->ProcessParameters);
        $this->set(compact('user','processParameters', 'processTypes', 'getstatus', 'searchprocesstype', 'searchstatus'));
        $this->set('_serialize', ['processParameters']);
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
            $processParameter = $this->ProcessParameters->patchEntity($processParameter, $this->request->getData());
            $processParameter->created_by = $userid;
            if($user['user_role_id'] != 5)
            {
                 $processParameter->organization = $user['business_unit'];
            }
            else
            {
                 $processParameter->organization = $this->request->data['organization'];
            }
            if ($this->ProcessParameters->save($processParameter)) {
                $this->Flash->success(__('The process parameter has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The process parameter could not be saved. Please, try again.'));
        }
        $processTypes = $this->ProcessParameters->ProcessType->find('all')->where(['ProcessType.status =' => 0,'ProcessType.organization' => $user['business_unit']]);

        $prcstype = array();
        foreach ($processTypes as $key => $value) {
            $prcstype[$value['id']] = $value['process_type'];
        }
        $this->loadModel('MeasurementType');
        $measurementTypes = $this->MeasurementType->find('list', ['keyField' => 'id','valueField'=>'measurement_type_name']);
        if (in_array($user['user_role_id'], Configure::read('organization_drop_access')))
        {
            $bu_abbr = $this->BusinessUnits->find('list',['keyField' => 'id','valueField'=>'name'])->where(['BusinessUnits.status'=>0]);          
            $bu_abbr = $bu_abbr->toArray(); 
        }
        $this->set(compact('measurementTypes','processParameter', 'prcstype','user','bu_abbr'));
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
            'contain' => []
        ]);
        
       // pr($processParameter); die;
        if ($this->request->is(['patch', 'post', 'put'])) {
            $processParameter = $this->ProcessParameters->patchEntity($processParameter, $this->request->getData());
           $processParameter->modified_by = $user['id'];
          if($user['user_role_id'] != 5)
            {
                 $processParameter->organization = $user['business_unit'];
            }
           else
            {
                 $processParameter->organization = $this->request->data['organization'];
            }
            if ($this->ProcessParameters->save($processParameter)) {
                $this->Flash->success(__('The process parameter has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The process parameter could not be saved. Please, try again.'));
        }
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
        $this->loadModel('MeasurementType');
        $measurementTypes = $this->MeasurementType->find('list', ['keyField' => 'id','valueField'=>'measurement_type_name']);
        $this->set(compact('measurementTypes','processParameter', 'prcstype','bu_abbr','user'));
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
        $processParameter = $this->ProcessParameters->get($id);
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
            $params_value = $this->processParamsValues($value['id']);
            
            //if (count($params_value) > 0) {
                $html .= '<div class="row"><div class="col-sm-6 dropdown-mrn-top">
                <input type="checkbox" class="select_parameter" name="parameter[]" value="' . $value['id'] . '">
                <label for="parameter">' . $value['parameter_name'] . '</label>
              </div><div class="col-sm-6">';
                $html .= '<div class="chosen-select-main dropdown-chosen params_val-main ">
   <select name="parameter_value[]" multiple="multiple" class="chosen-select params_val select_pp_values">';

                foreach ($params_value as $val) {
                    $html .= '<option value=' . $value['id'] . ',' . $val['id'] . '>' . $val['parameter_value'] . '</option>';
                }
                $html .= '</select><div class="paramsnewadd" style="display:none"><i class="fa fa-plus extraparams" data-attr="'.$value['id'].'" aria-hidden="true" title="Add New Parameters"></i></div><div class="appendtext"></div></div>';

                $html .= '</div></div><script>$(".chosen-select").chosen({width: "100%"});</script>';
            //}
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
    public function processParams($id = null) {
        $id = ($_POST['id']) ? $_POST['id'] : null;
        //$id = 1;
        if (!empty($id)) {
            $this->loadModel('Tools');
            $tools = $this->Tools->find('all', ['conditions' => ['Tools.id' => $id]])->first();
            if (!empty($tools->process_type_id)) {
                $processParameter = $this->ProcessParameters->find('all')->where(['ProcessParameters.process_type_id =' => $tools->process_type_id, 'ProcessParameters.status' => 0]);
                return $processParameter->hydrate(false)->toArray();
                die;
            }
        }
    }

    public function processParamsValues($id = null) {
        //$id = ($_POST['id']) ? $_POST['id'] : null;
        if (!empty($id)) {
            $this->loadModel('ProcessParameterValues');
            $params_value = $this->ProcessParameterValues->find('all', ['conditions' => ['ProcessParameterValues.process_parameter_id' => $id]]);
            return $params_value->hydrate(false)->toArray();
            die;
        }
    }

    
    public function ajaxGetProcessType() {
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        if (!empty($_POST['id'])) {
            $this->loadModel('ProcessType');
            $params_value = $this->ProcessType->find('all', ['conditions' => ['ProcessType.organization' => $_POST['id'],'ProcessType.status =' => 0]]);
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
            $html .= '<div class="row"><div class="col-sm-6 dropdown-mrn-top ">
                <input type="checkbox" class="select_parameter" name="parameter[]" ' . $selected . '  value="' . $value['id'] . '" >
                <label for="parameter">' . $value['parameter_name'] . '</label>
              </div><div class="col-sm-6">';
            if (count($params_value) > 0) {
                if($selected == "checked")  {  $display = "block"; } else { $display = "none"; }
                $html .= '<div class="chosen-select-main dropdown-chosen params_val-main" style="display:'.$display.'">
   <select name="parameter_value[]" multiple="multiple" class="chosen-select params_val select_pp_values">';

                foreach ($params_value as $val) {
                    $valueid = $this->getRecipesParametersValues($_POST['recipeid'], $value['id']);

                    if ($valueid[0] != "") {
                        $selected_value = (in_array($val['id'], $valueid)) ? "selected" : null;
                    } else {
                        $selected_value = '';
                    }

                    $html .= '<option ' . $selected_value . ' value=' . $value['id'] . ',' . $val['id'] . '>' . $val['parameter_value'] . '</option>';
                }
                $html .= '</select><div class="paramsnewadd"><i class="fa fa-plus extraparams" data-attr="'.$value['id'].'" aria-hidden="true" title="Add New Parameters"></i></div><div class="appendtext"></div></div>';
            }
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
        //$id = 1;
        if (!empty($id)) {
            $this->loadModel('Tools');
            $tools = $this->Tools->find('all', ['conditions' => ['Tools.id' => $id]])->first();
            if (!empty($tools->process_type_id)) {
                $processParameter = $this->ProcessParameters->find('all')->where(['ProcessParameters.process_type_id' => $tools->process_type_id,'ProcessParameters.status' => 0]);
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
            return $params_value->hydrate(false)->toArray();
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

}
