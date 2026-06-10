<?php

class Dashboardshow extends CI_Model 
{

	public function showscore($data)   // Model to show the Credibility Score
	{
		$this->db->where($data);
		$result = $this->db->get('cred_score');
		return $result->result();
	}
	public function showhelps()			// fethiching the provided help data
	{
		
		//$this->db->select("*");
		//$this->db->from("provide_help");
		//$this->db->where(array("A.status"=>"completed"));
		$this->db->limit("5","0");
		$this->db->order_by("provide_id", "desc"); 
		$result = $this->db->get("provide");
		return $result->result();
	}
	public function showreceived()
	{
		//$this->db->select("*");
		//$this->db->from("provide_help as A");
		//$this->db->join("users as B","A.paired_with=B.id");
		$this->db->limit("2","0");
		$this->db->order_by("ph_id", "desc"); 
		$this->db->where(array("payment_confirm"=>"Confirmed"));
		$result = $this->db->get("provide_help");
		return $result->result();
	}
	public function mymaturing($data)
	{
		//$this->db->select("*");
		//$this->db->from("provide_help as A");
		//$this->db->join("users as B","A.user_id=B.id");
		$this->db->where(array("user_id"=>$data));
		$this->db->limit("7","0");
		$result = $this->db->get("provide_help");
		return $result->result();
	}
	public function pendingprovide($data)
	{
		//$this->db->join("users as B","A.paired_with=B.id");
		$this->db->limit("1","0");
		$this->db->order_by("pair_id", "desc"); 
		$this->db->where(array("user_id"=>$data,"paired_with!="=>'0'));
	
		$result = $this->db->get("pair");
		return $result->result();
	}
	public function pendingprovide2()
	{	$this->db->limit("1","0");
		$this->db->order_by("pair_id", "desc"); 
		$this->db->where(array("paired_with!="=>'0'));
		$result = $this->db->get("pair");
		return $result->result();
	}
		
	public function pendingget($data)
	{
		//$this->db->join("users as B","A.user_id=B.id");
		$this->db->limit("1","0");
		$this->db->order_by("pair_id", "desc"); 
		$this->db->where(array("paired_with"=>$data,"user_id!="=>'0'));
		
		$result = $this->db->get("pair");
		return $result->result();
	}
	public function pendingget2()
	{	$this->db->limit("1","0");
		$this->db->order_by("pair_id", "desc"); 
		$this->db->where(array("user_id!="=>'0'));
		$result = $this->db->get("pair");
		return $result->result();
	}
	public function lastten()
	{	$this->db->order_by("pair_id", "desc"); 
		$this->db->where(array("payment_confirm"=>"Confirmed"));
		//$this->db->select("*");
		//$this->db->from("provide_help as A");
		//$this->db->join("users as B","A.user_id=B.id");
		$result = $this->db->get("pair");
		return $result->result();
	}
	public function showusers()
	{
		$result = $this->db->get("users");
		return $result->result();
	}
	public function recentmembers($data)
	{	$this->db->order_by('id', 'desc');
		$this->db->limit("6","0");
		$this->db->where($data);
		return $this->db->get("users");
	}
	public function activeuser($data)
	{
		$this->db->where($data);
		$this->db->order_by("id");
		$result = $this->db->get("users");
		return $result->result();
	}
	public function showtestimony($data)
	{
		$this->db->where($data);
		$this->db->order_by("test_id", "desc"); 
		$this->db->limit("7","0");
		$result = $this->db->get("testimony");
		return $result;
	}

	function totalReceived()
	{
		$q = 'SELECT SUM(amount_off) as amount_received FROM provide_help where payment_confirm = "Confirmed"';
		return $this->db->query($q);
	}
	function totalOffered()
	{
		$q = 'SELECT SUM(amount_off) as amount_offered FROM provide_help';
		return $this->db->query($q);
	}
}

?>
