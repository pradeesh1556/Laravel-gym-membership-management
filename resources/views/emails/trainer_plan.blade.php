<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Personalized Plan</title>
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f5f5f5; color: #333; padding: 20px; }
        .card { background: #fff; border-radius: 12px; padding: 20px; box-shadow: 0 3px 8px rgba(0,0,0,0.1); max-width: 500px; margin: auto; }
        .header { text-align: center; color: #004aad; }
        .footer { text-align: center; font-size: 12px; color: #999; margin-top: 15px; }
        .btn { background: #004aad; color: #fff; padding: 10px 20px; text-decoration: none; border-radius: 6px; display: inline-block; }
    </style>
</head>
<body>
    <div class="card">
        <h2 class="header">PowerHouse Gym</h2>
        <p>Hi <strong>{{ $memberName }}</strong>,</p>
        <p>Your trainer has shared a brand new personalized <strong>Workout / Diet Plan</strong> just for you!</p>
        <p>Check the attached PDF for your detailed routine and follow the schedule consistently to see amazing results!</p>

        <p style="text-align:center; margin-top:20px;">
            <a href="#" class="btn">Stay Strong </a>
        </p>

        <p class="footer">© {{ date('Y') }} PowerHouse Gym | All Rights Reserved</p>
    </div>
</body>
</html>
