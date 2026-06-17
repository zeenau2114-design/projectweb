<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DriveEase - Platform Rental Mobil Terpercaya</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }

        :root {
            --navy:    #0B1F3A;
            --navy-mid:#122a50;
            --blue:    #1A56DB;
            --blue-lt: #3B82F6;
            --gold:    #F59E0B;
            --gold-lt: #FCD34D;
            --offwhite:#F8FAFC;
            --gray-100:#F1F5F9;
            --gray-300:#CBD5E1;
            --gray-500:#64748B;
            --gray-700:#334155;
            --white:   #FFFFFF;
            --radius:  12px;
            --radius-lg: 20px;
            --shadow:  0 4px 24px rgba(11,31,58,0.10);
            --shadow-lg: 0 12px 48px rgba(11,31,58,0.16);
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: var(--offwhite);
            color: var(--gray-700);
            font-size: 16px;
            line-height: 1.7;
        }

        /* ── NAV ── */
        nav {
            background: var(--white);
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 999;
            border-bottom: 1px solid var(--gray-300);
        }
        .nav-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
            height: 68px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .nav-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }
        .nav-logo-icon {
            width: 38px; height: 38px;
            background: var(--navy);
            border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
        }
        .nav-logo-icon i { color: var(--gold); font-size: 18px; }
        .nav-logo span { font-size: 20px; font-weight: 700; color: var(--navy); letter-spacing: -0.3px; }
        .nav-logo span em { color: var(--blue); font-style: normal; }
        .nav-links {
            display: flex;
            gap: 32px;
            list-style: none;
        }
        .nav-links a {
            text-decoration: none;
            font-size: 15px;
            color: var(--gray-700);
            font-weight: 500;
            transition: color 0.2s;
        }
        .nav-links a:hover { color: var(--blue); }
        .nav-cta { display: flex; gap: 10px; }
        .btn-outline {
            padding: 8px 20px;
            border: 1.5px solid var(--blue);
            color: var(--blue);
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.2s, color 0.2s;
            background: transparent;
            cursor: pointer;
        }
        .btn-outline:hover { background: var(--blue); color: var(--white); }
        .btn-primary {
            padding: 8px 20px;
            background: var(--blue);
            color: var(--white);
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-primary:hover { background: #1445b7; }

        /* ── HERO ── */
        #hero {
            background: var(--navy);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 120px 24px 80px;
            position: relative;
            overflow: hidden;
        }
        #hero::before {
            content: '';
            position: absolute;
            top: -80px; right: -120px;
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(26,86,219,0.18) 0%, transparent 70%);
            pointer-events: none;
        }
        #hero::after {
            content: '';
            position: absolute;
            bottom: -60px; left: -80px;
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(245,158,11,0.10) 0%, transparent 70%);
            pointer-events: none;
        }
        .hero-inner {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 64px;
            align-items: center;
            position: relative;
            z-index: 1;
        }
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(245,158,11,0.15);
            border: 1px solid rgba(245,158,11,0.35);
            color: var(--gold-lt);
            font-size: 13px;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 999px;
            margin-bottom: 24px;
            letter-spacing: 0.3px;
        }
        .hero-badge i { font-size: 12px; }
        .hero-title {
            font-size: 52px;
            font-weight: 800;
            color: var(--white);
            line-height: 1.13;
            letter-spacing: -1px;
            margin-bottom: 20px;
        }
        .hero-title span { color: var(--gold); }
        .hero-subtitle {
            font-size: 17px;
            color: rgba(255,255,255,0.65);
            margin-bottom: 36px;
            max-width: 480px;
            line-height: 1.75;
        }
        .hero-actions { display: flex; gap: 14px; flex-wrap: wrap; }
        .hero-btn-main {
            padding: 14px 30px;
            background: var(--gold);
            color: var(--navy);
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: background 0.2s, transform 0.15s;
        }
        .hero-btn-main:hover { background: var(--gold-lt); transform: translateY(-1px); }
        .hero-btn-sec {
            padding: 14px 30px;
            border: 1.5px solid rgba(255,255,255,0.3);
            color: var(--white);
            background: transparent;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: border-color 0.2s, background 0.2s;
        }
        .hero-btn-sec:hover { border-color: rgba(255,255,255,0.7); background: rgba(255,255,255,0.06); }
        .hero-stats {
            display: flex;
            gap: 32px;
            margin-top: 48px;
            padding-top: 32px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }
        .hero-stat-num {
            font-size: 26px;
            font-weight: 800;
            color: var(--white);
            letter-spacing: -0.5px;
        }
        .hero-stat-label { font-size: 13px; color: rgba(255,255,255,0.5); margin-top: 2px; }

        /* Hero Right: Car Visual */
        .hero-visual {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 20px;
        }
        .hero-car-card {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: var(--radius-lg);
            padding: 28px;
            width: 100%;
            max-width: 380px;
        }
        .car-icon-big {
            font-size: 80px;
            color: var(--blue-lt);
            text-align: center;
            margin-bottom: 16px;
            display: block;
        }
        .car-card-name {
            font-size: 18px;
            font-weight: 700;
            color: var(--white);
            text-align: center;
            margin-bottom: 4px;
        }
        .car-card-sub { font-size: 13px; color: rgba(255,255,255,0.5); text-align: center; margin-bottom: 18px; }
        .car-specs {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        .car-spec-item {
            background: rgba(255,255,255,0.06);
            border-radius: 8px;
            padding: 10px 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .car-spec-item i { color: var(--gold); font-size: 14px; }
        .car-spec-item span { font-size: 13px; color: rgba(255,255,255,0.75); }
        .hero-price-tag {
            background: var(--gold);
            color: var(--navy);
            border-radius: var(--radius);
            padding: 14px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            max-width: 380px;
        }
        .price-label { font-size: 13px; font-weight: 600; }
        .price-value { font-size: 22px; font-weight: 800; }

        /* ── BOOKING BAR ── */
        #booking-bar {
            background: var(--white);
            padding: 0 24px;
            position: relative;
            z-index: 10;
            box-shadow: var(--shadow-lg);
        }
        .booking-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 28px 0;
        }
        .booking-form {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr 1fr auto;
            gap: 14px;
            align-items: end;
        }
        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--gray-500);
            margin-bottom: 8px;
        }
        .form-group input, .form-group select {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid var(--gray-300);
            border-radius: 8px;
            font-size: 14px;
            color: var(--gray-700);
            background: var(--offwhite);
            outline: none;
            transition: border-color 0.2s;
            font-family: inherit;
        }
        .form-group input:focus, .form-group select:focus { border-color: var(--blue); }
        .booking-submit {
            padding: 12px 28px;
            background: var(--blue);
            color: var(--white);
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
            transition: background 0.2s;
            font-family: inherit;
        }
        .booking-submit:hover { background: #1445b7; }

        /* ── SECTION BASE ── */
        section { padding: 96px 24px; }
        .section-inner { max-width: 1200px; margin: 0 auto; }
        .section-eyebrow {
            display: inline-block;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: var(--blue);
            margin-bottom: 12px;
        }
        .section-title {
            font-size: 38px;
            font-weight: 800;
            color: var(--navy);
            line-height: 1.2;
            letter-spacing: -0.5px;
            margin-bottom: 16px;
        }
        .section-sub {
            font-size: 17px;
            color: var(--gray-500);
            max-width: 560px;
            line-height: 1.7;
        }
        .section-header { margin-bottom: 56px; }
        .section-header.centered { text-align: center; }
        .section-header.centered .section-sub { margin: 0 auto; }

        /* ── ABOUT ── */
        #about { background: var(--white); }
        .about-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 72px;
            align-items: center;
        }
        .about-check-list { list-style: none; margin-top: 28px; display: flex; flex-direction: column; gap: 14px; }
        .about-check-list li {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 15px;
            color: var(--gray-700);
        }
        .check-icon {
            width: 26px; height: 26px;
            background: #DBEAFE;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .check-icon i { color: var(--blue); font-size: 11px; }
        .about-visual {
            background: linear-gradient(135deg, var(--navy) 0%, var(--navy-mid) 100%);
            border-radius: var(--radius-lg);
            padding: 48px 40px;
            color: var(--white);
        }
        .about-visual-icon { font-size: 56px; color: var(--gold); margin-bottom: 20px; }
        .about-visual h3 { font-size: 22px; font-weight: 700; margin-bottom: 12px; }
        .about-visual p { font-size: 15px; color: rgba(255,255,255,0.65); line-height: 1.7; margin-bottom: 28px; }
        .about-stats-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .about-stat-box {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 10px;
            padding: 16px;
            text-align: center;
        }
        .about-stat-box .num { font-size: 28px; font-weight: 800; color: var(--gold); }
        .about-stat-box .lbl { font-size: 12px; color: rgba(255,255,255,0.55); margin-top: 2px; }

        /* ── ARMADA UNGGULAN ── */
        #armada { background: var(--offwhite); }
        .car-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }
        .car-card {
            background: var(--white);
            border-radius: var(--radius-lg);
            border: 1px solid var(--gray-300);
            overflow: hidden;
            transition: transform 0.25s, box-shadow 0.25s;
        }
        .car-card:hover { transform: translateY(-6px); box-shadow: var(--shadow-lg); }
        .car-card-img {
            background: linear-gradient(135deg, #EFF6FF 0%, #DBEAFE 100%);
            padding: 32px;
            text-align: center;
            position: relative;
        }
        .car-card-img i { font-size: 72px; color: var(--blue-lt); }
        .car-badge {
            position: absolute;
            top: 14px; right: 14px;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 999px;
        }
        .badge-popular { background: var(--gold); color: var(--navy); }
        .badge-new { background: #D1FAE5; color: #065F46; }
        .badge-premium { background: var(--navy); color: var(--white); }
        .car-card-body { padding: 22px 24px; }
        .car-card-body h3 { font-size: 18px; font-weight: 700; color: var(--navy); margin-bottom: 4px; }
        .car-type { font-size: 13px; color: var(--gray-500); margin-bottom: 16px; }
        .car-features {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }
        .car-feature-tag {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 12px;
            color: var(--gray-700);
            background: var(--gray-100);
            padding: 5px 10px;
            border-radius: 6px;
        }
        .car-feature-tag i { color: var(--blue); font-size: 11px; }
        .car-card-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-top: 1px solid var(--gray-100);
            padding-top: 18px;
        }
        .car-price .per { font-size: 12px; color: var(--gray-500); }
        .car-price .amount { font-size: 20px; font-weight: 800; color: var(--navy); }
        .car-price .amount span { font-size: 12px; font-weight: 500; color: var(--gray-500); }
        .btn-sewa {
            padding: 9px 18px;
            background: var(--blue);
            color: var(--white);
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-sewa:hover { background: #1445b7; }

        /* ── FEATURES ── */
        #features { background: var(--white); }
        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }
        .feature-card {
            background: var(--offwhite);
            border: 1px solid var(--gray-300);
            border-radius: var(--radius-lg);
            padding: 32px 28px;
            transition: transform 0.25s, box-shadow 0.25s;
        }
        .feature-card:hover { transform: translateY(-4px); box-shadow: var(--shadow); }
        .feature-icon-wrap {
            width: 52px; height: 52px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 20px;
            font-size: 22px;
        }
        .ic-blue { background: #DBEAFE; color: var(--blue); }
        .ic-gold { background: #FEF3C7; color: #B45309; }
        .ic-green { background: #D1FAE5; color: #065F46; }
        .ic-navy { background: #E0E7FF; color: #3730A3; }
        .ic-red  { background: #FEE2E2; color: #991B1B; }
        .ic-teal { background: #CCFBF1; color: #0F766E; }
        .feature-card h3 { font-size: 17px; font-weight: 700; color: var(--navy); margin-bottom: 10px; }
        .feature-card p { font-size: 14px; color: var(--gray-500); line-height: 1.7; }

        /* ── HOW IT WORKS ── */
        #howitworks { background: var(--navy); }
        #howitworks .section-eyebrow { color: var(--gold-lt); }
        #howitworks .section-title { color: var(--white); }
        #howitworks .section-sub { color: rgba(255,255,255,0.55); }
        .steps-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
            position: relative;
        }
        .steps-grid::before {
            content: '';
            position: absolute;
            top: 36px;
            left: calc(12.5% + 20px);
            right: calc(12.5% + 20px);
            height: 1px;
            background: rgba(255,255,255,0.12);
            z-index: 0;
        }
        .step-card {
            text-align: center;
            position: relative;
            z-index: 1;
        }
        .step-num {
            width: 56px; height: 56px;
            background: var(--blue);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px;
            font-weight: 800;
            color: var(--white);
            margin: 0 auto 20px;
            border: 3px solid rgba(255,255,255,0.15);
        }
        .step-card.active .step-num { background: var(--gold); color: var(--navy); }
        .step-card h3 { font-size: 16px; font-weight: 700; color: var(--white); margin-bottom: 8px; }
        .step-card p { font-size: 13px; color: rgba(255,255,255,0.5); line-height: 1.65; }

        /* ── TESTIMONIALS ── */
        #testimonials { background: var(--offwhite); }
        .testi-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }
        .testi-card {
            background: var(--white);
            border: 1px solid var(--gray-300);
            border-radius: var(--radius-lg);
            padding: 28px;
        }
        .stars { color: var(--gold); font-size: 14px; letter-spacing: 2px; margin-bottom: 16px; }
        .testi-text { font-size: 14px; color: var(--gray-700); line-height: 1.75; margin-bottom: 20px; font-style: italic; }
        .testi-footer { display: flex; align-items: center; gap: 12px; }
        .testi-avatar {
            width: 44px; height: 44px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px;
            font-weight: 700;
            color: var(--white);
            flex-shrink: 0;
        }
        .av-blue { background: var(--blue); }
        .av-navy { background: var(--navy); }
        .av-gold { background: var(--gold); }
        .testi-name { font-size: 14px; font-weight: 700; color: var(--navy); }
        .testi-role { font-size: 12px; color: var(--gray-500); }

        /* ── FAQ ── */
        #faq { background: var(--white); }
        .faq-wrap { max-width: 720px; margin: 0 auto; }
        .faq-item {
            border: 1px solid var(--gray-300);
            border-radius: var(--radius);
            margin-bottom: 12px;
            overflow: hidden;
            background: var(--white);
        }
        .faq-item summary {
            list-style: none;
            padding: 20px 24px;
            font-size: 15px;
            font-weight: 600;
            color: var(--navy);
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: background 0.2s;
        }
        .faq-item summary:hover { background: var(--gray-100); }
        .faq-item summary i { color: var(--blue); font-size: 13px; transition: transform 0.25s; }
        .faq-item[open] summary i { transform: rotate(180deg); }
        .faq-item p {
            padding: 0 24px 20px;
            font-size: 14px;
            color: var(--gray-500);
            line-height: 1.75;
            border-top: 1px solid var(--gray-100);
            padding-top: 16px;
        }

        /* ── CONTACT ── */
        #contact { background: var(--offwhite); }
        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1.4fr;
            gap: 64px;
        }
        .contact-info-list { display: flex; flex-direction: column; gap: 24px; margin-top: 8px; }
        .contact-info-item { display: flex; gap: 14px; align-items: flex-start; }
        .contact-icon {
            width: 42px; height: 42px;
            background: #DBEAFE;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            color: var(--blue);
            font-size: 16px;
            flex-shrink: 0;
        }
        .contact-info-item .label { font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.7px; color: var(--gray-500); margin-bottom: 4px; }
        .contact-info-item .value { font-size: 15px; color: var(--navy); font-weight: 500; }
        .contact-form-card {
            background: var(--white);
            border-radius: var(--radius-lg);
            border: 1px solid var(--gray-300);
            padding: 36px;
        }
        .contact-form-card h3 { font-size: 20px; font-weight: 700; color: var(--navy); margin-bottom: 24px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .cf-group { margin-bottom: 16px; }
        .cf-group label { display: block; font-size: 13px; font-weight: 600; color: var(--gray-700); margin-bottom: 6px; }
        .cf-group input, .cf-group select, .cf-group textarea {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid var(--gray-300);
            border-radius: 8px;
            font-size: 14px;
            color: var(--gray-700);
            background: var(--offwhite);
            outline: none;
            font-family: inherit;
            transition: border-color 0.2s;
        }
        .cf-group input:focus, .cf-group select:focus, .cf-group textarea:focus { border-color: var(--blue); background: var(--white); }
        .cf-group textarea { resize: vertical; min-height: 110px; }
        .btn-kirim {
            width: 100%;
            padding: 13px;
            background: var(--blue);
            color: var(--white);
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            font-family: inherit;
            transition: background 0.2s;
        }
        .btn-kirim:hover { background: #1445b7; }

        /* ── FOOTER ── */
        footer {
            background: var(--navy);
            color: var(--white);
            padding: 64px 24px 32px;
        }
        .footer-inner { max-width: 1200px; margin: 0 auto; }
        .footer-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr 1fr;
            gap: 48px;
            margin-bottom: 48px;
        }
        .footer-brand h4 {
            font-size: 20px;
            font-weight: 800;
            margin-bottom: 12px;
            letter-spacing: -0.3px;
        }
        .footer-brand h4 em { color: var(--gold); font-style: normal; }
        .footer-brand p { font-size: 14px; color: rgba(255,255,255,0.5); line-height: 1.75; }
        footer h5 { font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; color: rgba(255,255,255,0.45); margin-bottom: 16px; }
        footer ul { list-style: none; display: flex; flex-direction: column; gap: 10px; }
        footer ul a { text-decoration: none; font-size: 14px; color: rgba(255,255,255,0.65); transition: color 0.2s; }
        footer ul a:hover { color: var(--white); }
        .footer-social { display: flex; gap: 10px; }
        .social-icon {
            width: 36px; height: 36px;
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            color: rgba(255,255,255,0.6);
            font-size: 15px;
            text-decoration: none;
            transition: border-color 0.2s, color 0.2s, background 0.2s;
        }
        .social-icon:hover { border-color: var(--gold); color: var(--gold); background: rgba(245,158,11,0.1); }
        .footer-divider { border: none; border-top: 1px solid rgba(255,255,255,0.1); margin-bottom: 28px; }
        .footer-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
            color: rgba(255,255,255,0.4);
        }
        .footer-bottom a { color: rgba(255,255,255,0.4); text-decoration: none; }
        .footer-bottom a:hover { color: rgba(255,255,255,0.7); }

        /* ── RESPONSIVE ── */
        @media (max-width: 900px) {
            .hero-inner, .about-grid, .contact-grid { grid-template-columns: 1fr; }
            .hero-title { font-size: 36px; }
            .hero-visual { display: none; }
            .hero-stats { flex-wrap: wrap; gap: 20px; }
            .car-grid, .features-grid, .testi-grid { grid-template-columns: 1fr 1fr; }
            .steps-grid { grid-template-columns: 1fr 1fr; }
            .steps-grid::before { display: none; }
            .footer-grid { grid-template-columns: 1fr 1fr; }
            .booking-form { grid-template-columns: 1fr 1fr; }
            .nav-links { display: none; }
        }
        @media (max-width: 600px) {
            .car-grid, .features-grid, .testi-grid, .steps-grid { grid-template-columns: 1fr; }
            .footer-grid { grid-template-columns: 1fr; }
            .booking-form { grid-template-columns: 1fr; }
            .form-row { grid-template-columns: 1fr; }
            section { padding: 64px 20px; }
        }
    </style>
</head>
<body>

    <!-- ═══ NAVIGATION ═══ -->
    <nav>
        <div class="nav-inner">
            <a href="#hero" class="nav-logo">
                <div class="nav-logo-icon"><i class="fas fa-car"></i></div>
                <span>Drive<em>Ease</em></span>
            </a>
            <ul class="nav-links">
                <li><a href="#hero">Home</a></li>
                <li><a href="#about">Tentang</a></li>
                <li><a href="#armada">Armada</a></li>
                <li><a href="#features">Fitur</a></li>
                <li><a href="#testimonials">Testimoni</a></li>
                <li><a href="#contact">Kontak</a></li>
            </ul>
            <div class="nav-cta">
                <a href="{{ route('login') }}" class="btn-outline">Masuk</a>
                <a href="{{ route('login') }}" class="btn-primary">Daftar Gratis</a>
            </div>
        </div>
    </nav>

    <!-- ═══ HERO ═══ -->
    <section id="hero">
        <div class="hero-inner">
            <div>
                <div class="hero-badge">Platform Rental Mobil #1 di Indonesia</div>
                <h1 class="hero-title">Sewa Mobil <span>Mudah, Aman</span> & Terpercaya</h1>
                <p class="hero-subtitle">Ribuan armada pilihan siap mengantarkan perjalanan Anda. Reservasi online dalam hitungan menit, tanpa antre, tanpa ribet.</p>
                <div class="hero-actions">
                    <a href="{{ route('login') }}" class="hero-btn-main">Pesan Sekarang</a>
                    <a href="#armada" class="hero-btn-sec">Lihat Armada</a>
                </div>
                <div class="hero-stats">
                    <div>
                        <div class="hero-stat-num">5.000+</div>
                        <div class="hero-stat-label">Unit Armada</div>
                    </div>
                    <div>
                        <div class="hero-stat-num">50.000+</div>
                        <div class="hero-stat-label">Pelanggan Puas</div>
                    </div>
                    <div>
                        <div class="hero-stat-num">34 Kota</div>
                        <div class="hero-stat-label">Jangkauan Layanan</div>
                    </div>
                </div>
            </div>
            <div class="hero-visual">
                <div class="hero-car-card">
                    <i class="fas fa-car-side car-icon-big"></i>
                    <p class="car-card-name">Toyota Innova Zenix</p>
                    <p class="car-card-sub">MPV · 7 Kursi · Bensin</p>
                    <div class="car-specs">
                        <div class="car-spec-item"><i class="fas fa-users"></i><span>7 Penumpang</span></div>
                        <div class="car-spec-item"><i class="fas fa-snowflake"></i><span>Full AC</span></div>
                        <div class="car-spec-item"><i class="fas fa-gas-pump"></i><span>Bensin</span></div>
                        <div class="car-spec-item"><i class="fas fa-wifi"></i><span>WiFi</span></div>
                    </div>
                </div>
                <div class="hero-price-tag">
                    <div>
                        <div class="price-label">Harga mulai dari</div>
                        <div class="price-value">Rp 450.000 <span style="font-size:14px;font-weight:600">/hari</span></div>
                    </div>
                    <i class="fas fa-arrow-right" style="font-size:20px"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══ BOOKING BAR ═══ -->
    <section id="booking-bar" style="padding: 0 24px;">
        <div class="booking-inner">
            <div class="booking-form">
                <div class="form-group">
                    <label>Kota Pickup</label>
                    <select>
                        <option>Jakarta</option>
                        <option>Bandung</option>
                        <option>Surabaya</option>
                        <option>Bali</option>
                        <option>Yogyakarta</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Tanggal Mulai</label>
                    <input type="date">
                </div>
                <div class="form-group">
                    <label>Tanggal Selesai</label>
                    <input type="date">
                </div>
                <div class="form-group">
                    <label>Tipe Mobil</label>
                    <select>
                        <option>Semua Tipe</option>
                        <option>SUV</option>
                        <option>MPV</option>
                        <option>Sedan</option>
                        <option>City Car</option>
                    </select>
                </div>
                <button class="booking-submit">Cari Mobil</button>
            </div>
        </div>
    </section>

    <!-- ═══ ABOUT ═══ -->
    <section id="about">
        <div class="section-inner">
            <div class="about-grid">
                <div>
                    <span class="section-eyebrow">Tentang DriveEase</span>
                    <h2 class="section-title">Kenapa Ribuan Orang Memilih Kami?</h2>
                    <p style="color:var(--gray-500);font-size:16px;line-height:1.75;margin-bottom:12px">DriveEase adalah platform manajemen rental mobil modern yang dirancang untuk memudahkan operasional bisnis rental sekaligus memberikan pengalaman terbaik bagi pelanggan.</p>
                    <p style="color:var(--gray-500);font-size:16px;line-height:1.75">Dengan teknologi terkini dan dukungan tim berpengalaman, kami telah melayani ribuan mitra bisnis dan pelanggan selama lebih dari 7 tahun.</p>
                    <ul class="about-check-list">
                        <li><span class="check-icon"><i class="fas fa-check"></i></span> Armada terawat dengan inspeksi berkala setiap 3 bulan</li>
                        <li><span class="check-icon"><i class="fas fa-check"></i></span> Harga transparan, tanpa biaya tersembunyi</li>
                        <li><span class="check-icon"><i class="fas fa-check"></i></span> Sistem pemesanan online 24 jam non-stop</li>
                        <li><span class="check-icon"><i class="fas fa-check"></i></span> Dilindungi asuransi perjalanan komprehensif</li>
                        <li><span class="check-icon"><i class="fas fa-check"></i></span> Customer support siap membantu kapan saja</li>
                    </ul>
                </div>
                <div class="about-visual">
                    <div class="about-visual-icon"><i class="fas fa-shield-alt"></i></div>
                    <h3>Terpercaya Sejak 2017</h3>
                    <p>Kami berkomitmen memberikan layanan rental mobil terbaik dengan standar keamanan dan kenyamanan tertinggi di setiap perjalanan Anda.</p>
                    <div class="about-stats-grid">
                        <div class="about-stat-box"><div class="num">7+</div><div class="lbl">Tahun Berpengalaman</div></div>
                        <div class="about-stat-box"><div class="num">99%</div><div class="lbl">Tingkat Kepuasan</div></div>
                        <div class="about-stat-box"><div class="num">34</div><div class="lbl">Kota Terlayani</div></div>
                        <div class="about-stat-box"><div class="num">5rb+</div><div class="lbl">Unit Armada</div></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══ ARMADA ═══ -->
    <section id="armada">
        <div class="section-inner">
            <div class="section-header centered">
                <span class="section-eyebrow">Pilihan Armada</span>
                <h2 class="section-title">Armada Unggulan Kami</h2>
                <p class="section-sub">Dari city car ekonomis hingga SUV premium — temukan mobil yang cocok untuk setiap perjalanan dan anggaran Anda.</p>
            </div>
            <div class="car-grid">
                <div class="car-card">
                    <div class="car-card-img">
                        <i class="fas fa-car-side"></i>
                        <span class="car-badge badge-popular">Terpopuler</span>
                    </div>
                    <div class="car-card-body">
                        <h3>Toyota Avanza</h3>
                        <p class="car-type">MPV · 7 Kursi</p>
                        <div class="car-features">
                            <span class="car-feature-tag"><i class="fas fa-users"></i>7 Kursi</span>
                            <span class="car-feature-tag"><i class="fas fa-cog"></i>Manual</span>
                            <span class="car-feature-tag"><i class="fas fa-snowflake"></i>Full AC</span>
                        </div>
                        <div class="car-card-footer">
                            <div class="car-price">
                                <div class="per">Mulai dari</div>
                                <div class="amount">Rp 350.000 <span>/hari</span></div>
                            </div>
                            <button class="btn-sewa">Sewa</button>
                        </div>
                    </div>
                </div>
                <div class="car-card">
                    <div class="car-card-img">
                        <i class="fas fa-truck-monster"></i>
                        <span class="car-badge badge-premium">Premium</span>
                    </div>
                    <div class="car-card-body">
                        <h3>Toyota Fortuner</h3>
                        <p class="car-type">SUV · 7 Kursi</p>
                        <div class="car-features">
                            <span class="car-feature-tag"><i class="fas fa-users"></i>7 Kursi</span>
                            <span class="car-feature-tag"><i class="fas fa-cog"></i>Otomatis</span>
                            <span class="car-feature-tag"><i class="fas fa-wifi"></i>WiFi</span>
                        </div>
                        <div class="car-card-footer">
                            <div class="car-price">
                                <div class="per">Mulai dari</div>
                                <div class="amount">Rp 850.000 <span>/hari</span></div>
                            </div>
                            <button class="btn-sewa">Sewa</button>
                        </div>
                    </div>
                </div>
                <div class="car-card">
                    <div class="car-card-img">
                        <i class="fas fa-car"></i>
                        <span class="car-badge badge-new">Baru</span>
                    </div>
                    <div class="car-card-body">
                        <h3>Honda Jazz</h3>
                        <p class="car-type">City Car · 5 Kursi</p>
                        <div class="car-features">
                            <span class="car-feature-tag"><i class="fas fa-users"></i>5 Kursi</span>
                            <span class="car-feature-tag"><i class="fas fa-cog"></i>Otomatis</span>
                            <span class="car-feature-tag"><i class="fas fa-snowflake"></i>Full AC</span>
                        </div>
                        <div class="car-card-footer">
                            <div class="car-price">
                                <div class="per">Mulai dari</div>
                                <div class="amount">Rp 280.000 <span>/hari</span></div>
                            </div>
                            <button class="btn-sewa">Sewa</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══ FEATURES ═══ -->
    <section id="features">
        <div class="section-inner">
            <div class="section-header centered">
                <span class="section-eyebrow">Fitur Platform</span>
                <h2 class="section-title">Semua yang Anda Butuhkan, Dalam Satu Platform</h2>
                <p class="section-sub">Sistem manajemen rental mobil yang komprehensif untuk pemilik bisnis dan kemudahan booking bagi pelanggan.</p>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon-wrap ic-blue"><i class="fas fa-search"></i></div>
                    <h3>Pencarian Armada Cerdas</h3>
                    <p>Filter mobil berdasarkan tanggal, kota, tipe, kapasitas, dan rentang harga secara real-time dengan hasil instan.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon-wrap ic-gold"><i class="fas fa-calendar-alt"></i></div>
                    <h3>Manajemen Pemesanan</h3>
                    <p>Kelola semua reservasi dalam satu dashboard — konfirmasi, perpanjang, atau batalkan sewa dengan mudah.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon-wrap ic-green"><i class="fas fa-chart-line"></i></div>
                    <h3>Laporan & Analitik</h3>
                    <p>Pantau pendapatan, tingkat utilisasi armada, dan performa bisnis dengan laporan yang dapat diunduh dalam PDF dan Excel.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon-wrap ic-navy"><i class="fas fa-camera"></i></div>
                    <h3>Galeri Foto Armada</h3>
                    <p>Upload dan kelola foto kendaraan secara massal untuk membangun kepercayaan pelanggan sebelum menyewa.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon-wrap ic-red"><i class="fas fa-shield-alt"></i></div>
                    <h3>Manajemen Asuransi</h3>
                    <p>Integrasi polis asuransi kendaraan dan penanganan klaim langsung dari dalam platform tanpa proses manual.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon-wrap ic-teal"><i class="fas fa-users-cog"></i></div>
                    <h3>Kontrol Akses Multi-Role</h3>
                    <p>Atur akses tim Anda dengan role Admin, Manajer, dan Staff — setiap orang hanya melihat apa yang mereka perlukan.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══ HOW IT WORKS ═══ -->
    <section id="howitworks">
        <div class="section-inner">
            <div class="section-header centered">
                <span class="section-eyebrow">Cara Kerja</span>
                <h2 class="section-title">Pesan dalam 4 Langkah Mudah</h2>
                <p class="section-sub">Proses reservasi yang dirancang sesederhana mungkin agar Anda bisa fokus menikmati perjalanan.</p>
            </div>
            <div class="steps-grid">
                <div class="step-card">
                    <div class="step-num">1</div>
                    <h3>Pilih Kota & Tanggal</h3>
                    <p>Tentukan lokasi pickup, tanggal mulai, dan durasi sewa yang Anda inginkan.</p>
                </div>
                <div class="step-card active">
                    <div class="step-num">2</div>
                    <h3>Pilih Kendaraan</h3>
                    <p>Telusuri armada yang tersedia, bandingkan harga dan spesifikasi, lalu pilih yang sesuai.</p>
                </div>
                <div class="step-card">
                    <div class="step-num">3</div>
                    <h3>Konfirmasi Pesanan</h3>
                    <p>Isi data diri, unggah dokumen yang diperlukan, dan selesaikan pembayaran dengan aman.</p>
                </div>
                <div class="step-card">
                    <div class="step-num">4</div>
                    <h3>Nikmati Perjalanan</h3>
                    <p>Kendaraan siap di lokasi pickup. Selamat menikmati perjalanan bersama DriveEase!</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══ TESTIMONIALS ═══ -->
    <section id="testimonials">
        <div class="section-inner">
            <div class="section-header centered">
                <span class="section-eyebrow">Testimoni</span>
                <h2 class="section-title">Cerita dari Pelanggan Kami</h2>
                <p class="section-sub">Lebih dari 50.000 perjalanan telah dipercayakan kepada DriveEase — inilah yang mereka rasakan.</p>
            </div>
            <div class="testi-grid">
                <div class="testi-card">
                    <div class="stars">★★★★★</div>
                    <p class="testi-text">"Aplikasinya luar biasa mudah digunakan. Booking untuk liburan keluarga ke Bali selesai dalam 5 menit. Mobil bersih, tepat waktu, dan kondisinya prima!"</p>
                    <div class="testi-footer">
                        <div class="testi-avatar av-blue">RH</div>
                        <div>
                            <div class="testi-name">Reza Handoko</div>
                            <div class="testi-role">Pelanggan, Jakarta</div>
                        </div>
                    </div>
                </div>
                <div class="testi-card">
                    <div class="stars">★★★★★</div>
                    <p class="testi-text">"Sebagai pemilik bisnis rental, DriveEase mengubah cara kami bekerja. Laporan keuangan otomatis dan manajemen armada yang mudah menghemat waktu saya berjam-jam setiap minggu."</p>
                    <div class="testi-footer">
                        <div class="testi-avatar av-navy">SM</div>
                        <div>
                            <div class="testi-name">Sari Melinda</div>
                            <div class="testi-role">Owner, Cahaya Rent Car Bandung</div>
                        </div>
                    </div>
                </div>
                <div class="testi-card">
                    <div class="stars">★★★★★</div>
                    <p class="testi-text">"Harga transparan, tidak ada kejutan biaya tambahan. Customer service-nya responsif 24 jam. Sudah 3x menyewa dan selalu puas. Sangat direkomendasikan!"</p>
                    <div class="testi-footer">
                        <div class="testi-avatar av-gold" style="color:var(--navy)">DP</div>
                        <div>
                            <div class="testi-name">Dwi Prasetyo</div>
                            <div class="testi-role">Pelanggan Setia, Surabaya</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══ FAQ ═══ -->
    <section id="faq">
        <div class="section-inner">
            <div class="section-header centered">
                <span class="section-eyebrow">FAQ</span>
                <h2 class="section-title">Pertanyaan yang Sering Diajukan</h2>
                <p class="section-sub">Tidak menemukan jawaban yang Anda cari? Hubungi tim kami langsung.</p>
            </div>
            <div class="faq-wrap">
                <details class="faq-item">
                    <summary>Apa saja dokumen yang diperlukan untuk menyewa mobil? <i class="fas fa-chevron-down"></i></summary>
                    <p>Untuk menyewa mobil, Anda memerlukan KTP yang masih berlaku, SIM A aktif, dan kartu kredit/debit untuk deposit. Untuk warga negara asing, diperlukan paspor dan KITAS/KIMS.</p>
                </details>
                <details class="faq-item">
                    <summary>Apakah tersedia layanan antar-jemput kendaraan? <i class="fas fa-chevron-down"></i></summary>
                    <p>Ya! Kami menyediakan layanan pengantaran ke hotel, bandara, dan lokasi pilihan Anda dengan biaya tambahan sesuai jarak. Layanan ini dapat dipilih saat proses pemesanan.</p>
                </details>
                <details class="faq-item">
                    <summary>Bagaimana kebijakan pembatalan pemesanan? <i class="fas fa-chevron-down"></i></summary>
                    <p>Pembatalan lebih dari 24 jam sebelum waktu pickup mendapat pengembalian dana penuh. Pembatalan kurang dari 24 jam dikenakan biaya 50% dari total sewa. Tidak ada pengembalian untuk no-show.</p>
                </details>
                <details class="faq-item">
                    <summary>Apakah harga sudah termasuk asuransi kendaraan? <i class="fas fa-chevron-down"></i></summary>
                    <p>Setiap kendaraan sudah dilengkapi asuransi dasar (TLO). Untuk perlindungan komprehensif termasuk kecelakaan dan pihak ketiga, tersedia paket asuransi tambahan yang dapat ditambahkan saat pemesanan.</p>
                </details>
                <details class="faq-item">
                    <summary>Bagaimana cara pemilik bisnis rental bergabung dengan DriveEase? <i class="fas fa-chevron-down"></i></summary>
                    <p>Daftar akun bisnis secara gratis, lengkapi verifikasi dokumen usaha, dan mulai tambahkan armada Anda. Tim onboarding kami akan membantu proses setup platform dalam 1–3 hari kerja.</p>
                </details>
            </div>
        </div>
    </section>

    <!-- ═══ CONTACT ═══ -->
    <section id="contact">
        <div class="section-inner">
            <div class="contact-grid">
                <div>
                    <span class="section-eyebrow">Hubungi Kami</span>
                    <h2 class="section-title">Ada Pertanyaan?<br>Kami Siap Membantu</h2>
                    <p style="color:var(--gray-500);font-size:15px;line-height:1.75;margin-bottom:32px">Tim kami siap membantu Anda — baik untuk pertanyaan teknis, kemitraan bisnis, maupun bantuan pemesanan.</p>
                    <div class="contact-info-list">
                        <div class="contact-info-item">
                            <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
                            <div><div class="label">Kantor Pusat</div><div class="value">Jl. Sudirman No. 88, Jakarta Selatan 12190</div></div>
                        </div>
                        <div class="contact-info-item">
                            <div class="contact-icon"><i class="fas fa-phone"></i></div>
                            <div><div class="label">Telepon / WhatsApp</div><div class="value">+62 812-3456-7890</div></div>
                        </div>
                        <div class="contact-info-item">
                            <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                            <div><div class="label">Email</div><div class="value">halo@driveease.id</div></div>
                        </div>
                        <div class="contact-info-item">
                            <div class="contact-icon"><i class="fas fa-clock"></i></div>
                            <div><div class="label">Jam Layanan</div><div class="value">Senin–Jumat: 08.00–21.00 · Sabtu–Minggu: 09.00–18.00</div></div>
                        </div>
                    </div>
                </div>
                <div class="contact-form-card">
                    <h3>Kirim Pesan kepada Kami</h3>
                    <div class="form-row">
                        <div class="cf-group">
                            <label>Nama Lengkap</label>
                            <input type="text" placeholder="Nama Anda">
                        </div>
                        <div class="cf-group">
                            <label>Nomor HP / WhatsApp</label>
                            <input type="tel" placeholder="+62 ...">
                        </div>
                    </div>
                    <div class="cf-group">
                        <label>Alamat Email</label>
                        <input type="email" placeholder="email@anda.com">
                    </div>
                    <div class="cf-group">
                        <label>Topik</label>
                        <select>
                            <option>Pertanyaan Pemesanan</option>
                            <option>Kemitraan Bisnis</option>
                            <option>Dukungan Teknis</option>
                            <option>Keluhan / Saran</option>
                        </select>
                    </div>
                    <div class="cf-group">
                        <label>Pesan</label>
                        <textarea placeholder="Ceritakan kebutuhan atau pertanyaan Anda..."></textarea>
                    </div>
                    <button class="btn-kirim">Kirim Pesan</button>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══ FOOTER ═══ -->
    <footer>
        <div class="footer-inner">
            <div class="footer-grid">
                <div class="footer-brand">
                    <h4>Drive<em>Ease</em></h4>
                    <p>Platform manajemen rental mobil terpercaya yang menghubungkan pelanggan dengan armada terbaik di seluruh Indonesia.</p>
                </div>
                <div>
                    <h5>Layanan</h5>
                    <ul>
                        <li><a href="#">Rental Mobil</a></li>
                        <li><a href="#">Rental Lepas Kunci</a></li>
                        <li><a href="#">Dengan Supir</a></li>
                        <li><a href="#">Transfer Bandara</a></li>
                    </ul>
                </div>
                <div>
                    <h5>Perusahaan</h5>
                    <ul>
                        <li><a href="#about">Tentang Kami</a></li>
                        <li><a href="#">Bergabung Mitra</a></li>
                        <li><a href="#">Blog & Tips</a></li>
                        <li><a href="#">Karir</a></li>
                    </ul>
                </div>
                <div>
                    <h5>Ikuti Kami</h5>
                    <div class="footer-social">
                        <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-tiktok"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
            <hr class="footer-divider">
            <div class="footer-bottom">
                <p>&copy; 2026 DriveEase Indonesia. All rights reserved.</p>
                <div style="display:flex;gap:24px">
                    <a href="#">Kebijakan Privasi</a>
                    <a href="#">Syarat & Ketentuan</a>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>