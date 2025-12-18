<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Recipe Entity
 *
 * @property int $id
 * @property string $recipe_name
 * @property int $recipeid
 * @property int $routeid
 * @property int $tool_id
 * @property string $recipe_type
 * @property int $recipe_depd_id
 * @property string $description
 * @property int $status
 * @property int $created_by
 * @property \Cake\I18n\FrozenTime $created
 * @property \Cake\I18n\FrozenTime $modified
 *
 * @property \App\Model\Entity\Tool $tool
 * @property \App\Model\Entity\RecipeDepd $recipe_depd
 * @property \App\Model\Entity\RecipeParameterValue[] $recipe_parameter_values
 * @property \App\Model\Entity\RecipeParameter[] $recipe_parameters
 */
class Recipe extends Entity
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
