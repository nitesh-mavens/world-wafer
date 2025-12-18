<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * OrderTags Model
 *
 * @property \App\Model\Table\UserLogsTable|\Cake\ORM\Association\BelongsTo $Orders
 * @property \App\Model\Table\UserLogsTable|\Cake\ORM\Association\BelongsTo $Tags
 *
 * @method \App\Model\Entity\OrderTag get($primaryKey, $options = [])
 * @method \App\Model\Entity\OrderTag newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\OrderTag[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\OrderTag|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\OrderTag patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\OrderTag[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\OrderTag findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class UserLogsTable extends Table
{

        /**
     * Initialize method
     *
     * @param array $config The configuration for the Table.
     * @return void
     */
    public static function defaultConnectionName()  
    {
        return 'default_logs';
    }


    /**
     * Initialize method
     *
     * @param array $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config)
    {
        parent::initialize($config);

        $this->setTable('user_logs');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        
        $this->belongsTo('Users', [
            'foreignKey' => 'user_id'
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


}
