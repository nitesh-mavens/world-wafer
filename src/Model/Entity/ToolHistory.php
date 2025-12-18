<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * ToolHistory Entity
 *
 * @property int $id
 * @property int $tool_id
 * @property string $process_type_id
 * @property string $tool_manufacturer
 * @property string $tool_name
 * @property string $hex_id
 * @property int $business_unit_id
 * @property int $department_id
 * @property string $tool_owner
 * @property string $tool_owner_email
 * @property string $area
 * @property string $application
 * @property string $tool_type
 * @property string $tool_image
 * @property string $processes
 * @property float $cost
 * @property int $processing_time
 * @property int $wait_time
 * @property string $Memo
 * @property int $status
 * @property int $created_by
 * @property int $modified_by
 * @property \Cake\I18n\FrozenTime $created
 * @property \Cake\I18n\FrozenTime $modified
 *
 * @property \App\Model\Entity\Tool $tool
 * @property \App\Model\Entity\ProcessType $process_type
 * @property \App\Model\Entity\Hex $hex
 * @property \App\Model\Entity\BusinessUnit $business_unit
 * @property \App\Model\Entity\Department $department
 */
class ToolHistory extends Entity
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
