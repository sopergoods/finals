<?php

class Dbh {

    public $servername;
    public $username;
    public $db_password;
    public $dbname;

    protected function connect() {
        $this->servername = "localhost";
        $this->username = "root";
        $this->db_password = "";
        $this->dbname = "hotel_db";

        $conn = new mysqli(
            $this->servername,
            $this->username,
            $this->db_password,
            $this->dbname
        );

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        return $conn;
    }
}

?>
