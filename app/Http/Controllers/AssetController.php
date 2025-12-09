<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Http\Request;

class AssetController extends Controller
{
  public function index()
  {
    return view('asset.index', [
      'assets' => Asset::all()
    ]);
  }

  public function create()
  {
    return view('asset.create');
  }

  public function store(Request $request)
  {
    Asset::create($request->all());
    return redirect('/assets');
  }

  public function edit($id)
  {
    return view('asset.edit', [
      'asset' => Asset::findOrFail($id)
    ]);
  }

  public function update(Request $request, $id)
  {
    Asset::findOrFail($id)->update($request->all());
    return redirect('/assets');
  }

  public function destroy($id)
  {
    Asset::destroy($id);
    return back();
  }
}
