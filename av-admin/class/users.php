<?php
/** Class that Modifies User and Permission Data **/

/*
	logout() 					-	Log Out
	login($data)				-	Log In
	userData($id=NULL)			-	Grab User Data
	userPermissions($id=NULL)	-	Grab User Permissions
	permissions()				-	Grab Permission List
	updateUserData($data)		-	Add or Update Users
	updateUserPermission($data)	-	Add or Update User Permissions
	menuPermissions				-	Menu Permissions
	deleteUser					-	Delete User
	deletePermissions			-	Delete User Role
*/

class users extends andersondb
{
	protected $tableu1	=	"`users`";
	protected $tableu2	=	"`user_permissions`";
	protected $tableu3	=	"`permissions`";
	protected $tableu4	=	"`backend_menu_permissions`";
	
	public function __construct()
	{
		parent::DB();
		$select	=	$from	=	$where	=	$order	=	$insert	=	$values	=	$limit	=	$groupby	=	array();
		$salt		=	"anderson1993";
	}
	
	public function logout() {
		$_SESSION['LoggedStatus']	=	array();
		session_destroy();
	}
	
	public function login($data) {
		$username	=	$data['username'];
		$password	=	$data['password'];
		
		$select[]	=	"`UserID`";
		
		$from[]		=	$this->tableu1;
		
		$where[]	=	"`Username`='$username'";
		$where[]	=	"`Password`='".substr(md5($password.$salt),0,30)."'";
		$where[]	=	"`UserType`='Inhouse'";
		$where[]	=	"`Archive`='N'";
		
		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);
		
		$sqlLogin	=	"SELECT $select
						FROM $from
						WHERE $where
						";
		$this->result = parent::run($sqlLogin);
		
		if(count($this->result)>0) {
			$_SESSION['LoggedStatus']['Stat']	=	true;
			$_SESSION['LoggedStatus']['ID']		=	$this->result[0]['UserID'];
			return true;
		} else {
			return false;
		}
	}
	
	public function userData($id=NULL, $extra=NULL) {
		$select[]	=	"SQL_CALC_FOUND_ROWS *";
		$select[]	=	"U.`UserID`";
		$select[]	=	"U.`Username`";
		$select[]	=	"U.`Email`";
		$select[]	=	"U.`Hash`";
		$select[]	=	"U.`Title`";
		$select[]	=	"U.`FirstName`";
		$select[]	=	"U.`LastName`";
		$select[]	=	"U.`Company`";
		$select[]	=	"U.`Job`";
		$select[]	=	"U.`UserType`";
		$select[]	=	"U.`Archive`";
		$select[]	=	"U.`LastLoginIP`";
		$select[]	=	"U.`LastLoginTime`";
		$select[]	=	"U.`LastActivityTime`";
		$select[]	=	"U.`DateAdded`";
		$select[]	=	"P.`PermID`";
		$select[]	=	"UP.`PermissionID`";
		$select[]	=	"UP.`UPermissionName`";
		$select[]	=	"P.`PermissionName`";
		
		$from[]		=	"$this->tableu1 U INNER JOIN $this->tableu2 UP USING (PermissionID)";
		$from[]		=	"$this->tableu3 P";
		
		if(isset($id)) {
			$where[]	=	"U.`UserID`='$id'";
		}
		$where[]	=	"FIND_IN_SET(P.`PermID`,UP.`Permissions`)";
		$order[]		=	"U.`UserID` ASC";
		
		/* Searching */
		if(isset($extra['searchTerm'])) {
			if($extra['searchType']=='Name') {
				$where[]	=	"LOWER(CONCAT(`FirstName`,' ',`LastName`)) LIKE LOWER('%".$extra['searchTerm']."%')";
			} else {
				$where[]	=	"LOWER(`".$extra['searchType']."`)"." LIKE LOWER('%".$extra['searchTerm']."%')";
			}
		}
		
		if(isset($extra['perPage'])) {
			$p			=	isset($extra['p'])?$extra['p']:0;
			$perPage	=	isset($extra['perPage'])?$extra['perPage']:DEFAULT_tableu_AMOUNT;
			$pLimiter	=	($p>0)?$p-1:0;
			$limit[]	=	"LIMIT ".($pLimiter*$perPage).", $perPage";	
			$groupby[]	=	isset($extra['perPage'])?" GROUP by `Username`":'';
		}
		
		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);
		$order		=	(isset($order) && count($order)>0)?implode(', ',$order):'';
		$limit		=	(isset($limit) && count($limit)>0)?implode(', ',$limit):'';
		$groupby	=	(isset($groupby) && count($groupby)>0)?implode(', ',$groupby):'';
		
		$sqlUserData	=	"SELECT $select
							FROM $from
							WHERE $where
							$groupby
							ORDER BY $order
							$limit
						";
		$this->result = parent::run($sqlUserData);
		
		if(count($this->result)>0) {
			$userData	=	array();
			foreach($this->result as $value) {
				$userData[$value['UserID']]['Username']			=	$value['Username'];
				$userData[$value['UserID']]['Email']			=	$value['Email'];
				$userData[$value['UserID']]['Hash']				=	$value['Hash'];
				$userData[$value['UserID']]['Title']			=	$value['Title'];
				$userData[$value['UserID']]['FirstName']		=	$value['FirstName'];
				$userData[$value['UserID']]['LastName']			=	$value['LastName'];
				$userData[$value['UserID']]['Company']			=	$value['Company'];
				$userData[$value['UserID']]['Job']				=	$value['Job'];
				$userData[$value['UserID']]['UserType']			=	$value['UserType'];
				$userData[$value['UserID']]['Archive']			=	$value['Archive'];
				$userData[$value['UserID']]['LastLoginIP']		=	$value['LastLoginIP'];
				$userData[$value['UserID']]['LastLoginTime']	=	$value['LastLoginTime'];
				$userData[$value['UserID']]['LastActivityTime']	=	$value['LastActivityTime'];
				$userData[$value['UserID']]['DateAdded']		=	$value['DateAdded'];
				$userData[$value['UserID']]['UPermissionName']	=	$value['UPermissionName'];
				$userData[$value['UserID']]['PermissionID']		=	$value['PermissionID'];
				$userData[$value['UserID']]['Permissions'][$value['PermID']]	=	$value['PermissionName'];
			}
			return $userData;
		} else {
			return false;
		}
	}
	
	public function getTotalRowCount() {
		$this->result	=	parent::run("SELECT FOUND_ROWS()");	
		return $this->result[0]['FOUND_ROWS()'];	
	}
	
	public function userPermissions($id=NULL) {
		$select[]	=	"*";
		$select[]	=	"UP.`Archive` as Archive";
		
		$from[]		=	"$this->tableu2 UP";
		$from[]		=	"$this->tableu3 P";
		
		if(isset($id)) {
			$where[]	=	"UP.`PermissionID`='$id'";
		}
		$where[]	=	"FIND_IN_SET(P.`PermID`,UP.`Permissions`)";
		
		$order[]		=	"CHAR_LENGTH(UP.`Permissions`) DESC";
		
		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);
		$order		=	implode(', ',$order);
		
		$sql	=	"SELECT $select
					FROM $from
					WHERE $where
					ORDER BY $order
					";
				
		$this->result = parent::run($sql);
		if(count($this->result)>0) {
			$UpermissionData	=	array();
			foreach($this->result as $value) {
				$UpermissionData[$value['PermissionID']]['UPermissionName']	=	$value['UPermissionName'];
				$UpermissionData[$value['PermissionID']]['Archive']			=	$value['Archive'];
				$UpermissionData[$value['PermissionID']]['Permissions'][$value['PermID']]	=	$value['PermissionName'];
			}
			return $UpermissionData;
		} else {
			return false;
		}
	}
	
	public function permissions() {
		$select[]	=	"*";
		
		$from[]		=	"$this->tableu3";
		
		$order[]		=	"`PermID` ASC";
		
		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$order		=	implode(', ',$order);
		
		$sql	=	"SELECT $select
					FROM $from
					ORDER BY $order
					";
				
		$this->result = parent::run($sql);
		
		if(count($this->result)>0) {
			$permissionData	=	array();
			foreach($this->result as $value) {
				$permissionData[$value['PermID']]	=	$value['PermissionName'];
			}
			return $permissionData;
		} else {
			return false;
		}
	}
	
	public function updateUserData($data) {
		if(isset($data['id']))	{
			$id			=	$data['id'];
			unset($data['id']);
			
			$where[]	=	"`UserID`='$id'";
			
			foreach($data as $dkey=>$dvalue) {
				$dvalue	=	trim(addslashes($dvalue));
				if($dkey=="Password") {
					if(empty(trim($dvalue)))
						continue;
					else
						$dvalue	=	substr(md5($dvalue.$salt),0,30);
				}
				if($dkey=="PermissionID") {
					if($dvalue=="4")
						$values[]	=	"`UserType`='Agent'";
					else
						$values[]	=	"`UserType`='Inhouse'";
				}
				if(empty(trim($dvalue))&& $dkey!="Password") {
					$values[]	=	"`$dkey`=NULL";
				} else {
					$values[]	=	"`$dkey`='".trim(addslashes($dvalue))."'";
				}
				if($dkey=="Username") {
					$values[]	=	"`hash`='".substr(md5($dvalue.$salt),0,30)."'";
				}
			}
			$values		=	implode(', ',$values);
			$where		=	implode(' AND ',$where);
			$sql		=	"UPDATE $this->tableu1 SET $values WHERE $where";
			//echo $sql; die;
		} else {
			foreach($data as $dkey=>$dvalue) {
				if(empty(trim($dvalue))) continue;
				if($dkey=="Password") {
					if(empty(trim($dvalue)))
						continue;
					else
						$dvalue	=	substr(md5($dvalue.$salt),0,30);
				}
				if($dkey=="PermissionID") {
					if($dvalue=="4") {
						$insert[]	=	"`UserType`";
						$values[]	=	"'Agent'";
					} else {
						$insert[]	=	"`UserType`";
						$values[]	=	"'Inhouse'";
					}
				}
				if($dkey=="Username") {
					$insert[]	=	"`hash`";
					$values[]	=	"'".substr(md5($dvalue.$salt),0,30)."'";
				}
				$insert[]	=	"`$dkey`";
				if(empty(trim($dvalue))&& $dkey!="Password") {
					$values[]	=	"NULL";
				} else {
					$values[]	=	"'".trim(addslashes($dvalue))."'";
				}
			}
			$insert		=	implode(', ',$insert);
			$values		=	implode(', ',$values);
			$sql		=	"INSERT INTO $this->tableu1 ($insert) VALUES ($values)";
		}
		$this->result = parent::run($sql);
		if(!isset($id)) $id	=	parent::getLastInsertId();
		return $id;
	}
	
	public function updateUserPermission($data) {
		$data['Permissions']	=	implode(',',$data['Permissions']);
		
		if(isset($data['id']))	{
			$id			=	$data['id'];
			unset($data['id']);

			$where[]	=	"`PermissionID`='$id'";
			
			foreach($data as $dkey=>$dvalue) {
				$dvalue	=	trim(addslashes($dvalue));
				$values[]	=	"`$dkey`='$dvalue'";
			}
			$values		=	implode(', ',$values);
			$where		=	implode(' AND ',$where);
			$sql		=	"UPDATE $this->tableu2 SET $values WHERE $where";
		} else {
			foreach($data as $dkey=>$dvalue) {
				$insert[]	=	"`$dkey`";
				$values[]	=	"'$dvalue'";
			}
			$insert		=	implode(', ',$insert);
			$values		=	implode(', ',$values);
			$sql		=	"INSERT INTO $this->tableu2 ($insert) VALUES ($values)";
		}
		$this->result = parent::run($sql);
		if(!isset($id)) $id	=	parent::getLastInsertId();
		return $id;
	}
	
	public function menuPermissions() {
		$select[]	=	"*";
		
		$from[]		=	"$this->tableu3 P";
		$from[]		=	"$this->tableu4 M";
		
		$where[]	=	"FIND_IN_SET(P.`PermID`,M.`MenuPermissions`)";
		
		$order[]		=	"M.`MenuID` ASC";
		
		$select		=	implode(', ',$select);
		$from		=	implode(', ',$from);
		$where		=	implode(' AND ',$where);
		$order		=	implode(', ',$order);
		
		$sql	=	"SELECT $select
					FROM $from
					WHERE $where
					ORDER BY $order
					";
				
		$this->result = parent::run($sql);
		if(count($this->result)>0) {
			$MpermissionData	=	array();
			foreach($this->result as $value) {
				$MpermissionData[$value['MenuName']][]	=	$value['PermissionName'];
			}
			return $MpermissionData;
		} else {
			return false;
		}
	}
	public function deleteUser($id) {
		$sql	=	"DELETE from `users` WHERE `UserID`='$id'";
		return parent::run($sql);
	}
	public function deletePermissions($id) {
		$sql	=	"DELETE from `user_permissions` WHERE `PermissionID`='$id'";
		return parent::run($sql);
	}
    public function getUserEmailList() {
        $result     =   parent::select("Email", $this->tableu1);
        $emailList  =   array();
        foreach ($result as $value) {
            $emailList[]    =   $value['Email'];
        }
        return $emailList;
    }
    public function passwordResetActive($email) {
        parent::update($this->tableu1, array('PasswordReset' => 'Y'), "Email = '$email'");
    }
    public function getUserByEmail($email) {
        return parent::selectAll($this->tableu1, "Email = '$email' AND PasswordReset = 'Y'")[0];
    }
    public function passwordReset($userID, $password) {
        parent::update($this->tableu1, array('Password' => substr(md5($password . $salt), 0, 30), 'PasswordReset' => 'N'), "UserID = '$userID'");
    }
    public function getUserFullName($userID) {
        $result =   parent::select("FirstName, LastName", $this->tableu1, "UserID = '$userID'")[0];
        return $result['FirstName'] . " " . $result['LastName'];
    }
}