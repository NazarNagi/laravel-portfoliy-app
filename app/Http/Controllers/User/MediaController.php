<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Media;
use App\Http\Requests\StoreMediaRequest;
use App\Http\Requests\UpdateMediaRequest;
use Illuminate\Support\Facades\Auth;

class MediaController extends Controller
{
    public function index()
    {
        return redirect()->route('dashboard');
    }

    public function create()
    {
        return view('custom.user.OwnerView.Media.crud');
    }

    public function store(StoreMediaRequest $request)
    {
        $data = $request->validated();
        $data['uploaded_by'] = Auth::id();
        $model = Media::create($data);
        return redirect()->route('dashboard')->with('success', 'Media created successfully.');
    }

    public function show(string $id)
    {
        $media = Media::findOrFail($id);
        if ($media->uploaded_by !== Auth::id()) abort(403);
        return view('custom.user.OwnerView.Media.show', compact('media'));
    }

    public function edit(string $id)
    {
        $media = Media::findOrFail($id);
        if ($media->uploaded_by !== Auth::id()) abort(403);
        return view('custom.user.OwnerView.Media.crud', compact('media'));
    }

    public function update(UpdateMediaRequest $request, string $id)
    {
        $media = Media::findOrFail($id);
        if ($media->uploaded_by !== Auth::id()) abort(403);
        $data = $request->validated();
        $media->update($data);
        return redirect()->route('dashboard')->with('success', 'Media updated successfully.');
    }

    public function destroy(string $id)
    {
        $media = Media::findOrFail($id);
        if ($media->uploaded_by !== Auth::id()) abort(403);
        $media->delete();
        return redirect()->route('dashboard')->with('success', 'Media deleted successfully.');
    }
}
