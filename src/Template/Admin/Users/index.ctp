<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User[]|\Cake\Collection\CollectionInterface $users
 */
?>


<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
           <!-- <div class="top-buttons pull-left">
            <ul class="no-padding">
            <li class="btn btn-sm btn-white new-button"><i class="fa fa-user-o"></i><?= $this->Html->link(__($this->Custom->langSettings('USER_CREATE_TITLE',$setlanguage)), ['action' => 'add']) ?></li>
            </ul>
           </div> -->
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->langSettings('USER_LISTING_TITLE',$setlanguage) ?></h5>
                </div>
                  <!-- <div class="col-md-3"> 
                     <input type="text" class="form-control" placeholder="Search..." id="search_field">
                     </div> -->
                <div class="ibox-content">
                            <div class="">
                                <?= $this->Form->create(null, ['class' => 'form-horizontal','id' => 'searchForm','type'=>'get']) ?>
                                 <div class="row margin-bottom zero-padding">
                                 <div class="col-md-3"> 
                     <input type="text" value="<?php if(isset($search_firstname)){echo $search_firstname;}?>" placeholder="<?= $this->Custom->langSettings('USER_FIELD_FIRST',$setlanguage) ?>" id="search_firstname" name="search_firstname" class="form-control"> 
                     </div>
                     
                     <div class="col-md-3"> 
                     <input type="text" value="<?php if(isset($search_lastname)){echo $search_lastname;}?>" placeholder="<?= $this->Custom->langSettings('USER_FIELD_LAST',$setlanguage) ?>" id="search_lastname" name="search_lastname" class="form-control"> 
                     </div>
                     
                     <div class="col-md-3"> 
                     <input type="text" value="<?php if(isset($search_phone)){echo $search_phone;}?>" placeholder="<?= $this->Custom->langSettings('USER_FIELD_PHONE',$setlanguage) ?>" id="search_phone" name="search_phone" class="form-control"> 
                     </div>
                     
                     <div class="col-md-3"> 
                     <input type="text" value="<?php if(isset($search_email)){echo $search_email;}?>" placeholder="<?= $this->Custom->langSettings('USER_FIELD_EMAIL',$setlanguage) ?>" id="search_email" name="search_email" class="form-control"> 
                     </div>
                     
                     <div class="col-md-3"> 
                     <input type="text" value="<?php if(isset($search_view_userid)){echo $search_view_userid;}?>" placeholder="<?= $this->Custom->langSettings('USER_FIELD_SIVIEW',$setlanguage) ?>" id="search_view_userid" name="search_view_userid" class="form-control"> 
                     </div>
                     
                     <div class="col-md-3">
                     <div class="form-arrow">
                                                   <?php if(isset($searchrole)){
                                                      $valrole =  $searchrole;
                                                       
                                                   }else{
                                                       $valrole =  '';
                                                   }
                                                       ?>
            <?php echo $this->Form->control('role', ['required'=>false,'options'=>$roleid,'class' => 'form-control ','value' => $valrole , 'label' => false,'empty'=>$this->Custom->langSettings('USER_FIELD_USER_ROLE',$setlanguage)]); ?>
                                               </div>
                                               </div>
                                               
                  <div class="col-md-3">
                  <div class="form-arrow">
                                                   <?php if(isset($searchstatus))
                                                   {
                                                       $valstatus =  $searchstatus;
                                                       
                                                   }
                                                   else
                                                   {
                                                       $valstatus =  '';
                                                   }
                                                       ?>
            <?php echo $this->Form->control('status', ['required'=>false,'options'=>$getstatus,'class' => 'form-control ','value' => $valstatus , 'label' => false,'empty'=>$this->Custom->langSettings('COMMON_STATUS',$setlanguage)]); ?>
                                               </div>
                                               </div>
                                               
                    <div class="col-md-3 text-right top-margin">
                                               <?php echo $this->Form->button($this->Custom->langSettings('USER_LISTING_SEARCH_BUTTON',$setlanguage), ['class'=>"btn btn-primary" ,'id'=>"search_filter",'title' =>  $this->Custom->getLangHelpTextSettings('USER_LISTING_SEARCH_BUTTON', $setlanguage)]); ?>
                                                <?php echo $this->Html->link($this->Custom->langSettings('USER_LISTING_CLEAR_SEARCH_BUTTON',$setlanguage), array('controller' => 'users', 'action' => 'index'), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangHelpTextSettings('USER_LISTING_CLEAR_SEARCH_BUTTON', $setlanguage))); ?>
                                
                                    <?= $this->Form->end() ?>
                                               </div>
                     
                     </div> 
                                
                                <table class="footable table table-striped table-bordered table-hover m-t-md" data-page-size="10" data-filter=#filter id="myTable">
                        <thead>
<!-- CODE FOR FILTERING START -->
                         
                             <tr class="myHead"> 

                                <!--th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('USER_LISTING_TITLE',$setlanguage) ?></th-->
                                <!-- <td data-attr="text" scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('USER_FIELD_FIRST',$setlanguage) ?></td>
                                <td data-attr="text" scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('USER_FIELD_LAST',$setlanguage) ?></td>
                                <td data-attr="text" scope="col" data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->langSettings('USER_FIELD_PHONE',$setlanguage) ?>
                                </td>
                                <td data-attr="text" scope="col" data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->langSettings('USER_FIELD_EMAIL',$setlanguage) ?></td>
                                <td data-attr="drop" scope="col" data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->langSettings('USER_FIELD_USER_ROLE',$setlanguage) ?></td>
                                <td data-attr="text" scope="col" data-sort-ignore="true"  data-hide="phone,tablet"><?= $this->Custom->langSettings('USER_FIELD_SIVIEW',$setlanguage) ?></td>
                                <td data-attr="drop" scope="col" data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->langSettings('COMMON_STATUS',$setlanguage) ?></td>
                                <td scope="col" data-sort-ignore="true"  data-hide="phone,tablet" class="actions"><?= $this->Custom->langSettings('COMMON_ACTIONS',$setlanguage) ?></td> -->
                            </tr>

                            <!-- END -->
                            
                              <tr>
                                <!--th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('USER_LISTING_TITLE',$setlanguage) ?></th-->
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('USER_FIELD_FIRST',$setlanguage) ?></th>
                                <th scope="col" data-sort-ignore="true"><?= $this->Custom->langSettings('USER_FIELD_LAST',$setlanguage) ?></th>
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->langSettings('USER_FIELD_PHONE',$setlanguage) ?></th>
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->langSettings('USER_FIELD_EMAIL',$setlanguage) ?></th>
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->langSettings('USER_FIELD_USER_ROLE',$setlanguage) ?></th>
                                <th scope="col" data-sort-ignore="true"  data-hide="phone,tablet"><?= $this->Custom->langSettings('USER_FIELD_SIVIEW',$setlanguage) ?></th>
                                <th scope="col" data-sort-ignore="true" data-hide="phone,tablet"><?= $this->Custom->langSettings('COMMON_STATUS',$setlanguage) ?></th>
                                <th scope="col" data-sort-ignore="true"  data-hide="phone,tablet" class="actions"><?= $this->Custom->langSettings('USER_ACTIONS',$setlanguage) ?><?= $this->Custom->langtextSettings('USER_ACTIONS', $setlanguage) ?></th>
                              </tr>
                        </thead>
                         <!--tfoot>
        <tr>
            <th><input type="text" value="<?php if(isset($search_firstname)){echo $search_firstname;}?>" placeholder="<?= $this->Custom->langSettings('USER_FIELD_FIRST',$setlanguage) ?>" id="search_firstname" name="search_firstname" class="form-control"> </th>
            <th><input type="text" value="<?php if(isset($search_lastname)){echo $search_lastname;}?>" placeholder="<?= $this->Custom->langSettings('USER_FIELD_LAST',$setlanguage) ?>" id="search_lastname" name="search_lastname" class="form-control"> </th>
            <th><input type="text" value="<?php if(isset($search_phone)){echo $search_phone;}?>" placeholder="<?= $this->Custom->langSettings('USER_FIELD_PHONE',$setlanguage) ?>" id="search_phone" name="search_phone" class="form-control"> </th>
            <th> <input type="text" value="<?php if(isset($search_email)){echo $search_email;}?>" placeholder="<?= $this->Custom->langSettings('USER_FIELD_EMAIL',$setlanguage) ?>" id="search_email" name="search_email" class="form-control"> </th>
            <th><input type="text" value="<?php if(isset($search_view_userid)){echo $search_view_userid;}?>" placeholder="<?= $this->Custom->langSettings('USER_FIELD_SIVIEW',$setlanguage) ?>" id="search_view_userid" name="search_view_userid" class="form-control"> </th>
            <th> <div class="form-arrow">
                                                   <?php if(isset($searchrole))
                                                   {
                                                       $valrole =  $searchrole;
                                                       
                                                   }
                                                   else
                                                   {
                                                       $valrole =  '';
                                                   }
                                                       ?>
            <?php echo $this->Form->control('role', ['required'=>false,'options'=>$roleid,'class' => 'form-control ','value' => $valrole , 'label' => false,'empty'=>$this->Custom->langSettings('USER_FIELD_USER_ROLE',$setlanguage)]); ?>
                                               </div>
                                             </th>

                                               <th> <div class="form-arrow">
                                                   <?php if(isset($searchstatus)){
                                                       $valstatus =  $searchstatus;
                                                       
                                                   }else{
                                                       $valstatus =  '';
                                                   }
                                                       ?>
            <?php echo $this->Form->control('status', ['required'=>false,'options'=>$getstatus,'class' => 'form-control ','value' => $valstatus , 'label' => false,'empty'=>$this->Custom->langSettings('COMMON_STATUS',$setlanguage)]); ?>
                                               </div></th>
        </tr>
    </tfoot-->

                        <tbody>
                            <?php
                            $i = (!empty($_GET['page'])) ? (($_GET['page'] - 1) * 10) + 1 : 1;
                           $count =  count($users);
                            if(!empty($count >0 )){
                                foreach ($users as $user):
                                    if(!empty($user['roleusers'])){
                                        $allRoles = '';
                                        $count  = count($user['roleusers']);
                                        foreach($user['roleusers'] as $m => $roless){
                                            $allRoles .= $this->Custom->modify($roless->user_role->role);
                                            if($count > $m+1){
                                                $allRoles .= ', ';
                                            }
                                        }
                                        $userRole = $allRoles;
                                    }else{
                                        $userRole = $this->Custom->modify($user->user_role->role);
                                    }
                                ?>
                                <tr>
                                    <!--td><?= $this->Html->link($i, ['controller' => 'Users', 'action' => 'view', $user->id]) ?></td-->
                                    <td><?= h($user->first_name) ?></td>
                                    <td><?= h($user->last_name) ?></td>
                                    <td><?= h($user->phone) ?></td>
                                    <td><?= h($user->email) ?></td>
                                    <td><?= h($userRole) ?></td>
                                    <td><?= h($user->siview_userid) ?></td>
                                    <td><?= h(($user->status == 0) ? "Active" : (($user->status == 1 || $user->status == 4 ) ? "Inactive" : "")) ?></td>
                                    <td class="actions">
                                    
                                        <?= $this->Html->link(__('<i class="fa fa-pencil-square-o" aria-hidden="true" title="Edit"></i>'), ['action' => 'edit', $user->id],['escape'=>false]) ?>
                                        <?php //$this->Form->postLink(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete', $user->id],['escape'=>false,'confirm' => __('Are you sure you want to delete - {0}?', $user->first_name)])?>
                                    <?php if($view_only != 2){ echo $this->Html->link(__('<i class="fa fa-trash-o" aria-hidden="true" title="Delete"></i>'), ['action' => 'delete'],['escape'=>false , 'class' => 'user_delete','id' => $user->id]); } ?>
                                    <?php if($user->status == 4) { echo $this->Html->link(__('<i class="fa fa-user-secret" aria-hidden="true" title="Generate Password"></i>'), ['action' => 'setPassword', $user->id],['escape'=>false , 'class' => 'generate_password','id' => $user->id]); } ?>
                                    <?php if(in_array($user->id, $user_history)){
                                        if($valsCount[$user->id] > 1){
                                            $latestRecordId = $this->Custom->getLatestHistoryRecordId($user->id,'user_id','UserHistory');
                                            echo $this->Html->link(__('<i class="fa fa-history" aria-hidden="true" title="History"></i>'), ['action' => 'history',$user->id,$latestRecordId],['escape'=>false , 'class' => 'user_history']); 
                                        }
                                        
                                    }?>
                                    </td>
                                </tr>
                                <?php
                                $i++;
                                endforeach;
                           }
                           else
                            {?>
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
     $(document).ready(function (){
        $('.footable').footable({'ordering' : false});
        //$('.footable2').footable();
        $(".user_delete").on("click",function(e){
            e.preventDefault();
            var user_id = $(this).attr("id");
            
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
                        url: base_url + "/admin/users/delete/" + user_id,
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
<!-- <script type="text/javascript">
 <script type="text/javascript">
$('#search_field').on('keyup', function() {
  var value = $(this).val();
  var patt = new RegExp(value, "i");

  $('#myTable').find('tr').each(function() {
    if (!($(this).find('td').text().search(patt) >= 0)) {
      $(this).not('.myHead').hide();
    }
    if (($(this).find('td').text().search(patt) >= 0)) {
      $(this).show();
    }
  });

});
</script> -->
<!--script src="//code.jquery.com/jquery.min.js"></script-->


   <!-- <script src=" https://code.jquery.com/jquery-1.12.4.js"></script> -->
   <!--script src="https://cdn.datatables.net/1.10.16/js/jquery.dataTables.min.js"></script-->
 


<!-- 
<script type="text/javascript">

$(document).ready(function() 
{
    // Setup - add a text input to each footer cell
    $('#myTable tfoot th').each( function (i) {
        var title = $('#myTable thead th').eq( $(this).index() ).text();
        $(this).html( '<input type="text" class="form-control" placeholder="'+title+'" data-index="'+i+'" />' );
    } );
  
    // DataTable
    var table = $('#myTable').DataTable( {
        //scrollY:        "300px",
        //scrollX:        true,
        //scrollCollapse: true,
        //paging:         true,
        //fixedColumns:   true
    } );
 
    // Filter event handler
    $( table.table().container() ).on( 'keyup', 'tfoot input', function () {
        table
            .column( $(this).data('index') )
            .search( this.value )
            .draw();
    } );
} );

    </script> -->
<!--script type="text/javascript">
    $(document).ready(function() {
    var table = $('#myTable').DataTable();
 
    $("#myTable .myHead td").each( function ( i ) {
      var field_type = $(this).attr('data-attr');
      if(field_type == 'text')
      {
        var title = $('#myTable .myHead td').eq( $(this).index() ).text();
        $(this).html( '<input type="text" class="form-control" placeholder="'+title+'" data-index="'+i+'" />' );
         $( table.table().container() ).on( 'keyup', 'thead input', function () {
        table
            .column( $(this).data('index') )
            .search( this.value )
            .draw();
    } ); 
      }
      else if(field_type == 'drop')
      {
         var select = $('<select><option value=""></option></select>')
                .appendTo( $(this).empty() )
                .on( 'change', function () {
                    var val = $(this).val();
     
                    table.column( i )
                        .search( val ? '^'+$(this).val()+'$' : val, true, false )
                        .draw();
                } );
     
            table.column( i ).data().unique().sort().each( function ( d, j ) {
                select.append( '<option value="'+d+'">'+d+'</option>' )
            } );
      }
    } );
} );
    </script>
    <style type="text/css">
      
div#myTable_filter {
    display: none;
}

div#myTable_length {
    display: none;
}
tfoot {
    display: none;
}

    </style-->