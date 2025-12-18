<?php use Cake\Core\Configure; 
use Cake\Routing\Router;
$siteurl = $this->Custom->siteurl();
?>
<!doctype html>
<html lang="en">
<?php //print_r($userRolesAssign); exit; ?>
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


</style>
<body>

    <div id="loader_div">
        <div id="loader"></div>
    </div>
	<div class="full_page">
		<header class="header_main">
			<div class="container d-sm-flex">
					<div class="logo">
                    <?= $this->Html->image('globe_logo.png') ?>
					</div>
					<div class="hedaer_text_content">
						<h1>Welcome to Global Web Service <br>
							ようこそ、Global Wafer Service<?php echo $this->Html->link($this->Html->tag('b', 'へ'),array('controller' => 'Orders'),array('class' => 'some_other_classes','escape' => false)); ?> </h1>
							<!-- <h1><?php echo $heading['heading_text'];?></h1> -->
					</div>
			</div>
		</header>

		<section class="bottom_content mb-3">
			<div class="container">
				<div class="row justify-content-center">
			
					<div class="col-lg-8 col-md-12">
					<?= $this->Flash->render() ?>
						<?php foreach ($home_links as $link){ 
							//$login_link = Router::url($redirect_links['production']); ?>
						<div class="bottom_box">
							<?php if($link['links'] == ''){
								$homelinks = '';
							}else{
									$homelinks = $site_url.$link['links'];
							} ?>
							<?php
							//if($selectedRole != 5){
							if (($key = array_search('GWS_manual', $link)) !== false) {
							//	$homelinks = $site_url.'admin/home/download/'.$language.'/'.$selectedRole;
							//$homelinks = $site_url.'admin/home/download/lang_eng/5';
							$homelinks = $site_url.'admin/home/download/lang_eng/'.$selectedRole;
							}
							//}
							$class = ($link['heading_text'] == 'GWS_manual') ? 'manual_class' : "" ;
							?> 
							<a href = "<?=$homelinks?>" class = "<?php echo $class;?>"><?=$this->Custom->modify($link['heading_text'])?><span class="float-right"><?=$link['heading_text_japan']?></span> </a>
						</div> 
						<?php } ?>
						<!-- <div class="bottom_box">
                        <?php echo $this->Html->link(
                        $this->Html->tag('span', $this->Custom->getLangSettings('HOME_MENU_NEWS_ANNOUNCEMENTS','lang_jap'), array('class' => 'float-right')) . $this->Custom->getLangSettings('HOME_MENU_NEWS_ANNOUNCEMENTS','lang_eng'),
                        array('controller' => 'NewsAnnouncements', 'action' => 'index'),
                        array('class' => 'some other classes', 'escape' => false)
                        ); ?>

                       
						</div>
						<div class="bottom_box">
							<?php echo $this->Html->link(
                        	$this->Html->tag('span', $this->Custom->getLangSettings('HOME_MENU_PROCESS_CAPABILITY','lang_jap'), array('class' => 'float-right')) . $this->Custom->getLangSettings('HOME_MENU_PROCESS_CAPABILITY','lang_eng'),
                        	array(),
                        array('class' => 'some other classes', 'escape' => false)
                        ); ?>
						</div>
						<div class="bottom_box">
						<?php echo $this->Html->link(
                        	$this->Html->tag('span', $this->Custom->getLangSettings('HOME_MENU_CONTACTS','lang_jap'), array('class' => 'float-right')) . $this->Custom->getLangSettings('HOME_MENU_CONTACTS','lang_eng'),
                        	array(),
                        array('class' => 'some other classes', 'escape' => false)
                        ); ?>
						</div>
						<div class="bottom_box">
						<?php echo $this->Html->link(
                        	$this->Html->tag('span', $this->Custom->getLangSettings('HOME_MENU_GWS_MANUAL','lang_jap'), array('class' => 'float-right')) . $this->Custom->getLangSettings('HOME_MENU_GWS_MANUAL','lang_eng'),
                        	array(),
                        array('class' => 'some other classes', 'escape' => false)
                        ); ?>
						</div>
						<div class="bottom_box">
						<?php echo $this->Html->link(
                        	$this->Html->tag('span', $this->Custom->getLangSettings('HOME_MENU_BACKSIDE_CONTAMINATION_SPECS','lang_jap'), array('class' => 'float-right')) . $this->Custom->getLangSettings('HOME_MENU_BACKSIDE_CONTAMINATION_SPECS','lang_eng'),
                        	array(),
                        array('class' => 'some other classes', 'escape' => false)
                        ); ?>
						</div>
						<div class="bottom_box">
                        <?php echo $this->Html->link(
                        	$this->Html->tag('span', $this->Custom->getLangSettings('HOME_MENU_PLACE_ORDER','lang_jap'), array('class' => 'float-right')) . $this->Custom->getLangSettings('HOME_MENU_PLACE_ORDER','lang_eng'),
                        	array('controller' => 'Orders', 'action' => 'add'),
                        array('class' => 'some other classes', 'escape' => false)
                        ); ?>

                        
						</div>
						<?php //if (in_array($type, Configure::read('tel_production_access'))) {
							$redirect_links = Configure::read('redirect_links'); 
							 $login_link = Router::url($redirect_links['production']);
							?>
						<div class="bottom_box">
							<a href = "<?=$login_link?>" > <?php echo $this->Custom->getLangSettings('HOME_MENU_PRODUCTION_CONTROL','lang_eng'); ?> <span class="float-right"><?php echo $this->Custom->getLangSettings('HOME_MENU_PRODUCTION_CONTROL','lang_jap'); ?></span> </a>
							
						</div>
					<?php //} ?>
					<?php //if (in_array($type, Configure::read('sample_wafer_access'))) {
							$redirect_links = Configure::read('redirect_links'); 
							 $login_link = Router::url($redirect_links['sample-wafer']);
							?>
						<div class="bottom_box">

						<a href = "<?=$login_link?>" > <?php echo $this->Custom->getLangSettings('HOME_MENU_SAMPLE_WAFER','lang_eng'); ?> <span class="float-right"><?php echo $this->Custom->getLangSettings('HOME_MENU_SAMPLE_WAFER','lang_jap'); ?></span> </a>
							
						</div> -->

					<?php // } ?>
					</div>

				</div>

			</div>
		</section>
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