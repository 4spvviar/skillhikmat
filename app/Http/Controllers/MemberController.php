<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\User;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    //
    public function member(){
        $data ['member'] = Member::orderBy('id');
        return view('Admin.member', $data);
    }

    public function create(){
        $data ['member'] = Member::all();
        $data ['user'] = User::all();
        return view('Admin.create-member', $data);
    }

    public function store(Request $request){
        $validate = $request->validate([
            'name' => 'required | string',
            // 'email'=> 'required |email',
            'number_phone' => 'required',
            'address' => 'required|string',
            // 'password' => 'required',
            // 'foto' => 'required|image|mimes:jpg,jpeg,png|max:3072'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            // 'level' => $request
        ]);

        // if($request->hasFile('foto')){
        //     $image = $request->file('foto');
        //     $filename= time()."-".$request->name.".".$image->getClientOriginalExtension();
        //     $image->storeAs('member',$filename);

        // }

        // else{
        //     $filename ="-";
        // }

        Member::create([
            'name' => $request->name,
            'number_phone' => $request->number_phone,
            'address'  => $request->address,
            // 'foto' => $filename,
            'users_id' => $user->id
        ]);


        // $validate['foto'] = $filename;

        // Member::create($validate);

        return redirect()->route('admin.member')->with('success','Save Data Successfully');


    }
    public function delete(String $id){
        try {
            $id =
                $decrypted = Crypt::decrypt($id);

        } catch (DecryptException $e) {
            return redirect()->back();

        }

        $member = Member::find($id);

        if (Storage::exists('image/'.$member->image)) {
            Storage::delete(('image/'.$member->image));

        }

        $member->delete();
        return redirect()->back()->with('success', 'Deleted data successfully');
    }
    public function edit(String $id){
        try {
            $id =
                 Crypt::decrypt($id);

        } catch (DecryptException $e) {
            return redirect()->back();

        }
        $data['member'] =Member::find($id);
        return view('Admin.edit-member', $data);
    }

    public function update(Request $request, String $id){
        try {
            $id =
                 Crypt::decrypt($id);

        } catch (DecryptException $e) {
            return redirect()->back();

        }

        $validate = $request->validate([
            'name' => 'required |max:50| string',
            'number_phone' => 'required',
            'address' => 'required|string',
            'foto' => 'required|image|mimes:jpg,jpeg,png|max:3072',

            'email'=> 'nullable |email',
            'password' => 'nullable',
        ]);
        $member = Member::find($id);

        $member ->update([
            'name' => $validate['name'],
            'number_phone' => $validate['number_phone'],
            'address' => $validate['address'],
            'foto' => $validate['foto']
        ]);
        if ($request->filled('email') || $request->filled('password')){
            $user = User::where('id',$id )->first();

            if ($user) {
                if ($request->filled('email')) {
                    $user->email = $request->email;
                    # code...
                }
                if ($request->filled('password')) {
                    $user->password = bcrypt($request->password);
                    # code...
                }
                $user->save();
            }
        }

        return redirect()->route('admin.member')->with('success', 'Updated data successfully');
    }
}
