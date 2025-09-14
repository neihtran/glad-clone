@extends('layouts.app')
@section('title',$page->title)
@section('content')
<h1 class="text-2xl font-semibold mb-4">{{ $page->title }}</h1>
<article class="prose max-w-none">{!! $page->content !!}</article>
@endsection
