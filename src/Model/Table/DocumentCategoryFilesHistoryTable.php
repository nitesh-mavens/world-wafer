<?php
namespace App\Model\Table;
use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;/**
 * DocumentCategoryFilesHistory Model
 *
 * @property \App\Model\Table\DocumentsCategoriesTable|\Cake\ORM\Association\BelongsTo $DocumentsCategories
 *
 * @method \App\Model\Entity\DocumentCategoryFilesHistory get($primaryKey, $options = [])
 * @method \App\Model\Entity\DocumentCategoryFilesHistory newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\DocumentCategoryFilesHistory[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\DocumentCategoryFilesHistory|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\DocumentCategoryFilesHistory patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\DocumentCategoryFilesHistory[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\DocumentCategoryFilesHistory findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class DocumentCategoryFilesHistoryTable extends Table
{

    /**
     * Initialize method
     *
     * @param array $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config)
    {
        parent::initialize($config);        $this->setTable('document_category_files_history');        $this->setDisplayField('id');        $this->setPrimaryKey('id');
        $this->addBehavior('Timestamp');     
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator)
    {       $validator->integer('id')->allowEmpty('id', 'create');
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
        return $rules;
    }
    /**
     * Returns the database connection name to use by default.
     *
     * @return string
     */
    public static function defaultConnectionName()
    {
        return 'default_history';
    }}
