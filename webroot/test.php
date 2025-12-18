<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$dire_path =  $_SERVER['DOCUMENT_ROOT'];


include($dire_path.'/webroot/phpseclib/Net/SSH2.php');

$ssh = new Net_SSH2('172.17.40.156');
if (!$ssh->login('gwsadmin', 'gws@TEL2400')) {
    exit('Login Failed');
}

echo $ssh->exec('pwd');
echo $ssh->exec('ls -la');
  
?>