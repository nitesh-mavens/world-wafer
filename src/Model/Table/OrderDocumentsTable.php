<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * OrderDocuments Model
 *
 * @method \App\Model\Entity\OrderDocument get($primaryKey, $options = [])
 * @method \App\Model\Entity\OrderDocument newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\OrderDocument[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\OrderDocument|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\OrderDocument patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\OrderDocument[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\OrderDocument findOrCreate($search, callable $callback = null, $options = [])
 */
class OrderDocumentsTable extends Table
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

        $this->setTable('order_documents');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationCreate(Validator $validator)
    {
        $validator
            ->integer('id')
            ->allowEmpty('id', 'create');

        $validator
            ->scalar('document_name')
            ->maxLength('document_name', 100)
            ->requirePresence('document_name', 'create')
            ->notEmpty('document_name');
        //     ->add(
        //             'document_name', [
        //             'unique' => [
        //                 'message' => 'Document Name already exists',
        //                 'provider' => 'table',
        //                 'scope' => 'status',
        //                 'rule' => 'validateUnique'
        //         ]
        //     ]
        // );


        return $validator;
    }

    public function buildRules(RulesChecker $rules) {
        $rules->add($rules->isUnique(['document_name','status']));
        return $rules;
    }
}
