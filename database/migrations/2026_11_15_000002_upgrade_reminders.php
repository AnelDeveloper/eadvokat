<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Reminders as a first-class feature: the lawyer's own reminders (optionally
 * outside any matter, with an optional time), default reminders before
 * hearings (7, 3 and 1 day) and on a deadline's last day, and the morning
 * e-mail summary.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reminders', function (Blueprint $table) {
            $table->foreignId('matter_id')->nullable()->change();
            $table->time('remind_at')->nullable()->after('remind_on');
        });

        Schema::table('events', function (Blueprint $table) {
            $table->boolean('remind_7_days')->default(true);
            $table->boolean('remind_3_days')->default(true);
            $table->boolean('remind_1_day')->default(true);
        });

        Schema::table('deadlines', function (Blueprint $table) {
            $table->boolean('remind_due_day')->default(true)->after('remind_1_day');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->boolean('daily_digest')->default(true);
            $table->date('digest_sent_on')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn(['daily_digest', 'digest_sent_on']));
        Schema::table('deadlines', fn (Blueprint $table) => $table->dropColumn('remind_due_day'));
        Schema::table('events', fn (Blueprint $table) => $table->dropColumn(['remind_7_days', 'remind_3_days', 'remind_1_day']));
        Schema::table('reminders', fn (Blueprint $table) => $table->dropColumn('remind_at'));
    }
};
