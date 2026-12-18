<!DOCTYPE html>
<html>

<head>
    <title>Workshop #HTML-FORM</title>
 {{-- <link rel="stylesheet" href="assets/mystyle.css"/> --}}
</head>

<body>
    <h1>Workshop #HTML-FORM</h1>
 <link rel="stylesheet" href="assets/mystyle.css"/>

    <form>
        <table class="Table">
            <tr>
                <td class="col">
                    ชื่อ
                </td>

                <td>
                    <input type="text"name="frame" />
                </td>
            </tr>

            <tr>
                <td>
                    สกุล
                </td>
                <td>
                    <input type="text" name="frame" />
                </td>
            </tr>

            <tr>
                <td class="col">
                    วัน/เดือน/ปี
                </td>
                <td>
                    <input type="date" name="date" />
                </td>
            </tr>

            <tr>
                <td>
                    อายุ
                </td>
                <td>
                    <input type="number" name="number" />
                </td>
            </tr>

            <tr>
                <td>
                    รูป
                </td>
                <td>
                    <input type="file" name="file" />
                </td>
            </tr>

            <tr>
                <td>
                    ที่อยู่
                </td>
                <td>
                    <textarea rows="5" cols="30"></textarea>
                </td>
            </tr>

            <tr>
                <td>
                    สีที่ชอบ
                </td>
                <td>
                    <select>
                        <option value="สีแดง">สีแดง</option>
                        <option value="สีเขียว">สีเขียว</option>
                        <option value="สีน้ำเงิน">สีน้ำเงิน</option>
                        <option value="สีเหลือง">สีเหลือง</option>
                    </select>
                </td>
            </tr>

            <tr>
                <td>
                    แนวเพลงที่ชอบ
                </td>
                <td>
                    <input type="radio" id="ลูกทุ่ง" name="แนวเพลงที่ชอบ" value="ลูกทุ่ง">
                    <label for="html">ลูกทุ่ง</label>
                    <input type="radio" id="ร็อก" name="แนวเพลงที่ชอบ" value="ร็อก">
                    <label for="css">ร็อก</label>
                    <input type="radio" id="โฟ็ค" name="แนวเพลงที่ชอบ" value="โฟ็ค">
                    <label for="javascript">โฟ็ค</label>
                </td>
            </tr>

            <tr>

                <td>
                    <input type="checkbox" id="ยินยอมให้เก็บข้อมูล" name="ยินยอมให้เก็บข้อมูล"
                        value="ยินยอมให้เก็บข้อมูล">
                    <label for="ยินยอมให้เก็บข้อมูล"> ยินยอมให้เก็บข้อมูล</label><br>
                </td>
            </tr>

            <tr>
                <td>
                    <input type="reset" value="Reset">
                    <input type="submit" value="Submit"><br>
                </td>
            </tr>

        </table>


    </form>
</body>

</html>
