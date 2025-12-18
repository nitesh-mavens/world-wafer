<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ToolEquivalentIdHistory Model
 *
 * @property \App\Model\Table\ToolsTable|\Cake\ORM\Association\BelongsTo $Tools
 * @property \App\Model\Table\ToolsEquivalentsTable|\Cake\ORM\Association\BelongsTo $ToolsEquivalents
 *
 * @method \App\Model\Entity\ToolEquivalentIdHistory get($primaryKey, $options = [])
 * @method \App\Model\Entity\ToolEquivalentIdHistory newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\ToolEquivalentIdHistory[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\ToolEquivalentIdHistory|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\ToolEquivalentIdHistory patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\ToolEquivalentIdHistory[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\ToolEquivalentIdHistory findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class ToolEquivalentIdHistoryTable extends Table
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

        $this->setTable('tool_equivalent_id_history');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Tools', [
            'strategy' => 'select',
            'foreignKey' => 'tools_equivalent_id',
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
//        $rules->add($rules->existsIn(['tools_id'], 'Tools'));
//        $rules->add($rules->existsIn(['tools_equivalent_id'], 'ToolsEquivalents'));
//
//        return $rules;
//    }
}
