<?php
/**
 * 
 * @author mark mckelvy
 *
 */

include_once "common/dbinfo.php";
include_once "common/degree.php";
include_once "common/color.php";
include_once "common/user.php";

function currentScript()
{
	return $_SERVER["SCRIPT_NAME"];
}

$databases = array("ex2", "ex3");
?>