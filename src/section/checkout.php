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
  		<img class='tc' src='https://www.sinkiathotel.com/logo_checkout.png' alt='logo' width='100px' />
  	</div>

<?php
	require_once dirname(__FILE__).'/omise-php/lib/Omise.php';
	define('OMISE_API_VERSION', '2019-05-29');
	define('OMISE_PUBLIC_KEY', 'pkey_test_5keii1ocfydoxpq8u6n');
	define('OMISE_SECRET_KEY', 'skey_test_5keii1ocq6orqn0lhk8');

	$account = OmiseAccount::retrieve();

	$charge = OmiseCharge::create(array(
	  'amount' => $_POST['guestTotal'] * 100,
	  'currency' => 'thb',
	  'card' => $_POST["omiseToken"],
	  'description' =>  $_POST["name"]."_".$_POST["email"]."_".$_POST["type"]."_".$_POST["guestCheckin"]."_".$_POST["days"],
	  'return_uri' => 'https://www.sinkiathotel.com/complete.php'
	  
	));

	if($charge['status'] == 'successful'){

		//Mailing
		$to = $_POST['guestEmail'].",reservesinkiat@gmail.com";
		// $to = "reservesinkiat@gmail.com";
		$subject = "Booking Confirmation: ".$charge['status'];

		if($_POST['lang'] === 'TH'){
				$message = "
				<html lang='en'>
				  <title>Booking Confirmation</title>
				  <meta name='viewport' content='width=device-width, initial-scale=1'>
				  <link rel='stylesheet' href='https://unpkg.com/tachyons/css/tachyons.min.css'>
				  <body>
					<head>
						<title>ยืนยันข้อมูลการจอง: ".$charge['status']."</title>
					</head>
					<body>
						<p>***อีเมลฉบับนี้ถูกส่งอัตโนมัติจากระบบ.***</p>
						<div class='f3 fw2'>โรงแรมสินเกียรติธานี</div>
						<div class='f4 fw2'>ยืนยันข้อมูลการจอง</div>
						<div class='flex flex-column ba br3 b--gray ma2'>
							<p>ชื่อผู้เข้าพัก: ".$_POST['guestName']."</p>
							<p>โทร: ".$_POST['guestTel']."</p>
							<p>อีเมล: ".$_POST['guestEmail']."</p>
							<p>เช็คอิน: ".$_POST['guestCheckin']."</p>
							<p>เช็คเอ้าท์: ".$_POST['guestCheckout']."</p>
							<p>จำนวนวัน: ".$_POST['guestDays']."</p>
							<p>ชนิดห้อง: ".$_POST['guestRoomTypeString']."(".$_POST['guestRoomType'].")</p>
							<p>จำนวนห้อง: ".$_POST['guestRooms']."</p>
						</div>
						<div>
							<p>สถานะการจอง: สำเร็จ</p>
						</div>
						<p>ขอขอบคุณที่ใช้บริการ</p>
						<p>สามารถสอบถามข้อมูลเพิ่มเติมได้ที่ contact@sinkiathotel.com</p>
						<img class='tc' src='https://www.sinkiathotel.com/logo_checkout.png' alt='logo' width='100px' />
					</body>
				</html>";
			}else{
				$message = "
				<html lang='en'>
				  <title>Booking Confirmation</title>
				  <meta name='viewport' content='width=device-width, initial-scale=1'>
				  <link rel='stylesheet' href='https://unpkg.com/tachyons/css/tachyons.min.css'>
				  <body>
					<head>
						<title>Booking Confirmation: ".$charge['status']."</title>
					</head>
					<body>
						<p>***This message is automatic email response from the system.***</p>
						<div class='f3 fw2'>Sinkiat Thani Hotel</div>
						<div class='f4 fw2'>Booking Confirmation</div>
						<div class='flex flex-column ba br3 b--gray ma2'>
							<p>Guest Name: ".$_POST['guestName']."</p>
							<p>Tel: ".$_POST['guestTel']."</p>
							<p>Email: ".$_POST['guestEmail']."</p>
							<p>Check-In: ".$_POST['guestCheckin']."</p>
							<p>Check-Out: ".$_POST['guestCheckout']."</p>
							<p>stay(s): ".$_POST['guestDays']."</p>
							<p>Room Type: ".$_POST['guestRoomTypeString']."(".$_POST['guestRoomType'].")</p>
							<p>Room(s): ".$_POST['guestRooms']."</p>
						</div>
						<div>
							<p>Booking Status: ".$charge['status']."</p>
						</div>
						<p>Thank you very much and look forward to welcome you.</p>
						<p>For more information please email us at: contact@sinkiathotel.com</p>
						<img class='tc' src='https://www.sinkiathotel.com/logo_checkout.png' alt='logo' width='100px' />
					</body>
				</html>";
			}

	// Always set content-type when sending HTML email
	$headers = "MIME-Version: 1.0" . "\r\n";
	$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

	// More headers
	$headers .= 'From: <noreply@sinkiathotel.com>' . "\r\n";
	// $headers .= 'Cc: contact@sinkiathotel.com' . "\r\n";
	$headers .= 'Reply-To: contact@sinkiathotel.com' . "\r\n" .

	mail($to,'TEST'.$subject,$message,$headers);
}

?>	
	<div class='w-100 flex flex-column ba br3 b--gray ma2 pa2'>
		<div class='f3'><?
			if($charge['status'] == 'successful'){
				if($_POST['lang'] === 'TH'){
					print("<div class='f3 fw1'>TEST การจองสำเร็จ, ระบบจะส่งข้อมูลยืนยันการจองไปยังอีเมล ".$_POST['guestEmail']." โดยอัตโนมัติ</div>
					<div class='f5 gray'>หากไม่ได้รับอีเมลกรุณาติดต่อ <a href='mailto:contact@sinkiathotel.com'>contact@sinkiathotel.com</a></div>");
				}else{
					print("<div class='f3 fw1'>TEST Booking Success, the system will send confirmation email to ".$_POST['guestEmail']."</div>
					<div class='f5 gray'>If email not received please contact: <a href='mailto:contact@sinkiathotel.com'>contact@sinkiathotel.com</a> for more information</div>");
				}
			}else{
				if($_POST['lang'] === 'TH'){
					print("<div class='f3 fw1'>การจองไม่สำเร็จ</div>
					<div class='f5 gray'>กรุณาติดต่อ <a href='mailto:contact@sinkiathotel.com'>contact@sinkiathotel.com</a> </div>");
				}else{
					print("<div class='f3 fw1'>Booking Failure</div>
					<div class='f5 gray'>Please contact: <a href='mailto:contact@sinkiathotel.com'>contact@sinkiathotel.com</a> for more information</div>");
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
		<a class='no-underline bg-yellow b--yellow black br2 ma2 pa2' href='https://test.sinkiathotel.com' alt='sinkiathotel.com'>
			<? if($_POST['lang'] === 'TH'){
				echo "ย้อนกลับ";
			}else{
				echo "Go Back";
			} ?></a>
	</div>
</div>
</body>
</html>