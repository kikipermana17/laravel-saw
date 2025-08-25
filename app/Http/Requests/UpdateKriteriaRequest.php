<?php

namespace App\Http\Requests;

use App\Models\Kriteria;
use Illuminate\Foundation\Http\FormRequest;

class UpdateKriteriaRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $kriteria = $this->route('kriteria');

        return [
            'nama'  => ['required','string','max:100','unique:kriterias,nama,'.($kriteria->id ?? 'NULL')],
            'bobot' => ['required','numeric','gt:0','lte:1'],
            'type'  => ['required','in:benefit,cost'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function($v){
            $kriteria     = $this->route('kriteria');
            $bobotBaru    = (float)$this->input('bobot');
            $totalTanpaIni= (float) Kriteria::where('id','!=',$kriteria->id)->sum('bobot');

            if (($totalTanpaIni + $bobotBaru) > 1.0 + 1e-9) {
                $v->errors()->add('bobot', 'Total bobot akan melebihi 1.0. Silakan kurangi bobot kriteria lain.');
            }
        });
    }
}
