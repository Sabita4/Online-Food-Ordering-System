<?php

namespace App\Http\Controllers;

use App\Models\Voucher;
use Carbon\Carbon;
use Illuminate\Http\Request;

class VoucherController extends Controller
{
    public function index()
    {
        $vouchers = Voucher::all();
        // dd($vouchers);
        return view('vouchers.index', compact('vouchers'));
    }


    public function apply(Request $request)
    {
        // dd($request->all());
        $voucher = Voucher::where('code', $request['code'])->first();
        // dd($voucher);
        if ($voucher->discount_value > $request->totprice) {
            return back()->with('error', 'Voucher code cannot be applied');
        }
        if (!$voucher) {
            return back()->with('error', 'Voucher not found');
        }

        $today = Carbon::today();

        // check expiry
        if ($today->gt($voucher->valid_until)) {
            return back()->with('error', 'Voucher has expired');
        }

        // if you only have `discount`
        return back()->with([
            'success' => 'Voucher applied! Discount: ' . $voucher->discount_value,
            'code' => $voucher->code
        ]);
    }
}
