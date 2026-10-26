<ol class="ks-grid ks-flow">
    @foreach (\App\Content\Kerjasama::steps() as $index => $step)
    <li class="ks-flow-card"><span class="ks-number">{{ sprintf('%02d', $index + 1) }}</span><h3>{{ $step['title'] }}</h3><p>{{ $step['text'] }}</p></li>
    @endforeach
</ol>
