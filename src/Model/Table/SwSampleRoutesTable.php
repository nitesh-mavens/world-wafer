<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * SwSampleRoutes Model
 *
 * @property \App\Model\Table\SamplesTable|\Cake\ORM\Association\BelongsTo $Samples
 * @property \App\Model\Table\RoutesTable|\Cake\ORM\Association\BelongsTo $Routes
 *
 * @method \App\Model\Entity\SwSampleRoute get($primaryKey, $options = [])
 * @method \App\Model\Entity\SwSampleRoute newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\SwSampleRoute[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\SwSampleRoute|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\SwSampleRoute patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\SwSampleRoute[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\SwSampleRoute findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class SwSampleRoutesTable extends Table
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

        $this->setTable('sw_sample_routes');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

         $this->belongsTo('SampleWafer.SwSampleRequests', [
            'foreignKey' => 'sample_id',
            'joinType' => 'LEFT',
            'className' => 'SampleWafer.SwSampleRequests'
        ]);
        // $this->belongsTo('Routes', [
        //     'foreignKey' => 'route_id',
        //     'joinType' => 'INNER'
        // ]);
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

        // $validator
        //     ->scalar('document')
        //     ->maxLength('document', 255)
        //     ->requirePresence('document', 'create')
        //     ->notEmpty('document');

        $validator
            ->integer('created_by')
            ->requirePresence('created_by', 'create')
            ->notEmpty('created_by');

        $validator
            ->integer('modified_by')
            ->requirePresence('modified_by', 'create')
            ->notEmpty('modified_by');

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
        //$rules->add($rules->existsIn(['sample_id'], 'Samples'));
        //$rules->add($rules->existsIn(['route_id'], 'Routes'));

        return $rules;
    }
}
