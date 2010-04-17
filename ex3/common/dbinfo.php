<?php
/**
 * 
 * @author mark mckelvy
 *
 */


class dbinfo 
{
	/**
	 *
	 * @var PDO Connection to database
	 */
	var $dblink;

	function __construct($dbname)
	{
		$this->dblink = new PDO("mysql:unix_socket=/var/run/mysqld/mysqld.sock;dbname=$dbname", "-", "-") or ($success = 0);
		$this->dblink->setAttribute( PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION );
	}
	
	function close () 
	{
		$this->dblink = null;
	}

	function prepare($p_query) 
	{
		return $this->dblink->prepare($p_query);
	}

	/**
	 * Turns off autocommit mode. While autocommit mode is turned off, changes
	 * made to the database via the PDO object instance are not committed
	 * until you end the transaction by calling PDO::commit().
	 * @author http://www.php.net/manual/en/pdo.begintransaction.php
	 * @return bool TRUE on success or FALSE on failure
	 */
	function beginTransaction() 
	{
		return $this->dblink->beginTransaction();
	}

	/**
	 * Commits a transaction, returning the database connection to
	 * autocommit mode until the next call to PDO::beginTransaction() starts
	 * a new transaction.
	 * @author http://www.php.net/manual/en/pdo.commit.php
	 * @return bool TRUE on success or FALSE on failure
	 */
	function commit() 
	{
		return $this->dblink->commit();
	}
}

?>
