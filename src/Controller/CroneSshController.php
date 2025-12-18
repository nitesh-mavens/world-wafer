<?php
namespace App\Controller;

use App\Controller\SshController;

use Cake\Core\Configure;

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
      // connection with test server
      if (!$ssh->login('gwsadmin', $privateKey)) {
          exit('Login Failed');
      }
   
      $ssh->setTimeout(0);
      
      $ssh->exec('sudo mkdir /var/www/html/webroot/livedb');
      $ssh->exec('sudo chmod 777 /var/www/html/webroot/livedb/');
	  	// download database to live server
      $ssh->exec('sudo mysqldump '. $liveserver_mysql.' --ignore-table=worldwaferdb.response_data --ignore-table=worldwaferdb.active_directory_response worldwaferdb > /var/www/html/webroot/img/livedb/worldwaferdb.sql');
	  	$ssh->exec('sudo mysqldump '. $liveserver_mysql. ' worldwaferdb_history > /var/www/html/webroot/img/livedb/worldwaferdb_history.sql');
	 
   	  echo $ssh->exec('cd /var/www/html/webroot/; sudo  zip -r img.zip img/'); // create webroot zip file
      unset($ssh);  //close SFTP live connetion
    }
     
    public function MovingFiles(){

      // Move File live to test server with the help of SFTP
      // SFTP connecttion start 
      $live_ip =  Configure::read('LIVESERVER_IP');
      $sftp = new SFTP($live_ip);
      $privateKey = 'gws@TEL2400';
      if (!$sftp->login('gwsadmin', $privateKey)) {
          throw new Exception('SFTP login failed');
      }
      
      $sftp->get('/var/www/html/webroot/img.zip','/var/www/html/webroot/img.zip');
    }

    


    public function testServerBackup(){
      
      
      // connection with test server
        $test_ip =  Configure::read('TESTSERVER_IP');
        $ssh = new SSH2($test_ip);
        $key = 'gws@TEL2400';
       if (!$ssh->login('gwsadmin', $key)) {
            exit('Login Failed'); 
        }
        $ssh->setTimeout(0);

        // check if img file exist
        if (!file_exists('/var/www/html/webroot/img.zip')) {
          echo 'Live sever IMG data not found';
          die;
        }
           
        $ssh->exec('sudo mkdir /var/www/html/webroot/backupdb');
        $ssh->exec('sudo chmod 777 /var/www/html/webroot/backupdb/');
        // // export and save backup in webroot
        $tetserver_mysql =  Configure::read('TESTSERVER_MYSQL_DETAILS'); 
        $ssh->exec('mysqldump '. $tetserver_mysql.' worldwaferdb > /var/www/html/webroot/backupdb/worldwaferdb.sql');
        $ssh->exec('mysqldump '. $tetserver_mysql.' worldwaferdb_history > /var/www/html/webroot/backupdb/worldwaferdb_history.sql');
       
        $ssh->exec('mysqldump '. $tetserver_mysql.' worldwaferdb active_directory_response > /var/www/html/webroot/backupdb/active_directory_response.sql');
        $ssh->exec('mysqldump '. $tetserver_mysql.' worldwaferdb response_data > /var/www/html/webroot/backupdb/response_data.sql');
       
        $ssh->exec('mysqldump '. $tetserver_mysql.' worldwaferdb testserver_db_history > /var/www/html/webroot/backupdb/testserver_db_history.sql');
        $ssh->exec('mysqldump '. $tetserver_mysql.' worldwaferdb db_update_days > /var/www/html/webroot/backupdb/db_update_days.sql');
        $ssh->exec('mysqldump '. $tetserver_mysql.' worldwaferdb test_server_emails > /var/www/html/webroot/backupdb/test_server_emails.sql');
        $ssh->exec('mysqldump '. $tetserver_mysql.' worldwaferdb_history db_update_day_history > /var/www/html/webroot/backupdb/db_update_day_history.sql');


        // unzip webroot file
        $ssh->exec('sudo zip -r /var/www/html/webroot/img_testserver_backup.zip  /var/www/html/webroot/img/'); // create img zip file
        $ssh->disconnect(); unset($ssh); //disconnect
      
    }


    public function testServerProcess(){

            // connection with test server
       $test_ip =  Configure::read('TESTSERVER_IP');
       $ssh = new SSH2($test_ip);
       $key = 'gws@TEL2400';
       //$key = PublicKeyLoader::load(file_get_contents('/var/www/html/webroot/telldemo.pem'));

       if (!$ssh->login('gwsadmin', $key)) {
            exit('Login Failed'); 
        }
        $ssh->setTimeout(0);
        
        // check if img file exist
        if (!file_exists('/var/www/html/webroot/img.zip')) {
          echo 'Live sever IMG data not found';
          die;
        }
        
        $tetserver_mysql =  Configure::read('TESTSERVER_MYSQL_DETAILS'); 
        $ssh->exec('sudo rm -rf /var/www/html/webroot/img'); // remove
        $ssh->exec('cd /var/www/html/webroot/; sudo unzip img.zip'); // unzip img zip file

        // Drop existing db in testserver
         $ssh->exec('mysqladmin '.$tetserver_mysql. " -f DROP worldwaferdb");   // space after mysql
         $ssh->exec('mysqladmin '.$tetserver_mysql. " -f DROP worldwaferdb_history"); // space after mysql
        
        
        // create new db in testserver
          $ssh->exec('mysqladmin '. $tetserver_mysql.'  create  worldwaferdb'); // space after mysql
          $ssh->exec('mysqladmin '. $tetserver_mysql.' create  worldwaferdb_history'); // space after mysql
      
        
        // now importing the database to testsever
        $ssh->setTimeout(0);
      $ssh->exec('mysql '.$tetserver_mysql.' worldwaferdb < /var/www/html/webroot/img/livedb/worldwaferdb.sql');
      
      $ssh->exec('mysql '. $tetserver_mysql. ' worldwaferdb_history < /var/www/html/webroot/img/livedb/worldwaferdb_history.sql');
       
      $ssh->exec('mysql '. $tetserver_mysql.' worldwaferdb_history  < /var/www/html/webroot/backupdb/db_update_day_history.sql');
      
      $ssh->exec('mysql '. $tetserver_mysql.' worldwaferdb  < /var/www/html/webroot/backupdb/response_data.sql');
      $ssh->exec('mysql '. $tetserver_mysql.' worldwaferdb  < /var/www/html/webroot/backupdb/active_directory_response.sql');
       
      $ssh->exec('mysql '. $tetserver_mysql.' worldwaferdb  < /var/www/html/webroot/backupdb/testserver_db_history.sql');
      $ssh->exec('mysql '. $tetserver_mysql.' worldwaferdb  < /var/www/html/webroot/backupdb/db_update_days.sql');
      $ssh->exec('mysql '. $tetserver_mysql.' worldwaferdb  < /var/www/html/webroot/backupdb/test_server_emails.sql');

      // $ssh->exec('sudo rm -rf /var/www/html/webroot/img.zip'); // delete the img zip
      $ssh->exec('sudo rm -rf /var/www/html/tmp/cache'); // delete the cache
      $ssh->exec('sudo chmod 777 /var/www/html/'); // delete the cache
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
      $worldwafer_history = $this->getDirContents('/var/www/html/sql/devsql/worldwaferdb_history/');
     
      $worldwafer = $this->getDirContents('/var/www/html/sql/devsql/worldwaferdb/');
     
      $pro_history = $this->getDirContents('/var/www/html/plugins/Production/db/devsql/worldwaferdb_history/');
      $pro = $this->getDirContents('/var/www/html/plugins/Production/db/devsql/worldwaferdb/');

      $sw_history = $this->getDirContents('/var/www/html/plugins/SampleWafer/sql/devsql/worldwaferdb_history/');
      $sw = $this->getDirContents('/var/www/html/plugins/SampleWafer/sql/devsql/worldwaferdb/');

      foreach ($worldwafer_history as $key => $value) {
         $ssh->exec('mysql '. $tetserver_mysql. ' worldwaferdb_history < '.$value);
      }

      foreach ($worldwafer as $key => $value) {
         $ssh->exec('mysql '. $tetserver_mysql. ' worldwaferdb < '.$value);
      }


      foreach ($pro_history as $key => $value) {
         $ssh->exec('mysql '. $tetserver_mysql. ' worldwaferdb_history < '.$value);
      }

      foreach ($pro as $key => $value) {
         $ssh->exec('mysql '. $tetserver_mysql. ' worldwaferdb < '.$value);
      }

      foreach ($sw_history as $key => $value) {
         $ssh->exec('mysql '. $tetserver_mysql. ' worldwaferdb_history < '.$value);
      }

      foreach ($sw as $key => $value) {
         $ssh->exec('mysql '. $tetserver_mysql. ' worldwaferdb < '.$value);
      }
     
    }
    
    
    
    public function testServerDbBackup(){
      
      ini_set('display_errors', 1);
      ini_set('display_startup_errors', 1);
      error_reporting(E_ALL);

      $content = "start cron";
      $fp = fopen(WWW_ROOT.'img/uploads/start_updating.txt','w');
      fwrite($fp,$content);
      fclose($fp);



        /* -------------- SSH  to download the DB from live*/ 
        $this->liveServer();
        /* -------------- end SSH  to download the DB from live*/ 
        
        /* SFTP connecttion start (move files live to test server) */ 
        $this->MovingFiles();
        /* SFTP connecttion End */ 
        
        /* -------------- test server backup*/ 
        $this->testServerBackup();
        /* -------------- end test server backup*/ 

        $content = "backup done";
        $fp = fopen(WWW_ROOT.'img/uploads/done_updating.txt','w');
        fwrite($fp,$content);
        fclose($fp);

        
        
        echo 'success';
        die;
      }
      
      public function testServerDbUpdate(){
        
        $content = "db_updating_in_process";
        $fp = fopen(WWW_ROOT.'img/uploads/uploading_updating.txt','w');
        fwrite($fp,$content);
        fclose($fp);

        /* -------------- SSH  to upload and backup the DB from test*/ 
       $this->testServerProcess();
        /* -------------- end SSH  to download the DB from test*/ 
        /* -------------- SSH  to upload and backup the DB from test*/ 
        $this->getLocalQueries();
        /* -------------- end SSH  to download the DB from test*/ 
        
        
        //update database with entry of backup
        $this->loadModel('TestserverDbHistory');
        $days = $this->TestserverDbHistory->newEntity();
        $data['created'] = date('Y-m-d H:i:s');
        $days = $this->TestserverDbHistory->patchEntity($days, $data);
        $last_days = $this->TestserverDbHistory->save($days);
        
        $content = "";
        $fp = fopen(WWW_ROOT.'img/uploads/db_updating.txt','w');
        fwrite($fp,$content);
        fclose($fp);
        echo 'done update';
        die;

    }
}