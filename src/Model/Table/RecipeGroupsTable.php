<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * RecipeGroups Model
 *
 * @property \App\Model\Table\RecipesTable|\Cake\ORM\Association\BelongsTo $Recipes
 *
 * @method \App\Model\Entity\RecipeGroup get($primaryKey, $options = [])
 * @method \App\Model\Entity\RecipeGroup newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\RecipeGroup[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\RecipeGroup|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\RecipeGroup patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\RecipeGroup[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\RecipeGroup findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class RecipeGroupsTable extends Table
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
        
        $this->addBehavior('Timestamp');
        $this->setTable('recipe_groups');
        $this->setDisplayField('groupname');
        $this->setPrimaryKey('id');        

        // $this->belongsTo('Recipes', [
        //     'foreignKey' => 'recipe_id',
        //     'joinType' => 'INNER'
        // ]);
        $this->hasMany('RecipeGroupRelations', [
            'foreignKey' => 'recipe_group_id'
        ]);
        $this->belongsTo('Orders', [
            'foreignKey' => 'order_id',
            'joinType' => 'LEFT'
        ]);
        
        $this->belongsTo('WaferTypes', [
            'foreignKey' => 'wafer_type_id',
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
       
        //die('hey');
        $validator          
            ->requirePresence('groupname',true)
            ->notEmpty('groupname','Please enter a group name.')   
            ->add('groupname','characters',[
                'rule'     => 'notBlank',
                'message'  => 'Please enter valid group name.'
            ]);
        $validator 
            ->requirePresence('group_description',true)
            ->notEmpty('group_description','Please enter group description.')
            ->add('group_description','characters',[
                'rule'     => 'notBlank',
                'message'  => 'Please enter valid group description.'
            ]);
        
        
        $validator 
            ->requirePresence('wafer_id',true)
            ->notEmpty('wafer_id','Please select wafer type.');
        
        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    // public function buildRules(RulesChecker $rules)
    // {
    //     //$rules->add($rules->existsIn(['recipe_id'], 'Recipes'));

    //     //return $rules;
    // }
}
