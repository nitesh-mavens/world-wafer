<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * PrNotification Entity
 *
 * @property int $id
 * @property string $plugin_name
 * @property string $module_name
 * @property int $record_id
 * @property string $notification_text
 * @property string $notification_link_text
 * @property string $notification_link_url
 * @property int $user_role_id
 * @property string $status
 * @property \Cake\I18n\FrozenTime $created_at
 * @property int $created_by
 * @property \Cake\I18n\FrozenTime $modified_at
 * @property int $modified_by
 *
 * @property \App\Model\Entity\Record $record
 * @property \App\Model\Entity\UserRole $user_role
 * @property \App\Model\Entity\PrNotificationStatus[] $pr_notification_status
 */
class PrNotification extends Entity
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
    protected $_accessible = [
        'plugin_name' => true,
        'module_name' => true,
        'record_id' => true,
        'notification_text' => true,
        'notification_link_text' => true,
        'notification_link_url' => true,
        'user_role_id' => true,
        'status' => true,
        'created_at' => true,
        'created_by' => true,
        'modified_at' => true,
        'modified_by' => true,
        'record' => true,
        'user_role' => true,
        'pr_notification_status' => true
    ];
}
