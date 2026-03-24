<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        if (!session('student')) return redirect()->route('login');

        $studentId = session('student')['student_id'];

        // Refresh stats
        $hoursRow = DB::selectOne("
            SELECT SUM(TIME_TO_SEC(T_Hours)) AS total_seconds
            FROM dtr_tbl
            WHERE Student_ID = ?
              AND T_Hours IS NOT NULL
              AND Status != 'Absent'
        ", [$studentId]);

        $rec = DB::selectOne("
            SELECT TotalHours, Status FROM studentrec WHERE StudentID = ? LIMIT 1
        ", [$studentId]);

        $totalSeconds = (int)($hoursRow->total_seconds ?? 0);
        $totalHours   = (int)($rec->TotalHours ?? session('student')['total_hours'] ?? 0);
        $rH  = (int)floor($totalSeconds / 3600);
        $rM  = (int)floor(($totalSeconds % 3600) / 60);
        $rS  = (int)($totalSeconds % 60);
        $renderedDec  = $totalSeconds / 3600;
        $remainingDec = max(0, $totalHours - $renderedDec);
        $remH = (int)floor($remainingDec);
        $remM = (int)round(($remainingDec - $remH) * 60);
        $pct  = $totalHours > 0 ? min(100, round(($renderedDec / $totalHours) * 100, 1)) : 0;

        // Recent scan logs
        $logs = DB::select("
            SELECT ID, StudentID,
                   DATE(ScanTime) AS ScanDate,
                   TIME_FORMAT(TIME(ScanTime), '%H:%i:%s') AS ScanTime,
                   ScanType, DeviceName
            FROM scan_logs
            WHERE StudentID = ?
            ORDER BY ScanTime DESC
            LIMIT 10
        ", [$studentId]);

        $stats = compact('totalHours','rH','rM','rS','renderedDec','remH','remM','pct');

        return view('dashboard', compact('stats', 'logs'));
    }
}