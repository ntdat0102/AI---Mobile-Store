@extends('admin.layouts.master')

@section('content')
    <div class="card">
        <form class="form-horizontal" action="{{ route('admins.employees.update', $employee->id) }}" method="post">
            @csrf
            @method('PUT')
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
                            value="{{ $employee->name }}">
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
                            value="{{ $employee->email }}" readonly>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-3 control-label" for="gender">Giới tính</label>
                    <div class="col-md-6">
                        <select class="form-control" id="gender" name="gender">
                            <option value="1" {{ $employee->gender ? 'selected' : '' }}>Nam</option>
                            <option value="0" {{ !$employee->gender ? 'selected' : '' }}>Nữ</option>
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
                        <input type="date" class="form-control" id="dob" name="dob"
                            value="{{ date('Y-m-d', strtotime($employee->dob)) }}">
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
                            value="{{ $employee->phone }}">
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
                        <textarea class="form-control" id="address" placeholder="Nhập địa chỉ" rows="3" name="address">{{ $employee->address }}</textarea>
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
                            Cập nhật
                        </button>
                        <a href="{{ route('admins.employees.index') }}" class="btn btn-warning">Quay lại</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection 