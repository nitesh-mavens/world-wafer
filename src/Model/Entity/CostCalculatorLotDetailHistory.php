<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * CostCalculatorLotDetailHistory Entity
 *
 * @property int $id
 * @property string $cost_calculator_id
 * @property string $lot_id
 * @property int $order_id
 * @property int $es1
 * @property int $es2
 * @property int $es3
 * @property int $es4
 * @property int $es5
 * @property int $es6
 * @property int $es7
 * @property int $es8
 * @property int $es9
 * @property int $es10
 * @property int $es11
 * @property int $es12
 * @property int $es13
 * @property int $es14
 * @property int $es15
 * @property int $es16
 * @property int $es17
 * @property int $es18
 * @property int $es19
 * @property int $es20
 * @property int $es21
 * @property int $es22
 * @property int $es23
 * @property int $es24
 * @property int $es25
 * @property int $updated
 *
 * @property \App\Model\Entity\CostCalculator $cost_calculator
 * @property \App\Model\Entity\Lot $lot
 * @property \App\Model\Entity\Order $order
 */
class CostCalculatorLotDetailHistory extends Entity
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
