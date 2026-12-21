<?php
namespace App\Http\Controllers;
use App\Http\Requests\CompanyRequest;
use App\Models\Company;

class CompanyController extends Controller {
    public function store(CompanyRequest $r) {
        Company::create($r->validated() + ['created_by'=>auth()->id()]);
        return back()->with('ok','Company added. It is now available in registration.');
    }
    public function update(CompanyRequest $r, Company $company) {
        $company->update($r->validated()); return back()->with('ok','Company updated.');
    }
    public function destroy(Company $company) {
        if ($company->trainees()->exists() || $company->supervisors()->exists())
            return back()->withErrors(['company'=>'Cannot delete: company already has registered users.']);
        $company->delete(); return back()->with('ok','Company deleted.');
    }
}
