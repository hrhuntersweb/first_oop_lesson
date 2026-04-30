<?php

class Database {
    private string $host = "localhost";
    private string $username = "root";
    private string $password = "";
    private string $dbName = "news_db";
    public mixed $conn;

    public function __construct()
    {
       $this->connect();
    }


    public function connect(){
         $conn = mysqli_connect($this->host,$this->username,$this->password,$this->dbName);

         if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }

        return $this->conn = $conn;
    }
}