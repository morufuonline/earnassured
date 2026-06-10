<?php

class Provide_help extends CI_Model 
{

	

	public function add_help($data)  // Model Function to add help
	{
		$this->db->insert("provide", $data);
		$result = $this->db->affected_rows();
		return $result;
	}
	public function add_help2($data)
	{
		$this->db->insert("provide", $data);
		$result = $this->db->affected_rows();
		return $this->db->insert_id();		
	}
	public function add_request($data)
	{
		$this->db->insert("request", $data);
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
	public function checkhelp($data)   // Function to check wheather user helped before or not
	{
		$result = $this->db->where($data)->get("provide");
		return $result->num_rows();
	}
	public function bidamount($data)			// calculating minimum bid amount 
	{
		$result = $this->db->select_sum("amount_off")->where($data)->get("provide");
		return $result->result();
	}
	public function showhelps($data)			// fethiching the provided help data
	{
		$result = $this->db->where($data)->get("provide");
		return $result->result();
	}
	public function showciproblem($data)
	{
		$this->db->where($data);
		return $this->db->get("ciproblem");
	}
	public function receivehelpmatching($data)
	{
		$result = $this->db->where($data)->get("pair");
		return $result->result();
	}
	public function receivehelpmatching2($data)
	{
	    $this->db->order_by('pair_id','desc');
		$this->db->limit("5","0");
		$this->db->where($data);
		$result = $this->db->get("pair");
		return $result->result();
	}
	public function receivehelp($data)
	{
		$result = $this->db->where($data)->get("request");
		return $result->result();
	}
	public function unpairedgethelp($data)
	{
		$result = $this->db->where($data)->get("request");
		return $result->result();
	}
		
	public function showpaircount($data)
	{
		$result = $this->db->where($data)->get("pair");
		return $result->num_rows();
	}
	public function showpair($data)
	{
		$result = $this->db->where($data)->get("pair");
		return $result->result();
	}
	public function showpair2($data)
	{
		$this->db->order_by('match_date','desc');
		$this->db->where($data);
		$result = $this->db->get("pair");
		return $result->result();
	}
	public function updatepair($data,$data2)
	{
		$this->db->where($data);
		$this->db->update("pair",$data2);
		return $this->db->affected_rows();
	}
	
	public function allpayment($data)
	{
		$result = $this->db->where(array("user_id"=>$data))->get("pair");
		return $result->result();
	}
	
	public function makepayment($data)
	{
		$result = $this->db->where(array("user_id"=>$data, 'payment_confirm'=>""))->get("pair");
		return $result->result();
	}
	public function makepayment2($data)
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
		$this->db->select("pair.pair_id,pair.user_id,pair.req_id,pair.ciproblem,pair.paired_with,pair.batch,pair.amount_off,pair.match_date,pair.expire_date,pair.proof,pair.payment_confirm,pair.payment_type,users.username");
		$this->db->from("pair");
		$this->db->join("users","pair.user_id=users.id");
		$result = $this->db->get();
		return $result->result();
	}
	public function showhelps2count($data)			// fethiching the provided help data count
	{
		$this->db->where($data);
		$this->db->limit("1","0");
		$result = $this->db->get("provide_help");
		return $result->num_rows();
	}
	public function showhelps2($data)			// fethiching the provided help data
	{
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
		$this->db->update("pair",$data2);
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
		$this->db->update("pair",$file);
		return $this->db->affected_rows();
	}
	public function checkaccount($data)
	{
		$this->db->where($data);
		$result = $this->db->get("users");
		return $result->result();
	}
	public function showhelp($data)
	{	$this->db->order_by('ph_id','desc');
		$this->db->where(array("paired_with"=>$data,"status"=>"inprogress"));
		$result = $this->db->get("provide_help");
		return $result->result();

	}
	public function showhelp2($data)
	{
		$this->db->where($data);
		$result = $this->db->get("pair");
		return $result->result();
	}
	public function getuser()
	{
		$result = $this->db->get("users");
		return $result->result();
	}
	public function getuser2($data)
	{
		$this->db->where($data);
		$result = $this->db->get("users");
		return $result->result();
	}
	public function extenddate($data)
	{
		$this->db->insert("extend",$data);
		return $this->db->affected_rows();
	}
	public function checkextend($data)
	{	$this->db->where($data);
		$this->db->order_by('extend_id','desc');
		$result = $this->db->get("extend");
		return $result->result();
	}
	public function showhelp3()
	{
		$result = $this->db->get("provide_help");
		return $result->result();
	}
	public function updateextend($data,$data2)
	{
		$this->db->where($data);
		$this->db->update('extend',$data2);
		return $this->db->affected_rows();
	}
	public function addtestimony($data) // Function to add testimony
	{
		$this->db->insert("testimony",$data);
		return $this->db->affected_rows();
	}
	public function showtestimony($data)
	{
		$this->db->where($data);
		$result = $this->db->get("testimony");
		return $result;
	}
	public function updatetestimony($data,$data2)
	{
		$this->db->where($data);
		$result = $this->db->update("testimony",$data2);
	}
	public function deletetestimony($data)
	{
		$this->db->where($data);
		$this->db->delete("testimony");
	}

}

?>
