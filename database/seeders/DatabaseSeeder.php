<?php

namespace Database\Seeders;

use App\Models\PersonalInfo;
use App\Models\Experience;
use App\Models\Education;
use App\Models\Skill;
use App\Models\Certification;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $personalInfo = PersonalInfo::create([
            'name' => 'Sebastian Bahamondes Astorga',
            'title' => 'Ingeniero de Ejecucion en Informatica',
            'bio' => 'Ingeniero en Informatica con perfil tecnico-operativo y enfoque en ciberseguridad, desarrollo web. Interesado en aportar a la confiabilidad, proteccion y evolucion de sistemas criticos, combinando experiencia en infraestructura, observabilidad y buenas practicas de desarrollo seguro.',
            'email' => 'sebastian.bahamondes.inf@gmail.com',
            'phone' => '+56 9 93536337',
            'location' => 'Vina del Mar, Chile',
            'linkedin' => null,
            'github' => 'https://github.com/Sebastian-inf',
            'website' => null,
        ]);

        Experience::create([
            'personal_info_id' => $personalInfo->id,
            'company' => 'ProfesorIgnacio',
            'position' => 'Consultor Asistente en Plataforma Web',
            'description' => 'Gestion y evaluacion de vulnerabilidades en pagina web desarrollado en Wordpress, contribuyendo al fortalecimiento del posture de seguridad de la infraestructura. Ejecucion de Plugins y optimizacion de recursos.',
            'start_date' => '2025-11-01',
            'end_date' => '2025-12-31',
            'current' => false,
        ]);

        Experience::create([
            'personal_info_id' => $personalInfo->id,
            'company' => 'OpenServ',
            'position' => 'Practicante Profesional - Ciberseguridad',
            'description' => 'Analisis y documentacion de procesos de produccion, identificando flujos criticos y puntos de control para la implementacion de controles de seguridad. Participacion en sesiones de levantamiento de requerimientos con equipos tecnicos y operativos para comprender la arquitectura de seguridad de la organizacion. Identificacion y documentacion de vulnerabilidades en la plataforma web corporativa. Investigacion y evaluacion de tecnologias de ciberseguridad. Ejecucion de pruebas de estrés y carga en la plataforma web en entornos de preproduccion. Colaboracion con equipos de desarrollo y operaciones para garantizar la continuidad del servicio. Documentacion tecnica de hallazgos, pruebas realizadas y procedimientos de seguridad.',
            'start_date' => '2022-01-01',
            'end_date' => '2022-03-31',
            'current' => false,
        ]);

        Education::create([
            'personal_info_id' => $personalInfo->id,
            'institution' => 'Pontificia Universidad Catolica de Valparaiso',
            'degree' => 'Ingeniero de Ejecucion en Informatica',
            'field_of_study' => null,
            'description' => null,
            'start_date' => '2019-03-01',
            'end_date' => '2024-12-15',
            'current' => false,
        ]);

        $skills = [
            ['name' => 'Python', 'category' => 'technical', 'level' => 70],
            ['name' => 'Java', 'category' => 'technical', 'level' => 65],
            ['name' => 'SQL', 'category' => 'technical', 'level' => 70],
            ['name' => 'PHP', 'category' => 'technical', 'level' => 60],
            ['name' => 'Angular', 'category' => 'technical', 'level' => 55],
            ['name' => 'Node.js', 'category' => 'technical', 'level' => 50],
            ['name' => 'Express.js', 'category' => 'technical', 'level' => 50],
            ['name' => 'HTML/CSS', 'category' => 'technical', 'level' => 75],
            ['name' => 'CodeIgniter 4', 'category' => 'technical', 'level' => 55],
            ['name' => 'Laravel', 'category' => 'technical', 'level' => 40],
            ['name' => 'Vue.js', 'category' => 'technical', 'level' => 40],
            ['name' => 'Windows Server', 'category' => 'tool', 'level' => 65],
            ['name' => 'VirtualBox', 'category' => 'tool', 'level' => 60],
            ['name' => 'Espanol', 'category' => 'language', 'level' => 100],
            ['name' => 'Ingles', 'category' => 'language', 'level' => 50],
        ];

        foreach ($skills as $skill) {
            Skill::create(array_merge($skill, ['personal_info_id' => $personalInfo->id]));
        }

        Certification::create([
            'personal_info_id' => $personalInfo->id,
            'name' => 'CCNA 1',
            'issuer' => 'Cisco',
            'year' => '2023',
            'description' => 'Cisco Certified Network Associate - Fundamentos de redes.',
        ]);

        Certification::create([
            'personal_info_id' => $personalInfo->id,
            'name' => 'CAPC',
            'issuer' => 'Certiprof',
            'year' => '2023',
            'description' => 'Cybersecurity Awareness Professional Certification.',
        ]);
    }
}