<?php

namespace App\Http\Controllers;

use App\Models\AuditAI;
use Illuminate\Http\Request;

class AuditAIController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       return view('audit.index');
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
    public function show(AuditAI $auditAI)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AuditAI $auditAI)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AuditAI $auditAI)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AuditAI $auditAI)
    {
        //
    }
}
