<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sipariş Detayı - {{ $order->order_number }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        
        .header {
            margin-bottom: 0px;
            padding-bottom: 0px;
            border-bottom: 2px solid #3B82F6;
            position: relative;
        }
        
        .header-logo {
            position: absolute;
            left: 0;
            top: 0;
        }
        
        .header-content {
            text-align: center;
            margin-left: 220px; /* Logo alanı için boşluk */
        }
        
        .header h1 {
            color: #3B82F6;
            font-size: 24px;
            margin: 0 0 10px 0;
        }
        
        .header p {
            margin: 0;
            font-size: 14px;
            color: #666;
        }
        
        .section {
            margin-bottom: 5px;
        }
        
        .section-title {
            background: #3B82F6;
            color: white;
            padding: 8px 12px;
            margin-bottom: 8px;
            font-weight: bold;
            font-size: 14px;
        }
        
        .info-grid {
            display: table;
            width: 100%;
            margin-bottom: 15px;
        }
        
        .info-row {
            display: table-row;
        }
        
        .info-label {
            display: table-cell;
            font-weight: bold;
            padding: 2px 0;
            width: 30%;
            vertical-align: top;
        }
        
        .info-value {
            display: table-cell;
            padding: 2px 0;
            vertical-align: top;
        }
        
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 5px;
            font-size: 11px;
        }
        
        .items-table th,
        .items-table td {
            border: 1px solid #ddd;
            padding: 0;
            text-align: left;
        }
        
        .items-table th {
            background-color: #f8f9fa;
            font-weight: bold;
            font-size: 10px;
        }
        
        .items-table .text-right {
            text-align: right;
        }
        
        .items-table th:first-child,
        .items-table td:first-child {
            width: 12%;
        }
        
        .items-table th:nth-child(2),
        .items-table td:nth-child(2) {
            width: 34%; /* Ürün adı sütunu genişletildi (25% + %9*3*0.2 = 25% + 5.4% = 30.4% -> %34) */
        }
        
        .items-table th:nth-child(3),
        .items-table td:nth-child(3) {
            width: 7%; /* Miktar sütunu daraltıldı (9% - 9%*0.2 = 9% - 1.8% = 7.2% -> %7) */
        }
        
        .items-table th:nth-child(4),
        .items-table td:nth-child(4) {
            width: 11%; /* Fiyat sütunu genişletildi (9% + 1.8% = 10.8% -> %11) */
        }
        
        .items-table th:nth-child(5),
        .items-table td:nth-child(5),
        .items-table th:nth-child(6),
        .items-table td:nth-child(6),
        .items-table th:nth-child(7),
        .items-table td:nth-child(7) {
            width: 7%; /* İsk.1, İsk.2, Mşt.İsk sütunları daraltıldı (9% - 9%*0.2 = 7.2% -> %7) */
        }
        
        .items-table th:last-child,
        .items-table td:last-child {
            width: 12%;
        }
        
        .summary-table {
            width: 50%;
            margin-left: auto;
            border-collapse: collapse;
        }
        
        .summary-table td {
            padding: 1px 10px;
            border-bottom: 1px solid #eee;
        }
        
        .summary-table .label {
            font-weight: bold;
            text-align: right;
        }
        
        .summary-table .value {
            text-align: right;
            width: 120px;
        }
        
        .summary-table .total-row {
            border-top: 2px solid #3B82F6;
            font-weight: bold;
            font-size: 14px;
        }
        
        .status-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .status-bekliyor { background: #FEF3C7; color: #92400E; }
        .status-hazirlaniyor { background: #DBEAFE; color: #1E40AF; }
        .status-kargolandi { background: #D1FAE5; color: #047857; }
        .status-teslim_edildi { background: #D1FAE5; color: #047857; }
        .status-iptal_edildi { background: #FEE2E2; color: #DC2626; }
        
        .address-box {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin: 10px 0;
        }
        
        .notes-box {
            background: #FEF3C7;
            padding: 15px;
            border-radius: 5px;
            border-left: 4px solid #F59E0B;
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <div class="header">
        @if($logoBase64)
        <div class="header-logo">
            <img src="data:image/png;base64,{{ $logoBase64 }}" alt="Logo" style="max-height: 80px; max-width: 200px;">
        </div>
        @endif
        <div class="header-content">
            <h1>SİPARİŞ DETAYI</h1>
            <p>Sipariş Numarası: {{ $order->order_number }}</p>
            <p>Tarih: {{ $order->created_at->setTimezone('Europe/Istanbul')->format('d.m.Y H:i') }}</p>
        </div>
    </div>

    <!-- Sipariş Bilgileri -->
    <div class="section">
        <div class="section-title">SİPARİŞ BİLGİLERİ</div>
        <div class="info-grid">
            <div class="info-row">
                <div class="info-label">Sipariş Numarası:</div>
                <div class="info-value">{{ $order->order_number }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Sipariş Tarihi:</div>
                <div class="info-value">{{ $order->created_at->setTimezone('Europe/Istanbul')->format('d.m.Y H:i') }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Durum:</div>
                <div class="info-value">
                    <span class="status-badge status-{{ $order->status }}">{{ $statusText }}</span>
                </div>
            </div>
            <div class="info-row">
                <div class="info-label">Ödeme Yöntemi:</div>
                <div class="info-value">{{ $paymentMethodText }}</div>
            </div>
            @if($order->is_paid)
            <div class="info-row">
                <div class="info-label">Ödeme Durumu:</div>
                <div class="info-value">Ödendi</div>
            </div>
            @if($order->paid_at)
            <div class="info-row">
                <div class="info-label">Ödeme Tarihi:</div>
                <div class="info-value">{{ $order->paid_at->setTimezone('Europe/Istanbul')->format('d.m.Y H:i') }}</div>
            </div>
            @endif
            @endif
            @if($order->tracking_number)
            <div class="info-row">
                <div class="info-label">Kargo Takip No:</div>
                <div class="info-value">{{ $order->tracking_number }}</div>
            </div>
            @endif
        </div>
    </div>

    <!-- Teslimat Adresi -->
    <div class="section">
        <div class="section-title">TESLİMAT ADRESİ</div>
        <div class="address-box">
            <strong>{{ $order->shipping_address['name'] ?? '' }} {{ $order->shipping_address['lastname'] ?? '' }}</strong><br>
            {{ $order->shipping_address['address'] ?? '' }}<br>
            {{ $order->shipping_address['district'] ?? '' }}, {{ $order->shipping_address['city'] ?? '' }} {{ $order->shipping_address['postal_code'] ?? '' }}<br>
            @if(isset($order->shipping_address['phone']))
            <strong>Tel:</strong> {{ $order->shipping_address['phone'] }}
            @endif
        </div>
    </div>

    <!-- Sipariş İçeriği -->
    <div class="section">
        <div class="section-title">SİPARİŞ İÇERİĞİ</div>
        <table class="items-table">
            <thead>
                <tr>
                    <th>Ürün Kodu</th>
                    <th>Ürün Adı</th>
                    <th class="text-right">Miktar</th>
                    <th class="text-right">Fiyat</th>
                    <th class="text-right">İsk.1</th>
                    <th class="text-right">İsk.2</th>
                    <th class="text-right">Mşt.İsk</th>
                    <th class="text-right">Toplam</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->orderItems as $item)
                <tr>
                    <td>{{ $item->product->product_code ?? '-' }}</td>
                    <td>{{ $item->name }}</td>
                    <td class="text-right">{{ $item->quantity }}</td>
                    <td class="text-right">{{ number_format($item->price, 2) }} ₺</td>
                    <td class="text-right">
                        @if($item->product && $item->product->discount_01 > 0)
                            %{{ number_format($item->product->discount_01, 0) }}
                        @else
                            -
                        @endif
                    </td>
                    <td class="text-right">
                        @if($item->product && $item->product->discount_02 > 0)
                            %{{ number_format($item->product->discount_02, 0) }}
                        @else
                            -
                        @endif
                    </td>
                    <td class="text-right">
                        @if($customerDiscountRate > 0)
                            %{{ number_format($customerDiscountRate, 0) }}
                        @else
                            -
                        @endif
                    </td>
                    <td class="text-right">{{ number_format($item->price * $item->quantity, 2) }} ₺</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Sipariş Özeti -->
    <div class="section">
        <div class="section-title">SİPARİŞ ÖZETİ</div>
        <table class="summary-table">
            @if($order->cart_summary && is_array($order->cart_summary))
                <tr>
                    <td class="label">Ara Toplam:</td>
                    <td class="value">{{ number_format($order->cart_summary['subtotal'] ?? 0, 2) }} ₺</td>
                </tr>
                @if(($order->cart_summary['total_discounts'] ?? 0) > 0)
                <tr>
                    <td class="label">İskontolar:</td>
                    <td class="value">-{{ number_format($order->cart_summary['total_discounts'], 2) }} ₺</td>
                </tr>
                @endif
                <tr>
                    <td class="label">Net Toplam:</td>
                    <td class="value">{{ number_format($order->cart_summary['net_total'] ?? 0, 2) }} ₺</td>
                </tr>
                <tr>
                    <td class="label">KDV:</td>
                    <td class="value">{{ number_format($order->cart_summary['vat_total'] ?? 0, 2) }} ₺</td>
                </tr>
                <tr>
                    <td class="label">Kargo:</td>
                    <td class="value">
                        @if(($order->cart_summary['shipping_cost'] ?? 0) > 0)
                            {{ number_format($order->cart_summary['shipping_cost'], 2) }} ₺
                        @else
                            Ücretsiz
                        @endif
                    </td>
                </tr>
                <tr class="total-row">
                    <td class="label">TOPLAM:</td>
                    <td class="value">{{ number_format($order->cart_summary['grand_total'] ?? 0, 2) }} ₺</td>
                </tr>
            @else
                <tr>
                    <td class="label">Ara Toplam:</td>
                    <td class="value">{{ number_format($order->subtotal ?? 0, 2) }} ₺</td>
                </tr>
                <tr>
                    <td class="label">KDV:</td>
                    <td class="value">{{ number_format($order->tax_price ?? 0, 2) }} ₺</td>
                </tr>
                <tr>
                    <td class="label">Kargo:</td>
                    <td class="value">{{ number_format($order->shipping_price ?? 0, 2) }} ₺</td>
                </tr>
                <tr class="total-row">
                    <td class="label">TOPLAM:</td>
                    <td class="value">{{ number_format($order->total ?? 0, 2) }} ₺</td>
                </tr>
            @endif
        </table>
    </div>

</body>
</html>
