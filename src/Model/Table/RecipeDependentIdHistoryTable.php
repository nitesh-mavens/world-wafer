<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * RecipeDependentIdHistory Model
 *
 * @property \App\Model\Table\RecipesTable|\Cake\ORM\Association\BelongsTo $Recipes
 * @property \App\Model\Table\DependentsTable|\Cake\ORM\Association\BelongsTo $Dependents
 *
 * @method \App\Model\Entity\RecipeDependentIdHistory get($primaryKey, $options = [])
 * @method \App\Model\Entity\RecipeDependentIdHistory newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\RecipeDependentIdHistory[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\RecipeDependentIdHistory|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\RecipeDependentIdHistory patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\RecipeDependentIdHistory[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\RecipeDependentIdHistory findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class RecipeDependentIdHistoryTable extends Table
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

        $this->setTable('recipe_dependent_id_history');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('RecipesInner', [
            'strategy' => 'select',
            'propertyName' => 'Recipes',
            'className' => 'Recipes',
            'foreignKey' => 'dependent_id',
            'joinType' => 'INNER'
        ])->setConditions(['status !=' => 2]);
//        $this->belongsTo('Recipes', [
//            'foreignKey' => 'recipe_id',
//            'joinType' => 'INNER'
//        ]);
//        $this->belongsTo('Dependents', [
//            'foreignKey' => 'dependent_id',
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
//        $rules->add($rules->existsIn(['dependent_id'], 'Dependents'));
//
//        return $rules;
//    }
}
