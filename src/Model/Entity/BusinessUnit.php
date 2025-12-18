<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * BusinessUnit Entity
 *
 * @property int $id
 * @property int $site_id
 * @property string $name
 * @property string $abbreviated_name
 * @property string $physical_street_address
 * @property string $physical_postal_code
 * @property string $physical_state
 * @property string $physical_city
 * @property string $physical_town
 * @property string $shipping_street_address
 * @property string $shipping_postal_code
 * @property string $shipping_state
 * @property string $shipping_city
 * @property string $shipping_town
 * @property string $telephone_number
 * @property string $fax_number
 * @property string $project_code_required
 * @property string $status
 * @property int $created_by
 * @property int $modified_by
 * @property \Cake\I18n\FrozenTime $created
 * @property \Cake\I18n\FrozenTime $modified
 *
 * @property \App\Model\Entity\Department[] $departments
 * @property \App\Model\Entity\Site $site
 * @property \App\Model\Entity\Tool[] $tools
 */
class BusinessUnit extends Entity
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
