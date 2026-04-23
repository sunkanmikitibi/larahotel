<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmation – LaraHotel</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background-color: #0f172a;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            color: #cbd5e1;
            line-height: 1.6;
        }
        .wrapper {
            max-width: 620px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        .header {
            text-align: center;
            padding: 40px 0 32px;
        }
        .logo-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 56px;
            height: 56px;
            background-color: #059669;
            border-radius: 14px;
            margin-bottom: 16px;
        }
        .logo-text {
            font-size: 28px;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: -0.5px;
        }
        .logo-text span { color: #10b981; }
        .card {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 20px;
            padding: 36px;
            margin-bottom: 20px;
        }
        .card-title {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.2em;
            color: #10b981;
            margin-bottom: 20px;
        }
        .greeting {
            font-size: 22px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 12px;
        }
        .intro-text {
            font-size: 14px;
            color: #94a3b8;
            margin-bottom: 0;
        }
        .booking-ref {
            display: inline-block;
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.3);
            border-radius: 10px;
            padding: 10px 20px;
            font-size: 18px;
            font-weight: 800;
            color: #10b981;
            letter-spacing: 0.1em;
            margin: 20px 0;
        }
        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-top: 8px;
        }
        .detail-item {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 12px;
            padding: 14px 16px;
        }
        .detail-label {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.15em;
            color: #475569;
            display: block;
            margin-bottom: 4px;
        }
        .detail-value {
            font-size: 14px;
            font-weight: 600;
            color: #f1f5f9;
        }
        .credentials-box {
            background: rgba(16, 185, 129, 0.05);
            border: 1px solid rgba(16, 185, 129, 0.2);
            border-radius: 14px;
            padding: 24px;
            margin-top: 4px;
        }
        .cred-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        .cred-row:last-child { border-bottom: none; }
        .cred-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.15em;
            color: #475569;
        }
        .cred-value {
            font-size: 14px;
            font-weight: 700;
            color: #ffffff;
            font-family: 'Courier New', monospace;
            background: rgba(255,255,255,0.06);
            padding: 4px 12px;
            border-radius: 6px;
        }
        .warning-box {
            background: rgba(234, 179, 8, 0.05);
            border: 1px solid rgba(234, 179, 8, 0.2);
            border-radius: 12px;
            padding: 16px 20px;
            margin-top: 16px;
            font-size: 12px;
            color: #ca8a04;
        }
        .cta-button {
            display: block;
            width: 100%;
            text-align: center;
            background-color: #059669;
            color: #ffffff !important;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.15em;
            padding: 18px;
            border-radius: 14px;
            margin-top: 28px;
        }
        .footer {
            text-align: center;
            padding: 32px 0 16px;
            font-size: 11px;
            color: #334155;
        }
        .footer a { color: #10b981; text-decoration: none; }
        .divider {
            height: 1px;
            background: rgba(255,255,255,0.05);
            margin: 24px 0;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 0 0;
        }
        .total-label {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: #64748b;
        }
        .total-value {
            font-size: 22px;
            font-weight: 800;
            color: #10b981;
        }
    </style>
</head>
<body>
    <div class="wrapper">

        <!-- Header / Logo -->
        <div class="header">
            <div class="logo-icon">
                <svg width="28" height="28" fill="none" stroke="white" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m4 0h1m-5 10h1m4 0h1m-5-4h1m4 0h1"/>
                </svg>
            </div>
            <div class="logo-text">Lara<span>Hotel</span></div>
        </div>

        <!-- Greeting -->
        <div class="card">
            <div class="card-title">Booking Confirmed</div>
            <p class="greeting">Welcome, {{ $user->name }}! 🎉</p>
            <p class="intro-text">
                Your reservation at LaraHotel has been confirmed. Below you'll find your booking summary
                and the login credentials for your personal guest portal.
            </p>
            <div style="text-align:center;">
                <div class="booking-ref">{{ $booking->booking_reference }}</div>
            </div>
        </div>

        <!-- Booking Details -->
        <div class="card">
            <div class="card-title">Stay Details</div>
            <div class="detail-grid">
                <div class="detail-item">
                    <span class="detail-label">Room</span>
                    <span class="detail-value">Suite {{ $booking->room->room_number }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Room Type</span>
                    <span class="detail-value">{{ $booking->room->roomType->name }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Check-In</span>
                    <span class="detail-value">{{ $booking->check_in->format('M d, Y') }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Check-Out</span>
                    <span class="detail-value">{{ $booking->check_out->format('M d, Y') }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Guests</span>
                    <span class="detail-value">{{ $booking->adults }} Adult{{ $booking->adults > 1 ? 's' : '' }}{{ $booking->children ? ', ' . $booking->children . ' Child' . ($booking->children > 1 ? 'ren' : '') : '' }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Status</span>
                    <span class="detail-value" style="color: #10b981;">{{ ucfirst($booking->status) }}</span>
                </div>
            </div>
            <div class="divider"></div>
            <div class="total-row">
                <span class="total-label">Total Amount</span>
                <span class="total-value">₦{{ number_format($booking->total_amount, 2) }}</span>
            </div>
        </div>

        <!-- Login Credentials -->
        <div class="card">
            <div class="card-title">Your Guest Portal Login</div>
            <p style="font-size: 13px; color: #94a3b8; margin-bottom: 16px;">
                We've created a personal account for you. Use the credentials below to access your
                Concierge Hub where you can track your stay, order room service, and more.
            </p>
            <div class="credentials-box">
                <div class="cred-row">
                    <span class="cred-label">Login URL</span>
                    <span class="cred-value" style="font-family: sans-serif; font-size: 13px;">{{ url('/login') }}</span>
                </div>
                <div class="cred-row">
                    <span class="cred-label">Email</span>
                    <span class="cred-value" style="font-family: sans-serif;">{{ $user->email }}</span>
                </div>
                <div class="cred-row">
                    <span class="cred-label">Password</span>
                    <span class="cred-value">{{ $plainPassword }}</span>
                </div>
            </div>
            <div class="warning-box">
                ⚠️ For your security, please change your password after your first login.
                This email contains sensitive information — do not forward it.
            </div>

            <a href="{{ url('/dashboard') }}" class="cta-button">
                Access Your Concierge Hub →
            </a>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p style="margin-bottom: 8px;">LaraHotel · Lagos, Nigeria</p>
            <p>Questions? Contact us at <a href="mailto:concierge@larahotel.com">concierge@larahotel.com</a>
            or call <strong style="color: #475569;">+234 (0) 800 LARA HOTEL</strong></p>
            <div class="divider"></div>
            <p>© {{ date('Y') }} LaraHotel Systems. Engineered for Excellence.</p>
        </div>

    </div>
</body>
</html>
