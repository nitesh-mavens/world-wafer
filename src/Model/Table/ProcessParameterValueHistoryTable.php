<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ProcessParameterValueHistory Model
 *
 * @property \App\Model\Table\ProcessParameterValuesTable|\Cake\ORM\Association\BelongsTo $ProcessParameterValues
 * @property \App\Model\Table\ProcessParametersTable|\Cake\ORM\Association\BelongsTo $ProcessParameters
 *
 * @method \App\Model\Entity\ProcessParameterValueHistory get($primaryKey, $options = [])
 * @method \App\Model\Entity\ProcessParameterValueHistory newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\ProcessParameterValueHistory[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\ProcessParameterValueHistory|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\ProcessParameterValueHistory patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\ProcessParameterValueHistory[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\ProcessParameterValueHistory findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class ProcessParameterValueHistoryTable extends Table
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

        $this->setTable('process_parameter_value_history');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('ProcessParameters', [
            'strategy' => 'select',
            'foreignKey' => 'process_parameter_id',
            'joinType' => 'INNER'
        ]);
        
//        $this->belongsTo('ProcessParameterValues', [
//            'foreignKey' => 'process_parameter_value_id',
//            'joinType' => 'INNER'
//        ]);
//        $this->belongsTo('ProcessParameters', [
//            'foreignKey' => 'process_parameter_id'
//        ]);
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
//        $rules->add($rules->existsIn(['process_parameter_value_id'], 'ProcessParameterValues'));
//        $rules->add($rules->existsIn(['process_parameter_id'], 'ProcessParameters'));
//
//        return $rules;
//    }
}
