<?php
namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * DepartmentHistory Entity
 *
 * @property int $id
 * @property int $department_id
 * @property string $name
 * @property string $abbreviated_name
 * @property int $business_unit_id
 * @property string $provider_bu
 * @property string $approver_email_id
 * @property string $approver_user_id
 * @property string $sales_person_email
 * @property string $sales_person_id
 * @property string $ship_person_email
 * @property string $ship_person_id
 * @property string $purchase_person_email
 * @property string $purchase_person_id
 * @property string $ship_to_address
 * @property string $ship_from_address
 * @property string $status
 * @property int $last_order_count
 * @property string $successor_flag
 * @property int $created_by
 * @property int $modified_by
 * @property \Cake\I18n\FrozenTime $created
 * @property \Cake\I18n\FrozenTime $modified
 *
 * @property \App\Model\Entity\Department $department
 * @property \App\Model\Entity\BusinessUnit $business_unit
 * @property \App\Model\Entity\ApproverEmail $approver_email
 * @property \App\Model\Entity\ApproverUser $approver_user
 * @property \App\Model\Entity\SalesPerson $sales_person
 * @property \App\Model\Entity\ShipPerson $ship_person
 * @property \App\Model\Entity\PurchasePerson $purchase_person
 */
class DepartmentHistory extends Entity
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
