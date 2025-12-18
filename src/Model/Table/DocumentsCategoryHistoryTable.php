<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * DocumentsCategoryHistory Model
 *
 * @property \App\Model\Table\DocumentsCategoriesTable|\Cake\ORM\Association\BelongsTo $DocumentsCategories
 *
 * @method \App\Model\Entity\DocumentsCategoryHistory get($primaryKey, $options = [])
 * @method \App\Model\Entity\DocumentsCategoryHistory newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\DocumentsCategoryHistory[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\DocumentsCategoryHistory|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\DocumentsCategoryHistory patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\DocumentsCategoryHistory[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\DocumentsCategoryHistory findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class DocumentsCategoryHistoryTable extends Table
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

        $this->setTable('documents_category_history');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');
        $this->hasMany('DocumentCategoryFilesHistory',[
            'foreignKey' => 'documents_category_id',
            'joinType' => 'LEFT'
        ]);
//        $this->belongsTo('DocumentsCategories', [
//            'foreignKey' => 'documents_category_id',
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
//        $rules->add($rules->existsIn(['documents_category_id'], 'DocumentsCategories'));
//
//        return $rules;
//    }
}
