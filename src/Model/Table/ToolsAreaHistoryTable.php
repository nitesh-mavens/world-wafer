<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ToolsAreaHistory Model
 *
 * @property \App\Model\Table\ToolsAreasTable|\Cake\ORM\Association\BelongsTo $ToolsAreas
 *
 * @method \App\Model\Entity\ToolsAreaHistory get($primaryKey, $options = [])
 * @method \App\Model\Entity\ToolsAreaHistory newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\ToolsAreaHistory[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\ToolsAreaHistory|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\ToolsAreaHistory patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\ToolsAreaHistory[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\ToolsAreaHistory findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class ToolsAreaHistoryTable extends Table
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

        $this->setTable('tools_area_history');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

//        $this->belongsTo('ToolsAreas', [
//            'foreignKey' => 'tools_area_id',
//            'joinType' => 'INNER'
//        ]);

        $this->belongsTo('Sites', [
            'strategy' => 'select',
            'propertyName' => 'sites',
            'className' => 'Sites',
            'foreignKey' => 'site_id',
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
//    public function buildRules(RulesChecker $rules)
//    {
//        $rules->add($rules->isUnique(['area']));
//        $rules->add($rules->existsIn(['tools_area_id'], 'ToolsAreas'));
//
//        return $rules;
//    }
}
