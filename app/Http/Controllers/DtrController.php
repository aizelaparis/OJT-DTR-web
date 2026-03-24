<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DtrController
{
    // ── Show DTR Page ─────────────────────────────────────────────────────
    public function index()
    {
        if (!session('student')) return redirect()->route('login');

        $studentId = session('student')['student_id'];
        $records   = $this->getRecords($studentId, 20, 0);
        $total     = DB::selectOne(
            "SELECT COUNT(*) AS cnt FROM dtr_tbl WHERE Student_ID = ?",
            [$studentId]
        )->cnt;

        $sel = session('selected_record');

        return view('dtr', compact('records', 'total', 'sel'));
    }

    // ── Select a row for editing (stores in session) ──────────────────────
    public function select(Request $request)
    {
        if (!session('student')) return redirect()->route('login');

        $studentId = session('student')['student_id'];
        $selId     = (int)$request->sel_id;

        $row = DB::selectOne(
            "SELECT * FROM dtr_tbl WHERE dtr_id = ? AND Student_ID = ?",
            [$selId, $studentId]
        );

        if ($row) {
            session(['selected_record' => [
                'dtr_id'     => $row->dtr_id,
                'DateReport' => $row->DateReport,
                'TimeIn'     => $this->fmtTime($row->TimeIn),
                'TimeOut'    => $this->fmtTime($row->TimeOut),
                'Status'     => $row->Status,
                'Note'       => $row->Note ?? '',
                'Todo_text'  => $this->fmtTime($row->ToDo),
                'Dsr_text'   => $this->fmtTime($row->DSR),
            ]]);
        }

        return redirect()->route('dtr');
    }

    // ── Get Records ───────────────────────────────────────────────────────
    private function getRecords($studentId, $limit, $offset)
    {
        $rows = DB::select("
            SELECT dtr_id, Student_ID, DateReport,
                   TimeIn, TimeOut, T_Hours,
                   Status, Note, ToDo, DSR
            FROM dtr_tbl
            WHERE Student_ID = ?
            ORDER BY DateReport DESC
            LIMIT ? OFFSET ?
        ", [$studentId, $limit, $offset]);

        return array_map(function ($r) {
            return [
                'dtr_id'     => $r->dtr_id,
                'Student_ID' => $r->Student_ID,
                'DateReport' => $r->DateReport,
                'TimeIn'     => $this->fmtTime($r->TimeIn),
                'TimeOut'    => $this->fmtTime($r->TimeOut),
                'T_Hours'    => $this->fmtTime($r->T_Hours),
                'Status'     => $r->Status,
                'Note'       => $r->Note,
                'Todo_text'  => $this->fmtTime($r->ToDo),
                'Dsr_text'   => $this->fmtTime($r->DSR),
            ];
        }, $rows);
    }

    // ── Format time helper ────────────────────────────────────────────────
    private function fmtTime($val)
    {
        if (!$val) return '00:00';
        $parts = explode(':', (string)$val);
        $h = (int)($parts[0] ?? 0);
        $m = (int)($parts[1] ?? 0);
        return sprintf('%02d:%02d', $h, $m);
    }

    // ── Calculate hours helper ────────────────────────────────────────────
    private function calcHours($timeIn, $timeOut)
    {
        [$inH,  $inM]  = array_map('intval', explode(':', $timeIn));
        [$outH, $outM] = array_map('intval', explode(':', $timeOut));

        $inMin  = $inH  * 60 + $inM;
        $outMin = $outH * 60 + $outM;

        // Lunch deduction 12:00–13:00
        $lunch = 0;
        if ($inMin < 780 && $outMin > 720) {
            $lunch = min($outMin, 780) - max($inMin, 720);
        }

        $totalMin = max(0, $outMin - $inMin - $lunch);
        $lateMin  = max(0, $inMin  - 480);   // late after 8:00 AM
        $underMin = max(0, 1020 - $outMin);  // undertime before 5:00 PM

        return compact('inH', 'inM', 'outH', 'outM', 'totalMin', 'lateMin', 'underMin');
    }

    // ── Store new DTR entry ───────────────────────────────────────────────
    public function store(Request $request)
    {
        if (!session('student')) return redirect()->route('login');

        $studentId = session('student')['student_id'];
        $date      = $request->date;
        $timeIn    = $request->time_in;
        $timeOut   = $request->time_out;
        $status    = $request->status ?? 'Regular';
        $note      = $request->note   ?? '';
        $todo      = $request->todo   ?? '08:00';
        $dsr       = $request->dsr    ?? '17:00';

        // Check duplicate date
        $exists = DB::selectOne(
            "SELECT dtr_id FROM dtr_tbl WHERE Student_ID = ? AND DateReport = ?",
            [$studentId, $date]
        );
        if ($exists) {
            return back()->with('form_error', 'A record for this date already exists.');
        }

        $c = $this->calcHours($timeIn, $timeOut);
        [$todoH, $todoM] = array_map('intval', explode(':', $todo));
        [$dsrH,  $dsrM]  = array_map('intval', explode(':', $dsr));

        $hours     = round($c['totalMin'] / 60, 2);
        $late      = round($c['lateMin']  / 60, 2);
        $undertime = round($c['underMin'] / 60, 2);

        DB::statement("
            INSERT INTO dtr_tbl
                (Student_ID, DateReport,
                 TimeIn,             TimeOut,
                 Hours, T_Hours,
                 Late,  T_Late,
                 UnderTime, T_UnderTime,
                 Status, Note,
                 ToDo,               DSR)
            VALUES
                (?, ?,
                 MAKETIME(?,?,0),    MAKETIME(?,?,0),
                 ?, MAKETIME(?,?,0),
                 ?, MAKETIME(?,?,0),
                 ?, MAKETIME(?,?,0),
                 ?, ?,
                 MAKETIME(?,?,0),    MAKETIME(?,?,0))
        ", [
            $studentId, $date,
            $c['inH'],  $c['inM'],
            $c['outH'], $c['outM'],
            $hours,     intdiv($c['totalMin'], 60), $c['totalMin'] % 60,
            $late,      intdiv($c['lateMin'],  60), $c['lateMin']  % 60,
            $undertime, intdiv($c['underMin'], 60), $c['underMin'] % 60,
            $status, $note,
            $todoH, $todoM,
            $dsrH,  $dsrM,
        ]);

        session()->forget('selected_record');
        return back()->with('form_success', 'Entry posted successfully.');
    }

    // ── Update existing DTR entry ─────────────────────────────────────────
    public function update(Request $request)
    {
        if (!session('student')) return redirect()->route('login');

        $studentId = session('student')['student_id'];
        $dtrId     = (int)$request->dtr_id;
        $date      = $request->date;
        $timeIn    = $request->time_in;
        $timeOut   = $request->time_out;
        $status    = $request->status ?? 'Regular';
        $note      = $request->note   ?? '';
        $todo      = $request->todo   ?? '08:00';
        $dsr       = $request->dsr    ?? '17:00';

        $c = $this->calcHours($timeIn, $timeOut);
        [$todoH, $todoM] = array_map('intval', explode(':', $todo));
        [$dsrH,  $dsrM]  = array_map('intval', explode(':', $dsr));

        $hours     = round($c['totalMin'] / 60, 2);
        $late      = round($c['lateMin']  / 60, 2);
        $undertime = round($c['underMin'] / 60, 2);

        DB::statement("
            UPDATE dtr_tbl SET
                DateReport  = ?,
                TimeIn      = MAKETIME(?,?,0),
                TimeOut     = MAKETIME(?,?,0),
                Hours       = ?,
                T_Hours     = MAKETIME(?,?,0),
                Late        = ?,
                T_Late      = MAKETIME(?,?,0),
                UnderTime   = ?,
                T_UnderTime = MAKETIME(?,?,0),
                Status      = ?,
                Note        = ?,
                ToDo        = MAKETIME(?,?,0),
                DSR         = MAKETIME(?,?,0)
            WHERE dtr_id = ? AND Student_ID = ?
        ", [
            $date,
            $c['inH'],  $c['inM'],
            $c['outH'], $c['outM'],
            $hours,     intdiv($c['totalMin'], 60), $c['totalMin'] % 60,
            $late,      intdiv($c['lateMin'],  60), $c['lateMin']  % 60,
            $undertime, intdiv($c['underMin'], 60), $c['underMin'] % 60,
            $status, $note,
            $todoH, $todoM,
            $dsrH,  $dsrM,
            $dtrId, $studentId,
        ]);

        session()->forget('selected_record');
        return back()->with('form_success', 'Entry updated successfully.');
    }

    // ── Delete DTR entry ──────────────────────────────────────────────────
    public function destroy(Request $request)
    {
        if (!session('student')) return redirect()->route('login');

        $studentId = session('student')['student_id'];
        $dtrId     = (int)$request->dtr_id;

        DB::delete(
            "DELETE FROM dtr_tbl WHERE dtr_id = ? AND Student_ID = ?",
            [$dtrId, $studentId]
        );

        session()->forget('selected_record');
        return back()->with('form_success', 'Entry deleted.');
    }
}