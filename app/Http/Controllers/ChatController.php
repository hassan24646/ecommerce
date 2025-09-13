<?php

namespace App\Http\Controllers;

use App\Models\Text;
use App\Events\message;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function fire_event(Request $request){
        $request->validate(
            [
                'username'=>'required',
                'message'=>'required'
            ]
            );

            $text = Text::create([
                        'username' => $request->username,
                        'message'  => $request->message,
                    ]);

        event(new message($text->username, $text->message));

    return response()->json(['status' => 'Message stored and broadcasted']);
}
    
    public function notFound(){
        abort('404','Not Found');
    }
    public function chatroom(Request $request){
        $request->validate(
            [
                'username'=>'required'
            ]
            );
            $username=$request->username;
       return view('chat')->with(['username'=>$username]);
    }
    public function fetchMessages()
{
    return Text::all();
}

}

