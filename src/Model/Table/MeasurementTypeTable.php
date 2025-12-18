<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * MeasurementType Model
 *
 * @property \App\Model\Table\MeasurementTypeValuesTable|\Cake\ORM\Association\HasMany $MeasurementTypeValues
 *
 * @method \App\Model\Entity\MeasurementType get($primaryKey, $options = [])
 * @method \App\Model\Entity\MeasurementType newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\MeasurementType[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\MeasurementType|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\MeasurementType patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\MeasurementType[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\MeasurementType findOrCreate($search, callable $callback = null, $options = [])
 */
class MeasurementTypeTable extends Table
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

        $this->setTable('measurement_type');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->hasMany('MeasurementTypeValues', [
            'foreignKey' => 'measurement_type_id'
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
            ->scalar('measurement_type_name')
            ->maxLength('measurement_type_name', 256)
            ->requirePresence('measurement_type_name', 'create')
            ->notEmpty('measurement_type_name','Please enter measurment type name!')
            ->add('measurement_type_name','not-blank', ['rule' => 'notBlank','message' => 'Please enter measurment type name!']);            
        return $validator;
    }
}
