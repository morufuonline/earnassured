<?php
	class Admin_Category extends CI_Model {

    function __construct()
    {
        parent::__construct(); // Call the Model constructor
		setlocale(LC_ALL, 'en_US.UTF8');
    }
	function toAscii($str)
	{
		@$clean = @iconv('UTF-8', 'ASCII//TRANSLIT', $str);
		$clean = preg_replace("/[^a-zA-Z0-9\/_| -]/", '', $clean);
		$clean = strtolower(trim($clean, '-'));
		$clean = preg_replace("/[\/_| -]+/", '-', $clean);
		return $clean;
	}
	public function fetch_formcategory()
	{
		$this->db->order_by('cat_id desc');
	    $query = $this->db->get("form_category");
	 
	 	if ($query->num_rows() > 0) {
	    	foreach ($query->result() as $row) $data[] = $row;
	        return $data;
	     }
	     return false;
	}	
	function insert_entry()
    {
		$cat_name = '';
		
		$this->cat_name = $cat_name = $this->input->post('cat_name'); // please read the below note
		$this->slug = trim($this->admin_category->toAscii($cat_name), '-');
		$this->status = $this->input->post('status')?$this->input->post('status'):'1';
		$this->cdate = date('Y-m-d h:i:s');
		
		$success = $this->db->insert('form_category', $this);		
		if($success) {
			$msg = "Form category added successfully.";
		} else {
			$msg = "Error while adding form category. Please try again.";
		}
		$this->session->set_userdata('page_msg', array('message' => $msg));
    }
	
	function edit_records($catid)
	{
		$query = $this -> db -> select('*') -> from('form_category') -> where('cat_id = ' . "'" . $catid . "'") -> get();
		return $query; // just return $query
	}
	function update_category($id)
	{
		$this->cat_name = $cat_name = $this->input->post('cat_name'); // please read the below note
		$this->slug = trim($this->admin_category->toAscii($cat_name), '-');
		$this->status = $this->input->post('status')?$this->input->post('status'):'1';
		$this->db->where('cat_id', $id);
		$query = $this->db->update('form_category', $this);		
		if($query) {
			$msg = "Form category updated successfully.";
		} else {
			$msg = "Error while updating form category. Please try again. ";
		}
		$this->session->set_userdata('page_msg', array('message' => $msg));
	}
	function fetch_blogcategories()
	{
		$query = $this->db->select('*')->from('form_category')->order_by("cat_name", "asc")->get();
		return $query; // just return $query
	}
	function insert_blog_subcategory()
    {
		$i = "";
		$this->subcat_name = $this->input->post('subcat_name');
		$this->cat_id = $this->input->post('cat_id');
		$this->status = $this->input->post('status')?$this->input->post('status'):'1';
		$this->cdate = date('Y-m-d h:i:s');
		$query = $this->db->insert('form_subcategory', $this);
		if($query) {
			$msg = "Form sub-category added successfully.";
		} else {
			$msg = "Error while adding form sub-category. Please try again. ";
		}
		$this->session->set_userdata('page_msg', array('message' => $msg));
    }
	function fetch_formsubcategory()
	{
		$query = $this->db->select('*')->from('form_subcategory')->order_by("subcat_name", "asc")->get();
		return $query; // just return $query
	}
	function get_catname($cat_id)
	{
		$query = $this->db->get_where('form_category', array('cat_id' => $cat_id));
		foreach($query->result() as $row)
			return $row->cat_name;
	}
	function edit_form_subcategory($subcatid)
	{
		$query = $this -> db -> select('*') -> from('form_subcategory') -> where('subcat_id = ' . "'" . $subcatid . "'") -> get();
		return $query; // just return $query
	}
	
	function delete_form_subcategory($catid)
	{
		$query = $this -> db -> delete('*') -> from('form_category') -> where('cat_id = ' . "'" . $catid . "'") -> get();
		if ($query->num_rows() > 0)
		{
			return $query; // just return $query
		}
	}
	function update_form_subcategory($subcatId)
	{	
		$this->subcat_name = $this->input->post('subcat_name'); // please read the below note
		$this->cat_id = $this->input->post('cat_id'); 
        $this->status = $this->input->post('status')?$this->input->post('status'):'1';
		$query = $this->db->update('form_subcategory', $this, array('subcat_id' => $subcatId));
		if($query) {
			$msg = "Form sub-category updated successfully.";
		} else {
			$msg = "Error while update form sub-category. Please try again. ";
		}
		$this->session->set_userdata('page_msg', array('message' => $msg));
	}
	function fetch_formcategories()
	{
		$query = $this->db->select('*')->from('form_category')->order_by("cat_name", "asc")->get();
		return $query; // just return $query
	}
	function fetch_cat_n_subcat_name($catId, $subcatId)
	{
		$query = 'select sb.subcat_name, c.cat_name from form_subcategory sb, form_category c where sb.cat_id = c.cat_id and sb.subcat_id = '.$subcatId;
		return $this->db->query($query);
	}
}
?>