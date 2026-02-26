<?php
// ตั้งค่าสำหรับ Gmail
$smtp_server = "ssl://smtp.gmail.com";
$port = 465;
$username = "bigckung064@gmail.com"; // *** ตรวจสอบว่าใส่ Gmail ของคุณถูกต้อง ***
$password = "tskfvmuwwtyqigcf";   // *** พิมพ์ติดกัน 16 ตัว ***
$receiver = "bigckun13@gmail.com"; // อีเมลปลายทาง

$fp = fsockopen($smtp_server, $port, $errno, $errstr, 10);

if (!$fp) {
    echo "เชื่อมต่อ Gmail ไม่สำเร็จ: $errstr ($errno)";
} else {
    echo "Connected to Gmail SMTP!<br>";
    echo "Banner: " . fgets($fp) . "<br>"; // 220

    // 1. ส่ง EHLO และอ่าน Response ทั้งหมด
    fwrite($fp, "HELO localhost\r\n");
    while($line = fgets($fp)) {
        echo "Server: $line<br>"; 
        // ถ้าบรรทัดไหนขึ้นต้นด้วย "250 " (เลข 250 ตามด้วยช่องว่าง) แสดงว่าจบรายการ Response แล้ว
        if (substr($line, 3, 1) == " ") break; 
    }

    // 2. AUTH LOGIN
    fwrite($fp, "AUTH LOGIN\r\n");
    echo "Auth Request: " . fgets($fp) . "<br>"; // 334 VXNlcm5hbWU6 (Username?)

    fwrite($fp, base64_encode($username) . "\r\n");
    echo "User Send: " . fgets($fp) . "<br>"; // 334 UGFzc3dvcmQ6 (Password?)

    fwrite($fp, base64_encode($password) . "\r\n");
    $login_res = fgets($fp);
    echo "<b>Login Status: $login_res</b><br>";

    if (strpos($login_res, '235') === 0) {
        echo "<span style='color:green'>Login Successful! Sending Mail...</span><br>";

        // 3. MAIL FROM / RCPT TO
        fwrite($fp, "MAIL FROM:<$username>\r\n");
        fgets($fp);
        fwrite($fp, "RCPT TO:<$receiver>\r\n");
        fgets($fp);

        // 4. DATA
        fwrite($fp, "DATA\r\n");
        fgets($fp);
        
        $msg = "Subject: Real Email from Docker Lab\r\n";
        $msg .= "To: $receiver\r\n";
        $msg .= "From: $username\r\n";
        $msg .= "\r\n";
        $msg .= "นี้บิ๊กกี้เอง ลองเทสเฉยๆ เผื่อเอาไว้สอบพรุ่งนี้55555\r\n";
        $msg .= "\r\n.\r\n";
        
        fwrite($fp, $msg);
        echo "<b>Result:</b> " . fgets($fp); // ควรได้ 250 OK
    } else {
        echo "<span style='color:red'>Login Failed! ตรวจสอบ Email และ App Password อีกครั้ง</span>";
    }

    fwrite($fp, "QUIT\r\n");
    fclose($fp);
}
?>