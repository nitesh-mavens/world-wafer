<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * LanguageSettingHistory Model
 *
 * @property \App\Model\Table\LanguageSettingsTable|\Cake\ORM\Association\BelongsTo $LanguageSettings
 *
 * @method \App\Model\Entity\LanguageSettingHistory get($primaryKey, $options = [])
 * @method \App\Model\Entity\LanguageSettingHistory newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\LanguageSettingHistory[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\LanguageSettingHistory|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\LanguageSettingHistory patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\LanguageSettingHistory[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\LanguageSettingHistory findOrCreate($search, callable $callback = null, $options = [])
 */
class LanguageSettingHistoryTable extends Table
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

        $this->setTable('language_setting_history');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

//        $this->belongsTo('LanguageSettings', [
//            'foreignKey' => 'language_setting_id',
//            'joinType' => 'INNER'
//        ]);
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
//    public function buildRules(RulesChecker $rules)
//    {
//        $rules->add($rules->isUnique(['language_variable']));
//        $rules->add($rules->existsIn(['language_setting_id'], 'LanguageSettings'));
//
//        return $rules;
//    }
}
