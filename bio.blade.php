<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Bio | ชัยวัฒน์ ไกรนิวร</title>
    
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sriracha&display=swap" rel="stylesheet">

    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            /* เรียกใช้ฟอนต์ Sriracha ที่โหลดมา */
            font-family: 'Sriracha', cursive;
            background: linear-gradient(135deg, #ffe5ec 0%, #f9f6f0 100%);
            color: #ad6c2f;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

       
        .bio-card {
            background-color: #ffffff;
            max-width: 450px;
            width: 100%;
            padding: 40px 30px;
            border-radius: 24px;
            box-shadow: 0 10px 25px rgba(164, 145, 129, 0.15);
            text-align: center;
            border: 2px solid #ffe5ec;
        }

        
        .avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background-color: #e40a40;
            margin: 0 auto 20px;
            border: 4px solid #fff;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 3rem;
        }

       
        h1 {
            font-size: 2rem;
            color: #d41243;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 5px;
        }

        
        .name {
            font-size: 1.6rem;
            color: #6c584c;
            margin-bottom: 15px;
            font-weight: bold;
        }

        .line {
            width: 50px;
            height: 3px;
            background-color: #966b76;
            margin: 0 auto 20px;
            border-radius: 2px;
        }

        
        .description {
            font-size: 1.1rem;
            color: #8a7a6e;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        
        .social-links a {
            display: block;
            background-color: #f9f6f0;
            color: #4a3f35;
            text-decoration: none;
            padding: 12px;
            margin: 10px 0;
            border-radius: 12px;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            border: 1px solid #eae2b7;
        }

      
        .social-links a:hover {
            background-color: #8d5f6b;
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(251, 111, 146, 0.3);
        }
    </style>
</head>
<body>

    
    <div class="bio-card">
        
        <div class="avatar">✨</div>
        
        <h1>My Bio</h1>
        <p class="name">ชัยวัฒน์ ไกรนิวร</p>
        <div class="line"></div>
        
        <p class="description">
            ยินดีต้อนรับสู่หน้าเว็บของผมครับ! กำลังเริ่มต้นเรียนรู้การเขียนเว็บและการตกแต่งสไตล์มินิมอลน่ารักๆ ด้วยฟอนต์ลายมือ
        </p>

        
        <div class="social-links">
            <a href="https://facebook.com" target="_blank">Facebook 👤</a>
            <a href="https://instagram.com" target="_blank">Instagram 📸</a>
            <a href="https://github.com" target="_blank">GitHub 💻</a>
        </div>
    </div>

</body>
</html>