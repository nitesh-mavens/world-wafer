<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * UserHistory Entity
 *
 * @property int $id
 * @property int $user_id
 * @property string $phone
 * @property string $email
 * @property string $first_name
 * @property string $last_name
 * @property string $password
 * @property int $user_role_id
 * @property int $business_unit
 * @property int $department
 * @property string $siview_userid
 * @property string $remember_cookie
 * @property bool $remember_me
 * @property string $password_token
 * @property string $status
 * @property int $created_by
 * @property int $modified_by
 * @property int $approver_manager
 * @property string $employee_id
 * @property bool $is_verified
 * @property string $register_token
 * @property string $confirm_token
 * @property string $denied_note
 * @property string $update_on_verified
 * @property \Cake\I18n\FrozenTime $created
 * @property \Cake\I18n\FrozenTime $modified
 *
 * @property \App\Model\Entity\User $user
 * @property \App\Model\Entity\UserRole $user_role
 * @property \App\Model\Entity\Employee $employee
 */
class UserHistory extends Entity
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

    /**
     * Fields that are excluded from JSON versions of the entity.
     *
     * @var array
     */
    protected $_hidden = [
        'password'
    ];
}
