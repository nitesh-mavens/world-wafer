<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * BuHistory Entity
 *
 * @property int $id
 * @property int $bu_id
 * @property string $name
 * @property int $business_unit_id
 * @property string $status
 * @property int $created_by
 * @property \Cake\I18n\FrozenTime $created
 * @property int $modified_by
 * @property \Cake\I18n\FrozenTime $modified
 *
 * @property \App\Model\Entity\Bus $bus
 * @property \App\Model\Entity\BusinessUnit $business_unit
 */
class BuHistory extends Entity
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
        'bu_id' => true,
        'name' => true,
        'business_unit_id' => true,
        'wip_limit' => true,
        'status' => true,
        'created_by' => true,
        'created' => true,
        'modified_by' => true,
        'modified' => true,
        'import_log_id' => true,
        'bus' => true,
        'business_unit' => true
    ];
}
