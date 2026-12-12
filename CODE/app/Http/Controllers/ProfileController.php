<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        return view('profile.edit', ['user' => $request->user()]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'phone'    => ['required', 'regex:/^(0|\+84)[0-9]{9,10}$/'],
            'address'  => ['required', 'string', 'max:255'],
            'city'     => ['required', 'string', 'max:100'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ], [
            'phone.regex' => 'Vui lòng nhập số điện thoại Việt Nam hợp lệ (VD: 0901234567).',
        ]);

        // Bỏ trống mật khẩu = giữ nguyên.
        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }

        $user->update($data);

        return redirect()->route('profile.edit')
            ->with('success', 'Đã cập nhật thông tin tài khoản.');
    }
}
