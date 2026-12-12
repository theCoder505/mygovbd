<?php

namespace App\Http\Controllers;

use App\Models\ApostileDocument;
use App\Models\ApostileDocumentSection;
use App\Models\Apostille;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ApostilleController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search'));
        $status = $request->input('status');

        $apostilles = Apostille::with('documents')->when(auth()->user()->role != 1, function ($query) {
            $query->where('created_by', auth()->id());
        })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('reference_no', 'like', "%{$search}%")
                        ->orWhere('certificate_no', 'like', "%{$search}%")
                        ->orWhere('dsb_signature_name', 'like', "%{$search}%")
                        ->orWhere('seal_or_stamp_location', 'like', "%{$search}%");
                });
            })
            ->when($status !== null && $status !== '', function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->appends($request->query());

        return view('apostille.index', compact('apostilles', 'search', 'status'));
    }

    public function create()
    {
        return view('apostille.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateApostille($request);

        if ($request->hasFile('ministry_signature_image')) {
            $data['ministry_signature_image'] = $request->file('ministry_signature_image')->store('apostilles/signatures', 'public');
        }

        $data['created_by'] = auth()->id();
        $data['status'] = $data['status'] ?? 'Active';
        $data['is_generate_qr'] = $request->boolean('is_generate_qr', false);

        $apostille = Apostille::create($data);

        $this->syncDocuments($request, $apostille, false);

        return redirect()->route('apostille.index')->with('success', 'Apostille record created successfully.');
    }

    private function validateApostille(Request $request): array
    {
        return $request->validate([
            'reference_no' => ['nullable', 'string', 'max:255'],
            'certificate_no' => ['required', 'string', 'max:255', 'unique:apostilles,certificate_no,' . optional($request->route('apostille'))->id],
            'certificate_date' => ['required', 'date'],
            'dsb_signature_name' => ['required', 'string', 'max:255'],
            'seal_or_stamp_location' => ['required', 'string', 'max:255'],
            'acting_in_capacity_of' => ['required', 'string', 'max:255'],
            'certified_location' => ['nullable', 'string', 'max:255'],
            'ministry_signature_name' => ['nullable', 'string', 'max:255'],
            'digitally_signed_by' => ['nullable', 'string', 'max:255'],
            'ministry_signature_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png'],
            'status' => ['nullable', 'string', 'max:50'],
            'is_generate_qr' => ['nullable', 'boolean'],
            'documents' => ['nullable', 'array'],
            'documents.*.id' => ['nullable', 'integer'],
            'documents.*.document_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,pdf'],
            'documents.*.date' => ['nullable', 'date'],
            'documents.*.sections' => ['nullable', 'array'],
            'documents.*.sections.*.id' => ['nullable', 'integer'],
            'documents.*.sections.*.section_type' => ['nullable', 'string'],
            'documents.*.sections.*.dsb_sign_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png'],
            'documents.*.sections.*.date' => ['nullable', 'date'],
            'documents.*.sections.*.name' => ['nullable', 'string', 'max:255'],
            'documents.*.sections.*.designation' => ['nullable', 'string', 'max:255'],
            'documents.*.sections.*.location' => ['nullable', 'string', 'max:255'],
        ]);
    }

    /**
     * Create/update documents and their sections from the submitted payload.
     *
     * On update: a document/section row that has an existing `id` keeps its
     * current file(s) unless a new file was uploaded for it; a row with no
     * `id` is created new; any existing row not present in the payload
     * (i.e. its "Remove" button was used) is deleted.
     */
    private function syncDocuments(Request $request, Apostille $apostille, bool $isUpdate): void
    {
        if (!$request->has('documents')) {
            return;
        }

        $existingDocuments = $isUpdate ? $apostille->documents->keyBy('id') : collect();
        $keepDocumentIds = [];

        foreach ($request->documents as $index => $document) {
            $documentId = $document['id'] ?? null;
            $existingDocument = $documentId ? $existingDocuments->get((int) $documentId) : null;

            $documentData = [];

            if (array_key_exists('date', $document)) {
                $documentData['date'] = $document['date'] ?: null;
            }

            $imageFile = $request->file("documents.$index.document_image");
            if ($imageFile instanceof \Illuminate\Http\UploadedFile) {
                $documentData['front_page'] = $imageFile->store('apostilles/documents', 'public');

                if ($existingDocument && $existingDocument->front_page && Storage::disk('public')->exists($existingDocument->front_page)) {
                    Storage::disk('public')->delete($existingDocument->front_page);
                }
            }

            if ($existingDocument) {
                $existingDocument->update($documentData);
                $apostileDocument = $existingDocument;
            } else {
                if (empty($documentData['front_page']) && empty($documentData['date']) && empty($document['sections'])) {
                    continue;
                }

                $documentData['apostile_id'] = $apostille->id;
                $apostileDocument = ApostileDocument::create($documentData);
            }

            $keepDocumentIds[] = $apostileDocument->id;

            $existingSections = $isUpdate ? $apostileDocument->sections->keyBy('id') : collect();
            $keepSectionIds = [];

            foreach ($document['sections'] ?? [] as $secIndex => $section) {
                $sectionId = $section['id'] ?? null;
                $existingSection = $sectionId ? $existingSections->get((int) $sectionId) : null;

                $sectionData = [];

                if (!empty($section['section_type'])) {
                    $sectionData['section_type'] = $section['section_type'];
                }

                if (array_key_exists('date', $section)) {
                    $sectionData['date'] = $section['date'] ?: null;
                }

                if (array_key_exists('name', $section)) {
                    $sectionData['name'] = $section['name'] ?: null;
                }

                if (array_key_exists('designation', $section)) {
                    $sectionData['designation'] = $section['designation'] ?: null;
                }

                if (array_key_exists('location', $section)) {
                    $sectionData['location'] = $section['location'] ?: null;
                }

                if (false) {
                    $sectionData['designation'] = $section['designation'] ?: null;
                }

                $signFile = $request->file("documents.$index.sections.$secIndex.dsb_sign_image");
                if ($signFile instanceof \Illuminate\Http\UploadedFile) {
                    $sectionData['dsb_sign_image'] = $signFile->store('apostilles/sections', 'public');

                    if ($existingSection && $existingSection->dsb_sign_image && Storage::disk('public')->exists($existingSection->dsb_sign_image)) {
                        Storage::disk('public')->delete($existingSection->dsb_sign_image);
                    }
                }

                if ($existingSection) {
                    $existingSection->update($sectionData);
                    $keepSectionIds[] = $existingSection->id;
                } elseif (count($sectionData) > 0) {
                    $sectionData['apostile_document_id'] = $apostileDocument->id;
                    $keepSectionIds[] = ApostileDocumentSection::create($sectionData)->id;
                }
            }

            if ($isUpdate) {
                $sectionsToRemove = $existingSections->except($keepSectionIds);
                foreach ($sectionsToRemove as $section) {
                    if ($section->dsb_sign_image && Storage::disk('public')->exists($section->dsb_sign_image)) {
                        Storage::disk('public')->delete($section->dsb_sign_image);
                    }
                    $section->delete();
                }
            }
        }

        if ($isUpdate) {
            $documentsToRemove = $existingDocuments->except($keepDocumentIds);
            foreach ($documentsToRemove as $document) {
                $this->deleteDocumentFiles($document);
                $document->delete();
            }
        }
    }

    public function show($id)
    {
        $apostille = Apostille::with('documents.sections')->findOrFail($id);

        $publicVerificationUrl = route('apostille.public', $apostille->certificate_no);

        $qrCodeBase64 = null;
        if ($apostille->is_generate_qr) {
            $qrCodeBase64 = base64_encode(\SimpleSoftwareIO\QrCode\Facades\QrCode::format('png')->size(150)->generate($publicVerificationUrl));
        }

        return view('apostille.show', compact('apostille', 'qrCodeBase64', 'publicVerificationUrl'));
    }

    public function publicShow($certificateNo)
    {
        $apostille = Apostille::with('documents.sections')
            ->where('certificate_no', $certificateNo)
            ->where('status', 'Active')
            ->firstOrFail();

        $publicVerificationUrl = route('apostille.public', $apostille->certificate_no);

        $qrCodeBase64 = base64_encode(\SimpleSoftwareIO\QrCode\Facades\QrCode::format('png')->size(150)->generate($publicVerificationUrl));

        return view('apostille.public', compact('apostille', 'qrCodeBase64', 'publicVerificationUrl'));
    }
    public function pdf(Apostille $apostille)
    {
        $apostille->load('documents');

        $qrUrl = route('apostille.public', $apostille->certificate_no);
        $qrCodeBase64 = base64_encode(\SimpleSoftwareIO\QrCode\Facades\QrCode::format('png')->size(150)->generate($qrUrl));

        // mPDF Config & Custom Font Settings
        $defaultConfig = (new \Mpdf\Config\ConfigVariables())->getDefaults();
        $fontDirs = $defaultConfig['fontDir'];

        $defaultFontConfig = (new \Mpdf\Config\FontVariables())->getDefaults();
        $fontData = $defaultFontConfig['fontdata'];
        //  return view('apostille.pdf', compact('apostille', 'qrCodeBase64'));
        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'margin_left' => 10,
            'margin_right' => 10,
            'margin_top' => 10,
            'margin_bottom' => 10,
            // custom font folder integration
            'fontDir' => array_merge($fontDirs, [
                public_path('fonts'),
            ]),
            // register Times New Roman
            'fontdata' => $fontData + [
                'timesnewroman' => [
                    'R' => 'times.ttf',
                    'B' => 'timesbd.ttf',
                    'I' => 'timesi.ttf',
                    'BI' => 'timesbi.ttf',
                ]
            ],
            'default_font' => 'timesnewroman' // default font set
        ]);

        $html = view('apostille.pdf', compact('apostille', 'qrCodeBase64', 'qrUrl'))->render();
        $mpdf->WriteHTML($html);

        $filename = 'Apostille-Bangladesh.pdf';

        // render the PDF in the browser
        // return response($mpdf->Output($filename, 'I'), 200, [
        //     'Content-Type' => 'application/pdf',
        //     'Content-Disposition' => 'inline; filename="' . $filename . '"',
        // ]);

        return response($mpdf->Output('', 'S'), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function edit(Apostille $apostille)
    {
        return view('apostille.edit', compact('apostille'));
    }

    public function update(Request $request, Apostille $apostille)
    {
        $data = $this->validateApostille($request);

        if ($request->hasFile('ministry_signature_image')) {
            if ($apostille->ministry_signature_image && Storage::disk('public')->exists($apostille->ministry_signature_image)) {
                Storage::disk('public')->delete($apostille->ministry_signature_image);
            }
            $data['ministry_signature_image'] = $request->file('ministry_signature_image')->store('apostilles/signatures', 'public');
        }

        $data['status'] = $data['status'] ?? $apostille->status;
        $data['is_generate_qr'] = $request->boolean('is_generate_qr', false);

        $apostille->update($data);

        if ($request->has('documents')) {
            $apostille->load('documents.sections');
            $this->syncDocuments($request, $apostille, true);
        }

        return redirect()->route('apostille.index')->with('success', 'Apostille record updated successfully.');
    }

    private function deleteDocumentFiles(ApostileDocument $document): void
    {
        foreach ($document->sections as $section) {
            if ($section->dsb_sign_image && Storage::disk('public')->exists($section->dsb_sign_image)) {
                Storage::disk('public')->delete($section->dsb_sign_image);
            }
        }

        if ($document->front_page && Storage::disk('public')->exists($document->front_page)) {
            Storage::disk('public')->delete($document->front_page);
        }

        if ($document->back_page && Storage::disk('public')->exists($document->back_page)) {
            Storage::disk('public')->delete($document->back_page);
        }
    }

    public function destroy(Apostille $apostille)
    {
        if ($apostille->ministry_signature_image && Storage::disk('public')->exists($apostille->ministry_signature_image)) {
            Storage::disk('public')->delete($apostille->ministry_signature_image);
        }

        foreach ($apostille->documents as $document) {
            $this->deleteDocumentFiles($document);
        }

        $apostille->delete();

        return redirect()->route('apostille.index')->with('success', 'Apostille record deleted successfully.');
    }
}
