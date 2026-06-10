<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Provide extends CI_Controller 
{
	public function __construct() 
	{
		parent::__construct();
		$this->load->model("attendance");
		$this->load->model("Provide_help");
			$this->load->model("home_model");
		if(!$this->user->loggedin) {
			redirect(site_url("Login"));
		}
		$this->template->loadData("activeTab", 
			array("provide" => array("general" => 1)));
	}

	public function index()
	{
		if(isset($_POST['channel']))
		{
			global $accountstatus; // variable to check wheather user enter their account detail or not
			$user_id = $this->user->info->ID;
			$accountcheck = $this->Provide_help->checkaccount(array('id'=>$user_id)); // fetching the account detail from users table
			foreach ($accountcheck as $account) 
			{
				if($account->bitcoin !='')
				{
					$accountstatus = 1;
				}
				else
				{
					$accountstatus = 0;
				}				
			}
			if($accountstatus == 1)
			{
			$result4 = $this->Provide_help->bidamount(array("user_id"=>$user_id));
			
			foreach($result4 as $row)
			{
				if($row->amount_off != '')
				{

				if($this->input->post('amount') >= $row->amount_off)
				{
				$startdate = date("Y-m-d");
				$time = strtotime($startdate);
				$enddate = date("Y-m-d", strtotime("+1 month", $time));
				$result = $this->Provide_help->checkprofile(array("id"=>$user_id));
				foreach($result as $row)
				{

					if($row->profile_pic == '')
					{
						$yieldamount = $this->input->post('amount')*0.3 + $this->input->post('amount');
					}
					else
					{
						$yieldamount = $this->input->post('amount')/2 + $this->input->post('amount');
					}
				}
				$result3 = $this->Provide_help->checkhelp(array("user_id"=>$user_id));
				
				if($result3 == 0)
				{

				if($this->input->post('amount') >=50 && $this->input->post('amount')<=499)
				{
					$bonus = 20;
				}
				if($this->input->post('amount')>=500 && $this->input->post('amount')<=2999)
				{
					$bonus = 50;
				}
				if($this->input->post('amount')>=3000)
				{
					$bonus = 100;
				}
				}
				else
				{
					$bonus = 0;
				}

				$data=array("user_id" => $user_id,
					"amount_off" => $this->input->post('amount'),
					"yield_amount" => $yieldamount,
					"total_confirmed" => "0",
					"bonus" => $bonus,
					"start_date" => $startdate,
					"end_date" => $enddate,
					"status" => 'inprogress',
					"cred_score" => '5');
				$checkrequesthelp = $this->Provide_help->showhelps2count(array("user_id"=>$user_id,"amount_off"=>$this->input->post('amount'),"status"=>'inprogress'));
				if($checkrequesthelp > 0)
				{
					
					$getrequesthelp = $this->Provide_help->showhelps2(array("user_id"=>$user_id,"amount_off"=>$this->input->post('amount'),"status"=>'inprogress'));
					foreach ($getrequesthelp as $row) {
						$result = $this->Provide_help->updatehelp(array("ph_id"=>$row->ph_id),array("user_id"=>$user_id,"yield_amount"=>$yieldamount,"bonus"=>$bonus,"start_date"=>$startdate,"end_date"=>$enddate,"match_date"=>$startdate,"cred_score"=>'5'));
						
							redirect('provide/provide/transactionhistory');
						
					}
				}
				else
				{
					$result = $this->Provide_help->add_help($data);
					if($result>0)
					{
						$result2 = $this->Provide_help->updatescore($user_id,'5');

						redirect('provide/provide/transactionhistory');
					
					
					}
					else
					{
						echo 'error in the query';
					}
				}
			}
			else
			{

				echo "You Must Enter Amount Greater Than Your Previous Offered Amount";
				//redirect('provide/provide');
			}
			}
			else
			{	

				$startdate = date("Y-m-d");
				$time = strtotime($startdate);
				$enddate = date("Y-m-d", strtotime("+1 month", $time));
				$result = $this->Provide_help->checkprofile(array("id"=>$user_id));
				foreach($result as $row)
				{

					if($row->profile_pic == '')
					{
						$yieldamount = $this->input->post('amount')*0.3 + $this->input->post('amount');
					}
					else
					{
						$yieldamount = $this->input->post('amount')/2 + $this->input->post('amount');
					}
				}
				$result3 = $this->Provide_help->checkhelp(array("user_id"=>$user_id));
				
				if($result3 == 0)
				{

				if($this->input->post('amount') >=50 && $this->input->post('amount')<=499)
				{
					$bonus = 20;
				}
				if($this->input->post('amount')>=500 && $this->input->post('amount')<=2999)
				{
					$bonus = 50;
				}
				if($this->input->post('amount')>=3000)
				{
					$bonus = 100;
				}
				}
				else
				{
					$bonus = 0;
				}

				$data=array("user_id" => $user_id,
					"amount_off" => $this->input->post('amount'),
					"yield_amount" => $yieldamount,
					"total_confirmed" => "0",
					"bonus" => $bonus,
					"start_date" => $startdate,
					"end_date" => $enddate,
					"status" => 'inprogress',
					"cred_score" => '5');
				$checkrequesthelp = $this->Provide_help->showhelps2count(array("user_id"=>0,"amount_off"=>$this->input->post('amount'),"status"=>'inprogress'));
				if($checkrequesthelp > 0)
				{
					$getrequesthelp = $this->Provide_help->showhelps2(array("user_id"=>0,"amount_off"=>$this->input->post('amount'),"status"=>'inprogress'));
					foreach ($getrequesthelp as $row) {
						$result = $this->Provide_help->updatehelp(array("ph_id"=>$row->ph_id),array("user_id"=>$user_id,"yield_amount"=>$yieldamount,"bonus"=>$bonus,"start_date"=>$startdate,"end_date"=>$enddate,"match_date"=>$start_date,"cred_score"=>'5'));
						if($result>0)
						{
							redirect('provide/provide/transactionhistory');
						}
					}
				}
				else
				{
					$result = $this->Provide_help->add_help($data);
					if($result>0)
					{
						$result2 = $this->Provide_help->updatescore($user_id,'5');

						redirect('provide/provide/transactionhistory');
					
					
					}
					else
					{
						echo 'error in the query';
					}
				}	

			}

			}		

			}
			else // Redirect the user to Enter account detail if don't have account detail
			{
				redirect('account/account');
			}
			}
			else
			{
				$user_id = $this->user->info->ID;
				$result = $this->Provide_help->bidamount(array("user_id"=>$user_id));
			$this->template->loadData("activeLink", 
				array("newdonation" => array("general" => 1)));
			$this->template->loadContent("provide/index.php",array("bidamount"=>$result));
			}
	}
	
	public function makepayment()
	{
		$user_id = $this->user->info->ID;
		if($this->input->post("ph_id"))
		{
			$config['upload_path'] = 'uploads';
		    $config['allowed_types'] = 'gif|jpg|jpeg|png|pdf';
		    $config['max_size'] = '5000';
		    $this->load->library('upload', $config);
		    if ( ! $this->upload->do_upload('pic')) {
		        echo $this->upload->display_errors();
		    } else {
		   	  //here $file_data receives an array that has all the info
			  //pertaining to the upload, including 'file_name'
		        $file_data = $this->upload->data();
		        $file = array('proof'=> $file_data['file_name'],
		        	"payment_confirm"=>'awaiting'
		        );
		        $data = array('ph_id' => $this->input->post("ph_id"));
		        $result = $this->Provide_help->uploadproof($data,$file);
		        redirect('/provide/provide/makepayment');
		}
	}
		else
		{
		
		$result = $this->Provide_help->makepayment($user_id);
		$this->template->loadData("activeLink", 
			array("makepayment" => array("general" => 1)));
		$this->template->loadContent("provide/makepayment.php",array("result" => $result));
		}
	}
	public function transactionhistory()
	{
		$user_id = $this->user->info->ID;
		if(isset($_POST['ph_id']))
		{
			$result = $this->Provide_help->deductscore($user_id,'5');
			if($result>0)
			{
				$result2 = $this->Provide_help->deletehelp(array("ph_id"=>$this->input->post('ph_id')));
				if($result2>0)
				{
					redirect('provide/provide/transactionhistory');
				}
			}
		}
		$user_id = $this->user->info->ID;
		$this->template->loadData("activeLink", 
			array("transactionhistory" => array("general" => 1)));
		$result = $this->Provide_help->showhelps(array("user_id"=>$user_id));
		$this->template->loadContent("provide/transactionhistory.php",array("result" => $result));
	}
	public function allpayment()
	{	$user_id = $this->user->info->ID;
		$result = $this->Provide_help->makepayment($user_id);
		$this->template->loadData("activeLink", 
			array("allpayment" => array("general" => 1)));
		$this->template->loadContent("provide/allpayment.php",array("result" => $result));
	}
	/*public function writetestrequest()
	{
		$this->template->loadData("activeLink", 
			array("writetestrequest" => array("general" => 1)));
		$this->template->loadContent("request/writetestrequest.php");
	}*/
}