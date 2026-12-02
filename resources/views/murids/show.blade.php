@extends('layouts.app')

@section('content')

<div class="card mt-3">
  <h2 class="card-header">Detail Data Murid</h2>
  <div class="card-body">

    <div class="d-grid gap-2 d-md-flex justify-content-md-end mb-3">
        <a class="btn btn-primary btn-sm" href="{{ route('murids.index') }}"><i class="fa fa-arrow-left"></i> Back</a>
    </div>

    <div class="row">
        <div class="col-12 mb-2">
            <strong>NIS:</strong><br/>
            {{ $murid->nis }}
        </div>
        <div class="col-12 mb-2">
            <strong>Nama:</strong><br/>
            {{ $murid->nama }}
        </div>
        <div class="col-12 mb-2">
            <strong>Rombel:</strong><br/>
            {{ $murid->rombel?->rombel ?? '-' }}
        </div>
        <div class="col-12 mb-2">
            <strong>Rayon:</strong><br/>
            {{ $murid->rayon?->rayon ?? '-' }}
        </div>
        <div class="col-12 mb-2">
            <strong>Alamat:</strong><br/>
            {{ $murid->alamat }}
        </div>
        <div class="col-12 mb-2">
            <strong>No. Telp:</strong><br/>
            {{ $murid->no_telp }}
        </div>
        <div class="col-12 mb-2">
            <strong>Jenis Kelamin:</strong><br/>
            {{ $murid->jenis_kelamin?->label() ?? '-' }}
        </div>
    </div>

  </div>
</div>
@endsection
