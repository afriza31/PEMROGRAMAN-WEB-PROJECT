<?php 

/*Install Midtrans PHP Library (https://github.com/Midtrans/midtrans-php)
composer require midtrans/midtrans-php
                              
Alternatively, if you are not using **Composer**, you can download midtrans-php library 
(https://github.com/Midtrans/midtrans-php/archive/master.zip), and then require 
the file manually.   

require_once dirname(__FILE__) . '/pathofproject/Midtrans.php'; */
require_once dirname(__FILE__) . '/midtrans-php-master/Midtrans.php'; 
// Server key disimpan di config.local.php (tidak ikut di-commit). Salin dari config.example.php.
$midtransConfig = require dirname(__FILE__) . '/config.local.php';

//SAMPLE REQUEST START HERE
// Menguraikan JSON
$items = json_decode(stripslashes($_POST['items']), true);
// Set your Merchant Server Key
\Midtrans\Config::$serverKey = $midtransConfig['midtrans_server_key'];
// Set to Development/Sandbox Environment (default). Set to true for Production Environment (accept real transaction).
\Midtrans\Config::$isProduction = false;
// Set sanitization on (default)
\Midtrans\Config::$isSanitized = true;
// Set 3DS transaction for credit card to true
\Midtrans\Config::$is3ds = true;

$params = array(
    'transaction_details' => array(
        'order_id' => rand(),
        'gross_amount' => $_POST['total'],
    ),
    'item_details' => $items,
    'customer_details' => array(
        'first_name' => $_POST['name'],
        'email' =>$_POST['email'],
        'phone' => $_POST['phone'],
    ),
);

$snapToken = \Midtrans\Snap::getSnapToken($params);
echo $snapToken;






?>