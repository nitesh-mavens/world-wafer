<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * OrderHistory Entity
 *
 * @property int $id
 * @property int $order_id
 * @property string $request_id
 * @property int $wafer_count
 * @property float $wafer_processing_cost
 * @property float $shipping_cost
 * @property string $program
 * @property string $project
 * @property string $lotid
 * @property string $lotid_stat
 * @property int $department
 * @property string $priority_class
 * @property string $internal_priority
 * @property string $external_priority
 * @property string $coat_check
 * @property string $route
 * @property string $status
 * @property int $engineer_in_charge
 * @property bool $order_chargeable
 * @property string $stakeholders
 * @property string $stakeholder_users
 * @property int $wafer_type
 * @property float $wafer_cost
 * @property \Cake\I18n\FrozenDate $desired_date
 * @property int $witness_wafer
 * @property string $document
 * @property \Cake\I18n\FrozenDate $wafer_ship_date
 * @property \Cake\I18n\FrozenDate $processing_start_date
 * @property \Cake\I18n\FrozenDate $processing_complete_date
 * @property \Cake\I18n\FrozenDate $shipped_date
 * @property int $po_recived
 * @property int $financial_asset_flag
 * @property int $profit_asset_flag
 * @property int $expidite_flag
 * @property string $confidential_level
 * @property int $wafer_provided_by
 * @property int $shipping_flag
 * @property int $completed_flag
 * @property string $coming_from
 * @property string $shipping_to
 * @property int $created_by
 * @property int $user_session_id
 * @property int $modified_by
 * @property \Cake\I18n\FrozenTime $created
 * @property \Cake\I18n\FrozenTime $modified
 * @property int $is_deleted
 * @property string $note
 * @property \Cake\I18n\FrozenTime $time_for_avg
 *
 * @property \App\Model\Entity\Order $order
 * @property \App\Model\Entity\Request $request
 * @property \App\Model\Entity\UserSession $user_session
 */
class OrderHistory extends Entity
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
