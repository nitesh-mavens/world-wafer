<?php

namespace App\Controller\Admin;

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

    public function index() {
        $this->paginate = [
            'limit' => 10,
            'contain' => ['ProcessType'],
            'conditions' => ['ProcessParameters.status !=' => 2],
           'order' => ['ProcessParameters.id' => 'desc']
        ];
        $processParameters = $this->paginate($this->ProcessParameters);
        $this->set(compact('processParameters'));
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
            'contain' => ['ProcessTypes', 'ProcessParameterValues']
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
        $userid = $this->Auth->user('id');
        $processParameter = $this->ProcessParameters->newEntity();
        if ($this->request->is('post')) {
            $processParameter = $this->ProcessParameters->patchEntity($processParameter, $this->request->getData());
            $processParameter->created_by = $userid;
            if ($this->ProcessParameters->save($processParameter)) {
                $this->Flash->success(__('The process parameter has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The process parameter could not be saved. Please, try again.'));
        }
        $processTypes = $this->ProcessParameters->ProcessType->find('all')->where(['ProcessType.status !=' => 2]);

        $prcstype = array();
        foreach ($processTypes as $key => $value) {
            $prcstype[$value['id']] = $value['process_type'];
        }
        $this->set(compact('processParameter', 'prcstype'));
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
        $processParameter = $this->ProcessParameters->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $processParameter = $this->ProcessParameters->patchEntity($processParameter, $this->request->getData());
              
            if ($this->ProcessParameters->save($processParameter)) {
                $this->Flash->success(__('The process parameter has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The process parameter could not be saved. Please, try again.'));
        }
        $processTypes = $this->ProcessParameters->ProcessType->find('all')->where(['ProcessType.status !=' => 2]);

        $prcstype = array();
        foreach ($processTypes as $key => $value) {
            $prcstype[$value['id']] = $value['process_type'];
        }
        $this->set(compact('processParameter', 'prcstype'));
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
        foreach ($parameters as $value) {
            $params_value = $this->processParamsValues($value['id']);
            $html .= '<div class="col-sm-10"><div class="col-sm-6">
                <input type="checkbox" class="select_parameter" name="parameter[]" value="' . $value['id'] . '">
                <label for="parameter">' . $value['parameter_name'] . '</label>
              </div><div class="col-sm-4">';
            if (count($params_value) > 0) {
                $html .= '<select name="parameter_value[]" class="params_val" style="display:none;"><option value="">Please Select</option>';
                foreach ($params_value as $val) {
                    $html .= '<option value=' . $value['id'] . ',' . $val['id'] . '>' . $val['parameter_value'] . '</option>';
                }
                $html .= '</select>';
            }
            $html .= '</div></div>';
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
                $processParameter = $this->ProcessParameters->find('all')->where(['ProcessParameters.process_type_id =' => $tools->process_type_id]);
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

    public function ajaxGetProcessParamsEdit() {
        $parameters = $this->processParamsEdit();
        $reci_params = $this->getRecipesParameters($_POST['recipeid']);


        $html = "";
        foreach ($parameters as $value) {
            $selected = (in_array($value['id'], $reci_params)) ? "checked" : null;
            $params_value = $this->processParamsValuesEdit($value['id']);
            $html .= '<div class="col-sm-10"><div class="col-sm-6">
                <input type="checkbox" class="select_parameter" name="parameter[]" ' . $selected . '  value="' . $value['id'] . '" >
                <label for="parameter">' . $value['parameter_name'] . '</label>
              </div><div class="col-sm-4">';
            if (count($params_value) > 0) {
                $html .= '<select name="parameter_value[]" class="params_val" style="display:none;"><option value="">Please Select</option>';
                foreach ($params_value as $val) {
                    $valueid = $this->getRecipesParametersValues($_POST['recipeid'], $value['id']);
                    $selected_value = ($valueid == $val['id']) ? "selected" : null;
                    $html .= '<option ' . $selected_value . ' value=' . $value['id'] . ',' . $val['id'] . '>' . $val['parameter_value'] . '</option>';
                }
                $html .= '</select>';
            }
            $html .= '</div></div>';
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
                $processParameter = $this->ProcessParameters->find('all')->where(['ProcessParameters.process_type_id =' => $tools->process_type_id]);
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
                    ['RecipeParameterValues.process_parameter_id' => $parameterid, 'RecipeParameterValues.recipe_id' => $recipeid]])->first();
        return (!empty($rec_params_val)) ? $rec_params_val->process_parameter_value_id : null;
    }

}
