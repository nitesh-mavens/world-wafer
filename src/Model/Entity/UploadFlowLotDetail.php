<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * UploadFlowLotDetail Entity
 *
 * @property int $id
 * @property int $upload_flow_id
 * @property int $order_id
 * @property string $lot_id
 * @property string|null $assigned_lotid
 * @property int|null $es1
 * @property int|null $es2
 * @property int|null $es3
 * @property int|null $es4
 * @property int|null $es5
 * @property int|null $es6
 * @property int|null $es7
 * @property int|null $es8
 * @property int|null $es9
 * @property int|null $es10
 * @property int|null $es11
 * @property int|null $es12
 * @property int|null $es13
 * @property int|null $es14
 * @property int|null $es15
 * @property int|null $es16
 * @property int|null $es17
 * @property int|null $es18
 * @property int|null $es19
 * @property int|null $es20
 * @property int|null $es21
 * @property int|null $es22
 * @property int|null $es23
 * @property int|null $es24
 * @property int|null $es25
 * @property string|null $updated
 *
 * @property \App\Model\Entity\UploadFlow $upload_flow
 * @property \App\Model\Entity\Order $order
 * @property \App\Model\Entity\Lot $lot
 */
class UploadFlowLotDetail extends Entity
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
        'upload_flow_id' => true,
        'order_id' => true,
        'lot_id' => true,
        'assigned_lotid' => true,
        'es1' => true,
        'es2' => true,
        'es3' => true,
        'es4' => true,
        'es5' => true,
        'es6' => true,
        'es7' => true,
        'es8' => true,
        'es9' => true,
        'es10' => true,
        'es11' => true,
        'es12' => true,
        'es13' => true,
        'es14' => true,
        'es15' => true,
        'es16' => true,
        'es17' => true,
        'es18' => true,
        'es19' => true,
        'es20' => true,
        'es21' => true,
        'es22' => true,
        'es23' => true,
        'es24' => true,
        'es25' => true,
        'updated' => true,
        'upload_flow' => true,
        'order' => true,
        'lot' => true,
    ];
}
