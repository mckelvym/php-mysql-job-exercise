<?php
/**
 * 
 * @author mark mckelvy
 *
 */

class degree
{
	public $type;
	
	function __construct($type)
	{
		$this->type = $type;
	}
	
	static function getAll($db)
	{
		$degrees = array();
		$q = "SELECT type FROM degrees";
		$stmt = $db->prepare($q);
		$stmt->execute();
		while ($degree = $stmt->fetchColumn())
		{
			$degrees[] = new degree($degree);
		}
		return $degrees;
	}
	
	static function contains($db, $degree)
	{
		$q = "SELECT count(*) FROM degrees WHERE type = ?";
		$stmt = $db->prepare($q);
		$stmt->execute(array($degree->type));
		return ($stmt->fetchColumn() == 1)? true : false;
	}
	
	static function getUnclaimedDegreesCount($db)
	{
		$q = "SELECT count(*) 
		FROM degrees 
		WHERE type NOT IN
		(
			SELECT DISTINCT degree 
			FROM person
		)";
		$stmt = $db->prepare($q);
		$stmt->execute();
		return $stmt->fetchColumn();
	}
	
	static function getClaimedDegrees($db)
	{
		$q = "SELECT DISTINCT degree FROM person";
		$stmt = $db->prepare($q);
		$stmt->execute();
		
		$degrees = array();
		while ($degree = $stmt->fetchColumn())
			$degrees[$degree] = $degree;
		return $degrees;
	}
}

?>