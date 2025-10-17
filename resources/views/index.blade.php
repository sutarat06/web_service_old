<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio - Sutarat Khromkarthom</title>
    <style>
        body {
            background: #18191a;
            color: #e4e6eb;
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }
        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 32px 24px;
            background: #242526;
            border-radius: 18px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.5);
            border: 2px solid #3a3b3c;
        }
        .profile-header {
            display: flex;
            align-items: center;
            gap: 24px;
            margin-bottom: 32px;
        }
        .profile-img {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            background: #3a3b3c;
            object-fit: cover;
            border: 3px solid #444950;
        }
        .profile-info {
            flex: 1;
        }
        .profile-name {
            font-size: 2.2rem;
            font-weight: bold;
            color: #f5f6fa;
            margin-bottom: 8px;
        }
        .profile-role {
            font-size: 1.1rem;
            color: #b0b3b8;
            margin-bottom: 6px;
        }
        .profile-contact {
            font-size: 1rem;
            color: #b0b3b8;
        }
        .section-title {
            font-size: 1.4rem;
            color: #f5f6fa;
            margin-top: 36px;
            margin-bottom: 16px;
            border-left: 5px solid #3a3b3c;
            padding-left: 12px;
            letter-spacing: 1px;
        }
        .projects {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 24px;
        }
        .project-card {
            background: #1c1e21;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.18);
            border: 1.5px solid #3a3b3c;
            padding: 20px 18px;
            transition: transform 0.15s;
        }
        .project-card:hover {
            transform: translateY(-6px) scale(1.03);
            border-color: #444950;
        }
        .project-title {
            font-size: 1.15rem;
            color: #e4e6eb;
            font-weight: bold;
            margin-bottom: 8px;
        }
        .project-desc {
            font-size: 0.98rem;
            color: #b0b3b8;
        }
        .footer {
            text-align: center;
            color: #888;
            margin-top: 40px;
            font-size: 0.95rem;
        }
        @media (max-width: 600px) {
            .container { padding: 16px 4px; }
            .profile-header { flex-direction: column; gap: 12px; }
            .profile-img { width: 80px; height: 80px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="profile-header">
            <img src="https://ui-avatars.com/api/?name=Sutarat+Khromkarthom&background=3a3b3c&color=e4e6eb&size=256" alt="Profile" class="profile-img">
            <div class="profile-info">
                <div class="profile-name">Sutarat Khromkarthom</div>
                <div class="profile-role">Web Developer &amp; Designer</div>
                <div class="profile-contact">
                    Email: sutarat@example.com<br>
                    Tel: 081-234-5678
                </div>
            </div>
        </div>
        <div class="section-title">เกี่ยวกับฉัน</div>
        <div class="profile-desc" style="background:#18191a; border-left:5px solid #444950; border-radius:10px; padding:16px 18px; color:#b0b3b8;">
            สวัสดีค่ะ ฉันชื่อสุธารัตน์ ขรมการถม เป็นนักพัฒนาเว็บไซต์ที่มีความสนใจในเทคโนโลยีใหม่ ๆ และการออกแบบที่สวยงาม<br>
            มีประสบการณ์ในการพัฒนาเว็บแอปพลิเคชันด้วย PHP, Laravel, JavaScript และออกแบบ UI/UX
        </div>
        <div class="section-title">ผลงานของฉัน</div>
        <div class="projects">
            <div class="project-card">
                <div class="project-title">ระบบจัดการร้านอาหาร</div>
                <div class="project-desc">
                    เว็บแอปพลิเคชันสำหรับบริหารจัดการเมนู สต็อก และออเดอร์ของร้านอาหาร รองรับการใช้งานหลายสาขา
                </div>
            </div>
            <div class="project-card">
                <div class="project-title">เว็บไซต์ Portfolio ส่วนตัว</div>
                <div class="project-desc">
                    เว็บไซต์แนะนำตัวเองและแสดงผลงาน พร้อมระบบติดต่อผ่านฟอร์ม
                </div>
            </div>
            <div class="project-card">
                <div class="project-title">ระบบจองห้องประชุม</div>
                <div class="project-desc">
                    ระบบออนไลน์สำหรับจองห้องประชุมในองค์กร พร้อมแจ้งเตือนผ่านอีเมล
                </div>
            </div>
        </div>
        <div class="footer">
            &copy; 2025 Sutarat Khromkarthom.
        </div>
    </div>
</body>
</html>