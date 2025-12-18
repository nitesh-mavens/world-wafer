<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * TagHistory Entity
 *
 * @property int $id
 * @property int $tag_id
 * @property string $tag_name
 * @property int $site_id
 * @property string $description
 * @property int $status
 * @property int $created_by
 * @property \Cake\I18n\FrozenTime $created_at
 * @property int $modified_by
 * @property \Cake\I18n\FrozenTime $modfied_at
 *
 * @property \App\Model\Entity\Tag $tag
 * @property \App\Model\Entity\Site $site
 */
class TagHistory extends Entity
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
        'tag_id' => true,
        'tag_name' => true,
        'site_id' => true,
        'description' => true,
        'status' => true,
        'created_by' => true,
        'created_at' => true,
        'modified_by' => true,
        'modfied_at' => true,
        'tag' => true,
        'site' => true
    ];
}
