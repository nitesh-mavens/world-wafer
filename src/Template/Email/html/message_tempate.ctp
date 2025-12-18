<?php
/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @since         0.10.0
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 */
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta name="viewport" content="width=device-width" />
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
 <title><?= $this->fetch('title') ?></title>
<style>
/* -------------------------------------
    GLOBAL
    A very basic CSS reset
------------------------------------- */
* {
    margin: 0;
    padding: 0;
    font-family: "Helvetica Neue", "Helvetica", Helvetica, Arial, sans-serif;
    box-sizing: border-box;
    font-size: 14px;
}

img {
    max-width: 100%;
}

body {
    -webkit-font-smoothing: antialiased;
    -webkit-text-size-adjust: none;
    width: 100% !important;
    height: 100%;
    line-height: 1.6;
}

/* Let's make sure all tables have defaults */
div table div table + table td table table { width: 100%; }
div table div table + table td table table tr td {
      vertical-align: top;
    border: 1px solid #e0e0e0;
    padding: 6px;
    
    
}

/* -------------------------------------
    BODY & CONTAINER
------------------------------------- */
body {
    background-color: #f6f6f6;
}

.body-wrap {
    background-color: #f6f6f6;
    width: 100%;
}

.container {
    display: block !important;
    max-width: 600px !important;
    margin: 0 auto !important;
    /* makes it centered */
    clear: both !important;
}

.content {
    max-width: 600px;
    margin: 0 auto;
    display: block;
    padding: 20px;
}

/* -------------------------------------
    HEADER, FOOTER, MAIN
------------------------------------- */
.main {
    background: #fff;
    border: 1px solid #e9e9e9;
    border-radius: 3px;
}

.content-wrap {
    padding: 20px;
}

.content-block {
    padding: 0 0 30px;
}

.timer span {
    font-size :12px !important;
}
.header {
    width: 100%;
    margin-bottom: 20px;
}

.footer {
    width: 100%;
    clear: both;
    color: #999;
    padding: 20px;
}
.footer a {
    color: #999;
}
.footer p, .footer a, .footer unsubscribe, .footer td {
    font-size: 12px;
}

/* -------------------------------------
    TYPOGRAPHY
------------------------------------- */
h1, h2, h3 {
    font-family: "Helvetica Neue", Helvetica, Arial, "Lucida Grande", sans-serif;
    color: #000;
    margin: 40px 0 0;
    line-height: 1.2;
    font-weight: 400;
}

h1 {
    font-size: 32px;
    font-weight: 500;
}

h2 {
    font-size: 24px;
}

h3 {
    font-size: 18px;
}

h4 {
    font-size: 14px;
    font-weight: 600;
}

p, ul, ol {
    margin-bottom: 10px;
    font-weight: normal;
}
p li, ul li, ol li {
    margin-left: 5px;
    list-style-position: inside;
}

/* -------------------------------------
    LINKS & BUTTONS
------------------------------------- */
.liveemails b{
    color: #000000 !important;
}
a {
    color: #78be20;
    text-decoration: underline;
}
.liveemails a {
    color: #000000;
 } 
.btn-primary {
    text-decoration: none;
    color: #FFF;
    background-color: #78be20;
    border: solid #78be20;
    border-width: 5px 10px;
    line-height: 2;
    font-weight: bold;
    text-align: center;
    cursor: pointer;
    display: inline-block;
    border-radius: 5px;
    text-transform: capitalize;
}

/* -------------------------------------
    OTHER STYLES THAT MIGHT BE USEFUL
------------------------------------- */
.last {
    margin-bottom: 0;
}

.first {
    margin-top: 0;
}

.aligncenter {
    text-align: center;
}

.alignright {
    text-align: right;
}

.alignleft {
    text-align: left;
}

.clear {
    clear: both;
}

.link-color { color: #00a9e0 !important;}

.email-btn { background: #78be20 none repeat scroll 0 0; border: medium none; padding: 0px 10px;}
.email-btn:hover { background: #00a9e0; }

/* -------------------------------------
    RESPONSIVE AND MOBILE FRIENDLY STYLES
------------------------------------- */
@media only screen and (max-width: 640px) {
    h1, h2, h3, h4 {
        font-weight: 600 !important;
        margin: 20px 0 5px !important;
    }

    h1 {
        font-size: 22px !important;
    }

    h2 {
        font-size: 18px !important;
    }

    h3 {
        font-size: 16px !important;
    }

    .container {
        width: 100% !important;
    }

    .content, .content-wrap {
        padding: 10px !important;
    }
    .aQJ{
        font-size:12px;
    }
}
</style>         
</head>

<body>
<?php if(isset($test_emails) && trim($test_emails)!=''){?>
        <div style="width:100%">
            <div class="liveemails" style="width:600px; margin:10px auto; background:#ccc; color:#000; padding:10px;">
                 <?=$test_emails;?>
            </div>
        </div>
        <?php } ?>
<table class="body-wrap">
    <tr>
        <td></td>
        <td class="container" width="600">
            <div class="content">
				<table  cellpadding="0" cellspacing="0" width="100%">
					<tr>
                        <td align="center">
                           
                      <img src="<?php echo $site_url.'img/site-logo.png'; ?>" alt="" width="160" class="img-responsive"/>
                        </td>
                    </tr>
					<tr>
                        <td align="center" height="40px"> </td>
                    </tr>
				 </table>
			
                <table class="main" width="100%" cellpadding="0" cellspacing="0">
                    <tr>
                        <td class="content-wrap" style="background:#ffffff;">
                            <table  cellpadding="0" cellspacing="0" width="100%">
                                
                                    <?php foreach($userwithmsg as $userwithmsgs){
                                        ?><tr>
                                        <td class="content-block" style="width:100%">
                                            <h5 style="font-weight: 900;color:#676a6c;/* text-align:center; */"> <a style="color: #1c1c1c;text-decoration: none;" href="<?php echo $order_link; ?>"><?php echo $userwithmsgs['senderName']?></a>
                                            <span class="timer" style="float: right;font-weight: normal;font-size:12px;"><?php echo  $userwithmsgs['time'] ?> , <?php echo $userwithmsgs['date'] ?></span>
                                            </h5>
                                                <h5 style="margin-top: 5px;font-weight: normal;"><?php echo $userwithmsgs['message']?></h5>
                                        </td></tr>
                                        
                                        <hr style="margin-bottom: 20px">
                                        <?php 
                                    }?>
                                    
                                
                                <tr>
                                        <td class="content-block aligncenterr">
                                            <a href="<?php echo $login_link; ?>" class="btn btn-primary btn-lg email-btn" target="_blank" data-saferedirecturl="https://www.google.com/url?hl=en&amp;q=http://localhost/world-wafer/admin&amp;source=gmail&amp;ust=1532578557554000&amp;usg=AFQjCNFc7p0jXNw_U9AFvkqnkmB-B31LQA"> Log In </a>
                                        </td>
                                        <td>
                                            <a href="<?php echo $order_link; ?>" class="btn btn-primary btn-lg email-btn" target="_blank" data-saferedirecturl="https://www.google.com/url?hl=en&amp;q=http://localhost/world-wafer/admin&amp;source=gmail&amp;ust=1532578557554000&amp;usg=AFQjCNFc7p0jXNw_U9AFvkqnkmB-B31LQA"> Reply </a>
                                        </td>
                                </tr>
                                
                                <!--tr>
                                    <td class="content-block" text-align="center">
                                        <h3 style="font-size:30px; color:#676a6c; //text-align:center;"> <?php echo $userwithmsg; ?></h3>
                                    </td>
                                </tr>
                              	<tr>
                                    <td class="content-block aligncenterr">
                                        <a href="<?php echo $login_link; ?>" class="btn btn-primary btn-lg email-btn"> Log In </a>
                                    </td>
                                </tr-->
                             </table>
                        </td>
                    </tr>
                </table>
                <div class="footer">
                    <table width="100%">
                        <tr>
                            <td class="aligncenter content-block"> You've received this email because you requested an  <a href="#" class="">tel.com</a> account with this email address. If you didn't intend to. You can ignore this email--the account hasn't been created yet.

<br> <br>
Having trouble with that button? Copy and paste this link into your browser.
<a class="link-color" href="<?php echo $order_link; ?>"><?php echo $order_link; ?></a>
  </td>
                        </tr>
                    </table>
                </div></div>
        </td>
        <td></td>
    </tr>
</table>

</body>
</html>
