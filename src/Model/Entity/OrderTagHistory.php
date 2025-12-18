<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * OrderTagHistory Entity
 *
 * @property int $id
 * @property int $order_id
 * @property int $tag_id
 * @property \Cake\I18n\FrozenTime $created
 *
 * @property \App\Model\Entity\OrderTag $order_tag
 * @property \App\Model\Entity\Order $order
 * @property \App\Model\Entity\Tag $tag
 */
class OrderTagHistory extends Entity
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
        'order_id' => true,
        'tag_id' => true,
        'created' => true,
        'order_tag' => true,
        'order' => true,
        'tag' => true
    ];
}
