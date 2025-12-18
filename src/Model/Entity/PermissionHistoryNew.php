<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * PermissionHistoryNew Entity
 *
 * @property int $id
 * @property int $permission_id
 * @property int $role_id
 * @property string $access_name
 * @property string $permission_action
 * @property string $identify_token
 * @property string $status
 * @property \Cake\I18n\FrozenTime $created
 * @property \Cake\I18n\FrozenTime $modified
 *
 * @property \App\Model\Entity\Permission $permission
 * @property \App\Model\Entity\Role $role
 */
class PermissionHistoryNew extends Entity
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
