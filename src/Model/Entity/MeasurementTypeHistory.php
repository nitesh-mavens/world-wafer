<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * MeasurementTypeHistory Entity
 *
 * @property int $id
 * @property int $measurement_type_id
 * @property string $measurement_type_name
 * @property int $organization
 *
 * @property \App\Model\Entity\MeasurementType $measurement_type
 */
class MeasurementTypeHistory extends Entity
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
