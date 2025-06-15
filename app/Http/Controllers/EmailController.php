<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\WelcomeEmail;
use Mail;
use Exception;

class EmailController extends Controller
{
    public function sendEmail()
    {
        $toEmail = "dev010.binarybrix@gmail.com";
        $message = "Hello, Welcome to our Website";
        $subject = "Welcome to Binarybrix";

        try {
            Mail::to($toEmail)->send(new WelcomeEmail($message, $subject));
            return "Email has been sent successfully.";
        } catch (Exception $e) {
            return "Error: " . $e->getMessage();
        }
    }
}


