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
    var country = '';   
    fetch('https://api.ipregistry.co/?key=mztofdmkf9lbusxi')
    .then(function (response) {
        return response.json();
    })
    .then(function (payload) {
        // console.log(payload);
        country = payload.location.country.code;
        // console.log(payload.location.country.name + ', ' + payload.location.country.code + ', ' + payload.location.city);
    }); 
    $(document).ready(function () {
    //var country = '';
    // fetch('https://api.ipregistry.co/?key=mztofdmkf9lbusxi')
    //.then(function (response) {
    //   return response.json();
    //})
    //.then(function (payload) {
      //  console.log(payload);
        //country = payload.location.country.code;
       // console.log(payload.location.country.name + ', ' + payload.location.country.code + ', ' + payload.location.city);
    //}); 
    // console.log(country);
    // console.log('check country');
    //return false;   
    //return false;
      //var ssourl = "http://tehisgws2.us.tel.com/ActiveDirectory/userdetail.ashx";

      var ssourl = "https://tehisgws2.us.tel.com/ActiveDirectory/userdetailnew.ashx";

      // var ssourl = "http://127.0.25.25:8765/auth/users/testtel";

      //var jpnssoUrl = "http://tehisgws2.us.tel.com/ActiveDirectory/userdetail-asia.ashx";

      var jpnssoUrl = "https://tehisgws2.us.tel.com/ActiveDirectory/userdetailnew-asia.ashx"; 
                      
      // var jpnssoUrl = "http://127.0.25.25:8765/auth/users/testjpn";

      var japan = 0;
        var usa = 0;
      var usaRequest = null;
      var japanRequest = null;

      var testSso = [{"Key":"200475","Value":[{"Key":"objectClass","Value":"System.Object[]"},{"Key":"cn","Value":"200475"},{"Key":"sn","Value":"Vashistat"},{"Key":"c","Value":"US"},{"Key":"l","Value":"Albany"},{"Key":"st","Value":"NY"},{"Key":"title","Value":"IT Specialist"},{"Key":"postalCode","Value":"12203"},{"Key":"physicalDeliveryOfficeName","Value":"Albany"},{"Key":"givenName","Value":"Atul"},{"Key":"distinguishedName","Value":"CN=200475,OU=US Contractors,DC=us,DC=tel,DC=com"},{"Key":"instanceType","Value":"4"},{"Key":"whenCreated","Value":"1/29/2020 5:18:09 PM"},{"Key":"whenChanged","Value":"3/13/2020 10:58:29 AM"},{"Key":"displayName","Value":"TTCA RD Vashistat, Atul"},{"Key":"uSNCreated","Value":"System.__ComObject"},{"Key":"info","Value":"Contractor"},{"Key":"memberOf","Value":"System.Object[]"},{"Key":"uSNChanged","Value":"System.__ComObject"},{"Key":"department","Value":"Technical Support"},{"Key":"company","Value":"TTCA"},{"Key":"proxyAddresses","Value":"System.Object[]"},{"Key":"streetAddress","Value":"NanoFab 300 South 255 Fuller Road, STE 214"},{"Key":"nTSecurityDescriptor","Value":"System.__ComObject"},{"Key":"garbageCollPeriod","Value":"1209600"},{"Key":"targetAddress","Value":"SMTP:200475@corp4.mail.onmicrosoft.com"},{"Key":"extensionAttribute3","Value":"Contractor"},{"Key":"extensionAttribute4","Value":"0012300"},{"Key":"extensionAttribute5","Value":"3400"},{"Key":"extensionAttribute11","Value":"1234567890"},{"Key":"mailNickname","Value":"200475"},{"Key":"protocolSettings","Value":"RemotePowerShell§1"},{"Key":"internetEncoding","Value":"1310720"},{"Key":"extensionAttribute14","Value":"Technical Support"},{"Key":"name","Value":"200475"},{"Key":"objectGUID","Value":"System.Byte[]"},{"Key":"userAccountControl","Value":"512"},{"Key":"badPwdCount","Value":"0"},{"Key":"codePage","Value":"0"},{"Key":"countryCode","Value":"0"},{"Key":"badPasswordTime","Value":"System.__ComObject"},{"Key":"lastLogoff","Value":"System.__ComObject"},{"Key":"lastLogon","Value":"System.__ComObject"},{"Key":"pwdLastSet","Value":"System.__ComObject"},{"Key":"primaryGroupID","Value":"513"},{"Key":"objectSid","Value":"System.Byte[]"},{"Key":"accountExpires","Value":"System.__ComObject"},{"Key":"logonCount","Value":"0"},{"Key":"sAMAccountName","Value":"200475"},{"Key":"division","Value":"9988"},{"Key":"sAMAccountType","Value":"805306368"},{"Key":"showInAddressBook","Value":"System.Object[]"},{"Key":"legacyExchangeDN","Value":"/o=TEL/ou=External (FYDIBOHF25SPDLT)/cn=Recipients/cn=ede18d61367241b7992889c660177aba-200475"},{"Key":"userPrincipalName","Value":"testsso@teqmavens.com"},{"Key":"objectCategory","Value":"CN=Person,CN=Schema,CN=Configuration,DC=tel,DC=com"},{"Key":"dSCorePropagationData","Value":"1/1/1601 12:00:00 AM"},{"Key":"lastLogonTimestamp","Value":"System.__ComObject"},{"Key":"mail","Value":"admin@teqmavens.com"},{"Key":"manager","Value":"CN=950505,OU=US Users,DC=us,DC=tel,DC=com"},{"Key":"msRTCSIP-PrimaryUserAddress","Value":"sip:admin@teqmavens.com"},{"Key":"msRTCSIP-UserEnabled","Value":"True"},{"Key":"msRTCSIP-PrimaryHomeServer","Value":"CN=Lc Services,CN=Microsoft,CN=3:7,CN=Pools,CN=RTC Service,CN=Microsoft,CN=System,DC=tel,DC=com"},{"Key":"msRTCSIP-FederationEnabled","Value":"True"},{"Key":"msRTCSIP-InternetAccessEnabled","Value":"True"},{"Key":"msRTCSIP-OptionFlags","Value":"257"},{"Key":"msExchUserAccountControl","Value":"0"},{"Key":"msExchPoliciesExcluded","Value":"{26491cfc-9e50-4857-861b-0cb8df22b5d7}"},{"Key":"msExchUMDtmfMap","Value":"System.Object[]"},{"Key":"msExchMDBRulesQuota","Value":"64"},{"Key":"msExchRecipientDisplayType","Value":"-2147483642"},{"Key":"msExchVersion","Value":"System.__ComObject"},{"Key":"msExchRecipientTypeDetails","Value":"System.__ComObject"},{"Key":"msExchUMEnabledFlags2","Value":"-1"},{"Key":"msExchModerationFlags","Value":"6"},{"Key":"msExchTransportRecipientSettingsFlags","Value":"0"},{"Key":"msExchProvisioningFlags","Value":"0"},{"Key":"msExchArchiveQuota","Value":"System.__ComObject"},{"Key":"msExchArchiveWarnQuota","Value":"System.__ComObject"},{"Key":"msExchDumpsterQuota","Value":"31457280"},{"Key":"msExchDumpsterWarningQuota","Value":"20971520"},{"Key":"msRTCSIP-DeploymentLocator","Value":"SRV:"},{"Key":"msExchAddressBookFlags","Value":"1"},{"Key":"msRTCSIP-UserRoutingGroupId","Value":"System.Byte[]"},{"Key":"msExchCalendarLoggingQuota","Value":"6291456"},{"Key":"msExchMailboxAuditLogAgeLimit","Value":"7776000"},{"Key":"msExchMailboxAuditEnable","Value":"False"},{"Key":"msExchBypassAudit","Value":"False"},{"Key":"msExchRemoteRecipientType","Value":"System.__ComObject"},{"Key":"msExchUserHoldPolicies","Value":"98E9BABD09A04bcf8455A58C2AA74182730"},{"Key":"msRTCSIP-UserPolicies","Value":"0=1064882428"},{"Key":"msExchRecipientSoftDeletedStatus","Value":"0"}]}];
      //var testSso = {'Key':'200475','Value':[{'Key':'objectClass','Value':'System.Object[]'},{'Key':'cn','Value':'200475'},{'Key':'sn','Value':'Vashistat'},{'Key':'c','Value':'US'},{'Key':'l','Value':'Albany'},{'Key':'st','Value':'NY'},{'Key':'title','Value':'IT Specialist'},{'Key':'postalCode','Value':'12203'},{'Key':'physicalDeliveryOfficeName','Value':'Albany'},{'Key':'givenName','Value':'Atul'},{'Key':'distinguishedName','Value':'CN=200475,OU=US Contractors,DC=us,DC=tel,DC=com'},{'Key':'instanceType','Value':'4'},{'Key':'whenCreated','Value':'1/29/2020 5:18:09 PM'},{'Key':'whenChanged','Value':'1/18/2022 2:09:59 AM'},{'Key':'displayName','Value':'TTCA RD Vashistat, Atul'},{'Key':'uSNCreated','Value':'System.__ComObject'},{'Key':'info','Value':'Contractor'},{'Key':'memberOf','Value':'System.Object[]'},{'Key':'uSNChanged','Value':'System.__ComObject'},{'Key':'co','Value':'United States'},{'Key':'department','Value':'Technical Support'},{'Key':'company','Value':'TTCA'},{'Key':'proxyAddresses','Value':'System.Object[]'},{'Key':'streetAddress','Value':'NanoFab 300 South 255 Fuller Road, STE 214'},{'Key':'nTSecurityDescriptor','Value':'System.__ComObject'},{'Key':'garbageCollPeriod','Value':'1209600'},{'Key':'targetAddress','Value':'SMTP:200475@corp4.mail.onmicrosoft.com'},{'Key':'extensionAttribute3','Value':'Contractor'},{'Key':'extensionAttribute4','Value':'0012300'},{'Key':'extensionAttribute5','Value':'3400'},{'Key':'mailNickname','Value':'200475'},{'Key':'protocolSettings','Value':'RemotePowerShell§1'},{'Key':'internetEncoding','Value':'1310720'},{'Key':'extensionAttribute14','Value':'Technical Support'},{'Key':'name','Value':'200475'},{'Key':'objectGUID','Value':'System.Byte[]'},{'Key':'userAccountControl','Value':'512'},{'Key':'badPwdCount','Value':'0'},{'Key':'codePage','Value':'0'},{'Key':'countryCode','Value':'0'},{'Key':'badPasswordTime','Value':'System.__ComObject'},{'Key':'lastLogoff','Value':'System.__ComObject'},{'Key':'lastLogon','Value':'System.__ComObject'},{'Key':'pwdLastSet','Value':'System.__ComObject'},{'Key':'primaryGroupID','Value':'513'},{'Key':'objectSid','Value':'System.Byte[]'},{'Key':'accountExpires','Value':'System.__ComObject'},{'Key':'logonCount','Value':'85'},{'Key':'sAMAccountName','Value':'200475'},{'Key':'division','Value':'9988'},{'Key':'sAMAccountType','Value':'805306368'},{'Key':'showInAddressBook','Value':'System.Object[]'},{'Key':'legacyExchangeDN','Value':'/o=TEL/ou=External (FYDIBOHF25SPDLT)/cn=Recipients/cn=ede18d61367241b7992889c660177aba-200475'},{'Key':'userPrincipalName','Value':'atul.x.vashistat@us.tel.com'},{'Key':'objectCategory','Value':'CN=Person,CN=Schema,CN=Configuration,DC=tel,DC=com'},{'Key':'dSCorePropagationData','Value':'System.Object[]'},{'Key':'lastLogonTimestamp','Value':'System.__ComObject'},{'Key':'msDS-ExternalDirectoryObjectId','Value':'User_1798faae-6aef-45c5-a66c-c2e362595864'},{'Key':'mail','Value':'atul.x.vashistat@us.tel.com'},{'Key':'manager','Value':'CN=950505,OU=US Users,DC=us,DC=tel,DC=com'},{'Key':'msRTCSIP-PrimaryUserAddress','Value':'sip:atul.x.vashistat@us.tel.com'},{'Key':'msRTCSIP-UserEnabled','Value':'True'},{'Key':'msRTCSIP-PrimaryHomeServer','Value':'CN=Lc Services,CN=Microsoft,CN=3:7,CN=Pools,CN=RTC Service,CN=Microsoft,CN=System,DC=tel,DC=com'},{'Key':'msRTCSIP-FederationEnabled','Value':'True'},{'Key':'msRTCSIP-InternetAccessEnabled','Value':'True'},{'Key':'msRTCSIP-OptionFlags','Value':'4353'},{'Key':'msExchUserAccountControl','Value':'0'},{'Key':'msExchPoliciesExcluded','Value':'{26491cfc-9e50-4857-861b-0cb8df22b5d7}'},{'Key':'msExchUMDtmfMap','Value':'System.Object[]'},{'Key':'msExchMDBRulesQuota','Value':'64'},{'Key':'msExchRecipientDisplayType','Value':'-2147483642'},{'Key':'msExchVersion','Value':'System.__ComObject'},{'Key':'msExchRecipientTypeDetails','Value':'System.__ComObject'},{'Key':'msExchUMEnabledFlags2','Value':'-1'},{'Key':'msExchModerationFlags','Value':'6'},{'Key':'msExchTransportRecipientSettingsFlags','Value':'0'},{'Key':'msExchProvisioningFlags','Value':'0'},{'Key':'msExchArchiveQuota','Value':'System.__ComObject'},{'Key':'msExchArchiveWarnQuota','Value':'System.__ComObject'},{'Key':'msExchDumpsterQuota','Value':'31457280'},{'Key':'msExchDumpsterWarningQuota','Value':'20971520'},{'Key':'msRTCSIP-DeploymentLocator','Value':'sipfed.online.lync.com'},{'Key':'msExchAddressBookFlags','Value':'1'},{'Key':'msExchCalendarLoggingQuota','Value':'6291456'},{'Key':'msExchMailboxAuditLogAgeLimit','Value':'7776000'},{'Key':'msExchMailboxAuditEnable','Value':'False'},{'Key':'msExchBypassAudit','Value':'False'},{'Key':'msExchRemoteRecipientType','Value':'System.__ComObject'},{'Key':'msExchUserHoldPolicies','Value':'98E9BABD09A04bcf8455A58C2AA74182730'},{'Key':'msExchRecipientSoftDeletedStatus','Value':'0'}]};

      var testEmp = [{"Key":"950505","Value":[{"Key":"objectClass","Value":"System.Object[]"},{"Key":"cn","Value":"950505"},{"Key":"sn","Value":"Maekawa"},{"Key":"c","Value":"US"},{"Key":"l","Value":"Albany"},{"Key":"st","Value":"NY"},{"Key":"title","Value":"Dir, Process Integration"},{"Key":"postalCode","Value":"12203"},{"Key":"physicalDeliveryOfficeName","Value":"Albany"},{"Key":"telephoneNumber","Value":"+1-518-292-4257"},{"Key":"facsimileTelephoneNumber","Value":"+1-518-292-4300"},{"Key":"givenName","Value":"Kaoru"},{"Key":"distinguishedName","Value":"CN=950505,OU=US Users,DC=us,DC=tel,DC=com"},{"Key":"instanceType","Value":"4"},{"Key":"whenCreated","Value":"5/21/2007 2:39:08 PM"},{"Key":"whenChanged","Value":"6/5/2020 2:39:01 PM"},{"Key":"displayName","Value":"TTCA RD Maekawa, Kaoru"},{"Key":"otherTelephone","Value":"4257"},{"Key":"uSNCreated","Value":"System.__ComObject"},{"Key":"info","Value":"Employee"},{"Key":"memberOf","Value":"System.Object[]"},{"Key":"uSNChanged","Value":"System.__ComObject"},{"Key":"co","Value":"United States"},{"Key":"department","Value":"Technical Support"},{"Key":"company","Value":"TTCA"},{"Key":"proxyAddresses","Value":"System.Object[]"},{"Key":"publicDelegates","Value":"CN=128437,OU=US Users,DC=us,DC=tel,DC=com"},{"Key":"streetAddress","Value":"NanoFab 300 South 255 Fuller Road, STE 214"},{"Key":"nTSecurityDescriptor","Value":"System.__ComObject"},{"Key":"garbageCollPeriod","Value":"0"},{"Key":"targetAddress","Value":"SMTP:950505@corp4.mail.onmicrosoft.com"},{"Key":"extensionAttribute3","Value":"Employee"},{"Key":"extensionAttribute4","Value":"0012300"},{"Key":"extensionAttribute5","Value":"3400"},{"Key":"extensionAttribute11","Value":"1234567890"},{"Key":"directReports","Value":"System.Object[]"},{"Key":"mailNickname","Value":"950505"},{"Key":"protocolSettings","Value":"System.Object[]"},{"Key":"extensionAttribute14","Value":"Technical Support"},{"Key":"name","Value":"950505"},{"Key":"objectGUID","Value":"System.Byte[]"},{"Key":"userAccountControl","Value":"512"},{"Key":"badPwdCount","Value":"0"},{"Key":"codePage","Value":"0"},{"Key":"countryCode","Value":"840"},{"Key":"badPasswordTime","Value":"System.__ComObject"},{"Key":"lastLogon","Value":"System.__ComObject"},{"Key":"logonHours","Value":"System.Byte[]"},{"Key":"pwdLastSet","Value":"System.__ComObject"},{"Key":"primaryGroupID","Value":"513"},{"Key":"objectSid","Value":"System.Byte[]"},{"Key":"accountExpires","Value":"System.__ComObject"},{"Key":"logonCount","Value":"9285"},{"Key":"sAMAccountName","Value":"950505"},{"Key":"division","Value":"9988"},{"Key":"sAMAccountType","Value":"805306368"},{"Key":"showInAddressBook","Value":"System.Object[]"},{"Key":"legacyExchangeDN","Value":"/o=TEL/ou=External (FYDIBOHF25SPDLT)/cn=Recipients/cn=312cf3b87217421dbf122c21752fbb2e"},{"Key":"userPrincipalName","Value":"kaoru.maekawa@us.tel.com"},{"Key":"lockoutTime","Value":"System.__ComObject"},{"Key":"otherIpPhone","Value":"83-4257"},{"Key":"objectCategory","Value":"CN=Person,CN=Schema,CN=Configuration,DC=tel,DC=com"},{"Key":"dSCorePropagationData","Value":"System.Object[]"},{"Key":"lastLogonTimestamp","Value":"System.__ComObject"},{"Key":"textEncodedORAddress","Value":"X400:C=US;A= ;P=TEL;O=BOSTON;S=Maekawa;G=Kaoru;"},{"Key":"mail","Value":"kaoru.maekawa@us.tel.com"},{"Key":"manager","Value":"CN=081223,OU=US Users,DC=us,DC=tel,DC=com"},{"Key":"mobile","Value":"+1-518-391-3425"},{"Key":"thumbnailPhoto","Value":"System.Byte[]"},{"Key":"msRTCSIP-PrimaryUserAddress","Value":"sip:kaoru.maekawa@us.tel.com"},{"Key":"msRTCSIP-UserEnabled","Value":"True"},{"Key":"msRTCSIP-PrimaryHomeServer","Value":"CN=Lc Services,CN=Microsoft,CN=3:7,CN=Pools,CN=RTC Service,CN=Microsoft,CN=System,DC=tel,DC=com"},{"Key":"msRTCSIP-FederationEnabled","Value":"True"},{"Key":"msRTCSIP-InternetAccessEnabled","Value":"True"},{"Key":"msRTCSIP-ArchivingEnabled","Value":"0"},{"Key":"msRTCSIP-OptionFlags","Value":"4353"},{"Key":"msExchALObjectVersion","Value":"94"},{"Key":"msExchUserAccountControl","Value":"0"},{"Key":"msExchMailboxGuid","Value":"System.Byte[]"},{"Key":"msExchPoliciesExcluded","Value":"{26491CFC-9E50-4857-861B-0CB8DF22B5D7}"},{"Key":"msExchUMDtmfMap","Value":"System.Object[]"},{"Key":"msExchRecipientDisplayType","Value":"-2147483642"},{"Key":"msExchVersion","Value":"System.__ComObject"},{"Key":"msExchRecipientTypeDetails","Value":"System.__ComObject"},{"Key":"msExchMobileMailboxFlags","Value":"1"},{"Key":"msExchBlockedSendersHash","Value":"System.Byte[]"},{"Key":"msExchTextMessagingState","Value":"System.Object[]"},{"Key":"msRTCSIP-DeploymentLocator","Value":"SRV:"},{"Key":"msRTCSIP-UserRoutingGroupId","Value":"System.Byte[]"},{"Key":"msExchWhenMailboxCreated","Value":"4/11/2013 4:39:21 AM"},{"Key":"msExchRemoteRecipientType","Value":"System.__ComObject"},{"Key":"msExchUserHoldPolicies","Value":"98E9BABD09A04bcf8455A58C2AA74182730"},{"Key":"msRTCSIP-UserPolicies","Value":"0=1064882428"}]}];
        //var data = [];
      function ssovalidate(data){      

        //const isEmpty = Object.keys(dataNew).length === 0;        
        //data.push(dataNew);
        //console.log(data);
        //console.log(testSso);        
        //if(data.length != 0){

        if(Object.keys(data).length !== 0){
            //console.log('hey');
            $.each(data, function(i2, v2){
            //console.log('hey1');
            //$.each(v1, function(i2, v2){
                //console.log('hey2');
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
                  }else if(v3.Key == "telephoneNumber"){
                    $('#phone').val(v3.Value);
                  }
                  //else if(v3.Key == "extensionAttribute5"){  // previous dept-code extensionAttribute5
                  else if(v3.Key == "extensionAttribute11"){
                    $('#dept-code').val(v3.Value);
                  }
                }); 
              }
            });
            //});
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
                //if(japan == 1){

                var site =  $('#siteid').val();        
                if(site == 2){
                  var managerurl = "https://tehisgws2.us.tel.com/ActiveDirectory/userdetailbykey-asia.ashx?filter=cn&value="+managerEmpId;
                } else {
                  var managerurl = "https://tehisgws2.us.tel.com/ActiveDirectory/userdetailbykey.ashx?filter=cn&value="+managerEmpId;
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
            //var site =  $('#siteid').val();
            //alert(site);
            //alert(japan +', '+ usa);
            //return false;
            if(japan == 0){
                $('#siteid').val(2);
                currentSsoUrl = jpnssoUrl;
                chkJapan(currentSsoUrl);
            } else if(usa == 0){
                $('#siteid').val(1);
                currentSsoUrl = ssourl;
                chkJapan(currentSsoUrl);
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
                    }
                    //else if(v3.Key == "extensionAttribute5"){ // previous dept-code extensionAttribute5
                    else if(v3.Key == "extensionAttribute11"){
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
          },
          error: function(_xhr, _textStatus, _errorThrown){
            // set_manager_data(testEmp);
            $('form#validate-user').submit(); // Only for live comment it for offline testing
            // console.log('error employee Data');
            // console.log(purl);
            // console.log(_xhr);
            // console.log(_textStatus);
            // console.log(_errorThrown);
            return false;
          }
        });

        return true;
      }

       

    function chkJapan(currentSsoUrl){
        
        //currentSsoUrl = jpnssoUrl;
        //if(country == 'US'){
        //    $('#siteid').val(2);
        //    currentSsoUrl = jpnssoUrl;
        //}else{
        //    $('#siteid').val(1);
        //    currentSsoUrl = ssourl;
        //}
        //var site =  $('#siteid').val();
        //alert(site);
        //alert(currentSsoUrl);
        //return false;
        getResponse(country,'Check Country 2nd, '+currentSsoUrl);
        var result = "";
        setTimeout(function(){
            // console.log('jpnhit');
          $.ajax({
            url: currentSsoUrl,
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
              // console.log(data);                
              //alert(data);
              //return false;
              // debugger;
              //result = data;
              getResponse(data,'Second Hit, '+currentSsoUrl);

              ssovalidate(data);
            },
            error: function(_xhr, _textStatus, _errorThrown){
                // debugger;
                //alert('japan error');
                var data = "error while ajax hit from japan";
                getResponse(_xhr,'Second Hit, '+currentSsoUrl);
                $('.loading').remove();
                // console.log('error');
                // console.log(_xhr);
                // console.log(_textStatus);
                // console.log(_errorThrown);
                $('form#validate-user').submit();
                return false;
            }
          });
        },5000);
      }
      function getResponse(data,site){
          var udata  = JSON.stringify(data); 
          //var udata  = data; 
          window.base_url = '<?= $this->Url->build('/', true); ?>';
          var locationpath = window.location.href;
          $.ajax({
              type: "post",
              async:false,
              url: base_url + "admin/users/saveResponseData/",
              data: "data="+udata + '&site=' + site + '&location=' + locationpath,
              success: function (data) {
                  // console.log(data);
              }
          });
      }
      setTimeout(function(){
        // console.log(country);        
        currentSsoUrl = ssourl;
        //country = 'US';
        if(country != 'US'){
            $(document).find('#siteid').val(2);
            currentSsoUrl = jpnssoUrl;
            japan = 1;            
        }else{
            // console.log('else part'); 
            currentSsoUrl = ssourl;
            usa = 1;
        }
        getResponse(country,'Check Country 1st, '+currentSsoUrl);
        //return false;
        //alert(currentSsoUrl);
        var result = "";
        usaRequest = $.ajax({
            url: currentSsoUrl,
            type: 'GET',
            dataType: 'jsonp',
            crossDomain : true,
            contentType: 'application/json',
            processData: false,
            data: '',
            success: function (data) {
                // console.log(data);
                //alert(data);
                //return false;
                //result = data.OldProperties;
                //console.log(result);
                ssovalidate(data);
                getResponse(data,'first hit, '+currentSsoUrl);
                return false;
            },
            error: function(_xhr, _textStatus, _errorThrown){
                $('.loading').remove();
                var data = 'error while ajax hit from us';
                getResponse(_xhr,'first hit, '+currentSsoUrl);
                // chkJapan(jpnssoUrl);
                // console.log('error');
                // console.log(_xhr);
                // console.log(_textStatus);
                // console.log('here i am');
                // console.log(_errorThrown);
                testSso = [];
                //ssovalidate(testSso);
                // debugger;
                //console.log("sso testing error");
                //alert("sso testing error");
                //return false;
                $('form#validate-user').submit();  //uncomment only for live not for offline
                return false;
            }
        });
      },1000);    
    });


</script>
