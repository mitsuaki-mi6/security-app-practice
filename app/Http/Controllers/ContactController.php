<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    // 「/contact」というURLにアクセスしたときお問い合わせフォームの表示
    public function create()
    {
        // ビューのファイル名「contact/form.blade.php」に合わせる
        return view('contact.form');
    }
    // データを受け取って送信完了画面を表示する
    public function store(Request $request)
    {
        // バリデーションを行う
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'message' => 'required',
        ]);
        // thanks.blade.php に入力されたデータを渡して表示する
        return view(
            'contact.thanks',
            [
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'message' => $request->input('message'),
            ]
        );
    }
}
