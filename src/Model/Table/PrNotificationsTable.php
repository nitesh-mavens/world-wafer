<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * PrNotifications Model
 *
 * @property \App\Model\Table\RecordsTable|\Cake\ORM\Association\BelongsTo $Records
 * @property \App\Model\Table\UserRolesTable|\Cake\ORM\Association\BelongsTo $UserRoles
 * @property \App\Model\Table\PrNotificationStatusTable|\Cake\ORM\Association\HasMany $PrNotificationStatus
 *
 * @method \App\Model\Entity\PrNotification get($primaryKey, $options = [])
 * @method \App\Model\Entity\PrNotification newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\PrNotification[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\PrNotification|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\PrNotification patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\PrNotification[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\PrNotification findOrCreate($search, callable $callback = null, $options = [])
 */
class PrNotificationsTable extends Table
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

        $this->setTable('pr_notifications');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');
        $this->belongsTo('UserRoles', [
            'foreignKey' => 'user_role_id',
            'joinType' => 'INNER'
        ]);
        $this->hasMany('PrNotificationStatus', [
            'foreignKey' => 'pr_notification_id'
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
            ->scalar('plugin_name')
            ->requirePresence('plugin_name', 'create')
            ->notEmpty('plugin_name');

        $validator
            ->scalar('module_name')
            ->maxLength('module_name', 100)
            ->requirePresence('module_name', 'create')
            ->notEmpty('module_name');

        $validator
            ->scalar('notification_text')
            ->maxLength('notification_text', 255)
            ->requirePresence('notification_text', 'create')
            ->notEmpty('notification_text');

        $validator
            ->scalar('notification_link_text')
            ->maxLength('notification_link_text', 50)
            ->requirePresence('notification_link_text', 'create')
            ->notEmpty('notification_link_text');

        $validator
            ->scalar('notification_link_url')
            ->maxLength('notification_link_url', 255)
            ->requirePresence('notification_link_url', 'create')
            ->notEmpty('notification_link_url');

        $validator
            ->scalar('status')
            ->requirePresence('status', 'create')
            ->notEmpty('status');

        $validator
            ->dateTime('created_at')
            ->allowEmpty('created_at');

        $validator
            ->integer('created_by')
            ->allowEmpty('created_by');

        $validator
            ->dateTime('modified_at')
            ->allowEmpty('modified_at');

        $validator
            ->integer('modified_by')
            ->allowEmpty('modified_by');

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
        
        $rules->add($rules->existsIn(['user_role_id'], 'UserRoles'));

        return $rules;
    }
}
