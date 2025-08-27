<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sipariş Onayı</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f9f9f9;
        }
        .email-container {
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }
        .content {
            padding: 30px 20px;
        }
        .order-info {
            background-color: #f8f9fa;
            border-left: 4px solid #007bff;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .payment-instructions {
            background-color: #e3f2fd;
            border: 1px solid #2196f3;
            border-radius: 8px;
            padding: 20px;
            margin: 25px 0;
        }
        .payment-instructions h3 {
            color: #1976d2;
            margin-top: 0;
            font-size: 18px;
            display: flex;
            align-items: center;
        }
        .bank-card {
            background-color: white;
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 15px;
            margin: 10px 0;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .bank-card h4 {
            color: #1976d2;
            margin: 0 0 10px 0;
            font-size: 16px;
        }
        .bank-details {
            font-size: 13px;
            line-height: 1.4;
        }
        .bank-details strong {
            color: #333;
        }
        .info-box {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 6px;
            padding: 15px;
            margin: 15px 0;
        }
        .important-box {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            border-radius: 6px;
            padding: 15px;
            margin: 15px 0;
        }
        .important-box h4 {
            color: #721c24;
            margin-top: 0;
        }
        .icon {
            width: 20px;
            height: 20px;
            margin-right: 8px;
            display: inline-block;
        }
        .footer {
            background-color: #f8f9fa;
            color: #6c757d;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            border-top: 1px solid #dee2e6;
        }
        ul {
            padding-left: 20px;
        }
        li {
            margin: 8px 0;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>📦 Sipariş Onayı</h1>
        </div>
        
        <div class="content">
            <p>Sayın <strong>{{ $user->name }} {{ $user->lastname }}</strong>,</p>
            
            <p>Siparişiniz başarıyla alınmıştır.</p>
            
            <div class="order-info">
                <strong>📋 Sipariş Bilgileri:</strong><br>
                <strong>Sipariş Numarası:</strong> {{ $order->order_number }}<br>
                <strong>Sipariş Tarihi:</strong> {{ $order->created_at->format('d.m.Y H:i') }}<br>
                <strong>Toplam Tutar:</strong> {{ number_format($order->total, 2, ',', '.') }} TL<br>
                <strong>Ödeme Yöntemi:</strong> 
                @if($order->payment_method === 'havale')
                    Banka Transferi / Havale
                @elseif($order->payment_method === 'cari_hesap')
                    Cari Hesap
                @elseif($order->payment_method === 'kredi_karti')
                    Kredi Kartı
                @else
                    {{ $order->payment_method }}
                @endif
            </div>

            @if($order->payment_method === 'havale')
                <div class="payment-instructions">
                    <h3>💳 Ödeme Talimatları</h3>
                    
                    <p>Siparişinizi tamamlamak için aşağıdaki banka hesaplarından birine ödeme yapabilirsiniz:</p>
                    
                    @if($companyInfo->bank_info && count($companyInfo->bank_info) > 0)
                        <h4>🏦 Banka Hesapları</h4>
                        @foreach($companyInfo->bank_info as $key => $bank)
                            <div class="bank-card">
                                <h4>{{ $bank['name'] }}</h4>
                                <div class="bank-details">
                                    @if(isset($bank['account_holder']))
                                        <strong>Hesap Sahibi:</strong> {{ $bank['account_holder'] }}<br>
                                    @endif
                                    @if(isset($bank['account_number']))
                                        <strong>Hesap No:</strong> {{ $bank['account_number'] }}<br>
                                    @endif
                                    @if(isset($bank['iban']))
                                        <strong>IBAN:</strong> {{ $bank['iban'] }}
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    @endif

                    <div class="info-box">
                        <h4>📝 Bilgilendirme</h4>
                        <ul>
                            <li>Havale/EFT yaparken açıklama kısmına mutlaka sipariş numaranızı (<strong>{{ $order->order_number }}</strong>) yazınız.</li>
                            <li>Ödeme yaptıktan sonra dekont/makbuzunu saklayınız.</li>
                            <li>Ödemeniz onaylandıktan sonra siparişiniz hazırlanmaya başlanacaktır.</li>
                            <li>Herhangi bir sorunuz olduğunda bizimle iletişime geçebilirsiniz.</li>
                        </ul>
                    </div>

                    <div class="important-box">
                        <h4>⚠️ Önemli Uyarılar</h4>
                        <ul>
                            <li><strong>Sipariş numarası olmayan ödemeler işleme alınamaz!</strong></li>
                            <li><strong>Ödeme tutarının sipariş tutarı ile tam olarak eşleşmesi gerekmektedir.</strong></li>
                            <li><strong>Ödeme işlemini 3 iş günü içinde gerçekleştirmenizi rica ederiz.</strong></li>
                        </ul>
                    </div>
                </div>
            @endif

            <p>İlgili sipariş dökümünün bulunduğu PDF dosyası ektedir.</p>
            
            <p>Siparişinizin durumunu müşteri panelinden takip edebilirsiniz.</p>
            
            <p>Teşekkür ederiz.</p>
        </div>

        <div class="footer">
            Bu e-posta otomatik olarak gönderilmiştir.<br>
            {{ $companyInfo->company_name ?? config('app.name') }}
        </div>
    </div>
</body>
</html>
