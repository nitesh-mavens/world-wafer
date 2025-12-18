<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Orders Model
 *
 * @property \App\Model\Table\RequestsTable|\Cake\ORM\Association\BelongsTo $Requests
 * @property \App\Model\Table\OrderDetailsTable|\Cake\ORM\Association\HasMany $OrderDetails
 * @property \App\Model\Table\OrderLotDetailsTable|\Cake\ORM\Association\HasMany $OrderLotDetails
 * @property \App\Model\Table\WaferDetailsTable|\Cake\ORM\Association\HasMany $WaferDetails
 *
 * @method \App\Model\Entity\Order get($primaryKey, $options = [])
 * @method \App\Model\Entity\Order newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\Order[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Order|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Order patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Order[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\Order findOrCreate($search, callable $callback = null, $options = [])
 */
class OrderStatusDocumentsTable extends Table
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

        $this->setTable('orderstatusdocuments');
        $this->setPrimaryKey('id');
        $this->belongsTo('Users', [
            'foreignKey' => 'documentupdatedby_id',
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
            ->integer('wafer_count')
            ->requirePresence('wafer_count', 'create')
            ->notEmpty('wafer_count');

        $validator
            ->scalar('program')
            ->requirePresence('program', 'create')
            ->notEmpty('program');

        $validator
            ->scalar('project')
            ->requirePresence('project', 'create')
            ->notEmpty('project');

        $validator
            ->scalar('priority_class')
            ->allowEmpty('priority_class');

        $validator
            ->scalar('internal_priority')
            ->allowEmpty('internal_priority');

        $validator
            ->scalar('external_priority')
            ->allowEmpty('external_priority');

        $validator
            ->scalar('coat_check')
            ->allowEmpty('coat_check');

        $validator
            ->scalar('route')
            ->allowEmpty('route');

        $validator
            ->scalar('status')
            ->allowEmpty('status');

        $validator
            ->integer('engineer_in_charge')
            ->allowEmpty('engineer_in_charge');

        $validator
            ->scalar('wafer_type')
            ->allowEmpty('wafer_type');

        $validator
            ->allowEmpty('witness_wafer');

        $validator
            ->date('wafer_ship_date')
            ->allowEmpty('wafer_ship_date');

        $validator
            ->date('processing_start_date')
            ->allowEmpty('processing_start_date');

        $validator
            ->date('processing_complete_date')
            ->allowEmpty('processing_complete_date');

        $validator
            ->allowEmpty('po_recived');

        $validator
            ->allowEmpty('financial_asset_flag');

        $validator
            ->allowEmpty('profit_asset_flag');

        $validator
            ->allowEmpty('expidite_flag');

        $validator
            ->scalar('confidential_level')
            ->requirePresence('confidential_level', 'create')
            ->notEmpty('confidential_level');

        $validator
            ->integer('wafer_provided_by')
            ->allowEmpty('wafer_provided_by');

        $validator
            ->allowEmpty('shipping_flag');

        $validator
            ->allowEmpty('completed_flag');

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

        return $rules;
    }
}
