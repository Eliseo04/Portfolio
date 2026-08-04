@extends('layouts.app')

@section('title', 'Moh. Eka Ardiansyah | Web & Laravel Developer Portfolio')
@section('description', 'Portfolio resmi Moh. Eka Ardiansyah — Web Developer & Laravel Developer berpengalaman membangun sistem informasi, e-commerce, WhatsApp Blast API, dan sistem QR Code Ordering.')

@section('content')
    <x-hero :profile="$profile" />
    <x-about :profile="$profile" :stats="$stats" />
    <x-experience :experiences="$experiences" />
    <x-education :educations="$educations" />
    <x-skills :skills="$skills" />
    <x-projects :projects="$projects" />
    <x-certificates :certificates="$certificates" />
    <x-contact :profile="$profile" />
@endsection
