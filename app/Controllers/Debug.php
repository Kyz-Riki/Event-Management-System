<?php
namespace App\Controllers;

use App\Controllers\BaseController;

class Debug extends BaseController
{
    public function session()
    {
        echo '<!DOCTYPE html>';
        echo '<html><head><title>Debug Session</title></head><body>';
        echo '<h2>🔍 Debug Session Data</h2>';
        
        echo '<div style="background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 10px 0;">';
        echo '<h3>📊 All Session Data:</h3>';
        echo '<pre style="background: white; padding: 10px; border: 1px solid #ddd;">';
        print_r(session()->get());
        echo '</pre>';
        echo '</div>';
        
        echo '<div style="background: #e3f2fd; padding: 15px; border-radius: 5px; margin: 10px 0;">';
        echo '<h3>🎯 Session Details:</h3>';
        echo '<table style="border-collapse: collapse; width: 100%;">';
        echo '<tr><td style="border: 1px solid #ddd; padding: 8px;"><strong>ID:</strong></td><td style="border: 1px solid #ddd; padding: 8px;">' . (session()->get('id') ?: 'NULL') . '</td></tr>';
        echo '<tr><td style="border: 1px solid #ddd; padding: 8px;"><strong>NIM:</strong></td><td style="border: 1px solid #ddd; padding: 8px;">' . (session()->get('nim') ?: 'NULL') . '</td></tr>';
        echo '<tr><td style="border: 1px solid #ddd; padding: 8px;"><strong>Name:</strong></td><td style="border: 1px solid #ddd; padding: 8px;">' . (session()->get('name') ?: 'NULL') . '</td></tr>';
        echo '<tr><td style="border: 1px solid #ddd; padding: 8px;"><strong>Email:</strong></td><td style="border: 1px solid #ddd; padding: 8px;">' . (session()->get('email') ?: 'NULL') . '</td></tr>';
        echo '<tr><td style="border: 1px solid #ddd; padding: 8px;"><strong>Role:</strong></td><td style="border: 1px solid #ddd; padding: 8px;">' . (session()->get('role') ?: 'NULL') . '</td></tr>';
        echo '<tr><td style="border: 1px solid #ddd; padding: 8px;"><strong>Logged In:</strong></td><td style="border: 1px solid #ddd; padding: 8px;">' . (session()->get('logged_in') ? 'YES ✅' : 'NO ❌') . '</td></tr>';
        echo '</table>';
        echo '</div>';
        
        echo '<div style="background: #fff3cd; padding: 15px; border-radius: 5px; margin: 10px 0;">';
        echo '<h3>⚠️ Session Status:</h3>';
        if (session()->get('logged_in')) {
            echo '<p style="color: green;">✅ User is logged in as: <strong>' . session()->get('role') . '</strong></p>';
        } else {
            echo '<p style="color: red;">❌ User is NOT logged in</p>';
        }
        echo '</div>';
        
        echo '<div style="margin: 20px 0;">';
        echo '<a href="' . site_url('login') . '" style="background: #007bff; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;">🔑 Go to Login</a> ';
        echo '<a href="' . site_url('mahasiswa/registrasi') . '" style="background: #28a745; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;">📝 Go to Registrasi</a>';
        echo '</div>';
        
        echo '</body></html>';
    }
}