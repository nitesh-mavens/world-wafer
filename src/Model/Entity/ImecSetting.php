<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * ImecSetting Entity
 *
 * @property int $id
 * @property int $site_id
 * @property string $cost_per_ lot_turn
 * @property string $wafer_count_value
 * @property \Cake\I18n\FrozenTime $created_by
 * @property \Cake\I18n\FrozenTime $modified_by
 *
 * @property \App\Model\Entity\Site $site
 */
class ImecSetting extends Entity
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
