<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Department $department
 */
use Cake\Core\Configure;
use Cake\Routing\Router;
  //echo "<pre>"; print_r($orders); exit;
?>
<style>
.priority-switch {
  position: relative;
  display: inline-block;
  width: 60px;
  height: 34px;
  float:right;
}

.priority-switch input { 
  opacity: 0;
  width: 0;
  height: 0;
}

.priority-slider {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: #ccc;
  -webkit-transition: .4s;
  transition: .4s;
}

.priority-slider:before {
  position: absolute;
  content: "";
  height: 26px;
  width: 26px;
  left: 4px;
  bottom: 4px;
  background-color: white;
  -webkit-transition: .4s;
  transition: .4s;
}

input:checked + .priority-slider {
  background-color: #2196F3;
}

input:focus + .priority-slider {
  box-shadow: 0 0 1px #2196F3;
}

input:checked + .priority-slider:before {
  -webkit-transform: translateX(26px);
  -ms-transform: translateX(26px);
  transform: translateX(26px);
}

/* Rounded sliders */
.priority-slider.round {
  border-radius: 34px;
}

.priority-slider.round:before {
  border-radius: 50%;
}
 .fixTableHead {
      overflow-y: auto;
      height: 750px;
    }
    .fixTableHead thead th {
      position: sticky;
      top: 0;
    }
    table {
      border-collapse: collapse;        
      width: 100%;
    }
    .order-update {
    float:right;
    /*display:none;*/
    } 
    /* .show-button {
        float:right;
    }  */
</style>
<div class="wrapper-content-inner animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5><?= $this->Custom->langSettings('ORDER_FIELD_PRIORITY_ORDERS',$setlanguage) ?><small></small></h5>
                </div>
                <div class="ibox-content">
                   
                        <div class="table-responsive" >
                            <?php 
                            if(count($orders) > 0) {
                                echo $this->Html->link('Download Excel', array('controller' => 'orders', 'action' => 'download-pending-start-orders'), array('class' => 'btn btn-primary')); 
                            }
                            if(count($hiddenOrders) > 0) {
                               // echo $this->Html->link('Show', array('controller' => 'orders', 'action' => 'priorityOrders','hidden'), array('class' => 'btn btn-primary show-button','title' => 'Show all hidden Requests')); 
                            }
                            ?>
                            <label class="priority-switch">
                                <input type="checkbox" class ="show_hide" value="" >
                                <span title = "Show Hidden Requests" class="priority-slider round"></span>
                            </label>
                            <div class="fixTableHead">
                            <?= $this->Form->create(null, ['class' => 'form-horizontal','id'=>'priorityForm']) ?>
                            <!-- <?= $this->Form->create(null,['url'=>Router::url(['controller'=>'orders','action'=>'priorityOrders'],true), 'class' => 'form-horizontal','id' => 'priorityForm']) ?> -->
                           
                             <table class="table table-striped table-bordered table-hover" >
                                    <thead>
                                    <tr>
                                    <th scope="col"><?= $this->Custom->langSettings('ORDER_FIELD_PRIORITY',$setlanguage) ?></th>
                                    <th scope="col"><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_REQUEST_ID',$setlanguage) ?></th>
                                    <th scope="col"><?= $this->Custom->langSettings('ORDER_WAFER_COUNT',$setlanguage) ?></th>
                                    <th scope="col"><?= $this->Custom->langSettings('ORDER_MANAGE_FIELD_REQUESTER',$setlanguage) ?></th>
                                    <th scope="col"><?= $this->Custom->langSettings('RECIPES_COUNT_IN_ORDER',$setlanguage) ?></th>
                                    <th scope="col"><?= $this->Custom->langSettings('ORDER_FIELD_COMMITTED_DELIVERY_DATE',$setlanguage) ?></th>
                                    <th scope="col"><?= $this->Custom->langSettings('ORDER_FIELD_PROGRAM',$setlanguage) ?></th>
                                    <th>Hide/Show</th>
                                    </tr>
                                    </thead>
                                    <tbody class= "priority_table"> <?php 
                                    if(!empty($orders)) {
                                        $i = 1;
                                    foreach($orders as $order) { 
                                           // echo "<pre>"; print_r($order); exit;
                                    $class = ($order['is_hidden'] == 0) ? 'show_class' : 'hide_class';
                                            ?>
                                    <input type = "hidden" id="show_hide_request_<?= $order['id'];?>" name= "hidden_values[<?= $order['id'];?>]" value = <?php echo $order['is_hidden']; ?> >
                                    <tr class = "<?php echo $class ?>">
                                    <!-- <td><?= h($order['sorting_order']) ?></td> -->
                                    <td><?= h($i) ?></td>
                                    <td><?= $this->Html->link(__($order['request_id']), ['action' => 'edit', $order['id']], ['style' => 'color: #00a9e0;','escape' => false]); ?></td>
                                    <td><?= h($order['wafer_count']) ?></td>
                                    <td><?= h($order['user']['first_name'] . ' ' . $order['user']['last_name']) ?></td>
                                    <td><?= h(empty($order['order_details']) ? 0 : $order['order_details'][0]['count']) ?></td>
                                    <td><?= h(($order['committed_delivery_date']) ? date("m/d/Y", strtotime($order['committed_delivery_date'])) : "") ?></td>
                                    <td><?= h($order['program']) ?></td>
                                    <td><input type ="checkbox" <?php echo ($order['is_hidden'] == 1)?'checked':'' ?> value ="<?= h($order['id'])?>" class = "hide_request" name ="hidden_order[]"></td>
                                    </tr>
                                     <?php $i++;  }
                                    } ?>

                                    </tbody>
                                </table>
                                </div>
                               

                    </div>  
                    <?php if($view_only != 2){ echo $this->Form->button("Hide Requests", ['class' => 'btn btn-primary order-update',"name" => "submit" ,"value" => "submit" ,'title' =>  $this->Custom->getLangHelpTextSettings('EDIT_LANGUAGE_TEXT_UPDATE_BUTTON', $setlanguage)]);} ?>
                    <?= $this->Form->end() ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->Html->script('jquery.js') ?>
<?= $this->Html->script('jquery.validate.js') ?>
<script>

        // $(document).ready(function () {   
        //     var numberOfChecked = $('input:checkbox:checked').length;
        //     if(numberOfChecked !== undefined && numberOfChecked > 0)  
        //     {
        //         $('.order-update').show();
        //     }
        // });
        // $(document).on('change','input:checkbox',function(){
        //     var numberOfChecked = $('input:checkbox:checked').length;
        //     if(numberOfChecked !== undefined && numberOfChecked > 0)  
        //     {
        //         $('.order-update').show();
        //     }
        // });
         $(document).ready(function () {  
            var i=1;
                $("tbody.priority_table > tr.show_class").each(function () {
                    $(this).find("td:eq(0)").text(i);
                i++;
            });
            $('.hide_class').hide();
          });       
        
        $(document).on('change','.show_hide',function(){
            if($('.show_hide').is(':checked')) {
               $('.hide_class').show();
               var i=1;
                    $("tbody.priority_table > tr").each(function () {
                        $(this).find("td:eq(0)").text(i);
                    i++;
                });
            }
            else {
                $('.hide_class').hide();
                var i=1;
                    $("tbody.priority_table > tr.show_class").each(function () {
                        $(this).find("td:eq(0)").text(i);
                    i++;
                });
            }
            // var i=1;
            // $("tbody.priority_table > tr").each(function () {
            //     $(this).find("td:eq(0)").text(i);
            // i++;
       // });
           // var dd = $(this).val();
            // var numberOfChecked = $('.show_hide:checked').length;
            // alert(numberOfChecked);

            // if(numberOfChecked !== undefined && numberOfChecked > 0)  
            // {
            //     $('.order-update').show();
            // }
        });
        
        $(document).on('click','.order-update',function(e){
            e.preventDefault();
            var form = $('#priorityForm');
            var getvar =  form.serialize();
            var msg = "Are you sure you want to hide/show request?";
            swal({
                text: msg,
                icon: "info",
                buttons: ["No", "Yes"],
            })
            .then(function(willChange){
                if (willChange) {
                    $.ajax({
                    type: "post",
                    url: base_url + "admin/orders/set-hide-multiple-values",
                    data: getvar,
                    dataType: 'json',
                    success: function (data) {
                        //console.log(data);
                        //console.log(data.status);
                        if(data.status == 'success'){
                            var msg = "Priority Updated Successfully!";
                            var icon = "success";
                        }else{
                            var msg = "Priority did't Update, Please try again";
                            var icon = "warning";
                        }
                        swal({
                            text: msg,
                            icon: icon,
                            dangerMode: false,
                        }).then(function(value){
                           location.reload(); 
                        });
                             
                        }
                    });
                } 
            });
        });
        
        $(document).on('change','.hide_request',function(){
            var orderid = $(this).val();
            var obj = $(this);
            var check = $(this).is(':checked');
            if(check) {
                var hide = 1;
                var msg = "Are you sure you want to hide request?";
            }
            else {
                var hide = 0;  
                var msg = "Are you sure you want to unhide request?";
            }
            $("#show_hide_request_"+orderid).val(hide);
            return false;
            var form = $('#priorityForm');
            var getvar =  form.serialize();
           
            //console.log(getvar);
            //return false;
            
            swal({
                text: msg,
                icon: "info",
                buttons: ["No", "Yes"],
            })
            .then(function(willChange){
                if (willChange) {
                    $.ajax({
                    type: "post",
                    url: base_url + "admin/orders/set-hide-value",
                    data: getvar,
                    success: function (data) {
                            //location.reload();
                        }
                    });
                } 
                else {
                  if(check) {
                   obj.prop('checked', false); // Unchecks it
                  }
                  else {
                    obj.prop('checked', true); // Unchecks it
                  }
                }
            });
                
           
            // var dd = $(this).val();
            // var numberOfChecked = $('.show_hide:checked').length;
            // alert(numberOfChecked);

            // if(numberOfChecked !== undefined && numberOfChecked > 0)  
            // {
            //     $('.order-update').show();
            // }
        });
    
</script>
