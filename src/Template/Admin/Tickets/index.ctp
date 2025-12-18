
<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Order[]|\Cake\Collection\CollectionInterface $orders
 */
?>
<style>
    .dataTables_filter label { float: right; }
    .none{display: none;}
    #userNote{border: 1px solid #EAEAEA;padding: 10px;width: 100%;}
    .label.label-processing{display: inline-block;padding: 5px 5px;}
    .label{float: left;padding: 5px;}
</style>
<?php $user = $this->request->session()->read('Auth.User'); 
$exact_url = parse_url($_SERVER['REQUEST_URI']);
$params = (isset($exact_url['query'])) ? "?".$exact_url['query'] : "";
//if($user['user_role_id'] != 3) { 
?>

<div class="wrapper-content-inner animated fadeInRight search-main">
    <div class="advance-serach">
        <button type="button" class="btn btn-info btn-sm text-right adv-button" data-toggle="collapse" data-target="#demo">Generate Ticket</button>

        <div class="collapse" id="demo">
            <div class="row search-margin">
                
                <?= $this->Form->create($ticket, ['class' => 'form-horizontal','id' => 'ticketForm','type'=>'post']) ?>
               
                <div class="col-md-4 search-box-height">
                    <div class="form-group search-mar">                        
                        <?php echo $this->Form->control('order_id', ['required' => 'false', 'options' => $allOrders, 'class' => 'form-control ', 'label' => false, 'empty' => $this->Custom->getLangSettings('ORDER_MANAGE_FIELD_REQUEST_ID', $langarray)]); ?>
                    </div>
                </div>
                <div class="col-md-4 search-box-height">
                    <div class="form-group search-mar">                         
                        <?php echo $this->Form->control('priority', ['required' => 'false', 'options' => $priority, 'class' => 'form-control ', 'label' => false]); ?>
                     </div>
                </div>
                <div class="col-md-4 search-box-height">
                    <div class="form-group search-mar">                         
                        <?php echo $this->Form->control('msg', ['required' => 'false', 'type' => 'text', 'placeholder' => 'Your Message','class' => 'form-control ', 'label' => false]); ?>
                     </div>
                </div>
                <div class="col-md-2 text-right top-margin">
                    <?php echo $this->Form->button($this->Custom->getLangSettings('COMMON_SUBMIT',$langarray), ['class'=>"btn btn-primary",'id'=>"search_filter"]); ?>       
                    
                    <?= $this->Form->end() ?>
                </div>
            </div>
         </div>
     </div>
 </div>
<?php //} ?>
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title pend-order">
                    <h5>All Tickets</h5>
                    <div class="ibox-tools">
                        <div class="btn-group ">
                        </div>
                    </div>
                </div>
                <div class="ibox-content">
                    <div class="table-responsive">                  
                            <div id="live-chat">
		<div>
			<input type="text" name="username" id="username">
			<input type="button" id="changeusername" value="changeUser">
		</div>
		<div class="chat">
			<div class="prev_mess">

			</div>

			<p class="chat-feedback"></p>

			<form action="#" method="post">

				<fieldset>
					
					<input type="text" id="message" placeholder="Type your message…" autofocus>
					<input type="hidden">

				</fieldset>
				<input type="button" id="send" name="Send" value="Send">

			</form>

		</div> <!-- end chat -->

	</div> 
                    </div>
                </div>
            </div>
        </div>
    </div>	

<div class="direct-chat-msg doted-border">
               
    <div class="usermessages" style="margin-top: -28px">
        <div class="direct-chat-text">
        </div>
        <div id ="reply-<?php echo $repliesvalue['id']; ?>" class="direct-chat-text-replies">
            
        </div>
    </div>
    <div class="direct-chat-info clearfix">
        <span class="direct-chat-timestamp pull-right"><?php echo date('h:i A', strtotime($date[1])); ?></span>
    </div>
    <div class="direct-chat-info clearfix">
    </div>
        <!-- /.direct-chat-text -->
</div>
    



<?= $this->Html->script('jquery.js') ?>
<?= $this->Html->script('jquery-3.1.1.min.js') ?>
<?= $this->Html->script('jquery.validate.js') ?>
<?= $this->Html->script('plugins/dataTables/datatables.min.js') ?>
<script type="text/javascript">
    window.base_url = '<?= $this->Url->build('/', true); ?>';
</script>


<script>

     $().ready(function () {

        // validate signup form on keyup and submit
//        $("#ticketForm").validate({
//            rules: {
//                order_id : "required",
//            },
//            messages: {
//                order_id: "Please select Request ID",                
//            }
//        });
    });
    
    $(document).ready(function(){
       var display = "<?php echo $display; ?>";
       if(display == '1'){
           $('.advance-serach .collapse').addClass('in');
       }
    });
    $(document).on('click','.add-group',function(e){
        var id = $(this).attr('id');
        //alert(id);
        $('#orderId').val(id);
        $("#addRecipeModal").modal('show');
        return false;
       
    })
    $(document).ready(function () {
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

        //change status
        $('.order_status').on('change', function () {
            //$("#changeorderstatus").modal('show');return false;

            var order_id = $(this).parents().next().val();
            //alert(order_id);
            var status = $(this).val();
            //$("#changeorderstatus").modal('show');
            //$('#orderstatusval').val(status);
            //$('#orderidval').val(order_id);
            
            swal({
                text: "Are you sure to change the status?",
                icon: "info",
                buttons: true,
            })
            .then(function(willChange){
                if (willChange) {
                    $.ajax({
                        method: "POST",
                        url: base_url + "/admin/orders/changeorderstatus/" + order_id,
                        data: {status: status},
                        success: function (data) {
                            //alert('Order status changed successfully!!');
                            swal({
                                text: "Order status changed successfully!",
                                icon: "success",
                                dangerMode: false,
                            }).then(function(value){
                                location.reload();
                            });

                        }
                    });
                } 
            });
        });

        $('#pending').DataTable(
                {"bSort": false, "bPaginate": false, "language": {search: "", searchPlaceholder: "Search..."}, }
        );
        $('#processing').DataTable(
                {"bSort": false, "bPaginate": false, "language": {search: "", searchPlaceholder: "Search..."}, }
        );


    });






</script>
<?= $this->element('Modal/add_recipe_group') ?>
<?= $this->element('Modal/view_recipe_group') ?>