<?php


set_time_limit(30);
error_reporting(E_ALL);
ini_set('error_reporting', E_ALL);
ini_set('display_errors',1);


//phpinfo();


print_r(get_current_user());
die;



/*function convertToTz($time="",$toTz='',$fromTz='')
{ 
    // timezone by php friendly values
    $date = new DateTime($time, new DateTimeZone($fromTz));
    $date->setTimezone(new DateTimeZone($toTz));
    $time= $date->format('Y-m-d H:i:s');
    return $time;
  }


$userTime=date('Y-m-d H:i:s'); 
$fromTimeZone="Asia/Kolkata"; 
$toTimeZone="America/Phoenix";     
$userConvertedTime = convertToTz($userTime,$toTimeZone,$fromTimeZone);*/





//include_once('SimpleLDAP.class.php');

//Server: ldap.forumsys.com  
//Port: 389
//Bind DN: cn=read-only-admin,dc=example,dc=com
//Bind Password: password
//Base dn = "cn=admin,dc=web-sistem,dc=com";
//base pass = "yourldap_password"; 

//https://www.forumsys.com/tutorials/integration-how-to/ldap/online-ldap-test-server/



/*$ldap_password = 'AD_Password';
$ldap_username = 'AD_Username@domain.tld';
$ldap_connection = ldap_connect("ldap.forumsys.com");
 
if ($ldap_connection  == FALSE ){
    // Uh-oh, something is wrong...
 echo 'Unable to connect to the ldap server';
}*/


//LDAP Bind paramters, need to be a normal AD User account.
/*$ldap_password = 'password';
$ldap_dn = 'cn=read-only-admin,dc=example,dc=com';
$ldap_connection = ldap_connect("ldap.forumsys.com");
 
if (FALSE === $ldap_connection){
    // Uh-oh, something is wrong...
   echo 'Unable to connect to the ldap server';
}
 
// We have to set this option for the version of Active Directory we are using.
ldap_set_option($ldap_connection, LDAP_OPT_PROTOCOL_VERSION, 3) or die('Unable to set LDAP protocol version');
ldap_set_option($ldap_connection, LDAP_OPT_REFERRALS, 0); // We need this for doing an LDAP search.
 
if (TRUE === ldap_bind($ldap_connection, $ldap_dn, $ldap_password)){

  echo "Bind Sucessfully";
  }else{

    echo "Not Bind Sucessfully";

  }*/


  /*$uid = "newton";
  $ldap_dn = "uid=".$uid.",dc=example,dc=com";
  $ldap_password = 'password';
  
  $ldap_con = ldap_connect("ldap.forumsys.com");
  ldap_set_option($ldap_con, LDAP_OPT_PROTOCOL_VERSION, 3);

  if(@ldap_bind($ldap_con,$ldap_dn,$ldap_password))
    echo "Authenticated";
  else
    echo "Invalid Credential";*/


  /*$ldap_dn = "cn=read-only-admin,dc=example,dc=com";
  $ldap_password = "password";
  
  $ldap_con = ldap_connect("ldap.forumsys.com"); 
  
  ldap_set_option($ldap_con, LDAP_OPT_PROTOCOL_VERSION, 3);
  
  if(ldap_bind($ldap_con, $ldap_dn, $ldap_password)) {

    //$filter = "(cn=Albert Einstein)";
    //$filter = "(uid=newton)";
    $filter = "(uid=*)";
    //$filter = "(mail=newton@ldap.forumsys.com)";
    //$filter = "(ou=mathematicians)";

    //$filter = "(|(ou=mathematicians)(ou=scientists))";

    $result = ldap_search($ldap_con,"dc=example,dc=com",$filter) or exit("Unable to search");

    //$justthese = array("ou");
    //$result= ldap_list($ldap_con, "dc=example,dc=com", "ou=*", $justthese);


    $entries = ldap_get_entries($ldap_con, $result);
    
    print "<pre>";
    print_r ($entries);
    print "</pre>";
  } else {
    echo "Invalid user/pass or other errors!";
  }*/

//(&(objectClass=person)(objectClass=user))
//(&(objectClass=user)(cn=*Marketing*))


//===https://www.zflexldapadministrator.com/index.php/blog/82-free-online-ldap====>

  /*$ldap_dn = "cn=ro_admin,ou=sysadmins,dc=zflexsoftware,dc=com";
  $ldap_password = "zflexpass";*/

  $ldap_dn = "uid=guest1,ou=users,ou=guests,dc=zflexsoftware,dc=com";
  $ldap_password = "guest1password";
  
  $ldap_con = ldap_connect("zflexldap.com"); 
  
  ldap_set_option($ldap_con, LDAP_OPT_PROTOCOL_VERSION, 3);
  
  if(ldap_bind($ldap_con, $ldap_dn, $ldap_password)) {

    $filter = "(uid=guest1)";
    $result = ldap_search($ldap_con,"dc=zflexsoftware,dc=com",$filter) or exit("Unable to search");
   
    $entries = ldap_get_entries($ldap_con, $result);
    
    print "<pre>";
    print_r ($entries);
    print "</pre>";
  } else {
    echo "Invalid user/pass or other errors!";
  }





















 // echo fsockopen('ldap.Tehis2100.us.tel.com', 389); die;




  /*$ldap_dn = "cn=gws-service,ou=US Service Accounts,ou=US Security Groups,dc=us,dc=tel,dc=com";
  $ldap_password = "GWSS3rv1c32020";
  
  $ldap_con = ldap_connect("ldap.Tehis2100.us.tel.com"); 
  
  ldap_set_option($ldap_con, LDAP_OPT_PROTOCOL_VERSION, 3);
   
  if(ldap_bind($ldap_con, $ldap_dn, $ldap_password)) {

   
    $filter = "(uid=*)";
    $result = ldap_search($ldap_con,"dc=tel,dc=com",$filter) or exit("Unable to search");


    $entries = ldap_get_entries($ldap_con, $result);
    
    print "<pre>";
    print_r ($entries);
    print "</pre>";
  } else {
    echo "Invalid user/pass or other errors!";
  }*/





   

   








/*$ldap_password = 'GWSS3rv1c32020';
$ldap_username = 'gws-service@tel.com';
echo $ldap_connection = ldap_connect("ldap.tel.com");
 
if ($ldap_connection  == FALSE ){
    // Uh-oh, something is wrong...
 echo 'Unable to connect to the ldap server';
}*/










?>
