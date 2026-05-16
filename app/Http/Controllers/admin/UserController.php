<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
// use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        try {
            $this->authorize('manageAdmin', Auth::user());
        } catch (AuthorizationException $e) {
        }


        $list = User::where('role_id', '=', 3)->get();
        return view('admin.user.list-user', compact('list'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $list = User::all();
        return view('admin.user.add-user', compact('list'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request)
{
    try {
        $this->authorize('manageAdmin', Auth::user());
    } catch (AuthorizationException $e) {
        return redirect()->back()->with('error', 'Unauthorized action.');
    }

    // Tạo mới user
    $create = User::create([
        'action' => $request->action,
        'username' => $request->username,
        'phone' => $request->phone,
        'address' => $request->address,
        'email' => $request->email,
        'password' => bcrypt($request->password), // Hash mật khẩu
        'birthday' => $request->birthday,
        'role_id' => $request->role_id,
        'gender' => $request->gender 
    ]);

    // Kiểm tra và xử lý ảnh avatar
    if ($request->hasFile('avatar')) {
        $file = $request->file('avatar');

        // Chọn đường dẫn thư mục
        $destinationPath = public_path('upload');

        // Đặt tên file (sử dụng thời gian để tránh tên trùng lặp)
        $fileName = time() . '_' . $file->getClientOriginalName();

        // Di chuyển file từ thư mục tạm thời vào thư mục upload
        $file->move($destinationPath, $fileName);

        // Lưu đường dẫn vào cột 'avatar' trong database
        $create->avatar = 'upload/' . $fileName;
        $create->save();
    }

    // Redirect thành công
    return redirect()->route('user.index')->with('success', 'Thêm account thành công');
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $this->authorize('manageAdmin', Auth::user());
        } catch (AuthorizationException $e) {
        }
        $user = User::where('user_id', $id)->get();
        return response()->json([
            'message' => 'user id',
            'data' => $user
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserRequest $request, string $id)
    {

        try {
            $this->authorize('manageAdmin', Auth::user());
        } catch (AuthorizationException $e) {
        }

        $user = User::where('user_id', $id)->update([
            'email' => $request->email,
            'password' => $request->password,
        ]);

        return response()->json([
            'message' => 'update',
            'data' => $user
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $this->authorize('manageAdmin', Auth::user());
        } catch (AuthorizationException $e) {
        }
        // $user = User::delete($id);

        // return response()->json([
        //     'message' => 'delete',
        //     'data' => $user
        // ]);
    }
}
