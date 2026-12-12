<?php

namespace App\Http\Controllers;

use App\Models\Cv;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CvExportController extends Controller
{
    public function preview(Request $request, Cv $cv)
    {
        $this->checkOwner($request, $cv);

        return view('cvs.template', compact('cv'));
    }

    public function pdf(Request $request, Cv $cv)
    {
        $this->checkOwner($request, $cv);
        $name = Str::slug($cv->title) ?: 'cv';

        return Pdf::loadView('cvs.template', compact('cv'))->setPaper('a4')->download($name.'.pdf');
    }

    private function checkOwner(Request $request, Cv $cv): void
    {
        abort_unless((int) $cv->user_id === $request->user()->id, 403);
    }
}
