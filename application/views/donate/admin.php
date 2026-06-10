	<div class="white-area-content">
		<div class="db-header clearfix">
		<div class="alert alert-danger">
  <strong>REASONS FOR  DONATION TO ADMIN</strong><br>
  The administration of EARN ASSURED Limited in a bid to promote and sustain the administrative system has deemed it necessary for all her members to make a kind donation of 2% of their total interest earned, as a constructive measure to enable EARN ASSURED maintain the following:
  <br>
  1. Their servers
  <br>
  2. Their staff
  <br>
  3. Charity program
  <br>
  4. Longevity and
  <br>
  5. Maintenance of Earnassured.com 
  <br>
  Therefore, support our vision by donating just 2% of your earning to Earn Assured Administrators. Bear in mind that all funds received from you are used for sole purpose to keep this great community alive for a life time. Always take part in this free will donation because you are part of us.
<br>
Thank You
</div>
    		<div class="page-header-title"> <span class="glyphicon glyphicon-cog"></span> Donate to Admin</div>
   		</div>
	</div>

	<hr>
	
	<div class="panel panel-default">
		<div class="panel-body">
			<p class="panel-subheading"></p>
			<div class="form-group">
				<div class="col-md-12">
					<table class="table">
					    <?php echo form_open(site_url("donate/admin"), array("class" => "form-horizontal")) ?>
					    	
					    	<?php
					    	if(!empty($error))
					    	{
					    		?>
					    		<div class="alert alert-danger">
							    	<p style="color:red">
								    	<?php
								    		print_r($error);
								    	?>
								    </p>
					    		</div>
					    <?php
					    }
					    ?>
						
					    	<?php if($this->session->flashdata('message')):?>
						    	<div class="alert alert-success">
					    		<p style="color:#000;">
					    		<?php
					    			echo $this->session->flashdata('message');
					    		?>
					    		</p>
					    	</div>
					    	<?php endif;?>
							<div class="alert alert-success">
							<strong>Bitcoin:<?php
												foreach($admindonate as $admin)
												{
													echo $admin->bitcoin;
												}
												?></strong>
							<br>
							<?php
							foreach($admindonate as $admin)
							{
								?>
							<strong>Perfect Money Account Name: <?php echo $admin->bankname; ?><br>Perfect Money Name: <?php echo $admin->accountname; ?><br>Email: <?php echo $admin->accountno; ?><br>Phone: <?php echo $admin->ifsccode; ?></strong>
							<?php
							}
							?>
							</div>
							<br>
					    	<label style="color: #000;">Payment Channel</label>
					    	<select name="channel" class="form-control" required>
					    		<!-- <option value="bitcoin">BITCOIN PAYMENT($)</option> -->
								<option value="bitcoin">BITCOIN PAYMENT</option>
								<option value="perfectmoney">PERFECT MONEY PAYMENT</option>
					    	</select>
					    	<br>
					    	<label style="color: #000;">Amount</label>
					    	<input type="text" class="form-control" pattern="^\d{1,10}$" required name="amount">
					    	<br>
					    	<label style="color: #000;"><b> Payment Details</b></label>
					    	<textarea class="form-control" name="donation_details" required rows="5"></textarea>
					    	<br>
					    	<input type="submit" class="btn btn-primary" value="Confirm Donation" name="confirm">
					    <?php echo form_close(); ?>
					    </table>
	    		</div>
	   		</div>
		</div>
	</div>
</div>
