<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ToolHistory Model
 *
 * @property \App\Model\Table\ToolsTable|\Cake\ORM\Association\BelongsTo $Tools
 * @property \App\Model\Table\ProcessTypesTable|\Cake\ORM\Association\BelongsTo $ProcessTypes
 * @property \App\Model\Table\HexesTable|\Cake\ORM\Association\BelongsTo $Hexes
 * @property \App\Model\Table\BusinessUnitsTable|\Cake\ORM\Association\BelongsTo $BusinessUnits
 * @property \App\Model\Table\DepartmentsTable|\Cake\ORM\Association\BelongsTo $Departments
 *
 * @method \App\Model\Entity\ToolHistory get($primaryKey, $options = [])
 * @method \App\Model\Entity\ToolHistory newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\ToolHistory[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\ToolHistory|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\ToolHistory patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\ToolHistory[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\ToolHistory findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class ToolHistoryTable extends Table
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

        $this->setTable('tool_history');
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
//        $rules->add($rules->existsIn(['tool_id'], 'Tools'));
//        $rules->add($rules->existsIn(['process_type_id'], 'ProcessTypes'));
//        $rules->add($rules->existsIn(['hex_id'], 'Hexes'));
//        $rules->add($rules->existsIn(['business_unit_id'], 'BusinessUnits'));
//        $rules->add($rules->existsIn(['department_id'], 'Departments'));
//
//        return $rules;
//    }
}
