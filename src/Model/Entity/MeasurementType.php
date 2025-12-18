<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * MeasurementType Entity
 *
 * @property int $id
 * @property string $measurement_type_name
 *
 * @property \App\Model\Entity\MeasurementTypeValue[] $measurement_type_values
 */
class MeasurementType extends Entity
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
