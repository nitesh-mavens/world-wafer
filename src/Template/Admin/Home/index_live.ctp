<?php use Cake\Core\Configure; 
use Cake\Routing\Router;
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
					</div>
			</div>
		</header>

		<section class="bottom_content mb-3">
			<div class="container">
				<div class="row justify-content-center">
			
					<div class="col-lg-8 col-md-12">
						<div class="bottom_box">
                        <?php echo $this->Html->link(
                        $this->Html->tag('span', 'ニュース/アナウンス', array('class' => 'float-right')) . "News/Announcements",
                        array('controller' => 'NewsAnnouncements', 'action' => 'index'),
                        array('class' => 'some other classes', 'escape' => false)
                        ); ?>

                       
						</div>
						<div class="bottom_box">
							<a href="#"> Process Capability <span class="float-right">装置リスト</span> </a>
						</div>
						<div class="bottom_box">
							<a href="#"> Contacts<span class="float-right">お問い合わせ</span> </a>
						</div>
						<div class="bottom_box">
							<?php $downloadlink = $site_url.'admin/home/download/lang_eng/'.$userRoleID; ?>
							<a href= "<?=$downloadlink ?>"> GWS Manual <span class="float-right">マニュアル</span> </a>
						</div>
						<div class="bottom_box">
							<a href="#"> Backside Contamination Specs <span class="float-right">裏面メタルスペック</span> </a>
						</div>
						<div class="bottom_box">
                        <?php echo $this->Html->link(
                        $this->Html->tag('span', 'オーダーリクエスト', array('class' => 'float-right')) . "Place Order",
                        array('controller' => 'Orders', 'action' => 'add'),
                        array('class' => 'some other classes', 'escape' => false)
                        ); ?>

                        
						</div>
						<?php //if (in_array($type, Configure::read('tel_production_access'))) {
							$redirect_links = Configure::read('redirect_links'); 
							 $login_link = Router::url($redirect_links['production']);
							?>
						<div class="bottom_box">
							<a href = "<?=$login_link?>" > TTCA Production Control <span class="float-right">生産管理</span> </a>
						</div>
					<?php //} ?>
					<?php //if (in_array($type, Configure::read('sample_wafer_access'))) {
							$redirect_links = Configure::read('redirect_links'); 
							 $login_link = Router::url($redirect_links['sample-wafer']);
							?>
						<div class="bottom_box">
							<a href = "<?=$login_link?>" > Sample Wafer<span class="float-right">サンプルウェーハ</span> </a>
						</div>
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
		
	</script>
</html>