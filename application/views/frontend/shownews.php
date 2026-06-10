
	    <div class="container legal">
	<div class="row">
		<div class="col-md-12  col-sm-12">
			<h1>NEWS</h1>
			<br>
			<?php
	    foreach ($result->result() as $row) {
	    	?>
			<p><b><?php echo $row->subject; ?></b></p>
			<p><?php echo $row->message; ?></p>
		    <?php
	    }
	    ?></div>
	
	</div>
</div>
<div class="hiw-bottom">
	<div class="row">
		<div class="contact">
<h2 class="pagetitle t-center">Do you have questions?</h2>
<h1><a href="mailto:support@earnassured.com">support@earnassured.com</a></h1>
</div>
	</div>
</div>