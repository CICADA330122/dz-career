<?php

namespace App\Http\Controllers;

use App\Models\Cv;
use App\Models\CvSection;
use Illuminate\Http\Request;

class CvSectionController extends Controller
{
    public function store(Request $request, Cv $cv)
    {
        $this->checkOwner($request, $cv);
        $cv->sections()->create($this->data($request));

        return back()->with('status', 'Élément ajouté.');
    }

    public function update(Request $request, Cv $cv, CvSection $section)
    {
        $this->checkOwner($request, $cv, $section);
        $section->update($this->data($request));

        return back()->with('status', 'Élément enregistré.');
    }

    public function destroy(Request $request, Cv $cv, CvSection $section)
    {
        $this->checkOwner($request, $cv, $section);
        $section->delete();

        return back()->with('status', 'Élément supprimé.');
    }

    // Le CV doit être à l'utilisateur, et la section doit appartenir à ce CV.
    private function checkOwner(Request $request, Cv $cv, ?CvSection $section = null): void
    {
        abort_unless((int) $cv->user_id === $request->user()->id, 403);
        abort_if($section && (int) $section->cv_id !== $cv->id, 404);
    }

    private function data(Request $request): array
    {
        return $request->validate([
            'section_type' => ['required', 'in:'.implode(',', array_keys(CvSection::TYPES))],
            'title' => ['required', 'string', 'max:150'],
            'content.place' => ['nullable', 'string', 'max:150'],
            'content.period' => ['nullable', 'string', 'max:60'],
            'content.description' => ['nullable', 'string', 'max:2000'],
        ]);
    }
}
