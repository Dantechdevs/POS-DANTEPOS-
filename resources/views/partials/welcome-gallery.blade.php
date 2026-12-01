@php
$shots = [];
foreach (['png', 'jpg', 'jpeg', 'webp', 'svg'] as $ext) {
    foreach (glob(public_path('images/screens/*.' . $ext)) ?: [] as $f) { $shots[] = basename($f); }
}
sort($shots);
$shots = array_slice($shots, 0, 6);
@endphp
@if (count($shots))
<style>
.gal-frame{max-width:980px;margin:0 auto;border-radius:16px;overflow:hidden;background:#0b1020;border:1px solid #1c2440;box-shadow:0 30px 80px rgba(37,99,235,.22)}
.gal-bar{display:flex;align-items:center;gap:7px;padding:12px 16px;background:#0f1424;border-bottom:1px solid #1c2440}
.gal-bar i{width:11px;height:11px;border-radius:50%;background:#2a3558}
.gal-bar i:nth-child(1){background:#ef4444}.gal-bar i:nth-child(2){background:#f59e0b}.gal-bar i:nth-child(3){background:#22c55e}
.gal-bar span{margin-left:12px;flex:1;max-width:340px;padding:4px 12px;border-radius:8px;background:#05070d;color:#7f8aa8;font-size:.78rem}
.gal-view{position:relative;aspect-ratio:16/9;background:#05070d}
.gal-view img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:top;opacity:0;transition:opacity .45s}
.gal-view img.on{opacity:1}
.gal-tabs{display:flex;flex-wrap:wrap;gap:10px;justify-content:center;margin-top:26px}
.gal-tabs button{padding:10px 20px;border-radius:999px;border:1px solid #2a3558;background:transparent;color:#cdd5ea;font-weight:600;cursor:pointer;font-family:inherit;transition:.2s}
.gal-tabs button:hover{border-color:#2563eb}
.gal-tabs button.on{background:#2563eb;border-color:#2563eb;color:#fff}
</style>
<section class="dps" id="screenshots">
    <div class="dps-wrap">
        <div class="dps-head rv">
            <span class="dps-k">See it in action</span>
            <h2>A POS your cashiers will learn in minutes</h2>
            <p>Clean screens, fast checkout and clear reports. Click through the tabs to explore.</p>
        </div>
        <div class="gal-frame rv">
            <div class="gal-bar"><i></i><i></i><i></i><span>dantepos.co.ke</span></div>
            <div class="gal-view" id="galView">
                @foreach ($shots as $s)
                    <img src="{{ asset('images/screens/' . $s) }}" alt="{{ \Illuminate\Support\Str::headline(pathinfo($s, PATHINFO_FILENAME)) }}" class="{{ $loop->first ? 'on' : '' }}" loading="lazy">
                @endforeach
            </div>
        </div>
        <div class="gal-tabs rv" id="galTabs">
            @foreach ($shots as $s)
                <button type="button" class="{{ $loop->first ? 'on' : '' }}" data-i="{{ $loop->index }}">{{ \Illuminate\Support\Str::headline(pathinfo($s, PATHINFO_FILENAME)) }}</button>
            @endforeach
        </div>
    </div>
</section>
<script>
(function(){
  var imgs=document.querySelectorAll('#galView img'),btns=document.querySelectorAll('#galTabs button'),cur=0,timer;
  function show(i){cur=i;imgs.forEach(function(m,k){m.classList.toggle('on',k===i)});btns.forEach(function(b,k){b.classList.toggle('on',k===i)});}
  btns.forEach(function(b){b.addEventListener('click',function(){show(+b.getAttribute('data-i'));clearInterval(timer);});});
  if(imgs.length>1){timer=setInterval(function(){show((cur+1)%imgs.length)},4500);}
})();
</script>
@endif
