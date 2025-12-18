<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * DocumentsCategory Entity
 *
 * @property int $id
 * @property string $category
 * @property string $description
 * @property int $status
 * @property int $created_by
 * @property \Cake\I18n\FrozenTime $created
 * @property \Cake\I18n\FrozenTime $modified
 */
class DocumentsCategory extends Entity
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
        'category' => true,
        'description' => true,
        'status' => true,
        'created_by' => true,
        'created' => true,
        'modified' => true
    ];
}
