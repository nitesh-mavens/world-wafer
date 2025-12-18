<?php use Cake\Core\Configure; 
use Cake\Routing\Router;
$siteurl = $this->Custom->siteurl();
?>
<!doctype html>
<html lang="en">
<head>
	<!-- Required meta tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0" />
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<title>Global Web Services</title>

	<link href="https://fonts.googleapis.com/css?family=Poppins:100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i&display=swap" rel="stylesheet">

	<?= $this->Html->meta('icon') ?>	
	<!-- Bootstrap CSS -->
	
    <?= $this->Html->css('home/bootstrap.min.css') ?>
    <?= $this->Html->css('home/custom.css') ?>
    <?= $this->Html->css('home/responsive.css') ?>

	<!--jQuery Tab CSS-->
	<?= $this->Html->script('jquery-3.1.1.min.js') ?>
	
	<?= $this->Html->script('bootstrap.min.js') ?>  
	<?= $this->Html->script('sweetalert.js') ?>

</head>
	<style>
#loader_div{
	width:100%;
	height:100%;
	position:fixed;
	top:0;
	left:0;
	background:#000;
	z-index:999;
}
#loader {
  animation: animate 1.5s linear infinite;
  clip: rect(0, 80px, 80px, 40px); 
  height: 80px;
  width: 80px;
  position: absolute;
  left: calc(50% - 40px);
  top: calc(50% - 40px);
}
.some_other_classes {
    color :#fff;
}
@keyframes animate {
  0% { 
    transform: rotate(0deg)
  }
  100% { 
    transform: rotate(220deg)
  }
}
#loader:after {
  animation: animate2 1.5s ease-in-out infinite;
  clip: rect(0, 80px, 80px, 40px);
  content:'';
  border-radius: 50%; 
  height: 80px;
  width: 80px;
  position: absolute; 
} 
@keyframes animate2 {
  0% {
    box-shadow: inset #fff 0 0 0 17px;
    transform: rotate(-140deg);
  }
  50% {
    box-shadow: inset #fff 0 0 0 2px;
  }
  100% {
    box-shadow: inset #fff 0 0 0 17px;
    transform: rotate(140deg);
  }
}
.modal.fade{
	opacity: 1;
}
#manualDownload .modal-dialog {
	margin: 119px auto;
}

body { font-family:Arial, Helvetica, sans-serif; overflow-x: hidden; background: url(../img/background.jpg) top center fixed; background-repeat: no-repeat; background-size: cover; } 
img { max-width: 100%; } 
p { margin:0px; } 
.full_page { height: 100vh; } 
.full_page header.header_main { padding: 3rem 2rem; } 
.full_page .logo { width: 300px; } 
.full_page h1 { font-size: 50px; line-height: 70px; padding-left: 35px; font-weight: 500; color: #fff; } 
.full_page .bottom_box a { color: #fff; text-decoration: none; font-size: 24px; line-height:30px; display: block; padding: 10px; border-radius: 5px; } 
.full_page .bottom_box a:hover { background: #78be20; } 
section.bottom_content { position: absolute; width: 100%; bottom: 0; } 
@media only screen and (max-width:991px){
.full_page h1 { font-size: 26px; line-height: 42px;  padding: 10px 30px;}

 section.bottom_content.mb-3 { position: relative; } 
}
@media (min-width:992px) and (max-width:1199px){
.full_page h1 { font-size: 44px; }
}
@media only screen and (max-width:767px){
	.full_page .bottom_box a { font-size: 20px; }
}
@media only screen and (max-width:575px){
 .full_page header.header_main { padding: 2rem 0; } 
 .full_page .logo { width: 200px; } 
 .full_page h1 { font-size: 24px; line-height: 36px; padding: 10px; } 

 .full_page .bottom_box a { font-size: 16px; line-height: 30px; padding: 5px 10px;}
 .bottom_box { margin-bottom: 15px; }
 .bottom_box .float-right { float: none !important; display: block; }
}
.hedaer_text_content{
    text-align:center;
    margin-top:30px
}h2{
    color:white;
}
</style>
<body>

    <div id="loader_div">
        <div id="loader"></div>
    </div>
	<div class="full_page">
		<header class="header_main">
			<div class="container d-sm-flex">
					<div class="logo" style="margin-left: 770px;margin-top: 120px;">
              <?= $this->Html->image('globe_logo.png') ?>
					</div>
					<div class="hedaer_text_content">
						<h1>Welcome to Global Web Service </h1>
							<h2>Website Is Currently Under Maintenance, Please Retry Later. <br> Thanks</h2>
							
					</div>
			</div>
		</header>

		
	</div>


</body>

  

<script>
document.onreadystatechange = function() { 
    if (document.readyState === "complete") { 
        document.querySelector("#loader_div").style.display = "none"; 
         
    } 
}; 
// $(document).on('click', '.manual_class', function (e) {
// 	e.preventDefault();
// 	$("#manualDownload").modal('show');
//     $('#language').val("");
// 	//var userrole = <?php // echo $selectedRole; ?>;
// 	//$('#userrole').val(userrole);

// });
// $(document).on('click', '.submit_lang', function (e) {
// 	e.preventDefault();
// 	var language = $(".lang").val();
// 	var base_url = '<?php echo $siteurl; ?>';
// 	var userrole = $('#userrole').val();

// 		if(language == ''){
// 			swal({
// 				text: "Please select language.",
// 				icon: "warning",
// 			});
// 			return false;
// 		}
// 		else{
// 				swal({
// 					text: "Are you sure you want to download Manual?",
// 					icon: "info",
// 					buttons: true,
// 				}).then(function(willChange){

// 				if (willChange) {
// 					//alert(base_url);
// 					window.location.href = base_url + "admin/home/download/"+language+"/"+userrole;
// 					$("#manualDownload").modal('toggle');
// 				}
// 			});
// 		}
		
// });
 
		
	</script>
</html>