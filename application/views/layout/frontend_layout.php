<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>WORLD'S BEST FINANCIAL COMMUNITY</title>
        <link rel="icon" type="image/png" href="<?php echo base_url() ?>images/favicon/favicon.png" sizes="32x32">
		<link rel="icon" type="image/png" href="<?php echo base_url() ?>images/favicon/favicon.png" sizes="16x16">
		<link href="<?php echo base_url();?>css/bootstrap.min.css" rel="stylesheet">
        <link href="<?php echo base_url();?>css/style.css" rel="stylesheet" type="text/css">
        <link href="https://fonts.googleapis.com/css?family=Roboto:100,100i,300,300i,400,400i,500,500i,700,700i,900,900i" rel="stylesheet">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.6.3/css/font-awesome.min.css"> 
		<script src="<?php echo base_url(); ?>js/ser-time.js"></script>
		<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
	<style type="text/css"> 
	.logo{float: left;} 
    .navbar-default .navbar-nav > li > a { padding: 29px 8px;}
    .box-circle{min-height: 395px;}
     .box-circle p{text-align: justify;}
	.header-tp{background:#e8ba4b; padding: 10px 0;}
	.header-tp p{color:#fff; margin:6px 0 0px;}
	.navbar-default .navbar-nav > li > a {padding: 29px 11px !important; font-size: 14px;}
	a.time {
    color: #fff;
    display: block;
    padding: 5px 0 0;
    padding-left: 37px;
    margin: 0 20px 0 0;
}
a.time {
    background: url(../images/time.png) left center no-repeat;
    float: left;
    background-size: 30px 30px;
}
a.time > small {
    display: block;
    font-size: 13px;
    text-transform: capitalize;
}
a.time > span {
    / display: block; /
    / line-height: 20px; /
    / font-size: 20px; /
}
    </style>
    </style>
    </head>
    <body>

<div class="header-tp">
	<div class="container">
		<div class="row">
			<div class="col-sm-5 col-md-5 col-xs-12">
			  
			<p>EARN ASSURED LTD UK Registered Company No: 10657319	</p>				
		<!--	<p><a class='time' >
                  <small>server time:</small>
                  <span id="clock">09:03:15</span>
                </a></p>-->
			</div>
		<!--	<div class="col-sm-3 col-md-3 col-xs-6">
			    <header>
				<ul class="social_icon_add">
                    <li><a href="#"> <i class="fa fa-facebook-official fa-2x" aria-hidden="true"></i></a></li>
                    <li><a href="#"> <i class="fa fa-twitter-square fa-2x" aria-hidden="true"></i></a></li>
                    <li><a href="#"> <i class="fa fa-google-plus-square fa-2x" aria-hidden="true"></i></a></li>
                </ul>
                </header>
                </div>-->
				<div class="col-md-3 col-sm-3 col-xs-12">
				    <a class="time">
                  <small>server time:</small>
                  <span id="clock">10:41:57</span>
                </a>
				</div>
			<div class="col-sm-4 col-md-4 col-xs-12" style="text-align:right">
			<ul class="list-inline social_icon_add" style="float:left; padding:0px">
                    <li><a href="https://web.facebook.com/groups/134469620427462/"> <i class="fa fa-facebook-official fa-2x" aria-hidden="true"></i></a></li>
                    <li><a href="https://twitter.com/earn_assured"> <i class="fa fa-twitter-square fa-2x" aria-hidden="true"></i></a></li>
                    <li><a href="https://join.skype.com/juIm8eifBpzT"> <i class="fa fa-skype fa-2x" aria-hidden="true"></i></a></li>
                </ul>
				<div id="google_translate_element" class="select_style"></div>
				
			</div>
		</div>
	</div>
</div>

<nav class="navbar navbar-default">
      <div class="container">
		  <div class="row">
			<div class="col-md-3 col-sm-3">
				  <a class="navbar-brand logo" href="<?php echo base_url();?>"><img src="<?php echo base_url('images/logo2.png');?>"></a>
				  <!-- <div class="btn-sign" > <a class="sign-in" href="<?php echo base_url('login');?>"> Sign up / Login </a> </div> -->
					<!-- Brand and toggle get grouped for better mobile display --> 
					<div class="navbar-header">
					  <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
						<span class="sr-only">Toggle navigation</span>
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>
					  </button>
					</div> 
			</div>
			<div class="col-md-9 col-sm-9">
            <!-- Collect the nav links, forms, and other content for toggling -->
				 <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
				  <ul class="nav navbar-nav navbar-right">
					<li class="hvr-sweep-to-bottom"><a href="<?php echo base_url();?>">HOME</a></li>
					<li class="hvr-sweep-to-bottom"><a href="<?php echo base_url('how-it-works');?>">HOW IT WORKS</a></li>
			  <!--      <li class="hvr-sweep-to-bottom"><a href="<?php echo base_url('what_bitcoin');?>">WHAT'S BITCOIN</a></li>-->
					<li class="hvr-sweep-to-bottom"><a href="<?php echo base_url('register');?>">REGISTER NOW</a></li>               
					<li class="hvr-sweep-to-bottom"><a href="<?php echo base_url('repersent');?>">REPRESENTATIVES</a></li>                
					<li class="hvr-sweep-to-bottom"><a href="<?php echo base_url('exchangers');?>">EXCHANGERS</a></li>
					 <?php if (!$this->user->loggedin) {?>
					<li class="hvr-sweep-to-bottom  "><a  href="<?php echo base_url('login');?>">SIGN IN</a></li>
					<?php }
						else
						{
						   ?>
						   <li class="hvr-sweep-to-bottom"><a href="<?php echo base_url('login');?>">MY ACCOUNT</a></li>
						   <?php 
						}
					?>
					 <li class="hvr-sweep-to-bottom"><a href="<?php echo base_url('shownews');?>">NEWS</a></li>
				  </ul> 
				</div><!-- /.navbar-collapse -->
			</div>
          </div><!-- /.container-fluid -->
    </div>
</nav>
 
 <script type="text/javascript">
function googleTranslateElementInit() {
new google.translate.TranslateElement({pageLanguage: 'en'}, 'google_translate_element');
}
</script>
<style>
.goog-te-banner-frame.skiptranslate {display: none !important;}
body { top: 0px !important; }
.goog-te-gadget{
   color: transparent !important;
}
  .goog-te-gadget .goog-te-combo{
   color: black !important;
}
.goog-te-gadget .goog-te-combo {
         margin: 0;
    height: 30px;
}
.goog-te-gadget{font-size:0px !important;}
.goog-logo-link{display:none !important;}
</style>

        </nav>
        
        

        
        <?php echo $content ?>
                
        <footer>
            <div class="container">
                <p class="copy">&copy; Earnassured - 2017-2022 All right reserved</p>
                <center><a href=""><img src="<?php echo base_url('images/paying.gif');?>" class="img-responsive"></a></center>
                <div class="links">
                 <ul>				
                    <li><a href="<?php echo base_url();?>">Home</a></li>
					<li><a href="<?php echo base_url('how-it-works');?>"> How It Works</a></li>
                    <li><a href="<?php echo base_url('register');?>">Sign Up Now</a></li>
					<li><a href="<?php echo base_url('faq');?>">FAQ's</a></li>
                    
                </ul>
				<ul class="social_icon_add">
                    <li><a href="https://web.facebook.com/groups/134469620427462/"> <i class="fa fa-facebook-official fa-2x" aria-hidden="true"></i></a></li>
                    <li><a href="https://twitter.com/earn_assured"> <i class="fa fa-twitter-square fa-2x" aria-hidden="true"></i></a></li>
                    <li><a href="https://join.skype.com/juIm8eifBpzT"> <i class="fa fa-skype fa-2x" aria-hidden="true"></i></a></li>
                </ul>
                </div>
            </div>
        </footer>
        <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
        <!-- Include all compiled plugins (below), or include individual files as needed -->
        <script src="<?php echo base_url();?>js/bootstrap.min.js"></script>
        <script type="text/javascript" src="<?php echo base_url('dist/jquery.validate.min.js');?>"></script>
        <script src="<?php echo base_url();?>js/ser-time.js"></script>
        <script>
            jQuery().ready(function() {
                // validate signup form on keyup and submit
                jQuery("#contact_us").validate({
                    rules: {
                        name: "required",
                        phone_number: "required",
                        email: {
                            required: true,
                            email: true
                        },
                        message: "required"
                    },
                    messages: {
                        name: "Please enter your name",
                        phone_number: "Please enter your phone number",
                        email: "Please enter a valid email address",
                        message: "Please enter your message",
                    },
                      submitHandler: function(form) {
                        // some other code
                        // maybe disabling submit button
                        // then:
                        jQuery('#msg').html('<img src="<?php echo base_url('images/ajax-loader.gif') ?>" alt="Please wait..." />');

                        setTimeout(function(){
                            
                            jQuery.ajax({
                            type: "POST",
                            url: "<?php echo base_url(); ?>" + "contact/insertdata",
                            dataType: 'json',
                            data: {name: name, phone_number: phone_number, email: email,message:message},
                            success: function(res) {
                            setTimeout(function(){
                            jQuery('#msg').text('We will contact you shortly.').delay(2000).fadeOut('slow');
                        }, 2000);
                            }
                            });
                        //alert('submitted');
                        return false;
                        //$(form).submit();
                      });
                     }
                });

                
            });
        </script>
        <script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/590e440e64f23d19a89b1131/default';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
</script>
<!--End of Tawk.to Script-->
    </body>
</html> 