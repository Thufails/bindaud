@extends('layouts.app')
@section('title', 'Input Target/Realisasi')

@section('content')
<h4>✍️ Input Target / Realisasi</h4>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-3">
        <label class="form-label">Entitas</label>
        <select name="kd_entitas" class="form-select" onchange="this.form.submit()">
            @foreach($daftarEntitas as $e)
                <option value="{{ $e->kd_entitas }}" @selected($kdEntitas == $e->kd_entitas)>
                    {{ $e->kd_