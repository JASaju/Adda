<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('agent_conversation_messages');
        Schema::dropIfExists('agent_conversations');
    }

    public function down(): void
    {
        throw new LogicException(
            'AI conversation tables contained user data and cannot be safely restored from a schema-only migration.',
        );
    }
};
