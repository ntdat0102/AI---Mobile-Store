<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Mobile Store</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    <link rel="stylesheet" href="{{ asset('user/css/bootstrap.min.css') }}">

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto|Open+Sans">

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

    <link rel="stylesheet" href="{{ asset('user/css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('user/chatbot/css/style.css') }}">
    @stack('css')
</head>

<body style="padding-top:60px">
    {{-- navbar --}}
    @include('user.layouts.navbar')

    <div style="min-height: 85vh;">
        @yield('content')
    </div>

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Chatbot Tư Vấn Khách Hàng</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        .product-card {
            padding: 0 !important;
            overflow: hidden;
        }
        .product-info {
            padding: 15px;
            text-align: center;
        }
        .product-info img {
            width: 100%;
            max-width: 200px;
            height: auto;
            border-radius: 8px;
            margin-bottom: 10px;
        }
        .product-info h4 {
            margin: 10px 0;
            font-size: 1.1em;
            color: #333;
        }
        .product-info .price {
            color: #4CAF50;
            font-weight: 600;
            margin: 5px 0;
        }
        .product-info .view-details {
            display: inline-block;
            padding: 8px 15px;
            background: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 20px;
            margin-top: 10px;
            transition: background 0.3s;
        }
        .product-info .view-details:hover {
            background: #45a049;
        }
        
    </style>
</head>

<body>
    <div class="chat-container">
        <div class="chat-header">
            <h2>Tư Vấn Sản Phẩm</h2>
            <p>Chào mừng bạn đến với hệ thống tư vấn tự động</p>
            <p>(Lưu ý! hệ thống đang trong quá trình phát triển, nếu có lỗi vui lòng liên hệ trực tiếp với nhân viên)</p>
        </div>
        
        <div id="chatMessages" class="chat-messages">
            @foreach($messages as $message)
            <div class="message {{ $message->is_user ? 'user' : 'bot' }}">
                <div class="message-content">{!! $message->message !!}</div>
            </div>
            @endforeach
        </div>
        
        <div class="chat-input">
            <textarea id="userInput" placeholder="Nhập câu hỏi của bạn..."></textarea>
            <button id="micButton" title="Nhấn để nói">🎤</button>
            <button id="sendButton">Gửi</button>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="{{ asset('js/script.js') }}"></script>
</body>

</html>
