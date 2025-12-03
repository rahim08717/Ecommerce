<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\File;

class SettingController extends Controller
{
    public function index()
    {
        $setting = Setting::first();
        return view('admin.setting.index', compact('setting'));
    }

    public function savedata(Request $request)
    {
        $setting = Setting::first();
        if(!$setting)
        {
            $setting = new Setting();
        }

        $setting->website_name = $request->input('website_name');
        $setting->description = $request->input('description');
        $setting->email = $request->input('email');
        $setting->phone1 = $request->input('phone1');
        $setting->address = $request->input('address');
        $setting->facebook = $request->input('facebook');
        $setting->twitter = $request->input('twitter');
        $setting->instagram = $request->input('instagram');
        $setting->youtube = $request->input('youtube');

        // Function to handle image upload
        $setting->website_logo = $this->uploadImage($request, 'website_logo', 'settings', $setting->website_logo);
        $setting->slider1 = $this->uploadImage($request, 'slider1', 'slider', $setting->slider1);
        $setting->slider2 = $this->uploadImage($request, 'slider2', 'slider', $setting->slider2);
        $setting->slider3 = $this->uploadImage($request, 'slider3', 'slider', $setting->slider3);

        $setting->save();
        return redirect()->back()->with('status', "Settings Updated Successfully");
    }

    // Helper function for image upload
    private function uploadImage($request, $inputName, $folder, $oldImage)
    {
        if($request->hasFile($inputName))
        {
            $path = 'assets/uploads/'.$folder.'/'.$oldImage;
            if(File::exists($path)) { File::delete($path); }

            $file = $request->file($inputName);
            $ext = $file->getClientOriginalExtension();
            $filename = time().rand(1,999).'.'.$ext;
            $file->move('assets/uploads/'.$folder.'/', $filename);
            return $filename;
        }
        return $oldImage;
    }
}
