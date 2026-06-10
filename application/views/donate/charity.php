	<div class="white-area-content">
		<div class="db-header clearfix">
    		<div class="page-header-title"> <span class="glyphicon glyphicon-cog"></span> Donate to Charity</div>
   		</div>
	</div>

	<p></p>

	<hr>
	
	<div class="panel panel-default">
		<div class="panel-body">
			<p class="panel-subheading"><?php echo lang("ctn_525") ?></p>
			<div class="form-group">
				<div class="col-md-12">
					<div class="tbl">
						<table class="table">
					    <?php echo form_open(site_url("donate/charity"), array("class" => "form-horizontal")) ?>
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
												foreach($charitydonate as $charity)
												{
													echo $charity->bitcoin;
												}
												?></strong>
							<br>
							<?php
							foreach($charitydonate as $charity)
							{
								?>
							<strong>Perfect Money Account Name: <?php echo $charity->bankname; ?><br>Perfect Money Name: <?php echo $charity->accountname; ?><br>Email: <?php echo $charity->accountno; ?><br>Phone: <?php echo $charity->ifsccode; ?></strong>
							<?php
							}
							?>
							</div>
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
					    	<label style="color: #000;"><b> Payment Details </b></label>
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
</div>
