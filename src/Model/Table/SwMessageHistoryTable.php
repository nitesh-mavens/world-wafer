<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * SwMessageHistory Model
 *
 * @property \App\Model\Table\SwMessagesTable&\Cake\ORM\Association\BelongsTo $SwMessages
 *
 * @method \App\Model\Entity\SwMessageHistory newEmptyEntity()
 * @method \App\Model\Entity\SwMessageHistory newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\SwMessageHistory[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\SwMessageHistory get($primaryKey, $options = [])
 * @method \App\Model\Entity\SwMessageHistory findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\SwMessageHistory patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\SwMessageHistory[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\SwMessageHistory|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\SwMessageHistory saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\SwMessageHistory[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\SwMessageHistory[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\SwMessageHistory[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\SwMessageHistory[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 */
class SwMessageHistoryTable extends Table
{
    /**
     * Initialize method
     *
     * @param array $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('sw_message_history');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->belongsTo('SwMessages', [
            'foreignKey' => 'sw_message_id',
            'joinType' => 'INNER',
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
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('sw_message_id')
            ->notEmptyString('sw_message_id');

        $validator
            ->integer('sender_id')
            ->requirePresence('sender_id', 'create')
            ->notEmptyString('sender_id');

        $validator
            ->integer('receiver_id')
            ->requirePresence('receiver_id', 'create')
            ->notEmptyString('receiver_id');

        $validator
            ->scalar('message')
            ->maxLength('message', 4294967295)
            ->requirePresence('message', 'create')
            ->notEmptyString('message');

        $validator
            ->allowEmptyString('is_read');

        $validator
            ->integer('status')
            ->notEmptyString('status');

        $validator
            ->dateTime('created_on')
            ->notEmptyDateTime('created_on');

        $validator
            ->dateTime('updated_on')
            ->allowEmptyDateTime('updated_on');

        $validator
            ->integer('sample_id')
            ->requirePresence('sample_id', 'create')
            ->notEmptyString('sample_id');

        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn('sw_message_id', 'SwMessages'), ['errorField' => 'sw_message_id']);

        return $rules;
    }
}
