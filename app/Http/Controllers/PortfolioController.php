<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class PortfolioController extends Controller
{
    /**
     * Tampilkan halaman utama portfolio (single page).
     */
    public function index()
    {
        $profile      = config('portfolio.profile');
        $stats        = config('portfolio.stats');
        $experiences  = config('portfolio.experiences');
        $educations   = config('portfolio.educations');
        $skills       = config('portfolio.skills');
        $projects     = config('portfolio.projects');
        $certificates = config('portfolio.certificates');

        return view('pages.home', compact(
            'profile',
            'stats',
            'experiences',
            'educations',
            'skills',
            'projects',
            'certificates'
        ));
    }

    /**
     * Proses pengiriman form contact.
     */
    public function sendMessage(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'    => ['required', 'string', 'max:100'],
            'email'   => ['required', 'email', 'max:150'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:2000'],
        ], [
            'name.required'    => 'Nama wajib diisi.',
            'email.required'   => 'Email wajib diisi.',
            'email.email'      => 'Format email tidak valid.',
            'subject.required' => 'Subjek wajib diisi.',
            'message.required' => 'Pesan wajib diisi.',
        ]);

        try {
            $receiver = config('portfolio.profile.email');

            Mail::raw(
                "Nama: {$validated['name']}\nEmail: {$validated['email']}\nSubjek: {$validated['subject']}\n\nPesan:\n{$validated['message']}",
                function ($mail) use ($receiver, $validated) {
                    $mail->to($receiver)
                        ->subject('[Portfolio Contact] ' . $validated['subject'])
                        ->replyTo($validated['email'], $validated['name']);
                }
            );
        } catch (\Throwable $e) {
            Log::warning('Contact mail failed: ' . $e->getMessage());
        }

        return back()->with('contact_success', 'Terima kasih! Pesan Anda telah berhasil dikirim.');
    }

    /**
     * Download file CV.
     */
    
public function downloadCv()
{
    $path = public_path(config('portfolio.profile.cv_file'));

    if (! file_exists($path)) {
        abort(404, 'File CV belum tersedia.');
    }

    return response()->file($path, [
        'Content-Type' => 'application/pdf',
        'Content-Disposition' => 'inline; filename="CV-Moh-Eka-Ardiansyah.pdf"',
    ]);
}

}