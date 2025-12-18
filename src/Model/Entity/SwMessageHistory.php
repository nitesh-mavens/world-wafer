<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * SwMessageHistory Entity
 *
 * @property int $id
 * @property int $sw_message_id
 * @property int $sender_id
 * @property int $receiver_id
 * @property string $message
 * @property int|null $is_read
 * @property int $status
 * @property \Cake\I18n\FrozenTime $created_on
 * @property \Cake\I18n\FrozenTime|null $updated_on
 * @property int $sample_id
 *
 * @property \App\Model\Entity\SwMessage $sw_message
 */
class SwMessageHistory extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected $_accessible = [
        'sw_message_id' => true,
        'sender_id' => true,
        'receiver_id' => true,
        'message' => true,
        'is_read' => true,
        'status' => true,
        'created_on' => true,
        'updated_on' => true,
        'sample_id' => true,
        'sw_message' => true,
    ];
}
