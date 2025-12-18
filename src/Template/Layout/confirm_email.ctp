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
<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Wafer World</title>
    
        <?= $this->Html->css('bootstrap.min.css') ?>
        <?= $this->Html->css('animate.css') ?>
        <?= $this->Html->css('style.css') ?>
        <?= $this->Html->css('font-awesome/css/font-awesome.css') ?>
        <?= $this->Html->css('custom.css') ?>
     <?= $this->Html->script('jquery-3.1.1.min.js') ?>
</head>

<body class="gray-bg">
 <div class="bg-img">
    <div class="middle-box text-center loginscreen animated fadeInDown">
        
           <?= $this->Flash->render() ?>
           <?= $this->fetch('content') ?>	
    </div>

    <!-- Mainly scripts -->
        <?= $this->Html->script('bootstrap.min.js') ?>
 </div>
</body>

</html>