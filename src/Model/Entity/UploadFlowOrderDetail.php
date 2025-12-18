<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * UploadFlowOrderDetail Entity
 *
 * @property int $id
 * @property int $upload_flow_id
 * @property int $order_lot_details_id
 * @property int $order_id
 * @property int|null $recipe_id
 * @property int|null $previous_recipe_id
 * @property string $flag
 * @property string $order_recipe_type
 * @property string|null $recipe_child_number
 * @property int|null $order_site_id
 * @property int|null $site_engineer
 * @property int|null $order_site_status
 * @property int $dependent_before_after
 * @property int $dependent_id
 * @property string|null $note
 * @property int|null $s1
 * @property int|null $s2
 * @property int|null $s3
 * @property int|null $s4
 * @property int|null $s5
 * @property int|null $s6
 * @property int|null $s7
 * @property int|null $s8
 * @property int|null $s9
 * @property int|null $s10
 * @property int|null $s11
 * @property int|null $s12
 * @property int|null $s13
 * @property int|null $s14
 * @property int|null $s15
 * @property int|null $s16
 * @property int|null $s17
 * @property int|null $s18
 * @property int|null $s19
 * @property int|null $s20
 * @property int|null $s21
 * @property int|null $s22
 * @property int|null $s23
 * @property int|null $s24
 * @property int|null $s25
 * @property float|null $tool_cost
 * @property string|null $imec_euv_time
 * @property string|null $imec_tem
 * @property float|null $imec_process_duration_wafer
 *
 * @property \App\Model\Entity\UploadFlow $upload_flow
 * @property \App\Model\Entity\OrderLotDetail $order_lot_detail
 * @property \App\Model\Entity\Order $order
 * @property \App\Model\Entity\Recipe $recipe
 * @property \App\Model\Entity\PreviousRecipe $previous_recipe
 * @property \App\Model\Entity\OrderSite $order_site
 * @property \App\Model\Entity\Dependent $dependent
 */
class UploadFlowOrderDetail extends Entity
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
        'upload_flow_lot_detail_id' => true,
        'recipe_id' => true,
        'previous_recipe_id' => true,
        'flag' => true,
        'order_recipe_type' => true,
        'recipe_child_number' => true,
        'order_site_id' => true,
        'site_engineer' => true,
        'order_site_status' => true,
        'dependent_before_after' => true,
        'dependent_id' => true,
        'note' => true,
        's1' => true,
        's2' => true,
        's3' => true,
        's4' => true,
        's5' => true,
        's6' => true,
        's7' => true,
        's8' => true,
        's9' => true,
        's10' => true,
        's11' => true,
        's12' => true,
        's13' => true,
        's14' => true,
        's15' => true,
        's16' => true,
        's17' => true,
        's18' => true,
        's19' => true,
        's20' => true,
        's21' => true,
        's22' => true,
        's23' => true,
        's24' => true,
        's25' => true,
        'tool_cost' => true,
        'imec_euv_time' => true,
        'imec_tem' => true,
        'imec_process_duration_wafer' => true,
        'upload_flow' => true,
        'order_lot_detail' => true,
        'order' => true,
        'recipe' => true,
        'previous_recipe' => true,
        'order_site' => true,
        'dependent' => true,
    ];
}
