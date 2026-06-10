<?php

class Provide_help extends CI_Model 
{

	

	public function add_help($data)  // Model Function to add help
	{
		$this->db->insert("provide_help", $data);
		$result = $this->db->affected_rows();
		return $result;
	}
	public function updatescore($data,$score) // Function to update Credibility Score
	{
		$this->db->query("update cred_score set score=score+'".$score."'where user_id='".$data."'");

	}
	public function deductscore($user_id,$data)  // Function to deduct credibility Score
	{
		$this->db->query("update cred_score set score=score-'".$data."'where user_id='".$user_id."'");
		return $this->db->affected_rows();
	}
	public function checkprofile($data) 		// Function to check profile
	{
		$result = $this->db->where($data)->get("users");
		return $result->result();

	}
	public function checkhelp($data)  			// Function to check wheather user helped before or not
	{
		$result = $this->db->where($data)->get("provide_help");
		return $result->num_rows();
	}
	public function bidamount($data)			// calculating minimum bid amount 
	{
		$result = $this->db->select_max("amount_off")->where($data)->get("provide_help");
		return $result->result();
	}
	public function showhelps($data)			// fethiching the provided help data
	{
		$this->db->select("*");
		$this->db->from("provide_help as A");
		$this->db->join("users as B","A.user_id=B.id");
		//$this->db->join("users as C","A.user_id=C.id");
		$result = $this->db->where(array("A.user_id"=>$data))->get("provide_help");
		return $result->result();
	}
	public function makepayment($data)
	{
		$this->db->select("*");
		$this->db->from("provide_help as A");
		$this->db->join("users as B","A.paired_with=B.id");
		$result = $this->db->where(array("A.user_id"=>$data))->get("provide_help");
		return $result->result();
	}
	public function paymentconfirm($data)
	{
		$this->db->where(array("paired_with"=>$data));
		$this->db->select("*");
		$this->db->from("provide_help");
		$this->db->join("users","provide_help.user_id=users.id");
		$result = $this->db->get();
		return $result->result();
	}
	public function showhelps2count($data)			// fethiching the provided help data count
	{
		$this->db->select("*");
		$this->db->where($data);
		$result = $this->db->get("provide_help",1,0);
		return $result->num_rows();
	}
	public function showhelps2($data)			// fethiching the provided help data
	{
		$this->db->select("*");
		$this->db->where($data);
		$result = $this->db->get("provide_help",1,0);
		return $result->result();
	}
	public function deletehelp($data)
	{
		$this->db->where($data);
		$this->db->delete("provide_help");
		return $this->db->affected_rows();
	}
	public function updatehelp($data,$data2)
	{
		$this->db->where($data);
		$this->db->update("provide_help",$data2);
		return $this->db->affected_rows();
	}
	public function addgethelp($data)
	{
		$this->db->insert("provide_help",$data);
		return $this->db->affected_rows();
	}
	public function uploadproof($data,$file)
	{
		$this->db->where($data);
		$this->db->update("provide_help",$file);
		return $this->db->affected_rows();
	}
	public function checkaccount($data)
	{
		$this->db->where($data);
		$result = $this->db->get("users");
		return $result->result();
	}
	public function showusers()
	{
		$result = $this->db->get("users");
		return $result->result();
	}
	

}

?>
