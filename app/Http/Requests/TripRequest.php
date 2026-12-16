<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class TripRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // 旅行の情報
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'title' => ['required', 'string', 'max:50'],
            'diary' => ['nullable', 'string', 'max:200'],

            // 歩数
            'steps' => ['nullable', 'integer', 'min:0'],

            // 写真：最大80枚、1枚3MBまで
            'photos' => ['nullable', 'array', 'max:80'],
            'photos.*.file' => ['required', 'image', 'max:3072'],
            'photos.*.caption' => ['required', 'string', 'max:20'],

            // 写真の並び順
            'photos.*.sort' => ['nullable', 'integer', 'min:0'],

            // チケット・パンフレット
            'memorabilia' => ['nullable', 'array'],
            'memorabilia.*.file' => ['required', 'image', 'max:5120'],
            'memorabilia.*.caption' => ['required', 'string', 'max:50'],

            // チケットの並び順
            'memorabilia.*.sort' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'start_date.required' => '旅行に行った日をを入力してください',
            'start_date.date' => '旅行日程は日付で入力してください',
            'end_date.date' => '旅行日程は日付で入力してください',
            'end_date.after_or_equal' => '旅行日程は有効な日付を入力してください',
            'title.required' => '旅行にタイトルを付けてください',
            'title.string' => '旅行タイトルは文字形式で入力してください',
            'title.max' => '旅行タイトルは50字以内で入力してください',
            'diary.string' => '日記は文字形式で入力してください',
            'diary.max' => '日記は200字以内で入力してください',

            'steps.integer' => '歩数は整数で入力してください',
            'steps.min' => '歩数は0以上で入力してください',

            'photos.max' => '写真は80枚に厳選してください',
            'photos.*.file.required' => '写真をアップロードしてください',
            'photos.*.file.image' => '写真は画像形式でアップロードしてください',
            'photos.*.file.max' => '写真は1枚3MB以内に収めてください',
            'photos.*.caption.required' => '写真にキャプション（説明分）を入力してください',
            'photos.*.caption.string' => '写真のキャプションは文字形式で入力してください',
            'photos.*.caption.max' => '写真のキャプションは50字以内で入力してください',

            'memorabilia.*.file.required' => 'チケットをアップロードしてください',
            'memorabilia.*.file.image' => 'チケットは画像形式で入力してください',
            'memorabilia.*.file.max' => 'チケットは1枚5MB以内に収めてください',
            'memorabilia.*.caption.required' => 'チケットにキャプション（説明文）を入力してください',
            'memorabilia.*.caption.string' => 'キャプションは文字形式で入力してください',
            'memorabilia.*.caption.max' => 'キャプションは50字以内で入力してください',
        ];
    }
}
