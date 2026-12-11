@extends('admin.layouts.app')

@section('title', 'Background')
@section('page-title', 'Background')
@section('page-subtitle', 'Kelola gambar background virtual dan path penyimpanannya.')

@section('page-actions')
    <button type="button" id="btn-open-create"
        class="inline-flex items-center gap-1.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-medium px-3.5 py-2 rounded-lg transition cursor-pointer">
        <span>+ Tambah Background</span>
    </button>
@endsection

@section('content')
    @include('admin.partials.asset-crud', ['assetType' => 'backgrounds'])
@endsection
