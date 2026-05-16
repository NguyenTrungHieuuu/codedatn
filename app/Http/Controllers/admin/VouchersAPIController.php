<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\VouchersRequest;
use App\Models\User;
use App\Models\Vouchers;
use Carbon\Carbon;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\VouchersRequest;
// use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class VouchersAPIController extends Controller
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

        $vouchers = Vouchers::all();

        return view('admin.voucher.add-voucher', compact('vouchers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(VouchersRequest $request)
    {
        try {
            $this->authorize('manageAdmin', Auth::user());
        } catch (AuthorizationException $e) {
        }

        $start = $request->start_date;
        $end = $request->end_date;

        // convert date -> timestamp
        // dùng datetime local
        $start_date = Carbon::parse($start)->format('Y-m-d H:i:s');
        $end_date = Carbon::parse($end)->format('Y-m-d H:i:s');

        $add = Vouchers::create([
            'voucher_code' => $request->voucher_code,
            'voucher_price' => $request->voucher_price,
            'voucher_desc' => $request->voucher_desc,
            'start_date' => $start_date,
            'end_date' => $end_date,
        ]);


        broadcast(new VoucherEvent($add, 'create'))->toOthers();

        return response()->json($add);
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

        $vouchers = Vouchers::query()->findOrFail($id );

        return response()->json([
            'message' => 'show',
            'data' => $vouchers
        ]);
    }

    public function edit($id){
        $find = Vouchers::findOrFail($id);
        $vouchers = Vouchers::all();
        return view('admin.voucher.update-voucher',compact('vouchers', 'find'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(VouchersRequest $request,$id)
    {

        try {
            $this->authorize('manageAdmin', Auth::user());
        } catch (AuthorizationException $e) {
        }

        $start = $request->start_date;
        $end = $request->end_date;

        // convert date -> timestamp
        $start_date = Carbon::parse($start)->format('Y-m-d H:i:s');
        $end_date = Carbon::parse($end)->format('Y-m-d H:i:s');

        $voucher = Vouchers::findOrFail($id);

        $voucher->update([
            'voucher_code' => $request->voucher_code,
            'voucher_price' => $request->voucher_price,
            'start_date' => $start_date,
            'end_date' => $end_date
        ]);

        broadcast(new VoucherEvent($voucher, 'update'))->toOthers();

        return response()->json($voucher);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $this->authorize('manageAdmin', Auth::user());
        } catch (AuthorizationException $e) {
        }

        $vouchers = Vouchers::find($id)->delete();
        broadcast(new VoucherEvent($vouchers, 'delete'))->toOthers();

        return response()->json(['message' => 'Xóa thành công!']);
    }

}
