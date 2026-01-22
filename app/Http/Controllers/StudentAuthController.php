<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class StudentAuthController extends Controller
{
    /**
     * Show login form
     */
    public function showLoginForm()
    {
        return view('student.login');
    }

    /**
     * Handle login
     */
    public function login(Request $request)
    {
        $request->validate([
            'nama_anak' => 'required|string|max:255',
            'kelas' => 'required|string|max:10',
        ]);

        // Cari atau buat student baru
        $student = Student::firstOrCreate(
            [
                'nama_anak' => $request->nama_anak,
                'kelas' => $request->kelas,
            ]
        );

        // Simpan student ID ke session
        Session::put('student_id', $student->id);
        Session::put('student_name', $student->nama_anak);
        Session::put('student_grade', $student->kelas);

        // Redirect ke dashboard atau halaman sebelumnya
        $intendedUrl = Session::get('url.intended', route('student.dashboard'));
        Session::forget('url.intended');
        
        return redirect($intendedUrl)->with('success', 'Selamat datang, ' . $student->nama_anak . '!');
    }

    /**
     * Handle logout
     */
    public function logout()
    {
        Session::forget('student_id');
        Session::forget('student_name');
        Session::forget('student_grade');

        return redirect()->route('home')->with('success', 'Berhasil logout!');
    }

    /**
     * Check if student is logged in
     */
    public static function check()
    {
        return Session::has('student_id');
    }

    /**
     * Get current student
     */
    public static function student()
    {
        if (self::check()) {
            return Student::find(Session::get('student_id'));
        }
        return null;
    }

    /**
     * Get student grade
     */
    public static function grade()
    {
        return Session::get('student_grade');
    }
}
