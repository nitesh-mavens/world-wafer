<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * CostCalculator Model
 *
 * @property \App\Model\Table\OrdersTable|\Cake\ORM\Association\BelongsTo $Orders
 * @property \App\Model\Table\SitesTable|\Cake\ORM\Association\BelongsTo $Sites
 * @property \App\Model\Table\WafersTable|\Cake\ORM\Association\BelongsTo $Wafers
 * @property \App\Model\Table\CostCalculatorDetailsTable|\Cake\ORM\Association\HasMany $CostCalculatorDetails
 *
 * @method \App\Model\Entity\CostCalculator get($primaryKey, $options = [])
 * @method \App\Model\Entity\CostCalculator newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\CostCalculator[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\CostCalculator|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\CostCalculator patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\CostCalculator[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\CostCalculator findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class CostCalculatorTable extends Table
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

        $this->setTable('cost_calculator');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Orders', [
            'foreignKey' => 'order_id'
        ]);
        $this->belongsTo('Sites', [
            'foreignKey' => 'site_id',
            'joinType' => 'INNER'
        ]);
        $this->belongsTo('WaferTypes', [
            'foreignKey' => 'wafer_id'
        ]);
        $this->hasMany('CostCalculatorDetails', [
            'foreignKey' => 'cost_calculator_id'
        ]);
         $this->hasMany('CostCalculatorLotDetails', [
            'foreignKey' => 'cost_calculator_id'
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
            ->integer('wafer_provided_by')
            ->allowEmpty('wafer_provided_by');

        $validator
            ->numeric('wafer_cost')
            ->allowEmpty('wafer_cost');

        $validator
            ->integer('wafer_count')
            ->requirePresence('wafer_count', 'create')
            ->notEmpty('wafer_count');

        $validator
            ->scalar('recipe_file')
            ->maxLength('recipe_file', 255)
            ->allowEmpty('recipe_file');

        $validator
            ->integer('created_by')
            ->requirePresence('created_by', 'create')
            ->notEmpty('created_by');

        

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
        // $rules->add($rules->existsIn(['order_id'], 'Orders'));
        // $rules->add($rules->existsIn(['site_id'], 'Sites'));
        // $rules->add($rules->existsIn(['wafer_id'], 'WaferTypes'));

        return $rules;
    }
}
