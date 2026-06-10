<style type="text/css">
	.error{
		color: red;
	}
	#msg{
		color: red;
	}
</style>

<section class="contactt">
	<div class="section-fw light-color">
	   	<div class="container-fw">
			<div class="row">
				<div class="col-md-6 no-padding image-background cover no-padding city"></div>
				<div class="col-md-6 col-md-offset-6 padding-medium form-minimal">
					<div class="login-page box white padding-medium">
						<?php echo form_open("contact") ?>
						<!-- <input type="hidden" name="csrf_test_name" value="b300969688bf42567015112833ee9d3d" style="display:none;"> -->
				            <h1>Contact Us</h1>
							<?php
							if(isset($success))
							{
							?>
						<div class="alert alert-success">
							<strong>Success!</strong> <?php echo $success; ?>
							</div>
							<?php
							}
							?>
							<label for="name">Name:</label>
							<input id="name" class="form-control form_design" name="name" placeholder="Enter your full name" required="" type="text" required>
							<br>
							<label for="name">Phone:</label>
							<input id="phone_number" class="form-control form_design" name="phone_number" placeholder="Enter your full phone" required="" type="text" required>
							<br>
							<label for="email">Email:</label>
							<input id="email" class="form-control form_design" name="email" placeholder="Enter your email address" required="" type="email" required>
							<br>
							<label for="message">Message:</label>
							<textarea id="message" class="form-control form_design_msg" name="message" rows="6" placeholder="Type your message here..." required></textarea>
							<br>
							<div id="msg"></div>
							<input value="Send" type="submit" class="btn btn-success form-control">

							<!-- <div class="input-group">
							  	<span class="input-group-addon white-form-bg"><span class="glyphicon glyphicon-user"></span></span>
							  	<input type="text" name="email" class="form-control" placeholder="Email or Username">
							</div><br>
							<div class="input-group">
								<span class="input-group-addon white-form-bg"><span class="glyphicon glyphicon-lock"></span></span>
								<input type="password" name="pass" class="form-control" placeholder="Password">
							</div>
							<p class="decent-margin"><input type="submit" class="btn btn-primary form-control" value="Login"></p>
							<p class="decent-margin"><a href="http://earnassured.ecoveeducation.com/login/forgotpw">Forgotten Password?</a></p>
							<hr> 
							<p class="decent-margin"><a href="http://earnassured.ecoveeducation.com/register" class="btn btn-success form-control">Register an Account</a></p> -->
							<h1><strong><a target="_blank" href="https://earnassured.com/support/">Submit a Ticket</a></strong></h1>
						</form> 
							
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<div class="choose_us">
    <div class="container">
        <div class="row" style="padding-bottom:25px">
            <div class="col-xs-12" style="text-align:center; color:#fff;">
                <h2>Personal mobile account</h2>
				<p>Technologies are developing and our company does not stand still. Investments and deposits in your phone. Mobile applications on popular platforms</p>
            </div>
            <div class="col-xs-12 col-sm-4 reasons_block1">
                <p></p><div class="appst-img"></div><p></p>
                
            </div>
					
            <div class="col-xs-12 col-sm-4 reasons_block2">
                <p></p><div class="playmr-img"></div><p></p>
                
                
            </div>
			
			<div class="col-xs-12 col-sm-4 reasons_block1">
                <p></p><div class="win-img"></div><p></p>
                
            </div>
                
        </div>
    </div>
</div>
	
<div class="non-pro">
	<div class="container">
		<div calss="row">
			<div class="np">
				<h3>Non-profit oriented goals</h3>

				<p>EARN ASSURED is a non-profit organization managed by a dedicated team of volunteers who are also Participants in the Platform. We are a non-denominational group, supported by the team members, who are committed to provide financial and social opportunities and to promote well being to everyone in world.</p>
			</div>
		</div>
	</div>
</div>
