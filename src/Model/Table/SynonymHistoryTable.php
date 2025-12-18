<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * SynonymHistory Model
 *
 * @property \App\Model\Table\SynonymsTable|\Cake\ORM\Association\BelongsTo $Synonyms
 *
 * @method \App\Model\Entity\SynonymHistory get($primaryKey, $options = [])
 * @method \App\Model\Entity\SynonymHistory newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\SynonymHistory[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\SynonymHistory|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\SynonymHistory patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\SynonymHistory[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\SynonymHistory findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class SynonymHistoryTable extends Table
{

    public static function defaultConnectionName()  
    {
        return 'default_history';
    }

    /**
     * Initialize method
     *
     * @param array $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config)
    {
        parent::initialize($config);

        $this->setTable('synonym_history');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Synonyms', [
            'foreignKey' => 'synonyms_id',
            'joinType' => 'INNER'
        ]);
        $this->hasMany('SynonymValueHistory', [
            'foreignKey' => 'synonyms_id'
        ]);
        $this->belongsTo('ProcessType', [
            'strategy' => 'select',
            'propertyName' => 'ProcessType',
            'className' => 'ProcessType',
            'foreignKey' => 'process_type_id',
            'joinType' => 'LEFT'
        ]);
        $this->belongsTo('ProcessParameters', [
            'strategy' => 'select',
            'propertyName' => 'ProcessParameters',
            'className' => 'ProcessParameters',
            'foreignKey' => 'parameter_id',
            'joinType' => 'LEFT'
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
            ->scalar('name')
            ->maxLength('name', 255)
            ->requirePresence('name', 'create');
            //->notEmpty('name');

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
        $rules->add($rules->existsIn(['synonyms_id'], 'Synonyms'));

        return $rules;
    }
}
