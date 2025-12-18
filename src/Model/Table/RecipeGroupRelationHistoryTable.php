<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * RecipeGroupRelationHistory Model
 *
 * @property \App\Model\Table\RecipesTable|\Cake\ORM\Association\BelongsTo $Recipes
 * @property \App\Model\Table\RecipeGroupsTable|\Cake\ORM\Association\BelongsTo $RecipeGroups
 * @property \App\Model\Table\ToolsTable|\Cake\ORM\Association\BelongsTo $Tools
 *
 * @method \App\Model\Entity\RecipeGroupRelationHistory get($primaryKey, $options = [])
 * @method \App\Model\Entity\RecipeGroupRelationHistory newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\RecipeGroupRelationHistory[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\RecipeGroupRelationHistory|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\RecipeGroupRelationHistory patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\RecipeGroupRelationHistory[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\RecipeGroupRelationHistory findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class RecipeGroupRelationHistoryTable extends Table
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

        $this->setTable('recipe_group_relation_history');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Recipes', [
            'strategy' => 'select',
            'foreignKey' => 'recipe_id',
            'joinType' => 'INNER'
        ]);
        
        $this->belongsTo('Tools', [
            'strategy' => 'select',
            'foreignKey' => 'tool_id',
            'joinType' => 'LEFT'
        ]);
        
//        $this->belongsTo('RecipeGroups', [
//            'foreignKey' => 'recipe_group_id',
//            'joinType' => 'INNER'
//        ]);
//        $this->belongsTo('Tools', [
//            'foreignKey' => 'tool_id',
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
//        $rules->add($rules->existsIn(['recipe_id'], 'Recipes'));
//        $rules->add($rules->existsIn(['recipe_group_id'], 'RecipeGroups'));
//        $rules->add($rules->existsIn(['tool_id'], 'Tools'));
//
//        return $rules;
//    }
}
