$(function(){
    var host = location.hostname;
    console.log(host);
        //var socket = io.connect('http://localhost:3000',{ secure: true, reconnect: true, rejectUnauthorized: false ,transports: ['websocket']});
       // var socket = io.connect('https://172.17.40.155:3000',{ secure: true, reconnect: true, rejectUnauthorized: false });


var socket = io.connect('http://'+host+':3000');        

console.log(socket);

	var message = $('#message');
	//var username = $('#username');
	//var send_message = $('#send11');
	//var send_username = $('#changeusername');
	var chatroom = $('.prev_mess');
        var count = $('.mess_counts');
	var typying_area = $('.chat-feedback');
        
        var mesg_text = $('.mesg_text');
        var mesg_text_button  = $('.mesg_text_button');
        var user_id = $('.current_user');
        var username = user_id.attr('data-name');
        
	socket.on('connect',function(data){
            console.log('hey i am connected')
            socket.emit('storeClientInfo',{'user_id':user_id.val(),'username':username});
        });
        
        socket.on('error', function (data) {
            console.log(data || 'error');
        });

        socket.on('connect_failed', function (data) {
            console.log(data || 'connect_failed');
        });
        
        $(document).on('click','.mesg_text_button', function(){
            console.log('send hit');
            var val = $('.view_only_value').val();
            if(val == 2){
                return false;
            }
            //var order_id = $(this).closest('.order_id').val();
            var group = '';
            var order_id = $(this).closest("div.popup-bottom").find("input[name='order_id']").val();
            var group_id = $(this).closest("div.popup-bottom").find("input[name='group_id']").val();
            var mesg_text1 = $(this).closest("div.popup-bottom").find("input[name='mesg_text']").val();
            
            if(group_id != 0 && group_id != undefined){
                group = '_'+group_id;
            }
            var request_id = $('.chat_'+order_id+group).find(".popup-head-left").text();
            
            //console.log(user_id.val());
            //console.log(order_id);
            //console.log(mesg_text.val());
            socket.emit('new_message',{username:username,message:mesg_text1,order_id:order_id,group_id:group_id,request_name:request_id,sender_id:user_id.val()});
            $(this).parent().find('.mesg_text').val('');
        })
//        mesg_text_button.click(function(){
//            alert('hey');
//            console.log('helllllooooooooo');
//            
//            //var order_id = $(this).closest('.order_id').val();
//            var group = '';
//            var order_id = $(this).closest("div.popup-bottom").find("input[name='order_id']").val();
//            var group_id = $(this).closest("div.popup-bottom").find("input[name='group_id']").val();
//            if(group_id != 0 && group_id != undefined){
//                group = '_'+group_id;
//            }
//            var request_id = $('.chat_'+order_id+group).find(".popup-head-left").text();
//            
//            //console.log(user_id.val());
//            //console.log(order_id);
//            //console.log(mesg_text.val());
//            socket.emit('new_message',{message:mesg_text.val(),order_id:order_id,group_id:group_id,request_name:request_id,sender_id:user_id.val()});
//            $(this).parent().find('.mesg_text').val('');
//        })
//        send_message.click(function(){
//		
//		socket.emit('new_message',{message:message.val(),sender_id:3});	
//		//console.log(message.val());
//	});
        socket.on('connectToRoom',function(data) {
            //console.log(data);
        });
        function nodemessagecount(){
            socket.emit('message_count');
            //socket.emit('create', 'room1');
        }
        
        setInterval(nodemessagecount, 3000);
//        
//	mesg_text.bind("keypress",()=>{
//            var order_id = $(this).closest("div.popup-bottom").find("input[name='order_id']").val();
//            console.log(order_id);
//            socket.emit('typing',{name:"samar"});
//	});
        $(document).on('keypress','.mesg_text',function(){
            console.log('keypress');
            var order_id = $(this).closest("div.popup-bottom").find("input[name='order_id']").val();
            var group_id = $(this).closest("div.popup-bottom").find("input[name='group_id']").val();
            //console.log(group_id);
            socket.emit('typing',{order_id:order_id,group_id:group_id,sender_id:user_id.val()});
        })
//        mesg_text.keypress(function() {
//            console.log('hello');
//            var order_id = $(this).closest("div.popup-bottom").find("input[name='order_id']").val();
//            var group_id = $(this).closest("div.popup-bottom").find("input[name='group_id']").val();
//            //console.log(group_id);
//            socket.emit('typing',{order_id:order_id,group_id:group_id,sender_id:user_id.val()});
//
//        });
            
        $(document).on('keyup','.mesg_text',function(){
            console.log('keyprelease');
            var order_id = $(this).closest("div.popup-bottom").find("input[name='order_id']").val();
            var group_id = $(this).closest("div.popup-bottom").find("input[name='group_id']").val();
            
            if (!this.value) {
                socket.emit('typingdone',{order_id:order_id,group_id:group_id,sender_id:user_id.val()});
            }
        });
        
//        mesg_text.keyup(function() {
//            var order_id = $(this).clokeypresssest("div.popup-bottom").find("input[name='order_id']").val();
//            var group_id = $(this).closest("div.popup-bottom").find("input[name='group_id']").val();
//            
//            if (!this.value) {
//                socket.emit('typingdone',{order_id:order_id,group_id:group_id,sender_id:user_id.val()});
//            }
//
//        });
        
  
        socket.on('connectToRoom',function(data) {
            //console.log(data);
        });
        
	socket.on('typing',function(data){
            console.log('typing:',data);
            var group = '';
            if(data.group_id != 0 && data.group_id != undefined){
                group = '_'+data.group_id;
            }
            
            $('.chat_'+data.order_id+group+'').find('.chat-feedback').html("<p><i>" + data.username + " is typing a message..." + "</i></p>");
            //typying_area.html("<p><i>" + data.username + " is typing a message..." + "</i></p>");
	})
        
        socket.on('typingdone',function(data){
            console.log('typingdone:',data);
            var group = '';
            if(data.group_id != 0 && data.group_id != undefined){
                group = '_'+data.group_id;
            }
            $('.chat_'+data.order_id+group+'').find('.chat-feedback').html("");
            //typying_area.html("");
	});
	
	// message.keyup(function(){
	// 	console.log('user is typing');
	// 	socket.emit('typing',{type:'is typing'});	
	// });
        
        socket.on('message_count',function(data){
            //console.log('Checking');
            count.text(data.message);
        })
        
        socket.on('pp',function(data){
            console.log('pp',data);
            var group = '';
            if(data.data.group_id != 0 && data.data.group_id != undefined){
                group = '_'+data.data.group_id;
            }
            //console.log(data);
            //alert('sample');
            //'<div class="user-chat"><span class="client-txt-chat"></span><div id="reply" class="direct-chat-text-replies">'+data.data.message+'<span class="italic-date">'+data.date_time+'</span></div></div>';
            $('.chat_'+data.data.order_id+group+'').find(".usermessages").append('<div class="user-chat"><span class="client-txt-chat">'+data.data.username+'</span><div id="reply" class="direct-chat-text-replies">'+data.data.message+'<span class="italic-date">'+data.time+'</span></div></div>');
            //$(".popup-messages").stop().animate({ scrollTop: $(".popup-messages")[0].scrollHeight}, 1000);
            $('.chat_'+data.data.order_id+group+' .popup-messages').scrollTop($('.chat_'+data.data.order_id+group+' .popup-messages')[0].scrollHeight);
            //$(".popup-messages").animate({ scrollTop: $('.popup-messages').height()+50 }, "slow");
           
        });
        
        socket.on('pp1',function(data){
            console.log('pp1',data);
            var val = $('.view_only_value').val();
            if(val == 2){
                return false;
            }
            //$(document).find('.chat_'+data.data.order_id);
            //console.log(counts);
            var group = '';
            //typying_area.html('');
            $('.chat-feedback').html('');
            if(data.inserted_record.group_id != 0 && data.inserted_record.group_id != undefined){
                group = '_'+data.inserted_record.group_id;
            }
            console.log('.chat_'+data.data.order_id+group);
            if($('.chat_'+data.data.order_id+group).length > 0){
                
                //$('.chat_'+data.data.order_id+group+'').find(".usermessages").append('<div class="direct-chat-text">'+data.data.message+'</div>');
                $('.chat_'+data.data.order_id+group+'').find(".usermessages").append('<div class="client-chat"><script src="https://www.telpartners.com/js/jdenticon1.8.0.js"></script><canvas width="48" height="48" data-jdenticon-value="'+data.data.username+'"></canvas><div class="direct-chat-text"><span class="title-chat">'+data.data.username+'</span> <p>'+data.data.message+'</p><span class="italic-date">'+data.inserted_record.time+'</span></div></div>');
                //$('.popup-messages').animate({scrollTop: $('.popup-messages').prop("scrollHeight")}, 0);
                //$(".popup-messages").stop().animate({ scrollTop: $(".popup-messages")[0].scrollHeight}, 1000);
                $('.chat_'+data.data.order_id+group+' .popup-messages').scrollTop($('.chat_'+data.data.order_id+group+' .popup-messages')[0].scrollHeight);
                socket.emit('updatestatus',{mesg_id:data.inserted_record.id,user_id:user_id.val()});
                var html = '<li><div class="dropdown-messages-box"><div class="media-body"><small class="pull-right " data-order='+data.inserted_record.id+' data-notify='+data.inserted_record.id+' data-user='+data.inserted_record.sender_id+'><a class="view_mesg" href='+data.inserted_record.order_id+'admin/messages/">View Message</a></small><strong>You have new message from- '+data.inserted_record.request_id+'</strong><strong> By '+data.inserted_record.sendername+'</strong>. <br><small class="text-muted">'+data.inserted_record.created_at+'</small><input type="hidden" name="order_id" value ='+data.inserted_record.order_id+'><input type="hidden" name="group_id" value ='+data.inserted_record.group_id+'><input type="hidden" name="request_id" value ='+data.inserted_record.request_id+'></div></div></li><li class="divider"></li>';
                $('.ajax_messages').prepend(html);
            }else{
                var counts = $('.mess_counts').text();
                if(counts == '' || isNaN(counts)){
                    counts = 0;
                }
                $('.mess_counts').text(parseInt(counts) + 1);
                var html = '<li class="background"><div class="dropdown-messages-box"><div class="media-body"><small class="pull-right " data-order='+data.inserted_record.id+' data-notify='+data.inserted_record.id+' data-user='+data.inserted_record.sender_id+'><a class="view_mesg" href='+data.inserted_record.order_id+'admin/messages/">View Message</a></small><strong>You have new message from- '+data.inserted_record.request_id+'</strong><strong> By '+data.inserted_record.sendername+'</strong>. <br><small class="text-muted">'+data.inserted_record.created_at+'</small><input type="hidden" name="order_id" value ='+data.inserted_record.order_id+'><input type="hidden" name="group_id" value ='+data.inserted_record.group_id+'><input type="hidden" name="request_id" value ='+data.inserted_record.request_id+'></div></div></li><li class="divider"></li>';
                $('.ajax_messages').prepend(html);
            }
            
            
        })
        
	socket.on('new_message',function(data){
		//console.log('sample data');
		//console.log(data);
		chatroom.append('<p class="message">' + data.username + ':' + data.message + '</p>');
	});

	// socket.on('typing',(data)=>{
	// 	typying_area.text('');
	// 	typying_area.text(data.username + ' ' + data.type + '....');
	// });

//	send_username.click(function(){
//		socket.emit('change_username',{username : username.val()});	
//	});
	
})
