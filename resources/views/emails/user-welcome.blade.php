<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to {{ config('app.name') }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .header {
            background-color: #4e73df;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 5px 5px 0 0;
            margin: -20px -20px 20px -20px;
        }

        .content {
            padding: 20px;
        }

        .credentials {
            background-color: #f8f9fc;
            border-left: 4px solid #4e73df;
            padding: 15px;
            margin: 20px 0;
        }

        .password-box {
            background-color: #e8f4f8;
            padding: 10px;
            margin: 10px 0;
            border-radius: 4px;
            font-family: monospace;
            font-size: 16px;
        }

        .button {
            display: inline-block;
            padding: 10px 20px;
            background-color: #000;
            color: white !important;
            text-decoration: none;
            border-radius: 4px;
            margin: 10px 0;
        }

        .footer {
            text-align: center;
            padding: 20px;
            font-size: 12px;
            color: #888;
            border-top: 1px solid #eee;
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table td {
            padding: 8px;
            border-bottom: 1px solid #eee;
        }

        .warning {
            background-color: #fff3cd;
            border: 1px solid #ffc107;
            padding: 10px;
            border-radius: 4px;
            margin: 15px 0;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>Welcome to {{ config('app.name') }}!</h1>
            <p>Your account has been created successfully</p>
        </div>

        <div class="content">
            <p>Dear <strong>{{ $name }}</strong>,</p>
            <p>We are pleased to inform you that your account has been created successfully. Below are your account
                details:</p>

            <div class="credentials">
                <h3>Profile Information:</h3>
                <table>
                    <tr>
                        <td><strong>Name:</strong></td>
                        <td>{{ $name }}</td>
                    </tr>
                    <tr>
                        <td><strong>Email:</strong></td>
                        <td>{{ $email }}</td>
                    </tr>
                    <tr>
                        <td><strong>Phone:</strong></td>
                        <td>{{ $phone }}</td>
                    </tr>
                    <tr>
                        <td><strong>Employee ID:</strong></td>
                        <td>{{ $employeeId }}</td>
                    </tr>
                    <tr>
                        <td><strong>Status:</strong></td>
                        <td>{{ $status }}</td>
                    </tr>
                </table>
            </div>

            <div class="password-box">
                <strong>🔐 Your Login Password:</strong> <code style="font-size: 16px;">{{ $password }}</code>
            </div>

            <div class="warning">
                <strong>⚠️ Important:</strong> Please change your password after first login for security purposes.
            </div>

            <div style="text-align: center;">
                <a href="{{ $loginUrl }}" class="button">Click Here to Login</a>
            </div>

            <div style="margin-top: 20px; padding: 10px; background-color: #e7f3ff; border-radius: 4px;">
                <strong>📝 Note:</strong> Keep your credentials confidential. Do not share with anyone.
            </div>
        </div>

        <div class="footer">
            <p>This is an automated email. Please do not reply to this message.</p>
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
            <p>If you have any questions, please contact the system administrator.</p>
        </div>
    </div>
</body>

</html>
