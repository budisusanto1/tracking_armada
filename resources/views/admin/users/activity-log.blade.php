@extends('layouts.app')

@section('content')
<div class="container">
	<h1 class="mb-4">Aktivitas: {{ $user->nama }}</h1>

	<table class="table table-bordered table-striped">
		<thead>
			<tr>
				<th>Waktu</th>
				<th>Aksi</th>
				<th>Deskripsi</th>
				<th>IP</th>
			</tr>
		</thead>
		<tbody>
			@forelse($activities as $activity)
				<tr>
					<td>{{ $activity->created_at }}</td>
					<td>{{ $activity->action }}</td>
					<td>{{ $activity->description }}</td>
					<td>{{ $activity->ip_address }}</td>
				</tr>
			@empty
				<tr>
					<td colspan="4" class="text-center">Belum ada aktivitas</td>
				</tr>
			@endforelse
		</tbody>
	</table>

	{{ $activities->links() }}

	<a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Kembali</a>
</div>
@endsection


