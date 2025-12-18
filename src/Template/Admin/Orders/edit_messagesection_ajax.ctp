<?php $user_main_role_id = $this->request->session()->read('user_main_role_id');
$stakeholders_array = explode(',',$order->stakeholders);?>
<div class="wrapper-content-inner animated fadeInRight  padding-top">

<div class="row">
    <div class="col-lg-12">
    
  
            <?php if ($user['user_role_id'] != 3 || ($user['user_role_id'] == 3 && $order->created_by == $current_user['id']) || in_array($user['email'],$stakeholders_array)) { ?>
            <div class="ibox chat-view">


                <div class="ibox-content">
                    <div class="row border-bottom-chat">

                        <div class="col-md-3 row-space-right no-padd">

                            <div class="form-group chat-search ibox-title">
                                <div class="inner-addon left-addon">
                                    <i class="fa fa-search"></i>
                                    <input type="text" class="form-control" placeholder="Search"  id = "searchuser"/>
                                </div>
                            </div>

                            <div class="chat-users chat-user-list scroll_content">
                                <div class="users-list searchdata">
                                    <?php
                                    $i = 0;
                                    foreach ($Groups as $group):
                                        ?>
                                        <div class="chat-user chatstatus <?php
                                        if ($i == 0) {
                                            echo "active";
                                        }
                                        ?>">

                                                        <!--<span class="chat-user-img"> <img class="chat-avatar" src="img/a1.jpg" alt="" >  <span class="badge badge-primary user-online"></span> </span>-->
                                            <div class="chat-user-name">
                                                <a href="javascript:void(0);" class = "chatlist" data-name="<?php
                                                echo str_replace("-".$order->request_id,"",$group['name']);
                                                ?>" data-attr="<?= $group['id'] ?>" >
                                               <?php
                                                echo str_replace("-".$order->request_id,"",$group['name']);
                                                ?>
                                                
                                                </a>
                                            </div>
                                        </div>
                                        <?php
                                        $i++;
                                    endforeach;
                                    ?>
                                    <!--<div class="chat-user">
                                         <span class="chat-user-img"> <img class="chat-avatar" src="img/a2.jpg" alt="" >  <span class="badge badge-primary user-offline"></span> </span>
                                        <div class="chat-user-name">
                                            <a href="#">Monica Smith</a>
                                        </div>
                                    </div>-->
                                </div>
                            </div>
                            
                            
                            <div class="col-md-12 text-left button-border">
                                            <div class="project-people chat-user-add">
                                                <div class="update_member_div">
                                                    

                                                </div>
                                                <?php if($view_only != 2){ ?>
                                                <div class="chat-group-button col-lg-5">
                                              <a href=""><button id = "groupadd" type="button" class="btn btn-primary group-chat">
                                                                             <i class="fa fa-users"></i> 
                                                     <?= $this->Custom->langSettings('MESSAGE_TITLE_FOLLOWERS', $setlanguage) ?></button></a>
                                                </div>
                                                
                                            <div class="chat-group-button col-lg-4">
                                             <a data-target-id="" class="group_edit none" id = "groupedit" data-toggle="modal" title="Edit Group" data-target="#edit_group" href="#"><button type="button" class="btn btn-info group-chat"><i class="fa fa-pencil"></i>Edit Group</button></a>
                                             </div>
                                             
                                             <div class="chat-group-button col-lg-3">
                                            <a data-target-id="" class="group_edit none" id = "groupedit" data-toggle="modal" title="Edit Group" data-target="#edit_group" href="#"><button class="btn btn-warning" type="submit">Edit</button></a> 
                                            </div>
                                            <?php } ?>
                                            
                                            </div>
                                        </div>
                        </div>



                        <div class="col-md-9 row-space-left no-padding" id="chatarea">
                            <div id="list">
                            <div class = "currentusername ibox-title"><i class="fa fa-comment-o" aria-hidden="true"></i><?= $topgroupname ?></div>
                            <div class="chat-discussion scroll_content2 chat-room chatuserdiv" id ="scroll">
                                <input type="hidden" id="message_id_chat" name="chat_messgae_id" value="<?= $lastmsgid; ?>" >
                                <?php
                                //echo '<pre>';print_r($Messages);
                                $count = count($Messages);
                                if ($count > 0) {
                                    foreach ($Messages as $message):
                                        ?>
                                        <div class="chat-message left">
                                         <div class="message">
                                             <canvas width="80" height="80" data-jdenticon-value="<?= $message['senderName']?>"></canvas>
                                       
                                            <a class="message-author" href="#"><?= $message['senderName']?></a>
                      <span class="message-date"><?=date("m/d/Y" , strtotime($message['created_on']));?></span>
                                </div>
                                        
                                        <div class="message-content-right">
                                            <span class="message-content">
                        <?=$message['message']?>
                                            </span>
                                         </div>
                                        
                                    </div>
                                        <?php
                                    endforeach;
                                } else {
                                    ?>
                                    <div class="message nomsg">
                                        No Conversation
                                    </div>
                                <?php } ?>
                            </div>
                            </div>
                         <div class="chatmain"> <div class="chatmain-text"> 
                              <?php echo $this->Form->textarea('message', ['class' => 'summernote', 'id' => 'msgtxt', 'placeholder' => $this->Custom->langSettings('MESSAGE_ENTER_MSG_TEXT', $setlanguage), 'style'=>'resize: vertical;']); ?>
                          </div> 
                          
                           <div class="chatmain-btn">
                                        <?php echo $this->Form->control('sender_id', ['required' => false, 'type' => 'hidden', 'value' => $sender_id, 'label' => false, 'id' => 'sender_id']); ?>   
                                        <?php echo $this->Form->control('group_id', ['required' => false, 'type' => 'hidden', 'value' => $group_id, 'label' => false, 'id' => 'group_id']); ?> 
                                        <?php echo $this->Form->control('msgorderid', ['required' => false, 'type' => 'hidden', 'value' => $order['id'], 'label' => false, 'id' => 'msgorderidval']); ?>   
                                        <?php if($view_only != 2){ echo $this->Form->button('<i class="fa fa-paper-plane send-button-chat" aria-hidden="true"></i><span>Send</span>', ['class' => 'btn btn-primary send-btn chat', 'id' => 'send']); }?>
                                    </div>
                         </div>
                                     
                        </div>


                    </div>

                </div>
            </div>

            <?php } ?>
    </div>

</div>


</div>