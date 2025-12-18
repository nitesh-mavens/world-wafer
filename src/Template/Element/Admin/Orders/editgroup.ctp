<?= $this->Html->css('plugins/chosen/bootstrap-chosen.css') ?>
<div class="modal-dialog modal-lg modal-width">


        <div class="modal-content">
                        <?= $this->Form->create(null, ['url' => ['controller' => 'orders', 'action' => 'groupedit'], 'class' => 'form-horizontal', 'id' => 'editgroupform', 'type' => 'post']) ?>
            <div class="modal-header no-padd">
                <button type="button" class="close" data-dismiss="modal">×</button>
                <h4 class="modal-title new"><?= $this->Custom->getLangSettings('GROUP_TITLE', $langarray) ?></h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="col-lg-2 control-label"><?= $this->Custom->getLangSettings('GROUP_NAME_TITLE', $langarray) ?></label>
                    <div class="col-lg-10">
<?php echo $this->Form->control('groupname', ['id' => 'editgroup_name','value' => $grpexistname,'class' => 'form-control', 'label' => false]); ?>
<label style="display:none;" class="ermsggp_cls"></label>
  <?php echo $this->Form->control('group_id', ['required' => false, 'type' => 'hidden', 'class' => 'form-control orderid', 'value' => $groupDetails['id'], 'label' => false, 'id' => 'group_id']); ?>
                        
  <?php echo $this->Form->control('order_id', ['required' => false, 'type' => 'hidden', 'class' => 'form-control orderid', 'value' => $groupDetails['order_id'], 'label' => false, 'id' => 'order_id']); ?>                        
                    </div>
                </div> 

                <div class="form-group">
                    <label class="col-lg-2 control-label"><?= $this->Custom->getLangSettings('GROUP_TITLE_SELECT_USERS', $langarray) ?></label>


                    <div class="col-lg-10 chosen-select-main ">
                        <?php
                        if (isset($Users) && !empty($Users)) {
                            foreach ($Users as $usrkey => $usrval) {
                                $usr_member[$usrval['id']] = $usrval['first_name'] . ' ' . $usrval['last_name'];
                            }
                        }

                        echo $this->Form->select('User', @$usr_member, ['hiddenField' => false,'multiple' => true, 'data-placeholder' => 'Choose a member...', 'class' => 'chosen-select', 'style' => 'width:350px;', 'tabindex' => '4', 'tabindex' => '3', 'id' => 'memberid', 'value' => @$grpexistmember, 'data-select2order' => true]);
                        ?>
                        <label style="display:none;" class="ermsg_cls"></label>
                    </div>
                </div> 
            </div>

           
<div class="modal-footer-button">
<?php echo $this->Form->button($this->Custom->getLangSettings('COMMON_EDIT', $langarray), ['class' => 'btn btn-primary send-btn editchk', 'id' => 'submit']); ?>
</div>
           
<?= $this->Form->end() ?>
        </div>

    </div>

<?= $this->Html->script('plugins/chosen/chosen.jquery.js') ?>
<script>
            $('.chosen-select').chosen({width: "100%"});
            $(document).ready(function () {
                //$('.footable').footable();
                //$('.footable2').footable();

            });
            $('#editgroupform').bind('submit', function (e) {
                
                var group_name = $('#editgroup_name').val();
                if(group_name == ''){
                    $(".ermsggp_cls").css("display", "inline-block");
                    $('.ermsggp_cls').addClass('text-danger');
                    $(".ermsggp_cls").css("color", "#cc5965");
                    $(".ermsggp_cls").css("float", "left");
                    $(".ermsggp_cls").css("font-size", "11px");
                    $(".ermsggp_cls").css("margin", "0 0 0 0");
                    $('.ermsggp_cls').html('Please add group name');
                    return false;
                }else{
                    $(".ermsggp_cls").css("display", "none");
                    $('.ermsggp_cls').html('');
                }
                //alert(group_name);return false;
        
                var numItems = $('#memberid_chosen .chosen-choices .search-choice').length;
                    
                if(numItems == '1'){//alert('uu');return false;
                    $(".ermsg_cls").css("display", "inline-block");
                    $('.ermsg_cls').addClass('text-danger');
                    $(".ermsg_cls").css("color", "#cc5965");
                    $(".ermsg_cls").css("float", "left");
                    $(".ermsg_cls").css("font-size", "11px");
                    $(".ermsg_cls").css("margin", "0 0 0 0");
                    $('.ermsg_cls').html('Please Select Members.');

                    return false;
                    }else{
                        $(".ermsg_cls").css("display", "none");
                        $('.ermsg_cls').html('');
                    }
                var button = $('.editchk');

                // Disable the submit button while evaluating if the form should be submitted
                button.prop('disabled', true);

                var valid = true;    

                // Do stuff (validations, etc) here and set
                // "valid" to false if the validation fails

                if (!valid) { 
                    // Prevent form from submitting if validation failed
                    e.preventDefault();

                    // Reactivate the button if the form was not submitted
                    button.prop('disabled', false);
                }
            });
            
        </script>