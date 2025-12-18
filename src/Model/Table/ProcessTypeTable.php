<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ProcessType Model
 *
 * @property \App\Model\Table\ProcessParametersTable|\Cake\ORM\Association\HasMany $ProcessParameters
 *
 * @method \App\Model\Entity\ProcessType get($primaryKey, $options = [])
 * @method \App\Model\Entity\ProcessType newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\ProcessType[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\ProcessType|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\ProcessType patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\ProcessType[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\ProcessType findOrCreate($search, callable $callback = null, $options = [])
 */
class ProcessTypeTable extends Table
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

        $this->setTable('process_type');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');
        $this->addBehavior('Timestamp');
        $this->hasMany('ProcessParameters', [
            'foreignKey' => 'process_type_id',
            'conditions'=>['status'=>0]
        ]);
        
        //$this->addBehavior('Translate', ['fields' => ['process_type', 'description']]);
        /*$this->belongsTo('Users', [
            'foreignKey' => 'created_by',
            'joinType' => 'INNER'
        ]);*/
        
        $this->belongsTo('Sites', [
            'foreignKey' => 'site_id',
            'joinType' => 'INNER'
        ]);
        
        $this->belongsTo('BusinessUnits', [
            'foreignKey' => 'organization',
            'joinType' => 'INNER'
        ]);
    }

    public function beforeFind($event, $query, $options, $primary) {
        $order = $query->clause('order');
        if ($order === null || !count($order)) {
            $query->order([$this->alias() . '.process_type' => 'ASC']);
            return $query;
        }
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
            ->scalar('process_type')
            ->requirePresence('process_type', 'create')
            ->notEmpty('process_type','Process type must be required!')
            ->add('process_type', 'not-blank', ['rule' => 'notBlank','message' => 'Process type must be required!']);
        return $validator;
    }
}
