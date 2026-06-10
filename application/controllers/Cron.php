<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Cron extends CI_Controller 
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
		$this->load->model("Setreferralmodel");
		
	}
	public function index()
	{
	   
		$date = date("Y-m-d");
		$matchdays = $this->Setphdynamic->showmatch(array("match_id"=>"1"))->result();
		foreach($matchdays as $matchday)
		{
			$matchingday = $matchday->days;
		}

		//print_r($matchdays->result());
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
		$comp_date = date("Y-m-d", strtotime($date. '-'.$matchingday.' days'));

		/* 20% Lend Help Matching Code Goes Here */
		$query = "select * from provide where start_date='".$comp_date."' and amount_off=outstanding and req_status!='yes'"; // query for matching after 2 days(20%) of pledge
		$help = $this->db->query($query);
		$helpcount = $help->num_rows();
		if($helpcount>0) // IF User Is Exist For Matching
		{
			$help = $help->result();
			foreach ($help as $lendhelp) 
			{
				$amount_off = $lendhelp->amount_off*0.20;
				$pair = "insert into pair set provide_id='".$lendhelp->provide_id."',user_id='".$lendhelp->user_id."',amount_off='".$amount_off."',match_date='".$date."',expire_date='".$expire_date."',payment_type='".$lendhelp->payment_type."'";
				 $this->db->query($pair);
				$updateoutstanding="update provide set outstanding=outstanding-'".$amount_off."'where provide_id='".$lendhelp->provide_id."'";
				$this->db->query($updateoutstanding); 
			}
		}
		/* 20% Lend Help Matching Code Ends Here */
		/* 80% Lend Help Matching Code Starts Here */
		/*$query = "select * from provide where amount_off!=outstanding and outstanding!='0' and req_status!='yes'";
		$secondhelp = $this->db->query($query);
		$secondhelpcount = $secondhelp->num_rows();

		if($secondhelpcount>0)
		{
			$secondhelp = $secondhelp->result();
			foreach ($secondhelp as $secondlendhelp) 
			{
				$pairdetail = "select * from pair where provide_id='".$secondlendhelp->provide_id."'";
				$fetchpairdetail = $this->db->query($pairdetail);
				$fetchpairdetailcount = $fetchpairdetail->num_rows();
				if($fetchpairdetailcount>0)
				{
					$fetchpairdetail = $fetchpairdetail->result();
					foreach ($fetchpairdetail as $secondpair) 
					{
						$secondcomp_date = date("Y-m-d", strtotime($date. ' -7 days'));
						if($secondpair->payment_confirm == 'Confirmed' && $secondpair->expire_date==$secondcomp_date)
						{
							$amount_off = $secondlendhelp->amount_off*0.80;
							$pair = "insert into pair set provide_id='".$secondlendhelp->provide_id."',user_id='".$secondlendhelp->user_id."',match_date='".$date."',expire_date='".$expire_date."',amount_off='".$amount_off."',payment_type='".$secondlendhelp->payment_type."'";
							$this->db->query($pair);
							$updateoutstanding = "update provide set outstanding=outstanding-'".$amount_off."'where provide_id='".$secondlendhelp->provide_id."'";
							$this->db->query($updateoutstanding);

						}	
					}
				}


			}	
		}*/
		$matchdays = $this->Setphdynamic->showmatch(array("match_id"=>"2"))->result();
		foreach($matchdays as $matchday)
		{
			$matchingday = $matchday->days;
		}
		$date = date("Y-m-d");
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
		$comp_date = date("Y-m-d", strtotime($date. '-'.$matchingday.' days'));
		/* 80% Lend Help Matching Code Goes Here */
		$query = "select * from provide where outstanding!=0 and amount_off!=outstanding and req_status!='yes'"; // query for matching after 2 days(20%) of pledge
		$help = $this->db->query($query);
		$helpcount = $help->num_rows();
		if($helpcount>0) // IF User Is Exist For Matching
		{
			$help = $help->result();
			foreach ($help as $lendhelp) 
			{
				 $checkpairpayment = "select * from pair where expire_date='".$comp_date."' and payment_confirm='Confirmed' and provide_id='".$lendhelp->provide_id."'";
				$pairpayment = $this->db->query($checkpairpayment);
				$checkpaircount = $pairpayment->num_rows();
				if($checkpaircount>0)
				{
			
			
					$amount_off = $lendhelp->amount_off*0.80;
					$pair = "insert into pair set provide_id='".$lendhelp->provide_id."',user_id='".$lendhelp->user_id."',amount_off='".$amount_off."',match_date='".$date."',expire_date='".$expire_date."',payment_type='".$lendhelp->payment_type."'";
					 $this->db->query($pair);
					$updateoutstanding="update provide set outstanding=outstanding-'".$amount_off."'where provide_id='".$lendhelp->provide_id."'";
					$this->db->query($updateoutstanding); 
				}
			}
		}
		$query = "select * from provide where outstanding!=0 and amount_off!=outstanding and req_status!='yes' and type='recomit'";
		$help = $this->db->query($query);
		$helpcount = $help->num_rows();
		if($helpcount>0) // IF User Is Exist For Matching
		{
			$help = $help->result();
			foreach ($help as $lendhelp) 
			{
				$amount_off = $lendhelp->outstanding;
		$pair = "insert into pair set provide_id='".$lendhelp->provide_id."',user_id='".$lendhelp->user_id."',amount_off='".$amount_off."',match_date='".$date."',expire_date='".$expire_date."',payment_type='".$lendhelp->payment_type."'";
					 $this->db->query($pair);
					$updateoutstanding="update provide set outstanding=outstanding-'".$amount_off."'where provide_id='".$lendhelp->provide_id."'";
					$this->db->query($updateoutstanding);
			}
		}
		/* 80% Lend Help Matching Code Ends Here */

	/* Account Suspension Code Starts Here */

		$query="select * from pair where expire_date<'".$date."'and proof='' and payment_confirm!='Confirmed' and paired_with!='0'";
		$suspend = $this->db->query($query);
		$suspendcount = $suspend->num_rows();
		if($suspendcount>0)
		{
			$suspend = $suspend->result();
			foreach ($suspend as $suspendresult) 
			{
				$suspendaccount = "update users set status='0' where id='".$suspendresult->user_id."'";
				$this->db->query($suspendaccount);
				$email_template = $this->home_model->get_email_template(14);
					if($email_template->num_rows() == 0) 
					{
						$this->template->error(lang("error_48"));
					}
					$email_template = $email_template->row();
					$result6 = $this->Provide_help->getuser();
					foreach($result6 as $row6)
					{
						if($row6->id == $suspendresult->user_id)
						{
							$email = $row6->email;
							$this->common->send_email($email_template->title,
						 $email_template->message, $email);
						}
						
						
					}
				$checksecondhelp = "select * from provide where provide_id='".$suspendresult->provide_id."'";
				$checksecondhelp = $this->db->query($checksecondhelp);
				$checksecond = $checksecondhelp->result();
				foreach($checksecond as $row7)
				{
					if($row7->outstanding == '0')
					{
						$startdate = date("Y-m-d");
						$time = strtotime($startdate);
						$enddate = date("Y-m-d", strtotime($startdate. ' + 7 days'));
						$insertblock = "insert into block set user_id='".$suspendresult->user_id."',block_date='".$startdate."',release_date='".$enddate."',provide_id='".$suspendresult->provide_id."',outstanding='".$suspendresult->amount_off."'";
						$this->db->query($insertblock);
						/*$udpateprovide = "update provide set outstanding=outstanding+'".$suspendresult->amount_off."' where provide_id='".$suspendresult->provide_id."'";
						$this->db->query($udpateprovide);*/
					}
					else
					{
						$deleteprovide = "delete from provide where provide_id='".$suspendresult->provide_id."'";
						$this->db->query($deleteprovide);
					}
				}
				if($suspendresult->byy == '')
				{
					$updaterequest = "update request set outstanding=outstanding+'".$suspendresult->amount_off."',matching='' where request_id='".$suspendresult->req_id."'";
					$this->db->query($updaterequest);
				}
				$deletepair = "delete from pair where pair_id='".$suspendresult->pair_id."'";
				$this->db->query($deletepair);
			}
		}


		/* Account Suspension Code Ends Here */
		
		/* Account Active Code Starts Here */
		$startdate = date("Y-m-d");
		$checkblock = "select * from block where release_date<'".$startdate."'";
		$checkblock = $this->db->query($checkblock);
		$blockcount = $checkblock->num_rows();
		if($blockcount>0)
		{
			$blockresult = $checkblock->result();
			
			foreach($blockresult as $blockrow)
			{
				$activeaccount = "update users set status='1' where id='".$blockrow->user_id."'";
				$this->db->query($activeaccount);
				$fetchprovide = "select * from provide where provide_id='".$blockrow->provide_id."'";
				$fetchprovide = $this->db->query($fetchprovide);
				$fetchprovideresult = $fetchprovide->result();
				foreach($fetchprovideresult as $fetchprovidedetail)
				{
					$date = date("Y-m-d");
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
					
					$pair = "insert into pair set provide_id='".$blockrow->provide_id."',user_id='".$blockrow->user_id."',amount_off='".$blockrow->outstanding."',match_date='".$date."',expire_date='".$expire_date."',payment_type='".$fetchprovidedetail->payment_type."'";
					 $this->db->query($pair);
					/*$updateoutstanding="update provide set outstanding=outstanding-'".$fetchprovidedetail->outstanding."'where provide_id='".$blockrow->provide_id."'";
					$this->db->query($updateoutstanding); */
					$deleteblock = "delete from block where block_id='".$blockrow->block_id."'";
					$this->db->query($deleteblock);
				}
			}
		
		}
		
		
		
		
		
		/* Account Active Code Starts Here */

		/* Auto Payment Confirm Code Starts Here */

		$date = date("Y-m-d");
		$comp_date = date("Y-m-d", strtotime($date. '-2 days'));
		$query = "select * from pair where expire_date<'".$date."'and proof!='' and payment_confirm='' and paired_with!='0'";
		$payment = $this->db->query($query);
		$paymentcount = $payment->num_rows();
		if($paymentcount > 0)
		{
			$payment = $payment->result();
			foreach ($payment as $paymentresult) 
			{
				$updatepayment = "update pair set payment_confirm='Confirmed' where pair_id='".$paymentresult->pair_id."'";
				$this->db->query($updatepayment);

				$result2 = $this->Provide_help->showpair(array("pair_id"=>$paymentresult->pair_id));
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
										}
									}
								}

							}		
							foreach($phbonus->result() as $phbonus2)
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
					$email_template = $this->home_model->get_email_template(12);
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
		}
		/* Auto Payment  Confirm Code Ends Here */
		/* Request Help Matching Code Starts Here */
		$checkrequest = "select * from request where outstanding!='0'";
		$checkrequest = $this->db->query($checkrequest);
		$checkrequestcount = $checkrequest->num_rows();
		if($checkrequestcount>0)
		{
			$checkrequestresult = $checkrequest->result();
			foreach ($checkrequestresult as $row) 
			{
				$user = "select * from provide where provide_id='".$row->provide_id."'";
				$user = $this->db->query($user);
				$userresult = $user->result();
				foreach($userresult as $paymentdetail)
				{
					$paymenttype = $paymentdetail->payment_type;
							
				$checkprevioushelp ="select * from pair where req_id='".$row->request_id."'";
				$checkprevioushelp = $this->db->query($checkprevioushelp);
				$checkprevioushelpcount = $checkprevioushelp->num_rows();
				if($checkprevioushelpcount>0)
				{
					$paymentstatuscount = 0;
					$checkprevioushelpresult = $checkprevioushelp->result();
					foreach($checkprevioushelpresult as $row3)
					{	
						if($row3->payment_confirm == 'Confirmed')
						{
							$paymentstatuscount++;
						}
					}
					if($paymentstatuscount == $checkprevioushelpcount)
					{
						
						
						if($row->amount_req > '5000')
						{
							
								$checkpair = "select * from pair where amount_off='".$row->outstanding."' and paired_with='0' and user_id!='".$row->user_id."'and payment_confirm='' and payment_type='".$paymenttype."'";
								$checkpairlesslend = "select * from pair where amount_off<'".$row->outstanding."' and paired_with='0' and user_id!='".$row->user_id."'and payment_confirm='' and payment_type='".$paymenttype."'";
								$checkpairhighlend = "select * from pair where amount_off>'".$row->outstanding."' and paired_with='0' and user_id!='".$row->user_id."'and payment_confirm='' and payment_type='".$paymenttype."'";
							
							
						$checkpair = $this->db->query($checkpair);
						$checkpaircount = $checkpair->num_rows();
						$checkpairlesslend = $this->db->query($checkpairlesslend);
						$checkpairlesslendcount = $checkpairlesslend->num_rows();
						$checkpairhighlend = $this->db->query($checkpairhighlend);
						$checkpairhighlendcount = $checkpairhighlend->num_rows();
						$outstanding = $row->outstanding;
						
							if($checkpaircount>0)
							{	$checkpairresult = $checkpair->result();
								foreach ($checkpairresult as $row2)
								{
									$date = date("Y-m-d");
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
									$updatepair = "update pair set req_id='".$row->request_id."',match_date='".$date."',expire_date='".$expire_date."',paired_with='".$row->user_id."'where pair_id='".$row2->pair_id."'";
									$this->db->query($updatepair);
									$updaterequest = "update request set outstanding=outstanding-'".$row2->amount_off."'where request_id='".$row->request_id."'";
									$this->db->query($updaterequest);
									$result2 = $this->Provide_help->showpair(array("pair_id"=>$row2->pair_id));
									foreach($result2 as $row4)
									{
										$email_template = $this->home_model->get_email_template(4);
										if($email_template->num_rows() == 0) 
										{
											$this->template->error(lang("error_48"));
										}
										$email_template = $email_template->row();
										$result6 = $this->Provide_help->getuser();
										foreach($result6 as $row6)
										{
											if($row6->id == $row4->user_id)
											{
												$email = $row6->email;
														$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
											}
										}
										foreach($result6 as $row6)
										{
											if($row6->id == $row4->paired_with)
											{
												$email_template = $this->home_model->get_email_template(10);
													$email_template = $email_template->row();
													$email = $row6->email;
													$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
											}
											
										}
									}

								}
								
							}

							if($checkpairlesslendcount>0 && $checkpaircount==0)
							{

								$checkpairresult = $checkpairlesslend->result();
								foreach ($checkpairresult as $row2)
								{
									if($outstanding>$row2->amount_off && $outstanding!=0)
									{
									$date = date("Y-m-d");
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
									$updatepair = "update pair set req_id='".$row->request_id."',match_date='".$date."',expire_date='".$expire_date."',paired_with='".$row->user_id."'where pair_id='".$row2->pair_id."'";
									$this->db->query($updatepair);
									$updaterequest = "update request set outstanding=outstanding-'".$row2->amount_off."'where request_id='".$row->request_id."'";
									$this->db->query($updaterequest);
									$result2 = $this->Provide_help->showpair(array("pair_id"=>$row2->pair_id));
									foreach($result2 as $row4)
									{
										$email_template = $this->home_model->get_email_template(4);
										if($email_template->num_rows() == 0) 
										{
											$this->template->error(lang("error_48"));
										}
										$email_template = $email_template->row();
										$result6 = $this->Provide_help->getuser();
										foreach($result6 as $row6)
										{
											if($row6->id == $row4->user_id)
											{
												$email = $row6->email;
														$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
											}
										}
										foreach($result6 as $row6)
										{
											if($row6->id == $row4->paired_with)
											{
												$email_template = $this->home_model->get_email_template(10);
													$email_template = $email_template->row();
													$email = $row6->email;
													$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
											}
											
										}
									}

								}
								$outstanding = $outstanding-$row2->amount_off;
								
							}

						}
							if($checkpairhighlendcount>0 && $checkpaircount==0 && $checkpairlesslendcount==0)
							{	$checkpairresult = $checkpairhighlend->result();
								foreach ($checkpairresult as $row2)
								{
									if($outstanding>0)
									{
										$updatedoutstanding = $row2->amount_off-$outstanding;
									$date = date("Y-m-d");
									$expire_date = date("Y-m-d", strtotime($date. '+2 days'));
									$updatepair = "update pair set req_id='".$row->request_id."',amount_off='".$outstanding."',match_date='".$date."',expire_date='".$expire_date."',paired_with='".$row->user_id."'where pair_id='".$row2->pair_id."'";
									$this->db->query($updatepair);
									$updaterequest = "update request set outstanding='0' where request_id='".$row->request_id."'";
									$this->db->query($updaterequest);
									$result2 = $this->Provide_help->showpair(array("pair_id"=>$row2->pair_id));

									foreach($result2 as $row4)
									{
										$pair = "insert into pair set provide_id='".$row4->provide_id."',user_id='".$row4->user_id."',amount_off='".$updatedoutstanding."',match_date='".$date."',expire_date='".$expire_date."',payment_type='".$row4->payment_type."'";
														$this->db->query($pair);
										$email_template = $this->home_model->get_email_template(4);
										if($email_template->num_rows() == 0) 
										{
											$this->template->error(lang("error_48"));
										}
										$email_template = $email_template->row();
										$result6 = $this->Provide_help->getuser();
										foreach($result6 as $row6)
										{
											if($row6->id == $row4->user_id)
											{
												$email = $row6->email;
														$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
											}
										}
										foreach($result6 as $row6)
										{
											if($row6->id == $row4->paired_with)
											{
												$email_template = $this->home_model->get_email_template(10);
													$email_template = $email_template->row();
													$email = $row6->email;
													$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
											}
											
										}
									}

								}
								$outstanding = $outstanding-$row2->amount_off;
								
							}
						}
						}
						else
						{
							
								$checkpair = "select * from pair where amount_off='".$row->outstanding."' and paired_with='0' and user_id!='".$row->user_id."'and payment_confirm='' and payment_type='".$paymenttype."'";
								$checkpairlesslend = "select * from pair where amount_off<'".$row->outstanding."' and paired_with='0' and user_id!='".$row->user_id."'and payment_confirm='' and payment_type='".$paymenttype."'";
								$checkpairhighlend = "select * from pair where amount_off>'".$row->outstanding."' and paired_with='0' and user_id!='".$row->user_id."'and payment_confirm='' and payment_type='".$paymenttype."'";
							
							
						$checkpair = $this->db->query($checkpair);
						$checkpaircount = $checkpair->num_rows();
						$checkpairlesslend = $this->db->query($checkpairlesslend);
						$checkpairlesslendcount = $checkpairlesslend->num_rows();
						$checkpairhighlend = $this->db->query($checkpairhighlend);
						$checkpairhighlendcount = $checkpairhighlend->num_rows();
						$outstanding = $row->outstanding;
						
							if($checkpaircount>0)
							{	$checkpairresult = $checkpair->result();
								foreach ($checkpairresult as $row2)
								{
									$date = date("Y-m-d");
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
									$updatepair = "update pair set req_id='".$row->request_id."',match_date='".$date."',expire_date='".$expire_date."',paired_with='".$row->user_id."'where pair_id='".$row2->pair_id."'";
									$this->db->query($updatepair);
									$updaterequest = "update request set outstanding=outstanding-'".$row2->amount_off."'where request_id='".$row->request_id."'";
									$this->db->query($updaterequest);
									$result2 = $this->Provide_help->showpair(array("pair_id"=>$row2->pair_id));
										foreach($result2 as $row4)
										{
											$email_template = $this->home_model->get_email_template(4);
											if($email_template->num_rows() == 0) 
											{
												$this->template->error(lang("error_48"));
											}
											$email_template = $email_template->row();
											$result6 = $this->Provide_help->getuser();
											foreach($result6 as $row6)
											{
												if($row6->id == $row4->user_id)
												{
													$email = $row6->email;
														$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
												}
											}
											foreach($result6 as $row6)
											{
												if($row6->id == $row4->paired_with)
												{
													$email_template = $this->home_model->get_email_template(10);
													$email_template = $email_template->row();
													$email = $row6->email;
													$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
												}
												
											}
										}
										
								}
								
							}
							if($checkpairlesslendcount>0 && $checkpaircount==0)
							{

								$checkpairresult = $checkpairlesslend->result();
								foreach ($checkpairresult as $row2)
								{
									if($outstanding>$row2->amount_off && $outstanding!=0)
									{
									$date = date("Y-m-d");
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
									$updatepair = "update pair set req_id='".$row->request_id."',match_date='".$date."',expire_date='".$expire_date."',paired_with='".$row->user_id."'where pair_id='".$row2->pair_id."'";
									$this->db->query($updatepair);
									$updaterequest = "update request set outstanding=outstanding-'".$row2->amount_off."'where request_id='".$row->request_id."'";
									$this->db->query($updaterequest);
									$result2 = $this->Provide_help->showpair(array("pair_id"=>$row2->pair_id));
									foreach($result2 as $row4)
									{
										$email_template = $this->home_model->get_email_template(4);
										if($email_template->num_rows() == 0) 
										{
											$this->template->error(lang("error_48"));
										}
										$email_template = $email_template->row();
										$result6 = $this->Provide_help->getuser();
										foreach($result6 as $row6)
										{
											if($row6->id == $row4->user_id)
											{
												$email = $row6->email;
														$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
											}
										}
										foreach($result6 as $row6)
										{
											if($row6->id == $row4->paired_with)
											{
												$email_template = $this->home_model->get_email_template(10);
													$email_template = $email_template->row();
													$email = $row6->email;
													$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
											}
											
										}
									}

								}
								$outstanding = $outstanding-$row2->amount_off;
								
							}

						}
							if($checkpairhighlendcount>0 && $checkpaircount==0 && $checkpairlesslendcount==0)
							{	$checkpairresult = $checkpairhighlend->result();
								foreach ($checkpairresult as $row2)
								{
									if($outstanding>0)
									{
										$updatedoutstanding = $row2->amount_off-$outstanding;
									$date = date("Y-m-d");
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
									$updatepair = "update pair set req_id='".$row->request_id."',amount_off='".$outstanding."',match_date='".$date."',expire_date='".$expire_date."',paired_with='".$row->user_id."'where pair_id='".$row2->pair_id."'";
									$this->db->query($updatepair);
									$updaterequest = "update request set outstanding='0' where request_id='".$row->request_id."'";
									$this->db->query($updaterequest);
									$result2 = $this->Provide_help->showpair(array("pair_id"=>$row2->pair_id));

									foreach($result2 as $row4)
									{
										$pair = "insert into pair set provide_id='".$row4->provide_id."',user_id='".$row4->user_id."',amount_off='".$updatedoutstanding."',match_date='".$date."',expire_date='".$expire_date."',payment_type='".$row4->payment_type."'";
														$this->db->query($pair);
										$email_template = $this->home_model->get_email_template(4);
										if($email_template->num_rows() == 0) 
										{
											$this->template->error(lang("error_48"));
										}
										$email_template = $email_template->row();
										$result6 = $this->Provide_help->getuser();
										foreach($result6 as $row6)
										{
											if($row6->id == $row4->user_id)
											{
												$email = $row6->email;
														$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
											}
										}
										foreach($result6 as $row6)
										{
											if($row6->id == $row4->paired_with)
											{
												$email_template = $this->home_model->get_email_template(10);
													$email_template = $email_template->row();
													$email = $row6->email;
													$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
											}
											
										}
									}

								}
								$outstanding = $outstanding-$row2->amount_off;
								
							}
						}
						}
					

					}
					else  // If previous payment not confirmed yet
					{

						
						if($row->amount_req > '5000')
						{
							
								$checkpair = "select * from pair where amount_off='".$row->outstanding."' and paired_with='0' and user_id!='".$row->user_id."'and payment_confirm='' and payment_type='".$paymenttype."'";
								$checkpairlesslend = "select * from pair where amount_off<'".$row->outstanding."' and paired_with='0' and user_id!='".$row->user_id."'and payment_confirm='' and payment_type='".$paymenttype."'";
								$checkpairhighlend = "select * from pair where amount_off>'".$row->outstanding."' and paired_with='0' and user_id!='".$row->user_id."'and payment_confirm='' and payment_type='".$paymenttype."'";

						$checkpair = $this->db->query($checkpair);
						$checkpaircount = $checkpair->num_rows();
						$checkpairlesslend = $this->db->query($checkpairlesslend);
						$checkpairlesslendcount = $checkpairlesslend->num_rows();
						$checkpairhighlend = $this->db->query($checkpairhighlend);
						$checkpairhighlendcount = $checkpairhighlend->num_rows();
						$outstanding = $row->outstanding;
						
							if($checkpaircount>0)
							{	$checkpairresult = $checkpair->result();
								foreach ($checkpairresult as $row2)
								{
									$date = date("Y-m-d");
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
									$updatepair = "update pair set req_id='".$row->request_id."',match_date='".$date."',expire_date='".$expire_date."',paired_with='".$row->user_id."'where pair_id='".$row2->pair_id."'";
									$this->db->query($updatepair);
									$updaterequest = "update request set outstanding=outstanding-'".$row2->amount_off."'where request_id='".$row->request_id."'";
									$this->db->query($updaterequest);
									$result2 = $this->Provide_help->showpair(array("pair_id"=>$row2->pair_id));
									foreach($result2 as $row4)
									{
										$email_template = $this->home_model->get_email_template(4);
										if($email_template->num_rows() == 0) 
										{
											$this->template->error(lang("error_48"));
										}
										$email_template = $email_template->row();
										$result6 = $this->Provide_help->getuser();
										foreach($result6 as $row6)
										{
											if($row6->id == $row4->user_id)
											{
												$email = $row6->email;
														$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
											}
										}
										foreach($result6 as $row6)
										{
											if($row6->id == $row4->paired_with)
											{
												$email_template = $this->home_model->get_email_template(10);
													$email_template = $email_template->row();
													$email = $row6->email;
													$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
											}
											
										}
									}

								}
								
							}

							if($checkpairlesslendcount>0 && $checkpaircount==0)
							{

								$checkpairresult = $checkpairlesslend->result();
								foreach ($checkpairresult as $row2)
								{
									if($outstanding>$row2->amount_off && $outstanding!=0)
									{
									$date = date("Y-m-d");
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
									$updatepair = "update pair set req_id='".$row->request_id."',match_date='".$date."',expire_date='".$expire_date."',paired_with='".$row->user_id."'where pair_id='".$row2->pair_id."'";
									$this->db->query($updatepair);
									$updaterequest = "update request set outstanding=outstanding-'".$row2->amount_off."'where request_id='".$row->request_id."'";
									$this->db->query($updaterequest);
									$result2 = $this->Provide_help->showpair(array("pair_id"=>$row2->pair_id));
									foreach($result2 as $row4)
									{
										$email_template = $this->home_model->get_email_template(4);
										if($email_template->num_rows() == 0) 
										{
											$this->template->error(lang("error_48"));
										}
										$email_template = $email_template->row();
										$result6 = $this->Provide_help->getuser();
										foreach($result6 as $row6)
										{
											if($row6->id == $row4->user_id)
											{
												$email = $row6->email;
														$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
											}
										}
										foreach($result6 as $row6)
										{
											if($row6->id == $row4->paired_with)
											{
												$email_template = $this->home_model->get_email_template(10);
													$email_template = $email_template->row();
													$email = $row6->email;
													$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
											}
											
										}
									}

								}
								$outstanding = $outstanding-$row2->amount_off;
								
							}

						}
							if($checkpairhighlendcount>0 && $checkpaircount==0 && $checkpairlesslendcount==0)
							{	$checkpairresult = $checkpairhighlend->result();
								foreach ($checkpairresult as $row2)
								{
									if($outstanding>0)
									{
										$updatedoutstanding = $row2->amount_off-$outstanding;
									$date = date("Y-m-d");
									$expire_date = date("Y-m-d", strtotime($date. '+2 days'));
									$updatepair = "update pair set req_id='".$row->request_id."',amount_off='".$outstanding."',match_date='".$date."',expire_date='".$expire_date."',paired_with='".$row->user_id."'where pair_id='".$row2->pair_id."'";
									$this->db->query($updatepair);
									$updaterequest = "update request set outstanding='0' where request_id='".$row->request_id."'";
									$this->db->query($updaterequest);
									$result2 = $this->Provide_help->showpair(array("pair_id"=>$row2->pair_id));

									foreach($result2 as $row4)
									{
										$pair = "insert into pair set provide_id='".$row4->provide_id."',user_id='".$row4->user_id."',amount_off='".$updatedoutstanding."',match_date='".$date."',expire_date='".$expire_date."',payment_type='".$row4->payment_type."'";
														$this->db->query($pair);
										$email_template = $this->home_model->get_email_template(4);
										if($email_template->num_rows() == 0) 
										{
											$this->template->error(lang("error_48"));
										}
										$email_template = $email_template->row();
										$result6 = $this->Provide_help->getuser();
										foreach($result6 as $row6)
										{
											if($row6->id == $row4->user_id)
											{
												$email = $row6->email;
														$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
											}
										}
										foreach($result6 as $row6)
										{
											if($row6->id == $row4->paired_with)
											{
												$email_template = $this->home_model->get_email_template(10);
													$email_template = $email_template->row();
													$email = $row6->email;
													$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
											}
											
										}
									}

								}
								$outstanding = $outstanding-$row2->amount_off;
								
							}
						}
						}
						else
						{
							
								$checkpair = "select * from pair where amount_off='".$row->outstanding."' and paired_with='0' and user_id!='".$row->user_id."'and payment_confirm='' and payment_type='".$paymenttype."'";
								$checkpairlesslend = "select * from pair where amount_off<'".$row->outstanding."' and paired_with='0' and user_id!='".$row->user_id."'and payment_confirm='' and payment_type='".$paymenttype."'";
								$checkpairhighlend = "select * from pair where amount_off>'".$row->outstanding."' and paired_with='0' and user_id!='".$row->user_id."'and payment_confirm='' and payment_type='".$paymenttype."'";
							
							
						$checkpair = $this->db->query($checkpair);
						$checkpaircount = $checkpair->num_rows();
						$checkpairlesslend = $this->db->query($checkpairlesslend);
						$checkpairlesslendcount = $checkpairlesslend->num_rows();
						$checkpairhighlend = $this->db->query($checkpairhighlend);
						$checkpairhighlendcount = $checkpairhighlend->num_rows();
						$outstanding = $row->outstanding;
						
							if($checkpaircount>0)
							{	$checkpairresult = $checkpair->result();
								foreach ($checkpairresult as $row2)
								{
									$date = date("Y-m-d");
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
									$updatepair = "update pair set req_id='".$row->request_id."',match_date='".$date."',expire_date='".$expire_date."',paired_with='".$row->user_id."'where pair_id='".$row2->pair_id."'";
									$this->db->query($updatepair);
									$updaterequest = "update request set outstanding=outstanding-'".$row2->amount_off."'where request_id='".$row->request_id."'";
									$this->db->query($updaterequest);
									$result2 = $this->Provide_help->showpair(array("pair_id"=>$row2->pair_id));
										foreach($result2 as $row4)
										{
											$email_template = $this->home_model->get_email_template(4);
											if($email_template->num_rows() == 0) 
											{
												$this->template->error(lang("error_48"));
											}
											$email_template = $email_template->row();
											$result6 = $this->Provide_help->getuser();
											foreach($result6 as $row6)
											{
												if($row6->id == $row4->user_id)
												{
													$email = $row6->email;
														$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
												}
											}
											foreach($result6 as $row6)
											{
												if($row6->id == $row4->paired_with)
												{
													$email_template = $this->home_model->get_email_template(10);
													$email_template = $email_template->row();
													$email = $row6->email;
													$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
												}
												
											}
										}
										
								}
								
							}
							if($checkpairlesslendcount>0 && $checkpaircount==0)
							{

								$checkpairresult = $checkpairlesslend->result();
								foreach ($checkpairresult as $row2)
								{
									if($outstanding>$row2->amount_off && $outstanding!=0)
									{
									$date = date("Y-m-d");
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
									$updatepair = "update pair set req_id='".$row->request_id."',match_date='".$date."',expire_date='".$expire_date."',paired_with='".$row->user_id."'where pair_id='".$row2->pair_id."'";
									$this->db->query($updatepair);
									$updaterequest = "update request set outstanding=outstanding-'".$row2->amount_off."'where request_id='".$row->request_id."'";
									$this->db->query($updaterequest);
									$result2 = $this->Provide_help->showpair(array("pair_id"=>$row2->pair_id));
									foreach($result2 as $row4)
									{
										$email_template = $this->home_model->get_email_template(4);
										if($email_template->num_rows() == 0) 
										{
											$this->template->error(lang("error_48"));
										}
										$email_template = $email_template->row();
										$result6 = $this->Provide_help->getuser();
										foreach($result6 as $row6)
										{
											if($row6->id == $row4->user_id)
											{
												$email = $row6->email;
														$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
											}
										}
										foreach($result6 as $row6)
										{
											if($row6->id == $row4->paired_with)
											{
												$email_template = $this->home_model->get_email_template(10);
													$email_template = $email_template->row();
													$email = $row6->email;
													$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
											}
											
										}
									}

								}
								$outstanding = $outstanding-$row2->amount_off;
								
							}

						}
							if($checkpairhighlendcount>0 && $checkpaircount==0 && $checkpairlesslendcount==0)
							{	$checkpairresult = $checkpairhighlend->result();
								foreach ($checkpairresult as $row2)
								{
									if($outstanding>0)
									{
										$updatedoutstanding = $row2->amount_off-$outstanding;
									$date = date("Y-m-d");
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
									$updatepair = "update pair set req_id='".$row->request_id."',amount_off='".$outstanding."',match_date='".$date."',expire_date='".$expire_date."',paired_with='".$row->user_id."'where pair_id='".$row2->pair_id."'";
									$this->db->query($updatepair);
									$updaterequest = "update request set outstanding='0' where request_id='".$row->request_id."'";
									$this->db->query($updaterequest);
									$result2 = $this->Provide_help->showpair(array("pair_id"=>$row2->pair_id));

									foreach($result2 as $row4)
									{
										$pair = "insert into pair set provide_id='".$row4->provide_id."',user_id='".$row4->user_id."',amount_off='".$updatedoutstanding."',match_date='".$date."',expire_date='".$expire_date."',payment_type='".$row4->payment_type."'";
														$this->db->query($pair);
										$email_template = $this->home_model->get_email_template(4);
										if($email_template->num_rows() == 0) 
										{
											$this->template->error(lang("error_48"));
										}
										$email_template = $email_template->row();
										$result6 = $this->Provide_help->getuser();
										foreach($result6 as $row6)
										{
											if($row6->id == $row4->user_id)
											{
												$email = $row6->email;
														$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
											}
										}
										foreach($result6 as $row6)
										{
											if($row6->id == $row4->paired_with)
											{
												$email_template = $this->home_model->get_email_template(10);
													$email_template = $email_template->row();
													$email = $row6->email;
													$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
											}
											
										}
									}

								}
								$outstanding = $outstanding-$row2->amount_off;
								
							}
						}
						}
					}
				}
				
				if($checkprevioushelpcount == 0) 
				{
						
						if($row->amount_req > '5000')
						{
							
								$checkpair = "select * from pair where amount_off='".$row->outstanding."' and amount_off<='5000' and paired_with='0' and user_id!='".$row->user_id."'and payment_confirm='' and payment_type='".$paymenttype."'";
								$checkpairlesslend = "select * from pair where amount_off<'".$row->outstanding."' and amount_off<='5000' and paired_with='0' and user_id!='".$row->user_id."'and payment_confirm='' and payment_type='".$paymenttype."'";
								$checkpairhighlend = "select * from pair where amount_off>'".$row->outstanding."' and amount_off<='5000' and paired_with='0' and user_id!='".$row->user_id."'and payment_confirm='' and payment_type='".$paymenttype."'";
							
							
						$checkpair = $this->db->query($checkpair);
						$checkpaircount = $checkpair->num_rows();
						$checkpairlesslend = $this->db->query($checkpairlesslend);
						$checkpairlesslendcount = $checkpairlesslend->num_rows();
						$checkpairhighlend = $this->db->query($checkpairhighlend);
						$checkpairhighlendcount = $checkpairhighlend->num_rows();
						$outstanding = $row->outstanding;
						
							if($checkpaircount>0)
							{	$checkpairresult = $checkpair->result();
								foreach ($checkpairresult as $row2)
								{
									$date = date("Y-m-d");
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
									$updatepair = "update pair set req_id='".$row->request_id."',match_date='".$date."',expire_date='".$expire_date."',paired_with='".$row->user_id."'where pair_id='".$row2->pair_id."'";
									$this->db->query($updatepair);
									$updaterequest = "update request set outstanding=outstanding-'".$row2->amount_off."'where request_id='".$row->request_id."'";
									$this->db->query($updaterequest);
									$result2 = $this->Provide_help->showpair(array("pair_id"=>$row2->pair_id));
										foreach($result2 as $row4)
										{
											$email_template = $this->home_model->get_email_template(4);
											if($email_template->num_rows() == 0) 
											{
												$this->template->error(lang("error_48"));
											}
											$email_template = $email_template->row();
											$result6 = $this->Provide_help->getuser();
											foreach($result6 as $row6)
											{
												if($row6->id == $row4->user_id)
												{
													$email = $row6->email;
														$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
												}
											}
											foreach($result6 as $row6)
											{
												if($row6->id == $row4->paired_with)
												{
													$email_template = $this->home_model->get_email_template(10);
													$email_template = $email_template->row();
													$email = $row6->email;
													$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
												}
												
											}
										}

								}
								
							}
							if($checkpairlesslendcount>0 && $checkpaircount==0)
							{

								$checkpairresult = $checkpairlesslend->result();
								foreach ($checkpairresult as $row2)
								{
									if($outstanding>$row2->amount_off && $outstanding!=0)
									{
									$date = date("Y-m-d");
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
									$updatepair = "update pair set req_id='".$row->request_id."',match_date='".$date."',expire_date='".$expire_date."',paired_with='".$row->user_id."'where pair_id='".$row2->pair_id."'";
									$this->db->query($updatepair);
									$updaterequest = "update request set outstanding=outstanding-'".$row2->amount_off."'where request_id='".$row->request_id."'";
									$this->db->query($updaterequest);
									$result2 = $this->Provide_help->showpair(array("pair_id"=>$row2->pair_id));
									foreach($result2 as $row4)
									{
										$email_template = $this->home_model->get_email_template(4);
										if($email_template->num_rows() == 0) 
										{
											$this->template->error(lang("error_48"));
										}
										$email_template = $email_template->row();
										$result6 = $this->Provide_help->getuser();
										foreach($result6 as $row6)
										{
											if($row6->id == $row4->user_id)
											{
												$email = $row6->email;
														$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
											}
										}
										foreach($result6 as $row6)
										{
											if($row6->id == $row4->paired_with)
											{
												$email_template = $this->home_model->get_email_template(10);
													$email_template = $email_template->row();
													$email = $row6->email;
													$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
											}
											
										}
									}

								}
								$outstanding = $outstanding-$row2->amount_off;
								
							}

						}
							if($checkpairhighlendcount>0 && $checkpaircount==0 && $checkpairlesslendcount==0)
							{	$checkpairresult = $checkpairhighlend->result();
								foreach ($checkpairresult as $row2)
								{
									if($outstanding>0)
									{
										$updatedoutstanding = $row2->amount_off-$outstanding;
									$date = date("Y-m-d");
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
									$updatepair = "update pair set req_id='".$row->request_id."',amount_off='".$outstanding."',match_date='".$date."',expire_date='".$expire_date."',paired_with='".$row->user_id."'where pair_id='".$row2->pair_id."'";
									$this->db->query($updatepair);
									$updaterequest = "update request set outstanding='0' where request_id='".$row->request_id."'";
									$this->db->query($updaterequest);
									$result2 = $this->Provide_help->showpair(array("pair_id"=>$row2->pair_id));

									foreach($result2 as $row4)
									{
										$pair = "insert into pair set provide_id='".$row4->provide_id."',user_id='".$row4->user_id."',amount_off='".$updatedoutstanding."',match_date='".$date."',expire_date='".$expire_date."',payment_type='".$row4->payment_type."'";
														$this->db->query($pair);
										$email_template = $this->home_model->get_email_template(4);
										if($email_template->num_rows() == 0) 
										{
											$this->template->error(lang("error_48"));
										}
										$email_template = $email_template->row();
										$result6 = $this->Provide_help->getuser();
										foreach($result6 as $row6)
										{
											if($row6->id == $row4->user_id)
											{
												$email = $row6->email;
														$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
											}
										}
										foreach($result6 as $row6)
										{
											if($row6->id == $row4->paired_with)
											{
												$email_template = $this->home_model->get_email_template(10);
													$email_template = $email_template->row();
													$email = $row6->email;
													$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
											}
											
										}
									}

								}
								$outstanding = $outstanding-$row2->amount_off;
								
							}
						}


						}
						else
						{
							
								$checkpair = "select * from pair where amount_off='".$row->outstanding."' and paired_with='0' and user_id!='".$row->user_id."'and payment_confirm='' and payment_type='".$paymenttype."'";
								$checkpairlesslend = "select * from pair where amount_off<'".$row->outstanding."' and paired_with='0' and user_id!='".$row->user_id."'and payment_confirm='' and payment_type='".$paymenttype."'";
								$checkpairhighlend = "select * from pair where amount_off>'".$row->outstanding."' and paired_with='0' and user_id!='".$row->user_id."'and payment_confirm='' and payment_type='".$paymenttype."'";
							
							
						$checkpair = $this->db->query($checkpair);
						$checkpaircount = $checkpair->num_rows();
						$checkpairlesslend = $this->db->query($checkpairlesslend);
						$checkpairlesslendcount = $checkpairlesslend->num_rows();
						$checkpairhighlend = $this->db->query($checkpairhighlend);
						$checkpairhighlendcount = $checkpairhighlend->num_rows();
						$outstanding = $row->outstanding;
						

							if($checkpaircount>0)
							{	$checkpairresult = $checkpair->result();
								foreach ($checkpairresult as $row2)
								{	$date = date("Y-m-d");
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
									
									$updatepair = "update pair set req_id='".$row->request_id."',match_date='".$date."',expire_date='".$expire_date."',paired_with='".$row->user_id."'where pair_id='".$row2->pair_id."'";
									$this->db->query($updatepair);
									$updaterequest = "update request set outstanding=outstanding-'".$row2->amount_off."'where request_id='".$row->request_id."'";
									$this->db->query($updaterequest);
									$result2 = $this->Provide_help->showpair(array("pair_id"=>$row2->pair_id));
										foreach($result2 as $row4)
										{
											$email_template = $this->home_model->get_email_template(4);
											if($email_template->num_rows() == 0) 
											{
												$this->template->error(lang("error_48"));
											}
											$email_template = $email_template->row();
											$result6 = $this->Provide_help->getuser();
											foreach($result6 as $row6)
											{
												if($row6->id == $row4->user_id)
												{
													$email = $row6->email;
														$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
												}
											}
											foreach($result6 as $row6)
											{
												if($row6->id == $row4->paired_with)
												{
													$email_template = $this->home_model->get_email_template(10);
													$email_template = $email_template->row();
													$email = $row6->email;
													$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
												}
												
											}
										}
										
								}
								
							}
							if($checkpairlesslendcount>0 && $checkpaircount==0)
							{

								$checkpairresult = $checkpairlesslend->result();
								foreach ($checkpairresult as $row2)
								{
									if($outstanding>$row2->amount_off && $outstanding!=0)
									{
									$date = date("Y-m-d");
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
									$updatepair = "update pair set req_id='".$row->request_id."',match_date='".$date."',expire_date='".$expire_date."',paired_with='".$row->user_id."'where pair_id='".$row2->pair_id."'";
									$this->db->query($updatepair);
									$updaterequest = "update request set outstanding=outstanding-'".$row2->amount_off."'where request_id='".$row->request_id."'";
									$this->db->query($updaterequest);
									$result2 = $this->Provide_help->showpair(array("pair_id"=>$row2->pair_id));
									foreach($result2 as $row4)
									{
										$email_template = $this->home_model->get_email_template(4);
										if($email_template->num_rows() == 0) 
										{
											$this->template->error(lang("error_48"));
										}
										$email_template = $email_template->row();
										$result6 = $this->Provide_help->getuser();
										foreach($result6 as $row6)
										{
											if($row6->id == $row4->user_id)
											{
												$email = $row6->email;
														$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
											}
										}
										foreach($result6 as $row6)
										{
											if($row6->id == $row4->paired_with)
											{
												$email_template = $this->home_model->get_email_template(10);
													$email_template = $email_template->row();
													$email = $row6->email;
													$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
											}
											
										}
									}

								}
								$outstanding = $outstanding-$row2->amount_off;
								
							}

						}
							if($checkpairhighlendcount>0 && $checkpaircount==0 && $checkpairlesslendcount==0)
							{	$checkpairresult = $checkpairhighlend->result();
								foreach ($checkpairresult as $row2)
								{
									if($outstanding>0)
									{
										$updatedoutstanding = $row2->amount_off-$outstanding;
									$date = date("Y-m-d");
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
									$updatepair = "update pair set req_id='".$row->request_id."',amount_off='".$outstanding."',match_date='".$date."',expire_date='".$expire_date."',paired_with='".$row->user_id."'where pair_id='".$row2->pair_id."'";
									$this->db->query($updatepair);
									$updaterequest = "update request set outstanding='0' where request_id='".$row->request_id."'";
									$this->db->query($updaterequest);
									$result2 = $this->Provide_help->showpair(array("pair_id"=>$row2->pair_id));

									foreach($result2 as $row4)
									{
										$pair = "insert into pair set provide_id='".$row4->provide_id."',user_id='".$row4->user_id."',amount_off='".$updatedoutstanding."',match_date='".$date."',expire_date='".$expire_date."',payment_type='".$row4->payment_type."'";
														$this->db->query($pair);
										$email_template = $this->home_model->get_email_template(4);
										if($email_template->num_rows() == 0) 
										{
											$this->template->error(lang("error_48"));
										}
										$email_template = $email_template->row();
										$result6 = $this->Provide_help->getuser();
										foreach($result6 as $row6)
										{
											if($row6->id == $row4->user_id)
											{
												$email = $row6->email;
														$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
											}
										}
										foreach($result6 as $row6)
										{
											if($row6->id == $row4->paired_with)
											{
												$email_template = $this->home_model->get_email_template(10);
													$email_template = $email_template->row();
													$email = $row6->email;
													$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
											}
											
										}
									}

								}
								$outstanding = $outstanding-$row2->amount_off;
								
							}
						}
						}
				}
			}
		}
		} 

	     /* AUTO MERGING OF UNPAIRED USER WITH GH USER OUTSTANDING LEFT */
	     $query="select * from ghremainder where outstanding>'0'";
	     $query = $this->db->query($query);
	     $querycount = $query->num_rows();
	     if($querycount>0)
	     {
	     	$queryresult = $query->result();
	     	foreach($queryresult as $queryrow)
	     	{
	     					$match_date = date("Y-m-d");
							$time = strtotime($match_date);
							$expiry = $this->Setphdynamic->showexpiry();
							foreach($expiry->result() as $expirydate)
							{
								$day = $expirydate->days;
							}
							$expiry_date = date("Y-m-d", strtotime($match_date. ' + '.$day.' days'));
							
								$user_id = $queryrow->user_id;
							
							$request =  $queryrow->outstanding;  // retrieving the amount for requesting help
							$date = date("Y-m-d");
							$outstanding = $request;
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
							/*$expire_date = date("Y-m-d", strtotime($date. '+2 days'));*/
							$result2 = $this->Provide_help->showpaircount(array("amount_off"=>$request,"paired_with"=>'0',"user_id!="=>$user_id,"payment_type"=>$queryrow->payment_type));	

								if($result2>0)
									{
									$result2 = $this->Provide_help->showpair(array("amount_off"=>$request,"paired_with"=>'0',"user_id!="=>$user_id,"payment_type"=>$queryrow->payment_type));
									
										foreach ($result2 as $row2) 
											{
												if($outstanding>0)
												{

												$outstanding = $outstanding - $row2->amount_off;
											$data = array("pair_id"=>$row2->pair_id);
											$data2 = array("paired_with"=>$user_id,"match_date"=>$date,"expire_date"=>$expiry_date,"byy"=>'GH');
											$result3 = $this->Provide_help->updatehelp($data,$data2);
												if($result3>0)
												{
													$result5 = $this->Provide_help->showpair(array("pair_id" => $row2->pair_id));
													foreach($result5 as $row5)
													{
														$email_template = $this->home_model->get_email_template(4);
														if($email_template->num_rows() == 0) 
														{
															$this->template->error(lang("error_48"));
														}
														$email_template = $email_template->row();
														$result6 = $this->Provide_help->getuser();
														foreach($result6 as $row6)
														{
															if($row6->id == $row5->user_id)
															{
																$email = $row6->email;
														$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
															}
														}
														foreach($result6 as $row6)
														{
															if($row6->id == $row5->paired_with)
															{
																$email_template = $this->home_model->get_email_template(10);
													$email_template = $email_template->row();
													$email = $row6->email;
													$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
															}
															
														}
														

													}
													//redirect('admin/ghgenerator/ghhistory');
												}
											}
												
											}
											
											$query="update ghremainder set outstanding='".$outstanding."'where user_id='".$user_id."'";
											$this->db->query($query);
									}
									$result2 = $this->Provide_help->showpaircount(array("amount_off<"=>$outstanding,"paired_with"=>'0',"user_id!="=>$user_id,"payment_type"=>$queryrow->payment_type));	

								if($result2>0)
									{
									$result2 = $this->Provide_help->showpair(array("amount_off<"=>$outstanding,"paired_with"=>'0',"user_id!="=>$user_id,"payment_type"=>$queryrow->payment_type));
									/*echo '<pre>';
									print_r($result2);
									echo '</pre>';
									die;*/	
										foreach ($result2 as $row2) 
											{
												if($outstanding >=$row2->amount_off)
												{
												$outstanding = $outstanding - $row2->amount_off;

											$date=date("Y-m-d");
											$data = array("pair_id"=>$row2->pair_id);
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
											/*$expire_date = date("Y-m-d", strtotime($date. '+2 days'));*/
											$data2 = array("paired_with"=>$user_id,"match_date"=>$date,"expire_date"=>$expire_date,"byy"=>'GH');
											$result3 = $this->Provide_help->updatehelp($data,$data2);
												if($result3>0)
												{

													$result5 = $this->Provide_help->showpair(array("pair_id" => $row2->pair_id));
													foreach($result5 as $row5)
													{
														$email_template = $this->home_model->get_email_template(4);
														if($email_template->num_rows() == 0) 
														{
															$this->template->error(lang("error_48"));
														}
														$email_template = $email_template->row();
														$result6 = $this->Provide_help->getuser();
														foreach($result6 as $row6)
														{
															if($row6->id == $row5->user_id)
															{
																$email = $row6->email;
														$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
															}
														}
														foreach($result6 as $row6)
														{
															if($row6->id == $row5->paired_with)
															{
																$email_template = $this->home_model->get_email_template(10);
													$email_template = $email_template->row();
													$email = $row6->email;
													$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
															}
															
														}
														

													}

													
												}
											}
											


												
											}
											 $query ="update ghremainder set outstanding=outstanding-'".$outstanding."'where user_id='".$user_id."'";
										
											$this->db->query($query);
											//redirect('admin/ghgenerator/ghhistory');
									}
									// Pairing with lend help if lend help amount is greater
                                if($outstanding>0)
                                {
									$result2 = $this->Provide_help->showpaircount(array("amount_off>"=>$outstanding,"paired_with"=>'0',"user_id!="=>$user_id,"payment_type"=>$queryrow->payment_type));	

								if($result2>0)
									{
									$result2 = $this->Provide_help->showpair(array("amount_off>"=>$outstanding,"paired_with"=>'0',"user_id!="=>$user_id,"payment_type"=>$queryrow->payment_type));
									/*echo '<pre>';
									print_r($result2);
									echo '</pre>';
									die;*/	
									$count = 0;
										foreach ($result2 as $row2) 
											{
												if($count==0)
												{
												if($outstanding <$row2->amount_off)
												{
												$updateamountoff = $outstanding;
												$outstanding = $row2->amount_off-$outstanding ;

											$date=date("Y-m-d");
											$data = array("pair_id"=>$row2->pair_id);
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
											$data2 = array("amount_off"=>$updateamountoff,"paired_with"=>$user_id,"match_date"=>$date,"expire_date"=>$expire_date,"byy"=>'GH');
											$result3 = $this->Provide_help->updatehelp($data,$data2);
												if($result3>0)
												{

													$result5 = $this->Provide_help->showpair(array("pair_id" => $row2->pair_id));
													foreach($result5 as $row5)
													{
														$pair = "insert into pair set provide_id='".$row5->provide_id."',user_id='".$row5->user_id."',amount_off='".$outstanding."',match_date='".$date."',expire_date='".$expire_date."',payment_type='".$row5->payment_type."'";
														$this->db->query($pair);
														$payment_type = $row5->payment_type;
														$email_template = $this->home_model->get_email_template(4);
														if($email_template->num_rows() == 0) 
														{
															$this->template->error(lang("error_48"));
														}
														$email_template = $email_template->row();
														$result6 = $this->Provide_help->getuser();
														foreach($result6 as $row6)
														{
															if($row6->id == $row5->user_id)
															{
																$email = $row6->email;
														$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
															}
														}
														foreach($result6 as $row6)
														{
															if($row6->id == $row5->paired_with)
															{
																$email_template = $this->home_model->get_email_template(10);
													$email_template = $email_template->row();
													$email = $row6->email;
													$email_template->message = $this->common->replace_keywords(array(
															"[NAME]" => $row6->username
															),
														$email_template->message);
													$this->common->send_email($email_template->title,
												 $email_template->message, $email);
															}
															
														}
														

													}

													
												}
												$count++;
											}
										}
										$query ="delete from ghremainder where user_id='".$user_id."'and payment_type='".$payment_type."'";
										
											$this->db->query($query);
											


												
											}
											 
											//redirect('admin/ghgenerator/ghhistory');
									}
	     	}


									// Pairing with lend help if lend help amount is greater code ends here
									
								}
							}


	     /* END OF AUTO MERGING OF UNPAIRED USER WITH GH USER OUTSTANDING LEFT */

		/* Request Help Matching Code Ends Here */

		/* OFFICIAL REPRESENTATIVE CODE STARTS HERE */
		/*$users = "select * from users where status!='0'";    // Fetching the users who are not blocked
		$users = $this->db->query($users);
		$userresult = $users->result();
		foreach($userresult as $userrow)
		{
			$checkreferals = "select * from users where referer='".$userrow->username."'";  // Fetching the referals of user
			$checkreferals = $this->db->query($checkreferals);
			$countreferalpair = 0;
			$checkreferalscount = $checkreferals->num_rows();
			$checkreferalscount = 60;
			$showreferral = $this->Setreferralmodel->showreferralbonus();
			foreach($showreferral->result() as $referalresult)
			{
				if($checkreferalscount>$referalresult->rangefrom && $checkreferalscount<$referalresult->rangeto)  // If User Refered upto 35 Members
				{
					
					
					$checkreferalresult = $checkreferals->result();
					foreach($checkreferalresult as $checkreferalrow)
					{
						$checkprovidehelp = "select * from provide where outstanding!=amount_off and user_id='".$checkreferalrow->id."'";
						$checkprovidehelp = $this->db->query($checkprovidehelp);
						$checkprovidecount = $checkprovidehelp->num_rows();
						if($checkprovidecount>0) // If the refered user comitted the lend help
						{
							$checkprovideresult = $checkprovidehelp->result();
							foreach($checkprovideresult as $checkproviderow)
							{

							$checkpair = "select * from pair where provide_id='".$checkproviderow->provide_id."'and payment_confirm='Confirmed'";
							$checkpair = $this->db->query($checkpair);
							$checkpaircount = $checkpair->num_rows();
								if($checkpaircount>0)
								{
									$countreferalpair++;
								}
							}
						}


					}
					$countreferalpair = 60;
					if($countreferalpair == $checkreferalscount) //IT MEANS USER REFERED REFERED UPTO 35 ACTIVE MEMBERS
					{
						$checkbonus = "select * from updatedbonus where user_id='".$userrow->id."'";
						$checkbonus = $this->db->query($checkbonus);
						$checkbonuscount = $checkbonus->num_rows();
						if($checkbonuscount==0)
						{
							$updatebonus = "insert into updatedbonus set user_id='".$userrow->id."',bonus='".$referalresult->per."',referralbonus_id='".$referalresult->referralbonus_id."'";
							$this->db->query($updatebonus);
							$email_template = $this->home_model->get_email_template(15);
							if($email_template->num_rows() == 0) 
							{
								$this->template->error(lang("error_48"));
							}
							$email_template = $email_template->row();
							$email = $userrow->email;
							$email_template->message = $this->common->replace_keywords(array(
						"[NO]" => $referalresult->rangefrom,
						"[PER]" => $referalresult->per
						),
					$email_template->message);
							$this->common->send_email($email_template->title,
						 $email_template->message, $email);
						}
						if($checkbonuscount>0)
						{   $checkbonusresult = $checkbonus->result();
							
							foreach($checkbonusresult as $checkbonusrow)
							{	
								$bonusid = $checkbonusrow->referralbonus_id;
									if($bonusid!=$referalresult->referralbonus_id)
									{
										$updatebonus = "update updatedbonus set bonus='".$referalresult->per."' where user_id='".$userrow->id."'";
											$this->db->query($updatebonus);
											$email_template = $this->home_model->get_email_template(16);
											if($email_template->num_rows() == 0) 
											{
												$this->template->error(lang("error_48"));
											}
											$email_template = $email_template->row();
											$email = $userrow->email;
											$email_template->message = $this->common->replace_keywords(array(
												"[NO]" => $referalresult->rangefrom,
												"[PER]" => $referalresult->per
												),
											$email_template->message);
											$this->common->send_email($email_template->title,
										 $email_template->message, $email);
									}
							}
						}
			
					}
				}
			}


			/*if($checkreferalscount>500)  // If User Refered upto 500 Members
			{
				$checkreferalresult = $checkreferals->result();
				foreach($checkreferalresult as $checkreferalrow)
				{
					$checkprovidehelp = "select * from provide where outstanding!=amount_off and user_id='".$checkreferalrow->id."'";
					$checkprovidehelp = $this->db->query($checkprovidehelp);
					$checkprovidecount = $checkprovidehelp->num_rows();
					if($checkprovidecount>0) // If the refered user comitted the lend help
					{
						$checkprovideresult = $checkprovidehelp->result();
						foreach($checkprovideresult as $checkproviderow)
						{

						$checkpair = "select * from pair where provide_id='".$checkproviderow->provide_id."'and payment_confirm='Confirmed'";
						$checkpair = $this->db->query($checkpair);
						$checkpaircount = $checkpair->num_rows();
							if($checkpaircount>0)
							{
								$countreferalpair++;
							}
						}
					}


				}
				if($countreferalpair == $checkreferalscount) //IT MEANS USER REFERED REFERED UPTO 500 ACTIVE MEMBERS
				{
					$checkbonus = "select * from updatedbonus where user_id='".$userrow->id."'";
					$checkbonus = $this->db->query($checkbonus);
					$checkbonuscount = $checkbonus->num_rows();
					if($checkbonuscount==0)
					{
						$checkbonusresult = $checkbonus->result();
						foreach($checkbonusresult as $checkbonusrow)
						{
							if($checkbonusrow->bonus =='10')
							{
								$updatebonus = "update updatedbonus set user_id='".$userrow->id."',bonus='15' where updatebonus_id='".$checkbonusrow->updatebonus_id."'";
								$this->db->query($updatebonus);
								$email_template = $this->home_model->get_email_template(16);
								if($email_template->num_rows() == 0) 
								{
									$this->template->error(lang("error_48"));
								}
								$email_template = $email_template->row();
								$email = $userrow->email;
								$this->common->send_email($email_template->title,
							 $email_template->message, $email);
							}
						}
					}
		
				}
			}*/


	/*	}  */



		/* OFFICIAL REPRESENTATIVE CODE ENDS HERE  */
	/*	$query="insert into test set test='hello'";
		$this->db->query($query);
*/
	}
	
}
?>