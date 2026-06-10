<div class="white-area-content">

<div class="db-header clearfix">
    <div class="page-header-title"> <span class="glyphicon glyphicon-user"></span> <?php echo lang("ctn_189") ?></div>
    <div class="db-header-extra"> 
</div>
</div>

<ol class="breadcrumb">
  <li><a href="<?php echo site_url() ?>"><?php echo lang("ctn_2") ?></a></li>
  <li class="active"><?php echo lang("ctn_189") ?></li>
</ol>

<div class="tbl">
<table class="table" id="viewreferal">
	<thead>
	<tr>
		<th>ID</th>
		<th>Username</th>
		<th>Date Of Joining</th>
		<th>Email</th>
		<th>Bitcoin Address</th>
		<th>Status</th>
		<th>Account Status</th>
		<th>Action</th>
    <th>Delete</th>
	</tr>
</thead>
<tbody>
	<?php
	//echo '<pre>';print_r($result);die;
	foreach ($result as $row) {
		?>
		<tr>
		<td><?php echo $row->id; ?></td>
		<td><?php echo $row->username; ?></td>
		<td><?php echo $row->date; ?></td>
		<td><?php echo $row->email; ?></td>
		<td><?php echo $row->bitcoin; ?></td>
		<td><?php
			if($row->status=='0')
			{
				echo '<span class="right label label-danger">De-Active</span>';
			}
			?>
		</td>
		<?php
			if($row->active=='0')
			{
				echo '<td>Account Not Verified Yet</td>';
			}
			else
			{
				echo '<td>Account Verified</td>';
			}
			?>
		<td><button class="btn btn-default" data-toggle="modal" data-target="#member<?php echo $row->id; ?>">Activate</button></td>
		<td><button class="btn btn-default" data-toggle="modal" data-target="#delete<?php echo $row->id; ?>">DELETE ACCOUNT</button></td>
	</tr>
   <?php
	}
	?>
	
	<?php
	foreach ($result2 as $row2) {
		?>
		<tr>
		<td><?php echo $row2->id; ?></td>
		<td><?php echo $row2->username; ?></td>
		<td><?php echo $row2->date; ?></td>
		<td><?php echo $row2->email; ?></td>
		<td><?php echo $row2->bitcoin; ?></td>
		<td><?php
			if($row2->status=='0')
			{
				echo '<span class="right label label-danger">De-Active</span>';
			}
			?>
		</td>
		<?php
			if($row2->active=='0')
			{
				echo '<td>Account Not Verified Yet</td>';
			}
			else
			{
				echo '<td>Account Verified</td>';
			}
			?>
		<td><button class="btn btn-default" data-toggle="modal" data-target="#member<?php echo $row2->id; ?>">Activate</button></td>
		<td><button class="btn btn-default" data-toggle="modal" data-target="#delete<?php echo $row2->id; ?>">DELETE ACCOUNT</button></td>
	</tr>
   <?php
	}
	?>

</tbody>
</table>
</div>

<!-- Modal -->
<?php
//echo '<pre>';print_r($result);die;
foreach ($result as $row) {
?>
<div id="member<?php echo $row->id; ?>" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Activate Account</h4>
      </div>
      <div class="modal-body">
        <p>Are You Sure You Want To Activate This User</p>
       <?php echo form_open(site_url("admin/member/member/suspendedmembers"), array("class" => "form-horizontal")) ?>
       <input type="hidden" name="id" value="<?php echo $row->id; ?>">
       <input type="submit" class="btn btn-success" value="CONFIRM"> 
       <?php echo form_close(); ?>
 
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>
<?php
}
?>

<?php
//echo '<pre>';print_r($result);die;
foreach ($result2 as $row2) {
?>
<div id="delete<?php echo $row2->id; ?>" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Activate Account</h4>
      </div>
      <div class="modal-body">
        <p>Are You Sure You Want To Delete This User</p>
       <?php echo form_open(site_url("admin/member/member/deletemember"), array("class" => "form-horizontal")) ?>
       <input type="hidden" name="id" value="<?php echo $row2->id; ?>">
       <input type="submit" class="btn btn-success" value="CONFIRM"> 
       <?php echo form_close(); ?>
 
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>
<?php
}
?>

<!-- Modal -->
<?php
//echo '<pre>';print_r($result);die;
foreach ($result as $row) {
?>
<div id="delete<?php echo $row->id; ?>" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">DELETE ACCOUNT</h4>
      </div>
      <div class="modal-body">
        <p>Are You Sure You Want To Delete This User</p>
       <?php echo form_open(site_url("admin/member/member/deletemember"), array("class" => "form-horizontal")) ?>
       <input type="hidden" name="id" value="<?php echo $row->id; ?>">
       <input type="submit" class="btn btn-alert" value="DELETE"> 
       <?php echo form_close(); ?>
 
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>
<?php
}
?>


<?php
//echo '<pre>';print_r($result);die;
foreach ($result2 as $row2) {
?>
<div id="member<?php echo $row2->id; ?>" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Activate Account</h4>
      </div>
      <div class="modal-body">
        <p>Are You Sure You Want To Activate This User</p>
       <?php echo form_open(site_url("admin/member/member/suspendedmembers"), array("class" => "form-horizontal")) ?>
       <input type="hidden" name="id" value="<?php echo $row2->id; ?>">
       <input type="submit" class="btn btn-success" value="CONFIRM"> 
       <?php echo form_close(); ?>
 
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
<?php
}
?>
<!-- Modal End Here -->

</div>
<script src="<?php echo base_url();?>assets/js/jquery-2.1.4.min.js"></script>
<script type="text/javascript" charset="utf8" src="//cdn.datatables.net/1.10.15/js/jquery.dataTables.js"></script>
<script>
$(document).ready(function(){
    $('#viewreferal').DataTable();
});
</script>