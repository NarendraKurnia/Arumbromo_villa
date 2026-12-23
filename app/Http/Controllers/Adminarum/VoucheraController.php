<?php  
namespace App\Http\Controllers\Adminarum;  
use App\Http\Controllers\Controller; 
use Illuminate\Http\Request; 
use Illuminate\Validation\Rule; 
use Illuminate\Support\Facades\DB;  
class VoucheraController extends Controller 
    {     
    public function index(Request $request)     {         
        $title = 'Manajemen Voucher';          
        $query = DB::table('vouchers');          
        if ($request->filled('search')) {             
            $search = $request->search;              
            $query->where(function ($q) use ($search) {                 
                $q->where('code', 'like', "%{$search}%")                   
                ->orWhere('name', 'like', "%{$search}%");             
                });         
                }          
                if ($request->filled('status')) {             
                    $query->where('status', $request->status);         
                    }          
                    $vouchers = $query->orderBy('id', 'desc')             
                    ->paginate(10)             
                    ->withQueryString();          
                    $totalVoucher = DB::table('vouchers')->count();          
                    $voucherAktif = DB::table('vouchers')             
                    ->where('status', 'active')             
                    ->count();          
                    $voucherTidakAktif = DB::table('vouchers')             
                    ->where('status', 'inactive')             
                    ->count();          
               $content = 'adminarum.voucher.index';

        return view('adminarum.layout.wrapper', compact(
            'title',
            'content',
            'vouchers',
            'totalVoucher',
            'voucherAktif',
            'voucherTidakAktif'
        )); }      
        public function create()     
        {         
            $title = 'Tambah Voucher';          $content = 'adminarum.voucher.create';

return view('adminarum.layout.wrapper', compact('title', 'content'));     }      public function store(Request $request)     {         $request->merge([             'code' => strtoupper(trim($request->code)),         ]);          $validated = $request->validate([             'code' => 'required|string|max:50|unique\:vouchers,code',             'name' => 'required|string|max:150',             'description' => 'nullable|string',             'discount_type' => 'required|in\:percentage,fixed',             'discount_value' => 'required|numeric|min:0.01',             'max_discount' => 'nullable|numeric|min:0',             'min_booking_amount' => 'nullable|numeric|min:0',             'usage_limit' => 'nullable|integer|min:1',             'usage_per_user' => 'nullable|integer|min:1',             'start_date' => 'required|date',             'end_date' => 'required|date|after_or_equal\:start_date',             'status' => 'required|in\:active,inactive',         ]);          if (             $validated['discount_type'] === 'percentage' &&             $validated['discount_value'] > 100         ) {             return back()->withInput()                 ->withErrors(['discount_value' => 'Diskon persentase maksimal 100%.']);         }          DB::table('vouchers')->insert([             'code' => $validated['code'],             'name' => $validated['name'],             'description' => $validated['description'] ?? null,             'discount_type' => $validated['discount_type'],             'discount_value' => $validated['discount_value'],             'max_discount' => $validated['max_discount'] ?? null,             'min_booking_amount' => $validated['min_booking_amount'] ?? 0,             'usage_limit' => $validated['usage_limit'] ?? null,             'usage_per_user' => $validated['usage_per_user'] ?? 1,             'used_count' => 0,             'start_date' => $validated['start_date'],             'end_date' => $validated['end_date'],             'status' => $validated['status'],             'created_at' => now(),             'updated_at' => now(),         ]);          return redirect()->route('adminarum.voucher.index')             ->with('success', 'Voucher berhasil ditambahkan.');     }      public function show($id)     {         $title = 'Detail Voucher';          $voucher = DB::table('vouchers')             ->where('id', $id)             ->first();          if (!$voucher) {             return redirect()->route('adminarum.voucher.index')                 ->with('error', 'Data voucher tidak ditemukan.');         }          return view('adminarum.voucher.show', compact('title', 'voucher'));     }      public function edit($id)     {         $title = 'Edit Voucher';          $voucher = DB::table('vouchers')             ->where('id', $id)             ->first();          if (!$voucher) {             return redirect()->route('adminarum.voucher.index')                 ->with('error', 'Data voucher tidak ditemukan.');         }          return view('adminarum.voucher.edit', compact('title', 'voucher'));     }      public function update(Request $request, $id)     {         $voucher = DB::table('vouchers')->where('id', $id)->first();          if (!$voucher) {             return redirect()->route('adminarum.voucher.index')                 ->with('error', 'Data voucher tidak ditemukan.');         }          $request->merge([             'code' => strtoupper(trim($request->code)),         ]);          $validated = $request->validate([             'code' => [                 'required',                 'string',                 'max:50',                 Rule::unique('vouchers', 'code')->ignore($id),             ],             'name' => 'required|string|max:150',             'description' => 'nullable|string',             'discount_type' => 'required|in\:percentage,fixed',             'discount_value' => 'required|numeric|min:0.01',             'max_discount' => 'nullable|numeric|min:0',             'min_booking_amount' => 'nullable|numeric|min:0',             'usage_limit' => 'nullable|integer|min:1',             'usage_per_user' => 'nullable|integer|min:1',             'start_date' => 'required|date',             'end_date' => 'required|date|after_or_equal\:start_date',             'status' => 'required|in\:active,inactive',         ]);          if (             $validated['discount_type'] === 'percentage' &&             $validated['discount_value'] > 100         ) {             return back()->withInput()                 ->withErrors(['discount_value' => 'Diskon persentase maksimal 100%.']);         }          DB::table('vouchers')->where('id', $id)->update([             'code' => $validated['code'],             'name' => $validated['name'],             'description' => $validated['description'] ?? null,             'discount_type' => $validated['discount_type'],             'discount_value' => $validated['discount_value'],             'max_discount' => $validated['max_discount'] ?? null,             'min_booking_amount' => $validated['min_booking_amount'] ?? 0,             'usage_limit' => $validated['usage_limit'] ?? null,             'usage_per_user' => $validated['usage_per_user'] ?? 1,             'start_date' => $validated['start_date'],             'end_date' => $validated['end_date'],             'status' => $validated['status'],             'updated_at' => now(),         ]);          return redirect()->route('adminarum.voucher.index')             ->with('success', 'Voucher berhasil diperbarui.');     }      public function destroy($id)     {         $voucher = DB::table('vouchers')->where('id', $id)->first();          if (!$voucher) {             return redirect()->route('adminarum.voucher.index')                 ->with('error', 'Data voucher tidak ditemukan.');         }          $sudahDigunakan = DB::table('bookings')             ->where('voucher_id', $id)             ->exists();          if ($sudahDigunakan) {             return redirect()->route('adminarum.voucher.index')                 ->with('error', 'Voucher tidak dapat dihapus karena sudah digunakan pada transaksi booking.');         }          DB::table('vouchers')->where('id', $id)->delete();          return redirect()->route('adminarum.voucher.index')             ->with('success', 'Voucher berhasil dihapus.');     } }
