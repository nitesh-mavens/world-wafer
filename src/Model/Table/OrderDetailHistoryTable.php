<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * OrderDetailHistory Model
 *
 * @property \App\Model\Table\OrderLotDetailsTable|\Cake\ORM\Association\BelongsTo $OrderLotDetails
 * @property \App\Model\Table\OrdersTable|\Cake\ORM\Association\BelongsTo $Orders
 * @property \App\Model\Table\RecipesTable|\Cake\ORM\Association\BelongsTo $Recipes
 * @property \App\Model\Table\DependentsTable|\Cake\ORM\Association\BelongsTo $Dependents
 *
 * @method \App\Model\Entity\OrderDetailHistory get($primaryKey, $options = [])
 * @method \App\Model\Entity\OrderDetailHistory newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\OrderDetailHistory[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\OrderDetailHistory|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\OrderDetailHistory patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\OrderDetailHistory[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\OrderDetailHistory findOrCreate($search, callable $callback = null, $options = [])
 */
class OrderDetailHistoryTable extends Table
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

        $this->setTable('order_detail_history');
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
        $this->belongsTo('Sites', [
            'strategy' => 'select',
            'foreignKey' => 'order_site_id',
            'joinType' => 'INNER'
            ]);
//        $this->belongsTo('OrderLotDetails', [
//            'foreignKey' => 'order_lot_details_id',
//            'joinType' => 'INNER'
//        ]);
//        $this->belongsTo('Orders', [
//            'foreignKey' => 'order_id',
//            'joinType' => 'INNER'
//        ]);
//        $this->belongsTo('Recipes', [
//            'foreignKey' => 'recipe_id'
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
//        $rules->add($rules->existsIn(['order_lot_details_id'], 'OrderLotDetails'));
//        $rules->add($rules->existsIn(['order_id'], 'Orders'));
//        $rules->add($rules->existsIn(['recipe_id'], 'Recipes'));
//        $rules->add($rules->existsIn(['dependent_id'], 'Dependents'));
//
//        return $rules;
//    }
}
