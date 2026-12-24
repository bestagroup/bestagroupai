<?php

namespace App\Http\Requests\Admin;

use App\Models\User;
use App\Support\Dates;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;

abstract class PanelRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->usesCrm() ?? false;
    }

    protected function assignee(bool $optional = false): array
    {
        if (! $this->user()->supervises() && ! ($this instanceof ProjectRequest && $this->route('opportunity'))) {
            return ['prohibited'];
        }
        return [$optional ? 'nullable' : 'required', 'integer',
            Rule::exists('users','id')->where(fn ($q) => $q->where('active',true)->whereIn('role',$this instanceof OpportunityRequest ? ['owner','sales'] : ['owner','manager']))];
    }

    // Convert only after validation so the user always receives the original Solar Hijri input on errors.
    public function values(array $dates = []): array
    {
        $data = $this->validated();
        if($this->route('opportunity') || $this->route('project')) unset($data['customer_id']);
        if($this instanceof OpportunityRequest && !$this->route('opportunity'))unset($data['stage']);
        foreach ($dates as $field) {
            if (isset($data[$field])) {
                try {
                    $data[$field] = Dates::gregorian($data[$field]);
                } catch (InvalidArgumentException $exception) {
                    throw ValidationException::withMessages([$field=>'تاریخ شمسی معتبر را با الگوی ۱۴۰۵/۰۱/۱۵ وارد کنید.']);
                }
            }
        }
        if (! $this->user()->supervises() && ! ($this instanceof ProjectRequest && $this->route('opportunity'))) {
            unset($data['assignee_id']);
        }

        return $data;
    }
}
