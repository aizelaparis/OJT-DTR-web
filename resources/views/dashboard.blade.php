<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>DTR Portal — Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html, body { background: #f0f4f8; font-family: 'Plus Jakarta Sans', sans-serif; }

    .shell { display: flex; min-height: 100vh; }

    /* Overlay */
    .overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.4); z-index: 40; }
    .overlay.open { display: block; }

    /* Sidebar */
    .sidebar { width: 256px; flex-shrink: 0; background: #fff; border-right: 1px solid #e2eaf3; display: flex; flex-direction: column; justify-content: space-between; padding: 24px 0; position: sticky; top: 0; height: 100vh; box-shadow: 2px 0 12px rgba(99,140,199,0.07); z-index: 50; transition: transform 0.3s ease; }
    .logo-wrap { display: flex; align-items: center; gap: 11px; padding: 0 22px 24px; border-bottom: 1px solid #eef2f8; }
    .logo-icon { width: 40px; height: 40px; border-radius: 12px; background: linear-gradient(135deg,#3b82f6,#6366f1); display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 800; color: #fff; letter-spacing: 0.5px; box-shadow: 0 4px 12px rgba(59,130,246,0.35); }
    .logo-name { font-size: 15px; font-weight: 700; color: #1e293b; }
    .logo-sub  { font-size: 11px; color: #94a3b8; margin-top: 1px; }
    .nav { padding: 18px 14px; display: flex; flex-direction: column; gap: 3px; }
    .nav-item { display: flex; align-items: center; gap: 10px; padding: 11px 14px; border-radius: 10px; font-size: 14px; font-weight: 500; color: #64748b; cursor: pointer; text-decoration: none; transition: all 0.18s; }
    .nav-item:hover  { background: #f1f5fd; color: #3b82f6; }
    .nav-item.active { background: #eff6ff; color: #2563eb; font-weight: 600; }
    .nav-icon { width: 18px; height: 18px; flex-shrink: 0; }
    .profile-wrap { padding: 0 14px 14px; }
    .profile-box  { display: flex; align-items: center; gap: 10px; padding: 12px 14px; background: #f8faff; border-radius: 12px; border: 1px solid #e2eaf3; margin-bottom: 10px; }
    .avatar { width: 36px; height: 36px; border-radius: 50%; background: linear-gradient(135deg,#3b82f6,#6366f1); display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 700; color: #fff; flex-shrink: 0; overflow: hidden; border: 2px solid #bfdbfe; }
    .profile-name { font-size: 13px; font-weight: 600; color: #1e293b; }
    .profile-id   { font-size: 11px; color: #94a3b8; font-family: 'JetBrains Mono', monospace; margin-top: 1px; }
    .btn-logout { width: 100%; padding: 10px; background: transparent; border: 1px solid #e2eaf3; border-radius: 10px; font-size: 13px; font-family: 'Plus Jakarta Sans', sans-serif; color: #64748b; cursor: pointer; transition: all 0.18s; font-weight: 500; }
    .btn-logout:hover { border-color: #fca5a5; color: #ef4444; background: #fff5f5; }

    /* Main */
    .main { flex: 1; padding: 24px 28px 60px; overflow: auto; min-width: 0; }

    /* Mobile bar */
    .mobile-bar { display: none; align-items: center; justify-content: space-between; background: #fff; padding: 14px 18px; margin-bottom: 16px; border-radius: 14px; border: 1px solid #e2eaf3; box-shadow: 0 2px 8px rgba(99,140,199,0.08); }
    .hamburger  { background: none; border: none; cursor: pointer; padding: 4px; color: #64748b; }
    .mobile-logo { font-size: 15px; font-weight: 800; color: #1e293b; }
    .mobile-logo span { color: #3b82f6; }
    .mobile-avatar { width: 32px; height: 32px; border-radius: 50%; background: linear-gradient(135deg,#3b82f6,#6366f1); display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 700; color: #fff; overflow: hidden; border: 2px solid #bfdbfe; }

    /* Topbar */
    .topbar { display: flex; justify-content: space-between; align-items: center; background: #fff; border-radius: 16px; padding: 16px 24px; margin-bottom: 20px; box-shadow: 0 2px 12px rgba(99,140,199,0.08); border: 1px solid #e2eaf3; }
    .welcome  { font-size: 11px; font-weight: 600; color: #94a3b8; letter-spacing: 1.5px; text-transform: uppercase; margin-bottom: 3px; }
    .tb-title { font-size: 22px; font-weight: 800; color: #1e293b; }
    .tb-title span { color: #3b82f6; }
    .topbar-right { text-align: right; }
    .clock { font-size: 20px; font-weight: 700; color: #1e293b; font-family: 'JetBrains Mono', monospace; line-height: 1; }
    .date  { font-size: 11px; color: #94a3b8; margin-top: 3px; }
    .status-pill { display: inline-flex; align-items: center; gap: 6px; margin-top: 6px; background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 20px; padding: 4px 12px; font-size: 12px; color: #16a34a; font-weight: 600; }
    .status-dot  { width: 6px; height: 6px; border-radius: 50%; background: #22c55e; animation: pulse 2s infinite; }
    @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:0.4} }

    /* Student card */
    .student-card   { background: #fff; border-radius: 20px; margin-bottom: 20px; border: 1px solid #e2eaf3; box-shadow: 0 4px 20px rgba(99,140,199,0.1); overflow: hidden; }
    .student-banner { height: 72px; background: linear-gradient(135deg,#3b82f6 0%,#6366f1 50%,#8b5cf6 100%); }
    .student-body   { padding: 0 24px 22px; }
    .student-top    { display: flex; align-items: flex-end; gap: 16px; margin-bottom: 20px; margin-top: -32px; position: relative; z-index: 1; flex-wrap: wrap; }
    .student-photo  { width: 72px; height: 72px; border-radius: 50%; flex-shrink: 0; background: linear-gradient(135deg,#3b82f6,#6366f1); border: 4px solid #fff; overflow: hidden; display: flex; align-items: center; justify-content: center; font-size: 22px; font-weight: 800; color: #fff; box-shadow: 0 4px 16px rgba(59,130,246,0.3); }
    .student-name   { font-size: 18px; font-weight: 800; color: #1e293b; line-height: 1.1; }
    .student-id     { font-size: 12px; color: #94a3b8; font-family: 'JetBrains Mono', monospace; margin-top: 3px; }
    .student-status { display: inline-flex; align-items: center; gap: 5px; margin-top: 5px; background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 20px; padding: 3px 10px; font-size: 11px; color: #16a34a; font-weight: 700; }
    .info-grid  { display: grid; grid-template-columns: repeat(3,1fr); border: 1px solid #eef2f8; border-radius: 14px; overflow: hidden; }
    .info-cell  { padding: 13px 16px; border-right: 1px solid #eef2f8; border-bottom: 1px solid #eef2f8; }
    .info-cell:nth-child(3n)       { border-right: none; }
    .info-cell:nth-last-child(-n+3){ border-bottom: none; }
    .info-label { font-size: 10px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px; }
    .info-value { font-size: 13px; font-weight: 600; color: #1e293b; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }

    /* Stats */
    .stats { display: grid; grid-template-columns: repeat(4,1fr); gap: 14px; margin-bottom: 20px; }
    .stat  { background: #fff; border-radius: 16px; padding: 18px 20px; border: 1px solid #e2eaf3; box-shadow: 0 2px 10px rgba(99,140,199,0.07); position: relative; overflow: hidden; }
    .stat-bar   { position: absolute; top: 0; left: 0; right: 0; height: 3px; border-radius: 16px 16px 0 0; }
    .stat-icon  { width: 36px; height: 36px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 17px; margin-bottom: 10px; }
    .stat-label { font-size: 10px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px; }
    .stat-value { font-size: 20px; font-weight: 800; font-family: 'JetBrains Mono', monospace; line-height: 1; margin-bottom: 4px; }
    .stat-sub   { font-size: 11px; color: #94a3b8; }

    /* Bottom */
    .bottom { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .card   { background: #fff; border-radius: 16px; padding: 20px 22px; border: 1px solid #e2eaf3; box-shadow: 0 2px 10px rgba(99,140,199,0.07); }
    .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
    .card-title  { font-size: 14px; font-weight: 700; color: #1e293b; }
    .card-badge  { font-size: 12px; font-weight: 600; background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; padding: 3px 12px; border-radius: 20px; }
    .prog-track  { height: 10px; background: #f1f5f9; border-radius: 8px; overflow: hidden; margin-bottom: 10px; }
    .prog-fill   { height: 100%; border-radius: 8px; background: linear-gradient(90deg,#3b82f6,#6366f1,#8b5cf6); }
    .prog-labels { display: flex; justify-content: space-between; font-size: 11px; color: #94a3b8; font-family: 'JetBrains Mono', monospace; }
    .log-row  { display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid #f1f5f9; }
    .log-row:last-child { border-bottom: none; }
    .log-date { font-size: 13px; color: #1e293b; font-weight: 600; }
    .log-time { font-size: 11px; color: #94a3b8; font-family: 'JetBrains Mono', monospace; margin-top: 2px; }
    .log-in   { background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; font-size: 10px; font-weight: 700; padding: 3px 10px; border-radius: 6px; letter-spacing: 1px; }
    .log-out  { background: #fefce8; color: #ca8a04; border: 1px solid #fde68a; font-size: 10px; font-weight: 700; padding: 3px 10px; border-radius: 6px; letter-spacing: 1px; }
    .empty    { font-size: 13px; color: #94a3b8; text-align: center; padding: 28px 0; }

    /* Logout modal */
    .modal-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.4); z-index: 9999; align-items: center; justify-content: center; }
    .modal-overlay.show { display: flex; }
    .modal-box   { background: #fff; border-radius: 18px; padding: 32px 36px; text-align: center; max-width: 320px; width: 90%; box-shadow: 0 8px 40px rgba(0,0,0,0.18); }
    .modal-icon  { font-size: 36px; margin-bottom: 12px; }
    .modal-title { font-size: 18px; font-weight: 800; color: #1e293b; margin-bottom: 8px; }
    .modal-sub   { font-size: 13px; color: #64748b; margin-bottom: 24px; }
    .modal-btns  { display: flex; gap: 10px; }
    .btn-cancel  { flex: 1; padding: 10px; border: 1.5px solid #e2eaf3; border-radius: 10px; background: #fff; color: #64748b; font-weight: 600; font-size: 13px; cursor: pointer; font-family: 'Plus Jakarta Sans', sans-serif; }
    .btn-confirm { flex: 1; padding: 10px; border: none; border-radius: 10px; background: #ef4444; color: #fff; font-weight: 600; font-size: 13px; cursor: pointer; font-family: 'Plus Jakarta Sans', sans-serif; }

    .fade-in { animation: fadeUp 0.45s ease both; }
    @keyframes fadeUp { from{opacity:0;transform:translateY(10px)} to{opacity:1;transform:translateY(0)} }

    @media (max-width: 1024px) { .stats { grid-template-columns: repeat(2,1fr); } .info-grid { grid-template-columns: repeat(2,1fr); } }
    @media (max-width: 900px)  { .bottom { grid-template-columns: 1fr; } }
    @media (max-width: 768px)  {
      .sidebar { position: fixed; top: 0; left: 0; height: 100vh; transform: translateX(-100%); }
      .sidebar.open { transform: translateX(0); box-shadow: 4px 0 24px rgba(0,0,0,0.15); }
      .mobile-bar { display: flex; }
      .main { padding: 16px 16px 60px; }
      .topbar { flex-direction: column; align-items: flex-start; gap: 10px; }
      .topbar-right { text-align: left; }
      .stats { grid-template-columns: repeat(2,1fr); gap: 10px; }
    }
  </style>
</head>
<body>

@php
  $student    = session('student');
  $name       = $student['name'] ?? $student['fullname'] ?? 'Student';
  $firstName  = explode(' ', $name)[0];
  $initials   = strtoupper(substr($name, 0, 1) . (strpos($name,' ')!==false ? substr($name, strpos($name,' ')+1, 1) : ''));
  $pct        = $stats['pct'];
  $fmtHMS     = fn($h,$m,$s) => $h.':'.str_pad($m,2,'0',STR_PAD_LEFT).':'.str_pad($s,2,'0',STR_PAD_LEFT);
  $fmtHM      = fn($h,$m)    => $h.':'.str_pad($m,2,'0',STR_PAD_LEFT);
@endphp

{{-- Logout Modal --}}
<div class="modal-overlay" id="logoutModal">
  <div class="modal-box">
    <div class="modal-icon">🚪</div>
    <div class="modal-title">Sign Out</div>
    <div class="modal-sub">Are you sure you want to sign out?</div>
    <div class="modal-btns">
      <button class="btn-cancel" onclick="closeLogout()">Cancel</button>
      <form method="POST" action="{{ route('logout') }}" style="flex:1">
        @csrf
        <button type="submit" class="btn-confirm" style="width:100%">Sign Out</button>
      </form>
    </div>
  </div>
</div>

<div class="overlay" id="overlay" onclick="closeSidebar()"></div>

<div class="shell">

  {{-- Sidebar --}}
  <aside class="sidebar" id="sidebar">
    <div>
      <div class="logo-wrap">
        <div class="logo-icon">OJT</div>
        <div>
          <div class="logo-name">DTR Portal</div>
          <div class="logo-sub">Student View</div>
        </div>
      </div>
      <nav class="nav">
        <a href="{{ route('dashboard') }}" class="nav-item active">
          <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
          Dashboard
        </a>
        <a href="{{ route('dtr') }}" class="nav-item">
          <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
          DTR Form
        </a>
      </nav>
    </div>
    <div class="profile-wrap">
      <div class="profile-box">
        <div class="avatar">
          @if($student['photo_url'])
            <img src="{{ $student['photo_url'] }}" alt="photo" style="width:100%;height:100%;object-fit:cover;border-radius:50%"/>
          @else
            {{ $initials }}
          @endif
        </div>
        <div>
          <div class="profile-name">{{ $name }}</div>
          <div class="profile-id">#{{ $student['student_id'] }}</div>
        </div>
      </div>
      <button onclick="openLogout()" class="btn-logout">Sign out</button>
    </div>
  </aside>

  {{-- Main --}}
  <main class="main">

    {{-- Mobile bar --}}
    <div class="mobile-bar">
      <button class="hamburger" onclick="openSidebar()">
        <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
      </button>
      <div class="mobile-logo">DTR <span>Portal</span></div>
      <div class="mobile-avatar">
        @if($student['photo_url'])
          <img src="{{ $student['photo_url'] }}" alt="photo" style="width:100%;height:100%;object-fit:cover;border-radius:50%"/>
        @else
          {{ $initials }}
        @endif
      </div>
    </div>

    {{-- Topbar --}}
    <div class="topbar fade-in">
      <div>
        <div class="welcome">Good to see you</div>
        <div class="tb-title">Welcome back, <span>{{ $firstName }}</span></div>
      </div>
      <div class="topbar-right">
        <div class="clock" id="clock">--:--:--</div>
        <div class="date"  id="date"></div>
        <div><span class="status-pill"><span class="status-dot"></span>{{ $student['status'] ?? 'Active' }}</span></div>
      </div>
    </div>

    {{-- Student Card --}}
    <div class="student-card fade-in">
      <div class="student-banner"></div>
      <div class="student-body">
        <div class="student-top">
          <div class="student-photo">
            @if($student['photo_url'])
              <img src="{{ $student['photo_url'] }}" alt="photo" style="width:100%;height:100%;object-fit:cover"/>
            @else
              {{ $initials }}
            @endif
          </div>
          <div>
            <div class="student-name">{{ $name }}</div>
            <div class="student-id">#{{ $student['student_id'] }}</div>
            <span class="student-status">
              <span style="width:6px;height:6px;border-radius:50%;background:currentColor;display:inline-block"></span>
              {{ $student['status'] ?? 'Active' }}
            </span>
          </div>
        </div>
        <div class="info-grid">
          @foreach([
            ['School',      $student['school']      ?? '—'],
            ['Coordinator', $student['coordinator'] ?? '—'],
            ['Status',      $student['status']      ?? 'Active'],
            ['Contact No.', $student['contact']     ?? '—'],
            ['Email',       $student['email']       ?? '—'],
            ['Student ID',  '#'.$student['student_id']],
          ] as [$label, $value])
          <div class="info-cell">
            <div class="info-label">{{ $label }}</div>
            <div class="info-value" title="{{ $value }}">{{ $value }}</div>
          </div>
          @endforeach
        </div>
      </div>
    </div>

    {{-- Stats --}}
    <div class="stats">
      <div class="stat">
        <div class="stat-bar" style="background:linear-gradient(90deg,#3b82f6,#6366f1)"></div>
        <div class="stat-icon" style="background:#eff6ff">🎯</div>
        <div class="stat-label">Required Hours</div>
        <div class="stat-value" style="color:#3b82f6">{{ $stats['totalHours'] }}:00</div>
        <div class="stat-sub">Total OJT hours</div>
      </div>
      <div class="stat">
        <div class="stat-bar" style="background:linear-gradient(90deg,#22c55e,#16a34a)"></div>
        <div class="stat-icon" style="background:#f0fdf4">✅</div>
        <div class="stat-label">Rendered Hours</div>
        <div class="stat-value" style="color:#16a34a">{{ $fmtHMS($stats['rH'],$stats['rM'],$stats['rS']) }}</div>
        <div class="stat-sub">Completed so far</div>
      </div>
      <div class="stat">
        <div class="stat-bar" style="background:linear-gradient(90deg,#f59e0b,#f97316)"></div>
        <div class="stat-icon" style="background:#fffbeb">⏳</div>
        <div class="stat-label">Remaining Hours</div>
        <div class="stat-value" style="color:#f59e0b">{{ $fmtHM($stats['remH'],$stats['remM']) }}</div>
        <div class="stat-sub">Still needed</div>
      </div>
      <div class="stat">
        <div class="stat-bar" style="background:linear-gradient(90deg,#8b5cf6,#a855f7)"></div>
        <div class="stat-icon" style="background:#faf5ff">📈</div>
        <div class="stat-label">Progress</div>
        <div class="stat-value" style="color:#8b5cf6">{{ $pct }}%</div>
        <div class="stat-sub">Overall completion</div>
      </div>
    </div>

    {{-- Bottom --}}
    <div class="bottom fade-in">
      {{-- Progress card --}}
      <div class="card">
        <div class="card-header">
          <div class="card-title">OJT Progress</div>
          <div class="card-badge">{{ $pct }}% Complete</div>
        </div>
        <div class="prog-track">
          <div class="prog-fill" style="width:{{ min($pct,100) }}%"></div>
        </div>
        <div class="prog-labels">
          <span>{{ $fmtHMS($stats['rH'],$stats['rM'],$stats['rS']) }} rendered</span>
          <span>{{ $stats['totalHours'] }}:00:00 required</span>
        </div>
        <div style="margin-top:18px;display:flex;flex-direction:column;gap:10px">
          @foreach([
            ['Rendered',  $fmtHMS($stats['rH'],$stats['rM'],$stats['rS']), $pct,       '#3b82f6'],
            ['Remaining', $fmtHM($stats['remH'],$stats['remM']),            100-$pct,   '#e2e8f0'],
          ] as [$label, $val, $w, $color])
          <div>
            <div style="display:flex;justify-content:space-between;margin-bottom:5px">
              <span style="font-size:12px;color:#64748b;font-weight:500">{{ $label }}</span>
              <span style="font-size:12px;font-family:'JetBrains Mono',monospace;color:#1e293b;font-weight:600">{{ $val }}</span>
            </div>
            <div style="height:5px;background:#f1f5f9;border-radius:4px;overflow:hidden">
              <div style="height:100%;width:{{ min($w,100) }}%;background:{{ $color }};border-radius:4px"></div>
            </div>
          </div>
          @endforeach
        </div>
      </div>

      {{-- Scan logs --}}
      <div class="card">
        <div class="card-header">
          <div class="card-title">Recent Scan Logs</div>
          <div style="font-size:11px;color:#94a3b8">{{ count($logs) }} entries</div>
        </div>
        @if(count($logs) === 0)
          <div class="empty">No scan logs found.</div>
        @else
          @foreach($logs as $log)
          <div class="log-row">
            <div>
              <div class="log-date">{{ $log->ScanDate }}</div>
              <div class="log-time">{{ $log->ScanTime ?? '—' }}</div>
            </div>
            <div style="text-align:right">
              <span class="{{ $log->ScanType === 'IN' ? 'log-in' : 'log-out' }}">{{ $log->ScanType }}</span>
              @if($log->DeviceName)
                <div style="font-size:10px;color:#94a3b8;margin-top:3px">{{ $log->DeviceName }}</div>
              @endif
            </div>
          </div>
          @endforeach
        @endif
      </div>
    </div>

  </main>
</div>

<script>
  function tick() {
    const now = new Date();
    document.getElementById('clock').textContent = now.toLocaleTimeString('en-US',{hour:'2-digit',minute:'2-digit',second:'2-digit'});
    document.getElementById('date').textContent  = now.toLocaleDateString('en-US',{weekday:'long',month:'long',day:'numeric',year:'numeric'});
  }
  tick(); setInterval(tick, 1000);
  function openSidebar()  { document.getElementById('sidebar').classList.add('open'); document.getElementById('overlay').classList.add('open'); }
  function closeSidebar() { document.getElementById('sidebar').classList.remove('open'); document.getElementById('overlay').classList.remove('open'); }
  function openLogout()   { document.getElementById('logoutModal').classList.add('show'); }
  function closeLogout()  { document.getElementById('logoutModal').classList.remove('show'); }
</script>
</body>
</html>