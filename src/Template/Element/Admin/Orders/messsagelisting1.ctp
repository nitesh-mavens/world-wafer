  <?= $this->Html->script('jdenticon1.8.0.js') ?>
 <input type="hidden" id="message_id_chat" name="chat_messgae_id" value="<?= $lastmsgid;?>" >
                                    
                                    <?php 
                                    //echo '<pre>';print_r($Messages);
                                    $count = count($Messages1);
                                    if($count > 0){
                                    foreach ($Messages1 as $message): ?>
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
                                    <?php endforeach; } ?>


                            
