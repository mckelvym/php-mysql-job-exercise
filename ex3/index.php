<?php
/**
 * 
 * @author mark mckelvy
 *
 */

include_once "common.php";
$db = new dbinfo("ex3");
$user = new user();
$message = "";

if (!isset($_POST["clear"]))
{
	foreach ($user as $key => $val)
	{
		if (isset($_POST["{$key}_"]))
		{
			$v = $_POST["{$key}_"];
			$user->$key = $v;
		}
	}
	if (!$user->valid())
		$user = new user();
	else 
	{
		if (!user::insert($db, $user))
			$message = "Couldn't add user to database.";
		else
			$message = "User added to database.";
	}		
}

$favorite_colors_options = array();
foreach (color::getAll($db) as $c)
	$favorite_colors_options[] = array('Display' => $c->name, 'Value' => $c->name);

$degree_options = array();
foreach (degree::getAll($db) as $d)
	$degree_options[] = array('Display' => $d->type, 'Value' => $d->type);

$validate_script = "common/user_validate.js";
$unliked_colors = color::getUnfavoritedColorsCount($db);
$total_colors = count(color::getAll($db));
$unclaimed_degrees = degree::getUnclaimedDegreesCount($db);
$total_degrees = count(degree::getAll($db));

$selected_colors = array();
$claimed_degrees = array();

foreach ($databases as $dbname)
{
	$db = new dbinfo($dbname);
	$selected_colors = array_merge(color::getFavoritedColors($db), $selected_colors);
	$claimed_degrees = array_merge(degree::getClaimedDegrees($db), $claimed_degrees);	
}

include_once "views/ex3.php";


?>