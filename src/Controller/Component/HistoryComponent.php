<?php

namespace App\Controller\Component;
use Cake\Routing\Router;
use Cake\Core\Configure;
use Cake\Controller\Component;
use Cake\ORM\TableRegistry;
use Cake\Mailer\Email;
use Cake\Network\Http\Client;
use Cake\Datasource\ConnectionManager;

class HistoryComponent extends Component {
    public $components = array(
        'Cookie'
    );
    
    
    public function departmentHistory($id){
        return true;
        $this->Departments = TableRegistry::get('Departments');
        
        $department = $this->Departments->find()->where(['id'=>$id])->hydrate(false)->toArray();
       
        $departments = array();
        if(!empty($department)){
            foreach($department[0] as $k => $departm){
                if($k != 'created' && $k != 'modified' && $k != 'id'){
                    $departments[$k] = $departm;
                }else{

                }
            }
        }
        $connection = ConnectionManager::get('default_history');
        //$this->loadModel('DepartmentHistory');
        $this->DepartmentHistory = TableRegistry::get('DepartmentHistory');
        $this->DepartmentHistory->setConnection($connection);
        $departmentHistory = $this->DepartmentHistory->newEntity();
       
        $departmentHistory = $this->DepartmentHistory->patchEntity($departmentHistory, $departments);
        
        $departmentHistory->department_id = $id;
       
        //$this->DepartmentHistory->save($departmentHistory);
        return true;
    }
    
    public function fetchHistoryData($model,$id,$key,$modelArray,$plugin = null){
        $model = ($plugin) ? $plugin.'.'.$model : $model;
        $this->$model = TableRegistry::get($model);
        $allData = $this->$model->find()->contain($modelArray)->where([$key=>$id])->hydrate(false)->toArray();
        if(!empty($allData)){
            return $allData;
        }else{
            return false;
        }
    }
    
    public function saveHistoryDatas($id,$historyData,$defaultTable,$col1,$key1 = null,$key2 = null,$key3 = null,$table1 = null,$table2 = null,$table3 = null,$col2 = null,$key4 = null,$table4 = null,$plugin = null,$col3 = null){
        $user = $this->request->session()->read('Auth.User');    
        $userId = $user['id'];
        
        $connection = ConnectionManager::get('default_history');
        
        if(!empty($historyData)){
            foreach($historyData as $k => $allData){
//                pr($allData);
//                die;
                $defaultArray = array();
                foreach($allData  as $j => $data){
                    if($j != 'created' && $j != 'id'){
                        $defaultArray[$j] = $data;
                    }else{

                    }
                }
                $defaultTable = ($plugin) ? $plugin.'.'.$defaultTable : $defaultTable;
                $this->$defaultTable = TableRegistry::get($defaultTable);
                $this->$defaultTable->setConnection($connection);
                
                $defaultTableData = $this->$defaultTable->newEntity();
                $defaultTableData = $this->$defaultTable->patchEntity($defaultTableData, $defaultArray);
                if(empty($allData['modified'])){
                    $defaultTableData->modified = '';
                }
                $defaultTableData->modified = date('Y-m-d H:i:s');
                $defaultTableData->$col1 = $id;
                $defaultTableData->modified_by = $userId;
                if($col3) {
                    $defaultTableData->$col3 = 1;
                }
                $default_last_id = $this->$defaultTable->save($defaultTableData);
                
                if($key1 != Null && $table1 != NULL){
                    $table1 = ($plugin) ? $plugin.'.'.$table1 : $table1;
                    if(isset($allData[$key1]) && !empty($allData[$key1]) && $default_last_id->id){
                        foreach($allData[$key1] as $k => $data){
                            $this->$table1 = TableRegistry::get($table1);
                            $this->$table1->setConnection($connection);
                            unset($data['id']);
                            $defaultTableData = $this->$table1->newEntity();                           
                            $defaultTableData = $this->$table1->patchEntity($defaultTableData, $data);
                            $defaultTableData->$col1 = $default_last_id->id;
                            $table1_last_id = $this->$table1->save($defaultTableData);
                            
                        }
                    }
                }
                if($key2 != Null && $table2 != NULL){
                    $table2 = ($plugin) ? $plugin.'.'.$table2 : $table2;
                    if(isset($allData[$key2]) && !empty($allData[$key2]) && $table1_last_id->id){
                        foreach($allData[$key2] as $k => $data){
                            
                            $this->$table2 = TableRegistry::get($table2);
                            $this->$table2->setConnection($connection);
                
                            $defaultTableData = $this->$table2->newEntity();                           
                            $defaultTableData = $this->$table2->patchEntity($defaultTableData, $data);
                            $defaultTableData->$col1 = $default_last_id->id;;
                            if($col2 != Null){
                                $defaultTableData->$col2 = $table1_last_id->id;
                            }
                            $table2_last_id = $this->$table2->save($defaultTableData);
                            
                        }
                    }
                }
                if($key3 != Null && $table3 != NULL){
                    

                  //  if(isset($allData[$key3]) && !empty($allData[$key3]) && $table2_last_id->id){
                    $table3 = ($plugin) ? $plugin.'.'.$table3 : $table3;
                    if(isset($allData[$key3]) && !empty($allData[$key3])){
                        foreach($allData[$key3] as $k => $data){
                            
                            $this->$table3 = TableRegistry::get($table3);
                            $this->$table3->setConnection($connection);
                
                            $defaultTableData = $this->$table3->newEntity();                           
                            $defaultTableData = $this->$table3->patchEntity($defaultTableData, $data);
                            $defaultTableData->$col1 = $default_last_id->id;
                            if($col2 != Null){
                                $defaultTableData->$col2 = $table1_last_id->id;
                            }
                            $table3_last_id = $this->$table3->save($defaultTableData);
                            
                        }
                    }
                }
                
                if($key4 != Null && $table4 != NULL){
                     $table4 = ($plugin) ? $plugin.'.'.$table4 : $table4;
                    if(isset($allData[$key4]) && !empty($allData[$key4]) && $default_last_id->id){
                        foreach($allData[$key4] as $k => $data){
                            $this->$table4 = TableRegistry::get($table4);
                            $this->$table4->setConnection($connection);
                            $defaultTableData = $this->$table4->newEntity();                           
                            $defaultTableData = $this->$table4->patchEntity($defaultTableData, $data);
                            $defaultTableData->$col1 = $default_last_id->id;
                            $table1_last_id = $this->$table4->save($defaultTableData);
                        }
                    }
                }
            }
        }
    }
    public function saveHistoryDatasPlugin($id,$historyData,$defaultTable,$col1,$key1 = null,$key2 = null,$key3 = null,$table1 = null,$table2 = null,$table3 = null,$col2 = null,$key4 = null,$table4 = null,$plugin = null,$col3 = null){
        $user = $this->request->session()->read('Auth.User');    
        $userId = $user['id'];
        $lastAvgSavData = array();
        $lastRecordUpdate = array();
        $previousRecordUpdate = array();
        $lastRecordDateTime = array();
        $connection = ConnectionManager::get('default_history');
        $defaultTable = ($plugin) ? $plugin.'.'.$defaultTable : $defaultTable;
        $historyTable = $defaultTable;
        $this->$defaultTable = TableRegistry::get($defaultTable);
        $this->$defaultTable->setConnection($connection);
        $modelArray = array('SwDocumentHistory');
        //echo $historyTable; exit;
        if($plugin) {
            $avg_inc_flag = 1;
            $timeDiff = 0;
            
            $statusIndex = Configure::read('sw_status_index');
            $statusIndexCurrent = array_search($historyData[0]['status'], $statusIndex);
            //echo $statusIndexCurrent; exit;
            $lastHistoryData = $this->$historyTable->find()->contain($modelArray)->where([$col1=>$id])->order(['id'=>'DESC'])->limit(1)->hydrate(false)->toArray();
            $lastAvgSavData = $this->$historyTable->find()->where([$col1=>$id,'avg_inc_flag' => 1])->order(['id'=>'DESC'])->limit(1)->hydrate(false)->toArray();
            
            if(!empty($lastAvgSavData)){
                //pr($lastAvgSavData);
                $statusIndexlast = array_search($lastHistoryData[0]['status'], $statusIndex);
                //echo $statusIndexlast .'----------'.$statusIndexCurrent;
                //echo "<br>";
                if($statusIndexlast < $statusIndexCurrent){
                    $lastRecordUpdate = $lastAvgSavData;
                    //echo $lastAvgSavData[0]['time_for_avg'].'<br>';
                    //echo date('y-m-d h:i').'<br>';
                    //echo strtotime($lastAvgSavData[0]['time_for_avg']).'<br>';
                    //echo strtotime(date('y-m-d h:i')).'<br>';
                    $timeDiff =  (strtotime(date('y-m-d H:i')) - strtotime($lastAvgSavData[0]['time_for_avg']->i18nFormat()))/ 60;
                    $avg_inc_flag = 1;
                    //die();
                }else if($statusIndexlast > $statusIndexCurrent){
                    //echo $statusIndexCurrent;
                    $previousRecordUpdate = $this->$historyTable->find()->where([$col1=>$id,'avg_inc_flag' => 1,'status_index >=' => $statusIndexCurrent])->order(['id'=>'DESC'])->hydrate(false)->toArray();
                    //debug($previousRecordUpdate);
                    $lastRecordDateTime = $this->$historyTable->find()->where([$col1=>$id,'avg_inc_flag' => 1,'status_index >=' => $statusIndexCurrent])->order(['id'=>'ASC'])->limit(1)->hydrate(false)->toArray();
                    $avg_inc_flag = 1;
                }else{
                    $avg_inc_flag = 0;
                    $timeDiff = 0;
                }
            }
           
        }
        if(!empty($historyData)){
            foreach($historyData as $k => $allData){
//                pr($allData);
//                die;
                $defaultArray = array();
                foreach($allData  as $j => $data){
                    if($j != 'created' && $j != 'id'){
                        $defaultArray[$j] = $data;
                    }else{

                    }
                }
               
                
                $defaultTableData = $this->$defaultTable->newEntity();
                $defaultTableData = $this->$defaultTable->patchEntity($defaultTableData, $defaultArray);
                if(empty($allData['modified'])){
                    $defaultTableData->modified = '';
                }
                if($col3) {
                    $defaultTableData->$col3 = 1;
                }
                $defaultTableData->modified = '';
                $defaultTableData->status_index = $statusIndexCurrent;
                $defaultTableData->avg_inc_flag = $avg_inc_flag;
                $defaultTableData->time_for_avg = date('Y-m-d H:i:s');
                $defaultTableData->$col1 = $id;
                $defaultTableData->modified_by = $userId;
                $default_last_id = $this->$defaultTable->save($defaultTableData);
                if($default_last_id->id && !empty($lastRecordUpdate)){
                    $updateLastAvgSavRecord = $this->$defaultTable->get($lastRecordUpdate[0]['id']);
                    $updateLastAvgSavRecord->time_diff = $timeDiff;
                    $this->$defaultTable->save($updateLastAvgSavRecord);
                }
                
               if(!empty($previousRecordUpdate) && $default_last_id->id){
                   //pr($previousRecordUpdate);
                   foreach($previousRecordUpdate as $previousRecord){
                        $updateLastAvgSavRecord = $this->$defaultTable->get($previousRecord['id']);
                        $updateLastAvgSavRecord->time_diff = 0;
                        $updateLastAvgSavRecord->avg_inc_flag = 0;
                        $this->$defaultTable->save($updateLastAvgSavRecord);
                   }
               }
               
               if($lastRecordDateTime && $default_last_id->id){
                    $updateLastAvgSavRecord = $this->$defaultTable->get($default_last_id->id);
                    $updateLastAvgSavRecord->time_diff = $timeDiff;
                    $updateLastAvgSavRecord->time_for_avg = $lastRecordDateTime[0]['time_for_avg'];  // check here
                    $this->$defaultTable->save($updateLastAvgSavRecord);
               }
                if($key1 != Null && $table1 != NULL){
                    $table1 = ($plugin) ? $plugin.'.'.$table1 : $table1;
                    if(isset($allData[$key1]) && !empty($allData[$key1]) && $default_last_id->id){
                        foreach($allData[$key1] as $k => $data){
                            $this->$table1 = TableRegistry::get($table1);
                            $this->$table1->setConnection($connection);
                            unset($data['id']);
                            $defaultTableData = $this->$table1->newEntity();                           
                            $defaultTableData = $this->$table1->patchEntity($defaultTableData, $data);
                            $defaultTableData->$col1 = $default_last_id->id;
                            $table1_last_id = $this->$table1->save($defaultTableData);
                            
                        }
                    }
                }
                if($key2 != Null && $table2 != NULL){
                    $table2 = ($plugin) ? $plugin.'.'.$table2 : $table2;
                    if(isset($allData[$key2]) && !empty($allData[$key2]) && $table1_last_id->id){
                        foreach($allData[$key2] as $k => $data){
                            
                            $this->$table2 = TableRegistry::get($table2);
                            $this->$table2->setConnection($connection);
                
                            $defaultTableData = $this->$table2->newEntity();                           
                            $defaultTableData = $this->$table2->patchEntity($defaultTableData, $data);
                            $defaultTableData->$col1 = $default_last_id->id;;
                            if($col2 != Null){
                                $defaultTableData->$col2 = $table1_last_id->id;
                            }
                            $table2_last_id = $this->$table2->save($defaultTableData);
                            
                        }
                    }
                }
                if($key3 != Null && $table3 != NULL){
                    

                  //  if(isset($allData[$key3]) && !empty($allData[$key3]) && $table2_last_id->id){
                    $table3 = ($plugin) ? $plugin.'.'.$table3 : $table3;
                    if(isset($allData[$key3]) && !empty($allData[$key3])){
                        foreach($allData[$key3] as $k => $data){
                            
                            $this->$table3 = TableRegistry::get($table3);
                            $this->$table3->setConnection($connection);
                
                            $defaultTableData = $this->$table3->newEntity();                           
                            $defaultTableData = $this->$table3->patchEntity($defaultTableData, $data);
                            $defaultTableData->$col1 = $default_last_id->id;
                            if($col2 != Null){
                                $defaultTableData->$col2 = $table1_last_id->id;
                            }
                            $table3_last_id = $this->$table3->save($defaultTableData);
                            
                        }
                    }
                }
                
                if($key4 != Null && $table4 != NULL){
                     $table4 = ($plugin) ? $plugin.'.'.$table4 : $table4;
                    if(isset($allData[$key4]) && !empty($allData[$key4]) && $default_last_id->id){
                        foreach($allData[$key4] as $k => $data){
                            $this->$table4 = TableRegistry::get($table4);
                            $this->$table4->setConnection($connection);
                            $defaultTableData = $this->$table4->newEntity();                           
                            $defaultTableData = $this->$table4->patchEntity($defaultTableData, $data);
                            $defaultTableData->$col1 = $default_last_id->id;
                            $table1_last_id = $this->$table4->save($defaultTableData);
                        }
                    }
                }
            }
        }
    }
    
    public function saveHistoryData($id,$historyData,$defaultTable,$col1,$key1 = null,$key2 = null,$key3 = null,$table1 = null,$table2 = null,$table3 = null,$col2 = null,$key4 = null,$table4 = null,$key5 = null,$table5 = null, $col6 = null, $key6 = null, $table6 = null,$manualuserid = null){
        
        $this->Orders = TableRegistry::get('Orders');
        $modelArray = array('OrderLotDetails','WaferDetails','OrderDetails','RequiredDocuments');
        $currentData = $this->Orders->find()->contain($modelArray)->where(['id'=>$id])->hydrate(false)->toArray();
        
        $historyTable = $defaultTable;
        $connection = ConnectionManager::get('default_history');
        $this->$historyTable = TableRegistry::get($defaultTable);
        $this->$historyTable->setConnection($connection);
       
        $checkingEngineerIncCharge = $this->$historyTable->find()->where(['order_id'=>$id,'engineer_in_charge !=' => ''])->hydrate(false)->toArray();
       // echo 'hhhhh'; exit;
        $modelArray = array('OrderLotDetailHistory','WaferDetailHistory','OrderDetailHistory');
        $lastHistoryData = $this->$historyTable->find()->contain($modelArray)->where(['order_id'=>$id])->order(['id'=>'DESC'])->limit(1)->hydrate(false)->toArray();
        //pr($lastHistoryData);
        //pr($historyData);
        $lastAvgSavData = array();
        $lastRecordUpdate = array();
        $previousRecordUpdate = array();
        $lastRecordDateTime = array();
        $statusIndex = Configure::read('status_index');
        //$lastHistoryData[0]['created'].'<br>';
        $statusIndexCurrent = array_search($historyData[0]['status'], $statusIndex);
        
        //strtotime($lastHistoryData[0]['created']->i18nFormat()).'<br>';
        //strtotime(date('y-m-d h:i')).'<br>';
        $avg_inc_flag = 1;
        $timeDiff = 0;
        
        //echo $lastHistoryData[0]['status'];
        //die();
        $insertion = 1;
        if(empty($checkingEngineerIncCharge) && !empty($lastHistoryData)){
            $historyDataCopy = $historyData;
            $lastHistoryDataCopy = $lastHistoryData;
            unset($lastHistoryDataCopy[0]['order_detail_history']);
            unset($lastHistoryDataCopy[0]['wafer_detail_history']);
            unset($lastHistoryDataCopy[0]['order_lot_detail_history']);
            unset($lastHistoryDataCopy[0]['id']);
            unset($lastHistoryDataCopy[0]['order_id']);
            unset($lastHistoryDataCopy[0]['created']);
            unset($lastHistoryDataCopy[0]['revision']);
            unset($lastHistoryDataCopy[0]['modified']);
            unset($lastHistoryDataCopy[0]['modified_by']);
            unset($lastHistoryDataCopy[0]['engineer_check']);
            unset($historyDataCopy[0]['order_details']);
            unset($historyDataCopy[0]['wafer_details']);
            unset($historyDataCopy[0]['order_lot_details']);
            unset($historyDataCopy[0]['required_documents']);
            unset($historyDataCopy[0]['id']);
            unset($historyDataCopy[0]['created']);
            unset($historyDataCopy[0]['modified']);
            unset($historyDataCopy[0]['modified_by']);
            $result = array_diff_assoc($historyDataCopy[0],$lastHistoryDataCopy[0]);
            if(!empty($result) && count($result) > 1){
                $insertion = 1;
            }else{
                if(array_key_exists("engineer_in_charge",$result)){
                    $insertion = 0;
                }else{
                    $insertion = 1;
                }
            }
        }
        
        $revision = 0;
        if(!empty($lastHistoryData)){
            if($lastHistoryData[0]['wafer_type'] != $historyData[0]['wafer_type']){
                $revision = 1;
            }else{
                $revision = 0;
            }
            
            $lastAvgSavData = $this->$historyTable->find()->where(['order_id'=>$id,'avg_inc_flag' => 1])->order(['id'=>'DESC'])->limit(1)->hydrate(false)->toArray();
            if(!empty($lastAvgSavData)){
                //pr($lastAvgSavData);
                $statusIndexlast = array_search($lastHistoryData[0]['status'], $statusIndex);
                //echo $statusIndexlast .'----------'.$statusIndexCurrent;
                //echo "<br>";
                if($statusIndexlast < $statusIndexCurrent){
                    $lastRecordUpdate = $lastAvgSavData;
                    //echo $lastAvgSavData[0]['time_for_avg'].'<br>';
                    //echo date('y-m-d h:i').'<br>';
                    //echo strtotime($lastAvgSavData[0]['time_for_avg']).'<br>';
                    //echo strtotime(date('y-m-d h:i')).'<br>';
                    $timeDiff =  (strtotime(date('y-m-d H:i')) - strtotime($lastAvgSavData[0]['time_for_avg']->i18nFormat()))/ 60;
                    $avg_inc_flag = 1;
                    //die();
                }else if($statusIndexlast > $statusIndexCurrent){
                    //echo $statusIndexCurrent;
                    $previousRecordUpdate = $this->$historyTable->find()->where(['order_id'=>$id,'avg_inc_flag' => 1,'status_index >=' => $statusIndexCurrent])->order(['id'=>'DESC'])->hydrate(false)->toArray();
                    //debug($previousRecordUpdate);
                    $lastRecordDateTime = $this->$historyTable->find()->where(['order_id'=>$id,'avg_inc_flag' => 1,'status_index >=' => $statusIndexCurrent])->order(['id'=>'ASC'])->limit(1)->hydrate(false)->toArray();
//                    if($lastRecordDateTime){
//                        $lastRecordDateTime = $lastRecordDateTime;
//                        //$timeDiff =  (strtotime(date('y-m-d h:i')) - strtotime($lastRecordUpdate[0]['time_for_avg']->i18nFormat()))/ 60;
//                        $timeDiff =  0;
//                    }else{
//                        $lastRecordDateTime = $this->$historyTable->find()->where(['order_id'=>$id,'avg_inc_flag' => 1])->order(['id'=>'ASC'])->limit(1)->hydrate(false)->toArray();
//                        $timeDiff = 0;
//                    }
                    $avg_inc_flag = 1;
                }else{
                    $avg_inc_flag = 0;
                    $timeDiff = 0;
                }
            }
            //echo $statusIndexCurrent;
//            echo "<pre>";
//            print_r($previousRecordUpdate);
//            die();
            
            if($revision != 1){
                $currentOrderDetails = $lastHistoryData[0]['order_detail_history'];
                $historyOrderDetails = $historyData[0]['order_details'];
                if(count($currentOrderDetails) != count($historyOrderDetails)){
                    $revision = 1;
                }else{
                    if(!empty($currentOrderDetails)){
                        foreach($currentOrderDetails as $k=>$data){
                            if(isset($historyOrderDetails[$k])){
                                unset($data['id']);
                                unset($data['order_id']);
                                unset($data['order_lot_details_id']);
                                unset($data['dependent_id']);
                                unset($historyOrderDetails[$k]['id']);
                                unset($historyOrderDetails[$k]['order_id']);
                                unset($historyOrderDetails[$k]['order_lot_details_id']);
                                unset($historyOrderDetails[$k]['dependent_id']);
                                $result = array_diff_assoc($historyOrderDetails[$k],$data);
                                if(!empty($result)){
                                    $revision = 1;
                                    $insertion = 1;
                                    break;
                                }
                            }else{
                                $revision = 1;
                                $insertion = 1;
                                break;
                            }
                        }
                    }
                }
            }
        
            if($revision != 1){
                $currentWaferDetails = $lastHistoryData[0]['wafer_detail_history'];
                //pr($currentWaferDetails);
                $historyWaferDetails = $historyData[0]['wafer_details'];
                //pr($historyWaferDetails);
                if(count($currentWaferDetails) != count($historyWaferDetails)){
                    $revision = 1;
                }else{
                    if(!empty($currentWaferDetails)){
                        foreach($currentWaferDetails as $k=>$data){
                            if(isset($historyWaferDetails[$k])){
                                unset($data['id']);
                                unset($data['order_lot_details_id']);
                                unset($data['order_id']);
                                unset($historyWaferDetails[$k]['id']);
                                unset($historyWaferDetails[$k]['order_lot_details_id']);
                                unset($historyWaferDetails[$k]['order_id']);
                                $result = array_diff_assoc($historyWaferDetails[$k],$data);
                                if(!empty($result)){
                                    $revision = 1;
                                    $insertion = 1;
                                    break;
                                }
                            }else{
                                $revision = 1;
                                $insertion = 1;
                                break;
                            }
                        }
                    }
                }
            }
            
        }
        
        if($manualuserid){
            $userId = $manualuserid;
        }else{
            $user = $this->request->session()->read('Auth.User');    
            $userId = $user['id'];
        }
        
        
        
        
        if(!empty($historyData)){
            foreach($historyData as $k => $allData){
                $defaultArray = array();
                foreach($allData  as $j => $data){
                    if($j != 'created' && $j != 'id'){
                        $defaultArray[$j] = $data;
                    }else{

                    }
                }
                
                $this->$defaultTable = TableRegistry::get($defaultTable);
                $this->$defaultTable->setConnection($connection);
                
                $defaultTableData = $this->$defaultTable->newEntity();
                $defaultTableData = $this->$defaultTable->patchEntity($defaultTableData, $defaultArray);
                if($allData['modified'] == ''){
                    $defaultTableData->modified = '';
                }
                $defaultTableData->modified = '';
                $defaultTableData->revision = $revision;
                $defaultTableData->status_index = $statusIndexCurrent;
                $defaultTableData->avg_inc_flag = $avg_inc_flag;
                $defaultTableData->time_for_avg = date('Y-m-d H:i:s');
                //$defaultTableData->time_diff = $timeDiff;
                $defaultTableData->$col1 = $id;
                $defaultTableData->modified_by = $userId;
                if($insertion == 0){
                    $defaultTableData->engineer_check = 1;
                }
                // if($version_id != null){
                //     $defaultTableData->rollback_comments = 'Rollback of version ' .$version_id ;
                // }

                $default_last_id = $this->$defaultTable->save($defaultTableData);
                if($default_last_id->id && !empty($lastRecordUpdate)){
                    $updateLastAvgSavRecord = $this->$defaultTable->get($lastRecordUpdate[0]['id']);
                    $updateLastAvgSavRecord->time_diff = $timeDiff;
                    $this->$defaultTable->save($updateLastAvgSavRecord);
                }
                
               if(!empty($previousRecordUpdate) && $default_last_id->id){
                   //pr($previousRecordUpdate);
                   foreach($previousRecordUpdate as $previousRecord){
                        $updateLastAvgSavRecord = $this->$defaultTable->get($previousRecord['id']);
                        $updateLastAvgSavRecord->time_diff = 0;
                        $updateLastAvgSavRecord->avg_inc_flag = 0;
                        $this->$defaultTable->save($updateLastAvgSavRecord);
                   }
               }
               
               if($lastRecordDateTime && $default_last_id->id){
                    $updateLastAvgSavRecord = $this->$defaultTable->get($default_last_id->id);
                    $updateLastAvgSavRecord->time_diff = $timeDiff;
                    $updateLastAvgSavRecord->time_for_avg = $lastRecordDateTime[0]['time_for_avg'];  // check here
                    $this->$defaultTable->save($updateLastAvgSavRecord);
               }
                if($key1 != Null && $table1 != NULL){
                    
                    if(isset($allData[$key1]) && !empty($allData[$key1]) && $default_last_id->id){
                        foreach($allData[$key1] as $k => $data){
                            
                            $this->$table1 = TableRegistry::get($table1);
                            $this->$table1->setConnection($connection);
                
                            $defaultTableData = $this->$table1->newEntity();                           
                            $defaultTableData = $this->$table1->patchEntity($defaultTableData, $data);
                            $defaultTableData->$col1 = $default_last_id->id;
                            
                            $table1_last_id = $this->$table1->save($defaultTableData);
                            
                            if($key2 != Null && $table2 != NULL){                    
                                if(isset($allData[$key2]) && !empty($allData[$key2]) && $table1_last_id->id){
                                    foreach($allData[$key2] as $k => $data1){
                                        if($data1[$col2] == $data['id']){
                                            
                                            $this->$table2 = TableRegistry::get($table2);
                                            $this->$table2->setConnection($connection);

                                            $defaultTableData = $this->$table2->newEntity();                           
                                            $defaultTableData = $this->$table2->patchEntity($defaultTableData, $data1);
                                            $defaultTableData->$col1 = $default_last_id->id;;
                                            if($col2 != Null){
                                                $defaultTableData->$col2 = $table1_last_id->id;
                                            }
                                            $table2_last_id = $this->$table2->save($defaultTableData);
                                            
                                            if($key3 != Null && $table3 != NULL){
                    
                                                if(isset($allData[$key3]) && !empty($allData[$key3]) && $table2_last_id->id){
                                                    $table3_last_id = (object)[];
                                                    foreach($allData[$key3] as $k => $data2){
                                                        if($data2[$col2] == $data['id']){
                                                            //pr($table3_last_id);
                                                            $this->$table3 = TableRegistry::get($table3);
                                                            $this->$table3->setConnection($connection);

                                                            $defaultTableData = $this->$table3->newEntity();                           
                                                            $defaultTableData = $this->$table3->patchEntity($defaultTableData, $data2);
                                                            $defaultTableData->$col1 = $default_last_id->id;
                                                            if($col2 != Null){
                                                                $defaultTableData->$col2 = $table1_last_id->id;
                                                            }
//                                                            if(isset($table3_last_id->dependent_id) && $data2['dependent_id'] != 0 && $table3_last_id->dependent_id != 0){
//                                                                $defaultTableData->dependent_id = $table3_last_id->dependent_id; 
//                                                            }
//                                                            else if($data2['dependent_id'] != 0){
//                                                                $defaultTableData->dependent_id = $table3_last_id->id; 
//                                                            }
                                                            
                                                            $table3_last_id = $this->$table3->save($defaultTableData);
                                                        }
                                                    }
                                                }
                                            }                                            
                                        }
                                    }
                                }
                            }                            
                        }
                    }
                }
//                if($key2 != Null && $table2 != NULL){
//                    
//                    if(isset($allData[$key2]) && !empty($allData[$key2]) && $table1_last_id->id){
//                        foreach($allData[$key2] as $k => $data){
//                            
//                            $this->$table2 = TableRegistry::get($table2);
//                            $this->$table2->setConnection($connection);
//                
//                            $defaultTableData = $this->$table2->newEntity();                           
//                            $defaultTableData = $this->$table2->patchEntity($defaultTableData, $data);
//                            $defaultTableData->$col1 = $default_last_id->id;;
//                            if($col2 != Null){
//                                $defaultTableData->$col2 = $table1_last_id->id;
//                            }
//                            $table2_last_id = $this->$table2->save($defaultTableData);
//                            
//                        }
//                    }
//                }
//                if($key3 != Null && $table3 != NULL){
//                    
//                    if(isset($allData[$key3]) && !empty($allData[$key3]) && $table2_last_id->id){
//                        foreach($allData[$key3] as $k => $data){
//                            
//                            $this->$table3 = TableRegistry::get($table3);
//                            $this->$table3->setConnection($connection);
//                
//                            $defaultTableData = $this->$table3->newEntity();                           
//                            $defaultTableData = $this->$table3->patchEntity($defaultTableData, $data);
//                            $defaultTableData->$col1 = $default_last_id->id;
//                            if($col2 != Null){
//                                $defaultTableData->$col2 = $table1_last_id->id;
//                            }
//                            $table3_last_id = $this->$table3->save($defaultTableData);
//                            
//                        }
//                    }
//                }
//                
                if($key4 != Null && $table4 != NULL){
                    
                    if(isset($allData[$key4]) && !empty($allData[$key4]) && $default_last_id->id){
                        foreach($allData[$key4] as $k => $data){
                            
                            $this->$table4 = TableRegistry::get($table4);
                            $this->$table4->setConnection($connection);
                
                            $defaultTableData = $this->$table4->newEntity();                           
                            $defaultTableData = $this->$table4->patchEntity($defaultTableData, $data);
                            $defaultTableData->$col1 = $default_last_id->id;
                            
                            $table1_last_id = $this->$table4->save($defaultTableData);
                            
                        }
                    }
                }
                
                if($key5 != Null && $table5 != NULL){
                    
                    if(isset($allData[$key5]) && !empty($allData[$key5]) && $default_last_id->id){
                        foreach($allData[$key5] as $k => $data){
                            
                            $this->$table5 = TableRegistry::get($table5);
                            $this->$table5->setConnection($connection);
                
                            $defaultTableData = $this->$table5->newEntity();                           
                            $defaultTableData = $this->$table5->patchEntity($defaultTableData, $data);
                            $defaultTableData->$col1 = $default_last_id->id;
                            
                            $table1_last_id = $this->$table5->save($defaultTableData);
                            
                        }
                    }
                }
                if($key6 != Null && $table6 != NULL){
                    
                    if(isset($allData[$key6]) && !empty($allData[$key6]) && $default_last_id->id){
                        foreach($allData[$key6] as $k => $data){
                            
                            $this->$table6 = TableRegistry::get($table6);
                            $this->$table6->setConnection($connection);
                
                            $defaultTableData = $this->$table6->newEntity();                           
                            $defaultTableData = $this->$table6->patchEntity($defaultTableData, $data);
                            $defaultTableData->$col6 = $default_last_id->id;
                            
                            $table1_last_id = $this->$table6->save($defaultTableData);
                            
                        }
                    }
                }
                
            }
        }
    }
    
    public function waferTypeHistory($id){
        return true;
        
        $this->WaferTypes = TableRegistry::get('WaferTypes');
        
        $waferType = $this->WaferTypes->find()->where(['id'=>$id])->hydrate(false)->toArray();;
       
        $waferTypes = array();
        if(!empty($waferType)){
            foreach($waferType[0] as $k => $waferTy){
                if($k != 'created' && $k != 'modified' && $k != 'id'){
                    $waferTypes[$k] = $waferTy;
                }else{

                }
            }
        }
        
        $connection = ConnectionManager::get('default_history');
        
        $this->WaferTypeHistory = TableRegistry::get('WaferTypeHistory');
        
        $this->WaferTypeHistory->setConnection($connection);
        $waferTypeHistory = $this->WaferTypeHistory->newEntity();
       
        $waferTypeHistory = $this->WaferTypeHistory->patchEntity($waferTypeHistory, $waferTypes);
        
        $waferTypeHistory->wafer_type_id = $id;
        
        //$this->WaferTypeHistory->save($waferTypeHistory);
        return true;
    }
    
    public function toolHistory($id){
        
        $this->Tools = TableRegistry::get('Tools');
        
        $tool = $this->Tools->find()->where(['id'=>$id])->hydrate(false)->toArray();;
       
        $tools = array();
        if(!empty($tool)){
            foreach($tool[0] as $k => $tooll){
                if($k != 'created' && $k != 'modified' && $k != 'id'){
                    $tools[$k] = $tooll;
                }else{

                }
            }
        }
        $connection = ConnectionManager::get('default_history');
        //$this->loadModel('ToolHistory');
        $this->ToolHistory = TableRegistry::get('ToolHistory');
        $this->ToolHistory->setConnection($connection);
        $toolHistory = $this->ToolHistory->newEntity();
        $toolHistory = $this->ToolHistory->patchEntity($toolHistory, $tools);
        $toolHistory->tool_id = $id;
        $tool_id = $this->ToolHistory->save($toolHistory);
        
        return $tool_id->id;
    }
    
    public function businessUnitHistory($id){
        return true;
        $this->BusinessUnits = TableRegistry::get('BusinessUnits');
        
        $datas = $this->BusinessUnits->find()->where(['id'=>$id])->hydrate(false)->toArray();;
       
        $data_array = array();
        if(!empty($datas)){
            foreach($datas[0] as $k => $data){
                if($k != 'created' && $k != 'modified' && $k != 'id'){
                    $data_array[$k] = $data;
                }else{

                }
            }
        }
        $connection = ConnectionManager::get('default_history');
        //$this->loadModel('ToolHistory');
        $this->BusinessUnitHistory = TableRegistry::get('BusinessUnitHistory');
        $this->BusinessUnitHistory->setConnection($connection);
        $dataHistory = $this->BusinessUnitHistory->newEntity();
        $dataHistory = $this->BusinessUnitHistory->patchEntity($dataHistory, $data_array);
        $dataHistory->business_unit_id = $id;
        //$data_id = $this->BusinessUnitHistory->save($dataHistory);
        
        return $data_id->id;
    }
    
    public function toolEquivalentIdHistory($id,$toolHistoryid){
        
        $this->ToolEquivalentIds = TableRegistry::get('ToolEquivalentIds');
        
        $datas = $this->ToolEquivalentIds->find()->where(['id'=>$id])->hydrate(false)->toArray();;
       
        $data_array = array();
        if(!empty($datas)){
            foreach($datas[0] as $k => $data){
                if($k != 'created' && $k != 'modified' && $k != 'id'){
                    $data_array[$k] = $data;
                }else{

                }
            }
        }
        $connection = ConnectionManager::get('default_history');
        //$this->loadModel('ToolHistory');
        $this->ToolEquivalentIdHistory = TableRegistry::get('ToolEquivalentIdHistory');
        $this->ToolEquivalentIdHistory->setConnection($connection);
        $dataHistory = $this->ToolEquivalentIdHistory->newEntity();
        $dataHistory = $this->ToolEquivalentIdHistory->patchEntity($dataHistory, $data_array);
        $dataHistory->tools_id = $toolHistoryid;
        $data_id = $this->ToolEquivalentIdHistory->save($dataHistory);
        
        return $data_id->id;
    }

    function check_previous_history($main_model,$main_model_pk_col,$main_model_pk_val,$history_model,$history_key_col,$history_key_val,$modelArray = [],$key1 = null,$key2 = null,$key3 = null,$table1 = null,$table2 = null,$table3 = null){       
        $data_exist_in_history = $this->fetchHistoryData($history_model,$history_key_val,$history_key_col,[]);   
      //  print_r($data_exist_in_history); exit;         
        if(!$data_exist_in_history){           
            $historyData = $this->fetchHistoryData($main_model,$main_model_pk_val,$main_model_pk_col,$modelArray);
            if($historyData){                                
                $this->saveHistoryDataImportProcess($history_key_val,$historyData,$history_model,$history_key_col,$key1 = null,$key2 = null,$key3 = null,$table1 = null,$table2 = null,$table3 = null);
            }
        }
    } 

    public function check_previous_order_history($main_model,$main_model_pk_col,$main_model_pk_val,$history_model,$history_key_col,$history_key_val,$modelArray = [],$key1 = null,$key2 = null,$key3 = null,$table1 = null,$table2 = null,$table3 = null,$col2 = null,$key4 = null,$table4 = null,$key5 = null,$table5 = null,$manualuserid = null){       
        $data_exist_in_history = $this->fetchHistoryData($history_model,$history_key_val,$history_key_col,[]);   
        //print_r($data_exist_in_history); exit;         
        if(!$data_exist_in_history){           
            $historyData = $this->fetchHistoryData($main_model,$main_model_pk_val,$main_model_pk_col,$modelArray);
            if($historyData){                                
                $this->saveHistoryDataImportProcessOrders($history_key_val,$historyData,$history_model,$history_key_col,$key1 = null,$key2 = null,$key3 = null,$table1 = null,$table2 = null,$table3 = null,$col2 = null,$key4 = null,$table4 = null,$key5 = null,$table5 = null,$manualuserid = null);
            }
        }
    }
     

    public function saveHistoryDataImportProcess($id,$historyData,$defaultTable,$col1,$key1 = null,$key2 = null,$key3 = null,$table1 = null,$table2 = null,$table3 = null){
        $user = $this->request->session()->read('Auth.User');    
        $userId = $user['id'];
        
        $connection = ConnectionManager::get('default_history');
        
        if(!empty($historyData)){
            foreach($historyData as $k => $defaultArray){                 
                if(isset($defaultArray['id'])){
                    unset($defaultArray['id']);
                }
                
                // $defaultArray = array();
                // foreach($allData  as $j => $data){
                //     if($j != 'id'){
                //         $defaultArray[$j] = $data;
                //     }
                // }
                
                $this->$defaultTable = TableRegistry::get($defaultTable);
                $this->$defaultTable->setConnection($connection);                
                $defaultTableData = $this->$defaultTable->newEntity();
                $defaultTableData = $this->$defaultTable->patchEntity($defaultTableData, $defaultArray);                
                $defaultTableData->$col1 = $id;                
                $default_last_id = $this->$defaultTable->save($defaultTableData);
                 
                if($key1 != Null && $table1 != NULL){
                    
                    if(isset($allData[$key1]) && !empty($allData[$key1]) && $default_last_id->id){
                        foreach($allData[$key1] as $k => $data){
                            $this->$table1 = TableRegistry::get($table1);
                            $this->$table1->setConnection($connection);
                            $defaultTableData = $this->$table1->newEntity();                           
                            $defaultTableData = $this->$table1->patchEntity($defaultTableData, $data);
                            $defaultTableData->$col1 = $default_last_id->id;
                            $table1_last_id = $this->$table1->save($defaultTableData);
                            
                        }
                    }
                }
                if($key2 != Null && $table2 != NULL){
                    
                    if(isset($allData[$key2]) && !empty($allData[$key2]) && $table1_last_id->id){
                        foreach($allData[$key2] as $k => $data){
                            
                            $this->$table2 = TableRegistry::get($table2);
                            $this->$table2->setConnection($connection);
                
                            $defaultTableData = $this->$table2->newEntity();                           
                            $defaultTableData = $this->$table2->patchEntity($defaultTableData, $data);
                            $defaultTableData->$col1 = $default_last_id->id;;
                            if($col2 != Null){
                                $defaultTableData->$col2 = $table1_last_id->id;
                            }
                            $table2_last_id = $this->$table2->save($defaultTableData);
                            
                        }
                    }
                }
                if($key3 != Null && $table3 != NULL){
                    

                  //  if(isset($allData[$key3]) && !empty($allData[$key3]) && $table2_last_id->id){

                    if(isset($allData[$key3]) && !empty($allData[$key3])){
                        foreach($allData[$key3] as $k => $data){
                            
                            $this->$table3 = TableRegistry::get($table3);
                            $this->$table3->setConnection($connection);
                
                            $defaultTableData = $this->$table3->newEntity();                           
                            $defaultTableData = $this->$table3->patchEntity($defaultTableData, $data);
                            $defaultTableData->$col1 = $default_last_id->id;
                            if($col2 != Null){
                                $defaultTableData->$col2 = $table1_last_id->id;
                            }
                            $table3_last_id = $this->$table3->save($defaultTableData);
                            
                        }
                    }
                }
            }
        }
    }
    public function saveHistoryDataImportProcessOrders($id,$historyData,$defaultTable,$col1,$key1 = null,$key2 = null,$key3 = null,$table1 = null,$table2 = null,$table3 = null,$col2 = null,$key4 = null,$table4 = null,$key5 = null,$table5 = null,$manualuserid = null) {
        $this->Orders = TableRegistry::get('Orders');
        $modelArray = array('OrderLotDetails','WaferDetails','OrderDetails','RequiredDocuments');
        $currentData = $this->Orders->find()->contain($modelArray)->where(['id'=>$id])->hydrate(false)->toArray();
        
        $historyTable = $defaultTable;
        $connection = ConnectionManager::get('default_history');
        $this->$historyTable = TableRegistry::get($defaultTable);
        $this->$historyTable->setConnection($connection);
        $checkingEngineerIncCharge = $this->$historyTable->find()->where(['order_id'=>$id,'engineer_in_charge IS NOT NULL'])->hydrate(false)->toArray();
        $modelArray = array('OrderLotDetailHistory','WaferDetailHistory','OrderDetailHistory');
        $lastHistoryData = $this->$historyTable->find()->contain($modelArray)->where(['order_id'=>$id])->order(['id'=>'DESC'])->limit(1)->hydrate(false)->toArray();
        //pr($lastHistoryData);
        //pr($historyData);
        $lastAvgSavData = array();
        $lastRecordUpdate = array();
        $previousRecordUpdate = array();
        $lastRecordDateTime = array();
        $statusIndex = Configure::read('status_index');
        //$lastHistoryData[0]['created'].'<br>';
        $statusIndexCurrent = array_search($historyData[0]['status'], $statusIndex);
        
        //strtotime($lastHistoryData[0]['created']->i18nFormat()).'<br>';
        //strtotime(date('y-m-d h:i')).'<br>';
        $avg_inc_flag = 1;
        $timeDiff = 0;
        
        //echo $lastHistoryData[0]['status'];
        //die();
        $insertion = 1;
        if(empty($checkingEngineerIncCharge) && !empty($lastHistoryData)){
            $historyDataCopy = $historyData;
            $lastHistoryDataCopy = $lastHistoryData;
            unset($lastHistoryDataCopy[0]['order_detail_history']);
            unset($lastHistoryDataCopy[0]['wafer_detail_history']);
            unset($lastHistoryDataCopy[0]['order_lot_detail_history']);
            unset($lastHistoryDataCopy[0]['id']);
            unset($lastHistoryDataCopy[0]['order_id']);
            unset($lastHistoryDataCopy[0]['created']);
            unset($lastHistoryDataCopy[0]['revision']);
            unset($lastHistoryDataCopy[0]['modified']);
            unset($lastHistoryDataCopy[0]['modified_by']);
            unset($lastHistoryDataCopy[0]['engineer_check']);
            unset($historyDataCopy[0]['order_details']);
            unset($historyDataCopy[0]['wafer_details']);
            unset($historyDataCopy[0]['order_lot_details']);
            unset($historyDataCopy[0]['required_documents']);
            unset($historyDataCopy[0]['id']);
            unset($historyDataCopy[0]['created']);
            unset($historyDataCopy[0]['modified']);
            unset($historyDataCopy[0]['modified_by']);
            $result = array_diff_assoc($historyDataCopy[0],$lastHistoryDataCopy[0]);
            if(!empty($result) && count($result) > 1){
                $insertion = 1;
            }else{
                if(array_key_exists("engineer_in_charge",$result)){
                    $insertion = 0;
                }else{
                    $insertion = 1;
                }
            }
        }
        
        $revision = 0;
        if(!empty($lastHistoryData)){
            if($lastHistoryData[0]['wafer_type'] != $historyData[0]['wafer_type']){
                $revision = 1;
            }else{
                $revision = 0;
            }
            
            $lastAvgSavData = $this->$historyTable->find()->where(['order_id'=>$id,'avg_inc_flag' => 1])->order(['id'=>'DESC'])->limit(1)->hydrate(false)->toArray();
            if(!empty($lastAvgSavData)){
                //pr($lastAvgSavData);
                $statusIndexlast = array_search($lastHistoryData[0]['status'], $statusIndex);

                if($statusIndexlast < $statusIndexCurrent){
                    $lastRecordUpdate = $lastAvgSavData;
                    //echo $lastAvgSavData[0]['time_for_avg'].'<br>';
                    //echo date('y-m-d h:i').'<br>';
                    //echo strtotime($lastAvgSavData[0]['time_for_avg']).'<br>';
                    //echo strtotime(date('y-m-d h:i')).'<br>';
                    $timeDiff =  (strtotime(date('y-m-d H:i')) - strtotime($lastAvgSavData[0]['time_for_avg']->i18nFormat()))/ 60;
                    $avg_inc_flag = 1;
                    //die();
                }else if($statusIndexlast > $statusIndexCurrent){
                    $previousRecordUpdate = $this->$historyTable->find()->where(['order_id'=>$id,'avg_inc_flag' => 1,'status_index >=' => $statusIndexCurrent])->order(['id'=>'DESC'])->hydrate(false)->toArray();
                    $lastRecordDateTime = $this->$historyTable->find()->where(['order_id'=>$id,'avg_inc_flag' => 1,'status_index >=' => $statusIndexCurrent])->order(['id'=>'ASC'])->limit(1)->hydrate(false)->toArray();
//                    if($lastRecordDateTime){
//                        $lastRecordDateTime = $lastRecordDateTime;
//                        //$timeDiff =  (strtotime(date('y-m-d h:i')) - strtotime($lastRecordUpdate[0]['time_for_avg']->i18nFormat()))/ 60;
//                        $timeDiff =  0;
//                    }else{
//                        $lastRecordDateTime = $this->$historyTable->find()->where(['order_id'=>$id,'avg_inc_flag' => 1])->order(['id'=>'ASC'])->limit(1)->hydrate(false)->toArray();
//                        $timeDiff = 0;
//                    }
                    $avg_inc_flag = 1;
                }else{
                    $avg_inc_flag = 0;
                    $timeDiff = 0;
                }
            }
            //pr($lastRecordUpdate);
            //die();
            
            if($revision != 1){
                $currentOrderDetails = $lastHistoryData[0]['order_detail_history'];
                $historyOrderDetails = $historyData[0]['order_details'];
                if(count($currentOrderDetails) != count($historyOrderDetails)){
                    $revision = 1;
                }else{
                    if(!empty($currentOrderDetails)){
                        foreach($currentOrderDetails as $k=>$data){
                            if(isset($historyOrderDetails[$k])){
                                unset($data['id']);
                                unset($data['order_id']);
                                unset($data['order_lot_details_id']);
                                unset($data['dependent_id']);
                                unset($historyOrderDetails[$k]['id']);
                                unset($historyOrderDetails[$k]['order_id']);
                                unset($historyOrderDetails[$k]['order_lot_details_id']);
                                unset($historyOrderDetails[$k]['dependent_id']);
                                $result = array_diff_assoc($historyOrderDetails[$k],$data);
                                if(!empty($result)){
                                    $revision = 1;
                                    $insertion = 1;
                                    break;
                                }
                            }else{
                                $revision = 1;
                                $insertion = 1;
                                break;
                            }
                        }
                    }
                }
            }
        
            if($revision != 1){
                $currentWaferDetails = $lastHistoryData[0]['wafer_detail_history'];
                //pr($currentWaferDetails);
                $historyWaferDetails = $historyData[0]['wafer_details'];
                //pr($historyWaferDetails);
                if(count($currentWaferDetails) != count($historyWaferDetails)){
                    $revision = 1;
                }else{
                    if(!empty($currentWaferDetails)){
                        foreach($currentWaferDetails as $k=>$data){
                            if(isset($historyWaferDetails[$k])){
                                unset($data['id']);
                                unset($data['order_lot_details_id']);
                                unset($data['order_id']);
                                unset($historyWaferDetails[$k]['id']);
                                unset($historyWaferDetails[$k]['order_lot_details_id']);
                                unset($historyWaferDetails[$k]['order_id']);
                                $result = array_diff_assoc($historyWaferDetails[$k],$data);
                                if(!empty($result)){
                                    $revision = 1;
                                    $insertion = 1;
                                    break;
                                }
                            }else{
                                $revision = 1;
                                $insertion = 1;
                                break;
                            }
                        }
                    }
                }
            }
            
        }
        
        if($manualuserid){
            $userId = $manualuserid;
        }else{
            $user = $this->request->session()->read('Auth.User');    
            $userId = $user['id'];
        }
        
        
        
        
        if(!empty($historyData)){
            foreach($historyData as $k => $allData){
                $defaultArray = array();
                foreach($allData  as $j => $data){
                    if($j != 'created' && $j != 'id'){
                        $defaultArray[$j] = $data;
                    }else{

                    }
                }
                
                $this->$defaultTable = TableRegistry::get($defaultTable);
                $this->$defaultTable->setConnection($connection);
                
                $defaultTableData = $this->$defaultTable->newEntity();
                $defaultTableData = $this->$defaultTable->patchEntity($defaultTableData, $defaultArray);
                if($allData['modified'] == ''){
                    $defaultTableData->modified = '';
                }
                $defaultTableData->modified = '';
                $defaultTableData->revision = $revision;
                $defaultTableData->status_index = $statusIndexCurrent;
                $defaultTableData->avg_inc_flag = $avg_inc_flag;
                $defaultTableData->time_for_avg = date('Y-m-d H:i:s');
                //$defaultTableData->time_diff = $timeDiff;
                $defaultTableData->$col1 = $id;
                $defaultTableData->modified_by = $userId;
                if($insertion == 0){
                    $defaultTableData->engineer_check = 1;
                }
                //pr($defaultTableData);
                //die();
                $default_last_id = $this->$defaultTable->save($defaultTableData);
                if($default_last_id->id && !empty($lastRecordUpdate)){
                    $updateLastAvgSavRecord = $this->$defaultTable->get($lastRecordUpdate[0]['id']);
                    $updateLastAvgSavRecord->time_diff = $timeDiff;
                    $this->$defaultTable->save($updateLastAvgSavRecord);
                }
                
               if(!empty($previousRecordUpdate) && $default_last_id->id){
                   
                   foreach($previousRecordUpdate as $previousRecord){
                        $updateLastAvgSavRecord = $this->$defaultTable->get($previousRecord['id']);
                        $updateLastAvgSavRecord->time_diff = 0;
                        $updateLastAvgSavRecord->avg_inc_flag = 0;
                        $this->$defaultTable->save($updateLastAvgSavRecord);
                   }
               }
               
               if($lastRecordDateTime && $default_last_id->id){
                    $updateLastAvgSavRecord = $this->$defaultTable->get($default_last_id->id);
                    $updateLastAvgSavRecord->time_diff = $timeDiff;
                    $updateLastAvgSavRecord->time_for_avg = $lastRecordDateTime[0]['time_for_avg'];  // check here
                    $this->$defaultTable->save($updateLastAvgSavRecord);
               }
                if($key1 != Null && $table1 != NULL){
                    
                    if(isset($allData[$key1]) && !empty($allData[$key1]) && $default_last_id->id){
                        foreach($allData[$key1] as $k => $data){
                            
                            $this->$table1 = TableRegistry::get($table1);
                            $this->$table1->setConnection($connection);
                
                            $defaultTableData = $this->$table1->newEntity();                           
                            $defaultTableData = $this->$table1->patchEntity($defaultTableData, $data);
                            $defaultTableData->$col1 = $default_last_id->id;
                            
                            $table1_last_id = $this->$table1->save($defaultTableData);
                            
                            if($key2 != Null && $table2 != NULL){                    
                                if(isset($allData[$key2]) && !empty($allData[$key2]) && $table1_last_id->id){
                                    foreach($allData[$key2] as $k => $data1){
                                        if($data1[$col2] == $data['id']){
                                            
                                            $this->$table2 = TableRegistry::get($table2);
                                            $this->$table2->setConnection($connection);

                                            $defaultTableData = $this->$table2->newEntity();                           
                                            $defaultTableData = $this->$table2->patchEntity($defaultTableData, $data1);
                                            $defaultTableData->$col1 = $default_last_id->id;;
                                            if($col2 != Null){
                                                $defaultTableData->$col2 = $table1_last_id->id;
                                            }
                                            $table2_last_id = $this->$table2->save($defaultTableData);
                                            
                                            if($key3 != Null && $table3 != NULL){
                    
                                                if(isset($allData[$key3]) && !empty($allData[$key3]) && $table2_last_id->id){
                                                    $table3_last_id = (object)[];
                                                    foreach($allData[$key3] as $k => $data2){
                                                        if($data2[$col2] == $data['id']){
                                                            //pr($table3_last_id);
                                                            $this->$table3 = TableRegistry::get($table3);
                                                            $this->$table3->setConnection($connection);

                                                            $defaultTableData = $this->$table3->newEntity();                           
                                                            $defaultTableData = $this->$table3->patchEntity($defaultTableData, $data2);
                                                            $defaultTableData->$col1 = $default_last_id->id;
                                                            if($col2 != Null){
                                                                $defaultTableData->$col2 = $table1_last_id->id;
                                                            }
//                                                            if(isset($table3_last_id->dependent_id) && $data2['dependent_id'] != 0 && $table3_last_id->dependent_id != 0){
//                                                                $defaultTableData->dependent_id = $table3_last_id->dependent_id; 
//                                                            }
//                                                            else if($data2['dependent_id'] != 0){
//                                                                $defaultTableData->dependent_id = $table3_last_id->id; 
//                                                            }
                                                            
                                                            $table3_last_id = $this->$table3->save($defaultTableData);
                                                        }
                                                    }
                                                }
                                            }                                            
                                        }
                                    }
                                }
                            }                            
                        }
                    }
                }
//                if($key2 != Null && $table2 != NULL){
//                    
//                    if(isset($allData[$key2]) && !empty($allData[$key2]) && $table1_last_id->id){
//                        foreach($allData[$key2] as $k => $data){
//                            
//                            $this->$table2 = TableRegistry::get($table2);
//                            $this->$table2->setConnection($connection);
//                
//                            $defaultTableData = $this->$table2->newEntity();                           
//                            $defaultTableData = $this->$table2->patchEntity($defaultTableData, $data);
//                            $defaultTableData->$col1 = $default_last_id->id;;
//                            if($col2 != Null){
//                                $defaultTableData->$col2 = $table1_last_id->id;
//                            }
//                            $table2_last_id = $this->$table2->save($defaultTableData);
//                            
//                        }
//                    }
//                }
//                if($key3 != Null && $table3 != NULL){
//                    
//                    if(isset($allData[$key3]) && !empty($allData[$key3]) && $table2_last_id->id){
//                        foreach($allData[$key3] as $k => $data){
//                            
//                            $this->$table3 = TableRegistry::get($table3);
//                            $this->$table3->setConnection($connection);
//                
//                            $defaultTableData = $this->$table3->newEntity();                           
//                            $defaultTableData = $this->$table3->patchEntity($defaultTableData, $data);
//                            $defaultTableData->$col1 = $default_last_id->id;
//                            if($col2 != Null){
//                                $defaultTableData->$col2 = $table1_last_id->id;
//                            }
//                            $table3_last_id = $this->$table3->save($defaultTableData);
//                            
//                        }
//                    }
//                }
//                
                if($key4 != Null && $table4 != NULL){
                    
                    if(isset($allData[$key4]) && !empty($allData[$key4]) && $default_last_id->id){
                        foreach($allData[$key4] as $k => $data){
                            
                            $this->$table4 = TableRegistry::get($table4);
                            $this->$table4->setConnection($connection);
                
                            $defaultTableData = $this->$table4->newEntity();                           
                            $defaultTableData = $this->$table4->patchEntity($defaultTableData, $data);
                            $defaultTableData->$col1 = $default_last_id->id;
                            
                            $table1_last_id = $this->$table4->save($defaultTableData);
                            
                        }
                    }
                }
                
                if($key5 != Null && $table5 != NULL){
                    
                    if(isset($allData[$key5]) && !empty($allData[$key5]) && $default_last_id->id){
                        foreach($allData[$key5] as $k => $data){
                            
                            $this->$table5 = TableRegistry::get($table5);
                            $this->$table5->setConnection($connection);
                
                            $defaultTableData = $this->$table5->newEntity();                           
                            $defaultTableData = $this->$table5->patchEntity($defaultTableData, $data);
                            $defaultTableData->$col1 = $default_last_id->id;
                            
                            $table1_last_id = $this->$table5->save($defaultTableData);
                            
                        }
                    }
                }
                
            }
        }
    }


    

    

     
}
?>
