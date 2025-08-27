@extends('layouts.app')

@section('content')
<div class="container">
	<h1 class="mb-4">Log Aktivitas</h1>

	<form method="GET" class="row g-2 mb-3">
		<div class="col-md-3">
			<label class="form-label">User</label>
			<select name="user_id" class="form-select">
				<option value="">Semua</option>
				@foreach($users as $u)
					<option value="{{ $u->id }}" @selected(request('user_id')==$u->id)>{{ $u->nama }}</option>
				@endforeach
			</select>
		</div>
		<div class="col-md-3">
			<label class="form-label">Aksi</label>
			<select name="action" class="form-select">
				<option value="">Semua</option>
				@foreach($actions as $action)
					<option value="{{ $action }}" @selected(request('action')==$action)>{{ $action }}</option>
				@endforeach
			</select>
		</div>
		<div class="col-md-2">
			<label class="form-label">Dari</label>
			<input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
		</div>
		<div class="col-md-2">
			<label class="form-label">Sampai</label>
			<input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
		</div>
		<div class="col-md-2 d-flex align-items-end gap-2">
			<button class="btn btn-primary" type="submit">Filter</button>
			<a class="btn btn-secondary" href="{{ route('admin.activity-logs.index') }}">Reset</a>
		</div>
	</form>

	<div class="mb-3 d-flex gap-2">
		<a href="{{ route('admin.activity-logs.export', request()->all()) }}" class="btn btn-success">Export CSV</a>
		<form method="POST" action="{{ route('admin.activity-logs.clear') }}" onsubmit="return confirm('Hapus log lama?')">
			@csrf
			<input type="number" name="days" class="form-control d-inline-block" style="width:120px" placeholder="Hari" min="1" max="365" required>
			<button type="submit" class="btn btn-danger">Clear</button>
		</form>
	</div>

	<table class="table table-bordered table-striped">
		<thead>
			<tr>
				<th>Waktu</th>
				<th>User</th>
				<th>Aksi</th>
				<th>Deskripsi</th>
				<th></th>
			</tr>
		</thead>
		<tbody>
			@foreach($activities as $activity)
				<tr>
					<td>{{ $activity->created_at }}</td>
					<td>{{ $activity->user->nama ?? 'System' }}</td>
					<td>{{ $activity->action }}</td>
					<td>{{ \Illuminate\Support\Str::limit($activity->description, 80) }}</td>
					<td>
						<a href="{{ route('admin.activity-logs.show', $activity) }}" class="btn btn-sm btn-info">Detail</a>
					</td>
				</tr>
			@endforeach
		</tbody>
	</table>

	{{ $activities->links() }}
</div>
@endsection


