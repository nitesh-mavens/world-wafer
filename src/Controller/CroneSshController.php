<?php
namespace App\Controller;

use App\Controller\SshController;

use Cake\Event\Event;
use Cake\Controller\Component\AuthComponent;
use Cake\Auth\DefaultPasswordHasher;
use Cake\Mailer\Email;
use Cake\Routing\Router;
use Cake\Core\Configure;
use Cake\ORM\TableRegistry;
use Cake\Datasource\ConnectionManager;

use phpseclib3\Crypt\RSA;
use phpseclib3\Net\SSH2;
use phpseclib3\Net\SFTP;
use phpseclib3\Crypt\PublicKeyLoader;

/**
 * Home Controller
 *
 *
 * @method \App\Model\Entity\Home[] paginate($object = null, array $settings = [])
 */
class CroneSshController extends SshController
{

  /**
     * Index method
     *
     * @return \Cake\Http\Response|void
     */

     public function initialize(){
        parent::initialize();
        $this->loadModel('DbUpdateDays');
    }

    public function index(){
      echo 'crone only'; die;
    }

    public function liveServer(){
      $live_ip =  Configure::read('LIVESERVER_IP');
      $liveserver_mysql =  Configure::read('LIVESERVER_MYSQL_DETAILS');

      $ssh = new SSH2($live_ip);
      $privateKey = 'gws@TEL2400';
      
      if (!$ssh->login('gwsadmin', $privateKey)) {
          exit('Login Failed');
      }
   
      $ssh->setTimeout(0);
	  	// download database to live server
      $ssh->exec('sudo mysqldump '. $liveserver_mysql.' worldwaferdb > /var/www/html/webroot/livedb/worldwaferdb.sql');
	  	$ssh->exec('sudo mysqldump '. $liveserver_mysql. ' worldwaferdb_history > /var/www/html/webroot/livedb/worldwaferdb_history.sql');
	 
   		$ssh->exec('cd /var/www/html/; sudo  zip -r webroot.zip webroot/'); // create webroot zip file
	  	unset($ssh);  //close SFTP live connetion

    }
     
    public function sftpConnection(){

      // Move File live to test server with the help of SFTP
      // SFTP connecttion start 
      $live_ip =  Configure::read('LIVESERVER_IP');
      $sftp = new SFTP($live_ip);
      $privateKey = 'gws@TEL2400';
      if (!$sftp->login('gwsadmin', $privateKey)) {
          throw new Exception('SFTP login failed');
      }
      
      $sftp->get('/var/www/html/webroot.zip','/var/www/html/webroot.zip');

    }

    


    public function testServer(){
      
      
      // connection with test server
        $test_ip =  Configure::read('TESTSERVER_IP');
        $ssh = new SSH2($test_ip);
        $key = 'gws@TEL2400';
       if (!$ssh->login('gwsadmin', $key)) {
            exit('Login Failed'); 
        }
        $ssh->setTimeout(0);

        // // export and save backup in webroot
         $tetserver_mysql =  Configure::read('TESTSERVER_MYSQL_DETAILS'); 
        $ssh->exec('mysqldump '. $tetserver_mysql.' worldwaferdb > /var/www/html/webroot/backupdb/worldwaferdb.sql');
        $ssh->exec('mysqldump '. $tetserver_mysql.' worldwaferdb_history > /var/www/html/webroot/backupdb/worldwaferdb_history.sql');

        // unzip webroot file
        $ssh->exec('cd /var/www/html/; sudo zip -r webroot_backup.zip webroot/'); // create webroot zip file
        $ssh->exec('cd /var/www/html/; sudo rm -rf webroot/'); // r
        $ssh->exec('cd /var/www/html/; sudo unzip -o webroot.zip '); // unzip webroot zip file

  
        // Drop existing db in testserver
        $ssh->exec('mysqladmin '.$tetserver_mysql. " -f DROP live_db");
        $ssh->exec('mysqladmin '.$tetserver_mysql. " -f DROP live_db_history");
        
        
        // create new db in testserver
        $ssh->exec('mysqladmin '. $tetserver_mysql.'  create  live_db');
        $ssh->exec('mysqladmin '. $tetserver_mysql.' create  live_db_history');
        
        // now importing the database to testsever
        $ssh->setTimeout(0);
        $ssh->exec('mysql '.$tetserver_mysql.' live_db < /var/www/html/webroot/livedb/worldwaferdb.sql');
      
        $ssh->setTimeout(0);
        $ssh->exec('mysql '. $tetserver_mysql. ' live_db_history < /var/www/html/webroot/livedb/worldwaferdb_history.sql');
        //$ssh->exec('cd /var/www/html/tmp/; sudo rm -rf /* '); // delete the cache
        $ssh->disconnect(); unset($ssh); //disconnect
    }

    

    public function getDirContents($dir, &$results = array()) {
      $files = scandir($dir);
  
      foreach ($files as $key => $value) {
          $path = realpath($dir . DIRECTORY_SEPARATOR . $value);
          if (!is_dir($path)) {
              $results[] = $path;
          }
      }
      natsort($results); 
      return $results;
   }

    
    public function getLocalQueries(){
  
      // connection with test server
      //$test_ip =  '3.6.16.112';
      $tetserver_mysql =  Configure::read('TESTSERVER_MYSQL_DETAILS'); 
      $test_ip =  Configure::read('TESTSERVER_IP');
      $ssh = new SSH2($test_ip);
      //$key = PublicKeyLoader::load(file_get_contents('/opt/lampp/htdocs/pem/telldemo.pem'));
      $key = 'gws@TEL2400';
      
      if (!$ssh->login('gwsadmin', $key)) {
        exit('Login Failed'); 
      }
      $ssh->setTimeout(0);
      
      //$root = $_SERVER['DOCUMENT_ROOT'];
      $worldwafer = $this->getDirContents('/var/www/html/sql/devsql/worldwaferdb/');
      
      $worldwafer_history = $this->getDirContents('/var/www/html/sql/devsql/worldwaferdb_history/');
     
      $pro = $this->getDirContents('/var/www/html/plugins/Production/db/devsql/worldwaferdb/');
      $pro = $this->getDirContents('/var/www/html/plugins/Production/db/devsql/worldwaferdb_history/');

      $sw = $this->getDirContents('/var/www/html/plugins/SampleWafer/sql/devsql/worldwaferdb/');
      $sw_history = $this->getDirContents('/var/www/html/plugins/SampleWafer/sql/devsql/worldwaferdb_history/');

      foreach ($worldwafer_history as $key => $value) {
        echo $ssh->exec('mysql '. $tetserver_mysql. ' live_db_history < '.$value);
      }

      foreach ($worldwafer as $key => $value) {
        echo $ssh->exec('mysql '. $tetserver_mysql. ' live_db < '.$value);
      }


      foreach ($pro as $key => $value) {
        echo $ssh->exec('mysql '. $tetserver_mysql. ' live_db_history < '.$value);
      }

      foreach ($pro as $key => $value) {
        echo $ssh->exec('mysql '. $tetserver_mysql. ' live_db < '.$value);
      }

      foreach ($sw_history as $key => $value) {
        echo $ssh->exec('mysql '. $tetserver_mysql. ' live_db_history < '.$value);
      }

      foreach ($sw as $key => $value) {
        echo $ssh->exec('mysql '. $tetserver_mysql. ' live_db < '.$value);
      }

echo 'done';
die;
      
    }
    
    
    
    public function updateTestServerDB(){

      ini_set('display_errors', 1);
      ini_set('display_startup_errors', 1);
      error_reporting(E_ALL);

      /* -------------- SSH  to download the DB from live*/ 
        $this->liveServer();
        /* -------------- end SSH  to download the DB from live*/ 
        
        /* SFTP connecttion start (move files live to test server) */ 
        $this->sftpConnection();
        /* SFTP connecttion End */ 
        
        /* -------------- SSH  to upload and backup the DB from test*/ 
        $this->testServer();
        /* -------------- end SSH  to download the DB from test*/ 
        
        
        //update database with entry of backup
        $this->loadModel('TestserverDbHistory');
        $days = $this->TestserverDbHistory->newEntity();
        $data['created'] = date('Y-m-d H:i:s');
        $days = $this->TestserverDbHistory->patchEntity($days, $data);
        $last_days = $this->TestserverDbHistory->save($days);
        die;

      }

}