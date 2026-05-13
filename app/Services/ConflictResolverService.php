<?php

namespace App\Services;

use App\Models\Layup;

class ConflictResolverService
{
    public function detectConflicts(Layup $layup, array $incomingLayers): array
    {
        $conflicts = [];
        $existingLayers = $layup->layers->keyBy('layer_order');

        foreach ($incomingLayers as $incomingLayer) {
            $order = $incomingLayer['layer_order'];
            if (isset($existingLayers[$order])) {
                $existing = $existingLayers[$order];
                if (
                    (float) $existing->thickness !== (float) $incomingLayer['thickness'] ||
                    (float) $existing->width !== (float) $incomingLayer['width'] ||
                    (float) $existing->angle !== (float) $incomingLayer['angle']
                ) {
                    $conflicts[] = [
                        'layer_order' => $order,
                        'existing' => [
                            'thickness' => (float) $existing->thickness,
                            'width' => (float) $existing->width,
                            'angle' => (float) $existing->angle,
                        ],
                        'incoming' => [
                            'thickness' => (float) $incomingLayer['thickness'],
                            'width' => (float) $incomingLayer['width'],
                            'angle' => (float) $incomingLayer['angle'],
                        ],
                    ];
                }
            }
        }

        return $conflicts;
    }

    public function resolveConflicts(Layup $layup, array $incomingLayers, string $strategy): void
    {
        $existingLayers = $layup->layers->keyBy('layer_order');

        foreach ($incomingLayers as $incomingLayer) {
            $order = $incomingLayer['layer_order'];
            if (isset($existingLayers[$order])) {
                if ($strategy === 'overwrite') {
                    $existingLayers[$order]->update([
                        'thickness' => $incomingLayer['thickness'],
                        'width' => $incomingLayer['width'],
                        'angle' => $incomingLayer['angle'],
                    ]);
                }
            } else {
                $layup->layers()->create($incomingLayer);
            }
        }
    }
}
