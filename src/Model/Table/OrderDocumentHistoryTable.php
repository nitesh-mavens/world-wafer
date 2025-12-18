<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * OrderDocumentHistory Model
 *
 * @property \App\Model\Table\OrderDocumentsTable|\Cake\ORM\Association\BelongsTo $OrderDocuments
 *
 * @method \App\Model\Entity\OrderDocumentHistory get($primaryKey, $options = [])
 * @method \App\Model\Entity\OrderDocumentHistory newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\OrderDocumentHistory[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\OrderDocumentHistory|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\OrderDocumentHistory patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\OrderDocumentHistory[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\OrderDocumentHistory findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class OrderDocumentHistoryTable extends Table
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

        $this->setTable('order_document_history');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('OrderDocuments', [
            'foreignKey' => 'order_document_id',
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
            ->scalar('document_name')
            ->maxLength('document_name', 100)
            ->requirePresence('document_name', 'create')
            ->notEmpty('document_name');

        $validator
            ->scalar('user_role')
            ->maxLength('user_role', 100)
            ->requirePresence('user_role', 'create')
            ->notEmpty('user_role');

        $validator
            ->integer('status')
            ->requirePresence('status', 'create')
            ->notEmpty('status');

        $validator
            ->integer('created_by')
            ->requirePresence('created_by', 'create')
            ->notEmpty('created_by');

        $validator
            ->integer('modified_by')
            ->requirePresence('modified_by', 'create')
            ->notEmpty('modified_by');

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
        $rules->add($rules->existsIn(['order_document_id'], 'OrderDocuments'));

        return $rules;
    }
}
