<!-- Navigation -->
<nav class="navbar fixed-top navbar-expand-lg navbar-dark bg-dark static-top header">
    <div class="container">
        <a class="navbar-brand" href="{{ route('homes.index') }}">
            <img src="{{ asset('user/img/logo.png') }}" alt="..." height="40" style="border-radius: 50%;">
        </a>

        <form class="d-flex" style="width: 200px;">
            <input class="form-control me-2" type="search" name="q" placeholder="Search" aria-label="Search"
                value="{{ request()->get('q') }}">
            <button class="btn btn-success" type="submit">
                <i class="fa fa-search" aria-hidden="true"></i>
            </button>
        </form>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="{{ route('homes.index') }}">
                        <i class="fa fa-home" aria-hidden="true"></i>
                        Trang chủ
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('homes.about') }}">
                        <i class="fa fa-info-circle" aria-hidden="true"></i>
                        Giới thiệu
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('homes.location') }}">
                        <i class="fa fa-wrench" aria-hidden="true"></i>
                        Bảo hành
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link chatbot-link pulsing btn btn-warning text-white fw-bold px-3 py-2 rounded-pill ms-3"
                        href="{{ route('homes.chatbot') }}">
                        <i class="fa fa-robot me-1" aria-hidden="true"></i>
                        AI Tư Vấn
                        <style>
                            .chatbot-link {
                                background-color: #ffc107 !important;
                                color: #fff !important;
                                font-weight: bold;
                                transition: all 0.3s ease-in-out;
                                box-shadow: 0 0 10px rgba(255, 193, 7, 0.5);
                            }

                            .chatbot-link:hover {
                                background-color: #ffcd39 !important;
                                transform: scale(1.05);
                                box-shadow: 0 0 15px rgba(255, 193, 7, 0.8);
                            }

                            @keyframes pulse {
                                0% {
                                    transform: scale(1);
                                }

                                50% {
                                    transform: scale(1.05);
                                }

                                100% {
                                    transform: scale(1);
                                }
                            }

                            .pulsing {
                                animation: pulse 1.5s infinite;
                            }
                        </style>
                    </a>
                </li>
                @auth
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('bills.showBill') }}">
                        <i class="fa fa-truck" aria-hidden="true"></i>
                        Đơn hàng
                    </a>
                </li>
                @endauth
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('carts.showCart') }}">
                        <i class="fa fa-shopping-cart" aria-hidden="true"></i>
                        Giỏ hàng
                        <span class="badge rounded-pill bg-danger" id="total_quantity">
                        </span>
                    </a>
                </li>

                @guest
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="modal" href="#modalToggleLogin">Đăng nhập</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="modal" href="#modalToggleRegister">Đăng ký</a>
                </li>
                @endguest
                @auth
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fa fa-lg fa-user-circle" aria-hidden="true"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li class="header-nav-current-user">
                            <p role="menuitem" class="px-3 mb-n2 mt-n1 d-block">Xin chào
                                <br>
                                <strong>{{ auth()->user()->name }}</strong>
                            </p>
                        </li>
                        <div role="none" class="dropdown-divider"></div>
                        <li><a class="dropdown-item" href="{{ route('users.showProfile') }}">Thông tin cá nhân</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('logout') }}">Đăng xuất</a>
                        </li>
                    </ul>
                </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

{{-- form signing --}}
@guest
{{-- modal login --}}
<div class="modal fade" id="modalToggleLogin" aria-hidden="true" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="post" action="{{ route('logging') }}" autocomplete="off">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Đăng nhập</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @csrf
                    <div class="mb-4">
                        <label for="staticEmail" class="form-label">Email</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa fa-envelope"></i></span>
                            <input type="email" class="form-control" id="staticEmail" required
                                value="{{ old('email') }}" name="email" placeholder="Nhập email của bạn">
                        </div>
                        @error('email')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label for="inputPassword" class="form-label">Mật khẩu</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa fa-lock"></i></span>
                            <input type="password" class="form-control" id="inputPassword" required name="password" placeholder="Nhập mật khẩu">
                        </div>
                        @error('password')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-4 form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label" for="remember">Ghi nhớ đăng nhập</label>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-sign-in me-2"></i>Đăng nhập
                        </button>
                    </div>

                    <div class="text-center my-3">
                        <span class="text-muted">Hoặc đăng nhập với</span>
                    </div>

                    <div class="d-grid gap-2">
                        <a href="{{ route('auth.redirect', 'google') }}" class="btn btn-danger">
                            <i class="fa fa-google me-2"></i>Đăng nhập với Google
                        </a>
                        <a href="{{ route('auth.redirect', 'github') }}" class="btn btn-dark">
                            <i class="fa fa-github me-2"></i>Đăng nhập với GitHub
                        </a>
                    </div>
                </div>
                <div class="modal-footer justify-content-center">
                    <p class="mb-0">Chưa có tài khoản?
                        <a href="#" class="text-primary" data-bs-target="#modalToggleRegister" data-bs-toggle="modal" data-bs-dismiss="modal">
                            Đăng ký ngay
                        </a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- modal register --}}
<div class="modal fade" id="modalToggleRegister" aria-hidden="true" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="post" action="{{ route('registering') }}" autocomplete="off">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Đăng ký tài khoản</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @csrf
                    <div class="mb-4">
                        <label for="inputName" class="form-label">Họ và tên</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa fa-user"></i></span>
                            <input type="text" class="form-control" id="inputName" required
                                value="{{ old('name') }}" name="name" placeholder="Nhập họ và tên">
                        </div>
                        @error('name')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="staticEmail" class="form-label">Email</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa fa-envelope"></i></span>
                            <input type="email" class="form-control" id="staticEmail" required
                                value="{{ old('email') }}" name="email" placeholder="Nhập email">
                        </div>
                        @error('email')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Giới tính</label>
                        <div class="d-flex gap-4">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" required value="1"
                                    name="gender" id="male" checked>
                                <label class="form-check-label" for="male">
                                    Nam
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" required value="0"
                                    name="gender" id="female">
                                <label class="form-check-label" for="female">
                                    Nữ
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="dob" class="form-label">Ngày sinh</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa fa-calendar"></i></span>
                            <input type="date" class="form-control" id="dob" required
                                value="{{ old('dob') }}" name="dob">
                        </div>
                        @error('dob')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="inputPhone" class="form-label">Số điện thoại</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa fa-phone"></i></span>
                            <input type="text" class="form-control" id="inputPhone"
                                value="{{ old('phone') }}" name="phone" placeholder="Nhập số điện thoại">
                        </div>
                        @error('phone')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="inputAddress" class="form-label">Địa chỉ</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa fa-map-marker"></i></span>
                            <input type="text" class="form-control" id="inputAddress"
                                value="{{ old('address') }}" name="address" placeholder="Nhập địa chỉ">
                        </div>
                        @error('address')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="alert alert-info">
                        <small>
                            <i class="fa fa-info-circle"></i> Mật khẩu phải có ít nhất 8 ký tự, bao gồm:
                            <ul class="mb-0">
                                <li>Chữ cái hoa</li>
                                <li>Chữ cái thường</li>
                                <li>Chữ số</li>
                            </ul>
                        </small>
                    </div>

                    <div class="mb-4">
                        <label for="inputPassword" class="form-label">Mật khẩu</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa fa-lock"></i></span>
                            <input type="password" class="form-control" id="inputPassword" required
                                name="password" placeholder="Nhập mật khẩu">
                        </div>
                        @error('password')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="inputConfirmPassword" class="form-label">Xác nhận mật khẩu</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa fa-lock"></i></span>
                            <input type="password" class="form-control" id="inputConfirmPassword" required
                                name="password_confirmation" placeholder="Nhập lại mật khẩu">
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-user-plus me-2"></i>Đăng ký
                        </button>
                    </div>

                    <div class="text-center my-3">
                        <span class="text-muted">Hoặc đăng ký với</span>
                    </div>

                    <div class="d-grid gap-2">
                        <a href="{{ route('auth.redirect', 'google') }}" class="btn btn-danger">
                            <i class="fa fa-google me-2"></i>Đăng ký với Google
                        </a>
                        <a href="{{ route('auth.redirect', 'github') }}" class="btn btn-dark">
                            <i class="fa fa-github me-2"></i>Đăng ký với GitHub
                        </a>
                    </div>
                </div>
                <div class="modal-footer justify-content-center">
                    <p class="mb-0">Đã có tài khoản?
                        <a href="#" class="text-primary" data-bs-target="#modalToggleLogin" data-bs-toggle="modal" data-bs-dismiss="modal">
                            Đăng nhập ngay
                        </a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</div>
@endguest