const express = require('express');
const app = express();
var http = require('http');
var mysql = require('mysql');
var moment = require('moment-timezone');
moment.tz.add("Asia/Calcutta|HMT BURT IST IST|-5R.k -6u -5u -6u|01232|-18LFR.k 1unn.k HB0 7zX0");
moment.tz.link("Asia/Calcutta|Asia/Kolkata");
var db_config = {
    host: 'localhost',
    user: 'root',
    password: 'GWS@2400Grove',
    //password: 'root',
    database: 'worldwaferdb',
}
var ioc = require('socket.io-client');

function checkSocketIoConnect(url, timeout) {
    return new Promise(function(resolve, reject) {
        var errAlready = false;
        timeout = timeout || 5000;
        var socket = ioc(url, {reconnection: true, timeout: timeout, rejectUnauthorized:false});

        // success
        socket.on("connect", function() {
            clearTimeout(timer);
            resolve();
            socket.close();
        });

        // set our own timeout in case the socket ends some other way than what we are listening for
        var timer = setTimeout(function() {
            timer = null;
            error("local timeout");
        }, timeout);

        // common error handler
        function error(data) {
            if (timer) {
                clearTimeout(timer);
                timer = null;
            }
            if (!errAlready) {
                errAlready = true;
                reject(data);
                socket.disconnect();
            }
        }

        // errors
        socket.on("connect_error", error);
        socket.on("connect_timeout", error);
        socket.on("error", error);
        socket.on("disconnect", error);

    });
}

//checkSocketIoConnect("https://172.17.40.155:3000").then(function() {
//    console.log('// succeeded here');
//}, function(reason) {
//    console.log(reason);
//    console.log('// failed here');
//});

//app.set('views', './views');
//app.set('view engine','ejs');

//app.use(express.static('public'));

//app.get('/',(req, res) => {
//	res.render('index')
//});

var socket = require('socket.io');
server = http.createServer(app,function(req, res){
res.writeHead(200, {'Content-Type': 'text/plain'});
res.end('Hello TEL');
});
//server = app.listen(3000);
//const io = require('socket.io')(server);
const io = socket.listen(server);

var connection;
var connected = false;

function handleDisconnect(){
    connection = mysql.createConnection(db_config);
    var error = false;
    
    connection.connect(function(err){
        if(err){
            console.log(err);
            console.log("Database not connected",err);
            connected = false;
            setTimeout(handleDisconnect, 2000);
        }else{
            console.log('sucess');
            connected = true;
        }
    });
    
    connection.on('error',function(err){
        //console.log('db error', err);
        if(err.code === 'PROTOCOL_CONNECTION_LOST'){    // Connection to the MySQL server is usually
            handleDisconnect();                         // lost due to either server restart, or a
        }else{                                          // connnection idle timeout (the wait_timeout
            console.log(err);                           // server variable configures this)
            throw err;
        }
    });
    
}

handleDisconnect();

//io.on('connection', function(socket){
//   //console.log(socket);
//   console.log('connection');
//});

//io.on('connection',(socket) => {
//    console.log('connect_sucesss');
//    //console.log(socket);
//});


io.on('connection',function(socket){
    
    var current_date = moment().tz("America/New_York").format("YYYY-MM-DD HH:mm:ss");
    //console.log(current_date);
    //console.log(socket.id);
//        var roomno = 1;
//        if(io.nsps['/'].adapter.rooms["room-"+roomno]){
//            //console.log(io.nsps['/'].adapter.rooms["room-"+roomno].length);
//        
//        }
//        //console.log('.../.../.../.../.../...')
//        if(io.nsps['/'].adapter.rooms["room-"+roomno] && io.nsps['/'].adapter.rooms["room-"+roomno].length > 1) roomno++;
//        socket.join("room-"+roomno);
//        io.sockets.in("room-"+roomno).emit('connectToRoom', "You are in room no. "+roomno);

    console.log('New user connected');        
    //console.log('--------------------------------------');
    //socket.username = "Anonymous";


    socket.on('storeClientInfo',function(data){
        //console.log(data.user_id);
        socket.join(data.user_id);
        socket.username = data.username;
    });
    //console.log('------------------------------------');
    //console.log(socket);
    //console.log(io.nsps['/'].adapter.rooms);
    socket.on('change_username',function(data){
            socket.username = data.username;
    })

    // socket.on('typing',(data)=>{
    // 	io.sockets.emit('typing',{type : data.type, username : socket.username});
    // });

    socket.on('typing',function(data){
        console.log(data);
        if(data.group_id != 0){
            var sqlquery = "select members from `groups` where id = '"+data.group_id+"'";
            connection.query(sqlquery, function(err, result){
                if(err){
                     console.log(err, result);
                }else{
                    var members = JSON.parse(result[0].members);
                    members.map(function(value){
                        if(value != data.sender_id){
                            io.sockets.in(value).emit('typing', {username : socket.username,order_id : data.order_id,group_id : data.group_id});
                            //socket.broadcast.emit('typing', {username : socket.username,order_id : data.order_id,group_id : data.group_id});
                        }

                    });
                }
            });
        }else{    
            var sqlquery = "select engineer_in_charge, created_by from orders where id = '"+data.order_id+"'";
            connection.query(sqlquery, function(err, result){
                if(err){
                    console.log(err, result);
                }else{
                    //console.log(result);
                    if(result['0'].engineer_in_charge != data.sender_id){
                        io.sockets.in(result['0'].engineer_in_charge).emit('typing', {username : socket.username,order_id : data.order_id,group_id : data.group_id});
                    }
                    if(result['0'].created_by != data.sender_id){
                        io.sockets.in(result['0'].created_by).emit('typing', {username : socket.username,order_id : data.order_id,group_id : data.group_id});
                    }

                }
            });
        };
        
    });

    socket.on('typingdone',function(data){
        console.log('typingdone:',data);
        //console.log(data);
        if(data.group_id != 0){
            var sqlquery = "select members from `groups` where id = '"+data.group_id+"'";
            connection.query(sqlquery, function(err, result){
                if(err){
                     console.log(err, result);
                }else{
                    var members = JSON.parse(result[0].members);
                    members.map(function(value){
                        if(value != data.sender_id){
                            io.sockets.in(value).emit('typingdone', {username : socket.username,order_id : data.order_id,group_id : data.group_id});
                            //socket.broadcast.emit('typing', {username : socket.username,order_id : data.order_id,group_id : data.group_id});
                        }

                    });
                }
            });
        }else{    
            var sqlquery = "select engineer_in_charge, created_by from orders where id = '"+data.order_id+"'";
            connection.query(sqlquery, function(err, result){
                if(err){
                    console.log(err, result);
                }else{
                    //console.log(result);
                    if(result['0'].engineer_in_charge != data.sender_id){
                        io.sockets.in(result['0'].engineer_in_charge).emit('typingdone', {username : socket.username,order_id : data.order_id,group_id : data.group_id});
                    }
                    if(result['0'].created_by != data.sender_id){
                        io.sockets.in(result['0'].created_by).emit('typingdone', {username : socket.username,order_id : data.order_id,group_id : data.group_id});
                    }

                }
            });
        };
    })



    socket.on('message_count',function(data){

        var i = 11;
        //io.sockets.emit('message_count',{message: i});

    });

    socket.on('create', function(room){
       //console.log('hey');
        //socket.join(room);
    });

    //console.log(socket.adapter.rooms);

    socket.on('new_message',function(data){
        console.log('new_message request');
        if(connected){
            var sqlquery = "INSERT INTO messages (sender_id, receiver_id, message, is_read, status, order_id, group_id) VALUES ('"+data.sender_id+"',0,'"+data.message+"',0,0,'"+data.order_id+"','"+data.group_id+"')";
            connection.query(sqlquery, function(err, result){
                if(err){
                    console.log(err, result);
                }else{
                    var id = result.insertId;
                    //console.log(id);
                    var inserted_record;
                    var date_time = moment().tz("America/New_York").format("MM-DD-YY hh:mm A");
                    var time = moment().tz("America/New_York").format("hh:mm A");
                    io.sockets.in(data.sender_id).emit('pp', {data,time});
                    var sql1 = "select * from messages where id = '"+id+"'";
                    connection.query(sql1, function(err,records){
                        if(err){
                            console.log(err, records);
                        }else{
                            inserted_record = {id: id, request_id:data.request_name,group_id:data.group_id,order_id: records[0].order_id, created_at: date_time,time: time, sendername: socket.username,sender_id: records[0].sender_id};
                        }
                    });
                    if(id != '' && id != undefined){
                        if(data.group_id != 0){
                           var sqlquery = "select members from `groups` where id = '"+data.group_id+"'";
                           connection.query(sqlquery, function(err, result1){
                               if(err){
                                   console.log(err, result1);
                               }else{
                                   //console.log(result1);
                                   var members = JSON.parse(result1[0].members);
                                   members.map(function(value){
                                       if(value != data.sender_id){
                                           //console.log(inserted_record);
                                           io.sockets.in(value).emit('pp1',{data,inserted_record});
                                       }
                                   })
                               }
                           })
                       }else{
                           var sqlquery = "select engineer_in_charge, created_by from orders where id = '"+data.order_id+"'";
                           connection.query(sqlquery, function(err, result2){
                               if(err){
                                   console.log(err, result2);
                               }else{
                                   //console.log(result);
                                    //console.log(inserted_record);
                                   if(result2['0'].engineer_in_charge != data.sender_id){
                                       io.sockets.in(result2['0'].engineer_in_charge).emit('pp1',{data,inserted_record});
                                   }
                                   if(result2['0'].created_by != data.sender_id){
                                       io.sockets.in(result2['0'].created_by).emit('pp1',{data,inserted_record});
                                   }
                               }
                           });
                       }   
                    }
                }
            })
        }
        //io.sockets.emit('new_message',{message: data.message, username : socket.username});
    });
    
    socket.on('updatestatus',function(data){
        //console.log('Request Recieved:',data);
        //var sqlquery = 'update messages set is_read = '+data.user_id+' where id ='+data.mesg_id+'';
        var sqlquery = "INSERT INTO message_read_status (message_id, read_by) VALUES ('"+data.mesg_id+"','"+data.user_id+"')";
        connection.query(sqlquery, function(err, result){
            if(err){
                console.log(err, result);
            }else{
                //console.log('sucess');
            }
        })
    })
});

server.listen(3000,function(data){

// console.log('listen 3000');
var host = server.address().address;
// console.log(host);
var port = server.address().port;
// console.log(port);
});

