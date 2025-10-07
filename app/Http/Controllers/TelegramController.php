<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class TelegramController extends Controller
{
    public function toTelegram(Request $request): RedirectResponse
    {

        $token = config('telegram.token');

        $chat_name = config('telegram.chat_name');

        $res = "Имя: " . $request->name . '      ' .  "Телефон: " . $request->phone;

        $url = "https://api.telegram.org/bot{$token}/sendMessage?chat_id={$chat_name}&text={$res}";

        Http::get($url);

        return redirect()->route('home')->with('success', 'Мы вам перезвоним. Спасибо что обратились к нам!');
    }
}
