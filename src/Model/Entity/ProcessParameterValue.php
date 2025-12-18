<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * ProcessParameterValue Entity
 *
 * @property int $id
 * @property int $process_parameter_id
 * @property string $parameter_value
 * @property string $description
 * @property bool $status
 *
 * @property \App\Model\Entity\ProcessParameter $process_parameter
 */
class ProcessParameterValue extends Entity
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
