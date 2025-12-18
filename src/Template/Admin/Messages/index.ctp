<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Message[]|\Cake\Collection\CollectionInterface $messages
 */
$siteurl = $this->Custom->siteurl();
?>
<!--<div class="row wrapper border-bottom white-bg page-heading">
    <div class="col-lg-10">
        <h2><?php /*?><?= $this->Custom->langSettings('MESSAGE_VIEW_TITLE', $setlanguage) ?><?php */?></h2>
    </div>
    <div class="col-lg-2">

    </div>
</div>-->


<div class="wrapper-content-inner animated fadeInRight">

    <div class="row">
        <div class="col-lg-12">

                <div class="ibox chat-view">

                   


                    <div class="ibox-content">
                        <div class="row border-bottom-chat">

                            <div class="col-md-3 row-space-right no-padd">
							
                                <div class="form-group chat-search ibox-title">
                                   <div class="inner-addon left-addon">
                                     <i class="fa fa-search"></i>
                                     <input type="text" class="form-control" placeholder="Search Request Id"  id = "searchuser"/>
                                   </div>
                                 </div>
							
                                <div class="chat-users chat-user-list scroll_content">
                                    <div class="users-list searchdata">
                                        <?php 
                                        //echo count($Orders);
                                        $i=0; foreach ($Orders as $Order):  ?>
                                        <?php //pr($Order);
                                        if(isset($Order['group_id']) && !empty($Order['group_id'])){
                                            if(!empty($Order['g_name'])){
                                                $group_name = $Order['g_name'];
                                            }else{
                                                $group_name = "Group";
                                            }
                                            ?>
                                            <div class="chat-user chatstatus <?php if($i == 0) { echo "active"; } ?>">									
                                                <!--<span class="chat-user-img"> <img class="chat-avatar" src="img/a1.jpg" alt="" >  <span class="badge badge-primary user-online"></span> </span>-->
                                                <div class="chat-user-name">
                                                    <a href="javascript:void(0);" class = "chatlist" data-name="<?= $group_name.' @ '.$Order['request_id']?>" group-attr= "<?= $Order['group_id'] ?>" data-attr="<?= $Order['order_id']?>" ><?= $group_name.' @ '.$Order['request_id']?></a>
                                                </div>
                                            </div>
                                            <?php
                                        }else{
                                            ?>
                                            <div class="chat-user chatstatus <?php if($i == 0) { echo "active"; } ?>">
									
                                           <!--<span class="chat-user-img"> <img class="chat-avatar" src="img/a1.jpg" alt="" >  <span class="badge badge-primary user-online"></span> </span>-->
                                            <div class="chat-user-name">
                                                <a href="javascript:void(0);" class = "chatlist" data-name="<?= $Order['request_id']?>" group-attr="" data-attr="<?= $Order['order_id']?>" ><?= $Order['request_id']?></a>
                                            </div>
                                            </div>
                                        <?php
                                        }
                                        
                                         $i++; endforeach;?>
                                        <!--<div class="chat-user">
                                             <span class="chat-user-img"> <img class="chat-avatar" src="img/a2.jpg" alt="" >  <span class="badge badge-primary user-offline"></span> </span>
                                            <div class="chat-user-name">
                                                <a href="#">Monica Smith</a>
                                            </div>
                                        </div>-->
                                    </div>
                                </div>
                            </div>
							
							
							
                            <div class="col-md-9 row-space-left no-padding">
                                <div id="list"> 
                                <div class = "currentusername ibox-title">
                                    <?php if($toporder_id){
                                        ?>
                                            <a href =<?= $siteurl ?>admin/orders/view/<?= $toporder_id ?> ><i class="fa fa-comment-o" aria-hidden="true"></i><?= $topordername ?></a>                                    
                                        <?php
                                    }else{
                                        ?>
                                            <a href ="#" ><i class="fa fa-comment-o" aria-hidden="true"></i></a>
                                        <?php
                                    }?>
                                    </div>
                                <div class="chat-discussion scroll_content2 chat-room chatuserdiv" id ="scroll">
                                    <input type="hidden" id="message_id_chat" name="chat_messgae_id" value="<?= $lastmsgid;?>" >
                                    <?php 
                                    //echo '<pre>';print_r($Messages);
                                    $count = count($Messages);
                                    if($count > 0){
                                    foreach ($Messages as $message): ?>
                                    <div class="chat-message left">
                                        <!--img class="message-avatar" src="http://securedstaging.com/worldwafer/img/profile.jpg" alt=""-->
                                        <div class="message">
                                            <a class="message-author" href="#"><?= $message['senderName']?></a>
											<span class="message-date"><?=date("m/d/Y" , strtotime($message['created_on']));?></span>
                        				</div>
                                        
                                        <div class="message-content-right">
                                            <span class="message-content">
												<?=$message['message']?>
                                            </span>
                                         </div>
                                        
                                    </div>
                                    <?php endforeach; } else { ?>
                                    <div class="message nomsg">
                                            No Conversation
                                    </div>
                                    <?php } ?>
                                </div>
                                </div>
                                  <div class="chatmain">		
	                                <div class="chatmain-text"> 
                                      <?php echo $this->Form->textarea('message', ['class' => 'summernote form-control message-input','id' => 'msgtxt' ,'placeholder' => 'Type your message']); ?>     
                                        </div>        
                                 <div class="chatmain-btn"> 
                                        <?php echo $this->Form->control('sender_id', ['required'=>false,'type' => 'hidden','value' => $sender_id, 'label' => false ,'id' => 'sender_id']); ?>   
                                        <?php echo $this->Form->control('order_id', ['required'=>false,'type' => 'hidden','value' => $toporder_id, 'label' => false ,'id' => 'order_id']); ?>
                                        <?php echo $this->Form->control('group_id', ['required'=>false,'type' => 'hidden','value' => $group_id, 'label' => false ,'id' => 'group_id']); ?>
                                        <?php if($view_only != 2){  echo $this->Form->button('<i class="fa fa-paper-plane send-button-chat" aria-hidden="true"></i> <span>Send</span>', ['class' => 'btn btn-primary send-btn chat', 'id' => 'send']);} ?>
                                        </div> 			
                                  </div>
                        </div>
                        
                        <!--<div class="row">
                            <div class="col-lg-12">
                                <div class="chat-message-form send-wrap">
                                    <div class="row">
                                     
                                        
                                    </div>
                                    
                                    <!--<div class="add-chat-user"> 
                                        <div class="row">

                                            <div class="col-md-1 col-sm-3"> 
                                            <label class="control-label">Followers</label>
                                            </div>

                                            <div class="col-md-10 col-sm-9"> 
                                                <div class="project-people chat-user-add">
                                                    <a href="">&nbsp; &nbsp; </a>
                                                    <a href=""><img src="img/a3.jpg" class="img-circle" alt="image"></a>
                                                    <a href=""><img src="img/a1.jpg" class="img-circle" alt="image"></a>
                                                    <a href=""><img src="img/a2.jpg" class="img-circle" alt="image"></a>
                                                    <a href=""><img src="img/a4.jpg" class="img-circle" alt="image"></a>
                                                    <a href="">
                                                        <button type="button" class="btn btn-primary btn-circle"><i class="fa fa-plus"></i></button>
                                                    </a>
                                                </div>
                                            </div>

                                        </div>       
                                    </div>
                                    
				</div>
                            </div>
                        
                            </div>-->
                       
                        
					   
					   
                    </div>
                </div>
        </div>

    </div>

    
</div>

<!--div class="popup-box chat-popup popup-box-on" id="mesganimate" >
    <div class="popup-head">
        <div class="popup-head-left pull-left">Testing</div>
        <div class="popup-head-right pull-right">
            <i id="removeClass" class="fa fa-minus pull-right" style="font-size:24px;cursor:pointer"></i>
        </div>
        
    </div>
    <div class="popup-messages">
        <div class="direct-chat-messages">
            
        </div>
    </div>
    <p class="chat-feedback"></p>    
    <div class="clearfix"></div>
        <div class="popup-bottom">
            <input tyupe="text" name="mesg_text" class="mesg_text">
            <input type="button" name="send" value="Send" class="mesg_text_button">
            <input type="hidden" name="order_id" class="order_id" value="">
            <input type="hidden" name="group_id" class="group_id" value="">
        </div>
</div-->
<script>
    $(document).ready(function () {
        $('#scroll').scrollTop($('#scroll')[0].scrollHeight);
        // Add slimscroll to element
        $('.scroll_content').slimscroll({
            height: '660px'
        });
        $('.scroll_content2').slimscroll({
            height: '580px'
        });
        $('.tagsinput').tagsinput({
                tagClass: 'label label-primary'
        });
        //$('#scroll').scrollTop($('#scroll')[0].scrollHeight);
    });
</script>

<script>
        $(document).ready(function(){

            $('.summernote').summernote({
                dialogsInBody: true,
                placeholder: 'Enter message text',
                height: 150,
                callbacks: {
                    onImageUpload: function(files, editor, welEditable) {

                            sendFile(files[0], editor, welEditable);
                        }   
                },
                toolbar: [
                    ["style", ["style"]],
                    ["font", ["bold", "underline", "clear"]],
                    ["fontname", ["fontname"]],
                    ["color", ["color"]],
                    ["para", ["ul", "ol", "paragraph"]],
                    ["table", ["table"]],
                    ["insert", ["link", "picture"]],
                    //["insert", ["link", "picture", "video"]],
                    //["view", ["fullscreen", "codeview", "help"]]
                    ["view", ["codeview", "help"]]
                  ]
                   // maximumImageFileSize: 48947 //47.8KB
              });
              
              function sendFile(file, editor, welEditable) {            
                data = new FormData();
                data.append("file", file);
                $.ajax({
                    data: data,
                    type: "POST",
                    url: base_url + "/admin/messages/decodeImage/",
                    cache: false,
                    contentType: false,
                    processData: false,
                    success: function(url) {
                        var image = $('<img>').attr('src', url);
                        //console.log(image[0]);
                        $('.summernote').summernote("insertNode", image[0]);
                        //editor.insertImage(welEditable, url);
                    }
                });
            }

       });
    </script>

<script type="text/javascript">
    window.base_url = '<?= $this->Url->build('/', true); ?>';

</script>

<script type="text/javascript">
    $(document).ready(function () { 
        $('#scroll').scrollTop($('#scroll')[0].scrollHeight);
    });
    
    $(document).on('click','.chatlist',listing);
    function listing(){
        //alert('search');
        $('.chatstatus').removeClass('active');
        $(this).parents().parents().addClass('active');
        var order_id = $(this).attr("data-attr");
        var group_id = $(this).attr("group-attr");        
        var order_name = $(this).attr("data-name");
        $("#order_id").val(order_id);
        if(group_id != ''){
            $("#group_id").val(group_id);
        }else{
            $("#group_id").val(0);
        }
        
        var mid="";
        var mid =$("#message_id_chat").val();
        //alert(mid);
        if(order_id != ""){
            $.ajax({
            type: "POST",
            data: {id:order_id,mid:mid,repeat:'norepeat'},
            url: base_url + 'admin/messages/messagelisting/'+order_id+'/'+group_id,
            success: function (data) {
                $("#list").html(data);
                $(".currentusername").html('<a href ='+ base_url + 'admin/orders/view/' +order_id+ '><i class="fa fa-comment-o" aria-hidden="true"></i>'+order_name+'</a>');
                $('#scroll').scrollTop($('#scroll')[0].scrollHeight);
              }
          });
        }
    }
    $(document).ready(function () {
        $('div.note-editable').empty();
        var stop = true;
        $(document).on('click','#send',sendmessage);
        function sendmessage(){    
                       
            var message = $('div.note-editable').html();
            //var message = $('div.note-editable').text();
            if(message != ""){
                 $('#send').prop('disabled', true);
            }
            var sender_id = $('#sender_id').val();
            var order_id = $('#order_id').val();
            var group_id = $('#group_id').val();
            var stack_holders = 1; // 1 for sent mail to stackholder else 0
            //alert(order_id);
            if(message != ""){
                $.ajax({
                    type: "POST",
                    data: {message:message,sender_id:sender_id,order_id:order_id,group_id:group_id},
                    url: base_url + 'admin/messages/send/'+ stack_holders,
                    beforeSend: function () {
                        stop = false;                            
                    },
                    success: function (data) {
                        //alert('message send!!');
                        var dataresult = $.parseJSON(data);
                        $("#message_id_chat").val(dataresult.mid);
                        //$('#msgtxt').val('');
                        $('.note-editable').empty();
                        //alert(data);
                        $(".chatuserdiv").append(dataresult.result);
                        $(".nomsg").empty();
                        $('#scroll').scrollTop($('#scroll')[0].scrollHeight);
                    },
                    complete: function() {
                        stop = true;
                        $('#send').prop('disabled', false); 
                    }
                });
            }
        }
        
        var reloadXML = setInterval(function(){
            var order_id =  $('div.chatstatus.active').find("a").attr("data-attr");

            var order_name =  '';

            if($.type(order_id) == 'undefined'){
                order_name='sasa';
            }
            else {
               order_name =  $('div.chatstatus.active').find("a").attr("data-name"); 
               repeatajax(order_id ,order_name);
            }
        }, 5000);
        
        function repeatajax(order_id , order_name){
            //console.log(stop);
            if(stop == false){
                return false;
            }
            var mid ='';
            $("#order_id").val(order_id);
            var mid =$("#message_id_chat").val();

                 //alert(mid);
                 //alert(user_id);
            if(order_id != ""){
                $.ajax({
                type: "POST",
                data: {id:order_id,mid:mid,repeat:'repeat'},
                url: base_url + 'admin/messages/messagelisting/'+order_id,
                success: function (data) {
                    //alert(data);
                    $(".listdata").html(data);
                    $(".currentusername").html('<a href ='+ base_url + 'admin/orders/view/' +order_id+ '><i class="fa fa-comment-o" aria-hidden="true"></i>'+order_name+'</a>');
                    $('#scroll').scrollTop($('#scroll')[0].scrollHeight);
                  }
              });
            }
        }
    
    });
        
   
            
    $(document).on('keyup','#searchuser',searchGroup);
    function searchGroup()
    {
        //alert('uu');
        var value = $(this).val();
        
        //alert(value);
            $.ajax({
            type: "POST",
            data: {searchtext:value},
            url: base_url + 'admin/messages/searchGroup/',
            success: function (data) {
                //alert(data);
                $(".searchdata").html(data);
              }
          });
         
    }
</script>