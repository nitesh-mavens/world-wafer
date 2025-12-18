<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * RecipeHistory Model
 *
 * @property \App\Model\Table\RecipesTable|\Cake\ORM\Association\BelongsTo $Recipes
 * @property \App\Model\Table\PdsTable|\Cake\ORM\Association\BelongsTo $Pds
 * @property \App\Model\Table\BusinessUnitsTable|\Cake\ORM\Association\BelongsTo $BusinessUnits
 * @property \App\Model\Table\DepartmentsTable|\Cake\ORM\Association\BelongsTo $Departments
 * @property \App\Model\Table\ToolsTable|\Cake\ORM\Association\BelongsTo $Tools
 * @property \App\Model\Table\RecipeDepdsTable|\Cake\ORM\Association\BelongsTo $RecipeDepds
 *
 * @method \App\Model\Entity\RecipeHistory get($primaryKey, $options = [])
 * @method \App\Model\Entity\RecipeHistory newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\RecipeHistory[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\RecipeHistory|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\RecipeHistory patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\RecipeHistory[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\RecipeHistory findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class RecipeHistoryTable extends Table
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

        $this->setTable('recipe_history');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');
        
        $this->hasMany('RecipeParameterHistory', [
            'foreignKey' => 'recipe_id'
        ]);
        $this->hasMany('RecipeParameterValueHistory', [
            'foreignKey' => 'recipe_id'
        ]);
//        $this->hasMany('RecipeParameters', [
//            //'dependent' => true,
//            'foreignKey' => 'recipe_id'
//        ]);
        $this->belongsTo('ProcessType1', [
            'strategy' => 'select',
            'propertyName' => 'ProcessType',
            'className' => 'ProcessType',
            'foreignKey' => 'recipe_process_type',
            'joinType' => 'LEFT'
        ]);
        $this->belongsTo('Sites', [
            'strategy' => 'select',
            'propertyName' => 'Sites',
            'className' => 'Sites',
            'foreignKey' => 'site_id',
            'joinType' => 'LEFT'
        ]);
        // $this->belongsTo('RecipeParameters1', [
        //     'strategy' => 'select',
        //     'propertyName' => 'RecipeParameters',
        //     'className' => 'RecipeParameters',
        //     'foreignKey' => 'recipe_id',
        //     'joinType' => 'LEFT'
        // ]);
        $this->belongsTo('RecipeParameterValues', [
            'strategy' => 'select',
            'propertyName' => 'RecipeParameterValues',
            'className' => 'RecipeParameterValues',
            'foreignKey' => 'recipe_id',
            'joinType' => 'LEFT'
        ]);
        $this->belongsTo('ProcessParameterValues', [
            'strategy' => 'select',
            'propertyName' => 'ProcessParameterValues',
            'className' => 'ProcessParameterValues',
            'foreignKey' => 'recipe_id',
            'joinType' => 'LEFT'
        ]);
        $this->belongsTo('ProcessParameters', [
            'strategy' => 'select',
            'propertyName' => 'ProcessParameters',
            'className' => 'ProcessParameters',
            'foreignKey' => 'recipe_process_type',
            'joinType' => 'LEFT'
        ]);
        $this->belongsTo('Tools', [
            'strategy' => 'select',
            'propertyName' => 'Tools',
            'className' => 'Tools',
            'foreignKey' => 'tool_id',
            'joinType' => 'LEFT'
        ]);

//        $this->belongsTo('Recipes', [
//            'foreignKey' => 'recipe_id',
//            'joinType' => 'INNER'
//        ]);
//        $this->belongsTo('Pds', [
//            'foreignKey' => 'pd_id'
//        ]);
//        $this->belongsTo('BusinessUnits', [
//            'foreignKey' => 'business_unit_id',
//            'joinType' => 'INNER'
//        ]);
//        $this->belongsTo('Departments', [
//            'foreignKey' => 'department_id',
//            'joinType' => 'INNER'
//        ]);
//        $this->belongsTo('Tools', [
//            'foreignKey' => 'tool_id',
//            'joinType' => 'INNER'
//        ]);
//        $this->belongsTo('RecipeDepds', [
//            'foreignKey' => 'recipe_depd_id',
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
//        $rules->add($rules->existsIn(['pd_id'], 'Pds'));
//        $rules->add($rules->existsIn(['business_unit_id'], 'BusinessUnits'));
//        $rules->add($rules->existsIn(['department_id'], 'Departments'));
//        $rules->add($rules->existsIn(['tool_id'], 'Tools'));
//        $rules->add($rules->existsIn(['recipe_depd_id'], 'RecipeDepds'));
//
//        return $rules;
//    }
}
