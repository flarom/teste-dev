<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMessageMail;
use App\Models\Branch;

class ContactController extends Controller
{
    public function index()
    {
        $branches = Branch::all();

        return view('contact', compact('branches'));
    }

    public function store(Request $request)
    {
        // valida
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email',
            'phone'    => 'nullable|string|max:30',
            'whatsapp' => 'nullable|string|max:30',
            'message'  => 'required|string',
        ]);

        // salva no banco
        $contact = Contact::create($data);

        // envia email
        // (i) verifica o `/.env`, emails estão sendo enviados para `/storage/logs/laravel.log`
        //     pq eu n tenho um server de email e smtp com gmail é esquisito.
        Mail::to($data['email'])->send(
            new ContactMessageMail($contact)
        );

        // retorna
        return back()->with('success', 'Mensagem enviada com sucesso!');
    }
}
