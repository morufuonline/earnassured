<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Functions extends CI_Controller {
	function __construct()
	{
		parent::__construct();
		error_reporting(1);

		require_once('include/config.fc.php');
		if (!isset($_SESSION)){	session_start(); }
		global $db_name;
	}
	function index()
	{
	  	$this->$_POST['action']();
	}
	function formcraft_update() 
	{
		$form = ORM::for_table('builder')->find_one($_POST['id']);
		$form->build = addslashes($_POST['build']);
		$form->options = addslashes($_POST['option']);
		$form->con = addslashes($_POST['con']);
		$form->html = addslashes($_POST['content']);
		$form->recipients = addslashes($_POST['rec']);
		$result = $form->save();
		return $result ? 'true' : 'false';
	}
	function formcraft_update_category() 
	{
		$_POST['update_name'] = addslashes($_POST['update_name']);
        if (empty($_POST['update_cat']))
        {
          $output['Error'] = 'Category name is required';
          echo json_encode($output);
          die();
        }
		if (empty($_POST['update_subcat']))
        {
          $output['Error'] = 'Sub-category Name is required';
          echo json_encode($output);
          die();
        }
		
		if (empty($_POST['update_name']))
        {
          $output['Error'] = 'Name is required';
          echo json_encode($output);
          die();
        }
        if (strlen($_POST['update_name'])<2)
        {
          $output['Error'] = 'Name is too short';
          echo json_encode($output);
          die();
        }
        if (strlen($_POST['update_name'])>90)
        {
          $output['Error'] = 'Name is too long';
          echo json_encode($output);
          die();
        }
		
		$form = ORM::for_table('builder')->find_one($_POST['update_id']);
		$form->name = $_POST['update_name'];
		$form->cat_id = $_POST['update_cat'];
		$form->subcat_id = $_POST['update_subcat'];
		$result = $form->save();
		$output['Added']= true;
        $output['Done']=true;
        echo json_encode($output);
	}
	function formcraft_submit()
    {
		//print_r($_POST);die;
		global $errors, $id, $db_name;
        $id = $_POST['id'];

        $conten = file_get_contents('php://input');
        $conten = explode('&', $conten);
        $nos = sizeof($conten);
        $title = $_POST['title'];

        $i = 0;
        while ($i<$nos)
        {
          $cont = explode('=', $conten["$i"]);
          $content[$cont[0]]=$cont[1];
          $content_ex = explode('_',$cont[0]);
          if ( !($content_ex[0]=='id') && !($content_ex[0]=='action') )
          {
            $new[$i]['label'] = $content_ex[0];
            $new[$i]['value'] = urldecode($cont[1]);
            $new[$i]['type'] = $content_ex[1];
            $new[$i]['validation'] = $content_ex[2];
            $new[$i]['required'] = $content_ex[3];
            $new[$i]['min'] = $content_ex[4];
            $new[$i]['max'] = $content_ex[5];
            $new[$i]['tooltip'] = $content_ex[6];
            $new[$i]['custom'] = $content_ex[7];
            $new[$i]['custom2'] = $content_ex[8];
            $new[$i]['custom3'] = $content_ex[9];
            $new[$i]['custom4'] = $content_ex[10];
          }
          $i++;
        }

        $myrows = ORM::for_table('builder')->find_one($id);
		


        $con = stripslashes($myrows['con']);
        $title = stripslashes($myrows['name']);
        $rec = stripslashes($myrows['recipients']);

        $con = json_decode($con, 1);
        $rec = json_decode($rec, 1);


  // Run the Validation Functions
        $i = 0;

        $ar_inc = 1;
        while ($i<$nos)
        {
          if ($new[$i]['custom']=='autoreply')
            {$autoreply[$ar_inc]=$new[$i]['value']; $ar_inc++;}
          $new[$i]['custom3'] = 'zz'.$new[$i]['custom3'];


   // Prepare List for MailChimp
          if ($new[$i]['type']=='email' && (strpos($new[$i]['custom3'], 'm')==true) )
            { $mc_add[]=$new[$i]['value'];}

   // Prepare List for AWeber
          if ($new[$i]['type']=='email' && (strpos($new[$i]['custom3'], 'a')==true) )
            { $aw_add[]=$new[$i]['value'];}

   // Prepare List for Campaign Monitor
          if ($new[$i]['type']=='email' && (strpos($new[$i]['custom3'], 'c')==true) )
            { $campaign_add[]=$new[$i]['value'];}

  // Prepare List of Custom Variables for MC or MM
          if ( $new[$i]['type']!='email' && isset($new[$i]['custom']) )
          {
            if (!empty($new[$i]['value']))
            {
              $custom_var[$new[$i]['custom']] = $new[$i]['value'];            
            }
          }

          if ($new[$i]['custom2']=='replyto')
            {$replyto = $new[$i]['value'];}

          if ($new[$i]['type']=='upload' && $new[$i]['value']=='0')
            {$new[$i]['value']=null;}

          $this->formcraft_no_val($new[$i]['value'], $new[$i]['required'], $new[$i]['min'], $new[$i]['max'], $new[$i]['tooltip'], $con[0]);

          if (function_exists('formcraft_'.$new[$i]['validation']))
          {
            $fncall = 'formcraft_'.$new[$i]['validation'];
            $fncall($new[$i]['value'], $new[$i]['validation'], $new[$i]['required'], $new[$i]['min'], $new[$i]['max'], $new[$i]['tooltip'], $con[0]);
          }

          $i++;
        }
		
        if( sizeof($errors) )
        {
          if ($con[0]['error_gen']!=null)
          {
            $errors['errors'] = $con[0]['error_gen'];
          }
          else
          {
            $errors['errors'] = 'none';
          }
          $errors = json_encode($errors);
          echo $errors;
        }
        else
        {   

          $sender_name = $con[0]['from_name'];
          $sender_email = $con[0]['from_email'];

          $success_sent = 0;


          //require_once('addon.php');


          if (defined('FORMCRAFT_ADD'))
          {

            if ($con[0]['mc_double']=='true') {$con[0]['mc_double']=true;} else {$con[0]['mc_double']=false;}
            if ($con[0]['mc_welcome']=='true') {$con[0]['mc_welcome']=true;} else {$con[0]['mc_welcome']=false;}

            if ($con[0]['mc_list'] && isset($mc_add) && function_exists('mailchimp_fc'))
            {
              mailchimp_fc($mc_add, $custom_var, $con[0]['mc_list'], $con[0]['mc_double'], $con[0]['mc_welcome']);        
            }

            if ($con[0]['aw_list'] && isset($aw_add) && function_exists('aweber_fc'))
            {
              aweber_fc($aw_add, $custom_var, $con[0]['aw_list']);        
            }

            if ($con[0]['campaign_list'] && isset($campaign_add) && function_exists('campaign_fc'))
            {
              campaign_fc($campaign_add, $custom_var, $con[0]['campaign_list']);        
            }

          }




		// Make the Email
          $label_style = "padding: 4px 8px 4px 0px; margin: 0; width: 180px; font-size: 13px; font-weight: bold";
          $value_style = "padding: 4px 8px 4px 0px; margin: 0; font-size: 13px";
          $divider_style = "padding: 10px 8px 4px 0px; margin: 0; font-size: 16px; font-weight: bold; border-bottom: 1px solid #ddd";

          $i=0;
          $att=1;

          $email_body = '';

          while ($i<$nos)
          {
            if ($new[$i]['label']!='files')
            {
              $new[$i]['label'] = urldecode($new[$i]['label']);
              $new[$i]['value'] = $new[$i]['value'];                 
            }

            if ( !(empty($new[$i]['type'])) && !($new[$i]['type']=='captcha') && !($new[$i]['type']=='hidden') && !($new[$i]['label']=='files') && !($new[$i]['label']=='divider') && !($new[$i]['type']=='radio') && !($new[$i]['type']=='check')  && !($new[$i]['type']=='smiley') && !($new[$i]['type']=='stars') && !($new[$i]['type']=='matrix') )
            {
              $email_body .= "<tr><td style='$label_style'> ".$new[$i]['label']."</td><td style='$value_style'>".$new[$i]['value']."</td></tr>";
            }
            else if ( $new[$i]['label']=='files' )
            {
              $email_body .= "<tr><td style='$label_style'>Attachment($att)</td><td style='$value_style'><a href='".$new[$i]['value']."'>".$new[$i]['value']."</a></td></tr>";
              $att++;
            }
            else if ( $new[$i]['label']=='divider' )
            {
              $email_body .= "</table><table style='border: 0px; color: #333; width: 100%'><tr><td style='$divider_style'>".$new[$i]['value']."</td></tr></table><table>";
            }
            else if ( $new[$i]['type']=='hidden' && $new[$i]['label']=='location' )
            {
              $email_body .= "<tr><td style='color: #999; padding-bottom: 10px'> ".$new[$i]['value']."</td><td></td></tr>";
            }
            else if (  $new[$i]['type']=='radio' || $new[$i]['type']=='check' || $new[$i]['type']=='smiley' || $new[$i]['type']=='stars' || $new[$i]['type']=='matrix' )
            {
              if ( $new[$i]['value']==true )
              {
                $email_body .= "<tr><td style='$label_style'>".$new[$i]['label']."</td><td style='$value_style'> ".$new[$i]['value']."</td></tr>";
              }
            }

            $i++;
          }

          $email_body = "<h1 style='margin-bottom: 20px; border-bottom: 1px solid #eee; color: #666'>".$title."</h1><table style='border: 0px; color: #333; width: 100%'>".$email_body."</table>";

          if ($con[0]['mail_type']=='smtp')
          {
            require_once("php/class.phpmailer.php");
            foreach($rec as $send_to)
            {
              $to = $send_to['val'];
              $mail = new PHPMailer();

              $mail->IsSMTP();
              $mail->Host = $con[0]['smtp_host'];
              $mail->CharSet = 'UTF-8';
              $mail->SMTPAuth = true;
              $mail->Username = $con[0]['smtp_email'];

              $mail->Password = $con[0]['smtp_pass'];
              $mail->FromName = $con[0]['smtp_name'];
              $mail->AddAddress($to);
              if ($con[0]['if_ssl']=='ssl')
              {
                $mail->SMTPSecure = 'ssl';
                $mail->Port = 465;
              }

              if ($replyto)
              {
                $mail->AddReplyTo($replyto);
              }
              else
              {
                $mail->AddReplyTo($con[0]['smtp_email']);
              }


              $mail->From = $con[0]['smtp_email'];
              $mail->IsHTML(true);

              if (isset($con[0]['email_sub']))
              {
                if (strpos($con[0]['email_sub'], '{{form_name}}'))
                {
                  $con[0]['email_sub'] = explode("{{form_name}}", $con[0]['email_sub']);
                  $subject = $con[0]['email_sub'][0].$title.$con[0]['email_sub'][1];
                }
                else
                {
                  $subject = $con[0]['email_sub'];
                }
              }
              else
              {
                $subject = "New Submission for '".$title."'";
              }

              $mail->Subject = $subject;
              $mail->Body = $email_body;

              if($mail->Send())
              {
                $success_sent++;
                if ($autoreply)
                {
                  foreach ($autoreply as $ar_to)
                  {
                    if (!(empty($ar_to)))
                    {

                      $mail->Subject = $con['0']['autoreply_s'];
                      $mail->Body = "<div style='white-space: pre-line'>".$con['0']['autoreply']."</div>";
                      $mail->ClearAddresses();
                      $mail->AddAddress($ar_to);
                      $mail->AddReplyTo($con[0]['smtp_email']);
                      $mail->Send(); 

                    }                   
                  }         
                }

              }

            }

          }

          else
          {


            if ($replyto)
            {
              $headers = "From: $sender_name <$sender_email>\r\nReply-To: $replyto\r\n";
            }
            else
            {
              $headers = "From: $sender_name <$sender_email>\r\nReply-To: $sender_email\r\n";
            }

            $headers.= 'MIME-Version: 1.0' . "\r\n";
            $headers.= 'Content-type: text/html; charset=utf-8' . "\r\n";
            $headers.= 'X-Mailer: php' . "\r\n" . "\r\n";

            if (isset($con[0]['email_sub']))
            {
              if (strpos($con[0]['email_sub'], '{{form_name}}'))
              {
                $con[0]['email_sub'] = explode("{{form_name}}", $con[0]['email_sub']);
                $subject = $con[0]['email_sub'][0].$title.$con[0]['email_sub'][1];
              }
              else
              {
                $subject = $con[0]['email_sub'];
              }
            }
            else
            {
              $subject = "New Submission for '".$title."'";
            }


            foreach($rec as $send_to)
            {
              $to = $send_to['val'];
              if (mail($to,$subject,$email_body,$headers))
              {
                $success_sent++;
              }
            }

            if ($autoreply)
            {
              foreach ($autoreply as $ar_to)
              {
                if (!(empty($ar_to)))
                {
                  $headers = "From: $sender_name <$sender_email>\r\n".'Reply-To:'.$sender_email."\r\n";
                  $headers .= 'MIME-Version: 1.0' . "\r\n";
                  $headers .= 'Content-type: text/html; charset=utf-8' . "\r\n";

                  $subject = $con['0']['autoreply_s'];
                  $message = "<div style='white-space: pre-line'>".$con['0']['autoreply']."</div>";
                  $to = $ar_to;
                  mail($to,$subject,$message,$headers);
                }
              }
            }
          }

          $new_json = json_encode($new);

          $date = date('d M Y (H:i)');
          $date2 = date('Y-m-d');

          $temp1 = ORM::for_table('info_table')->where('id', $id.$date2)->find_one();

          if ($temp1>=1)
          {
            $query = ORM::for_table('info_table')->where('id', $id.$date2)->find_one();
            $query->submissions = $query->submissions + 1;
            $query->save();
          }
          else
          {
            $query = ORM::for_table('info_table')->create();
            $query->id = $id.$date2; $query->form = $id; $query->time = $date2; $query->views = 0; $query->submissions = 1;
            $query->save();
          }

          //$temp2 = ORM::for_table('submissions')->where('form_id', $id)->where('activation_id', $_POST['activation_id'])->where('user_id', $_POST['user_id'])->find_one();
		  $temp2 = ORM::for_table('submissions')->where('form_id', $id)->where('user_id', $_POST['user_id'])->find_one();
		  
		  if ($temp2>=1)
		  {
			  //$query = ORM::for_table('submissions')->create();
			  //$query = ORM::for_table('submissions')->where('form_id', $id)->where('activation_id', $_POST['activation_id'])->where('user_id', $_POST['user_id'])->find_one();
			  $query = ORM::for_table('submissions')->where('form_id', $id)->where('user_id', $_POST['user_id'])->find_one();
			  $query->content = $new_json; $query->added = $date;
			  $result_v = $query->save();
			  $submission_id = $query->id;
		  }
		  else
		  {
			  $query = ORM::for_table('submissions')->create();
			  $query->content = $new_json; $query->seen = null; $query->added = $date; $query->form_id = $id; $query->user_id = $_POST['user_id'];
			  $query->activation_id = $_POST['activation_id'];
			  $result_v = $query->save();
			  $submission_id = $query->id;
		  }

          if ($result_v)
          {
            $result['done'] = true;
            $temp1 = ORM::for_table('builder')->find_one($id);
            $temp1->submits = $temp1->submits + 1; $temp1->save();
          }
		
          // Display Success Message if Form Submission Updated in DataBase
          if($result)
          {
			$temp1 = ORM::for_table('user_status')->where('activation_id', $_POST['activation_id'])->find_one();
            $temp3 = explode(',',$temp1->submission_id);
			if(!in_array($submission_id, $temp3))
			{
				$query = "update user_status set status='new', submission_id = concat(submission_id, \",\",$submission_id) where activation_id = '".$_POST['activation_id']."'";
				$this->db->query($query);
			}
			if($_POST['next'] == '')
			{
				$query = "update activation set status='Expired' where activation_id = '".$_POST['activation_id']."'";
				$this->db->query($query);
			}
			
            $error['sent']="true";
			$error['step']=$_POST['step']+1;
			$error['next']=$_POST['next'];
			
			if ( (isset($con[0]['redirect'])) && !(empty($con[0]['redirect'])) )
            {
              $error['redirect']=$con[0]['redirect'];
            }

            if (isset($con[0]['success_msg']))
            {
              $error['msg']=$con[0]['success_msg'];
            }
			echo json_encode($error);
          }
          else
          {
            $error['sent']="false";  
            $error['msg']="The message could not be sent";

            if (isset($con[0]['failed_msg']))
            {
              $error['msg']=$con[0]['failed_msg'];
            }

            echo json_encode($error);

          }

        }
        die();
      }
	  function formcraft_no_val($value, $req, $min, $max, $tool, $con)
      {
        global $errors;
        $a=0;

        if ( ( $req==1 || $req=='true' ) && empty($value) && $value!='0' )
        {
          if (isset($con['error_required']))
          {
            $errors[$tool][$a] = $con['error_required'];
          }
          else
          {
            $errors[$tool][$a] = 'This field is required';
          }
          $a++;
        }
        if ( (!(empty($min))) && (!(empty($value))) && (strlen($value)<$min) )
        {
          if (isset($con['error_min']))
          {
            if (strpbrk($con['error_min'],'{{min_chars}}'))
            {
              $con['error_min'] = explode("{{min_chars}}", $con['error_min'] );
              $errors[$tool][$a] = $con['error_min'][0].$min.$con['error_min'][1];
            }
            else
            {
              $errors[$tool][$a] = $con['error_min'];
            }
          }
          else
          {
            $errors[$tool][$a] = 'At least '.$min.' characers required';
          }
          $a++;
        }
        if ( (!(empty($max))) && (!(empty($value))) && (strlen($value)>$max) )
        {
          if (isset($con['error_max']))
          {
            if (strpbrk($con['error_max'],'{{max_chars}}'))
            {
              $con['error_max'] = explode("{{max_chars}}", $con['error_max'] );
              $errors[$tool][$a] = $con['error_max'][0].$max.$con['error_max'][1];
            }
            else
            {
              $errors[$tool][$a] = $con['error_max'];
            }
          }
          else
          {
            $errors[$tool][$a] = 'At most '.$max.' characers allowed';
          }
          $a++;
        }

      }
	  function formcraft_add() 
      {
        global $db_name, $path;

        //print_r($_POST);die;
		
		$_POST['name'] = addslashes($_POST['name']);
        $_POST['desc'] = addslashes($_POST['desc']);

        if (empty($_POST['cat']))
        {
          $output['Error'] = 'Category name is required';
          echo json_encode($output);
          die();
        }
		if (empty($_POST['subcat']))
        {
          $output['Error'] = 'Sub-category Name is required';
          echo json_encode($output);
          die();
        }
		
		if (empty($_POST['name']))
        {
          $output['Error'] = 'Name is required';
          echo json_encode($output);
          die();
        }
        if (strlen($_POST['name'])<2)
        {
          $output['Error'] = 'Name is too short';
          echo json_encode($output);
          die();
        }
        if (strlen($_POST['name'])>90)
        {
          $output['Error'] = 'Name is too long';
          echo json_encode($output);
          die();
        }
        if (strlen($_POST['desc'])>500)
        {
          $output['Error'] = 'Description is too long';
          echo json_encode($output);
          die();
        }
        if ( (!(empty($_POST['desc']))) && strlen($_POST['desc'])<3)
        {
          $output['Error'] = 'Description is too short';
          echo json_encode($output);
          die();
        }

        $dt = date('d M Y (H:i)');

        $db = ORM::get_db();
		//
        if ($_POST['type_form']=='duplicate')
        {
          $dup = $_POST['duplicate'];

          $old = ORM::for_table('builder')->find_one($dup);

          $new = ORM::for_table('builder')->create();
		  $new->cat_id = $_POST['cat'];
          $new->subcat_id = $_POST['subcat'];
          $new->name = $_POST['name'];
          $new->description = $_POST['desc'];
          $new->html = $old->html;
          $new->build = $old->build;
          $new->options = $old->options;
          $new->con = $old->con;
          $new->recipients = $old->recipients;
          $new->added = $dt;
          $result = $new->save();

        }
        else if ($_POST['type_form']=='import')
        {
          if (empty($_POST['import_form']))
          {
            $result2['Error'] = 'Upload a form to be imported';
            echo json_encode($result2);
            die();
          }


          $data = file_get_contents('file-upload/server/php/files/'.$_POST['import_form']);

          $data = json_decode($data, 1);

          $data = str_replace($data['dir'].'/formcraft', $path, $data);

          if (empty($data))
          {
            $result2['Error'] = 'Import failed';
            echo json_encode($result2);
            unlink('file-upload/server/php/files/'.$_POST['import_form']);
            die();
          }


          $new = ORM::for_table('builder')->create();
          $new->name = $_POST['name'];
          $new->description = $_POST['desc'];
          $new->html = $data['html'];
          $new->build = $data['build'];
          $new->options = $data['options'];
          $new->con = $data['con'];
          $new->recipients = $data['recipients'];
          $new->added = $dt;
          $result = $new->save();

          unlink('file-upload/server/php/files/'.$_POST['import_form']);

        }
        else
        {
          $new = ORM::for_table('builder')->create();
		  $new->cat_id = $_POST['cat'];
          $new->subcat_id = $_POST['subcat'];
          $new->name = $_POST['name'];
          $new->description = $_POST['desc'];
          $new->views = 0;
          $result = $new->save();
        }

        if($result)
        {
          $output['Added']= $new->id;
          $output['Done']=true;
          echo json_encode($output);
        }

        die();
      }
	  function formcraft_name_update()
      {


        global $db_name;

        $result = ORM::for_table('builder')->find_one($_POST['id']);
        $result->name = $_POST['name']; $result->save();

        echo 'D';

        die();

      }
	  function formcraft_del() 
      {
        echo ORM::for_table('builder')->find_one($_POST['id'])->delete() ? 'Deleted' : 'Failed';
      }
	  function formcraft_sub_upd()
      {
        global $db_name;
        $id = $_POST['id'];
		$status_id = isset($_POST['status_id'])?$_POST['status_id']:0;
        $type = $_POST['type'];
        if ($type=='upd')
        {
          //$result = ORM::for_table('submissions')->find_one($id);
          //$result->seen = '1'; $result->save();
		  $id = $status_id;
		  $result = ORM::for_table('user_status')->find_one($id);
          $result->status = 'completed'; $result->save();
		  if ($result)
          {    
            echo 'D';
          }
        }
		else if ($type=='del')
        {
          $result = ORM::for_table('submissions')->find_one($id)->delete();
          if ($result)
          {    
            echo 'D';
          }
        }
        else if ($type=='read')
        {
          $result = ORM::for_table('submissions')->find_one($id);
          $result->seen = '0'; $result->save();
          if ($result)
          {    
            echo 'D';
          }
        }
        die();
      }
}
?>