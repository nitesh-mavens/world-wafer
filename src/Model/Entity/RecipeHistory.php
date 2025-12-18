<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * RecipeHistory Entity
 *
 * @property int $id
 * @property int $recipe_id
 * @property string $recipe_name
 * @property string $pd_id
 * @property string $recipeid
 * @property string $routeid
 * @property int $business_unit_id
 * @property int $department_id
 * @property int $tool_id
 * @property string $recipe_type
 * @property int $recipe_depd_id
 * @property string $description
 * @property string $recipe_note
 * @property int $recipe_process_type
 * @property string $is_wafer
 * @property int $status
 * @property string $is_completed
 * @property int $created_by
 * @property int $modified_by
 * @property \Cake\I18n\FrozenTime $created
 * @property \Cake\I18n\FrozenTime $modified
 *
 * @property \App\Model\Entity\Recipe $recipe
 * @property \App\Model\Entity\Pd $pd
 * @property \App\Model\Entity\BusinessUnit $business_unit
 * @property \App\Model\Entity\Department $department
 * @property \App\Model\Entity\Tool $tool
 * @property \App\Model\Entity\RecipeDepd $recipe_depd
 */
class RecipeHistory extends Entity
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
