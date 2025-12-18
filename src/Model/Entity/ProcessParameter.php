<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * ProcessParameter Entity
 *
 * @property int $id
 * @property int $process_type_id
 * @property string $parameter_name
 * @property string $description
 * @property string $keywords
 * @property bool $status
 *
 * @property \App\Model\Entity\ProcessType $process_type
 * @property \App\Model\Entity\ProcessParameterValue[] $process_parameter_values
 */
class ProcessParameter extends Entity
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
