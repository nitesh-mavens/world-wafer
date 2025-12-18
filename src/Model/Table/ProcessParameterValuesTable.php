<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ProcessParameterValues Model
 *
 * @property \App\Model\Table\ProcessParametersTable|\Cake\ORM\Association\BelongsTo $ProcessParameters
 *
 * @method \App\Model\Entity\ProcessParameterValue get($primaryKey, $options = [])
 * @method \App\Model\Entity\ProcessParameterValue newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\ProcessParameterValue[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\ProcessParameterValue|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\ProcessParameterValue patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\ProcessParameterValue[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\ProcessParameterValue findOrCreate($search, callable $callback = null, $options = [])
 */
class ProcessParameterValuesTable extends Table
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

        $this->setTable('process_parameter_values');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');
        $this->belongsTo('ProcessParameters', [
            'foreignKey' => 'process_parameter_id',
            'joinType' => 'INNER'
        ]);
        $this->belongsTo('ProcessParametersLeft', [
            'className' => 'ProcessParameters',
            'foreignKey' => 'process_parameter_id',
            'joinType' => 'LEFT'
        ]);
        $this->belongsTo('Users', [
            'foreignKey' => 'created_by',
            'joinType' => 'INNER'
        ]);
    
        $this->belongsTo('BusinessUnits', [
            'foreignKey' => 'organization',
            'joinType' => 'INNER'
        ]);
        $this->hasMany('RecipeParameterValues', [
            'foreignKey' => 'process_parameter_value_id',
            'joinType' => 'INNER'
        ]);
        
        $this->hasMany('SynonymValues', [
            'foreignKey' => 'parameter_values_id',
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
//        $validator
//            ->scalar('ptype')
//            ->requirePresence('ptype','create')
//            ->notEmpty('ptype');
        $validator
            ->scalar('process_parameter_id')
            ->requirePresence('process_parameter_id','create')
            ->notEmpty('process_parameter_id');
        $validator
            ->scalar('parameter_value')
            ->requirePresence('parameter_value','create')
            ->notEmpty('parameter_value');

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
        $rules->add($rules->existsIn(['process_parameter_id'], 'ProcessParameters'));

        return $rules;
    }
}
