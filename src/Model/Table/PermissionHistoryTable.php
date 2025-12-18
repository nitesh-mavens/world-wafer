<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * PermissionHistory Model
 *
 * @method \App\Model\Entity\PermissionHistory get($primaryKey, $options = [])
 * @method \App\Model\Entity\PermissionHistory newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\PermissionHistory[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\PermissionHistory|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\PermissionHistory patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\PermissionHistory[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\PermissionHistory findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class PermissionHistoryTable extends Table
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

        $this->setTable('permission_history');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');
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
            ->scalar('old_data')
            ->maxLength('old_data', 4294967295)
            ->requirePresence('old_data', 'create')
            ->notEmpty('old_data');

        $validator
            ->scalar('new_data')
            ->maxLength('new_data', 4294967295)
            ->requirePresence('new_data', 'create')
            ->notEmpty('new_data');

        $validator
            ->integer('created_by')
            ->requirePresence('created_by', 'create')
            ->notEmpty('created_by');

        $validator
            ->integer('modified_by')
            ->allowEmpty('modified_by');

        return $validator;
    }

    /**
     * Returns the database connection name to use by default.
     *
     * @return string
     */
    public static function defaultConnectionName()
    {
        return 'default_history';
    }
}
