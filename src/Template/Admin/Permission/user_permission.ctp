<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Department[]|\Cake\Collection\CollectionInterface $departments
 */

use Cake\Core\Configure;
?>
<style>

.wrapper{
  width:100%;
}
@media(max-width:992px){
 .wrapper{
  width:100%;
} 
}
.panel-default > .panel-heading {
    position:relative;
}
.panel-heading {
  padding: 0;
	border:0;
}
.panel-title>a, .panel-title>a:active{
	display:block;
	padding:15px;
  color:#555;
  font-size:16px;
  font-weight:bold;
	text-transform:uppercase;
	letter-spacing:1px;
  word-spacing:3px;
	text-decoration:none;
}
.panel-heading .nested a:before {
   font-family: 'FontAwesome';
   content: "\f077";
  
   transition: all 0.5s;
   position:absolute;
   right:15px;
}
.permisssion_chk {
    float: right;
    top: -40px;
    margin-right: 10px;
}
.panel-heading .nested a.collapsed:before {
	-webkit-transform: rotate(180deg);
	-moz-transform: rotate(180deg);
	transform: rotate(180deg);
} 
</style>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->langSettings('MANAGE_USER_PERMISSION_AS_SUPER_ADMIN',$setlanguage) ?></h5>
                </div>
                <div class="ibox-content">
					
                    <?= $this->Form->create(null,['class'=>'form-horizontal', 'id' => 'permissionform']) ?>  
                        <div class="row margin-bottom zero-padding">
                        
                        <div class="col-md-4">
                            <div class="form-arrow">
                            
                                    <?php echo $this->Form->control('user_id', ['required'=>false,'options'=>$users,'class' => 'form-control chosen-select' ,'id' => 'search-user','value' => "", 'label' => false,'empty'=>$this->Custom->langSettings('GROUP_TITLE_SELECT_USER',$setlanguage)]); ?> 
                                     </div>    
                                    </div>
                                    <div class="col-md-8 clearall text-right" style="display:none;" > 
                                     <button type="button" class="btn btn-white btn-md selectall">Clear All</button>     
                                      </div>  </div>         
                    <div class="table-responsive"> 
                    </br>
                    <div class = "user_permission"> 
                    </div>         
                   <!-- <table class="footable table table-striped table-bordered table-hover m-t-md" data-page-size="10" data-filter=#filter>
                        <thead>
                            <tr>
                               
                                <th></th>
                                <th></th>
                               
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach(PERMISSION_ARRAY as $key=>$value):?>
                                <tr>
                                    <td>
                                        <?=$value?>
                                    </td>
                                    <td><input type="checkbox" value = "1"  name="<?=$key?>" <?=(in_array($key, Configure::read($key))) ? 'checked' : ''?> /></td>
                                </tr>
                            <?php endforeach;?>
                        </tbody> 
                      
                    </table> -->
                    </div>
                    <div class="text-right m-t-sm">
                        <?php echo $this->Html->link($this->Custom->langSettings('MANAGE_PERMISSION_CANCEL_BUTTON',$setlanguage), array('action' => 'index'), array('class' => 'btn btn-white','title' =>  $this->Custom->getLangHelpTextSettings('MANAGE_PERMISSION_CANCEL_BUTTON', $setlanguage)));?>
                        <?php if($view_only != 2){ echo $this->Form->button($this->Custom->langSettings('UPDATE_MANAGE_PERMISSION_BUTTON',$setlanguage), ['class' => 'btn btn-primary','id' => 'updatepermission','title' =>  $this->Custom->getLangHelpTextSettings('UPDATE_MANAGE_PERMISSION_BUTTON', $setlanguage)]);} ?>
                    </div>
                    <?= $this->Form->end() ?>
                   

                </div>
            </div>
        </div>
    </div>
</div>


<script type="text/javascript">
   
 
    $(document).ready(function () {
    $("#search-user").on("change", function () {
            
                var userid = $(this).val();
                if(userid == "")
                {
                    $(".user_permission").hide();
                    $(".clearall").hide();

                }
                else{
                $.ajax({
                    method: "POST",
                    url: base_url + "/admin/permission/getPermission/" + userid,
                   
                  
                    success: function (data) {
                       if(data != "")
                        {
                        //  $(".department_drop").show();
                        $(".user_permission").show();
                        $(".clearall").show();
                        $(".user_permission").html(data);    
                        var checked = $('.access').is(':checked');
                        if (!checked) {
                        $('input[type=checkbox][class="selectall"]').prop('checked', false); 
                        }
                        else
                        {
                            if ($('.access:checked').length == $('.access').length) {
                                $('input[type=checkbox][class="selectall"]').prop('checked', true); 
                            }
                        }                       
                        }
                    }
                });
                
    }
        });

        $("#updatepermission").on("click", function (e) {
            e.preventDefault();
            var form_data = $('#permissionform').serialize();
        
                $.ajax({
                    type: "post",
                    url: base_url + "/admin/permission/savePermission/",
                    dataType: 'json',
                    data: form_data,
                    success: function (data) {
                    if(data.status == 'success'){
                     swal({
                            text: data.msg,
                            icon: "success",
                        });
                      
                    }
                    else 
                    {
                    swal({
                            text: data.msg,
                            icon: "warning",
                        }); 
                    }
                }
            });
            
    });


        });
        $(document).on('click','.selectall',function(e){
            var checked = $(this).is(':checked');
            if (!checked) {
        $('input[type=checkbox][class="access"]').prop('checked', false); 
        }
        else {
            $('input[type=checkbox][class="access"]').prop('checked', true); 
        }
          /*  if ($(this).is(':checked')) {
                $('.access').attr('checked', true);
            } else {
                $('.access').attr('checked', false);
            } */
        }); 
        $(document).on('click','.access',function(e){
            var checked = $(this).is(':checked');
            if (!checked) {
            $('input[type=checkbox][class="selectall"]').prop('checked', false); 
            }
            else
            {
                if ($('.access:checked').length == $('.access').length) {
                    $('input[type=checkbox][class="selectall"]').prop('checked', true); 
                }
            }
    });
</script>


