@extends('admin.layouts.master')

@section('content')
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">
                {{ $title }}
            </h4>
        </div>
        <div class="card-content">
            <div class="form-group">
                <label class="col-md-3 control-label">Tên khách hàng</label>
                <div class="col-md-6">
                    <p class="form-control-static">{{ $user->name }}</p>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3 control-label">Email</label>
                <div class="col-md-6">
                    <p class="form-control-static">{{ $user->email }}</p>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3 control-label">Giới tính</label>
                <div class="col-md-6">
                    <p class="form-control-static">{{ $user->gender_name }}</p>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3 control-label">Ngày sinh</label>
                <div class="col-md-6">
                    <p class="form-control-static">{{ date('d-m-Y', strtotime($user->dob)) }}</p>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3 control-label">Số điện thoại</label>
                <div class="col-md-6">
                    <p class="form-control-static">{{ $user->phone }}</p>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3 control-label">Địa chỉ</label>
                <div class="col-md-6">
                    <p class="form-control-static">{{ $user->address }}</p>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3 control-label">Ngày tạo</label>
                <div class="col-md-6">
                    <p class="form-control-static">{{ $user->created_at }}</p>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <div class="form-group">
                <label class="col-md-3"></label>
                <div class="col-md-6">
                    <a href="{{ route('admins.users.edit', $user->id) }}" class="btn btn-info">
                        Chỉnh sửa
                    </a>
                    <a href="{{ route('admins.users.index') }}" class="btn btn-warning">Quay lại</a>
                </div>
            </div>
        </div>
    </div>
@endsection 