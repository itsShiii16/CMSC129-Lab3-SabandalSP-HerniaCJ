<?php

namespace App\Ai\Tools;

use App\Models\House;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request as AiRequest;
use Stringable;

class DeleteHouseTool implements Tool
{
    public static ?int $lastDeletedHouseId = null;

    public function description(): Stringable|string
    {
        return 'Soft delete a house, marking it as "fallen". The house will be moved to archives but can be restored.';
    }

    public function handle(AiRequest $request): Stringable|string
    {
        $args = $request->all();
        $id = (int) ($args['id'] ?? 0);
        $house = House::find($id);

        if (! $house) {
            return 'House not found. It may have already been destroyed.';
        }

        session()->put('pending_delete_house_id', $house->id);
        session()->put('pending_delete_house_name', $house->name);

        return "You MUST set confirmation_required to TRUE in your response. Ask the user: 'Are you sure you want to delete {$house->name}? This action cannot be undone. Reply YES to confirm or NO to cancel.'";
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'id' => $schema->integer()->required()->description('The house ID to delete (soft delete)'),
        ];
    }
}
