<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ProcessParameterHistory Model
 *
 * @property \App\Model\Table\ProcessParametersTable|\Cake\ORM\Association\BelongsTo $ProcessParameters
 * @property \App\Model\Table\ProcessTypesTable|\Cake\ORM\Association\BelongsTo $ProcessTypes
 * @property \App\Model\Table\MeasurementTypesTable|\Cake\ORM\Association\BelongsTo $MeasurementTypes
 *
 * @method \App\Model\Entity\ProcessParameterHistory get($primaryKey, $options = [])
 * @method \App\Model\Entity\ProcessParameterHistory newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\ProcessParameterHistory[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\ProcessParameterHistory|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\ProcessParameterHistory patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\ProcessParameterHistory[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\ProcessParameterHistory findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class ProcessParameterHistoryTable extends Table
{

    /**
     * Initialize method
     *
     * @param array $config The configuration for the Table.
     * @return void
     */
    
    public static function defaultConnectionName()  
    {
        return 'default_history';
    }
    
    public function initialize(array $config)
    {
        parent::initialize($config);

        $this->setTable('process_parameter_history');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

//        $this->belongsTo('ProcessParameters', [
//            'foreignKey' => 'process_parameter_id',
//            'joinType' => 'INNER'
//        ]);
        $this->belongsTo('ProcessType', [
            'foreignKey' => 'process_type_id',
            'joinType' => 'INNER'
        ]);
//        $this->belongsTo('MeasurementTypes', [
//            'foreignKey' => 'measurement_type_id'
//        ]);

        $this->belongsTo('ProcessType1', [
            'strategy' => 'select',
            'propertyName' => 'ProcessType',
            'className' => 'ProcessType',
            'foreignKey' => 'process_type_id',
            'joinType' => 'LEFT'
        ]);
        $this->belongsTo('Sites', [
            'strategy' => 'select',
            'propertyName' => 'Sites',
            'className' => 'Sites',
            'foreignKey' => 'organization',
            'joinType' => 'LEFT'
        ]);
        $this->belongsTo('MeasurementType', [
            'strategy' => 'select',
            'propertyName' => 'MeasurementType',
            'className' => 'MeasurementType',
            'foreignKey' => 'measurement_type_id',
            'joinType' => 'LEFT'
        ]);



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
        
        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
//    public function buildRules(RulesChecker $rules)
//    {
//        $rules->add($rules->existsIn(['process_parameter_id'], 'ProcessParameters'));
//        $rules->add($rules->existsIn(['process_type_id'], 'ProcessTypes'));
//        $rules->add($rules->existsIn(['measurement_type_id'], 'MeasurementTypes'));
//
//        return $rules;
//    }
}
