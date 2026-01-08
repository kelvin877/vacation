<?php
class DB extends PDO {
	private $error;
	private $sql;
	private $bind;
	private $errorCallbackFunction;
	private $errorMsgFormat;
	private $lastInsertId;
	private $rowCount;

	public function DB($server = '127.0.0.1', $base = 'anders96_ndb', $user = 'root', $passwd = 'localhost', $port = '3306', $SETNAME = false) {

		$dsn = "mysql:host=$server;dbname=$base;port=$port";
		
		
		if(isset($_GET['admindb'])){
			$dsn = "mysql:host=$server;dbname=$base;port=$port;charset=utf8";
			$options = array(
						PDO::ATTR_PERSISTENT => true, 
						PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
						PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"
					);
			// if(!$SETNAME) {
			// 	$options = array(
			// 			PDO::ATTR_PERSISTENT => true, 
			// 			PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
			// 			PDO::ATTR_EMULATE_PREPARES => false,
			// 			PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8'"
			// 			);
			// } else {
			// 	$options = array(
			// 			PDO::ATTR_PERSISTENT => true, 
			// 			PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
			// 			PDO::ATTR_EMULATE_PREPARES => false,
			// 			PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8'"
			// 			);
			// }
		}else{
			if(!$SETNAME) {
				$options = array(
						PDO::ATTR_PERSISTENT => true, 
						PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
						PDO::ATTR_EMULATE_PREPARES => false,
						PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8'"
						);
			} else {
				$options = array(
						PDO::ATTR_PERSISTENT => true, 
						PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
						PDO::ATTR_EMULATE_PREPARES => false,
						PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'ISO-8859-1'"
						);
			}
		}

		try {
			parent::__construct($dsn, $user, $passwd, $options);
		} 
		catch (PDOException $e) {
			$this->error = $e->getMessage();
		}
	}

	public function run($sql, $bind = NULL, $asObj = false) {
		$this->sql			= trim($sql);
		$this->bind			= $this->cleanup($bind);
		$this->error		= NULL;
		$this->rowCount		= NULL;
		$this->lastInsertId = NULL;

		try {
			$pdostmt = $this->prepare($this->sql);
			if($pdostmt->execute($this->bind) !== false) {
				$this->rowCount		= $pdostmt->rowCount();
				$this->lastInsertId	= $this->lastInsertId();	// lastInsertId is PDO method not PDO statement
				if(preg_match("/^(" . implode("|", array("select", "describe", "pragma")) . ")[\n]? /i", $this->sql)) {
					if($asObj === true) return $pdostmt->fetchObject();
					else return $pdostmt->fetchAll(PDO::FETCH_ASSOC);
				}
				else return NULL;
			}	
		} catch (PDOException $e) {
			$this->error = $e->getMessage();
			$this->debug();
			return false;
		}
	}

	public function selectAll($table, $where = NULL, $order = NULL, $group = NULL, $bind = NULL) {
		$sql = "SELECT * FROM " . $table;
		if(!empty($where))	$sql .= " WHERE " . $where;
		if(!empty($order))	$sql .= " ORDER BY " . $order;
		if(!empty($group))	$sql .= " GROUP BY " . $group;
		$sql .= ";";
		return $this->run($sql, $bind);
	}

	public function select($fields = "*", $table, $where = NULL, $order = NULL, $group = NULL, $bind = NULL) {
		$sql = "SELECT " . $fields . " FROM " . $table;
		if(!empty($where))	$sql .= " WHERE " . $where;
		if(!empty($order))	$sql .= " ORDER BY " . $order;
		if(!empty($group))	$sql .= " GROUP BY " . $group;
		$sql .= ";";
		return $this->run($sql, $bind);
	}

	public function insert($table, $info, $bind = NULL) {
		$fields = $this->filter($table, $info);
		$sql = "INSERT INTO " . $table . " (" . implode(", ", $fields) . ") VALUES (:" . implode(", :", $fields) . ");";
		$bind = array();
		foreach($fields as $field)
			$bind[":$field"] = $info[$field];
		return $this->run($sql, $bind);
	}

	public function delete($table, $where, $bind = NULL) {
		$sql = "DELETE FROM " . $table . " WHERE " . $where . ";";
		$this->run($sql, $bind);
	}

	public function update($table, $info, $where, $bind = NULL) {
		$fields = $this->filter($table, $info);

		$sql = "UPDATE " . $table . " SET ";
		foreach($fields as $field) $sqlBits[] = $field . " = :update_" . $field;
		$sql .= implode(", ", $sqlBits);
		$sql .= " WHERE " . $where . ";";

		$bind = $this->cleanup($bind);
		foreach($fields as $field) $bind[":update_$field"] = $info[$field];
					
		return $this->run($sql, $bind);
	}

	private function filter($table, $info) {
		$driver = $this->getAttribute(PDO::ATTR_DRIVER_NAME);
		if($driver == 'sqlite') {
			$sql = "PRAGMA table_info('" . $table . "');";
			$key = "name";
		}
		elseif($driver == 'mysql') {
			$sql = "DESCRIBE " . $table . ";";
			$key = "Field";
		}
		else {	
			$sql = "SELECT column_name FROM information_schema.columns WHERE table_name = '" . $table . "';";
			$key = "column_name";
		}	

		if(false !== ($list = $this->run($sql))) {
			$fields = array();
			foreach($list as $record) $fields[] = $record[$key];
			return array_values(array_intersect($fields, array_keys($info)));
		}
		return array();
	}

	private function cleanup($bind) {
		if(!is_array($bind)) {
			if(!empty($bind))
				$bind = array($bind);
			else
				$bind = array();
		}
		return $bind;
	}

	public function setErrorCallbackFunction($errorCallbackFunction, $errorMsgFormat="html") {
		//Variable functions for won't work with language constructs such as echo and print, so these are replaced with print_r.
		if(in_array(strtolower($errorCallbackFunction), array("echo", "print")))
			$errorCallbackFunction = "print_r";

		if(function_exists($errorCallbackFunction)) {
			$this->errorCallbackFunction = $errorCallbackFunction;	
			if(!in_array(strtolower($errorMsgFormat), array("html", "text")))
				$errorMsgFormat = "html";
			$this->errorMsgFormat = $errorMsgFormat;	
		}
	}

	private function debug() {
		if(!empty($this->errorCallbackFunction)) {
			$error = array("Error" => $this->error);
			if(!empty($this->sql))
				$error["SQL Statement"] = $this->sql;
			if(!empty($this->bind))
				$error["Bind Parameters"] = trim(print_r($this->bind, true));

			$backtrace = debug_backtrace();
			if(!empty($backtrace)) {
				foreach($backtrace as $info) {
					if($info["file"] != __FILE__)
						$error["Backtrace"] = $info["file"] . " at line " . $info["line"];	
				}		
			}

			$msg = NULL;
			if($this->errorMsgFormat == "html") {
				if(!empty($error["Bind Parameters"]))
					$error["Bind Parameters"] = "<pre>" . $error["Bind Parameters"] . "</pre>";
				$css = trim(file_get_contents(dirname(__FILE__) . "/error.css"));
				$msg .= '<style type="text/css">' . "\n" . $css . "\n</style>";
				$msg .= "\n" . '<div class="db-error">' . "\n\t<h3>SQL Error</h3>";
				foreach($error as $key => $val)
					$msg .= "\n\t<label>" . $key . ":</label>" . $val;
				$msg .= "\n\t</div>\n</div>";
			}
			elseif($this->errorMsgFormat == "text") {
				$msg .= "SQL Error\n" . str_repeat("-", 50);
				foreach($error as $key => $val)
					$msg .= "\n\n$key:\n$val";
			}

			$func = $this->errorCallbackFunction;
			$func($msg);
		}
	}

    # closes the database connection when object is destroyed
    public function __destruct()
    {
		if(is_array($this)){
			foreach ($this as $key => $value) {
				unset($this->$key);
			}
		}else{
			//unset($this);
		}
	}  

	public function getRowCount()
	{
		if(isset($this->rowCount)) return $this->rowCount;
		else return false;
	}

	public function getLastInsertId()
	{
		if(isset($this->lastInsertId)) return $this->lastInsertId;
		else return false;
	}
}	
?>
