<?php
namespace App\Controller\Admin;

use Cake\Core\Configure;
use Cake\Event\Event;
use App\Controller\AppController;
use Cake\ORM\TableRegistry;


/**
 * RecipeGroups Controller
 *
 * @property \App\Model\Table\RecipeGroupsTable $RecipeGroups
 *
 * @method \App\Model\Entity\RecipeGroup[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class RecipeGroupsController extends AppController
{

    public $components = array(
        'Auth' => array(
            'loginRedirect' => array(
                'controller' => 'dashboard',
                'action' => 'index'
            ),
            'logoutRedirect' => array(
                'controller' => 'users',
                'action' => 'login'
            ),
            'loginAction' => array(
                'controller' => 'users',
                'action' => 'login'
            ),
            'authenticate' => array(
                'Form' => array(
                    //'passwordHasher' => 'Blowfish',
                    'fields' => array('username' => 'email',
                        'password' => 'password'),
                    'userModel' => 'Users'
                )
            ),
            'storage' => 'Session'
        ),
        'Cookie',
        'Custom',
        'History'
    );

    public function beforeFilter(Event $event) {
        
        parent::beforeFilter($event);
        $user = $this->request->session()->read('Auth.User');
       
        if (!in_array($user['user_role_id'], Configure::read('recipes_group_access'))) {
            //$this->redirect(['controller' => 'dashboard', 'action' => 'index']);
            $this->redirect(['controller'=>'NewsAnnouncements','action' => 'index']);
        }
    }
    /**
     * Index method
     *
     * @return \Cake\Http\Response|void
     */
    public function index()
    {
       
       
        // $this->paginate = [
        //     'contain' => ['Recipes']
        // ];
        $this->paginate = [
            'maxLimit' => Configure::read('listing_rows'),
            'limit' => Configure::read('listing_rows'),
            'contain' => ['Recipes','RecipeGroups'],
            'conditions' => ['RecipeGroups.status' => 1],
            'order' => ['id' => 'DESC']
        ];
        //pr($this->paginate);
        $this->loadModel('RecipeGroupRelations');
        
        $waferIds = $this->RecipeGroups->find()->select(['wafer_type_id' => 'RecipeGroups.wafer_type_id','id' => 'RecipeGroups.id','name' => 'WaferTypes.wafer_type'])->contain(['WaferTypes'])->where(['RecipeGroups.status'=>1])->order(['id' => 'desc'])->hydrate(false)->toArray();
        
        $recipeGroups = $this->paginate($this->RecipeGroupRelations);
       
        $groupData = array();
        $i = 1;
        foreach($recipeGroups as $k => $groups){
            
            $created = json_decode(json_encode($groups->created), true);
            $groupData[$groups->recipe_group_id]['recipe_group_id'] = $groups->recipe_group_id;
            $groupData[$groups->recipe_group_id]['groupname'] = $groups->recipe_group->groupname;
            //$groupData[$groups->recipe_group_id]['wafertype'] = $waferIds[$k]['wafer_type_id'];
            $groupData[$groups->recipe_group_id]['created'] = $created;
            $groupData[$groups->recipe_group_id]['recipe'][$i]['recipe_id'] = $groups->recipe_id;
            $groupData[$groups->recipe_group_id]['recipe'][$i]['recipe_name'] = $groups->recipe->recipe_name;
            
          $i++;  
        }
        
        foreach($waferIds as $waferId){
            
            $key = $waferId['id'];
            $groupData[$key]['wafer_type_id'] = $waferId['wafer_type_id'];
            $groupData[$key]['wafer_type'] = $waferId['name'];
            
        }
        
        $this->loadModel('RecipeGroupHistory');
        $history_data = $this->RecipeGroupHistory->find('list',['keyField' => 'id','valueField'=>'recipe_group_id'])->select('recipe_group_id')->hydrate(false)->toArray();
        //pr($history_data);
        $recipe_group_history = array();
        if(!empty($history_data)){
            $valsCount = array_count_values($history_data);
            $recipe_group_history = array_unique($history_data);
        }
      
        $this->set(compact('groupData','valsCount','recipe_group_history'));
    }
    
    public function recipeGroupExport(){
        $user = $this->Auth->user();
        $user_role_id = $user['user_role_id'];
        $access = Configure::read('export_menu_access');
        
        if (in_array($user_role_id, $access)) {
            $condition['RecipeGroups.status'] = 1;
            $recipeGroups = $this->RecipeGroups->find()->contain(['RecipeGroupRelations' => function($q){ return $q->contain(['Recipes']);},'WaferTypes'])->where($condition)->order(['RecipeGroups.id'=> 'ASC'])->hydrate(false)->toArray();
        }else{
            $this->Flash->error(__(Configure::read('email.token_empty')));
            return $this->redirect(['action' => 'index']);
        }
        $this->set(compact('recipeGroups'));
        
    }
    
    /**
     * View method
     *
     * @param string|null $id Recipe Group id.
     * @return \Cake\Http\Response|void
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $recipeGroup = $this->RecipeGroups->get($id, [
            'contain' => ['Recipes']
        ]);

        $this->set('recipeGroup', $recipeGroup);
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add($orderid=null)
    {
        if($this->view_only == 2){
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
            die;
        }
        $users = $this->request->session()->read('Auth.User');
        $userid = $this->Auth->user('id');
        $recipeGroup = $this->RecipeGroups->newEntity();
        $recipeGroupRelations = TableRegistry::get('RecipeGroupRelations');
        $this->loadModel('Recipes');
        $this->loadModel('Orders');
        $this->loadModel('WaferTypes');
        if($orderid){
            $groupname = $this->request->data('groupname');
            $groupDes = $this->request->data('groupDes');

            $this->loadModel('OrderDetails');
            $waferId = $this->Orders->find()->select(['wafer_type' => 'Orders.wafer_type'])->where(['id'=> $orderid])->hydrate(false)->toArray();            
            $waferType = "";
            if(!empty($waferId)){
                $waferType = $waferId[0]['wafer_type'];
            }
            $orderRecipes = $this->OrderDetails->find()->where(['OrderDetails.order_id =' => $orderid])->hydrate(false)->toArray();
            
            $recipeGroup->groupname = $groupname;
            $recipeGroup->group_description = $groupDes;
            $recipeGroup->wafer_type_id = $waferType;
            $recipeGroup->order_id = $orderid;
            $recipeGroup->created_by = $userid;            
            
            if ($this->RecipeGroups->save($recipeGroup)) {

                $id = $recipeGroup->id;

                $recipeCount = count($orderRecipes);
                    
                if(!empty($orderRecipes) && $recipeCount > 0){

                    foreach($orderRecipes as $k=>$recipes){
                        $toolid = $this->Recipes->find()->select(['toolId' => 'Recipes.tool_id'])->where(['id' => $recipes['recipe_id']])->hydrate(false)->toArray();
                
                        $relations = $recipeGroupRelations->newEntity();                    
                        $relations->cost = $recipes['tool_cost'];
                        $relations->tool_id = $toolid[0]['toolId'];
                        $recipeArray['recipe_id'] = $recipes['recipe_id'];                    
                        $relations = $recipeGroupRelations->patchEntity($relations, $recipeArray);

                        $relations->recipe_group_id = $id;                        
                        $relations->created_by = $userid;                        

                        $recipeGroupRelations->save($relations);                        

                    }

                }
                
                $modelArray = array('RecipeGroupRelations');
                $historyData = $this->History->fetchHistoryData('RecipeGroups',$id,'id',$modelArray);

                if($historyData){
                    $this->History->saveHistoryDatas($id,$historyData,'RecipeGroupHistory','recipe_group_id','recipe_group_relations','','','RecipeGroupRelationHistory');
                }
                    
               // $oderGroup = $this->Orders->get($orderid, [
               //     'contain' => []
               // ]);
               
               // $oderGroup->recipe_group_id = $id;
               // $this->Orders->save($oderGroup);
                    
                $status['msg']="Success";                
                $this->response->body(json_encode($status));

                return $this->response;
                
            }else{
                $status['msg']="Error";                
                $this->response->body(json_encode($status));

                return $this->response;
            }
           
        }else if ($this->request->is('post')) {      
            $data = $this->request->getData();
            
            $recpie_id = $this->request->getData('recpie_id');
            $allrecipeGroups = $this->request->getData('recipe_group');
//            $waferId = $this->request->getData('wafer_id');
            $data = $this->request->getData();
            if($allrecipeGroups){
                $data = $this->request->getData();
                
                $recipeGroup = $this->RecipeGroups->patchEntity($recipeGroup, $this->request->getData());            
                //$recipeGroup->recipe_group = json_encode($this->request->getData('recipe_group'));
                //$recipeGroup->groupname = $data['groupname'];
                //$recipeGroup->group_description = $data['group_description'];
                $recipeGroup->wafer_type_id = $data['wafer_id'];
                $recipeGroup->created_by = $userid;

                
                if ($this->RecipeGroups->save($recipeGroup)) {
                    
                    $id = $recipeGroup->id;
                    
                    foreach($allrecipeGroups as $k=>$recipes){
                        $relations = $recipeGroupRelations->newEntity();
                        $recipe = explode(" ",$recipes);
                        $recipeArray['recipe_id'] = $recipe[0];                    
                        $relations = $recipeGroupRelations->patchEntity($relations, $recipeArray);
                        
                        $relations->recipe_group_id = $id;
                        $relations->tool_id = $data['tool_id'][$k];
                        $relations->cost = $data['cost'][$k];
                        $relations->created_by = $userid;
                        
                        
                        $recipeGroupRelations->save($relations);                   
                                         
                    }
                    
                    $modelArray = array('RecipeGroupRelations');
                    $historyData = $this->History->fetchHistoryData('RecipeGroups',$id,'id',$modelArray);
                    
                    if($historyData){
                        $this->History->saveHistoryDatas($id,$historyData,'RecipeGroupHistory','recipe_group_id','recipe_group_relations','','','RecipeGroupRelationHistory');
                    }
                    
                    $this->Flash->success(__('The recipe group has been saved.'));

                    return $this->redirect(['action' => 'index']);
                    $this->Flash->error(__('The recipe group could not be saved. Please, try again.'));
                }
            }else{
                 $this->Flash->error(__('Please Add Recipes.'));
            }           
            
           
        }
        $allWafer = $this->WaferTypes->find()->where(['status' => 0])->hydrate(false)->toArray();
       
        $allWafers = array();
        $options = array();
        foreach ($allWafer as $key => $val) {           
            $allWafers[$val['id']] = $val['wafer_type'];
            
        }
         
        $allrecipe = $this->Recipes->find('all')->contain(['tools'])->where(['Recipes.status =' => 0,'Recipes.business_unit_id' => $users['business_unit']]);
        
        $allrecipes = array();
        foreach ($allrecipe as $key => $val) {
           //pr($val);
           
            $allrecipes[$val['id']] = $val['recipeid']. ' ('. $val['recipe_name'] .')';
            
            $options[$val['id']] = ['text' => $val['recipeid'] .' ('. $val['recipe_name'] .')', 'value' => $val['id'], 'name' => $val['recipe_name'] ,'logicalid' => $val['recipeid'],'toolid' => $val['Tools']['id'],'toolname' => $val['Tools']['tool_name'],'toolcost' => $val['Tools']['cost']
                    ];
            
        }
        
        $recipes = $this->Recipes->find('list', ['limit' => 200]);
        $this->set(compact('recipeGroup', 'recipes','allrecipes','allWafers','options'));
        $this->set('_serialize', ['department']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Recipe Group id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $users = $this->request->session()->read('Auth.User');
        $userid = $this->Auth->user('id');
        $this->loadModel('Recipes');
        $this->loadModel('WaferTypes');
        $this->loadModel('RecipeGroups');
        $this->loadModel('RecipeGroupRelations');
        
        $wafer_type_id = $this->RecipeGroups->find()->select(['wafer_type_id' => 'RecipeGroups.wafer_type_id'])->where(['id' => $id])->hydrate(false)->first();
        
        $wafer_type_id = $wafer_type_id['wafer_type_id'];
        
        $groupRecipes = $this->RecipeGroupRelations->find()->select(['id' => 'RecipeGroupRelations.id','cost' => 'RecipeGroupRelations.cost','logicalId' =>  'Recipes.recipeid','toolId' => 'RecipeGroupRelations.tool_id','toolName' => 'Tools.tool_name','recipe_id' => 'Recipes.id','name' => 'Recipes.recipe_name'])->contain(['tools','recipes','recipeGroups'])->where(['RecipeGroupRelations.recipe_group_id' => $id])->hydrate(false)->toArray();
        
             
        $recipeGroup = $this->RecipeGroups->get($id, [
            'contain' => []
        ]);
        $allWafer = $this->WaferTypes->find()->where(['status' => 0])->hydrate(false)->toArray();
       
        $allWafers = array();
        $options = array();
        foreach ($allWafer as $key => $val) {           
            $allWafers[$val['id']] = $val['wafer_type'];
            
        }
        if ($this->request->is(['patch', 'post', 'put'])) {
            if($this->view_only == 2){
                $refer_url = $this->referer('/', true); 
                return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url));  //Create a page to show view only message
                die;
            }
            $data = $this->request->getData();
            
            if(!isset($data['recipe_group'])){
                $this->Flash->error(__('Please add some recipes.'));

                return $this->redirect(['controller' => 'RecipeGroups','action' => 'edit',$id]);
                
            }
            
            $allrecipeGroups = $this->request->getData('recipe_group');
            //$recipeGroupsId = $this->request->getData('recipe_group_id');
            
            if($allrecipeGroups){

                $recipeGroupData  = $this->RecipeGroupRelations->find()->select(['id' => 'RecipeGroupRelations.id'])->where(['RecipeGroupRelations.recipe_group_id' => $id])->hydrate(false)->toArray();
                
                $data = $this->request->getData();
                
                $recipeGroup = $this->RecipeGroups->patchEntity($recipeGroup, $this->request->getData());
                
                //$recipeGroup->groupname = $data['groupname'];
                //$recipeGroup->group_description = $data['group_description'];
                $recipeGroup->wafer_type_id = $data['wafer_id'];
                $recipeGroup->modified_by = $userid;
                
                
                
                //$recipeGroup = $this->RecipeGroups->patchEntity($recipeGroup, $this->request->getData());
                if ($this->RecipeGroups->save($recipeGroup)) {
                    
                    if($allrecipeGroups){
                        
                        foreach($groupRecipes as $groupRecipe){
                            
                            $recipeRelation = $this->RecipeGroupRelations->get($groupRecipe['id']);
                            $this->RecipeGroupRelations->delete($recipeRelation);           
                        }
                        foreach($allrecipeGroups as $k=>$recipes){

                            $relations = $this->RecipeGroupRelations->newEntity();
                            $recipe = explode(" ",$recipes);
                            $recipeArray['recipe_id'] = $recipe[0];                    
                            $relations = $this->RecipeGroupRelations->patchEntity($relations, $recipeArray);
                            
                            $relations->recipe_group_id = $id;
                            $relations->tool_id = $data['tool_id'][$k];
                            $relations->cost = $data['cost'][$k];
                            $relations->created_by = $userid;     
                            
                            $this->RecipeGroupRelations->save($relations);                   
                                         
                        } 
                    }
                    
                    $modelArray = array('RecipeGroupRelations');
                    $historyData = $this->History->fetchHistoryData('RecipeGroups',$id,'id',$modelArray);
                    
                    if($historyData){
                        $this->History->saveHistoryDatas($id,$historyData,'RecipeGroupHistory','recipe_group_id','recipe_group_relations','','','RecipeGroupRelationHistory');
                    }

                    $this->Flash->success(__('The recipe group has been saved.'));

                    return $this->redirect(['action' => 'index']);
                }
                $this->Flash->error(__('The recipe group could not be saved. Please, try again.'));

            }else{
                 $this->Flash->error(__('Please Add Recipes.'));
            }  
            
        }

               
        $allrecipe = $this->Recipes->find('all')->contain(['tools'])->where(['Recipes.status =' => 0,'Recipes.business_unit_id' => $users['business_unit']]);
        
        $allrecipes = array();
        foreach ($allrecipe as $key => $val) {           
           
            $allrecipes[$val['id']] = $val['recipeid']. ' ('. $val['recipe_name'] .')';
            
            $options[$val['id']] = ['text' => $val['recipeid'] .' ('. $val['recipe_name'] .')', 'value' => $val['id'], 'name' => $val['recipe_name'] ,'logicalid' => $val['recipeid'],'toolid' => $val['Tools']['id'],'toolname' => $val['Tools']['tool_name'],'toolcost' => $val['Tools']['cost']
                    ];
            
        }
       
        $recipes = $this->Recipes->find('list', ['limit' => 200]);
        $this->set(compact('recipeGroup', 'recipes','allWafers','allrecipes','groupRecipes','options','wafer_type_id'));
    }
    
    public function uploadRecipeCsv($csv = null){
        if($this->view_only == 2){ //For Ajax
            $data['msg'] = $this->view_only_message;
            $data['status'] = 'error';
            
            echo json_encode($data);
            die();
        }
        $csv = $this->request->data();
        //pr($csv);
        $file = fopen($csv['file']['tmp_name'],"r");
        $i = 1;
        $allRecipes = [];
        $res = [];
        while( false !== ( $data = fgetcsv($file) ) )
        { 
            if($i != 1){
                $this->loadModel('Recipes');
                $recipe = $this->Recipes->find()->select(['id'=>'Recipes.id','toolid'=>'Tools.id','recipe_name' => 'Recipes.recipe_name','recipid' => 'Recipes.recipeid','toolname' => 'Tools.tool_name','cost' => 'Tools.cost'])->contain(['Tools'])->where(['recipeid' => $data[0]])->limit(1)->hydrate(false)->toArray();
            
                if(empty($recipe)){
                    $res['line'] = $i;
                    $res['status'] = 'error';
                    echo json_encode($res);
                    exit();
                }else{
                    $allRecipes[$i]['recipename'] = $recipe[0]['recipe_name'];
                    $allRecipes[$i]['recipid'] = $recipe[0]['recipid'];
                    $allRecipes[$i]['toolname'] = $recipe[0]['toolname'];
                    $allRecipes[$i]['id'] = $recipe[0]['id'];
                    $allRecipes[$i]['toolid'] = $recipe[0]['toolid'];
                    if($data[1] || $data[1] == '0' ){
                         $allRecipes[$i]['cost'] = $data[1];
                    }else{
                        $allRecipes[$i]['cost'] = $recipe[0]['cost'];
                    }
                }
            }
            
            $i++;
        }
        $res['recipes'] = $allRecipes;
        $res['status'] = 'success';
        echo json_encode($res);
        exit();
    }
    
    public function history($id = null,$historyid = null)
    {
        if(empty($id)){
            return $this->redirect(['controller' => 'RecipeGroups', 'action' => 'index']);
        }
        
        $users = $this->request->session()->read('Auth.User');
        $userid = $this->Auth->user('id');
        $this->loadModel('Recipes');
        $this->loadModel('WaferTypes');
        $this->loadModel('RecipeGroups');
        $this->loadModel('RecipeGroupRelations');
        
        $wafer_type_id = $this->RecipeGroups->find()->select(['wafer_type_id' => 'RecipeGroups.wafer_type_id'])->where(['id' => $id])->hydrate(false)->first();
        
        $wafer_type_id = $wafer_type_id['wafer_type_id'];
        
        $groupRecipes = $this->RecipeGroupRelations->find()->select(['id' => 'RecipeGroupRelations.id','cost' => 'RecipeGroupRelations.cost','logicalId' =>  'Recipes.recipeid','toolId' => 'RecipeGroupRelations.tool_id','toolName' => 'Tools.tool_name','recipe_id' => 'Recipes.id','name' => 'Recipes.recipe_name'])->contain(['tools','recipes','recipeGroups'])->where(['RecipeGroupRelations.recipe_group_id' => $id])->hydrate(false)->toArray();
        
             
        $recipeGroup = $this->RecipeGroups->get($id, [
            'contain' => []
        ]);
        $allWafer = $this->WaferTypes->find()->where(['status' => 0])->hydrate(false)->toArray();
       
        $allWafers = array();
        $options = array();
        foreach ($allWafer as $key => $val) {           
            $allWafers[$val['id']] = $val['wafer_type'];
            
        }
        //pr($allWafers);

               
        $allrecipe = $this->Recipes->find('all')->contain(['tools'])->where(['Recipes.status =' => 0,'Recipes.business_unit_id' => $users['business_unit']]);
        
        $allrecipes = array();
        foreach ($allrecipe as $key => $val) {           
           
            $allrecipes[$val['id']] = $val['recipeid']. ' ('. $val['recipe_name'] .')';
            
            $options[$val['id']] = ['text' => $val['recipeid'] .' ('. $val['recipe_name'] .')', 'value' => $val['id'], 'name' => $val['recipe_name'] ,'logicalid' => $val['recipeid'],'toolid' => $val['Tools']['id'],'toolname' => $val['Tools']['tool_name'],'toolcost' => $val['Tools']['cost']
                    ];
            
        }
        
        
        $this->loadModel('RecipeGroupHistory');
        $recipe_group_history_list = $this->RecipeGroupHistory->find()->contain([])->where(['recipe_group_id' => $id])->order(['id' => 'DESC'])->hydrate(false)->toArray();
        $nextHistory = $this->RecipeGroupHistory->find()->select(['Id'=>'id','Created'=>'created','Modified'=>'modified'])->where(['id !='=>$historyid, 'id >=' => $historyid,'recipe_group_id' => $id])->limit(1)->order(['id' => 'ASC'])->hydrate(false)->toArray();
        
        $compare_result = array();
        if($historyid){
            if(!empty($nextHistory)){
                $historyIdNext = $nextHistory[0]['Id'];
                $current_recipes = $this->RecipeGroupHistory->get($historyIdNext, ['contain' => ['WaferTypes','RecipeGroupRelationHistory.Recipes']])->toArray();
                $current_recipe_array = array();
                if(!empty($current_recipes['recipe_group_relation_history'])){
                    foreach($current_recipes['recipe_group_relation_history'] as $k => $current_recipe){
                        //pr($current_recipe['recipe']['recipe_name']);
                        $current_recipe_array[$k]['id'] = $current_recipe['recipe_id'];
                        $current_recipe_array[$k]['recipe_name'] = $current_recipe['recipe']['recipe_name'];
                        $current_recipe_array[$k]['recipeid'] = $current_recipe['recipe']['recipeid'];
                        $current_recipe_array[$k]['cost'] = $current_recipe['cost'];
                    }
                }
                //pr($current_recipe_array);
                $current_data_compare = $this->RecipeGroupHistory->get($historyIdNext, ['contain' => []])->toArray();
                //pr($current_data_compare);
                $history_recipe = $this->RecipeGroupHistory->get($historyid, ['contain' => ['WaferTypes','RecipeGroupRelationHistory.Recipes.Tools']])->toArray();
                //pr($history_recipe);
                $history_recipe_array = array();
                if(!empty($history_recipe['recipe_group_relation_history'])){
                    foreach($history_recipe['recipe_group_relation_history'] as $k => $current_recipe){
                        //pr($current_recipe);
                        $history_recipe_array[$k]['id'] = $current_recipe['recipe_id'];
                        $history_recipe_array[$k]['recipe_name'] = $current_recipe['recipe']['recipe_name'];
                        $history_recipe_array[$k]['recipeid'] = $current_recipe['recipe']['recipeid'];
                        if(isset($current_recipe['recipe']['tool']['tool_name'])){
                            $history_recipe_array[$k]['tool_name'] = $current_recipe['recipe']['recipeid'];
                        }
                        $history_recipe_array[$k]['cost'] = $current_recipe['cost'];
                    }
                }
                //pr($history_recipe_array);
                $history_data_compare = $this->RecipeGroupHistory->get($historyid, ['contain' => []])->toArray();

                $recipe_group_history = $this->RecipeGroupHistory->get($historyid, ['contain' => ['WaferTypes','RecipeGroupRelationHistory.Recipes']])->toArray();
                //$recipe_group_history = $this->RecipeGroupHistory->find()->contain(['WaferTypes',''])->toArray();

                $compare_result = array_diff_assoc($history_data_compare,$current_data_compare);
                $recipeGroup = $this->RecipeGroupHistory->get($historyIdNext, ['contain' => []]);
                
            }
        }
        $this->loadModel('Users');
        $allUsers = $this->Users->find('list', ['keyField' => 'id','valueField'=> function($row) { return $row['first_name'] . ' ' . $row['last_name'];}])->hydrate(false)->toArray();
 
        //pr($compare_result);
        $recipes = $this->Recipes->find('list', ['limit' => 200]);
        $this->set(compact('recipeGroup', 'recipe_group_history','compare_result','current_recipe_array','history_recipe_array','allUsers','recipes','allWafers','allrecipes','recipe_group_history_list','groupRecipes','options','wafer_type_id','historyid'));
    }
    /**
     * Delete method
     *
     * @param string|null $id Recipe Group id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $userid = $this->Auth->user('id');
        $this->request->allowMethod(['post', 'delete']);
        if($this->view_only == 2){ //For Ajax
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url)); 
        }
        $recipeGroup = $this->RecipeGroups->get($id);
        $modelArray = array('RecipeGroupRelations');
        $historyData = $this->History->fetchHistoryData('RecipeGroups',$id,'id',$modelArray);
        $this->loadModel('RecipeGroupRelations');
        $recipeGroup->status = 0;
        $recipeGroup->modified_by = $userid;
        
        if ($this->RecipeGroups->save($recipeGroup)) {
            if($historyData){
                $this->History->saveHistoryDatas($id,$historyData,'RecipeGroupHistory','recipe_group_id','recipe_group_relations','','','RecipeGroupRelationHistory');
            }
            //$topicsPost = $this->RecipeGroupRelations->deleteAll(['RecipeGroupRelations.recipe_group_id' => $id]);
            $status = 'success';
            $this->response->body($status);            
            //$this->Flash->success(__('The recipe group has been deleted.'));            
            
        } else {
            $status = 'error';
            $this->response->body($status);
            //$this->Flash->error(__('The recipe group could not be deleted. Please, try again.'));
        }
        
        return $this->response;
        
    }

    public function deleteRecipe($id = null)
    {

        $this->request->allowMethod(['post', 'delete']);
        if($this->view_only == 2){ //For Ajax
            $refer_url = $this->referer('/', true); 
            return $this->redirect(array('controller' => 'Home', 'action' => 'viewOnlyPage','?'=>$refer_url)); 
        }
        $this->loadModel('RecipeGroupRelations');
        $recipeRelation = $this->RecipeGroupRelations->get($id);
        
        
        
        
        if ($this->RecipeGroupRelations->delete($recipeRelation)) {
            
            $this->Flash->success(__('The recipe has been deleted.'));
        } else {
            $this->Flash->error(__('The recipe could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
