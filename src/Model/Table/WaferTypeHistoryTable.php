<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * WaferTypeHistory Model
 *
 * @property \App\Model\Table\WaferTypesTable|\Cake\ORM\Association\BelongsTo $WaferTypes
 *
 * @method \App\Model\Entity\HistoryWaferType get($primaryKey, $options = [])
 * @method \App\Model\Entity\HistoryWaferType newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\HistoryWaferType[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\HistoryWaferType|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\HistoryWaferType patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\HistoryWaferType[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\HistoryWaferType findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class WaferTypeHistoryTable extends Table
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

        $this->setTable('wafer_type_history');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        //creating --Warning (512): Association property name "wafer_type" clashes with field of same name of table 
        //"history_wafer_types". You should explicitly specify the "propertyName" option. [CORE/src/ORM/Association.php, line 724]
        
//        $this->belongsTo('WaferTypes', [
//            'foreignKey' => 'wafer_type_id',
//            'joinType' => 'INNER'
//        ]);

           $this->belongsTo('Sites', [
            'strategy' => 'select',
            'propertyName' => 'Sites',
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
//        $rules->add($rules->existsIn(['wafer_type_id'], 'WaferTypes'));
//
//        return $rules;
//    }
}
