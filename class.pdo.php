<?php
date_default_timezone_set("America/Mazatlan"); 

class SafePDO extends PDO{
	public static function exception_handler($exception) {
		// Output the exception details
		die("Uncaught exception: ".$exception->getMessage());
	}
        
	public function __construct($dsn, $username='', $password='', $driver_options=array()) {
		// Temporarily change the PHP exception handler while we . . .
		set_exception_handler(array(__CLASS__, 'exception_handler'));
		// . . . create a PDO object
		parent::__construct($dsn, $username, $password, $driver_options);
		// Change the exception handler back to whatever it was before
		restore_exception_handler();
	}

}

class Conexion {
	var $db   = "sagm_cap_ev_lib";
	var $host = "localhost";
	var $us   = "root";
	var $pw   = "";
	var $key  = '3valuaci0n';
	var $dbh;	
	
	function conectar() {
		$this->dbh = new SafePDO("mysql:host=".$this->host.";dbname=".$this->db."", "".$this->us."", "".$this->pw."");
	}
	
	function cerrarConexion() {
		$this->dbh = null;
	}
}
?>