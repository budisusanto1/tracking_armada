@extends('layouts.app')

@section('content')
<div class="container">
	<h1 class="mb-4">Edit Driver</h1>

	@if ($errors->any())
		<div class="alert alert-danger">
			<ul class="mb-0">
				@foreach ($errors->all() as $error)
					<li>{{ $error }}</li>
				@endforeach
			</ul>
		</div>
	@endif

	<form method="POST" action="{{ route('admin.driver.update', $driver->id_driver) }}">
		@csrf
		@method('PUT')
		<div class="mb-3">
			<label for="id_user" class="form-label">User</label>
			<select id="id_user" name="id_user" class="form-select" required>
				@foreach($users as $user)
					<option value="{{ $user->id }}" @selected(old('id_user',$driver->id_user)==$user->id)>{{ $user->nama }} ({{ $user->email }})</option>
				@endforeach
			</select>
		</div>
		<div class="mb-3">
			<label for="id_armada" class="form-label">Armada</label>
			<select id="id_armada" name="id_armada" class="form-select" required>
				@foreach($armadas as $armada)
					<option value="{{ $armada->id_armada }}" @selected(old('id_armada',$driver->id_armada)==$armada->id_armada)>{{ $armada->no_polisi }} - {{ $armada->tipe }}</option>
				@endforeach
			</select>
		</div>
		<div class="mb-3">
			<label for="kontak" class="form-label">Kontak</label>
			<input type="text" id="kontak" name="kontak" class="form-control" value="{{ old('kontak', $driver->kontak) }}">
		</div>
		<button type="submit" class="btn btn-primary">Simpan</button>
		<a href="{{ route('admin.driver.index') }}" class="btn btn-secondary">Batal</a>
	</form>
</div>
@endsection


