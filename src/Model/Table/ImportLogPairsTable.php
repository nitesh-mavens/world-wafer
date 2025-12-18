<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ImportLogPairs Model
 *
 * @property \App\Model\Table\ImportLogsTable|\Cake\ORM\Association\BelongsTo $ImportLogs
 *
 * @method \App\Model\Entity\ImportLogPair get($primaryKey, $options = [])
 * @method \App\Model\Entity\ImportLogPair newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\ImportLogPair[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\ImportLogPair|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\ImportLogPair patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\ImportLogPair[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\ImportLogPair findOrCreate($search, callable $callback = null, $options = [])
 */
class ImportLogPairsTable extends Table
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

        $this->setTable('import_log_pairs');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->belongsTo('ImportLogs', [
            'foreignKey' => 'import_log_id'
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
            ->scalar('pairs')
            ->allowEmpty('pairs');

        $validator
            ->dateTime('created_at')
            ->requirePresence('created_at', 'create')
            ->notEmpty('created_at');

        return $validator;
    }


}
