<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * ToolEquivalentId Entity
 *
 * @property int $id
 * @property int $tools_id
 * @property int $tools_equivalent_id
 * @property bool $status
 * @property int $created_by
 * @property \Cake\I18n\FrozenTime $created
 * @property \Cake\I18n\FrozenTime $modified
 *
 * @property \App\Model\Entity\Tool $tool
 * @property \App\Model\Entity\ToolsEquivalent $tools_equivalent
 */
class ToolEquivalentId extends Entity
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
        'tools_id' => true,
        'tools_equivalent_id' => true,
        'status' => true,
        'created_by' => true,
        'created' => true,
        'modified' => true,
        'tool' => true,
        'tools_equivalent' => true
    ];
}
