	<div class="white-area-content">
<div class="db-header clearfix">
    <div class="page-header-title"> <span class="glyphicon glyphicon-cog"></span> <?php echo "GH Generator"; ?></div>
   </div>
</div>

	

<p><?php echo lang("calculhmac(clent, data)tn_510") ?></p>

<hr>

<div class="panel panel-default">
<div class="panel-body">
<p class="panel-subheading"><?php echo "GH Generator"; ?></p>
		<div class="form-group">
		<div class="col-md-12">
			<?php echo validation_errors(); ?>
			<?php echo form_open(site_url("admin/ghgenerator"), array("class" => "form-horizontal")) ?>
		<p style="color:red">
		<?php
		if(!empty($error))
		{
		print_r($error);
		}
		?>
	</p>
		<br>
		<label>Payment Channel </label>
		<select name="channel" class="form-control" required="">
	    		<option value="bitcoin">BITCOIN PAYMENT($)</option>
				<option value="perfect money">PERFECT MONEY($)</option>
				<option value="local">LOCAL(‎₦)</option>
	    	</select>
		<label>Gh Username</label>
		<input type="text" name="username" required class="form-control" placeholder="Gh Username">
		<br>
		<label>Lend Help Username</label>
		<input type="text" name="lendhelpusername" class="form-control" placeholder="Lend Help Username">
		<br>
		<label>Amount</label>
		<input type="text" type="tel" pattern="^\d{1,10}$" required  name="amount" class="form-control">
		<br>
		<input type="submit" class="btn btn-success" value="SUBMIT">
	   <?php echo form_close(); ?>
	    </div>
	   
	</div>
	
</div>
</div>
</div>