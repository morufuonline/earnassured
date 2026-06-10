<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Provide extends CI_Controller 
{

	public function __construct() 
	{
		parent::__construct();
		$this->load->model("attendance");
		$this->load->model("Provide_help");
		$this->load->model("Referel_model");
		$this->load->model("Setphdynamic");
		$this->load->model("home_model");
		$this->load->model("User_model");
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
			array("provide" => array("general" => 1)));
		
	}

	public function index()
	{
		if(isset($_POST['channel']))
		{
			global $profit;
			$phamount = $this->Setphdynamic->showminimumph();
			$phamountlocal = $this->Setphdynamic->showminimumphlocal();
			$bonus = 0;
			global $accountstatus; // variable to check wheather user enter their account detail or not
			$user_id = $this->user->info->ID;
			$accountcheck = $this->Provide_help->checkaccount(array('id'=>$user_id)); // fetching the account detail from users table
			foreach ($accountcheck as $account) 
			{  
				if($this->input->post('channel')=='bitcoin')
				{
					if($account->bitcoin =='')
					{
					$accountstatus = 0;
					}
					else
					{
					$accountstatus = 1;
					}	

				}


				 if($this->input->post('channel')=='local')
				{
					if($account->accountno2 =='')
					{
						$accountstatus = 0;
					}
					else
					{
						$accountstatus = 1;
					}
				}
				

				if($this->input->post('channel')=='perfect money')
				{
					if($account->accountname =='')
					{
						$accountstatus = 0;
					}
					else
					{
						$accountstatus = 1;
					}
				}

			}

			if($accountstatus == 1)
			{

				$date = date("Y-m-d");
				if($this->input->post('channel')!='local')
				{
				$result4 = $this->Provide_help->bidamount(array("user_id"=>$user_id,"start_date<="=>$date,"end_date>="=>$date,'payment_type!='=>'local'));
			
				foreach($result4 as $row)
				{
					if($row->amount_off != '') // if the user helped once or more in 30 days
					{
						
						foreach($phamount->result() as $minph)
						{
							$minphamount = $minph->ph_amount;
						}
						
						if($this->input->post('amount') <= 5000-$row->amount_off && 5000-$row->amount_off!=0 && $this->input->post('amount')>=$minphamount)
						{
							$release = $this->Setphdynamic->showrelease();
							foreach($release->result() as $releaseday)
							{
								$releasedays = $releaseday->days;
							}
							$startdate = date("Y-m-d");
							$time = strtotime($startdate);
							$enddate = date("Y-m-d", strtotime($startdate. ' + '.$releasedays.' days'));
							$result = $this->Provide_help->checkprofile(array("id"=>$user_id));
							$checkbonus = $this->Referel_model->showbonus(array("status"=>'0',"user_id"=>$user_id)); // FOR CHECKING REFERAL BONUS
							if($checkbonus->num_rows() > 0)
							{
							$bonussum = $this->Referel_model->bonussum(array("status"=>'0',"user_id"=>$user_id)); // FOR CHECKING REFERAL BONUS
								foreach ($bonussum->result() as $sum) 
								{
								
								$bonus = $sum->amount;
								}
							$updatebonus = $this->Referel_model->updatebonus(array("status"=>'0',"user_id"=>$user_id),array("status"=>"1","date_used"=>$startdate)); //FOR UPDATING REFERAL BONUS
							}
							foreach($result as $row)     // CHECKING PROFILE PIC AND GENERATING YIELD AMOUNT
							{
								if($row->profile_pic == '' && $this->input->post('channel')=='bitcoin')
								{
								$yield = $this->Setphdynamic->showyield(array("payment_type"=>"bitcoin","image"=>"no"));
									foreach($yield->result() as $amount)
									{
										$profit = $amount->per/100;
									}
								$yieldamount = $this->input->post('amount')*$profit+$this->input->post('amount');
								$yieldamount2 = $this->input->post('amount')*$profit;
								}
								if($this->input->post('channel')=='bitcoin' && $row->profile_pic!='')
								{
									$yield = $this->Setphdynamic->showyield(array("payment_type"=>"bitcoin","image"=>"yes"));
									foreach($yield->result() as $amount)
									{
										$profit = $amount->per/100;
									}
									$yieldamount = $this->input->post('amount')*$profit+$this->input->post('amount');
									$yieldamount2 = $this->input->post('amount')*$profit;
								}
					
								if($this->input->post('channel')=='perfect money' && $row->profile_pic!='')
								{
									$yield = $this->Setphdynamic->showyield(array("payment_type"=>"perfect money","image"=>"yes"));
									foreach($yield->result() as $amount)
									{
										$profit = $amount->per/100;
									}
									$yieldamount = $this->input->post('amount')*$profit+$this->input->post('amount');
									$yieldamount2 = $this->input->post('amount')*$profit;	
								}
								if($this->input->post('channel')=='perfect money' && $row->profile_pic=='')
								{
									$yield = $this->Setphdynamic->showyield(array("payment_type"=>"perfect money","image"=>"no"));
									foreach($yield->result() as $amount)
									{
										$profit = $amount->per/100;
									}

									$yieldamount = $this->input->post('amount')*$profit+$this->input->post('amount');
									$yieldamount2 = $this->input->post('amount')*$profit;
								}

								if($this->input->post('channel')=='local' && $row->profile_pic=='')
								{
									$yield = $this->Setphdynamic->showyield(array("payment_type"=>"local","image"=>"no"));
									foreach($yield->result() as $amount)
									{
										$profit = $amount->per/100;
									}

									$yieldamount = $this->input->post('amount')*$profit+$this->input->post('amount');
									$yieldamount2 = $this->input->post('amount')*$profit;
								}

								if($this->input->post('channel')=='local' && $row->profile_pic!='')
								{
									$yield = $this->Setphdynamic->showyield(array("payment_type"=>"local","image"=>"yes"));
									foreach($yield->result() as $amount)
									{
										$profit = $amount->per/100;
									}

									$yieldamount = $this->input->post('amount')*$profit+$this->input->post('amount');
									$yieldamount2 = $this->input->post('amount')*$profit;
								}
							}

							$result3 = $this->Provide_help->checkhelp(array("user_id"=>$user_id));  //CHECKING WHEATHER USER ALREADY DONATED OR NOT
							
							if($result3 == 0)
							{
								if($this->input->post("channel") == 'perfect money')
								{
									$onetime = $this->Setphdynamic->showbonuslocal();
									foreach($onetime->result() as $onetimebonus)
									{
										$from = $onetimebonus->from;
										$to = $onetimebonus->to;
										$per = $onetimebonus->per;
										if($this->input->post('amount') >=$from && $this->input->post('amount')<=$to)
										{
											$bonus = $bonus+$per;
										}
									}

									
								}
								if($this->input->post("channel") == 'bitcoin')
								{
									$onetime = $this->Setphdynamic->showbonus();
									foreach($onetime->result() as $onetimebonus)
									{
										$from = $onetimebonus->from;
										$to = $onetimebonus->to;
										$per = $onetimebonus->per;
										if($this->input->post('amount') >=$from && $this->input->post('amount')<=$to)
									{
										$bonus = $bonus+$per;
									}
									}

									
								}
								if($this->input->post("channel") == 'local')
								{
									$onetime = $this->Setphdynamic->showbonuslocal2();
									foreach($onetime->result() as $onetimebonus)
									{
										$from = $onetimebonus->from;
										$to = $onetimebonus->to;
										$per = $onetimebonus->per;
										if($this->input->post('amount') >=$from && $this->input->post('amount')<=$to)
									{
										$bonus = $bonus+$per;
									}
									}

									
								}

								
							}
						$data=array("user_id" => $user_id,
							"amount_off" => $this->input->post('amount'),
							"yield_amount" => $yieldamount,
							"outstanding" => $this->input->post('amount'),
							"one_time_bonus" => $bonus,
							"start_date" => $startdate,
							"end_date" => $enddate,
							"req_amount" => $yieldamount+$bonus,
							"req_status" =>'',
							"payment_type" => $this->input->post('channel'));
						
							
								$checkrequesthelp = $this->Provide_help->showhelps2count(array("user_id"=>$user_id,"status"=>'inprogress',"payment_confirm!="=>'Payment Failed'));
								
									$result = $this->Provide_help->add_help($data);
									if($result>0)
									{
										//$result2 = $this->Provide_help->updatescore($user_id,'5');
										$email_template = $this->home_model->get_email_template(5);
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
						"[NAME]" => $row6->username
						),
					$email_template->message);	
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
										

										redirect('provide/provide/transactionhistory');
									
									
									}
									else
									{
										echo 'error in the query';
									}
								
								
						
						}

						if(5000-$row->amount_off==0)
						{
							$date = date("Y-m-d");
							$user_id = $this->user->info->ID;
							$phamount = $this->Setphdynamic->showminimumph();
							$phamountlocal = $this->Setphdynamic->showminimumphlocal();
							$userdetail = $this->User_model->get_user_by_id($user_id);
							$result = $this->Provide_help->bidamount(array("user_id"=>$user_id,"start_date<="=>$date,"end_date>="=>$date,"payment_type!="=>'local'));
							$bidamountlocal = $this->Provide_help->bidamount(array("user_id"=>$user_id,"start_date<="=>$date,"end_date>="=>$date,"payment_type"=>'local'));
							$error ='You Have Already Lend Help Of 5000 This Month.Please Lend Help On Next Month';
							$this->template->loadData("activeLink", array("newdonation" => array("general" => 1)));
							$this->template->loadContent("provide/index.php",array("bidamount"=>$result,"bidamountlocal"=>$bidamountlocal,"phamount" =>$phamount->result(),"error"=>$error,"userdetail"=>$userdetail->result(),"phamountlocal"=>$phamountlocal->result()));
						}
						else
						{
							$date = date("Y-m-d");	
							$user_id = $this->user->info->ID;
							$phamount = $this->Setphdynamic->showminimumph();
							$phamountlocal = $this->Setphdynamic->showminimumphlocal();
							$userdetail = $this->User_model->get_user_by_id($user_id);
							$result = $this->Provide_help->bidamount(array("user_id"=>$user_id,"start_date<="=>$date,"end_date>="=>$date,"payment_type!="=>'local'));
							$bidamountlocal = $this->Provide_help->bidamount(array("user_id"=>$user_id,"start_date<="=>$date,"end_date>="=>$date,"payment_type"=>'local'));
							$error ='You Must Enter The Amount Less Than Or Equal To Maximum Lend Help Amount';
							$this->template->loadData("activeLink", array("newdonation" => array("general" => 1)));
							$this->template->loadContent("provide/index.php",array("bidamount"=>$result,"bidamountlocal"=>$bidamountlocal,"phamount" =>$phamount->result(),"phamountlocal"=>$phamountlocal->result(),"error"=>$error,"userdetail"=>$userdetail->result()));
						//redirect('provide/provide');
						}
					}
					else // If The User Is Not Provided Help Since 30 days
					{	
						foreach($phamount->result() as $minph)
						{
							if($minph->ph_amount <= $this->input->post('amount') && $this->input->post('amount')<='5000')
							{

								$release = $this->Setphdynamic->showrelease();
								foreach($release->result() as $releaseday)
								{
									$releasedays = $releaseday->days;
								}
								$startdate = date("Y-m-d");
								$time = strtotime($startdate);
								$enddate = date("Y-m-d", strtotime($startdate. ' + '.$releasedays.' days'));
								$result = $this->Provide_help->checkprofile(array("id"=>$user_id));
								foreach($result as $row) // checking wheather user already provided help or not
								{

									/*$checkbonus = $this->Referel_model->showbonus(array("status"=>'0',"user_id"=>$user_id));
									if($checkbonus->num_rows() > 0)
									{
									$bonussum = $this->Referel_model->bonussum(array("status"=>'0',"user_id"=>$user_id));
										foreach ($bonussum->result() as $sum) 
										{
										
										$bonus = $sum->amount;
										}
										$updatebonus = $this->Referel_model->updatebonus(array("status"=>'0',"user_id"=>$user_id),array("status"=>"1","date_used"=>$startdate));
									}*/

									if($row->profile_pic == '' && $this->input->post('channel')=='bitcoin')
									{
										$yield = $this->Setphdynamic->showyield(array("payment_type"=>"bitcoin","image"=>"no"));
										foreach($yield->result() as $amount)
										{
											$profit = $amount->per/100;
										}
										$yieldamount = $this->input->post('amount')*$profit+$this->input->post('amount');
										$yieldamount2 = $this->input->post('amount')*$profit;
									}
									if($this->input->post('channel')=='bitcoin' && $row->profile_pic!='')
									{
										$yield = $this->Setphdynamic->showyield(array("payment_type"=>"bitcoin","image"=>"yes"));
										foreach($yield->result() as $amount)
										{
											$profit = $amount->per/100;
										}
										$yieldamount = $this->input->post('amount')*$profit+$this->input->post('amount');
										$yieldamount2 = $this->input->post('amount')*$profit;
									}
						
									if($this->input->post('channel')=='perfect money' && $row->profile_pic!='')
									{
										$yield = $this->Setphdynamic->showyield(array("payment_type"=>"perfect money","image"=>"yes"));
										foreach($yield->result() as $amount)
										{
											$profit = $amount->per/100;
										}
										$yieldamount = $this->input->post('amount')*$profit+$this->input->post('amount');
										$yieldamount2 = $this->input->post('amount')*$profit;	
									}
									if($this->input->post('channel')=='perfect money' && $row->profile_pic=='')
									{
										$yield = $this->Setphdynamic->showyield(array("payment_type"=>"perfect money","image"=>"no"));
										foreach($yield->result() as $amount)
										{
											$profit = $amount->per/100;
										}
										$yieldamount = $this->input->post('amount')*$profit+$this->input->post('amount');
										$yieldamount2 = $this->input->post('amount')*$profit;
									}
									if($row->profile_pic == '' && $this->input->post('channel')=='local')
									{
										$yield = $this->Setphdynamic->showyield(array("payment_type"=>"local","image"=>"no"));
										foreach($yield->result() as $amount)
										{
											$profit = $amount->per/100;
										}
										$yieldamount = $this->input->post('amount')*$profit+$this->input->post('amount');
										$yieldamount2 = $this->input->post('amount')*$profit;
									}
									if($row->profile_pic != '' && $this->input->post('channel')=='local')
									{
										$yield = $this->Setphdynamic->showyield(array("payment_type"=>"local","image"=>"yes"));
										foreach($yield->result() as $amount)
										{
											$profit = $amount->per/100;
										}
										$yieldamount = $this->input->post('amount')*$profit+$this->input->post('amount');
										$yieldamount2 = $this->input->post('amount')*$profit;
									}
								}
								$result3 = $this->Provide_help->checkhelp(array("user_id"=>$user_id));
								
								if($result3 == 0)
								{
									if($this->input->post("channel") == 'perfect money')
									{
										$onetime = $this->Setphdynamic->showbonuslocal();
										foreach($onetime->result() as $onetimebonus)
										{
											$from = $onetimebonus->from;
											$to = $onetimebonus->to;
											$per = $onetimebonus->per;
											if($this->input->post('amount') >=$from && $this->input->post('amount')<=$to)
											{
												$bonus = $bonus+$per;
											}
										}

						
									}
									if($this->input->post("channel") == 'bitcoin')
									{
									$onetime = $this->Setphdynamic->showbonus();
										foreach($onetime->result() as $onetimebonus)
										{
										$from = $onetimebonus->from;
										$to = $onetimebonus->to;
										$per = $onetimebonus->per;
											if($this->input->post('amount') >=$from && $this->input->post('amount')<=$to)
											{
												$bonus = $bonus+$per;
											}
										}

						
									}
									if($this->input->post("channel") == 'local')
									{
										$onetime = $this->Setphdynamic->showbonuslocal2();
										foreach($onetime->result() as $onetimebonus)
										{
											$from = $onetimebonus->from;
											$to = $onetimebonus->to;
											$per = $onetimebonus->per;
											if($this->input->post('amount') >=$from && $this->input->post('amount')<=$to)
											{
												$bonus = $bonus+$per;
											}
										}

						
									}
								}
			
							$data=array("user_id" => $user_id,
							"amount_off" => $this->input->post('amount'),
							"yield_amount" => $yieldamount,
							"outstanding" => $this->input->post('amount'),
							"one_time_bonus" => $bonus,
							"start_date" => $startdate,
							"end_date" => $enddate,
							"req_amount" => $yieldamount+$bonus,
							"req_status" =>'',
							"payment_type" => $this->input->post('channel'));
							
							$result = $this->Provide_help->add_help($data);
							if($result>0)
							{
								$email_template = $this->home_model->get_email_template(5);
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
						"[NAME]" => $row6->username
						),
					$email_template->message);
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
								//$result2 = $this->Provide_help->updatescore($user_id,'5');

								redirect('provide/provide/transactionhistory');
							
							
							}
							else
							{
								echo 'error in the query';
							}
								
								
							

						}
						else
						{
							$date = date("Y-m-d");
							$user_id = $this->user->info->ID;
							$phamount = $this->Setphdynamic->showminimumph();
							$phamountlocal = $this->Setphdynamic->showminimumphlocal();
							$userdetail = $this->User_model->get_user_by_id($user_id);
							$result = $this->Provide_help->bidamount(array("user_id"=>$user_id,"start_date<="=>$date,"end_date>="=>$date,"payment_type!="=>'local'));
							$bidamountlocal = $this->Provide_help->bidamount(array("user_id"=>$user_id,"start_date<="=>$date,"end_date>="=>$date,"payment_type"=>'local'));
							if($this->input->post('amount')>='5000') // If user entered amount greater than 5000 display the message
							{
								$error ='You Must Enter Amount Less Than Or Equal To Maximum Lend Help Amount';
							} 
							else
							{
							$error ='You Must Enter The Amount Greater Than Or Equal To Min Lend Help Amount';
							}
							$this->template->loadData("activeLink", array("newdonation" => array("general" => 1)));
							$this->template->loadContent("provide/index.php",array("bidamount"=>$result,"bidamountlocal"=>$bidamountlocal,"phamount" =>$phamount->result(),"phamountlocal"=>$phamountlocal->result(),"error"=>$error,"userdetail"=>$userdetail->result()));

						}

					}
		


					}
				}
			}
			//Local Lend Help Code Goes Here
			else
			{

						$result4 = $this->Provide_help->bidamount(array("user_id"=>$user_id,"start_date<="=>$date,"end_date>="=>$date,'payment_type'=>'local'));
			
				foreach($result4 as $row)
				{
					$phamountlocal = $this->Setphdynamic->showminimumphlocal();

					foreach($phamountlocal->result() as $minphlocal)
					{
						$minphamount = $minphlocal->ph_amount;
					}
					if($row->amount_off != '') // if the user helped once or more in 30 days
					{
						

						if($this->input->post('amount') <= 2500000-$row->amount_off && 2500000-$row->amount_off!=0 && $this->input->post('amount')>=$minphamount)
						{
							$release = $this->Setphdynamic->showrelease();
							foreach($release->result() as $releaseday)
							{
								$releasedays = $releaseday->days;
							}
							$startdate = date("Y-m-d");
							$time = strtotime($startdate);
							$enddate = date("Y-m-d", strtotime($startdate. ' + '.$releasedays.' days'));
							$result = $this->Provide_help->checkprofile(array("id"=>$user_id));
							$checkbonus = $this->Referel_model->showbonus(array("status"=>'0',"user_id"=>$user_id)); // FOR CHECKING REFERAL BONUS
							if($checkbonus->num_rows() > 0)
							{
							$bonussum = $this->Referel_model->bonussum(array("status"=>'0',"user_id"=>$user_id)); // FOR CHECKING REFERAL BONUS
								foreach ($bonussum->result() as $sum) 
								{
								
								$bonus = $sum->amount;
								}
							$updatebonus = $this->Referel_model->updatebonus(array("status"=>'0',"user_id"=>$user_id),array("status"=>"1","date_used"=>$startdate)); //FOR UPDATING REFERAL BONUS
							}
							foreach($result as $row)     // CHECKING PROFILE PIC AND GENERATING YIELD AMOUNT
							{
								if($row->profile_pic == '' && $this->input->post('channel')=='bitcoin')
								{
								$yield = $this->Setphdynamic->showyield(array("payment_type"=>"bitcoin","image"=>"no"));
									foreach($yield->result() as $amount)
									{
										$profit = $amount->per/100;
									}
								$yieldamount = $this->input->post('amount')*$profit+$this->input->post('amount');
								$yieldamount2 = $this->input->post('amount')*$profit;
								}
								if($this->input->post('channel')=='bitcoin' && $row->profile_pic!='')
								{
									$yield = $this->Setphdynamic->showyield(array("payment_type"=>"bitcoin","image"=>"yes"));
									foreach($yield->result() as $amount)
									{
										$profit = $amount->per/100;
									}
									$yieldamount = $this->input->post('amount')*$profit+$this->input->post('amount');
									$yieldamount2 = $this->input->post('amount')*$profit;
								}
					
								if($this->input->post('channel')=='perfect money' && $row->profile_pic!='')
								{
									$yield = $this->Setphdynamic->showyield(array("payment_type"=>"perfect money","image"=>"yes"));
									foreach($yield->result() as $amount)
									{
										$profit = $amount->per/100;
									}
									$yieldamount = $this->input->post('amount')*$profit+$this->input->post('amount');
									$yieldamount2 = $this->input->post('amount')*$profit;	
								}
								if($this->input->post('channel')=='perfect money' && $row->profile_pic=='')
								{
									$yield = $this->Setphdynamic->showyield(array("payment_type"=>"perfect money","image"=>"no"));
									foreach($yield->result() as $amount)
									{
										$profit = $amount->per/100;
									}

									$yieldamount = $this->input->post('amount')*$profit+$this->input->post('amount');
									$yieldamount2 = $this->input->post('amount')*$profit;
								}

								if($this->input->post('channel')=='local' && $row->profile_pic=='')
								{
									$yield = $this->Setphdynamic->showyield(array("payment_type"=>"local","image"=>"no"));
									foreach($yield->result() as $amount)
									{
										$profit = $amount->per/100;
									}

									$yieldamount = $this->input->post('amount')*$profit+$this->input->post('amount');
									$yieldamount2 = $this->input->post('amount')*$profit;
								}

								if($this->input->post('channel')=='local' && $row->profile_pic!='')
								{
									$yield = $this->Setphdynamic->showyield(array("payment_type"=>"local","image"=>"yes"));
									foreach($yield->result() as $amount)
									{
										$profit = $amount->per/100;
									}

									$yieldamount = $this->input->post('amount')*$profit+$this->input->post('amount');
									$yieldamount2 = $this->input->post('amount')*$profit;
								}
							}

							$result3 = $this->Provide_help->checkhelp(array("user_id"=>$user_id));  //CHECKING WHEATHER USER ALREADY DONATED OR NOT
							
							if($result3 == 0)
							{
								if($this->input->post("channel") == 'perfect money')
								{
									$onetime = $this->Setphdynamic->showbonuslocal();
									foreach($onetime->result() as $onetimebonus)
									{
										$from = $onetimebonus->from;
										$to = $onetimebonus->to;
										$per = $onetimebonus->per;
										if($this->input->post('amount') >=$from && $this->input->post('amount')<=$to)
										{
											$bonus = $bonus+$per;
										}
									}

									
								}
								if($this->input->post("channel") == 'bitcoin')
								{
									$onetime = $this->Setphdynamic->showbonus();
									foreach($onetime->result() as $onetimebonus)
									{
										$from = $onetimebonus->from;
										$to = $onetimebonus->to;
										$per = $onetimebonus->per;
										if($this->input->post('amount') >=$from && $this->input->post('amount')<=$to)
									{
										$bonus = $bonus+$per;
									}
									}

									
								}
								if($this->input->post("channel") == 'local')
								{
									$onetime = $this->Setphdynamic->showbonuslocal2();
									foreach($onetime->result() as $onetimebonus)
									{
										$from = $onetimebonus->from;
										$to = $onetimebonus->to;
										$per = $onetimebonus->per;
										if($this->input->post('amount') >=$from && $this->input->post('amount')<=$to)
									{
										$bonus = $bonus+$per;
									}
									}

									
								}

								
							}
						$data=array("user_id" => $user_id,
							"amount_off" => $this->input->post('amount'),
							"yield_amount" => $yieldamount,
							"outstanding" => $this->input->post('amount'),
							"one_time_bonus" => $bonus,
							"start_date" => $startdate,
							"end_date" => $enddate,
							"req_amount" => $yieldamount+$bonus,
							"req_status" =>'',
							"payment_type" => $this->input->post('channel'));
						
							
								$checkrequesthelp = $this->Provide_help->showhelps2count(array("user_id"=>$user_id,"status"=>'inprogress',"payment_confirm!="=>'Payment Failed'));
								
									$result = $this->Provide_help->add_help($data);
									if($result>0)
									{
										//$result2 = $this->Provide_help->updatescore($user_id,'5');
										$email_template = $this->home_model->get_email_template(5);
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
						"[NAME]" => $row6->username
						),
					$email_template->message);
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
										

										redirect('provide/provide/transactionhistory');
									
									
									}
									else
									{
										echo 'error in the query';
									}
								
								
						
						}

						if(2500000-$row->amount_off==0)
						{
							$date = date("Y-m-d");
							$user_id = $this->user->info->ID;
							$phamount = $this->Setphdynamic->showminimumph();
							$phamountlocal = $this->Setphdynamic->showminimumphlocal();
							$userdetail = $this->User_model->get_user_by_id($user_id);
							$result = $this->Provide_help->bidamount(array("user_id"=>$user_id,"start_date<="=>$date,"end_date>="=>$date,"payment_type!="=>'local'));
							$bidamountlocal = $this->Provide_help->bidamount(array("user_id"=>$user_id,"start_date<="=>$date,"end_date>="=>$date,"payment_type"=>'local'));
							$error ='You Have Already Lend Help Of 2500000 This Month.Please Lend Help On Next Month';
							$this->template->loadData("activeLink", array("newdonation" => array("general" => 1)));
							$this->template->loadContent("provide/index.php",array("bidamount"=>$result,"bidamountlocal"=>$bidamountlocal,"phamount" =>$phamount->result(),"phamountlocal"=>$phamountlocal->result(),"error"=>$error,"userdetail"=>$userdetail->result()));
						}
						else
						{
							$date = date("Y-m-d");	
							$user_id = $this->user->info->ID;
							$phamount = $this->Setphdynamic->showminimumph();
							$phamountlocal = $this->Setphdynamic->showminimumphlocal();
							$userdetail = $this->User_model->get_user_by_id($user_id);
							$result = $this->Provide_help->bidamount(array("user_id"=>$user_id,"start_date<="=>$date,"end_date>="=>$date,"payment_type!="=>'local'));
							$bidamountlocal = $this->Provide_help->bidamount(array("user_id"=>$user_id,"start_date<="=>$date,"end_date>="=>$date,"payment_type"=>'local'));
							$error ='You Must Enter The Amount Less Than Or Equal To Maximum Lend Help Amount';
							$this->template->loadData("activeLink", array("newdonation" => array("general" => 1)));
							$this->template->loadContent("provide/index.php",array("bidamount"=>$result,"bidamountlocal"=>$bidamountlocal,"phamount" =>$phamount->result(),"phamountlocal"=>$phamountlocal->result(),"error"=>$error,"userdetail"=>$userdetail->result()));
						//redirect('provide/provide');
						}
					}
					else // If The User Is Not Provided Help Since 30 days
					{	
						foreach($phamountlocal->result() as $minphlocal)
						{

							if($minphlocal->ph_amount <= $this->input->post('amount') && $this->input->post('amount')<='2500000')
							{

								$release = $this->Setphdynamic->showrelease();
								foreach($release->result() as $releaseday)
								{
									$releasedays = $releaseday->days;
								}
								$startdate = date("Y-m-d");
								$time = strtotime($startdate);
								$enddate = date("Y-m-d", strtotime($startdate. ' + '.$releasedays.' days'));
								$result = $this->Provide_help->checkprofile(array("id"=>$user_id));
								foreach($result as $row) // checking wheather user already provided help or not
								{

									/*$checkbonus = $this->Referel_model->showbonus(array("status"=>'0',"user_id"=>$user_id));
									if($checkbonus->num_rows() > 0)
									{
									$bonussum = $this->Referel_model->bonussum(array("status"=>'0',"user_id"=>$user_id));
										foreach ($bonussum->result() as $sum) 
										{
										
										$bonus = $sum->amount;
										}
										$updatebonus = $this->Referel_model->updatebonus(array("status"=>'0',"user_id"=>$user_id),array("status"=>"1","date_used"=>$startdate));
									}*/

									if($row->profile_pic == '' && $this->input->post('channel')=='bitcoin')
									{
										$yield = $this->Setphdynamic->showyield(array("payment_type"=>"bitcoin","image"=>"no"));
										foreach($yield->result() as $amount)
										{
											$profit = $amount->per/100;
										}
										$yieldamount = $this->input->post('amount')*$profit+$this->input->post('amount');
										$yieldamount2 = $this->input->post('amount')*$profit;
									}
									if($this->input->post('channel')=='bitcoin' && $row->profile_pic!='')
									{
										$yield = $this->Setphdynamic->showyield(array("payment_type"=>"bitcoin","image"=>"yes"));
										foreach($yield->result() as $amount)
										{
											$profit = $amount->per/100;
										}
										$yieldamount = $this->input->post('amount')*$profit+$this->input->post('amount');
										$yieldamount2 = $this->input->post('amount')*$profit;
									}
						
									if($this->input->post('channel')=='perfect money' && $row->profile_pic!='')
									{
										$yield = $this->Setphdynamic->showyield(array("payment_type"=>"perfect money","image"=>"yes"));
										foreach($yield->result() as $amount)
										{
											$profit = $amount->per/100;
										}
										$yieldamount = $this->input->post('amount')*$profit+$this->input->post('amount');
										$yieldamount2 = $this->input->post('amount')*$profit;	
									}
									if($this->input->post('channel')=='perfect money' && $row->profile_pic=='')
									{
										$yield = $this->Setphdynamic->showyield(array("payment_type"=>"perfect money","image"=>"no"));
										foreach($yield->result() as $amount)
										{
											$profit = $amount->per/100;
										}
										$yieldamount = $this->input->post('amount')*$profit+$this->input->post('amount');
										$yieldamount2 = $this->input->post('amount')*$profit;
									}
									if($row->profile_pic == '' && $this->input->post('channel')=='local')
									{
										$yield = $this->Setphdynamic->showyield(array("payment_type"=>"local","image"=>"no"));
										foreach($yield->result() as $amount)
										{
											$profit = $amount->per/100;
										}
										$yieldamount = $this->input->post('amount')*$profit+$this->input->post('amount');
										$yieldamount2 = $this->input->post('amount')*$profit;
									}
									if($row->profile_pic != '' && $this->input->post('channel')=='local')
									{
										$yield = $this->Setphdynamic->showyield(array("payment_type"=>"local","image"=>"yes"));
										foreach($yield->result() as $amount)
										{
											$profit = $amount->per/100;
										}
										$yieldamount = $this->input->post('amount')*$profit+$this->input->post('amount');
										$yieldamount2 = $this->input->post('amount')*$profit;
									}
								}
								$result3 = $this->Provide_help->checkhelp(array("user_id"=>$user_id));
								
								if($result3 == 0)
								{
									if($this->input->post("channel") == 'perfect money')
									{
										$onetime = $this->Setphdynamic->showbonuslocal();
										foreach($onetime->result() as $onetimebonus)
										{
											$from = $onetimebonus->from;
											$to = $onetimebonus->to;
											$per = $onetimebonus->per;
											if($this->input->post('amount') >=$from && $this->input->post('amount')<=$to)
											{
												$bonus = $bonus+$per;
											}
										}

						
									}
									if($this->input->post("channel") == 'bitcoin')
									{
									$onetime = $this->Setphdynamic->showbonus();
										foreach($onetime->result() as $onetimebonus)
										{
										$from = $onetimebonus->from;
										$to = $onetimebonus->to;
										$per = $onetimebonus->per;
											if($this->input->post('amount') >=$from && $this->input->post('amount')<=$to)
											{
												$bonus = $bonus+$per;
											}
										}

						
									}
									if($this->input->post("channel") == 'local')
									{
										$onetime = $this->Setphdynamic->showbonuslocal2();
										foreach($onetime->result() as $onetimebonus)
										{
											$from = $onetimebonus->from;
											$to = $onetimebonus->to;
											$per = $onetimebonus->per;
											if($this->input->post('amount') >=$from && $this->input->post('amount')<=$to)
											{
												$bonus = $bonus+$per;
											}
										}

						
									}
								}
							
							$data=array("user_id" => $user_id,
							"amount_off" => $this->input->post('amount'),
							"yield_amount" => $yieldamount,
							"outstanding" => $this->input->post('amount'),
							"one_time_bonus" => $bonus,
							"start_date" => $startdate,
							"end_date" => $enddate,
							"req_amount" => $yieldamount+$bonus,
							"req_status" =>'',
							"payment_type" => $this->input->post('channel'));
							
							$result = $this->Provide_help->add_help($data);
							if($result>0)
							{
								$email_template = $this->home_model->get_email_template(5);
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
						"[NAME]" => $row6->username
						),
					$email_template->message);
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
								//$result2 = $this->Provide_help->updatescore($user_id,'5');

								redirect('provide/provide/transactionhistory');
							
							
							}
							else
							{
								echo 'error in the query';
							}
								
								
							

						}
						else
						{
							$date = date("Y-m-d");
							$user_id = $this->user->info->ID;
							$phamount = $this->Setphdynamic->showminimumph();
							$phamountlocal = $this->Setphdynamic->showminimumphlocal();
							$userdetail = $this->User_model->get_user_by_id($user_id);
							$result = $this->Provide_help->bidamount(array("user_id"=>$user_id,"start_date<="=>$date,"end_date>="=>$date,"payment_type!="=>'local'));
							$bidamountlocal = $this->Provide_help->bidamount(array("user_id"=>$user_id,"start_date<="=>$date,"end_date>="=>$date,"payment_type"=>'local'));
							if($this->input->post('amount')>='5000') // If user entered amount greater than 5000 display the message
							{
								$error ='You Must Enter Amount Less Than Or Equal To Maximum Lend Help Amount';
							} 
							else
							{
							$error ='You Must Enter The Amount Greater Than Or Equal To Min Lend Help Amount';
							}
							$this->template->loadData("activeLink", array("newdonation" => array("general" => 1)));
							$this->template->loadContent("provide/index.php",array("bidamount"=>$result,"phamount" =>$phamount->result(),"phamountlocal"=>$phamountlocal->result(),"error"=>$error,"userdetail"=>$userdetail->result()));

						}

					}
		


					}
				}
			//Local Lend Help Code Ends Here
		}
	}
		else // Redirect the user to Enter account detail if don't have account detail
		{
			if($this->input->post("channel")=='bitcoin')
			{
				echo '<script>alert("“Add your Bitcoin Currency Account”");</script>';


			}
			if($this->input->post("channel")=='local')
			{
				echo '<script>alert("“Add your Local Currency Account”");</script>';
			}
			if($this->input->post("channel")=='perfect money')
			{
				echo '<script>alert("“Add your Perfect Money Account Details”");</script>';
			}

			/*$date = date("Y-m-d");
			$user_id = $this->user->info->ID;
			$phamount = $this->Setphdynamic->showminimumph();
			$result = $this->Provide_help->bidamount(array("user_id"=>$user_id,"start_date<="=>$date,"end_date>="=>$date));
			$this->template->loadData("activeLink", 
			array("newdonation" => array("general" => 1)));
			$this->template->loadContent("provide/index.php",array("bidamount"=>$result,"phamount" =>$phamount->result()));*/
			$result = $this->accountupdate->showurl(array("id"=>$user_id));
			$userdetail = $this->User_model->get_user_by_id($user_id);
			$this->template->loadData("activeLink", 
			array("accountdetails" => array("general" => 1)));
			$this->template->loadContent("account/index.php",array("result" => $result,"userdetail"=>$userdetail->result()));

		}
		}
			else
			{
				$date = date("Y-m-d");
				$user_id = $this->user->info->ID;
				$phamount = $this->Setphdynamic->showminimumph();
				$phamountlocal = $this->Setphdynamic->showminimumphlocal();
				$result = $this->Provide_help->bidamount(array("user_id"=>$user_id,"start_date<="=>$date,"end_date>="=>$date,"payment_type!="=>'local'));
				$bidamountlocal = $this->Provide_help->bidamount(array("user_id"=>$user_id,"start_date<="=>$date,"end_date>="=>$date,"payment_type"=>'local'));
				$userdetail = $this->User_model->get_user_by_id($user_id);
			$this->template->loadData("activeLink", 
				array("newdonation" => array("general" => 1)));
			$this->template->loadContent("provide/index.php",array("bidamount"=>$result,"bidamountlocal"=>$bidamountlocal,"phamount" =>$phamount->result(),"phamountlocal"=>$phamountlocal->result(),"userdetail"=>$userdetail->result()));
			}
	}
	
	public function makepayment()
	{
		$user_id = $this->user->info->ID;
		if($this->input->post("pair_id") && !$this->input->post("extend"))
		{
			$config['upload_path'] = 'uploads';
		    $config['allowed_types'] = 'gif|jpg|jpeg|png|pdf';
		    $config['max_size'] = '5000';
		    $this->load->library('upload', $config);
		   
		    if ( ! $this->upload->do_upload('pic')) {
		       echo $this->upload->display_errors();
		    } 
		    	else 
		    	{

		   		  //here $file_data receives an array that has all the info
			  	//pertaining to the upload, including 'file_name'
		        $file_data = $this->upload->data();
		        
		        $file = array('proof'=> $file_data['file_name'],'batch'=>$this->input->post('batch')
		        );
		        $data = array('pair_id' => $this->input->post("pair_id"));
		        $result = $this->Provide_help->uploadproof($data,$file);
		        redirect('/provide/provide/makepayment');
				}
		}
		if($this->input->post("extend"))
		{
			$result = $this->Provide_help->extenddate(array("user_id"=>$this->input->post('userid'),'paired_with'=>$this->input->post('paired_with'),"pair_id"=>$this->input->post('pair_id'),"status"=>'0'));
			redirect('/provide/provide/makepayment');
		}
		else
		{
		
		$result = $this->Provide_help->makepayment($user_id);
		$result2 = $this->Provide_help->getuser();
		$this->template->loadData("activeLink", 
			array("makepayment" => array("general" => 1)));
		$this->template->loadContent("provide/makepayment.php",array("result" => $result,"user"=>$result2));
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
		$result = $this->Provide_help->allpayment($user_id);
		$result2 = $this->Provide_help->getuser();
		$this->template->loadData("activeLink", 
			array("allpayment" => array("general" => 1)));
		$this->template->loadContent("provide/allpayment.php",array("result" => $result,"user"=>$result2));
	}
	/*public function writetestrequest()
	{
		$this->template->loadData("activeLink", 
			array("writetestrequest" => array("general" => 1)));
		$this->template->loadContent("request/writetestrequest.php");
	}*/
}