<?php

namespace App\Controller\Admin;

use App\Controller\AppController;
use Cake\Core\Configure;
use Cake\Core\Exception\Exception;
use Cake\Datasource\ConnectionManager;
use Cake\Event\Event;
use Cake\Filesystem\File;
use Cake\Filesystem\Folder;
use Cake\ORM\Entity;

/**
 * Orders Controller
 *
 * @property \App\Model\Table\OrdersTable $Orders
 *
 * @method \App\Model\Entity\Order[] paginate($object = null, array $settings = [])
 */
class OrdersImportController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Http\Response|void
     */
    public $components = array(
        'Auth' => array(
            'loginRedirect' => array(
                'controller' => 'dashboard',
                'action' => 'index',
            ),
            'logoutRedirect' => array(
                'controller' => 'users',
                'action' => 'login',
            ),
            'loginAction' => array(
                'controller' => 'users',
                'action' => 'login',
            ),
            'authenticate' => array(
                'Form' => array(
                    //'passwordHasher' => 'Blowfish',
                    'fields' => array('username' => 'email',
                        'password' => 'password'),
                    'userModel' => 'Users',
                ),
            ),
            'storage' => 'Session',
        ),
        'Cookie',
        'Custom',
        'History',
    );

    public function beforeFilter(Event $event)
    {
        parent::beforeFilter($event);
    }

    /** Import Process */
    public function import()
    {
        $user_main_role_id = $this->request->session()->read('user_main_role_id');
        $userid = $this->Auth->user('id');
        $businessUnitId = $this->Auth->user('business_unit');
        $current_user_id = $this->Auth->user('id');
        $current_user = $this->Auth->user();
        $import_folder = 'orders';
        $Data_to_insert = [];
        $Data_to_update = [];
        $sheetData = [];
        $head_data = [];
        $error = 0;
        $success = 0;
        $is_redo = 0;
        $japan_id = Configure::read('japan_id');
        $confidential = Configure::read('confidential_level');
        $billback_order_type = Configure::read('billback_order_type');
        $department_code_access = Configure::read('department_code_access');
        $all_cancellation_status = Configure::read('all_cancellation_status');
        $order_status_change_with_suggest = Configure::read('order_status_change_with_suggest');
        $status_for_report = Configure::read('status_for_report');
        $order_status_change_permission = Configure::read('order_status_change_permission');
        $discount_included_site_id = Configure::read('discount_included_site_id');
        $discountSiteValue = Configure::read('discount_site_value');
        $tiaSite = Configure::read('tia_site_id');
        $markupSite = Configure::read('markup_site_id');
        $markupSiteValue = Configure::read('markup_site_value');
        $discount_included_site_value = Configure::read('discount_site_value');
        $discountWaferCount = Configure::read('discount_wafer_count');
        $wafer_cost_not_included_site_id = Configure::read('wafer_cost_not_included_site_id');
        $round_up_cost_included_site_id = Configure::read('round_up_cost_included_site_id');
        $round_down_cost_included_site_id = Configure::read('round_down_cost_included_site_id');
        $wafer_count_discount_case = Configure::read('wafer_count_discount_case');
        if ($this->request->is('post')) {

            $connection = ConnectionManager::get('default');
            try {
                $posted_data = $this->request->data();
                if (!empty($posted_data)) {

                    if (!in_array($posted_data['file_name']['type'], array('text/csv', 'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'))) {/** Checking for valid file extention */
                        throw new Exception("Please upload valid csv,xlsx,xls file to proceed");
                    } else {
                        $filename = $posted_data['file_name']['name'];
                        if ($filename == '') {
                            throw new Exception("Please choose file.");
                        }
                        $tempname = $posted_data['file_name']['tmp_name'];
                        $file_data = $this->importFile($filename, $tempname, $import_folder);

                        if (!empty($file_data)) {/** checking if file data and file path exist */
                            $sheetData = (isset($file_data['sheetData'])) ? $file_data['sheetData'] : [];

                            $head_data = (!empty($sheetData)) ? array_shift($sheetData) : [];
                            $headCount = (!empty($head_data)) ? count($head_data) : 0;

                            if (!empty($sheetData)) {/** Checking if uploaded sheet empty */
                                 $countArr = (Configure::read('redo_enable') == 0) ? array(34,50):((Configure::read('lot_route_id_enable') == 0)?array(35,51):array(32,48));
                                 $cnt = (Configure::read('redo_enable') == 0) ? 34:((Configure::read('lot_route_id_enable') == 0)?35:32);
                                
                                if (!in_array($headCount,$countArr)) {
                                    //if($headCount!=29 && $headCount!=44){
                                    // print_r($headCount); exit;
                                    throw new Exception("Invalid file template");
                                } else {
                                    if ($headCount == $cnt) {
                                        $this->loadModel('Bu');
                                        $this->loadModel('Sites');
                                        $this->loadModel('Users');
                                        $this->loadModel('Roleusers');
                                        $this->loadModel('Departments');
                                        $this->loadModel('ShippingCharges');
                                        $this->loadModel('BusinessUnits');
                                        $this->loadModel('Orders');

                                        $internal_priority_array = array(2 => 'High', 1 => 'Medium', 0 => 'Normal');
                                        $all_sites = $this->Sites->find('all')->select(['id', 'site_name' => 'lower(site_name)'])->where(['status' => 0])->hydrate(false)->toArray();

                                        $requestor_array = $this->Users->find('all')->select(['id', 'full_name' => 'lower(CONCAT(`first_name`," ", `last_name`))']
                                        )->where(['status' => 0])->hydrate(false)->toArray();
                                        //echo "<pre>"; print_r($requestor_array); exit;
                                        $owner_array = $this->Roleusers->find('all')->select(['id', 'user_id', 'full_name' => 'lower(CONCAT(`first_name`," ", `last_name`))']
                                        )->where(['Users.status' => 0, 'role_id' => 2])->contain(['Users'])->hydrate(false)->toArray();

                                        foreach ($sheetData as $k => $v) {

                                            if (
                                                empty(trim($v[0])) &&
                                                empty(trim($v[1])) &&
                                                empty(trim($v[2])) &&
                                                empty(trim($v[3])) &&
                                                empty(trim($v[4])) &&
                                                empty(trim($v[5])) &&
                                                empty(trim($v[6])) &&
                                                empty(trim($v[7])) &&
                                                empty(trim($v[8])) &&
                                                empty(trim($v[9])) &&
                                                empty(trim($v[10])) &&
                                                empty(trim($v[11])) &&
                                                empty(trim($v[12])) &&
                                                empty(trim($v[13])) &&
                                                empty(trim($v[14])) &&
                                                empty(trim($v[15])) &&
                                                empty(trim($v[16])) &&
                                                empty(trim($v[17])) &&
                                                empty(trim($v[18])) &&
                                                empty(trim($v[19])) &&
                                                empty(trim($v[20])) &&
                                                empty(trim($v[21])) &&
                                                empty(trim($v[22])) &&
                                                empty(trim($v[23])) &&
                                                empty(trim($v[24])) &&
                                                empty(trim($v[25])) &&
                                                empty(trim($v[26])) &&
                                                empty(trim($v[27])) &&
                                                empty(trim($v[28])) &&
                                                empty(trim($v[29]))

                                            ) {
                                                unset($sheetData[$k]);
                                                continue; //skip the row if all columns are empty
                                            }

                                            $err = '';
                                            $id = (isset($v[0]) && trim($v[0]) != '') ? trim($v[0]) : null;
                                            $site_name = (isset($v[1]) && trim($v[1]) != '') ? trim($v[1]) : null;
                                            $request_id = (isset($v[2]) && trim($v[2]) != '') ? trim($v[2]) : null;
                                            $order_title = (isset($v[3]) && trim($v[3]) != '') ? trim($v[3]) : null;
                                            $requestor = (isset($v[4]) && trim($v[4]) != '') ? trim($v[4]) : null;
                                            $owner = (isset($v[5]) && trim($v[5]) != '') ? trim($v[5]) : null;
                                            $request_date = (isset($v[6]) && trim($v[6]) != '') ? trim($v[6]) : null;
                                            $processing_completion_date = (isset($v[7]) && trim($v[7]) != '') ? trim($v[7]) : null;
                                            $shipped_date = (isset($v[8]) && trim($v[8]) != '') ? trim($v[8]) : null;
                                            $recipie_count = (isset($v[9]) && trim($v[9]) != '') ? trim($v[9]) : null;
                                            $wafer_count = (isset($v[10]) && trim($v[10]) != '') ? trim($v[10]) : null;
                                            $status = (isset($v[11]) && trim($v[11]) != '') ? trim($v[11]) : null;
                                            $project_number = (isset($v[12]) && trim($v[12]) != '') ? trim($v[12]) : null;
                                            $department_code = (isset($v[13]) && trim($v[13]) != '') ? trim($v[13]) : null;
                                            $description = (isset($v[14]) && trim($v[14]) != '') ? trim($v[14]) : null;
                                            $tags = (isset($v[15]) && trim($v[15]) != '') ? trim($v[15]) : null;
                                            if(Configure::read('tag_enable') == 0){ 
                                            $redo_reason = (isset($v[16]) && trim($v[16]) != '') ? trim($v[16]) : null;
                                            $redo_request_id = (isset($v[17]) && trim($v[17]) != '') ? trim($v[17]) : null;
                                            $bu = (isset($v[18]) && trim($v[18]) != '') ? trim($v[18]) : null;
                                            $approver_manager = (isset($v[19]) && trim($v[19]) != '') ? trim($v[19]) : null;
                                            $phone = (isset($v[20]) && trim($v[20]) != '') ? trim($v[20]) : null;
                                            $expedite_flag = (isset($v[21]) && trim($v[21]) != '') ? trim($v[21]) : null;
                                            $confidential_level = (isset($v[22]) && trim($v[22]) != '') ? trim($v[22]) : null;
                                            $desired_delivery_date = (isset($v[23]) && trim($v[23]) != '') ? h($this->convertToDate($v[23])) : null;
                                            $committed_delivery_date = (isset($v[24]) && trim($v[24]) != '') ? h($this->convertToDate($v[24])) : null;
                                            $internal_priority = (isset($v[25]) && trim($v[25]) != '') ? trim($v[25]) : null;
                                            $shipping_to = (isset($v[26]) && trim($v[26]) != '') ? trim($v[26]) : null;
                                            $wafer_provided_by = (isset($v[27]) && trim($v[27]) != '') ? trim($v[27]) : null;
                                            $coming_from = (isset($v[28]) && trim($v[28]) != '') ? trim($v[28]) : null;
                                            $coat_check = (isset($v[29]) && trim($v[29]) != '') ? trim($v[29]) : null;
                                            $wafer_type = (isset($v[30]) && trim($v[30]) != '') ? trim($v[30]) : null;
                                            $order_chargable = (isset($v[31]) && trim($v[31]) != '') ? trim($v[31]) : null;
                                            $assigned_lot_id = (isset($v[32]) && trim($v[32]) != '') ? trim($v[32]) : null;

                                            $sheetData[$k][23] = $desired_delivery_date;
                                            $sheetData[$k][24] = $committed_delivery_date;
                                            }
                                            else {
                                            $bu = (isset($v[16]) && trim($v[16]) != '') ? trim($v[16]) : null;
                                            $approver_manager = (isset($v[17]) && trim($v[17]) != '') ? trim($v[17]) : null;
                                            $phone = (isset($v[18]) && trim($v[18]) != '') ? trim($v[18]) : null;
                                            $expedite_flag = (isset($v[19]) && trim($v[19]) != '') ? trim($v[19]) : null;
                                            $confidential_level = (isset($v[20]) && trim($v[20]) != '') ? trim($v[20]) : null;
                                            $desired_delivery_date = (isset($v[21]) && trim($v[21]) != '') ? h($this->convertToDate($v[21])) : null;
                                            $committed_delivery_date = (isset($v[22]) && trim($v[22]) != '') ? h($this->convertToDate($v[22])) : null;
                                            $internal_priority = (isset($v[23]) && trim($v[23]) != '') ? trim($v[23]) : null;
                                            $shipping_to = (isset($v[24]) && trim($v[24]) != '') ? trim($v[24]) : null;
                                            $wafer_provided_by = (isset($v[25]) && trim($v[25]) != '') ? trim($v[25]) : null;
                                            $coming_from = (isset($v[26]) && trim($v[26]) != '') ? trim($v[26]) : null;
                                            $coat_check = (isset($v[27]) && trim($v[27]) != '') ? trim($v[27]) : null;
                                            $wafer_type = (isset($v[28]) && trim($v[28]) != '') ? trim($v[28]) : null;
                                            $order_chargable = (isset($v[29]) && trim($v[29]) != '') ? trim($v[29]) : null;
                                            $assigned_lot_id = (isset($v[30]) && trim($v[30]) != '') ? trim($v[30]) : null;

                                            $sheetData[$k][21] = $desired_delivery_date;
                                            $sheetData[$k][22] = $committed_delivery_date;
                                            }
                                            $arrover_string = '';
                                            /** Validating Data */
                                            $err .= (is_null($id)) ? 'Cannot add new order, ' : '';
                                            if (!is_null($id)) {
                                                $err .= (is_null($site_name)) ? 'Site name is required, ' : '';
                                                $err .= (is_null($order_title)) ? 'Order title is required, ' : '';
                                                $err .= (is_null($expedite_flag)) ? 'Expidite flag value is required, ' : '';
                                                $err .= (is_null($bu)) ? 'Business unit is required, ' : '';
                                                //$err .= (!is_null($id) && is_null($committed_delivery_date))?'Commited delivery date is required in edit mode, ':'';
                                                $err .= (!is_null($id) && is_null($request_id)) ? 'Request Id is required, ' : '';
                                                $err .= (!is_null($request_id) && is_null($id)) ? 'Cannot add Request Id while creating order, ' : '';
                                                $err .= (!is_null($status) && is_null($id)) ? 'Cannot add Status while creating order, ' : '';

                                                $err .= (!is_null($assigned_lot_id) && is_null($id)) ? 'Cannot Assign lot id while creating order, ' : '';

                                                $err .= (!is_null($order_chargable) && is_null($id)) ? 'Cannot add Order Chargeable while creating order, ' : '';

                                                $err .= (!is_null($request_date) && is_null($id)) ? 'Request date field is read only, ' : '';
                                                $err .= (!is_null($processing_completion_date) && is_null($id)) ? 'Process Completion date field is read only, ' : '';
                                                $err .= (!is_null($shipped_date) && is_null($id)) ? 'Shipped date field is read only, ' : '';
                                                $err .= (is_null($shipping_to)) ? 'Shipping to address is required, ' : '';

                                                $err .= (!is_null($approver_manager) && is_null($id)) ? 'Approver Manager field is read only, ' : '';

                                                $err .= (!is_null($phone) && is_null($id)) ? 'Phone field is read only, ' : '';

                                                // print_r($confidential); exit;
                                                $err .= (!array_key_exists($confidential_level, $confidential)) ? 'Invalid Confidential Level, ' : '';

                                                $err .= (!in_array($internal_priority, $internal_priority_array)) ? 'Invalid Internal Priority Value, ' : '';

                                                /** confidential level */
                                                $confidential_level_val = (!is_null($confidential_level)) ? $confidential_level : "TEL";

                                                /** expedite flag */
                                                $expedite_flag_val = (strtolower($expedite_flag) == 'no') ? 0 : ((strtolower($expedite_flag) == 'yes') ? 1 : null);

                                                $err .= is_null($expedite_flag_val) ? 'Invalid Expidite flag, ' : '';
                                                // $confidential_level_val = (!is_null($confidential_level)) ? array_keys($confidential,$confidential_level) : "TEL";/** // confidential level */

                                                /** Internal Priority */
                                                $internal_priority_val = (!is_null($internal_priority)) ? array_keys($internal_priority_array, $internal_priority) : 0;
                                                /** //Internal Priority */
                                                $internal_priority_val = (!empty($internal_priority_val)) ? $internal_priority_val[0] : 0;
                                                if (!is_null($id)) {
                                                    $orderData = $this->Orders->find('all')->select(['id', 'request_id', 'status', 'order_type', 'po_recived', 'for_reports', 'process_qual_check'])->where(['id' => $id])->first();
                                                    $checkDuplicate = $this->searchArray($sheetData, [0 => $id]);
                                                    $err .= (count($checkDuplicate) > 1) ? 'Duplicate ID in sheet, ' : '';
                                                }
                                                /** Site check */
                                                $checkSiteId = $this->searchArray($all_sites, ['site_name' => $site_name]);
                                                $err .= (count($checkSiteId) == 0) ? 'Invalid site name, ' : '';
                                                $site_id = (!empty($checkSiteId)) ? $checkSiteId[0]['id'] : 0;

                                                if ($tags != '') {

                                                    $tags = explode(',', $tags);
                                                    $this->loadmodel('Tags');
                                                    $tag_id_arr = [];
                                                    foreach ($tags as $tagsValue) {
                                                        $tagsValue = trim($tagsValue);
                                                        if(strtolower($tagsValue) == 'redo') {
                                                            $is_redo = 1;
                                                            $err .= (is_null($redo_reason)) ? 'Redo reason is required, ' : '';
                                                            $err .= (is_null($redo_request_id)) ? 'Redo Request Id is required, ' : '';  
                                                        }
                                                        $getTags = $this->Tags->find()->select(['id'])
                                                            ->where([
                                                                'site_id' => $site_id,
                                                                'tag_name' => $tagsValue,
                                                                'status' => 0,
                                                            ])
                                                            ->first();

                                                        if (empty($getTags)) {

                                                            $tags_ar['site_id'] = $site_id;
                                                            $tags_ar['tag_name'] = $tagsValue;
                                                            $tags_ar['status'] = 0;
                                                            $tags_ar['created_by'] = $userid;

                                                            $tag_entity = $this->Tags->newEntity();
                                                            $tag_patched = $this->Tags->patchEntity($tag_entity, $tags_ar);
                                                            $tag_result = $this->Tags->save($tag_patched);

                                                            $tag_id_n = $tag_result->id;
                                                        } else {
                                                            $tag_id_n = $getTags->id;

                                                        }

                                                        $tag_id_arr[] = [
                                                            'tag_id' => $tag_id_n,
                                                            'order_id' => $id,
                                                        ];

                                                    }

                                                    //print_r($tag_id_arr);
                                                    $this->loadmodel('OrderTags');
                                                    $condition = array('order_id' => $id);
                                                    $this->OrderTags->deleteAll($condition, false);

                                                    if (!empty($tag_id_arr)) {
                                                        $entities = $this->OrderTags->newEntities($tag_id_arr);
                                                        $result = $this->OrderTags->saveMany($entities);

                                                    }
                                                }

                                                if (!is_null($desired_delivery_date)) {
                                                    $err .= $this->str_len('Desired Delivery Date', $desired_delivery_date, 10);
                                                    $result = $this->checkDateFormat($desired_delivery_date);
                                                    $err .= ($result) == 0 ? 'Invalid delivery date format, ' : '';
                                                }
                                                if (!is_null($committed_delivery_date)) {
                                                    $err .= $this->str_len('Committed Date', $committed_delivery_date, 10);
                                                    $result = $this->checkDateFormat($committed_delivery_date);
                                                    $err .= ($result) == 0 ? 'Invalid committed date format, ' : '';
                                                }
                                                /** Owner check */
                                                // if(strpos($owner, ' ') !== false) {
                                                //     $owner = explode(' ',$owner);
                                                //     $ownerfirst_name = isset($owner[0]) ? $owner[0] : '';
                                                //     $ownerlast_name = isset($owner[1]) ? $owner[1] : '';
                                                // }
                                                //echo $owner;
                                                //print_r($owner); exit;
                                                if (!is_null($owner)) {
                                                    $checkOwnerId = $this->searchArray($owner_array, ['full_name' => $owner]);
                                                    $err .= (count($checkOwnerId) == 0) ? 'Invalid Owner name, ' : '';
                                                    $owner_id = (!empty($checkOwnerId)) ? $checkOwnerId[0]['user_id'] : 0;
                                                }

                                                /** //Owner check */
                                                //print_r($checkOwnerId) ; exit;
                                                /** Requestor check */
                                                if (strpos($requestor, ' ') !== false) {
                                                    // $requestor = explode(' ',$requestor);
                                                    // $first_name = isset($requestor[0]) ? $requestor[0] : '';
                                                    // $last_name = isset($requestor[1]) ? $requestor[1] : '';
                                                }
                                                /** Requestor check */
                                                $checkRequestorId = $this->searchArray($requestor_array, ['full_name' => $requestor]);
                                                $err .= (count($checkRequestorId) == 0) ? 'Invalid requestor name, ' : '';
                                                if (count($checkRequestorId) == 1) {
                                                    $requestor_id = (!empty($checkRequestorId)) ? $checkRequestorId[0]['id'] : $userid;
                                                }
                                                if (count($checkRequestorId) > 1) {
                                                    $RequestorId = $this->searchArray($requestor_array, ['full_name' => $requestor, 'department' => $orderData['department']]);
                                                    $requestor_id = (!empty($RequestorId)) ? $RequestorId[0]['id'] : $userid;
                                                }

                                                $userData = $this->getUserBussinessUnitImport($requestor_id);
                                                // print_r($userData); exit;
                                                if (is_null($id)) {
                                                    if ($userData['project_code'] == 0) {
                                                        $err .= (is_null($project_number)) ? 'Project Number is required, ' : '';
                                                        $err .= (is_null($department_code)) ? 'Department Code is required, ' : '';
                                                    }
                                                }

                                                if ($userData['project_code'] == 1 && in_array($site_id, $japan_id)) {
                                                    $err .= (is_null($department_code)) ? 'Department Code is required, ' : '';
                                                }

                                                $wafer_provided_by_arr = $this->selectOrganization();
                                                //$wafer_provided_by = strtolower($wafer_provided_by);
                                                //    print_r($wafer_provided_by_arr);
                                                $wafer_provided_by = strtolower($wafer_provided_by);
                                                /** check wafer type */
                                                $wafer_provided_by_arr = $this->selectOrganization();
                                                $wafer_provided_by = $wafer_provided_by == 'ttca albany' ? 'TTCA Albany' : (strtolower($wafer_provided_by) == "customer" ? 'Customer' : '');
                                                $err .= (!in_array($wafer_provided_by, $wafer_provided_by_arr)) ? 'Invalid
										wafer provided by, ' : '';
                                                $wafer_provided_by_val = (!is_null($wafer_provided_by)) ? array_keys($wafer_provided_by_arr, $wafer_provided_by) : 1;

                                                $wafer_provided_by_val = (!empty($wafer_provided_by_val)) ? $wafer_provided_by_val[0] : 1;
                                                /** check wafer type */
                                                $err .= (is_null($wafer_type) && $wafer_provided_by_val != 0 && !in_array($site_id, $japan_id)) ? 'Wafer Type is required, ' : '';
                                                if (!in_array($site_id, $japan_id) && $wafer_provided_by_val != 0) {
                                                    $wafer_type_array = $this->selectWafersImport();
                                                    // if(strpos($wafer_type, ' / ') !== false) {
                                                    //     $wafer_type = explode(' / ',$wafer_type);
                                                    //     $wafer_name = isset($wafer_type[0]) ? $wafer_type[0] : '';
                                                    //     $wafer_id = isset($wafer_type[1]) ? $wafer_type[1] : '';
                                                    // }
                                                    //$wafer_type = htmlentities($wafer_type);
                                                    $checkWaferId = $this->searchArray($wafer_type_array, ['wafer_type' => $wafer_type]);

                                                    $err .= (count($checkWaferId) == 0) ? 'Invalid
										 wafer type, ' : '';
                                                    //echo $checkWaferId[0]['id']; exit;
                                                    $wafer_type_id = (!empty($checkWaferId)) ? $checkWaferId[0]['id'] : 0;
                                                    $wafer_cost = $this->getWaferCost($wafer_type_id);
                                                    // check wafer provided by

                                                }
                                                if ($wafer_provided_by_val == 0) {
                                                    $wafer_type_id = '';
                                                    $wafer_cost = "";
                                                }
                                                //echo $wafer_provided_by_val; exit;
                                                /** //check wafer type */

                                                /** Bu check */
                                                $checkBuId = $this->searchArray($userData['bu_unit'], ['name' => $bu]);
                                                $err .= (count($checkBuId) == 0) ? 'Invalid Business Unit, ' : '';
                                                $bunit_id = (!empty($checkBuId)) ? $checkBuId[0]['id'] : 0;
                                                if (!is_null($id)) {
                                                    $for_reports = $orderData['for_reports'];
                                                    $current_status = $orderData['status'];
                                                    if (in_array($orderData['order_type'], $billback_order_type)) {
                                                        $statuss = ($orderData['process_qual_check'] == 0) ? Configure::read('status_japan') : Configure::read('status_japan_wse');
                                                    } else {
                                                        $statuss = ($orderData['process_qual_check'] == 0) ? Configure::read('status') : Configure::read('status_wse');
                                                    }
                                                    //$statuss = (in_array($orderData['order_type'],$billback_order_type)) ? Configure::read('status_japan') : Configure::read('status');
                                                    /** Project Number */
                                                    if ((in_array($orderData['order_type'], $billback_order_type))) {
                                                        $err .= (is_null($project_number)) ? 'Project Number is required, ' : '';
                                                        if (in_array($site_id, $japan_id)) {
                                                            $err .= (is_null($department_code)) ? 'Department Code is required, ' : '';
                                                        }
                                                    }
                                                    /** order chargable */
                                                    $order_chargable_val = (strtolower($order_chargable) == 'yes') ? 1 : 0;
                                                    foreach ($statuss as &$value) {
                                                        $value = strtolower($value);
                                                        //echo $value;
                                                    }
                                                    // if(strtolower($status) == 'pending po') {
                                                    //     $status = 'Pending PO';
                                                    // }
                                                    $status = strtolower($status);
                                                    $err .= (!in_array($status, $statuss)) ? 'Invalid Status, ' : '';
                                                    $status = array_keys($statuss, $status);
                                                    $status = (!empty($status)) ? $status[0] : '';

                                                    if ($status != $current_status) {
                                                        $status_index = array_keys($statuss);
                                                        $status_index = array_combine(range(1, count($status_index)), array_values($status_index));
                                                        $statusIndexCurrent = array_search($status, $status_index);
                                                        $user_main_role_id = $this->request->session()->read('user_main_role_id');
                                                        if ((in_array($orderData['order_type'], $billback_order_type) || in_array($site_id, $japan_id)) && $status != "draft_order" && !in_array($user_main_role_id, $department_code_access)) {
                                                            if (!$department_code || $department_code == null || trim($department_code) == '') {
                                                                $err .= 'Department Code is required, ';
                                                            }
                                                        }

                                                        $checkpermission = $this->changeStatusPermission($id);
                                                        if ($checkpermission == 1 && !in_array($status, $all_cancellation_status) && !in_array($user_main_role_id, $order_status_change_with_suggest)) {
                                                            $err .= 'There may be empty recipes in this order. Please review and make it correct to move forward, ';
                                                        }

                                                        if ($statusIndexCurrent >= 2 && !in_array($status, $all_cancellation_status) && !in_array($user_main_role_id, $order_status_change_permission)) {
                                                            if (!$owner_id || $owner_id == 0) {
                                                                $err .= 'Please assign Owner. Unable to change order status!, ';
                                                            }
                                                        }

                                                        if (!in_array($user_main_role_id, $order_status_change_permission) && in_array($user_main_role_id, Configure::read('committed_date_access')) && $statusIndexCurrent >= 2 && !in_array($status, $all_cancellation_status)) {
                                                            if (!$committed_delivery_date || $committed_delivery_date == null) {
                                                                //$err .= 'Committed Delivery Date Required. Unable to change order status!, ';
                                                            }
                                                        }

                                                        if ($status == "shipped") {
                                                            if ($order_chargable_val == 1 && $orderData['order_type'] != 0) {
                                                                if ($orderData['po_recived'] == 1) {
                                                                    $status_val = $status;
                                                                    $shipped_date = date('Y-m-d');
                                                                    $modified_by = $current_user_id;
                                                                } else {
                                                                    if (!in_array($user_main_role_id, $order_status_change_permission)) {
                                                                        $err .= 'PO not recieved. Unable to change order status!, ';
                                                                    } else {
                                                                        $status_val = $status;
                                                                        $shipped_date = date('Y-m-d');
                                                                        $modified_by = $current_user_id;

                                                                    }
                                                                }
                                                            } else {
                                                                $status_val = $status;
                                                                $shipped_date = date('Y-m-d');
                                                                $modified_by = $current_user_id;
                                                            }

                                                        } else {
                                                            if ($status == "order_received") {
                                                                $status_val = $status;
                                                                $modified_by = $current_user_id;
                                                            } else {
                                                                $status_val = $status;
                                                                $shipped_date = '';
                                                                $modified_by = $current_user_id;
                                                            }
                                                        }

                                                        if (in_array($status, $status_for_report) && $orderData['for_reports'] == null) {
                                                            $for_reports = date('Y-m-d H:i:s');
                                                        }
                                                        if (!in_array($status, $status_for_report)) {
                                                            $for_reports = null;
                                                        }

                                                        // SOC multi site
                                                        if (in_array($status, $status_for_report)) {
                                                            $this->loadModel('OrderDetails');
                                                            $order_site_status_error = false;
                                                            $orderDetails = $this->OrderDetails->find()->select(['order_site_status', 'order_site_id'])->where(['order_id' => $id, 'order_recipe_type' => 1])->hydrate(false)->toArray();
                                                            if (count($orderDetails) > 0) {
                                                                if ($order['order_site_status'] == 0) {
                                                                    $order_site_status_error = true;
                                                                }
                                                                foreach ($orderDetails as $orderDetail) {
                                                                    if (empty($orderDetail['order_site_status'])) {
                                                                        $order_site_status_error = true;
                                                                    }
                                                                }
                                                                if ($order_site_status_error) {
                                                                    $err .= 'Please mark all sites completed in Lot Process Status before moving to Shipped or Order Received,  ';

                                                                }

                                                            }

                                                        }
                                                        // EOC multi site

                                                        if ($status == "order_received" && $orderData['status'] != "shipped") {
                                                            $err .= 'Please move the request to Shipped before moving to Order Received, ';
                                                        }

                                                        if ($status != "pending_wafer_service_approval" && $orderData['status'] == "draft_order") {
                                                            $err .= 'Cannot only move to Pending Wafer Service Approval, ';
                                                        }

                                                        if (in_array($orderData['order_type'], $billback_order_type) && $status == 'pending_manager_approval') {
                                                            $rememberString = $this->Custom->generateRandomString(20);
                                                            $arrover_string = $rememberString;
                                                        }

                                                    } else {
                                                        $status_val = $status;
                                                    }

                                                    /** // status check */

                                                    /** Request Id check */
                                                    if (!is_null($request_id)) {
                                                        if ($request_id != $orderData['request_id']) {
                                                            $data = $this->Orders->find()
                                                                ->where([
                                                                    'request_id' => $request_id,
                                                                    'id !=' => $id,
                                                                ])->first();
                                                            $err .= (!empty($data)) ? 'Request Id already Taken, ' : '';
                                                        }
                                                    }

                                                }

                                                //    if(is_null($id)) {

                                                //        $status_val = 'draft_order';
                                                //        $order_chargable_val = 1;
                                                /** Create Request Id */
                                                $userDetail = $this->Users->find()->where(['id' => $requestor_id])->hydrate(false)->first();
                                                $bu_id = $userDetail['business_unit'];
                                                $businessDetail = $this->BusinessUnits->find()->where(['id' => $bu_id])->hydrate(false)->first();
                                                $bu_abbr = $businessDetail['abbreviated_name'];
                                                $dp_id = $userDetail['department'];
                                                /*
                                                $departmentDetail = $this->Departments->find()->where(['id' => $dp_id])->hydrate(false)->first();
                                                $dp_abbr = $departmentDetail['abbreviated_name'];
                                                $charges = $this->ShippingCharges->find()->where(['organization' => $bu_id])->first();
                                                $department = (isset($dp_id)) ? $dp_id : 0;
                                                if (!empty($charges->charge)) {
                                                    $shipping_cost = $charges->charge;
                                                }

                                                $ordertotal = (isset($departmentDetail['last_order_count'])) ? $departmentDetail['last_order_count'] : 0;
                                                $last_count = str_pad($ordertotal + 1, 3, '0', STR_PAD_LEFT);
                                                $new_request_id = $departmentDetail['successor_flag'] . '-' . $last_count;

                                                if ($new_request_id && !empty($departmentDetail)) {
                                                    $new_request_id = $this->checkRequestId($departmentDetail, $new_request_id);
                                                }
                                                /** // Create Request Id */

                                                /** check order type */
                                                $sitesData = $this->BusinessUnits->find()->select(['Sites.id', 'BusinessUnits.project_code_required'])->contain(['Sites'])->where(['BusinessUnits.id' => $businessUnitId])->hydrate(false)->first();
                                                $order_type = $sitesData['project_code_required'];

                                                //    }
                                            }
                                            //echo $status_val; exit;
                                            if (trim($err) != '') {$error++;
                                                $err = rtrim($err, ', ');}
                                            $sheetData[$k]['errors'] = $err;
                                            /** //Validating Data */

                                            /** Setting data array  */
                                            if (is_null($id)) {
                                                $Data_to_insert[] = [
                                                    'request_id' => $new_request_id,
                                                    'site_id' => $site_id,
                                                    'bu_id' => $bunit_id,
                                                    'department' => $department,
                                                    'order_type' => $order_type,
                                                    'project_number' => $project_number,
                                                    'wafer_count' => $wafer_count,
                                                    'program' => $order_title,
                                                    'project' => $description,
                                                    'expidite_flag' => $expedite_flag_val,
                                                    'confidential_level' => $confidential_level_val,
                                                    'internal_priority' => $internal_priority_val,
                                                    'engineer_in_charge' => $owner_id,
                                                    'order_chargeable' => $order_chargable_val,
                                                    'wafer_provided_by' => $wafer_provided_by_val,
                                                    'wafer_type' => $wafer_type_id,
                                                    'wafer_cost' => $wafer_cost,
                                                    'coat_check' => $coat_check,
                                                    'user_session_id' => $current_user_id,
                                                    'shipping_to' => $shipping_to,
                                                    'dept_code' => $department_code,
                                                    'status' => $status_val,
                                                    'created_by' => $requestor_id,
                                                ];

                                            } else {
                                                $Data_to_update[] = [
                                                    'id' => $id,
                                                    //'request_id' => $request_id,
                                                    'site_id' => $site_id,
                                                    'bu_id' => $bunit_id,
                                                    'project_number' => $project_number,
                                                    //'wafer_count' => $wafer_count,
                                                    'program' => $order_title,
                                                    'project' => $description,
                                                    'engineer_in_charge' => $owner_id,
                                                    'confidential_level' => $confidential_level_val,
                                                    'internal_priority' => $internal_priority_val,
                                                    'expidite_flag' => $expedite_flag_val,
                                                    'order_chargeable' => $order_chargable_val,
                                                    'wafer_provided_by' => $wafer_provided_by_val,
                                                    'committed_delivery_date' => $committed_delivery_date,
                                                    'desired_date' => $desired_delivery_date,
                                                    'wafer_type' => $wafer_type_id,
                                                    'coat_check' => $coat_check,
                                                    'shipping_to' => $shipping_to,
                                                    'dept_code' => $department_code,
                                                    'status' => $status_val,
                                                    'modified_by' => $current_user_id,
                                                    'for_reports' => $for_reports,
                                                    'redo_reason' => $redo_reason,
                                                    'redo_request_id' => $redo_request_id,
                                                    //'shipped_date' => $shipped_date,
                                                    'arrover_string' => $arrover_string,
                                                    'wafer_cost' => $wafer_cost,
                                                    'modified' => date('Y-m-d H:i:s'),
                                                ];
                                            }

                                            /** //Setting data array  */

                                        }

                                        if ($error == 0) {

                                            $connection->begin();

                                            /** Adding Import Log  */
                                            $logData = [
                                                'sheet_name' => $filename,
                                                'file_name' => $file_data['filename'],
                                                'import_module' => $import_folder,
                                                'created_by' => $current_user_id,
                                                'created_at' => date('Y-m-d H:i:s'),
                                            ];
                                            $this->loadModel('ImportLogs');
                                            $log_entity = $this->ImportLogs->newEntity();
                                            $log_patched = $this->ImportLogs->patchEntity($log_entity, $logData);
                                            $log_result = $this->ImportLogs->save($log_patched);
                                            /** //Adding Import Log  */

                                            if ($log_result) {

                                                $import_log_id = $log_result->id;
                                                $Data_to_insert = array_map(function ($arr) use ($import_log_id) {return $arr + ['import_log_id' => $import_log_id];}, $Data_to_insert);
                                                $Data_to_update = array_map(function ($arr) use ($import_log_id) {return $arr + ['import_log_id' => $import_log_id];}, $Data_to_update);

                                                /** Adding new records */
                                                /*if(!empty($Data_to_insert)){
                                                foreach($Data_to_insert as $key=>$val){
                                                // print_r($val); die();
                                                $entity =  $this->Orders->newEntity();
                                                $patched = $this->Orders->patchEntity($entity, $val);
                                                $patched->wafer_type = $val['wafer_type'];
                                                $result = $this->Orders->save($patched);

                                                if($result) {
                                                // Saving history
                                                $this->loadModel('OrderLotDetails');
                                                $this->loadModel('WaferDetails');
                                                $this->loadModel('OrderDetails');

                                                $orderid = $result->id;

                                                $order_lot_detail = $this->OrderLotDetails->newEntity();
                                                $order_lot_detail_add = $this->OrderLotDetails->patchEntity($order_lot_detail, $val);
                                                $order_lot_detail_add->order_id = $orderid;
                                                $order_lot_detail_add->lot_id = "Lot-1";
                                                $order_lot_detail_add->updated = 1;
                                                for ($j = 1; $j <= 25; $j++) {;
                                                $slotenabled_value =  1;
                                                $column = "es" . $j;
                                                $order_lot_detail_add->$column = $slotenabled_value;

                                                }
                                                $order_detail = $this->OrderLotDetails->save($order_lot_detail_add);
                                                $order_detail_id = $order_detail->id;

                                                if (!empty($order_detail_id)) {
                                                $wafer_detail = $this->WaferDetails->newEntity();
                                                $wafer_detail_add = $this->WaferDetails->patchEntity($wafer_detail, $val);
                                                $wafer_detail_add->order_id = $orderid;
                                                $wafer_detail_add->order_lot_details_id = $order_detail_id;
                                                $wafer_details = $this->WaferDetails->save($wafer_detail_add);
                                                }

                                                $order_detail = $this->OrderDetails->newEntity();
                                                $order_detail_add = $this->OrderDetails->patchEntity($order_detail, $val);
                                                $order_detail_add->order_lot_details_id = $order_detail_id;
                                                $order_detail_add->order_id = $orderid;
                                                $order_detail_add->tool_cost = 0;
                                                $order_detail_add->recipe_id = 0;
                                                for ($s = 1; $s <= 25; $s++) {
                                                $slot = "slot" . $s;
                                                $slot_value = "s" . $s;
                                                $order_detail_add->$slot_value = 1;
                                                }

                                                $order_detail_save = $this->OrderDetails->save($order_detail_add);
                                                $modelArray = array('OrderLotDetails', 'WaferDetails', 'OrderDetails', 'RequiredDocuments', 'OrderNotes');
                                                $historyData = $this->History->fetchHistoryData('Orders',$result->id,'id',$modelArray);
                                                if($historyData){

                                                if ($historyData) {
                                                $this->History->saveHistoryData($result->id, $historyData, 'OrderHistory', 'order_id', 'order_lot_details', 'wafer_details', 'order_details', 'OrderLotDetailHistory', 'WaferDetailHistory', 'OrderDetailHistory', 'order_lot_details_id', 'required_documents', 'RequiredDocumentHistory', 'order_notes', 'OrderNoteHistory');
                                                }
                                                }
                                                }

                                                }

                                                }*/
                                                /** //Adding new records */

                                                foreach ($Data_to_update as $kk => $vv) {
                                                    /** Saving single product */
                                                    $modelArray = array('OrderLotDetails', 'WaferDetails', 'OrderDetails', 'RequiredDocuments', 'OrderNotes', 'OrderTags');
                                                    $this->History->check_previous_order_history('Orders', 'id', $vv['id'], 'OrderHistory', 'order_id', $vv['id'], $modelArray, 'order_lot_details', 'wafer_details', 'order_details', 'OrderLotDetailHistory', 'WaferDetailHistory', 'OrderDetailHistory', 'order_lot_details_id', 'required_documents', 'RequiredDocumentHistory', 'order_notes', 'OrderNoteHistory');
                                                    $entity = $this->Orders->find('all')->where(['id' => $vv['id']])->first();
                                                    $patched = $this->Orders->patchEntity($entity, $vv);
                                                    $patched->wafer_type = $vv['wafer_type'];
                                                    $result = $this->Orders->save($patched);
                                                    $historyData = $this->History->fetchHistoryData('Orders', $vv['id'], 'id', $modelArray);
                                                    if ($historyData) {
                                                        $this->History->saveHistoryData($vv['id'], $historyData, 'OrderHistory', 'order_id', 'order_lot_details', 'wafer_details', 'order_details', 'OrderLotDetailHistory', 'WaferDetailHistory', 'OrderDetailHistory', 'order_lot_details_id', 'required_documents', 'RequiredDocumentHistory', 'order_notes', 'OrderNoteHistory', 'order_id', 'order_tags', 'OrderTagHistory');
                                                    }

                                                    /** //Saving single product */
                                                }

                                                /** Moving file to folder */
                                                $path = WWW_ROOT . 'import-log-files/' . $import_folder . '/';
                                                $dir = new Folder($path, true, 0777);
                                                $uploadPath = $dir->path;
                                                $uploadFile = $uploadPath . $file_data['filename'];
                                                rename($file_data['filepath'], $uploadFile);
                                                /** //Moving file to folder */

                                                $connection->commit();
                                                $success = 1;
                                                $msg = 'Data Imported Successfully';
                                                $this->Flash->success(__($msg));

                                            } else {
                                                $msg = 'Unable to insert data! please contact administrator';
                                                $this->Flash->error(__($msg));
                                            }

                                        } else {
                                            $msg = 'Error!!! Kindly re-verify the sheet data. There is error in ' . $error . ' row(s) of the imported sheet';
                                            $this->Flash->error(__($msg));
                                        }

                                    }

                                    /** BOC - new template */
                                    else {
                                        $this->loadModel('Bu');
                                        $this->loadModel('Sites');
                                        $this->loadModel('Users');
                                        $this->loadModel('Roleusers');
                                        $this->loadModel('Departments');
                                        $this->loadModel('ShippingCharges');
                                        $this->loadModel('BusinessUnits');
                                        $this->loadModel('Orders');
                                        $this->loadModel('OrderLotDetails');

                                        $internal_priority_array = array(2 => 'High', 1 => 'Medium', 0 => 'Normal');
                                        $all_sites = $this->Sites->find('all')->select(['id', 'site_name' => 'lower(site_name)'])->where(['status' => 0])->hydrate(false)->toArray();

                                        $requestor_array = $this->Users->find('all')->select(['id', 'department', 'full_name' => 'lower(CONCAT(`first_name`," ", `last_name`))']
                                        )->where(['status' => 0])->hydrate(false)->toArray();
                                        //echo "<pre>"; print_r($requestor_array); exit;
                                        $owner_array = $this->Roleusers->find('all')->select(['id', 'user_id', 'full_name' => 'lower(CONCAT(`first_name`," ", `last_name`))']
                                        )->where(['Users.status' => 0, 'role_id' => 2])->contain(['Users'])->hydrate(false)->toArray();

                                        foreach ($sheetData as $k => $v) {

                                            if (
                                                empty(trim($v[0])) &&
                                                empty(trim($v[1])) &&
                                                empty(trim($v[2])) &&
                                                empty(trim($v[3])) &&
                                                empty(trim($v[4])) &&
                                                empty(trim($v[5])) &&
                                                empty(trim($v[6])) &&
                                                empty(trim($v[7])) &&
                                                empty(trim($v[8])) &&
                                                empty(trim($v[9])) &&
                                                empty(trim($v[10])) &&
                                                empty(trim($v[11])) &&
                                                empty(trim($v[12])) &&
                                                empty(trim($v[13])) &&
                                                empty(trim($v[14])) &&
                                                empty(trim($v[15])) &&
                                                empty(trim($v[16])) &&
                                                empty(trim($v[17])) &&
                                                empty(trim($v[18])) &&
                                                empty(trim($v[19])) &&
                                                empty(trim($v[20])) &&
                                                empty(trim($v[21])) &&
                                                empty(trim($v[22])) &&
                                                empty(trim($v[23])) &&
                                                empty(trim($v[24])) &&
                                                empty(trim($v[25])) &&
                                                empty(trim($v[26])) &&
                                                empty(trim($v[27])) &&
                                                empty(trim($v[28])) &&
                                                empty(trim($v[29])) &&
                                                empty(trim($v[30])) &&
                                                empty(trim($v[31])) &&
                                                empty(trim($v[32])) &&
                                                empty(trim($v[33])) &&
                                                empty(trim($v[34])) &&
                                                empty(trim($v[35])) &&
                                                empty(trim($v[36])) &&
                                                empty(trim($v[37])) &&
                                                empty(trim($v[38])) &&
                                                empty(trim($v[39])) &&
                                                empty(trim($v[40])) &&
                                                empty(trim($v[41])) &&
                                                empty(trim($v[42])) &&
                                                empty(trim($v[43])) &&
                                                empty(trim($v[44])) &&
                                                empty(trim($v[45])) &&
                                                empty(trim($v[46])) &&
                                                empty(trim($v[48])) &&
                                                empty(trim($v[49]))
                                            ) {
                                                unset($sheetData[$k]);
                                                continue; //skip the row if all columns are empty
                                            }

                                            $err = '';

                                            $id = (isset($v[0]) && trim($v[0]) != '') ? trim($v[0]) : null;
                                            $site_name = (isset($v[1]) && trim($v[1]) != '') ? trim($v[1]) : null;
                                            $order_title = (isset($v[2]) && trim($v[2]) != '') ? trim($v[2]) : null;
                                            $request_id = (isset($v[3]) && trim($v[3]) != '') ? trim($v[3]) : null;
                                            $project_number = (isset($v[4]) && trim($v[4]) != '') ? trim($v[4]) : null;
                                            $department_code = (isset($v[5]) && trim($v[5]) != '') ? trim($v[5]) : null;
                                            $description = (isset($v[6]) && trim($v[6]) != '') ? trim($v[6]) : null;
                                            $tags = (isset($v[7]) && trim($v[7]) != '') ? trim($v[7]) : null;
                                            if(Configure::read('redo_enable') == 0){
                                            $redo_reason = (isset($v[8]) && trim($v[8]) != '') ? trim($v[8]) : null;
                                            $redo_request_id = (isset($v[9]) && trim($v[9]) != '') ? trim($v[9]) : null;
                                            $company = (isset($v[10]) && trim($v[10]) != '') ? trim($v[10]) : null;
                                            $bu = (isset($v[11]) && trim($v[11]) != '') ? trim($v[11]) : null;
                                            $order_for = (isset($v[12]) && trim($v[12]) != '') ? trim($v[12]) : null;
                                            $engineer_in_charge = (isset($v[13]) && trim($v[13]) != '') ? trim($v[13]) : null;
                                            $approver_manager = (isset($v[14]) && trim($v[14]) != '') ? trim($v[14]) : null;
                                            $phone = (isset($v[15]) && trim($v[15]) != '') ? trim($v[15]) : null;
                                            $expedite_flag = (isset($v[16]) && trim($v[16]) != '') ? trim($v[16]) : null;
                                            $confidential_level = (isset($v[17]) && trim($v[17]) != '') ? trim($v[17]) : null;
                                            $desired_delivery_date = (isset($v[18]) && trim($v[18]) != '') ? $this->convertToDate($v[18]) : null;
                                            $committed_delivery_date = (isset($v[19]) && trim($v[19]) != '') ? $this->convertToDate($v[19]) : null;
                                            $shipped_date = (isset($v[20]) && trim($v[20]) != '') ? trim($v[20]) : null;
                                            $starting_process_date = (isset($v[21]) && trim($v[21]) != '') ? trim($v[21]) : null;
                                            $moving_to_manager_app_date = (isset($v[22]) && trim($v[22]) != '') ? trim($v[22]) : null;
                                            $internal_priority = (isset($v[23]) && trim($v[23]) != '') ? trim($v[23]) : null;
                                            $shipping_to = (isset($v[24]) && trim($v[24]) != '') ? trim($v[24]) : null;
                                            $wafer_provided_by = (isset($v[25]) && trim($v[25]) != '') ? trim($v[25]) : null;
                                            $coming_from = (isset($v[26]) && trim($v[26]) != '') ? trim($v[26]) : null;
                                            $coat_check = (isset($v[27]) && trim($v[27]) != '') ? trim($v[27]) : null;
                                            $wafer_type = (isset($v[28]) && trim($v[28]) != '') ? trim($v[28]) : null;
                                            $order_chargable = (isset($v[29]) && trim($v[29]) != '') ? trim($v[29]) : null;
                                            $assigned_lot_id = (isset($v[30]) && trim($v[30]) != '') ? trim($v[30]) : null;
                                            $sf_id = (isset($v[31]) && trim($v[31]) != '') ? trim($v[31]) : null;
                                            $lot_number = (isset($v[32]) && trim($v[32]) != '') ? trim($v[32]) : null;
                                            $recipie_count = (isset($v[33]) && trim($v[33]) != '') ? trim($v[33]) : null;
                                            $wafer_count = (isset($v[34]) && trim($v[34]) != '') ? trim($v[34]) : null;
                                            $status = (isset($v[35]) && trim($v[35]) != '') ? trim($v[35]) : null;
                                            $priority = (isset($v[36]) && trim($v[36]) != '') ? trim($v[36]) : null;
                                            $request_date = (isset($v[37]) && trim($v[37]) != '') ? trim($v[37]) : null;
                                            $wafer_cost_ttca = (isset($v[38]) && trim($v[38]) != '') ? trim($v[38]) : null;
                                            $process_cost_ttca = (isset($v[39]) && trim($v[39]) != '') ? trim($v[39]) : null;
                                            $mark_up_ttca = (isset($v[40]) && trim($v[40]) != '') ? trim($v[40]) : null;
                                            $total_cost_ttca = (isset($v[41]) && trim($v[41]) != '') ? trim($v[41]) : null;
                                            $wafer_cost_itd = (isset($v[42]) && trim($v[42]) != '') ? trim($v[42]) : null;
                                            $process_cost_itd = (isset($v[43]) && trim($v[43]) != '') ? trim($v[43]) : null;
                                            $mark_up_itd = (isset($v[44]) && trim($v[44]) != '') ? trim($v[44]) : null;
                                            $total_cost_itd = (isset($v[45]) && trim($v[45]) != '') ? trim($v[45]) : null;
                                            $wafer_cost_tia = (isset($v[46]) && trim($v[46]) != '') ? trim($v[46]) : null;
                                            $process_cost_tia = (isset($v[47]) && trim($v[47]) != '') ? trim($v[47]) : null;
                                            $mark_up_tia = (isset($v[48]) && trim($v[48]) != '') ? trim($v[48]) : null;
                                            $total_cost_tia = (isset($v[49]) && trim($v[49]) != '') ? trim($v[49]) : null;
                                            /**  // for testserver */
                                            $sheetData[$k][18] = $desired_delivery_date;
                                            $sheetData[$k][19] = $committed_delivery_date;
                                            }
                                            else if(Configure::read('lot_route_id_enable') == 0){
                                            $redo_reason = (isset($v[8]) && trim($v[8]) != '') ? trim($v[8]) : null;
                                            $redo_request_id = (isset($v[9]) && trim($v[9]) != '') ? trim($v[9]) : null;
                                            $route_id = (isset($v[10]) && trim($v[10]) != '') ? trim($v[10]) : null;
                                            $company = (isset($v[11]) && trim($v[11]) != '') ? trim($v[11]) : null;
                                            $bu = (isset($v[12]) && trim($v[12]) != '') ? trim($v[12]) : null;
                                            $order_for = (isset($v[13]) && trim($v[13]) != '') ? trim($v[13]) : null;
                                            $engineer_in_charge = (isset($v[14]) && trim($v[14]) != '') ? trim($v[14]) : null;
                                            $approver_manager = (isset($v[15]) && trim($v[15]) != '') ? trim($v[15]) : null;
                                            $phone = (isset($v[16]) && trim($v[16]) != '') ? trim($v[16]) : null;
                                            $expedite_flag = (isset($v[17]) && trim($v[17]) != '') ? trim($v[17]) : null;
                                            $confidential_level = (isset($v[18]) && trim($v[18]) != '') ? trim($v[18]) : null;
                                            $desired_delivery_date = (isset($v[19]) && trim($v[19]) != '') ? $this->convertToDate($v[19]) : null;
                                            $committed_delivery_date = (isset($v[20]) && trim($v[20]) != '') ? $this->convertToDate($v[20]) : null;
                                            $shipped_date = (isset($v[21]) && trim($v[21]) != '') ? trim($v[21]) : null;
                                            $starting_process_date = (isset($v[22]) && trim($v[22]) != '') ? trim($v[22]) : null;
                                            $moving_to_manager_app_date = (isset($v[23]) && trim($v[23]) != '') ? trim($v[23]) : null;
                                            $internal_priority = (isset($v[24]) && trim($v[24]) != '') ? trim($v[24]) : null;
                                            $shipping_to = (isset($v[25]) && trim($v[25]) != '') ? trim($v[25]) : null;
                                            $wafer_provided_by = (isset($v[26]) && trim($v[26]) != '') ? trim($v[26]) : null;
                                            $coming_from = (isset($v[27]) && trim($v[27]) != '') ? trim($v[27]) : null;
                                            $coat_check = (isset($v[28]) && trim($v[28]) != '') ? trim($v[28]) : null;
                                            $wafer_type = (isset($v[29]) && trim($v[29]) != '') ? trim($v[29]) : null;
                                            $order_chargable = (isset($v[30]) && trim($v[30]) != '') ? trim($v[30]) : null;
                                            $assigned_lot_id = (isset($v[31]) && trim($v[31]) != '') ? trim($v[31]) : null;
                                            $sf_id = (isset($v[32]) && trim($v[32]) != '') ? trim($v[32]) : null;
                                            $lot_number = (isset($v[33]) && trim($v[33]) != '') ? trim($v[33]) : null;
                                            $recipie_count = (isset($v[34]) && trim($v[34]) != '') ? trim($v[34]) : null;
                                            $wafer_count = (isset($v[35]) && trim($v[35]) != '') ? trim($v[35]) : null;
                                            $status = (isset($v[36]) && trim($v[36]) != '') ? trim($v[36]) : null;
                                            $priority = (isset($v[37]) && trim($v[37]) != '') ? trim($v[37]) : null;
                                            $request_date = (isset($v[38]) && trim($v[38]) != '') ? trim($v[38]) : null;
                                            $wafer_cost_ttca = (isset($v[39]) && trim($v[39]) != '') ? trim($v[39]) : null;
                                            $process_cost_ttca = (isset($v[40]) && trim($v[40]) != '') ? trim($v[40]) : null;
                                            $mark_up_ttca = (isset($v[41]) && trim($v[41]) != '') ? trim($v[41]) : null;
                                            $total_cost_ttca = (isset($v[42]) && trim($v[42]) != '') ? trim($v[42]) : null;
                                            $wafer_cost_itd = (isset($v[43]) && trim($v[43]) != '') ? trim($v[43]) : null;
                                            $process_cost_itd = (isset($v[44]) && trim($v[44]) != '') ? trim($v[44]) : null;
                                            $mark_up_itd = (isset($v[45]) && trim($v[45]) != '') ? trim($v[45]) : null;
                                            $total_cost_itd = (isset($v[46]) && trim($v[46]) != '') ? trim($v[46]) : null;
                                            $wafer_cost_tia = (isset($v[47]) && trim($v[47]) != '') ? trim($v[47]) : null;
                                            $process_cost_tia = (isset($v[48]) && trim($v[48]) != '') ? trim($v[48]) : null;
                                            $mark_up_tia = (isset($v[49]) && trim($v[49]) != '') ? trim($v[49]) : null;
                                            $total_cost_tia = (isset($v[50]) && trim($v[50]) != '') ? trim($v[50]) : null;
                                            /**  // for testserver */
                                            $sheetData[$k][19] = $desired_delivery_date;
                                            $sheetData[$k][20] = $committed_delivery_date;
                                            }
                                            else {
                                            $company = (isset($v[8]) && trim($v[8]) != '') ? trim($v[8]) : null;
                                            $bu = (isset($v[9]) && trim($v[9]) != '') ? trim($v[9]) : null;
                                            $order_for = (isset($v[10]) && trim($v[10]) != '') ? trim($v[10]) : null;
                                            $engineer_in_charge = (isset($v[11]) && trim($v[11]) != '') ? trim($v[11]) : null;
                                            $approver_manager = (isset($v[12]) && trim($v[12]) != '') ? trim($v[12]) : null;
                                            $phone = (isset($v[13]) && trim($v[13]) != '') ? trim($v[13]) : null;
                                            $expedite_flag = (isset($v[14]) && trim($v[14]) != '') ? trim($v[14]) : null;
                                            $confidential_level = (isset($v[15]) && trim($v[15]) != '') ? trim($v[15]) : null;
                                            $desired_delivery_date = (isset($v[16]) && trim($v[16]) != '') ? $this->convertToDate($v[16]) : null;
                                            $committed_delivery_date = (isset($v[17]) && trim($v[17]) != '') ? $this->convertToDate($v[17]) : null;
                                            $shipped_date = (isset($v[18]) && trim($v[18]) != '') ? trim($v[18]) : null;
                                            /**  for live*/
                                            /*$internal_priority = (isset($v[19]) && trim($v[19])!='')?trim($v[19]):null;
                                            $shipping_to = (isset($v[20]) && trim($v[20])!='')?trim($v[20]):null;
                                            $wafer_provided_by = (isset($v[21]) && trim($v[21])!='')?trim($v[21]):null;
                                            $coming_from = (isset($v[22]) && trim($v[22])!='')?trim($v[22]):null;
                                            $coat_check = (isset($v[23]) && trim($v[23])!='')?trim($v[23]):null;
                                            $wafer_type = (isset($v[24]) && trim($v[24])!='')?trim($v[24]):null;
                                            $order_chargable = (isset($v[25]) && trim($v[25])!='')?trim($v[25]):null;
                                            $assigned_lot_id = (isset($v[26]) && trim($v[26])!='')?trim($v[26]):null;
                                            $sf_id = (isset($v[27]) && trim($v[27])!='')?trim($v[27]):null;
                                            $lot_number = (isset($v[28]) && trim($v[28])!='')?trim($v[28]):null;
                                            $wafer_count = (isset($v[29]) && trim($v[29])!='')?trim($v[29]):null;
                                            $status = (isset($v[30]) && trim($v[30])!='')?trim($v[30]):null;
                                            $priority = (isset($v[31]) && trim($v[31])!='')?trim($v[31]):null;
                                            $request_date = (isset($v[32]) && trim($v[32])!='')?trim($v[32]):null;
                                            $wafer_cost_ttca = (isset($v[33]) && trim($v[33])!='')?trim($v[33]):null;
                                            $process_cost_ttca = (isset($v[34]) && trim($v[34])!='')?trim($v[34]):null;
                                            $mark_up_ttca = (isset($v[35]) && trim($v[35])!='')?trim($v[35]):null;
                                            $total_cost_ttca = (isset($v[36]) && trim($v[36])!='')?trim($v[36]):null;
                                            $wafer_cost_itd = (isset($v[37]) && trim($v[37])!='')?trim($v[37]):null;
                                            $process_cost_itd = (isset($v[38]) && trim($v[38])!='')?trim($v[38]):null;
                                            $mark_up_itd = (isset($v[39]) && trim($v[39])!='')?trim($v[39]):null;
                                            $total_cost_itd = (isset($v[40]) && trim($v[40])!='')?trim($v[40]):null;
                                            $wafer_cost_tia = (isset($v[41]) && trim($v[41])!='')?trim($v[41]):null;
                                            $process_cost_tia = (isset($v[42]) && trim($v[42])!='')?trim($v[42]):null;
                                            $mark_up_tia = (isset($v[43]) && trim($v[43])!='')?trim($v[43]):null;
                                            $total_cost_tia = (isset($v[44]) && trim($v[44])!='')?trim($v[44]):null; */
                                            /**  // for live*/

                                            /**  for testserver */
                                            $starting_process_date = (isset($v[19]) && trim($v[19]) != '') ? trim($v[19]) : null;
                                            $moving_to_manager_app_date = (isset($v[20]) && trim($v[20]) != '') ? trim($v[20]) : null;
                                            $internal_priority = (isset($v[21]) && trim($v[21]) != '') ? trim($v[21]) : null;
                                            $shipping_to = (isset($v[22]) && trim($v[22]) != '') ? trim($v[22]) : null;
                                            $wafer_provided_by = (isset($v[23]) && trim($v[23]) != '') ? trim($v[23]) : null;
                                            $coming_from = (isset($v[24]) && trim($v[24]) != '') ? trim($v[24]) : null;
                                            $coat_check = (isset($v[25]) && trim($v[25]) != '') ? trim($v[25]) : null;
                                            $wafer_type = (isset($v[26]) && trim($v[26]) != '') ? trim($v[26]) : null;
                                            $order_chargable = (isset($v[27]) && trim($v[27]) != '') ? trim($v[27]) : null;
                                            $assigned_lot_id = (isset($v[28]) && trim($v[28]) != '') ? trim($v[28]) : null;
                                            $sf_id = (isset($v[29]) && trim($v[29]) != '') ? trim($v[29]) : null;
                                            $lot_number = (isset($v[30]) && trim($v[30]) != '') ? trim($v[30]) : null;
                                            $recipie_count = (isset($v[31]) && trim($v[31]) != '') ? trim($v[31]) : null;
                                            $wafer_count = (isset($v[32]) && trim($v[32]) != '') ? trim($v[32]) : null;
                                            $status = (isset($v[33]) && trim($v[33]) != '') ? trim($v[33]) : null;
                                            $priority = (isset($v[34]) && trim($v[34]) != '') ? trim($v[34]) : null;
                                            $request_date = (isset($v[35]) && trim($v[35]) != '') ? trim($v[35]) : null;
                                            $wafer_cost_ttca = (isset($v[36]) && trim($v[36]) != '') ? trim($v[36]) : null;
                                            $process_cost_ttca = (isset($v[37]) && trim($v[37]) != '') ? trim($v[37]) : null;
                                            $mark_up_ttca = (isset($v[38]) && trim($v[38]) != '') ? trim($v[38]) : null;
                                            $total_cost_ttca = (isset($v[39]) && trim($v[39]) != '') ? trim($v[39]) : null;
                                            $wafer_cost_itd = (isset($v[40]) && trim($v[40]) != '') ? trim($v[40]) : null;
                                            $process_cost_itd = (isset($v[41]) && trim($v[41]) != '') ? trim($v[41]) : null;
                                            $mark_up_itd = (isset($v[42]) && trim($v[42]) != '') ? trim($v[42]) : null;
                                            $total_cost_itd = (isset($v[43]) && trim($v[43]) != '') ? trim($v[43]) : null;
                                            $wafer_cost_tia = (isset($v[44]) && trim($v[44]) != '') ? trim($v[44]) : null;
                                            $process_cost_tia = (isset($v[45]) && trim($v[45]) != '') ? trim($v[45]) : null;
                                            $mark_up_tia = (isset($v[46]) && trim($v[46]) != '') ? trim($v[46]) : null;
                                            $total_cost_tia = (isset($v[47]) && trim($v[47]) != '') ? trim($v[47]) : null;
                                            /**  // for testserver */
                                            $sheetData[$k][16] = $desired_delivery_date;
                                            $sheetData[$k][17] = $committed_delivery_date;
                                            }
                                            $arrover_string = '';
                                            $err .= (is_null($id)) ? 'Cannot add new order, ' : '';
                                            if (!is_null($id)) {
                                                /** Validating Data */
                                                $err .= (is_null($site_name)) ? 'Site name is required, ' : '';
                                                $err .= (is_null($expedite_flag)) ? 'Expidite flag value is required, ' : '';
                                                $err .= (is_null($order_title)) ? 'Order title is required, ' : '';
                                                $err .= (is_null($bu)) ? 'Business unit is required, ' : '';
                                                //$err .= (!is_null($id) && is_null($committed_delivery_date))?'Commited delivery date is required in edit mode, ':'';
                                                $err .= (!is_null($id) && is_null($request_id)) ? 'Request Id is required, ' : '';
                                                $err .= (!is_null($request_id) && is_null($id)) ? 'Cannot add Request Id while creating order, ' : '';
                                                $err .= (!is_null($status) && is_null($id)) ? 'Cannot add Status while creating order, ' : '';

                                                $err .= (!is_null($assigned_lot_id) && is_null($id)) ? 'Cannot Assign lot id while creating order, ' : '';

                                                $err .= (!is_null($order_chargable) && is_null($id)) ? 'Cannot add Order Chargeable while creating order, ' : '';

                                                //$err .= (!is_null($request_date) && is_null($id))?'Request date field is read only, ':'';

                                                $err .= (!is_null($shipped_date) && is_null($id)) ? 'Shipped date field is read only, ' : '';
                                                $err .= (is_null($shipping_to)) ? 'Shipping to address is required, ' : '';

                                                $err .= (!is_null($approver_manager) && is_null($id)) ? 'Approver Manager field is read only, ' : '';

                                                $err .= (!is_null($phone) && is_null($id)) ? 'Phone field is read only, ' : '';

                                                //echo $confidential_level; print_r($confidential); exit;
                                                $err .= (!array_key_exists($confidential_level, $confidential)) ? 'Invalid Confidential Level, ' : '';

                                                //echo $internal_priority; print_r($internal_priority_array); exit;
                                                $err .= (!in_array($internal_priority, $internal_priority_array)) ? 'Invalid Internal Priority Value, ' : '';

                                                /** confidential level */
                                                $confidential_level_val = (!is_null($confidential_level)) ? $confidential_level : "TEL";

                                                // $confidential_level_val = (!is_null($confidential_level)) ? array_keys($confidential,$confidential_level) : "TEL";/** // confidential level */

                                                /** Expidite flag */
                                                $expedite_flag_val = (strtolower($expedite_flag) == 'no') ? 0 : ((strtolower($expedite_flag) == 'yes') ? 1 : null);
                                                //echo strtolower($expedite_flag); exit;
                                                $err .= is_null($expedite_flag_val) ? 'Invalid Expidite flag, ' : '';
                                                /** Internal Priority */
                                                $internal_priority_val = (!is_null($internal_priority)) ? array_keys($internal_priority_array, $internal_priority) : 0;
                                                /** //Internal Priority */
                                                $internal_priority_val = (!empty($internal_priority_val)) ? $internal_priority_val[0] : 0;
                                                if (!is_null($id)) {
                                                    $orderData = $this->Orders->find('all')->select(['id', 'request_id', 'status', 'order_type', 'po_recived', 'for_reports', 'department', 'process_qual_check', 'created_by'])->where(['id' => $id])->first();
                                                    $checkDuplicate = $this->searchArray($sheetData, [0 => $id]);
                                                    $err .= (count($checkDuplicate) > 1) ? 'Duplicate ID in sheet, ' : '';
                                                }

                                                /** Site check */
                                                $checkSiteId = $this->searchArray($all_sites, ['site_name' => $site_name]);
                                                $err .= (count($checkSiteId) == 0) ? 'Invalid site name, ' : '';
                                                $site_id = (!empty($checkSiteId)) ? $checkSiteId[0]['id'] : 0;

                                                if ($tags !== '') {

                                                    $tags = explode(',', $tags);
                                                    $this->loadmodel('Tags');
                                                    $tag_id_arr = [];
                                                    foreach ($tags as $tagsValue) {
                                                        $tagsValue = trim($tagsValue);
                                                        if(strtolower($tagsValue) == 'redo') {
                                                            $is_redo = 1;
                                                            $err .= (is_null($redo_reason)) ? 'Redo reason is required, ' : '';
                                                            $err .= (is_null($redo_request_id)) ? 'Redo Request Id is required, ' : '';  
                                                        }
                                                        $getTags = $this->Tags->find()->select(['id'])
                                                            ->where([
                                                                'site_id' => $site_id,
                                                                'tag_name' => $tagsValue,
                                                                'status' => 0,
                                                            ])
                                                            ->first();

                                                        if (empty($getTags)) {

                                                            $tags_ar['site_id'] = $site_id;
                                                            $tags_ar['tag_name'] = $tagsValue;
                                                            $tags_ar['status'] = 0;
                                                            $tags_ar['created_by'] = $userid;

                                                            $tag_entity = $this->Tags->newEntity();
                                                            $tag_patched = $this->Tags->patchEntity($tag_entity, $tags_ar);
                                                            $tag_result = $this->Tags->save($tag_patched);

                                                            $tag_id_n = $tag_result->id;
                                                        } else {
                                                            $tag_id_n = $getTags->id;

                                                        }

                                                        $tag_id_arr[] = [
                                                            'tag_id' => $tag_id_n,
                                                            'order_id' => $id,
                                                        ];

                                                    }

                                                    //print_r($tag_id_arr);
                                                    $this->loadmodel('OrderTags');
                                                    $condition = array('order_id' => $id);
                                                    $this->OrderTags->deleteAll($condition, false);

                                                    if (!empty($tag_id_arr)) {
                                                        $entities = $this->OrderTags->newEntities($tag_id_arr);
                                                        $result = $this->OrderTags->saveMany($entities);

                                                    }
                                                }

                                                if (!is_null($desired_delivery_date)) {
                                                    $err .= $this->str_len('Desired Delivery Date', $desired_delivery_date, 10);
                                                    $result = $this->checkDateFormat($desired_delivery_date);
                                                    $err .= ($result) == 0 ? 'Invalid delivery date format, ' : '';
                                                }
                                                if (!is_null($committed_delivery_date)) {
                                                    $err .= $this->str_len('Committed Date', $committed_delivery_date, 10);
                                                    $result = $this->checkDateFormat($committed_delivery_date);
                                                    $err .= ($result) == 0 ? 'Invalid committed date format, ' : '';
                                                }
                                                /** Owner check */
                                                //echo $engineer_in_charge;
                                                //print_r($owner_array); exit;
                                                if (!is_null($engineer_in_charge)) {
                                                    $checkOwnerId = $this->searchArray($owner_array, ['full_name' => $engineer_in_charge]);
                                                    $err .= (count($checkOwnerId) == 0) ? 'Invalid Engineer in Charge, ' : '';
                                                    $owner_id = (!empty($checkOwnerId)) ? $checkOwnerId[0]['user_id'] : 0;
                                                }
                                                /** //Owner check */
//print_r($checkOwnerId) ; exit;
                                                /** Requestor check */
                                                $checkRequestorId = $this->searchArray($requestor_array, ['full_name' => $order_for]);
                                                $err .= (count($checkRequestorId) == 0) ? 'Invalid requestor name, ' : '';
                                                if (count($checkRequestorId) == 1) {
                                                    $requestor_id = (!empty($checkRequestorId)) ? $checkRequestorId[0]['id'] : $userid;
                                                }
                                                if (count($checkRequestorId) > 1) {
                                                    $RequestorId = $this->searchArray($requestor_array, ['full_name' => $order_for, 'department' => $orderData['department']]);
                                                    $requestor_id = (!empty($RequestorId)) ? $RequestorId[0]['id'] : $userid;
                                                }
                                                //print_r($RequestorId); exit;
                                                /** //Requestor check */
                                                //echo $company;
                                                $requestor_id = $orderData['created_by'];
                                                $userData = $this->getUserBussinessUnitImport($requestor_id);
                                                //echo "<pre>"; print_r($userData); exit;
                                                $err .= ($company != $userData['company']) ? 'Cannot change company, ' : '';
                                                //    print_r($checkRequestorId); echo "<hr>";
                                                //     echo $order_for; exit;
                                                if (is_null($id)) {
                                                    if ($userData['project_code'] == 0) {
                                                        $err .= (is_null($project_number)) ? 'Project Number is required, ' : '';
                                                        $err .= (is_null($department_code)) ? 'Department Code is required, ' : '';
                                                    }
                                                }

                                                if ($userData['project_code'] == 1 && in_array($site_id, $japan_id)) {
                                                    $err .= (is_null($department_code)) ? 'Department Code is required, ' : '';
                                                }
                                                $wafer_provided_by = strtolower($wafer_provided_by);
                                                /** check wafer type */
                                                $wafer_provided_by_arr = $this->selectOrganization();
                                                $wafer_provided_by = $wafer_provided_by == 'ttca albany' ? 'TTCA Albany' : (strtolower($wafer_provided_by) == "customer" ? 'Customer' : '');

                                                $err .= (!in_array($wafer_provided_by, $wafer_provided_by_arr)) ? 'Invalid
										wafer provided by, ' : '';
                                                $wafer_provided_by_val = (!is_null($wafer_provided_by)) ? array_keys($wafer_provided_by_arr, $wafer_provided_by) : 1;

                                                $wafer_provided_by_val = (!empty($wafer_provided_by_val)) ? $wafer_provided_by_val[0] : 1;
                                                $err .= (is_null($wafer_type) && $wafer_provided_by_val != 0 && !in_array($site_id, $japan_id)) ? 'Wafer Type is required, ' : '';
                                                if (!in_array($site_id, $japan_id) && $wafer_provided_by_val != 0) {
                                                    $wafer_type_array = $this->selectWafersImport();
                                                    // if(strpos($wafer_type, ' / ') !== false) {
                                                    //     $wafer_type = explode(' / ',$wafer_type);
                                                    //     $wafer_name = isset($wafer_type[0]) ? $wafer_type[0] : '';
                                                    //     $wafer_id = isset($wafer_type[1]) ? $wafer_type[1] : '';
                                                    // }
                                                    //$wafer_type = htmlentities($wafer_type);
                                                    $checkWaferId = $this->searchArray($wafer_type_array, ['wafer_type' => $wafer_type]);

                                                    $err .= (count($checkWaferId) == 0) ? 'Invalid
										 wafer type, ' : '';
                                                    //echo $checkWaferId[0]['id']; exit;
                                                    $wafer_type_id = (!empty($checkWaferId)) ? $checkWaferId[0]['id'] : 0;
                                                    $wafer_cost = $this->getWaferCost($wafer_type_id);
                                                    // check wafer provided by

                                                    //$wafer_provided_by = strtolower($wafer_provided_by);
                                                    //print_r($wafer_provided_by_arr);
                                                    //echo $wafer_provided_by; exit;

                                                }
                                                if ($wafer_provided_by_val == 0) {
                                                    $wafer_type_id = '';
                                                    $wafer_cost = "";
                                                }

                                                /** //check wafer type */

                                                /** Bu check */
                                                $checkBuId = $this->searchArray($userData['bu_unit'], ['name' => $bu]);
                                                $err .= (count($checkBuId) == 0) ? 'Invalid Business Unit, ' : '';
                                                $bunit_id = (!empty($checkBuId)) ? $checkBuId[0]['id'] : 0;
                                                if (!is_null($id)) {
                                                    $for_reports = $orderData['for_reports'];
                                                    $current_status = $orderData['status'];
                                                    if (in_array($orderData['order_type'], $billback_order_type)) {
                                                        $statuss = ($orderData['process_qual_check'] == 0) ? Configure::read('status_japan') : Configure::read('status_japan_wse');
                                                    } else {
                                                        $statuss = ($orderData['process_qual_check'] == 0) ? Configure::read('status') : Configure::read('status_wse');
                                                    }
                                                    //$statuss = (in_array($orderData['order_type'],$billback_order_type)) ? Configure::read('status_japan') : Configure::read('status');
                                                    /** Project Number */
                                                    if ((in_array($orderData['order_type'], $billback_order_type))) {
                                                        $err .= (is_null($project_number)) ? 'Project Number is required, ' : '';
                                                        if (in_array($site_id, $japan_id)) {
                                                            $err .= (is_null($department_code)) ? 'Department Code is required, ' : '';
                                                        }
                                                    }
                                                    /** order chargable */
                                                    $order_chargable_val = (strtolower($order_chargable) == 'yes') ? 1 : 0;
                                                    foreach ($statuss as &$value) {
                                                        $value = strtolower($value);
                                                        //echo $value;
                                                    }
                                                    // if(strtolower($status) == 'pending po') {
                                                    //     $status = 'Pending PO';
                                                    // }
                                                    $status = strtolower($status);
                                                    $err .= (!in_array($status, $statuss)) ? 'Invalid Status, ' : '';
                                                    //echo $status;
                                                    //print_r($statuss); exit;
                                                    $status = array_keys($statuss, $status);
                                                    $status = (!empty($status)) ? $status[0] : '';

                                                    if ($status != $current_status) {
                                                        $status_index = array_keys($statuss);
                                                        $status_index = array_combine(range(1, count($status_index)), array_values($status_index));
                                                        $statusIndexCurrent = array_search($status, $status_index);

                                                        if ((in_array($orderData['order_type'], $billback_order_type) || in_array($site_id, $japan_id)) && $status != "draft_order" && !in_array($user_main_role_id, $department_code_access)) {
                                                            if (!$department_code || $department_code == null || trim($department_code) == '') {
                                                                $err .= 'Department Code is required, ';
                                                            }
                                                        }

                                                        $checkpermission = $this->changeStatusPermission($id);
                                                        if ($checkpermission == 1 && !in_array($status, $all_cancellation_status) && !in_array($user_main_role_id, $order_status_change_with_suggest)) {
                                                            $err .= 'There may be empty recipes in this order. Please review and make it correct to move forward, ';
                                                        }

                                                        if ($statusIndexCurrent >= 2 && !in_array($status, $all_cancellation_status) && !in_array($user_main_role_id, $order_status_change_permission)) {
                                                            if (!$owner_id || $owner_id == 0) {
                                                                $err .= 'Please assign Engineer in Charge. Unable to change order status!, ';
                                                            }
                                                        }

                                                        if (!in_array($user_main_role_id, $order_status_change_permission) && in_array($user_main_role_id, Configure::read('committed_date_access')) && $statusIndexCurrent >= 2 && !in_array($status, $all_cancellation_status)) {
                                                            if (!$committed_delivery_date || $committed_delivery_date == null) {
                                                                //$err .= 'Committed Delivery Date Required. Unable to change order status!, ';
                                                            }
                                                        }

                                                        if ($status == "shipped") {
                                                            if ($order_chargable_val == 1 && $orderData['order_type'] != 0) {
                                                                if ($orderData['po_recived'] == 1) {
                                                                    $status_val = $status;
                                                                    $shipped_date = date('Y-m-d');
                                                                    $modified_by = $current_user_id;
                                                                } else {
                                                                    if (!in_array($user_main_role_id, $order_status_change_permission)) {
                                                                        $err .= 'PO not recieved. Unable to change order status!, ';
                                                                    } else {
                                                                        $status_val = $status;
                                                                        $shipped_date = date('Y-m-d');
                                                                        $modified_by = $current_user_id;

                                                                    }
                                                                }
                                                            } else {
                                                                $status_val = $status;
                                                                $shipped_date = date('Y-m-d');
                                                                $modified_by = $current_user_id;
                                                            }

                                                        } else {
                                                            if ($status == "order_received") {
                                                                $status_val = $status;
                                                                $modified_by = $current_user_id;
                                                            } else {
                                                                $status_val = $status;
                                                                $shipped_date = '';
                                                                $modified_by = $current_user_id;
                                                            }
                                                        }

                                                        if (in_array($status, $status_for_report) && $orderData['for_reports'] == null) {
                                                            $for_reports = date('Y-m-d H:i:s');
                                                        }
                                                        if (!in_array($status, $status_for_report)) {
                                                            $for_reports = null;
                                                        }

                                                        // SOC multi site
                                                        if (in_array($status, $status_for_report)) {
                                                            $this->loadModel('OrderDetails');
                                                            $order_site_status_error = false;
                                                            $orderDetails = $this->OrderDetails->find()->select(['order_site_status', 'order_site_id'])->where(['order_id' => $id, 'order_recipe_type' => 1])->hydrate(false)->toArray();
                                                            if (count($orderDetails) > 0) {
                                                                if ($order['order_site_status'] == 0) {
                                                                    $order_site_status_error = true;
                                                                }
                                                                foreach ($orderDetails as $orderDetail) {
                                                                    if (empty($orderDetail['order_site_status'])) {
                                                                        $order_site_status_error = true;
                                                                    }
                                                                }
                                                                if ($order_site_status_error) {
                                                                    $err .= 'Please mark all sites completed in Lot Process Status before moving to Shipped or Order Received,  ';

                                                                }

                                                            }

                                                        }
                                                        // EOC multi site

                                                        if ($status == "order_received" && $orderData['status'] != "shipped") {
                                                            $err .= 'Please move the request to Shipped before moving to Order Received, ';
                                                        }

                                                        if ($status != "pending_wafer_service_approval" && $orderData['status'] == "draft_order") {
                                                            $err .= 'Cannot only move to Pending Wafer Service Approval, ';
                                                        }

                                                        if (in_array($orderData['order_type'], $billback_order_type) && $status == 'pending_manager_approval') {
                                                            $rememberString = $this->Custom->generateRandomString(20);
                                                            $arrover_string = $rememberString;
                                                        }

                                                    } else {
                                                        $status_val = $status;
                                                    }

                                                    /** // status check */

                                                    /** Request Id check */
                                                    if (!is_null($request_id)) {
                                                        if ($request_id != $orderData['request_id']) {
                                                            $data = $this->Orders->find()
                                                                ->where([
                                                                    'request_id' => $request_id,
                                                                    'id !=' => $id,
                                                                ])->first();
                                                            $err .= (!empty($data)) ? 'Request Id already Taken, ' : '';
                                                        }
                                                    }

                                                }

                                                //if(is_null($id)) {

                                                //    $status_val = 'draft_order';
                                                //    $order_chargable_val = 1;
                                                /** Create Request Id */
                                                $userDetail = $this->Users->find()->where(['id' => $requestor_id])->hydrate(false)->first();
                                                $bu_id = $userDetail['business_unit'];
                                                $businessDetail = $this->BusinessUnits->find()->where(['id' => $bu_id])->hydrate(false)->first();
                                                $bu_abbr = $businessDetail['abbreviated_name'];
                                                $dp_id = $userDetail['department'];
                                                /*
                                                $departmentDetail = $this->Departments->find()->where(['id' => $dp_id])->hydrate(false)->first();
                                                $dp_abbr = $departmentDetail['abbreviated_name'];
                                                $charges = $this->ShippingCharges->find()->where(['organization' => $bu_id])->first();
                                                $department = (isset($dp_id)) ? $dp_id : 0;
                                                if (!empty($charges->charge)) {
                                                    $shipping_cost = $charges->charge;
                                                }

                                                $ordertotal = (isset($departmentDetail['last_order_count'])) ? $departmentDetail['last_order_count'] : 0;
                                                $last_count = str_pad($ordertotal + 1, 3, '0', STR_PAD_LEFT);
                                                $new_request_id = $departmentDetail['successor_flag'] . '-' . $last_count;

                                                if ($new_request_id && !empty($departmentDetail)) {
                                                    $new_request_id = $this->checkRequestId($departmentDetail, $new_request_id);
                                                }
                                                /** // Create Request Id */

                                                /** check order type */
                                                $sitesData = $this->BusinessUnits->find()->select(['Sites.id', 'BusinessUnits.project_code_required'])->contain(['Sites'])->where(['BusinessUnits.id' => $businessUnitId])->hydrate(false)->first();
                                                $order_type = $sitesData['project_code_required'];

                                                // $err .= (!is_null($wafer_cost_ttca))?' Cannot add cost, ':'';
                                                // $err .= (!is_null($process_cost_ttca))?' Cannot add cost, ':'';
                                                // $err .= (!is_null($mark_up_ttca))?' Cannot add cost, ':'';
                                                // $err .= (!is_null($total_cost_ttca))?' Cannot add cost, ':'';
                                                // $err .= (!is_null($wafer_cost_itd))?' Cannot add cost, ':'';
                                                // $err .= (!is_null($process_cost_itd))?' Cannot add cost, ':'';
                                                // $err .= (!is_null($mark_up_itd))?' Cannot add cost, ':'';
                                                // $err .= (!is_null($total_cost_itd))?' Cannot add cost, ':'';
                                                // $err .= (!is_null($wafer_cost_tia))?' Cannot add cost, ':'';
                                                // $err .= (!is_null($process_cost_tia))?' Cannot add cost, ':'';
                                                // $err .= (!is_null($mark_up_tia))?' Cannot add cost, ':'';
                                                // $err .= (!is_null($total_cost_tia))?' Cannot add cost, ':'';

                                                //}

                                                /** BOC cost check */
                                                $orders = $this->Orders->find()
                                                    ->select(['id', 'site_id', 'desired_date', 'request_id', 'shipped_date', 'program', 'dept_code', 'project_number', 'wafer_count', 'wafer_cost', 'wafer_processing_cost', 'shipping_cost', 'project', 'wafer_provided_by', 'lotid', 'itd_number'])
                                                    ->contain(['Bu' => function ($q) {return $q->select(['name']);},
                                                        'Users' => function ($q) {return $q->select(['first_name', 'last_name', 'BusinessUnits.name'])->contain(['BusinessUnits']);},
                                                        'OrderDetails' => function ($q) {
                                                            return $q->select(['order_id', 'recipe_id', 'tool_cost', 'total_slots_cost' => 'CONCAT(`s1`+`s2`+`s3`+`s4`+`s5`+`s6`+`s7`+`s8`+`s9`+`s10`+`s11`+`s12`+`s13`+`s14`+`s15`+`s16`+`s17`+`s18`+`s19`+`s20`+`s21`+`s22`+`s23`+`s24`+`s25`)*(`tool_cost`)', 'enabled_slots' => 'CONCAT(`s1`+`s2`+`s3`+`s4`+`s5`+`s6`+`s7`+`s8`+`s9`+`s10`+`s11`+`s12`+`s13`+`s14`+`s15`+`s16`+`s17`+`s18`+`s19`+`s20`+`s21`+`s22`+`s23`+`s24`+`s25`)'])
                                                                ->contain([
                                                                    'RecipesLeft.Sites' => function ($q) {return $q->select(['site_name' => 'site_name', 'site_id' => "Sites.id", 'currency_symbol' => 'currency_symbol']);},
                                                                ])->where(['RecipesLeft.status !=' => 3]);
                                                        },
                                                    ])
                                                    ->where(['Orders.id' => $id])->order(['Orders.id' => 'DESC'])->hydrate(false)->toArray();
                                                //echo [0][0]['id']; exit;
                                                $order_lots = $this->OrderLotDetails->find()->where(['order_id' => $orders[0]['id']])->order(['id'])->hydrate(false)->toArray();
                                                $lot_count = (!empty($order_lots)) ? count($order_lots) : 0;

                                                /** lot no check */
                                                $err .= ($lot_number != $lot_count) ? 'Cannot update lot number, ' : '';
//print_r($orders); exit;
                                                if ($orders[0]['wafer_provided_by'] == 0) {
                                                    $wafer_cost = "";
                                                    $total_wafer_cost = 0;
                                                    $markup_wafer_cost = 0;
                                                } else {
                                                    $wafer_cost = $orders[0]['wafer_cost'];
                                                    $total_wafer_cost = $orders[0]['wafer_cost'] * $orders[0]['wafer_count'];
                                                    $markup_wafer_cost = ($total_wafer_cost * $markupSiteValue[$orders[0]['site_id']]) / 100;
                                                    $markup_wafer_cost = number_format($markup_wafer_cost, 2, ".", "");
                                                }
                                                $wafer_site_id = $orders[0]['wafer_provided_by'];
                                                $order_wafer_cost[$wafer_site_id] = $total_wafer_cost;
                                                $final = array();
                                                $pre_cost = 0;
                                                $waferCostItd = 0;
                                                $waferCostTia = 0;
                                                //    print_r($orders[0]['order_details']); exit;
                                                foreach ($orders[0]['order_details'] as $orderdetail) {
                                                    $markupValue = $markupSiteValue[$orderdetail['site_id']];
                                                    $pre_cost = $final[$orderdetail['site_id']]['totalProcesCost'] ?? 0;
                                                    if (in_array($orderdetail['site_id'], $wafer_cost_not_included_site_id)) {
                                                        $pre_markup = $final[$orderdetail['site_id']]['mark_up'] ?? 0;
                                                    } else {
                                                        $pre_markup = $final[$orderdetail['site_id']]['mark_up'] ?? $markup_wafer_cost;
                                                    }
                                                    /** commented as all tia recipes will get discount */
                                                    //if( $orderdetail['enabled_slots'] >= $discountWaferCount && in_array($orders[0]['site_id'],$discount_included_site_id) && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                                                    if ($orderdetail['enabled_slots'] >= $discountWaferCount && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)) {
                                                        //$final[$orderdetail['site_id']]['totalProcesCost'] = ($pre_cost+($wafer_count_discount_case[$orderdetail['site_id']] * $orderdetail['tool_cost']));
                                                        $final[$orderdetail['site_id']]['totalProcesCost'] = $pre_cost + (($wafer_count_discount_case[$orderdetail['site_id']] * $orderdetail['tool_cost']) * $discountSiteValue[$orderdetail['site_id']] / 100);
                                                    } else {
                                                        $final[$orderdetail['site_id']]['totalProcesCost'] = ($pre_cost + $orderdetail['total_slots_cost']);
                                                    }
                                                    // $final[$orderdetail['site_id']]['currency_symbol'] = $orderdetail['currency_symbol'];

                                                    if (in_array($orderdetail['site_id'], $markupSite)) {
                                                        if (in_array($orderdetail['site_id'], $wafer_cost_not_included_site_id)) {
                                                            /** commented as all tia recipes will get discount */
                                                            //if($orderdetail['enabled_slots'] >= $discountWaferCount && in_array($orders[0]['site_id'],$discount_included_site_id) && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                                                            if ($orderdetail['enabled_slots'] >= $discountWaferCount && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)) {
                                                                $final[$orderdetail['site_id']]['mark_up'] = $pre_markup + (((($wafer_count_discount_case[$orderdetail['site_id']] * $orderdetail['tool_cost']) * $discountSiteValue[$orderdetail['site_id']] / 100) * $markupValue) / 100);
                                                            } else {
                                                                $final[$orderdetail['site_id']]['mark_up'] = $pre_markup + (($orderdetail['total_slots_cost'] * $markupValue) / 100);
                                                            }
                                                            //$final[$orderdetail['site_id']]['mark_up'] = (intval($pre_markup+(($orderdetail['total_slots_cost'] * 5)/100)));

                                                        } else {
                                                            /** commented as all tia recipes will get discount */
                                                            //if($orderdetail['enabled_slots'] >= $discountWaferCount && in_array($orders[0]['site_id'],$discount_included_site_id) && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                                                            if ($orderdetail['enabled_slots'] >= $discountWaferCount && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)) {
                                                                $result = ($pre_markup + (((($wafer_count_discount_case[$orderdetail['site_id']] * $orderdetail['tool_cost']) * $discountSiteValue[$orderdetail['site_id']] / 100) * $markupValue) / 100));
                                                            } else {
                                                                $result = ($pre_markup + (($orderdetail['total_slots_cost'] * $markupValue) / 100));
                                                            }
                                                            //$result = number_format($result,2);
                                                            //                                                    if(is_float($result)){
                                                            //                                                        $result = number_format($result,2);
                                                            //                                                    }
                                                            $final[$orderdetail['site_id']]['mark_up'] = $result;
                                                        }
                                                    } else {
                                                        $final[$orderdetail['site_id']]['mark_up'] = 0;
                                                    }

                                                    $final[$orderdetail['site_id']]['tool_cost'] = $orderdetail['tool_cost'];
                                                    $final[$orderdetail['site_id']]['currency_symbol'] = $orderdetail['currency_symbol'];
                                                }

                                                $i = 1;
                                                $total_process_cost = array();
                                                $total_markup = array();
                                                $total_cost = array();
                                                foreach ($final as $k1 => $value) {
                                                    // print_r($value); exit;
                                                    if ($i != 1) {
                                                        //$total_process_cost .=  ", ";
                                                    }
                                                    $currency_symbol[$k1] = $value['currency_symbol'];
                                                    $total_process_cost[$k1] = $value['totalProcesCost'];
                                                    $total_cost[$k1] = $value['totalProcesCost'];
                                                    // if(in_array($k1,$discount_included_site_id) && $discount == "yes"){
                                                    //     $total_cost[$k1] = (($total_cost[$k1] * $discount_included_site_value[$k1] )/100);
                                                    //     $value['totalProcesCost'] =  $total_cost[$k1];
                                                    //     $value['mark_up'] = (($total_cost[$k1] * $markupSiteValue[$k1]) /100);
                                                    // }
                                                    if ($value['mark_up'] > 0) {
                                                        if ($i != 1) {
                                                            //$total_markup .=  ", ";
                                                        }
                                                        if (!in_array($k1, $wafer_cost_not_included_site_id)) {
                                                            $total_markup[$k1] = (in_array($k1, $round_up_cost_included_site_id)) ? round($value['mark_up']) : (in_array($k1, $round_down_cost_included_site_id) ? (int) $value['mark_up'] : $value['mark_up']);
                                                            //$total_process_cost[$k1] = $value['currency_symbol'].number_format($value['totalProcesCost'],2);
                                                        } else {
                                                            $total_markup[$k1] = (in_array($k1, $round_up_cost_included_site_id)) ? round($value['mark_up']) : (int) $value['mark_up'];
                                                            //$total_markup[$k] = round($value['mark_up']);
                                                        }
                                                        //$total_markup[$k1] = $value['currency_symbol'].$value['mark_up'];
                                                        if (isset($total_cost[$k1])) {
                                                            $total_cost[$k1] = in_array($k1, $tiaSite) ? ((int) $total_cost[$k1] + (int) $value['mark_up']) : ($total_cost[$k1] + $value['mark_up']);
                                                            // $total_cost[$k1] = $total_cost[$k1] + $value['mark_up'];
                                                        } else {
                                                            $total_cost[$k1] = $total_markup[$k1];
                                                        }
                                                    }
                                                    if (!in_array($k1, $wafer_cost_not_included_site_id)) {
                                                        $total_cost[$k1] += $total_wafer_cost;
                                                        $total_process_cost[$k1] = $value['totalProcesCost'];
                                                    } else {
                                                        $total_process_cost[$k1] = (in_array($k1, $round_up_cost_included_site_id)) ? $value['totalProcesCost'] : (int) $value['totalProcesCost'];
                                                        //$total_process_cost[$k1] = $value['totalProcesCost'];
                                                    }
                                                    $i++;
                                                }
                                                if (!isset($total_cost[$wafer_site_id])) {
                                                    $total_cost[$wafer_site_id] = $total_wafer_cost;
                                                }
                                                //    echo $wafer_cost_ttca; echo "<br>";
                                                //    echo $total_wafer_cost; exit;
                                                /** TTCA cost work */
                                                //    if (strpos($wafer_cost_ttca, '$') !== false) {

                                                $val = trim(str_replace('$', ' ', $wafer_cost_ttca));
                                                $err .= ($total_wafer_cost != $val) ? 'Cannot update TTCA wafer cost, ' : '';
                                                // }
                                                // else {
                                                //     $err .= 'Cannot update TTCA wafer cost, ';
                                                // }
                                                //exit;

                                                //if (strpos($process_cost_ttca, '$') !== false) {
                                                $val = trim(str_replace('$', ' ', $process_cost_ttca));

                                                if ((isset($total_process_cost[1]) && $total_process_cost[1] != $val)) {
                                                    $err .= 'Cannot update TTCA process cost,  ';

                                                } else {
                                                    if ((!isset($total_process_cost[1]) && $process_cost_ttca != '0')) {
                                                        $err .= 'Cannot update TTCA process cost, ';
                                                    }
                                                }
                                                //    $err .= (isset($total_process_cost[1]) && $total_process_cost[1] != $val)  ? 'Cannot update TTCA process cost, ':(!isset($total_process_cost[1]) && $process_cost_ttca != '0') ? 'Cannot update TTCA process cost, ':'';
                                                // }
                                                // else {
                                                //     $err .= 'Cannot update TTCA process cost, ';
                                                // }
                                                //if (strpos($mark_up_ttca, '$') !== false) {
                                                $val = trim(str_replace('$', ' ', $mark_up_ttca));
                                                if (isset($total_markup[1])) {
                                                    $total_markup[1] = number_format($total_markup[1], 2);
                                                    $val = number_format($val, 2);
                                                }

                                                //    echo $total_markup[1];
                                                //    echo $val;
                                                //    exit;

                                                if ((isset($total_markup[1]) && ((string) $total_markup[1] != (string) $val))) {
                                                    $err .= 'Cannot update TTCA mark up cost,  ';

                                                } else {
                                                    if ((!isset($total_markup[1]) && $mark_up_ttca != '0')) {
                                                        $err .= 'Cannot update TTCA mark up cost, ';
                                                    }
                                                }
                                                //    $err .= (isset($total_markup[1]) && ((string)$total_markup[1] != (string)$val))  ? 'Cannot update TTCA mark up cost, ':(!isset($total_markup[1]) && $mark_up_ttca != '0') ?'Cannot update TTCA mark up cost, ':'';

                                                // }
                                                // else {
                                                //     $err .= 'Cannot update TTCA mark upcost, ';
                                                // }

                                                //if (strpos($total_cost_ttca, '$') !== false) {
                                                $val = trim(str_replace('$', ' ', $total_cost_ttca));
                                                if ((isset($total_cost[1]) && $total_cost[1] != $val)) {
                                                    //$err .='Cannot update TTCA total cost,  ';

                                                } else {
                                                    if ((!isset($total_cost[1]) && $total_cost_ttca != $this->getSiteCurrencySymbol(1) . ' 0')) {
                                                        //$err .='Cannot update TTCA total cost, ';
                                                    }
                                                }

                                                //$err .= (isset($total_cost[1]) && $total_cost[1] != $val)  ?'Cannot update TTCA total cost, ':(!isset($total_cost[1]) && $total_cost_ttca != $this->getSiteCurrencySymbol(1).' 0') ?'Cannot update TTCA total cost, ':'';
                                                // }
                                                // else {
                                                //     $err .= 'Cannot update TTCA total cost, ';
                                                // }
                                                //    echo $err;
                                                //    echo $total_cost_ttca; echo "<br>";
                                                //     print_r($total_cost); exit;
                                                /** CRD(ITD japan) cost Check */
                                                //$err .= ($wafer_cost_itd != $this->getSiteCurrencySymbol(2).'0') ?'Cannot update CRD Wafer cost, ':'';
                                                if ((isset($total_process_cost[2]) && $total_process_cost[2] != $process_cost_itd)) {
                                                    //$err .='Cannot update CRD process cost,  ';

                                                } else {
                                                    if ((!isset($total_process_cost[2]) && $process_cost_itd != '0')) {
                                                        //$err .='Cannot update CRD process cost, ';
                                                    }
                                                }

                                                //$err .= (isset($total_process_cost[2]) && $total_process_cost[2] != $process_cost_itd) ?'Cannot update CRD process cost, ':(!isset($total_process_cost[2]) && $process_cost_itd != '0') ?'Cannot update CRD process cost, ':'';
                                                if ((isset($total_markup[2]) && $total_markup[2] != $mark_up_itd)) {
                                                    //$err .='Cannot update CRD markup cost ';

                                                } else {
                                                    if ((!isset($total_markup[2]) && $mark_up_itd != '0')) {
                                                        //$err .='Cannot update CRD mark up cost, ';
                                                    }
                                                }
                                                //$err .= (isset($total_markup[2]) && $total_markup[2] != $mark_up_itd) ?'Cannot update CRD markup cost, ':(!isset($total_markup[2]) && $mark_up_itd != '0') ?'Cannot update CRD mark up cost, ':'';
                                                if ((isset($total_markup[2]) && $total_cost[2] != $total_cost_itd)) {
                                                    //$err .='Cannot update CRD total cost,  ';

                                                } else {
                                                    if ((!isset($total_cost[2]) && $total_cost_itd != '0')) {
                                                        //$err .='Cannot update CRD total cost, ';
                                                    }
                                                }

                                                //$err .= (isset($total_markup[2]) && $total_cost[2] != $total_cost_itd) ?'Cannot update CRD total cost, ':(!isset($total_cost[2]) && $total_cost_itd != '0') ?'Cannot update CRD total cost, ':'';

                                                /** TIA Cost check */
                                                $err .= ($wafer_cost_tia != '0') ? 'Cannot update TIA Wafer cost, ' : '';
                                                if ((isset($total_process_cost[4]) && $total_process_cost[4] != $process_cost_tia)) {
                                                    //$err .='Cannot update TIA process cost ';

                                                } else {
                                                    if ((!isset($total_process_cost[4]) && $process_cost_tia != '0')) {
                                                        //$err .='Cannot update TIA process cost, ';
                                                    }
                                                }
                                                //$err .= (isset($total_process_cost[4]) && $total_process_cost[4] != $process_cost_tia) ?'Cannot update TIA process cost, ':(!isset($total_process_cost[4]) && $process_cost_tia != '0') ?'Cannot update TIA process cost, ':'';
                                                if ((isset($total_markup[4]) && $total_markup[4] != $mark_up_tia)) {
                                                    //$err .='Cannot update TIA management cost, ';

                                                } else {
                                                    if ((!isset($total_markup[4]) && $mark_up_tia != '0')) {
                                                        //$err .='Cannot update TIA management cost, ';
                                                    }
                                                }
                                                //$err .= (isset($total_markup[4]) && $total_markup[4] != $mark_up_tia) ?'Cannot update TIA management cost, ':(!isset($total_markup[4]) && $mark_up_tia != '0') ?'Cannot update TIA management cost, ':'';
                                                if ((isset($total_cost[4]) && $total_cost[4] != $total_cost_tia)) {
                                                    //$err .='Cannot update TIA total cost, ';

                                                } else {
                                                    if ((!isset($total_cost[4]) && $total_cost_tia != '0')) {
                                                        //$err .='Cannot update TIA total cost, ';
                                                    }
                                                }
                                                //$err .= (isset($total_cost[4]) && $total_cost[4] != $total_cost_tia) ?'Cannot update TIA total cost, ':(!isset($total_cost[4]) && $total_cost_tia != '0') ?'Cannot update TIA total cost, ':'';

                                                /** EOC cost check */
                                                //exit;
                                            }
                                            if (trim($err) != '') {
                                                //    print_r($err);
                                                $error++;
                                                $err = rtrim($err, ', ');}
                                            $sheetData[$k]['errors'] = $err;
                                            /** //Validating Data */

                                            /** Setting data array  */
                                            if (is_null($id)) {
                                                $Data_to_insert[] = [
                                                    'request_id' => $new_request_id,
                                                    'site_id' => $site_id,
                                                    'bu_id' => $bunit_id,
                                                    'department' => $department,
                                                    'order_type' => $order_type,
                                                    'project_number' => $project_number,
                                                    'wafer_count' => $wafer_count,
                                                    'program' => $order_title,
                                                    'project' => $description,
                                                    'expidite_flag' => $expedite_flag_val,
                                                    'confidential_level' => $confidential_level_val,
                                                    'internal_priority' => $internal_priority_val,
                                                    'engineer_in_charge' => $owner_id,
                                                    'order_chargeable' => $order_chargable_val,
                                                    'wafer_provided_by' => $wafer_provided_by_val,
                                                    'wafer_type' => $wafer_type_id,
                                                    'wafer_cost' => $wafer_cost,
                                                    'coat_check' => $coat_check,
                                                    'user_session_id' => $current_user_id,
                                                    'shipping_to' => $shipping_to,
                                                    'dept_code' => $department_code,
                                                    'status' => $status_val,
                                                    'created_by' => $requestor_id,
                                                ];

                                            } else {
                                                $Data_to_update[] = [
                                                    'id' => $id,
                                                    //'request_id' => $request_id,
                                                    'site_id' => $site_id,
                                                    'bu_id' => $bunit_id,
                                                    //'department' => $department,
                                                    'project_number' => $project_number,
                                                    //'wafer_count' => $wafer_count,
                                                    'program' => $order_title,
                                                    'project' => $description,
                                                    'engineer_in_charge' => $owner_id,
                                                    'expidite_flag' => $expedite_flag_val,
                                                    'confidential_level' => $confidential_level_val,
                                                    'internal_priority' => $internal_priority_val,
                                                    'committed_delivery_date' => $committed_delivery_date,
                                                    'desired_date' => $desired_delivery_date,
                                                    'order_chargeable' => $order_chargable_val,
                                                    'wafer_provided_by' => $wafer_provided_by_val,
                                                    'wafer_type' => $wafer_type_id,
                                                    'coat_check' => $coat_check,
                                                    'shipping_to' => $shipping_to,
                                                    'dept_code' => $department_code,
                                                    'status' => $status_val,
                                                    'modified_by' => $current_user_id,
                                                    'for_reports' => $for_reports,
                                                    'redo_reason' => $redo_reason,
                                                    'redo_request_id' => $redo_request_id,
                                                    //'shipped_date' => $shipped_date,
                                                    'arrover_string' => $arrover_string,
                                                    'wafer_cost' => $wafer_cost,
                                                    'modified' => date('Y-m-d H:i:s'),
                                                ];
                                            }

                                            /** //Setting data array  */

                                        }

                                        if ($error == 0) {

                                            $connection->begin();

                                            /** Adding Import Log  */
                                            $logData = [
                                                'sheet_name' => $filename,
                                                'file_name' => $file_data['filename'],
                                                'import_module' => $import_folder,
                                                'created_by' => $current_user_id,
                                                'created_at' => date('Y-m-d H:i:s'),
                                                'template_type' => 1,
                                            ];
                                            //print_r($logData); exit;
                                            $this->loadModel('ImportLogs');
                                            $log_entity = $this->ImportLogs->newEntity();
                                            $log_patched = $this->ImportLogs->patchEntity($log_entity, $logData);
                                            $log_result = $this->ImportLogs->save($log_patched);
                                            /** //Adding Import Log  */

                                            if ($log_result) {

                                                $import_log_id = $log_result->id;
                                                $Data_to_insert = array_map(function ($arr) use ($import_log_id) {return $arr + ['import_log_id' => $import_log_id];}, $Data_to_insert);
                                                $Data_to_update = array_map(function ($arr) use ($import_log_id) {return $arr + ['import_log_id' => $import_log_id];}, $Data_to_update);

                                                /** Adding new records */
                                                /*if(!empty($Data_to_insert)){
                                                foreach($Data_to_insert as $key=>$val){
                                                // print_r($val); die();
                                                $entity =  $this->Orders->newEntity();
                                                $patched = $this->Orders->patchEntity($entity, $val);
                                                $patched->wafer_type = $val['wafer_type'];
                                                $result = $this->Orders->save($patched);

                                                if($result) {
                                                // Saving history
                                                $this->loadModel('OrderLotDetails');
                                                $this->loadModel('WaferDetails');
                                                $this->loadModel('OrderDetails');

                                                $orderid = $result->id;

                                                $order_lot_detail = $this->OrderLotDetails->newEntity();
                                                $order_lot_detail_add = $this->OrderLotDetails->patchEntity($order_lot_detail, $val);
                                                $order_lot_detail_add->order_id = $orderid;
                                                $order_lot_detail_add->lot_id = "Lot-1";
                                                $order_lot_detail_add->updated = 1;
                                                for ($j = 1; $j <= 25; $j++) {;
                                                $slotenabled_value =  1;
                                                $column = "es" . $j;
                                                $order_lot_detail_add->$column = $slotenabled_value;

                                                }
                                                $order_detail = $this->OrderLotDetails->save($order_lot_detail_add);
                                                $order_detail_id = $order_detail->id;

                                                if (!empty($order_detail_id)) {
                                                $wafer_detail = $this->WaferDetails->newEntity();
                                                $wafer_detail_add = $this->WaferDetails->patchEntity($wafer_detail, $val);
                                                $wafer_detail_add->order_id = $orderid;
                                                $wafer_detail_add->order_lot_details_id = $order_detail_id;
                                                $wafer_details = $this->WaferDetails->save($wafer_detail_add);
                                                }

                                                $order_detail = $this->OrderDetails->newEntity();
                                                $order_detail_add = $this->OrderDetails->patchEntity($order_detail, $val);
                                                $order_detail_add->order_lot_details_id = $order_detail_id;
                                                $order_detail_add->order_id = $orderid;
                                                $order_detail_add->tool_cost = 0;
                                                $order_detail_add->recipe_id = 0;
                                                for ($s = 1; $s <= 25; $s++) {
                                                $slot = "slot" . $s;
                                                $slot_value = "s" . $s;
                                                $order_detail_add->$slot_value = 1;
                                                }

                                                $order_detail_save = $this->OrderDetails->save($order_detail_add);
                                                $modelArray = array('OrderLotDetails', 'WaferDetails', 'OrderDetails', 'RequiredDocuments', 'OrderNotes');
                                                $historyData = $this->History->fetchHistoryData('Orders',$result->id,'id',$modelArray);
                                                if($historyData){

                                                if ($historyData) {
                                                $this->History->saveHistoryData($result->id, $historyData, 'OrderHistory', 'order_id', 'order_lot_details', 'wafer_details', 'order_details', 'OrderLotDetailHistory', 'WaferDetailHistory', 'OrderDetailHistory', 'order_lot_details_id', 'required_documents', 'RequiredDocumentHistory', 'order_notes', 'OrderNoteHistory');
                                                }
                                                }
                                                }

                                                }

                                                }*/
                                                /** //Adding new records */

                                                foreach ($Data_to_update as $kk => $vv) {
                                                    /** Saving single product */
                                                    $modelArray = array('OrderLotDetails', 'WaferDetails', 'OrderDetails', 'RequiredDocuments', 'OrderNotes', 'OrderTags');
                                                    $this->History->check_previous_order_history('Orders', 'id', $vv['id'], 'OrderHistory', 'order_id', $vv['id'], $modelArray, 'order_lot_details', 'wafer_details', 'order_details', 'OrderLotDetailHistory', 'WaferDetailHistory', 'OrderDetailHistory', 'order_lot_details_id', 'required_documents', 'RequiredDocumentHistory', 'order_notes', 'OrderNoteHistory');
                                                    $entity = $this->Orders->find('all')->where(['id' => $vv['id']])->first();
                                                    $patched = $this->Orders->patchEntity($entity, $vv);
                                                    $patched->wafer_type = $vv['wafer_type'];
                                                    $result = $this->Orders->save($patched);
                                                    $historyData = $this->History->fetchHistoryData('Orders', $vv['id'], 'id', $modelArray);
                                                    if ($historyData) {
                                                        $this->History->saveHistoryData($vv['id'], $historyData, 'OrderHistory', 'order_id', 'order_lot_details', 'wafer_details', 'order_details', 'OrderLotDetailHistory', 'WaferDetailHistory', 'OrderDetailHistory', 'order_lot_details_id', 'required_documents', 'RequiredDocumentHistory', 'order_notes', 'OrderNoteHistory', 'order_id', 'order_tags', 'OrderTagHistory');
                                                    }

                                                    /** //Saving single product */
                                                }

                                                /** Moving file to folder */
                                                $path = WWW_ROOT . 'import-log-files/' . $import_folder . '/';
                                                $dir = new Folder($path, true, 0777);
                                                $uploadPath = $dir->path;
                                                $uploadFile = $uploadPath . $file_data['filename'];
                                                rename($file_data['filepath'], $uploadFile);
                                                /** //Moving file to folder */

                                                $connection->commit();
                                                $success = 1;
                                                $msg = 'Data Imported Successfully';
                                                $this->Flash->success(__($msg));

                                            } else {
                                                $msg = 'Unable to insert data! please contact administrator';
                                                $this->Flash->error(__($msg));
                                            }

                                        } else {
                                            $msg = 'Error!!! Kindly re-verify the sheet data. There is error in ' . $error . ' row(s) of the imported sheet';
                                            $this->Flash->error(__($msg));
                                        }
                                    }
                                    // EOC - new template
                                }
                            } else {
                                throw new Exception("Uploaded file is empty");
                            }

                        } else {
                            throw new Exception("Uploaded file is empty");
                        }

                    }
                } else {
                    throw new Exception("Please upload a file to proceed");
                }

            } catch (\Exception$e) {
                $connection->rollback();
                $message = $e->getMessage();
                $this->Flash->error(__($message));
            } catch (\PDOException$e) {
                $connection->rollback();
                $message = $e->getMessage();
                $this->Flash->error(__($message));
            }

        }
        $this->loadModel('ImportLogs');
        $history = $this->ImportLogs->find('all')->where(['import_module' => $import_folder])->order(['created_at' => 'desc'])->hydrate(false)->toArray();

        $this->set(compact('sheetData', 'head_data', 'error', 'success', 'history'));

    }

    public function ImecImportHistory($orderid){
		$this->loadModel('OrderHistory');
		$this->loadModel('Users');

		$current_user_id = $this->Auth->user('id');

		$allUsers = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
			return $row['first_name'] . ' ' . $row['last_name'];
		}])->hydrate(false)->toArray();

		$history_data = $this->OrderHistory->find('all')
			->select(['imec_recipe_file_real_name', 'created_by','imec_recipe_file', 'created'])
			->where(['order_id' => $orderid, 'imec_recipe_file !=' => ''])
			->order(['id' => 'desc'])
			->hydrate(false)->toArray();

		$this->set(compact('allUsers', 'history_data'));

	}

    public function importHistory()
    {}

    public function viewImportHistory($ImportLogId)
    {
        $this->loadModel('Users');
        $this->loadModel('BusinessUnits');
        $this->loadModel('ImportLogs');
        $template = $this->ImportLogs->find('all')->where(['id' => $ImportLogId])->first();
        $template_val = $template['template_type'];
        $allUsers = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function ($row) {
            return $row['first_name'] . ' ' . $row['last_name'];
        }])->hydrate(false)->toArray();
        $allcompanies = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'abbreviated_name'])->where(['status !=' => 2])->hydrate(false)->toArray();
        $current_user_id = $this->Auth->user('id');
        $current_user = $this->Auth->user();
        $this->loadModel('OrderHistory');
        $history_data = $this->OrderHistory->find('all')
            ->select([

                'OrderHistory.id',
                'OrderHistory.order_id',
                'OrderHistory.request_id',
                'OrderHistory.site_id',
                'OrderHistory.bu_id',
                'OrderHistory.project_number',
                'OrderHistory.wafer_count',
                'OrderHistory.program',
                'OrderHistory.project',
                'OrderHistory.engineer_in_charge',
                'OrderHistory.confidential_level',
                'OrderHistory.expidite_flag',
                'OrderHistory.internal_priority',
                'OrderHistory.order_chargeable',
                'OrderHistory.wafer_provided_by',
                'OrderHistory.wafer_cost',
                'OrderHistory.wafer_type',
                'OrderHistory.coat_check',
                'OrderHistory.shipping_to',
                'OrderHistory.dept_code',
                'OrderHistory.status',
                'OrderHistory.shipped_date',
                'OrderHistory.created_by',
                'OrderHistory.created',
                'OrderHistory.desired_date',
                'OrderHistory.itd_number',
                'OrderHistory.coming_from',
                'OrderHistory.committed_delivery_date',
                'OrderHistory.processing_complete_date',
                'new_records' => "(select count(id) from order_history where order_id = OrderHistory.order_id and id > OrderHistory.id)",
            ])->contain(['Users',
            'Users1',
            'UsersLeft',
            'WaferTypesLeft',
            'Sites',
            'Bu',
            'OrderLotDetailHistory',
            'OrderDetailHistory' => function ($q) {
                return $q->select(['order_id', 'recipe_id', 'tool_cost', 'total_slots_cost' => 'CONCAT(`s1`+`s2`+`s3`+`s4`+`s5`+`s6`+`s7`+`s8`+`s9`+`s10`+`s11`+`s12`+`s13`+`s14`+`s15`+`s16`+`s17`+`s18`+`s19`+`s20`+`s21`+`s22`+`s23`+`s24`+`s25`)*(`tool_cost`)', 'enabled_slots' => 'CONCAT(`s1`+`s2`+`s3`+`s4`+`s5`+`s6`+`s7`+`s8`+`s9`+`s10`+`s11`+`s12`+`s13`+`s14`+`s15`+`s16`+`s17`+`s18`+`s19`+`s20`+`s21`+`s22`+`s23`+`s24`+`s25`)'])
                    ->contain([
                        'RecipesLeft.Sites' => function ($q) {return $q->select(['site_name' => 'site_name', 'site_id' => "Sites.id", 'currency_symbol' => 'currency_symbol']);},
                    ]);
            },
        ])
            ->where(['OrderHistory.import_log_id' => $ImportLogId]); //->hydrate(false)->toArray();
        //echo '<pre>';print_r($history_data); exit;

        if ($this->request->is('post')) {
            $connection = ConnectionManager::get('default');
            try {
                $posted_data = $this->request->data();
                $history_ids = $posted_data['idds'];

                if (!empty($history_ids)) {
                    $recordUpdated = 0;
                    for ($x = 0; $x < count($history_ids); $x++) {
                        $h_id = $history_ids[$x];
                        $recordUpdated = $this->rollBackSingleRecord($h_id, $recordUpdated);
                    }
                    if (count($history_ids) == $recordUpdated) {
                        $connection->commit();
                        $this->Flash->success(__('Success!!! Selected data has been rolled back to previous version'));
                    } else {
                        throw new Exception("Unable to rollback data");
                    }
                } else {
                    throw new Exception("Please select atleast one record for data rollback");
                }

            } catch (\Exception$e) {
                $connection->rollback();
                $message = $e->getMessage();
                $this->Flash->error(__($message));
            } catch (\PDOException$e) {
                $connection->rollback();
                $message = $e->getMessage();
                $this->Flash->error(__($message));
            }
        }

        $this->set(compact('history_data', 'allUsers', 'template_val', 'allcompanies'));
    }

    public function rollBackSheet($ImportLogId)
    {
        $this->loadModel('OrderHistory');
        $history_data = $this->OrderHistory->find('all')
            ->select([
                'id',
            ])
            ->where(['import_log_id' => $ImportLogId])->hydrate(false)->toArray();
        if (!empty($history_data)) {
            $connection = ConnectionManager::get('default');
            try {
                $recordUpdated = 0;
                foreach ($history_data as $k => $v) {
                    $h_id = $v['id'];
                    $recordUpdated = $this->rollBackSingleRecord($h_id, $recordUpdated);
                }

                if (count($history_data) == $recordUpdated) {
                    $connection->commit();
                    $this->Flash->success(__('Success!!! Selected data has been rolled back to previous version'));
                } else {
                    $this->Flash->error("Unable to rollback data");
                }

            } catch (\Exception$e) {
                $connection->rollback();
                $message = $e->getMessage();
                $this->Flash->error(__($message));
            } catch (\PDOException$e) {
                $connection->rollback();
                $message = $e->getMessage();
                $this->Flash->error(__($message));
            }
        } else {
            $this->Flash->error(__('No record found for imported sheet'));
        }
        return $this->redirect(['action' => 'importHistory']);

    }

    public function rollBackSingleRecord($h_id, $recordUpdated)
    {

        $current_user_id = $this->Auth->user('id');
        $this->loadModel('OrderHistory');
        $this->loadModel('OrderTagHistory');
        $this->loadModel('OrderTags');
        $this->loadModel('Orders');
        $current_record = $this->OrderHistory->find('all')->where(['id' => $h_id])->first();
        $last_record = $this->OrderHistory->find('all')->where(['id <' => $h_id, 'order_id' => $current_record->order_id])->order(['id' => 'desc'])->first();

        $tag_last_record = $this->OrderTagHistory->find('all')
            ->where(['order_id' => $last_record->id])
            ->order(['id' => 'desc'])->toArray();

        if ($last_record) {
            $data = [

                'site_id' => $last_record->site_id,
                'bu_id' => $last_record->bu_id,
                'project_number' => $last_record->project_number,
                'wafer_count' => $last_record->wafer_count,
                'program' => $last_record->program,
                'project' => $last_record->project,
                'engineer_in_charge' => $last_record->engineer_in_charge,
                'confidential_level' => $last_record->confidential_level,
                'internal_priority' => $last_record->internal_priority,
                'order_chargeable' => $last_record->order_chargeable,
                'wafer_provided_by' => $last_record->wafer_provided_by,
                'wafer_type' => $last_record->wafer_type,
                'coat_check' => $last_record->coat_check,
                'shipping_to' => $last_record->shipping_to,
                'dept_code' => $last_record->dept_code,
                'status' => $last_record->status,
                'modified_by' => $last_record->modified_by,
                'for_reports' => $last_record->for_reports,
                'shipped_date' => $last_record->shipped_date,
                'arrover_string' => $last_record->arrover_string,
                'wafer_cost' => $last_record->wafer_cost,
                'desired_date' => $last_record->desired_date,
                'status' => $last_record->status,
                'modified_by' => $current_user_id,
                'modified' => date('Y-m-d H:i:s'),
                'import_log_id' => null,
            ];
        } else {
            $data = [
                'status' => 'cancelled_order',
                'modified_by' => $current_user_id,
                'modified' => date('Y-m-d H:i:s'),
                'import_log_id' => null,
            ];
        }

        $condition = array('order_id' => $current_record->order_id);
        $this->OrderTags->deleteAll($condition, false);

        if (!empty($tag_last_record)) {
            $tag_id_arr = [];
            foreach ($tag_last_record as $tag_key => $tag_value) {

                $tag_id_arr[] = [
                    'tag_id' => $tag_value->tag_id,
                    'order_id' => $current_record->order_id,
                ];
            }
            if (!empty($tag_id_arr)) {
                $entities = $this->OrderTags->newEntities($tag_id_arr);
                $result = $this->OrderTags->saveMany($entities);

            }

        }

        $mainDBrecord = $this->Orders->find('all')->where(['id' => $current_record->order_id])->first();
        if ($mainDBrecord) {
            $patched = $this->Orders->patchEntity($mainDBrecord, $data);

            $result = $this->Orders->save($patched);
            if ($result) {
                $modelArray = array('OrderLotDetails', 'WaferDetails', 'OrderDetails', 'RequiredDocuments', 'OrderNotes', 'OrderTags');
                $historyData = $this->History->fetchHistoryData('Orders', $current_record->order_id, 'id', $modelArray);
                if ($historyData) {
                    $this->History->saveHistoryData($current_record->order_id, $historyData, 'OrderHistory', 'order_id', 'order_lot_details', 'wafer_details', 'order_details', 'OrderLotDetailHistory', 'WaferDetailHistory', 'OrderDetailHistory', 'order_lot_details_id', 'required_documents', 'RequiredDocumentHistory', 'order_notes', 'OrderNoteHistory', 'order_id', 'order_tags', 'OrderTagHistory');
                }
                $recordUpdated++;
            }
        }
        return $recordUpdated;
    }

    public function sampleFile($type = 0)
    {
        if ($type == 1) {
            $file = 'OrdersSampleTemplate';
            $header_data = [
                'ID (Read-only)',
                'Site Name (Required)',
                'Request ID (Read-only)',
                'Order Title(Required)',
                'Requester(Required)',
                'Owner(Required)',
                'Request Date(Read-only)',
                'Process Completion Date (Read-only)',
                'Shipped Date (Read-only)',
                '# no of process(Read-only)',
                'Wafer Count (Read-only)',
                'Status(Required)',
                'Project Number(Required)',
                'Department Code(Required)',
                'Description(Optional)',
                'Tags(Optional)',
                'Redo Reason(Required if Redo Tag is included)',
                'Redo Request Id(Required if Redo Tag is included)',
                'Route Id(Read-only)',
                'Business Unit(Required)',
                'Approver Manager(Read-only)',
                'Phone(Read-only)',
                'Expedite Flag(Required)',
                'Confidential Flag(Required)',
                'Desired Delivery Date (YYYY-MM-DD)(Optional)',
                'Committed Delivery Date(YYYY-MM-DD)(Required)',
                'Internal Priority(Required)',
                'Shipping To (Requestor"s Address)(Required)',
                'Wafer Provided By(Required for TTCA)',
                'Coming From (Address)',
                'Coat Check(Optional)',
                'Wafer Type(Required for TTCA)',
                'Order Chargeable(Required)',
                'Assign Lot ID(Optional)',
                'Priority(Read-only)',
            ];
        } else {
            $file = 'OrdersSampleNewTemplate';
            $header_data = [
                'ID(Read-only)',
                'Site Name (Required)',
                'Order Title (Required)',
                'Request ID(Read-only)',
                'Project Number(Required)',
                'Department Code(Required)',
                'Description(optional)',
                'Tags(optional)',
                'Redo Reason(Required if Redo Tag is included)',
                'Redo Request Id(Required if Redo Tag is included)',
                'Route Id(Read-only)',
                'Company(Read-only)',
                'Business Unit(Required)',
                'Order For(Required)',
                'Engineer In Charge(Required)',
                'Approver Manager(Read-only)',
                'Phone(Read-only)',
                'Expedite Flag(Required)',
                'Confidential Level(Required)',
                'Desired Delivery Date(YYYY-MM-DD)(Optional)',
                'Committed delivery date(YYYY-MM-DD)(Required)',
                'Shipped Date (Read-only)',
                'Starting process date(Read-only)',
                'Moving to manager approval date(Read-only)',
                'Internal Priority(Required)',
                'Shipping To(Requestors Address)(Required)',
                'Wafer Provided By(Required for TTCA)',
                'Coming From (Address)(Optional)',
                'Coat Check(Optional)',
                'Wafer Type(Required for TTCA)',
                'Order Chargeable(Required)',
                'Assign Lot ID(Optional)',
                'SpaceFinder Lot ID (SF ID, TIA ID)(Optional)',
                'Lot Number (Read-only) ',
                '# no of process (Read-only)',
                'Wafer Count (Read-only)',
                'Status(Required)',
                'Priority(Read-only)',
                'Request Date(Read-only)',
                'TTCA Wafer Cost(USD) (Read-only)',
                'TTCA Process Cost(USD) (Read-only)',
                'TTCA Markup Cost(USD) (Read-only)',
                'TTCA Total Cost(USD) (Read-only)	',
                'CRD Wafer Cost(YEN) (Read-only)',
                'CRD Process Cost(YEN) (Read-only)',
                'CRD Markup Cost(YEN) (Read-only)',
                'CRD Total Cost(YEN) (Read-only)',
                'TIA Wafer Cost(YEN) (Read-only)',
                'TIA Process Cost(YEN) (Read-only)',
                'TIA Management Cost(YEN) (Read-only)',
                'TIA Total Cost(YEN) (Read-only)',
            ];
        }
        $this->export_sheet($header_data, $file);
        exit;
    }
    /** //Import Process */
    public function getUserBussinessUnitImport($id = null)
    {
        $this->loadModel('Users');

        if (!empty($id)) {
            $Users = $this->Users->find('all', [
                'contain' => ['BusinessUnits']
                , 'conditions' => ['Users.id' => $id]])->first();
            $projectCode = $Users->BusinessUnits->project_code_required;
            $data['project_code'] = $projectCode;
            $data['approver_manager'] = '';
            $data['company'] = $Users->BusinessUnits->abbreviated_name;
            $data['employeeId'] = $Users->employee_id;
            $data['phone'] = $Users->phone;
            $data['dept_code'] = $Users->dept_code; //comment for live
            $data['searchby'] = '*' . $Users->last_name . ', ' . $Users->first_name;

            $approver_manager_id = $Users->approver_manager;
            if (!empty($approver_manager_id)) {
                $approver_manager = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function ($row) {
                    return $row['first_name'] . ' ' . $row['last_name'];
                }])->where(['id =' => $approver_manager_id])->hydrate(false)->toArray();
                $data['approver_manager'] = $approver_manager[$approver_manager_id];
            }
            if (!empty($Users->business_unit)) {
                $this->loadModel('Bu');

                $bu_unit = $this->Bu->find('all')->select(['id', 'name'])->where(['business_unit_id' => $Users->business_unit, 'status' => 0])->order(['Bu.name' => 'asc'])->hydrate(false)->toArray();
                //$bu_unit = $this->Bu->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['business_unit_id' => $Users->business_unit, 'status'=>0])->hydrate(false)->toArray();
                //if($projectCode == 1){
                if (empty($bu_unit)) {
                    $bu_unit[0]['id'] = 0;
                    $bu_unit[0]['name'] = "None";
                    //$bu_unit[0] = 'None';
                }
                //}

                //echo json_encode($data);
            }
            $data['bu_unit'] = $bu_unit;
        }
        //echo "<pre>"; print_r($data); exit;
        return $data;
        //    die;
    }
    public function checkRequestId($departmentData, $requestId, $orderId = false)
    {
        $where['request_id'] = $requestId;

        $requestIdArr = explode('-', $requestId);
        $last_count = $requestIdArr[count($requestIdArr) - 1];

        if ($orderId) {
            $where['id !='] = $orderId;
        }

        $this->loadModel('Orders');
        $isExist = $this->Orders->find()->where($where)->count();

        if ($isExist == 0) {

            $userid = $this->Auth->user('id');

            $department = $this->Departments->get($departmentData['id'], [
                'contain' => [],
            ]);
            $department = $this->Departments->patchEntity($department, $this->request->getData());
            $department->last_order_count = $last_count;
            $department->modified_by = $userid;
            $department->count_change_note = null;
            $department->dept_merge_unmerge_id = null;
            $department->show_history = 0;
            $department->history_note = '';
            $last_deartment = $this->Departments->save($department);
            if (!empty($last_deartment->id)) {
                //$this->department_history($last_deartment->id);
            }

            return $requestId;
        } else {
            $new_count = str_pad($last_count + 1, 3, '0', STR_PAD_LEFT);

            $requestId = str_replace($last_count, $new_count, $requestId);
            return $this->checkRequestId($departmentData, $requestId, $orderId);

        }

    }

    public function selectWafersImport()
    {

        $this->loadModel('WaferTypes');
        $wafer_type = $this->WaferTypes->find('all')->select(['id', 'wafer_type', 'waferid'])->where(['status' => 0, 'organization' => 1])->order(['WaferTypes.wafer_type' => 'asc'])->hydrate(false)->toArray();
        // $wafer_type = $this->WaferTypes->find('list', ['keyField' => 'id', 'valueField' => function ($row) {
        //                 return $row['wafer_type'] . ' / ' . $row['waferid'];
        //             }])->where(['status' => 0, 'organization' => 1])->order(['WaferTypes.wafer_type' => 'asc'])->hydrate(false)->toArray();
        //    print_r($wafer_type); exit;
        // print_r($wafer_type); exit;
        foreach ($wafer_type as &$type) {
            $type['wafer_type'] = html_entity_decode($type['wafer_type']);
        }
        return $wafer_type;
    }

    public function selectOrganization()
    {
        $this->loadModel('BusinessUnits');
        $bu = $this->BusinessUnits->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['id' => 1])->hydrate(false)->toArray();
        $bu[0] = "Customer";
        sort($bu);
        return $bu;
    }

    public function changeStatusPermission($id)
    {
        $this->loadModel('OrderDetails');
        $this->loadModel('Recipes');
        $order_detail = $this->OrderDetails->find()->where(['order_id' => $id])->hydrate(false)->toArray();
        $permission = 0; // 0 can change the status
        if (!empty($order_detail)) {
            foreach ($order_detail as $order) {
                if ($order['recipe_id'] == 0 && $order['order_recipe_type'] == 0) {
                    $permission = 1;
                }
                if ($order['recipe_id'] != 0) {
                    $recipe_detail = $this->Recipes->get(['id' => $order['recipe_id']]);
                    if ($recipe_detail->status == 3) {
                        $permission = 1;
                    }
                }
            }
        }
        return $permission;
    }

    public function getWaferCost($id)
    {
        $this->loadModel('WaferTypes');
        $waferDetails = $this->WaferTypes->find()->where(['id' => $id])->first();
        if (isset($waferDetails->cost)) {
            return $waferDetails->cost;
        } else {
            return 0;
        }
    }
    public function getSiteCurrencySymbol($id)
    {

        $returData = "";
        if ($id) {
            $data = $this->Sites->find()->select(['currency_symbol'])->where(['id' => $id])->hydrate(false)->first();
            if ($data) {
                $returData = $data['currency_symbol'];
            }
        }
        return $returData;
    }

    public function checkDateFormat($date)
    {
        //print_r($date); exit;
        $date = explode('-', $date);
        $year = isset($date[0]) ? (int) $date[0] : 0;
        $month = isset($date[1]) ? (int) $date[1] : 0;
        $day = isset($date[2]) ? (int) $date[2] : 0;
        $result = (!checkdate($month, $day, $year)) ? 0 : 1;
        //echo $result; exit;
        return $result;
    }
}
