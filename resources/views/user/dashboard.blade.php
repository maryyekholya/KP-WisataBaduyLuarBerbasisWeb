@extends('layouts.user')

@section('content')
    <div class="tab-panel active" id="panel-dashboard">
        @include('user.tabs.dashboard-tab')
    </div>
    <div class="tab-panel" id="panel-paket">
        @include('user.tabs.paket-tab')
    </div>
    <div class="tab-panel" id="panel-jadwal">
        @include('user.tabs.jadwal-tab')
    </div>
    <div class="tab-panel" id="panel-reservasi">
        @include('user.tabs.reservasi-tab')
    </div>
    <div class="tab-panel" id="panel-pembayaran">
        @include('user.tabs.pembayaran-tab')
    </div>
    <div class="tab-panel" id="panel-tiket">
        @include('user.tabs.tiket-tab')
    </div>
    <div class="tab-panel" id="panel-profil">
        @include('user.tabs.profil-tab')
    </div>
@endsection