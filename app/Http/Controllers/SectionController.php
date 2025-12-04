<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSectionRequest;
use App\Models\Section;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SectionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $sections = Section::orderBy('section_name')->get();
        return view('sections.index', compact('sections'));
    }

    public function store(StoreSectionRequest $request)
    {
        Section::create([
            'section_name' => $request->section_name, 
            'description' => $request->description,
            'created_by' => Auth::user()->name,
        ]);

        return redirect()->route('sections.index')->with('success', 'تم اضافة القسم بنجاح');

    }


    public function update(Request $request, $id)
    {
        $section = Section::findOrFail($id);
        $request->validate([
            'section_name' => 'required|max:100|unique:sections,section_name,'.$id,
            'description' => 'required|string'
        ],  [
            'section_name.required' => 'اسم القسم مطلوب',
            'section_name.max' => 'اسم القسم يجب ألا يتجاوز 100 حرفًا',
            'section_name.unique' => 'اسم القسم موجود بالفعل',
            'description.required' => 'الوصف مطلوب',
            'description.string' => 'الوصف يجب أن يكون نصًا',
        ]);

        $section->update([
            'section_name' => $request->section_name,
            'description' => $request->description,
        ]);
        return redirect()->back()->with('success', 'تم التعديل بنجاح');
    }

    
    public function destroy($id)
    {
        $section = Section::findOrFail($id);

        $section->delete();
        return redirect()->back()->with('success', 'تم الحذف بنجاح');
    }
}
