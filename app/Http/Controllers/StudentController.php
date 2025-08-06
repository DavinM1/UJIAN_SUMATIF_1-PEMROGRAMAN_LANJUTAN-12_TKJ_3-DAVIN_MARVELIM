<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    private $students = [
        [
            'id' => 1,
            'username' => 'magnus_nyamnyam',
            'nama' => 'Magnus Carlsen',
            'kelas' => '12 TKJ 1',
            'hobi' => 'Futsal',
            'foto' => 'https://pbs.twimg.com/profile_images/1890500004483104768/_Ua9WtwV_400x400.jpg',
            'deskripsi' => 'Saya senang berolahraga dan bercita-cita menjadi atlet profesional.'
        ],
        [
            'id' => 2,
            'username' => 'taylor_soft',
            'nama' => 'Taylor Swift',
            'kelas' => '12 TKJ 1',
            'hobi' => 'Produksi Lagu',
            'foto' => 'https://pbs.twimg.com/profile_images/1697218692491227136/l-1exR33_400x400.jpg',
            'deskripsi' => 'Saya suka membuat lagu keren.'
        ],
        [
            'id' => 3,
            'username' => 'billie_sings',
            'nama' => 'Billie Eilish',
            'kelas' => '12 TKJ 1',
            'hobi' => 'Menyanyi',
            'foto' => 'https://pbs.twimg.com/profile_images/1791320195316817920/P1Tu-90d_400x400.jpg',
            'deskripsi' => 'Menyanyi adalah cara saya mengekspresikan diri dan semangat.'
        ],
        [
            'id' => 4,
            'username' => 'ronaldo_futsal',
            'nama' => 'Ronaldo',
            'kelas' => '12 TKJ 1',
            'hobi' => 'Futsal',
            'foto' => 'https://pbs.twimg.com/media/Esvx9_qXEAAYz1i.jpg',
            'deskripsi' => 'Saya senang mencetak gol dan taunting taunting.'
        ]
    ];

    public function index()
    {
        return view('students.index', ['students' => $this->students]);
    }

    public function show($id)
    {
        $student = collect($this->students)->firstWhere('id', $id);
        abort_if(!$student, 404);
        return view('students.show', ['student' => $student]);
    }
}