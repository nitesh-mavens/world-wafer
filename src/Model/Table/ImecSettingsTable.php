<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;  
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ImecSettings Model
 *
 * @property \App\Model\Table\SitesTable|\Cake\ORM\Association\BelongsTo $Sites
 *
 * @method \App\Model\Entity\ImecSetting get($primaryKey, $options = [])
 * @method \App\Model\Entity\ImecSetting newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\ImecSetting[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\ImecSetting|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\ImecSetting patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\ImecSetting[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\ImecSetting findOrCreate($search, callable $callback = null, $options = [])
 */
class ImecSettingsTable extends Table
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

        $this->setTable('imec_settings');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->belongsTo('Sites', [
            'foreignKey' => 'site_id'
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
            ->scalar('cost_per_ lot_turn')
            ->maxLength('cost_per_ lot_turn', 100)
            ->allowEmpty('cost_per_ lot_turn');

        $validator
            ->scalar('wafer_count_value')
            ->maxLength('wafer_count_value', 100)
            ->allowEmpty('wafer_count_value');

    
        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    // public function buildRules(RulesChecker $rules)
    // {
    //     $rules->add($rules->existsIn(['site_id'], 'Sites'));

    //     return $rules;
    // }
}
