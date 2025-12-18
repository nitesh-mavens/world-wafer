<?php
namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ChangePermission Model
 *
 * @property \App\Model\Table\UsersTable|\Cake\ORM\Association\BelongsTo $Users
 *
 * @method \App\Model\Entity\ChangePermission get($primaryKey, $options = [])
 * @method \App\Model\Entity\ChangePermission newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\ChangePermission[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\ChangePermission|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\ChangePermission patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\ChangePermission[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\ChangePermission findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class ChangePermissionTable extends Table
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

        $this->setTable('change_permission');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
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

    /*    $validator
            ->scalar('business_unit_access')
            ->requirePresence('business_unit_access', 'create')
            ->notEmpty('business_unit_access');

        $validator
            ->scalar('department_access')
            ->requirePresence('department_access', 'create')
            ->notEmpty('department_access');

        $validator
            ->scalar('document_access')
            ->requirePresence('document_access', 'create')
            ->notEmpty('document_access');

        $validator
            ->scalar('doc_category_access')
            ->requirePresence('doc_category_access', 'create')
            ->notEmpty('doc_category_access');

        $validator
            ->scalar('export_menu_access')
            ->requirePresence('export_menu_access', 'create')
            ->notEmpty('export_menu_access');

        $validator
            ->scalar('language_setting_access')
            ->requirePresence('language_setting_access', 'create')
            ->notEmpty('language_setting_access');

        $validator
            ->scalar('measurement_type_access')
            ->requirePresence('measurement_type_access', 'create')
            ->notEmpty('measurement_type_access');

        $validator
            ->scalar('measurement_type_unit_access')
            ->requirePresence('measurement_type_unit_access', 'create')
            ->notEmpty('measurement_type_unit_access');

        $validator
            ->scalar('manage_permission_access')
            ->requirePresence('manage_permission_access', 'create')
            ->notEmpty('manage_permission_access');

        $validator
            ->scalar('manage_monthly_report_access')
            ->requirePresence('manage_monthly_report_access', 'create')
            ->notEmpty('manage_monthly_report_access');

        $validator
            ->scalar('news_announcements_add_access')
            ->requirePresence('news_announcements_add_access', 'create')
            ->notEmpty('news_announcements_add_access');

        $validator
            ->scalar('organization_access')
            ->requirePresence('organization_access', 'create')
            ->notEmpty('organization_access');

        $validator
            ->scalar('process_area_access')
            ->requirePresence('process_area_access', 'create')
            ->notEmpty('process_area_access');

        $validator
            ->scalar('process_flow_access')
            ->requirePresence('process_flow_access', 'create')
            ->notEmpty('process_flow_access');

        $validator
            ->scalar('process_parameter_access')
            ->requirePresence('process_parameter_access', 'create')
            ->notEmpty('process_parameter_access');

        $validator
            ->scalar('process_param_unit_access')
            ->requirePresence('process_param_unit_access', 'create')
            ->notEmpty('process_param_unit_access');

        $validator
            ->scalar('recipes_access')
            ->requirePresence('recipes_access', 'create')
            ->notEmpty('recipes_access');

        $validator
            ->scalar('shipping_charges_access')
            ->requirePresence('shipping_charges_access', 'create')
            ->notEmpty('shipping_charges_access');

        $validator
            ->scalar('site_access')
            ->requirePresence('site_access', 'create')
            ->notEmpty('site_access');

        $validator
            ->scalar('smtp_access')
            ->requirePresence('smtp_access', 'create')
            ->notEmpty('smtp_access');

        $validator
            ->scalar('tools_access')
            ->requirePresence('tools_access', 'create')
            ->notEmpty('tools_access');

        $validator
            ->scalar('tools_area_access')
            ->requirePresence('tools_area_access', 'create')
            ->notEmpty('tools_area_access');

        $validator
            ->scalar('testserver_emails_access')
            ->requirePresence('testserver_emails_access', 'create')
            ->notEmpty('testserver_emails_access');

        $validator
            ->scalar('user_access')
            ->requirePresence('user_access', 'create')
            ->notEmpty('user_access');

        $validator
            ->scalar('wafer_type_access')
            ->requirePresence('wafer_type_access', 'create')
            ->notEmpty('wafer_type_access');

        $validator
            ->scalar('wafer_type_view_access')
            ->requirePresence('wafer_type_view_access', 'create')
            ->notEmpty('wafer_type_view_access');

        $validator
            ->dateTime('created_at')
            ->allowEmpty('created_at');

        $validator
            ->dateTime('modified_at')
            ->allowEmpty('modified_at'); */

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
       // $rules->add($rules->existsIn(['user_id'], 'Users'));
       
        $rules->add($rules->isUnique(['user_id']));
        return $rules;
    }
}
