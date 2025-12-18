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
class ToolTagsTable extends Table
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

        $this->setTable('tool_tags');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->belongsTo('Tools', [
            'foreignKey' => 'id',
            'joinType' => 'INNER'
        ]);
            
    }


    public function  saveDataMultiple($dataArr){

        $tag_entity = $this->newEntities($dataArr);
        if($this->saveMany($tag_entity)){
            return true;
        }else{
            return false;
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

        return $validator;
    }
}
