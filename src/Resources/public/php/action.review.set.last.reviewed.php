<?php
    
    // Start PHP session and include Composer, which also brings in our Google Sheets PHP stuffs
    session_start();
    require_once $_SERVER['DOCUMENT_ROOT'] . '/../vendor/autoload.php';
    
    // Connect to DB (credentials come from the site's .env.local via db.php)
    $dbh = require __DIR__ . '/db.php';

    // If our psy_id was actually passed to us
    if(isset($_POST['psy_id'])) {
    
        $psy_id = $_POST['psy_id'];
        
        $update =  "update tl_member set last_review_and_submit='".time()."' WHERE id='".$psy_id."'";
        $result_update = $dbh->query($update);
        
        echo "pass";
        
    }
