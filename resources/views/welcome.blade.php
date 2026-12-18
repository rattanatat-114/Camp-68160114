<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แนะนำตัวเอง</title>
    <style>
        /* ตั้งค่าพื้นฐานของหน้าเว็บ */
        body {
            font-family: sans-serif;
            background-color: #f4f4f4; /* พื้นหลังสีเทาอ่อน */
            color: #111111;            /* ตัวหนังสือสีดำ */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        /* กรอบหลักของการ์ดแนะนำตัว */
        .profile-card {
            background-color: #ffffff; /* พื้นหลังการ์ดสีขาว */
            border: 2px solid #000000; /* กรอบเส้นทึบสีดำ */
            width: 320px;
            padding: 30px;
            text-align: center;
        }

        /* กรอบสำหรับรูปภาพ */
        .profile-img {
            width: 150px;
            height: 150px;
            object-fit: cover;         /* จัดรูปให้เต็มกรอบโดยไม่เบี้ยว */
            border: 2px solid #000000; /* กรอบรูปสีดำ */
            border-radius: 50%;        /* ทำให้รูปเป็นวงกลม (ลบออกได้ถ้าอยากได้สี่เหลี่ยม) */
            margin-bottom: 20px;
        }

        /* ส่วนหัวข้อชื่อ */
        h1 {
            font-size: 24px;
            margin: 0 0 15px 0;
            border-bottom: 1px solid #000000; /* เส้นคั่นใต้ชื่อ */
            padding-bottom: 10px;
        }

        /* ส่วนรายละเอียด */
        .info p {
            font-size: 16px;
            margin: 8px 0;
            text-align: left;          /* จัดข้อความชิดซ้ายให้อ่านง่าย */
        }

        .bio {
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px dashed #000000; /* เส้นประคั่นส่วนแนะนำตัว */
            font-size: 14px;
            line-height: 1.5;
            text-align: left;
        }
    </style>
</head>
<body>

    <div class="profile-card">
        <img src="{{ asset('myImage.jpg') }}" alt="รูปโปรไฟล์ของฉัน" class="profile-img">
        <h1>นาย รัตนทัต สุขสิน</h1>

        <div class="info">
            <p><strong>ชื่อเล่น:</strong> ม่อน</p>
            <p><strong>อายุ:</strong> 20 ปี</p>
            <p><strong>คณะ:</strong> คณะวิทยาการสารสนเทศ</p>
            <p><strong>สาขา:</strong> สาขาวิศวกรรมซอฟต์แวร์</p>
            <p><strong>รหัสนิสิต:</strong> 68160114</p>
        </div>

        <div class="bio">
            <p><strong>เกี่ยวกับฉัน:</strong> สวัสดีครับ ผมนาย รัตนทัต สุขสิน. ตอนนี้กำลังศึกษาอยู่ใน มหาวิทยาลัยบูรพา คณะวิทยาการสารสนเทศ สาขาวิศวกรรมซอฟต์แวร์. ปกติชอบเล่นเกมเป็นหลัก
                แต่ช่วงนี้ลองซื้อหนังสือมาอ่านบ้าง(ไม่ใช่หนังสือการ์ตูน) คิดว่าตัวเองไม่เก่งเท่าไหร่ แต่ถ้ามีงานก็จะพยายามทำอย่างเต็มที่แน่นอน</p>
        </div>
    </div>

</body>
</html>
