<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;//
use App\Http\Requests\ContactRequest;
use App\Models\Contact;

class ContactController extends Controller
{
    public function index()
    {
        return view('index');
    }

    // public function confirm(Request $request)
    public function confirm(ContactRequest $request)
    {
        $contact = $request->only(['name', 'email', 'tel', 'content']);
        return view('confirm', compact('contact'));

    }
    // public function store(Request $request)
    public function store(ContactRequest $request)
    {
        $contact = $request->only(['name', 'email', 'tel', 'content']);
        Contact::create($contact);
        return view('thanks');
    }

}
//全く覚えていなかった。何をしているのかも理解ができていなかった。要復習//

//値を取り出すとは？//

//『viewメソッドの第２引数に連想配列』が分からなかった。//

//前章で行った内容だったが、理解が難しかった。 $respect->only //

