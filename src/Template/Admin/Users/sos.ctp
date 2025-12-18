<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
?>
<div class="login-box">

     
    <a href="#" class="logo-name login-logo"> <?php /*?><?= $this->Html->image('site-logo.png') ?><?php */?> 
        <!--img width="62"  src="<?php echo $this->Url->build('/', true); ?>img/admin-logo.svg" class="pull-left" alt="" /-->              
       <img width="100" src="<?php echo $this->Url->build('/', true); ?>img/admin-logo-text.png" class="text-logo" alt="">     </a>


    <div class="admin-title"> <h3><span></span> <?= $this->Custom->getLangSettings('COMMON_ADMIN_LOGIN',$langarray) ?> <span></span></h3>  </div>
      <div class="login_flash_msg">
        <?= $this->Flash->render() ?>
    </div> 
    <?= $this->Form->create('', ['class' => 'm-t']) ?>	
    <div class="form-group">
        <?= $this->Form->control('email', ['class' => 'form-control', 'placeholder' => $this->Custom->getLangSettings('COMMON_USER_ID',$langarray), 'label' => false, 'required' => true]) ?>
    </div>
    <div class="form-group">
        <?= $this->Form->control('password', ['class' => 'form-control', 'placeholder' => $this->Custom->getLangSettings('USER_FIELD_PASSWORD',$langarray), 'label' => false, 'required' => true]) ?>
    </div>

    <div class="checkbox m-r-xs">
        <?php //$this->Form->control('remember_me', ['id' => 'checkbox1', 'type' => 'checkbox', 'label' => true, 'required' => false]) ?>
        <!--label for="checkbox1">
           <?= $this->Custom->getLangSettings('COMMON_REMEMBER_ME',$langarray) ?> 
        </label-->
        
 <label for="checkbox1" class="custom-check">
            <input type="hidden" name="remember_me" value="0">
          <input type="checkbox" class="select_parameter" name="remember_me" id="checkbox1" value="1">
          <span></span>
           <?= $this->Custom->getLangSettings('COMMON_REMEMBER_ME',$langarray) ?> 
        </label>
        
    </div>

    <div class="form-group">
        <?php echo $this->Form->button($this->Custom->getLangSettings('COMMON_LOGIN',$langarray), ['class' => 'btn btn-primary block m-b','label' => false, 'type' => 'submit']); ?>

 </div>
 
  <div class="user-links">
		<?= $this->Html->link(__($this->Custom->getLangSettings('COMMON_FORGOT_PASSWORD',$langarray)), ['controller' => 'Users', 'action' => 'forgotPasswordEmail'], ['class' => 'forgot-pass']) ?>
        <?= $this->Html->link(__($this->Custom->getLangSettings('COMMON_NEW_USER_REGISTER',$langarray)), ['controller' => 'Users', 'action' => 'register'], ['class' => 'register-user']) ?>
        </div>


    <!--<a class="btn btn-sm btn-white btn-block" href="register.html">Create an account</a>-->
</form>

</div>
<script type="text/javascript">
    window.base_url = '<?= $this->Url->build('/', true); ?>';
</script>


<script>
    $(document).ready(function () { 
        $.ajax({
            url: "http://tehisgws2.us.tel.com/ActiveDirectory/userdetail.ashx",
            type: 'GET',
            dataType: 'jsonp',
            contentType: 'application/json',
            processData: false,
            data: '',
            success: function (data) {
                data = '[{"Key":"200475","Value":[{"Key":"objectClass","Value":"System.Object[]"},{"Key":"cn","Value":"200475"},{"Key":"sn","Value":"Vashistat"},{"Key":"c","Value":"US"},{"Key":"l","Value":"Albany"},{"Key":"st","Value":"NY"},{"Key":"title","Value":"IT Specialist"},{"Key":"postalCode","Value":"12203"},{"Key":"physicalDeliveryOfficeName","Value":"Albany"},{"Key":"givenName","Value":"Atul"},{"Key":"distinguishedName","Value":"CN=200475,OU=US Contractors,DC=us,DC=tel,DC=com"},{"Key":"instanceType","Value":"4"},{"Key":"whenCreated","Value":"1/29/2020 5:18:09 PM"},{"Key":"whenChanged","Value":"3/13/2020 10:58:29 AM"},{"Key":"displayName","Value":"TTCA RD Vashistat, Atul"},{"Key":"uSNCreated","Value":"System.__ComObject"},{"Key":"info","Value":"Contractor"},{"Key":"memberOf","Value":"System.Object[]"},{"Key":"uSNChanged","Value":"System.__ComObject"},{"Key":"department","Value":"Technical Support"},{"Key":"company","Value":"TTCA"},{"Key":"proxyAddresses","Value":"System.Object[]"},{"Key":"streetAddress","Value":"NanoFab 300 South 255 Fuller Road, STE 214"},{"Key":"nTSecurityDescriptor","Value":"System.__ComObject"},{"Key":"garbageCollPeriod","Value":"1209600"},{"Key":"targetAddress","Value":"SMTP:200475@corp4.mail.onmicrosoft.com"},{"Key":"extensionAttribute3","Value":"Contractor"},{"Key":"extensionAttribute4","Value":"0012300"},{"Key":"extensionAttribute5","Value":"3400"},{"Key":"mailNickname","Value":"200475"},{"Key":"protocolSettings","Value":"RemotePowerShell§1"},{"Key":"internetEncoding","Value":"1310720"},{"Key":"extensionAttribute14","Value":"Technical Support"},{"Key":"name","Value":"200475"},{"Key":"objectGUID","Value":"System.Byte[]"},{"Key":"userAccountControl","Value":"512"},{"Key":"badPwdCount","Value":"0"},{"Key":"codePage","Value":"0"},{"Key":"countryCode","Value":"0"},{"Key":"badPasswordTime","Value":"System.__ComObject"},{"Key":"lastLogoff","Value":"System.__ComObject"},{"Key":"lastLogon","Value":"System.__ComObject"},{"Key":"pwdLastSet","Value":"System.__ComObject"},{"Key":"primaryGroupID","Value":"513"},{"Key":"objectSid","Value":"System.Byte[]"},{"Key":"accountExpires","Value":"System.__ComObject"},{"Key":"logonCount","Value":"0"},{"Key":"sAMAccountName","Value":"200475"},{"Key":"division","Value":"9988"},{"Key":"sAMAccountType","Value":"805306368"},{"Key":"showInAddressBook","Value":"System.Object[]"},{"Key":"legacyExchangeDN","Value":"/o=TEL/ou=External (FYDIBOHF25SPDLT)/cn=Recipients/cn=ede18d61367241b7992889c660177aba-200475"},{"Key":"userPrincipalName","Value":"atul.x.vashistat@us.tel.com"},{"Key":"objectCategory","Value":"CN=Person,CN=Schema,CN=Configuration,DC=tel,DC=com"},{"Key":"dSCorePropagationData","Value":"1/1/1601 12:00:00 AM"},{"Key":"lastLogonTimestamp","Value":"System.__ComObject"},{"Key":"mail","Value":"atul.x.vashistat@us.tel.com"},{"Key":"manager","Value":"CN=950505,OU=US Users,DC=us,DC=tel,DC=com"},{"Key":"msRTCSIP-PrimaryUserAddress","Value":"sip:atul.x.vashistat@us.tel.com"},{"Key":"msRTCSIP-UserEnabled","Value":"True"},{"Key":"msRTCSIP-PrimaryHomeServer","Value":"CN=Lc Services,CN=Microsoft,CN=3:7,CN=Pools,CN=RTC Service,CN=Microsoft,CN=System,DC=tel,DC=com"},{"Key":"msRTCSIP-FederationEnabled","Value":"True"},{"Key":"msRTCSIP-InternetAccessEnabled","Value":"True"},{"Key":"msRTCSIP-OptionFlags","Value":"257"},{"Key":"msExchUserAccountControl","Value":"0"},{"Key":"msExchPoliciesExcluded","Value":"{26491cfc-9e50-4857-861b-0cb8df22b5d7}"},{"Key":"msExchUMDtmfMap","Value":"System.Object[]"},{"Key":"msExchMDBRulesQuota","Value":"64"},{"Key":"msExchRecipientDisplayType","Value":"-2147483642"},{"Key":"msExchVersion","Value":"System.__ComObject"},{"Key":"msExchRecipientTypeDetails","Value":"System.__ComObject"},{"Key":"msExchUMEnabledFlags2","Value":"-1"},{"Key":"msExchModerationFlags","Value":"6"},{"Key":"msExchTransportRecipientSettingsFlags","Value":"0"},{"Key":"msExchProvisioningFlags","Value":"0"},{"Key":"msExchArchiveQuota","Value":"System.__ComObject"},{"Key":"msExchArchiveWarnQuota","Value":"System.__ComObject"},{"Key":"msExchDumpsterQuota","Value":"31457280"},{"Key":"msExchDumpsterWarningQuota","Value":"20971520"},{"Key":"msRTCSIP-DeploymentLocator","Value":"SRV:"},{"Key":"msExchAddressBookFlags","Value":"1"},{"Key":"msRTCSIP-UserRoutingGroupId","Value":"System.Byte[]"},{"Key":"msExchCalendarLoggingQuota","Value":"6291456"},{"Key":"msExchMailboxAuditLogAgeLimit","Value":"7776000"},{"Key":"msExchMailboxAuditEnable","Value":"False"},{"Key":"msExchBypassAudit","Value":"False"},{"Key":"msExchRemoteRecipientType","Value":"System.__ComObject"},{"Key":"msExchUserHoldPolicies","Value":"98E9BABD09A04bcf8455A58C2AA74182730"},{"Key":"msRTCSIP-UserPolicies","Value":"0=1064882428"},{"Key":"msExchRecipientSoftDeletedStatus","Value":"0"}]}]';
                console.log(JSON.stringify(data));
            },
            error: function(){
                data = '[{"Key":"200475","Value":[{"Key":"objectClass","Value":"System.Object[]"},{"Key":"cn","Value":"200475"},{"Key":"sn","Value":"Vashistat"},{"Key":"c","Value":"US"},{"Key":"l","Value":"Albany"},{"Key":"st","Value":"NY"},{"Key":"title","Value":"IT Specialist"},{"Key":"postalCode","Value":"12203"},{"Key":"physicalDeliveryOfficeName","Value":"Albany"},{"Key":"givenName","Value":"Atul"},{"Key":"distinguishedName","Value":"CN=200475,OU=US Contractors,DC=us,DC=tel,DC=com"},{"Key":"instanceType","Value":"4"},{"Key":"whenCreated","Value":"1/29/2020 5:18:09 PM"},{"Key":"whenChanged","Value":"3/13/2020 10:58:29 AM"},{"Key":"displayName","Value":"TTCA RD Vashistat, Atul"},{"Key":"uSNCreated","Value":"System.__ComObject"},{"Key":"info","Value":"Contractor"},{"Key":"memberOf","Value":"System.Object[]"},{"Key":"uSNChanged","Value":"System.__ComObject"},{"Key":"department","Value":"Technical Support"},{"Key":"company","Value":"TTCA"},{"Key":"proxyAddresses","Value":"System.Object[]"},{"Key":"streetAddress","Value":"NanoFab 300 South 255 Fuller Road, STE 214"},{"Key":"nTSecurityDescriptor","Value":"System.__ComObject"},{"Key":"garbageCollPeriod","Value":"1209600"},{"Key":"targetAddress","Value":"SMTP:200475@corp4.mail.onmicrosoft.com"},{"Key":"extensionAttribute3","Value":"Contractor"},{"Key":"extensionAttribute4","Value":"0012300"},{"Key":"extensionAttribute5","Value":"3400"},{"Key":"mailNickname","Value":"200475"},{"Key":"protocolSettings","Value":"RemotePowerShell§1"},{"Key":"internetEncoding","Value":"1310720"},{"Key":"extensionAttribute14","Value":"Technical Support"},{"Key":"name","Value":"200475"},{"Key":"objectGUID","Value":"System.Byte[]"},{"Key":"userAccountControl","Value":"512"},{"Key":"badPwdCount","Value":"0"},{"Key":"codePage","Value":"0"},{"Key":"countryCode","Value":"0"},{"Key":"badPasswordTime","Value":"System.__ComObject"},{"Key":"lastLogoff","Value":"System.__ComObject"},{"Key":"lastLogon","Value":"System.__ComObject"},{"Key":"pwdLastSet","Value":"System.__ComObject"},{"Key":"primaryGroupID","Value":"513"},{"Key":"objectSid","Value":"System.Byte[]"},{"Key":"accountExpires","Value":"System.__ComObject"},{"Key":"logonCount","Value":"0"},{"Key":"sAMAccountName","Value":"200475"},{"Key":"division","Value":"9988"},{"Key":"sAMAccountType","Value":"805306368"},{"Key":"showInAddressBook","Value":"System.Object[]"},{"Key":"legacyExchangeDN","Value":"/o=TEL/ou=External (FYDIBOHF25SPDLT)/cn=Recipients/cn=ede18d61367241b7992889c660177aba-200475"},{"Key":"userPrincipalName","Value":"atul.x.vashistat@us.tel.com"},{"Key":"objectCategory","Value":"CN=Person,CN=Schema,CN=Configuration,DC=tel,DC=com"},{"Key":"dSCorePropagationData","Value":"1/1/1601 12:00:00 AM"},{"Key":"lastLogonTimestamp","Value":"System.__ComObject"},{"Key":"mail","Value":"atul.x.vashistat@us.tel.com"},{"Key":"manager","Value":"CN=950505,OU=US Users,DC=us,DC=tel,DC=com"},{"Key":"msRTCSIP-PrimaryUserAddress","Value":"sip:atul.x.vashistat@us.tel.com"},{"Key":"msRTCSIP-UserEnabled","Value":"True"},{"Key":"msRTCSIP-PrimaryHomeServer","Value":"CN=Lc Services,CN=Microsoft,CN=3:7,CN=Pools,CN=RTC Service,CN=Microsoft,CN=System,DC=tel,DC=com"},{"Key":"msRTCSIP-FederationEnabled","Value":"True"},{"Key":"msRTCSIP-InternetAccessEnabled","Value":"True"},{"Key":"msRTCSIP-OptionFlags","Value":"257"},{"Key":"msExchUserAccountControl","Value":"0"},{"Key":"msExchPoliciesExcluded","Value":"{26491cfc-9e50-4857-861b-0cb8df22b5d7}"},{"Key":"msExchUMDtmfMap","Value":"System.Object[]"},{"Key":"msExchMDBRulesQuota","Value":"64"},{"Key":"msExchRecipientDisplayType","Value":"-2147483642"},{"Key":"msExchVersion","Value":"System.__ComObject"},{"Key":"msExchRecipientTypeDetails","Value":"System.__ComObject"},{"Key":"msExchUMEnabledFlags2","Value":"-1"},{"Key":"msExchModerationFlags","Value":"6"},{"Key":"msExchTransportRecipientSettingsFlags","Value":"0"},{"Key":"msExchProvisioningFlags","Value":"0"},{"Key":"msExchArchiveQuota","Value":"System.__ComObject"},{"Key":"msExchArchiveWarnQuota","Value":"System.__ComObject"},{"Key":"msExchDumpsterQuota","Value":"31457280"},{"Key":"msExchDumpsterWarningQuota","Value":"20971520"},{"Key":"msRTCSIP-DeploymentLocator","Value":"SRV:"},{"Key":"msExchAddressBookFlags","Value":"1"},{"Key":"msRTCSIP-UserRoutingGroupId","Value":"System.Byte[]"},{"Key":"msExchCalendarLoggingQuota","Value":"6291456"},{"Key":"msExchMailboxAuditLogAgeLimit","Value":"7776000"},{"Key":"msExchMailboxAuditEnable","Value":"False"},{"Key":"msExchBypassAudit","Value":"False"},{"Key":"msExchRemoteRecipientType","Value":"System.__ComObject"},{"Key":"msExchUserHoldPolicies","Value":"98E9BABD09A04bcf8455A58C2AA74182730"},{"Key":"msRTCSIP-UserPolicies","Value":"0=1064882428"},{"Key":"msExchRecipientSoftDeletedStatus","Value":"0"}]}]';
                //console.log(JSON.stringify(data));
                var obj = jQuery.parseJSON(data);
                //console.log(obj);
                var email = '';
                for (var key in obj) {
                    if (obj.hasOwnProperty(key)) {
                        var valss = obj[key];
//                        $.each( valss, function( index, value ){
//                            console.log(value);
//                        });
//                      for (var key in val) {
//                          
//                      }
                        //console.log(valss);
                        var userData = valss[Object.keys(valss)[1]];
                        //console.log(userData);
                        $.each( userData, function( index, value ){
                            //console.log(value);
                            var userEmail = value[Object.keys(value)[0]];
                            if(userEmail == "msRTCSIP-PrimaryUserAddress"){
                                email = value[Object.keys(value)[1]];
                                return false;
                            }
                            //console.log(userData);
                        });
                        
                        console.log('<?= $this->Url->build('/', true); ?>admin/users/login');
                        window.location.href = '<?= $this->Url->build('/', true); ?>admin/users/login?email='+email;
                        //window.location.href('<?php echo $this->Html->link(array('controller' => 'Users', 'action' => 'login')); ?>');
                        //location.reload('/users/login/');
                        console.log(email);
                        //var userData = userData[Object.keys(userData)[1]];
                        //console.log(userData);
                    }
                }
              console.log("Cannot get data");
            }
        });
        
        $(document).on('click', '.change_language', function (e) {
            e.preventDefault();
            var language = $(this).attr("data-attr");
            $.ajax({
                type: "post",
                url: base_url + "admin/users/language",
                data: 'lang=' + language,
                success: function (data) {
                    if(data != "")
                    {
                      location.reload();  
                    }
                }
            });  
        });
    });
</script>





