<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pemetaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PemetaanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $pemetaans = Pemetaan::query()
            ->when($search, function ($q) use ($search) {
                $q->where(function ($qq) use ($search) {
                    $qq->where('nama', 'like', "%{$search}%")
                       ->orWhere('jalan_diperbaiki', 'like', "%{$search}%")
                       ->orWhere('pt', 'like', "%{$search}%")
                       ->orWhere('rt', 'like', "%{$search}%")
                       ->orWhere('rw', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pemetaan.index', compact('pemetaans', 'search'));
    }

    public function create()
    {
        return view('admin.pemetaan.create');
    }

    public function store(Request $request)
    {
        // Normalize comma decimals to dots for lat/lng (locale-safe)
        if ($request->has('latitude')) {
            $request->merge(['latitude' => is_string($request->latitude) ? str_replace(',', '.', $request->latitude) : $request->latitude]);
        }
        if ($request->has('longitude')) {
            $request->merge(['longitude' => is_string($request->longitude) ? str_replace(',', '.', $request->longitude) : $request->longitude]);
        }
        // Normalize Indonesian formatted currency (e.g. "8.456.332,125") to PHP float string ("8456332.125")
        if ($request->filled('nilai')) {
            $rawNilai = $request->input('nilai');
            if (is_string($rawNilai)) {
                // remove thousand separators (.), spaces and NBSP then change decimal separator , -> .
                $normal = str_replace(['.', ' ', "\xc2\xa0"], ['', '', ''], $rawNilai);
                $normal = str_replace(',', '.', $normal);
                $normal = $normal === '' ? null : $normal;
                $request->merge(['nilai' => $normal]);
            }
        }
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'jalan_diperbaiki' => 'nullable|string',
            'panjang_jalan' => 'nullable|numeric',
            'lebar_perkerasan' => 'nullable|numeric',
            'fungsional' => 'nullable|string|max:255',
            'efektif' => 'nullable|string|max:255',
            'jenis_perkerasan' => 'nullable|string|max:255',
            'ac_wc' => 'nullable|string|max:255',
            'ac_bc' => 'nullable|string|max:255',
            'paket' => 'nullable|string|max:255',
            'no_kontrak' => 'nullable|string|max:255',
            'nilai' => 'nullable|numeric|min:0',
            'lebar_jalan' => 'nullable|numeric',
            'pt' => 'nullable|string|max:255',
            'data_pembangunan' => 'nullable|string',
            'rt' => 'nullable|string',
            'rw' => 'nullable|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'dokumen' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        if ($request->hasFile('dokumen')) {
            $file = $request->file('dokumen');
            $path = $file->store('dokumen', 'public');
            $data['dokumen'] = $path;
        }

        Pemetaan::create($data);

        return redirect()->route('admin.pemetaan.index')->with('success', 'Data berhasil ditambahkan.');
    }

    public function edit(Pemetaan $pemetaan)
    {
        return view('admin.pemetaan.edit', compact('pemetaan'));
    }

    public function update(Request $request, Pemetaan $pemetaan)
    {
        // Normalize comma decimals to dots for lat/lng (locale-safe)
        if ($request->has('latitude')) {
            $request->merge(['latitude' => is_string($request->latitude) ? str_replace(',', '.', $request->latitude) : $request->latitude]);
        }
        if ($request->has('longitude')) {
            $request->merge(['longitude' => is_string($request->longitude) ? str_replace(',', '.', $request->longitude) : $request->longitude]);
        }
        // Normalize Indonesian formatted currency to PHP float string
        if ($request->filled('nilai')) {
            $rawNilai = $request->input('nilai');
            if (is_string($rawNilai)) {
                $normal = str_replace(['.', ' ', "\xc2\xa0"], ['', '', ''], $rawNilai);
                $normal = str_replace(',', '.', $normal);
                $normal = $normal === '' ? null : $normal;
                $request->merge(['nilai' => $normal]);
            }
        }
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'jalan_diperbaiki' => 'nullable|string',
            'panjang_jalan' => 'nullable|numeric',
            'lebar_perkerasan' => 'nullable|numeric',
            'fungsional' => 'nullable|string|max:255',
            'efektif' => 'nullable|string|max:255',
            'jenis_perkerasan' => 'nullable|string|max:255',
            'ac_wc' => 'nullable|string|max:255',
            'ac_bc' => 'nullable|string|max:255',
            'paket' => 'nullable|string|max:255',
            'no_kontrak' => 'nullable|string|max:255',
            'nilai' => 'nullable|numeric|min:0',
            'lebar_jalan' => 'nullable|numeric',
            'pt' => 'nullable|string|max:255',
            'data_pembangunan' => 'nullable|string',
            'rt' => 'nullable|string',
            'rw' => 'nullable|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'dokumen' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        if ($request->hasFile('dokumen')) {
            $file = $request->file('dokumen');
            $path = $file->store('dokumen', 'public');
            $data['dokumen'] = $path;
        }

        $pemetaan->update($data);

        return redirect()->route('admin.pemetaan.index')->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy(Pemetaan $pemetaan)
    {
        $pemetaan->delete();
        return redirect()->route('admin.pemetaan.index')->with('success', 'Data berhasil dihapus.');
    }

    public function show(Pemetaan $pemetaan)
    {
        return view('admin.pemetaan.show', compact('pemetaan'));
    }

    /**
     * Stream dokumen (foto/pdf) stored on the public disk.
     */
    public function dokumen(Pemetaan $pemetaan)
    {
        if (! $pemetaan->dokumen || ! Storage::disk('public')->exists($pemetaan->dokumen)) {
            abort(404);
        }

        $path = storage_path('app/public/' . $pemetaan->dokumen);
        if (! file_exists($path)) {
            abort(404);
        }

        $mime = mime_content_type($path) ?: 'application/octet-stream';

        return response()->file($path, ['Content-Type' => $mime]);
    }

    /**
     * Export single pemetaan as PDF.
     * Uses barryvdh/laravel-dompdf if installed; otherwise returns HTML view.
     */
    public function exportPdf(Pemetaan $pemetaan)
    {
        // decode meta from data_pembangunan if present
        $meta = null;
        $notes = '';
        if (! empty($pemetaan->data_pembangunan)) {
            $dec = @json_decode($pemetaan->data_pembangunan, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($dec)) {
                $meta = $dec['__meta'] ?? null;
                $notes = $dec['__notes'] ?? '';
            } else {
                $notes = $pemetaan->data_pembangunan;
            }
        }

        // prepare dokumen preview if image
        $dokumenDataUri = null;
        if (! empty($pemetaan->dokumen)) {
            $docPath = storage_path('app/public/' . $pemetaan->dokumen);
            if (file_exists($docPath)) {
                $ext = strtolower(pathinfo($docPath, PATHINFO_EXTENSION));
                $imageExts = ['jpg','jpeg','png','gif','webp'];
                if (in_array($ext, $imageExts)) {
                    $mime = mime_content_type($docPath) ?: 'image/' . $ext;
                    $data = base64_encode(file_get_contents($docPath));
                    $dokumenDataUri = "data:{$mime};base64,{$data}";
                }
            }
        }

        // Generate static map image from OpenStreetMap (no API key needed)
        $mapDataUri = null;
        if (! is_null($pemetaan->latitude) && ! is_null($pemetaan->longitude)) {
            $lat = $pemetaan->latitude;
            $lng = $pemetaan->longitude;
            // Use free static map service via Geoapify (OpenStreetMap)
            $mapStaticUrl = "https://maps.geoapify.com/v1/staticmap?style=osm-bright&width=600&height=400&center=lonlat:{$lng},{$lat}&zoom=15&marker=lonlat:{$lng},{$lat}";
            
            try {
                // Try to fetch the static map image
                $context = stream_context_create([
                    'http' => [
                        'timeout' => 5,
                        'user_agent' => 'Laravel',
                    ]
                ]);
                $mapContent = @file_get_contents($mapStaticUrl, false, $context);
                if ($mapContent && strlen($mapContent) > 0) {
                    $mapDataUri = "data:image/png;base64," . base64_encode($mapContent);
                }
            } catch (\Exception $e) {
                // If static map fails, just skip it
                $mapDataUri = null;
            }
        }

        $viewData = compact('pemetaan','meta','notes','dokumenDataUri','mapDataUri');

        // If dompdf is installed, stream PDF
        if (class_exists('\Barryvdh\DomPDF\Facade\Pdf')) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.pemetaan.pdf', $viewData);
            $filename = 'pemetaan_' . $pemetaan->id . '_' . now()->format('Ymd') . '.pdf';
            return $pdf->stream($filename);
        }

        // Fallback: return HTML view (user should install barryvdh/laravel-dompdf for PDF)
        return view('admin.pemetaan.pdf', $viewData);
    }
}
