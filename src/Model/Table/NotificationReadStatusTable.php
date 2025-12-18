<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * NotificationReadStatus Model
 *
 * @property \App\Model\Table\NotificationsTable|\Cake\ORM\Association\BelongsTo $Notifications
 *
 * @method \App\Model\Entity\NotificationReadStatus get($primaryKey, $options = [])
 * @method \App\Model\Entity\NotificationReadStatus newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\NotificationReadStatus[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\NotificationReadStatus|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\NotificationReadStatus patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\NotificationReadStatus[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\NotificationReadStatus findOrCreate($search, callable $callback = null, $options = [])
 */
class NotificationReadStatusTable extends Table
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

        $this->setTable('notification_read_status');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->belongsTo('Notifications', [
            'foreignKey' => 'notification_id',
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
                ->integer('notification_id')
                ->requirePresence('notification_id', 'create')
                ->notEmpty('notification_id');

        $validator
            ->integer('read_by')
            ->requirePresence('read_by', 'create')
            ->notEmpty('read_by');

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
        $rules->add($rules->existsIn(['notification_id'], 'Notifications'));

        return $rules;
    }
}
