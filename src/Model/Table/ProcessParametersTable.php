<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;
/**
 * ProcessParameters Model
 *
 * @property \App\Model\Table\ProcessTypesTable|\Cake\ORM\Association\BelongsTo $ProcessTypes
 * @property \App\Model\Table\ProcessParameterValuesTable|\Cake\ORM\Association\HasMany $ProcessParameterValues
 *
 * @method \App\Model\Entity\ProcessParameter get($primaryKey, $options = [])
 * @method \App\Model\Entity\ProcessParameter newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\ProcessParameter[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\ProcessParameter|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\ProcessParameter patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\ProcessParameter[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\ProcessParameter findOrCreate($search, callable $callback = null, $options = [])
 */

class ProcessParametersTable extends Table
{

    /**
     * Initialize method
     *
     * @param array $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config)
    {
        parent::initialize($config);

        $this->setTable('process_parameters');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');
        $this->belongsTo('ProcessType', [
            'foreignKey' => 'process_type_id',
            'joinType' => 'INNER'
        ]);
         $this->belongsTo('Users', [
            'foreignKey' => 'created_by',
            'joinType' => 'INNER'
        ]);
        $this->hasMany('ProcessParameterValues', [
            'foreignKey' => 'process_parameter_id',
            'sort' => ['FIELD'=> '(ProcessParameterValues.measurement_unit,"Å","nm","µm")','ProcessParameterValues.parameter_value'=> 'asc']
        ]);
        $this->belongsTo('MeasurementType', [
            'foreignKey' => 'measurement_type_id',
            'joinType' => 'LEFT'
        ]);
        $this->belongsTo('BusinessUnits', [
            'foreignKey' => 'organization',
            'joinType' => 'INNER'
        ]);
        
        $this->belongsTo('ProcessTypeLeft', [
            'className' => 'ProcessType',
            'foreignKey' => 'process_type_id',
            'joinType' => 'LEFT'
        ]);        
    }

    public function beforeFind($event, $query, $options, $primary) {
        $order = $query->clause('order');
        if ($order === null || !count($order)) {
            $query->order([$this->alias() . '.parameter_name' => 'ASC']);
            return $query;
        }
    }
    
    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator)
    {
        $validator
            ->integer('id')
            ->allowEmpty('id', 'create');

        $validator
            ->scalar('parameter_name')
            ->requirePresence('parameter_name', 'create')
            ->notEmpty('parameter_name','Process parameter name must be required!')
            ->add('parameter_name', 'not-blank', ['rule' => 'notBlank','message' => 'Process parameter name must be required!']);
        /*$validator
            ->scalar('description')
            ->requirePresence('description', 'create')
            ->notEmpty('description');

        $validator
            ->scalar('keywords')
            ->requirePresence('keywords', 'create')
            ->notEmpty('keywords');*/

        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules)
    {
        $rules->add($rules->existsIn(['process_type_id'], 'ProcessType'));

        return $rules;
    }
    
   public function getProcessParamsEdit($id) {
        $parameters = $this->processParamsEdit($id);
        $reci_params = $this->getRecipesParameters($id);
        $html = "";
        $i = 0;
        foreach ($parameters as $value) {
            $selected = (in_array($value['id'], $reci_params)) ? "checked" : null;
            $params_value = $this->processParamsValuesEdit($value['id']);
            $html .= '<div class="col-sm-10"><div class="col-sm-10">
                <input type="checkbox" class="select_parameter" name="parameter[]" ' . $selected . '  value="' . $value['id'] . '" >
                <label for="parameter">' . $value['parameter_name'] . '</label>
              </div><div class="col-sm-4">';
            if (count($params_value) > 0) {
                $html .= '<div class="col-lg-12 m-l-n chosen-select-main">
   <select name="parameter_value[]" multiple="multiple" class="chosen-select params_val" style="display: none;">';
          
                foreach ($params_value as $val) {
                    $valueid = $this->getRecipesParametersValues($id, $value['id']);
                       
                    if($valueid[0] != ""){  
                         $selected_value = (in_array($val['id'], $valueid)) ? "selected" : null;                
                    }
                    else
                    {
                        $selected_value = '';
                    }
                 
                    $html .= '<option ' . $selected_value . ' value=' . $value['id'] . ',' . $val['id'] . '>' . $val['parameter_value'] . '</option>';
                }
                $html .= '</select></div>';
            }
            $html .= '</div></div><script>$(".chosen-select").chosen({width: "100%"});</script>';
           $i++;
        }
        echo $html;
        die;
   }
  
    public function processParamsEdit($id = null) {
        //$id = 1;
        if (!empty($id)) {
       
            App::import('Model','Tools');
            $tool = new Tools();
            $tools = $tool->find('all', ['conditions' => ['Tools.id' => $id]])->first();
           // pr($tools); die;
            if (!empty($tools->process_type_id)) {
                $processParameter = $this->ProcessParameters->find('all')->where(['ProcessParameters.process_type_id =' => $tools->process_type_id]);
                return $processParameter->hydrate(false)->toArray();
                die;
            }
        }
    }
    
    public function getRecipesParameters($id = null) {
        //$this->loadModel('RecipeParameters');
        $this->RecipeParameters->function();
        $rec_params = $this->RecipeParameters->find('all', ['conditions' => ['RecipeParameters.recipe_id' => $id]]);
        $parameters = array();
        foreach ($rec_params as $value) {
            $parameters[] = $value->process_parameter_id;
        }
        return $parameters;
    }
}
