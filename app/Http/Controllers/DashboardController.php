<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Filesystem\FilesystemAdapter;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function dashboard(Request $request): View
    {
        $guardian = $request->user()?->guardian;

        $students = $guardian
            ? $guardian->students()
            ->with(['registration.registrationPayments'])
            ->latest('id')
            ->get()
            : collect();


        /** @var FilesystemAdapter $publicDisk */
        $publicDisk = Storage::disk('public');

        $dashboardData = $students->map(function ($student) use ($publicDisk) {
            $registration = $student->registration;
            $registrationPayments = $registration?->registrationPayments ?? collect();

            $isMondok = strcasecmp((string) $registration?->registration_type, 'Mondok') === 0;
            $schoolPaid = (bool) $registrationPayments->firstWhere('payment_type', 'school')?->is_paid;
            $pondokPaid = (bool) $registrationPayments->firstWhere('payment_type', 'pondok')?->is_paid;

            $steps = $isMondok ? [$schoolPaid, $pondokPaid] : [$schoolPaid];
            $progress = (int) round((collect($steps)->filter()->count() / count($steps)) * 100);

            $stageText = match (true) {
                ! $schoolPaid => 'Menunggu pelunasan Biaya Sekolah',
                $isMondok && ! $pondokPaid => 'Menunggu pelunasan Biaya Pondok',
                default => 'Administrasi pembayaran selesai',
            };

            $isFullPaid = $schoolPaid && (! $isMondok || $pondokPaid);


            return [
                'id' => $student->id,
                'name' => $student->full_name,
                'photo_path' => $student->photo_path ? $publicDisk->url($student->photo_path) . '?v=' . optional($student->updated_at)->timestamp : null,
                'registration_number' => $registration?->registration_number ?? '-',
                'school_level' => $registration?->school_level ?? '-',
                'dorm_block' => $registration?->dorm_block,
                'is_mondok' => $isMondok,
                'progress' => $progress,
                'stage_text' => $stageText,
                'photo_upload_url' => route('ppdb.students.photo.update', $student),
                'gender' => $student->gender,
                'registration_payments' => [
                    'school' => $schoolPaid,
                    'pondok' => $pondokPaid,
                ],
                'is_fully_paid' => $isFullPaid,
            ];
        })->values();

        return view('ppdb.dashboard', compact('dashboardData'));
    }
}
