<?php
 error_reporting(E_ALL);
 ini_set("display_errors", 1);

include "NewsModel.php";


$model = new NewsModel();
$news = $model->getNewsById(3);

echo "<pre>";
print_r($news);