<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Coming extends CI_Controller 
{

	public function __construct() 
	{
		parent::__construct();
		$this->load->model("attendance");
		$this->load->model("Provide_help");
		$this->load->model("Referel_model");
		$this->load->model("Setphdynamic");
		$this->load->model("home_model");
		$this->load->model("register_model");
		$this->load->helper('common');
		$this->load->model("user_model");
		$this->lang->load('error_lang');
		/*if(!$this->user->loggedin)
		 {
			redirect(site_url("Login"));
		}*/
		
		
		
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
		if (isset($_POST['email'])) {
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
			

			if (!$this->settings->info->disable_captcha) {
				if ($captcha != $_SESSION['sc']) {
					$fail = lang("error_55");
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
							site_url("register/activate_account/" . $activate_code . 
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
					"password" => $pass,
					"email" => $email,
					"full_name" => $first_name.$last_name,
					"date" => $date2,
					"phone" => $phone,
					"leva" => $sponser,
					"status" => '1',
					"referer" => $referer,
					"bitcoin"=>$bitcoin,
					"bankname"=>$this->input->post("bankname"),
					"accountname" => $this->input->post("accountname")
					)
				);
					/*"bitcoin"=>$bitcoin,*/
						/*	"bankname"=>$this->input->post("bankname"),
					"accountname" => $this->input->post("accountname"),
					"ifsccode"=>$this->input->post("ifsccode"),
					"accountno"=>$this->input->post("accountno")*/
				$result2 = $this->register_model->addscore(array(
					"user_id" => $userid,
					"score" => '100') );
				

				// Check for any default user groups
				//$default_groups = $this->user_model->get_default_groups();
			//	foreach($default_groups->result() as $r) {
				//	$this->user_model->add_user_to_group($userid, $r->ID);
			//	}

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
				redirect(site_url());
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
		$this->load->view("coming/index.php", array(
			"cap" => $cap,
			"email" => $email,
			"first_name" => $first_name,
			"last_name" => $last_name,
		    'fail' => $fail,
		    'referer' => $referer,
		    "username" => $username,
		    "country"=>$countries));
	}
}
?>