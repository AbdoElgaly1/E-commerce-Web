<?php

namespace App\Http\Controllers;

use App\Models\Meal;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Str;

use function Pest\Laravel\session;

class MealController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $meal = Meal::all();
        return view('meals.index' , compact('meal'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categry = Category::all();
        return view('meals.create' , compact('categry')); 
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'name'        => 'required|string',
        'description' => 'required|string',
        'price'       => 'required|numeric',
        'image'       => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
    ]);

    // Process image
    $imageName = time() . '.' . $request->image->extension();
    $request->image->move(public_path('images'), $imageName);

    // Create Meal
    Meal::create([
        'name'        => $request->name,
        'description' => $request->description,
        'price'       => $request->price,
        'category_id' =>$request->category_id ,
        'image'       => $imageName
    ]);
    return redirect()->route('meals.index');
}


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $meals = Meal::findOrFail($id);
        
        return view('meals.show' , compact('meals'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $meals = Meal::findOrFail($id);
        return view('meals.edit' , compact('meals'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Meal $meal)
{
    // Validation (image optional on update)
    $request->validate([
        'name'        => 'required|string',
        'description' => 'required|string',
        'price'       => 'required|numeric',
        'category_id' => 'required|integer',
        'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
    ]);

    // Prepare data to update
    $data = [
        'name'        => $request->name,
        'description' => $request->description,
        'price'       => $request->price,
        'category_id' => $request->category_id,
    ];

    // If user uploaded a new image
    if ($request->hasFile('image')) {

        
        $oldImagePath = public_path('images/' . $meal->image);
        if (file_exists($oldImagePath)) {
            unlink($oldImagePath);
        }

       
        $imageName = time() . '.' . $request->image->extension();
        $request->image->move(public_path('images'), $imageName);

        
        $data['image'] = $imageName;
    }

    
    $meal->update($data);


    return redirect()->route('meals.index')->with('success', 'Meal updated successfully!');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $meal = Meal::findOrFail($id);

        $oldImagePath = public_path('images/' . $meal->image);
        if (file_exists($oldImagePath)) {
            unlink($oldImagePath);
        }
        $meal->delete();
        return redirect()->route('meals.index');
    }
}
