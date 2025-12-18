<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * OrderTransportStatus Model
 *
 * @method \App\Model\Entity\OrderTransportStatus get($primaryKey, $options = [])
 * @method \App\Model\Entity\OrderTransportStatus newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\OrderTransportStatus[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\OrderTransportStatus|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\OrderTransportStatus patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\OrderTransportStatus[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\OrderTransportStatus findOrCreate($search, callable $callback = null, $options = [])
 */
class OrderTransportStatusTable extends Table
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

        $this->setTable('order_transport_status');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');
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
            ->integer('status_for_site')
            ->requirePresence('status_for_site', 'create')
            ->notEmpty('status_for_site');

        $validator
            ->scalar('status')
            ->maxLength('status', 255)
            ->requirePresence('status', 'create')
            ->notEmpty('status');

        $validator
            ->scalar('status_name')
            ->maxLength('status_name', 255)
            ->requirePresence('status_name', 'create')
            ->notEmpty('status_name');

        $validator
            ->integer('sequence')
            ->requirePresence('sequence', 'create')
            ->notEmpty('sequence');

        return $validator;
    }

    function getStatusNameByid($id){
        return $this->find()
            ->select(['status'])
            ->where(['id'=>$id])
            ->hydrate(false)
            ->first();
    }
    function getInitialStatus(){
        return $this->find()
            ->select(['status'])
            ->where(['id'=>1])
            ->hydrate(false)
            ->first();
    }
}
