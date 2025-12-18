<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * ProcessParameterHistory Entity
 *
 * @property int $id
 * @property int $process_parameter_id
 * @property int $process_type_id
 * @property int $measurement_type_id
 * @property string $parameter_name
 * @property bool $include_in_recipe
 * @property bool $finite_options
 * @property string $description
 * @property string $keywords
 * @property int $organization
 * @property int $status
 * @property int $created_by
 * @property int $modified_by
 * @property \Cake\I18n\FrozenTime $created
 * @property \Cake\I18n\FrozenTime $modified
 *
 * @property \App\Model\Entity\ProcessParameter $process_parameter
 * @property \App\Model\Entity\ProcessType $process_type
 * @property \App\Model\Entity\MeasurementType $measurement_type
 */
class ProcessParameterHistory extends Entity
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
