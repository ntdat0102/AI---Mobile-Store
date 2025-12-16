@extends('user.layouts.master')

@section('content')
    <div class="page-gt">
        <h4 class="page-header">
            Giới thiệu
        </h4>
        <div class="page-info">
            <p>
                Được thành lập từ năm 2025, chúng tôi là một trong những nhà phân phối ĐTDĐ đầu tiên tại Việt Nam.
                Chúng tôi chính thức trở thành nhà phân phối ĐTDĐ với cam kết đem lại giá trị tốt nhất cho khách hàng.
            </p>

            <h5 style="margin-top: 30px;">LIÊN HỆ CHÚNG TÔI</h5>
            <ul class="social-links">
                <li><i class="fas fa-comment-dots"></i> Zalo: <a href="https://zalo.me/0909090909">0706088073</a></li>
                <li><i class="fab fa-facebook"></i> Facebook: <a href="https://www.facebook.com/mobilestore">mobilestore</a></li>
                <li><i class="fab fa-instagram"></i> Instagram: <a href="https://www.instagram.com/mobilestore">mobilestore</a></li>
                <li><i class="fab fa-youtube"></i> YouTube: <a href="https://www.youtube.com/@mobilestore">mobilestore</a></li>
                <li><i class="fab fa-tiktok"></i> TikTok: <a href="https://www.tiktok.com/@mobilestore">mobilestore</a></li>
                <li><i class="fab fa-twitter"></i> Twitter: <a href="https://www.twitter.com/@mobilestore">mobilestore</a></li>
                <li><i class="fab fa-linkedin"></i> LinkedIn: <a href="https://www.linkedin.com/company/mobilestore">mobilestore</a></li>
                <li><i class="fab fa-pinterest"></i> Pinterest: <a href="https://www.pinterest.com/mobilestore">mobilestore</a></li>
                <li><i class="fab fa-reddit"></i> Reddit: <a href="https://www.reddit.com/r/mobilestore">mobilestore</a></li>
            </ul>
        </div>
    </div>
@endsection

@push('css')
    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        .page-gt {
            width: 90%;
            max-width: 900px;
            margin: 40px auto 20px auto;
            background-color: #fff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        .page-header {
            background: linear-gradient(to right, #ff6ec4, #7873f5);
            color: white;
            font-weight: bold;
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .page-info {
            font-size: 15px;
            line-height: 1.6;
        }

        .social-links {
            list-style: none;
            padding: 0;
            margin-top: 15px;
        }

        .social-links li {
            margin: 10px 0;
            font-size: 16px;
        }

        .social-links i {
            margin-right: 10px;
            color: #555;
        }

        .social-links a {
            color: #007bff;
            text-decoration: none;
        }

        .social-links a:hover {
            text-decoration: underline;
        }
    </style>
@endpush
