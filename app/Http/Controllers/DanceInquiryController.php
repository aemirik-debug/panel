<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Support\DanceSchool;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

final class DanceInquiryController
{
    public function __invoke(Request $request): JsonResponse
    {
        $school = DanceSchool::read()['content'];
        abort_unless($school['enabled'] && tenant()->hasModule('contacts'), 404);
        $choices = collect($school['programs'])->where('active', true)->pluck('title')
            ->merge(DanceSchool::activities($school))->push('Genel bilgi')->all();
        $data = $request->validate([
            'kind'=>['required', Rule::in(array_keys(DanceSchool::REQUESTS))],
            'program'=>['required','string',Rule::in($choices)],
            'name'=>['required','string','min:2','max:100','not_regex:/[\r\n]/'],
            'phone'=>['required','string','max:28','regex:/^\+?[\d\s().-]+$/D'],
            'email'=>['nullable','string','email','max:150'],
            'message'=>['nullable','string','max:1200'],
            'time'=>['nullable', Rule::in(['Sabah','Öğleden sonra','Akşam','Fark etmez'])],
            'consent'=>['accepted'],
            'website'=>['prohibited'],
            'ticket'=>['required','uuid'],
        ], [
            'program.in'=>'Seçilen eğitim değişti. Sayfayı yenileyin.',
            'phone.regex'=>'Telefon numaranızı kontrol edin.',
            'phone.required'=>'Ulaşabileceğimiz bir telefon numarası yazın.',
            'name.required'=>'Adınızı ve soyadınızı yazın.',
            'name.min'=>'Adınızı ve soyadınızı kontrol edin.',
            'email.email'=>'E-posta adresinizi kontrol edin.',
            'consent.accepted'=>'Talebinizi iletmek için bilgilendirme kutusunu işaretleyin.',
        ]);
        $phone = preg_replace('/\D/', '', $data['phone']);
        if (! preg_match('/^(?:0?[2-5]\d{9}|[1-9]\d{10,14})$/D', $phone)) {
            return response()->json(['message'=>'Geçerli bir telefon numarası yazın. Örneğin 05XX XXX XX XX.'], 422);
        }
        $id = 'dance.received.'.$data['ticket'];
        if (! $request->session()->has($id)) {
            $kind = DanceSchool::REQUESTS[$data['kind']];
            // Only the tenant inbox receives demo requests. Never dispatch an email, SMS or webhook.
            Contact::create([
                'form_name'=>'Dans okulu · '.$kind,
                'name'=>$data['name'], 'email'=>$data['email'] ?? '', 'phone'=>$data['phone'],
                'subject'=>$kind.' · '.$data['program'],
                'message'=>implode("\n",array_filter([
                    'Program · '.$data['program'],
                    filled($data['time'] ?? null) ? 'Uygun saat · '.$data['time'] : '',
                    $data['message'] ?? '',
                    'MoonPik demo kaydı · İletişim bilgileri için onay verildi.',
                ])),
                'is_read'=>false,
            ]);
            $request->session()->put($id, true);
        }

        return response()->json(['ok'=>true, 'next'=>(string) \Illuminate\Support\Str::uuid()]);
    }
}
