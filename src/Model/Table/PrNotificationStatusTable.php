<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * PrNotificationStatus Model
 *
 * @property \App\Model\Table\PrNotificationsTable|\Cake\ORM\Association\BelongsTo $PrNotifications
 * @property \App\Model\Table\UsersTable|\Cake\ORM\Association\BelongsTo $Users
 *
 * @method \App\Model\Entity\PrNotificationStatus get($primaryKey, $options = [])
 * @method \App\Model\Entity\PrNotificationStatus newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\PrNotificationStatus[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\PrNotificationStatus|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\PrNotificationStatus patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\PrNotificationStatus[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\PrNotificationStatus findOrCreate($search, callable $callback = null, $options = [])
 */
class PrNotificationStatusTable extends Table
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

        $this->setTable('pr_notification_status');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->belongsTo('PrNotifications', [
            'foreignKey' => 'pr_notification_id',
            'joinType' => 'INNER'
        ]);
        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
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
            ->allowEmpty('is_read');

        $validator
            ->dateTime('read_at')
            ->allowEmpty('read_at');

        $validator
            ->dateTime('created_at')
            ->allowEmpty('created_at');

        $validator
            ->integer('created_by')
            ->allowEmpty('created_by');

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
        $rules->add($rules->existsIn(['pr_notification_id'], 'PrNotifications'));
        $rules->add($rules->existsIn(['user_id'], 'Users'));

        return $rules;
    }
}
