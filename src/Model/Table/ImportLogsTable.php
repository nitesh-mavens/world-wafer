<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ImportLogs Model
 *
 * @method \App\Model\Entity\ImportLog get($primaryKey, $options = [])
 * @method \App\Model\Entity\ImportLog newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\ImportLog[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\ImportLog|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\ImportLog patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\ImportLog[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\ImportLog findOrCreate($search, callable $callback = null, $options = [])
 */
class ImportLogsTable extends Table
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

        $this->setTable('import_logs');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

       $this->belongsTo('RollBackUser', [
            'propertyName' => 'Users',
            'className' => 'Users',
            'foreignKey' => 'rolled_back_by',
            'joinType' => 'LEFT'
        ]); 

        $this->hasOne('ImportLogPairs', [
            'foreignKey' => 'import_log_id',
            'joinType' => 'INNER'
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

        $validator
            ->scalar('sheet_name')
            ->maxLength('sheet_name', 255)
            ->allowEmpty('sheet_name');

        $validator
            ->scalar('file_name')
            ->maxLength('file_name', 255)
            ->allowEmpty('file_name');

        $validator
            ->scalar('import_module')
            ->maxLength('import_module', 50)
            ->allowEmpty('import_module');

        $validator
            ->dateTime('created_at')
            ->allowEmpty('created_at');

        $validator
            ->integer('created_by')
            ->allowEmpty('created_by');

        return $validator;
    }
}