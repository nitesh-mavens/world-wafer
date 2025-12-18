<?php

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * WaferTypes Model
 *
 * @method \App\Model\Entity\WaferType get($primaryKey, $options = [])
 * @method \App\Model\Entity\WaferType newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\WaferType[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\WaferType|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\WaferType patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\WaferType[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\WaferType findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class WaferTypesTable extends Table {

    /**
     * Initialize method
     *
     * @param array $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config) {
        parent::initialize($config);

        $this->setTable('wafer_types');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');
        $this->belongsTo('Users', [
            'foreignKey' => 'created_by',
            'joinType' => 'INNER'
        ]);
        $this->belongsTo('BusinessUnits', [
            'foreignKey' => 'organization',
            'joinType' => 'INNER'
        ]);
        $this->belongsTo('Sites', [
            'foreignKey' => 'site_id',
            'joinType' => 'INNER'
        ]);
        $this->hasMany('RecipeGroups', [
            'foreignKey' => 'wafer_type_id'
        ]);
    }

    public function beforeFind($event, $query, $options, $primary) {
        $order = $query->clause('order');
        if ($order === null || !count($order)) {
            $query->order([$this->alias() . '.wafer_type' => 'ASC']);
            return $query;
        }
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator) {
        $validator
                ->integer('id')
                ->allowEmpty('id', 'create');

        $validator
                ->scalar('wafer_type')
                ->requirePresence('wafer_type', 'create')
                ->notEmpty('wafer_type','Wafer type must be required!')
                ->add('wafer_type','not-blank',['rule' => 'notBlank','message' => 'Wafer type must be required!']);
        
        $validator
                ->scalar('waferid')
                ->requirePresence('waferid', 'create')
                ->notEmpty('waferid','Part number required!')
                ->add('waferid','not-blank',['rule' => 'notBlank','message' => 'Part number required!']);

        return $validator;
    }

}
