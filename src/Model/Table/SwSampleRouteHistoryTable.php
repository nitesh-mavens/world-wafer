<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * SwSampleRouteHistory Model
 *
 * @property \App\Model\Table\SampleRoutesTable|\Cake\ORM\Association\BelongsTo $SampleRoutes
 * @property \App\Model\Table\SamplesTable|\Cake\ORM\Association\BelongsTo $Samples
 * @property \App\Model\Table\RoutesTable|\Cake\ORM\Association\BelongsTo $Routes
 *
 * @method \App\Model\Entity\SwSampleRouteHistory get($primaryKey, $options = [])
 * @method \App\Model\Entity\SwSampleRouteHistory newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\SwSampleRouteHistory[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\SwSampleRouteHistory|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\SwSampleRouteHistory patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\SwSampleRouteHistory[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\SwSampleRouteHistory findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class SwSampleRouteHistoryTable extends Table
{

    public static function defaultConnectionName()  
    {
        return 'default_history';
    }
    /**
     * Initialize method
     *
     * @param array $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config)
    {
        parent::initialize($config);

        $this->setTable('sw_sample_route_history');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('SwSampleRoutes', [
            'foreignKey' => 'sample_route_id',
            'joinType' => 'INNER'
        ]);
        // $this->belongsTo('Samples', [
        //     'foreignKey' => 'sample_id'
        // ]);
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

        $validator
            ->scalar('project_name')
            ->maxLength('project_name', 255)
            ->requirePresence('project_name', 'create')
            ->notEmpty('project_name');

        // $validator
        //     ->scalar('document')
        //     ->maxLength('document', 255)
        //     ->requirePresence('document', 'create')
        //     ->notEmpty('document');

        $validator
            ->scalar('status')
            ->maxLength('status', 255)
            ->requirePresence('status', 'create')
            ->notEmpty('status');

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
        $rules->add($rules->existsIn(['sample_route_id'], 'SwSampleRoutes'));
        //$rules->add($rules->existsIn(['sample_id'], 'Samples'));
        //$rules->add($rules->existsIn(['route_id'], 'Routes'));

        return $rules;
    }
}
