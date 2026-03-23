<?php

class DataBaseConfig
{
    public $servername;
    public $username;
    public $password;
    public $databasename;

    public function __construct()
    {

        $this->servername = 'localhost';
        $this->username = 'jamora';
        $this->password = 'sulpher45';
        $this->databasename = 'jamora';

    }
}

?>
