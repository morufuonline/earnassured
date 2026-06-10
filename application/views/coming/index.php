<!DOCTYPE html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7"> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8"> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9"> <![endif]-->
<!--[if gt IE 8]><!--> <html class="no-js"> <!--<![endif]-->
	<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>EARN ASSURED COMING SOON</title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	

	<link href='https://fonts.googleapis.com/css?family=Work+Sans:400,300,600,400italic,700' rel='stylesheet' type='text/css'>
	
	<!-- Animate.css -->
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/animate.css">
	<!-- Icomoon Icon Fonts-->
	<link rel="icon" type="image/png" href="<?php echo base_url() ?>images/favicon/favicon.png" sizes="32x32">
    <link rel="icon" type="image/png" href="<?php echo base_url() ?>images/favicon/favicon.png" sizes="16x16">
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/icomoon.css">
	<!-- Bootstrap  -->
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/bootstrap.css">
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/font-awesome.min.css">
	<!-- Theme style  -->
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/style.css">

	<!-- Modernizr JS -->
	<script src="<?php echo base_url(); ?>assets/js/modernizr-2.6.2.min.js"></script>
	<!-- FOR IE9 below -->
	<!--[if lt IE 9]>
	<script src="js/respond.min.js"></script>
	<![endif]-->

	</head>
	<body id="fh5co-header" class="fh5co-cover" role="banner" style="background-image:url(<?php echo base_url(); ?>assets/images/img_bg_1.jpg);" data-stellar-background-ratio="0.5">
	<div class="overlay"></div>
	<div class="fh5co-loader"></div>
	
	<div id="page">
	<nav class="fh5co-nav" role="navigation">
		<div class="container">
			<div class="row">
				<div class="col-xs-12 text-center">
					<div id="fh5co-logo"><a href="index.html"><img src="<?php echo base_url(); ?>assets/images/logo.png" class="img-responsive"></a></div>
				</div>
			</div>
		</div>
	</nav>

	<header>
		
		<div class="container">
			<div class="row">
				<div class="col-md-8 col-md-offset-2 text-center">
					<div class="display-t">
						<div class="display-tc animate-box" data-animate-effect="fadeIn">
							<!--<h1>EARNASSURED <br>COMING SOON</h1>-->
							<p style="text-align:justify">Earn Assured Limited is a registered Peer to Peer Donation company based in UK. It's a platform where members can Lend Financial help to each other and also Receive financial Help without third party interference.You can EARN 160% RETURN in 28 days by Lending Financial help to members, you can also Receive financial Help through Bitcoin and Perfect Money. EA as we fondly call it was designed to last for a long time. All members are expected to participate to achieve this common goal..."TO LAST FOREVER". We have tried our best to make this System the most perfect Platform. JOIN NOW AND BE PART OF THIS REVOLUTION....</p>
							<div class="simply-countdown simply-countdown-one"></div>
							<div class="row">
							  <?php if(!empty($this->session->flashdata('globalmsg'))) :?>
                <div class="container projects-wrap">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="alert alert-success"><b><span class="glyphicon glyphicon-ok"></span></b> <?php echo $this->session->flashdata('globalmsg') ?></div>
                        </div>
                    </div>
                </div>
        <?php endif; ?>
								<h2>Register With Us</h2>
								<?php if(!empty($referer))
								{
									echo '<p style=color:#e0a33b>You Are Been Refered By '.$referer.'</p>';

								}
								if(!empty($fail)) : ?>
								
								<div class="alert alert-danger"><?php echo $fail ?></div>
								
							<?php endif; ?>
							
							
								<?php echo form_open(site_url('coming'), array("class" => "form-horizontal","id"=>"fh5co-header-subscribe")) ?>
									<div class="col-md-12 col-md-offset-0">
										<div class="form-group">
											<input type="email" class="form-control" id="email-in" name="email" value="<?php if(isset($email)) echo $email; ?>" placeholder="email">
											<input type="text" class="form-control" id="username" name="username" value="<?php if(isset($username)) echo $username; ?>" placeholder="Username">
											<!--<input type="button" class="btn btn-default" value="<?php echo lang("ctn_210") ?>" onclick="checkUsername()" />-->
											<div id="username_check"></div>
											<input type="password" class="form-control" id="password-in" name="password" value="" placeholder="Password">
											<input type="password" class="form-control" id="cpassword-in" name="password2" value="" placeholder="Confirm Password">
											<input type="text" class="form-control" id="name-in" name="first_name" value="<?php if(isset($first_name)) echo $first_name ?>" placeholder="First Name">
											<input type="text" class="form-control" id="name-in" name="last_name" value="<?php if(isset($last_name)) echo $last_name ?>" placeholder="Last Name">
											<input type="text" class="form-control" id="phone" name="phone" placeholder="Phone">
											<select class="form-control" id="sponser" name="sponser">
								    		<option value="">Select Country</option>
								    		<?php
								    		foreach ($country as $row2) {
								    			echo '<option value='.$row2->countryName.'>'.$row2->countryName.'</option>';
								    		}
								    		?>
								    	</select>
								    	<input type="text" class="form-control" id="bitcoin" name="bitcoin" placeholder="Bitcoin Address(Optional)">
								    		<input type="text" class="form-control" name="bankname" placeholder="Perfect Money Account(Optional)">
								    		<input type="text" class="form-control" name="accountname" placeholder="My Perfect Money Name(Optional)">
								    	<!--	<input type="text" class="form-control" name="accountno" placeholder="Perfect Money Email">
								    		<input type="text" class="form-control" name="ifsccode" placeholder="Perfect Money Phone">-->
								    	<?php if(!$this->settings->info->disable_captcha) : ?>
								    		<div class="captcha">
									    	 <div class="row">
									    	 <div class="col-md-12 col-xs-12 "><?php echo $cap['image'] ?>
									    	 </div></div>
											<input type="text" class="form-control" id="captcha-in" name="captcha" placeholder="<?php echo lang("ctn_306") ?>" value="">
									    </div>
									    <?php endif; ?>

		  								<input type="hidden" name="referer" value="<?php echo $referer;?>" />


											<button type="submit" class="btn btn-primary">Sign Up</button>
										
										</div>
										
									</div>
								
									
											</div>
									<?php echo form_close(); ?>
									<center>
										<p style="text-align:justify">Company Name: EARN ASSURED LIMITED</p>
											<p style="text-align:justify">Registeration Number: 10657319</p>
											<p style="text-align:justify">Our Address: 118, R M 101 High Street, Purley, United Kingdom, CR8 2AD</p>
									</center>
								<h2>Join Our Groups</h2>
								<ul class="fh5co-social-icons">
									<li><a href="https://web.facebook.com/groups/134469620427462/"><i class="fa fa-facebook"></i></a></li>
									<li><a href="https://twitter.com/earn_assured"><i class="fa fa-twitter"></i></a></li>
									<li><a href="https://join.skype.com/juIm8eifBpzT"><i class="fa fa-skype" aria-hidden="true"></i></a></li>
									
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</header>


	<div class="gototop js-top">
		<a href="#" class="js-gotop"><i class="icon-arrow-up"></i></a>
	</div>
	
	<!-- jQuery -->
	<script src="<?php echo base_url(); ?>assets/js/jquery.min.js"></script>
	<!-- jQuery Easing -->
	<script src="<?php echo base_url(); ?>assets/js/jquery.easing.1.3.js"></script>
	<!-- Bootstrap -->
	<script src="<?php echo base_url(); ?>assets/js/bootstrap.min.js"></script>
	<!-- Waypoints -->
	<script src="<?php echo base_url(); ?>assets/js/jquery.waypoints.min.js"></script>

	<!-- Stellar -->
	<script src="<?php echo base_url(); ?>assets/js/jquery.stellar.min.js"></script>

	<!-- Count Down -->
	<script src="<?php echo base_url(); ?>assets/js/simplyCountdown.js"></script>
	<!-- Main -->
	<script src="<?php echo base_url(); ?>assets/js/main.js"></script>

	<script>
    var d = new Date(new Date().getTime() + 40 * 120 * 120 * 2000);

    // default example
    simplyCountdown('.simply-countdown-one', {
        year: d.getFullYear(),
        month: d.getMonth() + 1,
        day: d.getDate()
    });

    //jQuery example
    $('#simply-countdown-losange').simplyCountdown({
        year: d.getFullYear(),
        month: d.getMonth() + 1,
        day: d.getDate(),
        enableUtc: false
    });
</script>

	</body>
</html>

