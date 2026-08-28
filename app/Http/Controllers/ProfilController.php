<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfilController extends Controller


{

    public	function	
      sapa($nama) 
      { return	view('sapa',	
      ['nama'	=>	$nama]); }

    public	function	index() { 
        $nama		=	"Nama	Kamu";
         $kelas	=	"XII	RPL	"; 
         $hobi		=	"Coding,	Travelling,	Computer"; 
         return	view
    ('profil',	[ 'nama'	
    	=>	$nama, 'kelas'
        	=>	$kelas, 'hobi'		
              =>	$hobi, ]); }

           
}
