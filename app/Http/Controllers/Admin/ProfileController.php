<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use App\Models\User;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit($id)
    {
        $data['user'] = Auth::User();

        return view('admin.profile.edit', $data);
        
    }
    public function update(Request $request, $id) 
    {
        // dd($request);
        $request->validate([
            'name' => 'required|string',
            'last_name' => 'required|string',
            'email' => 'required|email'
        ]);
        // dd($request);
        $user = User::where('id', $id)->first();
        $all = [
            'name' => $request->name,
            'last_name' => $request->last_name,
            'email' => $request->email
        ];
        if ($request->password) {
            $all['password'] = bcrypt($request->password);    
        }
        if ($request->phone_number) {
            $all['cell_phone'] = $request->phone_number;    
        }
        $user->update($all);
        if ($request->hasFile('img_profile')) {
            $destinationPath = 'profile';
            if ($user->img_profile && Storage::exists($destinationPath . '/' . $user->img_profile)) {
                Storage::delete($destinationPath . '/' . $user->img_profile);
            }
            $fileName = $this->saveStorege($request->file('img_profile'), $destinationPath);

            User::find($id)->update([
                'img_profile' => $fileName
            ]);
        }
        return redirect()->back()->with('success', 'User updated successfully');
    }

    public function saveStorege($file, $path)
    {
        $fileName = time() . '.' . $file->getClientOriginalExtension();
        $path = rtrim($path, '/');
        Storage::putFileAs($path, $file, $fileName);

        return $fileName;
    }
}
