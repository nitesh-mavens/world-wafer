<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * RecipeParameterValueHistory Entity
 *
 * @property int $id
 * @property int $recipe_id
 * @property int $process_type_id
 * @property int $process_parameter_id
 * @property int $process_parameter_value_id
 * @property int $status
 * @property int $created_by
 * @property \Cake\I18n\FrozenTime $created
 * @property \Cake\I18n\FrozenTime $modified
 *
 * @property \App\Model\Entity\Recipe $recipe
 * @property \App\Model\Entity\ProcessType $process_type
 * @property \App\Model\Entity\ProcessParameter $process_parameter
 * @property \App\Model\Entity\ProcessParameterValue $process_parameter_value
 */
class RecipeParameterValueHistory extends Entity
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
