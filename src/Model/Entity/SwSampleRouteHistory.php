<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * SwSampleRouteHistory Entity
 *
 * @property int $id
 * @property int $sample_route_id
 * @property int $sample_id
 * @property string $route_id
 * @property string $project_name
 * @property string $document
 * @property string $status
 * @property \Cake\I18n\FrozenTime $created
 * @property int $created_by
 * @property \Cake\I18n\FrozenTime $modified
 * @property int $modified_by
 *
 * @property \App\Model\Entity\SampleRoute $sample_route
 * @property \App\Model\Entity\Sample $sample
 * @property \App\Model\Entity\Route $route
 */
class SwSampleRouteHistory extends Entity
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
        'id' => false,
    ];
}
