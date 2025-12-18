<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Recipe[]|\Cake\Collection\CollectionInterface $recipes
 */
use Cake\Core\Configure;
?>
<style>
    .none{display: none;}
</style>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
           <!-- <div class="top-buttons pull-left">
          <ul class="no-padding">
          <li class="btn btn-sm btn-white new-button"><i class="fa fa-tencent-weibo"></i><?=$this->Html->link(__($this->Custom->getLangSettings('RECIPE_CREATE_TITLE', $langarray)), ['action' => 'add'])?></li>
          </ul>
         </div> -->

            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?=$this->Custom->getLangSettings('RECIPE_LISTING_TITLE', $langarray)?>
                        <?php $languageSetting = $this->viewVars['lang_record'];?>
                         </h5>
                </div>
                <div class="ibox-content">
                    <?=$this->Form->create(null, ['class' => 'form-horizontal', 'id' => 'searchForm', 'type' => 'get'])?>
                     <div class="row margin-bottom zero-padding">
                     <div class="col-lg-3 search-box-height">
                        <div class="form-group search-mar">
                            <?php if (isset($searchordersiteid)) {
                                    $searchordersiteids = $searchordersiteid;
                                } else {
                                    $searchordersiteids = '';
                                }
                                ?>
                            <?php echo $this->Form->control('site_id', ['required' => false, 'multiple' => 'multiple', 'options' => $sites, 'class' => 'chosen-select Sites','id'=>'select_sites', 'value' => $searchordersiteids, 'label' => false, 'data-placeholder' => "Select Sites"]); ?>
                        </div>

                    </div>
                     <div class="col-md-3">
                     <input type="text" value="<?php if (isset($searchrecipename)) {echo $searchrecipename;}?>" placeholder="<?=$this->Custom->getLangSettings('RECIPE_FIELD_NAME', $langarray)?>" id="search_recipename" name="search_recipename" class="form-control">
                     </div>

                     <div class="col-md-3">
                     <input type="text" value="<?php if (isset($searchrouteid)) {echo $searchrouteid;}?>" placeholder="<?=$this->Custom->getLangSettings('RECIPE_FIELD_PD_ID', $langarray)?>" id="search_routeid" name="search_routeid" class="form-control">
                     </div>

                    <div class="col-md-3">
                        <input type="text" value="<?php if (isset($searchexid)) {echo $searchexid;}?>" placeholder="<?=$this->Custom->getLangSettings('TOOL_FIELD_HEX_ID', $langarray)?>" id="search_hexid" name="search_hexid" class="form-control">
                    </div>

                     <div class="col-md-3">
                     <input type="text" value="<?php if (isset($searchrecipeid)) {echo $searchrecipeid;}?>" placeholder="<?=$this->Custom->getLangSettings('RECIPE_FIELD_ID', $langarray)?>"  id="search_recipeid" name="search_recipeid" class="form-control">
                     </div>

                     <div class="col-md-3">
                     <input type="text" value="<?php if (isset($searchtool)) {echo $searchtool;}?>" placeholder="<?=$this->Custom->getLangSettings('RECIPE_FIELD_TOOL', $langarray)?>" id="search_tool" name="search_tool" class="form-control">
                     </div>

                     <div class="col-md-3">
                     <div class="form-arrow">

                                      <?php if (isset($searchrecipetype)) {
    $valrecipetype = $searchrecipetype;

} else {
    $valrecipetype = '';
}
?>
<?php echo $this->Form->control('recipetype', ['required' => false, 'options' => $getrecipetypes, 'class' => 'form-control', 'value' => $valrecipetype, 'label' => false, 'empty' => $this->Custom->getLangSettings('RECIPE_FIELD_RECIPE_TYPE', $langarray)]); ?>
                           </div>
                     </div>
                     <div class="col-md-3">
                     <div class="form-arrow">

                                      <?php if (isset($searchprocesstype)) {
    $valprocesstype = $searchprocesstype;

} else {
    $valprocesstype = '';
}
?>
<?php echo $this->Form->control('processtype', ['required' => false, 'options' => $processTypeDropDown, 'class' => 'form-control', 'value' => $valprocesstype, 'label' => false, 'empty' => $this->Custom->getLangSettings('PROCESS_PARAMS_FIELD_TYPE', $langarray)]); ?>
                           </div>
                     </div>

                     <!--<div class="col-md-3">
                     <div class="form-arrow">
                                       <?php /*if(isset($searchrecipedependent)){
$valrecipedependent =  $searchrecipedependent;

}else{
$valrecipedependent =  '';
}*/
?>
<?php //echo $this->Form->control('recipedependent', ['required'=>false,'options'=>$recipeDepds,'class' => 'form-control' ,'value' => $valrecipedependent, 'label' => false,'empty'=>'Recipe Dependent']); ?>
                    </div>
                                   </div>-->

                                   <!--div class="col-md-3">
                                   <div class="form-arrow">
                                                   <?php if (isset($searchstatus)) {
    $valstatus = $searchstatus;

} else {
    $valstatus = '';
}
?>
            <?php echo $this->Form->control('status', ['required' => false, 'options' => $getstatus, 'class' => 'form-control ', 'value' => $valstatus, 'label' => false, 'empty' => $this->Custom->getLangSettings('COMMON_STATUS', $langarray)]); ?>
                                               </div>
                                               </div>

                        <div class="col-md-3">
                                   <div class="form-arrow">
                                                   <?php if (isset($completedstatus)) {
    $valcompstatus = $completedstatus;

} else {
    $valcompstatus = '';
}
?>
            <?php echo $this->Form->control('is_completed', ['required' => false, 'options' => $getcompletedstatus, 'class' => 'form-control ', 'value' => $valcompstatus, 'label' => false, 'empty' => $this->Custom->getLangSettings('RECIPE_FIELD_COMPLETED_NOT', $langarray)]); ?>
                                               </div>
                                               </div-->

                                     <div class="col-md-3 text-left top-margin">
                                     <?php echo $this->Form->button($this->Custom->getLangSettings('RECIPE_LISTING_SEARCH_BUTTON', $langarray), ['class' => "btn btn-primary", 'id' => "search_filter", 'title' => $this->Custom->getLangSettings('RECIPE_LISTING_SEARCH_BUTTON', $helptextlangarray)]); ?>
                                    <?php echo $this->Html->link($this->Custom->getLangSettings('RECIPE_LISTING_CLEAR_SEARCH_BUTTON', $langarray), array('controller' => 'recipes', 'action' => 'index', '?' => ['site_id' => '']), array('class' => 'btn btn-white', 'title' => $this->Custom->getLangSettings('RECIPE_LISTING_CLEAR_SEARCH_BUTTON', $helptextlangarray))); ?>

                        <?=$this->Form->end()?>

                                     </div>



                     </div>


                <div class="table-responsive tableruler">
                    <table class="footable table table-striped table-bordered table-hover m-t-md pull-left"  data-page-size="50" data-filter=#filter>
                        <thead>
                            <tr>

                                <!--th scope="col" data-sort-ignore="true"><?=$this->Custom->getLangSettings('COMMON_SR_NO', $langarray)?>
                                </th-->
                                <th scope="col" data-sort-ignore="true"><?=$this->Custom->getLangSettings('ORDER_MANAGE_FIELD_NAME', $langarray)?></th>
                                <th scope="col" data-sort-ignore="true"><?=$this->Custom->getLangSettings('RECIPE_FIELD_NAME', $langarray)?>
                                </th>
                               <!-- <th scope="col" data-sort-ignore="true"><?=$this->Custom->getLangSettings('EQUIPMENT_RECIPE_NAME', $langarray)?>
                                </th> -->
                                <th scope="col" data-sort-ignore="true"><?=$this->Custom->getLangSettings('RECIPE_FIELD_ID', $langarray)?>
                                </th>
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet">
                                    <?=$this->Custom->getLangSettings('RECIPE_FIELD_PD_ID', $langarray)?>
                                </th>
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet">
                                    <?=$this->Custom->getLangSettings('TOOL_FIELD_HEX_ID', $langarray)?>
                                </th>
                                <th scope="col" data-sort-ignore="true"  data-hide="phone,tablet">
                                     <?=$this->Custom->getLangSettings('RECIPE_FIELD_TOOL', $langarray)?>
                                </th>
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet">
                                     <?=$this->Custom->getLangSettings('RECIPE_FIELD_RECIPE_TYPE', $langarray)?>
                                </th>
                                <!--th scope="col" data-sort-ignore="true" data-hide="phone,tablet">
                                    <?=$this->Custom->getLangSettings('COMMON_STATUS', $langarray)?>
                                </th-->
<!--                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet">
                                     <?=$this->Custom->getLangSettings('COMMON_CREATED_DATE', $langarray)?>
                                </th>-->
                                <th scope="col" data-sort-ignore="true"  data-hide="phone,tablet" class="actions">
                                    <?=$this->Custom->getLangSettings('MANAGE_RECIPE_ACTIONS', $langarray)?>
                                    <?=$this->Custom->getLangSettings('MANAGE_RECIPE_ACTIONS', $textlangarray)?>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
$i = (!empty($_GET['page'])) ? (($_GET['page'] - 1) * 50) + 1 : 1;

$count = count($recipes);
if (!empty($count > 0)) {

    // echo '<pre>';
    // print_r($recipes); die;
    foreach ($recipes as $recipe):
    ?>
                                <tr>
                                    <!--td><?=$this->Html->link($i, ['controller' => 'Recipes', 'action' => 'view', $recipe->id])?></td-->
                                    <td><img src="<?php echo $this->Custom->siteurl(); ?>img/uploads/flags/<?php echo $recipe['site']['flag'] ?>" width="25" title="<?=h($recipe['site']['site_name'])?>"></td>
                                    <td>
                                    <?php
$recipeName = $recipe->recipe_name;
    if (in_array($userRoleId, Configure::read('recipe_name_with_hex_id_access'))) {
        if (!empty($recipe->Tools)) {
            if ($recipe->Tools->hex_id) {
                $recipeName = $recipe->recipe_name . ' - ' . $recipe->Tools->hex_id;
            } else {
                $recipeName = $recipe->recipe_name;
            }

        }
    }
    ?>
                                    <?=h($recipeName)?></td>
                                 <!--   <td><?=h(($recipe->equipment_recipe_name) ? $recipe->equipment_recipe_name : '-----')?></td> -->
                                    <td><?=h($recipe->recipeid)?></td>
                                    <td><?=h($recipe->routeid)?></td>
                                <td><?php if (isset($recipe->Tools->hex_id)) {echo $recipe->Tools->hex_id;}?></td>
                                    <td>
                                    <?php
if (isset($recipe->Tools->tool_name)) {
        $this->Html->link($recipe->Tools->tool_name, ['controller' => 'Tools', 'action' => 'view', $recipe->Tools->id]);
    }
    ?>


                                </td>
                                   <td><?=h(($recipe->recipe_type == 0) ? "FEOL" : ($recipe->recipe_type == 1 ? "BEOL" : "BOTH"))?></td>
                                   <!--td>
                                        <?php
if ($recipe->status == 1) {
        $recipe_status = "Inactive";
        $class = 'label-pending';
    } else {
        $recipe_status = "Active";
        $class = 'label-primary';

    }
    ?>
                                       <span class="label <?=$class;?> chkstatus"><i class="fa fa-check"></i><?=h($recipe_status)?></span>
                                        <?php
//                                         if($pending['order_chargeable'] == 1){
    //                                            $opt = $status;
    //                                        }
    //                                        else
    //                                        {
    //                                             $opt = $noncharge_status;
    //                                        }
    echo $this->Form->control('status', ['required' => false, 'options' => $getstatus, 'class' => 'form-control recipe_status none', 'value' => $recipe->status, 'label' => false]); ?>         <?php echo $this->Form->control('recipe_id', ['required' => false, 'type' => 'hidden', 'class' => 'form-control recipeid', 'value' => $recipe->id, 'label' => false]); ?>
                                    </td-->
                                    <!--td><?=h(($recipe->status == 1) ? "Inactive" : "Active")?></td-->
<!--                                    <td><?php
$date = new DateTime($recipe->created);
    echo $date->format('m/d/Y');?> </td>-->

                                    <td class="actions">

                                        <?=$this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit"></i>'), ['action' => 'edit', $recipe->id], ['escape' => false])?>
                                        <?php //$this->Form->postLink(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete', $recipe->id],['escape'=>false,'confirm' => __('Are you sure you want to delete - {0}?', $recipe->recipe_name)]) ?>
                                        <?php

    if ($recipe->site_id == $selectedSites || in_array($userRoleId, Configure::read('organization_drop_access'))) {
        echo $this->Html->link(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete'], ['escape' => false, 'class' => 'recipe_delete', 'id' => $recipe->id]);
    }?>


                                        <?php if (in_array($recipe->id, $recipe_history)) {
        if ($valsCount[$recipe->id] > 1) {
            $latestRecordId = $this->Custom->getLatestHistoryRecordId($recipe->id, 'recipe_id', 'RecipeHistory');
            echo $this->Html->link(__('<i class="fa fa-history" aria-hidden="true" title="History"></i>'), ['action' => 'history', $recipe->id, $latestRecordId], ['escape' => false, 'class' => 'history']);
        }

    }?>

                                    </td>
                                </tr>
                                <?php
$i++;
    endforeach;} else {
    ?><tr><td colspan="10">No record found</td></tr>
                           <?php }?>
                        </tbody>
                        <tfoot style="display:none">
                        <tr>
                            <td colspan="12">
                                <ul class="pagination pull-right" style="display:none"></ul>
                            </td>
                        </tr>
                        </tfoot>
                    </table>
                    <div class="paginator">
                        <ul class="pagination">
                            <?=$this->Paginator->first('<< ')?>
                            <?=$this->Paginator->prev('< ')?>
                            <?=$this->Paginator->numbers()?>
                            <?=$this->Paginator->next(' >')?>
                            <?=$this->Paginator->last(' >>')?>
                        </ul>
                        <p><?=$this->Paginator->counter(['format' => __('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')])?></p>
                    </div>
                </div>
                </div>

            </div>

        </div>
    </div>

</div>
<script>
    $(document).ready(function () {
        $('.footable').footable({'ordering' : false});
        //$('.footable2').footable();
        $(".recipe_delete").on("click",function(e){
            e.preventDefault();
            var recipe_id = $(this).attr("id");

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
                        url: base_url + "/admin/recipes/delete/" + recipe_id,
                        //data: 'recipeArray=' + recipeArray,
                        success: function (data) {
                             if(data == 1){
                                swal({
                                    text: "Recipe deleted successfully!!",
                                    icon: "success",
                                    dangerMode: false,
                                }).then(function(value){
                                    location.reload();
                                });
                            }else{
                                swal({
                                    text: "Please try again later.",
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

        $('.chkstatus').on('click', function () {
            $(this).next().find("select").show();
            $(this).hide();
        });

        $('.recipe_status').on('change', function () {
            var recipe_id = $(this).parents().next().val();
            var status = $(this).val();

            swal({
                text: "Are you sure to change the status?",
                icon: "info",
                buttons: true,
            })
            .then(function(willChange){
                if (willChange) {
                    $.ajax({
                        method: "POST",
                        url: base_url + "/admin/recipes/changerecipestatus/" + recipe_id,
                        data: {status: status},
                        success: function (data) {
                            if(data == 1){
                                swal({
                                    text: "Recipe status changed successfully!!",
                                    icon: "success",
                                    dangerMode: false,
                                }).then(function(value){
                                    location.reload();
                                });
                                //alert('Recipe status changed successfully!!');
                                //location.reload();
                            }else{
                                swal({
                                    text: "Please try again later.",
                                    icon: "warning",
                                    dangerMode: false,
                                }).then(function(value){
                                    location.reload();
                                });
                                //alert('Please try again later.');
                                //location.reload();
                            }
                        }
                    });
                }
            });
        });

        // $('#select_sites').click()
        $('#select_sites').on('change', function () {
            var site_ids = $(this).val();
            //alert(site_ids);
            $.ajax({
                method: "POST",
                        url: base_url + "/admin/recipes/ajaxchangeProcessarea/",
                        data: {site_id: site_ids},
                        success: function (data) {
                            $("#processtype").html('');
                            $("#processtype").html(data);
                        }
            })
        });
    });
</script>