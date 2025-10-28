<?php

namespace App\Http\Requests;

use App\Models\Session;
use App\Models\Speaker;
use Illuminate\Foundation\Http\FormRequest;

class AssignSpeakersRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'speaker_ids' => 'required|array|min:1',
            'speaker_ids.*' => 'required|exists:speakers,id',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $session = Session::find($this->route('session'));
            $event_detail = $session->toArray();            
            
            if (!$session) {
                return;
            }

            $speakerIds = $this->input('speaker_ids', []);
            $speakers = Speaker::whereIn('id', $speakerIds)->get();


            foreach ($speakers as $speaker) {
                if ($speaker->event_id !== $event_detail[0]['event_id']) {
                    $validator->errors()->add(
                        'speaker_ids',
                        "Speaker '{$speaker->name}' does not belong to the same event as this session."
                    );
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'speaker_ids.required' => 'Please select at least one speaker.',
            'speaker_ids.*.exists' => 'One or more selected speakers do not exist.',
        ];
    }
}
