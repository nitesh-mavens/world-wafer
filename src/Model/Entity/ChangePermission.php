<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * ChangePermission Entity
 *
 * @property int $id
 * @property int $user_id
 * @property string $business_unit_access
 * @property string $department_access
 * @property string $document_access
 * @property string $doc_category_access
 * @property string $export_menu_access
 * @property string $language_setting_access
 * @property string $measurement_type_access
 * @property string $measurement_type_unit_access
 * @property string $manage_permission_access
 * @property string $manage_monthly_report_access
 * @property string $news_announcements_add_access
 * @property string $organization_access
 * @property string $process_area_access
 * @property string $process_flow_access
 * @property string $process_parameter_access
 * @property string $process_param_unit_access
 * @property string $recipes_access
 * @property string $shipping_charges_access
 * @property string $site_access
 * @property string $smtp_access
 * @property string $tools_access
 * @property string $tools_area_access
 * @property string $testserver_emails_access
 * @property string $user_manage_access
 * @property string $wafer_type_access
 * @property string $wafer_type_view_access
 * @property int $created
 * @property \Cake\I18n\FrozenTime $created_at
 * @property int $modified
 * @property \Cake\I18n\FrozenTime $modified_at
 *
 * @property \App\Model\Entity\User $user
 */
class ChangePermission extends Entity
{

    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array
     */
    /* protected $_accessible = [
        'user_id' => true,
        'business_unit_access' => true,
        'department_access' => true,
        'document_access' => true,
        'doc_category_access' => true,
        'export_menu_access' => true,
        'language_setting_access' => true,
        'measurement_type_access' => true,
        'measurement_type_unit_access' => true,
        'manage_permission_access' => true,
        'manage_monthly_report_access' => true,
        'news_announcements_add_access' => true,
        'organization_access' => true,
        'process_area_access' => true,
        'process_flow_access' => true,
        'process_parameter_access' => true,
        'process_param_unit_access' => true,
        'recipes_access' => true,
        'shipping_charges_access' => true,
        'site_access' => true,
        'smtp_access' => true,
        'tools_access' => true,
        'tools_area_access' => true,
        'testserver_emails_access' => true,
        'user_access' => true,
        'wafer_type_access' => true,
        'wafer_type_view_access' => true,
        'created' => true,
        'created_at' => true,
        'modified' => true,
        'modified_at' => true,
        'user' => true
    ]; */
    protected $_accessible = [
        '*' => true,
        'id' => false
    ];
}
