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
<? 
  session_start();
  
   if($_SESSION['status'] == 'pending'){

    //Mailing
    $to = $_SESSION['guestEmail'].",reservesinkiat@gmail.com";
    // $to = "reservesinkiat@gmail.com";
    $subject = "Booking Information: ".$_SESSION['status'];

    if($_SESSION['lang'] === 'TH'){
          $message = "
          <html lang='en'>
            <title>Booking Information</title>
            <meta name='viewport' content='width=device-width, initial-scale=1'>
            <link rel='stylesheet' href='https://unpkg.com/tachyons/css/tachyons.min.css'>
            <body>
            <head>
              <title>ข้อมูลการจอง: ".$_SESSION['status']."</title>
            </head>
            <body>
              <p>***อีเมลฉบับนี้ถูกส่งอัตโนมัติจากระบบ.***</p>
              <div class='f3 fw2'>โรงแรมสินเกียรติธานี</div>
              <div class='f4 fw2'>ข้อมูลการจอง</div>
              <div class='flex flex-column ba br3 b--gray ma2'>
                <p>หมายเลขการจอง: ".$_SESSION['id']."</p>
                <p>ชื่อผู้เข้าพัก: ".$_SESSION['guestName']."</p>
                <p>โทร: ".$_SESSION['guestTel']."</p>
                <p>อีเมล: ".$_SESSION['guestEmail']."</p>
                <p>เช็คอิน: ".$_SESSION['guestCheckin']."</p>
                <p>เช็คเอ้าท์: ".$_SESSION['guestCheckout']."</p>
                <p>จำนวนวัน: ".$_SESSION['guestDays']."</p>
                <p>ชนิดห้อง: ".$_SESSION['guestRoomTypeString']."(".$_SESSION['guestRoomType'].")</p>
                <p>จำนวนห้อง: ".$_SESSION['guestRooms']."</p>
              </div>
              <div>
                <p>สถานะการจอง: รอยืนยันการชำระเงิน</p>
              </div>
              <p>กรุณาดำเนินการชำระเงินตามวิธีการที่เลือกไว้ภายในระยะเวลาที่กำหนด</p>
              <p>หากมีข้อสงสัย สามารถสอบถามข้อมูลเพิ่มเติมได้ที่ contact@sinkiathotel.com</p>
              <img class='tc' src='https://www.sinkiathotel.com/payment/logo.png' alt='logo' width='100px' />
              <a href='https://www.sinkiathotel.com' alt='website'>www.sinkiathotel.com</a>
              <a href='https://www.google.co.th/search?sxsrf=ALeKk007fRbcgdjoEjP9KEXQ3NMjyvd-Cg%3A1594474751220&source=hp&ei=_8AJX_2XC5ndrQGyy7nYCQ&q=sinkiat+thani+hotel&oq=sinkiat+thani+hotel&gs_lcp=CgZwc3ktYWIQAzIFCAAQywEyBAgAEB46BwgjEOoCECc6BAgjECc6AggAOgQIABAEOgYIABAEEB46CggAEAUQBBAKEB46CAgAEAUQBBAeOgYIABAKEB46BggAEAUQHlDyAViLGmDoG2gAcAB4AIABmwGIAdsQkgEEOC4xMpgBAKABAaoBB2d3cy13aXqwAQo&sclient=psy-ab&ved=0ahUKEwi9k5epqcXqAhWZbisKHbJlDpsQ4dUDCAo&uact=5#' alt='map'>ตรวจสอบการเดินทาง</a>
            </body>
          </html>";
        }else{
          $message = "
          <html lang='en'>
            <title>Booking Information</title>
            <meta name='viewport' content='width=device-width, initial-scale=1'>
            <link rel='stylesheet' href='https://unpkg.com/tachyons/css/tachyons.min.css'>
            <body>
            <head>
              <title>Booking Information: ".$_SESSION['status']."</title>
            </head>
            <body>
              <p>***This message is automatic email response from the system.***</p>
              <div class='f3 fw2'>Sinkiat Thani Hotel</div>
              <div class='f4 fw2'>Booking Information</div>
              <div class='flex flex-column ba br3 b--gray ma2'>
                <p>Reservation ID: ".$_SESSION['id']."</p>
                <p>Guest Name: ".$_SESSION['guestName']."</p>
                <p>Tel: ".$_SESSION['guestTel']."</p>
                <p>Email: ".$_SESSION['guestEmail']."</p>
                <p>Check-In: ".$_SESSION['guestCheckin']."</p>
                <p>Check-Out: ".$_SESSION['guestCheckout']."</p>
                <p>stay(s): ".$_SESSION['guestDays']."</p>
                <p>Room Type: ".$_SESSION['guestRoomTypeString']."(".$_SESSION['guestRoomType'].")</p>
                <p>Room(s): ".$_SESSION['guestRooms']."</p>
              </div>
              <div>
                <p>Booking Status: ".$_SESSION['status']."</p>
              </div>
              <p>Please proceed with the payment within time period.</p>
              <p>For more information please email us at: contact@sinkiathotel.com</p>
              <img class='tc' src='https://www.sinkiathotel.com/payment/logo.png' alt='logo' width='100px' />
              <a href='https://www.sinkiathotel.com' alt='website'>www.sinkiathotel.com</a>
              <a href='https://www.google.co.th/search?sxsrf=ALeKk007fRbcgdjoEjP9KEXQ3NMjyvd-Cg%3A1594474751220&source=hp&ei=_8AJX_2XC5ndrQGyy7nYCQ&q=sinkiat+thani+hotel&oq=sinkiat+thani+hotel&gs_lcp=CgZwc3ktYWIQAzIFCAAQywEyBAgAEB46BwgjEOoCECc6BAgjECc6AggAOgQIABAEOgYIABAEEB46CggAEAUQBBAKEB46CAgAEAUQBBAeOgYIABAKEB46BggAEAUQHlDyAViLGmDoG2gAcAB4AIABmwGIAdsQkgEEOC4xMpgBAKABAaoBB2d3cy13aXqwAQo&sclient=psy-ab&ved=0ahUKEwi9k5epqcXqAhWZbisKHbJlDpsQ4dUDCAo&uact=5#' alt='map'>How to get here</a>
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

    mail($to,$subject,$message,$headers);

  }else if($_SESSION['status'] == 'successful'){

    //Mailing
        $to = $_SESSION['guestEmail'].",buumu8@gmail.com";
        // $to = "reservesinkiat@gmail.com";
        $subject = "Booking Confirmation: ".$_SESSION['status'];

        if($_SESSION['lang'] === 'TH'){
            $message = "
            <html lang='en'>
              <title>Booking Confirmation</title>
              <meta name='viewport' content='width=device-width, initial-scale=1'>
              <link rel='stylesheet' href='https://unpkg.com/tachyons/css/tachyons.min.css'>
              <body>
              <head>
                <title>ยืนยันข้อมูลการจอง: ".$_SESSION['status']."</title>
              </head>
              <body>
                <p>***อีเมลฉบับนี้ถูกส่งอัตโนมัติจากระบบ.***</p>
                <div class='f3 fw2'>โรงแรมสินเกียรติธานี</div>
                <div class='f4 fw2'>ยืนยันข้อมูลการจอง</div>
                <div class='flex flex-column ba br3 b--gray ma2'>
                  <p>ชื่อผู้เข้าพัก: ".$_SESSION['guestName']."</p>
                  <p>โทร: ".$_SESSION['guestTel']."</p>
                  <p>อีเมล: ".$_SESSION['guestEmail']."</p>
                  <p>เช็คอิน: ".$_SESSION['guestCheckin']."</p>
                  <p>เช็คเอ้าท์: ".$_SESSION['guestCheckout']."</p>
                  <p>จำนวนวัน: ".$_SESSION['guestDays']."</p>
                  <p>ชนิดห้อง: ".$_SESSION['guestRoomTypeString']."(".$_SESSION['guestRoomType'].")</p>
                  <p>จำนวนห้อง: ".$_SESSION['guestRooms']."</p>
                </div>
                <div>
                  <p>สถานะการจอง: สำเร็จ</p>
                </div>
                <p>ขอขอบคุณที่ใช้บริการ</p>
                <p>สามารถสอบถามข้อมูลเพิ่มเติมได้ที่ contact@sinkiathotel.com</p>
                <img class='tc' src='https://www.sinkiathotel.com/payment/logo.png' alt='logo' width='100px' />
                <a href='https://www.sinkiathotel.com' alt='website'>www.sinkiathotel.com</a>
                <a href='https://www.google.co.th/search?sxsrf=ALeKk007fRbcgdjoEjP9KEXQ3NMjyvd-Cg%3A1594474751220&source=hp&ei=_8AJX_2XC5ndrQGyy7nYCQ&q=sinkiat+thani+hotel&oq=sinkiat+thani+hotel&gs_lcp=CgZwc3ktYWIQAzIFCAAQywEyBAgAEB46BwgjEOoCECc6BAgjECc6AggAOgQIABAEOgYIABAEEB46CggAEAUQBBAKEB46CAgAEAUQBBAeOgYIABAKEB46BggAEAUQHlDyAViLGmDoG2gAcAB4AIABmwGIAdsQkgEEOC4xMpgBAKABAaoBB2d3cy13aXqwAQo&sclient=psy-ab&ved=0ahUKEwi9k5epqcXqAhWZbisKHbJlDpsQ4dUDCAo&uact=5#' alt='map'>ตรวจสอบการเดินทาง</a>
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
                <title>Booking Confirmation: ".$_SESSION['status']."</title>
              </head>
              <body>
                <p>***This message is automatic email response from the system.***</p>
                <div class='f3 fw2'>Sinkiat Thani Hotel</div>
                <div class='f4 fw2'>Booking Confirmation</div>
                <div class='flex flex-column ba br3 b--gray ma2'>
                  <p>Guest Name: ".$_SESSION['guestName']."</p>
                  <p>Tel: ".$_SESSION['guestTel']."</p>
                  <p>Email: ".$_SESSION['guestEmail']."</p>
                  <p>Check-In: ".$_SESSION['guestCheckin']."</p>
                  <p>Check-Out: ".$_SESSION['guestCheckout']."</p>
                  <p>stay(s): ".$_SESSION['guestDays']."</p>
                  <p>Room Type: ".$_SESSION['guestRoomTypeString']."(".$_SESSION['guestRoomType'].")</p>
                  <p>Room(s): ".$_SESSION['guestRooms']."</p>
                </div>
                <div>
                  <p>Booking Status: ".$_SESSION['status']."</p>
                </div>
                <p>Thank you very much and look forward to welcome you.</p>
                <p>For more information please email us at: contact@sinkiathotel.com</p>
                <img class='tc' src='https://www.sinkiathotel.com/payment/logo.png' alt='logo' width='100px' />
                <a href='https://www.sinkiathotel.com' alt='website'>www.sinkiathotel.com</a>
                <a href='https://www.google.co.th/search?sxsrf=ALeKk007fRbcgdjoEjP9KEXQ3NMjyvd-Cg%3A1594474751220&source=hp&ei=_8AJX_2XC5ndrQGyy7nYCQ&q=sinkiat+thani+hotel&oq=sinkiat+thani+hotel&gs_lcp=CgZwc3ktYWIQAzIFCAAQywEyBAgAEB46BwgjEOoCECc6BAgjECc6AggAOgQIABAEOgYIABAEEB46CggAEAUQBBAKEB46CAgAEAUQBBAeOgYIABAKEB46BggAEAUQHlDyAViLGmDoG2gAcAB4AIABmwGIAdsQkgEEOC4xMpgBAKABAaoBB2d3cy13aXqwAQo&sclient=psy-ab&ved=0ahUKEwi9k5epqcXqAhWZbisKHbJlDpsQ4dUDCAo&uact=5#' alt='map'>How to get here</a>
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

      mail($to,$subject,$message,$headers);
    }

?>
    <div class='w-100 flex flex-column ba br3 b--gray ma2 pa2'>
      <div class='f3'><?
        if($_SESSION['status'] == 'successful'){
          if($_SESSION['lang'] === 'TH'){
            print("<div class='f3 fw1'>การจองสำเร็จ, ระบบจะส่งข้อมูลยืนยันการจองไปยังอีเมล ".$_SESSION['guestEmail']." โดยอัตโนมัติ</div>
            <div class='f5 gray'>หากไม่ได้รับอีเมลกรุณาติดต่อ <a href='mailto:contact@sinkiathotel.com?cc=sinkiatfront@gmail.com&bcc=reservesinkiat@gmail.com&subject=Inquiryสอบถามข้อมูล'>contact@sinkiathotel.com</a></div>");
          }else{
            print("<div class='f3 fw1'>Booking Success, the system will send confirmation email to ".$_SESSION['guestEmail']."</div>
            <div class='f5 gray'>If email not received please contact: <a href='mailto:contact@sinkiathotel.com?cc=sinkiatfront@gmail.com&bcc=reservesinkiat@gmail.com&subject=Inquiryสอบถามข้อมูล'>contact@sinkiathotel.com</a> for more information</div>");
          }
        }else if($_SESSION['status'] == 'pending'){
          if($_SESSION['lang'] === 'TH'){
            print("<div class='f3 fw1'>รอตรวจสอบการชำระเงิน กรุณาดำเนินการชำระเงิน หลังจากเจ้าหน้าที่ตรวจสอบการชำระเงินแล้วจะส่งอีเมลแจ้งไปที่ ".$_SESSION['guestEmail']." โดยอัตโนมัติภายใน 24 ชั่วโมง</div>
            <div class='f5 gray'>หากไม่ได้รับอีเมลกรุณาติดต่อ <a href='mailto:contact@sinkiathotel.com?cc=sinkiatfront@gmail.com&bcc=reservesinkiat@gmail.com&subject=Inquiryสอบถามข้อมูล'>contact@sinkiathotel.com</a></div>");
          }else{
            print("<div class='f3 fw1'>Payment Confirmation Pending, please proceed with payment, after the payment went through the system will send confirmation email to ".$_SESSION['guestEmail']." within 24 hours period.</div>
            <div class='f5 gray'>If email not received please contact: <a href='mailto:contact@sinkiathotel.com?cc=sinkiatfront@gmail.com&bcc=reservesinkiat@gmail.com&subject=Inquiryสอบถามข้อมูล'>contact@sinkiathotel.com</a> for more information</div>");
          }
        }else{
          if($_SESSION['lang'] === 'TH'){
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
      <div class='f3'><? if($_SESSION['lang'] === 'TH'){
          echo "ชื่อ: ".$_SESSION['guestName'];
        }else{
          echo "name: ".$_SESSION['guestName'];
        } ?>
      </div>
      <div class='f3'><? if($_SESSION['lang'] === 'TH'){
          echo "อีเมล: ".$_SESSION['guestEmail'];
        }else{
          echo "email: ".$_SESSION['guestEmail'];
        } ?>
      </div>
      <div class='f3'><? if($_SESSION['lang'] === 'TH'){
          echo "เบอร์โทรศัพท์: ".$_SESSION['guestTel'];
        }else{
          echo "tel: ".$_SESSION['guestTel'];
        } ?>
      </div>
      <div class='f3'><? if($_SESSION['lang'] === 'TH'){
          echo "หมายเหตุ: ".$_SESSION['guestRemark'];
        }else{
          echo "remark: ".$_SESSION['guestRemark'];
        } ?>
      </div>
      <div class='f3'><? if($_SESSION['lang'] === 'TH'){
          echo "จำนวนห้องพัก: ".$_SESSION['guestRooms'];
        }else{
          echo "rooms: ".$_SESSION['guestRooms'];
        } ?>
      </div>
      <div class='f3'><? if($_SESSION['lang'] === 'TH'){
          echo "เช็คอิน: ".$_SESSION['guestCheckin'];
        }else{
          echo "checkin: ".$_SESSION['guestCheckin'];
        } ?>
      </div>
      <div class='f3'><? if($_SESSION['lang'] === 'TH'){
          echo "เช็คเอ้าท์: ".$_SESSION['guestCheckout'];
        }else{
          echo "checkout: ".$_SESSION['guestCheckout'];
        } ?>
      </div>
      <div class='f3'><? if($_SESSION['lang'] === 'TH'){
          echo "จำนวนพัน: ".$_SESSION['guestDays'];
        }else{
          echo "days: ".$_SESSION['guestDays'];
        } ?>
      </div>
      <div class='f3'><? if($_SESSION['lang'] === 'TH'){
          echo "ชนิด: ".$_SESSION['guestRoomTypeString']."(".$_SESSION['guestRoomType'].")";
        }else{
          echo "type: ".$_SESSION['guestRoomTypeString']."(".$_SESSION['guestRoomType'].")";
        } ?>
      </div>
      <div class='f3'><? if($_SESSION['lang'] === 'TH'){
          echo "รวมเงิน: ".$_SESSION['guestTotal'];
        }else{
          echo "total: ".$_SESSION['guestTotal'];
        } ?>
      </div>
    </div>
    <div class='ma2'>
      <a class='no-underline bg-yellow b--yellow black br2 ma2 pa2' href='https://www.sinkiathotel.com' alt='sinkiathotel.com'>
        <? if($_SESSION['lang'] === 'TH'){
          echo "ย้อนกลับ";
        }else{
          echo "Go Back";
        } ?></a>
    </div>
    </div>
    <?
      // remove all session variables
      session_unset();

      // destroy the session
      session_destroy();  
      
    ?>
  </body>
  </html>