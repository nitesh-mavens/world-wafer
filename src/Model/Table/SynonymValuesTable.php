<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * SynonymValues Model
 *
 * @property \App\Model\Table\SynonymsTable|\Cake\ORM\Association\BelongsTo $Synonyms
 * @property \App\Model\Table\ParametersTable|\Cake\ORM\Association\BelongsTo $Parameters
 * @property \App\Model\Table\ParameterValuesTable|\Cake\ORM\Association\BelongsTo $ParameterValues
 *
 * @method \App\Model\Entity\SynonymValue get($primaryKey, $options = [])
 * @method \App\Model\Entity\SynonymValue newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\SynonymValue[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\SynonymValue|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\SynonymValue patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\SynonymValue[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\SynonymValue findOrCreate($search, callable $callback = null, $options = [])
 */
class SynonymValuesTable extends Table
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

        $this->setTable('synonym_values');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->belongsTo('Synonyms', [
            'foreignKey' => 'synonym_id',
            'joinType' => 'INNER'
        ]);
        $this->belongsTo('ProcessParameters', [
            'foreignKey' => 'parameter_id',
            'joinType' => 'INNER'
        ]);
        $this->belongsTo('ProcessType', [
            'foreignKey' => 'process_type_id',
            'joinType' => 'INNER'
        ]);
        $this->belongsTo('ProcessParameterValues', [
            'foreignKey' => 'parameter_values_id',
            'joinType' => 'LEFT'
        ]);
        $this->belongsTo('ProcessParameterValues1', [
            'propertyName' => 'ProcessParameterValues',
            'className' => 'ProcessParameterValues',
            'foreignKey' => 'parameter_values_ids',
            'joinType' => 'LEFT'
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
        $rules->add($rules->existsIn(['synonym_id'], 'Synonyms'));
        $rules->add($rules->existsIn(['parameter_id'], 'ProcessParameters'));
        $rules->add($rules->existsIn(['parameter_values_id'], 'ProcessParameterValues'));

        return $rules;
    }
}
