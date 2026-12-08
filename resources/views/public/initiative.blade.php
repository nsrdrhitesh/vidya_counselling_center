@extends('layouts.public')
@section('title', $initiative->title)
@section('description', \Illuminate\Support\Str::limit(\Illuminate\Support\Str::squish($initiative->short_description), 155))
@section('canonical', $initiative->public_url)
@section('ogtitle', $initiative->title)
@section('ogdescription', \Illuminate\Support\Str::limit(\Illuminate\Support\Str::squish($initiative->short_description), 155))
@section('ogimage', $initiative->media->url)
@section('content')
<article class="section container initiative-detail">
    <x-public-breadcrumb :items="['Home' => route('home'), 'Social Initiatives' => route('home').'#initiatives-heading']" :current="$initiative->title" />
    <header>
        <h1>{{ $initiative->title }}</h1>
        <p>{{ $initiative->short_description }}</p>
    </header>
    <x-service-visual :image="$initiative->media" :priority="true" />
    <div class="article-body initiative-content">{{ $initiative->detailed_content }}</div>
</article>
@endsection
