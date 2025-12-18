<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * LanguageSettings Model
 *
 * @method \App\Model\Entity\LanguageSetting get($primaryKey, $options = [])
 * @method \App\Model\Entity\LanguageSetting newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\LanguageSetting[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\LanguageSetting|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\LanguageSetting patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\LanguageSetting[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\LanguageSetting findOrCreate($search, callable $callback = null, $options = [])
 */
class LanguageSettingsTable extends Table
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

        $this->setTable('language_settings');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');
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
            ->scalar('language_variable')
            ->requirePresence('language_variable', 'create')
            ->notEmpty('language_variable','Please enter language variable!')
            ->add('language_variable', 'unique', ['rule' => 'validateUnique', 'provider' => 'table'])
            ->add('language_variable', 'not-blank', ['rule' => 'notBlank','message' => 'Please enter language variable!']);
        $validator
            ->scalar('lang_eng')
            ->requirePresence('lang_eng', 'create')
            ->notEmpty('lang_eng','Please enter english title!')
            ->add('lang_eng', 'not-blank', ['rule' => 'notBlank','message' => 'Please enter english title!']);
        $validator
            ->scalar('lang_jap')
            ->requirePresence('lang_jap', 'create')
            ->notEmpty('lang_jap','Please enter japanese title!')
            ->add('lang_jap', 'not-blank', ['rule' => 'notBlank','message' => 'Please enter japanese title!']);
               /*$validator
            ->scalar('help_eng')
            ->requirePresence('help_eng', 'create')
            ->notEmpty('help_eng');

        $validator
            ->scalar('help_japp')
            ->requirePresence('help_japp', 'create')
            ->notEmpty('help_japp');*/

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
        $rules->add($rules->isUnique(['language_variable']));

        return $rules;
    }
}
