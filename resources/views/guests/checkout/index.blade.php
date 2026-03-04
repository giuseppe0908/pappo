@extends('layouts.user')

@section('content')
<section id="add-food " class="flex">
	<div id="root">
	<div class="container food-card">
		<div class="row">
			<div class="col-md-12 text-center uppercase">
				<h3>Conferma Ordine</h3>
				<p>Grazie! Il tuo ordine è stato inviato con successo.</p>
			</div>
		</div>
		<div class="row justify-content-center">
			<div class="col-md-8">
				<a href="{{ route('index') }}">Torna alla home</a>
			</div>
		</div>
	</div>
	</div>
</section>
@endsection
