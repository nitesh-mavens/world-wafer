<?php
namespace App\Model\Table;

use Cake\Core\Configure;
use Cake\Network\Session;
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
class OrdersTable extends Table
{
    public $recursive = -1;
    /**
     * Initialize method
     *
     * @param array $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config)
    {
        parent::initialize($config);

        $this->setTable('orders');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        
        $this->hasMany('OrderDetails', [
            'foreignKey' => 'order_id'
        ]);
        
        $this->hasMany('OrderDetailsNew', [
            'propertyName' => 'recipecount',
            'className' => 'OrderDetails',
            'foreignKey' => 'order_id',
        ]);
        
        $this->hasMany('OrderLotDetails', [
            'foreignKey' => 'order_id'
        ]);
        
        $this->hasMany('RecipeGroups', [
            'foreignKey' => 'order_id'
        ]);
        
        $this->hasMany('Messages', [            
            'foreignKey' => 'order_id'            
        ]);
        
        $this->hasMany('WaferDetails', [
            'foreignKey' => 'order_id'
        ]);
        
        $this->hasMany('RequiredDocuments', [
            'foreignKey' => 'order_id'
        ]);
        
        $this->hasMany('OrderNotes', [
            'foreignKey' => 'order_id'
        ]);
        
        $this->hasMany('OrderHistory', [
            'strategy' => 'select',
            'foreignKey' => 'order_id',
            'joinType' => 'INNER'
        ]);
        
        $this->hasMany('OrderHistoryNew', [
            'propertyName' => 'order_history_new',
            'className' => 'OrderHistory',
            'strategy' => 'select',
            'foreignKey' => 'order_id',
            'joinType' => 'INNER'
        ]);
        
        $this->hasMany('OrderHistoryVerCount', [
            'propertyName' => 'order_history_ver_count',
            'className' => 'OrderHistory',
            'strategy' => 'select',
            'foreignKey' => 'order_id',
            'joinType' => 'INNER'
        ]);

        /*$this->hasMany('OrderHistoryStatusTime', [
            'propertyName' => 'order_history_status_time',
            'className' => 'OrderHistory',
            'strategy' => 'select',
            'foreignKey' => 'order_id',
            'joinType' => 'INNER'
        ]);*/
        
        $this->hasMany('OrderHistoryToVerCount', [
            'propertyName' => 'order_history_tover_count',
            'className' => 'OrderHistory',
            'strategy' => 'select',
            'foreignKey' => 'order_id',
            'joinType' => 'INNER'
        ]);
        
        $this->belongsTo('Users', [
            'foreignKey' => 'created_by',
            'joinType' => 'INNER'
        ]);
        $this->belongsTo('Sites', [
            'foreignKey' => 'site_id',
            'joinType' => 'INNER'
        ]);
        $this->belongsTo('OrderTransportStatus', [
            'foreignKey' => 'status_of_current_site_id',
            'joinType' => 'LEFT'
        ]);
        $this->belongsTo('UsersLeft', [
            'propertyName' => 'engineer',
            'className' => 'Users',
            'foreignKey' => 'engineer_in_charge',
            'joinType' => 'LEFT'
        ]);
        $this->belongsTo('WaferTypes', [
            'foreignKey' => 'wafer_type',
            'joinType' => 'INNER',
            'propertyName' => 'wafer_type'
        ]);
        $this->belongsTo('WaferTypesLeft', [
            'propertyName' => 'WaferTypes',
            'className' => 'WaferTypes',
            'foreignKey' => 'wafer_type',
            'joinType' => 'LEFT'
        ]);
        $this->belongsTo('Bu', [
            'propertyName' => 'Bu',
            'className' => 'Bu',
            'foreignKey' => 'bu_id',
            'joinType' => 'LEFT'
        ]);
        $this->belongsTo('OrderStatusDocuments', [
            'foreignKey' => 'order_id',
            'joinType' => 'INNER'
        ]);
        $this->belongsTo('BusinessUnits', [
            'foreignKey' => 'wafer_provided_by',
            'joinType' => 'INNER'
        ]);
        $this->belongsTo('BusinessUnitsLeft', [
            'propertyName' => 'BusinessUnits',
            'className' => 'BusinessUnits',
            'foreignKey' => 'wafer_provided_by',
            'joinType' => 'LEFT'
        ]);
        $this->belongsTo('DepartmentsLeft', [
            'propertyName' => 'Departments',
            'className' => 'Departments',
            'foreignKey' => 'department',
            'joinType' => 'LEFT'
        ]);

        $this->hasMany('OrderRequestIds', [
            'foreignKey' => 'order_id'
        ]);    

        $this->hasMany('OrderTags', [
            'foreignKey' => 'order_id'
        ]);    
        $this->hasMany('PrLotRequests', [
            'foreignKey' => 'order_id'
        ]);
        $this->belongsTo('OrderDuplicateId', [
            
            'foreignKey' => 'duplicate_order_id',
            'targetForeignKey' => 'id',
            'joinType' => 'LEFT',
            'className' => 'Orders'
        ]);
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */   

    public function validationCreate(Validator $validator)
    {
        $japan_id = Configure::read('japan_id');
        $validator
            ->integer('wafer_count')
            ->requirePresence('wafer_count', 'create')
            ->notEmpty('wafer_count');

        $validator
            ->scalar('program')
            ->requirePresence('program')
            ->notEmpty('program','Please insert order title.')
            ->add('program','not-blank',['rule' => 'notBlank','message' => 'Please insert order title.']);
            
        $validator
        ->scalar('bu_id')
        ->requirePresence('bu_id')
        ->notEmpty('bu_id', 'Please select a business unit.');

        $validator
        ->scalar('program')
        ->requirePresence('program')
        ->notEmpty('program','Please insert order title.')
        ->add('program','not-blank',['rule' => 'notBlank','message' => 'Please insert order title.']);
        $validator
            ->requirePresence('project_number', 'create')
            ->allowEmpty('project_number', function ($context) use ($japan_id){
                if($japan_id){
                    if(!in_array($context['data']['site_id'], $japan_id)){
                        return true;
                    }else{
                        if($context['data']['order_type'] === '1'){
                            return true;
                        }
                    }
                }
            },'Please insert project number.');
            //->add('project_number', 'custom', ['rule' => array('custom', '/^[a-z0-9 ]*$/i'),'message' => "Please insert only Letters and numbers."]);
            /** dept code validation- chahat */
    //    $validator
    //         ->requirePresence('dept_code', 'create')
    //         ->allowEmpty('dept_code', function ($context) use ($japan_id){
    //             if($japan_id){
    //                 if(!in_array($context['data']['site_id'], $japan_id) && $context['data']['order_type'] === '1'){
    //                     return true;
    //                 }
    //             }
    //         },'Please insert Department Code.');
        //    ->add('dept_code', 'custom', ['rule' => array('custom', '/^[a-z0-9 ]*$/i'),'message' => "Please insert only Letters and numbers."]); 
        $validator
            ->requirePresence('file')
            ->notEmpty('file','Document file must be required!');       

        $validator                
            ->scalar('wafer_type')
            ->requirePresence('wafer_type','create')
            ->allowEmpty('wafer_type', function ($context) use ($japan_id){
                if($context['data']['wafer_provided_by'] === '0'){
                    return true;
                }
                if($japan_id){
                    if(in_array($context['data']['site_id'], $japan_id)){
                        return true;
                    }
                }
                // if($context['data']['site_id'] == $japan_id[0]){
                //     return true;
                // }
                //return $context['data']['wafer_provided_by'] === '0' || $context['data']['site_id'] === $japan_id[0];
            },'Please select wafer type.');
            //->notEmpty('wafer_type','Please select wafer type.');  
        $validator                
            ->scalar('proxy_requestor')
            ->requirePresence('proxy_requestor','create')
            ->allowEmpty('proxy_requestor', function ($context){
                if(!isset($context['data']['proxy_req_check'])){
                    return true;
                }
            },'Please select proxy requestor.');
        $validator
            ->scalar('shipping_to')
            ->requirePresence('shipping_to')
            ->notEmpty('shipping_to','Please insert shipping address.')
            ->add('shipping_to','not-blank',['rule' => 'notBlank','message' => 'Please insert shipping address.']);
        
        /*$validator
            ->scalar('project')
            ->requirePresence('project', 'create')
            ->notEmpty('project');
        
        
        $validator
            ->integer('id')
            ->allowEmpty('id', 'create');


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
            ->allowEmpty('completed_flag');*/

        return $validator;
    }
    
    public function validationUpdate(Validator $validator)
    {
        $japan_id = Configure::read('japan_id');
        $user = $this->getSessionUser();
        $user_role_id = $user['user_role_id'];

        $validator
            ->integer('wafer_count')
            ->requirePresence('wafer_count')
            ->notEmpty('wafer_count');

        $validator
            ->scalar('program')
            ->requirePresence('program')
            ->notEmpty('program','Please insert order title.')
            ->add('program','not-blank',['rule' => 'notBlank','message' => 'Please insert order title.']);
        
        $validator
            ->requirePresence('project_number', 'create')
            ->allowEmpty('project_number', function ($context) use ($japan_id){
                if($japan_id){
                    if(!in_array($context['data']['site_id'], $japan_id)){
                        return true;
                    }else{
                        if($context['data']['order_type'] === '1'){
                            return true;
                        }
                    }
                }
            },'Please insert project number.');
            //->add('project_number', 'custom', ['rule' => array('custom', '/^[a-z0-9 ]*$/i'),'message' => "Please insert only Letters and numbers."]);
            /** dept_code validation - chahat */
    //    $validator
    //         ->requirePresence('dept_code', 'create')
    //         ->allowEmpty('dept_code', function ($context) use ($japan_id){
    //             if($japan_id){
    //                 if(!in_array($context['data']['site_id'], $japan_id) && $context['data']['order_type'] === '1'){
    //                     return true;
    //                 }
    //             }
    //         },'Please insert Department Code.');
        //    ->add('dept_code', 'custom', ['rule' => array('custom', '/^[a-z0-9 ]*$/i'),'message' => "Please insert only Letters and numbers."]); 
        $validator                
            ->scalar('wafer_type')
            ->requirePresence('wafer_type')
            ->allowEmpty('wafer_type', function ($context) use ($japan_id){
                if($context['data']['wafer_provided_by'] === '0'){
                    return true;
                }
                if($japan_id){
                    if(in_array($context['data']['site_id'], $japan_id)){
                        return true;
                    }
                }
                // if($context['data']['site_id'] == $japan_id[0]){
                //     return true;
                // }
                //return $context['data']['wafer_provided_by'] === '0' || $context['data']['site_id'] === $japan_id[0];
            },'Please select wafer type.');
            // ->allowEmpty('wafer_type', function ($context) {
            //     return $context['data']['wafer_provided_by'] === '0';
            // },'Please select wafer type.');
            // ->notEmpty('wafer_type','Please select wafer type.');
        $validator
            ->scalar('program')
            ->requirePresence('program')
            ->notEmpty('program','Please insert order title.')
            ->add('program','not-blank',['rule' => 'notBlank','message' => 'Please insert order title.']);
        $validator                
            ->scalar('proxy_requestor')
            ->requirePresence('proxy_requestor','create')
            ->allowEmpty('proxy_requestor', function ($context){
                if(!isset($context['data']['proxy_req_check'])){
                    return true;
                }
            },'Please select proxy requestor.');
        $validator
            ->scalar('committed_delivery_date')
            ->requirePresence('committed_delivery_date')
            ->notEmpty('committed_delivery_date','Please select committed delivery date.')
            ->add('committed_delivery_date','not-blank',['rule' => 'notBlank','message' => 'Please select committed delivery date.'])
            ->allowEmpty('committed_delivery_date', function ($context) use ($user_role_id){
                if($context['data']['old_order_status'] !== 'pending_wafer_service_approval'){
                    return true;
                }
                if($user_role_id !== 2){ 
                    return true; 
                }
             },'Please select committed delivery date.');
        
        return $validator;
    }
    
    public function validationReorder(Validator $validator)
    {
        $japan_id = Configure::read('japan_id');
        $validator
            ->integer('wafer_count')
            ->requirePresence('wafer_count')
            ->notEmpty('wafer_count');

        $validator
            ->scalar('program')
            ->requirePresence('program')
            ->notEmpty('program','Please insert order title.')
            ->add('program','not-blank',['rule' => 'notBlank','message' => 'Please insert order title.']);
        
        $validator
            ->requirePresence('project_number', 'create')
            ->allowEmpty('project_number', function ($context) use ($japan_id){
                if($japan_id){
                    if(!in_array($context['data']['site_id'], $japan_id)){
                        return true;
                    }else{
                        if($context['data']['order_type'] === '1'){
                            return true;
                        }
                    }
                }
            },'Please insert project number.');
            //->add('project_number', 'custom', ['rule' => array('custom', '/^[a-z0-9 ]*$/i'),'message' => "Please insert only Letters and numbers."]);
        
        $validator                
            ->scalar('wafer_type')
            ->requirePresence('wafer_type')
            ->allowEmpty('wafer_type', function ($context) use ($japan_id){
                if($context['data']['wafer_provided_by'] === '0'){
                    return true;
                }
                if($japan_id){
                    if(in_array($context['data']['site_id'], $japan_id)){
                        return true;
                    }
                }
                // if($context['data']['site_id'] == $japan_id[0]){
                //     return true;
                // }
                //return $context['data']['wafer_provided_by'] === '0' || $context['data']['site_id'] === $japan_id[0];
            },'Please select wafer type.');
            //->allowEmpty('wafer_type', function ($context) {
            //    return $context['data']['wafer_provided_by'] === '0';
            //},'Please select wafer type.');
            //->notEmpty('wafer_type','Please select wafer type.');
        
        $validator
            ->scalar('shipping_to')
            ->requirePresence('shipping_to')
            ->notEmpty('shipping_to','Please insert shipping address.')
            ->add('shipping_to','not-blank',['rule' => 'notBlank','message' => 'Please insert shipping address.']);
        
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

    public function getSessionUser() 
    {
      $session = new Session();
      return $session->read('Auth.User');
    }
}
