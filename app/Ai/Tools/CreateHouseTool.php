<?php

namespace App\Ai\Tools;

use App\Models\House;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request as AiRequest;
use Stringable;

class CreateHouseTool implements Tool
{
    public static ?int $lastCreatedHouseId = null;

    public function description(): Stringable|string
    {
        return 'Create a new house in the game. Required fields: name, motto, description, starting_honor (0-100), starting_power (0-100), starting_debt (0-100).';
    }

    public function handle(AiRequest $request): Stringable|string
    {
        $args = $request->all();
        $name = $args['name'] ?? '';
        $motto = $args['motto'] ?? '';
        $description = $args['description'] ?? '';
        $startingHonor = (int) ($args['starting_honor'] ?? 0);
        $startingPower = (int) ($args['starting_power'] ?? 0);
        $startingDebt = (int) ($args['starting_debt'] ?? 0);

        if (empty($name)) {
            return 'Error: House name is required.';
        }

        if (strlen($name) > 255) {
            return 'Error: House name must be 255 characters or less.';
        }

        if (House::where('name', $name)->exists()) {
            return "Error: A house named '{$name}' already exists.";
        }

        if ($startingHonor < 0 || $startingHonor > 100) {
            return 'Error: Starting honor must be between 0 and 100.';
        }

        if ($startingPower < 0 || $startingPower > 100) {
            return 'Error: Starting power must be between 0 and 100.';
        }

        if ($startingDebt < 0 || $startingDebt > 100) {
            return 'Error: Starting debt must be between 0 and 100.';
        }

        $house = House::create([
            'name' => $name,
            'motto' => $motto ?: null,
            'description' => $description ?: null,
            'starting_honor' => $startingHonor,
            'starting_power' => $startingPower,
            'starting_debt' => $startingDebt,
        ]);

        self::$lastCreatedHouseId = $house->id;

        $output = "✓ House successfully created and recorded in the archives.\n\n";
        $output .= "=== {$house->name} ===\n";

        if ($house->motto) {
            $output .= "Motto: \"{$house->motto}\"\n";
        }

        $output .= "\n--- Game Stats ---\n";
        $output .= "Honor: {$house->starting_honor}\n";
        $output .= "Power: {$house->starting_power}\n";
        $output .= "Debt: {$house->starting_debt}\n";

        return $output;
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'name' => $schema->string()->required()->description('The house name'),
            'motto' => $schema->string()->description('The house motto/words'),
            'description' => $schema->string()->description('Historical description of the house'),
            'starting_honor' => $schema->integer()->required()->description('Starting honor (0-100)'),
            'starting_power' => $schema->integer()->required()->description('Starting power (0-100)'),
            'starting_debt' => $schema->integer()->required()->description('Starting debt (0-100)'),
        ];
    }
}
