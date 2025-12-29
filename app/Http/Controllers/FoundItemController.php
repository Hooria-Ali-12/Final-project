<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FoundItem;

class FoundItemController extends Controller
{
    // List all found items
    public function index(Request $request)
    {
        $search = $request->query('search');
        $foundItems = $search 
            ? FoundItem::where('name','like',"%$search%")->get() 
            : FoundItem::all();

        return view('found-items', compact('foundItems'));
    }

    // Store new found item
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'category' => 'required',
            'found_date' => 'required|date',
            'location' => 'required',
            'description' => 'required',
            'contact_no' => 'required',
        ]);

        $foundItem = new FoundItem($request->all());

        if($request->hasFile('image')){
            $image = $request->file('image');
            $imageName = time().'_'.$image->getClientOriginalName();

            $destinationPath = public_path('images');
            if(!file_exists($destinationPath)){
                mkdir($destinationPath, 0755, true);
            }

            $image->move($destinationPath, $imageName);
            $foundItem->image = $imageName;
        }

        $foundItem->save();

        return redirect()->back()->with('success','Found item added successfully!');
    }

    // Show detail of a found item
    public function show($id)
    {
        $item = FoundItem::findOrFail($id);
        return view('found-item-detail', compact('item'));
    }

    // Show edit form
    public function edit($id)
    {
        $item = FoundItem::findOrFail($id);
        return view('found-item-edit', compact('item'));
    }

    // Update found item
    public function update(Request $request, $id)
    {
        $item = FoundItem::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'category' => 'required',
            'found_date' => 'required|date',
            'location' => 'required',
            'description' => 'required',
            'contact_no' => 'required',
        ]);

        $item->name = $request->name;
        $item->category = $request->category;
        $item->location = $request->location;
        $item->found_date = $request->found_date;
        $item->description = $request->description;
        $item->contact_no = $request->contact_no;

        if($request->hasFile('image')){
            $filename = time().'_'.$request->image->getClientOriginalName();
            $request->image->move(public_path('images'), $filename);
            $item->image = $filename;
        }

        $item->save();

        return redirect('/found-items/'.$id)->with('success','Item updated successfully');
    }

    public function destroy($id)
{
    $item = \App\Models\FoundItem::find($id); // Database se item find karo
    if ($item) {
        $item->delete(); // Delete karo
        return redirect('/found-items')->with('success', 'Item deleted successfully!');
    }
    return redirect('/found-items')->with('error', 'Item not found!');
}

}
