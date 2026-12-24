<?php

namespace App\Http\Controllers\Admin;

use App\Models\{Customer, Organization};
use App\Services\Admin\{Audit, Portfolio};
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

final class DirectoryController
{
    public function index(Request $request, Portfolio $portfolio): View
    {
        $organizations = $request->routeIs('admin.organizations');
        $rows = $portfolio->contacts($request, $organizations)->latest('id')->paginate(24)->withQueryString();

        return view('admin.directory',compact('rows','organizations'));
    }

    public function customer(Request $request, int $id): View
    {
        $user = $request->user();
        $customer = Customer::visibleTo($user)->with('organization')->findOrFail($id);
        $opportunities = $customer->opportunities()->visibleTo($user)->with(['assignee','brief:id,code,kind'])->latest('id')->paginate(12,['*'],'sales')->withQueryString();
        $projects = $customer->projects()->visibleTo($user)->with('assignee')->withProgress()->latest('id')->paginate(12,['*'],'work')->withQueryString();

        return view('admin.customer',compact('customer','opportunities','projects'));
    }

    public function organization(Request $request, int $id): View
    {
        $organization = Organization::visibleTo($request->user())->findOrFail($id);
        $customers = $organization->customers()->visibleTo($request->user())->latest('id')->paginate(24);

        return view('admin.organization',compact('organization','customers'));
    }

    public function saveOrganization(Request $request, ?Organization $organization = null): RedirectResponse
    {
        $data = $request->validate([
            'name'=>['required','string','max:200'], 'phone'=>['nullable','string','max:40'],
            'industry'=>['nullable','string','max:120'], 'address'=>['nullable','string','max:1500'],
        ]);
        $organization ??= new Organization;
        DB::transaction(function () use ($organization, $data) {
            $action = $organization->exists ? 'ویرایش سازمان' : 'ثبت سازمان';
            $organization->fill($data)->save();
            Audit::record($action,$organization);
        });

        return redirect()->route('admin.organizations.show',$organization)->with('success','پرونده سازمان ذخیره شد.');
    }

    public function saveCustomer(Request $request, ?Customer $customer = null): RedirectResponse
    {
        $data = $request->validate([
            'name'=>['required','string','max:200'], 'phone'=>['required','string','max:40'],
            'email'=>['nullable','email','max:254'], 'organization_id'=>['nullable','integer','exists:organizations,id'],
        ]);
        $customer ??= new Customer;
        DB::transaction(function () use ($customer, $data) {
            $action = $customer->exists ? 'ویرایش مشتری' : 'ثبت مشتری';
            $customer->fill($data)->save();
            Audit::record($action,$customer);
        });

        return redirect()->route('admin.customers.show',$customer)->with('success','پرونده مشتری ذخیره شد.');
    }
}
