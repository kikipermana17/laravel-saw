<?php

namespace App\Http\Requests;

use App\Models\Kriteria;
use Illuminate\Foundation\Http\FormRequest;

class StoreKriteriaRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'nama'  => ['required','string','max:100','unique:kriterias,nama'],
            'bobot' => ['required','numeric','gt:0','lte:1'],
            'type'  => ['required','in:benefit,cost'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function($v){
            $bobotBaru    = (float)$this->input('bobot');
            $totalSaatIni = (float) Kriteria::sum('bobot');

            if ($totalSaatIni >= 1.0 - 1e-9) {
                $v->errors()->add('bobot', 'Total bobot sudah 1.0 (100%). Ubah bobot kriteria yang sudah ada terlebih dahulu sebelum menambah kriteria baru.');
                return;
            }

            if (($totalSaatIni + $bobotBaru) > 1.0 + 1e-9) {
                $v->errors()->add('bobot', 'Menambah bobot ini akan membuat total melebihi 1.0. Silakan sesuaikan bobot kriteria lain.');
            }
        });
    }
}
