@extends('admin.layouts.master')

@section('content')
    <div class="card">
        <form class="form-horizontal" action="{{ route('admins.employees.store') }}" method="post">
            @csrf
            <div class="card-header">
                <h4 class="card-title">
                    {{ $title }}
                </h4>
            </div>
            <div class="card-content">
                <div class="form-group">
                    <label class="col-md-3 control-label" for="name">Tên nhân viên</label>
                    <div class="col-md-6">
                        <input type="text" placeholder="Nhập tên nhân viên" class="form-control" id="name" name="name"
                            value="{{ old('name') }}">
                        @error('name')
                            <span style='color: red;'>
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-3 control-label" for="email">Email</label>
                    <div class="col-md-6">
                        <input type="email" placeholder="Nhập email" class="form-control" id="email" name="email"
                            value="{{ old('email') }}">
                        @error('email')
                            <span style='color: red;'>
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-3 control-label" for="password">Mật khẩu</label>
                    <div class="col-md-6">
                        <input type="password" placeholder="Nhập mật khẩu" class="form-control" id="password"
                            name="password">
                        @error('password')
                            <span style='color: red;'>
                                {{ $message }}
                            </span>
                        @enderror
                        </div>
                        </div>
                <div class="form-group">
                    <label class="col-md-3 control-label" for="password_confirmation">Xác nhận mật khẩu</label>
                    <div class="col-md-6">
                        <input type="password" placeholder="Nhập lại mật khẩu" class="form-control"
                            id="password_confirmation" name="password_confirmation">
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-3 control-label" for="gender">Giới tính</label>
                    <div class="col-md-6">
                        <select class="form-control" id="gender" name="gender">
                            <option value="1" {{ old('gender') == 1 ? 'selected' : '' }}>Nam</option>
                            <option value="0" {{ old('gender') == 0 ? 'selected' : '' }}>Nữ</option>
                        </select>
                    @error('gender')
                        <span style='color: red;'>
                            {{ $message }}
                        </span>
                    @enderror
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-3 control-label" for="dob">Ngày sinh</label>
                    <div class="col-md-6">
                        <input type="date" class="form-control" id="dob" name="dob" value="{{ old('dob') }}">
                        @error('dob')
                            <span style='color: red;'>
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-3 control-label" for="phone">Số điện thoại</label>
                    <div class="col-md-6">
                        <input type="text" placeholder="Nhập số điện thoại" class="form-control" id="phone" name="phone"
                            value="{{ old('phone') }}">
                        @error('phone')
                            <span style='color: red;'>
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-3 control-label" for="address">Địa chỉ</label>
                    <div class="col-md-6">
                        <textarea class="form-control" id="address" placeholder="Nhập địa chỉ" rows="3"
                            name="address">{{ old('address') }}</textarea>
                        @error('address')
                            <span style='color: red;'>
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <div class="form-group">
                    <label class="col-md-3"></label>
                    <div class="col-md-6">
                        <button type="submit" class="btn btn-info">
                            Thêm mới
                        </button>
                        <a href="{{ route('admins.employees.index') }}" class="btn btn-warning">Quay lại</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
