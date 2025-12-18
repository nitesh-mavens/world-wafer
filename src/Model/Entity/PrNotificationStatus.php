<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * PrNotificationStatus Entity
 *
 * @property int $id
 * @property int $pr_notification_id
 * @property int $user_id
 * @property int $is_read
 * @property \Cake\I18n\FrozenTime $read_at
 * @property \Cake\I18n\FrozenTime $created_at
 * @property int $created_by
 *
 * @property \App\Model\Entity\PrNotification $pr_notification
 * @property \App\Model\Entity\User $user
 */
class PrNotificationStatus extends Entity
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
        'pr_notification_id' => true,
        'user_id' => true,
        'is_read' => true,
        'read_at' => true,
        'created_at' => true,
        'created_by' => true,
        'pr_notification' => true,
        'user' => true
    ];
}
