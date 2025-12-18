<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * DocumentsCategory Model
 *
 * @method \App\Model\Entity\DocumentsCategory get($primaryKey, $options = [])
 * @method \App\Model\Entity\DocumentsCategory newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\DocumentsCategory[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\DocumentsCategory|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\DocumentsCategory patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\DocumentsCategory[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\DocumentsCategory findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class DocumentsCategoryTable extends Table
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

        $this->setTable('documents_category');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');
        $this->belongsTo('Users', [
       'foreignKey' => 'created_by',
       'joinType' => 'INNER'
   ]);
      $this->belongsTo('BusinessUnits', [
            'foreignKey' => 'organization',
            'joinType' => 'INNER'
        ]);
        
        $this->hasMany('DocumentCategoryFiles', [
            'foreignKey' => 'document_categories_id',
            'joinType' => 'LEFT'
        ]);
    }

    public function beforeFind($event, $query, $options, $primary) {
        $order = $query->clause('order');
        if ($order === null || !count($order)) {
            $query->order([$this->alias() . '.category' => 'ASC']);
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
            ->scalar('category')
            ->requirePresence('category', 'create')
            ->notEmpty('category','Document category must be required!')
            ->add('category', 'not-blank', ['rule' => 'notBlank','message' => 'Document category must be required!']);
//            ->add('category', [
//                'characters' => [
//                    'rule' => ['custom', '/^[a-z0-9 ]*/'],
//                    'message' => 'Titles need to be at least 10 characters long',
//                ]
//            ]);
//            ->add('category',['custom'=>[
//                'rule' => array('custom', '/^[a-z0-9 ]*$/i'),
//                'message'  => 'Alphanumeric characters with spaces only'
//            ]
//                
//            ]);
        return $validator;
    }
}
