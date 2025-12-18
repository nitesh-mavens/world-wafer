<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * WaitingTime Entity
 *
 * @property int $id
 * @property int $business_unit_id
 * @property int $order_id
 * @property string $status
 * @property int $time
 *
 * @property \App\Model\Entity\Order $order
 */
class WaitingTime extends Entity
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
        'business_unit_id' => true,
        'order_id' => true,
        'status' => true,
        'time' => true,
        'order' => true
    ];
}
