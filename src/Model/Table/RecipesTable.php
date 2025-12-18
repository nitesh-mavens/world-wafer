<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;
use Cake\ORM\Rule\IsUnique;
use Cake\Core\Configure;
/**
 * Recipes Model
 *
 * @property \App\Model\Table\ToolsTable|\Cake\ORM\Association\BelongsTo $Tools
 * @property \App\Model\Table\RecipeDepdsTable|\Cake\ORM\Association\BelongsTo $RecipeDepds
 * @property \App\Model\Table\RecipeParameterValuesTable|\Cake\ORM\Association\HasMany $RecipeParameterValues
 * @property \App\Model\Table\RecipeParametersTable|\Cake\ORM\Association\HasMany $RecipeParameters
 *
 * @method \App\Model\Entity\Recipe get($primaryKey, $options = [])
 * @method \App\Model\Entity\Recipe newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\Recipe[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Recipe|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Recipe patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Recipe[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\Recipe findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class RecipesTable extends Table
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

        $this->setTable('recipes');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');
        //$this->addBehavior('Tree');
        //$this->addBehavior('Timestamp');

        $this->belongsTo('Tools', [
            'foreignKey' => 'tool_id',
            'joinType' => 'LEFT'
        ]);
        $this->hasMany('RecipeParameterValues', [
            //'dependent' => true,
            'foreignKey' => 'recipe_id'
        ]);
        $this->hasMany('RecipeParameters', [
            //'dependent' => true,
            'foreignKey' => 'recipe_id'
        ]);
        $this->hasMany('RecipeGroupRelations', [
            'foreignKey' => 'recipe_id'
        ]);
        $this->hasMany('RecipeDependentIds', [
            'foreignKey' => 'recipe_id'
        ]);
        $this->belongsTo('Sites', [
            'foreignKey' => 'site_id',
            'joinType' => 'INNER'
        ]);
        $this->belongsTo('SitesLeft', [
            'propertyName' => 'Sites',
            'className' => 'Sites',
            'foreignKey' => 'site_id',
            'joinType' => 'LEFT'
        ]);
        $this->belongsTo('ToolsLeft', [
            'propertyName' => 'Tools',
            'className' => 'Tools',
            'foreignKey' => 'tool_id',
            'joinType' => 'LEFT'
        ]);
        $this->belongsTo('BusinessUnits', [
            'foreignKey' => 'business_unit_id',
            'joinType' => 'LEFT'
        ]);
        $this->belongsTo('Departments', [
            'foreignKey' => 'department_id',
            'joinType' => 'LEFT'
        ]);
        
        $this->belongsTo('ProcessType', [
            'foreignKey' => 'recipe_process_type',
            'joinType' => 'LEFT'
        ]);
        /*$this->belongsTo('SelfJoinRecipe', [
            'className' => 'Recipes',
            'foreignKey' => 'recipe_depd_id',
            'joinType' => 'LEFT'
        ]);*/
        $this->belongsTo('Users', [
            'foreignKey' => 'created_by',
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
        $japan_id = Configure::read('japan_id');
        $imec_id = Configure::read('imec_id');
        $validator
            ->integer('id')
            ->allowEmpty('id', 'create');
        
        $validator
            ->scalar('business_unit_id')
            ->requirePresence('business_unit_id', 'create')
            ->notEmpty('business_unit_id','Please select organization!');
        $validator
            ->requirePresence('recipeid', 'create')
            ->allowEmpty('recipeid', function ($context) use ($japan_id){
            /*    if($japan_id){
                    if(in_array($context['data']['site_id'], $japan_id)){
                        return true;
                    }
                }*/
                if(isset($context['data']['virtual_recipe'])){
                    return true;
                }
                //return $context['data']['wafer_provided_by'] === '0' || $context['data']['site_id'] === $japan_id[0];
            },'Plese enter logical recipe!')
            //->notEmpty('recipeid','Plese enter logical recipe!')
            ->add('recipeid', 'custom', ['rule' => function ($value, $context) use ($japan_id){
                if($japan_id){
                //    if(!in_array($context['data']['site_id'], $japan_id)){
                        if(trim($value) == ""){
                            return false;
                        }else{
                            return true;
                        }
                 //   }else{
                //        return true;
                 //   }
                }
            },'message' => 'Plese enter logical recipe!']);
            //->add('recipeid', 'not-blank', ['rule' => 'notBlank','message' => 'Plese enter logical recipe!']);
        $validator
            ->requirePresence('routeid', 'create')
            ->allowEmpty('routeid', function ($context) use ($japan_id){
                if($japan_id){
                    if(in_array($context['data']['site_id'], $japan_id)){
                        return true;
                    }
                    if(isset($context['data']['virtual_recipe'])){
                        return true;
                    }
                }
                //return $context['data']['wafer_provided_by'] === '0' || $context['data']['site_id'] === $japan_id[0];
            },'Plese enter PD ID!')
            //->notEmpty('routeid','Plese enter PD ID!')
            ->add('routeid', 'custom', ['rule' => function ($value, $context) use ($japan_id){
                if($japan_id){
                    if(!in_array($context['data']['site_id'], $japan_id)){
                        if(trim($value) == ""){
                            return false;
                        }else{
                            return true;
                        }
                    }else{
                        return true;
                    }
                }
            },'message' => 'Plese enter PD ID!'])
            
            
            ->allowEmpty('spec_temp_name', function ($context) use ($imec_id){
                if($imec_id){
                    if(!in_array($context['data']['site_id'], $imec_id)){
                        return true;
                    }
                    if(isset($context['data']['virtual_recipe'])){
                        return true;
                    }
                }
            },'Plese enter Imec spec temp name!');



            //->add('routeid', 'not-blank', ['rule' => 'notBlank','message' => 'Plese enter PD ID!']);
            $validator
            ->requirePresence('recipe_name', 'create')
            ->allowEmpty('recipe_name', function ($context) use ($japan_id){
                if($japan_id){
                    if(!in_array($context['data']['site_id'], $japan_id)){
                        return true;
                    }
                    if(isset($context['data']['virtual_recipe'])){
                        return true;
                    }
                }
                //return $context['data']['wafer_provided_by'] === '0' || $context['data']['site_id'] === $japan_id[0];
            },'Plese enter Recipe Name!')
            //->notEmpty('routeid','Plese enter PD ID!')
            ->add('recipe_name', 'custom', ['rule' => function ($value, $context) use ($japan_id){
                if($japan_id){
                    if(in_array($context['data']['site_id'], $japan_id)){
                        if(trim($value) == ""){
                            return false;
                        }else{
                            return true;
                        }
                    }else{
                        return true;
                    }
                }
            },'message' => 'Plese enter Recipe Name!']);
        $validator
            ->scalar('recipe_type')
            ->requirePresence('recipe_type', 'create')
            ->notEmpty('recipe_type');
        return $validator;
    }
    
    public function validationUpdate(Validator $validator)
    {
        $japan_id = Configure::read('japan_id');
        $validator
            ->integer('id')
            ->allowEmpty('id', 'create');
        
        $validator
            ->scalar('business_unit_id')
            ->requirePresence('business_unit_id', 'create')
            ->notEmpty('business_unit_id','Please select organization!');
        
        $validator
            ->requirePresence('recipeid', 'create')
            ->allowEmpty('recipeid', function ($context) use ($japan_id){
            /*    if($japan_id){
                    if(in_array($context['data']['site_id'], $japan_id)){
                        return true;
                    }
                }*/
                if(isset($context['data']['virtual_recipe'])){
                    return true;
                }
                //return $context['data']['wafer_provided_by'] === '0' || $context['data']['site_id'] === $japan_id[0];
            },'Plese enter logical recipe!')
            ->add('recipeid', 'custom', ['rule' => function ($value, $context) use ($japan_id){
                if($japan_id){
                //    if(!in_array($context['data']['site_id'], $japan_id)){
                        if(trim($value) == ""){
                            return false;
                        }else{
                            return true;
                        }
                //    }else{
                //        return true;
                //    }
                }
            },'message' => 'Plese enter logical recipe!']);
            //->notEmpty('recipeid','Plese enter logical recipe!')
            //->add('recipeid', 'not-blank', ['rule' => 'notBlank','message' => 'Plese enter logical recipe!']);
//        $validator
//            ->requirePresence('routeid', 'create')
//            ->notEmpty('routeid','Plese enter PD ID!')
//            ->add('routeid', 'not-blank', ['rule' => 'notBlank','message' => 'Plese enter PD ID!']);
    $validator
        ->requirePresence('recipe_name', 'create')
        ->allowEmpty('recipe_name', function ($context) use ($japan_id){
        if($japan_id){
        if(!in_array($context['data']['site_id'], $japan_id)){
            return true;
        }
        if(isset($context['data']['virtual_recipe'])){
            return true;
        }
    }
    //return $context['data']['wafer_provided_by'] === '0' || $context['data']['site_id'] === $japan_id[0];
    },'Plese enter Recipe Name!')
    //->notEmpty('routeid','Plese enter PD ID!')
    ->add('recipe_name', 'custom', ['rule' => function ($value, $context) use ($japan_id){
    if($japan_id){
        if(in_array($context['data']['site_id'], $japan_id)){
            if(trim($value) == ""){
                return false;
            }else{
                return true;
            }
        }else{
            return true;
        }
        }
        },'message' => 'Plese enter Recipe Name!']);
        $validator
            ->scalar('recipe_type')
            ->requirePresence('recipe_type', 'create')
            ->notEmpty('recipe_type');
        return $validator;
    }
    
    public function validationStatus(Validator $validator)
    {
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
        //$rules->add($rules->existsIn(['tool_id'], 'Tools'));
        /*$rules->addCreate($rules->isUnique(
          ['recipe_name', 'status'],'Sorry, Recipe With same parameters is already exist.'
        ));*/
        //$rules->addCreate($rules->isUnique(['recipeid', 'status'],'Logical recipe is already exists.'));
        return $rules;
    }
}
