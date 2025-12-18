<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * AdvancedSearchData Model
 *
 * @method \App\Model\Entity\AdvancedSearchData get($primaryKey, $options = [])
 * @method \App\Model\Entity\AdvancedSearchData newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\AdvancedSearchData[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\AdvancedSearchData|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\AdvancedSearchData patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\AdvancedSearchData[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\AdvancedSearchData findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class AdvancedSearchDataTable extends Table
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

        $this->setTable('advanced_search_data');
        $this->setDisplayField('id');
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

        $validator
            ->scalar('search_name')
            ->maxLength('search_name', 100)
            ->allowEmpty('search_name');

        $validator
            ->scalar('search_value')
            ->maxLength('search_value', 255)
            ->allowEmpty('search_value');

        $validator
            ->scalar('status')
            ->requirePresence('status', 'create')
            ->notEmpty('status');

        $validator
            ->integer('created_by')
            ->requirePresence('created_by', 'create')
            ->notEmpty('created_by');

        $validator
            ->integer('modified_by')
            ->allowEmpty('modified_by');

        return $validator;
    }
}
