<?php
include "Database.php";
include "ModelInterface.php";
include "LogTrait.php";

class NewsModel extends Database implements ModelInterface {
    use LogTrait;

    private string $table = "news";

    #[Override]
    public function __construct()
    {
        return parent::__construct();
    }

    public function getAll(){
        $query = "Select * FROM news";
        $result = mysqli_query($this->conn, $query);

        $this->log();
        return mysqli_fetch_all($result,MYSQLI_ASSOC);
    }

    public function getNewsById(int $id)
    {
        $query = "Select * FROM news WHERE id=" . $id;
        $result = mysqli_query($this->conn, $query);

        return mysqli_fetch_assoc($result);
    }
}