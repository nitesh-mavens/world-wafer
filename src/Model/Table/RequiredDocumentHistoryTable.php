<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * RequiredDocumentHistory Model
 *
 * @property \App\Model\Table\OrdersTable|\Cake\ORM\Association\BelongsTo $Orders
 *
 * @method \App\Model\Entity\RequiredDocumentHistory get($primaryKey, $options = [])
 * @method \App\Model\Entity\RequiredDocumentHistory newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\RequiredDocumentHistory[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\RequiredDocumentHistory|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\RequiredDocumentHistory patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\RequiredDocumentHistory[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\RequiredDocumentHistory findOrCreate($search, callable $callback = null, $options = [])
 */
class RequiredDocumentHistoryTable extends Table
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

        $this->setTable('required_document_history');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

//        $this->belongsTo('Orders', [
//            'foreignKey' => 'order_id',
//            'joinType' => 'INNER'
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
//        $rules->add($rules->existsIn(['order_id'], 'Orders'));
//
//        return $rules;
//    }
}
