<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ProcessFlowHistory Model
 *
 * @method \App\Model\Entity\ProcessFlowHistory get($primaryKey, $options = [])
 * @method \App\Model\Entity\ProcessFlowHistory newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\ProcessFlowHistory[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\ProcessFlowHistory|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\ProcessFlowHistory patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\ProcessFlowHistory[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\ProcessFlowHistory findOrCreate($search, callable $callback = null, $options = [])
 */
class ProcessFlowHistoryTable extends Table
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

        $this->setTable('process_flow_history');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');
        $this->addBehavior('Timestamp');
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
}
