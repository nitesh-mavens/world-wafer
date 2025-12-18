<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Order $order
 */
?>
<style>
    .dataTables_filter label { float: right; }
    .none{display: none;}
    .table-responsive.tableruler {overflow-x: hidden;}
</style>
<div class="row">

        <div class="col-lg-12">
            <?php 
                
                if($userRole != 3){
                    ?>
            <div class="top-buttons pull-left">
          <ul class="no-padding">
          <li class="btn btn-sm btn-white new-button"><i class="fa fa-tencent-weibo"></i><?= $this->Html->link(__($this->Custom->getLangSettings('RECIPE_GROUP_CREATE_TITLE',$langarray)), ['controller' => 'RecipeGroups' ,'action' => 'add']) ?></li>
          </ul>
         </div>
             <?php
                }
                ?>
            <div class="ibox float-e-margins">
                
                
                    <div class="ibox-title pend-order">
                    <h5><?= $this->Custom->getLangSettings('CREATE_EXISTING_ORDER', $langarray) ?> </h5>
                    <div class="ibox-tools">
                        <div class="btn-group ">
                        </div>
                    </div>
                    </div>
                   
                
                <div class="ibox-content">
                    <div class="row">
                        <div class="col-sm-6"> </div>
                        <div class="col-sm-6"><div class="filter-search">
                            <label>                  
                                <input type="text" class="form-control input-sm" id="filter" placeholder ="Search">
                            </label></div>
                        </div>
                    </div>
                    <div class="table-responsive tableruler">
                        <table id ="allRecipeGroup" class="footable table table-striped table-bordered table-hover m-t-md pull-left"  data-page-size="50" data-filter=#filter>
                           
                                <thead>
                                    <tr>
                                        <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('RECIPE_GROUP_FIELD_ID',$langarray) ?></th>   
                                        <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('WAFER_TYPE_FIELD_WAFER_TYPE', $langarray) ?></th>
                                        <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('RECIPE_GROUP_FIELD_DESCRIPTION',$langarray) ?></th>
                                        <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('COMMON_ACTIONS',$langarray) ?><?= $this->Custom->getLangSettings('COMMON_ACTIONS', $textlangarray) ?></th>
                                        
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                            $i = (!empty($_GET['page'])) ? (($_GET['page'] - 1) * 50) + 1 : 1;
                           
                             $count =  count($allRecipeGroups);
                            $viewRecipeiTitle = $this->Custom->getLangSettings("LIST_OF_RECIPES",$langarray);
                            $createOrderTitle = $this->Custom->getLangSettings("SIDEBAR_MENU_CREATE_ORDER",$langarray);
                            if(!empty($count > 0)){
                                $html = '';
                                foreach($allRecipeGroups as $allRecipeGroup){
                                    
                                


 $html .='<tr class="groupname"><td>'.$allRecipeGroup['groupname'].'</td><td>'.$allRecipeGroup['wafer_type']['wafer_type'].'</td><td>'.$allRecipeGroup['group_description'].'</td><td>'.$this->Html->link(__('<i class="fa fa-plus create-order" id='.$allRecipeGroup['id'].' aria-hidden="true" title="'.$createOrderTitle.'"></i>'), ['controller' => 'Orders', 'action' => 'add', $allRecipeGroup['id']], ['escape' => false]).' '.$this->Html->link(__('<i class="fa fa-eye view-existing-group" id='.$allRecipeGroup['id'].' aria-hidden="true" title="'.$viewRecipeiTitle.'"></i>'), [], ['escape' => false]).'</td>';   

                                }
                                echo $html;
                            }else{
                            ?><tr><td colspan="10">Please create recipe group to create order from existing flow.</td></tr>
                           <?php } ?>
                                </tbody>
                                <tfoot>
                        <tr>
                            <td colspan="12">
                                <ul class="pagination pull-right"></ul>
                            </td>
                        </tr>
                        </tfoot>
                        </table>

                    </div>

                </div>



            </div>
        </div>


    </div>
<div class="wrapper-content-inner animated fadeInRight" style="display:none">
    <div class="row">
        <div class="col-lg-12">
            
            
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('CREATE_EXISTING_ORDER',$langarray) ?>
                        <?php $languageSetting  = $this->viewVars['lang_record']; ?>
                         </h5>
                </div>
                <div class="ibox-content">                   
                    <div class="row">
                        <div class="top-buttons pull-left">
                            <form action="" method="get">
                                <input type="text" class="" name="search" value="<?= $search ?>">
                                <input type="submit">
                            </form>
                        </div>
                    </div>
                    <table class="footable table table-striped table-bordered table-hover m-t-md pull-left"  data-page-size="50" data-filter=#filter>
                        <thead>
                            <tr>
                               
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('RECIPE_GROUP_FIELD_ID',$langarray) ?>
                                        </th>
                                        <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('RECIPE_GROUP_FIELD_DESCRIPTION',$langarray) ?>
                                        </th>                                                                      
                                        <th scope="col" data-sort-ignore="true"  data-hide="phone,tablet" class="actions">
                                            <?= $this->Custom->getLangSettings('COMMON_ACTIONS',$langarray) ?><?= $this->Custom->getLangSettings('COMMON_ACTIONS', $textlangarray) ?>
                                        </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = (!empty($_GET['page'])) ? (($_GET['page'] - 1) * 50) + 1 : 1;
                           
                            $count =  count($allRecipeGroups);
                            if(!empty($count > 0)){
                                $html = '';
                                foreach($allRecipeGroups as $allRecipeGroup){
                                    
                                    $html .='<tr class="groupname"><td>'.$allRecipeGroup['groupname'].'</td><td>'.$allRecipeGroup['group_description'].'</td><td><span class="create-order" id='.$allRecipeGroup['id'].'>'.$this->Html->link('Create-Order',['controller' => 'Orders', 'action' => 'add', $allRecipeGroup['id']]).'</span>'. ' '.' <span class="view-existing-group" id='.$allRecipeGroup['id'].'>List-Of-Recipe</span></td>';

                                }
                                echo $html;
                            }else{
                            ?><tr><td colspan="10">No record found</td></tr>
                           <?php } ?>
                        </tbody>
                        <tfoot>
                        <tr>
                            <td colspan="12">
                                <ul class="pagination pull-right"></ul>
                            </td>
                        </tr>
                        </tfoot>
                    </table>
                    
                </div>
            </div>
        </div>
    </div>
    <!--div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(['format' => __('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')]) ?></p>
    </div-->
</div>
<?= $this->Html->script('jquery.js') ?>
<?= $this->Html->script('plugins/dataTables/datatables.min.js') ?>
<script>
    $(document).ready(function(){
        $('.footable').footable(
                        {'ordering' : false});
    })
    $(document).on('click','.view-existing-group',function(e){
        
        e.preventDefault();
        var recipeGroupId = $(this).attr('id');
        
        $.ajax({
            type: "post",
            url: base_url + "/admin/orders/orderRecipeView/" + recipeGroupId,
            //data: 'groupname=' + groupName + '&' + 'groupDes=' + groupDes, 
            async: false,
            dataType: 'json',
            success: function (data) {
                if(data.recipeGroup == 'error'){
                    //alert('Unable to add Recipe Group.');
                    swal({
                        text: "Unable to add Recipe Group.",
                        icon: "warning",
                    });
                    return false;

                }else{
                
            $("#viewRecipeModal").modal('show');

                    $('#groupName').text(data.recipeGroup.groupname);
                    $('#groupDesc').text(data.recipeGroup.group_description);
                    $('#waferType').text(data.waferType);
                    $('#groupRespies').html('');

                    $.each(data.groupRecipes,function(key,val){
                         // console.log(val);
                        $('#groupRespies').append(val.name + "<br>") ;
                    })
                    //console.log(data.recipeGroup.group_description);
                }
            }
        });
    })
    
    var removeButtonHTML = '&nbsp;<button type="button" class="btn btn-info btn-xs removeLotbtn" ><?= $this->Custom->getLangSettings('ORDER_REMOVE_LOT_TEXT',$langarray) ?></button></div></div>';
    $('#search').keyup(function(){
        
        if(this.value){
            $( ".groupname").css('display','none');
            $('.tablingg table tr td b:contains(' + this.value + ')').parents('.p_grid_add,.cate_title').css('display','block').addClass('iamactive');
        }else{
            $( ".groupname").show();
        }
        
        //var val = $(this).val();
        //alert(val);
        //$('.content:contains("'+text+'")').show();
        //$( ".recipetable tr td").hide();
        
        //$.each($('.groupname'),function(){
            //$(this):contains(val).show();
            //var value = $(this).attr('class');    
            //$(this).attr('class')contains(val).show();
        //})
        
        //alert(value);
        //$( ".recipetable tr:contains("+val+" )" ).show();
        
    })
    $(document).ready(function () {
        $("#wafer-provided-by").on("change", function () {
            if ($(this).val() == 0)
            {
                $(".wafer_type_visibility").hide();
                $(".coatcheck").show();
               // $("#order-field-shipping-to").text('');
                $(".shipping_from").show();
                $(".shipping_to").show();
            } else
            {
                $(".coatcheck").hide();
                $(".wafer_type_visibility").show();
                $(".shipping_from").hide();
                //$("#order-field-shipping-to").text(address);
                $(".shipping_to").show();
            }
        });
    });

    $(document).on("click",".select_image",function(){
       $(".get_image").trigger("click");
    
    });

    $(document).on("change",".get_image",function(){
        var image = $("#get_image")[0].files[0];
       if (image != null && typeof image != 'undefined') {
        var size = parseFloat(image.size / 1024).toFixed(2);
        var image_name = image.name;
        var image_type = image.type.split("/");
       
        if (image_type[1] !== "jpg" && image_type[1] !== "jpeg" && image_type[1] !== "png") {
            //alert("Invalid Format. Allowed Format: JPG, JPEG, PNG");
            swal({
                text: "Invalid Format. Allowed Format: JPG, JPEG, PNG",
                icon: "warning",
            });
            return false;
        }
        else if(size > 970 ){
            //alert("Invalid Image Size. Image size must be less than 1 MB");
            swal({
                text: "Invalid Image Size. Image size must be less than 1 MB",
                icon: "warning",
            });
            return false;
        }
        else {
            $(document).find(".image_name").html(image_name+" <span class='remove_image' style='cursor:pointer;'>x</span>");
            $(document).find(".select_image").html("Change");
            
        }
         readURL(this);
    }
    });

    $(document).on("click",".remove_image",function(){
         $(document).find(".image_name").html('');
        $(document).find(".select_image").html("Select file");
        $(document).find("input[type=file]").val('');
    });

    // $('#allRecipeGroup').DataTable(
    //             {"bSort": false, "bPaginate": false, "language": {search: "", searchPlaceholder: "Search..."}, }
    //     );
</script>
<?= $this->element('Modal/add_recipe') ?>
<?= $this->element('Modal/view_recipe_group') ?>