<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Bu Entity
 *
 * @property int $id
 * @property string $name
 * @property int $business_unit_id
 * @property int $wip_limit
 * @property string $status
 * @property int $created_by
 * @property \Cake\I18n\FrozenTime $created
 * @property int $modified_by
 * @property \Cake\I18n\FrozenTime $modified
 * @property int $import_log_id
 *
 * @property \App\Model\Entity\BusinessUnit $business_unit
 */
class Bu extends Entity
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
