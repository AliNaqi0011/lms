<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class SettingsController extends Controller
{
    public function index()
    {
        try {
            $settings = Cache::remember('website_settings', 300, function () {
                return DB::table('website_settings')->pluck('value', 'key')->toArray();
            });
            
            $defaultSettings = [
                'site_name' => 'Islamic LMS',
                'site_description' => 'Learn Islamic Studies Online',
                'contact_email' => 'admin@islamiclms.com',
                'contact_phone' => '+1 (555) 123-4567',
                'address' => '123 Islamic Center St, City, State 12345',
                'timezone' => 'UTC',
                'currency' => 'USD',
                'maintenance_mode' => '0',
                'registration_enabled' => '1',
                'email_verification' => '1'
            ];
            
            $settings = array_merge($defaultSettings, $settings);
            
            return view('admin.settings.index', compact('settings'));
        } catch (\Exception $e) {
            \Log::error('Settings error: ' . $e->getMessage());
            return view('admin.settings.index', ['settings' => []]);
        }
    }

    public function update(Request $request)
    {
        try {
            $request->validate([
                'site_name' => 'required|string|max:255',
                'contact_email' => 'required|email',
                'contact_phone' => 'nullable|string|max:20',
                'timezone' => 'required|string',
                'currency' => 'required|string|max:3'
            ]);

            foreach ($request->except('_token', '_method') as $key => $value) {
                DB::table('website_settings')->updateOrInsert(
                    ['key' => $key],
                    [
                        'value' => is_array($value) ? json_encode($value) : $value,
                        'type' => $this->getSettingType($key),
                        'updated_at' => now(),
                        'created_at' => now()
                    ]
                );
            }

            Cache::forget('website_settings');
            
            return redirect()->back()->with('success', 'Settings updated successfully!');
        } catch (\Exception $e) {
            \Log::error('Settings update error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to update settings.');
        }
    }

    public function payments()
    {
        $paymentSettings = Cache::remember('payment_settings', 300, function () {
            return DB::table('website_settings')
                ->whereIn('key', ['stripe_public_key', 'stripe_secret_key', 'paypal_client_id', 'payment_methods'])
                ->pluck('value', 'key')
                ->toArray();
        });
        
        return view('admin.settings.payments', compact('paymentSettings'));
    }

    public function integrations()
    {
        $integrationSettings = Cache::remember('integration_settings', 300, function () {
            return DB::table('website_settings')
                ->whereIn('key', ['google_analytics', 'facebook_pixel', 'smtp_settings', 'social_links'])
                ->pluck('value', 'key')
                ->toArray();
        });
        
        return view('admin.settings.integrations', compact('integrationSettings'));
    }

    public function notifications()
    {
        $notificationSettings = Cache::remember('notification_settings', 300, function () {
            return DB::table('website_settings')
                ->whereIn('key', ['email_notifications', 'sms_notifications', 'push_notifications'])
                ->pluck('value', 'key')
                ->toArray();
        });
        
        return view('admin.settings.notifications', compact('notificationSettings'));
    }
    
    private function getSettingType($key)
    {
        $booleanSettings = ['maintenance_mode', 'registration_enabled', 'email_verification'];
        $jsonSettings = ['payment_methods', 'social_links', 'smtp_settings'];
        
        if (in_array($key, $booleanSettings)) {
            return 'boolean';
        } elseif (in_array($key, $jsonSettings)) {
            return 'json';
        }
        
        return 'text';
    }
}