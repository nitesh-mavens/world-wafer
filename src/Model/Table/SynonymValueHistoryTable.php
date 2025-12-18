<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * SynonymValueHistory Model
 *
 * @property \App\Model\Table\SynonymsTable|\Cake\ORM\Association\BelongsTo $Synonyms
 * @property \App\Model\Table\ParametersTable|\Cake\ORM\Association\BelongsTo $Parameters
 * @property \App\Model\Table\ParameterValuesTable|\Cake\ORM\Association\BelongsTo $ParameterValues
 *
 * @method \App\Model\Entity\SynonymValueHistory get($primaryKey, $options = [])
 * @method \App\Model\Entity\SynonymValueHistory newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\SynonymValueHistory[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\SynonymValueHistory|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\SynonymValueHistory patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\SynonymValueHistory[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\SynonymValueHistory findOrCreate($search, callable $callback = null, $options = [])
 */
class SynonymValueHistoryTable extends Table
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

        $this->setTable('synonym_value_history');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->belongsTo('Synonyms', [
            'foreignKey' => 'synonyms_id',
            'joinType' => 'INNER'
        ]);
        $this->belongsTo('ProcessType', [
            'strategy' => 'select',
            'propertyName' => 'ProcessType',
            'className' => 'ProcessType',
            'foreignKey' => 'process_type_id',
            'joinType' => 'LEFT'
        ]);
        $this->belongsTo('ProcessParameters', [
            'strategy' => 'select',
            'propertyName' => 'ProcessParameters',
            'className' => 'ProcessParameters',
            'foreignKey' => 'parameter_id',
            'joinType' => 'LEFT'
        ]);
        $this->belongsTo('ProcessParameterValues', [
            'strategy' => 'select',
            'propertyName' => 'ProcessParameterValues',
            'className' => 'ProcessParameterValues',
            'foreignKey' => 'parameter_values_id',
            'joinType' => 'LEFT'
        ]);
        // $this->belongsTo('Parameters', [
        //     'foreignKey' => 'parameter_id',
        //     'joinType' => 'INNER'
        // ]);
        // $this->belongsTo('ParameterValues', [
        //     'foreignKey' => 'parameter_values_id',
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
        //$rules->add($rules->existsIn(['synonyms_id'], 'Synonyms'));
        //$rules->add($rules->existsIn(['parameter_id'], 'Parameters'));
        //$rules->add($rules->existsIn(['parameter_values_id'], 'ParameterValues'));

        return $rules;
    }
}
