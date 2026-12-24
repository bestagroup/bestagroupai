<?php

namespace App\Http\Requests\Admin;

use App\Models\Project;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

final class ProjectRequest extends PanelRequest
{
    public function rules(): array
    {
        $standalone = ! $this->route('project') && ! $this->route('opportunity');
        return [
            'customer_id'=> $standalone ? ['required','integer','exists:customers,id'] : ['prohibited'],
            'title'=>['required','string','max:180'],
            'scope'=>['nullable','string','max:6000'],
            'assignee_id'=>$this->assignee(),
            'starts_on'=>['required','string','max:16'],
            'ends_on'=>['required','string','max:16'],
            'phase'=>['sometimes',Rule::in(array_keys(Project::PHASES))],
            'status'=>['sometimes',Rule::in(array_keys(Project::STATUSES))],
        ];
    }

    public function projectData(): array
    {
        $data = $this->values(['starts_on','ends_on']);
        if ($data['ends_on'] < $data['starts_on']) {
            throw ValidationException::withMessages(['ends_on'=>'تاریخ پایان پیش از شروع پروژه است.']);
        }

        return $data;
    }
}
