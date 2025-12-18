<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Synonym Entity
 *
 * @property int $id
 * @property string $name
 * @property int $created_by
 * @property int $modiefied_by
 * @property \Cake\I18n\FrozenTime $created
 * @property \Cake\I18n\FrozenTime $modified
 *
 * @property \App\Model\Entity\SynonymValue[] $synonym_values
 */
class Synonym extends Entity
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
