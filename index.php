<?php
session_start();
require __DIR__.'/config/database.php';
require __DIR__.'/app/Models/Donor.php';
require __DIR__.'/app/Models/BloodRequest.php';
require __DIR__.'/app/Models/User.php';
require __DIR__.'/app/Models/Extra.php';
require __DIR__.'/app/Controllers/Controllers.php';
$page=$_GET['page']??'home';
try{
  switch($page){
    case 'home':homeController();break;
    case 'search':searchController();break;
    case 'register':registerController();break;
    case 'register_requester':registerRequesterController();break;
    case 'request':requestController();break;
    case 'requests':requestsController();break;
    case 'request_detail':requestDetailController();break;
    case 'my_requests':myRequestsController();break;
    case 'camps':campsController();break;
    case 'camp_detail':campDetailController();break;
    case 'report_donor':reportDonorController();break;
    case 'admin_doc':adminDocumentController();break;
    case 'profile':profileController();break;
    case 'login':loginController();break;
    case 'logout':session_destroy();header('Location: index.php');break;
    case 'admin':
      if(($_GET['action']??'')==='edit_donor'&&$_SERVER['REQUEST_METHOD']==='POST')adminEditDonorPost();else adminController();
      break;
    default:http_response_code(404);echo '<h1>404 - Page not found</h1><p><a href="index.php">Go home</a></p>';
  }
}catch(PDOException $ex){
  http_response_code(500);
  echo '<h1>Database connection failed</h1><p>Start MySQL in XAMPP and import <code>database.sql</code> first. Details: '.htmlspecialchars($ex->getMessage()).'</p>';
}
