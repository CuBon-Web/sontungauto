<?php

namespace App\Http\Controllers\Api\Website;

use App\Http\Controllers\Controller;
use App\models\website\FeatureShowcase;
use Illuminate\Http\Request;

class FeatureShowcaseController extends Controller
{
    public function list()
    {
        $data = FeatureShowcase::orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->get();

        return response()->json([
            'message' => 'success',
            'data' => $data,
        ], 200);
    }

    public function saveAll(Request $request)
    {
        $items = $request->input('data', []);
        $keptIds = [];

        foreach ($items as $index => $item) {
            $features = $item['features'] ?? [];
            if (is_string($features)) {
                $features = json_decode($features, true) ?: [];
            }

            $payload = [
                'image' => $item['image'] ?? '',
                'link' => $item['link'] ?? '',
                'image_title' => $item['image_title'] ?? '',
                'shop_now_text' => $item['shop_now_text'] ?? 'Mua ngay',
                'section_title' => $item['section_title'] ?? '',
                'features' => $features,
                'layout' => in_array($item['layout'] ?? '', ['left', 'right'], true) ? $item['layout'] : 'left',
                'sort_order' => isset($item['sort_order']) ? (int) $item['sort_order'] : ($index + 1),
                'status' => isset($item['status']) ? (int) $item['status'] : 1,
            ];

            if (!empty($item['id'])) {
                $record = FeatureShowcase::find($item['id']);
                if ($record) {
                    $record->update($payload);
                    $keptIds[] = $record->id;
                    continue;
                }
            }

            $record = FeatureShowcase::create($payload);
            $keptIds[] = $record->id;
        }

        if (!empty($keptIds)) {
            FeatureShowcase::whereNotIn('id', $keptIds)->delete();
        } else {
            FeatureShowcase::query()->delete();
        }

        return response()->json([
            'message' => 'success',
            'data' => FeatureShowcase::orderBy('sort_order', 'ASC')->orderBy('id', 'ASC')->get(),
        ], 200);
    }

    public function delete($id)
    {
        $record = FeatureShowcase::find($id);
        if ($record) {
            $record->delete();
        }

        return response()->json(['message' => 'Delete Success'], 200);
    }
}
