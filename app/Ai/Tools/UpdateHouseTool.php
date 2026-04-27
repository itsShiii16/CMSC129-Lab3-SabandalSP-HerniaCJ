<?php

namespace App\Ai\Tools;

use App\Models\House;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request as AiRequest;
use Stringable;

class UpdateHouseTool implements Tool
{
    public function description(): Stringable|string
    {
        return 'Update an existing house. Provide the house ID and the fields to update.';
    }

    public function handle(AiRequest $request): Stringable|string
    {
        $args = $request->all();
        $id = (int) ($args['id'] ?? 0);
        $house = House::find($id);

        if (! $house) {
            return 'House not found. It may have been destroyed.';
        }

        $updateData = [];

        if (isset($args['name'])) {
            $name = $args['name'];
            if (strlen($name) > 255) {
                return 'Error: House name must be 255 characters or less.';
            }
            if (House::where('name', $name)->where('id', '!=', $id)->exists()) {
                return "Error: A house named '{$name}' already exists.";
            }
            $updateData['name'] = $name;
        }

        if (isset($args['motto'])) {
            $updateData['motto'] = $args['motto'] ?: null;
        }

        if (isset($args['description'])) {
            $updateData['description'] = $args['description'] ?: null;
        }

        if (isset($args['starting_honor'])) {
            $val = (int) $args['starting_honor'];
            if ($val < 0 || $val > 100) {
                return 'Error: Starting honor must be between 0 and 100.';
            }
            $updateData['starting_honor'] = $val;
        }

        if (isset($args['starting_power'])) {
            $val = (int) $args['starting_power'];
            if ($val < 0 || $val > 100) {
                return 'Error: Starting power must be between 0 and 100.';
            }
            $updateData['starting_power'] = $val;
        }

        if (isset($args['starting_debt'])) {
            $val = (int) $args['starting_debt'];
            if ($val < 0 || $val > 100) {
                return 'Error: Starting debt must be between 0 and 100.';
            }
            $updateData['starting_debt'] = $val;
        }

        if (empty($updateData)) {
            return 'No fields to update.';
        }

        $house->update($updateData);
        $house->refresh();

        $output = "✓ House records updated.\n\n";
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
            'id' => $schema->integer()->required()->description('The house ID to update'),
            'name' => $schema->string()->description('New house name'),
            'motto' => $schema->string()->description('New house motto'),
            'description' => $schema->string()->description('New house description'),
            'starting_honor' => $schema->integer()->description('New starting honor (0-100)'),
            'starting_power' => $schema->integer()->description('New starting power (0-100)'),
            'starting_debt' => $schema->integer()->description('New starting debt (0-100)'),
        ];
    }
}
