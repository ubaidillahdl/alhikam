<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class StudentPhotoController extends Controller
{
    public function upload_foto(Request $request, Student $student): JsonResponse
    {
        $user = $request->user();

        abort_unless($student->guardian_id === $user->id, 403);

        if (! $this->isFullyPaid($student)) {
            return response()->json([
                'message' => 'Upload foto hanya tersedia setelah seluruh pembayaran lunas.'
            ], 422);
        }

        $validated = $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'photo.image' => 'File harus berupa gambar.',
            'photo.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $oldPath = $student->photo_path;
        $newPath = $validated['photo']->store('students/photos', 'public');

        try {
            DB::transaction(function () use ($student, $newPath): void {
                $student->update(['photo_path' => $newPath,]);
            });
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($newPath);
            throw $e;
        }

        if ($oldPath && $oldPath !== $newPath) {
            Storage::disk('public')->delete($oldPath);
        }

        /** @var FilesystemAdapter $publicDisk */
        $publicDisk = Storage::disk('public');

        return response()->json([
            'message' => 'Foto berhasil diperbarui.',
            'photo_path' => $publicDisk->url($newPath) . '?v=' . now()->timestamp,
        ]);
    }

    private function isFullyPaid(Student $student): bool
    {
        $student->loadMissing('registration.registrationPayments');

        $registration = $student->registration;
        $payments = $registration?->registrationPayments ?? collect();

        $isMondok = strcasecmp((string) $registration?->registration_type, 'Mondok') === 0;
        $schoolPaid = (bool) $payments->firstWhere('payment_type', 'school')?->is_paid;
        $pondokPaid = (bool) $payments->firstWhere('payment_type', 'pondok')?->is_paid;

        if (! $schoolPaid) {
            return false;
        }

        if ($isMondok) {
            return $pondokPaid;
        }

        return true;
    }
}
