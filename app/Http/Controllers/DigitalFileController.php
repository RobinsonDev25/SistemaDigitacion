<?php

namespace App\Http\Controllers;

use App\Models\DigitalFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DigitalFileController extends Controller
{
    use \App\Traits\LogsActivity;

    public function index(Request $request)
    {
        $query = DigitalFile::with('category');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('custom_name', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%")
                  ->orWhere('tags', 'like', "%{$search}%")
                  ->orWhere('owner_name', 'like', "%{$search}%")
                  ->orWhere('owner_identification', 'like', "%{$search}%")
                  ->orWhereHas('category', function($q2) use ($search) {
                      $q2->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $files = $query->orderBy('created_at', 'desc')->get();
        return view('files.index', compact('files'));
    }

    public function create()
    {
        $categories = \App\Models\Category::all();
        return view('files.upload', compact('categories'));
    }

    public function store(Request $request)
    {
        if (!\Illuminate\Support\Facades\Gate::allows('upload_files')) {
            abort(403, 'No tienes permiso para subir archivos.');
        }

        $request->validate([
            'file' => 'required|file|max:10240', // Max 10MB
            'custom_name' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'location' => 'nullable|string|max:255',
            'document_date' => 'nullable|date',
            'tags' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'owner_name' => 'nullable|string|max:255',
            'owner_identification' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('file')) {
            $uploadedFile = $request->file('file');
            $originalName = $uploadedFile->getClientOriginalName();
            $extension = $uploadedFile->getClientOriginalExtension();
            $size = $uploadedFile->getSize();
            
            // Store file in public storage
            $path = $uploadedFile->store('digital_files', 'public');

            DigitalFile::create([
                'name' => $originalName,
                'custom_name' => $request->custom_name,
                'path' => $path,
                'extension' => $extension,
                'size' => $size,
                'category_id' => $request->category_id,
                'location' => $request->location,
                'document_date' => $request->document_date,
                'tags' => $request->tags,
                'description' => $request->description,
                'owner_name' => $request->owner_name,
                'owner_identification' => $request->owner_identification,
            ]);

            $this->logActivity('Subida de Archivo', "Se digitalizó el archivo: {$request->custom_name}");

            return redirect()->route('files.index')->with('success', 'Archivo digitalizado correctamente.');
        }

        return back()->with('error', 'Error al subir el archivo.');
    }

    public function download(DigitalFile $file)
    {
        $path = storage_path('app/public/' . $file->path);
        if (!file_exists($path)) {
            return back()->with('error', 'El archivo físico no existe.');
        }
        return response()->download($path, $file->name);
    }

    public function preview(DigitalFile $file)
    {
        $path = storage_path('app/public/' . $file->path);
        if (!file_exists($path)) {
            return back()->with('error', 'El archivo físico no existe.');
        }

        // Return the file content directly to the browser
        return response()->file($path, [
            'Content-Disposition' => 'inline; filename="' . $file->name . '"'
        ]);
    }

    public function destroy(DigitalFile $file)
    {
        if (!\Illuminate\Support\Facades\Gate::allows('delete_files')) {
            abort(403, 'No tienes permiso para eliminar archivos.');
        }

        $fileName = $file->custom_name ?? $file->name;
        Storage::disk('public')->delete($file->path);
        $file->delete();

        $this->logActivity('Eliminación de Archivo', "Se eliminó el archivo: {$fileName}");

        return redirect()->route('files.index')->with('success', 'Archivo eliminado.');
    }
}
