<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Departments Model
 *
 * @property \App\Model\Table\BusinessUnitsTable|\Cake\ORM\Association\BelongsTo $BusinessUnits
 * @property \App\Model\Table\ApproverEmailsTable|\Cake\ORM\Association\BelongsTo $ApproverEmails
 * @property \App\Model\Table\ApproverUsersTable|\Cake\ORM\Association\BelongsTo $ApproverUsers
 * @property \App\Model\Table\SalesPeopleTable|\Cake\ORM\Association\BelongsTo $SalesPeople
 * @property \App\Model\Table\ShipPeopleTable|\Cake\ORM\Association\BelongsTo $ShipPeople
 * @property \App\Model\Table\PurchasePeopleTable|\Cake\ORM\Association\BelongsTo $PurchasePeople
 *
 * @method \App\Model\Entity\Department get($primaryKey, $options = [])
 * @method \App\Model\Entity\Department newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\Department[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Department|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Department patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Department[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\Department findOrCreate($search, callable $callback = null, $options = [])
 */
class DepartmentsTable extends Table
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
        $this->addBehavior('Timestamp');
        $this->setTable('departments');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->belongsTo('BusinessUnits', [
            'foreignKey' => 'business_unit_id',
            'joinType' => 'INNER'
        ]);
        $this->belongsTo('BusinessUnitsLeft', [
            'propertyName' => 'BusinessUnits',
            'className' => 'BusinessUnits',
            'foreignKey' => 'business_unit_id',
            'joinType' => 'LEFT'
        ]);
        $this->belongsTo('Users', [
            'foreignKey' => 'business_unit',
            'joinType' => 'INNER'
        ]);
        
        $this->hasMany('DepartmentMerge', [
            'foreignKey' => 'merged_dept_id',
            'joinType' => 'LEFT'
        ]);
        
    }

    public function beforeFind($event, $query, $options, $primary) {

        $query->order([$this->alias() . '.name' => 'ASC']);
        return $query;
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
            ->scalar('name')
            ->requirePresence('name', 'create')
            ->notEmpty('name','Department Name must be required!')
            ->add('name','not-blank',['rule' => 'notBlank','message' => 'Department Name must be required!']);

        $validator
            ->scalar('abbreviated_name')
            ->requirePresence('abbreviated_name', 'create')
            ->notEmpty('abbreviated_name','Abbreviated Name must be required!')
            ->add('abbreviated_name','not-blank',['rule' => 'notBlank','message' => 'Abbreviated Name must be required!']);
        //    ->add('abbreviated_name', 'custom', ['rule' => array('custom', '/^[a-z0-9 ]*$/i'),'message' => "Only Letters And Numbers Are Allowed."]);
     /*   $validator
            ->scalar('ship_to_address')
            ->requirePresence('ship_to_address', 'create')
            ->notEmpty('ship_to_address','Ship to address must be required!')
            ->add('ship_to_address','not-blank',['rule' => 'notBlank','message' => 'Ship to address must be required!']);*/
        
        /*$validator
            ->scalar('approver_email_id')
            ->requirePresence('approver_email_id', 'create')
            ->notEmpty('approver_email_id');
        
        $validator
            ->scalar('approver_user_id')
            ->requirePresence('approver_user_id', 'create')
            ->notEmpty('approver_user_id');

        $validator
            ->scalar('provider_bu')
            ->requirePresence('provider_bu', 'create')
            ->notEmpty('provider_bu');

        $validator
            ->scalar('sales_person_email')
            ->requirePresence('sales_person_email', 'create')
            ->notEmpty('sales_person_email');

        $validator
            ->scalar('sales_person_id')
            ->requirePresence('sales_person_id', 'create')
            ->notEmpty('sales_person_id');
        
        $validator
            ->scalar('purchase_person_id')
            ->requirePresence('purchase_person_id', 'create')
            ->notEmpty('purchase_person_id');
        
        $validator
            ->scalar('ship_person_email')
            ->requirePresence('ship_person_email', 'create')
            ->notEmpty('ship_person_email');
        
        $validator
            ->scalar('ship_person_id')
            ->requirePresence('ship_person_id', 'create')
            ->notEmpty('ship_person_id');

        $validator
            ->scalar('purchase_person_email')
            ->requirePresence('purchase_person_email', 'create')
            ->notEmpty('purchase_person_email');

        $validator
            ->scalar('ship_to_address')
            ->requirePresence('ship_to_address', 'create')
            ->notEmpty('ship_to_address');

        $validator
            ->scalar('ship_from_address')
            ->requirePresence('ship_from_address', 'create')
            ->notEmpty('ship_from_address');*/

        return $validator;
    }

    
  public function validationUser(Validator $validator)
    {
        $validator
            ->integer('id')
            ->allowEmpty('id', 'create');

        $validator
            ->scalar('name')
            ->requirePresence('name', 'create')
            ->notEmpty('name','Department Name must be required!');

        return $validator;
    }
    
   public function validationStatus(Validator $validator)
    {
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
        $rules->add($rules->existsIn(['business_unit_id'], 'BusinessUnits'));
        $rules->add($rules->isUnique(['abbreviated_name','business_unit_id']));
        return $rules;
    }
}
