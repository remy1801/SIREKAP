<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use App\Models\MeetingPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MeetingPhotoController extends Controller
{
    public function store(Request $request, Meeting $meeting)
    {
        $request->validate([
            'photos' => 'required',
            'photos.*' => 'image|max:4096',
        ],[
            'photos.required' => 'Silakan pilih minimal 1 foto sebelum upload.',
            'photos.*.image' => 'File harus berupa gambar.',
            'photos.*.max' => 'Ukuran foto maksimal 4MB.',
        ]);

        $folder = "meetings/{$meeting->id}/";

        foreach ($request->file('photos') as $file) {
            $filename = uniqid() . '.' . $file->getClientOriginalExtension();

            // Simpan ke storage/app/public/meetings/{id}/
            $file->storeAs($folder, $filename, 'public');

            // Simpan ke database
            $meeting->photos()->create([
                'filename'    => $folder . $filename,
                'uploaded_by' => Auth::user()->id,
            ]);
        }

        return back()->with('success', 'Foto berhasil diupload.');
    }

    public function destroy(MeetingPhoto $photo)
    {
        $path = $photo->filename;

        if (Storage::disk('public')->exists($path)) {
        Storage::disk('public')->delete($path);
        }

        $photo->delete();

        return back()->with('success', 'Foto berhasil dihapus.');
    }

}
