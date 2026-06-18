<?php

namespace App\Http\Controllers;

use App\Models\AllergeenModel;
use Illuminate\Http\Request;

class AllergeenController extends Controller
{
    private $allergeenModel;

    public function __construct()
    {
        $this->allergeenModel = new AllergeenModel();
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $allergenen = $this->allergeenModel->sp_GetAllAllergenen();

        return view('allergenen.index', [
            'title' => 'Allergenen',
            'allergenen' => $allergenen
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('allergenen.create', [
            'title' => 'Voeg een nieuwe allergeen toe'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'naam' => 'required|string|max:50',
            'omschrijving' => 'required|string|max:50',
        ], [
            'omschrijving.max' => 'omschrijving moet korter dan 50 letters zijn',
        ]);

        try {
            $result = $this->allergeenModel->sp_CreateAllergeen($data['naam'], $data['omschrijving']);
            $new_id = $result[0]->new_id;
            return redirect()->route('allergeen.index')->with('success', 'Allergeen is met succes(id:' . $new_id . ') aangemaakt.');
        } catch (\Exception $e) {
            return redirect()->route('allergeen.index')->with('success', 'Stored procedure nog niet aangemaakt in MySQL.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(AllergeenModel $allergeenModel)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $allergeen = $this->allergeenModel->sp_GetAllergeenById($id);
        abort_if(!$allergeen, 404);
        return view('allergenen.edit', [
            'title' => 'Allergeen wijzigen',
            'allergeen' => $allergeen,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'naam' => ['required', 'string', 'max:50'],
            'omschrijving' => ['required', 'string', 'max:50'],
        ], [
            'omschrijving.max' => 'omschrijving moet korter dan 50 letters zijn',
        ]);

        $affected = $this->allergeenModel->sp_UpdateAllergeen(
            $id,
            $validated['naam'],
            $validated['omschrijving']
        );

        if ($affected === 0) {
            return back()->with('error', 'Er is niets gewijzigd of item bestaat niet.');
        }

        return redirect()
            ->route('allergeen.index')
            ->with('success', 'Allergeen succesvol bijgewerkt.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $result = $this->allergeenModel->sp_DeleteAllergeen($id);

        if ($result > 0) {
            return redirect()->route('allergeen.index')
                ->with('success', 'Allergeen is succesvol verwijderd');
        }

        return redirect()->route('allergeen.index')
            ->with('error', 'Allergeen is niet verwijderd');
    }
}
