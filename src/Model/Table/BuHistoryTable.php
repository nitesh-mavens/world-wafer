<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * BuHistory Model
 *
 * @property \App\Model\Table\BusTable|\Cake\ORM\Association\BelongsTo $Bus
 * @property \App\Model\Table\BusinessUnitsTable|\Cake\ORM\Association\BelongsTo $BusinessUnits
 *
 * @method \App\Model\Entity\BuHistory get($primaryKey, $options = [])
 * @method \App\Model\Entity\BuHistory newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\BuHistory[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\BuHistory|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\BuHistory patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\BuHistory[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\BuHistory findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class BuHistoryTable extends Table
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

        $this->setTable('bu_history');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Bus', [
            'foreignKey' => 'bu_id',
            'joinType' => 'INNER'
        ]);
        $this->belongsTo('BusinessUnits', [
            'strategy' => 'select',
            'foreignKey' => 'business_unit_id',
            'joinType' => 'INNER'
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
    public function validationDefault(Validator $validator)
    {
        $validator
            ->integer('id')
            ->allowEmpty('id', 'create');

        $validator
            ->scalar('name')
            ->maxLength('name', 50)
            ->requirePresence('name', 'create')
            ->notEmpty('name');

        $validator
            ->scalar('status')
            ->requirePresence('status', 'create')
            ->notEmpty('status');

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
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules)
    {
        $rules->add($rules->existsIn(['bu_id'], 'Bus'));
        $rules->add($rules->existsIn(['business_unit_id'], 'BusinessUnits'));

        return $rules;
    }
}
