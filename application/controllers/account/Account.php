<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Account extends CI_Controller 
{

	public function __construct() 
	{
		parent::__construct();
		$this->load->model("attendance");
		$this->load->model("accountupdate");
		$this->load->model("user_model"); 
		
		$this->load->model("home_model");
		$this->load->model("Provide_help");
		if(!$this->user->loggedin) {
			redirect(site_url("Login"));
		}
		
		
	}

	public function index()
	{
		$user_id = $this->user->info->ID;
		if($this->input->post("bitcoin"))
		{
			$bitcoin = $this->input->post("bitcoin");
			$result = $this->accountupdate->addurl(array("id"=>$user_id),array("bitcoin"=>$this->input->post("bitcoin")));
			$email_template = $this->home_model->get_email_template(9);
				if($email_template->num_rows() == 0) 
				{
					$this->template->error(lang("error_48"));
				}
				$email_template = $email_template->row();
				$result6 = $this->Provide_help->getuser();
				foreach($result6 as $row6)
				{
					if($row6->id == $user_id)
					{
						$email = $row6->email;
					$email_template->message = $this->common->replace_keywords(array(
						"[NAME]" => $row6->username,
						"[SITE_NAME]" =>  $this->settings->info->site_name
						),
					$email_template->message);
						$this->common->send_email($email_template->title,
					 $email_template->message, $email);
					}
					
					
				}
			$this->session->set_flashdata('bitcoinsuccess', 'THANK YOU FOR UPDATING YOUR PAYMENT CHANNEL');
			redirect('account/account/');
		
		}
			if($this->input->post("bankname"))
		{
		   
			$result = $this->accountupdate->addurl(array("id"=>$user_id),array("bankname"=>$this->input->post("bankname"),"accountname" => $this->input->post("accountname")));
			$email_template = $this->home_model->get_email_template(9);
				if($email_template->num_rows() == 0) 
				{
					$this->template->error(lang("error_48"));
				}
				$email_template = $email_template->row();
				$result6 = $this->Provide_help->getuser();
				foreach($result6 as $row6)
				{
					if($row6->id == $user_id)
					{
						$email = $row6->email;
						$email_template->message = $this->common->replace_keywords(array(
						"[NAME]" => $row6->username,
						"[SITE_NAME]" =>  $this->settings->info->site_name
						),
					$email_template->message);
						$this->common->send_email($email_template->title,
					 $email_template->message, $email);
					}
					
					
				}
				$this->session->set_flashdata('perfectmoneysuccess', 'THANK YOU FOR UPDATING YOUR PAYMENT CHANNEL');
			redirect('account/account/');
			
		}
		if($this->input->post("bankname2"))
		{
		   
			$result = $this->accountupdate->addurl(array("id"=>$user_id),array("bankname2"=>$this->input->post("bankname2"),"accountname2" => $this->input->post("accountname2"),"accountno2"=>$this->input->post("accountno2")));
			$email_template = $this->home_model->get_email_template(9);
				if($email_template->num_rows() == 0) 
				{
					$this->template->error(lang("error_48"));
				}
				$email_template = $email_template->row();
				$result6 = $this->Provide_help->getuser();
				foreach($result6 as $row6)
				{
					if($row6->id == $user_id)
					{
						$email = $row6->email;
						$email_template->message = $this->common->replace_keywords(array(
						"[NAME]" => $row6->username,
						"[SITE_NAME]" =>  $this->settings->info->site_name
						),
					$email_template->message);
						$this->common->send_email($email_template->title,
					 $email_template->message, $email);
					}
					
					
				}
				$this->session->set_flashdata('localsuccess', 'THANK YOU FOR UPDATING YOUR PAYMENT CHANNEL');
			redirect('account/account/');
			
		}
	
		else
		{
			$result = $this->accountupdate->showurl(array("id"=>$user_id));
			$userdetail = $this->user_model->get_user_by_id($user_id);
		$this->template->loadData("activeLink", 
			array("accountdetails" => array("general" => 1)));
		$this->template->loadContent("account/index.php",array("result" => $result,"userdetail"=>$userdetail->result()));
		}
	}
	public function updatebank()
	{
	   
	   
	}
	
	public function profilemanagement()
	{
		$user_id = $this->user->info->ID;
		if($this->input->post("phone"))
		{
			$result = $this->accountupdate->updatephone(array("id"=>$user_id),array("phone"=>$this->input->post("phone")));
				
					redirect('account/account/profilemanagement');
			
		}
		
		else
		{

		$user_id = $this->user->info->ID;
		$result = $this->accountupdate->showurl(array("id"=>$user_id));
		$this->template->loadData("activeLink", 
			array("profilemanagement" => array("general" => 1)));
		$this->template->loadContent("account/profilemanagement.php",array("result" => $result));
		 }
	}
	public function profilepicupload()
	{
		$this->load->model("register_model");
		$this->load->model("user_model");
		$this->load->helper('email');
		$this->load->library("upload");
		echo $old_image = $this->common->nohtml($this->input->post("hidden_image"));
 
if ($this->settings->info->avatar_upload) {
			if ($_FILES['userfile']['size'] > 0) {
				$this->upload->initialize(array( 
			       "upload_path" => 'uploads',
			       "overwrite" => FALSE,
			       "max_filename" => 300,
			       "encrypt_name" => TRUE,
			       "remove_spaces" => TRUE,
			       "allowed_types" => $this->settings->info->file_types,
			       "max_size" => $this->settings->info->file_size,
			       "xss_clean" => TRUE,

			    ));

			    if (!$this->upload->do_upload()) {
			    	$this->template->error(lang("error_21")
			    	.$this->upload->display_errors());
			    }

			    $data = $this->upload->data();

			     $image = $data['file_name'];
			} else {
				$image= $this->user->info->avatar;
			}
		} else {
			$image= $this->user->info->avatar;
		}

if($image=="0"){
	$image= $old_image;
}
$this->user_model->update_user($this->user->info->ID, array(
			"profile_pic" => $image		)
		);
$this->session->set_flashdata("globalmsg", lang("success_22"));
		redirect(site_url("account/account/profilemanagement"));
	}
	public function passwordchange()
	{
		$user_id = $this->user->info->ID;
		
		$this->template->loadData("activeLink", 
			array("passwordchanage" => array("general" => 1)));
		$this->template->loadContent("account/passwordmanagement.php");
	}
	public function passwordchangeconfirm()
	{
		$current_password = $this->common->nohtml($this->input->post("current_password"));
		$new_pass1 = $this->common->nohtml($this->input->post("new_pass1"));
		$new_pass2 = $this->common->nohtml($this->input->post("new_pass2"));
       
		if(empty($new_pass1)) $this->template->error(lang("error_45"));
		if($new_pass1 != $new_pass2) $this->template->error(lang("error_22"));

		/*$phpass = new PasswordHash(12, false);
    	if (!$phpass->CheckPassword($current_password, $this->user->getPassword())) {
    		$this->template->error(lang("error_59"));
           echo $this->user->getPassword();
    	}
    	echo $this->user->getPassword();*/

    	//$pass = $this->common->encrypt($new_pass1);
    	$result = $this->user_model->getpassword(array("password"=>$current_password));
    	if($result == '0')
    	{
    		$this->template->error(lang("error_59"));
    	}
    	else
    	{
    		$this->user_model->update_user($this->user->info->ID, 
    		array("password" => $new_pass1));
    		$this->session->set_flashdata("globalmsg", lang("success_23"));
    	redirect(site_url("account/account/passwordchange"));
    	}
	}

	
}