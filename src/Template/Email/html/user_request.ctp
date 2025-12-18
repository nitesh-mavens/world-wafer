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
table td {
    vertical-align: top;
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

                        <table class="main" width="100%" cellpadding="0" cellspacing="0" style="color:#737373;  line-height: 24px;">
                            <tr>
                                <td class="content-wrap" style="background:#ffffff;">
                                    <table  cellpadding="0" cellspacing="0" width="100%">

                                        <tr>
                                            <td class="">
                                                <h3 style="color:#5e5e5e;  font-size: 22px; margin-bottom: 10px;">
                                                    <?php echo $template_title; ?></h3>
                                            </td>
                                        </tr>



                                        <tr>
                                            <td class="content-block">
                                                <?php echo $template_msg; ?>

                                                <table  cellpadding="0" cellspacing="0" width="100%" style="background:#f8f8f8; padding: 20px; margin: 20px 0px;">
													<tr>
														<td class=""> <h3 style="color:#5e5e5e;  font-size: 16px; margin:0 0 10px; text-transform: uppercase;">
                                                                User Details</h3>  </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="" width="30%" style="border-bottom:1px solid #e3e3e3; padding: 5px; font-weight: bold;"> Name</td>
                                                        <td class="" width="70%" style="border-bottom:1px solid #e3e3e3; padding: 5px;"><?php echo $user_details['first_name'] . " " . $user_details['last_name']; ?> </td>
                                                    </tr>

                                                    <tr>
                                                        <td class="" width="30%" style="border-bottom:1px solid #e3e3e3; padding: 5px; font-weight: bold;">Phone Number</td>
                                                        <td class="" width="70%" style="border-bottom:1px solid #e3e3e3; padding: 5px;"><?php echo $user_details['phone']; ?>  </td>
                                                    </tr>

                                                    <tr>
                                                        <td class="" width="30%" style="border-bottom:1px solid #e3e3e3; padding: 5px; font-weight: bold;"> Email</td>
                                                        <td class="" width="70%" style="border-bottom:1px solid #e3e3e3; padding: 5px;"> <?php echo $user_details['email']; ?> </td>
                                                    </tr>

                                                    <tr>
                                                        <td align="center" height="40px"> </td>
                                                    </tr>

                                                </table>
                                            </td>
                                        </tr>
                                            <?php if(!empty($confirm_link)){?>
                                                <tr>
                                            <td class="content-block" align="center">
                                                <a href="<?php echo $confirm_link; ?>" class="btn btn-primary" type="button" style="background:#78be2d; border:none; padding:10px 20px;">Confirm</a>
                                                <a href="<?php echo $modify_link; ?>" class="btn btn-primary" type="button" style="background:#00a9e0; border:none; padding:10px 20px;">Modify</a>
                                                <a href="<?php echo $deny_link; ?>" class="btn btn-primary" type="button" style="background:#ed5565; border:none; padding:10px 20px;">Deny</a>
                                            </td>
                                        </tr>
                                            <?php }?>
										

										<tr>
                                            <td align="center" height="40px"> </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>
                        <div class="footer">
                            <table width="100%">
                                <tr>
                                    <td class="aligncenter content-block"> You've received this email because you requested an  <a href="#" class="">tel.com</a> account with this email address. If you didn't intend to. You can ignore this email--the account hasn't been created yet.

                                        <br> <br>
                                                <?php if(!empty($confirm_link)){?>
                                                Having trouble with that button? Copy and paste this link into your browser.
                                                <p>Confirm Link : <a class="link-color" href="<?php echo $confirm_link; ?>"><?php echo $confirm_link; ?></a></p>
                                                <p>Modify Link : <a class="link-color" href="<?php echo $modify_link; ?>"><?php echo $modify_link; ?></a></p>
                                                <p>Deny Link : <a class="link-color" href="<?php echo $deny_link; ?>"><?php echo $deny_link; ?></a></p>
                                                <?php }?>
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
