@extends('layouts.app')

@section('content')
<div class="container">
	<h1 class="mb-4">Daftar Driver</h1>

	<div class="mb-3">
		<a href="{{ route('admin.driver.create') }}" class="btn btn-primary">Tambah Driver</a>
	</div>

	@if(session('success'))
		<div class="alert alert-success">{{ session('success') }}</div>
	@endif

	<table class="table table-bordered table-striped">
		<thead>
			<tr>
				<th>Nama</th>
				<th>Armada</th>
				<th>Kontak</th>
				<th>Aksi</th>
			</tr>
		</thead>
		<tbody>
			@forelse($drivers as $driver)
				<tr>
					<td>{{ $driver->user->nama ?? '-' }}</td>
					<td>{{ $driver->armada->no_polisi ?? '-' }}</td>
					<td>{{ $driver->kontak ?? '-' }}</td>
					<td class="d-flex gap-2">
						<a href="{{ route('admin.driver.edit', $driver->id_driver) }}" class="btn btn-sm btn-warning">Edit</a>
						<form method="POST" action="{{ route('admin.driver.destroy', $driver->id_driver) }}" onsubmit="return confirm('Hapus driver ini?')">
							@csrf
							@method('DELETE')
							<button type="submit" class="btn btn-sm btn-danger">Hapus</button>
						</form>
					</td>
				</tr>
			@empty
				<tr>
					<td colspan="3" class="text-center">Belum ada data driver</td>
				</tr>
			@endforelse
		</tbody>
	</table>
</div>
@endsection


