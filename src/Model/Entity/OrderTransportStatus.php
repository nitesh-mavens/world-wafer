<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * OrderTransportStatus Entity
 *
 * @property int $id
 * @property int $status_for_site
 * @property string $status
 * @property string $status_name
 * @property int $sequence
 */
class OrderTransportStatus extends Entity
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
        'status_for_site' => true,
        'status' => true,
        'status_name' => true,
        'sequence' => true
    ];
}
