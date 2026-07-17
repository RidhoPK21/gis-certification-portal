<?php
namespace App\Services;

use App\Models\ApplicationDocument;
use App\Models\ApplicationDocumentVersion;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class FileStorageService
{
    public function validate(UploadedFile $file): void
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $mime = $file->getMimeType();
        $maxBytes = config('gis.upload_max_mb', 20) * 1024 * 1024;
        if (!in_array($extension, config('gis.allowed_extensions'), true)) {
            throw ValidationException::withMessages(['file' => 'Ekstensi file tidak diizinkan.']);
        }
        if (!in_array($mime, config('gis.allowed_upload_mimes'), true)) {
            throw ValidationException::withMessages(['file' => 'Tipe MIME file tidak diizinkan.']);
        }
        $allowedForExtension = config('gis.allowed_upload_pairs.'.$extension, []);
        if (!in_array($mime, $allowedForExtension, true)) {
            throw ValidationException::withMessages(['file' => 'Isi file tidak sesuai dengan ekstensi yang digunakan.']);
        }
        if ($file->getSize() > $maxBytes) {
            throw ValidationException::withMessages(['file' => 'Ukuran file melebihi batas '.config('gis.upload_max_mb').' MB.']);
        }
    }

    public function storeDocumentVersion(ApplicationDocument $document, UploadedFile $file, int $userId): ApplicationDocumentVersion
    {
        $this->validate($file);
        return DB::transaction(function () use ($document, $file, $userId) {
            $document->versions()->where('is_current', true)->update(['is_current'=>false, 'archived_at'=>now()]);
            $version = ((int) $document->versions()->max('version')) + 1;
            $extension = strtolower($file->getClientOriginalExtension());
            $storedName = sprintf('%d_%s_v%d_%s.%s', $document->application_id, Str::slug($document->document_code), $version, now()->format('YmdHis'), $extension);
            $path = $file->storeAs('applications/'.$document->application_id.'/documents', $storedName, 'private');
            return $document->versions()->create([
                'version'=>$version, 'original_name'=>$file->getClientOriginalName(), 'stored_name'=>$storedName,
                'file_path'=>$path, 'mime_type'=>$file->getMimeType(), 'extension'=>$extension,
                'size_bytes'=>$file->getSize(), 'checksum_sha256'=>hash_file('sha256', $file->getRealPath()),
                'is_current'=>true, 'uploaded_by'=>$userId,
            ]);
        });
    }

    public function response(string $path, string $name, string $disposition = 'attachment')
    {
        abort_unless(Storage::disk('private')->exists($path), 404);
        $safeName = preg_replace('/[\r\n\"\\]+/', '_', basename($name)) ?: 'document';
        $safeDisposition = in_array($disposition, ['attachment', 'inline'], true) ? $disposition : 'attachment';
        return Storage::disk('private')->response($path, $safeName, [
            'Content-Disposition' => $safeDisposition.'; filename="'.$safeName.'"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store, max-age=0',
        ]);
    }
}
