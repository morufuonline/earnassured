<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Request extends CI_Controller 
{

	public function __construct() 
	{
		parent::__construct();
		$this->load->model("attendance");
		$this->load->model("Provide_help");
		$this->load->model("Referel_model");
		$this->load->model("Setphdynamic");
		$this->load->model("home_model");
		$this->load->model("accountupdate");
		if(!$this->user->loggedin) {
			redirect(site_url("Login"));
		}
		$block = $this->Provide_help->getuser2(array('id'=>$this->user->info->ID));
		foreach($block as $blocks)
		{
			if($blocks->status == '0')
			{
				redirect(site_url('Block'));
			}
		}
		$this->template->loadData("activeTab", 
			array("request" => array("general" => 1)));
	}

	public function index()
	{
		
	if($this->input->post('provide_id'))
		{
			$user_id = $this->input->post('user_id');
			$commitment = $this->input->post('amount_off')*0.20;
			 $provide = "select * from provide where provide_id='".$this->input->post('provide_id')."'";
			 $provide = $this->db->query($provide);
			 $provideresult = $provide->result();
			 foreach ($provideresult as $provided) 
			 {$paymenttype = $provided->payment_type;
			 	if($provided->payment_type!='local')
			 	{
					$retain = $this->input->post('amount_off')*0.05;
					$total = $commitment + $retain;
				}
				else
				{
					$total = $commitment;
				}
			}
			$reqamount = $this->input->post('req_amount') - $total;
			$checkbonus = $this->Referel_model->showbonus(array("status"=>'0',"user_id"=>$user_id,"payment_type"=>$paymenttype)); // FOR CHECKING REFERAL BONUS
							
							if($checkbonus->num_rows() > 0)
							{
							$bonussum = $this->Referel_model->bonussum(array("status"=>'0',"user_id"=>$user_id)); // FOR CHECKING REFERAL BONUS

								foreach ($bonussum->result() as $sum) 
								{
								
								$bonus = $this->input->post('ref_bonus')+$sum->amount;
								}
							$updatebonus = $this->Referel_model->updatebonus(array("status"=>'0',"user_id"=>$user_id),array("status"=>"1","date_used"=>$startdate)); //FOR UPDATING REFERAL BONUS
							}
							else
							{
								$bonus = $this->input->post('ref_bonus');
							}
							$reqamount = $reqamount + $bonus; 
			$query = "insert into request set provide_id='".$this->input->post('provide_id')."',user_id='".$this->input->post('user_id')."',amount_off='".$this->input->post('amount_off')."',amount_req='".$reqamount."',outstanding='".$reqamount."',ref_bonus='".$this->input->post('ref_bonus')."',one_time_bonus='".$this->input->post('one_time_bonus')."',yield_amount='".$this->input->post('yield_amount')."',matching=''";
			 $this->db->query($query);
			 $updateprovide = "update provide set req_status='yes' where provide_id='".$this->input->post('provide_id')."'";
			 $this->db->query($updateprovide);

			 // RECOMITTMENT 20% OF PREVIOUSLY LEND HELP CODE STARTS HERE

			 $provide = "select * from provide where provide_id='".$this->input->post('provide_id')."'";
			 $provide = $this->db->query($provide);
			 $provideresult = $provide->result();
			 foreach ($provideresult as $provided) 
			 {
				$recommitedamount = $provided->amount_off;
				$recomited = $recommitedamount*0.20;
				$recomitoutstanding = $recommitedamount - $recomited;

				$release = $this->Setphdynamic->showrelease();
				foreach($release->result() as $releaseday)
				{
					$releasedays = $releaseday->days;
				}
				$startdate = date("Y-m-d");
				$time = strtotime($startdate);
				$enddate = date("Y-m-d", strtotime($startdate. ' + '.$releasedays.' days'));
				$result = $this->Provide_help->checkprofile(array("id"=>$user_id));
				foreach($result as $row)     // CHECKING PROFILE PIC AND GENERATING YIELD AMOUNT
					{
						if($row->profile_pic == '' && $provided->payment_type=='bitcoin')
						{
						$yield = $this->Setphdynamic->showyield(array("payment_type"=>"bitcoin","image"=>"no"));
							foreach($yield->result() as $amount)
							{
								$profit = $amount->per/100;
							}
						$yieldamount = $recommitedamount*$profit+$recommitedamount;
						$yieldamount2 = $recommitedamount*$profit;
						}
						if($provided->payment_type=='bitcoin' && $row->profile_pic!='')
						{
							$yield = $this->Setphdynamic->showyield(array("payment_type"=>"bitcoin","image"=>"yes"));
							foreach($yield->result() as $amount)
							{
								$profit = $amount->per/100;
							}
							$yieldamount = $recommitedamount*$profit+$recommitedamount;
							$yieldamount2 = $recommitedamount*$profit;
						}
					
						if($provided->payment_type=='perfect money' && $row->profile_pic!='')
						{
							$yield = $this->Setphdynamic->showyield(array("payment_type"=>"perfect money","image"=>"yes"));
							foreach($yield->result() as $amount)
							{
								$profit = $amount->per/100;
							}
							$yieldamount = $recommitedamount*$profit+$recommitedamount;
							$yieldamount2 = $recommitedamount*$profit;	
						}
						if($provided->payment_type=='perfect money' && $row->profile_pic=='')
						{
							$yield = $this->Setphdynamic->showyield(array("payment_type"=>"perfect money","image"=>"no"));
							foreach($yield->result() as $amount)
							{
								$profit = $amount->per/100;
							}

							$yieldamount = $recommitedamount*$profit+$recommitedamount;
							$yieldamount2 = $recommitedamount*$profit;
						}
	
					}
					$result3 = $this->Provide_help->checkhelp(array("user_id"=>$user_id));  //CHECKING WHEATHER USER ALREADY DONATED OR NOT
							
					if($result3 == 0)
					{
						if($provided->payment_type == 'perfect money')
						{
							$onetime = $this->Setphdynamic->showbonuslocal();
							foreach($onetime->result() as $onetimebonus)
							{
								$from = $onetimebonus->from;
								$to = $onetimebonus->to;
								$per = $onetimebonus->per;
								if($recommitedamount >=$from && $recommitedamount<=$to)
								{
									$bonus = $bonus+$per;
								}
							}

							
						}
						if($provided->payment_type == 'bitcoin')
						{
							$onetime = $this->Setphdynamic->showbonus();
							foreach($onetime->result() as $onetimebonus)
							{
								$from = $onetimebonus->from;
								$to = $onetimebonus->to;
								$per = $onetimebonus->per;
								if($recommitedamount >=$from && $recommitedamount<=$to)
							{
								$bonus = $bonus+$per;
							}
							}

							
						}
					}
					else
					{
						$bonus = 0;
					}

					$data=array("user_id" => $provided->user_id,
							"amount_off" => $recommitedamount,
							"yield_amount" => $yieldamount,
							"outstanding" => $recomitoutstanding,
							"one_time_bonus" => $bonus,
							"start_date" => $startdate,
							"end_date" => $enddate,
							"req_amount" => $yieldamount+$bonus,
							"req_status" =>'',
							"payment_type" => $provided->payment_type,
							"type"=>"recomit");
					$result = $this->Provide_help->add_help2($data);
					/*$date = date("Y-m-d");
					$match_date = $date;
					$dt = strtotime($date);
					$day = date("D", $dt);
					if(strtoupper($day)=='FRI')
					{
						$expire_date = date("Y-m-d", strtotime($date. '+3 days'));
					}
					else
					{
					$expire_date = date("Y-m-d", strtotime($date. '+2 days'));
					}
					$addpair = "insert into pair set provide_id='".$result."',req_id='0',user_id='".$provided->user_id."',paired_with='0',amount_off='".$recomited."',match_date='".$match_date."',expire_date='".$expire_date."',paid_date='',payment_confirm='',payment_type='".$provided->payment_type."',proof='',batch='',refuse='',ciproblem='',byy=''";
					$this->db->query($addpair);*/
										$email_template = $this->home_model->get_email_template(6); // RECOMITTMENT MAIL SENDS HERE
										if($email_template->num_rows() == 0) 
										{
											$this->template->error(lang("error_48"));
										}
										$email_template = $email_template->row();
										$result6 = $this->Provide_help->getuser();
										foreach($result6 as $row6)
										{
											if($row6->id == $provided->user_id)
											{
												$email = $row6->email;
												$this->common->send_email($email_template->title,
											 $email_template->message, $email);
											}
											/*if($row6->id == $row5->paired_with)
											{
												$email = $row6->email;
												$this->common->send_email($email_template->title,
											 $email_template->message, $email);
											}*/
											
										}
										$email_template = $this->home_model->get_email_template(7); // REQUEST HELP MAIL SENDS HERE
										if($email_template->num_rows() == 0) 
										{
											$this->template->error(lang("error_48"));
										}
										$email_template = $email_template->row();
										$result6 = $this->Provide_help->getuser();
										foreach($result6 as $row6)
										{
											if($row6->id == $provided->user_id)
											{
												$email = $row6->email;
												$this->common->send_email($email_template->title,
											 $email_template->message, $email);
											}
											/*if($row6->id == $row5->paired_with)
											{
												$email = $row6->email;
												$this->common->send_email($email_template->title,
											 $email_template->message, $email);
											}*/
											
										}


			 }


			/*$match_date = date("Y-m-d");
			$time = strtotime($match_date);
			$expiry = $this->Setphdynamic->showexpiry();
			foreach($expiry->result() as $expirydate)
			{
				$day = $expirydate->days;
			}
			$expiry_date = date("Y-m-d", strtotime($match_date. ' + '.$day.' days'));
			$user_id = $this->user->info->ID;
			$result = $this->Provide_help->showhelps(array("ph_id" => $this->input->post('ph_id')));
			foreach ($result as $row) {
			$request =  $row->yield_amount + $row->bonus;  // retrieving the amount for requesting help
				$date = date("Y-m-d");
				$result2 = $this->Provide_help->showhelps2count(array("amount_off"=>$request,"paired_with"=>'',"end_date>"=>$date,"user_id!="=>$user_id));
				if($result2>0)
				{
					$result2 = $this->Provide_help->showhelps2(array("amount_off"=>$request,"paired_with"=>'',"end_date>"=>$date,"user_id!="=>$user_id));
					foreach ($result2 as $row2) 
						{
						$data = array("ph_id"=>$row2->ph_id);
						$data2 = array("paired_with"=>$user_id,"match_date"=>$match_date,"request_date" => $match_date,"expire_date"=>$expiry_date,"payment_confirm"=>'awaiting');
						$result3 = $this->Provide_help->updatehelp($data,$data2);
						if($result3>0)
						{
							$result5 = $this->Provide_help->showhelps(array("ph_id" => $row2->ph_id));
																	foreach($result5 as $row5)
																	{
																		$email_template = $this->home_model->get_email_template(4);
		if($email_template->num_rows() == 0) {
			$this->template->error(lang("error_48"));
		}
		$email_template = $email_template->row();
		$result6 = $this->Provide_help->getuser();
		foreach($result6 as $row6)
		{
			if($row6->id == $row5->user_id)
			{
				$email = $row6->email;
				$this->common->send_email($email_template->title,
			 $email_template->message, $email);
			}
			if($row6->id == $row5->paired_with)
			{
				$email = $row6->email;
				$this->common->send_email($email_template->title,
			 $email_template->message, $email);
			}
			
		}
		$email = $row5->email;

																	}
							
							redirect('request/request/requesthistory');
						}
						else
						{
							echo 'Currently there is no help provider';
						}

						}
				}
				else
				{
					$data = array("paired_with"=>$user_id,
						"amount_off"=>$request,
						"status" => 'inprogress',
						"request_date" => $match_date);
					$result4 = $this->Provide_help->addgethelp($data);
					if($result4 > 0)
					{
						redirect('request/request/requesthistory');
					}
				}

			}*/
						redirect('request/request/');
						
		}
		else
		{
			$user_id = $this->user->info->ID;
			$result = $this->Provide_help->showhelps(array("user_id"=>$user_id)); // checking the request is in progress or not
			//$result2 = $this->Provide_help->showhelp($user_id); //check wheather request already in queee or not
			$this->template->loadData("activeLink", 
				array("makerequest" => array("general" => 1)));
			$this->template->loadContent("request/index.php",array("result" => $result));
		}
	}
	
	public function payment()
	{

		$user_id = $this->user->info->ID;
		$user = $this->Provide_help->getuser();
		if($this->input->post('yes'))
		{
			$result2 = $this->Provide_help->showpair(array("pair_id"=>$this->input->post('pair_id')));
			foreach($result2 as $row)
			{
			$result6 = $this->Referel_model->checkrefer(array("referer!="=>'',"id"=>$row->user_id)); // Check wheather it is refered or not
			if($result6>0)
			{
				$referer = $this->Referel_model->getrefer(array("referer!="=>'',"id"=>$row->user_id));
				foreach($referer as $referresult)
				{
					foreach ($user as $users) 
					{
						if($users->username == $referresult->referer)
						{
							$updatedbonus = "select * from updatedbonus where user_id='".$users->id."'";
							$updatedbonus = $this->db->query($updatedbonus);
							$updatedbonuscount = $updatedbonus->num_rows();
							if($updatedbonuscount > 0)
							{
								$phbonus = $updatedbonus->result();

							}
							else
							{
								$phbonus = $this->Setphdynamic->showphbonus();
								$phbonus = $phbonus->result();
							}
						}
					}

				}
				foreach($phbonus as $phbonus2)
				{
				
					$per = $phbonus2->bonus/100;
					$comission = $row->amount_off * $per;
				}
				foreach($referer as $referresult)
				{
					foreach ($user as $users) 
					{
								if($users->username == $referresult->referer)
										{
											
									$date = date("Y-m-d");
									$data = array("user_id" => $users->id,
										"bonus_by" => $row->user_id,
										"amount" => $comission,
										"status" => '0',
										"pair_id" => $row->pair_id,
										"payment_type"=>$row->payment_type
										);
									$result = $this->Referel_model->addcomission($data);
									
										
											$email_template = $this->home_model->get_email_template(13);
											if($email_template->num_rows() == 0) 
											{
												$this->template->error(lang("error_48"));
											}
											$email_template = $email_template->row();
											$result6 = $this->Provide_help->getuser();
											foreach($result6 as $row6)
											{
												if($row6->id == $users->id)
												{
													$email = $row6->email;
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
												}
												
												
											}
										
										}

					}
				}
				
			}
			$date = date("Y-m-d");
			$result = $this->Provide_help->updatehelp(array('pair_id'=>$this->input->post("pair_id")),array("payment_confirm"=>"Confirmed"));
			$result2 = $this->Provide_help->showpair(array("pair_id"=>$this->input->post("pair_id")));
				foreach($result2 as $row)
				{
					$email_template = $this->home_model->get_email_template(11);
					if($email_template->num_rows() == 0) 
					{
						$this->template->error(lang("error_48"));
					}
					$email_template = $email_template->row();
					$result6 = $this->Provide_help->getuser();
					foreach($result6 as $row6)
					{
						if($row6->id == $row->user_id)
						{
							$email = $row6->email;
							$this->common->send_email($email_template->title,
						 $email_template->message, $email);
						}
						if($row6->id == $row->paired_with)
						{
							$email = $row6->email;
							$this->common->send_email($email_template->title,
						 $email_template->message, $email);
						}
						
					}
				}
			}
			redirect('request/request/payment');
		}
		if($this->input->post('no'))
		{
			
			$result = $this->Provide_help->updatehelp(array('pair_id'=>$this->input->post("pair_id")),array("ciproblem"=>"yes"));
			$result2 = $this->Provide_help->showpair(array("pair_id"=>$this->input->post('pair_id')));
			foreach($result2 as $row)
			{
				$email_template = $this->home_model->get_email_template(8);
				if($email_template->num_rows() == 0) 
				{
					$this->template->error(lang("error_48"));
				}
				$email_template = $email_template->row();
				$result6 = $this->Provide_help->getuser();
				foreach($result6 as $row6)
				{
					if($row6->id == $row->user_id)
					{
						$email = $row6->email;
						$this->common->send_email($email_template->title,
					 $email_template->message, $email);
					}
					if($row6->id == $row->paired_with)
					{
						$email = $row6->email;
						$this->common->send_email($email_template->title,
					 $email_template->message, $email);
					}
					
				}
			}
			redirect('request/request/payment');
		}
		else
		{
		$this->template->loadData("activeLink", 
			array("paymentrequestconfirmation" => array("general" => 1)));
		$result = $this->Provide_help->paymentconfirm($user_id);
		$result2 = $this->Provide_help->getuser();
		$this->template->loadContent("request/payment.php",array("result"=>$result,"user"=>$result2));
		}
	}
	public function requesthistory()
	{  
		
	   $user_id = $this->user->info->ID;
			$this->template->loadData("activeLink", 
			array("requesthistory" => array("general" => 1)));
		$result = $this->Provide_help->receivehelp(array("user_id"=>$user_id));

	
		$this->template->loadContent("request/requesthistory.php",array("result"=>$result));
	}
	public function paymenthistory()
	{	
		
		$this->template->loadData("activeLink", 
			array("paymentrequesthistory" => array("general" => 1)));
			$user_id = $this->user->info->ID;
			$user = $this->Provide_help->getuser();
		$result = $this->Provide_help->paymentconfirm($user_id);
		$this->template->loadContent("request/paymenthistory.php",array("result"=>$result,"user"=>$user));
	}
	public function writetestimony()
	{
		
		$this->template->loadData("activeLink", 
			array("writetestimony" => array("general" => 1)));
			if($this->input->post("message"))
			{
				$result = $this->Provide_help->addtestimony(array("username"=>$this->input->post("username"),"message"=>$this->input->post("message"),"status"=>'NO'));
				redirect('request/request/writetestimony');
			}
			else
			{
				$result = $this->Provide_help->showtestimony(array("username"=>$this->user->info->username));
				$this->template->loadContent("request/writetestimony.php",array("result" => $result->result()));
			}	
	}
	/*public function writetestrequest()
	{
		$this->template->loadData("activeLink", 
			array("writetestrequest" => array("general" => 1)));
		$this->template->loadContent("request/writetestrequest.php");
	}*/
}