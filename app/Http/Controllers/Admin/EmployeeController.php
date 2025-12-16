<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\EditProfileRequest;
use App\Models\Admin;
use DateTime;
use Illuminate\Http\Request;
use DB;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\Employee;

class EmployeeController extends Controller
{
    public function index()
    {
        $data = Admin::where('role', 0)->paginate(10);
        return view('admin.employee.index', [
            'title' => 'Danh sách nhân viên',
            'data' => $data
        ]);
    }

    public function edit(Admin $employee)
    {
        $title = 'Chỉnh sửa thông tin nhân viên';
        return view('admin.employee.edit', [
            'title' => $title,
            'employee' => $employee
        ]);
    }

    public function update(EditProfileRequest $request, Admin $employee)
    {
        $data = $request->validated();
        $dob = (new DateTime($request->dob));
        $data['dob'] = $dob;

        $employee->fill($data);
        $employee->save();

        return redirect()->route('admins.employees.index')->with('success', 'Cập nhật thành công!');
    }

    public function show(Admin $employee)
    {
        $title = 'Chi tiết nhân viên';
        return view('admin.employee.detail', [
            'title' => $title,
            'employee' => $employee
        ]);
    }

    public function destroy(Admin $employee)
    {
        try {
            DB::beginTransaction();
            
            // Xóa các đơn hàng được xử lý bởi nhân viên này
            DB::table('order_confirm')->where('admin_id', $employee->id)->delete();
            
            // Xóa nhân viên
            $employee->delete();
            
            DB::commit();
            return redirect()->route('admins.employees.index')->with('success', 'Xóa thành công!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('admins.employees.index')->with('error', 'Không thể xóa nhân viên này vì có dữ liệu liên quan!');
        }
    }

    public function create()
    {
        $title = 'Thêm nhân viên mới';
        return view('admin.employee.create', compact('title'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'gender' => 'required|in:0,1',
            'dob' => 'required|date',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
        ]);

        DB::beginTransaction();
        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'employee',
            ]);

            Employee::create([
                'user_id' => $user->id,
                'gender' => $request->gender,
                'dob' => $request->dob,
                'phone' => $request->phone,
                'address' => $request->address,
            ]);

            DB::commit();
            return redirect()->route('admins.employees.index')->with('success', 'Thêm nhân viên thành công');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Có lỗi xảy ra khi thêm nhân viên');
        }
    }
}
