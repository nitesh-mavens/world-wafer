<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * CostCalculatorLotDetailHistory Model
 *
 * @property \App\Model\Table\CostCalculatorsTable|\Cake\ORM\Association\BelongsTo $CostCalculators
 * @property \App\Model\Table\LotsTable|\Cake\ORM\Association\BelongsTo $Lots
 * @property \App\Model\Table\OrdersTable|\Cake\ORM\Association\BelongsTo $Orders
 *
 * @method \App\Model\Entity\CostCalculatorLotDetailHistory get($primaryKey, $options = [])
 * @method \App\Model\Entity\CostCalculatorLotDetailHistory newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\CostCalculatorLotDetailHistory[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\CostCalculatorLotDetailHistory|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\CostCalculatorLotDetailHistory patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\CostCalculatorLotDetailHistory[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\CostCalculatorLotDetailHistory findOrCreate($search, callable $callback = null, $options = [])
 */
class CostCalculatorLotDetailHistoryTable extends Table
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

        $this->setTable('cost_calculator_lot_detail_history');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->belongsTo('CostCalculator', [
            'foreignKey' => 'cost_calculator_id',
            'joinType' => 'INNER'
        ]);
        // $this->belongsTo('Lots', [
        //     'foreignKey' => 'lot_id',
        //     'joinType' => 'INNER'
        // ]);
        $this->belongsTo('Orders', [
            'foreignKey' => 'order_id'
        ]);
    }

    public static function defaultConnectionName()  
    {
        return 'default_history';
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
            ->integer('es1')
            ->allowEmpty('es1');

        $validator
            ->integer('es2')
            ->allowEmpty('es2');

        $validator
            ->integer('es3')
            ->allowEmpty('es3');

        $validator
            ->integer('es4')
            ->allowEmpty('es4');

        $validator
            ->integer('es5')
            ->allowEmpty('es5');

        $validator
            ->integer('es6')
            ->allowEmpty('es6');

        $validator
            ->integer('es7')
            ->allowEmpty('es7');

        $validator
            ->integer('es8')
            ->allowEmpty('es8');

        $validator
            ->integer('es9')
            ->allowEmpty('es9');

        $validator
            ->integer('es10')
            ->allowEmpty('es10');

        $validator
            ->integer('es11')
            ->allowEmpty('es11');

        $validator
            ->integer('es12')
            ->allowEmpty('es12');

        $validator
            ->integer('es13')
            ->allowEmpty('es13');

        $validator
            ->integer('es14')
            ->allowEmpty('es14');

        $validator
            ->integer('es15')
            ->allowEmpty('es15');

        $validator
            ->integer('es16')
            ->allowEmpty('es16');

        $validator
            ->integer('es17')
            ->allowEmpty('es17');

        $validator
            ->integer('es18')
            ->allowEmpty('es18');

        $validator
            ->integer('es19')
            ->allowEmpty('es19');

        $validator
            ->integer('es20')
            ->allowEmpty('es20');

        $validator
            ->integer('es21')
            ->allowEmpty('es21');

        $validator
            ->integer('es22')
            ->allowEmpty('es22');

        $validator
            ->integer('es23')
            ->allowEmpty('es23');

        $validator
            ->integer('es24')
            ->allowEmpty('es24');

        $validator
            ->integer('es25')
            ->allowEmpty('es25');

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
        //$rules->add($rules->existsIn(['cost_calculator_id'], 'CostCalculator'));
        //$rules->add($rules->existsIn(['lot_id'], 'Lots'));
        //$rules->add($rules->existsIn(['order_id'], 'Orders'));

        return $rules;
    }
}
