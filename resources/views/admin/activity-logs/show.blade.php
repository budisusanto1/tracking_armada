@extends('layouts.app')

@section('content')
<div class="container">
	<h1 class="mb-4">Detail Log Aktivitas</h1>

	<div class="card">
		<div class="card-body">
			<dl class="row mb-0">
				<dt class="col-sm-3">Waktu</dt>
				<dd class="col-sm-9">{{ $activity->created_at }}</dd>

				<dt class="col-sm-3">User</dt>
				<dd class="col-sm-9">{{ $activity->user->nama ?? 'System' }}</dd>

				<dt class="col-sm-3">Aksi</dt>
				<dd class="col-sm-9">{{ $activity->action }}</dd>

				<dt class="col-sm-3">Deskripsi</dt>
				<dd class="col-sm-9">{{ $activity->description }}</dd>

				<dt class="col-sm-3">IP Address</dt>
				<dd class="col-sm-9">{{ $activity->ip_address }}</dd>

				<dt class="col-sm-3">User Agent</dt>
				<dd class="col-sm-9">{{ $activity->user_agent }}</dd>
			</dl>
		</div>
	</div>

	<a href="{{ route('admin.activity-logs.index') }}" class="btn btn-secondary mt-3">Kembali</a>
</div>
@endsection


