<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MailController extends Controller
{
    public function send_basic_email(){
        $data = array('name' => 'Kush kumar');
        Mail::send(['text' => 'mail'], $data, function($message){
            $message->to('kumarkush108@gmail.com','kush kumar')->subject('Demo Email');
            $message->from('surajsaroj8@gmail.com','Suraj');
        });
        echo "Email is sent";
    }
}
