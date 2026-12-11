<?php
/**
 * Template Name: Bảng Đánh Giá V1226 (40 Dấu Hiệu)
 *
 * @package Hieucon
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$hc_req_code = '';
if ( defined( 'HIEUCON_V1226_RESULT_CODE' ) ) {
    $hc_req_code = HIEUCON_V1226_RESULT_CODE;
} elseif ( isset( $_GET['kq'] ) && preg_match( '/^\d{4}-\d{2}-\d{2}-[a-z0-9]{6}$/i', sanitize_text_field( wp_unslash( $_GET['kq'] ) ) ) ) {
    $hc_req_code = strtolower( sanitize_text_field( wp_unslash( $_GET['kq'] ) ) );
}

$hc_preload_data = null;
if ( $hc_req_code !== '' && function_exists( 'hieucon_v1226_get_result_by_code' ) ) {
    $hc_row = hieucon_v1226_get_result_by_code( $hc_req_code );
    if ( $hc_row ) {
        $hc_answers = json_decode( $hc_row->answers_json, true );
        if ( is_array( $hc_answers ) && count( $hc_answers ) === 40 ) {
            $hc_preload_data = [
                'code'      => $hc_row->result_code,
                'childName' => $hc_row->child_name,
                'age'       => $hc_row->child_age,
                'sex'       => $hc_row->child_gender,
                'evalDate'  => date_i18n( 'd/m/Y', strtotime( $hc_row->created_at ) ),
                'answers'   => array_map( 'intval', $hc_answers ),
            ];
        }
    }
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
#bdg-v1226-app .info-row {display:grid;grid-template-columns:minmax(0,1.15fr) minmax(0,.85fr);gap:12px;align-items:end}
@media(max-width:460px) {
#bdg-v1226-app .info-row {grid-template-columns:1fr;gap:10px}
}
#bdg-v1226-app #cname, #bdg-v1226-app #age {width:100%;font:600 16px Nunito,sans-serif;min-height:48px;padding:0 14px;border:1px solid #C9D3F2;border-radius:10px;background:#fff;color:var(--ink)}
#bdg-v1226-app #cname:focus, #bdg-v1226-app #age:focus {outline:3px solid var(--yel);outline-offset:1px;border-color:var(--blue)}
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
#bdg-v1226-app .res {padding-top:clamp(16px,2.5vw,30px);padding-bottom:16px}
#bdg-v1226-app .res h2 {color:#fff;font-size:clamp(28px,4vw,38px)}
#bdg-v1226-app .res h2 {margin-bottom:14px}
#bdg-v1226-app .top2 {display:grid;gap:14px;margin:0 0 18px}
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
#bdg-v1226-app .mi dd {font-size:17px}
#bdg-v1226-app .mi dt {font-size:10px;letter-spacing:.01em;white-space:nowrap}
}
#bdg-v1226-app .rgrid {display:grid;gap:22px}
@media(min-width:900px) {
#bdg-v1226-app .rgrid {grid-template-columns:minmax(0,1fr) minmax(0,1fr);align-items:start;gap:40px}
}
#bdg-v1226-app .rgrid {align-items:center}
#bdg-v1226-app .radar {max-width:400px;width:100%;margin:0 auto;display:block}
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
#bdg-v1226-app .msg {font-size:14px;line-height:1.5;color:var(--ink);font-weight:700;margin:4px 0 0;background:#FFF9E6;border:1.5px solid var(--yel);border-radius:12px;padding:10px 14px;text-align:left}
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
  <div class="pic"><img alt="Ba mẹ cùng trẻ xem bảng đánh giá sức khỏe" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/bang-danh-gia-v1226.webp' ); ?>"></div>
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
     <div class="info-row">
      <div>
       <label class="fl" for="cname">Tên của trẻ</label>
       <input id="cname" type="text" autocomplete="off" maxlength="60" placeholder="Ví dụ: Bé Bông (tùy chọn)">
      </div>
      <div>
       <label class="fl" for="age">Tuổi của trẻ</label>
       <input id="age" type="text" inputmode="numeric" autocomplete="off" maxlength="30" placeholder="Ví dụ: 5 tuổi">
      </div>
     </div>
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
   <a class="btn zalo" id="sendZalo" href="https://zalo.me/0985391881" target="_blank" rel="noopener" aria-label="Gửi kết quả qua Zalo cho chuyên viên Thu Hiền, số 0985391881">Gửi kết quả</a>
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
let A=new Array(40).fill(-1),childName='',age='',sex='',step=0;
try{const s=JSON.parse(localStorage.getItem(KEY)||'null');if(s&&Array.isArray(s.A)&&s.A.length===40){A=s.A;childName=typeof s.childName==='string'?s.childName:'';age=typeof s.age==='string'?s.age:'';sex=s.sex==='Nam'||s.sex==='Nữ'?s.sex:''}}catch(e){}
const store=()=>{try{localStorage.setItem(KEY,JSON.stringify({A,childName,age,sex}))}catch(e){}};

$('wlist').innerHTML=W.map(t=>'<li>'+t+'</li>').join('');
$('steps').innerHTML='<i></i>'.repeat(12);
const scores=()=>G.map((_,gi)=>A.slice(gi*5,gi*5+5).reduce((s,v)=>s+Math.max(v,0),0));
const freq=i=>A.slice(i*5,i*5+5).filter(v=>v===2).length;
const lvl=v=>v>=7?2:v>=4?1:0;
const LVN=['Ít dấu hiệu','Cần theo dõi','Cần ưu tiên'],LVC=['#9FB2EE','#FFD154','#FF9A80'];
const top2=sc=>sc.map((s,i)=>({s,i,f:freq(i)})).filter(x=>x.s>=4).sort((a,b)=>b.s-a.s||b.f-a.f||a.i-b.i).slice(0,2);
const today=()=>{const d=new Date();return String(d.getDate()).padStart(2,'0')+'/'+String(d.getMonth()+1).padStart(2,'0')+'/'+d.getFullYear()};

const ageTxt=()=>{const a=age.trim();return /^\d{1,2}$/.test(a)?a+' tuổi':a};
function drawAges(){
 const cinp=$('cname');if(cinp&&document.activeElement!==cinp)cinp.value=childName;
 const inp=$('age');if(document.activeElement!==inp)inp.value=age;
 document.querySelectorAll('[data-sex]').forEach(x=>x.setAttribute('aria-checked',String(x.dataset.sex===sex)));
 const n=parseInt(age,10),h=$('ahint'),out=age.trim()&&!isNaN(n)&&(n<2||n>12);
 h.textContent=out?'Bảng phù hợp nhất với trẻ từ 2 đến 12 tuổi, kết quả với độ tuổi này chỉ để tham khảo.':'Bảng đánh giá phù hợp với trẻ từ 2 đến 12 tuổi.';
 h.classList.toggle('warn2',!!out);
 const ok=age.trim()&&sex,b=$('go1');b.disabled=!ok;b.textContent=ok?'Tiếp tục':!age.trim()?'Điền tuổi để tiếp tục':'Chọn giới tính để tiếp tục';
}
$('cname').addEventListener('input',e=>{childName=e.target.value;store()});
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
 $('mAge').textContent=ageTxt()||'—';$('mSex').textContent=sex||'—';$('mDate').textContent=evalDateStr||(evalDay!==null?fmtDay(evalDay):today());
 const rt=$('rtop');rt.classList.toggle('none',!tp.length);rt.innerHTML=tp.length?tp.map(x=>'<span style="color:'+LVC[lvl(x.s)]+'">'+G[x.i].name+'</span>').join('<b aria-hidden="true">|</b>'):'Chưa có nhóm nào cần ưu tiên';
 $('ctaTxt').textContent='Nhiều khó khăn về hành vi và giao tiếp có thể bắt nguồn từ những vấn đề sức khỏe chưa được nhận diện. Hãy gửi kết quả này cho chúng tôi để cùng phân tích sâu '+(tp.length?'nhóm '+tp.map(x=>G[x.i].name).join(' và '):'các nhóm vấn đề của trẻ')+', từ đó có hướng theo dõi và hỗ trợ phù hợp nhất cho trẻ.';
 $('rows').innerHTML='<div class="lg" aria-hidden="true">'+LVN.map((n,k)=>`<span><i style="background:${LVC[k]}"></i>${n}</span>`).join('')+'</div>'+
  G.map((g,i)=>{const L=lvl(sc[i]);return `<div class="br" role="img" aria-label="${g.name}: ${LVN[L]}"><span class="t">${g.name}</span><span class="f" style="width:${sc[i]?sc[i]*10:0}%;background:${LVC[L]}"><span class="t">${g.name}</span></span></div>`}).join('');
}
function show(n){
 step=n;
 const id=n===0?'s0':n===1?'s1':n<10?'sq':n===10?'sr':'sc';
 document.querySelectorAll('.scr').forEach(s=>{s.hidden=s.id!==id});
 document.querySelectorAll('#steps i').forEach((d,i)=>d.classList.toggle('on',i<=n));
 if(n===1)drawAges();
 if(n>=2&&n<10)drawGroup(n-2);
 if(n===10){drawResult();setView();if(!view)saveResult(false);else trackExpertView();}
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
$('again').addEventListener('click',()=>{A=new Array(40).fill(-1);childName='';age='';sex='';sessionCode='';savedRecordId=0;lastSavedCode='';store();show(0)});

let view=false,evalDay=null,evalDateStr='',sessionCode='';
const PRELOAD_RESULT=<?php echo wp_json_encode( $hc_preload_data ); ?>;
const dayNum=d=>Math.floor(Date.UTC(d.getFullYear(),d.getMonth(),d.getDate())/864e5);
const fmtDay=n=>{const d=new Date(n*864e5);return String(d.getUTCDate()).padStart(2,'0')+'/'+String(d.getUTCMonth()+1).padStart(2,'0')+'/'+d.getUTCFullYear()};
function ageCode(){const a=age.toLowerCase(),m=a.match(/(\d{1,3})\s*tháng/),ns=a.match(/\d{1,3}/g)||[];let mo=0;
 if(m){mo=+m[1];const y=a.slice(0,m.index).match(/\d{1,2}/);if(y)mo+=12*+y[0]}else if(ns.length)mo=12*+ns[0];
 return Math.min(mo,1295)}
const ageFrom=mo=>{const y=Math.floor(mo/12),r=mo%12;return [y?y+' tuổi':'',r?r+' tháng':''].filter(Boolean).join(' ')};
function makeRandomCode(){
 const d=new Date();
 const ymd=d.getFullYear()+'-'+String(d.getMonth()+1).padStart(2,'0')+'-'+String(d.getDate()).padStart(2,'0');
 const chars='abcdefghijkmnpqrstuvwxyz23456789';
 let rnd='';
 if(window.crypto&&crypto.getRandomValues){
  const arr=new Uint32Array(6);crypto.getRandomValues(arr);
  for(let i=0;i<6;i++)rnd+=chars[arr[i]%chars.length];
 }else{
  for(let i=0;i<6;i++)rnd+=chars[Math.floor(Math.random()*chars.length)];
 }
 return ymd+'-'+rnd;
}
function code(){
 if(!sessionCode)sessionCode=makeRandomCode();
 return sessionCode;
}
function decode(h){const m=/^#kq-([0-9a-z]{1,14})-([0-9a-z]{2})([nux])([0-9a-z]{3,5})$/.exec(h||'');if(!m)return false;
 let n=0n;for(const ch of m[1])n=n*36n+BigInt(parseInt(ch,36));const a=new Array(40);
 for(let i=39;i>=0;i--){a[i]=Number(n%3n);n/=3n}if(n!==0n)return false;
 A=a;age=ageFrom(parseInt(m[2],36));sex=m[3]==='n'?'Nam':m[3]==='u'?'Nữ':'';evalDay=parseInt(m[4],36);return true}
const shareBase=()=>'<?php echo esc_js( trailingslashit( get_permalink() ) ); ?>'||(location.origin+location.pathname);
const ajaxUrl='<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>';
const ajaxNonce='<?php echo esc_js( wp_create_nonce( 'hieucon_v1226_nonce' ) ); ?>';
const EXPERT_KEY='hcg_expert_token';
const isWpExpert=<?php echo current_user_can( 'edit_posts' ) ? 'true' : 'false'; ?>;
<?php
$hc_expert_param = isset( $_GET['hc_expert'] ) ? sanitize_text_field( wp_unslash( $_GET['hc_expert'] ) ) : '';
$hc_saved_token  = function_exists( 'hieucon_v1226_get_expert_token' ) ? hieucon_v1226_get_expert_token() : '';
$hc_activated    = ( $hc_expert_param !== '' && $hc_saved_token !== '' && hash_equals( $hc_saved_token, $hc_expert_param ) );
?>
const activatedToken='<?php echo $hc_activated ? esc_js( $hc_expert_param ) : ''; ?>';
if(activatedToken){
 try{localStorage.setItem(EXPERT_KEY,activatedToken);}catch(e){}
 document.cookie=EXPERT_KEY+'='+encodeURIComponent(activatedToken)+'; max-age=31536000; path=/; SameSite=Lax';
 try{
  const u=new URL(location.href);u.searchParams.delete('hc_expert');
  history.replaceState(null,'',u.pathname+(u.search||'')+(u.hash||''));
 }catch(e){}
 const toast=document.createElement('div');
 toast.textContent='✓ Đã kích hoạt thiết bị Chuyên gia (lưu 1 năm)';
 toast.style.cssText='position:fixed;bottom:20px;right:20px;z-index:9999;background:#15803d;color:#fff;padding:10px 16px;border-radius:10px;font:700 14px Nunito,sans-serif;box-shadow:0 8px 24px rgba(0,0,0,.2)';
 document.body.appendChild(toast);
 setTimeout(()=>toast.remove(),3800);
}
function getExpertToken(){
 try{const t=localStorage.getItem(EXPERT_KEY);if(t)return t;}catch(e){}
 const m=document.cookie.match(/(?:^|;\s*)hcg_expert_token=([^;]+)/);
 return m?decodeURIComponent(m[1]):'';
}
const startedAt=Date.now();
let savedRecordId=0,lastSavedCode='',trackedExpertHash='';
function trackExpertView(){
 const tk=getExpertToken();
 if(!isWpExpert&&!tk)return;
 const c=(PRELOAD_RESULT&&PRELOAD_RESULT.code)||location.hash.replace(/^#/,'')||code();
 if(!c||c===trackedExpertHash)return;
 trackedExpertHash=c;
 const sc=scores(),tp=top2(sc);
 const fd=new FormData();
 fd.append('action','hieucon_v1226_track_expert_view');
 fd.append('nonce',ajaxNonce);
 fd.append('expert_token',tk);
 fd.append('result_code',c);
 fd.append('share_url',shareBase()+c);
 fd.append('child_age',ageTxt()||'');
 fd.append('child_gender',sex||'');
 fd.append('priority_groups',tp.map(x=>G[x.i].name).join(', '));
 fd.append('scores_json',JSON.stringify(sc));
 fd.append('answers_json',JSON.stringify(A.map(v=>Math.max(v,0))));
 fd.append('device_info',navigator.userAgent||'');
 fetch(ajaxUrl,{method:'POST',body:fd,keepalive:true}).catch(()=>{});
}
function saveResult(zaloClicked){
 const c=code();
 if(!zaloClicked&&c===lastSavedCode&&savedRecordId>0)return;
 const fd=new FormData();
 fd.append('action','hieucon_v1226_save_result');
 fd.append('nonce',ajaxNonce);
 if(savedRecordId>0&&c===lastSavedCode){
  fd.append('record_id',String(savedRecordId));
  fd.append('zalo_clicked',zaloClicked?'1':'0');
 }else{
  const sc=scores(),tp=top2(sc);
  fd.append('result_code',c);
  fd.append('share_url',shareBase()+c);
  fd.append('child_name',childName.trim());
  fd.append('child_age',ageTxt()||'');
  fd.append('child_gender',sex||'');
  fd.append('priority_groups',tp.map(x=>G[x.i].name).join(', '));
  fd.append('scores_json',JSON.stringify(sc));
  fd.append('answers_json',JSON.stringify(A.map(v=>Math.max(v,0))));
  fd.append('zalo_clicked',zaloClicked?'1':'0');
  fd.append('time_spent',String(Math.round((Date.now()-startedAt)/1000)));
  fd.append('device_info',navigator.userAgent||'');
 }
 fetch(ajaxUrl,{method:'POST',body:fd,keepalive:true})
  .then(r=>r.json())
  .then(res=>{if(res&&res.success&&res.data&&res.data.id){savedRecordId=res.data.id;lastSavedCode=c;}})
  .catch(()=>{});
}
function setView(){$('rb').hidden=view;$('go11').hidden=view;$('cta2').hidden=view;$('fresh').hidden=!view}
async function copyShareLink(fromZalo){
 if(!view)saveResult(true);
 const url=shareBase()+code(),m=$('msg'),l=$('lnk');
 l.value=url;
 const okMsg=fromZalo
  ?'Đã sao chép link kết quả! Vào Zalo ba mẹ chỉ cần nhấn giữ ô chat → Dán → Gửi.'
  :'Đã sao chép link kết quả! Ba mẹ bấm Gửi kết quả rồi dán vào tin nhắn Zalo.';
 try{
  await navigator.clipboard.writeText(url);
  l.hidden=true;
  m.textContent=okMsg;
 }catch(e){
  l.hidden=false;l.focus();l.select();
  try{document.execCommand('copy');l.hidden=true;m.textContent=okMsg;}
  catch(_){m.textContent='Ba mẹ bấm giữ vào link dưới đây để copy.';}
 }
}
$('copy').addEventListener('click',()=>copyShareLink(false));
$('sendZalo').addEventListener('click',()=>{copyShareLink(true);});
$('fresh').addEventListener('click',()=>{
 if(PRELOAD_RESULT){location.href=shareBase();return;}
 view=false;evalDay=null;evalDateStr='';sessionCode='';savedRecordId=0;lastSavedCode='';
 try{history.replaceState(null,'',location.pathname+location.search)}catch(e){}
 A=new Array(40).fill(-1);childName='';age='';sex='';try{const s=JSON.parse(localStorage.getItem(KEY)||'null');if(s&&Array.isArray(s.A)&&s.A.length===40){A=s.A;childName=s.childName||'';age=s.age||'';sex=s.sex||''}}catch(e){}show(0);
});
addEventListener('hashchange',()=>{if(decode(location.hash)){view=true;show(10)}});
const H1=document.querySelector('.cover h1');
function fitH1(){const t=Math.min(H1.clientWidth,500);if(!t)return;[...H1.children].forEach(l=>{l.style.fontSize='40px';const w=l.getBoundingClientRect().width;if(w)l.style.fontSize=(40*t/w).toFixed(2)+'px'})}
if(PRELOAD_RESULT&&Array.isArray(PRELOAD_RESULT.answers)&&PRELOAD_RESULT.answers.length===40){
 A=PRELOAD_RESULT.answers;childName=PRELOAD_RESULT.childName||'';age=PRELOAD_RESULT.age||'';sex=PRELOAD_RESULT.sex||'';evalDateStr=PRELOAD_RESULT.evalDate||'';sessionCode=PRELOAD_RESULT.code||'';view=true;show(10);
}else if(decode(location.hash)){view=true;show(10)}else show(0);
fitH1();
if(window.ResizeObserver){const h1Watch=new ResizeObserver(()=>fitH1());h1Watch.observe(H1)}else addEventListener('resize',fitH1);
if(document.fonts)document.fonts.ready.then(fitH1);
}
</script>

<?php get_footer(); ?>
