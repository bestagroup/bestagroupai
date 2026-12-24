<?php

namespace App\Services\Admin;

use App\Models\{Brief, Customer, Opportunity, Organization};
use Illuminate\Support\Facades\DB;

final class Intake
{
    public const KINDS = ['project'=>'درخواست پروژه', 'consultation'=>'مشاوره', 'contact'=>'پیام تماس'];

    public function create(Brief $brief): Opportunity
    {
        return DB::transaction(function () use ($brief) {
            $source = Brief::query()->lockForUpdate()->findOrFail($brief->getKey());
            if ($existing = Opportunity::where('brief_id', $source->id)->first()) {
                return $existing;
            }

            // Public names, phone numbers and emails are not verified identifiers.
            $organization = filled($source->company) ? Organization::create(['name'=>$source->company]) : null;
            $customer = Customer::create([
                'organization_id'=>$organization?->id, 'name'=>$source->name,
                'phone'=>$source->phone, 'email'=>$source->email,
            ]);
            $opportunity = $customer->opportunities()->create([
                'brief_id'=>$source->id,
                'title'=>(self::KINDS[$source->kind] ?? 'درخواست').' · '.$source->code,
                'stage'=>'new',
            ]);
            $opportunity->activities()->create(['kind'=>'system','description'=>'دریافت درخواست از سایت']);
            Audit::record('ثبت درخواست از سایت', $opportunity);

            return $opportunity;
        });
    }
}
