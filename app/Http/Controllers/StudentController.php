<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRequest;
use App\Http\Resources\StudentResource;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Student::class);

        $students = Student::all();

        return response()->json([
            'message' => 'Liste des Etudiants',
            'students' => $students,
        ], 200);
    }

    public function show(Student $student)
    {
        $this->authorize('view', $student);

        return new StudentResource($student);
    }

    public function find(string $level)
    {
        $this->authorize('viewAny', Student::class);
        
        $studentsPg = Student::where('level', $level)->get();

        return response()->json([
            'message' => 'Liste des étudiants du niveau '.$level,
            'infos' => $studentsPg,
        ], 200);
    }

    public function store(StoreStudentRequest $request)
    {
        $this->authorize('create', Student::class);

        $validated = $request->validated();

        $result = DB::transaction(function () use ($validated) {
            $student = Student::create($validated);

            $user = $student->user()->create([
                'name' => $student->first_name.' '.$student->last_name,
                'email' => $student->email,
                'password' => Hash::make('password'),
            ]);

            return [
                'student' => $student,
                'user' => $user,
            ];
        });

        return response()->json([
            'message' => 'Étudiant et utilisateur créés avec succès.',
            'student' => $result['student'],
            'user' => $result['user']
        ], 201);

    }

    public function update(Request $request, Student $student)
    {
        $this->authorize('update', $student);

        $data = $request->validated();

        $student->update($data);

        return response()->json([
            'message' => 'Etudiant modifié avec succès',
            'student' => $student->fresh(),
        ],200);
    }

    public function uploadProfilePhoto(Request $request, Student $student)
    {
        $request->validate([
            'profile_photo' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $path = $request->file('profile_photo')
                ->store('profiles', 'public');

        $student->update(['profile_photo' => $path]);

        return response()->json([
            'message' => 'Image enregistré',
            'path' => $path
        ], 200);
    }

    public function destroy(Student $student)
    {
        $this->authorize('delete', $student);
        $student->delete();

        return response()->json([
            'message' => 'Etudiant supprimé avec succès'
        ], 200);
    }
}
