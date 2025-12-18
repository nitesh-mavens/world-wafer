<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * ImecSettingHistory Entity
 *
 * @property int $id
 * @property int $imec_setting_id
 * @property int $site_id
 * @property string $cost_per_lot_turn
 * @property string $wafer_count_value
 * @property int $created_by
 * @property int $modified_by
 *
 * @property \App\Model\Entity\ImecSetting $imec_setting
 * @property \App\Model\Entity\Site $site
 */
class ImecSettingHistory extends Entity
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
        'imec_setting_id' => true,
        'site_id' => true,
        'cost_per_lot_turn' => true,
        'wafer_count_value' => true,
        'created_by' => true,
        'modified_by' => true,
        'imec_setting' => true,
        'site' => true
    ];
}
