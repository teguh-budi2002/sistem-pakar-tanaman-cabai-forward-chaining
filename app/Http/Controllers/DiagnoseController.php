<?php

namespace App\Http\Controllers;

use App\Models\Diagnosa;
use App\Models\Gejala;
use App\Services\ForwardChainingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DiagnoseController extends Controller
{
    protected $forwardChainingService;

    public function __construct(ForwardChainingService $forwardChainingService)
    {
        $this->forwardChainingService = $forwardChainingService;
    }

    public function diagnoseProcess(Request $request)
    {
        $request->validate([
            'gejala_ids' => 'required|array|min:1',
            'gejala_ids.*' => 'exists:gejalas,id'
        ], [
            'gejala_ids.required' => 'Pilih minimal 1 gejala untuk melakukan diagnosa',
            'gejala_ids.min' => 'Pilih minimal 1 gejala untuk melakukan diagnosa',
        ]);

        $result = $this->forwardChainingService->diagnose(
            $request->gejala_ids,
            Auth::id()
        );

        return redirect()
            ->route('diagnosa.result', $result['diagnosa']->id)
            ->with('success', 'Diagnosa berhasil dilakukan!');
    }

    public function result($id)
    {
        $diagnosa = Diagnosa::with(['penyakit', 'user'])
            ->where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $selectedGejalas = Gejala::whereIn('id', $diagnosa->gejala_ids)->get();

        $matchedGejalas = [];
        if ($diagnosa->penyakit) {
            $matchedGejalas = Gejala::whereIn('id', $diagnosa->matched_gejalas)->get();
        }

        $confidenceLevel = $this->forwardChainingService->getConfidenceLevel($diagnosa->confidence);

        return view('diagnose.result', compact(
            'diagnosa',
            'selectedGejalas',
            'matchedGejalas',
            'confidenceLevel'
        ));
    }
}
