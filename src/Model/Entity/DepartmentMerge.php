<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * DepartmentMerge Entity
 *
 * @property int $id
 * @property int $merged_dept_id
 * @property int $new_dept_id
 * @property string $status
 * @property \Cake\I18n\FrozenTime $created
 * @property int $created_by
 * @property \Cake\I18n\FrozenTime $modified
 * @property int $modified_by
 *
 * @property \App\Model\Entity\MergedDept $merged_dept
 * @property \App\Model\Entity\NewDept $new_dept
 */
class DepartmentMerge extends Entity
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
