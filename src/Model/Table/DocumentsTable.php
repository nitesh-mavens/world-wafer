<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Documents Model
 *
 * @method \App\Model\Entity\Document get($primaryKey, $options = [])
 * @method \App\Model\Entity\Document newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\Document[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Document|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Document patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Document[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\Document findOrCreate($search, callable $callback = null, $options = [])
 */
class DocumentsTable extends Table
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
        $this->addBehavior('Timestamp');
        $this->setTable('documents');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');
        $this->belongsTo('Users', [
            'foreignKey' => 'created_by',
            'joinType' => 'INNER'
        ]);
        $this->belongsTo('DocumentsCategory', [
            'foreignKey' => 'film_type',
            'joinType' => 'INNER'
        ]);
        
        $this->belongsTo('BusinessUnits', [
            'strategy' => 'select',
            'foreignKey' => 'access_level',
            'joinType' => 'LEFT'
        ]);
        
    }
    
    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationCreate(Validator $validator)
    {
        $validator
            ->integer('id')
            ->allowEmpty('id', 'create');

        $validator
            ->scalar('film_type')
            ->requirePresence('film_type', 'create')
            ->notEmpty('film_type');

        $validator
            ->requirePresence('file', 'create')
            ->notEmpty('file','Document file must be required!');

        return $validator;
    }
    
    public function validationUpdate(Validator $validator)
    {
            $validator
            ->scalar('film_type')
            ->requirePresence('film_type', 'create')
            ->notEmpty('film_type');
            return $validator;

    }
    
    public function validationStatus(Validator $validator)
    {
            return $validator;

    }
}
