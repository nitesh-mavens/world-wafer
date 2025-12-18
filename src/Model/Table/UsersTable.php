<?php

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;
use Cake\ORM\TableRegistry;

/**
 * Users Model
 *
 * @property \App\Model\Table\UserRolesTable|\Cake\ORM\Association\BelongsTo $UserRoles
 *
 * @method \App\Model\Entity\User get($primaryKey, $options = [])
 * @method \App\Model\Entity\User newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\User[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\User|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\User patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\User[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\User findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class UsersTable extends Table {

    /**
     * Initialize method
     *
     * @param array $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config) {
        parent::initialize($config);

        $this->setTable('users');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');
        $this->addBehavior('Timestamp');
        $this->belongsTo('UserRoles', [
            'foreignKey' => 'user_role_id',
            'joinType' => 'INNER'
        ]);
        $this->belongsTo('UsersLeft', [
            'propertyName' => 'Managers',
            'className' => 'Users',
            'foreignKey' => 'approver_manager',
            'joinType' => 'LEFT'
        ]);
        $this->belongsTo('BusinessUnits', [
            'propertyName' => 'BusinessUnits',
            'foreignKey' => 'business_unit',
            'joinType' => 'LEFT'
        ]);

        $this->belongsTo('Bu', [
            'propertyName' => 'Bu',
            'foreignKey' => 'default_production_bu_id',
            'joinType' => 'LEFT'
        ]);

        $this->belongsTo('Departments', [
            'propertyName' => 'Departments',
            'foreignKey' => 'department',
            'joinType' => 'LEFT'
        ]);
        $this->hasMany('Roleusers', [
            'foreignKey' => 'user_id',
            'joinType' => 'LEFT'
        ]);
        $this->hasMany('Priority', [            
            'className' => 'Roleusers',
            'foreignKey' => 'user_id',
            'joinType' => 'LEFT'
        ]);
        $this->hasMany('Messages', [
            'foreignKey' => 'sender_id'
        ]);
        $this->hasMany('Messages', [
            'foreignKey' => 'receiver_id'
        ]);
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function beforeFind($event, $query, $options, $primary) {

        $query->order([$this->alias() . '.first_name' => 'ASC', $this->alias() . '.last_name' => 'ASC']);
        return $query;
    }

    public function validationDefault(Validator $validator) {        
        $validator
                ->integer('id')
                ->allowEmpty('id', 'create');

        $validator
                ->scalar('phone')
                ->requirePresence('phone', true)
                ->notEmpty('phone', 'Phone number must be required!');
        
        $validator
                ->scalar('business_unit')
                ->requirePresence('business_unit', true)
                ->notEmpty('business_unit', 'Please select a organization!');
        
        $validator
                ->scalar('user_role_id') 
                ->requirePresence('user_role_id', true)
                ->notEmpty('user_role_id', 'Please select user role!');

        $validator
                ->email('email')
                ->requirePresence('email', 'create')
                ->notEmpty('email', 'Email address must be required!')
                ->add(
                    'email', [
                        'custom' => [
                            'rule' => function ($value, $context) {
                                $domain_name = substr(strrchr($context['data']['email'], "@"), 1);
                                $validDomain = array('us.tel.com', 'tel.com', 'teqmavens.com');
                                if (isset($context['data']['email']) && in_array($domain_name, $validDomain)) {
                                    return true;
                                }
                                return false;
                        },
                        'message' => "Email address should be under these domains('us.tel.com','tel.com','teqmavens.com')!"
                    ]
                        /* ,
                          'unique' => [
                          'message' => 'Sorry, this email address is already taken!',
                          'provider' => 'table',
                          'rule' => 'validateUnique'
                          ] */
                        ]
        );

        $validator
                ->scalar('first_name')
                ->requirePresence('first_name', true)
                ->notEmpty('first_name', 'First name must be required!');

        $validator
                ->scalar('last_name')
                ->requirePresence('last_name', 'create')
                ->notEmpty('last_name', 'Last name must be required!');

        $validator
                ->scalar('password')
                ->requirePresence('password', 'update', 'Password must be required!')
                ->add(
                        'password', [
                    'minLength' => [
                        'rule' => ['minLength', 8],
                        'message' => 'Password must contain at least 8 character'
                    ],
                        ]
                )
                ->notEmpty('password', 'Password must be required!');

        $validator
                ->scalar('confirm_password')
                ->requirePresence('confirm_password', 'update', 'Confirm Password must be required!')
                ->notEmpty('confirm_password', 'Confirm password must be required!')
                ->add(
                        'confirm_password', 'custom', [
                    'rule' => function ($value, $context) {
                        if (isset($context['data']['password']) && $value == $context['data']['password']) {
                            return true;
                        }
                        return false;
                    },
                    'message' => 'Sorry, password and confirm password does not matched'
                        ]
        );
        
        //        $validator
//                ->scalar('department_name')
//                ->requirePresence('department',false)
//                ->notEmpty('department_name', 'Please enter a department name!');
        
//        $validator
//                ->scalar('department') 
//                ->requirePresence('department', true)
//                ->notEmpty('department', 'Please select a department name!');
        
//        $validator
//                ->scalar('business_unit_name') 
//                ->requirePresence('business_unit_name',false)
//                ->notEmpty('business_unit_name', 'Please enter a organization name!');

        return $validator;
    }

    public function validationStatus(Validator $validator) {
        $validator
                ->scalar('status')
                ->requirePresence('status', 'update')
                ->notEmpty('status');

        return $validator;
    }

    public function validationChange(Validator $validator) {

        $validator
                ->scalar('oldpassword')
                ->requirePresence('oldpassword', 'update', 'Password must be required!')
                ->notEmpty('password', 'Password must be required!');

        $validator
                ->scalar('password')
                ->requirePresence('password', 'update', 'Password must be required!')
                ->add(
                        'password', [
                    'minLength' => [
                        'rule' => ['minLength', 8],
                        'message' => 'Password must contain at least 8 character'
                    ],
                        ]
                )
                ->notEmpty('password', 'Password must be required!');

        $validator
                ->scalar('confirm_password')
                ->requirePresence('confirm_password', 'update', 'Confirm Password must be required!')
                ->notEmpty('confirm_password', 'Confirm Password must be required!')
                ->add(
                        'confirm_password', 'custom', [
                    'rule' => function ($value, $context) {
                        if (isset($context['data']['password']) && $value == $context['data']['password']) {
                            return true;
                        }
                        return false;
                    },
                    'message' => 'Sorry, password and confirm password does not matched'
                        ]
        );
        return $validator;
    }

    public function validationForgot(Validator $validator) {
        $validator
        ->email('alternate_email')
        ->allowEmpty('alternate_email', function ($context){
            
                if(isset($context['data']['alternate_email'])){
                    return true;
                }
                
            },'Plese enter email!')
            //->notEmpty('recipeid','Plese enter logical recipe!')
            ->add('alternate_email', 'custom', ['rule' => function ($value, $context){
                if(isset($context['data']['alternate_email'])){
                    $domain_name = substr(strrchr($context['data']['alternate_email'], "@"), 1);
                    $validDomain = array('us.tel.com', 'tel.com', 'teqmavens.com');
                    if (isset($context['data']['alternate_email']) && in_array($domain_name, $validDomain)) {
                        return true;
                    }
                    return false;
                }
            },'message' => "Alternate Email address should be under these domains('us.tel.com','tel.com','teqmavens.com')!"]);
        return $validator;
    }

    public function validationPassgenerate(Validator $validator) {
        $validator
                ->scalar('password')
                ->requirePresence('password', 'update', 'Password must be required!')
                ->add(
                        'password', [
                    'minLength' => [
                        'rule' => ['minLength', 8],
                        'message' => 'Password must contain at least 8 character'
                    ],
                        ]
                )
                ->notEmpty('password', 'Password must be required!');

        $validator
                ->scalar('confirm_password')
                ->requirePresence('confirm_password', 'update', 'Confirm Password must be required!')
                ->notEmpty('confirm_password', 'Confirm Password must be required!')
                ->add(
                        'confirm_password', 'custom', [
                    'rule' => function ($value, $context) {
                        if (isset($context['data']['password']) && $value == $context['data']['password']) {
                            return true;
                        }
                        return false;
                    },
                    'message' => 'Sorry, password and confirm password does not matched'
                        ]
        );
        return $validator;
    }

    public function validationPasschange(Validator $validator) {
        $validator
                ->scalar('password')
                ->requirePresence('password', 'update', 'Password must be required!')
                ->add(
                        'password', [
                    'minLength' => [
                        'rule' => ['minLength', 8],
                        'message' => 'Password must contain at least 8 character'
                    ],
                        ]
                )
                ->notEmpty('password', 'Password must be required!');

        $validator
                ->scalar('confirm_password')
                ->requirePresence('confirm_password', 'update', 'Confirm Password must be required!')
                ->notEmpty('confirm_password', 'Confirm Password must be required!')
                ->add(
                        'confirm_password', 'custom', [
                    'rule' => function ($value, $context) {
                        if (isset($context['data']['password']) && $value == $context['data']['password']) {
                            return true;
                        }
                        return false;
                    },
                    'message' => 'Sorry, password and confirm password does not matched'
                        ]
        );
        return $validator;
    }

    public function validationRemember(Validator $validator) {
        return $validator;
    }

    public function validationUpdate(Validator $validator) {
        $validator
                ->scalar('phone')
                ->requirePresence('phone', 'create')
                ->notEmpty('phone');
        
        $validator
                ->scalar('user_role_id') 
                ->requirePresence('user_role_id', true)
                ->notEmpty('user_role_id', 'Please select user role!');
        
        $validator
                ->scalar('business_unit')
                ->requirePresence('business_unit', true)
                ->notEmpty('business_unit', 'Please select a organization!');
        
        $validator
                ->email('email')
                ->requirePresence('email', 'create')
                ->notEmpty('email')
                ->add(
                        'email', [
                    'custom' => [
                        'rule' => function ($value, $context) {
                            $domain_name = substr(strrchr($context['data']['email'], "@"), 1);
                            $validDomain = array('us.tel.com', 'tel.com', 'teqmavens.com');
                            if (isset($context['data']['email']) && in_array($domain_name, $validDomain)) {
                                return true;
                            }
                            return false;
                        },
                        'message' => "Email address should be under these domains('us.tel.com','tel.com','teqmavens.com')!"
                    ],
                    'unique' => [
                        'message' => 'Sorry, this email address is already taken!',
                        'provider' => 'table',
                        'rule' => 'validateUnique'
                    ]
                        ]
        );
        $validator
                ->scalar('first_name')
                ->requirePresence('first_name', 'create')
                ->notEmpty('first_name');

        $validator
                ->scalar('last_name')
                ->requirePresence('last_name', 'create')
                ->notEmpty('last_name');


        return $validator;
    }


 	/**
	 * getAllUsers method
	 */
	public function getAllUsers() {
		try {
			$userRole = TableRegistry::get('Users')->find('list',
            ['keyField' => 'id', 'valueField' => function($row) {
                return $row['first_name'] . ' ' . $row['last_name'];
            }])->where(['status' => 0])->order(['Users.first_name' => 'asc'])->hydrate(false)->toArray();  


			return $userRole;
		} catch (\PDOException $e) {
			$message = $e->getMessage();
			$this->Flash->error($message);
			return $this->redirect(['controller' => 'Users', 'action' => 'index']);
		} catch (\Exception $e) {
			$message = $e->getMessage();
			$this->Flash->error($message);
			return $this->redirect(['controller' => 'Users', 'action' => 'index']);
		}
	}

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules) {
        $rules->add($rules->isUnique(['email']));
        $rules->add($rules->existsIn(['user_role_id'], 'UserRoles'));
        return $rules;
    }

}
