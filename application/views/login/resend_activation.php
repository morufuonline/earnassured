<div class="container">
    <div class="row">
    <div class="col-md-5 center-block-e">

<div class="login-page-header">
  Resend Activation Link
</div>
<div class="login-page">
<p>If you've not recieved the activation link, enter your email address that you used to create an account and we will send it to you.</p>
		
				<?php echo form_open(site_url("login/resend_activation_pro/")) ?>
    			<div class="input-group">
      				<span class="input-group-addon">@</span>
      				<input type="text" name="email" class="form-control">
    			</div><br />
    			<input type="submit" class="btn btn-primary form-control" value=" <?php echo lang("ctn_176") ?>">
    			<?php echo form_close() ?>

    			<p class="decent-margin align-center"><a href="<?php echo site_url("login") ?>"> <?php echo lang("ctn_177") ?></a></p>
</div>

</div>
</div>
</div>