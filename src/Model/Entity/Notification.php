<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Notification Entity
 *
 * @property int $id
 * @property string $action
 * @property int $order_id
 * @property int $created_by
 *
 * @property \App\Model\Entity\Order $order
 * @property \App\Model\Entity\NotificationReadStatus[] $notification_read_status
 */
class Notification extends Entity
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
        'action' => true,
        'order_id' => true,
        'created_by' => true,
        'order' => true,
        'notification_read_status' => true
    ];
}
