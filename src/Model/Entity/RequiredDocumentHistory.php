<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * RequiredDocumentHistory Entity
 *
 * @property int $id
 * @property int $order_id
 * @property string $name
 * @property string $uploaded_document
 * @property string $note
 * @property string $status
 * @property int $created_by
 * @property int $modified_by
 * @property \Cake\I18n\FrozenTime $created_on
 * @property \Cake\I18n\FrozenTime $updated_on
 *
 * @property \App\Model\Entity\Order $order
 */
class RequiredDocumentHistory extends Entity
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
