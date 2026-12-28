<?php

namespace App\Http\Controllers\Frontend\Patient;

use App\Http\Controllers\Controller;
use App\Models\CmsPage;
use App\Models\Professional;
use App\Services\PsychologistDirectoryService;
use App\Support\DirectoryPageCopy;
use App\Support\DirectoryProfile;
use Illuminate\View\View;
use App\Models\PatientPsychologistRelationship;

class PsychologistDirectoryController extends Controller
{
    public function __construct(protected PsychologistDirectoryService $directory) {}

    public function index(): View
    {
        $professionals = Professional::query()
            ->psychologists()
            ->listedForPatients()
            ->with(['user', 'specializations.translations', 'professionalType'])
            ->orderByDesc('is_featured')
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        $page = CmsPage::query()
            ->where('slug', 'services')
            ->with('translations')
            ->first();

        return view('frontend.patient.psychologists.index', [
            'cards' => $professionals->map(
                fn (Professional $professional) => DirectoryProfile::fromProfessional($professional)
            ),
            'copy' => new DirectoryPageCopy($page),
        ]);
    }

    public function show(Professional $professional): View
    {
        $patient = request()->user()?->patient;
        $view = $this->directory->viewForPatient($professional, $patient);
        $professional = $view['professional'];
        $careStatus = $view['care_status'];
        $profileMode = $view['profile_mode'];

        $relationship = null;
        if ($patient) {
            $relationship = PatientPsychologistRelationship::query()
                ->where('patient_id', $patient->id)
                ->where('psychologist_id', $professional->id)
                ->latest('id')
                ->first();
        }

        $page = CmsPage::query()
            ->where('slug', 'services')
            ->with('translations')
            ->first();

        return view('frontend.patient.psychologists.show', [
            'professional' => $professional,
            'relationship' => $relationship,
            'careStatus' => $careStatus,
            'profileMode' => $profileMode,
            'profile' => DirectoryProfile::fromProfessional($professional),
            'copy' => new DirectoryPageCopy($page),
        ]);
    }
}
