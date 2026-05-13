<?php

namespace Database\Factories;

use App\Models\Layer;
use App\Models\Layup;
use Illuminate\Database\Eloquent\Factories\Factory;

class LayerFactory extends Factory
{
    protected $model = Layer::class;

    public function definition(): array
    {
        static $layerOrder = 1;

        return [
            'layup_id' => Layup::factory(),
            'layer_order' => $layerOrder++,
            'thickness' => $this->faker->randomFloat(2, 1, 100),
            'width' => $this->faker->randomFloat(2, 100, 2000),
            'angle' => $this->faker->randomFloat(2, 0, 360),
        ];
    }
}
