<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User[]|\Cake\Collection\CollectionInterface $users
 */
?>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <div class="top-buttons pull-left">
            <ul class="no-padding">
            <li class="btn btn-sm btn-white new-button"><i class="fa fa-user-o"></i><?= $this->Html->link(__($this->Custom->getLangSettings('USER_CREATE_TITLE',$langarray)), ['action' => 'add']) ?></li>
            </ul>
           </div>
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->getLangSettings('USER_LISTING_TITLE',$langarray) ?></h5>
                </div>
                <div class="ibox-content">
                            <div class="row">
                                <?= $this->Form->create(null, ['class' => 'form-horizontal','id' => 'searchForm','type'=>'get']) ?>
                                <div class="col-md-12 margin-bottom zero-padding">
                                
                     <div class="col-md-2"> 
                     <input type="text" value="<?php if(isset($search_firstname)){echo $search_firstname;}?>" placeholder="<?= $this->Custom->getLangSettings('USER_FIELD_FIRST',$langarray) ?>" id="search_firstname" name="search_firstname" class="input-sm form-control"> 
                     </div>
                     
                     <div class="col-md-2"> 
                     <input type="text" value="<?php if(isset($search_lastname)){echo $search_lastname;}?>" placeholder="<?= $this->Custom->getLangSettings('USER_FIELD_LAST',$langarray) ?>" id="search_lastname" name="search_lastname" class="input-sm form-control"> 
                     </div>
                     
                     <div class="col-md-2"> 
                     <input type="text" value="<?php if(isset($search_phone)){echo $search_phone;}?>" placeholder="<?= $this->Custom->getLangSettings('USER_FIELD_PHONE',$langarray) ?>" id="search_phone" name="search_phone" class="input-sm form-control"> 
                     </div>
                     
                     <div class="col-md-2"> 
                     <input type="text" value="<?php if(isset($search_email)){echo $search_email;}?>" placeholder="<?= $this->Custom->getLangSettings('USER_FIELD_EMAIL',$langarray) ?>" id="search_email" name="search_email" class="input-sm form-control"> 
                     </div>
                     
                     <div class="col-md-4"> 
                     <input type="text" value="<?php if(isset($search_view_userid)){echo $search_view_userid;}?>" placeholder="<?= $this->Custom->getLangSettings('USER_FIELD_SIVIEW',$langarray) ?>" id="search_view_userid" name="search_view_userid" class="input-sm form-control"> 
                     </div>
                     
                     <div class="col-md-4">
                     <div class="form-arrow">
                                                   <?php if(isset($searchrole)){
                                                       $valrole =  $searchrole;
                                                       
                                                   }else{
                                                       $valrole =  '';
                                                   }
                                                       ?>
            <?php echo $this->Form->control('role', ['required'=>false,'options'=>$roleid,'class' => 'form-control ','value' => $valrole , 'label' => false,'empty'=>$this->Custom->getLangSettings('USER_FIELD_USER_ROLE',$langarray)]); ?>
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
            <?php echo $this->Form->control('status', ['required'=>false,'options'=>$getstatus,'class' => 'form-control ','value' => $valstatus , 'label' => false,'empty'=>$this->Custom->getLangSettings('COMMON_STATUS',$langarray)]); ?>
                                               </div>
                                               </div>
                                               
                    <div class="col-md-4 text-right top-margin">
                                               <?php echo $this->Form->button($this->Custom->getLangSettings('COMMON_SEARCH',$langarray), ['class'=>"btn btn-primary" ,'id'=>"search_filter"]); ?>
                <?php echo $this->Html->link($this->Custom->getLangSettings('COMMON_CLEAR',$langarray), array('controller' => 'users', 'action' => 'index'), array('class' => 'btn btn-white')); ?>
                                
                                    <?= $this->Form->end() ?>
                                               </div>
                     
                     
                                
                                <table class="footable table table-striped table-bordered table-hover" data-page-size="10" data-filter=#filter>
                        <thead>
                            <tr>
                                <!--th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('USER_LISTING_TITLE',$langarray) ?></th-->
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('USER_FIELD_FIRST',$langarray) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->getLangSettings('USER_FIELD_LAST',$langarray) ?></th>
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->getLangSettings('USER_FIELD_PHONE',$langarray) ?></th>
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->getLangSettings('USER_FIELD_EMAIL',$langarray) ?></th>
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->getLangSettings('USER_FIELD_USER_ROLE',$langarray) ?></th>
                                <th scope="col" data-sort-ignore="true"  data-hide="phone,tablet"><?= $this->Custom->getLangSettings('USER_FIELD_SIVIEW',$langarray) ?></th>
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->getLangSettings('COMMON_STATUS',$langarray) ?></th>
                                <th scope="col" data-sort-ignore="true"  data-hide="phone,tablet" class="actions"><?= $this->Custom->getLangSettings('COMMON_ACTIONS',$langarray) ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = (!empty($_GET['page'])) ? (($_GET['page'] - 1) * 10) + 1 : 1;
                           $count =  count($users);
                            if(!empty($count >0 )){
                              foreach ($users as $user):
                                ?>
                                <tr>
                                    <!--td><?= $this->Html->link($i, ['controller' => 'Users', 'action' => 'view', $user->id]) ?></td-->
                                    <td><?= h($user->first_name) ?></td>
                                    <td><?= h($user->last_name) ?></td>
                                    <td><?= h($user->phone) ?></td>
                                    <td><?= h($user->email) ?></td>
                                    <td><?= h($this->Custom->modify($user->user_role->role)) ?></td>
                                    <td><?= h($user->siview_userid) ?></td>
                                    <td><?= h(($user->status == 1) ? "Inactive" : "Active") ?></td>
                                    <td class="actions">
                                    
                                        <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit"></i>'), ['action' => 'edit', $user->id],['escape'=>false]) ?>
                                        <?php //$this->Form->postLink(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete', $user->id],['escape'=>false,'confirm' => __('Are you sure you want to delete - {0}?', $user->first_name)])?>
                                    <?= $this->Html->link(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete'],['escape'=>false , 'class' => 'user_delete','id' => $user->id]) ?>
                       
                                    </td>
                                </tr>
                                <?php
                                $i++;
                                endforeach;
                           }else{?>
                                <tr><td colspan="9">No record found</td></tr>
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
</div>

<?= $this->Html->script('jquery-3.1.1.min.js') ?>
<script type="text/javascript">
    window.base_url = '<?= $this->Url->build('/', true); ?>';

</script>
<script>
     $(document).ready(function () {
                $('.footable').footable(
                        {'ordering' : false});
                //$('.footable2').footable();
     $(".user_delete").on("click",function(e){
         e.preventDefault();
        var user_id = $(this).attr("id");
         if (confirm("Are you sure you want to delete ?")) {
                $(this).parents("tr").remove();
                $.ajax({
                     type: "post",
                     url: base_url + "/admin/users/delete/" + user_id,
                     //data: 'recipeArray=' + recipeArray,
                     success: function (data) {
                     }
                 });
         }
     }) 
     });
</script>
<script type="text/javascript">
//    $(document).on('click','#search_filter',searching);
//    function searching(){
//            //alert('search');
//               if($('#search_user').val() != ""){
//                  var searchtxt = $('#search_user').val();
//                  $.ajax({
//                  type: "POST",
//                  data: {searchtxt:searchtxt},
//                  url: base_url + '/admin/users/searchlisting/',
//                  success: function (data) {
//                      alert(data);
//                    // $("#listing").html(data);
//                     }
//                });
//               }
//            } 
</script>
