	<div class="white-area-content">
<div class="db-header clearfix">
    <div class="page-header-title"> <span class="glyphicon glyphicon-cog"></span> <?php echo lang("ctn_537") ?></div>
   </div>
</div>

	

<p><?php echo lang("calculhmac(clent, data)tn_510") ?></p>

<hr>

<div class="panel panel-default">
<div class="panel-body">
<p class="panel-subheading"><?php echo lang("ctn_538") ?></p>
		<div class="form-group">
		<div class="col-md-12">
		<table class="table">
	    <?php echo form_open_multipart('account/account/passwordchangeconfirm');?>
	        <label>Current Password</label>
	    	<input type="password" name="current_password" class="form-control">
	    	<br>
	    	<label>New Password</label>
	    	<input type="password" name="new_pass1" class="form-control">
	    	<br>
	    	<label>Retype Password</label>
	    	<input type="password" name="new_pass2" class="form-control">
	    	<br>
	    	<input type="submit" class="btn btn-primary" value="Update Password">
	   <?php echo form_close();?>
	    </table>
	    </div>
	   
	</div>
	
</div>
</div>
</div>