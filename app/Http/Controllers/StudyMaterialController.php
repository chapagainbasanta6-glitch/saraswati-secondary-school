<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StudyMaterial;
use Illuminate\Support\Facades\Storage;

class StudyMaterialController extends Controller
{
    // Teacher: show upload form
    public function create()
    {
        return view('teacher.materials.create');
    }

    // Teacher: handle upload
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'class'       => 'required|string',
            'stream'      => 'required|string',
            'subject'     => 'nullable|string|max:100',
            'file' => 'required|file|max:2097152|mimes:pdf,doc,docx,ppt,pptx,jpg,jpeg,png',
// 2097152 KB = 2GB
        ]);

        $path = $request->file('file')->store('study-materials', 'public');

        StudyMaterial::create([
            'teacher_id'  => auth()->id(),
            'title'       => $request->title,
            'description' => $request->description,
            'class'       => $request->class,
            'stream'      => $request->stream,
            'subject'     => $request->subject,
            'file'        => $path,
            'file_name'   => $request->file('file')->getClientOriginalName(),
        ]);

        return redirect()->route('teacher.materials.create')
                         ->with('success', 'Material uploaded successfully!');
    }

    // Teacher: list own materials
    public function index()
    {
        $materials = StudyMaterial::where('teacher_id', auth()->id())
                                  ->latest()
                                  ->get();

        return view('teacher.materials.index', compact('materials'));
    }

    // Student: list all materials
    public function studentIndex()
    {
        $materials = StudyMaterial::latest()->get();

        return view('student.materials.index', compact('materials'));
    }

    // Teacher: delete own material
    public function destroy($id)
    {
        $material = StudyMaterial::where('teacher_id', auth()->id())->findOrFail($id);
        Storage::disk('public')->delete($material->file);
        $material->delete();

        return back()->with('success', 'Material deleted.');
    }

    // Student: download a material
    public function download($id)
    {
        $material = StudyMaterial::findOrFail($id);
        return Storage::disk('public')->download($material->file, $material->file_name);
    }
}
