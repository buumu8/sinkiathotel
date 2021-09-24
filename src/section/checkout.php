<!DOCTYPE html>
<html lang="en">
<head>
  <title>Booking Status</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://unpkg.com/tachyons/css/tachyons.min.css">
  <style>
      @import url('https://fonts.googleapis.com/css?family=Kanit&display=swap');

      body {
        font-family: 'Kanit', sans-serif;
      }
 </style>
</head>
  <body class='w-100'>
  	<div class='w-100 flex flex-column justify-center items-center'>
  	<div class='tc ma2'>
  		<img class='tc' src='https://www.sinkiathotel.com/payment/logo.png' alt='logo' width='100px' />
  	</div>

<?php

	session_start();

	require_once dirname(__FILE__).'/../omise-php/lib/Omise.php';
	define('OMISE_API_VERSION', '2019-05-29');
	define('OMISE_PUBLIC_KEY', 'pkey_test_5keii1ocfydoxpq8u6n');
	define('OMISE_SECRET_KEY', 'skey_test_5keii1ocq6orqn0lhk8');

	$account = OmiseAccount::retrieve();
	$charge = NULL;

	if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
    $ip = $_SERVER['HTTP_CLIENT_IP'];
	} elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
	    $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
	} else {
	    $ip = $_SERVER['REMOTE_ADDR'];
	}

	if($_POST["omiseSource"] == NULL){
    $id = $_POST["omiseSource"];
		$charge = OmiseCharge::create(array(
		  'amount' => $_POST['guestTotal'] * 100,
		  'currency' => 'thb',
		  'card' => $_POST["omiseToken"],
		  'description' =>  'Hotel Room Reservation name:'.$_POST["guestName"].' email:'.$_POST["guestEmail"].' tel:'.$_POST['guestTel'].' checkin:'.$_POST['guestCheckin'].' checkout:'.$_POST['guestCheckout'].' type:'.$_POST['guestRoomType'].' rooms:'.$_POST['guestRooms'],
		  'return_uri' => "https://www.sinkiathotel.com/payment/complete",
		  'ip' => $ip,
		   'metadata' => array(
		        'cust_name' => $_POST["guestName"],
		        'cust_email' => $_POST["guestEmail"],
		        'cust_tel' => $_POST['guestTel'],
		        'check_in' => $_POST['guestCheckin'],
		        'stays' => $_POST['guestDays'],
		        'room_type' => $_POST['guestRoomType'],
		        'rooms' => $_POST['guestRooms']
		    )
		));

	}else if($_POST["omiseToken"] == NULL){
    $id = $_POST["omiseToken"]
		$charge = OmiseCharge::create(array(
		  'amount' => $_POST['guestTotal'] * 100,
		  'currency' => 'thb',
		  'source' => $_POST["omiseSource"],
		  'description' =>  'Hotel Room Reservation name:'.$_POST["guestName"].' email:'.$_POST["guestEmail"].' tel:'.$_POST['guestTel'].' checkin:'.$_POST['guestCheckin'].' checkout:'.$_POST['guestCheckout'].' type:'.$_POST['guestRoomType'].' rooms:'.$_POST['guestRooms'],
		  'return_uri' => "https://www.sinkiathotel.com/payment/complete",
		  'ip' => $ip,
		   'metadata' => array(
		        'cust_name' => $_POST["guestName"],
		        'cust_email' => $_POST["guestEmail"],
		        'cust_tel' => $_POST['guestTel'],
		        'check_in' => $_POST['guestCheckin'],
		        'stays' => $_POST['guestDays'],
		        'room_type' => $_POST['guestRoomType'],
		        'rooms' => $_POST['guestRooms']
		    )
		));
	}

	$_SESSION['status'] = $charge['status'];
	$_SESSION['guestEmail'] = $_POST['guestEmail'];
	$_SESSION['guestName'] = $_POST['guestName'];
	$_SESSION['guestTel'] = $_POST['guestTel'];
	$_SESSION['guestCheckin'] = $_POST['guestCheckin'];
	$_SESSION['guestCheckout'] = $_POST['guestCheckout'];
	$_SESSION['guestDays'] = $_POST['guestDays'];
	$_SESSION['guestRoomTypeString'] = $_POST['guestRoomTypeString'];
	$_SESSION['guestRoomType'] = $_POST['guestRoomType'];
	$_SESSION['guestRooms'] = $_POST['guestRooms'];
	$_SESSION['lang'] = $_POST['lang'];
	$_SESSION['valid'] = 'true';
	$_SESSION['guestRemark'] = $_POST['guestRemark'];
	$_SESSION['guestTotal'] = $_POST['guestTotal'];
  $_SESSION['id'] = $id;

	// print('<pre>');
	// print_r($charge);
	// print('</pre>');
	header("Location:".$charge['authorize_uri']); 
    exit();
?>	
	<div class='w-100 flex flex-column ba br3 b--gray ma2 pa2'>
      <div class='f3'><?
        if($charge['status'] == 'successful'){
          if($_POST['lang'] === 'TH'){
            print("<div class='f3 fw1'>การจองสำเร็จ, ระบบจะส่งข้อมูลยืนยันการจองไปยังอีเมล ".$_POST['guestEmail']." โดยอัตโนมัติ</div>
            <div class='f5 gray'>หากไม่ได้รับอีเมลกรุณาติดต่อ <a href='mailto:contact@sinkiathotel.com?cc=sinkiatfront@gmail.com&bcc=reservesinkiat@gmail.com&subject=Inquiryสอบถามข้อมูล'>contact@sinkiathotel.com</a></div>");
          }else{
            print("<div class='f3 fw1'>Booking Success, the system will send confirmation email to ".$_POST['guestEmail']."</div>
            <div class='f5 gray'>If email not received please contact: <a href='mailto:contact@sinkiathotel.com?cc=sinkiatfront@gmail.com&bcc=reservesinkiat@gmail.com&subject=Inquiryสอบถามข้อมูล'>contact@sinkiathotel.com</a> for more information</div>");
          }
        }else if($charge['status'] == 'pending'){
          if($_POST['lang'] === 'TH'){
            print("<div class='f3 fw1'>รอตรวจสอบการชำระเงิน กรุณาดำเนินการชำระเงิน หลังจากเจ้าหน้าที่ตรวจสอบการชำระเงินแล้วจะส่งอีเมลแจ้งไปที่ ".$_POST['guestEmail']." โดยอัตโนมัติภายใน 24 ชั่วโมง</div>
            <div class='f5 gray'>หากไม่ได้รับอีเมลกรุณาติดต่อ <a href='mailto:contact@sinkiathotel.com?cc=sinkiatfront@gmail.com&bcc=reservesinkiat@gmail.com&subject=Inquiryสอบถามข้อมูล'>contact@sinkiathotel.com</a></div>");
          }else{
            print("<div class='f3 fw1'>Payment Confirmation Pending, please proceed with payment, after the payment went through the system will send confirmation email to ".$_POST['guestEmail']." within 24 hours period.</div>
            <div class='f5 gray'>If email not received please contact: <a href='mailto:contact@sinkiathotel.com?cc=sinkiatfront@gmail.com&bcc=reservesinkiat@gmail.com&subject=Inquiryสอบถามข้อมูล'>contact@sinkiathotel.com</a> for more information</div>");
          }
        }else{
          if($_POST['lang'] === 'TH'){
            print("<div class='f3 fw1'>การจองไม่สำเร็จ</div>
            <div class='f5 gray'>กรุณาติดต่อ <a href='mailto:contact@sinkiathotel.com?cc=sinkiatfront@gmail.com&bcc=reservesinkiat@gmail.com&subject=Inquiryสอบถามข้อมูล'>contact@sinkiathotel.com</a> </div>");
          }else{
            print("<div class='f3 fw1'>Booking Failure</div>
            <div class='f5 gray'>Please contact: <a href='mailto:contact@sinkiathotel.com?cc=sinkiatfront@gmail.com&bcc=reservesinkiat@gmail.com&subject=Inquiryสอบถามข้อมูล'>contact@sinkiathotel.com</a> for more information</div>");
          } 
        }
      ?></div>
    </div>
    <div class='w-100 flex flex-column ba br3 b--gray ma2 pa2'>
      <div class='f3'><? if($_POST['lang'] === 'TH'){
          echo "ชื่อ: ".$_POST['guestName'];
        }else{
          echo "name: ".$_POST['guestName'];
        } ?>
      </div>
      <div class='f3'><? if($_POST['lang'] === 'TH'){
          echo "อีเมล: ".$_POST['guestEmail'];
        }else{
          echo "email: ".$_POST['guestEmail'];
        } ?>
      </div>
      <div class='f3'><? if($_POST['lang'] === 'TH'){
          echo "เบอร์โทรศัพท์: ".$_POST['guestTel'];
        }else{
          echo "tel: ".$_POST['guestTel'];
        } ?>
      </div>
      <div class='f3'><? if($_POST['lang'] === 'TH'){
          echo "หมายเหตุ: ".$_POST['guestRemark'];
        }else{
          echo "remark: ".$_POST['guestRemark'];
        } ?>
      </div>
      <div class='f3'><? if($_POST['lang'] === 'TH'){
          echo "จำนวนห้องพัก: ".$_POST['guestRooms'];
        }else{
          echo "rooms: ".$_POST['guestRooms'];
        } ?>
      </div>
      <div class='f3'><? if($_POST['lang'] === 'TH'){
          echo "เช็คอิน: ".$_POST['guestCheckin'];
        }else{
          echo "checkin: ".$_POST['guestCheckin'];
        } ?>
      </div>
      <div class='f3'><? if($_POST['lang'] === 'TH'){
          echo "เช็คเอ้าท์: ".$_POST['guestCheckout'];
        }else{
          echo "checkout: ".$_POST['guestCheckout'];
        } ?>
      </div>
      <div class='f3'><? if($_POST['lang'] === 'TH'){
          echo "จำนวนพัน: ".$_POST['guestDays'];
        }else{
          echo "days: ".$_POST['guestDays'];
        } ?>
      </div>
      <div class='f3'><? if($_POST['lang'] === 'TH'){
          echo "ชนิด: ".$_POST['guestRoomTypeString']."(".$_POST['guestRoomType'].")";
        }else{
          echo "type: ".$_POST['guestRoomTypeString']."(".$_POST['guestRoomType'].")";
        } ?>
      </div>
      <div class='f3'><? if($_POST['lang'] === 'TH'){
          echo "รวมเงิน: ".$_POST['guestTotal'];
        }else{
          echo "total: ".$_POST['guestTotal'];
        } ?>
      </div>
    </div>
    <div class='ma2'>
      <a class='no-underline bg-yellow b--yellow black br2 ma2 pa2' href='https://www.sinkiathotel.com' alt='sinkiathotel.com'>
        <? if($_POST['lang'] === 'TH'){
          echo "ย้อนกลับ";
        }else{
          echo "Go Back";
        } ?></a>
    </div>
</div>
</body>
</html>