<?php
/**
 * 
 * @author mark mckelvy
 *
 */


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
	
	static function contains($db, $user)
	{
		$q = "SELECT count(*) FROM person WHERE firstname = ? AND lastname = ? AND nickname = ?";
		$stmt = $db->prepare($q);
		$stmt->execute(array($user->firstname, $user->lastname, $user->nickname));
		return ($stmt->fetchColumn() == 1)? true : false;
	}
	
	static function insert($db, $user)
	{
		if (user::contains($db, $user) || 
			!degree::contains($db, new degree($user->degree)))
			return false;
			
		foreach ($user->favorite_colors as $c)
			if (!color::contains($db, new color($c)))
				return false;
				
		$q = "INSERT INTO person (firstname, lastname, nickname, degree) VALUES (?, ?, ?, ?)";
		$stmt = $db->prepare($q);
		$stmt->execute(array($user->firstname, $user->lastname, $user->nickname, $user->degree));
		if ($stmt->rowCount() != 1)
			return false;

		foreach ($user->favorite_colors as $c)
		{
			$q = "INSERT INTO favorite_colors (firstname, lastname, nickname, color) VALUES (?, ?, ?, ?)";
			$stmt = $db->prepare($q);
			$stmt->execute(array($user->firstname, $user->lastname, $user->nickname, $c));
			if ($stmt->rowCount() != 1)
				return false;
		}
		
		return true;
	}
}