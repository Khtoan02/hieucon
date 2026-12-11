<?php
/**
 * Template Name: Bảng Đánh Giá V1226 (40 Dấu Hiệu)
 *
 * @package Hieucon
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
get_header();
?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@500;600;700;800;900&display=swap" rel="stylesheet">

<style>
#bdg-v1226-app {color-scheme:light;--blue:#002795;--blue2:#082E98;--line:#1E45B0;--yel:#FFD154;--bg:#F3F6FF;--ink:#1B2559;--mut:#5A6694;--soft:#DCE4FF;--bd:#DCE3FA;--hi:#FF9A80;--pri:#C4553F}
#bdg-v1226-app, #bdg-v1226-app * {box-sizing:border-box;min-width:0}
html {scroll-behavior:smooth}
#bdg-v1226-app {margin:0;background:var(--bg);color:var(--ink);font:500 16px/1.6 Nunito,'Segoe UI',system-ui,sans-serif;overflow-x:clip}
#bdg-v1226-app .o, #bdg-v1226-app h1, #bdg-v1226-app h2, #bdg-v1226-app h3 {font-family:Nunito,'Segoe UI',sans-serif;text-transform:uppercase;letter-spacing:.01em;font-weight:900;line-height:1.25}
#bdg-v1226-app .wrap {max-width:1180px;margin:0 auto;padding:0 max(4vw,16px)}
#bdg-v1226-app .btn {font:800 16px Nunito,'Segoe UI',sans-serif;text-transform:uppercase;letter-spacing:.02em;min-height:50px;padding:0 26px;border-radius:99px;border:2px solid var(--blue);background:#fff;color:var(--blue);cursor:pointer;display:inline-flex;align-items:center;justify-content:center;gap:8px;text-decoration:none}
#bdg-v1226-app .btn.pri {background:var(--blue);color:#fff}
#bdg-v1226-app .btn.yel {background:var(--yel);border-color:var(--yel);color:var(--blue)}
#bdg-v1226-app .btn:disabled {opacity:.4;cursor:default}
#bdg-v1226-app .btn[hidden] {display:none}
#bdg-v1226-app .btn:focus-visible, #bdg-v1226-app button:focus-visible, #bdg-v1226-app a:focus-visible {outline:3px solid var(--yel);outline-offset:2px}
#bdg-v1226-app .scr[hidden] {display:none}
@media (prefers-reduced-motion:reduce) {
#bdg-v1226-app, #bdg-v1226-app *, #bdg-v1226-app *::before, #bdg-v1226-app *::after {animation:none!important;transition:none!important}
html {scroll-behavior:auto}
}
#bdg-v1226-app .top {background:var(--blue);color:#fff;border-bottom:1px solid var(--line)}
#bdg-v1226-app .top .wrap {display:flex;align-items:center;justify-content:space-between;min-height:60px;gap:12px}
#bdg-v1226-app .logo {font-size:20px;color:#fff;white-space:nowrap}
@media(max-width:420px) {
#bdg-v1226-app .logo {font-size:17px}
#bdg-v1226-app .steps {gap:3px}
#bdg-v1226-app .steps i {width:6px}
}
#bdg-v1226-app .logo b {color:var(--yel)}
#bdg-v1226-app .steps {display:flex;gap:5px;align-items:center;flex-shrink:0}
#bdg-v1226-app .steps i {display:block;width:22px;height:6px;border-radius:9px;background:var(--line);flex-shrink:0}
#bdg-v1226-app .steps i.on {background:var(--yel)}
@media(max-width:600px) {
#bdg-v1226-app .steps {gap:3px}
#bdg-v1226-app .steps i {width:8px}
#bdg-v1226-app .top-progress-label {font-size:11px;letter-spacing:.02em}
}
#bdg-v1226-app .dark {background:var(--blue);color:var(--soft)}
#bdg-v1226-app .cover {padding-top:clamp(28px,5vw,64px);padding-bottom:clamp(36px,5vw,72px)}
#bdg-v1226-app .cgrid {display:grid;gap:22px}
@media(min-width:900px) {
#bdg-v1226-app .cgrid {grid-template-columns:1.15fr 1fr;column-gap:44px;row-gap:24px}
}
#bdg-v1226-app .cover h1 {color:#fff;font-size:clamp(24px,7vw,40px);line-height:1.3;margin:0 0 18px}
#bdg-v1226-app .cover h1 span, #bdg-v1226-app .cover h1 em {display:block;white-space:nowrap;width:max-content}
#bdg-v1226-app .cover h1 em {font-style:normal;color:var(--yel)}
#bdg-v1226-app .cover p {margin:0 0 12px;max-width:62ch}
#bdg-v1226-app .cover .fit {color:#fff;font-weight:700}
#bdg-v1226-app .gets {margin:0 0 18px;padding:0;list-style:none;max-width:62ch}
#bdg-v1226-app .gets li {position:relative;padding-left:30px;margin:0 0 8px}
#bdg-v1226-app .gets li::before {content:"";position:absolute;left:0;top:4px;width:20px;height:20px;border-radius:50%;background:var(--yel) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20'%3E%3Cpath d='M5 10.5l3 3 7-7' fill='none' stroke='%23002795' stroke-width='2.6' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E") center/16px no-repeat}
#bdg-v1226-app .stats {display:grid;grid-template-columns:repeat(3,minmax(0,1fr));background:var(--blue2);border:1px solid var(--line);border-radius:14px;padding:14px 0}
#bdg-v1226-app .stats div {text-align:center;font-size:12px;font-weight:800;text-transform:uppercase;letter-spacing:.03em;padding:0 6px}
#bdg-v1226-app .stats div+div {border-left:1px solid var(--line)}
#bdg-v1226-app .stats b {display:block;font:900 clamp(30px,4vw,40px)/1.15 Nunito,sans-serif;color:var(--yel);white-space:nowrap}
#bdg-v1226-app .pic {border-radius:18px;overflow:hidden;min-height:240px;position:relative;background:var(--blue2)}
#bdg-v1226-app .pic img {position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:center 62%}
@media(max-width:899px) {
#bdg-v1226-app .pic {aspect-ratio:4/3}
}
#bdg-v1226-app .ref {margin:0;font-size:14px;color:#B9C6F0;align-self:start}
@media(min-width:900px) {
#bdg-v1226-app .cgrid .ref {grid-column:1;grid-row:2}
#bdg-v1226-app .cgrid .cta {grid-column:2;grid-row:2}
}
@media(max-width:600px) {
#bdg-v1226-app .cta .btn {font-size:17px;padding:0 12px}
}
#bdg-v1226-app .cta {align-self:start}
#bdg-v1226-app .cta .btn {width:100%;min-height:58px;font-size:21px}
#bdg-v1226-app .cta p {text-align:center;font-size:14px;color:#B9C6F0;margin:10px 0 0}
#bdg-v1226-app .page {padding-top:clamp(24px,4vw,48px)}
#bdg-v1226-app .page h2 {color:var(--blue);font-size:clamp(28px,4vw,38px);margin:0 0 18px}
#bdg-v1226-app .two {display:grid;gap:18px}
@media(min-width:900px) {
#bdg-v1226-app .two {grid-template-columns:minmax(0,1fr) minmax(0,1fr);align-items:stretch;gap:24px}
}
#bdg-v1226-app .col {display:flex;flex-direction:column;gap:18px}
#bdg-v1226-app .col .box {margin:0}
#bdg-v1226-app .col .box:last-child {flex:1}
#bdg-v1226-app .pg2 {padding-top:clamp(24px,4vw,44px)}
#bdg-v1226-app .warn {background:#FDECEA;color:#A12C1F;border:1px solid #F5C2BC;border-radius:16px;padding:18px 20px}
#bdg-v1226-app .wh {display:flex;gap:10px;align-items:flex-start;font-size:19px;color:#A12C1F}
#bdg-v1226-app .wh svg {flex:none;margin-top:2px}
#bdg-v1226-app .warn ul {margin:0;padding-left:20px}
#bdg-v1226-app .warn li {margin:0 0 10px;line-height:1.5}
#bdg-v1226-app .warn li:last-child {margin:0}
#bdg-v1226-app .wsub {margin:0 0 12px;font-size:15px;line-height:1.5;color:#7A2418}
#bdg-v1226-app .warn .last {margin:14px 0 0;padding-top:12px;border-top:1px solid #F5C2BC;font-weight:700}
#bdg-v1226-app .box {background:#fff;border:1px solid var(--bd);border-radius:16px;padding:18px 20px;margin-bottom:18px}
#bdg-v1226-app .box h3 {color:var(--blue);font-size:19px;margin:0 0 12px}
#bdg-v1226-app .warn .wt {display:flex;gap:10px;align-items:flex-start;color:#A12C1F;font-size:19px;margin:0 0 8px}
#bdg-v1226-app .wt svg {flex:none;margin-top:-1px}
#bdg-v1226-app .fl {display:block;font-weight:700;color:var(--blue);margin:0 0 6px}
#bdg-v1226-app #age {width:100%;font:600 16px Nunito,sans-serif;min-height:48px;padding:0 14px;border:1px solid #C9D3F2;border-radius:10px;background:#fff;color:var(--ink)}
#bdg-v1226-app #age:focus {outline:3px solid var(--yel);outline-offset:1px;border-color:var(--blue)}
#bdg-v1226-app .hint.warn2 {color:#A12C1F}
#bdg-v1226-app .sex {display:grid;grid-template-columns:1fr 1fr;gap:8px}
#bdg-v1226-app .sex button {font:700 16px Nunito,sans-serif;min-height:46px;border:1px solid #C9D3F2;border-radius:99px;background:#fff;color:var(--ink);cursor:pointer}
#bdg-v1226-app .sex button[aria-checked=true] {background:var(--blue);color:var(--yel);border-color:var(--blue)}
#bdg-v1226-app .lv {display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:8px}
#bdg-v1226-app .lv div {background:var(--bg);border-radius:10px;padding:10px 6px;text-align:center;font-size:13px;color:var(--mut)}
#bdg-v1226-app .lv b {display:block;color:var(--blue);font-size:15px}
#bdg-v1226-app .hint {font-size:14px;color:var(--mut);margin:6px 0 14px}
#bdg-v1226-app .bar {position:sticky;bottom:0;background:rgba(255,255,255,.96);border-top:1px solid var(--bd);margin-top:28px;z-index:5}
#bdg-v1226-app .bar .wrap {display:flex;gap:12px;justify-content:center;padding-top:12px;padding-bottom:12px}
#bdg-v1226-app .bar .btn {flex:1;max-width:280px}
#bdg-v1226-app .bar.dk {background:rgba(0,39,149,.97);border-top-color:var(--line)}
#bdg-v1226-app .bar.dk .btn:not(.yel) {background:transparent;color:#fff;border-color:var(--soft)}
#bdg-v1226-app .qwrap {max-width:780px}
#bdg-v1226-app .track {height:8px;border-radius:99px;background:var(--bd);overflow:hidden;margin-bottom:22px}
#bdg-v1226-app .track i {display:block;height:100%;background:var(--yel);transition:width .3s}
#bdg-v1226-app .q {background:#fff;border:1px solid var(--bd);border-radius:16px;padding:16px 18px;margin-bottom:12px}
#bdg-v1226-app .q p {margin:0 0 12px;font-weight:700;font-size:17px}
#bdg-v1226-app .seg {display:grid;grid-template-columns:repeat(3,minmax(0,1fr));max-width:440px;margin:0 auto;border:1px solid #D5DCEF;border-radius:99px;overflow:hidden;background:#fff}
#bdg-v1226-app .seg button {font:700 15px Nunito,sans-serif;min-height:44px;border:0;border-radius:0;background:transparent;color:#3A4466;cursor:pointer;padding:4px 6px;transition:background .15s}
#bdg-v1226-app .seg button+button {border-left:1px solid #D5DCEF}
#bdg-v1226-app .seg button:hover {background:#F3F6FF}
#bdg-v1226-app .seg button[aria-pressed=true] {background:var(--blue);color:#fff}
#bdg-v1226-app .seg button[aria-pressed=true]+button {border-left-color:var(--blue)}
#bdg-v1226-app .seg button {white-space:nowrap}
@media(max-width:600px) {
#bdg-v1226-app .seg button {font-size:14px;padding:4px 2px}
#bdg-v1226-app .q {padding:14px 12px}
}
@media(max-width:360px) {
#bdg-v1226-app .seg button {font-size:13px}
}
#bdg-v1226-app .res {padding-top:clamp(24px,4vw,48px)}
#bdg-v1226-app .res h2 {color:#fff;font-size:clamp(28px,4vw,38px)}
#bdg-v1226-app .res h2 {margin-bottom:14px}
#bdg-v1226-app .top2 {display:grid;gap:14px;margin:0 0 26px}
@media(min-width:900px) {
#bdg-v1226-app .top2 {grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:24px}
}
#bdg-v1226-app .top2>.meta, #bdg-v1226-app .top2>.card {margin:0;display:flex;flex-direction:column;justify-content:center}
#bdg-v1226-app .meta {border:1px solid var(--line);background:var(--blue2);border-radius:16px;padding:14px 8px}
#bdg-v1226-app .mi {display:grid;grid-template-columns:repeat(3,minmax(0,1fr));margin:0}
#bdg-v1226-app .mi>div {display:flex;flex-direction:column-reverse;align-items:center;justify-content:center;text-align:center;padding:4px 8px}
#bdg-v1226-app .mi>div+div {border-left:1px solid var(--line)}
#bdg-v1226-app .mi dd {margin:0;font:900 clamp(20px,2.4vw,28px)/1.2 Nunito,sans-serif;color:var(--yel)}
#bdg-v1226-app .mi dt {margin-top:4px;font-size:12px;font-weight:800;letter-spacing:.03em;text-transform:uppercase;color:#fff}
@media(max-width:600px) {
#bdg-v1226-app .mi dd {font-size:18px}
#bdg-v1226-app .mi dt {font-size:11px}
}
#bdg-v1226-app .rgrid {display:grid;gap:22px}
@media(min-width:900px) {
#bdg-v1226-app .rgrid {grid-template-columns:minmax(0,1fr) minmax(0,1fr);align-items:start;gap:40px}
}
#bdg-v1226-app .rgrid {align-items:center}
#bdg-v1226-app .radar {max-width:460px;width:100%;margin:0 auto;display:block}
#bdg-v1226-app .card {background:var(--blue2);border:1px solid var(--line);border-radius:16px;padding:18px 20px;margin-bottom:14px}
#bdg-v1226-app .card .ct {color:#fff;font-size:16px;text-align:center}
#bdg-v1226-app .pr {display:flex;flex-wrap:wrap;justify-content:center;align-items:center;text-align:center;gap:6px 14px;margin-top:10px;color:var(--yel);font:900 clamp(22px,3vw,28px)/1.25 Nunito,sans-serif;text-transform:uppercase}
#bdg-v1226-app .pr b {color:var(--soft);font-weight:400}
#bdg-v1226-app .pr.none {color:var(--soft);font-size:18px;text-transform:none}
#bdg-v1226-app .lg {display:flex;flex-wrap:wrap;gap:6px 16px;font-size:13px;color:#B9C6F0;margin:0 0 10px}
#bdg-v1226-app .lg span {display:inline-flex;align-items:center;gap:6px}
#bdg-v1226-app .lg i {width:12px;height:12px;border-radius:50%;display:inline-block}
#bdg-v1226-app .br {position:relative;height:30px;border-radius:99px;background:rgba(255,255,255,.12);overflow:hidden;margin:0 0 18px}
#bdg-v1226-app .br .t {position:absolute;left:18px;top:0;line-height:30px;white-space:nowrap;font-weight:900;font-size:13px;letter-spacing:.04em;text-transform:uppercase;color:#fff}
#bdg-v1226-app .br .f {position:absolute;left:0;top:0;bottom:0;border-radius:99px;overflow:hidden}
#bdg-v1226-app .br .f .t {color:#002795}
@media(max-width:600px) {
#bdg-v1226-app .br {height:28px;margin-bottom:16px}
#bdg-v1226-app .br .t {line-height:28px;font-size:12.5px;left:14px}
}
#bdg-v1226-app .sr {position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap}
#bdg-v1226-app .cta2 {margin:30px auto 0;border:2px solid var(--yel);border-radius:16px;padding:22px 28px;text-align:center;background:rgba(255,209,84,.08)}
#bdg-v1226-app .cta2 .o {color:var(--yel);font-size:clamp(19px,2.2vw,25px);line-height:1.3;text-wrap:balance}
#bdg-v1226-app .cta2 p {margin:10px auto 0;max-width:760px;color:#fff;font-size:17px}
@media(min-width:900px) {
#bdg-v1226-app .cta2 .o {white-space:nowrap}
}
#bdg-v1226-app .res .note {font-size:14px;color:#B9C6F0;margin:12px 0 0}
#bdg-v1226-app .conn {max-width:640px;text-align:center}
#bdg-v1226-app .lead {margin:0 auto 24px;max-width:56ch}
#bdg-v1226-app .acts {display:grid;gap:12px;max-width:420px;margin:0 auto}
#bdg-v1226-app .acts .btn {width:100%;min-height:56px;font-size:18px}
#bdg-v1226-app .zalo {background:#0068FF;border-color:#0068FF;color:#fff}
#bdg-v1226-app .msg {font-size:15px;color:var(--blue);font-weight:700;margin:2px 0 0}
#bdg-v1226-app .msg:empty {display:none}
#bdg-v1226-app .lnk {width:100%;font:600 14px Nunito,sans-serif;padding:10px 12px;border:1px solid var(--bd);border-radius:10px;color:var(--ink);background:#fff}
#bdg-v1226-app .thanks {margin:36px auto 0;max-width:520px;background:#fff;border:1px solid var(--bd);border-radius:16px;padding:24px}
#bdg-v1226-app .thanks svg {display:block;margin:0 auto 10px}
#bdg-v1226-app .thanks .o {color:var(--blue);font-size:20px;margin:0 0 8px}
#bdg-v1226-app .thanks p {margin:0;color:var(--mut)}
#bdg-v1226-app .bdg-disclaimer-foot {padding:28px 0 36px;font-size:13px;color:var(--mut);text-align:center}
#bdg-v1226-app .top-progress-bar {
  background: var(--blue);
  color: #fff;
  border-bottom: 1px solid var(--line);
}
body.has-fixed-header #bdg-v1226-app .top-progress-bar {
  padding-top: calc(var(--header-height-mobile, 60px) + var(--header-fixed-offset-mobile, 12px) + 10px);
}
@media (min-width: 1024px) {
  body.has-fixed-header #bdg-v1226-app .top-progress-bar {
    padding-top: calc(var(--header-height-desktop, 72px) + var(--header-fixed-offset-desktop, 16px) + 12px);
  }
}
#bdg-v1226-app .top-progress-bar .wrap {
  display: flex;
  align-items: center;
  justify-content: space-between;
  min-height: 44px;
  gap: 12px;
}
#bdg-v1226-app .top-progress-label {
  font-size: 13px;
  font-weight: 800;
  text-transform: uppercase;
  letter-spacing: .04em;
  color: var(--soft);
  white-space: nowrap;
}
</style>

<div id="bdg-v1226-app">
  <div class="top-progress-bar">
    <div class="wrap">
      <div class="top-progress-label">Tiến trình đánh giá</div>
      <div class="steps" id="steps" aria-hidden="true"></div>
    </div>
  </div>

  <main>
<section class="scr dark" id="s0">
 <div class="wrap cover"><div class="cgrid">
  <div>
   <h1><span>Bảng đánh giá các</span><em>vấn đề sức khỏe</em><span>thường gặp ở trẻ tự kỷ</span></h1>
   <p>Đằng sau nhiều khó khăn về hành vi và giao tiếp có thể là những vấn đề sức khỏe chưa được nhận diện. Sức khỏe tổng thể tốt hơn là nền tảng để can thiệp và trị liệu hiệu quả hơn.</p>
   <p class="fit">Sau 5 phút thực hiện, ba mẹ sẽ nhận được:</p>
   <ul class="gets">
    <li>Bức tranh toàn cảnh các nhóm sức khỏe và phát triển của trẻ.</li>
    <li>Xác định 1–2 nhóm cần ưu tiên theo dõi và hỗ trợ trước.</li>
    <li>Cơ sở quan sát rõ ràng để trao đổi trực tiếp với chuyên viên hoặc bác sĩ.</li>
   </ul>
   <div class="stats" aria-label="Dành cho trẻ 2–12 tuổi, 8 nhóm vấn đề, 40 dấu hiệu"><div><b>2–12</b>tuổi</div><div><b>8</b>nhóm vấn đề</div><div><b>40</b>dấu hiệu</div></div>
  </div>
  <div class="pic"><img alt="Ba mẹ cùng trẻ xem bảng đánh giá sức khỏe" src="data:image/webp;base64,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"></div>
  <div class="cta"><button type="button" class="btn yel" data-go="1">Bắt đầu đánh giá ngay →</button><p>Dựa trên quan sát của ba mẹ trong 2–3 tháng gần đây.</p></div>
  <p class="ref">Tham khảo cấu trúc từ các công cụ quốc tế (PSC, CSHQ, BAMBI, VADRS).</p>
 </div></div>
</section>


<section class="scr" id="s1" hidden>
 <div class="wrap page pg2">
  <div class="two">
   <div class="warn"><h3 class="wt"><svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true"><path d="M12 3 2 21h20z" fill="#A12C1F"/><path d="M12 10v5M12 18v.5" stroke="#fff" stroke-width="2.2" stroke-linecap="round"/></svg>Lưu ý an toàn</h3>
    <p class="wsub">Nếu trẻ đang có một trong những biểu hiện dưới đây, ba mẹ hãy ưu tiên đưa trẻ đến cơ sở y tế để được bác sĩ thăm khám trực tiếp thay vì chỉ theo dõi tại nhà.</p>
    <ul id="wlist"></ul>
   </div>
   <div class="col">
    <div class="box"><h3>Thông tin của trẻ</h3>
     <label class="fl" for="age">Tuổi của trẻ</label>
     <input id="age" type="text" inputmode="numeric" autocomplete="off" maxlength="30" placeholder="Ví dụ: 5 tuổi hoặc 4 tuổi 6 tháng">
     <p class="hint" id="ahint">Bảng đánh giá phù hợp với trẻ từ 2 đến 12 tuổi.</p>
     <span class="fl" id="sexl">Giới tính</span>
     <div class="sex" role="radiogroup" aria-labelledby="sexl"><button type="button" role="radio" data-sex="Nam" aria-checked="false">Nam</button><button type="button" role="radio" data-sex="Nữ" aria-checked="false">Nữ</button></div>
    </div>
    <div class="box"><h3>Hướng dẫn trả lời</h3><p style="margin:0 0 12px">Ba mẹ chọn mức độ sát nhất với quan sát trong <span style="white-space:nowrap">2–3 tháng</span> gần đây, theo độ tuổi hiện tại của trẻ:</p>
     <div class="lv"><div><b>Không</b>Chưa thấy</div><div><b>Thỉnh thoảng</b>Vài lần/tháng</div><div><b>Thường xuyên</b>Từ 1 lần/tuần</div></div></div>
   </div>
  </div>
 </div>
 <div class="bar"><div class="wrap"><button type="button" class="btn" data-go="0">Quay lại</button><button type="button" class="btn pri" id="go1" data-go="2">Tiếp tục</button></div></div>
</section>


<section class="scr" id="sq" hidden>
 <div class="wrap page qwrap">
  <div class="track"><i id="pt"></i></div>
  <h2 id="gt"></h2>
  <div id="qs"></div>
 </div>
 <div class="bar"><div class="wrap"><button type="button" class="btn" id="qb">Quay lại</button><button type="button" class="btn pri" id="qn">Tiếp tục</button></div></div>
</section>


<section class="scr dark" id="sr" hidden>
 <div class="wrap res">
  <h2>Kết quả đánh giá</h2>
  <div class="top2">
   <div class="meta"><dl class="mi"><div><dt>Tuổi của trẻ</dt><dd id="mAge"></dd></div><div><dt>Giới tính</dt><dd id="mSex"></dd></div><div><dt>Ngày đánh giá</dt><dd id="mDate"></dd></div></dl></div>
   <div class="card"><div class="o ct">Các nhóm cần ưu tiên hỗ trợ</div><div class="pr" id="rtop"></div></div>
  </div>
  <div class="rgrid">
   <svg class="radar" id="radar" viewBox="0 0 420 380" role="img" aria-label="Biểu đồ radar 8 nhóm"></svg>
   <div id="rows"></div>
  </div>
  <div class="cta2" id="cta2"><div class="o">Nhận diện đúng vấn đề đằng sau biểu hiện của trẻ</div><p id="ctaTxt"></p></div>
 </div>
 <div class="bar dk"><div class="wrap"><button type="button" class="btn" id="rb">Quay lại</button><button type="button" class="btn yel" id="go11" data-go="11">Gửi kết quả</button><button type="button" class="btn yel" id="fresh" hidden>Làm bảng đánh giá mới</button></div></div>
</section>


<section class="scr" id="sc" hidden>
 <div class="wrap page conn"><h2>Kết nối cùng chuyên viên</h2>
  <p class="lead">Chúng tôi sẽ cùng ba mẹ phân tích sâu kết quả, từ đó có hướng theo dõi và hỗ trợ phù hợp nhất cho trẻ.</p>
  <div class="acts">
   <button type="button" class="btn pri" id="copy">Copy kết quả</button>
   <a class="btn zalo" href="https://zalo.me/0985391881" target="_blank" rel="noopener" aria-label="Gửi kết quả qua Zalo cho chuyên viên Thu Hiền, số 0985391881">Gửi kết quả</a>
   <p class="msg" id="msg" role="status"></p>
   <input class="lnk" id="lnk" readonly hidden aria-label="Link kết quả">
  </div>
  <div class="thanks"><svg viewBox="0 0 24 24" width="40" height="40" aria-hidden="true"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" fill="#FFD154"/></svg><div class="o">Cảm ơn ba mẹ</div><p>Cảm ơn ba mẹ đã dành thời gian quan sát và đồng hành cùng trẻ. Mỗi điều ba mẹ ghi nhận hôm nay là một bước để hiểu trẻ từ gốc. Chúc ba mẹ và trẻ luôn khỏe mạnh, bình an.</p></div>
 </div>
 <div class="bar"><div class="wrap"><button type="button" class="btn" data-go="10">Xem lại kết quả</button><button type="button" class="btn pri" id="again">Làm lại từ đầu</button></div></div>
</section>
  </main>

  <div class="bdg-disclaimer-foot">
    <div class="wrap" id="foot">Bảng đánh giá chỉ mang tính tham khảo, <strong>KHÔNG</strong> thay thế cho việc thăm khám, chẩn đoán và tư vấn điều trị của bác sĩ chuyên khoa.</div>
  </div>
</div>

<script>
{
const G=[
 {name:'Tiêu hóa',q:['Đi ngoài khó khăn, phân khô cứng, phải rặn nhiều hoặc nhiều ngày mới đi.','Cố nhịn đi ngoài, sợ đi vệ sinh, hoặc són phân ra quần dù đã tự đi được.','Phân lỏng, nát, có nhầy, lẫn thức ăn chưa tiêu hoặc xen kẽ với táo bón.','Đầy hơi, chướng bụng, hay ôm/vỗ bụng, gập người, tì bụng vào thành ghế, đồ vật.','Ợ hơi, trào ngược, buồn nôn, hoặc khó chịu rõ rệt sau khi ăn một số món.']},
 {name:'Ăn uống',q:['Chỉ ăn lặp lại vài món quen thuộc, từ chối hẳn hoặc rất khó thử món mới.','Kén thức ăn khắt khe theo màu sắc, mùi vị, hình dáng hoặc độ giòn, độ nhuyễn.','Ngậm thức ăn lâu, khó nhai, khó nuốt hoặc dễ nôn ọe khi ăn đồ thô.','Nhai hoặc nuốt những thứ không phải thức ăn như giấy, đất, tóc, vải.','Bữa ăn kéo dài, căng thẳng, phải ép, dỗ hoặc xem điện thoại, tivi mới chịu ăn.']},
 {name:'Giấc ngủ',q:['Trằn trọc rất lâu (trên 30 phút) mới ngủ được, dù đã lên giường đến giờ ngủ.','Thức giấc giữa đêm, nằm thức, chơi kéo dài hoặc rất khó ngủ lại.','Thức dậy quá sớm so với giờ sinh hoạt chung và không thể ngủ lại.','Ban ngày hay mệt mỏi, buồn ngủ, uể oải hoặc cáu kỉnh, khó chịu do ngủ kém.','Ngủ không yên giấc: lăn lộn nhiều, nghiến răng, thở miệng, ngáy hoặc hay giật mình.']},
 {name:'Vận động',q:['Vụng về, dễ vấp ngã, giữ thăng bằng, chạy nhảy hoặc leo trèo kém hơn so với độ tuổi.','Khó cầm thìa, cầm bút, cài cúc áo, tô vẽ hoặc viết chữ (chậm hơn so với độ tuổi).','Cơ thể mềm, thiếu lực, nhanh mỏi khi vận động, hay tựa hoặc gục người khi ngồi.','Đi nhón gót (kiễng chân) khi di chuyển, kể cả trên nền phẳng.','Nháy mắt, nhún vai, giật mặt hoặc hắng giọng lặp lại không chủ ý.']},
 {name:'Hành vi',q:['Bùng nổ, la hét, ăn vạ hoặc ném, đập đồ và rất lâu mới dịu lại.','Đánh, cắn, cấu hoặc giật tóc người khác khi bực bội hay bị từ chối.','Tự đập đầu, tự cắn, tự cào hoặc tự đánh mình khi căng thẳng, khó chịu.','Hoạt động liên tục, khó ngồi yên hoặc hành động bốc đồng so với độ tuổi.','Khó duy trì tập trung, dễ xao nhãng, hay bỏ dở việc đang làm so với độ tuổi.']},
 {name:'Giác quan',q:['Bịt tai, khó chịu hoặc hoảng sợ trước tiếng ồn, tiếng máy móc hay nơi đông người.','Rất khó chịu khi cắt tóc, gội đầu, đánh răng hoặc mặc một số chất liệu, mác quần áo.','Ít biểu hiện đau hoặc phản ứng rất yếu khi bị ngã, va chạm mạnh hay trầy xước.','Thích quay vòng, nhảy mạnh, ép chặt người, chui vào chỗ hẹp hoặc hay va đập vào đồ vật, người khác.','Hay ngửi, liếm, gặm hoặc ngậm đồ vật, cổ áo, bút viết (nhưng không nuốt).']},
 {name:'Miễn dịch',q:['Hay ốm vặt (sốt, ho, sổ mũi) nhiều hơn so với độ tuổi, nhất là khi giao mùa hoặc đi học.','Viêm tai giữa, viêm mũi họng hoặc viêm phế quản tái diễn nhiều lần, hay phải dùng kháng sinh.','Viêm da cơ địa, chàm, khô ngứa da hoặc nổi mề đay khi đổi thời tiết, gặp bụi, lông thú.','Hắt hơi, nghẹt mũi, dụi mũi/mắt kéo dài, có quầng thâm dưới mắt hoặc thở khò khè.','Mỗi khi ốm, sốt hoặc dị ứng, trẻ cáu gắt, ngủ kém hoặc hành vi xấu đi rõ rệt.']},
 {name:'Cảm xúc',q:['Lo lắng, bồn chồn hoặc bám chặt người lớn khi sắp đi học, đi khám hay thay đổi lịch trình.','Sợ hãi quá mức, né tránh nơi chốn, đồ vật hoặc tình huống vốn an toàn, bình thường.','Cảm xúc lên xuống thất thường, đang vui bỗng khóc hoặc cáu gắt đột ngột không rõ lý do.','Buồn bã, ủ rũ, thu mình hoặc giảm hứng thú với những việc, đồ chơi từng thích.','Rất khó tự trấn an, bình tĩnh lại sau khi bị sợ hãi, thất vọng hoặc quá tải cảm xúc.']}
];
const W=["Sưng môi, sưng mặt, nổi mề đay lan nhanh hoặc khó thở sau khi ăn hay dùng thuốc <b>(cần đưa đi cấp cứu ngay)</b>.", "Co giật, co cứng người, hoặc những khoảng “ngẩn người” đột ngột vài giây, gọi không đáp ứng.", "Mất đi những kỹ năng trẻ đã từng làm tốt (lời nói, giao tiếp, vận động, đi vệ sinh).", "Đau bụng dữ dội, nôn kéo dài, đi ngoài ra máu hoặc phân đen.", "Sụt cân nhanh, bỏ ăn uống, hoặc có biểu hiện lừ đừ, môi khô, tiểu ít.", "Ngáy to kéo dài, thở gắng sức hoặc có những lúc ngừng thở khi ngủ.", "Tự làm đau, hoặc hành vi bỗng dưng thay đổi đột ngột và dữ dội bất thường."];
const LV=['Không','Thỉnh thoảng','Thường xuyên'];
const $=id=>document.getElementById(id);
const KEY='hcg-40cau-v1';
let A=new Array(40).fill(-1),age='',sex='',step=0;
try{const s=JSON.parse(localStorage.getItem(KEY)||'null');if(s&&Array.isArray(s.A)&&s.A.length===40){A=s.A;age=typeof s.age==='string'?s.age:'';sex=s.sex==='Nam'||s.sex==='Nữ'?s.sex:''}}catch(e){}
const store=()=>{try{localStorage.setItem(KEY,JSON.stringify({A,age,sex}))}catch(e){}};

$('wlist').innerHTML=W.map(t=>'<li>'+t+'</li>').join('');
$('steps').innerHTML='<i></i>'.repeat(12);
const scores=()=>G.map((_,gi)=>A.slice(gi*5,gi*5+5).reduce((s,v)=>s+Math.max(v,0),0));
const freq=i=>A.slice(i*5,i*5+5).filter(v=>v===2).length;
const lvl=v=>v>=7?2:v>=4?1:0;
const LVN=['Ổn định','Cần theo dõi','Ưu tiên hỗ trợ'],LVC=['#9FB2EE','#FFD154','#FF9A80'];
const top2=sc=>sc.map((s,i)=>({s,i,f:freq(i)})).filter(x=>x.s>=4).sort((a,b)=>b.s-a.s||b.f-a.f||a.i-b.i).slice(0,2);
const today=()=>{const d=new Date();return String(d.getDate()).padStart(2,'0')+'/'+String(d.getMonth()+1).padStart(2,'0')+'/'+d.getFullYear()};

const ageTxt=()=>{const a=age.trim();return /^\d{1,2}$/.test(a)?a+' tuổi':a};
function drawAges(){
 const inp=$('age');if(document.activeElement!==inp)inp.value=age;
 document.querySelectorAll('[data-sex]').forEach(x=>x.setAttribute('aria-checked',String(x.dataset.sex===sex)));
 const n=parseInt(age,10),h=$('ahint'),out=age.trim()&&!isNaN(n)&&(n<2||n>12);
 h.textContent=out?'Bảng phù hợp nhất với trẻ từ 2 đến 12 tuổi, kết quả với độ tuổi này chỉ để tham khảo.':'Bảng đánh giá phù hợp với trẻ từ 2 đến 12 tuổi.';
 h.classList.toggle('warn2',!!out);
 const ok=age.trim()&&sex,b=$('go1');b.disabled=!ok;b.textContent=ok?'Tiếp tục':!age.trim()?'Điền tuổi để tiếp tục':'Chọn giới tính để tiếp tục';
}
$('age').addEventListener('input',e=>{age=e.target.value;store();drawAges()});
function drawGroup(gi){
 const g=G[gi];
 $('pt').style.width=((gi+1)/8*100)+'%';$('gt').textContent='Vấn đề '+g.name.toLowerCase();
 $('qs').innerHTML=g.q.map((t,qi)=>{const k=gi*5+qi;return `<div class="q"><p>${t}</p><div class="seg" role="group" aria-label="Câu ${k+1}">${LV.map((l,v)=>`<button type="button" data-k="${k}" data-v="${v}" aria-pressed="${A[k]===v}">${l}</button>`).join('')}</div></div>`}).join('');
 refreshGroup(gi);
}
function refreshGroup(gi){
 const left=A.slice(gi*5,gi*5+5).filter(v=>v<0).length;
 const n=$('qn');n.disabled=!!left;n.textContent=gi===7?'Xem kết quả':'Tiếp tục';
}
function drawResult(){
 const sc=scores(),tp=top2(sc),cx=210,cy=190,R=120;
 const pt=(i,r)=>{const a=-Math.PI/2+i*Math.PI/4;return[cx+r*Math.cos(a),cy+r*Math.sin(a)]};
 let s='';
 [2,4,6,8,10].forEach(l=>{s+=`<polygon points="${G.map((_,i)=>pt(i,R*l/10).join(',')).join(' ')}" fill="none" stroke="#1E45B0" stroke-width="${l===10?2:1}"/>`});
 G.forEach((_,i)=>{const[x,y]=pt(i,R);s+=`<line x1="${cx}" y1="${cy}" x2="${x}" y2="${y}" stroke="#1E45B0"/>`});
 s+=`<polygon points="${sc.map((v,i)=>pt(i,R*v/10).join(',')).join(' ')}" fill="rgba(220,228,255,.18)" stroke="#DCE4FF" stroke-width="2.5"/>`;
 sc.forEach((v,i)=>{const[x,y]=pt(i,R*v/10);s+=`<circle cx="${x}" cy="${y}" r="6" fill="${LVC[lvl(v)]}"/>`});
 G.forEach((g,i)=>{const[x,y]=pt(i,R+24),c=Math.cos(-Math.PI/2+i*Math.PI/4),an=Math.abs(c)<.2?'middle':c>0?'start':'end',L=lvl(sc[i]);
  s+=`<text x="${x}" y="${y+5}" text-anchor="${an}" font-family="Nunito,sans-serif" font-size="15" font-weight="${L?800:600}" fill="${L?LVC[L]:'#DCE4FF'}">${g.name}</text>`});
 $('radar').innerHTML=s;
 $('mAge').textContent=ageTxt()||'—';$('mSex').textContent=sex||'—';$('mDate').textContent=evalDay!==null?fmtDay(evalDay):today();
 const rt=$('rtop');rt.classList.toggle('none',!tp.length);rt.innerHTML=tp.length?tp.map(x=>'<span style="color:'+LVC[lvl(x.s)]+'">'+G[x.i].name+'</span>').join('<b aria-hidden="true">|</b>'):'Chưa có nhóm nào cần ưu tiên';
 $('ctaTxt').textContent='Nhiều khó khăn về hành vi và giao tiếp có thể bắt nguồn từ những vấn đề sức khỏe chưa được nhận diện. Hãy gửi kết quả này cho chúng tôi để cùng phân tích sâu '+(tp.length?'nhóm '+tp.map(x=>G[x.i].name).join(' và '):'các nhóm vấn đề của trẻ')+', từ đó có hướng theo dõi và hỗ trợ phù hợp nhất cho trẻ.';
 $('rows').innerHTML='<div class="lg" aria-hidden="true">'+LVN.map((n,k)=>`<span><i style="background:${LVC[k]}"></i>${n}</span>`).join('')+'</div>'+
  G.map((g,i)=>{const L=lvl(sc[i]);return `<div class="br" role="img" aria-label="${g.name}: ${LVN[L]}"><span class="t">${g.name}</span><span class="f" style="width:${Math.max(sc[i]*10,4)}%;background:${LVC[L]}"><span class="t">${g.name}</span></span></div>`}).join('');
}
function show(n){
 step=n;
 const id=n===0?'s0':n===1?'s1':n<10?'sq':n===10?'sr':'sc';
 document.querySelectorAll('.scr').forEach(s=>{s.hidden=s.id!==id});
 document.querySelectorAll('#steps i').forEach((d,i)=>d.classList.toggle('on',i<=n));
 if(n===1)drawAges();
 if(n>=2&&n<10)drawGroup(n-2);
 if(n===10)drawResult();
 if(n===10)setView();
 $('foot').innerHTML=n===10?'Kết quả này chỉ dựa trên quan sát của ba mẹ, <strong>KHÔNG</strong> thay thế cho việc thăm khám, chẩn đoán và tư vấn điều trị của bác sĩ chuyên khoa.':'Bảng đánh giá chỉ mang tính tham khảo, <strong>KHÔNG</strong> thay thế cho việc thăm khám, chẩn đoán và tư vấn điều trị của bác sĩ chuyên khoa.';
 if(n===11){$('msg').textContent='';$('lnk').hidden=true}
 window.scrollTo({top:0});
}
document.addEventListener('click',e=>{
 const b=e.target.closest('button');if(!b||b.disabled)return;
 if(b.dataset.sex){sex=b.dataset.sex;store();drawAges();return}
 if(b.dataset.k){const k=+b.dataset.k,v=+b.dataset.v;A[k]=A[k]===v?-1:v;store();
  b.parentElement.querySelectorAll('button').forEach(x=>x.setAttribute('aria-pressed',String(+x.dataset.v===A[k])));refreshGroup(step-2);return}
 if(b.dataset.go)show(+b.dataset.go);
});
$('qb').addEventListener('click',()=>show(step-1));
$('qn').addEventListener('click',()=>show(step+1));
$('rb').addEventListener('click',()=>show(9));
$('again').addEventListener('click',()=>{A=new Array(40).fill(-1);age='';sex='';store();show(0)});

let view=false,evalDay=null;
const dayNum=d=>Math.floor(Date.UTC(d.getFullYear(),d.getMonth(),d.getDate())/864e5);
const fmtDay=n=>{const d=new Date(n*864e5);return String(d.getUTCDate()).padStart(2,'0')+'/'+String(d.getUTCMonth()+1).padStart(2,'0')+'/'+d.getUTCFullYear()};
function ageCode(){const a=age.toLowerCase(),m=a.match(/(\d{1,3})\s*tháng/),ns=a.match(/\d{1,3}/g)||[];let mo=0;
 if(m){mo=+m[1];const y=a.slice(0,m.index).match(/\d{1,2}/);if(y)mo+=12*+y[0]}else if(ns.length)mo=12*+ns[0];
 return Math.min(mo,1295)}
const ageFrom=mo=>{const y=Math.floor(mo/12),r=mo%12;return [y?y+' tuổi':'',r?r+' tháng':''].filter(Boolean).join(' ')};
function code(){let n=0n;for(const v of A)n=n*3n+BigInt(Math.max(v,0));
 return 'kq-'+n.toString(36)+'-'+ageCode().toString(36).padStart(2,'0')+(sex==='Nam'?'n':sex==='Nữ'?'u':'x')+dayNum(new Date()).toString(36)}
function decode(h){const m=/^#kq-([0-9a-z]{1,14})-([0-9a-z]{2})([nux])([0-9a-z]{3,5})$/.exec(h||'');if(!m)return false;
 let n=0n;for(const ch of m[1])n=n*36n+BigInt(parseInt(ch,36));const a=new Array(40);
 for(let i=39;i>=0;i--){a[i]=Number(n%3n);n/=3n}if(n!==0n)return false;
 A=a;age=ageFrom(parseInt(m[2],36));sex=m[3]==='n'?'Nam':m[3]==='u'?'Nữ':'';evalDay=parseInt(m[4],36);return true}
const shareBase=()=>'<?php echo esc_js( trailingslashit( get_permalink() ) ); ?>'||(location.origin+location.pathname);
function setView(){$('rb').hidden=view;$('go11').hidden=view;$('cta2').hidden=view;$('fresh').hidden=!view}
$('copy').addEventListener('click',async()=>{const url=shareBase()+'#'+code(),m=$('msg'),l=$('lnk');l.value=url;
 try{await navigator.clipboard.writeText(url);l.hidden=true;m.textContent='Đã copy kết quả. Ba mẹ bấm Gửi kết quả rồi dán vào tin nhắn Zalo.'}
 catch(e){l.hidden=false;l.focus();l.select();m.textContent='Ba mẹ bấm giữ vào link dưới đây để copy.'}});
$('fresh').addEventListener('click',()=>{view=false;evalDay=null;try{history.replaceState(null,'',location.pathname+location.search)}catch(e){}
 A=new Array(40).fill(-1);age='';sex='';try{const s=JSON.parse(localStorage.getItem(KEY)||'null');if(s&&Array.isArray(s.A)&&s.A.length===40){A=s.A;age=s.age||'';sex=s.sex||''}}catch(e){}show(0)});
addEventListener('hashchange',()=>{if(decode(location.hash)){view=true;show(10)}});
const H1=document.querySelector('.cover h1');
function fitH1(){const t=Math.min(H1.clientWidth,500);if(!t)return;[...H1.children].forEach(l=>{l.style.fontSize='40px';const w=l.getBoundingClientRect().width;if(w)l.style.fontSize=(40*t/w).toFixed(2)+'px'})}
if(decode(location.hash)){view=true;show(10)}else show(0);
fitH1();
if(window.ResizeObserver){const h1Watch=new ResizeObserver(()=>fitH1());h1Watch.observe(H1)}else addEventListener('resize',fitH1);
if(document.fonts)document.fonts.ready.then(fitH1);
}
</script>

<?php get_footer(); ?>
