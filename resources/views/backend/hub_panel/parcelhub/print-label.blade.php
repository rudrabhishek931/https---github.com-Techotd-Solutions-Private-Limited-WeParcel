<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parcel Label - {{ $parcelhub->tracking_id }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: white;
        }
        .label-container {
            width: 100%;
            max-width: 400px;
            border: 2px solid #333;
            padding: 15px;
            margin: 0 auto;
            background: white;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .tracking-id {
            font-size: 24px;
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
        }
        .company-name {
            font-size: 18px;
            color: #666;
        }
        .section {
            margin-bottom: 15px;
        }
        .section-title {
            font-weight: bold;
            font-size: 14px;
            color: #333;
            margin-bottom: 5px;
            text-transform: uppercase;
        }
        .section-content {
            font-size: 12px;
            line-height: 1.4;
        }
        .sender-info, .receiver-info {
            border: 1px solid #ccc;
            padding: 10px;
            margin-bottom: 10px;
        }
        .parcel-details {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
        }
        .detail-item {
            margin-bottom: 5px;
            width: 48%;
        }
        .detail-label {
            font-weight: bold;
            font-size: 10px;
            color: #666;
        }
        .detail-value {
            font-size: 12px;
            color: #333;
        }
        .barcode-placeholder {
            text-align: center;
            border: 1px dashed #ccc;
            padding: 20px;
            margin: 15px 0;
            background: #f9f9f9;
        }
        .barcode-text {
            font-family: monospace;
            font-size: 16px;
            letter-spacing: 2px;
        }
        @media print {
            body {
                padding: 0;
            }
            .label-container {
                border: none;
                max-width: none;
            }
        }
    </style>
</head>
<body>
    <div class="label-container">
        <div class="header">
            <div class="tracking-id">{{ $parcelhub->tracking_id }}</div>
            <div class="company-name">Parcel Branch</div>
        </div>

        <div class="section">
            <div class="section-title">From (Sender)</div>
            <div class="sender-info">
                <div class="section-content">
                    <strong>{{ $parcelhub->sender_name }}</strong><br>
                    {{ $parcelhub->sender_phone }}<br>
                    {{ $parcelhub->sender_address }}<br>
                    {{ $parcelhub->sender_city }} - {{ $parcelhub->sender_pincode }}
                </div>
            </div>
        </div>

        <div class="section">
            <div class="section-title">To (Receiver)</div>
            <div class="receiver-info">
                <div class="section-content">
                    <strong>{{ $parcelhub->receiver_name }}</strong><br>
                    {{ $parcelhub->receiver_phone }}<br>
                    {{ $parcelhub->receiver_address }}<br>
                    {{ $parcelhub->receiver_city }} - {{ $parcelhub->receiver_pincode }}
                </div>
            </div>
        </div>

        <div class="section">
            <div class="section-title">Parcel Details</div>
            <div class="parcel-details">
                <div class="detail-item">
                    <div class="detail-label">Category:</div>
                    <div class="detail-value">{{ $parcelhub->category->title ?? 'N/A' }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Weight:</div>
                    <div class="detail-value">{{ $parcelhub->weight }} kg</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Payment:</div>
                    <div class="detail-value">{{ strtoupper($parcelhub->parcel_payment_method) }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Priority:</div>
                    <div class="detail-value">{{ $parcelhub->priority_name }}</div>
                </div>
                @if($parcelhub->parcel_payment_method == 'cod')
                <div class="detail-item">
                    <div class="detail-label">COD Amount:</div>
                    <div class="detail-value">₹{{ number_format($parcelhub->cash_collection ?? 0, 2) }}</div>
                </div>
                @endif
                <div class="detail-item">
                    <div class="detail-label">Delivery Charge:</div>
                    <div class="detail-value">₹{{ number_format($parcelhub->delivery_charge, 2) }}</div>
                </div>
            </div>
        </div>

        <div class="barcode-placeholder">
            <div class="barcode-text">{{ $parcelhub->tracking_id }}</div>
            <div style="font-size: 10px; color: #666; margin-top: 5px;">Barcode will be generated here</div>
        </div>

        <div style="text-align: center; font-size: 10px; color: #666; margin-top: 15px;">
            Generated on: {{ now()->format('d M Y H:i:s') }}
        </div>
    </div>

    <script>
        // Auto print when page loads
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html> 