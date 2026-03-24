<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuthController
{
    public function showLogin()
    {
        if (session('student')) return redirect()->route('dashboard');
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'student_id' => 'required|string',
            'password'   => 'required|string',
        ]);

        $studentId = trim($request->student_id);
        $password  = $request->password;

        // Get user + student record
        $user = DB::selectOne("
            SELECT us.student_id, us.username, us.fullname, us.role, us.password,
                   sr.Name, sr.School, sr.Coordinator,
                   sr.ContactNoStudent, sr.EmailStudent,
                   sr.TotalHours, sr.Status,
                   sr.ContactNoCoordinator, sr.EmailCoordinator
            FROM users_student us
            LEFT JOIN studentrec sr ON sr.StudentID = us.student_id
            WHERE us.student_id = ?
            LIMIT 1
        ", [$studentId]);

        if (!$user) {
            return back()->with('error', 'Student ID not found.');
        }

        // Check password (supports bcrypt or plain)
        $valid = password_verify($password, $user->password) || $password === $user->password;
        if (!$valid) {
            return back()->with('error', 'Incorrect password.')->withInput();
        }

        // Get rendered hours from dtr_tbl
        $hoursRow = DB::selectOne("
            SELECT SUM(TIME_TO_SEC(T_Hours)) AS total_seconds
            FROM dtr_tbl
            WHERE Student_ID = ?
              AND T_Hours IS NOT NULL
              AND Status != 'Absent'
        ", [$studentId]);

        $totalSeconds = (int)($hoursRow->total_seconds ?? 0);
        $totalHours   = (int)($user->TotalHours ?? 0);

        $rH = (int)floor($totalSeconds / 3600);
        $rM = (int)floor(($totalSeconds % 3600) / 60);
        $rS = (int)($totalSeconds % 60);

        $renderedDec  = $totalSeconds / 3600;
        $remainingDec = max(0, $totalHours - $renderedDec);
        $remH         = (int)floor($remainingDec);
        $remM         = (int)round(($remainingDec - $remH) * 60);
        $pct          = $totalHours > 0 ? min(100, round(($renderedDec / $totalHours) * 100, 1)) : 0;

        // Get photo as base64
        $photoB64 = null;
        $photoRow = DB::selectOne("SELECT IDPicture FROM studentrec WHERE StudentID = ? LIMIT 1", [$studentId]);
        if ($photoRow && !empty($photoRow->IDPicture)) {
            $finfo    = new \finfo(FILEINFO_MIME_TYPE);
            $mime     = $finfo->buffer($photoRow->IDPicture);
            if (!$mime || !str_starts_with($mime, 'image/')) $mime = 'image/jpeg';
            $photoB64 = 'data:' . $mime . ';base64,' . base64_encode($photoRow->IDPicture);
        }

        session([
            'student' => [
                'student_id'          => $user->student_id,
                'username'            => $user->username,
                'fullname'            => $user->fullname,
                'name'                => $user->Name ?? $user->fullname,
                'role'                => $user->role,
                'school'              => $user->School ?? '',
                'coordinator'         => $user->Coordinator ?? '',
                'contact'             => $user->ContactNoStudent ?? '',
                'email'               => $user->EmailStudent ?? '',
                'coordinator_contact' => $user->ContactNoCoordinator ?? '',
                'coordinator_email'   => $user->EmailCoordinator ?? '',
                'status'              => $user->Status ?? 'Active',
                'total_hours'         => $totalHours,
                'rendered_h'          => $rH,
                'rendered_m'          => $rM,
                'rendered_s'          => $rS,
                'rendered_decimal'    => round($renderedDec, 4),
                'remaining_h'         => $remH,
                'remaining_m'         => $remM,
                'percent'             => $pct,
                'photo_url'           => $photoB64,
            ]
        ]);

        return redirect()->route('dashboard');
    }

    public function logout()
    {
        session()->forget('student');
        return redirect()->route('login');
    }
}