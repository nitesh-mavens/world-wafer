<?php

namespace App\Controller\Component;
use Cake\Routing\Router;
use Cake\Core\Configure;
use Cake\Controller\Component;
use Cake\ORM\TableRegistry;
use Cake\Mailer\Email;
use Cake\Network\Http\Client;


class CustomComponent extends Component {
   public $components = array(
        'Cookie'
    );
    
    public function langtextSettings($strs , $settextlanguage){
        $input = fopen(ROOT.'/language_settings.csv', 'r');  //open for reading 
        //pr($strs); pr($settextlanguage); die;
        while( false !== ( $data = fgetcsv($input) ) )

        {  //read each line as an array
            if(isset($data[1])){
                if ($data[1] == $strs) 
                {

                    $help_eng = (!empty($data[4])) ? '<div class="help-tip"><p>'.$data[4].'</p></div>' : "";
                    $help_japp = (!empty($data[5]))  ? '<div class="help-tip"><p>'.$data[5].'</p></div>' : "";
               }
            }
        }
        //close both files
        fclose( $input );
        if($settextlanguage == 'lang_eng')
        {
             $langvals = $help_eng;
        }
        else
        {
            $langvals = $help_japp;
        }
        return $langvals;
    }
   
    function getTransportSiteData($order_history, $default_order_site,$order_details, $order_current_site_id,$status_of_current_site_id,$order_status,$is_transport_order,$opt,$sites,$order_transport_level,$requestorId,$outsite_japan_allowed_site,$has_process_qual) {
            $statusList = $opt;
            $transport_to = "";
            $transport_to_id = 0;
            $transport_to_site_level = 0;
            $order_history_site_id = [];
            $tiaSite = Configure::read('tia_site_id');
            $japan_id = Configure::read('japan_id');
            $japan_site = Configure::read('japan_site');
            $businessUnits = TableRegistry::get('BusinessUnits');
            $userlogin = $this->request->session()->read('Auth.User');
            $businessUnitId = $userlogin['business_unit'];
            $sites1 = $businessUnits->find()->select(['Sites.id'])->contain(['Sites'])->where(['BusinessUnits.id' => $businessUnitId])->hydrate(false)->first();
            $selectedSitesUser =  $sites1['site']['id']; 


            foreach($order_history as $order_history_data){
                $order_history_site_id[] = $order_history_data['current_site_id'];
            }
            $transport_levels = [];
            $transport_levels[0]['site_id'] = $default_order_site;
            $transport_levels[0]['site_level'] = 0;
            //$transport_levels[] = $default_order_site;
            $keys = array_column($order_details, 'id');
            array_multisort($keys, SORT_ASC, $order_details);
              $o=0;
              $has_recipe = 0;
            $lastTransportSite = $this->getTransportSite($order_details,$order_current_site_id);
            $requestorSite = $this->getRequestorSite($requestorId);
            $lastTransportSite = ($lastTransportSite) ? $lastTransportSite : 0;
            $isOutsiteJapan = $this->checkIsOutsiteJapan($lastTransportSite);
            $key = (in_array($requestorSite, $japan_id)) ? array_search($requestorSite, $japan_id) : array_search($lastTransportSite, $japan_id);
            foreach($order_details as $k=>$order_detail){
                 
                if(!empty($order_detail['order_site_id'])){
                $o++;
                $next_index = $k+1;
                $has_receipe = 0;
                if(isset($order_details[$next_index]['order_recipe_type']) && $order_details[$next_index]['order_recipe_type'] ==0) {
                    $has_receipe = 1;
                }

                $transport_levels[] = ['site_id'=>$order_detail['order_site_id'],'site_level'=>$o,'has_receipe'=>$has_receipe];
                }
                $last_row = end($order_details); 


                // if(!empty($order_detail['order_site_id'])){
                //     $transport_levels[] = $order_detail['order_site_id'];
                //     if(!in_array($order_detail['order_site_id'],$order_history_site_id)){
                //         $transport_to = $order_detail['site']['site_name'];
                //         $transport_to_id = $order_detail['site']['id'];
                //         break;
                //     }else{
                //         if($lastTransportSite != $order_current_site_id) {
                //         $transport_to = $order_detail['site']['site_name'];
                //         $transport_to_id = $order_detail['site']['id'];
                //         }
                //         else {
                //             $transport_to = $sites[$default_order_site];
                //             $transport_to_id = $default_order_site;
                //         }
                //     }
                // }
            }

            foreach ($transport_levels as $kk => $vv) {
            if($order_transport_level == $vv['site_level']) {
                if($kk < count($transport_levels)-1) {
                    $transport_to_id = $transport_levels[$kk+1]['site_id'];
                    $transport_to_site_level = $transport_levels[$kk+1]['site_level'];
                    $transport_to = $sites[$transport_to_id];
                    $has_recipe =  isset($transport_levels[$kk]['has_receipe'])?$transport_levels[$kk]['has_receipe']:0;
                    
                }
                }
            }
            
            $status_name = $order_status;
            $order_status = $order_status;
            $orderStatus = $order_status;
            
            if($is_transport_order==1 ){
                $status_name = $order_status." ( ".$sites[$default_order_site]." )";
                $sitename = $sites[$default_order_site];
                $opt = $this->multiSiteStatuses($opt,$sitename,$transport_to,$has_process_qual);
                $jkey  = array_keys($japan_site);
                if(!empty($order_current_site_id)){
                    if($order_transport_level == (count($transport_levels)-1)) {
                         if(!in_array($lastTransportSite,$japan_id)) { 
                            $transport_to = "transport_complete";
                            $transport_to_id = 0;
                            // chahat - multisite work
                             /* if($lastTransportSite != $default_order_site) {
                                $transport_to_id = $default_order_site;
                                $transport_to = $sites[$transport_to_id];
                                $transport_to_site_level = -2;  // if last site is not default site id
                             }
                             else {
                                $transport_to = "transport_complete";
                                $transport_to_id = 0;
                             }*/
                        }
                        else {
                            //if(in_array($requestorSite,$japan_id)) {
                            if($isOutsiteJapan == 1) { // check if the site of requestor is outside japan or not
                            $transport_to = "transport_complete";
                            $transport_to_id = 0;
                            }
                            else {
                                if(in_array($requestorSite,$japan_id)) { 
                                $transport_to = "transport_complete";
                                $transport_to_id = 0;
                                }
                                else {
                                if(empty($last_row['order_site_id'])){ 
                                    $has_recipe = 1;
                                }
                                $transport_to = $outsite_japan_allowed_site['site_name'];
                                $transport_to_id = $outsite_japan_allowed_site['id'];
                                $transport_to_site_level = -1; // when last site is tia and need to move to CRD
                                }
                                
                            }
                        }
                    }
                    if($order_transport_level < 0) {
                        $transport_to = "transport_complete";
                        $transport_to_id = 0;
                        $lastTransportSite = $outsite_japan_allowed_site['id'];
                    }
                    $current_site_id = $order_current_site_id;
                    $status_name = $status_of_current_site_id." ( ".$sites[$current_site_id]." )";
                    $order_status = $status_of_current_site_id;
                    $sitename = $sites[$current_site_id];
                    $opt = $this->multiSiteChildStatuses($sitename,$transport_to,$orderStatus,$statusList,$has_recipe);
                }   
                
            }
            $data = ['transport_to' => $transport_to,
                    'opt' => $opt,
                    'transport_to_id' => $transport_to_id,
                    'lastTransportSite' => $lastTransportSite,
                    'transport_levels' => $transport_levels,
                    'order_status' => $order_status,
                    'status_name' => $status_name,
                    'order_history_site_id' => $order_history_site_id,
                    'transport_levels' => $transport_levels,
                    'transport_to_site_level' => $transport_to_site_level];
            return $data;
        }
    
    function getTransportSite($orderDetailArray,$currentSiteId){
        $keys = array_column($orderDetailArray, 'id');
        $transportSites = array();
        array_multisort($keys, SORT_ASC, $orderDetailArray);
        foreach($orderDetailArray as $kk => $vv) {
            if($vv['order_recipe_type'] == 1) {
                $transportSites[] =  $vv['order_site_id'];
            }
        }
        $lastTransportSite = end($transportSites);
        return $lastTransportSite;
    }
    
    function checkIsOutsiteJapan($id) {
        //$businessUnits = TableRegistry::get('BusinessUnits');
        //$userlogin = $this->request->session()->read('Auth.User');
        //$businessUnitId = $userlogin['business_unit'];
        //$check = $businessUnits->find()->select(['is_outside_japan'])->where(['BusinessUnits.id' => $businessUnitId])->hydrate(false)->first();
        $sites = TableRegistry::get('Sites');
        $check = $sites->find()->select(['is_outside_japan_shipping'])->where(['Sites.id' => $id])->hydrate(false)->first();
         if($check['is_outside_japan_shipping'] == 1) {
            return 1;
        }
        else {
           return 0; 
        }
    }
    
    function multiSiteStatuses($opt,$sitename,$transport_to="",$has_process_qual){
        //echo "<pre>"; print_r($opt);
        $multisite_initial_statuses =  ($has_process_qual == 0) ? Configure::read('multisite_initial_statuses') : Configure::read('multisite_initial_statuses_wse') ;
        $transport_shipping_after =  Configure::read('transport_shipping_after');
        $transport_shipping =  Configure::read('transport_shipping');
        foreach($opt as $key=>$value){
            //$multiSiteStatuses[$key] = $value;
            if(in_array($key,$multisite_initial_statuses)){
                $sitename1 = $sitename!=''?" ( ".$sitename." )":'';
                $multiSiteStatuses[$key] = $value. $sitename1;
            }
            if($key==$transport_shipping_after){
                $multiSiteStatuses['transport_shipping'] = $transport_shipping." ( ".$transport_to." )";
            }
            
        }
         //echo "<pre>"; print_r($multiSiteStatuses); exit;
        return $multiSiteStatuses;
    }
    
    function multiSiteChildStatuses($sitename,$transport_to="",$orderStatus, $statusList,$has_recipe = null ){
        $opt = [];
      //  echo $orderStatus; exit;
        $orderTransportStatus = TableRegistry::get('OrderTransportStatus');
        $statuses = $orderTransportStatus->find()->where(['status_for_site'=>0])->hydrate(false)->toArray();
        foreach($statuses as $key=>$status){
            $opt[$status['status']] = $status['status_name'];
        }
        $multisite_initial_statuses =  Configure::read('multisite_initial_statuses');
        $transport_shipping_after =  Configure::read('transport_shipping_after');
        $transport_shipping =  Configure::read('transport_shipping');
        $multisite_end_statuses = Configure::read('multisite_end_statuses');
        $exclude_status_for_no_recipe = Configure::read('exclude_status_for_no_recipe');
        $status_all = Configure::read('status_all');
        foreach($opt as $key=>$value){
            $sitename1 = $sitename!=''?" ( ".$sitename." )":'';
            $multiSiteStatuses[$key] = $value.$sitename1;
            /** if status is at intermedite transport site */
            if($transport_to != "transport_complete") {
                if($key=='transport_shipping'){
                    $multiSiteStatuses['transport_shipping'] = $transport_shipping." ( ".$transport_to." )";
                }
            }
        }
        /** if order status is reached to last transport site */
        if($transport_to == "transport_complete") {
            /** if last transported is not default site and status is one of the (multisite end statuses) then show normal status list*/
            /*if($orderStatus != 'transport_shipping') {
                $multiSiteStatuses = $statusList;
            }
            else {
                $multiSiteStatuses = $statusList;
                // unset($multiSiteStatuses['transport_shipping']);
                //  foreach($multisite_end_statuses as $vv){
                //     $status_name = $status_all[$vv];
                //     $multiSiteStatuses[$vv] = $status_name;
                //   }
            }*/
            if(in_array($orderStatus,$multisite_end_statuses)) {
                foreach($multisite_end_statuses as $vv){
                $status_name = $status_all[$vv];
                $multiSiteStatus[$vv] = $status_name;
                $multiSiteStatuses = $multiSiteStatus;
                }
            }
        }
        if($has_recipe == 0) {
            foreach($exclude_status_for_no_recipe as $val) {
                if(isset($multiSiteStatuses[$val])) {
                    unset($multiSiteStatuses[$val]);
                }
            }
            
        }
        //echo $has_recipe;
        //print_r($multiSiteStatuses); exit;
        return $multiSiteStatuses;
    }
    
    public function langSettings($str , $setlanguage){
        $input = fopen(ROOT.'/language_settings.csv', 'r');  //open for reading
        while( false !== ( $data = fgetcsv($input) ) ){  //read each line as an array
            //pr($data);    
            if(isset($data[1])){
               if ($data[1] == $str) {
                    $engval = $data[2];
                    $japval = $data[3];
               } 
            }
            
        }
        //close both files
        fclose( $input );
        if($setlanguage == 'lang_eng'){
            $langval = $engval;
        }else{
            $langval = $japval;
        }
        return $langval;
    }
   
    Public function getUserBrowser(){
        
        $arr_browsers = ["Opera", "Edg", "Chrome", "Safari", "Firefox", "MSIE", "Trident"];
 
        $agent = $_SERVER['HTTP_USER_AGENT'];

        $user_browser = '';
        foreach ($arr_browsers as $browser) {
            if (strpos($agent, $browser) !== false) {
                $user_browser = $browser;
                break;
            }   
        }

        switch ($user_browser) {
            case 'MSIE':
                $user_browser = 'Internet Explorer';
                break;

            case 'Trident':
                $user_browser = 'Internet Explorer';
                break;

            case 'Edg':
                $user_browser = 'Microsoft Edge';
                break;
        }
        return $user_browser;
        //echo "You are using ".$user_browser." browser";
//        die(); 
//        echo $this->request->env('HTTP_USER_AGENT');
//        echo "<br>";
//        echo $u_agent = $_SERVER['HTTP_USER_AGENT'];
//        echo "<br>";
//        $data = $this->request->addDetector(
//            'chrome',
//            ['env' => 'HTTP_USER_AGENT', 'pattern' => '/Chrome/i']
//        );
//        pr($data);
//        $ub = '';
//        if(preg_match('/MSIE/i',$u_agent))
//        {
//            $ub = "ie";
//        }
//        else {
//            $ub = "unable to detect";
//        }
//        elseif(preg_match('/Firefox/i',$u_agent))
//        {
//            $ub = "firefox";
//        }
//        elseif(preg_match('/Safari/i',$u_agent))
//        {
//            $ub = "safari";
//        }
//        elseif(preg_match('/Chrome/i',$u_agent))
//        {
//            $ub = "chrome";
//        }
//        elseif(preg_match('/Flock/i',$u_agent))
//        {
//            $ub = "flock";
//        }
//        elseif(preg_match('/Opera/i',$u_agent))
//        {
//            $ub = "opera";
//        }

        // return $ub;
    }
   
    public function generateRandomString($length = 10) {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        return $randomString;
    }
    
    function old_request_ids($data){
        $html = '';
        if(!is_null($data) && trim($data)!=''){
            $data_array = explode(',',trim($data));
            $data_array = array_reverse($data_array);
            $row_count = count($data_array);
            $div_height = 25+($row_count*21);
            $txt = '';
            foreach($data_array as $k=>$v){
                $txt .= '&bull; '.$v.'<br>';
            }
             
            $html .= '<a class="" style="margin-left:0px; float:none!important" data-toggle="popover" data-placement="auto" data-container="body" data-trigger="hover" data-title="Previous Request IDs" data-html="true" data-content="'.$txt.'">';
            $html .= '<i class="fa fa-usb  fa-rotate-270 text-info"></i>';            
            $html .= '</a>';
         } 
         return $html;
    }
    
    public function changeStatusPermission($id)
    {
        $orderdetails = TableRegistry::get('OrderDetails');
        $recipes = TableRegistry::get('Recipes');
        $order_detail = $orderdetails->find()->where(['order_id' => $id])->hydrate(false)->toArray();
        $permission = 0; // 0 can change the status
        if(!empty($order_detail))
        {
            foreach($order_detail as $order)
            {
                if($order['recipe_id'] == 0  && $order['order_recipe_type'] == 0)
                {
                    $permission = 1;
                }
                if($order['recipe_id'] != 0)
                {
                    $recipe_detail = $recipes->get(['id' => $order['recipe_id']]);
                    if($recipe_detail->status == 3)
                    {
                         $permission = 1;
                    }
                }
                
            }
        }
        return $permission;

    }
    
    function getRequestorSite($requestorId) {
        $users = TableRegistry::get('Users');
        $businessUnits = TableRegistry::get('BusinessUnits');

        $user_detail = $users->get(['id' => $requestorId]);
        $businessUnitId = $user_detail->business_unit;
        $sites = $businessUnits->find()->select(['Sites.id'])->contain(['Sites'])->where(['BusinessUnits.id' => $businessUnitId])->hydrate(false)->first();
        return $sites['site']['id']; 
    }
    public function modify($str) {
        return ucwords(str_replace("_", " ", $str));
    }
    
    public function organizations()
    {
        $this->loadModel('BusinessUnits');
        $bu_abbr = $this->BusinessUnits->find('list',['keyField' => 'id','valueField'=>'name'])->where(['BusinessUnits.status'=>0])->order(['BusinessUnits.name' => 'asc']);          
        return $bu_abbr->toArray(); 
    }
    public function get_next($array, $key) {
       $currentKey = key($array);
       while ($currentKey !== null && $currentKey != $key) {
           next($array);
           $currentKey = key($array);
       }
       next($array);
       return key($array);
    }
    public function sendEmail_old($template,$to,$variables,$subject,$attachment = null,$orderid = null,$upload = null,$cc = null)
    {
        
        $variables['test_emails'] = '';
        if(!empty($to) && is_array($to)){
            foreach($to as $k=>$mails){
                if($mails == "admin@teqmavens.com"){
                    unset($to[$k]);
                }
            }  
        }
        $to = $this->checkAlterEmails($to);        
        $to = array_unique($to);
        $site_url = Configure::read('site_url');
        $test_site_url =  Configure::read('test_site_url');
        $sw_url =  Configure::read('sw_url');
        if(in_array($site_url,$test_site_url)){
            $subject =  'Test : '.$subject;  //test server
        }
        // if(in_array($site_url,$sw_url)){
        //     $to = array('dnitesh@teqmavens.com');
        //     $subject =  'Test : '.$subject;  //test server
        // }
        if($cc == null){
            $cc = array();  
        }
       //$cc = array();
        if(in_array($template, Configure::read('cc_contain'))){
            //$cc = array('dnitesh@teqmavens.com','david.rosenthal@us.tel.com');
             //$cc[] = 'david.rosenthal@us.tel.com';
             $cc[] = 'WaferService@us.tel.com';
        }
        //$to = array('dnitesh@teqmavens.com','david.rosenthal@us.tel.com');
        //$to = array('tqmnitesh@gmail.com');
        //$cc[] = '';
        try{
        $email = new Email('default');
        $attachment_name = ($upload != null) ? $upload : 'Order'.$orderid.'.pdf';
        $email->from([ Configure::read('email.from_email') => Configure::read('email.from_title')])
        ->template($template)
        ->to($to)
        ->cc($cc)
        ->emailFormat('html')
        ->viewVars($variables)
        ->subject($subject);
        if(!empty($attachment) && file_exists($attachment)){
         $email->attachments([
                $attachment_name => [
                'file' => $attachment,
                ]              
                ]);
        }
        $email->send();
        if($email)
        {
            return true;
        }
        else
        {
            return false;
        }
        }catch (\Exception $e) {
            return $e;
        }
    }

    public function getParamValueData($id) {
        $ParamValues = TableRegistry::get('ProcessParameterValues');
        $param_vals = $ParamValues->get($id);
        //print_r($syno_vals); exit;
            return $param_vals;
    }
    public function getParamValueNames($ids){
        $names = array();
        foreach($ids as $id) {
            $ParamValues = TableRegistry::get('ProcessParameterValues');
            $param_vals = $ParamValues->get($id);
            array_push($names,$param_vals['parameter_value']);
        }
        return $names;
    }
    public function sendEmail($template,$to,$variables,$subject,$attachment = null,$orderid = null,$upload = null,$cc = null)
    {
        if(!empty($to) && is_array($to)){
            foreach($to as $k=>$mails){
                if($mails == "admin@teqmavens.com"){
                    unset($to[$k]);
                }
            }  
        }        
        $site_url = Configure::read('site_url');
        $test_site_url =  Configure::read('test_site_url');
        $variables['test_emails'] = '';
        //$to = array();
        //$to = 'dnitesh@teqmavens.com,gsachin@teqmavens.com';
        $to = $this->checkAlterEmails($to);        
        $to = array_unique($to);
        //  if($site_url == $test_site_url){
        if(in_array($site_url,$test_site_url)){
            $subject =  'Test : '.$subject;  //test server
            $this->TestServerEmails = TableRegistry::get('test_server_emails');            
            $AllowedEmailsData = $this->TestServerEmails->find()->hydrate(false)->first();
            $AllowedEmails = (isset($AllowedEmailsData['email']))?explode(',',$AllowedEmailsData['email']):[];
            $toEmails = (is_array($to))?$to:explode(',',$to);
            $actualEmails = implode(',',$toEmails);
            if($cc != null) {
                $cc_mail =  implode(',',$cc);
                $actualEmails = $actualEmails.','. $cc_mail;
            }
          //  $to = [];
            $to = array();  
            //$to = array('david.rosenthal@us.tel.com');  
            //$to = array('tqmnitesh@gmail.com');  
            if(!empty($AllowedEmails))
            {
                foreach($AllowedEmails as $allowedEmail){
                    //if(in_array($allowedEmail,$toEmails)){
                        array_push($to,$allowedEmail);
                    //}
                }  
            }
            $to = array_unique($to);
        //   print_r($to); die();
        /*    foreach($toEmails as $toEml){
                if(in_array($toEml,$AllowedEmails)){
                    array_push($to,$toEml);
                }
            } */
           // $variables['test_emails'] = 'This email supposed to be sent on following email addresses.<br><b>'.str_replace(',',', ',$AllowedEmailsData['email']).'</b>'; 
           $variables['test_emails'] = 'Live server distribution would be :<br><b>'.str_replace(',',', ',$actualEmails).'</b>'; 
                    
        }
        //$to = array('dnitesh@teqmavens.com');
        //echo "<pre>"; print_r($to); exit;
        if(!empty($to)){
            if($cc == null){
                $cc = array();  
            }
            $cc = array(); // comment for live
            if(in_array($template, Configure::read('cc_contain'))){
                //$cc = array('dnitesh@teqmavens.com','david.rosenthal@us.tel.com');
                //$cc[] = 'david.rosenthal@us.tel.com';                
            }
          //  $to = array('dnitesh@teqmavens.com','sgurpreet@teqmavens.com');
            //$to = $this->checkAlterEmails($to);
            //echo "<pre>"; print_r($to); exit;
            if($site_url == 'http://localhost/world-wafer/' || $site_url =='http://127.0.0.1:8080/'){
                $all_emails = [];
                $all_emails_cc = [];
                if(is_array($to) && !empty($to)){
                    foreach($to as $k=>$mails){
                        
                        if(strpos($mails, '@teqmavens.com') !== false){
                            $all_emails[] = $to[$k];  
                            }else{
                            unset($to[$k]);
                        }
                    }  
                }
                if(is_array($cc) && !empty($cc)){
                    foreach($cc as $k=>$mails){
                        
                        if(strpos($mails, '@teqmavens.com') !== false){
                            $all_emails_cc[] = $cc[$k];  
                            }else{
                            unset($cc[$k]);
                        }
                    }  
                }
                $to = $all_emails;
                $cc = $all_emails_cc;
            }
            try{
            $email = new Email('default');
            //$to = array('dnitesh@teqmavens.com','sgurpreet@teqmavens.com');
            $email->from([ Configure::read('email.from_email') => Configure::read('email.from_title')])
            ->template($template)
            ->to($to)
            ->cc($cc)
            ->emailFormat('html')
            ->viewVars($variables)
            ->subject($subject);

            $attachemntMulitple = [];
            if(is_array($attachment)){
                foreach ($attachment as $key => $attachment_value) {
                    if(!empty($attachment_value) && file_exists($attachment_value)){

                        $attachment_name = 'Order'.$orderid.'-Attachemnt-'.$key.'.pdf';
                       
                        $attachemntMulitple[$attachment_name] = [
                                    'file' => $attachment_value,
                                ];
                    }
                }
                $email->attachments($attachemntMulitple);
            }else{
                $attachment_name = ($upload != null) ? $upload : 'Order'.$orderid.'.pdf';    
                if(!empty($attachment) && file_exists($attachment[0])){
                    $email->attachments([
                            $attachment_name => [
                            'file' => $attachment[0],
                            ]     
                        ]);
                }
            }
            $email->send();
            if($email)
            {
                return true;
            }
            else
            {
                return false;
            }
            }catch (\Exception $e) {
                return $e;
            }
        }else{
            return false;
        }
      
          
    }

    public function checkAlterEmails($to){
        if($to && !empty($to)) {
            $to = (is_array($to))?$to:explode(',',$to);
            $this->Users = TableRegistry::get('users');
           // $this->loadModel('Users');
            foreach($to as $k=>$emails){
                if($emails){
                    $userDetails = $this->Users->find()->where(['email' => $emails,'status'=>0])->hydrate(false)->first();
                    if($userDetails){
                        /** new alternate email work */
                        if($userDetails['send_email_on'] == 1 && $userDetails['alternate_email']){
                            unset($to[$k]);
                            $to[$k] = $userDetails['alternate_email'];
                        }
                        if($userDetails['send_email_on'] == 2 && $userDetails['alternate_email']){
                            array_push($to,$userDetails['alternate_email']);
                        }
                        /** // new alternate email work */
                        //    print_r($userDetails);
                        // if($userDetails['alternate_email_check'] == 1 && $userDetails['alternate_email']){
                        //     unset($to[$k]);
                        //     $to[$k] = $userDetails['alternate_email'];
                        // }
                        // if($userDetails['alternate_email_check'] != 1 && $userDetails['alternate_email']){
                        // array_push($to,$userDetails['alternate_email']);
                        // }
                    }
                }
            }
        }        
        return $to;
    } 
    function search_value($array, $field)
    {
        //$data;
        $res = false;
        foreach ($array as $data)
        {
            if ($data['parameter_value'] == $field) {
                //$i++;
                $res = true;
            }
                return $res;
        }
    }
    function week_between_two_dates($date1, $date2) { 
                //echo $date1; echo "<br>"; echo $date2;
                $from =  date("Y-m-d", strtotime($date1));
                $to = date("Y-m-d", strtotime($date2));
                $first = new \DateTime($from);
                $second = new \DateTime($to);
                // $newDate = DateTime::createFromFormat("l dS F Y", $from);
                $newDate = $first->format('d/m/Y'); // for example
                $newDate1 = $second->format('d/m/Y'); // for example
                // echo $newDate; exit;
               // $second = DateTime::format('m/d/Y', $date2);
                  if($date1 > $date2) {
                    return $this->week_between_two_dates($date2, $date1); 
                  } 
                 return floor($first->diff($second)->days/7); 
                // $dt1 = '1/1/2014'; 
                // $dt2 = '12/31/2014';
             }
    function getWeekRanges($start, $end)
    {
        $timeStart = strtotime($start);
        $timeEnd = strtotime($end);
        $out = [];
        $milestones[] = $timeStart;
        $timeEndWeek = strtotime('next Monday', $timeStart);
        while ($timeEndWeek < $timeEnd) {
            $milestones[] = $timeEndWeek;
            $timeEndWeek = strtotime('+1 week', $timeEndWeek);
        }
        $milestones[] = $timeEnd;
        $count = count($milestones);
        for ($i = 1; $i < $count; $i++) {
            if ($i == $count - 1) {
                $out[] = [
                    'start' => $milestones[$i - 1],
                    'end' => $milestones[$i]
                ];
            } else {
                $out[] = [
                    'start' => $milestones[$i - 1],
                    'end' => $milestones[$i] - 1
                ];
            }
        }
        return $out;
    }
    //--date difference between two dates-->
    function dateDifference($from, $to)
    {  
            
            /*$datetime1 = new \DateTime($to);
            $datetime2 = new \DateTime($from);
            $dt = $datetime1->diff($datetime2);

            if ($dt->y > 0)
            {
                $number = $dt->y;
                $unit = "year";
            }
            else if ($dt->m > 0)
            {
                $number = $dt->m;
                $unit = "month";
            }   
            else if ($dt->d > 0)
            {
                $number = $dt->d;
                $unit = "day";
            }
            else if ($dt->h > 0)
            {
                $number = $dt->h;
                $unit = "hour";
            }
            else if ($dt->i > 0)
            {
                $number = $dt->i;
                $unit = "minute";
            }
            else if ($dt->s > 0)
            {
                $number = $dt->s;
                $unit = "second";
            }

            $unit .= $number  > 1 ? "s" : "";
            $ret = $number." ".$unit." "."ago";
            
            return $ret;*/

        //pr($from);
        //pr($to);
        $now = new \DateTime();
        $then = new \DateTime($from);
        $days = $now->diff($then)->format('%a');
        $hours = $now->diff($then)->format('%h');
        $return = '';
        if($days != '0'){
            if($days > 1){
                $daysstring = ' Days ';
            }else{
                $daysstring = ' Day ';
            }
            $return .= $days.$daysstring; 
        }
        if($hours != '0'){
            if($hours > 1){
                $Hoursstring = ' Hours ';
            }else{
                $Hoursstring = ' Hour ';
            }
            $return .= $hours.$Hoursstring; 
        }
        return $return;
        //pr($diff);
        $from = strtotime($from);
        $to = strtotime($to); 
        $diff = abs($from - $to);
        //pr($diff);
        $day = $diff/(60*60*24); // in day
        $dayFix = floor($day);
        $dayPen = $day - $dayFix;
        if($dayPen > 0)
        {
            $hour = $dayPen*(24); // in hour (1 day = 24 hour)
            $hourFix = floor($hour);
            $hourPen = $hour - $hourFix;
            if($hourPen > 0)
            {
                $min = $hourPen*(60); // in hour (1 hour = 60 min)
                $minFix = floor($min);
                $minPen = $min - $minFix;
                if($minPen > 0)
                {
                    $sec = $minPen*(60); // in sec (1 min = 60 sec)
                    $secFix = floor($sec);
                }
            }
        }
        
        $str = "";
        /*if($dayFix > 0)
            $str.= $dayFix." day ";
        if($hourFix > 0)
            $str.= $hourFix." hour ";
        if($minFix > 0)
            $str.= $minFix." min ";
        if($secFix > 0)
            $str.= $secFix." sec ";*/
        
        if($dayFix > 0){
            $number = $dayFix;
            $unit = "day";
        }elseif($hourFix > 0){
            $number = $hourFix;
            $unit = "hour";
        }elseif($minFix > 0){
            $number = $minFix;
            $unit = "minute";
        }elseif($secFix > 0){
            $number = $secFix;
            $unit = "second";
        }

        $unit .= $number  > 1 ? "s" : "";
        $str = "More then   ".$number." ".$unit." "."ago";

        //return $str;

    }

        //--date difference between two dates-->
        function dateDifferenceGraph($from, $to)
        {  
            $from = strtotime($from);
            $to = strtotime($to); 
            $diff = abs($from - $to);
         //   print_r($diff); exit;
            $day = $diff/(60*60*24); // in day
            $dayFix = floor($day);
            $dayPen = $day - $dayFix;
            if($dayPen > 0)
            {
                $hour = $dayPen*(24); // in hour (1 day = 24 hour)
                $hourFix = floor($hour);
                $hourPen = $hour - $hourFix;
                if($hourPen > 0)
                {
                    $min = $hourPen*(60); // in hour (1 hour = 60 min)
                    $minFix = floor($min);
                    $minPen = $min - $minFix;
                    if($minPen > 0)
                    {
                        $sec = $minPen*(60); // in sec (1 min = 60 sec)
                        $secFix = floor($sec);
                    }
                }
            }
            
            $str = "";
            /*if($dayFix > 0)
                $str.= $dayFix." day ";
            if($hourFix > 0)
                $str.= $hourFix." hour ";
            if($minFix > 0)
                $str.= $minFix." min ";
            if($secFix > 0)
                $str.= $secFix." sec ";*/
            
            if($dayFix > 0){
                $number = $dayFix;
                $unit = "day";
            }elseif($hourFix > 0){
                $number = $hourFix;
                $unit = "hour";
            }elseif($minFix > 0){
                $number = $minFix;
                $unit = "minute";
            }elseif($secFix > 0){
                $number = $secFix;
                $unit = "second";
            }
    
            $unit .= $number  > 1 ? "s" : "";
            $str = "More then   ".$number." ".$unit." "."ago";
    
            return $number;
    
        }
    function dateViewToDb($date){
        $dateArr = explode('-',$date);
        return $dateArr[2].'-'.$dateArr[0].'-'.$dateArr[1];
    }

    public function get_user_permission() {
        $userlogin = $this->request->session()->read('Auth.User');
        $userid = $userlogin['id'];
        $userArray = array();
       // $this->loadModel('ChangePermission');
        $permission = TableRegistry::get('ChangePermission');
        $data = $permission->find()->where(['user_id'=>$userid])->hydrate(false)->first();
        if(!empty($data))
        {
            $userArray = $data;
        }
        return $userArray;

    }
    public function lineGraphData($orders,$search_requestdate_to,$ordersPrevYear,$search_requestdate_to_py,$transport = "",$type=null,$cron=""){
        $month_no = explode('-',$search_requestdate_to);
        $end_month_no = ltrim($month_no[1], "0");
        $end_year_no = $month_no[0];
        $month_no_py = explode('-',$search_requestdate_to_py);
        $end_month_no_py = ltrim($month_no_py[1], "0");
        $end_year_no_py = $month_no_py[0];
        $wafercount = 0;
        $wafercount_py = 0;
        $total_cost = 0;
        $total_cost_py = 0;
        $site = 1;
       // echo "<pre>"; print_r($ordersPrevYear); 
        if(!$transport) {
            foreach ($orders as $order){
               if($order['shipped_date']){
                    $parts = explode('-',$order['shipped_date']->i18nFormat('MM-dd-yyyy'));
                    $order['shipped_date'] = $parts[0] . '-' . $parts[1] . '-' . $parts[2];
                }
                $month = explode('-',$order['shipped_date']);
                $month_val = ltrim($month[0], "0");
                $year_val = $month[2];
                if($month_val ==  $end_month_no && $end_year_no == $year_val) {
                    $wafercount += $order['wafer_count'];
                    $cost = $this->getTotalCost($order);
                    $tcost = isset($cost[1]) ? $cost[1] : 0;
                    $total_cost += $tcost;
                }
            }
            foreach ($ordersPrevYear as $order_py){
                if($order_py['shipped_date']){
                     $parts = explode('-',$order_py['shipped_date']->i18nFormat('MM-dd-yyyy'));
                     $order_py['shipped_date'] = $parts[0] . '-' . $parts[1] . '-' . $parts[2];
                }
                $month_py = explode('-',$order_py['shipped_date']);
                $month_val_py = ltrim($month_py[0], "0");
                $year_val_py = $month_py[2];
                if($month_val_py ==  $end_month_no_py && $end_year_no_py == $year_val_py) {
                    $wafercount_py += $order_py['wafer_count'];
                    $cost_py = $this->getTotalCost($order_py);
                    $tcost_py = isset($cost_py[1]) ? $cost_py[1] : 0;
                    $total_cost_py += $tcost_py;
                }
            }
            $arrayData= array("no_of_wafer"=>array(
                $end_year_no=>($wafercount)?$wafercount:'',
                $end_year_no_py=>($wafercount_py)?$wafercount_py:''
            ),"total_cost" => array(
                $end_year_no=>($total_cost)?$total_cost:'',
                $end_year_no_py=>($total_cost_py)?$total_cost_py:''
            ));
         //   print_r($arrayData); 
        }
       
        else {
            //echo "j"; die();
            foreach ($orders as $order){
                $o = "site-". $order['site_id'];
                $recipe_array = array();
                $ship_array = array();
                $rec = 1;
                if(!empty($order['order_history'])) {
                    if($order['transport_level'] != 0) {
                        foreach($order['order_history'] as $kk=>$vv) {
                            $ship_array[] = date('m/d/Y', strtotime($vv['created']));
                        }
                        $order_details = $order['order_details'];
                        foreach($order_details as $k => $detail) {
                            if($rec <= $order['transport_level']) {
                                if($detail['order_recipe_type'] == 0){
                                    $recipe_array[$o][] = $detail;
                                }
                                else {
                                    $o = $rec."site-". $detail['order_site_id'];
                                    $rec++;
                                }
                            }
                            else {
                                if($order['status'] == "shipped" || $order['status'] == "order_received" ) {
                                    if($detail['order_recipe_type'] == 0){
                                    $recipe_array[$o][] = $detail;
                                    }
                                    else {
                                        $o = $rec."site-". $detail['order_site_id'];
                                        $rec++;
                                    }
                                }
                            }
                        }
                        $recipe_array = array_reverse($recipe_array);
                        $ship_array = array_reverse($ship_array);
                        $t = 0;
                        foreach($recipe_array as $kk => $vv) {
                            //echo "kkk" ; exit;
                            $siteVal = explode('-',$kk);
                            $val = $siteVal[1];
                            if($type == null || $type == "Nonbillback" || (isset($site) && $val == $site)){
                                if(isset($ship_array[$t])) {
                                    if(!is_null($ship_array[$t])){  
                                        $parts = explode('/',$ship_array[$t]);
                                        $newDate = $parts[0] . '-' . $parts[1] . '-' . $parts[2];
                                    }
                                    $month = explode('-',$newDate);
                                    $month_val = ltrim($month[0], "0");
                                    $year_val = $month[2];

                                    if($month_val ==  $end_month_no && $end_year_no == $year_val) {
                                         $counter = 1;
                                        $wafercount += $order['wafer_count'];
                                        $cost = $this->getTotalCost($order,$vv);
                                        $tcost = isset($cost[1]) ? $cost[1] : 0;
                                        $total_cost += $tcost;
                                    }
                                }
                            }
                            $t++;
                        }
                    }
                }
            }
            foreach ($ordersPrevYear as $order_py){
                $o = "site-". $order_py['site_id'];
                $recipe_array = array();
                $ship_array = array();
                $rec = 1;
                if(!empty($order_py['order_history'])) {
                    if($order_py['transport_level'] != 0) {
                        foreach($order_py['order_history'] as $kk=>$vv) {
                            $ship_array[] = date('m/d/Y', strtotime($vv['created']));
                        }
                        $order_details = $order_py['order_details'];
                        foreach($order_details as $k => $detail) {
                            if($rec <= $order_py['transport_level']) {
                                if($detail['order_recipe_type'] == 0){
                                    $recipe_array[$o][] = $detail;
                                }
                                else {
                                    $o = $rec."site-". $detail['order_site_id'];
                                    $rec++;
                                }
                            }
                            else {
                                if($order_py['status'] == "shipped" || $order_py['status'] == "order_received" ) {
                                    if($detail['order_recipe_type'] == 0){
                                    $recipe_array[$o][] = $detail;
                                    }
                                    else {
                                        $o = $rec."site-". $detail['order_site_id'];
                                        $rec++;
                                    }
                                }
                            }
                        }
                        $recipe_array = array_reverse($recipe_array);
                        $ship_array = array_reverse($ship_array);
                        $t = 0;
                        foreach($recipe_array as $kk => $vv) {
                            //echo "kkk" ; exit;
                            $siteVal = explode('-',$kk);
                            $val = $siteVal[1];
                            if($type == null || $type == "Nonbillback" || (isset($site) && $val == $site)){
                                if(isset($ship_array[$t])) {
                                    if(!is_null($ship_array[$t])){  
                                        $parts = explode('/',$ship_array[$t]);
                                        $newDate = $parts[0] . '-' . $parts[1] . '-' . $parts[2];
                                    }
                                    $month = explode('-',$newDate);
                                    $month_val = ltrim($month[0], "0");
                                    $year_val = $month[2];

                                    if($month_val ==  $end_month_no && $end_year_no == $year_val) {
                                        $counter = 1;
                                        $wafercount_py += $order_py['wafer_count'];
                                        $cost_py = $this->getTotalCost($order_py,$vv);
                                        $tcost_py = isset($cost_py[1]) ? $cost_py[1] : 0;
                                        $total_cost_py += $tcost_py;
                                    }
                                }
                            }
                            $t++;
                        }
                    }
                }
            }
            $arrayData= array("no_of_wafer"=>array(
                $end_year_no=>($wafercount)?$wafercount:'',
                $end_year_no_py=>($wafercount_py)?$wafercount_py:''
            ),"total_cost" => array(
                $end_year_no=>($total_cost)?$total_cost:'',
                $end_year_no_py=>($total_cost_py)?$total_cost_py:''
            ));
        }
        return  $arrayData;
  //  print_r($arrayData); exit;
    }
    function getTotalCost($order,$orderdata=null){
        $markupSite = Configure::read('markup_site_id');
        $discountSiteValue = Configure::read('discount_site_value');
        $wafer_cost_not_included_site_id = Configure::read('wafer_cost_not_included_site_id');
        $markupSiteValue = Configure::read('markup_site_value');
        $discount_included_site_id = Configure::read('discount_included_site_id');
        $wafer_count_discount_case = Configure::read('wafer_count_discount_case');
        $discountWaferCount = Configure::read('discount_wafer_count');
        $round_up_cost_included_site_id = Configure::read('round_up_cost_included_site_id');
        $round_down_cost_included_site_id = Configure::read('round_down_cost_included_site_id');
        $tiaSite = Configure::read('tia_site_id');
        $counter = 0;
        $Sites = TableRegistry::get('Sites');
        $site = 1;
        $sites = $Sites->find('list', ['keyField' => 'id', 'valueField' => 'site_name'])->where(['status'=>0])->hydrate(false)->toArray();
                
                $order_details = ($orderdata) ? $orderdata :  $order['order_details'];
                $site_id = ($site) ? $site : $order['site_id'];
                
                unset($order_wafer_cost);
                
                if($order['wafer_provided_by'] == 0){
                    $wafer_cost = "";
                    $total_wafer_cost = "";
                    $markup_wafer_cost = 0;
                }else{
                   $wafer_cost =  $order['wafer_cost'];
                   $total_wafer_cost = $order['wafer_cost']*$order['wafer_count'];
                  
                   $markup_wafer_cost = ($total_wafer_cost * $markupSiteValue[$order['site_id']])/100;
                   $markup_wafer_cost = number_format($markup_wafer_cost,2,".","");
                }
                $wafer_site_id = $order['wafer_provided_by'];
                $order_wafer_cost[$wafer_site_id] = $total_wafer_cost;
                
                $final = array(); $pre_cost = 0;

                foreach($order_details as $orderdetail){
                    $pre_cost =  $final[$orderdetail['site_id']]['totalProcesCost']??0;
                    if(in_array($orderdetail['site_id'],$wafer_cost_not_included_site_id)){
                        $pre_markup = $final[$orderdetail['site_id']]['mark_up']??0;
                    }else{
                        if($orderdetail['site_id'] == $wafer_site_id) {
                            $pre_markup = $final[$orderdetail['site_id']]['mark_up']??$markup_wafer_cost;
                        }
                        else {
                            $pre_markup = $final[$orderdetail['site_id']]['mark_up']??0; 
                        }
                       
                    }
                    /** commented as all tia recipes will get discount */
                    //if($orderdetail['enabled_slots'] >= $discountWaferCount && in_array($order['site_id'],$discount_included_site_id) && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                    if($orderdetail['enabled_slots'] >= $discountWaferCount && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                        $final[$orderdetail['site_id']]['totalProcesCost'] = ($pre_cost+($wafer_count_discount_case[$orderdetail['site_id']] * $orderdetail['tool_cost']));            
                        $final[$orderdetail['site_id']]['totalProcesCost'] = $pre_cost+(($wafer_count_discount_case[$orderdetail['site_id']] * $orderdetail['tool_cost']) * $discountSiteValue[$orderdetail['site_id']]/100);
                    } 
                    else{
                         $final[$orderdetail['site_id']]['totalProcesCost'] = ($pre_cost+$orderdetail['total_slots_cost']);
                    }
                    $final[$orderdetail['site_id']]['currency_symbol'] = $orderdetail['currency_symbol'];

                    if (in_array($orderdetail['site_id'], $markupSite)) {
                        if(in_array($orderdetail['site_id'],$wafer_cost_not_included_site_id)){
                            /** commented as all tia recipes will get discount */
                            //if($orderdetail['enabled_slots'] >= $discountWaferCount && in_array($order['site_id'],$discount_included_site_id) && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                            if($orderdetail['enabled_slots'] >= $discountWaferCount && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                                $final[$orderdetail['site_id']]['mark_up'] = $pre_markup+(((($wafer_count_discount_case[$orderdetail['site_id']] * $orderdetail['tool_cost']) * $discountSiteValue[$orderdetail['site_id']]/100) * $markupSiteValue[$orderdetail['site_id']])/100);
                            }else{
                                $final[$orderdetail['site_id']]['mark_up'] = $pre_markup+(($orderdetail['total_slots_cost'] * $markupSiteValue[$orderdetail['site_id']])/100);
                            }
                            //$final[$orderdetail['site_id']]['mark_up'] = (intval($pre_markup+(($orderdetail['total_slots_cost'] * 5)/100)));
                            
                        }else{
                            /** commented as all tia recipes will get discount */
                            //if($orderdetail['enabled_slots'] >= $discountWaferCount && in_array($order['site_id'],$discount_included_site_id) && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                            if($orderdetail['enabled_slots'] >= $discountWaferCount && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                                $result = ($pre_markup+(((($wafer_count_discount_case[$orderdetail['site_id']] * $orderdetail['tool_cost']) * $discountSiteValue[$orderdetail['site_id']]/100) * $markupSiteValue[$orderdetail['site_id']])/100));
                            }else{
                                $result = ($pre_markup+(($orderdetail['total_slots_cost'] * $markupSiteValue[$orderdetail['site_id']])/100));
                            }                            
                            //$result = number_format($result,2);
                            //if(is_float($result)){
                            //$result = number_format($result,2);
                            //}
                            $final[$orderdetail['site_id']]['mark_up'] = $result;
                        }
                    }else{
                        $final[$orderdetail['site_id']]['mark_up'] = 0;
                    }
                    $final[$orderdetail['site_id']]['tool_cost'] = $orderdetail['tool_cost'];
                }

        $i = 1; $total_process_cost = array(); $total_markup = array(); $total_cost = array();
        foreach ($final as  $k => $value) {
            
            if($i != 1){ 
                //$total_process_cost .=  ", ";  
            } 
                $total_process_cost[$k] = $value['totalProcesCost'];
                $total_cost[$k] = $value['totalProcesCost'];
                //if(in_array($k,$discount_included_site_id) && $discount == "yes"){
                //$total_cost[$k] = (($total_cost[$k] * $discount_included_site_value[$k] )/100);
                //$value['totalProcesCost'] =  $total_cost[$k];
                //$value['mark_up'] = (($total_cost[$k] * $markupSiteValue[$k]) /100);
                //}
            if($value['mark_up'] > 0){
                if($i != 1){
                    //$total_markup .=  ", "; 
                }
                if(!in_array($k,$wafer_cost_not_included_site_id)){
                    $total_markup[$k] = (in_array($k,$round_up_cost_included_site_id)) ? round($value['mark_up']) : (in_array($k,$round_down_cost_included_site_id) ? (int)$value['mark_up']:$value['mark_up']);
                    //$total_process_cost[$k] = $value['currency_symbol'].number_format($value['totalProcesCost'],2);
                }else{
                    $total_markup[$k] = (in_array($k,$round_up_cost_included_site_id)) ? round($value['mark_up']) : (int)$value['mark_up'];
                    //$total_markup[$k] = round($value['mark_up']);
                }
                //$total_markup[$k] = $value['currency_symbol'].$value['mark_up'];
                if(isset($total_cost[$k])){
                    if(in_array($k,$tiaSite) && $order['tia_markup_cost'] != 0) {
                        $total_cost[$k] =  $total_cost[$k] + $order['tia_markup_cost'];
                    }
                    else{
                    $total_cost[$k] = (in_array($k,$round_up_cost_included_site_id))? $total_cost[$k] + round($value['mark_up']) : (in_array($k,$round_down_cost_included_site_id) ? $total_cost[$k] + (int)$value['mark_up']:$total_cost[$k] + $value['mark_up']);
                    //$total_cost[$k] = in_array($k,$tiaSite) ? ((int)$total_cost[$k] + (int)$value['mark_up']) : ($total_cost[$k] + $value['mark_up']); 
                    // $total_cost[$k] = $total_cost[$k] + $value['mark_up'];
                    }
                }else{
                    $total_cost[$k] = $total_markup[$k];
                }
            }
            if(!in_array($k,$wafer_cost_not_included_site_id)){
                if($k == $wafer_site_id) {
                $total_cost[$k] += $total_wafer_cost;
                }
                //$total_process_cost[$k] = $value['totalProcesCost'];
                $total_process_cost[$k] = (in_array($k,$round_up_cost_included_site_id)) ? $value['totalProcesCost'] : (int)$value['totalProcesCost'];
            }else{
                $total_process_cost[$k] = (in_array($k,$round_up_cost_included_site_id)) ? $value['totalProcesCost'] : (int)$value['totalProcesCost'];
                //$total_process_cost[$k] = $value['totalProcesCost'];
            }
            $i++;
        }
        return $total_cost; exit;
    }
     public function graphData($orders,$search_requestdate_to,$wafercount_B,$stepcount_B,$wafercount_OP,$stepcount_OP,$wafercount_EP,$stepcount_EP,$wafercount_P,$stepcount_P,$transport = "",$type=null,$cron="",$site=null){
    //   echo "<pre>"; print_r($orders); exit;
        $month_no = explode('-',$search_requestdate_to);
        $end_month_no = ltrim($month_no[1], "0");
        $end_year_no = $month_no[0];
        if(!$transport) {
          // echo "<pre>"; print_r($orders); exit;
             
            foreach ($orders as $order){
               // exit;
               // get recipecount
                $recipeCount = $this->getRecipeCount($order['order_details']);
                //$recipeCount =  empty($order['recipecount']) ?  0 :  count($order['recipecount']);
                
                $lot_type = $this->getLotType($order);
                
                if(isset($order['shipped_date']) && !empty($order['shipped_date'])){
                    $parts = explode('-',$order['shipped_date']->i18nFormat('MM-dd-yyyy'));
                    $order['shipped_date'] = $parts[0] . '-' . $parts[1] . '-' . $parts[2];
                }
                $month = explode('-',$order['shipped_date']);
                $month_val = ltrim($month[0], "0");
                $year_val = $month[2];
                
                //   echo $search_requestdate_to;  echo "<br>";
                //   echo $order['shipped_date']; echo "<br>"; echo $end_month_no; echo "<br>";  //echo $end_year_no; echo "<br>"; echo $year_val; exit;
                //  echo $month_val; echo "<br>"; echo $end_month_no; echo "<br>";  echo $end_year_no; echo "<br>"; echo $year_val; echo "<br>"; echo "<hr>";
                if($month_val ==  $end_month_no && $end_year_no == $year_val) {
                
                    if($lot_type == "B") {
                        
                    //  $totalsteps_B = 0;
                        $wafercount_B += $order['wafer_count'];
                        //echo $wafercount_B.'--'.$order['request_id'].'--'.$order['wafer_count'].'<br>';
                        $stepcount_B += ($recipeCount*$order['wafer_count']);
                    } 
                    if($lot_type == "OP") {
                        $wafercount_OP += $order['wafer_count'];

                        $stepcount_OP +=  ($recipeCount*$order['wafer_count']);
                    } 
                    if($lot_type == "EP") {
                        $wafercount_EP += $order['wafer_count'];
                        $stepcount_EP += ($recipeCount*$order['wafer_count']);
                    } 
                    if($lot_type == "P") {
                        $wafercount_P += $order['wafer_count'];
                        $stepcount_P +=  ($recipeCount * $order['wafer_count']);
                    }  

                }
            }
            
            $arrayData= array("no_of_wafer"=>array(
                "B"=>($wafercount_B)?$wafercount_B:0,
                "EP"=>($wafercount_EP)?$wafercount_EP:0,
                "OP"=>($wafercount_OP)?$wafercount_OP:0,
                "P"=>($wafercount_P)?$wafercount_P:0
            ),"complexity" => array(
                "B"=>($stepcount_B)?($stepcount_B):0,
                "EP"=>($stepcount_EP)?($stepcount_EP):0,
                "OP"=>($stepcount_OP)?($stepcount_OP):0,
                "P"=>($stepcount_P)?($stepcount_P):0
            ));
        } else {
            //echo "j"; die();
            foreach ($orders as $order){
                //echo "<pre>"; print_r($orders); die();
                $o = "site-". $order['site_id'];
                $recipe_array = array();
                $ship_array = array();
                $rec = 1;
                if(!empty($order['order_history'])) {
                   // echo "yyy" ; exit;
                    if($order['transport_level'] != 0) {
                        foreach($order['order_history'] as $kk=>$vv) {
                            $ship_array[] = date('m/d/Y', strtotime($vv['created']));
                        }
                        $order_details = $order['order_details'];
                        foreach($order_details as $k => $detail) {
                            if($rec <= $order['transport_level']) {
                                if($detail['order_recipe_type'] == 0){
                                    $recipe_array[$o][] = $detail;
                                }
                                else {
                                    $o = $rec."site-". $detail['order_site_id'];
                                    $rec++;
                                }
                            }
                            else {
                                if($order['status'] == "shipped" || $order['status'] == "order_received" ) {
                                    if($detail['order_recipe_type'] == 0){
                                    $recipe_array[$o][] = $detail;
                                    }
                                    else {
                                        $o = $rec."site-". $detail['order_site_id'];
                                        $rec++;
                                    }
                                }
                            }
                        }
                        $recipe_array = array_reverse($recipe_array);
                        $ship_array = array_reverse($ship_array);
                        $t = 0;
                        foreach($recipe_array as $kk => $vv) {
                            //echo "kkk" ; exit;
                            $siteVal = explode('-',$kk);
                            $val = $siteVal[1];
                            //echo $site.'--'.$val;
                            //echo $order['request_id'];
                           
                            if($type == null || $type == "Nonbillback" || (isset($site) && $val == $site)){
                                //echo "here";
                               
                                if(isset($ship_array[$t])) {
                                //$this->Custom->exportReportData($excel2,$order,$type,$col,$vv,$val,$ship_array[$t]);
                                //$col++;
                                //$recipeCount =  ($vv) ? count($vv) : (empty($order['recipecount']) ?  0 :  count($order['recipecount']));
                                $recipeCount = $this->getRecipeCount($vv);
                                $lot_type =  $this->getLotType($order,$vv);
                               
                                if(!is_null($ship_array[$t])){  
                                    $parts = explode('/',$ship_array[$t]);
                                    $newDate = $parts[0] . '-' . $parts[1] . '-' . $parts[2];
                                }
                                // if($ship_array[$t]){
                                //     $date = str_replace('/', '-',$ship_array[$t]);
                                //     $newDate = date("m-d-Y", strtotime($date));
                                // }
                                
                                $month = explode('-',$newDate);
                                $month_val = ltrim($month[0], "0");
                                $year_val = $month[2];
                                
                                 if($month_val ==  $end_month_no && $end_year_no == $year_val) {
                                     //echo "ll"; exit;
                                    $counter = 1;
                                    if($lot_type == "B") {                                        
                                        //  $totalsteps_B = 0;                                        
                                        $wafercount_B += $order['wafer_count'];
                                        //echo $wafercount_B.'--'.$order['request_id'].'--'.$order['wafer_count'].'<br>';
                                        $stepcount_B += ($recipeCount*$order['wafer_count']);
                                    } 
                                    if($lot_type == "OP") {
                                        $wafercount_OP += $order['wafer_count'];
                    
                                        $stepcount_OP +=  ($recipeCount*$order['wafer_count']);
                                    } 
                                    if($lot_type == "EP") {
                                        $wafercount_EP += $order['wafer_count'];
                                        $stepcount_EP += ($recipeCount*$order['wafer_count']);
                                    } 
                                    if($lot_type == "P") {
                                        $wafercount_P += $order['wafer_count'];
                                        $stepcount_P +=  ($recipeCount * $order['wafer_count']);
                                    }  
                    
                                }
                            
                                }
                            }
                           
                          $t++;
                        }
                       
                        
                    }
                }
            }
            
            $arrayData= array("no_of_wafer"=>array(
                "B"=>($wafercount_B)?$wafercount_B:0,
                "EP"=>($wafercount_EP)?$wafercount_EP:0,
                "OP"=>($wafercount_OP)?$wafercount_OP:0,
                "P"=>($wafercount_P)?$wafercount_P:0
            ),"complexity" => array(
                "B"=>($stepcount_B)?($stepcount_B):0,
                "EP"=>($stepcount_EP)?($stepcount_EP):0,
                "OP"=>($stepcount_OP)?($stepcount_OP):0,
                "P"=>($stepcount_P)?($stepcount_P):0
            ));
        
                       
        }
     // print_r($arrayData); exit;
        return  $arrayData;
    }
    public function exportReportData($excel2,$order,$type,$col,$orderdata = null, $site = null,$date_array=null) {
       if(!is_null($date_array)){  
                $parts = explode('/',$date_array);
                $newDate = $parts[0] . '-' . $parts[1] . '-' . $parts[2];
        }
        $markupSite = Configure::read('markup_site_id');
        $excludeWaferCost = Configure::read('exclude_wafer_cost_from_total_cost');
        $discountSiteValue = Configure::read('discount_site_value');
        $wafer_cost_not_included_site_id = Configure::read('wafer_cost_not_included_site_id');
        $markupSiteValue = Configure::read('markup_site_value');
        $discount_included_site_id = Configure::read('discount_included_site_id');
        $wafer_count_discount_case = Configure::read('wafer_count_discount_case');
        $discountWaferCount = Configure::read('discount_wafer_count');
        $round_up_cost_included_site_id = Configure::read('round_up_cost_included_site_id');
        $round_down_cost_included_site_id = Configure::read('round_down_cost_included_site_id');
        $tiaSite = Configure::read('tia_site_id');
        $counter = 0;
        $Sites = TableRegistry::get('Sites');
        $Recipes = TableRegistry::get('Recipes');
        $RecipeParameters = TableRegistry::get('RecipeParameters');
        $RecipeParameterValues = TableRegistry::get('RecipeParameterValues');
        $sites = $Sites->find('list', ['keyField' => 'id', 'valueField' => 'site_name'])->where(['status'=>0])->hydrate(false)->toArray();
                
                $order_details = ($orderdata) ? $orderdata :  $order['order_details'];
                $site_id = ($site) ? $site : $order['site_id'];
                //$recipeCount =  ($orderdata) ? count($orderdata) : (empty($order['recipecount']) ?  0 :  count($order['recipecount']));
                //$recipeCount = 0;
                $count = 0;
                unset($order_wafer_cost);
                //$discount = (in_array($order['site_id'], $discount_included_site_id) &&  $order['wafer_count'] >= $discountWaferCount ) ? "yes":"no";
                if($order['shipped_date']){
                    $parts = explode('-',$order['shipped_date']->i18nFormat('MM-dd-yyyy'));
                    $order['shipped_date'] = $parts[0] . '-' . $parts[1] . '-' . $parts[2];
               }
               //echo $order['shipped_date']; exit;
                $bu = 'None';

                if($order['Bu'] && !empty($order['Bu'])){
                    $bu = $order['Bu']['name'];
                }
                if($order['wafer_provided_by'] == 0){
                    $wafer_cost = "";
                    $total_wafer_cost = "";
                    $markup_wafer_cost = 0;
                }else{
                   $wafer_cost =  $order['wafer_cost'];
                   $total_wafer_cost = $order['wafer_cost']*$order['wafer_count'];
                  
                   $markup_wafer_cost = ($total_wafer_cost * $markupSiteValue[$order['site_id']])/100;
                   $markup_wafer_cost = number_format($markup_wafer_cost,2,".","");
                }
                $wafer_site_id = $order['wafer_provided_by'];
                 $order_wafer_cost[$wafer_site_id] = $total_wafer_cost;
                //echo "<br>";
                //echo $wafer_cost.'<br>';
                //echo $total_wafer_cost.'<br>';
                //echo $markup_wafer_cost.'<br>';
                $final = array(); $pre_cost = 0;$hex_id = array();

                foreach($order_details as $orderdetail){

                    $hex_id[] = ($orderdetail['hex_id']) ? $orderdetail['hex_id'] : '';
                    $pre_cost =  $final[$orderdetail['site_id']]['totalProcesCost']??0;
                    if(in_array($orderdetail['site_id'],$wafer_cost_not_included_site_id)){
                        $pre_markup = $final[$orderdetail['site_id']]['mark_up']??0;
                    }else{
                        if($orderdetail['site_id'] == $wafer_site_id) {
                            $pre_markup = $final[$orderdetail['site_id']]['mark_up']??$markup_wafer_cost;
                        }
                        else {
                            $pre_markup = $final[$orderdetail['site_id']]['mark_up']??0; 
                        }
                       
                    }
                    $recipeid = $orderdetail['recipe_id'];
                    if(!empty($recipeid)){
                        $recipe = $Recipes->get($recipeid);
                        if($recipe->is_multilayer == 1) {
                            $recipeCount += $recipe->recipe_count;
                        }
                        else {
                            $recipeCount++;
                        }
                    }
                    //$recipeCount = $this->getRecipeCount($recipeid,$count);
                    /** commented as all tia recipes will get discount */
                    //if($orderdetail['enabled_slots'] >= $discountWaferCount && in_array($order['site_id'],$discount_included_site_id) && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                    if($orderdetail['enabled_slots'] >= $discountWaferCount && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                        $final[$orderdetail['site_id']]['totalProcesCost'] = ($pre_cost+($wafer_count_discount_case[$orderdetail['site_id']] * $orderdetail['tool_cost']));            
                        $final[$orderdetail['site_id']]['totalProcesCost'] = $pre_cost+(($wafer_count_discount_case[$orderdetail['site_id']] * $orderdetail['tool_cost']) * $discountSiteValue[$orderdetail['site_id']]/100);
                    } 
                    else{
                         $final[$orderdetail['site_id']]['totalProcesCost'] = ($pre_cost+$orderdetail['total_slots_cost']);
                    }
                    $final[$orderdetail['site_id']]['currency_symbol'] = $orderdetail['currency_symbol'];

                    if (in_array($orderdetail['site_id'], $markupSite)) {
                        if(in_array($orderdetail['site_id'],$wafer_cost_not_included_site_id)){
                            /** commented as all tia recipes will get discount */
                            //if($orderdetail['enabled_slots'] >= $discountWaferCount && in_array($order['site_id'],$discount_included_site_id) && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                            if($orderdetail['enabled_slots'] >= $discountWaferCount && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                                $final[$orderdetail['site_id']]['mark_up'] = $pre_markup+(((($wafer_count_discount_case[$orderdetail['site_id']] * $orderdetail['tool_cost']) * $discountSiteValue[$orderdetail['site_id']]/100) * $markupSiteValue[$orderdetail['site_id']])/100);
                            }else{
                                $final[$orderdetail['site_id']]['mark_up'] = $pre_markup+(($orderdetail['total_slots_cost'] * $markupSiteValue[$orderdetail['site_id']])/100);
                            }
                            //$final[$orderdetail['site_id']]['mark_up'] = (intval($pre_markup+(($orderdetail['total_slots_cost'] * 5)/100)));
                            
                        }else{
                            /** commented as all tia recipes will get discount */
                            //if($orderdetail['enabled_slots'] >= $discountWaferCount && in_array($order['site_id'],$discount_included_site_id) && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                            if($orderdetail['enabled_slots'] >= $discountWaferCount && array_key_exists($orderdetail['site_id'], $wafer_count_discount_case)){
                                $result = ($pre_markup+(((($wafer_count_discount_case[$orderdetail['site_id']] * $orderdetail['tool_cost']) * $discountSiteValue[$orderdetail['site_id']]/100) * $markupSiteValue[$orderdetail['site_id']])/100));
                            }else{
                                $result = ($pre_markup+(($orderdetail['total_slots_cost'] * $markupSiteValue[$orderdetail['site_id']])/100));
                            }                            
                            //$result = number_format($result,2);
                            //if(is_float($result)){
                            //$result = number_format($result,2);
                            //}
                            $final[$orderdetail['site_id']]['mark_up'] = $result;
                        }
                    }else{
                        $final[$orderdetail['site_id']]['mark_up'] = 0;
                    }
                    $final[$orderdetail['site_id']]['tool_cost'] = $orderdetail['tool_cost'];
                }

                $i = 1; $total_process_cost = array(); $total_markup = array(); $total_cost = array();
                foreach ($final as  $k => $value) {
                    
                    if($i != 1){ 
                        //$total_process_cost .=  ", ";  
                    } 
                        $total_process_cost[$k] = $value['totalProcesCost'];
                        $total_cost[$k] = $value['totalProcesCost'];
                        //if(in_array($k,$discount_included_site_id) && $discount == "yes"){
                        //$total_cost[$k] = (($total_cost[$k] * $discount_included_site_value[$k] )/100);
                        //$value['totalProcesCost'] =  $total_cost[$k];
                        //$value['mark_up'] = (($total_cost[$k] * $markupSiteValue[$k]) /100);
                        //}
                    if($value['mark_up'] > 0){
                        if($i != 1){
                            //$total_markup .=  ", "; 
                        }
                        if(!in_array($k,$wafer_cost_not_included_site_id)){
                            $total_markup[$k] = (in_array($k,$round_up_cost_included_site_id)) ? round($value['mark_up']) : (in_array($k,$round_down_cost_included_site_id) ? (int)$value['mark_up']:$value['mark_up']);
                            //$total_process_cost[$k] = $value['currency_symbol'].number_format($value['totalProcesCost'],2);
                        }else{
                            $total_markup[$k] = (in_array($k,$round_up_cost_included_site_id)) ? round($value['mark_up']) : (int)$value['mark_up'];
                          //$total_markup[$k] = round($value['mark_up']);
                        }
                        //$total_markup[$k] = $value['currency_symbol'].$value['mark_up'];
                        if(isset($total_cost[$k])){
                            if(in_array($k,$tiaSite) && $order['tia_markup_cost'] != 0) {
                                $total_cost[$k] =  $total_cost[$k] + $order['tia_markup_cost'];
                            }
                            else{
                            $total_cost[$k] = (in_array($k,$round_up_cost_included_site_id))? $total_cost[$k] + round($value['mark_up']) : (in_array($k,$round_down_cost_included_site_id) ? $total_cost[$k] + (int)$value['mark_up']:$total_cost[$k] + $value['mark_up']);
                            //$total_cost[$k] = in_array($k,$tiaSite) ? ((int)$total_cost[$k] + (int)$value['mark_up']) : ($total_cost[$k] + $value['mark_up']); 
                           // $total_cost[$k] = $total_cost[$k] + $value['mark_up'];
                            }
                        }else{
                            $total_cost[$k] = $total_markup[$k];
                        }
                    }
                    if(!in_array($k,$wafer_cost_not_included_site_id)){
                        if($k == $wafer_site_id) {
                        if(!in_array($k,$excludeWaferCost)){ 
                                $total_cost[$k] += $total_wafer_cost;
                            }
                        }
                        //$total_process_cost[$k] = $value['totalProcesCost'];
                        $total_process_cost[$k] = (in_array($k,$round_up_cost_included_site_id)) ? $value['totalProcesCost'] : (int)$value['totalProcesCost'];
                    }else{
                        $total_process_cost[$k] = (in_array($k,$round_up_cost_included_site_id)) ? $value['totalProcesCost'] : (int)$value['totalProcesCost'];
                        //$total_process_cost[$k] = $value['totalProcesCost'];
                    }
                    $i++;
                }
                //pr($hex_id);
                //Display Lot Type according to condition
                $lot_type = "";
                if(in_array("MTF501",$hex_id) || in_array("MTF501a",$hex_id)){
                    $lot_type = "OP";
                }
                else if(in_array("CGX01",$hex_id) || in_array("PNX01",$hex_id) || in_array("PXX01",$hex_id)){
                    $lot_type = "P";
                }
                else if(in_array("CTX11",$hex_id)){
                    $lot_type = "EP";
                }
                else{
                    $lot_type = "B";
                }
                //echo "-------------<br>";
                //pr($final);
                //pr($total_process_cost);
                //echo $total_wafer_cost.'<br>';
                //echo "-------------<br>";   
                //die();
                //if(isset($total_process_cost[1])){
                ////$total_process_cost
                //}
                //echo $total_markup;
                //print_r($order_wafer_cost); exit;
                $totalcost = ($order['wafer_cost'] * $order['wafer_count']);
                if($type == "Site") {
                $excel2->getActiveSheet()
                    ->setCellValue('A'.$col, ($date_array == null) ? $order['shipped_date'] : $newDate)
                    ->setCellValue('B'.$col, $order['request_id'])
                    ->setCellValue('C'.$col, $order['user']['first_name'] . ' ' . $order['user']['last_name'])
                    ->setCellValue('D'.$col, $order['program'])
                    ->setCellValue('E'.$col, $order['user']['BusinessUnits']['name'])
                    ->setCellValue('F'.$col, $bu)
                    ->setCellValue('G'.$col, $order['project_number'])
                    ->setCellValue('H'.$col, $order['dept_code'])
                    ->setCellValue('I'.$col, $order['itd_number'])
                    ->setCellValue('J'.$col, $order['lotid'])
                    ->setCellValue('K'.$col, $sites[$site_id])                        
                    /* for no of recipes in order */
                    ->setCellValue('L'.$col, $lot_type)
                    ->setCellValue('M'.$col, $recipeCount)  // no of recipes in order
                    ->setCellValue('N'.$col, $order['wafer_count'])
                    ->setCellValue('O'.$col, $recipeCount*$order['wafer_count'])
                    ->setCellValue('P'.$col, (isset($order_wafer_cost[1]) ? $order_wafer_cost[1] : '0.00'))
                    ->setCellValue('Q'.$col, (isset($total_process_cost[1]) ? $total_process_cost[1] : '0.00'))
                    ->setCellValue('R'.$col, (isset($total_markup[1]) ? $total_markup[1] : '0.00'))
                    ->setCellValue('S'.$col, (isset($total_cost[1]) ? $total_cost[1] : (isset($order_wafer_cost[1]) ? $order_wafer_cost[1]+0.00 : "0.00" )))
                    ->setCellValue('T'.$col, (isset($order_wafer_cost[2]) ? $order_wafer_cost[2] : '0.00'))
                    ->setCellValue('U'.$col, (isset($total_process_cost[2]) ? round($total_process_cost[2]) : '0'))
                    ->setCellValue('V'.$col, (isset($total_markup[2]) ? round($total_markup[2]) : '0'))
                    ->setCellValue('W'.$col, (isset($total_cost[2]) ? round($total_cost[2]) : (isset($order_wafer_cost[2]) ? $order_wafer_cost[2]+0.00 : "0.00" )))
                    // TIA Site Work 
                    ->setCellValue('X'.$col, (isset($order_wafer_cost[4]) ? $order_wafer_cost[4] : '0.00'))
                    ->setCellValue('Y'.$col, (isset($total_process_cost[4]) ? $total_process_cost[4] : '0'))
                    ->setCellValue('Z'.$col, ($order['tia_markup_cost'] != 0)?$order['tia_markup_cost']:((isset($total_markup[4]) ? $total_markup[4] : '0')))
                    ->setCellValue('AA'.$col, (isset($total_cost[4]) ? $total_cost[4] : (isset($order_wafer_cost[4]) ? $order_wafer_cost[4]+0.00 : "0.00" )));
                    /* for no of recipes in order end */
                    /*->setCellValue('L'.$col, $recipeCount)  // no of recipes in order
                    ->setCellValue('M'.$col, $order['wafer_count'])
                    ->setCellValue('N'.$col, (isset($order_wafer_cost[1]) ? $order_wafer_cost[1] : '0.00'))
                    ->setCellValue('O'.$col, (isset($total_process_cost[1]) ? $total_process_cost[1] : '0.00'))
                    ->setCellValue('P'.$col, (isset($total_markup[1]) ? $total_markup[1] : '0.00'))
                    ->setCellValue('Q'.$col, (isset($total_cost[1]) ? $total_cost[1] : (isset($order_wafer_cost[1]) ? $order_wafer_cost[1]+0.00 : "0.00" )))
                    ->setCellValue('R'.$col, (isset($order_wafer_cost[2]) ? $order_wafer_cost[2] : '0.00'))
                    ->setCellValue('S'.$col, (isset($total_process_cost[2]) ? round($total_process_cost[2]) : '0'))
                    ->setCellValue('T'.$col, (isset($total_markup[2]) ? round($total_markup[2]) : '0'))
                    ->setCellValue('U'.$col, (isset($total_cost[2]) ? round($total_cost[2]) : (isset($order_wafer_cost[2]) ? $order_wafer_cost[2]+0.00 : "0.00" )))
                    // TIA Site Work 
                    ->setCellValue('V'.$col, (isset($order_wafer_cost[4]) ? $order_wafer_cost[4] : '0.00'))
                    ->setCellValue('W'.$col, (isset($total_process_cost[4]) ? $total_process_cost[4] : '0'))
                    ->setCellValue('X'.$col, ($order['tia_markup_cost'] != 0)?$order['tia_markup_cost']:((isset($total_markup[4]) ? $total_markup[4] : '0')))
                    ->setCellValue('Y'.$col, (isset($total_cost[4]) ? $total_cost[4] : (isset($order_wafer_cost[4]) ? $order_wafer_cost[4]+0.00 : "0.00" )));*/

                }
                else {
                    $excel2->getActiveSheet()
                    ->setCellValue('A'.$col, $order['id'])
                    ->setCellValue('B'.$col, ($date_array == null) ? $order['shipped_date'] : $newDate)
                    ->setCellValue('C'.$col, $order['request_id'])
                    ->setCellValue('D'.$col, $order['user']['first_name'] . ' ' . $order['user']['last_name'])
                    ->setCellValue('E'.$col, $order['program'])
                    ->setCellValue('F'.$col, $order['user']['BusinessUnits']['name'])
                    ->setCellValue('G'.$col, $bu)
                    ->setCellValue('H'.$col, $order['project_number'])
                    ->setCellValue('I'.$col, $order['dept_code'])
                    ->setCellValue('J'.$col, $order['itd_number'])
                    ->setCellValue('K'.$col, $order['lotid'])
                    ->setCellValue('L'.$col, $sites[$site_id])  
                        /** comment for live */
                        
                    ->setCellValue('M'.$col, $lot_type)
                    ->setCellValue('N'.$col, $recipeCount)  // no of recipes in order
                    ->setCellValue('O'.$col, $order['wafer_count'])
                    ->setCellValue('P'.$col, $recipeCount*$order['wafer_count'])
                    ->setCellValue('Q'.$col, (isset($order_wafer_cost[1]) ? $order_wafer_cost[1] : '0.00'))
                    ->setCellValue('R'.$col, (isset($total_process_cost[1]) ? $total_process_cost[1] : '0.00'))
                    ->setCellValue('S'.$col, (isset($total_markup[1]) ? $total_markup[1] : '0.00'))
                    ->setCellValue('T'.$col, (isset($total_cost[1]) ? $total_cost[1] : (isset($order_wafer_cost[1]) ? $order_wafer_cost[1]+0.00 : "0.00" )))
                    ->setCellValue('U'.$col, (isset($order_wafer_cost[2]) ? $order_wafer_cost[2] : '0.00'))
                    ->setCellValue('V'.$col, (isset($total_process_cost[2]) ? round($total_process_cost[2]) : '0'))
                    ->setCellValue('W'.$col, (isset($total_markup[2]) ? round($total_markup[2]) : '0'))
                    ->setCellValue('X'.$col, (isset($total_cost[2]) ? round($total_cost[2]) : (isset($order_wafer_cost[2]) ? $order_wafer_cost[2]+0.00 : "0.00" )))
                    // TIA Site Work 
                    ->setCellValue('Y'.$col, (isset($order_wafer_cost[4]) ? $order_wafer_cost[4] : '0.00'))
                    ->setCellValue('Z'.$col, (isset($total_process_cost[4]) ? $total_process_cost[4] : '0'))
                    ->setCellValue('AA'.$col, ($order['tia_markup_cost'] != 0)?$order['tia_markup_cost']:((isset($total_markup[4]) ? $total_markup[4] : '0')))
                    ->setCellValue('AB'.$col, (isset($total_cost[4]) ? $total_cost[4] : (isset($order_wafer_cost[4]) ? $order_wafer_cost[4]+0.00 : "0.00" ))); 
                    /*->setCellValue('M'.$col, $recipeCount)  // no of recipes in order
                    ->setCellValue('N'.$col, $order['wafer_count'])
                    ->setCellValue('O'.$col, (isset($order_wafer_cost[1]) ? $order_wafer_cost[1] : '0.00'))
                    ->setCellValue('P'.$col, (isset($total_process_cost[1]) ? $total_process_cost[1] : '0.00'))
                    ->setCellValue('Q'.$col, (isset($total_markup[1]) ? $total_markup[1] : '0.00'))
                    ->setCellValue('R'.$col, (isset($total_cost[1]) ? $total_cost[1] : (isset($order_wafer_cost[1]) ? $order_wafer_cost[1]+0.00 : "0.00" )))
                    ->setCellValue('S'.$col, (isset($order_wafer_cost[2]) ? $order_wafer_cost[2] : '0.00'))
                    ->setCellValue('T'.$col, (isset($total_process_cost[2]) ? round($total_process_cost[2]) : '0'))
                    ->setCellValue('U'.$col, (isset($total_markup[2]) ? round($total_markup[2]) : '0'))
                    ->setCellValue('V'.$col, (isset($total_cost[2]) ? round($total_cost[2]) : (isset($order_wafer_cost[2]) ? $order_wafer_cost[2]+0.00 : "0.00" )))
                    // TIA Site Work 
                    ->setCellValue('W'.$col, (isset($order_wafer_cost[4]) ? $order_wafer_cost[4] : '0.00'))
                    ->setCellValue('X'.$col, (isset($total_process_cost[4]) ? $total_process_cost[4] : '0'))
                    ->setCellValue('Y'.$col, ($order['tia_markup_cost'] != 0)?$order['tia_markup_cost']:((isset($total_markup[4]) ? $total_markup[4] : '0')))
                    ->setCellValue('Z'.$col, (isset($total_cost[4]) ? $total_cost[4] : (isset($order_wafer_cost[4]) ? $order_wafer_cost[4]+0.00 : "0.00" )));*/
                         /** // comment for live */

                        /* for no of recipes in order end */
                }
               // $col++;
                
                // echo  $totalsteps_B;
                // echo  $totalsteps_P;
                // echo  $totalsteps_EP;
                // echo  $totalsteps_OP;
                // print_r($order); exit;
               
    }
    public function getLotType($order,$orderdata=null) {
       $order_details = ($orderdata) ? $orderdata :  $order['order_details'];
            foreach($order_details as $orderdetail){
                $hex_id[] = ($orderdetail['hex_id']) ? $orderdetail['hex_id'] : '';
            }
           
            //Display Lot Type according to condition
            $lot_type = "";
            if(!empty($hex_id)){
            if(in_array("MTF501",$hex_id) || in_array("MTF501a",$hex_id)){
                $lot_type = "OP";
            }
            else if(in_array("CGX01",$hex_id) || in_array("PNX01",$hex_id) || in_array("PXX01",$hex_id)){
                $lot_type = "P";
            }
            else if(in_array("CTX11",$hex_id)){
                $lot_type = "EP";
            }
            else{
                $lot_type = "B";
            }
            }else{
               $lot_type = "B";
            }
          
               return $lot_type; 
               
    }

    //Get User Roles
    public function getUserRoles($roleIds)
    {
        $Users = TableRegistry::get('Users');
        $roles = explode(',',$roleIds);
        $Roles = '';
        
        $roles = $Users->UserRoles->find('list',['keyField' => ' ','valueField' => 'role'])->select(['role'])->where(['UserRoles.id IN' => $roles])->hydrate(false)->toArray();
        
        $count = count($roles);
        foreach($roles as $k => $role){
            $Roles.= $this->modify($role);  
            if($count > $k+1){
                $Roles .= ',';
            }
        }

       return $Roles;
    }

    function getRecipeCount11($recipeid,$recipeCount)
    {
        if(!empty($recipeid)){
            $recipe = $Recipes->get($recipeid);

            if($recipe->is_multilayer == 1) {
                $param_name = $RecipeParameterValues->find('list', ['keyField' => 'id', 'valueField' => function ($value) {
                    return $value['process_parameter_value']['parameter_value'].$value['process_parameter_value']['measurement_unit'];
                }])->contain(['ProcessParameters','ProcessParameterValues'])->where(['RecipeParameterValues.recipe_id' => $recipeid,'RecipeParameterValues.process_type_id'=>$recipe->recipe_process_type,'ProcessParameters.parameter_name' => 'Thickness',
                'ProcessParameters.status' => 0,'ProcessParameterValues.measurement_unit IN' => ['nm','µm']])->hydrate(false)->toArray();

                if(!empty($param_name)) {
                    foreach($param_name as $pn) {
                        if (strpos($pn, 'nm') !== false) { 
                            $ss = explode('nm',$pn);
                           // echo "hi"; print_r($ss[0]); exit;
                           $recipeCount += $ss[0];
                        }
                    }
                }
               // print_r($param_name); exit;

            }
            else {
                $recipeCount++;
            }
            // if($recipe->is_multilayer == 1) {
            //     if(in_array('Thickness',$param_name)) {
            //         $param_value = $RecipeParameterValues->find('list', ['keyField' => 'id', 'valueField' => function ($value) {
            //             return $value['process_parameter_value']['parameter_value'];
            //         }])->contain(['ProcessParameterValues'])->where(['RecipeParameters.recipe_id' => $recipeid,'RecipeParameters.process_type_id'=>$recipe->recipe_process_type])->hydrate(false)->toArray();
            //     }
            // }
           
        }
        return $recipeCount;
    }

    function getRecipeCount($orderDetails) {
        //$orderDetails = $order['order_details'];
        $Recipes = TableRegistry::get('Recipes');
        $recipeCount = 0;
        foreach($orderDetails as $detail) {
            $recipeid = $detail['recipe_id'];
            $recipe = $Recipes->get($recipeid);
            if($recipe->is_multilayer == 1) {
                $recipeCount += $recipe->recipe_count;
            }
            else {
                $recipeCount++;
            }
        }
        return $recipeCount;
    }

    function getProcessGraphData($orders,$select_date) {
    //    echo "<pre>"; print_r($select_date);  echo "</pre>"; die;
        if(!empty($orders)) {
            // echo $select_date;
            $arrayData = array();
            foreach($orders as $order) {
                // echo "<br>";
            //    echo $order['id']; echo "<br>";
            //     echo $order['created']; echo "<br>";
            //     echo $order['shipped_date']; echo "<br>";
            //   echo $order[$select_date];
              if($order[$select_date] !== NULL) {
                $days = $this->dateDifferenceGraph($order[$select_date],$order['shipped_date']);
               // echo $days;
                $steps = $this->GetRecipeProcess($order['id']);
                $day = explode(' ',$days);
                $rr = $day[0];
                $arrayData[] = array('days'=>$rr,'no_of_process'=>$steps);
            }
            }
        }
       return $arrayData;
    }
        // get # of process for order 
    function GetRecipeProcess($id){
        $condition = array();
        $site_id = 1;
        $Orders = TableRegistry::get('Orders');
        if($site_id){
            $condition['site_id'] = $site_id;
        }
        $condition['OrderDetails.order_recipe_type'] = 0;
        ///echo "<pre>";
        //print_r($condition);
        $getProcess = $Orders->find()
            ->select(['id','site_id'])
            ->contain([ 'OrderDetails' => function($q) use($condition){
                        return $q->select(['OrderDetails.id','OrderDetails.order_id'])
                        ->contain(['Recipes'  => function($q){ return $q->select(['Recipes.id','site_id' => 'Recipes.site_id','is_multilayer','recipe_count']);}                        
                        ])->where($condition)->order(['OrderDetails.id' => 'ASC']);
                    },
                ])
            ->where(['Orders.id' => $id])->hydrate(false)->first();
        //echo "<pre>";
        //print_r($getProcess);
        $processCount = 0;
        if(!empty($getProcess) && isset($getProcess['order_details']) && !empty($getProcess['order_details'])){
            foreach($getProcess['order_details'] as $getProc){
                if(isset($getProc['recipe']) && !empty($getProc['recipe'])){
                    $recipes = $getProc['recipe'];
                    if($recipes['is_multilayer'] == 1){
                        $processCount += $recipes['recipe_count'];
                    }else{
                        $processCount += 1;
                    }
                }
            }
        }
        return $processCount;
    }

    // Fetch language text in a array
    public function newLangSettings($setlanguage){ 
        $input = fopen(ROOT.'/language_settings.csv', 'r');  //open for reading
        $languagearray=array();
        while( false !== ( $data = fgetcsv($input) ) ){  //read each line as an array            
            if(isset($data[1])){                
                $engval = $data[2];
                $japval = $data[3];
                if($setlanguage == 'lang_eng'){
                    $langval = $engval;
                }else{
                    $langval = $japval;
                }
                $languagearray[$data[1]]=$langval;
            }
        }
        fclose( $input );
        return $languagearray;
    }


    /** This is the tooltip function that is used to show tooltip text in ctp files and called in App Controller **/
    // Fetch language help text with html in a array
    public function newLangtextSettings($settextlanguage){
        $textlanguagearray=array();
        $input = fopen(ROOT.'/language_settings.csv', 'r');  //open for reading 
        while( false !== ( $data = fgetcsv($input) ) )
        
        {  //read each line as an array
            if(isset($data[1])){
                if($settextlanguage == 'lang_eng')
                {
                    $help_txt = (!empty($data[4])) ? '<div class="help-tip"><p>'.$data[4].'</p></div>' : "";
                    }else{
                    $help_txt = (!empty($data[5]))  ? '<div class="help-tip"><p>'.$data[5].'</p></div>' : "";
                }
                $textlanguagearray[$data[1]]=$help_txt;
            }
        }
        //close both files
        fclose( $input );
        
        return $textlanguagearray;
    }

    /** This is the tooltip function that is used to show help text in ctp files and called in App Controller **/
    // Fetch language help text in a array
    public function newGetLangHelpTextSettings($settextlanguage){
        $helptextlanguagearray=array();
        $input = fopen(ROOT.'/language_settings.csv', 'r');  //open for reading 
        while( false !== ( $data = fgetcsv($input) ) )
        
        {  //read each line as an array
            if(isset($data[1])){
                if($settextlanguage == 'lang_eng')
                {
                    $help_lan = (!empty($data[4])) ? $data[4] : "";
                    }else{
                    $help_lan = (!empty($data[5])) ? $data[5] : "";
                }
                $helptextlanguagearray[$data[1]]=$help_lan;
            }
        }
        //close both files
        fclose( $input );
       
        return $helptextlanguagearray;
    }

}
?>
