<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
namespace App\View\Helper;
use Cake\Core\CookieComponent;
use Cake\Model\Datasource;
use Cake\View\Helper;

class CookieHelper extends Helper
{
       public function read($name)
         {
               return CakeSession::read($name);
         }
}
?>

