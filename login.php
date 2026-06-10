<?php 
include 'api_config.php';
//include 'session.php';
include 'utlity.php';

$action = "";

	if(isset($_REQUEST['action']))
	{
		$action = $_REQUEST['action'];
	}

	if($action == "login")
	{
		if(isset($_REQUEST['email']) && isset($_REQUEST['password']))
		{
			login($_REQUEST['email'], $_REQUEST['password']);
		}
		else 
		{
			jsonResult('false', 'All field are required', '');
		}
	}
	
	function login($email, $password)
	{
		//$password=md5($password);
		$query = mysql_query("select * from users where username = '$email' or email = '$email' And active = '1'");
		$rows = mysql_num_rows($query);
		$rows1 = mysql_fetch_array($query);

		$password1 = $rows1['password'];
		if ($rows == 1) 
		{
			if($password != $password1)
			{
				jsonResult('false', 'Incorrect Password', '' );
			}
			else
			{
				//$_SESSION['login_user']=$email;

				$data = array(
					'id'=> $rows1['id'],
					'name'=> $rows1['full_name'],
					'username'=> $rows1['username'],
					'password'=> $rows1['password'],
					'mobile'=> $rows1['phone'],
					'email'=> $rows1['email'],
					'leva'=> $rows1['leva'],
					'bitcoin'=> $rows1['bitcoin'],
				);
				jsonResult('true', 'Login Success', $data );
			}
		}
		else 
		{
			jsonResult('false', 'That Email/Username Does not Exist', '');

		}
		
	}

	if($action == 'forgetpassword')
	{
		 if(isset($_REQUEST['email']))
		 {
			forgetpassword($_REQUEST['email']); 
		 }
		 else
		 {
			 jsonResult('false', 'Invalid Email Address', '' );
			
		 }
	}
	function  forgetpassword($forgetpassword)
	{
		//$forgetpassword = $_REQUEST['email'];
			 
			 $query=mysql_query("select email,username from users where email = '$forgetpassword'");
			$row=mysql_fetch_assoc($query);
			$email =$row['email'];
			$name =$row['username'];
			
			$newforget_password1 = generate_random_string(8);
			if($email == $forgetpassword)
			{
				$to = $forgetpassword;
				$subject = 'New password';
				$headers = "From: test@gmail.com \r\n";
				$headers .= "MIME-Version: 1.0\r\n";
				$headers .= "Content-Type: text/html; charset=ISO-8859-1\r\n";
				 $message = 'Email '.$email." ".'Name '.$name." ".'New Password '.$newforget_password1;
				if (filter_var($forgetpassword, FILTER_VALIDATE_EMAIL)) 
				{ // this line checks that we have a valid email address
					mail($to, $subject, $message, $headers); //This method sends the mail.
						$query=mysql_query("update users set password='$newforget_password1' where email = '$forgetpassword'");
						jsonResult('true', 'An email was sent to your account with instructions on how to reset your password!', '' );	
				}
			}
			else
			{
				jsonResult('false', 'Email id not exits', '' );
			}
	}
	
//http://localhost/all_root_api/api.php?action=register&email=amar@gmail.com&username=1234amar&password=123456&first_name=amar&last_name=jain&phone=1234567890&leva=india&bitcoin=bangalore
if($action == "register")
{
	if(isset($_REQUEST['email']) && isset($_REQUEST['username']) && isset($_REQUEST['password']) && isset($_REQUEST['first_name']) && isset($_REQUEST['last_name'])
	&& isset($_REQUEST['phone']) && isset($_REQUEST['leva']) && isset($_REQUEST['bitcoin']))
	{
		$email = $_REQUEST['email'];
		$username = $_REQUEST['username'];
		$password = $_REQUEST['password'];
		$full_name = $_REQUEST['first_name']." ".$_REQUEST['last_name'] ;
		$phone = $_REQUEST['phone'];
		$leva = $_REQUEST['leva'];
		$bitcoin = $_REQUEST['bitcoin'];

			 $query = mysql_query("SELECT * FROM users WHERE username='$username' OR email='$email'");
		 $qry = mysql_fetch_assoc($query);
		 
		 $getusername=$qry['username'];
		 $getemail=$qry['email'];
		 
		 if($username == $getusername )
		 {
			 jsonResult('false', 'UserName Exist', '' );
		 }
		 elseif($email == $getemail)
		 {
			   jsonResult('false', 'That email address is already in use!', '' );
		 }
		else
		{
		
			$IP = $_SERVER['REMOTE_ADDR'];
			$joined = time();
			$joined_date = date("n-Y");
			$query11 = mysql_query("insert into users (email,username,password,full_name,phone,bitcoin,leva,ip,joined,joined_date) values ('$email','$username','$password','$full_name','$phone','$bitcoin','$leva','$IP','$joined','$joined_date')");
			$to = $email;
			$subject = 'User Registration';
			$headers = "From: test@gmail.com \r\n";
			$headers .= "MIME-Version: 1.0\r\n";
			$headers .= "Content-Type: text/html; charset=ISO-8859-1\r\n";
			$message = 'Email '.$email." ".'UserName '.$username." ".'Password '.$password;
			
		$last_insert_id = mysql_insert_id();
		$query = mysql_query("select * from users where id = '$last_insert_id'");
		$rows1 = mysql_fetch_assoc($query);
		
			if (filter_var($email, FILTER_VALIDATE_EMAIL)) 
			{ // this line checks that we have a valid email address
				mail($to, $subject, $message, $headers); //This method sends the mail.
				$data = array(
					'id'=> $rows1['id'],
					'name'=> $rows1['full_name'],
					'username'=> $rows1['username'],
					'password'=> $rows1['password'],
					'mobile'=> $rows1['phone'],
					'email'=> $rows1['email'],
					'bitcoin'=> $rows1['bitcoin'],
					'leva'=> $rows1['leva'],
				);
				jsonResult('true', 'You have successfully registered an account! An email has been sent to your email address containing a link required to click to activate your account.', $data );
			
			}
			else
			{
				jsonResult('false', 'Invalid Email, please provide an correct email.', '' );
			}
		}
	}
	else
	{
		jsonResult('false', 'All field are required', '' );
	}
 }
 // http://earnassured.ecoveeducation.com/Api/api.php?action=ckeckusername&username=anoop
 if($action == 'ckeckusername')
 { 
	if(isset($_REQUEST['username']))
	{
		$username = $_REQUEST['username'];
		$query = mysql_query("SELECT * FROM users WHERE username='$username'");
		$qry = mysql_fetch_assoc($query);
		 
		$getusername=$qry['username'];
		if($username == $getusername)
		{
			jsonResult('false', $username.' is already in use!', '' );
		}
		else
			jsonResult('true', 'Available!', '' );
}
 }
 
 if($action == 'facebookregister')
 {
	 if(isset($_REQUEST['email']) && isset($_REQUEST['username']) && isset($_REQUEST['profile_pic']) && isset($_REQUEST['first_name']) && isset($_REQUEST['last_name']) && isset($_REQUEST['leva']) && isset($_REQUEST['bitcoin']))
	{
		$email = $_REQUEST['email'];
		$username = $_REQUEST['username'];
		$full_name = $_REQUEST['first_name']." ".$_REQUEST['last_name'] ;
		$profile_pic = $_REQUEST['profile_pic'];
		$leva = $_REQUEST['leva'];
		$bitcoin = $_REQUEST['bitcoin'];
		$IP = $_SERVER['REMOTE_ADDR'];
		$joined = time();
		$joined_date = date("n-Y");
			 $query = mysql_query("SELECT * FROM users WHERE username='$username' OR email='$email'");
		 $qry = mysql_fetch_assoc($query);
		 
		 $getusername=$qry['username'];
		 $getemail=$qry['email'];
		 
		 if($username == $getusername || $email == $getemail)
		 {
		 	$data = array(
					'id'=> $qry['id'],
					'name'=> $qry['full_name'],
					'username'=> $qry['username'],
					'email'=> $qry['email'],
					'country'=>$qry['leva'],
					'profile_pic' => $qry['profile_pic'],
					'bitcoin' => $qry['bitcoin'],
				);
			 jsonResult('true', 'success', $data );
		 }
		else
		{
			$query11 = mysql_query("insert into users (email,username,full_name,bitcoin,leva,ip,joined,joined_date,profile_pic) values ('$email','$username','$full_name','$bitcoin','$leva','$IP','$joined','$joined_date','$profile_pic')");
			$last_insert_id = mysql_insert_id();
		$query = mysql_query("select * from users where id = '$last_insert_id'");
		$rows1 = mysql_fetch_assoc($query);
				$data = array(
					'id'=> $rows1['id'],
					'name'=> $rows1['full_name'],
					'username'=> $rows1['username'],
					'password'=> $rows1['password'],
					'mobile'=> $rows1['phone'],
					'email'=> $rows1['email'],
					'bitcoin'=> $rows1['bitcoin'],
					'leva'=> $rows1['leva'],
					'profile_pic' => $rows1['profile_pic'],
				);
				
		
		jsonResult('true', 'User Insert', $data );
		}
	}
	else
	{
		jsonResult('false', 'All field are required', '' );
	}
 }
 // http://earnassured.ecoveeducation.com/Api/api.php?action=twitterregister&username=anoop&profile_pic=&bitcoin=bangalore
 // http://earnassured.ecoveeducation.com/Api/api.php?action=twitterregister&username=anoop1&profile_pic=&bitcoin=bangalore
 if($action == 'twitterregister')
 {
	 if(isset($_REQUEST['profile_pic']) && isset($_REQUEST['username']) && isset($_REQUEST['leva']) && isset($_REQUEST['last_name']) && isset($_REQUEST['email']) && isset($_REQUEST['bitcoin']) && isset($_REQUEST['first_name']))
	{
		
		$username = $_REQUEST['username'];
		$full_name = $_REQUEST['first_name']." ".$_REQUEST['last_name'] ;
		 $profile_pic = $_REQUEST['profile_pic'];
		$leva = $_REQUEST['leva'];
		$bitcoin = $_REQUEST['bitcoin'];
		 $IP = $_SERVER['REMOTE_ADDR'];
		$joined = time();
		$joined_date = date("n-Y");
		
		if(isset($_REQUEST['email']))
		{
			$email = $_REQUEST['email'];
		}
		else
		{
			$email = "";
		}

			 $query = mysql_query("SELECT * FROM users WHERE username ='$username' OR email='$email'");
		 $qry = mysql_fetch_assoc($query);
		 
		 $getusername=$qry['username'];
		 $getemail=$qry['email'];
		 
		 if($username == $getusername)
		 {
		 	$data = array(
					'id'=> $qry['id'],
					'username'=> $qry['username'],
					'email'=> $qry['email'],
					'profile_pic' => $qry['profile_pic'],
					'bitcoin' => $qry['bitcoin'],
				);
			 jsonResult('true', 'success', $data );
		 }
		else
		{
			
			$query11 = mysql_query("insert into users (username,full_name,profile_pic,leva,bitcoin,ip,joined,joined_date,email) 
			values ('$username','$full_name','$profile_pic','$leva','$bitcoin','$IP','$joined','$joined_date','$email')");
			$last_insert_id = mysql_insert_id();
		$query = mysql_query("select * from users where id = '$last_insert_id'");
		$rows1 = mysql_fetch_assoc($query);
				$data = array(
					'id'=> $rows1['id'],
					'name'=> $rows1['full_name'],
					'username'=> $rows1['username'],
					'password'=> $rows1['password'],
					'mobile'=> $rows1['phone'],
					'email'=> $rows1['email'],
					'bitcoin'=> $rows1['bitcoin'],
					'leva'=> $rows1['leva'],
					'profile_pic' => $rows1['profile_pic'],
				);
		jsonResult('true', 'User Insert', $data );
		
		}
	}
	else
	{
		jsonResult('false', 'All field are required', '' );
	}
 }
 
	function generate_random_string($length = 10) 
	{
		$alphabets = range('A','Z');
		$numbers = range('0','9');
		$additional_characters = array('_','.');
		$final_array = array_merge($alphabets,$numbers,$additional_characters);  
		$password = '';
		while($length--) 
		{
		  $key = array_rand($final_array);
		  $password .= $final_array[$key];
		}
	  
		return $password;
   }
