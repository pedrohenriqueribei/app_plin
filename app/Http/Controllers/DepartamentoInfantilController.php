<?php

namespace App\Http\Controllers;

use App\Http\Requests\DepartamentoInfantilRequest;
use App\Models\Igreja;
use App\Services\DepartamentoInfantilService;
use Illuminate\Http\Request;

class DepartamentoInfantilController extends Controller
{
    protected $service;

    public function __construct(DepartamentoInfantilService $service)
    {
        $this->service = $service;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Igreja $igreja)
    {
        //
        return view('admin.departamento_infantil.create', ['igreja' => $igreja]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(DepartamentoInfantilRequest $request)
    {
        //
        $departamento = $this->service->salvar($request->validated());

        return redirect()->route('admin.igreja.show', 
            [
                'igreja' => $departamento->igreja
            ])
            ->with('success', "$departamento->nome criado com sucesso!!");

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(DepartamentoInfantilRequest $request, $id)
    {
        //
        $departamento = $this->service->atualizar($id, $request->validated());

        if (!$departamento) {
            return redirect()->route('admin.igreja.index')->with('error', 'Departamento não encontrado');
        }


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
