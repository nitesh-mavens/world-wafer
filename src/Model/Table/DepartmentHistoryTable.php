<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * DepartmentHistory Model
 *
 * @property \App\Model\Table\DepartmentsTable|\Cake\ORM\Association\BelongsTo $Departments
 * @property \App\Model\Table\BusinessUnitsTable|\Cake\ORM\Association\BelongsTo $BusinessUnits
 * @property \App\Model\Table\ApproverEmailsTable|\Cake\ORM\Association\BelongsTo $ApproverEmails
 * @property \App\Model\Table\ApproverUsersTable|\Cake\ORM\Association\BelongsTo $ApproverUsers
 * @property \App\Model\Table\SalesPeopleTable|\Cake\ORM\Association\BelongsTo $SalesPeople
 * @property \App\Model\Table\ShipPeopleTable|\Cake\ORM\Association\BelongsTo $ShipPeople
 * @property \App\Model\Table\PurchasePeopleTable|\Cake\ORM\Association\BelongsTo $PurchasePeople
 *
 * @method \App\Model\Entity\HistoryDepartment get($primaryKey, $options = [])
 * @method \App\Model\Entity\HistoryDepartment newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\HistoryDepartment[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\HistoryDepartment|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\HistoryDepartment patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\HistoryDepartment[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\HistoryDepartment findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class DepartmentHistoryTable extends Table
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

        $this->setTable('department_history');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

//        $this->belongsTo('Departments', [
//            'foreignKey' => 'department_id',
//            'joinType' => 'INNER'
//        ]);
         

        $this->belongsTo('BusinessUnits', [
            'strategy' => 'select',
            'propertyName' => 'BusinessUnits',
            'className' => 'BusinessUnits',
            'foreignKey' => 'business_unit_id',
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
//        $rules->add($rules->existsIn(['department_id'], 'Departments'));
//        $rules->add($rules->existsIn(['business_unit_id'], 'BusinessUnits'));
//        $rules->add($rules->existsIn(['approver_email_id'], 'ApproverEmails'));
//        $rules->add($rules->existsIn(['approver_user_id'], 'ApproverUsers'));
//        $rules->add($rules->existsIn(['sales_person_id'], 'SalesPeople'));
//        $rules->add($rules->existsIn(['ship_person_id'], 'ShipPeople'));
//        $rules->add($rules->existsIn(['purchase_person_id'], 'PurchasePeople'));
//
//        return $rules;
//    }
}
