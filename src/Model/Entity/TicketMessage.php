<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * TicketMessage Entity
 *
 * @property int $id
 * @property string $msg
 * @property int $sender_id
 * @property int $ticket_id
 *
 * @property \App\Model\Entity\Sender $sender
 * @property \App\Model\Entity\Ticket $ticket
 */
class TicketMessage extends Entity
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
        'msg' => true,
        'sender_id' => true,
        'ticket_id' => true,
        'sender' => true,
        'ticket' => true
    ];
}
