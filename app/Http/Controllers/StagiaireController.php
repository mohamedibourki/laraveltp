<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStagiaireRequest;
use App\Http\Requests\UpdateStagiaireRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StagiaireController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->query('q');

        $stagiaires = DB::table('stagiaires')
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();
        return view('stagiaire.index', compact('stagiaires'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('stagiaire.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreStagiaireRequest $request)
    {
        $validated = $request->validated();

        DB::table('stagiaires')->insert([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect('/stagiaires')->with('status', 'Created!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $stagiaire = DB::table('stagiaires')->where('id', $id)->first();

        if (!$stagiaire) abort(404);
        // abort_if(!$stagiaire, 404);

        return view('stagiaire.show', compact('stagiaire'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $stagiaire = DB::table('stagiaires')->where('id', $id)->first();

        abort_if(!$stagiaire, 404);

        return view('stagiaire.edit', compact('stagiaire'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateStagiaireRequest $request, string $id)
    {
        $validated = $request->validated();

        DB::table('stagiaires')->where('id', $id)->update([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'updated_at' => now()
        ]);

        return redirect('/stagiaires')->with('status', 'Updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        DB::table('stagiaires')->where('id', $id)->delete();

        return redirect('/stagiaires')->with('status', 'Deleted!');
    }
}
