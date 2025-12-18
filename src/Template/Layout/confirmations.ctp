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
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta name="viewport" content="width=device-width" />
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Account Confirmed</title>
         <?= $this->Html->css('styles.css') ?>
</head>

<body>

<table class="body-wrap">
    <tr>
        <td></td>
        <td class="container" width="600">
            <div class="content">
			
			
			
			
			 <table  cellpadding="0" cellspacing="0" width="100%">

                                <tr>
                                    <td align="center">
                                  <?= $this->Html->image('site-logo.png', array('width' => 160,'class' => 'img-responsive')) ?>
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
                                <tr>
                                    <td class="content-block" text-align="center">
                                        <h3 style="font-size:30px; color:#676a6c; text-align:center;">
           <?= $this->fetch('content') ?></h3>
                                    </td>
                                </tr>
                              
       
                              </table>
                        </td>
                    </tr>
                </table>
                <div class="footer">
                    <table width="100%">
                        <tr>
                            <td class="aligncenter content-block">@2018 tel.com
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