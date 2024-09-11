<?php

namespace App\Http\Controllers;

use App\Models\TermAndCondition;
use Illuminate\Http\Request;

class TermController extends Controller
{

    public function getTerms()
    {
        $terms = TermAndCondition::latest()->first();
        return view('terms.terms', compact('terms'));
    }

    public function getPrivacy()
    {
        $terms = TermAndCondition::latest()->first();
        return view('terms.privacy', compact('terms'));
    }
}
