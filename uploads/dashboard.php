<?php
include 'api_config.php';
//include 'session.php';
include 'utlity.php';

$action = "";

	if(isset($_REQUEST['action']))
	{
		$action = $_REQUEST['action'];
	}
	
	//http://localhost/all_root/all_root_api/
	if($action == 'dashboard')
	{
		if(isset($_REQUEST['id']))
		{ 
			$data1 = array();
			$data2 = array();
			$data3 = array();
			$data4 = array();
			$data5 = array();
			$data6 = array();
			$data7 = array();
			$user_id = $_REQUEST['id'];
			
			$cred_score = mysql_query("SELECT * from cred_score where user_id = '$user_id'");
		   //$cred_score = mysql_fetch_assoc($cred_score);
		   
		   $offered = mysql_query("SELECT * from provide_help order by ph_id desc limit 0,2");
		   //$offered = mysql_fetch_assoc($query);
		   
		   $received = mysql_query("SELECT * from provide_help where payment_confirm = 'Confirmed' order by ph_id desc limit 0,2");
		   //$received = mysql_fetch_assoc($query);
		   
		   $totalOffered = mysql_query("SELECT SUM(amount_off) as amount_offered FROM provide_help");
		   //$totalOffered = mysql_fetch_assoc($query);
		   
		   $totalReceived = mysql_query("SELECT SUM(amount_off) as amount_received FROM provide_help where payment_confirm = 'Confirmed'");
		   //$totalReceived = mysql_fetch_assoc($query);
		   
		   $mymaturing = mysql_query("SELECT * FROM provide_help where user_id = '$user_id' limit 0,5");
		  
		   $testimonial = mysql_query("SELECT * FROM testimony where status = 'YES' order by test_id desc limit 0,5");
		   
				if($user_id=='1')
				{
					$pendingprovide = mysql_query("SELECT * FROM provide_help where payment_confirm = 'awaiting' And paired_with != ''");
					
				}
				else
				{
					$pendingprovide = mysql_query("SELECT * FROM provide_help where user_id = '$user_id' And payment_confirm = 'awaiting' And paired_with != ''");
					
				}
				if($user_id =='1')
				{	
					$pendingget = mysql_query("SELECT * FROM provide_help where payment_confirm = 'awaiting' And user_id !=''");
					
				}
				else
				{
					$pendingget = mysql_query("SELECT * FROM provide_help where paired_with = '$user_id' And payment_confirm = 'awaiting' And user_id !=''");
					
				}
				
				$confirmed = mysql_query("SELECT * FROM provide_help where payment_confirm = 'Confirmed'");
				
				$users = mysql_query("SELECT * FROM users");
				
										$jj = 0;
										while($u = mysql_fetch_assoc($users))
										{	
											$data = array();
											if($u['id'] == 1)continue;
										
											if(!empty($u['profile_pic']) && file_exists('../uploads/'.$u['profile_pic']))
												$data['profile_pic'] = "../uploads/".$u['profile_pic']."";
											else
												
												$data['profile_pic'] = "../uploads/noimage.jpeg";
												$data['username'] = $u['username'];
												
												if($u['status'] == 1)
													$data['status'] = 'active';
													else
													$data['status'] = 'blocked';
													array_push($data1,$data);
											$jj++;
											if($jj == 6)
												break;
												
										}
										//jsonResult('true', 'Success', $data1 );
									
						if($_REQUEST['id'] == '1')
						{
							$data = array();
					$data['Account Status'] = 'Account Active';
					array_push($data2,$data);
						}
						else
						{
							
							while($row = mysql_fetch_assoc($cred_score))
								
							{	$q;
								$data = array();
								$users = mysql_query("SELECT * FROM users");
									while($user = mysql_fetch_assoc($users))
								 	{
									 	if($user['id'] == $_REQUEST['id'])
									 	{
									 		if($user['status'] == '1')
									 		{
												$data8['status'] = 'Account Active';
						 					}

					 						if($user['status'] == '0')
					 						{
												$data8['status'] = 'Account Blocked';
											}
										}
										//array_push($data1,$data);
									}
							$data8['score'] = $row['score'];
							//array_push($data2,$data);
							}
							//jsonResult('true', 'Success', $data8 );
						}
						
						 		//if(!empty($pendingprovide)){
						 		if(mysql_num_rows($pendingprovide)){
									//echo "hi";
									while($row = mysql_fetch_assoc($pendingprovide))
									{//echo "hi1";
										$data = array();
										if($row['paired_with'] == '0')
										{//echo "hi2";
											$data8['paired_with'] = 'Help Provided : Not Matched';
									 		
										}
										else
										{	
											$users = mysql_query("SELECT * FROM users");
											while($user = mysql_fetch_assoc($users))
											{ 
												$data = array();
									  			if($user['id'] == $row['paired_with'])
									  			{
													$data8['paired_with'] = 'Help Provided : Matched';
									  			}
												//array_push($data1,$data);
									 		}
										}
										//array_push($data2,$data);
										break;
									}
								}
								else{
									//$data = array();
									$data8['paired_with'] = 'Help Provided : Not Matched';
									
								//array_push($data2,$data);
								}
								//jsonResult('true', 'Success', $data1 );
								
								//if(!empty($pendingget)){
								if(mysql_num_rows($pendingget)){
									while($row = mysql_fetch_assoc($pendingget))
									//foreach ($pendingget as $row) 
									{ $data = array();
										if($row['user_id'] == '0')
										{
											$data8['user_id'] = 'Help Requested : Not Matched';
									 		//echo 'Help Requested : Not Matched';
										}
										else
										{
											$users = mysql_query("SELECT * FROM users");
											while($user = mysql_fetch_assoc($users))
											{
									  			if($user['id'] == $row['user_id'])
									  			{
													$data8['user_id'] = 'Help Requested : Matched';
									  			}
												//array_push($data3,$data);
									 		}

										}
										break;
										//array_push($data3,$data);
									}
									//jsonResult('true', 'Success', $data1 );
								}
								else{
									//$data = array();
									$data8['user_id'] = 'Help Requested : Not Matched';
									//array_push($data3,$data);
									}
									//jsonResult('true', 'Success', $data1 );
											if(!empty($offered))
											{
												$data = array();
												$i = 0;
												while($row = mysql_fetch_assoc($offered))
												{
													$users = mysql_query("SELECT * FROM users");
													while($user = mysql_fetch_assoc($users))
													{
														if($user['id'] == $row['user_id'])
														{
															 //echo $user['username']; echo $row['amount_off'];  echo $row['start_date']; 
															 $data['username'] = $user['username'];
															 $data['amount_off'] = $row['amount_off'];
															 $data['start_date'] = $row['start_date'];
															$i++;
															$i == 2?($i=0):'';
														}
														
													}
												}
												array_push($data4,$data);
												
												
											}	
										//jsonResult('true', 'Success', $data1 );
											if(!empty($received))
											{
												$data = array();
												$i = 0;
												while($row = mysql_fetch_assoc($received))
												{
													$users = mysql_query("SELECT * FROM users");
													while($user = mysql_fetch_assoc($users))
													{
														if($user['id'] == $row['user_id'])
														{
															$class = $i == 0?'blue':'green';
														 $data['username'] = $user['username'];
														 $data['amount_off'] = $row['amount_off'];
														 $data['start_date'] = $row['start_date'];	
															$i++;
															$i == 2?($i=0):'';
														}
														
													}
													array_push($data5,$data);
												}
												
											}	
											//jsonResult('true', 'Success', $data1 );
											while($confirm = mysql_fetch_assoc($confirmed))
											{
														$data = array();
														$pic = $name = '';
														$users = mysql_query("SELECT * FROM users");
														while($u = mysql_fetch_assoc($users))
														{
															if($u['id'] == $confirm['paired_with'])
															{
																
																if(!empty($u['profile_pic']) && file_exists('../uploads/'.$u['profile_pic']))
																{
																	$data['profile_pic'] = "../uploads/".$u['profile_pic']." ";	
																
																}
																else 
																{
																	$pic = '';
																	$data['name'] = $u['username'];
																
																}
															}
															
														}
														//$data['profile_pic'] = "<img src='../uploads/".$u['profile_pic']."' />";
														$pic =  $pic == ''?"../uploads/noimage.jpeg":$pic;
														
														$data['profile_pic'] = $pic;
														$data['match_date'] = $confirm['match_date'];
														$data['name'] = $name;
														$data['amount_off'] = $confirm['amount_off'];
																
													array_push($data6,$data);			
											}
											//jsonResult('true', 'Success', $data1 );
									$testimonial = mysql_query("SELECT * FROM testimony where status = 'YES' order by test_id desc limit 0,5");		
									while($row = mysql_fetch_assoc($testimonial))
									{	
										$data = array();
										$users = mysql_query("SELECT * FROM users");
										while($user = mysql_fetch_assoc($users))
										{
											if($user['username'] == $row['username'])
											{
								
													if(!empty($user['profile_pic']) && file_exists('../uploads/'.$user['profile_pic']))
													{
													$data['profile_pic'] = "../uploads/".$user['profile_pic']." ";
													}
													else
													{ 
														$data['profile_pic'] = "../uploads/noimage.jpeg";
													}
														$data['username'] = $user['username'];
														$data['message'] = $row['message'];
														
													
											}
											
										}
										array_push($data7,$data);
									} 
									
			//jsonResult('true', 'Success', $data1 );
			
			$result=array(
				'status'=>'true',
				'message'=>'success',
				
				'Recent Members'=>$data1,
				'General Stats'=>$data8,
				//'referralsbonus1'=>$data3,
				'Recent Helps Offered'=>$data4,
				'Recent Helps Received'=>$data5,
				'Payment conform'=>$data6,
				'testimonial'=>$data7,
				);
				$json = json_encode($result);
				echo $json;
		}
		else 
		{
			jsonResult('false', 'All field are required', '');
		}
	}
?>