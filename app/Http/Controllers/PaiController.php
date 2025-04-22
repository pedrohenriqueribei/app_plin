<?php

namespace App\Http\Controllers;

use App\Models\Pai;
use Illuminate\Http\Request;

class PaiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //buscar pais do banco
        $pais = Pai::all();

        return view('pai.index', ['pais' => $pais]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Pai $pai)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pai $pai)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pai $pai)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pai $pai)
    {
        //
    }
}
