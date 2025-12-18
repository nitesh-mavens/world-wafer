<style>
.loading {
  position: fixed;
  z-index: 999;
  height: 2em;
  width: 2em;
  overflow: show;
  margin: auto;
  top: 0;
  left: 0;
  bottom: 0;
  right: 0;
}

/* Transparent Overlay */
.loading:before {
  content: '';
  display: block;
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: radial-gradient(rgba(20, 20, 20,.8), rgba(0, 0, 0, .8));
  background: -webkit-radial-gradient(rgba(20, 20, 20,.8), rgba(0, 0, 0,.8));
}

/* :not(:required) hides these rules from IE9 and below */
.loading:not(:required) {
  /* hide "loading..." text */
  font: 0/0 a;
  color: transparent;
  text-shadow: none;
  background-color: transparent;
  border: 0;
}

.loading:not(:required):after {
  content: '';
  display: block;
  font-size: 10px;
  width: 1em;
  height: 1em;
  margin-top: -0.5em;
  -webkit-animation: spinner 150ms infinite linear;
  -moz-animation: spinner 150ms infinite linear;
  -ms-animation: spinner 150ms infinite linear;
  -o-animation: spinner 150ms infinite linear;
  animation: spinner 150ms infinite linear;
  border-radius: 0.5em;
  -webkit-box-shadow: rgba(255,255,255, 0.75) 1.5em 0 0 0, rgba(255,255,255, 0.75) 1.1em 1.1em 0 0, rgba(255,255,255, 0.75) 0 1.5em 0 0, rgba(255,255,255, 0.75) -1.1em 1.1em 0 0, rgba(255,255,255, 0.75) -1.5em 0 0 0, rgba(255,255,255, 0.75) -1.1em -1.1em 0 0, rgba(255,255,255, 0.75) 0 -1.5em 0 0, rgba(255,255,255, 0.75) 1.1em -1.1em 0 0;
box-shadow: rgba(255,255,255, 0.75) 1.5em 0 0 0, rgba(255,255,255, 0.75) 1.1em 1.1em 0 0, rgba(255,255,255, 0.75) 0 1.5em 0 0, rgba(255,255,255, 0.75) -1.1em 1.1em 0 0, rgba(255,255,255, 0.75) -1.5em 0 0 0, rgba(255,255,255, 0.75) -1.1em -1.1em 0 0, rgba(255,255,255, 0.75) 0 -1.5em 0 0, rgba(255,255,255, 0.75) 1.1em -1.1em 0 0;
}

/* Animation */

@-webkit-keyframes spinner {
  0% {
    -webkit-transform: rotate(0deg);
    -moz-transform: rotate(0deg);
    -ms-transform: rotate(0deg);
    -o-transform: rotate(0deg);
    transform: rotate(0deg);
  }
  100% {
    -webkit-transform: rotate(360deg);
    -moz-transform: rotate(360deg);
    -ms-transform: rotate(360deg);
    -o-transform: rotate(360deg);
    transform: rotate(360deg);
  }
}
@-moz-keyframes spinner {
  0% {
    -webkit-transform: rotate(0deg);
    -moz-transform: rotate(0deg);
    -ms-transform: rotate(0deg);
    -o-transform: rotate(0deg);
    transform: rotate(0deg);
  }
  100% {
    -webkit-transform: rotate(360deg);
    -moz-transform: rotate(360deg);
    -ms-transform: rotate(360deg);
    -o-transform: rotate(360deg);
    transform: rotate(360deg);
  }
}
@-o-keyframes spinner {
  0% {
    -webkit-transform: rotate(0deg);
    -moz-transform: rotate(0deg);
    -ms-transform: rotate(0deg);
    -o-transform: rotate(0deg);
    transform: rotate(0deg);
  }
  100% {
    -webkit-transform: rotate(360deg);
    -moz-transform: rotate(360deg);
    -ms-transform: rotate(360deg);
    -o-transform: rotate(360deg);
    transform: rotate(360deg);
  }
}
@keyframes spinner {
  0% {
    -webkit-transform: rotate(0deg);
    -moz-transform: rotate(0deg);
    -ms-transform: rotate(0deg);
    -o-transform: rotate(0deg);
    transform: rotate(0deg);
  }
  100% {
    -webkit-transform: rotate(360deg);
    -moz-transform: rotate(360deg);
    -ms-transform: rotate(360deg);
    -o-transform: rotate(360deg);
    transform: rotate(360deg);
  }
}
</style>
<style> 
.cl-loader-wrapper{width:345px; height: 35px; overflow:hidden; font-size:14px; color: rgba(255,255,255,0.75); position:fixed; z-index:1000; left:50%; margin-left:-166px; top:50%; margin-top:25px;}
.cl-loader-wrapper img{width:32px;}
.cl-loader-wrapper .cl-loader-text{width:345px; height:35px; overflow: hidden; position:relative;}
.cl-loader-wrapper .cl-loader-text .list-wrpaaer{height:380px}
.cl-loader-wrapper .cl-loader-text .list-wrpaaer .list-aggregate>li { -webkit-transition: ease-in-out background-color .15s .05s; -o-transition: ease-in-out background-color .15s .05s; transition: ease-in-out background-color .15s .05s;}
.cl-loader-wrapper .cl-loader-text .list-wrpaaer ul, .cl-loader-wrapper .cl-loader-text .list-wrpaaer ul li { list-style: none; width: 100%; margin: 0; padding: 0;}
.cl-loader-wrapper .cl-loader-text .list-wrpaaer .list-aggregate li { height: 35px; text-align: center; width: 100%; line-height: 35px;} 
</style>
<?= $this->Html->script('jquery.marquee.js') ?>
<div class="loading">Loading&#8230;</div>
<div class="cl-loader-wrapper">
  
  <div class="cl-loader-text">
    <div class="list-wrpaaer">
      <ul class="list-aggregate" id="marquee-vertical">
        <li>
          Please wait
        </li>
    
        <li>
          System is verifying your account
        </li>
    
        <li>
          It's taking much time than usual
        </li>
    
      </ul>
    </div>
  </div>
</div>
 
<div class="hidden">
    <?= $this->Form->create(null,['id'=>'validate-user']) ?>
    <?= $this->Form->control('email'); ?>
    <?= $this->Form->control('first_name'); ?>
    <?= $this->Form->control('last_name'); ?>
    <?= $this->Form->control('employee_id',['type'=>'text']); ?>
    <?= $this->Form->control('siteid',['value' => 1]); ?>
    <?= $this->Form->control('manager'); ?>
    <?= $this->Form->control('department'); ?>
    <?= $this->Form->control('phone'); ?>
    <?= $this->Form->control('dept_code'); ?>
    <?= $this->Form->control('org'); ?>
    <?= $this->Form->control('resp',['type'=>'textarea']); ?>
    <?= $this->Form->end() ?>
</div>
<script type="text/javascript">
  
  $(function(){


  $('#marquee-vertical').marquee();   

});

</script>
<script>
    $(document).ready(function () {
      var ssourl = "http://tehisgws2.us.tel.com/ActiveDirectory/userdetail.ashx";
      // var ssourl = "http://127.0.25.25:8765/auth/users/testtel";
      var jpnssoUrl = "http://tehisgws2.us.tel.com/ActiveDirectory/userdetail-asia.ashx";
      // var jpnssoUrl = "http://127.0.25.25:8765/auth/users/testjpn";
      var japan = 0;
      var usaRequest = null;
      var japanRequest = null;

      var testSso = [
    {
        "Key": "999999",
        "Value": [
            {
                "Key": "objectClass",
                "Value": "System.Object[]"
            },
            {
                "Key": "cn",
                "Value": "999999"
            },
            {
                "Key": "sn",
                "Value": "Kumar"
            },
            {
                "Key": "c",
                "Value": "US"
            },
            {
                "Key": "l",
                "Value": "Albany"
            },
            {
                "Key": "st",
                "Value": "NY"
            },
            {
                "Key": "title",
                "Value": "Process Engineer, Senior"
            },
            {
                "Key": "postalCode",
                "Value": "12203"
            },
            {
                "Key": "physicalDeliveryOfficeName",
                "Value": "Albany"
            },
            {
                "Key": "telephoneNumber",
                "Value": "+1-123-456-7890"
            },
            {
                "Key": "facsimileTelephoneNumber",
                "Value": "+1-123-456-7890"
            },
            {
                "Key": "givenName",
                "Value": "Ram"
            },
            {
                "Key": "distinguishedName",
                "Value": "CN=999999,OU=US Users,DC=us,DC=tel,DC=com"
            },
            {
                "Key": "instanceType",
                "Value": "4"
            },
            {
                "Key": "whenCreated",
                "Value": "1\/24\/2007 8:17:53 PM"
            },
            {
                "Key": "whenChanged",
                "Value": "7\/16\/2020 11:01:58 PM"
            },
            {
                "Key": "displayName",
                "Value": "TTCA RD Rosenthal, David"
            },
            {
                "Key": "otherTelephone",
                "Value": "4238"
            },
            {
                "Key": "uSNCreated",
                "Value": "System.__ComObject"
            },
            {
                "Key": "info",
                "Value": "Employee"
            },
            {
                "Key": "memberOf",
                "Value": "System.Object[]"
            },
            {
                "Key": "uSNChanged",
                "Value": "System.__ComObject"
            },
            {
                "Key": "co",
                "Value": "United States"
            },
            {
                "Key": "department",
                "Value": "Technical Support"
            },
            {
                "Key": "company",
                "Value": "TTCA"
            },
            {
                "Key": "proxyAddresses",
                "Value": "System.Object[]"
            },
            {
                "Key": "streetAddress",
                "Value": "NanoFab 300 South 255 Fuller Road, STE 214"
            },
            {
                "Key": "nTSecurityDescriptor",
                "Value": "System.__ComObject"
            },
            {
                "Key": "garbageCollPeriod",
                "Value": "0"
            },
            {
                "Key": "targetAddress",
                "Value": "SMTP:999999@corp4.mail.onmicrosoft.com"
            },
            {
                "Key": "extensionAttribute3",
                "Value": "Employee"
            },
            {
                "Key": "extensionAttribute4",
                "Value": "0012300"
            },
            {
                "Key": "extensionAttribute5",
                "Value": "3400"
            },
            {
                "Key": "mailNickname",
                "Value": "999999"
            },
            {
                "Key": "protocolSettings",
                "Value": "System.Object[]"
            },
            {
                "Key": "extensionAttribute14",
                "Value": "Technical Support"
            },
            {
                "Key": "name",
                "Value": "999999"
            },
            {
                "Key": "objectGUID",
                "Value": "System.Byte[]"
            },
            {
                "Key": "userAccountControl",
                "Value": "512"
            },
            {
                "Key": "badPwdCount",
                "Value": "0"
            },
            {
                "Key": "codePage",
                "Value": "0"
            },
            {
                "Key": "countryCode",
                "Value": "840"
            },
            {
                "Key": "homeDirectory",
                "Value": "\\\\\\\\tehis6803\\\\public$\\\\071288"
            },
            {
                "Key": "homeDrive",
                "Value": "P:"
            },
            {
                "Key": "badPasswordTime",
                "Value": "System.__ComObject"
            },
            {
                "Key": "lastLogoff",
                "Value": "System.__ComObject"
            },
            {
                "Key": "lastLogon",
                "Value": "System.__ComObject"
            },
            {
                "Key": "logonHours",
                "Value": "System.Byte[]"
            },
            {
                "Key": "pwdLastSet",
                "Value": "System.__ComObject"
            },
            {
                "Key": "primaryGroupID",
                "Value": "513"
            },
            {
                "Key": "objectSid",
                "Value": "System.Byte[]"
            },
            {
                "Key": "accountExpires",
                "Value": "System.__ComObject"
            },
            {
                "Key": "logonCount",
                "Value": "5112"
            },
            {
                "Key": "sAMAccountName",
                "Value": "999999"
            },
            {
                "Key": "division",
                "Value": "9988"
            },
            {
                "Key": "sAMAccountType",
                "Value": "805306368"
            },
            {
                "Key": "showInAddressBook",
                "Value": "System.Object[]"
            },
            {
                "Key": "legacyExchangeDN",
                "Value": "\/o=TEL\/ou=External (FYDIBOHF25SPDLT)\/cn=Recipients\/cn=77f3e8930cb34591a93e37ce5a9ce166"
            },
            {
                "Key": "userPrincipalName",
                "Value": "ramkumar@us.tel.com"
            },
            {
                "Key": "lockoutTime",
                "Value": "System.__ComObject"
            },
            {
                "Key": "otherIpPhone",
                "Value": "83-4238"
            },
            {
                "Key": "objectCategory",
                "Value": "CN=Person,CN=Schema,CN=Configuration,DC=tel,DC=com"
            },
            {
                "Key": "dSCorePropagationData",
                "Value": "System.Object[]"
            },
            {
                "Key": "lastLogonTimestamp",
                "Value": "System.__ComObject"
            },
            {
                "Key": "msTSExpireDate",
                "Value": "5\/1\/2017 10:17:23 PM"
            },
            {
                "Key": "msTSLicenseVersion",
                "Value": "393216"
            },
            {
                "Key": "msTSManagingLS",
                "Value": "55041-266-0192583-84435"
            },
            {
                "Key": "textEncodedORAddress",
                "Value": "X400:C=US;A= ;P=TEL;O=BOSTON;S=Rosenthal;G=David;"
            },
            {
                "Key": "mail",
                "Value": "ramkumar@us.tel.com"
            },
            {
                "Key": "manager",
                "Value": "CN=888888,OU=US Users,DC=us,DC=tel,DC=com"
            },
            {
                "Key": "mobile",
                "Value": "+1-518-281-0395"
            },
            {
                "Key": "msRTCSIP-PrimaryUserAddress",
                "Value": "sip:ramkumar@us.tel.com"
            },
            {
                "Key": "msRTCSIP-UserEnabled",
                "Value": "True"
            },
            {
                "Key": "msRTCSIP-PrimaryHomeServer",
                "Value": "CN=Lc Services,CN=Microsoft,CN=3:7,CN=Pools,CN=RTC Service,CN=Microsoft,CN=System,DC=tel,DC=com"
            },
            {
                "Key": "msRTCSIP-FederationEnabled",
                "Value": "True"
            },
            {
                "Key": "msRTCSIP-InternetAccessEnabled",
                "Value": "True"
            },
            {
                "Key": "msRTCSIP-ArchivingEnabled",
                "Value": "0"
            },
            {
                "Key": "msRTCSIP-OptionFlags",
                "Value": "4353"
            },
            {
                "Key": "msExchALObjectVersion",
                "Value": "113"
            },
            {
                "Key": "msExchUserAccountControl",
                "Value": "0"
            },
            {
                "Key": "msExchMailboxGuid",
                "Value": "System.Byte[]"
            },
            {
                "Key": "msExchPoliciesExcluded",
                "Value": "{26491cfc-9e50-4857-861b-0cb8df22b5d7}"
            },
            {
                "Key": "msExchUMDtmfMap",
                "Value": "System.Object[]"
            },
            {
                "Key": "msExchRecipientDisplayType",
                "Value": "-2147483642"
            },
            {
                "Key": "msExchSafeSendersHash",
                "Value": "System.Byte[]"
            },
            {
                "Key": "msExchVersion",
                "Value": "System.__ComObject"
            },
            {
                "Key": "msExchRecipientTypeDetails",
                "Value": "System.__ComObject"
            },
            {
                "Key": "msExchMobileMailboxFlags",
                "Value": "1"
            },
            {
                "Key": "msExchBlockedSendersHash",
                "Value": "System.Byte[]"
            },
            {
                "Key": "msExchTextMessagingState",
                "Value": "System.Object[]"
            },
            {
                "Key": "msRTCSIP-DeploymentLocator",
                "Value": "SRV:"
            },
             
        ]
    }
];

      var testEmp = [
    {
        "Key": "888888",
        "Value": [
            {
                "Key": "objectClass",
                "Value": "System.Object[]"
            },
            {
                "Key": "cn",
                "Value": "888888"
            },
            {
                "Key": "sn",
                "Value": "Kumar"
            },
            {
                "Key": "c",
                "Value": "US"
            },
            {
                "Key": "l",
                "Value": "Albany"
            },
            {
                "Key": "st",
                "Value": "NY"
            },
            {
                "Key": "title",
                "Value": "Dir, Process Integration"
            },
            {
                "Key": "postalCode",
                "Value": "12203"
            },
            {
                "Key": "physicalDeliveryOfficeName",
                "Value": "Albany"
            },
            {
                "Key": "telephoneNumber",
                "Value": "+1-987-654-3210"
            },
            {
                "Key": "facsimileTelephoneNumber",
                "Value": "+1-987-654-3210"
            },
            {
                "Key": "givenName",
                "Value": "sham"
            },
            {
                "Key": "distinguishedName",
                "Value": "CN=888888,OU=US Users,DC=us,DC=tel,DC=com"
            },
            {
                "Key": "instanceType",
                "Value": "4"
            },
            {
                "Key": "whenCreated",
                "Value": "5\/21\/2007 2:39:08 PM"
            },
            {
                "Key": "whenChanged",
                "Value": "7\/15\/2020 1:32:08 PM"
            },
            {
                "Key": "displayName",
                "Value": "TTCA RD Maekawa, Kaoru"
            },
            {
                "Key": "otherTelephone",
                "Value": "4257"
            },
            {
                "Key": "uSNCreated",
                "Value": "System.__ComObject"
            },
            {
                "Key": "info",
                "Value": "Employee"
            },
            {
                "Key": "memberOf",
                "Value": "System.Object[]"
            },
            {
                "Key": "uSNChanged",
                "Value": "System.__ComObject"
            },
            {
                "Key": "co",
                "Value": "United States"
            },
            {
                "Key": "department",
                "Value": "Technical Support"
            },
            {
                "Key": "company",
                "Value": "TTCA"
            },
            {
                "Key": "proxyAddresses",
                "Value": "System.Object[]"
            },
            {
                "Key": "publicDelegates",
                "Value": "CN=128437,OU=US Users,DC=us,DC=tel,DC=com"
            },
            {
                "Key": "streetAddress",
                "Value": "NanoFab 300 South 255 Fuller Road, STE 214"
            },
            {
                "Key": "nTSecurityDescriptor",
                "Value": "System.__ComObject"
            },
            {
                "Key": "garbageCollPeriod",
                "Value": "0"
            },
            {
                "Key": "targetAddress",
                "Value": "SMTP:888888@corp4.mail.onmicrosoft.com"
            },
            {
                "Key": "extensionAttribute3",
                "Value": "Employee"
            },
            {
                "Key": "extensionAttribute4",
                "Value": "0012300"
            },
            {
                "Key": "extensionAttribute5",
                "Value": "3400"
            },
            {
                "Key": "directReports",
                "Value": "System.Object[]"
            },
            {
                "Key": "mailNickname",
                "Value": "888888"
            },
            {
                "Key": "protocolSettings",
                "Value": "System.Object[]"
            },
            {
                "Key": "extensionAttribute14",
                "Value": "Technical Support"
            },
            {
                "Key": "name",
                "Value": "888888"
            },
            {
                "Key": "objectGUID",
                "Value": "System.Byte[]"
            },
            {
                "Key": "userAccountControl",
                "Value": "512"
            },
            {
                "Key": "badPwdCount",
                "Value": "0"
            },
            {
                "Key": "codePage",
                "Value": "0"
            },
            {
                "Key": "countryCode",
                "Value": "840"
            },
            {
                "Key": "badPasswordTime",
                "Value": "System.__ComObject"
            },
            {
                "Key": "lastLogoff",
                "Value": "System.__ComObject"
            },
            {
                "Key": "lastLogon",
                "Value": "System.__ComObject"
            },
            {
                "Key": "logonHours",
                "Value": "System.Byte[]"
            },
            {
                "Key": "pwdLastSet",
                "Value": "System.__ComObject"
            },
            {
                "Key": "primaryGroupID",
                "Value": "513"
            },
            {
                "Key": "objectSid",
                "Value": "System.Byte[]"
            },
            {
                "Key": "accountExpires",
                "Value": "System.__ComObject"
            },
            {
                "Key": "logonCount",
                "Value": "9753"
            },
            {
                "Key": "sAMAccountName",
                "Value": "888888"
            },
            {
                "Key": "division",
                "Value": "9988"
            },
            {
                "Key": "sAMAccountType",
                "Value": "805306368"
            },
            {
                "Key": "showInAddressBook",
                "Value": "System.Object[]"
            },
            {
                "Key": "legacyExchangeDN",
                "Value": "\/o=TEL\/ou=External (FYDIBOHF25SPDLT)\/cn=Recipients\/cn=312cf3b87217421dbf122c21752fbb2e"
            },
            {
                "Key": "userPrincipalName",
                "Value": "shamkumar@us.tel.com"
            },
            {
                "Key": "lockoutTime",
                "Value": "System.__ComObject"
            },
            {
                "Key": "otherIpPhone",
                "Value": "83-4257"
            },
            {
                "Key": "objectCategory",
                "Value": "CN=Person,CN=Schema,CN=Configuration,DC=tel,DC=com"
            },
            {
                "Key": "dSCorePropagationData",
                "Value": "System.Object[]"
            },
            {
                "Key": "lastLogonTimestamp",
                "Value": "System.__ComObject"
            },
            {
                "Key": "textEncodedORAddress",
                "Value": "X400:C=US;A= ;P=TEL;O=BOSTON;S=Maekawa;G=Kaoru;"
            },
            {
                "Key": "mail",
                "Value": "shamkumar@us.tel.com"
            },
            {
                "Key": "manager",
                "Value": "CN=081223,OU=US Users,DC=us,DC=tel,DC=com"
            },
            {
                "Key": "mobile",
                "Value": "+1-518-391-3425"
            },
            {
                "Key": "thumbnailPhoto",
                "Value": "System.Byte[]"
            },
            {
                "Key": "msRTCSIP-PrimaryUserAddress",
                "Value": "sip:shamkumar@us.tel.com"
            },
            {
                "Key": "msRTCSIP-UserEnabled",
                "Value": "True"
            },
            {
                "Key": "msRTCSIP-PrimaryHomeServer",
                "Value": "CN=Lc Services,CN=Microsoft,CN=3:7,CN=Pools,CN=RTC Service,CN=Microsoft,CN=System,DC=tel,DC=com"
            },
            {
                "Key": "msRTCSIP-FederationEnabled",
                "Value": "True"
            },
            {
                "Key": "msRTCSIP-InternetAccessEnabled",
                "Value": "True"
            },
            {
                "Key": "msRTCSIP-ArchivingEnabled",
                "Value": "0"
            },
            {
                "Key": "msRTCSIP-OptionFlags",
                "Value": "4353"
            },
            {
                "Key": "msExchALObjectVersion",
                "Value": "94"
            },
            {
                "Key": "msExchUserAccountControl",
                "Value": "0"
            },
            {
                "Key": "msExchMailboxGuid",
                "Value": "System.Byte[]"
            },
            {
                "Key": "msExchPoliciesExcluded",
                "Value": "{26491CFC-9E50-4857-861B-0CB8DF22B5D7}"
            },
            {
                "Key": "msExchUMDtmfMap",
                "Value": "System.Object[]"
            },
            {
                "Key": "msExchRecipientDisplayType",
                "Value": "-2147483642"
            },
            {
                "Key": "msExchVersion",
                "Value": "System.__ComObject"
            },
            {
                "Key": "msExchRecipientTypeDetails",
                "Value": "System.__ComObject"
            },
            {
                "Key": "msExchMobileMailboxFlags",
                "Value": "1"
            },
            {
                "Key": "msExchBlockedSendersHash",
                "Value": "System.Byte[]"
            },
            {
                "Key": "msExchTextMessagingState",
                "Value": "System.Object[]"
            },
            {
                "Key": "msRTCSIP-DeploymentLocator",
                "Value": "SRV:"
            },
            {
                "Key": "msRTCSIP-UserRoutingGroupId",
                "Value": "System.Byte[]"
            },
            {
                "Key": "msExchWhenMailboxCreated",
                "Value": "4\/11\/2013 4:39:21 AM"
            },
            {
                "Key": "msExchRemoteRecipientType",
                "Value": "System.__ComObject"
            },
            {
                "Key": "msExchUserHoldPolicies",
                "Value": "98E9BABD09A04bcf8455A58C2AA74182730"
            },
            {
                "Key": "msRTCSIP-UserPolicies",
                "Value": "0=1064882428"
            }
        ]
    }
];

      function ssovalidate(data){
        if(data.length != 0){
          $.each(data, function(i1, v1){
            $.each(v1, function(i2, v2){
              if(i2 == "Value"){
                $.each(v2, function(i3, v3){
                  if(v3.Key == "userPrincipalName"){
                    $('#email').val(v3.Value);
                  } else if(v3.Key == "cn"){
                    $('#employee-id').val(v3.Value);
                  } else if(v3.Key == "givenName"){
                    $('#first-name').val(v3.Value);
                  } else if(v3.Key == "sn"){
                    $('#last-name').val(v3.Value);
                  } else if(v3.Key == "company"){
                    $('#org').val(v3.Value);
                  } else if(v3.Key == "manager"){
                    $('#manager').val(v3.Value);
                  } else if(v3.Key == "department"){
                    $('#department').val(v3.Value);
                  }
                  else if(v3.Key == "telephoneNumber"){
                    $('#phone').val(v3.Value);
                  }
                  else if(v3.Key == "extensionAttribute5"){
                    $('#dept-code').val(v3.Value);
                  }
                }); 
              }
            });
          });
          
            var x = document.createElement("INPUT");
            x.setAttribute("type", "text");
            x.setAttribute("name", "resp");
            x.setAttribute("value", JSON.stringify(data));
            $('#validate-user').append(x);

          var managerData = $('#manager').val();
          if(managerData != ""){
            var managerDataArr = managerData.split(',');

            var managerEmpId = "";
            if(managerDataArr.length != 0){
              $.each(managerDataArr, function($key,$value){
                if($value.indexOf("CN=") >= 0){
                  managerEmpId = $value.replace("CN=", '');
                }
              }); 
            }

            if(managerEmpId != ""){
                if(japan == 1){
                  var managerurl = "http://tehisgws2.us.tel.com/ActiveDirectory/userdetailbykey-asia.ashx?filter=cn&value="+managerEmpId;
                } else {
                  var managerurl = "http://tehisgws2.us.tel.com/ActiveDirectory/userdetailbykey.ashx?filter=cn&value="+managerEmpId;
                }
                if(usaRequest != null) {
                  usaRequest.abort();
                }
                if(japanRequest != null) {
                  japanRequest.abort();
                } 
                
                var result = getManagersData(managerurl);                 

            } else {
              $('form#validate-user').submit();
            }

          } else {
            $('form#validate-user').submit();
          }

          
        } else {
          if(japan == 0){
            $('#siteid').val(2);
            chkJapan();
          } else {
            $('form#validate-user').submit();
          }
        }        
      }

      function getManagersData(purl){
        $.ajax({
          url: purl,
          type: 'GET',
          dataType: 'jsonp',
          crossDomain : true,
          contentType: 'application/json',
          processData: false,
          data: '',
          success: function (data) {
            set_manager_data(data);
          },
          error: function(_xhr, _textStatus, _errorThrown){
            set_manager_data(testEmp);
            //$('form#validate-user').submit(); // Only for live comment it for offline testing
            console.log('error employee Data');
            console.log(purl);
            console.log(_xhr);
            console.log(_textStatus);
            console.log(_errorThrown);
            return false;
          }
        });

        return true;
      }

      function set_manager_data(data){
           $.each(data, function(i1, v1){
              $.each(v1, function(i2, v2){
                if(i2 == "Value"){
                  $.each(v2, function(i3, v3){
                    if(v3.Key == "userPrincipalName"){
                      var x = document.createElement("INPUT");
                      x.setAttribute("type", "text");
                      x.setAttribute("name", "manager-email");
                      x.setAttribute("value", v3.Value);
                      $('#validate-user').append(x);
                    } else if(v3.Key == "cn"){
                      var x = document.createElement("INPUT");
                      x.setAttribute("type", "text");
                      x.setAttribute("name", "manager-employee-id");
                      x.setAttribute("value", v3.Value);
                      $('#validate-user').append(x);
                    } else if(v3.Key == "givenName"){
                      var x = document.createElement("INPUT");
                      x.setAttribute("type", "text");
                      x.setAttribute("name", "manager-first-name");
                      x.setAttribute("value", v3.Value);
                      $('#validate-user').append(x);
                    } else if(v3.Key == "sn"){
                      var x = document.createElement("INPUT");
                      x.setAttribute("type", "text");
                      x.setAttribute("name", "manager-last-name");
                      x.setAttribute("value", v3.Value);
                      $('#validate-user').append(x);
                    } else if(v3.Key == "company"){
                      var x = document.createElement("INPUT");
                      x.setAttribute("type", "text");
                      x.setAttribute("name", "manager-org");
                      x.setAttribute("value", v3.Value);
                      $('#validate-user').append(x);
                    } else if(v3.Key == "department"){
                      var x = document.createElement("INPUT");
                      x.setAttribute("type", "text");
                      x.setAttribute("name", "manager-department");
                      x.setAttribute("value", v3.Value);
                      $('#validate-user').append(x);
                    }else if(v3.Key == "telephoneNumber"){
                      var x = document.createElement("INPUT");
                      x.setAttribute("type", "text");
                      x.setAttribute("name", "manager-phone");
                      x.setAttribute("value", v3.Value);
                      $('#validate-user').append(x);
                    }else if(v3.Key == "extensionAttribute5"){
                      var x = document.createElement("INPUT");
                      x.setAttribute("type", "text");
                      x.setAttribute("name", "manager-dept_code");
                      x.setAttribute("value", v3.Value);
                      $('#validate-user').append(x);
                    }
                  }); 
                }
              });
            });

            var x = document.createElement("INPUT");
            x.setAttribute("type", "text");
            x.setAttribute("name", "manager-resp");
            x.setAttribute("value", JSON.stringify(data));
            $('#validate-user').append(x);
            $('form#validate-user').submit();
      }

      function chkJapan(){
        var result = "";
        setTimeout(function(){
          console.log('jpnhit');
          $.ajax({
            url: jpnssoUrl,
            type: 'GET',
            dataType: 'jsonp',
            crossDomain : true,
            contentType: 'application/json',
            processData: false,
            data: '',
            beforeSend: function(){
              if(usaRequest != null) {
                usaRequest.abort();
              }
              japan = 1;
            },
            success: function (data) {
              console.log(data);
              // debugger;
              result = data;
              ssovalidate(result);
            },
            error: function(_xhr, _textStatus, _errorThrown){
                // debugger;
                alert('japan error');
                $('.loading').remove();
                console.log('error');
                console.log(_xhr);
                console.log(_textStatus);
                console.log(_errorThrown);
                $('form#validate-user').submit();
                return false;
            }
          });
        },5000);
      }

      setTimeout(function(){
        usaRequest = $.ajax({
            url: ssourl,
            type: 'GET',
            dataType: 'jsonp',
            crossDomain : true,
            contentType: 'application/json',
            processData: false,
            data: '',
            success: function (data) {
              console.log(data);
              ssovalidate(data);
              return false;
            },
            error: function(_xhr, _textStatus, _errorThrown){
                $('.loading').remove();
                console.log('error');
                console.log(_xhr);
                console.log(_textStatus);
                console.log(_errorThrown);
                 ssovalidate(testSso);
                // debugger;
                //$('form#validate-user').submit();  //uncomment only for live not for offline               
                return false;
            }
        });
      },500);    
    });
</script>
