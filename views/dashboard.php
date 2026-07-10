<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['id_usuario'])) { header("Location: login.php"); exit(); }

require_once __DIR__ . "/../controllers/UsuarioController.php";
require_once __DIR__ . "/../controllers/ClienteController.php";
require_once __DIR__ . "/../controllers/ProyectoController.php";

$usuarioCtrl  = new UsuarioController();
$clienteCtrl  = new ClienteController();
$proyectoCtrl = new ProyectoController();

$usuarios  = $usuarioCtrl->listar();
$clientes  = $clienteCtrl->listar();
$proyectos = $proyectoCtrl->listar();

$modulo = $_GET['modulo'] ?? 'inicio';
$success = $_GET['success'] ?? '';
$error   = $_GET['error'] ?? '';

$estados_proyecto = ['PLANIFICACION','EN_PROGRESO','EN_PAUSA','COMPLETADO','CANCELADO'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TecnoSoluciones — Panel de Control</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg:        #0a0c10;
            --bg2:       #0f1117;
            --bg3:       #161922;
            --border:    #1e2230;
            --border2:   #262c3d;
            --accent:    #3b82f6;
            --accent-h:  #2563eb;
            --accent-s:  rgba(59,130,246,.12);
            --green:     #22c55e;
            --yellow:    #eab308;
            --red:       #ef4444;
            --text:      #f1f5f9;
            --text2:     #cbd5e1;
            --text3:     #64748b;
            --card:      #0d1018;
            --card2:     #111520;
            --radius:    10px;
            --radius2:   7px;
            --shadow:    0 4px 32px rgba(0,0,0,.6);
            --shadow2:   0 1px 6px rgba(0,0,0,.4);
            --font-head: 'Plus Jakarta Sans', sans-serif;
            --font-body: 'Manrope', sans-serif;
            --sidebar-w: 248px;
            /* stat icons */
            --icon-opacity: .18;
            --icon-filter: none;
            /* theme toggle icon */
            --theme-icon: '☀️';
        }

        /* ── MODO CLARO ── */
        @media (prefers-color-scheme: light) {
            :root {
                --bg:        #f0f4f8;
                --bg2:       #ffffff;
                --bg3:       #f1f5f9;
                --border:    #e2e8f0;
                --border2:   #cbd5e1;
                --accent:    #2563eb;
                --accent-h:  #1d4ed8;
                --accent-s:  rgba(37,99,235,.08);
                --green:     #16a34a;
                --yellow:    #ca8a04;
                --red:       #dc2626;
                --text:      #0f172a;
                --text2:     #334155;
                --text3:     #64748b;
                --card:      #ffffff;
                --card2:     #f8fafc;
                --shadow:    0 4px 24px rgba(0,0,0,.08);
                --shadow2:   0 1px 4px rgba(0,0,0,.06);
                --icon-opacity: .12;
                --icon-filter: invert(1) brightness(.3);
                --theme-icon: '🌙';
            }
            body { color-scheme: light; }
            ::-webkit-scrollbar-track { background: var(--bg3); }
            tbody tr:hover { background: rgba(0,0,0,.025); }
            .topbar { background: rgba(255,255,255,.9); }
            .modal { background: rgba(0,0,0,.35); }
        }

        /* ── Clase manual para override con botón ── */
        html[data-theme="light"] {
            --bg:        #f0f4f8;
            --bg2:       #ffffff;
            --bg3:       #f1f5f9;
            --border:    #e2e8f0;
            --border2:   #cbd5e1;
            --accent:    #2563eb;
            --accent-h:  #1d4ed8;
            --accent-s:  rgba(37,99,235,.08);
            --green:     #16a34a;
            --yellow:    #ca8a04;
            --red:       #dc2626;
            --text:      #0f172a;
            --text2:     #334155;
            --text3:     #64748b;
            --card:      #ffffff;
            --card2:     #f8fafc;
            --shadow:    0 4px 24px rgba(0,0,0,.08);
            --shadow2:   0 1px 4px rgba(0,0,0,.06);
            --icon-opacity: .12;
        }
        html[data-theme="light"] body { color-scheme: light; }
        html[data-theme="light"] tbody tr:hover { background: rgba(0,0,0,.025); }
        html[data-theme="light"] .topbar { background: rgba(255,255,255,.9); }
        html[data-theme="light"] .modal  { background: rgba(0,0,0,.35); }

        html[data-theme="dark"] {
            --bg:        #0a0c10;
            --bg2:       #0f1117;
            --bg3:       #161922;
            --border:    #1e2230;
            --border2:   #262c3d;
            --accent:    #3b82f6;
            --accent-h:  #2563eb;
            --green:     #22c55e;
            --yellow:    #eab308;
            --red:       #ef4444;
            --text:      #f1f5f9;
            --text2:     #cbd5e1;
            --text3:     #64748b;
            --card:      #0d1018;
            --card2:     #111520;
            --shadow:    0 4px 32px rgba(0,0,0,.6);
            --icon-opacity: .18;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body {
            font-family: var(--font-body);
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            overflow-x: hidden;
        }

        /* ── SCROLLBAR ── */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: var(--bg); }
        ::-webkit-scrollbar-thumb { background: var(--border2); border-radius: 3px; }

        /* ── SIDEBAR ── */
        .sidebar {
            width: var(--sidebar-w);
            min-height: 100vh;
            background: var(--bg2);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0;
            z-index: 100;
            transition: transform .3s;
        }
        .sidebar-logo {
            padding: 28px 24px 20px;
            border-bottom: 1px solid var(--border);
        }
        .sidebar-logo .brand {
            font-family: var(--font-head);
            font-size: 1rem;
            font-weight: 800;
            letter-spacing: -.01em;
            color: var(--text);
            line-height: 1.2;
        }
        .sidebar-logo .brand span { color: var(--accent); }
        .sidebar-logo .sub {
            font-size: .7rem;
            color: var(--text3);
            letter-spacing: .12em;
            text-transform: uppercase;
            margin-top: 4px;
        }

        .sidebar-nav { padding: 16px 12px; flex: 1; }
        .nav-label {
            font-size: .65rem;
            font-weight: 600;
            letter-spacing: .15em;
            text-transform: uppercase;
            color: var(--text3);
            padding: 10px 12px 6px;
        }
        .nav-item {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 10px 14px;
            border-radius: var(--radius2);
            color: var(--text2);
            text-decoration: none;
            font-size: .88rem;
            font-weight: 500;
            cursor: pointer;
            transition: all .18s;
            margin-bottom: 2px;
        }
        .nav-item:hover { background: var(--bg3); color: var(--text); }
        .nav-item.active {
            background: rgba(37,99,235,.1);
            color: #60a5fa;
            border: 1px solid rgba(37,99,235,.18);
        }
        .nav-item .icon {
            width: 18px; height: 18px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }

        .sidebar-user {
            margin: 0 12px 16px;
            padding: 14px;
            background: var(--bg3);
            border: 1px solid var(--border);
            border-radius: var(--radius2);
        }
        .sidebar-user .u-name {
            font-weight: 600;
            font-size: .88rem;
            color: var(--text);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .sidebar-user .u-role {
            font-size: .72rem;
            color: var(--text3);
            margin-top: 2px;
        }
        .sidebar-user .u-logout {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 10px;
            font-size: .78rem;
            color: var(--red);
            text-decoration: none;
            cursor: pointer;
            transition: opacity .2s;
        }
        .sidebar-user .u-logout:hover { opacity: .7; }

        /* ── MAIN ── */
        .main {
            margin-left: var(--sidebar-w);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* ── TOPBAR ── */
        .topbar {
            height: 60px;
            background: rgba(13,15,20,.8);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            position: sticky;
            top: 0;
            z-index: 50;
        }
        .topbar-title {
            font-family: var(--font-head);
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--text);
        }
        .topbar-right { display: flex; align-items: center; gap: 14px; }
        .topbar-badge {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            background: var(--bg3);
            border: 1px solid var(--border);
            border-radius: 20px;
            font-size: .8rem;
            color: var(--text2);
        }
        .topbar-badge .dot {
            width: 7px; height: 7px;
            background: var(--green);
            border-radius: 50%;
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%,100% { opacity: 1; }
            50% { opacity: .4; }
        }

        /* ── PAGE CONTENT ── */
        .page-content { padding: 28px; flex: 1; }

        /* ── TOAST ── */
        .toast {
            position: fixed;
            top: 72px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 9999;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 13px 22px;
            border-radius: var(--radius2);
            font-size: .88rem;
            font-weight: 600;
            box-shadow: 0 8px 32px rgba(0,0,0,.2);
            max-width: 460px;
            min-width: 260px;
            animation: toastIn .3s ease forwards, toastOut .4s ease 3.2s forwards;
        }
        .toast.success {
            background: #f0fdf4;
            border: 1px solid #86efac;
            color: #15803d;
        }
        .toast.error {
            background: #fef2f2;
            border: 1px solid #fca5a5;
            color: #b91c1c;
        }
        html[data-theme="dark"] .toast.success {
            background: rgba(22,163,74,.12);
            border: 1px solid rgba(22,163,74,.3);
            color: #4ade80;
        }
        @media (prefers-color-scheme: dark) {
            .toast.success {
                background: rgba(22,163,74,.12);
                border: 1px solid rgba(22,163,74,.3);
                color: #4ade80;
            }
        }
        html[data-theme="dark"] .toast.error {
            background: rgba(220,38,38,.12);
            border: 1px solid rgba(220,38,38,.3);
            color: #f87171;
        }
        @keyframes toastIn  { from { opacity:0; transform: translateX(-50%) translateY(-10px); } to { opacity:1; transform: translateX(-50%) translateY(0); } }
        @keyframes toastOut { from { opacity:1; } to { opacity:0; pointer-events:none; } }

        /* ── SECTION HEADER ── */
        .section-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 12px;
        }
        .section-header h1 {
            font-family: var(--font-head);
            font-size: 1.6rem;
            font-weight: 800;
            color: var(--text);
            letter-spacing: -.03em;
        }
        .section-header p {
            font-size: .85rem;
            color: var(--text3);
            margin-top: 3px;
        }

        /* ── BUTTONS ── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 18px;
            border-radius: var(--radius2);
            font-family: var(--font-body);
            font-size: .85rem;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: all .18s;
            text-decoration: none;
        }
        .btn-primary {
            background: var(--accent);
            color: #fff;
        }
        .btn-primary:hover { background: var(--accent-h); transform: translateY(-1px); box-shadow: 0 4px 16px rgba(37,99,235,.3); }
        .btn-ghost {
            background: transparent;
            border: 1px solid var(--border2);
            color: var(--text2);
        }
        .btn-ghost:hover { background: var(--bg3); color: var(--text); }
        .btn-danger { background: rgba(239,68,68,.12); border: 1px solid rgba(239,68,68,.25); color: var(--red); }
        .btn-danger:hover { background: rgba(239,68,68,.2); }
        .btn-sm { padding: 6px 12px; font-size: .78rem; }
        .btn-icon { padding: 7px; border-radius: 7px; }

        /* ── STAT CARDS ── */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 28px;
        }
        .stat-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 22px;
            position: relative;
            overflow: hidden;
            transition: transform .2s, border-color .2s;
        }
        .stat-card:hover { transform: translateY(-2px); border-color: var(--border2); }
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 2px;
        }
        .stat-card.blue::before  { background: linear-gradient(90deg, #2563eb, #3b82f6); }
        .stat-card.green::before { background: linear-gradient(90deg, #16a34a, #22c55e); }
        .stat-card.yellow::before{ background: linear-gradient(90deg, #ca8a04, #eab308); }
        .stat-card.cyan::before  { background: linear-gradient(90deg, #0369a1, #0ea5e9); }
        .stat-card .value {
            font-family: var(--font-head);
            font-size: 2.4rem;
            font-weight: 800;
            color: var(--text);
            line-height: 1;
        }
        .stat-card .icon-bg {
            position: absolute;
            right: 18px; top: 50%;
            transform: translateY(-50%);
            opacity: var(--icon-opacity);
            font-size: 3.5rem;
        }
        /* stat card label más visible */
        .stat-card .label {
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: var(--text2);
            margin-bottom: 10px;
        }
        .stat-card .sub {
            font-size: .78rem;
            color: var(--text2);
            margin-top: 6px;
        }

        /* ── TABLE ── */
        .table-wrap {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            overflow: hidden;
        }
        .table-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
            gap: 12px;
            flex-wrap: wrap;
        }
        .table-toolbar .t-title {
            font-family: var(--font-head);
            font-size: .95rem;
            font-weight: 700;
            color: var(--text);
        }
        .search-box {
            display: flex;
            align-items: center;
            gap: 8px;
            background: var(--bg3);
            border: 1px solid var(--border);
            border-radius: var(--radius2);
            padding: 7px 12px;
        }
        .search-box input {
            background: none;
            border: none;
            outline: none;
            color: var(--text);
            font-family: var(--font-body);
            font-size: .83rem;
            width: 180px;
        }
        .search-box input::placeholder { color: var(--text3); }
        .search-box svg { color: var(--text3); flex-shrink: 0; }

        table { width: 100%; border-collapse: collapse; }
        thead { background: var(--bg3); }
        th {
            padding: 11px 16px;
            text-align: left;
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: var(--text3);
            white-space: nowrap;
        }
        tbody tr {
            border-top: 1px solid var(--border);
            transition: background .15s;
        }
        tbody tr:hover { background: rgba(255,255,255,.018); }
        td {
            padding: 13px 16px;
            font-size: .85rem;
            color: var(--text2);
            vertical-align: middle;
        }
        td strong { color: var(--text); font-weight: 600; }
        .td-actions { display: flex; gap: 6px; align-items: center; }

        /* ── BADGES ── */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .04em;
            text-transform: uppercase;
        }
        .badge::before { content: ''; width: 5px; height: 5px; border-radius: 50%; background: currentColor; }
        .badge-green  { background: rgba(22,163,74,.1);  color: #4ade80; border: 1px solid rgba(22,163,74,.15); }
        .badge-blue   { background: rgba(37,99,235,.1);  color: #93c5fd; border: 1px solid rgba(37,99,235,.18); }
        .badge-yellow { background: rgba(202,138,4,.1);  color: #fcd34d; border: 1px solid rgba(202,138,4,.15); }
        .badge-red    { background: rgba(220,38,38,.1);  color: #fca5a5; border: 1px solid rgba(220,38,38,.15); }
        .badge-gray   { background: rgba(71,85,105,.1);  color: var(--text3); border: 1px solid rgba(71,85,105,.15); }
        .badge-purple { background: rgba(124,58,237,.1); color: #c4b5fd; border: 1px solid rgba(124,58,237,.15); }

        /* ── ROLE BADGE ── */
        .role-pill {
            display: inline-flex;
            align-items: center;
            padding: 3px 10px;
            border-radius: 4px;
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
        }
        .role-pill.admin   { background: rgba(37,99,235,.12);  color: #93c5fd; }
        .role-pill.gestor  { background: rgba(124,58,237,.12); color: #c4b5fd; }
        .role-pill.default { background: var(--bg3); color: var(--text3); }

        /* ── AVATAR ── */
        .avatar {
            width: 30px; height: 30px;
            border-radius: 50%;
            font-family: var(--font-head);
            font-size: .72rem;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            color: #ffffff !important;
            flex-shrink: 0;
            text-shadow: 0 1px 2px rgba(0,0,0,.4);
            letter-spacing: .02em;
        }

        /* ── MODAL ── */
        .modal {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 500;
            background: rgba(0,0,0,.65);
            backdrop-filter: blur(6px);
            align-items: center;
            justify-content: center;
            padding: 20px;
            opacity: 0;
            transition: opacity .25s;
        }
        .modal.active { opacity: 1; }
        .modal-box {
            background: var(--card2);
            border: 1px solid var(--border2);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            width: 100%;
            max-width: 540px;
            max-height: 90vh;
            overflow-y: auto;
            transform: translateY(10px) scale(.98);
            transition: transform .25s;
        }
        .modal.active .modal-box { transform: translateY(0) scale(1); }
        .modal-box.wide { max-width: 680px; }
        .modal-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 24px;
            border-bottom: 1px solid var(--border);
        }
        .modal-head h2 {
            font-family: var(--font-head);
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--text);
        }
        .modal-close {
            width: 30px; height: 30px;
            display: flex; align-items: center; justify-content: center;
            border-radius: 6px;
            background: var(--bg3);
            border: 1px solid var(--border);
            color: var(--text2);
            cursor: pointer;
            transition: all .15s;
            font-size: 1.1rem;
            line-height: 1;
        }
        .modal-close:hover { background: var(--border); color: var(--text); }
        .modal-body { padding: 24px; }
        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding: 16px 24px;
            border-top: 1px solid var(--border);
        }

        /* ── FORM ── */
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .form-grid .full { grid-column: 1 / -1; }
        .form-group { display: flex; flex-direction: column; gap: 6px; }
        .form-group label {
            font-size: .75rem;
            font-weight: 600;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: var(--text3);
        }
        .form-group input,
        .form-group select,
        .form-group textarea {
            background: var(--bg3);
            border: 1px solid var(--border2);
            border-radius: var(--radius2);
            color: var(--text);
            font-family: var(--font-body);
            font-size: .875rem;
            padding: 10px 13px;
            outline: none;
            transition: border-color .18s, box-shadow .18s;
            width: 100%;
        }
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(79,126,255,.12);
        }
        .form-group input:read-only { opacity: .55; cursor: not-allowed; }
        .form-group textarea { resize: vertical; min-height: 80px; }
        .form-group select option { background: var(--bg2); }

        /* ── DANGER MODAL ── */
        .danger-icon {
            width: 56px; height: 56px;
            border-radius: 50%;
            background: rgba(239,68,68,.1);
            border: 2px solid rgba(239,68,68,.25);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem;
            margin: 0 auto 16px;
        }

        /* ── THEME TOGGLE ── */
        .btn-theme {
            width: 34px; height: 34px;
            display: flex; align-items: center; justify-content: center;
            border-radius: var(--radius2);
            background: var(--bg3);
            border: 1px solid var(--border);
            cursor: pointer;
            font-size: 1rem;
            transition: all .2s;
            flex-shrink: 0;
        }
        .btn-theme:hover { background: var(--border2); }

        /* ── PDF BUTTON ── */
        .btn-pdf {
            background: rgba(239,68,68,.1);
            border: 1px solid rgba(239,68,68,.2);
            color: #fca5a5;
        }
        .btn-pdf:hover { background: rgba(239,68,68,.18); color: #f87171; }

        /* ── TABLE HEADER más visible ── */
        th { color: var(--text2) !important; }

        /* ── WELCOME BAR actualizado ── */
        .welcome-bar {
            background: linear-gradient(135deg, rgba(59,130,246,.07) 0%, rgba(139,92,246,.07) 100%);
            border: 1px solid rgba(59,130,246,.15);
            border-radius: var(--radius);
            padding: 24px 28px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }
        .welcome-bar h2 {
            font-family: var(--font-head);
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--text);
        }
        .welcome-bar p { font-size: .85rem; color: var(--text2); margin-top: 4px; }

        .proj-status-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 12px;
            margin-bottom: 24px;
        }
        .proj-status-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius2);
            padding: 18px 16px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .proj-status-card::after {
            content: '';
            position: absolute;
            bottom: 0; left: 0; right: 0;
            height: 3px;
        }
        .proj-status-card.s-plan::after   { background: #3b82f6; }
        .proj-status-card.s-prog::after   { background: #22c55e; }
        .proj-status-card.s-pausa::after  { background: #eab308; }
        .proj-status-card.s-done::after   { background: #8b5cf6; }
        .proj-status-card.s-cancel::after { background: #ef4444; }
        .proj-status-card .n {
            font-family: var(--font-head);
            font-size: 2rem;
            font-weight: 800;
            color: var(--text);
            line-height: 1;
        }
        .proj-status-card.s-plan   .n { color: #60a5fa; }
        .proj-status-card.s-prog   .n { color: #4ade80; }
        .proj-status-card.s-pausa  .n { color: #fbbf24; }
        .proj-status-card.s-done   .n { color: #a78bfa; }
        .proj-status-card.s-cancel .n { color: #f87171; }
        .proj-status-card .l {
            font-size: .73rem;
            font-weight: 600;
            color: var(--text2);
            margin-top: 6px;
            text-transform: uppercase;
            letter-spacing: .06em;
        }

        /* ── RECENT TABLE on inicio ── */
        .mini-table { font-size: .82rem; }
        .mini-table td { padding: 10px 16px; }

        /* ── EMPTY STATE ── */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text3);
        }
        .empty-state .emoji { font-size: 2.5rem; margin-bottom: 12px; }
        .empty-state p { font-size: .88rem; }

        /* ── PAGINATION ── */
        .table-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 20px;
            border-top: 1px solid var(--border);
            font-size: .78rem;
            color: var(--text3);
        }
    </style>
</head>
<body>

<?php
/* ── Toast messages ── */
$toast = '';
$toastType = '';
if ($success) {
    $msgs = [
        // usuarios
        'usuario_creado'       => 'Usuario registrado correctamente.',
        'usuario_actualizado'  => 'Usuario actualizado correctamente.',
        'usuario_eliminado'    => 'Usuario eliminado correctamente.',
        // clientes
        'registrado'           => 'Cliente registrado correctamente.',
        'actualizado'          => 'Cliente actualizado correctamente.',
        'cliente_eliminado'    => 'Cliente eliminado correctamente.',
        'usuario_eliminado'    => 'Registro eliminado correctamente.',
        // proyectos
        'proyecto_registrado'  => 'Proyecto creado correctamente.',
        'proyecto_actualizado' => 'Proyecto actualizado correctamente.',
        'proyecto_eliminado'   => 'Proyecto eliminado correctamente.',
        // perfil
        'perfil_actualizado'   => 'Perfil actualizado correctamente.',
    ];
    $toast = $msgs[$success] ?? 'Operación realizada correctamente.';
    $toastType = 'success';
}
if ($error) {
    $msgs = [
        'duplicado'            => 'Ya existe un registro con ese dato.',
        'registro_fallido'     => 'No se pudo registrar. Intenta de nuevo.',
        'actualizacion_fallida'=> 'No se pudo actualizar.',
        'eliminacion_fallida'  => 'No se pudo eliminar el registro.',
        'fallo_en_bd'          => 'Error en la base de datos.',
        'error_sistema'        => 'Error del sistema. Intenta de nuevo.',
        'correo_duplicado'     => 'Este correo ya está registrado por otro usuario.',
        'campos_vacios'        => 'Completa todos los campos obligatorios.',
    ];
    $toast = $msgs[$error] ?? 'Ocurrió un error.';
    $toastType = 'error';
}

function estadoBadge($estado) {
    $map = [
        'PLANIFICACION' => ['badge-blue',   '📋 Planificación'],
        'EN_PROGRESO'   => ['badge-green',  '▶ En progreso'],
        'EN_PAUSA'      => ['badge-yellow', '⏸ En pausa'],
        'COMPLETADO'    => ['badge-purple', '✓ Completado'],
        'CANCELADO'     => ['badge-red',    '✕ Cancelado'],
    ];
    [$cls, $lbl] = $map[$estado] ?? ['badge-gray', $estado];
    return "<span class='badge $cls'>$lbl</span>";
}

function rolPill($rol) {
    if ($rol === 'Administrador') return "<span class='role-pill admin'>Admin</span>";
    if ($rol === 'Gestor de Proyectos') return "<span class='role-pill gestor'>Gestor</span>";
    return "<span class='role-pill default'>$rol</span>";
}

function initials($nombre, $apellidos='') {
    $a = mb_substr($nombre,0,1,'UTF-8');
    $b = $apellidos ? mb_substr($apellidos,0,1,'UTF-8') : '';
    return strtoupper($a.$b);
}

$pageTitles = [
    'inicio'    => 'Panel de Control',
    'clientes'  => 'Clientes',
    'proyectos' => 'Proyectos',
    'usuarios'  => 'Usuarios',
];
$pageTitle = $pageTitles[$modulo] ?? 'Dashboard';
?>

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="sidebar-logo">
        <div class="brand">Tecno<span>Soluciones</span></div>
        <div class="sub">Gestión de Proyectos</div>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-label">Principal</div>
        <a href="?modulo=inicio" class="nav-item <?= $modulo==='inicio' ? 'active' : '' ?>">
            <span class="icon">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
            </span>
            Inicio
        </a>

        <div class="nav-label" style="margin-top:8px">Gestión</div>
        <a href="?modulo=clientes" class="nav-item <?= $modulo==='clientes' ? 'active' : '' ?>">
            <span class="icon">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </span>
            Clientes
            <span style="margin-left:auto;background:var(--bg3);border:1px solid var(--border);color:var(--text3);font-size:.65rem;padding:1px 7px;border-radius:10px;"><?= count($clientes) ?></span>
        </a>
        <a href="?modulo=proyectos" class="nav-item <?= $modulo==='proyectos' ? 'active' : '' ?>">
            <span class="icon">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
            </span>
            Proyectos
            <span style="margin-left:auto;background:var(--bg3);border:1px solid var(--border);color:var(--text3);font-size:.65rem;padding:1px 7px;border-radius:10px;"><?= count($proyectos) ?></span>
        </a>
        <?php if ($_SESSION['rol'] === 'Administrador'): ?>
        <a href="?modulo=usuarios" class="nav-item <?= $modulo==='usuarios' ? 'active' : '' ?>">
            <span class="icon">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </span>
            Usuarios
            <span style="margin-left:auto;background:var(--bg3);border:1px solid var(--border);color:var(--text3);font-size:.65rem;padding:1px 7px;border-radius:10px;"><?= count($usuarios) ?></span>
        </a>
        <?php endif; ?>
    </nav>

    <div class="sidebar-user">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:6px;">
            <div class="avatar"><?= initials($_SESSION['nombre'], $_SESSION['apellidos']) ?></div>
            <div>
                <div class="u-name"><?= htmlspecialchars($_SESSION['nombre'].' '.$_SESSION['apellidos']) ?></div>
                <div class="u-role"><?= htmlspecialchars($_SESSION['rol']) ?></div>
            </div>
        </div>
        <a href="../controllers/LoginController.php?accion=logout" class="u-logout">
            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
            Cerrar sesión
        </a>
        <button id="btn-mi-perfil" onclick="abrirPerfil()" style="display:flex;align-items:center;gap:6px;margin-top:8px;font-size:.78rem;color:var(--accent);background:none;border:none;cursor:pointer;padding:0;font-family:var(--font-body);transition:opacity .2s;" onmouseover="this.style.opacity='.7'" onmouseout="this.style.opacity='1'">
            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
            Mi Perfil
        </button>
    </div>
</aside>

<!-- MAIN -->
<div class="main">
    <!-- TOPBAR -->
    <header class="topbar">
        <div class="topbar-title"><?= $pageTitle ?></div>
        <div class="topbar-right">
            <!-- Botón Reporte PDF → ReporteController -->
            <a href="../controllers/ReporteController.php?generar=1"
               target="_blank"
               class="btn btn-pdf btn-sm">
                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                Generar Reporte
            </a>
            <!-- Toggle tema -->
            <button class="btn-theme" id="btn-theme" title="Cambiar tema" onclick="toggleTheme()">🌙</button>
            <div class="topbar-badge">
                <span class="dot"></span>
                Sistema activo
            </div>
            <div style="font-size:.8rem;color:var(--text2);"><?= date('d M Y') ?></div>
        </div>
    </header>

    <div class="page-content">

        <?php if ($toast): ?>
        <div class="toast <?= $toastType ?>">
            <?php if ($toastType === 'success'): ?>
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="9 12 11 14 15 10"/></svg>
            <?php else: ?>
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <?php endif; ?>
            <?= htmlspecialchars($toast) ?>
        </div>
        <?php endif; ?>

        <!-- Modulo de inicio -->
        <?php if ($modulo === 'inicio'): ?>
        
        <div class="welcome-bar">
            <div>
                <h2>Bienvenido, <?= htmlspecialchars($_SESSION['nombre']) ?> 👋</h2>
                <p>Aquí tienes un resumen de la actividad del sistema.</p>
            </div>
        </div>

        <!-- Estados -->
        <div class="stats-grid">
            <div class="stat-card blue">
                <div class="label">Proyectos Totales</div>
                <div class="value"><?= count($proyectos) ?></div>
                <div class="sub">Registrados en el sistema</div>
                <div class="icon-bg">📁</div>
            </div>
            <div class="stat-card green">
                <div class="label">En Progreso</div>
                <div class="value"><?= count(array_filter($proyectos, fn($p) => $p['estado']==='EN_PROGRESO')) ?></div>
                <div class="sub">Proyectos activos ahora</div>
                <div class="icon-bg">▶</div>
            </div>
            <div class="stat-card yellow">
                <div class="label">Clientes</div>
                <div class="value"><?= count($clientes) ?></div>
                <div class="sub">Empresas registradas</div>
                <div class="icon-bg">🏢</div>
            </div>
            <div class="stat-card cyan">
                <div class="label">Usuarios</div>
                <div class="value"><?= count($usuarios) ?></div>
                <div class="sub">Miembros del equipo</div>
                <div class="icon-bg">👥</div>
            </div>
        </div>

        <!-- Estado de proyectos -->
        <?php
        $byEstado = [];
        foreach ($estados_proyecto as $e) {
            $byEstado[$e] = count(array_filter($proyectos, fn($p) => $p['estado']===$e));
        }
        $eLbls  = ['PLANIFICACION'=>'Planificación','EN_PROGRESO'=>'En progreso','EN_PAUSA'=>'En pausa','COMPLETADO'=>'Completado','CANCELADO'=>'Cancelado'];
        $eCls   = ['PLANIFICACION'=>'s-plan','EN_PROGRESO'=>'s-prog','EN_PAUSA'=>'s-pausa','COMPLETADO'=>'s-done','CANCELADO'=>'s-cancel'];
        ?>
        <div class="proj-status-grid">
            <?php foreach ($byEstado as $est => $cnt): ?>
            <div class="proj-status-card <?= $eCls[$est] ?>">
                <div class="n"><?= $cnt ?></div>
                <div class="l"><?= $eLbls[$est] ?></div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Proyectos recientes -->
        <div class="table-wrap">
            <div class="table-toolbar">
                <div class="t-title">Proyectos Recientes</div>
                <a href="?modulo=proyectos" class="btn btn-ghost btn-sm">Ver todos →</a>
            </div>
            <table class="mini-table">
                <thead>
                    <tr>
                        <th>Proyecto</th>
                        <th>Cliente</th>
                        <th>Asignado</th>
                        <th>Estado</th>
                        <th>Fecha fin</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $recientes = array_slice(array_reverse($proyectos), 0, 5);
                    foreach ($recientes as $p): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($p['nombre_proyecto']) ?></strong></td>
                        <td><?= htmlspecialchars($p['cliente_nombre']) ?></td>
                        <td><?= htmlspecialchars($p['usuario_nombre']) ?></td>
                        <td><?= estadoBadge($p['estado']) ?></td>
                        <td><?= $p['fecha_fin_estimada'] ? date('d/m/Y', strtotime($p['fecha_fin_estimada'])) : '<span style="color:var(--text3)">—</span>' ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (!$recientes): ?>
                    <tr><td colspan="5"><div class="empty-state"><div class="emoji">📭</div><p>Sin proyectos aún</p></div></td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>


        <!-- Modulo de Clientes -->
        <?php elseif ($modulo === 'clientes'): ?>

        <div class="section-header">
            <div>
                <h1>Clientes</h1>
                <p><?= count($clientes) ?> empresa<?= count($clientes)!=1?'s':'' ?> registrada<?= count($clientes)!=1?'s':'' ?></p>
            </div>
            <button id="btn-registrar-cliente" class="btn btn-primary">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Nuevo Cliente
            </button>
        </div>

        <div class="table-wrap">
            <div class="table-toolbar">
                <div class="t-title">Directorio de Clientes</div>
                <div class="search-box">
                    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="text" id="search-cli" placeholder="Buscar cliente...">
                </div>
            </div>
            <table id="tabla-clientes">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Empresa / Razón Social</th>
                        <th>DNI / RUC</th>
                        <th>Teléfono</th>
                        <th>Correo</th>
                        <th>Dirección</th>
                        <th>Registrado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($clientes): foreach ($clientes as $c): ?>
                    <tr>
                        <td style="color:var(--text3);font-size:.75rem;"><?= $c['id_cliente'] ?></td>
                        <td>
                            <div style="display:flex;align-items:center;gap:10px;">
                                <div class="avatar" style="background:linear-gradient(135deg,#059669,#10b981);color:#fff !important;"><?= mb_substr($c['razon_social'],0,1,'UTF-8') ?></div>
                                <strong><?= htmlspecialchars($c['razon_social']) ?></strong>
                            </div>
                        </td>
                        <td><?= htmlspecialchars($c['dni']) ?></td>
                        <td><?= htmlspecialchars($c['telefono']) ?></td>
                        <td style="font-size:.8rem;"><?= htmlspecialchars($c['correo']) ?></td>
                        <td style="font-size:.8rem;max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= htmlspecialchars($c['direccion']) ?></td>
                        <td style="font-size:.78rem;color:var(--text3);"><?= date('d/m/Y', strtotime($c['fecha_creacion'])) ?></td>
                        <td>
                            <div class="td-actions">
                                <button class="btn btn-ghost btn-sm btn-ver-cliente"
                                    data-id="<?= $c['id_cliente'] ?>"
                                    data-nombre="<?= htmlspecialchars($c['razon_social'],ENT_QUOTES) ?>"
                                    data-dni="<?= htmlspecialchars($c['dni'],ENT_QUOTES) ?>"
                                    data-telefono="<?= htmlspecialchars($c['telefono'],ENT_QUOTES) ?>"
                                    data-correo="<?= htmlspecialchars($c['correo'],ENT_QUOTES) ?>"
                                    data-direccion="<?= htmlspecialchars($c['direccion'],ENT_QUOTES) ?>"
                                    data-creacion="<?= htmlspecialchars($c['fecha_creacion']??'',ENT_QUOTES) ?>"
                                    data-modificacion="<?= htmlspecialchars($c['fecha_modificacion']??'',ENT_QUOTES) ?>">
                                    Editar
                                </button>
                                <a href="#" class="btn btn-danger btn-sm btn-eliminar-trigger"
                                    data-url="?modulo=clientes&eliminar_cliente=<?= $c['id_cliente'] ?>"
                                    data-tipo="cliente">
                                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr><td colspan="8"><div class="empty-state"><div class="emoji">🏢</div><p>No hay clientes registrados</p></div></td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
            <div class="table-footer">
                <span id="cli-count"><?= count($clientes) ?> registros</span>
            </div>
        </div>


        <!-- Modulos de Proxecto -->
        <?php elseif ($modulo === 'proyectos'): ?>

        <div class="section-header">
            <div>
                <h1>Proyectos</h1>
                <p><?= count($proyectos) ?> proyecto<?= count($proyectos)!=1?'s':'' ?> en el sistema</p>
            </div>
            <button id="btn-registrar-proyecto" class="btn btn-primary">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Nuevo Proyecto
            </button>
        </div>

        <div class="table-wrap">
            <div class="table-toolbar">
                <div class="t-title">Listado de Proyectos</div>
                <div class="search-box">
                    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="text" id="search-proy" placeholder="Buscar proyecto...">
                </div>
            </div>
            <table id="tabla-proyectos">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Proyecto</th>
                        <th>Cliente</th>
                        <th>Responsable</th>
                        <th>Estado</th>
                        <th>Inicio</th>
                        <th>Fecha Fin</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($proyectos): foreach ($proyectos as $p): ?>
                    <tr>
                        <td style="color:var(--text3);font-size:.75rem;"><?= $p['id_proyecto'] ?></td>
                        <td>
                            <strong><?= htmlspecialchars($p['nombre_proyecto']) ?></strong>
                            <?php if ($p['descripcion']): ?>
                            <div style="font-size:.75rem;color:var(--text3);margin-top:2px;max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= htmlspecialchars($p['descripcion']) ?></div>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($p['cliente_nombre']) ?></td>
                        <td>
                            <div style="display:flex;align-items:center;gap:8px;">
                                <div class="avatar" style="background:linear-gradient(135deg,#7c3aed,#2563eb);width:26px;height:26px;font-size:.65rem;color:#fff !important;"><?= initials($p['usuario_nombre']) ?></div>
                                <span style="font-size:.83rem;"><?= htmlspecialchars($p['usuario_nombre']) ?></span>
                            </div>
                        </td>
                        <td><?= estadoBadge($p['estado']) ?></td>
                        <td style="font-size:.8rem;color:var(--text3);"><?= date('d/m/Y', strtotime($p['fecha_inicio'])) ?></td>
                        <td style="font-size:.8rem;color:var(--text3);"><?= $p['fecha_fin_estimada'] ? date('d/m/Y', strtotime($p['fecha_fin_estimada'])) : '—' ?></td>
                        <td>
                            <div class="td-actions">
                                <button class="btn btn-ghost btn-sm btn-ver-proyecto"
                                    data-id="<?= $p['id_proyecto'] ?>"
                                    data-nombre="<?= htmlspecialchars($p['nombre_proyecto'],ENT_QUOTES) ?>"
                                    data-descripcion="<?= htmlspecialchars($p['descripcion'],ENT_QUOTES) ?>"
                                    data-fecha-inicio="<?= $p['fecha_inicio'] ?>"
                                    data-fecha-fin-estimada="<?= $p['fecha_fin_estimada'] ?>"
                                    data-estado="<?= $p['estado'] ?>"
                                    data-cliente="<?= htmlspecialchars($p['cliente_nombre'],ENT_QUOTES) ?>"
                                    data-id-usuario="<?= $p['id_personal_asignado'] ?>">
                                    Editar
                                </button>
                                <a href="#" class="btn btn-danger btn-sm btn-eliminar-trigger"
                                    data-url="?modulo=proyectos&eliminar_proyecto=<?= $p['id_proyecto'] ?>"
                                    data-tipo="proyecto">
                                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr><td colspan="8"><div class="empty-state"><div class="emoji">📂</div><p>No hay proyectos registrados</p></div></td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
            <div class="table-footer">
                <span id="proy-count"><?= count($proyectos) ?> registros</span>
            </div>
        </div>


        <!-- Modulos de Usuarios -->
        <?php elseif ($modulo === 'usuarios'): ?>

        <?php if ($_SESSION['rol'] !== 'Administrador'):
            header("Location: dashboard.php?modulo=inicio"); exit();
        endif; ?>

        <div class="section-header">
            <div>
                <h1>Usuarios</h1>
                <p><?= count($usuarios) ?> miembro<?= count($usuarios)!=1?'s':'' ?> del equipo</p>
            </div>
            <button id="btn-registrar-usuario-modulo" class="btn btn-primary">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Nuevo Usuario
            </button>
        </div>

        <div class="table-wrap">
            <div class="table-toolbar">
                <div class="t-title">Equipo de Trabajo</div>
                <div class="search-box">
                    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="text" id="search-user" placeholder="Buscar usuario...">
                </div>
            </div>
            <table id="tabla-usuarios">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Rol</th>
                        <th>Proyectos</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($usuarios): foreach ($usuarios as $u): 
                        $proyUser = count(array_filter($proyectos, fn($p) => $p['id_personal_asignado']==$u['id_usuario']));
                    ?>
                    <tr>
                        <td style="color:var(--text3);font-size:.75rem;"><?= $u['id_usuario'] ?></td>
                        <td>
                            <div style="display:flex;align-items:center;gap:10px;">
                                <div class="avatar"><?= initials($u['nombre'], $u['apellidos']) ?></div>
                                <div>
                                    <strong><?= htmlspecialchars($u['nombre'].' '.$u['apellidos']) ?></strong>
                                </div>
                            </div>
                        </td>
                        <td style="font-size:.82rem;"><?= htmlspecialchars($u['correo']) ?></td>
                        <td><?= rolPill($u['rol']) ?></td>
                        <td>
                            <?php if ($proyUser > 0): ?>
                            <span class="badge badge-blue"><?= $proyUser ?> proyecto<?= $proyUser!=1?'s':'' ?></span>
                            <?php else: ?>
                            <span style="color:var(--text3);font-size:.8rem;">Sin asignar</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="td-actions">
                                <button class="btn btn-ghost btn-sm btn-ver-usuario"
                                    data-id="<?= $u['id_usuario'] ?>"
                                    data-nombre="<?= htmlspecialchars($u['nombre'],ENT_QUOTES) ?>"
                                    data-apellidos="<?= htmlspecialchars($u['apellidos'],ENT_QUOTES) ?>"
                                    data-correo="<?= htmlspecialchars($u['correo'],ENT_QUOTES) ?>"
                                    data-rol="<?= htmlspecialchars($u['rol'],ENT_QUOTES) ?>">
                                    Editar
                                </button>
                                <a href="#" class="btn btn-danger btn-sm btn-eliminar-trigger"
                                    data-url="?modulo=usuarios&eliminar_usuario=<?= $u['id_usuario'] ?>"
                                    data-tipo="usuario">
                                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr><td colspan="6"><div class="empty-state"><div class="emoji">👤</div><p>No hay usuarios registrados</p></div></td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
            <div class="table-footer">
                <span id="user-count"><?= count($usuarios) ?> registros</span>
            </div>
        </div>

        <?php endif; ?>
    </div><!-- /page-content -->
</div><!-- /main -->


<!-- Modals -->

<!-- MODAL: Crear Usuario -->
<div id="modal-usuario" class="modal">
    <div class="modal-box">
        <div class="modal-head">
            <h2>Nuevo Usuario</h2>
            <button class="modal-close" id="btn-cerrar-modal">✕</button>
        </div>
        <form action="../controllers/UsuarioController.php" method="POST">
            <input type="hidden" name="accion" value="registrar">
            <input type="hidden" name="origen" value="dashboard">
            <div class="modal-body">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Nombre</label>
                        <input type="text" name="nombre" required placeholder="Ej: Juan">
                    </div>
                    <div class="form-group">
                        <label>Apellidos</label>
                        <input type="text" name="apellidos" required placeholder="Ej: García López">
                    </div>
                    <div class="form-group full">
                        <label>Correo Electrónico</label>
                        <input type="email" name="correo" required placeholder="usuario@empresa.com">
                    </div>
                    <div class="form-group">
                        <label>Contraseña</label>
                        <input type="password" name="password" required placeholder="Mín. 8 caracteres">
                    </div>
                    <div class="form-group">
                        <label>Rol</label>
                        <select name="rol" required>
                            <option value="" disabled selected>Seleccionar...</option>
                            <option value="Administrador">Administrador</option>
                            <option value="Gestor de Proyectos">Gestor de Proyectos</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-ghost" id="btn-cancelar-modal">Cancelar</button>
                <button type="submit" class="btn btn-primary">Crear Usuario</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL: Editar Usuario -->
<div id="modal-ver-usuario" class="modal">
    <div class="modal-box">
        <div class="modal-head">
            <h2>Editar Usuario</h2>
            <button class="modal-close" id="btn-cerrar-modal-user-ver">✕</button>
        </div>
        <form action="../controllers/UsuarioController.php" method="POST">
            <input type="hidden" name="accion" value="actualizar">
            <input type="hidden" name="id_usuario" id="edit-user-id">
            <div class="modal-body">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Nombre</label>
                        <input type="text" name="nombre" id="edit-user-nombre" required>
                    </div>
                    <div class="form-group">
                        <label>Apellidos</label>
                        <input type="text" name="apellidos" id="edit-user-apellidos" required>
                    </div>
                    <div class="form-group full">
                        <label>Correo Electrónico</label>
                        <input type="email" id="edit-user-correo" readonly
                               style="opacity:.55;cursor:not-allowed;"
                               title="El correo no puede modificarse">
                    </div>
                    <div class="form-group full">
                        <label>Rol</label>
                        <select name="rol" id="edit-user-rol" required>
                            <option value="Administrador">Administrador</option>
                            <option value="Gestor de Proyectos">Gestor de Proyectos</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-ghost" id="btn-cancelar-modal-user-edit">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar Cambios</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL: Crear Cliente -->
<div id="modal-cliente" class="modal">
    <div class="modal-box">
        <div class="modal-head">
            <h2>Nuevo Cliente</h2>
            <button class="modal-close" id="btn-cerrar-modal-cli">✕</button>
        </div>
        <form action="../controllers/ClienteController.php" method="POST">
            <input type="hidden" name="accion_cliente" value="registrar">
            <div class="modal-body">
                <div class="form-grid">
                    <div class="form-group full">
                        <label>Razón Social / Empresa</label>
                        <input type="text" name="razon_social" required placeholder="Ej: Empresa ABC S.A.C.">
                    </div>
                    <div class="form-group">
                        <label>DNI / RUC</label>
                        <input type="text" name="dni" required placeholder="20123456789">
                    </div>
                    <div class="form-group">
                        <label>Teléfono</label>
                        <input type="text" name="telefono" placeholder="+51 999 999 999">
                    </div>
                    <div class="form-group full">
                        <label>Correo Electrónico</label>
                        <input type="email" name="correo" placeholder="contacto@empresa.com">
                    </div>
                    <div class="form-group full">
                        <label>Dirección</label>
                        <input type="text" name="direccion" placeholder="Av. Principal 123, Lima">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-ghost" id="btn-cancelar-modal-cli">Cancelar</button>
                <button type="submit" class="btn btn-primary">Registrar Cliente</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL: Editar Cliente -->
<div id="modal-ver-cliente" class="modal">
    <div class="modal-box">
        <div class="modal-head">
            <h2>Editar Cliente</h2>
            <button class="modal-close" id="btn-cerrar-modal-ver">✕</button>
        </div>
        <form action="../controllers/ClienteController.php" method="POST">
            <input type="hidden" name="accion_cliente" value="actualizar">
            <input type="hidden" name="id_cliente" id="edit-cli-id">
            <div class="modal-body">
                <div class="form-grid">
                    <div class="form-group full">
                        <label>Razón Social</label>
                        <input type="text" name="razon_social" id="edit-cli-nombre" required>
                    </div>
                    <div class="form-group">
                        <label>DNI / RUC</label>
                        <input type="text" name="dni" id="edit-cli-dni" required>
                    </div>
                    <div class="form-group">
                        <label>Teléfono</label>
                        <input type="text" name="telefono" id="edit-cli-telefono">
                    </div>
                    <div class="form-group full">
                        <label>Correo</label>
                        <input type="email" name="correo" id="edit-cli-correo">
                    </div>
                    <div class="form-group full">
                        <label>Dirección</label>
                        <input type="text" name="direccion" id="edit-cli-direccion">
                    </div>
                    <div class="form-group">
                        <label>Registrado</label>
                        <input type="text" id="edit-cli-creacion" readonly>
                    </div>
                    <div class="form-group">
                        <label>Última Modificación</label>
                        <input type="text" id="edit-cli-modificacion" readonly>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-ghost" id="btn-cancelar-modal-ver">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar Cambios</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL: Crear Proyecto -->
<div id="modal-proyecto" class="modal">
    <div class="modal-box wide">
        <div class="modal-head">
            <h2>Nuevo Proyecto</h2>
            <button class="modal-close" id="btn-cerrar-modal-proy-reg">✕</button>
        </div>
        <form action="../controllers/ProyectoController.php" method="POST">
            <input type="hidden" name="accion_proyecto" value="registrar">
            <div class="modal-body">
                <div class="form-grid">
                    <div class="form-group full">
                        <label>Nombre del Proyecto</label>
                        <input type="text" name="nombre_proyecto" required placeholder="Ej: Plataforma E-Commerce v2">
                    </div>
                    <div class="form-group full">
                        <label>Descripción</label>
                        <textarea name="descripcion" placeholder="Describe el alcance y objetivos del proyecto..."></textarea>
                    </div>
                    <div class="form-group">
                        <label>Fecha de Inicio</label>
                        <input type="date" name="fecha_inicio" required>
                    </div>
                    <div class="form-group">
                        <label>Fecha Fin Estimada</label>
                        <input type="date" name="fecha_fin_estimada">
                    </div>
                    <div class="form-group">
                        <label>Estado Inicial</label>
                        <select name="estado">
                            <?php foreach ($estados_proyecto as $e): ?>
                            <option value="<?= $e ?>"><?= $e ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Cliente</label>
                        <select name="id_cliente" required>
                            <option value="" disabled selected>Seleccionar cliente...</option>
                            <?php foreach ($clientes as $c): ?>
                            <option value="<?= $c['id_cliente'] ?>"><?= htmlspecialchars($c['razon_social']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group full">
                        <label>Personal Asignado</label>
                        <select name="id_personal_asignado" required>
                            <option value="" disabled selected>Seleccionar responsable...</option>
                            <?php foreach ($usuarios as $u): ?>
                            <option value="<?= $u['id_usuario'] ?>"><?= htmlspecialchars($u['nombre'].' '.$u['apellidos']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-ghost" id="btn-cancelar-modal-proy-reg">Cancelar</button>
                <button type="submit" class="btn btn-primary">Crear Proyecto</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL: Editar Proyecto -->
<div id="modal-ver-proyecto" class="modal">
    <div class="modal-box wide">
        <div class="modal-head">
            <h2>Editar Proyecto</h2>
            <button class="modal-close" id="btn-cerrar-modal-proy-ver">✕</button>
        </div>
        <form action="../controllers/ProyectoController.php" method="POST">
            <input type="hidden" name="accion_proyecto" value="actualizar">
            <input type="hidden" name="id_proyecto" id="edit-proy-id">
            <div class="modal-body">
                <div class="form-grid">
                    <div class="form-group full">
                        <label>Nombre del Proyecto</label>
                        <input type="text" name="nombre_proyecto" id="edit-proy-nombre" required>
                    </div>
                    <div class="form-group full">
                        <label>Descripción</label>
                        <textarea name="descripcion" id="edit-proy-descripcion"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Fecha de Inicio</label>
                        <input type="date" name="fecha_inicio" id="edit-proy-fecha-inicio">
                    </div>
                    <div class="form-group">
                        <label>Fecha Fin Estimada</label>
                        <input type="date" name="fecha_fin_estimada" id="edit-proy-fecha-fin">
                    </div>
                    <div class="form-group">
                        <label>Estado</label>
                        <select name="estado" id="edit-proy-estado">
                            <?php foreach ($estados_proyecto as $e): ?>
                            <option value="<?= $e ?>"><?= $e ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Cliente</label>
                        <select name="id_cliente" id="edit-proy-cliente">
                            <?php foreach ($clientes as $c): ?>
                            <option value="<?= $c['id_cliente'] ?>"><?= htmlspecialchars($c['razon_social']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group full">
                        <label>Personal Asignado</label>
                        <select name="id_personal_asignado" id="edit-proy-personal">
                            <?php foreach ($usuarios as $u): ?>
                            <option value="<?= $u['id_usuario'] ?>"><?= htmlspecialchars($u['nombre'].' '.$u['apellidos']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-ghost" id="btn-cancelar-modal-proy-edit">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar Cambios</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL: Confirmar Eliminar -->
<div id="modal-confirmar-eliminar" class="modal">
    <div class="modal-box" style="max-width:420px;">
        <div class="modal-body" style="text-align:center;padding:32px 24px;">
            <div class="danger-icon">⚠️</div>
            <h2 style="font-family:var(--font-head);font-size:1.15rem;font-weight:800;color:var(--text);margin-bottom:10px;">¿Confirmar eliminación?</h2>
            <p id="confirm-delete-text" style="font-size:.88rem;color:var(--text2);line-height:1.5;">Esta acción no se puede deshacer.</p>
        </div>
        <div class="modal-footer" style="justify-content:center;gap:12px;">
            <button class="btn btn-ghost" id="btn-cancelar-eliminar">Cancelar</button>
            <a id="btn-aceptar-eliminar" href="#" class="btn btn-danger">Eliminar</a>
        </div>
    </div>
</div>

<!-- MODAL: Mi Perfil -->
<div id="modal-mi-perfil" class="modal">
    <div class="modal-box">
        <div class="modal-head">
            <h2>Mi Perfil</h2>
            <button class="modal-close" onclick="cerrarPerfil()">✕</button>
        </div>
        <form action="../controllers/UsuarioController.php" method="POST">
            <input type="hidden" name="accion" value="perfil">
            <input type="hidden" name="id_usuario" value="<?= $_SESSION['id_usuario'] ?>">
            <div class="modal-body">
                <div style="display:flex;align-items:center;gap:14px;margin-bottom:20px;padding:16px;background:var(--bg3);border:1px solid var(--border);border-radius:var(--radius2);">
                    <div class="avatar" style="width:44px;height:44px;font-size:.9rem;"><?= initials($_SESSION['nombre'], $_SESSION['apellidos']) ?></div>
                    <div>
                        <div style="font-weight:700;color:var(--text);font-size:.95rem;"><?= htmlspecialchars($_SESSION['nombre'].' '.$_SESSION['apellidos']) ?></div>
                        <div style="font-size:.75rem;color:var(--text3);margin-top:2px;"><?= htmlspecialchars($_SESSION['rol']) ?></div>
                    </div>
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Nombre</label>
                        <input type="text" name="nombre" value="<?= htmlspecialchars($_SESSION['nombre']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Apellidos</label>
                        <input type="text" name="apellidos" value="<?= htmlspecialchars($_SESSION['apellidos']) ?>" required>
                    </div>
                    <div class="form-group full">
                        <label>Correo Electrónico</label>
                        <input type="email" value="<?= htmlspecialchars($_SESSION['correo'] ?? '') ?>"
                               readonly style="opacity:.55;cursor:not-allowed;"
                               title="El correo no puede modificarse">
                    </div>
                    <div class="form-group full">
                        <label>Nueva Contraseña <span style="color:var(--text3);font-weight:400;">(dejar en blanco para no cambiar)</span></label>
                        <input type="password" name="password" placeholder="••••••••">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-ghost" onclick="cerrarPerfil()">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar Cambios</button>
            </div>
        </form>
    </div>
</div>

<script src="js/script.js"></script>
<script>

function liveSearch(inputId, tableId, countId) {
    const input = document.getElementById(inputId);
    if (!input) return;
    input.addEventListener('input', function() {
        const q = this.value.toLowerCase();
        const rows = document.querySelectorAll('#' + tableId + ' tbody tr');
        let visible = 0;
        rows.forEach(row => {
            const match = row.textContent.toLowerCase().includes(q);
            row.style.display = match ? '' : 'none';
            if (match) visible++;
        });
        const el = document.getElementById(countId);
        if (el) el.textContent = visible + ' registros';
    });
}
liveSearch('search-cli',  'tabla-clientes',  'cli-count');
liveSearch('search-proy', 'tabla-proyectos', 'proy-count');
liveSearch('search-user', 'tabla-usuarios',  'user-count');

// ── TEMA CLARO / OSCURO ──
(function() {
    const saved = localStorage.getItem('ts_theme');
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    const theme = saved || (prefersDark ? 'dark' : 'light');
    applyTheme(theme);
})();

function applyTheme(t) {
    document.documentElement.setAttribute('data-theme', t);
    const btn = document.getElementById('btn-theme');
    if (btn) btn.textContent = t === 'dark' ? '☀️' : '🌙';
    localStorage.setItem('ts_theme', t);
}

function toggleTheme() {
    const current = document.documentElement.getAttribute('data-theme') || 'dark';
    applyTheme(current === 'dark' ? 'light' : 'dark');
}

function abrirPerfil() {
    const modal = document.getElementById('modal-mi-perfil');
    modal.style.display = 'flex';
    setTimeout(() => modal.classList.add('active'), 10);
}
function cerrarPerfil() {
    const modal = document.getElementById('modal-mi-perfil');
    modal.classList.remove('active');
    setTimeout(() => modal.style.display = 'none', 300);
}
document.getElementById('modal-mi-perfil')?.addEventListener('click', (e) => {
    if (e.target.id === 'modal-mi-perfil') cerrarPerfil();
});
</script>
</body>
</html>