<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * ImportLogPair Entity
 *
 * @property int $id
 * @property int $import_log_id
 * @property string $pairs
 * @property \Cake\I18n\FrozenTime $created_at
 * @property \Cake\I18n\FrozenTime $modified_at
 *
 * @property \App\Model\Entity\ImportLog $import_log
 */
class ImportLogPair extends Entity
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
        'import_log_id' => true,
        'pairs' => true,
        'created_at' => true,
        'modified_at' => true,
        'import_log' => true
    ];
}
