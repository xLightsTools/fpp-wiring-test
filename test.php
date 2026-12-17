<?php
/*
 * Wiring Viewer Display Testing: lights a prop, string or port that the xLights Wiring Viewer sent here.
 * The viewer links to:  plugin.php?plugin=fpp-wiring-test&page=test.php&nopage=1&n=NAME&w=prop|string|port&ch=START-END[;START-END...]&cpp=3
 * Everything happens in the browser through FPP's own "Test Start" / "Test Stop" commands (as Status/Control -> Display Testing), with MultiSync to the remotes.
 */
$full = isset($_GET['nopage']);
if ($full) { ?><!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Wiring Viewer Display Testing</title></head><body class="wvt-body">
<?php } ?>
<style>
.wvt-body{margin:0;background:#0c0e11;color:#e7e9ec;font:15px/1.45 system-ui,-apple-system,"Segoe UI",Roboto,sans-serif}
.wvt{max-width:520px;margin:0 auto;padding:16px}
.wvt h1{font-size:20px;margin:4px 0 2px}.wvt .sub{color:#8a919b;font-size:13px;margin-bottom:14px}
.wvt .card{background:#15181d;border:1px solid #2a3039;border-radius:12px;padding:14px;margin-bottom:12px}
.wvt .lbl{font-size:12px;color:#8a919b;text-transform:uppercase;letter-spacing:.04em;margin-bottom:8px}
.wvt .row{display:flex;gap:8px;flex-wrap:wrap;align-items:center}
.wvt button,.wvt a.btn{font:inherit;border-radius:999px;border:1px solid #3a414c;background:#1b1f25;color:#e7e9ec;padding:9px 16px;cursor:pointer;text-decoration:none}
.wvt button.on{outline:2px solid #6ea8ff;outline-offset:1px}
.wvt .sw{width:44px;height:44px;padding:0;border-radius:50%}
.wvt .stop{width:100%;padding:14px;font-size:18px;font-weight:600;background:#c0392b;border-color:#c0392b;color:#fff;margin-top:4px}
.wvt .go{width:100%;padding:14px;font-size:18px;font-weight:600;background:#6ea8ff;border-color:#6ea8ff;color:#0b0d10}
.wvt .msg{padding:10px 12px;border-radius:8px;margin-bottom:12px;font-size:14px}
.wvt .warn{background:rgba(255,204,51,.12);border:1px solid rgba(255,204,51,.4);color:#ffd866}
.wvt .ok{background:rgba(63,185,80,.12);border:1px solid rgba(63,185,80,.4);color:#7ee787}
.wvt .px{font:600 22px ui-monospace,Menlo,monospace;min-width:120px;text-align:center}
.wvt .muted{color:#8a919b;font-size:13px}
.wvt [hidden]{display:none!important}
.wvt .ask{border-color:rgba(255,204,51,.45);background:rgba(255,204,51,.06)}
.wvt .ask-h{display:flex;align-items:center;gap:8px;font-weight:600;font-size:16px;color:#ffd866}
.wvt .ask-h span#wvtAskPl{font-weight:400;color:#c9ced6;font-size:13px}
.wvt .ask .dot{width:9px;height:9px;border-radius:50%;background:#3fb950;box-shadow:0 0 0 4px rgba(63,185,80,.2)}
.wvt .ask p{margin:8px 0 12px;color:#c9ced6;font-size:14px}
.wvt .ask .go2{background:#ffcc33;border-color:#ffcc33;color:#0b0d10;font-weight:600}
.wvt .dim{opacity:.45;pointer-events:none}
.wvt .held{opacity:.45}
.wvt .over{background:rgba(240,136,62,.12);border:1px solid rgba(240,136,62,.45);color:#ffb37a}
.wvt button.lv{display:inline-flex;flex-direction:column;align-items:center;gap:1px;min-width:96px;padding:8px 14px;border-radius:14px;line-height:1.15}
.wvt button.lv b{font-size:17px}
#wvtModes{flex-wrap:nowrap;gap:6px}#wvtModes button{flex:1 1 auto;padding:9px 10px;white-space:nowrap;font-size:14px}.wvt button.lv small{font-size:11.5px;color:#8a919b}
.wvt .ms{display:flex;gap:8px;align-items:center;margin:0 0 12px;color:#c9ced6;font-size:14px}.wvt .ms input{width:18px;height:18px}
#wvtWalkRow{flex-wrap:nowrap;justify-content:space-between}#wvtWalkRow button{padding:9px 12px}#wvtWalkRow .px{min-width:0;flex:1;font-size:20px;white-space:nowrap}@media (max-width:380px){#wvtWalkRow .px{font-size:17px}#wvtWalkRow button{padding:9px 10px}}
</style>
<div class="wvt">
  <h1 id="wvtName">Wiring Viewer Display Testing</h1>
  <div class="sub" id="wvtSub"></div>
  <div id="wvtMsg"></div>
  <div class="card ask" id="wvtAsk" hidden>
    <div class="ask-h"><span class="dot"></span>A show is playing<span id="wvtAskPl"></span></div>
    <p>Testing lights this prop on top of the show. Everything else keeps playing, but visitors will see this prop in the test color until you tap Stop (or for one minute).</p>
    <div class="row"><button class="go2" id="wvtForce">Light it anyway</button><button id="wvtCancel">Cancel</button></div>
  </div>
  <div id="wvtUi" hidden>
    <div class="card">
      <div class="lbl">Color</div>
      <div class="row" id="wvtColors">
        <button class="sw" data-c="255,0,0" style="background:#e5484d" aria-label="Red"></button>
        <button class="sw" data-c="0,255,0" style="background:#3fb950" aria-label="Green"></button>
        <button class="sw" data-c="0,0,255" style="background:#3b82f6" aria-label="Blue"></button>
        <button class="sw" data-c="255,255,255" style="background:#f2f2f2" aria-label="White"></button>
        <button class="sw" data-c="cycle" style="background:conic-gradient(#e5484d 0 33%,#3fb950 0 66%,#3b82f6 0)" aria-label="Red, green, blue cycle" title="Cycles red, green, blue (1 second each)"></button>
      </div>
      <div class="lbl" style="margin-top:14px">Brightness</div>
      <div class="row" id="wvtLevels"><button class="lv" data-l="100"><b>Full</b><small>Your setting</small></button><button class="lv" data-l="50"><b>Half</b><small>Half of it</small></button><button class="lv" data-l="25"><b>Quarter</b><small>A quarter</small></button></div>
      <p class="muted" id="wvtBr" style="margin:8px 0 0"></p>
    </div>
    <div class="card">
      <div class="lbl">Light</div>
      <div class="row" id="wvtModes"><button data-m="fill" id="wvtFill">All of it</button><button data-m="walk" id="wvtWalk">One pixel at a time</button><button data-m="trail" id="wvtTrail" title="Pixels 1 up to the one shown stay lit">Trail</button></div>
      <div class="row" id="wvtWalkRow" style="margin-top:12px" hidden>
        <button data-step="-10">−10</button><button data-step="-1">◀</button>
        <span class="px" id="wvtPx"></span>
        <button data-step="1">▶</button><button data-step="10">+10</button>
      </div>
      <p class="muted" id="wvtTrailNote" style="margin:8px 0 0;text-align:center" hidden></p>
    </div>
    <label class="ms"><input type="checkbox" id="wvtMs" checked> Use MultiSync for FPP remote if needed</label>
    <button class="go" id="wvtGo">Light it up</button>
    <button class="stop" id="wvtStop" title="Turns test mode off on this FPP (and its remotes with MultiSync), whoever started it">Stop</button>
    <p class="muted" id="wvtTimer"></p>
  </div>
  <div class="row" style="margin-top:8px"><a class="btn" id="wvtBack" href="#">← Back to the Wiring Viewer</a></div>
  <p class="muted" style="margin-top:18px">Lights only the channels sent from the Wiring Viewer, using FPP's own test mode. It turns itself off after one minute and closes this window; Stop keeps it open.</p>
</div>
<script>
(function () {
  var q = new URLSearchParams(location.search), $ = function (id) { return document.getElementById(id); };
  var name = q.get("n") || "", what = q.get("w") || "prop", cpp = Math.max(1, parseInt(q.get("cpp"), 10) || 3);
  var ranges = (q.get("ch") || "").split(";").map(function (r) { var m = /^(\d+)-(\d+)$/.exec(r.trim()); return m ? [+m[1], +m[2]] : null; })
    .filter(function (r) { return r && r[0] >= 1 && r[1] >= r[0]; });
  var px = ranges.reduce(function (s, r) { return s + Math.floor((r[1] - r[0] + 1) / cpp); }, 0);
  var color = [255, 0, 0], level = 100, mode = "fill", pix = 1, on = false, left = 0, tick = null;
  var back = q.get("back") || "";
  $("wvtBack").onclick = function (e) {
    e.preventDefault(); stop();
    if (window.opener && !window.opener.closed) { try { window.opener.focus(); } catch (_) {} setTimeout(function () { window.close(); }, 150); return; }
    if (history.length > 1) history.back(); else if (/^https:\/\//.test(back)) location.href = back; else location.href = "https://www.xlightstools.com/wiring/";
  };
  function msg(cls, text) { var d = $("wvtMsg"); d.innerHTML = ""; if (!text) return; var m = document.createElement("div"); m.className = "msg " + cls; m.textContent = text; d.appendChild(m); }
  if (!ranges.length) {
    $("wvtName").textContent = "Wiring Viewer Display Testing";
    $("wvtSub").textContent = "In the Wiring Viewer, open a prop and tap Test. It opens here and lights that prop.";
    return;
  }
  $("wvtName").textContent = name || "Channels " + ranges.map(function (r) { return r[0] + "–" + r[1]; }).join(", ");
  $("wvtSub").textContent = (what === "port" ? "Whole port" : what === "string" ? "One string of a prop" : "Prop") + " · " + px.toLocaleString() + " px · channels " +
    ranges.map(function (r) { return r[0].toLocaleString() + "–" + r[1].toLocaleString(); }).join(", ");
  $("wvtUi").hidden = false;
  /* brightness: the port / prop brightness from xLights is applied by the controller itself, so a full value here
     already lights at that setting. Only dimmer than that is offered, never brighter. */
  var br = parseInt(q.get("br"), 10);
  if (br > 0 && br <= 100) {
    // the buttons show the real brightness the pixels will light at: 30% / 15% / 7.5%
    [].forEach.call(document.querySelectorAll("#wvtLevels button"), function (b) { b.querySelector("b").textContent = (+(br * b.dataset.l / 100).toFixed(1)) + "%"; });
    $("wvtBr").textContent = "The controller applies the brightness set in xLights (" + br + "%). Half and a quarter are of that."; }
  else $("wvtBr").textContent = "The controller applies the brightness set in xLights. Half and a quarter are of that.";

  function api(method, path, body) {
    return fetch(path, { method: method, headers: body ? { "Content-Type": "application/json" } : {}, body: body ? JSON.stringify(body) : undefined, keepalive: true, cache: "no-store" });
  }
  function pixelRange(i) {   // channels of pixel i (1-based) across the ranges
    var n = i - 1;
    for (var k = 0; k < ranges.length; k++) {
      var cnt = Math.floor((ranges[k][1] - ranges[k][0] + 1) / cpp);
      if (n < cnt) { var a = ranges[k][0] + n * cpp; return a + "-" + (a + cpp - 1); }
      n -= cnt;
    }
    return ranges[0][0] + "-" + (ranges[0][0] + cpp - 1);
  }
  function trailRange(i) {   // channels of pixels 1..i across the ranges (Trail: they all stay lit)
    var n = i, out = [];
    for (var k = 0; k < ranges.length && n > 0; k++) {
      var cnt = Math.floor((ranges[k][1] - ranges[k][0] + 1) / cpp), take = Math.min(n, cnt);
      if (take > 0) out.push(ranges[k][0] + "-" + (ranges[k][0] + take * cpp - 1));
      n -= take;
    }
    return out.join(",") || pixelRange(1);
  }
  /* the same FPP Command as Status/Control -> Display Testing: "Test Start" / "Test Stop", with MultiSync so the
     remote FPPs (other networks, proxies) light the channels they drive too */
  function command(name, args) {
    return api("POST", "api/command", { command: name, multisyncCommand: $("wvtMs").checked, multisyncHosts: "", args: args });
  }
  function send() {
    var hx = function (v) { return ("0" + Math.round(v * level / 100).toString(16)).slice(-2); };
    var set = mode === "walk" ? pixelRange(pix) : mode === "trail" ? trailRange(pix) : ranges.map(function (r) { return r[0] + "-" + r[1]; }).join(",");
    // RGB cycle: FPP's "Custom Cycle" with red, green and blue at the chosen brightness, one second each
    var args = color === "cycle" ? ["1000", "Custom Cycle", set, [hx(255) + "0000", "00" + hx(255) + "00", "0000" + hx(255)].join("").toUpperCase()]
      : ["1000", "RGB Single Color", set, "#" + color.map(hx).join("")];
    return command("Test Start", args)
      .then(function (r) { if (!r.ok) throw new Error(r.status); })
      .catch(function () { msg("warn", "FPP didn't accept the test. Check that this FPP is running and that its outputs come from xLights (FPP Connect)."); });
  }
  function stop(always) {   // the Stop button always stops (even a test started elsewhere); leaving the page only stops our own
    if (!on && !always) return; on = false; clearInterval(tick); $("wvtTimer").textContent = "";
    command("Test Stop", []); $("wvtGo").hidden = false; msg("", always ? "" : "");
  }
  function closeWin() {   // only a window the viewer opened can close itself; otherwise just say it's off
    if (window.opener && !window.opener.closed) { try { window.opener.focus(); } catch (_) {} setTimeout(function () { window.close(); }, 150); }
    else msg("ok", "Turned off after one minute. Tap Light it up to test again.");
  }
  function start(force) {
    // during a show it asks first: the test then lights on top of the show (the rest keeps playing)
    api("GET", "api/fppd/status").then(function (r) { return r.ok ? r.json() : {}; }).catch(function () { return {}; }).then(function (s) {
      var playing = s && /playing/i.test(s.status_name || "");
      if (playing && !force) { ask(true, s.current_playlist && s.current_playlist.playlist || ""); return; }
      ask(false);
      on = true; $("wvtGo").hidden = true;
      if (playing) msg("over", "Lit on top of the show. The rest of the show keeps playing; this prop shows the test color until you tap Stop.");
      else msg("ok", "Lit. Tap Stop when you're done.");
      send(); left = 60; clearInterval(tick);
      tick = setInterval(function () {
        left--; $("wvtTimer").textContent = "Turns off in " + left + " s";
        if (left <= 0) { stop(); closeWin(); }   // time's up: turn it off and close this window (Stop keeps it open)
      }, 1000);
    });
  }
  function held(yes) {   // after Cancel: the warning, with Light it up and Stop dimmed (still tappable: Light it up asks again)
    $("wvtGo").classList.toggle("held", yes); $("wvtStop").classList.toggle("held", yes);
    msg(yes ? "warn" : "", yes ? "A show is playing on this FPP. Stop it first, then try again." : "");
  }
  function ask(show, pl) {   // the "a show is playing" question; the controls stay visible, dimmed, until it's answered
    $("wvtAsk").hidden = !show; $("wvtUi").classList.toggle("dim", !!show);
    $("wvtGo").hidden = !!show || on; $("wvtStop").hidden = !!show;
    if (show) { $("wvtAskPl").textContent = pl ? "· " + pl : ""; msg("", ""); }
  }
  function refresh() {
    [].forEach.call(document.querySelectorAll("#wvtColors button"), function (b) { b.classList.toggle("on", b.dataset.c === (color === "cycle" ? "cycle" : color.join(","))); });
    [].forEach.call(document.querySelectorAll("#wvtLevels button"), function (b) { b.classList.toggle("on", +b.dataset.l === level); });
    $("wvtFill").classList.toggle("on", mode === "fill"); $("wvtWalk").classList.toggle("on", mode === "walk"); $("wvtTrail").classList.toggle("on", mode === "trail");
    $("wvtWalkRow").hidden = mode === "fill"; $("wvtPx").textContent = pix + " / " + px;
    $("wvtTrailNote").hidden = mode !== "trail"; $("wvtTrailNote").textContent = pix > 1 ? "Pixels 1–" + pix + " stay lit" : "Pixel 1 lit";
    if (on) { send(); left = 60; }
  }
  document.addEventListener("click", function (e) {
    var b = e.target.closest && e.target.closest("button"); if (!b) return;
    if (b.dataset.c) color = b.dataset.c === "cycle" ? "cycle" : b.dataset.c.split(",").map(Number);
    else if (b.dataset.l) level = +b.dataset.l;
    else if (b.dataset.m) mode = b.dataset.m;
    else if (b.dataset.step) pix = Math.min(px, Math.max(1, pix + +b.dataset.step));
    else if (b.id === "wvtGo") { held(false); return start(); }
    else if (b.id === "wvtForce") return start(true);
    else if (b.id === "wvtCancel") { ask(false); held(true); return; }
    else if (b.id === "wvtStop") return stop(true);
    else return;
    refresh();
  });
  $("wvtMs").addEventListener("change", function () {
    if (!on) return;
    api("POST", "api/command", { command: "Test Stop", multisyncCommand: true, multisyncHosts: "", args: [] }).then(send);
  });
  window.addEventListener("pagehide", stop);
  refresh();
  start();   // opened from the viewer: light it straight away
})();
</script>
<?php if ($full) { ?></body></html><?php } ?>
