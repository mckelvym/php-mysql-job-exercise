<?php

class user
{
	public $firstname;
	public $lastname;
	public $nickname;
	public $favorite_colors;
	public $degree;
	
	function __construct($firstname = "", $lastname = "", $nickname = "", 
		$favorite_colors = array(), $degree = "")
	{
		$this->firstname = $firstname;
		$this->lastname = $lastname;
		$this->nickname = $nickname;
		$this->favorite_colors = $favorite_colors;
		$this->degree = $degree;
	}
	
	function valid()
	{
		return !(
			empty($this->firstname) ||
			empty($this->lastname) ||
			empty($this->nickname) ||
			count($this->favorite_colors) == 0 ||
			empty($this->degree)
			);
	}
	
	
	
}