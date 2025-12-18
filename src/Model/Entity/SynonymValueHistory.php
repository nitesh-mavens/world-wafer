<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * SynonymValueHistory Entity
 *
 * @property int $id
 * @property int $synonyms_id
 * @property int $parameter_id
 * @property int $parameter_values_id
 *
 * @property \App\Model\Entity\Synonym $synonym
 * @property \App\Model\Entity\Parameter $parameter
 * @property \App\Model\Entity\ParameterValue $parameter_value
 */
class SynonymValueHistory extends Entity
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
