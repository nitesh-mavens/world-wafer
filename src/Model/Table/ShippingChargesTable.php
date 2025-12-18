<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ShippingCharges Model
 *
 * @method \App\Model\Entity\ShippingCharge get($primaryKey, $options = [])
 * @method \App\Model\Entity\ShippingCharge newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\ShippingCharge[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\ShippingCharge|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\ShippingCharge patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\ShippingCharge[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\ShippingCharge findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class ShippingChargesTable extends Table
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

        $this->setTable('shipping_charges');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');
        $this->belongsTo('BusinessUnits', [
            'foreignKey' => 'organization',
            'joinType' => 'INNER',
            'propertyName' => 'organization'
        ]);
      $this->belongsTo('Users', [
            'foreignKey' => 'created_by',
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
            ->decimal('charge')
            ->requirePresence('charge', 'create')
            ->notEmpty('charge');

        return $validator;
    }
}
