<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ProcessFlowDetailHistory Model
 *
 * @property \App\Model\Table\ProcessFlowsTable|\Cake\ORM\Association\BelongsTo $ProcessFlows
 * @property \App\Model\Table\RecipesTable|\Cake\ORM\Association\BelongsTo $Recipes
 * @property \App\Model\Table\ToolsTable|\Cake\ORM\Association\BelongsTo $Tools
 *
 * @method \App\Model\Entity\ProcessFlowDetailHistory get($primaryKey, $options = [])
 * @method \App\Model\Entity\ProcessFlowDetailHistory newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\ProcessFlowDetailHistory[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\ProcessFlowDetailHistory|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\ProcessFlowDetailHistory patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\ProcessFlowDetailHistory[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\ProcessFlowDetailHistory findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class ProcessFlowDetailHistoryTable extends Table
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

        $this->setTable('process_flow_detail_history');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('ProcessFlows', [
            'foreignKey' => 'process_flow_id',
            'joinType' => 'INNER'
        ]);
        $this->belongsTo('Recipes', [
            'foreignKey' => 'recipe_id',
            'joinType' => 'INNER'
        ]);
        $this->belongsTo('Tools', [
            'foreignKey' => 'tool_id',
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
            ->numeric('tool_cost')
            ->requirePresence('tool_cost', 'create')
            ->notEmpty('tool_cost');

        $validator
            ->allowEmpty('status');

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
        $rules->add($rules->existsIn(['process_flow_id'], 'ProcessFlows'));
        $rules->add($rules->existsIn(['recipe_id'], 'Recipes'));
        $rules->add($rules->existsIn(['tool_id'], 'Tools'));

        return $rules;
    }
}
