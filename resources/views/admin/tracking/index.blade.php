@extends('layouts.app')

@section('content')
<div class="container">
	<h1 class="mb-4">Tracking Terbaru per Armada</h1>

	<table class="table table-bordered table-striped">
		<thead>
			<tr>
				<th>Armada</th>
				<th>Driver</th>
				<th>Koordinat (Lat, Lng)</th>
				<th>Waktu</th>
			</tr>
		</thead>
		<tbody>
			@forelse($trackings as $idArmada => $records)
				@php $latest = $records->first(); @endphp
				<tr>
					<td>{{ $latest->armada->no_polisi ?? '-' }}</td>
					<td>{{ optional($latest->armada->driver->user ?? null)->nama ?? '-' }}</td>
					<td>{{ $latest->latitude }}, {{ $latest->longitude }}</td>
					<td>{{ $latest->waktu }}</td>
				</tr>
			@empty
				<tr>
					<td colspan="4" class="text-center">Belum ada data tracking</td>
				</tr>
			@endforelse
		</tbody>
	</table>

	<a href="{{ route('admin.tracking.map') }}" class="btn btn-primary">Lihat Peta</a>
</div>
@endsection


