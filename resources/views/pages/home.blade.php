@extends('layouts.app')

@section('title', 'Tajweedlab')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Islam</p>
        <h1>Tajweedlab</h1>
        <p>Tajweedlab logs a practice surah, the tajweed rule you drilled, and the correction your teacher gave.</p>
        <p>3 December 2026 is 23 Jumada al-Thani 1448 on the Umm al-Qura table published by Islamic Relief, and Rajab begins around 10 December. Ramadan 1447 was kept in February and March 2026. Ramadan 1448 is expected to start on the evening of 7 February 2027, still subject to local moon sighting. Prayer times follow the method a city actually uses: Umm al-Qura, Muslim World League, ISNA, Egyptian, or Karachi.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Tajweed</a></div>
        <ul><li><strong>Surah</strong> — recorded on each tajweed row.</li><li><strong>Tajweed rule</strong> — recorded on each tajweed row.</li><li><strong>Drilled</strong> — recorded on each tajweed row.</li><li><strong>Teacher</strong> — recorded on each tajweed row.</li><li><strong>Correction</strong> — recorded on each tajweed row.</li><li><strong>Passed</strong> — recorded on each tajweed row.</li><li><strong>Minutes</strong> — recorded on each tajweed row.</li><li><strong>Note</strong> — recorded on each tajweed row.</li></ul>
    </div>
</section>
@endsection
