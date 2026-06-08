<?php
$isEdit = isset($certification) && $certification !== null;
$actionUrl = $isEdit ? route('user.certifications.update', $certification->id) : route('user.certifications.store');
$title = $isEdit ? "Edit Certification" : "Create New Certification";
$btnText = $isEdit ? "Update Certification" : "Save Certification";

function escCert($val)
{
    return htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{!! $title !!} - Admin Panel</title>
    <link rel="stylesheet" href="{{ asset('assets/admin.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen p-4 md:p-8 font-sans">
    <div class="max-w-4xl mx-auto bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <!-- Header -->
        <div class="bg-gray-50 border-b border-gray-200 px-8 py-5">
            <h2 class="text-2xl font-bold text-gray-800 m-0">{!! $title !!}</h2>
        </div>

        <form action="{!! $actionUrl !!}" method="POST" enctype="multipart/form-data" class="p-8 space-y-10">
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif


            <!-- Certification Basics -->
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-5 pb-2 border-b border-gray-100">Certification Details
                </h3>

                <div class="space-y-6">
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-1.5">Certification Name
                            *</label>
                        <input type="text" id="name" name="name"
                            value="{!! $isEdit ? escCert($certification->name) : '' !!}" required
                            placeholder="e.g. AWS Certified Solutions Architect"
                            class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors outline-none">
                    </div>

                    <div>
                        <label for="issuing_organization"
                            class="block text-sm font-semibold text-gray-700 mb-1.5">Issuing Organization *</label>
                        <input type="text" id="issuing_organization" name="issuing_organization"
                            value="{!! $isEdit ? escCert($certification->issuing_organization) : '' !!}" required
                            placeholder="e.g. Amazon Web Services"
                            class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors outline-none">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="cert_url" class="block text-sm font-semibold text-gray-700 mb-1.5">Credential
                                URL</label>
                            <input type="url" id="cert_url" name="cert_url"
                                value="{!! $isEdit ? escCert($certification->cert_url) : '' !!}"
                                placeholder="https://..."
                                class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors outline-none">
                        </div>

                        <div>
                            <label for="certification_status"
                                class="block text-sm font-semibold text-gray-700 mb-1.5">Visibility Status</label>
                            <select id="certification_status" name="certification_status"
                                class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors outline-none cursor-pointer">
                                <option value="1" {!! $isEdit && $certification->certification_status == 1 ? 'selected' : '' !!}>Active / Visible</option>
                                <option value="0" {!! $isEdit && $certification->certification_status == 0 ? 'selected' : '' !!}>Draft / Hidden</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dates -->
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-5 pb-2 border-b border-gray-100">Timeline</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="issue_date" class="block text-sm font-semibold text-gray-700 mb-1.5">Issue Date
                            *</label>
                        <input type="date" id="issue_date" name="issue_date"
                            value="{!! $isEdit ? escCert($certification->issue_date) : '' !!}" required
                            class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors outline-none">
                    </div>
                    <div>
                        <label for="expiration_date" class="block text-sm font-semibold text-gray-700 mb-1.5">Expiration
                            Date</label>
                        <input type="date" id="expiration_date" name="expiration_date"
                            value="{!! $isEdit ? escCert($certification->expiration_date) : '' !!}"
                            class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors outline-none">
                    </div>
                </div>
            </div>

            <!-- Media Uploads -->
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-5 pb-2 border-b border-gray-100">Media Uploads</h3>

                <div class="space-y-6">
                    <div>
                        <label for="certificate_file"
                            class="block text-sm font-semibold text-gray-700 mb-0.5">Certificate Document /
                            Image</label>
                        <p class="text-xs text-gray-500 mb-2">Upload a scan (PDF or Image) of the certificate.</p>
                        @if($isEdit)
                            <?php $certFile = $certification->media()->wherePivot('role', 'certificate_file')->first(); ?>
                            @if($certFile)
                                <div class="mb-3">
                                    <p class="text-sm text-gray-600 mb-1">Current File:</p>
                                    @if($certFile->media_type === 'image')
                                        <img src="{{ $certFile->file_url }}" alt="Certificate" class="h-32 object-contain rounded border border-gray-300">
                                    @else
                                        <a href="{{ $certFile->file_url }}" target="_blank" class="text-blue-600 underline text-sm"><i class="fa-solid fa-file-pdf mr-1"></i> View Current Document</a>
                                    @endif
                                </div>
                            @endif
                        @endif
                        <input type="file" id="certificate_file" name="certificate_file" accept=".pdf, image/*"
                            class="w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer border border-gray-300 rounded-lg bg-gray-50">
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-4 pt-6 border-t border-gray-200 mt-8">
                <a href="{{ route('dashboard', ['page' => 'certifications']) }}"
                    class="px-6 py-2.5 bg-white border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 hover:text-gray-900 focus:ring-4 focus:ring-gray-100 transition-all text-center">Cancel
                    / Go Back</a>
                <button type="submit"
                    class="flex-1 px-6 py-2.5 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-200 transition-all text-center shadow-sm hover:shadow">
                    {!! $btnText !!}
                </button>
            </div>
        </form>
    </div>
</body>

</html>
