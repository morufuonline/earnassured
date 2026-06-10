l	<div class="clearfix"></div>
	<div class="white-area-content hide">
		<div class="db-header clearfix ">
    		<div class="page-header-title ">
    			<span class="glyphicon glyphicon-cog"></span> <?php echo "Dashboard"; ?>
    		</div>
       	</div>
    <?php /*
    if($this->user->info->ID!='1')
    {
    	?>
    	<div class="alert alert-success">
  <strong></strong> Your Email Is Now Verified.
</div>
<?php
    }*/
    ?>
	</div>


<div class="row">
	<div class="col-xs-12">
		<div class="row">
		    <div class="col-md-12"><a class="btn primary-btn gh" href="<?php echo base_url('provide/provide');?>">Give Help</a><a class="btn primary-btn rh" href="<?php echo base_url('request/request');?>">Recieve Help</a></div>
			<div class="space-6"></div>

			<div class="col-sm-4 infobox-container">
				<div class="aa">
				<div class="widget-box transparent" id="recent-box">
					<div class="widget-header">
						<h4 class="widget-title lighter smaller">
							<i class="fa fa-users" aria-hidden="true"></i>&nbsp;Recent Members
						</h4>
					</div>

					<div class="widget-body">
						<div class="widget-main padding-4">
							<div class="tab-content padding-8">
								<div id="member-tab" class="tab-pane active">
									<div class="clearfix">
										<?php
										$jj = 0;
										/*echo '<pre>';
										print_r($recentmember);
										echo '</pre>';
										die;*/
										foreach($recentmember as $u){
											if($u->id == 1) continue;
										?>
										<div class="itemdiv memberdiv">
											<div class="user">
											<?php 
											if(!empty($u->profile_pic) && file_exists('./uploads/'.$u->profile_pic))
												echo "<img alt='".$u->username."' src='./uploads/".$u->profile_pic."' />";
											else
												echo "<img alt='".$u->username."' src='./uploads/noimage.jpeg' />";
											?>
											</div>

											<div class="body">
												<div class="name">
													<a href="#"><?php echo $u->username;?></a>
												</div>

												<div class="time">
													<i class="ace-icon fa fa-clock-o"></i>
													<span class="green"><?php echo $u->username; ?></span>
												</div>

												<div>
												<?php 
												if($u->status == 1)
													echo '<span class="label label-success label-sm">active</span>';
												else
													echo '<span class="label label-warning label-sm">blocked</span>';
												?>
												</div>
											</div>
										</div>
										<?php 
											$jj++;
											if($jj == 6)
												break;
										}
										?>
									</div>

									<div class="space-4 hide"></div>

									<div class="center hide">
										<i class="ace-icon fa fa-users fa-2x green middle"></i>

										&nbsp;
										<a href="<?php echo base_url('admin/member/member');?>" class="btn btn-sm btn-white btn-info">
											See all members &nbsp;
											<i class="ace-icon fa fa-arrow-right"></i>
										</a>
									</div>

						
								</div><!-- /.#member-tab -->
							</div>
						</div><!-- /.widget-main -->
					</div><!-- /.widget-body -->
				</div><!-- /.widget-box -->
			</div>
			</div>


			<div class="vspace-12-sm"></div>

			<div class="col-sm-4 infobox-container">
				<div class="panel-title">
					General Stats
				</div>
				<div class="panel-body" style="background:#fff;">
					<?php
						
						if($this->user->info->ID=='1')
						{
					?>
					
				 	<div class="easypie" data-percent="100">
				 		<font color="green"><b>Account Active</b></font><canvas height="110" width="110"></canvas>
				 	</div>
					<div class="easypie" data-percent="100"><font color="green"><span>100%</span>Percentage Earning</font><canvas height="110" width="110"></canvas></div>
					<?php
						}
						else
						{
							/*echo '<pre>';
							print_r($cred_score);
							echo '</pre>';	*/						
							foreach ($cred_score as $row)
							{
					?>	
					
								
				 				<div class="easypie" data-percent="100">
								 	<?php
								 	foreach($users as $user)
								 	{
									 	if($user->id == $this->user->info->ID)
									 	{
									 		if($user->status == '1')
									 		{
					?>
								 				<font color="green"><b>Account Active</b></font><canvas height="110" width="110"></canvas>
								 
					<?php
						 					}

					 						if($user->status == '0')
					 						{
					 		?>
				 								<font color="red"><b>Account<br>Blocked</b></font><canvas height="110" width="110"></canvas>
					 		<?php
											}
								
										}
									}
								}
							
					?>	

								</div>
							
							<?php
							$date = date("Y-m-d");
							$query = "select * from provide where end_date>='".$date."'and user_id='".$this->user->info->ID."' limit 1";
							$queryresult = $this->db->query($query);
							$queryresult = $queryresult->result();
							if(!empty($queryresult))
							{
								foreach($queryresult as $percentage)
								{
									$date1 = $percentage->start_date;
									$date2 = $percentage->end_date;
									$diff = abs(strtotime($date2) - strtotime($date1));
									$years = floor($diff / (365*60*60*24));
									$months = floor(($diff - $years * 365*60*60*24) / (30*60*60*24));
									$days = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24)/ (60*60*24));
									$per = 70/$days;
									$diff = abs(strtotime($date) - strtotime($date1));
									$years = floor($diff / (365*60*60*24));
									$months = floor(($diff - $years * 365*60*60*24) / (30*60*60*24));
									$days = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24)/ (60*60*24));
									$updateper = $per*$days;
									?>
									<div class="easypie" data-percent="<?php echo $row->score;?>"><font color="green"><span><?php echo round($updateper); ?>%</span>Percentage Earning</font><canvas height="110" width="110"></canvas></div>
									<?php

									
								}
							}
							else
							{
								?>
								<div class="easypie" data-percent="<?php echo $row->score;?>"><font color="green"><span>0%</span>Percentage Earning</font><canvas height="110" width="110"></canvas></div>
								<?php
							}
							
						}
						?>

							<div class="easypie" data-percent="100">
						 		<font color="green">
						 		<b>
						 		<?php
						 		if(!empty($pendingprovide))
									foreach ($pendingprovide as $row) {
										if($row->paired_with == '0')
										{
									 		echo 'Help Provided : <p style="color:#E8BA4B;display:inline">Not Matched</p>' ;
									 		echo '<br/>';
										}
										else
										{
											foreach ($users as $user) 
									 		{
									  			if($user->id == $row->paired_with)
									  			{
									  				echo 'Help Provided : <p style="color:#E8BA4B;display:inline">Matched With '.$user->username.'</p>';
									  				echo '<br/>';
									 			}
									 		}
										}
										break;
									}
								else
									echo 'Help Provided : <p style="color:#E8BA4B;display:inline">Not Matched</p>';
								    echo '<br/>';
								?>
								<?php
								
								if(!empty($pendingget))
									foreach ($pendingget as $row) {
										if($row->user_id == '0')
										{
									 		echo 'Help Requested : <p style="color:#E8BA4B;display:inline">Not Matched</p>';
										}
										else
										{
											foreach ($users as $user) 
									 		{
									  			if($user->id == $row->user_id)
									  			{
									  				echo 'Help Requested :<p style="color:#E8BA4B;display:inline">Matched With '.$user->username.'</p>';
									 			}
									 		}

										}
										break;
									}
								else
									echo 'Help Requested : <p style="color:#E8BA4B;display:inline">Not Matched</p>';
								?>	
						 		</b>
						 		</font>
						 		<canvas height="110" width="110"></canvas>
						 	</div> 
				</div>
			 </div> 

			<div class="vspace-12-sm"></div>

			<div class="col-sm-4">
				<div class="vd"><iframe width="100%" height="315" src="https://www.youtube.com/embed/l9jOJk30eQs" frameborder="0" allowfullscreen></iframe></div>
			</div><!-- /.col -->
		</div><!-- /.row -->

		<div class="hr hr10 hr-dotted"></div>
		<div class="row">
			<div class="col-sm-6">
				<div class="widget-box transparent">
					<div class="widget-header widget-header-flat">
						<h4 class="widget-title lighter">
							<i class="ace-icon fa fa-signal"></i>
							Help Offered Stats
						</h4>

						<div class="widget-toolbar">
							<a href="#" data-action="collapse">
								<i class="ace-icon fa fa-chevron-up"></i>
							</a>
						</div>
					</div>

					<div class="widget-body">
						<div class="widget-main padding-4">
							<div id="sales-charts"></div>
						</div><!-- /.widget-main -->
					</div><!-- /.widget-body -->
				</div><!-- /.widget-box -->
			</div><!-- /.col -->

			<div class="col-sm-6">
				<div class="widget-box transparent">
					<div class="widget-header widget-header-flat">
						<h4 class="widget-title lighter">
							<i class="ace-icon fa fa-signal"></i>
							Help Received Stats
						</h4>

						<div class="widget-toolbar">
							<a href="#" data-action="collapse">
								<i class="ace-icon fa fa-chevron-up"></i>
							</a>
						</div>
					</div>

					<div class="widget-body">
						<div class="widget-main padding-4">
							<div id="sales-charts1"></div>
						</div><!-- /.widget-main -->
					</div><!-- /.widget-body -->
				</div><!-- /.widget-box -->
			</div><!-- /.col -->
		</div><!-- /.row -->
		<div class="hr hr10 hr-dotted"></div>
        <style>
        	.slider-ver .nav-tabs > li {
    			border-bottom: 1px solid #333;
    			float: left;
    			margin-bottom: -1px;
    			width: 100%;
    			font-size:25px;
				}
				.slider-ver .nav-tabs > li a{color:#333; padding:50px 0; text-align:center;
                  	background: #e2e2e2; /* For browsers that do not support gradients */
    				background: -webkit-linear-gradient(#e2e2e2, #fff); /* For Safari 5.1 to 6.0 */
    				background: -o-linear-gradient(#e2e2e2, #fff); /* For Opera 11.1 to 12.0 */
    				background: -moz-linear-gradient(#e2e2e2, #fff); /* For Firefox 3.6 to 15 */
    				background: linear-gradient(#e2e2e2, #fff); /* Standard syntax */
				}
				.help-mn {
    min-height: 375px;
}
#member-tab1 h4 {
    background: #2a3f54 none repeat scroll 0 0;
    color: #fff;
    padding: 10px;
}
.itemdiv.memberdiv{border-bottom:0px solid #ddd;}
.grn{background:#519136; color:#fff; padding:5px;}
.easypie{width:100%;height: 90px;
    padding-top: 15px;}
    .panel-title{ background: #519136 none repeat scroll 0 0 !important;margin-top: 3px;}
        </style>
		<div class="row">
			

			<div class="bb">
				<div class="col-sm-6">
					<div class="widget-box transparent help-mn" id="recent-box">
						<div class="widget-header">
							<h4 class="widget-title lighter smaller">
								<i class="ace-icon fa fa-rss orange"></i>RECENT
							</h4>

							<div class="widget-toolbar no-border">
								<ul class="nav nav-tabs" id="recent-tab">
									<li class="active">
										<a data-toggle="tab" href="#task-tab">Helps Offererd</a>
									</li>

									<li>
										<a data-toggle="tab" href="#member-tab1">Helps Received</a>
									</li>

									<li>
										<a data-toggle="tab" href="#comment-tab">Last 10 Payments</a>
									</li>
								</ul>
							</div>
						</div>

						<div class="widget-body">
							<div class="widget-main padding-4">
								<div class="tab-content padding-8">
									<div id="task-tab" class="tab-pane active">
											
										<h4 class="smaller lighter green">
										<i class="ace-icon fa fa-list"></i>
												Recent Helps Offered
											</h4>

											<?php
											if(!empty($offered))
											{
												echo '<ul id="tasks" class="item-list">';
												$i = 0;
												foreach ($offered as $row) {
													foreach($users as $user)
													{
														if($user->id == $row->user_id)
														{
															$class = $i == 0?'orange':'green';
											?>
															<li class="item-<?php echo $class;?> clearfix">
																<label class="inline">
																	<span class="lbl"> <?php echo $user->username; ?> Offered : <span class="grn"><?php echo $row->amount_off; ?>&nbsp;<?php echo $row->payment_type; ?></span></span>
																	<span><?php echo $row->start_date; ?></span>
																</label>
															</li>	
											<?php
															$i++;
															$i == 2?($i=0):'';
														}
													}
												}
												echo '</ul>';
											}	
											?>
									</div>

									<div id="member-tab1" class="tab-pane">
										<div class="clearfix">
											<h4 class="smaller lighter green">
												<i class="ace-icon fa fa-list"></i>
												Recent Helps Received
											</h4>
											
											<?php
											
											if(!empty($received))
											{
												echo '<ul id="tasks" class="item-list">';
												$i = 0;
												foreach ($received as $row) {
													foreach($users as $user)
													{
														if($user->id == $row->paired_with)
														{
															$class = $i == 0?'blue':'green';
											?>
															<li class="item-<?php echo $class;?> clearfix">
																<label class="inline">
																	<span class="lbl"> <?php echo $user->username; ?> received : <span class="grn"><?php echo $row->amount_off; ?>&nbsp;<?php echo $row->payment_type; ?></span></span>
																	<!--<span><?php echo $row->start_date; ?></span>-->
																</label>
															</li>	
											<?php
															$i++;
															$i == 2?($i=0):'';
														}
													}
												}
												echo '</ul>';
											}	
											?>
										</div>

										
									</div><!-- /.#member-tab -->

									<div id="comment-tab" class="tab-pane">
										<div class="comments">
											<?php
											foreach ($confirmed as $confirm) {
											?>
												<div class="itemdiv dialogdiv">
													<?php
														$pic = $name = '';
														foreach ($users as $u) {
															//echo '<pre>'; print_r($user); echo '<pre>';
															if($u->id == $confirm->paired_with)
															{
																//echo $user->id." = ".$confirm->paired_with;
																//echo "<br />".$user->profile_pic;
																if(!empty($u->profile_pic) && file_exists('./uploads/'.$u->profile_pic))
																	$pic =  "<img alt='".$u->username."' src='./uploads/".$u->profile_pic."' />";
																else $pic = '';
																$name = $u->username;
															}
														}
														$pic =  $pic == ''?"<img alt='".$name."' src='./uploads/noimage.jpeg' />":$pic;
														?>
														<div class="user"><?php echo $pic;?></div>

														<div class="body">
															<div class="time">
																<i class="ace-icon fa fa-clock-o"></i>
																<span class="green"><?php echo $confirm->match_date; ?></span>
															</div>
															<div class="name">
																<a href="#"><?php echo $name; ?></a>
															</div>
															<div class="text"><?php echo $confirm->amount_off; ?></div>
														</div>
													</div>
												
												<?php
												}
												?>
										</div>

										
									</div>
								</div>
							</div><!-- /.widget-main -->
						</div><!-- /.widget-body -->
					</div><!-- /.widget-box -->
				</div><!-- /.col -->

				<div class="col-sm-6">
					<div class="widget-box">
						<div class="widget-header">
							<h4 class="widget-title lighter smaller">
								<i class="ace-icon fa fa-comment blue"></i>
								Testimonials
							</h4>
						</div>

						<div class="widget-body">
							<div class="widget-main no-padding">
								<div class="dialogs">
									<?php
									foreach($testimonial as $row) 
									{
										foreach($users as $user)
										{
											if($user->username == $row->username)
											{
									?>
											<div class="itemdiv dialogdiv">
												<div class="user">
													<?php
													if(!empty($user->profile_pic) && file_exists('./uploads/'.$user->profile_pic))
														echo "<img alt='".$user->username."' src='./uploads/".$user->profile_pic."' />";
													else
														echo "<img alt='".$user->username."' src='./uploads/noimage.jpeg' />";
													?>
												</div>

												<div class="body">
													<!-- <div class="time">
														<i class="ace-icon fa fa-clock-o"></i>
														<span class="green">4 sec</span>
													</div> -->

													<div class="name">
														<a href="#"><?php echo $user->username;?></a>
													</div>
													<div class="text"><?php echo $row->message;?></div>
												</div>
											</div>
									
									<?php 	}
										}
									} ?>
									
								</div>

								
							</div><!-- /.widget-main -->
						</div><!-- /.widget-body -->
					</div><!-- /.widget-box -->
				</div><!-- /.col -->
			</div>

			
		</div><!-- /.row -->

		<!-- PAGE CONTENT ENDS -->
	</div><!-- /.col -->
</div><!-- /.row -->

<?php /*?>
<p><?php echo lang("calculhmac(clent, data)tn_510") ?></p>
<div class="panel panel-default dashb">
<div class="panel-body">
	 <div class="row">
	  <div class="col-lg-4 col-xs-12">
<div class="panel panel-widget"> 
<div class="panel-title">
General Stats
</div>
<div class="panel-body">
	<?php
		
		if($this->user->info->ID=='1')
		{
?>
<div class="easypie" data-percent="100"><span>100%</span>Cred Score<canvas height="110" width="110"></canvas></div>
 <div class="easypie" data-percent="100">
 	<font color="green"><b>Account<br>Active</b></font><canvas height="110" width="110"></canvas></div>
<?php
		}
else
{
	foreach ($cred_score as $row) {
?>	
	
		<div class="easypie" data-percent="<?php echo $row->score;?>"><span><?php echo $row->score; }?>%</span>Cred Score<canvas height="110" width="110"></canvas></div>
 <div class="easypie" data-percent="100">
 	<?php
 	 foreach($users as $user)
 	{
	 	if($user->id == $this->user->info->ID)
	 		{
	 			if($user->status == '1')
	 			{
	 				?>
 	<font color="green"><b>Account<br>Active</b></font><canvas height="110" width="110"></canvas>
 </div>
 	<?php
 }

	 		if($user->status == '0')
	 		{
	 		?>
 		<font color="red"><b>Account<br>Blocked</b></font><canvas height="110" width="110"></canvas></div>
 <?php
}
?>
<?php
}
}
}
?>
 

 

</div>
</div>
 
 



</div>

<div class="col-lg-8 col-xs-12">
<div class="widget socialbox bg-clr" >
<p class="text">
	<?php
	foreach ($offered as $row) {
		foreach($users as $user)
		{
			if($user->id == $row->user_id)
			{
		?>
<font size="3"> <?php echo $user->username; ?> Offered : <?php echo $row->amount_off; ?></font>
<br><font size="2"> <?php echo $row->start_date; ?></font><br>
			<?php
			}
		}
		?>

<?php
}
?>
 </p>
 
</div>

</div>

<div class="col-lg-8 col-xs-12">
<div class="widget socialbox bg-clr-a"> 
<p class="text">
	<?php
	foreach ($received as $row) {
		foreach($users as $user)
		{
			if($user->id == $row->paired_with)
			{
	?>
<font size="3"> <?php echo $user->username; ?> received : <?php echo $row->amount_off; ?></font>
<br><font size="2"> <?php echo $row->start_date; ?></font><br>
			<?php
			}
		}
	}
			?>
</p></div>
</div>
<div class="col-lg-12 col-xs-12">
<div class="panel panel-widget">
<div class="panel-title">
PENDING "PROVIDE HELP" <span class="label label-warning"></span>
</div>
<div class="panel-search">
</div>
<div class="panel-body table-responsive border">
<table class="table table-hover table-striped">
<thead>
<tr>
<th>REQ ID</th>
<th>Amount</th>
<th>Match Date</th>
<th>Penalty Date</th>
<th>Recipient</th>

</tr>
</thead>
<tbody>
</tbody>
<?php
foreach ($pendingprovide as $row) {
?>
<tr>
<td><?php echo $row->ph_id; ?></td>
<td><span class="right label label-success"><?php echo $row->amount_off; ?></span></td>
<td><?php echo $row->match_date; ?></td>
<td><?php echo $row->expire_date; ?></td>
<?php
if($row->paired_with == '0')
{
	echo '<td>No Paired Member</td>';
}
else
{
foreach ($users as $user) 
	{
		if($user->id == $row->paired_with)
		{

	?>

<td><?php echo $user->username; ?></td>
	<?php
		}
	}
	?>
</tr>
<?php
}
}
?>
</table>
</div>
</div>
<div class="panel panel-widget">
<div class="panel-title">
PENDING "GET HELP"<span class="label label-warning"></span>
</div>
<div class="panel-search">
</div>
<div class="panel-body table-responsive">
<table class="table table-hover table-striped">
<thead>
<tr>
<th>REQ ID</th>
<th>Paired Amount</th>
<th>Match Date</th>
<th>Penalty Date</th>
<th>Payment By</th>
</tr>
</thead>
<tbody>
</tbody>
<?php
foreach ($pendingget as $row) {
?>
<tr>
<td><?php echo $row->ph_id; ?></td>
<td><span class="right label label-success"><?php echo $row->amount_off; ?></span></td>
<td><?php echo $row->match_date; ?></td>
<td><?php echo $row->expire_date; ?></td>
<?php
if($row->user_id == '0')
{
	echo '<td>No Paired Member </td>';	
}
else
{
foreach ($users as $user) 
	{
		if($user->id == $row->user_id)
		{
	?>
	<td><?php echo $user->username; ?></td>
	<?php
		}
	}
	?>
</tr>
<?php
}
}
?>
</table>
</div>
</div>
</div>
</div>
</div>



 


<div class="row">
 <div class="col-md-12 col-lg-12">


 
<div class="col-lg-12 col-md-12 panel panel-widget">
<div class="panel-title">
LAST 10 MUTUAL PROFIT CONFIRMED PAYMENTS<span class="label label-warning"></span>
</div>
<div class="panel-search">
</div>
<div class="panel-body table-responsive">
<table class="table table-hover table-striped">
<thead>
<tr>
<th>DATE</th>
<th>MEMBER</th>
<th>AMOUNT RECEIVED</th>
</tr>
</thead>
<tbody>
	<?php
	foreach ($confirmed as $confirm) {
		?>
<tr>
<td><font size="2"><?php echo $confirm->match_date; ?></font></td>
<?php
foreach ($users as $user) {
	if($user->id == $confirm->paired_with)
	{
?>
<td><font size="2"><?php echo $user->username; ?></font></td>
<?php
}
}
?>
<td><span class="right label label-success"><?php echo $confirm->amount_off; ?></span></td>
</tr>
<?php
}
?>
</table>
</div>
</div>
</div>
 
 
<div class="col-md-12 col-lg-12">
 
<div class="panel panel-widget">
<div class="panel-title">
My Maturing Donations (Top 7)
<ul class="panel-tools panel-tools-hover">

</ul>
</div>
<div class="panel-body">
<ul class="basic-list">
	<?php 
	foreach ($mymaturing as $row) {
		foreach($users as $user)
		{
			if($user->id == $row->user_id)
			{
		?>
<li><?php echo $row->amount_off; ?> usd <span class="right label label-danger"></span></li>
			<?php
			}
		}
	}
			?>
</ul>
</div>
</div>
 
<div class="panel panel-widget">
<div class="panel-title">
Last 8 Testimonies (India)
<!--<ul class="panel-tools panel-tools-hover">
<li><a class="icon"><i class="fa fa-refresh"></i></a></li>
<li><a class="icon minimise-tool"><i class="fa fa-minus"></i></a></li>
<li><a class="icon expand-tool"><i class="fa fa-expand"></i></a></li>
<li><a class="icon closed-tool"><i class="fa fa-times"></i></a></li>
</ul>-->
</div>
<div class="panel-body">
<div class="row testimonial">
<?php
	foreach($testimonial as $row) 
	{
		foreach($users as $user)
		{
			if($user->username == $row->username)
			{
		?>
                <!--First column -->
                <div class="col-lg-12 mb-r">

                    <!--Card-->
                    <div class="card testimonial-card">

                        <!--Background color-->
                        <div class="card-up">
                        </div>

                        <!--Avatar-->

                        <div class="avatar">
  <?php if($user->profile_pic == '')   // Checking wheather it contain image or not
		{
			?>
		<img src=<?php base_url(); ?>/uploads/noimage.jpeg alt="img" class="img">
		<?php

		}
else 
{?>
			
	<img alt="Sample avatar image" class="rounded-circle img-responsive" src="<?php base_url(); ?>/uploads/<?php echo $user->profile_pic;?>">
  <?php  } ?>
			       </div>
                        <div class="card-block">
                            <!--Name-->
                            <h4 class="card-title">Anna Doe</h4>
                            <hr>
                            <!--Quotation-->
                            <p><?php  echo $row->message; ?> </p>
                        </div>

                    </div>
                    <!--/.Card-->
                </div>
		  <?php } }  } ?>
                <!--First column -->

                

              

            </div>
			
			
<!--<div class="panel-body">
<ul class="basic-list">
<li> My name is Blessing Uche. I am a participant in Mutual Profit Nigeria.
I provided a help of N120,000 on 12/01/2017 and received total sum of N258,000 with my referral bonus inclusive on 11/02/2017.
Mutual Profit really pays! May Mutual Profit lives for ever!&nbsp;&nbsp;<br><span class="right label label-primary">Blessing Uche</span><br><span class="right label label-success">258,000</span><br></li><li> My name is Smart, I am Mutual Profit participant. I provided help of N50,000 on the 7th of January,2017 and I requested for help of N69,000 on the 8th of February, 2017 including Registration bonus. I am so happy. Long Live Mutual Profit.&nbsp;&nbsp;<br><span class="right label label-primary">Smart</span><br><span class="right label label-success">69,000</span><br></li><li> I am enwerem uzoma from FCT I pH 50k 18 January and today 17th February I go an alert of 74k (plus referral) Mutual Profit is a good choice after all.&nbsp;&nbsp;<br><span class="right label label-primary">Enwerem Uzoma E</span><br><span class="right label label-success">74,000</span><br></li><li> My name is ukaejioha Thankgod,I PH help of 100000 at the end of 1month I received help of 130000#,long life Mutual Profit.&nbsp;&nbsp;<br><span class="right label label-primary">Ukaejioha thankgod</span><br><span class="right label label-success">130,000</span><br></li><li> I provided help with 150 USD, after 30 days I received help of 288 USD including referral bonuses.
Mutual Profit has really made my day in the online space!!!
Long live Mutual Profit!!!&nbsp;&nbsp;<br><span class="right label label-primary">Frank Isaac</span><br><span class="right label label-success">$ 288</span><br></li><li> Wow I never believed it till I got alert today. I provided help of 50k and got help of 69k after 30 days. I love Mutual Profit.&nbsp;&nbsp;<br><span class="right label label-primary">ESTHER DARA</span><br><span class="right label label-success">69,000</span><br></li><li> I am soo hapi abt gethelpworldwide.com that came in Nigeria I provided help of 40.000 then on the, 12/2/2017 I got my money back wch is 56.000naire thankz gethelpworldwide.com for coming into Nigeria&nbsp;&nbsp;<br><span class="right label label-primary">Okpalla.H.</span><br><span class="right label label-success">56,000</span><br></li><li> I PH of 500k nd GH 660k including referral bonus&nbsp;&nbsp;<br><span class="right label label-primary">Adetayo adebola</span><br><span class="right label label-success">660,000</span><br></li>
</ul><br>
<a href="#"><span class="right label label-danger">View More Testimonies</span></a>
</div>-->
</div> 
 
</div>
 </div>
 

<div class="col-md-12 col-lg-3">
<!--<div class="panel panel-widget">
<div class="panel-title">
Inbox <span class="label label-danger">5</span>
<ul class="panel-tools">
<li><a class="icon minimise-tool"><i class="fa fa-minus"></i></a></li>
<li><a class="icon expand-tool"><i class="fa fa-expand"></i></a></li>
<li><a class="icon closed-tool"><i class="fa fa-times"></i></a></li>
</ul>
</div>
<!--<div class="panel-body" style="display: block;">
<ul class="mailbox-inbox">
<li>
<a href="#" class="item clearfix">
<img src="<?php //base_url(); ?>/images/profileimg.png" alt="img" class="img">
<span class="from">System Admin</span>
Your credibility score has been dropped to zero as penalty for not providing the donation you promised. You have also lost all your pending referral bonuses <br><br>Please contact support for possible reactivation of account <span class="date">2017-02-28 23:08:15</span>
</a>
</li>
<li>
<a href="#" class="item clearfix">
<img src="<?php //base_url(); ?>/images/profileimg.png" alt="img" class="img">
<span class="from">System Admin</span>
You are required to provide help of $ 500.00 to Edna <span class="date">2017-02-27 19:09:18</span>
</a>
</li>
<li>
<a href="#" class="item clearfix">
<img src="<?php //base_url(); ?>/images/profileimg.png" alt="img" class="img">
<span class="from">System Admin</span>
You are required to provide help of $ 300.00 to Ekelaka Lisa <span class="date">2017-02-26 02:24:40</span>
</a>
</li>
<li>
<a href="#" class="item clearfix">
<img src="<?php //base_url(); ?>/images/profileimg.png" alt="img" class="img">
<span class="from">System Admin</span>
You cancelled your offer to provide help of 200.00, 5% credibility score deducted from your account as penalty <span class="date">2017-02-16 07:01:12</span>
</a>
</li>
</ul>
</div>
</div>-->
</div>

<?php */?>