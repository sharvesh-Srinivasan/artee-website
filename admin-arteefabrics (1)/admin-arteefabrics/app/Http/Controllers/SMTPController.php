<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SMTP;

class SMTPController extends Controller
{
    public function smtp(){
        $smtp = SMTP::first();
        return view('smtp', compact('smtp'));
    }
    public function fileOpen(){
        return view('file_open');
    }
    public function update(Request $request){

      
        $data = $request->validate([
            'smtp_host' => 'required|string|max:255',
            'smtp_port' => 'required|integer',
            'smtp_username' => 'required|string|max:255',
            'smtp_password' => 'required|string|max:255',
            'smtp_encryption' => 'nullable|string|max:10',
            'from_email' => 'required|email|max:255',
            'from_name' => 'required|string|max:255',
        ]);

        SMTP::updateOrCreate(
            ['id' => 1], // Assuming you want to update the first record
            $data
        );

        return redirect()->route('admin.smtp')->with('success', 'SMTP settings updated successfully.');
    }
}
