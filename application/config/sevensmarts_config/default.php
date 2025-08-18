<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$config["company_id"] = COMPANY_ID;
$config["hostname"] = "localhost";
$config["username"] = "root";
$config["password"] = "";
$config["port"] = 3306;
$config["database"] = "blesscom-kalbe-md";



$today = date("Y-m-d");
$yesterday = date('Y-m-d',strtotime("-1 days"));

$jam   = date("H:i:s");

$currentTime = time();

if (((int) date('H', $currentTime)) >= 6) {
     $config["date_transaction"] = $today;     
 }else{
     $config["date_transaction"] = $yesterday;
 }

 

 if ( (((int) date('H', $currentTime)) >= 6) && (((int) date('H', $currentTime)) < 17) ) {

}else{
    $config["moment_transaction"] = "";
}