<?php

namespace App\Http\Controllers\Admin;

use App\Models\{AuditEntry, User};
use App\Services\Admin\Audit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

final class UserController
{
    public function index(): View
    {
        return view('admin.users', ['users'=>User::orderBy('name')->paginate(24)]);
    }

    public function edit(User $user): View
    {
        return view('admin.users', ['person'=>$user]);
    }

    public function save(Request $request, ?User $user = null): RedirectResponse
    {
        $user ??= new User;
        if (is_string($request->email)) {
            $request->merge(['email'=>mb_strtolower($request->email)]);
        }
        $data = $request->validate([
            'name'=>['required','string','max:120'],
            'email'=>['required','email','max:190', Rule::unique('users')->ignore($user)],
            'role'=>['required',Rule::in(array_keys(User::ROLES))],
            'active'=>['required','boolean'],
            'password'=>[$user->exists ? 'nullable' : 'required','string','max:72','confirmed',Password::min(12)],
            'current_password'=>['required','current_password'],
        ]);
        if ($user->is($request->user()) && (! $data['active'] || $data['role'] !== 'owner')) {
            return back()->withErrors(['role'=>'مالک نمی‌تواند حساب خود را غیرفعال کند یا نقش خود را تغییر دهد.']);
        }
        unset($data['current_password']);
        if (empty($data['password'])) {
            unset($data['password']);
        } elseif (strlen($data['password']) > 72) {
            return back()->withErrors(['password'=>'حجم رمز عبور حداکثر ۷۲ بایت است.']);
        }

        DB::transaction(function () use ($data,$user) {
            $action = $user->exists ? 'تغییر حساب کاربر' : 'ایجاد حساب کاربر';
            $user->fill($data)->save();
            Audit::record($action, $user, User::ROLES[$user->role].' / '.($user->active ? 'فعال' : 'غیرفعال'));
        });

        return redirect()->route('admin.users')->with('success','حساب ذخیره شد.');
    }

    public function audit(Request $request): View
    {
        $data = $request->validate(['actor'=>['nullable','integer','min:1'],'q'=>['nullable','string','max:80']]);
        $entries = AuditEntry::with('actor')->latest('id')
            ->when($data['actor'] ?? null, fn ($q,$id) => $q->where('actor_id',$id))
            ->when($data['q'] ?? null, fn ($q,$term) => $q->where('action','like',"%$term%"))
            ->paginate(30)->withQueryString();

        return view('admin.audit', ['entries'=>$entries,'people'=>User::orderBy('name')->get(['id','name'])]);
    }
}
