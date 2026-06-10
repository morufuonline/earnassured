<?php
 if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Register extends CI_Controller 
{

	public function __construct() 
	{
		parent::__construct();
		$this->load->model("register_model");
		$this->load->model("user_model");
		$this->load->model("home_model");
	}

	public function index()
	{


		if ($this->user_model->check_block_ip()) {
			$this->template->error(lang("error_26"));
		}
		$segments = $this->uri->segment_array();
		$this->template->set_error_view("error/login_error.php");
		$this->template->set_layout("layout/login_layout.php");
		if ($this->settings->info->register) {
			$this->template->error(lang("error_54"));
		}

		$this->template->loadExternal(
			'<script type="text/javascript" src="'
			.base_url().'scripts/custom/check_username.js" /></script>'
		);

		if ($this->user->loggedin) {
			$this->template->error(
				lang("error_27")
			);
		}
		$this->load->helper('email');

		$email = "";
		$name = "";
		$username = "";
		$fail = "";
		$first_name = "";
		$last_name = "";
		$referer = isset($segments[2]) && $segments[2] == 'referer'?(isset($segments[3])?$segments[3]:''):'';
		if (isset($_POST['s'])) {
			$email = $this->input->post("email", true);
			$first_name = $this->common->nohtml(
				$this->input->post("first_name", true));
			$last_name = $this->common->nohtml(
				$this->input->post("last_name", true));
			$pass = $this->common->nohtml(
				$this->input->post("password", true));
			$pass2 = $this->common->nohtml(
				$this->input->post("password2", true));
			$captcha = $this->input->post("captcha", true);
			$username = $this->common->nohtml(
				$this->input->post("username", true));
			$referer = $this->common->nohtml(
				$this->input->post("referer", true));
			$bitcoin = $this->input->post("bitcoin",true);
			$phone = $this->input->post("phone",true);
			$sponser = $this->input->post("sponser",true);
			$refemail = $this->input->post("refemail",true);


			if (strlen($username) < 3) $fail = "error_31";

			if (!preg_match("/^[a-z0-9_]+$/i", $username)) {
				$fail = lang("error_15");
			}

			if (!$this->register_model->check_username_is_free($username)) {
				$fail = lang("error_16");
			}

			// Check referrer name is valid or not
			//var_dump($this->register_model->check_username_is_free($referer)); die;
if($referer!='')
			{

			if ($this->register_model->check_username_is_free($referer)) {
				$fail = lang("error_205");
			}
			}
			

		
			if ($pass != $pass2) $fail = lang("error_22");

			if (strlen($pass) <= 5) {
				$fail = lang("error_17");
			}

			if (strlen($first_name) > 25) {
				$fail = lang("error_56");
			}
			if (strlen($last_name) > 30) {
				$fail = lang("error_57");
			}

			if (empty($first_name) || empty($last_name)) {
				$fail = lang("error_58");
			}
			if(empty($phone))
			{
				$fail = lang("error_200");
			}
			if(empty($sponser))
			{
				$fail = lang("error_201");
			}
			/*if(empty($bitcoin))
			{
				$fail = lang("error_202");
			}*/
			if (empty($email)) {
				$fail = lang("error_18");
			}
			if(empty($pass) or empty($pass2))
			{
				$fail = lang("error_203");
			}
			if($pass != $pass2)
			{
				$fail = lang("error_204");	
 			}
			if (!valid_email($email)) {
				$fail = lang("error_19");
			}
			if($refemail!='')
			{
			$query="select * from users where email='".$refemail."'";
			$ref = $this->db->query($query);
			$refcount = $ref->num_rows();
			if($refcount==0)
			{
				$fail = "Referral Email Does'nt Exist";
			}
			else
			{
				$refresult = $ref->result();
				foreach($refresult as $row)
				{
					$referer = $row->username;
				}
			}
		}
			if (!$this->register_model->checkEmailIsFree($email)) {
				$fail = lang("error_20");
			}
			if (empty($fail)) {

				
				$active = 1;
				$activate_code = "";
				$success =  lang("success_20");

				if($this->settings->info->activate_account) {
					$active = 0;
					$activate_code = md5(rand(1,10000000000) . "fhsf" . rand(1,100000));
					$success = lang("success_33");

					// Send email
					$this->load->model("home_model");
					$email_template = $this->home_model->get_email_template(2);
					if($email_template->num_rows() == 0) {
						$this->template->error(lang("error_48"));
					}
					$email_template = $email_template->row();

					$email_template->message = $this->common->replace_keywords(array(
						"[NAME]" => $username,
						"[SITE_URL]" => site_url(),
						"[EMAIL_LINK]" => 
							site_url("activate/activate_account/" . $activate_code . 
								"/" . $username),
						"[SITE_NAME]" =>  $this->settings->info->site_name
						),
					$email_template->message);

					$this->common->send_email($email_template->title,
						 $email_template->message, $email);
				}
				
				$date2 = date('y-m-d');
				$userid = $this->register_model->add_user(array(
					"username" => $username,
					"activate_code" => $activate_code,
					"active"=>$active,
					"password" => $pass,
					"email" => $email,
					"full_name" => $first_name." ".$last_name,
					"date" => $date2,
					"phone" => $phone,
					"leva" => $sponser,
					"status" => '1',
					"referer" => $referer
					)
				);
				$result2 = $this->register_model->addscore(array(
					"user_id" => $userid,
					"score" => '100') );
				

				// Check for any default user groups
				//$default_groups = $this->user_model->get_default_groups();
			//	foreach($default_groups->result() as $r) {
				//	$this->user_model->add_user_to_group($userid, $r->ID);
			//	}

				/*echo '<pre>';
				print_r($email_template->message);die;*/

				$email_template = $this->home_model->get_email_template(3);
				if($email_template->num_rows() == 0) {
			$this->template->error(lang("error_48"));
		}
		$email_template = $email_template->row();

		$email_template->message = $this->common->replace_keywords(array(
			"[NAME]" => $username,
			"[SITE_URL]" => site_url(),
			"[EMAIL_LINK]" => 
				site_url("login/forgotpw/"),
			"[SITE_NAME]" =>  $this->settings->info->site_name
			),
		$email_template->message);

		$this->common->send_email($email_template->title,
			 $email_template->message, $email);
				$this->session->set_flashdata("globalmsg", $success);
				redirect(site_url("login"));
			}

		}


		$this->load->helper("captcha");
		$rand = rand(4000,100000);
		$_SESSION['sc'] = $rand;
		$vals = array(
		    'word' => $rand,
		    'img_path' => './images/captcha/',
		    'font_path' => './images/captcha/font/captcha4.ttf',
    		'img_url' => base_url() . 'images/captcha/',
		    'img_width' => 280,
		    'img_height' => 60,
		    'expiration' => 7200
		    );
		$countries = $this->register_model->showcountry();
		$cap = create_captcha($vals);
		$this->template->loadContent("register/index.php", array(
			"cap" => $cap,
			"email" => $email,
			"first_name" => $first_name,
			"last_name" => $last_name,
		    'fail' => $fail,
		    'referer' => $referer,
		    "username" => $username,
		    "country"=>$countries));
	}

	public function add_username() 
	{
		$this->template->loadExternal(
			'<script type="text/javascript" src="'
			.base_url().'scripts/custom/check_username.js" /></script>'
		);
		if (!$this->user->loggedin) {
			$this->template->error(
				lang("error_1")
			);
		}
		$this->template->loadContent("register/add_username.php", array());
	}

	public function add_username_pro() 
	{
		$this->load->helper('email');
		$email = $this->input->post("email", true);
		$password = $this->input->post("password");
		$username = $this->common->nohtml(
				$this->input->post("username", true));
		if (strlen($username) < 3) $fail = lang("error_14");

		if (!preg_match("/^[a-z0-9_]+$/i", $username)) {
			$fail = lang("error_15");
		}

		if (!$this->register_model->check_username_is_free($username)) {
			$fail = lang("error_16");
		}
		if (empty($email)) {
			$fail = lang("error_18");
		}
		if(empty($password))
		{
			$fail = "Password Is Required";
		}
		if (!valid_email($email)) {
			$fail = lang("error_19");
		}

		if (!$this->register_model->checkEmailIsFree($email)) {
			$fail = lang("error_20");
		}

		if(!empty($fail)) $this->template->error($fail);

		$this->register_model
			->update_username($this->user->info->ID, $username, $email,$password);
		$this->session->set_flashdata("globalmsg",  lang("success_21"));
		redirect(site_url());
	}

	public function check_username() 
	{
		$username = $this->common->nohtml(
				$this->input->get("username", true));
		if (strlen($username) < 3) $fail = lang("error_14");

		if (!preg_match("/^[a-z0-9_]+$/i", $username)) $fail = lang("error_15");

		if (!$this->register_model->check_username_is_free($username)) {
			$fail="$username " . lang("ctn_243");
		}
		if (empty($fail)) {
			echo"<span style='color:#4ea117'>". lang("ctn_244")."</span>";
		} else {
			echo $fail;
		}
		exit();
	}

	public function activate_account($code, $username) 
	{
		redirect(site_url('activate/activate_account/'.$code.'/'.$username));
		$code = $this->common->nohtml($code);
		$username = $this->common->nohtml($username);

		$code = $this->user_model->get_verify_user($code, $username);
		if($code->num_rows() == 0) {
			$this->session->set_flashdata("globalmsg", 
			"Either Your Account Is Already Activated Or Invalid Acitvation Link");
			redirect(site_url("login"));
		}
		$code = $code->row();
		/*if($code->active) {
			$this->template->error(lang("error_69"));
		}
		*/
		$this->user_model->update_user($code->id, array(
			"active" => 1, 
			"activate_code" => ""
			)
		);
		

		$this->session->set_flashdata("globalmsg", 
			lang("success_34"));
		redirect(site_url("login"));
	}

	public function send_activation_code($userid, $email) 
	{
		$userid = intval($userid);
		$email = $this->common->nohtml(urldecode($email));

		// Check request
		$request = $this->user_model->get_user_event("email_activation_request");
		if($request->num_rows() > 0) {
			$request = $request->row();
			if($request->timestamp + (15*60) > time()) {
				$this->template->error(lang("error_70"));
			}
		}

		$this->user_model->add_user_event(array(
			"event" => "email_activation_request",
			"IP" => $_SERVER['REMOTE_ADDR'],
			"timestamp" => time()
			)
		);

		// Resend
		$user = $this->user_model->get_user_by_id($userid);
		if($user->num_rows() == 0) {
			$this->template->error(lang("error_71"));
		}
		$user = $user->row();
		if($user->email != $email) 
		{
			$this->template->error(lang("error_71"));
		}
		if($user->active) {
			$this->template->error(lang("error_71"));
		}
		// Send email
		$this->load->model("home_model");
		$email_template = $this->home_model->get_email_template(2);
		if($email_template->num_rows() == 0) {
			$this->template->error(lang("error_48"));
		}
		$email_template = $email_template->row();

		$email_template->message = $this->common->replace_keywords(array(
			"[NAME]" => $user->username,
			"[SITE_URL]" => site_url(),
			"[EMAIL_LINK]" => 
				site_url("activate/activate_account/" . $user->activate_code . 
					"/" . $user->username),
			"[SITE_NAME]" =>  $this->settings->info->site_name
			),
		$email_template->message);

		$this->common->send_email($email_template->title,
			 $email_template->message, $user->email);
		$this->session->set_flashdata("globalmsg", 
			lang("success_35"));
		redirect(site_url("login"));
	}

	function addScoreEntry()
	{
		$q = 'select * from users';
		$res = $this->db->query($q)->result();
		if(!empty($res))
			foreach($res as $r)
			{
				echo "<br/>".$r->id;
				// Check credit_score table entry for each user ID
				$q1 = 'select * from cred_score where user_id = '.$r->id;
				$res1 = $this->db->query($q1);
				if($res1->num_rows() == 0)
				{
					// Add entry for this user
					echo "<br />".
					$q2 = "Insert into cred_score set user_id = '".$r->id."', score = 100";
					$this->db->query($q2);
				}
			}
	}
}

?>