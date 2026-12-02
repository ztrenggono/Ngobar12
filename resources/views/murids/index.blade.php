@extends('layouts.app')
@section('content')
<div class="card mt-3 index-card">
  <h2 class="card-header">
    Data Murid
  </h2>
  <div class="card-body">

    <table class="table table-bordered table-striped">
      <tr>
        <th>NIS</th>
        <th>Nama</th>
        <th>Rombel</th>
        <th>Rayon</th>
        <th>Alamat</th>
        <th>No.Telp</th>
        <th>JK</th>
        <th>Action</th>
      </tr>
      @forelse ($murids as $murid)
      <tr>
        <td>{{ $murid->nis }}</td>
        <td>{{ $murid->nama }}</td>
        <td>{{ $murid->rombel?->rombel ?? '-' }}</td>
        <td>{{ $murid->rayon?->rayon ?? '-' }}</td>
        <td>{{ $murid->alamat }}</td>
        <td>{{ $murid->no_telp }}</td>
        <td>{{ $murid->jenis_kelamin?->label() ?? '-' }}</td>
        <td>
          <form action="{{ route('murids.destroy', $murid->id) }}" method="POST" data-confirm="Yakin ingin menghapus murid &quot;{{ $murid->nama }}&quot;?">
            <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#showMuridModal"
              data-nis="{{ $murid->nis }}"
              data-nama="{{ $murid->nama }}"
              data-rombel="{{ $murid->rombel?->rombel ?? '-' }}"
              data-rayon="{{ $murid->rayon?->rayon ?? '-' }}"
              data-alamat="{{ $murid->alamat }}"
              data-no-telp="{{ $murid->no_telp }}"
              data-jenis-kelamin="{{ $murid->jenis_kelamin?->label() ?? '-' }}">
              <i class="fa-solid fa-list" aria-hidden="true"></i> Show
            </button>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editMuridModal"
              data-action="{{ route('murids.update', $murid->id) }}"
              data-id="{{ $murid->id }}"
              data-nis="{{ $murid->nis }}"
              data-nama="{{ $murid->nama }}"
              data-rombel-id="{{ $murid->rombel_id }}"
              data-rayon-id="{{ $murid->rayon_id }}"
              data-alamat="{{ $murid->alamat }}"
              data-no-telp="{{ \App\Support\PhoneNumber::national($murid->no_telp) }}"
              data-jenis-kelamin="{{ $murid->jenis_kelamin?->value }}">
              <i class="fa-solid fa-edit"></i> Edit
            </button>
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger"><i class="fa-solid fa-trash"></i> Delete</button>
          </form>
        </td>
      </tr>
      @empty
      <tr>
        <td colspan="8" class="text-center">Tidak ada Data</td>
      </tr>
      @endforelse
    </table>

    <div class="d-flex justify-content-end">
      {{ $murids->links() }}
    </div>
  </div>
</div>

@include('partials.create-fab', ['modalTarget' => '#createMuridModal', 'label' => 'Tambah Murid'])

<div class="modal fade modal-slide-up" id="showMuridModal" tabindex="-1" aria-labelledby="showMuridModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="showMuridModalLabel">Detail Data Murid</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <dl class="mb-0">
          @foreach (['nis' => 'NIS', 'nama' => 'Nama', 'rombel' => 'Rombel', 'rayon' => 'Rayon', 'alamat' => 'Alamat', 'noTelp' => 'No. Telp', 'jenisKelamin' => 'Jenis Kelamin'] as $field => $label)
            <dt>{{ $label }}</dt>
            <dd class="text-break" style="white-space: pre-wrap;" data-detail="{{ $field }}">-</dd>
          @endforeach
        </dl>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade modal-slide-up" id="createMuridModal" tabindex="-1" aria-labelledby="createMuridModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <form id="createMuridForm" method="POST" action="{{ route('murids.store') }}" class="d-flex flex-column overflow-hidden">
        @csrf
        <input type="hidden" name="create_murid" value="1">

        <div class="modal-header">
          <h5 class="modal-title" id="createMuridModalLabel">Tambah Data Murid</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>

        <div class="modal-body">
          @include('murids._form', ['murid' => null, 'formPrefix' => 'create', 'errors' => old('create_murid') ? $errors : new \Illuminate\Support\ViewErrorBag])
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-success"><i class="fa-solid fa-floppy-disk" aria-hidden="true"></i> Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade modal-slide-up" id="editMuridModal" tabindex="-1" aria-labelledby="editMuridModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form id="editMuridForm" method="POST" action="{{ old('edit_id') ? route('murids.update', old('edit_id')) : '#' }}">
        @csrf
        @method('PUT')
        <input type="hidden" name="edit_id" value="{{ old('edit_id') }}">

        <div class="modal-header">
          <h5 class="modal-title" id="editMuridModalLabel">Edit Data Murid</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>

        <div class="modal-body">
          @include('murids._form', ['murid' => null, 'formPrefix' => 'edit', 'errors' => old('edit_id') ? $errors : new \Illuminate\Support\ViewErrorBag])
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-success"><i class="fa-solid fa-floppy-disk"></i> Update</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    var showModal = document.getElementById('showMuridModal');

    showModal.addEventListener('show.bs.modal', function (event) {
      var button = event.relatedTarget;

      if (!button) {
        return;
      }

      showModal.querySelectorAll('[data-detail]').forEach(function (detail) {
        detail.textContent = button.dataset[detail.dataset.detail] || '-';
      });
    });

    var modalElement = document.getElementById('editMuridModal');
    var form = document.getElementById('editMuridForm');

    modalElement.addEventListener('show.bs.modal', function (event) {
      var button = event.relatedTarget;

      if (!button) {
        return;
      }

      form.action = button.dataset.action;
      form.querySelector('[name="edit_id"]').value = button.dataset.id;
      form.querySelector('[name="nis"]').value = button.dataset.nis;
      form.querySelector('[name="nama"]').value = button.dataset.nama;
      form.querySelector('[name="rombel_id"]').value = button.dataset.rombelId;
      form.querySelector('[name="rayon_id"]').value = button.dataset.rayonId;
      form.querySelector('[name="alamat"]').value = button.dataset.alamat;
      form.querySelector('[name="no_telp"]').value = button.dataset.noTelp;
      form.querySelector('[name="jenis_kelamin"]').value = button.dataset.jenisKelamin;
    });

    @if ($errors->any() && old('edit_id'))
      new bootstrap.Modal(modalElement).show();
    @elseif ($errors->any() && old('create_murid'))
      new bootstrap.Modal(document.getElementById('createMuridModal')).show();
    @endif
  });
</script>
@endsection
