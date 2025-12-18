<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * OrderHistory Model
 *
 * @property \App\Model\Table\OrdersTable|\Cake\ORM\Association\BelongsTo $Orders
 * @property \App\Model\Table\RequestsTable|\Cake\ORM\Association\BelongsTo $Requests
 * @property \App\Model\Table\UserSessionsTable|\Cake\ORM\Association\BelongsTo $UserSessions
 *
 * @method \App\Model\Entity\OrderHistory get($primaryKey, $options = [])
 * @method \App\Model\Entity\OrderHistory newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\OrderHistory[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\OrderHistory|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\OrderHistory patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\OrderHistory[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\OrderHistory findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class OrderHistoryTable extends Table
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

        $this->setTable('order_history');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');
        
        $this->hasMany('OrderDetailHistory', [
            'foreignKey' => 'order_id'
        ]);
        
        $this->belongsTo('RequiredDocumentHistory', [
            'foreignKey' => 'order_id'
        ]);
        
        $this->hasMany('OrderLotDetailHistory', [
            'foreignKey' => 'order_id'
        ]);
        
        $this->hasMany('WaferDetailHistory', [
            'foreignKey' => 'order_id'
        ]);

        $this->hasMany('OrderTagHistory', [
            'foreignKey' => 'order_id',
        ]);
        
        $this->belongsTo('Users', [
            'strategy' => 'select',
            'foreignKey' => 'created_by',
            'joinType' => 'INNER'
        ]);
        
        $this->belongsTo('OrdersLeft', [
            'strategy' => 'select',
            'propertyName' => 'orders',
            'className' => 'Orders',
            'foreignKey' => 'order_id',
            'joinType' => 'INNER'
        ]);
        
        $this->belongsTo('UsersLeft', [
            'strategy' => 'select',
            'propertyName' => 'user',
            'className' => 'Users',
            'foreignKey' => 'modified_by',
            'joinType' => 'LEFT'
        ]);
        
        $this->belongsTo('Users1', [
            'strategy' => 'select',
            'propertyName' => 'engineer',
            'className' => 'Users',
            'foreignKey' => 'engineer_in_charge',
            'joinType' => 'LEFT'
        ]);

        $this->belongsTo('WaferTypesLeft', [
            'strategy' => 'select',
            'propertyName' => 'WaferTypes',
            'className' => 'WaferTypes',
            'foreignKey' => 'wafer_type',
            'joinType' => 'LEFT'
        ]);
        $this->belongsTo('Sites', [
            'strategy' => 'select',
            'propertyName' => 'Sites',
            'className' => 'Sites',
            'foreignKey' => 'site_id',
            'joinType' => 'LEFT'
        ]);

        $this->belongsTo('Bu', [
            'strategy' => 'select',
            'propertyName' => 'Bu',
            'className' => 'Bu',
            'foreignKey' => 'bu_id',
            'joinType' => 'LEFT'
        ]);
        


//        $this->belongsTo('Requests', [
//            'foreignKey' => 'request_id',
//            'joinType' => 'INNER'
//        ]);
//        $this->belongsTo('UserSessions', [
//            'foreignKey' => 'user_session_id',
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
//        $rules->add($rules->existsIn(['request_id'], 'Requests'));
//        $rules->add($rules->existsIn(['user_session_id'], 'UserSessions'));
//
//        return $rules;
//    }
}
