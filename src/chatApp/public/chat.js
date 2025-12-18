$(function(){
	var socket = io.connect('http://localhost:3000');

	var message = $('#message');
	var username = $('#username');
	var send_message = $('#send');
	var send_username = $('#changeusername');
	var chatroom = $('.prev_mess');
	var typying_area = $('.chat-feedback');

	send_message.click(function(){
		
		socket.emit('new_message',{message:message.val()});	
		//console.log(message.val());
	});

	message.bind("keypress",()=>{
		//console.log('user is typing');
		socket.emit('typing');
	});

	socket.on('typing',(data) => {
		console.log(data);
		typying_area.html("<p><i>" + data.username + " is typing a message..." + "</i></p>");
	})
	
	// message.keyup(function(){
	// 	console.log('user is typing');
	// 	socket.emit('typing',{type:'is typing'});	
	// });

	socket.on('new_message',(data)=>{
		//console.log('sample data');
		//console.log(data);
		chatroom.append('<p class="message">' + data.username + ':' + data.message + '</p>');
	});

	// socket.on('typing',(data)=>{
	// 	typying_area.text('');
	// 	typying_area.text(data.username + ' ' + data.type + '....');
	// });

	send_username.click(function(){
		socket.emit('change_username',{username : username.val()});	
	});
	
})