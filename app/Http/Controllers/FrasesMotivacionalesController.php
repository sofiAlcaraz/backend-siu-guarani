<?php

namespace App\Http\Controllers;

use App\Models\FrasesMotivacionales;

use Illuminate\Http\Request;


class FrasesMotivacionalesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    $frases= FrasesMotivacionales::select('id', 'texto')->get();;//devuelve una colección de Eloquent, que se comporta como un objeto iterable

    return response()->json($frases);
    }

    /**
     * Mostrar un formulario para crear un nuevo registro.
     */
    public function create()
    {
        //
    }

    /**
     * Guardar un nuevo registro en la base de dato
     */
    public function store(Request $request)// Importante agregar headers Content-Type y Accept
    {
      
    $request->validate([
        'texto' => 'required|string|max:255'
    ]);  

    $nueva_frase= FrasesMotivacionales::create(['texto'=>$request->input('texto')]);

   
        return response()->json([
        'message' => 'Frase creada correctamente',
        'data' => $nueva_frase
    ], 201);

    }
    
    /**
     * Mostrar un registro específico.
     */
    public function show(FrasesMotivacionales $frasesMotivacionales)
    {
        //
    }

    /**
     *Mostrar un formulario para crear un nuevo registro.
     */
    public function edit(FrasesMotivacionales $frasesMotivacionales)
    {
        //
    }

    /**
     * Guardar un nuevo registro en la base de datos.
     */
    public function update(Request $request, FrasesMotivacionales $frasesMotivacionales)
    {
        //
    }

    /**
     * Eliminar un registro.
     */
    public function destroy(FrasesMotivacionales $frasesMotivacionales)
    {
        //
    }
}
