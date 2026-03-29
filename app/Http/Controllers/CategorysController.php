<?php

namespace App\Http\Controllers;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategorysController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categry = Category::all();
        return view('categry.index' , compact('categry'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('categry.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required|string'
        ]);
        session()->flash('sucssec' , 'the categry is created');
        Category::create([
           'name'=>$request->name,
           'slug'=>Str::slug($request->name)
        ]);
        return redirect()->route('categry.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $categry = Category::findOrFail( $id );
        
        return view('categry.show' , compact('categry'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $categry = Category::findOrFail($id);
        return view('categry.edit' , compact('categry'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $categry = Category::findOrFail($id);
        $categry->update([
           'name'=>$request->name,
           'slug'=>str::slug($request->name)
        ]);
        session()->flash('Update' , 'The categry is Updated');

        return redirect()->route('categry.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id )
    {
        $categry = Category::findOrFail($id);
        $categry->delete();
        session()->flash('Delete' , 'The categry is Deleted');

        return redirect()->route('categry.index');
    }
}
