<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function getYandexLink(Request $request)
    {
        $link = Setting::get('yandex_link', $request->user()->id);

        return response()->json([
            'link' => $link
        ]);
    }

    public function saveYandexLink(Request $request)
    {
        $request->validate([
            'link' => 'required|url'
        ]);

        $organizationId = $this->extractOrganizationId($request->link);

        if (!$organizationId) {
            return response()->json([
                'message' => 'Не удалось извлечь ID организации из ссылки'
            ], 422);
        }

        Setting::set('yandex_link', $request->link, $request->user()->id);
        Setting::set('yandex_organization_id', $organizationId, $request->user()->id);

        return response()->json([
            'message' => 'Настройки сохранены',
            'link' => $request->link,
            'organization_id' => $organizationId
        ]);
    }

    private function extractOrganizationId($url)
    {
        $patterns = [
            '/\/org\/[^\/]+\/(\d+)/',
            '/\/organization\/(\d+)/',
            '/\/(\d+)$/',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $url, $matches)) {
                return $matches[1];
            }
        }

        return null;
    }
}
