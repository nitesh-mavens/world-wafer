<?php
    /**
     * @var \App\View\AppView $this
     * @var \App\Model\Entity\Order[]|\Cake\Collection\CollectionInterface $orders
     */
    use Cake\Core\Configure;
    use Cake\Routing\Router;
    $querystring = '';
    if(isset($_SERVER['QUERY_STRING'])){
        $querystring = $_SERVER['QUERY_STRING'];
    }

    $cancellation_status = Configure::read('cancellation_status');
    $status_for_requestor = Configure::read('status_for_requestor_internal');
    $user_main_role_id = $this->request->session()->read('user_main_role_id');
?>
<style>
    .dataTables_filter label { float: right; }
    .none{display: none;}
    #saveSearchModal .modal-content{height: 170px;}
    #userNote{border: 1px solid #EAEAEA;padding: 10px;width: 100%;}
    .label.label-processing{display: inline-block;padding: 5px 5px;}
    .label{float: left;padding: 5px;}
    .order-search {
    float:right;}
    .processingOrders{min-height: 150px;}
    .pendingOrders{min-height: 150px;}
    .cancelledOrders{min-height: 150px;}
    .completedOrders{min-height: 150px;}
    .search-row{margin-right: 0px;margin-left: 0px;}



.table-loader-pending {
    position: absolute;

    z-index: 999;
    width: 90%;
    height: 90%;
    align-items: center;
    justify-content: center;
    display: flex;
}


.table-loader-pending img {
    width: 140px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 2px 2px 20px rgb(51 51 51 / 10%);
    padding: 0px 20px;
}

.table-loader-processing {
    position: absolute;
    z-index: 999;
    width: 90%;
    height: 90%;
    align-items: center;
    justify-content: center;
    display: flex;
}

.table-loader-processing img {
    width: 140px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 2px 2px 20px rgb(51 51 51 / 10%);
    padding: 0px 20px;
}

.table-loader-cancelled {
    position: absolute;
    z-index: 999;
    width: 90%;
    height: 90%;
    align-items: center;
    justify-content: center;
    display: flex;
}

.table-loader-cancelled img {
    width: 140px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 2px 2px 20px rgb(51 51 51 / 10%);
    padding: 0px 20px;
}
.table-loader-completed {
    position: absolute;
    z-index: 999;
    width: 90%;
    height: 90%;
    align-items: center;
    justify-content: center;
    display: flex;
}

.table-loader-completed img {
    width: 140px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 2px 2px 20px rgb(51 51 51 / 10%);
    padding: 0px 20px;
}

.table-loader-all {
    top:0;
    position: absolute;
    background: rgb(255 255 255 / 65%);
    z-index: 999;
    width: 100%;
    height: 100%;
    align-items: center;
    justify-content: center;
    display: flex;
}


.table-loader-all img {
    width: 240px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 2px 2px 20px rgb(51 51 51 / 10%);
    padding: 0px 20px;
}
</style>
<input type="hidden" id="sso_request_completed" value="0">
 <input type="hidden" value="<?php echo isset($sortColData['orders_pending'])?$sortColData['orders_pending']:''; ?>" class="sorting_column_pending">
<input type="hidden" value="<?php echo isset($sortColData['orders_processing'])?$sortColData['orders_processing']:''; ?>" class="sorting_column_processing">
<input type="hidden" value="<?php  echo isset($sortColData['orders_completed'])?$sortColData['orders_completed']:''; ?>" class="sorting_column_completed">

<?php
    $user = $this->request->session()->read('Auth.User');
    $exact_url = parse_url($_SERVER['REQUEST_URI']);
    $params = (isset($exact_url['query'])) ? "?".$exact_url['query'] : "";
    //if($user_main_role_id != 3) {
?>
<div class="wrapper-content-inner animated fadeInRight search-main search-main-index">
    <div class="advance-serach">
        <input type="hidden" class="currenturl" name="currenturl" value="">
        <a class="btn btn-primary btn-sm  all-btn" href=<?php echo $site_url."admin/orders/completedorders".$params; ?>><?= $this->Custom->langSettings('ORDER_MANAGE_TITLE_COMPLETED',$setlanguage) ?></a>
        <a class="btn btn-primary btn-sm  all-btn" href=<?php echo $site_url."admin/orders/cancelledorders".$params; ?>><?= $this->Custom->langSettings('ORDER_MANAGE_TITLE_CANCELLED',$setlanguage) ?></a>
        <button type="button" class="btn btn-info btn-sm text-right adv-button" data-toggle="collapse" data-target="#demo" title = <?php echo $this->Custom->getLangHelpTextSettings('ORDER_ADVANCED_SEARCH_BUTTON', $setlanguage)?> > <?php echo $this->Custom->langSettings('ORDER_ADVANCED_SEARCH_BUTTON', $setlanguage) ?> </button>
        <div class="collapse search-margin" id="demo">
            <div class="row search-row">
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
                    <input type="text" value="<?php if(isset($search_orderid)){echo $search_orderid;}?>" placeholder="<?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_REQUEST_ID',$setlanguage) ?>" id="search_orderid" name="search_orderid" class=" form-control">
                </div>
                <div class="col-md-2 search-box-height">
                    <input type="text" value="<?php if(isset($search_program)){echo $search_program;}?>" placeholder="<?= $this->Custom->langSettings('ORDER_FIELD_PROGRAM',$setlanguage) ?>" id="search_program" name="search_program" class=" form-control">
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
                        <?php echo $this->Form->control('requestor', ['required' => false, 'options' => $requestor_array, 'class' => 'chosen-select form-control', 'value' => $valrole, 'label' => false, 'empty' => $this->Custom->langSettings('ORDER_MANAGE_FIELD_REQUESTER',$setlanguage)]); ?>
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
                        <?php echo $this->Form->control('owner', ['required' => false, 'options' => $owner_array, 'class' => 'form-control ', 'value' => $valown, 'label' => false, 'empty' => $this->Custom->langSettings('ORDER_MANAGE_FIELD_OWNER',$setlanguage)]); ?>
                    </div>
                </div>
                <div class="col-md-2 search-box-height" id="data_111">
                    <div class="form-group" >
                        <div class="input-group date more-padd">
                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span><input type="text" class="form-control" value="<?php if(isset($search_requestdate)){echo $search_requestdate;}?>" placeholder="<?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_REQUEST_DATE', $setlanguage) ?>" id="search_requestdate" name="search_requestdate">
                        </div>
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
                            if (!in_array($user_main_role_id, Configure::read('order_customer_hold_option'))) {
                                unset($showstatus['customer_hold']);
                            }
                        ?>
                        <?php echo $this->Form->control('orderstatus', ['required' => false, 'options' => $showstatus, 'class' => 'form-control ', 'value' => $valstatus, 'label' => false, 'empty' => $this->Custom->langSettings('COMMON_STATUS',$setlanguage)]); ?>
                    </div>
                </div>
                <div class="col-md-2 search-box-height">
                     <input type="text" value="<?php if(isset($search_project)){echo $search_project;}?>" placeholder="<?= $this->Custom->langSettings('ORDER_FIELD_PROJECT',$setlanguage) ?>" id="search_program" name="search_project" class=" form-control">
                </div>
                <?php  if (in_array($user_main_role_id, Configure::read('order_tag_access'))){ ?>
                 <?php if(Configure::read('tag_enable') == 0){ ?>
                <div class="col-md-2" id="searchTags">
                    <div class="form-arrow">
                        <?php if(isset($searchtags)){
                            $valstatus =  $searchtags;
                        }else{
                            $valstatus =  '';
                        }
                        ?>
                        <?php echo $this->Form->control('searchtags[]', ['required'=>false,'options'=> $tag,
                        'class' => 'form-control chosen-select-tags', 'multiple', 'data-placeholder'=> "Select Tags", 'value' => $valstatus, 'label' => false]); ?>
                    </div>
                </div>                                        <?php } ?>
                <?php } ?>
                <div class="col-md-2 search-box-height">
                     <input type="text" value="<?php if(isset($order_note)){echo $order_note;}?>" placeholder="<?= $this->Custom->langSettings('ORDER_NOTE',$setlanguage) ?>" id="order_note" name="order_note" class=" form-control">
                </div>
                <?php  if (in_array($user_main_role_id, Configure::read('lotid_hexid_adv_search_access'))){ ?>
                    <div class="col-md-2 search-box-height">
                        <input type="text" value="<?php if(isset($search_lotid)){echo $search_lotid;}?>" placeholder="<?= $this->Custom->langSettings('PR_LOT_ID',$setlanguage) ?>" id="search_lotid" name="search_lotid" class=" form-control">
                    </div>

                    <div class="col-md-2 search-box-height">
                        <div class="form-group search-mar">
                            <?php
                                if (isset($search_tools)) {
                                    $valrole = $search_tools;
                                } else {
                                    $valrole = '';
                                }
                            ?>
                            <?php echo $this->Form->control('search_tools', ['required' => false, 'options' => $tools, 'class' => 'chosen-select form-control', 'value' => $valrole, 'label' => false, 'empty' => $this->Custom->langSettings('TOOL_FIELD_HEX_ID',$setlanguage)]); ?>
                        </div>
                    </div>
                <?php } ?>
                <div class="col-md-2 search-box-height">
                    <div class="form-group search-mar">
                        <?php
                        $styleforstatus = "none";
                        if (isset($search_organization)) {
                            $valorg = $search_organization;
                            if($search_organization){
                                $styleforstatus = '';
                            }
                        } else {
                            //$valorg = ($user['business_unit']) ? $user['business_unit'] : "";
                            $valorg = '';
                        }
                        ?>
                        <?php echo $this->Form->control('search_organization', ['required' => false, 'options' => $organization, 'class' => 'form-control ','id' => 'search-organization', 'value' => $valorg, 'label' => false, 'empty' => $this->Custom->langSettings('USER_FIELD_ORGANIZATION',$setlanguage)]); ?>
                    </div>
                </div>
                
  
                <div class="col-md-2" id="searchStatus" style="display:<?= $styleforstatus ?>">
                    <div class="form-arrow">
                        <?php if(isset($searchstatus)){
                            $valstatus =  $searchstatus;
                        }else{
                            $valstatus =  '';
                        }
                        ?>
                        <?php echo $this->Form->control('status', ['required'=>false,'options'=>$getstatus,'class' => 'form-control' ,'id' => 'depstatus','value' => $valstatus, 'label' => false]); ?>
                    </div>
                </div>
               

                <?php
                    $style = "none";
                    if(!empty($valorg) || $valorg != ''){
                        $style = "";
                    }
                ?>
                <div class = "row search-row" style="display:<?= $style ?>" id="searchDepartment" >
                <div class="col-md-2 search-box-height" id="searchDepartment1">
                    <div class="form-group search-mar">
                        <?php
                            if(isset($_GET['clear'])){
                                $valdprt = "";
                            } else if (isset($search_department)) {
                                $valdprt = $search_department;
                            } else {
                                if(!in_array($user_main_role_id,array(1,5))) {
                                    $valdprt = ($user['department']) ? $user['department'] : "";
                                }
                                else{
                                    $valdprt = "";
                                }
                            }
                        ?>
                        <?php  if(isset($sortedDepartments)){
                                $valsortedDepartments =  $sortedDepartments;
                            }else{
                                $valsortedDepartments =  array();
                            } ?>
                        <?php echo $this->Form->control('search_department', ['required' => false, 'options' => $valsortedDepartments, 'class' => 'form-control ','id' => 'search-department','value' => $valdprt, 'label' => false, 'empty' => $this->Custom->langSettings('USER_FIELD_DEPARTMENT',$setlanguage)]); ?>
                    </div>
                </div>
                </div>
                </div>
                <div class = 'row search-row'>
                <div class="col-md-6 order-search text-right top-margin">
                    <?php echo $this->Form->button($this->Custom->langSettings('ORDERS_LISTING_SEARCH_BUTTON',$setlanguage), ['class'=>"btn btn-primary","name" => "submit" ,"value" => "submit" ,'id'=>"search_filter",'title' =>  $this->Custom->getLangHelpTextSettings('ORDERS_LISTING_SEARCH_BUTTON', $setlanguage)]); ?>
                    <?php if(in_array($user_main_role_id, Configure::read('save_searched_data_access'))) { $value = (count($searchData) > 0) ? "exist":""; ?>
                    <input type = "hidden" id = "history_btn" value="<?= $value ?>">
                    <?php if($querystring != "") { ?>
                       <?php echo $this->Form->button($this->Custom->langSettings('ORDERS_LISTING_SAVE_SEARCH_BUTTON',$setlanguage), ['class'=>"btn btn-primary","name" => "save_search" ,"value" => "save_search" ,'id'=>"save_search_filter",'title' =>  $this->Custom->getLangHelpTextSettings('ORDERS_LISTING_SAVE_SEARCH_BUTTON', $setlanguage)]); ?>
                    <?php } ?>
                    <?php echo $this->Form->button($this->Custom->langSettings('ORDERS_SEARCH_HISTORY_BUTTON',$setlanguage), ['class'=>"btn btn-primary","name" => "search_history" , "value" => "search_history" ,'id'=>"search_history_filter",'title' =>  $this->Custom->getLangHelpTextSettings('ORDERS_SEARCH_HISTORY_BUTTON', $setlanguage)]); ?>
                    <?php } ?>
                    <?php //echo $this->Html->link($this->Custom->langSettings('COMMON_CLEAR',$setlanguage), array('controller' => 'orders', 'action' => 'index'), array('class' => 'btn btn-white')); ?>
                    <?php echo $this->Form->button($this->Custom->langSettings('ORDERS_LISTING_CLEAR_SEARCH_BUTTON',$setlanguage), ['class'=>"btn btn-primary","name" => "clear" ,"value" => "clear" ,'id'=>"search_filter",'title' =>  $this->Custom->getLangHelpTextSettings('ORDERS_LISTING_CLEAR_SEARCH_BUTTON', $setlanguage)]); ?>
                    <?= $this->Form->end() ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php //} ?>
    <div class="row">
        <div class="col-md-2">
            <div class="form-arrow">

                    <?php if($listVal == 1){
                        $listVal = 'all';
                    }
                    echo $this->Form->control('custom_rows_listing', ['required'=>false,'options'=>$custom_listing_array,'class' => 'form-control' ,'id' => 'custom_rows_listing','value' => $listVal, 'label' => false]); ?>
            </div>
        </div>
    </div></br>
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title pend-order remove_sort">
                    <h5><?= $this->Custom->langSettings('ORDER_MANAGE_TITLE_PENDING', $setlanguage) ?> </h5>
                    <!-- <div class="porecived">                                 -->
                        
                    <!-- </div> -->
                    <div class="ibox-tools">
                        <?php 
                            $display = 'None';
                            if(!empty($sortColCheck)){
                                foreach($sortColCheck as $sortCol){
                                    if(isset($sortCol['module']) && $sortCol['module'] == 'orders_pending'){
                                        $display = 'block';
                                        break;                                        
                                    }
                                }
                            }  ?>
                            <div class="btn-group orders_pending" style="display:<?php echo $display; ?>">                            
                            <?php 
                                echo $this->Form->button('Remove Sorting', ['class'=>"btn btn-primary removeSorting","name" => "remove_sorting" ,"value" => "" ,'module' => 'orders_pending']);
                                //echo $this->Form->button(__('<i class="fa fa-trash-o" aria-hidden="true" title="Remove Sorting"></i>'), ['action' => ''], ['class' => 'removeSorting','module' => 'orders_pending','escape' => false]);
                            ?>                            
                        </div>
                    </div>
                </div>
                <!--<button class="ajaxCheck"> click here</button>-->
                <div class="ibox-content position-relative">
                     <div class="table-loader-pending">
                            <?= $this->Html->image('table-loader.gif', array('alt' => 'Loading...', 'id' => 'table-loader','class' => 'loader-img-table')); ?>
                        </div>
                    <div class="table-responsive pendingOrders">
                    
                    </div>
                </div>

            </div>
        </div>

    </div>




    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title pending-order">
                    <h5><?= $this->Custom->langSettings('ORDER_MANAGE_TITLE_PROCESSING', $setlanguage) ?> </h5>
                    <div class="ibox-tools remove_sort">
                        <?php 
                            $display = 'None';
                            if(!empty($sortColCheck)){
                                foreach($sortColCheck as $sortCol){
                                    if(isset($sortCol['module']) && $sortCol['module'] == 'orders_processing'){
                                        $display = 'block';
                                        break;                                        
                                    }
                                }
                            }  ?>
                        <div class="btn-group orders_processing" style="display:<?php echo $display; ?>">                            
                            <?php 
                            echo $this->Form->button('Remove Sorting', ['class'=>"btn btn-primary removeSorting","name" => "remove_sorting" ,"value" => "" ,'module' => 'orders_processing']);
                            //echo $this->Html->link(__('<i class="fa fa-trash-o" aria-hidden="true" title="Remove Sorting"></i>'), ['action' => ''], ['class' => 'removeSorting','module' => 'orders_processing','escape' => false]);
                            ?>                            
                        </div>
                    </div>
                </div>
                <!--<button class="ajaxCheckPro"> click here pro</button>-->
                <div class="ibox-content position-relative">
                    <div class="table-loader-processing">
                        <?= $this->Html->image('table-loader.gif', array('alt' => 'Loading...', 'id' => 'table-loader-pro','class' => 'loader-img-table')); ?>
                    </div>
                    <div class="table-responsive processingOrders">
                    </div>
                </div>
            </div>
        </div>
    </div>
  <!-- cancelled and completed order section -->
  <?php if(!isset($_GET['clear']) && $querystring != ""){ ?>
   <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title cancel-order remove_sort">
                    <h5><?= $this->Custom->langSettings('ORDER_MANAGE_TITLE_COMPLETED', $setlanguage) ?> </h5>
                    <div class="ibox-tools">
                        <?php 
                            $display = 'None';
                            if(!empty($sortColCheck)){
                                foreach($sortColCheck as $sortCol){
                                    if(isset($sortCol['module']) && $sortCol['module'] == 'orders_completed'){
                                        $display = 'block';
                                        break;                                        
                                    }
                                }
                            }  ?>
                        <div class="btn-group orders_completed" style="display:<?php echo $display; ?>">                            
                            <?php 
                            echo $this->Form->button('Remove Sorting', ['class'=>"btn btn-primary removeSorting","name" => "remove_sorting" ,"value" => "" ,'module' => 'orders_completed']);
                            //echo $this->Html->link(__('<i class="fa fa-trash-o" aria-hidden="true" title="Remove Sorting"></i>'), ['action' => ''], ['class' => 'removeSorting','module' => 'orders_completed','escape' => false]);
                            ?>                            
                        </div>
                    </div>
                </div>

                <div class="ibox-content position-relative">
                    <div class="table-loader-completed">
                        <?= $this->Html->image('table-loader.gif', array('alt' => 'Loading...', 'id' => 'table-loader-pro','class' => 'loader-img-table')); ?>
                    </div>
                    <div class="table-responsive completedOrders">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title cancel-order">
                    <h5><?= $this->Custom->langSettings('ORDER_MANAGE_TITLE_CANCELLED', $setlanguage) ?> </h5>
                    <div class="ibox-tools">
                        <div class="btn-group">
                        </div>
                    </div>
                </div>
                <div class="ibox-content position-relative">
                    <div class="table-loader-cancelled">
                        <?= $this->Html->image('table-loader.gif', array('alt' => 'Loading...', 'id' => 'table-loader-pro','class' => 'loader-img-table')); ?>
                    </div>
                    <div class="table-responsive cancelledOrders">
                    </div>
                </div>
            </div>
        </div>
    </div> -->
    <?php } ?>
<!-- Save Searched data Modal start -->
<div id="saveSearchModal" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Save Search Name</h4>
            </div>
            <div class="modal-body">
                <div class="modal-container">
                    <div class="tab-content col-md-12">
                        <div class="row">
                        <?= $this->Form->create(null,['url'=>Router::url(['controller'=>'orders','action'=>'orderSaveAdvancedSearch'],true), 'class' => 'form-horizontal','id' => 'savesearchform']) ?>
                        <div class="col-md-8">
                            <input type="text" value="" placeholder="Search Name" id="search_name" name="search_name" class=" form-control">
                            <input type="hidden" value="<?php echo $querystring ?>" name = "search_value" class=" form-control">
                            </div>
                            <div class="col-md-2">
                                <div class="text-center"><button type="submit" id="savesearch" class="btn btn-info btn-md"><?= $this->Custom->langSettings('COMMON_SUBMIT', $setlanguage); ?></button></div>
                            </div>
                            <?= $this->Form->end() ?>
                        </div>
                    </div><!-- tab content -->
               </div><!-- end of container -->
            </div>
        </div>
    </div>
</div>
<!-- save searched data Modal end -->
<!-- Search history Modal start -->
<div id="searchHistoryModal" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Search History</h4>
            </div>
            <div class="modal-body">
                <div class="modal-container">
                    <div class="tab-content col-md-12">
                        <div class="row">
                            <div class="ibox-content">
                                <div class="table-responsive">
                                    <table id = "searchHistoryTable" class="table table-striped">
                                    <thead>
                                    <tr>
                                        <th>Search Name</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php foreach($searchData as $sdata):
                                     //  print_r($sdata['search_value']); exit;
                                    $ss =  $sdata['search_value']; ?>
                                    <tr>
                                    <td> <?= h($sdata['search_name']) ?></td>
                                    <td><a href="<?=Router::url(['controller'=>'orders', 'action'=>'index'],true);?>?<?=$ss;?>"><i class="fa fa-eye" aria-hidden="true" title="View Order Listing"></i></a> </td>
                                    </tr>
                                    <?php  endforeach;  ?>
                                    </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div><!-- tab content -->
               </div><!-- end of container -->
            </div>
        </div>
    </div>
</div>

<div class="table-loader-all" style="display:none">
    <?= $this->Html->image('table-loader.gif', array('alt' => 'Loading...', 'id' => 'table-loader')); ?>
</div>
<!-- Search History Modal end -->
<?= $this->Html->script('jquery.js') ?>
<?= $this->Html->script('jquery.validate.js') ?>
<?= $this->Html->script('plugins/dataTables/datatables.min.js') ?>
<!-- <script type="text/javascript" src="https://cdn.jsdelivr.net/jquery/latest/jquery.min.js"></script>-->
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

<script type="text/javascript">
    window.base_url = '<?= $this->Url->build('/', true); ?>';
</script>
<script>
    var oTable = '';
    //    var tableData = $("#pending").DataTable({
        //        colReorder: true,
        //        responsive: true,
        //        "processing": true,
        //        "order": [],
        //        "columnDefs": [{
            //           "targets": [1, 5, 6],
            //           "orderable": false,
            //        }, ],
            //     });
            
            //    var tableData = $('#pending').DataTable(
                //        //{"bSort": false, "bPaginate": false, "language": {search: "", searchPlaceholder: "Search..."}, }
//        {"bSort": false, "bPaginate": false,searching: false, }
//    );
//    $('#processing').DataTable(
    //        //{"bSort": false, "bPaginate": false, "language": {search: "", searchPlaceholder: "Search..."}, }
//        {"bSort": false, "bPaginate": false,searching: false,}
//    );
//    $(document).on('mousedown','.view_order',function(e){
    //        var order_id = $(this).attr('data-attr');
    //        if(order_id && (e.which == 2 || e.which == 1)){
        //            $.ajax({
            //                method: "POST",
            //                url: base_url + "/admin/orders/order-view/" + order_id,
            //                data: {status: status},
            //                success: function (data) {
                //
                //                }
                //            });
                //        }
                //    })
                $(document).ready(function () {
                    
                  $('.chosen-select-tags').chosen({width: "100%",  placeholder_text_single: "Select Tags",search_contains:true});
                    
                    
                    var checkProc = true;
                    var checkCan = true;
                    var checkCom = true;
                    var filter = window.location.href.slice(window.location.href.indexOf('?')).split('?');
                    if(filter[1]){
            filter = filter[1];
        }else{
            filter = '';
        }
//        console.log(filter);
//        return false;
        function listingCheck(filter,str = null){
            $(document).find('.currenturl').val(filter);
            //filter = '';
            //var retval = false;
            //$(".table-loader-pending").show();
            //console.log(filter);
            //return false;
            $.ajax({
                method: "GET",
                url: base_url + "/admin/orders/listing-ajax/?"+filter,
                data: '',
                dataType: 'html',
                //async: false,
                success: function (data) {
                    console.log(data);
                    $('.pendingOrders').html('');
                    $('.pendingOrders').html(data);
                    $('[data-toggle="popover"]').popover();
                    $(".table-loader-pending").hide();
                    $(".table-loader-all").hide();
                    //console.log($(document).find('#pending').html());
                    //tableData.ajax.reload();
                    //$('.footable').footable({'ordering' : false});
                },
                complete: function (data) {
                    if(str == null){
                        if(checkProc){
                        checkProc = false;
                        listingCheckPro(filter);
                        }
                    }
                    
                }
            });
            //return retval;
        };
        function listingCheckPro(filter){
            $(document).find('.currenturl').val(filter);
            //$(".table-loader-processing").show();
            //console.log(filter);
            //return false;
            $.ajax({
                method: "GET",
                url: base_url + "/admin/orders/listing-ajax-pro/?"+filter,
                data: '',
                dataType: 'html',
                success: function (data) {
                    $('.processingOrders').html('');
                    $('.processingOrders').html(data);
                    $('[data-toggle="popover"]').popover();
                    $(".table-loader-processing").hide();
                    $(".table-loader-all").hide();
                    //console.log($(document).find('#pending').html());
                    //tableData.ajax.reload();
                    //$('.footable').footable({'ordering' : false});
                },
                complete: function (data) {
                    if(checkCom){
                        checkCom = false;
                        listingCheckComplete(filter);
                    }
                }
            });
        };
        function listingCheckCancel(filter){
            $(document).find('.currenturl').val(filter);
            //$(".table-loader-processing").show();
            //console.log(filter);
            //return false;
            $.ajax({
                method: "GET",
                url: base_url + "/admin/orders/listing-ajax-cancel/?"+filter,
                data: '',
                dataType: 'html',
                success: function (data) {
                    $('.cancelledOrders').html('');
                    $('.cancelledOrders').html(data);
                    $('[data-toggle="popover"]').popover();
                    $(".table-loader-cancelled").hide();
                    $(".table-loader-all").hide();
                    //console.log($(document).find('#pending').html());
                    //tableData.ajax.reload();
                    //$('.footable').footable({'ordering' : false});
                }

            });
        };
        function listingCheckComplete(filter){
            $(document).find('.currenturl').val(filter);
            //$(".table-loader-processing").show();
            //console.log(filter);
            //return false;
            $.ajax({
                method: "GET",
                url: base_url + "/admin/orders/listing-ajax-complete/?"+filter,
                data: '',
                dataType: 'html',
                success: function (data) {
                    $('.completedOrders').html('');
                    $('.completedOrders').html(data);
                    $('[data-toggle="popover"]').popover();
                    $(".table-loader-completed").hide();
                    $(".table-loader-all").hide();
                    //console.log($(document).find('#pending').html());
                    //tableData.ajax.reload();
                    //$('.footable').footable({'ordering' : false});
                },
                complete: function (data) {
                    if(checkCan){
                        checkCan = false;
                        //listingCheckCancel(filter);
                    }
                }
                
            });
        };

        listingCheck(filter);
       // listingCheckCancel(filter);
          $(document).on('click','#completed_order_pag a',function(e){
              $(".table-loader-all").show();
              e.preventDefault();
              //var html = $(this).parent('li').html();
              //console.log(html);
            //return false;
            // $(".table-loader").show();
            var data = $(this).attr('href');
            if(data){
                var data = decodeURIComponent(data);
                //                var data = data.split('page=');
                data = data.split('completed[page]=');
                //console.log(data);
                var filter = $(document).find('.currenturl').val();
                if(filter){
                    filter = decodeURIComponent(filter);
                    filter = filter.split('&completed[page]=');
                    console.log(filter);
                    if(filter[1]){
                        if(filter[0]){
                            filter = filter[0] +'&completed[page]=' + data[1];
                        }else{
                            filter = '&completed[page]=' + data[1];
                        }
                        
                    }else{
                        filter = filter[0] +'&completed[page]=' + data[1];
                    }

                }else{
                    filter = '&completed[page]=' + data[1];
                }
                console.log(filter);
                //                var filter = window.location.href.slice(window.location.href.indexOf('?')).split('?');
                //                console.log(filter);
                //                if(filter[1]){
//                    filter = filter[1];
//                }else{
//                    filter = '';
//                }
//                //console.log(filter);
//                if(filter){
    ////                    filter = filter + '&page=' + data[1];
//                    filter = filter + '&pending[page]=' + data[1];
//                }else{
    ////                    filter = 'page=' + data[1];
    //                    filter = 'pending[page]=' + data[1];
    //                }
    //var filter = '?page=' + data[1];
                listingCheckComplete(filter);
            }
            
        });
        
        $(document).on('click','#cancelled_order_pag a',function(e){
            $(".table-loader-all").show();
            e.preventDefault();
            //var html = $(this).parent('li').html();
            //console.log(html);
            //return false;
            // $(".table-loader").show();
            var data = $(this).attr('href');
            if(data){
                var data = decodeURIComponent(data);
                //                var data = data.split('page=');
                data = data.split('cancelled[page]=');
                //console.log(data);
                var filter = $(document).find('.currenturl').val();
                if(filter){
                    filter = decodeURIComponent(filter);
                    filter = filter.split('&cancelled[page]=');
                    console.log(filter);
                    if(filter[1]){
                        if(filter[0]){
                            filter = filter[0] +'&cancelled[page]=' + data[1];
                        }else{
                            filter = '&cancelled[page]=' + data[1];
                        }
                        
                    }else{
                        filter = filter[0] +'&cancelled[page]=' + data[1];
                    }

                }else{
                    filter = '&cancelled[page]=' + data[1];
                }
                console.log(filter);
                //                var filter = window.location.href.slice(window.location.href.indexOf('?')).split('?');
                //                console.log(filter);
                //                if(filter[1]){
//                    filter = filter[1];
//                }else{
    //                    filter = '';
    //                }
    //                //console.log(filter);
    //                if(filter){
        ////                    filter = filter + '&page=' + data[1];
        //                    filter = filter + '&pending[page]=' + data[1];
        //                }else{
            ////                    filter = 'page=' + data[1];
            //                    filter = 'pending[page]=' + data[1];
            //                }
            //var filter = '?page=' + data[1];
            //listingCheckCancel(filter);
        }
        
    });
    $(document).on('click','#pending_order_pag a',function(e){
        $(".table-loader-all").show();
        e.preventDefault();
        //var html = $(this).parent('li').html();
        //console.log(html);
        //return false;
        // $(".table-loader").show();
        var data = $(this).attr('href');
        if(data){
            var data = decodeURIComponent(data);
            //                var data = data.split('page=');
            data = data.split('pending[page]=');
            //console.log(data);
            var filter = $(document).find('.currenturl').val();
            if(filter){
                filter = decodeURIComponent(filter);
                filter = filter.split('&pending[page]=');
                console.log(filter);
                if(filter[1]){
                        if(filter[0]){
                            filter = filter[0] +'&pending[page]=' + data[1];
                        }else{
                            filter = '&pending[page]=' + data[1];
                        }
                        
                    }else{
                        filter = filter[0] +'&pending[page]=' + data[1];
                    }
                    
                }else{
                    filter = '&pending[page]=' + data[1];
                }
                console.log(filter);
                //                var filter = window.location.href.slice(window.location.href.indexOf('?')).split('?');
                //                console.log(filter);
                //                if(filter[1]){
//                    filter = filter[1];
//                }else{
    //                    filter = '';
//                }
//                //console.log(filter);
//                if(filter){
    ////                    filter = filter + '&page=' + data[1];
    //                    filter = filter + '&pending[page]=' + data[1];
    //                }else{
        ////                    filter = 'page=' + data[1];
        //                    filter = 'pending[page]=' + data[1];
        //                }
        //var filter = '?page=' + data[1];
        listingCheck(filter);
    }
    
});
$(document).on('click','#processing_order_pag a',function(e){
    $(".table-loader-all").show();
    e.preventDefault();
    //var html = $(this).parent('li').html();
    //console.log(html);
    //return false;
    //$(".table-loader-pro").show();
    var data = $(this).attr('href');
    if(data){
        var data = decodeURIComponent(data);
        //var data = data.split('page=');
        data = data.split('processing[page]=');
        //console.log(data);
        
        var filter = $(document).find('.currenturl').val();
                if(filter){
                    filter = decodeURIComponent(filter);
                    filter = filter.split('&processing[page]=');
                    console.log(filter);
                    if(filter[1]){
                        if(filter[0]){
                            filter = filter[0] +'&processing[page]=' + data[1];
                        }else{
                            filter = '&processing[page]=' + data[1];
                        }
                        
                    }else{
                        filter = filter[0] +'&processing[page]=' + data[1];
                    }
                    
                }else{
                    filter = '&processing[page]=' + data[1];
                }
                
                
//                var filter = window.location.href.slice(window.location.href.indexOf('?')).split('?');
//                //console.log(filter);
//                if(filter[1]){
    //                    filter = filter[1];
    //                }else{
        //                    filter = '';
        //                }
//                //console.log(filter);
//                if(filter){
    //                    //console.log('first');
    ////                    filter = filter + '&page=' + data[1];
    //                    filter = filter + '&processing[page]=' + data[1];
    //                }else{
        //                    //console.log('second');
        ////                    filter = 'page=' + data[1];
        //                    filter = 'processing[page]=' + data[1];
        //                }
        //var filter = '?page=' + data[1];
        listingCheckPro(filter);
    }
    
});

//        $(document).on('click','.ajaxCheck',function(){
//            var filter = window.location.href.slice(window.location.href.indexOf('?'));
//            //console.log(filter);
//            listingCheck(filter);
//        })
//        $(document).on('click','.ajaxCheckPro',function(){
    //            $.ajax({
        //                method: "POST",
        //                url: base_url + "/admin/orders/listing-ajax-pro/",
        //                data: '',
        //                dataType: 'html',
//                success: function (data) {
    //                    $('.processingOrders').html('');
    //                    $('.processingOrders').html(data);
    //                    //console.log($(document).find('#pending').html());
//                    //tableData.ajax.reload();
//                    //$('.footable').footable({'ordering' : false});
//                }
//            });
//        })



        $('input[name="search_requestdate"]').daterangepicker({
            autoUpdateInput: false,
            opens: 'left'
        }, function(start, end, label) {
            console.log("A new date selection was made: " + start.format('YYYY-MM-DD') + ' to ' + end.format('YYYY-MM-DD'));
            $('input[name="search_requestdate"]').val(start.format('MM/DD/YYYY') + ' - ' + end.format('MM/DD/YYYY'));
        });
        if($('#history_btn').val() !== "exist")
        {
            $('#search_history_filter').hide();
        }
        /**  validation for save advance searched data*/
        $("#savesearchform").validate({
            rules: {
                search_name: {
                required: true,
                normalizer: function(value){
                    return $.trim(value);
                },
                remote: {
                    url: base_url + "admin/orders/check-name-exist-or-not/",
                    type: "get"
                }
            }
        },
        messages: {
            search_name:{
                required: "Please insert search name.",
                remote: "Name already exists",
            }
        }
        });
        /** // validation for save advance searched data*/
        $("#search-organization").on("change", function () {
            if ($(this).val() == 0)
            {
                $("#searchDepartment").hide();
                $("#searchStatus").hide();
            } else
            {
                var organizationid = $(this).val();
                $.ajax({
                    method: "POST",
                    url: base_url + "/admin/orders/getDepartmentByOrg/" + organizationid,
                    data: {status: status},
                    dataType: 'json',
                    success: function (data) {
                        if(data.status == 'success'){
                            $("#searchDepartment").show();
                            $("#searchStatus").show();
                            $("#depstatus").val(0);
                            $('#search-department').html(data.data);
                        }else{
                            $("#searchDepartment").show();
                            $("#searchStatus").show();
                            $("#depstatus").val(0);
                            $('#search-department').html(data.data);
                            //$("#searchDepartment").hide();
                        }
                    }
                });
                
            }
        });

        $(document).on("change",'#depstatus',function () {
            var status = $(this).val();
            var organizationid = $('#search-organization').val();
            $.ajax({
                method: "POST",
                url: base_url + "/admin/orders/getDepartmentByOrg/" + organizationid +"/"+ status,
                data: {status: status},
                dataType: 'json',
                success: function (data) {
                    if(data.status == 'success'){
                        $("#searchDepartment").show();
                        $("#searchStatus").show();
                        $('#search-department').html(data.data);
                    }else{
                        $("#searchDepartment").show();
                        $("#searchStatus").show();
                        $('#search-department').html(data.data);
                        //$("#searchDepartment").hide();
                    }
                }
            });
        });
        
        $(".order_delete").on("click",function(e){
            e.preventDefault();
            var order_id = $(this).attr("id");
            swal({
                text: "Are you sure you want to delete ?",
                icon: "info",
                buttons: true,
            })
            .then(function(willChange){
                if (willChange) {
                    
                    $(this).parents("tr").remove();
                    $.ajax({
                        type: "post",
                        url: base_url + "/admin/orders/delete/" + order_id,
                        //data: 'recipeArray=' + recipeArray,
                        success: function (data) {
                            if(data == 'success'){
                                swal({
                                    text: "Order deleted successfully!",
                                    icon: "success",
                                    dangerMode: false,
                                }).then(function(value){
                                    location.reload();
                                });
                            }
                            else{
                                swal({
                                    text: "Unable to delete order!",
                                    icon: "warning",
                                    dangerMode: false,
                                }).then(function(value){
                                    location.reload();
                                });
                            }
                        }
                    });
                }
            });
        });
        $('#pending_filter').css("float", "right");

        //pending
        $('.pendingchk').hide();
        $('.chkpending').on('click', function () {
            $(this).next().find("select").show();
            $(this).hide();
        });

        //processing
        $('.processingchk').hide();
        $('.chkprocessing').on('click', function () {
            $(this).next().find("select").show();
            $(this).hide();
        });
        
        //complete
        $('.completechk').hide();
        $('.chkcomplete').on('click', function () {
            $(this).next().find("select").show();
            $(this).hide();
        });

        
        //cancel
        $('.canclchk').hide();
        $('.chkcancl').on('click', function () {
            $(this).next().find("select").show();
            $(this).hide();
        });

        $(document).on("submit", "#savedateform", function (e) {
            e.preventDefault();
            var form_data = $('#savedateform').serialize();
            $.ajax({
                type: "post",
                url: base_url + "/admin/orders/orderSaveCommittedDate",
                dataType: 'json',
                data: form_data,
                success: function (data) {
                    if (data.status == 'success') {
                        swal({
                            text: "Committed Delivery Date Saved Successfully.",
                            icon: "success",
                        }).then(function (value) {
                            loadAjaxOders();
                        });
                        $('.com_date').val("");
                        $("#addDateModal").modal('hide');
                    }
                    if(data.status == 'error'){
                        swal({
                            text: data.message,
                            icon: "warning",
                        }).then(function (value) {
                            // loadAjaxOders();
                        }); 
                        $('.com_date').val("");
                        $("#addDateModal").modal('hide');
                    }
                }
            });
            
        });
        
        $(document).on("submit", "#saveownerform", function (e) {
            e.preventDefault();
            var form_data = $('#saveownerform').serialize();
            $.ajax({
                type: "post",
                url: base_url + "/admin/orders/orderSaveOwner",
                dataType: 'json',
                data: form_data,
                success: function (data) {
                    if (data.status == 'success') {
                        swal({
                            text: "Owner Saved Successfully.",
                            icon: "success",
                        }).then(function (value) {
                            loadAjaxOders();
                        });
                        $('.order_owner').val("");
                        $("#addOwnerModal").modal('hide');
                    }
                }
            });

        });
        $(document).on('change','#custom_rows_listing', function () {
            var option = $(this).val();
           var filter = window.location.href.slice(window.location.href.indexOf('?')).split('?');
           if(filter[1]){
               filter = filter[1] + "&custom_rows_listing="+option;
            }
            else {
                var filter = "custom_rows_listing="+option;
            }
            $.ajax({
                method: "POST",
                url: base_url + "/admin/orders/saveCustomCount/",
                data: {option: option},
                dataType: 'json',
                success: function (data) {
                    if(data.status == 'success'){
                        $(".table-loader-processing").show();
                        loadAjaxOders(filter);
                    }else{
                        loadAjaxOders(filter);
                    }
                }
            });
            
        });
        //change status

        $(document).on('change','#site-id',function(){
            var selected = $(this).val();
            console.log(selected);
            $.ajax({ 
                method: "POST",
                data: {'selected': selected},         
                url: base_url + "/admin/orders/GetTagsSearch/",         
                success: function(data) {
                    $('.chosen-select-tags').html('').trigger("chosen:updated");
                    $('.chosen-select-tags').html(data).trigger("chosen:updated");
                    
                }
            });
        });

        
        $(document).on('change','.order_status', function () {
            //$("#changeorderstatus").modal('show');return false;
            var obj = $(this);
            var order_id = $(this).parents().next().val();
            //alert(order_id);
            var status = $(this).val();
            var current_site_id = 0;
            current_site_id = $(this).closest(".order-status-change").find(".current-site-id").val();
            var site_id = 0;
            site_id = $(this).closest(".order-status-change").find(".site-id").val();
            var current_site_name = 0;
            current_site_name = $(this).closest(".order-status-change").find(".current-site-name").val();
            var transport_level = 0;
            transport_level = $(this).closest(".order-status-change").find(".transport-level").val();
            var transport_to_site_level = 0;
            transport_to_site_level = $(this).closest(".order-status-change").find(".transport-to-site-level").val();
            var last_transport_site = 0;
            last_transport_site = $(this).closest(".order-status-change").find(".last_transport_site").val();
            var total_transport_level = 0;
            total_transport_level = $("#total_transport_level" + order_id).val();
            var currentstatus = $(this).parents('tr').find('.currentstatus').val();
            
            //$("#changeorderstatus").modal('show');
            //$('#orderstatusval').val(status);
            //$('#orderidval').val(order_id);
            //alert(last_transport_site);
            var admin = $(this).attr('admin');
            $noti = "";
            $title = "";
            if(admin == "yes"){
                $title = "There may be empty recipes in this order. Please review and make it correct to move forward.";
                $noti = "Are you sure to change the status?";
            }else{
                $noti = "Are you sure to change the status?";
            }
            $('.api-loading').show();
            if(status=="transport_shipping"){
                $title = "Are you sure to Transport/Shipping "+current_site_name+"?";
            }
            var enable_empty_recipe = "<?php echo Configure::read('recipe_empty') ?>"
            if(enable_empty_recipe == 0){
                var recipe_count = $(this).parents('tr').find('.recipe_count').text()
                if(recipe_count == 0){
                    $title = "There is not recipes in the request."
                }
            }
            swal({
                title: $title,
                text: $noti ,
                icon: "info",
                buttons: true,
            })
            .then(function(willChange){
                if (willChange) {
                    var orderForEmail = obj.parents('td').data('email');
                    var project_type = obj.parents('td').data('id');
                    console.log('Email : '+orderForEmail);
                    console.log('Project Type : '+project_type);
                    if(project_type==1 && status=='pending_wafer_service_approval'){
                        console.log('Project Type : '+project_type+', Status : '+status);
                        var checkSSOStatus = checkSsoOnStatusChange('userPrincipalName', orderForEmail);
                    }else if(project_type==0 && status=='pending_manager_approval'){
                        console.log('Project Type : '+project_type+', Status : '+status);
                        var checkSSOStatus = checkSsoOnStatusChange('userPrincipalName', orderForEmail);
                    }else{
                        $('#sso_request_completed').val(1);
                    }
                    var myVar =  setInterval(function(){
                        var sso_request_completed = $('#sso_request_completed').val();
                        if(sso_request_completed==1){
                                    clearInterval(myVar);
                                    $.ajax({
                                        method: "POST",
                                        url: base_url + "/admin/orders/changeorderstatus/" + order_id,
                                        data: {status: status,current_site_id: current_site_id,transport_level:transport_level,site_id:site_id,transport_to_site_level:transport_to_site_level,last_transport_site:last_transport_site,total_transport_level:total_transport_level},
                                        dataType: 'json',
                                        success: function (data) {
                                            $('.api-loading').hide();
                                            if(data.status == 'success'){
                                                swal({
                                                    text: data.msg,
                                                    icon: "success",
                                                    dangerMode: false,
                                                }).then(function(value){
                                                    $(".table-loader-all").show();
//                                                    var currentpage = parseInt($(document).find('#pending_order_pag .active a').text());
//                                                    var filter = window.location.href.slice(window.location.href.indexOf('?')).split('?');
//                                                    if(filter[1]){
    //                                                        filter = filter[1];
    //                                                    }else{
        //                                                        filter = '';
        //                                                    }
        //                                                    if(currentpage){
            //                                                        if(filter){
                //                                                            filter = filter + '&page=' + currentpage;
                //                                                        }else{
                    //                                                            filter = 'page=' + currentpage;
                    //                                                        }
                    //                                                    }
                    var filter = $(document).find('.currenturl').val();
                                                    //console.log(filter);
                                                    listingCheck(filter);
                                                    
                                                    //                                                    var currentpage = parseInt($(document).find('#processing_order_pag .active a').text());
//                                                    var filter = window.location.href.slice(window.location.href.indexOf('?')).split('?');
//                                                    if(filter[1]){
//                                                        filter = filter[1];
//                                                    }else{
//                                                        filter = '';
//                                                    }
//                                                    if(currentpage){
    //                                                        if(filter){
        //                                                            filter = filter + '&page=' + currentpage;
        //                                                        }else{
            //                                                            filter = 'page=' + currentpage;
            //                                                        }
            //                                                    }
            listingCheckPro(filter);
            listingCheckComplete(filter);
            //listingCheckCancel(filter);
                                                    //location.reload();
                                                });
                                            }else{


                                            if(data.msg == "Committed Delivery Date Required!"){

                                                swal({
                                                    title: data.msg,
                                                    text: "Please proceed with 'Yes' to add the date, and the order status will be changed automatically",
                                                    icon: "warning",
                                                    dangerMode: true,
                                                    buttons: {
                                                        cancel: "No",
                                                        confirm: {
                                                            text: "Yes",
                                                            value: true,
                                                            visible: true,
                                                            className: "btn-danger",
                                                        }
                                                    }
                                                }).then(function (value) {
                                                    if (value) {

                                                        $('#addDateModalFromStatus').modal('show');
                                                        $('#id_for_comm_date_from_status').val(dataId);
                                           
                                                    } else {

                                                    }

                                                });

                                            } else{


                                                swal({
                                                    text: data.msg,
                                                    icon: "warning",
                                                    dangerMode: false,
                                                }).then(function(value){
                                                    $(".table-loader-all").show();
                                                    var currentpage = parseInt($(document).find('#pending_order_pag .active a').text());

                                                    var filter = window.location.href.slice(window.location.href.indexOf('?')).split('?');
                                                    if(filter[1]){
                                                        filter = filter[1];
                                                    }else{
                                                        filter = '';
                                                    }
                                                    
                                                    if(currentpage){
                                                       if(filter || filter !== undefined ){
                                                           filter = filter + '&page=' + currentpage;
                                                        }else{
                                                            filter = 'page=' + currentpage;
                                                        }
                                                    }
                                                    //console.log(filter);
                                                    //location.reload();
                                                    listingCheck(filter);
                                                    
                                                    var currentpage = parseInt($(document).find('#processing_order_pag .active a').text());
                                                    var filter = window.location.href.slice(window.location.href.indexOf('?')).split('?');
                                                    if(filter[1]){
                                                        filter = filter[1];
                                                    }else{
                                                        filter = '';
                                                    }
                                                    if(currentpage){
                                                        if(filter){
                                                            filter = filter + '&page=' + currentpage;
                                                        }else{
                                                            filter = 'page=' + currentpage;
                                                        }
                                                    }
                                                    listingCheckPro(filter);

                                                    var currentpage = parseInt($(document).find('#completed_order_pag .active a').text());
                                                    
                                                    var filter = window.location.href.slice(window.location.href.indexOf('?')).split('?');
                                                    if(filter[1]){
                                                        filter = filter[1];
                                                    }else{
                                                        filter = '';
                                                    }

                                                    if(currentpage){
                                                       if(filter || filter !== undefined ){
                                                            filter = filter + '&page=' + currentpage;
                                                        }else{
                                                            filter = 'page=' + currentpage;
                                                        }
                                                    }
                                                    //console.log(filter);
                                                    //location.reload();
                                                    listingCheckComplete(filter);

                                                    var currentpage = parseInt($(document).find('#cancelled_order_pag .active a').text());

                                                    var filter = window.location.href.slice(window.location.href.indexOf('?')).split('?');
                                                    if(filter[1]){
                                                        filter = filter[1];
                                                    }else{
                                                        filter = '';
                                                    }

                                                    if(currentpage){
                                                       if(filter || filter !== undefined ){
                                                            filter = filter + '&page=' + currentpage;
                                                        }else{
                                                            filter = 'page=' + currentpage;
                                                        }
                                                    }
                                                    //console.log(filter);
                                                    //location.reload();
                                                    //listingCheckCancel(filter);
                                                });
                                            }

                                        }
                                    });
                                }
                            }, 1000);


                }else{
                    $('.api-loading').hide();
                    obj.val(currentstatus);
                }
            });
        });
        function loadAjaxOders(filter = null){
            $(".table-loader-all").show();
            if(filter == null) {
                var currentpage = parseInt($(document).find('#pending_order_pag .active a').text());
                var filter = window.location.href.slice(window.location.href.indexOf('?')).split('?');
                    if (filter[1]) {
                        filter = filter[1];
                    } else {
                        filter = '';
                    }
                    if (currentpage) {
                        if (filter || filter !== undefined) {
                            filter = filter + '&page=' + currentpage;
                        } else {
                            filter = 'page=' + currentpage;
                        }
                    }
                }
                else {
                    filter = filter;
                    
                }
                    listingCheck(filter);
                    if(filter == null) {
                        var currentpage = parseInt($(document).find('#processing_order_pag .active a').text());
                    var filter = window.location.href.slice(window.location.href.indexOf('?')).split('?');
                    if (filter[1]) {
                        filter = filter[1];
                    } else {
                        filter = '';
                    }
                    if (currentpage) {
                        if (filter) {
                            filter = filter + '&page=' + currentpage;
                        } else {
                            filter = 'page=' + currentpage;
                        }
                    }
                }
                else {
                    filter = filter;
                }
                listingCheckPro(filter);
                if(filter == null) {
                    var currentpage = parseInt($(document).find('#completed_order_pag .active a').text());
                    
                    var filter = window.location.href.slice(window.location.href.indexOf('?')).split('?');
                    if (filter[1]) {
                        filter = filter[1];
                    } else {
                        filter = '';
                    }

                    if (currentpage) {
                        if (filter || filter !== undefined) {
                            filter = filter + '&page=' + currentpage;
                        } else {
                            filter = 'page=' + currentpage;
                        }
                    }
                }
                else {
                    filter = filter;
                }
                listingCheckComplete(filter);
                    if(filter == null) {
                    var currentpage = parseInt($(document).find('#cancelled_order_pag .active a').text());
                    
                    var filter = window.location.href.slice(window.location.href.indexOf('?')).split('?');
                    if (filter[1]) {
                        filter = filter[1];
                    } else {
                        filter = '';
                    }
                    
                    if (currentpage) {
                        if (filter || filter !== undefined) {
                            filter = filter + '&page=' + currentpage;
                        } else {
                            filter = 'page=' + currentpage;
                        }
                    }
                }
                else {
                    filter = filter;   
                }
                    //listingCheckCancel(filter);
                }

                $(document).on('click','.removeSorting',function(e){
                    e.preventDefault();
        $this = $(this);
        var module = $(this).attr("module");
        swal({
            text: "Are you sure you want to remove sorting?",
            icon: "info",
            buttons: true,
        })
        .then(function(willChange){
            if (willChange) {
                $.ajax({
                    type: "post",
                    url: base_url + "/admin/orders/orderSaveSorting/" + module,
                    dataType: 'json',
                    success: function (data) {      
                        if(data.status == 'success'){
                            swal({
                                text: "Sorting removed successfully!",
                                icon: "success",
                                dangerMode: false,
                            })
                            $this.parent('div').hide();
                            loadAjaxOders();
                        }
                        else{
                            swal({
                                text: "Unable to remove sorting!",
                                icon: "warning",
                                dangerMode: false,
                            }).then(function(value){
                                //location.reload();
                            });
                        }
                    }
                });
            }
        });
    });
   //oTable = $('#pending').DataTable();
           /* oTable = $('#pending').DataTable( {
                order: [],
                searching: false, 
                paging: false, 
                info: false,
            });
            var sortCol = $('.sorting_column_pending').val();
         //alert(sortCol);
            var orderVal = sortCol.split(","); 
            var first = orderVal.shift();
            var sec = orderVal.pop();
            var orderVal1 = [first,sec];
            // if(sortCol){
            //     orderVal = sortCol.split(",");
            // }
            alert(orderVal1);
            if(orderVal){
                oTable.order(orderVal1).draw();
            }
    $(document).on('click','#pending thead th',function(e){
        alert('hi');
        //$('#pending thead').on('click', 'th', function () {
           // alert(this.innerHTML);
             var column_name = $(this).attr('data-name');
             var table = oTable;
             console.log(table);
             var index = table.column(this).index();
             var oo = table.order();
             alert(oo);
             oo = oo.toString();
             var sort = oo.split(",");
             var sdata = sort[0]+ ',' + column_name + ',' + sort[1];
             console.log(sdata);
             alert(column_name);
            var tableName = 'pending';
           //alert('index : '+oo);
           $.ajax({
                type: "POST",
                url: base_url + "admin/orders/orderSaveSorting/",
                data: "name="+sdata + '&tableName=' + tableName,
                dataType: 'json',
                success: function(data)
                {
                    if(data.status == 'update')
                    {
                        var filter = $(document).find('.currenturl').val();
                        //console.log(filter);
                        listingCheck(filter,'pending');
                        //alert(data.msg);
                        //response = false;
                        //$('.orders_pending').show();
                    }else
                    {
                            // alert(data.msg);
                        //response = true;
                       // $('.orders_pending').show();
                    }
                }
            });

        });*/
});

    




</script>
<?= $this->element('Modal/add_recipe_group') ?>
<?= $this->element('Modal/view_recipe_group') ?>
<?= $this->element('Modal/add_committed_date') ?>
<?= $this->element('Modal/add_order_owner') ?>
<?= $this->element('Modal/redo_order_info') ?>
