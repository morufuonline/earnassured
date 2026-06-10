    <div class="white-area-content">
      <div class="db-header clearfix">
        <div class="page-header-title"> <span class="glyphicon glyphicon-cog"></span> <?php echo "Show Donations"; ?></div>
      </div>
    </div>

    <p><?php echo lang("calculhmac(clent, data)tn_510") ?></p>
    
    <hr>

    <div class="panel panel-default">
      <div class="panel-body">
        <p class="panel-subheading"><?php echo "Show Donations"; ?></p>
		    <div class="form-group">
		      <div class="col-md-12">
            <div class="tbl">
		          <table class="table" id="viewreferal">
                <thead>
                  <tr>
                  <th>SNO</th>
                  <th>Payment Channel</th>
                  <th>Amount</th>
                  <th>Donation Details</th>
                  <th>Donation Made to</th>
                  <th>Dated</th>
                  </tr>
                </thead>
                <tbody>
            	    <?php
            	    $count = 1;
            	    foreach ($result as $row) {
            	    	
            	    		echo '<tr>';
            	    		echo '<td>'.$count.'</td>';
            	    		echo '<td>'.$row->channel.'(Bank Payment)</td>';
            	    		echo '<td>'.$row->amount.'</td>';
            				  echo '<td>'.$row->donation_details.'</td>';
                      echo '<td>'.($row->type==0?"Admin":"Charity").'</td>';
                      echo '<td>'.$row->donation_date.'</td>';
            	    		echo '</tr>';
            	    		$count++;
            	    	}
            	    ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>