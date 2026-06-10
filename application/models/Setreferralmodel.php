<?php

class Setreferralmodel extends CI_Model 
{

	public function insertreferralbonus($data)
	{
		$this->db->insert("referralbonus",$data);
	}
	public function updatereferralbonus($data,$data2)
	{
		$this->db->where($data2);
		$this->db->update("referralbonus",$data);
	}
	public function deletereferralbonus($data)
	{
		$this->db->where($data);
		$this->db->delete("referralbonus");
	}
	public function showreferralbonus()
	{
		return $this->db->get("referralbonus");
	}
	
	
}

?>
