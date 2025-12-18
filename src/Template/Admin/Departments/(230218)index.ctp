<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Department[]|\Cake\Collection\CollectionInterface $departments
 */
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <div class="top-buttons pull-left">
            <ul class="no-padding">
            <li class="btn btn-sm btn-white new-button"><i class="fa fa-cogs"></i><?= $this->Html->link(__($this->Custom->getLangSettings('SIDEBAR_MENU_DEPARTMENT_ADD',$langarray)), ['action' => 'add']) ?></li>
            </ul>
           </div>
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('DEPARTMENT_LISTING_TITLE',$langarray) ?></h5>
                </div>
                <div class="ibox-content">
					<div class="table-responsive">
                                            <?= $this->Form->create(null, ['class' => 'form-horizontal','id' => 'searchForm','type'=>'get']) ?>
                                              <div class="col-md-12 margin-bottom zero-padding">
                                            <div class="col-md-4">
                                            <div class="form-arrow">
                                                        <?php if(isset($searchbusinessunit)){
                                                        $valbusinessunit =  $searchbusinessunit;

                                                    }else{
                                                        $valbusinessunit =  '';
                                                    }
                                                        ?> 
                 <?php echo $this->Form->control('business_unit', ['required'=>false,'options'=>$businessUnits,'class' => 'form-control' ,'value' => $valbusinessunit, 'label' => false,'empty'=>$this->Custom->getLangSettings('DEPARTMENT_FIELD_ORGANIZATION',$langarray)]); ?>
                                               </div>    
                                            </div>
                                            
                                            <div class="col-md-4">
                                            <div class="form-arrow">
                                            
                                                               <?php if(isset($searchstatus)){
                                                               $valstatus =  $searchstatus;

                                                           }else{
                                                               $valstatus =  '';
                                                           }
                                                               ?> 
                        <?php echo $this->Form->control('status', ['required'=>false,'options'=>$getstatus,'class' => 'form-control' ,'value' => $valstatus, 'label' => false,'empty'=>$this->Custom->getLangSettings('COMMON_STATUS',$langarray)]); ?>
                                               </div>     
                                            </div>
                                            
                                            <div class="col-md-4 text-right top-margin">
                                            <?php echo $this->Form->button($this->Custom->getLangSettings('COMMON_SEARCH',$langarray), ['class'=>"btn btn-primary" ,'id'=>"search_filter"]); ?>
                            <?php echo $this->Html->link($this->Custom->getLangSettings('COMMON_CLEAR',$langarray), array('controller' => 'departments', 'action' => 'index'), array('class' => 'btn btn-white')); ?>
                                            
                                                <?= $this->Form->end() ?>
                                            
                                            </div>
                                            </div>
                                            
                                          
                    <table class="footable table table-striped table-bordered table-hover" data-page-size="10" data-filter=#filter>
                        <thead>
                            <tr>
                                <!--th scope="col"><?= $this->Custom->getLangSettings('COMMON_SR_NO',$langarray) ?></th-->
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_NAME',$langarray) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_ABBREVIATED',$langarray) ?></th>
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_ORGANIZATION',$langarray) ?></th>
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_WAFER_PROVIDED',$langarray) ?></th>
                                <!--th scope="col" data-hide="phone,tablet"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_APPROVER_EMAIL',$langarray) ?></th>
                                <th scope="col" data-hide="phone,tablet"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_APPROVER_USER',$langarray) ?></th-->
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_SALES_PERSON_EMAIL',$langarray) ?></th>
                                <!--th scope="col" data-hide="phone,tablet"><?= $this->Custom->getLangSettings('DEPARTMENT_FIELD_SALES_PERSON_ID',$langarray) ?></th-->
                                <th scope="col" data-sort-ignore="true"><?= __('Status') ?></th>
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet" class="actions"><?= $this->Custom->getLangSettings('COMMON_ACTIONS',$langarray) ?></th>
                            </tr>
                        </thead>
                        <tbody>
         <?php   $i = (!empty($_GET['page'])) ? (($_GET['page'] - 1) * 10) + 1 : 1;
         $count =  count($departments);
         if(!empty($count >0 )){
         foreach ($departments as $department): ?>
            <tr>
                <!---td><?= $this->Html->link($i, ['controller' => 'departments', 'action' => 'view', $department->id]) ?></td-->
                <td><?= h($department->name) ?></td>
                <td><?= h($department->abbreviated_name) ?></td>
                <td><?= h($department->business_unit->name) ?></td>
                <td><?= h($department->provider_bu) ?></td>
                <!--td><?= h($department->approver_email_id) ?></td>
                <td><?= h($department->approver_user_id) ?></td-->
                <td><?= h($department->sales_person_email) ?></td>
                <!--td><?= h($department->sales_person_id) ?></td-->
                    <td><?= h(($department->status == 1) ? "Inactive" : "Active") ?></td>
                <td class="actions">
                    <?php //$this->Html->link(__('View'), ['action' => 'view', $department->id]) ?>
                    <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit"></i>'), ['action' => 'edit', $department->id],['escape'=>false]) ?>
                     <?= $this->Html->link(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete'],['escape'=>false , 'class' => 'department_delete','id' => $department->id]) ?>
                  </td>
            </tr>
            <?php $i++; 
            endforeach; }else{?><tr><td colspan="11">No record found</td></tr><?php } ?>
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
                $('.footable').footable(
                        {'ordering' : false});
                //$('.footable2').footable();
     $(".department_delete").on("click",function(e){
         e.preventDefault();
        var department_id = $(this).attr("id");
         if (confirm("Are you sure you want to delete ?")) {
                $(this).parents("tr").remove();
                $.ajax({
                     type: "post",
                     url: base_url + "/admin/departments/delete/" + department_id,
                     //data: 'recipeArray=' + recipeArray,
                     success: function (data) {
                     }
                 });
         }
     }) 
     });
</script>