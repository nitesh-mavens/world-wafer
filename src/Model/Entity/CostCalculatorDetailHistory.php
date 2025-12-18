<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * CostCalculatorDetailHistory Entity
 *
 * @property int $id
 * @property int $cost_calculator_id
 * @property int $order_id
 * @property int $cost_calculator_lot_details_id
 * @property int $recipe_id
 * @property float $tool_cost
 * @property int $s1
 * @property int $s2
 * @property int $s3
 * @property int $s4
 * @property int $s5
 * @property int $s6
 * @property int $s7
 * @property int $s8
 * @property int $s9
 * @property int $s10
 * @property int $s11
 * @property int $s12
 * @property int $s13
 * @property int $s14
 * @property int $s15
 * @property int $s16
 * @property int $s17
 * @property int $s18
 * @property int $s19
 * @property int $s20
 * @property int $s21
 * @property int $s22
 * @property int $s23
 * @property int $s24
 * @property int $s25
 *
 * @property \App\Model\Entity\CostCalculator $cost_calculator
 * @property \App\Model\Entity\Order $order
 * @property \App\Model\Entity\CostCalculatorLotDetail $cost_calculator_lot_detail
 * @property \App\Model\Entity\Recipe $recipe
 */
class CostCalculatorDetailHistory extends Entity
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
