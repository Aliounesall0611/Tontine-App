<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{
    public function index(){
        $tontines=[
            ['nom'=>"natt vaissel Pavillon A",
            'date_debut'=>Date('05/03/2026'),
            'montant_base'=>1000,
            'nbre_personnes'=>10,
            'montant_total'=>1000*10,
            'organisateur'=>"Ama Seck",
            ],
        ];

        $title="Listes des tontines";

        return view('admin.pages.Tontine.index',compact('title','tontines'));
    }
}