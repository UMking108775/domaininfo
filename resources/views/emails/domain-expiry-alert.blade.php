<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Domain Expiry Alert</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #000;
            color: #fff;
            padding: 20px;
            text-align: center;
        }
        .content {
            background-color: #f9f9f9;
            padding: 30px;
            border: 1px solid #ddd;
        }
        .alert-box {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            padding: 15px;
            margin: 20px 0;
            border-radius: 0;
        }
        .domain-info {
            background-color: #fff;
            border: 1px solid #ddd;
            padding: 20px;
            margin: 20px 0;
        }
        .btn {
            display: inline-block;
            background-color: #000;
            color: #fff;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 0;
            margin: 10px 5px;
        }
        .btn:hover {
            background-color: #333;
        }
        .footer {
            background-color: #f5f5f5;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Domain Expiry Alert</h1>
    </div>
    
    <div class="content">
        <p>Hello {{ $domain->user->name }},</p>
        
        <div class="alert-box">
            <h2>⚠️ Important: Domain Expiry Notice</h2>
            <p>Your domain <strong>{{ $domain->domain_name }}</strong> will expire in <strong>{{ $daysLeft }} days</strong>.</p>
        </div>
        
        <div class="domain-info">
            <h3>Domain Details:</h3>
            <ul>
                <li><strong>Domain:</strong> {{ $domain->domain_name }}</li>
                <li><strong>Expiry Date:</strong> {{ $expiryDate }}</li>
                <li><strong>Days Remaining:</strong> {{ $daysLeft }} days</li>
                @if($domain->registrar)
                    <li><strong>Registrar:</strong> {{ $domain->registrar }}</li>
                @endif
            </ul>
        </div>
        
        <p>To avoid any service interruption, please renew your domain before the expiry date.</p>
        
        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ route('domains.index') }}" class="btn">View Domain Details</a>
        </div>
        
        <p><strong>What happens if you don't renew?</strong></p>
        <ul>
            <li>Your website may become inaccessible</li>
            <li>Email services may stop working</li>
            <li>You may lose ownership of the domain</li>
            <li>Recovery becomes more difficult and expensive</li>
        </ul>
        
        <p>If you have any questions or need assistance, please don't hesitate to contact us.</p>
        
        <p>Best regards,<br>
        DomainInfo Team</p>
    </div>
    
    <div class="footer">
        <p>This is an automated alert from your DomainInfo account.</p>
        <p>You can manage your email alert preferences in your domain settings.</p>
    </div>
</body>
</html>
