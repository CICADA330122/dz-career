<?php

namespace App\Http\Controllers;

use App\Models\Cv;
use Illuminate\Http\Request;

class CvController extends Controller
{
    public function index(Request $request)
    {
        $cvs = Cv::where('user_id', $request->user()->id)->latest()->get();

        return view('cvs.index', compact('cvs'));
    }

    public function create()
    {
        return view('cvs.form', ['cv' => new Cv]);
    }

    public function store(Request $request)
    {
        $cv = new Cv($this->data($request));
        $cv->user_id = $request->user()->id;
        $cv->save();

        return redirect()->route('cvs.edit', $cv)->with('status', 'CV créé. Ajoute maintenant tes sections.');
    }

    public function edit(Request $request, Cv $cv)
    {
        $this->checkOwner($request, $cv);

        return view('cvs.form', compact('cv'));
    }

    public function update(Request $request, Cv $cv)
    {
        $this->checkOwner($request, $cv);
        $cv->update($this->data($request));

        return redirect()->route('cvs.index')->with('status', 'CV enregistré.');
    }

    public function destroy(Request $request, Cv $cv)
    {
        $this->checkOwner($request, $cv);
        $cv->delete();

        return redirect()->route('cvs.index')->with('status', 'CV supprimé.');
    }

    // Un utilisateur ne peut toucher qu'à ses propres CV.
    private function checkOwner(Request $request, Cv $cv): void
    {
        abort_unless((int) $cv->user_id === $request->user()->id, 403);
    }

    private function data(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'language' => ['required', 'in:fr,en'],
            'template_id' => ['required', 'exists:templates,id'],
            'summary' => ['nullable', 'string', 'max:2000'],
            'personal_info.full_name' => ['required', 'string', 'max:150'],
            'personal_info.email' => ['required', 'email', 'max:255'],
            'personal_info.phone' => ['nullable', 'string', 'max:30'],
            'personal_info.city' => ['nullable', 'string', 'max:100'],
        ]);
    }
}
