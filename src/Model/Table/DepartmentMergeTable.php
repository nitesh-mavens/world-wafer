<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * DepartmentMerge Model
 *
 * @property \App\Model\Table\MergedDeptsTable|\Cake\ORM\Association\BelongsTo $MergedDepts
 * @property \App\Model\Table\NewDeptsTable|\Cake\ORM\Association\BelongsTo $NewDepts
 *
 * @method \App\Model\Entity\DepartmentMerge get($primaryKey, $options = [])
 * @method \App\Model\Entity\DepartmentMerge newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\DepartmentMerge[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\DepartmentMerge|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\DepartmentMerge patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\DepartmentMerge[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\DepartmentMerge findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class DepartmentMergeTable extends Table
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

        $this->setTable('department_merge');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

    /*    $this->belongsTo('MergedDepts', [
            'foreignKey' => 'merged_dept_id',
            'joinType' => 'INNER'
        ]);
        $this->belongsTo('NewDepts', [
            'foreignKey' => 'new_dept_id',
            'joinType' => 'INNER'
        ]);*/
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
            ->scalar('status')
            ->requirePresence('status', 'create')
            ->notEmpty('status');

        $validator
            ->integer('created_by')
            ->requirePresence('created_by', 'create')
            ->notEmpty('created_by');

        $validator
            ->integer('modified_by')
            ->allowEmpty('modified_by');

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
    //    $rules->add($rules->existsIn(['merged_dept_id'], 'MergedDepts'));
    //    $rules->add($rules->existsIn(['new_dept_id'], 'NewDepts'));

        return $rules;
    }
}
