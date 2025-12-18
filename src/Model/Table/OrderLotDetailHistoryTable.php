<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * OrderLotDetailHistory Model
 *
 * @property \App\Model\Table\OrdersTable|\Cake\ORM\Association\BelongsTo $Orders
 * @property \App\Model\Table\LotsTable|\Cake\ORM\Association\BelongsTo $Lots
 *
 * @method \App\Model\Entity\OrderLotDetailHistory get($primaryKey, $options = [])
 * @method \App\Model\Entity\OrderLotDetailHistory newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\OrderLotDetailHistory[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\OrderLotDetailHistory|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\OrderLotDetailHistory patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\OrderLotDetailHistory[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\OrderLotDetailHistory findOrCreate($search, callable $callback = null, $options = [])
 */
class OrderLotDetailHistoryTable extends Table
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

        $this->setTable('order_lot_detail_history');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

       $this->hasMany('OrderDetailHistory', [
           'foreignKey' => 'order_lot_details_id',
       ]);
       $this->hasMany('WaferDetailHistory', [
           'foreignKey' => 'order_lot_details_id',
       ]);
//        $this->belongsTo('Lots', [
//            'foreignKey' => 'lot_id',
//            'joinType' => 'INNER'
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

//        $validator
//            ->scalar('assigned_lotid')
//            ->maxLength('assigned_lotid', 255)
//            ->allowEmpty('assigned_lotid');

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
//        $rules->add($rules->existsIn(['order_id'], 'Orders'));
//        $rules->add($rules->existsIn(['lot_id'], 'Lots'));
//
//        return $rules;
//    }
}
