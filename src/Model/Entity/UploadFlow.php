<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * UploadFlow Entity
 *
 * @property int $id
 * @property string|null $flow_name
 * @property int|null $order_id
 * @property int|null $created_by
 * @property \Cake\I18n\FrozenTime|null $created_at
 *
 * @property \App\Model\Entity\Order $order
 */
class UploadFlow extends Entity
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
        'flow_name' => true,
        'user_id' => true,
        'order_id' => true,
        'status' => true,
        'file_name' => true,
        'created_by' => true,
        'created_at' => true,
        'order' => true,
    ];
}
