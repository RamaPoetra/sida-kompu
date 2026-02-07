@extends('layouts.app')

@section('layout-content')
<div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">

        @include('partials.pegawai.sidebar')

        <div class="layout-page">

            @include('partials.pegawai.navbar')

            <div class="content-wrapper">
                <div class="container-xxl flex-grow-1 container-p-y">
                    @yield('content')
                </div>

                @include('partials.footer')
            </div>

        </div>
    </div>
</div>
@endsection
