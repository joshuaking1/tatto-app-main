<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmation - Sjinkand Beyond</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .email-container {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: bold;
        }
        .header p {
            margin: 10px 0 0 0;
            opacity: 0.9;
        }
        .content {
            padding: 30px;
        }
        .success-icon {
            text-align: center;
            margin-bottom: 20px;
        }
        .success-icon .checkmark {
            display: inline-block;
            width: 60px;
            height: 60px;
            background: #10b981;
            border-radius: 50%;
            color: white;
            font-size: 30px;
            line-height: 60px;
            text-align: center;
        }
        .booking-details {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .booking-details h3 {
            margin-top: 0;
            color: #333;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            margin: 10px 0;
            padding: 8px 0;
            border-bottom: 1px solid #e9ecef;
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .detail-label {
            font-weight: 600;
            color: #555;
        }
        .detail-value {
            color: #333;
        }
        .important-info {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 15px;
            margin: 20px 0;
        }
        .important-info h4 {
            margin-top: 0;
            color: #856404;
        }
        .footer {
            background: #f8f9fa;
            padding: 20px;
            text-align: center;
            color: #666;
            font-size: 14px;
        }
        .footer a {
            color: #667eea;
            text-decoration: none;
        }
        .cta-button {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 25px;
            font-weight: 600;
            margin: 20px 0;
        }
        .logo {
            max-width: 150px;
            height: auto;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="header">
            <img src="{{ asset('images/sjonblack.png') }}" alt="Sjinkand Beyond" class="logo">
            <h1>Booking Confirmed!</h1>
            <p>Your appointment has been successfully booked</p>
        </div>

        <!-- Content -->
        <div class="content">
            <div class="success-icon">
                <div class="checkmark">✓</div>
            </div>

            <p>Hi {{ $booking->client->name }},</p>
            
            <p>Great news! Your appointment has been successfully booked with <strong>{{ $booking->artist->name }}</strong>. We're excited to see you!</p>

            <!-- Booking Details -->
            <div class="booking-details">
                <h3>Appointment Details</h3>
                
                <div class="detail-row">
                    <span class="detail-label">Service:</span>
                    <span class="detail-value">{{ $booking->service->name }}</span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Artist:</span>
                    <span class="detail-value">{{ $booking->artist->name }}</span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Date & Time:</span>
                    <span class="detail-value">{{ $booking->start_time->format('l, F j, Y \a\t g:i A') }}</span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Duration:</span>
                    <span class="detail-value">{{ $booking->service->duration_minutes }} minutes</span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Booking ID:</span>
                    <span class="detail-value">#{{ $booking->id }}</span>
                </div>
            </div>

            <!-- Important Information -->
            <div class="important-info">
                <h4>📋 Important Information</h4>
                <ul>
                    <li>Please arrive 10-15 minutes before your scheduled appointment</li>
                    <li>Bring a valid ID for verification</li>
                    <li>If you need to reschedule, please contact us at least 24 hours in advance</li>
                    <li>You'll receive an SMS reminder 24 hours before your appointment</li>
                </ul>
            </div>

            <p>If you have any questions or need to make changes to your appointment, please don't hesitate to contact us.</p>

            <div style="text-align: center;">
                <a href="mailto:info@sjinkandbeyond.com" class="cta-button">Contact Us</a>
            </div>

            <p>Thank you for choosing <strong>Sjinkand Beyond</strong> for your tattoo needs. We look forward to creating something amazing with you!</p>

            <p>Best regards,<br>
            <strong>The Sjinkand Beyond Team</strong></p>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p><strong>Sjinkand Beyond</strong><br>
            Professional Tattoo Studio</p>
            
            <p>
                📧 <a href="mailto:info@sjinkandbeyond.com">info@sjinkandbeyond.com</a><br>
                🌐 <a href="{{ config('app.url') }}">{{ config('app.url') }}</a>
            </p>
            
            <p style="font-size: 12px; margin-top: 20px; color: #999;">
                This email was sent to {{ $booking->client->email }} because you booked an appointment with us.
            </p>
        </div>
    </div>
</body>
</html>
