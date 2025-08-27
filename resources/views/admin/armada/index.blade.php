@extends('layouts.app')

@section('content')
<div class="container">
	<h1 class="mb-4">Daftar Armada</h1>

	<div class="mb-3">
		<a href="{{ route('admin.armada.create') }}" class="btn btn-primary">Tambah Armada</a>
	</div>

	@if(session('success'))
		<div class="alert alert-success">{{ session('success') }}</div>
	@endif

	<table class="table table-bordered table-striped">
		<thead>
			<tr>
				<th>No Polisi</th>
				<th>Tipe</th>
				<th>Kapasitas</th>
				<th>Driver</th>
				<th>Aksi</th>
			</tr>
		</thead>
		<tbody>
			@forelse($armadas as $armada)
				<tr>
					<td>{{ $armada->no_polisi }}</td>
					<td>{{ $armada->tipe }}</td>
					<td>{{ $armada->kapasitas ?? '-' }}</td>
					<td>
						{{ optional($armada->driver->user ?? null)->nama ?? '-' }}
						@if(optional($armada->driver)->kontak)
							<br><small class="text-muted">{{ $armada->driver->kontak }}</small>
						@endif
					</td>
					<td class="d-flex gap-2">
						<a href="{{ route('admin.armada.edit', $armada->id_armada) }}" class="btn btn-sm btn-warning">Edit</a>
						<form method="POST" action="{{ route('admin.armada.destroy', $armada->id_armada) }}" onsubmit="return confirm('Hapus armada ini?')">
							@csrf
							@method('DELETE')
							<button type="submit" class="btn btn-sm btn-danger">Hapus</button>
						</form>
					</td>
				</tr>
			@empty
				<tr>
					<td colspan="4" class="text-center">Belum ada data armada</td>
				</tr>
			@endforelse
		</tbody>
	</table>
</div>
@endsection


