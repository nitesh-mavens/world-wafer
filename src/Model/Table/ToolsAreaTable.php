<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ToolsArea Model
 *
 * @method \App\Model\Entity\ToolsArea get($primaryKey, $options = [])
 * @method \App\Model\Entity\ToolsArea newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\ToolsArea[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\ToolsArea|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\ToolsArea patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\ToolsArea[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\ToolsArea findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class ToolsAreaTable extends Table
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

        $this->setTable('tools_area');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');
            $this->belongsTo('Users', [
            'foreignKey' => 'created_by',
            'joinType' => 'INNER'
        ]);
            
        $this->belongsTo('BusinessUnits', [
            'foreignKey' => 'business_unit',
            'joinType' => 'INNER',
            'propertyName' => 'organization'
        ]);

        $this->belongsTo('Sites', [
            'foreignKey' => 'site_id',
            'joinType' => 'INNER'             
        ]);
    }

    public function beforeFind($event, $query, $options, $primary) {
        $order = $query->clause('order');
        if ($order === null || !count($order)) {
            $query->order([$this->alias() . '.area' => 'ASC']);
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
            ->scalar('area')
            ->requirePresence('area', 'create')
            ->notEmpty('area','Tool Area must be required!')
            ->add('area','not-blank',['rule' => 'notBlank','message' =>'Tool Area must be required!']);
        


        return $validator;
    }
}
