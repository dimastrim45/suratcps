<?php

namespace App\Http\Controllers;

use App\Models\Surat;
use App\Models\JenisSurat;
use App\Models\User;
use App\Http\Requests\StoreSuratRequest;
use App\Http\Requests\UpdateSuratRequest;
use Carbon\Carbon;

class SuratController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $surats = Surat::where('user_id', auth()->user()->id)->latest();

        if (request('search')) {
            $surats->where('title', 'like', '%' . request('search') . '%');
        }

        return view('surat.contents.list-surat',[
            "title" => 'view',
            "surats" => $surats->paginate(20)->withQueryString()
            // "surats" => auth()->user()->surat->latest
        ]);
    }

    public function indexmgr()
    {
        $surats = Surat::where('divisi_id', auth()->user()->divisi->id)->latest();

        if (request('search')) {
            $surats->where('title', 'like', '%' . request('search') . '%');
        }

        return view('surat.mgr.contents.list-surat',[
            "title" => 'view',
            "surats" => $surats->paginate(20)->withQueryString()
            // "surats" => auth()->user()->surat->latest
        ]);
    }

    // public function indexsrtadm()
    // {
    //     return view('surat.contents.list-admin-surat', [
    //         "title" => 'view',
    //         "surats" => Surat::all()
    //     ]);
    // }

    public function indexmgmt()
    {
        $surats = Surat::latest();

        if (request('search')) {
            $surats->where('title', 'like', '%' . request('search') . '%');
        }

        return view('surat.mgmt.contents.list-surat',[
            "title" => 'view',
            "surats" => $surats->paginate(20)->withQueryString()
            // "surats" => auth()->user()->surat->latest
        ]);
    }

    // Display a listing of queued surats
    public function queue()
    {
        $surats = Surat::where([['user_id', auth()->user()->id], ['status', 'open']]);

        if (request('search')) {
            $surats->where('title', 'like', '%' . request('search') . '%');
        }

        return view('surat.contents.queue-surat',[
            "title" => 'queue',
            "surats" => $surats->paginate(20)->withQueryString()
        ]);
    }

    public function queuemgr()
    {
        $surats = Surat::where([['divisi_id', auth()->user()->divisi->id], ['status', 'open']]);

        if (request('search')) {
            $surats->where('title', 'like', '%' . request('search') . '%');
        }

        return view('surat.mgr.contents.queue-surat',[
            "title" => 'queue',
            "surats" => $surats->paginate(20)->withQueryString()
        ]);
    }

    public function queuemgmt()
    {
        $surats = Surat::where('status', 'open');

        if (request('search')) {
            $surats->where('title', 'like', '%' . request('search') . '%');
        }

        return view('surat.mgmt.contents.queue-surat',[
            "title" => 'queue',
            "surats" => $surats->paginate(20)->withQueryString()
        ]);
    }
    
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('surat.contents.tambah-surat',[
            "title" => 'add',
            "divisi" => auth()->user()->divisi,
            "jenissurat" => JenisSurat::all()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreSuratRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreSuratRequest $request)
    {
        $validatedData = $request->validate([
            'title' => ['required', 'max:255'],
            'divname' => ['required'],
            'jenis_surat' => ['required']
        ]);

        // using carbon to get created month
        $bulan = Carbon::now()->month;

        // penomoran bulan romawi
        $bulanRomawi = array("", "I","II","III", "IV", "V","VI","VII","VIII","IX","X", "XI","XII");
        $bulanFix = $bulanRomawi[$bulan];

        // get max from current month and set urutan for this surat
        $max = Surat::whereMonth('created_at', '=', $bulan)->max('urutan');
        $urutan = $max+1;

        // get division manager code
        $userDivId = auth()->user()->divisi->id;
        $mgrCode = \DB::table('users')->where([['ismgr', '=', 1], ['divisi_id', '=', $userDivId]])->first();
        
        // finding jenis surat sifat based on surat id
        $sifat = JenisSurat::where('id', '=', $validatedData['jenis_surat'])->first()->sifat;

        // algoritma penomoran surat
        // $nomorSurat = 'INT/CPS/101/MKT/004/07/02/22/0001'; sprintf("%03s", auth()->user()->id) . '/' 
        $nomorSurat = $sifat . '/CPS/' . sprintf("%03s", $mgrCode->id) . '/' . auth()->user()->divisi->divcode . '/' . sprintf("%03s", auth()->user()->id) . '/' . Carbon::now()->day . '/' . $bulanFix . '/' . substr(Carbon::now()->year, -2) . '/' . sprintf("%04s", $urutan);

        // slug generator
        $slug = str_replace('/', '-', $nomorSurat);

        $suratCreate = [
            'user_id' => auth()->user()->id,
            'divisi_id' => $userDivId,
            'kode_surat' => $nomorSurat,
            'urutan' => $urutan,
            'slug' => $slug,
            'title' => $validatedData['title'],
            'filepdf' => NULL,
            'filename' => NULL,
            'jenissurat_id' => $validatedData['jenis_surat'],
            'status' => 'open'
        ];

        Surat::create($suratCreate);

        // dd('Sukses Dibuat');
        return redirect('/queue');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Surat  $surat
     * @return \Illuminate\Http\Response
     */
    public function show(Surat $surat)
    {
        return view('surat.contents.detail-surat',[
            'title' => 'detail',
            'surat' => $surat
        ]);
    }

    public function showmgr(Surat $surat)
    {
        return view('surat.mgr.contents.detail-surat',[
            'title' => 'detail',
            'surat' => $surat
        ]);
    }

    public function showmgmt(Surat $surat)
    {
        return view('surat.mgmt.contents.detail-surat',[
            'title' => 'detail',
            'surat' => $surat
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Surat  $surat
     * @return \Illuminate\Http\Response
     */
    public function edit(Surat $surat)
    {
        return view('surat.contents.edit-surat',[
            'title' => 'edit',
            'surat' => $surat
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateSuratRequest  $request
     * @param  \App\Models\Surat  $surat
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateSuratRequest $request, Surat $surat)
    {
        // return $request->file('filepdf')->getClientOriginalName();
        // ddd($request);
        if ($request->file('filepdf')) {
            $validatedData = $request->validate([
                'title' => ['required', 'max:255'],
                'filepdf' => 'file|mimes:pdf'
            ]);
            $validatedData['filepdf'] = $request->file('filepdf')->store('surat-pdf');

            $updatedSurat = [
                'title' => $validatedData['title'],
                'filepdf' => $validatedData['filepdf'],
                'filename' => $request->file('filepdf')->getClientOriginalName(),
                'status' => 'waiting approval'
            ];
            
    
            Surat::where('id', $surat->id)->update($updatedSurat);
            return redirect('/view');
        } else {
            $validatedData = $request->validate([
                'title' => ['required', 'max:255']
            ]);
    
            Surat::where('id', $surat->id)->update($validatedData);
            return redirect('/view');
        }
        
        
    }

    /**
     * Update the specified resource in storage.
     * updating surat status based on mgr choice
     *
     * @param  \App\Http\Requests\UpdateSuratRequest  $request
     * @param  \App\Models\Surat  $surat
     * @return \Illuminate\Http\Response
     */
    public function approval(UpdateSuratRequest $request, Surat $surat)
    {
        // return $request->file('filepdf')->store('surat-pdf');
        if ($request->approveButton) {
            Surat::where('id', $surat->id)->update(['status' => 'approved']);
            return redirect('/view-mgr');
        } else {
            Surat::where('id', $surat->id)->update(['status' => 'canceled']);
            return redirect('/view-mgr');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Surat  $surat
     * @return \Illuminate\Http\Response
     */
    public function destroy(Surat $surat)
    {
        //
    }
}
