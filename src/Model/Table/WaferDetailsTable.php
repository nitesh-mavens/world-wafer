<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * WaferDetails Model
 *
 * @property \App\Model\Table\OrderLotDetailsTable|\Cake\ORM\Association\BelongsTo $OrderLotDetails
 * @property \App\Model\Table\OrdersTable|\Cake\ORM\Association\BelongsTo $Orders
 * @property \App\Model\Table\WafersTable|\Cake\ORM\Association\BelongsTo $Wafers
 *
 * @method \App\Model\Entity\WaferDetail get($primaryKey, $options = [])
 * @method \App\Model\Entity\WaferDetail newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\WaferDetail[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\WaferDetail|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\WaferDetail patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\WaferDetail[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\WaferDetail findOrCreate($search, callable $callback = null, $options = [])
 */
class WaferDetailsTable extends Table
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

        $this->setTable('wafer_details');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->belongsTo('OrderLotDetails', [
            'foreignKey' => 'order_lot_details_id',
            'joinType' => 'INNER'
        ]);
        $this->belongsTo('Orders', [
            'foreignKey' => 'order_id',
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
    public function buildRules(RulesChecker $rules)
    {
        $rules->add($rules->existsIn(['order_lot_details_id'], 'OrderLotDetails'));
        $rules->add($rules->existsIn(['order_id'], 'Orders'));

        return $rules;
    }
}
