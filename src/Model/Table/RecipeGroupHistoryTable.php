<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * RecipeGroupHistory Model
 *
 * @property \App\Model\Table\RecipeGroupsTable|\Cake\ORM\Association\BelongsTo $RecipeGroups
 * @property \App\Model\Table\OrdersTable|\Cake\ORM\Association\BelongsTo $Orders
 * @property \App\Model\Table\WaferTypesTable|\Cake\ORM\Association\BelongsTo $WaferTypes
 *
 * @method \App\Model\Entity\RecipeGroupHistory get($primaryKey, $options = [])
 * @method \App\Model\Entity\RecipeGroupHistory newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\RecipeGroupHistory[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\RecipeGroupHistory|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\RecipeGroupHistory patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\RecipeGroupHistory[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\RecipeGroupHistory findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class RecipeGroupHistoryTable extends Table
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

        $this->setTable('recipe_group_history');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');
        
        $this->belongsTo('WaferTypes', [
            'strategy' => 'select',
            'foreignKey' => 'wafer_type_id',
            'joinType' => 'LEFT'
        ]);
        $this->hasMany('RecipeGroupRelationHistory', [
            'strategy' => 'select',
            'foreignKey' => 'recipe_group_id',
            'joinType' => 'LEFT'
        ]);

//        $this->belongsTo('RecipeGroups', [
//            'foreignKey' => 'recipe_group_id',
//            'joinType' => 'INNER'
//        ]);
//        $this->belongsTo('Orders', [
//            'foreignKey' => 'order_id'
//        ]);
//        $this->belongsTo('WaferTypes', [
//            'foreignKey' => 'wafer_type_id',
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
//        $rules->add($rules->existsIn(['recipe_group_id'], 'RecipeGroups'));
//        $rules->add($rules->existsIn(['order_id'], 'Orders'));
//        $rules->add($rules->existsIn(['wafer_type_id'], 'WaferTypes'));
//
//        return $rules;
//    }
}
