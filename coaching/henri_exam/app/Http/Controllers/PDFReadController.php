<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
class PDFReadController extends Controller
{
    public function read()
    {
       
        // $parser = new \Smalot\PdfParser\Parser();
        // $pdf = $parser->parseFile(public_path('s.pdf'));

        // echo "<pre>";
        // dd( $pdf->getPages());
        // $text = $pdf->getText();
        // echo $text;
        // $u=DB::table('scholarship_tests_ques')->get();
        // dd($u);
        return view('upload');
    }
}
