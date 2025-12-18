<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * ProcessFlowDetailHistory Entity
 *
 * @property int $id
 * @property int $process_flow_id
 * @property int $recipe_id
 * @property int $tool_id
 * @property float $tool_cost
 * @property int $status
 * @property int $created_by
 * @property \Cake\I18n\FrozenTime $created
 * @property int $modified_by
 * @property \Cake\I18n\FrozenTime $modified
 *
 * @property \App\Model\Entity\ProcessFlow $process_flow
 * @property \App\Model\Entity\Recipe $recipe
 * @property \App\Model\Entity\Tool $tool
 */
class ProcessFlowDetailHistory extends Entity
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
