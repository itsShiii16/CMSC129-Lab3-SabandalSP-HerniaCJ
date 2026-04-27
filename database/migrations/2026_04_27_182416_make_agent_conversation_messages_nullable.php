<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('agent_conversation_messages', function (Blueprint $table) {
            $table->text('attachments')->nullable()->change();
            $table->text('tool_calls')->nullable()->change();
            $table->text('tool_results')->nullable()->change();
            $table->text('usage')->nullable()->change();
            $table->text('meta')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('agent_conversation_messages', function (Blueprint $table) {
            $table->text('attachments')->change();
            $table->text('tool_calls')->change();
            $table->text('tool_results')->change();
            $table->text('usage')->change();
            $table->text('meta')->change();
        });
    }
};
