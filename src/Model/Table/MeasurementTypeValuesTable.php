<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * MeasurementTypeValues Model
 *
 * @property \App\Model\Table\MeasurementTypesTable|\Cake\ORM\Association\BelongsTo $MeasurementTypes
 *
 * @method \App\Model\Entity\MeasurementTypeValue get($primaryKey, $options = [])
 * @method \App\Model\Entity\MeasurementTypeValue newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\MeasurementTypeValue[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\MeasurementTypeValue|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\MeasurementTypeValue patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\MeasurementTypeValue[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\MeasurementTypeValue findOrCreate($search, callable $callback = null, $options = [])
 */
class MeasurementTypeValuesTable extends Table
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

        $this->setTable('measurement_type_values');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->belongsTo('MeasurementType', [
            'foreignKey' => 'measurement_type_id',
            'joinType' => 'INNER'
        ]);
         $this->belongsTo('BusinessUnits', [
            'foreignKey' => 'organization',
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

        $validator
            ->scalar('measurement_unit')
            ->maxLength('measurement_unit', 256)
            ->requirePresence('measurement_unit', true)
            ->notEmpty('measurement_unit','Please enter measurement type unit!')
            ->add('measurement_unit','not-blank',['rule' => 'notBlank','message' => 'Please enter measurement type unit!']);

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
        $rules->add($rules->existsIn(['measurement_type_id'], 'MeasurementType'));

        return $rules;
    }
}
