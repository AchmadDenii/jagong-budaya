@extends('layouts.admin')

@section('title', 'Tambah Arsip')
@section('page-heading', 'Tambah Arsip')

@section('content')
    <div class="mb-6">
        <p class="text-sm text-[#59645D]">
            Tambahkan dokumentasi dan arsip sejarah ke Jagong Budaya.
        </p>
    </div>

    <div class="rounded-xl border border-[#E8E1D3] bg-white p-5 sm:p-7">
        <form method="POST"
            action="{{ route('admin.archives.store') }}"
            enctype="multipart/form-data">
            @include('admin.archives._form', [
                'submitLabel' => 'Simpan Arsip',
            ])
        </form>
    </div>
@endsection
