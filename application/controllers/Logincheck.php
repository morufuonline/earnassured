<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/*require_once APPPATH . 'third_party/Facebook/autoload.php';
require_once APPPATH . 'third_party/Google/autoload.php';
require APPPATH . "third_party/twitter/autoload.php";
use Abraham\TwitterOAuth\TwitterOAuth;*/
class Logincheck extends CI_Controller 
{

	public function __construct() 
	{
		parent::__construct();
		//redirect(site_url());
		$this->load->model("login_model");
		$this->load->model("user_model");
		$this->load->model("home_model");
		$this->load->model("register_model");
	}
	public function pro() 
	{	
		
		$this->template->set_error_view("error/login_error.php");
		$this->template->set_layout("layout/login_layout.php");
		/*if ($this->user_model->check_block_ip()) {
			$this->template->error(lang("error_26"));
		}*/

		$config = $this->config->item("cookieprefix");
		if ($this->user->loggedin) {
			$this->template->error(lang("error_27"));
		}
		
		$email = $this->input->post("email", true);
		/*$captcha = $this->input->post("captcha", true);*/
		$pass = $this->common->nohtml($this->input->post("pass", true));
		$remember = $this->input->post("remember", true);

		if($this->settings->info->login_protect) {
			// Check user for 5 login attempts
			$s = $this->login_model->get_login_attempts($_SERVER['REMOTE_ADDR'], 
							$email, (15*60));
			if($s->num_rows() > 0) {
				$s = $s->row();
				if($s->count >=5) {
					$this->session->set_flashdata("globalmsg2","You have attempted to login too many times! Please wait 15 minutes before trying again.");
				//redirect(site_url('/login'));

				}
			}
		}

		if (empty($email) || empty($pass)) {
			$this->template->error(lang("error_28"));
		}

		$login = $this->login_model->getUserByEmail($email);
		if ($login->num_rows() == 0) {
			$login = $this->login_model->getUserByUsername($email);
			if($login->num_rows() == 0) {
				$this->login_protect($email);
				$this->session->set_flashdata("globalmsg2","That Email/Username Does not Exist");
				redirect(site_url());
			}
		}
		/*if (!$this->settings->info->disable_captcha) {
				if ($captcha != $_SESSION['sc']) {
				$this->session->set_flashdata("globalmsg2","Invalid Captcha");
				redirect(site_url('/login'));
				}
			}
*/
		$r = $login->row();
		$userid = $r->id;
		$email = $r->email;
		$phpass = new PasswordHash(12, false);
    // echo $r->password;
       $login = $this->login_model->getUser($email,$pass);
       /*foreach($login->result() as $dbpass)
       {
       	 	if(strcmp($pass,$dbpass->password)!='0')
       	 	{
       	 		$this->login_protect($email);
    			$this->template->error(lang("error_29"));
       	 	}
       }*/
		if ($login->num_rows() == 0) {
                 $this->login_protect($email);
    		$this->session->set_flashdata("globalmsg2","Wrong Credential or Account Is Not Activated");
    		redirect(site_url());
               }

    	/*if (!$phpass->CheckPassword($pass, $r->password)) {
    		$this->login_protect($email);
    		$this->template->error(lang("error_29"));
    	}*/

    	/*if($this->settings->info->activate_account) 
    	{
    		if(!$r->active) {
    			$this->template->error(lang("error_72") . "<a href='".
    				site_url("register/send_activation_code/" . $r->ID . "/" .
    				 urlencode($r->email)).
    				"'>".lang("error_73") ."</a> " . lang("error_74"));
    		}
    	}*/

		// Generate a token
		$token = rand(1,100000) . $email;
		$token = md5(sha1($token));

		// Store it
		$this->login_model->updateUserToken($userid, $token);

		// Create Cookies
		if ($remember == 1) {
			$ttl = 3600*24*31;
		} else {
			$ttl = 3600*24*31;
		}

		setcookie($config . "un", $email, time()+$ttl, "/");
		setcookie($config . "tkn", $token, time()+$ttl, "/");

		redirect(site_url('/dashboard'));
	}

}

?>