<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;
use Cake\ORM\Rule\IsUnique;

/**
 * ProcessFlows Model
 *
 * @property \App\Model\Table\ProcessFlowDetailsTable|\Cake\ORM\Association\HasMany $ProcessFlowDetails
 *
 * @method \App\Model\Entity\ProcessFlow get($primaryKey, $options = [])
 * @method \App\Model\Entity\ProcessFlow newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\ProcessFlow[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\ProcessFlow|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\ProcessFlow patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\ProcessFlow[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\ProcessFlow findOrCreate($search, callable $callback = null, $options = [])
 */
class ProcessFlowsTable extends Table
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

        $this->setTable('process_flows');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->hasMany('ProcessFlowDetails', [
            'foreignKey' => 'process_flow_id'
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
            ->scalar('name')
            ->maxLength('name', 100)
            ->requirePresence('name', 'create')
            ->notEmpty('name', 'Name cannot be blank');
        //    ->add('name', 'custom', ['rule' => array('custom', '/^[A-z ]*$/i'),'message' => "Please insert only Letters."]);

//        $validator
//            ->scalar('info')
//            ->maxLength('info', 100)
//            ->requirePresence('info', 'create')
//            ->notEmpty('info' ,'Info cannot be blank');
        $validator
            ->scalar('document')
           // ->maxLength('name', 100)
            ->requirePresence('document', 'create')
            ->notEmpty('document', 'Document cannot be blank');

        $validator
            ->scalar('image')
           // ->maxLength('name', 100)
            ->requirePresence('image', 'create')
            ->notEmpty('image', 'Image cannot be blank');
        
        
        return $validator;
    }

    public function buildRules(RulesChecker $rules) {
        
        $rules->add($rules->isUnique(['name']));

        return $rules;
    }
}