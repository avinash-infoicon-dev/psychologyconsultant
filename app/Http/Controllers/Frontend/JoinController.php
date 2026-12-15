<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\CmsPage;
use App\Support\JoinPageCopy;
use Illuminate\View\View;

class JoinController extends Controller
{
    public function show(): View
    {
        $page = CmsPage::query()
            ->where('slug', 'join')
            ->with('translations')
            ->first();

        return view('frontend.join', [
            'copy' => new JoinPageCopy($page),
        ]);
    }
}
