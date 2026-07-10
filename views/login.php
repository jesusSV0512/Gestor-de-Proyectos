<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TecnoSoluciones — Acceso</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* ── MODO OSCURO (defecto) ── */
        :root {
            --bg:        #0a0c10;
            --bg2:       #0f1117;
            --bg3:       #161922;
            --border:    #1e2230;
            --border2:   #262c3d;
            --accent:    #3b82f6;
            --accent-h:  #2563eb;
            --red:       #ef4444;
            --text:      #f1f5f9;
            --text2:     #cbd5e1;
            --text3:     #64748b;
            --radius:    10px;
            --radius2:   7px;
            --font-head: 'Plus Jakarta Sans', sans-serif;
            --font-body: 'Manrope', sans-serif;
            /* panel visual */
            --vis-bg1:   #0d1525;
            --vis-bg2:   #111e35;
            --vis-text:  rgba(255,255,255,.75);
            --vis-sub:   rgba(255,255,255,.42);
            --vis-stat:  rgba(255,255,255,.06);
            --vis-stat-b:rgba(255,255,255,.1);
        }

        /* ── MODO CLARO ── */
        @media (prefers-color-scheme: light) {
            :root {
                --bg:        #eef2f7;
                --bg2:       #ffffff;
                --bg3:       #f1f5f9;
                --border:    #e2e8f0;
                --border2:   #cbd5e1;
                --accent:    #2563eb;
                --accent-h:  #1d4ed8;
                --red:       #dc2626;
                --text:      #0f172a;
                --text2:     #334155;
                --text3:     #64748b;
                /* panel visual se mantiene oscuro siempre */
                --vis-bg1:   #0d1525;
                --vis-bg2:   #111e35;
                --vis-text:  rgba(255,255,255,.75);
                --vis-sub:   rgba(255,255,255,.42);
                --vis-stat:  rgba(255,255,255,.06);
                --vis-stat-b:rgba(255,255,255,.1);
            }
        }

        html[data-theme="light"] {
            --bg:        #eef2f7;
            --bg2:       #ffffff;
            --bg3:       #f1f5f9;
            --border:    #e2e8f0;
            --border2:   #cbd5e1;
            --accent:    #2563eb;
            --accent-h:  #1d4ed8;
            --red:       #dc2626;
            --text:      #0f172a;
            --text2:     #334155;
            --text3:     #64748b;
        }
        html[data-theme="dark"] {
            --bg:        #0a0c10;
            --bg2:       #0f1117;
            --bg3:       #161922;
            --border:    #1e2230;
            --border2:   #262c3d;
            --accent:    #3b82f6;
            --accent-h:  #2563eb;
            --red:       #ef4444;
            --text:      #f1f5f9;
            --text2:     #cbd5e1;
            --text3:     #64748b;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: var(--font-body);
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow-x: hidden;
            overflow-y: auto;
            transition: background .3s, color .3s;
        }

        /* Fondo decorativo */
        body::before {
            content: '';
            position: fixed;
            width: 700px; height: 700px;
            background: radial-gradient(circle, rgba(59,130,246,.06) 0%, transparent 65%);
            top: -150px; left: -150px;
            pointer-events: none;
        }
        body::after {
            content: '';
            position: fixed;
            width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(139,92,246,.05) 0%, transparent 65%);
            bottom: -100px; right: -100px;
            pointer-events: none;
        }

        /* ── BOTÓN TEMA (esquina superior derecha) ── */
        .btn-theme-float {
            position: fixed;
            top: 18px; right: 18px;
            z-index: 100;
            width: 36px; height: 36px;
            display: flex; align-items: center; justify-content: center;
            background: var(--bg2);
            border: 1px solid var(--border2);
            border-radius: var(--radius2);
            cursor: pointer;
            font-size: 1rem;
            transition: background .2s, border-color .2s;
            box-shadow: 0 2px 8px rgba(0,0,0,.2);
        }
        .btn-theme-float:hover { background: var(--bg3); }

        /* ── WRAPPER ── */
        .login-wrapper {
            display: flex;
            width: 100%;
            max-width: 920px;
            min-height: 580px;
            margin: 20px;
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid var(--border);
            box-shadow: 0 24px 80px rgba(0,0,0,.35);
            position: relative;
            z-index: 1;
            transition: border-color .3s;
            align-items: stretch;
        }

        /* ── PANEL VISUAL (siempre oscuro) ── */
        .login-visual {
            flex: 1;
            background: linear-gradient(150deg, var(--vis-bg1) 0%, var(--vis-bg2) 60%, #0a1020 100%);
            padding: 44px 40px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }
        .login-visual::before {
            content: '';
            position: absolute;
            width: 350px; height: 350px;
            background: radial-gradient(circle, rgba(59,130,246,.14) 0%, transparent 70%);
            top: -60px; right: -60px;
            pointer-events: none;
        }
        .login-visual::after {
            content: '';
            position: absolute;
            inset: 0;
            background: url('https://images.unsplash.com/photo-1531403009284-440f080d1e12?auto=format&fit=crop&w=800&q=60')
                        center/cover no-repeat;
            opacity: .07;
            pointer-events: none;
        }

        /* Línea decorativa izquierda */
        .login-visual .deco-line {
            position: absolute;
            left: 0; top: 0; bottom: 0;
            width: 3px;
            background: linear-gradient(180deg, transparent, #3b82f6 40%, #8b5cf6 70%, transparent);
        }

        .vis-content { position: relative; z-index: 1; }

        .vis-brand {
            font-family: var(--font-head);
            font-size: 1.1rem;
            font-weight: 800;
            color: #fff;
            letter-spacing: -.01em;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .vis-brand .dot {
            width: 8px; height: 8px;
            background: #3b82f6;
            border-radius: 50%;
            display: inline-block;
        }
        .vis-brand span { color: #60a5fa; }

        .vis-headline {
            font-family: var(--font-head);
            font-size: 2.1rem;
            font-weight: 800;
            color: #fff;
            line-height: 1.18;
            letter-spacing: -.04em;
        }
        .vis-headline em {
            font-style: normal;
            color: #60a5fa;
        }
        .vis-sub {
            font-size: .85rem;
            color: var(--vis-sub);
            margin-top: 14px;
            line-height: 1.7;
            font-weight: 500;
        }

        .vis-stats {
            display: flex;
            gap: 14px;
            margin-top: 28px;
        }
        .vis-stat {
            background: var(--vis-stat);
            border: 1px solid var(--vis-stat-b);
            border-radius: 8px;
            padding: 14px 18px;
            flex: 1;
        }
        .vis-stat .n {
            font-family: var(--font-head);
            font-size: 1.5rem;
            font-weight: 800;
            color: #60a5fa;
            line-height: 1;
        }
        .vis-stat .l {
            font-size: .7rem;
            font-weight: 600;
            color: var(--vis-sub);
            margin-top: 4px;
            text-transform: uppercase;
            letter-spacing: .08em;
        }

        /* ── PANEL FORMULARIO ── */
        .login-form-panel {
            width: 400px;
            flex-shrink: 0;
            background: var(--bg2);
            padding: 48px 38px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            transition: background .3s;
            overflow-y: auto;
        }

        /* Tabs */
        .form-toggle-tabs {
            display: flex;
            background: var(--bg3);
            border: 1px solid var(--border);
            border-radius: var(--radius2);
            padding: 4px;
            margin-bottom: 30px;
            transition: background .3s;
        }
        .tab-btn {
            flex: 1;
            padding: 9px;
            border: none;
            background: none;
            border-radius: 6px;
            font-family: var(--font-body);
            font-size: .82rem;
            font-weight: 700;
            color: var(--text3);
            cursor: pointer;
            transition: all .2s;
            letter-spacing: .01em;
        }
        .tab-btn.active {
            background: var(--bg2);
            color: var(--text);
            box-shadow: 0 1px 4px rgba(0,0,0,.15);
        }

        .form-panel { display: none; }
        .form-panel.active { display: block; }

        .form-title {
            font-family: var(--font-head);
            font-size: 1.45rem;
            font-weight: 800;
            color: var(--text);
            margin-bottom: 5px;
            letter-spacing: -.03em;
        }
        .form-subtitle {
            font-size: .82rem;
            color: var(--text3);
            margin-bottom: 24px;
            font-weight: 500;
        }

        /* Form groups */
        .form-group { margin-bottom: 15px; }
        .form-group label {
            display: block;
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: var(--text2);
            margin-bottom: 7px;
        }
        .form-group input,
        .form-group select {
            width: 100%;
            background: var(--bg3);
            border: 1px solid var(--border2);
            border-radius: var(--radius2);
            color: var(--text);
            font-family: var(--font-body);
            font-size: .88rem;
            font-weight: 500;
            padding: 11px 14px;
            outline: none;
            transition: border-color .18s, box-shadow .18s, background .3s;
        }
        .form-group input:focus,
        .form-group select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(59,130,246,.15);
        }
        .form-group input::placeholder { color: var(--text3); }
        .form-group select option { background: var(--bg2); color: var(--text); }

        /* Error */
        .error-msg {
            display: flex;
            align-items: center;
            gap: 9px;
            background: rgba(239,68,68,.08);
            border: 1px solid rgba(239,68,68,.22);
            border-radius: var(--radius2);
            padding: 10px 14px;
            font-size: .83rem;
            font-weight: 600;
            color: #fca5a5;
            margin-bottom: 16px;
        }

        /* Éxito */
        .success-msg {
            display: flex;
            align-items: center;
            gap: 9px;
            background: rgba(22,163,74,.08);
            border: 1px solid rgba(22,163,74,.25);
            border-radius: var(--radius2);
            padding: 10px 14px;
            font-size: .83rem;
            font-weight: 600;
            color: #4ade80;
            margin-bottom: 16px;
        }

        /* Botón submit */
        .btn-submit {
            width: 100%;
            padding: 12px;
            background: var(--accent);
            color: #fff;
            border: none;
            border-radius: var(--radius2);
            font-family: var(--font-body);
            font-size: .9rem;
            font-weight: 700;
            cursor: pointer;
            transition: all .2s;
            margin-top: 6px;
            letter-spacing: .01em;
        }
        .btn-submit:hover {
            background: var(--accent-h);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(59,130,246,.3);
        }
        .btn-submit:active { transform: translateY(0); }

        /* Divider */
        .form-divider {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 18px 0;
            color: var(--text3);
            font-size: .75rem;
            font-weight: 600;
            letter-spacing: .08em;
            text-transform: uppercase;
        }
        .form-divider::before,
        .form-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border);
        }

        @media (max-width: 700px) {
            .login-visual { display: none; }
            .login-form-panel { width: 100%; padding: 36px 28px; }
        }
    </style>
</head>
<body>

<button class="btn-theme-float" id="btn-theme" onclick="toggleTheme()" title="Cambiar tema">🌙</button>

<div class="login-wrapper">

    <!-- Panel visual izquierdo -->
    <div class="login-visual">
        <div class="deco-line"></div>

        <div class="vis-content">
            <div class="vis-brand">
                <span class="dot"></span>
                Tecno<span>Soluciones</span> S.A.
            </div>
        </div>

        <div class="vis-content">
            <div class="vis-headline">
                Gestión de<br><em>Proyectos</em><br>Tecnológicos
            </div>
            <div class="vis-sub">
                Administra clientes, proyectos y equipos<br>
                desde una sola plataforma segura.
            </div>
            <div class="vis-stats">
                <div class="vis-stat">
                    <div class="n">100%</div>
                    <div class="l">Seguro</div>
                </div>
                <div class="vis-stat">
                    <div class="n">24/7</div>
                    <div class="l">Disponible</div>
                </div>
                <div class="vis-stat">
                    <div class="n">MVP</div>
                    <div class="l">Versión</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Panel formulario derecho -->
    <div class="login-form-panel">

        <div class="form-toggle-tabs">
            <button class="tab-btn active" onclick="switchTab('login', this)">Iniciar sesión</button>
            <button class="tab-btn" onclick="switchTab('register', this)">Registrarse</button>
        </div>

        <!-- LOGIN -->
        <div id="panel-login" class="form-panel active">
            <div class="form-title">Bienvenido</div>
            <div class="form-subtitle">Ingresa tus credenciales para continuar</div>

            <?php if(isset($_GET['error']) && $_GET['error'] === '1'): ?>
            <div class="error-msg">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                Correo o contraseña incorrectos.
            </div>
            <?php endif; ?>

            <?php if(isset($_GET['success']) && $_GET['success'] === 'registrado'): ?>
            <div class="success-msg">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="9 12 11 14 15 10"/></svg>
                ¡Cuenta creada exitosamente! Ya puedes iniciar sesión.
            </div>
            <?php endif; ?>

            <form action="../controllers/LoginController.php" method="POST">
                <input type="hidden" name="accion" value="login">
                <div class="form-group">
                    <label>Correo Electrónico</label>
                    <input type="email" name="correo" required placeholder="usuario@empresa.com" autocomplete="email">
                </div>
                <div class="form-group">
                    <label>Contraseña</label>
                    <input type="password" name="password" required placeholder="••••••••" autocomplete="current-password">
                </div>
                <button type="submit" class="btn-submit">Ingresar al Sistema →</button>
            </form>
        </div>

        <!-- REGISTRO -->
        <div id="panel-register" class="form-panel">
            <div class="form-title">Crear Cuenta</div>
            <div class="form-subtitle">Completa los datos para registrarte</div>

            <form action="../controllers/UsuarioController.php" method="POST">
                <input type="hidden" name="accion" value="registrar">
                <input type="hidden" name="origen" value="login">
                <div class="form-group">
                    <label>Nombre</label>
                    <input type="text" name="nombre" required placeholder="Juan">
                </div>
                <div class="form-group">
                    <label>Apellidos</label>
                    <input type="text" name="apellidos" required placeholder="García López">
                </div>

                <div class="form-divider">Cuenta</div>

                <div class="form-group">
                    <label>Correo Electrónico</label>
                    <input type="email" name="correo" required placeholder="usuario@empresa.com">
                </div>
                <div class="form-group">
                    <label>Contraseña</label>
                    <input type="password" name="password" required placeholder="Mín. 8 caracteres">
                </div>
                <div class="form-group">
                    <label>Rol en la Empresa</label>
                    <select name="rol" required>
                        <option value="" disabled selected>Seleccionar rol...</option>
                        <option value="Administrador">Administrador</option>
                        <option value="Gestor de Proyectos">Gestor de Proyectos</option>
                    </select>
                </div>

                <button type="submit" class="btn-submit">Crear Cuenta →</button>

                <?php if(isset($_GET['error']) && $_GET['error'] === 'correo_duplicado'): ?>
                <div class="error-msg" style="margin-top:12px;margin-bottom:0;">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                    Este correo ya está registrado. Usa otro o inicia sesión.
                </div>
                <?php elseif(isset($_GET['error']) && $_GET['error'] === 'campos_vacios'): ?>
                <div class="error-msg" style="margin-top:12px;margin-bottom:0;">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    Completa todos los campos antes de continuar.
                </div>
                <?php elseif(isset($_GET['error']) && $_GET['error'] === 'registro_fallido'): ?>
                <div class="error-msg" style="margin-top:12px;margin-bottom:0;">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                    No se pudo crear la cuenta. Intenta de nuevo.
                </div>
                <?php endif; ?>

            </form>
        </div>

    </div>
</div>

<script>
// ── TEMA ──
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

// ── TABS ──
function switchTab(tab, btn) {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.form-panel').forEach(p => p.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById('panel-' + tab).classList.add('active');
}

// Abrir tab correcto según parámetro URL
(function() {
    const params = new URLSearchParams(window.location.search);
    const error  = params.get('error');
    const tabs   = document.querySelectorAll('.tab-btn');
    // Si el error es de registro, abrir tab de registro automáticamente
    if (error === 'correo_duplicado' || error === 'registro_fallido' || error === 'campos_vacios') {
        switchTab('register', tabs[1]);
    }
})();

// Compatibilidad con función original
function alternarFormularios() {
    const loginActive = document.getElementById('panel-login').classList.contains('active');
    const tabs = document.querySelectorAll('.tab-btn');
    switchTab(loginActive ? 'register' : 'login', tabs[loginActive ? 1 : 0]);
}
</script>
</body>
</html>