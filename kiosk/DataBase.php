<?php require "DataBaseConfig.php";
date_default_timezone_set('Asia/Manila');

class DataBase {
  public $connect;
  public $data;
  private $sql;
  protected $servername;
  protected $username;
  protected $password;
  protected $databasename;

  public function __construct() {
    $this->connect =null;
    $this->data =null;
    $this->sql =null;
    $dbc =new DataBaseConfig();
    $this->servername =$dbc->servername;
    $this->username =$dbc->username;
    $this->password =$dbc->password;
    $this->databasename =$dbc->databasename;
  }

  function dbConnect() {
    $this->connect =mysqli_connect($this->servername, $this->username, $this->password, $this->databasename);
    return $this->connect;
  }

  function prepareData($data) {
    return mysqli_real_escape_string($this->connect, stripslashes(htmlspecialchars($data)));
  }

  

}

?>