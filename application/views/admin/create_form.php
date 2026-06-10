<?php
if (!isset($_SESSION)) {
	session_start();
}
/*if (!isset($_SESSION['username']))
{
	header( 'Location: login.php' );
}*/
//die('here');
require_once('include/config.fc.php');
$query = ORM::for_table('add_table')->where('application','mailchimp')->find_one();

/*if (!($query))
{
    	// Create Table(s)
	$query = ORM::for_table('add_table')->create(); $query->application = 'mailchimp'; $query->save();
	$query = ORM::for_table('add_table')->create(); $query->application = 'campaign'; $query->save();
	$query = ORM::for_table('add_table')->create(); $query->application = 'aweber'; $query->save();
}*/

$myrows = ORM::for_table('builder')->order_by_asc('cat_id')->order_by_asc('subcat_id')->find_many();
$mysub = ORM::for_table('submissions')->order_by_desc('id')->find_many();
$mysubr = ORM::for_table('submissions')->where('seen','1')->find_many();
$formsName = array();
?>
<!DOCTYPE html>
<html>
<head>
	<title>Resume Consulting</title>
	<meta http-equiv="content-type" content="text/html; charset=utf-8">
	<link href='<?php echo base_url();?>bootstrap/css/bootstrap.min.css' rel='stylesheet' type='text/css'>
	<link href='<?php echo base_url();?>css/font-awesome/css/font-awesome.css' rel='stylesheet' type='text/css'>
	<link href='<?php echo base_url();?>css/style.css' rel='stylesheet' type='text/css'>
	<link href='<?php echo base_url();?>css/boxes.css' rel='stylesheet' type='text/css'>
	<link href='<?php echo base_url();?>datepicker/css/datepicker.css' rel='stylesheet' type='text/css'>
    <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>public/css/layout1.css" media="screen" />
	<?php /*?><link href='http://fonts.googleapis.com/css?family=Open+Sans:400,600' rel='stylesheet' type='text/css'><?php */?>
    <script type="text/javascript">var baseURL = "<?php echo base_url();?>"; var subcat_id = 0;</script>
    <style type="text/css">
	#update_section1{ position: absolute; top: 34%; left: 61%;}
	#update_section{ position: absolute; top: 20%; left: 60%;}
	#vm_body > ul > li > span:even{ width:70%; }
	#vm_body > ul > li > span:odd{ width:20%; }
	</style>
    </head>
<body>
	<div class="dashboard-header-right">
		<ul>
        	<li><a href='<?php echo base_url();?>dashboard/'>Home</a></li>
        	<li><a href='<?php echo base_url();?>dashboard/logout'>logout</a></li>
        </ul>
    </div>

	<div class="ffcover_add">
		<div id="title_div">	
			<h1 onClick="window.location='<?php echo base_url();?>dashboard';" style="cursor:pointer;"><img width="288" height="75" alt="Resume-Consulting" src="<?php echo base_url();?>public/img/logo.png" /></h1>
		</div>
		<form class="modal hide fade" id='new_form' action='javascript:submit_new_form();' style='width: 640px'>
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
				<h3>Add Form</h3>
			</div>
			<div class="modal-body">
				<label class='label_radio circle-ticked' >
					<input type='radio' value='new' checked name='type_form'><span class='label_div' style='background: #fff'>New Form</span>
				</label>
				<label class='label_radio circle-ticked' style='margin-left: 25px'>
					<input type='radio' value='duplicate' name='type_form' id='rand_aa'><span class='label_div' style='background: #fff'>Duplicate</span>
				</label>
				<select name='duplicate' style='height: 30px' id='rand_a'>
					<?php foreach ($myrows as $row) { ?>
					<option value='<?php echo $row['id']; ?>'><?php echo htmlentities(str_replace('~n~', '&', $row['name'])); ?></option>
					<?php } ?>
				</select>
				<hr>
                    <label for='form_cat_1'>Select Category</label>
                    <select name="cat" id="form_cat_1" onchange="fetch_form_subcat(this.value, 'form_subcat_1', 0, 'update_section1');" style="width:350px;" tabindex="2">
                        <option value="">--Select Category --</option>
                    <?php 
                    if(!empty($cats))
                        foreach($cats as $category)
                        {
                            echo '<option value="'.$category->cat_id.'">'.htmlentities($category->cat_name, ENT_QUOTES, "UTF-8").'</option>';
                        }
                    ?>
                    </select>
                    <div id="update_section1"></div>
                    <label for='form_subcat_1'>Select Sub-category</label>
                    <select name="subcat" id="form_subcat_1" style="width:350px;" tabindex="2">
                        <option value="">--Select Sub-category --</option>
                    </select>
					<label for='form_name_1'>Name of Form</label>
					<input id='form_name_1' name='name' type="text" class="input-small" autofocus placeholder='Site Feedback' style='width: 220px'>
					<br /><br />
					<label for='form_desc_1'>Description (optional)</label>
					<textarea id='form_desc_1' name='desc' style='width: 220px' rows='4'></textarea>
                    <br /><br />
				</div>
				<div class="modal-footer">
					<span class='response_ajax'></span>
					<a href="#" class="btn" data-dismiss="modal">Close</a>
					<button type="submit" id='submit_new_btn' class="btn btn-success"><i class='icon-plus icon-white'></i> Add Form</button>
				</div>
			</form>
            
		<form class="modal hide fade" id='edit_new_form' action='javascript:update_new_form();' style='width: 640px'>
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
				<h3>Update Form</h3>
			</div>
			<div class="modal-body">
                    <label for='form_cat_1'>Select Category</label>
                    <select name="update_cat" id="update_form_cat_1" onchange="fetch_form_subcat(this.value, 'update_form_subcat_1', subcat_id, 'update_section');" style="width:350px;" tabindex="2">
                        <option value="">--Select Category --</option>
                    <?php 
                    if(!empty($cats))
                        foreach($cats as $category)
                        {
                            echo '<option value="'.$category->cat_id.'">'.htmlentities($category->cat_name, ENT_QUOTES, "UTF-8").'</option>';
                        }
                    ?>
                    </select>
                    <div id="update_section"></div>
                    <label for='form_subcat_1'>Select Sub-category</label>
                    <select name="update_subcat" id="update_form_subcat_1" style="width:350px;" tabindex="2">
                        <option value="">--Select Sub-category --</option>
                    </select>
                    
					<label for='form_name_1'>Name of Form</label>
					<input id='update_form_name_1' name='update_name' type="text" class="input-small" autofocus placeholder='Name of the Form' style='width: 220px' />
                    <input id='update_form_id_1' name='update_id' type="hidden" />
					<br><br>
				</div>
				<div class="modal-footer">
					<span class='response_ajax'></span>
					<a href="#" class="btn" data-dismiss="modal">Close</a>
					<button type="submit" id='update_new_btn' class="btn btn-success"><i class='icon-plus icon-white'></i> Update Form</button>
				</div>
			</form>
			<?php 
			$saw['today'] = 0;
			$saw['month'] = 0;

			foreach ($mysub as $key => $row) 
			{

				$dt = date_parse($row['added']);
				$date = date_parse(date('d M Y (H:m)'));

				if ($dt['month']==$date['month'] && $dt['day']==$date['day'] && $dt['year']==$date['year'])
				{
					$saw['today']++;
				}
				if ($dt['month']==$date['month'] && $dt['year']==$date['year'])
				{
					$saw['month']++;
				}
			} 
			?>
	
			<ul class="nav nav-pills" style='margin-top: 60px'>
				<?php /*?><li class='active'><a href="#home" data-toggle="tab">Home</a></li><?php */?>
				<li class='active'><a href="#forms" data-toggle="tab">Forms</a></li>
				<li><a href="#submissions" data-toggle="tab">Submissions <span style='color: green'>(<?php echo sizeof($mysub)-sizeof($mysubr); ?>)</span></a></li>
				<li><a href="#files" data-toggle="tab">File Manager</a></li>
				<li><a href="#add" data-toggle="tab">Add-Ons</a></li>
			</ul>

			<div class="tab-content">
				<div class="tab-pane active" id="forms">		
                    <div class='group_cover'>
                        <a class='btn btn-success' id='new_form_pop' data-toggle='modal' href='#new_form' style='margin-left: 10px; margin-bottom: 10px; font-weight: bold; font-size: 15px; padding: 10px 20px'><i class='icon-plus icon-white'></i> Add Form</a>

                        <div id='existing_forms'>
                            <div class='subs_wrapper'>
                                <table style='table-layout: fixed' class='table table-hover table-striped data display datatable' id='ext'>
                                    <thead>
                                        <tr>
                                            <th style='width:3.5%;text-align: center;'>ID</th>
                                            <th style='width:26%'>Name of Form</th>
                                            <th style='width:26%;text-align: center'>Category</th>
                                            <th style='width:12%;text-align: center'>Sub-category</th>
                                            <th style='width:12%'>Description</th>
                                            <th style='width:5.5%;text-align: center'>Views</th>
                                            <?php /*?><th width='5.5%' style='text-align: center'>Submissions</th><?php */?>
                                            <th style='width:12%;text-align: center'>Date Added</th>
                                            <th style='width:9.5%;text-align: center'>Options</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        foreach ($myrows as $row) {
                                            //print_r($row);
                                            $cat_n_subcat = $this->admin_category->fetch_cat_n_subcat_name($row['cat_id'], $row['subcat_id']);
                                            foreach($cat_n_subcat->result() as $val)
                                            {
                                                $catName = $val->cat_name;
                                                $subcatName = $val->subcat_name;
                                            }
											$formsName[] = htmlentities(str_replace('~n~', '&', $row['name']));
                                            ?>
                                            <tr id='<?php echo $row['id']; ?>'>
                                                <td class='row_click' style='text-align: center'><?php echo $row['id']; ?></td>

                                                <td class='row_click'><a class='rand' href='builder/<?php echo $row['id']; ?>'><?php echo htmlentities(str_replace('~n~', '&', $row['name'])); ?></a><input class="rand2" style="width: 110px; display:none; margin-right: 6px" type="text" value="<?php echo htmlentities(str_replace('~n~', '&', $row['name'])); ?>"><a class='btn edit_btn' title='Edit Form Name' id='edit_<?php echo $row['id']; ?>'>edit</a><a class='btn save_btn' id='edit1_<?php echo $row['id']; ?>'>save</a></td>

                                                <td class='row_click row_description'><span class="rand"><?php echo htmlentities($catName); ?></span>
                                                <a class='btn btn-success' data-toggle='modal' href='#edit_new_form' style='font-size: 12px; float:right; color:#fff;' onclick='update_form(<?php echo $row['id'].',"'.htmlentities(str_replace('~n~', '&', $row['name'])).'",'.$row['cat_id'].','.$row['subcat_id'];?>)'><i class='icon-plus icon-white'></i>edit</a>
                                                <td class='row_click row_description'><?php echo htmlentities($subcatName); ?></td>
                                                <td class='row_click row_description'><a  class='rand'><?php echo htmlentities($row['description']); ?></a></td>

                                                <td class='row_click' style='text-align: center'><?php echo $row['views']; ?></td>
                                                <?php /*?><td class='row_click' style='text-align: center'><?php echo $row['submits']; ?></td><?php */?>
                                                <td class='row_click'><?php echo $row['added']; ?></td>
                                                <td style='text-align: center'>


                                                    <?php /*?><a href='php/exportOne.php?id=<?php echo $row['id']; ?>' target='_blank' title='Export all submissions for this form' class='export_alt'><i class='icon-share-alt icon-2x'></i> </a><?php */?>
                                                    <a class='delete-row' data-loading-text='...' data-complete-text="<i class='icon-ok icon-2x'></i>" id='delete_<?php echo $row['id']; ?>' title='Delete this form'><i class='icon-trash icon-2x'></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php } ?>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane" id="submissions">			
                        <div class='group_cover'>
                            <div style='border-bottom: 1px solid #eee; padding-bottom: 15px; margin-bottom: 10px'>
                                <span class='stat'>
                                    <span class='unr_msg' id='unr_ind'><?php echo sizeof($mysub)-sizeof($mysubr); ?>
                                    </span> unread&nbsp;&nbsp;
                                    <span class='tot_msg' id='tot_ind'><?php echo sizeof($mysub); ?>
                                    </span> total	
                                </span>
                                <span class='stat'>
                                    <span class='unr_msg'><?php echo $saw['today']; ?>
                                    </span> new today&nbsp;&nbsp;
                                    <span class='tot_msg'><?php echo $saw['month']; ?>
                                    </span> new this month
                                </span>
                                <a class='btn btn-success' id='export' style='margin-left: 30px' title='Export all submissions data to CSV' target='_blank' href='php/exportAll.php'>
                                    Export Data to CSV
                                </a>
                            </div>

                            <div id='subs_c' >

                                <table style='table-layout: fixed' class='table-sub table table-hover' id='subs'>
                                    <thead>
                                        <tr>
                                            <th style="width:5%;height:23px" title='Click to sort'>ID</th>
                                          <th style="width:10%" title='Click to sort'>Read</th>
                                            <th style="width:20%" title='Click to sort'>Date</th>
                                            <th style="width:30%" title='Click to sort'>Form Name</th>
                                            <th style="width:25%" title='Click to sort'>Message</th>
                                            <th style="width:10%" title='Click to sort'>Options</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        foreach ($mysub as $key=>$row) {
                                            $std= "style='padding: 4px 8px; margin: 0; vertical-align: top'";

                                            $new = json_decode($row['content'],1);

                                            $row_id = $row['form_id'];

                                            $query = ORM::for_table('builder')->find_one($row_id);

                                            $name = $query->name;


                                            ?>

                                            <tr id='sub_<?php echo $row['id']; ?>' class='<?php if ($row['seen']=='1') {echo 'row_shade';}?>'>
                                                <td style='text-align: center'><?php echo $row['id']; ?></td>
                                                <td style='text-align: center' id='rd_<?php echo $row['id']; ?>'><?php if($row['seen']) {echo 'Read';} else {echo 'Unread';} ?></td>
                                                <td style='text-align: center'><?php echo $row['added']; ?></td>
                                                <td><?php if (!(empty($name))) {echo str_replace('~n~', '&', $name);} else {echo '(form deleted)';}?></td>
                                                <td style='text-align: center'>
                                                    <button class='btn view_mess' id='upd_<?php echo $row['id']; ?>' data-toggle='modal' data-target='#view_modal'>View</button>

                                                </td>
                                                <td style='text-align: center'>
                                                    <i class='icon-trash icon-2x view_mess' id='del_<?php echo $row['id']; ?>' title='Delete message'></i>&nbsp;
                                                    <i class='icon-bookmark-empty icon-2x view_mess' id='read_<?php echo $row['id']; ?>' title='Mark as unread'></i>
                                                </td>
                                            </tr>
                                            <?php } ?>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                    <div class="tab-pane" id="files">				
                        <?php

                        $url = $path.'/file-upload/server/php/index.php';
                        $ch = curl_init($url);
                        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                        $read = curl_exec($ch);
                        curl_close($ch);
                        //ec
                        $read = json_decode($read, 1);
                        $read['files'] = array();
                        ?>



                        <div class='group_cover'>

                            <span class='stat' style='border: none'>
                                <span class='unr_msg' id='unr_ind1'><?php echo sizeof($read['files'])?>
                                </span> files&nbsp;&nbsp;
                            </span>

                            <div id='files_c' >
                                <div class='subs_wrapper'>

                                    <table style='table-layout: fixed' class='table-sub table table-hover' id='files_manager_table'>
                                        <thead>
                                            <tr>
                                                <td style="width:5%">#</td>
                                                <td style="width:20%">Name</td>
                                                <td style="width:10%">Size</td>
                                                <td style="width:59%">Url</td>
                                                <td style="width:6%">Delete</td>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            foreach ($read['files'] as $key => $value) 
                                            {
                                                ?>

                                                <tr>
                                                    <td><?php echo $key+1 ?></td>
                                                    <td><?php echo $value['name']; ?></td>
                                                    <td><?php echo round(($value['size']/1024),2); ?> KB</td>
                                                    <td><a href='<?php echo $value['url']; ?>' target='_blank'><?php echo $value['url']; ?></a></td>
                                                    <td><a class='delete_from_manager' style='width: 38px' data-loading-text='...' data-url='<?php echo $value['url']; ?>' data-complete-text='<i class="icon-ok icon-2x"></i>' id='del_fm_<?php echo $key+1 ?>'><i class='icon-trash icon-2x'></i></a></td>
                                                </tr>
                                                <?php } ?>

                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>



                    <div class="tab-pane" id="add">
                        <?php



                        //require('addon.php');

                        if (defined('FORMCRAFT_ADD'))
                        {
                            formcraft_add_content();
                        }
                        else
                        {




                            ?>
                            <br>
                            <?php /*?><div style='width: 100%; margin: auto auto; text-align: center; font-size: 24px; color: #666; font-weight: 300; line-height: 132%'>
                                Install <a href='http://wordpress.org/plugins/formcraft-add-on-pack/' target='_blank'>FormCraft Add-On Pack</a><br>
                                <span style='font-size: 18px'>
                                    (MailChimp, AWeber and Campaign Monitor integration)</span>
                                </div><?php */?>

                                <?php }

                                ?>



                            </div>	

				</div>
			</div><!-- End of Cover -->
			<?php
            foreach ($mysub as $key=>$row) {
				//print_r($key);
				//print_r($row);
                $mess[$key] = '';
                $std  = "style='padding: 4px 8px; margin: 0; vertical-align: top; width: 30%; display: inline-block'";
                $std2 = "style='padding: 4px 8px; margin: 0; vertical-align: top; width: 60%; display: inline-block'";
            
                $new = json_decode($row['content'],1);
                $att = 1;
            
                foreach ($new as $value)
                {
                    if ( !(empty($value['type'])) && !($value['type']=='captcha') && !($value['label']=='files') && !($value['type']=='hidden') && !($value['label']=='divider') )
                    {
                        if ( ($value['type']=='radio' || $value['type']=='check' || $value['type']=='stars' || $value['type']=='smiley') && (empty($value['value'])) )
                        {
                            $mess[$key] .= "";
                        }
                        else
                        {
                            if($value[label] != 'user' && $value[label] != 'activation')
                                if($value[value] == 'Yes')
                                    $mess[$key] .= "<li><span $std><strong>$value[label] </strong></span><span $std2><span class='tick_circled'></span></span></li>";
                                else
                                    $mess[$key] .= "<li><span $std><strong>$value[label] </strong></span><span $std2>$value[value]</span></li>";
                        }
                    }
                    else if ($value['label']=='files') 
                    {
                        $mess[$key] .= "<li><span $std><strong>Attachment($att) </strong></span><a href='$value[value]' target='_blank' $std2>$value[value]</a></li>";
                        $att ++;
                    }
                    else if ($value['label']=='divider') 
                    {
                        $mess[$key] .= "<hr>$value[value]<hr>";
                        $att ++;
                    }
                    else if ($value['type']=='hidden' && $value['label']=='location') 
                    {
                        $location = "<div class='location_show'>$value[value]</div>";
                        $att ++;
                    }
            
                }
            
                $message[$key] = 
                '<ul>
                '.$mess[$key].'
            </ul>';
            $row_id = $row['form_id'];
            $mysub2 = ORM::for_table('builder')->find_one($row_id);
   			$name = $mysub2['name'];
            ?>
            <span style='display: none' id='upd_name_<?php echo $row['id']; ?>'><?php if (!(empty($name))) {echo $name;} else {echo '(form deleted)';}?></span>
            <div style='display: none' id='upd_text_<?php echo $row['id']; ?>'><?php echo $location.str_replace('n_26', '&',str_replace('~n~', '&', $message[$key])); ?></div>
            <?php
            }
            
            ?>
            <div class='hid modal hide fade' id='view_modal' aria-hidden="true">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true" style='margin-right: 15px;margin-top: 8px'>×</button>
                <div id='print_area'>
                    <div class="modal-header">
                        <h3 class="myModalLabel"></h3>
                    </div>
                    <div class="modal-body" id='vm_body'></div>
                </div>
                <div class="modal-footer">
                    <button value="Print Div" class='btn btn-primary' onclick="PrintElem('#print_area')" >Print</button>
                    <button class="btn" data-dismiss="modal" aria-hidden="true">Close</button>
                </div>
            </div>
<script src='<?php echo base_url();?>js/jquery.min.js'></script>
<script src='<?php echo base_url();?>js/form_index.js'></script>
<script src='<?php echo base_url();?>datepicker/js/datepicker.js'></script>
<script src='<?php echo base_url();?>ui/js/jquery-ui-1.9.2.custom.min.js'></script>
<script src='<?php echo base_url();?>datatables/media/js/jquery.dataTables.min.js'></script>
<script src='<?php echo base_url();?>bootstrap/js/bootstrap.min.js'></script>
<script src='<?php echo base_url();?>libraries/js_libraries.js'></script>
<script src='<?php echo base_url();?>file-upload/js/jquery.iframe-transport.js'></script>
<script src='<?php echo base_url();?>file-upload/js/vendor/jquery.ui.widget.js'></script>
<script>
function PrintElem(elem)
{
	Popup($(elem).html());
}
function Popup(data) 
{
	var mywindow = window.open('', 'my div', 'height=400,width=600');
	mywindow.document.write('<html><title>Resume Consulting Submission</title>');
	mywindow.document.write('<body>');
	mywindow.document.write(data);
	mywindow.document.write('</body></html>');
	
	mywindow.print();
	mywindow.close();
	
	return true;
}
function fetch_form_subcat(catId, selectId, subcat_Id, beforeDiv)
{
	if(catId != '')
		$.ajax({
				url: baseURL+"dashboard/fetch_form_subcats",
				type:'POST',
				data: 'cat_id='+catId,
				beforeSend:	function()
							{
								$('#'+beforeDiv).html('<img src="'+baseURL+'public/images/ui-anim_basic_16x16.gif" alt="Loading..." />');
							},
				success:function(result)
						{
							$('#'+beforeDiv).html('');
							if(result == 'Oops! Currently there are no section associated with this form.')
							{
								//$('#form_subcat_1').html('Oops! Currently there are no section associated with this form.');
								$('#'+selectId).html('Oops! Currently there are no section associated with this form.');
							}
							else
							{
								$('#'+selectId).html(result);
								if(subcat_Id != 0)
									$('#'+selectId).val(subcat_Id);
								else
									$('#'+selectId).val(0);
							}
						}
			  });
}
function update_form(formId, formName, catId, subcatId)
{
	subcat_id = subcatId;
	fetch_form_subcat(catId, 'update_form_subcat_1', subcatId)
	$('#update_form_cat_1').val(catId);
	$('#update_form_subcat_1').val(subcatId);
	$('#update_form_name_1').val(formName);
	$('#update_form_id_1').val(formId);
}
$(function () {
	jQuery('#myTab a:last').tab('show');
});

jQuery(document).ready(function()
{
	jQuery('.fc_addbtn').click(function(){
		var temp = this.id.split('_');
		var temp_val = jQuery('#add_'+temp[1]).val();
		var temp_app = jQuery('#add_'+temp[1]).attr('app');
		var temp_id = this.id;
		var id = jQuery('#'+temp_id).parents('.add_span_cover').attr('id');
		jQuery('#'+id+' .response').slideUp('fast');
		
		jQuery(this).text(' . . . ');
		jQuery.ajax({
			url: 'addon.php',
			type: "POST",
			data: 'action=formcraft_add_update&app='+temp_app+'&code='+temp_val,
			success: function (response) {
				if (response=='saved')
				{
					jQuery('#'+temp_id).text('Save');
					var id = jQuery('#'+temp_id).parents('.add_span_cover').attr('id');
					jQuery('#'+id+' .op_div').css({'opacity':'.3'});
					jQuery('#'+id+' .addon_nc').slideUp('fast');
					jQuery('#'+id+' .addon_c').slideDown('fast');
					jQuery('#'+id+' .response').slideUp('fast');
					jQuery('#'+id+' .response').html('');
				}
				else
				{
					jQuery('#'+temp_id).text('Retry');
					var id = jQuery('#'+temp_id).parents('.add_span_cover').attr('id');
					jQuery('#'+id+' .op_div').css({'opacity':'1'});
					jQuery('#'+id+' .addon_nc').slideDown('fast');
					jQuery('#'+id+' .addon_c').slideUp('fast');
					jQuery('#'+id+' .response').html(response);
					jQuery('#'+id+' .response').slideDown('fast');
				}
			},
			error: function (response) {
				if (response=='saved')
				{
					jQuery('#'+temp_id).text('Save');
				}
				else
				{
					jQuery('#'+temp_id).text('Retry');
				}
			}
		});
	});
	$('#ext').dataTable();
	$('#subs').dataTable();
});

</script>
</body>
</html>