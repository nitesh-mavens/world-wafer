<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * LanguageSetting Entity
 *
 * @property int $id
 * @property string $language_variable
 * @property string $lang_eng
 * @property string $lang_jap
 */
class LanguageSetting extends Entity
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
