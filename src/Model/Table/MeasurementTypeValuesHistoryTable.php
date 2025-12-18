<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * MeasurementTypeHistory Model
 *
 * @property \App\Model\Table\MeasurementTypesTable|\Cake\ORM\Association\BelongsTo $MeasurementTypes
 *
 * @method \App\Model\Entity\MeasurementTypeHistory get($primaryKey, $options = [])
 * @method \App\Model\Entity\MeasurementTypeHistory newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\MeasurementTypeHistory[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\MeasurementTypeHistory|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\MeasurementTypeHistory patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\MeasurementTypeHistory[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\MeasurementTypeHistory findOrCreate($search, callable $callback = null, $options = [])
 */
class MeasurementTypeValuesHistoryTable extends Table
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

        $this->setTable('measurement_type_values_history');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');


        $this->belongsTo('MeasurementTypesValues', [
            'strategy' => 'select',
            'foreignKey' => 'measurement_type_value_id',
            'joinType' => 'INNER'
        ]);

        $this->belongsTo('MeasurementTypes', [
            'strategy' => 'select',
            'foreignKey' => 'measurement_type_id',
            'joinType' => 'INNER'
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
//        $rules->add($rules->existsIn(['measurement_type_id'], 'MeasurementTypes'));
//
//        return $rules;
//    }
}
