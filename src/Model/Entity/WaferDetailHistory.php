<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * WaferDetailHistory Entity
 *
 * @property int $id
 * @property int $order_lot_details_id
 * @property int $order_id
 * @property string $wafer_id
 * @property string $w1
 * @property string $w2
 * @property string $w3
 * @property string $w4
 * @property string $w5
 * @property string $w6
 * @property string $w7
 * @property string $w8
 * @property string $w9
 * @property string $w10
 * @property string $w11
 * @property string $w12
 * @property string $w13
 * @property string $w14
 * @property string $w15
 * @property string $w16
 * @property string $w17
 * @property string $w18
 * @property string $w19
 * @property string $w20
 * @property string $w21
 * @property string $w22
 * @property string $w23
 * @property string $w24
 * @property string $w25
 *
 * @property \App\Model\Entity\OrderLotDetail $order_lot_detail
 * @property \App\Model\Entity\Order $order
 * @property \App\Model\Entity\Wafer $wafer
 */
class WaferDetailHistory extends Entity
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
