<?php

namespace App\Http\Requests\Admin;

use App\Models\Opportunity;
use Illuminate\Validation\Rule;

final class OpportunityRequest extends PanelRequest
{
    public function rules(): array
    {
        $create = ! $this->route('opportunity');
        return [
            'title'=>['required','string','max:180'],
            'customer_id'=> $create ? ['required','integer','exists:customers,id'] : ['prohibited'],
            'assignee_id'=>$this->assignee(true),
            'follow_up_on'=>['nullable','string','max:16'],
            'stage'=> $create ? ['prohibited'] : ['required',Rule::in(array_diff(array_keys(Opportunity::STAGES),['converted']))],
            'loss_reason'=>['nullable','required_if:stage,lost','string','max:2000'],
        ];
    }
}
