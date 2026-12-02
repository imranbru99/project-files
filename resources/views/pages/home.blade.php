@extends('layouts.app')

@section('title', 'Projectfile')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Montreal</p>
        <h1>Projectfile</h1>
        <p>Projectfile points at a file for a project, the version, and who uploaded it.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Files</a>
        </div>
        <ul><li><strong>Project</strong> — stored on each Project Files record.</li><li><strong>File</strong> — stored on each Project Files record.</li><li><strong>Version</strong> — stored on each Project Files record.</li><li><strong>Uploaded by</strong> — stored on each Project Files record.</li></ul>
    </div>
</section>
@endsection
