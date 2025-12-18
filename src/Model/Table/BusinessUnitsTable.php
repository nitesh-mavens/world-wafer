<?php

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * BusinessUnits Model
 *
 * @property \App\Model\Table\SitesTable|\Cake\ORM\Association\BelongsTo $Sites
 * @property |\Cake\ORM\Association\HasMany $Bu
 * @property \App\Model\Table\DepartmentsTable|\Cake\ORM\Association\HasMany $Departments
 * @property |\Cake\ORM\Association\HasMany $Departments-old
 * @property |\Cake\ORM\Association\HasMany $Recipecsv
 * @property |\Cake\ORM\Association\HasMany $Recipecsvnew
 * @property |\Cake\ORM\Association\HasMany $Recipes
 * @property |\Cake\ORM\Association\HasMany $Recipes0204
 * @property |\Cake\ORM\Association\HasMany $Recipes2803
 * @property |\Cake\ORM\Association\HasMany $Recipescorrected
 * @property \App\Model\Table\ToolsTable|\Cake\ORM\Association\HasMany $Tools
 * @property |\Cake\ORM\Association\HasMany $WaitingTime
 *
 * @method \App\Model\Entity\BusinessUnit get($primaryKey, $options = [])
 * @method \App\Model\Entity\BusinessUnit newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\BusinessUnit[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\BusinessUnit|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\BusinessUnit patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\BusinessUnit[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\BusinessUnit findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class BusinessUnitsTable extends Table {

    /**
     * Initialize method
     *
     * @param array $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config) {
        parent::initialize($config);

        $this->setTable('business_units');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->hasMany('Departments', [
            'foreignKey' => 'business_unit_id'
        ]);
        $this->belongsTo('Sites', [
            // 'propertyName' => 'Sites',         
            'foreignKey' => 'site_id',
            'joinType' => 'INNER'
        ]);
        $this->hasMany('Bu', [
            'foreignKey' => 'business_unit_id'
        ]);
        
        $this->hasMany('Tools', [
            'foreignKey' => 'business_unit_id'
        ]);
    }

    public function beforeFind($event, $query, $options, $primary) {

        $query->order([$this->alias() . '.name' => 'ASC']);
        return $query;
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator) {
        $validator
                ->integer('id')
                ->allowEmpty('id', 'create');

        $validator
                ->scalar('name')
                ->maxLength('name', 255)
                ->requirePresence('name', true)
                ->notEmpty('name','Please enter a name!')
                ->add('name','not-blank',['rule' => 'notBlank','message' => 'Please enter Name!']);

        $validator
                ->scalar('abbreviated_name')
                ->maxLength('abbreviated_name', 255)
                ->requirePresence('abbreviated_name', 'create')
                ->notEmpty('abbreviated_name','Please enter Abbreviated Name!')
                ->add('abbreviated_name','not-blank',['rule' => 'notBlank','message' => 'Abbreviated Name must be required!'])
                ->add('abbreviated_name', 'custom', ['rule' => array('custom', '/^[a-z0-9 ]*$/i'),'message' => "Only Letters And Numbers Are Allowed."]);

        // $validator
        //         ->scalar('abbreviated_name')
        //         ->maxLength('abbreviated_name', 255)
        //         ->requirePresence('name', true)
        //         ->notEmpty('abbreviated_name','Please enter a abbreviated name!')
        //         ->add('abbreviated_name','not-blank',['rule' => 'notBlank','' => 'Please enter a abbreviated name!']);

        return $validator;
    }

    public function validationUser(Validator $validator) {
        $validator
                ->integer('id')
                ->allowEmpty('id', 'create');

        $validator
                ->scalar('name')
                ->requirePresence('name', 'create')
                ->notEmpty('name');

        return $validator;
    }

    public function validationStatus(Validator $validator) {
        return $validator;
    }

    public function buildRules(RulesChecker $rules) {
        $rules->add($rules->isUnique(['name','status']));
        $rules->add($rules->isUnique(['abbreviated_name','status']));
        return $rules;
    }

}
