@extends('layouts.app')

@section('page-title', 'Edit Katalog Buku')
@section('page-subtitle', 'Perbarui identitas judul tanpa mengubah kode inventaris eksemplar.')

@section('content')
    <div class="mb-5">
        <a href="{{ route('buku.show', $buku) }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 transition hover:text-indigo-600">
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
            Kembali ke Detail Buku
        </a>
        <h2 class="mt-2 text-lg font-bold tracking-tight text-slate-900">Edit Katalog Buku</h2>
        <p class="mt-0.5 text-xs text-slate-500">Perubahan berlaku untuk katalog. Kode inventaris yang sudah terbit tidak berubah.</p>
    </div>

    <form action="{{ route('buku.update', $buku) }}" method="POST">
        @csrf
        @method('PUT')
        @include('buku.partials.form')
    </form>
@endsection
