<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>HR System | People workspace</title>
    <link rel="icon" href="{{ asset('hr-system-mark.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('mazer/dist/assets/compiled/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('mazer/dist/assets/compiled/css/app-dark.css') }}">
    <link rel="stylesheet" href="{{ asset('mazer/dist/assets/compiled/css/iconly.css') }}">
    <link rel="stylesheet" href="{{ asset('mazer/dist/assets/extensions/simple-datatables/style.css') }}">
    <link rel="stylesheet" href="{{ asset('mazer/dist/assets/extensions/data-datatables.css') }}">
    <link rel="stylesheet" href="{{ asset('mazer/dist/assets/extensions/@icon/dripicons/dripicons.css') }}">
    <link rel="stylesheet" href="{{ asset('mazer/dist/assets/compiled/css/ui-icons-dripicons.css') }}">
    <style>
        body { font-family: 'Figtree', sans-serif; }
        #sidebar .sidebar-wrapper { width: 260px; border-right: 1px solid #e8edf5; }
        #sidebar .sidebar-header { padding: 1.15rem 1rem .9rem; font-size: 1rem; font-weight: 600; }
        #sidebar .sidebar-wrapper { left: -260px; }
        #sidebar.inactive .sidebar-wrapper { left: -260px; }
        @media screen and (min-width: 1200px) {
            #sidebar .sidebar-wrapper { left: 0; }
            #sidebar ~ #main { margin-left: 260px; }
            #sidebar.inactive ~ #main { margin-left: 0; }
        }
        #sidebar .sidebar-menu { padding: 0 1rem 1.5rem; }
        #sidebar .sidebar-menu .sidebar-title { margin: 1.35rem 0 .65rem; color: #94a3b8; font-size: .68rem; font-weight: 700; letter-spacing: .13em; text-transform: uppercase; }
        #sidebar .sidebar-link { border-radius: .8rem; font-weight: 600; transition: background-color .18s ease, color .18s ease; }
        #sidebar .sidebar-item.active > .sidebar-link { background: #edf3ff; color: #214b91; }
        #sidebar .sidebar-item.active > .sidebar-link i { color: #214b91; }
        html[data-bs-theme="light"] #sidebar .sidebar-item.active > .sidebar-link,
        html[data-bs-theme="light"] #sidebar .sidebar-item.active > .sidebar-link span,
        html[data-bs-theme="light"] #sidebar .sidebar-item.active > .sidebar-link i { color: #214b91 !important; }
        #sidebar .sidebar-link:hover { background: #f4f7fc; color: #214b91; }
        #sidebar .sidebar-logout { display: flex; width: 100%; align-items: center; gap: .8rem; padding: .7rem 1rem; border: 0; background: transparent; color: #60718a; font: inherit; text-align: left; cursor: pointer; }
        #sidebar .sidebar-logout i { color: #8091aa; }
        #sidebar .sidebar-logout:hover { background: #f4f7fc; color: #214b91; }
        #sidebar .sidebar-logout:hover i { color: #214b91; }
        #main { padding: 1.2rem 1.5rem .8rem; }
        .workspace-brand { display: flex; align-items: center; gap: .8rem; }
        .workspace-brand { min-width: 0; gap: .6rem; }
        .workspace-brand-mark { display: grid; width: 2.25rem; height: 2.25rem; flex: 0 0 auto; place-items: center; overflow: hidden; border: 1px solid #e9eef6; border-radius: .72rem; background: #fff; }
        .workspace-brand-mark img { width: 2rem; height: 2rem; object-fit: contain; }
        .workspace-brand-title { margin: 0; color: #172554; font-size: .92rem; font-weight: 700; letter-spacing: -.02em; white-space: nowrap; }
        .workspace-brand-subtitle { margin: .1rem 0 0; color: #8190a8; font-size: .52rem; font-weight: 700; letter-spacing: .09em; text-transform: uppercase; white-space: nowrap; }
        #sidebar .sidebar-header .workspace-theme-toggle { display: grid; width: 100%; grid-template-columns: minmax(0, 1fr); align-items: center; gap: .35rem; margin: .75rem 0 0; padding: .5rem .65rem; border: 1px solid #e9eef6; border-radius: .75rem; background: #f8fafd; text-align: left; }
        html[data-bs-theme="dark"] #sidebar .sidebar-header .workspace-theme-toggle { display: grid; }
        .workspace-theme-label { display: block; grid-column: 1; grid-row: 1; color: #78879e; font-size: .68rem; font-weight: 700; letter-spacing: .04em; }
        .workspace-theme-control { display: flex; width: 100%; grid-column: 1; grid-row: 2; align-items: center; justify-content: flex-end; gap: .4rem; }
        .workspace-theme-control > i { color: #a3afbf; font-size: .78rem; transition: color .18s ease, transform .18s ease; }
        .workspace-theme-control > .bi-sun { color: #d49336; }
        .workspace-theme-switch { position: relative; display: block; width: 2.3rem; height: 1.25rem; flex: 0 0 auto; }
        .workspace-theme-switch input { position: absolute; z-index: 2; inset: 0; width: 100%; height: 100%; margin: 0; opacity: 0; cursor: pointer; }
        .workspace-theme-track { position: absolute; inset: 0; border: 1px solid #d6deea; border-radius: 99px; background: #e8edf4; transition: background-color .2s ease, border-color .2s ease, box-shadow .2s ease; }
        .workspace-theme-thumb { position: absolute; top: .14rem; left: .14rem; width: .85rem; height: .85rem; border-radius: 50%; background: #fff; box-shadow: 0 1px 3px rgba(24, 39, 63, .2); transition: transform .2s ease; }
        .workspace-theme-switch input:checked + .workspace-theme-track { border-color: #3159a5; background: #3159a5; }
        .workspace-theme-switch input:checked + .workspace-theme-track .workspace-theme-thumb { transform: translateX(1.05rem); }
        .workspace-theme-switch input:focus-visible + .workspace-theme-track { outline: 3px solid rgba(245, 166, 108, .75); outline-offset: 2px; }
        body.dark .workspace-theme-control > .bi-moon-stars { transform: scale(1.08); }
        .workspace-theme-toggle:hover { border-color: #d7e1f0; background: #f3f7fc; }
        body.dark .workspace-theme-toggle { border-color: #303c50; background: #1b2534; }
        body.dark .workspace-theme-label { color: #aab7cb; }
        body.dark .workspace-theme-control > .bi-sun { color: #728099; }
        body.dark .workspace-theme-control > .bi-moon-stars { color: #c7d4ff; }
        body.dark .workspace-theme-track { border-color: #46556e; background: #35445c; }
        body.dark .workspace-theme-switch input:checked + .workspace-theme-track { border-color: #536dc0; background: #536dc0; }
        body.dark .workspace-theme-thumb { background: #f8faff; }
        body.dark .workspace-theme-toggle:hover { border-color: #43516a; background: #202c3e; }
        @media (prefers-reduced-motion: reduce) {
            .workspace-theme-control > i, .workspace-theme-track, .workspace-theme-thumb { transition: none; }
        }
        .workspace-footer { display: flex; justify-content: space-between; gap: 1rem; padding-top: 1.25rem; color: #94a3b8; font-size: .78rem; }
        .workspace-footer p { margin: 0; }
        .workspace-footer a { color: #64748b; font-weight: 600; }
        .workspace-footer a:hover { color: #214b91; }
        .workspace-topbar { display: flex; align-items: center; justify-content: space-between; gap: 1rem; margin-bottom: 1.35rem; }
        .workspace-topbar-left, .workspace-account { display: flex; align-items: center; gap: .75rem; }
        .workspace-topbar-label { color: #8795aa; font-size: .72rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; }
        .workspace-topbar-title { margin-top: .08rem; color: #293a55; font-size: .9rem; font-weight: 700; }
        .workspace-account-avatar { display: grid; width: 2.35rem; height: 2.35rem; flex: 0 0 auto; place-items: center; border-radius: 50%; background: #eaf0ff; color: #234b91; font-size: .82rem; font-weight: 700; }
        .workspace-account-name { max-width: 13rem; overflow: hidden; color: #26364f; font-size: .8rem; font-weight: 700; text-overflow: ellipsis; white-space: nowrap; }
        .workspace-account-role { margin-top: .08rem; color: #8794a8; font-size: .68rem; }
        .workspace-profile-link { display: inline-flex; align-items: center; gap: .4rem; padding: .45rem .65rem; border: 1px solid #e1e8f1; border-radius: .65rem; background: #fff; color: #5f6f86; font-size: .72rem; font-weight: 700; transition: all .18s ease; }
        .workspace-profile-link:hover { border-color: #cbd8eb; background: #f8faff; color: #214b91; }
        .workspace-topbar .burger-btn { display: grid; width: 2.35rem; height: 2.35rem; place-items: center; border: 1px solid #e1e8f1; border-radius: .7rem; background: #fff; color: #52647e; }
        #main .page-heading { margin-bottom: 1.25rem; }
        #main .page-title .row { align-items: center; }
        #main .page-title h3 { margin-bottom: .25rem; color: #1e2b42; font-size: 1.45rem; font-weight: 700; letter-spacing: -.025em; }
        #main .page-title .text-subtitle { margin: 0; color: #8795aa !important; font-size: .84rem; }
        #main .breadcrumb-header { float: none !important; }
        #main .breadcrumb { justify-content: flex-end; margin: 0; font-size: .75rem; }
        #main .breadcrumb-item a { color: #73839a; }
        #main .breadcrumb-item.active { color: #28539b; font-weight: 600; }
        #main .card { overflow: hidden; border: 1px solid #e8edf5; border-radius: 1rem; background: #fff; box-shadow: 0 8px 24px rgba(33, 55, 93, .04); }
        #main .card-header { display: flex; align-items: center; justify-content: space-between; gap: 1rem; padding: 1.15rem 1.35rem; border-bottom: 1px solid #edf1f7; background: #fff; }
        #main .card-header .card-title { margin: 0; color: #293a55; font-size: .95rem; font-weight: 700; }
        #main .card-subtitle { margin-top: .25rem; color: #91a0b4; font-size: .74rem; }
        #main .card-body { padding: 1.35rem; }
        #main .btn { display: inline-flex; min-height: 2.35rem; align-items: center; justify-content: center; gap: .4rem; padding: .48rem .8rem; border-radius: .65rem; font-size: .78rem; font-weight: 700; line-height: 1.2; text-transform: none; transition: background-color .16s ease, border-color .16s ease, box-shadow .16s ease, color .16s ease, transform .16s ease; }
        #main .btn:hover { transform: translateY(-1px); }
        #main .btn-sm { min-height: 1.95rem; padding: .32rem .55rem; border-radius: .55rem; font-size: .7rem; }
        #main .btn-primary { border-color: #28539b; background: #28539b; color: #fff; box-shadow: 0 3px 8px rgba(40, 83, 155, .14); }
        #main .btn-primary:hover { border-color: #1f427d; background: #1f427d; }
        #main .btn-secondary { border-color: #e1e8f1; background: #f7f9fc; color: #52647e; }
        #main .btn-secondary:hover { border-color: #ccd7e6; background: #eef3f9; color: #344a68; }
        #main .btn-info { border-color: #e7effd; background: #e7effd; color: #28539b; }
        #main .btn-info:hover { border-color: #d4e2fb; background: #d4e2fb; color: #1f427d; }
        #main .btn-warning { border-color: #f5e6c4; background: #fff5df; color: #946114; }
        #main .btn-warning:hover { border-color: #edd9aa; background: #fbeac6; color: #744b0a; }
        #main .btn-success { border-color: #278260; background: #278260; color: #fff; }
        #main .btn-success:hover { border-color: #1f6c4f; background: #1f6c4f; }
        #main .btn-danger { border-color: #f3d7d7; background: #fff0f0; color: #ad3f3f; }
        #main .btn-danger:hover { border-color: #ecc3c3; background: #fde2e2; color: #8f2d2d; }
        #main .btn:focus-visible, .workspace-profile-link:focus-visible, .workspace-topbar .burger-btn:focus-visible { outline: 3px solid #f5a66c; outline-offset: 2px; }
        #main .form-label { margin-bottom: .4rem; color: #53647d; font-size: .78rem; font-weight: 700; }
        #main .form-control, #main .form-select { min-height: 2.7rem; border-color: #dfe6ef; border-radius: .65rem; background-color: #fff; color: #26364f; font-size: .84rem; box-shadow: none; }
        #main textarea.form-control { min-height: 7rem; padding-top: .7rem; }
        #main .form-control:focus, #main .form-select:focus { border-color: #7894c5; box-shadow: 0 0 0 .2rem rgba(40, 83, 155, .12); }
        #main .form-control::placeholder { color: #a3afbf; }
        #main .invalid-feedback { font-size: .74rem; }
        #main .section .card-body > form { max-width: 52rem; }
        #main .section .card-body > form > .btn { margin-top: .35rem; }
        #main .section .card-body > form > .btn + .btn,
        #main .section .card-body > form > .btn + a { margin-left: .4rem; }
        #main .table { margin-bottom: 0; color: #45566f; font-size: .8rem; }
        #main .table thead th { padding: .8rem .75rem; border-bottom: 1px solid #e6ebf2 !important; background: #f8fafd; color: #7c8ba0; font-size: .67rem; font-weight: 700; letter-spacing: .07em; text-transform: uppercase; white-space: nowrap; }
        #main .table tbody td { padding: .78rem .75rem; border-color: #edf1f6; vertical-align: middle; }
        #main .table-striped > tbody > tr:nth-of-type(odd) > * { --bs-table-accent-bg: #fbfcfe; color: #45566f; }
        #main .table-hover > tbody > tr:hover > * { --bs-table-accent-bg: #f5f8fd; color: #344a68; }
        #main .dataTable-container { overflow-x: auto; }
        #main .dataTable-top, #main .dataTable-bottom { padding: .75rem 0; color: #8290a4; font-size: .76rem; }
        #main .dataTable-input, #main .dataTable-selector { min-height: 2.2rem; border: 1px solid #dfe6ef; border-radius: .55rem; background: #fff; color: #45566f; }
        #main .alert { border: 1px solid transparent; border-radius: .7rem; font-size: .82rem; }
        #main .alert-success { border-color: #d1eadc; background: #eef8f2; color: #287a52; }
        #main .alert-danger { border-color: #f0d4d4; background: #fff2f2; color: #a83d3d; }
        #main .table-actions { display: flex; align-items: center; gap: .35rem; flex-wrap: wrap; min-width: max-content; }
        #main .table-actions form { margin: 0; }
        #main .table-person { display: flex; min-width: 12rem; align-items: center; gap: .65rem; }
        #main .table-person-avatar { display: grid; width: 2.15rem; height: 2.15rem; flex: 0 0 auto; place-items: center; border-radius: .7rem; background: #edf3ff; color: #28539b; font-size: .78rem; font-weight: 700; }
        #main .table-person strong, #main .table-person small { display: block; }
        #main .table-person strong { color: #34445d; font-size: .78rem; }
        #main .table-person small { margin-top: .12rem; color: #91a0b4; font-size: .7rem; }
        #main .status-badge { display: inline-flex; align-items: center; padding: .3rem .55rem; border-radius: 99px; font-size: .68rem; font-weight: 700; white-space: nowrap; }
        #main .status-badge.is-active { background: #e8f6ee; color: #287a52; }
        #main .status-badge.is-inactive { background: #fff0f0; color: #ad3f3f; }
        #main .status-badge.is-pending { background: #fff5df; color: #946114; }
        #main .status-badge.is-info { background: #eaf1fd; color: #28539b; }
        #main .table-empty { display: flex; min-height: 8rem; align-items: center; justify-content: center; flex-direction: column; gap: .5rem; color: #91a0b4; font-size: .82rem; }
        #main .table-empty i { color: #b5c2d4; font-size: 1.4rem; }
        #main .detail-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1.25rem 2rem; }
        #main .detail-grid > div { min-width: 0; }
        #main .detail-grid > div > span { display: block; margin-bottom: .35rem; color: #91a0b4; font-size: .7rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; }
        #main .detail-grid > div > strong { display: block; color: #34445d; font-size: .88rem; font-weight: 600; overflow-wrap: anywhere; }
        #main .detail-grid-wide { grid-column: 1 / -1; }
        #main .detail-description { white-space: pre-line; line-height: 1.65; }
        #main .detail-profile-heading { display: flex; align-items: center; gap: 1rem; }
        #main .detail-profile-heading h4 { margin: 0; color: #26364f; font-size: 1.15rem; font-weight: 700; }
        #main .detail-profile-heading p { margin: .2rem 0 0; color: #8795aa; font-size: .8rem; }
        #main .detail-profile-avatar { display: grid; width: 3.1rem; height: 3.1rem; flex: 0 0 auto; place-items: center; border-radius: 1rem; background: #edf3ff; color: #28539b; font-size: 1.05rem; font-weight: 700; }
        #main .payroll-net { padding: 1rem 1.1rem; border: 1px solid #dce8fa; border-radius: .85rem; background: #f4f8ff; }
        #main .payroll-net span { display: block; margin-bottom: .25rem; color: #7083a2; font-size: .7rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
        #main .payroll-net strong { color: #214b91; font-size: 1.35rem; font-weight: 700; }
        #main .profile-danger-card { border-color: #f0dada; }
        #main .profile-danger-card .card-header { background: #fffafa; }
        #main .attendance-map { display: block; width: 100%; min-height: 17rem; border: 1px solid #e1e8f1; border-radius: .8rem; background: #f6f8fb; }
        body.dark .workspace-topbar-title, body.dark .workspace-account-name, body.dark #main .page-title h3, body.dark #main .card-header .card-title { color: #e7ecf5; }
        body.dark .workspace-topbar-label, body.dark .workspace-account-role, body.dark #main .page-title .text-subtitle { color: #9aa9bf !important; }
        body.dark .workspace-account-avatar { background: #2b3850; color: #c7d4ff; }
        body.dark .workspace-profile-link, body.dark .workspace-topbar .burger-btn { border-color: #303c50; background: #202a3a; color: #d5deec; }
        body.dark #main .card, body.dark #main .card-header { border-color: #303c50; background: #202a3a; }
        body.dark #main .card-header { border-bottom-color: #303c50; }
        body.dark #main .form-control, body.dark #main .form-select, body.dark #main .dataTable-input, body.dark #main .dataTable-selector { border-color: #3b4960; background-color: #182232; color: #e7ecf5; }
        body.dark #main .form-label { color: #c2ccda; }
        body.dark #main .table { color: #c5cfdd; }
        body.dark #main .table thead th { border-color: #303c50 !important; background: #1b2534; color: #9aa9bf; }
        body.dark #main .table tbody td { border-color: #303c50; }
        body.dark #main .table-striped > tbody > tr:nth-of-type(odd) > * { --bs-table-accent-bg: #1d2736; color: #c5cfdd; }
        body.dark #main .table-hover > tbody > tr:hover > * { --bs-table-accent-bg: #263247; color: #eef2f8; }
        body.dark #main .alert-success { border-color: #315a47; background: #213a30; color: #a6dfbd; }
        body.dark #main .alert-danger { border-color: #633f45; background: #3b292e; color: #f0b5bb; }
        body.dark #main .table-person-avatar { background: #2b3850; color: #c7d4ff; }
        body.dark #main .table-person strong { color: #e7ecf5; }
        body.dark #main .status-badge.is-active { background: #213a30; color: #a6dfbd; }
        body.dark #main .status-badge.is-inactive { background: #3b292e; color: #f0b5bb; }
        body.dark #main .status-badge.is-pending { background: #403723; color: #f1d28e; }
        body.dark #main .status-badge.is-info { background: #25344c; color: #bdd0f7; }
        body.dark #main .table-empty, body.dark #main .table-person small { color: #9aa9bf; }
        body.dark #main .detail-grid > div > span, body.dark #main .detail-profile-heading p { color: #9aa9bf; }
        body.dark #main .detail-grid > div > strong, body.dark #main .detail-profile-heading h4 { color: #e7ecf5; }
        body.dark #main .detail-profile-avatar { background: #2b3850; color: #c7d4ff; }
        body.dark #main .payroll-net { border-color: #3b4960; background: #1b2b42; }
        body.dark #main .payroll-net span { color: #9aa9bf; }
        body.dark #main .payroll-net strong { color: #c7d4ff; }
        body.dark #main .profile-danger-card, body.dark #main .profile-danger-card .card-header { border-color: #633f45; background: #2b242b; }
        body.dark #main .attendance-map { border-color: #3b4960; background: #182232; }
        @media (max-width: 767px) {
            #main { padding: 1rem .9rem .75rem; }
            .workspace-footer { flex-direction: column; gap: .35rem; }
            .workspace-topbar { margin-bottom: 1rem; }
            .workspace-account-details { display: none; }
            .workspace-profile-link span { display: none; }
            #main .page-title .row { gap: .4rem; }
            #main .breadcrumb { justify-content: flex-start; flex-wrap: wrap; }
            #main .card-body { padding: 1rem; }
            #main .card-header { padding: .95rem 1rem; }
            #main .section .card-body > form > .btn { margin-right: .25rem; margin-bottom: .4rem; }
            #main .table-actions { gap: .3rem; }
            #main .card-header { align-items: flex-start; }
            #main .detail-grid { grid-template-columns: minmax(0, 1fr); gap: 1rem; }
            #main .detail-grid-wide { grid-column: auto; }
            #main .detail-profile-heading { align-items: flex-start; flex-wrap: wrap; }
        }
        @media print {
            body { background: #fff !important; }
            #sidebar, .workspace-topbar, .workspace-footer, .page-heading, .print-actions { display: none !important; }
            #main, #main-content { width: 100% !important; margin: 0 !important; padding: 0 !important; }
            #main .card { border: 0 !important; box-shadow: none !important; }
        }
        body.dark #sidebar .sidebar-item.active > .sidebar-link { background: rgba(67, 94, 190, .2); color: #b9c8ff; }
        body.dark #sidebar .sidebar-item.active > .sidebar-link i,
        body.dark #sidebar .sidebar-link:hover { color: #b9c8ff; }
        body.dark #sidebar .sidebar-link:hover,
        body.dark #sidebar .sidebar-logout:hover { background: rgba(255, 255, 255, .05); }
        body.dark #sidebar .sidebar-logout { color: #cbd5e1; }
        body.dark #sidebar .sidebar-logout i { color: #a7b5cb; }
        body.dark #sidebar .sidebar-logout:hover,
        body.dark #sidebar .sidebar-logout:hover i { color: #b9c8ff; }
        body.dark .workspace-brand-title { color: #eef2ff; }
        body.dark .workspace-brand-mark { border-color: #334155; }
        body.dark .workspace-footer a { color: #cbd5e1; }
        body {
            --workspace-page: #f4f7fb;
            --workspace-sidebar: #ffffff;
            --workspace-surface: #ffffff;
            --workspace-surface-muted: #f8fafd;
            --workspace-border: #e5ebf3;
            --workspace-text: #26364f;
            --workspace-muted: #78879e;
            --workspace-hover: #f2f6fc;
            --workspace-shadow: 0 10px 28px rgba(33, 55, 93, .045);
            background: var(--workspace-page);
            color: var(--workspace-text);
            color-scheme: light;
            transition: background-color .22s ease, color .22s ease;
        }
        body.dark {
            --workspace-page: #121b29;
            --workspace-sidebar: #151f2e;
            --workspace-surface: #1b2738;
            --workspace-surface-muted: #202d40;
            --workspace-border: #2d3b50;
            --workspace-text: #e1e8f2;
            --workspace-muted: #a1aec1;
            --workspace-hover: #233248;
            --workspace-shadow: 0 12px 28px rgba(3, 8, 18, .16);
            background: var(--workspace-page);
            color: var(--workspace-text);
            color-scheme: dark;
        }
        #app, #main { min-height: 100vh; background: var(--workspace-page); color: var(--workspace-text); transition: background-color .22s ease, color .22s ease; }
        #sidebar .sidebar-wrapper { border-color: var(--workspace-border); background: var(--workspace-sidebar); transition: background-color .22s ease, border-color .22s ease; }
        #sidebar .sidebar-menu .sidebar-title { color: var(--workspace-muted); }
        #sidebar .sidebar-link, #sidebar .sidebar-logout { color: var(--workspace-text); }
        #sidebar .sidebar-link:hover, #sidebar .sidebar-logout:hover { background: var(--workspace-hover); }
        #main .card { border-color: var(--workspace-border); background: var(--workspace-surface); box-shadow: var(--workspace-shadow); transition: background-color .22s ease, border-color .22s ease, box-shadow .22s ease; }
        #main .card-header { border-color: var(--workspace-border); background: var(--workspace-surface); }
        #main .card-header .card-title, #main .detail-grid > div > strong { color: var(--workspace-text); }
        #main .card-subtitle, #main .text-muted, #main .breadcrumb-item a { color: var(--workspace-muted) !important; }
        #main .page-title h3 { color: var(--workspace-text); }
        #main .breadcrumb-item.active { color: #28539b; }
        #main .table { color: var(--workspace-text); --bs-table-bg: transparent; --bs-table-color: var(--workspace-text); --bs-table-border-color: var(--workspace-border); }
        #main .table thead th { border-color: var(--workspace-border) !important; background: var(--workspace-surface-muted); color: var(--workspace-muted); }
        #main .table tbody td { border-color: var(--workspace-border); }
        #main .table-striped > tbody > tr:nth-of-type(odd) > * { --bs-table-accent-bg: var(--workspace-surface-muted); color: var(--workspace-text); }
        #main .table-hover > tbody > tr:hover > * { --bs-table-accent-bg: var(--workspace-hover); color: var(--workspace-text); }
        #main .dataTable-top, #main .dataTable-bottom { color: var(--workspace-muted); }
        #main .dataTable-input, #main .dataTable-selector { border-color: var(--workspace-border); background: var(--workspace-surface); color: var(--workspace-text); }
        #main .dataTable-pagination a { border-color: var(--workspace-border); background: var(--workspace-surface); color: var(--workspace-muted); }
        #main .dataTable-pagination .active a { border-color: #28539b; background: #28539b; color: #fff; }
        #main .form-control, #main .form-select { border-color: var(--workspace-border); background-color: var(--workspace-surface); color: var(--workspace-text); }
        #main .form-control:disabled, #main .form-select:disabled { border-color: var(--workspace-border); background-color: var(--workspace-surface-muted); color: var(--workspace-muted); }
        #main .form-text { color: var(--workspace-muted); }
        #main .form-label { color: var(--workspace-muted); }
        #main .btn-secondary { border-color: var(--workspace-border); background: var(--workspace-surface-muted); color: var(--workspace-text); }
        #main .btn-secondary:hover { border-color: #cbd8eb; background: var(--workspace-hover); color: var(--workspace-text); }
        #main .table-person strong, #main .detail-profile-heading h4 { color: var(--workspace-text); }
        .workspace-topbar-title, .workspace-account-name { color: var(--workspace-text); }
        .workspace-topbar-label, .workspace-account-role, .workspace-footer { color: var(--workspace-muted); }
        .workspace-profile-link, .workspace-topbar .burger-btn { border-color: var(--workspace-border); background: var(--workspace-surface); color: var(--workspace-text); }
        .workspace-profile-link:hover, .workspace-topbar .burger-btn:hover { border-color: #cbd8eb; background: var(--workspace-hover); color: #28539b; }
        body.dark #sidebar .sidebar-item.active > .sidebar-link { background: rgba(89, 119, 205, .2); color: #c4d2ff; }
        body.dark #sidebar .sidebar-item.active > .sidebar-link,
        body.dark #sidebar .sidebar-item.active > .sidebar-link span,
        body.dark #sidebar .sidebar-item.active > .sidebar-link i { color: #c4d2ff !important; }
        body.dark #main .breadcrumb-item.active { color: #afc3ff; }
        body.dark #main .table-striped > tbody > tr:nth-of-type(odd) > * { --bs-table-accent-bg: #202d40; color: var(--workspace-text); }
        body.dark #main .table-hover > tbody > tr:hover > * { --bs-table-accent-bg: #26364c; color: #f0f4fa; }
        body.dark #main .form-control::placeholder { color: #8291a8; }
        body.dark #main .form-control, body.dark #main .form-select { color-scheme: dark; }
        body.dark #main a:not(.btn):not(.dashboard-hero-link) { color: #afc3ff; }
        body.dark #main a:not(.btn):not(.dashboard-hero-link):hover { color: #d3deff; }
        body.dark #main .form-text { color: #a1aec1; }
        body.dark #main .invalid-feedback { color: #f0a5ae; }
        body.dark #main .alert-success .btn-close, body.dark #main .alert-danger .btn-close { filter: invert(1) grayscale(100%); }
        body.dark #main .btn-secondary:hover { border-color: #465771; background: #2a3a51; color: #f0f4fa; }
        body.dark #main .btn-info { border-color: #304463; background: #263951; color: #c7d7fb; }
        body.dark #main .btn-info:hover { border-color: #3c567d; background: #2d4460; color: #e5edff; }
        body.dark #main .btn-warning { border-color: #53462d; background: #413721; color: #f3d894; }
        body.dark #main .btn-warning:hover { border-color: #6c5934; background: #504329; color: #ffebba; }
        body.dark #main .btn-success { border-color: #2d7054; background: #286246; color: #d7f3e3; }
        body.dark #main .btn-success:hover { border-color: #3a8968; background: #317454; color: #ffffff; }
        body.dark #main .btn-danger { border-color: #66414b; background: #482d35; color: #f4c4cb; }
        body.dark #main .btn-danger:hover { border-color: #82515e; background: #583740; color: #ffe0e4; }
        body.dark #main .alert-warning { border-color: #655432; background: #3c3424; color: #f2d48d; }
        body.dark #main .alert-info { border-color: #354d71; background: #23344d; color: #c1d4fa; }
        body.dark #sidebar .sidebar-wrapper { border-color: var(--workspace-border); background: var(--workspace-sidebar); }
        body.dark #sidebar .sidebar-menu .sidebar-title { color: var(--workspace-muted); }
        body.dark #sidebar .sidebar-link, body.dark #sidebar .sidebar-logout { color: var(--workspace-text); }
        body.dark #sidebar .sidebar-link:hover, body.dark #sidebar .sidebar-logout:hover { background: var(--workspace-hover); }
        body.dark #sidebar .sidebar-header .workspace-theme-toggle { border-color: var(--workspace-border); background: var(--workspace-surface-muted); }
        body.dark #sidebar .sidebar-header .workspace-theme-toggle:hover { border-color: #43516a; background: var(--workspace-hover); }
        body.dark .workspace-topbar-title, body.dark .workspace-account-name, body.dark #main .page-title h3 { color: var(--workspace-text); }
        body.dark .workspace-topbar-label, body.dark .workspace-account-role, body.dark .workspace-footer { color: var(--workspace-muted); }
        body.dark .workspace-profile-link, body.dark .workspace-topbar .burger-btn { border-color: var(--workspace-border); background: var(--workspace-surface); color: var(--workspace-text); }
        body.dark #main .card, body.dark #main .card-header { border-color: var(--workspace-border); background: var(--workspace-surface); }
        body.dark #main .card-header .card-title, body.dark #main .table, body.dark #main .table tbody td { color: var(--workspace-text); }
        body.dark #main .table thead th { border-color: var(--workspace-border) !important; background: var(--workspace-surface-muted); color: var(--workspace-muted); }
        body.dark #main .table tbody td { border-color: var(--workspace-border); }
        body.dark #main .table-striped > tbody > tr:nth-of-type(odd) > * { --bs-table-accent-bg: var(--workspace-surface-muted); color: var(--workspace-text); }
        body.dark #main .table-hover > tbody > tr:hover > * { --bs-table-accent-bg: var(--workspace-hover); color: var(--workspace-text); }
        body.dark #main .form-control, body.dark #main .form-select, body.dark #main .dataTable-input, body.dark #main .dataTable-selector { border-color: var(--workspace-border); background-color: var(--workspace-surface-muted); color: var(--workspace-text); }
        body.dark #main .form-label, body.dark #main .form-text, body.dark #main .card-subtitle, body.dark #main .text-muted { color: var(--workspace-muted) !important; }
        body.dark #main .detail-grid > div > strong, body.dark #main .detail-profile-heading h4 { color: var(--workspace-text); }
        body.dark #main .detail-grid > div > span, body.dark #main .detail-profile-heading p { color: var(--workspace-muted); }
        body.dark #main .payroll-net, body.dark #main .attendance-map { border-color: var(--workspace-border); background: var(--workspace-surface-muted); }
        body.dark #main .payroll-net span { color: var(--workspace-muted); }
        body.dark #main .workspace-profile-link:hover, body.dark .workspace-topbar .burger-btn:hover { border-color: #465771; background: var(--workspace-hover); color: #d3deff; }
        body.dark #main .dataTable-top, body.dark #main .dataTable-bottom { color: var(--workspace-muted); }
        body.dark #main .dataTable-pagination a { border-color: var(--workspace-border); background: var(--workspace-surface); color: var(--workspace-muted); }
        body.dark #main .dataTable-pagination .active a { border-color: #536dc0; background: #536dc0; color: #fff; }
        @media print {
            body, #app, #main, #main .card, #main .card-header { background: #fff !important; color: #111 !important; }
            #main .table, #main .table tbody td { color: #111 !important; }
        }
        @media (prefers-reduced-motion: reduce) {
            #sidebar .sidebar-wrapper, #main .card { transition: none; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <script src="{{ asset('mazer/dist/assets/static/js/initTheme.js') }}"></script>
    @php
        $isPeopleAdmin = in_array(session('role'), ['HR', 'Admin'], true);
        $workspaceLinks = [
            ['label' => 'Dashboard', 'route' => 'dashboard', 'active' => 'dashboard', 'icon' => 'bi-grid'],
            ['label' => 'Tasks', 'route' => 'tasks.index', 'active' => 'tasks.*', 'icon' => 'bi-check2-square'],
            ['label' => 'Attendance', 'route' => 'presences.index', 'active' => 'presences.*', 'icon' => 'bi-calendar2-check'],
            ['label' => 'Payroll', 'route' => 'payrolls.index', 'active' => 'payrolls.*', 'icon' => 'bi-wallet2'],
            ['label' => 'Leave requests', 'route' => 'leave-requests.index', 'active' => 'leave-requests.*', 'icon' => 'bi-calendar2-minus'],
        ];
        $adminLinks = [
            ['label' => 'Employees', 'route' => 'employees.index', 'active' => 'employees.*', 'icon' => 'bi-people'],
            ['label' => 'Departments', 'route' => 'departments.index', 'active' => 'departments.*', 'icon' => 'bi-diagram-3'],
            ['label' => 'Roles', 'route' => 'roles.index', 'active' => 'roles.*', 'icon' => 'bi-person-badge'],
        ];
        $navigationLinks = $isPeopleAdmin ? array_merge(array_slice($workspaceLinks, 0, 2), $adminLinks, array_slice($workspaceLinks, 2)) : $workspaceLinks;
    @endphp

    <div id="app">
        <div id="sidebar">
            <div class="sidebar-wrapper active">
                <div class="sidebar-header">
                    <a href="{{ route('dashboard') }}" class="workspace-brand text-decoration-none">
                        <span class="workspace-brand-mark"><img src="{{ asset('hr-system-mark.svg') }}" alt=""></span>
                        <span>
                            <span class="workspace-brand-title d-block">HR System</span>
                            <span class="workspace-brand-subtitle d-block">People workspace</span>
                        </span>
                    </a>
                    <label class="workspace-theme-toggle" title="Switch between light and dark mode">
                        <span class="workspace-theme-label">Appearance</span>
                        <span class="workspace-theme-control">
                            <i class="bi bi-sun" aria-hidden="true"></i>
                            <span class="workspace-theme-switch">
                                <input type="checkbox" id="toggle-dark" aria-label="Toggle dark mode">
                                <span class="workspace-theme-track" aria-hidden="true"><span class="workspace-theme-thumb"></span></span>
                            </span>
                            <i class="bi bi-moon-stars" aria-hidden="true"></i>
                        </span>
                    </label>
                    <div class="sidebar-toggler x d-xl-none mt-3">
                        <a href="#" class="sidebar-hide d-block" aria-label="Close navigation"><i class="bi bi-x-lg"></i></a>
                    </div>
                </div>

                <div class="sidebar-menu">
                    <ul class="menu">
                        <li class="sidebar-title">Workspace</li>
                        @foreach ($navigationLinks as $link)
                            <li @class(['sidebar-item', 'active' => request()->routeIs($link['active'])])>
                                <a href="{{ route($link['route']) }}" class="sidebar-link">
                                    <i class="bi {{ $link['icon'] }}" aria-hidden="true"></i>
                                    <span>{{ $link['label'] }}</span>
                                </a>
                            </li>
                        @endforeach
                        <li class="sidebar-title mt-4">Account</li>
                        <li @class(['sidebar-item', 'active' => request()->routeIs('profile.edit')])>
                            <a href="{{ route('profile.edit') }}" class="sidebar-link">
                                <i class="bi bi-person-circle" aria-hidden="true"></i>
                                <span>My profile</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="sidebar-link sidebar-logout">
                                    <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                                    <span>Sign out</span>
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <main id="main">
            @php
                $workspaceUser = auth()->user();
                $workspaceUserName = $workspaceUser->name ?: $workspaceUser->email;
                $workspaceRole = session('role', 'Team member');
            @endphp
            <header class="workspace-topbar">
                <div class="workspace-topbar-left">
                    <a href="#" class="burger-btn d-block d-xl-none" aria-label="Open navigation"><i class="bi bi-list"></i></a>
                    <div>
                        <div class="workspace-topbar-label">HR System</div>
                        <div class="workspace-topbar-title">People workspace</div>
                    </div>
                </div>
                <div class="workspace-account">
                    <span class="workspace-account-avatar" aria-hidden="true">{{ strtoupper(substr($workspaceUserName, 0, 1)) }}</span>
                    <div class="workspace-account-details">
                        <div class="workspace-account-name">{{ $workspaceUserName }}</div>
                        <div class="workspace-account-role">{{ $workspaceRole }}</div>
                    </div>
                    <a href="{{ route('profile.edit') }}" class="workspace-profile-link" aria-label="Open my profile">
                        <i class="bi bi-person" aria-hidden="true"></i><span>Profile</span>
                    </a>
                </div>
            </header>
            @yield('content')
            <footer class="workspace-footer">
                <p>{{ now()->year }} &copy; HR System</p>
                <p>People workspace</p>
            </footer>
        </main>
    </div>

    <script src="{{ asset('mazer/dist/assets/static/js/components/dark.js') }}?v=2"></script>
    <script src="{{ asset('mazer/dist/assets/extensions/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('mazer/dist/assets/compiled/js/app.js') }}"></script>
    <script src="{{ asset('mazer/dist/assets/extensions/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset('mazer/dist/assets/extensions/chart.js/chart.umd.js') }}"></script>
    <script src="{{ asset('mazer/dist/assets/extensions/simple-datatables/umd/simple-datatables.js') }}"></script>
    <script src="{{ asset('mazer/dist/assets/static/js/pages/simple-datatables.js') }}"></script>
    @stack('scripts')
</body>
</html>
