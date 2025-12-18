<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * RoleusersHistory Model
 *
 * @property \App\Model\Table\UserRolesTable|\Cake\ORM\Association\BelongsTo $Userroles
 * @property \App\Model\Table\UsersTable|\Cake\ORM\Association\BelongsTo $Users
 * @property \App\Model\Table\RolesTable|\Cake\ORM\Association\BelongsTo $Roles
 *
 * @method \App\Model\Entity\RoleusersHistory get($primaryKey, $options = [])
 * @method \App\Model\Entity\RoleusersHistory newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\RoleusersHistory[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\RoleusersHistory|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\RoleusersHistory patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\RoleusersHistory[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\RoleusersHistory findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class RoleusersHistoryTable extends Table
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

        $this->setTable('roleusers_history');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        // $this->belongsTo('UserRoles', [
        //     'foreignKey' => 'role_id',
        //     'joinType' => 'INNER'
        // ]);
        // $this->belongsTo('Users', [
        //     'foreignKey' => 'user_id',
        //     'joinType' => 'INNER'
        // ]);
        // $this->belongsTo('Roles', [
        //     'foreignKey' => 'role_id',
        //     'joinType' => 'INNER'
        // ]);

        $this->belongsTo('UserRoles1', [
            'strategy' => 'select',
            'propertyName' => 'UserRoles',
            'className' => 'UserRoles',
            'foreignKey' => 'role_id',
            'joinType' => 'INNER'
        ]);
    }
    public static function defaultConnectionName()  
    {
        return 'default_history';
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

    //     $validator
    //         ->integer('status')
    //         ->requirePresence('status', 'create')
    //         ->notEmpty('status');

    //     $validator
    //         ->dateTime('created_at')
    //         ->requirePresence('created_at', 'create')
    //         ->notEmpty('created_at');

    //     $validator
    //         ->dateTime('modified_at')
    //         ->allowEmpty('modified_at');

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
    //    $rules->add($rules->existsIn(['userroles_id'], 'Userroles'));
    //    $rules->add($rules->existsIn(['user_id'], 'Users'));
    //    $rules->add($rules->existsIn(['role_id'], 'Roles'));

        return $rules;
    }
}
