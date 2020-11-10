<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Mail;

class MailController extends Controller
{

    //////////////////////////////////////
    public function basicEmail() {
        $data = array('name'=>"Virat Gandhi");
     
        Mail::send(['text'=>'mail'], $data, function($message) {
           $message->to('ilcapo_pro@yahoo.com', 'Tutorials Point')->subject('Laravel Basic Testing Mail');
           $message->from('ilcapo2015@gmail.com','Virat Gandhi');
        });
        echo "Basic Email Sent. Check your inbox.";
     }

     ////////////////////////////////////
     public function htmlEmail() {
        $data = array('name'=>"Virat Gandhi");
        Mail::send('mail', $data, function($message) {
           $message->to('ilcapo_pro@yahoo.com', 'Tutorials Point')->subject('Laravel HTML Testing Mail');
           $message->from('ilcapo2015@gmail.com','Virat Gandhi');
        });
        echo "HTML Email Sent. Check your inbox.";
     }

     ////////////////////////////////////
     public function attachmentEmail() {
        $data = array('name'=>"Virat Gandhi");
        Mail::send('mail', $data, function($message) {
           $message->to('ilcapo_pro@yahoo.com', 'Tutorials Point')->subject('Laravel Testing Mail with Attachment');
           $message->attach('C:\laravel-master\laravel\public\uploads\image.png');
           $message->attach('C:\laravel-master\laravel\public\uploads\test.txt');
           $message->from('ilcapo2015@gmail.com','Virat Gandhi');
        });
        echo "Email Sent with attachment. Check your inbox.";
     }
}
