<?php

namespace App\Http\Controllers;

use App\Models\Import;
use App\Models\Module;
use App\Models\Student;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    /** Toutes les données affichées par les écrans */
    public function index(Request $request)
    {
        $user = $request->user();
        [$first, $last] = array_pad(explode('|', $user->name, 2), 2, '');

        return [
            'modules' => Module::orderBy('id')->get()->map(fn ($m) => ['manager' => $m->manager ?? ''] + $m->toArray()),
            'students' => Student::with('logs')->orderBy('id')->get()->map(fn ($s) => [
                'id' => $s->matricule, 'name' => $s->name, 'group' => $s->group,
                'exam' => $s->exam, 'cc' => $s->cc, 'status' => $s->status,
                'log' => $s->logs->map(fn ($l) => $l->created_at->format('d/m H:i').' : '.$l->action),
            ]),
            'scans' => 1240 + Import::count(),
            'activities' => Import::latest('id')->take(3)->get()->map(fn ($i) => [
                'module' => $i->module, 'date' => $i->created_at->format('d/m H:i'),
            ]),
            'profile' => ['fields' => [$first, $last, $user->email, $user->phone ?? '', $user->department], 'avatar' => $user->avatarUrl()],
            'role' => $user->role,
            'roleLabel' => $user->roleLabel(),
            'perms' => ['modules' => in_array($user->role, ['admin', 'scolarite']), 'users' => $user->role === 'admin'],
        ];
    }


    public function store(Request $request)
    {
        $data = $request->validate([
            "matricule" => "required|string|max:50|unique:students,matricule",
            "name" => "required|string|max:255",
            "group" => "required|string|max:20",
            "exam" => "nullable|numeric|between:0,20",
            "cc" => "nullable|numeric|between:0,20",
        ]);
        $student = Student::create($data + ["status" => "pending"]);
        $student->logs()->create([
            "user_id" => $request->user()->id,
            "action" => "étudiant créé (examen ".($student->exam ?? "-").", CC ".($student->cc ?? "-").")",
        ]);

        return response()->json([
            "id" => $student->matricule,
            "name" => $student->name,
            "group" => $student->group,
            "exam" => $student->exam,
            "cc" => $student->cc,
            "status" => $student->status,
            "log" => $student->logs->map(fn ($l) => $l->created_at->format("d/m H:i")." : ".$l->action),
        ], 201);
    }

    public function update(Request $request, Student $student)
    {
        $data = $request->validate([
            'exam' => 'nullable|numeric|between:0,20',
            'cc' => 'nullable|numeric|between:0,20',
            'status' => 'required|in:pending,validated,rejected',
        ]);
        abort_if($request->user()->role === 'enseignant' && $data['status'] !== 'pending', 403, 'Seules la scolarité et l’administration peuvent valider ou rejeter.');
        abort_if($student->status === 'validated', 403, 'Note validée : elle est verrouillée.');
        abort_if($data['status'] === 'validated' && (! isset($data['exam']) || ! isset($data['cc'])), 422, 'Les deux notes sont obligatoires.');

        $student->update($data);
        $student->logs()->create([
            'user_id' => $request->user()->id,
            'action' => 'examen '.($student->exam ?? '-').', CC '.($student->cc ?? '-').', statut '.$student->status,
        ]);

        return response()->noContent();
    }

    public function import(Request $request)
    {
        $meta = $request->validate([
            'module' => 'required|max:255',
            'department' => 'required|max:50',
            'program' => 'required|max:50',
            'semester' => 'required|max:5',
            'exam_date' => 'required|date',
            'files' => 'required|array|max:10',
            'files.*' => 'file|mimes:pdf,jpg,jpeg,png|max:25600',
        ]);
        foreach ($request->file('files') as $file) {
            Import::create(['user_id' => $request->user()->id, 'file_name' => $file->getClientOriginalName(), 'path' => $file->store('releves')] + $meta);
        }

        return response()->noContent();
    }
}
