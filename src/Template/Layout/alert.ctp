<!DOCTYPE html>
<html>

<head>
    <title></title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
          
    <style type="text/css">

 @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@300;900&display=swap');

body
 { 
 font-family: 'Roboto', sans-serif;     background: #f1ffe0;
}
.alert-wrap {
    display: flex;
    align-items: center;
    height: 90vh;
}
.alert-box {
    width: 100%;
    margin-right: auto;
    margin-left: auto;
    text-align: center;

}
.alert-box h1 {
    font-weight: 500;
    font-size: 28px;
    width: 100%;
    max-width: 900px;
    margin: 40px auto;
    line-height: 45px;
    color: #313131;
}
.alert-container {
    text-align: center;
    box-shadow: 0px 0px 30px rgb(0 0 0 / 12%);
    padding: 30px;
    background: #fff;
    border-radius: 20px;
    max-width: 650px;
    margin: 0 auto;
}
.alert-icon {
    display: flex;
    justify-content: space-between;
}


.broser-icon {
    margin: 14px;
    color: #313131;
}
.broser-icon strong {
    display: block;   margin: 10px auto;
}

    </style>
</head>

<body>
    <div class="alert-wrap">
    <div class="alert-box">
        <div class="logo">
                <?= $this->Html->image('globe_logo.png', array('width' => 150)); ?>
        </div>
        <!-- <h1><strong>Internet Explorer</strong>  browser no longer supported. For better user experience either use <strong> Microsoft Edge</strong> or <strong> Google Chrome </strong>   browser.</h1> -->
        <h1><strong>Internet Explorer</strong> is no longer supported. Please use <strong> Microsoft Edge</strong> or <strong> Google Chrome</strong>.</h1>
        <div class="alert-container">
            <div class="alert-icon">
                <div class="broser-icon ie-icon"> <?= $this->Html->image('ie-icon.png', array('width' => 80)); ?>  <strong>Internet Explorer </strong>  <?= $this->Html->image('cancel.png', array('width' => 34)); ?></div>
            	<div class="broser-icon"> <?= $this->Html->image('edge-icon.png', array('width' => 80)); ?><strong>Microsoft Edge</strong>   <?= $this->Html->image('tick.png', array('width' => 34)); ?></div>
             	<div class="broser-icon">   <?= $this->Html->image('crome-icon.png', array('width' => 80)); ?> <strong>Google Chrome</strong>    <?= $this->Html->image('tick.png', array('width' => 34)); ?></div>
              
					</div>
			</div>
            </div>
			  </div>
</body>

</html>