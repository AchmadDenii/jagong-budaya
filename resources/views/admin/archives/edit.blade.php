
@extends('layouts.admin')

@section('title', 'Edit Arsip')
@section('page-heading', 'Edit Arsip')

@section('content')
    <div class="mb-6">
        <p class="text-sm text-[#59645D]">
            Perbarui informasi, file dokumentasi, dan publikasi arsip.
        </p>
    </div>

    <div class="rounded-xl border border-[#E8E1D3] bg-white p-5 sm:p-7">
        <form method="POST"
            action="{{ route('admin.archives.update', $archive) }}"
            enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @include('admin.archives._form', [
                'archive' => $archive,
                'articles' => $articles,
                'submitLabel' => 'Simpan Perubahan',
            ])
        </form>
    </div>
@endsection
