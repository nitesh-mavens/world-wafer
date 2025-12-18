<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * UploadFlowOrderDetails Model
 *
 * @property \App\Model\Table\UploadFlowsTable&\Cake\ORM\Association\BelongsTo $UploadFlows
 * @property \App\Model\Table\OrderLotDetailsTable&\Cake\ORM\Association\BelongsTo $OrderLotDetails
 * @property \App\Model\Table\OrdersTable&\Cake\ORM\Association\BelongsTo $Orders
 * @property \App\Model\Table\RecipesTable&\Cake\ORM\Association\BelongsTo $Recipes
 * @property \App\Model\Table\PreviousRecipesTable&\Cake\ORM\Association\BelongsTo $PreviousRecipes
 * @property \App\Model\Table\OrderSitesTable&\Cake\ORM\Association\BelongsTo $OrderSites
 * @property \App\Model\Table\DependentsTable&\Cake\ORM\Association\BelongsTo $Dependents
 *
 * @method \App\Model\Entity\UploadFlowOrderDetail get($primaryKey, $options = [])
 * @method \App\Model\Entity\UploadFlowOrderDetail newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\UploadFlowOrderDetail[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\UploadFlowOrderDetail|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\UploadFlowOrderDetail saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\UploadFlowOrderDetail patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\UploadFlowOrderDetail[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\UploadFlowOrderDetail findOrCreate($search, callable $callback = null, $options = [])
 */
class UploadFlowOrderDetailsTable extends Table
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

        $this->setTable('upload_flow_order_details');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->belongsTo('UploadFlows', [
            'foreignKey' => 'upload_flow_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('OrderLotDetails', [
            'foreignKey' => 'order_lot_details_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Orders', [
            'foreignKey' => 'order_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Recipes', [
            'foreignKey' => 'recipe_id',
        ]);
        $this->belongsTo('PreviousRecipes', [
            'foreignKey' => 'previous_recipe_id',
        ]);
        $this->belongsTo('OrderSites', [
            'foreignKey' => 'order_site_id',
        ]);
        $this->belongsTo('Dependents', [
            'foreignKey' => 'dependent_id',
            'joinType' => 'INNER',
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
            ->allowEmptyString('id', null, 'create');

        $validator
            ->scalar('flag')
            ->notEmptyString('flag');

        $validator
            ->scalar('order_recipe_type')
            ->notEmptyString('order_recipe_type');

        $validator
            ->scalar('recipe_child_number')
            ->maxLength('recipe_child_number', 111)
            ->allowEmptyString('recipe_child_number');

        $validator
            ->integer('site_engineer')
            ->allowEmptyString('site_engineer');

        $validator
            ->allowEmptyString('order_site_status');

        $validator
            ->integer('dependent_before_after')
            ->notEmptyString('dependent_before_after');

        $validator
            ->scalar('note')
            ->maxLength('note', 16777215)
            ->allowEmptyString('note');

        $validator
            ->integer('s1')
            ->allowEmptyString('s1');

        $validator
            ->integer('s2')
            ->allowEmptyString('s2');

        $validator
            ->integer('s3')
            ->allowEmptyString('s3');

        $validator
            ->integer('s4')
            ->allowEmptyString('s4');

        $validator
            ->integer('s5')
            ->allowEmptyString('s5');

        $validator
            ->integer('s6')
            ->allowEmptyString('s6');

        $validator
            ->integer('s7')
            ->allowEmptyString('s7');

        $validator
            ->integer('s8')
            ->allowEmptyString('s8');

        $validator
            ->integer('s9')
            ->allowEmptyString('s9');

        $validator
            ->integer('s10')
            ->allowEmptyString('s10');

        $validator
            ->integer('s11')
            ->allowEmptyString('s11');

        $validator
            ->integer('s12')
            ->allowEmptyString('s12');

        $validator
            ->integer('s13')
            ->allowEmptyString('s13');

        $validator
            ->integer('s14')
            ->allowEmptyString('s14');

        $validator
            ->integer('s15')
            ->allowEmptyString('s15');

        $validator
            ->integer('s16')
            ->allowEmptyString('s16');

        $validator
            ->integer('s17')
            ->allowEmptyString('s17');

        $validator
            ->integer('s18')
            ->allowEmptyString('s18');

        $validator
            ->integer('s19')
            ->allowEmptyString('s19');

        $validator
            ->integer('s20')
            ->allowEmptyString('s20');

        $validator
            ->integer('s21')
            ->allowEmptyString('s21');

        $validator
            ->integer('s22')
            ->allowEmptyString('s22');

        $validator
            ->integer('s23')
            ->allowEmptyString('s23');

        $validator
            ->integer('s24')
            ->allowEmptyString('s24');

        $validator
            ->integer('s25')
            ->allowEmptyString('s25');

        $validator
            ->decimal('tool_cost')
            ->allowEmptyString('tool_cost');

        $validator
            ->scalar('imec_euv_time')
            ->maxLength('imec_euv_time', 255)
            ->allowEmptyString('imec_euv_time');

        $validator
            ->scalar('imec_tem')
            ->maxLength('imec_tem', 100)
            ->allowEmptyString('imec_tem');

        $validator
            ->numeric('imec_process_duration_wafer')
            ->allowEmptyString('imec_process_duration_wafer');

        return $validator;
    }

}
