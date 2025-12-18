<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * CostCalculatorDetailHistory Model
 *
 * @property \App\Model\Table\CostCalculatorsTable|\Cake\ORM\Association\BelongsTo $CostCalculators
 * @property \App\Model\Table\OrdersTable|\Cake\ORM\Association\BelongsTo $Orders
 * @property \App\Model\Table\CostCalculatorLotDetailsTable|\Cake\ORM\Association\BelongsTo $CostCalculatorLotDetails
 * @property \App\Model\Table\RecipesTable|\Cake\ORM\Association\BelongsTo $Recipes
 *
 * @method \App\Model\Entity\CostCalculatorDetailHistory get($primaryKey, $options = [])
 * @method \App\Model\Entity\CostCalculatorDetailHistory newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\CostCalculatorDetailHistory[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\CostCalculatorDetailHistory|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\CostCalculatorDetailHistory patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\CostCalculatorDetailHistory[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\CostCalculatorDetailHistory findOrCreate($search, callable $callback = null, $options = [])
 */
class CostCalculatorDetailHistoryTable extends Table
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

        $this->setTable('cost_calculator_detail_history');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');


 
        $this->belongsTo('RecipesLeft', [
            'strategy' => 'select',
            'propertyName' => 'Recipes',
            'className' => 'Recipes',
            'foreignKey' => 'recipe_id',
            'joinType' => 'LEFT'
        ]);
        $this->belongsTo('Recipes', [
            'strategy' => 'select',
            'foreignKey' => 'recipe_id',
            'joinType' => 'INNER'
        ]);
        


       
        
        $this->belongsTo('CostCalculator', [
            'foreignKey' => 'cost_calculator_id',
            'joinType' => 'INNER'
        ]);
        $this->belongsTo('Orders', [
            'foreignKey' => 'order_id'
        ]);
        $this->belongsTo('CostCalculatorLotDetails', [
            'foreignKey' => 'cost_calculator_lot_details_id'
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
            ->allowEmpty('tool_cost');

        $validator
            ->allowEmpty('s1');

        $validator
            ->allowEmpty('s2');

        $validator
            ->allowEmpty('s3');

        $validator
            ->allowEmpty('s4');

        $validator
            ->allowEmpty('s5');

        $validator
            ->allowEmpty('s6');

        $validator
            ->allowEmpty('s7');

        $validator
            ->allowEmpty('s8');

        $validator
            ->allowEmpty('s9');

        $validator
            ->allowEmpty('s10');

        $validator
            ->allowEmpty('s11');

        $validator
            ->allowEmpty('s12');

        $validator
            ->allowEmpty('s13');

        $validator
            ->allowEmpty('s14');

        $validator
            ->allowEmpty('s15');

        $validator
            ->allowEmpty('s16');

        $validator
            ->allowEmpty('s17');

        $validator
            ->allowEmpty('s18');

        $validator
            ->allowEmpty('s19');

        $validator
            ->allowEmpty('s20');

        $validator
            ->allowEmpty('s21');

        $validator
            ->allowEmpty('s22');

        $validator
            ->allowEmpty('s23');

        $validator
            ->allowEmpty('s24');

        $validator
            ->allowEmpty('s25');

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
        // $rules->add($rules->existsIn(['cost_calculator_id'], 'CostCalculator'));
        // $rules->add($rules->existsIn(['order_id'], 'Orders'));
        // $rules->add($rules->existsIn(['cost_calculator_lot_details_id'], 'CostCalculatorLotDetails'));
        // $rules->add($rules->existsIn(['recipe_id'], 'Recipes'));

        return $rules;
    }
}
