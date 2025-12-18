<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * ReminderEmail Entity
 *
 * @property int $id
 * @property int $order_id
 * @property \Cake\I18n\FrozenTime $created
 * @property string $comment
 *
 * @property \App\Model\Entity\Order $order
 */
class ReminderEmail extends Entity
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
        '*' => true,
        'id' => false
    ];
}
