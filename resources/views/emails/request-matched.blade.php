<!DOCTYPE html>
<html>
<head>
    <style>
        .delivery-info {
            background-color: #f8f9fa;
            border-left: 4px solid #007bff;
            padding: 15px;
            margin: 15px 0;
        }
        .urgency-high {
            background-color: #fff3cd;
            border-left-color: #ffc107;
        }
    </style>
</head>
<body>
    <h2>Your Request Has Been Matched! 🎉</h2>
    
    <p>Dear {{ $request->full_name }},</p>
    
    <p>Great news! Your request for <strong>{{ $request->category }} - {{ $request->subcategory }}</strong> has been successfully matched with a donor.</p>
    
    <div class="delivery-info {{ $request->urgency === 'asap' ? 'urgency-high' : '' }}">
        <h3>📦 Delivery Information</h3>
        <p><strong>Estimated Delivery:</strong> {{ $deliveryTimeframe['start_date'] }} - {{ $deliveryTimeframe['end_date'] }}</p>
        <p><strong>Timeframe:</strong> {{ $deliveryTimeframe['days_range'] }}</p>
        
        @if($request->urgency === 'asap')
        <p><strong>⚠️ Important:</strong> This is a time-sensitive delivery. Please ensure someone is available to receive your items.</p>
        @elseif($request->urgency === 'within_week')
        <p>We will contact you 1-2 days before delivery to confirm availability.</p>
        @else
        <p>We will contact you to schedule the exact delivery date.</p>
        @endif
    </div>
    
    <p>Thank you for using our service!</p>
</body>
</html>