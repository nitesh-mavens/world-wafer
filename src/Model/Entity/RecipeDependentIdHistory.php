<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * RecipeDependentIdHistory Entity
 *
 * @property int $id
 * @property int $recipe_id
 * @property int $dependent_id
 * @property string $position
 * @property string $status
 * @property int $created_by
 * @property \Cake\I18n\FrozenTime $created
 * @property \Cake\I18n\FrozenTime $modified
 *
 * @property \App\Model\Entity\Recipe $recipe
 * @property \App\Model\Entity\Dependent $dependent
 */
class RecipeDependentIdHistory extends Entity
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
