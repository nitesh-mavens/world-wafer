<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\EntityInterface[]|\Cake\Collection\CollectionInterface $bU
 */
use Cake\Core\Configure;
$user_main_role_id = $this->request->session()->read('user_main_role_id');
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('BU_LISTING_TITLE',$langarray) ?></h5>
                </div>
                <div class="ibox-content">
					<div class="table-responsive">
                        <?= $this->Form->create(null, ['class' => 'form-horizontal','id' => 'searchForm','type'=>'get']) ?>
                        <div class="row margin-bottom zero-padding">

                            <div class="col-md-4">
                                            <div class="form-arrow">
                                                        <?php if(isset($searchbusinessunit)){
                                                        $valbusinessunit =  $searchbusinessunit;

                                                    }else{
                                                        $valbusinessunit =  '';
                                                    }
                                                        ?> 
                                                 <?php echo $this->Form->control('business_unit', ['required'=>false,'options'=>$businessUnits,'class' => 'form-control' ,'value' => $valbusinessunit, 'label' => false,'empty'=>$this->Custom->getLangSettings('USER_FIELD_ORGANIZATION',$langarray)]); ?>
                                               </div>    
                                            </div>
                                            <div class="col-md-4 text-right top-margin">
                                            <?php echo $this->Form->button($this->Custom->getLangSettings('BUSINESS_UNIT_LISTING_SEARCH_BUTTON',$langarray), ['class'=>"btn btn-primary" ,'id'=>"search_filter",'title' =>  $this->Custom->getLangSettings('BUSINESS_UNIT_LISTING_SEARCH_BUTTON', $helptextlangarray)]); ?>
                            <?php echo $this->Html->link($this->Custom->getLangSettings('BUSINESS_UNIT_LISTING_CLEAR_SEARCH_BUTTON',$langarray), array('controller' => 'bu', 'action' => 'index'), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangSettings('BUSINESS_UNIT_LISTING_CLEAR_SEARCH_BUTTON', $helptextlangarray))); ?>
                                            
                                                <?= $this->Form->end() ?>
                                            
                                            </div>
                                            </div> 
               
                    <table class="footable table table-striped table-bordered table-hover" data-page-size="10" data-filter=#filter>
                        <thead>
                            <tr>
                                <!--th scope="col"><?= $this->Custom->getLangSettings('COMMON_SR_NO',$langarray) ?></th-->
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('USER_FIELD_ORGANIZATION',$langarray) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('BU_FIELD_BUSINESS_UNIT',$langarray) ?></th>
                                <!-- <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('BU_WIP_LIMIT',$langarray) ?></th> -->
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet" class="actions"><?= $this->Custom->getLangSettings('BUSINESS_UNIT_ACTIONS',$langarray) ?><?= $this->Custom->getLangSettings('BUSINESS_UNIT_ACTIONS', $textlangarray) ?></th>
                            
                            </tr>
                        </thead>
                        <tbody>
                            <?php   $i = (!empty($_GET['page'])) ? (($_GET['page'] - 1) * 10) + 1 : 1;
                            $count =  count($bU);
                            if(!empty($count >0 )){
                             foreach ($bU as $bU): ?>
                                <tr>
                                    <td><?= h($bU->businessUnit_name) ?></td>
                                    <td><?= h($bU->name) ?></td>
                                    <!-- <td><?= h($bU->wip_limit) ?></td> -->
                                    <?php
                                     if (in_array($user_main_role_id, Configure::read('super_admin_access')) || $user['business_unit'] == $bU->business_unit_id){ ?>
                                    <td class="actions">
                                    <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit"></i>'), ['action' => 'edit', $bU->id],['escape'=>false]) ?>
                                    <?= $this->Html->link(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete'],['escape'=>false , 'class' => 'bu_delete','id' => $bU->id]) ?>
                                        
                                        <?php if(in_array($bU->id, $bu_history)){
                                        if($valsCount[$bU->id] > 1){
                                        $latestRecordId = $this->Custom->getLatestHistoryRecordId($bU->id,'bu_id','BuHistory');
                                        echo $this->Html->link(__('<i class="fa fa-history" aria-hidden="true" title="History"></i>'), ['action' => 'history',$bU->id,$latestRecordId],['escape'=>false , 'class' => 'history']); 
                                             }
                                        }?>
                                    </td>
                                    <?php } ?>
                                </tr>
                                <?php endforeach; } else { ?><tr><td colspan="11">No record found</td></tr><?php } ?>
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
</div>
<script>
    $(document).ready(function () {
        $('.footable').footable({'ordering' : false});
        //$('.footable2').footable();
        $(".bu_delete").on("click",function(e){
            e.preventDefault();
            var bu_id = $(this).attr("id");
            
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
                        url: base_url + "admin/bu/delete/" + bu_id,
                        //data: 'recipeArray=' + recipeArray,
                        success: function (data) {
                            location.reload();
                        }
                    });
                } 
            });
        }) 
    });
</script>
