<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * RecipeParameterHistory Model
 *
 * @property \App\Model\Table\RecipesTable|\Cake\ORM\Association\BelongsTo $Recipes
 * @property \App\Model\Table\ProcessTypesTable|\Cake\ORM\Association\BelongsTo $ProcessTypes
 * @property \App\Model\Table\ProcessParametersTable|\Cake\ORM\Association\BelongsTo $ProcessParameters
 *
 * @method \App\Model\Entity\RecipeParameterHistory get($primaryKey, $options = [])
 * @method \App\Model\Entity\RecipeParameterHistory newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\RecipeParameterHistory[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\RecipeParameterHistory|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\RecipeParameterHistory patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\RecipeParameterHistory[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\RecipeParameterHistory findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class RecipeParameterHistoryTable extends Table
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

        $this->setTable('recipe_parameter_history');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');
        
        $this->belongsTo('ProcessParameters', [
            'strategy' => 'select',
            'foreignKey' => 'process_parameter_id',
            'joinType' => 'INNER'
        ]);
        $this->belongsTo('ProcessType1', [
            'strategy' => 'select',
            'propertyName' => 'ProcessType',
            'className' => 'ProcessType',
            'foreignKey' => 'process_type_id',
            'joinType' => 'LEFT'
        ]);
        $this->hasMany('RecipeParameterValueHistoryLeft', [
            'propertyName' => 'RecipeParameterValueHistory',
            'className' => 'RecipeParameterValueHistory',
            'foreignKey' => ['recipe_id','process_parameter_id'],
            'bindingKey' => ['recipe_id','process_parameter_id'],
            'joinType' => 'LEFT'
        ]);
//        $this->belongsTo('Recipes', [
//            'foreignKey' => 'recipe_id',
//            'joinType' => 'INNER'
//        ]);
//        $this->belongsTo('ProcessTypes', [
//            'foreignKey' => 'process_type_id',
//            'joinType' => 'INNER'
//        ]);
//        $this->belongsTo('ProcessParameters', [
//            'foreignKey' => 'process_parameter_id',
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
//        $rules->add($rules->existsIn(['process_type_id'], 'ProcessTypes'));
//        $rules->add($rules->existsIn(['process_parameter_id'], 'ProcessParameters'));
//
//        return $rules;
//    }
}
