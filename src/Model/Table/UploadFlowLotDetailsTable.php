<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * UploadFlowLotDetails Model
 *
 * @property \App\Model\Table\UploadFlowsTable&\Cake\ORM\Association\BelongsTo $UploadFlows
 * @property \App\Model\Table\OrdersTable&\Cake\ORM\Association\BelongsTo $Orders
 * @property \App\Model\Table\LotsTable&\Cake\ORM\Association\BelongsTo $Lots
 *
 * @method \App\Model\Entity\UploadFlowLotDetail get($primaryKey, $options = [])
 * @method \App\Model\Entity\UploadFlowLotDetail newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\UploadFlowLotDetail[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\UploadFlowLotDetail|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\UploadFlowLotDetail saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\UploadFlowLotDetail patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\UploadFlowLotDetail[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\UploadFlowLotDetail findOrCreate($search, callable $callback = null, $options = [])
 */
class UploadFlowLotDetailsTable extends Table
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

        $this->setTable('upload_flow_lot_details');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->belongsTo('UploadFlows', [
            'foreignKey' => 'upload_flow_id',
            'joinType' => 'INNER',
        ]);

        $this->hasMany('UploadFlowOrderDetails', [
            'foreignKey' => 'upload_flow_lot_detail_id',
        ]);
        $this->belongsTo('Orders', [
            'foreignKey' => 'order_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Lots', [
            'foreignKey' => 'lot_id',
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
            ->scalar('assigned_lotid')
            ->maxLength('assigned_lotid', 255)
            ->allowEmptyString('assigned_lotid');

        $validator
            ->integer('es1')
            ->allowEmptyString('es1');

        $validator
            ->integer('es2')
            ->allowEmptyString('es2');

        $validator
            ->integer('es3')
            ->allowEmptyString('es3');

        $validator
            ->integer('es4')
            ->allowEmptyString('es4');

        $validator
            ->integer('es5')
            ->allowEmptyString('es5');

        $validator
            ->integer('es6')
            ->allowEmptyString('es6');

        $validator
            ->integer('es7')
            ->allowEmptyString('es7');

        $validator
            ->integer('es8')
            ->allowEmptyString('es8');

        $validator
            ->integer('es9')
            ->allowEmptyString('es9');

        $validator
            ->integer('es10')
            ->allowEmptyString('es10');

        $validator
            ->integer('es11')
            ->allowEmptyString('es11');

        $validator
            ->integer('es12')
            ->allowEmptyString('es12');

        $validator
            ->integer('es13')
            ->allowEmptyString('es13');

        $validator
            ->integer('es14')
            ->allowEmptyString('es14');

        $validator
            ->integer('es15')
            ->allowEmptyString('es15');

        $validator
            ->integer('es16')
            ->allowEmptyString('es16');

        $validator
            ->integer('es17')
            ->allowEmptyString('es17');

        $validator
            ->integer('es18')
            ->allowEmptyString('es18');

        $validator
            ->integer('es19')
            ->allowEmptyString('es19');

        $validator
            ->integer('es20')
            ->allowEmptyString('es20');

        $validator
            ->integer('es21')
            ->allowEmptyString('es21');

        $validator
            ->integer('es22')
            ->allowEmptyString('es22');

        $validator
            ->integer('es23')
            ->allowEmptyString('es23');

        $validator
            ->integer('es24')
            ->allowEmptyString('es24');

        $validator
            ->integer('es25')
            ->allowEmptyString('es25');

        return $validator;
    }

}
