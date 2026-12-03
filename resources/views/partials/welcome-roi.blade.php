@php $wa = config('landing.whatsapp'); @endphp
<style>
.roi-grid{display:grid;grid-template-columns:1.1fr .9fr;gap:28px;align-items:stretch}
.roi-in,.roi-out{padding:32px;border-radius:22px;border:1px solid #1c2440}
.roi-in{background:#0b1020}
.roi-out{background:linear-gradient(160deg,#10183a,#0b1020);border-color:#2563eb;box-shadow:0 24px 60px rgba(37,99,235,.22);display:flex;flex-direction:column;justify-content:center}
.roi-in label{display:flex;justify-content:space-between;margin:0 0 6px;font-size:.88rem;font-weight:600;color:#cdd5ea}
.roi-in label output{color:#60a5fa}
.roi-in input[type=number]{width:100%;padding:12px 14px;margin-bottom:18px;border-radius:12px;border:1px solid #2a3558;background:#05070d;color:#fff;font-size:1rem;font-family:inherit}
.roi-in input[type=range]{width:100%;margin:0 0 18px;accent-color:#2563eb}
.roi-big{font-size:clamp(2rem,4vw,2.9rem);font-weight:800;color:#fff;line-height:1.1}
.roi-row{display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid #1c2440;color:#cdd5ea}
.roi-row b{color:#fff}
.roi-note{margin:16px 0 20px;font-size:.82rem;color:#7f8aa8;line-height:1.6}
@media(max-width:860px){.roi-grid{grid-template-columns:1fr}}
</style>
<section class="dps" id="roi">
    <div class="dps-wrap">
        <div class="dps-head rv">
            <span class="dps-k">Savings calculator</span>
            <h2>How much could better stock control save you?</h2>
            <p>Enter your numbers and adjust the assumptions. This is your own estimate, not a promise.</p>
        </div>
        <div class="roi-grid">
            <div class="roi-in rv">
                <label for="roiSales">Monthly sales (KES)</label>
                <input id="roiSales" type="number" min="0" step="1000" value="500000">
                <label for="roiLoss">Money lost to stock loss, expiry and mistakes <output id="roiLossOut">3%</output></label>
                <input id="roiLoss" type="range" min="0" max="15" step="0.5" value="3">
                <label for="roiRec">Share of that loss you expect to recover <output id="roiRecOut">25%</output></label>
                <input id="roiRec" type="range" min="0" max="100" step="5" value="25">
                <label for="roiHrs">Hours per week spent on stock counts and end-of-day sums</label>
                <input id="roiHrs" type="number" min="0" step="0.5" value="5">
                <label for="roiVal">Value of one hour of your time (KES)</label>
                <input id="roiVal" type="number" min="0" step="50" value="300">
            </div>
            <div class="roi-out rv" style="transition-delay:120ms">
                <span class="dps-k">Estimated gain per month</span>
                <div class="roi-big" id="roiTotal">KES 0</div>
                <div style="margin-top:18px">
                    <div class="roi-row"><span>From recovered losses</span><b id="roiA">KES 0</b></div>
                    <div class="roi-row"><span>From time saved</span><b id="roiB">KES 0</b></div>
                    <div class="roi-row"><span>Per year</span><b id="roiYear">KES 0</b></div>
                </div>
                <p class="roi-note">Based only on the numbers and assumptions you entered. Real results depend on your business.</p>
                <a class="dps-btn" id="roiWa" href="#" target="_blank" rel="noopener" style="text-align:center">Send me a detailed plan</a>
            </div>
        </div>
    </div>
</section>
<script>
(function(){
  var $=function(id){return document.getElementById(id)};
  var fmt=new Intl.NumberFormat('en-KE');
  function n(id){return parseFloat($(id).value)||0}
  function calc(){
    var sales=n('roiSales'),loss=n('roiLoss'),rec=n('roiRec'),hrs=n('roiHrs'),val=n('roiVal');
    $('roiLossOut').textContent=loss+'%';$('roiRecOut').textContent=rec+'%';
    var a=sales*(loss/100)*(rec/100),b=hrs*4.33*val,t=a+b;
    $('roiTotal').textContent='KES '+fmt.format(Math.round(t));
    $('roiA').textContent='KES '+fmt.format(Math.round(a));
    $('roiB').textContent='KES '+fmt.format(Math.round(b));
    $('roiYear').textContent='KES '+fmt.format(Math.round(t*12));
    var msg='Hello DantePOS, my monthly sales are about KES '+fmt.format(sales)+'. The calculator estimates KES '+fmt.format(Math.round(t))+' per month. Please send me a detailed plan.';
    $('roiWa').href='https://wa.me/{{ $wa }}?text='+encodeURIComponent(msg);
  }
  ['roiSales','roiLoss','roiRec','roiHrs','roiVal'].forEach(function(i){$(i).addEventListener('input',calc)});
  calc();
})();
</script>
