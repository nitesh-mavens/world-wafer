<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Synonyms Model
 *
 * @property \App\Model\Table\SynonymValuesTable|\Cake\ORM\Association\HasMany $SynonymValues
 *
 * @method \App\Model\Entity\Synonym get($primaryKey, $options = [])
 * @method \App\Model\Entity\Synonym newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\Synonym[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Synonym|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Synonym patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Synonym[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\Synonym findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class SynonymsTable extends Table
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

        $this->setTable('synonyms');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

       $this->hasMany('SynonymValues', [
           'foreignKey' => 'synonym_id'
       ]);
       $this->belongsTo('ProcessParameters', [
            'foreignKey' => 'parameter_id',
            'joinType' => 'INNER'
        ]);
        $this->belongsTo('ProcessType', [
            'foreignKey' => 'process_type_id',
            'joinType' => 'INNER'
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

        // $validator
        //     ->scalar('name')
        //     ->maxLength('name', 255)
        //     ->requirePresence('name', 'create');
            //->notEmpty('name');
        
        $validator
            ->scalar('process_type_id')
            ->notEmpty('process_type_id');
        
        $validator
            ->scalar('parameter_id')
            ->notEmpty('parameter_id');

        $validator
            ->integer('created_by')
            ->requirePresence('created_by', 'create')
            ->notEmpty('created_by');
        
        return $validator;
    }
}
