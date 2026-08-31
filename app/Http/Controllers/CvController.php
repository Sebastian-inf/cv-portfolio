<?php

namespace App\Http\Controllers;

use App\Models\PersonalInfo;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CvController extends Controller
{
    public function index()
    {
        $personalInfo = PersonalInfo::with(['experiences', 'educations', 'skills', 'certifications'])
            ->firstOrCreate([], [
                'name' => 'Sebastian Bahamondes Astorga',
                'title' => 'Ingeniero de Ejecucion en Informatica',
                'bio' => 'Ingeniero en Informatica con perfil tecnico-operativo y enfoque en ciberseguridad, desarrollo web.',
                'email' => 'sebastian.bahamondes.inf@gmail.com',
                'phone' => '+56 9 93536337',
                'location' => 'Vina del Mar, Chile',
                'linkedin' => null,
                'github' => 'https://github.com/Sebastian-inf',
                'website' => null,
            ]);

        return Inertia::render('Cv/Index', [
            'personalInfo' => $personalInfo,
        ]);
    }
}