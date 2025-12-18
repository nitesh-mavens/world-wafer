<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * WaferTypeHistory Entity
 *
 * @property int $id
 * @property int $wafer_type_id
 * @property string $description
 * @property float $cost
 * @property string $waferid
 * @property int $organization
 * @property int $status
 * @property int $created_by
 * @property int $modified_by
 * @property \Cake\I18n\FrozenTime $created
 * @property \Cake\I18n\FrozenTime $modified
 *
 * @property \App\Model\Entity\WaferType $wafer_type
 */
class WaferTypeHistory extends Entity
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
