<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\PoliceClearance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class PoliceClearanceController extends Controller
{
    /** Service charge (Tk) deducted on every create and update by non-admin users. */
    const SERVICE_CHARGE = 100;

    const CERTIFICATE_TYPES = ['Police Clearance'];
    const TITLES = ['Mr.', 'Mrs.', 'Ms.', 'Dr.'];
    const RELATIONS = ['Son of', 'Daughter of', 'Wife of'];

    public function index(Request $request)
    {
       $query = $this->scoped()->latest();

if (auth()->user()->role != 1) {
    $query->where('created_by', auth()->id());
}

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('ref_no', 'like', "%{$search}%")
                    ->orWhere('pass_no', 'like', "%{$search}%");
            });
        }

        if (in_array($request->input('status'), ['Active', 'Inactive'], true)) {
            $query->where('status', $request->input('status'));
        }

        $clearances = $query->paginate(10)->withQueryString();

        return view('police-clearance.index', compact('clearances'));
    }

    public function create(Request $request)
    {
        $record = null;

        // "Copy" action: prefill the form from an existing record, but generate a new ref number
        if ($request->filled('copy')) {
            $record = $this->scoped()->findOrFail($request->copy);
            $record = $record->replicate(['ref_no', 'certificate_id']);
        }

        return $this->formView($record);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, true);

        if (!$this->hasBalance()) {
            return back()->withInput()->with('error', 'Your balance is low, Please recharge your account');
        }

        DB::transaction(function () use ($data) {
            $this->charge();

            PoliceClearance::create($data + [
                'certificate_id' => bin2hex(random_bytes(12)),
                'status' => 'Active',
                'created_by' => auth()->id(),
            ]);
        });

        return redirect()->route('police-clearance.index')->with('success', 'Police clearance certificate generated successfully.');
    }

    public function show($id)
    {
        $record = $this->scoped()->findOrFail($id);

        return view('police-clearance.certificate', $this->certificateData($record));
    }

    public function edit($id)
    {
        $record = $this->scoped()->findOrFail($id);

        return $this->formView($record);
    }

    public function update(Request $request, $id)
    {
        $record = $this->scoped()->findOrFail($id);
        $data = $this->validated($request, false);

        if (!$this->hasBalance()) {
            return back()->withInput()->with('error', 'Your balance is low, Please recharge your account');
        }

        DB::transaction(function () use ($record, $data) {
            $this->charge();
            $record->update($data);
        });

        return redirect()->route('police-clearance.index')->with('success', 'Police clearance certificate updated successfully.');
    }

    public function toggleStatus($id)
    {
        $record = $this->scoped()->findOrFail($id);
        $record->update(['status' => $record->status === 'Active' ? 'Inactive' : 'Active']);

        return back()->with('success', 'Status updated successfully.');
    }

    public function destroy($id)
    {
        $this->scoped()->findOrFail($id)->delete();

        return redirect()->route('police-clearance.index')->with('success', 'Police clearance certificate deleted successfully.');
    }

    public function pdf($id)
    {
        $record = $this->scoped()->findOrFail($id);

        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'default_font' => 'solaimanlipi',
            'format' => [210, 300],
        ]);

        $html = view('police-clearance.certificate', $this->certificateData($record, true))->render();
        $mpdf->WriteHTML($html);

     return response($mpdf->Output("Police-Clearance-" . $record->ref_no, 'I'), 200, [
        'Content-Type' => 'application/pdf',
        'Content-Disposition' => 'inline; filename="' . "Police-Clearance-" . $record->ref_no . '.pdf' . '"',
    ]);
        return $mpdf->Output('Police-Clearance-' . $record->ref_no . '.pdf', 'D');
    }

    /** Public verification page, opened from the QR code on the certificate. */
    public function verify($certificateId)
    {
        $record = PoliceClearance::where('certificate_id', $certificateId)->firstOrFail();

        return view('police-clearance.public-certificate', $this->certificateData($record));
    }

    private function formView(?PoliceClearance $record)
    {
        return view('police-clearance.form', [
            'record' => $record,
            'refNo' => $record?->ref_no ?? $this->generateRefNo(),
            'types' => self::CERTIFICATE_TYPES,
            'titles' => self::TITLES,
            'relations' => self::RELATIONS,
            'charge' => self::SERVICE_CHARGE,
        ]);
    }

    private function certificateData(PoliceClearance $record, bool $pdf = false): array
    {
        $verifyUrl = route('police-clearance.verify', $record->certificate_id);

        return [
            'record' => $record,
            'pdf' => $pdf,
            'qrCodeBase64' => base64_encode(QrCode::format('png')->size(150)->generate($verifyUrl)),
        ];
    }

    private function scoped()
    {
        $query = PoliceClearance::query();

        if (auth()->user()->role != 1) {
            $query->where('created_by', auth()->id());
        }

        return $query;
    }

    private function validated(Request $request, bool $creating): array
    {
        $rules = [
            'certificate_type' => ['required', 'in:' . implode(',', self::CERTIFICATE_TYPES)],
            'title' => ['required', 'in:' . implode(',', self::TITLES)],
            'relation' => ['required', 'in:' . implode(',', self::RELATIONS)],
            'full_name' => ['required', 'string', 'max:255'],
            'father_name' => ['nullable', 'string', 'max:255'],
            'village_area' => ['nullable', 'string', 'max:255'],
            'post_office' => ['nullable', 'string', 'max:255'],
            'post_code' => ['nullable', 'string', 'max:20'],
            'district' => ['nullable', 'string', 'max:255'],
            'police_station' => ['nullable', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:100'],
            'pass_no' => ['required', 'string', 'max:50'],
            'issue_date' => ['nullable', 'date'],
            'publish_date' => ['required', 'date'],
            'issued_at' => ['nullable', 'string', 'max:255'],
        ];

        if ($creating) {
            $rules['ref_no'] = ['required', 'string', 'max:20', 'unique:police_clearances,ref_no'];
        }

        return $request->validate($rules);
    }




private function generateRefNo(): string
{
    do {
        // প্রথমে '1' ফিক্সড, এরপর ২টি র‍্যান্ডম ডিজিট (0-9) এবং ৪টি র‍্যান্ডম ক্যাপিটাল লেটার (A-Z)
        $numbers = (string) random_int(10, 99);
        $letters = Str::upper(Str::random(3));
        
        // যদি লেটারের ভেতরে র‍্যান্ডমলি কোনো সংখ্যা চলে আসে তা এড়াতে চাইলে নিচের লাইনটি ব্যবহার করুন:
        // $letters = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, 4);

        // প্রথম '1' ঠিক রেখে বাকি ২টি নম্বর ও ৪টি লেটার এলোমেলোভাবে সাজানো (যেমন: 1A8K9PQ)
        $refNo = '1B' . str_shuffle($numbers . $letters);

    } while (PoliceClearance::where('ref_no', $refNo)->exists());

    return $refNo;
}
    /** Admins are not charged; other users need the service charge in their balance. */
    private function hasBalance(): bool
    {
        return auth()->user()->role == 1 || total_amount() >= self::SERVICE_CHARGE;
    }

    private function charge(): void
    {
        if (auth()->user()->role == 1) {
            return;
        }

        Order::create([
            'user_id' => auth()->id(),
            'amount' => self::SERVICE_CHARGE,
        ]);
    }
}
