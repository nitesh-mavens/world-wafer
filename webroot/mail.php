<?php 
set_time_limit(3000); 
$hostname = '{outlook.office365.com:993/imap/ssl}INBOX';
$username = 'TTCAProductionControl@us.tel.com'; # e.g somebody@gmail.com
$password = 'redFEDdeadledmed%39';
// $hostname = '{imap.gmail.com:993/imap/ssl}INBOX';
// $username = 'ssachinteq@gmail.com'; # e.g somebody@gmail.com
// $password = 'Teqmavens@123';

/* try to connect */
             
            $inbox = \imap_open($hostname,$username,$password) or die('Cannot connect to email account: ' . \imap_last_error());
            
            
            /* get all new emails. If set to 'ALL' instead 
                * of 'NEW' retrieves all the emails, but can be 
                * resource intensive, so the following variable, 
                * $max_emails, puts the limit on the number of emails downloaded.
                * 
            */
            $emails = \imap_search($inbox,'ALL');
            
            /* useful only if the above search is set to 'ALL' */
            // $this->loadModel('PrMails');
            // $this->loadModel('PrMailAttachment');
            // $current_user = $this->request->session()->read('Auth.User');
            // $current_user_id = $current_user['id'];
            // $current_date = date('Y-m-d H:i:s');
            
            // $data['status'] = '0';
            // $data['created_by'] = $current_user_id; 
            // $data['created_at'] = $current_date; 
            
            /* if any emails found, iterate through each email */
            if($emails) {
                
                $count = 1;
                
                /* put the newest emails on top */
                rsort($emails);
                 $html ='<table><tr><td>From Email</td><td>Subject</td><td>Date Time</td><td>Content</td></tr>';
                /* for every email... */
                foreach($emails as $email_number) 
                {
                    
                    /* get information specific to this email */
                    $overview = \imap_fetch_overview($inbox,$email_number,0);
                   
                    $date = date("d-m-y", strtotime($overview[0]->date));
                    $message = \imap_fetchbody($inbox, $email_number, '1');
                    $messageExcerpt = $message;
                    $partialMessage = trim(quoted_printable_decode($messageExcerpt)); 
                    
                    $header = \imap_header($inbox, $email_number); //Get headers
                    $cc='';
                    if(isset($header->ccaddress)){
                        $cc = $header->ccaddress; 
                    }
                     $subMessage = substr($message, 0, 150);
                    $finalMessage = trim(quoted_printable_decode($subMessage));
                 
                    $subject ='';
                    if(isset($overview[0]->subject)){
                        $subject = $overview[0]->subject;
                    }
                     $datamail_date =  date("Y-m-d H:i:s", strtotime($overview[0]->date));
                   $html.='<tr><td>'.$overview[0]->from.'</td><td>'.$subject.'</td><td>'.$datamail_date.'</td><td>'.$finalMessage.'</td></tr>';
                    
                    /* get mail structure */
                    $structure = \imap_fetchstructure($inbox, $email_number);
                    
                    $attachments = array();
                    
                     
                    
                }
                
            }else{
                echo 'No email found';
            } 
            
            /* close the connection */
          $html.='</table>'; 
         
            /* close the connection */
            \imap_close($inbox);
            
            echo $html; 