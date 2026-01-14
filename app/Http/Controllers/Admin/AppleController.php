<?php

// app/Http/Controllers/Admin/AppleController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Apple;
use Illuminate\Http\Request;

/**
 * Class AppleController
 * @package App\Http\Controllers\Admin
 */
class AppleController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index(Request $request)
    {
        $apples = (($color = $request->input('color')) && Apple::isValidColor($color))
            ? Apple::where(['color' => $color])->get()
            : Apple::all()
        ;

        /*
        dd(
            Apple::query()->firstWhere(['color' => $color])
        );
        */

        return view('admin.apple.index', compact('apples'));
    }

    public function generate(Request $request)
    {
        $count = min(
            max(
                (int)$request->input('count', 5),
                1
            ),
            20
        );

        foreach (range(1, $count) as $_) {
            Apple::createRandom();
        }

        return redirect()->route('admin.apple.index');
    }

    public function fall($id)
    {
        $apple = Apple::findOrFail($id);

        try {
            $apple->fallToGround();
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
        return redirect()->route('admin.apple.index');
    }

    public function eat(Request $request, $id)
    {
        $percent = (float) $request->input('percent');

        $apple = Apple::findOrFail($id);
        try {
            $apple->eat($percent);
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
        return redirect()->route('admin.apple.index');
    }
}
