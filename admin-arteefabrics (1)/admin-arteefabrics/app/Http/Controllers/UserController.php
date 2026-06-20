<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use App\DataTables\UserDataTable;
use App\DataTables\AdminDataTable;
use Yajra\DataTables\Facades\DataTables;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use DB;

class UserController extends Controller
{
    public function index()
    {
        return view('admin.users.index');
    }

    /**
     * Get users data for DataTables (non-admin users)
     */
    public function getUsersData(Request $request)
    {
        $users = User::whereHas('roles', function($query) {
            $query->whereNotIn('name', ['admin', 'super admin']);
        })->orWhereDoesntHave('roles');

        return DataTables::of($users)
            ->addColumn('name', function ($user) {
                return $user->username;
            })
            ->addColumn('phone', function ($user) {
                return $user->phone ?? '-';
            })
            ->addColumn('status_badge', function ($user) {
                if ($user->is_blocked) {
                    return '<span class="badge bg-danger">Blocked</span>';
                } else {
                    return '<span class="badge bg-success">Active</span>';
                }
            })
            ->editColumn('created_at', function ($user) {
                return $user->created_at->format('Y-m-d');
            })
            ->addColumn('actions', function ($user) {
                return view('admin.users.partials.actions', compact('user'))->render();
            })
            ->rawColumns(['status_badge', 'actions'])
            ->make(true);
    }

    /**
     * Get admins data for DataTables
     */
    public function getAdminsData(Request $request)
    {
        $admins = User::whereHas('roles', function($query) {
            $query->where('name', 'admin');
        });

        return DataTables::of($admins)
            ->addColumn('name', function ($user) {
                return $user->username;
            })
            ->addColumn('phone', function ($user) {
                return $user->phone ?? '-';
            })
            ->addColumn('status_badge', function ($user) {
                if ($user->is_blocked) {
                    return '<span class="badge bg-danger">Blocked</span>';
                } else {
                    return '<span class="badge bg-success">Active</span>';
                }
            })
            ->editColumn('created_at', function ($user) {
                return $user->created_at->format('Y-m-d');
            })
            ->addColumn('actions', function ($user) {
                return view('admin.users.partials.actions', compact('user'))->render();
            })
            ->rawColumns(['status_badge', 'actions'])
            ->make(true);
    }

    /**
     * Get super admins data for DataTables
     */
    public function getSuperAdminsData(Request $request)
    {
        $superAdmins = User::whereHas('roles', function($query) {
            $query->where('name', 'super admin');
        });

        return DataTables::of($superAdmins)
            ->addColumn('name', function ($user) {
                return $user->username;
            })
            ->addColumn('phone', function ($user) {
                return $user->phone ?? '-';
            })
            ->addColumn('status_badge', function ($user) {
                if ($user->is_blocked) {
                    return '<span class="badge bg-danger">Blocked</span>';
                } else {
                    return '<span class="badge bg-success">Active</span>';
                }
            })
            ->editColumn('created_at', function ($user) {
                return $user->created_at->format('Y-m-d');
            })
            ->addColumn('actions', function ($user) {
                return view('admin.users.partials.actions', compact('user'))->render();
            })
            ->rawColumns(['status_badge', 'actions'])
            ->make(true);
    }

    public function edit(User $user)
    {
        return view('edit-users', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'username' => 'required',
            'email' => 'required|email',
            'password' => 'nullable|min:6|confirmed',
        ]);

        $user->update([
            'username' => $request->username,
            'email' => $request->email,
        ]);

        if ($request->password) {
            $user->password = bcrypt($request->password);
            $user->save();
        }

        return redirect()->back()->with('success', 'User updated.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->back()->with('success', 'User Deleted.');
    }

    public function toggleBlock(User $user)
    {
        $user->is_blocked = !$user->is_blocked;
        $user->save();
        return redirect()->back()->with('success', 'User status updated.');
    }

    public function profile()
    {
        $user = auth()->user();
        return view('admin.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        $request->validate([
            'username' => 'required',
            'email' => 'required|email',
            'password' => 'nullable|min:6|confirmed',
        ]);

        $user->username = $request->username;
        $user->email = $request->email;
        if ($request->password) {
            $user->password = bcrypt($request->password);
        }
        $user->save();

        return redirect()->back()->with('success', 'Profile updated successfully.');
    }

    public function create()
    {
        $roles = Role::all();
        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|exists:roles,id',
        ]);

        $user = User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'is_blocked' => false,
        ]);

        $role = Role::find($request->role);
        $user->assignRole($role->name);

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    public function userProfile(Request $request)
    {
        $user = $request->user();
        return response()->json([
            'username' => $user->username,
            'lastName' => $user->last_name,
            'phone' => $user->phone,
            'email' => $user->email,
        ]);
    }

    public function updateProfileApi(Request $request)
    {
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'username' => 'string|max:255',
            'email' => 'email|unique:users,email,' . $user->id,
            'current_password' => 'required_with:new_password|string|nullable',
            'new_password' => 'nullable|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        $user->username = $request->username;
        $user->last_name = $request->lastName;
        $user->email = $request->email;
        $user->phone = $request->phone;

        if ($request->filled('new_password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return response()->json(['message' => 'Current password is incorrect'], 403);
            }
            $user->password = Hash::make($request->new_password);
        }

        $user->save();

        return response()->json([
            'message' => 'Profile updated successfully',
            'user' => [
                'username' => $user->username,
                'email' => $user->email,
            ],
        ]);
    }

    public function addAddress(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'street' => 'required|string|max:255',
            'postal_code' => 'required|string|max:20',
            'note' => 'nullable|string',
            'is_default' => 'nullable|boolean',
            'guest_id' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        if ($request->user()) {
            $address = $request->user()->userAddresses()->create($validator->validated());
        } else if ($request->filled('guest_id')) {
            $data = $validator->validated();
            $data['user_id'] = null;
            $address = \App\Models\UserAddress::create($data);
        } else {
            return response()->json([
                'message' => 'User not authenticated and guest_id is missing.'
            ], 401);
        }

        return response()->json([
            'message' => 'Address added successfully.',
            'address' => $address,
        ], 201);
    }

    public function updateAddress(Request $request, $id)
    {
        $address = $request->user()->userAddresses()->find($id);
        if (!$address) {
            return response()->json(['message' => 'Address not found.'], 404);
        }

        $validator = Validator::make($request->all(), [
            'first_name' => 'sometimes|required|string|max:255',
            'last_name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|max:255',
            'phone' => 'sometimes|required|string|max:255',
            'country' => 'sometimes|required|string|max:255',
            'state' => 'sometimes|required|string|max:255',
            'city' => 'sometimes|required|string|max:255',
            'street' => 'sometimes|required|string|max:255',
            'postal_code' => 'sometimes|required|string|max:20',
            'note' => 'nullable|string',
            'is_default' => 'nullable|boolean'
        ]);

        if($request->is_default){
            $request->user()->userAddresses()->update(['is_default' => 0]);
        }

        if ($validator->fails()) {
            return response()->json([
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        $address->update($validator->validated());

        return response()->json([
            'message' => 'Address updated successfully.',
            'address' => $address,
        ]);
    }

    public function deleteAddress(Request $request, $id)
    {
        $address = $request->user()->userAddresses()->find($id);
        if (!$address) {
            return response()->json(['message' => 'Address not found.'], 404);
        }
        $address->delete();
        return response()->json(['message' => 'Address deleted successfully.']);
    }

    public function getAddresses(Request $request)
    {
        if (auth()->user()) {
            $addresses = auth()->user()->userAddresses()->get();
        } else if ($request->filled('guest_id')) {
            $addresses = \App\Models\UserAddress::where('guest_id', $request->guest_id)->get();
        } else {
            $addresses = collect();
        }
        return response()->json([
            'addresses' => $addresses
        ]);
    }

    public function defaultAddress(Request $request)
    {
        if (auth()->user()) {
            $address = auth()->user()->userAddresses()->where('is_default', true)->first();
        } else if ($request->filled('guest_id')) {
            $address = \App\Models\UserAddress::where('guest_id', $request->guest_id)->where('is_default', true)->first();
        } else {
            $address = null;
        }
        return response()->json([
            'addresses' => $address
        ]);
    }

    public function exportCsv()
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="users_export_' . date('Ymd_His') . '.csv"',
        ];
        $columns = ['id', 'role_id', 'username', 'email', 'is_blocked', 'created_at', 'updated_at', 'phone', 'last_name'];
        $callback = function() use ($columns) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, array_map('ucwords', str_replace('_', ' ', $columns)));
            foreach (\App\Models\User::all() as $user) {
                $row = [];
                foreach ($columns as $col) {
                    $row[] = $user->$col;
                }
                fputcsv($handle, $row);
            }
            fclose($handle);
        };
        return response()->stream($callback, 200, $headers);
    }

    public function updateUserAddress(Request $request, $id)
    {
        $request->validate([
            'first_name'  => 'required|string|max:255',
            'last_name'   => 'required|string|max:255',
            'email'       => 'required|email|max:255',
            'phone'       => 'required|string|max:20',
            'street'      => 'required|string|max:255',
            'city'        => 'required|string|max:255',
            'postal_code' => 'required|string|max:20',
            'note'        => 'nullable|string',
        ]);

        DB::table('user_addresses')
            ->where('id', $id)
            ->update([
                'first_name'  => $request->first_name,
                'last_name'   => $request->last_name,
                'email'       => $request->email,
                'phone'       => $request->phone,
                'street'      => $request->street,
                'city'        => $request->city,
                'postal_code' => $request->postal_code,
                'note'        => $request->note,
                'updated_at'  => now(),
            ]);

        return redirect()->back()
            ->with('success', 'Address updated successfully.')
            ->with('showEditAddressModal', true);
    }
}