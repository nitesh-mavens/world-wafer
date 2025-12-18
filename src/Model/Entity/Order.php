<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Order Entity
 *
 * @property int $id
 * @property string $request_id
 * @property int $wafer_count
 * @property string $program
 * @property string $project
 * @property string $priority_class
 * @property string $internal_priority
 * @property string $external_priority
 * @property string $coat_check
 * @property string $route
 * @property string $status
 * @property int $engineer_in_charge
 * @property string $wafer_type
 * @property int $witness_wafer
 * @property \Cake\I18n\FrozenDate $wafer_ship_date
 * @property \Cake\I18n\FrozenDate $processing_start_date
 * @property \Cake\I18n\FrozenDate $processing_complete_date
 * @property int $po_recived
 * @property int $financial_asset_flag
 * @property int $profit_asset_flag
 * @property int $expidite_flag
 * @property string $confidential_level
 * @property int $wafer_provided_by
 * @property int $shipping_flag
 * @property int $completed_flag
 *
 * @property \App\Model\Entity\Request $request
 * @property \App\Model\Entity\OrderDetail[] $order_details
 * @property \App\Model\Entity\OrderLotDetail[] $order_lot_details
 * @property \App\Model\Entity\WaferDetail[] $wafer_details
 */
class Order extends Entity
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
