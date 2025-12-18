<?php
namespace App\Controller\Admin;
use App\Controller\AppController;
use Cake\Controller\Component\AuthComponent;
use Cake\Core\Configure;
use Cake\Datasource\ConnectionManager;
use Cake\Event\Event;
use Cake\Routing\Router;

/**
 * CostCalculator Controller
 *
 *
 * @method \App\Model\Entity\CostCalculator[] paginate($object = null, array $settings = [])
 */
class CostCalculatorController extends AppController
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
        $this->loadModel('Sites');
        $sites = $this->Sites->find('list', ['keyField' => 'id', 'valueField' => function($row) {
            return $row['site_name'];
        }])->where(['status' => 0])->order(['Sites.id' => 'asc'])->hydrate(false)->toArray();  
        $this->set(compact('sites'));      
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|void
     */
    public function index()
    {
        $CostCalculator = $this->CostCalculator->find('all')->where(['status' => 0]);
        //print_r($CostCalculator); exit;
        $this->loadModel('CostCalculatorDetails');
        $this->loadModel('Recipes');
        
        $this->paginate = [
            'maxLimit' => Configure::read('listing_rows'),
            'limit' => Configure::read('listing_rows'),
        ];
        $costCalculators = $this->paginate($CostCalculator);
        $costCalculator=array();
        foreach($costCalculators as $calculators){
       
         //$recipe_details = $this->CostCalculatorDetails->find('all', ['contain' => ['RecipesLeft']])->where(['cost_calculator_id' => $calculators->id])->order(['CostCalculatorDetails.id'])->hydrate(false)->toArray();
         
         
         $recipe_details = $this->CostCalculatorDetails->find()
         ->contain('RecipesLeft')
         ->where(['cost_calculator_id' => $calculators->id])
         ->orderAsc('CostCalculatorDetails.id')
         ->hydrate(false)
         ->toArray();


         $ordercreate= '0';
        // echo '<pre>'; print_R($recipe_details);  echo '</pre>';
         foreach($recipe_details as $recipe_detail){
          if(!empty($recipe_detail['Recipes'])){
          if($recipe_detail['Recipes']['status'] != '0'){
           $recipe_id = $recipe_detail['Recipes']['recipeid'];
           $r_id = $recipe_detail['Recipes']['id'];
          
           $recipes = $this->Recipes->find()->where(['status' => 0, 'recipeid' => $recipe_id, 'id !=' => $r_id])->first();
           
           
           if(empty($recipes)){
            $ordercreate='1';
           }
          }
          }
         }
       
              $costCalculator[] = array(
              'title' => $calculators->title,
              'id' => $calculators->id,
              'html_type' => $calculators->html_type,
              'ordercreate' => $ordercreate
              );
        }
       
        // $this->loadModel('BusinessUnitHistory');
        // $history_data = $this->BusinessUnitHistory->find('list',['keyField' => 'id','valueField'=>'business_unit_id'])->select('business_unit_id')->hydrate(false)->toArray();
        // $business_unit_history = array();
        // if(!empty($history_data)){
        //     $valsCount = array_count_values($history_data);
        //     $business_unit_history = array_unique($history_data);
        // }
        $this->set(compact('costCalculator'));
    }

    /**
     * View method
     *
     * @param string|null $id Cost Calculator id.
     * @return \Cake\Http\Response|void
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $costCalculator = $this->CostCalculator->get($id, [
            'contain' => []
        ]);

        $this->set('costCalculator', $costCalculator);
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $this->loadModel('Sites');
        $this->loadModel('WaferTypes');
        $this->loadModel('BusinessUnits');
        $this->loadModel('Orders');
        $this->loadModel('CostCalculatorDetails');
        $this->loadModel('CostCalculatorLotDetails');
        $this->loadModel('Tools');
        $site_url = Configure::read('site_url');
        $japan_id = Configure::read('japan_id');
        $orderidmergeview = '';
        $layout = "cost_calculator";
        $current_user = $this->Auth->user();
        $userid = $this->Auth->user('id');
        //$sitesData = $this->Sites->find('list', ['keyField' => 'id', 'valueField' => 'site_name'])->where(['status' => 0])->hydrate(false)->toArray();
        
        $sitesData = $this->Sites->find()
            ->select(['id', 'site_name'])
            ->where(['status' => 0])
            ->enableHydration(false)
            ->combine('id', 'site_name')
            ->toArray();

        
        $businessUnitId = $this->Auth->user('business_unit');
        //$sites = $this->BusinessUnits->find()->select(['Sites.id', 'BusinessUnits.project_code_required'])->contain(['Sites'])->where(['BusinessUnits.id' => $businessUnitId])->hydrate(false)->first();
        
        $sites = $this->BusinessUnits->find()
            ->select(['Sites.id', 'BusinessUnits.project_code_required'])
            ->contain('Sites', function($query) {
                return $query->select(['Sites.id']);
            })
            ->where(['BusinessUnits.id' => $businessUnitId])
            ->enableHydration(false)
            ->first();

        if(!empty($sites)) {
        $selectedSites = $sites['site']['id'];
            $siteForWafers = $this->selectSite();
            $site_wafer_type =  $this->WaferTypes->find('list', ['keyField' => 'id', 'valueField' => function ($row) {
                        return $row['wafer_type'] . ' / ' . $row['waferid'];
                    }])->where(['status' => 0, 'site_id' => $selectedSites])->order(['WaferTypes.wafer_type' => 'asc'])->hydrate(false)->toArray();
        }
        $selectedSitesUser = (!empty($sites))?$sites['site']['id']:0;
        //$hexids = $this->Tools->find('all')->select(['hex_id','id','cost','tool_name','site_id'])->where(['site_id'=> $selectedSitesUser,'status !=' => 2])->order(['hex_id' => 'ASC'])->hydrate(false)->toArray();
        
        $hexids = $this->Tools->find()
        ->select(['hex_id', 'id', 'cost', 'tool_name', 'site_id'])
        ->where([
            'site_id' => $selectedSitesUser,
            'status !=' => 2
        ])
        ->orderAsc('hex_id')
        ->enableHydration(false)
        ->toArray();

        
        //$hexids = $this->Tools->find('all')->select(['hex_id','id','cost','tool_name','site_id'])->where(['status !=' => 2])->hydrate(false)->toArray();
        $costCalculator = $this->CostCalculator->newEntity();
        if ($this->request->is('post')) {
          // echo "<pre>"; print_r($this->request->getData()); exit;
            $costCalculator = $this->CostCalculator->patchEntity($costCalculator, $this->request->getData());
            $lot_counts = $this->getCountFieldCount($this->request->data, 'note');

            /** wafer data */
            $wafer_counts = 0;
            for ($sl = 1; $sl <= 25; $sl++) {
                $slots = "enabledslots" . $sl;
//                $slots = "slot" . $sl;
                $checkslot = $this->request->getData($slots);
                if (isset($checkslot) && !empty($checkslot)) {
                    for ($lc = 1; $lc <= $lot_counts; $lc++) {
                        if (!empty($checkslot[$lc]) && isset($checkslot[$lc])) {
                            $wafer_counts++;
                        }
                    }
                }
            }

            if (!empty($this->request->getData('wafer_type'))){
                $costCalculator->wafer_id = $this->request->getData('wafer_type');
                $costCalculator->wafer_cost = $this->getWaferCost($this->request->getData('wafer_type'));
            }
            if (!empty($this->request->getData('file'))){ 
                $costCalculator->recipe_file = $this->request->getData('uploaded_files');
            }
            if (!empty($this->request->getData('existing_flow'))){ 
                $costCalculator->order_id = $this->request->getData('existing_flow');
            }
            $costCalculator->created_by = $userid;
            $costCalculator->wafer_count = $wafer_counts;
            $type = ($this->request->getData('cost_radio_btn') == "recipe") ? 0 : 1;
            $costCalculator->html_type = $type;
         //   echo "<pre>"; print_r($costCalculator); exit;
         $calc = $this->CostCalculator->save($costCalculator);
            if (!empty($calc)) {
                $calcId = $calc->id;
                if($this->request->getData('cost_radio_btn') == "recipe"){
                $this->loadModel('Recipes');
                

                $lot_count = $lot_counts;
                if ($lot_count > 0) {
                    for ($i = 1; $i <= $lot_count; $i++) {

                        $order_lot_detail = $this->CostCalculatorLotDetails->newEntity();
                        $order_lot_detail_add = $this->CostCalculatorLotDetails->patchEntity($order_lot_detail, $this->request->getData());
                        $order_lot_detail_add->cost_calculator_id = $calcId;
                        $order_lot_detail_add->lot_id = "Lot-" . $i;
                        $order_lot_detail_add->updated = 1;
                        for ($j = 1; $j <= 25; $j++) {
                            if (isset($this->request->data['enabledslots' . $j])) {
                                $slotenabled = $this->request->data['enabledslots' . $j];
                                $slotenabled_value = isset($slotenabled[$i]) ? 1 : 0;
                                $column = "es" . $j;
                                $order_lot_detail_add->$column = $slotenabled_value;
                            }
                        }
                        $order_detail = $this->CostCalculatorLotDetails->save($order_lot_detail_add);

                        $order_detail_id = $order_detail->id;
                        // if (!empty($order_detail_id)) {
                        //     $wafer_detail = $this->WaferDetails->newEntity();
                        //     $wafer_detail_add = $this->WaferDetails->patchEntity($wafer_detail, $this->request->getData());
                        //     $wafer_detail_add->order_id = $orderid;
                        //     $wafer_detail_add->order_lot_details_id = $order_detail_id;
                        //     for ($j = 1; $j <= 25; $j++) {
                        //         $data = $this->request->getData('wafer' . $j);

                        //         $wafer_value = isset($data[$i - 1]) ? $data[$i - 1] : "";
                        //         $col = "w" . $j;
                        //         $wafer_detail_add->$col = $wafer_value;
                        //     }
                        //     $wafer_details = $this->WaferDetails->save($wafer_detail_add);
                        // } 

                        $lot_recipe_count = count($this->request->getData('recipe' . $i));
                        if ($lot_recipe_count > 0) {
                            $recipe_start = 0;

                            for ($k = 1; $k <= $lot_recipe_count; $k++) {
                                $recipe_id = $this->request->getData('recipe' . $i);
                                $recipe_site_id = $this->request->getData('site' . $i);
                                $toolcost = $this->request->getData('tool_cost' . $i);

                                $note_id = $this->request->getData('note' . $i);
                                $order_detail = $this->CostCalculatorDetails->newEntity();
                                $order_detail_add = $this->CostCalculatorDetails->patchEntity($order_detail, $this->request->getData());
                                $order_detail_add->cost_calculator_lot_details_id = $order_detail_id;
                                $order_detail_add->cost_calculator_id = $calcId;
                                if (!empty($toolcost[$recipe_start])) {
                                    $order_detail_add->tool_cost = $toolcost[$recipe_start];
                                } else {
                                    $order_detail_add->tool_cost = 0;
                                    /*
                                     * This code for condition if tool cost  accidentally updated 0
                                      if (($recipe_id[$recipe_start] != 0) && !empty($recipe_id[$recipe_start])) {
                                      $recipe = $this->Recipes->get($recipe_id[$recipe_start]);
                                      if (!empty($recipe->tool_id)) {
                                      //$tool = $this->Tools->get($recipe->tool_id);
                                      $order_detail_add->tool_cost = $this->getRecipeCostWithDependent($recipe->id); //$tool->cost;
                                      } else {
                                      $order_detail_add->tool_cost = 0;
                                      }
                                      } else {
                                      $order_detail_add->tool_cost = 0;
                                      }
                                     *
                                     */
                                }
                                // Add
                                //Work Here Nitesh
                                if (empty($recipe_id[$recipe_start]) && !empty($note_id[$recipe_start])) {

                                    $Recipes = $this->Recipes->newEntity();
                                    $Recipes->recipe_name = '';
                                    $Recipes->business_unit_id = $this->Auth->user("business_unit");
                                    $Recipes->department_id = $this->Auth->user("department");
                                    $Recipes->status = 3;
                                    $show_wafer_type = true;
                                    if($show_wafer_type){
                                        $Recipes->recipe_type = 2;
                                    }else{
                                        $Recipes->recipe_type = 0;
                                    }
                                    $Recipes->site_id = $selectedSites;
                                    //$Recipes->recipe_note = $this->request->data("userNote");
                                    $Recipes->recipe_process_type = (isset($this->request->data['process_parameter'])) ? $this->request->data['process_parameter'] : 0;
                                    $Recipes->created_by = $this->Auth->user("id");
                                    $Recipes->created = date("Y-m-d H:i:s");
                                    $this->Recipes->save($Recipes);
                                    $receipe_id = $Recipes->id;
                                    $recipeSiteid = $Recipes->site_id;
                                    $modelArray = array('RecipeParameters', 'RecipeParameterValues', 'RecipeDependentIds');
                                    $historyData = $this->History->fetchHistoryData('Recipes', $receipe_id, 'id', $modelArray);
                                    if ($historyData) {
                                        $this->History->saveHistoryDatas($receipe_id, $historyData, 'RecipeHistory', 'recipe_id', 'recipe_parameters', 'recipe_parameter_values', 'recipe_dependent_ids', 'RecipeParameterHistory', 'RecipeParameterValueHistory', 'RecipeDependentIdHistory');
                                    }
                                    // if($receipe_id){
                                    //     $result['receipe_name'] = '';
                                    //     $result['id'] = $receipe_id;
                                    //     $result['userNote'] = $this->request->data("userNote");
                                    //     echo json_encode($result);
                                    // }
                                } else {
                                    $receipe_id = $recipe_id[$recipe_start];
                                    $recipeSiteid = $recipe_site_id[$recipe_start];
                                }

                                //BOC multi site 
                                /*$order_detail_add->order_site_id = null;
                                $order_detail_add->order_site_status = null;
                                if(strpos($receipe_id, 'transport_site') !== false){
                                    $transport_site_id = explode("_",$receipe_id);
                                    $receipe_id = 0;
                                    $order_detail_add->order_recipe_type = 1;
                                    $transport_order_site_status = isset($this->request->data['transport_order_site_status']) ? $this->request->getData('transport_order_site_status')  : array() ;
                                    
                                    if(array_key_exists($transport_site_id[2],$transport_order_site_status)){
                                        
                                        $order_detail_add->order_site_status = 1;

                                    }
                                    $order_detail_add->order_site_id = $transport_site_id[2];
                                }*/
                                //EOC multi site 

                                $order_detail_add->recipe_id = (int)$receipe_id;
                                
                                //$order_detail_add->recipe_site_id = $recipeSiteid;
                                $order_detail_add->note = $note_id[$recipe_start];
                                for ($s = 1; $s <= 25; $s++) {
                                    $slot = "slot" . $s;
                                    $slot_value = "s" . $s;
                                    $slot_array = $this->request->getData($slot);

                                    if (!empty($slot_array) && !empty($slot_array[$i]) && !empty($slot_array[$i][$k])) {
                                        $order_detail_add->$slot_value = 1;
                                    } else {
                                        $order_detail_add->$slot_value = 0;
                                    }
                                }
                              // echo "<pre>"; print_r($order_detail_add); exit;
                                $order_detail_save = $this->CostCalculatorDetails->save($order_detail_add);
                                //$this->saveDependentRecipes($order_detail_save->id);
                                $recipe_start++;
                            }
                        }
                    }
//                    $this->orderProcessingCompleteDate($last_order->id);
                    //$this->updateWaferProcessingCost($last_order->id);
                    $modelArray = array('CostCalculatorLotDetails', 'CostCalculatorDetails');
                    $historyData = $this->History->fetchHistoryData('CostCalculator', $calc->id, 'id', $modelArray);
                    if ($historyData) {
                        $this->History->saveHistoryDatas($calc->id, $historyData,'CostCalculatorHistory','cost_calculator_id','cost_calculator_lot_details','cost_calculator_details',
                        '','CostCalculatorLotDetailHistory','CostCalculatorDetailHistory','','cost_calculator_lot_details_id');
                    }
                    
                }
            }
            else {
               // die("pppp");
                
                 
                  if(isset($this->request->data['detailAdd'])) {
                    $order_lot_detail = $this->CostCalculatorLotDetails->newEntity();
                    $order_lot_detail_add = $this->CostCalculatorLotDetails->patchEntity($order_lot_detail, $this->request->getData());
                    $order_lot_detail_add->cost_calculator_id = $calcId;
                    $order_lot_detail_add->lot_id = "Lot-1";
                    $order_lot_detail_add->updated = 1;
                    $order_detail = $this->CostCalculatorLotDetails->save($order_lot_detail_add);
                    $order_detail_id = $order_detail->id;                    
                      $rr = $this->request->data['detailAdd'];
                        foreach($rr['tool_id'] as $k => $v) {
                            $order_detail = $this->CostCalculatorDetails->newEntity();
                            $order_detail_add = $this->CostCalculatorDetails->patchEntity($order_detail, $this->request->getData());
                            $order_detail_add->cost_calculator_id = $calcId;
                            $order_detail_add->cost_calculator_lot_details_id = $order_detail_id;
                            $order_detail_add->tool_id = $v;
                            $order_detail_add->tool_cost = $rr['toolcost'][$k];
                            $order_detail_add->tool_site_id = $rr['tool_site_id'][$k];
                            $order_detail_save = $this->CostCalculatorDetails->save($order_detail_add);
                        } 
                }
                 $modelArray = array('CostCalculatorLotDetails', 'CostCalculatorDetails');
                    $historyData = $this->History->fetchHistoryData('CostCalculator', $calc->id, 'id', $modelArray);
                    if ($historyData) {
                        $this->History->saveHistoryDatas($calc->id, $historyData,'CostCalculatorHistory','cost_calculator_id','cost_calculator_lot_details','cost_calculator_details',
                        '','CostCalculatorLotDetailHistory','CostCalculatorDetailHistory','','cost_calculator_lot_details_id');
                    }

            }
                if(isset($this->request->data['create_order'])) {
                    return $this->redirect(['controller'=>'Orders','action' => 'add',$calcId,'cost_calculator' ]);
                }



                $this->Flash->success(__('The cost calculator has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The cost calculator could not be saved. Please, try again.'));
        }
        $this->loadModel('ProcessType');
        $this->loadModel('ProcessParameters');
        $this->loadModel('RecipeParameters');
        $this->loadModel('Recipes');
        // $processTypes = $this->ProcessType->find('all')->contain(['ProcessParameters', 'ProcessParameters.ProcessParameterValues'])->where(['status' => 0,'organization' => $current_user['business_unit']])->order(['process_type'])->hydrate(false)->toArray();
        // $processTypes = $this->ProcessType->find('all')->contain(['ProcessParameters', 'ProcessParameters.ProcessParameterValues'])->where(['status' => 0])->order(['process_type'])->hydrate(false)->toArray();
        $japanids = implode(',',$japan_id);
        $processTypes = $this->ProcessType->find('all')->contain(['ProcessParameters' => function($q) {
                        return $q->order(['id' => 'asc']);
                    }, 'ProcessParameters.ProcessParameterValues' => function($q) {
                        return $q->contain([
                            'SynonymValues' => function($q){
                                return $q->select([
                                    'id',
                                    'synonym_id',
                                    'parameter_values_id',
                                    'synonym_name',
                                    'syn'=>'Synonyms.name'
                                ])->contain([
                                    'Synonyms'
                                ]);
                            }
                            ])->where(['ProcessParameterValues.status IN' => [0,3]]);
                    }])->where(['ProcessType.status' => 0])->order(['process_type'])->hydrate(false)->toArray();
                $recipeOptionList = '';
                if (!empty($processTypes)) {
                    foreach ($processTypes as $k => $processType) {
                    //    $resulthexid = $this->RecipeParameters->find('list', ['keyField' => 'toolid', 'valueField' => 'hexid'])->select(['toolid' => 'Tools.id', 'hexid' => 'Tools.hex_id'])->where(['RecipeParameters.process_type_id' => $processType['id'], 'Recipes.status' => 0, 'Tools.status' => 0])->contain(['Recipes.Tools'])->group(['hexid'])->hydrate(false)->toArray();

                        //$resulthexid = $this->Recipes->find('list', ['keyField' => 'toolid', 'valueField' => 'hexid'])->select(['toolid' => 'Tools.id', 'hexid' => 'Tools.hex_id'])->where(['Recipes.recipe_process_type' => $processType['id'], 'Recipes.status' => 0, 'Tools.status' => 0,'Recipes.site_id NOT IN' => $japanids])->contain(['Tools'])->group(['toolid'])->order(['hexid'])->hydrate(false)->toArray();
                        //$resulthexid = $this->Recipes->find('list', ['keyField' => 'toolid', 'valueField' => 'hexid'])->select(['toolid' => 'Tools.id', 'hexid' => 'Tools.hex_id'])->where(['Recipes.recipe_process_type' => $processType['id'], 'Recipes.status' => 0, 'Tools.status' => 0])->contain(['Tools'])->group(['toolid'])->order(['hexid'])->hydrate(false)->toArray();

                        $resulthexid = $this->Recipes->find()
                            ->select(['toolid' => 'Tools.id', 'hexid' => 'Tools.hex_id'])
                            ->where([
                                'Recipes.recipe_process_type' => $processType['id'],
                                'Recipes.status' => 0,
                                'Tools.status' => 0
                            ])
                            ->contain(['Tools'])
                            ->group(['toolid'])
                            ->orderAsc('hexid')
                            ->enableHydration(false)
                            ->combine('toolid', 'hexid')
                            ->toArray();



                    //    $resulttoolname = $this->RecipeParameters->find('list', ['keyField' => 'toolid', 'valueField' => 'tool_name'])->select(['toolid' => 'Tools.id', 'tool_name' => 'Tools.tool_name'])->where(['RecipeParameters.process_type_id' => $processType['id'], 'Recipes.status' => 0, 'Tools.status' => 0])->contain(['Recipes.Tools'])->group(['tool_name'])->hydrate(false)->toArray();
                        //$resulttoolname = $this->Recipes->find('list', ['keyField' => 'toolid', 'valueField' => 'tool_name'])->select(['toolid' => 'Tools.id', 'tool_name' => 'Tools.tool_name'])->where(['Recipes.recipe_process_type' => $processType['id'], 'Recipes.status' => 0, 'Tools.status' => 0,'Recipes.site_id IN' => $japan_id])->contain(['Tools'])->group(['toolid'])->order(['tool_name'])->hydrate(false)->toArray();
                        
                        $resulttoolname = $this->Recipes->find('list', [
                            'keyField' => 'toolid',
                            'valueField' => 'tool_name'
                        ])
                        ->select([
                            'toolid' => 'Tools.id', 
                            'tool_name' => 'Tools.tool_name'
                        ])
                        ->contain([
                            'Tools'
                        ])
                        ->where([
                            'Recipes.recipe_process_type' => $processType['id'], 
                            'Recipes.status' => 0, 
                            'Tools.status' => 0,
                            'Recipes.site_id IN' => $japan_id
                        ])
                        ->group([
                            'toolid'
                        ])
                        ->order([
                            'tool_name'
                        ])
                        ->enableHydration(false)
                        ->toArray();
                    
                        
                        $recipesLogicalRecipes = $this->Recipes->find('list', ['keyField' => 'id', 'valueField' => 'recipeid'])->select(['recipeid' => 'id', 'recipeid' => 'recipeid'])->where(['recipe_process_type' => $processType['id'], 'Recipes.status' => 0,'Recipes.site_id IN' => $japan_id])->hydrate(false)->toArray();
                    //    print_r($resulttoolname); die();
                        //pr($result);
                        //$resulthexid = $this->Recipes->find('list', ['keyField' => 'toolid', 'valueField' => 'hexid'])->select(['toolid' => 'Tools.id','hexid' => 'Tools.hex_id'])->where(['Recipes.recipe_process_type' => $processType['id'], 'Recipes.status' => 0, 'Tools.status' => 0])->group(['hexid'])->contain(['Tools'])->hydrate(false)->toArray();
                        //pr($resulthexid);
                        $processTypes[$k]['resulthexid'] = $resulthexid;
                        $processTypes[$k]['resulttoolname'] = $resulttoolname;
                        $processTypes[$k]['recipesLogicalRecipes'] = $recipesLogicalRecipes;
                    }


                    //$result = $this->RecipeParameters->find()->select(['RecipeParameters.recipe_id'])->where(['RecipeParameters.process_type_id' => $processTypes[0]['id'], 'Recipes.status' => 0])->contain(['Recipes'])->hydrate(false)->toArray();
                    //$result = $this->Recipes->find()->select(['recipe_id' => 'id'])->where(['recipe_process_type' => $processTypes[0]['id'], 'status' => 0])->hydrate(false)->toArray();

                    $result = $this->Recipes->find()
                    ->select(['recipe_id' => 'id'])
                    ->where([
                        'recipe_process_type' => $processTypes[0]['id'],
                        'status' => 0
                    ])
                    ->disableHydration() // disables entity hydration for performance optimization
                    ->toArray();
                

                    //pr($this->RecipeParameters->find()->where(['RecipeParameters.process_type_id' => $processTypes[0]['id'],'recipe_type' => 0, 'Recipes.status' => 0])->contain(['Recipes'])->hydrate(false)->toArray());
                    //pr($result);
                    if (!empty($result)) {
                        foreach ($result as $value) {
                            $recipeArray[] = $value['recipe_id'];
                        }
                        $recipeOptionList = $this->getRecipeHtmlList($recipeArray);
                    }
                }
        $condition['status !='] = 'cancelled_order';
        $user_main_role_id = $this->request->session()->read('user_main_role_id');

        if ($user_main_role_id == 3) { // Internal Registrant
            $condition['created_by'] = $current_user['id'];
        }
        
        //$allOrder = $this->Orders->find('list', ['valueField' => 'request_id'])->where($condition)->order(['Orders.request_id' => 'asc'])->toArray();
        
        $allOrder = $this->Orders->find()
        ->select(['id', 'request_id'])
        ->where($condition)
        ->orderAsc('request_id')
        ->combine('id', 'request_id')
        ->toArray();



        if (empty($allOrder)) {
            $allOrder = '';
        }
        $cost_calculator_page = "add";
        // $allSites = $this->Sites->find()->select(['site_id' => 'id','site_name','currency_symbol'])->where(['status' => 0])->hydrate(false)->toArray();

        $allSites = $this->Sites
        ->find()
        ->select(['site_id' => 'id', 'site_name', 'currency_symbol'])
        ->where(['status' => 0])
        ->disableHydration()
        ->toArray();



        $this->set(compact('costCalculator','allSites','siteForWafers','site_wafer_type','allOrder','selectedSites','orderidmergeview','site_url','layout','processTypes','japanids','selectedSitesUser','sitesData','hexids','cost_calculator_page','japan_id'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Cost Calculator id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $costCalculator = $this->CostCalculator->get($id, [
            'contain' => ['WaferTypes']
        ]);
        $this->loadModel('Sites');
        $this->loadModel('WaferTypes');
        $this->loadModel('BusinessUnits');
        $this->loadModel('Orders');
        $this->loadModel('CostCalculatorDetails');
        $this->loadModel('CostCalculatorLotDetails');
        $this->loadModel('Recipes');
        $this->loadModel('Users');
        $this->loadModel('Tools');
        $this->loadModel('CostCalculatorHistory');
        $site_url = Configure::read('site_url');
        $japan_id = Configure::read('japan_id');
        $orderidmergeview = '';
        $layout = "cost_calculator";
        $current_user = $this->Auth->user();
        $user_main_role_id = $this->request->session()->read('user_main_role_id');

        $userRole = $user_main_role_id;

        $userid = $this->Auth->user('id');
        $siteForWafers = $this->selectSite();
        $selectedSites = $costCalculator['site_id'];
        $businessUnitId = $this->Auth->user('business_unit');
        $sites = $this->BusinessUnits->find()->select(['Sites.id', 'BusinessUnits.project_code_required'])->contain(['Sites'])->where(['BusinessUnits.id' => $businessUnitId])->hydrate(false)->first();
        if ($costCalculator['wafer_provided_by'] != 0)
        {
            $this->loadModel('WaferTypes');
            $site_wafer_type =  $this->WaferTypes->find('list', ['keyField' => 'id', 'valueField' => function ($row) {
                        return $row['wafer_type'] . ' / ' . $row['waferid'];
                    }])->where(['status' => 0, 'site_id' => $costCalculator['wafer_provided_by']])->order(['WaferTypes.wafer_type' => 'asc'])->hydrate(false)->toArray();
        }
        $sitesData = $this->Sites->find('list', ['keyField' => 'id', 'valueField' => 'site_name'])->where(['status' => 0])->hydrate(false)->toArray();
        $cost_calculator_history = $this->CostCalculatorHistory->find()->where(['cost_calculator_id' => $id])->order(['id' => 'DESC'])->hydrate(false)->toArray();
        //$hexids = $this->Tools->find('all')->select(['hex_id','id','cost','tool_name','site_id'])->where(['site_id'=> $selectedSites,'status !=' => 2])->hydrate(false)->toArray();
        $hexids = $this->Tools->find('all')->select(['hex_id','id','cost','tool_name','site_id'])->where(['status !=' => 2])->order(['hex_id' => 'ASC'])->hydrate(false)->toArray();
         //$hexids = $this->Tools->find('all')->select(['hex_id','id','cost','tool_name','site_id'])->where(['status !=' => 2])->hydrate(false)->toArray();
        // echo "<pre>"; print_r($hexids); exit;

        if ($this->request->is(['patch', 'post', 'put'])) {
          // echo "<pre>"; print_r($this->request->getData()); exit;

            $lot_counts = $this->getCountFieldCount($this->request->data, 'note');
            $costCalculator = $this->CostCalculator->patchEntity($costCalculator, $this->request->getData());

            $wafer_counts = 0;
                for ($sl = 1; $sl <= 25; $sl++) {
                //  $slots = "enabledslots" . $sl;
                    $slots = "slot" . $sl;
                    $checkslot = $this->request->getData($slots);
                    if (isset($checkslot) && !empty($checkslot)) {
                        for ($lc = 1; $lc <= $lot_counts; $lc++) {
                            if (!empty($checkslot[$lc]) && isset($checkslot[$lc])) {
                                $wafer_counts++;
                            }
                        }
                    }
                }
            $checkrecipe = $this->request->getData();
                $is_wafer_required = 0;
                for ($rs = 1; $rs <= $lot_counts; $rs++) {
                    if (!empty($checkrecipe["recipe" . $rs])) {
                        $total_rec = count($checkrecipe["recipe" . $rs]);
                        if ($total_rec > 0) {
                            for ($rcs = 0; $rcs < $total_rec; $rcs++) {
                                if ($checkrecipe["recipe" . $rs][$rcs] != 0) {
                                    $recipe = $this->Recipes->find()->where(['id' => (int)$checkrecipe["recipe" . $rs][$rcs]])->hydrate(false)->first();
                                    if (!empty($recipe['is_wafer']) && $recipe['is_wafer'] == 1) {
                                        $is_wafer_required = 1;
                                    }
                                }
                            }
                        }
                    }
                }
                if ($is_wafer_required == 1) {
                    $wafer_counts++;
                }

                $costCalculator->wafer_count = $wafer_counts;
                $wafer_type = $costCalculator->wafer_id;
                $wafer_provided_by = $costCalculator->wafer_provided_by;
                if ($wafer_provided_by != 0) {
                    $costCalculator->wafer_cost = $this->getWaferCost($this->request->getData('wafer_provided_by'));
                
                    if ($wafer_type != $this->request->getData('wafer_type')) {
                        $costCalculator->wafer_cost = $this->getWaferCost($this->request->getData('wafer_type'));
                    }
                
                    if (!empty($this->request->getData('wafer_type'))) {
                        $costCalculator->wafer_id = $this->request->getData('wafer_type');
                        $costCalculator->wafer_cost = $this->getWaferCost($this->request->getData('wafer_type'));
                    }  
                }
                else {
                    $costCalculator->wafer_cost=0;
                    $costCalculator->wafer_id=0;

                }  
                if (!empty($this->request->getData('file'))){
                    if($costCalculator->recipe_file != $this->request->getData('file')) {
                    $costCalculator->recipe_file = $this->request->getData('uploaded_files');
                    }
                    
                }
                if (!empty($this->request->getData('existing_flow'))){ 
                    $costCalculator->order_id = $this->request->getData('existing_flow');
                }  
                $type = ($this->request->getData('cost_radio_btn') == "recipe") ? 0 : 1;
                $costCalculator->html_type = $type;
                $calc_update = $this->CostCalculator->save($costCalculator);
            if ($calc_update) {

                if(!empty($id)) {
                    $this->loadModel('CostCalculatorLotDetails');
                        $this->loadModel('WaferDetails');
                        $this->loadModel('CostCalculatorDetails');
                        $this->loadModel('Recipes');
                        
                        $this->CostCalculatorLotDetails->deleteAll(['cost_calculator_id' => $id]);
                        //$this->WaferDetails->deleteAll(['cost_calculator_id' => $id]);
                        $this->CostCalculatorDetails->deleteAll(['cost_calculator_id' => $id]);

                        $orderid = $id;
                        if($this->request->getData('cost_radio_btn') == "recipe"){
                        $lot_count = $lot_counts;
                         if ($lot_count > 0) {
                             for ($i = 1; $i <= $lot_count; $i++) {

                                $order_lot_detail = $this->CostCalculatorLotDetails->newEntity();
                                $order_lot_detail_add = $this->CostCalculatorLotDetails->patchEntity($order_lot_detail, $this->request->getData());
                                $order_lot_detail_add->cost_calculator_id = $orderid;
                                $order_lot_detail_add->lot_id = "Lot-" . $i;
                                $order_lot_detail_add->updated = 1;
                                for ($j = 1; $j <= 25; $j++) {
                                    if (isset($this->request->data['enabledslots' . $j])) {
                                        $slotenabled = $this->request->data['enabledslots' . $j];
                                        $slotenabled_value = isset($slotenabled[$i]) ? 1 : 0;
                                        $column = "es" . $j;
                                        $order_lot_detail_add->$column = $slotenabled_value;
                                    }
                                }
                                 
                                $order_detail = $this->CostCalculatorLotDetails->save($order_lot_detail_add);

                                $order_detail_id = $order_detail->id;
                                /*if (!empty($order_detail_id)) {
                                    $wafer_detail = $this->WaferDetails->newEntity();
                                    $wafer_detail_add = $this->WaferDetails->patchEntity($wafer_detail, $this->request->getData());
                                    $wafer_detail_add->cost_calculator_id = $orderid;
                                    $wafer_detail_add->order_lot_details_id = $order_detail_id;
                                    for ($j = 1; $j <= 25; $j++) {

                                        $data = $order_update['wafer' . $j];

                                        $wafer_value = isset($data[$i - 1]) ? $data[$i - 1] : "";
                                        //echo $wafer_value; die;
                                        $col = "w" . $j;
                                        $wafer_detail_add->$col = $wafer_value;
                                    }
                                    $wafer_details = $this->WaferDetails->save($wafer_detail_add);
                                }*/


                                $lot_recipe_count = count($calc_update['recipe' . $i]);
                                if ($lot_recipe_count > 0) {
                                    $recipe_start = 0;

                                    for ($k = 1; $k <= $lot_recipe_count; $k++) {

                                        $recipe_id = $calc_update['recipe' . $i];
                                        $note_id = $calc_update['note' . $i];
                                        $toolcost = $this->request->getData('tool_cost' . $i);
                                        $order_detail = $this->CostCalculatorDetails->newEntity();
                                        $order_detail_add = $this->CostCalculatorDetails->patchEntity($order_detail, $this->request->getData());
                                        $order_detail_add->cost_calculator_lot_details_id = $order_detail_id;
                                        $order_detail_add->cost_calculator_id = $orderid;
                                        if (!empty($toolcost[$recipe_start])) {
                                            $order_detail_add->tool_cost = $toolcost[$recipe_start];
                                        } else {
                                            $order_detail_add->tool_cost = 0;
                                            /*
                                             * This code for condition if tool cost  accidentally updated 0

                                              if (($recipe_id[$recipe_start] != 0) && !empty($recipe_id[$recipe_start])) {
                                              $recipe = $this->Recipes->get($recipe_id[$recipe_start]);
                                              if (!empty($recipe->tool_id)) {
                                              //$tool = $this->Tools->get($recipe->tool_id);
                                              $order_detail_add->tool_cost = $this->getRecipeCostWithDependent($recipe->id); //$tool->cost;
                                              } else {
                                              $order_detail_add->tool_cost = 0;
                                              }
                                              } else {
                                              $order_detail_add->tool_cost = 0;
                                              }
                                             *
                                             */
                                        }
                                        // edit
                                        //Work Here Nitesh
                                        if (empty($recipe_id[$recipe_start]) && !empty($note_id[$recipe_start])) {


                                            $Recipes = $this->Recipes->newEntity();
                                            $Recipes->recipe_name = '';
                                            $Recipes->business_unit_id = $this->Auth->user("business_unit");
                                            $Recipes->department_id = $this->Auth->user("department");
                                            $Recipes->status = 3;
                                            $Recipes->recipe_type = 2;
                                            $Recipes->site_id = $sites['site']['id'];
                                            //$Recipes->recipe_note = $this->request->data("userNote");
                                            $Recipes->recipe_process_type = (isset($this->request->data['process_parameter'])) ? $this->request->data['process_parameter'] : 0;
                                            $Recipes->created_by = $this->Auth->user("id");
                                            $Recipes->created = date("Y-m-d H:i:s");
                                            $this->Recipes->save($Recipes);
                                            $receipe_id = $Recipes->id;
                                            $modelArray = array('RecipeParameters', 'RecipeParameterValues', 'RecipeDependentIds');
                                            $historyData = $this->History->fetchHistoryData('Recipes', $receipe_id, 'id', $modelArray);
                                            if ($historyData) {
                                                $this->History->saveHistoryDatas($receipe_id, $historyData, 'RecipeHistory', 'recipe_id', 'recipe_parameters', 'recipe_parameter_values', 'recipe_dependent_ids', 'RecipeParameterHistory', 'RecipeParameterValueHistory', 'RecipeDependentIdHistory');
                                            }
                                            // if($receipe_id){
                                            // $result['receipe_name'] = '';
                                            // $result['id'] = $receipe_id;
                                            //  $result['userNote'] = $this->request->data("userNote");
                                            //   echo json_encode($result);
                                            // }
                                        } else {
                                            $receipe_id = $recipe_id[$recipe_start];
                                        }

                                        // //BOC multi site 
                                        // $order_detail_add->order_site_id = null;
                                        // $order_detail_add->order_site_status = null;
                                        // if(strpos($receipe_id, 'transport_site') !== false){
                                        //     $transport_site_id = explode("_",$receipe_id);
                                        //     $receipe_id = 0;
                                        //     $order_detail_add->order_recipe_type = 1;
                                        //     $transport_order_site_status = isset($this->request->data['transport_order_site_status']) ? $this->request->getData('transport_order_site_status')  : array() ;
                                        //     if(array_key_exists($transport_site_id[2],$transport_order_site_status)){   
                                        //         $order_detail_add->order_site_status = 1;
                                        //     }
                                        //     $order_detail_add->order_site_id = $transport_site_id[2];
                                        // }
                                        //EOD multi site

                                        $order_detail_add->recipe_id = (int)$receipe_id;
                                        $order_detail_add->note = $note_id[$recipe_start];
                                        for ($s = 1; $s <= 25; $s++) {
                                            $slot = "slot" . $s;
                                            $slot_value = "s" . $s;

                                            $slot_array = $calc_update[$slot];

                                            if (!empty($slot_array) && !empty($slot_array[$i]) && !empty($slot_array[$i][$k])) {
                                                $order_detail_add->$slot_value = 1;
                                            } else {
                                                $order_detail_add->$slot_value = 0;
                                            }
                                        }
                                     $order_detail_save = $this->CostCalculatorDetails->save($order_detail_add);
                                     //$this->saveDependentRecipes($order_detail_save->id);
                                        $recipe_start++;
                                    }
                                }
                            }
                            //$this->updateWaferProcessingCost($id);
                         }
                         $modelArray = array('CostCalculatorLotDetails', 'CostCalculatorDetails');
                        $historyData = $this->History->fetchHistoryData('CostCalculator', $id, 'id', $modelArray);
                        if ($historyData) {
                            $this->History->saveHistoryDatas($id, $historyData,'CostCalculatorHistory','cost_calculator_id','cost_calculator_lot_details','cost_calculator_details',
                            '','CostCalculatorLotDetailHistory','CostCalculatorDetailHistory','','cost_calculator_lot_details_id');
                        }
                    }
                    else {
                        if(isset($this->request->data['detail'])) {
                        $order_lot_detail = $this->CostCalculatorLotDetails->newEntity();
                        $order_lot_detail_add = $this->CostCalculatorLotDetails->patchEntity($order_lot_detail, $this->request->getData());
                        $order_lot_detail_add->cost_calculator_id = $orderid;
                        $order_lot_detail_add->lot_id = "Lot-1";
                        $order_lot_detail_add->updated = 1;
                        $order_detail = $this->CostCalculatorLotDetails->save($order_lot_detail_add);
                        $order_detail_id = $order_detail->id;                    
                        $rr = ($this->request->data['page_type'] == "detail_add") ? $this->request->data['detailAdd'] : $this->request->data['detail'];
                        if($this->request->data['page_type']) {
                            $lastKey = count($this->request->data['detailAdd']['tool_id']) - 1;
                            unset($rr['tool_id'][$lastKey]);
                        }
                        foreach($rr['tool_id'] as $k => $v) {
                                $order_detail = $this->CostCalculatorDetails->newEntity();
                                $order_detail_add = $this->CostCalculatorDetails->patchEntity($order_detail, $this->request->getData());
                                $order_detail_add->cost_calculator_id = $orderid;
                                $order_detail_add->cost_calculator_lot_details_id = $order_detail_id;
                                $order_detail_add->tool_id = $v;
                                $order_detail_add->tool_cost = $rr['toolcost'][$k];
                                $order_detail_add->tool_site_id = $rr['tool_site_id'][$k];
                                $order_detail_save = $this->CostCalculatorDetails->save($order_detail_add);
                            } 
                        }
                        if(isset($this->request->data['detailEdit']) ||  isset($this->request->data['detailAdd'])) {
                        $order_lot_detail = $this->CostCalculatorLotDetails->newEntity();
                        $order_lot_detail_add = $this->CostCalculatorLotDetails->patchEntity($order_lot_detail, $this->request->getData());
                        $order_lot_detail_add->cost_calculator_id = $orderid;
                        $order_lot_detail_add->lot_id = "Lot-1";
                        $order_lot_detail_add->updated = 1;
                        $order_detail = $this->CostCalculatorLotDetails->save($order_lot_detail_add);
                        $order_detail_id = $order_detail->id; 
                        //$rr = ($this->request->data['page_type'] == "detail_add") ? $this->request->data['detailAdd'] : $this->request->data['detailEdit'];;                   
                        $rr = isset($this->request->data['detailAdd']) ? $this->request->data['detailAdd'] : $this->request->data['detailEdit'];
                        //$lastKey = count($this->request->data['detailEdit']['tool_id']) - 1;
                        //unset($rr['tool_id'][0]); unset($rr['tool_id'][$lastKey]);
                        foreach($rr['tool_id'] as $k => $v) {
                                //if($v != null) {
                                $order_detail = $this->CostCalculatorDetails->newEntity();
                                $order_detail_add = $this->CostCalculatorDetails->patchEntity($order_detail, $this->request->getData());
                                $order_detail_add->cost_calculator_id = $orderid;
                                $order_detail_add->cost_calculator_lot_details_id = $order_detail_id;
                                $order_detail_add->tool_id = $v;
                                $order_detail_add->tool_cost = $rr['toolcost'][$k];
                                $order_detail_add->tool_site_id = $rr['tool_site_id'][$k];
                                $order_detail_save = $this->CostCalculatorDetails->save($order_detail_add);
                                //}
                            } 
                        }
                        $modelArray = array('CostCalculatorLotDetails', 'CostCalculatorDetails');
                        $historyData = $this->History->fetchHistoryData('CostCalculator', $orderid, 'id', $modelArray);
                        if ($historyData) {
                            $this->History->saveHistoryDatas($orderid, $historyData,'CostCalculatorHistory','cost_calculator_id','cost_calculator_lot_details','cost_calculator_details',
                            '','CostCalculatorLotDetailHistory','CostCalculatorDetailHistory','','cost_calculator_lot_details_id');
                        }
                    }

                }
                $this->Flash->success(__('The cost calculator has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The cost calculator could not be saved. Please, try again.'));
        }

        $order_lots = $this->CostCalculatorLotDetails->find()->where(['cost_calculator_id' => $id])->order(['id'])->hydrate(false)->toArray();
        //pr($order_lots);
        $lot_count = $order_lots;

        $this->loadModel('WaferDetails');
        //$wafer_details = $this->WaferDetails->find()->where(['cost_calculator_id' => $id])->order(['id'])->hydrate(false)->toArray();


       
        //$order_details = $this->OrderDetails->find('all', ['contain' => ['RecipesLeft' => function($q){ return $q->contain(['Tools']);}]])->where(['order_id' => $id, 'dependent_id' => 0])->order(['OrderDetails.id'])->hydrate(false)->toArray();

        $order_details = $this->CostCalculatorDetails->find('all', ['contain' => ['RecipesLeft', 'RecipesLeft.ToolsLeft']])->where(['cost_calculator_id' => $id])->order(['CostCalculatorDetails.id'])->hydrate(false)->toArray();
        $return_data = '';
        $return_data = $this->updateOrderEnableDisableWafers($id, $order_lots, $order_details);

        if ($return_data) {
            $order_lots = $this->CostCalculatorLotDetails->find()->where(['cost_calculator_id' => $id])->order(['id'])->hydrate(false)->toArray();
            $lot_count = $order_lots;
            $order_details = $this->CostCalculatorDetails->find('all', ['contain' => ['Tools','RecipesLeft', 'RecipesLeft.ToolsLeft']])->where(['cost_calculator_id' => $id])->order(['CostCalculatorDetails.id'])->hydrate(false)->toArray();
        }
        /** cost work */ 
        $site_processingcost = $this->CostCalculatorDetails->find()->select(['CostCalculatorDetails.id','processingcost' => 'SUM(CONCAT(`s1`+`s2`+`s3`+`s4`+`s5`+`s6`+`s7`+`s8`+`s9`+`s10`+`s11`+`s12`+`s13`+`s14`+`s15`+`s16`+`s17`+`s18`+`s19`+`s20`+`s21`+`s22`+`s23`+`s24`+`s25`) * (`tool_cost`))'])->contain(['RecipesLeft','RecipesLeft.Sites'  => function($q){ return $q->select(['site_name' => 'site_name','site_id' => "Sites.id",'currency_symbol'=>'currency_symbol']);}])->where(['cost_calculator_id' => $id])->group(['RecipesLeft.site_id'])->order(['CostCalculatorDetails.id'])->hydrate(false)->toArray();
        //$order_recipe_site = $this->CostCalculatorDetails->find()->select(['CostCalculatorDetails.id'])->contain(['RecipesLeft','RecipesLeft.Sites' => function($q){ return $q->select(['site_name' => 'site_name']);}])->where(['order_id' => $id])->group(['RecipesLeft.site_id'])->order(['CostCalculatorDetails.id'])->hydrate(false)->toArray();
        $allSites = $this->Sites->find()->select(['site_id' => 'id','site_name','currency_symbol'])->where(['status' => 0])->hydrate(false)->toArray();
        $allSiteWithCost = array();
        foreach($allSites as $allSite){
            if(!empty($site_processingcost)){
                foreach($site_processingcost as $site_processing){
                    if($site_processing['site_id'] == $allSite['site_id']){
                        $allSiteWithCost[$site_processing['site_id']] = $site_processing;
                    }else{
                        if(!isset($allSiteWithCost[$allSite['site_id']])){
                            $allSiteWithCost[$allSite['site_id']] = $allSite;
                        }
                    }
                }
            }else{
                $allSiteWithCost[$allSite['site_id']] = $allSite;
            }
            
        }
        $site_processingcost = $allSiteWithCost;
        /** // cost work */
        $this->loadModel('ProcessType');
        $this->loadModel('ProcessParameters');
        $this->loadModel('RecipeParameters');
        $this->loadModel('Recipes');
        // $processTypes = $this->ProcessType->find('all')->contain(['ProcessParameters', 'ProcessParameters.ProcessParameterValues'])->where(['status' => 0,'organization' => $current_user['business_unit']])->order(['process_type'])->hydrate(false)->toArray();
        // $processTypes = $this->ProcessType->find('all')->contain(['ProcessParameters', 'ProcessParameters.ProcessParameterValues'])->where(['status' => 0])->order(['process_type'])->hydrate(false)->toArray();
        $japanids = implode(',',$japan_id);
        $processTypes = $this->ProcessType->find('all')->contain(['ProcessParameters' => function($q) {
                        return $q->order(['id' => 'asc']);
                    }, 'ProcessParameters.ProcessParameterValues' => function($q) {
                        return $q->contain([
                            'SynonymValues' => function($q){
                                return $q->select([
                                    'id',
                                    'synonym_id',
                                    'parameter_values_id',
                                    'synonym_name',
                                    'syn'=>'Synonyms.name'
                                ])->contain([
                                    'Synonyms'
                                ]);
                            }
                            ])->where(['ProcessParameterValues.status IN' => [0,3]]);
                    }])->where(['ProcessType.status' => 0])->order(['process_type'])->hydrate(false)->toArray();
                $recipeOptionList = '';
                if (!empty($processTypes)) {
                    foreach ($processTypes as $k => $processType) {
                    //    $resulthexid = $this->RecipeParameters->find('list', ['keyField' => 'toolid', 'valueField' => 'hexid'])->select(['toolid' => 'Tools.id', 'hexid' => 'Tools.hex_id'])->where(['RecipeParameters.process_type_id' => $processType['id'], 'Recipes.status' => 0, 'Tools.status' => 0])->contain(['Recipes.Tools'])->group(['hexid'])->hydrate(false)->toArray();

                        //$resulthexid = $this->Recipes->find('list', ['keyField' => 'toolid', 'valueField' => 'hexid'])->select(['toolid' => 'Tools.id', 'hexid' => 'Tools.hex_id'])->where(['Recipes.recipe_process_type' => $processType['id'], 'Recipes.status' => 0, 'Tools.status' => 0,'Recipes.site_id NOT IN' => $japanids])->contain(['Tools'])->group(['toolid'])->order(['hexid'])->hydrate(false)->toArray();
                        $resulthexid = $this->Recipes->find('list', ['keyField' => 'toolid', 'valueField' => 'hexid'])->select(['toolid' => 'Tools.id', 'hexid' => 'Tools.hex_id'])->where(['Recipes.recipe_process_type' => $processType['id'], 'Recipes.status' => 0, 'Tools.status' => 0])->contain(['Tools'])->group(['toolid'])->order(['hexid'])->hydrate(false)->toArray();
                    //    $resulttoolname = $this->RecipeParameters->find('list', ['keyField' => 'toolid', 'valueField' => 'tool_name'])->select(['toolid' => 'Tools.id', 'tool_name' => 'Tools.tool_name'])->where(['RecipeParameters.process_type_id' => $processType['id'], 'Recipes.status' => 0, 'Tools.status' => 0])->contain(['Recipes.Tools'])->group(['tool_name'])->hydrate(false)->toArray();
                        $resulttoolname = $this->Recipes->find('list', ['keyField' => 'toolid', 'valueField' => 'tool_name'])->select(['toolid' => 'Tools.id', 'tool_name' => 'Tools.tool_name'])->where(['Recipes.recipe_process_type' => $processType['id'], 'Recipes.status' => 0, 'Tools.status' => 0,'Recipes.site_id IN' => $japan_id])->contain(['Tools'])->group(['toolid'])->order(['tool_name'])->hydrate(false)->toArray();
                        $recipesLogicalRecipes = $this->Recipes->find('list', ['keyField' => 'id', 'valueField' => 'recipeid'])->select(['recipeid' => 'id', 'recipeid' => 'recipeid'])->where(['recipe_process_type' => $processType['id'], 'Recipes.status' => 0,'Recipes.site_id IN' => $japan_id])->hydrate(false)->toArray();
                    //    print_r($resulttoolname); die();
                        //pr($result);
                        //$resulthexid = $this->Recipes->find('list', ['keyField' => 'toolid', 'valueField' => 'hexid'])->select(['toolid' => 'Tools.id','hexid' => 'Tools.hex_id'])->where(['Recipes.recipe_process_type' => $processType['id'], 'Recipes.status' => 0, 'Tools.status' => 0])->group(['hexid'])->contain(['Tools'])->hydrate(false)->toArray();
                        //pr($resulthexid);
                        $processTypes[$k]['resulthexid'] = $resulthexid;
                        $processTypes[$k]['resulttoolname'] = $resulttoolname;
                        $processTypes[$k]['recipesLogicalRecipes'] = $recipesLogicalRecipes;
                    }


                    //$result = $this->RecipeParameters->find()->select(['RecipeParameters.recipe_id'])->where(['RecipeParameters.process_type_id' => $processTypes[0]['id'], 'Recipes.status' => 0])->contain(['Recipes'])->hydrate(false)->toArray();
                    $result = $this->Recipes->find()->select(['recipe_id' => 'id'])->where(['recipe_process_type' => $processTypes[0]['id'], 'status' => 0])->hydrate(false)->toArray();
                    //pr($this->RecipeParameters->find()->where(['RecipeParameters.process_type_id' => $processTypes[0]['id'],'recipe_type' => 0, 'Recipes.status' => 0])->contain(['Recipes'])->hydrate(false)->toArray());
                    //pr($result);
                    if (!empty($result)) {
                        foreach ($result as $value) {
                            $recipeArray[] = $value['recipe_id'];
                        }
                        $recipeOptionList = $this->getRecipeHtmlList($recipeArray);
                    }
                }
        $condition['status !='] = 'cancelled_order';
        $user_main_role_id = $this->request->session()->read('user_main_role_id');

        if ($user_main_role_id == 3) { // Internal Registrant
            $condition['created_by'] = $current_user['id'];
        }
        $allOrder = $this->Orders->find('list', ['valueField' => 'request_id'])->where($condition)->order(['Orders.request_id' => 'asc'])->toArray();
        if (empty($allOrder)) {
            $allOrder = '';
        }
        $cost_calculator_page = "edit";
        //$selectedSitesUser = (!empty($sites))?$sites['site']['id']:0;
        $selectedSitesUser = $selectedSites;
        $allUsers = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                        return $row['first_name'] . ' ' . $row['last_name'];
                    }])->hydrate(false)->toArray();
        $this->set(compact('costCalculator','siteForWafers','site_wafer_type','allOrder','japanids','processTypes','selectedSites','sitesData','site_url','layout','site_processingcost','lot_count','order_details','selectedSitesUser','cost_calculator_history','allUsers','hexids','orderidmergeview','allSites','cost_calculator_page','japan_id','userRole'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Cost Calculator id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {

        $current_user = $this->Auth->user();
        $userid = $current_user['id'];

        $this->request->allowMethod(['post', 'delete']);
        $costCalculator = $this->CostCalculator->get($id);;
       
        $data['status'] = 1;
        $data['modified_by'] = $userid;
        $data['title'] = $costCalculator->title."_deleted".$id;
        $costCalculator = $this->CostCalculator->patchEntity($costCalculator, $data);
        //if ($this->Synonyms->delete($synonym)) {
        if ($this->CostCalculator->save($costCalculator)) {
            $this->Flash->success(__('The cost has been deleted.'));
        } else {
            $this->Flash->error(__('The cost could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);





        $this->request->allowMethod(['post', 'delete']);
        $costCalculator = $this->CostCalculator->get($id);
        if ($this->CostCalculator->delete($costCalculator)) {
            $this->Flash->success(__('The cost calculator has been deleted.'));
        } else {
            $this->Flash->error(__('The cost calculator could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

        public function getOrdersAllRecipe($current, $history, $lot, $totalprice, $totalprice_history, $id, $type) {
        
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $allRecipes = array();
        if (count($current) > count($history)) {
            foreach ($current as $k => $current_lot) {
                if (!empty($history) && isset($history[$k])) {
                    $allRecipes[$k]['old'] = $history[$k];
                    $allRecipes[$k]['new'] = $current_lot;
                } else {
                    $allRecipes[$k]['new'] = $current_lot;
                }
            }
        } else if (count($current) < count($history)) {
            foreach ($history as $k => $history_lot) {
                if (!empty($current) && isset($current[$k])) {
                    $allRecipes[$k]['old'] = $history_lot;
                    $allRecipes[$k]['new'] = $current[$k];
                } else {
                    $allRecipes[$k]['old'] = $history_lot;
                }
            }
        } else {
            foreach ($history as $k => $history_lot) {
                if (!empty($current) && isset($current[$k])) {
                    $allRecipes[$k]['old'] = $history_lot;
                    $allRecipes[$k]['new'] = $current[$k];
                } else {

                }
            }
        }
        //exit;
        //pr($allRecipes);
        return $recipes = $this->fetechRecipes($allRecipes, $lot, $totalprice, $totalprice_history, $id, $type);
    }

    public function fetechRecipes($recipes, $lot, $totalprice, $totalprice_history, $id, $type) {
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $this->loadModel('CostCalculatorDetails');
        $this->loadModel('CostCalculatorDetailHistory');
        $recipeHtml = '';
        if (!empty($recipes)) {
            //exit;
            $recipe_number = 1;
            foreach ($recipes as $recipe) {
                if (!empty($recipe)) {
                    if (count($recipe) == 2) {
                        if ($type == 'history') {
                            $orderDetails = $this->CostCalculatorDetailHistory->get($recipe['new'], ['contain' => ['RecipesLeft', 'RecipesLeft.ToolsLeft']]);
                        } else {
                            $orderDetails = $this->CostCalculatorDetails->get($recipe['new'], ['contain' => ['RecipesLeft', 'RecipesLeft.ToolsLeft']]);
                        }
                        $orderDetails_history = $this->CostCalculatorDetailHistory->get($recipe['old'], ['contain' => ['RecipesLeft', 'RecipesLeft.ToolsLeft']]);
                        $recipe_type = '';
                        $flag = '';
                       // print_r($orderDetails); exit;
                        if($orderDetails['recipe_id'] == $orderDetails_history['recipe_id'] && $orderDetails['order_site_id'] == $orderDetails_history['order_site_id']) {
                            $orderNote = '';
                         
                            if ($orderDetails_history['note']) {
                                $orderNoteString = '<ul><li>' . $orderDetails_history['note'] . '</li></ul>';
                                $orderNote = '<a data-html="true" type="button" class="recipeNoteClass" data-toggle="popover" data-placement="auto top" data-content="' . $orderNoteString . '">
Check Note
</a>';
                            }

                            if (isset($orderDetails_history['Recipes']['status']) && $orderDetails_history['Recipes']['status'] == 3) {
                                $routeId = $toolName = '';

                                if (!$orderDetails_history['Recipes']['recipe_name']) {
                                    //$recipe_name = $this->Html->link(__($orderDetails_history['note']), ['controller' => 'Recipes', 'action' => 'suggest-note', $orderDetails_history['Recipes']['id'],$orderDetails['order_id']], array('class' => 'suggestedRecipe'));
                                    $recipe_name = '<a href =' . Router::url(['controller' => 'Recipes', 'action' => 'suggest-note'], TRUE) . '/' . $orderDetails_history['Recipes']['id'] . '/' . $orderDetails['order_id'] . ' class="suggestedRecipe">' . $orderDetails_history['note'] . '</a>';
                                } else {
                                    $recipe_name = '<a href =' . Router::url(['controller' => 'Recipes', 'action' => 'suggest'], TRUE) . '/' . $orderDetails_history['Recipes']['id'] . '/' . $orderDetails['order_id'] . ' class="suggestedRecipe">' . $orderDetails_history['Recipes']['recipe_name'] . '</a>';

                                    //$recipe_name = $this->Html->link(__($orderDetails_history['Recipes']['recipe_name']), ['controller' => 'Recipes', 'action' => 'suggest', $orderDetails_history['Recipes']['id'],$orderDetails['order_id']], array('class' => 'suggestedRecipe'));
                                }
                            } else {
                                $routeId = $toolName = '';
                                if (isset($orderDetails_history['Recipes']['recipeid'])) {
                                    $routeId = $orderDetails_history['Recipes']['recipeid'];
                                    $toolName = isset($orderDetails_history['Recipes']['Tools']['hex_id']) ? $orderDetails_history['Recipes']['Tools']['hex_id'] : "";
                                }
                                $recipe_name = htmlentities($orderDetails_history['Recipes']['recipe_name'], null, 'utf-8');
                                $recipe_name = str_replace("&nbsp;", "", $recipe_name);
                            }

                            $recipeNameHtml = '<div class="showDependentClass">' . $recipe_name . '</div>';
                            if(empty($orderDetails_history['order_site_id']))
                            {
                                if (!empty($orderDetails_history['Recipes']['id'])) {
                                    $recipeNameHtmlNew = $recipeNameHtml;
                                } else {
                                    $recipeNameHtmlNew = "Add Recipe";
                                }
                            }
                            else {
                                $recipeNameHtmlNew = $orderDetails_history['site']['site_name'];  
                            }
                         //   print_r($orderDetails_history);
                            $recipeHtml .= '<tr><td width="15%" class="addRecipes "><input type="hidden" name="recipe' . $lot . '[]" class="recipe-input-box" value=' . $orderDetails_history['recipe_id'] . '/>' . $recipeNameHtmlNew . '<input type="hidden" name="note' . $lot . '[]" autocomplete="off" class="note-input-box" value=' . $orderDetails_history['note'] . '/></td>';
                            $totalcheckedrow = 0;
                            $totalcheckedrow_history = 0;
                            for ($i = 1; $i <= 25; $i++) {
                                $checked_history = ($orderDetails_history['s' . $i] == 1) ? "checked" : "";
                                $checked = ($orderDetails['s' . $i] == 1) ? "checked" : "";
                                if ($checked == "checked") {
                                    $totalcheckedrow++;
                                }
                                if ($checked_history == "checked") {
                                    $totalcheckedrow_history++;
                                }
                                if ($checked_history == $checked) {
                                    $recipeHtml .= '<td><label class="custom-check"><input onclick="return false;" class="slotCheckbox" ' . $checked . ' type="checkbox" name="slot' . $i . '[' . $lot . '][' . $recipe_number . ']"/><span></span></label></td>';
                                } else {
                                    $recipeHtml .= '<td class="deletedrow"><label class="custom-check"><input onclick="return false;" class="slotCheckbox" ' . $checked . ' type="checkbox" name="slot' . $i . '[' . $lot . '][' . $recipe_number . ']"/><span></span></label></td>';
                                }
                            }
                            $totalprice += $totalcheckedrow * $orderDetails['tool_cost'];
                            $totalprice_history += $totalcheckedrow_history * $orderDetails_history['tool_cost'];
                            $perlotcost = $totalcheckedrow * $orderDetails['tool_cost'];
                            $perlotcost_history = $totalcheckedrow_history * $orderDetails_history['tool_cost'];

                            $recipeHtml .='<td>' . $toolName . '</td><td>' . $routeId . '</td>';
                            if(empty($orderDetails_history['order_site_id'])) {
                                if ($perlotcost != $perlotcost_history) {
                                    $perLotCost_html = '';
                                    $perLotCost_html .= '<div class="recipe-help-tip"><span>C</span><p>' . $perlotcost_history . '</p></div>';

                                    $recipeHtml .='<td class="deletedrow">' . $perLotCost_html . '<input type="text" class="tool-cost" value="' . $perlotcost . '" readonly size="1"/></td></tr>';
                                } else {
                                    $recipeHtml .='<td><input type="text" class="tool-cost" value="' . $perlotcost . '" readonly size="1"/></td></tr>';
                                }
                            }
                            else {
                                $recipeHtml .='<td></td></tr>';
                            }
                            $recipe_number++; 
                        } else {
                            $orderNote = '';
                            //pr($order_details); die;
                            if ($orderDetails_history['note']) {
                                $orderNoteString = '<ul><li>' . $orderDetails_history['note'] . '</li></ul>';
                                $orderNote = '<a data-html="true" type="button" class="recipeNoteClass" data-toggle="popover" data-placement="auto top" data-content="' . $orderNoteString . '">
Check Note
</a>';
                            }

                            if (isset($orderDetails_history['Recipes']['status']) && $orderDetails_history['Recipes']['status'] == 3) {
                                $routeId = $toolName = '';

                                if (!$orderDetails_history['Recipes']['recipe_name']) {
                                    //$recipe_name = $this->Html->link(__($orderDetails_history['note']), ['controller' => 'Recipes', 'action' => 'suggest-note', $orderDetails_history['Recipes']['id'],$orderDetails['order_id']], array('class' => 'suggestedRecipe'));
                                    $recipe_name = '<a href =' . Router::url(['controller' => 'Recipes', 'action' => 'suggest-note'], TRUE) . '/' . $orderDetails_history['Recipes']['id'] . '/' . $orderDetails['order_id'] . ' class="suggestedRecipe">' . $orderDetails_history['note'] . '</a>';
                                } else {
                                    $recipe_name = '<a href =' . Router::url(['controller' => 'Recipes', 'action' => 'suggest'], TRUE) . '/' . $orderDetails_history['Recipes']['id'] . '/' . $orderDetails['order_id'] . ' class="suggestedRecipe">' . $orderDetails_history['Recipes']['recipe_name'] . '</a>';

                                    //$recipe_name = $this->Html->link(__($orderDetails_history['Recipes']['recipe_name']), ['controller' => 'Recipes', 'action' => 'suggest', $orderDetails_history['Recipes']['id'],$orderDetails['order_id']], array('class' => 'suggestedRecipe'));
                                }
                            } else {
                                $routeId = $toolName = '';
//                                if(isset($orderDetails_history['Recipes']['recipeid']))
//                                {
//                                    $routeId = $orderDetails_history['Recipes']['recipeid'];
//                                    $toolName = isset($orderDetails_history['Recipes']['Tools']['hex_id']) ? $orderDetails_history['Recipes']['Tools']['hex_id'] : "";
//                                }

                                if (isset($orderDetails['Recipes']['recipeid'])) {
                                    $routeId = $orderDetails['Recipes']['recipeid'];
                                    $toolName = isset($orderDetails['Recipes']['Tools']['hex_id']) ? $orderDetails['Recipes']['Tools']['hex_id'] : "";
                                }

                                $recipe_name = htmlentities($orderDetails_history['Recipes']['recipe_name'], null, 'utf-8');
                                $recipe_name = str_replace("&nbsp;", "", $recipe_name);
                            }

                            if (isset($orderDetails['Recipes']['status']) && $orderDetails['Recipes']['status'] == 3) {
                                $routeId_current = $toolName_current = '';

                                if (!$orderDetails['Recipes']['recipe_name']) {
                                    $recipe_name_current = '<a href =' . Router::url(['controller' => 'Recipes', 'action' => 'suggest-note'], TRUE) . '/' . $orderDetails['Recipes']['id'] . '/' . $orderDetails['order_id'] . ' class="suggestedRecipe">' . $orderDetails['note'] . '</a>';
                                    //$recipe_name_current = $this->Html->link(__($orderDetails['note']), ['controller' => 'Recipes', 'action' => 'suggest-note', $orderDetails_history['Recipes']['id'],$orderDetails['order_id']], array('class' => 'suggestedRecipe'));
                                    //$recipe_name_current = 'Under Process';
                                } else {
                                    $recipe_name_current = '<a href =' . Router::url(['controller' => 'Recipes', 'action' => 'suggest'], TRUE) . '/' . $orderDetails['Recipes']['id'] . '/' . $orderDetails['order_id'] . ' class="suggestedRecipe">' . $orderDetails['Recipes']['recipe_name'] . '</a>';
                                    //$recipe_name_current = $this->Html->link(__($orderDetails['Recipes']['recipe_name']), ['controller' => 'Recipes', 'action' => 'suggest', $orderDetails_history['Recipes']['id'],$orderDetails['order_id']], array('class' => 'suggestedRecipe'));
                                    //$recipe_name_current = 'Under Process';
                                }
                            } else {
                                $routeId_current = $toolName_current = '';
                                if (isset($orderDetails['Recipes']['recipeid'])) {
                                    $routeId_current = $orderDetails['Recipes']['recipeid'];
                                    $toolName_current = isset($orderDetails['Recipes']['Tools']['hex_id']) ? $orderDetails['Recipes']['Tools']['hex_id'] : "";
                                }
                                $recipe_name_current = htmlentities($orderDetails['Recipes']['recipe_name'], null, 'utf-8');
                                $recipe_name_current = str_replace("&nbsp;", "", $recipe_name_current);
                            }

                            $recipeNameHtml = '<div class="showDependentClass">' . $recipe_name_current . '</div>';
                            if(empty($orderDetails['order_site_id']))
                            {
                            if (!empty($orderDetails['Recipes']['id'])) {
                                $recipeNameHtmlNew = $recipeNameHtml;
                            } else {
                                $recipeNameHtmlNew = "Add Recipe";
                            }
                        }
                        else {
                            $recipeNameHtmlNew =  $orderDetails['site']['site_name'];  
                        }
                        if(empty($orderDetails_history['order_site_id']))
                            {
                            if (!empty($orderDetails_history['Recipes']['id'])) {
                                $recipe_name = $recipe_name;
                            } else {
                                $recipe_name = "Add Recipe";
                            }
                        } else {
                            $recipe_name =  $orderDetails_history['site']['site_name'];  
                        }
                            $recipe_change_html = '';
                            $recipe_change_html .= '<div class="recipe-help-tip"><span>R</span><p>' . $recipe_name . '</p></div>';

                            $recipeHtml .= '<tr class="rowreplaced"><td width="15%" class="addRecipes">' . $recipe_change_html . '<input type="hidden" name="recipe' . $lot . '[]" class="recipe-input-box" value=' . $orderDetails['recipe_id'] . '/>' . $recipeNameHtmlNew . '<input type="hidden" name="note' . $lot . '[]" autocomplete="off" class="note-input-box" value=' . $orderDetails['note'] . '/></td>';
                            $totalcheckedrow = 0;
                            $totalcheckedrow_history = 0;
                            for ($i = 1; $i <= 25; $i++) {
                                $checked_history = ($orderDetails_history['s' . $i] == 1) ? "checked" : "";
                                $checked = ($orderDetails['s' . $i] == 1) ? "checked" : "";
                                if ($checked == "checked") {
                                    $totalcheckedrow++;
                                }
                                if ($checked_history == "checked") {
                                    $totalcheckedrow_history++;
                                }
                                if ($checked_history == $checked) {
                                    $recipeHtml .= '<td><label class="custom-check"><input onclick="return false;" class="slotCheckbox" ' . $checked . ' type="checkbox" name="slot' . $i . '[' . $lot . '][' . $recipe_number . ']"/><span></span></label></td>';
                                } else {
                                    $recipeHtml .= '<td class="deletedrow"><label class="custom-check"><input onclick="return false;" class="slotCheckbox" ' . $checked . ' type="checkbox" name="slot' . $i . '[' . $lot . '][' . $recipe_number . ']"/><span></span></label></td>';
                                }
                                //$recipeHtml .= '<td><label class="custom-check"><input onclick="return false;" class="slotCheckbox" '.$checked_history.' type="checkbox" name="slot' . $i . '['.$lot.']['.$recipe_number.']"/><span></span></label></td>';
                            }
                            $totalprice += $totalcheckedrow * $orderDetails['tool_cost'];
                            $totalprice_history += $totalcheckedrow_history * $orderDetails_history['tool_cost'];
                            $perlotcost = $totalcheckedrow * $orderDetails['tool_cost'];
                            $perlotcost_history = $totalcheckedrow_history * $orderDetails_history['tool_cost'];
                            $recipeHtml .='<td>' . $toolName . '</td><td>' . $routeId . '</td>';

                            if ($perlotcost != $perlotcost_history) {
                                $perLotCost_html = '';
                                $perLotCost_html .= '<div class="recipe-help-tip"><span>C</span><p>' . $perlotcost_history . '</p></div>';

                                $recipeHtml .='<td class="deletedrow">' . $perLotCost_html . '<input type="text" class="tool-cost" value="' . $perlotcost . '" readonly size="1"/></td></tr>';
                            } else {
                                $recipeHtml .='<td><input type="text" class="tool-cost" value="' . $perlotcost_history . '" readonly size="1"/></td></tr>';
                            }


                            //$recipeHtml .='<td><input type="text" class="tool-cost" value="'.$perlotcost.'" readonly size="1"/></td></tr>';
                            $recipe_number++;
                        }
                    } elseif (isset($recipe['new'])) {
                        if ($type == 'history') {
                            $orderDetails = $this->CostCalculatorDetailHistory->get($recipe['new'], ['contain' => ['RecipesLeft', 'RecipesLeft.ToolsLeft']]);
                        } else {
                            $orderDetails = $this->CostCalculatorDetails->get($recipe['new'], ['contain' => ['RecipesLeft', 'RecipesLeft.ToolsLeft']]);
                        }
                        $orderNote = '';
                        //pr($order_details); die;
                        if ($orderDetails['note']) {
                            $orderNoteString = '<ul><li>' . $orderDetails['note'] . '</li></ul>';
                            $orderNote = '<a data-html="true" type="button" class="recipeNoteClass" data-toggle="popover" data-placement="auto top" data-content="' . $orderNoteString . '">
Check Note
</a>';
                        }

                        if (isset($orderDetails['Recipes']['status']) && $orderDetails['Recipes']['status'] == 3) {
                            $routeId = $toolName = '';

                            if (!$orderDetails['Recipes']['recipe_name']) {
                                $recipe_name = '<a href =' . Router::url(['controller' => 'Recipes', 'action' => 'suggest-note'], TRUE) . '/' . $orderDetails['Recipes']['id'] . '/' . $orderDetails['order_id'] . ' class="suggestedRecipe">' . $orderDetails['note'] . '</a>';
                                //$recipe_name = $this->Html->link(__($orderDetails['note']), ['controller' => 'Recipes', 'action' => 'suggest-note', $orderDetails['Recipes']['id'],$orderDetails['order_id']], array('class' => 'suggestedRecipe'));
                            } else {
                                $recipe_name = '<a href =' . Router::url(['controller' => 'Recipes', 'action' => 'suggest'], TRUE) . '/' . $orderDetails['Recipes']['id'] . '/' . $orderDetails['order_id'] . ' class="suggestedRecipe">' . $orderDetails['Recipes']['recipe_name'] . '</a>';
                                //$recipe_name = $this->Html->link(__($orderDetails['Recipes']['recipe_name']), ['controller' => 'Recipes', 'action' => 'suggest', $orderDetails['Recipes']['id'],$orderDetails['order_id']], array('class' => 'suggestedRecipe'));
                            }
                        } else {
                            $routeId = $toolName = '';
                            if (isset($orderDetails['Recipes']['recipeid'])) {
                                $routeId = $orderDetails['Recipes']['recipeid'];
                                $toolName = isset($orderDetails['Recipes']['Tools']['hex_id']) ? $orderDetails['Recipes']['Tools']['hex_id'] : "";
                            }
                            $recipe_name = htmlentities($orderDetails['Recipes']['recipe_name'], null, 'utf-8');
                            $recipe_name = str_replace("&nbsp;", "", $recipe_name);
                        }
                        $recipeNameHtml = '<div class="showDependentClass">' . $recipe_name . '</div>';
                        if(empty($orderDetails['order_site_id']))
                        {
                        if (!empty($orderDetails['Recipes']['id'])) {
                            $recipeNameHtmlNew = $recipeNameHtml;
                        } else {
                            $recipeNameHtmlNew = "Add Recipe";
                        }
                    }
                    else {
                        $recipeNameHtmlNew = $orderDetails['site']['site_name'];  
                    }
                        $recipeHtml .= '<tr class="newrowadd"><td width="15%" class="addRecipes"><input type="hidden" name="recipe' . $lot . '[]" class="recipe-input-box" value=' . $orderDetails['recipe_id'] . '/>' . $recipeNameHtmlNew . '<input type="hidden" name="note' . $lot . '[]" autocomplete="off" class="note-input-box" value=' . $orderDetails['note'] . '/></td>';
                        $totalcheckedrow = 0;
                        $totalcheckedrow_history = 0;
                        for ($i = 1; $i <= 25; $i++) {
                            //$checked_history = ($orderDetails_history['s'.$i] == 1) ? "checked" : "";
                            $checked = ($orderDetails['s' . $i] == 1) ? "checked" : "";
                            if ($checked == "checked") {
                                $totalcheckedrow++;
                            }
//                                if($checked_history == $checked){
//                                    $recipeHtml .= '<td><label class="custom-check"><input onclick="return false;" class="slotCheckbox" '.$checked_history.' type="checkbox" name="slot' . $i . '['.$lot.']['.$recipe_number.']"/><span></span></label></td>';
//                                }else{
//                                    $recipeHtml .= '<td class="deletedrow"><label class="custom-check"><input onclick="return false;" class="slotCheckbox" '.$checked_history.' type="checkbox" name="slot' . $i . '['.$lot.']['.$recipe_number.']"/><span></span></label></td>';
//                                }
                            $recipeHtml .= '<td><label class="custom-check"><input onclick="return false;" class="slotCheckbox" ' . $checked . ' type="checkbox" name="slot' . $i . '[' . $lot . '][' . $recipe_number . ']"/><span></span></label></td>';
                        }
                        $totalprice += $totalcheckedrow * $orderDetails['tool_cost'];
                        //$totalprice_history +=  $totalcheckedrow_history * $orderDetails_history['tool_cost'];
                        $perlotcost = $totalcheckedrow * $orderDetails['tool_cost'];
                        //$perlotcost_history =  $totalcheckedrow_history * $orderDetails_history['tool_cost'];
                        $recipeHtml .='<td>' . $toolName . '</td><td>' . $routeId . '</td>';
                        $recipeHtml .='<td><input type="text" class="tool-cost" value="' . $perlotcost . '" readonly size="1"/></td></tr>';
                        $recipe_number++;
                    } else {
                        $orderDetails_history = $this->CostCalculatorDetailHistory->get($recipe['old'], ['contain' => ['RecipesLeft', 'RecipesLeft.ToolsLeft']]);
                        $orderNote = '';
                        //pr($order_details); die;
                        if ($orderDetails_history['note']) {
                            $orderNoteString = '<ul><li>' . $orderDetails_history['note'] . '</li></ul>';
                            $orderNote = '<a data-html="true" type="button" class="recipeNoteClass" data-toggle="popover" data-placement="auto top" data-content="' . $orderNoteString . '">
Check Note
</a>';
                        }

                        if (isset($orderDetails_history['Recipes']['status']) && $orderDetails_history['Recipes']['status'] == 3) {
                            $routeId = $toolName = '';

                            if (!$orderDetails_history['Recipes']['recipe_name']) {
                                //$recipe_name = $this->Html->link(__($orderDetails_history['note']), ['controller' => 'Recipes', 'action' => 'suggest-note', $orderDetails_history['Recipes']['id'],$orderDetails['order_id']], array('class' => 'suggestedRecipe'));
                                $recipe_name = '<a href =' . Router::url(['controller' => 'Recipes', 'action' => 'suggest-note'], TRUE) . '/' . $orderDetails_history['Recipes']['id'] . '/' . $id . ' class="suggestedRecipe">' . $orderDetails_history['note'] . '</a>';
                            } else {
                                //$recipe_name = $this->Html->link(__($orderDetails_history['Recipes']['recipe_name']), ['controller' => 'Recipes', 'action' => 'suggest', $orderDetails_history['Recipes']['id'],$orderDetails['order_id']], array('class' => 'suggestedRecipe'));
                                $recipe_name = '<a href =' . Router::url(['controller' => 'Recipes', 'action' => 'suggest'], TRUE) . '/' . $orderDetails_history['Recipes']['id'] . '/' . $id . ' class="suggestedRecipe">' . $orderDetails_history['Recipes']['recipe_name'] . '</a>';
                            }
                        } else {
                            $routeId = $toolName = '';
                            if (isset($orderDetails_history['Recipes']['recipeid'])) {
                                $routeId = $orderDetails_history['Recipes']['recipeid'];
                                $toolName = isset($orderDetails_history['Recipes']['Tools']['hex_id']) ? $orderDetails_history['Recipes']['Tools']['hex_id'] : "";
                            }
                            $recipe_name = htmlentities($orderDetails_history['Recipes']['recipe_name'], null, 'utf-8');
                            $recipe_name = str_replace("&nbsp;", "", $recipe_name);
                        }
                        $recipeNameHtml = '<div class="showDependentClass">' . $recipe_name . '</div>';
                        if(empty($orderDetails_history['order_site_id']))
                        {
                        if (!empty($orderDetails_history['Recipes']['id'])) {
                            $recipeNameHtmlNew = $recipeNameHtml;
                        } else {
                            $recipeNameHtmlNew = "Add Recipe";
                        }
                        } else {
                            $recipeNameHtmlNew = $orderDetails_history['site']['site_name'];
                        }
                        $recipeHtml .= '<tr class="deletedrow"><td width="15%" class="addRecipes"><input type="hidden" name="recipe' . $lot . '[]" class="recipe-input-box" value=' . $orderDetails_history['recipe_id'] . '/>' . $recipeNameHtmlNew . '<input type="hidden" name="note' . $lot . '[]" autocomplete="off" class="note-input-box" value=' . $orderDetails_history['note'] . '/></td>';
                        $totalcheckedrow = 0;
                        $totalcheckedrow_history = 0;
                        for ($i = 1; $i <= 25; $i++) {
                            $checked_history = ($orderDetails_history['s' . $i] == 1) ? "checked" : "";

                            if ($checked_history == "checked") {
                                $totalcheckedrow_history++;
                            }

                            $recipeHtml .= '<td><label class="custom-check"><input onclick="return false;" class="slotCheckbox" ' . $checked_history . ' type="checkbox" name="slot' . $i . '[' . $lot . '][' . $recipe_number . ']"/><span></span></label></td>';
                        }
                        $totalprice_history += $totalcheckedrow_history * $orderDetails_history['tool_cost'];
                        $perlotcost_history = $totalcheckedrow_history * $orderDetails_history['tool_cost'];
                        $recipeHtml .='<td>' . $toolName . '</td><td>' . $routeId . '</td>';
                        $recipeHtml .='<td><input type="text" class="tool-cost" value="' . $perlotcost_history . '" readonly size="1"/></td></tr>';
                        $recipe_number++;
                    }
                }
            }  
            return array($recipeHtml, $totalprice, $totalprice_history);
        }


        //return $recipes;
    }
 public function getOrdersAllTool($current, $history,$id, $type,$hexids,$hexids_history,$site_id,$site_id_history) {
        
        $this->autoRender = false;
        $this->viewBuilder()->layout(false);
        $allRecipes = array();
        if (count($current) > count($history)) {
            foreach ($current as $k => $current_lot) {
                if (!empty($history) && isset($history[$k])) {
                    $allRecipes[$k]['old'] = $history[$k];
                    $allRecipes[$k]['new'] = $current_lot;
                } else {
                    $allRecipes[$k]['new'] = $current_lot;
                }
            }
        } else if (count($current) < count($history)) {
            foreach ($history as $k => $history_lot) {
                if (!empty($current) && isset($current[$k])) {
                    $allRecipes[$k]['old'] = $history_lot;
                    $allRecipes[$k]['new'] = $current[$k];
                } else {
                    $allRecipes[$k]['old'] = $history_lot;
                }
            }
        } else {
            foreach ($history as $k => $history_lot) {
                if (!empty($current) && isset($current[$k])) {
                    $allRecipes[$k]['old'] = $history_lot;
                    $allRecipes[$k]['new'] = $current[$k];
                } else {

                }
            }
        }
        //exit;
        //pr($allRecipes);
        return $recipes = $this->fetechTools($allRecipes,$id, $type,$hexids,$hexids_history,$site_id,$site_id_history);
    }
    public function fetechTools($recipes,$id, $type,$hexids,$hexids_history,$site_id,$site_id_history) {
        $this->autoRender = false;
         $japan_id = Configure::read('japan_id');
        $this->viewBuilder()->layout(false);
        $this->loadModel('CostCalculatorDetails');
        $this->loadModel('CostCalculatorDetailHistory');
        $recipeHtml = '';
        if (!empty($recipes)) {
            //exit;
            $recipe_number = 1;
            foreach ($recipes as $recipe) {
                if (!empty($recipe)) {
                    if (count($recipe) == 2) {
                        if ($type == 'history') {
                            $orderDetails = $this->CostCalculatorDetailHistory->get($recipe['new'], ['contain' => ['RecipesLeft', 'RecipesLeft.ToolsLeft']]);
                        } else {
                            $orderDetails = $this->CostCalculatorDetails->get($recipe['new'], ['contain' => ['RecipesLeft', 'RecipesLeft.ToolsLeft']]);
                        }
                        $orderDetails_history = $this->CostCalculatorDetailHistory->get($recipe['old'], ['contain' => ['RecipesLeft', 'RecipesLeft.ToolsLeft']]);
                        $recipe_type = '';
                        $flag = '';
                       // print_r($orderDetails); exit;
                        if($orderDetails['tool_id'] == $orderDetails_history['tool_id'] && $orderDetails['order_site_id'] == $orderDetails_history['order_site_id']) {
                            
                        $recipeHtml .= '<tr>';
                        $recipeHtml .= '<td><div class="showDependentClass"></div>';
                        $recipeHtml .= '<select disabled name="detailEdit[tool_id][]" class="form-control tool_hexid"><option value=""></option>';
          
                        foreach ($hexids as $tkey => $tvalue) {
                         $selected = "";
                        if($tvalue['id'] == $orderDetails['tool_id']){
                        $selected = "selected";
                        } 
                        $val = (in_array($site_id,$japan_id)) ? $tvalue['tool_name'] : $tvalue['hex_id'];
                        $recipeHtml .= '<option value="'.$tvalue['id'].'"'.$selected.' data-cost="'.$tvalue['cost'].'" data-site="'.$tvalue['site_id'].'">'.$val .'</option>';
                        } 
                        $recipeHtml .= '</select>';
                        $recipeHtml .= '</td>';



                        if ($orderDetails['tool_cost'] != $orderDetails_history['tool_cost']) {
                                $perLotCost_html = '';
                                $perLotCost_html .= '<div class="recipe-help-tip"><span>C</span><p>' . $orderDetails_history['tool_cost'] . '</p></div>';

                                $recipeHtml .= '<td class="cost-block deletedrow">' . $perLotCost_html . '<input type="text" id = "calc_tool_cost" class="tool-cost calc_tool_cost" name="detailEdit[toolcost][]" readonly value="'.$orderDetails['tool_cost'].'" step="1" min="0"/></td>';

                            } else {
                                $recipeHtml .= '<td class="cost-block"><input type="text" id = "calc_tool_cost" class="tool-cost calc_tool_cost" name="detail[toolcost][]" readonly value="'.$orderDetails['tool_cost'].'" step="1" min="0"/></td>';
                            }
                        $recipeHtml .= '</tr>';
                        $recipe_number++; 
                        } else {
                        $recipeHtml .= '<tr class="rowreplaced">';
                        $recipeHtml .= '<td><div class="showDependentClass"></div>';
                        $recipeHtml .= '<select disabled name="detailEdit[tool_id][]" class="form-control tool_hexid"><option value=""></option>';
          
                        foreach ($hexids as $tkey => $tvalue) {
                         $selected = "";
                        if($tvalue['id'] == $orderDetails['tool_id']){
                        $selected = "selected";
                        } 
                        $val = (in_array($site_id,$japan_id)) ? $tvalue['tool_name'] : $tvalue['hex_id'];
                        $recipeHtml .= '<option value="'.$tvalue['id'].'"'.$selected.' data-cost="'.$tvalue['cost'].'" data-site="'.$tvalue['site_id'].'">'.$val .'</option>';
                        } 
                        $recipeHtml .= '</select>';
                        $recipeHtml .= '</td>';
                        $recipeHtml .= '<td class="cost-block"><input type="text" id = "calc_tool_cost" class="tool-cost calc_tool_cost" name="detailEdit[toolcost][]" value="'.$orderDetails['tool_cost'].'" step="1" min="0"/></td>';
                        $recipeHtml .= '</tr>';
                        $recipe_number++;
                        }
                    } elseif (isset($recipe['new'])) {
                        if ($type == 'history') {
                            $orderDetails = $this->CostCalculatorDetailHistory->get($recipe['new'], ['contain' => ['RecipesLeft', 'RecipesLeft.ToolsLeft']]);
                        } else {
                            $orderDetails = $this->CostCalculatorDetails->get($recipe['new'], ['contain' => ['RecipesLeft', 'RecipesLeft.ToolsLeft']]);
                        }
                       $recipeHtml .= '<tr class="newrowadd">';
                        $recipeHtml .= '<td><div class="showDependentClass"></div>';
                        $recipeHtml .= '<select disabled name="detailEdit[tool_id][]" class="form-control tool_hexid"><option value=""></option>';
          
                        foreach ($hexids as $tkey => $tvalue) {
                         $selected = "";
                        if($tvalue['id'] == $orderDetails['tool_id']){
                        $selected = "selected";
                        } 
                        $val = (in_array($site_id,$japan_id)) ? $tvalue['tool_name'] : $tvalue['hex_id'];
                        $recipeHtml .= '<option value="'.$tvalue['id'].'"'.$selected.' data-cost="'.$tvalue['cost'].'" data-site="'.$tvalue['site_id'].'">'.$val .'</option>';
                        } 
                        $recipeHtml .= '</select>';
                        $recipeHtml .= '</td>';
                        $recipeHtml .= '<td class="cost-block"><input type="text" id = "calc_tool_cost" class="tool-cost calc_tool_cost" name="detailEdit[toolcost][]" value="'.$orderDetails['tool_cost'].'" step="1" min="0"/></td>';
                        $recipeHtml .= '</tr>';
                        
                    } else {
                        $orderDetails_history = $this->CostCalculatorDetailHistory->get($recipe['old'], ['contain' => ['RecipesLeft', 'RecipesLeft.ToolsLeft']]);
                       
                        $recipeHtml .= '<tr class="deletedrow">';
                        $recipeHtml .= '<td><div class="showDependentClass"></div>';
                        $recipeHtml .= '<select disabled name="detailEdit[tool_id][]" class="form-control tool_hexid"><option value=""></option>';
          
                        foreach ($hexids_history as $tkey => $tvalue) {
                         $selected = "";
                        if($tvalue['id'] == $orderDetails_history['tool_id']){
                        $selected = "selected";
                        } 
                        $val = (in_array($site_id_history,$japan_id)) ? $tvalue['tool_name'] : $tvalue['hex_id'];
                        $recipeHtml .= '<option value="'.$tvalue['id'].'"'.$selected.' data-cost="'.$tvalue['cost'].'" data-site="'.$tvalue['site_id'].'">'.$val .'</option>';
                        } 
                        $recipeHtml .= '</select>';
                        $recipeHtml .= '</td>';
                        $recipeHtml .= '<td class="cost-block"><input type="text" id = "calc_tool_cost" class="tool-cost calc_tool_cost" name="detailEdit[toolcost][]" value="'.$orderDetails_history['tool_cost'].'" step="1" min="0"/></td>';
                        $recipeHtml .= '</tr>';
                        $recipe_number++;
                    }
                }
            }  
            return array($recipeHtml);
        }


        //return $recipes;
    }

    
    public function history($id = null, $history_id = null) {

        $current_user = $this->Auth->user();
        $orderId = $id;
        $conn_history = ConnectionManager::get('default_history');
        if (empty($id) || empty($history_id)) {
            return $this->redirect(['controller' => 'cost-calculator', 'action' => 'index']);
        }
        $wafercost = $wafercost_history = array();
        $this->loadModel('CostCalculatorLotDetails');
        $this->loadModel('CostCalculatorDetails');
        $this->loadModel('CostCalculatorLotDetailHistory');
        $this->loadModel('CostCalculatorDetailHistory');
        $this->loadModel('BusinessUnits');
        $this->loadModel('Bu');
         $this->loadModel('Sites');
         $this->loadModel('Tools');
        
        //$hexids = $this->Tools->find('all')->select(['hex_id','id','cost','tool_name','site_id'])->where(['status !=' => 2])->hydrate(false)->toArray();
        $all_sites = $this->Sites->find('list', ['keyField' => 'id', 'valueField' => 'site_name'])->where(['status'=>0])->hydrate(false)->toArray();
        /** //Getting all active sites */

        $businessUnitId = $this->Auth->user('business_unit');
        $bu_unit = $this->Bu->find('list', ['keyField' => 'id', 'valueField' => 'name'])->where(['status'=>0])->hydrate(false)->toArray();
        if(empty($bu_unit)) {
            $bu_unit[0] = 'None';
        }
        /** code end */
        $order = $this->CostCalculator->get($id, [
            'contain' => ['CostCalculatorLotDetails', 'CostCalculatorDetails']
        ]);
        //pr($order);

        $this->loadModel('CostCalculatorHistory');
          
        $order_history_list = $this->CostCalculatorHistory->find()->where(['cost_calculator_id' => $id])->order(['id' => 'DESC'])->hydrate(false)->toArray();
        $order_history = $this->CostCalculatorHistory->get($history_id, [
            'contain' => ['CostCalculatorLotDetailHistory', 'CostCalculatorDetailHistory']
        ]);
        $nextCostCalculatorHistory = $this->CostCalculatorHistory->find()->select(['Id' => 'id', 'Created' => 'created', 'Modified' => 'modified'])->where(['id !=' => $history_id, 'id >=' => $history_id, 'cost_calculator_id' => $id])->limit(1)->order(['id' => 'ASC'])->hydrate(false)->toArray();
        $firstCostCalculatorHistory = $this->CostCalculatorHistory->find()->select(['Id' => 'id', 'Created' => 'created', 'Modified' => 'modified'])->where(['cost_calculator_id' => $id])->limit(1)->order(['id' => 'ASC'])->hydrate(false)->toArray();

        $firstCostCalculatorHistoryId = $firstCostCalculatorHistory[0]['Id'];
        
        
        $type = '';
        if (empty($nextCostCalculatorHistory)) {
            $times = Time::now();
            $to = $times->i18nFormat('yyyy-MM-dd HH:mm:ss');
            
            $time = new Time($order_history['created']);
            $order_history_created = $time->i18nFormat('yyyy-MM-dd HH:mm:ss');
            
            $order_lots = $this->CostCalculatorLotDetails->find()->where(['cost_calculator_id' => $id])->order(['id'])->hydrate(false)->toArray();
            $lot_count = $order_lots;

            $order_details = $this->CostCalculatorDetails->find('all', ['contain' => ['RecipesLeft', 'RecipesLeft.ToolsLeft','Sites']])->where(['cost_calculator_id' => $id])->order(['CostCalculatorDetails.id'])->hydrate(false)->toArray();

            $type = 'current';
        } else {
            //pr($nextOrderHistory[0]);
            $historyIdNext = $nextCostCalculatorHistory[0]['Id'];
            $order = $this->CostCalculatorHistory->get($historyIdNext, [
                'contain' => ['CostCalculatorLotDetailHistory', 'CostCalculatorDetailHistory']
            ]);
            

            $order_lots = $this->CostCalculatorLotDetailHistory->find()->where(['cost_calculator_id' => $historyIdNext])->order(['id'])->hydrate(false)->toArray();
            $lot_count = $order_lots;

            //$wafer_details = $this->WaferDetailHistory->find()->where(['cost_calculator_id' => $historyIdNext])->order(['id'])->hydrate(false)->toArray();

            $order_details = $this->CostCalculatorDetailHistory->find('all', ['contain' => ['RecipesLeft', 'RecipesLeft.ToolsLeft']])->where(['cost_calculator_id' => $historyIdNext])->order(['CostCalculatorDetailHistory.id'])->hydrate(false)->toArray();
            
            /** cost work */ 
            //$site_processingcost = $this->CostCalculatorDetailHistory->find()->select(['CostCalculatorDetailHistory.id','processingcost' => 'sum(Concat(s1+s2+s3+s4+s5+s6+s7+s8+s9+s10+s11+s12+s13+s14+s15+s16+s17+s18+s19+s20+s21+s22+s23+s24+s25) * tool_cost)'])->contain(['RecipesLeft','RecipesLeft.Sites'  => function($q){ return $q->select(['site_name' => 'site_name','site_id' => "Sites.id",'currency_symbol'=>'currency_symbol']);}])->where(['cost_calculator_id' => $historyIdNext])->group(['RecipesLeft.site_id'])->order(['CostCalculatorDetailHistory.id'])->hydrate(false)->toArray();
            //$stmt = $conn_history->execute('SELECT site_id,site_name,currency_symbol,cost_calculator_detail_history.id,sum(Concat(s1+s2+s3+s4+s5+s6+s7+s8+s9+s10+s11+s12+s13+s14+s15+s16+s17+s18+s19+s20+s21+s22+s23+s24+s25) * tool_cost) as processing_cost FROM `cost_calculator_detail_history` LEFT JOIN worldwaferdb.recipes ON recipe_id = worldwaferdb.recipes.id LEFT JOIN worldwaferdb.sites ON worldwaferdb.recipes.site_id = worldwaferdb.sites.id  WHERE `cost_calculator_id` = '.$historyIdNext.' GROUP BY site_id');
            $stmt = $conn_history->execute('SELECT site_id,site_name,currency_symbol,cost_calculator_detail_history.id,tool_cost,sum(Concat(s1+s2+s3+s4+s5+s6+s7+s8+s9+s10+s11+s12+s13+s14+s15+s16+s17+s18+s19+s20+s21+s22+s23+s24+s25) * tool_cost) as total_slots_cost,Concat(s1 + s2 + s3 + s4 + s5 + s6 + s7 + s8 + s9 + s10 + s11 + s12 + s13 + s14 + s15 + s16 + s17 + s18 + s19 + s20 + s21 + s22 + s23 + s24 + s25) as enabled_slots FROM `cost_calculator_detail_history` LEFT JOIN worldwaferdb.recipes ON recipe_id = worldwaferdb.recipes.id LEFT JOIN worldwaferdb.sites ON worldwaferdb.recipes.site_id = worldwaferdb.sites.id  WHERE `cost_calculator_id` = '.$historyIdNext.' GROUP BY site_id');
            $site_processingcost = $stmt ->fetchAll('assoc');
           //echo "<pre>"; print_r($site_processingcost); exit;
            $allSites = $this->Sites->find()->select(['site_id' => 'id','site_name','currency_symbol'])->where(['status' => 0])->hydrate(false)->toArray();
                $allSiteWithCost = array();
                foreach($allSites as $allSite){
                    if(!empty($site_processingcost)){
                        foreach($site_processingcost as $site_processing){
                            if($site_processing['site_id'] == $allSite['site_id']){
                                $allSiteWithCost[$site_processing['site_id']] = $site_processing;
                            }else{
                                if(!isset($allSiteWithCost[$allSite['site_id']])){
                                    $allSiteWithCost[$allSite['site_id']] = $allSite;
                                }
                            }
                        }
                    }else{
                        $allSiteWithCost[$allSite['site_id']] = $allSite;
                    }
                    
                }
                $site_processingcost = $allSiteWithCost;
                $stmt1 = $conn_history->execute('SELECT  SUM(cost_calculator_detail_history.tool_cost) as total_tool_cost,site_id,site_name,currency_symbol,cost_calculator_detail_history.id  FROM `cost_calculator_detail_history` LEFT JOIN worldwaferdb.tools ON tool_id = worldwaferdb.tools.id LEFT JOIN worldwaferdb.sites ON worldwaferdb.tools.site_id = worldwaferdb.sites.id  WHERE `cost_calculator_id` = '.$historyIdNext.' GROUP BY site_id');
                $site_toolcost = $stmt1 ->fetchAll('assoc');
                foreach($allSites as $allSite){
                    if(!empty($site_toolcost)){
                        foreach($site_toolcost as $site_tool){
                            if($site_tool['site_id'] == $allSite['site_id']){
                                $allSiteWithToolCost[$site_tool['site_id']] = $site_tool;
                            }else{
                                if(!isset($allSiteWithToolCost[$allSite['site_id']])){
                                    $allSiteWithToolCost[$allSite['site_id']] = $allSite;
                                }
                            }
                        }
                    }else{
                        $allSiteWithToolCost[$allSite['site_id']] = $allSite;
                    }
                    
                }
                $site_toolcost = $allSiteWithToolCost;
                /** // cost work */

            

            $type = 'history';
        }


        


        $order_lots_history = $this->CostCalculatorLotDetailHistory->find()->where(['cost_calculator_id' => $history_id])->order(['id'])->hydrate(false)->toArray();
        $lot_count_history = $order_lots_history;

       // $wafer_details_history = $this->WaferDetailHistory->find()->where(['cost_calculator_id' => $history_id])->order(['id'])->hydrate(false)->toArray();

        $order_details_history = $this->CostCalculatorDetailHistory->find('all', ['contain' => ['RecipesLeft', 'RecipesLeft.ToolsLeft']])->where(['cost_calculator_id' => $history_id])->order(['CostCalculatorDetailHistory.id'])->hydrate(false)->toArray();
        
        /** cost work */ 
            //$site_processingcost_history = $this->CostCalculatorDetailHistory->find()->select(['CostCalculatorDetailHistory.id','processingcost' => 'sum(Concat(s1+s2+s3+s4+s5+s6+s7+s8+s9+s10+s11+s12+s13+s14+s15+s16+s17+s18+s19+s20+s21+s22+s23+s24+s25) * tool_cost)'])->contain(['RecipesLeft','RecipesLeft.Sites'  => function($q){ return $q->select(['site_name' => 'site_name','site_id' => "Sites.id",'currency_symbol'=>'currency_symbol']);}])->where(['cost_calculator_id' => $history_id])->group(['RecipesLeft.site_id'])->order(['CostCalculatorDetailHistory.id'])->hydrate(false)->toArray();
            
           // $stmt = $conn_history->execute('SELECT site_id,site_name,currency_symbol,cost_calculator_detail_history.id,sum(Concat(s1+s2+s3+s4+s5+s6+s7+s8+s9+s10+s11+s12+s13+s14+s15+s16+s17+s18+s19+s20+s21+s22+s23+s24+s25) * tool_cost) as processing_cost FROM `cost_calculator_detail_history` LEFT JOIN worldwaferdb.recipes ON recipe_id = worldwaferdb.recipes.id LEFT JOIN worldwaferdb.sites ON worldwaferdb.recipes.site_id = worldwaferdb.sites.id  WHERE `cost_calculator_id` = '.$history_id.' GROUP BY site_id');
            $stmt = $conn_history->execute('SELECT site_id,site_name,currency_symbol,cost_calculator_detail_history.id,tool_cost,sum(Concat(s1+s2+s3+s4+s5+s6+s7+s8+s9+s10+s11+s12+s13+s14+s15+s16+s17+s18+s19+s20+s21+s22+s23+s24+s25) * tool_cost) as total_slots_cost,Concat(s1 + s2 + s3 + s4 + s5 + s6 + s7 + s8 + s9 + s10 + s11 + s12 + s13 + s14 + s15 + s16 + s17 + s18 + s19 + s20 + s21 + s22 + s23 + s24 + s25) as enabled_slots FROM `cost_calculator_detail_history` LEFT JOIN worldwaferdb.recipes ON recipe_id = worldwaferdb.recipes.id LEFT JOIN worldwaferdb.sites ON worldwaferdb.recipes.site_id = worldwaferdb.sites.id  WHERE `cost_calculator_id` = '.$history_id.' GROUP BY site_id');
            $site_processingcost_history = $stmt ->fetchAll('assoc');
            
             $allSites = $this->Sites->find()->select(['site_id' => 'id','site_name','currency_symbol'])->where(['status' => 0])->hydrate(false)->toArray();
                $allSiteWithCostHistory = array();
                foreach($allSites as $allSite){
                    if(!empty($site_processingcost_history)){
                        foreach($site_processingcost_history as $site_processing){
                            if($site_processing['site_id'] == $allSite['site_id']){
                                $allSiteWithCostHistory[$site_processing['site_id']] = $site_processing;
                            }else{
                                if(!isset($allSiteWithCostHistory[$allSite['site_id']])){
                                    $allSiteWithCostHistory[$allSite['site_id']] = $allSite;
                                }
                            }
                        }
                    }else{
                        $allSiteWithCostHistory[$allSite['site_id']] = $allSite;
                    }
                    
                }
                $site_processingcost_history = $allSiteWithCostHistory;
                $stmt1 = $conn_history->execute('SELECT  SUM(cost_calculator_detail_history.tool_cost) as total_tool_cost,site_id,site_name,currency_symbol,cost_calculator_detail_history.id  FROM `cost_calculator_detail_history` LEFT JOIN worldwaferdb.tools ON tool_id = worldwaferdb.tools.id LEFT JOIN worldwaferdb.sites ON worldwaferdb.tools.site_id = worldwaferdb.sites.id  WHERE `cost_calculator_id` = '.$history_id.' GROUP BY site_id');
                $site_toolcost_history = $stmt1 ->fetchAll('assoc');
                $allSites = $this->Sites->find()->select(['site_id' => 'id','site_name','currency_symbol'])->where(['status' => 0])->hydrate(false)->toArray();
                $allSiteWithToolCostHistory = array();
                foreach($allSites as $allSite){
                    if(!empty($site_toolcost_history)){
                        foreach($site_toolcost_history as $site_tool){
                            if($site_tool['site_id'] == $allSite['site_id']){
                                $allSiteWithToolCostHistory[$site_tool['site_id']] = $site_tool;
                            }else{
                                if(!isset($allSiteWithToolCostHistory[$allSite['site_id']])){
                                    $allSiteWithToolCostHistory[$allSite['site_id']] = $allSite;
                                }
                            }
                        }
                    }else{
                        $allSiteWithToolCostHistory[$allSite['site_id']] = $allSite;
                    }
                    
                }
                $site_toolcost_history = $allSiteWithToolCostHistory;
                /** // cost work */

        $hexids = $this->Tools->find('all')->select(['hex_id','id','cost','tool_name','site_id'])->where(['site_id'=> $order->site_id,'status !=' => 2])->hydrate(false)->toArray();
        $hexids_history = $this->Tools->find('all')->select(['hex_id','id','cost','tool_name','site_id'])->where(['site_id'=> $order_history->site_id,'status !=' => 2])->hydrate(false)->toArray();

        $wafer_type_id = $order->wafer_id;
        if ($wafer_type_id != '') {
            $this->loadModel('WaferTypes');
            $waferTypeDetail = $this->WaferTypes->get($wafer_type_id);
            $wafertypeval = $waferTypeDetail->wafer_type;
        } else {
            $wafertypeval = '';
        }

        $wafer_type_id_history = $order_history->wafer_id;
        if ($wafer_type_id_history != '') {
            $this->loadModel('WaferTypes');
            $waferTypeDetail_history = $this->WaferTypes->get($wafer_type_id_history);
            $wafertypeval_history = $waferTypeDetail_history->wafer_type;
        } else {
            $wafertypeval_history = '';
        }

        $wafer_provided_by = $order->wafer_provided_by;
        if ($wafer_provided_by != 0) {
            // $this->loadModel('BusinessUnits');
            // $BusinessUnitsDetail = $this->BusinessUnits->get($wafer_provided_by);
            // $waferprovidedval = $BusinessUnitsDetail->name;
            $this->loadModel('Sites');
            $siteDetail = $this->Sites->get($wafer_provided_by);
            $waferprovidedval = $siteDetail->site_name;
            $wafercost =  [$wafer_provided_by => $this->getWaferCost($order->wafer_id)];

        } else {
            $waferprovidedval = 'Customer';
        }

        
        $wafer_provided_by_history = $order_history->wafer_provided_by;
        if ($wafer_provided_by_history != 0) {
            $this->loadModel('Sites');
            $siteDetail_history = $this->Sites->get($wafer_provided_by_history);
            $waferprovidedval_history = $siteDetail_history->site_name;
            $wafercost_history =  [$wafer_provided_by_history => $this->getWaferCost($order_history->wafer_id)];

        } else {
            $waferprovidedval_history = 'Customer';
        }

        

        $this->loadModel('Users');
        $this->loadModel('Roleusers');
        $userid = $this->Auth->user('id');
        $this->set('userid', $userid);

        $Users = $this->Users->find('all')->where(['status' => 0])->order(['Users.id' => 'desc'])->hydrate(false)->toArray();



        $site_url = Router::url('/', true);
        ;


        

        
        $recipe_list = $this->CostCalculatorDetails->find('list', ['keyField' => 'RecipesLeft.id', 'valueField' => 'RecipesLeft.recipe_name'])->select(['RecipesLeft.id', 'RecipesLeft.recipe_name'])->contain(['RecipesLeft'])->where(['cost_calculator_id' => $id])->order(['CostCalculatorDetails.id'])->hydrate(false)->toArray();
        if (is_array($recipe_list)) {
            $recipe_list = array_unique($recipe_list);
        }
        //pr($recipe_list);
        $recipe_list_hist = $this->CostCalculatorDetailHistory->find()->contain(['RecipesLeft'])->where(['CostCalculatorDetailHistory.cost_calculator_id' => $history_id])->order(['CostCalculatorDetailHistory.id'])->hydrate(false)->toArray();
        $recipe_list_history = array();
        if (!empty($recipe_list_hist)) {
            foreach ($recipe_list_hist as $recipe_lists) {
                $recipe_list_history[$recipe_lists['Recipes']['id']] = $recipe_lists['Recipes']['recipe_name'];
            }
        }
        if (is_array($recipe_list_history)) {
            $recipe_list_history = array_unique($recipe_list_history);
        }

        
        $this->set('order', $order);



        
        $allUsers = $this->Users->find('list', ['keyField' => 'id', 'valueField' => function($row) {
                        return $row['first_name'] . ' ' . $row['last_name'];
                    }])->hydrate(false)->toArray();
        $japan_id = Configure::read('japan_id');
        $this->set(compact('orderId', 'type', 'site_url', 'history_id', 'order_history_list',  'classification',  'recipe_list', 'lot_count', 'wafer_details', 'order_details', 'waferprovidedval', 'wafertypeval', 'Users', 'bu_unit','japan_id','site_processingcost','wafercost','hexids','site_toolcost'));
        $this->set(compact('order_history',  'firstCostCalculatorHistoryId',  'allUsers', 'lot_count_history', 'wafer_details_history', 'order_details_history', 'waferprovidedval_history', 'all_sites','site_processingcost_history','wafertypeval_history','wafercost_history','site_toolcost_history','hexids_history'));
        $this->set('_serialize', ['order']);

    }

    public function getCountFieldCount($postArray, $fieldName) {
        $counts = 0;
        foreach ($postArray as $key => $value) {
            if (strpos($key, $fieldName) === 0) {
                ++$counts;
            }
        }
        return $counts;
    }

    public function updateOrderEnableDisableWafers($id, $order_lots, $order_details) {
        $this->loadModel('CostCalculatorLotDetails');
        $returndata = '';
        $wafer_count = array();
        $orderupdate = 0;
        foreach ($order_lots as $lots) {
            if ($lots['updated'] == 0) {
                $data = array();
                $order_lot_detail = $this->CostCalculatorLotDetails->get($lots['id']);
                //pr($lots);
                for ($i = 1; $i <= 25; $i++) {
                    $checked_status = '';
                    foreach ($order_details as $details) {
                        //pr($details);
                        if ($lots['id'] == $details['cost_calculator_lot_details_id']) {
                            //$data[$lots['id']] = $lots['id'];
                            if ($details['s' . $i] == 1) {
                                $data['es' . $i] = 1;
                                $wafer_count[$lots['id'] . 'es' . $i] = 1;
                            }
                        }
                    }
                }
                $order_lot_detail_add = $this->CostCalculatorLotDetails->patchEntity($order_lot_detail, $data);
                $order_lot_detail_add->updated = 1;
                $order_detail = $this->CostCalculatorLotDetails->save($order_lot_detail_add);
                if (!empty($order_detail->id)) {
                    $returndata = 1;
                }
                $orderupdate++;
            } else {
                $returndata = '';
            }
        }

    //        if($orderupdate != 0){
    //            $wafer_count =  count($wafer_count);
    //            $orderData['wafer_count'] = $wafer_count;
    //            $order = $this->Orders->get($id);
    //            $order_update = $this->Orders->patchEntity($order, $orderData);
    //            $this->Orders->save($order_update);
    //        }


        return $returndata;
    }

    public function ajaxGetWaferCost() {
        $id = ($this->request->data('id')) ? ($this->request->data('id')) : 0;
        $str =  ($this->request->data('str')) ? ($this->request->data('str')) : "";
        $this->loadModel('WaferTypes');
        $waferDetails = $this->WaferTypes->find()->select(['cost','site_id','Sites.currency_symbol','Sites.site_name'])->contain('Sites')->where(['WaferTypes.id' => $id])->first();
    //    print_r($waferDetails); exit;
        $result['cost_text'] = ($str != "") ? $waferDetails->site->site_name. " Wafer Cost: ".$waferDetails->site->currency_symbol : "";
      //  print_r( $waferDetails);
        if (isset($waferDetails->cost)) {
             $result['data'] = $waferDetails->site->site_name. " Wafer Cost: ".$waferDetails->site->currency_symbol.$waferDetails->cost;
            $result['cost'] = $waferDetails->cost;
            $result['site_id'] = $waferDetails->site_id;
        } else {
            $result['data'] =  $waferDetails->site->site_name." Wafer Cost: ".$waferDetails->site->currency_symbol.'0';
            $result['cost'] = 0;
            $result['site_id'] = $waferDetails->site_id;
        }
        echo json_encode($result);
        exit;
    }
    public function ajaxGetToolBySite() {
        $siteid = $_POST['id'];
        $page = $_POST['page'];
        $name = ($page == "edit") ? "detailEdit" : "detailAdd";
        $html = "";
        $this->loadModel('Tools');
        $japan_id = Configure::read('japan_id');
        $hexids = $this->Tools->find('all')->select(['hex_id','id','cost','tool_name','site_id'])->where(['site_id'=> $siteid,'status !=' => 2])->order(['hex_id' => 'ASC'])->hydrate(false)->toArray();
        $sitesData = $this->Sites->find('list', ['keyField' => 'id', 'valueField' => 'site_name'])->where(['status' => 0])->hydrate(false)->toArray();
        $text = (in_array($siteid,$japan_id)) ? "Tool Name" : "Hex ID";
        $html .= '<td><select class="tool_site form-control" name="'.$name.'[tool_site_id][]">';
        foreach($sitesData as $k => $sdata) {
            $sel = ($siteid == $k) ? "selected" : "";
           $html .= '<option value = "'.$k.'"'.$sel.'>'.$sdata.'</option>';
        }
        $html .= '</select></td>';
        $html .= '<td><div class="showDependentClass"></div><select name="'.$name.'[tool_id][]" class="form-control tool_hexid chosen-select"><option value=""></option>';
        if(!empty($hexids)) {
        foreach ($hexids as $tkey => $tvalue) {
            $selected = ""; 
             $val = (in_array($siteid,$japan_id)) ? $tvalue['tool_name'] : $tvalue['hex_id'];
            $html .= '<option value="'. $tvalue['id'].'"'. $selected.' data-cost="'.$tvalue['cost'].'" data-site="'.$tvalue['site_id'].'">'. $val .'</option>';
        } 
        $msg = 'Success';
        }
        else 
        {
            $html .'<option value="">No Tools</option>';
          $msg = 'Not found';  
        }
        $html .= '</select></td>
            <td class="cost-block"><input type="text" id = "calc_tool_cost" class="tool-cost calc_tool_cost" name="'.$name.'[toolcost][]" value=""  step="1" min="0"/></td>
            <td class="actions">
            <a href="javascript:void(0)"><i class="fa fa-plus addLotRowTool" data-id="recipeSelectBox" aria-hidden="true" title="Add"></i></a>
            <a href="javascript:void(0)"><i class="fa fa-copy copyLotRowTool" aria-hidden="true" title="Copy"></i></a>';
            $html .=' <a href="javascript:void(0)"><i class="fa fa-remove removeLotRowTool" aria-hidden="true" title="Remove"></i></a></td>';
        $data['msg'] = $msg;
        $data['html'] = $html;
        $data['text'] = $text;
        echo json_encode($data);
        die();
    }

    function getToolCostHtml() {
        $japan_id = Configure::read('japan_id');
        $this->loadModel('Sites');
        $this->loadModel('Tools');
        $selectedSitesUser = $_POST['site_id'];
        $hexids = $this->Tools->find('all')->select(['hex_id','id','cost','tool_name','site_id'])->where(['status !=' => 2])->order(['hex_id' => 'ASC'])->hydrate(false)->toArray();
        $sitesData = $this->Sites->find('list', ['keyField' => 'id', 'valueField' => 'site_name'])->where(['status' => 0])->hydrate(false)->toArray();
        $html = "";
        $html .= '<div class="lotTableContainer11 costCalcTool" id = "costCalcToolHtml">';
        $html .= '<table id="detailprocess" class="table table-striped table-bordered table-hover dataTables-example">
        <thead>';
        $html .= '<th>Site Name</th>';
        
        if(in_array($selectedSitesUser,$japan_id)) { 

        $html .= '<th class = "tool_heading" >Tool Name</th>';
        }  else { 
        $html .= '<th class = "tool_heading">Hex ID</th>';
        } 
        $html .= '<th>Tool Cost</th>';
        
        $html .= '<th>Actions</th>';                                        
        $html .= '</thead>';
        $html .= '<tbody class = "sortable"><tr>';   
        $html .= '<td><select class = "tool_site form-control" name="detailEdit[tool_site_id][]">';
        foreach($sitesData as $k => $sdata) {
            $site_selected = ($selectedSitesUser == $k) ? "selected" :"";
        $html .= '<option value="'.$k.'" '.$site_selected.'>'. $sdata .'</option>';
        } 
        $html .= '</select></div>';
        $html .= '<td><div class="showDependentClass"></div>';
        $html .= '<select name="detailEdit[tool_id][]" class="form-control tool_hexid chosen-select"><option value=""></option>';
        foreach ($hexids as $tkey => $tvalue) {
            $selected = "";
            $val = (in_array($selectedSitesUser,$japan_id)) ? $tvalue['tool_name'] : $tvalue['hex_id'];
            
        $html .= '<option value="'.$tvalue['id'].'" ' .$selected.' data-cost="'.$tvalue['cost'].'" data-site="'.$tvalue['site_id'].'">'.$val.'</option>';
            } 
        $html .= '</select></td>';
        $html .= '<td class="cost-block"><input type="text" id = "calc_tool_cost" class="tool-cost calc_tool_cost" name="detailEdit[toolcost][]" value="" step="1" min="0"/></td>';
        $html .= '<td class="actions">';
        $html .= '<a href="javascript:void(0)"><i class="fa fa-plus addLotRowTool" data-id="recipeSelectBox" aria-hidden="true" title="Add"></i></a>';
        $html .= '<a href="javascript:void(0)"><i class="fa fa-copy copyLotRowTool" aria-hidden="true" title="Copy"></i></a>&nbsp;';
        $html .= '<a href="javascript:void(0)"><i class="fa fa-remove removeLotRowTool" aria-hidden="true" title="Remove"></i></a></td></tr>';
        $html .= '</tbody>';
        $html .= '</table></div>';
        $html .= '<input type="hidden" id="selected_wafer_cost_calc" value="">'; 
        $data['html'] = $html;
        //$data['text'] = $text;
        echo json_encode($data);
        die();
    }
}
