@extends('layouts.app')

@section('content')
<div class="container">
	<h1 class="mb-4">Manajemen Users</h1>

	<div class="mb-3 d-flex gap-2">
		<a href="{{ route('admin.users.create') }}" class="btn btn-primary">Tambah User</a>
	</div>

	@if(session('success'))
		<div class="alert alert-success">{{ session('success') }}</div>
	@endif

	<table class="table table-bordered table-striped">
		<thead>
			<tr>
				<th>Nama</th>
				<th>Email</th>
				<th>Level</th>
				<th>Armada</th>
				<th>Aksi</th>
			</tr>
		</thead>
		<tbody>
			@foreach($users as $user)
				<tr>
					<td>{{ $user->nama }}</td>
					<td>{{ $user->email }}</td>
					<td>{{ $user->level }}</td>
					<td>{{ $user->driver->armada->no_polisi ?? '-' }}</td>
					<td class="d-flex gap-2">
						<a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-warning">Edit</a>
						<a href="{{ route('admin.users.activity-log', $user) }}" class="btn btn-sm btn-info">Aktivitas</a>
						<form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus user ini?')">
							@csrf
							@method('DELETE')
							<button type="submit" class="btn btn-sm btn-danger">Hapus</button>
						</form>
					</td>
				</tr>
			@endforeach
		</tbody>
	</table>

	{{ $users->links() }}
</div>
@endsection


