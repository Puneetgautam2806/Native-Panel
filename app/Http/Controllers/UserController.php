<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\LinkTbl;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function login(Request $request)
    {
        // dd($request->all());
        // Validate the request data
        $request->validate([
            'email' => 'required|string',
            'password' => 'required|string',
        ]);

        // Check if remember me is checked
        $remember = $request->has('remember');
        
        // Attempt to authenticate with remember option
        if (Auth::attempt($request->only('email', 'password'), $remember)) {
            return redirect()->route('dashboard');
        }

        return redirect()->back()->withErrors(['email' => 'Invalid credentials']);
    }

    public function logout(Request $request)
{
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
}

    public function dashboard(){
        // Fetch menu structure
        $parentMenus = LinkTbl::where('parent_id', null)
            ->where('display', true)
            ->orderBy('order')
            ->get();
        
        foreach ($parentMenus as $parentMenu) {
            $childMenus = LinkTbl::where('parent_id', $parentMenu->id)
                ->where('display', true)
                ->orderBy('order')
                ->get();
            
            $parentMenu->children = $childMenus;  
        }
        
        return view('dashboard', compact('parentMenus'));
    }

    public function create(){
        // Return the view for creating a new user
        return view('users.create');
    }

    public function store(Request $request)
    {
        // Validate the request data
        $validated = $request->validate([
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'name' => 'required|string|max:255',
            'user_type' => 'required|string|in:s_admin,admin,user',
            'mobile' => 'required|string|max:15',
            'department' => 'required|string|max:255',
            'status' => 'required|in:0,1',
            'remark' => 'nullable|string|max:500',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle file upload
        $profilePicturePath = null;
        if ($request->hasFile('profile_picture')) {
            $file = $request->file('profile_picture');
            // Sanitize filename
            $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $safeFilename = preg_replace('/[^a-zA-Z0-9]/', '_', $originalName);
            $fileName = time() . '_' . $safeFilename . '.' . $file->getClientOriginalExtension();
            
            // Ensure directory exists
            $uploadPath = public_path('uploads/profile_pictures');
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }
            
            $file->move($uploadPath, $fileName);
            $profilePicturePath = 'uploads/profile_pictures/' . $fileName;
        }

        // Create the user with only validated data
        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
            'mobile' => $validated['mobile'],
            'user_type' => $validated['user_type'],
            'department' => $validated['department'],
            'active_status' => $validated['status'],
            'profile_picture' => $profilePicturePath,
            // Add remark if provided
            'remark' => $request->input('remark'),
        ]);

        return redirect()->route('users.index')->with('success', 'User created successfully!');
    }

    public function index()
    {
        // Fetch menu structure for the layout
        $parentMenus = LinkTbl::where('parent_id', null)
            ->where('display', true)
            ->orderBy('order')
            ->get();
        
        foreach ($parentMenus as $parentMenu) {
            $childMenus = LinkTbl::where('parent_id', $parentMenu->id)
                ->where('display', true)
                ->orderBy('order')
                ->get();
            
            $parentMenu->children = $childMenus;  
        }
        
        // Get all users
        $users = User::all();
        
        return view('users.list', compact('users', 'parentMenus'));
    }
    
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('users.edit', compact('user'));
    }
    
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        // Delete profile picture if exists
        if ($user->profile_picture && file_exists(public_path($user->profile_picture))) {
            unlink(public_path($user->profile_picture));
        }
        
        $user->delete();
        
        return redirect()->route('users.index')->with('success', 'User deleted successfully!');
    }
    
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        // Validate the request data
        $rules = [
            'email' => 'required|email|unique:users,email,' . $id,
            'name' => 'required|string|max:255',
            'user_type' => 'required|string|in:s_admin,admin,user',
            'mobile' => 'required|string|max:15',
            'department' => 'required|string|max:255',
            'status' => 'required|in:0,1',
            'remark' => 'nullable|string|max:500',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
        
        // Only validate password if it's provided
        if ($request->filled('password')) {
            $rules['password'] = 'min:6';
        }
        
        $validated = $request->validate($rules);
        
        // Handle file upload
        if ($request->hasFile('profile_picture')) {
            // Delete old profile picture if exists
            if ($user->profile_picture && file_exists(public_path($user->profile_picture))) {
                unlink(public_path($user->profile_picture));
            }
            
            $file = $request->file('profile_picture');
            // Sanitize filename
            $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $safeFilename = preg_replace('/[^a-zA-Z0-9]/', '_', $originalName);
            $fileName = time() . '_' . $safeFilename . '.' . $file->getClientOriginalExtension();
            
            // Ensure directory exists
            $uploadPath = public_path('uploads/profile_pictures');
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }
            
            $file->move($uploadPath, $fileName);
            $user->profile_picture = 'uploads/profile_pictures/' . $fileName;
        }
        
        // Update user data
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->mobile = $validated['mobile'];
        $user->user_type = $validated['user_type'];
        $user->department = $validated['department'];
        $user->active_status = $validated['status'];
        $user->remark = $request->input('remark');
        
        // Update password only if provided
        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }
        
        $user->save();
        
        return redirect()->route('users.index')->with('success', 'User updated successfully!');
    }
}
