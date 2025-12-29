<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LostItem;

class LostItemController extends Controller
{
    // List all lost items
    public function index(Request $request)
    {
        $search = $request->query('search');
        $lostItems = $search 
            ? LostItem::where('name','like',"%$search%")->get() 
            : LostItem::all();

        return view('lost-items', compact('lostItems'));
    }

    // Store new lost item
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'category' => 'required',
            'lost_date' => 'required|date',
            'location' => 'required',
            'description' => 'required',
            'contact_no' => 'required',
        ]);

        $lostItem = new LostItem($request->all());

        if($request->hasFile('image')){
            $image = $request->file('image');
            $imageName = time().'_'.$image->getClientOriginalName();

            $destinationPath = public_path('images');
            if(!file_exists($destinationPath)){
                mkdir($destinationPath, 0755, true); // create folder if missing
            }

            $image->move($destinationPath, $imageName);
            $lostItem->image = $imageName;
        }

        $lostItem->save();

        return redirect()->back()->with('success','Lost item added successfully!');
    }

    // Show detail of a lost item
    public function show($id)
    {
        $item = LostItem::findOrFail($id);
        return view('lost-item-detail', compact('item'));
    }

    // Show edit form
public function edit($id){
    $item = LostItem::findOrFail($id); // existing data fetch
    return view('lost-item-edit', compact('item')); // ek blade me form show kare
}

// Update action
public function update(Request $request, $id){
    $item = LostItem::findOrFail($id);

    $request->validate([
        'name'=>'required',
        'category'=>'required',
        'lost_date'=>'required|date',
        'location'=>'required',
        'description'=>'required',
        'contact_no'=>'required',
    ]);

    $item->name = $request->name;
    $item->category = $request->category;
    $item->lost_date = $request->lost_date;
    $item->location = $request->location;
    $item->description = $request->description;
    $item->contact_no = $request->contact_no;

    if($request->hasFile('image')){
        $filename = time().'_'.$request->image->getClientOriginalName();
        $request->image->move(public_path('images'), $filename);
        $item->image = $filename;
    }

    $item->save(); // save changes
    return redirect('/lost-items')->with('success','Item updated successfully');
}

public function destroy($id)
{
    $item = \App\Models\LostItem::find($id); // Database se item find karo
    if ($item) {
        $item->delete(); // Delete karo
        return redirect('/lost-items')->with('success', 'Item deleted successfully!');
    }
    return redirect('/lost-items')->with('error', 'Item not found!');
}


    
};