@extends('layouts.app')

@section('title', 'Luachdesk')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Judaism</p>
        <h1>Luachdesk</h1>
        <p>Luachdesk pairs a civil date with the Hebrew date, the parasha of that week, and any festival that begins at sunset.</p>
        <p>Hanukkah 5787 begins at sunset on Friday 4 December 2026 and ends at nightfall on Saturday 12 December 2026. Shabbat falls inside the festival. Candles follow local lighting times, and the work restriction of the festival week applies to Shabbat itself.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Luach</a></div>
        <ul><li><strong>Civil label</strong> — recorded on each luach row.</li><li><strong>Civil date</strong> — recorded on each luach row.</li><li><strong>Hebrew date</strong> — recorded on each luach row.</li><li><strong>Parasha</strong> — recorded on each luach row.</li><li><strong>Festival</strong> — recorded on each luach row.</li><li><strong>Candle note</strong> — recorded on each luach row.</li><li><strong>Begins at sunset</strong> — recorded on each luach row.</li><li><strong>Note</strong> — recorded on each luach row.</li></ul>
    </div>
</section>
@endsection
