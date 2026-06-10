<?php
class Admin_resumes extends CI_Model {

    function __construct()
    {
        parent::__construct(); // Call the Model constructor
		date_default_timezone_set('Europe/Dublin');
    }
	function fetch_notifications()
	{
		$query = 'select u.user_email from users u, user_status us where us.user_id = u.user_id and us.status = "new"';
		return $this->db->query($query);
	}
	function fetch_forms()
	{
		$query = 'select cat_id, cat_name from form_category order by cat_name';
		return $this->db->query($query);
	}
	function fetch_sent_forms($startDate, $endDate)
	{
		//$startDate = date('Y-m-01 00:00:00');
		//$endDate = date('Y-m-d H:i:s');
		$query = 'select u.user_email, us.id, us.form_id, us.creation_date, us.status from users u, user_status us where u.user_id = us.user_id and 
		us.status = "uncompleted" and us.creation_date between "'.$startDate.'" and "'.$endDate.'" order by us.creation_date desc';
		return $this->db->query($query);
	}
	function fetch_resent_forms($startDate, $endDate)
	{
		//$startDate = date('Y-m-01 00:00:00');
		//$endDate = date('Y-m-d H:i:s');
		$query = 'select u.user_email, us.id, us.form_id, us.creation_date, us.status from users u, user_status us where u.user_id = us.user_id and 
		us.status = "resend" and us.creation_date between "'.$startDate.'" and "'.$endDate.'" order by us.creation_date desc';
		return $this->db->query($query);
	}
	function get_user_info($status_id)
	{
		$query = 'select u.user_id, u.user_email, us.form_id from users u, user_status us where u.user_id = us.user_id and id = "'.$status_id.'"';
		return $this->db->query($query);
	}
	function send_mail_form()
	{
		$activaton_link = $this->admin_resumes->generateUserToken(18);
	  
	    $data = array(
		   'user_id' => $_POST['user_id'],
		   'activation_link' => $activaton_link,
		   'form_id' => $_POST['form_id'],
		   'sending_date' => date('Y-m-d H:i:s'),
		   'status' => 'Activate'
		);
	   	$this->db->insert('activation', $data);
		$activaton_id = $this->db->insert_id();
		
		$data = array(
		   'user_id' => $_POST['user_id'],
		   'form_id' => $_POST['form_id'],
		   'creation_date' => date('Y-m-d H:i:s'),
		   'activation_id' => $activaton_id,
		   'status' => 'uncompleted'
		);
	   	$true = $this->db->insert('user_status', $data);
		
		if($true) {
			$msg = "Form sent successfully.";
		} else {
			$msg = "Error while sending Form. Please try again. ";
		}
		$this->session->set_userdata('page_msg', array('message' => $msg));
		
		$to = $this->input->post('user_email');
		$subject = "Resume Form";		 
		$message = '
					<!DOCTYPE html>
					<html xmlns="http://www.w3.org/1999/xhtml">
					<head>
					<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
					<title>Resume Consulting Services</title>
					<style>
					.main{
						float:left;
						background:#000;
						height:100%;
						width:110%;
					}
					.wrapper{
						margin:0 auto;
						width:673px;
					}
					.img{
						float:left;
						padding-bottom:20px;
					}
					.inner{
						float:left;
						background:#FFF;
						border-radius:8px;
						border:2px solid #000000;
						width:100%;
						font-family: arial;
						font-size:14px;
						margin:20px;
					}
					.inner p{
						color: #000;
						float: left;
						font-family: arial;
						line-height: 31px;
						margin:0;
						padding: 0 15px;
						width: 95%;
					}
					.inner span a{
						color:#F00;
						font-weight:bold;
					}
					.follow-us{
						float:left;
						margin:10px 10px 10px 26px;
						background:#000;
						border-radius:8px;
						height:50px;
						width:620px;
						font-family: arial;
					}
					.follow-us span{
						color: #91DAFF;
						float: left;
						font-family: arial;
						font-size: 19px;
						margin-left: 164px;
						padding: 12px;
					}
					.follow-us ul{
						float:left;
						list-style:none;
						margin:0;
						padding:0;
					}
					.follow-us ul li{
						float:left;
						margin-top:5px;
						display:inline;
					}
					.follow-us ul li a{
						float:left;
					}
					.follow-us ul li a img{
						float:left;
					}
					.copyright{
						float:left;
						width:100%;
					}
					.copyright p{
						width:100%;
						text-align:center;
						margin:5px 0;
						padding:5px;
						font-family:arial;
						font-size:12px;
						font-weight:bold;
					}
					</style>
					</head>
					<body>
					<div class="main">
						<div class="wrapper">
						<div class="inner">
							<p>Hello,</p>
							<p>Thank you for registering with the <strong>Resume Consulting!</strong></p>
							<p>Please click <a href="'.base_url().'activation/activate/'.$activaton_link.'" target="_blank" >here</a> to activate your account.</p>
							<p>Please note: This link will expire in 6 Hours</p>
							<p>Have a great day and happy consulting!</p>								
							<p>The Resume Consulting team.</p>
							<div class="copyright"><p>&copy; 2013-2014 Resume Consulting. All Rights Reserved.</p></div>
						   </div>
						</div>
					</div>
					</body>
					</html>	
				';
			$from = "admin@resumeconsulting.com";				
			$headers  = 'MIME-Version: 1.0' . "\r\n";
			$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
			$headers .= "From: Resume Consulting <" . $from. ">\r\n";
			@mail($to,$subject,$message,$headers);
	}
	function resend_mail_form()
	{
		$status_id = $this->input->post('status_id');
		$user_info = $this->admin_resumes->get_user_info($status_id);
		foreach($user_info->result() as $info)
		{
			$user_id = $info->user_id;
			$user_email = $info->user_email;
			$form_id = $info->form_id;
		}
		$activaton_link = $this->admin_resumes->generateUserToken(18);
	  
	    $data = array(
		   'user_id' => $user_id,
		   'activation_link' => $activaton_link,
		   'sending_date' => date('Y-m-d H:i:s'),
		   'status' => 'Activate'
		);
	   	$this->db->insert('activation', $data);
		$activaton_id = $this->db->insert_id();
		
		$data = array(
		   				'activation_id' => $activaton_id,
						'status' => 'resend'
					 );
		$this->db->where('id', $status_id);
		$query = $this->db->update('user_status', $data);
		if($query)
		{			
		   $this->session->set_userdata('page_msg', array('message' => 'Form resent successfully'));
		}
		else
		{
			$this->session->set_userdata('page_msg', array('message' => 'Unable to resend the form. Please try again.'));
		}

		$to = $user_email;
		$subject = "Resume Form";		 
		$message = '
					<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
					<html xmlns="http://www.w3.org/1999/xhtml">
					<head>
					<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
					<title>Resume Consulting Services</title>
					<style>
					.main{
						float:left;
						background:#000;
						height:100%;
						width:110%;
					}
					.wrapper{
						margin:0 auto;
						width:673px;
					}
					.img{
						float:left;
						padding-bottom:20px;
					}
					.inner{
						float:left;
						background:#FFF;
						border-radius:8px;
						border:2px solid #000000;
						width:100%;
						font-family: arial;
						font-size:14px;
						margin:20px;
					}
					.inner p{
						color: #000;
						float: left;
						font-family: arial;
						line-height: 31px;
						margin:0;
						padding: 0 15px;
						width: 95%;
					}
					.inner span a{
						color:#F00;
						font-weight:bold;
					}
					.follow-us{
						float:left;
						margin:10px 10px 10px 26px;
						background:#000;
						border-radius:8px;
						height:50px;
						width:620px;
						font-family: arial;
						
					}
					.follow-us span{
						color: #91DAFF;
						float: left;
						font-family: arial;
						font-size: 19px;
						margin-left: 164px;
						padding: 12px;
					}
					
					.follow-us ul{
						float:left;
						list-style:none;
						margin:0;
						padding:0;
					}
					.follow-us ul li{
						float:left;
						margin-top:5px;
						display:inline;
					}
					.follow-us ul li a{
						float:left;
					}
					.follow-us ul li a img{
						float:left;
					}
					.copyright{
						float:left;
						width:100%;
					}
					.copyright p{
						width:100%;
						text-align:center;
						margin:5px 0;
						padding:5px;
						font-family:arial;
						font-size:12px;
						font-weight:bold;
					}
					</style>
					</head>
					<body>
					<div class="main">
						<div class="wrapper">
						<div class="inner">
							<p>Hello,</p>
							<p>Thank you for registering with the <strong>Resume Consulting!</strong></p>
							<p>Please click <a href="'.base_url().'activation/activate/'.$activaton_link.'" target="_blank" >here</a> to activate your account.</p>
							<p>Please note: This link will expire in 6 Hours</p>
							<p>Have a great day and happy consulting!</p>								
							<p>The Resume Consulting team.</p>
							<div class="copyright"><p>&copy; 2013-2014 Resume Consulting. All Rights Reserved.</p></div>
						   </div>
						</div>
					</div>
					</body>
					</html>	
				';
			$from = "admin@resumeconsulting.com";				
			$headers  = 'MIME-Version: 1.0' . "\r\n";
			$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
			$headers .= "From: Resume Consulting <" . $from. ">\r\n";
			@mail($to,$subject,$message,$headers);
	}
	function generateUserToken($len=18)
	{
    	$link = substr(str_shuffle(str_repeat('0123456789abcdefghijklmnopqrstuvwxyz', $len)), 0, $len);
		$query = $this->db->query("Select * from activation where activation_link = '$link'");
		if($query->num_rows() < 1)
			return $link;
		else
		{
			$this->register_user->generateUserToken($len);
		}
	}
}
?>