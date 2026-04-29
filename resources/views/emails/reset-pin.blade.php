<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f5f7fa;
            margin: 0;
            padding: 0;
        }

        .email-container {
            max-width: 600px;
            margin: 40px auto;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .email-header {
            background: linear-gradient(135deg, #E63946 0%, #d62839 100%);
            color: white;
            padding: 40px 30px;
            text-align: center;
        }

        .email-header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 700;
        }

        .email-body {
            padding: 40px 30px;
        }

        .email-body p {
            color: #444;
            line-height: 1.6;
            margin: 0 0 20px 0;
        }

        .pin-box {
            background: #f8f9fa;
            border: 2px dashed #E63946;
            border-radius: 12px;
            padding: 30px;
            text-align: center;
            margin: 30px 0;
        }

        .pin-label {
            color: #6C757D;
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }

        .pin-code {
            font-size: 48px;
            font-weight: 800;
            color: #E63946;
            letter-spacing: 8px;
            font-family: 'Courier New', monospace;
        }

        .expiry-notice {
            background: #FFF3E0;
            border-left: 4px solid #FF9800;
            padding: 15px 20px;
            margin: 20px 0;
            border-radius: 4px;
        }

        .expiry-notice p {
            margin: 0;
            color: #E65100;
            font-weight: 600;
        }

        .email-footer {
            background: #f8f9fa;
            padding: 30px;
            text-align: center;
            color: #6C757D;
            font-size: 14px;
        }

        .security-note {
            background: #E8F5E9;
            border-left: 4px solid #2E7D32;
            padding: 15px 20px;
            margin: 20px 0;
            border-radius: 4px;
        }

        .security-note p {
            margin: 0;
            color: #1B5E20;
            font-size: 14px;
        }
    </style>
</head>

<body>
    <div class="email-container">
        <div class="email-header">
            <h1>🔐 Password Reset PIN</h1>
        </div>
        <div class="email-body">
            <p>Hello {{ $user->name }},</p>
            <p>We received a request to reset your password. Use the PIN code below to verify your identity and reset
                your password:</p>

            <div class="pin-box">
                <div class="pin-label">Your Reset PIN</div>
                <div class="pin-code">{{ $pin }}</div>
            </div>

            <div class="expiry-notice">
                <p>⏰ This PIN will expire in 15 minutes</p>
            </div>

            <div class="security-note">
                <p><strong>Security Notice:</strong> If you didn't request this password reset, please ignore this
                    email. Your account remains secure.</p>
            </div>

            <p>To reset your password, enter this PIN on the password reset page.</p>
        </div>
        <div class="email-footer">
            <p>This is an automated message, please do not reply to this email.</p>
            <p>&copy; {{ date('Y') }} {{ config('app.name', 'Rent Pro') }}. All rights reserved.</p>
        </div>
    </div>
</body>

</html>
