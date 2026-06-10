<?php

class Setphdynamic extends CI_Model 
{
	public function setbonus($data)
	{
		$this->db->insert("registration_bonus",$data);
	}
	public function showbonus()
	{
		$this->db->order_by("from","desc");
		$result = $this->db->get("registration_bonus");
		return $result;
	}
	public function updatebonus($data,$data2)
	{
		$this->db->where($data2);
		$this->db->update("registration_bonus",$data);
	}
	public function deletebonus($data)
	{
		$this->db->where($data);
		$this->db->delete("registration_bonus");
	}
	public function setbonuslocal($data)
	{
		$this->db->insert("registration_bonus_local",$data);
	}
	public function setbonuslocal2($data)
	{
		$this->db->insert("registration_bonus_local2",$data);
	}
	public function showbonuslocal()
	{
		$this->db->order_by("from","desc");
		$result = $this->db->get("registration_bonus_local");
		return $result;
	}
	public function showbonuslocal2()
	{
		$this->db->order_by("from","desc");
		$result = $this->db->get("registration_bonus_local2");
		return $result;
	}
	public function updatebonuslocal($data,$data2)
	{
		$this->db->where($data2);
		$this->db->update("registration_bonus_local",$data);
	}
	public function updatebonuslocal2($data,$data2)
	{
		$this->db->where($data2);
		$this->db->update("registration_bonus_local2",$data);
	}
	public function deletebonuslocal($data)
	{
		$this->db->where($data);
		$this->db->delete("registration_bonus_local");
	}
	public function deletebonuslocal2($data)
	{
		$this->db->where($data);
		$this->db->delete("registration_bonus_local2");
	}
	public function showph()
	{
		$this->db->order_by("payment_type","desc");
		$result = $this->db->get("ph_profit");
		return $result;
	}	
	public function showyield($data)
	{
		$this->db->where($data);
		$result = $this->db->get("ph_profit");
		return $result;
	}
	public function updatephbonus($data,$data2)
	{
		$this->db->where($data);
		$this->db->update("ref_bonus",$data2);
	}
	public function updateph($data,$data2)
	{
		$this->db->where($data);
		$this->db->update("ph_profit",$data2);
	}
	public function showphbonus()
	{
		$this->db->order_by("bonus","desc");
		$result = $this->db->get("ref_bonus");
		return $result;
	}
	public function updaterelease($data,$data2)
	{
		$this->db->where($data);
		$this->db->update("release_days",$data2);
	}
	public function showrelease()
	{
		$this->db->order_by("days","desc");
		$result = $this->db->get("release_days");
		return $result;
	}
	public function showmatch($data)
	{
		$this->db->where($data);
		$result = $this->db->get("matchdays");
		return $result;
	}
	public function updatematch($data,$data2)
	{
		$this->db->where($data);
		$this->db->update("matchdays",$data2);
	}
	public function showexpiry()
	{
		$this->db->order_by("days","desc");
		$result = $this->db->get("expired_days");
		return $result;
	}
	public function updateexpiry($data,$data2)
	{
		$this->db->where($data);
		$this->db->update("expired_days",$data2);
	}
	public function updateminimumph($data,$data2)
	{
		$this->db->where($data);
		$this->db->update("minimum_ph",$data2);
	}
	public function updateminimumphlocal($data,$data2)
	{
		$this->db->where($data);
		$this->db->update("minimum_ph_local",$data2);
	}
	public function showminimumph()
	{
		$this->db->order_by("ph_amount","desc");
		$result = $this->db->get("minimum_ph");
		return $result;
	}
	public function showminimumphlocal()
	{
		$this->db->order_by("ph_amount","desc");
		$result = $this->db->get("minimum_ph_local");
		return $result;
	}
}

?>
