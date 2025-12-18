<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ImecSettingHistory Model
 *
 * @property \App\Model\Table\ImecSettingsTable|\Cake\ORM\Association\BelongsTo $ImecSettings
 * @property \App\Model\Table\SitesTable|\Cake\ORM\Association\BelongsTo $Sites
 *
 * @method \App\Model\Entity\ImecSettingHistory get($primaryKey, $options = [])
 * @method \App\Model\Entity\ImecSettingHistory newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\ImecSettingHistory[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\ImecSettingHistory|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\ImecSettingHistory patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\ImecSettingHistory[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\ImecSettingHistory findOrCreate($search, callable $callback = null, $options = [])
 */
class ImecSettingHistoryTable extends Table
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

        $this->setTable('imec_setting_history');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->belongsTo('ImecSettings', [
            'foreignKey' => 'imec_setting_id'
        ]);
        $this->belongsTo('Sites', [
            'foreignKey' => 'site_id'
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
            ->scalar('cost_per_lot_turn')
            ->maxLength('cost_per_lot_turn', 100)
            ->allowEmpty('cost_per_lot_turn');

        $validator
            ->scalar('wafer_count_value')
            ->maxLength('wafer_count_value', 100)
            ->allowEmpty('wafer_count_value');



        return $validator;
    }


}
