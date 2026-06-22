<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>SIMS Portal — Saraswati Secondary School, Damak</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Playfair+Display:wght@700;900&family=DM+Sans:wght@400;500;600&family=Syne:wght@700;800&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
/* ═══════════════════════════ GLOBAL ═══════════════════════════ */
:root{--navy:#0b1929;--navy2:#0f2440;--gold:#e9a614;--gold2:#f5c842;--teal:#0f7a6e;--teal2:#13a896;--bg:#f4f6f9;--card:#ffffff;--text:#111827;--muted:#6b7280;--border:rgba(0,0,0,0.07);}
*,*::before,*::after{margin:0;padding:0;box-sizing:border-box;}
html{scroll-behavior:smooth;}
body{font-family:'Plus Jakarta Sans',sans-serif;background:var(--bg);color:var(--text);min-height:100vh;overflow-x:hidden;}

/* ═══════════════════════════ HEADER ═══════════════════════════ */
.header{background:var(--navy);padding:0 36px;height:68px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:100;border-bottom:1px solid rgba(255,255,255,0.06);}
.header::after{content:'';position:absolute;bottom:0;left:0;right:0;height:1px;background:linear-gradient(90deg,transparent,var(--gold),transparent);opacity:0.4;}
.logo-area{display:flex;align-items:center;gap:14px;}
.logo-wrap{position:relative;width:46px;height:46px;flex-shrink:0;}
.logo-wrap::before{content:'';position:absolute;inset:-3px;border-radius:50%;background:conic-gradient(var(--gold),var(--gold2),var(--gold));animation:spin 6s linear infinite;}
.logo{position:relative;width:46px;height:46px;border-radius:50%;object-fit:cover;border:3px solid var(--navy);z-index:1;}
@keyframes spin{to{transform:rotate(360deg);}}
.school-info{line-height:1.3;}
.school-name{font-family:'Cormorant Garamond',serif;font-size:17px;font-weight:700;color:#fff;letter-spacing:0.01em;}
.school-sub{font-size:10.5px;color:rgba(255,255,255,0.4);letter-spacing:0.08em;text-transform:uppercase;margin-top:1px;}
.header-right{display:flex;align-items:center;gap:20px;}
.live-time{font-size:13px;color:rgba(255,255,255,0.5);letter-spacing:0.05em;background:rgba(255,255,255,0.05);padding:6px 14px;border-radius:20px;border:1px solid rgba(255,255,255,0.08);}
.sims-badge{background:linear-gradient(135deg,var(--gold),var(--gold2));color:var(--navy);padding:6px 18px;border-radius:30px;font-size:11px;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;}

/* ═══════════════════════════ HERO ═══════════════════════════ */
.hero{position:relative;min-height:480px;display:flex;align-items:center;justify-content:center;text-align:center;overflow:hidden;padding:70px 20px 100px;}
.hero-bg{position:absolute;inset:0;background:linear-gradient(170deg,rgba(8,22,52,0.93) 0%,rgba(15,36,64,0.82) 50%,rgba(0,0,0,0.7) 100%),url('https://scontent.fbwa3-1.fna.fbcdn.net/v/t39.30808-6/692699720_122320553348065107_1803742853907647414_n.jpg?stp=cp6_dst-jpg_tt6&cstp=mx2020x2020&ctp=s2020x2020&_nc_cat=102&ccb=1-7&_nc_sid=833d8c&_nc_eui2=AeHvEUltN9TaYIQdxM1YGIfyhR4DdBS80RSFHgN0FLzRFC_fDaWKy9zdHfwKEqukTTnvGZBOpGJ9Y7uNIA6l5vjt&_nc_ohc=ZshdezjSD9IQ7kNvwHB1dJm&_nc_oc=Adpqorz_C4ccuHw95cy4ViXoMjYbUqWZG3qfx9sDzTeytDcaJA7F_MMlJLmnYDnd6es&_nc_zt=23&_nc_ht=scontent.fbwa3-1.fna&_nc_gid=jYtO8uRH_wnP90c7yfwdCg&_nc_ss=7b2a8&oh=00_Af_Yhcwtvhj6qJb6q_ZhJuMERfBFZ1TW99dm6Q1mAFXecQ&oe=6A2BE4F8') center/cover no-repeat;}
.hero-bg::before{content:'';position:absolute;inset:0;background:linear-gradient(105deg,transparent 40%,rgba(233,166,20,0.05) 50%,transparent 60%);animation:sweep 8s ease-in-out infinite;}
@keyframes sweep{0%,100%{transform:translateX(-20%)}50%{transform:translateX(20%)}}
.hero-bg::after{content:'';position:absolute;inset:0;background-image:linear-gradient(rgba(255,255,255,0.025) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,0.025) 1px,transparent 1px);background-size:40px 40px;}
.hero-wave{position:absolute;bottom:-1px;left:0;right:0;z-index:2;}
.hero-content{position:relative;z-index:3;color:#fff;max-width:680px;}
.hero-eyebrow{display:inline-flex;align-items:center;gap:8px;background:rgba(233,166,20,0.15);border:1px solid rgba(233,166,20,0.4);color:var(--gold2);font-size:11px;font-weight:700;letter-spacing:0.14em;text-transform:uppercase;padding:6px 18px;border-radius:30px;margin-bottom:22px;animation:riseUp 0.6s ease both;}
.hero-title{font-family:'Cormorant Garamond',serif;font-size:clamp(36px,6vw,62px);font-weight:700;line-height:1.1;letter-spacing:-0.5px;margin-bottom:16px;animation:riseUp 0.7s 0.1s ease both;}
.hero-title span{background:linear-gradient(90deg,var(--gold),var(--gold2));-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;}
.hero-desc{font-size:15px;color:rgba(255,255,255,0.68);line-height:1.7;margin-bottom:36px;animation:riseUp 0.7s 0.2s ease both;}
.hero-stats{display:flex;justify-content:center;align-items:center;animation:riseUp 0.7s 0.3s ease both;background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.1);border-radius:16px;backdrop-filter:blur(12px);overflow:hidden;flex-wrap:wrap;}
.stat-item{flex:1;min-width:100px;padding:18px 24px;position:relative;}
.stat-item+.stat-item::before{content:'';position:absolute;left:0;top:20%;bottom:20%;width:1px;background:rgba(255,255,255,0.12);}
.stat-num{font-family:'Cormorant Garamond',serif;font-size:28px;font-weight:700;color:var(--gold);line-height:1;margin-bottom:4px;}
.stat-lbl{font-size:10px;color:rgba(255,255,255,0.45);text-transform:uppercase;letter-spacing:0.1em;font-weight:600;}
@keyframes riseUp{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}

/* ═══════════════════════════ SECTION / CARDS ═══════════════════════════ */
.section-wrap{max-width:1040px;margin:0 auto;padding:48px 24px 64px;}
.section-header{display:flex;align-items:center;gap:16px;margin-bottom:32px;}
.section-line{flex:1;height:1px;background:var(--border);}
.section-label{font-size:11px;font-weight:700;color:var(--muted);letter-spacing:0.12em;text-transform:uppercase;white-space:nowrap;display:flex;align-items:center;gap:8px;}
.section-dot{width:6px;height:6px;border-radius:50%;background:var(--gold);}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:20px;}
.card{background:var(--card);border-radius:20px;padding:32px 24px 28px;text-align:center;border:1px solid var(--border);position:relative;overflow:hidden;transition:transform 0.3s cubic-bezier(0.34,1.56,0.64,1),box-shadow 0.3s ease;}
.card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:var(--accent,linear-gradient(90deg,#1648c8,#5b8dee));border-radius:20px 20px 0 0;}
.card::after{content:'';position:absolute;inset:0;background:linear-gradient(135deg,rgba(255,255,255,0) 0%,rgba(255,255,255,0.5) 50%,rgba(255,255,255,0) 100%);transform:translateX(-100%);transition:transform 0.5s ease;}
.card:hover{transform:translateY(-6px);box-shadow:0 20px 48px rgba(11,25,41,0.12);}
.card:hover::after{transform:translateX(100%);}
.card-icon-wrap{width:64px;height:64px;border-radius:18px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:28px;background:var(--icon-bg,rgba(22,72,200,0.08));border:1px solid var(--icon-border,rgba(22,72,200,0.12));transition:transform 0.3s ease;}
.card:hover .card-icon-wrap{transform:scale(1.08) rotate(-3deg);}
.card h2{font-family:'Cormorant Garamond',serif;font-size:20px;font-weight:700;color:var(--navy);margin-bottom:8px;}
.card p{color:var(--muted);font-size:13px;line-height:1.6;margin-bottom:24px;min-height:40px;}
.btn{display:inline-flex;align-items:center;gap:8px;padding:11px 24px;border-radius:12px;text-decoration:none;font-weight:700;font-size:13px;letter-spacing:0.02em;transition:all 0.2s ease;cursor:pointer;border:none;}
.btn::after{content:'→';font-size:14px;transition:transform 0.2s ease;}
.btn:hover::after{transform:translateX(4px);}
.btn-admin{background:var(--navy);color:#fff;}.btn-admin:hover{background:#1a3a6b;}
.btn-teacher{background:#1648c8;color:#fff;}.btn-teacher:hover{background:#1338a0;}
.btn-student{background:linear-gradient(135deg,var(--gold),var(--gold2));color:var(--navy);}.btn-student:hover{filter:brightness(1.08);}
.btn-attend{background:linear-gradient(135deg,#0f7a6e,#13a896);color:#fff;}.btn-attend:hover{filter:brightness(1.1);}
.card-admin{--accent:linear-gradient(90deg,#0b1929,#1a3a6b);--icon-bg:rgba(11,25,41,0.06);--icon-border:rgba(11,25,41,0.1);}
.card-teacher{--accent:linear-gradient(90deg,#1648c8,#5b8dee);--icon-bg:rgba(22,72,200,0.07);--icon-border:rgba(22,72,200,0.12);}
.card-student{--accent:linear-gradient(90deg,#e9a614,#f5c842);--icon-bg:rgba(233,166,20,0.1);--icon-border:rgba(233,166,20,0.2);}
.card-attend{--accent:linear-gradient(90deg,#0f7a6e,#13a896);--icon-bg:rgba(15,122,110,0.08);--icon-border:rgba(15,122,110,0.18);}

/* ═══════════════════════════ NOTICE TICKER ═══════════════════════════ */
.notice-strip{background:var(--navy);color:rgba(255,255,255,0.7);font-size:12.5px;padding:10px 0;overflow:hidden;white-space:nowrap;position:relative;}
.notice-strip::before{content:'📢 NOTICE';position:absolute;left:0;background:var(--gold);color:var(--navy);font-weight:800;font-size:11px;padding:0 18px;height:100%;display:flex;align-items:center;letter-spacing:0.08em;z-index:2;}
.ticker-wrap{display:inline-block;padding-left:120px;animation:ticker 30s linear infinite;}
@keyframes ticker{0%{transform:translateX(100vw)}100%{transform:translateX(-100%)}}

/* ═══════════════════════════ INFO BAR ═══════════════════════════ */
.info-bar{max-width:1040px;margin:0 auto;padding:0 24px 20px;display:flex;gap:16px;flex-wrap:wrap;}
.info-chip{display:flex;align-items:center;gap:8px;background:var(--card);border:1px solid var(--border);border-radius:30px;padding:8px 16px;font-size:12.5px;color:var(--text);font-weight:500;box-shadow:0 2px 8px rgba(0,0,0,0.04);}
.chip-dot{width:8px;height:8px;border-radius:50%;flex-shrink:0;}
.chip-green{background:#22c55e;animation:pulse-green 2s infinite;}
.chip-blue{background:#3b82f6;}
.chip-amber{background:#f59e0b;}
@keyframes pulse-green{0%,100%{box-shadow:0 0 0 0 rgba(34,197,94,0.5)}50%{box-shadow:0 0 0 5px rgba(34,197,94,0)}}

/* ═══════════════════════════ FOOTER ═══════════════════════════ */
.footer{background:var(--navy);color:rgba(255,255,255,0.35);text-align:center;padding:24px 20px;font-size:12.5px;border-top:1px solid rgba(255,255,255,0.06);}
.footer a{color:var(--gold);text-decoration:none;}

/* ═══════════════════════════ OVERLAY SYSTEM ═══════════════════════════ */
.portal-overlay{display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.6);backdrop-filter:blur(4px);animation:fadeInOverlay 0.25s ease;}
.portal-overlay.open{display:block;}
@keyframes fadeInOverlay{from{opacity:0}to{opacity:1}}
.portal-modal{position:absolute;inset:0;overflow-y:auto;animation:slideUpModal 0.3s cubic-bezier(0.34,1.2,0.64,1);}
@keyframes slideUpModal{from{transform:translateY(30px);opacity:0}to{transform:translateY(0);opacity:1}}
.close-portal-btn{position:fixed;top:16px;right:20px;z-index:10001;background:rgba(255,255,255,0.12);border:1px solid rgba(255,255,255,0.2);color:white;font-size:20px;width:40px;height:40px;border-radius:50%;cursor:pointer;display:none;align-items:center;justify-content:center;transition:background 0.2s;line-height:1;}
.close-portal-btn.open{display:flex;}
.close-portal-btn:hover{background:rgba(255,255,255,0.22);}

/* ═══════════════════════════ ADMIN LOGIN ═══════════════════════════ */
#admin-login-page{min-height:100vh;display:flex;align-items:center;justify-content:center;padding:1.5rem;background:#0a0a0f;position:relative;overflow:hidden;font-family:'DM Sans',sans-serif;}
#admin-login-page::before{content:'';position:absolute;inset:0;background-image:linear-gradient(rgba(123,110,246,0.03) 1px,transparent 1px),linear-gradient(90deg,rgba(123,110,246,0.03) 1px,transparent 1px);background-size:40px 40px;pointer-events:none;}
#admin-login-page::after{content:'';position:absolute;top:-20%;left:50%;transform:translateX(-50%);width:600px;height:400px;background:radial-gradient(ellipse,rgba(123,110,246,0.08) 0%,transparent 70%);pointer-events:none;}
.admin-login-wrapper{width:100%;max-width:420px;position:relative;z-index:1;animation:fadeUp 0.4s cubic-bezier(.22,1,.36,1) both;}
.admin-brand{text-align:center;margin-bottom:2.5rem;}
.admin-brand-icon{display:inline-flex;align-items:center;justify-content:center;width:48px;height:48px;background:rgba(123,110,246,0.18);border:1px solid rgba(123,110,246,0.3);border-radius:14px;margin-bottom:1rem;}
.admin-brand-icon svg{width:22px;height:22px;color:#7B6EF6;}
.admin-brand h1{font-family:'Syne',sans-serif;font-size:1.5rem;font-weight:800;letter-spacing:-0.02em;color:#f0f0f5;}
.admin-brand p{font-size:0.8125rem;color:rgba(240,240,245,0.45);margin-top:0.25rem;letter-spacing:0.08em;text-transform:uppercase;font-weight:500;}
.admin-card{background:#111118;border:1px solid rgba(255,255,255,0.07);border-radius:20px;padding:2rem;position:relative;}
.admin-card::before{content:'';position:absolute;inset:0;border-radius:20px;background:linear-gradient(135deg,rgba(123,110,246,0.04) 0%,transparent 60%);pointer-events:none;}
.admin-session-status{background:rgba(123,110,246,0.08);border:1px solid rgba(123,110,246,0.2);border-radius:8px;padding:0.625rem 0.875rem;font-size:0.8125rem;color:#9488f8;margin-bottom:1.25rem;}
.admin-form-group{margin-bottom:1.125rem;}
.admin-form-group label{display:block;font-size:0.8125rem;font-weight:500;color:rgba(240,240,245,0.45);margin-bottom:0.5rem;letter-spacing:0.01em;}
.admin-input-wrap{position:relative;}
.admin-input-icon{position:absolute;left:0.875rem;top:50%;transform:translateY(-50%);color:rgba(240,240,245,0.45);pointer-events:none;display:flex;}
.admin-input-icon svg{width:15px;height:15px;}
.admin-card input[type="email"],.admin-card input[type="password"],.admin-card input[type="text"]{width:100%;height:44px;background:#18181f;border:1px solid rgba(255,255,255,0.07);border-radius:8px;padding:0 0.875rem 0 2.625rem;font-family:'DM Sans',sans-serif;font-size:0.9rem;color:#f0f0f5;outline:none;transition:border-color 0.15s,box-shadow 0.15s;}
.admin-card input::placeholder{color:rgba(240,240,245,0.2);}
.admin-card input:hover{border-color:rgba(255,255,255,0.14);}
.admin-card input:focus{border-color:rgba(123,110,246,0.5);box-shadow:0 0 0 3px rgba(123,110,246,0.1);}
.admin-toggle-pw{position:absolute;right:0.875rem;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:rgba(240,240,245,0.45);padding:2px;display:flex;transition:color 0.15s;}
.admin-toggle-pw:hover{color:#f0f0f5;}
.admin-toggle-pw svg{width:15px;height:15px;}
.admin-error-msg{font-size:0.75rem;color:#f87171;margin-top:0.375rem;}
.admin-form-footer{display:flex;align-items:center;justify-content:space-between;margin-bottom:1.5rem;margin-top:0.25rem;}
.admin-remember-label{display:flex;align-items:center;gap:0.5rem;cursor:pointer;margin:0;}
.admin-remember-label input[type="checkbox"]{width:15px;height:15px;accent-color:#7B6EF6;cursor:pointer;}
.admin-remember-label span{font-size:0.8125rem;color:rgba(240,240,245,0.45);}
.admin-btn-login{width:100%;height:46px;border:none;border-radius:8px;background:#7B6EF6;font-family:'DM Sans',sans-serif;font-size:0.9rem;font-weight:600;color:#fff;cursor:pointer;letter-spacing:0.01em;transition:background 0.15s,transform 0.1s,box-shadow 0.15s;position:relative;overflow:hidden;}
.admin-btn-login:hover{background:#9488f8;box-shadow:0 4px 20px rgba(123,110,246,0.35);}
.admin-btn-login:active{transform:scale(0.985);}
.admin-btn-login::after{content:'';position:absolute;inset:0;background:linear-gradient(135deg,rgba(255,255,255,0.1) 0%,transparent 60%);pointer-events:none;}
.admin-card-foot{margin-top:1.5rem;padding-top:1.25rem;border-top:1px solid rgba(255,255,255,0.07);text-align:center;}
.admin-card-foot p{font-size:0.75rem;color:rgba(240,240,245,0.45);}
@keyframes fadeUp{from{opacity:0;transform:translateY(16px)}to{opacity:1;transform:translateY(0)}}

/* ═══════════════════════════ TEACHER LOGIN ═══════════════════════════ */
#teacher-login-page{min-height:100vh;display:flex;justify-content:center;align-items:center;font-family:'DM Sans',sans-serif;overflow:hidden;background:linear-gradient(270deg,#0f0c29,#302b63,#24243e,#0a1f5c);background-size:400% 400%;animation:teacherBgShift 12s ease infinite;position:relative;}
@keyframes teacherBgShift{0%{background-position:0% 50%}50%{background-position:100% 50%}100%{background-position:0% 50%}}
#teacher-login-page::before{content:'';position:absolute;inset:0;background:repeating-linear-gradient(45deg,transparent,transparent 30px,rgba(255,255,255,0.018) 30px,rgba(255,255,255,0.018) 31px);pointer-events:none;}
.teacher-login-card{width:420px;max-width:100%;padding:40px 36px 32px;border-radius:24px;background:rgba(255,255,255,0.08);backdrop-filter:blur(22px);-webkit-backdrop-filter:blur(22px);border:1px solid rgba(255,255,255,0.18);box-shadow:0 24px 64px rgba(0,0,0,0.5);text-align:center;position:relative;z-index:1;animation:teacherCardIn 0.6s cubic-bezier(.34,1.56,.64,1) both;}
@keyframes teacherCardIn{from{opacity:0;transform:scale(0.9) translateY(20px)}to{opacity:1;transform:scale(1) translateY(0)}}
.teacher-school-logo{width:78px;height:78px;border-radius:50%;display:block;margin:0 auto 14px;border:3px solid rgba(255,255,255,0.2);}
.teacher-school-badge{display:inline-flex;align-items:center;gap:6px;background:rgba(211,247,5,0.12);border:1px solid rgba(211,247,5,0.3);color:#d3f705;font-size:10px;font-weight:600;padding:5px 13px;border-radius:20px;letter-spacing:0.08em;text-transform:uppercase;margin-bottom:16px;}
.teacher-portal-title{font-family:'Playfair Display',serif;font-size:26px;font-weight:900;color:#fff;margin-bottom:5px;}
.teacher-portal-sub{font-size:13px;color:rgba(255,255,255,0.55);margin-bottom:28px;}
.teacher-field-wrap{position:relative;margin-bottom:14px;text-align:left;}
.teacher-field-wrap input{width:100%;height:54px;border:1px solid rgba(255,255,255,0.16);border-radius:14px;padding:20px 40px 6px 16px;background:rgba(255,255,255,0.07);color:#fff;font-size:14px;font-family:'DM Sans',sans-serif;outline:none;transition:border-color 0.2s;}
.teacher-field-wrap input:focus{border-color:rgba(211,247,5,0.55);background:rgba(255,255,255,0.1);}
.teacher-field-wrap label{position:absolute;left:16px;top:50%;transform:translateY(-50%);font-size:13px;color:rgba(255,255,255,0.45);pointer-events:none;transition:all 0.2s;font-family:'DM Sans',sans-serif;}
.teacher-field-wrap input:focus~label,.teacher-field-wrap input:not(:placeholder-shown)~label{top:13px;transform:translateY(0);font-size:10px;color:rgba(211,247,5,0.85);letter-spacing:0.08em;text-transform:uppercase;}
.teacher-eye-toggle{position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:rgba(255,255,255,0.35);cursor:pointer;padding:6px;font-size:16px;line-height:1;transition:color 0.2s;}
.teacher-eye-toggle:hover{color:rgba(255,255,255,0.7);}
.teacher-alert-error{background:rgba(220,53,69,0.2);border:1px solid rgba(220,53,69,0.4);color:#ffb3bb;border-radius:12px;padding:10px 14px;font-size:13px;text-align:left;margin-bottom:16px;}
.teacher-btn-login{width:100%;height:50px;border:none;border-radius:14px;background:linear-gradient(135deg,#1648c8,#6d28d9);color:#fff;font-size:15px;font-weight:600;font-family:'DM Sans',sans-serif;cursor:pointer;margin-top:8px;letter-spacing:0.02em;transition:opacity 0.2s,transform 0.15s;display:flex;align-items:center;justify-content:center;gap:8px;}
.teacher-btn-login:hover{opacity:0.9;transform:translateY(-1px);}
.teacher-btn-login:active{transform:scale(0.98);}
.teacher-divider{display:flex;align-items:center;gap:10px;margin:20px 0 14px;}
.teacher-divider span{font-size:11px;color:rgba(255,255,255,0.22);white-space:nowrap;}
.teacher-divider::before,.teacher-divider::after{content:'';flex:1;height:1px;background:rgba(255,255,255,0.08);}
.teacher-footer-text{font-size:11px;color:rgba(255,255,255,0.25);}

/* ═══════════════════════════ RESPONSIVE ═══════════════════════════ */
@media(max-width:640px){
    .header{padding:0 16px;}
    .school-name{font-size:14px;}
    .live-time{display:none;}
    .section-wrap{padding:32px 16px 48px;}
}
</style>
</head>
<body>

<!-- NOTICE TICKER -->
<div class="notice-strip">
    <div class="ticker-wrap">
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        Session 2083 BS is now active &nbsp;·&nbsp;
        New admission forms available at /admission &nbsp;·&nbsp;
        Annual results will be published on the Student Portal &nbsp;·&nbsp;
        Technical stream registration open &nbsp;·&nbsp;
        Contact admin for login credentials
    </div>
</div>

<!-- HEADER -->
<div class="header">
    <div class="logo-area">
        <div class="logo-wrap">
            <img src="https://scontent.fbwa3-1.fna.fbcdn.net/v/t39.30808-6/382739024_122093878028065107_4670015633976527_n.jpg?stp=dst-jpg_tt6&cstp=mx798x799&ctp=s798x799&_nc_cat=105&ccb=1-7&_nc_sid=6ee11a&_nc_eui2=AeGj3mFIbjWakW8cE4e8hOTDzXg3TTkHcLzNeDdNOQdwvJQNmxj-z15HURaCV-uFIcqDG1zNsNahFJt626kX1DRC&_nc_ohc=EucBv1iQ2scQ7kNvwEW2tLZ&_nc_oc=Adqed59uXiQSM-CLKrpzJtIq4pcjcW7lfcgAaWysdnlzyxdfGuP0UAgSDHT8Mylg-_w&_nc_zt=23&_nc_ht=scontent.fbwa3-1.fna&_nc_gid=GmIh7s6JOWPFm46BvzKM1Q&_nc_ss=7b2a8&oh=00_Af_dlo9JcI4nTMCFxMc_U4k_wD4FfaMtiPYI-0MKjDv25w&oe=6A2BF25D" class="logo" alt="School Logo">
        </div>
        <div class="school-info">
            <div class="school-name">Shree Saraswati Secondary School</div>
            <div class="school-sub">Damak, Jhapa &nbsp;·&nbsp; Est. 2024 BS</div>
        </div>
    </div>
    <div class="header-right">
        <div class="live-time" id="clock">--:--:--</div>
        <div class="sims-badge">SIMS Portal</div>
    </div>
</div>

<!-- HERO -->
<div class="hero">
    <div class="hero-bg"></div>
    <svg class="hero-wave" viewBox="0 0 1440 60" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M0,30 C360,60 1080,0 1440,30 L1440,60 L0,60 Z" fill="#f4f6f9"/>
    </svg>
    <div class="hero-content">
        <div class="hero-eyebrow">🏛 Smart Information Management System</div>
        <h1 class="hero-title">Welcome to the<br><span>SIMS Portal</span></h1>
        <p class="hero-desc">Manage academics, results and school operations<br>— all in one unified platform.</p>
        <div class="hero-stats">
            <div class="stat-item"><div class="stat-num">800+</div><div class="stat-lbl">Students</div></div>
            <div class="stat-item"><div class="stat-num">37+</div><div class="stat-lbl">Teachers</div></div>
            <div class="stat-item"><div class="stat-num">2083</div><div class="stat-lbl">BS Session</div></div>
            <div class="stat-item"><div class="stat-num">3</div><div class="stat-lbl">Portals</div></div>
        </div>
    </div>
</div>

<!-- INFO BAR -->
<div class="info-bar">
    <div class="info-chip"><span class="chip-dot chip-green"></span> System Online</div>
    <div class="info-chip"><span class="chip-dot chip-blue"></span> Session 2083 BS Active</div>
    <div class="info-chip"><span class="chip-dot chip-amber"></span> Admission Open</div>
    <div class="info-chip">📅 <span id="today-date">Loading...</span></div>
</div>

<!-- PORTAL CARDS -->
<div class="section-wrap">
    <div class="section-header">
        <div class="section-line"></div>
        <div class="section-label"><span class="section-dot"></span> Portal Access</div>
        <div class="section-line"></div>
    </div>
    <div class="grid">

        <div class="card card-admin">
            <div class="card-icon-wrap">👨‍💼</div>
            <h2>Admin Portal</h2>
            <p>Manage users, teachers, students, notices, and the full school system.</p>
            <button onclick="openPortal('admin')" class="btn btn-admin">Enter Admin</button>
        </div>

        <div class="card card-teacher">
            <div class="card-icon-wrap">👨‍🏫</div>
            <h2>Teacher Portal</h2>
            <p>Upload homework, manage results, and handle academic records.</p>
            <button onclick="openPortal('teacher')" class="btn btn-teacher">Enter Teacher</button>
        </div>

        <div class="card card-student">
            <div class="card-icon-wrap">👨‍🎓</div>
            <h2>Student Portal</h2>
            <p>View homework, results, notices, and academic updates.</p>
            <a href="/student/dashboard" class="btn btn-student">Enter Student</a>
        </div>

        <div class="card card-attend">
            <div class="card-icon-wrap">📅</div>
            <h2>Attendance</h2>
            <p>Manage daily attendance and view monthly reports.</p>
            <a href="{{ route('sims.portal') }}" class="btn btn-attend">Enter Portal</a>
        </div>

    </div>
</div>

<!-- FOOTER -->
<div class="footer">
    © {{ date('Y') }} Shree Saraswati Secondary School, Damak &nbsp;|&nbsp; SIMS System &nbsp;·&nbsp;
    <a href="/contact">Contact</a> &nbsp;·&nbsp; <a href="/about">About</a>
</div>

<!-- CLOSE BUTTON -->
<button id="close-portal-btn" class="close-portal-btn" onclick="closeAllPortals()" title="Close">✕</button>

<!-- ═══════════════════ ADMIN OVERLAY ═══════════════════ -->
<div id="admin-overlay" class="portal-overlay">
    <div class="portal-modal">
        <div id="admin-login-page">
            <div class="admin-login-wrapper">
                <div class="admin-brand">
                    <div class="admin-brand-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h1>Admin Panel</h1>
                    <p>Secure access only</p>
                </div>
                <div class="admin-card">
                    @if(session('status'))
                        <div class="admin-session-status">{{ session('status') }}</div>
                    @endif
                    <form method="POST" action="{{ route('admin.login.submit') }}">
                        @csrf
                        <div class="admin-form-group">
                            <label for="admin_email">Email address</label>
                            <div class="admin-input-wrap">
                                <span class="admin-input-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                                    </svg>
                                </span>
                                <input id="admin_email" type="email" name="email" value="{{ old('email') }}" placeholder="admin@example.com" required autofocus autocomplete="username"/>
                            </div>
                            @error('email')<p class="admin-error-msg">{{ $message }}</p>@enderror
                        </div>
                        <div class="admin-form-group">
                            <label for="admin_password">Password</label>
                            <div class="admin-input-wrap">
                                <span class="admin-input-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                                    </svg>
                                </span>
                                <input id="admin_password" type="password" name="password" placeholder="••••••••" required autocomplete="current-password"/>
                                <button type="button" class="admin-toggle-pw" onclick="toggleAdminPassword()">
                                    <svg id="admin-eye-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </button>
                            </div>
                            @error('password')<p class="admin-error-msg">{{ $message }}</p>@enderror
                        </div>
                        <div class="admin-form-footer">
                            <label class="admin-remember-label">
                                <input type="checkbox" name="remember" id="admin_remember_me">
                                <span>Remember me</span>
                            </label>
                        </div>
                        <button type="submit" class="admin-btn-login">Sign in to dashboard</button>
                    </form>
                    <div class="admin-card-foot"><p>Protected area — authorised personnel only</p></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ═══════════════════ TEACHER OVERLAY ═══════════════════ -->
<div id="teacher-overlay" class="portal-overlay">
    <div class="portal-modal">
        <div id="teacher-login-page">
            <div class="teacher-login-card">
                <img src="https://scontent.fbwa3-1.fna.fbcdn.net/v/t39.30808-6/382739024_122093878028065107_4670015633976527_n.jpg?stp=dst-jpg_tt6&cstp=mx798x799&ctp=s798x799&_nc_cat=105&ccb=1-7&_nc_sid=6ee11a&_nc_eui2=AeGj3mFIbjWakW8cE4e8hOTDzXg3TTkHcLzNeDdNOQdwvJQNmxj-z15HURaCV-uFIcqDG1zNsNahFJt626kX1DRC&_nc_ohc=EucBv1iQ2scQ7kNvwEW2tLZ&_nc_oc=Adqed59uXiQSM-CLKrpzJtIq4pcjcW7lfcgAaWysdnlzyxdfGuP0UAgSDHT8Mylg-_w&_nc_zt=23&_nc_ht=scontent.fbwa3-1.fna&_nc_gid=GmIh7s6JOWPFm46BvzKM1Q&_nc_ss=7b2a8&oh=00_Af_dlo9JcI4nTMCFxMc_U4k_wD4FfaMtiPYI-0MKjDv25w&oe=6A2BF25D"
                     class="teacher-school-logo" alt="School Logo" onerror="this.style.display='none'">
                <div class="teacher-school-badge">🏛 Shree Saraswati Secondary School</div>
                <div class="teacher-portal-title">Teacher Portal</div>
                <div class="teacher-portal-sub">Sign in to access your dashboard</div>
                @if($errors->any())
                    <div class="teacher-alert-error">{{ $errors->first() }}</div>
                @endif
                <form method="POST" action="{{ route('teacher.login.submit') }}">
                    @csrf
                    <div class="teacher-field-wrap">
                        <input type="email" id="teacher_email" name="email" value="{{ old('email') }}" placeholder=" " autocomplete="email" required>
                        <label for="teacher_email">Email address</label>
                    </div>
                    <div class="teacher-field-wrap">
                        <input type="password" id="teacher_password" name="password" placeholder=" " autocomplete="current-password" required>
                        <label for="teacher_password">Password</label>
                        <button type="button" class="teacher-eye-toggle" onclick="toggleTeacherPassword()">👁</button>
                    </div>
                    <button type="submit" class="teacher-btn-login">🔐 Sign In</button>
                </form>
                <div class="teacher-divider"><span>Damak-9, Jhapa · Session 2083</span></div>
                <div class="teacher-footer-text">Saraswati Secondary School © {{ date('Y') }}</div>
            </div>
        </div>
    </div>
</div>

<!-- ═══════════════════════════════════════════════
     JAVASCRIPT
═══════════════════════════════════════════════ -->
<script>
/* ── Clock ── */
function updateClock() {
    var n = new Date();
    document.getElementById('clock').textContent = [n.getHours(), n.getMinutes(), n.getSeconds()]
        .map(function (x) { return String(x).padStart(2, '0'); }).join(':');
}
updateClock();
setInterval(updateClock, 1000);

document.getElementById('today-date').textContent = new Date().toLocaleDateString('en-NP', {
    weekday: 'short', year: 'numeric', month: 'short', day: 'numeric'
});

/* ── Portal overlay ── */
function openPortal(type) {
    closeAllPortals(false);
    var el = document.getElementById(type + '-overlay');
    if (!el) return;
    el.classList.add('open');
    document.getElementById('close-portal-btn').classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeAllPortals(restoreScroll) {
    if (restoreScroll === undefined) restoreScroll = true;
    ['admin', 'teacher'].forEach(function (t) {
        var el = document.getElementById(t + '-overlay');
        if (el) el.classList.remove('open');
    });
    document.getElementById('close-portal-btn').classList.remove('open');
    if (restoreScroll) document.body.style.overflow = '';
}

document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeAllPortals();
});

/* ── Password toggles ── */
function toggleAdminPassword() {
    var input = document.getElementById('admin_password');
    var icon  = document.getElementById('admin-eye-icon');
    var show  = input.type === 'password';
    input.type = show ? 'text' : 'password';
    icon.innerHTML = show
        ? '<path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>'
        : '<path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>';
}

function toggleTeacherPassword() {
    var input = document.getElementById('teacher_password');
    var btn   = document.querySelector('.teacher-eye-toggle');
    if (input.type === 'password') { input.type = 'text';     btn.textContent = '🙈'; }
    else                           { input.type = 'password'; btn.textContent = '👁'; }
}

/* ── Auto-open teacher overlay on validation error ── */
@if($errors->has('email') || $errors->has('password'))
    window.addEventListener('DOMContentLoaded', function () { openPortal('teacher'); });
@endif
</script>

</body>
</html>
