<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;
use Cake\Core\Configure;
use Cake\Datasource\ConnectionManager;
/**
 * Tools Model
 *
 * @property \App\Model\Table\ProcessTypesTable|\Cake\ORM\Association\BelongsTo $ProcessTypes
 * @property \App\Model\Table\HexesTable|\Cake\ORM\Association\BelongsTo $Hexes
 * @property \App\Model\Table\BusinessUnitsTable|\Cake\ORM\Association\BelongsTo $BusinessUnits
 *
 * @method \App\Model\Entity\Tool get($primaryKey, $options = [])
 * @method \App\Model\Entity\Tool newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\Tool[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Tool|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Tool patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Tool[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\Tool findOrCreate($search, callable $callback = null, $options = [])
 */
class ToolsTable extends Table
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

        $this->setTable('tools');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');
        $this->addBehavior('Timestamp');
        $this->belongsTo('ProcessType', [
            'foreignKey' => 'process_type_id',
            'joinType' => 'INNER'
        ]);
        $this->belongsTo('BusinessUnits', [
            'foreignKey' => 'business_unit_id',
            'joinType' => 'INNER'
        ]);
        $this->belongsTo('Departments', [
            'propertyName' => 'Departments',
            'foreignKey' => 'department_id',
            'joinType' => 'LEFT'
        ]);
        $this->belongsTo('ToolsArea', [
            'foreignKey' => 'area',
            'joinType' => 'INNER'
        ]);
        $this->belongsTo('Sites', [
            'foreignKey' => 'site_id',
            'joinType' => 'INNER'
        ]);
        $this->hasMany('RecipeGroupRelations', [
            'foreignKey' => 'tool_id'
        ]);
        
        $this->hasMany('ToolEquivalentIds', [
            'foreignKey' => 'tools_id'
        ]);

        $this->hasMany('ToolTags', [
            'foreignKey' => 'tool_id'
        ]);
    }

    public function beforeFind($event, $query, $options, $primary) {
        $order = $query->clause('order');
        if ($order === null || !count($order)) {
            $query->order([$this->alias() . '.tool_name' => 'ASC']);
            return $query;
        }
    }
    
    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationCreate(Validator $validator)
    {
        $japan_id = Configure::read('japan_id');
        $imec_id = Configure::read('imec_id');
        $validator
            ->integer('id')
            ->allowEmpty('id', 'create');

        $validator
            //->scalar('tool_manufacturer')
            //->requirePresence('tool_manufacturer', 'create')
            //->notEmpty('tool_manufacturer','Tool manufacturer must be required!')
            ->add('tool_manufacturer', 'not-blank', ['rule' => function($value, $context) use ($imec_id){
                if($imec_id){                   
                    if(!in_array($context['data']['site_id'], $imec_id)){
                        if(trim($value) == ""){
                            return false;
                        }else{
                            return true;
                        }
                    }else{
                        return true;
                    }
                }
            },'message' => 'Tool manufacturer must be requddred!'])
            ->allowEmpty('tool_manufacturer', function ($context) use ($imec_id){
                if($imec_id){
                    if(in_array($context['data']['site_id'], $imec_id)){
                        return true;
                    }
                }
                //return $context['data']['wafer_provided_by'] === '0' || $context['data']['site_id'] === $japan_id[0];
            },'Hex Id must be required...!');
        $validator
            ->scalar('tool_name')
            ->requirePresence('tool_name', 'create')
            ->notEmpty('tool_name','Tool name must be required!')
            ->add('tool_name', 'not-blank', ['rule' => 'notBlank','message' => 'Tool name must be required!']);
        
 
        $validator
            //->scalar('hex_id')
            //->requirePresence('hex_id', 'create', 'Hex Id must be required...!')
            ->add('hex_id', 'not-blank', ['rule' => function ($value, $context) use ($japan_id){
                if($japan_id){
                    if(!in_array($context['data']['site_id'], $japan_id)){
                        if(trim($value) == ""){
                            return false;
                        }else{
                            return true;
                        }
                    }else{
                        return true;
                    }
                }
            },'message' => 'Hex Id must be required...!'])
            ->allowEmpty('hex_id', function ($context) use ($japan_id,$imec_id){
                if($japan_id){
                    if(in_array($context['data']['site_id'], $japan_id) || in_array($context['data']['site_id'], $imec_id)){
                        return true;
                    }
                }
                //return $context['data']['wafer_provided_by'] === '0' || $context['data']['site_id'] === $japan_id[0];
            },'Hex Id must be required...!')
            ->add('hex_id', 'custom', [
                    'rule' => function ($value, $context) use ($japan_id) {
//                        if (!in_array($context['data']['site_id'], $japan_id)) { 
//                            $values = array($context['data']['hex_id']); 
//                        } else { 
//                            $values = array(); 
//                        }
                        $toolid = ''; 
                        $data = $this->getUniqueHexId($value, $toolid);
                        return (!empty($data)) ? false : true;
                    },
                    'message' => __('Hex Id is already exist.')
                ]
            );    
                
//            ->add('hex_id',[
//                    'unique' => [
//                          'rule' =>  ['validateUnique', ['scope' => 'hex_id']],
//                          'provider' => 'table',
//                          'message' => 'Hex Id is already exist.'
//                    ],
//                ]
//            )
            //->notEmpty('hex_id','Hex Id must be required...!');
        

        $validator
            ->scalar('area')
            ->requirePresence('area', 'create')
            ->notEmpty('area','Tool area must be required!');

        /*$validator
            ->scalar('application')
            ->requirePresence('application', 'create')
            ->notEmpty('application');*/

        $validator
            ->scalar('tool_type')
            ->requirePresence('tool_type', 'create')
            ->notEmpty('tool_type','Tool type must be required!');
       
        
//        $validator
//            ->scalar('business_unit_id')
//            ->requirePresence('business_unit_id', 'create')
//            ->notEmpty('business_unit_id','Business unit must be required!');
                               

        $validator
            ->decimal('cost')
            ->requirePresence('cost', 'create')
            ->notEmpty('cost','Tool cost must be required!');
        
        $validator
            //->scalar('tool_owner')
            //->requirePresence('tool_owner', 'create')
            //->notEmpty('tool_owner','Tool owner must be required!')
            ->add('tool_owner', 'not-blank', ['rule' => 'notBlank','message' => 'Tool owner must be required!'])
            ->allowEmpty('tool_owner', function ($context) use ($imec_id){
                if($imec_id){
                    if(in_array($context['data']['site_id'], $imec_id)){
                        return true;
                    }
                }
                //return $context['data']['wafer_provided_by'] === '0' || $context['data']['site_id'] === $japan_id[0];
            },'Tool owner must be required!');
//        $validator
//            ->scalar('tool_owner_email')
//            ->requirePresence('tool_owner_email', 'create')
//            ->notEmpty('tool_owner_email','Tool owner email must be required!')
//            ->add('tool_owner_email', 'validFormat', ['rule' => 'email','message' => 'E-mail must be valid']);            
//        $validator
//            ->scalar('processing_time')
//            ->requirePresence('processing_time', 'create')
//            ->notEmpty('processing_time','Processing time must be required!');

//        $validator
//            ->scalar('wait_time')
//            ->requirePresence('wait_time', 'create')
//            ->notEmpty('wait_time','Wait time must be required!');


        return $validator;
    }
    
    
    public function validationEdit(Validator $validator)
    {
        $japan_id = Configure::read('japan_id');
        $imec_id = Configure::read('imec_id');
        $validator
            //->scalar('tool_manufacturer')
            //->requirePresence('tool_manufacturer', 'create')
            //->notEmpty('tool_manufacturer','Tool manufacturer must be required!')
            ->add('tool_manufacturer', 'not-blank', ['rule' => function($value, $context) use ($imec_id){
                if($imec_id){                   
                    if(!in_array($context['data']['site_id'], $imec_id)){
                        if(trim($value) == ""){
                            return false;
                        }else{
                            return true;
                        }
                    }else{
                        return true;
                    }
                }
            },'message' => 'Tool manufacturer must be requddred!'])
            ->allowEmpty('tool_manufacturer', function ($context) use ($imec_id){
                if($imec_id){
                    if(in_array($context['data']['site_id'], $imec_id)){
                        return true;
                    }
                }
                //return $context['data']['wafer_provided_by'] === '0' || $context['data']['site_id'] === $japan_id[0];
            },'Hex Id must be required...!');
            //->add('tool_manufacturer', 'not-blank', ['rule' => 'notBlank','message' => 'Tool manufacturer must be required!']);
        
        $validator
            ->add('hex_id', 'not-blank', ['rule' => function ($value, $context) use ($japan_id){
                if($japan_id){
                    if(!in_array($context['data']['site_id'], $japan_id)){
                        if(trim($value) == ""){
                            return false;
                        }else{
                            return true;
                        }
                    }else{
                        return true;
                    }
                }
            },'message' => 'Hex Id must be required...!'])
            ->allowEmpty('hex_id', function ($context) use ($japan_id,$imec_id){
                if($japan_id){
                    if(in_array($context['data']['site_id'], $japan_id) || in_array($context['data']['site_id'], $imec_id)){
                        return true;
                    }
                }
            },'Hex Id must be required...!')
            ->add('hex_id', 'custom', [
                    'rule' => function ($value, $context) use ($japan_id) {
                        $toolid = $context['data']['id'];
                        $data = $this->getUniqueHexId($value, $toolid);
                        return (!empty($data)) ? false : true;
                    },
                    'message' => __('Hex Id is already exist.')
                ]
            );
        $validator
            ->scalar('tool_name')
            ->requirePresence('tool_name', 'create')
            ->notEmpty('tool_name','Tool name must be required!')
            ->add('tool_name', 'not-blank', ['rule' => 'notBlank','message' => 'Tool name must be required!']);
        
        $validator
            ->scalar('process_type_id')
            ->requirePresence('process_type_id', 'create')
            ->notEmpty('process_type_id','Process Area must be required!');
        

        $validator
            ->scalar('area')
            ->requirePresence('area', 'create')
            ->notEmpty('area','Tool area must be required!');

        $validator
            ->scalar('tool_type')
            ->requirePresence('tool_type', 'create')
            ->notEmpty('tool_type','Tool type must be required!');
       

        $validator
            ->decimal('cost')
            ->requirePresence('cost', 'create')
            ->notEmpty('cost','Tool cost must be required!');
       
       
        
//        $validator
//            ->scalar('business_unit_id')
//            ->requirePresence('business_unit_id', 'create')
//            ->notEmpty('business_unit_id','Business unit must be required!');
        
        $validator
            //->scalar('tool_owner')
            //->requirePresence('tool_owner', 'create')
            //->notEmpty('tool_owner','Tool owner must be required!')
            ->add('tool_owner', 'not-blank', ['rule' => 'notBlank','message' => 'Tool owner must be required!'])
            ->allowEmpty('tool_owner', function ($context) use ($imec_id){
                if($imec_id){
                    if(in_array($context['data']['site_id'], $imec_id)){
                        return true;
                    }
                }
                //return $context['data']['wafer_provided_by'] === '0' || $context['data']['site_id'] === $japan_id[0];
            },'Tool owner must be required!');
        
//        $validator
//            ->scalar('tool_owner_email')
//            ->requirePresence('tool_owner_email', 'create')
//            ->notEmpty('tool_owner_email','Tool owner email must be required!')
//            ->add('tool_owner_email', 'validFormat', ['rule' => 'email','message' => 'E-mail must be valid']);

//        $validator
//            ->scalar('processing_time')
//            ->requirePresence('processing_time', 'create')
//            ->notEmpty('processing_time','Processing time must be required!');

//        $validator
//            ->scalar('wait_time')
//            ->requirePresence('wait_time', 'create')
//            ->notEmpty('wait_time','Wait time must be required!');


        return $validator;
    }
    
    
    public function validationStatus(Validator $validator)
    {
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
        //$rules->add($rules->existsIn(['process_type_id'], 'ProcessType'));

        return $rules;
    }
    
    public function getUniqueHexId($hexId = null, $toolid = null) {
        $conn = ConnectionManager::get('default');
        if($toolid){
            $query = "SELECT * FROM tools where hex_id = '{$hexId}' and id != '{$toolid}' and status != '2'" ;
        }else{
            $query = "SELECT * FROM tools where hex_id = '{$hexId}'and status != '2'";
        }
        
        $stmt = $conn->execute($query);
        return $results = $stmt ->fetchAll('assoc');
        
    }
}
