@extends('layouts.admin')

@section('content')
 <h1>ファッション</h1>
    @foreach($products as $product)
        <div>{{ $product->name }}</div>
    @endforeach
@endsection