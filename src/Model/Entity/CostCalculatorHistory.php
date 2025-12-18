<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * CostCalculatorHistory Entity
 *
 * @property int $id
 * @property int $cost_calculator_id
 * @property string $title
 * @property int $order_id
 * @property int $site_id
 * @property int $wafer_provided_by
 * @property int $wafer_id
 * @property float $wafer_cost
 * @property int $wafer_count
 * @property string $recipe_file
 * @property string $status
 * @property \Cake\I18n\FrozenTime $created
 * @property int $created_by
 * @property \Cake\I18n\FrozenTime $modified
 * @property int $modified_by
 *
 * @property \App\Model\Entity\CostCalculator $cost_calculator
 * @property \App\Model\Entity\Order $order
 * @property \App\Model\Entity\Site $site
 * @property \App\Model\Entity\Wafer $wafer
 */
class CostCalculatorHistory extends Entity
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
