<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\EditProfileRequest;
use App\Models\User;
use App\Models\Bill;
use App\Models\Rate;
use DateTime;
use Illuminate\Http\Request;
use DB;

class UserController extends Controller
{
    public function index()
    {
        $data = User::paginate(10);
        return view('admin.user.index', [
            'title' => 'Danh sách khách hàng',
            'data' => $data
        ]);
    }

    public function edit(User $user)
    {
        $title = 'Chỉnh sửa thông tin khách hàng';
        return view('admin.user.edit', [
            'title' => $title,
            'user' => $user
        ]);
    }

    public function update(EditProfileRequest $request, User $user)
    {
        $data = $request->validated();
        $dob = (new DateTime($request->dob));
        $data['dob'] = $dob;

        $user->fill($data);
        $user->save();

        return redirect()->route('admins.users.index')->with('success', 'Cập nhật thành công!');
    }

    public function show(User $user)
    {
        $title = 'Chi tiết khách hàng';
        return view('admin.user.detail', [
            'title' => $title,
            'user' => $user
        ]);
    }

    public function destroy(User $user)
    {
        try {
            DB::beginTransaction();
            
            // Xóa các đánh giá của user
            Rate::where('user_id', $user->id)->delete();
            
            // Xóa các đơn hàng của user
            Bill::where('user_id', $user->id)->delete();
            
            // Xóa các tin nhắn chat của user
            \App\Models\ChatMessage::where('user_id', $user->id)->delete();
            
            // Xóa các tin nhắn messages của user (nếu có model Message)
            if (class_exists('App\\Models\\Message')) {
                \App\Models\Message::where('user_id', $user->id)->delete();
            }
            
            // Xóa user
            $user->delete();
            
            DB::commit();
            return redirect()->route('admins.users.index')->with('success', 'Xóa thành công!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('admins.users.index')->with('error', 'Không thể xóa user này vì có dữ liệu liên quan!');
        }
    }
}
