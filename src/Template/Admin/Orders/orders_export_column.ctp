<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Recipe[]|\Cake\Collection\CollectionInterface $recipes
 */
use Cake\Core\Configure;
use Cake\Routing\Router;
?>
<style>
    .none{display: none;}
    .order-search {float:right;} 
    .dropdown-menu {
    max-height: 300px;
    margin-bottom: 10px;
    overflow: scroll;}
    .export-all{float:right;}
    #loadingOrders { display : block; position : fixed; z-index: 5000; opacity : 0.4; background-repeat : no-repeat; background-position : center; left : 45%; bottom : 0; right : 0; top : 45%; }
</style>
<?php $user = $this->request->session()->read('Auth.User'); 
$exact_url = parse_url($_SERVER['REQUEST_URI']);
$params = (isset($exact_url['query'])) ? "?".$exact_url['query'] : "";
$temp_value = (isset($_GET['template'])) ? $_GET['template'] : 0;
//if($user_main_role_id != 3) { 
$user_main_role_id = $this->request->session()->read('user_main_role_id');
?>
 <div class="wrapper-content-inner animated fadeInRight search-main search-main-index">
<div class="advance-serach">
<button type="button" class="btn btn-info btn-sm text-right adv-button" data-toggle="collapse" data-target="#demo" title = <?php echo $this->Custom->getLangSettings('ORDER_ADVANCED_SEARCH_BUTTON', $helptextlangarray)?> > <?php echo $this->Custom->getLangSettings('ORDER_ADVANCED_SEARCH_BUTTON', $langarray) ?> </button>

<div class="collapse" id="demo">
 <div class="row search-margin">
 
   
  
 <?= $this->Form->create(null, ['class' => 'form-horizontal text-left','id' => 'searchForm','type'=>'get']) ?>

                    <div class="col-lg-2 search-box-height">
                        <div class="form-group search-mar">
                            <?php if(isset($searchordersiteid)){
                                    $searchordersiteids =  $searchordersiteid;
                                }else{
                                    $searchordersiteids =  '';
                                }
                            ?> 
                            <?php echo $this->Form->control('site_id', ['required'=>false,'multiple' => 'multiple','options'=>$sites,'class' => 'chosen-select sites' ,'value' => $searchordersiteids, 'label' => false,'data-placeholder'=> "Select Sites" ]); ?>
                        </div>

                    </div>

                    <div class="col-md-2 search-box-height"> 
                        <input type="text" value="<?php if(isset($search_orderid)){echo $search_orderid;}?>" placeholder="<?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_REQUEST_ID',$langarray) ?>" id="search_orderid" name="search_orderid" class=" form-control"> 
                    </div>
                    <!-- <div class="col-md-2 search-box-height" id="data_1">
                        <div class="form-group" >
                            <div class="input-group date more-padd">
                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span><input type="text" class="form-control" value="<?php if(isset($search_requestdate)){echo $search_requestdate;}?>" placeholder="<?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_REQUEST_DATE', $langarray) ?>" id="search_requestdate" name="search_requestdate">
                            </div>
                        </div>
                    </div>  -->
                     <div class="col-md-2 search-box-height"> 
                     <input type="text" value="<?php if(isset($search_program)){echo $search_program;}?>" placeholder="<?= $this->Custom->getLangSettings('ORDER_FIELD_PROGRAM',$langarray) ?>" id="search_program" name="search_program" class=" form-control"> 
                     </div>
                     
                     <div class="col-md-2 search-box-height"> 
                     <input type="text" value="<?php if(isset($search_project)){echo $search_project;}?>" placeholder="<?= $this->Custom->getLangSettings('ORDER_FIELD_PROJECT',$langarray) ?>" id="search_program" name="search_project" class=" form-control"> 
                     </div> 
    
     
     <div class="col-md-2 search-box-height">
     <div class="form-group search-mar">
         <?php
         if (isset($requestor)) {
             $valrole = $requestor;
         } else {
             $valrole = '';
         }
         ?>
         <?php echo $this->Form->control('requestor', ['required' => false, 'options' => $requestor_array, 'class' => 'chosen-select form-control', 'value' => $valrole, 'label' => false, 'empty' => $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_REQUESTER',$langarray)]); ?>
     </div>
     </div>
    <div class="col-md-2 search-box-height">
    <div class="form-group search-mar">
         <?php
         if (isset($orderstatus)) {
             $valstatus = $orderstatus;
         } else {
             $valstatus = '';
         }
         $showstatus = ($user_main_role_id == 4) ? $accountant_status : $status_all;
         ?>
         <?php echo $this->Form->control('orderstatus', ['required' => false, 'options' => $showstatus, 'class' => 'form-control ', 'value' => $valstatus, 'label' => false, 'empty' => $this->Custom->getLangSettings('COMMON_STATUS',$langarray)]); ?>
     </div>
     </div>
 
     <div class="col-md-2 search-box-height">
     <div class="form-group search-mar">
         <?php
         if (isset($owner)) {
             $valown = $owner;
         } else {
             $valown = '';
         }
         ?>
         <?php echo $this->Form->control('owner', ['required' => false, 'options' => $owner_array, 'class' => 'form-control ', 'value' => $valown, 'label' => false, 'empty' => $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_OWNER',$langarray)]); ?>
     </div>
     </div>
   <div class="col-md-2 search-box-height">
   <div class="form-group search-mar">
         <?php
         if (isset($search_organization)) {
             $valorg = $search_organization;
         } else {
             //$valorg = ($user['business_unit']) ? $user['business_unit'] : "";
             $valorg = '';
         }
         ?>
         <?php echo $this->Form->control('search_organization', ['required' => false, 'options' => $organization, 'class' => 'form-control ','id' => 'search-organization', 'value' => $valorg, 'label' => false, 'empty' => $this->Custom->getLangSettings('USER_FIELD_ORGANIZATION',$langarray)]); ?>
     </div>
     </div>
    <?php
    $style = "none";
    if(!empty($valorg) || $valorg != ''){
        $style = "";
    }
    ?>
   <div class="col-md-2 search-box-height" id="searchDepartment" style="display:<?= $style ?>">
   <div class="form-group search-mar">
         <?php
         if(isset($_GET['clear'])){
              $valdprt = "";  
         }
         else if (isset($search_department)) {
             $valdprt = $search_department;
         } else {
             if(!in_array($user_main_role_id,array(1,5))) {
             $valdprt = ($user['department']) ? $user['department'] : "";
             }
             else
             {
               $valdprt = "";  
             }
         }
         //$department  = array(); //redifined 
         ?>
         <?php if(isset($sortedDepartments)){
            $valsortedDepartments =  $sortedDepartments;
            }else{
                 $valsortedDepartments =  array();
            } ?> 
         <?php echo $this->Form->control('search_department', ['required' => false, 'options' => $valsortedDepartments, 'class' => 'form-control ','id' => 'search-department','value' => $valdprt, 'label' => false, 'empty' => $this->Custom->getLangSettings('USER_FIELD_DEPARTMENT',$langarray)]); ?>
     </div>
     </div>


     <div class="col-md-2 search-box-height">
        <div class="form-group" >
            <div class="input-group date more-padd">
                <span class="input-group-addon"><i class="fa fa-calendar"></i></span><input type="text" id="search_from" class="form-control" value="<?php if(isset($search_requestdate_from)){echo $search_requestdate_from;}?>" placeholder="<?= $this->Custom->getLangSettings('SEARCH_FROM_DATE', $langarray) ?>" name="search_requestdate_from">
            </div>
        </div>
    </div> 
    <div class="col-md-2 search-box-height">
        <div class="form-group" >
            <div class="input-group date more-padd">
                <span class="input-group-addon"><i class="fa fa-calendar"></i></span><input type="text" id="search_to" class="form-control" value="<?php if(isset($search_requestdate_to)){echo $search_requestdate_to;}?>" placeholder="<?= $this->Custom->getLangSettings('SEARCH_TO_DATE', $langarray) ?>" name="search_requestdate_to">
            </div>
        </div>
    </div>
    <div class="col-md-2 search-box-height">
        <div class="form-group search-mar">
            <?php echo $this->Form->control('requestype', ['required' => false, 'options' => $request_type, 'class' => 'form-control ', 'value' => $requestype, 'label' => false]); ?>
         </div>
    </div>



        
         <div class="col-md-2 order-search text-right top-margin">
                                               <?php echo $this->Form->button($this->Custom->getLangSettings('ORDERS_LISTING_SEARCH_BUTTON',$langarray), ['class'=>"btn btn-primary","name" => "submit" ,"value" => "submit" ,'id'=>"search_filter",'title' =>  $this->Custom->getLangSettings('ORDERS_LISTING_SEARCH_BUTTON', $helptextlangarray)]); ?>
                <?php //echo $this->Html->link($this->Custom->getLangSettings('COMMON_CLEAR',$langarray), array('controller' => 'orders', 'action' => 'index'), array('class' => 'btn btn-white')); ?>
               <?php echo $this->Form->button($this->Custom->getLangSettings('ORDERS_LISTING_CLEAR_SEARCH_BUTTON',$langarray), ['class'=>"btn btn-primary","name" => "clear" ,"value" => "clear" ,'id'=>"search_filter",'title' =>  $this->Custom->getLangSettings('ORDERS_LISTING_CLEAR_SEARCH_BUTTON', $helptextlangarray)]); ?>
                  <input type = "hidden" name = "template" value = '<?=(int)$temp_value; ?>'>    
                                    <?= $this->Form->end() ?>
                                               </div>
 </div>
 </div>
 </div>
 </div> 
  <!-- export all button -->
 <div class="row">
        <div class="col-lg-3 export-all">
           <?= $this->Form->create(null, ['class' => 'form-horizontal text-left','id' => 'ExportAll','type'=>'get','url'=>Router::url(['controller'=>'orders','action'=>'orderExportAllDownload'],true)]) ?>
                    <div style="display:none;"> 
                        <?php if(isset($searchordersiteid)){
                                    $searchordersiteids =  $searchordersiteid;
                                }else{
                                    $searchordersiteids =  '';
                                } ?> 
                            <?php echo $this->Form->control('site_id', ['required'=>false,'multiple' => 'multiple','options'=>$sites,'class' => 'chosen-select sites' ,'value' => $searchordersiteids, 'label' => false,'data-placeholder'=> "Select Sites" ]); ?>
                         
                            <input type="text" value="<?php if(isset($search_orderid)){echo $search_orderid;}?>" placeholder="<?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_REQUEST_ID',$langarray) ?>" id="search_orderid" name="search_orderid" class=" form-control"> 
                    
                            <input type="text" class="form-control" value="<?php if(isset($search_requestdate)){echo $search_requestdate;}?>" placeholder="<?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_REQUEST_DATE', $langarray) ?>" id="search_requestdate" name="search_requestdate">
                    
                            <input type="text" value="<?php if(isset($search_program)){echo $search_program;}?>" placeholder="<?= $this->Custom->getLangSettings('ORDER_FIELD_PROGRAM',$langarray) ?>" id="search_program" name="search_program" class=" form-control">

                            <input type="text" value="<?php if(isset($search_project)){echo $search_project;}?>" placeholder="<?= $this->Custom->getLangSettings('ORDER_FIELD_PROJECT',$langarray) ?>" id="search_program" name="search_project" class=" form-control">
                    
                        <?php if(isset($requestor)) {
                                $valrole = $requestor;
                            } else {
                                $valrole = '';
                            } ?>
                            <?php echo $this->Form->control('requestor', ['required' => false, 'options' => $requestor_array, 'class' => 'chosen-select form-control', 'value' => $valrole, 'label' => false, 'empty' => $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_REQUESTER',$langarray)]); ?>
                        
                        <?php if (isset($orderstatus)) {
                            $valstatus = $orderstatus;
                            } else {
                                $valstatus = '';
                            }
                            $showstatus = ($user_main_role_id == 4) ? $accountant_status : $status_all; ?>
                            <?php echo $this->Form->control('orderstatus', ['required' => false, 'options' => $showstatus, 'class' => 'form-control ', 'value' => $valstatus, 'label' => false, 'empty' => $this->Custom->getLangSettings('COMMON_STATUS',$langarray)]); ?>
     
     
                        <?php if (isset($owner)) {
                            $valown = $owner;
                            } else {
                                $valown = '';
                            } ?>
                            <?php echo $this->Form->control('owner', ['required' => false, 'options' => $owner_array, 'class' => 'form-control ', 'value' => $valown, 'label' => false, 'empty' => $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_OWNER',$langarray)]); ?>
     
     
                        <?php if (isset($search_organization)) {
                            $valorg = $search_organization;
                            } else {
                                //$valorg = ($user['business_unit']) ? $user['business_unit'] : "";
                                $valorg = '';
                            } ?>
                            <?php echo $this->Form->control('search_organization', ['required' => false, 'options' => $organization, 'class' => 'form-control ','id' => 'search-organization', 'value' => $valorg, 'label' => false, 'empty' => $this->Custom->getLangSettings('USER_FIELD_ORGANIZATION',$langarray)]); ?>
                            
                        <?php $style = "none";
                            if(!empty($valorg) || $valorg != ''){
                                $style = "";
                            } ?>
    
                        <?php if(isset($_GET['clear'])){
                            $valdprt = "";  
                            }
                            else if (isset($search_department)) {
                                $valdprt = $search_department;
                            } else {
                                if(!in_array($user_main_role_id,array(1,5))) {
                                $valdprt = ($user['department']) ? $user['department'] : "";
                                }
                                else
                                {
                                $valdprt = "";  
                                }
                            }
                            //$department  = array(); //redifined  ?>
                        <?php if(isset($sortedDepartments)){
                            $valsortedDepartments =  $sortedDepartments;
                            }else{
                                $valsortedDepartments =  array();
                            } ?> 
                                <?php echo $this->Form->control('search_department', ['required' => false, 'options' => $valsortedDepartments, 'class' => 'form-control ','id' => 'search-department','value' => $valdprt, 'label' => false, 'empty' => $this->Custom->getLangSettings('USER_FIELD_DEPARTMENT',$langarray)]); ?>
     
                            <input type="text" id="search_from" class="form-control" value="<?php if(isset($search_requestdate_from)){echo $search_requestdate_from;}?>" placeholder="<?= $this->Custom->getLangSettings('SEARCH_FROM_DATE', $langarray) ?>" name="search_requestdate_from">

                            <input type="text" id="search_to" class="form-control" value="<?php if(isset($search_requestdate_to)){echo $search_requestdate_to;}?>" placeholder="<?= $this->Custom->getLangSettings('SEARCH_TO_DATE', $langarray) ?>" name="search_requestdate_to">
                            <?php echo $this->Form->control('requestype', ['required' => false, 'options' => $request_type, 'class' => 'form-control ', 'value' => $requestype, 'label' => false]); ?>
                            
                        <?php if (isset($template)) {
                                    $valtemplate = $template;
                                } else {
                                    $valtemplate = 0;
                                } ?>
                            <?php echo $this->Form->control('template', ['required' => false, 'options' => array(0 => 'Single Line Template',1 => 'Old Template'), 'value' => $valtemplate , 'id' => 'export_template','class' => 'form-control', 'label' => false]); ?>
                    </div>
     
                            <input type="submit" class="btn btn-sm btn-primary export-all text-right ExportAllButton" value="Export All Section">
                        <?= $this->Form->end() ?>
        </div>
</div> 
<!-- export all button end -->
 <div class = "row">
    <div class = "col-sm-3">
    <?php if (isset($template)) {
             $valtemplate = $template;
         } else {
             $valtemplate = 0;
         } ?>
        <?= $this->Form->create(null, ['class' => 'form-horizontal text-left','id' => 'selectTemplate','type'=>'get']) ?>

   <div style="display:none;">                         <?php if(isset($searchordersiteid)){
                                    $searchordersiteids =  $searchordersiteid;
                                }else{
                                    $searchordersiteids =  '';
                                }
                            ?> 
                            <?php echo $this->Form->control('site_id', ['required'=>false,'multiple' => 'multiple','options'=>$sites,'class' => 'chosen-select sites' ,'value' => $searchordersiteids, 'label' => false,'data-placeholder'=> "Select Sites" ]); ?>
                         
                        <input type="text" value="<?php if(isset($search_orderid)){echo $search_orderid;}?>" placeholder="<?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_REQUEST_ID',$langarray) ?>" id="search_orderid" name="search_orderid" class=" form-control"> 
                    
                    <input type="text" class="form-control" value="<?php if(isset($search_requestdate)){echo $search_requestdate;}?>" placeholder="<?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_REQUEST_DATE', $langarray) ?>" id="search_requestdate" name="search_requestdate">
                    
                    <input type="text" value="<?php if(isset($search_program)){echo $search_program;}?>" placeholder="<?= $this->Custom->getLangSettings('ORDER_FIELD_PROGRAM',$langarray) ?>" id="search_program" name="search_program" class=" form-control">
                    <input type="text" value="<?php if(isset($search_project)){echo $search_project;}?>" placeholder="<?= $this->Custom->getLangSettings('ORDER_FIELD_PROJECT',$langarray) ?>" id="search_program" name="search_project" class=" form-control">
                    
         <?php
         if (isset($requestor)) {
             $valrole = $requestor;
         } else {
             $valrole = '';
         }
         ?>
         <?php echo $this->Form->control('requestor', ['required' => false, 'options' => $requestor_array, 'class' => 'chosen-select form-control', 'value' => $valrole, 'label' => false, 'empty' => $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_REQUESTER',$langarray)]); ?>
     
     
         <?php
         if (isset($orderstatus)) {
             $valstatus = $orderstatus;
         } else {
             $valstatus = '';
         }
         $showstatus = ($user_main_role_id == 4) ? $accountant_status : $status_all;
         ?>
         <?php echo $this->Form->control('orderstatus', ['required' => false, 'options' => $showstatus, 'class' => 'form-control ', 'value' => $valstatus, 'label' => false, 'empty' => $this->Custom->getLangSettings('COMMON_STATUS',$langarray)]); ?>
     
     
         <?php
         if (isset($owner)) {
             $valown = $owner;
         } else {
             $valown = '';
         }
         ?>
         <?php echo $this->Form->control('owner', ['required' => false, 'options' => $owner_array, 'class' => 'form-control ', 'value' => $valown, 'label' => false, 'empty' => $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_OWNER',$langarray)]); ?>
     
     
         <?php
         if (isset($search_organization)) {
             $valorg = $search_organization;
         } else {
             //$valorg = ($user['business_unit']) ? $user['business_unit'] : "";
             $valorg = '';
         }
         ?>
         <?php echo $this->Form->control('search_organization', ['required' => false, 'options' => $organization, 'class' => 'form-control ','id' => 'search-organization', 'value' => $valorg, 'label' => false, 'empty' => $this->Custom->getLangSettings('USER_FIELD_ORGANIZATION',$langarray)]); ?>
     
     
    <?php
    $style = "none";
    if(!empty($valorg) || $valorg != ''){
        $style = "";
    }
    ?>
    
         <?php
         if(isset($_GET['clear'])){
              $valdprt = "";  
         }
         else if (isset($search_department)) {
             $valdprt = $search_department;
         } else {
             if(!in_array($user_main_role_id,array(1,5))) {
             $valdprt = ($user['department']) ? $user['department'] : "";
             }
             else
             {
               $valdprt = "";  
             }
         }
         //$department  = array(); //redifined 
         ?>
         <?php if(isset($sortedDepartments)){
            $valsortedDepartments =  $sortedDepartments;
            }else{
                 $valsortedDepartments =  array();
            } ?> 
         <?php echo $this->Form->control('search_department', ['required' => false, 'options' => $valsortedDepartments, 'class' => 'form-control ','id' => 'search-department','value' => $valdprt, 'label' => false, 'empty' => $this->Custom->getLangSettings('USER_FIELD_DEPARTMENT',$langarray)]); ?>
     
     <input type="text" id="search_from" class="form-control" value="<?php if(isset($search_requestdate_from)){echo $search_requestdate_from;}?>" placeholder="<?= $this->Custom->getLangSettings('SEARCH_FROM_DATE', $langarray) ?>" name="search_requestdate_from">
     <input type="text" id="search_to" class="form-control" value="<?php if(isset($search_requestdate_to)){echo $search_requestdate_to;}?>" placeholder="<?= $this->Custom->getLangSettings('SEARCH_TO_DATE', $langarray) ?>" name="search_requestdate_to">
     <?php echo $this->Form->control('requestype', ['required' => false, 'options' => $request_type, 'class' => 'form-control ', 'value' => $requestype, 'label' => false]); ?>
    
     
    </div> 
    <?php if (isset($template)) {
             $valtemplate = $template;
         } else {
             $valtemplate = 0;
         } ?>
        <?php echo $this->Form->control('template', ['required' => false, 'options' => array(0 => 'Single Line Template',1 => 'Old Template'), 'value' => $valtemplate , 'id' => 'export_template','class' => 'form-control', 'label' => false]); ?>

        
     </div>
     <div class = "col-sm-3">
        <?= $this->Form->button($this->Custom->getLangSettings('ORDERS_SELECT_BUTTON',$langarray), ['class'=>"btn btn-primary","name" => "" ,"value" => "" ,'id'=>"search_filter",'title' =>  $this->Custom->getLangSettings('ORDERS_SELECT_BUTTON', $helptextlangarray)]); ?>
     </div>
     <!-- <div class="btn-group">
    <button class="btn btn-info btn-sm text-right" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Select Template
    <span class="caret"></span></button>
    <ul class="dropdown-menu">
    <li><a href = "<?=Router::Url(['controller'=>'orders','action'=>'ordersExport','old']);?>">Old Template</a></li>
    <li><a href = "<?=Router::Url(['controller'=>'orders','action'=>'ordersExport','new']);?>">New Template</a></li> 
    </ul>
    </div> -->
    <?= $this->Form->end() ?>
</div><br>
                <?php 
                if ($template == 1) {
                //    exit;
                $html = "";
                $html = '<thead>
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">' . $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) . '</th>
                                    <th scope="col">'. $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_REQUEST_ID',$langarray).'</th>
                                    <th scope="col">'. $this->Custom->getLangSettings('ORDER_FIELD_PROGRAM',$langarray). '</th>
                                    <th scope="col">'. $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_REQUESTER',$langarray) . '</th>
                                    <th scope="col">'. $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_OWNER',$langarray) . '</th>
                                    <th scope="col">'. $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_REQUEST_DATE',$langarray) . '</th>
                                    <th scope="col">'. $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_PROCESSING_COMPLETED_DATE',$langarray) . '</th>
                                    <th scope="col">'. $this->Custom->getLangSettings('SHIPPED_DATE',$langarray) . '</th>
                                    <th scope="col">'. $this->Custom->getLangSettings('ORDER_WAFER_COUNT',$langarray) . '</th>
                                    <th scope="col">'. $this->Custom->getLangSettings('COMMON_STATUS',$langarray) . '</th>
                                    <!-- <th scope="col">'. $this->Custom->getLangSettings('TIME_AT_STATUS',$langarray) . '</th> -->
                                    <th scope="col">'. $this->Custom->getLangSettings('PROJECT_NUMBER',$langarray) . '</th>
                                    <th scope="col">'. $this->Custom->getLangSettings('ORDER_FIELD_DEPT_CODE',$langarray) . '</th>
                                    <th scope="col">'. $this->Custom->getLangSettings('ORDER_FIELD_PROJECT',$langarray) . '</th>'; ?>
                                      <?php if(Configure::read('tag_enable') == 0){ 
                                 $html .= '<th scope="col">'. $this->Custom->getLangSettings('TAG_NAME',$langarray) . '</th>'; ?>
                                        <?php } 
                                  $html .=    '<th scope="col">'. $this->Custom->getLangSettings('BUSINESS_UNITE_BU',$langarray) . '</th>
                                    <th scope="col">'. $this->Custom->getLangSettings('ORDER_FIELD_APPROVER_MANAGER',$langarray) . '</th>
                                    <th scope="col">'. $this->Custom->getLangSettings('ORDER_PHONE_NUMBER',$langarray) . '</th>
                                    <th scope="col">'. $this->Custom->getLangSettings('ORDER_FIELD_EXPIDITE_FLAG',$langarray) . '</th>
                                    <th scope="col">'. $this->Custom->getLangSettings('ORDER_FIELD_CONFIDENTIAL_LEVEL',$langarray) . '</th>
                                    <th scope="col">'. $this->Custom->getLangSettings('ORDER_FIELD_DESIRED_DELIVERY_DATE',$langarray) . '</th>
                                    <th scope="col">'. $this->Custom->getLangSettings('ORDER_FIELD_COMMITTED_DELIVERY_DATE',$langarray) . '</th>
                                    <th scope="col">'. $this->Custom->getLangSettings('ORDER_FIELD_INTERNAL_PRIORITY',$langarray) . '</th>
                                    <th scope="col">'. $this->Custom->getLangSettings('ORDER_FIELD_SHIPPING_TO',$langarray) . '</th>
                                    <th scope="col">'. $this->Custom->getLangSettings('ORDER_FIELD_WAFER_PROVIDED_BY',$langarray) . '</th>
                                    <th scope="col">'. $this->Custom->getLangSettings('ORDER_FIELD_COMING_FROM',$langarray) . '</th>
                                    <th scope="col">'. $this->Custom->getLangSettings('ORDER_FIELD_COAT_CHECK',$langarray) . '</th>
                                    <th scope="col">'. $this->Custom->getLangSettings('ORDER_FIELD_WAFER_TYPE',$langarray) . '</th>
                                    <th scope="col">'. $this->Custom->getLangSettings('ORDER_FIELD_IS_CHARGEABLE',$langarray) . '</th>
                                    <th scope="col">'. $this->Custom->getLangSettings('ORDER_FIELD_ASSIGN_LOT_ID',$langarray) . '</th>
                                    <th scope="col">'. $this->Custom->getLangSettings('ORDER_FIELD_PRIORITY',$langarray) . '</th>
                                    <!-- <th scope="col">'. $this->Custom->getLangSettings('RECIPE_FIELD_NAME',$langarray) .' / '.$this->Custom->getLangSettings('RECIPE_FIELD_ID',$langarray) . '</th>
                                    <th scope="col">'. $this->Custom->getLangSettings('ORDER_LOT_TEXT',$langarray) . '</th> -->
                                </tr>
                            </thead>'; 
                            }
                            else {

                            $html = '<thead>
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">' . $this->Custom->getLangSettings('SITE_NAME_FIELD_TYPE',$langarray) . '</th>
                                    <th scope="col">'. $this->Custom->getLangSettings('ORDER_FIELD_PROGRAM',$langarray). '</th>
                                    <th scope="col">'. $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_REQUEST_ID',$langarray).'</th>
                                    <th scope="col">'. $this->Custom->getLangSettings('PROJECT_NUMBER',$langarray) . '</th>
                                    <th scope="col">'. $this->Custom->getLangSettings('ORDER_FIELD_DEPT_CODE',$langarray) . '</th>
                                    <th scope="col">'. $this->Custom->getLangSettings('ORDER_FIELD_PROJECT',$langarray) . '</th>';
                                     ?>
                                    <?php if(Configure::read('tag_enable') == 0){ 
                                 $html .=     '<th scope="col">'. $this->Custom->getLangSettings('TAG_NAME',$langarray) . '</th>'; ?>
                                    <?php  } 
                                 $html .=     '<th scope="col">Company</th>
                                    <th scope="col">'. $this->Custom->getLangSettings('BUSINESS_UNITE_BU',$langarray) . '</th>
                                    <th scope="col">'.$this->Custom->getLangSettings('ORDER_FIELD_ORDER_FOR',$langarray) .'</th>
                                    <th scope="col">' . $this->Custom->getLangSettings('ORDER_FIELD_ENGINEER_IN_CHARGE',$langarray) . '</th>
                                    <th scope="col">' . $this->Custom->getLangSettings('ORDER_FIELD_APPROVER_MANAGER',$langarray) . '</th>
                                    <th scope="col">' . $this->Custom->getLangSettings('ORDER_PHONE_NUMBER',$langarray) . '</th>
                                    <th scope="col">' . $this->Custom->getLangSettings('ORDER_FIELD_EXPIDITE_FLAG',$langarray) . '</th>
                                    <th scope="col">' . $this->Custom->getLangSettings('ORDER_FIELD_CONFIDENTIAL_LEVEL',$langarray) . '</th>
                                    <th scope="col">' . $this->Custom->getLangSettings('ORDER_FIELD_DESIRED_DELIVERY_DATE',$langarray) . '</th>
                                    <th scope="col">' . $this->Custom->getLangSettings('ORDER_FIELD_COMMITTED_DELIVERY_DATE',$langarray) . '</th>
                                    <th scope="col">' . $this->Custom->getLangSettings('SHIPPED_DATE',$langarray) . '</th>
                                    <!-- for processing and pending manager approval start date , start -->
                                    <th scope="col">Starting process date</th>
                                    <th scope="col">Moving to manager approval date</th>
                                    <!-- // for processing and pending manager approval start date , start  -->
                                    <th scope="col">' . $this->Custom->getLangSettings('ORDER_FIELD_INTERNAL_PRIORITY',$langarray) . '</th>
                                    <th scope="col">' . $this->Custom->getLangSettings('ORDER_FIELD_SHIPPING_TO',$langarray) . '</th>
                                    <th scope="col">' . $this->Custom->getLangSettings('ORDER_FIELD_WAFER_PROVIDED_BY',$langarray) . '</th>
                                    <th scope="col">' . $this->Custom->getLangSettings('ORDER_FIELD_COMING_FROM',$langarray) . '</th>
                                    
                                    <th scope="col">' . $this->Custom->getLangSettings('ORDER_FIELD_COAT_CHECK',$langarray) . '</th>
                                    <th scope="col">' . $this->Custom->getLangSettings('ORDER_FIELD_WAFER_TYPE',$langarray) . '</th>
                                    <th scope="col">' . $this->Custom->getLangSettings('ORDER_FIELD_IS_CHARGEABLE',$langarray) . '</th>
                                    <th scope="col">' . $this->Custom->getLangSettings('ORDER_FIELD_ASSIGN_LOT_ID',$langarray) . '</th>
                                    <th scope="col">' . $this->Custom->getLangSettings('ORDER_FIELD_IDT_NUMBER',$langarray) . '</th>
                                    <th scope="col">Lot Number</th>
                                    <th scope="col">'. $this->Custom->getLangSettings('ORDER_WAFER_COUNT',$langarray) . '</th>
                                    <th scope="col">'. $this->Custom->getLangSettings('COMMON_STATUS',$langarray) . '</th>
                                    <th scope="col">'. $this->Custom->getLangSettings('ORDER_FIELD_PRIORITY',$langarray) . '</th>
                                    <th scope="col">'. $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_REQUEST_DATE',$langarray) . '</th>
                                    <th scope="col"> TTCA Wafer Cost(USD)</th>
                                    <th scope="col">TTCA Process Cost(USD)</th>
                                    <th scope="col">TTCA Markup Cost(USD)</th>
                                    <th scope="col">TTCA Total Cost(USD)</th>
                                    <th scope="col">CRD Wafer Cost(YEN)</th>
                                    <th scope="col">CRD Process Cost(YEN)</th>
                                    <th scope="col">CRD Markup Cost(YEN)</th>
                                    <th scope="col">CRD Total Cost(YEN)</th>
                                    <th scope="col">TIA Wafer Cost(YEN)</th>
                                    <th scope="col">TIA Process Cost(YEN)</th>
                                    <th scope="col">TIA Management Cost(YEN)</th>
                                    <th scope="col">TIA Total Cost(YEN)</th>
                                    </tr>
                            </thead>'; } ?>
 <?php // print_r($condition); die(); ?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('ORDER_MANAGE_TITLE_PENDING_EXPORT',$langarray) ?>
                        <?php $languageSetting  = $this->viewVars['lang_record']; ?>
                    </h5>
                </div>
                <div class="ibox-content">
                    <div class="table-responsive">
                      
                    
                    <?= $this->Form->create(null, ['class' => 'form-horizontal text-left','id' => 'pendingExport','type'=>'get','url'=>['controller'=>'orders','action'=>'orderExportDownload','Pending']]) ?>

   <div style="display:none;">                         <?php if(isset($searchordersiteid)){
                                    $searchordersiteids =  $searchordersiteid;
                                }else{
                                    $searchordersiteids =  '';
                                }
                            ?> 
                            <?php echo $this->Form->control('site_id', ['required'=>false,'multiple' => 'multiple','options'=>$sites,'class' => 'chosen-select sites' ,'value' => $searchordersiteids, 'label' => false,'data-placeholder'=> "Select Sites" ]); ?>
                         
                        <input type="text" value="<?php if(isset($search_orderid)){echo $search_orderid;}?>" placeholder="<?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_REQUEST_ID',$langarray) ?>" id="search_orderid" name="search_orderid" class=" form-control"> 
                    
                    <input type="text" class="form-control" value="<?php if(isset($search_requestdate)){echo $search_requestdate;}?>" placeholder="<?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_REQUEST_DATE', $langarray) ?>" id="search_requestdate" name="search_requestdate">
                    
                    <input type="text" value="<?php if(isset($search_program)){echo $search_program;}?>" placeholder="<?= $this->Custom->getLangSettings('ORDER_FIELD_PROGRAM',$langarray) ?>" id="search_program" name="search_program" class=" form-control">
                    <input type="text" value="<?php if(isset($search_project)){echo $search_project;}?>" placeholder="<?= $this->Custom->getLangSettings('ORDER_FIELD_PROJECT',$langarray) ?>" id="search_program" name="search_project" class=" form-control">
                    
         <?php
         if (isset($requestor)) {
             $valrole = $requestor;
         } else {
             $valrole = '';
         }
         ?>
         <?php echo $this->Form->control('requestor', ['required' => false, 'options' => $requestor_array, 'class' => 'chosen-select form-control', 'value' => $valrole, 'label' => false, 'empty' => $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_REQUESTER',$langarray)]); ?>
     
     
         <?php
         if (isset($orderstatus)) {
             $valstatus = $orderstatus;
         } else {
             $valstatus = '';
         }
         $showstatus = ($user_main_role_id == 4) ? $accountant_status : $status_all;
         ?>
         <?php echo $this->Form->control('orderstatus', ['required' => false, 'options' => $showstatus, 'class' => 'form-control ', 'value' => $valstatus, 'label' => false, 'empty' => $this->Custom->getLangSettings('COMMON_STATUS',$langarray)]); ?>
     
     
         <?php
         if (isset($owner)) {
             $valown = $owner;
         } else {
             $valown = '';
         }
         ?>
         <?php echo $this->Form->control('owner', ['required' => false, 'options' => $owner_array, 'class' => 'form-control ', 'value' => $valown, 'label' => false, 'empty' => $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_OWNER',$langarray)]); ?>
     
     
         <?php
         if (isset($search_organization)) {
             $valorg = $search_organization;
         } else {
             //$valorg = ($user['business_unit']) ? $user['business_unit'] : "";
             $valorg = '';
         }
         ?>
         <?php echo $this->Form->control('search_organization', ['required' => false, 'options' => $organization, 'class' => 'form-control ','id' => 'search-organization', 'value' => $valorg, 'label' => false, 'empty' => $this->Custom->getLangSettings('USER_FIELD_ORGANIZATION',$langarray)]); ?>
     
     
    <?php
    $style = "none";
    if(!empty($valorg) || $valorg != ''){
        $style = "";
    }
    ?>
    
         <?php
         if(isset($_GET['clear'])){
              $valdprt = "";  
         }
         else if (isset($search_department)) {
             $valdprt = $search_department;
         } else {
             if(!in_array($user_main_role_id,array(1,5))) {
             $valdprt = ($user['department']) ? $user['department'] : "";
             }
             else
             {
               $valdprt = "";  
             }
         }
         //$department  = array(); //redifined 
         ?>
         <?php if(isset($sortedDepartments)){
            $valsortedDepartments =  $sortedDepartments;
            }else{
                 $valsortedDepartments =  array();
            } ?> 
         <?php echo $this->Form->control('search_department', ['required' => false, 'options' => $valsortedDepartments, 'class' => 'form-control ','id' => 'search-department','value' => $valdprt, 'label' => false, 'empty' => $this->Custom->getLangSettings('USER_FIELD_DEPARTMENT',$langarray)]); ?>
     
     <input type="text" id="search_from" class="form-control" value="<?php if(isset($search_requestdate_from)){echo $search_requestdate_from;}?>" placeholder="<?= $this->Custom->getLangSettings('SEARCH_FROM_DATE', $langarray) ?>" name="search_requestdate_from">
     <input type="text" id="search_to" class="form-control" value="<?php if(isset($search_requestdate_to)){echo $search_requestdate_to;}?>" placeholder="<?= $this->Custom->getLangSettings('SEARCH_TO_DATE', $langarray) ?>" name="search_requestdate_to">
     <?php echo $this->Form->control('requestype', ['required' => false, 'options' => $request_type, 'class' => 'form-control ', 'value' => $requestype, 'label' => false]); ?>
     <?php if (isset($template)) {
             $valtemplate = $template;
         } else {
             $valtemplate = 0;
         } ?>
        <?php echo $this->Form->control('template', ['required' => false, 'options' => array(0 => 'Single Line Template',1 => 'Old Template'), 'value' => $valtemplate , 'id' => 'export_template','class' => 'form-control', 'label' => false]); ?>

        
     </div>
     
        <input type="submit" class="btn btn-sm btn-default" value="Excel">
    
    
    <?= $this->Form->end() ?>
                        <table class="table table-striped table-bordered table-hover dataTables-list-buttons" >
                            <?php echo $html; ?>
                            <tbody id="data-grid_processing-1">
                           </tbody>
                        </table>
                    </div> 
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('ORDER_MANAGE_TITLE_PROCESSING_EXPORT',$langarray) ?>
                        <?php $languageSetting  = $this->viewVars['lang_record']; ?>
                    </h5>
                </div>
                <div class="ibox-content">
                    <div class="table-responsive">
                    <?= $this->Form->create(null, ['class' => 'form-horizontal text-left','id' => 'processingExport','type'=>'get','url'=>['controller'=>'orders','action'=>'orderExportDownload','Processing']]) ?>

<div style="display:none;">                         <?php if(isset($searchordersiteid)){
                                 $searchordersiteids =  $searchordersiteid;
                             }else{
                                 $searchordersiteids =  '';
                             }
                         ?> 
                         <?php echo $this->Form->control('site_id', ['required'=>false,'multiple' => 'multiple','options'=>$sites,'class' => 'chosen-select sites' ,'value' => $searchordersiteids, 'label' => false,'data-placeholder'=> "Select Sites" ]); ?>
                      
                     <input type="text" value="<?php if(isset($search_orderid)){echo $search_orderid;}?>" placeholder="<?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_REQUEST_ID',$langarray) ?>" id="search_orderid" name="search_orderid" class=" form-control"> 
                 
                 <input type="text" class="form-control" value="<?php if(isset($search_requestdate)){echo $search_requestdate;}?>" placeholder="<?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_REQUEST_DATE', $langarray) ?>" id="search_requestdate" name="search_requestdate">
                 
                 <input type="text" value="<?php if(isset($search_program)){echo $search_program;}?>" placeholder="<?= $this->Custom->getLangSettings('ORDER_FIELD_PROGRAM',$langarray) ?>" id="search_program" name="search_program" class=" form-control">
                 <input type="text" value="<?php if(isset($search_project)){echo $search_project;}?>" placeholder="<?= $this->Custom->getLangSettings('ORDER_FIELD_PROJECT',$langarray) ?>" id="search_program" name="search_project" class=" form-control">
                 
      <?php
      if (isset($requestor)) {
          $valrole = $requestor;
      } else {
          $valrole = '';
      }
      ?>
      <?php echo $this->Form->control('requestor', ['required' => false, 'options' => $requestor_array, 'class' => 'chosen-select form-control', 'value' => $valrole, 'label' => false, 'empty' => $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_REQUESTER',$langarray)]); ?>
  
  
      <?php
      if (isset($orderstatus)) {
          $valstatus = $orderstatus;
      } else {
          $valstatus = '';
      }
      $showstatus = ($user_main_role_id == 4) ? $accountant_status : $status_all;
      ?>
      <?php echo $this->Form->control('orderstatus', ['required' => false, 'options' => $showstatus, 'class' => 'form-control ', 'value' => $valstatus, 'label' => false, 'empty' => $this->Custom->getLangSettings('COMMON_STATUS',$langarray)]); ?>
  
  
      <?php
      if (isset($owner)) {
          $valown = $owner;
      } else {
          $valown = '';
      }
      ?>
      <?php echo $this->Form->control('owner', ['required' => false, 'options' => $owner_array, 'class' => 'form-control ', 'value' => $valown, 'label' => false, 'empty' => $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_OWNER',$langarray)]); ?>
  
  
      <?php
      if (isset($search_organization)) {
          $valorg = $search_organization;
      } else {
          //$valorg = ($user['business_unit']) ? $user['business_unit'] : "";
          $valorg = '';
      }
      ?>
      <?php echo $this->Form->control('search_organization', ['required' => false, 'options' => $organization, 'class' => 'form-control ','id' => 'search-organization', 'value' => $valorg, 'label' => false, 'empty' => $this->Custom->getLangSettings('USER_FIELD_ORGANIZATION',$langarray)]); ?>
  
  
 <?php
 $style = "none";
 if(!empty($valorg) || $valorg != ''){
     $style = "";
 }
 ?>
 
      <?php
      if(isset($_GET['clear'])){
           $valdprt = "";  
      }
      else if (isset($search_department)) {
          $valdprt = $search_department;
      } else {
          if(!in_array($user_main_role_id,array(1,5))) {
          $valdprt = ($user['department']) ? $user['department'] : "";
          }
          else
          {
            $valdprt = "";  
          }
      }
      //$department  = array(); //redifined 
      ?>
      <?php if(isset($sortedDepartments)){
         $valsortedDepartments =  $sortedDepartments;
         }else{
              $valsortedDepartments =  array();
         } ?> 
      <?php echo $this->Form->control('search_department', ['required' => false, 'options' => $valsortedDepartments, 'class' => 'form-control ','id' => 'search-department','value' => $valdprt, 'label' => false, 'empty' => $this->Custom->getLangSettings('USER_FIELD_DEPARTMENT',$langarray)]); ?>
  
  <input type="text" id="search_from" class="form-control" value="<?php if(isset($search_requestdate_from)){echo $search_requestdate_from;}?>" placeholder="<?= $this->Custom->getLangSettings('SEARCH_FROM_DATE', $langarray) ?>" name="search_requestdate_from">
  <input type="text" id="search_to" class="form-control" value="<?php if(isset($search_requestdate_to)){echo $search_requestdate_to;}?>" placeholder="<?= $this->Custom->getLangSettings('SEARCH_TO_DATE', $langarray) ?>" name="search_requestdate_to">
  <?php echo $this->Form->control('requestype', ['required' => false, 'options' => $request_type, 'class' => 'form-control ', 'value' => $requestype, 'label' => false]); ?>
  <?php if (isset($template)) {
          $valtemplate = $template;
      } else {
          $valtemplate = 0;
      } ?>
     <?php echo $this->Form->control('template', ['required' => false, 'options' => array(0 => 'Single Line Template',1 => 'Old Template'), 'value' => $valtemplate , 'id' => 'export_template','class' => 'form-control', 'label' => false]); ?>

     
  </div>
  
     <input type="submit" class="btn btn-sm btn-default" value="Excel">
 
 
 <?= $this->Form->end() ?>
 <table class="table table-striped table-bordered table-hover dataTables-list-buttons-procc" >
                        <?php echo $html; ?>
                            <tbody id="data-grid_processing-2">

                            </tbody>
                        </table>
                    </div> 
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('ORDER_MANAGE_TITLE_COMPLETED_EXPORT',$langarray) ?>
                        <?php $languageSetting  = $this->viewVars['lang_record']; ?>
                    </h5>
                </div>
                <div class="ibox-content">
                    <div class="table-responsive">
                    <?= $this->Form->create(null, ['class' => 'form-horizontal text-left','id' => 'completeExport','type'=>'get','url'=>['controller'=>'orders','action'=>'orderExportDownload','Completed']]) ?>

<div style="display:none;">                         <?php if(isset($searchordersiteid)){
                                 $searchordersiteids =  $searchordersiteid;
                             }else{
                                 $searchordersiteids =  '';
                             }
                         ?> 
                         <?php echo $this->Form->control('site_id', ['required'=>false,'multiple' => 'multiple','options'=>$sites,'class' => 'chosen-select sites' ,'value' => $searchordersiteids, 'label' => false,'data-placeholder'=> "Select Sites" ]); ?>
                      
                     <input type="text" value="<?php if(isset($search_orderid)){echo $search_orderid;}?>" placeholder="<?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_REQUEST_ID',$langarray) ?>" id="search_orderid" name="search_orderid" class=" form-control"> 
                 
                 <input type="text" class="form-control" value="<?php if(isset($search_requestdate)){echo $search_requestdate;}?>" placeholder="<?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_REQUEST_DATE', $langarray) ?>" id="search_requestdate" name="search_requestdate">
                 
                 <input type="text" value="<?php if(isset($search_program)){echo $search_program;}?>" placeholder="<?= $this->Custom->getLangSettings('ORDER_FIELD_PROGRAM',$langarray) ?>" id="search_program" name="search_program" class=" form-control">
                 <input type="text" value="<?php if(isset($search_project)){echo $search_project;}?>" placeholder="<?= $this->Custom->getLangSettings('ORDER_FIELD_PROJECT',$langarray) ?>" id="search_program" name="search_project" class=" form-control">
                 
      <?php
      if (isset($requestor)) {
          $valrole = $requestor;
      } else {
          $valrole = '';
      }
      ?>
      <?php echo $this->Form->control('requestor', ['required' => false, 'options' => $requestor_array, 'class' => 'chosen-select form-control', 'value' => $valrole, 'label' => false, 'empty' => $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_REQUESTER',$langarray)]); ?>
  
  
      <?php
      if (isset($orderstatus)) {
          $valstatus = $orderstatus;
      } else {
          $valstatus = '';
      }
      $showstatus = ($user_main_role_id == 4) ? $accountant_status : $status_all;
      ?>
      <?php echo $this->Form->control('orderstatus', ['required' => false, 'options' => $showstatus, 'class' => 'form-control ', 'value' => $valstatus, 'label' => false, 'empty' => $this->Custom->getLangSettings('COMMON_STATUS',$langarray)]); ?>
  
  
      <?php
      if (isset($owner)) {
          $valown = $owner;
      } else {
          $valown = '';
      }
      ?>
      <?php echo $this->Form->control('owner', ['required' => false, 'options' => $owner_array, 'class' => 'form-control ', 'value' => $valown, 'label' => false, 'empty' => $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_OWNER',$langarray)]); ?>
  
  
      <?php
      if (isset($search_organization)) {
          $valorg = $search_organization;
      } else {
          //$valorg = ($user['business_unit']) ? $user['business_unit'] : "";
          $valorg = '';
      }
      ?>
      <?php echo $this->Form->control('search_organization', ['required' => false, 'options' => $organization, 'class' => 'form-control ','id' => 'search-organization', 'value' => $valorg, 'label' => false, 'empty' => $this->Custom->getLangSettings('USER_FIELD_ORGANIZATION',$langarray)]); ?>
  
  
 <?php
 $style = "none";
 if(!empty($valorg) || $valorg != ''){
     $style = "";
 }
 ?>
 
      <?php
      if(isset($_GET['clear'])){
           $valdprt = "";  
      }
      else if (isset($search_department)) {
          $valdprt = $search_department;
      } else {
          if(!in_array($user_main_role_id,array(1,5))) {
          $valdprt = ($user['department']) ? $user['department'] : "";
          }
          else
          {
            $valdprt = "";  
          }
      }
      //$department  = array(); //redifined 
      ?>
      <?php if(isset($sortedDepartments)){
         $valsortedDepartments =  $sortedDepartments;
         }else{
              $valsortedDepartments =  array();
         } ?> 
      <?php echo $this->Form->control('search_department', ['required' => false, 'options' => $valsortedDepartments, 'class' => 'form-control ','id' => 'search-department','value' => $valdprt, 'label' => false, 'empty' => $this->Custom->getLangSettings('USER_FIELD_DEPARTMENT',$langarray)]); ?>
  
  <input type="text" id="search_from" class="form-control" value="<?php if(isset($search_requestdate_from)){echo $search_requestdate_from;}?>" placeholder="<?= $this->Custom->getLangSettings('SEARCH_FROM_DATE', $langarray) ?>" name="search_requestdate_from">
  <input type="text" id="search_to" class="form-control" value="<?php if(isset($search_requestdate_to)){echo $search_requestdate_to;}?>" placeholder="<?= $this->Custom->getLangSettings('SEARCH_TO_DATE', $langarray) ?>" name="search_requestdate_to">
  <?php echo $this->Form->control('requestype', ['required' => false, 'options' => $request_type, 'class' => 'form-control ', 'value' => $requestype, 'label' => false]); ?>
  <?php if (isset($template)) {
          $valtemplate = $template;
      } else {
          $valtemplate = 0;
      } ?>
     <?php echo $this->Form->control('template', ['required' => false, 'options' => array(0 => 'Single Line Template',1 => 'Old Template'), 'value' => $valtemplate , 'id' => 'export_template','class' => 'form-control', 'label' => false]); ?>

     
  </div>
  
     <input type="submit" class="btn btn-sm btn-default" value="Excel">
 
 
 <?= $this->Form->end() ?>
                        <table class="table table-striped table-bordered table-hover dataTables-list-buttons-compl" >
                        <?php echo $html; ?>
                            <tbody id="data-grid_processing-3">

                            </tbody>
                        </table>
                    </div> 
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('ORDER_MANAGE_TITLE_CANCELLED_EXPORT',$langarray) ?>
                        <?php $languageSetting  = $this->viewVars['lang_record']; ?>
                    </h5>
                </div>
                <div class="ibox-content">
                    <div class="table-responsive">
                    <?= $this->Form->create(null, ['class' => 'form-horizontal text-left','id' => 'cancelExport','type'=>'get','url'=>['controller'=>'orders','action'=>'orderExportDownload','Cancelled']]) ?>

<div style="display:none;">                         <?php if(isset($searchordersiteid)){
                                 $searchordersiteids =  $searchordersiteid;
                             }else{
                                 $searchordersiteids =  '';
                             }
                         ?> 
                         <?php echo $this->Form->control('site_id', ['required'=>false,'multiple' => 'multiple','options'=>$sites,'class' => 'chosen-select sites' ,'value' => $searchordersiteids, 'label' => false,'data-placeholder'=> "Select Sites" ]); ?>
                      
                     <input type="text" value="<?php if(isset($search_orderid)){echo $search_orderid;}?>" placeholder="<?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_REQUEST_ID',$langarray) ?>" id="search_orderid" name="search_orderid" class=" form-control"> 
                 
                 <input type="text" class="form-control" value="<?php if(isset($search_requestdate)){echo $search_requestdate;}?>" placeholder="<?= $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_REQUEST_DATE', $langarray) ?>" id="search_requestdate" name="search_requestdate">
                 
                 <input type="text" value="<?php if(isset($search_program)){echo $search_program;}?>" placeholder="<?= $this->Custom->getLangSettings('ORDER_FIELD_PROGRAM',$langarray) ?>" id="search_program" name="search_program" class=" form-control">
                 <input type="text" value="<?php if(isset($search_project)){echo $search_project;}?>" placeholder="<?= $this->Custom->getLangSettings('ORDER_FIELD_PROJECT',$langarray) ?>" id="search_program" name="search_project" class=" form-control">
                 
      <?php
      if (isset($requestor)) {
          $valrole = $requestor;
      } else {
          $valrole = '';
      }
      ?>
      <?php echo $this->Form->control('requestor', ['required' => false, 'options' => $requestor_array, 'class' => 'chosen-select form-control', 'value' => $valrole, 'label' => false, 'empty' => $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_REQUESTER',$langarray)]); ?>
  
  
      <?php
      if (isset($orderstatus)) {
          $valstatus = $orderstatus;
      } else {
          $valstatus = '';
      }
      $showstatus = ($user_main_role_id == 4) ? $accountant_status : $status_all;
      ?>
      <?php echo $this->Form->control('orderstatus', ['required' => false, 'options' => $showstatus, 'class' => 'form-control ', 'value' => $valstatus, 'label' => false, 'empty' => $this->Custom->getLangSettings('COMMON_STATUS',$langarray)]); ?>
  
  
      <?php
      if (isset($owner)) {
          $valown = $owner;
      } else {
          $valown = '';
      }
      ?>
      <?php echo $this->Form->control('owner', ['required' => false, 'options' => $owner_array, 'class' => 'form-control ', 'value' => $valown, 'label' => false, 'empty' => $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_OWNER',$langarray)]); ?>
  
  
      <?php
      if (isset($search_organization)) {
          $valorg = $search_organization;
      } else {
          //$valorg = ($user['business_unit']) ? $user['business_unit'] : "";
          $valorg = '';
      }
      ?>
      <?php echo $this->Form->control('search_organization', ['required' => false, 'options' => $organization, 'class' => 'form-control ','id' => 'search-organization', 'value' => $valorg, 'label' => false, 'empty' => $this->Custom->getLangSettings('USER_FIELD_ORGANIZATION',$langarray)]); ?>
  
  
 <?php
 $style = "none";
 if(!empty($valorg) || $valorg != ''){
     $style = "";
 }
 ?>
 
      <?php
      if(isset($_GET['clear'])){
           $valdprt = "";  
      }
      else if (isset($search_department)) {
          $valdprt = $search_department;
      } else {
          if(!in_array($user_main_role_id,array(1,5))) {
          $valdprt = ($user['department']) ? $user['department'] : "";
          }
          else
          {
            $valdprt = "";  
          }
      }
      //$department  = array(); //redifined 
      ?>
      <?php if(isset($sortedDepartments)){
         $valsortedDepartments =  $sortedDepartments;
         }else{
              $valsortedDepartments =  array();
         } ?> 
      <?php echo $this->Form->control('search_department', ['required' => false, 'options' => $valsortedDepartments, 'class' => 'form-control ','id' => 'search-department','value' => $valdprt, 'label' => false, 'empty' => $this->Custom->getLangSettings('USER_FIELD_DEPARTMENT',$langarray)]); ?>
  
  <input type="text" id="search_from" class="form-control" value="<?php if(isset($search_requestdate_from)){echo $search_requestdate_from;}?>" placeholder="<?= $this->Custom->getLangSettings('SEARCH_FROM_DATE', $langarray) ?>" name="search_requestdate_from">
  <input type="text" id="search_to" class="form-control" value="<?php if(isset($search_requestdate_to)){echo $search_requestdate_to;}?>" placeholder="<?= $this->Custom->getLangSettings('SEARCH_TO_DATE', $langarray) ?>" name="search_requestdate_to">
  <?php echo $this->Form->control('requestype', ['required' => false, 'options' => $request_type, 'class' => 'form-control ', 'value' => $requestype, 'label' => false]); ?>
  <?php if (isset($template)) {
          $valtemplate = $template;
      } else {
          $valtemplate = 0;
      } ?>
     <?php echo $this->Form->control('template', ['required' => false, 'options' => array(0 => 'Single Line Template',1 => 'Old Template'), 'value' => $valtemplate , 'id' => 'export_template','class' => 'form-control', 'label' => false]); ?>

     
  </div>
  
     <input type="submit" class="btn btn-sm btn-default" value="Excel">
 
 
 <?= $this->Form->end() ?>
                        <table class="table table-striped table-bordered table-hover dataTables-list-buttons-cancell" >
                        <?php echo $html; ?>
                            <tbody id="data-grid_processing-4">

                            </tbody>
                        </table>
                    </div> 
                </div>
            </div>
        </div>
    </div>
    
</div>
                        
<?= $this->Html->css('datatables.min.css') ?>
<?= $this->Html->script('datatables.min.js') ?>
<script src="https://cdn.datatables.net/scroller/2.0.0/js/dataTables.scroller.min.js"></script>
<script>
   
    $(document).ajaxStop(function() {
        $('.api-loading').hide();
    });
     $(document).ready(function() {
         $('.api-loading').show();
        <?php
             $condition = !empty($condition) ? $condition: "";
            $conditionArray =  json_encode($condition);
             
        ?>
        $('.ExportAllButton').click(function(e){
            e.preventDefault();
            $("#loadingOrders").show();
            $(this).attr({
                    'disabled': 'disabled'
                });
            //$('#ExportAll').submit();
            var form = $('#ExportAll');
            var url = form.attr('action');
            var params =  form.serialize();
            var full_url = url+'?'+params;

            var file_url = '<?php echo $site_url;?>orderExport/';

            $.get(full_url, function(data, status){
                $('.ExportAllButton').removeAttr('disabled');
                
                $("#loadingOrders").hide();
                //data = JSON.parse(data);
                file_url = file_url+data.file;
                //window.open(file_url); 
                window.location.href = file_url;
            
            });
            
            
        });
        $("#search_from").datepicker({ autoclose: true,todayHighlight: true,format: 'mm-dd-yyyy',changeYear: true }).on('changeDate', dateChanged).focus(function() {
            $(this).prop("autocomplete", "off");
            //return false;
        });
        $("#search_to").datepicker({ autoclose: true,todayHighlight: true,format: 'mm-dd-yyyy',minDate: "<?php //echo $min_date;?>"}).on('changeDate', dateChange).focus(function() {
            $(this).prop("autocomplete", "off");
            //return false;
        });
        $('#search_from').datepicker('setEndDate', new Date("<?php echo $search_requestdate_to;?>"));
        $('#search_to').datepicker('setStartDate', new Date("<?php echo $search_requestdate_from;?>")); 
        
        function dateChange(ev) {
            console.log(ev.date);
        $('#search_from').datepicker('setEndDate', ev.date);        
        }
        function dateChanged(ev) {
        $('#search_to').datepicker('setStartDate', ev.date);        
        }


         $("#search-organization").on("change", function () {
            if ($(this).val() == 0)
            {
                $("#searchDepartment").hide();
            } else
            {
                var organizationid = $(this).val();
                $.ajax({
                    method: "POST",
                    url: base_url + "/admin/orders/getDepartmentByOrg/" + organizationid + "/2",
                    data: {status: status},
                    dataType: 'json',
                    success: function (data) {
                        if(data.status == 'success'){
                            $("#searchDepartment").show();
                            $('#search-department').html(data.data);
                        }else{
                            $("#searchDepartment").show();
                            $('#search-department').html(data.data);
                            //$("#searchDepartment").hide();
                        }
                    }
                });
                
            }
        });
        var template_val = $('#export_template').val();
        var dataTable =  $('.dataTables-list-buttons').DataTable({
            pageLength: 25,
            bPaginate: true,
            lengthChange: false,
            pagingType: "full_numbers",
            responsive: true,
            serverSide: true,
            searching: false,
            ordering: false,
            language: {
                paginate: {
                    first: "<<",
                    last: ">>",
                    previous: "<",
                    next: ">"
                }
            },
            columnDefs: [{
              "targets": 'no-sort',
              "orderable": false,
            }],
           // dom: '<"floatRight"B><"clears"><lf<t>i>',
            buttons: [
                {
                    className: "hidden"
                // extend: 'excel',
                // filename: 'PendingOrdersExcel',
                // action: newExportAction,
                // exportOptions: {
                //     format: {
                //        body: function ( data, row, column, node ) {
                //           switch (column) {
                //             case 30 :
                //               return data.replace( /[$,]/g, '' );
                //               break 
                //               case 31 :
                //               return data.replace( /[$,]/g, '' );
                //               break 
                //               case 32 :
                //               return data.replace( /[$,]/g, '' );
                //               break 
                //               case 33 :
                //               return data.replace( /[$,]/g, '' );
                //               break 
                //             default :
                //               return data
                //               break
                //            }
                //         }
                //       }    
                //    }
                },
            ],
            ajax:{
                url : base_url + "admin/orders/data-export/pending", // json datasource
                type: "post", // method  , by default get
            //    crossDomain: true,
                data: { template: template_val, conditionArray: '<?php echo $conditionArray; ?>'},
             //   dataType: 'json',
                error: function(){  // error handling
                    $(".data-grid-error").html("");
                    $(".dataTables-list-buttons").append('<tbody class="data-grid-error"><tr><th colspan="3">No data found in the server</th></tr></tbody>');
                    $("#data-grid_processing-1").css("display","none");
                },
//                success: function(data){
//                  console.log(data.recordsTotal);
//                  if(data.recordsTotal === 0){
//                        $(".data-grid-error").html("");
//                        $(".dataTables-list-buttons").append('<tbody class="data-grid-error"><tr><th colspan="3">No data found in the server</th></tr></tbody>');
//                        $("#data-grid_processing").css("display","none");
//                  }
//                }
            },
            //sScrollX: "100%",
            scrollX: true,
            //dom: "frtiS",
            scrollY: 600,
            deferRender: true,
            language: {
                 "infoFiltered": " "
            },
            scroller: {
                loadingIndicator: true
            }
        });
        
        var dataTable =  $('.dataTables-list-buttons-procc').DataTable({
            pageLength: 25,
            bPaginate: true,
            lengthChange: false,
            pagingType: "full_numbers",
            responsive: true,
            serverSide: true,
            searching: false,
            ordering: false,
            language: {
                paginate: {
                    first: "<<",
                    last: ">>",
                    previous: "<",
                    next: ">"
                }
            },
            columnDefs: [{
              "targets": 'no-sort',
              "orderable": false,
            }],
            dom: '<"floatRight"B><"clears"><lf<t>i>',
            buttons: [
                {
                    className: "hidden"
                // extend: 'excel',
                // filename: 'ProcessingOrdersExcel',
                // action: newExportAction,
                // exportOptions: {
                //     format: {
                //        body: function ( data, row, column, node ) {
                //           switch (column) {
                //             case 30 :
                //               return data.replace( /[$,]/g, '' );
                //               break 
                //               case 31 :
                //               return data.replace( /[$,]/g, '' );
                //               break 
                //               case 32 :
                //               return data.replace( /[$,]/g, '' );
                //               break 
                //               case 33 :
                //               return data.replace( /[$,]/g, '' );
                //               break 
                //             default :
                //               return data
                //               break
                //            }
                //         }
                //       }    
                //    }
                },
            ],
            ajax:{
                url : base_url + "admin/orders/data-export/processing", // json datasource
                type: "post",  // method  , by default get
                data: { template: template_val, conditionArray: '<?php echo $conditionArray; ?>'},
                error: function(){  // error handling
                    $(".data-grid-error").html("");
                    $(".dataTables-list-buttons-procc").append('<tbody class="data-grid-error"><tr><th colspan="3">No data found in the server</th></tr></tbody>');
                    $("#data-grid_processing-2").css("display","none");
                },
//                success: function(data){
//                  console.log(data.recordsTotal);
//                  if(data.recordsTotal === 0){
//                        $(".data-grid-error").html("");
//                        $(".dataTables-list-buttons").append('<tbody class="data-grid-error"><tr><th colspan="3">No data found in the server</th></tr></tbody>');
//                        $("#data-grid_processing").css("display","none");
//                  }
//                }
            },
            //sScrollX: "100%",
            scrollX: true,
            //dom: "frtiS",
            scrollY: 600,
            deferRender: true,
            language: {
                 "infoFiltered": " "
            },
            scroller: {
                loadingIndicator: true
            }
        });
        
        var dataTable =  $('.dataTables-list-buttons-compl').DataTable({
            pageLength: 25,
            bPaginate: true,
            lengthChange: false,
            pagingType: "full_numbers",
            responsive: true,
            serverSide: true,
            searching: false,
            ordering: false,
            language: {
                paginate: {
                    first: "<<",
                    last: ">>",
                    previous: "<",
                    next: ">"
                }
            },
            columnDefs: [{
              "targets": 'no-sort',
              "orderable": false,
            }],
            dom: '<"floatRight"B><"clears"><lf<t>i>',
            buttons: [
                {
                    className: "hidden"
                // extend: 'excel',
                // filename: 'CompletedOrdersExcel',
                // action: newExportAction,
                // exportOptions: {
                //     format: {
                //        body: function ( data, row, column, node ) {
                //           switch (column) {
                //             case 30 :
                //               return data.replace( /[$,]/g, '' );
                //               break 
                //               case 31 :
                //               return data.replace( /[$,]/g, '' );
                //               break 
                //               case 32 :
                //               return data.replace( /[$,]/g, '' );
                //               break 
                //               case 33 :
                //               return data.replace( /[$,]/g, '' );
                //               break 
                //             default :
                //               return data
                //               break
                //            }
                //         }
                //       }    
                //    }
                },
            ],
            ajax:{
                url : base_url + "admin/orders/data-export/complete", // json datasource
                type: "post",  // method  , by default get
                data: { template: template_val, conditionArray: '<?php echo $conditionArray; ?>'},
                error: function(){  // error handling
                    $(".data-grid-error").html("");
                    $(".dataTables-list-buttons-compl").append('<tbody class="data-grid-error"><tr><th colspan="3">No data found in the server</th></tr></tbody>');
                    $("#data-grid_processing-3").css("display","none");
                },
//                success: function(data){
//                  console.log(data.recordsTotal);
//                  if(data.recordsTotal === 0){
//                        $(".data-grid-error").html("");
//                        $(".dataTables-list-buttons").append('<tbody class="data-grid-error"><tr><th colspan="3">No data found in the server</th></tr></tbody>');
//                        $("#data-grid_processing").css("display","none");
//                  }
//                }
            },
            //sScrollX: "100%",
            scrollX: true,
            //dom: "frtiS",
            scrollY: 600,
            deferRender: true,
            language: {
                 "infoFiltered": " "
            },
            scroller: {
                loadingIndicator: true
            }
        });
        
        var dataTable =  $('.dataTables-list-buttons-cancell').DataTable({
            pageLength: 25,
            bPaginate: true,
            lengthChange: false,
            pagingType: "full_numbers",
            responsive: true,
            serverSide: true,
            searching: false,
            ordering: false,
            language: {
                paginate: {
                    first: "<<",
                    last: ">>",
                    previous: "<",
                    next: ">"
                }
            },
            columnDefs: [{
              "targets": 'no-sort',
              "orderable": false,
            }],
            dom: '<"floatRight"B><"clears"><lf<t>i>',
            buttons: [
                {
                    className: "hidden"
                //extend: 'excel',
                //filename: 'CancelledOrdersExcel',
                //action: newExportAction,
                // exportOptions: {
                //     format: {
                //        body: function ( data, row, column, node ) {
                //           switch (column) {
                //             case 30 :
                //               return data.replace( /[$,]/g, '' );
                //               break 
                //               case 31 :
                //               return data.replace( /[$,]/g, '' );
                //               break 
                //               case 32 :
                //               return data.replace( /[$,]/g, '' );
                //               break 
                //               case 33 :
                //               return data.replace( /[$,]/g, '' );
                //               break 
                //             default :
                //               return data
                //               break
                //            }
                //         }
                //       }    
                //    }
                },
            ],
            ajax:{
                url : base_url + "admin/orders/data-export/cancel", // json datasource
                type: "post",  // method  , by default get
                data: { template: template_val, conditionArray: '<?php echo $conditionArray; ?>'},
                error: function(){  // error handling
                    $(".data-grid-error").html("");
                    $(".dataTables-list-buttons-cancell").append('<tbody class="data-grid-error"><tr><th colspan="3">No data found in the server</th></tr></tbody>');
                    $("#data-grid_processing-4").css("display","none");
                },
//                success: function(data){
//                  console.log(data.recordsTotal);
//                  if(data.recordsTotal === 0){
//                        $(".data-grid-error").html("");
//                        $(".dataTables-list-buttons").append('<tbody class="data-grid-error"><tr><th colspan="3">No data found in the server</th></tr></tbody>');
//                        $("#data-grid_processing").css("display","none");
//                  }
//                }
            },
            //sScrollX: "100%",
            scrollX: true,
            //dom: "frtiS",
            scrollY: 600,
            deferRender: true,
            language: {
                 "infoFiltered": " "
            },
            scroller: {
                loadingIndicator: true
            }
        });
    });
</script>