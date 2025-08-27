@extends('layouts.app')

@section('content')
<div class="container">
	<h1 class="mb-4">Tambah User</h1>

	@if ($errors->any())
		<div class="alert alert-danger">
			<ul class="mb-0">
				@foreach ($errors->all() as $error)
					<li>{{ $error }}</li>
				@endforeach
			</ul>
		</div>
	@endif

	<form method="POST" action="{{ route('admin.users.store') }}" enctype="multipart/form-data">
		@csrf
		<div class="mb-3">
			<label class="form-label">Nama</label>
			<input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required>
		</div>
		<div class="mb-3">
			<label class="form-label">Email</label>
			<input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
		</div>
		<div class="mb-3">
			<label class="form-label">Password</label>
			<input type="password" name="password" class="form-control" required>
		</div>
		<div class="mb-3">
			<label class="form-label">Konfirmasi Password</label>
			<input type="password" name="password_confirmation" class="form-control" required>
		</div>
		<div class="mb-3">
			<label class="form-label">Level</label>
			<select name="level" class="form-select" required>
				<option value="">Pilih Level</option>
				<option value="1" @selected(old('level')=='1')>Admin</option>
				<option value="2" @selected(old('level')=='2')>Petugas</option>
				<option value="3" @selected(old('level')=='3')>Driver</option>
				<option value="4" @selected(old('level')=='4')>User</option>
			</select>
		</div>
		<div class="mb-3">
			<label class="form-label">Foto (opsional)</label>
			<input type="file" name="photo" class="form-control">
		</div>
		<button type="submit" class="btn btn-primary">Simpan</button>
		<a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Batal</a>
	</form>
</div>
@endsection


