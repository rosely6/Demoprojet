<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TimetableController extends Controller
{
    public function index()
    {
        $slots = DB::table('timetable_slots')
            ->join('courses', 'timetable_slots.course_id', '=', 'courses.id')
            ->select(
                'timetable_slots.id',
                'timetable_slots.level',
                'timetable_slots.day',
                'timetable_slots.start_time',
                'timetable_slots.end_time',
                'courses.name',
                'courses.teacher',
                'courses.room'
            )
            ->orderByRaw("CASE day
                WHEN 'Lundi' THEN 1
                WHEN 'Mardi' THEN 2
                WHEN 'Mercredi' THEN 3
                WHEN 'Jeudi' THEN 4
                WHEN 'Vendredi' THEN 5
                WHEN 'Samedi' THEN 6
                ELSE 7 END")
            ->orderBy('start_time')
            ->get();

        $stats = [
            'courses' => DB::table('timetable_slots')->count(),
            'teachers' => DB::table('courses')->distinct('teacher')->count('teacher'),
            'rooms' => DB::table('courses')->distinct('room')->count('room'),
            'days' => DB::table('timetable_slots')->distinct('day')->count('day'),
        ];

        return view('timetable.index', compact('slots', 'stats'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'teacher' => 'required|string|max:255',
            'room' => 'required|string|max:255',
            'level' => 'required|in:L1,L2,L3',
            'day' => 'required|in:Lundi,Mardi,Mercredi,Jeudi,Vendredi,Samedi',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ]);

        DB::transaction(function () use ($data) {
            $courseId = DB::table('courses')->insertGetId([
                'name' => $data['name'],
                'teacher' => $data['teacher'],
                'room' => $data['room'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('timetable_slots')->insert([
                'course_id' => $courseId,
                'level' => $data['level'],
                'day' => $data['day'],
                'start_time' => $data['start_time'],
                'end_time' => $data['end_time'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return redirect()->route('timetable.index')
            ->with('success', 'Cours ajouté avec succès !');
    }

    public function destroy($id)
    {
        $slot = DB::table('timetable_slots')->where('id', $id)->first();

        if ($slot) {
            DB::transaction(function () use ($slot, $id) {
                DB::table('timetable_slots')->where('id', $id)->delete();
                DB::table('courses')->where('id', $slot->course_id)->delete();
            });
        }

        return redirect()->route('timetable.index')
            ->with('success', 'Cours supprimé avec succès !');
    }
}

