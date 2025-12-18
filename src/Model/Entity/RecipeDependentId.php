<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * RecipeDependentId Entity
 *
 * @property int $id
 * @property int $recipe_id
 * @property int $dependent_id
 * @property string $status
 * @property int $created_by
 * @property \Cake\I18n\FrozenTime $created
 * @property \Cake\I18n\FrozenTime $modified
 *
 * @property \App\Model\Entity\Recipe $recipe
 * @property \App\Model\Entity\Dependent $dependent
 */
class RecipeDependentId extends Entity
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
        'recipe_id' => true,
        'dependent_id' => true,
        'status' => true,
        'created_by' => true,
        'created' => true,
        'modified' => true,
        'recipe' => true,
        'dependent' => true
    ];
}
