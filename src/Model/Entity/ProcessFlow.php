<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * ProcessFlow Entity
 *
 * @property int $id
 * @property string $name
 * @property string $document
 * @property string $image
 * @property string $info
 * @property int $status
 * @property int $created_by
 * @property \Cake\I18n\FrozenTime $created_at
 * @property int $modified_by
 * @property \Cake\I18n\FrozenTime $modified_at
 *
 * @property \App\Model\Entity\ProcessFlowDetail[] $process_flow_details
 */
class ProcessFlow extends Entity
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
