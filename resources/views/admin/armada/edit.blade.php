@extends('layouts.app')

@section('content')
<div class="container">
	<h1 class="mb-4">Edit Armada</h1>

	@if ($errors->any())
		<div class="alert alert-danger">
			<ul class="mb-0">
				@foreach ($errors->all() as $error)
					<li>{{ $error }}</li>
				@endforeach
			</ul>
		</div>
	@endif

	<form method="POST" action="{{ route('admin.armada.update', $armada->id_armada) }}">
		@csrf
		@method('PUT')
		<div class="mb-3">
			<label for="no_polisi" class="form-label">No Polisi</label>
			<input type="text" class="form-control" id="no_polisi" name="no_polisi" value="{{ old('no_polisi', $armada->no_polisi) }}" required>
		</div>
		<div class="mb-3">
			<label for="tipe" class="form-label">Tipe</label>
			<input type="text" class="form-control" id="tipe" name="tipe" value="{{ old('tipe', $armada->tipe) }}" required>
		</div>
		<div class="mb-3">
			<label for="kapasitas" class="form-label">Kapasitas</label>
			<input type="number" class="form-control" id="kapasitas" name="kapasitas" value="{{ old('kapasitas', $armada->kapasitas) }}" min="0">
		</div>
		<div class="mb-3">
			<label for="driver_user_id" class="form-label">Assign/Ubah Driver (opsional)</label>
			<select id="driver_user_id" name="driver_user_id" class="form-select">
				<option value="">-- Biarkan tanpa driver --</option>
				@php
					$availableUsers = \App\Models\User::where('level',3)
						->where(function($q) use($armada){
							$q->whereDoesntHave('driver')->orWhereHas('driver', function($qq) use($armada){
								$qq->where('id_armada',$armada->id_armada);
							});
						})
						->orderBy('nama')
						->get();
				@endphp
				@foreach($availableUsers as $user)
					<option value="{{ $user->id }}" @selected(old('driver_user_id', optional($armada->driver)->id_user)==$user->id)>{{ $user->nama }} ({{ $user->email }})</option>
				@endforeach
			</select>
		</div>
		<div class="mb-3">
			<label for="kontak" class="form-label">Kontak Driver (opsional)</label>
			<input type="text" id="kontak" name="kontak" class="form-control" value="{{ old('kontak', optional($armada->driver)->kontak) }}">
		</div>
		<button type="submit" class="btn btn-primary">Simpan</button>
		<a href="{{ route('admin.armada.index') }}" class="btn btn-secondary">Batal</a>
	</form>
</div>
@endsection


