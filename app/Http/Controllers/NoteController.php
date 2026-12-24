<?php
namespace App\Http\controllers;
use App\Models\Note;
use Illuminate\View\View;
class NoteController extends Controller{
    public function index ():View{
        $notes=Note::all();
           return view('notes.index', compact('notes'));
    }
    public function show(Note $note): View{
        return view('notes.show',compact('note'));
    }
}
