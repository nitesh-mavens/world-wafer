<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * OrderNoteHistory Model
 *
 * @property \App\Model\Table\OrdersTable|\Cake\ORM\Association\BelongsTo $Orders
 *
 * @method \App\Model\Entity\OrderNoteHistory get($primaryKey, $options = [])
 * @method \App\Model\Entity\OrderNoteHistory newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\OrderNoteHistory[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\OrderNoteHistory|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\OrderNoteHistory patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\OrderNoteHistory[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\OrderNoteHistory findOrCreate($search, callable $callback = null, $options = [])
 */
class OrderNoteHistoryTable extends Table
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

        $this->setTable('order_note_history');
        $this->setDisplayField('id');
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

//        $validator
//            ->scalar('note')
//            ->maxLength('note', 255)
//            ->requirePresence('note', 'create')
//            ->notEmpty('note');
//
//        $validator
//            ->scalar('status')
//            ->requirePresence('status', 'create')
//            ->notEmpty('status');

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
