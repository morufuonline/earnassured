	<div class="white-area-content">
	<div class="db-header clearfix">
	<div class="page-header-title"> <span class="glyphicon glyphicon-cog"></span> <?php echo lang("ctn_536") ?></div>
	</div>
	</div>



	<p><?php echo lang("calculhmac(clent, data)tn_510") ?></p>

	<hr>

	<div class="panel panel-default">
	<div class="panel-body pro-manage">
	<p class="panel-subheading"><?php /*echo lang("ctn_530")*/ ?></p>
	<div class="form-group">
	<div class="col-md-6">
	<table class="table">
	<?php
	foreach($result as $row)
	{
	?>
	<h2> <?php echo $row->username; ?> </h2>	
	<?php echo form_open_multipart('account/account/profilemanagement');?>
	<label>Phone</label>
	<input type="text" class="form-control" name="phone" value="<?php echo $row->phone; ?>">
	<br>
	<label>Country: <?php echo $row->leva; ?></label>
	<br>
	<input type="submit" class="btn btn-success" value="UPDATE">
	<?php echo form_close(); ?>
	<br>
	<br>
	<br>
	<?php echo form_open_multipart('account/account/profilepicupload');?>
	<label><b> Upload/Change Profile</label>
	<input type="file" name="userfile" class="form-control">
	<input type="hidden" name="userid" value="<?php echo $row->id; ?>">
	<input type="hidden" name="hidden_image" value='<?php echo $row->profile_pic; ?>'>
	<br>
	<input type="submit" class="btn btn-primary" value="Upload">
	</table>
	</div>
	</form>
	<?php echo form_close(); ?>
	<div class="col-md-6">
		<?php if($row->profile_pic==""){
			?>
			<div class="pr-pic">
				<img src="<?php echo base_url(); ?>uploads/noimage.jpeg" class="img-responsive">
			</div>
		<?php
		}else{?>
	<div class="pr-pic">
	<img src=<?php echo base_url(); ?>uploads/<?php echo $row->profile_pic; ?> class="img-responsive">
	</div>
	<?php }?>
	</div>

	<?php
	}
	?>

	</div>

	</div>
	</div>
	</div>
