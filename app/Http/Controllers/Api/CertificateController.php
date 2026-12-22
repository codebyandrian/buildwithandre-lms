<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    // List semua sertifikat milik user yang sedang login
    public function myCertificates(Request $request)
    {
        $certificates = Certificate::with('course:id,title,slug,level')
            ->where('user_id', $request->user()->id)
            ->latest('issued_at')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $certificates,
        ]);
    }

    // Download file PDF sertifikat
    public function download(Request $request, $certificateCode)
    {
        $certificate = Certificate::with(['user', 'course'])
            ->where('certificate_code', $certificateCode)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        $pdf = Pdf::loadView('certificates.template', compact('certificate'))
            ->setPaper('a4', 'landscape');

        return $pdf->download("Sertifikat-{$certificate->certificate_code}.pdf");
    }

    // Publik (Tanpa Auth): Verifikasi keaslian kode sertifikat
    public function verify($certificateCode)
    {
        $certificate = Certificate::with(['user:id,name', 'course:id,title,slug,level'])
            ->where('certificate_code', $certificateCode)
            ->first();

        if (! $certificate) {
            return response()->json([
                'status' => 'error',
                'valid' => false,
                'message' => 'Kode sertifikat tidak ditemukan atau tidak valid.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'valid' => true,
            'message' => 'Sertifikat resmi dan terverifikasi.',
            'data' => [
                'certificate_code' => $certificate->certificate_code,
                'student_name' => $certificate->user->name,
                'course_title' => $certificate->course->title,
                'course_level' => $certificate->course->level,
                'issued_at' => $certificate->issued_at->toDateTimeString(),
            ],
        ]);
    }
}