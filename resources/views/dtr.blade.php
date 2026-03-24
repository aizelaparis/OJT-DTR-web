<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>DTR Portal — DTR Form</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html, body { background: #f0f4f8; font-family: 'Plus Jakarta Sans', sans-serif; }
    .shell { display: flex; min-height: 100vh; }
    .overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.4); z-index: 40; }
    .overlay.open { display: block; }

    /* Sidebar */
    .sidebar { width: 256px; flex-shrink: 0; background: #fff; border-right: 1px solid #e2eaf3; display: flex; flex-direction: column; justify-content: space-between; padding: 24px 0; position: sticky; top: 0; height: 100vh; box-shadow: 2px 0 12px rgba(99,140,199,0.07); z-index: 50; transition: transform 0.3s ease; }
    .logo-wrap { display: flex; align-items: center; gap: 11px; padding: 0 22px 24px; border-bottom: 1px solid #eef2f8; }
    .logo-icon { width: 40px; height: 40px; border-radius: 12px; background: linear-gradient(135deg,#3b82f6,#6366f1); display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 800; color: #fff; box-shadow: 0 4px 12px rgba(59,130,246,0.35); }
    .logo-name { font-size: 15px; font-weight: 700; color: #1e293b; }
    .logo-sub  { font-size: 11px; color: #94a3b8; }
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
    .mobile-bar { display: none; align-items: center; justify-content: space-between; background: #fff; padding: 14px 18px; margin-bottom: 16px; border-radius: 14px; border: 1px solid #e2eaf3; }
    .hamburger  { background: none; border: none; cursor: pointer; padding: 4px; color: #64748b; }
    .mobile-logo { font-size: 15px; font-weight: 800; color: #1e293b; }
    .mobile-logo span { color: #3b82f6; }
    .mobile-avatar { width: 32px; height: 32px; border-radius: 50%; background: linear-gradient(135deg,#3b82f6,#6366f1); display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 700; color: #fff; overflow: hidden; border: 2px solid #bfdbfe; }

    .topbar { display: flex; justify-content: space-between; align-items: center; background: #fff; border-radius: 16px; padding: 16px 24px; margin-bottom: 20px; box-shadow: 0 2px 12px rgba(99,140,199,0.08); border: 1px solid #e2eaf3; flex-wrap: wrap; gap: 12px; }
    .welcome  { font-size: 11px; font-weight: 600; color: #94a3b8; letter-spacing: 1.5px; text-transform: uppercase; margin-bottom: 3px; }
    .tb-title { font-size: 22px; font-weight: 800; color: #1e293b; }
    .tb-title span { color: #3b82f6; }
    .status-pill { display: inline-flex; align-items: center; gap: 6px; background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 20px; padding: 5px 14px; font-size: 12px; color: #16a34a; font-weight: 600; }
    .status-dot  { width: 6px; height: 6px; border-radius: 50%; background: #22c55e; animation: pulse 2s infinite; }
    @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:0.4} }

    /* Form card */
    .card { background: #fff; border-radius: 16px; padding: 22px 24px; margin-bottom: 20px; border: 1px solid #e2eaf3; box-shadow: 0 2px 12px rgba(99,140,199,0.08); }
    .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 10px; }
    .card-title  { font-size: 15px; font-weight: 700; color: #1e293b; display: flex; align-items: center; gap: 8px; }
    .badge-new  { font-size: 10px; font-weight: 700; padding: 3px 10px; border-radius: 20px; background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; }
    .badge-edit { font-size: 10px; font-weight: 700; padding: 3px 10px; border-radius: 20px; background: #fffbeb; color: #d97706; border: 1px solid #fde68a; }
    .btn-clear  { font-size: 12px; padding: 6px 14px; border: 1px solid #e2eaf3; border-radius: 8px; background: #f8fafc; color: #64748b; cursor: pointer; font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 500; }

    .row3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 14px; margin-bottom: 14px; }
    .row2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px; }
    .f-group { display: flex; flex-direction: column; gap: 6px; }
    .f-label { font-size: 11px; font-weight: 700; color: #64748b; letter-spacing: 0.8px; text-transform: uppercase; }
    .f-input { padding: 10px 13px; background: #f8faff; border: 1.5px solid #e2eaf3; border-radius: 10px; font-size: 13px; color: #1e293b; outline: none; width: 100%; font-family: 'Plus Jakarta Sans', sans-serif; transition: all 0.18s; font-weight: 500; }
    .f-input:focus { border-color: #3b82f6; background: #fff; box-shadow: 0 0 0 3px rgba(59,130,246,0.1); }
    .f-input-ro { padding: 10px 13px; background: #f1f5f9; border: 1.5px solid #e2e8f0; border-radius: 10px; font-size: 13px; color: #94a3b8; width: 100%; font-family: 'JetBrains Mono', monospace; }
    .f-textarea { padding: 10px 13px; background: #f8faff; border: 1.5px solid #e2eaf3; border-radius: 10px; font-size: 13px; color: #1e293b; outline: none; width: 100%; resize: vertical; font-family: 'Plus Jakarta Sans', sans-serif; }
    .f-textarea:focus { border-color: #3b82f6; background: #fff; }
    select.f-input { cursor: pointer; }
    .f-time { display: flex; align-items: center; gap: 3px; background: #f8faff; border: 1.5px solid #e2eaf3; border-radius: 10px; padding: 7px 10px; }
    .f-tsel { border: none; outline: none; font-size: 13px; color: #1e293b; background: transparent; cursor: pointer; font-family: 'JetBrains Mono', monospace; font-weight: 600; padding: 2px 3px; }
    .f-ampm { color: #2563eb; font-weight: 700; font-size: 12px; }
    .f-colon { font-size: 15px; font-weight: 700; color: #cbd5e1; }
    .f-24h   { margin-left: 6px; font-size: 10px; color: #94a3b8; font-family: 'JetBrains Mono', monospace; border-left: 1.5px solid #e2eaf3; padding-left: 6px; }
    .f-note  { font-size: 11px; color: #94a3b8; margin-bottom: 16px; line-height: 1.6; }
    .f-err   { font-size: 13px; color: #dc2626; background: #fff5f5; border: 1px solid #fecaca; border-radius: 10px; padding: 10px 14px; margin-bottom: 14px; font-weight: 500; }
    .f-ok    { font-size: 13px; color: #16a34a; background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 10px; padding: 10px 14px; margin-bottom: 14px; font-weight: 500; }
    .btn-row { display: flex; gap: 10px; flex-wrap: wrap; }
    .btn-act { padding: 11px 22px; border: none; border-radius: 10px; font-size: 13px; font-weight: 700; cursor: pointer; font-family: 'Plus Jakarta Sans', sans-serif; transition: all 0.18s; white-space: nowrap; }
    .btn-act:hover { transform: translateY(-1px); }
    .btn-post   { background: linear-gradient(135deg,#16a34a,#22c55e); color: #fff; box-shadow: 0 4px 12px rgba(34,197,94,0.3); }
    .btn-update { background: linear-gradient(135deg,#2563eb,#3b82f6); color: #fff; box-shadow: 0 4px 12px rgba(59,130,246,0.3); }
    .btn-delete { background: linear-gradient(135deg,#dc2626,#ef4444); color: #fff; box-shadow: 0 4px 12px rgba(239,68,68,0.3); }
    .btn-dis    { opacity: 0.4; cursor: not-allowed; transform: none !important; }

    /* Table */
    .rec-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; flex-wrap: wrap; gap: 8px; }
    .total-badge { font-size: 12px; background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; padding: 4px 12px; border-radius: 20px; font-weight: 600; font-family: 'JetBrains Mono', monospace; }
    .tbl-wrap { overflow-x: auto; border-radius: 12px; border: 1px solid #e2eaf3; }
    .tbl { width: 100%; border-collapse: collapse; font-size: 13px; min-width: 600px; }
    .th { padding: 11px 14px; text-align: left; font-size: 10px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 1.2px; background: #f8faff; border-bottom: 1.5px solid #e2eaf3; white-space: nowrap; }
    .tr { border-bottom: 1px solid #f1f5f9; transition: background 0.15s; cursor: pointer; }
    .tr:hover { background: #f0f7ff; }
    .tr.selected { background: #eff6ff; outline: 2px solid #bfdbfe; }
    .tr:last-child { border-bottom: none; }
    .td { padding: 12px 14px; color: #475569; vertical-align: middle; }
    .td-mono { font-family: 'JetBrains Mono', monospace; font-size: 12px; color: #334155; font-weight: 500; }
    .td-trunc { padding: 12px 14px; color: #64748b; max-width: 110px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font-size: 12px; }
    .st-badge { font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 20px; }
    .del-btn { padding: 5px 10px; border: 1px solid #fecaca; border-radius: 6px; background: #fff5f5; color: #dc2626; font-size: 12px; cursor: pointer; font-weight: 600; }
    .del-btn:hover { background: #fee2e2; }
    .empty-td { padding: 40px 0; text-align: center; color: #94a3b8; font-size: 13px; }

    /* Pagination */
    .pagination { display: flex; align-items: center; justify-content: center; gap: 14px; margin-top: 18px; padding-top: 16px; border-top: 1px solid #f1f5f9; }
    .page-btn { padding: 8px 18px; border: 1.5px solid #e2eaf3; border-radius: 8px; background: #fff; font-size: 13px; color: #64748b; cursor: pointer; font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 600; text-decoration: none; transition: all 0.18s; }
    .page-btn:hover { border-color: #3b82f6; color: #2563eb; background: #eff6ff; }
    .page-btn.dis { opacity: 0.35; cursor: not-allowed; pointer-events: none; }
    .page-info { font-size: 12px; color: #94a3b8; font-family: 'JetBrains Mono', monospace; }

    /* Logout modal */
    .modal-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.4); z-index: 9999; align-items: center; justify-content: center; }
    .modal-overlay.show { display: flex; }
    .modal-box   { background: #fff; border-radius: 18px; padding: 32px 36px; text-align: center; max-width: 320px; width: 90%; box-shadow: 0 8px 40px rgba(0,0,0,0.18); }
    .modal-title { font-size: 18px; font-weight: 800; color: #1e293b; margin-bottom: 8px; }
    .modal-sub   { font-size: 13px; color: #64748b; margin-bottom: 24px; }
    .modal-btns  { display: flex; gap: 10px; }
    .btn-cancel  { flex: 1; padding: 10px; border: 1.5px solid #e2eaf3; border-radius: 10px; background: #fff; color: #64748b; font-weight: 600; font-size: 13px; cursor: pointer; font-family: 'Plus Jakarta Sans', sans-serif; }
    .btn-confirm { flex: 1; padding: 10px; border: none; border-radius: 10px; background: #ef4444; color: #fff; font-weight: 600; font-size: 13px; cursor: pointer; font-family: 'Plus Jakarta Sans', sans-serif; }

    .fade-in { animation: fadeUp 0.45s ease both; }
    @keyframes fadeUp { from{opacity:0;transform:translateY(10px)} to{opacity:1;transform:translateY(0)} }

    @media (max-width: 768px) {
      .sidebar { position: fixed; top: 0; left: 0; height: 100vh; transform: translateX(-100%); }
      .sidebar.open { transform: translateX(0); box-shadow: 4px 0 24px rgba(0,0,0,0.15); }
      .mobile-bar { display: flex; }
      .main { padding: 16px 16px 60px; }
      .row3 { grid-template-columns: 1fr 1fr; }
      .row2 { grid-template-columns: 1fr; }
      .btn-row { gap: 8px; }
      .btn-act { padding: 10px 16px; font-size: 12px; flex: 1; text-align: center; }
    }
    @media (max-width: 540px) {
      .row3 { grid-template-columns: 1fr; }
      .f-24h { display: none; }
    }
  </style>
</head>
<body>

@php
  $student   = session('student');
  $name      = $student['name'] ?? $student['fullname'] ?? 'Student';
  $firstName = explode(' ', $name)[0];
  $initials  = strtoupper(substr($name,0,1).(strpos($name,' ')!==false?substr($name,strpos($name,' ')+1,1):''));
  $hours     = ['12','1','2','3','4','5','6','7','8','9','10','11'];
  $minutes   = ['00','15','30','45'];
  $statuses  = ['Regular','Holiday','Absent','Excuse'];

  // Status styles
  $stStyle = fn($s) => match($s) {
    'Regular' => 'color:#16a34a;background:#f0fdf4;border:1px solid #bbf7d0',
    'Holiday' => 'color:#2563eb;background:#eff6ff;border:1px solid #bfdbfe',
    'Absent'  => 'color:#dc2626;background:#fff5f5;border:1px solid #fecaca',
    'Excuse'  => 'color:#d97706;background:#fffbeb;border:1px solid #fde68a',
    default   => 'color:#64748b;background:#f8fafc;border:1px solid #e2e8f0',
  };

  // Convert HH:MM to 12h parts
  $to12 = function($val) {
    [$h, $m] = array_map('intval', explode(':', $val.':00'));
    $ampm = $h < 12 ? 'AM' : 'PM';
    $hour = $h % 12 === 0 ? '12' : (string)($h % 12);
    return ['hour' => $hour, 'minute' => str_pad($m,2,'0',STR_PAD_LEFT), 'ampm' => $ampm];
  };

  $fmt12 = function($val) {
    if (!$val || $val === '—') return '—';
    [$h, $m] = array_map('intval', explode(':', $val.':00'));
    $ampm = $h < 12 ? 'AM' : 'PM';
    $hour = $h % 12 === 0 ? 12 : $h % 12;
    return $hour.':'.str_pad($m,2,'0',STR_PAD_LEFT).' '.$ampm;
  };

  // Selected record from session flash
  $sel = session('selected_record');
@endphp

{{-- Logout Modal --}}
<div class="modal-overlay" id="logoutModal">
  <div class="modal-box">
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
          <div class="logo-sub">Student View — {{ $firstName }}</div>
        </div>
      </div>
      <nav class="nav">
        <a href="{{ route('dashboard') }}" class="nav-item">
          <svg class="nav-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
          Dashboard
        </a>
        <a href="{{ route('dtr') }}" class="nav-item active">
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

    <div class="mobile-bar">
      <button class="hamburger" onclick="openSidebar()">
        <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
      </button>
      <div class="mobile-logo">DTR <span>Form</span></div>
      <div class="mobile-avatar">
        @if($student['photo_url'])
          <img src="{{ $student['photo_url'] }}" alt="photo" style="width:100%;height:100%;object-fit:cover;border-radius:50%"/>
        @else {{ $initials }} @endif
      </div>
    </div>

    <div class="topbar fade-in">
      <div>
        <div class="welcome">Daily Time Record</div>
        <div class="tb-title">DTR <span>Form</span></div>
      </div>
      <div>
        <span class="status-pill"><span class="status-dot"></span>{{ $student['status'] ?? 'Active' }}</span>
      </div>
    </div>

    {{-- Form Card --}}
    <div class="card fade-in">
      <div class="card-header">
        <div class="card-title">
          {{ $sel ? '✏️ Edit Entry' : '➕ New Entry' }}
          <span class="{{ $sel ? 'badge-edit' : 'badge-new' }}">{{ $sel ? 'EDITING' : 'NEW' }}</span>
        </div>
        @if($sel)
          <a href="{{ route('dtr') }}" class="btn-clear">✕ Clear / New</a>
        @endif
      </div>

      @if(session('form_error'))
        <div class="f-err">⚠ {{ session('form_error') }}</div>
      @endif
      @if(session('form_success'))
        <div class="f-ok">✓ {{ session('form_success') }}</div>
      @endif

      <form method="POST" action="{{ $sel ? route('dtr.update') : route('dtr.store') }}" id="dtrForm">
        @csrf
        @if($sel)
          <input type="hidden" name="dtr_id" value="{{ $sel['dtr_id'] }}"/>
        @endif

        {{-- Row 1 --}}
        <div class="row3">
          <div class="f-group">
            <label class="f-label">Student ID</label>
            <div class="f-input-ro">{{ $student['student_id'] }}</div>
          </div>
          <div class="f-group">
            <label class="f-label">Full Name</label>
            <div class="f-input-ro">{{ $name }}</div>
          </div>
          <div class="f-group">
            <label class="f-label">Date</label>
            <input type="date" name="date" class="f-input"
                   value="{{ $sel['DateReport'] ?? date('Y-m-d') }}" required/>
          </div>
        </div>

        {{-- Row 2 — Time pickers --}}
        <div class="row3">
          @foreach([
            ['time_in',  'Time In',  $sel['TimeIn']  ?? '08:00'],
            ['time_out', 'Time Out', $sel['TimeOut'] ?? '17:00'],
          ] as [$fname, $flabel, $fval])
          @php $t = $to12($fval); @endphp
          <div class="f-group">
            <label class="f-label">{{ $flabel }}</label>
            <div class="f-time" id="wrap_{{ $fname }}">
              <select class="f-tsel" id="h_{{ $fname }}" onchange="updateHidden('{{ $fname }}')">
                @foreach($hours as $h)
                  <option value="{{ $h }}" {{ $t['hour']===$h?'selected':'' }}>{{ $h }}</option>
                @endforeach
              </select>
              <span class="f-colon">:</span>
              <select class="f-tsel" id="m_{{ $fname }}" onchange="updateHidden('{{ $fname }}')">
                @foreach($minutes as $m)
                  <option value="{{ $m }}" {{ $t['minute']===$m?'selected':'' }}>{{ $m }}</option>
                @endforeach
              </select>
              <select class="f-tsel f-ampm" id="ap_{{ $fname }}" onchange="updateHidden('{{ $fname }}')">
                <option value="AM" {{ $t['ampm']==='AM'?'selected':'' }}>AM</option>
                <option value="PM" {{ $t['ampm']==='PM'?'selected':'' }}>PM</option>
              </select>
              <span class="f-24h" id="display_{{ $fname }}">{{ $fval }}</span>
            </div>
            <input type="hidden" name="{{ $fname }}" id="{{ $fname }}" value="{{ $fval }}"/>
          </div>
          @endforeach

          <div class="f-group">
            <label class="f-label">Status</label>
            <select name="status" class="f-input">
              @foreach($statuses as $st)
                <option value="{{ $st }}" {{ ($sel['Status']??'Regular')===$st?'selected':'' }}>{{ $st }}</option>
              @endforeach
            </select>
          </div>
        </div>

        {{-- Notes --}}
        <div class="f-group" style="margin-bottom:14px">
          <label class="f-label">Notes</label>
          <textarea name="note" class="f-textarea" rows="2" placeholder="Optional notes…">{{ $sel['Note'] ?? '' }}</textarea>
        </div>

        {{-- Row 4 — Todo & DSR --}}
        <div class="row2">
          @foreach([
            ['todo', 'To-Do Time', $sel['Todo_text'] ?? '08:00'],
            ['dsr',  'DSR Time',   $sel['Dsr_text']  ?? '17:00'],
          ] as [$fname, $flabel, $fval])
          @php $t = $to12($fval); @endphp
          <div class="f-group">
            <label class="f-label">{{ $flabel }}</label>
            <div class="f-time">
              <select class="f-tsel" id="h_{{ $fname }}" onchange="updateHidden('{{ $fname }}')">
                @foreach($hours as $h)
                  <option value="{{ $h }}" {{ $t['hour']===$h?'selected':'' }}>{{ $h }}</option>
                @endforeach
              </select>
              <span class="f-colon">:</span>
              <select class="f-tsel" id="m_{{ $fname }}" onchange="updateHidden('{{ $fname }}')">
                @foreach($minutes as $m)
                  <option value="{{ $m }}" {{ $t['minute']===$m?'selected':'' }}>{{ $m }}</option>
                @endforeach
              </select>
              <select class="f-tsel f-ampm" id="ap_{{ $fname }}" onchange="updateHidden('{{ $fname }}')">
                <option value="AM" {{ $t['ampm']==='AM'?'selected':'' }}>AM</option>
                <option value="PM" {{ $t['ampm']==='PM'?'selected':'' }}>PM</option>
              </select>
              <span class="f-24h" id="display_{{ $fname }}">{{ $fval }}</span>
            </div>
            <input type="hidden" name="{{ $fname }}" id="{{ $fname }}" value="{{ $fval }}"/>
          </div>
          @endforeach
        </div>

        <div class="f-note">Standard: Time-in 8:00 AM · Time-Out 5:00 PM · Lunch 12:00–1:00 PM deducted automatically</div>

        <div class="btn-row">
          <button type="submit" form="dtrForm"
                  class="btn-act btn-post {{ $sel ? 'btn-dis' : '' }}"
                  {{ $sel ? 'disabled' : '' }}
                  formaction="{{ route('dtr.store') }}">
            ✔ Post
          </button>
          <button type="submit" form="dtrForm"
                  class="btn-act btn-update {{ !$sel ? 'btn-dis' : '' }}"
                  {{ !$sel ? 'disabled' : '' }}
                  formaction="{{ route('dtr.update') }}">
            ✔ Update
          </button>
          @if($sel)
          <form method="POST" action="{{ route('dtr.destroy') }}" style="display:inline"
                onsubmit="return confirm('Delete this DTR entry?')">
            @csrf
            <input type="hidden" name="dtr_id" value="{{ $sel['dtr_id'] }}"/>
            <button type="submit" class="btn-act btn-delete">✕ Delete</button>
          </form>
          @else
          <button type="button" class="btn-act btn-delete btn-dis" disabled>✕ Delete</button>
          @endif
        </div>
      </form>
    </div>

    {{-- Records Card --}}
    <div class="card fade-in">
      <div class="rec-header">
        <div class="card-title" style="font-size:15px;font-weight:700;color:#1e293b">Records</div>
        <span class="total-badge">Total: {{ $total }}</span>
      </div>

      <div class="tbl-wrap">
        <table class="tbl">
          <thead>
            <tr>
              @foreach(['Report Date','Time In','Time Out','Status','Notes','To-Do','DSR',''] as $h)
                <th class="th">{{ $h }}</th>
              @endforeach
            </tr>
          </thead>
          <tbody>
            @forelse($records as $rec)
            <tr class="tr {{ ($sel && $sel['dtr_id']==$rec['dtr_id']) ? 'selected' : '' }}"
                onclick="selectRow({{ json_encode($rec) }})">
              <td class="td" style="font-weight:700;color:#1e293b">{{ $rec['DateReport'] }}</td>
              <td class="td td-mono">{{ $fmt12($rec['TimeIn']) }}</td>
              <td class="td td-mono">{{ $fmt12($rec['TimeOut']) }}</td>
              <td class="td"><span class="st-badge" style="{{ $stStyle($rec['Status']) }}">{{ $rec['Status'] }}</span></td>
              <td class="td-trunc">{{ $rec['Note'] ?: '—' }}</td>
              <td class="td td-mono">{{ $fmt12($rec['Todo_text']) }}</td>
              <td class="td td-mono">{{ $fmt12($rec['Dsr_text']) }}</td>
              <td class="td">
                <form method="POST" action="{{ route('dtr.destroy') }}"
                      onsubmit="event.stopPropagation();return confirm('Delete this entry?')">
                  @csrf
                  <input type="hidden" name="dtr_id" value="{{ $rec['dtr_id'] }}"/>
                  <button type="submit" class="del-btn" onclick="event.stopPropagation()">✕</button>
                </form>
              </td>
            </tr>
            @empty
            <tr><td colspan="8" class="empty-td">No records yet. Post your first entry above.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

  </main>
</div>

<script>
  const HOURS   = ['12','1','2','3','4','5','6','7','8','9','10','11'];
  const MINUTES = ['00','15','30','45'];

  function to24(hour, minute, ampm) {
    let h = parseInt(hour);
    if (ampm === 'AM' && h === 12) h = 0;
    if (ampm === 'PM' && h !== 12) h += 12;
    return String(h).padStart(2,'0') + ':' + minute;
  }

  function updateHidden(field) {
    const h    = document.getElementById('h_'  + field).value;
    const m    = document.getElementById('m_'  + field).value;
    const ap   = document.getElementById('ap_' + field).value;
    const val  = to24(h, m, ap);
    document.getElementById(field).value = val;
    const disp = document.getElementById('display_' + field);
    if (disp) disp.textContent = val;
  }

  function setTimePicker(field, val) {
    if (!val || val === '—' || val === '00:00') return;
    const [hh, mm] = val.split(':').map(Number);
    const ampm = hh < 12 ? 'AM' : 'PM';
    const hour = hh % 12 === 0 ? '12' : String(hh % 12);
    const min  = String(mm).padStart(2,'0');
    document.getElementById('h_'  + field).value = hour;
    document.getElementById('m_'  + field).value = min;
    document.getElementById('ap_' + field).value = ampm;
    document.getElementById(field).value = val;
    const disp = document.getElementById('display_' + field);
    if (disp) disp.textContent = val;
  }

 function selectRow(rec) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route("dtr.select") }}';
    form.innerHTML = `
      <input type="hidden" name="_token" value="{{ csrf_token() }}"/>
      <input type="hidden" name="sel_id" value="${rec.dtr_id}"/>
    `;
    document.body.appendChild(form);
    form.submit();
}

  function openSidebar()  { document.getElementById('sidebar').classList.add('open'); document.getElementById('overlay').classList.add('open'); }
  function closeSidebar() { document.getElementById('sidebar').classList.remove('open'); document.getElementById('overlay').classList.remove('open'); }
  function openLogout()   { document.getElementById('logoutModal').classList.add('show'); }
  function closeLogout()  { document.getElementById('logoutModal').classList.remove('show'); }

  // Auto-hide alerts
  setTimeout(() => {
    document.querySelectorAll('.f-err,.f-ok').forEach(el => { el.style.transition='opacity 0.5s'; el.style.opacity='0'; });
  }, 3500);
</script>
</body>
</html>