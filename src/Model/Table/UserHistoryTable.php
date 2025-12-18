<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * UserHistory Model
 *
 * @property \App\Model\Table\UsersTable|\Cake\ORM\Association\BelongsTo $Users
 * @property \App\Model\Table\UserRolesTable|\Cake\ORM\Association\BelongsTo $UserRoles
 * @property \App\Model\Table\EmployeesTable|\Cake\ORM\Association\BelongsTo $Employees
 *
 * @method \App\Model\Entity\UserHistory get($primaryKey, $options = [])
 * @method \App\Model\Entity\UserHistory newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\UserHistory[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\UserHistory|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\UserHistory patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\UserHistory[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\UserHistory findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class UserHistoryTable extends Table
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

        $this->setTable('user_history');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

//        $this->belongsTo('Users', [
//            'foreignKey' => 'user_id',
//            'joinType' => 'INNER'
//        ]);
        
        $this->belongsTo('UserRoles', [
            'strategy' => 'select',
            'foreignKey' => 'user_role_id',
            'joinType' => 'INNER'
        ]);
        
//        $this->belongsTo('Employees', [
//            'foreignKey' => 'employee_id'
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
//        $rules->add($rules->isUnique(['email']));
//        $rules->add($rules->existsIn(['user_id'], 'Users'));
//        $rules->add($rules->existsIn(['user_role_id'], 'UserRoles'));
//        $rules->add($rules->existsIn(['employee_id'], 'Employees'));
//
//        return $rules;
//    }
}
