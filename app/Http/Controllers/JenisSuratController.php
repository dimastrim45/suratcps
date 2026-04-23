<?php

namespace App\Http\Controllers;

use App\Models\JenisSurat;
use App\Http\Requests\StoreJenisSuratRequest;
use App\Http\Requests\UpdateJenisSuratRequest;
use Illuminate\Http\Request;

class JenisSuratController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('surat.admin.contents.jenissurat-view',[
            "title" => 'jenis-surat',
            "jenissurats" => JenisSurat::all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('surat.admin.contents.jenissurat-add',[
            "title" => 'add-jenis-surat'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreJenisSuratRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreJenisSuratRequest $request)
    {
        // dd($request);
        // return request()->all();
        $validatedData = $request->validate([
            'jenis' => ['required', 'max:20', 'unique:jenis_surats'],
            'kepanjangan' => ['required'],
            'sifat' => ['required']
        ]);
        JenisSurat::create($validatedData);
        $request->session()->flash('success', 'Registrasi berhasil!');
        return redirect('/view-admin-jenissurat');
        // return $request;
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\JenisSurat  $jenisSurat
     * @return \Illuminate\Http\Response
     */
    public function show(JenisSurat $jenisSurat)
    {
        // return $jenisSurat;
        // dd($jenisSurat);
        return view('surat.admin.contents.jenissurat-edit',[
            'title' => 'detail',
            'jenisSurat' => $jenisSurat
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\JenisSurat  $jenisSurat
     * @return \Illuminate\Http\Response
     */
    public function edit(JenisSurat $jenisSurat)
    {
        return view('surat.admin.contents.jenissurat-edit',[
            'title' => 'detail',
            'jenisSurat' => $jenisSurat
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateJenisSuratRequest  $request
     * @param  \App\Models\JenisSurat  $jenisSurat
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateJenisSuratRequest $request, JenisSurat $jenisSurat)
    {
        $validatedData = $request->validate([
            'jenis' => ['required', 'max:20'],
            'kepanjangan' => ['required'],
            'sifat' => ['required']
        ]);

        JenisSurat::where('id', $jenisSurat->id)->update($validatedData);
        $request->session()->flash('success', 'Registrasi berhasil!');
        return redirect('/view-admin-jenissurat');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\JenisSurat  $jenisSurat
     * @return \Illuminate\Http\Response
     */
    public function destroy(JenisSurat $jenisSurat)
    {
        //
    }
}
