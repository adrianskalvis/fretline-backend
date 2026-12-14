<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ChordTipResource;
use App\Models\ChordTip;

class ChordTipController extends Controller
{
    public function index()
    {
        return ChordTipResource::collection(ChordTip::orderBy('name')->get());
    }
}
