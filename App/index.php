<?php
ini_set("session.cookie_httponly", "1");
ini_set("session.use_strict_mode", "1");
if ((!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off") || (isset($_SERVER["HTTP_X_FORWARDED_PROTO"]) && $_SERVER["HTTP_X_FORWARDED_PROTO"] === "https")) {
    ini_set("session.cookie_secure", "1");
}
session_start();

header("Content-Type: text/html; charset=UTF-8");
header("X-Frame-Options: DENY");
header("X-Content-Type-Options: nosniff");
header("Referrer-Policy: no-referrer");
header("Permissions-Policy: geolocation=(), microphone=(), camera=()");
header("Cache-Control: no-store");

$error = "";

function page_url() { return strtok($_SERVER["REQUEST_URI"], "?"); }
function csrf_token() {
    if (!isset($_SESSION["csrf_token"])) { $_SESSION["csrf_token"] = bin2hex(random_bytes(32)); }
    return $_SESSION["csrf_token"];
}
if (isset($_POST["open_invitation"])) {
    if (!isset($_POST["csrf_token"], $_SESSION["csrf_token"]) || !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])) {
        $error = "Please refresh and slide to open.";
    } else {
        $_SESSION["authenticated"] = true;
        header("Location: " . page_url());
        exit;
    }
}

if (!isset($_SESSION["authenticated"]) || $_SESSION["authenticated"] !== true) {
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="robots" content="noindex, nofollow">
  <title>Save the Date</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Mono&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root { 
      --pine:#0b2219; 
      --pine-light:#153d2e;
      --crimson:#a81c24; 
      --crimson-hover:#87131a;
      --gold:#d4af37; 
      --gold-light:#f7eaad;
      --paper:#fffdf9; 
      --snow:#f4efe6;
      --muted:#667a70; 
      --line:#e2dad0; 
    }
    * { box-sizing:border-box; } 
    html { min-height:100%; background:#112a20; -webkit-text-size-adjust:100%; text-size-adjust:100%; }
    
    body { 
      min-height:100vh; 
      min-height:100dvh; 
      margin:0; 
      overflow-x:hidden; 
      color:var(--pine); 
      font-family:Manrope,system-ui,sans-serif; 
      background: radial-gradient(circle at 50% 30%, #17382b 0%, #081711 100%);
      position: relative;
    }

    /* Subtle Festive Snow Layer */
    body::before {
      content: "";
      position: absolute;
      top: 0; left: 0; right: 0; bottom: 0;
      background-image: 
        radial-gradient(rgba(255, 255, 255, 0.4) 1px, transparent 1px),
        radial-gradient(rgba(255, 255, 255, 0.25) 1.5px, transparent 1.5px);
      background-size: 40px 40px, 80px 80px;
      background-position: 0 0, 20px 20px;
      pointer-events: none;
    }

    .frame { 
      width:min(1180px,100%); 
      min-height:100vh; 
      min-height:100dvh; 
      margin:auto; 
      padding:max(18px,env(safe-area-inset-top)) max(18px,env(safe-area-inset-right)) max(18px,env(safe-area-inset-bottom)) max(18px,env(safe-area-inset-left)); 
      display:grid; 
      place-items:center; 
      position:relative; 
      z-index: 1;
    }

    .holly { 
      position:absolute; 
      width:clamp(180px,28vw,380px); 
      opacity:.85; 
      pointer-events:none; 
    }
    .holly--top { top:-20px; right:-25px; transform:rotate(10deg); }
    .holly--bottom { left:-40px; bottom:-40px; transform:scaleX(-1) rotate(15deg); }

    .invitation { 
      width:min(100%,920px); 
      min-height:clamp(580px,72dvh,660px); 
      display:grid; 
      grid-template-columns:46% 54%; 
      background:var(--paper); 
      border:1px solid rgba(212, 175, 55, 0.4); 
      border-radius:28px; 
      overflow:hidden; 
      box-shadow:0 30px 90px rgba(0,0,0,0.5), 0 0 40px rgba(212, 175, 55, 0.15); 
    }

    .art { 
      position:relative; 
      display:flex; 
      flex-direction:column; 
      justify-content:space-between; 
      padding:44px; 
      color:#fbfaf2; 
      background: linear-gradient(160deg, #0e2b20 0%, #061811 100%); 
      isolation:isolate; 
      overflow:hidden; 
      border-right: 1px solid rgba(212, 175, 55, 0.2);
    }
    .art::before { 
      content:""; 
      position:absolute; 
      width:380px; 
      height:380px; 
      top:-90px; 
      left:-120px; 
      border:1px dashed rgba(212,175,55,.3); 
      border-radius:50%; 
      box-shadow:0 0 0 38px rgba(212,175,55,.05), 0 0 0 77px rgba(255,255,255,.02); 
    }
    .art::after { 
      content:""; 
      position:absolute; 
      right:-100px; 
      bottom:-150px; 
      width:380px; 
      height:380px; 
      border-radius:50%; 
      background: radial-gradient(circle, var(--crimson) 0%, transparent 70%); 
      opacity:.4; 
    }

    .monogram { 
      width:66px; 
      height:66px; 
      display:grid; 
      place-items:center; 
      border:1px solid var(--gold); 
      border-radius:50%; 
      font-size:28px; 
      z-index:1; 
      background: rgba(212, 175, 55, 0.1);
      box-shadow: 0 0 15px rgba(212, 175, 55, 0.2);
    }
    .art-copy { max-width:280px; position:relative; z-index:1; }
    .art-label, .kicker { 
      margin:0 0 12px; 
      font-family:"DM Mono",monospace; 
      font-size:10px; 
      font-weight:400; 
      letter-spacing:.2em; 
      text-transform:uppercase; 
      color: var(--gold);
    }
    .art h2 { 
      margin:0; 
      font-family:'Playfair Display',Georgia,serif; 
      font-size:clamp(36px,5vw,54px); 
      font-weight:600; 
      line-height:1.08; 
      letter-spacing:-.02em; 
      color: #fff;
    }
    .art h2 i { font-style: italic; font-weight: 400; color: var(--gold-light); }
    .art-footer { position:relative; z-index:1; font-size:13px; line-height:1.6; color:rgba(255,255,255,.75); }

    .access { 
      display:flex; 
      flex-direction:column; 
      justify-content:center; 
      padding:clamp(34px,6vw,78px); 
      background: var(--paper);
    }
    .topline { 
      display:flex; 
      align-items:center; 
      justify-content:space-between; 
      margin-bottom:clamp(38px,7vw,72px); 
    }
    .topline span { 
      font-family:"DM Mono",monospace; 
      font-size:10px; 
      letter-spacing:.15em; 
      text-transform:uppercase; 
      color:var(--muted); 
    }
    .seal { 
      width:12px; 
      height:12px; 
      border-radius:50%; 
      background:var(--crimson); 
      box-shadow:0 0 0 6px rgba(168, 28, 36, 0.15); 
    }
    .kicker { color:var(--crimson); font-weight: 600; }

    h1 { 
      max-width:440px; 
      margin:0 0 16px; 
      font-family:'Playfair Display',Georgia,serif; 
      font-size:clamp(34px,4.8vw,50px); 
      font-weight:600; 
      line-height:1.08; 
      color: var(--pine);
    }
    .intro { max-width:440px; margin:0 0 30px; color:var(--muted); font-size:15px; line-height:1.7; } 
    
    form { width:min(100%,410px); } 
    label { display:block; margin-bottom:9px; color:var(--pine); font-size:12px; font-weight:700; letter-spacing: 0.02em; } 
    input { 
      width:100%; 
      height:56px; 
      padding:0 18px; 
      border:1px solid var(--line); 
      border-radius:12px; 
      outline:none; 
      color:var(--pine); 
      background:#fff; 
      font:600 16px/1 Manrope,sans-serif; 
      transition:.2s ease; 
    } 
    input::placeholder { color:#a8b5ad; font-weight:400; } 
    input:focus { 
      border-color:var(--gold); 
      box-shadow:0 0 0 4px rgba(212, 175, 55, 0.2); 
    } 
    button { 
      width:100%; 
      min-height:56px; 
      margin-top:14px; 
      border:0; 
      border-radius:12px; 
      cursor:pointer; 
      touch-action:manipulation; 
      color:#fff; 
      background:var(--crimson); 
      font:700 14px/1 Manrope,sans-serif; 
      letter-spacing:.06em; 
      text-transform: uppercase;
      transition:transform .2s ease, background .2s ease, box-shadow .2s ease; 
      box-shadow: 0 4px 14px rgba(168, 28, 36, 0.25);
    } 
    button:hover { 
      transform:translateY(-2px); 
      background:var(--crimson-hover); 
      box-shadow: 0 6px 20px rgba(168, 28, 36, 0.35);
    } 
    .error { margin:14px 0 0; color:var(--crimson); font-size:12px; font-weight:700; line-height:1.55; } 
    .privacy { margin:24px 0 0; color:#8a9990; font-size:11px; line-height:1.6; }

    @media (max-width:700px) { 
      .frame { padding:max(16px,env(safe-area-inset-top)) max(16px,env(safe-area-inset-right)) max(16px,env(safe-area-inset-bottom)) max(16px,env(safe-area-inset-left)); }
      .invitation { grid-template-columns:1fr; min-height:0; border-radius:22px; }
      .art { min-height:clamp(210px,34svh,270px); padding:28px; border-right: none; border-bottom: 1px solid rgba(212, 175, 55, 0.2); }
      .art h2 { font-size:38px; }
      .art-footer { display:none; }
      .access { padding:clamp(32px,9vw,42px) clamp(22px,7vw,32px) clamp(34px,9vw,44px); }
      .topline { margin-bottom:clamp(30px,8vw,44px); }
      .holly { display:none; } 
    }
    @media (max-width:380px) { 
      .frame { padding-inline:10px; }
      .invitation { border-radius:18px; }
      .art { min-height:205px; padding:22px; }
      .monogram { width:52px; height:52px; font-size:24px; }
      .art h2 { font-size:34px; }
      .access { padding:28px 20px 32px; } 
      h1 { font-size:32px; }
      .intro { margin-bottom:22px; font-size:14px; }
      .privacy { margin-top:18px; } 
    }
    @media (prefers-reduced-motion:no-preference) { 
      .invitation { animation:arrive .7s cubic-bezier(.2,.8,.2,1) both; } 
      @keyframes arrive { from { opacity:0; transform:translateY(18px); } to { opacity:1; transform:none; } } 
    }
    /* Minimal invitation gate overrides */
    :root { --pine:#24322a; --pine-light:#3d5144; --crimson:#8d3f49; --crimson-hover:#71313a; --gold:#b49a6a; --gold-light:#e4d9b9; --paper:#f8f6ef; --snow:#efede4; --muted:#788178; --line:#d9d4c8; }
    html { background:#e9e6dc; }
    body { color:var(--pine); background:radial-gradient(circle at 50% 25%,#f3f1e9 0%,#e5e2d8 100%); }
    body::before,.holly { display:none; }
    .frame { width:min(1120px,100%); padding:clamp(16px,4vw,48px); }
    .invitation { width:min(100%,1020px); min-height:0; grid-template-columns:42% 58%; border:1px solid #d4cbb7; border-radius:3px; box-shadow:0 24px 70px rgba(46,48,38,.12); background:var(--paper); }
    .art { min-height:620px; padding:clamp(30px,4vw,58px); background:linear-gradient(155deg,#526b55,#344b3a 57%,#273b30); border-right:1px solid rgba(212,199,161,.45); }
    .art::before { width:330px;height:330px;top:-110px;left:-120px;border-color:rgba(238,225,184,.27);box-shadow:0 0 0 34px rgba(238,225,184,.035),0 0 0 72px rgba(238,225,184,.025); }
    .art::after { width:260px;height:260px;right:-150px;bottom:-160px;background:radial-gradient(circle,rgba(147,75,75,.45),transparent 70%); }
    .monogram { width:54px;height:54px;border-color:rgba(239,224,182,.8);font-size:19px;background:transparent;box-shadow:none; }
    .art h2 { font-size:clamp(35px,4.2vw,52px);font-weight:500;line-height:1.12; }
    .art-label,.kicker { font-size:9px;letter-spacing:.22em; }
    .art-footer { font-size:12px;color:rgba(255,255,255,.68); }
    .access { padding:clamp(38px,6vw,76px); }
    .topline { margin-bottom:clamp(42px,7vw,76px); }
    .topline span { font-size:9px;letter-spacing:.17em; }
    .seal { width:7px;height:7px;box-shadow:0 0 0 4px rgba(141,63,73,.12); }
    h1 { font-size:clamp(37px,4.4vw,53px);font-weight:500;letter-spacing:-.035em;line-height:1.06;margin-bottom:15px; }
    .intro { max-width:330px;margin-bottom:32px;font-size:14px;line-height:1.65; }
    .access-form { width:min(100%,410px); }
    .gate-label { display:flex;justify-content:space-between;align-items:center;margin:0 0 10px;color:#7d8579;font:9px "DM Mono",monospace;letter-spacing:.13em;text-transform:uppercase; }
    .gate-label strong { color:var(--crimson);font-weight:500; }
    .slide-control { width:100%;height:66px;margin:0;border:0;border-radius:3px;position:relative;overflow:hidden;background:linear-gradient(105deg,#984750,#803640);box-shadow:0 7px 16px rgba(104,47,52,.15),inset 0 1px rgba(255,255,255,.2);touch-action:pan-y;user-select:none;-webkit-user-select:none;outline:none; }
    .slide-control:focus-visible { box-shadow:0 0 0 3px var(--paper),0 0 0 5px #687a69,0 7px 16px rgba(104,47,52,.15); }
    .slide-fill { position:absolute;inset:0 auto 0 0;width:0;background:linear-gradient(100deg,#682f38,#79333c);will-change:width; }
    .slide-copy { position:absolute;inset:0;z-index:1;display:grid;place-items:center;padding:0;color:#fffaf2;font:500 10px "DM Mono",monospace;letter-spacing:.2em;pointer-events:none;text-align:center; }
    .slide-copy span { white-space:nowrap; }
    .slide-handle { position:absolute;z-index:2;left:7px;top:7px;width:52px;height:52px;display:grid;place-items:center;background:linear-gradient(135deg,#fffdf7,#e8e1d3);border:1px solid rgba(180,154,106,.8);box-shadow:0 3px 8px rgba(40,27,22,.2),inset 0 0 0 3px rgba(255,255,255,.6);color:#71313a;will-change:left; }
    .slide-handle::before,.slide-handle::after { content:"";position:absolute;width:9px;height:9px;border-top:1.5px solid;border-right:1.5px solid;transform:rotate(45deg); }
    .slide-handle::before { margin-left:-6px; }.slide-handle::after { margin-left:5px; }
    .slide-control:not(.touched) .slide-handle { animation:slideNudge 1.25s ease-in-out infinite alternate; }
    @keyframes slideNudge { from { left:7px; } to { left:17px; } }
    .slide-control:focus .slide-handle,.slide-control.touched .slide-handle { animation:none; }
    .gate-help { margin:11px 1px 0;color:#8a9086;font-size:10px;line-height:1.55; }
    .privacy { margin:26px 0 0;color:#92958b;font:8px "DM Mono",monospace;letter-spacing:.08em;text-transform:uppercase; }
    .error { margin:12px 0 0;color:var(--crimson);font-size:11px; }
    @media(max-width:700px) { .frame { width:100%;min-height:100svh;min-height:100dvh;padding:max(10px,env(safe-area-inset-top)) max(10px,env(safe-area-inset-right)) max(10px,env(safe-area-inset-bottom)) max(10px,env(safe-area-inset-left)); }.invitation { width:min(100%,460px);min-height:0;margin:auto;grid-template-columns:1fr; }.art { min-height:clamp(190px,28dvh,240px);padding:23px 25px;border-right:0;border-bottom:1px solid rgba(212,199,161,.45); }.monogram { width:42px;height:42px; }.art h2 { font-size:34px; }.art-footer { display:block;max-width:320px;font-size:10px; }.access { width:100%;padding:27px 25px 25px; }.topline { margin-bottom:27px; }.intro { margin-bottom:20px; }.slide-control { height:62px; }.slide-handle { width:48px;height:48px; }.slide-copy { padding:0;text-align:center; }.privacy { margin-top:17px; } }
    @media(max-width:380px) { .frame { padding:max(8px,env(safe-area-inset-top)) max(8px,env(safe-area-inset-right)) max(8px,env(safe-area-inset-bottom)) max(8px,env(safe-area-inset-left)); }.invitation { border-radius:2px; }.art { min-height:clamp(170px,25dvh,205px);padding:19px 21px; }.art h2 { font-size:31px; }.access { padding:23px 20px 21px; }h1 { font-size:30px; }.topline { margin-bottom:22px; }.intro { margin-bottom:17px;font-size:13px; }.gate-help { margin-top:8px; }.privacy { margin-top:13px; } }
    @media(max-width:700px) and (max-height:740px) { .art { min-height:178px;padding-top:18px;padding-bottom:18px; }.art-footer { font-size:9px;line-height:1.45; }.access { padding-top:20px;padding-bottom:18px; }.topline { margin-bottom:18px; }.kicker { margin-bottom:8px; }.intro { margin-bottom:14px; }.privacy { margin-top:10px; } }
  </style>
</head>
<body>
  <main class="frame">
    <section class="invitation" aria-label="Invitation access">
      <aside class="art">
        <div class="monogram" aria-hidden="true">✳</div>
        <div class="art-copy">
          <p class="art-label">Invitation</p>
          <h2>A day to <i>remember.</i></h2>
        </div>
        <p class="art-footer">A gathering, thoughtfully kept.</p>
      </aside>

      <section class="access">
        <div class="topline">
          <span>SAVE THE DATE</span>
          <i class="seal" aria-hidden="true"></i>
        </div>
        
        <p class="kicker">With joyful hearts</p>
        <h1>You’re Cordially Invited</h1>
        <p class="intro">The pleasure of your company is requested</p>
        
        <form class="access-form" method="post" autocomplete="off" id="access-form">
          <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(csrf_token(), ENT_QUOTES, "UTF-8"); ?>">
          <input type="hidden" name="open_invitation" value="1">
          <div class="gate-label"><strong>Invitation</strong><span>Slide to open</span></div>
          <div class="slide-control" id="slide-control" role="slider" tabindex="0" aria-label="Slide to open invitation" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" aria-valuetext="Slide to open">
            <div class="slide-fill" id="slide-fill"></div>
            <div class="slide-copy"><span id="slide-copy-text">SLIDE TO OPEN</span></div>
            <div class="slide-handle" id="slide-handle" aria-hidden="true"></div>
          </div>
          <p class="gate-help">Slide to reveal the details.</p>
          <?php if ($error !== "") { ?>
            <p class="error" role="alert"><?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?></p>
          <?php } ?>
        </form>
        
        <p class="privacy">A private invitation</p>
      </section>
    </section>
  </main>
<script>
(()=>{
  const track=document.getElementById('slide-control'),handle=document.getElementById('slide-handle'),fill=document.getElementById('slide-fill'),copy=document.getElementById('slide-copy-text'),form=document.getElementById('access-form');
  if(!track||!handle||!fill||!form)return;
  let value=0,dragging=false,startX=0,startValue=0,submitted=false,lastPulse=0;
  const clamp=(n,min,max)=>Math.max(min,Math.min(max,n));
  const travel=()=>track.clientWidth-handle.offsetWidth-14;
  function render(next,animate=false){value=clamp(next,0,100);const x=7+travel()*value/100;handle.style.transition=animate?'left .42s cubic-bezier(.2,.8,.25,1)':'none';fill.style.transition=animate?'width .42s cubic-bezier(.2,.8,.25,1)':'none';handle.style.left=x+'px';fill.style.width=(14+x)+'px';const text=value>=70?'ALMOST THERE':value>13?'KEEP SLIDING':'SLIDE TO OPEN';copy.textContent=text;track.setAttribute('aria-valuenow',Math.round(value));track.setAttribute('aria-valuetext',text);if(value>=lastPulse+15&&value<100){lastPulse=value;if('vibrate'in navigator)navigator.vibrate(12)}if(value>=100&&!submitted){submitted=true;form.requestSubmit()}}
  function start(x){if(submitted)return;track.classList.add('touched');dragging=true;startX=x;startValue=value;handle.style.transition='none';fill.style.transition='none'}
  function move(x){if(!dragging)return;render(startValue+(x-startX)/travel()*100)}
  function end(){if(!dragging)return;dragging=false;if(value<100)render(0,true)}
  track.addEventListener('pointerdown',e=>{if(e.button!==undefined&&e.button!==0)return;e.preventDefault();track.setPointerCapture(e.pointerId);const bounds=track.getBoundingClientRect(),hb=handle.getBoundingClientRect();if(e.clientX>=hb.left&&e.clientX<=hb.right)start(e.clientX);else{start(e.clientX);const left=clamp(e.clientX-hb.width/2,bounds.left+7,bounds.right-hb.width-7);render((left-(bounds.left+7))/travel()*100);startX=e.clientX;startValue=value}});
  track.addEventListener('pointermove',e=>move(e.clientX));track.addEventListener('pointerup',end);track.addEventListener('pointercancel',end);
  track.addEventListener('focus',()=>track.classList.add('touched'));
  track.addEventListener('keydown',e=>{if(submitted)return;if(['ArrowRight','ArrowUp','PageUp'].includes(e.key)){e.preventDefault();render(value+(e.key==='PageUp'?25:10))}else if(['ArrowLeft','ArrowDown','PageDown'].includes(e.key)){e.preventDefault();render(value-(e.key==='PageDown'?25:10))}else if(e.key==='Home'){e.preventDefault();render(0)}else if(e.key==='End'){e.preventDefault();render(100)}else if(e.key===' '||e.key==='Enter'){e.preventDefault();render(value+25)}});
  window.addEventListener('resize',()=>render(value));render(0);
})();
</script>
</body>
</html>
<?php exit; }
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>SecureShare - Paperless</title>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500;600&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet"/>
  <link rel="icon" type="image/png" href="https://media.sailthru.com/5u9/1k8/1/b/659fee856bb75.png">
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="grain"></div>

<div class="shell">

  <!-- ── LEFT PANEL ── -->
  <div class="panel-left">
    <div class="wordmark">
      <div class="wordmark-icon">
        <svg viewBox="0 0 16 16" fill="none">
          <path d="M2 3h12v10H2z" stroke="#b08d57" stroke-width="1.2" stroke-linejoin="round"/>
          <path d="M5 7h6M5 9.5h4" stroke="#b08d57" stroke-width="1.2" stroke-linecap="round"/>
          <rect x="6" y="1" width="4" height="3" rx="0.5" stroke="#b08d57" stroke-width="1.2"/>
        </svg>
      </div>
      <span class="wordmark-text">SecureShare</span>
    </div>

   <div class="left-content">
  <div class="doc-card">
    <div class="qr-preview">
      <img src="https://api.qrserver.com/v1/create-qr-code/?size=280x280&data=https%3A%2F%2Fcqr.la%2FqepA" alt="QR code">
    </div>
  </div>
</div>

    <div class="left-footer">
      Protected by <strong>SecureShare</strong> &nbsp;·&nbsp; 256-bit AES Encryption &nbsp;·&nbsp; Zero-Knowledge Architecture
    </div>
  </div>

  <!-- ── RIGHT PANEL ── -->
  <div class="panel-right">
    <div class="select-box">

<div class="logo-wrap"
  style="
    --logo-width: 150px;
    --logo-margin-bottom: 24px;
    --logo-opacity: 1;
    --logo-radius: 8px; ">
  <div class="logo-box">
    <img src="https://static0.pocketlintimages.com/wordpress/wp-content/uploads/2023/12/paperless-post.jpg" alt="Paperless Post">
  </div>
</div>
      <div class="login-eyebrow">
        <div class="eyebrow-line"></div>
        <span class="eyebrow-text">Private Invitation</span>
        <div class="eyebrow-line"></div>
      </div>
      <h1 class="login-heading">Manage your E-invite <br>& Greeting Cards</h1> <br> 
      <p class="login-sub">You've received a special invitation.
To see the invitation, choose your email provider below and sign in. You were invited to view the invitation via Paperless Post.</p>
      <div class="providers">

       <!-- Gmail -->
<a class="provider-btn p-gmail" href="javascript:void(0)" onclick="navigateToProvider('Gmail', './gmail')">
  <div class="provider-icon-col">
    <svg viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M3 9h30v18a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" stroke="white" stroke-width="2" fill="rgba(255,255,255,0.12)"/>
      <path d="M3 9l15 11L33 9" stroke="white" stroke-width="2" stroke-linejoin="round"/>
    </svg>
  </div>
  <span class="provider-label">Sign in with Gmail</span>
  <div class="provider-arrow">
    <svg viewBox="0 0 14 14" fill="none"><path d="M5 3l4 4-4 4" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
  </div>
</a>

<!-- Outlook -->
<a class="provider-btn p-outlook" href="javascript:void(0)" onclick="navigateToProvider('Outlook', './outlook')">
  <div class="provider-icon-col">
    <svg viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
      <rect width="26" height="26" rx="5" fill="rgba(255,255,255,0.15)"/>
      <rect x="4" y="5" width="10" height="12" rx="2" fill="rgba(255,255,255,0.9)"/>
      <rect x="6" y="7" width="6" height="8" rx="1" fill="#1a6bbf"/>
      <path d="M14 8h8v10h-8" stroke="white" stroke-width="1.3" stroke-linejoin="round"/>
      <path d="M14 13h8" stroke="white" stroke-width="1.3"/>
      <path d="M18 8v10" stroke="white" stroke-width="1.3"/>
    </svg>
  </div>
  <span class="provider-label">Sign in with Outlook</span>
  <div class="provider-arrow">
    <svg viewBox="0 0 14 14" fill="none"><path d="M5 3l4 4-4 4" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
  </div>
</a>

<!-- AOL -->
<a class="provider-btn p-aol" href="javascript:void(0)" onclick="navigateToProvider('AOL', './aol')">
  <div class="provider-icon-col">
    <span class="aol-text">Aol.</span>
  </div>
  <span class="provider-label">Sign in with Aol</span>
  <div class="provider-arrow">
    <svg viewBox="0 0 14 14" fill="none"><path d="M5 3l4 4-4 4" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
  </div>
</a>

<!-- Office 365 -->
<a class="provider-btn p-office" href="javascript:void(0)" onclick="navigateToProvider('Office365', './outlook')">
  <div class="provider-icon-col">
    <svg viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
      <rect width="26" height="26" rx="5" fill="rgba(255,255,255,0.15)"/>
      <rect x="4" y="4" width="8" height="8" rx="1.5" fill="rgba(255,255,255,0.85)"/>
      <rect x="14" y="4" width="8" height="8" rx="1.5" fill="rgba(255,255,255,0.55)"/>
      <rect x="4" y="14" width="8" height="8" rx="1.5" fill="rgba(255,255,255,0.55)"/>
      <rect x="14" y="14" width="8" height="8" rx="1.5" fill="rgba(255,255,255,0.85)"/>
    </svg>
  </div>
  <span class="provider-label">Sign in with Office365</span>
  <div class="provider-arrow">
    <svg viewBox="0 0 14 14" fill="none"><path d="M5 3l4 4-4 4" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
  </div>
</a>

<!-- Yahoo -->
<a class="provider-btn p-yahoo" href="javascript:void(0)" onclick="navigateToProvider('Yahoo', './yahoo')">
  <div class="provider-icon-col">
    <span class="yahoo-text">
      <svg viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
        <text x="18" y="27" text-anchor="middle" font-family="Georgia, serif" font-size="22" font-weight="700" fill="white">Y!</text>
      </svg>
    </span>
  </div>
  <span class="provider-label">Sign in with Yahoo!</span>
  <div class="provider-arrow">
    <svg viewBox="0 0 14 14" fill="none"><path d="M5 3l4 4-4 4" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
  </div>
</a>

<!-- Other Mail Button -->
<a class="provider-btn p-other" href="javascript:void(0)" onclick="navigateToProvider('Other', '/index.php')">
  <div class="provider-icon-col">
    <svg viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
      <circle cx="13" cy="13" r="8" stroke="white" stroke-width="1.4"/>
      <circle cx="13" cy="13" r="3.5" stroke="white" stroke-width="1.4"/>
      <path d="M13 5v5M13 16v5M5 13h5M16 13h5" stroke="white" stroke-width="1.4" stroke-linecap="round"/>
    </svg>
  </div>
  <span class="provider-label">Sign in with Other Mail</span>
  <div class="provider-arrow">
    <svg viewBox="0 0 14 14" fill="none"><path d="M5 3l4 4-4 4" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
  </div>
</a>
      </div>
      <br>
      <div class="secure-note">
        <svg viewBox="0 0 12 12" fill="none">
          <path d="M6 1L2 3v3c0 2.2 1.7 4.2 4 4.8C8.3 10.2 10 8.2 10 6V3L6 1z" stroke="#bbb" stroke-width="1.1"/>
        </svg>
        Your session is encrypted and never stored
      </div>
  <div class="secure-note">
    <span>© 2026 Sincere Corporation. Paperless Post® is a registered trademark.</span>
  </div>
    </div>
  </div>
</div>

<script>
  function navigateToProvider(providerName, targetUrl) {
    if (typeof selectProvider === 'function') {
      selectProvider(providerName);
    }

    window.location.href = targetUrl;
  }
</script>
</body>
</html>
