<?php
include_once "common.php";
$user = new user();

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
}

$favorite_colors_options = array(
	array('Display' => "Blue", 'Value' => "Blue"),
	array('Display' => "Green", 'Value' => "Green"),
	array('Display' => "Red", 'Value' => "Red"),
	array('Display' => "Other", 'Value' => "Other"),
);

$degree_options = array(
	array('Display' => "Bachelors", 'Value' => "Bachelors"),
	array('Display' => "Masters", 'Value' => "Masters"),
	array('Display' => "PhD", 'Value' => "PhD"),
	array('Display' => "Other", 'Value' => "Other")	
);

$validate_script = "common/user_validate.js";

include_once "views/ex1.php";


?>