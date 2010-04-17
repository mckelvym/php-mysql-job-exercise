<?php
/**
 * 
 * @author mark mckelvy
 *
 */

class color
{
	public $name;
	
	function __construct($name)
	{
		$this->name = $name;
	}
	
	static function getAll($db)
	{
		$colors = array();
		$q = "SELECT color FROM colors";
		$stmt = $db->prepare($q);
		$stmt->execute();
		while ($color = $stmt->fetchColumn())
		{
			$colors[] = new color($color);
		}
		return $colors;
	}
	
	static function contains($db, $color)
	{
		$q = "SELECT count(*) FROM colors WHERE color = ?";
		$stmt = $db->prepare($q);
		$stmt->execute(array($color->name));
		return ($stmt->fetchColumn() == 1)? true : false;
	}
	
	static function getUnfavoritedColorsCount($db)
	{
		$q = "SELECT count(*) 
		FROM colors 
		WHERE color NOT IN
		(
			SELECT DISTINCT color 
			FROM favorite_colors
		)";
		$stmt = $db->prepare($q);
		$stmt->execute();
		return $stmt->fetchColumn();
	}
	
	static function getFavoritedColors($db)
	{
		$q = "SELECT DISTINCT color FROM favorite_colors";
		$stmt = $db->prepare($q);
		$stmt->execute();
		
		$colors = array();
		while ($color = $stmt->fetchColumn())
			$colors[$color] = $color;
		return $colors;
	}
}

?>