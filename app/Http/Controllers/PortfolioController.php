<?php

namespace App\Http\Controllers;
use App\Models\Project;
use Illuminate\Http\Request;

class PortfolioController
{
     public function index()
    {
        $projects = Project::latest()->get();
        return view('portfolio.index', compact('projects'));
    }

    public function about()
    {
        return view('portfolio.about');
    }

    public function contact()
    {
        return view('portfolio.contact');
    }

    public function sendMessage(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'message' => 'required|string'
        ]);

        return back()->with('success', 'Pesan berhasil dikirim!');
    }
}
