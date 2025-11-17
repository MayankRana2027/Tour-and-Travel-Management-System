<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tour & Travel - Your Gateway to Amazing Adventures</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px}
        .container{text-align:center;color:white;max-width:900px}
        .logo{font-size:4.5em;font-weight:700;margin-bottom:15px;text-shadow:2px 2px 10px rgba(0,0,0,0.3)}
        .tagline{font-size:1.5em;margin-bottom:40px;opacity:0.95}
        .btn-group{margin:40px 0}
        .btn{display:inline-block;padding:18px 40px;margin:10px 15px;background:white;color:#667eea;text-decoration:none;border-radius:50px;font-weight:600;font-size:1.1em;transition:all 0.3s;box-shadow:0 4px 15px rgba(0,0,0,0.2)}
        .btn:hover{transform:translateY(-3px);box-shadow:0 6px 20px rgba(0,0,0,0.3);background:#f8f9fa}
        .features{margin-top:60px;display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:30px;padding:20px}
        .feature{background:rgba(255,255,255,0.1);backdrop-filter:blur(10px);padding:30px 20px;border-radius:20px;transition:all 0.3s;border:1px solid rgba(255,255,255,0.2)}
        .feature:hover{transform:translateY(-10px);background:rgba(255,255,255,0.15);box-shadow:0 10px 30px rgba(0,0,0,0.2)}
        .feature-icon{font-size:3em;margin-bottom:15px;display:block}
        .feature h3{font-size:1.4em;margin-bottom:10px;font-weight:600}
        .feature p{font-size:1em;opacity:0.9;line-height:1.6}
        .admin-link{margin-top:40px;padding-top:30px;border-top:1px solid rgba(255,255,255,0.2)}
        .admin-link a{color:rgba(255,255,255,0.8);text-decoration:none;font-size:0.9em;transition:all 0.3s;padding:8px 15px;border-radius:20px;display:inline-block}
        .admin-link a:hover{color:white;background:rgba(255,255,255,0.1)}
        @media (max-width:768px){.logo{font-size:3em}.tagline{font-size:1.2em}.btn{padding:15px 30px;font-size:1em;display:block;margin:10px 0}.features{grid-template-columns:1fr;gap:20px}}
    </style>
</head>
<body>
    <div class="container">
        <h1 class="logo">✈️ Tour & Travel</h1>
        <p class="tagline">Your Gateway to Amazing Adventures</p>
        
        <div class="btn-group">
            <a href="simple_login.php" class="btn">Login</a>
            <a href="simple_register.php" class="btn">Register</a>
        </div>
        
        <div class="features">
            <div class="feature">
                <span class="feature-icon">🌍</span>
                <h3>Amazing Destinations</h3>
                <p>Explore beautiful places around the world with our curated travel packages</p>
            </div>
            <div class="feature">
                <span class="feature-icon">📱</span>
                <h3>Easy Booking</h3>
                <p>Simple and secure online booking system for your convenience</p>
            </div>
            <div class="feature">
                <span class="feature-icon">🎯</span>
                <h3>24/7 Support</h3>
                <p>Always here to help you with any questions or concerns</p>
            </div>
        </div>
        
        <div class="admin-link">
            <a href="simple_admin.php">Admin Access</a>
        </div>
    </div>
</body>
</html>
