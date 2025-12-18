<?php
namespace App\Traits;

use Cake\Log\Log;
use Cake\Mailer\Email;
use Cake\Utility\Text;
use Cake\Routing\Router;
use Cake\ORM\TableRegistry;
use Cake\Filesystem\Folder;
use Cake\Core\Exception\Exception; 
use Cake\Core\Configure;
use Cake\Datasource\ConnectionManager;


trait CommonTrait { 

    function logged_in_user_site_id(){
       $current_user = $this->Auth->user();         
        $site_id = 0;
        if(!empty($current_user) && isset($current_user['business_unit']) && $current_user['business_unit']>0){
            $this->loadModel('BusinessUnits');
            $bu = $this->BusinessUnits->find()->select(['site_id'])->where(['id'=>$current_user['business_unit']])->first();
            if($bu){
                $site_id = $bu->site_id;
            }
        } 
        return $site_id; 
    //  return 0; // added to hide the functionality for live
    }

    function searchArray($array, $search_list) { 
  
        // Create the result array 
        $result = array(); 
    
        // Iterate over each array element 
        foreach ($array as $key => $value) { 
    
            // Iterate over each search condition 
            foreach ($search_list as $k => $v) { 
        
                // If the array element does not meet 
                // the search condition then continue 
                // to the next element 
                if (!isset($value[$k]) || strtolower(trim($value[$k])) != strtolower(trim($v))) 
                { 
                    // Skip two loops 
                    continue 2; 
                } 
            } 
            // Append array element's key to the 
            //result array 
            $result[] = $value; 
        } 
    
        // Return result  
        return $result; 
    }

    function str_len($fieldName,$str,$count){
        $strCount = strlen((string)$str);
        $err = ($strCount>$count)?$fieldName.' max length should be '.$count.', ':'';
        return $err;
    }
    
    function authCheckManual($read_key,$action = null,$checked = null){
        $user_access = Configure::read($read_key);
        $userdetails = $this->request->session()->read('Auth.User');
        
            //comment for live
        $user_data = $this->request->session()->read('user_permission');
        $user_main_role_id = $this->request->session()->read('user_main_role_id');
         
        sleep(2); // comment for speed imporvement
        $modulePermission = '';        
        if(!empty($user_data)){
            if(isset($user_data[$read_key])){
                $modulePermission  =  $user_data[$read_key];
                if((int)$modulePermission == 1){                     
                    $users = $this->Auth->User();
                    $users['user_role_id'] = 5;   // as super admin for module
                    $this->Auth->setUser($users);            
                //    sleep(2);
                    return true;
                }else{
                    $users = $this->Auth->User();
                    $users['user_role_id'] = $user_main_role_id;   // as super admin for module
                    $this->Auth->setUser($users);            
                //    sleep(2);
                }
            }else{
                $users = $this->Auth->User();
                $users['user_role_id'] = $user_main_role_id;   // as super admin for module
                $this->Auth->setUser($users);
            }            
        }   // comment for live end here
        //$userdetails = $this->request->session()->read('Auth.User');
        //echo $userdetails['user_role_id'];
        if($action == null){
            //$action = 'dashboard';  // uncomment for live
            $action = 'home';
        }
        if ($user_access && !in_array($userdetails['user_role_id'], $user_access) && $checked != 1) {
	    //$this->redirect(['controller'=>'dashboard','action' => 'index']);  // uncomment for live
            $this->redirect(['controller'=> $action,'action' => 'index']);
	}
    }



    function delete_older_than($dir, $max_age) {
            $list = array();
            
            $limit = time() - $max_age;
            
            $dir = realpath($dir);
            
            if (!is_dir($dir)) {
                return;
            }
            
            $dh = opendir($dir);
            if ($dh === false) {
                return;
            }
            
            while (($file = readdir($dh)) !== false) {
                $file = $dir . '/' . $file;
                if (!is_file($file)) {
                continue;
                }
                
                if (filemtime($file) < $limit) {
                $list[] = $file;
                unlink($file);
                }
                
            }
            closedir($dh);
            return $list;

            }
         
        /** wafer_provided_by site list */
        function selectSite($id = null) {
        $this->loadModel('Sites');
        $where = array();
        if($id){
            $where['id'] = $id;
        }
        $site = $this->Sites->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                        return $row['site_name'];
                    }])->where([$where])->order(['Sites.site_name' => 'asc'])->hydrate(false)->toArray();
        //$site = $this->Sites->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['status !=' => 2])->hydrate(false)->toArray();
        $site[0] = "Customer";
        ksort($site);
        //print_r($site); exit;
         return $site;
    }

    public function getWaferCost($id) {
        $this->loadModel('WaferTypes');
        $waferDetails = $this->WaferTypes->find()->where(['id' => $id])->first();
        if (isset($waferDetails->cost)) {
            return $waferDetails->cost;
        } else {
            return 0;
        }
    }

        public function getRecipeHtmlList($recipeArray) {

        
        $optionList = '';
        $users = $this->Auth->user();
        $enableHexId = 'No';
        if(in_array($users['user_role_id'], Configure::read('recipe_name_with_hex_id_access'))) {
            $enableHexId = "Yes";
        } 
        //echo $enableHexId;
        $enableSiteId = 'No';
        if(in_array($users['user_role_id'], Configure::read('recipe_name_with_site_id_access'))) {
            $enableSiteId = "Yes";
        } 
        //echo $enableSiteId;
        if (!empty($recipeArray)) {
            $this->loadModel('RecipeParameterValues');
            $this->loadModel('Recipes');
            $userdata = $this->Auth->user();
            if (($userdata['user_role_id']) == 3 && ($userdata['user_role_id'])) {
                //$result = $this->Recipes->find()->contain(['RecipeParameterValues.ProcessParameterValues', 'Tools'])->where(["Recipes.id IN" => $recipeArray,"Recipes.is_completed"=> 0,"Recipes.business_unit_id" => $userdata["business_unit"]])->order(['recipe_name asc'])->hydrate(false)->toArray();
                $result = $this->Recipes->find()->contain(['RecipeParameterValues.ProcessParameterValues', 'Tools','Sites'])->where(["Recipes.id IN" => $recipeArray, "Recipes.is_completed" => 0])->order(['recipe_name asc'])->hydrate(false)->toArray();
            } else {
                //$result = $this->Recipes->find()->contain(['RecipeParameterValues.ProcessParameterValues', 'Tools'])->where(["Recipes.id IN" => $recipeArray,"Recipes.business_unit_id" => $userdata["business_unit"]])->order(['recipe_name asc'])->hydrate(false)->toArray();
                $result = $this->Recipes->find()->contain(['RecipeParameterValues.ProcessParameterValues', 'Tools','Sites'])->where(["Recipes.id IN" => $recipeArray])->order(['recipe_name asc'])->hydrate(false)->toArray();
            }

            if (empty($result)) {
                if (($userdata['user_role_id']) == 3 && ($userdata['user_role_id'])) {
                    $result = $this->Recipes->find()->contain(['RecipeParameterValues.ProcessParameterValues', 'Tools','Sites'])->where(["Recipes.id IN" => $recipeArray, "Recipes.is_completed" => 0])->order(['recipe_name asc'])->hydrate(false)->toArray();
                } else {
                    $result = $this->Recipes->find()->contain(['RecipeParameterValues.ProcessParameterValues', 'Tools','Sites'])->where(["Recipes.id IN" => $recipeArray])->order(['recipe_name asc'])->hydrate(false)->toArray();
                }

                if (!empty($result)) {
                    $optionList .= "<p><b>Listed recipes are may include extra shipping charges and to avoid shipping charges please go through available similar recipes</b></p>";
                    if ($userdata['business_unit'] == 1) {
                        $optionList .= '<div class="addRecipeDiv_btn text-right"><button type="button" id="similar_recipe_show" class="btn btn-info btn-md">Similar Recipes</button></div>';
                    }
                }
            }
            // pr($result);exit;
            if (!empty($result)) {
                $optionList .= '<div class="new-radio-button">';
                foreach ($result as $value) {
                    //pr($value);
                    // echo $value['business_unit_id'];
                    if ($value['recipe_type'] == 0) {
                        $recipeType = "FeolRecipe";
                    } elseif ($value['recipe_type'] == 1) {
                        $recipeType = "BeolRecipe";
                    } elseif ($value['recipe_type'] == 2) {
                        $recipeType = "BothRecipe";
                    }
                    $totalCost = ($value['virtual_recipe'] == 1) ? $value['virtual_cost'] : $this->getRecipeCostWithDependent($value['id']);
                    $dependentRecipeNames = $this->getRecipeDependentRecipeNames($value['id']);
                    $dependentBeforeString = '';
                    $dependentAfterString = '';
                    if (isset($dependentRecipeNames[0]) && !empty($dependentRecipeNames[0])) {
                        $dependentBeforeString = '<ul>';
                        foreach ($dependentRecipeNames[0] as $dependentBefore) {
                            $dependentBeforeString .= '<li>' . $dependentBefore . '</li>';
                        }
                        $dependentBeforeString .= '</ul>';
                        $dependentBeforeString = '<a data-html="true" type="button" class="dependentRecipeClass" data-toggle="popover" data-placement="auto top" data-content="' . $dependentBeforeString . '">
    Dependent Before
    </a>';
                    }

                    if (isset($dependentRecipeNames[1]) && !empty($dependentRecipeNames[1])) {
                        $dependentAfterString = '<ul>';
                        foreach ($dependentRecipeNames[1] as $dependentAfter) {
                            $dependentAfterString .= '<li>' . $dependentAfter . '</li>';
                        }
                        $dependentAfterString .= '</ul>';
                        $dependentAfterString = '<a data-html="true" type="button" class="dependentRecipeClass" data-toggle="popover" data-placement="auto top" data-content="' . $dependentAfterString . '">
    Dependent After
    </a>';
                    }
                    $hexid = "";
                    if($enableHexId == "Yes"){
                        if(!empty($value['tool'])){
                            $hexid = " - ".$value['tool']['hex_id'];
                        }
                    }
                    $siteid = '';
                    if($enableSiteId == "Yes"){
                        if(!empty($value['site'])){
                            $siteid = " - ".$value['site']['site_name'];
                        }
                    }
                    
                    if($value['virtual_recipe'] == 1){
                        $vtype = " - Virtual";
                    }else{
                        $vtype = " - Non-Virtual";
                    }
                    
                    $recipeNameHtml = $dependentBeforeString . $value['recipe_name'] . $dependentAfterString.$hexid.$siteid;

    //                    $optionList .= '<input toolcost="' . $value['recipe']['tool']['cost'] . '" data="' . $recipeType . '" name="recipeId" id="' . $value['recipe_id'] . '" value="' . $value['recipe_id'] . '" type="radio"><label for="' . $value['recipe_id'] . '">' . $value['recipe_name'] . '</label>';

                    $recipe_parameter_values = '<span></span>';
                    $japan_id = Configure::read('japan_id');
                    if(!in_array($value['site_id'], $japan_id)){
                        $hexid = $value['tool']['hex_id'];
                    }else{
                        $hexid = $value['tool']['tool_name'];
                    }
                    
                    if (!empty($value['recipe_parameter_values'])) {
                        $parameter_value_string = '';
                        foreach ($value['recipe_parameter_values'] as $recipe_parameter_values) {
                            $parameter_value_string .= $recipe_parameter_values['process_parameter_value']['parameter_value'] . ' ' . $recipe_parameter_values['process_parameter_value']['measurement_unit'] . ', ';
                        }
                        $parameter_value_string = trim($parameter_value_string, ', ');
                        $recipe_parameter_values = '<span> - ' . $parameter_value_string . ', ' . $hexid . $vtype .'</span>';
                    } else {
                        $recipe_parameter_values = '<span> - ' . $hexid . $vtype .'</span>';
                    }
                    //recipe_type = "'.$value['virtual_recipe'].'" recipe_cost = "'.$value['virtual_cost'].'" 

                    if(!in_array($value['site_id'], $japan_id)){
                        $optionList .= '<input site_id = "'.$value['site_id'].'" toolcost="' . $totalCost . '" data="' . $recipeType . '" name="recipeId" id="' . $value['id'] . '" value="' . $value['id'] . '" type="radio" recipeid="' . $value['recipeid'] . '"><label for="' . $value['id'] . '">' . $recipeNameHtml . $recipe_parameter_values . '</label>';
                    }else{
                        $optionList .= '<input site_id = "'.$value['site_id'].'" toolcost="' . $totalCost . '" data="' . $recipeType . '" name="recipeId" id="' . $value['id'] . '" value="' . $value['id'] . '" type="radio" recipeid="' . $value['recipeid'] . '"><label for="' . $value['id'] . '">' . $value['process_step'] .", ".$value['recipe_name'] .", ". $value['tool']['tool_name'].", ".$value['work_order'] . $siteid .$recipe_parameter_values . '</label>';
                    }
                   
                }
                $optionList .= '</div>';
            }
        }
        return $optionList;
    }

      public function getRecipeCostWithDependent($id) {
        $this->loadModel('RecipeDependentIds');
        $result = $this->RecipeDependentIds->find()->where(['recipe_id' => $id])->hydrate(false)->toArray();
        if (!empty($result)) {
            $totalCostArray[] = $this->getRecipeCost($id);
            foreach ($result as $values) {
                $totalCostArray[] = $this->getRecipeCost($values['dependent_id']);
            }
            return @array_sum($totalCostArray);
        } else {
            return $this->getRecipeCost($id);
        }
    }


     public function getRecipeCost($id) {
        $this->loadModel('Recipes');
        if ($result = $this->Recipes->get($id, ['contain' => ['Tools']])) {
            return $result->tool['cost'];
        } else {
            return 0;
        }
    }

    public function getRecipeDependentRecipeNames($id) {
        $this->loadModel('RecipeDependentIds');
        $virtualFields = "CONCAT(RecipeDependentIds.dependent_id, '.', RecipeDependentIds.id)";
        $before_related_recipe = $this->RecipeDependentIds->find('list', ['keyField' => 'dependentKeys', 'valueField' => 'recipeName'])->contain(['RecipesInner'])->select(['RecipeDependentIds.id', 'dependentKeys' => $virtualFields])->where(['RecipeDependentIds.recipe_id' => $id, 'RecipeDependentIds.position' => 1, 'RecipesInner.status !=' => 2])->toArray();
        $after_related_recipe = $this->RecipeDependentIds->find('list', ['keyField' => 'dependentKeys', 'valueField' => 'recipeName'])->contain(['RecipesInner'])->select(['RecipeDependentIds.id', 'dependentKeys' => $virtualFields])->where(['RecipeDependentIds.recipe_id' => $id, 'RecipeDependentIds.position' => 2, 'RecipesInner.status !=' => 2])->toArray();
        return array($before_related_recipe, $after_related_recipe);
    }

    function checkRequestId($departmentData, $requestId, $orderId=false){
        $where['request_id'] = trim($requestId);

        $requestIdArr = explode('-', $requestId);
        $last_count = $requestIdArr[count($requestIdArr) - 1];

        if($orderId){
            $where['id !='] = $orderId;
        }

        $this->loadModel('Orders');
        $isExist = $this->Orders->find()->where($where)->count();
        
        if($isExist == 0){

            $userid = $this->Auth->user('id');

            $department = $this->Departments->get($departmentData['id'], [
                'contain' => []
            ]);
            $department = $this->Departments->patchEntity($department, $this->request->getData());
            $department->last_order_count = $last_count;
            $department->modified_by = $userid;
            $department->count_change_note = null;
            $department->dept_merge_unmerge_id =null ;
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

    public function getDepartment($id = null,$str = null) {
        //$this->autoRender = false;
        if($str == "unmerge") {
            $id = $_POST['deptid'];
        }
        $this->loadModel('Departments');
        $departmentDetail = $this->Departments->find()->contain(['DepartmentMerge' => function($q){ return $q->order(['id' => 'DESC'])->limit(1); }])->where(['id' => $id])->hydrate(false)->first();
        if($str == "unmerge") {
            echo $departmentDetail['abbreviated_name'];
            die(); 
        }
        else {
            return $departmentDetail;
        }
    }
 


    function get_error_string($errorArray){
        $msg = '';
        if($errorArray){
            foreach($errorArray as $ekey => $serrors){
                if(is_array($serrors)){
                    if(!empty($serrors)){                       
                        foreach($serrors as $keychild => $error){
                            $msg .=  $error.'.';                                
                        }
                    }
                    
                }
            }      
        }
        return $msg;
    }
 
    function get_user_roles($module = null){
        $user = $this->request->getSession()->read('Auth');
        if(isset($user) && !empty($user['User']['id'])){
            $userId = $user['User']['id'];
            $val = implode(',',Configure::read($module));
            $sql = "SELECT ur.id, ur.role FROM roleusers ru 
                JOIN user_roles ur ON ru.role_id = ur.id AND ur.status = 'ACTIVE' AND ru.status = 0 AND ur.role_type IN($val) WHERE ru.user_id = ".$userId;
            $conn = ConnectionManager::get('default');
            $userRolesAssign = $conn->execute($sql)->fetchAll('assoc');
            return $userRolesAssign;
        }
        else{
            return null;
        }
    }

    function reset_auth_role($role_id){
        $users = $this->Auth->User();
        $users['user_role_id'] = $role_id;
        $this->Auth->setUser($users);
    }

    function setCurrentRole($module = null){ // module name should be sw_role/pro_role/gws_role
        $user_main_role_id = $this->request->session()->read('user_main_role_id');
       // echo $module; 
       // echo $user_main_role_id; 

        $user = $this->request->getSession()->read('Auth');
        if(isset($user) && !empty($user)){
            $userId = $user['User']['id'];
            $user_main_role_id = $this->request->session()->read('user_main_role_id');
            $this->loadModel('UserRoles');
            $this->loadModel('Roleusers');
            $roleType = $this->UserRoles->find()->select(['role_type'])->where(['id'=>$user_main_role_id])->hydrate(false)->first();
            $type = $roleType['role_type'];
            $session = $this->request->session();
            //echo $user_main_role_id ; exit;
            if(in_array($type, Configure::read($module))) {
                $session->write($module,$user_main_role_id);
            }
            else{
                $role = $this->request->session()->read($module);
                if($role > 0) {
                    $session->write('user_main_role_id', $role);
                    $users = $this->Auth->User();
                    $users['user_role_id'] = $role;
                    $this->Auth->setUser($users);
                }
                else {
                $val = implode(',',Configure::read($module)); 
                $sql = "SELECT ur.id FROM roleusers ru 
                JOIN user_roles ur ON ru.role_id = ur.id AND ur.status = 'ACTIVE' AND ru.status = 0 AND ur.role_type IN($val) WHERE ru.user_id = ".$userId." LIMIT 1";
                //echo $sql; exit;
                $conn = ConnectionManager::get('default');
                $roles = $conn->execute($sql)->fetchAll('assoc');
                if(count($roles) > 0) {
                    $role_id = $roles[0]['id'];
                    $session->write('user_main_role_id', $role_id);
                    $users = $this->Auth->User();
                    $users['user_role_id'] = $role_id;
                    $this->Auth->setUser($users);
                }
                else {
                    $rolesArr = array();
                        $rolesArr['user_id'] = $userId;
                        $rolesArr['role_id'] = ($module == "sw_role") ? 13 : 14;
                        $rolesArr['created_by'] = $userId;
                        $rolesArr['status'] = 0;
                        $rolesArr['created'] = date('Y-m-d h:i:s');
                        $Roleuser = $this->Roleusers->newEntity();
                        $roleUserEntity = $this->Roleusers->patchEntity($Roleuser, $rolesArr);
                        $result = $this->Roleusers->save($roleUserEntity);
                        if($result) {
                            $session->write('user_main_role_id', $result->role_id);
                            $users = $this->Auth->User();
                            $users['user_role_id'] = $result->role_id;
                            $this->Auth->setUser($users);
                        }
                   
                }
                }
            }
            
        }
        sleep(2);
    }
}