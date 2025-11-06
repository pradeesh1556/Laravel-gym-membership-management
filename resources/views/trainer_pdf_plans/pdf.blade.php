<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $plan->title }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #222;
            padding: 40px;
            background-color: #ffffff;
        }

        h2, h4 {
            color: #001233;
            margin-bottom: 6px;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 2px solid #001233;
            padding-bottom: 10px;
        }

        .header h2 {
            font-size: 26px;
            font-weight: 800;
            letter-spacing: 0.5px;
            color: #004aad;
            margin-bottom: 5px;
        }

        .header h4 {
            font-size: 18px;
            margin-top: 0;
            color: #333;
        }

        .meta-info {
            font-size: 14px;
            color: #555;
            margin-bottom: 10px;
        }

        .section {
            margin-bottom: 25px;
        }

        .section h4 {
            background: #001233;
            color: #fff;
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 16px;
            margin-bottom: 10px;
        }

        .box {
            border: 1px solid #ccc;
            padding: 12px 15px;
            border-radius: 6px;
            background: #f9fafc;
            line-height: 1.6;
            font-size: 14px;
        }

        .footer {
            text-align: center;
            margin-top: 40px;
            font-size: 12px;
            color: #777;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }

        .highlight {
            color: #004aad;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>PowerHouse Gym</h2>
        <h4>{{ $plan->title }}</h4>

        <div class="meta-info">
            <p><strong class="highlight">Plan Type:</strong> {{ $plan->plan_type }}</p>
            <p><strong class="highlight">Member:</strong> {{ $member->name }}</p>
        </div>
    </div>

    <div class="section">
        <h4>Description</h4>
        <div class="box">{{ $plan->description }}</div>
    </div>

    <div class="section">
        <h4>Detailed Plan</h4>
        <div class="box">{!! nl2br(e($plan->detailed_plan)) !!}</div>
    </div>

    <div class="footer">
        © {{ date('Y') }} <strong>PowerHouse Gym</strong> — Stay Fit, Stay Strong 
    </div>
</body>
</html>
