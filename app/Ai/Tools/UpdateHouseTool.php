<?php

namespace App\Ai\Tools;

use App\Models\House;
use App\Services\HouseToolTracker;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request as AiRequest;
use Stringable;

class UpdateHouseTool implements Tool
{
    public function description(): Stringable|string
    {
        return 'Update an existing house. Provide the house ID and the fields to update. For significant changes (name, stats), you MUST ask for confirmation first by setting confirmation_required to true.';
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
        $significantChanges = [];

        if (isset($args['name'])) {
            $name = $args['name'];
            if (strlen($name) > 255) {
                return 'Error: House name must be 255 characters or less.';
            }
            if (House::where('name', $name)->where('id', '!=', $id)->exists()) {
                return "Error: A house named '{$name}' already exists.";
            }
            $updateData['name'] = $name;
            $significantChanges[] = "name to '{$name}'";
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
            $significantChanges[] = "honor to {$val}";
        }

        if (isset($args['starting_power'])) {
            $val = (int) $args['starting_power'];
            if ($val < 0 || $val > 100) {
                return 'Error: Starting power must be between 0 and 100.';
            }
            $updateData['starting_power'] = $val;
            $significantChanges[] = "power to {$val}";
        }

        if (isset($args['starting_debt'])) {
            $val = (int) $args['starting_debt'];
            if ($val < 0 || $val > 100) {
                return 'Error: Starting debt must be between 0 and 100.';
            }
            $updateData['starting_debt'] = $val;
            $significantChanges[] = "debt to {$val}";
        }

        if (empty($updateData)) {
            return 'No fields to update.';
        }

        $hasSignificantChanges = ! empty($significantChanges);

        if ($hasSignificantChanges) {
            session()->put('pending_update_house_id', $house->id);
            session()->put('pending_update_house_name', $house->name);
            session()->put('pending_update_data', $updateData);

            $changesText = implode(', ', $significantChanges);

            return "You MUST set confirmation_required to TRUE in your response. Ask the user: 'Are you sure you want to update {$house->name}? The following changes will be made: {$changesText}. Reply YES to confirm or NO to cancel.'";
        }

        $house->update($updateData);
        $house->refresh();

        HouseToolTracker::setLastUpdated($house->id);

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
