<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Certification;
use App\Http\Requests\StoreCertificationRequest;
use App\Http\Requests\UpdateCertificationRequest;
use Illuminate\Support\Facades\Auth;
use App\Traits\HandlesMediaUploads;

class CertificationController extends Controller
{
    use HandlesMediaUploads;

    public function index()
    {
        return redirect()->route('dashboard');
    }

    public function create()
    {
        return view('custom.user.OwnerView.Certification.crud');
    }

    public function store(StoreCertificationRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = Auth::id();
        $model = Certification::create($data);

        if ($request->hasFile('certificate_file')) {
            $this->handleMediaUpload($model, $request->file('certificate_file'), 'certificate_file');
        }

        return redirect()->route('dashboard', ['page' => 'certifications'])->with('success', 'Certification created successfully.');
    }

    public function show(string $id)
    {
        $certification = Certification::findOrFail($id);
        if ($certification->user_id !== Auth::id()) abort(403);
        return redirect()->route('portfolio.certification.show', ['username' => Auth::user()->username, 'certification' => $certification->id]);
    }

    public function edit(string $id)
    {
        $certification = Certification::findOrFail($id);
        if ($certification->user_id !== Auth::id()) abort(403);
        return view('custom.user.OwnerView.Certification.crud', compact('certification'));
    }

    public function update(UpdateCertificationRequest $request, string $id)
    {
        $certification = Certification::findOrFail($id);
        if ($certification->user_id !== Auth::id()) abort(403);
        $data = $request->validated();
        $certification->update($data);

        if ($request->hasFile('certificate_file')) {
            $this->replaceMedia($certification, $request->file('certificate_file'), 'certificate_file');
        }

        return redirect()->route('dashboard', ['page' => 'certifications'])->with('success', 'Certification updated successfully.');
    }

    public function destroy(string $id)
    {
        $certification = Certification::findOrFail($id);
        if ($certification->user_id !== Auth::id()) abort(403);
        $certification->delete();
        return redirect()->route('dashboard', ['page' => 'certifications'])->with('success', 'Certification deleted successfully.');
    }
}
