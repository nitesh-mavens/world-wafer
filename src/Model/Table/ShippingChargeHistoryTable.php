<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ShippingChargeHistory Model
 *
 * @property \App\Model\Table\ShippingChargesTable|\Cake\ORM\Association\BelongsTo $ShippingCharges
 *
 * @method \App\Model\Entity\ShippingChargeHistory get($primaryKey, $options = [])
 * @method \App\Model\Entity\ShippingChargeHistory newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\ShippingChargeHistory[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\ShippingChargeHistory|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\ShippingChargeHistory patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\ShippingChargeHistory[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\ShippingChargeHistory findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class ShippingChargeHistoryTable extends Table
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

        $this->setTable('shipping_charge_history');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

//        $this->belongsTo('ShippingCharges', [
//            'foreignKey' => 'shipping_charge_id',
//            'joinType' => 'INNER'
//        ]);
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
//        $rules->add($rules->isUnique(['organization']));
//        $rules->add($rules->existsIn(['shipping_charge_id'], 'ShippingCharges'));
//
//        return $rules;
//    }
}
