  <?= $this->Html->script('jdenticon1.8.0.js') ?>
<div class = "currentusername ibox-title"><i class="fa fa-comment-o" aria-hidden="true"></i></div>
                                <div class="chat-discussion scroll_content2 chat-room chatuserdiv"  id ="scroll" style="height:500px;">
                                    <input type="hidden" id="message_id_chat" name="chat_messgae_id" value="<?= $lastmsgid;?>" >
                                    
                                    <?php 
                                    //echo '<pre>';print_r($Messages);
                                    $count = count($Messages);
                                    if($count > 0){
                                    foreach ($Messages as $message): ?>
                                    <div class="chat-message left">
                                        <div class="message">
 <canvas width="80" height="80" data-jdenticon-value="<?= $message['senderName']?>"></canvas>
                                       
                                            <a class="message-author" href="#"><?= $message['senderName']?></a>
											<span class="message-date"><?=date("m/d/Y" , strtotime($message['created_on']));?></span>  </div>
                                   
<div class="message-content-right">
                                            <span class="message-content">
												<?=$message['message']?>
                                            </span>
                                         </div>
                                      
                                    </div>
                                    <?php endforeach; } else {?>
                                    <div class="message nomsg">
                                            No Conversation
                                    </div>
                                    <?php } ?>
                                </div>


                            
